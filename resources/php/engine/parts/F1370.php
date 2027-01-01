<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1370 {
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
$l8 = $l7;
break 2;
} while (false);
$t12 = __loadF64($l1 + 24);
$l7 = $t12;
$l8 = $l3;
} while (false);
$t13 = __loadF64($l1);
$t14 = __loadF64($l2 + 24);
$l9 = $t14;
$t15 = F152::run(0.0, $t13 - $l9);
$l10 = $t15;
$t16 = __loadF64($l1 + 8);
$t17 = __loadF64($l2 + 8);
$l11 = $t17;
$t18 = F152::run(0.0, $t16 - $l11);
$l12 = $t18;
$t19 = __loadF64($l1 + 16);
$t20 = F152::run(0.0, $t19 - $l11);
$l11 = $t20;
$t21 = F152::run(0.0, $l7 - $l9);
$l7 = $t21;
$t22 = __loadF64($l2);
$l9 = $t22;
$t23 = F152::run(0.0, $l4 - $l9);
$l13 = $t23;
$t24 = F152::run(0.0, $l5 - $l9);
$l5 = $t24;
$t25 = __loadF64($l2 + 16);
$l4 = $t25;
__storeI64($l0 + 48, 0);
$t26 = F152::run(0.0, $l6 - $l4);
__storeF32($l0 + 40, __f32($t26));
__storeF32($l0 + 36, __f32($l5));
__storeF32($l0 + 32, __f32($l13));
__storeF64($l0 + 24, $l7);
__storeF64($l0 + 16, $l11);
__storeF64($l0 + 8, $l12);
__storeF64($l0, $l10);
__storeI64($l0 + 56, 0);
$t27 = F152::run(0.0, $l8 - $l4);
__storeF32($l0 + 44, __f32($t27));
}
}
