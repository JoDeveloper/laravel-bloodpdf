<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1009 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
do {
do {
do {
$t0 = !(($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
F1010::run($l1, ($l10 + (__mul32((($l12 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF);
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t1 + 1) & 0xFFFFFFFF;
$t2 = ($l13 === 0);
if ($t2) { break 2; }
__storeI32($l1 + 3572, $l13);
F512::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
if (($addr = $l1 + 3572) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t4 = ($l7 > $l9);
if ($t4) { break 3; }
__storeI32($l1 + 3572, $l7);
F1010::run($l1, ((($l10 + (__mul32((($l11 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF) + 4294967208) & 0xFFFFFFFF);
return;
} while (false);
F48::run(935955442, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(935955442, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(935955442, 27);
throw new \RuntimeException('wasm trap: unreachable');
}
}
