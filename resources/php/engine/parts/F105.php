<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F105 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI328U($l0 + 62);
$t1 = $t0;
if ($t1) { break 1; }
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 3);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, 307296);
F89::run($l1, ($l4 + 56) & 0xFFFFFFFF);
__storeI328($l0 + 62, 1);
} while (false);
do {
do {
$t2 = __loadI328U($l0 + 61);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 56);
$t5 = ($t4 !== $l2);
if ($t5) { break 1; }
$t6 = __loadF64($l0 + 32);
$t7 = ($t6 == $l3);
if ($t7) { break 2; }
} while (false);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 2);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, 273802);
F89::run($l1, ($l4 + 32) & 0xFFFFFFFF);
F93::run($l1, $l2);
F88::run($l1, 32);
F94::run($l1, $l3);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 4);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, 306912);
F89::run($l1, ($l4 + 8) & 0xFFFFFFFF);
__storeI32($l0 + 56, $l2);
__storeI328($l0 + 61, 1);
__storeF64($l0 + 32, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
