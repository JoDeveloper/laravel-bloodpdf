<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F830 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = __loadI64($l0 + 16);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
$t3 = __loadI64($l1 + 8);
$l3 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t3;
$t4 = __ltu64($l4, $l3);
if ($t4) { break 1; }
$t5 = F2524::run($l0, __sub64($l4, $l3), $l1);
$l2 = $t5;
} while (false);
return $l2;
}
}
