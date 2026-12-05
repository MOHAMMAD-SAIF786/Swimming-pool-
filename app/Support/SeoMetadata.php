<?php

namespace App\Support;

use Illuminate\Support\Str;

class SeoMetadata
{
    public static function sitemapCacheKey(): string
    {
        return 'seo-sitemap:' . sha1(rtrim((string) config('app.url'), '/'));
    }

    public static function title(string $subject, string $suffix): string
    {
        $subject = trim(strip_tags($subject));

        if (Str::length($subject . $suffix) < 50) {
            $subject .= ' in Ranchi, Jharkhand';
        }

        $maximumSubjectLength = 65 - Str::length($suffix);

        return Str::limit($subject, $maximumSubjectLength, '') . $suffix;
    }

    public static function description(?string $content, string $fallback): string
    {
        $description = trim(preg_replace('/\s+/', ' ', strip_tags($content ?? '')));
        $description = $description !== '' ? $description : $fallback;

        if (Str::length($description) < 130) {
            $description .= ' Serving Ranchi, Jharkhand and Bihar. Contact Gaurav International for swimming pool project details.';
        }

        if (Str::length($description) < 130) {
            $description .= ' Request a consultation today.';
        }

        return Str::length($description) > 160
            ? Str::substr($description, 0, 157) . '...'
            : $description;
    }
}
