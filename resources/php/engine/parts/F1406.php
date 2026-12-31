<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1406 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l10 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F1408::run(($l10 + 32) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
$t0 = __loadI64($l10 + 40);
$l11 = $t0;
$t1 = __loadI64($l10 + 32);
$l12 = $t1;
$t2 = !__ltu64($l12, $l11);
if ($t2) { break 1; }
$t3 = __loadI64($l6);
$l13 = $t3;
$l14 = (__ltu64($l13, $l5)) ? $l5 : $l13;
$l0 = ($l4 + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t4 = ($l14 === $l13);
if ($t4) { break 1; }
$t5 = __loadI3216U($l0);
$t6 = $t5;
if ($t6) { break 2; }
$l14 = $l13;
} while (false);
$l5 = (__ltu64($l2, $l12)) ? $l12 : $l2;
$l15 = ($l12 & 0xFFFFFFFF);
$l0 = ($l1 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = __loadI64($l8 + 8);
$l16 = $t7;
$l17 = ($l16 & 0xFFFFFFFF);
$l4 = ($l17 << (2 & 31)) & 0xFFFFFFFF;
$t8 = __loadI64($l8 + 16);
$l18 = $t8;
$l13 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l12 === $l13);
if ($t9) { break 2; }
$t10 = ($l12 === $l5);
if ($t10) { break 5; }
$t11 = __loadI32($l8);
$l19 = $t11;
$t12 = __loadI32($l0);
$l20 = $t12;
do {
$t13 = __ltu64($l16, $l18);
if ($t13) { break 1; }
F68::run(($l10 + 16) & 0xFFFFFFFF, $l19, $l16, $l18, 4, 3010997115);
$t14 = __loadI32($l10 + 16);
$l19 = $t14;
$t15 = __loadI64($l10 + 24);
$l18 = $t15;
__storeI64($l8, 0);
__storeI64($l8 + 16, $l18);
__storeI32($l8, $l19);
} while (false);
$l16 = __add64($l16, 1);
__storeI64($l8 + 8, $l16);
__storeI32((($l19 + $l4) & 0xFFFFFFFF), $l20);
$l13 = __add64($l13, -1);
$l5 = __add64($l5, -1);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = __add64($l14, 1);
$t16 = ($l13 === 0);
if ($t16) { break 4; }
do {
$t17 = __loadI64($l7);
$t18 = !__ltu64($t17, $l13);
if ($t18) { break 1; }
__storeI64($l7, __add64($l14, 1));
} while (false);
$t19 = !__ltu64($l12, $l2);
if ($t19) { break 5; }
$l4 = ((__sub64($l11, $l12)) & 0xFFFFFFFF);
$l8 = ($l3 & 0xFFFFFFFF);
$l19 = ($l14 & 0xFFFFFFFF);
$t20 = __loadI32((($l1 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t20;
$t21 = __loadI32($l9);
$l0 = $t21;
do {
$t22 = __loadI64($l9 + 8);
$l13 = $t22;
$t23 = __loadI64($l9 + 16);
$l5 = $t23;
$t24 = __ltu64($l13, $l5);
if ($t24) { break 1; }
F68::run($l10, $l0, $l13, $l5, 28, 3010997115);
$t25 = __loadI32($l10);
$l0 = $t25;
$t26 = __loadI64($l10 + 8);
$l5 = $t26;
__storeI64($l9, 0);
__storeI64($l9 + 16, $l5);
__storeI32($l9, $l0);
} while (false);
__storeI64($l9 + 8, __add64($l13, 1));
__storeI64($l6, __add64($l14, 1));
$l0 = ($l0 + (__mul32((($l13 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
__storeI3216($l0 + 24, 257);
__storeI32($l0 + 20, 65537);
__storeI32($l0 + 16, $l4);
__storeI32($l0 + 12, $l17);
__storeI32($l0 + 8, $l8);
__storeI32($l0 + 4, $l19);
__storeI32($l0, $l20);
break 6;
} while (false);
$l13 = __add64($l13, 1);
__storeI64($l6, $l13);
$l0 = ($l0 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1505498557, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1505498557, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1505498557, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l10 + 48) & 0xFFFFFFFF;
}
}
