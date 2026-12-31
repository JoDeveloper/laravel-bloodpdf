<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1087 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F59::run(($l3 + 24) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 40);
$l4 = $t0;
__storeI64($l3 + 64, $l4);
$t1 = __loadI64($l3 + 32);
__storeI64($l3 + 56, $t1);
$t2 = __loadI64($l3 + 24);
__storeI64($l3 + 48, $t2);
F60::run($l3, ($l3 + 48) & 0xFFFFFFFF);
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
F61::run(($l3 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l3 + 108, $l7);
__storeI32($l3 + 104, $l8);
__storeI64($l3 + 120, $l5);
__storeI64($l3 + 112, $l6);
$l7 = 0;
do {
do {
do {
do {
do {
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
$l4 = __add64($l6, -12);
$t8 = !__ltu64(1, $l4);
if ($t8) { break 1; }
$t9 = ($l6 === 0);
if ($t9) { break 2; }
break 4;
} while (false);
do {
$t10 = ($l4 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 3; } else { break 1; }
} while (false);
$t11 = F20::run((($l5 < -6917529027641081856)) ? (($l3 + 104) & 0xFFFFFFFF) : $l8, 271354, 12);
$t12 = $t11;
if ($t12) { break 3; }
} while (false);
do {
$t13 = ($l5 < 1);
if ($t13) { break 1; }
F61::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
$l8 = 1;
__storeI328($l0 + 8, 1);
break 3;
} while (false);
$t14 = F20::run((($l5 < -6917529027641081856)) ? (($l3 + 104) & 0xFFFFFFFF) : $l8, 271367, 13);
$l7 = (int)(($t14 === 0));
} while (false);
do {
$t15 = ($l5 < 1);
if ($t15) { break 1; }
F61::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
do {
$t16 = ($l7 === 0);
if ($t16) { break 1; }
__storeI328($l0 + 8, 2);
$l8 = 1;
break 2;
} while (false);
$t17 = __loadF64($l2);
$t18 = __loadF64($l2 + 8);
$t19 = __loadF64($l2 + 16);
$t20 = __loadF64($l2 + 24);
F74::run(($l3 + 72) & 0xFFFFFFFF, $l1, $t17, $t18, $t19, $t20);
$l8 = 0;
$t21 = __loadI328U($l3 + 72);
$t22 = ($t21 !== 1);
if ($t22) { break 1; }
__storeI328($l0 + 8, 0);
$t23 = __loadI64($l3 + 80);
__storeI64($l0 + 16, $t23);
$t24 = __loadI64($l3 + 88);
__storeI64($l0 + 24, $t24);
$t25 = __loadI64($l3 + 96);
__storeI64($l0 + 32, $t25);
$l8 = 1;
} while (false);
__storeI328($l0, $l8);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
