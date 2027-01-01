<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1161 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l11 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
do {
do {
do {
$t0 = __loadI32($l1 + 3608);
$l12 = $t0;
$t1 = ($l12 <= 255);
if ($t1) { break 1; }
F635::run($l0, 6, 0);
break 2;
} while (false);
__storeI32($l1 + 3608, ($l12 + 1) & 0xFFFFFFFF);
$l12 = 0;
do {
$t2 = __loadI64($l1 + 1424);
$t3 = !__ltu64($l3, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 1416);
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t5;
} while (false);
F1176::run(($l11 + 8) & 0xFFFFFFFF, $l1, $l3);
$t6 = __loadI32($l1 + 3612);
$l13 = $t6;
$l14 = ($l13 + 17) & 0xFFFFFFFF;
$t7 = ($l14 < $l13);
if ($t7) { break 2; }
__storeI32($l1 + 3612, $l14);
$t8 = __loadI32($l11 + 8);
$l13 = $t8;
$t9 = __loadI64($l11 + 16);
$l15 = $t9;
F883::run($l0, $l1, $l2, $l3, $l12, (($l15 === 0)) ? 1298624 : $l13, $l15, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
do {
$t10 = __loadI64($l11 + 24);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
F85::run($l13);
} while (false);
$t12 = __loadI32($l1 + 3612);
$l3 = $t12;
$l0 = ($l3 + 4294967279) & 0xFFFFFFFF;
$t13 = ($l0 > $l3);
if ($t13) { break 3; }
__storeI32($l1 + 3612, $l0);
$t14 = __loadI32($l1 + 3608);
$l3 = $t14;
$l0 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t15 = ($l0 > $l3);
if ($t15) { break 4; }
__storeI32($l1 + 3608, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(544628883, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(544628883, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(544628883, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
