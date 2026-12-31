<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1246 {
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
$l35 = 0;
$l9 = ($__bloodpdfEngineG0 - 912) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
$l11 = 0;
do {
$t0 = __loadI64($l1 + 8);
$l12 = $t0;
$t1 = ($l12 === 0);
if ($t1) { break 1; }
F138::run(($l9 + 64) & 0xFFFFFFFF, 0, 0, 0, 104, $l12, 0, 3138759363);
$t2 = __loadI32($l9 + 64);
$l10 = $t2;
$t3 = __loadI64($l9 + 80);
$l11 = $t3;
} while (false);
$l13 = ((($l9 + 88) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l14 = ((($l9 + 88) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l15 = ((($l9 + 368) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l16 = ((($l9 + 368) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF;
$l17 = ($l8 + 1) & 0xFFFFFFFF;
$l18 = (int)(($l17 === 0));
$l19 = ((($l9 + 704) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l20 = ((($l9 + 544) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l21 = ((($l9 + 808) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l22 = ($l9 + 272) & 0xFFFFFFFF;
$l23 = (($l9 + 600) & 0xFFFFFFFF) | 1;
$t4 = __loadI64($l1 + 16);
$l24 = $t4;
$t5 = __loadI32($l1);
$l25 = $t5;
$l26 = (int)(($l17 > 127));
$l27 = 0;
$l28 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l25 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t6 = __loadI64($l7 + 8);
$l29 = $t6;
$l8 = __mul32((($l29 & 0xFFFFFFFF)), 176);
$t7 = __loadI64($l7 + 16);
$l30 = $t7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t8 = ($l12 === $l27);
if ($t8) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 704) & 0xFFFFFFFF, $l1, 104);
do {
$t9 = ($l24 !== 0);
if ($t9) { break 1; }
F140::run(($l9 + 704) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 808) & 0xFFFFFFFF, ($l9 + 704) & 0xFFFFFFFF, 104);
$t10 = __loadI64($l2 + 264);
$t11 = __loadI32($l9 + 892);
$l31 = $t11;
$t12 = !__ltu64($l31, $t10);
if ($t12) { break 2; }
$l27 = __add64($l27, 1);
$t13 = __loadI32($l2 + 256);
$l32 = $t13;
$t14 = __loadI328U($l9 + 806);
$l33 = (($t14 + 4294967295) & 0xFFFFFFFF) & 255;
$t15 = ($l33 >= 13);
if ($t15) { break 3; }
$t16 = (((6151 >> ($l33 & 31)) & 1) === 0);
if ($t16) { break 3; }
break 4;
} while (false);
$t17 = __loadI64(0 + 437080);
$l27 = $t17;
$l29 = $l27 & 4294967295;
__storeI64(0 + 437080, ((($l29 === 4294967295)) ? 4294967295 : (__add64($l29, 1))) | ($l27 & -4294967296));
F142::run($l25, ($l25) ? ((($l24 === 0)) ? $l12 : 0) : $l12, $l24);
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l28);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
__storeI6432(0 + 437080, $l27);
$__bloodpdfEngineG0 = ($l9 + 912) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1569379681, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l33 = ($l32 + (__mul32($l31, 2936))) & 0xFFFFFFFF;
$t18 = __loadI328U($l33 + 2851);
$l32 = $t18;
$t19 = ($l32 > 9);
if ($t19) { break 1; }
$t20 = ((1 << ($l32 & 31)) & 0xFFFFFFFF) & 684;
if ($t20) { break 2; }
} while (false);
$l1 = 2294967296;
do {
$t21 = __loadI32($l9 + 900);
$l8 = $t21;
$t22 = ($l8 === 4294967295);
if ($t22) { break 1; }
$t23 = !__ltu64($l8, $l5);
if ($t23) { break 1; }
$t24 = __loadI32((($l4 + (__mul32($l8, 672))) & 0xFFFFFFFF) + 640);
$l1 = $t24;
} while (false);
do {
$t25 = F794::run($l33, $l1);
$t26 = $t25 & 1;
if ($t26) { break 1; }
$t27 = $l18;
if ($t27) { break 4; }
$t28 = $l26;
if ($t28) { break 1; }
F1239::run(($l9 + 600) & 0xFFFFFFFF, ($l9 + 704) & 0xFFFFFFFF, $l33, $l3, $l4, $l5);
$t29 = __loadI328U($l9 + 600);
$l1 = $t29;
__copy($__bloodpdfEngineM, ($l9 + 265) & 0xFFFFFFFF, $l23, 103);
do {
$t30 = ($l1 !== 1);
if ($t30) { break 1; }
$t31 = __loadI32($l6);
$l8 = $t31;
do {
$t32 = __loadI64($l6 + 8);
$l34 = $t32;
$t33 = __loadI64($l6 + 16);
$l35 = $t33;
$t34 = __ltu64($l34, $l35);
if ($t34) { break 1; }
F180::run(($l9 + 48) & 0xFFFFFFFF, $l8, $l34, $l35, 96, 3138759363);
$t35 = __loadI32($l9 + 48);
$l8 = $t35;
$t36 = __loadI64($l9 + 56);
$l35 = $t36;
__storeI64($l6, 0);
__storeI64($l6 + 16, $l35);
__storeI32($l6, $l8);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + (__mul32((($l34 & 0xFFFFFFFF)), 96))) & 0xFFFFFFFF, $l22, 96);
__storeI64($l6 + 8, __add64($l34, 1));
} while (false);
do {
$t37 = __loadI3216U($l9 + 908);
$l8 = $t37;
$t38 = ($l8 === 0);
if ($t38) { break 1; }
__storeI64($l20, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20 + 16, 0);
$t39 = __loadI64($l9 + 704);
__storeI64($l9 + 544, $t39);
$t40 = __loadI64($l9 + 712);
__storeI64($l9 + 552, $t40);
$t41 = __loadI64($l9 + 720);
__storeI64($l9 + 560, $t41);
$t42 = __loadI64($l9 + 728);
__storeI64($l9 + 568, $t42);
__storeI3216($l9 + 908, 0);
$t43 = __loadI32($l9 + 896);
$l32 = $t43;
$t44 = __loadI32($l9 + 904);
$l33 = $t44;
__fill($__bloodpdfEngineM, $l14, 0, 48);
$t45 = __loadI64($l6 + 16);
__storeI64($l13 + 16, $t45);
$t46 = __loadI64($l6 + 8);
__storeI64($l13 + 8, $t46);
$t47 = __loadI64($l6);
__storeI64($l13, $t47);
F1247::run($l13);
__copy($__bloodpdfEngineM, ($l9 + 88) & 0xFFFFFFFF, ($l9 + 544) & 0xFFFFFFFF, 56);
__storeI3216($l9 + 190, 8195);
__storeI3216($l9 + 188, $l8);
__storeI32($l9 + 184, $l33);
__storeI32($l9 + 180, 4294967295);
__storeI32($l9 + 176, $l32);
__storeI32($l9 + 172, $l31);
__storeI32($l9 + 168, 0);
__storeI64($l9 + 160, -4167731427214848790);
__storeI64($l9 + 152, 0);
__storeI64($l9 + 144, -4167731427214848790);
$t48 = __loadI32($l7);
$l8 = $t48;
do {
$t49 = __ltu64($l29, $l30);
if ($t49) { break 1; }
F68::run(($l9 + 32) & 0xFFFFFFFF, $l8, $l29, $l30, 176, 3138759363);
$t50 = __loadI32($l9 + 32);
$l8 = $t50;
$t51 = __loadI64($l9 + 40);
$l30 = $t51;
__storeI64($l7, 0);
__storeI64($l7 + 16, $l30);
__storeI32($l7, $l8);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + (__mul32((($l29 & 0xFFFFFFFF)), 176))) & 0xFFFFFFFF, ($l9 + 88) & 0xFFFFFFFF, 176);
__storeI64($l7 + 8, __add64($l29, 1));
} while (false);
do {
$t52 = __loadI64($l9 + 848);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
F1246::run($l21, $l19, $l2, $l3, $l4, $l5, $l6, $l7, $l17);
F142::run(0, 0, 0);
} while (false);
$t54 = ($l1 !== 1);
if ($t54) { break 1; }
$t55 = __loadI64($l6 + 8);
$l29 = $t55;
$t56 = ($l29 === 0);
if ($t56) { break 1; }
__storeI64($l6 + 8, __add64($l29, -1));
} while (false);
do {
$t57 = __ltu64($l28, $l11);
if ($t57) { break 1; }
$t58 = ($l28 === -1);
if ($t58) { break 6; }
F68::run(($l9 + 16) & 0xFFFFFFFF, $l10, $l28, $l11, 104, 3138759363);
$t59 = __loadI32($l9 + 16);
$l10 = $t59;
$t60 = __loadI64($l9 + 24);
$l11 = $t60;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + (__mul32((($l28 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l9 + 808) & 0xFFFFFFFF, 104);
$l28 = __add64($l28, 1);
continue 4;
} while (false);
__fill($__bloodpdfEngineM, $l16, 0, 48);
__copy($__bloodpdfEngineM, ($l9 + 368) & 0xFFFFFFFF, ($l9 + 704) & 0xFFFFFFFF, 104);
$t61 = __loadI64($l6 + 16);
__storeI64($l15 + 16, $t61);
$t62 = __loadI64($l6 + 8);
__storeI64($l15 + 8, $t62);
$t63 = __loadI64($l6);
__storeI64($l15, $t63);
F1247::run($l15);
$t64 = __loadI32($l7);
$l31 = $t64;
do {
$t65 = __ltu64($l29, $l30);
if ($t65) { break 1; }
F68::run($l9, $l31, $l29, $l30, 176, 3138759363);
$t66 = __loadI32($l9);
$l31 = $t66;
$t67 = __loadI64($l9 + 8);
$l30 = $t67;
__storeI64($l7, 0);
__storeI64($l7 + 16, $l30);
__storeI32($l7, $l31);
} while (false);
__copy($__bloodpdfEngineM, ($l31 + $l8) & 0xFFFFFFFF, ($l9 + 368) & 0xFFFFFFFF, 176);
$l29 = __add64($l29, 1);
__storeI64($l7 + 8, $l29);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l8 = ($l8 + 176) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F38::run(1569379681, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1569379681, 133);
throw new \RuntimeException('wasm trap: unreachable');
}
}
