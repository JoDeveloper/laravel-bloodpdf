<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1915 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l9 = ($__bloodpdfEngineG0 - 608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
$t0 = ($l8 > 12);
if ($t0) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l7 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3;
$t4 = ($l11 <= 16383);
if ($t4) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l12 = ($l7 + 344) & 0xFFFFFFFF;
__storeI32($l12, ($l11 + 1) & 0xFFFFFFFF);
do {
$t5 = F383::run(1231816, $l3);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
F1898::run(($l9 + 584) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
if (($addr = $l9 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
if (($addr = $l9 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t8;
F1916::run($l0, (($l10 === 0)) ? 1298688 : $l3, $l10);
if (($addr = $l9 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 0);
if ($t10) { break 2; }
F85::run($l3);
break 2;
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
$l14 = (int)(($l13 < -6917529027641081856));
$l11 = ($l14) ? $l3 : $t11;
$l15 = 0;
do {
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = ($l14) ? (((($l13 >> 56) & 255)) & 31) : $t13;
$l13 = (\is_int($v64 = $l16 + -3) ? $v64 : __add64($l16, -3));
$t14 = ((2 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t14) { break 1; }
do {
do {
$t15 = ($l13 & 0xFFFFFFFF);
if ($t15 === 0) { break 2; } elseif ($t15 === 1) { break 3; } elseif ($t15 === 2) { break 1; } else { break 2; }
} while (false);
$t16 = F21::run($l11, 1058916, 5);
$t17 = $t16;
if ($t17) { break 2; }
$t18 = F1892::run($l1, $l2, 1243920, $l4, $l6);
$l17 = $t18;
$t19 = F1892::run($l1, $l2, 1243992, $l5, $l6);
$l18 = $t19;
$t20 = F1892::run($l1, $l2, 1246992, $l4, $l6);
$l4 = $t20;
$t21 = F1892::run($l1, $l2, 1240312, $l5, $l6);
__storeF64($l0 + 24, $t21);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l18);
__storeF64($l0, $l17);
break 3;
} while (false);
$l15 = 1;
$t22 = F21::run($l11, 1056717, 3);
$t23 = $t22;
if ($t23) { break 1; }
$t24 = F1892::run($l1, $l2, 1243920, $l4, $l6);
$l17 = $t24;
$t25 = F1892::run($l1, $l2, 1243992, $l5, $l6);
$l18 = $t25;
F1893::run(($l9 + 144) & 0xFFFFFFFF, $l1, $l2, 1246992, $l4, $l6);
if (($addr = $l9 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t26;
if (($addr = $l9 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t27;
F1893::run(($l9 + 128) & 0xFFFFFFFF, $l1, $l2, 1240312, $l5, $l6);
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t28;
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t29;
__storeF64($l0 + 16, (($l10 === 0)) ? $l4 : $l19);
__storeF64($l0 + 8, $l18);
__storeF64($l0, $l17);
__storeF64($l0 + 24, (($l13 === 0)) ? $l5 : $l6);
break 2;
} while (false);
do {
do {
$t30 = F383::run(1225760, $l3);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
__storeI64($l9 + 576, 0);
__storeI64($l9 + 568, 0);
__storeI64($l9 + 560, 0);
__storeI64($l9 + 552, 0);
do {
do {
$t32 = ($l16 !== 6);
if ($t32) { break 1; }
$t33 = F21::run($l11, 1056569, 6);
$t34 = $t33;
if ($t34) { break 1; }
$l11 = 1;
$t35 = F1917::run($l1, $l2, $l12);
$l3 = $t35;
break 2;
} while (false);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t37 = __loadI32((((($t36 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l3 = $t37;
$l11 = 0;
} while (false);
$l12 = ($l8 + 1) & 0xFFFFFFFF;
$l15 = ((($l9 + 440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l20 = 0;
$l21 = 0;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l3 === 4294967295);
if ($t38) { break 2; }
$t39 = !(($l3 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t39) { break 4; }
do {
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t40 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t41 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t42 = ($t41 !== 1);
if ($t42) { break 1; }
$t43 = F1897::run($l1, $l3);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
F873::run(($l9 + 24) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t45;
__storeI64($l9 + 272, $l16);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 264, $t46);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 256, $t47);
F1744::run($l9, ($l9 + 256) & 0xFFFFFFFF);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t48;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t49;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t50;
do {
$t51 = ($l16 < 1);
if ($t51) { break 1; }
F64::run(($l9 + 256) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 536, $l22);
__storeI32($l9 + 532, 0);
__storeI32($l9 + 528, $l8);
__storeI64($l9 + 544, $l13);
F1915::run(($l9 + 496) & 0xFFFFFFFF, $l1, $l3, ($l9 + 528) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, $l12);
do {
$t52 = ($l13 < 1);
if ($t52) { break 1; }
F64::run(($l9 + 528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t53;
do {
if (($addr = $l9 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t54;
$t55 = ($l18 > (0.0));
if ($t55) { break 1; }
$t56 = (((int)(($l17 > (0.0)))) === 0);
if ($t56) { break 2; }
} while (false);
F1895::run(($l9 + 440) & 0xFFFFFFFF, $l1, $l3, 1225736);
do {
do {
if (($addr = $l9 + 440) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 488, $t59);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 480, $t60);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 472, $t61);
F1891::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 472) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 < 1);
if ($t63) { break 1; }
F64::run(($l9 + 472) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 392) & 0xFFFFFFFF, ($l9 + 184) & 0xFFFFFFFF, 48);
if (($addr = $l9 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1563::run(($l9 + 368) & 0xFFFFFFFF, $t64, $t65, $l18, $l17, 0.0, 0.0);
if (($addr = $l9 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t66;
if (($addr = $l9 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t67;
F1567::run(($l9 + 160) & 0xFFFFFFFF, (($l13 === 0)) ? 1298688 : $l3, $l13, ($l9 + 392) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 === 0);
if ($t69) { break 1; }
F85::run($l3);
} while (false);
do {
$t70 = ($l20 === 0);
if ($t70) { break 1; }
F85::run($l21);
} while (false);
if (($addr = $l9 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t71;
if (($addr = $l9 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t72;
if (($addr = $l9 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t73;
F1916::run(($l9 + 336) & 0xFFFFFFFF, (($l13 === 0)) ? 1298688 : $l21, $l13);
break 2;
} while (false);
if (($addr = $l9 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 360, $t74);
if (($addr = $l9 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 352, $t75);
if (($addr = $l9 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 344, $t76);
if (($addr = $l9 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 336, $t77);
} while (false);
F1559::run(($l9 + 184) & 0xFFFFFFFF, ($l9 + 552) & 0xFFFFFFFF, ($l9 + 336) & 0xFFFFFFFF, $l14);
if (($addr = $l9 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 576, $t78);
if (($addr = $l9 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 568, $t79);
if (($addr = $l9 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 560, $t80);
if (($addr = $l9 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 552, $t81);
$l14 = 1;
} while (false);
$t82 = $l11;
if ($t82) { break 2; }
$t83 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l3 = $t83;
continue 1;
}
} while (false);
if (($addr = $l9 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t84);
if (($addr = $l9 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t85);
if (($addr = $l9 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t86);
if (($addr = $l9 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t87);
$t88 = ($l20 === 0);
if ($t88) { break 3; }
F85::run($l21);
break 3;
} while (false);
do {
$t89 = ($l15 === 0);
if ($t89) { break 1; }
$t90 = F21::run($l11, 1057758, 3);
$t91 = $t90;
if ($t91) { break 1; }
F1918::run(($l9 + 304) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l9 + 304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$t93 = ($t92 === 0);
if ($t93) { break 1; }
if (($addr = $l9 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t94;
$l3 = ($l9 + 312) & 0xFFFFFFFF;
$t95 = F1564::run($l1, $l7, 0, $l3);
$l10 = $t95;
do {
$t96 = ($l13 < 1);
if ($t96) { break 1; }
F64::run($l3);
} while (false);
$t97 = (($l10 & 255) !== 1);
if ($t97) { break 1; }
do {
$l3 = (((($l10 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t98 = F1897::run($l1, $l3);
$t99 = $t98 & 1;
if ($t99) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 4;
} while (false);
$t100 = F1892::run($l1, $l2, 1243920, $l4, $l6);
$l17 = $t100;
$t101 = F1892::run($l1, $l2, 1243992, $l5, $l6);
$l18 = $t101;
F873::run(($l9 + 104) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l9 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t102;
__storeI64($l9 + 248, $l16);
if (($addr = $l9 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 240, $t103);
if (($addr = $l9 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 232, $t104);
F1744::run(($l9 + 80) & 0xFFFFFFFF, ($l9 + 232) & 0xFFFFFFFF);
if (($addr = $l9 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t105;
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t106;
if (($addr = $l9 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t107;
do {
$t108 = ($l16 < 1);
if ($t108) { break 1; }
F64::run(($l9 + 232) & 0xFFFFFFFF);
} while (false);
__storeI32($l9 + 284, 0);
__storeI32($l9 + 280, $l11);
__storeI64($l9 + 296, $l10);
__storeI64($l9 + 288, $l13);
do {
$l12 = (int)(($l10 < -6917529027641081856));
$t109 = ((($l12) ? (((($l10 >> 56) & 255)) & 31) : $l13) !== 6);
if ($t109) { break 1; }
$t110 = F21::run(($l12) ? (($l9 + 280) & 0xFFFFFFFF) : $l11, 1055564, 6);
$t111 = $t110;
if ($t111) { break 1; }
do {
$t112 = ($l10 < 1);
if ($t112) { break 1; }
F64::run(($l9 + 280) & 0xFFFFFFFF);
} while (false);
F1893::run(($l9 + 64) & 0xFFFFFFFF, $l1, $l2, 1246992, $l4, $l6);
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t113;
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t114;
F1893::run(($l9 + 48) & 0xFFFFFFFF, $l1, $l2, 1240312, $l5, $l6);
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t115;
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t116;
__storeF64($l0 + 16, (($l10 === 0)) ? $l4 : $l19);
__storeF64($l0 + 8, $l18);
__storeF64($l0, $l17);
__storeF64($l0 + 24, (($l13 === 0)) ? $l5 : $l6);
break 4;
} while (false);
F1915::run(($l9 + 184) & 0xFFFFFFFF, $l1, $l3, ($l9 + 280) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l8 + 1) & 0xFFFFFFFF);
do {
$t117 = ($l10 < 1);
if ($t117) { break 1; }
F64::run(($l9 + 280) & 0xFFFFFFFF);
} while (false);
if (($addr = $l9 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t118;
if (($addr = $l9 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t119;
if (($addr = $l9 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t120;
if (($addr = $l9 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 24, $t121);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l18 + $l5);
__storeF64($l0, $l17 + $l6);
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F48::run(1306029916, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 608) & 0xFFFFFFFF;
}
}
