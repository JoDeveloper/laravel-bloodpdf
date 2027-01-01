<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F606 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l2 = $t1;
$t2 = !__ltu64($l2, $t0);
if ($t2) { break 1; }
$l3 = 0;
do {
$t3 = __loadI328U($l0 + 102);
$t4 = ($t3 !== 4);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 256);
$t6 = __loadI328U((((($t5 + (__mul32($l2, 3128))) & 0xFFFFFFFF) + 3070) & 0xFFFFFFFF));
$l3 = (int)(($t6 < 2));
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F48::run(821433828, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
