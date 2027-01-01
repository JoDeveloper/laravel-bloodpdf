<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1979 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l7 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = sqrt(((($l3 * $l3) + ($l4 * $l4)) * (0.5)));
if (($addr = $l0 + 490) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t0;
do {
do {
do {
do {
if (($addr = $l5 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $l2;
$t2 = !(($l10 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
$t3 = (($l9 & 1) === 0);
if ($t3) { break 1; }
F2460::run($l0, $l1, $l2, $l8, $l5);
break 3;
} while (false);
F2055::run(($l7 + 416) & 0xFFFFFFFF, $l5, $l2);
if (($addr = $l7 + 416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
if (($addr = $l7 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
if (($addr = $l7 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
$l10 = $l12;
if (($addr = $l7 + 424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
$l9 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = ($l10 !== 0);
if ($t9) { break 1; }
$l6 = $l6 & 1;
$l10 = $l12;
$l9 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l10 === 0);
if ($t10) { break 2; }
do {
do {
do {
$t11 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l14 = $t11;
$t12 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
$l14 = ($l15) ? (((($l14 >> 56) & 255)) & 31) : $t12;
$t13 = ($l14 !== 5);
if ($t13) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = F21::run(($l15) ? $l9 : $t14, 1053372, 5);
$t16 = $t15;
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = ($l6 === 0);
if ($t17) { break 1; }
do {
$l16 = (\is_int($v64 = $l14 + -7) ? $v64 : __add64($l14, -7));
$t18 = !((2 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$t19 = ($l14 !== 16);
if ($t19) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t21 = F21::run(($l15) ? $l9 : $t20, 1054721, 16);
$t22 = $t21;
if ($t22) { break 2; }
break 3;
} while (false);
do {
do {
$t23 = ($l16 & 0xFFFFFFFF);
if ($t23 === 0) { break 1; } elseif ($t23 === 1) { break 3; } elseif ($t23 === 2) { break 2; } else { break 1; }
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t25 = F21::run(($l15) ? $l9 : $t24, 1049873, 7);
$t26 = $t25;
if ($t26) { break 2; }
break 3;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = F21::run(($l15) ? $l9 : $t27, 1055105, 9);
$t29 = ($t28 === 0);
if ($t29) { break 2; }
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2461::run($l0, $l9, ($l9 + 24) & 0xFFFFFFFF, $l8, $t30);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l9 = ($l9 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F323::run($l13, $l12, $l11);
break 4;
} while (false);
do {
$t31 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l14 = $t31;
$t32 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
$t33 = ((($l15) ? (((($l14 >> 56) & 255)) & 31) : $t32) !== 5);
if ($t33) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t35 = F21::run(($l15) ? $l9 : $t34, 1053372, 5);
$t36 = $t35;
if ($t36) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2461::run($l0, $l9, ($l9 + 24) & 0xFFFFFFFF, $l3, $t37);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l9 = ($l9 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t38 = (($l9 & 1) === 0);
if ($t38) { break 1; }
F2460::run($l0, $l1, $l2, $l8, $l5);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2462::run($l0, $l3, $l4, $t39);
break 3;
} while (false);
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t40;
F1895::run(($l7 + 360) & 0xFFFFFFFF, $l1, $l2, 1245264);
do {
if (($addr = $l7 + 360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
if (($addr = $l7 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 408, $t43);
if (($addr = $l7 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 400, $t44);
if (($addr = $l7 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 392, $t45);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2461::run($l0, 1245264, ($l7 + 392) & 0xFFFFFFFF, $l8, $t46);
if (($addr = $l7 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 <= 0);
if ($t48) { break 1; }
F64::run(($l7 + 392) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = !(($l10 ^ \PHP_INT_MIN) < ($t49 ^ \PHP_INT_MIN));
if ($t50) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t51 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t52 = __loadI328U((($l9 + 26) & 0xFFFFFFFF));
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
if (($addr = $l9 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t54;
$t55 = ($l15 === 0);
if ($t55) { break 1; }
$l16 = $l15;
$t56 = __loadI6432U($l9 + 12);
$l10 = $t56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l16 === 0);
if ($t57) { break 2; }
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t59 = !(($l10 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN));
if ($t59) { break 2; }
F2138::run(($l7 + 112) & 0xFFFFFFFF, $l1, $l10);
if (($addr = $l7 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t60;
__storeI64($l7 + 248, $l11);
if (($addr = $l7 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 240, $t61);
if (($addr = $l7 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 232, $t62);
F1744::run(($l7 + 88) & 0xFFFFFFFF, ($l7 + 232) & 0xFFFFFFFF);
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t63;
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t64;
if (($addr = $l7 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t65;
do {
$t66 = ($l11 < 1);
if ($t66) { break 1; }
F64::run(($l7 + 232) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 340, 0);
__storeI32($l7 + 336, $l9);
__storeI64($l7 + 344, $l12);
__storeI64($l7 + 352, $l14);
F2042::run(($l7 + 64) & 0xFFFFFFFF, $l1, $l10);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t67;
__storeI64($l7 + 328, $l11);
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 320, $t68);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 312, $t69);
do {
do {
do {
do {
do {
$l15 = (int)(($l14 < -6917529027641081856));
$t70 = ((($l15) ? (((($l14 >> 56) & 255)) & 31) : $l12) !== 5);
if ($t70) { break 1; }
$l9 = ($l15) ? (($l7 + 336) & 0xFFFFFFFF) : $l9;
$t71 = F21::run($l9, 1058343, 5);
$t72 = ($t71 === 0);
if ($t72) { break 2; }
$t73 = F21::run($l9, 1053372, 5);
$t74 = ($t73 === 0);
if ($t74) { break 3; }
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2461::run($l0, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, $l8, $t75);
do {
if (($addr = $l7 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 < 1);
if ($t77) { break 1; }
F64::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
$t78 = ($l14 >= 1);
if ($t78) { break 3; }
break 4;
} while (false);
do {
$t79 = ($l11 < 1);
if ($t79) { break 1; }
F64::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
$t80 = ($l14 >= 1);
if ($t80) { break 2; }
break 3;
} while (false);
do {
$t81 = ($l11 < 1);
if ($t81) { break 1; }
F64::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
$t82 = ($l14 < 1);
if ($t82) { break 2; }
} while (false);
F64::run(($l7 + 336) & 0xFFFFFFFF);
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
} while (false);
F1895::run(($l7 + 256) & 0xFFFFFFFF, $l1, $l2, 1247592);
do {
if (($addr = $l7 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t83 = \ord($__bloodpdfEngineM[$addr]);
$t84 = ($t83 === 0);
if ($t84) { break 1; }
if (($addr = $l7 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 304, $t85);
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 296, $t86);
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 288, $t87);
F1896::run(($l7 + 136) & 0xFFFFFFFF, ($l7 + 288) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F64::run(($l7 + 288) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t90;
if (($addr = $l7 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t91;
$l10 = $l11;
if (($addr = $l7 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t92;
$l9 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t93 = ($l10 !== 0);
if ($t93) { break 1; }
$l10 = $l11;
$l9 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t94 = ($l10 === 0);
if ($t94) { break 1; }
$l15 = ($l9 + 24) & 0xFFFFFFFF;
$t95 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l14 = $t95;
$t96 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l5 = (int)(($l14 < -6917529027641081856));
$l14 = __add64((($l5) ? (((($l14 >> 56) & 255)) & 31) : $t96), -5);
$t97 = ((4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t97) { break 4; }
$t98 = ($l14 & 0xFFFFFFFF);
if ($t98 === 0) { break 3; } elseif ($t98 === 1) { break 4; } elseif ($t98 === 2) { break 4; } elseif ($t98 === 3) { break 4; } elseif ($t98 === 4) { break 2; } else { break 3; }
} while (false);
F323::run($l2, $l11, $l18);
break 8;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t100 = F21::run(($l5) ? $l9 : $t99, 1057087, 9);
$t101 = $t100;
if ($t101) { break 2; }
if (($addr = $l0 + 478) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$t103 = $t102 & 1;
if ($t103) { break 2; }
F65::run(($l7 + 40) & 0xFFFFFFFF, $l15);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t104;
__storeI64($l7 + 224, $l16);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 216, $t105);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 208, $t106);
F1744::run(($l7 + 16) & 0xFFFFFFFF, ($l7 + 208) & 0xFFFFFFFF);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t107;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t108;
if (($addr = $l7 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t109;
do {
$t110 = ($l16 < 1);
if ($t110) { break 1; }
F64::run(($l7 + 208) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 192, $l12);
__storeI32($l7 + 188, 0);
__storeI32($l7 + 184, $l5);
__storeI64($l7 + 200, $l14);
$t111 = F383::run(1240504, ($l7 + 184) & 0xFFFFFFFF);
$l5 = $t111;
do {
$t112 = ($l14 < 1);
if ($t112) { break 1; }
F64::run(($l7 + 184) & 0xFFFFFFFF);
} while (false);
do {
$t113 = (($l5 & 1) === 0);
if ($t113) { break 1; }
__storeF64($l0 + 440, $l17);
break 4;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1982::run($l7, $l15, $l17, $l17, $t114);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 !== 1);
if ($t116) { break 3; }
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t117;
$t118 = (((int)(((\unpack('e', \pack('q', $l14))[1]) > (0.0)))) === 0);
if ($t118) { break 3; }
__storeI64($l0 + 440, $l14);
break 3;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t120 = F21::run(($l5) ? $l9 : $t119, 1053372, 5);
$t121 = ($t120 === 0);
if ($t121) { break 2; }
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2461::run($l0, $l9, $l15, $l8, $t122);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l9 = ($l9 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t123 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l14 = $t123;
$t124 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
$t125 = ((($l15) ? (((($l14 >> 56) & 255)) & 31) : $t124) !== 5);
if ($t125) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t127 = F21::run(($l15) ? $l9 : $t126, 1053372, 5);
$t128 = $t127;
if ($t128) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2461::run($l0, $l9, ($l9 + 24) & 0xFFFFFFFF, $l8, $t129);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l9 = ($l9 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2462::run($l0, $l3, $l4, $t130);
break 2;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2462::run($l0, $l3, $l4, $t131);
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t134 = __loadI32((($t133 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t134;
$t135 = !(($l9 ^ \PHP_INT_MIN) < ($t132 ^ \PHP_INT_MIN));
if ($t135) { break 2; }
if (($addr = $l5 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t136 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = 255;
do {
do {
if (($addr = $l0 + 478) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t137 = \ord($__bloodpdfEngineM[$addr]);
$t138 = ($t137 !== 1);
if ($t138) { break 1; }
if (($addr = $l1 + 3124) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t139 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t139;
$t140 = (($l9 & 1) === 0);
if ($t140) { break 2; }
} while (false);
if (($addr = $l1 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 440, __fdiv($t141, (0.75)));
} while (false);
do {
$t142 = (($l9 & 2) === 0);
if ($t142) { break 1; }
if (($addr = $l1 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 448, __fdiv($t143, (0.75)));
} while (false);
do {
$t144 = (($l9 & 4) === 0);
if ($t144) { break 1; }
if (($addr = $l1 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 456, __fdiv($t145, (0.75)));
} while (false);
do {
$t146 = (($l9 & 8) === 0);
if ($t146) { break 1; }
if (($addr = $l1 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 176, $t147);
if (($addr = $l1 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 168, $t148);
if (($addr = $l1 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 160, $t149);
F994::run(($l7 + 160) & 0xFFFFFFFF);
if (($addr = $l0 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t150, $t151, $t152);
if (($addr = $l7 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 152, $t153);
if (($addr = $l7 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 144, $t154);
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 136, $t155);
} while (false);
do {
$t156 = (($l9 & 16) === 0);
if ($t156) { break 1; }
if (($addr = $l1 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 472, $t157);
} while (false);
do {
$t158 = (($l9 & 32) === 0);
if ($t158) { break 1; }
if (($addr = $l1 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t159 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 482, $t159);
} while (false);
do {
$t160 = (($l9 & 64) === 0);
if ($t160) { break 1; }
if (($addr = $l1 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 483, $t161);
} while (false);
$t162 = (__s32((__s8_32($l9 & 255))) > __s32(4294967295));
if ($t162) { break 1; }
if (($addr = $l1 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t163 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 484, $t163);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 448) & 0xFFFFFFFF;
return;
} while (false);
F48::run(514569316, 103);
throw new \RuntimeException('wasm trap: unreachable');
}
}
