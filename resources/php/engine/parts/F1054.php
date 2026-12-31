<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1054 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F520::run(($l6 + 128) & 0xFFFFFFFF, __add64((__add64($l2, $l4)), 96));
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, 3);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, 306251);
F89::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF);
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F90::run(($l6 + 128) & 0xFFFFFFFF, $l1, $l2);
F88::run(($l6 + 128) & 0xFFFFFFFF, 32);
} while (false);
do {
do {
$t1 = (($l5 & 1) === 0);
if ($t1) { break 1; }
__storeI32($l6 + 80, 305042);
$l2 = 29;
$l5 = ($l6 + 80) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l6 + 56, 305092);
$l2 = 8;
$l5 = ($l6 + 56) & 0xFFFFFFFF;
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l2);
__storeI32($l5 + 4, 0);
F89::run(($l6 + 128) & 0xFFFFFFFF, $l5);
F93::run(($l6 + 128) & 0xFFFFFFFF, $l4);
__storeI64($l6 + 48, 0);
__storeI64($l6 + 40, 11);
__storeI32($l6 + 36, 0);
__storeI32($l6 + 32, 306788);
F89::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF);
F90::run(($l6 + 128) & 0xFFFFFFFF, $l3, $l4);
__storeI64($l6 + 24, 0);
__storeI64($l6 + 16, 10);
__storeI32($l6 + 12, 0);
__storeI32($l6 + 8, 267932);
F89::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$t2 = __loadI32($l6 + 128);
$l5 = $t2;
__storeI32($l0, $l5);
$t3 = __loadI64($l6 + 144);
__storeI64($l0 + 16, $t3);
$t4 = __loadI64($l6 + 152);
$l2 = $t4;
$t5 = __loadI64($l6 + 136);
$l4 = $t5;
__storeI64($l0 + 8, ($l5) ? ((__ltu64($l2, $l4)) ? $l2 : $l4) : $l4);
$__bloodpdfEngineG0 = ($l6 + 160) & 0xFFFFFFFF;
}
}
