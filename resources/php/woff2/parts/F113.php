<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F113 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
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
$l15 = ($__bloodpdfWoff2G0 - 96) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l15;
$l16 = 0;
$l17 = 0;
do {
$t0 = __loadI328U($l1 + 212);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
do {
do {
$l17 = $l9 & (($l5 + 4294967295) & 0xFFFFFFFF);
$t2 = ($l17 >= $l7);
if ($t2) { break 1; }
$l9 = $l9 & (($l5 + 4294967294) & 0xFFFFFFFF);
$t3 = ($l9 < $l7);
if ($t3) { break 2; }
F37::run($l9, $l7, 1188716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l17, $l7, 1188700);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t4 = __loadI328U((($l6 + $l9) & 0xFFFFFFFF));
$t5 = __loadI328U((($l2 + $t4) & 0xFFFFFFFF) + 256);
$t6 = __loadI328U((($l6 + $l17) & 0xFFFFFFFF));
$t7 = __loadI328U((($l2 + $t6) & 0xFFFFFFFF));
$l9 = $t5 | $t7;
$t8 = ($l9 > 63);
if ($t8) { break 1; }
$t9 = __loadI328U((($l1 + $l9) & 0xFFFFFFFF) + 20);
$l17 = $t9;
break 2;
} while (false);
F37::run($l9, 64, 1188732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = __loadI32($l3);
__storeI32($l3, ($t10 + $l12) & 0xFFFFFFFF);
$t11 = __loadI32($l1 + 4);
$t12 = __loadI32($l1);
$l3 = (int)(($t12 === 2));
$l18 = ($l3) ? 1 : $t11;
$t13 = __loadI32($l1 + 8);
$l19 = ($l3) ? 0 : $t13;
$l2 = ($l1 + 148) & 0xFFFFFFFF;
$l12 = ((($l10 + ($l11 ^ 4294967295)) & 0xFFFFFFFF) - $l14) & 0xFFFFFFFF;
$t14 = __loadI328U($l1 + 214);
$l20 = __mul32($t14, 41);
$l21 = ($l15 + 84) & 0xFFFFFFFF;
$t15 = __loadI32($l1 + 12);
$l22 = $t15;
$t16 = __loadI32($l1 + 16);
$l23 = $t16;
$t17 = __loadI328U($l1 + 213);
$l14 = $t17 & 255;
$t18 = __loadI328U($l1 + 215);
$l24 = $t18 & 255;
$l9 = 1;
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
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l11 = $l9 & 255;
$l9 = 0;
$l3 = $l17;
do {
do {
$t19 = $l11;
if ($t19 === 0) { break 1; } elseif ($t19 === 1) { break 2; } elseif ($t19 === 2) { break 1; } else { break 2; }
} while (false);
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l3 = $l16;
$l9 = $l3 & 255;
$t20 = ($l9 >= $l14);
if ($t20) { break 4; }
$l16 = ($l3 + 1) & 0xFFFFFFFF;
$t21 = ($l9 === ($l17 & 255));
if ($t21) { continue 1; }
break;
}
$l9 = 2;
} while (false);
F117::run(($l15 + 80) & 0xFFFFFFFF, $l1, $l3);
$t22 = __loadI32($l15 + 80);
$l25 = $t22;
$t23 = __loadI32($l15 + 84);
$t24 = F45::run($l25, $t23, $l13);
$l11 = $t24;
do {
do {
do {
$l3 = $l3 & 255;
$t25 = ($l3 > 63);
if ($t25) { break 1; }
$t26 = __loadI328U((($l2 + $l3) & 0xFFFFFFFF));
$l3 = $t26;
$t27 = ($l3 < $l24);
if ($t27) { break 2; }
$l3 = 121;
$l26 = 0;
break 3;
} while (false);
F37::run($l3, 64, 1191204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l20 + (__mul32($l3, 133))) & 0xFFFFFFFF;
$l26 = ($l3 + 133) & 0xFFFFFFFF;
$t28 = ($l26 > $l23);
if ($t28) { break 5; }
$l26 = ($l22 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t29 = __loadI32($l26);
$l3 = $t29;
} while (false);
$l3 = __mul32((((1 << ($l11 & 31)) & 0xFFFFFFFF) & 4294967294), $l3);
$t30 = (__s32($l12) < __s32($l3));
if ($t30) { break 3; }
$l12 = ($l12 - $l3) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F117::run(($l15 + 24) & 0xFFFFFFFF, $l1, $l17);
$t31 = __loadI32($l15 + 24);
$t32 = __loadI32($l15 + 28);
$t33 = F45::run($t31, $t32, $l13);
$l3 = $t33;
__storeI328($l0 + 4, 2);
__storeI32($l0, ($l3 & 255) ? 4294967285 : 4294967284);
break 17;
} while (false);
__storeI32($l15 + 52, $l19);
__storeI32($l15 + 48, $l18);
__storeI32($l15 + 44, 133);
__storeI32($l15 + 40, $l26);
$t34 = __loadI64($l21);
__storeI64($l15 + 28, $t34);
$t35 = __loadI32($l21 + 8);
__storeI32($l15 + 36, $t35);
__storeI32($l15 + 24, $l25);
$l3 = $l11 & 31;
$l2 = (__s32($l12) >> ($l3 & 31)) & 0xFFFFFFFF;
__storeI32($l15 + 60, $l2);
$l3 = $l12 & (((4294967295 << ($l3 & 31)) & 0xFFFFFFFF) ^ 4294967295);
__storeI32($l15 + 56, $l3);
do {
do {
do {
$t36 = ($l25 === 0);
if ($t36) { break 1; }
$t37 = __loadI32($l15 + 28);
$l16 = $t37;
$t38 = ($l16 < 41);
if ($t38) { break 5; }
do {
$l9 = ($l13 + 8) & 0xFFFFFFFF;
$t39 = ($l9 >= $l16);
if ($t39) { break 1; }
$t40 = __loadI32($l15 + 36);
$l16 = $t40;
do {
$t41 = __loadI32($l25 + 160);
$t42 = __loadI32((($l25 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = ((($t41 + (__mul32($l3, $l13))) & 0xFFFFFFFF) + $t42) & 0xFFFFFFFF;
$l9 = ($l3 + $l13) & 0xFFFFFFFF;
$t43 = ($l9 < $l3);
if ($t43) { break 1; }
$t44 = ($l9 <= $l16);
if ($t44) { break 4; }
} while (false);
F23::run($l3, $l9, $l16, 1050752);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l9, $l16, 1050736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t45 = ($l13 > 24);
if ($t45) { break 1; }
$t46 = __loadI32((($l13 << (2 & 31)) & 0xFFFFFFFF) + 1065272);
$l3 = ($t46 + (__mul32($l3, $l13))) & 0xFFFFFFFF;
$l16 = ($l3 + $l13) & 0xFFFFFFFF;
$t47 = ($l16 < $l3);
if ($t47) { break 6; }
$t48 = ($l16 >= 122785);
if ($t48) { break 6; }
$l1 = ($l3 + 1065397) & 0xFFFFFFFF;
break 3;
} while (false);
F37::run($l13, 25, 1050768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t49 = __loadI32($l15 + 32);
$l1 = ($t49 + $l3) & 0xFFFFFFFF;
} while (false);
do {
do {
$t50 = $l26;
if ($t50) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t51 = __loadI3216S($l26 + 16);
$l3 = $t51;
} while (false);
do {
$t52 = ($l2 === $l3);
if ($t52) { break 1; }
$t53 = ($l7 < $l5);
if ($t53) { break 5; }
$l9 = ($l6 + $l5) & 0xFFFFFFFF;
$l14 = ($l7 - $l5) & 0xFFFFFFFF;
do {
$t54 = ($l26 === 0);
if ($t54) { break 1; }
$t55 = __loadI32($l26 + 4);
$l3 = ((__mul32($l2, 3)) + $t55) & 0xFFFFFFFF;
$t56 = ($l3 >= $l19);
if ($t56) { break 7; }
$l16 = ($l3 + 1) & 0xFFFFFFFF;
$t57 = ($l16 >= $l19);
if ($t57) { break 8; }
$l17 = ($l3 + 2) & 0xFFFFFFFF;
$t58 = ($l17 >= $l19);
if ($t58) { break 9; }
$t59 = __loadI328U((($l18 + $l17) & 0xFFFFFFFF));
$l6 = $t59;
$t60 = __loadI328U((($l18 + $l16) & 0xFFFFFFFF));
$l24 = $t60;
$l7 = ($l15 + 40) & 0xFFFFFFFF;
$t61 = __loadI328U((($l18 + $l3) & 0xFFFFFFFF));
F42::run(($l15 + 16) & 0xFFFFFFFF, $l7, $t61);
do {
do {
do {
$t62 = __loadI32($l15 + 20);
$l3 = $t62;
$t63 = $l3;
if ($t63) { break 1; }
$l16 = 0;
break 2;
} while (false);
$t64 = __loadI32($l15 + 16);
$l17 = $t64;
$l16 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t65 = ($l14 === $l16);
if ($t65) { break 3; }
$t66 = __loadI328U((($l17 + $l16) & 0xFFFFFFFF));
__storeI328((($l9 + $l16) & 0xFFFFFFFF), $t66);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$t67 = ($l3 !== $l16);
if ($t67) { continue 1; }
break;
}
} while (false);
do {
do {
do {
$t68 = ($l24 < 10);
if ($t68) { break 1; }
$t69 = (((($l24 + 4294967284) & 0xFFFFFFFF) & 255) < 9);
if ($t69) { break 2; }
$l17 = $l13;
break 3;
} while (false);
$l17 = ($l13 - $l24) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = (($l24 + 4294967285) & 0xFFFFFFFF) & 255;
$t70 = (__s32($l13) < __s32($l3));
if ($t70) { break 15; }
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
$l17 = ($l13 - $l3) & 0xFFFFFFFF;
$l13 = $l17;
} while (false);
$t71 = (__s32($l17) < __s32(1));
if ($t71) { break 14; }
$l3 = 0;
$l12 = ($l14 - $l16) & 0xFFFFFFFF;
$l12 = (($l12 > $l14)) ? 0 : $l12;
$l11 = ($l9 + $l16) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t72 = ($l13 === $l3);
if ($t72) { break 2; }
$t73 = ($l12 === $l3);
if ($t73) { break 4; }
$t74 = __loadI328U((($l1 + $l3) & 0xFFFFFFFF));
__storeI328((($l11 + $l3) & 0xFFFFFFFF), $t74);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t75 = ($l17 !== $l3);
if ($t75) { continue 1; }
break;
}
$l13 = ($l16 + $l3) & 0xFFFFFFFF;
$l3 = ($l13 - $l17) & 0xFFFFFFFF;
$t76 = ($l14 < $l3);
if ($t76) { break 2; }
$l12 = ($l9 + $l3) & 0xFFFFFFFF;
$l16 = ($l14 - $l3) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t77 = ($l24 + 4294967286) & 0xFFFFFFFF;
if ($t77 === 0) { break 2; } elseif ($t77 === 1) { break 3; } else { break 1; }
} while (false);
$t78 = ($l24 + 4294967275) & 0xFFFFFFFF;
if ($t78 === 0) { break 3; } elseif ($t78 === 1) { break 4; } else { break 22; }
} while (false);
$t79 = F38::run($l12, $l16);
break 21;
} while (false);
$l3 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t80 = ($l16 < $l3);
if ($t80) { break 17; }
$t81 = F38::run(($l12 + $l3) & 0xFFFFFFFF, ($l16 - $l3) & 0xFFFFFFFF);
$l1 = $t81;
$l3 = ($l1 + $l3) & 0xFFFFFFFF;
$l17 = ($l17 - $l1) & 0xFFFFFFFF;
$t82 = (__s32($l17) <= __s32(0));
if ($t82) { break 21; }
continue 1;
}
} while (false);
$t83 = F43::run($l7, $l2);
$t84 = F44::run($l12, $l16, $l17, $t83);
break 19;
} while (false);
$t85 = F43::run($l7, $l2);
$l11 = $t85;
$l3 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t86 = ($l16 < $l3);
if ($t86) { break 16; }
$t87 = F44::run(($l12 + $l3) & 0xFFFFFFFF, ($l16 - $l3) & 0xFFFFFFFF, $l17, $l11);
$l1 = $t87;
$l3 = ($l1 + $l3) & 0xFFFFFFFF;
$l17 = ($l17 - $l1) & 0xFFFFFFFF;
$t88 = (__s32($l17) <= __s32(0));
if ($t88) { break 19; }
continue 1;
}
} while (false);
F37::run($l13, $l13, 1050864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l3, $l14, $l14, 1050800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run(($l16 + $l3) & 0xFFFFFFFF, $l14, 1050880);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l14, $l14, 1050896);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t89 = F36::run($l9, $l14, $l1, $l13, $l13, $l2);
$l13 = $t89;
break 14;
} while (false);
$l3 = ($l13 + $l5) & 0xFFFFFFFF;
$t90 = ($l3 < $l13);
if ($t90) { break 10; }
$t91 = ($l3 > $l7);
if ($t91) { break 10; }
$t92 = ($l13 === 0);
if ($t92) { break 14; }
__copy($__bloodpdfWoff2M, ($l6 + $l5) & 0xFFFFFFFF, $l1, $l13);
break 14;
} while (false);
F23::run($l3, $l26, $l23, 1191220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run(40, $l16, 1050720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l3, $l16, 122784, 1050784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l5, $l7, $l7, 1188748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l3, $l19, 1051056);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l16, $l19, 1051072);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l17, $l19, 1051088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l3, $l16, $l16, 1050816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l3, $l16, $l16, 1050832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run($l5, $l3, $l7, 1188764);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l16;
} while (false);
F42::run(($l15 + 8) & 0xFFFFFFFF, $l7, $l6);
$t93 = __loadI32($l15 + 12);
$l16 = $t93;
$t94 = ($l16 === 0);
if ($t94) { break 1; }
$t95 = __loadI32($l15 + 8);
$l3 = $t95;
$l17 = (($l13 > $l14)) ? $l13 : $l14;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t96 = ($l17 === $l13);
if ($t96) { break 2; }
$t97 = __loadI328U($l3);
__storeI328((($l9 + $l13) & 0xFFFFFFFF), $t97);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l16 = ($l16 + 4294967295) & 0xFFFFFFFF;
$t98 = $l16;
if ($t98) { continue 1; }
break 3;
}
} while (false);
F37::run($l17, $l14, 1050848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t99 = (__s32($l10) > __s32(120));
if ($t99) { break 1; }
$t100 = ($l13 === 0);
if ($t100) { break 3; }
} while (false);
$l3 = ($l13 + $l5) & 0xFFFFFFFF;
} while (false);
__storeI32($l0, $l3);
__storeI328($l0 + 4, (int)((__s32($l3) >= __s32($l8))));
$t101 = __loadI32($l4);
__storeI32($l4, ($t101 - $l13) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI328($l0 + 4, 2);
__storeI32($l0, 4294967285);
} while (false);
$__bloodpdfWoff2G0 = ($l15 + 96) & 0xFFFFFFFF;
}
}
