<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1738 {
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
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l3 = ($__bloodpdfEngineG0 - 1184) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
$t0 = __loadI64($l0 + 2984);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$l5 = ($l0 + 2976) & 0xFFFFFFFF;
do {
$t2 = __loadI64($l0 + 2912);
$l6 = $t2;
$t3 = __loadI64($l0 + 2936);
$t4 = (($l6 | $t3) === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 2976);
$l7 = $t5;
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
$t6 = __loadI64($l0 + 2992);
$l8 = $t6;
__storeI64($l5 + 16, 0);
$t7 = __loadI32($l0 + 2904);
$l9 = $t7;
$l5 = ($l0 + 2904) & 0xFFFFFFFF;
__storeI64($l5 + 8, 0);
$t8 = __loadI64($l0 + 2920);
$l10 = $t8;
__storeI64($l5 + 16, 0);
__storeI64($l5, 0);
$l11 = __add64($l4, 1);
$l12 = ($l7 + 4294967248) & 0xFFFFFFFF;
$l13 = ($l3 + 1112) & 0xFFFFFFFF;
$l14 = ($l3 + 1088) & 0xFFFFFFFF;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l16 === $l6);
if ($t9) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 912) & 0xFFFFFFFF, ($l9 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
do {
$t10 = ($l10 !== 0);
if ($t10) { break 1; }
F284::run(($l3 + 912) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, 1);
__copy($__bloodpdfEngineM, ($l3 + 1048) & 0xFFFFFFFF, ($l3 + 912) & 0xFFFFFFFF, 136);
do {
do {
do {
$t11 = __loadI32($l3 + 1176);
$l19 = $t11;
$t12 = ($l19 === 0);
if ($t12) { break 1; }
$l20 = $l11;
$l5 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = __add64($l20, -1);
$t13 = ($l20 === 0);
if ($t13) { break 2; }
$l21 = ($l5 + 48) & 0xFFFFFFFF;
$l22 = ($l5 + 48) & 0xFFFFFFFF;
$l5 = $l22;
$t14 = __loadI32($l21);
$t15 = ($t14 !== $l19);
if ($t15) { continue 1; }
break;
}
$t16 = __loadI64($l22 + 32);
__storeI64($l3 + 904, $t16);
$t17 = __loadI64($l22 + 24);
__storeI64($l3 + 896, $t17);
$t18 = __loadI64($l22 + 16);
__storeI64($l3 + 888, $t18);
$t19 = __loadI64($l22 + 8);
__storeI64($l3 + 880, $t19);
$t20 = __loadI328U($l22 + 40);
$l22 = $t20;
$t21 = __loadI32($l3 + 1168);
$l5 = $t21;
$t22 = __loadI328U($l3 + 1180);
$t23 = $t22;
if ($t23) { break 2; }
$t24 = __loadI32($l2);
$l21 = $t24;
$t25 = __loadI64($l2 + 8);
$l20 = $t25;
$t26 = __loadI328U($l3 + 1181);
$t27 = __loadF64($l3 + 1136);
$t28 = __loadF64($l3 + 1144);
$t29 = __loadF64($l3 + 1152);
$t30 = __loadF64($l3 + 1160);
F976::run(($l3 + 776) & 0xFFFFFFFF, $l0, $l1, $l5, ($l3 + 880) & 0xFFFFFFFF, $l14, (($l20 === 0)) ? 437376 : $l21, $l20, $l22, $t26, $t27, $t28, $t29, $t30);
F977::run(($l3 + 1048) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t31 = __ltu64($l17, $l18);
if ($t31) { break 1; }
$t32 = ($l17 === -1);
if ($t32) { break 8; }
F68::run(($l3 + 64) & 0xFFFFFFFF, $l15, $l17, $l18, 136, 571591439);
$t33 = __loadI32($l3 + 64);
$l15 = $t33;
$t34 = __loadI64($l3 + 72);
$l18 = $t34;
} while (false);
__copy($__bloodpdfEngineM, ($l15 + (__mul32((($l17 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l3 + 912) & 0xFFFFFFFF, 136);
$l17 = __add64($l17, 1);
continue 3;
} while (false);
$t35 = __loadI64($l0 + 1512);
$t36 = !__ltu64($l5, $t35);
if ($t36) { break 7; }
$t37 = __loadI32($l3 + 1172);
$t38 = __loadI32($l0 + 1504);
$t39 = __loadI32((($t38 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 20);
$t40 = __loadI328U($l3 + 1181);
$t41 = __loadF64($l3 + 1136);
$t42 = __loadF64($l3 + 1144);
$t43 = __loadF64($l3 + 1152);
$t44 = __loadF64($l3 + 1160);
F1097::run(($l3 + 776) & 0xFFFFFFFF, $l0, $l1, $t37, $t39, $l13, ($l3 + 880) & 0xFFFFFFFF, $l14, $l22, $t40, $t41, $t42, $t43, $t44);
F977::run(($l3 + 1048) & 0xFFFFFFFF);
$t45 = __loadI64($l2 + 8);
$l20 = $t45;
$t46 = __loadI32($l2);
$l21 = $t46;
} while (false);
do {
$t47 = __loadI64($l2 + 16);
$l23 = $t47;
$t48 = __ltu64($l20, $l23);
if ($t48) { break 1; }
F68::run(($l3 + 80) & 0xFFFFFFFF, $l21, $l20, $l23, 104, 571591439);
$t49 = __loadI32($l3 + 80);
$l21 = $t49;
$t50 = __loadI64($l3 + 88);
$l23 = $t50;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l23);
__storeI32($l2, $l21);
} while (false);
__copy($__bloodpdfEngineM, ($l21 + (__mul32((($l20 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l3 + 776) & 0xFFFFFFFF, 104);
__storeI64($l2 + 8, __add64($l20, 1));
continue 1;
}
} while (false);
$t51 = __loadI64(0 + 437080);
$l20 = $t51;
$l16 = $l20 & 4294967295;
__storeI64(0 + 437080, ((($l16 === 4294967295)) ? 4294967295 : (__add64($l16, 1))) | ($l20 & -4294967296));
F446::run($l9, ($l9) ? ((($l10 === 0)) ? $l6 : 0) : $l6, $l10);
__storeI6432(0 + 437080, $l20);
$l20 = $l17;
$l5 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l20 === 0);
if ($t52) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 640) & 0xFFFFFFFF, $l5, 136);
do {
$t53 = ($l18 !== 0);
if ($t53) { break 1; }
F284::run(($l3 + 640) & 0xFFFFFFFF);
} while (false);
$t54 = __loadI32($l0 + 2904);
$l21 = $t54;
do {
$t55 = __loadI64($l0 + 2912);
$l16 = $t55;
$t56 = __loadI64($l0 + 2920);
$l6 = $t56;
$t57 = __ltu64($l16, $l6);
if ($t57) { break 1; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l21, $l16, $l6, 136, 571591439);
$t58 = __loadI32($l3 + 48);
$l21 = $t58;
$t59 = __loadI64($l3 + 56);
$l6 = $t59;
__storeI64($l0 + 2904, 0);
__storeI64($l0 + 2920, $l6);
__storeI32($l0 + 2904, $l21);
} while (false);
__copy($__bloodpdfEngineM, ($l21 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l3 + 640) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2912, __add64($l16, 1));
$l20 = __add64($l20, -1);
$l5 = ($l5 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l19 = 0;
$t60 = __loadI64(0 + 437080);
$l20 = $t60;
$l16 = $l20 & 4294967295;
__storeI64(0 + 437080, ((($l16 === 4294967295)) ? 4294967295 : (__add64($l16, 1))) | ($l20 & -4294967296));
F446::run($l15, ($l15) ? ((($l18 === 0)) ? $l17 : 0) : $l17, $l18);
__storeI6432(0 + 437080, $l20);
$t61 = __loadI32($l0 + 2928);
$l22 = $t61;
__storeI64($l0 + 2928, 0);
$t62 = __loadI64($l0 + 2936);
$l10 = $t62;
__storeI64($l0 + 2936, 0);
$t63 = __loadI64($l0 + 2944);
$l11 = $t63;
__storeI64($l0 + 2944, 0);
$l9 = ($l3 + 544) & 0xFFFFFFFF;
$l16 = 0;
$l17 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = __loadI64($l2 + 16);
$l23 = $t64;
$t65 = __loadI64($l2 + 8);
$l18 = $t65;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t66 = ($l16 === $l10);
if ($t66) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 368) & 0xFFFFFFFF, ($l22 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, 136);
do {
$t67 = ($l11 !== 0);
if ($t67) { break 1; }
F284::run(($l3 + 368) & 0xFFFFFFFF);
} while (false);
$l16 = __add64($l16, 1);
__copy($__bloodpdfEngineM, ($l3 + 504) & 0xFFFFFFFF, ($l3 + 368) & 0xFFFFFFFF, 136);
$l20 = $l4;
$l5 = $l7;
$t68 = __loadI32($l3 + 632);
$l21 = $t68;
$t69 = ($l21 === 0);
if ($t69) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l20 === 0);
if ($t70) { break 3; }
do {
$t71 = __loadI32($l5);
$t72 = ($t71 !== $l21);
if ($t72) { break 1; }
$t73 = __loadI328U((($l5 + 41) & 0xFFFFFFFF));
$t74 = $t73;
if ($t74) { break 5; }
} while (false);
$l20 = __add64($l20, -1);
$l5 = ($l5 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t75 = ($l8 === 0);
if ($t75) { break 1; }
F70::run($l7);
} while (false);
$t76 = __loadI64(0 + 437080);
$l20 = $t76;
$l16 = $l20 & 4294967295;
__storeI64(0 + 437080, ((($l16 === 4294967295)) ? 4294967295 : (__add64($l16, 1))) | ($l20 & -4294967296));
F446::run($l22, ($l22) ? ((($l11 === 0)) ? $l10 : 0) : $l10, $l11);
__storeI6432(0 + 437080, $l20);
$l20 = $l17;
$l5 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l20 === 0);
if ($t77) { break 5; }
__copy($__bloodpdfEngineM, ($l3 + 96) & 0xFFFFFFFF, $l5, 136);
do {
$t78 = ($l6 !== 0);
if ($t78) { break 1; }
F284::run(($l3 + 96) & 0xFFFFFFFF);
} while (false);
$t79 = __loadI32($l0 + 2928);
$l21 = $t79;
do {
$t80 = __loadI64($l0 + 2936);
$l16 = $t80;
$t81 = __loadI64($l0 + 2944);
$l18 = $t81;
$t82 = __ltu64($l16, $l18);
if ($t82) { break 1; }
F68::run($l3, $l21, $l16, $l18, 136, 571591439);
$t83 = __loadI32($l3);
$l21 = $t83;
$t84 = __loadI64($l3 + 8);
$l18 = $t84;
__storeI64($l0 + 2928, 0);
__storeI64($l0 + 2944, $l18);
__storeI32($l0 + 2928, $l21);
} while (false);
__copy($__bloodpdfEngineM, ($l21 + (__mul32((($l16 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l3 + 96) & 0xFFFFFFFF, 136);
__storeI64($l0 + 2936, __add64($l16, 1));
$l20 = __add64($l20, -1);
$l5 = ($l5 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t85 = __ltu64($l17, $l6);
if ($t85) { break 1; }
$t86 = ($l17 === -1);
if ($t86) { break 10; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l19, $l17, $l6, 136, 571591439);
$t87 = __loadI32($l3 + 16);
$l19 = $t87;
$t88 = __loadI64($l3 + 24);
$l6 = $t88;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + (__mul32((($l17 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, ($l3 + 368) & 0xFFFFFFFF, 136);
$l17 = __add64($l17, 1);
continue 4;
} while (false);
$t89 = __loadI64($l5 + 32);
__storeI64($l3 + 360, $t89);
$t90 = __loadI64($l5 + 24);
__storeI64($l3 + 352, $t90);
$t91 = __loadI64($l5 + 16);
__storeI64($l3 + 344, $t91);
$t92 = __loadI64($l5 + 8);
__storeI64($l3 + 336, $t92);
$t93 = __loadI32($l3 + 624);
$t94 = __loadI32($l2);
$l21 = $t94;
$t95 = __loadI328U($l5 + 40);
$t96 = __loadI328U($l3 + 637);
$t97 = __loadF64($l3 + 592);
$t98 = __loadF64($l3 + 600);
$t99 = __loadF64($l3 + 608);
$t100 = __loadF64($l3 + 616);
F976::run(($l3 + 232) & 0xFFFFFFFF, $l0, $l1, $t93, ($l3 + 336) & 0xFFFFFFFF, $l9, (($l18 === 0)) ? 437376 : $l21, $l18, $t95, $t96, $t97, $t98, $t99, $t100);
F977::run(($l3 + 504) & 0xFFFFFFFF);
do {
$t101 = __ltu64($l18, $l23);
if ($t101) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l21, $l18, $l23, 104, 571591439);
$t102 = __loadI32($l3 + 32);
$l21 = $t102;
$t103 = __loadI64($l3 + 40);
$l23 = $t103;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l23);
__storeI32($l2, $l21);
} while (false);
__copy($__bloodpdfEngineM, ($l21 + (__mul32((($l18 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF, 104);
$l18 = __add64($l18, 1);
__storeI64($l2 + 8, $l18);
continue 1;
}
} while (false);
break;
}
$t104 = __loadI64(0 + 437080);
$l20 = $t104;
$l16 = $l20 & 4294967295;
__storeI64(0 + 437080, ((($l16 === 4294967295)) ? 4294967295 : (__add64($l16, 1))) | ($l20 & -4294967296));
F446::run($l19, ($l19) ? ((($l6 === 0)) ? $l17 : 0) : $l17, $l6);
__storeI6432(0 + 437080, $l20);
break 2;
} while (false);
$t105 = __loadI32($l5);
$t106 = ($t105 === 0);
if ($t106) { break 1; }
$t107 = __loadI64($l5 + 8);
$t108 = ($t107 === 0);
if ($t108) { break 1; }
__storeI64($l0 + 2984, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 1184) & 0xFFFFFFFF;
return;
} while (false);
F44::run(285795719, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(285795719, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(285795719, 213);
throw new \RuntimeException('wasm trap: unreachable');
}
}
