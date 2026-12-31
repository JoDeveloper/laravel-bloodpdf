<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F680 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 176, 0);
__storeI64($l3 + 168, 7);
__storeI32($l3 + 164, 0);
__storeI32($l3 + 160, 272572);
do {
do {
$t0 = F165::run($l1, ($l3 + 160) & 0xFFFFFFFF);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI64($l3 + 280, 0);
__storeI64($l3 + 272, 3);
__storeI32($l3 + 268, 0);
__storeI32($l3 + 264, 265999);
F316::run(($l3 + 264) & 0xFFFFFFFF, $l2);
$t2 = __loadI64($l3 + 272);
$l4 = $t2;
do {
do {
$t3 = __loadI64($l3 + 280);
$l5 = $t3;
$t4 = ($l5 < 1);
if ($t4) { break 1; }
$t5 = !__ltu64($l4, $l5);
if ($t5) { break 1; }
$t6 = __loadI32($l3 + 264);
__storeI328((($t6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), 95);
$l4 = __add64($l4, 1);
break 2;
} while (false);
__storeI64($l3 + 328, $l5);
__storeI64($l3 + 320, $l4);
$t7 = __loadI64($l3 + 264);
__storeI64($l3 + 312, $t7);
F301::run($l3, (($l3 + 312) & 0xFFFFFFFF), 272672, 1, 3305467001);
$t8 = __loadI64($l3 + 16);
__storeI64($l3 + 280, $t8);
$t9 = __loadI64($l3);
__storeI64($l3 + 264, $t9);
$t10 = __loadI64($l3 + 8);
$l4 = $t10;
} while (false);
__storeI64($l3 + 272, $l4);
F300::run($l1, ($l3 + 264) & 0xFFFFFFFF);
$t11 = __loadI64($l3 + 280);
$l4 = $t11;
$t12 = __loadI64($l3 + 272);
$l5 = $t12;
$t13 = __loadI32($l3 + 268);
$l1 = $t13;
$t14 = __loadI32($l3 + 264);
$l6 = $t14;
break 2;
} while (false);
__storeI64($l3 + 152, 0);
__storeI64($l3 + 144, 8);
__storeI32($l3 + 140, 0);
__storeI32($l3 + 136, 272571);
do {
do {
$t15 = F210::run($l1, ($l3 + 136) & 0xFFFFFFFF);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
F687::run(($l3 + 240) & 0xFFFFFFFF, $l1, 46);
__storeI64($l3 + 232, 0);
__storeI64($l3 + 224, 0);
__storeI64($l3 + 216, 0);
__storeI64($l3 + 208, 0);
$l7 = (($l3 + 288) & 0xFFFFFFFF);
$t17 = __loadI64($l3 + 248);
$l8 = $t17;
$t18 = __loadI32($l3 + 240);
$l6 = $t18;
$l1 = $l6;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l8 === $l4);
if ($t19) { break 3; }
do {
$t20 = ($l4 === 0);
if ($t20) { break 1; }
F88::run(($l3 + 208) & 0xFFFFFFFF, 46);
} while (false);
__storeI64($l3 + 128, 0);
__storeI64($l3 + 120, 7);
__storeI32($l3 + 116, 0);
__storeI32($l3 + 112, 272572);
do {
do {
$t21 = F165::run($l1, ($l3 + 112) & 0xFFFFFFFF);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
__storeI64($l3 + 200, 0);
__storeI64($l3 + 192, 3);
__storeI32($l3 + 188, 0);
__storeI32($l3 + 184, 265999);
F316::run(($l3 + 184) & 0xFFFFFFFF, $l2);
$t23 = __loadI64($l3 + 192);
$l5 = $t23;
do {
do {
$t24 = __loadI64($l3 + 200);
$l9 = $t24;
$t25 = ($l9 < 1);
if ($t25) { break 1; }
$t26 = !__ltu64($l5, $l9);
if ($t26) { break 1; }
$t27 = __loadI32($l3 + 184);
__storeI328((($t27 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF), 95);
$l5 = __add64($l5, 1);
break 2;
} while (false);
__storeI64($l3 + 304, $l9);
__storeI64($l3 + 296, $l5);
$t28 = __loadI64($l3 + 184);
__storeI64($l3 + 288, $t28);
F301::run(($l3 + 64) & 0xFFFFFFFF, $l7, 272672, 1, 3305467001);
$t29 = __loadI64($l3 + 80);
__storeI64($l3 + 200, $t29);
$t30 = __loadI64($l3 + 64);
__storeI64($l3 + 184, $t30);
$t31 = __loadI64($l3 + 72);
$l5 = $t31;
} while (false);
__storeI64($l3 + 192, $l5);
F300::run($l1, ($l3 + 184) & 0xFFFFFFFF);
F89::run(($l3 + 208) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$t32 = __loadI64($l3 + 200);
$t33 = ($t32 < 1);
if ($t33) { break 2; }
F61::run(($l3 + 184) & 0xFFFFFFFF);
break 2;
} while (false);
F89::run(($l3 + 208) & 0xFFFFFFFF, $l1);
} while (false);
$l4 = __add64($l4, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t34 = __loadI64($l1 + 16);
$l4 = $t34;
__storeI64($l3 + 104, $l4);
$t35 = __loadI64($l1 + 8);
__storeI64($l3 + 96, $t35);
$t36 = __loadI64($l1);
__storeI64($l3 + 88, $t36);
do {
do {
$t37 = ($l4 > 0);
if ($t37) { break 1; }
$t38 = ($l4 !== -5764607523034234880);
if ($t38) { break 2; }
} while (false);
F179::run(($l3 + 88) & 0xFFFFFFFF);
$t39 = __loadI64($l3 + 104);
$l4 = $t39;
} while (false);
$t40 = __loadI64($l3 + 96);
$l5 = $t40;
$t41 = __loadI32($l3 + 92);
$l1 = $t41;
$t42 = __loadI32($l3 + 88);
$l6 = $t42;
break 2;
} while (false);
$t43 = __loadI64($l3 + 256);
F69::run($l6, $l8, $t43);
F120::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$t44 = __loadI32($l3 + 48);
$t45 = __loadI64($l3 + 56);
F598::run(($l3 + 24) & 0xFFFFFFFF, $t44, $t45);
$t46 = __loadI64($l3 + 40);
$l4 = $t46;
$t47 = __loadI64($l3 + 32);
$l5 = $t47;
$t48 = __loadI32($l3 + 28);
$l1 = $t48;
$t49 = __loadI32($l3 + 24);
$l6 = $t49;
F118::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, $l6);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l5);
__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 336) & 0xFFFFFFFF;
}
}
