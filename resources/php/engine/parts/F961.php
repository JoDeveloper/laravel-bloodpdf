<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F961 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, 0, 72);
do {
do {
do {
$t0 = __loadI64($l1 + 3184);
$l4 = $t0;
$t1 = __loadI64($l2 + 24);
$l5 = __sub64($l4, $t1);
$t2 = __ltu64($l4, $l5);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 3208);
$l4 = $t3;
$t4 = __loadI64($l2 + 32);
$l6 = __sub64($l4, $t4);
$t5 = __ltu64($l4, $l6);
if ($t5) { break 2; }
$t6 = __loadI64($l1 + 3160);
$l4 = $t6;
$t7 = __loadI64($l2 + 40);
$l7 = __sub64($l4, $t7);
$t8 = __ltu64($l4, $l7);
if ($t8) { break 3; }
F959::run(($l1 + 3176) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l5, 1);
F959::run(($l1 + 3200) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l6, 1);
F958::run(($l1 + 3152) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF, $l7, 1);
__copy($__bloodpdfEngineM, $l0, ($l3 + 8) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F45::run(585999172, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(585999172, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(585999172, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
