<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2059 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI64($l3);
$t1 = F2051::run($l1, $l2, $t0);
$l5 = $t1;
__storeI64($l4 + 24, 0);
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t2 = F2058::run($l1, $l2, $l5, ($l4 + 24) & 0xFFFFFFFF);
$l7 = $t2;
$t3 = ($l7 === 0);
if ($t3) { break 1; }
__storeI64($l3, $l7);
$t4 = __loadI64($l4 + 24);
__storeI64($l6, $t4);
$l1 = 0;
break 2;
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 3);
__storeI32($l4 + 4, 0);
__storeI32($l4, 301025);
F2081::run($l6, $l1, $l2, $l3, $l5, $l4);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
