<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2404 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = F270::run($l2, 1, 3221789689);
$l5 = $t0;
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
$l6 = 0;
$l7 = $l2;
$l8 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === 0);
if ($t1) { break 2; }
do {
$t2 = __loadI32($l8);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = F74::run(($l4 + 8) & 0xFFFFFFFF, 4, 3221789689);
__storeI32($t4, $l6);
} while (false);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = ($l5 & 0xFFFFFFFF);
$t5 = __loadI64($l4 + 16);
$l7 = $t5;
$l10 = ($l7 & 0xFFFFFFFF);
do {
do {
do {
$t6 = __ltu64(1, $l7);
if ($t6) { break 1; }
do {
do {
$t7 = $l10;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 2; } else { break 1; }
} while (false);
$t8 = __loadI64($l4 + 24);
$t9 = ($t8 === 0);
if ($t9) { break 4; }
$t10 = __loadI6432U($l4 + 8);
F85::run($t10);
break 4;
} while (false);
$t11 = __loadI32($l4 + 8);
$l6 = $t11;
$t12 = __loadI32($l6);
$l8 = $t12;
do {
$t13 = __loadI64($l4 + 24);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
F85::run($l6);
} while (false);
$t15 = !__ltu64($l8, $l2);
if ($t15) { break 2; }
__storeI328((($l9 + $l8) & 0xFFFFFFFF), 1);
break 3;
} while (false);
$l11 = ($l2 & 0xFFFFFFFF);
$t16 = __loadI32($l4 + 8);
$l12 = $t16;
$l13 = $l12;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t17 = ($l5 === $l7);
if ($t17) { break 1; }
$t18 = __loadI32((($l12 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t18;
$t19 = ($l14 >= $l11);
if ($t19) { break 3; }
$l15 = __add64($l5, 1);
$t20 = __loadI32((($l1 + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t20;
$l8 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t21 = (((int)(($l5 === 0))) === 0);
if ($t21) { break 1; }
$l5 = 0;
break 6;
} while (false);
$t22 = __loadI32($l8);
$l6 = $t22;
$t23 = ($l6 >= $l11);
if ($t23) { break 3; }
$t24 = __loadI32((($l1 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t25 = ($t24 <= $l16);
if ($t25) { break 5; }
__storeI32((($l8 + 4) & 0xFFFFFFFF), $l6);
$l5 = __add64($l5, -1);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t26 = F270::run($l7, 4, 3221789689);
$l17 = $t26;
$l16 = ($l17 & 0xFFFFFFFF);
$l8 = 0;
$l5 = $l7;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l5 === 0);
if ($t27) { break 2; }
$t28 = __loadI32((($l12 + $l8) & 0xFFFFFFFF));
$l6 = $t28;
$t29 = ($l6 >= $l11);
if ($t29) { break 3; }
$t30 = __loadI32((($l1 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32((($l16 + $l8) & 0xFFFFFFFF), $t30);
$l5 = __add64($l5, -1);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t31 = __loadI32($l16);
$l6 = $t31;
$l8 = ($l16 + 4) & 0xFFFFFFFF;
$t32 = __loadI32($l8);
$l1 = ($l6 + $t32) & 0xFFFFFFFF;
$t33 = ($l1 < $l6);
if ($t33) { break 1; }
__storeI32($l16, $l1);
$l15 = __add64($l7, -1);
$l18 = (__ltu64(1, $l15)) ? $l15 : 1;
$l5 = 0;
$l19 = 2;
$l6 = 1;
$l20 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t34 = ($l18 === $l20);
if ($t34) { break 1; }
do {
do {
do {
$t35 = !__ltu64($l19, $l7);
if ($t35) { break 1; }
$t36 = !__ltu64($l5, $l7);
if ($t36) { break 8; }
$t37 = __loadI32((($l16 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t38 = __loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t38;
$t39 = ($t37 >= $l1);
if ($t39) { break 2; }
} while (false);
$t40 = !__ltu64($l5, $l7);
if ($t40) { break 6; }
$l1 = ($l16 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t41 = __loadI32($l1);
__storeI32($l8, $t41);
__storeI32($l1, $l6);
$l5 = __add64($l5, 1);
break 2;
} while (false);
__storeI32($l8, $l1);
$l19 = __add64($l19, 1);
} while (false);
do {
$t42 = !__ltu64($l19, $l7);
if ($t42) { break 1; }
do {
$t43 = __ltu64($l5, $l20);
if ($t43) { break 1; }
$t44 = __loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t44;
break 8;
} while (false);
$t45 = __loadI32((($l16 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t46 = __loadI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t46;
$t47 = ($t45 >= $l1);
if ($t47) { break 7; }
} while (false);
$t48 = !__ltu64($l5, $l7);
if ($t48) { break 3; }
$t49 = __loadI32($l8);
$l1 = $t49;
$l13 = ($l16 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t50 = __loadI32($l13);
$l14 = ($l1 + $t50) & 0xFFFFFFFF;
$t51 = ($l14 < $l1);
if ($t51) { break 2; }
__storeI32($l8, $l14);
__storeI32($l13, $l6);
$l5 = __add64($l5, 1);
break 7;
} while (false);
$l6 = 0;
$l19 = __add64($l7, -2);
__storeI32((($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
do {
do {
do {
$t52 = __ltu64($l7, 3);
if ($t52) { break 1; }
$l8 = ((((($l10 << (2 & 31)) & 0xFFFFFFFF) + $l16) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l5 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = __loadI32($l8);
$l1 = $t53;
$t54 = !__ltu64($l1, $l7);
if ($t54) { break 4; }
$t55 = __loadI32((($l16 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = ($t55 + 1) & 0xFFFFFFFF;
$t56 = ($l1 === 0);
if ($t56) { break 3; }
__storeI32($l8, $l1);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
$t57 = ($l7 !== $l5);
if ($t57) { continue 1; }
break;
}
} while (false);
$l5 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t58 = ($l5 < 1);
if ($t58) { break 1; }
$l8 = ($l16 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l21 = (($l19 < -1)) ? $l19 : -1;
$l18 = __sub64($l19, $l21);
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t59 = ($l19 >= 0);
if ($t59) { break 1; }
$l19 = $l21;
break 6;
} while (false);
$t60 = !__ltu64($l19, $l7);
if ($t60) { break 4; }
do {
$t61 = __loadI32($l8);
$t62 = ($t61 === $l6);
if ($t62) { break 1; }
$l18 = $l20;
break 6;
} while (false);
$l22 = __add64($l20, 1);
$t63 = ($l22 < $l20);
if ($t63) { break 3; }
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l19 = __add64($l19, -1);
$l20 = $l22;
continue 1;
}
} while (false);
$t64 = F270::run(64, 4, 3221789689);
$l22 = $t64;
$l13 = ($l22 & 0xFFFFFFFF);
$l5 = $l7;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l5 === 0);
if ($t65) { break 2; }
$t66 = __loadI32($l16);
$l8 = $t66;
$l8 = ($l13 + ((((($l8 < 63)) ? $l8 : 63) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t67 = __loadI32($l8);
$l6 = ($t67 + 1) & 0xFFFFFFFF;
$t68 = ($l6 === 0);
if ($t68) { break 3; }
__storeI32($l8, $l6);
$l5 = __add64($l5, -1);
$l16 = ($l16 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l17 & 4294967295);
$l20 = $l3;
$l5 = __add64($l20, -63);
$l16 = ($l13 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = ($l16 + 4) & 0xFFFFFFFF;
$l18 = (($l3 + 1) & 0xFFFFFFFF);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t69 = ($l5 !== 0);
if ($t69) { break 1; }
$l8 = ($l13 + 4) & 0xFFFFFFFF;
$l5 = __add64($l20, -1);
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l5 === -1);
if ($t70) { break 4; }
$t71 = __loadI6432U($l8);
$l19 = __add64($l15, ($t71 << ($l5 & 63)));
$t72 = __ltu64($l19, $l15);
if ($t72) { break 5; }
$l5 = __add64($l5, -1);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l15 = $l19;
continue 1;
}
} while (false);
$t73 = __loadI32($l16);
$l6 = $t73;
$t74 = __loadI32($l8);
$l1 = ($l6 + $t74) & 0xFFFFFFFF;
$t75 = ($l1 < $l6);
if ($t75) { break 4; }
__storeI32($l16, $l1);
__storeI32($l8, 0);
$l5 = __add64($l5, 1);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l19 = 1 << ($l20 & 63);
$l20 = (($l3 + 4294967295) & 0xFFFFFFFF);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t76 = ($l15 !== $l19);
if ($t76) { break 1; }
$l16 = ($l12 + 4294967292) & 0xFFFFFFFF;
$l5 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l5 === $l18);
if ($t77) { break 3; }
$l15 = __add64($l5, 1);
$l8 = ($l16 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = ($l5 & 0xFFFFFFFF);
$t78 = __loadI6432U((($l13 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t78;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t79 = (((int)(($l5 === 0))) === 0);
if ($t79) { break 1; }
$l5 = $l15;
continue 3;
} while (false);
do {
$t80 = ($l7 === 0);
if ($t80) { break 1; }
$t81 = __loadI32($l8);
$l6 = $t81;
$t82 = ($l6 >= $l11);
if ($t82) { break 4; }
__storeI328((($l9 + $l6) & 0xFFFFFFFF), $l1);
$l7 = __add64($l7, -1);
$l5 = __add64($l5, -1);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
F45::run(1610894844, 577);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 580);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l22 & 4294967295);
$t83 = __loadI64($l4 + 24);
$t84 = ($t83 === 0);
if ($t84) { break 30; }
F85::run($l12);
break 30;
} while (false);
do {
$t85 = __loadI32($l16);
$l8 = $t85;
$l6 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t86 = ($l6 > $l8);
if ($t86) { break 1; }
__storeI32($l16, $l6);
$l8 = $l16;
$l5 = $l20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t87 = ($l5 === 0);
if ($t87) { break 2; }
$l5 = __add64($l5, -1);
$l6 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l8 = $l1;
$t88 = __loadI32($l6);
$l6 = $t88;
$t89 = ($l6 === 0);
if ($t89) { continue 1; }
break;
}
__storeI32($l1, ($l6 + 4294967295) & 0xFFFFFFFF);
$l6 = ($l1 + 4) & 0xFFFFFFFF;
$t90 = __loadI32($l6);
$l8 = $t90;
$l1 = ($l8 + 2) & 0xFFFFFFFF;
$t91 = ($l1 < $l8);
if ($t91) { break 4; }
__storeI32($l6, $l1);
} while (false);
$l5 = __add64($l15, -1);
$t92 = __ltu64($l15, $l5);
if ($t92) { break 4; }
$l15 = $l5;
continue 2;
} while (false);
break;
}
F45::run(1610894844, 492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 533);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 551);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 462);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 334);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l16 + (((($l15 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t93 = ($l5 <= $l18);
if ($t93) { break 2; }
$t94 = !__ltu64($l15, $l7);
if ($t94) { break 3; }
__storeI32($l8, $l6);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l5 = __add64($l5, -1);
$l15 = __add64($l15, -1);
continue 1;
}
} while (false);
$t95 = ((__add64($l18, 4611686018427387904)) <= -1);
if ($t95) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t96 = ($l6 === 0);
if ($t96) { break 4; }
$l5 = $l18 << (1 & 63);
continue 2;
} while (false);
break;
}
F48::run(1610894844, 359);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 281);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1610894844, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 218);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t97 = __loadI32($l8);
$l13 = $t97;
$l1 = ($l13 + $l1) & 0xFFFFFFFF;
$t98 = ($l1 >= $l13);
if ($t98) { break 1; }
F45::run(1610894844, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l8, $l1);
$l19 = __add64($l19, 1);
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
F45::run(1610894844, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1610894844, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32((($l12 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
$l13 = ($l13 + 4) & 0xFFFFFFFF;
$l5 = $l15;
continue 1;
}
} while (false);
F48::run(1610894844, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
