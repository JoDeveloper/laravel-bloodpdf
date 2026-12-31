<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1434 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 1360) & 0xFFFFFFFF;
F1225::run(($l4 + 16) & 0xFFFFFFFF, $l5, $l3);
$t0 = __loadI64($l4 + 32);
__storeI64($l4 + 56, $t0);
$t1 = __loadI64($l4 + 24);
__storeI64($l4 + 48, $t1);
$t2 = __loadI64($l4 + 16);
__storeI64($l4 + 40, $t2);
F544::run($l4, $l5, $l3);
do {
do {
do {
$t3 = __loadI64($l4);
$l6 = $t3;
$t4 = (($l6 & 255) !== 1);
if ($t4) { break 1; }
$l3 = 0;
do {
$t5 = __loadI64($l1 + 1344);
$l6 = __shru64($l6, 32);
$t6 = !__ltu64($l6, $t5);
if ($t6) { break 1; }
$t7 = __loadI32($l1 + 1336);
$t8 = __loadI32((($t7 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t8;
} while (false);
do {
$t9 = __loadI64($l1 + 264);
$t10 = !__ltu64($l3, $t9);
if ($t10) { break 1; }
$t11 = __loadI32($l1 + 256);
F152::run($l0, $l2, ($l4 + 40) & 0xFFFFFFFF, ($t11 + (__mul32($l3, 2936))) & 0xFFFFFFFF);
$t12 = __loadI64($l4 + 56);
$t13 = ($t12 < 1);
if ($t13) { break 4; }
break 3;
} while (false);
F41::run(1285996029, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t14 = __loadI64($l1 + 264);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
F41::run(1285996029, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = __loadI32($l1 + 256);
F152::run($l0, $l2, ($l4 + 40) & 0xFFFFFFFF, $t16);
$t17 = __loadI64($l4 + 56);
$t18 = ($t17 < 1);
if ($t18) { break 2; }
} while (false);
F61::run(($l4 + 40) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
}
}
