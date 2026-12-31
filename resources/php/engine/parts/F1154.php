<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1154 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$l1 = __add64($l3, $l1);
$l1 = (__ltu64($l3, $l1)) ? $l1 : $l3;
$t2 = __loadI64($l0 + 16);
$l4 = $t2;
$t3 = __ltu64($l4, $l1);
if ($t3) { break 1; }
__storeI64($l0 + 8, $l1);
$t4 = __loadI32($l0);
$l5 = $t4;
break 2;
} while (false);
$t5 = __loadI32($l0);
$l6 = $l4 << (1 & 63);
F138::run(($l2 + 8) & 0xFFFFFFFF, $t5, $l3, $l4, $l3, (($l4 < 1)) ? $l1 : ((__ltu64($l6, $l1)) ? $l1 : $l6), 1, 1717422477);
$t6 = __loadI32($l2 + 8);
$l5 = $t6;
$t7 = __loadI64($l2 + 16);
$l1 = $t7;
$t8 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t8);
__storeI64($l0 + 8, $l1);
__storeI32($l0, $l5);
} while (false);
$t9 = ($l5 === 0);
if ($t9) { break 1; }
$t10 = !__ltu64($l3, $l1);
if ($t10) { break 1; }
__storeI64($l0 + 8, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
