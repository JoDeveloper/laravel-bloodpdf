<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1894 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
if (($addr = $l2 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((($t3 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t4;
$t5 = !(($l1 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI328U((((($t6 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l2 = (int)(($t7 === 20));
break 6;
} while (false);
F1895::run(($l3 + 280) & 0xFFFFFFFF, $l0, $l1, 1234056);
if (($addr = $l3 + 280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 2; }
break 3;
} while (false);
F48::run(1789992039, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 328, $t10);
if (($addr = $l3 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 320, $t11);
if (($addr = $l3 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 312, $t12);
F65::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 312) & 0xFFFFFFFF);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t13;
__storeI64($l3 + 216, $l4);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 208, $t14);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 200, $t15);
do {
if (($addr = $l3 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 < 1);
if ($t17) { break 1; }
F64::run(($l3 + 312) & 0xFFFFFFFF);
} while (false);
F1744::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF);
$l2 = 0;
__storeI32($l3 + 156, 0);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
__storeI64($l3 + 168, $l5);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
__storeI64($l3 + 160, $l6);
if (($addr = $l3 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
__storeI32($l3 + 152, $l7);
do {
$t21 = ($l4 < 1);
if ($t21) { break 1; }
F64::run(($l3 + 200) & 0xFFFFFFFF);
} while (false);
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t22 = ((($l8) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 4);
if ($t22) { break 1; }
$t23 = __loadI32((($l8) ? (($l3 + 152) & 0xFFFFFFFF) : $l7));
$l2 = (int)(($t23 === 1701736302));
} while (false);
do {
$t24 = ($l5 < 1);
if ($t24) { break 1; }
F64::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
$t25 = $l2;
if ($t25) { break 2; }
} while (false);
F1895::run(($l3 + 224) & 0xFFFFFFFF, $l0, $l1, 1247592);
do {
if (($addr = $l3 + 224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
if (($addr = $l3 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 272, $t28);
if (($addr = $l3 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 264, $t29);
if (($addr = $l3 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 256, $t30);
F1896::run(($l3 + 128) & 0xFFFFFFFF, ($l3 + 256) & 0xFFFFFFFF);
do {
if (($addr = $l3 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 < 1);
if ($t32) { break 1; }
F64::run(($l3 + 256) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t33;
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t34;
$l5 = $l10;
if (($addr = $l3 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t35;
$l2 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l5 === 0);
if ($t36) { break 2; }
do {
do {
$t37 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l4 = $t37;
$t38 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l1 = (int)(($l4 < -6917529027641081856));
$t39 = ((($l1) ? (((($l4 >> 56) & 255)) & 31) : $t38) !== 7);
if ($t39) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t41 = F21::run(($l1) ? $l2 : $t40, 1050086, 7);
$t42 = $t41;
if ($t42) { break 1; }
F65::run(($l3 + 32) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t43;
__storeI64($l3 + 192, $l6);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 184, $t44);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 176, $t45);
F1744::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
__storeI32($l3 + 108, 0);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t46;
__storeI64($l3 + 120, $l4);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t47;
__storeI64($l3 + 112, $l11);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t48;
__storeI32($l3 + 104, $l0);
do {
$t49 = ($l6 < 1);
if ($t49) { break 1; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$l7 = (int)(($l4 < -6917529027641081856));
$t50 = ((($l7) ? (((($l4 >> 56) & 255)) & 31) : $l11) !== 4);
if ($t50) { break 1; }
$t51 = __loadI32((($l7) ? (($l3 + 104) & 0xFFFFFFFF) : $l0));
$l1 = (int)(($t51 === 1701736302));
} while (false);
do {
$t52 = ($l4 < 1);
if ($t52) { break 1; }
F64::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
$t53 = $l1;
if ($t53) { break 2; }
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l2 = ($l2 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F323::run($l8, $l10, $l9);
break 3;
} while (false);
F323::run($l8, $l10, $l9);
} while (false);
$l2 = 0;
break 2;
} while (false);
$l2 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
return $l2;
}
}
