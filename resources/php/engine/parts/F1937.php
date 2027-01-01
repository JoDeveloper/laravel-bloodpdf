<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1937 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
$t0 = __loadF64($l1);
$l9 = $t0;
$t1 = ($l9 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 12);
$l10 = $t2;
$t3 = ($l10 < 2);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 11);
$l11 = $t4;
$t5 = ($l11 === 0);
if ($t5) { break 1; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t6 = ($l10 === 2);
if ($t6) { break 1; }
$t7 = (($l10 & 14) === 8);
if ($t7) { break 4; }
do {
do {
$l12 = (int)(($l10 === 6));
$t8 = $l12;
if ($t8) { break 1; }
$t9 = ($l10 + 4294967291) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 5; } elseif ($t9 === 2) { break 1; } else { break 5; }
} while (false);
F1404::run(($l8 + 336) & 0xFFFFFFFF, $l1);
F961::run(($l8 + 332) & 0xFFFFFFFF, $l1);
$t10 = __loadI32($l8 + 332);
$l1 = $t10;
$t11 = __loadI32($l8 + 336);
$l10 = $t11;
$l7 = ($l7 ^ $l12) & 1;
__storeI32($l8 + 328, ($l7) ? $l1 : $l10);
__storeI32($l8 + 324, ($l7) ? $l10 : $l1);
$l1 = ($l2 + 16) & 0xFFFFFFFF;
$t12 = __loadF64($l1);
$l9 = $t12;
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$t13 = __loadF64($l7);
$l6 = $t13;
$l10 = ($l2 + 24) & 0xFFFFFFFF;
$t14 = __loadF64($l10);
$l5 = $t14;
$l11 = ($l2 + 40) & 0xFFFFFFFF;
$t15 = __loadF64($l11);
$l4 = $t15;
$l12 = ($l2 + 48) & 0xFFFFFFFF;
$t16 = __loadF64($l12);
$l3 = $t16;
$l13 = ($l2 + 56) & 0xFFFFFFFF;
$t17 = __loadF64($l13);
$l14 = $t17;
$t18 = __loadF64($l2);
$l15 = $t18;
$t19 = __loadF64($l2 + 8);
$l16 = $t19;
$t20 = __loadI64($l2 + 8);
$l17 = $t20;
__storeI64($l8 + 40, $l17);
$t21 = __loadI64($l2);
$l18 = $t21;
__storeI64($l8 + 32, $l18);
$t22 = __loadI64($l1);
$l19 = $t22;
__storeI64($l8 + 48, $l19);
$t23 = __loadI64($l10);
$l20 = $t23;
__storeI64($l8 + 56, $l20);
__storeI64($l8 + 280, $l20);
__storeI64($l8 + 272, $l19);
__storeI64($l8 + 264, $l17);
__storeI64($l8 + 256, $l18);
$l14 = ($l16 + $l14) * (0.5);
__storeF64($l8 + 312, $l14);
$l3 = ($l15 + $l3) * (0.5);
__storeF64($l8 + 304, $l3);
$l5 = ($l5 + $l4) * (0.5);
__storeF64($l8 + 296, $l5);
$l9 = ($l9 + $l6) * (0.5);
__storeF64($l8 + 288, $l9);
$t24 = __loadI64($l11);
__storeI64($l8 + 232, $t24);
$t25 = __loadI64($l7);
__storeI64($l8 + 224, $t25);
$t26 = __loadI64($l13);
__storeI64($l8 + 248, $t26);
$t27 = __loadI64($l12);
__storeI64($l8 + 240, $t27);
__storeF64($l8 + 216, $l5);
__storeF64($l8 + 208, $l9);
__storeF64($l8 + 200, $l14);
__storeF64($l8 + 192, $l3);
F1380::run($l0, ($l8 + 256) & 0xFFFFFFFF, ($l8 + 328) & 0xFFFFFFFF);
F1380::run($l0, ($l8 + 192) & 0xFFFFFFFF, ($l8 + 324) & 0xFFFFFFFF);
break 6;
} while (false);
$t28 = (((int)(($l9 < (1.5)))) === 0);
if ($t28) { break 2; }
} while (false);
F1380::run($l0, $l2, $l1);
break 4;
} while (false);
$t29 = F152::run(1.0, \floor((__fdiv(((\floor((($l9 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0)))));
$t30 = F375::run(__fdiv(($t29 * (0.75)), $l9), 0.0, 0.5);
$l9 = $t30;
$l7 = ($l2 + 16) & 0xFFFFFFFF;
$t31 = __loadF64($l7);
$l6 = $t31;
$l10 = ($l2 + 32) & 0xFFFFFFFF;
$t32 = __loadF64($l10);
$l14 = $t32;
$l11 = ($l2 + 24) & 0xFFFFFFFF;
$t33 = __loadF64($l11);
$l5 = $t33;
$l12 = ($l2 + 40) & 0xFFFFFFFF;
$t34 = __loadF64($l12);
$l15 = $t34;
$l13 = ($l2 + 48) & 0xFFFFFFFF;
$t35 = __loadF64($l13);
$l16 = $t35;
$l21 = ($l2 + 56) & 0xFFFFFFFF;
$t36 = __loadF64($l21);
$l22 = $t36;
$t37 = __loadF64($l2);
$l4 = $t37;
$t38 = __loadF64($l2 + 8);
$l3 = $t38;
$t39 = __loadI64($l2 + 8);
$l17 = $t39;
__storeI64($l8 + 40, $l17);
$t40 = __loadI64($l2);
$l18 = $t40;
__storeI64($l8 + 32, $l18);
$t41 = __loadI64($l7);
$l19 = $t41;
__storeI64($l8 + 48, $l19);
$t42 = __loadI64($l11);
$l20 = $t42;
__storeI64($l8 + 56, $l20);
__storeI64($l8 + 144, $l19);
__storeI64($l8 + 152, $l20);
__storeI64($l8 + 136, $l17);
__storeI64($l8 + 128, $l18);
$l22 = $l22 - $l3;
__storeF64($l8 + 184, $l3 + ($l9 * $l22));
$l16 = $l16 - $l4;
__storeF64($l8 + 176, $l4 + ($l9 * $l16));
$l15 = $l15 - $l5;
__storeF64($l8 + 168, $l5 + ($l9 * $l15));
$l14 = $l14 - $l6;
__storeF64($l8 + 160, $l6 + ($l9 * $l14));
$t43 = __loadI64($l12);
__storeI64($l8 + 104, $t43);
$t44 = __loadI64($l10);
__storeI64($l8 + 96, $t44);
$t45 = __loadI64($l21);
__storeI64($l8 + 120, $t45);
$t46 = __loadI64($l13);
__storeI64($l8 + 112, $t46);
$l9 = (1.0) - $l9;
__storeF64($l8 + 88, $l5 + ($l9 * $l15));
__storeF64($l8 + 80, $l6 + ($l9 * $l14));
__storeF64($l8 + 72, $l3 + ($l9 * $l22));
__storeF64($l8 + 64, $l4 + ($l9 * $l16));
F1380::run($l0, ($l8 + 128) & 0xFFFFFFFF, $l1);
F1380::run($l0, ($l8 + 64) & 0xFFFFFFFF, $l1);
break 3;
} while (false);
do {
$t47 = (((int)(($l9 < (2.25)))) === 0);
if ($t47) { break 1; }
$t48 = ($l11 !== 255);
if ($t48) { break 1; }
$t49 = ((($l10 + 4294967293) & 0xFFFFFFFF) > 1);
if ($t49) { break 1; }
$t50 = __loadI32($l1);
F1938::run($l0, $l3, $l4, $l5, $l6, $t50, $l9, $l10);
break 3;
} while (false);
F1381::run(($l8 + 8) & 0xFFFFFFFF, $l2);
F1806::run($l0, ($l8 + 8) & 0xFFFFFFFF, 0);
$t51 = __loadI32($l1);
F1938::run($l0, $l3, $l4, $l5, $l6, $t51, $l9, $l10);
F1377::run($l0);
break 2;
} while (false);
F1404::run(($l8 + 348) & 0xFFFFFFFF, $l1);
F961::run(($l8 + 344) & 0xFFFFFFFF, $l1);
$t52 = __loadI32(((($l7 ^ ((int)((($l10 & 255) === 8)))) & 1) ? (($l8 + 344) & 0xFFFFFFFF) : (($l8 + 348) & 0xFFFFFFFF)));
__storeI32($l8 + 340, $t52);
F1380::run($l0, $l2, ($l8 + 340) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 352) & 0xFFFFFFFF;
}
}
