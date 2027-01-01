<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F198 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F182::run(($l4 + 344) & 0xFFFFFFFF, $l1, 1238448);
F182::run(($l4 + 288) & 0xFFFFFFFF, $l1, 1238904);
F182::run(($l4 + 232) & 0xFFFFFFFF, $l1, 1244784);
if (($addr = $l4 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t0;
if (($addr = $l4 + 240) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l6 = ((int)(($l5 === 1))) & $t1;
do {
$t2 = ($l5 < 2);
if ($t2) { break 1; }
F178::run(($l4 + 232) & 0xFFFFFFFF);
} while (false);
do {
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = F197::run($l2, 0.0);
$l2 = $t4;
$t5 = F196::run($l3, 0.0);
$l3 = $t5;
} while (false);
F182::run(($l4 + 176) & 0xFFFFFFFF, $l1, 1217232);
$t6 = F195::run(($l4 + 176) & 0xFFFFFFFF, $l2);
$l7 = $t6;
do {
if (($addr = $l4 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 < 2);
if ($t8) { break 1; }
F178::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t9 = F197::run($l2, $l7);
$l2 = $t9;
F182::run(($l4 + 120) & 0xFFFFFFFF, $l1, 1217256);
$t10 = F195::run(($l4 + 120) & 0xFFFFFFFF, $l3);
$l7 = $t10;
do {
if (($addr = $l4 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 < 2);
if ($t12) { break 1; }
F178::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
$t13 = F196::run($l3, $l7);
$l7 = $t13;
$t14 = F195::run(($l4 + 344) & 0xFFFFFFFF, $l2);
$l3 = $t14;
do {
$t15 = F195::run(($l4 + 288) & 0xFFFFFFFF, $l7);
$l2 = $t15;
$t16 = (((int)(($l2 <= $l3))) === 0);
if ($t16) { break 1; }
$t17 = F196::run(1.0, (\abs($l3)) * (0.05));
$l7 = $t17;
if (($addr = $l4 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t18;
do {
do {
do {
if (($addr = $l4 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = (($l5 & 255) === 0);
if ($t21) { break 2; }
break 3;
} while (false);
$t22 = (($l5 & 255) === 0);
if ($t22) { break 2; }
$l3 = $l2 - $l7;
break 3;
} while (false);
$l2 = $l3 + $l7;
break 2;
} while (false);
$l3 = (($l3 != (0.0))) ? ($l3 - $l7) : $l3;
$l2 = $l2 + $l7;
} while (false);
F182::run(($l4 + 64) & 0xFFFFFFFF, $l1, 1217280);
$t23 = F195::run(($l4 + 64) & 0xFFFFFFFF, 5.0);
$l7 = $t23;
do {
if (($addr = $l4 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$t25 = ($t24 < 2);
if ($t25) { break 1; }
F178::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
F182::run(($l4 + 8) & 0xFFFFFFFF, $l1, 1245000);
$l8 = $l2 - $l3;
$t26 = F475::run($l8, (($l7 < (1.0))) ? (1.0) : ((($l7 > (511.0))) ? (511.0) : $l7));
$l9 = $t26;
$t27 = F195::run(($l4 + 8) & 0xFFFFFFFF, $l9);
$l7 = $t27;
do {
if (($addr = $l4 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 < 2);
if ($t29) { break 1; }
F178::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
$l7 = (($l7 <= (0.0))) ? $l9 : ((((__fdiv($l8, $l7)) > (511.0))) ? $l9 : $l7);
do {
do {
if (($addr = $l4 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t30;
$t31 = ($l1 < 2);
if ($t31) { break 1; }
F178::run(($l4 + 344) & 0xFFFFFFFF);
break 2;
} while (false);
$t32 = $l1;
if ($t32) { break 1; }
$l3 = $l7 * (\floor((__fdiv($l3, $l7))));
} while (false);
do {
do {
if (($addr = $l4 + 288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t33;
$t34 = ($l1 < 2);
if ($t34) { break 1; }
F178::run(($l4 + 288) & 0xFFFFFFFF);
break 2;
} while (false);
$t35 = $l1;
if ($t35) { break 1; }
$l2 = $l7 * (\ceil((__fdiv($l2, $l7))));
} while (false);
__storeF64($l0 + 16, $l7);
__storeF64($l0 + 8, $l2);
__storeF64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 400) & 0xFFFFFFFF;
}
}
