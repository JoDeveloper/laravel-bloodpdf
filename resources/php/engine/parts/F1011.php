<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1011 {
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
__storeI64($l3 + 120, $l4);
$t1 = __loadI64($l3 + 32);
$l5 = $t1;
__storeI64($l3 + 112, $l5);
$t2 = __loadI64($l3 + 24);
__storeI64($l3 + 104, $t2);
F1006::run($l3, ($l3 + 104) & 0xFFFFFFFF);
__storeI32($l3 + 84, 0);
$t3 = __loadI64($l3 + 16);
$l6 = $t3;
__storeI64($l3 + 96, $l6);
$t4 = __loadI64($l3 + 8);
$l7 = $t4;
__storeI64($l3 + 88, $l7);
$t5 = __loadI32($l3);
$l1 = $t5;
__storeI32($l3 + 80, $l1);
do {
do {
do {
do {
do {
$l8 = (int)(($l6 < -6917529027641081856));
$l7 = ($l8) ? ((__shru64($l6, 56)) & 31) : $l7;
$t6 = ($l7 !== 4);
if ($t6) { break 1; }
$t7 = __loadI32((($l8) ? (($l3 + 80) & 0xFFFFFFFF) : $l1));
$t8 = ($t7 === 1701736302);
if ($t8) { break 2; }
} while (false);
$t9 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) !== 0);
if ($t9) { break 2; }
} while (false);
do {
$t10 = ($l6 < 1);
if ($t10) { break 1; }
F61::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t11 = ($l4 < 1);
if ($t11) { break 1; }
F61::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 36, 0);
__storeI64($l0 + 28, 0);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 309776);
__storeI64($l0 + 20, 0);
break 2;
} while (false);
$l8 = 0;
do {
$t12 = ($l7 !== 12);
if ($t12) { break 1; }
$t13 = F20::run((($l6 < -6917529027641081856)) ? (($l3 + 80) & 0xFFFFFFFF) : $l1, 266094, 12);
$l8 = (int)(($t13 === 0));
} while (false);
do {
$t14 = ($l6 < 1);
if ($t14) { break 1; }
F61::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t15 = ($l8 === 0);
if ($t15) { break 1; }
do {
$t16 = ($l4 < 1);
if ($t16) { break 1; }
F61::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 36, 257);
__storeI64($l0 + 28, 0);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 309776);
__storeI64($l0 + 20, 0);
break 2;
} while (false);
F1014::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
do {
$t17 = __loadI328U($l3 + 48);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$l1 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t19 = ($l4 < 1);
if ($t19) { break 1; }
F61::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
__storeI3216($l0 + 36, 0);
__storeI32($l0 + 32, 0);
$t20 = __loadI64($l3 + 56);
__storeI64($l1, $t20);
$t21 = __loadI64($l3 + 64);
__storeI64($l1 + 8, $t21);
$t22 = __loadI64($l3 + 72);
__storeI64($l1 + 16, $t22);
break 2;
} while (false);
$t23 = F1010::run(($l3 + 104) & 0xFFFFFFFF, $l2);
$l6 = $t23;
do {
$t24 = __loadI64($l3 + 120);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F61::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
$t26 = (($l6 & 255) !== 1);
if ($t26) { break 2; }
$l1 = 1;
__storeI3216($l0 + 36, 1);
__storeI64($l0 + 12, 0);
__storeI32($l0 + 8, 309776);
__storeI64($l0 + 20, 0);
__storeI32($l0 + 28, 0);
__storeI6432($l0 + 32, __shru64($l6, 8));
break 2;
} while (false);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
