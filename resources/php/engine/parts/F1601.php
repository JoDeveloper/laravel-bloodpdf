<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1601 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l3 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadF64($l1 + 24);
$l4 = $t0;
$t1 = __loadF64($l1 + 16);
$l5 = $t1;
$t2 = __loadF64($l1 + 8);
$l6 = $t2;
$t3 = __loadF64($l1);
$l7 = $t3;
do {
do {
$t4 = F1042::run($l2);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l0);
$l2 = $t6;
do {
$t7 = __loadI64($l0 + 8);
$l8 = $t7;
$t8 = __loadI64($l0 + 16);
$l9 = $t8;
$t9 = __ltu64($l8, $l9);
if ($t9) { break 1; }
F68::run(($l3 + 64) & 0xFFFFFFFF, $l2, $l8, $l9, 56, 480244719);
$t10 = __loadI32($l3 + 64);
$l2 = $t10;
$t11 = __loadI64($l3 + 72);
$l9 = $t11;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l2);
} while (false);
$l1 = ($l2 + (__mul32((($l8 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l1 + 16, $l6);
__storeF64($l1 + 8, $l7);
__storeI328($l1, 0);
$l5 = $l7 + $l5;
do {
$l10 = __add64($l8, 1);
$t12 = __ltu64($l10, $l9);
if ($t12) { break 1; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l2, $l10, $l9, 56, 480244719);
$t13 = __loadI32($l3 + 48);
$l2 = $t13;
$t14 = __loadI64($l3 + 56);
$l9 = $t14;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 16, $l6);
__storeF64($l2 + 8, $l5);
__storeI328($l2, 1);
$l9 = __add64($l8, 2);
__storeI64($l0 + 8, $l9);
$l6 = $l6 + $l4;
$t15 = __loadI32($l0);
$l2 = $t15;
do {
$t16 = __loadI64($l0 + 16);
$l10 = $t16;
$t17 = __ltu64($l9, $l10);
if ($t17) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l2, $l9, $l10, 56, 480244719);
$t18 = __loadI32($l3 + 32);
$l2 = $t18;
$t19 = __loadI64($l3 + 40);
$l10 = $t19;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l2);
} while (false);
$l1 = ($l2 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l1 + 16, $l6);
__storeF64($l1 + 8, $l5);
__storeI328($l1, 1);
do {
$l9 = __add64($l8, 3);
$t20 = __ltu64($l9, $l10);
if ($t20) { break 1; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l2, $l9, $l10, 56, 480244719);
$t21 = __loadI32($l3 + 16);
$l2 = $t21;
$t22 = __loadI64($l3 + 24);
$l10 = $t22;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 16, $l6);
__storeF64($l2 + 8, $l7);
__storeI328($l2, 1);
$t23 = __loadI32($l0);
$l2 = $t23;
do {
$l9 = __add64($l8, 4);
$t24 = __loadI64($l0 + 16);
$l10 = $t24;
$t25 = __ltu64($l9, $l10);
if ($t25) { break 1; }
F68::run($l3, $l2, $l9, $l10, 56, 480244719);
$t26 = __loadI32($l3);
$l2 = $t26;
$t27 = __loadI64($l3 + 8);
$l10 = $t27;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l2);
} while (false);
__storeI64($l0 + 8, __add64($l8, 5));
__storeI328((($l2 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF), 3);
break 2;
} while (false);
$t28 = __loadF32($l2 + 44);
$l11 = $t28;
$t29 = __loadF64($l2 + 24);
$l12 = $t29;
$t30 = __loadF32($l2 + 40);
$l13 = $t30;
$t31 = __loadF64($l2 + 16);
$l14 = $t31;
$t32 = __loadF32($l2 + 36);
$l15 = $t32;
$t33 = __loadF64($l2 + 8);
$l16 = $t33;
$t34 = __loadF32($l2 + 32);
$l17 = $t34;
$t35 = __loadF64($l2);
$l18 = $t35;
$l19 = $l7 + $l18;
$t36 = __loadI32($l0);
$l2 = $t36;
do {
$t37 = __loadI64($l0 + 8);
$l8 = $t37;
$t38 = __loadI64($l0 + 16);
$l9 = $t38;
$t39 = __ltu64($l8, $l9);
if ($t39) { break 1; }
F68::run(($l3 + 224) & 0xFFFFFFFF, $l2, $l8, $l9, 56, 480244719);
$t40 = __loadI32($l3 + 224);
$l2 = $t40;
$t41 = __loadI64($l3 + 232);
$l9 = $t41;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l2);
} while (false);
$l20 = (int)(($l13 < (0.0)));
$l21 = $l13;
$l22 = (int)(($l15 < (0.0)));
$l23 = $l15;
$l1 = ($l2 + (__mul32((($l8 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l1 + 16, $l6);
__storeF64($l1 + 8, $l19);
__storeI328($l1, 0);
$l5 = $l7 + $l5;
$l24 = $l5 - $l16;
do {
$l10 = __add64($l8, 1);
$t42 = __ltu64($l10, $l9);
if ($t42) { break 1; }
F68::run(($l3 + 208) & 0xFFFFFFFF, $l2, $l10, $l9, 56, 480244719);
$t43 = __loadI32($l3 + 208);
$l2 = $t43;
$t44 = __loadI64($l3 + 216);
$l9 = $t44;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l2);
} while (false);
$l21 = ($l20) ? $l14 : $l21;
$l23 = ($l22) ? $l16 : $l23;
$l2 = ($l2 + (__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 16, $l6);
__storeF64($l2 + 8, $l24);
__storeI328($l2, 1);
$l10 = __add64($l8, 2);
$t45 = __loadI64($l0 + 16);
$l9 = $t45;
$t46 = __loadI32($l0);
$l1 = $t46;
do {
do {
$t47 = ($l16 > (0.0));
if ($t47) { break 1; }
$t48 = ($l23 > (0.0));
if ($t48) { break 1; }
$l8 = $l10;
break 2;
} while (false);
$l24 = $l6 + $l23;
$l23 = $l6 + ($l23 * (0.4477152502));
$l16 = $l5 - ($l16 * (0.4477152502));
do {
$t49 = __ltu64($l10, $l9);
if ($t49) { break 1; }
F68::run(($l3 + 192) & 0xFFFFFFFF, $l1, $l10, $l9, 56, 480244719);
$t50 = __loadI32($l3 + 192);
$l1 = $t50;
$t51 = __loadI64($l3 + 200);
$l9 = $t51;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l1);
} while (false);
$l8 = __add64($l8, 3);
__storeI64($l0 + 8, $l8);
$l2 = ($l1 + (__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 48, $l24);
__storeF64($l2 + 40, $l5);
__storeF64($l2 + 32, $l23);
__storeF64($l2 + 24, $l5);
__storeF64($l2 + 16, $l6);
__storeF64($l2 + 8, $l16);
__storeI328($l2, 2);
} while (false);
$l16 = $l6 + $l4;
$l4 = $l16 - $l21;
do {
$t52 = __ltu64($l8, $l9);
if ($t52) { break 1; }
F68::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l8, $l9, 56, 480244719);
$t53 = __loadI32($l3 + 176);
$l1 = $t53;
$t54 = __loadI64($l3 + 184);
$l9 = $t54;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l1);
} while (false);
$l2 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 16, $l4);
__storeF64($l2 + 8, $l5);
__storeI328($l2, 1);
$l10 = __add64($l8, 1);
$t55 = __loadI64($l0 + 16);
$l9 = $t55;
$t56 = __loadI32($l0);
$l1 = $t56;
do {
do {
$t57 = ($l14 > (0.0));
if ($t57) { break 1; }
$t58 = ($l21 > (0.0));
if ($t58) { break 1; }
$l8 = $l10;
break 2;
} while (false);
$l4 = $l5 - $l14;
$l14 = $l5 - ($l14 * (0.4477152502));
$l21 = $l16 - ($l21 * (0.4477152502));
do {
$t59 = __ltu64($l10, $l9);
if ($t59) { break 1; }
F68::run(($l3 + 160) & 0xFFFFFFFF, $l1, $l10, $l9, 56, 480244719);
$t60 = __loadI32($l3 + 160);
$l1 = $t60;
$t61 = __loadI64($l3 + 168);
$l9 = $t61;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l1);
} while (false);
$l8 = __add64($l8, 2);
__storeI64($l0 + 8, $l8);
$l2 = ($l1 + (__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 48, $l16);
__storeF64($l2 + 40, $l4);
__storeF64($l2 + 32, $l16);
__storeF64($l2 + 24, $l14);
__storeF64($l2 + 16, $l21);
__storeF64($l2 + 8, $l5);
__storeI328($l2, 2);
} while (false);
$l2 = (int)(($l11 < (0.0)));
$l5 = $l11;
$l20 = (int)(($l17 < (0.0)));
$l14 = $l17;
$l21 = $l7 + $l12;
do {
$t62 = __ltu64($l8, $l9);
if ($t62) { break 1; }
F68::run(($l3 + 144) & 0xFFFFFFFF, $l1, $l8, $l9, 56, 480244719);
$t63 = __loadI32($l3 + 144);
$l1 = $t63;
$t64 = __loadI64($l3 + 152);
$l9 = $t64;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l1);
} while (false);
$l4 = ($l2) ? $l12 : $l5;
$l5 = ($l20) ? $l18 : $l14;
$l2 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 16, $l16);
__storeF64($l2 + 8, $l21);
__storeI328($l2, 1);
$l25 = __add64($l8, 1);
$t65 = __loadI64($l0 + 16);
$l10 = $t65;
$t66 = __loadI32($l0);
$l1 = $t66;
do {
do {
$t67 = ($l12 > (0.0));
if ($t67) { break 1; }
$t68 = ($l4 > (0.0));
if ($t68) { break 1; }
$l9 = $l25;
break 2;
} while (false);
$l14 = $l16 - $l4;
$l4 = $l16 - ($l4 * (0.4477152502));
$l12 = $l7 + ($l12 * (0.4477152502));
do {
$t69 = __ltu64($l25, $l10);
if ($t69) { break 1; }
F68::run(($l3 + 128) & 0xFFFFFFFF, $l1, $l25, $l10, 56, 480244719);
$t70 = __loadI32($l3 + 128);
$l1 = $t70;
$t71 = __loadI64($l3 + 136);
$l10 = $t71;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l1);
} while (false);
$l9 = __add64($l8, 2);
__storeI64($l0 + 8, $l9);
$l2 = ($l1 + (__mul32((($l25 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 48, $l14);
__storeF64($l2 + 40, $l7);
__storeF64($l2 + 32, $l4);
__storeF64($l2 + 24, $l7);
__storeF64($l2 + 16, $l16);
__storeF64($l2 + 8, $l12);
__storeI328($l2, 2);
} while (false);
$l16 = $l6 + $l5;
do {
$t72 = __ltu64($l9, $l10);
if ($t72) { break 1; }
F68::run(($l3 + 112) & 0xFFFFFFFF, $l1, $l9, $l10, 56, 480244719);
$t73 = __loadI32($l3 + 112);
$l1 = $t73;
$t74 = __loadI64($l3 + 120);
$l8 = $t74;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l8);
__storeI32($l0, $l1);
} while (false);
$l2 = ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 16, $l16);
__storeF64($l2 + 8, $l7);
__storeI328($l2, 1);
$l8 = __add64($l9, 1);
$t75 = __loadI64($l0 + 16);
$l10 = $t75;
$t76 = __loadI32($l0);
$l1 = $t76;
do {
do {
$t77 = ($l18 > (0.0));
if ($t77) { break 1; }
$t78 = (((int)(($l5 > (0.0)))) === 0);
if ($t78) { break 2; }
} while (false);
$l16 = $l7 + ($l18 * (0.4477152502));
$l5 = $l6 + ($l5 * (0.4477152502));
do {
$t79 = __ltu64($l8, $l10);
if ($t79) { break 1; }
F68::run(($l3 + 96) & 0xFFFFFFFF, $l1, $l8, $l10, 56, 480244719);
$t80 = __loadI32($l3 + 96);
$l1 = $t80;
$t81 = __loadI64($l3 + 104);
$l10 = $t81;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l1);
} while (false);
$l2 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeF64($l2 + 48, $l6);
__storeF64($l2 + 40, $l19);
__storeF64($l2 + 32, $l6);
__storeF64($l2 + 24, $l16);
__storeF64($l2 + 16, $l5);
__storeF64($l2 + 8, $l7);
__storeI328($l2, 2);
$l8 = __add64($l9, 2);
} while (false);
do {
$t82 = __ltu64($l8, $l10);
if ($t82) { break 1; }
F68::run(($l3 + 80) & 0xFFFFFFFF, $l1, $l8, $l10, 56, 480244719);
$t83 = __loadI32($l3 + 80);
$l1 = $t83;
$t84 = __loadI64($l3 + 88);
$l9 = $t84;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l9);
__storeI32($l0, $l1);
} while (false);
__storeI328((($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF), 3);
__storeI64($l0 + 8, __add64($l8, 1));
} while (false);
$__bloodpdfEngineG0 = ($l3 + 240) & 0xFFFFFFFF;
}
}
