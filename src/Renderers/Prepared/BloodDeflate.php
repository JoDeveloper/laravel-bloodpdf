<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Renderers\Prepared;

/**
 * Port of engine/core/src/deflate.blood (MIT, copyright 2026 İlyas Akın).
 * See engine/LICENSE. Streams are deliberately limited to one block and 64000 bytes.
 *
 * Deterministic RFC 1950/1951 encoder for the prepared PHP renderer.
 *
 * The implementation intentionally keeps the engine's one-probe LZ parser and
 * dynamic-Huffman tie-breaking so its bytes remain interchangeable with the
 * native zlib_compress_into_scratch output. Larger streams use the full
 * renderer.
 *
 * @internal
 */
final class BloodDeflate
{
    private const ZLIB_HEADER = "\x78\x9c";

    public const MAX_STREAM_BYTES = 64000;

    private const MAX_MATCH_LENGTH = 258;

    private const MIN_MATCH_LENGTH = 4;

    private const FIXED_BLOCK_THRESHOLD = 64;

    private const HASH_TABLE_SIZE = 8192;

    private const WINDOW_BYTES = 32768;

    /** @var list<int> */
    private const LENGTH_BASE = [3, 4, 5, 6, 7, 8, 9, 10, 11, 13, 15, 17, 19, 23, 27, 31, 35, 43, 51, 59, 67, 83, 99, 115, 131, 163, 195, 227, 258];

    /** @var list<int> */
    private const CODE_LENGTH_ORDER = [16, 17, 18, 0, 8, 7, 9, 6, 10, 5, 11, 4, 12, 3, 13, 2, 14, 1, 15];

    /** @var array<int,int> Length (3..258) to DEFLATE length-symbol index. */
    private static array $lengthIndex = [];

    /** @var array<int,array{0:int,1:int}> Fixed literal/length code and width. */
    private static array $fixedCodes = [];

    /**
     * Compress one PDF Flate stream with the exact native-engine byte layout.
     *
     * @throws \LengthException when the stream cannot fit this one-block path.
     */
    public static function compress(string $bytes): string
    {
        $size = strlen($bytes);
        if ($size > self::MAX_STREAM_BYTES) {
            throw new \LengthException('Prepared DEFLATE streams must be at most '.self::MAX_STREAM_BYTES.' bytes.');
        }

        $deflate = "\x03\x00";
        if ($size >= 8) {
            self::initFixed();
            $deflate = self::block(self::tokenize($bytes), $size);
        }
        if ($size && ($size < 8 || strlen($deflate) > $size + 5)) {
            $deflate = "\x01".pack('v2', $size, $size ^ 0xFFFF).$bytes;
        }

        return self::ZLIB_HEADER.$deflate.hash('adler32', $bytes, true);
    }

