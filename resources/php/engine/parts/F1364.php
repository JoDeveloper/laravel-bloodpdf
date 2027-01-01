<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1364 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F927::run(($l6 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
do {
do {
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$t2 = ($l7 != (0.0));
if ($t2) { break 1; }
$t3 = ($l3 == (0.0));
if ($t3) { break 2; }
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
$l9 = (\is_int($v64 = $l8 - $l1) ? $v64 : __sub64($l8, $l1));
$l9 = ((($l8 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? 0 : $l9;
$l5 = __mul32((($l1 & 0xFFFFFFFF)), 352);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l9 === 0);
if ($t6) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
$t8 = __loadF64((((($l10 + $l5) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF));
$l4 = $l7 + $t8;
do {
$t9 = ($l1 !== 0);
if ($t9) { break 1; }
__storeI64($l6 + 280, 0);
__storeI64($l6 + 272, $l8);
__storeI32($l6 + 268, 0);
__storeI32($l6 + 264, $l10);
F1182::run(($l6 + 264) & 0xFFFFFFFF, $l8, $l8, 2959237383);
if (($addr = $l6 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t12;
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
$l2 = ($l10 + $l5) & 0xFFFFFFFF;
__storeF64((($l2 + 296) & 0xFFFFFFFF), $l4);
$l11 = ($l2 + 304) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l11, $l3 + $t13);
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 6);
if ($t15) { break 1; }
$t16 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
F167::run(($l6 + 24) & 0xFFFFFFFF, $t16);
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 232, $l7 + $t17);
if (($addr = $l6 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l6 + 240, $l3 + $t18);
$t19 = F1190::run(($l6 + 24) & 0xFFFFFFFF);
$l11 = $t19;
do {
$t20 = (((int)(($l1 === 0))) === 0);
if ($t20) { break 1; }
__storeI64($l6 + 280, 0);
__storeI64($l6 + 272, $l8);
__storeI32($l6 + 268, 0);
__storeI32($l6 + 264, $l10);
F1182::run(($l6 + 264) & 0xFFFFFFFF, $l8, $l8, 2959237383);
if (($addr = $l6 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t21;
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t22;
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t23;
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
do {
do {
$l2 = ($l10 + $l5) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t24;
$t25 = ($l10 > 7);
if ($t25) { break 1; }
$t26 = ((1 << ($l10 & 31)) & 0xFFFFFFFF) & 180;
if ($t26) { break 2; }
} while (false);
F1183::run($l2);
} while (false);
__storeI328($l2, 6);
__storeI32((($l2 + 8) & 0xFFFFFFFF), $l11);
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l5 = ($l5 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 288) & 0xFFFFFFFF;
}
}
