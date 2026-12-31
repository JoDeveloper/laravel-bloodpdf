<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1838 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l6 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadF64($l3 + 16);
$l7 = $t0;
$t1 = ($l7 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l3 + 24);
$l8 = $t2;
$t3 = ($l8 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadI32($l0);
$l9 = $t4;
do {
$t5 = __loadI64($l0 + 8);
$l10 = $t5;
$t6 = __loadI64($l0 + 16);
$l11 = $t6;
$t7 = __ltu64($l10, $l11);
if ($t7) { break 1; }
F68::run(($l6 + 56) & 0xFFFFFFFF, $l9, $l10, $l11, 584, 1293081915);
$t8 = __loadI32($l6 + 56);
$l9 = $t8;
$t9 = __loadI64($l6 + 64);
$l11 = $t9;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l9);
} while (false);
__storeI328((($l9 + (__mul32((($l10 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
do {
$l12 = __add64($l10, 1);
$t10 = __ltu64($l12, $l11);
if ($t10) { break 1; }
F68::run(($l6 + 40) & 0xFFFFFFFF, $l9, $l12, $l11, 584, 1293081915);
$t11 = __loadI32($l6 + 40);
$l9 = $t11;
$t12 = __loadI64($l6 + 48);
$l11 = $t12;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l9);
} while (false);
$l9 = ($l9 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l9, 12);
$t13 = __loadI64($l3);
__storeI64($l9 + 8, $t13);
$t14 = __loadI64($l3 + 8);
__storeI64($l9 + 16, $t14);
$t15 = __loadI64($l3 + 16);
__storeI64($l9 + 24, $t15);
$t16 = __loadI64($l3 + 24);
__storeI64($l9 + 32, $t16);
__copy($__bloodpdfEngineM, ($l9 + 40) & 0xFFFFFFFF, $l4, 64);
__storeI64($l0 + 8, __add64($l10, 2));
$l13 = ($l5 + 2848) & 0xFFFFFFFF;
$l14 = ($l5 + 1104) & 0xFFFFFFFF;
$l15 = ($l5 + 952) & 0xFFFFFFFF;
$t17 = __loadF64($l3 + 8);
$l16 = $t17;
$l17 = $l16 + (0.01);
$t18 = __loadF64($l3);
$l18 = $t18;
$l19 = $l18 + (0.01);
$l20 = ($l8 + $l16) + (-0.01);
$l21 = ($l7 + $l18) + (-0.01);
$l22 = ($l6 + 128) & 0xFFFFFFFF;
$t19 = __loadF64($l2 + 8);
$l23 = $t19;
$t20 = __loadF64($l2);
$l24 = $t20;
$t21 = __loadF64($l2 + 24);
$l25 = $t21;
$t22 = __loadF64($l2 + 16);
$l26 = $t22;
$t23 = __loadI64($l1 + 224);
$l11 = $t23;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t24 = ($l10 === $l11);
if ($t24) { break 1; }
$l27 = $l10 ^ -1;
$l12 = __add64($l10, 1);
$l10 = $l12;
$t25 = __loadI64($l1 + 200);
$t26 = __loadI32($l1 + 216);
$l27 = __add64($l11, $l27);
$t27 = __loadI32((($t26 + (((($l27 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t27;
$t28 = !__ltu64($l3, $t25);
if ($t28) { continue 4; }
$l10 = $l12;
$t29 = __loadI32($l1 + 192);
$l9 = ($t29 + (__mul32($l3, 48))) & 0xFFFFFFFF;
$t30 = __loadF64($l9 + 24);
$l7 = $t30;
$t31 = ($l7 <= (0.0));
if ($t31) { continue 4; }
$l10 = $l12;
$t32 = __loadF64($l9 + 32);
$l8 = $t32;
$t33 = ($l8 <= (0.0));
if ($t33) { continue 4; }
do {
do {
$t34 = ($l27 === 0);
if ($t34) { break 1; }
$l10 = __add64($l27, -1);
$t35 = __loadI64($l5 + 2432);
$t36 = !__ltu64($l10, $t35);
if ($t36) { break 4; }
$t37 = __loadI32($l5 + 2424);
$l3 = ($t37 + (__mul32((($l10 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 152) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l6 + 104) & 0xFFFFFFFF, ($l3 + 360) & 0xFFFFFFFF, 48);
$l3 = ($l3 + 432) & 0xFFFFFFFF;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 152) & 0xFFFFFFFF, $l15, 56);
__copy($__bloodpdfEngineM, ($l6 + 104) & 0xFFFFFFFF, $l14, 48);
$l3 = $l13;
} while (false);
$t38 = __loadI3216U($l3);
__storeI3216($l6 + 100, $t38);
$t39 = __loadI328U((($l3 + 2) & 0xFFFFFFFF));
__storeI328($l6 + 102, $t39);
F1970::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 100) & 0xFFFFFFFF, ($l6 + 152) & 0xFFFFFFFF, $l26, $l25, $l7, $l8);
$t40 = __loadF64($l6 + 32);
$l28 = $t40;
$t41 = __loadF64($l6 + 24);
$l29 = $t41;
F1968::run(($l6 + 72) & 0xFFFFFFFF, ($l6 + 100) & 0xFFFFFFFF);
$t42 = __loadI328U($l6 + 73);
$l3 = $t42;
$t43 = __loadI328U($l6 + 72);
F1969::run(($l6 + 72) & 0xFFFFFFFF, $t43, $l24, $l26, $l18, $l29, ($l6 + 104) & 0xFFFFFFFF);
$t44 = __loadI328U($l6 + 88);
$l4 = $t44;
$t45 = __loadF64($l6 + 80);
$l30 = $t45;
$t46 = __loadF64($l6 + 72);
$l31 = $t46;
F1969::run(($l6 + 72) & 0xFFFFFFFF, $l3, $l23, $l25, $l16, $l28, $l22);
$l10 = $l12;
$t47 = (($l29 + $l31) <= $l19);
if ($t47) { continue 4; }
$l10 = $l12;
$t48 = __loadF64($l6 + 72);
$l8 = $t48;
$t49 = (($l28 + $l8) <= $l17);
if ($t49) { continue 4; }
$l10 = $l12;
$t50 = ($l31 >= $l21);
if ($t50) { continue 4; }
$t51 = __loadF64($l6 + 80);
$l32 = $t51;
$l3 = 0;
$l4 = $l4 & 1;
$t52 = __loadI328U($l6 + 88);
$l33 = $t52 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = (((int)(($l8 < $l20))) === 0);
if ($t53) { break 4; }
$t54 = ($l3 > 255);
if ($t54) { break 4; }
$l7 = $l31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = (((int)(($l7 < $l21))) === 0);
if ($t55) { break 2; }
$t56 = ($l3 > 255);
if ($t56) { break 2; }
F1974::run($l0, $l9, $l2, $l7, $l8, $l29, $l28);
do {
$t57 = ($l4 === 0);
if ($t57) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = $l30 + $l7;
continue 2;
} while (false);
break;
}
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$t58 = ($l33 === 0);
if ($t58) { break 4; }
$l8 = $l32 + $l8;
continue 1;
}
} while (false);
$t59 = __loadI32($l0);
$l3 = $t59;
do {
$t60 = __loadI64($l0 + 8);
$l10 = $t60;
$t61 = __loadI64($l0 + 16);
$l11 = $t61;
$t62 = __ltu64($l10, $l11);
if ($t62) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l3, $l10, $l11, 584, 1293081915);
$t63 = __loadI32($l6 + 8);
$l3 = $t63;
$t64 = __loadI64($l6 + 16);
$l11 = $t64;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l11);
__storeI32($l0, $l3);
} while (false);
__storeI64($l0 + 8, __add64($l10, 1));
__storeI328((($l3 + (__mul32((($l10 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
break 4;
} while (false);
F41::run(646540957, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l12;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 208) & 0xFFFFFFFF;
}
}
