<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1897 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
$t1 = __loadI64($l1 + 8);
$l5 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = !__ltu64($l5, $l3);
if ($t2) { break 1; }
$l3 = 0;
$l5 = 1;
break 2;
} while (false);
F2626::run($l4, $l1, $l3, $l5, $l2);
$t3 = __loadI64($l4 + 8);
$t4 = __loadI64($l4);
$l1 = (int)(($t4 === 0));
$l3 = ($l1) ? 0 : $t3;
$l5 = $l1;
} while (false);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
