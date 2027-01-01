<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1647 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI32($l0 + 84);
$l3 = $t0;
$t1 = !__ltu64($l3, $l2);
if ($t1) { break 1; }
$l4 = 0;
do {
$t2 = __loadI328U($l0 + 102);
$t3 = $t2;
if ($t3) { break 1; }
$l0 = ($l1 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t4 = __loadI328U($l0 + 3084);
$t5 = ($t4 === 2);
if ($t5) { break 1; }
$t6 = F170::run($l0);
$t7 = $t6 & 1;
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 3038);
$l4 = (int)(($t8 === 0));
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(854686291, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
