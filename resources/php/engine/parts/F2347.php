<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2347 {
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
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F548::run($l4, $l0, $l1);
$l5 = ($l3 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l4);
$l6 = $t0;
$t1 = (($l6 & 255) !== 1);
if ($t1) { break 1; }
do {
$l6 = __shru64($l6, 32);
$t2 = __loadI64($l0 + 192);
$l7 = $t2;
$t3 = __ltu64($l6, $l7);
if ($t3) { break 1; }
F48::run(1179602771, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = __loadI32($l0 + 184);
$l1 = $t4;
$l8 = ($l6 & 0xFFFFFFFF);
$t5 = __loadI32((($l1 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t6 = ($t5 === $l5);
if ($t6) { break 3; }
$t7 = __loadI64($l0 + 168);
$l9 = $t7;
$t8 = !__ltu64($l6, $l9);
if ($t8) { break 2; }
$t9 = __loadI32($l0 + 160);
$l10 = $t9;
$t10 = __loadI32($l0 + 216);
$l11 = $t10;
do {
$t11 = __loadI64($l0 + 176);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l9);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l10);
F530::run(($l4 + 88) & 0xFFFFFFFF, $l9, $l9, 2359205543);
$t13 = __loadI32($l4 + 88);
$l10 = $t13;
$t14 = __loadI64($l4 + 96);
$l6 = $t14;
$t15 = __loadI64($l4 + 104);
__storeI64($l0 + 176, $t15);
__storeI64($l0 + 168, $l6);
__storeI32($l0 + 164, 0);
__storeI32($l0 + 160, $l10);
} while (false);
$l12 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l10 + $l12) & 0xFFFFFFFF), $l11);
do {
$t16 = __loadI64($l0 + 200);
$t17 = ($t16 !== 0);
if ($t17) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l7);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l1);
F530::run(($l4 + 88) & 0xFFFFFFFF, $l7, $l7, 2359205543);
$t18 = __loadI32($l4 + 88);
$l1 = $t18;
$t19 = __loadI64($l4 + 96);
$l6 = $t19;
$t20 = __loadI64($l4 + 104);
__storeI64($l0 + 200, $t20);
__storeI64($l0 + 192, $l6);
__storeI32($l0 + 188, 0);
__storeI32($l0 + 184, $l1);
} while (false);
$l8 = ($l0 + 208) & 0xFFFFFFFF;
__storeI32((($l1 + $l12) & 0xFFFFFFFF), $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l3 === 0);
if ($t21) { break 5; }
$t22 = __loadI64($l2 + 16);
$l6 = $t22;
__storeI64($l4 + 56, $l6);
$t23 = __loadI64($l2 + 8);
__storeI64($l4 + 48, $t23);
$t24 = __loadI64($l2);
__storeI64($l4 + 40, $t24);
do {
do {
$t25 = ($l6 > 0);
if ($t25) { break 1; }
$t26 = ($l6 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run(($l4 + 40) & 0xFFFFFFFF);
} while (false);
$t27 = F74::run($l8, 24, 2359205543);
$l5 = $t27;
$t28 = __loadI64($l4 + 56);
__storeI64($l5 + 16, $t28);
$t29 = __loadI64($l4 + 48);
__storeI64($l5 + 8, $t29);
$t30 = __loadI64($l4 + 40);
__storeI64($l5, $t30);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t31 = __loadI64($l0 + 168);
$l7 = $t31;
$t32 = __loadI64($l0 + 216);
$l6 = $t32;
$t33 = F74::run(($l0 + 160) & 0xFFFFFFFF, 4, 2359205543);
__storeI6432($t33, $l6);
$t34 = F74::run(($l0 + 184) & 0xFFFFFFFF, 4, 2359205543);
__storeI32($t34, $l5);
$l8 = ($l0 + 208) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l3 === 0);
if ($t35) { break 2; }
$t36 = __loadI64($l2 + 16);
$l6 = $t36;
__storeI64($l4 + 32, $l6);
$t37 = __loadI64($l2 + 8);
__storeI64($l4 + 24, $t37);
$t38 = __loadI64($l2);
__storeI64($l4 + 16, $t38);
do {
do {
$t39 = ($l6 > 0);
if ($t39) { break 1; }
$t40 = ($l6 !== -5764607523034234880);
if ($t40) { break 2; }
} while (false);
F73::run(($l4 + 16) & 0xFFFFFFFF);
} while (false);
$t41 = F74::run($l8, 24, 2359205543);
$l5 = $t41;
$t42 = __loadI64($l4 + 32);
__storeI64($l5 + 16, $t42);
$t43 = __loadI64($l4 + 24);
__storeI64($l5 + 8, $t43);
$t44 = __loadI64($l4 + 16);
__storeI64($l5, $t44);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F294::run($l0, $l1, ($l7 & 0xFFFFFFFF));
break 3;
} while (false);
F48::run(1179602771, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = __loadI64($l0 + 168);
$t46 = !__ltu64($l6, $t45);
if ($t46) { break 2; }
$t47 = __loadI32($l0 + 160);
$t48 = __loadI32((($t47 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t48;
$l8 = __mul32($l5, 24);
$l6 = $l5;
$t49 = __loadI64($l0 + 224);
$l13 = $t49;
$t50 = __loadI64($l0 + 216);
$l9 = $t50;
$t51 = __loadI32($l0 + 208);
$l1 = $t51;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l3 === 0);
if ($t52) { break 2; }
$t53 = __loadI64($l2 + 16);
$l7 = $t53;
__storeI64($l4 + 80, $l7);
$t54 = __loadI64($l2 + 8);
__storeI64($l4 + 72, $t54);
$t55 = __loadI64($l2);
__storeI64($l4 + 64, $t55);
do {
do {
$t56 = ($l7 > 0);
if ($t56) { break 1; }
$t57 = ($l7 !== -5764607523034234880);
if ($t57) { break 2; }
} while (false);
F73::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
$t58 = !__ltu64($l6, $l9);
if ($t58) { break 4; }
do {
$t59 = ($l13 !== 0);
if ($t59) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, $l9);
__storeI32($l4 + 92, 0);
__storeI32($l4 + 88, $l1);
F1276::run(($l4 + 88) & 0xFFFFFFFF, $l9, $l9, 2359205543);
$t60 = __loadI32($l4 + 88);
$l1 = $t60;
$t61 = __loadI64($l4 + 96);
$l9 = $t61;
$t62 = __loadI64($l4 + 104);
$l13 = $t62;
__storeI64($l0 + 224, $l13);
__storeI64($l0 + 216, $l9);
__storeI32($l0 + 212, 0);
__storeI32($l0 + 208, $l1);
} while (false);
do {
$l5 = ($l1 + $l8) & 0xFFFFFFFF;
$t63 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run($l5);
} while (false);
$t65 = __loadI64($l4 + 80);
__storeI64($l5 + 16, $t65);
$t66 = __loadI64($l4 + 72);
__storeI64($l5 + 8, $t66);
$t67 = __loadI64($l4 + 64);
__storeI64($l5, $t67);
$l3 = __add64($l3, -1);
$l6 = __add64($l6, 1);
$l8 = ($l8 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1179602771, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1179602771, 32);
throw new \RuntimeException('wasm trap: unreachable');
}
}
