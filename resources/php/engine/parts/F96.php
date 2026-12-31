<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F96 {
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
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l9 = ($__bloodpdfEngineG0 - 1792) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
$t0 = __loadI328U((($l4 + 224) & 0xFFFFFFFF));
$l11 = $t0;
$l12 = (int)(($l11 !== 0));
do {
do {
do {
do {
$t1 = __loadI328U($l4 + 216);
$t2 = $t1;
if ($t2) { break 1; }
$l13 = 1;
do {
$t3 = __loadI328U($l4 + 231);
$l14 = $t3;
$t4 = (($l12 & $l14) !== 1);
if ($t4) { break 1; }
$t5 = __loadI32($l4 + 221);
$l14 = $t5;
$l15 = $l14 >> (24 & 31);
$t6 = __loadF64($l4 + 160);
$l16 = $t6 * (0.045);
$l13 = 1;
break 3;
} while (false);
$l16 = 0.0;
$l10 = 0;
$t7 = $l14 & 1;
if ($t7) { break 3; }
$t8 = __loadI328U($l4 + 229);
$l13 = $t8;
$l10 = 0;
break 3;
} while (false);
$t9 = __loadI6432U($l4 + 216);
$l17 = $t9;
$t10 = __loadI648U((($l4 + 220) & 0xFFFFFFFF));
$l14 = ((__shru64(($l17 | ($t10 << (32 & 63))), 8)) & 0xFFFFFFFF);
$t11 = __loadI328U($l4 + 229);
$l13 = $t11;
$t12 = __loadF64($l4 + 192);
$l16 = $t12;
$l15 = $l11;
$l18 = 0;
$t13 = (((($l17 & 0xFFFFFFFF)) & 255) !== 1);
if ($t13) { break 3; }
} while (false);
$l18 = ((int)(($l14 > 16777215))) & ((int)(($l16 > (0.0))));
$l10 = 1;
break 2;
} while (false);
$l15 = $l11;
$l14 = 0;
$l18 = 0;
} while (false);
$t14 = __loadF64($l4 + 200);
$l19 = $t14;
do {
do {
do {
do {
do {
do {
$t15 = __loadI64((($l4 + 64) & 0xFFFFFFFF));
$l17 = $t15;
$t16 = __loadI64((($l4 + 56) & 0xFFFFFFFF));
$l20 = (($l17 < -6917529027641081856)) ? ((__shru64($l17, 56)) & 31) : $t16;
$t17 = ($l20 !== 0);
if ($t17) { break 1; }
$t18 = __loadI64((($l4 + 80) & 0xFFFFFFFF));
$t19 = ($t18 === 0);
if ($t19) { break 2; }
} while (false);
do {
$t20 = __loadI328U($l4 + 230);
$t21 = (($l18 & ($l12 & $t20)) !== 1);
if ($t21) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 1552) & 0xFFFFFFFF, $l4, 240);
F97::run(($l9 + 1552) & 0xFFFFFFFF);
__storeI328($l9 + 1782, 0);
__storeI32($l9 + 1773, 0);
F96::run($l0, $l1, $l2, $l3, ($l9 + 1552) & 0xFFFFFFFF, $l5, $l6, $l7, $l8);
F98::run(($l9 + 1552) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l9 + 1312) & 0xFFFFFFFF, $l4, 240);
F97::run(($l9 + 1312) & 0xFFFFFFFF);
__storeI32($l9 + 1529, 0);
__storeI328($l9 + 1528, 0);
__storeI328($l9 + 1542, 0);
__storeI64($l9 + 1504, 0);
F96::run($l0, $l1, $l2, $l3, ($l9 + 1312) & 0xFFFFFFFF, $l5, $l6, $l7, $l8);
F98::run(($l9 + 1312) & 0xFFFFFFFF);
break 2;
} while (false);
$l21 = 1.0;
$l22 = 1.0;
do {
$t22 = ($l11 === 0);
if ($t22) { break 1; }
$l22 = __fdiv(((float)$l15), (255.0));
} while (false);
$l12 = 1;
do {
$t23 = (($l10 & $l18) !== 1);
if ($t23) { break 1; }
$l21 = __fdiv(((float)($l14 >> (24 & 31))), (255.0));
} while (false);
$l23 = $l18 ^ 1;
$l24 = (int)(($l11 === 0));
do {
do {
$t24 = ($l11 === 0);
if ($t24) { break 1; }
$t25 = ($l15 !== 255);
if ($t25) { break 2; }
} while (false);
$l12 = $l18 & ((int)(($l21 < (0.999))));
} while (false);
$l15 = $l24 & $l23;
$l25 = \abs($l19);
$l24 = 1;
do {
$t26 = __loadI328U($l4 + 227);
$l26 = $t26;
$t27 = $l26;
if ($t27) { break 1; }
$t28 = __loadI328U($l4 + 226);
$l24 = ((int)(($l20 !== 0))) & $t28;
} while (false);
$l27 = ($l4 + 221) & 0xFFFFFFFF;
$l28 = ($l4 + 48) & 0xFFFFFFFF;
$l23 = $l15 | $l12;
$l29 = (int)(($l25 > (0.0001)));
$l30 = ($l18 | $l23) | $l29;
do {
do {
$l29 = ($l18 | ($l23 | $l24)) | $l29;
$t29 = ($l29 !== 1);
if ($t29) { break 1; }
F99::run($l3, $l2);
do {
$t30 = ($l30 === 0);
if ($t30) { break 1; }
__storeI64($l9 + 1176, 0);
__storeI64($l9 + 1168, 2);
__storeI32($l9 + 1164, 0);
__storeI32($l9 + 1160, 306764);
F89::run($l2, ($l9 + 1160) & 0xFFFFFFFF);
} while (false);
do {
$t31 = ($l12 === 0);
if ($t31) { break 1; }
$t32 = F100::run($l0, $l1, $l22, $l21);
F101::run($l2, $t32);
} while (false);
do {
$t33 = ($l24 === 0);
if ($t33) { break 1; }
__storeI64($l9 + 1152, 0);
__storeI64($l9 + 1144, 21);
__storeI32($l9 + 1140, 0);
__storeI32($l9 + 1136, 304001);
F89::run($l2, ($l9 + 1136) & 0xFFFFFFFF);
do {
do {
$t34 = ($l26 === 0);
if ($t34) { break 1; }
__storeI64($l9 + 1128, 0);
__storeI64($l9 + 1120, 10);
__storeI32($l9 + 1116, 0);
__storeI32($l9 + 1112, 278525);
F89::run($l2, ($l9 + 1112) & 0xFFFFFFFF);
break 2;
} while (false);
F102::run($l2, $l28);
} while (false);
__storeI64($l9 + 1104, 0);
__storeI64($l9 + 1096, 8);
__storeI32($l9 + 1092, 0);
__storeI32($l9 + 1088, 307393);
F89::run($l2, ($l9 + 1088) & 0xFFFFFFFF);
} while (false);
do {
$t35 = ($l11 === 0);
if ($t35) { break 1; }
F103::run($l2, $l27);
__storeI64($l9 + 1080, 0);
__storeI64($l9 + 1072, 4);
__storeI32($l9 + 1068, 0);
__storeI32($l9 + 1064, 306892);
F89::run($l2, ($l9 + 1064) & 0xFFFFFFFF);
} while (false);
do {
$t36 = ($l18 === 0);
if ($t36) { break 1; }
do {
$t37 = ($l10 === 0);
if ($t37) { break 1; }
__storeI32($l9 + 1308, $l14);
F103::run($l2, ($l9 + 1308) & 0xFFFFFFFF);
__storeI64($l9 + 1056, 0);
__storeI64($l9 + 1048, 4);
__storeI32($l9 + 1044, 0);
__storeI32($l9 + 1040, 307360);
F89::run($l2, ($l9 + 1040) & 0xFFFFFFFF);
} while (false);
F94::run($l2, $l16);
__storeI64($l9 + 1032, 0);
__storeI64($l9 + 1024, 3);
__storeI32($l9 + 1020, 0);
__storeI32($l9 + 1016, 306691);
F89::run($l2, ($l9 + 1016) & 0xFFFFFFFF);
do {
do {
do {
do {
$t38 = $l13 & 255;
if ($t38 === 0) { break 1; } elseif ($t38 === 1) { break 2; } elseif ($t38 === 2) { break 3; } else { break 1; }
} while (false);
__storeI32($l9 + 992, 306878);
$l10 = ($l9 + 992) & 0xFFFFFFFF;
break 3;
} while (false);
__storeI32($l9 + 968, 306873);
$l10 = ($l9 + 968) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l9 + 944, 306868);
$l10 = ($l9 + 944) & 0xFFFFFFFF;
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 4);
__storeI32($l10 + 4, 0);
F89::run($l2, $l10);
} while (false);
__storeI64($l9 + 936, 0);
__storeI64($l9 + 928, 5);
__storeI32($l9 + 924, 0);
__storeI32($l9 + 920, 273799);
F89::run($l2, ($l9 + 920) & 0xFFFFFFFF);
$t39 = __loadI32($l4 + 208);
$l26 = $t39;
F93::run($l2, $l26);
F88::run($l2, 32);
$t40 = __loadF64($l4 + 160);
$l21 = $t40;
F94::run($l2, $l21);
__storeI64($l9 + 912, 0);
__storeI64($l9 + 904, 4);
__storeI32($l9 + 900, 0);
__storeI32($l9 + 896, 306912);
F89::run($l2, ($l9 + 896) & 0xFFFFFFFF);
do {
$t41 = ($l15 === 0);
if ($t41) { break 1; }
__storeI64($l9 + 888, 0);
__storeI64($l9 + 880, 5);
__storeI32($l9 + 876, 0);
__storeI32($l9 + 872, 306740);
F89::run($l2, ($l9 + 872) & 0xFFFFFFFF);
break 3;
} while (false);
$t42 = ($l18 === 0);
if ($t42) { break 2; }
__storeI64($l9 + 864, 0);
__storeI64($l9 + 856, 5);
__storeI32($l9 + 852, 0);
__storeI32($l9 + 848, ($l11) ? 306746 : 306752);
F89::run($l2, ($l9 + 848) & 0xFFFFFFFF);
break 2;
} while (false);
F104::run($l3, $l2, $l27);
$t43 = __loadI32($l4 + 208);
$l26 = $t43;
$t44 = __loadF64($l4 + 160);
$l21 = $t44;
F105::run($l3, $l2, $l26, $l21);
} while (false);
$l31 = 0;
do {
$t45 = __loadI328U($l1 + 148);
$t46 = ($t45 !== 1);
if ($t46) { break 1; }
$t47 = __loadI328U($l1 + 149);
$t48 = $t47;
if ($t48) { break 1; }
$t49 = __loadI32($l4 + 212);
F106::run($l1, $l2, $t49);
$l31 = 1;
} while (false);
do {
$t50 = __loadF64($l4 + 168);
$l32 = $t50;
$t51 = ($l32 == (0.0));
if ($t51) { break 1; }
F107::run($l2, $l32);
__storeI64($l9 + 840, 0);
__storeI64($l9 + 832, 4);
__storeI32($l9 + 828, 0);
__storeI32($l9 + 824, 307278);
F89::run($l2, ($l9 + 824) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t52 = ($l8 === 0);
if ($t52) { break 1; }
$t53 = ($l26 < 14);
if ($t53) { break 3; }
$t54 = ($l26 < $l8);
if ($t54) { break 2; }
break 3;
} while (false);
$t55 = F108::run($l6, $l7, $l26);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 2; }
} while (false);
$t57 = __loadI64((($l4 + 80) & 0xFFFFFFFF));
$t58 = ($t57 === 0);
if ($t58) { break 1; }
$l27 = 1;
break 2;
} while (false);
do {
$t59 = __loadF64($l4 + 176);
$l16 = $t59;
$t60 = ($l16 != (0.0));
if ($t60) { break 1; }
$l27 = 0;
break 2;
} while (false);
F94::run($l2, $l16);
__storeI64($l9 + 816, 0);
__storeI64($l9 + 808, 4);
$l27 = 0;
__storeI32($l9 + 804, 0);
__storeI32($l9 + 800, 306686);
F89::run($l2, ($l9 + 800) & 0xFFFFFFFF);
} while (false);
do {
do {
$t61 = ($l29 === 0);
if ($t61) { break 1; }
do {
do {
$t62 = (((int)(($l25 > (0.0001)))) === 0);
if ($t62) { break 1; }
__storeI64($l9 + 792, 0);
__storeI64($l9 + 784, 4);
__storeI32($l9 + 780, 0);
__storeI32($l9 + 776, 306561);
F89::run($l2, ($l9 + 776) & 0xFFFFFFFF);
F94::run($l2, $l19);
__storeI32($l9 + 752, 306338);
$l7 = 3;
$l11 = ($l9 + 752) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l9 + 728, 306333);
$l7 = 8;
$l11 = ($l9 + 728) & 0xFFFFFFFF;
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, $l7);
__storeI32($l11 + 4, 0);
F89::run($l2, $l11);
$t63 = __loadF64($l4 + 144);
$l33 = $t63;
$t64 = __loadF64($l4 + 152);
$l34 = $t64;
F109::run($l2, $l33, $l5 - $l34);
__storeI64($l9 + 720, 0);
__storeI64($l9 + 712, 4);
__storeI32($l9 + 708, 0);
__storeI32($l9 + 704, 306800);
F89::run($l2, ($l9 + 704) & 0xFFFFFFFF);
break 2;
} while (false);
$t65 = __loadF64($l4 + 144);
$l33 = $t65;
$t66 = __loadF64($l4 + 152);
$l34 = $t66;
F110::run($l3, $l2, $l33, $l5 - $l34);
} while (false);
$t67 = __loadI32($l4 + 96);
$l11 = $t67;
$t68 = __loadI64($l4 + 104);
$l35 = $t68;
$t69 = F111::run((($l35 === 0)) ? 437376 : $l11, $l35);
$l12 = $t69;
do {
do {
do {
do {
do {
do {
do {
do {
$t70 = ($l27 === 0);
if ($t70) { break 1; }
$t71 = __loadF64($l4 + 176);
$l16 = $t71;
$l13 = 0;
$l7 = 0;
$l36 = 1;
$t72 = (((int)(($l21 > (0.0)))) === 0);
if ($t72) { break 5; }
$t73 = ($l16 == (0.0));
if ($t73) { break 5; }
$l23 = 0;
$t74 = ($l20 === 0);
if ($t74) { break 6; }
$t75 = __loadI32($l28);
$l8 = (($l17 < -6917529027641081856)) ? $l28 : $t75;
$t76 = __loadI328S($l8);
$t77 = (__s32($t76) < __s32(4294967232));
if ($t77) { break 2; }
$l7 = 0;
__storeI64($l9 + 1296, 0);
__storeI64($l9 + 1288, $l20);
__storeI32($l9 + 1280, $l8);
$l13 = 0;
$l8 = 0;
$l17 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t78 = F112::run(($l9 + 1280) & 0xFFFFFFFF);
$l10 = $t78;
$t79 = ($l10 === 1114112);
if ($t79) { break 2; }
do {
$t80 = __ltu64($l7, $l17);
if ($t80) { break 1; }
$t81 = ($l7 === -1);
if ($t81) { break 6; }
F68::run(($l9 + 24) & 0xFFFFFFFF, $l13, $l7, $l17, 1, 380497219);
$t82 = __loadI32($l9 + 24);
$l13 = $t82;
$t83 = __loadI64($l9 + 32);
$l17 = $t83;
} while (false);
__storeI328((($l13 + $l8) & 0xFFFFFFFF), (int)(($l10 === 32)));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$t84 = __loadI64($l4 + 80);
$l23 = (int)(($l7 === $t84));
$l36 = (int)(($l17 === 0));
break 6;
} while (false);
$t85 = $l12 & 1;
if ($t85) { break 3; }
F113::run($l2, $l28);
__storeI32($l9 + 272, 306863);
$l7 = 4;
$l11 = ($l9 + 272) & 0xFFFFFFFF;
break 6;
} while (false);
F46::run(190248609, 476);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(190248609, 478);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t86 = __loadI32($l28);
$l8 = (($l17 < -6917529027641081856)) ? $l28 : $t86;
do {
do {
$t87 = ($l20 !== 0);
if ($t87) { break 1; }
__storeI64($l9 + 1264, 0);
__storeI32($l9 + 1256, $l8);
__storeI64($l9 + 1272, 0);
break 2;
} while (false);
do {
$t88 = __loadI328S($l8);
$t89 = (__s32($t88) < __s32(4294967232));
if ($t89) { break 1; }
__storeI64($l9 + 1272, 0);
__storeI64($l9 + 1264, $l20);
__storeI32($l9 + 1256, $l8);
break 2;
} while (false);
F46::run(190248609, 824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$l12 = 0;
$l8 = 0;
$l37 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t90 = F112::run(($l9 + 1256) & 0xFFFFFFFF);
$l10 = $t90;
$t91 = ($l10 === 1114112);
if ($t91) { break 2; }
do {
$t92 = __ltu64($l7, $l37);
if ($t92) { break 1; }
$t93 = ($l7 === -1);
if ($t93) { break 4; }
F68::run(($l9 + 40) & 0xFFFFFFFF, $l12, $l7, $l37, 4, 380497219);
$t94 = __loadI32($l9 + 40);
$l12 = $t94;
$t95 = __loadI64($l9 + 48);
$l37 = $t95;
} while (false);
__storeI32((($l12 + $l8) & 0xFFFFFFFF), $l10);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
__storeI64($l9 + 384, 0);
__storeI64($l9 + 376, 2);
__storeI32($l9 + 372, 0);
__storeI32($l9 + 368, 302726);
F89::run($l2, ($l9 + 368) & 0xFFFFFFFF);
$l17 = $l7;
$l8 = $l12;
$l38 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l38;
$t96 = ($l17 === 0);
if ($t96) { break 2; }
$t97 = __loadI32($l8);
F114::run($l2, $t97);
$l38 = __add64($l20, 1);
do {
$t98 = !__ltu64($l20, $l35);
if ($t98) { break 1; }
$t99 = !__ltu64($l38, $l7);
if ($t99) { break 1; }
$t100 = __loadF64($l11);
$l16 = $t100;
$t101 = (((int)(((\abs($l16)) > (0.001)))) === 0);
if ($t101) { break 1; }
__storeI64($l9 + 360, 0);
__storeI64($l9 + 352, 2);
__storeI32($l9 + 348, 0);
__storeI32($l9 + 344, 306680);
F89::run($l2, ($l9 + 344) & 0xFFFFFFFF);
F94::run($l2, -$l16);
__storeI64($l9 + 336, 0);
__storeI64($l9 + 328, 2);
__storeI32($l9 + 324, 0);
__storeI32($l9 + 320, 302741);
F89::run($l2, ($l9 + 320) & 0xFFFFFFFF);
} while (false);
$l17 = __add64($l17, -1);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t102 = ($l37 === 0);
if ($t102) { break 1; }
F70::run($l12);
} while (false);
__storeI32($l9 + 296, 307338);
$l7 = 6;
$l11 = ($l9 + 296) & 0xFFFFFFFF;
break 4;
} while (false);
F44::run(190248609, 828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = 0;
} while (false);
do {
do {
do {
$t103 = __loadI328U($l4 + 228);
$t104 = $t103;
if ($t104) { break 1; }
$t105 = __loadI64((($l4 + 128) & 0xFFFFFFFF));
$t106 = ($t105 !== 0);
if ($t106) { break 2; }
} while (false);
$t107 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$t108 = ($t107 === 0);
if ($t108) { break 2; }
} while (false);
$l22 = 0.0;
do {
$t109 = ($l23 === 0);
if ($t109) { break 1; }
$l22 = __fdiv(($l16 * (1000.0)), $l21);
} while (false);
$t110 = __loadI64($l4 + 80);
$l17 = $t110;
$l6 = 0;
$l10 = 0;
$l12 = 0;
$l7 = 0;
$l15 = 0;
$l8 = 0;
$l19 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t111 = ($l17 === $l7);
if ($t111) { break 1; }
$t112 = __loadI64($l4 + 8);
$t113 = __ltu64($l7, $t112);
if ($t113) { break 2; }
$l14 = 0;
$t114 = $l15 & 1;
if ($t114) { break 3; }
$l15 = 0;
break 4;
} while (false);
do {
$t115 = $l36;
if ($t115) { break 1; }
F70::run($l13);
} while (false);
do {
$t116 = (($l8 & 1) === 0);
if ($t116) { break 1; }
__storeI64($l9 + 576, 0);
__storeI64($l9 + 568, 5);
__storeI32($l9 + 564, 0);
__storeI32($l9 + 560, 307339);
F89::run($l2, ($l9 + 560) & 0xFFFFFFFF);
} while (false);
do {
$t117 = (($l15 & 1) === 0);
if ($t117) { break 1; }
__storeI64($l9 + 552, 0);
__storeI64($l9 + 544, 5);
__storeI32($l9 + 540, 0);
__storeI32($l9 + 536, 306758);
F89::run($l2, ($l9 + 536) & 0xFFFFFFFF);
} while (false);
$t118 = (((int)(((\abs($l19)) > (0.001)))) === 0);
if ($t118) { break 7; }
__storeI32($l9 + 512, 306700);
$l7 = 5;
$l11 = ($l9 + 512) & 0xFFFFFFFF;
break 6;
} while (false);
$t119 = __loadI32($l4);
$t120 = __loadI328U((($t119 + $l12) & 0xFFFFFFFF));
$l14 = $t120;
$t121 = (($l15 & 1) === $l14);
if ($t121) { break 2; }
} while (false);
do {
$t122 = (($l8 & 1) === 0);
if ($t122) { break 1; }
__storeI64($l9 + 696, 0);
__storeI64($l9 + 688, 5);
__storeI32($l9 + 684, 0);
__storeI32($l9 + 680, 307339);
F89::run($l2, ($l9 + 680) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 672, 0);
__storeI64($l9 + 664, 5);
$l8 = 0;
__storeI32($l9 + 660, 0);
__storeI32($l9 + 656, ($l14) ? 306740 : 306758);
F89::run($l2, ($l9 + 656) & 0xFFFFFFFF);
$l15 = $l14;
} while (false);
$l16 = 0.0;
do {
$t123 = __loadI64($l4 + 128);
$t124 = !__ltu64($l7, $t123);
if ($t124) { break 1; }
$t125 = __loadI32($l4 + 120);
$t126 = __loadF32((($t125 + $l6) & 0xFFFFFFFF));
$l16 = __fdiv(($l21 * $t126), (1000.0));
} while (false);
do {
do {
do {
do {
$t127 = (((int)(((\abs(($l16 - $l19))) > (0.001)))) === 0);
if ($t127) { break 1; }
do {
$t128 = (($l8 & 1) === 0);
if ($t128) { break 1; }
__storeI64($l9 + 648, 0);
__storeI64($l9 + 640, 5);
__storeI32($l9 + 636, 0);
__storeI32($l9 + 632, 307339);
F89::run($l2, ($l9 + 632) & 0xFFFFFFFF);
} while (false);
F94::run($l2, $l16);
__storeI64($l9 + 624, 0);
__storeI64($l9 + 616, 4);
__storeI32($l9 + 612, 0);
__storeI32($l9 + 608, 306701);
F89::run($l2, ($l9 + 608) & 0xFFFFFFFF);
$l19 = $l16;
break 2;
} while (false);
$t129 = $l8 & 1;
if ($t129) { break 2; }
} while (false);
__storeI64($l9 + 600, 0);
__storeI64($l9 + 592, 2);
__storeI32($l9 + 588, 0);
__storeI32($l9 + 584, 278763);
F89::run($l2, ($l9 + 584) & 0xFFFFFFFF);
break 2;
} while (false);
F88::run($l2, 60);
} while (false);
$t130 = __loadI32($l4 + 72);
$t131 = __loadI3216U((($t130 + $l10) & 0xFFFFFFFF));
F115::run($l2, $t131);
F88::run($l2, 62);
do {
$l20 = __add64($l7, 1);
$t132 = !__ltu64($l20, $l17);
if ($t132) { break 1; }
$l16 = 0.0;
$l25 = 0.0;
do {
$t133 = !__ltu64($l7, $l35);
if ($t133) { break 1; }
$t134 = __loadF64($l11);
$l25 = $t134;
} while (false);
do {
$t135 = ($l23 === 0);
if ($t135) { break 1; }
$t136 = __loadI328U((($l13 + $l12) & 0xFFFFFFFF));
$l16 = ($t136) ? $l22 : (0.0);
} while (false);
$l16 = $l25 + $l16;
$t137 = (((int)(((\abs($l16)) > (0.001)))) === 0);
if ($t137) { break 1; }
F88::run($l2, 32);
F94::run($l2, -$l16);
F88::run($l2, 32);
} while (false);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l8 = 1;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l7 = $l20;
continue 1;
}
} while (false);
do {
$t138 = ($l12 | $l23) & 1;
if ($t138) { break 1; }
do {
$t139 = $l36;
if ($t139) { break 1; }
F70::run($l13);
} while (false);
F88::run($l2, 60);
$t140 = __loadI32($l4 + 72);
$t141 = __loadI64($l4 + 80);
$l7 = $t141;
F116::run($l2, (($l7 === 0)) ? 437376 : $t140, $l7);
__storeI32($l9 + 392, 306862);
$l7 = 5;
$l11 = ($l9 + 392) & 0xFFFFFFFF;
break 2;
} while (false);
$l25 = 0.0;
do {
$t142 = ($l23 === 0);
if ($t142) { break 1; }
$l25 = __fdiv(($l16 * (1000.0)), $l21);
} while (false);
__storeI64($l9 + 504, 0);
__storeI64($l9 + 496, 2);
__storeI32($l9 + 492, 0);
__storeI32($l9 + 488, 278763);
F89::run($l2, ($l9 + 488) & 0xFFFFFFFF);
$t143 = __loadI64($l4 + 80);
$l39 = $t143;
$l38 = __add64($l39, -1);
$t144 = __ltu64($l39, $l38);
if ($t144) { break 4; }
$l37 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l37 & 0xFFFFFFFF);
$l10 = ($l13 + $l12) & 0xFFFFFFFF;
$l8 = ($l11 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = $l20;
$t145 = ($l38 === $l17);
if ($t145) { break 2; }
$l19 = 0.0;
$l16 = 0.0;
do {
$t146 = !__ltu64($l17, $l35);
if ($t146) { break 1; }
$t147 = __loadF64($l8);
$l16 = $t147;
} while (false);
do {
$t148 = ($l23 === 0);
if ($t148) { break 1; }
$t149 = !__ltu64($l17, $l7);
if ($t149) { break 9; }
$t150 = __loadI328U($l10);
$l19 = ($t150) ? $l25 : (0.0);
} while (false);
$l20 = __add64($l17, 1);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l16 = $l16 + $l19;
$t151 = (((int)(((\abs($l16)) > (0.001)))) === 0);
if ($t151) { continue 1; }
break;
}
$t152 = !__ltu64($l17, $l39);
if ($t152) { break 8; }
$t153 = __ltu64($l20, $l37);
if ($t153) { break 8; }
$t154 = __loadI32($l4 + 72);
F116::run($l2, ($t154 + (($l12 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, __sub64($l20, $l37));
__storeI64($l9 + 480, 0);
__storeI64($l9 + 472, 2);
__storeI32($l9 + 468, 0);
__storeI32($l9 + 464, 306248);
F89::run($l2, ($l9 + 464) & 0xFFFFFFFF);
F94::run($l2, -$l16);
__storeI64($l9 + 456, 0);
__storeI64($l9 + 448, 2);
__storeI32($l9 + 444, 0);
__storeI32($l9 + 440, 278858);
F89::run($l2, ($l9 + 440) & 0xFFFFFFFF);
$l37 = $l20;
continue 2;
} while (false);
break;
}
do {
$t155 = $l36;
if ($t155) { break 1; }
F70::run($l13);
} while (false);
$t156 = __ltu64($l39, $l37);
if ($t156) { break 7; }
$t157 = __loadI32($l4 + 72);
F116::run($l2, (($l39 === 0)) ? 437376 : (($t157 + (($l12 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), __sub64($l39, $l37));
__storeI32($l9 + 416, 307331);
$l7 = 6;
$l11 = ($l9 + 416) & 0xFFFFFFFF;
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, $l7);
__storeI32($l11 + 4, 0);
F89::run($l2, $l11);
} while (false);
do {
$t158 = ($l32 == (0.0));
if ($t158) { break 1; }
__storeI64($l9 + 264, 0);
__storeI64($l9 + 256, 5);
__storeI32($l9 + 252, 0);
__storeI32($l9 + 248, 307277);
F89::run($l2, ($l9 + 248) & 0xFFFFFFFF);
} while (false);
do {
do {
$t159 = $l27;
if ($t159) { break 1; }
$t160 = __loadF64($l4 + 176);
$t161 = ($t160 == (0.0));
if ($t161) { break 2; }
__storeI64($l9 + 240, 0);
__storeI64($l9 + 232, 5);
__storeI32($l9 + 228, 0);
__storeI32($l9 + 224, 306685);
F89::run($l2, ($l9 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
$t162 = __loadI328U($l4 + 228);
$t163 = ($t162 !== 1);
if ($t163) { break 1; }
$t164 = __loadI64((($l4 + 128) & 0xFFFFFFFF));
$l7 = $t164;
$t165 = ($l7 === 0);
if ($t165) { break 1; }
$l16 = $l5 - $l34;
do {
$t166 = ($l29 === 0);
if ($t166) { break 1; }
__fill($__bloodpdfEngineM, ($l9 + 1184) & 0xFFFFFFFF, 0, 67);
__storeI328($l9 + 1247, 1);
$t167 = F117::run($l33);
__storeI64($l9 + 1224, $t167);
$t168 = F117::run($l16);
__storeI64($l9 + 1232, $t168);
$t169 = __loadI32($l4 + 120);
F84::run(($l9 + 1184) & 0xFFFFFFFF, $l2, $t169, $l7, $l33, $l16);
F118::run(($l9 + 1184) & 0xFFFFFFFF);
break 2;
} while (false);
$t170 = __loadI32($l4 + 120);
F84::run($l3, $l2, $t170, $l7, $l33, $l16);
} while (false);
do {
$t171 = ($l31 === 0);
if ($t171) { break 1; }
__storeI64($l9 + 216, 0);
__storeI64($l9 + 208, 4);
__storeI32($l9 + 204, 0);
__storeI32($l9 + 200, 307373);
F89::run($l2, ($l9 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t172 = ($l29 === 0);
if ($t172) { break 1; }
do {
$t173 = ($l18 === 0);
if ($t173) { break 1; }
__storeI64($l9 + 192, 0);
__storeI64($l9 + 184, 5);
__storeI32($l9 + 180, 0);
__storeI32($l9 + 176, 306758);
F89::run($l2, ($l9 + 176) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 168, 0);
__storeI64($l9 + 160, 3);
__storeI32($l9 + 156, 0);
__storeI32($l9 + 152, 307292);
F89::run($l2, ($l9 + 152) & 0xFFFFFFFF);
do {
$t174 = ($l24 === 0);
if ($t174) { break 1; }
__storeI64($l9 + 144, 0);
__storeI64($l9 + 136, 4);
__storeI32($l9 + 132, 0);
__storeI32($l9 + 128, 307373);
F89::run($l2, ($l9 + 128) & 0xFFFFFFFF);
} while (false);
do {
$t175 = ($l30 === 0);
if ($t175) { break 1; }
__storeI64($l9 + 120, 0);
__storeI64($l9 + 112, 2);
__storeI32($l9 + 108, 0);
__storeI32($l9 + 104, 307322);
F89::run($l2, ($l9 + 104) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI3216($l3 + 60, 257);
__storeI32($l3 + 56, $l26);
__storeF64($l3 + 32, $l21);
$t176 = __loadI328U($l4 + 221);
__storeI328($l3 + 64, $t176);
$t177 = __loadI3216U($l4 + 222);
__storeI3216($l3 + 65, $t177);
} while (false);
$t178 = __loadI64($l4 + 32);
$l7 = $t178;
$t179 = ($l7 === 0);
if ($t179) { break 1; }
$l11 = 0;
do {
$t180 = __loadI328U($l1 + 148);
$t181 = ($t180 !== 1);
if ($t181) { break 1; }
$t182 = __loadI328U($l1 + 149);
$t183 = $t182;
if ($t183) { break 1; }
__storeI64($l9 + 96, 0);
__storeI64($l9 + 88, 14);
__storeI32($l9 + 84, 0);
__storeI32($l9 + 80, 307378);
F89::run($l3, ($l9 + 80) & 0xFFFFFFFF);
$l11 = 1;
} while (false);
$t184 = __loadI32($l4 + 24);
$l4 = $t184;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t185 = ($l7 === 0);
if ($t185) { break 2; }
F119::run($l0, $l1, $l3, $l4, $l5);
$l7 = __add64($l7, -1);
$l4 = ($l4 + 576) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t186 = ($l11 === 0);
if ($t186) { break 1; }
__storeI64($l9 + 72, 0);
__storeI64($l9 + 64, 4);
__storeI32($l9 + 60, 0);
__storeI32($l9 + 56, 307373);
F89::run($l3, ($l9 + 56) & 0xFFFFFFFF);
} while (false);
$t187 = __loadI328U($l3 + 62);
$t188 = $t187;
if ($t188) { break 1; }
F120::run(($l9 + 8) & 0xFFFFFFFF, $l3);
$t189 = __loadI32($l9 + 8);
$t190 = __loadI64($l9 + 16);
F90::run($l2, $t189, $t190);
__storeI64($l3 + 24, 0);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 1792) & 0xFFFFFFFF;
return;
} while (false);
F38::run(190248609, 734);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(190248609, 755);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(190248609, 773);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(190248609, 797);
throw new \RuntimeException('wasm trap: unreachable');
}
}
