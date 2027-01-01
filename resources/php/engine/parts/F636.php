<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F636 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$t0 = __loadI328U($l0 + 6894);
$l9 = $t0;
do {
do {
do {
do {
do {
do {
$t1 = (($l2 & 1) === 0);
if ($t1) { break 1; }
$t2 = __loadI328U($l3);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 6848);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = $l9 & 1;
if ($t6) { break 2; }
} while (false);
$t7 = $l9 & 1;
if ($t7) { break 4; }
$t8 = (((int)(($l1 > (0.0)))) === 0);
if ($t8) { break 3; }
$t9 = F417::run($l0);
$t10 = (((int)(($l1 <= $t9))) === 0);
if ($t10) { break 2; }
$t11 = __loadF64($l0 + 6784);
__storeF64($l0 + 6784, $l1 + $t11);
return;
} while (false);
__storeI328($l3, 1);
do {
do {
$t12 = ($l4 != (0.0));
if ($t12) { break 1; }
$l10 = $l4 + $l5;
$t13 = F416::run($l5, $l1);
$l11 = $t13;
break 2;
} while (false);
$l10 = $l4 + $l5;
$l11 = $l1 + $l10;
} while (false);
$l12 = 0.0;
do {
$l1 = ($l6 & 1) ? $l10 : ((($l4 == (0.0))) ? $l11 : ($l1 + $l5));
$t14 = F417::run($l0);
$t15 = ($l1 > $t14);
if ($t15) { break 1; }
$t16 = __loadF64($l0 + 6784);
__storeF64($l0 + 6784, $l1 + $t16);
do {
$t17 = (((int)(($l4 > (0.0)))) === 0);
if ($t17) { break 1; }
$t18 = (($l6 & 1) === 0);
if ($t18) { break 1; }
__storeI328($l0 + 6894, 0);
} while (false);
$t19 = __loadI328U($l0 + 6892);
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
$t22 = __loadF64($l0 + 6784);
$l5 = $t22;
$l4 = $l1 + $l5;
do {
$t23 = ($l5 < (0.0));
if ($t23) { break 1; }
$t24 = F152::run(0.0, $l4);
$l4 = $t24;
} while (false);
__storeF64($l0 + 6784, $l4);
} while (false);
return;
} while (false);
F420::run($l0);
}
}
