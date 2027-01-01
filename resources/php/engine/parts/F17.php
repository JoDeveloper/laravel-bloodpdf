<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F17 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 22;
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$t1 = ($l1 < 4);
if ($t1) { break 1; }
$t2 = ($l1 > 1073741824);
if ($t2) { break 1; }
$t3 = ((__popcnt($l1)) > 1);
if ($t3) { break 1; }
$l3 = 12;
$t4 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0));
if ($t4) { break 1; }
$t5 = F3::run($l2, $l1);
$l1 = $t5;
$t6 = ($l1 === 0);
if ($t6) { break 1; }
__storeI32($l0, $l1);
$l3 = 0;
} while (false);
return $l3;
}
}
