<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2099 {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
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
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t4;
$t5 = !__ltu64($l8, $l6);
if ($t5) { break 1; }
do {
$t6 = __loadI64($l1 + 16);
$l9 = $t6;
$t7 = __loadI64($l1 + 8);
$l5 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t7;
$t8 = !__ltu64($l5, $l6);
if ($t8) { break 1; }
$t9 = __loadI64($l1 + 16);
$l7 = $t9;
__storeI64($l4 + 160, $l7);
$t10 = __loadI64($l1 + 8);
__storeI64($l4 + 152, $t10);
$t11 = __loadI64($l1);
__storeI64($l4 + 144, $t11);
do {
do {
$t12 = ($l7 > 0);
if ($t12) { break 1; }
$t13 = ($l7 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F179::run(($l4 + 144) & 0xFFFFFFFF);
$t14 = __loadI64($l4 + 160);
$l7 = $t14;
} while (false);
$t15 = __loadI64($l4 + 152);
$l9 = $t15;
$t16 = __loadI32($l4 + 148);
$l1 = $t16;
$t17 = __loadI32($l4 + 144);
$l3 = $t17;
break 5;
} while (false);
F2022::run(($l4 + 80) & 0xFFFFFFFF, $l1, 0, $l5, $l2);
do {
do {
$t18 = __loadI64($l4 + 80);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = __loadI64($l4 + 88);
$l10 = $t20;
$t21 = ($l10 !== $l5);
if ($t21) { break 2; }
} while (false);
$t22 = __loadI64($l1 + 16);
$l7 = $t22;
__storeI64($l4 + 136, $l7);
$t23 = __loadI64($l1 + 8);
__storeI64($l4 + 128, $t23);
$t24 = __loadI64($l1);
__storeI64($l4 + 120, $t24);
do {
do {
$t25 = ($l7 > 0);
if ($t25) { break 1; }
$t26 = ($l7 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F179::run(($l4 + 120) & 0xFFFFFFFF);
$t27 = __loadI64($l4 + 136);
$l7 = $t27;
} while (false);
$t28 = __loadI64($l4 + 128);
$l9 = $t28;
$t29 = __loadI32($l4 + 124);
$l1 = $t29;
$t30 = __loadI32($l4 + 120);
$l3 = $t30;
break 5;
} while (false);
$t31 = __loadI32($l3);
$l11 = (($l7 < -6917529027641081856)) ? $l3 : $t31;
$t32 = __loadI32($l1);
$l12 = (($l9 < -6917529027641081856)) ? $l1 : $t32;
$t33 = __ltu64(23, $l5);
if ($t33) { break 3; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t34 = ($l3 !== 24);
if ($t34) { break 1; }
$t35 = __loadI64($l4 + 112);
__storeI64($l4 + 184, $t35);
$t36 = __loadI64($l4 + 104);
__storeI64($l4 + 176, $t36);
$t37 = __loadI64($l4 + 96);
__storeI64($l4 + 168, $t37);
F2017::run(($l4 + 168) & 0xFFFFFFFF, 0, $l12, $l5, 0, $l10);
$l7 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F2017::run(($l4 + 168) & 0xFFFFFFFF, $l10, $l11, $l8, 0, $l8);
$l9 = __add64($l7, $l6);
F2022::run(($l4 + 24) & 0xFFFFFFFF, $l1, $l9, $l5, $l2);
$l10 = __add64($l10, $l8);
$t38 = __loadI64($l4 + 32);
$t39 = __loadI64($l4 + 24);
$l7 = (($t39 === 0)) ? $l5 : $t38;
$l13 = __sub64($l7, $l9);
F2017::run(($l4 + 168) & 0xFFFFFFFF, $l10, $l12, $l5, $l9, $l13);
$l10 = __add64($l13, $l10);
$t40 = ($l7 !== $l5);
if ($t40) { continue 1; }
break;
}
$t41 = !__ltu64($l10, 25);
if ($t41) { break 4; }
F803::run($l4, ($l4 + 168) & 0xFFFFFFFF, $l10, 2485271981);
$t42 = __loadI64($l4 + 16);
$l7 = $t42;
$t43 = __loadI64($l4 + 8);
$l9 = $t43;
$t44 = __loadI32($l4 + 4);
$l1 = $t44;
$t45 = __loadI32($l4);
$l3 = $t45;
break 6;
} while (false);
__storeI328((((($l4 + 96) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF), 0);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F42::run(1242635990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1242635990, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F138::run(($l4 + 56) & 0xFFFFFFFF, 0, 0, 0, 0, $l5, 1, 2485271981);
$t46 = __loadI64($l4 + 64);
$l14 = $t46;
$t47 = __ltu64($l14, $l5);
if ($t47) { break 2; }
$t48 = __loadI64($l4 + 72);
$l7 = $t48;
$t49 = __loadI64($l4 + 56);
$l15 = $t49;
$l3 = ($l15 & 0xFFFFFFFF);
F2016::run($l3, $l5, 0, $l12, $l5, 0, $l10);
do {
$l16 = (int)(($l8 === 0));
$t50 = $l16;
if ($t50) { break 1; }
F2016::run($l3, $l5, $l10, $l11, $l8, 0, $l8);
} while (false);
$l9 = __add64($l10, $l8);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l10, $l6);
F2022::run(($l4 + 40) & 0xFFFFFFFF, $l1, $l13, $l5, $l2);
do {
$t51 = __loadI64($l4 + 48);
$t52 = __loadI64($l4 + 40);
$l10 = (($t52 === 0)) ? $l5 : $t51;
$t53 = ($l13 === $l10);
if ($t53) { break 1; }
$l17 = __sub64($l10, $l13);
F2016::run($l3, $l5, $l9, $l12, $l5, $l13, $l17);
$l9 = __add64($l17, $l9);
} while (false);
do {
$t54 = ($l10 === $l5);
if ($t54) { break 1; }
$t55 = $l16;
if ($t55) { continue 2; }
F2016::run($l3, $l5, $l9, $l11, $l8, 0, $l8);
$l9 = __add64($l9, $l8);
continue 2;
} while (false);
break;
}
$t56 = __ltu64($l14, $l9);
if ($t56) { break 3; }
do {
$t57 = ($l9 !== 0);
if ($t57) { break 1; }
F70::run($l15 & 4294967295);
$l3 = 0;
$l7 = 0;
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
F41::run(1242635990, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1242635990, 233);
throw new \RuntimeException('wasm trap: unreachable');
}
}
