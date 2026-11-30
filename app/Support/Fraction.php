<?php

namespace App\Support;

final class Fraction
{
    public int $n;
    public int $d;

    public function __construct(int $n = 0, int $d = 1)
    {
        if ($d === 0) {
            throw new \DivisionByZeroError('Pembagian dengan nol.');
        }
        if ($d < 0) {
            $n = -$n;
            $d = -$d;
        }
        $g = self::gcd(abs($n), $d);
        $this->n = intdiv($n, $g);
        $this->d = intdiv($d, $g);
    }

    private static function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            [$a, $b] = [$b, $a % $b];
        }
        return $a === 0 ? 1 : $a;
    }

    public static function parse(string $s): self
    {
        $s = trim($s);
        if (preg_match('/^([+-]?\d+)\s*\/\s*([+-]?\d+)$/', $s, $m)) {
            return new self((int) $m[1], (int) $m[2]);
        }
        if (preg_match('/^([+-]?)(\d*)\.?(\d*)$/', $s, $m) && ($m[2] !== '' || $m[3] !== '')) {
            $int = $m[2] === '' ? '0' : $m[2];
            $num = (int) ($int . $m[3]);
            $den = 10 ** strlen($m[3]);
            return new self($m[1] === '-' ? -$num : $num, $den);
        }
        throw new \InvalidArgumentException("Entri \"$s\" bukan bilangan yang valid (pakai 3, -2, 1/2, atau 0.5).");
    }

    public function add(self $o): self { return new self($this->n * $o->d + $o->n * $this->d, $this->d * $o->d); }
    public function sub(self $o): self { return $this->add($o->neg()); }
    public function mul(self $o): self { return new self($this->n * $o->n, $this->d * $o->d); }
    public function div(self $o): self { return new self($this->n * $o->d, $this->d * $o->n); }
    public function neg(): self { return new self(-$this->n, $this->d); }
    public function isZero(): bool { return $this->n === 0; }
    public function eq(int $v): bool { return $this->d === 1 && $this->n === $v; }
    public function toFloat(): float { return $this->n / $this->d; }

    public function __toString(): string
    {
        return $this->d === 1 ? (string) $this->n : $this->n . '/' . $this->d;
    }
}
