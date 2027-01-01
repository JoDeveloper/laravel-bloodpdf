<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F629 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 216);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$l5 = __shru64($l1, 9);
$t2 = __loadI64($l0 + 8);
$l6 = $t2;
$t3 = !__ltu64($l5, $l6);
if ($t3) { break 2; }
$l1 = $l1 & 511;
$t4 = __loadI32($l0);
$l7 = $t4;
$l8 = ($l5 & 0xFFFFFFFF);
$l9 = ($l7 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t5 = __loadI64($l9 + 8);
$l5 = $t5;
$t6 = !__ltu64($l1, $l5);
if ($t6) { break 3; }
$t7 = __loadI32($l9);
$l10 = $t7;
$l9 = ($l1 & 0xFFFFFFFF);
$l11 = ($l10 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = __loadF64($l11);
$l12 = $t8;
$t9 = __loadF32($l11 + 8);
$l13 = $t9;
do {
$t10 = __loadI64($l0 + 16);
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l7);
F107::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 4218972693);
$t12 = __loadI32($l4 + 8);
$l7 = $t12;
$t13 = __loadI64($l4 + 16);
$l5 = $t13;
$t14 = __loadI64($l4 + 24);
__storeI64($l0 + 16, $t14);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
$l10 = ($l7 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t15 = __loadI64($l10 + 8);
$l5 = $t15;
$t16 = __loadI32($l10);
$l10 = $t16;
} while (false);
$t17 = !__ltu64($l1, $l5);
if ($t17) { break 4; }
$l13 = __f32(($l2 + $l13));
do {
$l7 = ($l7 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t18 = __loadI64($l7 + 16);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l10);
F108::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 4218972693);
$t20 = __loadI32($l4 + 8);
$l10 = $t20;
$t21 = __loadI64($l4 + 16);
$l5 = $t21;
$t22 = __loadI64($l4 + 24);
__storeI64($l7 + 16, $t22);
__storeI64($l7 + 8, $l5);
__storeI32($l7 + 4, 0);
__storeI32($l7, $l10);
} while (false);
__storeF32((((($l10 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l13);
$t23 = __loadI32($l0);
$l0 = ($t23 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t24 = __loadI64($l0 + 8);
$l5 = $t24;
$t25 = !__ltu64($l1, $l5);
if ($t25) { break 5; }
$l2 = $l3 + $l12;
$t26 = __loadI32($l0);
$l8 = $t26;
do {
$t27 = __loadI64($l0 + 16);
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l5);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l8);
F108::run(($l4 + 8) & 0xFFFFFFFF, $l5, $l5, 4218972693);
$t29 = __loadI32($l4 + 8);
$l8 = $t29;
$t30 = __loadI64($l4 + 16);
$l1 = $t30;
$t31 = __loadI64($l4 + 24);
__storeI64($l0 + 16, $t31);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
} while (false);
__storeF64((($l8 + (($l9 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2109486346, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2109486346, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2109486346, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2109486346, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
