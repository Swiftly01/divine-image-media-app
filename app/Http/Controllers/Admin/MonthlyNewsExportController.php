<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleStatus;
use App\Enums\ContentType;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Admin-only CSV download of every news article published in a given month.
 */
class MonthlyNewsExportController extends Controller
{
    private const COLUMNS = [
        'ID', 'Title', 'Category', 'Author', 'Status', 'Featured', 'Trending',
        'Views', 'Published At', 'URL', 'Excerpt', 'Body',
    ];

    /** Roles allowed to use the monthly export (also used by the sidebar). */
    public static function canExport($user): bool
    {
        return $user !== null && $user->hasAnyRole([
            RoleName::SuperAdministrator->value,
            RoleName::Administrator->value,
        ]);
    }

    /**
     * Months (YYYY-MM => article count) that have published news, newest first.
     *
     * @return \Illuminate\Support\Collection<string, int>
     */
    public static function months()
    {
        $expr = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', published_at)"
            : "DATE_FORMAT(published_at, '%Y-%m')";

        return Article::query()
            ->where('type', ContentType::NewsArticle->value)
            ->where('status', ArticleStatus::Published->value)
            ->whereNotNull('published_at')
            ->selectRaw("$expr as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderByDesc('month')
            ->pluck('total', 'month');
    }

    public function __invoke(Request $request, string $month): StreamedResponse
    {
        abort_unless(self::canExport($request->user()), 403);
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month), 404);

        $start = Carbon::createFromFormat('!Y-m', $month);
        $end = $start->copy()->endOfMonth();

        return response()->streamDownload(function () use ($start, $end) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel renders accents/₦ correctly
            fputcsv($out, self::COLUMNS);

            Article::query()
                ->with(['category:id,name', 'author:id,name'])
                ->where('type', ContentType::NewsArticle->value)
                ->where('status', ArticleStatus::Published->value)
                ->whereBetween('published_at', [$start, $end])
                ->orderBy('published_at')
                ->chunkById(200, function ($articles) use ($out) {
                    foreach ($articles as $a) {
                        fputcsv($out, array_map([$this, 'safe'], [
                            $a->id,
                            $a->title,
                            $a->category?->name ?? '',
                            $a->author?->name ?? '',
                            $a->status->getLabel(),
                            $a->is_featured ? 'Yes' : 'No',
                            $a->is_trending ? 'Yes' : 'No',
                            $a->views_count,
                            $a->published_at?->format('Y-m-d H:i:s'),
                            route('articles.show', $a->slug),
                            $a->excerpt ?? '',
                            trim(html_entity_decode(strip_tags((string) $a->body), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
                        ]));
                    }
                });

            fclose($out);
        }, "news-{$start->format('Y-m')}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $request, string $month): Response
    {
        abort_unless(self::canExport($request->user()), 403);
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month), 404);

        $start = Carbon::createFromFormat('!Y-m', $month);

        $articles = Article::query()
            ->with(['category:id,name', 'author:id,name'])
            ->where('type', ContentType::NewsArticle->value)
            ->where('status', ArticleStatus::Published->value)
            ->whereBetween('published_at', [$start, $start->copy()->endOfMonth()])
            ->orderBy('published_at')
            ->get()
            ->map(fn (Article $a) => [
                'title' => $a->title,
                'category' => $a->category?->name,
                'author' => $a->author?->name,
                'views' => (int) $a->views_count,
                'published_at' => $a->published_at?->format('j M Y, H:i'),
                'excerpt' => $a->excerpt,
                'paragraphs' => $this->paragraphs((string) $a->body),
            ]);

        // Rendering a month of long articles is memory/time hungry.
        @set_time_limit(120);
        @ini_set('memory_limit', '512M');

        return Pdf::loadView('pdf.monthly-news', [
            'label' => $start->format('F Y'),
            'articles' => $articles,
        ])->setPaper('a4')->download("news-{$start->format('Y-m')}.pdf");
    }

    /** Turn rich-text HTML into plain paragraphs for the PDF. */
    private function paragraphs(string $html): array
    {
        $html = preg_replace('~<\s*br\s*/?>|</\s*(p|div|h[1-6]|li|blockquote)\s*>~i', "\n\n", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return array_values(array_filter(array_map('trim', preg_split('/\n{2,}/', $text))));
    }

    /** Neutralise spreadsheet formula injection from editor-supplied text. */
    private function safe(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
