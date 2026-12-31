<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F1 {
public static function run($l0) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
do {
do {
$t0 = ($l0 < 245);
if ($t0) { break 1; }
$l1 = 0;
$t1 = __loadI32(0 + 1197376);
$l2 = ((((4294967248 - $t1) & 0xFFFFFFFF) & 4294967287) + 4294967293) & 0xFFFFFFFF;
$t2 = ($l0 >= ((($l2 < 4294967232)) ? $l2 : 4294967232));
if ($t2) { break 4; }
$l1 = ($l0 + 11) & 0xFFFFFFFF;
$l2 = $l1 & 4294967288;
$t3 = __loadI32(0 + 1197336);
$l3 = $t3;
$t4 = ($l3 === 0);
if ($t4) { break 3; }
$l4 = 31;
$t5 = ($l0 >= 16777205);
if ($t5) { break 2; }
$l0 = __clz32(($l1 >> (8 & 31)));
$l4 = ((((($l2 >> (((38 - $l0) & 0xFFFFFFFF) & 31)) & 1) - (($l0 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 62) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t6 = __loadI32(0 + 1197332);
$l5 = $t6;
$l2 = (($l0 < 11)) ? 16 : ((($l0 + 11) & 0xFFFFFFFF) & 504);
$l1 = $l2 >> (3 & 31);
$l0 = $l5 >> ($l1 & 31);
$t7 = (($l0 & 3) === 0);
if ($t7) { break 1; }
$l6 = ((($l0 ^ 4294967295) & 1) + $l1) & 0xFFFFFFFF;
$l0 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$l2 = ($l0 + 1197068) & 0xFFFFFFFF;
$t8 = __loadI32((($l0 + 1197076) & 0xFFFFFFFF));
$l1 = $t8;
$t9 = __loadI32($l1 + 8);
$l7 = $t9;
$t10 = ($l2 === $l7);
if ($t10) { break 2; }
__storeI32($l7 + 12, $l2);
__storeI32($l2 + 8, $l7);
break 3;
} while (false);
$t11 = __loadI32(0 + 1197340);
$t12 = ($l2 <= $t11);
if ($t12) { break 7; }
do {
$t13 = $l0;
if ($t13) { break 1; }
$t14 = __loadI32(0 + 1197336);
$l0 = $t14;
$t15 = ($l0 === 0);
if ($t15) { break 8; }
$t16 = __loadI32((((((__ctz32($l0)) << (2 & 31)) & 0xFFFFFFFF) + 1196924) & 0xFFFFFFFF));
$l7 = $t16;
$t17 = __loadI32($l7 + 4);
$l1 = (($t17 & 4294967288) - $l2) & 0xFFFFFFFF;
$l5 = $l7;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t18 = __loadI32($l7 + 16);
$l0 = $t18;
$t19 = $l0;
if ($t19) { break 1; }
$t20 = __loadI32($l7 + 20);
$l0 = $t20;
$t21 = ($l0 === 0);
if ($t21) { break 3; }
} while (false);
$t22 = __loadI32($l0 + 4);
$l7 = (($t22 & 4294967288) - $l2) & 0xFFFFFFFF;
$t23 = $l7;
$l7 = (int)(($l7 < $l1));
$l1 = ($l7) ? $t23 : $l1;
$l5 = ($l7) ? $l0 : $l5;
$l7 = $l0;
continue 1;
}
} while (false);
$t24 = __loadI32($l5 + 24);
$l4 = $t24;
do {
do {
do {
$t25 = __loadI32($l5 + 12);
$l0 = $t25;
$t26 = ($l0 !== $l5);
if ($t26) { break 1; }
$t27 = __loadI32($l5 + 20);
$l0 = $t27;
$t28 = __loadI32((($l5 + (($l0) ? 20 : 16)) & 0xFFFFFFFF));
$l7 = $t28;
$t29 = $l7;
if ($t29) { break 2; }
$l0 = 0;
break 3;
} while (false);
$t30 = __loadI32($l5 + 8);
$l7 = $t30;
__storeI32($l7 + 12, $l0);
__storeI32($l0 + 8, $l7);
break 2;
} while (false);
$l6 = ($l0) ? (($l5 + 20) & 0xFFFFFFFF) : (($l5 + 16) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l8 = $l6;
$l0 = $l7;
$t31 = __loadI32($l0 + 20);
$l7 = $t31;
$l6 = ($l7) ? (($l0 + 20) & 0xFFFFFFFF) : (($l0 + 16) & 0xFFFFFFFF);
$t32 = __loadI32((($l0 + (($l7) ? 20 : 16)) & 0xFFFFFFFF));
$l7 = $t32;
$t33 = $l7;
if ($t33) { continue 1; }
break;
}
__storeI32($l8, 0);
} while (false);
$t34 = ($l4 === 0);
if ($t34) { break 6; }
do {
do {
$t35 = __loadI32($l5 + 28);
$l7 = ((($t35 << (2 & 31)) & 0xFFFFFFFF) + 1196924) & 0xFFFFFFFF;
$t36 = __loadI32($l7);
$t37 = ($l5 === $t36);
if ($t37) { break 1; }
do {
$t38 = __loadI32($l4 + 16);
$t39 = ($t38 === $l5);
if ($t39) { break 1; }
__storeI32($l4 + 20, $l0);
$t40 = $l0;
if ($t40) { break 3; }
break 9;
} while (false);
__storeI32($l4 + 16, $l0);
$t41 = $l0;
if ($t41) { break 2; }
break 8;
} while (false);
__storeI32($l7, $l0);
$t42 = ($l0 === 0);
if ($t42) { break 6; }
} while (false);
__storeI32($l0 + 24, $l4);
do {
$t43 = __loadI32($l5 + 16);
$l7 = $t43;
$t44 = ($l7 === 0);
if ($t44) { break 1; }
__storeI32($l0 + 16, $l7);
__storeI32($l7 + 24, $l0);
} while (false);
$t45 = __loadI32($l5 + 20);
$l7 = $t45;
$t46 = ($l7 === 0);
if ($t46) { break 6; }
__storeI32($l0 + 20, $l7);
__storeI32($l7 + 24, $l0);
break 6;
} while (false);
do {
do {
$t47 = ($l0 << ($l1 & 31)) & 0xFFFFFFFF;
$l0 = (2 << ($l1 & 31)) & 0xFFFFFFFF;
$l8 = __ctz32(($t47 & ($l0 | ((0 - $l0) & 0xFFFFFFFF))));
$l1 = ($l8 << (3 & 31)) & 0xFFFFFFFF;
$l7 = ($l1 + 1197068) & 0xFFFFFFFF;
$t48 = __loadI32((($l1 + 1197076) & 0xFFFFFFFF));
$l0 = $t48;
$t49 = __loadI32($l0 + 8);
$l6 = $t49;
$t50 = ($l7 === $l6);
if ($t50) { break 1; }
__storeI32($l6 + 12, $l7);
__storeI32($l7 + 8, $l6);
break 2;
} while (false);
__storeI32(0 + 1197332, $l5 & (__rotl32(4294967294, $l8)));
} while (false);
__storeI32($l0 + 4, $l2 | 3);
$l7 = ($l1 - $l2) & 0xFFFFFFFF;
__storeI32((($l0 + $l1) & 0xFFFFFFFF), $l7);
$l5 = ($l0 + $l2) & 0xFFFFFFFF;
__storeI32($l5 + 4, $l7 | 1);
$t51 = __loadI32(0 + 1197340);
$l2 = $t51;
$t52 = ($l2 === 0);
if ($t52) { break 3; }
$t53 = __loadI32(0 + 1197348);
$l1 = $t53;
do {
do {
$t54 = __loadI32(0 + 1197332);
$l6 = $t54;
$l8 = (1 << (($l2 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t55 = $l6 & $l8;
if ($t55) { break 1; }
__storeI32(0 + 1197332, $l6 | $l8);
$l2 = (($l2 & 4294967288) + 1197068) & 0xFFFFFFFF;
$l6 = $l2;
break 2;
} while (false);
$l2 = $l2 & 4294967288;
$l6 = ($l2 + 1197068) & 0xFFFFFFFF;
$t56 = __loadI32((($l2 + 1197076) & 0xFFFFFFFF));
$l2 = $t56;
} while (false);
__storeI32($l6 + 8, $l1);
__storeI32($l2 + 12, $l1);
__storeI32($l1 + 12, $l6);
__storeI32($l1 + 8, $l2);
break 3;
} while (false);
__storeI32(0 + 1197332, $l5 & (__rotl32(4294967294, $l6)));
} while (false);
__storeI32($l1 + 4, $l0 | 3);
$l0 = ($l1 + $l0) & 0xFFFFFFFF;
$t57 = __loadI32($l0 + 4);
__storeI32($l0 + 4, $t57 | 1);
$s0 = ($l1 + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
__storeI32(0 + 1197348, $l5);
__storeI32(0 + 1197340, $l7);
$s0 = ($l0 + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
$t58 = __loadI32(0 + 1197336);
$t59 = __loadI32($l5 + 28);
__storeI32(0 + 1197336, $t58 & (__rotl32(4294967294, $t59)));
} while (false);
do {
do {
do {
$t60 = ($l1 < 16);
if ($t60) { break 1; }
__storeI32($l5 + 4, $l2 | 3);
$l7 = ($l5 + $l2) & 0xFFFFFFFF;
__storeI32($l7 + 4, $l1 | 1);
__storeI32((($l7 + $l1) & 0xFFFFFFFF), $l1);
$t61 = __loadI32(0 + 1197340);
$l6 = $t61;
$t62 = ($l6 === 0);
if ($t62) { break 2; }
$t63 = __loadI32(0 + 1197348);
$l0 = $t63;
do {
do {
$t64 = __loadI32(0 + 1197332);
$l8 = $t64;
$l4 = (1 << (($l6 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t65 = $l8 & $l4;
if ($t65) { break 1; }
__storeI32(0 + 1197332, $l8 | $l4);
$l6 = (($l6 & 4294967288) + 1197068) & 0xFFFFFFFF;
$l8 = $l6;
break 2;
} while (false);
$l6 = $l6 & 4294967288;
$l8 = ($l6 + 1197068) & 0xFFFFFFFF;
$t66 = __loadI32((($l6 + 1197076) & 0xFFFFFFFF));
$l6 = $t66;
} while (false);
__storeI32($l8 + 8, $l0);
__storeI32($l6 + 12, $l0);
__storeI32($l0 + 12, $l8);
__storeI32($l0 + 8, $l6);
break 2;
} while (false);
$l0 = ($l1 + $l2) & 0xFFFFFFFF;
__storeI32($l5 + 4, $l0 | 3);
$l0 = ($l5 + $l0) & 0xFFFFFFFF;
$t67 = __loadI32($l0 + 4);
__storeI32($l0 + 4, $t67 | 1);
break 2;
} while (false);
__storeI32(0 + 1197348, $l7);
__storeI32(0 + 1197340, $l1);
} while (false);
$l1 = ($l5 + 8) & 0xFFFFFFFF;
$t68 = ($l1 === 0);
if ($t68) { break 2; }
break 3;
} while (false);
$l1 = (0 - $l2) & 0xFFFFFFFF;
do {
do {
do {
do {
$t69 = __loadI32((((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1196924) & 0xFFFFFFFF));
$l5 = $t69;
$t70 = $l5;
if ($t70) { break 1; }
$l7 = 0;
$l0 = 0;
break 2;
} while (false);
$l7 = 0;
$l6 = ($l2 << (((($l4 === 31)) ? 0 : ((25 - ($l4 >> (1 & 31))) & 0xFFFFFFFF)) & 31)) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$l5 = $l5;
$t71 = __loadI32($l5 + 4);
$l8 = $t71 & 4294967288;
$t72 = ($l8 < $l2);
if ($t72) { break 1; }
$l8 = ($l8 - $l2) & 0xFFFFFFFF;
$t73 = ($l8 >= $l1);
if ($t73) { break 1; }
$l7 = $l5;
$l1 = $l8;
$t74 = $l8;
if ($t74) { break 1; }
$l1 = 0;
$l0 = $l5;
$l7 = $l5;
break 4;
} while (false);
$t75 = __loadI32($l5 + 20);
$l8 = $t75;
$t76 = __loadI32((($l5 + (($l6 >> (29 & 31)) & 4)) & 0xFFFFFFFF) + 16);
$l5 = $t76;
$l0 = ($l8) ? ((($l8 !== $l5)) ? $l8 : $l0) : $l0;
$l6 = ($l6 << (1 & 31)) & 0xFFFFFFFF;
$t77 = $l5;
if ($t77) { continue 1; }
break;
}
} while (false);
do {
$t78 = $l0 | $l7;
if ($t78) { break 1; }
$l7 = 0;
$l0 = (2 << ($l4 & 31)) & 0xFFFFFFFF;
$l0 = ($l0 | ((0 - $l0) & 0xFFFFFFFF)) & $l3;
$t79 = ($l0 === 0);
if ($t79) { break 4; }
$t80 = __loadI32((((((__ctz32($l0)) << (2 & 31)) & 0xFFFFFFFF) + 1196924) & 0xFFFFFFFF));
$l0 = $t80;
} while (false);
$t81 = ($l0 === 0);
if ($t81) { break 2; }
} while (false);
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t82 = __loadI32($l0 + 4);
$l6 = $t82 & 4294967288;
$l5 = ($l6 - $l2) & 0xFFFFFFFF;
$l8 = (($l5 < $l1)) ? $l5 : $l1;
$l6 = (int)(($l6 < $l2));
$l4 = (($l5 >= $l1)) ? $l7 : $l0;
do {
$t83 = __loadI32($l0 + 16);
$l5 = $t83;
$t84 = $l5;
if ($t84) { break 1; }
$t85 = __loadI32($l0 + 20);
$l5 = $t85;
} while (false);
$l1 = ($l6) ? $l1 : $l8;
$l7 = ($l6) ? $l7 : $l4;
$l0 = $l5;
$t86 = $l5;
if ($t86) { continue 1; }
break;
}
} while (false);
$t87 = ($l7 === 0);
if ($t87) { break 1; }
do {
$t88 = __loadI32(0 + 1197340);
$l0 = $t88;
$t89 = ($l0 < $l2);
if ($t89) { break 1; }
$t90 = ($l1 >= (($l0 - $l2) & 0xFFFFFFFF));
if ($t90) { break 2; }
} while (false);
$t91 = __loadI32($l7 + 24);
$l4 = $t91;
do {
do {
do {
$t92 = __loadI32($l7 + 12);
$l0 = $t92;
$t93 = ($l0 !== $l7);
if ($t93) { break 1; }
$t94 = __loadI32($l7 + 20);
$l0 = $t94;
$t95 = __loadI32((($l7 + (($l0) ? 20 : 16)) & 0xFFFFFFFF));
$l5 = $t95;
$t96 = $l5;
if ($t96) { break 2; }
$l0 = 0;
break 3;
} while (false);
$t97 = __loadI32($l7 + 8);
$l5 = $t97;
__storeI32($l5 + 12, $l0);
__storeI32($l0 + 8, $l5);
break 2;
} while (false);
$l6 = ($l0) ? (($l7 + 20) & 0xFFFFFFFF) : (($l7 + 16) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l8 = $l6;
$l0 = $l5;
$t98 = __loadI32($l0 + 20);
$l5 = $t98;
$l6 = ($l5) ? (($l0 + 20) & 0xFFFFFFFF) : (($l0 + 16) & 0xFFFFFFFF);
$t99 = __loadI32((($l0 + (($l5) ? 20 : 16)) & 0xFFFFFFFF));
$l5 = $t99;
$t100 = $l5;
if ($t100) { continue 1; }
break;
}
__storeI32($l8, 0);
} while (false);
do {
$t101 = ($l4 === 0);
if ($t101) { break 1; }
do {
do {
do {
$t102 = __loadI32($l7 + 28);
$l5 = ((($t102 << (2 & 31)) & 0xFFFFFFFF) + 1196924) & 0xFFFFFFFF;
$t103 = __loadI32($l5);
$t104 = ($l7 === $t103);
if ($t104) { break 1; }
do {
$t105 = __loadI32($l4 + 16);
$t106 = ($t105 === $l7);
if ($t106) { break 1; }
__storeI32($l4 + 20, $l0);
$t107 = $l0;
if ($t107) { break 3; }
break 5;
} while (false);
__storeI32($l4 + 16, $l0);
$t108 = $l0;
if ($t108) { break 2; }
break 4;
} while (false);
__storeI32($l5, $l0);
$t109 = ($l0 === 0);
if ($t109) { break 2; }
} while (false);
__storeI32($l0 + 24, $l4);
do {
$t110 = __loadI32($l7 + 16);
$l5 = $t110;
$t111 = ($l5 === 0);
if ($t111) { break 1; }
__storeI32($l0 + 16, $l5);
__storeI32($l5 + 24, $l0);
} while (false);
$t112 = __loadI32($l7 + 20);
$l5 = $t112;
$t113 = ($l5 === 0);
if ($t113) { break 2; }
__storeI32($l0 + 20, $l5);
__storeI32($l5 + 24, $l0);
break 2;
} while (false);
$t114 = __loadI32(0 + 1197336);
$t115 = __loadI32($l7 + 28);
__storeI32(0 + 1197336, $t114 & (__rotl32(4294967294, $t115)));
} while (false);
do {
do {
$t116 = ($l1 < 16);
if ($t116) { break 1; }
__storeI32($l7 + 4, $l2 | 3);
$l0 = ($l7 + $l2) & 0xFFFFFFFF;
__storeI32($l0 + 4, $l1 | 1);
__storeI32((($l0 + $l1) & 0xFFFFFFFF), $l1);
do {
$t117 = ($l1 < 256);
if ($t117) { break 1; }
F96::run($l0, $l1);
break 3;
} while (false);
do {
do {
$t118 = __loadI32(0 + 1197332);
$l5 = $t118;
$l6 = (1 << (($l1 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t119 = $l5 & $l6;
if ($t119) { break 1; }
__storeI32(0 + 1197332, $l5 | $l6);
$l1 = (($l1 & 248) + 1197068) & 0xFFFFFFFF;
$l5 = $l1;
break 2;
} while (false);
$l1 = $l1 & 248;
$l5 = ($l1 + 1197068) & 0xFFFFFFFF;
$t120 = __loadI32((($l1 + 1197076) & 0xFFFFFFFF));
$l1 = $t120;
} while (false);
__storeI32($l5 + 8, $l0);
__storeI32($l1 + 12, $l0);
__storeI32($l0 + 12, $l5);
__storeI32($l0 + 8, $l1);
break 2;
} while (false);
$l0 = ($l1 + $l2) & 0xFFFFFFFF;
__storeI32($l7 + 4, $l0 | 3);
$l0 = ($l7 + $l0) & 0xFFFFFFFF;
$t121 = __loadI32($l0 + 4);
__storeI32($l0 + 4, $t121 | 1);
} while (false);
$l1 = ($l7 + 8) & 0xFFFFFFFF;
$t122 = $l1;
if ($t122) { break 2; }
} while (false);
do {
do {
do {
$t123 = __loadI32(0 + 1197340);
$l0 = $t123;
$t124 = ($l0 >= $l2);
if ($t124) { break 1; }
do {
$t125 = __loadI32(0 + 1197344);
$l0 = $t125;
$t126 = ($l0 > $l2);
if ($t126) { break 1; }
$l1 = 0;
$t127 = __loadI32(0 + 1197376);
$l0 = $t127;
$l0 = (((($l2 + $l0) & 0xFFFFFFFF) + 47) & 0xFFFFFFFF) & ((0 - $l0) & 0xFFFFFFFF);
$t128 = ($l0 === 0);
if ($t128) { break 3; }
$t129 = __loadI328U(0 + 3294536);
$l7 = $t129;
__storeI328(0 + 3294536, 1);
$l5 = 3294560;
$t130 = (3342336 <= 3294560);
if ($t130) { break 3; }
$t131 = ($l0 > ((3342336 - 3294560) & 0xFFFFFFFF));
if ($t131) { break 3; }
$t132 = $l7 & 255;
if ($t132) { break 3; }
$l8 = (3342336 - 3294560) & 0xFFFFFFFF;
break 4;
} while (false);
$l1 = ($l0 - $l2) & 0xFFFFFFFF;
__storeI32(0 + 1197344, $l1);
$t133 = __loadI32(0 + 1197352);
$l0 = $t133;
$l7 = ($l0 + $l2) & 0xFFFFFFFF;
__storeI32(0 + 1197352, $l7);
__storeI32($l7 + 4, $l1 | 1);
__storeI32($l0 + 4, $l2 | 3);
$l1 = ($l0 + 8) & 0xFFFFFFFF;
break 4;
} while (false);
$t134 = __loadI32(0 + 1197348);
$l1 = $t134;
do {
do {
$l7 = ($l0 - $l2) & 0xFFFFFFFF;
$t135 = ($l7 > 15);
if ($t135) { break 1; }
__storeI32(0 + 1197348, 0);
__storeI32(0 + 1197340, 0);
__storeI32($l1 + 4, $l0 | 3);
$l0 = ($l1 + $l0) & 0xFFFFFFFF;
$t136 = __loadI32($l0 + 4);
__storeI32($l0 + 4, $t136 | 1);
break 2;
} while (false);
__storeI32(0 + 1197340, $l7);
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
__storeI32(0 + 1197348, $l5);
__storeI32($l5 + 4, $l7 | 1);
__storeI32((($l1 + $l0) & 0xFFFFFFFF), $l7);
__storeI32($l1 + 4, $l2 | 3);
} while (false);
$s0 = ($l1 + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
$l7 = (($l0 >> (16 & 31)) + ((int)((($l0 & 65535) !== 0)))) & 0xFFFFFFFF;
$t137 = __grow($__bloodpdfWoff2M, $l7);
$l0 = $t137;
$t138 = ($l0 === 4294967295);
if ($t138) { break 2; }
$l1 = 0;
$l5 = ($l0 << (16 & 31)) & 0xFFFFFFFF;
$t139 = ($l5 === 0);
if ($t139) { break 2; }
$l0 = ($l7 << (16 & 31)) & 0xFFFFFFFF;
$l8 = (($l5 === ((0 - $l0) & 0xFFFFFFFF))) ? (($l0 + 4294967280) & 0xFFFFFFFF) : $l0;
} while (false);
$t140 = __loadI32(0 + 1197356);
$l0 = ($t140 + $l8) & 0xFFFFFFFF;
__storeI32(0 + 1197356, $l0);
$t141 = __loadI32(0 + 1197360);
$l1 = $t141;
__storeI32(0 + 1197360, (($l1 > $l0)) ? $l1 : $l0);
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
$t142 = __loadI32(0 + 1197352);
$l1 = $t142;
$t143 = ($l1 === 0);
if ($t143) { break 1; }
$l0 = 1197052;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t144 = __loadI32($l0);
$l7 = $t144;
$t145 = __loadI32($l0 + 4);
$l6 = $t145;
$t146 = ($l5 === (($l7 + $l6) & 0xFFFFFFFF));
if ($t146) { break 3; }
$t147 = __loadI32($l0 + 8);
$l0 = $t147;
$t148 = $l0;
if ($t148) { continue 1; }
break 4;
}
} while (false);
$t149 = __loadI32(0 + 1197368);
$l0 = $t149;
$t150 = ($l0 === 0);
if ($t150) { break 6; }
$t151 = ($l5 < $l0);
if ($t151) { break 6; }
break 8;
} while (false);
$t152 = ($l1 >= $l5);
if ($t152) { break 1; }
$t153 = ($l7 > $l1);
if ($t153) { break 1; }
$t154 = __loadI32($l0 + 12);
$t155 = ($t154 === 0);
if ($t155) { break 2; }
} while (false);
$t156 = __loadI32(0 + 1197368);
$l0 = $t156;
__storeI32(0 + 1197368, (($l0 < $l5)) ? $l0 : $l5);
$l7 = ($l5 + $l8) & 0xFFFFFFFF;
$l0 = 1197052;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t157 = __loadI32($l0);
$l6 = $t157;
$t158 = ($l6 === $l7);
if ($t158) { break 2; }
$t159 = __loadI32($l0 + 8);
$l0 = $t159;
$t160 = $l0;
if ($t160) { continue 1; }
break 3;
}
} while (false);
$t161 = __loadI32($l0 + 12);
$t162 = ($t161 === 0);
if ($t162) { break 2; }
} while (false);
$l0 = 1197052;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$t163 = __loadI32($l0);
$l7 = $t163;
$t164 = ($l7 > $l1);
if ($t164) { break 1; }
$t165 = __loadI32($l0 + 4);
$l7 = ($l7 + $t165) & 0xFFFFFFFF;
$t166 = ($l1 < $l7);
if ($t166) { break 4; }
} while (false);
$t167 = __loadI32($l0 + 8);
$l0 = $t167;
continue 1;
}
} while (false);
__storeI32($l0, $l5);
$t168 = __loadI32($l0 + 4);
__storeI32($l0 + 4, ($t168 + $l8) & 0xFFFFFFFF);
$l5 = (((($l5 + 15) & 0xFFFFFFFF) & 4294967288) + 4294967288) & 0xFFFFFFFF;
__storeI32($l5 + 4, $l2 | 3);
$l7 = (((($l6 + 15) & 0xFFFFFFFF) & 4294967288) + 4294967288) & 0xFFFFFFFF;
$l0 = ($l5 + $l2) & 0xFFFFFFFF;
$l1 = ($l7 - $l0) & 0xFFFFFFFF;
$t169 = __loadI32(0 + 1197352);
$t170 = ($l7 === $t169);
if ($t170) { break 3; }
$t171 = __loadI32(0 + 1197348);
$t172 = ($l7 === $t171);
if ($t172) { break 4; }
do {
$t173 = __loadI32($l7 + 4);
$l2 = $t173;
$t174 = (($l2 & 3) !== 1);
if ($t174) { break 1; }
$l2 = $l2 & 4294967288;
F29::run($l7, $l2);
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$l7 = ($l7 + $l2) & 0xFFFFFFFF;
$t175 = __loadI32($l7 + 4);
$l2 = $t175;
} while (false);
__storeI32($l7 + 4, $l2 & 4294967294);
__storeI32($l0 + 4, $l1 | 1);
__storeI32((($l0 + $l1) & 0xFFFFFFFF), $l1);
do {
$t176 = ($l1 < 256);
if ($t176) { break 1; }
F96::run($l0, $l1);
break 7;
} while (false);
do {
do {
$t177 = __loadI32(0 + 1197332);
$l2 = $t177;
$l7 = (1 << (($l1 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t178 = $l2 & $l7;
if ($t178) { break 1; }
__storeI32(0 + 1197332, $l2 | $l7);
$l1 = (($l1 & 248) + 1197068) & 0xFFFFFFFF;
$l2 = $l1;
break 2;
} while (false);
$l1 = $l1 & 248;
$l2 = ($l1 + 1197068) & 0xFFFFFFFF;
$t179 = __loadI32((($l1 + 1197076) & 0xFFFFFFFF));
$l1 = $t179;
} while (false);
__storeI32($l2 + 8, $l0);
__storeI32($l1 + 12, $l0);
__storeI32($l0 + 12, $l2);
__storeI32($l0 + 8, $l1);
break 6;
} while (false);
$l0 = (($l5 + 15) & 0xFFFFFFFF) & 4294967288;
$l6 = ($l0 + 4294967288) & 0xFFFFFFFF;
__storeI32(0 + 1197352, $l6);
$t180 = ($l5 - $l0) & 0xFFFFFFFF;
$l0 = ($l8 + 4294967256) & 0xFFFFFFFF;
$l4 = ((($t180 + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI32(0 + 1197344, $l4);
__storeI32($l6 + 4, $l4 | 1);
__storeI32((($l5 + $l0) & 0xFFFFFFFF) + 4, 40);
__storeI32(0 + 1197364, 2097152);
$l0 = (((($l7 + 4294967264) & 0xFFFFFFFF) & 4294967288) + 4294967288) & 0xFFFFFFFF;
$l6 = (($l0 < (($l1 + 16) & 0xFFFFFFFF))) ? $l1 : $l0;
__storeI32($l6 + 4, 27);
$t181 = __loadI64(0 + 1197052);
$l9 = $t181;
$t182 = __loadI64(0 + 1197060);
__storeI64((($l6 + 16) & 0xFFFFFFFF), $t182);
$l0 = ($l6 + 8) & 0xFFFFFFFF;
__storeI64($l0, $l9);
__storeI32(0 + 1197056, $l8);
__storeI32(0 + 1197052, $l5);
__storeI32(0 + 1197060, $l0);
__storeI32(0 + 1197064, 0);
$l0 = ($l6 + 28) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32($l0, 7);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t183 = ($l0 < $l7);
if ($t183) { continue 1; }
break;
}
$t184 = ($l6 === $l1);
if ($t184) { break 7; }
$t185 = __loadI32($l6 + 4);
__storeI32($l6 + 4, $t185 & 4294967294);
$l0 = ($l6 - $l1) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l0 | 1);
__storeI32($l6, $l0);
do {
$t186 = ($l0 < 256);
if ($t186) { break 1; }
F96::run($l1, $l0);
break 8;
} while (false);
do {
do {
$t187 = __loadI32(0 + 1197332);
$l7 = $t187;
$l5 = (1 << (($l0 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t188 = $l7 & $l5;
if ($t188) { break 1; }
__storeI32(0 + 1197332, $l7 | $l5);
$l0 = (($l0 & 248) + 1197068) & 0xFFFFFFFF;
$l7 = $l0;
break 2;
} while (false);
$l0 = $l0 & 248;
$l7 = ($l0 + 1197068) & 0xFFFFFFFF;
$t189 = __loadI32((($l0 + 1197076) & 0xFFFFFFFF));
$l0 = $t189;
} while (false);
__storeI32($l7 + 8, $l1);
__storeI32($l0 + 12, $l1);
__storeI32($l1 + 12, $l7);
__storeI32($l1 + 8, $l0);
break 7;
} while (false);
__storeI32($l0 + 4, ($l6 + $l8) & 0xFFFFFFFF);
$t190 = __loadI32(0 + 1197352);
$l0 = $t190;
$l1 = (($l0 + 15) & 0xFFFFFFFF) & 4294967288;
$l7 = ($l1 + 4294967288) & 0xFFFFFFFF;
__storeI32(0 + 1197352, $l7);
$t191 = __loadI32(0 + 1197344);
$t192 = ($l0 - $l1) & 0xFFFFFFFF;
$l1 = ($t191 + $l8) & 0xFFFFFFFF;
$l5 = ((($t192 + $l1) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI32(0 + 1197344, $l5);
__storeI32($l7 + 4, $l5 | 1);
__storeI32((($l0 + $l1) & 0xFFFFFFFF) + 4, 40);
__storeI32(0 + 1197364, 2097152);
break 6;
} while (false);
__storeI32(0 + 1197352, $l0);
$t193 = __loadI32(0 + 1197344);
$l1 = ($t193 + $l1) & 0xFFFFFFFF;
__storeI32(0 + 1197344, $l1);
__storeI32($l0 + 4, $l1 | 1);
break 3;
} while (false);
__storeI32(0 + 1197348, $l0);
$t194 = __loadI32(0 + 1197340);
$l1 = ($t194 + $l1) & 0xFFFFFFFF;
__storeI32(0 + 1197340, $l1);
__storeI32($l0 + 4, $l1 | 1);
__storeI32((($l0 + $l1) & 0xFFFFFFFF), $l1);
break 2;
} while (false);
__storeI32(0 + 1197368, $l5);
break 2;
} while (false);
$s0 = ($l5 + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
__storeI32(0 + 1197056, $l8);
__storeI32(0 + 1197052, $l5);
__storeI32(0 + 1197080, 1197068);
__storeI32(0 + 1197088, 1197076);
__storeI32(0 + 1197076, 1197068);
__storeI32(0 + 1197096, 1197084);
__storeI32(0 + 1197084, 1197076);
__storeI32(0 + 1197104, 1197092);
__storeI32(0 + 1197092, 1197084);
__storeI32(0 + 1197112, 1197100);
__storeI32(0 + 1197100, 1197092);
__storeI32(0 + 1197120, 1197108);
__storeI32(0 + 1197108, 1197100);
__storeI32(0 + 1197128, 1197116);
__storeI32(0 + 1197116, 1197108);
__storeI32(0 + 1197136, 1197124);
__storeI32(0 + 1197124, 1197116);
$t195 = __loadI32(0 + 1197380);
$l0 = $t195;
__storeI32(0 + 1197372, ($l0) ? $l0 : 4294967295);
__storeI32(0 + 1197064, 0);
__storeI32(0 + 1197144, 1197132);
__storeI32(0 + 1197132, 1197124);
__storeI32(0 + 1197140, 1197132);
__storeI32(0 + 1197152, 1197140);
__storeI32(0 + 1197148, 1197140);
__storeI32(0 + 1197160, 1197148);
__storeI32(0 + 1197156, 1197148);
__storeI32(0 + 1197168, 1197156);
__storeI32(0 + 1197164, 1197156);
__storeI32(0 + 1197176, 1197164);
__storeI32(0 + 1197172, 1197164);
__storeI32(0 + 1197184, 1197172);
__storeI32(0 + 1197180, 1197172);
__storeI32(0 + 1197192, 1197180);
__storeI32(0 + 1197200, 1197188);
__storeI32(0 + 1197188, 1197180);
__storeI32(0 + 1197196, 1197188);
__storeI32(0 + 1197208, 1197196);
__storeI32(0 + 1197216, 1197204);
__storeI32(0 + 1197204, 1197196);
__storeI32(0 + 1197212, 1197204);
__storeI32(0 + 1197224, 1197212);
__storeI32(0 + 1197220, 1197212);
__storeI32(0 + 1197232, 1197220);
__storeI32(0 + 1197228, 1197220);
__storeI32(0 + 1197240, 1197228);
__storeI32(0 + 1197236, 1197228);
__storeI32(0 + 1197248, 1197236);
__storeI32(0 + 1197244, 1197236);
__storeI32(0 + 1197256, 1197244);
__storeI32(0 + 1197252, 1197244);
__storeI32(0 + 1197264, 1197252);
__storeI32(0 + 1197260, 1197252);
__storeI32(0 + 1197272, 1197260);
__storeI32(0 + 1197268, 1197260);
__storeI32(0 + 1197280, 1197268);
__storeI32(0 + 1197288, 1197276);
__storeI32(0 + 1197276, 1197268);
__storeI32(0 + 1197296, 1197284);
__storeI32(0 + 1197284, 1197276);
__storeI32(0 + 1197304, 1197292);
__storeI32(0 + 1197292, 1197284);
__storeI32(0 + 1197312, 1197300);
__storeI32(0 + 1197300, 1197292);
__storeI32(0 + 1197320, 1197308);
__storeI32(0 + 1197308, 1197300);
__storeI32(0 + 1197328, 1197316);
__storeI32(0 + 1197316, 1197308);
$l0 = (($l5 + 15) & 0xFFFFFFFF) & 4294967288;
$l1 = ($l0 + 4294967288) & 0xFFFFFFFF;
__storeI32(0 + 1197352, $l1);
__storeI32(0 + 1197324, 1197316);
$t196 = ($l5 - $l0) & 0xFFFFFFFF;
$l0 = ($l8 + 4294967256) & 0xFFFFFFFF;
$l7 = ((($t196 + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
__storeI32(0 + 1197344, $l7);
__storeI32($l1 + 4, $l7 | 1);
__storeI32((($l5 + $l0) & 0xFFFFFFFF) + 4, 40);
__storeI32(0 + 1197364, 2097152);
} while (false);
$l1 = 0;
$t197 = __loadI32(0 + 1197344);
$l0 = $t197;
$t198 = ($l0 <= $l2);
if ($t198) { break 1; }
$l1 = ($l0 - $l2) & 0xFFFFFFFF;
__storeI32(0 + 1197344, $l1);
$t199 = __loadI32(0 + 1197352);
$l0 = $t199;
$l7 = ($l0 + $l2) & 0xFFFFFFFF;
__storeI32(0 + 1197352, $l7);
__storeI32($l7 + 4, $l1 | 1);
__storeI32($l0 + 4, $l2 | 3);
$s0 = ($l0 + 8) & 0xFFFFFFFF;
return $s0;
} while (false);
return $l1;
}
}
