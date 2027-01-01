<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2152 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$l1 = __add64($l3, $l1);
$t2 = __loadI64($l0 + 16);
$l4 = $t2;
$t3 = !__ltu64($l4, $l1);
if ($t3) { break 1; }
$t4 = __loadI6432U($l0);
$l5 = $l4 << (1 & 63);
F78::run(($l2 + 8) & 0xFFFFFFFF, $t4, $l3, $l4, 56, (($l4 < 1)) ? $l1 : ((__ltu64($l5, $l1)) ? $l1 : $l5), 0, 1164100693);
$t5 = __loadI64($l2 + 8);
$l1 = $t5;
$t6 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t6);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
