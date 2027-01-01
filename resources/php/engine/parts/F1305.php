<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1305 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0.0;
$l7 = 0;
$l6 = 0.0;
do {
$t0 = F82::run($l2);
$t1 = $t0 & 1;
if ($t1) { break 1; }
do {
$t2 = ($l1 < 14);
if ($t2) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t4 = !(($l7 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l6 = $l3;
do {
$t5 = ($l3 <= (0.0));
if ($t5) { break 1; }
$l6 = (__fdiv((\floor((($l3 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t6 + ((($l7 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = F79::run($l1, $l2);
$l0 = $t7;
do {
$t8 = F1303::run($l1, $l5);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
$t10 = F1016::run($l1, $l2, $l0, $l5);
$l0 = $t10;
} while (false);
do {
$t11 = $l4 & 1;
if ($t11) { break 1; }
$t12 = F1306::run($l1, $l0, (\floor((($l6 * (85.33333333333333)) + (1.0E-9)))) * (0.01171875));
$s0 = $t12;
return $s0;
} while (false);
$t13 = __loadI3216U((($l1 + 768) & 0xFFFFFFFF));
$t14 = F916::run($l3, $t13);
$t15 = F1307::run($l1, $l0);
$s0 = $t14 * ((float)($t15 & 65535));
return $s0;
} while (false);
$t16 = F1308::run((((($l1 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l1 : 0, $l2);
$l6 = $l3 * (__fdiv(((float)($t16 & 65535)), (1000.0)));
} while (false);
return $l6;
}
}
