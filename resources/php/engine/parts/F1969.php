<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1969 {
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
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
$t1 = ($l9 <= (0.0));
if ($t1) { break 1; }
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t2;
$t3 = ($l10 < 2);
if ($t3) { break 1; }
if (($addr = $l1 + 11) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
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
F1436::run(($l8 + 336) & 0xFFFFFFFF, $l1);
F1038::run(($l8 + 332) & 0xFFFFFFFF, $l1);
if (($addr = $l8 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
if (($addr = $l8 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
$l7 = ($l7 ^ $l12) & 1;
__storeI32($l8 + 328, ($l7) ? $l1 : $l10);
__storeI32($l8 + 324, ($l7) ? $l10 : $l1);
$l1 = ($l2 + 16) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
$l7 = ($l2 + 32) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
$l10 = ($l2 + 24) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t14;
$l11 = ($l2 + 40) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t15;
$l12 = ($l2 + 48) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t16;
$l13 = ($l2 + 56) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t17;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t18;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t19;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t20;
__storeI64($l8 + 40, $l17);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t21;
__storeI64($l8 + 32, $l18);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t22;
__storeI64($l8 + 48, $l19);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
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
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 232, $t24);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 224, $t25);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 248, $t26);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 240, $t27);
__storeF64($l8 + 216, $l5);
__storeF64($l8 + 208, $l9);
__storeF64($l8 + 200, $l14);
__storeF64($l8 + 192, $l3);
F1412::run($l0, ($l8 + 256) & 0xFFFFFFFF, ($l8 + 328) & 0xFFFFFFFF);
F1412::run($l0, ($l8 + 192) & 0xFFFFFFFF, ($l8 + 324) & 0xFFFFFFFF);
break 6;
} while (false);
$t28 = (((int)(($l9 < (1.5)))) === 0);
if ($t28) { break 2; }
} while (false);
F1412::run($l0, $l2, $l1);
break 4;
} while (false);
$l6 = 1.0;
do {
$l5 = \floor((__fdiv(((\floor((($l9 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t29 = ($l5 < (1.0));
if ($t29) { break 1; }
$l6 = 1.0;
$t30 = ($l5 != $l5);
if ($t30) { break 1; }
$l6 = $l5;
$t31 = ($l5 != (1.0));
if ($t31) { break 1; }
$l6 = 1.0;
} while (false);
$t32 = F372::run(__fdiv(($l6 * (0.75)), $l9), 0.0, 0.5);
$l9 = $t32;
$l7 = ($l2 + 16) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t33;
$l10 = ($l2 + 32) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t34;
$l11 = ($l2 + 24) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t35;
$l12 = ($l2 + 40) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t36;
$l13 = ($l2 + 48) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t37;
$l21 = ($l2 + 56) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t38;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t39;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t40;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t41;
__storeI64($l8 + 40, $l17);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t42;
__storeI64($l8 + 32, $l18);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t43;
__storeI64($l8 + 48, $l19);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t44;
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
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 104, $t45);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 96, $t46);
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 120, $t47);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 112, $t48);
$l9 = (1.0) - $l9;
__storeF64($l8 + 88, $l5 + ($l9 * $l15));
__storeF64($l8 + 80, $l6 + ($l9 * $l14));
__storeF64($l8 + 72, $l3 + ($l9 * $l22));
__storeF64($l8 + 64, $l4 + ($l9 * $l16));
F1412::run($l0, ($l8 + 128) & 0xFFFFFFFF, $l1);
F1412::run($l0, ($l8 + 64) & 0xFFFFFFFF, $l1);
break 3;
} while (false);
do {
$t49 = (((int)(($l9 < (2.25)))) === 0);
if ($t49) { break 1; }
$t50 = ($l11 !== 255);
if ($t50) { break 1; }
$t51 = ((($l10 + 4294967293) & 0xFFFFFFFF) > 1);
if ($t51) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1970::run($l0, $l3, $l4, $l5, $l6, $t52, $l9, $l10);
break 3;
} while (false);
F1413::run(($l8 + 8) & 0xFFFFFFFF, $l2);
F1842::run($l0, ($l8 + 8) & 0xFFFFFFFF, 0);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1970::run($l0, $l3, $l4, $l5, $l6, $t53, $l9, $l10);
F1409::run($l0);
break 2;
} while (false);
F1436::run(($l8 + 348) & 0xFFFFFFFF, $l1);
F1038::run(($l8 + 344) & 0xFFFFFFFF, $l1);
$t54 = __loadI32(((($l7 ^ ((int)((($l10 & 255) === 8)))) & 1) ? (($l8 + 344) & 0xFFFFFFFF) : (($l8 + 348) & 0xFFFFFFFF)));
__storeI32($l8 + 340, $t54);
F1412::run($l0, $l2, ($l8 + 340) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 352) & 0xFFFFFFFF;
}
}
