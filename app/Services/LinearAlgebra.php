<?php

namespace App\Services;

use App\Support\Fraction as F;
use InvalidArgumentException;

class LinearAlgebra
{
    public const OPERASI = [
        'Operasi Matriks Dasar' => [
            'tambah' => 'A + B', 'kurang' => 'A − B', 'kali' => 'A × B',
            'skalar' => 'k · A (perkalian skalar)', 'transpos' => 'Transpos Aᵀ',
            'trace' => 'Trace tr(A)', 'pangkat' => 'Pangkat Aᵏ (k bulat, boleh negatif)',
        ],
        'Determinan' => [
            'det_kof_baris' => 'Determinan – ekspansi kofaktor sepanjang baris',
            'det_kof_kolom' => 'Determinan – ekspansi kofaktor sepanjang kolom',
            'det_sarrus' => 'Determinan – aturan Sarrus (3×3)',
        ],
        'Invers' => [
            'kofaktor' => 'Matriks kofaktor', 'adjoin' => 'Adjoin (adj A)',
            'inv_adjoin' => 'Invers – metode adjoin: A⁻¹ = adj(A)/det(A)',
        ],
        'Sistem Persamaan Linear' => [
            'spl_cramer' => 'SPL Ax = b – aturan Cramer',
        ],
    ];

    public const BUTUH_B = ['tambah', 'kurang', 'kali', 'spl_cramer'];
    public const BUTUH_K = ['skalar', 'pangkat'];
    public const BUTUH_INDEKS = ['det_kof_baris', 'det_kof_kolom'];

    /* ------------------------------------------------------------------ */
    /* ------------------------------------------------------------------ */

    public static function jalankan(string $op, string $aText, ?string $bText, string $k, int $idx): array
    {
        $A = self::parse($aText);
        $B = ($bText !== null && trim($bText) !== '') ? self::parse($bText) : null;
        $kk = trim($k) === '' ? '1' : $k;

        return match ($op) {
            'tambah' => self::tambahKurang($A, self::perlu($B, 'B'), 1),
            'kurang' => self::tambahKurang($A, self::perlu($B, 'B'), -1),
            'kali' => self::kali($A, self::perlu($B, 'B')),
            'skalar' => self::skalar($A, F::parse($kk)),
            'transpos' => self::hasilTranspos($A),
            'trace' => self::trace($A),
            'pangkat' => self::pangkat($A, (int) $kk),
            'det_kof_baris' => self::detKofaktor($A, 'baris', $idx),
            'det_kof_kolom' => self::detKofaktor($A, 'kolom', $idx),
            'det_sarrus' => self::detSarrus($A),
            'kofaktor' => self::hasilKofaktor($A),
            'adjoin' => self::hasilAdjoin($A),
            'inv_adjoin' => self::invAdjoin($A),
            'spl_cramer' => self::splCramer($A, self::perlu($B, 'b')),
            default => throw new InvalidArgumentException('Operasi tidak dikenal.'),
        };
    }


    public static function parse(string $teks): array
    {
        $rows = [];
        foreach (preg_split('/\R/', trim($teks)) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $rows[] = array_map(fn ($c) => F::parse($c), preg_split('/[\s,;]+/', $line));
        }
        if (!$rows) {
            throw new InvalidArgumentException('Matriks kosong.');
        }
        $c = count($rows[0]);
        foreach ($rows as $r) {
            if (count($r) !== $c) {
                throw new InvalidArgumentException('Jumlah kolom setiap baris harus sama.');
            }
        }
        if (count($rows) > 3 || $c > 3) {
            throw new InvalidArgumentException('Ukuran maksimum 3 × 3.');
        }
        return $rows;
    }

    private static function perlu(?array $m, string $nama): array
    {
        if ($m === null) {
            throw new InvalidArgumentException("Matriks $nama harus diisi untuk operasi ini.");
        }
        return $m;
    }

    private static function persegi(array $A): int
    {
        if (count($A) !== count($A[0])) {
            throw new InvalidArgumentException('Operasi ini hanya untuk matriks persegi (n × n).');
        }
        return count($A);
    }

