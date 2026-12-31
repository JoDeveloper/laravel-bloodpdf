<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1901 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __ltu64(15, $l2);
if ($t0) { break 1; }
do {
do {
$t1 = __ltu64($l2, 8);
if ($t1) { break 1; }
$t2 = __loadI64($l1);
$l4 = $t2;
$l5 = 0;
$t3 = ($l2 === 8);
if ($t3) { break 2; }
$t4 = __loadI64((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l5 = __shru64($t4, (__sub64(128, ($l2 << (3 & 63)))));
break 2;
} while (false);
do {
$t5 = __ltu64($l2, 4);
if ($t5) { break 1; }
$l4 = __add64($l2, -4);
$t6 = __loadI6432U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = __loadI6432U($l1);
$l4 = ($t6 << (($l4 << (3 & 63)) & 63)) | $t7;
$l5 = 0;
break 2;
} while (false);
do {
$t8 = __ltu64($l2, 2);
if ($t8) { break 1; }
$t9 = __loadI6416U($l1);
$l4 = $t9;
$l5 = 0;
$t10 = ($l2 === 2);
if ($t10) { break 2; }
$t11 = __loadI648U($l1 + 2);
$l4 = ($t11 << (16 & 63)) | $l4;
break 2;
} while (false);
$l5 = 0;
do {
$t12 = (((int)(($l2 === 0))) === 0);
if ($t12) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t13 = __loadI648U($l1);
$l4 = $t13;
} while (false);
$l2 = ($l2 << (56 & 63)) | (PHP_INT_MIN);
$l1 = ((__shru64($l4, 32)) & 0xFFFFFFFF);
$l6 = ($l4 & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t14 = __ltu64(23, $l2);
if ($t14) { break 1; }
$t15 = __loadI64($l1 + 8);
$l5 = $t15;
$t16 = __loadI64($l1);
$l4 = $t16;
$l7 = 0;
do {
$t17 = ($l2 === 16);
if ($t17) { break 1; }
$t18 = __loadI64((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l7 = __shru64($t18, (__sub64(192, ($l2 << (3 & 63)))));
} while (false);
$l2 = (($l2 << (56 & 63)) | $l7) | (PHP_INT_MIN);
$l1 = ((__shru64($l4, 32)) & 0xFFFFFFFF);
$l6 = ($l4 & 0xFFFFFFFF);
break 2;
} while (false);
F1216::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2, 1011364563);
$t19 = __loadI64($l3 + 24);
$l2 = $t19;
$t20 = __loadI64($l3 + 16);
$l5 = $t20;
$t21 = __loadI32($l3 + 12);
$l1 = $t21;
$t22 = __loadI32($l3 + 8);
$l6 = $t22;
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
