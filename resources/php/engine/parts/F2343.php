<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2343 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI64($l2 + 16);
$l3 = $t0;
$t1 = __loadI64($l2 + 8);
$t2 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l1);
$t4 = __loadI64($l1 + 16);
$l3 = $t4;
$l4 = (int)(($l3 < -6917529027641081856));
$t5 = __loadI64($l1 + 8);
F98::run($l0, ($l4) ? $l1 : $t3, ($l4) ? ((__shru64($l3, 56)) & 31) : $t5);
F1736::run($l0, $l2);
} while (false);
}
}
