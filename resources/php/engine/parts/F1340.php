<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1340 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 192, 0);
__storeI64($l3 + 184, 4);
__storeI32($l3 + 180, 0);
__storeI32($l3 + 176, 269604);
F1005::run(($l3 + 304) & 0xFFFFFFFF, $l1, $l2, ($l3 + 176) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t0 = __loadI328U($l3 + 304);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 312);
__storeI64($l3 + 280, $t2);
$t3 = __loadI64($l3 + 320);
__storeI64($l3 + 288, $t3);
$t4 = __loadI64($l3 + 328);
$l4 = $t4;
__storeI64($l3 + 296, $l4);
__storeI64($l3 + 71, $l4);
$t5 = __loadI64($l3 + 273);
__storeI64($l3 + 48, $t5);
$t6 = __loadI64($l3 + 281);
__storeI64($l3 + 56, $t6);
$t7 = __loadI64($l3 + 289);
__storeI64($l3 + 64, $t7);
break 2;
} while (false);
__storeI64($l3 + 168, 0);
__storeI64($l3 + 160, 10);
__storeI32($l3 + 156, 0);
__storeI32($l3 + 152, 269598);
F1005::run(($l3 + 272) & 0xFFFFFFFF, $l1, $l2, ($l3 + 152) & 0xFFFFFFFF);
$t8 = __loadI64($l3 + 273);
__storeI64($l3 + 48, $t8);
$t9 = __loadI64($l3 + 281);
__storeI64($l3 + 56, $t9);
$t10 = __loadI64($l3 + 289);
__storeI64($l3 + 64, $t10);
$t11 = __loadI64($l3 + 296);
__storeI64($l3 + 71, $t11);
$t12 = __loadI328U($l3 + 272);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
} while (false);
$t14 = __loadI64($l3 + 71);
__storeI64($l3 + 264, $t14);
$t15 = __loadI64($l3 + 63);
__storeI64($l3 + 256, $t15);
$t16 = __loadI64($l3 + 55);
__storeI64($l3 + 248, $t16);
F59::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF);
$t17 = __loadI64($l3 + 40);
$l4 = $t17;
$t18 = __loadI64($l3 + 32);
$l5 = $t18;
$t19 = __loadI32($l3 + 28);
$l1 = $t19;
$t20 = __loadI32($l3 + 24);
$l2 = $t20;
$t21 = __loadI64($l3 + 264);
$t22 = ($t21 >= 1);
if ($t22) { break 2; }
break 3;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F61::run(($l3 + 248) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 240, $l4);
__storeI64($l3 + 232, $l5);
__storeI32($l3 + 228, $l1);
__storeI32($l3 + 224, $l2);
__storeI64($l3 + 144, 0);
__storeI64($l3 + 136, 1);
__storeI32($l3 + 132, 0);
__storeI32($l3 + 128, 302862);
do {
do {
do {
do {
$t23 = F165::run(($l3 + 224) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
$l6 = __shru64($l4, 56);
$l1 = (int)(($l4 < -6917529027641081856));
$t25 = !__ltu64(1, (($l1) ? ($l6 & 30) : $l5));
if ($t25) { break 2; }
__storeI32($l3 + 108, 0);
__storeI64($l3 + 120, (($l4 === 0)) ? 0 : -5764607523034234880);
$l4 = ($l1) ? ($l6 & 31) : $l5;
__storeI64($l3 + 112, $l4);
__storeI32($l3 + 104, ($l1) ? (($l3 + 224) & 0xFFFFFFFF) : $l2);
F308::run($l3, ($l3 + 104) & 0xFFFFFFFF, 1, $l4, 0, 97456899);
$t26 = __loadI64($l3);
$l5 = $t26;
__storeI64($l3 + 200, $l5);
$t27 = __loadI64($l3 + 16);
$l4 = $t27;
__storeI64($l3 + 216, $l4);
$t28 = __loadI64($l3 + 8);
$l6 = $t28;
__storeI64($l3 + 208, $l6);
__storeI64($l3 + 96, $l4);
__storeI64($l3 + 80, $l5);
__storeI64($l3 + 88, $l6);
do {
do {
$t29 = ($l4 > 0);
if ($t29) { break 1; }
$t30 = ($l4 !== -5764607523034234880);
if ($t30) { break 2; }
} while (false);
F179::run(($l3 + 80) & 0xFFFFFFFF);
} while (false);
do {
$t31 = ($l4 < 1);
if ($t31) { break 1; }
F61::run(($l3 + 200) & 0xFFFFFFFF);
} while (false);
do {
$t32 = __loadI64($l3 + 240);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F61::run(($l3 + 224) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
$t34 = __loadI64($l3 + 80);
__storeI64($l0 + 8, $t34);
$t35 = __loadI64($l3 + 88);
__storeI64($l0 + 16, $t35);
$t36 = __loadI64($l3 + 96);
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
F61::run(($l3 + 224) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
}
}
