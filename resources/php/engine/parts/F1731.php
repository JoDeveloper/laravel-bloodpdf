<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1731 {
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
F1377::run($l0, $l1, $l2, $l3);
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
$t5 = F1415::run(__fdiv(((float)$t4), (255.0)));
$l9 = $t5;
$t6 = __loadI328U($l1 + 1);
$t7 = F1415::run(__fdiv(((float)$t6), (255.0)));
$l10 = $t7;
$t8 = __loadI328U($l1 + 2);
$t9 = F1415::run(__fdiv(((float)$t8), (255.0)));
$l11 = $t9;
$t10 = __loadI328U($l2);
$t11 = F1415::run(__fdiv(((float)$t10), (255.0)));
$l12 = $t11;
$t12 = __loadI328U($l2 + 1);
$t13 = F1415::run(__fdiv(((float)$t12), (255.0)));
$l13 = $t13;
$t14 = __loadI328U($l2 + 2);
$t15 = F1415::run(__fdiv(((float)$t14), (255.0)));
$l14 = $t15;
do {
do {
$l2 = $l4 & 255;
$t16 = ($l2 === 1);
if ($t16) { break 1; }
F1552::run(($l5 + 56) & 0xFFFFFFFF, $l9, $l10, $l11);
$t17 = __loadF64($l5 + 72);
$l9 = $t17;
$t18 = __loadF64($l5 + 64);
$l10 = $t18;
F1552::run(($l5 + 32) & 0xFFFFFFFF, $l12, $l13, $l14);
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
$t24 = F1169::run($l10, $l9);
$l14 = $t24;
$t25 = F1169::run($l12, $l11);
$l15 = $t25;
$t26 = F1403::run($l9, $l10);
$l9 = $t26;
$t27 = F1403::run($l11, $l12);
$t28 = F21::run(($t27 - $l9) + (3.141592653589793), 6.283185307179586);
$l10 = $t28;
$l9 = $l9 + ($l3 * (((($l10 < (0.0))) ? ($l10 + (6.283185307179586)) : $l10) + (-3.141592653589793)));
$t29 = F323::run($l9);
$l6 = $l6 * $l14;
$l6 = __fdiv(($l6 + ($l3 * (($l7 * $l15) - $l6))), $l8);
$l3 = $t29 * $l6;
$t30 = F332::run($l9);
$l9 = $l6 * $t30;
break 2;
} while (false);
$l9 = $l6 * $l9;
$l9 = __fdiv(($l9 + ($l3 * (($l7 * $l11) - $l9))), $l8);
$l6 = $l6 * $l10;
$l3 = __fdiv(($l6 + ($l3 * (($l7 * $l12) - $l6))), $l8);
} while (false);
F1557::run(($l5 + 8) & 0xFFFFFFFF, $l13, $l3, $l9);
$t31 = __loadF64($l5 + 24);
$l11 = $t31;
$t32 = __loadF64($l5 + 16);
$l10 = $t32;
$t33 = __loadF64($l5 + 8);
$l3 = $t33;
break 2;
} while (false);
$l11 = $l6 * $l11;
$l11 = __fdiv(($l11 + ($l3 * (($l7 * $l14) - $l11))), $l8);
$l10 = $l6 * $l10;
$l10 = __fdiv(($l10 + ($l3 * (($l7 * $l13) - $l10))), $l8);
$l6 = $l6 * $l9;
$l3 = __fdiv(($l6 + ($l3 * (($l7 * $l12) - $l6))), $l8);
} while (false);
F1414::run($l0, $l3, $l10, $l11, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
