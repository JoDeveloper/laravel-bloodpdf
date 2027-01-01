<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1110 {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__bloodpdfEngineG0 - 1136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
if (($addr = $l0 + 3256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l0 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = (($l5 | $t3) === 0);
if ($t4) { break 1; }
if (($addr = $l0 + 3248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
$l7 = ($l0 + 3248) & 0xFFFFFFFF;
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
if (($addr = $l0 + 3264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
__storeI64($l7 + 16, 0);
if (($addr = $l0 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
$l10 = ($l0 + 3176) & 0xFFFFFFFF;
__storeI64($l10 + 8, 0);
if (($addr = $l0 + 3192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
__storeI64($l10 + 16, 0);
__storeI64($l10, 0);
__storeI64($l3 + 1112, 0);
__storeI64($l3 + 1120, 0);
__storeI64($l3 + 1128, 0);
$l12 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$l13 = ($l6 + 4294967248) & 0xFFFFFFFF;
$l14 = ($l3 + 1040) & 0xFFFFFFFF;
$l15 = ((($l3 + 976) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t9 = ($l16 === $l5);
if ($t9) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 840) & 0xFFFFFFFF, ($l9 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
do {
$t10 = ($l11 !== 0);
if ($t10) { break 1; }
F487::run(($l3 + 840) & 0xFFFFFFFF);
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
__copy($__bloodpdfEngineM, ($l3 + 976) & 0xFFFFFFFF, ($l3 + 840) & 0xFFFFFFFF, 136);
if (($addr = $l3 + 1104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t11;
$t12 = ($l17 === 0);
if ($t12) { break 3; }
$l18 = $l12;
$l7 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$t13 = ($l18 === 0);
if ($t13) { break 4; }
$l19 = ($l7 + 48) & 0xFFFFFFFF;
$l20 = ($l7 + 48) & 0xFFFFFFFF;
$l7 = $l20;
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== $l17);
if ($t15) { continue 1; }
break;
}
if (($addr = $l20 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 832, $t16);
if (($addr = $l20 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 824, $t17);
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 816, $t18);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 808, $t19);
$t20 = __loadI328U((($l20 + 40) & 0xFFFFFFFF));
$l19 = $t20;
if (($addr = $l3 + 1096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t21;
do {
do {
if (($addr = $l3 + 1108) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t25 = !(($l7 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN));
if ($t25) { break 4; }
if (($addr = $l3 + 1100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = __loadI32((((($t27 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
if (($addr = $l3 + 1109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1111::run(($l3 + 704) & 0xFFFFFFFF, $l0, $l1, $t26, $t28, $l14, ($l3 + 808) & 0xFFFFFFFF, $l15, $l19, $t29, $t30, $t31, $t32, $t33);
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t35;
if (($addr = $l3 + 1109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1112::run(($l3 + 704) & 0xFFFFFFFF, $l0, $l1, $l7, ($l3 + 808) & 0xFFFFFFFF, $l15, (($l18 === 0)) ? 1298688 : $t34, $l18, $l19, $t36, $t37, $t38, $t39, $t40);
} while (false);
F171::run(($l3 + 976) & 0xFFFFFFFF);
F113::run($l2, ($l3 + 704) & 0xFFFFFFFF);
continue 4;
} while (false);
$t41 = __loadI64(0 + 1298456);
$l18 = $t41;
$l16 = $l18 & 4294967295;
__storeI64(0 + 1298456, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1)))) | ($l18 & -4294967296));
F320::run($l9, ($l9) ? ((($l11 === 0)) ? $l5 : 0) : $l5, $l11);
__storeI6432(0 + 1298456, $l18);
if (($addr = $l3 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t42;
if (($addr = $l3 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t43;
$l18 = $l5;
if (($addr = $l3 + 1112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t44;
$l7 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l18 === 0);
if ($t45) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 568) & 0xFFFFFFFF, $l7, 136);
F485::run($l10, ($l3 + 568) & 0xFFFFFFFF);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$l7 = ($l7 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t46 = __loadI64(0 + 1298456);
$l18 = $t46;
$l11 = $l18 & 4294967295;
__storeI64(0 + 1298456, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1)))) | ($l18 & -4294967296));
F320::run($l19, ($l19) ? ((($l16 === 0)) ? $l5 : 0) : $l5, $l16);
__storeI6432(0 + 1298456, $l18);
if (($addr = $l0 + 3200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t47;
__storeI64($l0 + 3200, 0);
if (($addr = $l0 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t48;
__storeI64($l0 + 3208, 0);
if (($addr = $l0 + 3216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t49;
__storeI64($l0 + 3216, 0);
__storeI64($l3 + 544, 0);
__storeI64($l3 + 552, 0);
__storeI64($l3 + 560, 0);
$l17 = ($l0 + 3200) & 0xFFFFFFFF;
$l9 = ($l3 + 472) & 0xFFFFFFFF;
$l10 = ((($l3 + 408) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t50 = ($l16 === $l5);
if ($t50) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 272) & 0xFFFFFFFF, ($l20 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
do {
$t51 = ($l11 !== 0);
if ($t51) { break 1; }
F487::run(($l3 + 272) & 0xFFFFFFFF);
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
__copy($__bloodpdfEngineM, ($l3 + 408) & 0xFFFFFFFF, ($l3 + 272) & 0xFFFFFFFF, 136);
$l18 = $l4;
$l7 = $l6;
if (($addr = $l3 + 536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t52;
$t53 = ($l19 === 0);
if ($t53) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l18 === 0);
if ($t54) { break 3; }
do {
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 !== $l19);
if ($t56) { break 1; }
$t57 = __loadI328U((($l7 + 41) & 0xFFFFFFFF));
$t58 = $t57;
if ($t58) { break 5; }
} while (false);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$l7 = ($l7 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t59 = ($l8 === 0);
if ($t59) { break 1; }
F85::run($l6);
} while (false);
$t60 = __loadI64(0 + 1298456);
$l18 = $t60;
$l16 = $l18 & 4294967295;
__storeI64(0 + 1298456, ((($l16 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1)))) | ($l18 & -4294967296));
F320::run($l20, ($l20) ? ((($l11 === 0)) ? $l5 : 0) : $l5, $l11);
__storeI6432(0 + 1298456, $l18);
if (($addr = $l3 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t61;
if (($addr = $l3 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t62;
$l18 = $l5;
if (($addr = $l3 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t63;
$l7 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l18 === 0);
if ($t64) { break 4; }
__copy($__bloodpdfEngineM, $l3, $l7, 136);
F485::run($l17, $l3);
$l18 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$l7 = ($l7 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F485::run(($l3 + 544) & 0xFFFFFFFF, ($l3 + 272) & 0xFFFFFFFF);
continue 5;
} while (false);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 264, $t65);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 256, $t66);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 248, $t67);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 240, $t68);
$t69 = __loadI328U((($l7 + 40) & 0xFFFFFFFF));
$l19 = $t69;
if (($addr = $l3 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t70;
if (($addr = $l3 + 540) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$t72 = $t71;
if ($t72) { break 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t74;
if (($addr = $l3 + 541) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1112::run(($l3 + 136) & 0xFFFFFFFF, $l0, $l1, $l7, ($l3 + 240) & 0xFFFFFFFF, $l10, (($l18 === 0)) ? 1298688 : $t73, $l18, $l19, $t75, $t76, $t77, $t78, $t79);
break 3;
} while (false);
$t80 = __loadI64(0 + 1298456);
$l18 = $t80;
$l4 = $l18 & 4294967295;
__storeI64(0 + 1298456, ((($l4 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)))) | ($l18 & -4294967296));
F320::run($l19, ($l19) ? ((($l16 === 0)) ? $l5 : 0) : $l5, $l16);
__storeI6432(0 + 1298456, $l18);
break 9;
} while (false);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = !(($l7 ^ \PHP_INT_MIN) < ($t81 ^ \PHP_INT_MIN));
if ($t82) { break 3; }
if (($addr = $l3 + 532) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t85 = __loadI32((((($t84 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
if (($addr = $l3 + 541) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1111::run(($l3 + 136) & 0xFFFFFFFF, $l0, $l1, $t83, $t85, $l9, ($l3 + 240) & 0xFFFFFFFF, $l10, $l19, $t86, $t87, $t88, $t89, $t90);
} while (false);
F171::run(($l3 + 408) & 0xFFFFFFFF);
F113::run($l2, ($l3 + 136) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F48::run(285795719, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(285795719, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F485::run(($l3 + 1112) & 0xFFFFFFFF, ($l3 + 840) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI64($l0 + 3256, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 1136) & 0xFFFFFFFF;
}
}
