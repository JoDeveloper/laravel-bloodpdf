<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F542 {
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
$t0 = __loadI64($l0 + 56);
$l3 = $t0;
$l4 = (__ltu64(13, $l3)) ? $l3 : 13;
$t1 = __loadI64($l0 + 64);
$l5 = $t1;
$t2 = !__ltu64($l5, $l4);
if ($t2) { break 1; }
$t3 = __loadI6432U($l0 + 48);
$l6 = $l5 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $t3, $l3, $l5, 4, (($l5 < 1)) ? $l4 : ((__ltu64($l6, $l4)) ? $l4 : $l6), 0, 4048674437);
$t4 = __loadI64($l2 + 8);
$l4 = $t4;
$t5 = __loadI64($l2 + 24);
__storeI64($l0 + 64, $t5);
__storeI32($l0 + 52, 0);
__storeI6432($l0 + 48, $l4);
} while (false);
$l7 = ($l0 + 48) & 0xFFFFFFFF;
do {
$t6 = ($l3 === 0);
if ($t6) { break 1; }
__storeI64($l0 + 56, 0);
} while (false);
$t7 = F74::run($l7, 4, 4048674437);
__storeI6432($t7, $l1);
$t8 = F295::run(2, 8, 4048674437);
$l7 = ($t8 & 0xFFFFFFFF);
__storeI64($l7, ((__shru64($l1, 25)) & 127) | -9187201950435737600);
__storeI64($l7 + 8, -9187201950435737472);
do {
$t9 = __loadI64($l0 + 16);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI6432U($l0);
F85::run($t11);
} while (false);
__storeI64($l0 + 16, 2);
__storeI64($l0 + 8, 2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l7);
$t12 = F270::run(16, 4, 4048674437);
$l3 = $t12;
do {
$t13 = __loadI64($l0 + 40);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l0 + 24);
F85::run($t15);
} while (false);
__storeI64($l0 + 72, 11);
__storeI64($l0 + 40, 16);
__storeI64($l0 + 32, 16);
__storeI32($l0 + 28, 0);
__storeI6432($l0 + 24, $l3);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
