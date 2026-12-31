<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1028 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = __loadI328U($l5);
$t1 = $t0;
if ($t1) { break 1; }
__storeI328($l5, 1);
$t2 = (($l2 & 1) === 0);
if ($t2) { break 1; }
$t3 = F267::run($l0, $l1, 1, 0);
$l5 = $t3;
__storeI32($l3, $l5);
$t4 = __loadI64($l0 + 264);
$t5 = !__ltu64($l5, $t4);
if ($t5) { break 2; }
$t6 = __loadI32($l0 + 256);
$t7 = F1029::run(($t6 + (__mul32($l5, 2936))) & 0xFFFFFFFF);
__storeI328($l4, $t7 & 1);
} while (false);
return;
} while (false);
F41::run(205936578, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
