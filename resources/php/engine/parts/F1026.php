<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1026 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 88) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l4 + 152, $l5);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 144, $t1);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 136, $t2);
F670::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
if (($addr = $l4 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 136) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 220, $l8);
__storeI32($l4 + 216, $l9);
__storeI64($l4 + 232, $l6);
__storeI64($l4 + 224, $l7);
do {
do {
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = ($l8) ? (((($l6 >> 56) & 255)) & 31) : $l7;
$t8 = ($l7 !== 6);
if ($t8) { break 1; }
$t9 = F21::run(($l8) ? (($l4 + 216) & 0xFFFFFFFF) : $l9, 1055763, 6);
$t10 = $t9;
if ($t10) { break 1; }
do {
$t11 = ($l6 < 1);
if ($t11) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 3050, 257);
__storeI64($l0 + 2816, 4608533498688228557);
$l9 = 1;
break 2;
} while (false);
do {
do {
do {
$t12 = F887::run(($l4 + 216) & 0xFFFFFFFF, 1246584);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$l6 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$t14 = (($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t14) { break 2; }
F67::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF, 0, $l6);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t15;
__storeI64($l4 + 128, $l6);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 120, $t16);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 112, $t17);
do {
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
F889::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t21;
do {
$t22 = ($l6 < 1);
if ($t22) { break 1; }
F64::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$t23 = ($l7 !== 1);
if ($t23) { break 4; }
$l10 = \unpack('e', \pack('q', $l5))[1];
$t24 = ($l10 < (0.0));
if ($t24) { break 4; }
__storeI3216($l0 + 3050, 0);
__storeF64($l0 + 2816, $l2 * (__fdiv($l10, (100.0))));
$l9 = 1;
break 4;
} while (false);
F889::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 216) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t27;
$l2 = \unpack('e', \pack('q', $l6))[1];
do {
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
$t30 = ($l2 < (0.0));
if ($t30) { break 3; }
$l9 = 1;
__storeI3216($l0 + 3050, 1);
__storeI64($l0 + 2816, $l6);
break 4;
} while (false);
$t31 = F887::run(($l4 + 216) & 0xFFFFFFFF, 1244328);
$l9 = $t31;
do {
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
do {
$t34 = (($l9 & 1) === 0);
if ($t34) { break 1; }
F888::run(($l4 + 192) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
if (($addr = $l4 + 208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = $t37 & 1;
if ($t38) { break 1; }
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t39;
$t40 = ($l2 < (0.0));
if ($t40) { break 3; }
$l9 = 1;
__storeI3216($l0 + 3050, 1);
__storeF64($l0 + 2816, $l2);
break 4;
} while (false);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1235::run(($l4 + 160) & 0xFFFFFFFF, $l1, $l2, $t41, $t42, $t43, $t44, $t45, $t46, $t47, $t48, 0.0, 0.0);
if (($addr = $l4 + 160) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = ($t49 !== 1);
if ($t50) { break 2; }
$l9 = 0;
if (($addr = $l4 + 184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$t52 = ($t51 !== 1);
if ($t52) { break 3; }
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t53;
$t54 = (((int)(($l2 >= (0.0)))) === 0);
if ($t54) { break 3; }
__storeI3216($l0 + 3050, 0);
__storeF64($l0 + 2816, $l2);
$l9 = 1;
break 3;
} while (false);
F45::run(15334626, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
return $l9;
}
}
