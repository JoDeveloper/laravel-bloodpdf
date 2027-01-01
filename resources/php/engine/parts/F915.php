<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F915 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
do {
$l1 = __sat_s64($l0);
$t0 = ($l0 < ((float)$l1));
if ($t0) { break 1; }
$s0 = $l1;
return $s0;
} while (false);
do {
$l2 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t1 = ($l2 >= $l1);
if ($t1) { break 1; }
$s0 = $l2;
return $s0;
} while (false);
F45::run(428019318, 8);
throw new \RuntimeException('wasm trap: unreachable');
}
}
