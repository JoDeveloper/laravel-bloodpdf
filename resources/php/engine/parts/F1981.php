<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1981 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = F549::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI64((($l0 + 2656) & 0xFFFFFFFF));
$t3 = ($t2 !== 0);
if ($t3) { break 1; }
$t4 = __loadI64((($l0 + 1896) & 0xFFFFFFFF));
$l2 = $t4;
$t5 = __loadI64((($l0 + 1888) & 0xFFFFFFFF));
$t6 = (((($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t5) !== 0);
if ($t6) { break 1; }
$t7 = __loadI64((($l0 + 1840) & 0xFFFFFFFF));
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
$t9 = __loadI328U($l0 + 3054);
$l1 = (int)(($t9 !== 0));
} while (false);
return $l1;
}
}
