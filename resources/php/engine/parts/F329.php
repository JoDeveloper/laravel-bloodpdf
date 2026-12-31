<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F329 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__storeI64($l10 + 216, 0);
__storeI64($l10 + 208, 10);
__storeI32($l10 + 204, 0);
__storeI32($l10 + 200, 265643);
F297::run(($l10 + 248) & 0xFFFFFFFF, $l1, ($l10 + 200) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI328U($l10 + 248);
$l1 = $t0;
$t1 = ($l1 !== 5);
if ($t1) { break 1; }
__storeI64($l10 + 192, 0);
__storeI64($l10 + 184, 4);
__storeI32($l10 + 180, 0);
__storeI32($l10 + 176, 263330);
F297::run(($l10 + 120) & 0xFFFFFFFF, ($l10 + 248) & 0xFFFFFFFF, ($l10 + 176) & 0xFFFFFFFF);
$t2 = __loadI328U($l10 + 120);
$l1 = $t2;
$t3 = __loadI328U($l10 + 128);
$l11 = ((int)(($l1 === 1))) & $t3;
do {
$t4 = ($l1 < 2);
if ($t4) { break 1; }
F292::run(($l10 + 120) & 0xFFFFFFFF);
} while (false);
$t5 = ($l11 === 0);
if ($t5) { break 6; }
$t6 = __loadI64($l2 + 16);
$l12 = $t6;
$t7 = __loadI64($l2 + 8);
$t8 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t7) === 0);
if ($t8) { break 6; }
__storeI64($l10 + 112, 0);
__storeI64($l10 + 104, 6);
$l11 = 0;
__storeI32($l10 + 100, 0);
__storeI32($l10 + 96, 266190);
F297::run(($l10 + 40) & 0xFFFFFFFF, ($l10 + 248) & 0xFFFFFFFF, ($l10 + 96) & 0xFFFFFFFF);
F314::run(($l10 + 16) & 0xFFFFFFFF, ($l10 + 40) & 0xFFFFFFFF, 266334, 0, 6, 0);
$t9 = __loadI64($l10 + 32);
$l12 = $t9;
$t10 = __loadI64($l10 + 24);
$l13 = $t10;
$t11 = __loadI32($l10 + 20);
$l14 = $t11;
$t12 = __loadI32($l10 + 16);
$l1 = $t12;
do {
$t13 = __loadI328U($l10 + 40);
$t14 = ($t13 < 2);
if ($t14) { break 1; }
F292::run(($l10 + 40) & 0xFFFFFFFF);
} while (false);
__storeI32($l10 + 228, $l14);
__storeI32($l10 + 224, $l1);
__storeI64($l10 + 240, $l12);
__storeI64($l10 + 232, $l13);
$l13 = __add64(((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l13), -3);
$t15 = __ltu64(2, $l13);
if ($t15) { break 4; }
$t16 = ($l13 & 0xFFFFFFFF);
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 4; } elseif ($t16 === 2) { break 2; } else { break 3; }
} while (false);
$t17 = ($l1 < 2);
if ($t17) { break 6; }
break 5;
} while (false);
$t18 = F20::run((($l12 < -6917529027641081856)) ? (($l10 + 224) & 0xFFFFFFFF) : $l1, 263733, 5);
$l11 = (int)(($t18 === 0));
break 2;
} while (false);
$t19 = F20::run((($l12 < -6917529027641081856)) ? (($l10 + 224) & 0xFFFFFFFF) : $l1, 271677, 3);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = ($l12 < 1);
if ($t21) { break 2; }
F61::run(($l10 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t22 = ($l12 < 1);
if ($t22) { break 1; }
F61::run(($l10 + 224) & 0xFFFFFFFF);
} while (false);
$l7 = ($l11) ? $l6 : (($l6 + $l7) * (0.5));
} while (false);
F322::run($l10, $l3, $l4, $l7, $l5);
$t23 = __loadF64($l10);
$t24 = __loadF64($l10 + 8);
$t25 = F323::run($l5);
$t26 = F332::run($l5);
F334::run($l0, ($l10 + 248) & 0xFFFFFFFF, $l2, $t23, $t24, $t25, $t26, $l8, $l9);
} while (false);
F292::run(($l10 + 248) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 304) & 0xFFFFFFFF;
}
}
