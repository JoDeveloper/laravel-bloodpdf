<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1517 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = __loadI64($l1 + 288);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
do {
$t2 = __loadI32($l1 + 280);
$l4 = ($l2 & 0xFFFFFFFF);
$t3 = F381::run(($t2 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
$l5 = $t3;
$t4 = (($l5 & 255) !== 1);
if ($t4) { break 1; }
$s0 = $l5 & -4294967295;
return $s0;
} while (false);
$l5 = 0;
do {
$t5 = __loadI328U($l1 + 372);
$t6 = $t5;
if ($t6) { break 1; }
F2017::run($l0, $l1);
$t7 = __loadI64($l1 + 288);
$t8 = !__ltu64($l2, $t7);
if ($t8) { break 3; }
$t9 = __loadI32($l1 + 280);
$t10 = F381::run(($t9 + (($l4 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
$l5 = $t10;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F48::run(1782596857, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1782596857, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
