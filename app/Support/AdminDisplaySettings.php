<?php

namespace App\Support;

use App\Models\Setting;

final class AdminDisplaySettings
{
    public const ROWS_PER_PAGE_KEY = 'general.rows_per_page';

    public const DEFAULT_ROWS_PER_PAGE = 20;

    public const ROWS_PER_PAGE_OPTIONS = [10, 20, 50];

    public static function layout(): array
    {
        $attributes = request()->attributes;
        if (! $attributes->has(self::class)) {
            $attributes->set(self::class, Setting::getMany([
                'general.theme',
                'general.university_name',
                self::ROWS_PER_PAGE_KEY,
            ]));
        }

        return $attributes->get(self::class);
    }

    public static function rowsPerPage(mixed $value): int
    {
        $rows = filter_var($value, FILTER_VALIDATE_INT);

        return in_array($rows, self::ROWS_PER_PAGE_OPTIONS, true) ? $rows : self::DEFAULT_ROWS_PER_PAGE;
    }
}
