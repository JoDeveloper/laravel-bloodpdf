<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1810 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 1000000000;
do {
do {
do {
$l3 = $l1 & 255;
$t0 = ($l3 === 1);
if ($t0) { break 1; }
$l2 = 0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = ($l0 <= (0.0));
if ($t2) { break 1; }
$t3 = F1557::run($l0);
$l4 = __mul64((__s32((__sat_s32(($t3 * (100.0)))))), 10);
$l3 = ($l4 & 0xFFFFFFFF);
$t4 = (((((($l4 >> 32) & 4294967295)) & 0xFFFFFFFF)) !== ((($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3) >> (31 & 31)) & 0xFFFFFFFF));
if ($t4) { break 2; }
$t5 = __loadI32(((($l1 & 255) << (2 & 31)) & 0xFFFFFFFF) + 1244392);
$l2 = $t5;
$t6 = (int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0)));
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
$t7 = ($t6 !== ((int)((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < ($l3 >= 0x80000000 ? $l3 - 0x100000000 : $l3)))));
if ($t7) { break 3; }
} while (false);
$s0 = $l2;
return $s0;
} while (false);
F45::run(716074498, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(716074498, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
