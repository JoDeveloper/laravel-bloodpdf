<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F271 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
do {
do {
do {
do {
$t0 = (($l5 & 65535) !== ($l4 & 65535));
if ($t0) { break 1; }
$l7 = __add64($l6, 8);
$t1 = __ltu64($l7, $l6);
if ($t1) { break 3; }
$t2 = __ltu64($l3, $l7);
if ($t2) { break 1; }
$t3 = F259::run($l1, $l2, $l6);
$t4 = (($t3 & 65535) !== 1);
if ($t4) { break 1; }
$t5 = F259::run($l1, $l2, __add64($l6, 2));
$l4 = $t5;
$t6 = F258::run($l1, $l2, __add64($l6, 4));
$l2 = __add64($l6, $t6);
$t7 = __ltu64($l2, $l6);
if ($t7) { break 4; }
$t8 = __ltu64($l2, $l3);
if ($t8) { break 2; }
} while (false);
$l4 = $l5;
$l2 = $l6;
} while (false);
__storeI64($l0 + 8, $l2);
__storeI3216($l0, $l4);
return;
} while (false);
F45::run(1098204614, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1098204614, 32);
throw new \RuntimeException('wasm trap: unreachable');
}
}
