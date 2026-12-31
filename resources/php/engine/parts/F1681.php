<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1681 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 168, 0);
__storeI64($l2 + 160, 5);
__storeI32($l2 + 156, 0);
__storeI32($l2 + 152, 263538);
$l3 = 1;
do {
$t0 = F1682::run($l0, $l1, ($l2 + 152) & 0xFFFFFFFF);
$t1 = $t0 & 1;
if ($t1) { break 1; }
__storeI64($l2 + 144, 0);
__storeI64($l2 + 136, 6);
__storeI32($l2 + 132, 0);
__storeI32($l2 + 128, 267139);
$l3 = 1;
$t2 = F1682::run($l0, $l1, ($l2 + 128) & 0xFFFFFFFF);
$t3 = $t2 & 1;
if ($t3) { break 1; }
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 6);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, 264973);
$l3 = 1;
$t4 = F1682::run($l0, $l1, ($l2 + 104) & 0xFFFFFFFF);
$t5 = $t4 & 1;
if ($t5) { break 1; }
__storeI64($l2 + 96, 0);
__storeI64($l2 + 88, 8);
__storeI32($l2 + 84, 0);
__storeI32($l2 + 80, 272464);
$l3 = 1;
$t6 = F1682::run($l0, $l1, ($l2 + 80) & 0xFFFFFFFF);
$t7 = $t6 & 1;
if ($t7) { break 1; }
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 6);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, 267153);
$l3 = 1;
$t8 = F1682::run($l0, $l1, ($l2 + 56) & 0xFFFFFFFF);
$t9 = $t8 & 1;
if ($t9) { break 1; }
__storeI64($l2 + 48, 0);
__storeI64($l2 + 40, 8);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, 266794);
$l3 = 1;
$t10 = F1682::run($l0, $l1, ($l2 + 32) & 0xFFFFFFFF);
$t11 = $t10 & 1;
if ($t11) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 8);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 264914);
$t12 = F1682::run($l0, $l1, ($l2 + 8) & 0xFFFFFFFF);
$l3 = $t12;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return $l3;
}
}
