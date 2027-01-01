<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F989 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 4294967295;
do {
do {
$t0 = F152::run($l0);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
if (($addr = $l2 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = (($t2 & 6) === 2);
if ($t3) { break 1; }
do {
if (($addr = $l0 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = (($t4 & 28) === 4);
if ($t5) { break 1; }
if (($addr = $l2 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 2; }
if (($addr = $l2 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l2 = (($t8 + 4294967293) & 0xFFFFFFFF) & 255;
$t9 = ($l2 > 6);
if ($t9) { break 1; }
$t10 = (85 >> ($l2 & 31)) & 1;
if ($t10) { break 2; }
} while (false);
if (($addr = $l0 + 3059) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = $t11;
if ($t12) { break 2; }
if (($addr = $l0 + 3060) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = $t13;
if ($t14) { break 2; }
$l3 = $l1;
if (($addr = $l0 + 3061) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15;
if ($t16) { break 1; }
if (($addr = $l0 + 2988) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t17;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
return $l1;
}
}