    private static function identitas(int $n): array
    {
        $I = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $I[$i][$j] = new F($i === $j ? 1 : 0);
            }
        }
        return $I;
    }

    private static function langkah(array &$s, string $t, ?array $m = null, ?int $split = null): void
    {
        $s[] = ['t' => $t, 'm' => $m, 'split' => $split];
    }

    private static function hM(string $label, array $m): array { return ['label' => $label, 'm' => $m, 'teks' => null]; }
    private static function hT(string $label, string $teks): array { return ['label' => $label, 'm' => null, 'teks' => $teks]; }

    private static function transposM(array $A): array
    {
        $T = [];
        foreach ($A as $i => $row) {
            foreach ($row as $j => $v) {
                $T[$j][$i] = $v;
            }
        }
        return $T;
    }

    private static function minor(array $A, int $i, int $j): array
    {
        $M = [];
        foreach ($A as $r => $row) {
            if ($r === $i) continue;
            $baru = [];
            foreach ($row as $c => $v) {
                if ($c !== $j) $baru[] = $v;
            }
            $M[] = $baru;
        }
        return $M;
    }

    private static function kaliM(array $A, array $B): array
    {
        $C = [];
        foreach ($A as $i => $row) {
            for ($j = 0; $j < count($B[0]); $j++) {
                $s = new F(0);
                foreach ($row as $k => $v) {
                    $s = $s->add($v->mul($B[$k][$j]));
                }
                $C[$i][$j] = $s;
            }
        }
        return $C;
    }

    private static function detRek(array $A): F
    {
        $n = count($A);
        if ($n === 1) return $A[0][0];
        if ($n === 2) return $A[0][0]->mul($A[1][1])->sub($A[0][1]->mul($A[1][0]));
        $s = new F(0);
        for ($j = 0; $j < $n; $j++) {
            $c = self::detRek(self::minor($A, 0, $j));
            $suku = $A[0][$j]->mul($c);
            $s = ($j % 2 === 0) ? $s->add($suku) : $s->sub($suku);
        }
        return $s;
    }

    private static function matKofaktor(array $A): array
    {
        $n = count($A);
        if ($n === 1) return [[new F(1)]];
        $C = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $d = self::detRek(self::minor($A, $i, $j));
                $C[$i][$j] = (($i + $j) % 2 === 0) ? $d : $d->neg();
            }
        }
        return $C;
    }

    private static function lin(F $c, array $suku): string
    {
        $out = $c->isZero() ? '' : (string) $c;
        foreach ($suku as $nama => $k) {
            if ($k->isZero()) continue;
            $neg = $k->n < 0;
            $abs = $neg ? $k->neg() : $k;
            $koef = $abs->eq(1) ? '' : ($abs->d === 1 ? (string) $abs : '(' . $abs . ')');
            $p = $koef . $nama;
            $out = $out === '' ? (($neg ? '−' : '') . $p) : $out . ($neg ? ' − ' : ' + ') . $p;
        }
        return $out === '' ? '0' : $out;
    }





    /* ------------------------------------------------------------------ */
    /*  Operasi dasar                                                      */
    /* ------------------------------------------------------------------ */

    private static function tambahKurang(array $A, array $B, int $tanda): array
    {
        if (count($A) !== count($B) || count($A[0]) !== count($B[0])) {
            throw new InvalidArgumentException('A dan B harus berukuran sama.');
        }
        $C = [];
        foreach ($A as $i => $row) {
            foreach ($row as $j => $v) {
                $C[$i][$j] = $tanda > 0 ? $v->add($B[$i][$j]) : $v->sub($B[$i][$j]);
            }
        }
        $s = [];
        self::langkah($s, 'Dijumlah/dikurangkan entri demi entri: cᵢⱼ = aᵢⱼ ' . ($tanda > 0 ? '+' : '−') . ' bᵢⱼ');
        self::langkah($s, 'Matriks A', $A);
        self::langkah($s, 'Matriks B', $B);
        return ['judul' => $tanda > 0 ? 'Penjumlahan Matriks' : 'Pengurangan Matriks', 'steps' => $s,
            'hasil' => [self::hM($tanda > 0 ? 'A + B' : 'A − B', $C)]];
    }

    private static function kali(array $A, array $B): array
    {
        if (count($A[0]) !== count($B)) {
            throw new InvalidArgumentException('Jumlah kolom A harus sama dengan jumlah baris B.');
        }
        $s = [];
        self::langkah($s, 'cᵢⱼ = Σₖ aᵢₖ·bₖⱼ (baris ke-i A dikali kolom ke-j B)');
        $C = self::kaliM($A, $B);
        if (count($C) * count($C[0]) <= 16) {
            $baris = [];
            foreach ($A as $i => $row) {
                for ($j = 0; $j < count($B[0]); $j++) {
                    $sukus = [];
                    foreach ($row as $k => $v) {
                        $sukus[] = '(' . $v . ')(' . $B[$k][$j] . ')';
                    }
                    $baris[] = sprintf('c%d%d = %s = %s', $i + 1, $j + 1, implode(' + ', $sukus), $C[$i][$j]);
                }
            }
            self::langkah($s, implode("\n", $baris));
        }
        return ['judul' => 'Perkalian Matriks', 'steps' => $s, 'hasil' => [self::hM('A × B', $C)]];
    }

    private static function skalar(array $A, F $k): array
    {
        $C = array_map(fn ($row) => array_map(fn ($v) => $v->mul($k), $row), $A);
        $s = [];
        self::langkah($s, "Setiap entri A dikalikan k = $k");
        return ['judul' => 'Perkalian Skalar', 'steps' => $s, 'hasil' => [self::hM("$k · A", $C)]];
    }

    private static function hasilTranspos(array $A): array
    {
        $s = [];
        self::langkah($s, 'Baris menjadi kolom: (Aᵀ)ᵢⱼ = aⱼᵢ');
        return ['judul' => 'Transpos', 'steps' => $s, 'hasil' => [self::hM('Aᵀ', self::transposM($A))]];
    }

    private static function trace(array $A): array
    {
        $n = self::persegi($A);
        $s = [];
        $parts = [];
        $t = new F(0);
        for ($i = 0; $i < $n; $i++) {
            $parts[] = (string) $A[$i][$i];
            $t = $t->add($A[$i][$i]);
        }
        self::langkah($s, 'tr(A) = jumlah diagonal utama = ' . implode(' + ', $parts) . ' = ' . $t);
        return ['judul' => 'Trace Matriks', 'steps' => $s, 'hasil' => [self::hT('tr(A)', (string) $t)]];
    }

    private static function pangkat(array $A, int $k): array
    {
        $n = self::persegi($A);
        if (abs($k) > 12) {
            throw new InvalidArgumentException('Pangkat dibatasi |k| ≤ 12.');
        }
        $s = [];
        $basis = $A;
        if ($k < 0) {
            $inv = self::invAdjoin($A);
            $basis = $inv['hasil'][0]['m'];
            if ($basis === null) {
                throw new InvalidArgumentException('A tidak invertible (det = 0), jadi pangkat negatif tidak terdefinisi.');
            }
            self::langkah($s, 'k negatif: A⁻ᵏ = (A⁻¹)ᵏ. Dicari dulu A⁻¹:', $basis);
        }
        $P = self::identitas($n);
        $m = abs($k);
        if ($m === 0) {
            self::langkah($s, 'A⁰ = I');
        }
        for ($i = 1; $i <= $m; $i++) {
            $P = self::kaliM($P, $basis);
            self::langkah($s, ($k < 0 ? '(A⁻¹)' : 'A') . '^' . $i, $P);
        }
        return ['judul' => 'Pangkat Matriks', 'steps' => $s, 'hasil' => [self::hM("A^$k", $P)]];
    }

    /* ------------------------------------------------------------------ */
    /*  Determinan                                                         */
    /* ------------------------------------------------------------------ */

    private static function detKofaktor(array $A, string $mode, int $idx): array
    {
        $n = self::persegi($A);
        if ($idx < 1 || $idx > $n) {
            throw new InvalidArgumentException("Nomor $mode harus antara 1 dan $n.");
        }
        $idx--;
        $s = [];
        self::langkah($s, sprintf('det(A) = Σ aᵢⱼ·Cᵢⱼ sepanjang %s ke-%d, dengan Cᵢⱼ = (−1)^(i+j)·det(Mᵢⱼ)', $mode, $idx + 1), $A);
        $total = new F(0);
        $ringkas = [];
        for ($k = 0; $k < $n; $k++) {
            $i = $mode === 'baris' ? $idx : $k;
            $j = $mode === 'baris' ? $k : $idx;
            $a = $A[$i][$j];
            $tanda = (($i + $j) % 2 === 0) ? 1 : -1;
            $M = $n === 1 ? [[new F(1)]] : self::minor($A, $i, $j);
            $dm = self::detRek($M);
            $C = $tanda > 0 ? $dm : $dm->neg();
            $suku = $a->mul($C);
            $total = $total->add($suku);
            $ringkas[] = "($a)($C)";
            self::langkah($s, sprintf(
                "a%d%d = %s;  tanda (−1)^(%d+%d) = %s\nMinor M%d%d (hapus baris %d, kolom %d) → det(M%d%d) = %s\nC%d%d = %s;  a%d%d·C%d%d = %s",
                $i + 1, $j + 1, $a, $i + 1, $j + 1, $tanda > 0 ? '+' : '−',
                $i + 1, $j + 1, $i + 1, $j + 1, $i + 1, $j + 1, $dm,
                $i + 1, $j + 1, $C, $i + 1, $j + 1, $i + 1, $j + 1, $suku
            ), $n === 1 ? null : $M);
        }
        self::langkah($s, 'det(A) = ' . implode(' + ', $ringkas) . ' = ' . $total);
        return ['judul' => "Determinan – Ekspansi Kofaktor ($mode ke-" . ($idx + 1) . ')', 'steps' => $s,
            'hasil' => [self::hT('det(A)', (string) $total)]];
    }

    private static function detSarrus(array $A): array
    {
        if (self::persegi($A) !== 3) {
            throw new InvalidArgumentException('Aturan Sarrus hanya berlaku untuk matriks 3 × 3.');
        }
        [$a, $b, $c] = $A[0];
        [$d, $e, $f] = $A[1];
        [$g, $h, $i] = $A[2];
        $pos = [[$a, $e, $i], [$b, $f, $g], [$c, $d, $h]];
        $neg = [[$c, $e, $g], [$a, $f, $h], [$b, $d, $i]];
        $s = [];
        self::langkah($s, 'Tulis ulang dua kolom pertama di sebelah kanan, lalu jumlahkan diagonal turun dan kurangkan diagonal naik.', $A);
        $sp = new F(0);
        $teksP = [];
        foreach ($pos as $t) {
            $v = $t[0]->mul($t[1])->mul($t[2]);
            $sp = $sp->add($v);
            $teksP[] = "($t[0])($t[1])($t[2]) = $v";
        }
        $sn = new F(0);
        $teksN = [];
        foreach ($neg as $t) {
            $v = $t[0]->mul($t[1])->mul($t[2]);
            $sn = $sn->add($v);
            $teksN[] = "($t[0])($t[1])($t[2]) = $v";
        }
        self::langkah($s, "Diagonal turun (+):\n" . implode("\n", $teksP) . "\nJumlah = $sp");
        self::langkah($s, "Diagonal naik (−):\n" . implode("\n", $teksN) . "\nJumlah = $sn");
        $det = $sp->sub($sn);
        self::langkah($s, "det(A) = $sp − ($sn) = $det");
        return ['judul' => 'Determinan – Aturan Sarrus', 'steps' => $s, 'hasil' => [self::hT('det(A)', (string) $det)]];
    }


    /* ------------------------------------------------------------------ */
    /*  Kofaktor, adjoin, invers                                           */
    /* ------------------------------------------------------------------ */

    private static function hasilKofaktor(array $A): array
    {
        self::persegi($A);
        $s = [];
        self::langkah($s, 'Cᵢⱼ = (−1)^(i+j)·det(Mᵢⱼ), Mᵢⱼ = A tanpa baris i dan kolom j');
        return ['judul' => 'Matriks Kofaktor', 'steps' => $s, 'hasil' => [self::hM('C (kofaktor)', self::matKofaktor($A))]];
    }

    private static function hasilAdjoin(array $A): array
    {
        self::persegi($A);
        $C = self::matKofaktor($A);
        $s = [];
        self::langkah($s, 'Matriks kofaktor C', $C);
        self::langkah($s, 'adj(A) = Cᵀ (transpos matriks kofaktor)');
        return ['judul' => 'Adjoin', 'steps' => $s, 'hasil' => [self::hM('adj(A)', self::transposM($C))]];
    }

    private static function invAdjoin(array $A): array
    {
        $n = self::persegi($A);
        $det = self::detRek($A);
        $s = [];
        self::langkah($s, "det(A) = $det");
        if ($det->isZero()) {
            self::langkah($s, 'det(A) = 0 → A tidak invertible (singular).');
            return ['judul' => 'Invers – Metode Adjoin', 'steps' => $s, 'hasil' => [self::hT('A⁻¹', 'Tidak ada (det = 0)')]];
        }
        if ($n === 2) {
            self::langkah($s, 'Untuk 2×2: A⁻¹ = 1/(ad − bc) · [[d, −b], [−c, a]]');
        }
        $C = self::matKofaktor($A);
        $adj = self::transposM($C);
        self::langkah($s, 'Matriks kofaktor C', $C);
        self::langkah($s, 'adj(A) = Cᵀ', $adj);
        $inv = (new F(1))->div($det);
        $R = array_map(fn ($row) => array_map(fn ($v) => $v->mul($inv), $row), $adj);
        self::langkah($s, "A⁻¹ = (1/det)·adj(A) = ($inv)·adj(A)");
        return ['judul' => 'Invers – Metode Adjoin', 'steps' => $s, 'hasil' => [self::hM('A⁻¹', $R)]];
    }


    /* ------------------------------------------------------------------ */
    /*  Sistem persamaan linear                                            */
    /* ------------------------------------------------------------------ */

    private static function cekB(array $A, array $b): void
    {
        if (count($b[0]) !== 1 || count($b) !== count($A)) {
            throw new InvalidArgumentException('Isi kolom B dengan vektor b: satu kolom, jumlah barisnya sama dengan A.');
        }
    }


    private static function splCramer(array $A, array $b): array
    {
        $n = self::persegi($A);
        self::cekB($A, $b);
        $det = self::detRek($A);
        $s = [];
        self::langkah($s, "det(A) = $det");
        if ($det->isZero()) {
            self::langkah($s, 'det(A) = 0 → aturan Cramer tidak dapat dipakai (gunakan Gauss-Jordan).');
            return ['judul' => 'SPL – Aturan Cramer', 'steps' => $s, 'hasil' => [self::hT('Solusi', 'Cramer tidak berlaku (det = 0)')]];
        }
        $baris = [];
        for ($j = 0; $j < $n; $j++) {
            $Aj = $A;
            for ($i = 0; $i < $n; $i++) {
                $Aj[$i][$j] = $b[$i][0];
            }
            $dj = self::detRek($Aj);
            $x = $dj->div($det);
            self::langkah($s, sprintf('A%d = A dengan kolom %d diganti b → det(A%d) = %s;  x%d = %s / %s = %s', $j + 1, $j + 1, $j + 1, $dj, $j + 1, $dj, $det, $x), $Aj);
            $baris[] = sprintf('x%d = %s', $j + 1, $x);
        }
        return ['judul' => 'SPL – Aturan Cramer', 'steps' => $s, 'hasil' => [self::hT('Solusi', implode("\n", $baris))]];
    }
}
