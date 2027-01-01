<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F949 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$t0 = __loadI328U((($l0 + 3027) & 0xFFFFFFFF));
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l0 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 2520) & 0xFFFFFFFF));
$l2 = $t6;
$t7 = __loadI64((($l0 + 2512) & 0xFFFFFFFF));
$l1 = (int)((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t7) !== 0));
} while (false);
return $l1;
}
}
