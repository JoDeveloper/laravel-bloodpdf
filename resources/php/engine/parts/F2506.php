<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2506 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$t0 = __loadI328U($l0 + 64);
$t1 = __loadF64((($l0 + ((($t0 << (3 & 31)) & 0xFFFFFFFF) & 8)) & 0xFFFFFFFF));
$l2 = $t1;
do {
do {
do {
$t2 = __loadI328U($l0 + 65);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 32);
$l3 = $t4;
$l4 = __sub64($l3, $l1);
$t5 = __ltu64($l3, $l4);
if ($t5) { break 2; }
$l1 = __add64($l4, -1);
$t6 = __ltu64($l4, $l1);
if ($t6) { break 3; }
} while (false);
do {
do {
$t7 = __loadI328U($l0 + 67);
$t8 = $t7;
if ($t8) { break 1; }
$l5 = 0.0;
$t9 = __loadI64($l0 + 32);
$t10 = ($t9 !== 1);
if ($t10) { break 2; }
} while (false);
$l5 = 0.5;
} while (false);
$t11 = F2507::run($l0);
$s0 = $l2 + ($t11 * ($l5 + (__u64tof($l1))));
return $s0;
} while (false);
F45::run(539931615, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(539931615, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
