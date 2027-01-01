<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F709 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = __loadI64($l0 + 88);
$l6 = $t0;
$t1 = !__ltu64($l4, $l6);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 80);
$t3 = __loadI32((($t2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t4 = ($t3 === $l1);
if ($t4) { break 2; }
} while (false);
do {
$t5 = __loadI64($l0 + 8);
$t6 = !__ltu64($t5, 2);
if ($t6) { break 1; }
F710::run($l0, $l1, $l2, $l3);
$l4 = 0;
break 3;
} while (false);
$t7 = __loadI32($l0 + 80);
F539::run($l5, $l0, $t7, $l6, $l1, $l3);
$t8 = __loadI32($l5 + 12);
$l7 = $t8;
do {
$t9 = __loadI328U($l5);
$t10 = $t9;
if ($t10) { break 1; }
$l4 = $l7;
break 2;
} while (false);
$t11 = __loadI32($l5 + 8);
$t12 = __loadI64($l5 + 16);
$t13 = __loadI328U($l5 + 24);
$t14 = F711::run($l0, $t11, $l7, $t12, $t13, $l1, $l2);
$l4 = $t14;
break 2;
} while (false);
do {
$t15 = __loadI64($l0 + 112);
$l3 = $t15;
$t16 = !__ltu64($l4, $l3);
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 104);
$l1 = $t17;
do {
$t18 = __loadI64($l0 + 120);
$t19 = ($t18 !== 0);
if ($t19) { break 1; }
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l3);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l1);
F712::run($l5, $l3, $l3);
$t20 = __loadI32($l5);
$l1 = $t20;
$t21 = __loadI64($l5 + 8);
$l3 = $t21;
$t22 = __loadI64($l5 + 16);
__storeI64($l0 + 120, $t22);
__storeI64($l0 + 112, $l3);
__storeI32($l0 + 108, 0);
__storeI32($l0 + 104, $l1);
} while (false);
$l0 = ($l1 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t23 = __loadI32($l0);
$t24 = __loadI64($l0 + 8);
$t25 = __loadI64($l0 + 16);
F326::run($t23, $t24, $t25);
$t26 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t26);
$t27 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t27);
$t28 = __loadI64($l2);
__storeI64($l0, $t28);
break 2;
} while (false);
F48::run(908190259, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l4;
}
}
