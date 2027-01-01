<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F527 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 6384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l4, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l6 + 3256) & 0xFFFFFFFF, ($t2 + (__mul32($l4, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l6 + 3256) & 0xFFFFFFFF);
$t3 = __loadI328U($l6 + 6291);
$l7 = $t3;
$t4 = __loadI328U($l6 + 4720);
$l8 = $t4;
do {
$t5 = __loadI64($l6 + 5848);
$t6 = ($t5 < 1);
if ($t6) { break 1; }
F64::run(($l6 + 5832) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 5836, 0);
__storeI32($l6 + 5832, 1097374);
__storeI64($l6 + 5844, 0);
$t7 = __loadI328U($l6 + 6291);
$l9 = $t7;
__storeI32($l6 + 5852, 0);
__storeI328($l6 + 6291, (($l9 === 2)) ? 0 : $l9);
__copy($__bloodpdfEngineM, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 3256) & 0xFFFFFFFF, 3128);
$t8 = F139::run($l1, ($l6 + 24) & 0xFFFFFFFF);
$l10 = $t8;
$t9 = __loadI64($l1 + 1424);
$l11 = $t9;
$l12 = $l3;
$t10 = !__ltu64($l12, $l11);
if ($t10) { break 2; }
$l7 = 2096143 >> ($l7 & 31);
$l8 = (int)(($l8 === 0));
$t11 = __loadI32($l1 + 1416);
$l9 = $t11;
do {
$t12 = __loadI64($l1 + 1432);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l11);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l9);
F528::run(($l6 + 24) & 0xFFFFFFFF, $l11, $l11, 1163095035);
$t14 = __loadI32($l6 + 24);
$l9 = $t14;
$t15 = __loadI64($l6 + 32);
$l11 = $t15;
$t16 = __loadI64($l6 + 40);
__storeI64($l1 + 1432, $t16);
__storeI64($l1 + 1424, $l11);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
$l7 = $l8 & $l7;
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$t17 = __loadI328U($l1 + 3669);
$l8 = $t17;
__storeI328($l1 + 3669, 1);
$t18 = __loadF64($l1 + 3040);
$t19 = F152::run(1.0, $t18);
$t20 = __loadF64($l1 + 3048);
$t21 = F152::run(1.0, $t20);
F320::run(($l6 + 3152) & 0xFFFFFFFF, $l1, $l2, $l3, $t19, $t21, $l5, 0, 0.0);
$t22 = __loadF64($l6 + 3160);
$l13 = $t22;
do {
do {
$t23 = __loadF64($l6 + 3152);
$l14 = $t23;
$t24 = ((\abs($l14)) > (0.001));
if ($t24) { break 1; }
$t25 = (((int)(((\abs($l13)) > (0.001)))) === 0);
if ($t25) { break 2; }
} while (false);
F113::run($l1, ($l6 + 3152) & 0xFFFFFFFF, -$l14, -$l13);
} while (false);
do {
$t26 = ($l7 === 0);
if ($t26) { break 1; }
F529::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 3152) & 0xFFFFFFFF, $l1, 0);
$t27 = __loadF64($l6 + 16);
$l14 = $t27;
$t28 = __loadF64($l6 + 8);
$l13 = $t28;
$t29 = (((int)(($l14 > $l13))) === 0);
if ($t29) { break 1; }
$t30 = __loadI64($l1 + 2136);
$t31 = __loadI32($l6 + 3240);
$l9 = $t31;
$t32 = !__ltu64($l9, $t30);
if ($t32) { break 4; }
$t33 = __loadI32($l1 + 2128);
$l9 = ($t33 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t34 = __loadF64($l9 + 72);
$t35 = __loadF64($l9 + 40);
$t36 = __loadF64($l9 + 56);
$t37 = $l14 - $l13;
$l14 = $t36;
$t38 = __loadF64($l9 + 88);
$l15 = $t38;
$l16 = $t34 + (($t35 + ($t37 + $l14)) + $l15);
$t39 = __loadF64($l6 + 3168);
$t40 = (((int)(($l16 < $t39))) === 0);
if ($t40) { break 1; }
do {
$t41 = __loadF64($l6 + 3152);
$l14 = $l14 + ($l15 + $t41);
$t42 = (((int)(($l13 > ($l14 + (0.01))))) === 0);
if ($t42) { break 1; }
F530::run($l1, ($l6 + 3152) & 0xFFFFFFFF, $l14 - $l13);
} while (false);
__storeF64($l6 + 3168, $l16);
} while (false);
$t43 = __loadI64($l1 + 1424);
$l11 = $t43;
$t44 = !__ltu64($l12, $l11);
if ($t44) { break 4; }
$t45 = __loadI32($l1 + 1416);
$l9 = $t45;
do {
$t46 = __loadI64($l1 + 1432);
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
__storeI64($l6 + 40, 0);
__storeI64($l6 + 32, $l11);
__storeI32($l6 + 28, 0);
__storeI32($l6 + 24, $l9);
F528::run(($l6 + 24) & 0xFFFFFFFF, $l11, $l11, 1163095035);
$t48 = __loadI32($l6 + 24);
$l9 = $t48;
$t49 = __loadI64($l6 + 32);
$l12 = $t49;
$t50 = __loadI64($l6 + 40);
__storeI64($l1 + 1432, $t50);
__storeI64($l1 + 1424, $l12);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
__storeI328($l1 + 3669, $l8);
__copy($__bloodpdfEngineM, $l0, ($l6 + 3152) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l6 + 6384) & 0xFFFFFFFF;
return;
} while (false);
F48::run(581547517, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(581547517, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(581547517, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(581547517, 212);
throw new \RuntimeException('wasm trap: unreachable');
}
}
