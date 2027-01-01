<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1483 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
do {
do {
do {
$t0 = __loadI64($l3 + 24);
$l5 = $t0;
$t1 = __loadI64($l2 + 24);
$l6 = __sub64($l5, $t1);
$t2 = __ltu64($l5, $l6);
if ($t2) { break 1; }
F933::run($l1, ($l0 + 3176) & 0xFFFFFFFF, $l6, $l4);
$t3 = __loadI64($l3 + 32);
$l5 = $t3;
$t4 = __loadI64($l2 + 32);
$l6 = __sub64($l5, $t4);
$t5 = __ltu64($l5, $l6);
if ($t5) { break 2; }
F933::run(($l1 + 24) & 0xFFFFFFFF, ($l0 + 3200) & 0xFFFFFFFF, $l6, $l4);
$t6 = __loadI64($l3 + 40);
$l5 = $t6;
$t7 = __loadI64($l2 + 40);
$l6 = __sub64($l5, $t7);
$t8 = __ltu64($l5, $l6);
if ($t8) { break 3; }
F932::run(($l1 + 48) & 0xFFFFFFFF, ($l0 + 3152) & 0xFFFFFFFF, $l6, $l4);
return;
} while (false);
F45::run(1688183247, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1688183247, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1688183247, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
