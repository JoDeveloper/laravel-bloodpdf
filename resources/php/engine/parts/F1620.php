<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1620 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F666::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 1246992);
$l4 = 0;
do {
do {
if (($addr = $l3 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 200, $t2);
if (($addr = $l3 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 192, $t3);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 184, $t4);
F65::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l3 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
if (($addr = $l3 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t8;
do {
if (($addr = $l3 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 176, $l5);
__storeI64($l3 + 168, $l6);
__storeI32($l3 + 164, $l1);
__storeI32($l3 + 160, $l2);
do {
do {
$t11 = F887::run(($l3 + 160) & 0xFFFFFFFF, 1246584);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$l7 = (($l5 >> 56) & 255);
$l1 = (int)(($l5 < -6917529027641081856));
$t13 = __ltu64(1, (($l1) ? ($l7 & 30) : $l6));
if ($t13) { break 2; }
} while (false);
$t14 = ($l5 < 1);
if ($t14) { break 2; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI32($l3 + 92, 0);
__storeI64($l3 + 104, (($l5 === 0)) ? 0 : -5764607523034234880);
__storeI32($l3 + 88, ($l1) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
$l5 = ($l1) ? ($l7 & 31) : $l6;
__storeI64($l3 + 96, $l5);
F521::run(($l3 + 40) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, 0, (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1)), 1, 3779974415);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 128, $t15);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 120, $t16);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 112, $t17);
F65::run(($l3 + 16) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
__storeI64($l3 + 152, $l5);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 144, $t19);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 136, $t20);
do {
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
F889::run($l3, ($l3 + 136) & 0xFFFFFFFF);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t23;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t24;
do {
$t25 = ($l5 < 1);
if ($t25) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
$l5 = 0;
$t26 = ($l7 !== 1);
if ($t26) { break 2; }
$l2 = (int)(((\unpack('e', \pack('q', $l6))[1]) > (0.0)));
$l5 = ($l2) ? $l6 : 0;
$l4 = $l2;
break 2;
} while (false);
$l5 = 0;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
