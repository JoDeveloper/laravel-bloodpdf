<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1342 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = ($l6 !== 0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 16);
$l5 = $t3;
__storeI64($l4 + 168, $l5);
$t4 = __loadI64($l1 + 8);
__storeI64($l4 + 160, $t4);
$t5 = __loadI64($l1);
__storeI64($l4 + 152, $t5);
do {
do {
$t6 = ($l5 > 0);
if ($t6) { break 1; }
$t7 = ($l5 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F179::run(($l4 + 152) & 0xFFFFFFFF);
$t8 = __loadI64($l4 + 168);
$l5 = $t8;
} while (false);
$t9 = __loadI64($l4 + 160);
$l6 = $t9;
$t10 = __loadI32($l4 + 156);
$l2 = $t10;
$t11 = __loadI32($l4 + 152);
$l3 = $t11;
break 2;
} while (false);
$t12 = __loadI64($l3 + 16);
$l7 = $t12;
$t13 = __loadI64($l3 + 8);
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t13;
do {
$t14 = ($l6 !== 1);
if ($t14) { break 1; }
$t15 = __loadI32($l2);
$t16 = __loadI328U(((($l5 < -6917529027641081856)) ? $l2 : $t15));
$l2 = $t16;
do {
$t17 = __ltu64(1, $l8);
if ($t17) { break 1; }
do {
do {
$t18 = ($l8 & 0xFFFFFFFF);
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } else { break 2; }
} while (false);
$t19 = __loadI32($l3);
$t20 = __loadI328U(((($l7 < -6917529027641081856)) ? $l3 : $t19));
F2019::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2, $t20);
$t21 = __loadI64($l4 + 48);
$l5 = $t21;
$t22 = __loadI64($l4 + 40);
$l6 = $t22;
$t23 = __loadI32($l4 + 36);
$l2 = $t23;
$t24 = __loadI32($l4 + 32);
$l3 = $t24;
break 4;
} while (false);
F2014::run(($l4 + 56) & 0xFFFFFFFF, $l1, $l2);
$t25 = __loadI64($l4 + 72);
$l5 = $t25;
$t26 = __loadI64($l4 + 64);
$l6 = $t26;
$t27 = __loadI32($l4 + 60);
$l2 = $t27;
$t28 = __loadI32($l4 + 56);
$l3 = $t28;
break 3;
} while (false);
F2098::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t29 = __loadI64($l4 + 24);
$l5 = $t29;
$t30 = __loadI64($l4 + 16);
$l6 = $t30;
$t31 = __loadI32($l4 + 12);
$l2 = $t31;
$t32 = __loadI32($l4 + 8);
$l3 = $t32;
break 2;
} while (false);
do {
$t33 = ($l8 !== $l6);
if ($t33) { break 1; }
F2021::run(($l4 + 80) & 0xFFFFFFFF, $l1, $l2, $l3);
$t34 = __loadI64($l4 + 96);
$l5 = $t34;
$t35 = __loadI64($l4 + 88);
$l6 = $t35;
$t36 = __loadI32($l4 + 84);
$l2 = $t36;
$t37 = __loadI32($l4 + 80);
$l3 = $t37;
break 2;
} while (false);
do {
$t38 = !__ltu64($l8, $l6);
if ($t38) { break 1; }
F2099::run(($l4 + 104) & 0xFFFFFFFF, $l1, $l2, $l3);
$t39 = __loadI64($l4 + 120);
$l5 = $t39;
$t40 = __loadI64($l4 + 112);
$l6 = $t40;
$t41 = __loadI32($l4 + 108);
$l2 = $t41;
$t42 = __loadI32($l4 + 104);
$l3 = $t42;
break 2;
} while (false);
F2100::run(($l4 + 128) & 0xFFFFFFFF, $l1, $l2, $l3);
$t43 = __loadI64($l4 + 144);
$l5 = $t43;
$t44 = __loadI64($l4 + 136);
$l6 = $t44;
$t45 = __loadI32($l4 + 132);
$l2 = $t45;
$t46 = __loadI32($l4 + 128);
$l3 = $t46;
} while (false);
__storeI32($l0, $l3);
__storeI32($l0 + 4, $l2);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 176) & 0xFFFFFFFF;
}
}
