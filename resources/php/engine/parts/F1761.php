<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1761 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l4 = 0;
do {
$t0 = __loadI64($l1 + 1424);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1416);
$t3 = __loadI32((($t2 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t3;
} while (false);
do {
$t4 = __loadI64($l1 + 264);
$t5 = __ltu64($l4, $t4);
if ($t5) { break 1; }
F48::run(119401826, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = __loadI32($l1 + 256);
$t7 = __loadI32(((($l3 & 255) << (2 & 31)) & 0xFFFFFFFF) + 1224628);
F524::run($l0, ((($t6 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + $t7) & 0xFFFFFFFF);
}
}
