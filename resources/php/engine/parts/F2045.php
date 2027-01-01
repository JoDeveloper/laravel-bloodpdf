<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2045 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 3232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
$t1 = ($l12 === 0);
if ($t1) { break 1; }
if (($addr = $l2 + 485) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
$t5 = ($l13 <= (0.0));
if ($t5) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t6;
F1916::run(($l11 + 3176) & 0xFFFFFFFF, $l14, $l12);
F1567::run(($l11 + 3152) & 0xFFFFFFFF, $l14, $l12, $l2);
if (($addr = $l11 + 3152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t7;
if (($addr = $l11 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t8;
F1916::run(($l11 + 3120) & 0xFFFFFFFF, (($l16 === 0)) ? 1298688 : $l15, $l16);
if (($addr = $l2 + 474) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t9;
$l18 = 1;
$l19 = 0;
$l20 = 0;
do {
$l1 = $l7 & 1;
$t10 = ($l1 === 0);
if ($t10) { break 1; }
$l18 = 1;
$l19 = 0;
do {
if (($addr = $l2 + 76) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 77) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l7 = ($t14) ? $l17 : $t13;
$t15 = ($l7 < 16777216);
if ($t15) { break 1; }
$l19 = 0;
$l20 = 0;
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t17 = (((int)(($t16 > (0.0)))) === 0);
if ($t17) { break 2; }
$l19 = 1;
$l18 = 0;
$l20 = $l7;
break 2;
} while (false);
$l20 = 0;
} while (false);
if (($addr = $l2 + 109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t18;
if (($addr = $l2 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t19;
do {
do {
do {
do {
$t20 = ($l1 === 0);
if ($t20) { break 1; }
$l1 = ($l2 + 48) & 0xFFFFFFFF;
do {
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t21;
$t22 = ($l22 > (0.0));
if ($t22) { break 1; }
$l23 = 0;
__storeI328($l11 + 3040, 0);
break 3;
} while (false);
F1571::run(($l11 + 3040) & 0xFFFFFFFF, $l0, $l3, $l4, $l1, ($l11 + 3176) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l23 = 1;
if (($addr = $l11 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = $t23;
if ($t24) { break 2; }
__storeI328($l11 + 96, 1);
if (($addr = $l11 + 3120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 104, $t25);
if (($addr = $l11 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 112, $t26);
if (($addr = $l11 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 120, $t27);
if (($addr = $l11 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 128, $t28);
F1572::run(($l11 + 2880) & 0xFFFFFFFF, $l0, $l3, $l4, $l1, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 96) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l23 = 0;
break 3;
} while (false);
$l23 = 0;
__storeI328($l11 + 2880, 0);
__storeI328($l11 + 3040, 0);
$l24 = 0;
break 3;
} while (false);
__storeI328($l11 + 2880, 0);
} while (false);
$l24 = 0;
$t29 = ($l18 ^ 1) | $l23;
if ($t29) { break 1; }
$l23 = 0;
if (($addr = $l11 + 2880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = $t30;
if ($t31) { break 1; }
$t32 = __loadI64((($l2 + 64) & 0xFFFFFFFF));
$l16 = $t32;
$t33 = __loadI64((($l2 + 56) & 0xFFFFFFFF));
$t34 = (((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t33) === 0);
if ($t34) { break 1; }
$t35 = (((int)(($l22 > (0.0)))) === 0);
if ($t35) { break 1; }
$t36 = F1564::run($l0, $l3, 4, $l1);
$l24 = $t36;
} while (false);
$l25 = 0.75;
do {
if (($addr = $l2 + 488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = $t37;
if ($t38) { break 1; }
$t39 = F2046::run($l2);
$l25 = $t39;
} while (false);
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $l25 * $t40;
$l1 = 0;
do {
do {
if (($addr = $l2 + 108) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = ($t41 === 1);
if ($t42) { break 1; }
$l27 = 0;
break 2;
} while (false);
$l27 = 0;
$l7 = ($l7) ? $l17 : $l21;
$t43 = ($l7 < 16777216);
if ($t43) { break 1; }
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = ((int)(($t44 > (0.0)))) & ((int)(($l26 > (0.0))));
$l27 = ($l1) ? $l7 : 0;
} while (false);
do {
do {
do {
do {
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t45;
$l28 = ((int)(($l22 > (0.0)))) & ((int)(($l26 > (0.0))));
$t46 = $l28;
if ($t46) { break 1; }
__storeI328($l11 + 2800, 0);
break 2;
} while (false);
$l7 = ($l2 + 80) & 0xFFFFFFFF;
F1571::run(($l11 + 2800) & 0xFFFFFFFF, $l0, $l3, $l4, $l7, ($l11 + 3176) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
if (($addr = $l11 + 2800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 === 0);
if ($t48) { break 2; }
} while (false);
__storeI328($l11 + 2640, 0);
break 2;
} while (false);
__storeI328($l11 + 56, 1);
if (($addr = $l11 + 3120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 64, $t49);
if (($addr = $l11 + 3128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 72, $t50);
if (($addr = $l11 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 80, $t51);
if (($addr = $l11 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 88, $t52);
F1572::run(($l11 + 2640) & 0xFFFFFFFF, $l0, $l3, $l4, $l7, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 56) & 0xFFFFFFFF, $l2, $l5, $l6, $l17);
$l28 = 0;
} while (false);
$l21 = 1;
$l7 = 1;
do {
$t53 = ($l18 ^ 1) | $l23;
if ($t53) { break 1; }
$l7 = 1;
if (($addr = $l11 + 2880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = $t54 & 255;
if ($t55) { break 1; }
$l7 = (int)((($l24 & 255) !== 0));
} while (false);
do {
$t56 = $l1 | $l28;
if ($t56) { break 1; }
if (($addr = $l11 + 2640) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t57;
$t58 = $l7 | $l21;
if ($t58) { break 1; }
do {
if (($addr = $l11 + 2880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$t60 = ($t59 !== 1);
if ($t60) { break 1; }
F137::run(($l11 + 2880) & 0xFFFFFFFF);
} while (false);
do {
$t61 = ($l23 === 0);
if ($t61) { break 1; }
F136::run(($l11 + 3040) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 === 0);
if ($t63) { break 2; }
F85::run($l15);
break 2;
} while (false);
$l29 = $l20 << (8 & 63);
$l30 = $l19;
$l31 = (($l24 >> 32) & 4294967295);
$l32 = $l27 << (8 & 63);
$l33 = $l1;
$l34 = $l13 * $l22;
$l17 = (((int)(($l13 < (1.0)))) & $l7) & $l21;
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t64;
$l36 = $l13 * $l35;
$l1 = 0;
$l18 = 0;
$l37 = 0;
do {
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t65;
$t66 = ($l16 === 0);
if ($t66) { break 1; }
F78::run(($l11 + 8) & 0xFFFFFFFF, 0, 0, 0, 8, $l16, 0, 2534058697);
if (($addr = $l11 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t67;
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t68;
} while (false);
$l29 = $l29 | $l30;
$l20 = ($l31 & 0xFFFFFFFF);
$l30 = $l32 | $l33;
$l38 = ($l17) ? $l22 : $l34;
$l34 = ($l17) ? $l35 : $l36;
__storeI64($l11 + 2632, $l37);
__storeI64($l11 + 2624, 0);
__storeI32($l11 + 2620, 0);
__storeI32($l11 + 2616, $l18);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l16 === 0);
if ($t69) { break 2; }
if (($addr = $l2 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t71 = __loadF64((($t70 + $l1) & 0xFFFFFFFF));
$l22 = $t71;
$t72 = F74::run(($l11 + 2616) & 0xFFFFFFFF, 8, 2534058697);
__storeF64($t72, $l25 * $l22);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t73 = ($l17 === 0);
if ($t73) { break 1; }
F1833::run($l10, $l13);
} while (false);
__storeI6432($l11 + 2600, $l29);
__storeI648((($l11 + 2604) & 0xFFFFFFFF), (($l29 >> 32) & 4294967295));
__storeI328($l11 + 2480, 0);
if (($addr = $l11 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2520, $t74);
if (($addr = $l11 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2528, $t75);
if (($addr = $l11 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2536, $t76);
if (($addr = $l2 + 489) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t77;
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t78;
if (($addr = $l2 + 479) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t79;
if (($addr = $l2 + 480) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t80;
if (($addr = $l2 + 481) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t81;
$l27 = ($l11 + 2320) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l27, ($l11 + 3040) & 0xFFFFFFFF, 80);
__storeI6432($l11 + 2605, $l30);
__storeI648((($l11 + 2609) & 0xFFFFFFFF), (($l30 >> 32) & 4294967295));
__storeI328($l11 + 2610, $l19);
__storeI328($l11 + 2612, $l23);
__storeI328($l11 + 2611, $l1);
__storeF64($l11 + 2568, $l26);
__storeF64($l11 + 2592, $l38);
__storeF64($l11 + 2584, $l34);
__storeF64($l11 + 2576, $l25 * $l22);
if (($addr = $l11 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2544, $t82);
if (($addr = $l11 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2552, $t83);
if (($addr = $l11 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 2560, $t84);
__copy($__bloodpdfEngineM, ($l11 + 2000) & 0xFFFFFFFF, ($l11 + 2880) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l11 + 2400) & 0xFFFFFFFF, ($l11 + 2800) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ((($l11 + 2000) & 0xFFFFFFFF) + 160) & 0xFFFFFFFF, ($l11 + 2640) & 0xFFFFFFFF, 160);
__storeI328($l11 + 2613, $l18);
do {
do {
do {
do {
do {
do {
do {
do {
$t85 = (($l24 & 255) !== 1);
if ($t85) { break 1; }
$t86 = $l21;
if ($t86) { break 2; }
F1570::run(($l11 + 2000) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t87 = ($l34 < $l38);
if ($t87) { break 1; }
$t88 = ($l38 != $l38);
if ($t88) { break 1; }
do {
$t89 = ($l34 == $l38);
if ($t89) { break 1; }
$l34 = $l38;
break 2;
} while (false);
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l38))[1]) | (\unpack('q', \pack('e', $l34))[1]))))[1];
} while (false);
$l3 = 1;
$t90 = ($l34 < (0.999));
if ($t90) { break 4; }
__storeI6432($l11 + 1373, $l30);
__storeI648((($l11 + 1377) & 0xFFFFFFFF), (($l30 >> 32) & 4294967295));
__storeI6432($l11 + 1368, $l29);
__storeI648($l11 + 1372, (($l29 >> 32) & 4294967295));
$l1 = ($l11 + 1368) & 0xFFFFFFFF;
$l16 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t91 = (((int)(($l16 === 0))) === 0);
if ($t91) { break 1; }
$l3 = 0;
break 6;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$t93 = ($t92 !== 1);
if ($t93) { break 1; }
$l3 = 1;
$t94 = __loadI32((($l1 + 1) & 0xFFFFFFFF));
$t95 = ($t94 < 4278190080);
if ($t95) { break 6; }
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l1 = ($l1 + 5) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 136) & 0xFFFFFFFF, ($l11 + 2000) & 0xFFFFFFFF, 616);
do {
$t96 = $l18 & 1;
if ($t96) { break 1; }
$l1 = $l18 ^ 1;
break 3;
} while (false);
F1414::run($l10, ($l11 + 2000) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
} while (false);
F1567::run(($l11 + 32) & 0xFFFFFFFF, $l14, $l12, $l2);
$t97 = F1568::run($l0, $l20, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 3176) & 0xFFFFFFFF, ($l11 + 32) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l34, $l8, $l9, $l10, 4096.0);
$t98 = (($l1 & 255) === 0);
if ($t98) { break 3; }
__copy($__bloodpdfEngineM, ($l11 + 1384) & 0xFFFFFFFF, ($l11 + 136) & 0xFFFFFFFF, 616);
$l9 = ($l11 + 1384) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = ($l11 + 2000) & 0xFFFFFFFF;
if (($addr = $l2 + 490) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = (($l21 & ($l7 & ($l3 & $t99))) !== 1);
if ($t100) { break 1; }
$t101 = $l18 & 1;
if ($t101) { break 1; }
if (($addr = $l11 + 2520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t102;
if (($addr = $l11 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t103;
__storeI64($l11 + 3224, 0);
__storeI64($l11 + 3216, 0);
__storeI64($l11 + 3208, 0);
$l0 = (($l24 === 0)) ? 1298688 : $l4;
$l1 = 0;
$l22 = 0.0;
$l12 = 0;
$l25 = 0.0;
$l13 = 0.0;
$l26 = 0.0;
$l29 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l3 = (int)(($l12 === $l24));
$t104 = $l3;
if ($t104) { break 1; }
$t105 = !(($l12 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t105) { break 7; }
$l2 = ($l12 & 0xFFFFFFFF);
$t106 = __loadI328U((($l4 + ((($l2 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t107 = $t106;
if ($t107) { break 2; }
} while (false);
do {
$t108 = (($l1 & 1) === 0);
if ($t108) { break 1; }
$l16 = (\is_int($v64 = $l12 - $l29) ? $v64 : __sub64($l12, $l29));
$l16 = ((($l12 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? 0 : $l16;
$l1 = ($l0 + (__mul32((($l29 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l16 === 0);
if ($t109) { break 2; }
$t110 = F74::run(($l11 + 3208) & 0xFFFFFFFF, 56, 530698621);
__copy($__bloodpdfEngineM, $t110, $l1, 56);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l1 = ($l1 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t111 = $l3;
if ($t111) { break 3; }
$l2 = ($l12 & 0xFFFFFFFF);
$l25 = 0.0;
$l1 = 0;
$l29 = $l12;
$l22 = 0.0;
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
do {
do {
do {
$l2 = ($l0 + ((($l2 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$t113 = $t112;
if ($t113 === 0) { break 1; } elseif ($t113 === 1) { break 2; } elseif ($t113 === 2) { break 3; } elseif ($t113 === 3) { continue 4; } else { break 1; }
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t114;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t115;
continue 3;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t116 - $l26;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t117 - $l13;
$l1 = ((int)(((\abs((($l22 * $l6) - ($l25 * $l5)))) > (0.001)))) | $l1;
$t118 = (((int)((((\abs($l5)) + (\abs($l6))) > ((\abs($l25)) + (\abs($l22)))))) === 0);
if ($t118) { continue 2; }
$l22 = $l5;
$l25 = $l6;
continue 2;
} while (false);
$l1 = 1;
continue 1;
}
} while (false);
if (($addr = $l11 + 3224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t119;
if (($addr = $l11 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t120;
do {
do {
if (($addr = $l11 + 3216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t121;
$t122 = ($l12 === 0);
if ($t122) { break 1; }
if (($addr = $l11 + 3212) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t123;
__copy($__bloodpdfEngineM, ($l11 + 752) & 0xFFFFFFFF, ($l11 + 2000) & 0xFFFFFFFF, 616);
F2047::run(($l11 + 752) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = ($t124 === 0);
if ($t125) { break 1; }
$t126 = __loadI6432U($l11 + 1272);
F85::run($t126);
} while (false);
__storeI32($l11 + 1358, 0);
__storeI328($l11 + 1357, 0);
__storeI64($l11 + 1288, $l16);
__storeI64($l11 + 1280, $l12);
__storeI32($l11 + 1276, $l2);
__storeI32($l11 + 1272, $l1);
do {
if (($addr = $l11 + 1152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$t128 = ($t127 !== 1);
if ($t128) { break 1; }
F136::run(($l11 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 1152, 0);
do {
if (($addr = $l11 + 912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t129 = \ord($__bloodpdfEngineM[$addr]);
$t130 = ($t129 !== 1);
if ($t130) { break 1; }
F137::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 912, 0);
F1414::run($l10, ($l11 + 752) & 0xFFFFFFFF);
break 2;
} while (false);
$t131 = ($l16 === 0);
if ($t131) { break 1; }
F85::run($l1);
} while (false);
__storeI32($l11 + 2601, 0);
__storeI328($l11 + 2600, 0);
do {
if (($addr = $l11 + 2320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t132 = \ord($__bloodpdfEngineM[$addr]);
$t133 = ($t132 !== 1);
if ($t133) { break 1; }
F136::run($l27);
} while (false);
__storeI328($l11 + 2320, 0);
do {
if (($addr = $l11 + 2000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t134 = \ord($__bloodpdfEngineM[$addr]);
$t135 = ($t134 !== 1);
if ($t135) { break 1; }
F137::run(($l11 + 2000) & 0xFFFFFFFF);
} while (false);
__storeI328($l11 + 2000, 0);
} while (false);
F1414::run($l10, $l9);
} while (false);
$t136 = ($l17 === 0);
if ($t136) { break 2; }
F1839::run($l10);
break 2;
} while (false);
F48::run(265349310, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l11 + 3232) & 0xFFFFFFFF;
}
}
