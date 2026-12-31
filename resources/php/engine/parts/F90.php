<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F90 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 24);
$l4 = $t1;
do {
do {
do {
$t2 = __loadI64($l0 + 8);
$l5 = $t2;
$t3 = __ltu64($l5, $l2);
if ($t3) { break 1; }
$t4 = !__ltu64((__sub64($l5, $l2)), $l4);
if ($t4) { break 2; }
} while (false);
F921::run(($l3 + 32) & 0xFFFFFFFF, $l0);
$t5 = __loadI32($l3 + 32);
$t6 = __loadI64($l3 + 40);
$t7 = __loadI64($l3 + 48);
F2157::run(($l3 + 8) & 0xFFFFFFFF, $t5, $t6, $t7, $l4, $l1, $l2, $l2);
$t8 = __loadI64($l3 + 24);
$l5 = $t8;
$t9 = __loadI64($l3 + 16);
$l6 = $t9;
$t10 = __loadI32($l3 + 8);
$l1 = $t10;
do {
$t11 = __loadI64($l0 + 16);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI6432U($l0);
F70::run($t13);
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l6);
__storeI32($l0, $l1);
$l5 = __add64($l4, $l2);
break 2;
} while (false);
$l5 = __add64($l4, $l2);
$t14 = __ltu64(4294967295, ($l5 | $l4));
if ($t14) { break 3; }
$t15 = __loadI64($l0 + 8);
$l6 = $t15;
$t16 = __ltu64($l6, $l4);
if ($t16) { break 3; }
$t17 = __loadI64($l0 + 16);
$l7 = $t17;
$l8 = (($l7 === 0)) ? $l6 : $l7;
$t18 = __ltu64($l8, $l2);
if ($t18) { break 3; }
$t19 = __ltu64((__sub64($l8, $l2)), $l4);
if ($t19) { break 3; }
$t20 = __loadI32($l0);
$l9 = $t20;
do {
$t21 = ($l7 !== 0);
if ($t21) { break 1; }
__storeI64($l3 + 56, 0);
__storeI64($l3 + 72, 0);
__storeI64($l3 + 64, $l6);
__storeI32($l3 + 56, $l9);
F1638::run(($l3 + 56) & 0xFFFFFFFF, $l6, $l6, 1657584233);
$t22 = __loadI32($l3 + 56);
$l9 = $t22;
__storeI32($l0, $l9);
$t23 = __loadI64($l3 + 64);
__storeI64($l0 + 8, $t23);
$t24 = __loadI64($l3 + 72);
__storeI64($l0 + 16, $t24);
} while (false);
do {
$l10 = ($l2 & 0xFFFFFFFF);
$t25 = ($l10 === 0);
if ($t25) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l10);
} while (false);
$t26 = !__ltu64($l6, $l5);
if ($t26) { break 1; }
__storeI64($l0 + 8, $l5);
} while (false);
__storeI64($l0 + 24, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(828792116, 25);
throw new \RuntimeException('wasm trap: unreachable');
}
}
