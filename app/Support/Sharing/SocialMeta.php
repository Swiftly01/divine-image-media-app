<?php

namespace App\Support\Sharing;

use App\Models\Article;
use Illuminate\Support\Str;

// Single source of truth for link preview data (page meta tags and admin modal)
final readonly class SocialMeta
{
    public function __construct(
        public string $title,
        public string $description,
        public string $url,
        public string $image,
        public bool $hasLargeImage,
        public ?int $imageWidth = null,
        public ?int $imageHeight = null,
    ) {}

    public static function fromArticle(Article $article): self
    {
        $image = $article->featuredImage;

        return new self(
            title: $article->title,
            description: self::describe($article),
            url: route('articles.show', $article->slug),
            // url() keeps absolute URLs and expands relative ones
            image: url($image?->url ?? config('share.default_image')),
            hasLargeImage: $image !== null,
            imageWidth: $image?->width,
            imageHeight: $image?->height,
        );
    }

    // Uses the excerpt, or falls back to the start of the body
    private static function describe(Article $article): string
    {
        $text = $article->excerpt ?: html_entity_decode(strip_tags(str_replace('<', ' <', $article->body)), ENT_QUOTES | ENT_HTML5);

        return Str::limit(Str::squish($text), config('share.description_limit'));
    }
}
