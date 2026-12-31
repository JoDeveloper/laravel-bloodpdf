<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F357 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 3120) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = $l2 & 1;
if ($t0) { break 1; }
$t1 = ($l3 !== 0);
if ($t1) { break 1; }
$t2 = (($l4 & 255) === 0);
if ($t2) { break 1; }
do {
$t3 = __loadI32($l1 + 92);
$l2 = $t3;
$t4 = ($l2 === 4294967295);
if ($t4) { break 1; }
$t5 = __loadI64($l0 + 4736);
$l7 = $t5;
$l3 = $l2;
$t6 = !__ltu64($l3, $l7);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 4728);
$l4 = $t7;
$t8 = __loadI328U((($l4 + (__mul32($l2, 672))) & 0xFFFFFFFF));
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = (((int)(($l5 <= (0.0)))) === 0);
if ($t10) { break 2; }
do {
do {
$t11 = __loadI64($l0 + 4744);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l1 = ($l4 + (__mul32($l2, 672))) & 0xFFFFFFFF;
__storeI328($l1, 0);
break 2;
} while (false);
__storeI64($l6 + 3096, 0);
__storeI64($l6 + 3112, 0);
__storeI64($l6 + 3104, $l7);
__storeI32($l6 + 3096, $l4);
F255::run(($l6 + 3096) & 0xFFFFFFFF, $l7, $l7, 156972943);
$t13 = __loadI32($l6 + 3096);
$l1 = $t13;
__storeI32($l0 + 4728, $l1);
$t14 = __loadI64($l6 + 3104);
__storeI64($l0 + 4736, $t14);
$t15 = __loadI64($l6 + 3112);
__storeI64($l0 + 4744, $t15);
$l1 = ($l1 + (__mul32($l2, 672))) & 0xFFFFFFFF;
$t16 = __loadI328U($l1);
$l4 = $t16;
__storeI328($l1, 0);
$t17 = ($l4 === 0);
if ($t17) { break 3; }
} while (false);
$t18 = __loadI64($l1 + 104);
$l7 = $t18;
__copy($__bloodpdfEngineM, ($l6 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 96);
do {
$t19 = __loadI64($l0 + 4736);
$l8 = $t19;
$t20 = !__ltu64($l3, $l8);
if ($t20) { break 1; }
$t21 = __loadI32($l0 + 4728);
$l1 = $t21;
do {
$t22 = __loadI64($l0 + 4744);
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
__storeI64($l6 + 3072, 0);
__storeI64($l6 + 3088, 0);
__storeI64($l6 + 3080, $l8);
__storeI32($l6 + 3072, $l1);
F255::run(($l6 + 3072) & 0xFFFFFFFF, $l8, $l8, 156972943);
$t24 = __loadI32($l6 + 3072);
$l1 = $t24;
__storeI32($l0 + 4728, $l1);
$t25 = __loadI64($l6 + 3080);
__storeI64($l0 + 4736, $t25);
$t26 = __loadI64($l6 + 3088);
__storeI64($l0 + 4744, $t26);
} while (false);
$l3 = __shru64($l7, 8);
do {
$l2 = ($l1 + (__mul32($l2, 672))) & 0xFFFFFFFF;
$t27 = __loadI328U($l2);
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
F856::run($l2);
} while (false);
__storeI328($l2, 1);
__copy($__bloodpdfEngineM, ($l2 + 1) & 0xFFFFFFFF, ($l6 + 9) & 0xFFFFFFFF, 103);
__storeI648((($l2 + 111) & 0xFFFFFFFF), __shru64($l3, 48));
__storeI6416((($l2 + 109) & 0xFFFFFFFF), __shru64($l3, 32));
__storeI6432($l2 + 105, $l3);
__storeI328($l2 + 104, 1);
break 3;
} while (false);
F41::run(78486471, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = (((int)(($l5 <= (0.0)))) === 0);
if ($t29) { break 1; }
$l9 = ($l0 + 3464) & 0xFFFFFFFF;
$l10 = ($l6 + 2632) & 0xFFFFFFFF;
$l11 = ($l6 + 2664) & 0xFFFFFFFF;
$t30 = __loadI64($l1 + 40);
$l7 = $t30;
$l2 = 84;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l7 === $l3);
if ($t31) { break 3; }
do {
$t32 = __loadI64($l1 + 40);
$l8 = $t32;
$t33 = !__ltu64($l3, $l8);
if ($t33) { break 1; }
$t34 = __loadI64($l0 + 3728);
$t35 = __loadI32($l1 + 32);
$l12 = $t35;
$t36 = __loadI32((($l12 + $l2) & 0xFFFFFFFF));
$l4 = $t36;
$t37 = !__ltu64($l4, $t34);
if ($t37) { break 3; }
do {
$t38 = __loadI32($l0 + 3720);
$l13 = ($t38 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t39 = __loadI328U($l13 + 2532);
$t40 = $t39;
if ($t40) { break 1; }
$t41 = __loadI328U($l13 + 2564);
$t42 = ($t41 < 2);
if ($t42) { break 1; }
F365::run(($l6 + 112) & 0xFFFFFFFF, $l9, $l4);
$t43 = __loadI64($l11 + 8);
__storeI64($l10 + 8, $t43);
$t44 = __loadI64($l11);
__storeI64($l10, $t44);
$t45 = F168::run($l9, ($l6 + 112) & 0xFFFFFFFF);
$l4 = $t45;
do {
$t46 = __loadI64($l1 + 48);
$t47 = ($t46 !== 0);
if ($t47) { break 1; }
__storeI64($l6 + 3048, 0);
__storeI64($l6 + 3064, 0);
__storeI64($l6 + 3056, $l8);
__storeI32($l6 + 3048, $l12);
F353::run(($l6 + 3048) & 0xFFFFFFFF, $l8, $l8, 156972943);
$t48 = __loadI32($l6 + 3048);
$l12 = $t48;
__storeI32($l1 + 32, $l12);
$t49 = __loadI64($l6 + 3056);
__storeI64($l1 + 40, $t49);
$t50 = __loadI64($l6 + 3064);
__storeI64($l1 + 48, $t50);
} while (false);
__storeI32((($l12 + $l2) & 0xFFFFFFFF), $l4);
} while (false);
$l3 = __add64($l3, 1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(78486471, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(78486471, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3120) & 0xFFFFFFFF;
}
}
