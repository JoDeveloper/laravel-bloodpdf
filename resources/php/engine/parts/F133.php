<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F133 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
$t0 = __loadI328U($l1 + 77);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadF64($l1);
F107::run($l0, $t2);
F88::run($l0, 32);
$t3 = __loadF64($l1 + 8);
F107::run($l0, $t3);
F88::run($l0, 32);
$t4 = __loadF64($l1 + 16);
F107::run($l0, $t4);
F88::run($l0, 32);
$t5 = __loadF64($l1 + 24);
F107::run($l0, $t5);
F88::run($l0, 32);
$t6 = __loadF64($l1 + 32);
F107::run($l0, $t6);
F88::run($l0, 32);
$t7 = __loadF64($l1 + 40);
F107::run($l0, $t7);
$l1 = ($l2 + 72) & 0xFFFFFFFF;
break 2;
} while (false);
$t8 = __loadI328U($l1 + 76);
$t9 = ($t8 !== 1);
if ($t9) { break 2; }
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, 6);
__storeI32($l2 + 52, 0);
__storeI32($l2 + 48, 306655);
F89::run($l0, ($l2 + 48) & 0xFFFFFFFF);
$t10 = __loadF64($l1 + 48);
$l3 = $t10;
F94::run($l0, $l3);
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, 3);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, 306658);
F89::run($l0, ($l2 + 24) & 0xFFFFFFFF);
$t11 = __loadF64($l1 + 56);
F94::run($l0, ((1.0) - $l3) * $t11);
$l1 = $l2;
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 4);
__storeI32($l1 + 4, 0);
__storeI32($l1, 306783);
F89::run($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
