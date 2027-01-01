<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1008 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l4 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 144) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l4 + 160);
__storeI64($l4 + 488, $t0);
$t1 = __loadI64($l4 + 152);
__storeI64($l4 + 480, $t1);
$t2 = __loadI64($l4 + 144);
__storeI64($l4 + 472, $t2);
F829::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF);
$t3 = __loadI64($l4 + 136);
$l5 = $t3;
__storeI64($l4 + 464, $l5);
$t4 = __loadI64($l4 + 128);
__storeI64($l4 + 456, $t4);
$t5 = __loadI64($l4 + 120);
__storeI64($l4 + 448, $t5);
$t6 = F344::run(($l4 + 448) & 0xFFFFFFFF, 1236080);
$l1 = $t6;
do {
$t7 = ($l5 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 448) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l6 = $l1 & 1;
$t8 = ($l6 === 0);
if ($t8) { break 1; }
F997::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF, 1236080);
$t9 = __loadI64($l4 + 488);
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
F997::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 472) & 0xFFFFFFFF, 1236032);
$t11 = __loadI64($l4 + 488);
$t12 = ($t11 < 1);
if ($t12) { break 2; }
} while (false);
F64::run(($l4 + 472) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
do {
$t13 = __loadI328U($l4 + 416);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI64($l4 + 440);
__storeI64($l4 + 408, $t15);
$t16 = __loadI64($l4 + 432);
__storeI64($l4 + 400, $t16);
$t17 = __loadI64($l4 + 424);
__storeI64($l4 + 392, $t17);
F970::run(($l4 + 368) & 0xFFFFFFFF, ($l4 + 392) & 0xFFFFFFFF, 44);
do {
$t18 = __loadI64($l4 + 408);
$t19 = ($t18 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 392) & 0xFFFFFFFF);
} while (false);
$t20 = __loadI32($l4 + 368);
$l7 = $t20;
do {
$t21 = __loadI64($l4 + 376);
$l8 = $t21;
$t22 = __ltu64(1, $l8);
if ($t22) { break 1; }
$t23 = __loadI64($l4 + 384);
F347::run($l7, $l8, $t23);
break 2;
} while (false);
F879::run(($l4 + 168) & 0xFFFFFFFF, $l7);
$l9 = 0.0;
$l10 = 0.5;
$l5 = 0;
$t24 = __loadI64($l4 + 184);
$l11 = $t24;
$t25 = __loadI32($l4 + 168);
$l12 = $t25;
do {
do {
$t26 = __loadI64($l4 + 176);
$l13 = $t26;
$t27 = ($l13 === 0);
if ($t27) { break 1; }
$t28 = F1044::run($l12, $l2);
$t29 = (($t28 & 255) === 1);
if ($t29) { break 1; }
F829::run(($l4 + 96) & 0xFFFFFFFF, $l12);
$t30 = __loadI64($l4 + 112);
$l14 = $t30;
__storeI64($l4 + 360, $l14);
$t31 = __loadI64($l4 + 104);
$l15 = $t31;
__storeI64($l4 + 352, $l15);
$t32 = __loadI32($l4 + 100);
__storeI32($l4 + 348, $t32);
$t33 = __loadI32($l4 + 96);
$l16 = $t33;
__storeI32($l4 + 344, $l16);
$l1 = 0;
do {
do {
$l15 = __add64(((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l15), -2);
$t34 = __ltu64(2, $l15);
if ($t34) { break 1; }
do {
do {
do {
do {
$t35 = ($l15 & 0xFFFFFFFF);
if ($t35 === 0) { break 2; } elseif ($t35 === 1) { break 5; } elseif ($t35 === 2) { break 1; } else { break 2; }
} while (false);
$t36 = __loadI32(((($l14 < -6917529027641081856)) ? (($l4 + 344) & 0xFFFFFFFF) : $l16));
$t37 = ($t36 !== 1836020326);
if ($t37) { break 4; }
$t38 = ($l14 >= 1);
if ($t38) { break 2; }
break 5;
} while (false);
$l1 = (($l14 < -6917529027641081856)) ? (($l4 + 344) & 0xFFFFFFFF) : $l16;
$t39 = __loadI3216U($l1);
$t40 = ($t39 !== 29793);
if ($t40) { break 2; }
$t41 = ($l14 < 1);
if ($t41) { break 4; }
} while (false);
F64::run(($l4 + 344) & 0xFFFFFFFF);
break 3;
} while (false);
$t42 = __loadI3216U($l1);
$l1 = (int)(($t42 === 28265));
} while (false);
do {
$t43 = ($l14 < 1);
if ($t43) { break 1; }
F64::run(($l4 + 344) & 0xFFFFFFFF);
} while (false);
$l17 = 1;
$l18 = 1;
$l19 = 0.5;
$t44 = ($l1 === 0);
if ($t44) { break 3; }
} while (false);
$l20 = ($l12 + 24) & 0xFFFFFFFF;
$l21 = (($l4 + 296) & 0xFFFFFFFF) | 4;
$l9 = 0.0;
$l10 = 0.5;
$l17 = 1;
$l14 = 0;
$l18 = 1;
$l19 = 0.5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t45 = __ltu64($l14, $l13);
if ($t45) { break 1; }
$l5 = 1;
break 4;
} while (false);
$l22 = __mul32((($l14 & 0xFFFFFFFF)), 24);
F829::run(($l4 + 72) & 0xFFFFFFFF, ($l12 + $l22) & 0xFFFFFFFF);
$t46 = __loadI64($l4 + 88);
$l5 = $t46;
__storeI64($l4 + 336, $l5);
$t47 = __loadI64($l4 + 80);
$l15 = $t47;
__storeI64($l4 + 328, $l15);
$t48 = __loadI32($l4 + 76);
__storeI32($l4 + 324, $t48);
$t49 = __loadI32($l4 + 72);
$l16 = $t49;
__storeI32($l4 + 320, $l16);
$l1 = 0;
do {
$l23 = (int)(($l5 < -6917529027641081856));
$l15 = __add64((($l23) ? ((__shru64($l5, 56)) & 31) : $l15), -2);
$t50 = __ltu64(2, $l15);
if ($t50) { break 1; }
do {
do {
$t51 = ($l15 & 0xFFFFFFFF);
if ($t51 === 0) { break 2; } elseif ($t51 === 1) { break 3; } elseif ($t51 === 2) { break 1; } else { break 2; }
} while (false);
$t52 = __loadI32((($l23) ? (($l4 + 320) & 0xFFFFFFFF) : $l16));
$t53 = ($t52 !== 1836020326);
if ($t53) { break 2; }
$l15 = __add64($l14, 1);
$t54 = !__ltu64($l15, $l13);
if ($t54) { break 2; }
do {
$t55 = ($l5 < 1);
if ($t55) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
F829::run(($l4 + 48) & 0xFFFFFFFF, ($l12 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t56 = __loadI64($l4 + 64);
__storeI64($l4 + 208, $t56);
$t57 = __loadI64($l4 + 56);
__storeI64($l4 + 200, $t57);
$t58 = __loadI64($l4 + 48);
__storeI64($l4 + 192, $t58);
F828::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 192) & 0xFFFFFFFF);
$t59 = __loadI64($l4 + 40);
$l5 = $t59;
$t60 = __loadI64($l4 + 32);
$l15 = $t60;
do {
$t61 = __loadI64($l4 + 208);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l4 + 192) & 0xFFFFFFFF);
} while (false);
$l9 = (($l15 === 1)) ? (\unpack('e', \pack('q', $l5))[1]) : $l9;
$l14 = __add64($l14, 2);
continue 3;
} while (false);
$t63 = __loadI3216U((($l23) ? (($l4 + 320) & 0xFFFFFFFF) : $l16));
$l1 = (int)(($t63 === 29793));
} while (false);
do {
$t64 = ($l5 < 1);
if ($t64) { break 1; }
F64::run(($l4 + 320) & 0xFFFFFFFF);
} while (false);
do {
do {
$t65 = ($l1 === 0);
if ($t65) { break 1; }
__storeI64($l21, 0);
__storeI64($l21 + 8, 0);
__storeI32($l21 + 16, 0);
__storeI32($l4 + 296, 1097374);
$l14 = __add64($l14, 1);
$l1 = ($l20 + $l22) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = !__ltu64($l14, $l13);
if ($t66) { break 3; }
F829::run(($l4 + 8) & 0xFFFFFFFF, $l1);
$t67 = __loadI64($l4 + 24);
$l5 = $t67;
__storeI64($l4 + 288, $l5);
$t68 = __loadI64($l4 + 16);
$l15 = $t68;
__storeI64($l4 + 280, $l15);
$t69 = __loadI32($l4 + 12);
__storeI32($l4 + 276, $t69);
$t70 = __loadI32($l4 + 8);
$l23 = $t70;
__storeI32($l4 + 272, $l23);
$l16 = 0;
do {
$l22 = (int)(($l5 < -6917529027641081856));
$l15 = __add64((($l22) ? ((__shru64($l5, 56)) & 31) : $l15), -2);
$t71 = __ltu64(2, $l15);
if ($t71) { break 1; }
do {
do {
$t72 = ($l15 & 0xFFFFFFFF);
if ($t72 === 0) { break 1; } elseif ($t72 === 1) { break 3; } elseif ($t72 === 2) { break 2; } else { break 1; }
} while (false);
$t73 = __loadI3216U((($l22) ? (($l4 + 272) & 0xFFFFFFFF) : $l23));
$t74 = ($t73 !== 28265);
if ($t74) { break 2; }
$t75 = ($l5 < 1);
if ($t75) { break 5; }
F64::run(($l4 + 272) & 0xFFFFFFFF);
break 5;
} while (false);
$t76 = __loadI32((($l22) ? (($l4 + 272) & 0xFFFFFFFF) : $l23));
$l16 = (int)(($t76 === 1836020326));
} while (false);
do {
$t77 = ($l5 < 1);
if ($t77) { break 1; }
F64::run(($l4 + 272) & 0xFFFFFFFF);
} while (false);
$t78 = $l16;
if ($t78) { break 3; }
do {
$t79 = __loadI64($l4 + 312);
$l5 = $t79;
$t80 = __loadI64($l4 + 304);
$t81 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t80) === 0);
if ($t81) { break 1; }
F188::run(($l4 + 296) & 0xFFFFFFFF, 1093929, 1, 76399595);
} while (false);
$t82 = __loadI32($l1);
$t83 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l5 = $t83;
$l16 = (int)(($l5 < -6917529027641081856));
$t84 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
F92::run(($l4 + 296) & 0xFFFFFFFF, ($l16) ? $l1 : $t82, ($l16) ? ((__shru64($l5, 56)) & 31) : $t84, 76399595);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l14 = __add64($l14, 1);
continue 1;
}
} while (false);
$l14 = __add64($l14, 1);
continue 2;
} while (false);
do {
$t85 = __loadI64($l4 + 312);
$l5 = $t85;
$t86 = __loadI64($l4 + 304);
$t87 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t86) === 0);
if ($t87) { break 1; }
F1952::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF, $l3);
do {
$t88 = __loadI64($l4 + 312);
$t89 = ($t88 < 1);
if ($t89) { break 1; }
F64::run(($l4 + 296) & 0xFFFFFFFF);
} while (false);
$t90 = __loadI328U($l4 + 264);
$l17 = $t90;
$t91 = __loadF64($l4 + 256);
$l10 = $t91;
$t92 = __loadI328U($l4 + 248);
$l18 = $t92;
$t93 = __loadF64($l4 + 240);
$l19 = $t93;
continue 2;
} while (false);
$t94 = ($l5 < 1);
if ($t94) { continue 1; }
F64::run(($l4 + 296) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l17 = 1;
$l18 = 1;
$l19 = 0.5;
} while (false);
F347::run($l12, $l13, $l11);
$l1 = 0;
F1949::run(($l4 + 216) & 0xFFFFFFFF, $l7, $l8, $l5, $l2, $l3, 1, 0);
$t95 = __loadI64($l4 + 384);
F347::run($l7, $l8, $t95);
do {
$t96 = __loadI64($l4 + 224);
$t97 = __ltu64(1, $t96);
if ($t97) { break 1; }
$t98 = __loadI64($l4 + 232);
$t99 = ($t98 === 0);
if ($t99) { break 2; }
$t100 = __loadI6432U($l4 + 216);
F85::run($t100);
break 2;
} while (false);
__storeI328($l0 + 58, $l6);
__storeF64($l0 + 48, $l10);
__storeF64($l0 + 40, $l19);
__storeF64($l0 + 32, $l9);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
$t101 = __loadI64($l4 + 216);
__storeI64($l1, $t101);
$t102 = __loadI64($l4 + 224);
__storeI64($l1 + 8, $t102);
$t103 = __loadI64($l4 + 232);
__storeI64($l1 + 16, $t103);
$l1 = 1;
__storeI328($l0 + 57, $l17 & 1);
__storeI328($l0 + 56, $l18 & 1);
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 496) & 0xFFFFFFFF;
}
}
