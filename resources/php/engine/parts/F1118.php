<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1118 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l27 = 0;
$l5 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F68::run(($l5 + 112) & 0xFFFFFFFF, 0, 0, 0, 8, 3987313295);
$t0 = __loadI64($l5 + 120);
$l6 = $t0;
$t1 = __loadI32($l5 + 112);
$l7 = $t1;
__storeI328($l7 + 4, 0);
__storeI32($l7, 0);
$t2 = __loadI64($l4 + 16);
$l8 = $t2;
$t3 = __loadI64($l4 + 8);
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t3;
$l11 = ($l10 & 0xFFFFFFFF);
$t4 = __loadI32($l4);
$l12 = ($l9) ? $l4 : $t4;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 1;
$l17 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l13 + 4294967288) & 0xFFFFFFFF;
$l19 = ($l7 + 4294967288) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = __add64($l16, -1);
$l4 = ($l16 & 0xFFFFFFFF);
$l9 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l19 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === -1);
if ($t5) { break 7; }
do {
$t6 = __loadI328U((($l4 + 4) & 0xFFFFFFFF));
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$l17 = ($l17 - ((int)(($l17 !== 0)))) & 0xFFFFFFFF;
$l4 = ($l18 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t8 = (((int)(($l14 === 0))) === 0);
if ($t8) { break 1; }
$l14 = 0;
break 2;
} while (false);
$t9 = __loadI32($l4);
$t10 = ($t9 > $l17);
if ($t10) { break 2; }
} while (false);
$l16 = $l8;
continue 5;
} while (false);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l14 = __add64($l14, -1);
continue 1;
}
} while (false);
do {
do {
$t11 = __loadI64($l1 + 152);
$l16 = $t11;
$t12 = __loadI32($l4);
$l20 = $t12;
$l21 = $l20;
$t13 = !__ltu64($l21, $l16);
if ($t13) { break 1; }
$t14 = __loadI32($l1 + 144);
$l22 = $t14;
$l23 = ($l22 + (__mul32($l20, 28))) & 0xFFFFFFFF;
$t15 = __loadI328U($l23 + 26);
$t16 = ($t15 !== 1);
if ($t16) { break 5; }
$l24 = 0;
do {
$t17 = __loadI64($l2 + 1344);
$t18 = !__ltu64($l21, $t17);
if ($t18) { break 1; }
$t19 = __loadI32($l2 + 1336);
$t20 = __loadI32((($t19 + (($l20 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t20;
} while (false);
$t21 = __loadI64($l2 + 264);
$t22 = !__ltu64($l24, $t21);
if ($t22) { break 8; }
$t23 = __loadI32($l2 + 256);
$l24 = ($t23 + (__mul32($l24, 2936))) & 0xFFFFFFFF;
$t24 = __loadI328U($l24 + 2851);
$t25 = ($t24 !== 20);
if ($t25) { break 2; }
} while (false);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l8 = __add64($l8, -1);
continue 2;
} while (false);
break;
}
break;
}
$t26 = __loadI64($l24 + 2288);
$l25 = $t26;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l25 === $l21);
if ($t27) { break 2; }
do {
do {
$t28 = __loadI32($l24 + 2280);
$l19 = ($t28 + $l4) & 0xFFFFFFFF;
$t29 = __loadI64((($l19 + 16) & 0xFFFFFFFF));
$l26 = $t29;
$t30 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l26 < -6917529027641081856));
$t31 = ((($l18) ? ((__shru64($l26, 56)) & 31) : $t30) !== $l10);
if ($t31) { break 1; }
$t32 = ($l10 === 0);
if ($t32) { break 2; }
$t33 = __loadI32($l19);
$t34 = F20::run(($l18) ? $l19 : $t33, $l12, $l11);
$t35 = ($t34 === 0);
if ($t35) { break 2; }
} while (false);
$l21 = __add64($l21, 1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l21 = __add64($l21, 1);
$l27 = ((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l4 = ($l13 + $l27) & 0xFFFFFFFF;
$t36 = __loadI32($l19 + 24);
$l18 = $t36;
$l26 = -1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = __add64($l26, 1);
$t37 = ($l14 === $l26);
if ($t37) { break 2; }
$t38 = __loadI32((($l4 + 4294967288) & 0xFFFFFFFF));
$l19 = $t38;
$t39 = ($l19 < $l17);
if ($t39) { break 2; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t40 = ($l19 !== $l17);
if ($t40) { continue 1; }
break 3;
}
} while (false);
do {
$t41 = __ltu64($l14, $l15);
if ($t41) { break 1; }
F68::run(($l5 + 96) & 0xFFFFFFFF, $l13, $l14, $l15, 8, 3987313295);
$t42 = __loadI32($l5 + 96);
$l13 = $t42;
$t43 = __loadI64($l5 + 104);
$l15 = $t43;
} while (false);
$l4 = ($l13 + $l27) & 0xFFFFFFFF;
__storeI32($l4, $l17);
$l14 = __add64($l14, 1);
} while (false);
__storeI32($l4 + 4, $l18);
continue 2;
} while (false);
break;
}
$t44 = __loadI64($l24 + 2336);
$l25 = $t44;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$l27 = ((($l13 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l25 === $l21);
if ($t45) { break 2; }
do {
$t46 = __loadI32($l24 + 2328);
$l19 = ($t46 + $l4) & 0xFFFFFFFF;
$t47 = __loadI64((($l19 + 16) & 0xFFFFFFFF));
$l26 = $t47;
$t48 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l26 < -6917529027641081856));
$t49 = ((($l18) ? ((__shru64($l26, 56)) & 31) : $t48) !== $l10);
if ($t49) { break 1; }
do {
$t50 = ($l10 === 0);
if ($t50) { break 1; }
$t51 = __loadI32($l19);
$t52 = F20::run(($l18) ? $l19 : $t51, $l12, $l11);
$t53 = $t52;
if ($t53) { break 2; }
} while (false);
$t54 = __loadI32((($l19 + 24) & 0xFFFFFFFF));
$l19 = $t54;
do {
$t55 = (((int)(($l14 === 0))) === 0);
if ($t55) { break 1; }
do {
$t56 = (((int)(($l15 === 0))) === 0);
if ($t56) { break 1; }
F68::run(($l5 + 80) & 0xFFFFFFFF, $l13, 0, 0, 8, 3987313295);
$t57 = __loadI32($l5 + 80);
$l13 = $t57;
$t58 = __loadI64($l5 + 88);
$l15 = $t58;
} while (false);
$l21 = __add64($l21, 1);
__storeI32($l13 + 4, $l19);
__storeI32($l13, $l17);
$l14 = 1;
continue 5;
} while (false);
$t59 = __loadI32($l27);
$l18 = $t59;
$t60 = (int)((__s32($l19) < __s32(0)));
$l19 = ($l18 + $l19) & 0xFFFFFFFF;
$t61 = ($t60 !== ((int)((__s32($l19) < __s32($l18)))));
if ($t61) { break 7; }
__storeI32($l27, $l19);
} while (false);
$l21 = __add64($l21, 1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t62 = __loadI64($l24 + 2312);
$l25 = $t62;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
$l27 = ((($l13 + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = ($l25 === $l21);
if ($t63) { break 2; }
do {
do {
$t64 = __loadI32($l24 + 2304);
$l19 = ($t64 + $l4) & 0xFFFFFFFF;
$t65 = __loadI64((($l19 + 16) & 0xFFFFFFFF));
$l26 = $t65;
$t66 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l26 < -6917529027641081856));
$t67 = ((($l18) ? ((__shru64($l26, 56)) & 31) : $t66) !== $l10);
if ($t67) { break 1; }
do {
$t68 = ($l10 === 0);
if ($t68) { break 1; }
$t69 = __loadI32($l19);
$t70 = F20::run(($l18) ? $l19 : $t69, $l12, $l11);
$t71 = $t70;
if ($t71) { break 2; }
} while (false);
$t72 = __loadI32((($l19 + 24) & 0xFFFFFFFF));
$l19 = $t72;
$t73 = ($l14 === 0);
if ($t73) { break 2; }
__storeI32($l27, $l19);
} while (false);
$l21 = __add64($l21, 1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t74 = (((int)(($l15 === 0))) === 0);
if ($t74) { break 1; }
F68::run(($l5 + 64) & 0xFFFFFFFF, $l13, 0, 0, 8, 3987313295);
$t75 = __loadI32($l5 + 64);
$l13 = $t75;
$t76 = __loadI64($l5 + 72);
$l15 = $t76;
} while (false);
$l21 = __add64($l21, 1);
__storeI32($l13 + 4, $l19);
__storeI32($l13, $l17);
$l14 = 1;
continue 2;
} while (false);
break;
}
$t77 = ($l20 !== $l3);
if ($t77) { break 1; }
do {
$t78 = ($l6 === 0);
if ($t78) { break 1; }
F70::run($l7);
} while (false);
$l4 = ($l13 + 4) & 0xFFFFFFFF;
$l8 = 0;
$l9 = 0;
$l21 = 0;
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l14 === $l8);
if ($t79) { break 2; }
$t80 = __loadI32($l4);
$l24 = $t80;
do {
$t81 = __ltu64($l8, $l21);
if ($t81) { break 1; }
F68::run($l5, $l20, $l8, $l21, 4, 3987313295);
$t82 = __loadI32($l5);
$l20 = $t82;
$t83 = __loadI64($l5 + 8);
$l21 = $t83;
} while (false);
__storeI32((($l20 + $l9) & 0xFFFFFFFF), $l24);
$l8 = __add64($l8, 1);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t84 = ($l15 === 0);
if ($t84) { break 1; }
F70::run($l13);
} while (false);
__storeI64($l0 + 16, $l21);
__storeI64($l0 + 8, $l14);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l20);
break 6;
} while (false);
do {
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$t85 = ($l17 === 0);
if ($t85) { break 1; }
do {
$t86 = __ltu64($l8, $l6);
if ($t86) { break 1; }
F68::run(($l5 + 48) & 0xFFFFFFFF, $l7, $l8, $l6, 8, 3987313295);
$t87 = __loadI32($l5 + 48);
$l7 = $t87;
$t88 = __loadI64($l5 + 56);
$l6 = $t88;
} while (false);
$l4 = ($l7 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI328($l4 + 4, 1);
__storeI32($l4, $l20);
$t89 = __loadI32($l23 + 4);
$l4 = $t89;
$l21 = 0;
$l19 = 0;
$l20 = 4294967292;
$l9 = 0;
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t90 = ($l4 !== 4294967295);
if ($t90) { break 1; }
$l4 = ($l19 + $l20) & 0xFFFFFFFF;
$l25 = __add64($l8, 1);
$l9 = ((((($l8 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __add64($l25, $l8);
$t91 = ($l21 === $l8);
if ($t91) { break 3; }
$t92 = __loadI32($l4);
$l24 = $t92;
do {
$t93 = __ltu64($l16, $l6);
if ($t93) { break 1; }
F68::run(($l5 + 16) & 0xFFFFFFFF, $l7, $l16, $l6, 8, 3987313295);
$t94 = __loadI32($l5 + 16);
$l7 = $t94;
$t95 = __loadI64($l5 + 24);
$l6 = $t95;
} while (false);
$l20 = ($l7 + $l9) & 0xFFFFFFFF;
__storeI328($l20, 0);
__storeI32((($l20 + 4294967292) & 0xFFFFFFFF), $l24);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
do {
$t96 = __ltu64($l21, $l26);
if ($t96) { break 1; }
$t97 = ($l21 === -1);
if ($t97) { break 3; }
F68::run(($l5 + 32) & 0xFFFFFFFF, $l19, $l21, $l26, 4, 3987313295);
$t98 = __loadI32($l5 + 32);
$l19 = $t98;
$t99 = __loadI64($l5 + 40);
$l26 = $t99;
} while (false);
__storeI32((($l19 + $l9) & 0xFFFFFFFF), $l4);
$l24 = 4294967295;
$t100 = !__ltu64($l4, $l16);
if ($t100) { break 3; }
$t101 = __loadI32((($l22 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 8);
$l24 = $t101;
break 3;
} while (false);
$t102 = ($l26 === 0);
if ($t102) { continue 5; }
F70::run($l19);
continue 5;
} while (false);
F44::run(1993656647, 320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l20 = ($l20 + 4) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l4 = $l24;
continue 1;
}
} while (false);
break;
}
F38::run(1993656647, 299);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1993656647, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1993656647, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t103 = ($l6 === 0);
if ($t103) { break 1; }
F70::run($l7);
} while (false);
do {
$t104 = ($l15 === 0);
if ($t104) { break 1; }
F70::run($l13);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 128) & 0xFFFFFFFF;
}
}
