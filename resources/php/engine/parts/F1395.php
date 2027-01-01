<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1395 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$t0 = __loadI3216S($l1 + 52);
$l4 = $t0;
$t1 = __loadI3216S($l1 + 50);
$l5 = (float)__s32($t1);
$t2 = __loadI3216S($l1 + 48);
$l6 = __fdiv(((float)__s32($t2)), (10000.0));
$t3 = __loadF64($l1);
$l7 = $t3;
$t4 = __loadF32($l1 + 36);
$l8 = $t4;
do {
do {
$t5 = __loadF32($l1 + 32);
$l9 = $t5;
$t6 = (((int)(($l9 < (0.0)))) === 0);
if ($t6) { break 1; }
$l10 = $l7 + ($l3 * $l6);
break 2;
} while (false);
$t7 = __loadI3216S($l1 + 56);
$l10 = ($l3 * (__fdiv(((float)__s32($t7)), (10000.0)))) + $l9;
} while (false);
$t8 = __loadI3216S($l1 + 54);
$l11 = $t8;
$l12 = (float)__s32($l4);
$t9 = __loadF32($l1 + 40);
$l9 = $t9;
$l13 = __fdiv($l5, (10000.0));
$t10 = __loadF64($l1 + 8);
$l14 = $t10;
do {
do {
$t11 = (((int)(($l8 < (0.0)))) === 0);
if ($t11) { break 1; }
$l5 = $l14 + ($l3 * $l13);
break 2;
} while (false);
$t12 = __loadI3216S($l1 + 58);
$l5 = ($l3 * (__fdiv(((float)__s32($t12)), (10000.0)))) + $l8;
} while (false);
$l15 = (float)__s32($l11);
$t13 = __loadF32($l1 + 44);
$l8 = $t13;
$l16 = __fdiv($l12, (10000.0));
$t14 = __loadF64($l1 + 16);
$l17 = $t14;
do {
do {
$t15 = (((int)(($l9 < (0.0)))) === 0);
if ($t15) { break 1; }
$l12 = $l17 + ($l3 * $l16);
break 2;
} while (false);
$t16 = __loadI3216S($l1 + 60);
$l12 = ($l3 * (__fdiv(((float)__s32($t16)), (10000.0)))) + $l9;
} while (false);
$l15 = __fdiv($l15, (10000.0));
$t17 = __loadF64($l1 + 24);
$l18 = $t17;
do {
do {
$t18 = (((int)(($l8 < (0.0)))) === 0);
if ($t18) { break 1; }
$l3 = $l18 + ($l3 * $l15);
break 2;
} while (false);
$t19 = __loadI3216S($l1 + 62);
$l3 = ($l3 * (__fdiv(((float)__s32($t19)), (10000.0)))) + $l8;
} while (false);
__storeI64($l0 + 48, 0);
__storeI64($l0 + 56, 0);
$l15 = $l18 + ($l2 * $l15);
$l1 = ((int)(($l15 > (0.0)))) & ((int)(($l3 > (0.0))));
__storeF32($l0 + 44, ($l1) ? (__f32($l3)) : (0.0));
$l3 = $l17 + ($l2 * $l16);
$l4 = ((int)(($l3 > (0.0)))) & ((int)(($l12 > (0.0))));
__storeF32($l0 + 40, ($l4) ? (__f32($l12)) : (0.0));
$l12 = $l14 + ($l2 * $l13);
$l11 = ((int)(($l12 > (0.0)))) & ((int)(($l5 > (0.0))));
__storeF32($l0 + 36, ($l11) ? (__f32($l5)) : (0.0));
$l2 = $l7 + ($l2 * $l6);
$l19 = ((int)(($l2 > (0.0)))) & ((int)(($l10 > (0.0))));
__storeF32($l0 + 32, ($l19) ? (__f32($l10)) : (0.0));
__storeF64($l0 + 24, ($l1) ? $l15 : (0.0));
__storeF64($l0 + 16, ($l4) ? $l3 : (0.0));
__storeF64($l0 + 8, ($l11) ? $l12 : (0.0));
__storeF64($l0, ($l19) ? $l2 : (0.0));
}
}
