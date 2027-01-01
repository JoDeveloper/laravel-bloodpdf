<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2005 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run($l2, $l0);
$t0 = __loadI64($l2 + 16);
__storeI64($l2 + 40, $t0);
$t1 = __loadI64($l2 + 8);
__storeI64($l2 + 32, $t1);
$t2 = __loadI64($l2);
__storeI64($l2 + 24, $t2);
do {
do {
$t3 = F830::run(($l2 + 24) & 0xFFFFFFFF, 1246304);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = F2007::run(($l2 + 24) & 0xFFFFFFFF, $l1 * (100.0));
$l1 = $t5;
do {
$t6 = __loadI64($l2 + 40);
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$l1 = __fdiv($l1, (100.0));
break 2;
} while (false);
$t8 = F2007::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$l1 = $t8;
$t9 = __loadI64($l2 + 40);
$t10 = ($t9 <= 0);
if ($t10) { break 1; }
F64::run(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l1;
}
}
