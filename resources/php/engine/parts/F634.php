<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F634 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t0;
do {
do {
do {
do {
do {
do {
$t1 = (($l2 & 1) === 0);
if ($t1) { break 1; }
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2 & 1;
if ($t3) { break 1; }
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = $t4;
if ($t5) { break 1; }
$t6 = $l9 & 1;
if ($t6) { break 2; }
} while (false);
$t7 = $l9 & 1;
if ($t7) { break 4; }
$t8 = (((int)(($l1 > (0.0)))) === 0);
if ($t8) { break 3; }
$t9 = F414::run($l0);
$t10 = (((int)(($l1 <= $t9))) === 0);
if ($t10) { break 2; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l1 + $t11);
return;
} while (false);
__storeI328($l3, 1);
do {
do {
$t12 = ($l4 != (0.0));
if ($t12) { break 1; }
$l10 = $l4 + $l5;
$t13 = F413::run($l5, $l1);
$l11 = $t13;
break 2;
} while (false);
$l10 = $l4 + $l5;
$l11 = $l1 + $l10;
} while (false);
$l12 = 0.0;
do {
$l1 = ($l6 & 1) ? $l10 : ((($l4 == (0.0))) ? $l11 : ($l1 + $l5));
$t14 = F414::run($l0);
$t15 = ($l1 > $t14);
if ($t15) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $l1 + $t16);
do {
$t17 = (((int)(($l4 > (0.0)))) === 0);
if ($t17) { break 1; }
$t18 = (($l6 & 1) === 0);
if ($t18) { break 1; }
__storeI328($l0 + 3254, 0);
} while (false);
if (($addr = $l0 + 3252) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l12 = ($t19) ? ($l11 - $l1) : (0.0);
} while (false);
__storeF64($l7, $l12);
return;
} while (false);
$t20 = $l8 & 1;
if ($t20) { break 3; }
} while (false);
$t21 = (((int)(($l1 < (0.0)))) === 0);
if ($t21) { break 1; }
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t22;
$l1 = $l1 + $l5;
$l4 = 0.0;
do {
do {
$t23 = (((int)(($l5 < (0.0)))) === 0);
if ($t23) { break 1; }
$l4 = $l1;
break 2;
} while (false);
$t24 = (((int)(($l1 >= (0.0)))) === 0);
if ($t24) { break 1; }
$l4 = $l1;
$t25 = ($l1 != (0.0));
if ($t25) { break 1; }
$l4 = 0.0;
} while (false);
__storeF64($l0 + 3144, $l4);
} while (false);
return;
} while (false);
F417::run($l0);
}
}
