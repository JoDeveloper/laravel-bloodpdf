<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1371 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 32);
$l7 = $t1;
$l8 = ($l1 + 4294967282) & 0xFFFFFFFF;
$l9 = $l8;
$t2 = !__ltu64($l9, $l7);
if ($t2) { break 1; }
$t3 = F923::run($l2);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
do {
$t5 = ($l3 <= (0.0));
if ($t5) { break 1; }
$l3 = (__fdiv((\floor((($l3 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
do {
$l1 = ((int)(($l4 == (0.0)))) & ((int)((($l5 & 255) !== 1)));
$t6 = ($l1 !== 1);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 24);
$l5 = $t7;
$t8 = __loadI328U((($l5 + (__mul32($l8, 1384))) & 0xFFFFFFFF) + 709);
$t9 = $t8;
if ($t9) { break 1; }
F1692::run(($l6 + 24) & 0xFFFFFFFF, $l2);
$t10 = __loadI328U($l6 + 24);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
$t12 = __loadI328U($l6 + 25);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = __loadI64($l2 + 16);
$l10 = $t14;
$t15 = __loadI64($l2 + 8);
$l10 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t15;
do {
$t16 = __loadI64($l0 + 40);
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l6 + 88, 0);
__storeI64($l6 + 104, 0);
__storeI64($l6 + 96, $l7);
__storeI32($l6 + 88, $l5);
F237::run(($l6 + 88) & 0xFFFFFFFF, $l7, $l7, 83365841);
$t18 = __loadI32($l6 + 88);
$l5 = $t18;
__storeI32($l0 + 24, $l5);
$t19 = __loadI64($l6 + 96);
$l7 = $t19;
__storeI64($l0 + 32, $l7);
$t20 = __loadI64($l6 + 104);
__storeI64($l0 + 40, $t20);
} while (false);
F1694::run(($l6 + 8) & 0xFFFFFFFF, ($l5 + (__mul32($l8, 1384))) & 0xFFFFFFFF, $l2, 0, $l10);
$t21 = __loadI64($l6 + 8);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
do {
$t23 = !__ltu64($l9, $l7);
if ($t23) { break 1; }
$t24 = __loadI64($l6 + 16);
$l7 = $t24;
$t25 = __loadI32($l0 + 24);
$l1 = ($t25 + (__mul32($l8, 1384))) & 0xFFFFFFFF;
$t26 = __loadI64($l1 + 1296);
$t27 = !__ltu64($l7, $t26);
if ($t27) { break 6; }
$t28 = __loadI32($l1 + 1288);
$t29 = __loadF32((($t28 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $l3 * (__fdiv($t29, (1000.0)));
break 4;
} while (false);
F41::run(41682920, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = !__ltu64($l9, $l7);
if ($t30) { break 3; }
$t31 = __loadI32($l0 + 24);
$l5 = $t31;
do {
do {
$t32 = __loadI64($l0 + 40);
$t33 = ($t32 !== 0);
if ($t33) { break 1; }
__storeI64($l6 + 64, 0);
__storeI64($l6 + 80, 0);
__storeI64($l6 + 72, $l7);
__storeI32($l6 + 64, $l5);
F237::run(($l6 + 64) & 0xFFFFFFFF, $l7, $l7, 83365841);
$t34 = __loadI32($l6 + 64);
$l5 = $t34;
__storeI32($l0 + 24, $l5);
$t35 = __loadI64($l6 + 72);
$l7 = $t35;
__storeI64($l0 + 32, $l7);
$t36 = __loadI64($l6 + 80);
__storeI64($l0 + 40, $t36);
F1286::run(($l6 + 40) & 0xFFFFFFFF, ($l5 + (__mul32($l8, 1384))) & 0xFFFFFFFF, $l2, $l1);
$t37 = __ltu64($l9, $l7);
if ($t37) { break 2; }
F41::run(41682920, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1286::run(($l6 + 40) & 0xFFFFFFFF, ($l5 + (__mul32($l8, 1384))) & 0xFFFFFFFF, $l2, $l1);
} while (false);
$t38 = __loadI32($l0 + 24);
$t39 = __loadI32($l6 + 40);
$l1 = $t39;
$t40 = __loadI64($l6 + 48);
$l7 = $t40;
F926::run(($l6 + 24) & 0xFFFFFFFF, ($t38 + (__mul32($l8, 1384))) & 0xFFFFFFFF, (($l7 === 0)) ? 437376 : $l1, $l7);
do {
$t41 = __loadI64($l6 + 56);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
F70::run($l1);
} while (false);
$t43 = __loadF64($l6 + 24);
$t44 = __loadI3216U($l6 + 32);
$l3 = ($l3 * (__fdiv($t43, (1000.0)))) + ($l4 * ((float)$t44));
break 2;
} while (false);
$t45 = F160::run($l0, $l1, $l2, $l3, $l4, $l5);
$l3 = $t45;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 112) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
F41::run(41682920, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(41682920, 62);
throw new \RuntimeException('wasm trap: unreachable');
}
}
