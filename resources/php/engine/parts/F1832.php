<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1832 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$t0 = F157::run($l1, $l3);
$l9 = $t0;
$t1 = F152::run($l1, $l3);
$l10 = $t1;
do {
$t2 = ($l9 > $l5);
if ($t2) { break 1; }
$t3 = ($l10 < $l4);
if ($t3) { break 1; }
do {
$t4 = (((int)(($l1 >= $l4))) === 0);
if ($t4) { break 1; }
$t5 = (((int)(($l1 <= $l5))) === 0);
if ($t5) { break 1; }
do {
do {
$t6 = __loadI328U($l6);
$l11 = $t6;
$t7 = ($l11 !== 1);
if ($t7) { break 1; }
$t8 = __loadF64($l7);
$t9 = (((int)(($l0 < $t8))) === 0);
if ($t9) { break 2; }
} while (false);
__storeF64($l7, $l0);
} while (false);
do {
do {
$t10 = ($l11 === 0);
if ($t10) { break 1; }
$t11 = __loadF64($l8);
$t12 = (((int)(($l0 > $t11))) === 0);
if ($t12) { break 2; }
} while (false);
__storeF64($l8, $l0);
} while (false);
__storeI328($l6, 1);
} while (false);
do {
$t13 = (((int)(($l3 >= $l4))) === 0);
if ($t13) { break 1; }
$t14 = (((int)(($l3 <= $l5))) === 0);
if ($t14) { break 1; }
do {
do {
$t15 = __loadI328U($l6);
$l11 = $t15;
$t16 = ($l11 !== 1);
if ($t16) { break 1; }
$t17 = __loadF64($l7);
$t18 = (((int)(($l2 < $t17))) === 0);
if ($t18) { break 2; }
} while (false);
__storeF64($l7, $l2);
} while (false);
do {
do {
$t19 = ($l11 === 0);
if ($t19) { break 1; }
$t20 = __loadF64($l8);
$t21 = (((int)(($l2 > $t20))) === 0);
if ($t21) { break 2; }
} while (false);
__storeF64($l8, $l2);
} while (false);
__storeI328($l6, 1);
} while (false);
$l3 = $l3 - $l1;
$t22 = (((int)(((\abs($l3)) > (1.0E-9)))) === 0);
if ($t22) { break 1; }
do {
$l4 = __fdiv(($l4 - $l1), $l3);
$t23 = (((int)(($l4 >= (0.0)))) === 0);
if ($t23) { break 1; }
$t24 = (((int)(($l4 <= (1.0)))) === 0);
if ($t24) { break 1; }
$l4 = $l0 + (($l2 - $l0) * $l4);
do {
do {
$t25 = __loadI328U($l6);
$l11 = $t25;
$t26 = ($l11 !== 1);
if ($t26) { break 1; }
$t27 = __loadF64($l7);
$t28 = (((int)(($l4 < $t27))) === 0);
if ($t28) { break 2; }
} while (false);
__storeF64($l7, $l4);
} while (false);
do {
do {
$t29 = ($l11 === 0);
if ($t29) { break 1; }
$t30 = __loadF64($l8);
$t31 = (((int)(($l4 > $t30))) === 0);
if ($t31) { break 2; }
} while (false);
__storeF64($l8, $l4);
} while (false);
__storeI328($l6, 1);
} while (false);
$l1 = __fdiv(($l5 - $l1), $l3);
$t32 = (((int)(($l1 >= (0.0)))) === 0);
if ($t32) { break 1; }
$t33 = (((int)(($l1 <= (1.0)))) === 0);
if ($t33) { break 1; }
$l1 = $l0 + (($l2 - $l0) * $l1);
do {
do {
$t34 = __loadI328U($l6);
$l11 = $t34;
$t35 = ($l11 !== 1);
if ($t35) { break 1; }
$t36 = __loadF64($l7);
$t37 = (((int)(($l1 < $t36))) === 0);
if ($t37) { break 2; }
} while (false);
__storeF64($l7, $l1);
} while (false);
do {
do {
$t38 = ($l11 === 0);
if ($t38) { break 1; }
$t39 = __loadF64($l8);
$t40 = (((int)(($l1 > $t39))) === 0);
if ($t40) { break 2; }
} while (false);
__storeF64($l8, $l1);
} while (false);
__storeI328($l6, 1);
} while (false);
}
}
