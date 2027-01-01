<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2480 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
$t0 = $l1;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } else { break 3; }
} while (false);
F1051::run(($l5 + 48) & 0xFFFFFFFF, $l2, $l4);
$t1 = __loadI64($l5 + 48);
$t2 = ($t1 !== 1);
if ($t2) { break 3; }
$t3 = __loadI64($l5 + 56);
$l6 = $t3;
__storeI328($l0 + 13, 1);
__storeI64($l0, $l6);
break 3;
} while (false);
F65::run(($l5 + 88) & 0xFFFFFFFF, $l2);
$t4 = __loadI64($l5 + 104);
$l6 = $t4;
__storeI64($l5 + 152, $l6);
$t5 = __loadI64($l5 + 96);
__storeI64($l5 + 144, $t5);
$t6 = __loadI64($l5 + 88);
__storeI64($l5 + 136, $t6);
F829::run(($l5 + 64) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
$t7 = __loadI64($l5 + 80);
$l7 = $t7;
__storeI64($l5 + 128, $l7);
$t8 = __loadI64($l5 + 72);
__storeI64($l5 + 120, $t8);
$t9 = __loadI64($l5 + 64);
__storeI64($l5 + 112, $t9);
do {
$t10 = ($l6 < 1);
if ($t10) { break 1; }
F64::run(($l5 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t11 = F1050::run(($l5 + 112) & 0xFFFFFFFF);
$l2 = $t11 & 255;
$t12 = ($l2 === 10);
if ($t12) { break 1; }
__storeI328($l0 + 12, $l2);
} while (false);
$t13 = ($l7 < 1);
if ($t13) { break 2; }
F64::run(($l5 + 112) & 0xFFFFFFFF);
break 2;
} while (false);
F65::run(($l5 + 24) & 0xFFFFFFFF, $l2);
$t14 = __loadI64($l5 + 40);
$l8 = $t14;
__storeI64($l5 + 176, $l8);
$t15 = __loadI64($l5 + 32);
__storeI64($l5 + 168, $t15);
$t16 = __loadI64($l5 + 24);
__storeI64($l5 + 160, $t16);
F829::run($l5, ($l5 + 160) & 0xFFFFFFFF);
$t17 = __loadI64($l5 + 16);
$l6 = $t17;
$t18 = __loadI64($l5 + 8);
$l7 = $t18;
$t19 = __loadI32($l5 + 4);
$l4 = $t19;
$t20 = __loadI32($l5);
$l1 = $t20;
do {
$t21 = ($l8 < 1);
if ($t21) { break 1; }
F64::run(($l5 + 160) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 188, $l4);
__storeI32($l5 + 184, $l1);
__storeI64($l5 + 200, $l6);
__storeI64($l5 + 192, $l7);
$l4 = 0;
do {
$l9 = (int)(($l6 < -6917529027641081856));
$t22 = ((($l9) ? ((__shru64($l6, 56)) & 31) : $l7) !== 12);
if ($t22) { break 1; }
$t23 = F21::run(($l9) ? (($l5 + 184) & 0xFFFFFFFF) : $l1, 1053324, 12);
$l4 = (int)(($t23 === 0));
} while (false);
do {
$t24 = ($l6 < 1);
if ($t24) { break 1; }
F64::run(($l5 + 184) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$t25 = $l4;
if ($t25) { break 1; }
$t26 = F1044::run($l2, $l3);
$l6 = $t26;
$t27 = (($l6 & 255) !== 1);
if ($t27) { break 2; }
$l3 = ((__shru64($l6, 8)) & 0xFFFFFFFF);
$l1 = 1;
} while (false);
__storeI328($l0 + 14, $l1);
__storeI32($l0 + 8, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
}
}
