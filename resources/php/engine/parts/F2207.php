<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2207 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 2064) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
do {
$t0 = F1564::run($l0, $l7, 5, ($l4 + 232) & 0xFFFFFFFF);
$l14 = $t0;
$t1 = (($l14 & 255) !== 1);
if ($t1) { break 1; }
$l15 = (((($l14 >> 32) & 4294967295)) & 0xFFFFFFFF);
F2206::run(($l12 + 144) & 0xFFFFFFFF, $l0, $l15, 1240168, 1239808);
__storeI32($l12 + 1028, 0);
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t2;
__storeI64($l12 + 1040, $l14);
if (($addr = $l12 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t3;
__storeI64($l12 + 1032, $l16);
if (($addr = $l12 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
__storeI32($l12 + 1024, $l13);
F2206::run(($l12 + 120) & 0xFFFFFFFF, $l0, $l15, 1239952, 1239712);
__storeI32($l12 + 1004, 0);
if (($addr = $l12 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t5;
__storeI64($l12 + 1016, $l17);
if (($addr = $l12 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t6;
__storeI64($l12 + 1008, $l18);
if (($addr = $l12 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t7;
__storeI32($l12 + 1000, $l19);
F2469::run(($l12 + 96) & 0xFFFFFFFF, $l0, $l1, 1240096, $l8);
if (($addr = $l12 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t8;
__storeI64($l12 + 992, $l20);
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t9;
__storeI64($l12 + 984, $l21);
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 976, $t10);
do {
do {
$t11 = (((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $l21) === 0);
if ($t11) { break 1; }
if (($addr = $l12 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t12;
__storeI64($l12 + 304, $l20);
if (($addr = $l12 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t13;
__storeI64($l12 + 296, $l21);
if (($addr = $l12 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 288, $t14);
break 2;
} while (false);
do {
$t15 = ($l20 < 1);
if ($t15) { break 1; }
F64::run(($l12 + 976) & 0xFFFFFFFF);
} while (false);
F2469::run(($l12 + 72) & 0xFFFFFFFF, $l0, $l15, 1240288, $l8);
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t16;
__storeI64($l12 + 304, $l20);
if (($addr = $l12 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t17;
__storeI64($l12 + 296, $l21);
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 288, $t18);
} while (false);
$l22 = 0;
do {
$l23 = (int)(($l20 < -6917529027641081856));
$t19 = ((($l23) ? (((($l20 >> 56) & 255)) & 31) : $l21) !== 5);
if ($t19) { break 1; }
if (($addr = $l12 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t21 = F21::run(($l23) ? (($l12 + 288) & 0xFFFFFFFF) : $t20, 1060163, 5);
$l22 = (int)(($t21 === 0));
} while (false);
do {
$t22 = ($l20 < 1);
if ($t22) { break 1; }
F64::run(($l12 + 288) & 0xFFFFFFFF);
} while (false);
do {
do {
$l23 = (int)(($l14 < -6917529027641081856));
$l20 = ($l23) ? (((($l14 >> 56) & 255)) & 31) : $l16;
$t23 = ($l20 !== 14);
if ($t23) { break 1; }
$t24 = F21::run(($l23) ? (($l12 + 1024) & 0xFFFFFFFF) : $l13, 1057747, 14);
$t25 = $t24;
if ($t25) { break 1; }
do {
$l23 = (int)(($l17 < -6917529027641081856));
$t26 = ((($l23) ? (((($l17 >> 56) & 255)) & 31) : $l18) !== 17);
if ($t26) { break 1; }
$t27 = F21::run(($l23) ? (($l12 + 1000) & 0xFFFFFFFF) : $l19, 1050228, 17);
$t28 = ($t27 === 0);
if ($t28) { break 2; }
} while (false);
__storeI64($l12 + 968, 0);
__storeI64($l12 + 960, 0);
__storeI64($l12 + 952, 0);
__storeI64($l12 + 944, 0);
break 2;
} while (false);
F2470::run(($l12 + 944) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 896) & 0xFFFFFFFF, $l4, 48);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t29;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l16 < -6917529027641081856));
$t31 = ((($l3) ? (((($l16 >> 56) & 255)) & 31) : $t30) !== 3);
if ($t31) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t33 = F21::run(($l3) ? $l2 : $t32, 1057758, 3);
$t34 = $t33;
if ($t34) { break 1; }
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t35;
$t36 = F1892::run($l0, $l1, 1243920, $l5, $l24);
$l25 = $t36;
$t37 = F1892::run($l0, $l1, 1243992, $l6, $l24);
$l24 = $t37;
__storeI64($l12 + 248, 0);
__storeI64($l12 + 240, 4607182418800017408);
__storeI64($l12 + 256, 0);
__storeF64($l12 + 280, $l24);
__storeF64($l12 + 272, $l25);
__storeI64($l12 + 264, 4607182418800017408);
F1429::run(($l12 + 896) & 0xFFFFFFFF, $l4, ($l12 + 240) & 0xFFFFFFFF);
if (($addr = $l12 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 944, $t38 - $l25);
if (($addr = $l12 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 952, $t39 - $l24);
} while (false);
$l2 = 0;
do {
$t40 = ($l20 !== 14);
if ($t40) { break 1; }
$t41 = F21::run((($l14 < -6917529027641081856)) ? (($l12 + 1024) & 0xFFFFFFFF) : $l13, 1057747, 14);
$l2 = (int)(($t41 === 0));
} while (false);
do {
$t42 = ($l14 < 1);
if ($t42) { break 1; }
F64::run(($l12 + 1024) & 0xFFFFFFFF);
} while (false);
do {
do {
$t43 = ($l2 === 0);
if ($t43) { break 1; }
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t44;
F1893::run(($l12 + 56) & 0xFFFFFFFF, $l0, $l15, 1243920, $l5, $l25);
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t45;
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t46;
F1893::run(($l12 + 40) & 0xFFFFFFFF, $l0, $l15, 1243992, $l6, $l25);
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t47;
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t48;
F1893::run(($l12 + 24) & 0xFFFFFFFF, $l0, $l15, 1246992, $l5, $l25);
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t49;
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t50;
F1893::run(($l12 + 8) & 0xFFFFFFFF, $l0, $l15, 1240312, $l6, $l25);
$l28 = (($l14 === 0)) ? ($l5 * (-0.1)) : $l24;
$l26 = (($l20 === 0)) ? ($l6 * (-0.1)) : $l26;
$l25 = (($l16 === 0)) ? ($l5 * (1.2)) : $l27;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = (($t52 === 0)) ? ($l6 * (1.2)) : $t51;
break 2;
} while (false);
$t53 = F2040::run($l0, $l15, 1243920, -0.1);
$l25 = $t53;
if (($addr = $l12 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t55;
$l28 = $t54 + ($l25 * $l26);
$t56 = F2040::run($l0, $l15, 1243992, -0.1);
$l27 = $t56;
if (($addr = $l12 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t57;
if (($addr = $l12 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t58;
$t59 = F2040::run($l0, $l15, 1246992, 1.2);
$l25 = $l26 * $t59;
$l26 = $l29 + ($l27 * $l24);
$t60 = F2040::run($l0, $l15, 1240312, 1.2);
$l24 = $l24 * $t60;
} while (false);
do {
do {
do {
$t61 = ($l25 <= (1.0E-9));
if ($t61) { break 1; }
$t62 = ($l24 <= (1.0E-9));
if ($t62) { break 1; }
$l4 = 0;
do {
$l2 = (int)(($l17 < -6917529027641081856));
$t63 = ((($l2) ? (((($l17 >> 56) & 255)) & 31) : $l18) !== 17);
if ($t63) { break 1; }
$t64 = F21::run(($l2) ? (($l12 + 1000) & 0xFFFFFFFF) : $l19, 1050228, 17);
$l4 = (int)(($t64 === 0));
} while (false);
do {
$t65 = ($l17 < 1);
if ($t65) { break 1; }
F64::run(($l12 + 1000) & 0xFFFFFFFF);
} while (false);
$t66 = ($l4 === 0);
if ($t66) { break 2; }
__storeI64($l12 + 200, 0);
if (($addr = $l12 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 192, $t67);
__storeI64($l12 + 208, 0);
if (($addr = $l12 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 232, $t68);
if (($addr = $l12 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 224, $t69);
if (($addr = $l12 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 216, $t70);
F1429::run(($l12 + 832) & 0xFFFFFFFF, ($l12 + 896) & 0xFFFFFFFF, ($l12 + 192) & 0xFFFFFFFF);
$l27 = 1.0;
$l29 = 1.0;
break 3;
} while (false);
$l13 = 2;
$t71 = ($l17 < 1);
if ($t71) { break 3; }
F64::run(($l12 + 1000) & 0xFFFFFFFF);
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 832) & 0xFFFFFFFF, ($l12 + 896) & 0xFFFFFFFF, 48);
$l27 = $l5;
$l29 = $l6;
} while (false);
__storeF64($l12 + 888, $l29);
__storeF64($l12 + 880, $l27);
__storeI64($l12 + 808, 0);
__storeI64($l12 + 816, 0);
__storeI64($l12 + 824, 0);
F2208::run(($l12 + 168) & 0xFFFFFFFF, $l28, $l26, $l25, $l24, ($l12 + 896) & 0xFFFFFFFF);
F1842::run(($l12 + 808) & 0xFFFFFFFF, ($l12 + 168) & 0xFFFFFFFF, 0);
__storeI64($l12 + 2040, 0);
__storeI64($l12 + 2048, 0);
__storeI64($l12 + 2056, 0);
$l4 = $l15;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = 4294967295;
$t72 = ($l4 === 4294967295);
if ($t72) { break 3; }
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = !(($l4 ^ \PHP_INT_MIN) < ($t73 ^ \PHP_INT_MIN));
if ($t74) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t75 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t76 = __loadI328U((($l2 + 27) & 0xFFFFFFFF));
$t77 = ($t76 !== 1);
if ($t77) { break 3; }
if (($addr = $l12 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ((127 ^ \PHP_INT_MIN) < ($t78 ^ \PHP_INT_MIN));
if ($t79) { break 3; }
$t80 = F74::run(($l12 + 2040) & 0xFFFFFFFF, 4, 1898507093);
__storeI32($t80, $l4);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t81;
continue 2;
} while (false);
break;
}
F48::run(949253546, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = $l4;
} while (false);
if (($addr = $l7 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1566::run(($l12 + 1544) & 0xFFFFFFFF, ($l12 + 832) & 0xFFFFFFFF, $t82);
do {
do {
do {
do {
if (($addr = $l8 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $l2;
$t84 = !(($l14 ^ \PHP_INT_MIN) < ($t83 ^ \PHP_INT_MIN));
if ($t84) { break 1; }
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = !(($l14 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN));
if ($t86) { break 2; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t88 = __loadI328U((((($t87 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t89 = ($t88 !== 1);
if ($t89) { break 1; }
if (($addr = $l8 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t92 = __loadI32((($t91 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t92;
$t93 = !(($l4 ^ \PHP_INT_MIN) < ($t90 ^ \PHP_INT_MIN));
if ($t93) { break 3; }
if (($addr = $l8 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($t94 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 2018, $t95);
if (($addr = $l4 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l12 + 2029, (int)(($t96 === 0)));
} while (false);
__storeI328($l12 + 2034, 1);
do {
if (($addr = $l12 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t97;
$t98 = ((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t98) { break 1; }
if (($addr = $l12 + 2040) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t99;
break 4;
} while (false);
if (($addr = $l12 + 2040) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t100;
$l20 = (($l14 >> 1) & 9223372036854775807);
$t101 = __ltu64(((\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1))), $l20);
if ($t101) { break 3; }
$l4 = ((((((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l2 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l20 === 0);
if ($t102) { break 4; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t103;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2, $t104);
__storeI32($l4, $l13);
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(949253546, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(949253546, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l25 = 1.0;
$l4 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = ($l14 === 0);
if ($t105) { break 2; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1979::run(($l12 + 1544) & 0xFFFFFFFF, $l0, $t106, $l5, $l6, $l8, 0);
if (($addr = $l12 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t107;
F2205::run(($l12 + 1048) & 0xFFFFFFFF, ($l12 + 1544) & 0xFFFFFFFF);
F1569::run(($l12 + 1544) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 1544) & 0xFFFFFFFF, ($l12 + 1048) & 0xFFFFFFFF, 496);
__copy($__bloodpdfEngineM, ($l12 + 1544) & 0xFFFFFFFF, ($l12 + 832) & 0xFFFFFFFF, 48);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l12 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = ($t108 === 0);
if ($t109) { break 1; }
F85::run($l1);
} while (false);
__storeF64($l12 + 2008, $l25);
__copy($__bloodpdfEngineM, ($l12 + 312) & 0xFFFFFFFF, ($l12 + 1544) & 0xFFFFFFFF, 496);
$l13 = 1;
F2200::run($l0, $l15, ($l12 + 312) & 0xFFFFFFFF, $l27, $l29, $l7, $l8, ($l9 + 1) & 0xFFFFFFFF, $l10, ($l12 + 808) & 0xFFFFFFFF);
F1569::run(($l12 + 312) & 0xFFFFFFFF);
F1409::run(($l12 + 808) & 0xFFFFFFFF);
F1748::run($l11, $l22, ($l12 + 808) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 2064) & 0xFFFFFFFF;
return $l13;
}
}
