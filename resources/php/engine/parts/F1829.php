<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1829 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2046::run(($l3 + 32) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t0 = __loadI64($l3 + 32);
$t1 = (((int)(($t0 === 0))) === 0);
if ($t1) { break 1; }
F2132::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 3248831385);
$t2 = __loadI32($l3 + 8);
$l1 = $t2;
$t3 = __loadI32($l3 + 12);
$l4 = $t3;
$t4 = __loadI64($l3 + 16);
$l2 = $t4;
$t5 = __loadI64($l3 + 24);
__storeI64($l0 + 24, $t5);
__storeI64($l0 + 16, $l2);
__storeI32($l0 + 12, $l4);
__storeI32($l0 + 8, $l1);
$l1 = 0;
break 2;
} while (false);
$t6 = __loadI64($l3 + 40);
__storeI64($l0 + 8, $t6);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
