<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1948 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 16);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
do {
do {
$t2 = (($l1 & 1) === 0);
if ($t2) { break 1; }
do {
$t3 = ($l3 < 1);
if ($t3) { break 1; }
$l5 = __add64($l4, 4);
$t4 = __ltu64($l3, $l5);
if ($t4) { break 1; }
__storeI64($l0 + 8, $l5);
$t5 = __loadI32($l0);
__storeI32((($t5 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 808333357);
break 3;
} while (false);
__storeI64($l2 + 64, $l3);
__storeI64($l2 + 56, $l4);
$t6 = __loadI64($l0);
__storeI64($l2 + 48, $t6);
F301::run($l2, (($l2 + 48) & 0xFFFFFFFF), 301368, 4, 2284659067);
$t7 = __loadI32($l2);
$l1 = $t7;
$t8 = __loadI32($l2 + 4);
$l6 = $t8;
$t9 = __loadI64($l2 + 8);
$l3 = $t9;
$t10 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t10);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l1);
break 2;
} while (false);
do {
$t11 = ($l3 <= 0);
if ($t11) { break 1; }
$l5 = __add64($l4, 3);
$t12 = __ltu64($l3, $l5);
if ($t12) { break 1; }
__storeI64($l0 + 8, $l5);
$t13 = __loadI32($l0);
$l0 = ($t13 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t14 = __loadI3216U(0 + 301369);
__storeI3216($l0, $t14);
$t15 = __loadI328U(0 + 301371);
__storeI328($l0 + 2, $t15);
break 2;
} while (false);
__storeI64($l2 + 88, $l3);
__storeI64($l2 + 80, $l4);
$t16 = __loadI64($l0);
__storeI64($l2 + 72, $t16);
F301::run(($l2 + 24) & 0xFFFFFFFF, (($l2 + 72) & 0xFFFFFFFF), 301369, 3, 2284659067);
$t17 = __loadI32($l2 + 24);
$l1 = $t17;
$t18 = __loadI32($l2 + 28);
$l6 = $t18;
$t19 = __loadI64($l2 + 32);
$l3 = $t19;
$t20 = __loadI64($l2 + 40);
__storeI64($l0 + 16, $t20);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
