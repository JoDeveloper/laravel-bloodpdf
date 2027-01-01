<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2272 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI64(0 + 1296800);
$l2 = $t0;
$t1 = ($l2 === -1);
if ($t1) { break 1; }
$l3 = 0;
do {
do {
$t2 = (((int)((($l1 & (__add64($l1, -1))) === 0))) === 0);
if ($t2) { break 1; }
$t3 = __loadI64(0 + 1296808);
$l4 = $t3;
$l5 = __add64((__add64($l0, $l1)), 8);
$t4 = F2566::run($l5);
$l0 = $t4;
$t5 = ($l0 === 0);
if ($t5) { break 1; }
__storeI64(0 + 1296808, __add64($l5, $l4));
__storeI64(0 + 1296800, __add64($l2, 1));
$l3 = (__add64((__add64($l0, $l1)), 7)) & (__sub64(0, $l1));
$l1 = __add64($l3, -8);
$t6 = __ltu64($l3, $l1);
if ($t6) { break 2; }
__storeI64((($l1 & 0xFFFFFFFF)), $l0);
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F45::run(1655168434, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(11, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
