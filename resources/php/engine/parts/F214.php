<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F214 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l0);
$l4 = $t1;
do {
$t2 = __loadI64($l0 + 8);
$l5 = $t2;
$l6 = __add64($l5, $l2);
$t3 = __loadI64($l0 + 16);
$l7 = $t3;
$t4 = !__ltu64($l7, $l6);
if ($t4) { break 1; }
$l8 = $l7 << (1 & 63);
F78::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l5, $l7, $l5, (__ltu64($l8, $l6)) ? $l6 : $l8, 1, 1657584233);
$t5 = __loadI32($l3 + 8);
$l4 = $t5;
$t6 = __loadI64($l3 + 24);
$l7 = $t6;
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
__storeI64($l0 + 8, $l6);
$t7 = __ltu64(4294967295, ($l6 | $l5));
if ($t7) { break 2; }
$t8 = __ltu64($l7, $l2);
if ($t8) { break 2; }
$t9 = __ltu64((__sub64($l7, $l2)), $l5);
if ($t9) { break 2; }
$l0 = ($l2 & 0xFFFFFFFF);
$t10 = ($l0 === 0);
if ($t10) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(828792116, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
