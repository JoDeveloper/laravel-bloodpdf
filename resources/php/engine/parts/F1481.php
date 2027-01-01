<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1481 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = __loadI32($l0 + 72);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 80);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$l2 = $t4;
$t5 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$t6 = (((($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t5) !== 0);
if ($t6) { break 1; }
$t7 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l2 = $t7;
$t8 = __loadI64((($l0 + 32) & 0xFFFFFFFF));
$l1 = (int)((((($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t8) !== 0));
} while (false);
return $l1;
}
}
