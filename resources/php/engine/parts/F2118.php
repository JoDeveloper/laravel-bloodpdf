<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2118 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 136, $l3);
__storeI64($l5 + 128, $l2);
$l3 = -8070450532247928832;
__storeI64($l5 + 112, -8070450532247928832);
__storeI64($l5 + 104, $l2);
__storeI64($l5 + 120, $l1);
$l6 = ($l1 & 0xFFFFFFFF);
__storeI32($l5 + 96, $l6);
$l7 = ((__shru64($l1, 32)) & 0xFFFFFFFF);
__storeI32($l5 + 100, $l7);
do {
do {
do {
do {
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = ($l1 === (PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 8);
$l8 = $t2;
$t3 = (($l1 | $l8) !== 0);
if ($t3) { break 2; }
} while (false);
__storeI64($l0 + 16, -8070450532247928832);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l7);
break 2;
} while (false);
$t4 = __loadI32($l0);
$l6 = $t4;
do {
$t5 = __ltu64($l1, $l8);
if ($t5) { break 1; }
$t6 = __ltu64((__sub64($l1, $l8)), 16);
if ($t6) { break 1; }
$t7 = ($l1 < 1);
if ($t7) { break 1; }
$t8 = ($l6 === 0);
if ($t8) { break 1; }
$l2 = __add64($l8, 16);
__storeI64($l0 + 8, $l2);
$t9 = __loadI64($l5 + 96);
$l3 = $t9;
$l7 = ($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = __loadI64($l5 + 104);
__storeI64($l7 + 8, $t10);
__storeI64($l7, $l3);
$l3 = $l1;
break 3;
} while (false);
__storeI64($l5 + 184, $l1);
__storeI64($l5 + 176, $l8);
__storeI32($l5 + 168, $l6);
$t11 = __loadI32($l0 + 4);
__storeI32($l5 + 172, $t11);
F265::run(($l5 + 48) & 0xFFFFFFFF, (($l5 + 168) & 0xFFFFFFFF), (($l5 + 96) & 0xFFFFFFFF), 16, 1668674289);
$t12 = __loadI32($l5 + 48);
$l6 = $t12;
$t13 = __loadI32($l5 + 52);
$l7 = $t13;
$t14 = __loadI64($l5 + 56);
$l2 = $t14;
$t15 = __loadI64($l5 + 64);
$l3 = $t15;
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l7);
} while (false);
__storeI32($l0, $l6);
} while (false);
do {
$t16 = !__ltu64($l4, 25);
if ($t16) { break 1; }
F803::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF, 8, 1668674289);
$t17 = __loadI64($l5 + 40);
$l1 = $t17;
__storeI64($l5 + 88, $l1);
$t18 = __loadI64($l5 + 32);
$l8 = $t18;
__storeI64($l5 + 80, $l8);
$t19 = __loadI32($l5 + 28);
$l9 = $t19;
__storeI32($l5 + 76, $l9);
$t20 = __loadI32($l5 + 24);
$l7 = $t20;
__storeI32($l5 + 72, $l7);
do {
do {
$t21 = ((int)(($l3 !== (PHP_INT_MIN)))) & ((int)((($l3 | $l2) !== 0)));
if ($t21) { break 1; }
$t22 = __ltu64(-6917529027641081857, $l1);
if ($t22) { break 1; }
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l7);
break 2;
} while (false);
do {
$l9 = (int)(($l1 < -6917529027641081856));
$l8 = ($l9) ? ((__shru64($l1, 56)) & 31) : $l8;
$t23 = ($l8 === 0);
if ($t23) { break 1; }
$l7 = ($l9) ? (($l5 + 72) & 0xFFFFFFFF) : $l7;
do {
$t24 = __ltu64($l3, $l2);
if ($t24) { break 1; }
$t25 = __ltu64((__sub64($l3, $l2)), $l8);
if ($t25) { break 1; }
$t26 = ($l3 < 1);
if ($t26) { break 1; }
$t27 = ($l6 === 0);
if ($t27) { break 1; }
do {
$l9 = ($l8 & 0xFFFFFFFF);
$t28 = ($l9 === 0);
if ($t28) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l9);
} while (false);
__storeI64($l0 + 8, __add64($l2, $l8));
break 2;
} while (false);
__storeI64($l5 + 160, $l3);
__storeI64($l5 + 152, $l2);
__storeI32($l5 + 144, $l6);
$t29 = __loadI32($l0 + 4);
__storeI32($l5 + 148, $t29);
F265::run($l5, (($l5 + 144) & 0xFFFFFFFF), $l7, $l8, 1668674289);
$t30 = __loadI32($l5);
$l6 = $t30;
$t31 = __loadI32($l5 + 4);
$l7 = $t31;
$t32 = __loadI64($l5 + 8);
$l2 = $t32;
$t33 = __loadI64($l5 + 16);
__storeI64($l0 + 16, $t33);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l7);
__storeI32($l0, $l6);
} while (false);
$t34 = ($l1 < 1);
if ($t34) { break 1; }
$t35 = __loadI64($l5 + 88);
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F61::run(($l5 + 72) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
return;
} while (false);
F41::run(834337144, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
