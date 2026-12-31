<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F648 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = (((int)(($l3 === 0))) === 0);
if ($t2) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F520::run($l2, $l3);
F89::run($l2, $l1);
$t3 = __loadI32($l2);
$l1 = $t3;
__storeI32($l0, $l1);
$t4 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l2 + 24);
$l4 = $t5;
$t6 = __loadI64($l2 + 8);
$l3 = $t6;
__storeI64($l0 + 8, ($l1) ? ((__ltu64($l4, $l3)) ? $l4 : $l3) : $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
