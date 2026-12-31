<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F809 {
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
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l4 >= 128);
if ($t0) { break 1; }
do {
$t1 = __loadI32($l0 + 92);
$l6 = $t1;
$t2 = ($l6 === 4294967295);
if ($t2) { break 1; }
$t3 = !__ltu64($l6, $l2);
if ($t3) { break 1; }
$l7 = ($l1 + (__mul32($l6, 672))) & 0xFFFFFFFF;
$t4 = __loadI64($l7 + 536);
$l8 = $t4;
$t5 = ($l8 === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l3 + 8);
$l9 = $t6;
$l6 = ((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t7 = __loadI32($l7 + 528);
$l7 = $t7;
$t8 = __loadI64($l3 + 16);
$l10 = $t8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l8 === 0);
if ($t9) { break 2; }
$t10 = __loadI32($l3);
$l11 = $t10;
$t11 = __loadI32($l7);
$l12 = $t11;
do {
$t12 = __ltu64($l9, $l10);
if ($t12) { break 1; }
F68::run($l5, $l11, $l9, $l10, 4, 2386685009);
$t13 = __loadI32($l5);
$l11 = $t13;
$t14 = __loadI64($l5 + 8);
$l10 = $t14;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l10);
__storeI32($l3, $l11);
} while (false);
$l9 = __add64($l9, 1);
__storeI64($l3 + 8, $l9);
__storeI32((($l11 + $l6) & 0xFFFFFFFF), $l12);
$l8 = __add64($l8, -1);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t15 = __loadI64($l0 + 40);
$l8 = $t15;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l8 === 0);
if ($t16) { break 2; }
$t17 = __loadI32($l0 + 32);
F809::run(($t17 + $l6) & 0xFFFFFFFF, $l1, $l2, $l3, $l7);
$l8 = __add64($l8, -1);
$l6 = ($l6 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
