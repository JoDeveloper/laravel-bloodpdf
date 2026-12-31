<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1116 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = __loadI64($l3 + 16);
$l6 = $t0;
$t1 = __loadI64($l3 + 8);
$t2 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t1) === 0);
if ($t2) { break 1; }
F157::run(($l5 + 144) & 0xFFFFFFFF, $l1, $l2, $l3);
$t3 = __loadI328U($l5 + 144);
$t4 = $t3;
if ($t4) { break 2; }
__storeI64($l5 + 252, 0);
__storeI32($l5 + 248, 309776);
__storeI64($l5 + 260, 0);
__storeI32($l5 + 268, 0);
break 3;
} while (false);
$t5 = __loadI64($l4 + 16);
$l6 = $t5;
__storeI64($l5 + 264, $l6);
$t6 = __loadI64($l4 + 8);
__storeI64($l5 + 256, $t6);
$t7 = __loadI64($l4);
__storeI64($l5 + 248, $t7);
do {
$t8 = ($l6 > 0);
if ($t8) { break 1; }
$t9 = ($l6 !== -5764607523034234880);
if ($t9) { break 3; }
} while (false);
F179::run(($l5 + 248) & 0xFFFFFFFF);
break 2;
} while (false);
$t10 = __loadI64($l5 + 168);
__storeI64($l5 + 264, $t10);
$t11 = __loadI64($l5 + 160);
__storeI64($l5 + 256, $t11);
$t12 = __loadI64($l5 + 152);
__storeI64($l5 + 248, $t12);
} while (false);
$t13 = __loadI64($l5 + 264);
__storeI64($l5 + 360, $t13);
$t14 = __loadI64($l5 + 256);
__storeI64($l5 + 352, $t14);
$t15 = __loadI64($l5 + 248);
__storeI64($l5 + 344, $t15);
F59::run(($l5 + 72) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF);
$t16 = __loadI64($l5 + 88);
$l6 = $t16;
$t17 = __loadI64($l5 + 80);
$l7 = $t17;
$t18 = __loadI32($l5 + 76);
$l4 = $t18;
$t19 = __loadI32($l5 + 72);
$l3 = $t19;
do {
$t20 = __loadI64($l5 + 360);
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F61::run(($l5 + 344) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 336, $l6);
__storeI64($l5 + 328, $l7);
__storeI32($l5 + 324, $l4);
__storeI32($l5 + 320, $l3);
__storeI64($l5 + 216, 0);
__storeI64($l5 + 208, 1);
__storeI32($l5 + 204, 0);
__storeI32($l5 + 200, 302862);
do {
do {
do {
$t22 = F165::run(($l5 + 320) & 0xFFFFFFFF, ($l5 + 200) & 0xFFFFFFFF);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
$l8 = __shru64($l6, 56);
$l4 = (int)(($l6 < -6917529027641081856));
$t24 = __ltu64((($l4) ? ($l8 & 30) : $l7), 2);
if ($t24) { break 1; }
__storeI32($l5 + 124, 0);
__storeI64($l5 + 136, (($l6 === 0)) ? 0 : -5764607523034234880);
$l6 = ($l4) ? ($l8 & 31) : $l7;
__storeI64($l5 + 128, $l6);
__storeI32($l5 + 120, ($l4) ? (($l5 + 320) & 0xFFFFFFFF) : $l3);
F308::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF, 1, $l6, 0, 3460364709);
$t25 = __loadI64($l5 + 8);
$l7 = $t25;
__storeI64($l5 + 296, $l7);
$t26 = __loadI64($l5 + 24);
$l6 = $t26;
__storeI64($l5 + 312, $l6);
$t27 = __loadI64($l5 + 16);
$l8 = $t27;
__storeI64($l5 + 304, $l8);
__storeI64($l5 + 240, $l6);
__storeI64($l5 + 224, $l7);
__storeI64($l5 + 232, $l8);
do {
do {
$t28 = ($l6 > 0);
if ($t28) { break 1; }
$t29 = ($l6 !== -5764607523034234880);
if ($t29) { break 2; }
} while (false);
F179::run(($l5 + 224) & 0xFFFFFFFF);
} while (false);
do {
$t30 = ($l6 < 1);
if ($t30) { break 1; }
F61::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$t31 = __loadI64($l5 + 336);
$t32 = ($t31 < 1);
if ($t32) { break 2; }
F61::run(($l5 + 320) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l5 + 192, 0);
__storeI64($l5 + 184, 1);
__storeI32($l5 + 180, 0);
__storeI32($l5 + 176, 302862);
F1507::run(($l5 + 56) & 0xFFFFFFFF, ($l5 + 320) & 0xFFFFFFFF, ($l5 + 176) & 0xFFFFFFFF);
do {
do {
$t33 = __loadI64($l5 + 56);
$t34 = (((int)(($t33 === 0))) === 0);
if ($t34) { break 1; }
$t35 = __loadI64($l5 + 64);
$l9 = $t35;
$l7 = __add64($l9, 1);
$t36 = (((int)(($l7 === 0))) === 0);
if ($t36) { break 2; }
F38::run(1730182354, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
$l4 = 309776;
do {
$t37 = __loadI64($l5 + 336);
$t38 = ($t37 >= 1);
if ($t38) { break 1; }
$l6 = 0;
$l7 = 0;
break 4;
} while (false);
F61::run(($l5 + 320) & 0xFFFFFFFF);
$l7 = 0;
$l6 = 0;
break 3;
} while (false);
do {
$t39 = __loadI64($l5 + 336);
$l6 = $t39;
$t40 = __loadI64($l5 + 328);
$l3 = (int)(($l6 < -6917529027641081856));
$l8 = ($l3) ? ((__shru64($l6, 56)) & 31) : $t40;
$t41 = !__ltu64($l7, $l8);
if ($t41) { break 1; }
__storeI64($l5 + 104, $l8);
__storeI32($l5 + 100, 0);
__storeI64($l5 + 112, (($l6 === 0)) ? 0 : -5764607523034234880);
$t42 = __loadI32($l5 + 320);
__storeI32($l5 + 96, ($l3) ? (($l5 + 320) & 0xFFFFFFFF) : $t42);
F308::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF, __add64($l9, 1), $l8, 0, 3460364709);
$t43 = __loadI64($l5 + 32);
$l7 = $t43;
__storeI64($l5 + 272, $l7);
$t44 = __loadI64($l5 + 48);
$l6 = $t44;
__storeI64($l5 + 288, $l6);
$t45 = __loadI64($l5 + 40);
$l8 = $t45;
__storeI64($l5 + 280, $l8);
__storeI64($l5 + 240, $l6);
__storeI64($l5 + 224, $l7);
__storeI64($l5 + 232, $l8);
do {
do {
$t46 = ($l6 > 0);
if ($t46) { break 1; }
$t47 = ($l6 !== -5764607523034234880);
if ($t47) { break 2; }
} while (false);
F179::run(($l5 + 224) & 0xFFFFFFFF);
} while (false);
do {
$t48 = ($l6 < 1);
if ($t48) { break 1; }
F61::run(($l5 + 272) & 0xFFFFFFFF);
} while (false);
$t49 = __loadI64($l5 + 336);
$t50 = ($t49 < 1);
if ($t50) { break 2; }
F61::run(($l5 + 320) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t51 = ($l6 < 1);
if ($t51) { break 1; }
F61::run(($l5 + 320) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 228, 0);
__storeI32($l5 + 224, 309776);
__storeI64($l5 + 236, 0);
__storeI32($l5 + 244, 0);
} while (false);
$t52 = __loadI64($l5 + 240);
$l7 = $t52;
$t53 = __loadI64($l5 + 232);
$l6 = $t53;
$t54 = __loadI32($l5 + 228);
$l3 = $t54;
$t55 = __loadI32($l5 + 224);
$l4 = $t55;
} while (false);
__storeI32($l0, $l4);
__storeI32($l0 + 4, $l3);
__storeI64($l0 + 8, $l6);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 368) & 0xFFFFFFFF;
}
}
