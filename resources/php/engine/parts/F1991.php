<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1991 {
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
$l5 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 104, 0);
__storeI64($l5 + 96, 0);
__storeI64($l5 + 88, 0);
F75::run($l5, 0, 0, 0, 8, 3987313295);
$t0 = __loadI64($l5 + 8);
$l6 = $t0;
$t1 = __loadI32($l5);
$l7 = $t1;
__storeI328($l7 + 4, 0);
__storeI32($l7, 0);
__storeI32($l5 + 68, 0);
__storeI64($l5 + 80, $l6);
__storeI32($l5 + 64, $l7);
$t2 = __loadI64($l4 + 16);
$l6 = $t2;
$t3 = __loadI64($l4 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t3;
$l9 = ($l8 & 0xFFFFFFFF);
$t4 = __loadI32($l4);
$l10 = ($l7) ? $l4 : $t4;
$l6 = 1;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = ($l6 === 0);
if ($t5) { break 1; }
$l6 = __add64($l6, -1);
__storeI64($l5 + 72, $l6);
do {
$t6 = __loadI32($l5 + 64);
$l11 = $t6;
$l4 = ($l11 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = __loadI328U($l4 + 4);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$l7 = ($l7 - ((int)(($l7 !== 0)))) & 0xFFFFFFFF;
$t9 = __loadI32($l5 + 88);
$t10 = __loadI64($l5 + 96);
$l6 = $t10;
$l4 = ((($t9 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t11 = (((int)(($l6 === 0))) === 0);
if ($t11) { break 1; }
$l6 = 0;
break 6;
} while (false);
$t12 = __loadI32($l4);
$t13 = ($t12 <= $l7);
if ($t13) { break 5; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l6 = __add64($l6, -1);
continue 1;
}
} while (false);
$t14 = __loadI64($l1 + 152);
$l12 = $t14;
$t15 = __loadI32($l4);
$l13 = $t15;
$l6 = $l13;
$t16 = !__ltu64($l6, $l12);
if ($t16) { break 4; }
do {
do {
do {
do {
$t17 = __loadI32($l1 + 144);
$l14 = $t17;
$l15 = ($l14 + (__mul32($l13, 28))) & 0xFFFFFFFF;
$t18 = __loadI328U((($l15 + 26) & 0xFFFFFFFF));
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$l4 = 0;
do {
$t20 = __loadI64($l2 + 1424);
$t21 = !__ltu64($l6, $t20);
if ($t21) { break 1; }
$t22 = __loadI32($l2 + 1416);
$t23 = __loadI32((($t22 + (($l13 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t23;
} while (false);
$t24 = __loadI64($l2 + 264);
$t25 = !__ltu64($l4, $t24);
if ($t25) { break 2; }
$t26 = __loadI32($l2 + 256);
$l16 = ($t26 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t27 = __loadI328U($l16 + 3035);
$t28 = ($t27 === 20);
if ($t28) { break 8; }
$t29 = __loadI64($l16 + 2392);
$l17 = $t29;
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l18 === $l17);
if ($t30) { break 2; }
$l4 = ($l18 & 0xFFFFFFFF);
$l18 = __add64($l18, 1);
$t31 = __loadI32($l16 + 2384);
$l19 = ($t31 + (($l4 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t32 = __loadI64($l19 + 16);
$l6 = $t32;
$t33 = __loadI64($l19 + 8);
$l4 = (int)(($l6 < -6917529027641081856));
$t34 = ((($l4) ? ((__shru64($l6, 56)) & 31) : $t33) !== $l8);
if ($t34) { continue 1; }
do {
$t35 = ($l8 === 0);
if ($t35) { break 1; }
$t36 = __loadI32($l19);
$t37 = F21::run(($l4) ? $l19 : $t36, $l10, $l9);
$t38 = $t37;
if ($t38) { continue 2; }
} while (false);
$t39 = __loadI64($l5 + 96);
$l20 = $t39;
$l6 = __add64($l20, 1);
$t40 = __loadI32($l5 + 88);
$l4 = ($t40 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t41 = __loadI32((($l19 + 24) & 0xFFFFFFFF));
$l21 = $t41;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, -1);
$t42 = ($l6 === 0);
if ($t42) { break 2; }
$t43 = __loadI32((($l4 + 4294967288) & 0xFFFFFFFF));
$l19 = $t43;
$t44 = ($l19 < $l7);
if ($t44) { break 2; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t45 = ($l19 !== $l7);
if ($t45) { continue 1; }
break 3;
}
} while (false);
$t46 = F74::run(($l5 + 88) & 0xFFFFFFFF, 8, 3987313295);
$l4 = $t46;
__storeI32($l4, $l7);
} while (false);
__storeI32($l4 + 4, $l21);
continue 1;
}
} while (false);
$t47 = __loadI64($l16 + 2440);
$l6 = $t47;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l6 === 0);
if ($t48) { break 2; }
do {
$t49 = __loadI32($l16 + 2432);
$l19 = ($t49 + $l4) & 0xFFFFFFFF;
$t50 = __loadI64((($l19 + 16) & 0xFFFFFFFF));
$l18 = $t50;
$t51 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l21 = (int)(($l18 < -6917529027641081856));
$t52 = ((($l21) ? ((__shru64($l18, 56)) & 31) : $t51) !== $l8);
if ($t52) { break 1; }
do {
$t53 = ($l8 === 0);
if ($t53) { break 1; }
$t54 = __loadI32($l19);
$t55 = F21::run(($l21) ? $l19 : $t54, $l10, $l9);
$t56 = $t55;
if ($t56) { break 2; }
} while (false);
$t57 = __loadI32((($l19 + 24) & 0xFFFFFFFF));
$l19 = $t57;
do {
$t58 = __loadI64($l5 + 96);
$l18 = $t58;
$t59 = ($l18 === 0);
if ($t59) { break 1; }
$t60 = __loadI32($l5 + 88);
$l22 = ((($t60 + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t61 = __loadI32($l22);
$l21 = $t61;
$t62 = (int)((__s32($l19) < __s32(0)));
$l19 = ($l21 + $l19) & 0xFFFFFFFF;
$t63 = ($t62 !== ((int)((__s32($l19) < __s32($l21)))));
if ($t63) { break 7; }
__storeI32($l22, $l19);
break 2;
} while (false);
$t64 = F74::run(($l5 + 88) & 0xFFFFFFFF, 8, 3987313295);
$l21 = $t64;
__storeI32($l21 + 4, $l19);
__storeI32($l21, $l7);
} while (false);
$l6 = __add64($l6, -1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t65 = __loadI64($l16 + 2416);
$l6 = $t65;
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = ($l6 === 0);
if ($t66) { break 2; }
do {
$t67 = __loadI32($l16 + 2408);
$l19 = ($t67 + $l4) & 0xFFFFFFFF;
$t68 = __loadI64((($l19 + 16) & 0xFFFFFFFF));
$l18 = $t68;
$t69 = __loadI64((($l19 + 8) & 0xFFFFFFFF));
$l21 = (int)(($l18 < -6917529027641081856));
$t70 = ((($l21) ? ((__shru64($l18, 56)) & 31) : $t69) !== $l8);
if ($t70) { break 1; }
do {
$t71 = ($l8 === 0);
if ($t71) { break 1; }
$t72 = __loadI32($l19);
$t73 = F21::run(($l21) ? $l19 : $t72, $l10, $l9);
$t74 = $t73;
if ($t74) { break 2; }
} while (false);
$t75 = __loadI32((($l19 + 24) & 0xFFFFFFFF));
$l19 = $t75;
do {
$t76 = __loadI64($l5 + 96);
$l18 = $t76;
$t77 = ($l18 === 0);
if ($t77) { break 1; }
$t78 = __loadI32($l5 + 88);
__storeI32((((($t78 + (((($l18 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), $l19);
break 2;
} while (false);
$t79 = F74::run(($l5 + 88) & 0xFFFFFFFF, 8, 3987313295);
$l21 = $t79;
__storeI32($l21 + 4, $l19);
__storeI32($l21, $l7);
} while (false);
$l6 = __add64($l6, -1);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t80 = ($l13 !== $l3);
if ($t80) { break 1; }
do {
$t81 = __loadI64($l5 + 80);
$t82 = ($t81 === 0);
if ($t82) { break 1; }
F85::run($l11);
} while (false);
__storeI64($l5 + 56, 0);
__storeI64($l5 + 48, 0);
__storeI64($l5 + 40, 0);
$t83 = __loadI32($l5 + 88);
$l19 = $t83;
$l4 = ($l19 + 4) & 0xFFFFFFFF;
$t84 = __loadI64($l5 + 96);
$l6 = $t84;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t85 = ($l6 === 0);
if ($t85) { break 2; }
$t86 = __loadI32($l4);
$l7 = $t86;
$t87 = F74::run(($l5 + 40) & 0xFFFFFFFF, 4, 3987313295);
__storeI32($t87, $l7);
$l6 = __add64($l6, -1);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t88 = __loadI64($l5 + 104);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
F85::run($l19);
} while (false);
$t90 = __loadI64($l5 + 56);
__storeI64($l0 + 16, $t90);
$t91 = __loadI64($l5 + 48);
__storeI64($l0 + 8, $t91);
$t92 = __loadI64($l5 + 40);
__storeI64($l0, $t92);
break 6;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t93 = ($l7 === 0);
if ($t93) { break 3; }
$t94 = F74::run(($l5 + 64) & 0xFFFFFFFF, 8, 3987313295);
$l4 = $t94;
__storeI328($l4 + 4, 1);
__storeI32($l4, $l13);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 24, 0);
__storeI64($l5 + 32, 0);
$t95 = __loadI32((($l15 + 4) & 0xFFFFFFFF));
$l19 = $t95;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = $l19;
$t96 = ($l4 === 4294967295);
if ($t96) { break 2; }
F133::run(($l5 + 16) & 0xFFFFFFFF, $l4);
$l19 = 4294967295;
$t97 = !__ltu64($l4, $l12);
if ($t97) { continue 1; }
$t98 = __loadI32((((($l14 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l19 = $t98;
continue 1;
}
} while (false);
$t99 = __loadI32($l5 + 16);
$l21 = $t99;
$t100 = __loadI64($l5 + 24);
$l6 = $t100;
$l4 = ((($l21 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t101 = ($l6 === 0);
if ($t101) { break 2; }
$t102 = __loadI32($l4);
$l19 = $t102;
$t103 = F74::run(($l5 + 64) & 0xFFFFFFFF, 8, 3987313295);
$l16 = $t103;
__storeI328($l16 + 4, 0);
__storeI32($l16, $l19);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l6 = __add64($l6, -1);
continue 1;
}
} while (false);
$t104 = __loadI64($l5 + 32);
$t105 = ($t104 === 0);
if ($t105) { break 7; }
F85::run($l21);
break 7;
} while (false);
F48::run(1993656647, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1993656647, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1993656647, 299);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t106 = __loadI64($l5 + 80);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
$t108 = __loadI6432U($l5 + 64);
F85::run($t108);
} while (false);
do {
$t109 = __loadI64($l5 + 104);
$t110 = ($t109 === 0);
if ($t110) { break 1; }
$t111 = __loadI6432U($l5 + 88);
F85::run($t111);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 112) & 0xFFFFFFFF;
return;
} while (false);
__storeI64($l5 + 96, $l6);
} while (false);
$t112 = __loadI64($l5 + 72);
$l6 = $t112;
continue 1;
}
}
}
