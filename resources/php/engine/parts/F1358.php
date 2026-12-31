<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1358 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
__storeI64($l4 + 268, 0);
__storeI32($l4 + 264, 309776);
__storeI64($l4 + 276, 0);
__storeI32($l4 + 284, 0);
F303::run(($l4 + 48) & 0xFFFFFFFF, $l3);
$t1 = __loadI64($l4 + 64);
$l5 = $t1;
__storeI64($l4 + 232, $l5);
$t2 = __loadI64($l4 + 56);
__storeI64($l4 + 224, $t2);
$t3 = __loadI64($l4 + 48);
__storeI64($l4 + 216, $t3);
F300::run(($l4 + 216) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF);
do {
$t4 = ($l5 < 1);
if ($t4) { break 1; }
F61::run(($l4 + 216) & 0xFFFFFFFF);
} while (false);
$t5 = __loadI64($l4 + 272);
$l5 = $t5;
$t6 = __loadI64($l4 + 280);
$l6 = $t6;
$t7 = ($l6 < 1);
if ($t7) { break 2; }
$t8 = !__ltu64($l5, $l6);
if ($t8) { break 2; }
$t9 = __loadI32($l4 + 264);
__storeI328((($t9 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l5 = __add64($l5, 1);
break 3;
} while (false);
__storeI64($l4 + 244, 0);
__storeI32($l4 + 240, 309776);
__storeI64($l4 + 252, 0);
__storeI32($l4 + 260, 0);
F303::run(($l4 + 120) & 0xFFFFFFFF, $l2);
$t10 = __loadI64($l4 + 136);
$l5 = $t10;
__storeI64($l4 + 184, $l5);
$t11 = __loadI64($l4 + 128);
__storeI64($l4 + 176, $t11);
$t12 = __loadI64($l4 + 120);
__storeI64($l4 + 168, $t12);
F300::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
do {
$t13 = ($l5 < 1);
if ($t13) { break 1; }
F61::run(($l4 + 168) & 0xFFFFFFFF);
} while (false);
$t14 = __loadI64($l4 + 248);
$l5 = $t14;
do {
do {
$t15 = __loadI64($l4 + 256);
$l6 = $t15;
$t16 = ($l6 < 1);
if ($t16) { break 1; }
$t17 = !__ltu64($l5, $l6);
if ($t17) { break 1; }
$t18 = __loadI32($l4 + 240);
__storeI328((($t18 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l5 = __add64($l5, 1);
break 2;
} while (false);
__storeI64($l4 + 328, $l6);
__storeI64($l4 + 320, $l5);
$t19 = __loadI64($l4 + 240);
__storeI64($l4 + 312, $t19);
F301::run(($l4 + 96) & 0xFFFFFFFF, (($l4 + 312) & 0xFFFFFFFF), 306681, 1, 1122630775);
$t20 = __loadI64($l4 + 112);
__storeI64($l4 + 256, $t20);
$t21 = __loadI64($l4 + 96);
__storeI64($l4 + 240, $t21);
$t22 = __loadI64($l4 + 104);
$l5 = $t22;
} while (false);
__storeI64($l4 + 248, $l5);
F303::run(($l4 + 72) & 0xFFFFFFFF, $l3);
$t23 = __loadI64($l4 + 88);
$l5 = $t23;
__storeI64($l4 + 160, $l5);
$t24 = __loadI64($l4 + 80);
__storeI64($l4 + 152, $t24);
$t25 = __loadI64($l4 + 72);
__storeI64($l4 + 144, $t25);
F300::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF);
do {
$t26 = ($l5 < 1);
if ($t26) { break 1; }
F61::run(($l4 + 144) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 240) & 0xFFFFFFFF;
$t27 = __loadI64($l4 + 256);
$l5 = $t27;
$t28 = __loadI64($l4 + 248);
$l6 = $t28;
$t29 = __loadI32($l4 + 244);
$l7 = $t29;
break 3;
} while (false);
__storeI64($l4 + 304, $l6);
__storeI64($l4 + 296, $l5);
$t30 = __loadI64($l4 + 264);
__storeI64($l4 + 288, $t30);
F301::run(($l4 + 24) & 0xFFFFFFFF, (($l4 + 288) & 0xFFFFFFFF), 306681, 1, 1122630775);
$t31 = __loadI64($l4 + 40);
__storeI64($l4 + 280, $t31);
$t32 = __loadI64($l4 + 24);
__storeI64($l4 + 264, $t32);
$t33 = __loadI64($l4 + 32);
$l5 = $t33;
} while (false);
__storeI64($l4 + 272, $l5);
F303::run($l4, $l2);
$t34 = __loadI64($l4 + 16);
$l5 = $t34;
__storeI64($l4 + 208, $l5);
$t35 = __loadI64($l4 + 8);
__storeI64($l4 + 200, $t35);
$t36 = __loadI64($l4);
__storeI64($l4 + 192, $t36);
F300::run(($l4 + 192) & 0xFFFFFFFF, ($l4 + 264) & 0xFFFFFFFF);
do {
$t37 = ($l5 < 1);
if ($t37) { break 1; }
F61::run(($l4 + 192) & 0xFFFFFFFF);
} while (false);
$l1 = ($l4 + 264) & 0xFFFFFFFF;
$t38 = __loadI64($l4 + 280);
$l5 = $t38;
$t39 = __loadI64($l4 + 272);
$l6 = $t39;
$t40 = __loadI32($l4 + 268);
$l7 = $t40;
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, $l7);
$t41 = __loadI32($l1);
__storeI32($l0, $t41);
$__bloodpdfEngineG0 = ($l4 + 336) & 0xFFFFFFFF;
}
}
