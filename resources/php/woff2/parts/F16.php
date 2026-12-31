<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F16 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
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
$l25 = 0;
$l26 = 0;
$l5 = ($__bloodpdfWoff2G0 - 96) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l5;
$t0 = __loadI32($l4 + 8);
$l6 = $t0;
$l7 = 0;
do {
do {
$t1 = F14::run($l4, (int)(($l1 === 1717793908)));
$l8 = $t1;
$t2 = (__s32($l8) < __s32(0));
if ($t2) { break 1; }
$l9 = 0;
do {
$t3 = $l8;
if ($t3) { break 1; }
$l7 = 1;
$l8 = 0;
break 3;
} while (false);
$t4 = F1::run($l8);
$l7 = $t4;
$t5 = $l7;
if ($t5) { break 2; }
$l7 = 1;
} while (false);
F7::run($l7, $l8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l5 + 20, 0);
__storeI32($l5 + 16, $l7);
__storeI32($l5 + 12, $l8);
__storeI3216($l5 + 56, 0);
__storeI32($l5 + 52, 0);
__storeI64($l5 + 44, 0);
__storeI64($l5 + 32, 0);
__storeI64($l5 + 24, 8589934592);
do {
do {
do {
do {
$t6 = ($l6 > 59652323);
if ($t6) { break 1; }
$t7 = ($l6 === 0);
if ($t7) { break 3; }
$l8 = __mul32($l6, 36);
$t8 = F1::run($l8);
$l10 = $t8;
$t9 = $l10;
if ($t9) { break 2; }
$l9 = 4;
} while (false);
F7::run($l9, $l8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 1;
$l8 = $l10;
do {
$t10 = ($l6 < 2);
if ($t10) { break 1; }
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l5 + 84) & 0xFFFFFFFF;
$l8 = $l10;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI64($l9, 0);
__storeI3216($l9 + 8, 0);
__storeI32($l5 + 80, 0);
__storeI64($l5 + 68, 0);
__storeI64($l5 + 60, 8589934592);
__copy($__bloodpdfWoff2M, $l8, ($l5 + 60) & 0xFFFFFFFF, 36);
$l8 = ($l8 + 36) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t11 = $l7;
if ($t11) { continue 1; }
break;
}
$l11 = $l6;
} while (false);
__copy($__bloodpdfWoff2M, $l8, ($l5 + 24) & 0xFFFFFFFF, 36);
$l12 = $l6;
break 2;
} while (false);
$l12 = 0;
F9::run(0, 2, 2, 2);
F136::run(($l5 + 36) & 0xFFFFFFFF);
$l10 = 4;
$l11 = 0;
} while (false);
do {
do {
$t12 = ($l1 === 1717793908);
if ($t12) { break 1; }
$t13 = __loadI32($l4 + 4);
$l13 = $t13;
$l14 = 0;
$l15 = 0;
break 2;
} while (false);
__storeI32($l5 + 60, 1717793908);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
$t14 = __loadI32($l4 + 12);
$l1 = $t14;
__storeI32($l5 + 60, ((($l1 ^ (__rotl32($l1, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l1, 32 - (8 & 31))));
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
__storeI32($l5 + 60, ((($l6 ^ (__rotl32($l6, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l6, 32 - (8 & 31))));
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
$l8 = 12;
do {
do {
$t15 = ($l1 === 65536);
if ($t15) { break 1; }
$t16 = ($l1 !== 131072);
if ($t16) { break 2; }
$l8 = 24;
} while (false);
$t17 = __loadI32($l4 + 4);
$l13 = $t17;
do {
$t18 = ($l6 === 0);
if ($t18) { break 1; }
$l9 = ($l6 << (5 & 31)) & 0xFFFFFFFF;
$l7 = ($l13 + 8) & 0xFFFFFFFF;
$l8 = ((($l6 << (2 & 31)) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32($l5 + 60, ((($l8 ^ (__rotl32($l8, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l8, 32 - (8 & 31))));
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
$t19 = __loadI32($l7);
$l8 = ((($l8 + (($t19 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l7 = ($l7 + 32) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967264) & 0xFFFFFFFF;
$t20 = $l9;
if ($t20) { continue 1; }
break;
}
} while (false);
do {
$t21 = ($l1 !== 131072);
if ($t21) { break 1; }
__storeI32($l5 + 60, 0);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
__storeI32($l5 + 60, 0);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
__storeI32($l5 + 60, 0);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
} while (false);
$t22 = __loadI32($l5 + 16);
$t23 = __loadI32($l5 + 20);
$l14 = $t23;
$t24 = F147::run($t22, $l14);
$l15 = $t24;
break 2;
} while (false);
F32::run(1191792, 163, 1191876);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t25 = ($l6 === 0);
if ($t25) { break 1; }
$l16 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l4 = ($l13 + (($l16 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t26 = __loadI3216U($l4 + 8);
$l7 = $t26;
$t27 = __loadI32($l4 + 28);
$l1 = $t27;
$l8 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l9 = $l8;
$l8 = ($l9 + 1) & 0xFFFFFFFF;
$t28 = $l7 >> ($l8 & 31);
if ($t28) { continue 1; }
break;
}
__storeI32($l5 + 60, $l1);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
__storeI3216($l5 + 60, (($l7 << (8 & 31)) & 0xFFFFFFFF) | ($l7 >> (8 & 31)));
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 2);
$l8 = (16 << (($l9 & 15) & 31)) & 0xFFFFFFFF;
__storeI3216($l5 + 60, (($l8 << (8 & 31)) & 0xFFFFFFFF) | (($l8 & 65280) >> (8 & 31)));
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 2);
__storeI3216($l5 + 60, (($l9 << (8 & 31)) & 0xFFFFFFFF) | (($l9 & 65280) >> (8 & 31)));
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 2);
$l8 = ((($l7 << (4 & 31)) & 0xFFFFFFFF) - $l8) & 0xFFFFFFFF;
__storeI3216($l5 + 60, (($l8 << (8 & 31)) & 0xFFFFFFFF) | (($l8 & 65280) >> (8 & 31)));
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 2);
$l17 = ($l10 + (__mul32($l16, 36))) & 0xFFFFFFFF;
do {
$t29 = __loadI32($l4 + 8);
$l8 = $t29;
$t30 = ($l8 === 0);
if ($t30) { break 1; }
$t31 = __loadI32($l4 + 4);
$l18 = $t31;
$l19 = ($l18 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = ($l17 + 12) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t32 = __loadI3216U($l18);
$l8 = $t32;
$t33 = ($l3 <= $l8);
if ($t33) { break 1; }
$t34 = __loadI32($l5 + 20);
$l21 = $t34;
$t35 = __loadI32((($l2 + (__mul32($l8, 24))) & 0xFFFFFFFF));
$l22 = $t35;
__storeI32($l5 + 60, $l22);
do {
$t36 = __loadI32($l20);
$l23 = $t36;
$t37 = ($l23 === 0);
if ($t37) { break 1; }
$t38 = __loadI32($l17 + 16);
$l24 = $t38;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t39 = __loadI3216U($l23 + 94);
$l25 = $t39;
$l26 = ($l25 << (2 & 31)) & 0xFFFFFFFF;
$l8 = 0;
$l9 = 4294967295;
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t40 = ($l26 !== $l8);
if ($t40) { break 1; }
$l9 = $l25;
break 3;
} while (false);
$l4 = ($l23 + $l8) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$t41 = __loadI32($l5 + 60);
$l7 = $t41;
$l1 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$t42 = __loadI32((($l4 + 4) & 0xFFFFFFFF));
$l7 = $t42;
$l7 = ((($l7 ^ (__rotl32($l7, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l7, 32 - (8 & 31)));
$l7 = (((int)(($l1 > $l7))) - ((int)(($l1 < $l7)))) & 0xFFFFFFFF;
$l7 = ((((int)((__s32($l7) > __s32(0)))) - ((int)((__s32($l7) < __s32(0))))) & 0xFFFFFFFF) & 255;
$t43 = ($l7 === 1);
if ($t43) { continue 1; }
break;
}
$t44 = ($l7 === 0);
if ($t44) { break 2; }
} while (false);
$t45 = ($l24 === 0);
if ($t45) { break 3; }
$l24 = ($l24 + 4294967295) & 0xFFFFFFFF;
$t46 = __loadI32((($l23 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 96);
$l23 = $t46;
continue 2;
} while (false);
break;
}
__storeI32((((($l23 + $l8) & 0xFFFFFFFF) + 44) & 0xFFFFFFFF), $l21);
break 9;
} while (false);
do {
do {
do {
do {
do {
$t47 = __loadI3216U($l23 + 94);
$l8 = $t47;
$t48 = ($l8 < 11);
if ($t48) { break 1; }
$l8 = 4;
$t49 = ($l9 < 5);
if ($t49) { break 2; }
$l7 = 5;
$l4 = 0;
$l8 = $l9;
$t50 = ($l9 + 4294967291) & 0xFFFFFFFF;
if ($t50 === 0) { break 2; } elseif ($t50 === 1) { break 4; } else { break 3; }
} while (false);
$l7 = ($l23 + 4) & 0xFFFFFFFF;
do {
$l4 = ($l9 + 1) & 0xFFFFFFFF;
$t51 = ($l4 > $l8);
if ($t51) { break 1; }
$l1 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$l4 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
do {
$l26 = ((($l8 - $l9) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$l24 = (int)(($l26 === 0));
$t52 = $l24;
if ($t52) { break 1; }
__copy($__bloodpdfWoff2M, ($l7 + $l4) & 0xFFFFFFFF, ($l7 + $l1) & 0xFFFFFFFF, $l26);
} while (false);
$t53 = $l24;
if ($t53) { break 1; }
$l24 = ($l23 + 48) & 0xFFFFFFFF;
__copy($__bloodpdfWoff2M, ($l24 + $l4) & 0xFFFFFFFF, ($l24 + $l1) & 0xFFFFFFFF, $l26);
} while (false);
$l9 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l23 + $l9) & 0xFFFFFFFF) + 48, $l21);
__storeI32((($l7 + $l9) & 0xFFFFFFFF), $l22);
__storeI3216($l23 + 94, ($l8 + 1) & 0xFFFFFFFF);
break 11;
} while (false);
__storeI32($l5 + 32, $l8);
__storeI32($l5 + 28, 0);
__storeI32($l5 + 24, $l23);
F101::run(($l5 + 60) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t54 = __loadI32($l5 + 60);
$l8 = $t54;
break 3;
} while (false);
$l4 = ($l9 + 4294967289) & 0xFFFFFFFF;
$l7 = 6;
} while (false);
__storeI32($l5 + 32, $l7);
__storeI32($l5 + 28, 0);
__storeI32($l5 + 24, $l23);
F101::run(($l5 + 60) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t55 = __loadI32($l5 + 68);
$l8 = $t55;
$l9 = $l4;
} while (false);
$l7 = ($l8 + 4) & 0xFFFFFFFF;
do {
$t56 = __loadI3216U($l8 + 94);
$l4 = $t56;
$t57 = ($l4 <= $l9);
if ($t57) { break 1; }
$l1 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$l23 = ($l1 + 4) & 0xFFFFFFFF;
do {
$l26 = ((($l4 - $l9) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$l24 = (int)(($l26 === 0));
$t58 = $l24;
if ($t58) { break 1; }
__copy($__bloodpdfWoff2M, ($l7 + $l23) & 0xFFFFFFFF, ($l7 + $l1) & 0xFFFFFFFF, $l26);
} while (false);
$t59 = $l24;
if ($t59) { break 1; }
$l24 = ($l8 + 48) & 0xFFFFFFFF;
__copy($__bloodpdfWoff2M, ($l24 + $l23) & 0xFFFFFFFF, ($l24 + $l1) & 0xFFFFFFFF, $l26);
} while (false);
$l9 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l8 + $l9) & 0xFFFFFFFF) + 48, $l21);
__storeI32((($l7 + $l9) & 0xFFFFFFFF), $l22);
__storeI3216($l8 + 94, ($l4 + 1) & 0xFFFFFFFF);
$t60 = __loadI32($l5 + 60);
$l7 = $t60;
$t61 = ($l7 === 0);
if ($t61) { break 7; }
$t62 = __loadI32($l5 + 68);
$l1 = $t62;
$t63 = __loadI32($l5 + 72);
$l8 = $t63;
$t64 = __loadI32($l5 + 76);
$l23 = $t64;
$t65 = __loadI32($l5 + 80);
$l26 = $t65;
$t66 = __loadI32($l7);
$l9 = $t66;
$t67 = ($l9 === 0);
if ($t67) { break 6; }
$t68 = __loadI32($l5 + 64);
$l4 = $t68;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t69 = ($l8 !== $l4);
if ($t69) { break 4; }
$t70 = __loadI3216U($l7 + 92);
$l8 = $t70;
$t71 = __loadI3216U($l9 + 94);
$t72 = ($t71 < 11);
if ($t72) { break 5; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l7 = 4;
do {
do {
do {
do {
$t73 = ($l8 < 5);
if ($t73) { break 1; }
$l24 = 5;
$l25 = 0;
$l7 = $l8;
$t74 = ($l8 + 4294967291) & 0xFFFFFFFF;
if ($t74 === 0) { break 1; } elseif ($t74 === 1) { break 3; } else { break 2; }
} while (false);
__storeI32($l5 + 32, $l7);
__storeI32($l5 + 28, $l4);
__storeI32($l5 + 24, $l9);
F103::run(($l5 + 60) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t75 = __loadI32($l5 + 60);
$l7 = $t75;
$l9 = $l7;
break 3;
} while (false);
$l25 = ($l8 + 4294967289) & 0xFFFFFFFF;
$l24 = 6;
} while (false);
__storeI32($l5 + 32, $l24);
__storeI32($l5 + 28, $l4);
__storeI32($l5 + 24, $l9);
F103::run(($l5 + 60) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
$t76 = __loadI32($l5 + 60);
$l7 = $t76;
$t77 = __loadI32($l5 + 68);
$l9 = $t77;
$l8 = $l25;
} while (false);
F102::run($l9, $l8, $l23, $l26, $l1);
$t78 = ($l7 === 0);
if ($t78) { break 8; }
$t79 = __loadI32($l5 + 80);
$l26 = $t79;
$t80 = __loadI32($l5 + 76);
$l23 = $t80;
$t81 = __loadI32($l5 + 72);
$l8 = $t81;
$t82 = __loadI32($l5 + 68);
$l1 = $t82;
$t83 = __loadI32($l5 + 64);
$l4 = $t83;
$t84 = __loadI32($l7);
$l9 = $t84;
$t85 = $l9;
if ($t85) { continue 1; }
break 7;
}
} while (false);
$t86 = F98::run();
$l8 = $t86;
__storeI3216($l8 + 94, 0);
__storeI32($l8, 0);
__storeI32($l17 + 16, 0);
__storeI32($l17 + 12, $l8);
$t87 = __loadI3216U($l8 + 94);
$l7 = $t87;
$t88 = ($l7 >= 11);
if ($t88) { break 4; }
__storeI3216($l8 + 94, ($l7 + 1) & 0xFFFFFFFF);
$l8 = ($l8 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l8 + 48, $l21);
__storeI32($l8 + 4, $l22);
break 6;
} while (false);
F37::run($l8, $l3, 1191776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F26::run(1053936, 53, 1053992);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F102::run($l9, $l8, $l23, $l26, $l1);
break 3;
} while (false);
F26::run(1191316, 32, 1191348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t89 = __loadI32($l20);
$l7 = $t89;
$t90 = ($l7 === 0);
if ($t90) { break 7; }
$t91 = __loadI32($l17 + 16);
F99::run($l5, $l7, $t91);
$t92 = __loadI32($l5);
$l7 = $t92;
$t93 = __loadI32($l5 + 4);
$l9 = $t93;
__storeI32($l17 + 16, $l9);
__storeI32($l17 + 12, $l7);
F104::run($l7, $l9, $l23, $l26, $l1, $l8);
} while (false);
$t94 = __loadI32($l17 + 20);
__storeI32($l17 + 20, ($t94 + 1) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 60, $l22);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
__storeI32($l5 + 60, 0);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
__storeI32($l5 + 60, 0);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
__storeI32($l5 + 60, 0);
F17::run(($l5 + 12) & 0xFFFFFFFF, ($l5 + 60) & 0xFFFFFFFF, 4);
$l18 = ($l18 + 2) & 0xFFFFFFFF;
$t95 = ($l18 !== $l19);
if ($t95) { continue 1; }
break;
}
} while (false);
$t96 = __loadI32($l5 + 20);
$l8 = $t96;
$t97 = ($l8 < $l14);
if ($t97) { break 4; }
$t98 = __loadI32($l5 + 16);
$t99 = F147::run(($t98 + $l14) & 0xFFFFFFFF, ($l8 - $l14) & 0xFFFFFFFF);
$l7 = $t99;
__storeI32($l17 + 24, $l7);
$l15 = ($l7 + $l15) & 0xFFFFFFFF;
$l14 = $l8;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$t100 = ($l16 !== $l6);
if ($t100) { continue 1; }
break;
}
} while (false);
$t101 = __loadI32($l5 + 20);
__storeI32($l0 + 8, $t101);
$t102 = __loadI64($l5 + 12);
__storeI64($l0, $t102);
__storeI32($l0 + 24, $l15);
__storeI32($l0 + 20, $l11);
__storeI32($l0 + 16, $l10);
__storeI32($l0 + 12, $l12);
$__bloodpdfWoff2G0 = ($l5 + 96) & 0xFFFFFFFF;
return;
} while (false);
F70::run(1189012);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l14, $l8, $l8, 1191760);
throw new \RuntimeException('wasm trap: unreachable');
}
}
