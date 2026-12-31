<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1520 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l4 = 0;
do {
$t0 = __loadI64($l1 + 1344);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1336);
$t3 = __loadI32((($t2 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t3;
} while (false);
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l4, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l2 = $t6;
$l1 = 2536;
do {
$l3 = $l3 & 255;
$t7 = ($l3 === 3);
if ($t7) { break 1; }
$t8 = __loadI3216U((($l3 << (1 & 31)) & 0xFFFFFFFF) + 387304);
$l1 = $t8;
} while (false);
F939::run($l0, ((($l2 + (__mul32($l4, 2936))) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF);
return;
} while (false);
F41::run(119401826, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
