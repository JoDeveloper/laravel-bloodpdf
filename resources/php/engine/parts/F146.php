<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F146 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l2 + 136);
$t1 = __loadI32($l0 + 88);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
$t3 = __loadF64($l0 + 16);
$t4 = __loadI32($l2 + 128);
$l2 = ($t4 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t5 = __loadF64($l2 + 88);
$l6 = $t5;
$t6 = __loadF64($l2 + 72);
$t7 = __loadF64($l2 + 56);
$l7 = $t7;
$t8 = __loadF64($l2 + 40);
$t9 = F152::run(0.0, ((($t3 - $l6) - $t6) - $l7) - $t8);
$l8 = $t9;
$t10 = __loadF64($l0 + 24);
$t11 = __loadF64($l2 + 64);
$l9 = $t11;
$t12 = __loadF64($l2 + 80);
$t13 = __loadF64($l2 + 32);
$l10 = $t13;
$t14 = __loadF64($l2 + 48);
$t15 = F152::run(0.0, ((($t10 - $l9) - $t12) - $l10) - $t14);
$l11 = $t15;
do {
do {
$t16 = __loadF64($l1);
$t17 = __loadF64($l0);
$t18 = ((\abs(($t16 - ($l7 + ($l6 + $t17))))) > (1.0E-9));
if ($t18) { break 1; }
$t19 = __loadF64($l1 + 8);
$t20 = __loadF64($l0 + 8);
$t21 = ((\abs(($t19 - ($l10 + ($l9 + $t20))))) > (1.0E-9));
if ($t21) { break 1; }
$t22 = __loadF64($l1 + 16);
$t23 = ((\abs(($t22 - $l8))) > (1.0E-9));
if ($t23) { break 1; }
$t24 = __loadF64($l1 + 24);
$t25 = ((\abs(($t24 - $l11))) > (1.0E-9));
if ($t25) { break 1; }
$t26 = __loadI32($l0 + 92);
$l2 = $t26;
$t27 = ($l2 === 4294967295);
if ($t27) { break 2; }
$t28 = __loadI64($l3 + 8);
$l12 = $t28;
$t29 = !__ltu64($l2, $l12);
if ($t29) { break 2; }
$t30 = __loadI32($l3);
$l1 = $t30;
do {
$t31 = __loadI64($l3 + 16);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l4 + 56, 0);
__storeI64($l4 + 48, $l12);
__storeI32($l4 + 44, 0);
__storeI32($l4 + 40, $l1);
F148::run(($l4 + 40) & 0xFFFFFFFF, $l12, $l12, 3766435747);
$t33 = __loadI32($l4 + 40);
$l1 = $t33;
$t34 = __loadI64($l4 + 48);
$l12 = $t34;
$t35 = __loadI64($l4 + 56);
__storeI64($l3 + 16, $t35);
__storeI64($l3 + 8, $l12);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l1);
} while (false);
__storeI328((((($l1 + (__mul32($l2, 696))) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), 0);
break 2;
} while (false);
$t36 = F147::run($l0, $l3);
$l12 = $t36;
$t37 = __loadI64($l1 + 24);
__storeI64($l4 + 32, $t37);
$t38 = __loadI64($l1 + 16);
__storeI64($l4 + 24, $t38);
$t39 = __loadI64($l1 + 8);
__storeI64($l4 + 16, $t39);
$t40 = __loadI64($l1);
__storeI64($l4 + 8, $t40);
$t41 = __loadI64($l3 + 8);
$l13 = $t41;
$t42 = !__ltu64($l12, $l13);
if ($t42) { break 3; }
$t43 = __loadI32($l3);
$l2 = $t43;
do {
$t44 = __loadI64($l3 + 16);
$t45 = ($t44 !== 0);
if ($t45) { break 1; }
__storeI64($l4 + 56, 0);
__storeI64($l4 + 48, $l13);
__storeI32($l4 + 44, 0);
__storeI32($l4 + 40, $l2);
F148::run(($l4 + 40) & 0xFFFFFFFF, $l13, $l13, 3766435747);
$t46 = __loadI32($l4 + 40);
$l2 = $t46;
$t47 = __loadI64($l4 + 48);
$l13 = $t47;
$t48 = __loadI64($l4 + 56);
__storeI64($l3 + 16, $t48);
__storeI64($l3 + 8, $l13);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l12 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeI328((($l2 + 112) & 0xFFFFFFFF), 1);
__copy($__bloodpdfEngineM, ($l2 + 113) & 0xFFFFFFFF, ($l4 + 1) & 0xFFFFFFFF, 39);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1883217873, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1883217873, 113);
throw new \RuntimeException('wasm trap: unreachable');
}
}
