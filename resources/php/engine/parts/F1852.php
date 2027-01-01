<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1852 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l4 = 0;
do {
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = (((int)(($l5 > (0.0)))) === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t2;
$t3 = ($l6 < 2);
if ($t3) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = ($l5 != $t4);
if ($t5) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($l5 != $t6);
if ($t7) { break 1; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = ($l5 != $t8);
if ($t9) { break 1; }
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($l6 !== ($t10 & 255));
if ($t11) { break 1; }
if (($addr = $l2 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = ($l6 !== ($t12 & 255));
if ($t13) { break 1; }
if (($addr = $l3 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($l6 !== ($t14 & 255));
if ($t15) { break 1; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t16 = F104::run($l0, ($l1 + 8) & 0xFFFFFFFF);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
$t18 = F104::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 1; }
$t20 = F104::run($l0, ($l3 + 8) & 0xFFFFFFFF);
$l4 = $t20;
} while (false);
return $l4;
}
}
