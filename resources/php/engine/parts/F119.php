<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F119 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l5 = ($__bloodpdfEngineG0 - 2128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = __loadI64((($l3 + 488) & 0xFFFFFFFF));
$l6 = $t0;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$l7 = 1;
do {
$t2 = __loadI328U($l3 + 320);
$l8 = $t2;
$t3 = $l8;
if ($t3) { break 1; }
$t4 = __loadI328U($l3);
$l7 = $t4;
} while (false);
$l9 = 0;
do {
$t5 = __loadI328U($l3 + 560);
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
$t7 = __loadI32($l3 + 561);
$t8 = ($t7 <= 16777215);
if ($t8) { break 1; }
$t9 = __loadF64($l3 + 544);
$t10 = (((int)(($t9 > (0.0)))) === 0);
if ($t10) { break 1; }
$l9 = 1;
} while (false);
do {
do {
$t11 = __loadI328U($l3 + 400);
$l10 = $t11;
$t12 = $l10;
if ($t12) { break 1; }
$t13 = __loadI328U($l3 + 160);
$t14 = $t13;
if ($t14) { break 1; }
$l11 = 0;
break 2;
} while (false);
$l11 = 0;
$t15 = __loadF64($l3 + 528);
$t16 = (((int)(($t15 > (0.0)))) === 0);
if ($t16) { break 1; }
$t17 = __loadF64($l3 + 552);
$t18 = (((int)(($t17 > (0.0)))) === 0);
if ($t18) { break 1; }
$l11 = 1;
} while (false);
$l12 = 0;
do {
$t19 = __loadI328U($l3 + 565);
$l13 = $t19;
$t20 = ($l13 !== 1);
if ($t20) { break 1; }
$t21 = __loadI32($l3 + 566);
$t22 = ($t21 <= 16777215);
if ($t22) { break 1; }
$t23 = __loadF64($l3 + 528);
$t24 = (((int)(($t23 > (0.0)))) === 0);
if ($t24) { break 1; }
$t25 = __loadF64($l3 + 552);
$t26 = (((int)(($t25 > (0.0)))) === 0);
if ($t26) { break 1; }
$l12 = 1;
} while (false);
$t27 = (($l7 | ($l11 | ($l9 | $l12))) !== 1);
if ($t27) { break 1; }
$l14 = ($l3 + 480) & 0xFFFFFFFF;
do {
$t28 = (($l11 | $l12) !== 1);
if ($t28) { break 1; }
$t29 = (($l7 | $l9) === 0);
if ($t29) { break 1; }
$t30 = __loadI328U($l3 + 573);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
$l13 = ($l5 + 1712) & 0xFFFFFFFF;
$l11 = ((($l5 + 1552) & 0xFFFFFFFF) + 480) & 0xFFFFFFFF;
$t32 = __loadI64($l14);
__storeI64($l11, $t32);
$t33 = __loadI64($l14 + 8);
__storeI64($l11 + 8, $t33);
$t34 = __loadI64($l14 + 16);
__storeI64($l11 + 16, $t34);
__storeI328($l5 + 1552, 0);
__storeI328($l5 + 1872, 0);
F123::run($l11);
$l11 = ((($l5 + 1552) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF;
$t35 = __loadI64($l3 + 504);
__storeI64($l11, $t35);
$t36 = __loadI64($l3 + 512);
__storeI64($l11 + 8, $t36);
$t37 = __loadI64($l3 + 520);
__storeI64($l11 + 16, $t37);
$t38 = __loadI648U((($l3 + 569) & 0xFFFFFFFF));
$l6 = $t38;
$t39 = __loadI328U($l3 + 572);
$l12 = $t39;
$t40 = __loadI328U($l3 + 571);
$l9 = $t40;
$t41 = __loadF64($l3 + 528);
$l15 = $t41;
$t42 = __loadI328U($l3 + 570);
$l8 = $t42;
$t43 = __loadI6432U($l3 + 565);
$l16 = $t43;
F124::run($l11);
$t44 = __loadF64($l3 + 552);
$l17 = $t44;
$t45 = __loadF64($l3 + 536);
$l18 = $t45;
$l11 = ($l5 + 1952) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l11, ($l3 + 400) & 0xFFFFFFFF, 80);
$l6 = $l6 << (32 & 63);
do {
$t46 = __loadI328U($l5 + 1952);
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
F125::run($l11);
} while (false);
$l10 = ((($l5 + 976) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
$l11 = ((($l5 + 976) & 0xFFFFFFFF) + 480) & 0xFFFFFFFF;
$l7 = ((($l5 + 976) & 0xFFFFFFFF) + 504) & 0xFFFFFFFF;
$l19 = ($l3 + 320) & 0xFFFFFFFF;
$l6 = $l16 | $l6;
__copy($__bloodpdfEngineM, $l13, ($l3 + 160) & 0xFFFFFFFF, 160);
do {
$t48 = __loadI328U($l5 + 1712);
$t49 = ($t48 !== 1);
if ($t49) { break 1; }
F126::run($l13);
} while (false);
__storeI6432($l5 + 2117, $l6);
__storeI648((($l5 + 2121) & 0xFFFFFFFF), __shru64($l6, 32));
__storeI328($l5 + 2122, $l8);
__storeI32($l5 + 2113, 0);
__storeI328($l5 + 2112, 0);
__storeI328($l5 + 2124, $l12);
__storeI328($l5 + 2123, $l9);
__storeF64($l5 + 2080, $l15);
__storeI328($l5 + 2125, 0);
__storeF64($l5 + 2104, $l17);
__storeI64($l5 + 2096, 0);
__storeF64($l5 + 2088, $l18);
F119::run($l0, $l1, $l2, ($l5 + 1552) & 0xFFFFFFFF, $l4);
F127::run(($l5 + 1552) & 0xFFFFFFFF);
__storeI64($l7, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7 + 16, 0);
$t50 = __loadI64($l14);
__storeI64($l11, $t50);
$t51 = __loadI64($l14 + 8);
__storeI64($l11 + 8, $t51);
$t52 = __loadI64($l14 + 16);
__storeI64($l11 + 16, $t52);
__storeI328($l5 + 1136, 0);
__storeI328($l5 + 1376, 0);
F123::run($l11);
$t53 = __loadI648U((($l3 + 564) & 0xFFFFFFFF));
$l6 = $t53;
$t54 = __loadI6432U($l3 + 560);
$l16 = $t54;
__copy($__bloodpdfEngineM, $l10, $l19, 80);
$l6 = $l6 << (32 & 63);
do {
$t55 = __loadI328U($l5 + 1296);
$t56 = ($t55 !== 1);
if ($t56) { break 1; }
F125::run($l10);
} while (false);
$l6 = $l16 | $l6;
$t57 = __loadF64($l3 + 544);
$l15 = $t57;
__copy($__bloodpdfEngineM, ($l5 + 976) & 0xFFFFFFFF, $l3, 160);
do {
$t58 = __loadI328U($l5 + 976);
$t59 = ($t58 !== 1);
if ($t59) { break 1; }
F126::run(($l5 + 976) & 0xFFFFFFFF);
} while (false);
__storeI6432($l5 + 1536, $l6);
__storeI648((($l5 + 1540) & 0xFFFFFFFF), __shru64($l6, 32));
__storeI328($l5 + 1546, $l8);
__storeI32($l5 + 1542, 0);
__storeI328($l5 + 1541, 0);
__storeI328($l5 + 1548, $l12);
__storeI328($l5 + 1547, $l9);
__storeI64($l5 + 1504, 0);
__storeI328($l5 + 1549, 0);
__storeI64($l5 + 1528, 0);
__storeF64($l5 + 1520, $l15);
__storeI64($l5 + 1512, 0);
F119::run($l0, $l1, $l2, ($l5 + 976) & 0xFFFFFFFF, $l4);
F127::run(($l5 + 976) & 0xFFFFFFFF);
break 2;
} while (false);
$l19 = $l7 ^ 1;
do {
do {
do {
do {
do {
do {
$t60 = ($l8 === 0);
if ($t60) { break 1; }
$t61 = __loadI32($l3 + 480);
$l8 = $t61;
F53::run(($l5 + 944) & 0xFFFFFFFF, $l8, $l6);
$l7 = ($l3 + 328) & 0xFFFFFFFF;
F128::run(($l5 + 744) & 0xFFFFFFFF, $l0, $l1, ($l5 + 944) & 0xFFFFFFFF, $l4, $l7);
$t62 = __loadI328U($l5 + 744);
$t63 = ($t62 !== 1);
if ($t63) { break 2; }
$t64 = __loadI32($l5 + 764);
$l20 = $t64;
$t65 = __loadI32($l5 + 752);
$l21 = $t65;
$t66 = __loadI328U($l5 + 748);
$l22 = $t66;
__storeI64($l5 + 656, 0);
__storeI64($l5 + 648, 2);
$l7 = 0;
__storeI32($l5 + 644, 0);
__storeI32($l5 + 640, 306764);
F89::run($l2, ($l5 + 640) & 0xFFFFFFFF);
do {
$t67 = __loadF64($l3 + 544);
$l15 = $t67;
$t68 = (((int)(($l15 < (0.999)))) === 0);
if ($t68) { break 1; }
$t69 = F100::run($l0, $l1, $l15, 1.0);
F101::run($l2, $t69);
} while (false);
F129::run($l2, $l22, $l21);
F130::run($l2, $l8, $l6, $l4);
__storeI64($l5 + 632, 0);
__storeI32($l5 + 620, 0);
$t70 = __loadI328U($l3 + 570);
$l8 = $t70;
__storeI64($l5 + 624, ($l8) ? 5 : 4);
__storeI32($l5 + 616, ($l8) ? 306777 : 306772);
F89::run($l2, ($l5 + 616) & 0xFFFFFFFF);
F131::run($l2, $l20);
$l8 = 0;
break 6;
} while (false);
$t71 = __loadI328U($l3);
$t72 = $t71;
if ($t72) { break 2; }
break 4;
} while (false);
$t73 = __loadI64((($l3 + 336) & 0xFFFFFFFF));
$l16 = $t73;
$t74 = ($l16 === 0);
if ($t74) { break 3; }
$t75 = __loadI32($l7);
$t76 = __loadI32((((($t75 + (__mul32((($l16 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l8 = $t76;
break 2;
} while (false);
$t77 = __loadI32($l3 + 480);
$l8 = $t77;
F53::run(($l5 + 912) & 0xFFFFFFFF, $l8, $l6);
F132::run(($l5 + 744) & 0xFFFFFFFF, $l0, $l1, ($l5 + 912) & 0xFFFFFFFF, $l4, ($l3 + 8) & 0xFFFFFFFF);
$t78 = __loadI328U($l5 + 744);
$l7 = $t78;
__copy($__bloodpdfEngineM, ($l5 + 1) & 0xFFFFFFFF, (($l5 + 744) & 0xFFFFFFFF) | 1, 87);
do {
$t79 = ($l7 !== 1);
if ($t79) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 832) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, 80);
__storeI64($l5 + 608, 0);
__storeI64($l5 + 600, 2);
$l7 = 0;
__storeI32($l5 + 596, 0);
__storeI32($l5 + 592, 306764);
F89::run($l2, ($l5 + 592) & 0xFFFFFFFF);
do {
$t80 = __loadF64($l3 + 544);
$l15 = $t80;
$t81 = (((int)(($l15 < (0.999)))) === 0);
if ($t81) { break 1; }
$t82 = F100::run($l0, $l1, $l15, 1.0);
F101::run($l2, $t82);
} while (false);
F130::run($l2, $l8, $l6, $l4);
__storeI64($l5 + 584, 0);
__storeI32($l5 + 572, 0);
$t83 = __loadI328U($l3 + 570);
$l8 = $t83;
__storeI64($l5 + 576, ($l8) ? 5 : 4);
__storeI32($l5 + 568, ($l8) ? 306777 : 306772);
F89::run($l2, ($l5 + 568) & 0xFFFFFFFF);
F133::run($l2, ($l5 + 832) & 0xFFFFFFFF);
$t84 = __loadI328U($l5 + 896);
$t85 = __loadI32($l5 + 900);
F129::run($l2, $t84, $t85);
$t86 = __loadI32($l5 + 904);
F131::run($l2, $t86);
$l8 = 0;
break 4;
} while (false);
$t87 = __loadI64((($l3 + 72) & 0xFFFFFFFF));
$l16 = $t87;
$t88 = ($l16 === 0);
if ($t88) { break 2; }
$t89 = __loadI32($l3 + 64);
$t90 = __loadI32((((($t89 + (__mul32((($l16 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l8 = $t90;
} while (false);
$l7 = 1;
break 2;
} while (false);
$l7 = 0;
$l8 = 0;
} while (false);
do {
$t91 = (($l9 & $l19) !== 1);
if ($t91) { break 1; }
$t92 = __loadI6432U($l3 + 560);
$l16 = $t92;
$t93 = __loadI648U((($l3 + 564) & 0xFFFFFFFF));
$l8 = ((__shru64(($l16 | ($t93 << (32 & 63))), 8)) & 0xFFFFFFFF);
$l7 = ($l16 & 0xFFFFFFFF);
} while (false);
$l20 = $l11 ^ 1;
do {
do {
do {
$t94 = (($l7 & 255) !== 1);
if ($t94) { break 1; }
$t95 = ($l8 < 16777216);
if ($t95) { break 1; }
$t96 = __loadF64($l3 + 544);
$t97 = (((int)(($t96 > (0.0)))) === 0);
if ($t97) { break 1; }
$l19 = $l12 & $l20;
$l9 = 1;
break 2;
} while (false);
$l19 = 1;
$l9 = 0;
$t98 = (($l12 & $l20) !== 1);
if ($t98) { break 2; }
} while (false);
__storeI64($l5 + 560, 0);
__storeI64($l5 + 552, 2);
__storeI32($l5 + 548, 0);
__storeI32($l5 + 544, 306764);
F89::run($l2, ($l5 + 544) & 0xFFFFFFFF);
$l17 = 1.0;
$l15 = 1.0;
do {
$t99 = (($l7 & 255) !== 1);
if ($t99) { break 1; }
$t100 = __loadF64($l3 + 544);
$l15 = (__fdiv(((float)($l8 >> (24 & 31))), (255.0))) * $t100;
} while (false);
do {
$t101 = ($l13 !== 1);
if ($t101) { break 1; }
$t102 = __loadI328U($l3 + 569);
$t103 = __loadF64($l3 + 552);
$l17 = (__fdiv(((float)$t102), (255.0))) * $t103;
} while (false);
do {
do {
$t104 = $l9 & ((int)(($l15 < (0.999))));
if ($t104) { break 1; }
$t105 = (($l19 & ((int)(($l17 < (0.999))))) === 0);
if ($t105) { break 2; }
} while (false);
$t106 = F100::run($l0, $l1, $l15, $l17);
F101::run($l2, $t106);
} while (false);
do {
$t107 = ((int)((($l7 & 255) !== 1))) | ($l9 ^ 1);
if ($t107) { break 1; }
__storeI32($l5 + 740, $l8);
F103::run($l2, ($l5 + 740) & 0xFFFFFFFF);
__storeI64($l5 + 536, 0);
__storeI64($l5 + 528, 4);
__storeI32($l5 + 524, 0);
__storeI32($l5 + 520, 306892);
F89::run($l2, ($l5 + 520) & 0xFFFFFFFF);
} while (false);
do {
$t108 = ($l19 === 0);
if ($t108) { break 1; }
do {
$t109 = ($l13 !== 1);
if ($t109) { break 1; }
$t110 = __loadI32($l3 + 566);
__storeI32($l5 + 736, $t110);
F103::run($l2, ($l5 + 736) & 0xFFFFFFFF);
__storeI64($l5 + 512, 0);
__storeI64($l5 + 504, 4);
__storeI32($l5 + 500, 0);
__storeI32($l5 + 496, 307360);
F89::run($l2, ($l5 + 496) & 0xFFFFFFFF);
} while (false);
F134::run($l2, $l3);
} while (false);
$t111 = __loadI32($l14);
F130::run($l2, $t111, $l6, $l4);
do {
do {
do {
$t112 = ($l9 === 0);
if ($t112) { break 1; }
$t113 = __loadI328U($l3 + 570);
$l7 = $t113;
$t114 = ($l19 === 0);
if ($t114) { break 2; }
do {
$t115 = (($l7 & 1) === 0);
if ($t115) { break 1; }
__storeI32($l5 + 472, 309482);
$l16 = 3;
$l7 = ($l5 + 472) & 0xFFFFFFFF;
break 4;
} while (false);
__storeI32($l5 + 448, 307402);
$l16 = 2;
$l7 = ($l5 + 448) & 0xFFFFFFFF;
break 3;
} while (false);
__storeI32($l5 + 376, 307303);
$l16 = 2;
$l7 = ($l5 + 376) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t116 = (($l7 & 1) === 0);
if ($t116) { break 1; }
__storeI32($l5 + 424, 309478);
$l16 = 3;
$l7 = ($l5 + 424) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l5 + 400, 306914);
$l16 = 2;
$l7 = ($l5 + 400) & 0xFFFFFFFF;
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, $l16);
__storeI32($l7 + 4, 0);
F89::run($l2, $l7);
__storeI64($l5 + 368, 0);
__storeI64($l5 + 360, 2);
__storeI32($l5 + 356, 0);
__storeI32($l5 + 352, 307322);
F89::run($l2, ($l5 + 352) & 0xFFFFFFFF);
} while (false);
$t117 = ($l11 === 0);
if ($t117) { break 1; }
$t118 = __loadI32($l14);
$l7 = $t118;
F53::run(($l5 + 704) & 0xFFFFFFFF, $l7, $l6);
do {
do {
do {
do {
$t119 = ($l10 === 0);
if ($t119) { break 1; }
$t120 = __loadF64($l5 + 712);
$l17 = $t120;
$t121 = __loadF64($l3 + 528);
$l15 = $t121;
$t122 = __loadI328U($l3 + 473);
$l11 = $t122;
__storeF64($l5 + 680, ($l11) ? ($l17 - $l15) : $l17);
$t123 = __loadF64($l5 + 704);
$l17 = $t123;
__storeF64($l5 + 672, ($l11) ? ($l17 - $l15) : $l17);
$t124 = __loadF64($l5 + 728);
$l17 = $t124;
$l15 = $l15 + $l15;
__storeF64($l5 + 696, ($l11) ? ($l17 + $l15) : $l17);
$t125 = __loadF64($l5 + 720);
$l17 = $t125;
__storeF64($l5 + 688, ($l11) ? ($l17 + $l15) : $l17);
$l11 = ($l3 + 408) & 0xFFFFFFFF;
F128::run(($l5 + 744) & 0xFFFFFFFF, $l0, $l1, ($l5 + 672) & 0xFFFFFFFF, $l4, $l11);
do {
$t126 = __loadI328U($l5 + 744);
$t127 = ($t126 !== 1);
if ($t127) { break 1; }
$t128 = __loadI64($l1 + 80);
$t129 = __loadI32($l5 + 764);
$l11 = $t129;
$t130 = __ltu64($l11, $t128);
if ($t130) { break 4; }
F41::run(1138919398, 529);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t131 = __loadI64((($l3 + 416) & 0xFFFFFFFF));
$l16 = $t131;
$t132 = (((int)(($l16 === 0))) === 0);
if ($t132) { break 2; }
break 5;
} while (false);
$t133 = __loadI328U($l3 + 160);
$t134 = ($t133 === 0);
if ($t134) { break 4; }
F132::run(($l5 + 744) & 0xFFFFFFFF, $l0, $l1, ($l5 + 704) & 0xFFFFFFFF, $l4, ($l3 + 168) & 0xFFFFFFFF);
do {
$t135 = __loadI328U($l5 + 744);
$t136 = ($t135 !== 1);
if ($t136) { break 1; }
$t137 = __loadI64($l1 + 80);
$t138 = __loadI32($l5 + 824);
$l11 = $t138;
$t139 = __ltu64($l11, $t137);
if ($t139) { break 4; }
F41::run(1138919398, 611);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t140 = __loadI64((($l3 + 232) & 0xFFFFFFFF));
$l16 = $t140;
$t141 = ($l16 === 0);
if ($t141) { break 4; }
$l11 = ($l3 + 224) & 0xFFFFFFFF;
} while (false);
$t142 = __loadI32($l11);
$t143 = __loadI32((((($t142 + (__mul32((($l16 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l11 = $t143;
__storeI32($l5 + 668, $l11);
$l11 = $l11 >> (24 & 31);
$t144 = ($l11 === 0);
if ($t144) { break 3; }
$t145 = __loadF64($l3 + 552);
$l15 = (__fdiv(((float)$l11), (255.0))) * $t145;
$t146 = (((int)(($l15 > (0.0)))) === 0);
if ($t146) { break 3; }
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 2);
__storeI32($l5 + 140, 0);
__storeI32($l5 + 136, 306764);
F89::run($l2, ($l5 + 136) & 0xFFFFFFFF);
do {
$t147 = (((int)(($l15 < (0.999)))) === 0);
if ($t147) { break 1; }
$t148 = F100::run($l0, $l1, 1.0, $l15);
F101::run($l2, $t148);
} while (false);
F103::run($l2, ($l5 + 668) & 0xFFFFFFFF);
__storeI64($l5 + 128, 0);
__storeI64($l5 + 120, 4);
__storeI32($l5 + 116, 0);
__storeI32($l5 + 112, 307360);
F89::run($l2, ($l5 + 112) & 0xFFFFFFFF);
F134::run($l2, $l3);
F130::run($l2, $l7, $l6, $l4);
__storeI64($l5 + 104, 0);
__storeI64($l5 + 96, 4);
__storeI32($l5 + 92, 0);
__storeI32($l5 + 88, 307320);
F89::run($l2, ($l5 + 88) & 0xFFFFFFFF);
break 3;
} while (false);
$t149 = __loadI32($l5 + 752);
$l12 = $t149;
$t150 = __loadI328U($l5 + 748);
$l9 = $t150;
$t151 = __loadI32($l1 + 72);
$t152 = __loadI32((($t151 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t153 = F92::run($l0, $l1, $t152, 0, 1.0, 0.0);
$l11 = $t153;
__storeI64($l5 + 344, 0);
__storeI64($l5 + 336, 2);
__storeI32($l5 + 332, 0);
__storeI32($l5 + 328, 306764);
F89::run($l2, ($l5 + 328) & 0xFFFFFFFF);
$t154 = __loadI32($l3 + 408);
$t155 = __loadI64($l3 + 416);
$l16 = $t155;
$t156 = __loadF64($l3 + 552);
F135::run($l0, $l1, $l2, (($l16 === 0)) ? 437376 : $t154, $l16, $t156, $l9, $l12);
__storeI64($l5 + 320, 0);
__storeI64($l5 + 312, 14);
__storeI32($l5 + 308, 0);
__storeI32($l5 + 304, 273426);
F89::run($l2, ($l5 + 304) & 0xFFFFFFFF);
F93::run($l2, $l11);
__storeI64($l5 + 296, 0);
__storeI64($l5 + 288, 5);
__storeI32($l5 + 284, 0);
__storeI32($l5 + 280, 307325);
F89::run($l2, ($l5 + 280) & 0xFFFFFFFF);
F134::run($l2, $l3);
F130::run($l2, $l7, $l6, $l4);
__storeI64($l5 + 272, 0);
__storeI64($l5 + 264, 4);
__storeI32($l5 + 260, 0);
__storeI32($l5 + 256, 307320);
F89::run($l2, ($l5 + 256) & 0xFFFFFFFF);
break 2;
} while (false);
$t157 = __loadI32($l5 + 820);
$l12 = $t157;
$t158 = __loadI328U($l5 + 816);
$l9 = $t158;
$t159 = __loadI32($l1 + 72);
$t160 = __loadI32((($t159 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t161 = __loadI328U($l5 + 828);
$t162 = __loadF64($l5 + 800);
$t163 = __loadF64($l5 + 808);
$t164 = F92::run($l0, $l1, $t160, $t161, $t162, $t163);
$l11 = $t164;
__storeI64($l5 + 248, 0);
__storeI64($l5 + 240, 2);
__storeI32($l5 + 236, 0);
__storeI32($l5 + 232, 306764);
F89::run($l2, ($l5 + 232) & 0xFFFFFFFF);
$t165 = __loadI32($l3 + 224);
$t166 = __loadI64($l3 + 232);
$l16 = $t166;
$t167 = __loadF64($l3 + 552);
F135::run($l0, $l1, $l2, (($l16 === 0)) ? 437376 : $t165, $l16, $t167, $l9, $l12);
__storeI64($l5 + 224, 0);
__storeI64($l5 + 216, 14);
__storeI32($l5 + 212, 0);
__storeI32($l5 + 208, 273426);
F89::run($l2, ($l5 + 208) & 0xFFFFFFFF);
F93::run($l2, $l11);
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, 5);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, 307325);
F89::run($l2, ($l5 + 184) & 0xFFFFFFFF);
F134::run($l2, $l3);
F130::run($l2, $l7, $l6, $l4);
__storeI64($l5 + 176, 0);
__storeI64($l5 + 168, 4);
__storeI32($l5 + 164, 0);
__storeI32($l5 + 160, 307320);
F89::run($l2, ($l5 + 160) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 2128) & 0xFFFFFFFF;
}
}
