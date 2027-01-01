<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F951 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
F97::run(($l2 + 8) & 0xFFFFFFFF, $l3);
F189::run(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t3);
$t4 = __loadI64($l2 + 16);
__storeI64($l0 + 8, $t4);
$t5 = __loadI64($l2 + 8);
__storeI64($l0, $t5);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
