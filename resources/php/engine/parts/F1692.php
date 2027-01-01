<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1692 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __loadI64($l4 + 16);
$l8 = $t0;
$t1 = __loadI64($l4 + 8);
$l9 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1;
$t2 = (((int)(($l9 === 0))) === 0);
if ($t2) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, 48);
__storeI328($l0 + 48, 1);
break 2;
} while (false);
$t3 = __loadI64($l4 + 16);
$l10 = $t3;
__storeI64($l7 + 72, $l10);
$t4 = __loadI64($l4 + 8);
__storeI64($l7 + 64, $t4);
$t5 = __loadI64($l4);
__storeI64($l7 + 56, $t5);
do {
do {
$t6 = ($l10 > 0);
if ($t6) { break 1; }
$t7 = ($l10 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run(($l7 + 56) & 0xFFFFFFFF);
} while (false);
$t8 = __loadI64($l3 + 16);
$l10 = $t8;
$t9 = __loadI64($l3 + 8);
$l11 = $t9;
do {
do {
$t10 = $l6 & 1;
if ($t10) { break 1; }
$l12 = (__shru64($l10, 56)) & 31;
break 2;
} while (false);
$l12 = (__shru64($l10, 56)) & 31;
$l6 = (int)(($l10 < -6917529027641081856));
$t11 = ((($l6) ? $l12 : $l11) !== 2);
if ($t11) { break 1; }
$t12 = __loadI32($l3);
$t13 = __loadI3216U((($l6) ? $l3 : $t12));
$t14 = ($t13 !== 26989);
if ($t14) { break 1; }
$t15 = ($l9 !== 1);
if ($t15) { break 1; }
do {
do {
$t16 = __loadI32($l4);
$t17 = __loadI328U(((($l8 < -6917529027641081856)) ? $l4 : $t16));
$l13 = $t17;
$t18 = (((($l13 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t18) { break 1; }
$l6 = 8462;
$t19 = ($l13 === 104);
if ($t19) { break 2; }
$t20 = (((($l13 + 4294967173) & 0xFFFFFFFF) & 255) < 230);
if ($t20) { break 3; }
$l6 = ($l13 + 119789) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = ($l13 + 119795) & 0xFFFFFFFF;
} while (false);
$t21 = F1269::run($l1, $l2, $l6);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
F75::run(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, 4239623927);
$t23 = __loadI64($l7 + 40);
$l14 = $t23;
$l13 = ($l14 & 0xFFFFFFFF);
__storeI32($l13, $l6);
F952::run(($l7 + 16) & 0xFFFFFFFF, $l13, 1);
$t24 = __loadI64($l7 + 32);
$l15 = $t24;
$t25 = __loadI64($l7 + 24);
$l16 = $t25;
$t26 = __loadI32($l7 + 16);
$l6 = $t26;
F85::run($l14 & 4294967295);
do {
$t27 = __loadI64($l7 + 72);
$t28 = ($t27 < 1);
if ($t28) { break 1; }
F64::run(($l7 + 56) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 72, $l15);
__storeI64($l7 + 64, $l16);
__storeI32($l7 + 60, 0);
__storeI32($l7 + 56, $l6);
} while (false);
do {
do {
$l6 = (int)(($l10 < -6917529027641081856));
$t29 = ((($l6) ? $l12 : $l11) !== 2);
if ($t29) { break 1; }
do {
$t30 = __loadI32($l3);
$l3 = ($l6) ? $l3 : $t30;
$t31 = __loadI3216U($l3);
$t32 = ($t31 !== 28525);
if ($t32) { break 1; }
$t33 = ($l9 !== 1);
if ($t33) { break 1; }
$t34 = __loadI32($l4);
$t35 = __loadI328U(((($l8 < -6917529027641081856)) ? $l4 : $t34));
$t36 = ($t35 !== 45);
if ($t36) { break 1; }
$t37 = F1269::run($l1, $l2, 8722);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 1; }
do {
$t39 = __loadI64($l7 + 72);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F64::run(($l7 + 56) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, 3);
__storeI32($l7 + 60, 0);
__storeI32($l7 + 56, 1049177);
} while (false);
$t41 = __loadI3216U($l3);
$t42 = ($t41 !== 28525);
if ($t42) { break 1; }
$l4 = 0;
do {
do {
$t43 = __loadI64($l7 + 72);
$l8 = $t43;
$t44 = __loadI64($l7 + 64);
$l3 = (int)(($l8 < -6917529027641081856));
$t45 = ((($l3) ? ((__shru64($l8, 56)) & 31) : $t44) === 3);
if ($t45) { break 1; }
$l17 = $l5;
break 2;
} while (false);
do {
$t46 = __loadI32($l7 + 56);
$l3 = ($l3) ? (($l7 + 56) & 0xFFFFFFFF) : $t46;
$t47 = F21::run($l3, 1049181, 3);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = F21::run($l3, 1049193, 3);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
$l17 = $l5;
$t51 = F21::run($l3, 1048890, 3);
$t52 = $t51;
if ($t52) { break 2; }
} while (false);
$l17 = $l5 * (1.32);
$l4 = 1;
} while (false);
do {
do {
$t53 = __loadI64($l7 + 72);
$l8 = $t53;
$t54 = __loadI64($l7 + 64);
$l3 = (int)(($l8 < -6917529027641081856));
$l9 = __add64((($l3) ? ((__shru64($l8, 56)) & 31) : $t54), -1);
$t55 = __ltu64(2, $l9);
if ($t55) { break 1; }
$t56 = __loadI32($l7 + 56);
$l6 = $t56;
$l3 = ($l3) ? (($l7 + 56) & 0xFFFFFFFF) : $l6;
do {
do {
do {
do {
do {
$t57 = ($l9 & 0xFFFFFFFF);
if ($t57 === 0) { break 1; } elseif ($t57 === 1) { break 4; } elseif ($t57 === 2) { break 2; } else { break 1; }
} while (false);
$t58 = __loadI328U($l3);
$l3 = $t58;
$t59 = ($l3 === 61);
if ($t59) { break 2; }
$t60 = (((($l3 + 4294967253) & 0xFFFFFFFF) & 253) === 0);
if ($t60) { break 6; }
break 5;
} while (false);
$t61 = F21::run($l3, 1048959, 3);
$t62 = ($t61 === 0);
if ($t62) { break 1; }
$t63 = F21::run($l3, 1048955, 3);
$t64 = $t63;
if ($t64) { break 3; }
} while (false);
$l5 = $l5 * (0.25);
break 6;
} while (false);
$t65 = __loadI328U(((((($l8 < -6917529027641081856)) ? (($l7 + 56) & 0xFFFFFFFF) : $l6) + 1) & 0xFFFFFFFF));
$t66 = __loadI328U($l3);
$l3 = ((($t65 << (8 & 31)) & 0xFFFFFFFF) | $t66) & 65535;
$t67 = ($l3 === 45506);
if ($t67) { break 3; }
$t68 = ($l3 !== 38851);
if ($t68) { break 2; }
break 3;
} while (false);
$l6 = (($l8 < -6917529027641081856)) ? (($l7 + 56) & 0xFFFFFFFF) : $l6;
$t69 = __loadI648U((($l6 + 1) & 0xFFFFFFFF));
$t70 = __loadI648U($l3);
$t71 = __loadI648U((($l6 + 2) & 0xFFFFFFFF));
$t72 = (((($t69 << (8 & 63)) | $t70) | ($t71 << (16 & 63))) === 9603298);
if ($t72) { break 2; }
} while (false);
$l5 = ($l4) ? ($l5 * (0.1)) : (0.0);
break 3;
} while (false);
$l5 = $l5 * (0.19);
break 2;
} while (false);
$l17 = $l5;
$l5 = 0.0;
} while (false);
$t73 = F1113::run($l1, $l2, ($l7 + 56) & 0xFFFFFFFF, $l17, 0.0, 0, 0);
$l18 = $t73;
F75::run($l7, 0, 0, 0, 72, 4239623927);
$t74 = __loadI64($l7 + 8);
$l8 = $t74;
$t75 = __loadI32($l7);
$l4 = $t75;
$t76 = __loadI64($l7 + 72);
__storeI64($l4 + 16, $t76);
$t77 = __loadI64($l7 + 64);
__storeI64($l4 + 8, $t77);
$t78 = __loadI64($l7 + 56);
__storeI64($l4, $t78);
__storeI64($l4 + 48, 0);
__storeF64($l4 + 40, $l17);
__storeF64($l4 + 32, $l17 * (0.258));
__storeF64($l4 + 24, $l5);
__storeI64($l4 + 56, 0);
__storeI328($l4 + 64, 0);
__storeI328($l0 + 48, 1);
__storeF64($l0 + 40, $l17 * (0.5));
__storeF64($l0 + 32, $l17 * (0.52));
__storeF64($l0 + 24, $l18 + ($l5 + $l5));
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, 1);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
}
}
