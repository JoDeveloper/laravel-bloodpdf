<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1153 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l10 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__fill($__bloodpdfEngineM, ($l10 + 152) & 0xFFFFFFFF, 0, 112);
do {
do {
do {
do {
$t0 = __loadI64($l0 + 1624);
$l11 = $l2;
$t1 = !__ltu64($l11, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 1616);
$t3 = __loadI328U((((($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l12 = $t3;
F816::run($l10, ($l0 + 1472) & 0xFFFFFFFF, $l2);
$t4 = __loadI64($l10 + 16);
$l13 = $t4;
__storeI64($l10 + 280, $l13);
$t5 = __loadI64($l10 + 8);
$l14 = $t5;
__storeI64($l10 + 272, $l14);
$t6 = __loadI32($l10 + 4);
__storeI32($l10 + 268, $t6);
$t7 = __loadI32($l10);
$l15 = $t7;
__storeI32($l10 + 264, $l15);
do {
$l16 = (int)(($l13 < -6917529027641081856));
$l14 = ($l16) ? ((__shru64($l13, 56)) & 31) : $l14;
$t8 = ($l14 !== 4);
if ($t8) { break 1; }
$t9 = __loadI32((($l16) ? (($l10 + 264) & 0xFFFFFFFF) : $l15));
$t10 = ($t9 !== 1752457581);
if ($t10) { break 1; }
do {
$t11 = ($l13 < 1);
if ($t11) { break 1; }
F64::run(($l10 + 264) & 0xFFFFFFFF);
} while (false);
F1154::run(($l10 + 152) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
F114::run($l9, ($l10 + 152) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t12 = F1155::run(($l10 + 264) & 0xFFFFFFFF, $l12);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
do {
$t14 = ($l13 < 1);
if ($t14) { break 1; }
F64::run(($l10 + 264) & 0xFFFFFFFF);
} while (false);
F1156::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
F114::run($l9, ($l10 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t15 = ($l14 !== 3);
if ($t15) { break 1; }
$t16 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 264) & 0xFFFFFFFF) : $l15, 1056982, 3);
$t17 = $t16;
if ($t17) { break 1; }
do {
$t18 = ($l13 < 1);
if ($t18) { break 1; }
F64::run(($l10 + 264) & 0xFFFFFFFF);
} while (false);
F1157::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
F114::run($l9, ($l10 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
$t19 = F1158::run(($l10 + 264) & 0xFFFFFFFF);
$l12 = $t19;
do {
$t20 = ($l13 < 1);
if ($t20) { break 1; }
F64::run(($l10 + 264) & 0xFFFFFFFF);
} while (false);
do {
$t21 = (($l12 & 1) === 0);
if ($t21) { break 1; }
F1159::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5);
F114::run($l9, ($l10 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
$l12 = 0;
do {
$t22 = __loadI64($l0 + 1424);
$t23 = !__ltu64($l11, $t22);
if ($t23) { break 1; }
$t24 = __loadI32($l0 + 1416);
$t25 = __loadI32((($t24 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t25;
} while (false);
do {
$t26 = F1160::run($l0, $l12, $l3, $l4);
$l15 = $t26;
$t27 = ($l15 === $l12);
if ($t27) { break 1; }
$t28 = __loadI64($l0 + 1424);
$l13 = $t28;
$t29 = !__ltu64($l11, $l13);
if ($t29) { break 3; }
$t30 = __loadI32($l0 + 1416);
$l12 = $t30;
do {
$t31 = __loadI64($l0 + 1432);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l10 + 64, 0);
__storeI64($l10 + 56, $l13);
__storeI32($l10 + 52, 0);
__storeI32($l10 + 48, $l12);
F530::run(($l10 + 48) & 0xFFFFFFFF, $l13, $l13, 3000869945);
$t33 = __loadI32($l10 + 48);
$l12 = $t33;
$t34 = __loadI64($l10 + 56);
$l13 = $t34;
$t35 = __loadI64($l10 + 64);
__storeI64($l0 + 1432, $t35);
__storeI64($l0 + 1424, $l13);
__storeI32($l0 + 1420, 0);
__storeI32($l0 + 1416, $l12);
} while (false);
__storeI32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
} while (false);
$t36 = __loadI64($l0 + 264);
$t37 = !__ltu64($l15, $t36);
if ($t37) { break 3; }
do {
$t38 = __loadI32($l0 + 256);
$t39 = __loadI328U((((($t38 + (__mul32($l15, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l12 = $t39;
$t40 = ($l12 > 9);
if ($t40) { break 1; }
do {
do {
$l15 = (1 << ($l12 & 31)) & 0xFFFFFFFF;
$t41 = $l15 & 48;
if ($t41) { break 1; }
$t42 = $l15 & 192;
if ($t42) { break 2; }
$t43 = ((((1 << ($l12 & 31)) & 0xFFFFFFFF) & 768) === 0);
if ($t43) { break 3; }
$t44 = __loadI328U($l8);
$t45 = __loadF64($l8 + 8);
F1161::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t44, $t45);
F114::run($l9, ($l10 + 48) & 0xFFFFFFFF);
break 7;
} while (false);
$t46 = __loadI328U($l8);
$t47 = __loadF64($l8 + 8);
F1162::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t46, $t47);
F114::run($l9, ($l10 + 48) & 0xFFFFFFFF);
break 6;
} while (false);
$t48 = __loadI328U($l8);
$t49 = __loadF64($l8 + 8);
F1163::run(($l10 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $t48, $t49);
F114::run($l9, ($l10 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
__storeI64($l10 + 40, 0);
__storeI64($l10 + 32, 0);
__storeI64($l10 + 24, 0);
F1164::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l10 + 24) & 0xFFFFFFFF, $l9);
break 4;
} while (false);
F48::run(1500434972, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1500434972, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1500434972, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l10 + 288) & 0xFFFFFFFF;
}
}
