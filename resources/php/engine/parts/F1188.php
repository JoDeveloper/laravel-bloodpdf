<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1188 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64((($l1 + 152) & 0xFFFFFFFF));
$l4 = $t0;
$t1 = (((int)(($l4 === 0))) === 0);
if ($t1) { break 1; }
$l4 = 0;
$l5 = 0;
break 2;
} while (false);
$t2 = __loadI32($l1 + 144);
F881::run($l3, $t2, $l4, $l2);
$t3 = __loadI64($l3 + 8);
$l5 = $t3;
$t4 = __loadI64($l3);
$l4 = $t4;
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
