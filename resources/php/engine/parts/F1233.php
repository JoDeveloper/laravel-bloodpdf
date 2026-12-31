<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1233 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI32($l2 + 442);
$l8 = $t0;
$t1 = __loadI32((($l2 + 104) & 0xFFFFFFFF));
$t2 = __loadI328U((($l2 + 109) & 0xFFFFFFFF));
$l9 = ($t2) ? $l8 : $t1;
$l10 = $l9 >> (24 & 31);
$t3 = __loadF64($l2 + 408);
$l11 = $l5 * $t3;
$l12 = 1;
do {
$t4 = __loadI328U($l2 + 108);
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
$l12 = 1;
$t6 = ($l10 === 0);
if ($t6) { break 1; }
$l12 = 1;
$t7 = (((int)(($l11 > (0.0)))) === 0);
if ($t7) { break 1; }
$l12 = 1;
$t8 = __loadF64($l2 + 376);
$t9 = (((int)(($t8 > (0.0)))) === 0);
if ($t9) { break 1; }
$l12 = 0;
} while (false);
$l13 = 0.0;
$l14 = 0;
do {
$t10 = __loadI64($l1 + 16);
$l15 = $t10;
$t11 = __loadI64($l1 + 8);
$t12 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t11) === 0);
if ($t12) { break 1; }
$t13 = __loadI328U($l2 + 76);
$t14 = __loadI32((($l2 + 72) & 0xFFFFFFFF));
$t15 = __loadI328U((($l2 + 77) & 0xFFFFFFFF));
$l16 = ($t15) ? $l8 : $t14;
$l17 = $l16 >> (24 & 31);
$t16 = __loadF64($l2 + 400);
$l5 = $l5 * $t16;
$l8 = (($t13 ^ 1) | ((int)(($l17 === 0)))) | (((int)(($l5 > (0.0)))) ^ 1);
$t17 = $l8 & $l12;
if ($t17) { break 1; }
$l18 = 0;
$t18 = __loadI32($l2 + 136);
$t19 = __loadI64((($l2 + 144) & 0xFFFFFFFF));
$t20 = __loadI3216U($l2 + 440);
$t21 = __loadI328U($l2 + 450);
$t22 = F158::run($l6, $t18, $t19, $t20, $t21, 100.0);
$l19 = $t22;
$l14 = 0;
do {
$t23 = $l8 & 1;
if ($t23) { break 1; }
$t24 = F1234::run($l5 * ((float)$l17));
$l14 = (($t24 << (24 & 31)) & 0xFFFFFFFF) | ($l16 & 16777215);
} while (false);
__storeI32($l7 + 260, $l14);
$l14 = 0;
do {
$t25 = $l12;
if ($t25) { break 1; }
$t26 = F1234::run($l11 * ((float)$l10));
$l14 = (($t26 << (24 & 31)) & 0xFFFFFFFF) | ($l9 & 16777215);
$l18 = 1;
} while (false);
$t27 = __loadF64($l2 + 416);
$l5 = $t27;
__storeI64($l7 + 280, 0);
__storeI64($l7 + 272, 105);
__storeI32($l7 + 268, 0);
__storeI32($l7 + 264, 288995);
$l13 = 0.0;
do {
do {
do {
do {
do {
do {
do {
$t28 = F58::run(($l7 + 264) & 0xFFFFFFFF, ($l2 + 184) & 0xFFFFFFFF);
$t29 = $t28;
if ($t29 === 0) { break 3; } elseif ($t29 === 1) { break 4; } elseif ($t29 === 2) { break 5; } elseif ($t29 === 3) { break 1; } elseif ($t29 === 4) { break 1; } elseif ($t29 === 5) { break 2; } elseif ($t29 === 6) { break 2; } elseif ($t29 === 7) { break 2; } elseif ($t29 === 8) { break 6; } else { break 7; }
} while (false);
$t30 = F235::run($l6, $l19, $l5);
$l13 = $t30;
break 6;
} while (false);
$t31 = F236::run($l6, $l19, $l5);
$l13 = $t31;
break 5;
} while (false);
$t32 = F1209::run($l6, $l19, $l5);
$l13 = $t32 * (0.5);
break 4;
} while (false);
$t33 = F235::run($l6, $l19, $l5);
$t34 = F236::run($l6, $l19, $l5);
$l13 = ($t33 + $t34) * (0.5);
break 3;
} while (false);
$t35 = F235::run($l6, $l19, $l5);
$l13 = $t35 * (0.8);
break 2;
} while (false);
$t36 = F235::run($l6, $l19, $l5);
$l13 = $t36 * (0.5);
} while (false);
do {
do {
$t37 = __loadF64($l2 + 8);
$t38 = (((int)(((\abs($t37)) < (1.0E-5)))) === 0);
if ($t38) { break 1; }
$t39 = __loadF64($l2 + 16);
$t40 = (((int)(((\abs($t39)) < (1.0E-5)))) === 0);
if ($t40) { break 1; }
$t41 = __loadF64($l2);
$l11 = $t41;
$t42 = (((int)(($l11 > (0.0)))) === 0);
if ($t42) { break 1; }
$t43 = __loadF64($l2 + 24);
$t44 = (((int)(((\abs(($l11 - $t43))) < (1.0E-5)))) === 0);
if ($t44) { break 1; }
F1235::run($l7, $l2, $l3, $l4 + $l13);
$l8 = 1;
$l10 = 0;
$t45 = __loadF64($l7 + 8);
$l13 = $t45;
$t46 = __loadF64($l7);
$l4 = $t46;
break 2;
} while (false);
$l13 = $l4 + $l13;
$l8 = 0;
$l10 = 1;
$l11 = 1.0;
$l4 = $l3;
} while (false);
do {
$l5 = $l5 * $l11;
$t47 = (((int)(($l5 <= (0.05)))) === 0);
if ($t47) { break 1; }
$l13 = 0.0;
$l14 = 0;
break 2;
} while (false);
$l15 = ($l14 << (8 & 63)) | $l18;
$t48 = __loadF64($l2 + 424);
$t49 = __loadF64($l2 + 432);
$t50 = __loadI328U($l2 + 451);
F1205::run(($l7 + 16) & 0xFFFFFFFF, $l6, $l19, $l1, $l5, ($l7 + 260) & 0xFFFFFFFF, $l4, $l13, $l11 * $t48, $l11 * $t49, $t50);
$t51 = __loadF64($l7 + 200);
$l5 = $t51;
do {
do {
$t52 = __loadI328U($l2 + 455);
$l1 = $t52;
$t53 = (($l1 & $l10) === 1);
if ($t53) { break 1; }
$l4 = ($l1) ? (0.75) : $l11;
break 2;
} while (false);
$l4 = 1.0E-6;
do {
$t54 = F1236::run($l2);
$l13 = $t54;
$t55 = ($l13 < (1.0E-6));
if ($t55) { break 1; }
$l20 = \unpack('q', \pack('e', $l13))[1];
$t56 = __ltu64(9218868437227405312, ($l20 & 9223372036854775807));
if ($t56) { break 1; }
$l4 = (($l13 > (1.0E-6))) ? $l13 : (\unpack('e', \pack('q', ($l20 & 4517329193108106637)))[1]);
} while (false);
$l4 = __fdiv((0.75), $l4);
} while (false);
$l1 = ($l0 + 248) & 0xFFFFFFFF;
$l14 = ($l0 + 8) & 0xFFFFFFFF;
$l13 = __fdiv($l5, $l11);
__storeI6432($l7 + 232, $l15);
__storeI648((($l7 + 236) & 0xFFFFFFFF), __shru64($l15, 32));
$l5 = 0.0;
do {
$t57 = $l12;
if ($t57) { break 1; }
$t58 = __loadF64($l2 + 376);
$l5 = $l4 * $t58;
} while (false);
__storeF64($l7 + 208, $l5);
$t59 = __loadI328U($l2 + 448);
__storeI328($l7 + 245, $t59);
$t60 = __loadI328U($l2 + 456);
__storeI328($l7 + 246, $t60);
__copy($__bloodpdfEngineM, $l1, $l2, 48);
__copy($__bloodpdfEngineM, $l14, ($l7 + 16) & 0xFFFFFFFF, 240);
__storeF64($l0 + 312, $l13);
__storeF64($l0 + 304, $l3);
__storeF64($l0 + 296, $l11);
__storeI328($l0 + 320, $l8);
$l14 = 1;
} while (false);
__storeF64($l0 + 328, $l13);
__storeI328($l0, $l14);
$__bloodpdfEngineG0 = ($l7 + 288) & 0xFFFFFFFF;
}
}
