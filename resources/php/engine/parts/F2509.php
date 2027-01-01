<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2509 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
F184::run(($l10 + 320) & 0xFFFFFFFF, $l1, 1246224);
$t0 = __loadI328U($l10 + 320);
$l11 = $t0;
$t1 = __loadI328U($l10 + 328);
$l12 = ((int)(($l11 === 1))) & $t1;
do {
$t2 = ($l11 < 2);
if ($t2) { break 1; }
F180::run(($l10 + 320) & 0xFFFFFFFF);
} while (false);
do {
$t3 = ($l12 === 0);
if ($t3) { break 1; }
F184::run(($l10 + 264) & 0xFFFFFFFF, $l1, 1246296);
F210::run(($l10 + 48) & 0xFFFFFFFF, $l5);
$t4 = __loadI64($l10 + 64);
$l13 = $t4;
__storeI64($l10 + 256, $l13);
$t5 = __loadI64($l10 + 56);
__storeI64($l10 + 248, $t5);
$t6 = __loadI64($l10 + 48);
__storeI64($l10 + 240, $t6);
F225::run(($l10 + 24) & 0xFFFFFFFF, ($l10 + 264) & 0xFFFFFFFF, $l3, $l4, ($l10 + 240) & 0xFFFFFFFF, 1244952);
$t7 = __loadI64($l10 + 40);
$l14 = $t7;
__storeI64($l10 + 440, $l14);
$t8 = __loadI64($l10 + 32);
__storeI64($l10 + 432, $t8);
$t9 = __loadI64($l10 + 24);
__storeI64($l10 + 424, $t9);
do {
$t10 = __loadI328U($l10 + 264);
$t11 = ($t10 < 2);
if ($t11) { break 1; }
F180::run(($l10 + 264) & 0xFFFFFFFF);
} while (false);
do {
$t12 = ($l13 < 1);
if ($t12) { break 1; }
F64::run(($l10 + 240) & 0xFFFFFFFF);
} while (false);
F184::run(($l10 + 184) & 0xFFFFFFFF, $l1, 1245816);
$t13 = F197::run(($l10 + 184) & 0xFFFFFFFF, 12.0);
$l15 = $t13;
do {
$t14 = __loadI328U($l10 + 184);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
F180::run(($l10 + 184) & 0xFFFFFFFF);
} while (false);
F184::run(($l10 + 128) & 0xFFFFFFFF, $l1, 1246920);
$t16 = F197::run(($l10 + 128) & 0xFFFFFFFF, 5.0);
$l16 = $t16;
do {
$t17 = __loadI328U($l10 + 128);
$t18 = ($t17 < 2);
if ($t18) { break 1; }
F180::run(($l10 + 128) & 0xFFFFFFFF);
} while (false);
F184::run(($l10 + 72) & 0xFFFFFFFF, $l1, 1245504);
$l12 = 0;
F191::run($l10, ($l10 + 72) & 0xFFFFFFFF, 1054172, 0, 3, 0);
$t19 = __loadI64($l10 + 16);
$l13 = $t19;
$t20 = __loadI64($l10 + 8);
$l17 = $t20;
$t21 = __loadI32($l10 + 4);
$l4 = $t21;
$t22 = __loadI32($l10);
$l11 = $t22;
do {
$t23 = __loadI328U($l10 + 72);
$t24 = ($t23 < 2);
if ($t24) { break 1; }
F180::run(($l10 + 72) & 0xFFFFFFFF);
} while (false);
__storeI32($l10 + 404, $l4);
__storeI32($l10 + 400, $l11);
__storeI64($l10 + 392, 0);
__storeI64($l10 + 384, 6);
__storeI32($l10 + 380, 0);
__storeI32($l10 + 376, 1058519);
__storeI64($l10 + 416, $l13);
__storeI64($l10 + 408, $l17);
$l18 = $l7 + ($l9 * (0.5));
$l5 = $l6 + ($l8 * (0.5));
do {
$l17 = __add64(((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l17), -3);
$t25 = __ltu64(9, $l17);
if ($t25) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
$t26 = ($l17 & 0xFFFFFFFF);
if ($t26 === 0) { break 1; } elseif ($t26 === 1) { break 5; } elseif ($t26 === 2) { break 6; } elseif ($t26 === 3) { break 2; } elseif ($t26 === 4) { break 9; } elseif ($t26 === 5) { break 9; } elseif ($t26 === 6) { break 4; } elseif ($t26 === 7) { break 7; } elseif ($t26 === 8) { break 8; } elseif ($t26 === 9) { break 3; } else { break 1; }
} while (false);
$t27 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1054172, 3);
$t28 = $t27;
if ($t28) { break 8; }
$l18 = ($l7 - $l16) + ($l15 * (-0.5));
break 8;
} while (false);
$t29 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1055137, 6);
$t30 = $t29;
if ($t30) { break 7; }
$l18 = ($l15 * (0.5)) + (($l7 + $l9) + $l16);
break 7;
} while (false);
$t31 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1055144, 12);
$t32 = $t31;
if ($t32) { break 6; }
$l18 = (($l7 + $l9) - $l16) + ($l15 * (-0.5));
break 6;
} while (false);
$t33 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1054176, 9);
$t34 = $t33;
if ($t34) { break 5; }
$l18 = ($l15 * (0.5)) + ($l7 + $l16);
break 5;
} while (false);
$t35 = __loadI32(((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11));
$t36 = ($t35 !== 1952867692);
if ($t36) { break 4; }
__storeI64($l10 + 384, 3);
__storeI32($l10 + 376, 1059339);
$l5 = $l6 - $l16;
break 4;
} while (false);
$t37 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1051657, 5);
$t38 = $t37;
if ($t38) { break 3; }
__storeI64($l10 + 384, 5);
__storeI32($l10 + 376, 1050812);
$l5 = ($l6 + $l8) + $l16;
break 3;
} while (false);
$t39 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1051831, 10);
$t40 = $t39;
if ($t40) { break 2; }
__storeI64($l10 + 384, 5);
__storeI32($l10 + 376, 1050812);
$l5 = $l6 + $l16;
break 2;
} while (false);
$t41 = F21::run((($l13 < -6917529027641081856)) ? (($l10 + 400) & 0xFFFFFFFF) : $l11, 1051772, 11);
$l12 = (int)(($t41 === 0));
} while (false);
do {
$t42 = ($l13 < 1);
if ($t42) { break 1; }
F64::run(($l10 + 400) & 0xFFFFFFFF);
} while (false);
do {
$t43 = ($l12 === 0);
if ($t43) { break 1; }
__storeI64($l10 + 392, 0);
__storeI64($l10 + 384, 3);
__storeI32($l10 + 380, 0);
__storeI32($l10 + 376, 1059339);
$l5 = ($l6 + $l8) - $l16;
} while (false);
F206::run($l0, ($l10 + 424) & 0xFFFFFFFF, $l5, $l18, ($l10 + 376) & 0xFFFFFFFF, $l1, $l2, $l15, 1247208);
$t44 = ($l14 < 1);
if ($t44) { break 1; }
F64::run(($l10 + 424) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 448) & 0xFFFFFFFF;
}
}
