<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1983 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ($l1 < 0);
if ($t0) { break 1; }
F666::run($l0, $l1);
break 2;
} while (false);
do {
$l1 = __sub64(0, $l1);
$t1 = __ltu64(9, $l1);
if ($t1) { break 1; }
F658::run($l0, (((($l1 & 0xFFFFFFFF)) << (8 & 31)) & 0xFFFFFFFF) | 12333);
break 2;
} while (false);
do {
$t2 = __ltu64(99, $l1);
if ($t2) { break 1; }
$l3 = ((($l1 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t3 = __loadI328U((($l3 + 1276624) & 0xFFFFFFFF));
$l4 = ($t3 << (8 & 31)) & 0xFFFFFFFF;
$t4 = __loadI328U((($l3 + 1276625) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = __loadI32($l0);
$l3 = $t5;
do {
$t6 = __loadI64($l0 + 8);
$l1 = $t6;
$l6 = __add64($l1, 3);
$t7 = __loadI64($l0 + 16);
$l7 = $t7;
$t8 = !__ltu64($l7, $l6);
if ($t8) { break 1; }
$l8 = $l7 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $l3, $l1, $l7, $l1, (__ltu64($l8, $l6)) ? $l6 : $l8, 1, 1221769007);
$t9 = __loadI32($l2 + 8);
$l3 = $t9;
$t10 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t10);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
} while (false);
__storeI64($l0 + 8, $l6);
$l0 = ($l3 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI3216($l0, $l4 | 45);
__storeI328((($l0 + 2) & 0xFFFFFFFF), $l5);
break 2;
} while (false);
F2721::run($l0, $l1, 1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
