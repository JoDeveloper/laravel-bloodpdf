<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1166 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
$t0 = __loadI328U($l6 + 3);
$l9 = $t0;
$t1 = ($l9 === 0);
if ($t1) { break 1; }
F99::run($l3, $l2);
do {
do {
$t2 = ($l9 === 255);
if ($t2) { break 1; }
$l10 = __fdiv(((float)$l9), (255.0));
$t3 = F100::run($l0, $l1, $l10, $l10);
$l3 = $t3;
__storeI64($l8 + 88, 0);
__storeI64($l8 + 80, 2);
__storeI32($l8 + 76, 0);
__storeI32($l8 + 72, 304915);
F89::run($l2, ($l8 + 72) & 0xFFFFFFFF);
F101::run($l2, $l3);
F103::run($l2, $l6);
__storeI64($l8 + 64, 0);
__storeI64($l8 + 56, 4);
__storeI32($l8 + 52, 0);
__storeI32($l8 + 48, 306892);
F89::run($l2, ($l8 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
F104::run($l3, $l2, $l6);
} while (false);
F1167::run($l2, $l4, $l5, $l7);
__storeI64($l8 + 40, 0);
__storeI64($l8 + 32, 2);
__storeI32($l8 + 28, 0);
__storeI32($l8 + 24, 306914);
F89::run($l2, ($l8 + 24) & 0xFFFFFFFF);
$t4 = ($l9 === 255);
if ($t4) { break 1; }
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 2);
__storeI32($l8 + 4, 0);
__storeI32($l8, 307322);
F89::run($l2, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
}
}
