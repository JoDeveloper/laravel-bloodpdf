<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1425 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1395::run($l6, $l1, $l2, $l3);
$t0 = F1379::run($l6);
$l1 = $t0;
do {
do {
$t1 = ($l3 <= (0.0));
if ($t1) { break 1; }
$t2 = ($l2 <= (0.0));
if ($t2) { break 1; }
$t3 = $l1 & 1;
if ($t3) { break 1; }
$t4 = __loadF64($l6);
$t5 = F152::run(0.0, $t4);
$l7 = $t5;
$t6 = __loadF64($l6 + 8);
$t7 = F152::run(0.0, $t6);
$l8 = $t7;
$t8 = __loadF64($l6 + 16);
$t9 = F152::run(0.0, $t8);
$l9 = $t9;
$t10 = __loadF64($l6 + 24);
$t11 = F152::run(0.0, $t10);
$l10 = $t11;
$t12 = __loadF32($l6 + 32);
$t13 = F152::run(0.0, $t12);
$l11 = $t13;
$t14 = __loadF32($l6 + 36);
$t15 = F152::run(0.0, $t14);
$l12 = $t15;
$t16 = __loadF32($l6 + 40);
$t17 = F152::run(0.0, $t16);
$l13 = $t17;
$l14 = 1.0;
$t18 = __loadF32($l6 + 44);
$t19 = F152::run(0.0, $t18);
$l15 = $t19;
do {
$l16 = $l7 + $l8;
$t20 = (((int)(($l16 > $l2))) === 0);
if ($t20) { break 1; }
$t21 = F157::run(1.0, __fdiv($l2, $l16));
$l14 = $t21;
} while (false);
do {
$l16 = $l9 + $l10;
$t22 = (((int)(($l16 > $l2))) === 0);
if ($t22) { break 1; }
$t23 = F157::run($l14, __fdiv($l2, $l16));
$l14 = $t23;
} while (false);
do {
$l2 = $l11 + $l15;
$t24 = (((int)(($l2 > $l3))) === 0);
if ($t24) { break 1; }
$t25 = F157::run($l14, __fdiv($l3, $l2));
$l14 = $t25;
} while (false);
do {
$l2 = $l12 + $l13;
$t26 = (((int)(($l2 > $l3))) === 0);
if ($t26) { break 1; }
$t27 = F157::run($l14, __fdiv($l3, $l2));
$l14 = $t27;
} while (false);
__storeF64($l0 + 56, $l5 * ($l15 * $l14));
__storeF64($l0 + 48, $l4 * ($l10 * $l14));
__storeF64($l0 + 40, $l5 * ($l13 * $l14));
__storeF64($l0 + 32, $l4 * ($l9 * $l14));
__storeF64($l0 + 24, $l5 * ($l12 * $l14));
__storeF64($l0 + 16, $l4 * ($l8 * $l14));
__storeF64($l0 + 8, $l5 * ($l11 * $l14));
__storeF64($l0, $l4 * ($l7 * $l14));
break 2;
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 64);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
