<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1563 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l7 = 0;
do {
do {
$t0 = __ltu64(128, $l5);
if ($t0) { break 1; }
$t1 = __loadI32($l6);
$l8 = $t1;
$t2 = ($l8 === 0);
if ($t2) { break 1; }
__storeI32($l6, ($l8 + 4294967295) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 8);
$t4 = !__ltu64($l4, $t3);
if ($t4) { break 2; }
$t5 = __loadI32($l3);
$t6 = F1564::run($l0, $l1, $l2, ($t5 + (((($l4 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l5, $l6);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$t8 = F1968::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = $t8;
} while (false);
$s0 = $l7;
return $s0;
} while (false);
F48::run(287087348, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
