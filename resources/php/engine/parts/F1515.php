<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1515 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, 0);
F59::run(($l2 + 32) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 48);
$l3 = $t0;
__storeI64($l2 + 104, $l3);
$t1 = __loadI64($l2 + 40);
$l4 = $t1;
__storeI64($l2 + 96, $l4);
$t2 = __loadI32($l2 + 36);
__storeI32($l2 + 92, $t2);
$t3 = __loadI32($l2 + 32);
$l1 = $t3;
__storeI32($l2 + 88, $l1);
do {
do {
do {
do {
do {
do {
$l5 = __shru64($l3, 56);
$l6 = (int)(($l3 < -6917529027641081856));
$t4 = __ltu64((($l6) ? ($l5 & 30) : $l4), 2);
if ($t4) { break 1; }
$l6 = ($l6) ? (($l2 + 88) & 0xFFFFFFFF) : $l1;
$t5 = __loadI328U($l6);
$l1 = $t5;
$t6 = ($l1 === 34);
if ($t6) { break 2; }
$t7 = ($l1 === 39);
if ($t7) { break 2; }
$t8 = ($l3 < 1);
if ($t8) { break 5; }
break 3;
} while (false);
$t9 = ($l3 >= 1);
if ($t9) { break 2; }
break 4;
} while (false);
do {
$t10 = __loadI328U((((($l6 + ((((($l3 < -6917529027641081856)) ? ($l5 & 31) : $l4) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$t11 = ($t10 !== $l1);
if ($t11) { break 1; }
F1516::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$l1 = 1;
$t12 = __loadI64($l2 + 72);
$l5 = $t12;
$t13 = __loadI64($l2 + 64);
$l4 = $t13;
$t14 = __loadI32($l2 + 56);
$l6 = $t14;
$t15 = __loadI328U($l2 + 80);
$t16 = ($t15 !== 1);
if ($t16) { break 3; }
$t17 = ($l4 !== 1);
if ($t17) { break 3; }
$t18 = __loadI328U($l6);
$t19 = $t18;
if ($t19) { break 3; }
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
$t20 = ($l3 < 1);
if ($t20) { break 1; }
F61::run(($l2 + 88) & 0xFFFFFFFF);
} while (false);
$t21 = __loadI64($l6 + 24);
__storeI64($l7 + 16, $t21);
$t22 = __loadI64($l6 + 16);
__storeI64($l7 + 8, $t22);
$t23 = __loadI64($l6 + 8);
__storeI64($l7, $t23);
do {
do {
$t24 = __loadI64($l0 + 24);
$l3 = $t24;
$t25 = ($l3 > 0);
if ($t25) { break 1; }
$t26 = ($l3 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F179::run($l7);
} while (false);
F1134::run($l6, 1, $l5);
break 5;
} while (false);
$t27 = ($l3 < 1);
if ($t27) { break 3; }
} while (false);
F61::run(($l2 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
F1134::run($l6, $l4, $l5);
$t28 = __loadI64($l2 + 104);
$l3 = $t28;
$t29 = __loadI64($l2 + 96);
F78::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF, 1, __add64(((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t29), -1));
$t30 = __loadI32($l2 + 8);
$l6 = $t30;
$t31 = __loadI32($l2 + 12);
$l7 = $t31;
$t32 = __loadI64($l2 + 16);
$l3 = $t32;
$t33 = __loadI64($l2 + 24);
__storeI64($l0 + 24, $t33);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, $l7);
__storeI32($l0 + 8, $l6);
$t34 = __loadI64($l2 + 104);
$t35 = ($t34 < 1);
if ($t35) { break 2; }
F61::run(($l2 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
$l1 = 0;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
