<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2164 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l0 + 8);
$t1 = F2115::run($t0, $l1);
$l3 = $t1;
do {
$t2 = __loadI64($l0 + 24);
$l4 = $t2;
$t3 = __loadI64($l0 + 8);
$l1 = $t3;
$t4 = __ltu64($l1, $l4);
if ($t4) { break 1; }
do {
$l3 = (__ltu64($l1, $l3)) ? $l3 : $l1;
$t5 = ($l3 === 0);
if ($t5) { break 1; }
do {
$t6 = __loadI64($l0 + 16);
$l5 = $t6;
$t7 = __ltu64($l5, $l3);
if ($t7) { break 1; }
__storeI64($l0 + 8, $l3);
break 2;
} while (false);
$t8 = __loadI32($l0);
$l6 = $l5 << (1 & 63);
F138::run(($l2 + 8) & 0xFFFFFFFF, $t8, $l1, $l5, $l4, (($l5 < 1)) ? $l3 : ((__ltu64($l6, $l3)) ? $l3 : $l6), 1, 2943472325);
$t9 = __loadI64($l2 + 8);
$l1 = $t9;
$t10 = __loadI64($l2 + 16);
$l3 = $t10;
$t11 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t11);
__storeI64($l0 + 8, $l3);
__storeI6432($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1471736162, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
