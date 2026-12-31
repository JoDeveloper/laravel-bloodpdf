<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1911 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
do {
$t0 = __loadI328U($l0 + 102);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 40);
$t3 = !__ltu64(1, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 84);
$l0 = $t4;
$t5 = !__ltu64($l0, $l2);
if ($t5) { break 2; }
$l0 = ($l1 + (__mul32($l0, 2936))) & 0xFFFFFFFF;
$t6 = __loadI328U($l0 + 2909);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 2898);
$t9 = ($t8 === 2);
if ($t9) { break 1; }
$t10 = F279::run($l0);
$t11 = $t10 & 1;
if ($t11) { break 1; }
$t12 = __loadI328U($l0 + 2854);
$l3 = (int)(($t12 === 0));
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F41::run(772307136, 16);
throw new \RuntimeException('wasm trap: unreachable');
}
}
