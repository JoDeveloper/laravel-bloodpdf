<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1151 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI32($l0 + 8);
$l5 = $t0;
$t1 = ($l5 >= 64);
if ($t1) { break 1; }
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
__storeI32($l0 + 8, $l3);
$t2 = __loadI64($l0);
$l6 = $t2 | ($l2 << ($l5 & 63));
__storeI64($l0, $l6);
do {
$t3 = ($l3 < 32);
if ($t3) { break 1; }
$t4 = __loadI32($l1);
$l5 = $t4;
$l2 = ($l6 & 0xFFFFFFFF);
do {
$t5 = __loadI64($l1 + 8);
$l7 = $t5;
$t6 = __loadI64($l1 + 16);
$l8 = $t6;
$t7 = __ltu64($l7, $l8);
if ($t7) { break 1; }
F68::run(($l4 + 48) & 0xFFFFFFFF, $l5, $l7, $l8, 1, 2070262957);
$t8 = __loadI32($l4 + 48);
$l5 = $t8;
$t9 = __loadI64($l4 + 56);
$l8 = $t9;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l8);
__storeI32($l1, $l5);
} while (false);
__storeI328((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l2 = ((__shru64($l6, 8)) & 0xFFFFFFFF);
do {
$l9 = __add64($l7, 1);
$t10 = __ltu64($l9, $l8);
if ($t10) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l5, $l9, $l8, 1, 2070262957);
$t11 = __loadI32($l4 + 32);
$l5 = $t11;
$t12 = __loadI64($l4 + 40);
$l8 = $t12;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l8);
__storeI32($l1, $l5);
} while (false);
__storeI328((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l2 = ((__shru64($l6, 16)) & 0xFFFFFFFF);
$t13 = __loadI32($l1);
$l5 = $t13;
do {
$l9 = __add64($l7, 2);
$t14 = __loadI64($l1 + 16);
$l8 = $t14;
$t15 = __ltu64($l9, $l8);
if ($t15) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l5, $l9, $l8, 1, 2070262957);
$t16 = __loadI32($l4 + 16);
$l5 = $t16;
$t17 = __loadI64($l4 + 24);
$l8 = $t17;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l8);
__storeI32($l1, $l5);
} while (false);
__storeI328((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l2 = ((__shru64($l6, 24)) & 0xFFFFFFFF);
do {
$l9 = __add64($l7, 3);
$t18 = __ltu64($l9, $l8);
if ($t18) { break 1; }
F68::run($l4, $l5, $l9, $l8, 1, 2070262957);
$t19 = __loadI32($l4);
$l5 = $t19;
$t20 = __loadI64($l4 + 8);
$l8 = $t20;
__storeI64($l1, 0);
__storeI64($l1 + 16, $l8);
__storeI32($l1, $l5);
} while (false);
__storeI328((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
__storeI32($l0 + 8, ($l3 + 4294967264) & 0xFFFFFFFF);
__storeI64($l0, __shru64($l6, 32));
__storeI64($l1 + 8, __add64($l7, 4));
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
F40::run(1035131478, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
