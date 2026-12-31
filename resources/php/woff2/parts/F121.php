<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F121 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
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
$l6 = ($__bloodpdfWoff2G0 - 48) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l6;
$l7 = ($l3 + 3194) & 0xFFFFFFFF;
$l8 = ($l3 + 936) & 0xFFFFFFFF;
$t0 = __loadI328U($l3 + 3195);
$l9 = $t0;
$t1 = __loadI32($l2);
$l10 = $t1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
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
$t2 = $l9 & 255;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
$t3 = F53::run($l7, $l8, $l1, $l4, $l5);
$t4 = ($t3 === 1);
if ($t4) { break 5; }
break 15;
} while (false);
$t5 = __loadI32($l3 + 936);
$l11 = $t5;
do {
do {
$t6 = __loadI32($l3 + 940);
$l12 = $t6;
$t7 = ($l12 <= 4);
if ($t7) { break 1; }
$l13 = $l12;
break 2;
} while (false);
$l9 = 2;
$t8 = __loadI32($l3 + 948);
$l13 = $t8;
$t9 = ($l13 === 0);
if ($t9) { break 16; }
$t10 = __loadI32($l3 + 944);
$l14 = $t10;
$t11 = ($l14 >= $l5);
if ($t11) { break 16; }
__storeI32($l3 + 948, ($l13 + 4294967295) & 0xFFFFFFFF);
__storeI32($l3 + 944, ($l14 + 1) & 0xFFFFFFFF);
$l13 = $l12 | 8;
$t12 = __loadI328U((($l4 + $l14) & 0xFFFFFFFF));
$l11 = (($t12 << ($l12 & 31)) & 0xFFFFFFFF) | $l11;
} while (false);
$l9 = 2;
__storeI328($l3 + 3195, 2);
$l12 = $l11 & 1;
__storeI32($l3 + 940, ($l13 + (($l12) ? 4294967291 : 4294967295)) & 0xFFFFFFFF);
__storeI32($l3 + 936, $l11 >> ((($l12) ? 5 : 1) & 31));
__storeI32($l3 + 2892, ((0 - $l12) & 0xFFFFFFFF) & (((($l11 >> (1 & 31)) & 15) + 1) & 0xFFFFFFFF));
continue 12;
} while (false);
$t13 = F122::run($l3);
$t14 = $t13;
if ($t14) { break 4; }
break 12;
} while (false);
$t15 = __loadI32($l2 + 4);
$l9 = $t15;
$t16 = ($l0 > $l9);
if ($t16) { break 6; }
$t17 = __loadI32($l3 + 2892);
$l15 = $t17;
$t18 = __loadI32($l3 + 908);
$l16 = $t18;
$t19 = __loadI32($l3 + 904);
$l17 = $t19;
$t20 = __loadI32($l3 + 2888);
$l18 = $t20;
$t21 = __loadI32($l3 + 2896);
$l9 = $t21;
__storeI32($l6 + 32, $l9);
$l19 = (int)(($l18 < $l0));
$l9 = (int)(($l9 !== 65535));
$t22 = $l9;
if ($t22) { break 4; }
$t23 = ($l18 < $l0);
if ($t23) { break 4; }
break 9;
} while (false);
$t24 = __loadI32($l3 + 936);
$l11 = $t24;
do {
$t25 = __loadI32($l3 + 940);
$l9 = $t25;
$t26 = ($l9 === 0);
if ($t26) { break 1; }
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
break 8;
} while (false);
$t27 = __loadI32($l3 + 948);
$l12 = $t27;
$t28 = ($l12 === 0);
if ($t28) { break 6; }
$t29 = __loadI32($l3 + 944);
$l9 = $t29;
$t30 = ($l9 >= $l5);
if ($t30) { break 6; }
__storeI32($l3 + 948, ($l12 + 4294967295) & 0xFFFFFFFF);
__storeI32($l3 + 944, ($l9 + 1) & 0xFFFFFFFF);
$t31 = __loadI328U((($l4 + $l9) & 0xFFFFFFFF));
$l11 = $l11 | $t31;
$l9 = 7;
break 7;
} while (false);
__storeI32($l3 + 2888, 0);
$t32 = __loadI32($l1);
$l11 = ($t32 + 1) & 0xFFFFFFFF;
__storeI32($l1, $l11);
do {
$t33 = __loadI32($l2 + 4);
$l9 = $t33;
$t34 = ($l9 >= $l0);
if ($t34) { break 1; }
__storeI32($l6 + 44, 0);
__storeI64($l6 + 36, 4294967296);
F64::run(($l6 + 8) & 0xFFFFFFFF, ($l6 + 36) & 0xFFFFFFFF);
$t35 = __loadI32($l6 + 8);
$l11 = $t35;
$t36 = __loadI32($l6 + 12);
$l12 = $t36;
__storeI32($l2 + 4, $l12);
__storeI32($l2, $l11);
do {
$t37 = ($l9 === 0);
if ($t37) { break 1; }
F24::run($l10, $l9, 1);
} while (false);
F58::run(($l6 + 36) & 0xFFFFFFFF, $l0);
F64::run($l6, ($l6 + 36) & 0xFFFFFFFF);
$t38 = __loadI32($l6 + 4);
$l9 = $t38;
$t39 = __loadI32($l6);
$l10 = $t39;
do {
$t40 = ($l12 === 0);
if ($t40) { break 1; }
F24::run($l11, $l12, 1);
} while (false);
__storeI32($l2 + 4, $l9);
__storeI32($l2, $l10);
$t41 = ($l9 < $l0);
if ($t41) { break 10; }
$t42 = __loadI32($l1);
$l11 = $t42;
} while (false);
do {
$t43 = ($l11 < 2);
if ($t43) { break 1; }
$l9 = 1;
__storeI328($l3 + 3195, 1);
continue 9;
} while (false);
$t44 = ($l0 > $l9);
if ($t44) { break 3; }
$l9 = 1;
$t45 = ($l0 === 0);
if ($t45) { break 11; }
$t46 = ($l0 === 0);
if ($t46) { break 11; }
$t47 = __loadI32($l2);
__fill($__bloodpdfWoff2M, $t47, 0, $l0);
break 11;
} while (false);
__storeI32($l6 + 44, 0);
__storeI64($l6 + 36, 17179869184);
F123::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 36) & 0xFFFFFFFF);
$t48 = __loadI32($l3 + 908);
$l11 = $t48;
$t49 = __loadI32($l3 + 904);
$l12 = $t49;
$t50 = __loadI64($l6 + 24);
__storeI64($l3 + 904, $t50);
$t51 = __loadI32($l3 + 2892);
$t52 = __loadI32($l1);
$l9 = ($t51 + $t52) & 0xFFFFFFFF;
$t53 = F118::run($l9, $l9, $l12, $l11, 0, 0, $l3, $l4, $l5);
$l9 = $t53;
__storeI32($l6 + 44, 0);
__storeI64($l6 + 36, 17179869184);
F123::run(($l6 + 16) & 0xFFFFFFFF, ($l6 + 36) & 0xFFFFFFFF);
$t54 = __loadI32($l6 + 20);
$l13 = $t54;
$t55 = __loadI32($l6 + 16);
$l20 = $t55;
$t56 = __loadI32($l3 + 908);
$l14 = $t56;
__storeI32($l3 + 908, $l11);
$t57 = __loadI32($l3 + 904);
$l11 = $t57;
__storeI32($l3 + 904, $l12);
do {
$t58 = ($l14 === 0);
if ($t58) { break 1; }
F24::run($l11, ($l14 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t59 = ($l9 !== 1);
if ($t59) { break 1; }
$l9 = 3;
__storeI328($l3 + 3195, 3);
__storeI32($l3 + 2896, 65535);
$t60 = ($l13 === 0);
if ($t60) { continue 8; }
F24::run($l20, ($l13 << (2 & 31)) & 0xFFFFFFFF, 4);
continue 8;
} while (false);
$t61 = ($l13 === 0);
if ($t61) { break 10; }
F24::run($l20, ($l13 << (2 & 31)) & 0xFFFFFFFF, 4);
break 10;
} while (false);
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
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
$t62 = (($l9 & 1) === 0);
if ($t62) { break 1; }
$t63 = __loadI32($l6 + 32);
$l20 = $t63;
break 2;
} while (false);
$t64 = __loadI32($l3 + 936);
$l13 = $t64;
do {
do {
do {
$t65 = __loadI32($l3 + 940);
$l11 = $t65;
$t66 = ($l11 > 14);
if ($t66) { break 1; }
$t67 = __loadI32($l3 + 948);
$l21 = $t67;
$l12 = ($l21 + 4294967295) & 0xFFFFFFFF;
$t68 = __loadI32($l3 + 944);
$l22 = $t68;
$l23 = ($l4 + $l22) & 0xFFFFFFFF;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t69 = ($l21 === $l9);
if ($t69) { break 2; }
$l20 = ($l22 + $l9) & 0xFFFFFFFF;
$t70 = ($l20 >= $l5);
if ($t70) { break 2; }
__storeI32($l3 + 948, $l12);
$l14 = ($l11 + 8) & 0xFFFFFFFF;
__storeI32($l3 + 940, $l14);
__storeI32($l3 + 944, ($l20 + 1) & 0xFFFFFFFF);
$t71 = __loadI328U((($l23 + $l9) & 0xFFFFFFFF));
$l13 = (($t71 << ($l11 & 31)) & 0xFFFFFFFF) | $l13;
__storeI32($l3 + 936, $l13);
$l12 = ($l12 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l20 = (int)(($l11 < 7));
$l11 = $l14;
$t72 = $l20;
if ($t72) { continue 1; }
break 4;
}
} while (false);
do {
$t73 = F46::run($l17, $l16, $l8, ($l6 + 32) & 0xFFFFFFFF);
$t74 = $t73;
if ($t74) { break 1; }
__storeI32($l3 + 2888, $l18);
__storeI32($l3 + 2896, 65535);
break 23;
} while (false);
$t75 = __loadI32($l6 + 32);
$l20 = $t75;
break 3;
} while (false);
$l14 = $l11;
} while (false);
$l20 = 0;
do {
do {
$l11 = $l13 & 255;
$t76 = ($l11 < $l16);
if ($t76) { break 1; }
$l9 = 0;
break 2;
} while (false);
$t77 = __loadI32((($l17 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t77;
$l20 = $l9 >> (16 & 31);
$t78 = (($l9 & 255) < 9);
if ($t78) { break 1; }
$l12 = ($l9 + 24) & 0xFFFFFFFF;
$l9 = 0;
do {
$l13 = $l13 >> (8 & 31);
$l11 = ((($l20 + $l11) & 0xFFFFFFFF) + (($l13 & (((4294967295 << ($l12 & 31)) & 0xFFFFFFFF) ^ 4294967295)) & 127)) & 0xFFFFFFFF;
$t79 = ($l11 >= $l16);
if ($t79) { break 1; }
$t80 = __loadI32((($l17 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t80;
} while (false);
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
$l20 = $l9 >> (16 & 31);
} while (false);
__storeI32($l3 + 936, $l13 >> ($l9 & 31));
__storeI32($l3 + 940, ($l14 - ($l9 & 255)) & 0xFFFFFFFF);
__storeI32($l6 + 32, $l20);
} while (false);
do {
$t81 = $l20;
if ($t81) { break 1; }
$t82 = (($l19 & 1) === 0);
if ($t82) { break 7; }
__storeI328((($l10 + $l18) & 0xFFFFFFFF), 0);
break 4;
} while (false);
$t83 = ($l20 > $l15);
if ($t83) { break 2; }
} while (false);
__storeI32($l6 + 36, 0);
do {
$t84 = ($l20 > 24);
if ($t84) { break 1; }
$t85 = __loadI32($l3 + 936);
$l14 = $t85;
do {
$t86 = __loadI32($l3 + 940);
$l12 = $t86;
$t87 = ($l12 < $l20);
if ($t87) { break 1; }
$l13 = $l12;
break 8;
} while (false);
$t88 = __loadI32($l3 + 948);
$l9 = ($t88 + 4294967295) & 0xFFFFFFFF;
$t89 = __loadI32($l3 + 944);
$l11 = $t89;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t90 = ($l9 === 4294967295);
if ($t90) { break 6; }
$t91 = ($l11 >= $l5);
if ($t91) { break 6; }
__storeI32($l3 + 948, $l9);
$l13 = ($l12 + 8) & 0xFFFFFFFF;
__storeI32($l3 + 940, $l13);
$l21 = ($l11 + 1) & 0xFFFFFFFF;
__storeI32($l3 + 944, $l21);
$t92 = __loadI328U((($l4 + $l11) & 0xFFFFFFFF));
$l14 = (($t92 << ($l12 & 31)) & 0xFFFFFFFF) | $l14;
__storeI32($l3 + 936, $l14);
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l11 = $l21;
$l12 = $l13;
$t93 = ($l13 >= $l20);
if ($t93) { break 8; }
continue 1;
}
} while (false);
$t94 = F50::run($l8, $l20, ($l6 + 36) & 0xFFFFFFFF, $l4, $l5);
$t95 = ($t94 === 0);
if ($t95) { break 4; }
$t96 = __loadI32($l6 + 36);
$l9 = $t96;
break 7;
} while (false);
$t97 = (($l19 & 1) === 0);
if ($t97) { break 2; }
__storeI328((($l10 + $l18) & 0xFFFFFFFF), ($l20 - $l15) & 0xFFFFFFFF);
} while (false);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
break 6;
} while (false);
F37::run($l18, $l0, 1065096);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l3 + 2888, $l18);
__storeI32($l3 + 2896, $l20);
break 14;
} while (false);
F37::run($l18, $l0, 1065080);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l3 + 940, ($l13 - $l20) & 0xFFFFFFFF);
__storeI32($l3 + 936, $l14 >> ($l20 & 31));
$l9 = $l14 & (((4294967295 << ($l20 & 31)) & 0xFFFFFFFF) ^ 4294967295);
} while (false);
do {
$l9 = (((1 << ($l20 & 31)) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF;
$l11 = ($l9 + $l18) & 0xFFFFFFFF;
$t98 = ($l11 <= $l0);
if ($t98) { break 1; }
$l9 = 4294967288;
break 13;
} while (false);
$t99 = ($l11 < $l18);
if ($t99) { break 3; }
do {
do {
$t100 = $l9;
if ($t100) { break 1; }
$l9 = 0;
break 2;
} while (false);
$t101 = ($l9 === 0);
if ($t101) { break 1; }
__fill($__bloodpdfWoff2M, ($l10 + $l18) & 0xFFFFFFFF, 0, $l9);
} while (false);
$l18 = ($l9 + $l18) & 0xFFFFFFFF;
} while (false);
$l9 = 0;
$l19 = 1;
$t102 = ($l18 >= $l0);
if ($t102) { break 7; }
continue 1;
}
} while (false);
F23::run($l18, $l11, $l0, 1065112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run(0, $l0, $l9, 1065048);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run(0, $l0, $l9, 1065064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l3 + 3195, 4);
break 5;
} while (false);
__storeI32($l3 + 940, $l9);
$l9 = 1;
__storeI32($l3 + 936, $l11 >> (1 & 31));
do {
$t103 = (($l11 & 1) === 0);
if ($t103) { break 1; }
do {
$t104 = __loadI328U($l3 + 2935);
$t105 = ($t104 === 0);
if ($t105) { break 1; }
$l9 = 4294967265;
break 7;
} while (false);
$t106 = __loadI32($l2);
$t107 = __loadI32($l2 + 4);
F54::run($t106, $t107, $l0, ($l3 + 2936) & 0xFFFFFFFF, ($l3 + 2900) & 0xFFFFFFFF);
} while (false);
__storeI328($l3 + 3195, 0);
break 5;
} while (false);
$l9 = 4;
__storeI328($l3 + 3195, 4);
continue 1;
}
} while (false);
$l9 = 4294967271;
break 2;
} while (false);
$l9 = 2;
} while (false);
$__bloodpdfWoff2G0 = ($l6 + 48) & 0xFFFFFFFF;
return $l9;
}
}
