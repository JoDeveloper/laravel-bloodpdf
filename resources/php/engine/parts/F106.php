<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F106 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l4 = $l1;
$l5 = __shru64($l4, 9);
$t1 = __loadI64($l0 + 8);
$l6 = $t1;
$t2 = !__ltu64($l5, $l6);
if ($t2) { break 2; }
$l4 = $l4 & 511;
$t3 = __loadI32($l0);
$l1 = $t3;
do {
$t4 = __loadI64($l0 + 16);
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l6);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
F107::run(($l3 + 8) & 0xFFFFFFFF, $l6, $l6, 1293618893);
$t6 = __loadI32($l3 + 8);
$l1 = $t6;
$t7 = __loadI64($l3 + 16);
$l6 = $t7;
$t8 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t8);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
} while (false);
$l0 = ($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t9 = __loadI64($l0 + 8);
$l5 = $t9;
$t10 = !__ltu64($l4, $l5);
if ($t10) { break 3; }
$t11 = __loadI32($l0);
$l1 = $t11;
do {
$t12 = __loadI64($l0 + 16);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, $l5);
__storeI32($l3 + 12, 0);
__storeI32($l3 + 8, $l1);
F108::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 1293618893);
$t14 = __loadI32($l3 + 8);
$l1 = $t14;
$t15 = __loadI64($l3 + 16);
$l5 = $t15;
$t16 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t16);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
} while (false);
__storeI32((((($l1 + (((($l4 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l2);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(646809446, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(646809446, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