    private static function block(array $tokens, int $size): string
    {
        if ($size < self::FIXED_BLOCK_THRESHOLD) {
            return self::fixedBlock($tokens);
        }
        $out = '';
        $bitBuf = $bits = 0;
        $litF = array_fill(0, 286, 0);
        $distF = array_fill(0, 30, 0);
        foreach ($tokens as $t) {
            if (($t & 0x80000000) !== 0) {
                $length = ($t >> 16) & 0x1FF;
                $litF[257 + self::$lengthIndex[$length]]++;
                [$di] = self::distIndex($t & 0xFFFF);
                $distF[$di]++;
            } else {
                $litF[$t]++;
            }
        }
        $litF[256] = 1;
        self::minTwo($litF);
        self::minTwo($distF);
        $litL = self::huffLengths($litF, 15);
        $distL = self::huffLengths($distF, 15);
        $hlit = 286;
        while ($hlit > 257 && $litL[$hlit - 1] === 0) {
            $hlit--;
        }
        $hdist = 30;
        while ($hdist > 1 && $distL[$hdist - 1] === 0) {
            $hdist--;
        }
        $seq = array_merge(array_slice($litL, 0, $hlit), array_slice($distL, 0, $hdist));
        [$rleS, $rleX] = self::rle($seq);
        $clF = array_fill(0, 19, 0);
        foreach ($rleS as $s) {
            $clF[$s]++;
        }
        self::minTwo($clF);
        $clL = self::huffLengths($clF, 7);
        $hclen = 19;
        while ($hclen > 4 && $clL[self::CODE_LENGTH_ORDER[$hclen - 1]] === 0) {
            $hclen--;
        }
        $dynBits = 14 + 3 * $hclen;
        foreach ($rleS as $k => $s) {
            $dynBits += $clL[$s] + ($s === 16 ? 2 : ($s === 17 ? 3 : ($s === 18 ? 7 : 0)));
        }
        $fixBits = 0;
        for ($i = 0; $i < 286; $i++) {
            $f = $litF[$i];
            if ($f === 0) {
                continue;
            }
            [$code, $len] = self::$fixedCodes[$i];
            $extra = $i > 256 ? self::lenExtra($i - 257) : 0;
            $dynBits += $f * ($litL[$i] + $extra);
            $fixBits += $f * ($len + $extra);
        }
        for ($i = 0; $i < 30; $i++) {
            $f = $distF[$i];
            $extra = self::distExtra($i);
            $dynBits += $f * ($distL[$i] + $extra);
            $fixBits += $f * (5 + $extra);
        }
        if ($fixBits <= $dynBits) {
            return self::fixedBlock($tokens);
        }
        $litC = self::huffCodes($litL);
        $distC = self::huffCodes($distL);
        $clC = self::huffCodes($clL);
        self::write($out, $bitBuf, $bits, 5, 3);
        self::write($out, $bitBuf, $bits, $hlit - 257, 5);
        self::write($out, $bitBuf, $bits, $hdist - 1, 5);
        self::write($out, $bitBuf, $bits, $hclen - 4, 4);
        for ($k = 0; $k < $hclen; $k++) {
            self::write($out, $bitBuf, $bits, $clL[self::CODE_LENGTH_ORDER[$k]], 3);
        }
        foreach ($rleS as $k => $s) {
            self::write($out, $bitBuf, $bits, $clC[$s], $clL[$s]);
            if ($s === 16) {
                self::write($out, $bitBuf, $bits, $rleX[$k], 2);
            } elseif ($s === 17) {
                self::write($out, $bitBuf, $bits, $rleX[$k], 3);
            } elseif ($s === 18) {
                self::write($out, $bitBuf, $bits, $rleX[$k], 7);
            }
        }
        foreach ($tokens as $t) {
            if (($t & 0x80000000) !== 0) {
                $length = ($t >> 16) & 0x1FF;
                $li = self::$lengthIndex[$length];
                $sym = 257 + $li;
                self::write($out, $bitBuf, $bits, $litC[$sym], $litL[$sym]);
                $le = self::lenExtra($li);
                if ($le) {
                    self::write($out, $bitBuf, $bits, $length - self::LENGTH_BASE[$li], $le);
                }
                $d = $t & 0xFFFF;
                [$di, $de] = self::distIndex($d);
                self::write($out, $bitBuf, $bits, $distC[$di], $distL[$di]);
                if ($de) {
                    self::write($out, $bitBuf, $bits, $d & ((1 << $de) - 1), $de);
                }
            } else {
                self::write($out, $bitBuf, $bits, $litC[$t], $litL[$t]);
            }
        }
        self::write($out, $bitBuf, $bits, $litC[256], $litL[256]);
        self::flush($out, $bitBuf, $bits);

        return $out;
    }

    /** @return list<int> */
    private static function tokenize(string $s): array
    {
        $n = strlen($s);
        $head = array_fill(0, self::HASH_TABLE_SIZE, -1);
        $tokens = [];
        $pos = 0;
        while ($pos < $n) {
            $mlen = 0;
            $mdist = 0;
            if ($pos + 4 <= $n) {
                $word = self::load32($s, $pos);
                $h = self::hash($word);
                $cand = $head[$h];
                $head[$h] = $pos;
                if ($cand >= 0 && $cand < $pos && $pos - $cand < self::WINDOW_BYTES && self::load32($s, $cand) === $word) {
                    $max = min($n - $pos, self::MAX_MATCH_LENGTH);
                    $difference = substr($s, $cand, $max) ^ substr($s, $pos, $max);
                    $mlen = strspn($difference, "\0");
                    $mdist = $pos - $cand;
                }
            }
            if ($mlen >= self::MIN_MATCH_LENGTH) {
                $tokens[] = 0x80000000 | ($mlen << 16) | ($mdist - 1);
                if ($mlen <= 6 && $pos + 5 <= $n) {
                    $p = $pos + 1;
                    $head[self::hash(self::load32($s, $p))] = $p;
                }
                $pos += $mlen;
            } else {
                $tokens[] = ord($s[$pos]);
                $pos++;
            }
        }

        return $tokens;
    }

