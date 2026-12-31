<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1635 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l2 + 16);
$l4 = $t0;
$t1 = __loadI64($l2 + 8);
$l5 = $t1;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l6, $l1);
if ($t2) { break 2; }
$l7 = __sub64($l1, $l6);
$l7 = (__ltu64($l7, 65535)) ? $l7 : 65535;
$l8 = __add64($l7, $l6);
$l9 = (int)(!__ltu64($l8, $l1));
$t3 = __loadI32($l2);
$l10 = $t3;
do {
$t4 = __ltu64($l5, $l4);
if ($t4) { break 1; }
F68::run(($l3 + 80) & 0xFFFFFFFF, $l10, $l5, $l4, 1, 2848388151);
$t5 = __loadI32($l3 + 80);
$l10 = $t5;
$t6 = __loadI64($l3 + 88);
$l4 = $t6;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2, $l10);
} while (false);
$l11 = ($l5 & 0xFFFFFFFF);
__storeI328((($l10 + $l11) & 0xFFFFFFFF), $l9);
$l9 = ($l7 & 0xFFFFFFFF);
do {
$l12 = __add64($l5, 1);
$t7 = __ltu64($l12, $l4);
if ($t7) { break 1; }
F68::run(($l3 + 64) & 0xFFFFFFFF, $l10, $l12, $l4, 1, 2848388151);
$t8 = __loadI32($l3 + 64);
$l10 = $t8;
$t9 = __loadI64($l3 + 72);
$l4 = $t9;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2, $l10);
} while (false);
__storeI328((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l9);
$l12 = __add64($l5, 2);
__storeI64($l2 + 8, $l12);
$l13 = ((__shru64($l7, 8)) & 0xFFFFFFFF);
$t10 = __loadI32($l2);
$l10 = $t10;
do {
$t11 = __ltu64($l12, $l4);
if ($t11) { break 1; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l10, $l12, $l4, 1, 2848388151);
$t12 = __loadI32($l3 + 48);
$l10 = $t12;
$t13 = __loadI64($l3 + 56);
$l4 = $t13;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2, $l10);
} while (false);
$l9 = $l9 ^ 65535;
__storeI328((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l13);
do {
$l12 = __add64($l5, 3);
$t14 = __ltu64($l12, $l4);
if ($t14) { break 1; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l10, $l12, $l4, 1, 2848388151);
$t15 = __loadI32($l3 + 32);
$l10 = $t15;
$t16 = __loadI64($l3 + 40);
$l4 = $t16;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2, $l10);
} while (false);
__storeI328((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l9);
$l13 = $l9 >> (8 & 31);
$t17 = __loadI32($l2);
$l14 = $t17;
do {
$l12 = __add64($l5, 4);
$t18 = __ltu64($l12, $l4);
if ($t18) { break 1; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l14, $l12, $l4, 1, 2848388151);
$t19 = __loadI32($l3 + 16);
$l14 = $t19;
$t20 = __loadI64($l3 + 24);
$l4 = $t20;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2, $l14);
} while (false);
$l5 = __add64($l5, 5);
$l9 = ($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l10 = ($l11 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI328((($l14 + $l10) & 0xFFFFFFFF), $l13);
__storeI64($l2 + 8, $l5);
do {
$t21 = (((int)(($l7 === 0))) === 0);
if ($t21) { break 1; }
$l6 = $l8;
continue 3;
} while (false);
$t22 = __loadI328U($l9);
$l13 = $t22;
do {
$t23 = __ltu64($l5, $l4);
if ($t23) { break 1; }
F68::run($l3, $l14, $l5, $l4, 1, 2848388151);
$t24 = __loadI32($l3);
$l14 = $t24;
$t25 = __loadI64($l3 + 8);
$l4 = $t25;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2, $l14);
} while (false);
$l7 = __add64($l7, -1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
