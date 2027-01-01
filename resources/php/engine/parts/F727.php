<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F727 {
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l6 = ($__bloodpdfEngineG0 - 1888) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
$t0 = __loadI328U($l0 + 2808);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 6876);
$t3 = $t2;
if ($t3) { break 1; }
$l7 = ($l0 + 2808) & 0xFFFFFFFF;
$t4 = __loadI64($l0 + 6600);
$l8 = $t4;
$t5 = __loadI64($l0 + 6832);
$l9 = $t5;
$l8 = (__ltu64($l8, $l9)) ? $l8 : $l9;
$l10 = (__ltu64($l8, $l1)) ? $l1 : $l8;
$l11 = ((int)(($l2 !== 2294967296))) & ((int)((__s32($l2) < __s32(0))));
$l12 = ($l0 + 2816) & 0xFFFFFFFF;
$l13 = ($l0 + 2809) & 0xFFFFFFFF;
$l14 = ($l0 + 3688) & 0xFFFFFFFF;
$l15 = ($l0 + 5584) & 0xFFFFFFFF;
$l16 = ($l0 + 5832) & 0xFFFFFFFF;
$l17 = ($l0 + 4992) & 0xFFFFFFFF;
$l18 = ($l0 + 6496) & 0xFFFFFFFF;
$l19 = ($l0 + 6304) & 0xFFFFFFFF;
$l20 = ($l1 & 0xFFFFFFFF);
$l2 = __mul32($l20, 920);
$l20 = __mul32($l20, 248);
$l21 = ((($l6 + 32) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l6 + 8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ($l6 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l10 === $l1);
if ($t6) { break 2; }
$t7 = __loadI64($l0 + 6336);
$l8 = $t7;
$t8 = !__ltu64($l1, $l8);
if ($t8) { break 3; }
do {
$t9 = __loadI32($l0 + 6328);
$l24 = $t9;
$t10 = __loadI64((((($l24 + $l2) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$t11 = ($t10 === 0);
if ($t11) { break 1; }
do {
$t12 = __loadI64($l0 + 6344);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l6 + 1880, 0);
__storeI64($l6 + 1872, $l8);
__storeI32($l6 + 1868, 0);
__storeI32($l6 + 1864, $l24);
F561::run(($l6 + 1864) & 0xFFFFFFFF, $l8, $l8, 1760136909);
$t14 = __loadI32($l6 + 1864);
$l24 = $t14;
$t15 = __loadI64($l6 + 1872);
$l8 = $t15;
$t16 = __loadI64($l6 + 1880);
__storeI64($l0 + 6344, $t16);
__storeI64($l0 + 6336, $l8);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l24);
} while (false);
$l24 = ($l24 + $l2) & 0xFFFFFFFF;
$l25 = ($l24 + 592) & 0xFFFFFFFF;
$t17 = __loadI64($l25);
$l8 = $t17;
__storeI64($l25, 0);
$l25 = ($l24 + 600) & 0xFFFFFFFF;
$t18 = __loadI64($l25);
$l9 = $t18;
__storeI64($l25, 0);
$l24 = ($l24 + 608) & 0xFFFFFFFF;
$t19 = __loadI64($l24);
$l26 = $t19;
__storeI64($l24, 0);
__storeI64($l6 + 1856, $l26);
__storeI64($l6 + 1848, $l9);
__storeI64($l6 + 1840, $l8);
$t20 = __loadI64($l0 + 6312);
$l8 = $t20;
F455::run($l18, 0);
$t21 = __loadI64($l0 + 6336);
$t22 = !__ltu64($l1, $t21);
if ($t22) { break 5; }
$t23 = __loadI32($l0 + 6328);
F695::run(($l6 + 936) & 0xFFFFFFFF, ($t23 + $l2) & 0xFFFFFFFF);
F333::run($l18, ($l6 + 1840) & 0xFFFFFFFF, $l17, $l16, $l15, $l19, $l3, $l4, $l5, ($l6 + 936) & 0xFFFFFFFF);
$t24 = __loadI328U($l0 + 2808);
$l24 = $t24;
__storeI328($l0 + 2808, 0);
do {
$t25 = ($l24 === 0);
if ($t25) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 968) & 0xFFFFFFFF, $l12, 872);
do {
do {
do {
do {
do {
$t26 = __loadI64($l0 + 6336);
$t27 = !__ltu64($l1, $t26);
if ($t27) { break 1; }
$t28 = __loadI32($l0 + 6328);
$l24 = ($t28 + $l2) & 0xFFFFFFFF;
$t29 = __loadF64((($l24 + 464) & 0xFFFFFFFF));
$t30 = __loadF64((($l24 + 472) & 0xFFFFFFFF));
$t31 = __loadI328U($l0 + 6900);
$t32 = F697::run($l14, ($l6 + 968) & 0xFFFFFFFF, $t29, $t30, $l18, $l3, $t31);
$l24 = $t32;
__copy($__bloodpdfEngineM, $l23, ($l6 + 968) & 0xFFFFFFFF, 872);
do {
$t33 = __loadI328U($l0 + 2808);
$t34 = ($t33 !== 1);
if ($t34) { break 1; }
F431::run($l7);
} while (false);
__storeI328($l0 + 2808, 1);
__copy($__bloodpdfEngineM, $l13, ($l6 + 57) & 0xFFFFFFFF, 879);
$t35 = __loadI64($l0 + 6600);
$l9 = $t35;
$t36 = $l11;
if ($t36) { break 2; }
$t37 = __ltu64($l1, $l9);
if ($t37) { break 3; }
F48::run(880068454, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = !__ltu64($l1, $l9);
if ($t38) { break 10; }
__storeI64($l21, 0);
__storeI64($l21 + 8, 0);
__storeI32($l6 + 32, $l24);
$t39 = __loadI32($l0 + 6592);
$l24 = $t39;
$l25 = ($l6 + 32) & 0xFFFFFFFF;
$l27 = 120;
$t40 = __loadI64($l0 + 6608);
$t41 = ($t40 === 0);
if ($t41) { break 2; }
break 3;
} while (false);
__storeI64($l22, 0);
__storeI64($l22 + 8, 0);
__storeI32($l6 + 8, $l24);
$t42 = __loadI32($l0 + 6592);
$l24 = $t42;
$l25 = ($l6 + 8) & 0xFFFFFFFF;
$l27 = 144;
$t43 = __loadI64($l0 + 6608);
$t44 = (((int)(($t43 === 0))) === 0);
if ($t44) { break 2; }
} while (false);
__storeI64($l6 + 1880, 0);
__storeI64($l6 + 1872, $l9);
__storeI32($l6 + 1868, 0);
__storeI32($l6 + 1864, $l24);
F698::run(($l6 + 1864) & 0xFFFFFFFF, $l9, $l9, 1760136909);
$t45 = __loadI32($l6 + 1864);
$l24 = $t45;
$t46 = __loadI64($l6 + 1872);
$l9 = $t46;
$t47 = __loadI64($l6 + 1880);
__storeI64($l0 + 6608, $t47);
__storeI64($l0 + 6600, $l9);
__storeI32($l0 + 6596, 0);
__storeI32($l0 + 6592, $l24);
} while (false);
F699::run(((($l24 + $l27) & 0xFFFFFFFF) + $l20) & 0xFFFFFFFF, $l25);
} while (false);
F461::run($l19, $l8);
} while (false);
$l1 = __add64($l1, 1);
$l2 = ($l2 + 920) & 0xFFFFFFFF;
$l20 = ($l20 + 248) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 1888) & 0xFFFFFFFF;
return;
} while (false);
F48::run(880068454, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 114);
throw new \RuntimeException('wasm trap: unreachable');
}
}
