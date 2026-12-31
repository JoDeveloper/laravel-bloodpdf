<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2149 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 72, 0);
__storeI64($l6 + 64, 0);
__storeI64($l6 + 56, 0);
do {
do {
$t0 = F2094::run($l0, $l1, $l2, $l3, ($l6 + 56) & 0xFFFFFFFF, $l5);
$l3 = $t0;
$t1 = (((int)(($l3 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l6 + 56);
$t3 = __loadI64($l6 + 64);
$t4 = __loadI64($l6 + 72);
F2091::run($t2, $t3, $t4);
break 2;
} while (false);
$t5 = __loadI64($l6 + 72);
__storeI64($l6 + 48, $t5);
$t6 = __loadI64($l6 + 64);
__storeI64($l6 + 40, $t6);
$t7 = __loadI64($l6 + 56);
__storeI64($l6 + 32, $t7);
$t8 = __loadI32($l4);
$l5 = $t8;
do {
$t9 = __loadI64($l4 + 8);
$l2 = $t9;
$t10 = __loadI64($l4 + 16);
$l1 = $t10;
$t11 = __ltu64($l2, $l1);
if ($t11) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l5, $l2, $l1, 56, 2222360437);
$t12 = __loadI32($l6 + 8);
$l5 = $t12;
$t13 = __loadI64($l6 + 16);
$l1 = $t13;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l1);
__storeI32($l4, $l5);
} while (false);
__storeI64($l4 + 8, __add64($l2, 1));
$l4 = ($l5 + (__mul32((($l2 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
__storeI328($l4, 4);
$t14 = __loadI64($l6 + 25);
__storeI64($l4 + 1, $t14);
$t15 = __loadI64($l6 + 33);
__storeI64($l4 + 9, $t15);
$t16 = __loadI64($l6 + 41);
__storeI64($l4 + 17, $t16);
$t17 = __loadI64($l6 + 48);
__storeI64($l4 + 24, $t17);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
return $l3;
}
}