    private static function fixedBlock(array $tokens): string
    {
        $out = '';
        $buf = 3;
        $bits = 3;
        foreach ($tokens as $t) {
            if (($t & 0x80000000) !== 0) {
                $length = ($t >> 16) & 0x1FF;
                [$code, $nb] = self::$fixedCodes[257 + self::$lengthIndex[$length]];
                self::write($out, $buf, $bits, $code | (($length - self::LENGTH_BASE[self::$lengthIndex[$length]]) << $nb), $nb + self::lenExtra(self::$lengthIndex[$length]));
                $d = $t & 0xFFFF;
                [$di, $de] = self::distIndex($d);
                self::write($out, $buf, $bits, self::reverse($di, 5), 5);
                if ($de) {
                    self::write($out, $buf, $bits, $d & ((1 << $de) - 1), $de);
                }
            } else {
                [$code, $nb] = self::$fixedCodes[$t];
                self::write($out, $buf, $bits, $code, $nb);
            }
        }
        self::write($out, $buf, $bits, 0, 7);
        self::flush($out, $buf, $bits);

        return $out;
    }

    private static function initFixed(): void
    {
        if (self::$fixedCodes) {
            return;
        }
        for ($i = 0; $i < 286; $i++) {
            if ($i <= 143) {
                [$c, $n] = [0x30 + $i, 8];
            } elseif ($i <= 255) {
                [$c, $n] = [0x190 + $i - 144, 9];
            } elseif ($i <= 279) {
                [$c, $n] = [$i - 256, 7];
            } else {
                [$c, $n] = [0xC0 + $i - 280, 8];
            }
            self::$fixedCodes[$i] = [self::reverse($c, $n), $n];
        }
        self::$lengthIndex = array_fill(0, self::MAX_MATCH_LENGTH + 1, 0);
        for ($length = 3; $length <= self::MAX_MATCH_LENGTH; $length++) {
            if ($length === self::MAX_MATCH_LENGTH) {
                self::$lengthIndex[$length] = 28;
            } else {
                $i = 0;
                while ($i < 27 && self::LENGTH_BASE[$i + 1] <= $length) {
                    $i++;
                }
                self::$lengthIndex[$length] = $i;
            }
        }
    }

    private static function huffLengths(array $freq, int $limit): array
    {
        $lens = array_fill(0, count($freq), 0);
        // Stable sorting keeps numeric symbol order when frequencies tie.
        $active = array_filter($freq);
        asort($active, SORT_NUMERIC);
        $syms = array_keys($active);
        $n = count($syms);
        if ($n < 2) {
            throw new \LogicException('Expected at least two Huffman symbols.');
        }

        // Moffat–Katajainen, as used in the engine. Reuse the weights array
        // for parent indices, then depths, then final lengths.
        $a = array_values($active);
        $a[0] += $a[1];
        $root = 0;
        $leaf = 2;
        $next = 1;
        while ($next < $n - 1) {
            if ($leaf >= $n || $a[$root] < $a[$leaf]) {
                $a[$next] = $a[$root];
                $a[$root] = $next;
                $root++;
            } else {
                $a[$next] = $a[$leaf];
                $leaf++;
            }
            if ($leaf >= $n || ($root < $next && $a[$root] < $a[$leaf])) {
                $a[$next] += $a[$root];
                $a[$root] = $next;
                $root++;
            } else {
                $a[$next] += $a[$leaf];
                $leaf++;
            }
            $next++;
        }
        $a[$n - 2] = 0;
        for ($k = $n - 3; $k >= 0; $k--) {
            $a[$k] = $a[$a[$k]] + 1;
        }
        $avbl = 1;
        $used = 0;
        $depth = 0;
        $r = $n - 2;
        $nx = $n - 1;
        while ($avbl > 0) {
            while ($r >= 0 && $a[$r] === $depth) {
                $used++;
                $r--;
            }
            while ($avbl > $used) {
                $a[$nx] = $depth;
                $nx--;
                $avbl--;
            }
            $avbl = 2 * $used;
            $depth++;
            $used = 0;
        }
        if ($a[0] <= $limit) {
            foreach ($syms as $i => $s) {
                $lens[$s] = $a[$i];
            }

            return $lens;
        }
        $counts = array_fill(0, 64, 0);
        foreach ($a as $v) {
            $counts[min($v, 63)]++;
        }
        for ($i = $limit + 1; $i < 64; $i++) {
            $counts[$limit] += $counts[$i];
            $counts[$i] = 0;
        }
        $total = 0;
        for ($i = 1; $i <= $limit; $i++) {
            $total += $counts[$i] << ($limit - $i);
        }
        $full = 1 << $limit;
        while ($total > $full) {
            $counts[$limit]--;
            for ($i = $limit - 1; $i > 0; $i--) {
                if ($counts[$i] > 0) {
                    $counts[$i]--;
                    $counts[$i + 1] += 2;
                    break;
                }
            }
            $total--;
        }
        $j = $n;
        for ($l = 1; $l <= $limit; $l++) {
            for ($c = 0; $c < $counts[$l]; $c++) {
                $lens[$syms[--$j]] = $l;
            }
        }

        return $lens;
    }

