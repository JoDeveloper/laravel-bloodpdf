<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F703 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
$t0 = __loadI32($l0 + 92);
$l3 = $t0;
$t1 = ($l3 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 8);
$l4 = $t2;
$l5 = $l3;
$t3 = !__ltu64($l5, $l4);
if ($t3) { break 1; }
$t4 = __loadI32($l1);
$l6 = $t4;
do {
do {
$t5 = __loadI64($l1 + 16);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l7 = 0;
break 2;
} while (false);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l4);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l6);
F148::run(($l2 + 120) & 0xFFFFFFFF, $l4, $l4, 1108228567);
$t7 = __loadI32($l2 + 120);
$l6 = $t7;
$t8 = __loadI64($l2 + 128);
$l4 = $t8;
$t9 = __loadI64($l2 + 136);
$l8 = $t9;
__storeI64($l1 + 16, $l8);
__storeI64($l1 + 8, $l4);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l6);
$l7 = (int)(($l8 === 0));
} while (false);
$l9 = ($l6 + (__mul32($l3, 696))) & 0xFFFFFFFF;
$t10 = __loadI328U($l9);
$l10 = $t10;
__storeI328($l9, 0);
$t11 = ($l10 === 0);
if ($t11) { break 1; }
$t12 = __loadI32($l9 + 108);
$l10 = $t12;
__copy($__bloodpdfEngineM, ($l2 + 21) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 99);
$t13 = !__ltu64($l5, $l4);
if ($t13) { break 2; }
do {
do {
$t14 = $l7;
if ($t14) { break 1; }
$l3 = ($l6 + (__mul32($l3, 696))) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l4);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l6);
F148::run(($l2 + 120) & 0xFFFFFFFF, $l4, $l4, 1108228567);
$t15 = __loadI32($l2 + 120);
$l9 = $t15;
$t16 = __loadI64($l2 + 128);
$l4 = $t16;
$t17 = __loadI64($l2 + 136);
__storeI64($l1 + 16, $t17);
__storeI64($l1 + 8, $l4);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l9);
$l3 = ($l9 + (__mul32($l3, 696))) & 0xFFFFFFFF;
$t18 = __loadI328U($l3);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
F705::run($l3);
} while (false);
__storeI328($l3, 1);
__copy($__bloodpdfEngineM, ($l3 + 1) & 0xFFFFFFFF, ($l2 + 14) & 0xFFFFFFFF, 106);
__storeI32($l3 + 108, $l10);
__storeI328($l3 + 107, 1);
} while (false);
$t20 = __loadI32($l0 + 32);
$l9 = $t20;
$l3 = 0;
$t21 = __loadI64($l0 + 40);
$l5 = $t21;
$l8 = $l5;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l5 === $l4);
if ($t22) { break 2; }
$t23 = !__ltu64($l4, $l8);
if ($t23) { break 4; }
do {
$t24 = __loadI64($l0 + 48);
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
__storeI64($l2 + 136, 0);
__storeI64($l2 + 128, $l8);
__storeI32($l2 + 124, 0);
__storeI32($l2 + 120, $l9);
F477::run(($l2 + 120) & 0xFFFFFFFF, $l8, $l8, 1108228567);
$t26 = __loadI32($l2 + 120);
$l9 = $t26;
$t27 = __loadI64($l2 + 128);
$l8 = $t27;
$t28 = __loadI64($l2 + 136);
__storeI64($l0 + 48, $t28);
__storeI64($l0 + 40, $l8);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l9);
} while (false);
F703::run(($l9 + $l3) & 0xFFFFFFFF, $l1);
$l4 = __add64($l4, 1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
return;
} while (false);
F48::run(554114283, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(554114283, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
