<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1727 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
do {
do {
$t0 = __loadF32($l1 + 32);
$l3 = $t0;
$t1 = (((int)(($l3 < (0.0)))) === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l1);
$l4 = $t2;
break 2;
} while (false);
$l4 = $l3;
} while (false);
do {
do {
$t3 = __loadF32($l1 + 36);
$l3 = $t3;
$t4 = (((int)(($l3 < (0.0)))) === 0);
if ($t4) { break 1; }
$t5 = __loadF64($l1 + 8);
$l5 = $t5;
break 2;
} while (false);
$l5 = $l3;
} while (false);
do {
do {
$t6 = __loadF32($l1 + 40);
$l3 = $t6;
$t7 = (((int)(($l3 < (0.0)))) === 0);
if ($t7) { break 1; }
$t8 = __loadF64($l1 + 16);
$l6 = $t8;
break 2;
} while (false);
$l6 = $l3;
} while (false);
do {
do {
$t9 = __loadF32($l1 + 44);
$l3 = $t9;
$t10 = (((int)(($l3 < (0.0)))) === 0);
if ($t10) { break 1; }
$t11 = __loadF64($l1 + 24);
$l7 = $t11;
break 2;
} while (false);
$l7 = $l3;
} while (false);
$l8 = 0.0;
$l9 = 0.0;
do {
$t12 = __loadF64($l1);
$l10 = $t12;
$t13 = (((int)(($l10 > (0.0)))) === 0);
if ($t13) { break 1; }
$t14 = F152::run(0.0, $l2 + $l10);
$l9 = $t14;
} while (false);
do {
$t15 = __loadF64($l1 + 8);
$l10 = $t15;
$t16 = (((int)(($l10 > (0.0)))) === 0);
if ($t16) { break 1; }
$t17 = F152::run(0.0, $l2 + $l10);
$l8 = $t17;
} while (false);
$l10 = 0.0;
$l11 = 0.0;
do {
$t18 = __loadF64($l1 + 16);
$l12 = $t18;
$t19 = (((int)(($l12 > (0.0)))) === 0);
if ($t19) { break 1; }
$t20 = F152::run(0.0, $l2 + $l12);
$l11 = $t20;
} while (false);
do {
$t21 = __loadF64($l1 + 24);
$l12 = $t21;
$t22 = (((int)(($l12 > (0.0)))) === 0);
if ($t22) { break 1; }
$t23 = F152::run(0.0, $l2 + $l12);
$l10 = $t23;
} while (false);
$l3 = 0.0;
$l13 = 0.0;
do {
$t24 = (((int)(($l4 > (0.0)))) === 0);
if ($t24) { break 1; }
$t25 = F152::run(0.0, $l2 + $l4);
$l13 = __f32($t25);
} while (false);
do {
$t26 = (((int)(($l5 > (0.0)))) === 0);
if ($t26) { break 1; }
$t27 = F152::run(0.0, $l2 + $l5);
$l3 = __f32($t27);
} while (false);
$l14 = 0.0;
$l15 = 0.0;
do {
$t28 = (((int)(($l6 > (0.0)))) === 0);
if ($t28) { break 1; }
$t29 = F152::run(0.0, $l2 + $l6);
$l15 = __f32($t29);
} while (false);
do {
$t30 = (((int)(($l7 > (0.0)))) === 0);
if ($t30) { break 1; }
$t31 = F152::run(0.0, $l2 + $l7);
$l14 = __f32($t31);
} while (false);
__storeI64($l0 + 48, 0);
__storeF32($l0 + 44, $l14);
__storeF32($l0 + 40, $l15);
__storeF32($l0 + 36, $l3);
__storeF32($l0 + 32, $l13);
__storeF64($l0 + 24, $l10);
__storeF64($l0 + 16, $l11);
__storeF64($l0 + 8, $l8);
__storeF64($l0, $l9);
__storeI64($l0 + 56, 0);
}
}
