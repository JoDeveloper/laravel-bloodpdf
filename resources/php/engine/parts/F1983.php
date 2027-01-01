<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1983 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F672::run(($l3 + 96) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
do {
$t0 = __loadI328U($l3 + 96);
$t1 = $t0;
if ($t1) { break 1; }
$l4 = 1;
break 2;
} while (false);
$t2 = __loadI64($l3 + 120);
__storeI64($l3 + 88, $t2);
$t3 = __loadI64($l3 + 112);
__storeI64($l3 + 80, $t3);
$t4 = __loadI64($l3 + 104);
__storeI64($l3 + 72, $t4);
F65::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$t5 = __loadI64($l3 + 40);
$l5 = $t5;
__storeI64($l3 + 64, $l5);
$t6 = __loadI64($l3 + 32);
__storeI64($l3 + 56, $t6);
$t7 = __loadI64($l3 + 24);
__storeI64($l3 + 48, $t7);
do {
$t8 = __loadI64($l3 + 88);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
F1986::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t10 = __loadI64($l3 + 16);
$l4 = $t10;
$t11 = __loadI64($l3 + 8);
$l6 = $t11;
do {
$t12 = ($l5 < 1);
if ($t12) { break 1; }
F64::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
$l4 = (__ltu64(1, $l4)) ? $l4 : 1;
$l4 = (($l6 === 0)) ? 1 : ((__ltu64($l4, 1000)) ? $l4 : 1000);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return $l4;
}
}
