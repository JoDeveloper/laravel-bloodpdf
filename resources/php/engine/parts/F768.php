<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F768 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l6 = ($__bloodpdfEngineG0 - 3264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = $l2 & 1;
if ($t0) { break 1; }
$t1 = ($l3 !== 0);
if ($t1) { break 1; }
$t2 = (($l4 & 255) === 0);
if ($t2) { break 1; }
do {
do {
$t3 = __loadI32($l1 + 92);
$l2 = $t3;
$t4 = ($l2 === 4294967295);
if ($t4) { break 1; }
$t5 = __loadI64($l0 + 6312);
$l3 = $t5;
$l7 = $l2;
$t6 = !__ltu64($l7, $l3);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 6304);
$l4 = $t7;
$t8 = __loadI328U((($l4 + (__mul32($l2, 696))) & 0xFFFFFFFF));
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = (((int)(($l5 <= (0.0)))) === 0);
if ($t10) { break 3; }
do {
$t11 = __loadI64($l0 + 6320);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$l8 = 0;
$l9 = ($l4 + (__mul32($l2, 696))) & 0xFFFFFFFF;
__storeI328($l9, 0);
$t13 = __loadI64($l9 + 104);
$l10 = $t13;
break 3;
} while (false);
__storeI64($l6 + 3256, 0);
__storeI64($l6 + 3248, $l3);
__storeI32($l6 + 3244, 0);
__storeI32($l6 + 3240, $l4);
F148::run(($l6 + 3240) & 0xFFFFFFFF, $l3, $l3, 156972943);
$t14 = __loadI32($l6 + 3240);
$l4 = $t14;
$t15 = __loadI64($l6 + 3248);
$l3 = $t15;
$t16 = __loadI64($l6 + 3256);
$l11 = $t16;
__storeI64($l0 + 6320, $l11);
__storeI64($l0 + 6312, $l3);
__storeI32($l0 + 6308, 0);
__storeI32($l0 + 6304, $l4);
$l9 = ($l4 + (__mul32($l2, 696))) & 0xFFFFFFFF;
$t17 = __loadI328U($l9);
$l8 = $t17;
__storeI328($l9, 0);
$t18 = ($l8 === 0);
if ($t18) { break 3; }
$t19 = __loadI64($l9 + 104);
$l10 = $t19;
$l8 = (int)(($l11 === 0));
break 2;
} while (false);
$l12 = ($l0 + 4992) & 0xFFFFFFFF;
$l13 = ($l6 + 2808) & 0xFFFFFFFF;
$l14 = ($l6 + 2840) & 0xFFFFFFFF;
$t20 = __loadI32($l1 + 32);
$l15 = $t20;
$t21 = __loadI64($l1 + 40);
$l7 = $t21;
$l11 = $l7;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (__ltu64($l3, $l11)) ? $l11 : $l3;
$l4 = ($l3 & 0xFFFFFFFF);
$l2 = ((($l15 + (__mul32($l4, 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF;
$t22 = __loadI32($l0 + 5256);
$l16 = $t22;
$t23 = __loadI32($l0 + 5248);
$l17 = $t23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l7 === $l3);
if ($t24) { break 4; }
do {
do {
do {
$t25 = ($l10 === $l3);
if ($t25) { break 1; }
$t26 = __loadI32($l2);
$l9 = $t26;
$t27 = ($l9 >= $l16);
if ($t27) { break 2; }
$l3 = __add64($l3, 1);
$l8 = ($l17 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t28 = __loadI328U((($l8 + 2708) & 0xFFFFFFFF));
$t29 = $t28;
if ($t29) { break 3; }
$t30 = __loadI328U((($l8 + 2740) & 0xFFFFFFFF));
$t31 = ($t30 < 2);
if ($t31) { break 3; }
F500::run(($l6 + 112) & 0xFFFFFFFF, $l12, $l9);
$t32 = __loadI64($l14 + 8);
__storeI64($l13 + 8, $t32);
$t33 = __loadI64($l14);
__storeI64($l13, $t33);
$t34 = F139::run($l12, ($l6 + 112) & 0xFFFFFFFF);
$l2 = $t34;
do {
$t35 = __loadI64($l1 + 48);
$t36 = ($t35 !== 0);
if ($t36) { break 1; }
__storeI64($l6 + 3256, 0);
__storeI64($l6 + 3248, $l11);
__storeI32($l6 + 3244, 0);
__storeI32($l6 + 3240, $l15);
F477::run(($l6 + 3240) & 0xFFFFFFFF, $l11, $l11, 156972943);
$t37 = __loadI32($l6 + 3240);
$l15 = $t37;
$t38 = __loadI64($l6 + 3248);
$l11 = $t38;
$t39 = __loadI64($l6 + 3256);
__storeI64($l1 + 48, $t39);
__storeI64($l1 + 40, $l11);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, $l15);
} while (false);
__storeI32((((($l15 + (__mul32($l4, 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF), $l2);
continue 5;
} while (false);
F48::run(78486471, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(78486471, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 16) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 96);
do {
$t40 = __ltu64($l7, $l3);
if ($t40) { break 1; }
F48::run(78486471, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = __shru64($l10, 8);
do {
do {
$t41 = $l8;
if ($t41) { break 1; }
$l2 = ($l4 + (__mul32($l2, 696))) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l6 + 3256, 0);
__storeI64($l6 + 3248, $l3);
__storeI32($l6 + 3244, 0);
__storeI32($l6 + 3240, $l4);
F148::run(($l6 + 3240) & 0xFFFFFFFF, $l3, $l3, 156972943);
$t42 = __loadI32($l6 + 3240);
$l4 = $t42;
$t43 = __loadI64($l6 + 3248);
$l3 = $t43;
$t44 = __loadI64($l6 + 3256);
__storeI64($l0 + 6320, $t44);
__storeI64($l0 + 6312, $l3);
__storeI32($l0 + 6308, 0);
__storeI32($l0 + 6304, $l4);
$l2 = ($l4 + (__mul32($l2, 696))) & 0xFFFFFFFF;
$t45 = __loadI328U($l2);
$t46 = ($t45 !== 1);
if ($t46) { break 1; }
F705::run($l2);
} while (false);
__storeI328($l2, 1);
__copy($__bloodpdfEngineM, ($l2 + 1) & 0xFFFFFFFF, ($l6 + 9) & 0xFFFFFFFF, 103);
__storeI648((($l2 + 111) & 0xFFFFFFFF), __shru64($l7, 48));
__storeI6416((($l2 + 109) & 0xFFFFFFFF), __shru64($l7, 32));
__storeI6432($l2 + 105, $l7);
__storeI328($l2 + 104, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3264) & 0xFFFFFFFF;
}
}
