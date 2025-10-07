<?php

if (!function_exists('format_number_short')) {
    /**     *
     * @param int|float $number
     * @return string
     */
    function format_number_short($number)
    {
        if (!is_numeric($number)) {
            return 0;
        }

        if ($number < 1000) {
            return number_format($number);
        }

        if ($number < 1000000) {
            $formatted = $number / 1000;
            $suffix = 'K';
        } elseif ($number < 1000000000) {
            $formatted = $number / 1000000;
            $suffix = 'M';
        } else {
            $formatted = $number / 1000000000;
            $suffix = 'B';
        }

        $truncated = floor($formatted * 10) / 10;

        $precision = (fmod($truncated, 1) == 0) ? 0 : 1;

        return number_format($truncated, $precision) . $suffix;
    }
}
