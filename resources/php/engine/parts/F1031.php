<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1031 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 24) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 40);
$l4 = $t0;
__storeI64($l3 + 64, $l4);
$t1 = __loadI64($l3 + 32);
__storeI64($l3 + 56, $t1);
$t2 = __loadI64($l3 + 24);
__storeI64($l3 + 48, $t2);
F831::run($l3, ($l3 + 48) & 0xFFFFFFFF);
$t3 = __loadI64($l3 + 16);
$l5 = $t3;
$t4 = __loadI64($l3 + 8);
$l6 = $t4;
$t5 = __loadI32($l3 + 4);
$l7 = $t5;
$t6 = __loadI32($l3);
$l8 = $t6;
do {
$t7 = ($l4 < 1);
if ($t7) { break 1; }
F64::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 108, $l7);
__storeI32($l3 + 104, $l8);
__storeI64($l3 + 120, $l5);
__storeI64($l3 + 112, $l6);
$l7 = 0;
do {
$l9 = (int)(($l5 < -6917529027641081856));
$t8 = ((($l9) ? ((__shru64($l5, 56)) & 31) : $l6) !== 6);
if ($t8) { break 1; }
$t9 = F21::run(($l9) ? (($l3 + 104) & 0xFFFFFFFF) : $l8, 1055763, 6);
$l7 = (int)(($t9 === 0));
} while (false);
do {
$t10 = ($l5 < 1);
if ($t10) { break 1; }
F64::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
do {
do {
$t11 = ($l7 === 0);
if ($t11) { break 1; }
$l1 = ($l0 + 8) & 0xFFFFFFFF;
__storeI328($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
__storeI328($l0, 1);
break 2;
} while (false);
F836::run(($l3 + 72) & 0xFFFFFFFF, $l1, $l2);
do {
$t12 = __loadI328U($l3 + 72);
$t13 = ($t12 === 1);
if ($t13) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
$t14 = __loadF64($l3 + 88);
$l10 = $t14;
$t15 = __loadF64($l3 + 80);
$l11 = $t15;
do {
do {
do {
do {
do {
do {
$t16 = __loadI328U($l3 + 96);
$t17 = ($t16 + 4294967295) & 0xFFFFFFFF;
if ($t17 === 0) { break 4; } elseif ($t17 === 1) { break 3; } elseif ($t17 === 2) { break 2; } else { break 1; }
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
__storeI328($l0 + 24, 1);
__storeF64($l0 + 16, $l10);
__storeF64($l0 + 8, $l11);
__storeI328($l0, 1);
break 5;
} while (false);
$t18 = (((int)(($l10 >= (0.0)))) === 0);
if ($t18) { break 2; }
__storeI328($l0 + 24, 1);
__storeF64($l0 + 16, $l10);
__storeI64($l0 + 8, 0);
__storeI328($l0, 1);
break 4;
} while (false);
$t19 = (((int)(($l11 >= (0.0)))) === 0);
if ($t19) { break 2; }
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l11);
__storeI328($l0, 1);
break 3;
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
