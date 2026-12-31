<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1158 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI328($l5 + 46, $l4);
$t0 = F1429::run($l2);
$l6 = $t0 & 65535;
__storeI3216($l5 + 42, $l6);
$t1 = F1429::run($l3);
$l7 = $t1 & 65535;
__storeI3216($l5 + 44, $l7);
$l8 = 0;
$l9 = $l4 & 255;
$t2 = __loadI64($l1 + 32);
$l10 = $t2;
$l11 = $l10;
$t3 = __loadI32($l1 + 24);
$l12 = $t3;
$l4 = $l12;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l11 === 0);
if ($t4) { break 2; }
do {
$t5 = __loadI3216U($l4);
$t6 = ($t5 !== $l6);
if ($t6) { break 1; }
$t7 = __loadI3216U((($l4 + 2) & 0xFFFFFFFF));
$t8 = ($t7 !== $l7);
if ($t8) { break 1; }
$t9 = __loadI328U((($l4 + 4) & 0xFFFFFFFF));
$t10 = ($t9 === $l9);
if ($t10) { break 4; }
} while (false);
$l11 = __add64($l11, -1);
$l4 = ($l4 + 6) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = ($l10 & 0xFFFFFFFF);
do {
$t11 = __loadI64($l1 + 40);
$l11 = $t11;
$t12 = __ltu64($l10, $l11);
if ($t12) { break 1; }
F68::run(($l5 + 24) & 0xFFFFFFFF, $l12, $l10, $l11, 6, 644441495);
$t13 = __loadI32($l5 + 24);
$l12 = $t13;
$t14 = __loadI64($l5 + 32);
$l11 = $t14;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 40, $l11);
__storeI32($l1 + 24, $l12);
} while (false);
__storeI64($l1 + 32, __add64($l10, 1));
$l4 = ($l12 + (__mul32($l8, 6))) & 0xFFFFFFFF;
$t15 = __loadI3216U($l5 + 46);
__storeI3216($l4 + 4, $t15);
$t16 = __loadI32($l5 + 42);
__storeI32($l4, $t16);
$t17 = __loadI328U($l1 + 150);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = F1099::run($l0, ($l5 + 42) & 0xFFFFFFFF);
$l6 = $t19;
$t20 = __loadI32($l1 + 48);
$l4 = $t20;
do {
$t21 = __loadI64($l1 + 56);
$l11 = $t21;
$t22 = __loadI64($l1 + 64);
$l10 = $t22;
$t23 = __ltu64($l11, $l10);
if ($t23) { break 1; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l4, $l11, $l10, 4, 644441495);
$t24 = __loadI32($l5 + 8);
$l4 = $t24;
$t25 = __loadI64($l5 + 16);
$l10 = $t25;
__storeI64($l1 + 48, 0);
__storeI64($l1 + 64, $l10);
__storeI32($l1 + 48, $l4);
} while (false);
__storeI64($l1 + 56, __add64($l11, 1));
__storeI32((($l4 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return $l8;
}
}
