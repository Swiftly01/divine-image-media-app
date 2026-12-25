<?php

namespace App\Enums;

// Each case is one button in the share modal, so add new platforms here
enum SharePlatform: string
{
    case WhatsApp = 'whatsapp';
    case Facebook = 'facebook';
    case X = 'x';
    case Instagram = 'instagram';

    public function label(): string
    {
        return match ($this) {
            self::WhatsApp => 'WhatsApp',
            self::Facebook => 'Facebook',
            self::X => 'X',
            self::Instagram => 'Instagram',
        };
    }

    public function shareUrl(string $url, string $title): string
    {
        return match ($this) {
            self::WhatsApp => 'https://wa.me/?'.http_build_query(['text' => "{$title} {$url}"]),
            self::Facebook => 'https://www.facebook.com/sharer/sharer.php?'.http_build_query(['u' => $url]),
            self::X => 'https://x.com/intent/tweet?'.http_build_query(['text' => $title, 'url' => $url]),
            // Instagram has no web share link, so we only open the site
            self::Instagram => 'https://www.instagram.com/',
        };
    }

    // Data for the React share dialog
    public static function linksFor(string $url, string $title): array
    {
        return array_map(fn (self $platform): array => [
            'key' => $platform->value,
            'label' => $platform->label(),
            'href' => $platform->shareUrl($url, $title),
            'needsCopiedLink' => $platform->needsCopiedLink(),
        ], self::cases());
    }

    // True when the user has to paste the link manually
    public function needsCopiedLink(): bool
    {
        return $this === self::Instagram;
    }
}
