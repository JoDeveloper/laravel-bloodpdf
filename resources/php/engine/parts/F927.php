<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F927 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = 0.0;
$l6 = 0.0;
do {
if (($addr = $l1 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$l7 = ($l1 + 1376) & 0xFFFFFFFF;
$t2 = __loadI328U((($l1 + 1392) & 0xFFFFFFFF));
$l8 = $t2;
do {
do {
do {
do {
$t3 = __loadI328U((($l1 + 1440) & 0xFFFFFFFF));
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l9 = ($l1 + 1424) & 0xFFFFFFFF;
$t5 = (($l8 & 255) === 0);
if ($t5) { break 2; }
$t6 = (($l4 & 1) === 0);
if ($t6) { break 2; }
$t7 = F252::run($l7, $l2);
$l5 = -$t7;
break 4;
} while (false);
$t8 = $l8 & 255;
if ($t8) { break 2; }
$l5 = 0.0;
break 3;
} while (false);
$t9 = F252::run($l9, $l2);
$l5 = $t9;
break 2;
} while (false);
$t10 = F252::run($l7, $l2);
$l5 = -$t10;
} while (false);
$l4 = 0;
do {
do {
$t11 = __loadI328U((($l1 + 1368) & 0xFFFFFFFF));
$l8 = $t11;
$t12 = ($l8 === 0);
if ($t12) { break 1; }
$t13 = (((int)(($l3 < (0.0)))) === 0);
if ($t13) { break 2; }
$t14 = ($l8 === 2);
if ($t14) { break 1; }
$t15 = __loadF64((($l1 + 1360) & 0xFFFFFFFF));
$l4 = ((int)(($l8 !== 3))) | ((int)(($t15 == (0.0))));
} while (false);
do {
$t16 = __loadI328U((($l1 + 1416) & 0xFFFFFFFF));
$l8 = $t16;
$t17 = ($l8 === 0);
if ($t17) { break 1; }
do {
do {
$t18 = (((int)(($l3 < (0.0)))) === 0);
if ($t18) { break 1; }
$t19 = $l4;
if ($t19) { break 4; }
$l6 = 0.0;
$t20 = ($l8 === 2);
if ($t20) { break 5; }
$t21 = ($l8 !== 3);
if ($t21) { break 2; }
$t22 = __loadF64((($l1 + 1408) & 0xFFFFFFFF));
$t23 = ($t22 == (0.0));
if ($t23) { break 2; }
break 5;
} while (false);
$t24 = $l4;
if ($t24) { break 3; }
} while (false);
$l1 = ($l1 + 1400) & 0xFFFFFFFF;
$l6 = 0.0;
do {
$t25 = (((int)(($l3 >= (0.0)))) === 0);
if ($t25) { break 1; }
$l6 = $l3;
$t26 = ($l3 != (0.0));
if ($t26) { break 1; }
$l6 = 0.0;
} while (false);
$t27 = F252::run($l1, $l6);
$l6 = -$t27;
break 3;
} while (false);
$l6 = 0.0;
$t28 = ($l4 === 0);
if ($t28) { break 2; }
} while (false);
$l1 = ($l1 + 1352) & 0xFFFFFFFF;
$l6 = 0.0;
do {
$t29 = (((int)(($l3 >= (0.0)))) === 0);
if ($t29) { break 1; }
$l6 = $l3;
$t30 = ($l3 != (0.0));
if ($t30) { break 1; }
$l6 = 0.0;
} while (false);
$t31 = F252::run($l1, $l6);
$l6 = $t31;
} while (false);
__storeF64($l0, $l5);
__storeF64($l0 + 8, $l6);
}
}
