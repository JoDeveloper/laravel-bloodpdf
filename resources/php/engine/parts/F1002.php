<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1002 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F879::run($l3, $l1);
$t0 = __loadI64($l3 + 16);
$l4 = $t0;
$t1 = __loadI32($l3);
$l5 = $t1;
do {
do {
$t2 = __loadI64($l3 + 8);
$l6 = $t2;
$t3 = __ltu64((__add64($l6, -5)), -4);
if ($t3) { break 1; }
$l7 = ($l0 + 80) & 0xFFFFFFFF;
$l8 = ($l0 + 56) & 0xFFFFFFFF;
$l9 = ($l0 + 32) & 0xFFFFFFFF;
$l10 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = 0;
__storeI328($l3 + 168, 0);
__storeI64($l3 + 160, 0);
__storeI64($l3 + 152, 0);
__storeI64($l3 + 80, 0);
__storeI64($l3 + 88, 0);
__storeI328($l3 + 96, 0);
__storeI64($l3 + 104, 0);
__storeI64($l3 + 112, 0);
__storeI328($l3 + 120, 0);
__storeI64($l3 + 128, 0);
__storeI64($l3 + 136, 0);
__storeI328($l3 + 144, 0);
$l11 = ((($l3 + 48) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l12 === 0);
if ($t4) { break 2; }
F834::run(($l3 + 48) & 0xFFFFFFFF, ($l5 + $l1) & 0xFFFFFFFF, $l2);
$t5 = __loadI328U($l3 + 48);
$t6 = ($t5 !== 1);
if ($t6) { break 3; }
$l13 = ((($l3 + 80) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t7 = __loadI64($l11);
$l14 = $t7;
__storeI64($l13, $l14);
$t8 = __loadI64($l11 + 8);
$l15 = $t8;
__storeI64($l13 + 8, $l15);
$t9 = __loadI64($l11 + 16);
$l16 = $t9;
__storeI64($l13 + 16, $l16);
__storeI64($l3 + 40, $l16);
__storeI64($l3 + 32, $l15);
__storeI64($l3 + 24, $l14);
$l12 = __add64($l12, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l5, $l6, $l4);
F880::run(($l3 + 48) & 0xFFFFFFFF, $l6);
do {
$t10 = __loadI64($l3 + 48);
$l16 = $t10;
$t11 = __ltu64(3, $l16);
if ($t11) { break 1; }
$t12 = __loadI64($l3 + 72);
$l15 = $t12;
$t13 = __loadI64($l3 + 64);
$l14 = $t13;
$t14 = __loadI64($l3 + 56);
$l12 = $t14;
$l1 = ((($l3 + 80) & 0xFFFFFFFF) + (__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t15 = __loadI64($l1 + 16);
__storeI64($l10 + 16, $t15);
$t16 = __loadI64($l1 + 8);
__storeI64($l10 + 8, $t16);
$t17 = __loadI64($l1);
__storeI64($l10, $t17);
do {
do {
do {
$t18 = !__ltu64($l12, 4);
if ($t18) { break 1; }
$l1 = ((($l3 + 80) & 0xFFFFFFFF) + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t19 = __loadI64($l1 + 16);
__storeI64($l9 + 16, $t19);
$t20 = __loadI64($l1 + 8);
__storeI64($l9 + 8, $t20);
$t21 = __loadI64($l1);
__storeI64($l9, $t21);
$t22 = !__ltu64($l14, 4);
if ($t22) { break 2; }
$l1 = ((($l3 + 80) & 0xFFFFFFFF) + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t23 = __loadI64($l1 + 16);
__storeI64($l8 + 16, $t23);
$t24 = __loadI64($l1 + 8);
__storeI64($l8 + 8, $t24);
$t25 = __loadI64($l1);
__storeI64($l8, $t25);
$t26 = !__ltu64($l15, 4);
if ($t26) { break 3; }
$l1 = ((($l3 + 80) & 0xFFFFFFFF) + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t27 = __loadI64($l1 + 16);
__storeI64($l7 + 16, $t27);
$t28 = __loadI64($l1 + 8);
__storeI64($l7 + 8, $t28);
$t29 = __loadI64($l1);
__storeI64($l7, $t29);
$l1 = 1;
break 6;
} while (false);
F48::run(895291200, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(895291200, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(895291200, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(895291200, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l5, $l6, $l4);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 176) & 0xFFFFFFFF;
}
}
