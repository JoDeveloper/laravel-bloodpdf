<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1757 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 3840) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
F822::run(($l10 + 176) & 0xFFFFFFFF, $l0, $l2);
$t1 = __loadI64($l10 + 176);
$l11 = $t1;
$t2 = (($l11 & 255) === 1);
if ($t2) { break 2; }
break 3;
} while (false);
F823::run(($l10 + 192) & 0xFFFFFFFF, $l0, $l2);
$t3 = __loadI64($l10 + 192);
$l11 = $t3;
$t4 = (($l11 & 255) !== 1);
if ($t4) { break 2; }
F1152::run($l0, $l2);
} while (false);
do {
do {
do {
do {
$l11 = __shru64($l11, 32);
$t5 = __loadI64($l0 + 264);
$t6 = !__ltu64($l11, $t5);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 256);
$l12 = ($l11 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 712) & 0xFFFFFFFF, ($t7 + (__mul32($l12, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l10 + 712) & 0xFFFFFFFF);
do {
do {
$t8 = __loadI328U($l10 + 3798);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadI328U($l10 + 3747);
$t11 = (($t10 & 255) !== 20);
if ($t11) { break 2; }
} while (false);
F805::run(($l10 + 712) & 0xFFFFFFFF);
break 6;
} while (false);
$l13 = ($l10 + 272) & 0xFFFFFFFF;
$l3 = ($l10 + 248) & 0xFFFFFFFF;
$t12 = __loadI32($l10 + 2856);
$t13 = __loadI64($l10 + 2864);
$l11 = $t13;
F1148::run(($l10 + 152) & 0xFFFFFFFF, $l0, ($l10 + 712) & 0xFFFFFFFF, (($l11 === 0)) ? 1298368 : $t12, $l11, $l2);
$t14 = __loadI64($l10 + 168);
$l11 = $t14;
__storeI64($l10 + 704, $l11);
$t15 = __loadI64($l10 + 160);
__storeI64($l10 + 696, $t15);
$t16 = __loadI64($l10 + 152);
__storeI64($l10 + 688, $t16);
do {
do {
do {
$t17 = __loadI328U($l10 + 3748);
$t18 = ($t17 + 4294967294) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } else { break 3; }
} while (false);
F805::run(($l10 + 712) & 0xFFFFFFFF);
$t19 = __loadI64($l7 + 16);
__storeI64($l3 + 16, $t19);
$t20 = __loadI64($l7);
__storeI64($l3, $t20);
$t21 = __loadI64($l7 + 8);
__storeI64($l3 + 8, $t21);
__storeI328($l10 + 208, 0);
do {
do {
$t22 = __loadI64($l10 + 264);
$l11 = $t22;
$t23 = ($l11 > 0);
if ($t23) { break 1; }
$t24 = ($l11 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run($l3);
} while (false);
$t25 = __loadI64($l10 + 704);
__storeI64($l13 + 16, $t25);
$t26 = __loadI64($l10 + 696);
__storeI64($l13 + 8, $t26);
$t27 = __loadI64($l10 + 688);
__storeI64($l13, $t27);
__storeI32($l10 + 328, $l2);
__storeI3216($l10 + 340, 1);
__storeI32($l10 + 332, $l12);
__storeI32($l10 + 336, 0);
__storeI64($l10 + 296, 0);
__storeI64($l10 + 304, 0);
__storeI64($l10 + 312, 0);
__storeI64($l10 + 320, 0);
F488::run(($l0 + 3200) & 0xFFFFFFFF, ($l10 + 208) & 0xFFFFFFFF);
break 7;
} while (false);
F805::run(($l10 + 712) & 0xFFFFFFFF);
$t28 = __loadI64($l7 + 16);
__storeI64($l3 + 16, $t28);
$t29 = __loadI64($l7);
__storeI64($l3, $t29);
$t30 = __loadI64($l7 + 8);
__storeI64($l3 + 8, $t30);
__storeI328($l10 + 208, 0);
do {
do {
$t31 = __loadI64($l10 + 264);
$l11 = $t31;
$t32 = ($l11 > 0);
if ($t32) { break 1; }
$t33 = ($l11 !== -5764607523034234880);
if ($t33) { break 2; }
} while (false);
F73::run($l3);
} while (false);
$t34 = __loadI64($l10 + 704);
__storeI64($l13 + 16, $t34);
$t35 = __loadI64($l10 + 696);
__storeI64($l13 + 8, $t35);
$t36 = __loadI64($l10 + 688);
__storeI64($l13, $t36);
__storeI32($l10 + 328, $l2);
__storeI3216($l10 + 340, 1);
__storeI32($l10 + 332, $l12);
__storeI32($l10 + 336, 0);
__storeI64($l10 + 296, 0);
__storeI64($l10 + 304, 0);
__storeI64($l10 + 312, 0);
__storeI64($l10 + 320, 0);
F488::run(($l0 + 3176) & 0xFFFFFFFF, ($l10 + 208) & 0xFFFFFFFF);
break 6;
} while (false);
$t37 = __loadI328U($l10 + 3767);
F1448::run(($l10 + 128) & 0xFFFFFFFF, ($l10 + 688) & 0xFFFFFFFF, $t37);
$t38 = __loadI64($l10 + 144);
$l14 = $t38;
__storeI64($l10 + 680, $l14);
$t39 = __loadI64($l10 + 136);
$l15 = $t39;
__storeI64($l10 + 672, $l15);
$t40 = __loadI64($l10 + 128);
__storeI64($l10 + 664, $t40);
do {
$t41 = ($l11 < 1);
if ($t41) { break 1; }
F64::run(($l10 + 688) & 0xFFFFFFFF);
} while (false);
$l13 = ($l10 + 232) & 0xFFFFFFFF;
F142::run(($l10 + 632) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF, $l5);
F143::run(($l10 + 600) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF);
F510::run(($l10 + 568) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF, $l5);
$l3 = $l4 & 1;
$t42 = __loadF64((($l3) ? (($l10 + 576) & 0xFFFFFFFF) : (($l10 + 584) & 0xFFFFFFFF)));
$t43 = __loadI328U((((($l10 + 712) & 0xFFFFFFFF) + (($l3) ? 1632 : 1656)) & 0xFFFFFFFF));
$l4 = $t43;
$l16 = ($l4) ? $t42 : (0.0);
$t44 = __loadF64((($l3) ? (($l10 + 592) & 0xFFFFFFFF) : (($l10 + 568) & 0xFFFFFFFF)));
$t45 = __loadI328U((((($l10 + 712) & 0xFFFFFFFF) + (($l3) ? 1680 : 1608)) & 0xFFFFFFFF));
$l17 = $t45;
$l18 = ($l17) ? $t44 : (0.0);
$l4 = (int)(($l4 === 0));
$l17 = (int)(($l17 === 0));
do {
$t46 = ($l3 === 0);
if ($t46) { break 1; }
$t47 = __loadF64($l10 + 656);
$l19 = $t47;
$t48 = __loadF64($l10 + 640);
$l20 = $t48;
$t49 = __loadF64($l10 + 624);
$l21 = $t49;
$l22 = ($l19 + $l20) + $l21;
$t50 = __loadF64($l10 + 608);
$l6 = $t50;
do {
do {
$t51 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l15) === 0);
if ($t51) { break 1; }
F1501::run(($l10 + 528) & 0xFFFFFFFF, $l1, ($l10 + 664) & 0xFFFFFFFF, ($l10 + 712) & 0xFFFFFFFF);
break 2;
} while (false);
__fill($__bloodpdfEngineM, ($l10 + 528) & 0xFFFFFFFF, 0, 40);
} while (false);
$l22 = $l22 + $l6;
F511::run(($l10 + 48) & 0xFFFFFFFF, ($l10 + 2160) & 0xFFFFFFFF, $l5);
do {
do {
$t52 = __loadI64($l10 + 48);
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
$t54 = __loadI328U($l10 + 3749);
$t55 = __loadI64($l10 + 56);
$t56 = F512::run($t54, \unpack('e', \pack('q', $t55))[1], $l20, $l19, $l6, $l21);
$l23 = $t56;
break 2;
} while (false);
$t57 = __loadF64($l10 + 536);
$l23 = $t57;
} while (false);
F511::run(($l10 + 32) & 0xFFFFFFFF, ($l10 + 2736) & 0xFFFFFFFF, $l5);
$l24 = $l22 + $l23;
$l23 = $l24;
do {
$t58 = __loadI64($l10 + 32);
$t59 = ($t58 !== 1);
if ($t59) { break 1; }
$t60 = __loadI328U($l10 + 3749);
$t61 = __loadI64($l10 + 40);
$t62 = F512::run($t60, \unpack('e', \pack('q', $t61))[1], $l20, $l19, $l6, $l21);
$l23 = $l22 + $t62;
} while (false);
F511::run(($l10 + 16) & 0xFFFFFFFF, ($l10 + 2232) & 0xFFFFFFFF, $l5);
$l25 = 1000000000.0;
do {
$t63 = __loadI64($l10 + 16);
$t64 = ($t63 !== 1);
if ($t64) { break 1; }
$t65 = __loadI328U($l10 + 3749);
$t66 = __loadI64($l10 + 24);
$t67 = F512::run($t65, \unpack('e', \pack('q', $t66))[1], $l20, $l19, $l6, $l21);
$l25 = $l22 + $t67;
} while (false);
F511::run($l10, ($l10 + 2208) & 0xFFFFFFFF, $l5);
do {
$t68 = __loadI64($l10);
$t69 = ($t68 !== 1);
if ($t69) { break 1; }
$t70 = __loadI328U($l10 + 3749);
$t71 = __loadI64($l10 + 8);
$t72 = F512::run($t70, \unpack('e', \pack('q', $t71))[1], $l20, $l19, $l6, $l21);
$l5 = $l22 + $t72;
break 6;
} while (false);
do {
$t73 = __loadI328U($l10 + 3750);
$t74 = ($t73 === 0);
if ($t74) { break 1; }
$l5 = $l22;
break 6;
} while (false);
$t75 = __loadF64($l10 + 528);
$l5 = $l22 + $t75;
do {
$t76 = __loadI328U($l10 + 2176);
$t77 = ($t76 === 0);
if ($t77) { break 1; }
$t78 = F157::run($l5, $l24);
$l5 = $t78;
} while (false);
$t79 = F157::run($l25, $l5);
$l5 = $t79;
break 5;
} while (false);
$t80 = __loadF64($l10 + 632);
$l19 = $t80;
$t81 = __loadF64($l10 + 648);
$l20 = $t81;
$t82 = __loadF64($l10 + 600);
$l21 = $t82;
$t83 = __loadF64($l10 + 616);
$l24 = $t83;
$l22 = (($l19 + $l20) + $l21) + $l24;
F511::run(($l10 + 112) & 0xFFFFFFFF, ($l10 + 2736) & 0xFFFFFFFF, $l6);
$t84 = __loadI64($l10 + 112);
$t85 = ($t84 === 1);
if ($t85) { break 2; }
F511::run(($l10 + 96) & 0xFFFFFFFF, ($l10 + 2184) & 0xFFFFFFFF, $l6);
do {
$t86 = __loadI64($l10 + 96);
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
$t88 = __loadI328U($l10 + 3749);
$t89 = __loadI64($l10 + 104);
$t90 = F1141::run($t88, \unpack('e', \pack('q', $t89))[1], $l19, $l20, $l21, $l24);
$l23 = $l22 + $t90;
break 4;
} while (false);
$t91 = __loadI64($l0 + 1904);
__storeI64($l10 + 520, $t91);
$t92 = __loadI64($l0 + 1880);
__storeI64($l10 + 512, $t92);
$t93 = __loadI64($l0 + 1856);
__storeI64($l10 + 504, $t93);
$t94 = __loadI64($l0 + 1832);
__storeI64($l10 + 496, $t94);
$t95 = __loadI64($l0 + 1984);
__storeI64($l10 + 488, $t95);
$t96 = __loadI64($l0 + 1976);
__storeI64($l10 + 480, $t96);
$t97 = __loadI64($l0 + 1968);
__storeI64($l10 + 472, $t97);
$t98 = __loadI64($l0 + 3088);
$l11 = $t98;
F1492::run(($l10 + 368) & 0xFFFFFFFF, $l0, $l1, $l12, $l2, ($l10 + 664) & 0xFFFFFFFF, $l5, $l6, $l7, 0, 0.0, 0, 0.0);
F460::run(($l0 + 1752) & 0xFFFFFFFF, ($l10 + 472) & 0xFFFFFFFF);
F461::run(($l0 + 3080) & 0xFFFFFFFF, $l11);
$t99 = __loadF64($l10 + 392);
$l23 = $t99;
$t100 = __loadI32($l10 + 400);
$t101 = __loadI64($l10 + 408);
$t102 = __loadI64($l10 + 416);
F476::run($t100, $t101, $t102);
break 3;
} while (false);
F48::run(576290715, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t103 = __loadI328U($l10 + 3749);
$t104 = __loadI64($l10 + 120);
$t105 = F1141::run($t103, \unpack('e', \pack('q', $t104))[1], $l19, $l20, $l21, $l24);
$l23 = $l22 + $t105;
} while (false);
F511::run(($l10 + 80) & 0xFFFFFFFF, ($l10 + 2280) & 0xFFFFFFFF, $l6);
$l25 = 1000000000.0;
do {
$t106 = __loadI64($l10 + 80);
$t107 = ($t106 !== 1);
if ($t107) { break 1; }
$t108 = __loadI328U($l10 + 3749);
$t109 = __loadI64($l10 + 88);
$t110 = F1141::run($t108, \unpack('e', \pack('q', $t109))[1], $l19, $l20, $l21, $l24);
$l25 = $l22 + $t110;
} while (false);
F511::run(($l10 + 64) & 0xFFFFFFFF, ($l10 + 2256) & 0xFFFFFFFF, $l6);
$l5 = 0.0;
$t111 = __loadI64($l10 + 64);
$t112 = ($t111 !== 1);
if ($t112) { break 1; }
$t113 = __loadI328U($l10 + 3749);
$t114 = __loadI64($l10 + 72);
$t115 = F1141::run($t113, \unpack('e', \pack('q', $t114))[1], $l19, $l20, $l21, $l24);
$l5 = $l22 + $t115;
} while (false);
$t116 = F152::run($l5, $l25);
$t117 = F375::run($l23, $l5, $t116);
$l6 = $t117;
$t118 = F152::run(0.0, $l23 - $l22);
$l22 = $t118;
$t119 = __loadI64($l10 + 680);
__storeI64($l13 + 16, $t119);
$t120 = __loadI64($l10 + 672);
__storeI64($l13 + 8, $t120);
$t121 = __loadI64($l10 + 664);
__storeI64($l13, $t121);
$t122 = __loadI64($l8);
$l11 = $t122;
$t123 = __loadF64($l10 + 3568);
$l19 = $t123;
$t124 = __loadF64($l10 + 3576);
$l20 = $t124;
$t125 = __loadI32($l10 + 3704);
$l0 = $t125;
F805::run(($l10 + 712) & 0xFFFFFFFF);
__storeI32($l10 + 344, $l2);
__storeI64($l10 + 212, 0);
__storeI32($l10 + 208, 1097374);
__storeI64($l10 + 220, 0);
__storeI32($l10 + 228, 0);
__storeI3216($l10 + 356, 256);
__storeI32($l10 + 352, $l0);
__storeI32($l10 + 348, $l12);
__storeI328($l10 + 359, $l4);
__storeI328($l10 + 358, $l17);
__storeF64($l10 + 312, $l16);
__storeF64($l10 + 304, $l18);
__storeF64($l10 + 296, $l25);
__storeF64($l10 + 288, $l5);
__storeF64($l10 + 280, $l6);
__storeF64($l10 + 272, $l22);
__storeF64($l10 + 264, $l23);
__storeI64($l10 + 256, $l11);
__storeI3216($l10 + 360, 0);
__storeF64($l10 + 328, $l20);
__storeF64($l10 + 320, $l19);
__storeI64($l10 + 336, 0);
F1758::run($l9, ($l10 + 208) & 0xFFFFFFFF);
$l11 = __add64($l11, 1);
$t126 = ($l11 === 0);
if ($t126) { break 2; }
__storeI64($l8, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 3840) & 0xFFFFFFFF;
return;
} while (false);
F45::run(576290715, 429);
throw new \RuntimeException('wasm trap: unreachable');
}
}
