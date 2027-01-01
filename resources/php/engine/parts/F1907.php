<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1907 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l4 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI32($l1 + 76);
$l5 = $t0;
$l6 = ($l4 + 160) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = __loadI328U($l1 + 91);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
F20::run(($l4 + 32) & 0xFFFFFFFF, $l2, 0, $l3, 0);
$t3 = __loadI64($l4 + 40);
$t4 = (((int)(($t3 === 0))) === 0);
if ($t4) { break 4; }
$t5 = __loadI64($l4 + 32);
$l7 = $t5;
$t6 = __loadI6432U($l1 + 80);
$l8 = __add64($l7, $t6);
$t7 = __ltu64($l8, $l7);
if ($t7) { break 5; }
$l7 = __add64($l8, 64);
$t8 = __ltu64($l7, $l8);
if ($t8) { break 6; }
$t9 = __loadI32($l1);
$t10 = __loadI64($l1 + 8);
$l8 = $t10;
F262::run(($l4 + 48) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $t9, $l8, $l7);
$l9 = ($l4 + 56) & 0xFFFFFFFF;
$t11 = __loadI328U($l4 + 48);
$t12 = $t11;
if ($t12) { break 3; }
$t13 = __loadI64($l9 + 16);
__storeI64($l6 + 16, $t13);
$t14 = __loadI64($l9 + 8);
__storeI64($l6 + 8, $t14);
$t15 = __loadI64($l9);
__storeI64($l6, $t15);
break 2;
} while (false);
$t16 = __loadI64($l1 + 16);
__storeI64($l6 + 16, $t16);
$t17 = __loadI64($l1 + 8);
__storeI64($l6 + 8, $t17);
$t18 = __loadI64($l1);
__storeI64($l6, $t18);
F287::run($l6);
} while (false);
$t19 = __loadI64($l4 + 176);
$l10 = $t19;
$t20 = __loadI64($l4 + 168);
$l11 = $t20;
$t21 = __loadI32($l4 + 160);
$l12 = $t21;
$t22 = __loadI328U($l1 + 94);
$t23 = ($t22 > 9);
if ($t23) { break 5; }
$t24 = __loadI32($l4 + 164);
$l1 = $t24;
break 6;
} while (false);
$t25 = __loadI64($l9 + 16);
__storeI64($l4 + 200, $t25);
$t26 = __loadI64($l9 + 8);
__storeI64($l4 + 192, $t26);
$t27 = __loadI64($l9);
__storeI64($l4 + 184, $t27);
F64::run(($l4 + 184) & 0xFFFFFFFF);
__storeI328($l0, 0);
break 6;
} while (false);
F45::run(549303976, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(549303976, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(549303976, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = __loadI6432U($l1 + 80);
$l13 = $t28;
$l14 = __mul64($l3, $l5);
$l15 = __add64($l14, 1);
F20::run(($l4 + 16) & 0xFFFFFFFF, $l13, 0, $l15, 0);
do {
$t29 = __loadI64($l4 + 24);
$t30 = (((int)(($t29 === 0))) === 0);
if ($t30) { break 1; }
do {
$t31 = __loadI64($l4 + 16);
$t32 = !__ltu64($l11, $t31);
if ($t32) { break 1; }
do {
$t33 = ($l10 === 0);
if ($t33) { break 1; }
F85::run($l12);
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
F97::run(($l4 + 128) & 0xFFFFFFFF, __mul64($l14, $l13));
do {
do {
$t34 = $l5;
if ($t34) { break 1; }
$l8 = 0;
__storeI64($l4 + 104, 0);
$l1 = 0;
$l16 = 0;
break 2;
} while (false);
$t35 = F270::run($l14, 1, 1098607953);
$l8 = $t35;
$t36 = F270::run($l14, 1, 1098607953);
$l7 = $t36;
__storeI32($l4 + 108, 0);
$l1 = ($l8 & 0xFFFFFFFF);
$l16 = ($l7 & 0xFFFFFFFF);
$l8 = $l14;
} while (false);
__storeI64($l4 + 120, $l14);
__storeI64($l4 + 112, $l14);
__storeI32($l4 + 104, $l16);
$l17 = (($l11 === 0)) ? 1298368 : $l12;
$l18 = ((__mul32($l5, (($l3 & 0xFFFFFFFF)))) + 1) & 0xFFFFFFFF;
$l5 = 0;
$l6 = $l12;
$l19 = 1;
$l20 = $l14;
$l21 = $l8;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t37 = ($l13 === $l7);
if ($t37) { break 1; }
$t38 = __loadI328U($l6);
F1207::run(($l4 + 48) & 0xFFFFFFFF, $t38, $l17, $l11, $l19, (($l8 === 0)) ? 1298368 : $l1, $l8, (int)(($l7 !== 0)), $l14, $l3, ($l4 + 104) & 0xFFFFFFFF);
$t39 = __loadI328U($l4 + 48);
$t40 = ($t39 === 0);
if ($t40) { break 2; }
$t41 = __loadI64($l4 + 72);
__storeI64($l4 + 96, $t41);
$t42 = __loadI64($l4 + 64);
__storeI64($l4 + 88, $t42);
$t43 = __loadI64($l4 + 56);
__storeI64($l4 + 80, $t43);
F64::run(($l4 + 80) & 0xFFFFFFFF);
do {
$t44 = __loadI64($l4 + 120);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI6432U($l4 + 104);
F85::run($t46);
} while (false);
do {
$t47 = ($l21 === 0);
if ($t47) { break 1; }
F85::run($l1);
} while (false);
do {
$t48 = __loadI64($l4 + 144);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$t50 = __loadI6432U($l4 + 128);
F85::run($t50);
} while (false);
do {
$t51 = ($l10 === 0);
if ($t51) { break 1; }
F85::run($l12);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
do {
$t52 = ($l20 === 0);
if ($t52) { break 1; }
F85::run($l16);
} while (false);
do {
$t53 = ($l21 === 0);
if ($t53) { break 1; }
F85::run($l1);
} while (false);
do {
$t54 = ($l10 === 0);
if ($t54) { break 1; }
F85::run($l12);
} while (false);
$t55 = __loadI64($l4 + 144);
$l10 = $t55;
$t56 = __loadI64($l4 + 136);
$l11 = $t56;
$t57 = __loadI32($l4 + 132);
$l1 = $t57;
$t58 = __loadI32($l4 + 128);
$l12 = $t58;
break 4;
} while (false);
$t59 = __loadI32($l4 + 104);
$l9 = $t59;
$t60 = __loadI64($l4 + 112);
$l22 = $t60;
F1205::run(($l4 + 128) & 0xFFFFFFFF, (($l22 === 0)) ? 1298368 : $l9, $l22);
__storeI64($l4 + 112, $l8);
__storeI32($l4 + 104, $l1);
$t61 = __loadI64($l4 + 120);
$l23 = $t61;
__storeI64($l4 + 120, $l21);
$t62 = __loadI32($l4 + 108);
$l24 = $t62;
__storeI32($l4 + 108, $l5);
$l6 = ($l6 + $l18) & 0xFFFFFFFF;
$l19 = __add64($l19, $l15);
$l7 = __add64($l7, 1);
$l16 = $l1;
$l20 = $l21;
$l1 = $l9;
$l5 = $l24;
$l8 = $l22;
$l21 = $l23;
continue 1;
}
} while (false);
F45::run(549303976, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F20::run($l4, $l2, 0, $l3, 0);
$t63 = __loadI64($l4 + 8);
$t64 = (((int)(($t63 === 0))) === 0);
if ($t64) { break 2; }
do {
$t65 = __loadI64($l4);
$t66 = !__ltu64($l11, $t65);
if ($t66) { break 1; }
do {
$t67 = ($l10 === 0);
if ($t67) { break 1; }
F85::run($l12);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l0 + 24, $l10);
__storeI64($l0 + 16, $l11);
__storeI32($l0 + 12, $l1);
__storeI32($l0 + 8, $l12);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 208) & 0xFFFFFFFF;
return;
} while (false);
F45::run(549303976, 130);
throw new \RuntimeException('wasm trap: unreachable');
}
}
