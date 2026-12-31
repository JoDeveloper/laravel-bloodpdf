<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2019 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = (($l2 & 255) === ($l3 & 255));
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 16);
$l5 = $t1;
$t2 = __loadI64($l1 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t2;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l1);
$l7 = (($l5 < -6917529027641081856)) ? $l1 : $t4;
$t5 = F2015::run($l7, $l6, 0, $l6, $l2);
$t6 = ($t5 !== $l6);
if ($t6) { break 2; }
$t7 = __loadI64($l1 + 16);
$l5 = $t7;
__storeI64($l4 + 96, $l5);
$t8 = __loadI64($l1 + 8);
__storeI64($l4 + 88, $t8);
$t9 = __loadI64($l1);
__storeI64($l4 + 80, $t9);
do {
do {
$t10 = ($l5 > 0);
if ($t10) { break 1; }
$t11 = ($l5 !== -5764607523034234880);
if ($t11) { break 2; }
} while (false);
F179::run(($l4 + 80) & 0xFFFFFFFF);
$t12 = __loadI64($l4 + 96);
$l5 = $t12;
} while (false);
$t13 = __loadI64($l4 + 88);
$l8 = $t13;
$t14 = __loadI32($l4 + 84);
$l2 = $t14;
$t15 = __loadI32($l4 + 80);
$l1 = $t15;
break 3;
} while (false);
$t16 = __loadI64($l1 + 16);
$l5 = $t16;
__storeI64($l4 + 120, $l5);
$t17 = __loadI64($l1 + 8);
__storeI64($l4 + 112, $t17);
$t18 = __loadI64($l1);
__storeI64($l4 + 104, $t18);
do {
do {
$t19 = ($l5 > 0);
if ($t19) { break 1; }
$t20 = ($l5 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F179::run(($l4 + 104) & 0xFFFFFFFF);
$t21 = __loadI64($l4 + 120);
$l5 = $t21;
} while (false);
$t22 = __loadI64($l4 + 112);
$l8 = $t22;
$t23 = __loadI32($l4 + 108);
$l2 = $t23;
$t24 = __loadI32($l4 + 104);
$l1 = $t24;
break 2;
} while (false);
__storeI64($l4 + 168, $l6);
__storeI32($l4 + 160, $l7);
__storeI64($l4 + 152, $l6);
__storeI328($l4 + 151, $l2);
__storeI328($l4 + 150, $l3);
__storeI32($l4 + 144, ($l4 + 150) & 0xFFFFFFFF);
__storeI32($l4 + 140, ($l4 + 151) & 0xFFFFFFFF);
__storeI32($l4 + 136, ($l4 + 152) & 0xFFFFFFFF);
__storeI32($l4 + 132, ($l4 + 160) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t25 = __ltu64(23, $l6);
if ($t25) { break 1; }
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l1 === 24);
if ($t26) { break 3; }
__storeI328((((($l4 + 176) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF), 0);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F138::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 0, $l6, 1, 2095534377);
$t27 = __loadI64($l4 + 64);
$t28 = __ltu64($t27, $l6);
if ($t28) { break 3; }
$t29 = __loadI64($l4 + 72);
$l5 = $t29;
$t30 = __loadI64($l4 + 56);
$l9 = $t30;
$l1 = ($l9 & 0xFFFFFFFF);
$t31 = F2020::run($l1, $l6, ($l4 + 132) & 0xFFFFFFFF);
$l8 = $t31;
$t32 = __ltu64($l6, $l8);
if ($t32) { break 2; }
do {
$t33 = ($l8 !== 0);
if ($t33) { break 1; }
F70::run($l9 & 4294967295);
$l8 = 0;
$l2 = 0;
$l1 = 309776;
$l5 = 0;
break 6;
} while (false);
do {
$t34 = __ltu64(23, $l8);
if ($t34) { break 1; }
F2018::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l8, 2095534377);
$t35 = __loadI64($l4 + 48);
$l5 = $t35;
$t36 = __loadI64($l4 + 40);
$l8 = $t36;
$t37 = __loadI32($l4 + 36);
$l2 = $t37;
$t38 = __loadI32($l4 + 32);
$l1 = $t38;
F70::run($l9 & 4294967295);
break 6;
} while (false);
$l2 = 0;
break 5;
} while (false);
$t39 = __loadI64($l4 + 192);
__storeI64($l4 + 216, $t39);
$t40 = __loadI64($l4 + 184);
__storeI64($l4 + 208, $t40);
$t41 = __loadI64($l4 + 176);
__storeI64($l4 + 200, $t41);
$t42 = F2020::run(($l4 + 200) & 0xFFFFFFFF, $l6, ($l4 + 132) & 0xFFFFFFFF);
$l5 = $t42;
$t43 = !__ltu64($l6, $l5);
if ($t43) { break 3; }
F45::run(1047767188, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F70::run($l9 & 4294967295);
F45::run(1047767188, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1047767188, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2018::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF, $l5, 2095534377);
$t44 = __loadI64($l4 + 24);
$l5 = $t44;
$t45 = __loadI64($l4 + 16);
$l8 = $t45;
$t46 = __loadI32($l4 + 12);
$l2 = $t46;
$t47 = __loadI32($l4 + 8);
$l1 = $t47;
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
}
}
