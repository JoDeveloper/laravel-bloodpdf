<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F955 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l13 = 0;
do {
do {
do {
$t0 = !__ltu64($l12, $l11);
if ($t0) { break 1; }
F956::run($l1, ($l10 + (__mul32((($l12 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF);
$t1 = __loadI32($l1 + 3572);
$l13 = ($t1 + 1) & 0xFFFFFFFF;
$t2 = ($l13 === 0);
if ($t2) { break 2; }
__storeI32($l1 + 3572, $l13);
F515::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
$t3 = __loadI32($l1 + 3572);
$l9 = $t3;
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t4 = ($l7 > $l9);
if ($t4) { break 3; }
__storeI32($l1 + 3572, $l7);
F956::run($l1, ((($l10 + (__mul32((($l11 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF) + 4294967208) & 0xFFFFFFFF);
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
