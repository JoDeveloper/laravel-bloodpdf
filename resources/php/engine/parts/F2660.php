<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2660 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l3 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = 1 - $l5) ? $v64 : __sub64(1, $l5));
$l8 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = __sub64($l5, (((($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l2));
$l10 = 1;
$l11 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l4 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = ($l10 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = (\is_int($v64 = $l2 - $l11) ? $v64 : __sub64($l2, $l11));
$l15 = 1;
$l16 = $l12;
$l17 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !(($l11 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 2; }
$t1 = !(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
$t2 = (((\is_int($v64 = $l9 + $l15) ? $v64 : __add64($l9, $l15))) === 1);
if ($t2) { break 5; }
do {
if (($addr = $l16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t3 & 255;
if (($addr = $l17) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t4;
$t5 = ((($l6) ? ((int)(($l3 > $l18))) : ((int)(($l3 < $l18)))) !== 1);
if ($t5) { break 1; }
$l11 = (\is_int($v64 = $l11 + $l15) ? $v64 : __add64($l11, $l15));
$l10 = (\is_int($v64 = $l11 + $l7) ? $v64 : __add64($l11, $l7));
continue 5;
} while (false);
$t6 = ($l3 !== $l18);
if ($t6) { break 6; }
do {
$t7 = ($l10 === $l15);
if ($t7) { break 1; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
continue 2;
} while (false);
break;
}
$l12 = ($l12 + $l13) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + $l10) ? $v64 : __add64($l11, $l10));
continue 2;
} while (false);
break;
}
break;
}
__storeI64($l0 + 8, $l10);
__storeI64($l0, $l5);
return;
} while (false);
F48::run(723109961, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
}
}
