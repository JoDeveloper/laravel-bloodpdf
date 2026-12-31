<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2223 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 24, $l4);
__storeI64($l6 + 16, $l3);
__storeI64($l6 + 8, $l2);
do {
do {
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$t1 = __loadI64($l1);
$l4 = $t1;
$t2 = __ltu64($l4, $l3);
if ($t2) { break 1; }
$l5 = __add64($l4, $l5);
$l4 = (__ltu64($l5, $l4)) ? -1 : $l5;
break 2;
} while (false);
$t3 = __loadI32($l0);
$t4 = __loadI64($l0 + 8);
$l3 = __sub64($l3, $l4);
F2016::run($t3, $t4, $l4, ($l6 + 8) & 0xFFFFFFFF, 24, 0, (__ltu64($l5, $l3)) ? $l5 : $l3);
$l4 = __add64($l4, $l5);
} while (false);
__storeI64($l1, $l4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
