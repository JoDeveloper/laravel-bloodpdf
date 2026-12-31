<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1665 {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI328U($l6 + 2869);
F1476::run(($l7 + 24) & 0xFFFFFFFF, $l3, $t0, ($l6 + 2208) & 0xFFFFFFFF);
$t1 = __loadI64($l7 + 40);
$l8 = $t1;
__storeI64($l7 + 136, $l8);
$t2 = __loadI64($l7 + 32);
__storeI64($l7 + 128, $t2);
$t3 = __loadI64($l7 + 24);
__storeI64($l7 + 120, $t3);
$t4 = __loadI328U($l6 + 2871);
$l3 = $t4;
$t5 = __loadF64($l6 + 2672);
F1227::run($l7, ($l7 + 120) & 0xFFFFFFFF, $l3, $t5);
$t6 = __loadI64($l7 + 16);
$l9 = $t6;
__storeI64($l7 + 112, $l9);
$t7 = __loadI64($l7 + 8);
__storeI64($l7 + 104, $t7);
$t8 = __loadI64($l7);
__storeI64($l7 + 96, $t8);
do {
$t9 = ($l8 < 1);
if ($t9) { break 1; }
F61::run(($l7 + 120) & 0xFFFFFFFF);
} while (false);
F1362::run(($l7 + 72) & 0xFFFFFFFF, ($l7 + 96) & 0xFFFFFFFF);
do {
$t10 = ($l9 < 1);
if ($t10) { break 1; }
F61::run(($l7 + 96) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 64, 0);
__storeI64($l7 + 56, 0);
__storeI64($l7 + 48, 0);
do {
do {
$t11 = __loadI64($l7 + 80);
$l10 = $t11;
$t12 = ($l10 !== 0);
if ($t12) { break 1; }
do {
$t13 = __loadI64($l7 + 88);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l7 + 72);
F70::run($t15);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
do {
do {
do {
do {
$t16 = (($l3 & 6) === 2);
if ($t16) { break 1; }
$l11 = 1;
$l12 = $l3 & 255;
$t17 = ($l12 === 5);
if ($t17) { break 2; }
$t18 = __loadI32($l7 + 72);
$l13 = $t18;
$t19 = ($l12 !== 4);
if ($t19) { break 4; }
$l11 = (int)(($l12 !== 1));
$l14 = 0;
break 3;
} while (false);
$l11 = (int)((($l3 & 255) !== 2));
} while (false);
$l14 = 1;
$t20 = __loadI32($l7 + 72);
$l13 = $t20;
} while (false);
$l15 = __add64($l10, 1);
$l16 = 1;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = __add64($l17, -1);
$l19 = __sub64($l17, ((__ltu64($l10, $l17)) ? $l17 : $l10));
$l3 = ($l13 + (((($l17 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = $l10;
$l9 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t21 = ($l18 === $l8);
if ($t21) { break 1; }
$l20 = (int)(($l17 === $l8));
$t22 = ($l20 === 0);
if ($t22) { break 2; }
$l8 = $l15;
$l9 = $l10;
break 4;
} while (false);
do {
$t23 = __loadI64($l7 + 88);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
F70::run($l13);
} while (false);
$t25 = __loadI64($l7 + 64);
__storeI64($l0 + 16, $t25);
$t26 = __loadI64($l7 + 56);
__storeI64($l0 + 8, $t26);
$t27 = __loadI64($l7 + 48);
__storeI64($l0, $t27);
break 7;
} while (false);
$t28 = ((__add64($l19, $l9)) === 0);
if ($t28) { break 3; }
$l8 = __add64($l8, -1);
$l9 = __add64($l9, 1);
$t29 = __loadI32($l3);
$l12 = $t29;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$t30 = ($l12 !== 10);
if ($t30) { continue 1; }
break;
}
$l8 = __add64($l17, $l9);
$l9 = __add64($l8, -1);
} while (false);
F1844::run($l1, $l2, $l13, $l10, $l17, $l9, $l4, $l5, $l6, $l14, $l11, $l20, $l16, ($l7 + 48) & 0xFFFFFFFF);
$l16 = 0;
$l17 = $l8;
continue 2;
} while (false);
break;
}
F41::run(1978060233, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1844::run($l1, $l2, $l13, $l10, 0, $l10, $l4, $l5, $l6, 0, (int)((($l3 & 255) !== 1)), 1, 1, ($l7 + 48) & 0xFFFFFFFF);
do {
$t31 = __loadI64($l7 + 88);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
F70::run($l13);
} while (false);
$t33 = __loadI64($l7 + 64);
__storeI64($l0 + 16, $t33);
$t34 = __loadI64($l7 + 56);
__storeI64($l0 + 8, $t34);
$t35 = __loadI64($l7 + 48);
__storeI64($l0, $t35);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 144) & 0xFFFFFFFF;
}
}
