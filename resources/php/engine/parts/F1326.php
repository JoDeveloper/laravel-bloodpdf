<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1326 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t0 = __loadI64($l4 + 16);
$l7 = $t0;
$t1 = __loadI64($l4 + 8);
$t2 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l4 + 16);
__storeI64($l6 + 16, $t3);
$t4 = __loadI64($l4 + 8);
__storeI64($l6 + 8, $t4);
$t5 = __loadI64($l4);
__storeI64($l6, $t5);
do {
do {
$t6 = __loadI64($l0 + 24);
$l7 = $t6;
$t7 = ($l7 > 0);
if ($t7) { break 1; }
$t8 = ($l7 !== -5764607523034234880);
if ($t8) { break 2; }
} while (false);
F179::run($l6);
} while (false);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l5 + 224, 0);
__storeI64($l5 + 216, 3);
__storeI32($l5 + 212, 0);
__storeI32($l5 + 208, 264303);
F157::run(($l5 + 232) & 0xFFFFFFFF, $l1, $l2, ($l5 + 208) & 0xFFFFFFFF);
do {
do {
do {
$t9 = __loadI328U($l5 + 232);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l5 + 256);
__storeI64($l5 + 280, $t11);
$t12 = __loadI64($l5 + 248);
__storeI64($l5 + 272, $t12);
$t13 = __loadI64($l5 + 240);
__storeI64($l5 + 264, $t13);
F59::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 264) & 0xFFFFFFFF);
$t14 = __loadI64($l5 + 72);
$l7 = $t14;
__storeI64($l5 + 200, $l7);
$t15 = __loadI64($l5 + 64);
$l8 = $t15;
__storeI64($l5 + 192, $l8);
$t16 = __loadI64($l5 + 56);
__storeI64($l5 + 184, $t16);
$l8 = (($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $l8;
$t17 = ($l7 >= 1);
if ($t17) { break 2; }
break 3;
} while (false);
do {
$t18 = (($l3 & 1) === 0);
if ($t18) { break 1; }
$l6 = 4294967295;
do {
$t19 = __loadI64($l1 + 152);
$l7 = $t19;
$t20 = !__ltu64($l2, $l7);
if ($t20) { break 1; }
$t21 = __loadI32($l1 + 144);
$t22 = __loadI32((($t21 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4);
$l6 = $t22;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l6;
$t23 = ($l4 === 4294967295);
if ($t23) { break 2; }
__storeI64($l5 + 176, 0);
__storeI64($l5 + 168, 5);
__storeI32($l5 + 164, 0);
__storeI32($l5 + 160, 270866);
do {
$t24 = F545::run($l1, $l4, ($l5 + 160) & 0xFFFFFFFF);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
F1190::run(($l5 + 32) & 0xFFFFFFFF, $l1, $l4);
__storeI32($l5 + 140, 0);
$t26 = __loadI64($l5 + 48);
$l7 = $t26;
__storeI64($l5 + 152, $l7);
$t27 = __loadI64($l5 + 40);
__storeI64($l5 + 144, $t27);
$t28 = __loadI32($l5 + 32);
__storeI32($l5 + 136, $t28);
F59::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF);
$t29 = __loadI32($l5 + 8);
$l4 = $t29;
$t30 = __loadI32($l5 + 12);
$l6 = $t30;
$t31 = __loadI64($l5 + 16);
$l8 = $t31;
$t32 = __loadI64($l5 + 24);
__storeI64($l0 + 24, $t32);
__storeI64($l0 + 16, $l8);
__storeI32($l0 + 12, $l6);
__storeI32($l0 + 8, $l4);
do {
$t33 = ($l7 < 1);
if ($t33) { break 1; }
F61::run(($l5 + 136) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
break 6;
} while (false);
$l6 = 4294967295;
$t34 = !__ltu64($l4, $l7);
if ($t34) { continue 1; }
$t35 = __loadI32($l1 + 144);
$t36 = __loadI32((($t35 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 8);
$l6 = $t36;
continue 1;
}
} while (false);
$l7 = 0;
__storeI64($l5 + 128, 0);
__storeI64($l5 + 120, 5);
$l4 = 0;
__storeI32($l5 + 116, 0);
__storeI32($l5 + 112, 270866);
F157::run(($l5 + 80) & 0xFFFFFFFF, $l1, $l2, ($l5 + 112) & 0xFFFFFFFF);
$l6 = 309776;
$l8 = 0;
do {
$t37 = __loadI328U($l5 + 80);
$t38 = ($t37 !== 1);
if ($t38) { break 1; }
$t39 = __loadI64($l5 + 104);
$l7 = $t39;
$t40 = __loadI64($l5 + 96);
$l8 = $t40;
$t41 = __loadI32($l5 + 92);
$l4 = $t41;
$t42 = __loadI32($l5 + 88);
$l6 = $t42;
} while (false);
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l8);
__storeI32($l0 + 12, $l4);
__storeI32($l0 + 8, $l6);
__storeI328($l0, 1);
break 3;
} while (false);
F61::run(($l5 + 184) & 0xFFFFFFFF);
} while (false);
do {
$t43 = (((int)(($l8 === 0))) === 0);
if ($t43) { break 1; }
do {
$t44 = __loadI64($l5 + 280);
$t45 = ($t44 < 1);
if ($t45) { break 1; }
F61::run(($l5 + 264) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$t46 = __loadI64($l5 + 280);
__storeI64($l6 + 16, $t46);
$t47 = __loadI64($l5 + 272);
__storeI64($l6 + 8, $t47);
$t48 = __loadI64($l5 + 264);
__storeI64($l6, $t48);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 288) & 0xFFFFFFFF;
}
}
