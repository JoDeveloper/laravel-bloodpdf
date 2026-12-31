<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1329 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
$t1 = ($l4 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l5 + 16);
$l8 = $t2;
$t3 = ($l8 <= (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l5 + 24);
$l9 = $t4;
$t5 = (((int)(($l9 <= (0.0)))) === 0);
if ($t5) { break 2; }
} while (false);
$t6 = __loadF64($l5 + 8);
$l4 = $t6;
$t7 = __loadF64($l5);
$l3 = $t7;
$l10 = 1.0;
$l9 = 1.0;
break 2;
} while (false);
F59::run(($l7 + 32) & 0xFFFFFFFF, $l6);
$t8 = __loadI64($l7 + 48);
$l11 = $t8;
__storeI64($l7 + 192, $l11);
$t9 = __loadI64($l7 + 40);
__storeI64($l7 + 184, $t9);
$t10 = __loadI64($l7 + 32);
__storeI64($l7 + 176, $t10);
F1006::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF);
$t11 = __loadI64($l7 + 24);
$l12 = $t11;
$t12 = __loadI64($l7 + 16);
$l13 = $t12;
$t13 = __loadI32($l7 + 8);
$l6 = $t13;
do {
$t14 = ($l11 < 1);
if ($t14) { break 1; }
F61::run(($l7 + 176) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 204, 0);
__storeI32($l7 + 200, $l6);
__storeI64($l7 + 216, $l12);
__storeI64($l7 + 208, $l13);
do {
$l14 = (int)(($l12 < -6917529027641081856));
$t15 = ((($l14) ? ((__shru64($l12, 56)) & 31) : $l13) !== 4);
if ($t15) { break 1; }
$t16 = __loadI32((($l14) ? (($l7 + 200) & 0xFFFFFFFF) : $l6));
$t17 = ($t16 !== 1701736302);
if ($t17) { break 1; }
do {
$t18 = ($l12 < 1);
if ($t18) { break 1; }
F61::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
$t19 = __loadF64($l5 + 8);
$l9 = __fdiv($l9, $l4);
$l4 = $t19 - ($l2 * $l9);
$t20 = __loadF64($l5);
$l10 = __fdiv($l8, $l3);
$l3 = $t20 - ($l1 * $l10);
break 2;
} while (false);
__storeI64($l7 + 168, 0);
__storeI64($l7 + 160, 5);
__storeI32($l7 + 156, 0);
__storeI32($l7 + 152, 271476);
$l10 = __fdiv($l9, $l4);
$l15 = __fdiv($l8, $l3);
do {
do {
$t21 = F210::run(($l7 + 200) & 0xFFFFFFFF, ($l7 + 152) & 0xFFFFFFFF);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
$t23 = F55::run($l15, $l10);
$l10 = $t23;
break 2;
} while (false);
$t24 = F54::run($l15, $l10);
$l10 = $t24;
} while (false);
__storeI64($l7 + 144, 0);
__storeI64($l7 + 136, 4);
__storeI32($l7 + 132, 0);
__storeI32($l7 + 128, 267377);
$l15 = 0.0;
do {
$t25 = F210::run(($l7 + 200) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
$t26 = $t25 & 1;
if ($t26) { break 1; }
__storeI64($l7 + 120, 0);
__storeI64($l7 + 112, 4);
__storeI32($l7 + 108, 0);
__storeI32($l7 + 104, 263277);
$t27 = F210::run(($l7 + 200) & 0xFFFFFFFF, ($l7 + 104) & 0xFFFFFFFF);
$l15 = ($t27 & 1) ? (1.0) : (0.5);
} while (false);
__storeI64($l7 + 96, 0);
__storeI64($l7 + 88, 4);
__storeI32($l7 + 84, 0);
__storeI32($l7 + 80, 267372);
do {
do {
$t28 = F210::run(($l7 + 200) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF);
$t29 = $t28 & 1;
if ($t29) { break 1; }
__storeI64($l7 + 72, 0);
__storeI64($l7 + 64, 4);
__storeI32($l7 + 60, 0);
__storeI32($l7 + 56, 263272);
$t30 = F210::run(($l7 + 200) & 0xFFFFFFFF, ($l7 + 56) & 0xFFFFFFFF);
$l6 = $t30;
do {
$t31 = ($l12 < 1);
if ($t31) { break 1; }
F61::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
$l16 = ($l6 & 1) ? (1.0) : (0.5);
break 2;
} while (false);
$l16 = 0.0;
$t32 = ($l12 < 1);
if ($t32) { break 1; }
F61::run(($l7 + 200) & 0xFFFFFFFF);
} while (false);
$t33 = __loadF64($l5 + 8);
$l4 = ((($l9 - ($l4 * $l10)) * $l16) + $t33) - ($l2 * $l10);
$t34 = __loadF64($l5);
$l3 = ((($l8 - ($l3 * $l10)) * $l15) + $t34) - ($l1 * $l10);
$l9 = $l10;
} while (false);
__storeI64($l0 + 8, 0);
__storeF64($l0, $l10);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 40, $l4);
__storeF64($l0 + 32, $l3);
__storeF64($l0 + 24, $l9);
$__bloodpdfEngineG0 = ($l7 + 224) & 0xFFFFFFFF;
}
}
