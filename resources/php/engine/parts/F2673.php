<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2673 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l12 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__storeI64($l12 + 72, $l6);
__storeI64($l12 + 64, $l5);
__storeI32($l12 + 56, $l4);
__storeI64($l12 + 48, $l9);
__storeI64($l12 + 40, $l8);
__storeI32($l12 + 32, $l7);
do {
do {
$t0 = F2687::run($l0, $l1, $l2, $l3, ($l12 + 56) & 0xFFFFFFFF, ($l12 + 32) & 0xFFFFFFFF, $l11);
$l6 = $t0;
$t1 = (((int)(($l6 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l12 + 32);
$t3 = __loadI64($l12 + 40);
$t4 = __loadI64($l12 + 48);
F2675::run($t2, $t3, $t4);
$t5 = __loadI32($l12 + 56);
$t6 = __loadI64($l12 + 64);
$t7 = __loadI64($l12 + 72);
F2688::run($t5, $t6, $t7);
break 2;
} while (false);
$t8 = __loadI64($l12 + 72);
__storeI64($l12 + 24, $t8);
$t9 = __loadI64($l12 + 64);
__storeI64($l12 + 16, $t9);
$t10 = __loadI64($l12 + 56);
__storeI64($l12 + 8, $t10);
$t11 = F74::run($l10, 56, 1583044579);
$l4 = $t11;
__storeI328($l4, 5);
$t12 = __loadI64($l12 + 1);
__storeI64($l4 + 1, $t12);
$t13 = __loadI64($l12 + 9);
__storeI64($l4 + 9, $t13);
$t14 = __loadI64($l12 + 17);
__storeI64($l4 + 17, $t14);
$t15 = __loadI64($l12 + 24);
__storeI64($l4 + 24, $t15);
$t16 = __loadI64($l12 + 32);
__storeI64($l4 + 32, $t16);
$t17 = __loadI64($l12 + 40);
__storeI64($l4 + 40, $t17);
$t18 = __loadI64($l12 + 48);
__storeI64($l4 + 48, $t18);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 80) & 0xFFFFFFFF;
return $l6;
}
}
