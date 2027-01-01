<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1186 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
$l12 = 0;
do {
$t0 = __loadI32($l1 + 3608);
$l11 = $t0;
$t1 = ($l11 <= 255);
if ($t1) { break 1; }
F634::run($l0, 4, 0);
return;
} while (false);
__storeI32($l1 + 3608, ($l11 + 1) & 0xFFFFFFFF);
do {
do {
do {
$t2 = __loadI32($l1 + 3612);
$l11 = $t2;
$l12 = ($l11 + 12) & 0xFFFFFFFF;
$t3 = ($l12 < $l11);
if ($t3) { break 1; }
__storeI32($l1 + 3612, $l12);
F1760::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
$t4 = __loadI32($l1 + 3612);
$l0 = $t4;
$l11 = ($l0 + 4294967284) & 0xFFFFFFFF;
$t5 = ($l11 > $l0);
if ($t5) { break 2; }
__storeI32($l1 + 3612, $l11);
$t6 = __loadI32($l1 + 3608);
$l0 = $t6;
$l11 = ($l0 + 4294967295) & 0xFFFFFFFF;
$t7 = ($l11 > $l0);
if ($t7) { break 3; }
__storeI32($l1 + 3608, $l11);
return;
} while (false);
F45::run(1519689483, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1519689483, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1519689483, 46);
throw new \RuntimeException('wasm trap: unreachable');
}
}
