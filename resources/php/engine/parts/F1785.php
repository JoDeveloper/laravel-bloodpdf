<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1785 {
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
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = ($l3 >= 33);
if ($t0) { break 1; }
$l5 = 4294967295;
do {
$t1 = __loadI64($l0 + 1512);
$l6 = $t1;
$t2 = !__ltu64($l1, $l6);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 1504);
$t4 = __loadI32((($t3 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4);
$l5 = $t4;
} while (false);
$l7 = ($l0 + 1360) & 0xFFFFFFFF;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l5 === 4294967295);
if ($t5) { break 2; }
do {
do {
do {
$l9 = $l5;
$t6 = !__ltu64($l9, $l6);
if ($t6) { break 1; }
do {
$t7 = __loadI32($l0 + 1504);
$l3 = ($t7 + (__mul32($l5, 28))) & 0xFFFFFFFF;
$t8 = __loadI328U($l3 + 26);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
F189::run(($l4 + 16) & 0xFFFFFFFF, $l7, $l5);
$t10 = __loadI64($l4 + 32);
$l10 = $t10;
__storeI64($l4 + 56, $l10);
$t11 = __loadI64($l4 + 24);
__storeI64($l4 + 48, $t11);
$t12 = __loadI64($l4 + 16);
__storeI64($l4 + 40, $t12);
$t13 = F980::run(($l4 + 40) & 0xFFFFFFFF);
$l1 = $t13;
do {
$t14 = ($l10 < 1);
if ($t14) { break 1; }
F61::run(($l4 + 40) & 0xFFFFFFFF);
} while (false);
$t15 = $l1 & 1;
if ($t15) { break 1; }
$l1 = 0;
do {
$t16 = __loadI64($l0 + 1344);
$t17 = !__ltu64($l9, $t16);
if ($t17) { break 1; }
$t18 = __loadI32($l0 + 1336);
$t19 = __loadI32((($t18 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t19;
} while (false);
$t20 = __loadI64($l0 + 264);
$t21 = !__ltu64($l1, $t20);
if ($t21) { break 3; }
$t22 = __loadI32($l0 + 256);
$t23 = __loadI328U((($t22 + (__mul32($l1, 2936))) & 0xFFFFFFFF) + 2851);
$t24 = ($t23 !== 19);
if ($t24) { break 1; }
F1785::run($l0, $l5, $l2, $l8);
break 4;
} while (false);
$t25 = __loadI32($l2);
$l1 = $t25;
do {
$t26 = __loadI64($l2 + 8);
$l9 = $t26;
$t27 = __loadI64($l2 + 16);
$l10 = $t27;
$t28 = __ltu64($l9, $l10);
if ($t28) { break 1; }
F68::run($l4, $l1, $l9, $l10, 4, 276864197);
$t29 = __loadI32($l4);
$l1 = $t29;
$t30 = __loadI64($l4 + 8);
$l10 = $t30;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l10);
__storeI32($l2, $l1);
} while (false);
__storeI64($l2 + 8, __add64($l9, 1));
__storeI32((($l1 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
break 3;
} while (false);
F41::run(138432098, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(138432098, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = __loadI32($l3 + 8);
$l5 = $t31;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
}
}
