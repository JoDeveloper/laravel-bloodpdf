<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1101 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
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
$l8 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l1 + 56);
$l9 = $t0;
$l10 = __add64($l9, 1);
$t1 = ($l10 === 0);
if ($t1) { break 1; }
F78::run(($l8 + 136) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 530885963);
__storeI64($l8 + 240, 0);
__storeI32($l8 + 236, 0);
$t2 = __loadI64($l8 + 152);
__storeI64($l8 + 248, $t2);
$t3 = __loadI64($l8 + 136);
__storeI6432($l8 + 232, $t3);
do {
do {
$t4 = $l7 & 1;
if ($t4) { break 1; }
$l11 = 0;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l9 === $l11);
if ($t5) { break 3; }
$t6 = ($l4 === $l11);
if ($t6) { break 8; }
$t7 = __loadF64($l7);
F894::run(($l8 + 232) & 0xFFFFFFFF, $t7);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
$l11 = 0;
$l7 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l9 === $l11);
if ($t8) { break 2; }
$t9 = ($l4 === $l11);
if ($t9) { break 5; }
$t10 = ($l6 === $l11);
if ($t10) { break 6; }
$t11 = __loadF64($l7);
$t12 = __loadF64($l5);
F894::run(($l8 + 232) & 0xFFFFFFFF, $t11 + $t12);
$l11 = __add64($l11, 1);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t13 = ($l9 === 0);
if ($t13) { break 9; }
$l11 = __add64($l9, -1);
$t14 = !__ltu64($l11, $l4);
if ($t14) { break 5; }
$t15 = __loadF64((($l3 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t15;
break 10;
} while (false);
$t16 = ($l9 === 0);
if ($t16) { break 8; }
$l11 = __add64($l9, -1);
$t17 = !__ltu64($l11, $l4);
if ($t17) { break 6; }
$t18 = !__ltu64($l11, $l6);
if ($t18) { break 7; }
$l7 = ((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t19 = __loadF64((($l3 + $l7) & 0xFFFFFFFF));
$t20 = __loadF64((($l5 + $l7) & 0xFFFFFFFF));
$l12 = $t19 + $t20;
break 9;
} while (false);
F45::run(265442981, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 0.0;
} while (false);
F894::run(($l8 + 232) & 0xFFFFFFFF, $l12);
$l7 = 0;
$l11 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
do {
$t21 = ($l9 === 0);
if ($t21) { break 1; }
F78::run(($l8 + 112) & 0xFFFFFFFF, 0, 0, 0, 24, $l9, 0, 530885963);
$t22 = __loadI64($l8 + 128);
$l13 = $t22;
$t23 = __loadI32($l8 + 112);
$l14 = $t23;
F78::run(($l8 + 88) & 0xFFFFFFFF, 0, 0, 0, 24, $l9, 0, 530885963);
$t24 = __loadI32($l8 + 88);
$l15 = $t24;
$t25 = __loadI64($l8 + 104);
$l16 = $t25;
} while (false);
F20::run(($l8 + 48) & 0xFFFFFFFF, $l2, 0, $l9, 0);
F20::run(($l8 + 64) & 0xFFFFFFFF, __add64($l2, 1), 0, $l9, 0);
$t26 = __loadI64($l8 + 56);
$l17 = (int)(($t26 !== 0));
$t27 = __loadI64($l8 + 48);
$l6 = $t27;
$l18 = __mul32((($l6 & 0xFFFFFFFF)), 24);
$l19 = ($l2 & 0xFFFFFFFF);
$l20 = ($l9 & 0xFFFFFFFF);
$l21 = __mul32((__mul32((($l19 + 1) & 0xFFFFFFFF), $l20)), 24);
$t28 = __loadI64($l8 + 72);
$l22 = (int)(($t28 !== 0));
$t29 = __loadI64($l8 + 64);
$l23 = $t29;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l9 === $l11);
if ($t30) { break 2; }
$t31 = $l17;
if ($t31) { break 3; }
$t32 = __loadI64($l1 + 8);
$l4 = $t32;
$t33 = !__ltu64((__add64($l6, $l11)), $l4);
if ($t33) { break 4; }
$t34 = __loadI32($l1);
$l3 = $t34;
F1839::run(($l8 + 208) & 0xFFFFFFFF, ((($l3 + $l18) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF);
$l5 = ($l14 + $l7) & 0xFFFFFFFF;
$t35 = __loadI64($l8 + 224);
__storeI64($l5 + 16, $t35);
$t36 = __loadI64($l8 + 216);
__storeI64($l5 + 8, $t36);
$t37 = __loadI64($l8 + 208);
__storeI64($l5, $t37);
$t38 = $l22;
if ($t38) { break 5; }
$t39 = !__ltu64((__add64($l23, $l11)), $l4);
if ($t39) { break 6; }
F1839::run(($l8 + 184) & 0xFFFFFFFF, ((($l3 + $l21) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF);
$l5 = ($l15 + $l7) & 0xFFFFFFFF;
$t40 = __loadI64($l8 + 200);
__storeI64($l5 + 16, $t40);
$t41 = __loadI64($l8 + 192);
__storeI64($l5 + 8, $t41);
$t42 = __loadI64($l8 + 184);
__storeI64($l5, $t42);
$l11 = __add64($l11, 1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = 0;
$l11 = 0;
F78::run(($l8 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, $l10, 0, 530885963);
F20::run($l8, $l2, 0, $l10, 0);
$l4 = __add64($l9, 1);
$t43 = __loadI64($l8 + 8);
$l17 = (int)(($t43 !== 0));
$l18 = __mul32((__mul32((($l20 + 1) & 0xFFFFFFFF), $l19)), 24);
$t44 = __loadI64($l8);
$l6 = $t44;
$t45 = __loadI32($l8 + 24);
$l3 = $t45;
$t46 = __loadI64($l8 + 40);
$l23 = $t46;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l4 === $l11);
if ($t47) { break 2; }
$t48 = $l17;
if ($t48) { break 7; }
$t49 = __loadI64($l1 + 32);
$t50 = !__ltu64((__add64($l6, $l11)), $t49);
if ($t50) { break 8; }
$t51 = __loadI32($l1 + 24);
F1839::run(($l8 + 160) & 0xFFFFFFFF, ((($t51 + $l18) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF);
$l5 = ($l3 + $l7) & 0xFFFFFFFF;
$t52 = __loadI64($l8 + 176);
__storeI64($l5 + 16, $t52);
$t53 = __loadI64($l8 + 168);
__storeI64($l5 + 8, $t53);
$t54 = __loadI64($l8 + 160);
__storeI64($l5, $t54);
$l11 = __add64($l11, 1);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t55 = __loadI64($l8 + 248);
__storeI64($l0 + 16, $t55);
$t56 = __loadI64($l8 + 240);
__storeI64($l0 + 8, $t56);
$t57 = __loadI64($l8 + 232);
__storeI64($l0, $t57);
__storeI32($l0 + 96, 0);
__storeI64($l0 + 88, $l23);
__storeI64($l0 + 80, $l10);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l3);
__storeI64($l0 + 64, $l16);
__storeI64($l0 + 56, $l9);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l15);
__storeI64($l0 + 40, $l13);
__storeI64($l0 + 32, $l9);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l14);
$__bloodpdfEngineG0 = ($l8 + 256) & 0xFFFFFFFF;
return;
} while (false);
F45::run(265442981, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(265442981, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(265442981, 114);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(265442981, 109);
throw new \RuntimeException('wasm trap: unreachable');
}
}
