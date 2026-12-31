<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1759 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
$t0 = __loadF64($l1);
$l9 = $t0;
$t1 = ($l9 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadI328U($l1 + 12);
$l10 = $t2;
$t3 = ($l10 < 2);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 11);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
$t6 = ($l10 === 2);
if ($t6) { break 1; }
$t7 = (($l10 & 14) === 8);
if ($t7) { break 4; }
do {
do {
$l11 = (int)(($l10 === 6));
$t8 = $l11;
if ($t8) { break 1; }
$t9 = ($l10 + 4294967291) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 5; } elseif ($t9 === 2) { break 1; } else { break 5; }
} while (false);
F1160::run(($l8 + 464) & 0xFFFFFFFF, $l1);
F1161::run(($l8 + 460) & 0xFFFFFFFF, $l1);
$t10 = __loadI64($l2);
$l12 = $t10;
__storeI64($l8 + 160, $l12);
$t11 = __loadI64($l2 + 8);
$l13 = $t11;
__storeI64($l8 + 168, $l13);
$l1 = ($l2 + 16) & 0xFFFFFFFF;
$t12 = __loadI64($l1);
$l14 = $t12;
__storeI64($l8 + 176, $l14);
$l10 = ($l2 + 24) & 0xFFFFFFFF;
$t13 = __loadI64($l10);
$l15 = $t13;
__storeI64($l8 + 184, $l15);
__storeI64($l8 + 408, $l15);
__storeI64($l8 + 400, $l14);
__storeI64($l8 + 392, $l13);
__storeI64($l8 + 384, $l12);
$t14 = __loadI32($l8 + 460);
$l16 = $t14;
$t15 = __loadI32($l8 + 464);
$l17 = $t15;
$l7 = ($l7 ^ $l11) & 1;
__storeI32($l8 + 456, ($l7) ? $l16 : $l17);
__storeI32($l8 + 452, ($l7) ? $l17 : $l16);
$t16 = __loadF64($l1);
$l9 = $t16;
$l1 = ($l2 + 32) & 0xFFFFFFFF;
$t17 = __loadF64($l1);
$l6 = $t17;
$t18 = __loadF64($l10);
$l5 = $t18;
$l7 = ($l2 + 40) & 0xFFFFFFFF;
$t19 = __loadF64($l7);
$l4 = $t19;
$l10 = ($l2 + 48) & 0xFFFFFFFF;
$t20 = __loadF64($l10);
$l3 = $t20;
$t21 = __loadF64($l2);
$l18 = $t21;
$t22 = __loadF64($l2 + 8);
$l2 = ($l2 + 56) & 0xFFFFFFFF;
$t23 = __loadF64($l2);
$l19 = ($t22 + $t23) * (0.5);
__storeF64($l8 + 440, $l19);
$l3 = ($l18 + $l3) * (0.5);
__storeF64($l8 + 432, $l3);
$l5 = ($l5 + $l4) * (0.5);
__storeF64($l8 + 424, $l5);
$l9 = ($l9 + $l6) * (0.5);
__storeF64($l8 + 416, $l9);
__storeF64($l8 + 344, $l5);
__storeF64($l8 + 336, $l9);
__storeF64($l8 + 328, $l19);
__storeF64($l8 + 320, $l3);
$t24 = __loadI64($l1);
__storeI64($l8 + 352, $t24);
$t25 = __loadI64($l7);
__storeI64($l8 + 360, $t25);
$t26 = __loadI64($l10);
__storeI64($l8 + 368, $t26);
$t27 = __loadI64($l2);
__storeI64($l8 + 376, $t27);
F1760::run($l0, ($l8 + 384) & 0xFFFFFFFF, ($l8 + 456) & 0xFFFFFFFF);
F1760::run($l0, ($l8 + 320) & 0xFFFFFFFF, ($l8 + 452) & 0xFFFFFFFF);
break 6;
} while (false);
$t28 = (((int)(($l9 < (1.5)))) === 0);
if ($t28) { break 2; }
} while (false);
F1760::run($l0, $l2, $l1);
break 4;
} while (false);
$l18 = 0.75;
do {
$l6 = \floor((__fdiv(((\floor((($l9 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t29 = ($l6 < (1.0));
if ($t29) { break 1; }
$l12 = \unpack('q', \pack('e', $l6))[1];
$t30 = __ltu64(9218868437227405312, ($l12 & 9223372036854775807));
if ($t30) { break 1; }
$l18 = ((($l6 > (1.0))) ? $l6 : (\unpack('e', \pack('q', ($l12 & 4607182418800017408)))[1])) * (0.75);
} while (false);
$t31 = __loadI64($l2);
$l12 = $t31;
__storeI64($l8 + 128, $l12);
$t32 = __loadI64($l2 + 8);
$l13 = $t32;
__storeI64($l8 + 136, $l13);
__storeI64($l8 + 264, $l13);
__storeI64($l8 + 256, $l12);
$l7 = ($l2 + 16) & 0xFFFFFFFF;
$t33 = __loadI64($l7);
$l12 = $t33;
__storeI64($l8 + 144, $l12);
$l10 = ($l2 + 24) & 0xFFFFFFFF;
$t34 = __loadI64($l10);
$l13 = $t34;
__storeI64($l8 + 152, $l13);
__storeI64($l8 + 272, $l12);
__storeI64($l8 + 280, $l13);
$t35 = __loadF64($l7);
$l6 = $t35;
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$t36 = __loadF64($l7);
$l19 = $t36;
$t37 = __loadF64($l10);
$l5 = $t37;
$l10 = ($l2 + 40) & 0xFFFFFFFF;
$t38 = __loadF64($l10);
$l20 = $t38;
$l11 = ($l2 + 48) & 0xFFFFFFFF;
$t39 = __loadF64($l11);
$l21 = $t39;
$l16 = ($l2 + 56) & 0xFFFFFFFF;
$t40 = __loadF64($l16);
$l22 = $t40;
$t41 = __loadF64($l2);
$l4 = $t41;
$t42 = __loadF64($l2 + 8);
$l3 = $t42;
$t43 = __loadI64($l7);
__storeI64($l8 + 224, $t43);
$t44 = __loadI64($l10);
__storeI64($l8 + 232, $t44);
$t45 = __loadI64($l11);
__storeI64($l8 + 240, $t45);
$t46 = __loadI64($l16);
__storeI64($l8 + 248, $t46);
$l9 = __fdiv($l18, $l9);
$l9 = (($l9 < (0.0))) ? (0.0) : ((($l9 > (0.5))) ? (0.5) : $l9);
$l18 = $l22 - $l3;
__storeF64($l8 + 312, $l3 + ($l9 * $l18));
$l21 = $l21 - $l4;
__storeF64($l8 + 304, $l4 + ($l9 * $l21));
$l20 = $l20 - $l5;
__storeF64($l8 + 296, $l5 + ($l9 * $l20));
$l19 = $l19 - $l6;
__storeF64($l8 + 288, $l6 + ($l9 * $l19));
$l9 = (1.0) - $l9;
__storeF64($l8 + 192, $l4 + ($l9 * $l21));
__storeF64($l8 + 200, $l3 + ($l9 * $l18));
__storeF64($l8 + 208, $l6 + ($l9 * $l19));
__storeF64($l8 + 216, $l5 + ($l9 * $l20));
F1760::run($l0, ($l8 + 256) & 0xFFFFFFFF, $l1);
F1760::run($l0, ($l8 + 192) & 0xFFFFFFFF, $l1);
break 3;
} while (false);
F138::run(($l8 + 104) & 0xFFFFFFFF, 0, 0, 0, 56, 5, 0, 980046529);
$t47 = __loadI64($l8 + 120);
$l13 = $t47;
$t48 = __loadI32($l8 + 104);
$l16 = $t48;
__storeI328($l16, 0);
$l7 = ($l2 + 24) & 0xFFFFFFFF;
$t49 = __loadF64($l2);
$l18 = $t49;
$t50 = __loadF64($l2 + 8);
$l19 = $t50;
$l11 = 56;
$l2 = $l16;
$l12 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeF64($l2 + 16, $l19);
__storeF64($l2 + 8, $l18);
$t51 = ($l12 === 4);
if ($t51) { break 2; }
$t52 = __loadF64((($l7 + 4294967288) & 0xFFFFFFFF));
$l18 = $t52;
$t53 = __loadF64($l7);
$l19 = $t53;
do {
$t54 = __ltu64($l12, $l13);
if ($t54) { break 1; }
F68::run(($l8 + 88) & 0xFFFFFFFF, $l16, $l12, $l13, 56, 980046529);
$t55 = __loadI32($l8 + 88);
$l16 = $t55;
$t56 = __loadI64($l8 + 96);
$l13 = $t56;
} while (false);
$l2 = ($l12 & 0xFFFFFFFF);
__storeI328((($l16 + $l11) & 0xFFFFFFFF), 1);
$l12 = __add64($l12, 1);
$l7 = ($l7 + 16) & 0xFFFFFFFF;
$l11 = ($l11 + 56) & 0xFFFFFFFF;
$l2 = ($l16 + (__mul32($l2, 56))) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t57 = __ltu64(4, $l13);
if ($t57) { break 1; }
F68::run(($l8 + 72) & 0xFFFFFFFF, $l16, 4, $l13, 56, 980046529);
$t58 = __loadI32($l8 + 72);
$l16 = $t58;
$t59 = __loadI64($l8 + 80);
$l13 = $t59;
} while (false);
__storeI328((($l16 + 224) & 0xFFFFFFFF), 3);
$t60 = __loadI32($l0);
$l2 = $t60;
do {
$t61 = __loadI64($l0 + 8);
$l12 = $t61;
$t62 = __loadI64($l0 + 16);
$l14 = $t62;
$t63 = __ltu64($l12, $l14);
if ($t63) { break 1; }
F68::run(($l8 + 56) & 0xFFFFFFFF, $l2, $l12, $l14, 584, 980046529);
$t64 = __loadI32($l8 + 56);
$l2 = $t64;
$t65 = __loadI64($l8 + 64);
$l14 = $t65;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l2);
} while (false);
__storeI328((($l2 + (__mul32((($l12 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 2);
do {
$l15 = __add64($l12, 1);
$t66 = __ltu64($l15, $l14);
if ($t66) { break 1; }
F68::run(($l8 + 40) & 0xFFFFFFFF, $l2, $l15, $l14, 584, 980046529);
$t67 = __loadI32($l8 + 40);
$l2 = $t67;
$t68 = __loadI64($l8 + 48);
$l14 = $t68;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l2);
} while (false);
$l2 = ($l2 + (__mul32((($l15 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI328($l2 + 32, 0);
__storeI64($l2 + 24, $l13);
__storeI64($l2 + 16, 5);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l16);
__storeI328($l2, 13);
$l13 = __add64($l12, 2);
__storeI64($l0 + 8, $l13);
$t69 = __loadI32($l0);
$l7 = $t69;
do {
$t70 = __loadI64($l0 + 16);
$l14 = $t70;
$t71 = __ltu64($l13, $l14);
if ($t71) { break 1; }
F68::run(($l8 + 24) & 0xFFFFFFFF, $l7, $l13, $l14, 584, 980046529);
$t72 = __loadI32($l8 + 24);
$l7 = $t72;
$t73 = __loadI64($l8 + 32);
$l14 = $t73;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l7);
} while (false);
$l2 = ($l7 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t74 = __loadI32($l1);
__storeI32($l2 + 40, $t74);
__storeI328($l2 + 56, $l10);
__storeF64($l2 + 48, $l9);
__storeF64($l2 + 32, $l6);
__storeF64($l2 + 24, $l5);
__storeF64($l2 + 16, $l4);
__storeF64($l2 + 8, $l3);
__storeI328($l2, 20);
do {
$l13 = __add64($l12, 3);
$t75 = __ltu64($l13, $l14);
if ($t75) { break 1; }
F68::run(($l8 + 8) & 0xFFFFFFFF, $l7, $l13, $l14, 584, 980046529);
$t76 = __loadI32($l8 + 8);
$l7 = $t76;
$t77 = __loadI64($l8 + 16);
$l14 = $t77;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l14);
__storeI32($l0, $l7);
} while (false);
__storeI328((($l7 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF), 3);
__storeI64($l0 + 8, __add64($l12, 4));
break 2;
} while (false);
F1160::run(($l8 + 476) & 0xFFFFFFFF, $l1);
F1161::run(($l8 + 472) & 0xFFFFFFFF, $l1);
$t78 = __loadI32(((($l7 ^ ((int)((($l10 & 255) === 8)))) & 1) ? (($l8 + 472) & 0xFFFFFFFF) : (($l8 + 476) & 0xFFFFFFFF)));
__storeI32($l8 + 468, $t78);
F1760::run($l0, $l2, ($l8 + 468) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 480) & 0xFFFFFFFF;
}
}
