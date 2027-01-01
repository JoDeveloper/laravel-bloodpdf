<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1822 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
do {
do {
do {
do {
$t0 = __loadI64($l2 + 264);
$l13 = $t0;
$t1 = __loadI32($l1 + 84);
$l14 = $t1;
$t2 = !__ltu64($l14, $l13);
if ($t2) { break 1; }
$t3 = __loadI32($l2 + 256);
$l15 = $t3;
$l2 = ($l15 + (__mul32($l14, 3128))) & 0xFFFFFFFF;
$t4 = $l12 & 1;
if ($t4) { break 4; }
$t5 = __loadI328U((($l2 + 3027) & 0xFFFFFFFF));
$t6 = ($t5 === 0);
if ($t6) { break 4; }
do {
$t7 = __loadI328U($l2 + 3038);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = F1387::run($l8);
$l12 = $t9;
$t10 = $l11 & 1;
if ($t10) { break 1; }
$t11 = $l12 & 1;
if ($t11) { break 1; }
$l12 = ($l2 + 2696) & 0xFFFFFFFF;
$t12 = F1816::run($l12, ($l2 + 2712) & 0xFFFFFFFF, ($l2 + 2728) & 0xFFFFFFFF, ($l2 + 2744) & 0xFFFFFFFF);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = F1504::run($l12);
$t15 = (((int)(($t14 > (0.0)))) === 0);
if ($t15) { break 1; }
$t16 = __loadI64($l1 + 40);
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
$t18 = __loadI32($l1 + 32);
$l12 = $t18;
$t19 = __loadF64($l12);
$l16 = $t19;
$t20 = __loadF64($l7);
$l17 = $t20;
$t21 = ($l16 > ($l17 + (0.001)));
if ($t21) { break 1; }
$t22 = __loadF64($l12 + 8);
$l18 = $t22;
$t23 = __loadF64($l7 + 8);
$l19 = $t23;
$t24 = ($l18 > ($l19 + (0.001)));
if ($t24) { break 1; }
$t25 = __loadF64($l12 + 16);
$t26 = __loadF64($l7 + 16);
$t27 = (($l16 + $t25) < (($l17 + $t26) + (-0.001)));
if ($t27) { break 1; }
$t28 = __loadF64($l12 + 24);
$t29 = __loadF64($l7 + 24);
$t30 = (($l18 + $t28) < (($l19 + $t29) + (-0.001)));
if ($t30) { break 1; }
$t31 = __loadI32($l12 + 84);
$l12 = $t31;
$t32 = !__ltu64($l12, $l13);
if ($t32) { break 3; }
$l12 = ($l15 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
$t33 = __loadI328U($l12 + 3041);
$t34 = $t33;
if ($t34) { break 1; }
$t35 = __loadF64($l12 + 2792);
$t36 = ($t35 != (1.0));
if ($t36) { break 1; }
$t37 = __loadI328U($l12 + 3027);
$t38 = ($t37 !== 255);
if ($t38) { break 1; }
$t39 = __loadI328U($l12 + 3109);
$t40 = $t39;
if ($t40) { break 1; }
$t41 = F1387::run(($l12 + 760) & 0xFFFFFFFF);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 1; }
$t43 = F170::run($l12);
$t44 = $t43 & 1;
if ($t44) { break 1; }
$t45 = __loadI328U($l12);
$t46 = $t45;
if ($t46) { break 1; }
$t47 = __loadI64((($l12 + 1936) & 0xFFFFFFFF));
$t48 = ($t47 !== 0);
if ($t48) { break 1; }
$t49 = F549::run($l12);
$t50 = $t49 & 1;
if ($t50) { break 1; }
$t51 = __loadI328U($l12 + 3044);
$t52 = ($t51 === 0);
if ($t52) { break 5; }
} while (false);
$t53 = __loadI328U($l1 + 102);
$t54 = ($t53 !== 12);
if ($t54) { break 3; }
$t55 = F1387::run($l10);
$t56 = $t55 & 1;
if ($t56) { break 3; }
F920::run($l0, $l9, $l10);
$t57 = __loadI32($l2 + 3024);
F1817::run($l0, $l9, $t57);
F1377::run($l0);
break 4;
} while (false);
F48::run(67117142, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2074831987, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = __loadI32($l2 + 3024);
F1506::run($l0, $l9, $l10, $t58);
} while (false);
$t59 = __loadI32($l1 + 92);
$l1 = $t59;
F1893::run($l0, $l2, (($l1 !== 4294967295)) ? ((__ltu64($l1, $l4)) ? $l1 : 4294967295) : 4294967295, $l3, $l4, $l5, $l6, $l8, $l9, $l10, 0);
}
}
