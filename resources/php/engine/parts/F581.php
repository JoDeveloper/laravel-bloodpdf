<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F581 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 40, 0);
__storeI64($l1 + 32, 4);
__storeI32($l1 + 28, 0);
__storeI32($l1 + 24, 263056);
do {
do {
$t0 = F974::run($l0, ($l1 + 24) & 0xFFFFFFFF);
$l2 = $t0;
$t1 = (($l2 & 255) !== 1);
if ($t1) { break 1; }
$l0 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 4);
__storeI32($l1 + 4, 0);
__storeI32($l1, 268280);
do {
$t2 = F974::run($l0, $l1);
$l2 = $t2;
$t3 = (($l2 & 255) !== 1);
if ($t3) { break 1; }
$l0 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
break 2;
} while (false);
$t4 = __loadI32($l0 + 264);
$l0 = $t4;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l0;
}
}
