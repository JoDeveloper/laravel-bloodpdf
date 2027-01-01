<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F862 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l10 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
do {
$t0 = __loadI64($l1 + 1424);
$l12 = $l3;
$t1 = !__ltu64($l12, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1416);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t3;
} while (false);
$t4 = __loadI32($l1 + 3576);
$l13 = $t4;
F863::run($l1, $l3, $l9);
do {
do {
do {
$t5 = __loadI32($l1 + 3612);
$l9 = $t5;
$l14 = ($l9 + 3) & 0xFFFFFFFF;
$t6 = ($l14 < $l9);
if ($t6) { break 1; }
__storeI32($l1 + 3612, $l14);
F320::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8);
$t7 = __loadI32($l1 + 3612);
$l9 = $t7;
$l7 = ($l9 + 4294967293) & 0xFFFFFFFF;
$t8 = ($l7 > $l9);
if ($t8) { break 2; }
__storeI32($l1 + 3612, $l7);
$t9 = __loadI64($l1 + 1424);
$l15 = $t9;
$t10 = !__ltu64($l12, $l15);
if ($t10) { break 3; }
$t11 = __loadI32($l1 + 1416);
$l9 = $t11;
do {
$t12 = __loadI64($l1 + 1432);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l10 + 24, 0);
__storeI64($l10 + 16, $l15);
__storeI32($l10 + 12, 0);
__storeI32($l10 + 8, $l9);
F528::run(($l10 + 8) & 0xFFFFFFFF, $l15, $l15, 2383305967);
$t14 = __loadI32($l10 + 8);
$l9 = $t14;
$t15 = __loadI64($l10 + 16);
$l12 = $t15;
$t16 = __loadI64($l10 + 24);
__storeI64($l1 + 1432, $t16);
__storeI64($l1 + 1424, $l12);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
__storeI32($l1 + 3576, $l13);
$__bloodpdfEngineG0 = ($l10 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1191652983, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1191652983, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1191652983, 37);
throw new \RuntimeException('wasm trap: unreachable');
}
}
