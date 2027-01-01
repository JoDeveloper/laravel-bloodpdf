<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1904 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 13232) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__fill($__bloodpdfEngineM, ($l6 + 3712) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l6 + 3608) & 0xFFFFFFFF, 0, 56);
$l7 = ($l0 + 3272) & 0xFFFFFFFF;
$t0 = __loadI64($l0 + 3280);
$l8 = $t0;
$l9 = ($l8 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t1 = __loadI32($l0 + 3272);
$l11 = $t1;
$l9 = ((((($l9 << (5 & 31)) & 0xFFFFFFFF) + $l11) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l12 = $l8;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l12 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l13 = $t3;
$t4 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$t5 = ((($l14) ? ((__shru64($l13, 56)) & 31) : $t4) !== 8);
if ($t5) { break 1; }
$t6 = __loadI32($l9);
$t7 = __loadI64((($l14) ? $l9 : $t6));
$t8 = ($t7 === 7310590615319703398);
if ($t8) { break 2; }
} while (false);
$l12 = __add64($l12, -1);
$l9 = ($l9 + 4294967264) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t9 = __loadI32($l9 + 24);
$l14 = $t9;
$l9 = ($l14 + 1) & 0xFFFFFFFF;
$t10 = (__s32($l9) < __s32($l14));
if ($t10) { break 4; }
do {
$t11 = __loadI64($l0 + 3288);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, $l8);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, $l11);
F1368::run(($l6 + 13152) & 0xFFFFFFFF, $l8, $l8, 3114795723);
$t13 = __loadI32($l6 + 13152);
$l11 = $t13;
$t14 = __loadI64($l6 + 13160);
$l12 = $t14;
$t15 = __loadI64($l6 + 13168);
__storeI64($l0 + 3288, $t15);
__storeI64($l0 + 3280, $l12);
__storeI32($l0 + 3276, 0);
__storeI32($l0 + 3272, $l11);
} while (false);
__storeI32((((($l11 + (($l10 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l9);
$l10 = ((__s32($l9) > __s32(1))) ? $l9 : 1;
break 2;
} while (false);
$t16 = __loadI32($l0 + 3628);
$l9 = ($t16 + 1) & 0xFFFFFFFF;
$t17 = ($l9 === 0);
if ($t17) { break 2; }
__storeI32($l0 + 3628, $l9);
__storeI32($l6 + 13180, 0);
__storeI32($l6 + 13176, $l9);
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, 8);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, 1057682);
F1688::run($l7, ($l6 + 13152) & 0xFFFFFFFF);
$t18 = __loadI32($l0 + 3628);
$l10 = $t18;
} while (false);
do {
$t19 = __loadI64($l0 + 264);
$t20 = !__ltu64($l3, $t19);
if ($t20) { break 1; }
$t21 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l6 + 10024) & 0xFFFFFFFF, ($t21 + (__mul32($l3, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 10024) & 0xFFFFFFFF);
$t22 = __loadI328U($l6 + 13141);
$l14 = $t22;
$t23 = __loadI328U($l6 + 13140);
$l15 = $t23;
F548::run(($l6 + 88) & 0xFFFFFFFF, ($l0 + 1128) & 0xFFFFFFFF, $l2);
F548::run(($l6 + 72) & 0xFFFFFFFF, ($l0 + 1256) & 0xFFFFFFFF, $l2);
do {
$t24 = __loadI64($l0 + 264);
$t25 = __loadI64($l6 + 88);
$l12 = $t25;
$l9 = ((($l12 & 255) === 0)) ? $l4 : (((__shru64($l12, 32)) & 0xFFFFFFFF));
$t26 = !__ltu64($l9, $t24);
if ($t26) { break 1; }
$t27 = __loadI64($l6 + 72);
$l12 = $t27;
$t28 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l6 + 6896) & 0xFFFFFFFF, ($t28 + (__mul32($l9, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 6896) & 0xFFFFFFFF);
do {
$t29 = __loadI64($l0 + 264);
$l16 = ((($l12 & 255) === 0)) ? $l3 : (((__shru64($l12, 32)) & 0xFFFFFFFF));
$t30 = !__ltu64($l16, $t29);
if ($t30) { break 1; }
$t31 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l6 + 3768) & 0xFFFFFFFF, ($t31 + (__mul32($l16, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 3768) & 0xFFFFFFFF);
$t32 = __loadI32($l6 + 9040);
$t33 = __loadI64($l6 + 9048);
$l12 = $t33;
F1905::run(($l6 + 3712) & 0xFFFFFFFF, $l0, (($l12 === 0)) ? 1298624 : $t32, $l12, $l2);
F807::run(($l6 + 6896) & 0xFFFFFFFF);
$t34 = __loadI64($l6 + 3720);
$l12 = $t34;
__storeI64($l6 + 3720, 0);
__storeI64($l6 + 3688, $l12);
$t35 = __loadI64($l6 + 3728);
$l12 = $t35;
__storeI64($l6 + 3728, 0);
__storeI64($l6 + 3696, $l12);
$t36 = __loadI64($l6 + 3736);
$l12 = $t36;
__storeI64($l6 + 3736, 0);
__storeI64($l6 + 3704, $l12);
$t37 = __loadI64($l6 + 3744);
__storeI64($l6 + 3664, $t37);
$t38 = __loadI64($l6 + 3752);
__storeI64($l6 + 3672, $t38);
$t39 = __loadI64($l6 + 3760);
__storeI64($l6 + 3680, $t39);
__storeI64($l6 + 3752, 0);
__storeI64($l6 + 3760, 0);
__storeI64($l6 + 3744, 0);
$t40 = __loadI328U($l6 + 3713);
$l4 = $t40;
$t41 = __loadI328U($l6 + 3712);
$l7 = $t41;
$t42 = __loadI32($l6 + 5912);
$t43 = __loadI64($l6 + 5920);
$l12 = $t43;
F1905::run(($l6 + 3608) & 0xFFFFFFFF, $l0, (($l12 === 0)) ? 1298624 : $t42, $l12, $l2);
F807::run(($l6 + 3768) & 0xFFFFFFFF);
$t44 = __loadI64($l6 + 3616);
$l12 = $t44;
__storeI64($l6 + 3616, 0);
__storeI64($l6 + 3584, $l12);
$t45 = __loadI64($l6 + 3624);
$l12 = $t45;
__storeI64($l6 + 3624, 0);
__storeI64($l6 + 3592, $l12);
$t46 = __loadI64($l6 + 3632);
$l12 = $t46;
__storeI64($l6 + 3632, 0);
__storeI64($l6 + 3600, $l12);
$t47 = __loadI64($l6 + 3640);
__storeI64($l6 + 3560, $t47);
$t48 = __loadI64($l6 + 3648);
__storeI64($l6 + 3568, $t48);
$t49 = __loadI64($l6 + 3656);
__storeI64($l6 + 3576, $t49);
__storeI64($l6 + 3648, 0);
__storeI64($l6 + 3656, 0);
__storeI64($l6 + 3640, 0);
do {
$t50 = __loadI32($l0 + 3624);
$l9 = $t50;
$t51 = __loadI64($l0 + 3448);
$l17 = $t51;
$l18 = ($l17 & 0xFFFFFFFF);
$l11 = ($l9 + $l18) & 0xFFFFFFFF;
$t52 = ($l11 < $l9);
if ($t52) { break 1; }
$t53 = __loadI328U($l6 + 3609);
$l9 = $t53;
$t54 = __loadI328U($l6 + 3608);
$l19 = $t54;
F635::run(($l6 + 104) & 0xFFFFFFFF, 0, $l3);
__storeI328($l6 + 321, $l14);
__storeI328($l6 + 320, $l15);
__storeI32($l6 + 308, $l10);
__storeI32($l6 + 304, $l11);
__storeI328($l6 + 323, $l9);
__storeI328($l6 + 322, $l4);
__storeI64($l6 + 312, -1);
$t55 = __loadI64($l6 + 3688);
__storeI64($l6 + 208, $t55);
$t56 = __loadI64($l6 + 3696);
__storeI64($l6 + 216, $t56);
$t57 = __loadI64($l6 + 3704);
__storeI64($l6 + 224, $t57);
$t58 = __loadI64($l6 + 3664);
__storeI64($l6 + 232, $t58);
$t59 = __loadI64($l6 + 3672);
__storeI64($l6 + 240, $t59);
$t60 = __loadI64($l6 + 3680);
__storeI64($l6 + 248, $t60);
__storeI328($l6 + 325, $l19);
__storeI328($l6 + 324, $l7);
$t61 = __loadI64($l6 + 3600);
__storeI64($l6 + 272, $t61);
$t62 = __loadI64($l6 + 3592);
__storeI64($l6 + 264, $t62);
$t63 = __loadI64($l6 + 3584);
__storeI64($l6 + 256, $t63);
$t64 = __loadI64($l6 + 3560);
__storeI64($l6 + 280, $t64);
$t65 = __loadI64($l6 + 3568);
__storeI64($l6 + 288, $t65);
$t66 = __loadI64($l6 + 3576);
__storeI64($l6 + 296, $t66);
$t67 = F68::run(($l0 + 3440) & 0xFFFFFFFF, 224, 2081889827);
__copy($__bloodpdfEngineM, $t67, ($l6 + 104) & 0xFFFFFFFF, 224);
__copy($__bloodpdfEngineM, ($l6 + 432) & 0xFFFFFFFF, ($l6 + 10024) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 432) & 0xFFFFFFFF);
F807::run(($l6 + 10024) & 0xFFFFFFFF);
__storeI328($l6 + 3519, 0);
__storeI328($l6 + 3547, 0);
do {
$t68 = __loadI328U($l6 + 3467);
$t69 = ($t68 !== 2);
if ($t69) { break 1; }
__storeI328($l6 + 3467, 0);
} while (false);
$t70 = F139::run($l0, ($l6 + 432) & 0xFFFFFFFF);
$l10 = $t70;
do {
$t71 = __loadI64($l0 + 1424);
$l12 = $t71;
$l20 = $l2;
$t72 = !__ltu64($l20, $l12);
if ($t72) { break 1; }
$t73 = __loadI32($l0 + 1416);
$l9 = $t73;
do {
$t74 = __loadI64($l0 + 1432);
$t75 = ($t74 !== 0);
if ($t75) { break 1; }
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, $l12);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, $l9);
F530::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$t76 = __loadI32($l6 + 13152);
$l9 = $t76;
$t77 = __loadI64($l6 + 13160);
$l12 = $t77;
$t78 = __loadI64($l6 + 13168);
__storeI64($l0 + 1432, $t78);
__storeI64($l0 + 1424, $l12);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l9 = 4294967295;
do {
$t79 = __loadI64($l0 + 1624);
$l13 = $t79;
$t80 = !__ltu64($l20, $l13);
if ($t80) { break 1; }
$t81 = __loadI32($l0 + 1616);
$t82 = __loadI32((((($t81 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l9 = $t82;
} while (false);
$l4 = ($l0 + 1472) & 0xFFFFFFFF;
$l7 = 4294967295;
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
$t83 = ($l9 === 4294967295);
if ($t83) { break 1; }
$l12 = $l9;
$t84 = !__ltu64($l12, $l13);
if ($t84) { break 5; }
do {
do {
$t85 = __loadI32($l0 + 1616);
$l14 = __mul32($l9, 28);
$t86 = __loadI328U((((($t85 + $l14) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t87 = ($t86 + 4294967295) & 0xFFFFFFFF;
if ($t87 === 0) { break 2; } elseif ($t87 === 1) { break 1; } else { break 13; }
} while (false);
F474::run(($l6 + 24) & 0xFFFFFFFF, $l4, $l9);
$t88 = __loadI64($l6 + 40);
__storeI64($l6 + 13168, $t88);
$t89 = __loadI64($l6 + 32);
__storeI64($l6 + 13160, $t89);
$t90 = __loadI64($l6 + 24);
__storeI64($l6 + 13152, $t90);
F65::run($l6, ($l6 + 13152) & 0xFFFFFFFF);
$t91 = __loadI64($l6 + 16);
$l13 = $t91;
__storeI64($l6 + 13224, $l13);
$t92 = __loadI64($l6 + 8);
$l8 = $t92;
__storeI64($l6 + 13216, $l8);
$t93 = __loadI64($l6);
__storeI64($l6 + 13208, $t93);
do {
$t94 = __loadI64($l6 + 13168);
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F64::run(($l6 + 13152) & 0xFFFFFFFF);
} while (false);
$l8 = (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l8;
do {
$t96 = ($l13 < 1);
if ($t96) { break 1; }
F64::run(($l6 + 13208) & 0xFFFFFFFF);
} while (false);
$t97 = ($l8 === 0);
if ($t97) { break 12; }
break 4;
} while (false);
F816::run(($l6 + 48) & 0xFFFFFFFF, $l4, $l9);
$t98 = __loadI64($l6 + 64);
$l13 = $t98;
__storeI64($l6 + 13200, $l13);
$t99 = __loadI64($l6 + 56);
__storeI64($l6 + 13192, $t99);
$t100 = __loadI64($l6 + 48);
__storeI64($l6 + 13184, $t100);
$t101 = F1183::run(($l6 + 13184) & 0xFFFFFFFF);
$l10 = $t101;
do {
$t102 = ($l13 < 1);
if ($t102) { break 1; }
F64::run(($l6 + 13184) & 0xFFFFFFFF);
} while (false);
$t103 = $l10 & 1;
if ($t103) { break 11; }
$l10 = 0;
do {
$t104 = __loadI64($l0 + 1424);
$t105 = !__ltu64($l12, $t104);
if ($t105) { break 1; }
$t106 = __loadI32($l0 + 1416);
$t107 = __loadI32((($t106 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t107;
} while (false);
$t108 = __loadI64($l0 + 264);
$t109 = !__ltu64($l10, $t108);
if ($t109) { break 6; }
do {
$t110 = __loadI32($l0 + 256);
$t111 = __loadI328U((((($t110 + (__mul32($l10, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l10 = $t111;
$t112 = ($l10 + 4294967278) & 0xFFFFFFFF;
if ($t112 === 0) { break 11; } elseif ($t112 === 1) { break 4; } elseif ($t112 === 2) { break 1; } else { break 3; }
} while (false);
$l9 = 4294967295;
$t113 = __loadI64($l0 + 1624);
$l13 = $t113;
$t114 = !__ltu64($l12, $l13);
if ($t114) { continue 12; }
$t115 = __loadI32($l0 + 1616);
$t116 = __loadI32((((($t115 + $l14) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l9 = $t116;
continue 12;
} while (false);
$l9 = (($l7 === 4294967295)) ? $l2 : $l7;
break 3;
} while (false);
$t117 = ($l10 < 2);
if ($t117) { break 8; }
} while (false);
$l9 = $l2;
} while (false);
$t118 = __loadI328U($l0 + 3668);
$l10 = $t118;
__storeI328($l0 + 3668, 1);
$t119 = __loadI32($l0 + 3648);
$l14 = $t119;
__storeI32($l0 + 3648, $l11);
$t120 = __loadI32($l0 + 3644);
$l4 = $t120;
__storeI32($l0 + 3644, $l16);
$t121 = __loadI32($l0 + 3640);
$l7 = $t121;
__storeI32($l0 + 3640, $l2);
$t122 = __loadI32($l0 + 3632);
$l16 = $t122;
__storeI32($l0 + 3632, $l9);
$t123 = __loadF64($l0 + 3040);
$t124 = __loadF64($l0 + 3536);
$t125 = F152::run(1.0, $t123 - $t124);
$t126 = __loadF64($l0 + 3048);
$t127 = F152::run(1.0, $t126);
F320::run(($l6 + 328) & 0xFFFFFFFF, $l0, $l1, $l2, $t125, $t127, $l5, 0, 0.0);
$t128 = __loadF64($l6 + 336);
$l21 = $t128;
do {
do {
$t129 = __loadF64($l6 + 328);
$l22 = $t129;
$t130 = ((\abs($l22)) > (0.001));
if ($t130) { break 1; }
$t131 = (((int)(((\abs($l21)) > (0.001)))) === 0);
if ($t131) { break 2; }
} while (false);
F113::run($l0, ($l6 + 328) & 0xFFFFFFFF, -$l22, -$l21);
} while (false);
do {
$t132 = (($l15 & 255) === 0);
if ($t132) { break 1; }
$l15 = ($l0 + 2000) & 0xFFFFFFFF;
$t133 = __loadI32($l0 + 3080);
$t134 = __loadI64($l0 + 3088);
$l12 = $t134;
$t135 = F1906::run(($l6 + 328) & 0xFFFFFFFF, $l15, (($l12 === 0)) ? 1298624 : $t133, $l12, 0);
$l21 = $t135;
$t136 = (((int)(($l21 > (0.0)))) === 0);
if ($t136) { break 1; }
$t137 = __loadI64($l0 + 2136);
$t138 = __loadI32($l6 + 416);
$l9 = $t138;
$t139 = !__ltu64($l9, $t137);
if ($t139) { break 4; }
$t140 = __loadI32($l0 + 2128);
$l9 = ($t140 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t141 = __loadF64($l9 + 72);
$t142 = __loadF64($l9 + 40);
$t143 = __loadF64($l9 + 56);
$l22 = $t143;
$t144 = __loadF64($l9 + 88);
$l23 = $t144;
$l21 = $t141 + (($t142 + ($l21 + $l22)) + $l23);
$t145 = __loadF64($l6 + 344);
$t146 = (((int)(($l21 < $t145))) === 0);
if ($t146) { break 1; }
$t147 = __loadF64($l6 + 328);
$l24 = $t147;
do {
$t148 = __loadI32($l0 + 3080);
$t149 = __loadI64($l0 + 3088);
$l12 = $t149;
$t150 = F1907::run(($l6 + 328) & 0xFFFFFFFF, $l15, ($l0 + 1752) & 0xFFFFFFFF, (($l12 === 0)) ? 1298624 : $t148, $l12, 0);
$l25 = $t150;
$t151 = (((int)(($l25 < (1000000000000000.0)))) === 0);
if ($t151) { break 1; }
$l22 = $l22 + ($l23 + $l24);
$t152 = (((int)(($l25 > ($l22 + (0.01))))) === 0);
if ($t152) { break 1; }
F532::run($l0, ($l6 + 328) & 0xFFFFFFFF, $l22 - $l25);
} while (false);
__storeF64($l6 + 344, $l21);
} while (false);
$t153 = __loadI64($l0 + 1424);
$l12 = $t153;
$t154 = !__ltu64($l20, $l12);
if ($t154) { break 4; }
$t155 = __loadI32($l0 + 1416);
$l9 = $t155;
do {
$t156 = __loadI64($l0 + 1432);
$t157 = ($t156 !== 0);
if ($t157) { break 1; }
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, $l12);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, $l9);
F530::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$t158 = __loadI32($l6 + 13152);
$l9 = $t158;
$t159 = __loadI64($l6 + 13160);
$l12 = $t159;
$t160 = __loadI64($l6 + 13168);
__storeI64($l0 + 1432, $t160);
__storeI64($l0 + 1424, $l12);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l3);
__storeI32($l0 + 3648, $l14);
__storeI32($l0 + 3644, $l4);
__storeI32($l0 + 3640, $l7);
__storeI32($l0 + 3632, $l16);
__storeI328($l0 + 3668, $l10);
$t161 = __loadI64($l0 + 3448);
$l12 = $t161;
$t162 = !__ltu64($l17, $l12);
if ($t162) { break 5; }
$t163 = __loadI32($l0 + 3440);
$l9 = $t163;
do {
$t164 = __loadI64($l0 + 3456);
$t165 = ($t164 !== 0);
if ($t165) { break 1; }
__storeI64($l6 + 13168, 0);
__storeI64($l6 + 13160, $l12);
__storeI32($l6 + 13156, 0);
__storeI32($l6 + 13152, $l9);
F130::run(($l6 + 13152) & 0xFFFFFFFF, $l12, $l12, 2081889827);
$t166 = __loadI32($l6 + 13152);
$l9 = $t166;
$t167 = __loadI64($l6 + 13160);
$l12 = $t167;
$t168 = __loadI64($l6 + 13168);
__storeI64($l0 + 3456, $t168);
__storeI64($l0 + 3448, $l12);
__storeI32($l0 + 3444, 0);
__storeI32($l0 + 3440, $l9);
} while (false);
$l9 = ($l9 + (__mul32($l18, 224))) & 0xFFFFFFFF;
$t169 = __loadI32((($l9 + 32) & 0xFFFFFFFF));
$t170 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$t171 = __loadI64((($l9 + 48) & 0xFFFFFFFF));
F476::run($t169, $t170, $t171);
__copy($__bloodpdfEngineM, $l9, ($l6 + 328) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 13232) & 0xFFFFFFFF;
$s0 = $l11;
return $s0;
} while (false);
F48::run(496522081, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(496522081, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 334);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 361);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = (($l7 === 4294967295)) ? $l9 : $l7;
} while (false);
$l9 = 4294967295;
$t172 = __loadI64($l0 + 1624);
$l13 = $t172;
$t173 = !__ltu64($l12, $l13);
if ($t173) { continue 1; }
$t174 = __loadI32($l0 + 1616);
$t175 = __loadI32((((($t174 + $l14) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l9 = $t175;
continue 1;
}
} while (false);
F48::run(1040944913, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1040944913, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1040944913, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1557397861, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1557397861, 29);
throw new \RuntimeException('wasm trap: unreachable');
}
}
