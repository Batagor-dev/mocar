<?php

use Carbon\Carbon;

if (!function_exists('db_now')) {
    /**
     * Waktu sekarang format database (Y-m-d H:i:s)
     */
    function db_now()
    {
        return now()->format('Y-m-d H:i:s');
    }
}

if (!function_exists('to_db_time')) {
    /**
     * Ubah waktu apapun jadi format database
     */
    function to_db_time($time)
    {
        return Carbon::parse($time)->format('Y-m-d H:i:s');
    }
}

if (!function_exists('to_id_time')) {
    /**
     * Ubah waktu ke format Indonesia
     *
     * @param string|Carbon $time
     * @param string $format
     * @return string
     */
    function to_id_time($time, $format = 'd F Y H:i')
    {
        return Carbon::parse($time)->locale('id')->translatedFormat($format);
    }
}

if (!function_exists('to_id_human')) {
    /**
     * Ubah waktu ke "3 jam yang lalu" dalam bahasa Indonesia
     */
    function to_id_human($time)
    {
        return Carbon::parse($time)->locale('id')->diffForHumans();
    }
}

if (!function_exists('to_db_date')) {
    /**
     * Ubah tanggal apapun jadi format database
     */
    function to_db_date($date)
    {
        return Carbon::parse($date)->format('Y-m-d');
    }
}

if (!function_exists('to_db')) {
    /**
     * Ubah format DB ke tanggal
     */
    function to_db($date)
    {
        return Carbon::parse($date)->isoFormat('DD - MMMM - YYYY');
    }
}
