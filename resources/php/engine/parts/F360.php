<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F360 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l4 + 176) & 0xFFFFFFFF;
$l6 = ($l4 + 144) & 0xFFFFFFFF;
$l7 = 12.0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l0 + (__mul32((($l8 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === $l8);
if ($t0) { break 3; }
F65::run(($l4 + 48) & 0xFFFFFFFF, $l9);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
__storeI64($l4 + 88, $l10);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 80, $t2);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 72, $t3);
F670::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t5;
if (($addr = $l4 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
if (($addr = $l4 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t7;
do {
$t8 = ($l10 < 1);
if ($t8) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
__storeI32($l4 + 204, $l13);
__storeI32($l4 + 200, $l14);
__storeI64($l4 + 216, $l11);
__storeI64($l4 + 208, $l12);
$l13 = 0;
do {
$l15 = (int)(($l11 < -6917529027641081856));
$l12 = __add64((($l15) ? (((($l11 >> 56) & 255)) & 31) : $l12), -4);
$t9 = ((1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
do {
do {
$t10 = ($l12 & 0xFFFFFFFF);
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 1; } else { break 2; }
} while (false);
$t11 = F21::run(($l15) ? (($l4 + 200) & 0xFFFFFFFF) : $l14, 1050886, 5);
$t12 = $t11;
if ($t12) { break 2; }
$t13 = ($l11 < 1);
if ($t13) { break 4; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
break 4;
} while (false);
$t14 = __loadI32((($l15) ? (($l4 + 200) & 0xFFFFFFFF) : $l14));
$l13 = (int)(($t14 === 1819112552));
} while (false);
do {
$t15 = ($l11 < 1);
if ($t15) { break 1; }
F64::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
$t16 = ($l13 === 0);
if ($t16) { continue 1; }
break;
}
$l9 = ($l9 + 4294967192) & 0xFFFFFFFF;
} while (false);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t17;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = $l7 * (0.5);
$l13 = __mul32((($l11 & 0xFFFFFFFF)), 56);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l10 === $l11);
if ($t18) { continue 4; }
do {
do {
if (($addr = $l9 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t19 + $l13) & 0xFFFFFFFF;
$t20 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l12 = $t20;
$t21 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l12 < -6917529027641081856));
$t22 = ((($l15) ? (((($l12 >> 56) & 255)) & 31) : $t21) !== 9);
if ($t22) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = F21::run(($l15) ? $l14 : $t23, 1057087, 9);
$t25 = $t24;
if ($t25) { break 1; }
__storeI64($l6, 0);
__storeI64($l6 + 8, 0);
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI328($l5 + 16, 0);
__storeF64($l4 + 136, $l16);
__storeI64($l4 + 128, 4622945017495814144);
__storeF64($l4 + 120, $l3);
__storeF64($l4 + 112, $l2);
__storeF64($l4 + 104, $l7);
__storeF64($l4 + 96, $l7);
__storeI64($l4 + 168, 4624971637328130867);
__storeI64($l4 + 160, 4624971637328130867);
F693::run(($l4 + 8) & 0xFFFFFFFF, ($l14 + 24) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t27 = ($t26 === 1);
if ($t27) { break 2; }
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = \unpack('e', \pack('q', $t28))[1];
continue 1;
}
} while (false);
break;
}
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return $l7;
}
}
