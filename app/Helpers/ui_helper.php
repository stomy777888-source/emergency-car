<?php

/**
 * Small helpers for the forms and the views.
 */

if (! function_exists('clean_text')) {
    /**
     * Clean one line of typed text: Arabic digits become Latin ones (١٢٣ -> 123)
     * and extra spaces are removed, so the same plate is never saved in two forms.
     *
     * @param mixed $value anything that is not text counts as empty
     */
    function clean_text($value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $value = strtr($value, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);

        return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    }
}

if (! function_exists('has_error')) {
    function has_error(string $field): bool
    {
        $errors = session()->getFlashdata('errors');

        return is_array($errors) && ! empty($errors[$field]);
    }
}

if (! function_exists('field_error')) {
    /** The validation message under a field, if there is one. */
    function field_error(string $field): string
    {
        if (! has_error($field)) {
            return '';
        }

        $message = session()->getFlashdata('errors')[$field];

        return '<p class="field-error" id="err-' . esc($field, 'attr') . '">' . esc($message) . '</p>';
    }
}

if (! function_exists('invalid_attrs')) {
    /** Tells screen readers that a field has an error, and where its message is. */
    function invalid_attrs(string $field): string
    {
        return has_error($field) ? 'aria-invalid="true" aria-describedby="err-' . esc($field, 'attr') . '"' : '';
    }
}

if (! function_exists('form_value')) {
    /** What the user typed before an error, or else the saved value. Escaped for HTML. */
    function form_value(string $field, ?string $saved = ''): string
    {
        return esc((string) old($field, $saved, false));
    }
}

if (! function_exists('ar_datetime')) {
    /** 2026-12-23 22:58:38 -> 23 ديسمبر 2026، 22:58 */
    function ar_datetime(?string $value): string
    {
        $time = $value ? strtotime($value) : false;

        if ($time === false) {
            return '';
        }

        $months = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];

        return date('j', $time) . ' ' . $months[(int) date('n', $time) - 1] . ' ' . date('Y', $time) . '، ' . date('H:i', $time);
    }
}

if (! function_exists('ar_count')) {
    /**
     * Arabic changes the noun with the number: 5 مركبات، 12 مركبة. (1 and 2 have their own words.)
     *
     * @param string $few  for 3 to 10
     * @param string $many for 11 to 99
     * @param string $one  for the rest: 100, 101, 200...
     */
    function ar_count(int $n, string $few, string $many, string $one): string
    {
        $rest = $n % 100;

        $noun = match (true) {
            $rest >= 3 && $rest <= 10 => $few,
            $rest >= 11               => $many,
            default                   => $one,
        };

        return $n . ' ' . $noun;
    }
}

if (! function_exists('ar_vehicles')) {
    /** After "من": من مركبة واحدة، من مركبتين، من 5 مركبات */
    function ar_vehicles(int $n): string
    {
        return match ($n) {
            1       => 'مركبة واحدة',
            2       => 'مركبتين',
            default => ar_count($n, 'مركبات', 'مركبة', 'مركبة'),
        };
    }
}

if (! function_exists('ar_since')) {
    /**
     * "منذ 3 أيام", counted in calendar days.
     *
     * @param int|null $now for the tests, the current time by default
     */
    function ar_since(string $datetime, ?int $now = null): string
    {
        $from = new DateTime(date('Y-m-d', strtotime($datetime)));
        $to   = new DateTime(date('Y-m-d', $now ?? time()));
        $days = (int) $from->diff($to)->format('%r%a');

        return match (true) {
            $days <= 0  => 'منذ اليوم',
            $days === 1 => 'منذ أمس',
            $days === 2 => 'منذ يومين',
            default     => 'منذ ' . ar_count($days, 'أيام', 'يوماً', 'يوم'),
        };
    }
}
