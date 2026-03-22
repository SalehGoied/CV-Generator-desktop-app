<?php

declare(strict_types=1);

namespace App\Support;

final class CvTemplate
{
    public static function defaultKey(): string
    {
        return 'classic_pro';
    }

    /**
     * Resolve stored DB value to a valid template key (handles legacy slugs).
     */
    public static function normalizeKey(?string $stored): string
    {
        if ($stored === null || $stored === '') {
            return self::defaultKey();
        }

        $legacy = config('cv.legacy_template_map') ?? [];
        if (isset($legacy[$stored])) {
            return $legacy[$stored];
        }

        $templates = config('cv.templates') ?? [];
        if (isset($templates[$stored])) {
            return $stored;
        }

        return self::defaultKey();
    }

    /**
     * Blade view name: classic or modern.
     */
    public static function viewFor(?string $stored): string
    {
        $key = self::normalizeKey($stored);
        $templates = config('cv.templates') ?? [];
        $meta = $templates[$key] ?? null;
        $view = is_array($meta) ? ($meta['view'] ?? null) : null;

        return is_string($view) && $view !== '' ? $view : 'classic';
    }

    public static function labelFor(?string $stored): string
    {
        $key = self::normalizeKey($stored);
        $templates = config('cv.templates') ?? [];
        $meta = $templates[$key] ?? null;

        if (is_array($meta) && isset($meta['label']) && is_string($meta['label'])) {
            return $meta['label'];
        }

        return 'Classic Pro';
    }
}
