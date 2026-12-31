<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1517 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l10 = ($__bloodpdfEngineG0 - 3792) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
do {
do {
do {
do {
$t0 = (($l3 & 1) === 0);
if ($t0) { break 1; }
F145::run(($l10 + 208) & 0xFFFFFFFF, $l0, $l2);
$t1 = __loadI64($l10 + 208);
$l11 = $t1;
$t2 = (($l11 & 255) === 1);
if ($t2) { break 2; }
break 3;
} while (false);
F146::run(($l10 + 224) & 0xFFFFFFFF, $l0, $l2);
$t3 = __loadI64($l10 + 224);
$l11 = $t3;
$t4 = (($l11 & 255) !== 1);
if ($t4) { break 2; }
F1138::run($l0, $l2);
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
$l3 = ($l11 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 856) & 0xFFFFFFFF, ($t7 + (__mul32($l3, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l10 + 856) & 0xFFFFFFFF);
do {
do {
$t8 = __loadI328U($l10 + 3756);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadI328U($l10 + 3707);
$t11 = (($t10 & 255) !== 20);
if ($t11) { break 2; }
} while (false);
F918::run(($l10 + 856) & 0xFFFFFFFF);
break 6;
} while (false);
$t12 = __loadI32($l10 + 2896);
$t13 = __loadI64($l10 + 2904);
$l11 = $t13;
F1113::run(($l10 + 184) & 0xFFFFFFFF, $l0, ($l10 + 856) & 0xFFFFFFFF, (($l11 === 0)) ? 437376 : $t12, $l11, $l2);
$t14 = __loadI64($l10 + 200);
$l11 = $t14;
__storeI64($l10 + 848, $l11);
$t15 = __loadI64($l10 + 192);
$l12 = $t15;
__storeI64($l10 + 840, $l12);
$t16 = __loadI64($l10 + 184);
__storeI64($l10 + 832, $t16);
do {
do {
do {
$t17 = __loadI328U($l10 + 3708);
$t18 = ($t17 + 4294967294) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } else { break 3; }
} while (false);
$l9 = ((($l10 + 400) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
F918::run(($l10 + 856) & 0xFFFFFFFF);
$l8 = ((($l10 + 400) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$t19 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t19);
$t20 = __loadI64($l7);
__storeI64($l8, $t20);
$t21 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t21);
__storeI328($l10 + 400, 0);
do {
do {
$t22 = __loadI64($l10 + 456);
$l11 = $t22;
$t23 = ($l11 > 0);
if ($t23) { break 1; }
$t24 = ($l11 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F179::run($l8);
} while (false);
$t25 = __loadI64($l10 + 848);
__storeI64($l9 + 16, $t25);
$t26 = __loadI64($l10 + 840);
__storeI64($l9 + 8, $t26);
$t27 = __loadI64($l10 + 832);
__storeI64($l9, $t27);
__storeI32($l10 + 520, $l2);
__storeI3216($l10 + 532, 1);
__storeI32($l10 + 524, $l3);
__storeI32($l10 + 528, 0);
__storeI64($l10 + 488, 0);
__storeI64($l10 + 496, 0);
__storeI64($l10 + 504, 0);
__storeI64($l10 + 512, 0);
$t28 = __loadI32($l0 + 2928);
$l2 = $t28;
do {
$t29 = __loadI64($l0 + 2936);
$l11 = $t29;
$t30 = __loadI64($l0 + 2944);
$l12 = $t30;
$t31 = __ltu64($l11, $l12);
if ($t31) { break 1; }
F68::run(($l10 + 152) & 0xFFFFFFFF, $l2, $l11, $l12, 136, 1152581431);
$t32 = __loadI32($l10 + 152);
$l2 = $t32;
$t33 = __loadI64($l10 + 160);
$l12 = $t33;
__storeI64($l0 + 2928, 0);
__storeI64($l0 + 2944, $l12);
__storeI32($l0 + 2928, $l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + (__mul32((($l11 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l10 + 400) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2936, __add64($l11, 1));
break 7;
} while (false);
$l9 = ((($l10 + 264) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
F918::run(($l10 + 856) & 0xFFFFFFFF);
$l8 = ((($l10 + 264) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$t34 = __loadI64($l7 + 16);
__storeI64($l8 + 16, $t34);
$t35 = __loadI64($l7);
__storeI64($l8, $t35);
$t36 = __loadI64($l7 + 8);
__storeI64($l8 + 8, $t36);
__storeI328($l10 + 264, 0);
do {
do {
$t37 = __loadI64($l10 + 320);
$l11 = $t37;
$t38 = ($l11 > 0);
if ($t38) { break 1; }
$t39 = ($l11 !== -5764607523034234880);
if ($t39) { break 2; }
} while (false);
F179::run($l8);
} while (false);
$t40 = __loadI64($l10 + 848);
__storeI64($l9 + 16, $t40);
$t41 = __loadI64($l10 + 840);
__storeI64($l9 + 8, $t41);
$t42 = __loadI64($l10 + 832);
__storeI64($l9, $t42);
__storeI32($l10 + 384, $l2);
__storeI3216($l10 + 396, 1);
__storeI32($l10 + 388, $l3);
__storeI32($l10 + 392, 0);
__storeI64($l10 + 352, 0);
__storeI64($l10 + 360, 0);
__storeI64($l10 + 368, 0);
__storeI64($l10 + 376, 0);
$t43 = __loadI32($l0 + 2904);
$l2 = $t43;
do {
$t44 = __loadI64($l0 + 2912);
$l11 = $t44;
$t45 = __loadI64($l0 + 2920);
$l12 = $t45;
$t46 = __ltu64($l11, $l12);
if ($t46) { break 1; }
F68::run(($l10 + 168) & 0xFFFFFFFF, $l2, $l11, $l12, 136, 1152581431);
$t47 = __loadI32($l10 + 168);
$l2 = $t47;
$t48 = __loadI64($l10 + 176);
$l12 = $t48;
__storeI64($l0 + 2904, 0);
__storeI64($l0 + 2920, $l12);
__storeI32($l0 + 2904, $l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + (__mul32((($l11 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l10 + 264) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2912, __add64($l11, 1));
break 6;
} while (false);
F148::run(($l10 + 800) & 0xFFFFFFFF, ($l10 + 856) & 0xFFFFFFFF, $l5);
F149::run(($l10 + 768) & 0xFFFFFFFF, ($l10 + 856) & 0xFFFFFFFF);
F150::run(($l10 + 736) & 0xFFFFFFFF, ($l10 + 856) & 0xFFFFFFFF, $l5);
$l4 = $l4 & 1;
$t49 = __loadI328U((((($l10 + 856) & 0xFFFFFFFF) + (($l4) ? 1504 : 1528)) & 0xFFFFFFFF));
$l13 = $t49;
$t50 = __loadF64((($l4) ? (($l10 + 744) & 0xFFFFFFFF) : (($l10 + 752) & 0xFFFFFFFF)));
$l14 = $t50;
$t51 = __loadI328U((((($l10 + 856) & 0xFFFFFFFF) + (($l4) ? 1552 : 1480)) & 0xFFFFFFFF));
$l15 = $t51;
$t52 = __loadF64((($l4) ? (($l10 + 760) & 0xFFFFFFFF) : (($l10 + 736) & 0xFFFFFFFF)));
$l16 = $t52;
do {
$t53 = ($l4 === 0);
if ($t53) { break 1; }
$t54 = __loadF64($l10 + 824);
$l17 = $t54;
$t55 = __loadF64($l10 + 808);
$l18 = $t55;
$t56 = __loadF64($l10 + 792);
$l19 = $t56;
$l20 = ($l17 + $l18) + $l19;
$t57 = __loadF64($l10 + 776);
$l6 = $t57;
do {
do {
$t58 = (((($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l12) === 0);
if ($t58) { break 1; }
F152::run(($l10 + 696) & 0xFFFFFFFF, $l1, ($l10 + 832) & 0xFFFFFFFF, ($l10 + 856) & 0xFFFFFFFF);
break 2;
} while (false);
__fill($__bloodpdfEngineM, ($l10 + 696) & 0xFFFFFFFF, 0, 33);
} while (false);
$l20 = $l20 + $l6;
F197::run(($l10 + 72) & 0xFFFFFFFF, ($l10 + 2176) & 0xFFFFFFFF, $l5);
do {
do {
$t59 = __loadI64($l10 + 72);
$t60 = ($t59 !== 1);
if ($t60) { break 1; }
$t61 = __loadI328U($l10 + 3709);
$t62 = __loadI64($l10 + 80);
$t63 = F151::run($t61, \unpack('e', \pack('q', $t62))[1], $l18, $l17, $l6, $l19);
$l21 = $t63;
break 2;
} while (false);
$t64 = __loadF64($l10 + 704);
$l21 = $t64;
} while (false);
F197::run(($l10 + 56) & 0xFFFFFFFF, ($l10 + 2776) & 0xFFFFFFFF, $l5);
$l22 = $l20 + $l21;
$l21 = $l22;
do {
$t65 = __loadI64($l10 + 56);
$t66 = ($t65 !== 1);
if ($t66) { break 1; }
$t67 = __loadI328U($l10 + 3709);
$t68 = __loadI64($l10 + 64);
$t69 = F151::run($t67, \unpack('e', \pack('q', $t68))[1], $l18, $l17, $l6, $l19);
$l21 = $l20 + $t69;
} while (false);
F197::run(($l10 + 40) & 0xFFFFFFFF, ($l10 + 2248) & 0xFFFFFFFF, $l5);
$l23 = 1000000000.0;
do {
$t70 = __loadI64($l10 + 40);
$t71 = ($t70 !== 1);
if ($t71) { break 1; }
$t72 = __loadI328U($l10 + 3709);
$t73 = __loadI64($l10 + 48);
$t74 = F151::run($t72, \unpack('e', \pack('q', $t73))[1], $l18, $l17, $l6, $l19);
$l23 = $l20 + $t74;
} while (false);
F197::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 2224) & 0xFFFFFFFF, $l5);
do {
$t75 = __loadI64($l10 + 24);
$t76 = ($t75 !== 1);
if ($t76) { break 1; }
$t77 = __loadI328U($l10 + 3709);
$t78 = __loadI64($l10 + 32);
$t79 = F151::run($t77, \unpack('e', \pack('q', $t78))[1], $l18, $l17, $l6, $l19);
$l5 = $l20 + $t79;
break 6;
} while (false);
do {
$t80 = __loadI328U($l10 + 3710);
$t81 = ($t80 === 0);
if ($t81) { break 1; }
$l5 = $l20;
break 6;
} while (false);
$t82 = __loadF64($l10 + 696);
$l5 = $l20 + $t82;
do {
$t83 = __loadI328U($l10 + 2192);
$t84 = ($t83 === 0);
if ($t84) { break 1; }
$t85 = F54::run($l5, $l22);
$l5 = $t85;
} while (false);
$t86 = F54::run($l23, $l5);
$l5 = $t86;
break 5;
} while (false);
$t87 = __loadF64($l10 + 800);
$l17 = $t87;
$t88 = __loadF64($l10 + 816);
$l18 = $t88;
$t89 = __loadF64($l10 + 768);
$l19 = $t89;
$t90 = __loadF64($l10 + 784);
$l22 = $t90;
$l20 = (($l17 + $l18) + $l19) + $l22;
F197::run(($l10 + 136) & 0xFFFFFFFF, ($l10 + 2776) & 0xFFFFFFFF, $l6);
$t91 = __loadI64($l10 + 136);
$t92 = ($t91 === 1);
if ($t92) { break 2; }
F197::run(($l10 + 120) & 0xFFFFFFFF, ($l10 + 2200) & 0xFFFFFFFF, $l6);
do {
$t93 = __loadI64($l10 + 120);
$t94 = ($t93 !== 1);
if ($t94) { break 1; }
$t95 = __loadI328U($l10 + 3709);
$t96 = __loadI64($l10 + 128);
$t97 = F1056::run($t95, \unpack('e', \pack('q', $t96))[1], $l17, $l18, $l19, $l22);
$l21 = $l20 + $t97;
break 4;
} while (false);
$t98 = __loadI64($l0 + 1784);
__storeI64($l10 + 688, $t98);
$t99 = __loadI64($l0 + 1760);
__storeI64($l10 + 680, $t99);
$t100 = __loadI64($l0 + 1736);
__storeI64($l10 + 672, $t100);
$t101 = __loadI64($l0 + 1712);
__storeI64($l10 + 664, $t101);
$t102 = __loadI64($l0 + 1864);
__storeI64($l10 + 656, $t102);
$t103 = __loadI64($l0 + 1856);
__storeI64($l10 + 648, $t103);
$t104 = __loadI64($l0 + 1848);
__storeI64($l10 + 640, $t104);
$t105 = __loadI64($l0 + 2816);
$l11 = $t105;
F1518::run(($l10 + 536) & 0xFFFFFFFF, $l0, $l1, $l3, $l2, ($l10 + 832) & 0xFFFFFFFF, $l5, $l6, $l7, 0, 0.0, 0, 0.0);
F351::run(($l0 + 1632) & 0xFFFFFFFF, ($l10 + 640) & 0xFFFFFFFF);
F352::run(($l0 + 2808) & 0xFFFFFFFF, $l11);
$t106 = __loadF64($l10 + 560);
$l21 = $t106;
$t107 = __loadI32($l10 + 568);
$t108 = __loadI64($l10 + 576);
$t109 = __loadI64($l10 + 584);
F141::run($t107, $t108, $t109);
break 3;
} while (false);
F41::run(576290715, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t110 = __loadI328U($l10 + 3709);
$t111 = __loadI64($l10 + 144);
$t112 = F1056::run($t110, \unpack('e', \pack('q', $t111))[1], $l17, $l18, $l19, $l22);
$l21 = $l20 + $t112;
} while (false);
F197::run(($l10 + 104) & 0xFFFFFFFF, ($l10 + 2296) & 0xFFFFFFFF, $l6);
$l23 = 1000000000.0;
do {
$t113 = __loadI64($l10 + 104);
$t114 = ($t113 !== 1);
if ($t114) { break 1; }
$t115 = __loadI328U($l10 + 3709);
$t116 = __loadI64($l10 + 112);
$t117 = F1056::run($t115, \unpack('e', \pack('q', $t116))[1], $l17, $l18, $l19, $l22);
$l23 = $l20 + $t117;
} while (false);
F197::run(($l10 + 88) & 0xFFFFFFFF, ($l10 + 2272) & 0xFFFFFFFF, $l6);
$l5 = 0.0;
$t118 = __loadI64($l10 + 88);
$t119 = ($t118 !== 1);
if ($t119) { break 1; }
$t120 = __loadI328U($l10 + 3709);
$t121 = __loadI64($l10 + 96);
$t122 = F1056::run($t120, \unpack('e', \pack('q', $t121))[1], $l17, $l18, $l19, $l22);
$l5 = $l20 + $t122;
} while (false);
$l14 = ($l13) ? $l14 : (0.0);
$l16 = ($l15) ? $l16 : (0.0);
$l7 = (int)(($l13 === 0));
$l4 = (int)(($l15 === 0));
$t123 = F55::run($l5, $l23);
$t124 = F620::run($l21, $l5, $t123);
$l17 = $t124;
$t125 = __loadI64($l10 + 848);
__storeI64($l10 + 256, $t125);
$t126 = __loadI64($l10 + 840);
__storeI64($l10 + 248, $t126);
$t127 = __loadI64($l10 + 832);
__storeI64($l10 + 240, $t127);
$l6 = $l21 - $l20;
$l6 = (($l6 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807))) ? (0.0) : $l6) : (0.0);
$t128 = __loadI64($l8);
$l12 = $t128;
$t129 = __loadI32($l10 + 3664);
$l1 = $t129;
$t130 = __loadF64($l10 + 3536);
$l20 = $t130;
$t131 = __loadF64($l10 + 3544);
$l18 = $t131;
F918::run(($l10 + 856) & 0xFFFFFFFF);
$t132 = __loadI32($l9);
$l0 = $t132;
do {
$t133 = __loadI64($l9 + 8);
$l11 = $t133;
$t134 = __loadI64($l9 + 16);
$l24 = $t134;
$t135 = __ltu64($l11, $l24);
if ($t135) { break 1; }
F68::run(($l10 + 8) & 0xFFFFFFFF, $l0, $l11, $l24, 152, 1152581431);
$t136 = __loadI32($l10 + 8);
$l0 = $t136;
$t137 = __loadI64($l10 + 16);
$l24 = $t137;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l24);
__storeI32($l9, $l0);
} while (false);
$l0 = ($l0 + (__mul32((($l11 & 0xFFFFFFFF)), 152))) & 0xFFFFFFFF;
__storeI64($l0 + 4, 0);
__storeI32($l0, 309776);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 20, 0);
$t138 = __loadI64($l10 + 240);
__storeI64($l0 + 24, $t138);
$t139 = __loadI64($l10 + 248);
__storeI64($l0 + 32, $t139);
$t140 = __loadI64($l10 + 256);
__storeI64($l0 + 40, $t140);
__storeI3216($l0 + 144, 0);
__storeI328($l0 + 143, $l7);
__storeI328($l0 + 142, $l4);
__storeI3216($l0 + 140, 256);
__storeI32($l0 + 136, $l1);
__storeI32($l0 + 132, $l3);
__storeI32($l0 + 128, $l2);
__storeF64($l0 + 120, $l18);
__storeF64($l0 + 112, $l20);
__storeF64($l0 + 104, $l14);
__storeF64($l0 + 96, $l16);
__storeF64($l0 + 88, $l23);
__storeF64($l0 + 80, $l5);
__storeF64($l0 + 72, $l17);
__storeF64($l0 + 64, $l6);
__storeF64($l0 + 56, $l21);
__storeI64($l0 + 48, $l12);
__storeI64($l9 + 8, __add64($l11, 1));
$l11 = __add64($l12, 1);
$t141 = ($l11 === 0);
if ($t141) { break 2; }
__storeI64($l8, $l11);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 3792) & 0xFFFFFFFF;
return;
} while (false);
F38::run(576290715, 424);
throw new \RuntimeException('wasm trap: unreachable');
}
}
