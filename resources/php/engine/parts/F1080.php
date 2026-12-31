<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1080 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$l0 = 0;
break 2;
} while (false);
F60::run(($l2 + 8) & 0xFFFFFFFF, $l0);
$t1 = __loadI64($l2 + 24);
$l1 = $t1;
__storeI64($l2 + 168, $l1);
$t2 = __loadI64($l2 + 16);
$l3 = $t2;
__storeI64($l2 + 160, $l3);
$t3 = __loadI32($l2 + 12);
__storeI32($l2 + 156, $t3);
$t4 = __loadI32($l2 + 8);
$l0 = $t4;
__storeI32($l2 + 152, $l0);
do {
do {
$l4 = (int)(($l1 < -6917529027641081856));
$t5 = ((($l4) ? ((__shru64($l1, 56)) & 31) : $l3) !== 9);
if ($t5) { break 1; }
$t6 = F20::run(($l4) ? (($l2 + 152) & 0xFFFFFFFF) : $l0, 271485, 9);
$t7 = $t6;
if ($t7) { break 1; }
$l0 = 1;
$t8 = ($l1 >= 1);
if ($t8) { break 2; }
break 3;
} while (false);
__storeI64($l2 + 144, 0);
__storeI64($l2 + 136, 4);
__storeI32($l2 + 132, 0);
__storeI32($l2 + 128, 267055);
$l0 = 1;
do {
$t9 = F210::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$t11 = ($l1 >= 1);
if ($t11) { break 2; }
break 3;
} while (false);
__storeI64($l2 + 120, 0);
__storeI64($l2 + 112, 7);
__storeI32($l2 + 108, 0);
__storeI32($l2 + 104, 266512);
do {
$t12 = F210::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$l0 = 1;
$t14 = ($l1 >= 1);
if ($t14) { break 2; }
break 3;
} while (false);
__storeI64($l2 + 96, 0);
__storeI64($l2 + 88, 8);
__storeI32($l2 + 84, 0);
__storeI32($l2 + 80, 265990);
$l0 = 1;
do {
$t15 = F210::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 80) & 0xFFFFFFFF);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
$t17 = ($l1 >= 1);
if ($t17) { break 2; }
break 3;
} while (false);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 5);
__storeI32($l2 + 60, 0);
__storeI32($l2 + 56, 267060);
do {
$t18 = F210::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 56) & 0xFFFFFFFF);
$t19 = (($t18 & 1) === 0);
if ($t19) { break 1; }
$l0 = 1;
$t20 = ($l1 >= 1);
if ($t20) { break 2; }
break 3;
} while (false);
__storeI64($l2 + 48, 0);
__storeI64($l2 + 40, 6);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, 267108);
$t21 = F210::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$l0 = $t21;
$t22 = ($l1 < 1);
if ($t22) { break 2; }
} while (false);
F61::run(($l2 + 152) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return $l0;
}
}
