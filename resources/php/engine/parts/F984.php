<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F984 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l4 = ($__bloodpdfEngineG0 - 3488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 1376, 0);
__storeI64($l4 + 1368, 0);
__storeI64($l4 + 1360, 0);
__storeI64($l4 + 1352, 0);
__storeI64($l4 + 1320, 0);
__storeI64($l4 + 1328, 0);
__storeI64($l4 + 1336, 0);
__storeI64($l4 + 1344, 0);
__storeI64($l4 + 1264, 0);
__storeI64($l4 + 1272, 0);
__storeI64($l4 + 1280, 0);
__storeI64($l4 + 1288, 0);
do {
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
$l7 = ($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t3;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
if (($addr = $l7 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t5;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
if (($addr = $l7 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
$t8 = F980::run($l0, $l1);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 2; }
__storeI64($l4 + 3400, 0);
__storeI64($l4 + 3392, 6);
__storeI32($l4 + 3388, 0);
__storeI32($l4 + 3384, 1051721);
__storeI64($l4 + 3376, 0);
__storeI64($l4 + 3368, 5);
__storeI32($l4 + 3364, 0);
__storeI32($l4 + 3360, 1056482);
$l13 = (($l4 + 3312) & 0xFFFFFFFF) | 4;
$l7 = ($l4 + 3360) & 0xFFFFFFFF;
$l14 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t10 = ($l14 === 0);
if ($t10) { break 1; }
F666::run(($l4 + 1352) & 0xFFFFFFFF, $l0, $l1, $l7);
do {
do {
if (($addr = $l4 + 1352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = $t11;
if ($t12) { break 1; }
$l15 = 0;
$l16 = 0;
$l17 = 1097352;
$l18 = 0;
break 2;
} while (false);
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t13;
if (($addr = $l4 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t14;
if (($addr = $l4 + 1364) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t15;
if (($addr = $l4 + 1360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t16;
} while (false);
__storeI64($l4 + 1376, 0);
__storeI64($l4 + 1368, 0);
__storeI64($l4 + 1360, 0);
__storeI64($l4 + 1352, 0);
__storeI64($l4 + 2048, $l18);
__storeI64($l4 + 2040, $l15);
__storeI32($l4 + 2036, $l16);
__storeI32($l4 + 2032, $l17);
F65::run(($l4 + 1072) & 0xFFFFFFFF, ($l4 + 2032) & 0xFFFFFFFF);
if (($addr = $l4 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t17;
if (($addr = $l4 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t18;
if (($addr = $l4 + 1076) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t19;
if (($addr = $l4 + 1072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t20;
do {
if (($addr = $l4 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 < 1);
if ($t22) { break 1; }
F64::run(($l4 + 2032) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3340, $l16);
__storeI32($l4 + 3336, $l17);
__storeI64($l4 + 3352, $l15);
__storeI64($l4 + 3344, $l18);
do {
do {
$t23 = (((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l18) === 0);
if ($t23) { break 1; }
$t24 = F66::run(($l4 + 3336) & 0xFFFFFFFF, 1233312);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 2; }
} while (false);
$t26 = ($l15 < 1);
if ($t26) { break 4; }
$l16 = ($l4 + 3336) & 0xFFFFFFFF;
break 3;
} while (false);
F889::run(($l4 + 1056) & 0xFFFFFFFF, ($l4 + 3336) & 0xFFFFFFFF);
do {
do {
if (($addr = $l4 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = (((int)(($t27 === 0))) === 0);
if ($t28) { break 1; }
$l16 = ($l4 + 3336) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l4 + 3312, 1097352);
F191::run(($l4 + 3336) & 0xFFFFFFFF, ($l4 + 3312) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l4 + 3336) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3312) & 0xFFFFFFFF, 1050208, 2, 1879813331);
$l16 = ($l4 + 3312) & 0xFFFFFFFF;
} while (false);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t31;
__storeI64($l4 + 2096, $l15);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t32;
__storeI64($l4 + 2088, $l18);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t33;
__storeI64($l4 + 2080, $l19);
__storeI64($l4 + 3288, $l19);
__storeI64($l4 + 3296, $l18);
__storeI64($l4 + 3304, $l15);
F2136::run($l3, $l7, ($l4 + 2080) & 0xFFFFFFFF, 0);
if (($addr = $l4 + 3304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t34 <= 0);
if ($t35) { break 3; }
$l16 = ($l4 + 3288) & 0xFFFFFFFF;
break 2;
} while (false);
F2137::run(($l4 + 3360) & 0xFFFFFFFF);
break 5;
} while (false);
F64::run($l16);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(939906665, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t36 = (($l8 & 1) === 0);
if ($t36) { break 1; }
$l1 = ($l4 + 3456) & 0xFFFFFFFF;
$l13 = (($l4 + 3216) & 0xFFFFFFFF) | 4;
$l14 = $l9;
$l15 = $l10;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l14 === 0);
if ($t37) { break 3; }
F2138::run(($l4 + 136) & 0xFFFFFFFF, $l0, $l15);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t38;
__storeI64($l4 + 2024, $l19);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2016, $t39);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2008, $t40);
F670::run(($l4 + 112) & 0xFFFFFFFF, ($l4 + 2008) & 0xFFFFFFFF);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t41;
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t42;
if (($addr = $l4 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t43;
if (($addr = $l4 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t44;
do {
$t45 = ($l19 < 1);
if ($t45) { break 1; }
F64::run(($l4 + 2008) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3280, $l18);
__storeI64($l4 + 3272, $l5);
__storeI32($l4 + 3268, $l16);
__storeI32($l4 + 3264, $l17);
__storeI64($l4 + 2000, 0);
__storeI64($l4 + 1992, 118);
__storeI32($l4 + 1984, 1085412);
__storeI32($l4 + 1988, 0);
do {
do {
do {
$t46 = F63::run(($l4 + 1984) & 0xFFFFFFFF, ($l4 + 3264) & 0xFFFFFFFF);
$l17 = $t46;
$t47 = (($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < __s32(0));
if ($t47) { break 1; }
F2042::run(($l4 + 40) & 0xFFFFFFFF, $l0, $l15);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1976, $t48);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1968, $t49);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1960, $t50);
F65::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 1960) & 0xFFFFFFFF);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t51;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t52;
if (($addr = $l4 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t53;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t54;
do {
if (($addr = $l4 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 < 1);
if ($t56) { break 1; }
F64::run(($l4 + 1960) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3256, $l19);
__storeI64($l4 + 3248, $l5);
__storeI32($l4 + 3244, $l16);
__storeI32($l4 + 3240, $l11);
$l11 = ($l4 + 3240) & 0xFFFFFFFF;
do {
$t57 = ($l17 >= 3);
if ($t57) { break 1; }
F889::run($l4, ($l4 + 3240) & 0xFFFFFFFF);
do {
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
if (($addr = $l4 + 3256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t60;
if (($addr = $l4 + 3248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t61;
if (($addr = $l4 + 3244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t62;
break 2;
} while (false);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l4 + 3216, 1097352);
F191::run(($l4 + 3240) & 0xFFFFFFFF, ($l4 + 3216) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run(($l4 + 3240) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 3216) & 0xFFFFFFFF, 1050208, 2, 1879813331);
$l11 = ($l4 + 3216) & 0xFFFFFFFF;
if (($addr = $l4 + 3232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t65;
if (($addr = $l4 + 3224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t66;
if (($addr = $l4 + 3220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t67;
} while (false);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t68;
if (($addr = $l4 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t69;
__storeI64($l4 + 3424, $l20);
if (($addr = $l4 + 3272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3416, $t70);
if (($addr = $l4 + 3264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3408, $t71);
do {
do {
$t72 = ($l20 > 0);
if ($t72) { break 1; }
$t73 = ($l20 !== -5764607523034234880);
if ($t73) { break 2; }
} while (false);
F73::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI32($l1 + 16, 0);
__storeI328($l4 + 3480, 1);
__storeI64($l4 + 3448, $l19);
__storeI64($l4 + 3440, $l5);
__storeI32($l4 + 3436, $l16);
__storeI32($l4 + 3432, $l17);
__storeI32($l4 + 3476, $l7);
$t74 = F74::run($l3, 80, 1820341023);
__copy($__bloodpdfEngineM, $t74, ($l4 + 3408) & 0xFFFFFFFF, 80);
$t75 = ($l18 >= 1);
if ($t75) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 1952, 0);
__storeI64($l4 + 1944, 400);
__storeI32($l4 + 1940, 0);
__storeI32($l4 + 1936, 1074362);
do {
$t76 = F383::run(($l4 + 1936) & 0xFFFFFFFF, ($l4 + 3264) & 0xFFFFFFFF);
$t77 = $t76 & 1;
if ($t77) { break 1; }
$t78 = ($l18 >= 1);
if ($t78) { break 2; }
break 3;
} while (false);
F2042::run(($l4 + 88) & 0xFFFFFFFF, $l0, $l15);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1928, $t79);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1920, $t80);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1912, $t81);
F65::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 1912) & 0xFFFFFFFF);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t82;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t83;
if (($addr = $l4 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t84;
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t85;
do {
if (($addr = $l4 + 1928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 < 1);
if ($t87) { break 1; }
F64::run(($l4 + 1912) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3196, $l16);
__storeI32($l4 + 3192, $l17);
__storeI64($l4 + 3208, $l19);
__storeI64($l4 + 3200, $l5);
do {
$t88 = (((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l5) === 0);
if ($t88) { break 1; }
F2136::run($l3, ($l4 + 3264) & 0xFFFFFFFF, ($l4 + 3192) & 0xFFFFFFFF, $l7);
do {
$t89 = ($l19 < 1);
if ($t89) { break 1; }
F64::run(($l4 + 3192) & 0xFFFFFFFF);
} while (false);
$t90 = ($l18 >= 1);
if ($t90) { break 2; }
break 3;
} while (false);
do {
$t91 = ($l19 < 1);
if ($t91) { break 1; }
F64::run(($l4 + 3192) & 0xFFFFFFFF);
} while (false);
$t92 = ($l18 < 1);
if ($t92) { break 2; }
} while (false);
F64::run(($l4 + 3264) & 0xFFFFFFFF);
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t93;
$t94 = !(($l12 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t94) { break 1; }
$l21 = 0;
__storeI32($l4 + 3188, 0);
__storeI64($l4 + 3164, 0);
__storeI32($l4 + 3160, 1097352);
__storeI64($l4 + 3172, 0);
__storeI32($l4 + 3180, 0);
__storeI64($l4 + 3140, 0);
__storeI32($l4 + 3136, 1097352);
__storeI64($l4 + 3148, 0);
__storeI32($l4 + 3156, 0);
__storeI64($l4 + 1256, -5764607523034234880);
__storeI32($l4 + 1244, 0);
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t95;
$l7 = ($l13 + ((($l12 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t97;
$l16 = (int)(($l15 < -6917529027641081856));
$l12 = ($l16) ? $l7 : $t96;
__storeI32($l4 + 1240, $l12);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = ($l16) ? (((($l15 >> 56) & 255)) & 31) : $t98;
__storeI64($l4 + 1248, $l19);
$l22 = 1;
do {
$t99 = F383::run(1230440, ($l4 + 1240) & 0xFFFFFFFF);
$t100 = $t99 & 1;
if ($t100) { break 1; }
$l22 = 0;
$t101 = ($l19 !== 5);
if ($t101) { break 1; }
$l22 = 0;
$t102 = F21::run($l12, 1050608, 5);
$t103 = $t102;
if ($t103) { break 1; }
F666::run(($l4 + 1320) & 0xFFFFFFFF, $l0, $l1, 1246128);
do {
do {
if (($addr = $l4 + 1320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$t105 = $t104;
if ($t105) { break 1; }
$l7 = 0;
$l16 = 1097352;
$l15 = 0;
$l14 = 0;
break 2;
} while (false);
if (($addr = $l4 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t106;
if (($addr = $l4 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t107;
if (($addr = $l4 + 1332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t108;
if (($addr = $l4 + 1328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t109;
} while (false);
__storeI64($l4 + 1344, 0);
__storeI64($l4 + 1336, 0);
__storeI64($l4 + 1328, 0);
__storeI64($l4 + 1320, 0);
__storeI64($l4 + 1904, $l14);
__storeI64($l4 + 1896, $l15);
__storeI32($l4 + 1892, $l7);
__storeI32($l4 + 1888, $l16);
F65::run(($l4 + 1032) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF);
if (($addr = $l4 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t110;
__storeI64($l4 + 1880, $l14);
if (($addr = $l4 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1872, $t111);
if (($addr = $l4 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1864, $t112);
do {
if (($addr = $l4 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t114 = ($t113 < 1);
if ($t114) { break 1; }
F64::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
F670::run(($l4 + 1008) & 0xFFFFFFFF, ($l4 + 1864) & 0xFFFFFFFF);
if (($addr = $l4 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t115;
__storeI64($l4 + 1312, $l15);
if (($addr = $l4 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t116;
__storeI64($l4 + 1304, $l18);
if (($addr = $l4 + 1012) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 1300, $t117);
if (($addr = $l4 + 1008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t118;
__storeI32($l4 + 1296, $l7);
do {
$t119 = ($l14 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 1864) & 0xFFFFFFFF);
} while (false);
$l22 = 0;
do {
$l16 = (int)(($l15 < -6917529027641081856));
$t120 = ((($l16) ? (((($l15 >> 56) & 255)) & 31) : $l18) !== 5);
if ($t120) { break 1; }
$t121 = F21::run(($l16) ? (($l4 + 1296) & 0xFFFFFFFF) : $l7, 1058916, 5);
$l22 = (int)(($t121 === 0));
} while (false);
$t122 = ($l15 < 1);
if ($t122) { break 1; }
F64::run(($l4 + 1296) & 0xFFFFFFFF);
} while (false);
do {
$t123 = $l9;
if ($t123) { break 1; }
$l23 = 0.0;
$l7 = 0;
$l10 = 0;
$l9 = 0;
break 3;
} while (false);
$l16 = (($l10 * 12) & 0xFFFFFFFF);
$l24 = ($l2 + 2312) & 0xFFFFFFFF;
$l25 = ((($l4 + 2624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = ($l20 & 0xFFFFFFFF);
$l26 = (($l4 + 2920) & 0xFFFFFFFF) | 4;
$l27 = (($l4 + 2824) & 0xFFFFFFFF) | 4;
$l28 = (($l4 + 2776) & 0xFFFFFFFF) | 4;
$l29 = (($l4 + 2576) & 0xFFFFFFFF) | 4;
$l14 = $l9;
$l15 = $l10;
$l30 = (\is_int($v64 = $l19 + -2) ? $v64 : __add64($l19, -2));
$l21 = 0;
$l31 = 0;
$l32 = 0;
$l10 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t124 = ($l14 === 0);
if ($t124) { break 1; }
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t126 = !(($l15 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN));
if ($t126) { break 1; }
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t128 = __loadI32((($t127 + $l16) & 0xFFFFFFFF));
$l7 = $t128;
$t129 = ($l7 >= $l8);
if ($t129) { break 2; }
__storeI64($l4 + 1856, 0);
__storeI64($l4 + 1848, 165);
__storeI32($l4 + 1844, 0);
__storeI32($l4 + 1840, 1084482);
__storeI64($l4 + 1232, -5764607523034234880);
__storeI32($l4 + 1220, 0);
$l7 = ($l13 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t131;
$l17 = (int)(($l18 < -6917529027641081856));
__storeI32($l4 + 1216, ($l17) ? $l7 : $t130);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1224, ($l17) ? (((($l18 >> 56) & 255)) & 31) : $t132);
$t133 = F63::run(($l4 + 1840) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF);
$l7 = $t133;
$t134 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < __s32(0));
if ($t134) { break 39; }
F2042::run(($l4 + 984) & 0xFFFFFFFF, $l0, $l15);
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t135;
__storeI64($l4 + 3128, $l18);
if (($addr = $l4 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3120, $t136);
if (($addr = $l4 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3112, $t137);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t138 = $l7;
if ($t138 === 0) { break 1; } elseif ($t138 === 1) { break 2; } elseif ($t138 === 2) { break 15; } elseif ($t138 === 3) { break 3; } elseif ($t138 === 4) { break 4; } elseif ($t138 === 5) { break 5; } elseif ($t138 === 6) { break 6; } elseif ($t138 === 7) { break 8; } elseif ($t138 === 8) { break 7; } elseif ($t138 === 9) { break 10; } elseif ($t138 === 10) { break 16; } elseif ($t138 === 11) { break 17; } elseif ($t138 === 12) { break 18; } elseif ($t138 === 13) { break 11; } elseif ($t138 === 14) { break 12; } elseif ($t138 === 15) { break 12; } elseif ($t138 === 16) { break 12; } elseif ($t138 === 17) { break 12; } elseif ($t138 === 18) { break 13; } elseif ($t138 === 19) { break 13; } elseif ($t138 === 20) { break 19; } elseif ($t138 === 21) { break 14; } else { break 20; }
} while (false);
F65::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t139;
__storeI64($l4 + 3104, $l18);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t140;
__storeI64($l4 + 3096, $l33);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3088, $t141);
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = ($t142 < 1);
if ($t143) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
do {
$t144 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0);
if ($t144) { break 1; }
do {
if (($addr = $l2 + 2328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t146 = ($t145 < 1);
if ($t146) { break 1; }
F64::run($l24);
} while (false);
if (($addr = $l4 + 3104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 16, $t147);
if (($addr = $l4 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 8, $t148);
if (($addr = $l4 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24, $t149);
break 59;
} while (false);
$t150 = ($l18 < 1);
if ($t150) { break 58; }
F64::run(($l4 + 3088) & 0xFFFFFFFF);
break 58;
} while (false);
F65::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t151;
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t152;
if (($addr = $l4 + 420) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t153;
if (($addr = $l4 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t154;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t156 = ($t155 < 1);
if ($t156) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1824, $l18);
__storeI32($l4 + 1820, $l7);
__storeI32($l4 + 1816, $l17);
__storeI64($l4 + 1832, $l33);
F670::run(($l4 + 392) & 0xFFFFFFFF, ($l4 + 1816) & 0xFFFFFFFF);
if (($addr = $l4 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t157;
if (($addr = $l4 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t158;
if (($addr = $l4 + 396) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t159;
if (($addr = $l4 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t160;
do {
$t161 = ($l33 < 1);
if ($t161) { break 1; }
F64::run(($l4 + 1816) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 3068, $l17);
__storeI32($l4 + 3064, $l7);
__storeI64($l4 + 3080, $l18);
__storeI64($l4 + 3072, $l34);
$l17 = 0;
do {
$l35 = (int)(($l18 < -6917529027641081856));
$l33 = __add64((($l35) ? (((($l18 >> 56) & 255)) & 31) : $l34), -3);
$t162 = ((1 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t162) { break 1; }
do {
do {
$t163 = ($l33 & 0xFFFFFFFF);
if ($t163 === 0) { break 1; } elseif ($t163 === 1) { break 2; } else { break 1; }
} while (false);
do {
$l7 = ($l35) ? (($l4 + 3064) & 0xFFFFFFFF) : $l7;
$t164 = F21::run($l7, 1055395, 3);
$t165 = ($t164 === 0);
if ($t165) { break 1; }
$t166 = F21::run($l7, 1053247, 3);
$t167 = $t166;
if ($t167) { break 3; }
do {
$t168 = ($l18 < 1);
if ($t168) { break 1; }
F64::run(($l4 + 3064) & 0xFFFFFFFF);
} while (false);
__storeI3216($l2 + 3104, 0);
$l10 = 1;
break 60;
} while (false);
do {
$t169 = ($l18 < 1);
if ($t169) { break 1; }
F64::run(($l4 + 3064) & 0xFFFFFFFF);
} while (false);
$l10 = 1;
__storeI3216($l2 + 3104, 1);
break 59;
} while (false);
$t170 = __loadI32((($l35) ? (($l4 + 3064) & 0xFFFFFFFF) : $l7));
$l17 = (int)(($t170 === 1869903201));
} while (false);
do {
$t171 = ($l18 < 1);
if ($t171) { break 1; }
F64::run(($l4 + 3064) & 0xFFFFFFFF);
} while (false);
$t172 = ($l17 === 0);
if ($t172) { break 57; }
$l10 = 1;
__storeI328($l2 + 3105, 1);
break 57;
} while (false);
F65::run(($l4 + 576) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t173;
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t174;
if (($addr = $l4 + 580) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t175;
if (($addr = $l4 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t176;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t178 = ($t177 < 1);
if ($t178) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1752, $l18);
__storeI32($l4 + 1748, $l7);
__storeI32($l4 + 1744, $l17);
__storeI64($l4 + 1760, $l33);
F670::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 1744) & 0xFFFFFFFF);
if (($addr = $l4 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t179;
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t180;
if (($addr = $l4 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t181;
if (($addr = $l4 + 552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t182;
do {
$t183 = ($l33 < 1);
if ($t183) { break 1; }
F64::run(($l4 + 1744) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3008, $l18);
__storeI64($l4 + 3000, $l34);
__storeI32($l4 + 2996, $l17);
__storeI32($l4 + 2992, $l7);
$t184 = ((5 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t184) { break 49; }
do {
do {
do {
$t185 = ($l30 & 0xFFFFFFFF);
if ($t185 === 0) { break 1; } elseif ($t185 === 1) { break 52; } elseif ($t185 === 2) { break 52; } elseif ($t185 === 3) { break 2; } elseif ($t185 === 4) { break 52; } elseif ($t185 === 5) { break 3; } else { break 1; }
} while (false);
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 !== 29288);
if ($t187) { break 51; }
do {
if (($addr = $l4 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F64::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3152, $t190);
if (($addr = $l4 + 3000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3144, $t191);
if (($addr = $l4 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3136, $t192);
break 58;
} while (false);
$t193 = F21::run($l12, 1058726, 5);
$t194 = ($t193 === 0);
if ($t194) { break 51; }
break 50;
} while (false);
$t195 = F21::run($l12, 1054473, 7);
$t196 = $t195;
if ($t196) { break 49; }
$l17 = (int)(($l18 < -6917529027641081856));
$l33 = __add64((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34), -3);
$t197 = ((3 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t197) { break 49; }
$l17 = ($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7;
do {
do {
do {
$t198 = ($l33 & 0xFFFFFFFF);
if ($t198 === 0) { break 1; } elseif ($t198 === 1) { break 52; } elseif ($t198 === 2) { break 52; } elseif ($t198 === 3) { break 2; } else { break 1; }
} while (false);
$t199 = F21::run($l17, 1054172, 3);
$t200 = $t199;
if ($t200) { break 51; }
break 2;
} while (false);
$t201 = F21::run($l17, 1055137, 6);
$t202 = $t201;
if ($t202) { break 50; }
} while (false);
F2139::run($l3, 1230656, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t203 = ($l18 < 1);
if ($t203) { break 56; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 56;
} while (false);
__storeI64($l4 + 1208, -5764607523034234880);
__storeI64($l4 + 1200, $l19);
__storeI32($l4 + 1196, 0);
__storeI32($l4 + 1192, $l12);
$t204 = F383::run(1230104, ($l4 + 1192) & 0xFFFFFFFF);
$t205 = $t204 & 1;
if ($t205) { break 47; }
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t207 = ($t206 < 1);
if ($t207) { break 55; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 55;
} while (false);
__storeI64($l4 + 1184, -5764607523034234880);
__storeI64($l4 + 1176, $l19);
__storeI32($l4 + 1172, 0);
__storeI32($l4 + 1168, $l12);
$t208 = F383::run(1230272, ($l4 + 1168) & 0xFFFFFFFF);
$t209 = $t208 & 1;
if ($t209) { break 45; }
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t211 = ($t210 < 1);
if ($t211) { break 54; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 54;
} while (false);
$t212 = ($l19 === 5);
if ($t212) { break 40; }
break 41;
} while (false);
__storeI64($l4 + 1160, -5764607523034234880);
__storeI64($l4 + 1152, $l19);
__storeI32($l4 + 1148, 0);
__storeI32($l4 + 1144, $l12);
$t213 = F383::run(1230512, ($l4 + 1144) & 0xFFFFFFFF);
$t214 = (($t213 & 1) === 0);
if ($t214) { break 2; }
break 38;
} while (false);
__storeI64($l4 + 1136, -5764607523034234880);
__storeI64($l4 + 1128, $l19);
__storeI32($l4 + 1124, 0);
__storeI32($l4 + 1120, $l12);
$t215 = F383::run(1229960, ($l4 + 1120) & 0xFFFFFFFF);
$t216 = $t215 & 1;
if ($t216) { break 37; }
} while (false);
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t218 = ($t217 < 1);
if ($t218) { break 50; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 50;
} while (false);
$t219 = ($l19 === 5);
if ($t219) { break 30; }
$t220 = ($l19 !== 3);
if ($t220) { break 32; }
$t221 = F21::run($l12, 1056982, 3);
$t222 = $t221;
if ($t222) { break 32; }
$l23 = 0.0;
break 31;
} while (false);
$t223 = ($l19 === 5);
if ($t223) { break 16; }
break 17;
} while (false);
do {
do {
do {
do {
$t224 = ($l19 !== 4);
if ($t224) { break 1; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t226 = ($t225 !== 2036625250);
if ($t226) { break 1; }
F2140::run(($l4 + 896) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t227;
if (($addr = $l4 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t228;
if (($addr = $l4 + 900) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t229;
if (($addr = $l4 + 896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t230;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t232 = ($t231 < 1);
if ($t232) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2604, $l17);
__storeI32($l4 + 2600, $l35);
__storeI64($l4 + 2616, $l18);
__storeI64($l4 + 2608, $l33);
$t233 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0);
if ($t233) { break 2; }
$t234 = ($l7 + 4294967282) & 0xFFFFFFFF;
if ($t234 === 0) { break 4; } elseif ($t234 === 1) { break 3; } elseif ($t234 === 2) { break 4; } else { break 3; }
} while (false);
$t235 = ($l18 < 1);
if ($t235) { break 50; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 50;
} while (false);
$t236 = ($l18 < 1);
if ($t236) { break 49; }
F64::run(($l4 + 2600) & 0xFFFFFFFF);
break 49;
} while (false);
F2139::run($l3, 1230224, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230488, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t237 = ($l18 < 1);
if ($t237) { break 48; }
F64::run(($l4 + 2600) & 0xFFFFFFFF);
break 48;
} while (false);
F2139::run($l3, 1230584, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229672, ($l4 + 2600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t238 = ($l18 < 1);
if ($t238) { break 47; }
F64::run(($l4 + 2600) & 0xFFFFFFFF);
break 47;
} while (false);
do {
do {
$t239 = ($l22 === 0);
if ($t239) { break 1; }
F2141::run(($l4 + 944) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t240;
if (($addr = $l4 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t241;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t243 = ($t242 < 1);
if ($t243) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t244 = ($l18 !== 1);
if ($t244) { break 48; }
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
__storeI32($l4 + 2576, 1097352);
F2142::run(($l4 + 920) & 0xFFFFFFFF, \unpack('e', \pack('q', $l33))[1]);
if (($addr = $l4 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1544, $t245);
if (($addr = $l4 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1536, $t246);
if (($addr = $l4 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1528, $t247);
F191::run(($l4 + 1528) & 0xFFFFFFFF, ($l4 + 2576) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t249 = ($t248 < 1);
if ($t249) { break 1; }
F64::run(($l4 + 1528) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2576) & 0xFFFFFFFF, 1050208, 2, 1879813331);
if (($addr = $l4 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t250;
$t251 = ($l7 !== 18);
if ($t251) { break 2; }
F2139::run($l3, 1230584, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229672, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t252 = ($l18 < 1);
if ($t252) { break 48; }
F64::run(($l4 + 2576) & 0xFFFFFFFF);
break 48;
} while (false);
$t253 = ($l18 < 1);
if ($t253) { break 47; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 47;
} while (false);
F2139::run($l3, 1230224, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230488, ($l4 + 2576) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t254 = ($l18 < 1);
if ($t254) { break 46; }
F64::run(($l4 + 2576) & 0xFFFFFFFF);
break 46;
} while (false);
$t255 = ($l19 === 4);
if ($t255) { break 9; }
break 10;
} while (false);
$t256 = ($l19 !== 2);
if ($t256) { break 40; }
do {
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t258 = ($t257 === 27759);
if ($t258) { break 1; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t260 = ($t259 !== 26988);
if ($t260) { break 40; }
} while (false);
F65::run(($l4 + 440) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t261;
__storeI64($l4 + 1808, $l18);
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1800, $t262);
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1792, $t263);
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t265 = ($t264 < 1);
if ($t265) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t266 = F63::run(1229912, ($l4 + 1792) & 0xFFFFFFFF);
$l7 = $t266;
do {
$t267 = ($l18 < 1);
if ($t267) { break 1; }
F64::run(($l4 + 1792) & 0xFFFFFFFF);
} while (false);
$t268 = ($l7 <= 8);
if ($t268) { break 42; }
$l18 = 0;
$l7 = 1097352;
break 43;
} while (false);
$t269 = ((2 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t269) { break 18; }
$t270 = ($l30 & 0xFFFFFFFF);
if ($t270 === 0) { break 16; } elseif ($t270 === 1) { break 18; } elseif ($t270 === 2) { break 17; } else { break 16; }
} while (false);
do {
$t271 = ($l18 < 1);
if ($t271) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t272 = ($l19 !== 2);
if ($t272) { break 42; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l21 = ((int)(($t273 === 29288))) | $l21;
break 42;
} while (false);
$t274 = ($l19 !== 2);
if ($t274) { break 11; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t276 = ($t275 !== 29288);
if ($t276) { break 12; }
break 13;
} while (false);
do {
$t277 = ($l18 < 1);
if ($t277) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t278 = ($l19 === 2);
if ($t278) { break 7; }
break 40;
} while (false);
$t279 = ($l18 < 1);
if ($t279) { break 39; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 39;
} while (false);
$l7 = (int)((($l31 & 255) === 1));
$l23 = \unpack('e', \pack('q', $l32))[1];
break 41;
} while (false);
F48::run(939906665, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t281 = ($t280 !== 1953394534);
if ($t281) { break 1; }
F65::run(($l4 + 960) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t282;
if (($addr = $l4 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t283;
if (($addr = $l4 + 964) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t284;
if (($addr = $l4 + 960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t285;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t287 = ($t286 < 1);
if ($t287) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2556, $l7);
__storeI32($l4 + 2552, $l17);
__storeI64($l4 + 2568, $l18);
__storeI64($l4 + 2560, $l33);
$t288 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0);
if ($t288) { break 2; }
F2139::run($l3, 1230320, ($l4 + 2552) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t289 = ($l18 < 1);
if ($t289) { break 36; }
F64::run(($l4 + 2552) & 0xFFFFFFFF);
break 36;
} while (false);
$t290 = ($l18 < 1);
if ($t290) { break 35; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 35;
} while (false);
$t291 = ($l18 < 1);
if ($t291) { break 34; }
F64::run(($l4 + 2552) & 0xFFFFFFFF);
break 34;
} while (false);
do {
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t293 = ($t292 === 25716);
if ($t293) { break 1; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t295 = ($t294 !== 26740);
if ($t295) { break 34; }
} while (false);
F2139::run($l3, 1229408, 1230416, ($l4 + 3188) & 0xFFFFFFFF);
break 33;
} while (false);
$t296 = F21::run($l12, 1058726, 5);
$t297 = $t296;
if ($t297) { break 1; }
F65::run(($l4 + 872) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t298;
if (($addr = $l4 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t299;
if (($addr = $l4 + 876) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t300;
if (($addr = $l4 + 872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t301;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t303 = ($t302 < 1);
if ($t303) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1560, $l33);
__storeI32($l4 + 1556, $l7);
__storeI32($l4 + 1552, $l17);
__storeI64($l4 + 1568, $l18);
F670::run(($l4 + 848) & 0xFFFFFFFF, ($l4 + 1552) & 0xFFFFFFFF);
if (($addr = $l4 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t304;
if (($addr = $l4 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t305;
if (($addr = $l4 + 852) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t306;
if (($addr = $l4 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t307;
do {
$t308 = ($l18 < 1);
if ($t308) { break 1; }
F64::run(($l4 + 1552) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2688, $l34);
__storeI32($l4 + 2684, $l7);
__storeI32($l4 + 2680, $l17);
__storeI64($l4 + 2696, $l33);
$t309 = F383::run(1229384, ($l4 + 2680) & 0xFFFFFFFF);
$l7 = $t309;
do {
$t310 = ($l33 < 1);
if ($t310) { break 1; }
F64::run(($l4 + 2680) & 0xFFFFFFFF);
} while (false);
$t311 = (($l7 & 1) === 0);
if ($t311) { break 32; }
F2139::run($l3, 1230608, 1229504, ($l4 + 3188) & 0xFFFFFFFF);
F666::run(($l4 + 2624) & 0xFFFFFFFF, $l0, $l1, 1241056);
do {
if (($addr = $l4 + 2624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t312 = \ord($__bloodpdfEngineM[$addr]);
$t313 = ($t312 === 0);
if ($t313) { break 1; }
if (($addr = $l25 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2672, $t314);
if (($addr = $l25 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2664, $t315);
if (($addr = $l25) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2656, $t316);
$t317 = F2143::run(($l4 + 2656) & 0xFFFFFFFF, 1.0);
$l23 = $t317;
do {
if (($addr = $l4 + 2672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t319 = ($t318 < 1);
if ($t319) { break 1; }
F64::run(($l4 + 2656) & 0xFFFFFFFF);
} while (false);
$t320 = ($l23 > (0.0));
if ($t320) { break 33; }
} while (false);
F2139::run($l3, 1229696, 1232248, ($l4 + 3188) & 0xFFFFFFFF);
break 32;
} while (false);
$t321 = ($l18 < 1);
if ($t321) { break 31; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 31;
} while (false);
$t322 = ($l19 !== 4);
if ($t322) { break 1; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t324 = ($t323 === 1953394534);
if ($t324) { break 2; }
} while (false);
$t325 = ($l18 < 1);
if ($t325) { break 29; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 29;
} while (false);
F65::run(($l4 + 824) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t326;
if (($addr = $l4 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t327;
if (($addr = $l4 + 828) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t328;
if (($addr = $l4 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t329;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t331 = ($t330 < 1);
if ($t331) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2708, $l7);
__storeI32($l4 + 2704, $l17);
__storeI64($l4 + 2720, $l18);
__storeI64($l4 + 2712, $l33);
do {
$t332 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0);
if ($t332) { break 1; }
do {
$t333 = ($l19 !== 2);
if ($t333) { break 1; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t335 = ($t334 !== 29288);
if ($t335) { break 1; }
do {
if (($addr = $l4 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t337 = ($t336 < 1);
if ($t337) { break 1; }
F64::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3176, $t338);
if (($addr = $l4 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3168, $t339);
if (($addr = $l4 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 3160, $t340);
break 30;
} while (false);
F2139::run($l3, 1245264, ($l4 + 2704) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t341 = ($l18 < 1);
if ($t341) { break 29; }
F64::run(($l4 + 2704) & 0xFFFFFFFF);
break 29;
} while (false);
$t342 = ($l18 < 1);
if ($t342) { break 28; }
F64::run(($l4 + 2704) & 0xFFFFFFFF);
break 28;
} while (false);
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t344 = ($t343 === 29288);
if ($t344) { break 7; }
break 2;
} while (false);
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t346 = ($t345 !== 1953394534);
if ($t346) { break 1; }
F65::run(($l4 + 800) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t347;
if (($addr = $l4 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t348;
if (($addr = $l4 + 804) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t349;
if (($addr = $l4 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t350;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t352 = ($t351 < 1);
if ($t352) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2756, $l7);
__storeI32($l4 + 2752, $l17);
__storeI64($l4 + 2768, $l18);
__storeI64($l4 + 2760, $l33);
$t353 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0);
if ($t353) { break 2; }
$l7 = 1;
do {
$t354 = F66::run(($l4 + 2752) & 0xFFFFFFFF, 1235736);
$t355 = $t354 & 1;
if ($t355) { break 1; }
$t356 = F66::run(($l4 + 2752) & 0xFFFFFFFF, 1233312);
$l7 = $t356;
} while (false);
$t357 = F1027::run(($l4 + 2752) & 0xFFFFFFFF);
$l18 = $t357;
do {
if (($addr = $l4 + 2768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t359 = ($t358 < 1);
if ($t359) { break 1; }
F64::run(($l4 + 2752) & 0xFFFFFFFF);
} while (false);
$t360 = (($l18 & 255) !== 1);
if ($t360) { break 26; }
$l17 = (((($l18 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t361 = $l7 & 1;
if ($t361) { break 3; }
$l7 = $l17;
break 4;
} while (false);
$t362 = ($l18 < 1);
if ($t362) { break 25; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 25;
} while (false);
$t363 = ($l18 < 1);
if ($t363) { break 24; }
F64::run(($l4 + 2752) & 0xFFFFFFFF);
break 24;
} while (false);
$l7 = ($l17 + 3) & 0xFFFFFFFF;
$t364 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < ($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17));
if ($t364) { break 2; }
} while (false);
do {
do {
$t365 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) <= __s32(6));
if ($t365) { break 1; }
$l18 = 9;
$l7 = 1058802;
break 2;
} while (false);
$l7 = ((((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > __s32(1))) ? $l7 : 1) + 4294967295) & 0xFFFFFFFF;
$t366 = __loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1230920);
$l18 = $t366;
$t367 = __loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1230896);
$l7 = $t367;
} while (false);
__storeI64($l4 + 2744, 0);
__storeI64($l4 + 2736, $l18);
__storeI32($l4 + 2732, 0);
__storeI32($l4 + 2728, $l7);
F2139::run($l3, 1230032, ($l4 + 2728) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
break 22;
} while (false);
F45::run(939906665, 727);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F65::run(($l4 + 776) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t368;
if (($addr = $l4 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t369;
if (($addr = $l4 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t370;
if (($addr = $l4 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t371;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t373 = ($t372 < 1);
if ($t373) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1592, $l18);
__storeI64($l4 + 1584, $l33);
__storeI32($l4 + 1580, $l7);
__storeI32($l4 + 1576, $l17);
F889::run(($l4 + 760) & 0xFFFFFFFF, ($l4 + 1576) & 0xFFFFFFFF);
if (($addr = $l4 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t374;
if (($addr = $l4 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t375;
do {
if (($addr = $l4 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t377 = ($t376 < 1);
if ($t377) { break 1; }
F64::run(($l4 + 1576) & 0xFFFFFFFF);
} while (false);
$l7 = ((int)(($l33 === 1))) & ((int)(((\unpack('e', \pack('q', $l18))[1]) > (0.0))));
$l32 = ($l7) ? $l18 : $l32;
$l31 = ($l7) ? 1 : $l31;
break 20;
} while (false);
$t378 = F21::run($l12, 1058726, 5);
$t379 = $t378;
if ($t379) { break 2; }
$l23 = 1.0;
} while (false);
$t380 = F2143::run(($l4 + 3112) & 0xFFFFFFFF, $l23);
$l23 = $t380;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t382 = ($t381 < 1);
if ($t382) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
$t383 = (((int)(($l23 > (0.0)))) === 0);
if ($t383) { break 18; }
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
__storeI32($l28 + 16, 0);
__storeI32($l4 + 2776, 1097352);
F2142::run(($l4 + 736) & 0xFFFFFFFF, $l23);
if (($addr = $l4 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1640, $t384);
if (($addr = $l4 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1632, $t385);
if (($addr = $l4 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1624, $t386);
F191::run(($l4 + 1624) & 0xFFFFFFFF, ($l4 + 2776) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t388 = ($t387 < 1);
if ($t388) { break 1; }
F64::run(($l4 + 1624) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2776) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1229864, ($l4 + 2776) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t390 = ($t389 < 1);
if ($t390) { break 1; }
F64::run(($l4 + 2776) & 0xFFFFFFFF);
} while (false);
$t391 = ($l19 !== 5);
if ($t391) { break 2; }
$t392 = F21::run($l12, 1058726, 5);
$t393 = $t392;
if ($t393) { break 2; }
$l18 = 6;
$l7 = 1051842;
break 3;
} while (false);
$t394 = ($l18 < 1);
if ($t394) { break 17; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 17;
} while (false);
$l18 = 5;
$l7 = 1059456;
} while (false);
__storeI64($l4 + 1616, 0);
__storeI64($l4 + 1608, $l18);
__storeI32($l4 + 1604, 0);
__storeI32($l4 + 1600, $l7);
F2139::run($l3, 1229696, ($l4 + 1600) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
break 15;
} while (false);
F2140::run(($l4 + 712) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t395;
if (($addr = $l4 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t396;
if (($addr = $l4 + 716) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t397;
if (($addr = $l4 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t398;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t400 = ($t399 < 1);
if ($t400) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2804, $l17);
__storeI32($l4 + 2800, $l35);
__storeI64($l4 + 2816, $l18);
__storeI64($l4 + 2808, $l33);
do {
$t401 = (((int)((((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0))) === 0);
if ($t401) { break 1; }
$t402 = ($l18 < 1);
if ($t402) { break 15; }
F64::run(($l4 + 2800) & 0xFFFFFFFF);
break 15;
} while (false);
__storeI64($l4 + 1664, 0);
__storeI32($l4 + 1652, 0);
$l7 = (int)(($l7 === 7));
__storeI64($l4 + 1656, ($l7) ? 5 : 6);
__storeI32($l4 + 1648, ($l7) ? 1056482 : 1051721);
F2139::run($l3, ($l4 + 1648) & 0xFFFFFFFF, ($l4 + 2800) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t403 = ($l18 < 1);
if ($t403) { break 14; }
F64::run(($l4 + 2800) & 0xFFFFFFFF);
break 14;
} while (false);
$t404 = F21::run($l12, 1058726, 5);
$t405 = $t404;
if ($t405) { break 1; }
F65::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t406;
if (($addr = $l4 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t407;
if (($addr = $l4 + 692) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t408;
if (($addr = $l4 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t409;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t411 = ($t410 < 1);
if ($t411) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2864, $l18);
__storeI64($l4 + 2856, $l33);
__storeI32($l4 + 2852, $l7);
__storeI32($l4 + 2848, $l17);
F889::run(($l4 + 672) & 0xFFFFFFFF, ($l4 + 2848) & 0xFFFFFFFF);
if (($addr = $l4 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t413 = ($t412 !== 1);
if ($t413) { break 2; }
if (($addr = $l4 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t415 = (((int)(((\unpack('e', \pack('q', $t414))[1]) >= (0.0)))) === 0);
if ($t415) { break 3; }
__storeI64($l27, 0);
__storeI64($l27 + 8, 0);
__storeI32($l27 + 16, 0);
__storeI32($l4 + 2824, 1097352);
F191::run(($l4 + 2848) & 0xFFFFFFFF, ($l4 + 2824) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t417 = ($t416 < 1);
if ($t417) { break 1; }
F64::run(($l4 + 2848) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2824) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1229480, ($l4 + 2824) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if (($addr = $l4 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t419 = ($t418 < 1);
if ($t419) { break 13; }
F64::run(($l4 + 2824) & 0xFFFFFFFF);
break 13;
} while (false);
$t420 = ($l18 < 1);
if ($t420) { break 12; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 12;
} while (false);
if (($addr = $l4 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t422 = ($t421 < 1);
if ($t422) { break 11; }
F64::run(($l4 + 2848) & 0xFFFFFFFF);
break 11;
} while (false);
if (($addr = $l4 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t424 = ($t423 < 1);
if ($t424) { break 10; }
F64::run(($l4 + 2848) & 0xFFFFFFFF);
break 10;
} while (false);
F65::run(($l4 + 648) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t425;
if (($addr = $l4 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t426;
if (($addr = $l4 + 652) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t427;
if (($addr = $l4 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t428;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t430 = ($t429 < 1);
if ($t430) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2876, $l7);
__storeI32($l4 + 2872, $l17);
__storeI64($l4 + 2888, $l18);
__storeI64($l4 + 2880, $l33);
do {
$t431 = (((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $l33) === 0);
if ($t431) { break 1; }
F2139::run($l3, 1230176, ($l4 + 2872) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t432 = ($l18 < 1);
if ($t432) { break 10; }
F64::run(($l4 + 2872) & 0xFFFFFFFF);
break 10;
} while (false);
$t433 = ($l18 < 1);
if ($t433) { break 9; }
F64::run(($l4 + 2872) & 0xFFFFFFFF);
break 9;
} while (false);
F65::run(($l4 + 624) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t434;
if (($addr = $l4 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t435;
if (($addr = $l4 + 628) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t436;
if (($addr = $l4 + 624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t437;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t439 = ($t438 < 1);
if ($t439) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1680, $l33);
__storeI32($l4 + 1676, $l7);
__storeI32($l4 + 1672, $l17);
__storeI64($l4 + 1688, $l18);
F670::run(($l4 + 600) & 0xFFFFFFFF, ($l4 + 1672) & 0xFFFFFFFF);
if (($addr = $l4 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t440;
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t441;
if (($addr = $l4 + 604) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t442;
if (($addr = $l4 + 600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t443;
do {
$t444 = ($l18 < 1);
if ($t444) { break 1; }
F64::run(($l4 + 1672) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2912, $l33);
__storeI64($l4 + 2904, $l34);
__storeI32($l4 + 2900, $l7);
__storeI32($l4 + 2896, $l17);
do {
$t445 = F383::run(1229432, ($l4 + 2896) & 0xFFFFFFFF);
$t446 = (($t445 & 1) === 0);
if ($t446) { break 1; }
F2139::run($l3, 1230560, ($l4 + 2896) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$l9 = 1;
$t447 = ($l33 < 1);
if ($t447) { break 9; }
F64::run(($l4 + 2896) & 0xFFFFFFFF);
break 9;
} while (false);
$t448 = ($l33 < 1);
if ($t448) { break 8; }
F64::run(($l4 + 2896) & 0xFFFFFFFF);
break 8;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t449 = ($l22 === 0);
if ($t449) { break 1; }
$t450 = F63::run(1229792, ($l4 + 2992) & 0xFFFFFFFF);
$l36 = $t450;
do {
$t451 = ($l18 < 1);
if ($t451) { break 1; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
} while (false);
$l37 = 1097352;
$l33 = 0;
$l35 = 1;
$l7 = 1058519;
$l18 = 6;
$l38 = 0;
$l17 = 0;
$t452 = $l36;
if ($t452 === 0) { break 3; } elseif ($t452 === 1) { break 4; } elseif ($t452 === 2) { break 5; } elseif ($t452 === 3) { break 6; } elseif ($t452 === 4) { break 13; } elseif ($t452 === 5) { break 13; } elseif ($t452 === 6) { break 13; } elseif ($t452 === 7) { break 2; } elseif ($t452 === 8) { break 2; } elseif ($t452 === 9) { break 7; } elseif ($t452 === 10) { break 8; } else { break 9; }
} while (false);
$l17 = (int)(($l18 < -6917529027641081856));
$t453 = ((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34) !== 6);
if ($t453) { break 9; }
$t454 = F21::run(($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7, 1053570, 6);
$t455 = $t454;
if ($t455) { break 9; }
do {
$t456 = ($l18 < 1);
if ($t456) { break 1; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
} while (false);
F2139::run($l3, 1229624, 1230200, ($l4 + 3188) & 0xFFFFFFFF);
break 19;
} while (false);
$l7 = 1058114;
break 10;
} while (false);
$l37 = 1051826;
$l33 = 4;
break 8;
} while (false);
$l37 = 1051657;
$l33 = 5;
break 7;
} while (false);
$l7 = 1054172;
$l18 = 3;
$l17 = 0;
break 8;
} while (false);
$l7 = 1058502;
$l18 = 23;
$l17 = 1;
$l35 = 1;
break 7;
} while (false);
$l7 = 1054144;
break 5;
} while (false);
$l7 = 1055137;
$l17 = 0;
break 5;
} while (false);
$l7 = 1097352;
$l18 = 0;
$l35 = 1;
$l17 = 0;
$l38 = 1;
$l33 = 0;
$l37 = 1097352;
break 4;
} while (false);
do {
$t457 = F383::run(1229816, ($l4 + 2992) & 0xFFFFFFFF);
$t458 = (($t457 & 1) === 0);
if ($t458) { break 1; }
F2139::run($l3, 1229624, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t459 = ($l18 < 1);
if ($t459) { break 11; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 11;
} while (false);
$t460 = ($l18 < 1);
if ($t460) { break 10; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 10;
} while (false);
$l7 = 1054172;
$l18 = 3;
$l17 = 0;
$l38 = 0;
$l35 = 0;
break 2;
} while (false);
$l18 = 8;
$l17 = 0;
} while (false);
__storeI64($l4 + 2984, 0);
__storeI64($l4 + 2976, $l33);
__storeI32($l4 + 2972, 0);
__storeI32($l4 + 2968, $l37);
__storeI64($l4 + 2960, 0);
__storeI64($l4 + 2952, $l18);
__storeI32($l4 + 2948, 0);
__storeI32($l4 + 2944, $l7);
do {
$t461 = $l35;
if ($t461) { break 1; }
F2139::run($l3, 1229552, ($l4 + 2968) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t462 = ($l17 === 0);
if ($t462) { break 1; }
$t463 = F21::run($l7, 1058502, 23);
$t464 = $t463;
if ($t464) { break 1; }
F666::run(($l4 + 1264) & 0xFFFFFFFF, $l0, $l1, 1240312);
if (($addr = $l4 + 1264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t465 = \ord($__bloodpdfEngineM[$addr]);
$t466 = $t465;
if ($t466) { break 2; }
$l18 = 0;
$l7 = 0;
$l17 = 1097352;
$l33 = 0;
break 3;
} while (false);
$t467 = $l38;
if ($t467) { break 9; }
F2139::run($l3, 1230560, ($l4 + 2944) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
break 9;
} while (false);
if (($addr = $l4 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t468;
if (($addr = $l4 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t469;
if (($addr = $l4 + 1276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t470;
if (($addr = $l4 + 1272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t471;
} while (false);
__storeI64($l4 + 1288, 0);
__storeI64($l4 + 1280, 0);
__storeI64($l4 + 1272, 0);
__storeI64($l4 + 1264, 0);
__storeI64($l4 + 1736, $l33);
__storeI64($l4 + 1728, $l18);
__storeI32($l4 + 1724, $l7);
__storeI32($l4 + 1720, $l17);
F2141::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 1720) & 0xFFFFFFFF);
if (($addr = $l4 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t472;
if (($addr = $l4 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t473;
do {
if (($addr = $l4 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t475 = ($t474 < 1);
if ($t475) { break 1; }
F64::run(($l4 + 1720) & 0xFFFFFFFF);
} while (false);
do {
$t476 = ($l18 !== 1);
if ($t476) { break 1; }
__storeI64($l26, 0);
__storeI64($l26 + 8, 0);
__storeI32($l26 + 16, 0);
__storeI32($l4 + 2920, 1097352);
F2142::run(($l4 + 512) & 0xFFFFFFFF, ((\unpack('e', \pack('q', $l33))[1]) * (-0.5)) + (0.0));
if (($addr = $l4 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1712, $t477);
if (($addr = $l4 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1704, $t478);
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1696, $t479);
F191::run(($l4 + 1696) & 0xFFFFFFFF, ($l4 + 2920) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t481 = ($t480 < 1);
if ($t481) { break 1; }
F64::run(($l4 + 1696) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2920) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1230560, ($l4 + 2920) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if (($addr = $l4 + 2936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t483 = ($t482 < 1);
if ($t483) { break 8; }
F64::run(($l4 + 2920) & 0xFFFFFFFF);
break 8;
} while (false);
F2139::run($l3, 1230560, 1247160, ($l4 + 3188) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$l17 = (int)(($l18 < -6917529027641081856));
$l33 = __add64((($l17) ? (((($l18 >> 56) & 255)) & 31) : $l34), -4);
$t484 = ((2 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t484) { break 1; }
$l7 = ($l17) ? (($l4 + 2992) & 0xFFFFFFFF) : $l7;
do {
do {
do {
do {
$t485 = ($l33 & 0xFFFFFFFF);
if ($t485 === 0) { break 3; } elseif ($t485 === 1) { break 2; } elseif ($t485 === 2) { break 1; } else { break 3; }
} while (false);
$t486 = F21::run($l7, 1053570, 6);
$t487 = $t486;
if ($t487) { break 4; }
do {
$t488 = ($l18 < 1);
if ($t488) { break 1; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
} while (false);
F2139::run($l3, 1230584, 1229840, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229672, 1229840, ($l4 + 3188) & 0xFFFFFFFF);
break 10;
} while (false);
$t489 = F21::run($l7, 1051657, 5);
$t490 = ($t489 === 0);
if ($t490) { break 2; }
break 3;
} while (false);
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t492 = ($t491 !== 1952867692);
if ($t492) { break 2; }
} while (false);
F2139::run($l3, 1229552, ($l4 + 2992) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t493 = ($l18 < 1);
if ($t493) { break 7; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 7;
} while (false);
$t494 = ($l18 < 1);
if ($t494) { break 6; }
F64::run(($l4 + 2992) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t496 = ($t495 === 27765);
if ($t496) { break 2; }
} while (false);
$t497 = ($l18 < 1);
if ($t497) { break 4; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
break 4;
} while (false);
F65::run(($l4 + 488) & 0xFFFFFFFF, ($l4 + 3112) & 0xFFFFFFFF);
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t498;
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t499;
if (($addr = $l4 + 492) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t500;
if (($addr = $l4 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t501;
do {
if (($addr = $l4 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t503 = ($t502 < 1);
if ($t503) { break 1; }
F64::run(($l4 + 3112) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1776, $l18);
__storeI32($l4 + 1772, $l7);
__storeI32($l4 + 1768, $l17);
__storeI64($l4 + 1784, $l33);
F670::run(($l4 + 464) & 0xFFFFFFFF, ($l4 + 1768) & 0xFFFFFFFF);
if (($addr = $l4 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t504;
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t505;
if (($addr = $l4 + 468) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t506;
if (($addr = $l4 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t507;
do {
$t508 = ($l33 < 1);
if ($t508) { break 1; }
F64::run(($l4 + 1768) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3032, $l18);
__storeI64($l4 + 3024, $l34);
__storeI32($l4 + 3020, $l7);
__storeI32($l4 + 3016, $l17);
do {
$t509 = F383::run(1230128, ($l4 + 3016) & 0xFFFFFFFF);
$t510 = (($t509 & 1) === 0);
if ($t510) { break 1; }
F2139::run($l3, 1230392, ($l4 + 3016) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t511 = ($l18 < 1);
if ($t511) { break 4; }
F64::run(($l4 + 3016) & 0xFFFFFFFF);
break 4;
} while (false);
$t512 = ($l18 < 1);
if ($t512) { break 3; }
F64::run(($l4 + 3016) & 0xFFFFFFFF);
break 3;
} while (false);
$t513 = __loadI64((($l7 << (3 & 31)) & 0xFFFFFFFF) + 1230824);
$l18 = $t513;
$t514 = __loadI32((($l7 << (2 & 31)) & 0xFFFFFFFF) + 1230788);
$l7 = $t514;
} while (false);
__storeI64($l4 + 3056, 0);
__storeI32($l4 + 3044, 0);
__storeI32($l4 + 3040, $l7);
__storeI64($l4 + 3048, $l18);
$t515 = ($l18 === 0);
if ($t515) { break 1; }
F2139::run($l3, 1230392, ($l4 + 3040) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l16 = ($l16 + 12) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
continue 1;
}
} while (false);
F48::run(939906665, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t516 = ($l19 !== 2);
if ($t516) { break 1; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t518 = ($t517 !== 29288);
if ($t518) { break 1; }
if (($addr = $l4 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t519;
if (($addr = $l4 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t520;
$t521 = (((((int)(($l14 !== 0))) | $l21) & 1) === 0);
if ($t521) { break 2; }
$t522 = ($l14 === 0);
if ($t522) { break 3; }
if (($addr = $l4 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t523;
__storeI64($l4 + 2072, $l14);
if (($addr = $l4 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2064, $t524);
if (($addr = $l4 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2056, $t525);
do {
do {
$t526 = ($l14 > 0);
if ($t526) { break 1; }
$t527 = ($l14 !== -5764607523034234880);
if ($t527) { break 2; }
} while (false);
F73::run(($l4 + 2056) & 0xFFFFFFFF);
} while (false);
$t528 = ($l15 < 1);
if ($t528) { break 4; }
F64::run(($l4 + 3160) & 0xFFFFFFFF);
break 4;
} while (false);
do {
if (($addr = $l4 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t530 = ($t529 < 1);
if ($t530) { break 1; }
F64::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 3176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t532 = ($t531 < 1);
if ($t532) { break 1; }
F64::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
$l7 = 0;
$t533 = ($l19 !== 3);
if ($t533) { break 6; }
$l7 = 1;
$t534 = F21::run($l12, 1056082, 3);
$t535 = (((int)(($t534 !== 0))) | $l10) & 1;
if ($t535) { break 6; }
$l7 = 1;
__storeI328($l2 + 3105, 1);
break 6;
} while (false);
$t536 = ($l15 < 1);
if ($t536) { break 4; }
$l16 = ($l4 + 3160) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t537 = ($l15 < 1);
if ($t537) { break 1; }
F64::run(($l4 + 3160) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2072, 0);
__storeI64($l4 + 2064, 7);
__storeI32($l4 + 2060, 0);
__storeI32($l4 + 2056, 1088374);
} while (false);
if (($addr = $l4 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2544, $t538);
if (($addr = $l4 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2536, $t539);
if (($addr = $l4 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2528, $t540);
F2139::run($l3, 1229696, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230008, ($l4 + 2056) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230176, ($l4 + 2056) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if (($addr = $l4 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t542 = ($t541 < 1);
if ($t542) { break 2; }
$l16 = ($l4 + 2528) & 0xFFFFFFFF;
} while (false);
F64::run($l16);
} while (false);
do {
$t543 = ($l7 === 0);
if ($t543) { break 1; }
do {
$t544 = (((int)(($l23 <= (1.0)))) === 0);
if ($t544) { break 1; }
F2139::run($l3, 1230368, 1230056, ($l4 + 3188) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 2508, 0);
__storeI32($l4 + 2504, 1097352);
__storeI64($l4 + 2516, 0);
__storeI32($l4 + 2524, 0);
F2142::run(($l4 + 344) & 0xFFFFFFFF, $l23 + (-2.0));
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1520, $t545);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1512, $t546);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1504, $t547);
F191::run(($l4 + 1504) & 0xFFFFFFFF, ($l4 + 2504) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t549 = ($t548 < 1);
if ($t549) { break 1; }
F64::run(($l4 + 1504) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2504) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1240312, ($l4 + 2504) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if (($addr = $l4 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t551 = ($t550 < 1);
if ($t551) { break 1; }
F64::run(($l4 + 2504) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
if (($addr = $l4 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t552;
if (($addr = $l4 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t553;
$l14 = (\is_int($v64 = $l18 + -4) ? $v64 : __add64($l18, -4));
$t554 = ((2 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t554) { break 1; }
do {
do {
do {
$t555 = ($l14 & 0xFFFFFFFF);
if ($t555 === 0) { break 1; } elseif ($t555 === 1) { break 2; } elseif ($t555 === 2) { break 3; } else { break 1; }
} while (false);
if (($addr = $l4 + 3136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t556;
$t557 = __loadI32(((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7));
$t558 = ($t557 !== 1952867692);
if ($t558) { break 3; }
$l14 = 3;
$l17 = 1050207;
break 5;
} while (false);
if (($addr = $l4 + 3136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t559;
$t560 = F21::run((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051657, 5);
$t561 = $t560;
if ($t561) { break 2; }
break 3;
} while (false);
if (($addr = $l4 + 3136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t562;
$t563 = F21::run((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1053570, 6);
$t564 = ($t563 === 0);
if ($t564) { break 2; }
} while (false);
$l7 = 0;
$t565 = ($l15 < 1);
if ($t565) { break 3; }
F64::run(($l4 + 3136) & 0xFFFFFFFF);
break 3;
} while (false);
$l14 = 4;
$l17 = 1054303;
} while (false);
__storeI64($l4 + 1496, 0);
__storeI64($l4 + 1488, $l14);
$l16 = 0;
__storeI32($l4 + 1484, 0);
__storeI32($l4 + 1480, $l17);
F2139::run($l3, 1230584, ($l4 + 1480) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
do {
$t566 = ($l18 !== 5);
if ($t566) { break 1; }
$t567 = F21::run((($l15 < -6917529027641081856)) ? (($l4 + 3136) & 0xFFFFFFFF) : $l7, 1051657, 5);
$l16 = (int)(($t567 === 0));
} while (false);
do {
$t568 = ($l15 < 1);
if ($t568) { break 1; }
F64::run(($l4 + 3136) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1472, 0);
$l7 = 0;
__storeI32($l4 + 1460, 0);
__storeI64($l4 + 1464, ($l16) ? 3 : 4);
__storeI32($l4 + 1456, ($l16) ? 1050207 : 1054303);
F2139::run($l3, 1229672, ($l4 + 1456) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
do {
$t569 = (($l10 & 1) === 0);
if ($t569) { break 1; }
do {
$t570 = ($l7 === 0);
if ($t570) { break 1; }
$t571 = F21::run($l12, 1056082, 3);
$t572 = ($t571 === 0);
if ($t572) { break 2; }
$t573 = F21::run($l12, 1054377, 3);
$t574 = ($t573 === 0);
if ($t574) { break 2; }
} while (false);
do {
$t575 = ($l19 !== 6);
if ($t575) { break 1; }
$t576 = F21::run($l12, 1050551, 6);
$t577 = ($t576 === 0);
if ($t577) { break 3; }
} while (false);
F2139::run($l3, 1230080, 1230248, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t578 = ($l19 !== 2);
if ($t578) { break 1; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t580 = ($t579 === 25716);
if ($t580) { break 2; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t582 = ($t581 === 26740);
if ($t582) { break 2; }
$t583 = __loadI6416U($l12);
$t584 = ($t583 !== 29300);
if ($t584) { break 4; }
break 3;
} while (false);
$t585 = ($l19 !== 5);
if ($t585) { break 3; }
$t586 = __loadI6432U((($l12 + 1) & 0xFFFFFFFF));
$t587 = __loadI6432U($l12);
$l15 = ($t586 << (32 & 63)) | $t587;
$t588 = ($l15 === 7233173975518767220);
if ($t588) { break 2; }
$t589 = ($l15 === 8390047116561442420);
if ($t589) { break 2; }
$t590 = ($l15 !== 8747238844642845300);
if ($t590) { break 3; }
break 2;
} while (false);
$l12 = ($l4 + 2456) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t591 = ($l11 === 4294967295);
if ($t591) { break 3; }
$t592 = ($l16 > 3);
if ($t592) { break 3; }
do {
do {
do {
do {
$t593 = !(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t593) { break 1; }
$l7 = ($l6 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t594 = \ord($__bloodpdfEngineM[$addr]);
$t595 = ($t594 !== 1);
if ($t595) { break 7; }
if (($addr = $l7 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l17 = $t596;
$t597 = !(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t597) { break 2; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t598;
$l7 = ($l13 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t600;
$l17 = (int)(($l15 < -6917529027641081856));
$l1 = ($l17) ? $l7 : $t599;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = ($l17) ? (((($l15 >> 56) & 255)) & 31) : $t601;
$l7 = 1;
$t602 = $l9 & 1;
if ($t602) { break 4; }
__storeI64($l4 + 1112, -5764607523034234880);
__storeI64($l4 + 1104, $l15);
__storeI32($l4 + 1100, 0);
__storeI32($l4 + 1096, $l1);
$t603 = F383::run(1230464, ($l4 + 1096) & 0xFFFFFFFF);
$t604 = (($t603 & 1) === 0);
if ($t604) { break 3; }
F666::run(($l4 + 2448) & 0xFFFFFFFF, $l0, $l11, 1230152);
if (($addr = $l4 + 2448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t605 = \ord($__bloodpdfEngineM[$addr]);
$t606 = ($t605 === 0);
if ($t606) { break 3; }
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t607 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2496, $t607);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2488, $t608);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2480, $t609);
F65::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 2480) & 0xFFFFFFFF);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t610;
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t611;
if (($addr = $l4 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t612;
if (($addr = $l4 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t613;
do {
if (($addr = $l4 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t615 = ($t614 < 1);
if ($t615) { break 1; }
F64::run(($l4 + 2480) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1440, $l14);
__storeI32($l4 + 1436, $l17);
__storeI32($l4 + 1432, $l9);
__storeI64($l4 + 1448, $l18);
F670::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 1432) & 0xFFFFFFFF);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t616;
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t617;
if (($addr = $l4 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t618;
if (($addr = $l4 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t619;
do {
$t620 = ($l18 < 1);
if ($t620) { break 1; }
F64::run(($l4 + 1432) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2440, $l14);
__storeI64($l4 + 2432, $l19);
__storeI32($l4 + 2428, $l17);
__storeI32($l4 + 2424, $l9);
do {
do {
$t621 = F383::run(1229432, ($l4 + 2424) & 0xFFFFFFFF);
$l17 = $t621;
$t622 = (($l17 & 1) === 0);
if ($t622) { break 1; }
F2139::run($l3, 1230560, ($l4 + 2424) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
$t623 = ($l14 >= 1);
if ($t623) { break 2; }
break 6;
} while (false);
$l7 = 0;
$t624 = ($l14 < 1);
if ($t624) { break 5; }
} while (false);
F64::run(($l4 + 2424) & 0xFFFFFFFF);
$l7 = $l17;
break 4;
} while (false);
F48::run(939906665, 1140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(939906665, 1155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
} while (false);
do {
do {
$t625 = ($l15 !== 5);
if ($t625) { break 1; }
$t626 = F21::run($l1, 1058726, 5);
$t627 = ($t626 === 0);
if ($t627) { break 2; }
} while (false);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l9 = $l7;
$l11 = $l8;
continue 2;
} while (false);
break;
}
F666::run(($l4 + 2368) & 0xFFFFFFFF, $l0, $l11, 1229576);
do {
if (($addr = $l4 + 2368) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t628 = \ord($__bloodpdfEngineM[$addr]);
$t629 = ($t628 === 0);
if ($t629) { break 1; }
if (($addr = $l4 + 2392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2416, $t630);
if (($addr = $l4 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2408, $t631);
if (($addr = $l4 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2400, $t632);
F65::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 2400) & 0xFFFFFFFF);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2360, $t633);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2352, $t634);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2344, $t635);
do {
if (($addr = $l4 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t637 = ($t636 < 1);
if ($t637) { break 1; }
F64::run(($l4 + 2400) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t638 = F887::run(($l4 + 2344) & 0xFFFFFFFF, 1229936);
$t639 = $t638 & 1;
if ($t639) { break 1; }
$t640 = F887::run(($l4 + 2344) & 0xFFFFFFFF, 1229888);
$t641 = $t640 & 1;
if ($t641) { break 1; }
$t642 = F887::run(($l4 + 2344) & 0xFFFFFFFF, 1246584);
$t643 = (($t642 & 1) === 0);
if ($t643) { break 2; }
} while (false);
F2139::run($l3, 1245144, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if (($addr = $l4 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t645 = ($t644 < 1);
if ($t645) { break 3; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
break 2;
} while (false);
F889::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF);
do {
do {
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t647 = ($t646 !== 1);
if ($t647) { break 1; }
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t649 = (((int)(((\unpack('e', \pack('q', $t648))[1]) >= (0.0)))) === 0);
if ($t649) { break 2; }
__storeI64($l4 + 2324, 0);
__storeI32($l4 + 2320, 1097352);
__storeI64($l4 + 2332, 0);
__storeI32($l4 + 2340, 0);
F191::run(($l4 + 2344) & 0xFFFFFFFF, ($l4 + 2320) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t651 = ($t650 < 1);
if ($t651) { break 1; }
F64::run(($l4 + 2344) & 0xFFFFFFFF);
} while (false);
F186::run(($l4 + 2320) & 0xFFFFFFFF, 1050208, 2, 1879813331);
F2139::run($l3, 1245144, ($l4 + 2320) & 0xFFFFFFFF, ($l4 + 3188) & 0xFFFFFFFF);
if (($addr = $l4 + 2336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t653 = ($t652 < 1);
if ($t653) { break 4; }
$l7 = ($l4 + 2320) & 0xFFFFFFFF;
break 3;
} while (false);
if (($addr = $l4 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t655 = ($t654 < 1);
if ($t655) { break 3; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
break 2;
} while (false);
if (($addr = $l4 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t656 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t657 = ($t656 < 1);
if ($t657) { break 2; }
$l7 = ($l4 + 2344) & 0xFFFFFFFF;
} while (false);
F64::run($l7);
} while (false);
F666::run(($l4 + 2264) & 0xFFFFFFFF, $l0, $l11, 1241056);
do {
if (($addr = $l4 + 2264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t658 = \ord($__bloodpdfEngineM[$addr]);
$t659 = ($t658 === 0);
if ($t659) { break 1; }
if (($addr = $l4 + 2288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2312, $t660);
if (($addr = $l4 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2304, $t661);
if (($addr = $l4 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t662 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2296, $t662);
$t663 = F2143::run(($l4 + 2296) & 0xFFFFFFFF, 1.0);
$l23 = $t663;
do {
if (($addr = $l4 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t665 = ($t664 < 1);
if ($t665) { break 1; }
F64::run(($l4 + 2296) & 0xFFFFFFFF);
} while (false);
$t666 = (((int)(($l23 > (0.0)))) === 0);
if ($t666) { break 1; }
F2139::run($l3, 1229864, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229696, 1229984, ($l4 + 3188) & 0xFFFFFFFF);
} while (false);
F666::run(($l4 + 2208) & 0xFFFFFFFF, $l0, $l11, 1229456);
if (($addr = $l4 + 2208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t667 = \ord($__bloodpdfEngineM[$addr]);
$t668 = ($t667 === 0);
if ($t668) { break 2; }
if (($addr = $l4 + 2232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2256, $t669);
if (($addr = $l4 + 2224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2248, $t670);
if (($addr = $l4 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2240, $t671);
F65::run(($l4 + 184) & 0xFFFFFFFF, ($l4 + 2240) & 0xFFFFFFFF);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t672;
__storeI64($l4 + 1424, $l18);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1416, $t673);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1408, $t674);
do {
if (($addr = $l4 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t676 = ($t675 < 1);
if ($t676) { break 1; }
F64::run(($l4 + 2240) & 0xFFFFFFFF);
} while (false);
F670::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 1408) & 0xFFFFFFFF);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t677;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t678;
if (($addr = $l4 + 164) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t679;
if (($addr = $l4 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t680;
do {
$t681 = ($l18 < 1);
if ($t681) { break 1; }
F64::run(($l4 + 1408) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 2188, $l7);
__storeI32($l4 + 2184, $l0);
__storeI64($l4 + 2200, $l15);
__storeI64($l4 + 2192, $l14);
$l7 = 0;
do {
do {
$l14 = __add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l14), -3);
$t682 = ((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t682) { break 1; }
do {
do {
$t683 = ($l14 & 0xFFFFFFFF);
if ($t683 === 0) { break 1; } elseif ($t683 === 1) { break 2; } else { break 1; }
} while (false);
$t684 = F21::run((($l15 < -6917529027641081856)) ? (($l4 + 2184) & 0xFFFFFFFF) : $l0, 1055687, 3);
$t685 = $t684;
if ($t685) { break 2; }
do {
$t686 = ($l15 < 1);
if ($t686) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F2139::run($l3, 1229864, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229696, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
break 5;
} while (false);
$l0 = (($l15 < -6917529027641081856)) ? (($l4 + 2184) & 0xFFFFFFFF) : $l0;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t688 = ($t687 === 1936486243);
if ($t688) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($t689 === 1701736302));
} while (false);
do {
$t690 = ($l15 < 1);
if ($t690) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
$t691 = ($l7 === 0);
if ($t691) { break 3; }
F2139::run($l3, 1229696, 1232632, ($l4 + 3188) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t692 = ($l15 < 1);
if ($t692) { break 1; }
F64::run(($l4 + 2184) & 0xFFFFFFFF);
} while (false);
F2139::run($l3, 1229648, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230296, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229768, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230680, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t693 = ($l11 === 4294967295);
if ($t693) { break 6; }
$t694 = ($l7 > 2);
if ($t694) { break 6; }
$t695 = !(($l11 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t695) { break 2; }
$l16 = ($l6 + ((($l11 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t696 = \ord($__bloodpdfEngineM[$addr]);
$t697 = ($t696 !== 1);
if ($t697) { break 6; }
if (($addr = $l16 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t698 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l17 = $t698;
$t699 = !(($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t699) { break 3; }
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t700;
do {
do {
$l16 = ($l13 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t701;
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = (int)(($l15 < -6917529027641081856));
$t703 = ((($l17) ? (((($l15 >> 56) & 255)) & 31) : $t702) !== 5);
if ($t703) { break 1; }
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t705 = F21::run(($l17) ? $l16 : $t704, 1058726, 5);
$t706 = ($t705 === 0);
if ($t706) { break 2; }
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l11 = $l1;
continue 2;
} while (false);
break;
}
F666::run(($l4 + 2128) & 0xFFFFFFFF, $l0, $l11, 1229456);
if (($addr = $l4 + 2128) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t707 = \ord($__bloodpdfEngineM[$addr]);
$t708 = ($t707 === 0);
if ($t708) { break 5; }
if (($addr = $l4 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2176, $t709);
if (($addr = $l4 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2168, $t710);
if (($addr = $l4 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2160, $t711);
F65::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 2160) & 0xFFFFFFFF);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t712;
__storeI64($l4 + 1400, $l18);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1392, $t713);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t714 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1384, $t714);
if (($addr = $l4 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t716 = ($t715 >= 1);
if ($t716) { break 3; }
break 4;
} while (false);
F48::run(939906665, 1392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(939906665, 1407);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l4 + 2160) & 0xFFFFFFFF);
} while (false);
F670::run(($l4 + 296) & 0xFFFFFFFF, ($l4 + 1384) & 0xFFFFFFFF);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t717 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t717;
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t718;
if (($addr = $l4 + 300) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t719 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t719;
if (($addr = $l4 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t720 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t720;
do {
$t721 = ($l18 < 1);
if ($t721) { break 1; }
F64::run(($l4 + 1384) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 2120, $l15);
__storeI64($l4 + 2112, $l14);
__storeI32($l4 + 2108, $l7);
__storeI32($l4 + 2104, $l0);
do {
do {
do {
do {
do {
$t722 = ($l19 !== 2);
if ($t722) { break 1; }
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t724 = ($t723 !== 29300);
if ($t724) { break 2; }
$l7 = (int)(($l15 < -6917529027641081856));
$t725 = ((($l7) ? (((($l15 >> 56) & 255)) & 31) : $l14) !== 4);
if ($t725) { break 2; }
$t726 = __loadI32((($l7) ? (($l4 + 2104) & 0xFFFFFFFF) : $l0));
$t727 = ($t726 !== 1937207154);
if ($t727) { break 2; }
$t728 = ($l15 < 1);
if ($t728) { break 4; }
F64::run(($l4 + 2104) & 0xFFFFFFFF);
break 4;
} while (false);
$t729 = ($l19 !== 5);
if ($t729) { break 1; }
$t730 = F21::run($l12, 1050011, 5);
$t731 = ($t730 === 0);
if ($t731) { break 2; }
$t732 = F21::run($l12, 1059871, 5);
$t733 = ($t732 === 0);
if ($t733) { break 2; }
$t734 = F21::run($l12, 1050892, 5);
$t735 = ($t734 === 0);
if ($t735) { break 2; }
} while (false);
$t736 = ($l15 < 1);
if ($t736) { break 4; }
F64::run(($l4 + 2104) & 0xFFFFFFFF);
break 4;
} while (false);
$l7 = (int)(($l15 < -6917529027641081856));
$t737 = ((($l7) ? (((($l15 >> 56) & 255)) & 31) : $l14) !== 6);
if ($t737) { break 2; }
$t738 = F21::run(($l7) ? (($l4 + 2104) & 0xFFFFFFFF) : $l0, 1052563, 6);
$l0 = $t738;
do {
$t739 = ($l15 < 1);
if ($t739) { break 1; }
F64::run(($l4 + 2104) & 0xFFFFFFFF);
} while (false);
$t740 = $l0;
if ($t740) { break 3; }
} while (false);
F2139::run($l3, 1230632, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1230368, 1230344, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229600, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
F2139::run($l3, 1229720, 1229744, ($l4 + 3188) & 0xFFFFFFFF);
break 2;
} while (false);
$t741 = ($l15 < 1);
if ($t741) { break 1; }
F64::run(($l4 + 2104) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3488) & 0xFFFFFFFF;
}
}