    /** @return array{0:array<int,int>,1:array<int,int>} */
    private static function rle(array $seq): array
    {
        $syms = [];
        $extra = [];
        $n = count($seq);
        $i = 0;
        while ($i < $n) {
            $cur = $seq[$i];
            $run = 1;
            while ($i + $run < $n && $seq[$i + $run] === $cur) {
                $run++;
            }
            if ($cur === 0) {
                $left = $run;
                while ($left >= 11) {
                    $r = min($left, 138);
                    $syms[] = 18;
                    $extra[] = $r - 11;
                    $left -= $r;
                }
                if ($left >= 3) {
                    $syms[] = 17;
                    $extra[] = $left - 3;
                    $left = 0;
                }
                while ($left-- > 0) {
                    $syms[] = 0;
                    $extra[] = 0;
                }
            } else {
                $syms[] = $cur;
                $extra[] = 0;
                $left = $run - 1;
                while ($left >= 3) {
                    $r = min($left, 6);
                    $syms[] = 16;
                    $extra[] = $r - 3;
                    $left -= $r;
                }
                while ($left-- > 0) {
                    $syms[] = $cur;
                    $extra[] = 0;
                }
            }
            $i += $run;
        }

        return [$syms, $extra];
    }

    private static function huffCodes(array $lens): array
    {
        $counts = array_fill(0, 16, 0);
        foreach ($lens as $l) {
            if ($l) {
                $counts[$l]++;
            }
        }
        $next = array_fill(0, 16, 0);
        $code = 0;
        for ($b = 1; $b < 16; $b++) {
            $code = ($code + $counts[$b - 1]) << 1;
            $next[$b] = $code;
        }
        $codes = array_fill(0, count($lens), 0);
        foreach ($lens as $i => $l) {
            if ($l) {
                $c = $next[$l]++;
                $codes[$i] = self::reverse($c, $l);
            }
        }

        return $codes;
    }

    private static function minTwo(array &$f): void
    {
        $used = 0;
        foreach ($f as $v) {
            if ($v > 0 && ++$used === 2) {
                return;
            }
        }
        foreach ($f as $i => $v) {
            if ($v === 0) {
                $f[$i] = 1;
                if (++$used === 2) {
                    return;
                }
            }
        }
    }

    private static function write(string &$out, int &$buf, int &$bits, int $val, int $n): void
    {
        $buf |= $val << $bits;
        $bits += $n;
        if ($bits >= 32) {
            $out .= pack('V', $buf & 0xFFFFFFFF);
            $buf >>= 32;
            $bits -= 32;
        }
    }

    private static function flush(string &$out, int &$buf, int &$bits): void
    {
        while ($bits >= 8) {
            $out .= chr($buf & 255);
            $buf >>= 8;
            $bits -= 8;
        }
        if ($bits > 0) {
            $out .= chr($buf & 255);
            $buf = 0;
            $bits = 0;
        }
    }

    private static function reverse(int $code, int $len): int
    {
        $r = 0;
        for ($i = 0; $i < $len; $i++) {
            $r = ($r << 1) | ($code & 1);
            $code >>= 1;
        }

        return $r;
    }

    private static function lenExtra(int $i): int
    {
        return ($i < 8 || $i === 28) ? 0 : intdiv($i - 4, 4);
    }

    private static function distExtra(int $i): int
    {
        return $i < 4 ? 0 : intdiv($i - 2, 2);
    }

    /** @return array{0:int,1:int} */
    private static function distIndex(int $d): array
    {
        if ($d < 4) {
            return [$d, 0];
        }
        $b = 0;
        $t = $d;
        while ($t >= 2) {
            $t >>= 1;
            $b++;
        }
        $extra = $b - 1;

        return [(($b << 1) | (($d >> $extra) & 1)), $extra];
    }

    private static function load32(string $s, int $p): int
    {
        return ord($s[$p]) | (ord($s[$p + 1]) << 8) | (ord($s[$p + 2]) << 16) | (ord($s[$p + 3]) << 24);
    }

    private static function hash(int $v): int
    {
        // Signed equivalent of 0x9e3779b1 keeps the product in a PHP integer.
        return (($v * -1640531535) & 0xFFFFFFFF) >> 19;
    }
}
