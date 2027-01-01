<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1617 {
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
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 32) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 48);
$l3 = $t0;
__storeI64($l2 + 72, $l3);
$t1 = __loadI64($l2 + 40);
$l4 = $t1;
__storeI64($l2 + 64, $l4);
$t2 = __loadI32($l2 + 36);
$l5 = $t2;
__storeI32($l2 + 60, $l5);
$t3 = __loadI32($l2 + 32);
$l1 = $t3;
__storeI32($l2 + 56, $l1);
do {
$l6 = (int)(($l3 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l3, 56)) & 31) : $l4;
$t4 = __ltu64($l7, 2);
if ($t4) { break 1; }
$l6 = ($l6) ? (($l2 + 56) & 0xFFFFFFFF) : $l1;
$l7 = __add64($l7, -1);
$t5 = __loadI328U((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = $t5;
do {
do {
$t6 = __loadI328U($l6);
$l6 = $t6;
$t7 = ($l6 !== 34);
if ($t7) { break 1; }
$t8 = (($l8 & 255) === 34);
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = ($l6 !== 39);
if ($t9) { break 2; }
$t10 = (($l8 & 255) !== 39);
if ($t10) { break 2; }
} while (false);
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF, 1, $l7);
$l6 = (int)(($l3 < 1));
$t11 = __loadI64($l2 + 24);
$l3 = $t11;
$t12 = __loadI64($l2 + 16);
$l4 = $t12;
$t13 = __loadI32($l2 + 12);
$l5 = $t13;
$t14 = __loadI32($l2 + 8);
$l1 = $t14;
$t15 = $l6;
if ($t15) { break 1; }
F64::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l1);
__storeI32($l0 + 4, $l5);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l3);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
}
}
