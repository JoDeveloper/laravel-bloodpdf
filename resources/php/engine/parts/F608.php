<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F608 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$t2 = !(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t3;
$t4 = ($l4 > 14);
if ($t4) { break 1; }
$t5 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 16433) === 0);
if ($t5) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t6 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7;
if ($t8) { break 1; }
if (($addr = $l1 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { break 1; }
if (($addr = $l1 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = (($t11 & 6) === 2);
if ($t12) { break 1; }
$t13 = F168::run($l1);
$t14 = $t13 & 1;
if ($t14) { break 1; }
$t15 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l2 = (int)(($t15 !== 0));
} while (false);
return $l2;
}
}
