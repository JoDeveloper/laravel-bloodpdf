<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2003 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
do {
do {
do {
$t0 = !__ltu64($l2, 281474976710655);
if ($t0) { break 1; }
$l7 = 4;
do {
$t1 = __ltu64($l2, 4);
if ($t1) { break 1; }
$l7 = 281474976710655;
$t2 = __ltu64(140737488355327, $l2);
if ($t2) { break 4; }
$l7 = 1 << ((__sub64(64, (__clz64($l2)))) & 63);
$t3 = __ltu64(2147483647, $l2);
if ($t3) { break 4; }
} while (false);
$t4 = F2004::run(__add64((__mul64($l7, $l4)), 8));
$l8 = $t4;
$t5 = __ltu64(14, $l8);
if ($t5) { break 3; }
do {
do {
$t6 = __ltu64(1, $l8);
if ($t6) { break 1; }
$l7 = 32 << ($l8 & 63);
break 2;
} while (false);
$t7 = __loadI6416U((((((($l8 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF) + 389918) & 0xFFFFFFFF));
$l7 = $t7;
} while (false);
do {
$l8 = __add64($l7, -8);
$t8 = !__ltu64($l7, $l8);
if ($t8) { break 1; }
F38::run(751478869, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = (($l4 & (__add64($l4, -1))) === 0);
if ($t9) { break 2; }
$l7 = (__divu((($l8 & 0xFFFFFFFF)), (($l4 & 0xFFFFFFFF))));
break 3;
} while (false);
F22::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = __shru64($l8, (__ctz64($l4)));
} while (false);
$t10 = F2005::run($l1, $l3, __mul64($l4, $l2), $l7, $l4, $l5, $l6);
$l2 = $t10;
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l2);
}
}
