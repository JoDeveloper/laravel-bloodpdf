<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F124 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$l4 = 0;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = ((($l5 ^ \PHP_INT_MIN) < (65535 ^ \PHP_INT_MIN))) ? $l5 : 65535;
$l7 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === 0);
if ($t2) { break 2; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI3216U((($t3 + $l4) & 0xFFFFFFFF));
F1161::run($l0, $t4);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l4 = ($l4 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = ($l6 & 0xFFFFFFFF);
$l9 = ($l3 & 0xFFFFFFFF);
$l4 = 4294967295;
do {
$t5 = ($l5 === 0);
if ($t5) { break 1; }
$t6 = __loadI64((($l1 + 176) & 0xFFFFFFFF));
$l5 = $t6;
$t7 = ($l5 === 0);
if ($t7) { break 1; }
if (($addr = $l0 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t8;
$l7 = 0;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l6 === $l7);
if ($t9) { break 2; }
$l10 = 0.0;
do {
$t10 = !(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadF64((($t11 + $l4) & 0xFFFFFFFF));
$l10 = __f32($t12);
} while (false);
F1162::run($l0, $l10);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l3 & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = F1163::run($l0, $t13, $t14);
$l11 = $t15;
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
$t18 = __loadI64((($l1 + 200) & 0xFFFFFFFF));
$l7 = $t18;
$l13 = (int)(($l7 === 0));
if (($addr = $l1 + 298) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t19;
if (($addr = $l1 + 297) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 300) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 303) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$t25 = F103::run($l0, __f32($t16), ($l1 + 293) & 0xFFFFFFFF, $l12, $l11, (((($l13) ? 0 : 4) | (((($l14 << (1 & 31)) & 0xFFFFFFFF) | $t20) & 3)) | ((($t21 << (3 & 31)) & 0xFFFFFFFF) & 8)) | ((($t22 << (4 & 31)) & 0xFFFFFFFF) & 16), __f32($t23), $t24);
__storeI3216($l2 + 30, $t25);
__storeI3216($l2 + 28, $l8);
__storeI32($l2 + 20, $l4);
__storeI32($l2 + 16, $l9);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2, $t26);
if (($addr = $l1 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 24, $t27);
if (($addr = $l1 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF32($l2 + 12, __f32($t28));
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF32($l2 + 8, __f32($t29));
$t30 = F1159::run($l0, $l2);
$l4 = $t30;
do {
do {
$t31 = ($l12 < 14);
if ($t31) { break 1; }
if (($addr = $l0 + 242) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$t33 = ((($l14 | $t32) & 255) === 0);
if ($t33) { break 2; }
} while (false);
F127::run($l0, $l4, ($l1 + 120) & 0xFFFFFFFF);
} while (false);
do {
$t34 = $l13;
if ($t34) { break 1; }
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1164::run($l0, $l4, $t35, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l4;
}
}
