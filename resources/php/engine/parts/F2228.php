<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2228 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = ($l6 === 0);
if ($t0) { break 1; }
F2000::run($l6);
} while (false);
do {
$t1 = !__ltu64($l2, 281474976710656);
if ($t1) { break 1; }
F2227::run($l7, (__ltu64(1, $l2)) ? $l2 : 1, $l4);
$t2 = __loadI64($l7 + 8);
$l2 = $t2;
$t3 = F2001::run($l2, $l4, $l5, $l6);
$l5 = $t3;
do {
$l6 = (($l1 === 0)) ? 0 : ((__ltu64($l3, $l2)) ? $l3 : $l2);
$t4 = ($l6 === 0);
if ($t4) { break 1; }
$l4 = __mul64($l6, $l4);
$t5 = ($l4 === 0);
if ($t5) { break 1; }
$l8 = ($l4 & 0xFFFFFFFF);
$t6 = ($l8 === 0);
if ($t6) { break 1; }
__copy($__bloodpdfEngineM, ($l5 & 0xFFFFFFFF), ($l1 & 0xFFFFFFFF), $l8);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l6);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
return;
} while (false);
F22::run(7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
