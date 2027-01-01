<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2021 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l1 = 1;
if (((F588::run($l0)) & 1)) { goto B3; }
if ((((namespace\__loadI64((($l0 + 2656) & 0xFFFFFFFF))) !== 0))) { goto B3; }
$l2 = (namespace\__loadI64((($l0 + 1896) & 0xFFFFFFFF)));
$t5 = namespace\__loadI64((($l0 + 1888) & 0xFFFFFFFF));
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t5) !== 0))) { goto B3; }
if ((((namespace\__loadI64((($l0 + 1840) & 0xFFFFFFFF))) !== 0))) { goto B3; }
if (($addr = $l0 + 3054) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (int)(((\ord($__bloodpdfEngineM[$addr])) !== 0));
B3:
return $l1;
}
}
