<?php

namespace App\Support;

use Carbon\Carbon;

class Fmt
{
    private const BULAN = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    private const HARI = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    /** 25000 => "Rp 25.000" */
    public static function rp($n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }

    /** 128.5 => "128,5" (tanpa satuan) */
    public static function angka($n): string
    {
        return rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',');
    }

    /** 128.5 => "128,5 kg" */
    public static function kg($n): string
    {
        return self::angka($n) . ' kg';
    }

    /** 2026-12-08 => "08/12/2026" */
    public static function tgl($d): string
    {
        return Carbon::parse($d)->format('d/m/Y');
    }

    /** 2026-12-08 => "08 Des 2026" */
    public static function tglPendek($d): string
    {
        $c = Carbon::parse($d);
        return $c->format('d') . ' ' . self::BULAN[$c->month] . ' ' . $c->year;
    }

    /** 2026-12-08 => "Sel" */
    public static function hari($d): string
    {
        return self::HARI[Carbon::parse($d)->dayOfWeek];
    }
}