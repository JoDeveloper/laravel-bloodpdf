<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F128 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = $l2 & 1;
if ($t0) { break 1; }
$t1 = ($l3 == (0.0));
if ($t1) { break 2; }
} while (false);
$t2 = __loadI64($l0 + 216);
$l5 = $l1;
$t3 = !__ltu64($l5, $t2);
if ($t3) { break 1; }
$l6 = __shru64($l5, 9);
$t4 = __loadI64($l0 + 8);
$t5 = !__ltu64($l6, $t4);
if ($t5) { break 2; }
$l5 = $l5 & 511;
$t6 = __loadI32($l0);
$l7 = ($l6 & 0xFFFFFFFF);
$l1 = ($t6 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t7 = __loadI64($l1 + 8);
$t8 = !__ltu64($l5, $t7);
if ($t8) { break 3; }
$t9 = __loadI32($l1);
$l8 = ($l5 & 0xFFFFFFFF);
$t10 = __loadI3216U((((($t9 + (($l8 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF));
F141::run(($l4 + 4) & 0xFFFFFFFF, $l0, $t10);
$t11 = __loadF32($l4 + 4);
$t12 = __loadI3216U($l4 + 12);
$t13 = __loadI3216U($l4 + 14);
$t14 = __loadI3216U($l4 + 16);
$l1 = $t14;
$t15 = __loadI328U($l4 + 22);
$t16 = F103::run($l0, $t11, ($l4 + 18) & 0xFFFFFFFF, $t12, $t13, ($l2 & 1) ? ($l1 | 16) : $l1, __f32($l3), $t15);
$l1 = $t16;
$t17 = __loadI64($l0 + 8);
$l9 = $t17;
$t18 = !__ltu64($l6, $l9);
if ($t18) { break 4; }
$t19 = __loadI32($l0);
$l2 = $t19;
do {
$t20 = __loadI64($l0 + 16);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l9);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l2);
F107::run(($l4 + 24) & 0xFFFFFFFF, $l9, $l9, 1288446089);
$t22 = __loadI32($l4 + 24);
$l2 = $t22;
$t23 = __loadI64($l4 + 32);
$l6 = $t23;
$t24 = __loadI64($l4 + 40);
__storeI64($l0 + 16, $t24);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
$l0 = ($l2 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t25 = __loadI64($l0 + 8);
$l6 = $t25;
$t26 = !__ltu64($l5, $l6);
if ($t26) { break 5; }
$t27 = __loadI32($l0);
$l2 = $t27;
do {
$t28 = __loadI64($l0 + 16);
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, $l6);
__storeI32($l4 + 28, 0);
__storeI32($l4 + 24, $l2);
F108::run(($l4 + 24) & 0xFFFFFFFF, $l6, $l6, 1288446089);
$t30 = __loadI32($l4 + 24);
$l2 = $t30;
$t31 = __loadI64($l4 + 32);
$l5 = $t31;
$t32 = __loadI64($l4 + 40);
__storeI64($l0 + 16, $t32);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l2);
} while (false);
__storeI3216((((($l2 + (($l8 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF), $l1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(644223044, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(644223044, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(644223044, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(644223044, 64);
throw new \RuntimeException('wasm trap: unreachable');
}
}
