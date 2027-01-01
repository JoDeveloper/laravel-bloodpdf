<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1751 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1752::run(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l2 + 41) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 8, $t2);
if (($addr = $l2 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 11, $t3);
$l3 = ($l1 + 112) & 0xFFFFFFFF;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l2 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F1746::run($l1);
do {
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l8 < -6917529027641081856));
$t10 = !__ltu64($l7, (($l9) ? (((($l8 >> 56) & 255)) & 31) : $t9));
if ($t10) { break 1; }
do {
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI328U((((($l9) ? $l3 : $t11) + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t12;
$t13 = ($l9 === 47);
if ($t13) { break 1; }
$t14 = ($l9 !== 42);
if ($t14) { break 2; }
} while (false);
__storeI64($l1 + 168, (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1)));
F1752::run(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
if (($addr = $l2 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
if (($addr = $l2 + 40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t17;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t18;
do {
$t19 = ($l9 === 42);
if ($t19) { break 1; }
do {
$t20 = (($l10 & 1) === 0);
if ($t20) { break 1; }
$t21 = ($l11 == (0.0));
if ($t21) { break 1; }
$l6 = $l6 & 1;
$l5 = __fdiv($l5, $l11);
$l4 = __fdiv($l4, $l11);
continue 6;
} while (false);
__storeI328($l0, 0);
break 7;
} while (false);
$t22 = (($l6 & 1) === 0);
if ($t22) { break 3; }
$l6 = $l10 & 1;
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l4 * $t23;
$l4 = $l4 * $l11;
continue 4;
} while (false);
__storeI328($l0, 0);
break 5;
} while (false);
__storeI328($l0 + 24, $l6);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l4);
__storeI328($l0, 1);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 25, $t24);
if (($addr = $l2 + 11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 28, $t25);
break 4;
} while (false);
do {
$t26 = (($l10 & 1) === 0);
if ($t26) { break 1; }
$l5 = $l5 * $l11;
$l4 = $l4 * $l11;
$l6 = 0;
continue 2;
} while (false);
break;
}
__storeI328($l0, 0);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
}
}
