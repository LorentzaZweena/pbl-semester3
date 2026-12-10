<?php

namespace App\Services;

class FuzzyPklService
{
    public static function trapmf(float $x, float $a, float $b, float $c, float $d): float
    {
        if ($a == $b && $x <= $a) return 1.0;
        if ($c == $d && $x >= $d) return 1.0;
        if ($x <= $a || $x >= $d) return 0.0;
        if ($b <= $x && $x <= $c) return 1.0;
        if ($a < $x && $x < $b) return ($x - $a) / ($b - $a);
        return ($d - $x) / ($d - $c);
    }

    public static function trimf(float $x, float $a, float $b, float $c): float
    {
        if ($x <= $a || $x >= $c) return 0.0;
        if ($x == $b) return 1.0;
        if ($a < $x && $x < $b) return ($x - $a) / ($b - $a);
        return ($c - $x) / ($c - $b);
    }

    public static function defuzzifikasiCentroid(float $alphaRendah, float $alphaTinggi): float
    {
        $pembilang = 0.0;
        $penyebut  = 0.0;

        for ($i = 0; $i <= 1000; $i++) {
            $z = $i / 10.0;
            $muRendah = min($alphaRendah, self::trapmf($z, 0, 0, 40, 60));
            $muTinggi = min($alphaTinggi, self::trapmf($z, 40, 60, 100, 100));
            $muAgg    = max($muRendah, $muTinggi);

            $pembilang += $z * $muAgg;
            $penyebut  += $muAgg;
        }

        return $penyebut > 0 ? round($pembilang / $penyebut, 2) : 0.0;
    }

    public static function hitungF5(float $softSkill, float $hardSkill): float
    {
        $soft = [
            'rendah' => self::trapmf($softSkill, 0, 0, 15, 25),
            'sedang' => self::trimf($softSkill, 15, 25, 35),
            'tinggi' => self::trapmf($softSkill, 25, 35, 50, 50),
        ];
        $hard = [
            'rendah' => self::trapmf($hardSkill, 0, 0, 15, 25),
            'sedang' => self::trimf($hardSkill, 15, 25, 35),
            'tinggi' => self::trapmf($hardSkill, 25, 35, 50, 50),
        ];

        $skor = ['rendah' => 0, 'sedang' => 1, 'tinggi' => 2];
        $out  = ['rendah' => [0.0], 'tinggi' => [0.0]];

        foreach ($soft as $kSoft => $muS) {
            foreach ($hard as $kHard => $muH) {
                $alpha = min($muS, $muH);
                $kesimpulan = ($skor[$kSoft] + $skor[$kHard]) <= 2 ? 'rendah' : 'tinggi';
                $out[$kesimpulan][] = $alpha;
            }
        }

        return self::defuzzifikasiCentroid(max($out['rendah']), max($out['tinggi']));
    }

    public static function hitungF6(float $pelaporan, float $presentasi, float $bimbingan): float
    {
        $lap = [
            'rendah' => self::trapmf($pelaporan, 0, 0, 10, 15),
            'sedang' => self::trimf($pelaporan, 10, 15, 20),
            'tinggi' => self::trapmf($pelaporan, 15, 20, 30, 30),
        ];
        $pres = [
            'rendah' => self::trapmf($presentasi, 0, 0, 15, 22.5),
            'sedang' => self::trimf($presentasi, 15, 22.5, 30),
            'tinggi' => self::trapmf($presentasi, 22.5, 30, 40, 40),
        ];
        $bimb = [
            'rendah' => self::trapmf($bimbingan, 0, 0, 10, 15),
            'sedang' => self::trimf($bimbingan, 10, 15, 20),
            'tinggi' => self::trapmf($bimbingan, 15, 20, 30, 30),
        ];

        $skor = ['rendah' => 0, 'sedang' => 1, 'tinggi' => 2];
        $out  = ['rendah' => [0.0], 'tinggi' => [0.0]];

        foreach ($lap as $kLap => $muL) {
            foreach ($pres as $kPres => $muP) {
                foreach ($bimb as $kBimb => $muB) {
                    $alpha = min($muL, $muP, $muB);
                    $kesimpulan = ($skor[$kLap] + $skor[$kPres] + $skor[$kBimb]) <= 3 ? 'rendah' : 'tinggi';
                    $out[$kesimpulan][] = $alpha;
                }
            }
        }

        return self::defuzzifikasiCentroid(max($out['rendah']), max($out['tinggi']));
    }

    public static function konversiGrade(float $nilai): string
    {
        return match (true) {
            $nilai >= 81 => 'A',
            $nilai >= 76 => 'A-',
            $nilai >= 72 => 'B+',
            $nilai >= 68 => 'B',
            $nilai >= 64 => 'B-',
            $nilai >= 60 => 'C+',
            $nilai >= 56 => 'C',
            $nilai >= 41 => 'D',
            default      => 'E',
        };
    }
}