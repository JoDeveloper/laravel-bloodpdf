<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1668 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 1;
do {
do {
$t0 = ($l1 !== 2294967296);
if ($t0) { break 1; }
if (($addr = $l0 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 > 2);
if ($t2) { break 1; }
if (($addr = $l0 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 < (0.999));
if ($t4) { break 1; }
$t5 = F168::run($l0);
$l1 = $t5;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6 & 255;
if ($t7) { break 1; }
$t8 = $l1 & 1;
if ($t8) { break 1; }
if (($addr = $l0 + 3111) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { break 2; }
if (($addr = $l0 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = $t11;
if ($t12) { break 2; }
$l2 = 1;
$t13 = __loadI64((($l0 + 1936) & 0xFFFFFFFF));
$t14 = ($t13 !== 0);
if ($t14) { break 1; }
$l2 = 1;
$t15 = F546::run($l0);
$t16 = $t15 & 1;
if ($t16) { break 1; }
if (($addr = $l0 + 3045) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = $t17;
if ($t18) { break 1; }
if (($addr = $l0 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = $t19;
if ($t20) { break 1; }
if (($addr = $l0 + 3048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t21;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
return 1;
}
}
