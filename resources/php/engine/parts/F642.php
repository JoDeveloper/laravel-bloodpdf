<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F642 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
do {
$t0 = ($l2 !== 0);
if ($t0) { break 1; }
$l1 = 0;
$l5 = 1097345;
$l2 = 0;
break 2;
} while (false);
F2286::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
do {
$t1 = __loadI328U($l3 + 32);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = __loadI64($l3 + 56);
$l2 = $t3;
$t4 = __loadI64($l3 + 48);
$l4 = $t4;
$t5 = __loadI32($l3 + 44);
$l1 = $t5;
$t6 = __loadI32($l3 + 40);
$l5 = $t6;
break 2;
} while (false);
$t7 = __loadI64($l3 + 40);
F2624::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, $t7);
$l1 = 0;
$t8 = __loadI64($l3 + 24);
$l2 = $t8;
$t9 = __loadI64($l3 + 16);
$l4 = $t9;
$t10 = __loadI32($l3 + 8);
$l5 = $t10;
} while (false);
__storeI32($l0, $l5);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l4);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
}
}
