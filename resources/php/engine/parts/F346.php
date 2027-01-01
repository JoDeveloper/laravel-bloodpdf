<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F346 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = __loadI64((($l0 + 184) & 0xFFFFFFFF));
$l2 = $t0;
$t1 = __loadI64((($l0 + 176) & 0xFFFFFFFF));
$t2 = (((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
$t3 = __loadI64((($l0 + 208) & 0xFFFFFFFF));
$l2 = $t3;
$t4 = __loadI64((($l0 + 200) & 0xFFFFFFFF));
$l1 = (int)((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t4) !== 0));
} while (false);
return $l1;
}
}
