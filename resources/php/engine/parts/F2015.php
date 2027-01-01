<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2015 {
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
$l3 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1857::run(($l3 + 144) & 0xFFFFFFFF, $l0, $l1, 1234936);
do {
$t0 = __loadI328U($l3 + 144);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 168);
__storeI64($l3 + 192, $t2);
$t3 = __loadI64($l3 + 160);
__storeI64($l3 + 184, $t3);
$t4 = __loadI64($l3 + 152);
__storeI64($l3 + 176, $t4);
F65::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF);
$t5 = __loadI64($l3 + 64);
$l4 = $t5;
__storeI64($l3 + 136, $l4);
$t6 = __loadI64($l3 + 56);
$l5 = $t6;
__storeI64($l3 + 128, $l5);
$t7 = __loadI64($l3 + 48);
__storeI64($l3 + 120, $t7);
do {
$t8 = __loadI64($l3 + 192);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t10 = (((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) === 0);
if ($t10) { break 1; }
do {
$t11 = __loadI64($l2 + 288);
$l6 = $t11;
$t12 = ($l6 === 0);
if ($t12) { break 1; }
$t13 = __loadI32($l2 + 280);
$l7 = $t13;
do {
do {
$t14 = __loadI64($l2 + 296);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l8 = 0;
break 2;
} while (false);
__storeI64($l3 + 216, 0);
__storeI64($l3 + 208, $l6);
__storeI32($l3 + 204, 0);
__storeI32($l3 + 200, $l7);
F2016::run(($l3 + 200) & 0xFFFFFFFF, $l6, $l6);
$t16 = __loadI32($l3 + 200);
$l7 = $t16;
$t17 = __loadI64($l3 + 208);
$l6 = $t17;
$t18 = __loadI64($l3 + 216);
$l5 = $t18;
__storeI64($l2 + 296, $l5);
__storeI64($l2 + 288, $l6);
__storeI32($l2 + 284, 0);
__storeI32($l2 + 280, $l7);
$l8 = (int)(($l5 === 0));
} while (false);
F2017::run($l7, ($l3 + 120) & 0xFFFFFFFF, $l1);
F814::run(($l3 + 24) & 0xFFFFFFFF, $l0, $l1);
$t19 = __loadI64($l3 + 40);
$l5 = $t19;
__storeI64($l3 + 88, $l5);
$t20 = __loadI64($l3 + 32);
__storeI64($l3 + 80, $t20);
$t21 = __loadI64($l3 + 24);
__storeI64($l3 + 72, $t21);
F1701::run($l3, ($l3 + 72) & 0xFFFFFFFF);
__storeI32($l3 + 100, 0);
$t22 = __loadI64($l3 + 16);
$l9 = $t22;
__storeI64($l3 + 112, $l9);
$t23 = __loadI64($l3 + 8);
__storeI64($l3 + 104, $t23);
$t24 = __loadI32($l3);
__storeI32($l3 + 96, $t24);
do {
$t25 = ($l5 < 1);
if ($t25) { break 1; }
F64::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$t26 = F63::run(1227952, ($l3 + 96) & 0xFFFFFFFF);
$l0 = $t26;
do {
$t27 = ($l9 < 1);
if ($t27) { break 1; }
F64::run(($l3 + 96) & 0xFFFFFFFF);
} while (false);
do {
$t28 = ($l0 >= 7);
if ($t28) { break 1; }
$t29 = __loadI64((($l0 << (3 & 31)) & 0xFFFFFFFF) + 1228400);
$l5 = $t29;
$t30 = !__ltu64($l5, $l6);
if ($t30) { break 4; }
$l0 = ($l5 & 0xFFFFFFFF);
do {
$t31 = ($l8 === 0);
if ($t31) { break 1; }
__storeI64($l3 + 216, 0);
__storeI64($l3 + 208, $l6);
__storeI32($l3 + 204, 0);
__storeI32($l3 + 200, $l7);
F2016::run(($l3 + 200) & 0xFFFFFFFF, $l6, $l6);
$t32 = __loadI32($l3 + 200);
$l7 = $t32;
$t33 = __loadI64($l3 + 208);
$l5 = $t33;
$t34 = __loadI64($l3 + 216);
__storeI64($l2 + 296, $t34);
__storeI64($l2 + 288, $l5);
__storeI32($l2 + 284, 0);
__storeI32($l2 + 280, $l7);
} while (false);
F2017::run(($l7 + (($l0 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l1);
$t35 = ($l4 >= 1);
if ($t35) { break 5; }
break 6;
} while (false);
$t36 = ($l4 < 1);
if ($t36) { break 5; }
break 4;
} while (false);
F48::run(90041111, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = ($l4 >= 1);
if ($t37) { break 2; }
break 3;
} while (false);
F48::run(90041111, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l3 + 120) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 224) & 0xFFFFFFFF;
}
}
