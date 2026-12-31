<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1402 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 8) & 0xFFFFFFFF, $l0);
__storeI64($l2 + 48, 0);
__storeI64($l2 + 40, 1);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, 302843);
$t0 = __loadI64($l2 + 24);
__storeI64($l2 + 72, $t0);
$t1 = __loadI64($l2 + 16);
__storeI64($l2 + 64, $t1);
$t2 = __loadI64($l2 + 8);
__storeI64($l2 + 56, $t2);
do {
do {
$t3 = F76::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = F1015::run(($l2 + 56) & 0xFFFFFFFF, $l1 * (100.0));
$l1 = $t5;
do {
$t6 = __loadI64($l2 + 72);
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F61::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$l1 = __fdiv($l1, (100.0));
break 2;
} while (false);
$t8 = F1015::run(($l2 + 56) & 0xFFFFFFFF, $l1);
$l1 = $t8;
$t9 = __loadI64($l2 + 72);
$t10 = ($t9 <= 0);
if ($t10) { break 1; }
F61::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return $l1;
}
}
