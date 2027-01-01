<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2163 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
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
$t5 = ($l9 <= (0.0));
if ($t5) { break 1; }
F65::run(($l7 + 24) & 0xFFFFFFFF, $l6);
$t6 = __loadI64($l7 + 40);
$l10 = $t6;
__storeI64($l7 + 64, $l10);
$t7 = __loadI64($l7 + 32);
__storeI64($l7 + 56, $t7);
$t8 = __loadI64($l7 + 24);
__storeI64($l7 + 48, $t8);
F1701::run($l7, ($l7 + 48) & 0xFFFFFFFF);
$t9 = __loadI64($l7 + 16);
$l11 = $t9;
$t10 = __loadI64($l7 + 8);
$l12 = $t10;
$t11 = __loadI32($l7);
$l6 = $t11;
do {
$t12 = ($l10 < 1);
if ($t12) { break 1; }
F64::run(($l7 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 76, 0);
__storeI32($l7 + 72, $l6);
__storeI64($l7 + 88, $l11);
__storeI64($l7 + 80, $l12);
$l13 = (int)(($l11 < -6917529027641081856));
$t13 = ((($l13) ? ((__shru64($l11, 56)) & 31) : $l12) !== 4);
if ($t13) { break 2; }
$t14 = __loadI32((($l13) ? (($l7 + 72) & 0xFFFFFFFF) : $l6));
$t15 = ($t14 !== 1701736302);
if ($t15) { break 2; }
do {
$t16 = ($l11 < 1);
if ($t16) { break 1; }
F64::run(($l7 + 72) & 0xFFFFFFFF);
} while (false);
$t17 = __loadF64($l5 + 8);
$l4 = __fdiv($l9, $l4);
$l9 = $t17 - ($l2 * $l4);
$t18 = __loadF64($l5);
$l14 = __fdiv($l8, $l3);
$l3 = $t18 - ($l1 * $l14);
break 3;
} while (false);
$t19 = __loadF64($l5 + 8);
$l9 = $t19;
$t20 = __loadF64($l5);
$l3 = $t20;
$l14 = 1.0;
$l4 = 1.0;
break 2;
} while (false);
$l14 = __fdiv($l9, $l4);
$l15 = __fdiv($l8, $l3);
do {
do {
$t21 = F344::run(($l7 + 72) & 0xFFFFFFFF, 1231184);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
$t23 = F152::run($l15, $l14);
$l14 = $t23;
break 2;
} while (false);
$t24 = F157::run($l15, $l14);
$l14 = $t24;
} while (false);
$l15 = 0.0;
do {
$t25 = F344::run(($l7 + 72) & 0xFFFFFFFF, 1231568);
$t26 = $t25 & 1;
if ($t26) { break 1; }
$t27 = F344::run(($l7 + 72) & 0xFFFFFFFF, 1231328);
$l15 = ($t27 & 1) ? (1.0) : (0.5);
} while (false);
do {
do {
$t28 = F344::run(($l7 + 72) & 0xFFFFFFFF, 1231400);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 1; }
$l16 = 0.0;
$t30 = ($l11 < 1);
if ($t30) { break 2; }
F64::run(($l7 + 72) & 0xFFFFFFFF);
break 2;
} while (false);
$t31 = F344::run(($l7 + 72) & 0xFFFFFFFF, 1231136);
$l6 = $t31;
do {
$t32 = ($l11 < 1);
if ($t32) { break 1; }
F64::run(($l7 + 72) & 0xFFFFFFFF);
} while (false);
$l16 = ($l6 & 1) ? (1.0) : (0.5);
} while (false);
$t33 = __loadF64($l5 + 8);
$l9 = ((($l9 - ($l4 * $l14)) * $l16) + $t33) - ($l2 * $l14);
$t34 = __loadF64($l5);
$l3 = ((($l8 - ($l3 * $l14)) * $l15) + $t34) - ($l1 * $l14);
$l4 = $l14;
} while (false);
__storeI64($l0 + 8, 0);
__storeF64($l0, $l14);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 40, $l9);
__storeF64($l0 + 32, $l3);
__storeF64($l0 + 24, $l4);
$__bloodpdfEngineG0 = ($l7 + 96) & 0xFFFFFFFF;
}
}
