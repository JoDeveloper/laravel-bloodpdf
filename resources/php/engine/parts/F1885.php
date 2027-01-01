<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1885 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1861::run(($l3 + 240) & 0xFFFFFFFF, $l1, $l2, 1232744);
do {
do {
do {
do {
do {
do {
$t0 = __loadI328U($l3 + 240);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 264);
$l4 = $t2;
__storeI64($l3 + 232, $l4);
$t3 = __loadI64($l3 + 256);
__storeI64($l3 + 224, $t3);
$t4 = __loadI64($l3 + 248);
__storeI64($l3 + 216, $t4);
__storeI64($l3 + 79, $l4);
$t5 = __loadI64($l3 + 225);
__storeI64($l3 + 72, $t5);
$t6 = __loadI64($l3 + 217);
__storeI64($l3 + 64, $t6);
$t7 = __loadI64($l3 + 209);
__storeI64($l3 + 56, $t7);
break 2;
} while (false);
F1861::run(($l3 + 208) & 0xFFFFFFFF, $l1, $l2, 1231688);
$t8 = __loadI328U($l3 + 208);
$l2 = $t8;
$t9 = __loadI64($l3 + 232);
__storeI64($l3 + 79, $t9);
$t10 = __loadI64($l3 + 225);
__storeI64($l3 + 72, $t10);
$t11 = __loadI64($l3 + 217);
__storeI64($l3 + 64, $t11);
$t12 = __loadI64($l3 + 209);
__storeI64($l3 + 56, $t12);
$t13 = ($l2 === 0);
if ($t13) { break 2; }
} while (false);
$t14 = __loadI64($l3 + 79);
__storeI64($l3 + 200, $t14);
$t15 = __loadI64($l3 + 71);
__storeI64($l3 + 192, $t15);
$t16 = __loadI64($l3 + 63);
__storeI64($l3 + 184, $t16);
F65::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$t17 = __loadI64($l3 + 48);
$l4 = $t17;
$t18 = __loadI64($l3 + 40);
$l5 = $t18;
$t19 = __loadI32($l3 + 36);
$l1 = $t19;
$t20 = __loadI32($l3 + 32);
$l2 = $t20;
$t21 = __loadI64($l3 + 200);
$t22 = ($t21 >= 1);
if ($t22) { break 2; }
break 3;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F64::run(($l3 + 184) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 176, $l4);
__storeI64($l3 + 168, $l5);
__storeI32($l3 + 164, $l1);
__storeI32($l3 + 160, $l2);
do {
do {
do {
do {
$t23 = F66::run(($l3 + 160) & 0xFFFFFFFF, 1240360);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
$l6 = __shru64($l4, 56);
$l1 = (int)(($l4 < -6917529027641081856));
$t25 = !__ltu64(1, (($l1) ? ($l6 & 30) : $l5));
if ($t25) { break 2; }
__storeI32($l3 + 116, 0);
__storeI64($l3 + 128, (($l4 === 0)) ? 0 : -5764607523034234880);
$l4 = ($l1) ? ($l6 & 31) : $l5;
__storeI64($l3 + 120, $l4);
__storeI32($l3 + 112, ($l1) ? (($l3 + 160) & 0xFFFFFFFF) : $l2);
F524::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF, 1, $l4, 0, 97456899);
$t26 = __loadI64($l3 + 8);
$l5 = $t26;
__storeI64($l3 + 136, $l5);
$t27 = __loadI64($l3 + 24);
$l4 = $t27;
__storeI64($l3 + 152, $l4);
$t28 = __loadI64($l3 + 16);
$l6 = $t28;
__storeI64($l3 + 144, $l6);
__storeI64($l3 + 104, $l4);
__storeI64($l3 + 88, $l5);
__storeI64($l3 + 96, $l6);
do {
do {
$t29 = ($l4 > 0);
if ($t29) { break 1; }
$t30 = ($l4 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F73::run(($l3 + 88) & 0xFFFFFFFF);
} while (false);
do {
$t31 = ($l4 < 1);
if ($t31) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t32 = __loadI64($l3 + 176);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
$t34 = __loadI64($l3 + 88);
__storeI64($l0 + 8, $t34);
$t35 = __loadI64($l3 + 96);
__storeI64($l0 + 16, $t35);
$t36 = __loadI64($l3 + 104);
__storeI64($l0 + 24, $t36);
break 5;
} while (false);
$t37 = ($l4 < 1);
if ($t37) { break 3; }
break 2;
} while (false);
$t38 = ($l4 < 1);
if ($t38) { break 2; }
} while (false);
F64::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 272) & 0xFFFFFFFF;
}
}
