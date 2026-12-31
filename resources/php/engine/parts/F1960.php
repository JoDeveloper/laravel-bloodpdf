<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1960 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l8 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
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
do {
do {
do {
$t0 = __loadI64($l1 + 56);
$l9 = $t0;
$l10 = __add64($l9, 1);
$t1 = ($l10 === 0);
if ($t1) { break 1; }
$l11 = 0;
F138::run(($l8 + 224) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 530885963);
$t2 = __loadI32($l8 + 224);
$l12 = $t2;
$t3 = __loadI64($l8 + 240);
$l13 = $t3;
do {
do {
do {
do {
$t4 = $l7 & 1;
if ($t4) { break 1; }
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l9 === $l14);
if ($t5) { break 3; }
$t6 = ($l4 === $l14);
if ($t6) { break 10; }
$t7 = __loadF64((($l3 + $l11) & 0xFFFFFFFF));
$l15 = $t7;
do {
$t8 = __ltu64($l14, $l13);
if ($t8) { break 1; }
F68::run(($l8 + 208) & 0xFFFFFFFF, $l12, $l14, $l13, 8, 530885963);
$t9 = __loadI32($l8 + 208);
$l12 = $t9;
$t10 = __loadI64($l8 + 216);
$l13 = $t10;
} while (false);
__storeF64((($l12 + $l11) & 0xFFFFFFFF), $l15);
$l14 = __add64($l14, 1);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l14 = 0;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l9 === $l14);
if ($t11) { break 2; }
$t12 = ($l4 === $l14);
if ($t12) { break 7; }
$t13 = ($l6 === $l14);
if ($t13) { break 8; }
$t14 = __loadF64((($l3 + $l11) & 0xFFFFFFFF));
$t15 = __loadF64((($l5 + $l11) & 0xFFFFFFFF));
$l15 = $t14 + $t15;
do {
$t16 = __ltu64($l14, $l13);
if ($t16) { break 1; }
F68::run(($l8 + 192) & 0xFFFFFFFF, $l12, $l14, $l13, 8, 530885963);
$t17 = __loadI32($l8 + 192);
$l12 = $t17;
$t18 = __loadI64($l8 + 200);
$l13 = $t18;
} while (false);
__storeF64((($l12 + $l11) & 0xFFFFFFFF), $l15);
$l14 = __add64($l14, 1);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t19 = ($l9 === 0);
if ($t19) { break 1; }
$l14 = __add64($l9, -1);
$t20 = !__ltu64($l14, $l4);
if ($t20) { break 8; }
$t21 = __loadF64((($l3 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t21;
$t22 = __ltu64($l9, $l13);
if ($t22) { break 4; }
$t23 = ($l9 !== -1);
if ($t23) { break 13; }
F44::run(265442981, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = (((int)(($l13 === 0))) === 0);
if ($t24) { break 2; }
break 11;
} while (false);
do {
$t25 = ($l9 === 0);
if ($t25) { break 1; }
$l14 = __add64($l9, -1);
$t26 = !__ltu64($l14, $l4);
if ($t26) { break 9; }
$t27 = !__ltu64($l14, $l6);
if ($t27) { break 10; }
$l11 = ((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t28 = __loadF64((($l3 + $l11) & 0xFFFFFFFF));
$t29 = __loadF64((($l5 + $l11) & 0xFFFFFFFF));
$l15 = $t28 + $t29;
$t30 = __ltu64($l9, $l13);
if ($t30) { break 3; }
$t31 = ($l9 !== -1);
if ($t31) { break 12; }
F44::run(265442981, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = ($l13 === 0);
if ($t32) { break 10; }
} while (false);
$l6 = 0;
__storeI64((($l12 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
break 11;
} while (false);
__storeF64((($l12 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
break 11;
} while (false);
F38::run(265442981, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = 0.0;
$l13 = 0;
} while (false);
F68::run(($l8 + 176) & 0xFFFFFFFF, $l12, $l9, $l13, 8, 530885963);
$t33 = __loadI64($l8 + 184);
$l13 = $t33;
$t34 = __loadI32($l8 + 176);
$l12 = $t34;
__storeF64((($l12 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
$t35 = (((int)(($l9 === 0))) === 0);
if ($t35) { break 2; }
$l6 = 0;
} while (false);
$l7 = 0;
$l16 = 0;
$l17 = 0;
break 2;
} while (false);
F138::run(($l8 + 152) & 0xFFFFFFFF, 0, 0, 0, 24, $l9, 0, 530885963);
$t36 = __loadI64($l8 + 168);
$l6 = $t36;
$t37 = __loadI32($l8 + 152);
$l7 = $t37;
F138::run(($l8 + 128) & 0xFFFFFFFF, 0, 0, 0, 24, $l9, 0, 530885963);
$t38 = __loadI32($l8 + 128);
$l17 = $t38;
$t39 = __loadI64($l8 + 144);
$l16 = $t39;
} while (false);
$l14 = 0;
F19::run(($l8 + 96) & 0xFFFFFFFF, $l2, 0, $l9, 0);
F19::run(($l8 + 112) & 0xFFFFFFFF, __add64($l2, 1), 0, $l9, 0);
$t40 = __loadI64($l8 + 104);
$l18 = (int)(($t40 !== 0));
$t41 = __loadI64($l8 + 96);
$l19 = $t41;
$l20 = __mul32((($l19 & 0xFFFFFFFF)), 24);
$l21 = ($l2 & 0xFFFFFFFF);
$l22 = ($l9 & 0xFFFFFFFF);
$l23 = __mul32((__mul32((($l21 + 1) & 0xFFFFFFFF), $l22)), 24);
$t42 = __loadI64($l8 + 120);
$l24 = (int)(($t42 !== 0));
$l11 = 0;
$t43 = __loadI64($l8 + 112);
$l25 = $t43;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l9 === $l14);
if ($t44) { break 2; }
$t45 = $l18;
if ($t45) { break 3; }
$t46 = __loadI64($l1 + 8);
$l4 = $t46;
$t47 = !__ltu64((__add64($l19, $l14)), $l4);
if ($t47) { break 4; }
$t48 = __loadI32($l1);
$l5 = $t48;
F1956::run(($l8 + 296) & 0xFFFFFFFF, ((($l5 + $l20) & 0xFFFFFFFF) + $l11) & 0xFFFFFFFF);
do {
$t49 = __ltu64($l14, $l6);
if ($t49) { break 1; }
F68::run(($l8 + 80) & 0xFFFFFFFF, $l7, $l14, $l6, 24, 530885963);
$t50 = __loadI32($l8 + 80);
$l7 = $t50;
$t51 = __loadI64($l8 + 88);
$l6 = $t51;
} while (false);
$l3 = ($l7 + $l11) & 0xFFFFFFFF;
$t52 = __loadI64($l8 + 312);
__storeI64($l3 + 16, $t52);
$t53 = __loadI64($l8 + 304);
__storeI64($l3 + 8, $t53);
$t54 = __loadI64($l8 + 296);
__storeI64($l3, $t54);
$t55 = $l24;
if ($t55) { break 5; }
$t56 = !__ltu64((__add64($l25, $l14)), $l4);
if ($t56) { break 6; }
F1956::run(($l8 + 272) & 0xFFFFFFFF, ((($l5 + $l23) & 0xFFFFFFFF) + $l11) & 0xFFFFFFFF);
do {
$t57 = __ltu64($l14, $l16);
if ($t57) { break 1; }
F68::run(($l8 + 64) & 0xFFFFFFFF, $l17, $l14, $l16, 24, 530885963);
$t58 = __loadI32($l8 + 64);
$l17 = $t58;
$t59 = __loadI64($l8 + 72);
$l16 = $t59;
} while (false);
$l3 = ($l17 + $l11) & 0xFFFFFFFF;
$t60 = __loadI64($l8 + 288);
__storeI64($l3 + 16, $t60);
$t61 = __loadI64($l8 + 280);
__storeI64($l3 + 8, $t61);
$t62 = __loadI64($l8 + 272);
__storeI64($l3, $t62);
$l14 = __add64($l14, 1);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l11 = 0;
$l14 = 0;
F138::run(($l8 + 40) & 0xFFFFFFFF, 0, 0, 0, 24, $l10, 0, 530885963);
F19::run(($l8 + 16) & 0xFFFFFFFF, $l2, 0, $l10, 0);
$l4 = __add64($l9, 1);
$t63 = __loadI64($l8 + 24);
$l18 = (int)(($t63 !== 0));
$l20 = __mul32((__mul32((($l22 + 1) & 0xFFFFFFFF), $l21)), 24);
$t64 = __loadI64($l8 + 16);
$l25 = $t64;
$t65 = __loadI32($l8 + 40);
$l5 = $t65;
$t66 = __loadI64($l8 + 56);
$l19 = $t66;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l4 === $l14);
if ($t67) { break 2; }
$t68 = $l18;
if ($t68) { break 7; }
$t69 = __loadI64($l1 + 32);
$t70 = !__ltu64((__add64($l25, $l14)), $t69);
if ($t70) { break 8; }
$t71 = __loadI32($l1 + 24);
F1956::run(($l8 + 248) & 0xFFFFFFFF, ((($t71 + $l20) & 0xFFFFFFFF) + $l11) & 0xFFFFFFFF);
do {
$t72 = __ltu64($l14, $l19);
if ($t72) { break 1; }
F68::run($l8, $l5, $l14, $l19, 24, 530885963);
$t73 = __loadI32($l8);
$l5 = $t73;
$t74 = __loadI64($l8 + 8);
$l19 = $t74;
} while (false);
$l3 = ($l5 + $l11) & 0xFFFFFFFF;
$t75 = __loadI64($l8 + 264);
__storeI64($l3 + 16, $t75);
$t76 = __loadI64($l8 + 256);
__storeI64($l3 + 8, $t76);
$t77 = __loadI64($l8 + 248);
__storeI64($l3, $t77);
$l14 = __add64($l14, 1);
$l11 = ($l11 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI3216($l0 + 96, 0);
__storeI64($l0 + 88, $l19);
__storeI64($l0 + 80, $l10);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l5);
__storeI64($l0 + 64, $l16);
__storeI64($l0 + 56, $l9);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l17);
__storeI64($l0 + 40, $l6);
__storeI64($l0 + 32, $l9);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l7);
__storeI64($l0 + 16, $l13);
__storeI64($l0 + 8, $l10);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l12);
$__bloodpdfEngineG0 = ($l8 + 320) & 0xFFFFFFFF;
return;
} while (false);
F38::run(265442981, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(265442981, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(265442981, 114);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(265442981, 109);
throw new \RuntimeException('wasm trap: unreachable');
}
}
