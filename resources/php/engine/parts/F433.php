<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F433 {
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
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$l9 = __add64($l4, $l2);
$t0 = ($l9 === 0);
if ($t0) { break 1; }
F138::run(($l5 + 24) & 0xFFFFFFFF, 0, 0, 0, 48, $l9, 0, 226903485);
$t1 = __loadI32($l5 + 24);
$l8 = $t1;
$t2 = __loadI64($l5 + 40);
$l7 = $t2;
} while (false);
$l10 = ((($l5 + 72) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
__storeI32($l5 + 124, 0);
__storeI32($l5 + 120, $l8);
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l2 !== $l9);
if ($t3) { break 1; }
__storeI64($l5 + 136, $l7);
__storeI64($l5 + 128, $l2);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === 0);
if ($t4) { break 4; }
$t5 = __loadI64((($l3 + 40) & 0xFFFFFFFF));
$l9 = $t5;
__storeI64($l5 + 64, $l9);
$t6 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
__storeI64($l5 + 56, $t6);
$t7 = __loadI64((($l3 + 24) & 0xFFFFFFFF));
__storeI64($l5 + 48, $t7);
do {
do {
$t8 = ($l9 > 0);
if ($t8) { break 1; }
$t9 = ($l9 !== -5764607523034234880);
if ($t9) { break 2; }
} while (false);
F179::run(($l5 + 48) & 0xFFFFFFFF);
$t10 = __loadI64($l5 + 64);
$l9 = $t10;
} while (false);
$t11 = __loadI32($l5 + 48);
$t12 = __loadI32($l5 + 52);
$t13 = __loadI64($l5 + 56);
F457::run(($l5 + 120) & 0xFFFFFFFF, $l3, $t11, $t12, $t13, $l9);
$l4 = __add64($l4, -1);
$l3 = ($l3 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = ($l1 + $l6) & 0xFFFFFFFF;
$t14 = __loadI64($l11 + 16);
$l12 = $t14;
__storeI64($l5 + 88, $l12);
$t15 = __loadI64($l11 + 8);
__storeI64($l5 + 80, $t15);
$t16 = __loadI64($l11);
__storeI64($l5 + 72, $t16);
do {
do {
$t17 = ($l12 > 0);
if ($t17) { break 1; }
$t18 = ($l12 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F179::run(($l5 + 72) & 0xFFFFFFFF);
} while (false);
$t19 = __loadI64((($l11 + 40) & 0xFFFFFFFF));
__storeI64($l10 + 16, $t19);
$t20 = __loadI64((($l11 + 32) & 0xFFFFFFFF));
__storeI64($l10 + 8, $t20);
$t21 = __loadI64((($l11 + 24) & 0xFFFFFFFF));
__storeI64($l10, $t21);
do {
do {
$t22 = __loadI64($l5 + 112);
$l12 = $t22;
$t23 = ($l12 > 0);
if ($t23) { break 1; }
$t24 = ($l12 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F179::run($l10);
} while (false);
do {
$t25 = __ltu64($l9, $l7);
if ($t25) { break 1; }
F68::run(($l5 + 8) & 0xFFFFFFFF, $l8, $l9, $l7, 48, 226903485);
__storeI64($l5 + 120, 0);
$t26 = __loadI32($l5 + 8);
$l8 = $t26;
__storeI32($l5 + 120, $l8);
$t27 = __loadI64($l5 + 16);
$l7 = $t27;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + $l6) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF, 48);
$l9 = __add64($l9, 1);
$l6 = ($l6 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t28 = __loadI64($l5 + 136);
__storeI64($l0 + 16, $t28);
$t29 = __loadI64($l5 + 128);
__storeI64($l0 + 8, $t29);
$t30 = __loadI64($l5 + 120);
__storeI64($l0, $t30);
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
}
}
