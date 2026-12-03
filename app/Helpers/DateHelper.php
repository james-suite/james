<?php

namespace App\Helpers {
    use Carbon\Carbon;

    class DateHelper
    {
        public static function format(string|Carbon $date): string
        {
            return Carbon::parse($date)->timezone(config('app.timezone'))->isoFormat('D [de] MMMM [de] YYYY');
        }

        public static function formatShort(string|Carbon $date): string
        {
            return Carbon::parse($date)->timezone(config('app.timezone'))->isoFormat('DD/MM/YYYY');
        }

        public static function formatShortWithWeekday(string|Carbon $date): string
        {
            return Carbon::parse($date)->timezone(config('app.timezone'))->isoFormat('DD/MM/YYYY (ddd)');
        }

        public static function formatWeekday(string|Carbon $date, bool $short = true): string
        {
            return Carbon::parse($date)->timezone(config('app.timezone'))->isoFormat($short ? 'ddd' : 'dddd');
        }

        public static function formatRelative(string|Carbon $date): string
        {
            return Carbon::parse($date)->timezone(config('app.timezone'))->diffForHumans();
        }

        public static function formatDateTime(string|Carbon $date): string
        {
            return Carbon::parse($date)->timezone(config('app.timezone'))->format('d/m/Y \à\s H:i');
        }

        public static function formatMonthYear(string|Carbon $date): string
        {
            return Carbon::parse($date)->timezone(config('app.timezone'))->isoFormat('MM/YYYY');
        }

        public static function formatMonthYearFull(string|Carbon $date): string
        {
            return \Str::title(Carbon::parse($date)->timezone(config('app.timezone'))->isoFormat('MMMM YYYY'));
        }
    }
}

namespace {
    use App\Helpers\DateHelper;

    if (! function_exists('formatDate')) {
        function formatDate($date)
        {
            return DateHelper::format($date);
        }
    }

    if (! function_exists('formatShort')) {
        function formatShort($date)
        {
            return DateHelper::formatShort($date);
        }
    }

    if (! function_exists('formatShortWithWeekday')) {
        function formatShortWithWeekday($date)
        {
            return DateHelper::formatShortWithWeekday($date);
        }
    }

    if (! function_exists('formatWeekday')) {
        function formatWeekday($date, bool $short = true)
        {
            return DateHelper::formatWeekday($date, $short);
        }
    }

    if (! function_exists('formatDateTime')) {
        function formatDateTime($date)
        {
            return DateHelper::formatDateTime($date);
        }
    }

    if (! function_exists('formatRelative')) {
        function formatRelative($date)
        {
            return DateHelper::formatRelative($date);
        }
    }

    if (! function_exists('formatMonthYear')) {
        function formatMonthYear($date)
        {
            return DateHelper::formatMonthYear($date);
        }
    }

    if (! function_exists('formatMonthYearFull')) {
        function formatMonthYearFull($date)
        {
            return DateHelper::formatMonthYearFull($date);
        }
    }
}
