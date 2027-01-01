<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2643 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
do {
$t0 = ((24 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = (($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = __ltu64(((\is_int($v64 = 24 - $l5) ? $v64 : __sub64(24, $l5))), $l1);
if ($t2) { break 1; }
$t3 = __ltu64(((\is_int($v64 = $l3 - $l5) ? $v64 : __sub64($l3, $l5))), $l4);
if ($t3) { break 1; }
do {
do {
$t4 = !__ltu64(((\is_int($v64 = $l3 - $l4) ? $v64 : __sub64($l3, $l4))), $l5);
if ($t4) { break 1; }
$l0 = ($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l5 === 0);
if ($t5) { break 3; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0, $t6);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t7 = ($l5 === 0);
if ($t7) { break 1; }
$l6 = ($l5 & 0xFFFFFFFF);
$t8 = ($l6 === 0);
if ($t8) { break 1; }
__copy($__bloodpdfEngineM, ($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l2 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6);
} while (false);
return;
} while (false);
F49::run(2040314605);
throw new \RuntimeException('wasm trap: unreachable');
}
}
