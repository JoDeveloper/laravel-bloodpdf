<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2652 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t0;
$t1 = __loadI648U((($l3 + 1266104) & 0xFFFFFFFF));
$l4 = $t1;
$l5 = 0;
$l6 = 256;
$l7 = 1;
$l8 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l1 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = $l3 & 255;
$l11 = $l7;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === $l11);
if ($t2) { break 2; }
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t3;
$t4 = __loadI648U((($l3 + 1266104) & 0xFFFFFFFF));
$l12 = $t4;
$t5 = (($l12 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
$l3 = ((int)(($l3 !== $l10))) & ((int)((($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))));
$l8 = ($l3) ? $l11 : $l8;
$l6 = ($l3) ? $l12 : $l6;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, (($l8 === $l2)) ? ((\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1))) : $l8);
return;
} while (false);
$l7 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l6 = $l4;
$l8 = $l5;
$l4 = $l12;
$l5 = $l11;
continue 1;
}
}
}
