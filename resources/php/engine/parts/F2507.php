<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2507 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
F182::run(($l7 + 312) & 0xFFFFFFFF, $l2, 1246248);
if (($addr = $l7 + 320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l7 + 312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t1;
$l9 = (($l8 === 1)) ? $t0 : 2;
$l9 = ((int)((($l9 & 255) === 2))) | $l9;
do {
$t2 = ($l8 < 2);
if ($t2) { break 1; }
F178::run(($l7 + 312) & 0xFFFFFFFF);
} while (false);
do {
$t3 = (($l9 & 1) === 0);
if ($t3) { break 1; }
F182::run(($l7 + 392) & 0xFFFFFFFF, $l2, 1247304);
F182::run(($l7 + 256) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1246248);
if (($addr = $l7 + 264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l7 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t5;
$l8 = (($l2 === 1)) ? $t4 : 2;
$l8 = ((int)((($l8 & 255) === 2))) | $l8;
do {
$t6 = ($l2 < 2);
if ($t6) { break 1; }
F178::run(($l7 + 256) & 0xFFFFFFFF);
} while (false);
do {
do {
$t7 = $l8 & 1;
if ($t7) { break 1; }
if (($addr = $l7 + 392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 < 2);
if ($t9) { break 3; }
break 2;
} while (false);
F182::run(($l7 + 200) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1246320);
F223::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 200) & 0xFFFFFFFF, 1244976, $l4, $l4, 1244976);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 384, $t10);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 376, $t11);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 368, $t12);
do {
if (($addr = $l7 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 < 2);
if ($t14) { break 1; }
F178::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
F182::run(($l7 + 144) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1245240);
$t15 = F195::run(($l7 + 144) & 0xFFFFFFFF, 8.0);
$l10 = $t15;
do {
if (($addr = $l7 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = ($t16 < 2);
if ($t17) { break 1; }
F178::run(($l7 + 144) & 0xFFFFFFFF);
} while (false);
F182::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 392) & 0xFFFFFFFF, 1245840);
F182::run(($l7 + 88) & 0xFFFFFFFF, $l3, 1245840);
$t18 = F195::run(($l7 + 88) & 0xFFFFFFFF, 12.0);
$l11 = $t18;
do {
if (($addr = $l7 + 88) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 < 2);
if ($t20) { break 1; }
F178::run(($l7 + 88) & 0xFFFFFFFF);
} while (false);
$t21 = F195::run(($l7 + 32) & 0xFFFFFFFF, $l11);
$l11 = $t21;
do {
if (($addr = $l7 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 < 2);
if ($t23) { break 1; }
F178::run(($l7 + 32) & 0xFFFFFFFF);
} while (false);
do {
$t24 = (($l6 & 1) === 0);
if ($t24) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F204::run($l0, ($l7 + 368) & 0xFFFFFFFF, $l5, ($l11 * (0.5)) + ($l10 + ($t25 + $t26)), 1247160, ($l7 + 392) & 0xFFFFFFFF, $l3, 12.0, 1247520);
do {
if (($addr = $l7 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F64::run(($l7 + 368) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = ($t29 >= 2);
if ($t30) { break 2; }
break 3;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F204::run($l0, ($l7 + 368) & 0xFFFFFFFF, $t31 - $l10, $l5, 1244592, ($l7 + 392) & 0xFFFFFFFF, $l3, 12.0, 1247520);
do {
if (($addr = $l7 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l7 + 368) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = ($t34 < 2);
if ($t35) { break 2; }
} while (false);
F178::run(($l7 + 392) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 448) & 0xFFFFFFFF;
}
}
