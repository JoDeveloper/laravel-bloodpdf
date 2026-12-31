<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F949 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = __loadI328U((($l0 + 2843) & 0xFFFFFFFF));
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 424);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U($l0 + 176);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 2416) & 0xFFFFFFFF));
$l2 = $t6;
$t7 = __loadI64((($l0 + 2408) & 0xFFFFFFFF));
$l1 = (int)((((($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t7) !== 0));
} while (false);
return $l1;
}
}
