<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1064 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l14 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
$t0 = __loadI64($l1 + 264);
$l15 = $l3;
$t1 = !__ltu64($l15, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l16 = ($t2 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t3 = __loadF64($l6 + 16);
$l17 = $t3;
F142::run(($l14 + 272) & 0xFFFFFFFF, $l16, $l17);
F143::run(($l14 + 240) & 0xFFFFFFFF, $l16);
F510::run(($l14 + 208) & 0xFFFFFFFF, $l16, $l17);
$t4 = __loadI64($l16 + 1440);
__storeI64($l14 + 200, $t4);
$t5 = __loadI64($l16 + 1432);
__storeI64($l14 + 192, $t5);
$t6 = __loadI64($l16 + 1424);
__storeI64($l14 + 184, $t6);
$t7 = __loadI64($l16 + 1376);
__storeI64($l14 + 160, $t7);
$t8 = __loadI64($l16 + 1384);
__storeI64($l14 + 168, $t8);
$t9 = __loadI64($l16 + 1392);
__storeI64($l14 + 176, $t9);
$t10 = __loadI64($l16 + 1352);
__storeI64($l14 + 136, $t10);
$t11 = __loadI64($l16 + 1360);
__storeI64($l14 + 144, $t11);
$t12 = __loadI64($l16 + 1368);
__storeI64($l14 + 152, $t12);
$t13 = __loadI64($l16 + 1416);
__storeI64($l14 + 128, $t13);
$t14 = __loadI64($l16 + 1408);
__storeI64($l14 + 120, $t14);
$t15 = __loadI64($l16 + 1400);
__storeI64($l14 + 112, $t15);
$t16 = __loadI328U((($l16 + 1656) & 0xFFFFFFFF));
$l18 = $t16;
$l19 = 0.0;
$t17 = __loadF64($l14 + 224);
$l20 = $t17;
$t18 = __loadI328U((($l16 + 1608) & 0xFFFFFFFF));
$l21 = $t18;
$t19 = __loadF64($l14 + 208);
$l22 = $t19;
$t20 = __loadF64($l14 + 216);
$t21 = __loadI328U((($l16 + 1632) & 0xFFFFFFFF));
$l23 = $t21;
$l24 = ($l23) ? $t20 : (0.0);
$t22 = __loadF64($l14 + 232);
$t23 = __loadI328U((($l16 + 1680) & 0xFFFFFFFF));
$l25 = $t23;
$l26 = ($l25) ? $t22 : (0.0);
$t24 = __loadF64($l14 + 288);
$l27 = $t24;
$t25 = __loadF64($l14 + 272);
$l28 = $t25;
$t26 = __loadF64($l14 + 240);
$l29 = $t26;
$t27 = __loadF64($l14 + 256);
$l30 = $t27;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
do {
$t28 = __loadI328U((($l16 + 1464) & 0xFFFFFFFF));
$t29 = $t28;
if ($t29) { break 1; }
$l32 = 0;
$l33 = 0.0;
$t30 = __loadI328U($l14 + 200);
$t31 = (($t30 & 255) === 0);
if ($t31) { break 1; }
$l32 = 0;
$l33 = 0.0;
$t32 = __loadI328U($l14 + 176);
$t33 = (($t32 & 255) === 0);
if ($t33) { break 1; }
$t34 = __loadF64($l14 + 296);
$l34 = $t34;
$t35 = __loadF64($l14 + 280);
$l35 = $t35;
$t36 = __loadF64($l14 + 264);
$l36 = $t36;
$t37 = __loadF64($l14 + 248);
$l37 = $t37;
$l33 = (($l34 + $l35) + $l36) + $l37;
$t38 = F255::run(($l14 + 184) & 0xFFFFFFFF, $l17);
$t39 = F255::run(($l14 + 160) & 0xFFFFFFFF, $l17);
$t40 = F152::run(0.0, (((($l17 - $t38) - $t39) - $l26) - $l24) - $l33);
$t41 = F513::run($l16, $t40, $l17, $l35, $l34, $l37, $l36);
$l33 = $l33 + $t41;
$l32 = 1;
} while (false);
$l20 = ($l18) ? $l20 : (0.0);
$l22 = ($l21) ? $l22 : (0.0);
do {
$t42 = __loadI328U((($l16 + 1488) & 0xFFFFFFFF));
$t43 = $t42;
if ($t43) { break 1; }
$t44 = __loadI328U($l14 + 152);
$t45 = (($t44 & 255) === 0);
if ($t45) { break 1; }
$t46 = __loadI328U($l14 + 128);
$t47 = (($t46 & 255) === 0);
if ($t47) { break 1; }
$l34 = (($l28 + $l27) + $l29) + $l30;
$t48 = __loadF64($l6 + 24);
$l19 = $t48;
$t49 = F255::run(($l14 + 136) & 0xFFFFFFFF, $l19);
$t50 = F255::run(($l14 + 112) & 0xFFFFFFFF, $l19);
$t51 = F152::run(0.0, (((($l19 - $t49) - $t50) - $l22) - $l20) - $l34);
$t52 = F1066::run($l16, $t51, $l19, $l28, $l27, $l29, $l30);
$l19 = $l34 + $t52;
$l31 = 1;
} while (false);
$t53 = __loadF64($l6 + 24);
$l27 = $t53;
F1067::run(($l14 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l17, $l27, $l7, $l32, $l33, $l31, $l19);
$t54 = __loadI64($l1 + 264);
$t55 = !__ltu64($l15, $t54);
if ($t55) { break 2; }
$t56 = __loadF64($l6);
$t57 = __loadF64($l14 + 24);
$t58 = __loadI32($l1 + 256);
$l16 = ($t58 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t59 = __loadI328U($l16 + 3092);
$t60 = F1068::run(($l14 + 184) & 0xFFFFFFFF, ($l14 + 160) & 0xFFFFFFFF, (int)(($l25 === 0)), (int)(($l23 === 0)), $l26, $l24, $t56, $l17, $t57, $l8, $l9, $l10, $l12, $t59);
$t61 = __loadF64($l14 + 8);
$t62 = __loadF64($l6 + 8);
$t63 = __loadF64($l14 + 32);
$t64 = __loadI328U($l16 + 3074);
$t65 = F1069::run(($l14 + 136) & 0xFFFFFFFF, ($l14 + 112) & 0xFFFFFFFF, (int)(($l21 === 0)), (int)(($l18 === 0)), $l22, $l20, $t62, $l27, $t63, $l9, $l11, $l13, $t64);
$t66 = __loadF64($l14 + 16);
F113::run($l1, ($l14 + 8) & 0xFFFFFFFF, $t60 - $t61, $t65 - $t66);
__copy($__bloodpdfEngineM, $l0, ($l14 + 8) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l14 + 304) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2058793988, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2058793988, 214);
throw new \RuntimeException('wasm trap: unreachable');
}
}
