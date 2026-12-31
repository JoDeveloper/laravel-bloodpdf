<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F128 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l6 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = __loadI64($l5 + 8);
$l8 = $t0;
$t1 = !__ltu64(1, $l8);
if ($t1) { break 1; }
$t2 = __loadF64($l3 + 8);
$t3 = __loadF64($l3 + 24);
$l9 = $t3;
$l10 = ($l4 - $t2) - $l9;
do {
do {
$t4 = __loadI328U($l5 + 65);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$t6 = __loadF64($l5 + 48);
$l11 = $t6;
$t7 = __loadF64($l5 + 32);
$l12 = $t7;
$l13 = $l11 - $l12;
$t8 = __loadF64($l5 + 56);
$l14 = $t8;
$t9 = __loadF64($l5 + 40);
$l15 = $t9;
$t10 = F1169::run($l13, $l14 - $l15);
$t11 = ($t10 < (1.0E-6));
if ($t11) { break 3; }
$l14 = $l4 - $l14;
$l4 = $l4 - $l15;
break 2;
} while (false);
do {
do {
$t12 = __loadI328U($l5 + 66);
$l16 = $t12;
$l17 = ($l16 + 4294967295) & 0xFFFFFFFF;
$t13 = (($l17 & 255) < 4);
if ($t13) { break 1; }
$t14 = __loadF64($l5 + 24);
$l4 = $t14 * (0.017453292519943295);
$t15 = F332::run($l4);
$l14 = $t15;
$t16 = F323::run($l4);
$l4 = $t16;
$t17 = __loadF64($l3 + 16);
$l11 = $t17;
break 2;
} while (false);
$t18 = __loadF64($l3 + 16);
$l11 = $t18;
$l4 = sqrt((($l9 * $l9) + ($l11 * $l11)));
$l18 = (int)(($l4 > (1.0E-9)));
$l14 = ($l18) ? (__fdiv($l9, $l4)) : (0.7071067811865475);
$l14 = (($l16 < 3)) ? $l14 : (-$l14);
$l4 = ($l18) ? (__fdiv($l11, $l4)) : (0.7071067811865475);
do {
$t19 = $l17;
if ($t19 === 0) { break 2; } elseif ($t19 === 1) { break 1; } elseif ($t19 === 2) { break 1; } elseif ($t19 === 3) { break 2; } else { break 1; }
} while (false);
$l4 = -$l4;
} while (false);
$t20 = __loadF64($l3);
$l12 = $t20 + ($l11 * (0.5));
$l15 = (($l9 * ((($l4 < (0.0))) ? (-$l4) : $l4)) + ($l11 * ((($l14 < (0.0))) ? (-$l14) : $l14))) * (0.5);
$l14 = $l14 * $l15;
$l11 = $l12 + $l14;
$l12 = $l12 - $l14;
$l13 = $l11 - $l12;
$l19 = $l10 + ($l9 * (0.5));
$l4 = $l4 * $l15;
$l14 = $l19 + $l4;
$l4 = $l19 - $l4;
} while (false);
__storeF64($l6 + 64, $l11);
__storeF64($l6 + 48, $l12);
__storeF64($l6 + 56, $l4);
__storeF64($l6 + 72, $l14);
$t21 = __loadI32($l5);
$t22 = __loadI328U($l5 + 64);
$t23 = F1169::run($l13, $l14 - $l4);
F1168::run(($l6 + 24) & 0xFFFFFFFF, $t21, $l8, $t22, $t23);
do {
$t24 = __loadI64($l6 + 32);
$l8 = $t24;
$t25 = __ltu64(1, $l8);
if ($t25) { break 1; }
$t26 = __loadI64($l6 + 40);
$t27 = ($t26 === 0);
if ($t27) { break 2; }
$t28 = __loadI6432U($l6 + 24);
F70::run($t28);
break 2;
} while (false);
$t29 = __loadI32($l6 + 24);
$l7 = $t29;
$t30 = F1963::run($l1, $l7, $l8, 0);
$t31 = F1964::run($l1, 2, 0, ($l6 + 48) & 0xFFFFFFFF, 4, $t30);
$l17 = $t31;
$t32 = __loadI32($l2 + 72);
$l16 = $t32;
$t33 = __loadI64($l2 + 80);
$l20 = $t33;
$l5 = ($l20 & 0xFFFFFFFF);
do {
$t34 = __loadI64($l2 + 88);
$l21 = $t34;
$t35 = __ltu64($l20, $l21);
if ($t35) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l16, $l20, $l21, 4, 2375794663);
$t36 = __loadI32($l6 + 8);
$l16 = $t36;
$t37 = __loadI64($l6 + 16);
$l21 = $t37;
__storeI64($l2 + 72, 0);
__storeI64($l2 + 88, $l21);
__storeI32($l2 + 72, $l16);
} while (false);
__storeI64($l2 + 80, __add64($l20, 1));
__storeI32((($l16 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l17);
$t38 = __loadF64($l3);
$l4 = $t38;
$t39 = __loadF64($l3 + 16);
$t40 = F1962::run($l1, $l2, $l7, $l8, 2, ($l6 + 48) & 0xFFFFFFFF, 4, $l4, $l10, $l4 + $t39, $l9 + $l10);
$l8 = $t40;
do {
$t41 = __loadI64($l6 + 40);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
F70::run($l7);
} while (false);
__storeI6432($l0 + 13, 0);
__storeI328($l0 + 12, 0);
__storeI64($l0 + 4, $l8);
__storeI32($l0 + 20, $l5);
__storeI648((($l0 + 19) & 0xFFFFFFFF), 0);
__storeI6416((($l0 + 17) & 0xFFFFFFFF), 0);
$l7 = 1;
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 80) & 0xFFFFFFFF;
}
}
