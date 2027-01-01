<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F902 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l8 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = F270::run($l2, 8, 2815587653);
$l9 = ($t1 & 0xFFFFFFFF);
$t2 = ($l5 <= (0.001));
if ($t2) { break 1; }
F78::run($l8, 0, 0, 0, 8, $l2, 0, 2815587653);
__storeI64($l8 + 32, 0);
__storeI32($l8 + 28, 0);
$t3 = __loadI64($l8 + 16);
__storeI64($l8 + 40, $t3);
$t4 = __loadI64($l8);
__storeI6432($l8 + 24, $t4);
$l10 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l10 === 0);
if ($t5) { break 2; }
$t6 = __loadF64($l1);
F894::run(($l8 + 24) & 0xFFFFFFFF, $t6);
$l10 = __add64($l10, -1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t7 = (($l6 & 255) !== 1);
if ($t7) { break 1; }
$t8 = ($l7 > (0.001));
if ($t8) { break 2; }
} while (false);
$t9 = __loadI32($l8 + 24);
$l11 = $t9;
$t10 = __loadI64($l8 + 32);
$l12 = $t10;
break 2;
} while (false);
$t11 = F270::run($l2, 8, 2815587653);
$l13 = $t11;
$l14 = ($l13 & 0xFFFFFFFF);
$l10 = 0;
$t12 = __loadI32($l8 + 24);
$l11 = $t12;
$t13 = __loadI64($l8 + 32);
$l12 = $t13;
$l15 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l10 & 0xFFFFFFFF);
$l1 = ($l3 + (__mul32($l16, 24))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l2 === $l10);
if ($t14) { break 2; }
$t15 = ($l4 === $l10);
if ($t15) { break 7; }
do {
do {
$t16 = __loadI328U((($l1 + 17) & 0xFFFFFFFF));
$t17 = $t16;
if ($t17) { break 1; }
$t18 = __loadI328U($l1);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$t20 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l18 = $t20;
$t21 = (((int)(($l18 > (0.0)))) === 0);
if ($t21) { break 1; }
$t22 = !__ltu64($l10, $l12);
if ($t22) { break 8; }
$t23 = __loadF64($l17);
$t24 = F152::run(0.0, ($l7 * (__fdiv($l18, (100.0)))) - $t23);
$l18 = $t24;
$t25 = ($l18 > (0.001));
if ($t25) { break 2; }
} while (false);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l10 = __add64($l10, 1);
__storeF64((($l14 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l18);
$l15 = $l15 + $l18;
continue 2;
} while (false);
break;
}
do {
$t26 = (((int)(($l15 > (0.001)))) === 0);
if ($t26) { break 1; }
$l10 = 0;
$l1 = 0;
$t27 = F157::run($l15, $l5);
$l18 = $t27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l2 === $l10);
if ($t28) { break 2; }
do {
$t29 = __loadF64((($l14 + $l1) & 0xFFFFFFFF));
$l7 = $t29;
$t30 = (((int)(($l7 > (0.001)))) === 0);
if ($t30) { break 1; }
$l17 = ($l9 + $l1) & 0xFFFFFFFF;
$l7 = $l18 * (__fdiv($l7, $l15));
$t31 = __loadF64($l17);
__storeF64($l17, $l7 + $t31);
$t32 = !__ltu64($l10, $l12);
if ($t32) { break 6; }
$l17 = ($l11 + $l1) & 0xFFFFFFFF;
$t33 = __loadF64($l17);
__storeF64($l17, $l7 + $t33);
} while (false);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l13 & 4294967295);
$l5 = $l5 - $l18;
$t34 = (((int)(($l5 <= (0.001)))) === 0);
if ($t34) { break 2; }
$t35 = __loadI64($l8 + 40);
$t36 = (((int)(($t35 === 0))) === 0);
if ($t36) { break 8; }
break 9;
} while (false);
F85::run($l13 & 4294967295);
} while (false);
$l15 = 0.0;
$l13 = 0;
$l19 = (int)((($l6 & 255) === 0));
$l20 = 0;
$l21 = 0;
$l18 = 0.0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = (__ltu64($l12, $l13)) ? $l13 : $l12;
$l16 = ($l13 & 0xFFFFFFFF);
$l14 = ($l3 + (__mul32($l16, 24))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l16;
$l1 = $l14;
$l10 = $l13;
$t37 = ($l2 === $l10);
if ($t37) { break 2; }
$t38 = ($l4 === $l10);
if ($t38) { break 6; }
do {
$t39 = __loadI328U((($l1 + 17) & 0xFFFFFFFF));
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
$t41 = ($l22 === $l10);
if ($t41) { break 6; }
$l13 = __add64($l10, 1);
$l14 = ($l1 + 24) & 0xFFFFFFFF;
$l16 = ($l23 + 1) & 0xFFFFFFFF;
$t42 = __loadF64($l17);
$l7 = $t42;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$t43 = ($l7 <= (0.001));
if ($t43) { continue 2; }
} while (false);
break;
}
$l13 = __add64($l10, 1);
$l17 = 0;
do {
$t44 = __loadI328U($l1 + 16);
$t45 = $t44;
if ($t45) { break 1; }
$t46 = __loadI328U($l1);
$l17 = ((int)(($t46 === 0))) | $l19;
} while (false);
$t47 = !__ltu64($l10, $l12);
if ($t47) { break 3; }
do {
$t48 = __loadF64((($l11 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t48;
$t49 = (((int)(($l7 > (0.001)))) === 0);
if ($t49) { break 1; }
$l18 = ($l17) ? ($l18 + $l7) : $l18;
$l15 = $l15 + $l7;
continue 3;
} while (false);
$l20 = __add64($l20, 1);
$l21 = __add64($l21, $l17);
continue 2;
} while (false);
break;
}
$t50 = (((int)(($l18 > (0.001)))) === 0);
if ($t50) { break 7; }
$l13 = 0;
$l16 = $l6 & 255;
$l22 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = ($l13 & 0xFFFFFFFF);
$l1 = ($l3 + (__mul32($l17, 24))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l17 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = $l13;
do {
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t51 = ($l2 === $l10);
if ($t51) { break 2; }
$t52 = ($l4 === $l10);
if ($t52) { break 3; }
do {
do {
$t53 = __loadI328U((($l1 + 17) & 0xFFFFFFFF));
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
$t55 = !__ltu64($l10, $l12);
if ($t55) { break 6; }
$t56 = __loadF64($l17);
$t57 = ($t56 <= (0.001));
if ($t57) { break 2; }
} while (false);
$t58 = __loadI328U((($l1 + 16) & 0xFFFFFFFF));
$t59 = $t58;
if ($t59) { break 1; }
do {
$t60 = ($l16 === 0);
if ($t60) { break 1; }
$t61 = __loadI328U($l1);
$t62 = $t61 & 255;
if ($t62) { break 2; }
} while (false);
$t63 = !__ltu64($l10, $l12);
if ($t63) { break 6; }
$t64 = __loadF64($l17);
$t65 = ($t64 > (0.001));
if ($t65) { break 10; }
} while (false);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = 0;
$l23 = $l6 & 255;
$t66 = F621::run($l5);
$l15 = $t66;
$l5 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ($l10 & 0xFFFFFFFF);
$l1 = ($l3 + (__mul32($l16, 24))) & 0xFFFFFFFF;
$l17 = ($l11 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l2 === $l10);
if ($t67) { break 18; }
$t68 = ($l4 === $l10);
if ($t68) { break 8; }
do {
do {
do {
$t69 = __loadI328U((($l1 + 17) & 0xFFFFFFFF));
$l14 = $t69;
$t70 = ($l14 !== 1);
if ($t70) { break 1; }
$t71 = !__ltu64($l10, $l12);
if ($t71) { break 9; }
$t72 = __loadF64($l17);
$t73 = ($t72 <= (0.001));
if ($t73) { break 2; }
} while (false);
$t74 = __loadI328U((($l1 + 16) & 0xFFFFFFFF));
$t75 = $t74;
if ($t75) { break 1; }
do {
$t76 = ($l23 === 0);
if ($t76) { break 1; }
$t77 = __loadI328U($l1);
$t78 = $t77 & 255;
if ($t78) { break 2; }
} while (false);
$t79 = !__ltu64($l10, $l12);
if ($t79) { break 9; }
$t80 = __loadF64($l17);
$l7 = $t80;
$t81 = ($l7 > (0.001));
if ($t81) { break 2; }
} while (false);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t82 = ($l10 !== $l22);
if ($t82) { break 1; }
$t83 = F152::run(0.0, $l5);
$l7 = $t83;
break 2;
} while (false);
$t84 = F621::run($l15 * (__fdiv($l7, $l18)));
$l7 = $t84;
$l5 = $l5 - $l7;
} while (false);
$l10 = __add64($l10, 1);
$t85 = $l14;
if ($t85) { continue 1; }
$l1 = ($l9 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t86 = __loadF64($l1);
__storeF64($l1, $l7 + $t86);
continue 1;
}
} while (false);
F48::run(1407793826, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 258);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 308);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = __add64($l10, 1);
$l22 = $l10;
continue 1;
}
} while (false);
F48::run(1407793826, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 175);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t87 = ($l21 === 0);
if ($t87) { break 1; }
$l7 = __fdiv($l5, (__u64tof($l21)));
$l10 = 0;
$l1 = 0;
$l17 = $l6 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t88 = ($l2 === $l10);
if ($t88) { break 1; }
$t89 = ($l4 !== $l10);
if ($t89) { break 2; }
F48::run(1407793826, 396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t90 = __loadI64($l8 + 40);
$t91 = (((int)(($t90 === 0))) === 0);
if ($t91) { break 9; }
break 10;
} while (false);
do {
$t92 = __loadI328U((($l3 + 17) & 0xFFFFFFFF));
$t93 = $t92;
if ($t93) { break 1; }
$t94 = __loadI328U((($l3 + 16) & 0xFFFFFFFF));
$t95 = $t94;
if ($t95) { break 1; }
do {
$t96 = ($l17 === 0);
if ($t96) { break 1; }
$t97 = __loadI328U($l3);
$t98 = $t97 & 255;
if ($t98) { break 2; }
} while (false);
$t99 = !__ltu64($l10, $l12);
if ($t99) { break 4; }
$t100 = __loadF64((($l11 + $l1) & 0xFFFFFFFF));
$t101 = (((int)(($t100 <= (0.001)))) === 0);
if ($t101) { break 1; }
$l16 = ($l9 + $l1) & 0xFFFFFFFF;
$t102 = __loadF64($l16);
__storeF64($l16, $l7 + $t102);
} while (false);
$l10 = __add64($l10, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t103 = (((int)(($l15 > (0.001)))) === 0);
if ($t103) { break 1; }
$l1 = ($l3 + 17) & 0xFFFFFFFF;
$l10 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t104 = ($l2 === $l10);
if ($t104) { break 1; }
$t105 = ($l4 !== $l10);
if ($t105) { break 2; }
F48::run(1407793826, 448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t106 = __loadI64($l8 + 40);
$t107 = (((int)(($t106 === 0))) === 0);
if ($t107) { break 9; }
break 10;
} while (false);
do {
$t108 = __loadI328U($l1);
$t109 = $t108;
if ($t109) { break 1; }
$t110 = !__ltu64($l10, $l12);
if ($t110) { break 5; }
$t111 = __loadF64((($l11 + $l17) & 0xFFFFFFFF));
$l7 = $t111;
$t112 = (((int)(($l7 > (0.001)))) === 0);
if ($t112) { break 1; }
$l3 = ($l9 + $l17) & 0xFFFFFFFF;
$t113 = __loadF64($l3);
__storeF64($l3, ($l5 * (__fdiv($l7, $l15))) + $t113);
} while (false);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t114 = ($l20 === 0);
if ($t114) { break 4; }
$l1 = ($l3 + 17) & 0xFFFFFFFF;
$l7 = __fdiv($l5, (__u64tof($l20)));
$l10 = 0;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t115 = ($l2 === $l10);
if ($t115) { break 1; }
$t116 = ($l4 !== $l10);
if ($t116) { break 2; }
F48::run(1407793826, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t117 = __loadI64($l8 + 40);
$t118 = (((int)(($t117 === 0))) === 0);
if ($t118) { break 8; }
break 9;
} while (false);
do {
$t119 = __loadI328U($l1);
$t120 = $t119;
if ($t120) { break 1; }
$t121 = !__ltu64($l10, $l12);
if ($t121) { break 5; }
$t122 = __loadF64((($l11 + $l17) & 0xFFFFFFFF));
$t123 = (((int)(($t122 <= (0.001)))) === 0);
if ($t123) { break 1; }
$l3 = ($l9 + $l17) & 0xFFFFFFFF;
$t124 = __loadF64($l3);
__storeF64($l3, $l7 + $t124);
} while (false);
$l10 = __add64($l10, 1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1407793826, 421);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1407793826, 499);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t125 = __loadI64($l8 + 40);
$t126 = (((int)(($t125 === 0))) === 0);
if ($t126) { break 2; }
break 3;
} while (false);
$t127 = __loadI64($l8 + 40);
$t128 = ($t127 === 0);
if ($t128) { break 2; }
} while (false);
F85::run($l11);
} while (false);
__storeI64($l0 + 16, $l2);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l8 + 48) & 0xFFFFFFFF;
}
}
