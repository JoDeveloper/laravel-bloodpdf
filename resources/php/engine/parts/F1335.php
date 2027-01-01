<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1335 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F673::run(($l4 + 96) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
$t0 = __loadI328U($l4 + 96);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l4 + 120);
__storeI64($l4 + 88, $t2);
$t3 = __loadI64($l4 + 112);
__storeI64($l4 + 80, $t3);
$t4 = __loadI64($l4 + 104);
__storeI64($l4 + 72, $t4);
F65::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 40);
$l5 = $t5;
__storeI64($l4 + 64, $l5);
$t6 = __loadI64($l4 + 32);
$l6 = $t6;
__storeI64($l4 + 56, $l6);
$t7 = __loadI64($l4 + 24);
__storeI64($l4 + 48, $t7);
do {
$t8 = __loadI64($l4 + 88);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
do {
$t10 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6) !== 0);
if ($t10) { break 1; }
$t11 = ($l5 < 1);
if ($t11) { break 2; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
F1563::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t12 = __loadI64($l4 + 16);
$l6 = $t12;
$t13 = __loadI64($l4 + 8);
$l7 = $t13;
do {
$t14 = ($l5 < 1);
if ($t14) { break 1; }
F64::run(($l4 + 48) & 0xFFFFFFFF);
} while (false);
$l5 = (($l7 === 0)) ? $l3 : $l6;
$l3 = (($l5 === 0)) ? $l3 : (($l5 & 0xFFFFFFFF));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l3;
}
}
