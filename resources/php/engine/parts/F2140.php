<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2140 {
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
$l6 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 104, 0);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 88, 0);
$l7 = (__ltu64($l1, 8)) ? $l1 : 8;
F285::run(($l6 + 88) & 0xFFFFFFFF, $l7);
$t0 = __loadI64($l6 + 96);
$l1 = $t0;
$l8 = __mul32((($l1 & 0xFFFFFFFF)), 24);
$t1 = __loadI64($l6 + 104);
$l9 = $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === 0);
if ($t2) { break 2; }
$t3 = __loadI64($l0 + 16);
$l10 = $t3;
__storeI64($l6 + 80, $l10);
$t4 = __loadI64($l0 + 8);
__storeI64($l6 + 72, $t4);
$t5 = __loadI64($l0);
__storeI64($l6 + 64, $t5);
do {
do {
$t6 = ($l10 > 0);
if ($t6) { break 1; }
$t7 = ($l10 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F179::run(($l6 + 64) & 0xFFFFFFFF);
} while (false);
$t8 = __loadI32($l6 + 88);
$l11 = $t8;
do {
$t9 = __ltu64($l1, $l9);
if ($t9) { break 1; }
F68::run(($l6 + 16) & 0xFFFFFFFF, $l11, $l1, $l9, 24, 3084062311);
__storeI64($l6 + 88, 0);
$t10 = __loadI32($l6 + 16);
$l11 = $t10;
__storeI32($l6 + 88, $l11);
$t11 = __loadI64($l6 + 24);
$l9 = $t11;
} while (false);
$l11 = ($l11 + $l8) & 0xFFFFFFFF;
$t12 = __loadI64($l6 + 80);
__storeI64($l11 + 16, $t12);
$t13 = __loadI64($l6 + 72);
__storeI64($l11 + 8, $t13);
$t14 = __loadI64($l6 + 64);
__storeI64($l11, $t14);
$l7 = __add64($l7, -1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$l1 = __add64($l1, 1);
continue 1;
}
} while (false);
__storeI64($l6 + 104, $l9);
__storeI64($l6 + 96, $l1);
$t15 = __loadI64($l6 + 88);
__storeI64($l6 + 40, $t15);
__storeI64($l6 + 48, $l1);
__storeI64($l6 + 56, $l9);
$t16 = __loadI32($l5);
$l0 = $t16;
do {
$t17 = __loadI64($l5 + 8);
$l1 = $t17;
$t18 = __loadI64($l5 + 16);
$l7 = $t18;
$t19 = __ltu64($l1, $l7);
if ($t19) { break 1; }
F68::run($l6, $l0, $l1, $l7, 56, 3084062311);
$t20 = __loadI32($l6);
$l0 = $t20;
$t21 = __loadI64($l6 + 8);
$l7 = $t21;
__storeI64($l5, 0);
__storeI64($l5 + 16, $l7);
__storeI32($l5, $l0);
} while (false);
__storeI64($l5 + 8, __add64($l1, 1));
$l0 = ($l0 + (__mul32((($l1 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI328($l0, 5);
$t22 = __loadI64($l6 + 33);
__storeI64($l0 + 1, $t22);
$t23 = __loadI64($l6 + 41);
__storeI64($l0 + 9, $t23);
$t24 = __loadI64($l6 + 49);
__storeI64($l0 + 17, $t24);
$t25 = __loadI64($l6 + 56);
__storeI64($l0 + 24, $t25);
__storeI64($l0 + 48, $l4);
__storeI64($l0 + 40, $l3);
__storeI32($l0 + 32, $l2);
$__bloodpdfEngineG0 = ($l6 + 112) & 0xFFFFFFFF;
}
}
