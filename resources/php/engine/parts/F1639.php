<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1639 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l7 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 256, 0);
__storeI64($l7 + 248, 0);
__storeI64($l7 + 240, 0);
$l8 = 0;
__storeI32($l7 + 232, 0);
__storeI32($l7 + 235, 0);
$l9 = ($l1 + 392) & 0xFFFFFFFF;
F99::run(($l1 + 264) & 0xFFFFFFFF, $l9);
F120::run(($l7 + 192) & 0xFFFFFFFF, $l9);
$l10 = 1;
$t0 = __loadI64($l7 + 200);
$l11 = $t0;
$t1 = __loadI32($l7 + 192);
$l12 = $t1;
do {
do {
do {
do {
$t2 = (($l5 & 1) === 0);
if ($t2) { break 1; }
$l9 = ($l1 + 336) & 0xFFFFFFFF;
$l10 = 1;
do {
$t3 = (($l6 & 1) === 0);
if ($t3) { break 1; }
do {
$t4 = __loadI64($l1 + 368);
$l13 = $t4;
$t5 = __loadI32($l1 + 360);
$l6 = $t5;
$l13 = ($l6) ? ((($l13 === 0)) ? $l13 : 0) : $l13;
$t6 = __loadI64($l1 + 376);
$l14 = $t6;
$t7 = __ltu64($l13, $l14);
if ($t7) { break 1; }
F68::run(($l7 + 176) & 0xFFFFFFFF, $l6, $l13, $l14, 1, 604229689);
$t8 = __loadI32($l7 + 176);
$l6 = $t8;
$t9 = __loadI64($l7 + 184);
$l14 = $t9;
__storeI64($l1 + 360, 0);
__storeI64($l1 + 376, $l14);
__storeI32($l1 + 360, $l6);
} while (false);
$l15 = ($l1 + 360) & 0xFFFFFFFF;
__storeI328((($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF), 120);
do {
$l16 = __add64($l13, 1);
$t10 = __ltu64($l16, $l14);
if ($t10) { break 1; }
F68::run(($l7 + 160) & 0xFFFFFFFF, $l6, $l16, $l14, 1, 604229689);
$t11 = __loadI32($l7 + 160);
$l6 = $t11;
$t12 = __loadI64($l7 + 168);
$l14 = $t12;
__storeI64($l1 + 360, 0);
__storeI64($l1 + 376, $l14);
__storeI32($l1 + 360, $l6);
} while (false);
__storeI328((($l6 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), 156);
__storeI64($l1 + 368, __add64($l13, 2));
$t13 = __loadI64($l15);
$l14 = $t13;
$l13 = 0;
__storeI64($l15, 0);
$t14 = __loadI64($l15 + 8);
$l16 = $t14;
__storeI64($l15 + 8, 0);
$t15 = __loadI64($l15 + 16);
$l17 = $t15;
__storeI64($l15 + 16, 0);
__storeI32($l7 + 304, 0);
__storeI64($l7 + 296, 0);
__storeI64($l7 + 312, $l14);
__storeI64($l7 + 320, $l16);
__storeI64($l7 + 328, $l17);
do {
$t16 = __ltu64($l11, 8);
if ($t16) { break 1; }
F1154::run(($l7 + 312) & 0xFFFFFFFF, __add64((__shru64($l11, 1)), 64));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = !__ltu64($l13, $l11);
if ($t17) { break 2; }
$l14 = __add64($l13, 64000);
$l14 = (__ltu64($l14, $l11)) ? $l14 : $l11;
F1636::run(($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l14, $l13), 0, ($l7 + 296) & 0xFFFFFFFF, $l9, ($l7 + 312) & 0xFFFFFFFF);
$l13 = $l14;
continue 1;
}
} while (false);
F1155::run(($l7 + 296) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF);
break 5;
} while (false);
$t18 = (((int)(($l11 === 0))) === 0);
if ($t18) { break 3; }
break 4;
} while (false);
F533::run(($l7 + 208) & 0xFFFFFFFF, $l12, $l11, $l9);
$l18 = 0;
$l8 = 0;
$l19 = 0;
$l20 = 0;
break 4;
} while (false);
F534::run(($l7 + 208) & 0xFFFFFFFF, $l12, $l11);
$l19 = 0;
$l20 = 0;
$l18 = 0;
break 3;
} while (false);
$t19 = __loadI32($l7 + 312);
$l21 = $t19;
do {
$t20 = __loadI64($l7 + 320);
$l13 = $t20;
$t21 = __loadI64($l7 + 328);
$l16 = $t21;
$t22 = __ltu64($l13, $l16);
if ($t22) { break 1; }
F68::run(($l7 + 144) & 0xFFFFFFFF, $l21, $l13, $l16, 1, 604229689);
__storeI64($l7 + 312, 0);
$t23 = __loadI32($l7 + 144);
$l21 = $t23;
__storeI32($l7 + 312, $l21);
$t24 = __loadI64($l7 + 152);
$l16 = $t24;
__storeI64($l7 + 328, $l16);
} while (false);
$l6 = ($l13 & 0xFFFFFFFF);
__storeI328((($l21 + $l6) & 0xFFFFFFFF), 0);
$l9 = ($l11 & 0xFFFFFFFF);
do {
$l14 = __add64($l13, 1);
$t25 = __ltu64($l14, $l16);
if ($t25) { break 1; }
F68::run(($l7 + 128) & 0xFFFFFFFF, $l21, $l14, $l16, 1, 604229689);
__storeI64($l7 + 312, 0);
$t26 = __loadI32($l7 + 128);
$l21 = $t26;
__storeI32($l7 + 312, $l21);
$t27 = __loadI64($l7 + 136);
$l16 = $t27;
__storeI64($l7 + 328, $l16);
} while (false);
__storeI328((($l21 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l9);
$l14 = __add64($l13, 2);
__storeI64($l7 + 320, $l14);
do {
$t28 = __ltu64($l14, $l16);
if ($t28) { break 1; }
F68::run(($l7 + 112) & 0xFFFFFFFF, $l21, $l14, $l16, 1, 604229689);
__storeI64($l7 + 312, 0);
$t29 = __loadI32($l7 + 112);
$l21 = $t29;
__storeI32($l7 + 312, $l21);
$t30 = __loadI64($l7 + 120);
$l16 = $t30;
__storeI64($l7 + 328, $l16);
} while (false);
__storeI328((($l21 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$l9 = $l9 ^ 4294967295;
do {
$l14 = __add64($l13, 3);
$t31 = __ltu64($l14, $l16);
if ($t31) { break 1; }
F68::run(($l7 + 96) & 0xFFFFFFFF, $l21, $l14, $l16, 1, 604229689);
__storeI64($l7 + 312, 0);
$t32 = __loadI32($l7 + 96);
$l21 = $t32;
__storeI32($l7 + 312, $l21);
$t33 = __loadI64($l7 + 104);
$l16 = $t33;
__storeI64($l7 + 328, $l16);
} while (false);
__storeI328((($l21 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l9);
do {
$l14 = __add64($l13, 4);
$t34 = __ltu64($l14, $l16);
if ($t34) { break 1; }
F68::run(($l7 + 80) & 0xFFFFFFFF, $l21, $l14, $l16, 1, 604229689);
__storeI64($l7 + 312, 0);
$t35 = __loadI32($l7 + 80);
$l21 = $t35;
__storeI32($l7 + 312, $l21);
$t36 = __loadI64($l7 + 88);
$l16 = $t36;
__storeI64($l7 + 328, $l16);
} while (false);
$l13 = __add64($l13, 5);
$l9 = ($l6 + 4) & 0xFFFFFFFF;
$l22 = 255;
$l14 = $l11;
$l6 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI328((($l21 + $l9) & 0xFFFFFFFF), $l22);
__storeI64($l7 + 320, $l13);
$t37 = ($l14 === 0);
if ($t37) { break 2; }
$t38 = __loadI328U($l6);
$l22 = $t38;
do {
$t39 = __ltu64($l13, $l16);
if ($t39) { break 1; }
F68::run(($l7 + 64) & 0xFFFFFFFF, $l21, $l13, $l16, 1, 604229689);
__storeI64($l7 + 312, 0);
$t40 = __loadI32($l7 + 64);
$l21 = $t40;
__storeI32($l7 + 312, $l21);
$t41 = __loadI64($l7 + 72);
$l16 = $t41;
__storeI64($l7 + 328, $l16);
} while (false);
$l14 = __add64($l14, -1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t42 = F1153::run(1, 0, $l12, $l11);
$l11 = $t42;
do {
do {
$t43 = __loadI64($l7 + 320);
$l13 = $t43;
$t44 = ($l13 !== 0);
if ($t44) { break 1; }
__storeI64($l7 + 288, 0);
__storeI64($l7 + 280, 0);
__storeI64($l7 + 272, 0);
break 2;
} while (false);
$t45 = F721::run($l13, 1, 604229689);
$l14 = $t45;
__storeI64($l7 + 272, 0);
__storeI64($l7 + 288, $l13);
__storeI64($l7 + 280, $l13);
__storeI6432($l7 + 272, $l14);
F1509::run(($l7 + 48) & 0xFFFFFFFF, ($l7 + 272) & 0xFFFFFFFF);
$t46 = __loadI32($l7 + 48);
$t47 = __loadI64($l7 + 56);
$t48 = __loadI32($l7 + 312);
F1309::run($t46, $t47, $t48, $l13);
} while (false);
do {
$t49 = __loadI64($l1 + 376);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
$t51 = __loadI6432U($l15);
F70::run($t51);
} while (false);
$t52 = __loadI64($l7 + 328);
__storeI64($l15 + 16, $t52);
$t53 = __loadI64($l7 + 320);
__storeI64($l15 + 8, $t53);
$t54 = __loadI64($l7 + 312);
__storeI64($l15, $t54);
$t55 = __loadI64($l7 + 272);
$l13 = $t55;
__storeI64($l7 + 240, $l13);
$t56 = __loadI64($l7 + 280);
$l14 = $t56;
__storeI64($l7 + 248, $l14);
$t57 = __loadI64($l7 + 288);
$l16 = $t57;
__storeI64($l7 + 256, $l16);
__storeI64($l7 + 224, $l16);
__storeI64($l7 + 216, $l14);
__storeI64($l7 + 208, $l13);
$t58 = __loadI32($l7 + 296);
$l19 = $t58;
$t59 = __loadI32($l7 + 304);
$l20 = $t59;
$t60 = __loadI328U($l7 + 234);
__storeI328($l7 + 270, $t60);
$t61 = __loadI3216U($l7 + 232);
__storeI3216($l7 + 268, $t61);
$l18 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$l10 = ($l11 & 0xFFFFFFFF);
$l8 = 1;
} while (false);
$l15 = 0;
$l13 = 0;
$l16 = 0;
$l14 = 0;
do {
$t62 = __loadI64($l1 + 32);
$l11 = $t62;
$t63 = ($l11 === 0);
if ($t63) { break 1; }
F138::run(($l7 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l11, 0, 2075100867);
$t64 = __loadI32($l7 + 24);
$l15 = $t64;
$t65 = __loadI64($l7 + 40);
$l14 = $t65;
$l16 = $l11;
} while (false);
$t66 = __loadI32($l1 + 24);
$l9 = $t66;
$l6 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l11 === $l13);
if ($t67) { break 2; }
$t68 = __loadI3216U((($l9 + 2) & 0xFFFFFFFF));
$l12 = $t68;
$t69 = __loadI3216U($l9);
$l22 = $t69;
do {
$t70 = __ltu64($l13, $l14);
if ($t70) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l15, $l13, $l14, 4, 2075100867);
$t71 = __loadI32($l7 + 8);
$l15 = $t71;
$t72 = __loadI64($l7 + 16);
$l14 = $t72;
} while (false);
$l21 = ($l15 + $l6) & 0xFFFFFFFF;
__storeI3216($l21, $l12);
__storeI3216((($l21 + 4294967294) & 0xFFFFFFFF), $l22);
$l13 = __add64($l13, 1);
$l9 = ($l9 + 6) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 72, 0);
__storeI64($l0 + 80, 0);
__storeI64($l0 + 88, 0);
__storeI328($l0 + 156, 1);
__storeF64($l0 + 128, $l3);
__storeF64($l0 + 120, $l2);
$t73 = __loadI64($l7 + 208);
__storeI64($l0 + 24, $t73);
$t74 = __loadI64($l7 + 216);
__storeI64($l0 + 32, $t74);
$t75 = __loadI64($l7 + 224);
__storeI64($l0 + 40, $t75);
$t76 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t76);
$t77 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t77);
$t78 = __loadI64($l1);
__storeI64($l0, $t78);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1 + 16, 0);
__storeI328($l0 + 152, $l8);
__storeI32($l0 + 144, $l10);
__storeI32($l0 + 140, $l20);
__storeI32($l0 + 136, $l19);
__storeI328($l0 + 157, $l5 & 1);
__storeI32($l0 + 48, $l15);
__storeI32($l0 + 52, 0);
__storeI64($l0 + 56, $l16);
__storeI64($l0 + 64, $l14);
__storeI32($l0 + 148, $l18);
$t79 = __loadI3216U($l7 + 268);
__storeI3216($l0 + 153, $t79);
$t80 = __loadI328U($l7 + 270);
__storeI328($l0 + 155, $t80);
$t81 = __loadI64($l4);
__storeI64($l0 + 96, $t81);
$t82 = __loadI64($l4 + 8);
__storeI64($l0 + 104, $t82);
$t83 = __loadI64($l4 + 16);
__storeI64($l0 + 112, $t83);
$__bloodpdfEngineG0 = ($l7 + 336) & 0xFFFFFFFF;
}
}
