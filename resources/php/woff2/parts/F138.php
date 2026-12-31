<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F138 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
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
$l4 = ($__bloodpdfWoff2G0 - 256) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
do {
do {
do {
do {
$t0 = ($l1 < 33);
if ($t0) { break 1; }
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t1 = $l3;
if ($t1) { break 1; }
F139::run($l0, $l1);
break 6;
} while (false);
$l5 = $l1 >> (3 & 31);
$l6 = ($l0 + (__mul32($l5, 56))) & 0xFFFFFFFF;
$l7 = ($l0 + (($l5 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t2 = ($l1 < 64);
if ($t2) { break 1; }
$t3 = F140::run($l0, $l7, $l6, $l5);
$l5 = $t3;
break 2;
} while (false);
do {
do {
$t4 = __loadI32($l0);
$l5 = $t4;
$l8 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$t5 = __loadI32($l7);
$l5 = $t5;
$l5 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$l5 = (((int)(($l8 > $l5))) - ((int)(($l8 < $l5)))) & 0xFFFFFFFF;
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$l8 = $l5 >> (31 & 31);
break 2;
} while (false);
$t7 = __loadI32($l0 + 4);
$t8 = __loadI32($l7 + 4);
$l8 = (int)(($t7 < $t8));
} while (false);
do {
do {
$t9 = __loadI32($l0);
$l5 = $t9;
$l9 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$t10 = __loadI32($l6);
$l5 = $t10;
$l5 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$l5 = (((int)(($l9 > $l5))) - ((int)(($l9 < $l5)))) & 0xFFFFFFFF;
$t11 = ($l5 === 0);
if ($t11) { break 1; }
$l9 = $l5 >> (31 & 31);
break 2;
} while (false);
$t12 = __loadI32($l0 + 4);
$t13 = __loadI32($l6 + 4);
$l9 = (int)(($t12 < $t13));
} while (false);
$l5 = $l0;
$t14 = ($l8 !== $l9);
if ($t14) { break 1; }
do {
do {
$t15 = __loadI32($l7);
$l5 = $t15;
$l9 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$t16 = __loadI32($l6);
$l5 = $t16;
$l5 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$l5 = (((int)(($l9 > $l5))) - ((int)(($l9 < $l5)))) & 0xFFFFFFFF;
$t17 = ($l5 === 0);
if ($t17) { break 1; }
$l5 = $l5 >> (31 & 31);
break 2;
} while (false);
$t18 = __loadI32($l7 + 4);
$t19 = __loadI32($l6 + 4);
$l5 = (int)(($t18 < $t19));
} while (false);
$l5 = ($l8 ^ $l5) ? $l6 : $l7;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l5 - $l0) & 0xFFFFFFFF;
do {
do {
$t20 = ($l2 === 0);
if ($t20) { break 1; }
do {
do {
$t21 = __loadI32($l2);
$l7 = $t21;
$l8 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$l5 = ($l0 + $l6) & 0xFFFFFFFF;
$t22 = __loadI32($l5);
$l7 = $t22;
$l7 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$l7 = (((int)(($l8 > $l7))) - ((int)(($l8 < $l7)))) & 0xFFFFFFFF;
$t23 = ($l7 === 0);
if ($t23) { break 1; }
$t24 = (__s32($l7) >= __s32(0));
if ($t24) { break 2; }
break 3;
} while (false);
$t25 = __loadI32($l2 + 4);
$t26 = __loadI32($l5 + 4);
$t27 = ($t25 < $t26);
if ($t27) { break 2; }
} while (false);
$t28 = __loadI64($l0);
$l10 = $t28;
$t29 = __loadI64($l5);
__storeI64($l0, $t29);
__storeI64($l5, $l10);
$t30 = __loadI64($l0 + 8);
$l10 = $t30;
__storeI64($l4, $l10);
$l6 = 0;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
$l9 = $l8;
do {
$l5 = ($l0 + 16) & 0xFFFFFFFF;
$l11 = ($l0 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = ($l11 + 4294967288) & 0xFFFFFFFF;
$t31 = ($l5 >= $l12);
if ($t31) { break 1; }
$t32 = __loadI32($l0 + 4);
$l13 = $t32;
$l6 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t33 = __loadI32($l0);
$l7 = $t33;
$l14 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$l7 = ($l0 + $l9) & 0xFFFFFFFF;
$l5 = ($l7 + 16) & 0xFFFFFFFF;
$t34 = __loadI32($l5);
$l15 = $t34;
$l15 = ((($l15 ^ (__rotl32($l15, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l15, 32 - (8 & 31)));
$l15 = (((int)(($l14 > $l15))) - ((int)(($l14 < $l15)))) & 0xFFFFFFFF;
$t35 = ($l15 === 0);
if ($t35) { break 1; }
$l15 = $l15 >> (31 & 31);
break 2;
} while (false);
$t36 = __loadI32((($l7 + 20) & 0xFFFFFFFF));
$l15 = (int)(($l13 < $t36));
} while (false);
$l14 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t37 = __loadI64($l14);
__storeI64((($l7 + 8) & 0xFFFFFFFF), $t37);
$t38 = __loadI64($l5);
__storeI64($l14, $t38);
$l6 = ($l6 + ($l15 ^ 1)) & 0xFFFFFFFF;
do {
do {
$t39 = __loadI32($l0);
$l15 = $t39;
$l14 = ((($l15 ^ (__rotl32($l15, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l15, 32 - (8 & 31)));
$l16 = ($l7 + 24) & 0xFFFFFFFF;
$t40 = __loadI32($l16);
$l15 = $t40;
$l15 = ((($l15 ^ (__rotl32($l15, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l15, 32 - (8 & 31)));
$l15 = (((int)(($l14 > $l15))) - ((int)(($l14 < $l15)))) & 0xFFFFFFFF;
$t41 = ($l15 === 0);
if ($t41) { break 1; }
$l7 = $l15 >> (31 & 31);
break 2;
} while (false);
$t42 = __loadI32((($l7 + 28) & 0xFFFFFFFF));
$l7 = (int)(($l13 < $t42));
} while (false);
$l15 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t43 = __loadI64($l15);
__storeI64($l5, $t43);
$t44 = __loadI64($l16);
__storeI64($l15, $t44);
$l6 = ($l6 + ($l7 ^ 1)) & 0xFFFFFFFF;
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l7 = ($l0 + $l9) & 0xFFFFFFFF;
$l5 = ($l7 + 16) & 0xFFFFFFFF;
$t45 = ($l5 < $l12);
if ($t45) { continue 1; }
break;
}
$l9 = ($l7 + 8) & 0xFFFFFFFF;
} while (false);
do {
$t46 = ($l5 === $l11);
if ($t46) { break 1; }
$t47 = __loadI32($l0 + 4);
$l14 = $t47;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t48 = __loadI32($l0);
$l7 = $t48;
$l15 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$l7 = $l5;
$t49 = __loadI32($l7);
$l5 = $t49;
$l5 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$l5 = (((int)(($l15 > $l5))) - ((int)(($l15 < $l5)))) & 0xFFFFFFFF;
$t50 = ($l5 === 0);
if ($t50) { break 1; }
$l5 = $l5 >> (31 & 31);
break 2;
} while (false);
$t51 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$l5 = (int)(($l14 < $t51));
} while (false);
$l15 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t52 = __loadI64($l15);
__storeI64($l9, $t52);
$t53 = __loadI64($l7);
__storeI64($l15, $t53);
$l6 = ($l6 + ($l5 ^ 1)) & 0xFFFFFFFF;
$l9 = $l7;
$l5 = ($l7 + 8) & 0xFFFFFFFF;
$t54 = ($l5 !== $l11);
if ($t54) { continue 1; }
break;
}
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
} while (false);
do {
do {
$t55 = __loadI32($l0);
$l7 = $t55;
$l5 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$t56 = __loadI32($l4);
$l7 = $t56;
$l7 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$l7 = (((int)(($l5 > $l7))) - ((int)(($l5 < $l7)))) & 0xFFFFFFFF;
$t57 = ($l7 === 0);
if ($t57) { break 1; }
$l7 = $l7 >> (31 & 31);
break 2;
} while (false);
$t58 = __loadI32($l0 + 4);
$l7 = (int)(($t58 < (((__shru64($l10, 32)) & 0xFFFFFFFF))));
} while (false);
$l5 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t59 = __loadI64($l5);
__storeI64($l9, $t59);
__storeI64($l5, $l10);
$l6 = ($l6 + ($l7 ^ 1)) & 0xFFFFFFFF;
$t60 = ($l6 >= $l1);
if ($t60) { break 5; }
$t61 = __loadI64($l0);
$l10 = $t61;
$l7 = ($l0 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t62 = __loadI64($l7);
__storeI64($l0, $t62);
__storeI64($l7, $l10);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l1 = ($l1 - $l6) & 0xFFFFFFFF;
$l0 = ($l0 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = 0;
break 2;
} while (false);
$t63 = __loadI64($l0);
$l10 = $t63;
$l6 = ($l0 + $l6) & 0xFFFFFFFF;
$t64 = __loadI64($l6);
__storeI64($l0, $t64);
__storeI64($l6, $l10);
$t65 = __loadI64($l0 + 8);
$l10 = $t65;
__storeI64($l4, $l10);
$l6 = 0;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
$l9 = $l8;
do {
$l7 = ($l0 + 16) & 0xFFFFFFFF;
$l11 = ($l0 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = ($l11 + 4294967288) & 0xFFFFFFFF;
$t66 = ($l7 >= $l12);
if ($t66) { break 1; }
$t67 = __loadI32($l0 + 4);
$l13 = $t67;
$l6 = 0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$l7 = ($l0 + $l5) & 0xFFFFFFFF;
$l9 = ($l7 + 16) & 0xFFFFFFFF;
$t68 = __loadI32($l9);
$l15 = $t68;
$l14 = ((($l15 ^ (__rotl32($l15, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l15, 32 - (8 & 31)));
$t69 = __loadI32($l0);
$l15 = $t69;
$l15 = ((($l15 ^ (__rotl32($l15, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l15, 32 - (8 & 31)));
$l15 = (((int)(($l14 > $l15))) - ((int)(($l14 < $l15)))) & 0xFFFFFFFF;
$t70 = ($l15 === 0);
if ($t70) { break 1; }
$l15 = $l15 >> (31 & 31);
break 2;
} while (false);
$t71 = __loadI32((($l7 + 20) & 0xFFFFFFFF));
$l15 = (int)(($t71 < $l13));
} while (false);
$l14 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t72 = __loadI64($l14);
__storeI64((($l7 + 8) & 0xFFFFFFFF), $t72);
$t73 = __loadI64($l9);
__storeI64($l14, $t73);
$l6 = ($l6 + $l15) & 0xFFFFFFFF;
do {
do {
$l14 = ($l7 + 24) & 0xFFFFFFFF;
$t74 = __loadI32($l14);
$l15 = $t74;
$l16 = ((($l15 ^ (__rotl32($l15, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l15, 32 - (8 & 31)));
$t75 = __loadI32($l0);
$l15 = $t75;
$l15 = ((($l15 ^ (__rotl32($l15, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l15, 32 - (8 & 31)));
$l15 = (((int)(($l16 > $l15))) - ((int)(($l16 < $l15)))) & 0xFFFFFFFF;
$t76 = ($l15 === 0);
if ($t76) { break 1; }
$l7 = $l15 >> (31 & 31);
break 2;
} while (false);
$t77 = __loadI32((($l7 + 28) & 0xFFFFFFFF));
$l7 = (int)(($t77 < $l13));
} while (false);
$l15 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t78 = __loadI64($l15);
__storeI64($l9, $t78);
$t79 = __loadI64($l14);
__storeI64($l15, $t79);
$l6 = ($l6 + $l7) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l9 = ($l0 + $l5) & 0xFFFFFFFF;
$l7 = ($l9 + 16) & 0xFFFFFFFF;
$t80 = ($l7 < $l12);
if ($t80) { continue 1; }
break;
}
$l9 = ($l9 + 8) & 0xFFFFFFFF;
} while (false);
do {
$t81 = ($l7 === $l11);
if ($t81) { break 1; }
$t82 = __loadI32($l0 + 4);
$l14 = $t82;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$l7 = $l7;
$t83 = __loadI32($l7);
$l5 = $t83;
$l15 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$t84 = __loadI32($l0);
$l5 = $t84;
$l5 = ((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)));
$l5 = (((int)(($l15 > $l5))) - ((int)(($l15 < $l5)))) & 0xFFFFFFFF;
$t85 = ($l5 === 0);
if ($t85) { break 1; }
$l5 = $l5 >> (31 & 31);
break 2;
} while (false);
$t86 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$l5 = (int)(($t86 < $l14));
} while (false);
$l15 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t87 = __loadI64($l15);
__storeI64($l9, $t87);
$t88 = __loadI64($l7);
__storeI64($l15, $t88);
$l6 = ($l6 + $l5) & 0xFFFFFFFF;
$l9 = $l7;
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t89 = ($l7 !== $l11);
if ($t89) { continue 1; }
break;
}
$l9 = ($l7 + 4294967288) & 0xFFFFFFFF;
} while (false);
do {
do {
$t90 = __loadI32($l4);
$l7 = $t90;
$l5 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$t91 = __loadI32($l0);
$l7 = $t91;
$l7 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$l7 = (((int)(($l5 > $l7))) - ((int)(($l5 < $l7)))) & 0xFFFFFFFF;
$t92 = ($l7 === 0);
if ($t92) { break 1; }
$l7 = $l7 >> (31 & 31);
break 2;
} while (false);
$t93 = __loadI32($l0 + 4);
$l7 = (int)(($t93 > (((__shru64($l10, 32)) & 0xFFFFFFFF))));
} while (false);
$l5 = ($l8 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t94 = __loadI64($l5);
__storeI64($l9, $t94);
__storeI64($l5, $l10);
$l6 = ($l6 + $l7) & 0xFFFFFFFF;
$t95 = ($l6 >= $l1);
if ($t95) { break 4; }
$t96 = __loadI64($l0);
$l10 = $t96;
$l7 = ($l0 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t97 = __loadI64($l7);
__storeI64($l0, $t97);
__storeI64($l7, $l10);
F138::run($l0, $l6, $l2, $l3);
$l1 = ($l1 + ($l6 ^ 4294967295)) & 0xFFFFFFFF;
$l0 = ($l7 + 8) & 0xFFFFFFFF;
$l2 = $l7;
} while (false);
$t98 = ($l1 >= 33);
if ($t98) { continue 1; }
break;
}
} while (false);
$t99 = ($l1 < 2);
if ($t99) { break 3; }
$l16 = $l1 >> (1 & 31);
$l9 = (int)(($l1 < 18));
$l5 = ($l9) ? $l1 : $l16;
$l15 = ($l1 - $l16) & 0xFFFFFFFF;
$l8 = ($l0 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = $l0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
do {
$t100 = ($l5 > 12);
if ($t100) { break 1; }
$l7 = 1;
$t101 = ($l5 <= 8);
if ($t101) { break 3; }
F141::run($l6, 0, 3);
F141::run($l6, 1, 7);
F141::run($l6, 2, 5);
F141::run($l6, 4, 8);
F141::run($l6, 0, 7);
F141::run($l6, 2, 4);
F141::run($l6, 3, 8);
F141::run($l6, 5, 6);
F141::run($l6, 0, 2);
F141::run($l6, 1, 3);
F141::run($l6, 4, 5);
F141::run($l6, 7, 8);
F141::run($l6, 1, 4);
F141::run($l6, 3, 6);
F141::run($l6, 5, 7);
F141::run($l6, 0, 1);
F141::run($l6, 2, 4);
F141::run($l6, 3, 5);
F141::run($l6, 6, 8);
F141::run($l6, 2, 3);
F141::run($l6, 4, 5);
F141::run($l6, 6, 7);
F141::run($l6, 1, 2);
$l7 = 9;
break 2;
} while (false);
F141::run($l6, 0, 12);
F141::run($l6, 1, 10);
F141::run($l6, 2, 9);
F141::run($l6, 3, 7);
F141::run($l6, 5, 11);
F141::run($l6, 6, 8);
F141::run($l6, 1, 6);
F141::run($l6, 2, 3);
F141::run($l6, 4, 11);
F141::run($l6, 7, 9);
F141::run($l6, 8, 10);
F141::run($l6, 0, 4);
F141::run($l6, 1, 2);
F141::run($l6, 3, 6);
F141::run($l6, 7, 8);
F141::run($l6, 9, 10);
F141::run($l6, 11, 12);
F141::run($l6, 4, 6);
F141::run($l6, 5, 9);
F141::run($l6, 8, 11);
F141::run($l6, 10, 12);
F141::run($l6, 0, 5);
F141::run($l6, 3, 8);
F141::run($l6, 4, 7);
F141::run($l6, 6, 11);
F141::run($l6, 9, 10);
F141::run($l6, 0, 1);
F141::run($l6, 2, 5);
F141::run($l6, 6, 9);
F141::run($l6, 7, 8);
F141::run($l6, 10, 11);
F141::run($l6, 1, 3);
F141::run($l6, 2, 4);
F141::run($l6, 5, 6);
F141::run($l6, 9, 10);
F141::run($l6, 1, 2);
F141::run($l6, 3, 4);
F141::run($l6, 5, 7);
F141::run($l6, 6, 8);
F141::run($l6, 2, 3);
F141::run($l6, 4, 5);
F141::run($l6, 6, 7);
F141::run($l6, 8, 9);
$l7 = 13;
} while (false);
F141::run($l6, 3, 4);
F141::run($l6, 5, 6);
} while (false);
$t102 = ((($l7 + 4294967295) & 0xFFFFFFFF) >= $l5);
if ($t102) { break 2; }
do {
$t103 = ($l7 === $l5);
if ($t103) { break 1; }
$l7 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
F142::run($l6, ($l6 + $l7) & 0xFFFFFFFF);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t104 = ($l5 !== $l7);
if ($t104) { continue 1; }
break;
}
} while (false);
$t105 = $l9;
if ($t105) { break 4; }
$l7 = (int)(($l6 === $l0));
$l5 = $l15;
$l6 = $l8;
$t106 = $l7;
if ($t106) { continue 1; }
break;
}
$l7 = ($l8 + 4294967288) & 0xFFFFFFFF;
$l6 = ((($l1 << (3 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l5 = ($l0 + $l6) & 0xFFFFFFFF;
$l14 = ($l4 + $l6) & 0xFFFFFFFF;
$l15 = $l4;
$l6 = $l0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t107 = __loadI32($l8);
$l9 = $t107;
$l11 = ((($l9 ^ (__rotl32($l9, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l9, 32 - (8 & 31)));
$t108 = __loadI32($l6);
$l9 = $t108;
$l9 = ((($l9 ^ (__rotl32($l9, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l9, 32 - (8 & 31)));
$l9 = (((int)(($l11 > $l9))) - ((int)(($l11 < $l9)))) & 0xFFFFFFFF;
$t109 = ($l9 === 0);
if ($t109) { break 1; }
$l9 = $l9 >> (31 & 31);
break 2;
} while (false);
$t110 = __loadI32($l8 + 4);
$t111 = __loadI32($l6 + 4);
$l9 = (int)(($t110 < $t111));
} while (false);
$t112 = __loadI64((($l9) ? $l8 : $l6));
__storeI64($l15, $t112);
$l11 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l12 = (($l9 ^ 1) << (3 & 31)) & 0xFFFFFFFF;
do {
do {
$t113 = __loadI32($l5);
$l9 = $t113;
$l13 = ((($l9 ^ (__rotl32($l9, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l9, 32 - (8 & 31)));
$t114 = __loadI32($l7);
$l9 = $t114;
$l9 = ((($l9 ^ (__rotl32($l9, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l9, 32 - (8 & 31)));
$l9 = (((int)(($l13 > $l9))) - ((int)(($l13 < $l9)))) & 0xFFFFFFFF;
$t115 = ($l9 === 0);
if ($t115) { break 1; }
$l9 = $l9 >> (31 & 31);
break 2;
} while (false);
$t116 = __loadI32($l5 + 4);
$t117 = __loadI32($l7 + 4);
$l9 = (int)(($t116 < $t117));
} while (false);
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + $l11) & 0xFFFFFFFF;
$l6 = ($l6 + $l12) & 0xFFFFFFFF;
$t118 = __loadI64((($l9) ? $l7 : $l5));
__storeI64($l14, $t118);
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l7 = ($l7 - $l9) & 0xFFFFFFFF;
$l5 = ((($l9 + $l5) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$t119 = ($l16 === 0);
if ($t119) { break 3; }
continue 1;
}
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
do {
$t120 = (($l1 & 1) === 0);
if ($t120) { break 1; }
$l9 = (int)(($l6 < $l7));
$t121 = __loadI64((($l9) ? $l6 : $l8));
__storeI64($l15, $t121);
$l8 = ($l8 + ((((int)(($l6 >= $l7))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l6 = ($l6 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
do {
do {
$t122 = ($l6 !== $l7);
if ($t122) { break 1; }
$t123 = ($l8 === (($l5 + 8) & 0xFFFFFFFF));
if ($t123) { break 2; }
} while (false);
F73::run();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t124 = ($l6 === 0);
if ($t124) { break 1; }
__copy($__bloodpdfWoff2M, $l0, $l4, $l6);
} while (false);
$__bloodpdfWoff2G0 = ($l4 + 256) & 0xFFFFFFFF;
}
}
