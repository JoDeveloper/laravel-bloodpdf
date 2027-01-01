<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2184 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F672::run(($l4 + 96) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
$t0 = __loadI328U($l4 + 96);
$t1 = $t0;
if ($t1) { break 1; }
$l5 = 0;
$l6 = 0;
break 2;
} while (false);
$t2 = __loadI64($l4 + 120);
__storeI64($l4 + 88, $t2);
$t3 = __loadI64($l4 + 112);
__storeI64($l4 + 80, $t3);
$t4 = __loadI64($l4 + 104);
__storeI64($l4 + 72, $t4);
F65::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 40);
$l7 = $t5;
__storeI64($l4 + 64, $l7);
$t6 = __loadI64($l4 + 32);
$l5 = $t6;
__storeI64($l4 + 56, $l5);
$t7 = __loadI64($l4 + 24);
__storeI64($l4 + 48, $t7);
do {
$t8 = __loadI64($l4 + 88);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
do {
do {
$t10 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l5) !== 0);
if ($t10) { break 1; }
$l8 = 0;
$l5 = 0;
$t11 = ($l7 >= 1);
if ($t11) { break 2; }
break 3;
} while (false);
F832::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$t12 = __loadI64($l4 + 8);
$l6 = $t12;
$t13 = __loadI64($l4 + 16);
$l8 = $t13;
$l5 = $l8;
$t14 = ($l7 < 1);
if ($t14) { break 2; }
} while (false);
F64::run(($l4 + 48) & 0xFFFFFFFF);
$l5 = $l8;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
}
}
