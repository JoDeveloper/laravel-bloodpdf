<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1465 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$l1 = __add64($l3, $l1);
$t2 = __ltu64($l1, $l3);
if ($t2) { break 2; }
$t3 = __loadI32($l0);
$l4 = $t3;
do {
$t4 = __loadI64($l0 + 8);
$l5 = $t4;
$l1 = (__ltu64($l5, $l1)) ? $l1 : $l5;
$t5 = ($l1 === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l0 + 16);
$l6 = $t6;
$t7 = !__ltu64($l6, $l1);
if ($t7) { break 1; }
$l7 = $l6 << (1 & 63);
F138::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l5, $l6, 8, (($l6 < 1)) ? $l1 : ((__ltu64($l7, $l1)) ? $l1 : $l7), 0, 2554739095);
$t8 = __loadI32($l2 + 8);
$l4 = $t8;
$t9 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t9);
__storeI64($l0 + 8, $l5);
__storeI32($l0, $l4);
} while (false);
$t10 = ($l4 === 0);
if ($t10) { break 1; }
$t11 = !__ltu64($l3, $l5);
if ($t11) { break 1; }
__storeI64($l0 + 8, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1277369547, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
