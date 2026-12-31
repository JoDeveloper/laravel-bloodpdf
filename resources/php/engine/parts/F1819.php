<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1819 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l13 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = 0;
do {
$t0 = ($l5 === 0);
if ($t0) { break 1; }
$l15 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l16 = $l6 & 1;
$l17 = (2 - $l16) & 0xFFFFFFFF;
$l18 = ($l16 + 1) & 0xFFFFFFFF;
$l19 = ($l10 & 0xFFFFFFFF);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l5 !== $l14);
if ($t1) { break 1; }
$l20 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = $l20 ^ 4294967295;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l5 !== $l14);
if ($t2) { break 1; }
$l21 = __add64($l5, -1);
$l22 = __add64(((__ltu64(2, $l5)) ? $l5 : 2), -2);
$l14 = 0;
$l23 = $l4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l23;
$t3 = ($l21 === $l14);
if ($t3) { break 13; }
$t4 = ($l22 === $l14);
if ($t4) { break 13; }
do {
$l23 = ($l15 + 4) & 0xFFFFFFFF;
$t5 = __loadI32($l23);
$l20 = $t5;
$t6 = ($l20 >= $l19);
if ($t6) { break 1; }
$t7 = __loadI32($l15);
$l24 = $t7;
$t8 = ($l24 >= $l19);
if ($t8) { break 3; }
$t9 = __loadI32((($l15 + 8) & 0xFFFFFFFF));
$l25 = $t9;
$t10 = ($l25 >= $l19);
if ($t10) { break 4; }
$t11 = __loadI328U((($l9 + $l24) & 0xFFFFFFFF));
$l15 = $t11;
$t12 = __loadI328U((($l9 + $l25) & 0xFFFFFFFF));
$l24 = $t12;
do {
do {
do {
do {
$l20 = ($l9 + $l20) & 0xFFFFFFFF;
$t13 = __loadI328U($l20);
$t14 = ($t13 + 4294967290) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 4; } elseif ($t14 === 2) { break 2; } else { break 4; }
} while (false);
$l25 = $l15 & 255;
$l15 = 4;
$t15 = ($l25 !== 4);
if ($t15) { break 3; }
$t16 = (($l24 & 255) === 4);
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = (($l15 & 254) !== 4);
if ($t17) { break 2; }
$t18 = (($l15 & 255) !== ($l24 & 255));
if ($t18) { break 2; }
} while (false);
__storeI328($l20, $l15);
} while (false);
$l14 = __add64($l14, 1);
continue 2;
} while (false);
break;
}
F41::run(1158896503, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = __loadI32($l15);
$l23 = $t19;
$t20 = ($l23 >= $l19);
if ($t20) { break 3; }
$l14 = __add64($l14, 1);
do {
$l24 = ($l9 + $l23) & 0xFFFFFFFF;
$t21 = __loadI328U($l24);
$l23 = $t21;
$t22 = (((($l23 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t22) { break 1; }
$l20 = 0;
$t23 = (($l23 & 255) !== 3);
if ($t23) { continue 5; }
$l15 = 2;
break 3;
} while (false);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$t24 = (((int)((($l23 & 255) !== 4))) | $l20) & 1;
if ($t24) { continue 1; }
break;
}
$l15 = 5;
} while (false);
__storeI328($l24, $l15);
$l20 = 1;
continue 2;
} while (false);
break;
}
F41::run(1158896503, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l20 = ($l15 + 4) & 0xFFFFFFFF;
$t25 = __loadI32($l20);
$l23 = $t25;
$t26 = ($l23 >= $l19);
if ($t26) { break 1; }
do {
$l23 = ($l9 + $l23) & 0xFFFFFFFF;
$t27 = __loadI328U($l23);
$t28 = ($t27 !== 9);
if ($t28) { break 1; }
$l24 = $l7;
do {
$t29 = ($l14 === 0);
if ($t29) { break 1; }
$t30 = __loadI32($l15);
$l15 = $t30;
$l21 = $l15;
$t31 = !__ltu64($l21, $l3);
if ($t31) { break 5; }
$l24 = 0;
$t32 = __loadI328U((($l2 + $l15) & 0xFFFFFFFF));
$t33 = (((($t32 + 4294967279) & 0xFFFFFFFF) & 255) < 4);
if ($t33) { break 1; }
$t34 = !__ltu64($l21, $l10);
if ($t34) { break 6; }
$t35 = __loadI328U((($l9 + $l15) & 0xFFFFFFFF));
$l24 = $t35;
} while (false);
__storeI328($l23, $l24);
} while (false);
$l14 = __add64($l14, 1);
$l15 = $l20;
continue 2;
} while (false);
break;
}
F41::run(1158896503, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l21 = $l14;
$t36 = __ltu64($l21, $l5);
if ($t36) { break 1; }
$l14 = $l5;
$l15 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t37 = ($l14 !== 0);
if ($t37) { break 1; }
$l14 = 0;
$l23 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = (int)((($l23 & 255) !== 1));
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t38 = ($l5 !== $l14);
if ($t38) { break 1; }
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l22 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l37 = ($l30 + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l38 = __add64($l26, -1);
$l39 = ($l26 & 0xFFFFFFFF);
$l40 = ($l37 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t39 = ($l21 === $l5);
if ($t39) { break 1; }
$l25 = ($l21 & 0xFFFFFFFF);
$t40 = __loadI32((($l4 + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t40;
$l14 = $l15;
$t41 = __ltu64($l14, $l10);
if ($t41) { break 2; }
F41::run(1158896503, 401);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t42 = ($l29 === 0);
if ($t42) { break 1; }
F70::run($l30);
} while (false);
$t43 = ($l36 === 0);
if ($t43) { break 2; }
F70::run($l28);
break 2;
} while (false);
$l21 = __add64($l21, 1);
$t44 = __loadI328U((($l9 + $l15) & 0xFFFFFFFF));
$t45 = $t44;
if ($t45) { continue 5; }
$t46 = !__ltu64($l14, $l1);
if ($t46) { break 2; }
$l23 = 12296;
do {
do {
do {
$t47 = __loadI32((($l0 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l41 = $t47;
$l42 = ($l41 + 4294958295) & 0xFFFFFFFF;
$t48 = $l42;
if ($t48 === 0) { break 3; } elseif ($t48 === 1) { break 1; } else { break 2; }
} while (false);
$l23 = 12297;
break 2;
} while (false);
$l23 = $l41;
$t49 = ($l41 > 65535);
if ($t49) { break 5; }
} while (false);
$l15 = 387338;
$l14 = -2;
$l20 = $l23 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = __add64($l14, 2);
$t50 = __ltu64(13, $l14);
if ($t50) { break 5; }
$l23 = ($l15 + 4) & 0xFFFFFFFF;
$l24 = ($l15 + 4) & 0xFFFFFFFF;
$l15 = $l24;
$t51 = __loadI3216U($l23);
$t52 = ($t51 !== $l20);
if ($t52) { continue 1; }
break;
}
$t53 = __loadI3216U((($l24 + 2) & 0xFFFFFFFF));
$l15 = $t53;
$t54 = ($l15 === 0);
if ($t54) { break 4; }
$t55 = !__ltu64(62, $l26);
if ($t55) { break 3; }
do {
$t56 = ($l29 === 0);
if ($t56) { break 1; }
F70::run($l30);
} while (false);
do {
$t57 = ($l36 === 0);
if ($t57) { break 1; }
F70::run($l28);
} while (false);
$l34 = ($l35) ? 0 : $l34;
$l32 = ($l27) ? 0 : $l32;
} while (false);
$l38 = (__ltu64(1, $l34)) ? $l34 : 1;
$l22 = (__ltu64(1, $l32)) ? $l32 : 1;
$l25 = $l27;
$l42 = $l35;
$l14 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t58 = ($l14 !== $l22);
if ($t58) { break 1; }
$l42 = ($l4 + 4) & 0xFFFFFFFF;
$l0 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
$t59 = ($l14 !== $l32);
if ($t59) { break 1; }
do {
$t60 = ($l33 === 0);
if ($t60) { break 1; }
F70::run($l35);
} while (false);
do {
$t61 = ($l31 === 0);
if ($t61) { break 1; }
F70::run($l27);
} while (false);
$l14 = 0;
break 2;
} while (false);
$t62 = ($l14 === $l34);
if ($t62) { break 12; }
$l1 = __add64($l14, 1);
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t63 = __loadI32((($l35 + $l15) & 0xFFFFFFFF));
$l41 = $t63;
$l38 = $l41;
$l20 = 0;
$t64 = __loadI32((($l27 + $l15) & 0xFFFFFFFF));
$l24 = $t64;
$l25 = ($l24 << (2 & 31)) & 0xFFFFFFFF;
$l23 = ($l42 + $l25) & 0xFFFFFFFF;
$l15 = $l23;
$l29 = $l24;
$l21 = __add64($l29, 1);
$l14 = $l21;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = !__ltu64($l14, $l38);
if ($t65) { break 2; }
$t66 = !__ltu64($l14, $l5);
if ($t66) { break 14; }
$t67 = __loadI32($l15);
$l24 = $t67;
$t68 = ($l24 >= $l19);
if ($t68) { break 13; }
do {
$t69 = __loadI648U((($l9 + $l24) & 0xFFFFFFFF));
$l22 = $t69;
$l24 = (__ltu64($l22, 6)) ? (((__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
$t70 = (($l24 & 3) !== $l18);
if ($t70) { break 1; }
$l20 = $l18;
break 4;
} while (false);
$l14 = __add64($l14, 1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l20 = ((int)((($l24 & 255) === $l17))) | $l20;
continue 1;
}
} while (false);
$l14 = $l1;
$t71 = (($l20 & 1) === 0);
if ($t71) { continue 15; }
$l15 = ($l0 + $l25) & 0xFFFFFFFF;
$l26 = __add64($l29, -1);
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l14 = __add64($l14, -1);
$t72 = (((int)(($l14 === 0))) === 0);
if ($t72) { break 1; }
$l20 = $l7;
break 3;
} while (false);
$t73 = !__ltu64($l26, $l5);
if ($t73) { break 11; }
$t74 = __loadI32($l15);
$l20 = $t74;
$t75 = ($l20 >= $l19);
if ($t75) { break 10; }
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t76 = __loadI648U((($l9 + $l20) & 0xFFFFFFFF));
$l22 = $t76;
$l20 = (__ltu64($l22, 6)) ? (((__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
$t77 = (($l20 & 3) === 0);
if ($t77) { continue 1; }
break;
}
} while (false);
$t78 = !__ltu64($l29, $l5);
if ($t78) { break 7; }
$t79 = __loadI32((($l4 + $l25) & 0xFFFFFFFF));
$l15 = $t79;
$t80 = ($l15 >= $l19);
if ($t80) { break 6; }
__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
$t81 = !__ltu64($l38, $l5);
if ($t81) { break 5; }
$l24 = ($l41 << (2 & 31)) & 0xFFFFFFFF;
$t82 = __loadI32((($l4 + $l24) & 0xFFFFFFFF));
$l15 = $t82;
$t83 = ($l15 >= $l19);
if ($t83) { break 4; }
__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = ($l5 === $l21);
if ($t84) { break 14; }
$t85 = __loadI32($l23);
$l15 = $t85;
$l14 = $l15;
$t86 = !__ltu64($l14, $l3);
if ($t86) { break 4; }
$t87 = __loadI328U((($l2 + $l15) & 0xFFFFFFFF));
$t88 = ($t87 !== 9);
if ($t88) { break 14; }
$t89 = !__ltu64($l14, $l10);
if ($t89) { break 3; }
__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t90 = __ltu64($l14, $l5);
if ($t90) { break 1; }
$l15 = $l6 & 255;
$l18 = ($l15 + 2) & 0xFFFFFFFF;
$l17 = (int)((($l18 & 255) !== $l18));
$l24 = ($l15 + 1) & 0xFFFFFFFF;
$l2 = (int)((($l24 & 255) !== $l24));
$l20 = $l6 | 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t91 = ($l5 === 0);
if ($t91) { break 40; }
do {
$t92 = __loadI32($l4);
$l23 = $t92;
$l14 = $l23;
$t93 = !__ltu64($l14, $l10);
if ($t93) { break 1; }
$t94 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$l19 = $t94;
do {
do {
do {
do {
$t95 = $l16;
if ($t95) { break 1; }
$l15 = $l20;
do {
$t96 = ($l19 === 2);
if ($t96) { break 1; }
$l15 = (int)((($l19 & 254) === 4));
$t97 = (($l15 & $l17) === 1);
if ($t97) { break 3; }
$l15 = ($l15) ? $l18 : $l6;
} while (false);
$t98 = __ltu64($l14, $l12);
if ($t98) { break 4; }
F41::run(1158896503, 874);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l6;
$t99 = ($l19 > 5);
if ($t99) { break 2; }
$l15 = $l6;
$t100 = ((((1 << ($l19 & 31)) & 0xFFFFFFFF) & 50) === 0);
if ($t100) { break 2; }
$l15 = $l24;
$t101 = ($l2 === 0);
if ($t101) { break 2; }
F38::run(1158896503, 913);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1158896503, 893);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t102 = !__ltu64($l14, $l12);
if ($t102) { break 4; }
} while (false);
__storeI328((($l11 + $l23) & 0xFFFFFFFF), $l15);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(1158896503, 868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t103 = __loadI32($l15);
$l23 = $t103;
$t104 = ($l23 >= $l19);
if ($t104) { break 1; }
do {
$t105 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$l23 = $t105;
$t106 = ($l23 > 5);
if ($t106) { break 1; }
$t107 = ((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 54) === 0);
if ($t107) { break 1; }
$l14 = __add64($l14, 1);
continue 5;
} while (false);
$l23 = $l15;
$l21 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t108 = ($l5 !== $l21);
if ($t108) { break 1; }
$l21 = $l5;
break 5;
} while (false);
$t109 = __loadI32($l23);
$l20 = $t109;
$t110 = ($l20 >= $l19);
if ($t110) { break 3; }
do {
$t111 = __loadI328U((($l9 + $l20) & 0xFFFFFFFF));
$l20 = $t111;
$t112 = ($l20 > 5);
if ($t112) { break 1; }
$t113 = ((1 << ($l20 & 31)) & 0xFFFFFFFF) & 54;
if ($t113) { break 5; }
} while (false);
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
F41::run(1158896503, 763);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 787);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l7;
do {
do {
$t114 = ($l14 === 0);
if ($t114) { break 1; }
$t115 = __loadI32((($l15 + 4294967292) & 0xFFFFFFFF));
$l23 = $t115;
$t116 = ($l23 >= $l19);
if ($t116) { break 2; }
$t117 = __loadI648U((($l9 + $l23) & 0xFFFFFFFF));
$l22 = $t117;
$l23 = (__ltu64($l22, 6)) ? (((__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
} while (false);
$l20 = $l8;
do {
$t118 = !__ltu64($l21, $l5);
if ($t118) { break 1; }
$t119 = __loadI32((($l4 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t119;
$t120 = ($l20 >= $l19);
if ($t120) { break 4; }
$t121 = __loadI648U((($l9 + $l20) & 0xFFFFFFFF));
$l22 = $t121;
$l20 = (__ltu64($l22, 6)) ? (((__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
} while (false);
$l14 = __sub64($l21, $l14);
$l14 = (__ltu64($l21, $l14)) ? 0 : $l14;
$l24 = $l23 & 255;
$l20 = ($l24) ? ((($l24 === ($l20 & 255))) ? $l23 : $l18) : $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t122 = (((int)(($l14 === 0))) === 0);
if ($t122) { break 1; }
$l14 = $l21;
continue 4;
} while (false);
$t123 = __loadI32($l15);
$l23 = $t123;
$t124 = ($l23 >= $l19);
if ($t124) { break 5; }
__storeI328((($l9 + $l23) & 0xFFFFFFFF), $l20);
$l14 = __add64($l14, -1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F41::run(1158896503, 808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 823);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 845);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 699);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 691);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 671);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 675);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 663);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 667);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 638);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 585);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = __add64($l38, 1);
$l15 = ($l42 + $l24) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t125 = !__ltu64($l14, $l5);
if ($t125) { break 3; }
do {
$t126 = __loadI32($l15);
$l23 = $t126;
$l21 = $l23;
$t127 = !__ltu64($l21, $l3);
if ($t127) { break 1; }
$t128 = __loadI328U((($l2 + $l23) & 0xFFFFFFFF));
$t129 = ($t128 !== 9);
if ($t129) { break 4; }
$t130 = !__ltu64($l21, $l10);
if ($t130) { break 3; }
__storeI328((($l9 + $l23) & 0xFFFFFFFF), $l20);
$l14 = __add64($l14, 1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(1158896503, 726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 734);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l1;
continue 1;
}
} while (false);
do {
do {
$t131 = ($l14 === $l38);
if ($t131) { break 1; }
$l21 = __add64($l14, 1);
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t132 = __loadI32((($l27 + $l15) & 0xFFFFFFFF));
$l24 = $t132;
$t133 = __loadI32((($l35 + $l15) & 0xFFFFFFFF));
$l41 = $t133;
$l15 = $l25;
$l23 = $l42;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t134 = (((int)(($l14 === 0))) === 0);
if ($t134) { break 1; }
$l14 = 0;
break 4;
} while (false);
$t135 = __loadI32($l15);
$l20 = $t135;
$t136 = ($l20 <= $l24);
if ($t136) { break 3; }
__storeI32((($l15 + 4) & 0xFFFFFFFF), $l20);
$t137 = __loadI32($l23);
__storeI32((($l23 + 4) & 0xFFFFFFFF), $t137);
$l14 = __add64($l14, -1);
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$l23 = ($l23 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(1158896503, 503);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l27 + $l15) & 0xFFFFFFFF), $l24);
__storeI32((($l35 + $l15) & 0xFFFFFFFF), $l41);
$l25 = ($l25 + 4) & 0xFFFFFFFF;
$l42 = ($l42 + 4) & 0xFFFFFFFF;
$l14 = $l21;
continue 1;
}
} while (false);
F41::run(1158896503, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t138 = __ltu64($l26, $l36);
if ($t138) { break 1; }
F68::run(($l13 + 48) & 0xFFFFFFFF, $l28, $l26, $l36, 4, 2317793007);
$t139 = __loadI32($l13 + 48);
$l28 = $t139;
$t140 = __loadI64($l13 + 56);
$l36 = $t140;
} while (false);
__storeI32((($l28 + (((($l26 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l25);
do {
$t141 = __ltu64($l22, $l29);
if ($t141) { break 1; }
F68::run(($l13 + 32) & 0xFFFFFFFF, $l30, $l22, $l29, 4, 2317793007);
$t142 = __loadI32($l13 + 32);
$l30 = $t142;
$t143 = __loadI64($l13 + 40);
$l29 = $t143;
} while (false);
$l26 = __add64($l26, 1);
__storeI32((($l30 + (((($l22 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
$l22 = __add64($l22, 1);
continue 5;
} while (false);
$l23 = 12296;
do {
do {
do {
$t144 = $l42;
if ($t144 === 0) { break 3; } elseif ($t144 === 1) { break 1; } else { break 2; }
} while (false);
$l23 = 12297;
break 2;
} while (false);
$l23 = $l41;
$t145 = ($l41 > 65535);
if ($t145) { continue 2; }
} while (false);
$l15 = 387344;
$l14 = -1;
$l24 = $l23 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = __add64($l14, 2);
$t146 = __ltu64(13, $l14);
if ($t146) { continue 2; }
$t147 = __loadI3216U($l15);
$l20 = $t147;
$l15 = $l23;
$t148 = ($l20 !== $l24);
if ($t148) { continue 1; }
break;
}
$t149 = ($l26 === 0);
if ($t149) { continue 1; }
$l24 = 12296;
do {
do {
do {
$t150 = $l42;
if ($t150 === 0) { break 3; } elseif ($t150 === 1) { break 2; } else { break 1; }
} while (false);
$l24 = $l41;
break 2;
} while (false);
$l24 = 12297;
} while (false);
$l15 = $l40;
$l23 = $l39;
$l14 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t151 = ($l14 === 0);
if ($t151) { continue 2; }
$t152 = !__ltu64($l38, $l22);
if ($t152) { break 3; }
$l23 = ($l23 + 4294967295) & 0xFFFFFFFF;
$l14 = __add64($l14, -1);
$t153 = __loadI32($l15);
$l20 = $t153;
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t154 = ($l20 !== $l24);
if ($t154) { continue 1; }
break;
}
break;
}
$t155 = __loadI32((($l28 + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t155;
do {
$t156 = __ltu64($l32, $l31);
if ($t156) { break 1; }
F68::run(($l13 + 16) & 0xFFFFFFFF, $l27, $l32, $l31, 4, 2317793007);
$t157 = __loadI32($l13 + 16);
$l27 = $t157;
$t158 = __loadI64($l13 + 24);
$l31 = $t158;
} while (false);
__storeI32((($l27 + (((($l32 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
do {
$t159 = __ltu64($l34, $l33);
if ($t159) { break 1; }
F68::run($l13, $l35, $l34, $l33, 4, 2317793007);
$t160 = __loadI32($l13);
$l35 = $t160;
$t161 = __loadI64($l13 + 8);
$l33 = $t161;
} while (false);
$l32 = __add64($l32, 1);
__storeI32((($l35 + (((($l34 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l25);
$l34 = __add64($l34, 1);
$l26 = $l14;
$l22 = $l14;
continue 2;
} while (false);
break;
}
break;
}
F41::run(1158896503, 467);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t162 = __loadI32($l15);
$l23 = $t162;
$t163 = ($l23 >= $l19);
if ($t163) { break 3; }
$l20 = ($l9 + $l23) & 0xFFFFFFFF;
$t164 = __loadI328U($l20);
$l23 = $t164;
$t165 = (((($l23 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t165) { break 2; }
$l14 = __add64($l14, 1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$t166 = (($l23 & 255) !== 4);
if ($t166) { continue 1; }
$t167 = $l24;
if ($t167) { continue 1; }
break;
}
$l23 = 1;
__storeI328($l20, 1);
continue 3;
} while (false);
$l14 = __add64($l14, 1);
continue 2;
} while (false);
break;
}
F41::run(1158896503, 353);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t168 = __loadI32($l15);
$l23 = $t168;
$t169 = ($l23 >= $l19);
if ($t169) { break 1; }
do {
$l23 = ($l9 + $l23) & 0xFFFFFFFF;
$t170 = __loadI328U($l23);
$t171 = (((($t170 + 4294967290) & 0xFFFFFFFF) & 255) > 2);
if ($t171) { break 1; }
__storeI328($l23, 0);
} while (false);
$l14 = __add64($l14, -1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(1158896503, 320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l15 = ($l4 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t172 = __loadI32($l15);
$l23 = $t172;
$t173 = ($l23 >= $l19);
if ($t173) { break 1; }
do {
$t174 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$t175 = ($t174 === 7);
if ($t175) { break 1; }
$l14 = __add64($l21, 1);
continue 5;
} while (false);
$l23 = $l15;
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t176 = ($l5 !== $l14);
if ($t176) { break 1; }
$l14 = $l5;
break 5;
} while (false);
$t177 = __loadI32($l23);
$l20 = $t177;
$t178 = ($l20 >= $l19);
if ($t178) { break 3; }
$t179 = __loadI328U((($l9 + $l20) & 0xFFFFFFFF));
$t180 = ($t179 !== 7);
if ($t180) { break 4; }
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l14 = __add64($l14, 1);
continue 1;
}
} while (false);
F41::run(1158896503, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t181 = ($l21 === 0);
if ($t181) { break 1; }
$t182 = __loadI32((($l15 + 4294967292) & 0xFFFFFFFF));
$l23 = $t182;
$t183 = ($l23 >= $l19);
if ($t183) { break 3; }
$t184 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$t185 = ($t184 === 4);
if ($t185) { break 2; }
} while (false);
$t186 = !__ltu64($l14, $l5);
if ($t186) { continue 3; }
$t187 = __loadI32((($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t187;
$t188 = ($l23 >= $l19);
if ($t188) { break 4; }
$t189 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$t190 = ($t189 !== 4);
if ($t190) { continue 3; }
} while (false);
$l21 = __sub64($l14, $l21);
$l21 = (__ltu64($l14, $l21)) ? 0 : $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t191 = ($l21 === 0);
if ($t191) { continue 3; }
$t192 = __loadI32($l15);
$l23 = $t192;
$t193 = ($l23 >= $l19);
if ($t193) { break 5; }
__storeI328((($l9 + $l23) & 0xFFFFFFFF), 4);
$l21 = __add64($l21, -1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F41::run(1158896503, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1158896503, 296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l13 + 64) & 0xFFFFFFFF;
}
}
