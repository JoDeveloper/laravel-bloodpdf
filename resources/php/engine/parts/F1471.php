<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1471 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 2992) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
do {
$t0 = __loadI64($l1 + 1344);
$l12 = $l3;
$t1 = !__ltu64($l12, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t3;
} while (false);
F365::run(($l10 + 8) & 0xFFFFFFFF, $l1, $l11);
do {
$t4 = __loadI328U($l10 + 344);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
F1472::run(($l10 + 344) & 0xFFFFFFFF);
} while (false);
__storeI328($l10 + 344, 0);
$t6 = __loadI64($l9);
__storeI64($l10 + 1352, $t6);
$t7 = __loadI64($l9 + 8);
__storeI64($l10 + 1360, $t7);
$t8 = __loadI64($l9 + 16);
__storeI64($l10 + 1368, $t8);
$t9 = F168::run($l1, ($l10 + 8) & 0xFFFFFFFF);
$l13 = $t9;
do {
do {
$t10 = __loadI64($l1 + 1344);
$l14 = $t10;
$t11 = !__ltu64($l12, $l14);
if ($t11) { break 1; }
$t12 = __loadI32($l1 + 1336);
$l9 = $t12;
do {
$t13 = __loadI64($l1 + 1352);
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
__storeI64($l10 + 2968, 0);
__storeI64($l10 + 2984, 0);
__storeI64($l10 + 2976, $l14);
__storeI32($l10 + 2968, $l9);
F169::run(($l10 + 2968) & 0xFFFFFFFF, $l14, $l14, 2383305967);
$t15 = __loadI32($l10 + 2968);
$l9 = $t15;
__storeI32($l1 + 1336, $l9);
$t16 = __loadI64($l10 + 2976);
__storeI64($l1 + 1344, $t16);
$t17 = __loadI64($l10 + 2984);
__storeI64($l1 + 1352, $t17);
} while (false);
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l13);
F170::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8);
$t18 = __loadI64($l1 + 1344);
$l14 = $t18;
$t19 = !__ltu64($l12, $l14);
if ($t19) { break 2; }
$t20 = __loadI32($l1 + 1336);
$l9 = $t20;
do {
$t21 = __loadI64($l1 + 1352);
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
__storeI64($l10 + 2944, 0);
__storeI64($l10 + 2960, 0);
__storeI64($l10 + 2952, $l14);
__storeI32($l10 + 2944, $l9);
F169::run(($l10 + 2944) & 0xFFFFFFFF, $l14, $l14, 2383305967);
$t23 = __loadI32($l10 + 2944);
$l9 = $t23;
__storeI32($l1 + 1336, $l9);
$t24 = __loadI64($l10 + 2952);
__storeI64($l1 + 1344, $t24);
$t25 = __loadI64($l10 + 2960);
__storeI64($l1 + 1352, $t25);
} while (false);
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
$__bloodpdfEngineG0 = ($l10 + 2992) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1191652983, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1191652983, 45);
throw new \RuntimeException('wasm trap: unreachable');
}
}
