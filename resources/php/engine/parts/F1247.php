<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1247 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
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
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = __loadI328U($l0 + 102);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 92);
$l8 = $t2;
$t3 = ($l8 === 4294967295);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l1 + 8);
$l9 = $t4;
$t5 = !__ltu64($l8, $l9);
if ($t5) { break 1; }
$t6 = __loadI32($l1);
$l10 = $t6;
$t7 = __loadI32((((($l10 + (__mul32($l8, 696))) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF));
$l11 = $t7;
$t8 = ($l11 === 0);
if ($t8) { break 2; }
$l12 = 0;
$l13 = 0;
$l14 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === $l12);
if ($t9) { break 3; }
do {
$t10 = __loadI32($l14);
$t11 = ($t10 !== $l11);
if ($t11) { break 1; }
do {
do {
do {
$t12 = !__ltu64($l12, $l5);
if ($t12) { break 1; }
$t13 = __loadI64($l6 + 8);
$l15 = $t13;
do {
$t14 = __loadF64((($l4 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t14;
$t15 = __loadF64($l0 + 16);
$l17 = $t15;
$t16 = (((int)(($l16 > ($l17 + (0.5))))) === 0);
if ($t16) { break 1; }
$t17 = !__ltu64($l12, $l15);
if ($t17) { break 3; }
$t18 = __loadI32($l6);
$t19 = __loadF64((($t18 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t19;
do {
$t20 = __loadI64($l1 + 16);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, $l9);
__storeI32($l7 + 12, 0);
__storeI32($l7 + 8, $l10);
F148::run(($l7 + 8) & 0xFFFFFFFF, $l9, $l9, 1412761277);
$t22 = __loadI32($l7 + 8);
$l10 = $t22;
$t23 = __loadI64($l7 + 16);
$l9 = $t23;
$t24 = __loadI64($l7 + 24);
__storeI64($l1 + 16, $t24);
__storeI64($l1 + 8, $l9);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l10);
} while (false);
$l14 = ($l10 + (__mul32($l8, 696))) & 0xFFFFFFFF;
__storeF64((($l14 + 600) & 0xFFFFFFFF), $l16);
__storeF64((($l14 + 592) & 0xFFFFFFFF), $l18);
} while (false);
$t25 = !__ltu64($l12, $l15);
if ($t25) { break 3; }
$t26 = __loadI32($l6);
$l14 = ($t26 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = __loadF64($l14);
__storeF64($l14, $l17 + $t27);
break 7;
} while (false);
F48::run(706380638, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(706380638, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(706380638, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
F48::run(706380638, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t28 = __loadI64($l0 + 40);
$l12 = $t28;
$t29 = (((int)(($l12 === 0))) === 0);
if ($t29) { break 1; }
$l14 = 1298624;
break 2;
} while (false);
$t30 = __loadI32($l0 + 32);
$l14 = $t30;
$t31 = __loadI64($l0 + 48);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, $l12);
__storeI32($l7 + 12, 0);
__storeI32($l7 + 8, $l14);
F477::run(($l7 + 8) & 0xFFFFFFFF, $l12, $l12, 1412761277);
$t33 = __loadI32($l7 + 8);
$l14 = $t33;
$t34 = __loadI64($l7 + 16);
$l9 = $t34;
$t35 = __loadI64($l7 + 24);
__storeI64($l0 + 48, $t35);
__storeI64($l0 + 40, $l9);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l14);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l12 === 0);
if ($t36) { break 2; }
F1247::run($l14, $l1, $l2, $l3, $l4, $l5, $l6);
$l12 = __add64($l12, -1);
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
}
}
