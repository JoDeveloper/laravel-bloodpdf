<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1432 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
$l14 = 0.0;
$l15 = 0.0;
$l14 = 0.0;
do {
$t0 = ($l1 > ($l5 + (1.0)));
if ($t0) { break 1; }
$t1 = ($l1 < ($l3 + (-1.0)));
if ($t1) { break 1; }
$t2 = ($l0 < ($l2 + (-1.0)));
if ($t2) { break 1; }
$t3 = ($l0 > ($l4 + (1.0)));
if ($t3) { break 1; }
do {
do {
$t4 = (((int)(($l6 > (0.01)))) === 0);
if ($t4) { break 1; }
$t5 = (((int)(($l7 > (0.01)))) === 0);
if ($t5) { break 1; }
$l14 = $l2 + $l6;
$t6 = (((int)(($l0 < $l14))) === 0);
if ($t6) { break 1; }
$l15 = $l3 + $l7;
$t7 = (((int)(($l1 < $l15))) === 0);
if ($t7) { break 1; }
$t8 = F1436::run($l14 - $l0, $l15 - $l1, $l6, $l7);
$l1 = $t8;
break 2;
} while (false);
do {
$t9 = (((int)(($l8 > (0.01)))) === 0);
if ($t9) { break 1; }
$t10 = (((int)(($l9 > (0.01)))) === 0);
if ($t10) { break 1; }
$l14 = $l4 - $l8;
$t11 = (((int)(($l0 > $l14))) === 0);
if ($t11) { break 1; }
$l6 = $l3 + $l9;
$t12 = (((int)(($l1 < $l6))) === 0);
if ($t12) { break 1; }
$t13 = F1436::run($l0 - $l14, $l6 - $l1, $l8, $l9);
$l1 = $t13;
break 2;
} while (false);
do {
$t14 = (((int)(($l10 > (0.01)))) === 0);
if ($t14) { break 1; }
$t15 = (((int)(($l11 > (0.01)))) === 0);
if ($t15) { break 1; }
$l14 = $l4 - $l10;
$t16 = (((int)(($l0 > $l14))) === 0);
if ($t16) { break 1; }
$l6 = $l5 - $l11;
$t17 = (((int)(($l1 > $l6))) === 0);
if ($t17) { break 1; }
$t18 = F1436::run($l0 - $l14, $l1 - $l6, $l10, $l11);
$l1 = $t18;
break 2;
} while (false);
do {
$t19 = (((int)(($l12 > (0.01)))) === 0);
if ($t19) { break 1; }
$t20 = (((int)(($l13 > (0.01)))) === 0);
if ($t20) { break 1; }
$l14 = $l2 + $l12;
$t21 = (((int)(($l0 < $l14))) === 0);
if ($t21) { break 1; }
$l6 = $l5 - $l13;
$t22 = (((int)(($l1 > $l6))) === 0);
if ($t22) { break 1; }
$t23 = F1436::run($l14 - $l0, $l1 - $l6, $l12, $l13);
$l1 = $t23;
break 2;
} while (false);
$t24 = F152::run($l2 - $l0, $l0 - $l4);
$t25 = F152::run($l3 - $l1, $l1 - $l5);
$t26 = F152::run($t24, $t25);
$l1 = $t26;
} while (false);
$t27 = F375::run((0.5) - $l1, 0.0, 1.0);
$l14 = $t27;
} while (false);
return $l14;
}
}
