<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1632 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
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
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = $l4 & 255;
if ($t0) { break 1; }
F826::run($l0, $l1, $l2, $l3);
break 2;
} while (false);
do {
$t1 = __loadI328U($l1 + 3);
$l6 = __fdiv(((float)$t1), (255.0));
$t2 = __loadI328U($l2 + 3);
$l7 = __fdiv(((float)$t2), (255.0));
$l8 = $l6 + ($l3 * ($l7 - $l6));
$t3 = (((int)(($l8 <= (1.0E-6)))) === 0);
if ($t3) { break 1; }
__storeI32($l0, 0);
break 2;
} while (false);
$t4 = __loadI328U($l1);
$t5 = F1618::run(__fdiv(((float)$t4), (255.0)));
$l9 = $t5;
$t6 = __loadI328U($l1 + 1);
$t7 = F1618::run(__fdiv(((float)$t6), (255.0)));
$l10 = $t7;
$t8 = __loadI328U($l1 + 2);
$t9 = F1618::run(__fdiv(((float)$t8), (255.0)));
$l11 = $t9;
$t10 = __loadI328U($l2);
$t11 = F1618::run(__fdiv(((float)$t10), (255.0)));
$l12 = $t11;
$t12 = __loadI328U($l2 + 1);
$t13 = F1618::run(__fdiv(((float)$t12), (255.0)));
$l13 = $t13;
$t14 = __loadI328U($l2 + 2);
$t15 = F1618::run(__fdiv(((float)$t14), (255.0)));
$l14 = $t15;
do {
do {
$l2 = $l4 & 255;
$t16 = ($l2 === 1);
if ($t16) { break 1; }
F1620::run(($l5 + 56) & 0xFFFFFFFF, $l9, $l10, $l11);
$t17 = __loadF64($l5 + 72);
$l9 = $t17;
$t18 = __loadF64($l5 + 64);
$l10 = $t18;
F1620::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l13, $l14);
$t19 = __loadF64($l5 + 56);
$l11 = $l6 * $t19;
$t20 = __loadF64($l5 + 32);
$l13 = __fdiv(($l11 + ($l3 * (($l7 * $t20) - $l11))), $l8);
$t21 = __loadF64($l5 + 48);
$l11 = $t21;
$t22 = __loadF64($l5 + 40);
$l12 = $t22;
do {
do {
$t23 = ($l2 !== 3);
if ($t23) { break 1; }
$t24 = F855::run($l10, $l9);
$l14 = $t24;
$t25 = F855::run($l12, $l11);
$l15 = $t25;
$t26 = F1635::run($l9, $l10);
$l10 = $t26;
do {
$t27 = F1635::run($l11, $l12);
$t28 = F22::run(($t27 - $l10) + (3.141592653589793), 6.283185307179586);
$l9 = $t28;
$t29 = (((int)(($l9 < (0.0)))) === 0);
if ($t29) { break 1; }
$l9 = $l9 + (6.283185307179586);
$t30 = ($l9 != (6.283185307179586));
if ($t30) { break 1; }
$l9 = 0.0;
} while (false);
$l9 = $l10 + ($l3 * ($l9 + (-3.141592653589793)));
$t31 = F220::run($l9);
$l10 = $t31;
$l6 = $l6 * $l14;
$l3 = __fdiv(($l6 + ($l3 * (($l7 * $l15) - $l6))), $l8);
$t32 = F221::run($l9);
$l9 = $l3 * $t32;
$l3 = $l10 * $l3;
break 2;
} while (false);
$l9 = $l6 * $l9;
$l9 = __fdiv(($l9 + ($l3 * (($l7 * $l11) - $l9))), $l8);
$l6 = $l6 * $l10;
$l3 = __fdiv(($l6 + ($l3 * (($l7 * $l12) - $l6))), $l8);
} while (false);
F1622::run(($l5 + 8) & 0xFFFFFFFF, $l13, $l3, $l9);
$t33 = __loadF64($l5 + 24);
$l11 = $t33;
$t34 = __loadF64($l5 + 16);
$l10 = $t34;
$t35 = __loadF64($l5 + 8);
$l3 = $t35;
break 2;
} while (false);
$l11 = $l6 * $l11;
$l11 = __fdiv(($l11 + ($l3 * (($l7 * $l14) - $l11))), $l8);
$l10 = $l6 * $l10;
$l10 = __fdiv(($l10 + ($l3 * (($l7 * $l13) - $l10))), $l8);
$l6 = $l6 * $l9;
$l3 = __fdiv(($l6 + ($l3 * (($l7 * $l12) - $l6))), $l8);
} while (false);
$t36 = F1623::run($l3);
$t37 = F1636::run($t36 * (255.0));
$l2 = $t37;
$t38 = F1623::run($l10);
$t39 = F1636::run($t38 * (255.0));
$l1 = $t39;
$t40 = F1623::run($l11);
$t41 = F1636::run($t40 * (255.0));
$l4 = $t41;
$t42 = F1636::run($l8 * (255.0));
__storeI328($l0 + 3, $t42);
__storeI328($l0 + 2, $l4);
__storeI328($l0 + 1, $l1);
__storeI328($l0, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
