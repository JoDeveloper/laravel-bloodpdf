<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1255 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = ((7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = !(($l1 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
break 7;
} while (false);
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2;
$t3 = ($l2 !== 137);
if ($t3) { break 2; }
do {
$t4 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t5 = ($t4 !== 80);
if ($t5) { break 1; }
$t6 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t7 = ($t6 !== 78);
if ($t7) { break 1; }
$t8 = __loadI328U((($l0 + 3) & 0xFFFFFFFF));
$t9 = ($t8 !== 71);
if ($t9) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t10 = ((53 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t10) { break 6; }
$l2 = 137;
break 3;
} while (false);
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t11;
} while (false);
do {
$t12 = (($l2 & 255) !== 255);
if ($t12) { break 1; }
do {
$t13 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t14 = ($t13 !== 216);
if ($t14) { break 1; }
$l3 = 2;
break 5;
} while (false);
$t15 = ((53 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t15) { break 5; }
$l2 = 255;
break 2;
} while (false);
$t16 = !((53 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
$t17 = (($l2 & 255) !== 66);
if ($t17) { break 2; }
$t18 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t19 = ($t18 !== 77);
if ($t19) { break 4; }
$s0 = 3;
return $s0;
} while (false);
$t20 = !((13 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t20) { break 3; }
} while (false);
$l3 = 0;
$t21 = (($l2 & 255) !== 71);
if ($t21) { break 1; }
$t22 = __loadI328U((($l0 + 1) & 0xFFFFFFFF));
$t23 = ($t22 !== 73);
if ($t23) { break 1; }
$t24 = __loadI328U((($l0 + 2) & 0xFFFFFFFF));
$t25 = ($t24 !== 70);
if ($t25) { break 1; }
$t26 = __loadI328U((($l0 + 3) & 0xFFFFFFFF));
$s0 = (($t26 === 56)) ? 4 : 0;
return $s0;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
return 0;
}
}
