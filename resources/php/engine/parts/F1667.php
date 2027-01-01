<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1667 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 832) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__fill($__bloodpdfEngineM, ($l12 + 528) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l12 + 256) & 0xFFFFFFFF, 0, 48);
$l13 = 0;
$l14 = 0;
do {
$t0 = __loadI64($l1 + 8);
$l15 = $t0;
$t1 = ($l15 === 0);
if ($t1) { break 1; }
F78::run(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l15, 0, 140886807);
$t2 = __loadI32($l12 + 8);
$l13 = $t2;
$t3 = __loadI64($l12 + 24);
$l14 = $t3;
} while (false);
$l16 = ((($l12 + 32) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l17 = ((($l12 + 256) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
__storeI64($l12 + 824, $l14);
__storeI64($l12 + 816, 0);
__storeI32($l12 + 812, 0);
__storeI32($l12 + 808, $l13);
$l18 = ($l11 + 1) & 0xFFFFFFFF;
$l19 = (int)(($l18 === 0));
$l20 = ((($l12 + 600) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l21 = ($l12 + 184) & 0xFFFFFFFF;
$l22 = ($l12 + 160) & 0xFFFFFFFF;
$l23 = ((($l12 + 528) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l24 = ((($l12 + 704) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$t4 = __loadI64($l1 + 16);
$l25 = $t4;
$t5 = __loadI32($l1);
$l26 = $t5;
$l14 = 0;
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
$t6 = ($l14 === $l15);
if ($t6) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + 600) & 0xFFFFFFFF, ($l26 + (__mul32((($l14 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t7 = ($l25 !== 0);
if ($t7) { break 1; }
F332::run(($l12 + 600) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 704) & 0xFFFFFFFF, ($l12 + 600) & 0xFFFFFFFF, 104);
$l1 = 2294967296;
do {
$t8 = __loadI32($l12 + 692);
$l13 = $t8;
$t9 = ($l13 === 4294967295);
if ($t9) { break 1; }
$t10 = !__ltu64($l13, $l5);
if ($t10) { break 1; }
$t11 = __loadI32((((($l4 + (__mul32($l13, 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l1 = $t11;
} while (false);
$t12 = __loadI64($l2 + 264);
$t13 = __loadI32($l12 + 788);
$l27 = $t13;
$t14 = !__ltu64($l27, $t12);
if ($t14) { break 2; }
$l14 = __add64($l14, 1);
do {
$l28 = (int)(($l1 !== 2294967296));
$l13 = ($l28) ? $l1 : 0;
$t15 = (__s32($l13) > __s32(4294967295));
if ($t15) { break 1; }
$t16 = __loadI32($l6);
$t17 = __loadI64($l6 + 8);
$l29 = $t17;
F1676::run($l7, $l13, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1298368 : $t16, $l29);
continue 10;
} while (false);
do {
$t18 = ($l13 === 0);
if ($t18) { break 1; }
$t19 = __loadI32($l6);
$t20 = __loadI64($l6 + 8);
$l29 = $t20;
F1676::run($l10, $l13, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1298368 : $t19, $l29);
continue 10;
} while (false);
$t21 = __loadI32($l2 + 256);
$l13 = ($t21 + (__mul32($l27, 3128))) & 0xFFFFFFFF;
$t22 = F1628::run($l13, $l1);
$l27 = $t22;
$l1 = 1;
do {
$t23 = __loadI328U($l12 + 806);
$t24 = ($t23 !== 11);
if ($t24) { break 1; }
$t25 = __loadI328U($l13 + 3079);
$l1 = $l28 | ($l27 | ((int)(($t25 === 0))));
} while (false);
do {
$t26 = __loadI328U((($l13 + 3036) & 0xFFFFFFFF));
$l30 = $t26;
$t27 = (((($l30 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t27) { break 1; }
$l1 = $l1 & ((int)((($l30 & 255) === 4)));
} while (false);
do {
do {
do {
$t28 = $l28;
if ($t28) { break 1; }
$t29 = $l1 & 1;
if ($t29) { break 1; }
$t30 = $l27 & 1;
if ($t30) { break 9; }
$t31 = __loadI64($l12 + 744);
$l29 = $t31;
$t32 = __loadI328U($l13 + 3087);
$t33 = ($t32 === 0);
if ($t33) { break 3; }
$t34 = (((int)(($l29 === 0))) === 0);
if ($t34) { break 2; }
break 10;
} while (false);
$t35 = __loadI64($l12 + 744);
$t36 = ($l27 | ((int)(($t35 === 0)))) & 1;
if ($t36) { break 8; }
$t37 = $l19;
if ($t37) { break 5; }
$t38 = ($l18 > 255);
if ($t38) { break 8; }
__storeI64($l12 + 592, 0);
__storeI64($l12 + 584, 0);
__storeI64($l12 + 576, 0);
F1677::run(($l12 + 528) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, $l13, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 576) & 0xFFFFFFFF, $l10, $l11);
$t39 = __loadI64($l23);
$l29 = $t39;
__storeI64($l23, 0);
$t40 = __loadI64($l23 + 8);
$l31 = $t40;
__storeI64($l23 + 8, 0);
$t41 = __loadI64($l23 + 16);
$l32 = $t41;
__storeI64($l23 + 16, 0);
$t42 = __loadI64($l12 + 544);
__storeI64($l12 + 520, $t42);
$t43 = __loadI64($l12 + 536);
__storeI64($l12 + 512, $t43);
$t44 = __loadI64($l12 + 528);
__storeI64($l12 + 504, $t44);
__storeI64($l12 + 528, 0);
__storeI64($l12 + 536, 0);
__storeI64($l12 + 544, 0);
__storeI64($l12 + 480, $l29);
__storeI64($l12 + 488, $l31);
__storeI64($l12 + 496, $l32);
__copy($__bloodpdfEngineM, ($l12 + 32) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, 104);
$t45 = __loadI64($l6 + 16);
__storeI64($l16 + 16, $t45);
$t46 = __loadI64($l6 + 8);
__storeI64($l16 + 8, $t46);
$t47 = __loadI64($l6);
__storeI64($l16, $t47);
F1678::run($l16);
$t48 = __loadI64($l12 + 520);
__storeI64($l22 + 16, $t48);
$t49 = __loadI64($l12 + 512);
__storeI64($l22 + 8, $t49);
$t50 = __loadI64($l12 + 504);
__storeI64($l22, $t50);
$t51 = __loadI64($l12 + 480);
__storeI64($l21, $t51);
$t52 = __loadI64($l12 + 488);
__storeI64($l21 + 8, $t52);
$t53 = __loadI64($l12 + 496);
__storeI64($l21 + 16, $t53);
F1630::run($l9, ($l12 + 32) & 0xFFFFFFFF);
$t54 = __loadI64($l12 + 592);
$l31 = $t54;
$t55 = __loadI64($l12 + 584);
$l32 = $t55;
$l29 = $l32;
$t56 = __loadI32($l12 + 576);
$l13 = $t56;
$l1 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l29 === 0);
if ($t57) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 304) & 0xFFFFFFFF, $l1, 176);
F1630::run($l9, ($l12 + 304) & 0xFFFFFFFF);
$l29 = __add64($l29, -1);
$l1 = ($l1 + 176) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t58 = __loadI64(0 + 1298136);
$l29 = $t58;
$l33 = $l29 & 4294967295;
__storeI64(0 + 1298136, ((($l33 === 4294967295)) ? 4294967295 : (__add64($l33, 1))) | ($l29 & -4294967296));
F1669::run($l13, ($l13) ? ((($l31 === 0)) ? $l32 : 0) : $l32, $l31);
__storeI6432(0 + 1298136, $l29);
continue 11;
} while (false);
$t59 = $l19;
if ($t59) { break 5; }
$t60 = ($l18 > 255);
if ($t60) { break 8; }
F1677::run(($l12 + 256) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, $l13, $l2, $l3, $l4, $l5, $l6, $l7, $l9, $l10, $l11);
break 9;
} while (false);
do {
$t61 = ($l29 === 0);
if ($t61) { break 1; }
$t62 = $l19;
if ($t62) { break 6; }
$t63 = ($l18 > 255);
if ($t63) { break 1; }
$t64 = F1629::run(($l12 + 600) & 0xFFFFFFFF, $l13, $l3, $l4, $l5, $l6);
$l1 = $t64;
F1667::run($l24, $l20, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l18);
F154::run(0, 0, 0);
$t65 = (($l1 & 1) === 0);
if ($t65) { break 1; }
$t66 = __loadI64($l6 + 8);
$l29 = $t66;
$t67 = ($l29 === 0);
if ($t67) { break 1; }
__storeI64($l6 + 8, __add64($l29, -1));
} while (false);
F409::run(($l12 + 808) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF);
continue 9;
} while (false);
$t68 = __loadI64(0 + 1298136);
$l14 = $t68;
$l29 = $l14 & 4294967295;
__storeI64(0 + 1298136, ((($l29 === 4294967295)) ? 4294967295 : (__add64($l29, 1))) | ($l14 & -4294967296));
F154::run($l26, ($l26) ? ((($l25 === 0)) ? $l15 : 0) : $l15, $l25);
__storeI6432(0 + 1298136, $l14);
$t69 = __loadI64($l12 + 808);
__storeI64($l0, $t69);
$t70 = __loadI64($l12 + 816);
__storeI64($l0 + 8, $t70);
$t71 = __loadI64($l12 + 824);
__storeI64($l0 + 16, $t71);
$__bloodpdfEngineG0 = ($l12 + 832) & 0xFFFFFFFF;
return;
} while (false);
F48::run(70443403, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70443403, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70443403, 143);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(70443403, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t72 = __loadI32($l6);
$t73 = __loadI64($l6 + 8);
$l29 = $t73;
F1627::run($l9, ($l12 + 600) & 0xFFFFFFFF, (($l29 === 0)) ? 1298368 : $t72, $l29);
continue 3;
} while (false);
__fill($__bloodpdfEngineM, ($l12 + 256) & 0xFFFFFFFF, 0, 48);
} while (false);
$t74 = __loadI64($l17);
$l29 = $t74;
__storeI64($l17, 0);
$t75 = __loadI64($l17 + 8);
$l31 = $t75;
__storeI64($l17 + 8, 0);
$t76 = __loadI64($l17 + 16);
$l32 = $t76;
__storeI64($l17 + 16, 0);
$t77 = __loadI64($l12 + 272);
__storeI64($l12 + 248, $t77);
$t78 = __loadI64($l12 + 264);
__storeI64($l12 + 240, $t78);
$t79 = __loadI64($l12 + 256);
__storeI64($l12 + 232, $t79);
__storeI64($l12 + 256, 0);
__storeI64($l12 + 264, 0);
__storeI64($l12 + 272, 0);
__storeI64($l12 + 208, $l29);
__storeI64($l12 + 216, $l31);
__storeI64($l12 + 224, $l32);
__copy($__bloodpdfEngineM, ($l12 + 32) & 0xFFFFFFFF, ($l12 + 704) & 0xFFFFFFFF, 104);
$t80 = __loadI64($l6 + 16);
__storeI64($l16 + 16, $t80);
$t81 = __loadI64($l6 + 8);
__storeI64($l16 + 8, $t81);
$t82 = __loadI64($l6);
__storeI64($l16, $t82);
F1678::run($l16);
$t83 = __loadI64($l12 + 248);
__storeI64($l22 + 16, $t83);
$t84 = __loadI64($l12 + 240);
__storeI64($l22 + 8, $t84);
$t85 = __loadI64($l12 + 232);
__storeI64($l22, $t85);
$t86 = __loadI64($l12 + 208);
__storeI64($l21, $t86);
$t87 = __loadI64($l12 + 216);
__storeI64($l21 + 8, $t87);
$t88 = __loadI64($l12 + 224);
__storeI64($l21 + 16, $t88);
F1630::run($l8, ($l12 + 32) & 0xFFFFFFFF);
continue 1;
}
}
}
