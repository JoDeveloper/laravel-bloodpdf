<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1604 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l11 = ($__bloodpdfEngineG0 - 1488) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$t0 = __loadI328U((($l2 + 2843) & 0xFFFFFFFF));
$l12 = $t0;
$t1 = __loadI328U($l2 + 176);
$l13 = $t1;
$t2 = __loadI328U($l2 + 424);
$l14 = $t2;
$l15 = 0;
do {
$t3 = ($l7 === 4294967295);
if ($t3) { break 1; }
$t4 = !__ltu64($l7, $l10);
if ($t4) { break 1; }
$t5 = __loadI64((((($l9 + (__mul32($l7, 672))) & 0xFFFFFFFF) + 200) & 0xFFFFFFFF));
$l15 = (int)(($t5 !== 0));
} while (false);
do {
do {
do {
$l16 = $l14 | $l13;
$t6 = ($l12 | $l16) & 255;
if ($t6) { break 1; }
$t7 = ($l15 === 0);
if ($t7) { break 2; }
} while (false);
$l17 = ((($l11 + 96) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l18 = ((($l11 + 96) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l19 = ((($l11 + 96) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l20 = ((($l11 + 680) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l21 = ((($l11 + 680) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l11 + 680) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l23 = ($l2 + 184) & 0xFFFFFFFF;
$l24 = ($l2 + 432) & 0xFFFFFFFF;
$l25 = ($l9 + (__mul32($l7, 672))) & 0xFFFFFFFF;
$l26 = ($l11 + 256) & 0xFFFFFFFF;
$l27 = ((($l11 + 96) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l28 = ((($l11 + 680) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$t8 = __loadI64($l1 + 40);
$l29 = $t8;
$l30 = 0;
$l31 = (int)(($l6 === 4294967295));
$l32 = $l12 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l29 === 0);
if ($t9) { break 2; }
do {
do {
do {
$t10 = __loadI32($l1 + 32);
$l12 = ($t10 + $l30) & 0xFFFFFFFF;
$t11 = __loadI328U((($l12 + 102) & 0xFFFFFFFF));
$t12 = ($t11 + 4294967286) & 0xFFFFFFFF;
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 2; } else { break 3; }
} while (false);
F1604::run($l0, $l12, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
break 2;
} while (false);
$t13 = __loadI328U((($l12 + 103) & 0xFFFFFFFF));
$t14 = $t13 & 4;
if ($t14) { break 1; }
$t15 = __loadI64($l8 + 264);
$t16 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l33 = $t16;
$t17 = !__ltu64($l33, $t15);
if ($t17) { break 4; }
$t18 = __loadI32($l8 + 256);
$l33 = ($t18 + (__mul32($l33, 2936))) & 0xFFFFFFFF;
$t19 = __loadI328U($l33 + 2857);
$t20 = $t19;
if ($t20) { break 1; }
do {
$t21 = $l31;
if ($t21) { break 1; }
$t22 = __loadI32((($l12 + 92) & 0xFFFFFFFF));
$l34 = $t22;
$t23 = ($l34 === 4294967295);
if ($t23) { break 2; }
$t24 = !__ltu64($l34, $l10);
if ($t24) { break 2; }
$l34 = ($l9 + (__mul32($l34, 672))) & 0xFFFFFFFF;
$t25 = __loadI32($l34 + 652);
$t26 = ($t25 <= $l5);
if ($t26) { break 2; }
$t27 = __loadI32($l34 + 648);
$t28 = ($t27 >= $l6);
if ($t28) { break 2; }
} while (false);
F1240::run(($l11 + 1456) & 0xFFFFFFFF, $l12);
$t29 = __loadF64($l11 + 1472);
$l35 = $t29;
$t30 = ($l35 <= (0.0));
if ($t30) { break 1; }
$t31 = __loadF64($l11 + 1480);
$l36 = $t31;
$t32 = ($l36 <= (0.0));
if ($t32) { break 1; }
$t33 = __loadI328U($l33 + 2893);
$l12 = $t33;
F970::run(($l11 + 1392) & 0xFFFFFFFF, ($l33 + 504) & 0xFFFFFFFF, $l35, $l36);
$t34 = __loadI64($l11 + 1480);
__storeI64($l11 + 1384, $t34);
$t35 = __loadI64($l11 + 1472);
__storeI64($l11 + 1376, $t35);
$t36 = __loadI64($l11 + 1464);
__storeI64($l11 + 1368, $t36);
$t37 = __loadI64($l11 + 1456);
__storeI64($l11 + 1360, $t37);
__copy($__bloodpdfEngineM, ($l11 + 1296) & 0xFFFFFFFF, ($l11 + 1392) & 0xFFFFFFFF, 64);
$t38 = F1042::run(($l11 + 1392) & 0xFFFFFFFF);
$l34 = $t38;
do {
$t39 = $l12;
if ($t39) { break 1; }
$t40 = $l34 & 1;
if ($t40) { break 1; }
$t41 = F1253::run(($l33 + 2520) & 0xFFFFFFFF);
$l35 = $t41;
$t42 = F1253::run(($l33 + 2552) & 0xFFFFFFFF);
$l36 = $t42;
$t43 = F1253::run(($l33 + 2568) & 0xFFFFFFFF);
$l37 = $t43;
$t44 = F1253::run(($l33 + 2536) & 0xFFFFFFFF);
$l38 = $t44;
__storeF64($l11 + 1288, $l37);
__storeF64($l11 + 1280, $l36);
__storeF64($l11 + 1272, $l38);
__storeF64($l11 + 1264, $l35);
F1242::run(($l11 + 1360) & 0xFFFFFFFF, ($l11 + 1456) & 0xFFFFFFFF, ($l11 + 1264) & 0xFFFFFFFF);
F1243::run(($l11 + 1296) & 0xFFFFFFFF, ($l11 + 1392) & 0xFFFFFFFF, ($l11 + 1264) & 0xFFFFFFFF);
} while (false);
do {
$t45 = ($l32 === 0);
if ($t45) { break 1; }
$t46 = __loadI32($l0);
$l12 = $t46;
do {
$t47 = __loadI64($l0 + 8);
$l39 = $t47;
$t48 = __loadI64($l0 + 16);
$l40 = $t48;
$t49 = __ltu64($l39, $l40);
if ($t49) { break 1; }
F68::run(($l11 + 80) & 0xFFFFFFFF, $l12, $l39, $l40, 584, 3837725885);
$t50 = __loadI32($l11 + 80);
$l12 = $t50;
$t51 = __loadI64($l11 + 88);
$l40 = $t51;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l40);
__storeI32($l0, $l12);
} while (false);
$l12 = ($l12 + (__mul32((($l39 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t52 = __loadI64($l11 + 1384);
__storeI64($l12 + 32, $t52);
$t53 = __loadI64($l11 + 1376);
__storeI64($l12 + 24, $t53);
$t54 = __loadI64($l11 + 1368);
__storeI64($l12 + 16, $t54);
$t55 = __loadI64($l11 + 1360);
__storeI64($l12 + 8, $t55);
__copy($__bloodpdfEngineM, ($l12 + 40) & 0xFFFFFFFF, ($l11 + 1296) & 0xFFFFFFFF, 64);
__storeI328($l12, 15);
__storeI64($l0 + 8, __add64($l39, 1));
$t56 = __loadI32($l2 + 2840);
__storeI32($l12 + 104, $t56);
} while (false);
do {
$t57 = (($l16 & 255) === 0);
if ($t57) { break 1; }
$t58 = __loadI32($l0);
$l12 = $t58;
do {
$t59 = __loadI64($l0 + 8);
$l40 = $t59;
$t60 = __loadI64($l0 + 16);
$l41 = $t60;
$t61 = __ltu64($l40, $l41);
if ($t61) { break 1; }
F68::run(($l11 + 64) & 0xFFFFFFFF, $l12, $l40, $l41, 584, 3837725885);
$t62 = __loadI32($l11 + 64);
$l12 = $t62;
$t63 = __loadI64($l11 + 72);
$l41 = $t63;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l41);
__storeI32($l0, $l12);
} while (false);
$l39 = __add64($l40, 1);
__storeI64($l0 + 8, $l39);
__storeI328((($l12 + (__mul32((($l40 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
do {
$t64 = __ltu64($l39, $l41);
if ($t64) { break 1; }
F68::run(($l11 + 48) & 0xFFFFFFFF, $l12, $l39, $l41, 584, 3837725885);
$t65 = __loadI32($l11 + 48);
$l12 = $t65;
$t66 = __loadI64($l11 + 56);
$l41 = $t66;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l41);
__storeI32($l0, $l12);
} while (false);
$l12 = ($l12 + (__mul32((($l39 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t67 = __loadI64($l11 + 1384);
__storeI64($l12 + 32, $t67);
$t68 = __loadI64($l11 + 1376);
__storeI64($l12 + 24, $t68);
$t69 = __loadI64($l11 + 1368);
__storeI64($l12 + 16, $t69);
$t70 = __loadI64($l11 + 1360);
__storeI64($l12 + 8, $t70);
__copy($__bloodpdfEngineM, ($l12 + 40) & 0xFFFFFFFF, ($l11 + 1296) & 0xFFFFFFFF, 64);
__storeI328($l12, 12);
$l39 = __add64($l40, 2);
do {
$t71 = (($l14 & 255) === 0);
if ($t71) { break 1; }
__storeI64($l22 + 24, 0);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
__storeI64($l28, 0);
__storeI64($l28 + 8, 0);
$t72 = __loadI64($l3);
__storeI64($l21, $t72);
$t73 = __loadI64($l3 + 8);
__storeI64($l21 + 8, $t73);
$t74 = __loadI64($l3 + 16);
__storeI64($l21 + 16, $t74);
$t75 = __loadI64($l3 + 24);
__storeI64($l21 + 24, $t75);
__storeI64($l11 + 760, -4647714812233515008);
__storeI64($l11 + 752, -4647714812233515008);
__copy($__bloodpdfEngineM, $l20, $l24, 72);
F1038::run($l20);
__storeI328($l11 + 680, 17);
$t76 = __loadI32($l0);
$l12 = $t76;
do {
$t77 = __loadI64($l0 + 16);
$l41 = $t77;
$t78 = __ltu64($l39, $l41);
if ($t78) { break 1; }
F68::run(($l11 + 32) & 0xFFFFFFFF, $l12, $l39, $l41, 584, 3837725885);
$t79 = __loadI32($l11 + 32);
$l12 = $t79;
$t80 = __loadI64($l11 + 40);
$l41 = $t80;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l41);
__storeI32($l0, $l12);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + (__mul32((($l39 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l11 + 680) & 0xFFFFFFFF, 584);
$l39 = __add64($l40, 3);
} while (false);
do {
do {
$t81 = $l13 & 255;
if ($t81) { break 1; }
$t82 = __loadI64($l0 + 16);
$l40 = $t82;
$t83 = __loadI32($l0);
$l12 = $t83;
break 2;
} while (false);
__storeI64($l19 + 24, 0);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
__storeI64($l27, 0);
__storeI64($l27 + 8, 0);
$t84 = __loadI64($l3);
__storeI64($l18, $t84);
$t85 = __loadI64($l3 + 8);
__storeI64($l18 + 8, $t85);
$t86 = __loadI64($l3 + 16);
__storeI64($l18 + 16, $t86);
$t87 = __loadI64($l3 + 24);
__storeI64($l18 + 24, $t87);
__storeI64($l11 + 176, -4647714812233515008);
__storeI64($l11 + 168, -4647714812233515008);
__copy($__bloodpdfEngineM, $l17, $l23, 152);
F1038::run($l26);
__storeI328($l11 + 96, 18);
$t88 = __loadI32($l0);
$l12 = $t88;
do {
$t89 = __loadI64($l0 + 16);
$l40 = $t89;
$t90 = __ltu64($l39, $l40);
if ($t90) { break 1; }
F68::run(($l11 + 16) & 0xFFFFFFFF, $l12, $l39, $l40, 584, 3837725885);
$t91 = __loadI32($l11 + 16);
$l12 = $t91;
$t92 = __loadI64($l11 + 24);
$l40 = $t92;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l40);
__storeI32($l0, $l12);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + (__mul32((($l39 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF, ($l11 + 96) & 0xFFFFFFFF, 584);
$l39 = __add64($l39, 1);
} while (false);
do {
$t93 = __ltu64($l39, $l40);
if ($t93) { break 1; }
F68::run($l11, $l12, $l39, $l40, 584, 3837725885);
$t94 = __loadI32($l11);
$l12 = $t94;
$t95 = __loadI64($l11 + 8);
$l40 = $t95;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l40);
__storeI32($l0, $l12);
} while (false);
__storeI328((($l12 + (__mul32((($l39 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l0 + 8, __add64($l39, 1));
} while (false);
$t96 = ($l15 === 0);
if ($t96) { break 1; }
F1838::run($l0, $l25, $l4, ($l11 + 1360) & 0xFFFFFFFF, ($l11 + 1296) & 0xFFFFFFFF, $l2);
} while (false);
$l29 = __add64($l29, -1);
$l30 = ($l30 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l11 + 1488) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1918862942, 98);
throw new \RuntimeException('wasm trap: unreachable');
}
}
