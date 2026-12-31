<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F756 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = __loadI64((($l0 + 1768) & 0xFFFFFFFF));
$l2 = $t0;
$t1 = __loadI64((($l0 + 1760) & 0xFFFFFFFF));
$t2 = (((($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
$t3 = __loadI64((($l0 + 1712) & 0xFFFFFFFF));
$l1 = (int)(($t3 !== 0));
} while (false);
return $l1;
}
}
