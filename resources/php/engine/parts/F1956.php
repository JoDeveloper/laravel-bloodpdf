<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1956 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
do {
$t0 = __loadI328U($l1 + 20);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 12);
$t3 = $t2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 3; }
} while (false);
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
__storeI32($l0 + 16, 4294967295);
return;
} while (false);
$t4 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t4);
$t5 = __loadI64($l1);
__storeI64($l0, $t5);
$t6 = __loadI32($l1 + 16);
__storeI32($l0 + 16, $t6);
return;
} while (false);
do {
$t7 = __loadF64($l1);
$t8 = (((int)(($t7 <= (0.0)))) === 0);
if ($t8) { break 1; }
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
__storeI32($l0 + 16, 4294967295);
return;
} while (false);
$t9 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t9);
$t10 = __loadI64($l1);
__storeI64($l0, $t10);
$t11 = __loadI32($l1 + 16);
__storeI32($l0 + 16, $t11);
}
}
