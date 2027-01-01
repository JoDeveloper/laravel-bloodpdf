<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2672 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 56, 0);
__storeI64($l6 + 48, 0);
__storeI64($l6 + 40, 0);
do {
do {
$t0 = F2674::run($l0, $l1, $l2, $l3, ($l6 + 40) & 0xFFFFFFFF, $l5);
$l3 = $t0;
$t1 = (((int)(($l3 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l6 + 40);
$t3 = __loadI64($l6 + 48);
$t4 = __loadI64($l6 + 56);
F2675::run($t2, $t3, $t4);
break 2;
} while (false);
$t5 = __loadI64($l6 + 56);
__storeI64($l6 + 32, $t5);
$t6 = __loadI64($l6 + 48);
__storeI64($l6 + 24, $t6);
$t7 = __loadI64($l6 + 40);
__storeI64($l6 + 16, $t7);
$t8 = F74::run($l4, 56, 2222360437);
$l5 = $t8;
__storeI328($l5, 4);
$t9 = __loadI64($l6 + 9);
__storeI64($l5 + 1, $t9);
$t10 = __loadI64($l6 + 17);
__storeI64($l5 + 9, $t10);
$t11 = __loadI64($l6 + 25);
__storeI64($l5 + 17, $t11);
$t12 = __loadI64($l6 + 32);
__storeI64($l5 + 24, $t12);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
return $l3;
}
}
