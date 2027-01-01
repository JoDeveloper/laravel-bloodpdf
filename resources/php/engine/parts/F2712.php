<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2712 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = 0;
$l5 = (\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2));
$l1 = ((($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l5 !== $l4);
if ($t0) { break 1; }
$l4 = $l5;
break 3;
} while (false);
$t1 = ($l1 === $l4);
if ($t1) { break 3; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l7 = $l6 & 24;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t2;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$t3 = ($l8 === (($l3 >> ($l7 & 31)) & 255));
if ($t3) { continue 1; }
break;
}
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
} while (false);
$s0 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
return $s0;
} while (false);
F48::run(1385837523, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
