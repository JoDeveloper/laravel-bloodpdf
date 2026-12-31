<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1252 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
$t0 = __loadI64($l2 + 264);
$l13 = $t0;
$t1 = __loadI32($l1 + 84);
$l14 = $t1;
$t2 = !__ltu64($l14, $l13);
if ($t2) { break 1; }
do {
$t3 = __loadI32($l2 + 256);
$l15 = $t3;
$l2 = ($l15 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t4 = __loadI328U((($l2 + 2843) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 1; }
do {
$t6 = __loadI328U($l2 + 2854);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = F1042::run($l8);
$l14 = $t8;
$t9 = $l11 & 1;
if ($t9) { break 1; }
$t10 = $l14 & 1;
if ($t10) { break 1; }
$l14 = ($l2 + 2520) & 0xFFFFFFFF;
$t11 = F1238::run($l14, ($l2 + 2536) & 0xFFFFFFFF, ($l2 + 2552) & 0xFFFFFFFF, ($l2 + 2568) & 0xFFFFFFFF);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$t13 = F1253::run($l14);
$t14 = (((int)(($t13 > (0.0)))) === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l1 + 40);
$t16 = ($t15 !== 1);
if ($t16) { break 1; }
$t17 = __loadI32($l1 + 32);
$l14 = $t17;
$t18 = __loadF64($l14);
$l16 = $t18;
$t19 = __loadF64($l7);
$l17 = $t19;
$t20 = ($l16 > ($l17 + (0.001)));
if ($t20) { break 1; }
$t21 = __loadF64($l14 + 8);
$l18 = $t21;
$t22 = __loadF64($l7 + 8);
$l19 = $t22;
$t23 = ($l18 > ($l19 + (0.001)));
if ($t23) { break 1; }
$t24 = __loadF64($l14 + 16);
$t25 = __loadF64($l7 + 16);
$t26 = (($l16 + $t24) < (($l17 + $t25) + (-0.001)));
if ($t26) { break 1; }
$t27 = __loadF64($l14 + 24);
$t28 = __loadF64($l7 + 24);
$t29 = (($l18 + $t27) < (($l19 + $t28) + (-0.001)));
if ($t29) { break 1; }
$t30 = __loadI32($l14 + 84);
$l14 = $t30;
$t31 = !__ltu64($l14, $l13);
if ($t31) { break 4; }
$l14 = ($l15 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t32 = __loadI328U($l14 + 2857);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = __loadF64($l14 + 2616);
$t35 = ($t34 != (1.0));
if ($t35) { break 1; }
$t36 = __loadI328U($l14 + 2843);
$t37 = ($t36 !== 255);
if ($t37) { break 1; }
$t38 = __loadI328U($l14 + 2922);
$t39 = $t38;
if ($t39) { break 1; }
$t40 = F1042::run(($l14 + 504) & 0xFFFFFFFF);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
$t42 = F279::run($l14);
$t43 = $t42 & 1;
if ($t43) { break 1; }
$t44 = __loadI328U($l14);
$t45 = $t44;
if ($t45) { break 1; }
$t46 = __loadI64((($l14 + 1832) & 0xFFFFFFFF));
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
$t48 = F756::run($l14);
$t49 = $t48 & 1;
if ($t49) { break 1; }
$t50 = __loadI328U($l14 + 2860);
$t51 = ($t50 === 0);
if ($t51) { break 2; }
} while (false);
$t52 = __loadI64($l9 + 24);
__storeI64($l12 + 56, $t52);
$t53 = __loadI64($l9 + 16);
__storeI64($l12 + 48, $t53);
$t54 = __loadI64($l9 + 8);
__storeI64($l12 + 40, $t54);
$t55 = __loadI64($l9);
__storeI64($l12 + 32, $t55);
$t56 = __loadI32($l0);
$l14 = $t56;
$t57 = __loadI32($l2 + 2840);
$l11 = $t57;
do {
$t58 = __loadI64($l0 + 8);
$l13 = $t58;
$t59 = __loadI64($l0 + 16);
$l20 = $t59;
$t60 = __ltu64($l13, $l20);
if ($t60) { break 1; }
F68::run(($l12 + 8) & 0xFFFFFFFF, $l14, $l13, $l20, 584, 134234285);
$t61 = __loadI32($l12 + 8);
$l14 = $t61;
$t62 = __loadI64($l12 + 16);
$l20 = $t62;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l20);
__storeI32($l0, $l14);
} while (false);
$l14 = ($l14 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l14, 15);
__copy($__bloodpdfEngineM, ($l14 + 1) & 0xFFFFFFFF, ($l12 + 25) & 0xFFFFFFFF, 39);
__copy($__bloodpdfEngineM, ($l14 + 40) & 0xFFFFFFFF, $l10, 64);
__storeI64($l0 + 8, __add64($l13, 1));
__storeI32($l14 + 104, $l11);
} while (false);
$t63 = __loadI32($l1 + 92);
$l1 = $t63;
F1254::run($l0, $l2, (($l1 !== 4294967295)) ? ((__ltu64($l1, $l4)) ? $l1 : 4294967295) : 4294967295, $l3, $l4, $l5, $l6, $l8, $l9, $l10, 0);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
return;
} while (false);
F41::run(67117142, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2074831987, 67);
throw new \RuntimeException('wasm trap: unreachable');
}
}
