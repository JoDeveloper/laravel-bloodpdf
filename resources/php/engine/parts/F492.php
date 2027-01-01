<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F492 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l5 = 1.0;
do {
$t0 = ($l4 >= 256);
if ($t0) { break 1; }
$l5 = 1.0;
do {
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = ($l6 === 4294967295);
if ($t2) { break 1; }
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t5 + ((($l6 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6 + 660) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = ($l7 < 2);
if ($t7) { break 1; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8 + $t9;
$t10 = (((int)(($l8 >= ($l3 + (-0.5))))) === 0);
if ($t10) { break 1; }
$l9 = 0.0;
do {
$l10 = ((\floor(((($l2 * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$l11 = (float)$l7;
if (($addr = $l6 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = ((\floor(((((($l11 + (-1.0)) * $t11) * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75);
$l13 = $l10 - $l12;
$t12 = (((int)(($l13 >= (0.0)))) === 0);
if ($t12) { break 1; }
$l9 = $l13;
$t13 = ($l13 != (0.0));
if ($t13) { break 1; }
$l9 = 0.0;
} while (false);
$l11 = $l12 + ((((\floor(((((__fdiv($l9, $l11)) * (1.3333333333333333)) * (64.0)) + (0.5)))) * (0.015625)) * (0.75)) * $l11);
$t14 = (((int)(($l11 > ($l10 + (1.0E-6))))) === 0);
if ($t14) { break 1; }
$t15 = F515::run($l0, $l1, $l8 + (-0.5), 0);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
$l5 = 1.0;
$l11 = __fdiv($l10, $l11);
$t17 = ($l11 > (1.0));
if ($t17) { break 1; }
$t18 = ($l11 != $l11);
if ($t18) { break 1; }
$l5 = $l11;
$t19 = ($l11 != (1.0));
if ($t19) { break 1; }
$l5 = 1.0;
} while (false);
$l6 = ($l4 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t20;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l14 === 0);
if ($t21) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t23 = F492::run(($t22 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l6);
$l11 = $t23;
$l5 = (($l11 < $l5)) ? $l11 : $l5;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l5;
}
}
