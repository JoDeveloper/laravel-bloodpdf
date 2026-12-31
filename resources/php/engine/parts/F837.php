<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F837 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$t0 = __loadI64($l1);
__storeI64($l0, $t0);
$t1 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t2);
$t3 = __loadI64($l1 + 76);
$l3 = $t3;
F663::run($l0);
$t4 = __loadI64($l1 + 40);
__storeI64($l0 + 40, $t4);
$t5 = __loadI64($l1 + 32);
__storeI64($l0 + 32, $t5);
$t6 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t6);
F663::run(($l0 + 24) & 0xFFFFFFFF);
$t7 = __loadI64($l1 + 64);
__storeI64($l0 + 64, $t7);
$t8 = __loadI64($l1 + 56);
__storeI64($l0 + 56, $t8);
$t9 = __loadI64($l1 + 48);
__storeI64($l0 + 48, $t9);
F663::run(($l0 + 48) & 0xFFFFFFFF);
__storeI64($l0 + 76, $l3);
__storeI32($l0 + 72, $l2);
$t10 = __loadI64($l1 + 84);
__storeI64($l0 + 84, $t10);
}
}
