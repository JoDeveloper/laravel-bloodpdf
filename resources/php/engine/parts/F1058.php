<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1058 {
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
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F582::run(($l4 + 64) & 0xFFFFFFFF, $l0, $l1);
$l5 = ($l3 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l4 + 64);
$l6 = $t0;
$t1 = (($l6 & 255) !== 1);
if ($t1) { break 1; }
$l6 = __shru64($l6, 32);
$t2 = __loadI64($l0 + 288);
$l7 = $t2;
$t3 = __ltu64($l6, $l7);
if ($t3) { break 2; }
F41::run(1179602771, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = __loadI32($l0 + 256);
$l8 = $t4;
$t5 = __loadI64($l0 + 312);
$l6 = $t5;
$l9 = ($l6 & 0xFFFFFFFF);
$t6 = __loadI64($l0 + 264);
$l7 = $t6;
$l10 = ($l7 & 0xFFFFFFFF);
do {
$t7 = __loadI64($l0 + 272);
$l11 = $t7;
$t8 = __ltu64($l7, $l11);
if ($t8) { break 1; }
F68::run(($l4 + 48) & 0xFFFFFFFF, $l8, $l7, $l11, 4, 2359205543);
$t9 = __loadI32($l4 + 48);
$l8 = $t9;
$t10 = __loadI64($l4 + 56);
$l11 = $t10;
__storeI64($l0 + 256, 0);
__storeI64($l0 + 272, $l11);
__storeI32($l0 + 256, $l8);
} while (false);
__storeI64($l0 + 264, __add64($l7, 1));
__storeI32((($l8 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$t11 = __loadI32($l0 + 280);
$l8 = $t11;
do {
$t12 = __loadI64($l0 + 288);
$l7 = $t12;
$t13 = __loadI64($l0 + 296);
$l11 = $t13;
$t14 = __ltu64($l7, $l11);
if ($t14) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l8, $l7, $l11, 4, 2359205543);
$t15 = __loadI32($l4 + 32);
$l8 = $t15;
$t16 = __loadI64($l4 + 40);
$l11 = $t16;
__storeI64($l0 + 280, 0);
__storeI64($l0 + 296, $l11);
__storeI32($l0 + 280, $l8);
} while (false);
__storeI64($l0 + 288, __add64($l7, 1));
__storeI32((($l8 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
$l5 = __mul32($l9, 24);
$t17 = __loadI64($l0 + 320);
$l11 = $t17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l3 === 0);
if ($t18) { break 3; }
$t19 = __loadI64($l2 + 16);
$l7 = $t19;
__storeI64($l4 + 96, $l7);
$t20 = __loadI64($l2 + 8);
__storeI64($l4 + 88, $t20);
$t21 = __loadI64($l2);
__storeI64($l4 + 80, $t21);
do {
do {
$t22 = ($l7 > 0);
if ($t22) { break 1; }
$t23 = ($l7 !== -5764607523034234880);
if ($t23) { break 2; }
} while (false);
F179::run(($l4 + 80) & 0xFFFFFFFF);
} while (false);
$t24 = __loadI32($l0 + 304);
$l9 = $t24;
do {
$t25 = __ltu64($l6, $l11);
if ($t25) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l9, $l6, $l11, 24, 2359205543);
$t26 = __loadI32($l4 + 16);
$l9 = $t26;
$t27 = __loadI64($l4 + 24);
$l11 = $t27;
__storeI64($l0 + 304, 0);
__storeI64($l0 + 320, $l11);
__storeI32($l0 + 304, $l9);
} while (false);
$l9 = ($l9 + $l5) & 0xFFFFFFFF;
$t28 = __loadI64($l4 + 96);
__storeI64($l9 + 16, $t28);
$t29 = __loadI64($l4 + 88);
__storeI64($l9 + 8, $t29);
$t30 = __loadI64($l4 + 80);
__storeI64($l9, $t30);
$l6 = __add64($l6, 1);
__storeI64($l0 + 312, $l6);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t31 = __loadI32($l0 + 280);
$l1 = $t31;
$l9 = ($l6 & 0xFFFFFFFF);
$t32 = __loadI32((($l1 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t33 = ($t32 === $l5);
if ($t33) { break 3; }
$t34 = __loadI64($l0 + 264);
$l11 = $t34;
$t35 = !__ltu64($l6, $l11);
if ($t35) { break 2; }
$t36 = __loadI32($l0 + 256);
$l8 = $t36;
$t37 = __loadI64($l0 + 312);
$l6 = $t37;
$l10 = ($l6 & 0xFFFFFFFF);
do {
$t38 = __loadI64($l0 + 272);
$t39 = ($t38 !== 0);
if ($t39) { break 1; }
__storeI64($l4 + 176, 0);
__storeI64($l4 + 192, 0);
__storeI64($l4 + 184, $l11);
__storeI32($l4 + 176, $l8);
F169::run(($l4 + 176) & 0xFFFFFFFF, $l11, $l11, 2359205543);
$t40 = __loadI32($l4 + 176);
$l8 = $t40;
__storeI32($l0 + 256, $l8);
$t41 = __loadI64($l4 + 184);
__storeI64($l0 + 264, $t41);
$t42 = __loadI64($l4 + 192);
__storeI64($l0 + 272, $t42);
} while (false);
$l9 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l8 + $l9) & 0xFFFFFFFF), $l10);
do {
$t43 = __loadI64($l0 + 296);
$t44 = ($t43 !== 0);
if ($t44) { break 1; }
__storeI64($l4 + 152, 0);
__storeI64($l4 + 168, 0);
__storeI64($l4 + 160, $l7);
__storeI32($l4 + 152, $l1);
F169::run(($l4 + 152) & 0xFFFFFFFF, $l7, $l7, 2359205543);
$t45 = __loadI32($l4 + 152);
$l1 = $t45;
__storeI32($l0 + 280, $l1);
$t46 = __loadI64($l4 + 160);
__storeI64($l0 + 288, $t46);
$t47 = __loadI64($l4 + 168);
__storeI64($l0 + 296, $t47);
} while (false);
__storeI32((($l1 + $l9) & 0xFFFFFFFF), $l5);
$l5 = __mul32($l10, 24);
$t48 = __loadI64($l0 + 320);
$l11 = $t48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l3 === 0);
if ($t49) { break 5; }
$t50 = __loadI64($l2 + 16);
$l7 = $t50;
__storeI64($l4 + 120, $l7);
$t51 = __loadI64($l2 + 8);
__storeI64($l4 + 112, $t51);
$t52 = __loadI64($l2);
__storeI64($l4 + 104, $t52);
do {
do {
$t53 = ($l7 > 0);
if ($t53) { break 1; }
$t54 = ($l7 !== -5764607523034234880);
if ($t54) { break 2; }
} while (false);
F179::run(($l4 + 104) & 0xFFFFFFFF);
} while (false);
$t55 = __loadI32($l0 + 304);
$l9 = $t55;
do {
$t56 = __ltu64($l6, $l11);
if ($t56) { break 1; }
F68::run($l4, $l9, $l6, $l11, 24, 2359205543);
$t57 = __loadI32($l4);
$l9 = $t57;
$t58 = __loadI64($l4 + 8);
$l11 = $t58;
__storeI64($l0 + 304, 0);
__storeI64($l0 + 320, $l11);
__storeI32($l0 + 304, $l9);
} while (false);
$l9 = ($l9 + $l5) & 0xFFFFFFFF;
$t59 = __loadI64($l4 + 120);
__storeI64($l9 + 16, $t59);
$t60 = __loadI64($l4 + 112);
__storeI64($l9 + 8, $t60);
$t61 = __loadI64($l4 + 104);
__storeI64($l9, $t61);
$l6 = __add64($l6, 1);
__storeI64($l0 + 312, $l6);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F584::run($l0, $l1, $l10);
break 3;
} while (false);
F41::run(1179602771, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t62 = __loadI64($l0 + 264);
$t63 = !__ltu64($l6, $t62);
if ($t63) { break 2; }
$t64 = __loadI32($l0 + 256);
$t65 = __loadI32((($t64 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t65;
$l9 = __mul32($l5, 24);
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = ($l3 === 0);
if ($t66) { break 2; }
$t67 = __loadI64($l2 + 16);
$l7 = $t67;
__storeI64($l4 + 144, $l7);
$t68 = __loadI64($l2 + 8);
__storeI64($l4 + 136, $t68);
$t69 = __loadI64($l2);
__storeI64($l4 + 128, $t69);
do {
do {
$t70 = ($l7 > 0);
if ($t70) { break 1; }
$t71 = ($l7 !== -5764607523034234880);
if ($t71) { break 2; }
} while (false);
F179::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
$t72 = __loadI64($l0 + 312);
$l7 = $t72;
$t73 = !__ltu64($l6, $l7);
if ($t73) { break 4; }
$t74 = __loadI32($l0 + 304);
$l5 = $t74;
do {
$t75 = __loadI64($l0 + 320);
$t76 = ($t75 !== 0);
if ($t76) { break 1; }
__storeI64($l4 + 200, 0);
__storeI64($l4 + 216, 0);
__storeI64($l4 + 208, $l7);
__storeI32($l4 + 200, $l5);
F286::run(($l4 + 200) & 0xFFFFFFFF, $l7, $l7, 2359205543);
$t77 = __loadI32($l4 + 200);
$l5 = $t77;
__storeI32($l0 + 304, $l5);
$t78 = __loadI64($l4 + 208);
__storeI64($l0 + 312, $t78);
$t79 = __loadI64($l4 + 216);
__storeI64($l0 + 320, $t79);
} while (false);
do {
$l5 = ($l5 + $l9) & 0xFFFFFFFF;
$t80 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F61::run($l5);
} while (false);
$t82 = __loadI64($l4 + 144);
__storeI64($l5 + 16, $t82);
$t83 = __loadI64($l4 + 136);
__storeI64($l5 + 8, $t83);
$t84 = __loadI64($l4 + 128);
__storeI64($l5, $t84);
$l3 = __add64($l3, -1);
$l6 = __add64($l6, 1);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1179602771, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1179602771, 32);
throw new \RuntimeException('wasm trap: unreachable');
}
}
