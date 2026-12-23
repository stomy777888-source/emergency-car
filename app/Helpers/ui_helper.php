<?php

/**
 * مساعدات العرض (Views): رسائل أخطاء الحقول، والتاريخ بالعربية، وصيغة عدد المركبات.
 */

if (! function_exists('has_error')) {
    function has_error(string $field): bool
    {
        $errors = session()->getFlashdata('errors');

        return is_array($errors) && ! empty($errors[$field]);
    }
}

if (! function_exists('field_error')) {
    /** يعرض رسالة خطأ التحقق تحت الحقل (إن وُجدت) */
    function field_error(string $field): string
    {
        $errors = session()->getFlashdata('errors');

        if (! is_array($errors) || empty($errors[$field])) {
            return '';
        }

        return '<p class="field-error" id="err-' . esc($field, 'attr') . '">' . esc($errors[$field]) . '</p>';
    }
}

if (! function_exists('invalid_attrs')) {
    /** خصائص الوصولية للحقل غير الصحيح */
    function invalid_attrs(string $field): string
    {
        return has_error($field) ? 'aria-invalid="true" aria-describedby="err-' . esc($field, 'attr') . '"' : '';
    }
}

if (! function_exists('ar_datetime')) {
    /** 2026-12-23 22:58:38  ->  23 ديسمبر 2026، 22:58 */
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

if (! function_exists('ar_vehicles')) {
    /** صيغة العدد والمعدود بالعربية: مركبة واحدة، مركبتين، 5 مركبات، 12 مركبة */
    function ar_vehicles(int $n): string
    {
        if ($n === 1) {
            return 'مركبة واحدة';
        }

        if ($n === 2) {
            return 'مركبتين';
        }

        return $n . ($n >= 3 && $n <= 10 ? ' مركبات' : ' مركبة');
    }
}
