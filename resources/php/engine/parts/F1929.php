<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1929 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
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
$l5 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l1 + 1360) & 0xFFFFFFFF;
$l7 = ((($l5 + 176) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l8 = 0;
$l9 = 4;
$l10 = 0;
$l11 = 309776;
$l12 = (($l5 + 352) & 0xFFFFFFFF);
$l13 = (($l5 + 376) & 0xFFFFFFFF);
$l14 = (($l5 + 304) & 0xFFFFFFFF);
$l15 = (($l5 + 328) & 0xFFFFFFFF);
$l16 = (($l5 + 256) & 0xFFFFFFFF);
$l17 = (($l5 + 280) & 0xFFFFFFFF);
$l18 = 0;
$l19 = 0;
$l20 = 309776;
$l21 = 0;
$l22 = 0;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
do {
do {
do {
$t1 = __loadI328U($l2);
$t2 = $t1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 10; } elseif ($t2 === 2) { break 10; } elseif ($t2 === 3) { break 3; } elseif ($t2 === 4) { break 10; } elseif ($t2 === 5) { break 2; } else { break 10; }
} while (false);
$l24 = ($l2 + 8) & 0xFFFFFFFF;
$t3 = __loadI32($l24);
$t4 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l25 = $t4;
$t5 = $l24;
$l24 = (int)(($l25 < -6917529027641081856));
$l26 = ($l24) ? $t5 : $t3;
$t6 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l25 = ($l24) ? ((__shru64($l25, 56)) & 31) : $t6;
$t7 = $l8 & 1;
if ($t7) { break 5; }
$l8 = 0;
$t8 = (((int)(($l25 === 0))) === 0);
if ($t8) { break 6; }
break 9;
} while (false);
$l24 = ($l2 + 8) & 0xFFFFFFFF;
$t9 = __loadI328U((($l2 + 32) & 0xFFFFFFFF));
$l26 = $t9;
$l8 = $l8 & 1;
$t10 = ($l8 === 0);
if ($t10) { break 6; }
break 7;
} while (false);
F157::run(($l5 + 176) & 0xFFFFFFFF, $l6, $l4, ($l2 + 8) & 0xFFFFFFFF);
$t11 = __loadI328U($l5 + 176);
$t12 = $t11;
if ($t12) { break 2; }
break 7;
} while (false);
__storeI64($l0 + 48, $l19);
__storeI64($l0 + 40, $l10);
__storeI32($l0 + 36, $l18);
__storeI32($l0 + 32, $l11);
__storeI64($l0 + 24, $l23);
__storeI64($l0 + 16, $l22);
__storeI32($l0 + 12, $l21);
__storeI32($l0 + 8, $l20);
__storeI328($l0 + 1, $l9);
__storeI328($l0, $l8 & 1);
$__bloodpdfEngineG0 = ($l5 + 400) & 0xFFFFFFFF;
return;
} while (false);
$t13 = __loadI64($l7 + 16);
$l25 = $t13;
__storeI64($l5 + 224, $l25);
$t14 = __loadI64($l7 + 8);
$l27 = $t14;
__storeI64($l5 + 216, $l27);
$t15 = __loadI64($l7);
$l28 = $t15;
__storeI64($l5 + 208, $l28);
$l24 = (int)(($l25 < -6917529027641081856));
$l25 = ($l24) ? ((__shru64($l25, 56)) & 31) : $l27;
$l24 = ($l24) ? (($l5 + 208) & 0xFFFFFFFF) : (($l28 & 0xFFFFFFFF));
do {
do {
do {
$t16 = $l8 & 1;
if ($t16) { break 1; }
$t17 = (((int)(($l25 === 0))) === 0);
if ($t17) { break 2; }
break 3;
} while (false);
do {
$t18 = ($l25 === 0);
if ($t18) { break 1; }
do {
$t19 = ($l11 === 0);
if ($t19) { break 1; }
$t20 = ($l19 < 1);
if ($t20) { break 1; }
$t21 = __ltu64($l19, $l10);
if ($t21) { break 1; }
$t22 = __ltu64((__sub64($l19, $l10)), $l25);
if ($t22) { break 1; }
do {
$l8 = ($l25 & 0xFFFFFFFF);
$t23 = ($l8 === 0);
if ($t23) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l24, $l8);
} while (false);
$l10 = __add64($l25, $l10);
break 2;
} while (false);
__storeI64($l5 + 272, $l19);
__storeI64($l5 + 264, $l10);
__storeI32($l5 + 260, $l18);
__storeI32($l5 + 256, $l11);
F265::run(($l5 + 128) & 0xFFFFFFFF, $l16, $l24, $l25, 1581813555);
$t24 = __loadI64($l5 + 144);
$l19 = $t24;
$t25 = __loadI64($l5 + 136);
$l10 = $t25;
$t26 = __loadI32($l5 + 132);
$l18 = $t26;
$t27 = __loadI32($l5 + 128);
$l11 = $t27;
} while (false);
$l8 = 1;
$t28 = __loadI64($l5 + 224);
$t29 = ($t28 < 1);
if ($t29) { break 7; }
F61::run(($l5 + 208) & 0xFFFFFFFF);
break 7;
} while (false);
do {
$t30 = ($l20 === 0);
if ($t30) { break 1; }
$t31 = ($l23 < 1);
if ($t31) { break 1; }
$t32 = __ltu64($l23, $l22);
if ($t32) { break 1; }
$t33 = __ltu64((__sub64($l23, $l22)), $l25);
if ($t33) { break 1; }
do {
$l8 = ($l25 & 0xFFFFFFFF);
$t34 = ($l8 === 0);
if ($t34) { break 1; }
__copy($__bloodpdfEngineM, ($l20 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l24, $l8);
} while (false);
$l22 = __add64($l25, $l22);
break 2;
} while (false);
__storeI64($l5 + 296, $l23);
__storeI64($l5 + 288, $l22);
__storeI32($l5 + 284, $l21);
__storeI32($l5 + 280, $l20);
F265::run(($l5 + 152) & 0xFFFFFFFF, $l17, $l24, $l25, 1581813555);
$t35 = __loadI64($l5 + 168);
$l23 = $t35;
$t36 = __loadI64($l5 + 160);
$l22 = $t36;
$t37 = __loadI32($l5 + 156);
$l21 = $t37;
$t38 = __loadI32($l5 + 152);
$l20 = $t38;
} while (false);
$l8 = 0;
$t39 = __loadI64($l5 + 224);
$t40 = ($t39 < 1);
if ($t40) { break 5; }
F61::run(($l5 + 208) & 0xFFFFFFFF);
break 5;
} while (false);
$l8 = 1;
$t41 = ($l25 === 0);
if ($t41) { break 4; }
do {
$t42 = ($l11 === 0);
if ($t42) { break 1; }
$t43 = ($l19 < 1);
if ($t43) { break 1; }
$t44 = __ltu64($l19, $l10);
if ($t44) { break 1; }
$t45 = __ltu64((__sub64($l19, $l10)), $l25);
if ($t45) { break 1; }
do {
$l24 = ($l25 & 0xFFFFFFFF);
$t46 = ($l24 === 0);
if ($t46) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l26, $l24);
} while (false);
$l10 = __add64($l25, $l10);
break 5;
} while (false);
__storeI64($l5 + 320, $l19);
__storeI64($l5 + 312, $l10);
__storeI32($l5 + 308, $l18);
__storeI32($l5 + 304, $l11);
F265::run(($l5 + 80) & 0xFFFFFFFF, $l14, $l26, $l25, 1581813555);
$t47 = __loadI64($l5 + 96);
$l19 = $t47;
$t48 = __loadI64($l5 + 88);
$l10 = $t48;
$t49 = __loadI32($l5 + 84);
$l18 = $t49;
$t50 = __loadI32($l5 + 80);
$l11 = $t50;
break 4;
} while (false);
do {
$t51 = ($l20 === 0);
if ($t51) { break 1; }
$t52 = ($l23 < 1);
if ($t52) { break 1; }
$t53 = __ltu64($l23, $l22);
if ($t53) { break 1; }
$t54 = __ltu64((__sub64($l23, $l22)), $l25);
if ($t54) { break 1; }
do {
$l24 = ($l25 & 0xFFFFFFFF);
$t55 = ($l24 === 0);
if ($t55) { break 1; }
__copy($__bloodpdfEngineM, ($l20 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l26, $l24);
} while (false);
$l22 = __add64($l25, $l22);
break 4;
} while (false);
__storeI64($l5 + 344, $l23);
__storeI64($l5 + 336, $l22);
__storeI32($l5 + 332, $l21);
__storeI32($l5 + 328, $l20);
F265::run(($l5 + 104) & 0xFFFFFFFF, $l15, $l26, $l25, 1581813555);
$t56 = __loadI64($l5 + 120);
$l23 = $t56;
$t57 = __loadI64($l5 + 112);
$l22 = $t57;
$t58 = __loadI32($l5 + 108);
$l21 = $t58;
$t59 = __loadI32($l5 + 104);
$l20 = $t59;
break 3;
} while (false);
$t60 = __loadI64((($l2 + 24) & 0xFFFFFFFF));
$l25 = $t60;
$t61 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l29 = (int)(($l25 < -6917529027641081856));
$t62 = ((($l29) ? ((__shru64($l25, 56)) & 31) : $t61) !== 8);
if ($t62) { break 1; }
$t63 = __loadI32($l24);
$t64 = __loadI64((($l29) ? $l24 : $t63));
$t65 = ($t64 !== 7310590615319703398);
if ($t65) { break 1; }
$l8 = 1;
$l9 = $l26;
break 2;
} while (false);
$t66 = F1104::run($l1, $l24);
F764::run(($l5 + 56) & 0xFFFFFFFF, $l26, $t66);
$t67 = __loadI64($l5 + 72);
$l25 = $t67;
__storeI64($l5 + 248, $l25);
$t68 = __loadI64($l5 + 64);
$l27 = $t68;
__storeI64($l5 + 240, $l27);
$t69 = __loadI32($l5 + 60);
__storeI32($l5 + 236, $t69);
$t70 = __loadI32($l5 + 56);
$l24 = $t70;
__storeI32($l5 + 232, $l24);
$l26 = (int)(($l25 < -6917529027641081856));
$l25 = ($l26) ? ((__shru64($l25, 56)) & 31) : $l27;
$l24 = ($l26) ? (($l5 + 232) & 0xFFFFFFFF) : $l24;
do {
$t71 = ($l8 === 0);
if ($t71) { break 1; }
do {
$t72 = ($l25 === 0);
if ($t72) { break 1; }
do {
$t73 = ($l11 === 0);
if ($t73) { break 1; }
$t74 = ($l19 < 1);
if ($t74) { break 1; }
$t75 = __ltu64($l19, $l10);
if ($t75) { break 1; }
$t76 = __ltu64((__sub64($l19, $l10)), $l25);
if ($t76) { break 1; }
do {
$l8 = ($l25 & 0xFFFFFFFF);
$t77 = ($l8 === 0);
if ($t77) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l24, $l8);
} while (false);
$l10 = __add64($l25, $l10);
break 2;
} while (false);
__storeI64($l5 + 368, $l19);
__storeI64($l5 + 360, $l10);
__storeI32($l5 + 356, $l18);
__storeI32($l5 + 352, $l11);
F265::run(($l5 + 8) & 0xFFFFFFFF, $l12, $l24, $l25, 1581813555);
$t78 = __loadI64($l5 + 24);
$l19 = $t78;
$t79 = __loadI64($l5 + 16);
$l10 = $t79;
$t80 = __loadI32($l5 + 12);
$l18 = $t80;
$t81 = __loadI32($l5 + 8);
$l11 = $t81;
} while (false);
$l8 = 1;
$t82 = __loadI64($l5 + 248);
$t83 = ($t82 < 1);
if ($t83) { break 2; }
F61::run(($l5 + 232) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t84 = ($l25 === 0);
if ($t84) { break 1; }
do {
$t85 = ($l20 === 0);
if ($t85) { break 1; }
$t86 = ($l23 < 1);
if ($t86) { break 1; }
$t87 = __ltu64($l23, $l22);
if ($t87) { break 1; }
$t88 = __ltu64((__sub64($l23, $l22)), $l25);
if ($t88) { break 1; }
do {
$l8 = ($l25 & 0xFFFFFFFF);
$t89 = ($l8 === 0);
if ($t89) { break 1; }
__copy($__bloodpdfEngineM, ($l20 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l24, $l8);
} while (false);
$l22 = __add64($l25, $l22);
break 2;
} while (false);
__storeI64($l5 + 392, $l23);
__storeI64($l5 + 384, $l22);
__storeI32($l5 + 380, $l21);
__storeI32($l5 + 376, $l20);
F265::run(($l5 + 32) & 0xFFFFFFFF, $l13, $l24, $l25, 1581813555);
$t90 = __loadI64($l5 + 48);
$l23 = $t90;
$t91 = __loadI64($l5 + 40);
$l22 = $t91;
$t92 = __loadI32($l5 + 36);
$l21 = $t92;
$t93 = __loadI32($l5 + 32);
$l20 = $t93;
} while (false);
$l8 = 0;
$t94 = __loadI64($l5 + 248);
$t95 = ($t94 < 1);
if ($t95) { break 1; }
F61::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 112) & 0xFFFFFFFF;
continue 1;
}
}
}
