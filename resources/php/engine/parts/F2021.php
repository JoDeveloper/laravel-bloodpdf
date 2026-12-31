<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2021 {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = __ltu64($l6, 2);
if ($t2) { break 1; }
$t3 = __loadI64($l3 + 16);
$l7 = $t3;
$t4 = __loadI64($l3 + 8);
$t5 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t4) !== $l6);
if ($t5) { break 1; }
do {
do {
$t6 = __loadI64($l1 + 16);
$l8 = $t6;
$t7 = __loadI64($l1 + 8);
$l9 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t7;
$t8 = __ltu64($l9, $l6);
if ($t8) { break 1; }
$t9 = __loadI32($l2);
$t10 = __loadI32($l3);
$l10 = (($l7 < -6917529027641081856)) ? $l3 : $t10;
$t11 = F20::run((($l5 < -6917529027641081856)) ? $l2 : $t9, $l10, ($l6 & 0xFFFFFFFF));
$t12 = ($t11 === 0);
if ($t12) { break 1; }
F2022::run(($l4 + 80) & 0xFFFFFFFF, $l1, 0, $l9, $l2);
do {
$t13 = __loadI64($l4 + 80);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l4 + 88);
$l5 = $t15;
$t16 = ($l5 !== $l9);
if ($t16) { break 3; }
} while (false);
$t17 = __loadI64($l1 + 16);
$l7 = $t17;
__storeI64($l4 + 136, $l7);
$t18 = __loadI64($l1 + 8);
__storeI64($l4 + 128, $t18);
$t19 = __loadI64($l1);
__storeI64($l4 + 120, $t19);
do {
do {
$t20 = ($l7 > 0);
if ($t20) { break 1; }
$t21 = ($l7 !== -5764607523034234880);
if ($t21) { break 2; }
} while (false);
F179::run(($l4 + 120) & 0xFFFFFFFF);
$t22 = __loadI64($l4 + 136);
$l7 = $t22;
} while (false);
$t23 = __loadI64($l4 + 128);
$l9 = $t23;
$t24 = __loadI32($l4 + 124);
$l1 = $t24;
$t25 = __loadI32($l4 + 120);
$l3 = $t25;
break 5;
} while (false);
$t26 = __loadI64($l1 + 16);
$l7 = $t26;
__storeI64($l4 + 160, $l7);
$t27 = __loadI64($l1 + 8);
__storeI64($l4 + 152, $t27);
$t28 = __loadI64($l1);
__storeI64($l4 + 144, $t28);
do {
do {
$t29 = ($l7 > 0);
if ($t29) { break 1; }
$t30 = ($l7 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F179::run(($l4 + 144) & 0xFFFFFFFF);
$t31 = __loadI64($l4 + 160);
$l7 = $t31;
} while (false);
$t32 = __loadI64($l4 + 152);
$l9 = $t32;
$t33 = __loadI32($l4 + 148);
$l1 = $t33;
$t34 = __loadI32($l4 + 144);
$l3 = $t34;
break 4;
} while (false);
$t35 = __loadI32($l1);
$l11 = (($l8 < -6917529027641081856)) ? $l1 : $t35;
$t36 = __ltu64(23, $l9);
if ($t36) { break 2; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t37 = ($l3 !== 24);
if ($t37) { break 1; }
$t38 = __loadI64($l4 + 112);
__storeI64($l4 + 184, $t38);
$t39 = __loadI64($l4 + 104);
__storeI64($l4 + 176, $t39);
$t40 = __loadI64($l4 + 96);
__storeI64($l4 + 168, $t40);
F2017::run(($l4 + 168) & 0xFFFFFFFF, 0, $l11, $l9, 0, $l9);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = !__ltu64($l5, $l9);
if ($t41) { break 2; }
F2017::run(($l4 + 168) & 0xFFFFFFFF, $l5, $l10, $l6, 0, $l6);
F2022::run($l4, $l1, __add64($l5, $l6), $l9, $l2);
$t42 = __loadI64($l4 + 8);
$t43 = __loadI64($l4);
$l5 = (($t43 === 0)) ? $l9 : $t42;
continue 1;
}
} while (false);
F2018::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 168) & 0xFFFFFFFF, $l9, 4284111841);
$t44 = __loadI64($l4 + 32);
$l7 = $t44;
$t45 = __loadI64($l4 + 24);
$l9 = $t45;
$t46 = __loadI32($l4 + 20);
$l1 = $t46;
$t47 = __loadI32($l4 + 16);
$l3 = $t47;
break 5;
} while (false);
__storeI328((((($l4 + 96) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF), 0);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F42::run(2142055920);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F138::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 0, $l9, 1, 4284111841);
$t48 = !__ltu64($l9, 4294967296);
if ($t48) { break 2; }
$t49 = __loadI32($l4 + 56);
$l3 = $t49;
$t50 = __loadI64($l4 + 72);
$l7 = $t50;
do {
$l12 = ($l9 & 0xFFFFFFFF);
$t51 = ($l12 === 0);
if ($t51) { break 1; }
__copy($__bloodpdfEngineM, $l3, $l11, $l12);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = !__ltu64($l5, $l9);
if ($t52) { break 2; }
F2016::run($l3, $l9, $l5, $l10, $l6, 0, $l6);
F2022::run(($l4 + 40) & 0xFFFFFFFF, $l1, __add64($l5, $l6), $l9, $l2);
$t53 = __loadI64($l4 + 48);
$t54 = __loadI64($l4 + 40);
$l5 = (($t54 === 0)) ? $l9 : $t53;
continue 1;
}
} while (false);
$l1 = 0;
} while (false);
__storeI32($l0, $l3);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l9);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
return;
} while (false);
F41::run(2142055920, 111);
throw new \RuntimeException('wasm trap: unreachable');
}
}
