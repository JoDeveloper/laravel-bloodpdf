<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2680 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l11 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__storeI64($l11 + 40, 0);
__storeI64($l11 + 32, 0);
__storeI64($l11 + 24, 0);
$l5 = (__ltu64($l5, 8)) ? $l5 : 8;
$l12 = __add64($l5, 1);
$t0 = __loadI328U($l4 + 328);
$l13 = $t0;
$l14 = ((($l13 < 8)) ? $l13 : 8);
F808::run(($l11 + 24) & 0xFFFFFFFF, (__ltu64($l14, $l12)) ? $l12 : $l14);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === 0);
if ($t1) { break 2; }
$t2 = __loadI64($l4 + 16);
$l12 = $t2;
__storeI64($l11 + 16, $l12);
$t3 = __loadI64($l4 + 8);
__storeI64($l11 + 8, $t3);
$t4 = __loadI64($l4);
__storeI64($l11, $t4);
do {
do {
$t5 = ($l12 > 0);
if ($t5) { break 1; }
$t6 = ($l12 !== -5764607523034234880);
if ($t6) { break 2; }
} while (false);
F73::run($l11);
} while (false);
$t7 = F74::run(($l11 + 24) & 0xFFFFFFFF, 24, 3165060921);
$l13 = $t7;
$t8 = __loadI64($l11 + 16);
__storeI64($l13 + 16, $t8);
$t9 = __loadI64($l11 + 8);
__storeI64($l13 + 8, $t9);
$t10 = __loadI64($l11);
__storeI64($l13, $t10);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t11 = __loadI32($l11 + 24);
$t12 = __loadI64($l11 + 32);
$t13 = __loadI64($l11 + 40);
$t14 = F2673::run($l0, $l1, $l2, $l3, $t11, $t12, $t13, $l6, $l7, $l8, $l9, $l10);
$l5 = $t14;
$__bloodpdfEngineG0 = ($l11 + 48) & 0xFFFFFFFF;
return $l5;
}
}
