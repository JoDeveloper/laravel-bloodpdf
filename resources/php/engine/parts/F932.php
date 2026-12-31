<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F932 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = __loadI64($l0 + 264);
$t1 = __loadI32($l1 + 84);
$l6 = $t1;
$t2 = !__ltu64($l6, $t0);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 256);
F933::run($l5, ($t3 + (__mul32($l6, 2936))) & 0xFFFFFFFF, $l2, $l3, $l4);
$t4 = __loadF64($l5 + 8);
$l3 = $t4;
do {
do {
$t5 = __loadF64($l5);
$l2 = $t5;
$t6 = ($l2 != (0.0));
if ($t6) { break 1; }
$t7 = ($l3 == (0.0));
if ($t7) { break 2; }
} while (false);
F171::run($l0, $l1, $l2, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
F41::run(2113620798, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
