<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2065 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$t1 = __ltu64($l1, $l3);
if ($t1) { break 1; }
$l1 = __add64($l1, 1);
$t2 = ($l1 === 0);
if ($t2) { break 2; }
do {
$t3 = ($l1 === $l3);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 16);
$l4 = $t4;
$t5 = !__ltu64($l4, $l1);
if ($t5) { break 1; }
$t6 = __loadI6432U($l0);
$l5 = $l4 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $t6, $l3, $l4, 8, (($l4 < 1)) ? $l1 : ((__ltu64($l5, $l1)) ? $l1 : $l5), 0, 1164100693);
$t7 = __loadI64($l2 + 8);
$l4 = $t7;
$t8 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t8);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l4);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = !__ltu64($l3, $l1);
if ($t9) { break 2; }
$t10 = F74::run($l0, 8, 3176791905);
__storeI64($t10, 0);
$t11 = __loadI64($l0 + 8);
$l3 = $t11;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1588395952, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
