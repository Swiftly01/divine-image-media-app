<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>News – {{ $label }}</title>
    <style>
        @page { margin: 60px 50px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #222; line-height: 1.5; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        .sub { color: #777; margin-bottom: 24px; }
        .article { page-break-inside: auto; margin-bottom: 28px; padding-bottom: 18px; border-bottom: 1px solid #ccc; }
        .article:last-child { border-bottom: 0; }
        h2 { font-size: 15px; margin: 0 0 4px; }
        .meta { color: #777; font-size: 9.5px; margin-bottom: 8px; }
        .excerpt { font-style: italic; margin-bottom: 8px; }
        .body p { margin: 0 0 8px; }
        .toc td { padding: 2px 8px 2px 0; font-size: 10.5px; }
        .pagebreak { page-break-after: always; }
    </style>
</head>
<body>
    <h1>News published in {{ $label }}</h1>
    <div class="sub">{{ $articles->count() }} {{ \Illuminate\Support\Str::plural('article', $articles->count()) }} · generated {{ now()->format('j M Y, H:i') }}</div>

    <table class="toc">
        @foreach ($articles as $i => $a)
            <tr>
                <td>{{ $i + 1 }}.</td>
                <td>{{ $a['title'] }}</td>
                <td style="color:#777">{{ $a['published_at'] }}</td>
            </tr>
        @endforeach
    </table>

    <div class="pagebreak"></div>

    @foreach ($articles as $a)
        <div class="article">
            <h2>{{ $a['title'] }}</h2>
            <div class="meta">
                {{ $a['published_at'] }}
                @if ($a['category']) · {{ $a['category'] }} @endif
                @if ($a['author']) · By {{ $a['author'] }} @endif
                · {{ number_format($a['views']) }} views
            </div>
            @if ($a['excerpt'])
                <div class="excerpt">{{ $a['excerpt'] }}</div>
            @endif
            <div class="body">
                @foreach ($a['paragraphs'] as $p)
                    <p>{{ $p }}</p>
                @endforeach
            </div>
        </div>
    @endforeach
</body>
</html>
