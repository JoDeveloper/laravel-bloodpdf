<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2202 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
F184::run(($l9 + 136) & 0xFFFFFFFF, $l1, 1233976);
F191::run($l9, ($l9 + 136) & 0xFFFFFFFF, 1053570, 0, 6, 0);
$t0 = __loadI64($l9 + 16);
$l10 = $t0;
$t1 = __loadI64($l9 + 8);
$l11 = $t1;
$t2 = __loadI32($l9 + 4);
$l12 = $t2;
$t3 = __loadI32($l9);
$l13 = $t3;
do {
$t4 = __loadI328U($l9 + 136);
$t5 = ($t4 < 2);
if ($t5) { break 1; }
F180::run(($l9 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 232, $l10);
__storeI64($l9 + 224, $l11);
__storeI32($l9 + 220, $l12);
__storeI32($l9 + 216, $l13);
F184::run(($l9 + 80) & 0xFFFFFFFF, $l1, 1233712);
$t6 = F197::run(($l9 + 80) & 0xFFFFFFFF, 4.0);
$l14 = $t6;
do {
$t7 = __loadI328U($l9 + 80);
$t8 = ($t7 < 2);
if ($t8) { break 1; }
F180::run(($l9 + 80) & 0xFFFFFFFF);
} while (false);
F184::run(($l9 + 24) & 0xFFFFFFFF, $l1, 1245560);
$t9 = F197::run(($l9 + 24) & 0xFFFFFFFF, 11.0);
$l15 = $t9;
do {
$t10 = __loadI328U($l9 + 24);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F180::run(($l9 + 24) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$l16 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l11;
$l11 = __add64($l16, -3);
$t12 = __ltu64(2, $l11);
if ($t12) { break 1; }
do {
do {
do {
do {
$t13 = ($l11 & 0xFFFFFFFF);
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 3; } elseif ($t13 === 2) { break 2; } else { break 1; }
} while (false);
$l13 = (($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13;
$t14 = F21::run($l13, 1059339, 3);
$l17 = ($t14) ? (0.0) : (1.0);
$l5 = $l5 * $l17;
$t15 = F21::run($l13, 1054172, 3);
$t16 = ($t15 === 0);
if ($t16) { break 5; }
break 6;
} while (false);
$l13 = (($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13;
$t17 = F21::run($l13, 1050812, 5);
$l17 = ($t17) ? (0.0) : (-1.0);
$t18 = F21::run($l13, 1051657, 5);
$t19 = $t18;
if ($t19) { break 2; }
$l13 = 0;
$l5 = 1.0;
break 6;
} while (false);
$l17 = 0.0;
$t20 = __loadI32(((($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13));
$t21 = ($t20 !== 1952867692);
if ($t21) { break 1; }
$l13 = 0;
$l5 = -1.0;
break 5;
} while (false);
$l5 = $l5 * $l17;
break 3;
} while (false);
$l17 = 0.0;
$l5 = $l5 * (0.0);
$t22 = ($l16 !== 6);
if ($t22) { break 2; }
$t23 = F21::run((($l10 < -6917529027641081856)) ? (($l9 + 216) & 0xFFFFFFFF) : $l13, 1055137, 6);
$l13 = (int)(($t23 === 0));
break 3;
} while (false);
$l17 = -1.0;
$t24 = ($l10 < 1);
if ($t24) { break 3; }
F64::run(($l9 + 216) & 0xFFFFFFFF);
break 3;
} while (false);
$l13 = 0;
} while (false);
do {
$t25 = ($l10 < 1);
if ($t25) { break 1; }
F64::run(($l9 + 216) & 0xFFFFFFFF);
} while (false);
$l17 = ($l13) ? (1.0) : ($l6 * $l17);
} while (false);
__storeI64($l9 + 208, 0);
__storeI32($l9 + 196, 0);
$l13 = (int)(($l5 > (0.25)));
$l12 = (int)(($l5 < (-0.25)));
__storeI64($l9 + 200, ($l12) ? 3 : (($l13) ? 5 : 6));
__storeI32($l9 + 192, ($l12) ? 1059339 : (($l13) ? 1050812 : 1058519));
F206::run($l0, $l2, $l3 + ($l14 * $l5), $l4 + (($l14 + ($l15 * (0.5))) * $l17), ($l9 + 192) & 0xFFFFFFFF, $l1, $l7, $l15, $l8);
$__bloodpdfEngineG0 = ($l9 + 240) & 0xFFFFFFFF;
}
}
