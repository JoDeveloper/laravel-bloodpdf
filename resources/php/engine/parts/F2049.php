<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2049 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l10 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($l11 < -6917529027641081856));
$l13 = ($l12) ? (((($l11 >> 56) & 255)) & 31) : $t1;
$l14 = ($l13 & 0xFFFFFFFF);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($l12) ? $l3 : $t2;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t4;
F873::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l12);
if (($addr = $l10 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t5;
__storeI64($l10 + 112, $l16);
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 104, $t6);
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 96, $t7);
F1744::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF);
__storeI32($l10 + 76, 0);
if (($addr = $l10 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
__storeI64($l10 + 88, $l11);
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t9;
__storeI64($l10 + 80, $l17);
if (($addr = $l10 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t10;
__storeI32($l10 + 72, $l18);
do {
$t11 = ($l16 < 1);
if ($t11) { break 1; }
F64::run(($l10 + 96) & 0xFFFFFFFF);
} while (false);
$l19 = (int)(($l11 < -6917529027641081856));
$l16 = ($l19) ? (((($l11 >> 56) & 255)) & 31) : $l17;
$l3 = (int)(($l16 === $l13));
do {
$t12 = ($l16 !== $l13);
if ($t12) { break 1; }
$t13 = ($l13 === 0);
if ($t13) { break 1; }
$t14 = F21::run(($l19) ? (($l10 + 72) & 0xFFFFFFFF) : $l18, $l15, $l14);
$l3 = (int)(($t14 === 0));
} while (false);
do {
$t15 = ($l11 < 1);
if ($t15) { break 1; }
F64::run(($l10 + 72) & 0xFFFFFFFF);
} while (false);
do {
do {
$t16 = ($l3 === 0);
if ($t16) { break 1; }
F1895::run(($l10 + 120) & 0xFFFFFFFF, $l0, $l12, $l4);
if (($addr = $l10 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = $t17;
if ($t18) { break 2; }
} while (false);
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l10 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 168, $t19);
if (($addr = $l10 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 160, $t20);
if (($addr = $l10 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 152, $t21);
$t22 = $l5 & 1;
if ($t22) { break 2; }
$t23 = F2041::run(($l10 + 152) & 0xFFFFFFFF, $l8);
$l8 = $t23;
if (($addr = $l10 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = ($t24 > 0);
if ($t25) { break 3; }
break 4;
} while (false);
$l8 = ($l5 & 1) ? $l7 : $l8;
break 3;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1982::run(($l10 + 8) & 0xFFFFFFFF, ($l10 + 152) & 0xFFFFFFFF, $l6, $l9, $t26);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t27;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t28;
do {
if (($addr = $l10 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l10 + 152) & 0xFFFFFFFF);
} while (false);
$l8 = (($l2 === 0)) ? $l7 : (\unpack('e', \pack('q', $l11))[1]);
break 2;
} while (false);
F64::run(($l10 + 152) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 176) & 0xFFFFFFFF;
return $l8;
}
}
