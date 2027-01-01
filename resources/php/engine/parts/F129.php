<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F129 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 216);
$l4 = $l1;
$t1 = !__ltu64($l4, $t0);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 16);
$l5 = $t2;
$t3 = __loadI64($l2 + 8);
$t4 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t3) === 0);
if ($t4) { break 1; }
do {
$t5 = __loadI64($l0 + 104);
$l5 = $t5;
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 96);
$l5 = __add64($l5, -1);
$l6 = ($t7 + (__mul32((($l5 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$t8 = __loadI32($l6);
$t9 = ($t8 !== $l1);
if ($t9) { break 1; }
do {
$t10 = __loadI64($l0 + 80);
$t11 = __loadI6432U($l6 + 4);
$l7 = $t11;
$t12 = !__ltu64($l7, $t10);
if ($t12) { break 1; }
__storeI64($l0 + 80, $l7);
} while (false);
__storeI64($l0 + 104, $l5);
} while (false);
F105::run($l0, $l1, $l2);
$l5 = __shru64($l4, 9);
$t13 = __loadI64($l0 + 8);
$t14 = !__ltu64($l5, $t13);
if ($t14) { break 2; }
$l4 = $l4 & 511;
$t15 = __loadI32($l0);
$l2 = ($l5 & 0xFFFFFFFF);
$l1 = ($t15 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t16 = __loadI64($l1 + 8);
$t17 = !__ltu64($l4, $t16);
if ($t17) { break 3; }
$t18 = __loadI32($l1);
$l6 = ($l4 & 0xFFFFFFFF);
$t19 = __loadI3216U((((($t18 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF));
F141::run(($l3 + 4) & 0xFFFFFFFF, $l0, $t19);
$t20 = __loadF32($l3 + 4);
$t21 = __loadI3216U($l3 + 12);
$t22 = __loadI3216U($l3 + 14);
$t23 = __loadI3216U($l3 + 16);
$t24 = __loadF32($l3 + 8);
$t25 = F103::run($l0, $t20, ($l3 + 18) & 0xFFFFFFFF, $t21, $t22, $t23 | 2, $t24, 0);
$l8 = $t25;
$t26 = __loadI64($l0 + 8);
$l7 = $t26;
$t27 = !__ltu64($l5, $l7);
if ($t27) { break 4; }
$t28 = __loadI32($l0);
$l1 = $t28;
do {
$t29 = __loadI64($l0 + 16);
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, $l7);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, $l1);
F107::run(($l3 + 24) & 0xFFFFFFFF, $l7, $l7, 3970129521);
$t31 = __loadI32($l3 + 24);
$l1 = $t31;
$t32 = __loadI64($l3 + 32);
$l5 = $t32;
$t33 = __loadI64($l3 + 40);
__storeI64($l0 + 16, $t33);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
} while (false);
$l0 = ($l1 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t34 = __loadI64($l0 + 8);
$l5 = $t34;
$t35 = !__ltu64($l4, $l5);
if ($t35) { break 5; }
$t36 = __loadI32($l0);
$l1 = $t36;
do {
$t37 = __loadI64($l0 + 16);
$t38 = ($t37 !== 0);
if ($t38) { break 1; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, $l5);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, $l1);
F108::run(($l3 + 24) & 0xFFFFFFFF, $l5, $l5, 3970129521);
$t39 = __loadI32($l3 + 24);
$l1 = $t39;
$t40 = __loadI64($l3 + 32);
$l4 = $t40;
$t41 = __loadI64($l3 + 40);
__storeI64($l0 + 16, $t41);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
} while (false);
__storeI3216((((($l1 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 30) & 0xFFFFFFFF), $l8);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1985064760, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1985064760, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1985064760, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1985064760, 90);
throw new \RuntimeException('wasm trap: unreachable');
}
}
