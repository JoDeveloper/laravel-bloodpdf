<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2367 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$t0 = !__ltu64($l1, 64);
if ($t0) { break 1; }
$t1 = F2405::run($l4, $l1);
$l7 = $t1;
do {
$t2 = __loadI32($l3 + 8);
$l8 = $t2;
$t3 = ($l8 >= 64);
if ($t3) { break 1; }
$l9 = ($l0 + 4) & 0xFFFFFFFF;
$l10 = __add64($l1, -8);
$l11 = ($l8 + 3) & 0xFFFFFFFF;
$l12 = ($l0 - (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = ($l12 + 4) & 0xFFFFFFFF;
$t4 = __loadI64($l3);
$l14 = $t4 | ((($l2 & 1) ? 3 : 2) << ($l8 & 63));
$t5 = __loadI64($l4 + 16);
$l15 = $t5;
$t6 = __loadI64($l4 + 8);
$l16 = $t6;
$t7 = __loadI32($l4);
$l17 = $t7;
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t8 = !__ltu64($l18, $l1);
if ($t8) { break 1; }
$t9 = __ltu64($l1, (__add64($l18, 4)));
if ($t9) { break 2; }
do {
$l19 = ($l18 & 0xFFFFFFFF);
$t10 = __loadI32((($l0 + $l19) & 0xFFFFFFFF));
$l20 = $t10;
$l8 = (__mul32($l20, 2654435761)) >> (19 & 31);
$t11 = !__ltu64($l8, $l16);
if ($t11) { break 1; }
do {
$l21 = __add64($l7, $l18);
$t12 = __ltu64($l21, $l7);
if ($t12) { break 1; }
$l8 = ($l8 << (1 & 31)) & 0xFFFFFFFF;
$t13 = __loadI3216U((($l17 + $l8) & 0xFFFFFFFF));
$l22 = $t13;
$l23 = $l22;
$l24 = ($l21 & 0xFFFFFFFF);
do {
$t14 = ($l15 !== 0);
if ($t14) { break 1; }
__storeI64($l6 + 232, 0);
__storeI64($l6 + 224, $l16);
__storeI32($l6 + 220, 0);
__storeI32($l6 + 216, $l17);
F1300::run(($l6 + 216) & 0xFFFFFFFF, $l16, $l16, 2281497913);
$t15 = __loadI32($l6 + 216);
$l17 = $t15;
$t16 = __loadI64($l6 + 224);
$l16 = $t16;
$t17 = __loadI64($l6 + 232);
$l15 = $t17;
__storeI64($l4 + 16, $l15);
__storeI64($l4 + 8, $l16);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l17);
} while (false);
__storeI3216((($l17 + $l8) & 0xFFFFFFFF), $l24);
$t18 = __ltu64($l23, $l7);
if ($t18) { break 4; }
$l25 = __sub64($l23, $l7);
$t19 = !__ltu64($l25, $l18);
if ($t19) { break 4; }
$t20 = __loadI32((($l0 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t21 = ($t20 !== $l20);
if ($t21) { break 4; }
$l26 = __sub64($l18, $l25);
$l8 = ($l13 + $l22) & 0xFFFFFFFF;
$l24 = ($l9 + $l19) & 0xFFFFFFFF;
$l27 = __sub64($l1, $l18);
$l23 = 4;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$l21 = __add64($l23, 8);
$t22 = __ltu64($l21, $l23);
if ($t22) { break 1; }
do {
$t23 = __ltu64($l27, $l21);
if ($t23) { break 1; }
$t24 = __ltu64($l1, 8);
if ($t24) { break 3; }
$t25 = __ltu64($l10, (__add64($l25, $l23)));
if ($t25) { break 3; }
$t26 = __ltu64($l10, (__add64($l18, $l23)));
if ($t26) { break 4; }
$t27 = __loadI64($l8);
$l28 = $t27;
$t28 = __loadI64($l24);
$l29 = $t28;
$t29 = ($l28 === $l29);
if ($t29) { break 5; }
$l23 = __add64((__shru64((__ctz64(($l29 ^ $l28))), 3)), $l23);
} while (false);
$l8 = ($l12 + (($l22 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = ($l0 + (((__add64($l23, $l18)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = !__ltu64($l27, $l21);
if ($t30) { break 2; }
$t31 = !__ltu64($l23, $l27);
if ($t31) { break 2; }
$t32 = __loadI328U($l8);
$t33 = __loadI328U($l24);
$t34 = ($t32 !== $t33);
if ($t34) { break 2; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l24 = ($l24 + 1) & 0xFFFFFFFF;
$l23 = __add64($l23, 1);
continue 1;
}
} while (false);
$l8 = ($l23 & 0xFFFFFFFF);
$t35 = ($l8 <= 3);
if ($t35) { break 16; }
$t36 = ($l8 >= 259);
if ($t36) { break 6; }
$t37 = ($l11 >= 64);
if ($t37) { break 7; }
$l20 = ($l26 & 0xFFFFFFFF);
$t38 = __loadI32((((($l8 << (2 & 31)) & 0xFFFFFFFF) + 1236384) & 0xFFFFFFFF));
$l22 = $t38;
$l24 = (($l22 >> (16 & 31)) + $l11) & 0xFFFFFFFF;
do {
do {
$t39 = !__ltu64($l26, 5);
if ($t39) { break 1; }
$l19 = ($l20 + 4294967295) & 0xFFFFFFFF;
$t40 = ($l19 > $l20);
if ($t40) { break 10; }
$t41 = ($l24 >= 64);
if ($t41) { break 11; }
$l20 = ($l24 + 5) & 0xFFFFFFFF;
$t42 = __loadI648U((($l19 + 1237996) & 0xFFFFFFFF));
$l21 = $t42 << ($l24 & 63);
break 2;
} while (false);
$l20 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l19 = (int)(($l20 > 15));
$l2 = ($l19) ? 4 : 0;
$l19 = ($l19) ? ($l20 >> (4 & 31)) : $l20;
$l30 = (int)(($l19 > 3));
$l2 = (($l30) ? ($l2 | 2) : $l2) | ((int)(((($l30) ? ($l19 >> (2 & 31)) : $l19) > 1)));
$l19 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t43 = ($l19 > $l2);
if ($t43) { break 11; }
$t44 = ($l24 >= 64);
if ($t44) { break 12; }
$t45 = __loadI328U(((((($l20 >> ($l19 & 31)) & 1) | (($l2 << (1 & 31)) & 0xFFFFFFFF)) + 1237996) & 0xFFFFFFFF));
$l21 = ((((($l20 & (((4294967295 << ($l19 & 31)) & 0xFFFFFFFF) ^ 4294967295)) << (5 & 31)) & 0xFFFFFFFF) | $t45)) << ($l24 & 63);
$l20 = ((($l19 + $l24) & 0xFFFFFFFF) + 5) & 0xFFFFFFFF;
} while (false);
$l23 = $l23 & 4294967295;
$l21 = $l21 | ((($l22 & 65535)) << ($l11 & 63));
do {
$t46 = ($l8 > 6);
if ($t46) { break 1; }
$t47 = __ltu64($l1, (__add64($l18, 5)));
if ($t47) { break 1; }
$l27 = __add64($l18, 1);
$t48 = __loadI32((($l0 + (($l27 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l11 = (__mul32($t48, 2654435761)) >> (19 & 31);
$t49 = !__ltu64($l11, $l16);
if ($t49) { break 13; }
$l8 = ((__add64($l7, $l27)) & 0xFFFFFFFF);
do {
$t50 = ($l15 !== 0);
if ($t50) { break 1; }
__storeI64($l6 + 232, 0);
__storeI64($l6 + 224, $l16);
__storeI32($l6 + 220, 0);
__storeI32($l6 + 216, $l17);
F1300::run(($l6 + 216) & 0xFFFFFFFF, $l16, $l16, 2281497913);
$t51 = __loadI32($l6 + 216);
$l17 = $t51;
$t52 = __loadI64($l6 + 224);
$l16 = $t52;
$t53 = __loadI64($l6 + 232);
$l15 = $t53;
__storeI64($l4 + 16, $l15);
__storeI64($l4 + 8, $l16);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l17);
} while (false);
__storeI3216((($l17 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l8);
} while (false);
$l11 = $l20;
break 17;
} while (false);
F45::run(1140748956, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1140748956, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1140748956, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
$l23 = $l21;
continue 1;
}
} while (false);
F48::run(1140748956, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(1140748956, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1140748956, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(1140748956, 233);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1140748956, 317);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(1140748956, 354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1140748956, 389);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1140748956, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1140748956, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l3, $l14);
__storeI32($l3 + 8, ($l11 + 7) & 0xFFFFFFFF);
F373::run($l3, $l5);
break 6;
} while (false);
do {
$t54 = ($l11 <= 63);
if ($t54) { break 1; }
F47::run(1140748956, 418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = __loadI328U((($l0 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t56 = __loadI3216U((((($t55 << (1 & 31)) & 0xFFFFFFFF) + 1237420) & 0xFFFFFFFF));
$l8 = $t56;
$l21 = (($l8 & 4095)) << ($l11 & 63);
$l23 = 1;
$l11 = (($l8 >> (12 & 31)) + $l11) & 0xFFFFFFFF;
} while (false);
$l18 = __add64($l23, $l18);
$l14 = $l21 | $l14;
$t57 = ($l11 < 32);
if ($t57) { continue 1; }
F656::run($l5, ($l14 & 0xFFFFFFFF));
$l11 = ($l11 + 4294967264) & 0xFFFFFFFF;
$l14 = __shru64($l14, 32);
continue 1;
}
} while (false);
F47::run(1140748956, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = F2405::run($l4, $l1);
$l21 = $t58;
do {
$t59 = __loadI64($l4 + 56);
$t60 = ($t59 === 0);
if ($t60) { break 1; }
__storeI64($l4 + 56, 0);
} while (false);
$l17 = ($l4 + 48) & 0xFFFFFFFF;
$l9 = ($l0 + 4) & 0xFFFFFFFF;
$l29 = __add64($l1, -5);
$l10 = __add64($l1, -4);
$l13 = ($l0 - (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = ($l13 + 4) & 0xFFFFFFFF;
$l23 = 0;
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
$t61 = !__ltu64($l23, $l1);
if ($t61) { break 1; }
$l24 = ($l23 & 0xFFFFFFFF);
$l11 = ($l0 + $l24) & 0xFFFFFFFF;
do {
$t62 = !__ltu64($l10, $l23);
if ($t62) { break 1; }
$t63 = __loadI328U($l11);
$l11 = $t63;
break 9;
} while (false);
$t64 = __loadI64($l4 + 8);
$l27 = $t64;
$t65 = __loadI32($l11);
$l11 = $t65;
$l20 = (__mul32($l11, 2654435761)) >> (19 & 31);
$t66 = !__ltu64($l20, $l27);
if ($t66) { break 5; }
$l14 = __add64($l21, $l23);
$t67 = __ltu64($l14, $l21);
if ($t67) { break 4; }
$t68 = __loadI32($l4);
$l8 = $t68;
$l20 = ($l20 << (1 & 31)) & 0xFFFFFFFF;
$t69 = __loadI3216U((($l8 + $l20) & 0xFFFFFFFF));
$l19 = $t69;
$l18 = $l19;
$l22 = ($l14 & 0xFFFFFFFF);
do {
$t70 = __loadI64($l4 + 16);
$t71 = ($t70 !== 0);
if ($t71) { break 1; }
__storeI64($l6 + 232, 0);
__storeI64($l6 + 224, $l27);
__storeI32($l6 + 220, 0);
__storeI32($l6 + 216, $l8);
F1300::run(($l6 + 216) & 0xFFFFFFFF, $l27, $l27, 2306936221);
$t72 = __loadI32($l6 + 216);
$l8 = $t72;
$t73 = __loadI64($l6 + 224);
$l14 = $t73;
$t74 = __loadI64($l6 + 232);
__storeI64($l4 + 16, $t74);
__storeI64($l4 + 8, $l14);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l8);
} while (false);
__storeI3216((($l8 + $l20) & 0xFFFFFFFF), $l22);
$t75 = __ltu64($l18, $l21);
if ($t75) { break 8; }
$l18 = __sub64($l18, $l21);
$t76 = !__ltu64($l18, $l23);
if ($t76) { break 8; }
$l28 = __sub64($l23, $l18);
$t77 = __ltu64(32767, $l28);
if ($t77) { break 8; }
$t78 = __loadI32((($l0 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t79 = ($t78 !== $l11);
if ($t79) { break 8; }
$l18 = __sub64($l1, $l23);
$l27 = (__ltu64($l18, 258)) ? $l18 : 258;
$l8 = ($l12 + $l19) & 0xFFFFFFFF;
$l24 = ($l9 + $l24) & 0xFFFFFFFF;
$l14 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = $l14;
$l14 = __add64($l18, 8);
$t80 = __ltu64($l27, $l14);
if ($t80) { break 2; }
$t81 = __loadI64($l24);
$l7 = $t81;
$t82 = __loadI64($l8);
$l25 = $t82;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 8) & 0xFFFFFFFF;
$t83 = ($l25 === $l7);
if ($t83) { continue 1; }
break;
}
$l18 = __add64((__shru64((__ctz64(($l7 ^ $l25))), 3)), $l18);
} while (false);
$l8 = ($l13 + (($l19 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = ($l0 + (((__add64($l18, $l23)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = !__ltu64($l27, $l14);
if ($t84) { break 2; }
$t85 = !__ltu64($l18, $l27);
if ($t85) { break 2; }
$t86 = __loadI328U($l8);
$t87 = __loadI328U($l24);
$t88 = ($t86 !== $t87);
if ($t88) { break 2; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l24 = ($l24 + 1) & 0xFFFFFFFF;
$l18 = __add64($l18, 1);
continue 1;
}
} while (false);
$l8 = ($l18 & 0xFFFFFFFF);
$t89 = ($l8 < 4);
if ($t89) { break 8; }
$l11 = ($l28 & 0xFFFFFFFF);
$l24 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t90 = ($l24 > $l11);
if ($t90) { break 3; }
$t91 = F74::run($l17, 4, 2306936221);
__storeI32($t91, ($l24 | (($l8 << (16 & 31)) & 0xFFFFFFFF)) | 2147483648);
$l18 = $l18 & 4294967295;
$t92 = ($l8 > 6);
if ($t92) { break 9; }
$t93 = __ltu64($l29, $l23);
if ($t93) { break 9; }
$t94 = __loadI64($l4 + 8);
$l27 = $t94;
$l14 = __add64($l23, 1);
$t95 = __loadI32((($l0 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = (__mul32($t95, 2654435761)) >> (19 & 31);
$t96 = !__ltu64($l8, $l27);
if ($t96) { break 2; }
$l24 = ((__add64($l21, $l14)) & 0xFFFFFFFF);
$t97 = __loadI32($l4);
$l11 = $t97;
do {
$t98 = __loadI64($l4 + 16);
$t99 = ($t98 !== 0);
if ($t99) { break 1; }
__storeI64($l6 + 232, 0);
__storeI64($l6 + 224, $l27);
__storeI32($l6 + 220, 0);
__storeI32($l6 + 216, $l11);
F1300::run(($l6 + 216) & 0xFFFFFFFF, $l27, $l27, 2306936221);
$t100 = __loadI32($l6 + 216);
$l11 = $t100;
$t101 = __loadI64($l6 + 224);
$l14 = $t101;
$t102 = __loadI64($l6 + 232);
__storeI64($l4 + 16, $t102);
__storeI64($l4 + 8, $l14);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l11);
} while (false);
__storeI3216((($l11 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l24);
break 9;
} while (false);
$t103 = __loadI32($l4 + 52);
$l30 = $t103;
$t104 = __loadI32($l4 + 48);
$l12 = $t104;
__storeI64($l17, 0);
$t105 = __loadI64($l4 + 56);
$l26 = $t105;
__storeI64($l17 + 8, 0);
$t106 = __loadI64($l4 + 64);
$l31 = $t106;
__storeI64($l17 + 16, 0);
$t107 = F270::run(286, 4, 2418488019);
$l16 = $t107;
$l20 = ($l16 & 0xFFFFFFFF);
$l19 = ($l20 + 1028) & 0xFFFFFFFF;
$t108 = F270::run(30, 4, 2418488019);
$l32 = $t108;
$l22 = ($l32 & 0xFFFFFFFF);
$l23 = $l26;
$l11 = $l12;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l23 === 0);
if ($t109) { break 2; }
do {
do {
$t110 = __loadI32($l11);
$l8 = $t110;
$t111 = (__s32($l8) <= __s32(4294967295));
if ($t111) { break 1; }
$t112 = ($l8 >= 286);
if ($t112) { break 7; }
$l8 = ($l20 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t113 = __loadI32($l8);
$l24 = ($t113 + 1) & 0xFFFFFFFF;
$t114 = ($l24 === 0);
if ($t114) { break 10; }
__storeI32($l8, $l24);
break 2;
} while (false);
$l24 = ($l8 >> (16 & 31)) & 511;
$t115 = ($l24 >= 259);
if ($t115) { break 8; }
$t116 = __loadI328U((($l24 + 1236104) & 0xFFFFFFFF));
$l24 = ($l19 + (($t116 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t117 = __loadI32($l24);
$l0 = ($t117 + 1) & 0xFFFFFFFF;
$t118 = ($l0 === 0);
if ($t118) { break 7; }
__storeI32($l24, $l0);
$t119 = F2406::run($l8 & 65535);
$l18 = $t119;
$t120 = !__ltu64(($l18 & 4294967294), 30);
if ($t120) { break 5; }
$l8 = ($l22 + (((($l18 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t121 = __loadI32($l8);
$l24 = ($t121 + 1) & 0xFFFFFFFF;
$t122 = ($l24 === 0);
if ($t122) { break 4; }
__storeI32($l8, $l24);
} while (false);
$l23 = __add64($l23, -1);
$l11 = ($l11 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI32((($l20 + 1024) & 0xFFFFFFFF), 1);
F2407::run($l20, 286, 286);
F2407::run($l22, 30, 30);
F2408::run(($l6 + 192) & 0xFFFFFFFF, $l20, 286, 15);
F2408::run(($l6 + 168) & 0xFFFFFFFF, $l22, 30, 15);
$t123 = __loadI32($l6 + 192);
$l19 = $t123;
$l11 = ($l19 + 285) & 0xFFFFFFFF;
$l27 = 287;
$t124 = __loadI64($l6 + 200);
$l28 = $t124;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l27 = __add64($l27, -1);
$t125 = !__ltu64($l27, 258);
if ($t125) { break 1; }
$l27 = 257;
break 3;
} while (false);
$t126 = !__ltu64(285, $l28);
if ($t126) { break 3; }
$t127 = __loadI328U($l11);
$l8 = $t127;
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t128 = ($l8 === 0);
if ($t128) { continue 1; }
break;
}
} while (false);
$t129 = __loadI32($l6 + 168);
$l13 = $t129;
$l11 = ($l13 + 29) & 0xFFFFFFFF;
$l10 = 31;
$t130 = __loadI64($l6 + 176);
$l25 = $t130;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l10 = __add64($l10, -1);
$t131 = !__ltu64($l10, 2);
if ($t131) { break 1; }
$l10 = 1;
break 3;
} while (false);
$t132 = !__ltu64(29, $l25);
if ($t132) { break 3; }
$t133 = __loadI328U($l11);
$l8 = $t133;
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t134 = ($l8 === 0);
if ($t134) { continue 1; }
break;
}
} while (false);
$l23 = __add64($l10, $l27);
F97::run(($l6 + 144) & 0xFFFFFFFF, $l23);
do {
$t135 = __ltu64($l28, $l27);
if ($t135) { break 1; }
F1217::run(($l6 + 144) & 0xFFFFFFFF, $l19, $l27);
do {
$t136 = __ltu64($l25, $l10);
if ($t136) { break 1; }
F1217::run(($l6 + 144) & 0xFFFFFFFF, $l13, $l10);
F97::run(($l6 + 120) & 0xFFFFFFFF, $l23);
F97::run(($l6 + 96) & 0xFFFFFFFF, $l23);
$t137 = __loadI32($l6 + 144);
$l24 = $t137;
$t138 = __loadI64($l6 + 152);
$l21 = $t138;
$l0 = (((($l21 === 0)) ? 1298624 : $l24) + 1) & 0xFFFFFFFF;
$l1 = 0;
$l7 = __sub64(0, $l21);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t139 = !__ltu64($l1, $l21);
if ($t139) { break 2; }
$l18 = __add64($l7, $l1);
$l14 = __sub64($l21, $l1);
$l8 = ($l1 & 0xFFFFFFFF);
$l11 = ($l0 + $l8) & 0xFFFFFFFF;
$t140 = __loadI328U((($l24 + $l8) & 0xFFFFFFFF));
$l8 = $t140;
$l23 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t141 = (((int)(((__add64($l18, $l23)) === 0))) === 0);
if ($t141) { break 1; }
$l23 = $l14;
$l1 = $l21;
break 3;
} while (false);
do {
$t142 = __loadI328U($l11);
$t143 = ($t142 !== ($l8 & 255));
if ($t143) { break 1; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l23 = __add64($l23, 1);
continue 2;
} while (false);
break;
}
$l1 = __add64($l1, $l23);
} while (false);
do {
do {
$t144 = (($l8 & 255) === 0);
if ($t144) { break 1; }
$t145 = F74::run(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t145, $l8);
$t146 = F74::run(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t146, 0);
$l23 = __add64($l23, -1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t147 = !__ltu64(2, $l23);
if ($t147) { break 3; }
$t148 = F74::run(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t148, 16);
$t149 = F74::run(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523);
$l18 = (__ltu64($l23, 6)) ? $l23 : 6;
__storeI328($t149, ((($l18 & 0xFFFFFFFF)) + 4294967293) & 0xFFFFFFFF);
$l23 = __sub64($l23, $l18);
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t150 = __ltu64($l23, 11);
if ($t150) { break 2; }
$t151 = F74::run(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t151, 18);
$t152 = F74::run(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523);
$l18 = (__ltu64($l23, 138)) ? $l23 : 138;
__storeI328($t152, ((($l18 & 0xFFFFFFFF)) + 4294967285) & 0xFFFFFFFF);
$l23 = __sub64($l23, $l18);
continue 1;
}
} while (false);
do {
$t153 = __ltu64($l23, 3);
if ($t153) { break 1; }
$t154 = F74::run(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t154, 17);
$t155 = F74::run(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t155, ((($l23 & 0xFFFFFFFF)) + 4294967293) & 0xFFFFFFFF);
$l23 = 0;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t156 = ($l23 === 0);
if ($t156) { continue 3; }
$t157 = F74::run(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t157, 0);
$t158 = F74::run(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t158, 0);
$l23 = __add64($l23, -1);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t159 = ($l23 === 0);
if ($t159) { continue 2; }
$t160 = F74::run(($l6 + 120) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t160, $l8);
$t161 = F74::run(($l6 + 96) & 0xFFFFFFFF, 1, 3416167523);
__storeI328($t161, 0);
$l23 = __add64($l23, -1);
continue 1;
}
break;
}
} while (false);
do {
$t162 = __loadI64($l6 + 160);
$t163 = ($t162 === 0);
if ($t163) { break 1; }
F85::run($l24);
} while (false);
$t164 = F270::run(19, 4, 2418488019);
$l18 = $t164;
$l0 = ($l18 & 0xFFFFFFFF);
$t165 = __loadI64($l6 + 128);
$l15 = $t165;
$l23 = $l15;
$t166 = __loadI32($l6 + 120);
$l9 = $t166;
$l11 = $l9;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t167 = ($l23 === 0);
if ($t167) { break 2; }
$t168 = __loadI328U($l11);
$l8 = $t168;
$t169 = ($l8 >= 19);
if ($t169) { break 4; }
$l8 = ($l0 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t170 = __loadI32($l8);
$l24 = ($t170 + 1) & 0xFFFFFFFF;
$t171 = ($l24 === 0);
if ($t171) { break 3; }
__storeI32($l8, $l24);
$l23 = __add64($l23, -1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l23 = 19;
F2407::run($l0, 19, 19);
F2408::run(($l6 + 72) & 0xFFFFFFFF, $l0, 19, 7);
F85::run($l18 & 4294967295);
$t172 = __loadI32($l6 + 72);
$l24 = $t172;
$t173 = __loadI64($l6 + 80);
$l21 = $t173;
$l11 = 18;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l14 = $l23;
$t174 = !__ltu64($l14, 5);
if ($t174) { break 1; }
$l33 = 4;
break 3;
} while (false);
$t175 = __loadI328U(((((($l11 < 18)) ? $l11 : 18) + 1243744) & 0xFFFFFFFF));
$l8 = $t175;
$t176 = !__ltu64($l8, $l21);
if ($t176) { break 3; }
$l23 = __add64($l14, -1);
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t177 = __loadI328U((($l24 + $l8) & 0xFFFFFFFF));
$t178 = ($t177 === 0);
if ($t178) { continue 1; }
break;
}
$l33 = __add64($l23, 1);
} while (false);
$l23 = __add64((__mul64($l33, 3)), 14);
$l18 = $l15;
$l11 = $l9;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t179 = ($l18 !== 0);
if ($t179) { break 1; }
$l18 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l18 & 0xFFFFFFFF);
$l8 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l11 = ($l20 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l18;
$t180 = ($l7 === 286);
if ($t180) { break 5; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l18 = __add64($l7, 1);
$t181 = __loadI32($l11);
$l0 = $t181;
$l11 = ($l11 + 4) & 0xFFFFFFFF;
$t182 = ($l0 === 0);
if ($t182) { continue 1; }
break;
}
$l29 = 0;
do {
$t183 = __ltu64($l7, 257);
if ($t183) { break 1; }
do {
$l11 = ($l8 + 4294967039) & 0xFFFFFFFF;
$t184 = ($l11 > 28);
if ($t184) { break 1; }
$t185 = ((1 << ($l11 & 31)) & 0xFFFFFFFF) & 268435711;
if ($t185) { break 2; }
} while (false);
$l29 = (__shru64((__add64($l7, 4294967035)), 2)) & 1073741823;
} while (false);
$t186 = !__ltu64($l7, $l28);
if ($t186) { break 7; }
$t187 = __loadI648U((($l19 + $l8) & 0xFFFFFFFF));
$l7 = $l0;
$l34 = __add64($l23, (__mul64((__add64($l29, $t187)), $l7)));
$t188 = __ltu64($l34, $l23);
if ($t188) { break 6; }
$t189 = __loadI3216U((((($l8 << (1 & 31)) & 0xFFFFFFFF) + 1237420) & 0xFFFFFFFF));
$l23 = __add64($l1, (__mul64((__add64($l29, (($t189 >> (12 & 31))))), $l7)));
$t190 = __ltu64($l23, $l1);
if ($t190) { break 5; }
$l1 = $l23;
$l23 = $l34;
continue 1;
}
} while (false);
$t191 = __loadI328U($l11);
$l8 = $t191;
$t192 = !__ltu64($l8, $l21);
if ($t192) { break 8; }
$t193 = __loadI648U((($l24 + $l8) & 0xFFFFFFFF));
$l1 = __add64($l23, $t193);
$t194 = __ltu64($l1, $l23);
if ($t194) { break 7; }
$l23 = 0;
do {
$l8 = (($l8 + 4294967280) & 0xFFFFFFFF) & 255;
$t195 = ($l8 > 2);
if ($t195) { break 1; }
$t196 = __loadI64((($l8 << (3 & 31)) & 0xFFFFFFFF) + 1238296);
$l23 = $t196;
} while (false);
$l23 = __add64($l1, $l23);
$t197 = __ltu64($l23, $l1);
if ($t197) { break 6; }
$l18 = __add64($l18, -1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l16 & 4294967295);
$l11 = $l13;
$l18 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t198 = ($l18 === 30);
if ($t198) { break 2; }
$t199 = ($l25 === $l18);
if ($t199) { break 5; }
$l7 = (__ltu64($l18, 4)) ? 0 : ((__shru64((__add64($l18, 4294967294)), 1)) & 2147483647);
$t200 = __loadI648U($l11);
$t201 = __loadI6432U($l22);
$l29 = $t201;
$l16 = __add64($l23, (__mul64((__add64($l7, $t200)), $l29)));
$t202 = __ltu64($l16, $l23);
if ($t202) { break 4; }
$l23 = __add64($l1, (__mul64((__add64($l7, 5)), $l29)));
$t203 = __ltu64($l23, $l1);
if ($t203) { break 3; }
$l18 = __add64($l18, 1);
$l22 = ($l22 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l1 = $l23;
$l23 = $l16;
continue 1;
}
} while (false);
F85::run($l32 & 4294967295);
$t204 = __ltu64($l23, $l1);
if ($t204) { break 27; }
do {
$t205 = __loadI64($l6 + 88);
$t206 = ($t205 === 0);
if ($t206) { break 1; }
F85::run($l24);
} while (false);
do {
$t207 = __loadI64($l6 + 112);
$t208 = ($t207 === 0);
if ($t208) { break 1; }
$t209 = __loadI6432U($l6 + 96);
F85::run($t209);
} while (false);
do {
$t210 = __loadI64($l6 + 136);
$t211 = ($t210 === 0);
if ($t211) { break 1; }
F85::run($l9);
} while (false);
do {
$t212 = __loadI64($l6 + 184);
$t213 = ($t212 === 0);
if ($t213) { break 1; }
F85::run($l13);
} while (false);
do {
$t214 = __loadI64($l6 + 208);
$t215 = ($t214 === 0);
if ($t215) { break 1; }
F85::run($l19);
} while (false);
F468::run($l3, $l5, ($l2 & 1) ? 3 : 2, 3);
__storeI64($l17 + 16, 0);
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
$l23 = $l26;
$l8 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t216 = ($l23 === 0);
if ($t216) { break 1; }
do {
do {
$t217 = __loadI32($l8);
$l11 = $t217;
$t218 = (__s32($l11) > __s32(4294967295));
if ($t218) { break 1; }
$l24 = ($l11 >> (16 & 31)) & 511;
$t219 = ($l24 >= 259);
if ($t219) { break 5; }
$t220 = __loadI32((((($l24 << (2 & 31)) & 0xFFFFFFFF) + 1236384) & 0xFFFFFFFF));
$l24 = $t220;
F468::run($l3, $l5, $l24 & 65535, $l24 >> (16 & 31));
$t221 = F2406::run($l11 & 65535);
$l18 = $t221;
$t222 = (($l18 & 4294967264) === 0);
if ($t222) { break 2; }
F48::run(2081683867, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t223 = ($l11 <= 287);
if ($t223) { break 3; }
F48::run(2081683867, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t224 = __loadI328U((((($l18 & 0xFFFFFFFF)) + 1237996) & 0xFFFFFFFF));
F468::run($l3, $l5, $t224, 5);
$t225 = __ltu64($l18, 4294967296);
if ($t225) { break 4; }
$l24 = ((__shru64($l18, 32)) & 0xFFFFFFFF);
F468::run($l3, $l5, $l11 & (((4294967295 << ($l24 & 31)) & 0xFFFFFFFF) ^ 4294967295), $l24);
break 4;
} while (false);
F468::run($l3, $l5, 0, 7);
break 32;
} while (false);
$t226 = __loadI3216U((((($l11 << (1 & 31)) & 0xFFFFFFFF) + 1237420) & 0xFFFFFFFF));
$l11 = $t226;
F468::run($l3, $l5, $l11 & 4095, $l11 >> (12 & 31));
break 2;
} while (false);
F48::run(2081683867, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = __add64($l23, -1);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1209244009, 387);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 375);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 346);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 281);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1153468110, 222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1153468110, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1153468110, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1153468110, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2409::run(($l6 + 48) & 0xFFFFFFFF, $l19, $l28);
F2409::run(($l6 + 24) & 0xFFFFFFFF, (($l25 === 0)) ? 1298624 : $l13, $l25);
F2409::run($l6, (($l21 === 0)) ? 1298624 : $l24, $l21);
F468::run($l3, $l5, ($l2 & 1) ? 5 : 4, 3);
F468::run($l3, $l5, ((($l27 & 0xFFFFFFFF)) + 4294967039) & 0xFFFFFFFF, 5);
F468::run($l3, $l5, ((($l10 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF, 5);
F468::run($l3, $l5, ((($l33 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF, 4);
$l11 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t227 = ($l14 === 0);
if ($t227) { break 2; }
$t228 = __loadI328U(((((($l11 < 18)) ? $l11 : 18) + 1243744) & 0xFFFFFFFF));
$l8 = $t228;
$t229 = !__ltu64($l8, $l21);
if ($t229) { break 3; }
$t230 = __loadI328U((($l24 + $l8) & 0xFFFFFFFF));
F468::run($l3, $l5, $t230, 3);
$l14 = __add64($l14, -1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l23 = 0;
$l8 = 0;
$t231 = __loadI32($l6 + 96);
$l17 = $t231;
$t232 = __loadI64($l6 + 104);
$l14 = $t232;
$t233 = __loadI32($l6);
$l0 = $t233;
$t234 = __loadI64($l6 + 8);
$l1 = $t234;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t235 = ($l15 === $l23);
if ($t235) { break 1; }
$t236 = __loadI328U((($l9 + $l8) & 0xFFFFFFFF));
$l11 = $t236;
$l18 = $l11;
$t237 = __ltu64($l18, $l1);
if ($t237) { break 2; }
F48::run(1209244009, 488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t238 = __loadI64($l6 + 16);
$t239 = ($t238 === 0);
if ($t239) { break 1; }
F85::run($l0);
} while (false);
do {
$t240 = __loadI64($l6 + 88);
$t241 = ($t240 === 0);
if ($t241) { break 1; }
F85::run($l24);
} while (false);
do {
$t242 = __loadI64($l6 + 112);
$t243 = ($t242 === 0);
if ($t243) { break 1; }
F85::run($l17);
} while (false);
do {
$t244 = __loadI64($l6 + 136);
$t245 = ($t244 === 0);
if ($t245) { break 1; }
F85::run($l9);
} while (false);
$t246 = __loadI32($l3 + 8);
$l11 = $t246;
$t247 = __loadI64($l3);
$l23 = $t247;
$t248 = __loadI32($l6 + 24);
$l9 = $t248;
$t249 = __loadI64($l6 + 32);
$l27 = $t249;
$t250 = __loadI32($l6 + 48);
$l20 = $t250;
$t251 = __loadI64($l6 + 56);
$l21 = $t251;
$l18 = $l26;
$l24 = $l12;
do {
do {
do {
do {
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
do {
$t252 = ($l18 === 0);
if ($t252) { break 1; }
$t253 = __loadI32($l24);
$l8 = $t253;
$t254 = (__s32($l8) <= __s32(4294967295));
if ($t254) { break 3; }
$l1 = $l8;
$t255 = __ltu64($l1, $l21);
if ($t255) { break 2; }
F48::run(1209244009, 694);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t256 = __loadI64($l6 + 40);
$t257 = ($t256 === 0);
if ($t257) { break 1; }
F85::run($l9);
} while (false);
do {
$t258 = __loadI64($l6 + 184);
$t259 = ($t258 === 0);
if ($t259) { break 1; }
F85::run($l13);
} while (false);
__storeI32($l3 + 8, $l11);
__storeI64($l3, $l23);
$t260 = !__ltu64(256, $l21);
if ($t260) { break 11; }
$t261 = __loadI3216U((($l20 + 512) & 0xFFFFFFFF));
$l11 = $t261;
do {
$t262 = __loadI64($l6 + 64);
$t263 = ($t262 === 0);
if ($t263) { break 1; }
F85::run($l20);
} while (false);
$t264 = __loadI328U((($l19 + 256) & 0xFFFFFFFF));
$l8 = $t264;
do {
$t265 = __loadI64($l6 + 208);
$t266 = ($t265 === 0);
if ($t266) { break 1; }
F85::run($l19);
} while (false);
F468::run($l3, $l5, $l11, $l8);
break 24;
} while (false);
$t267 = ($l11 >= 64);
if ($t267) { break 2; }
$t268 = !__ltu64($l1, $l28);
if ($t268) { break 3; }
$t269 = __loadI328U((($l19 + $l8) & 0xFFFFFFFF));
$l0 = ($l11 + $t269) & 0xFFFFFFFF;
$t270 = __loadI6416U((($l20 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = ($t270 << ($l11 & 63)) | $l23;
break 13;
} while (false);
$l22 = ($l8 >> (16 & 31)) & 511;
$t271 = ($l22 >= 259);
if ($t271) { break 3; }
$t272 = __loadI328U((($l22 + 1236104) & 0xFFFFFFFF));
$l0 = $t272;
$l17 = ($l0 + 257) & 0xFFFFFFFF;
$l1 = $l17;
$t273 = !__ltu64($l1, $l21);
if ($t273) { break 4; }
$t274 = ($l11 >= 64);
if ($t274) { break 5; }
$t275 = !__ltu64($l1, $l28);
if ($t275) { break 6; }
$t276 = __loadI6416U((($l20 + (($l17 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = ($t276 << ($l11 & 63)) | $l23;
$t277 = __loadI328U((($l19 + $l17) & 0xFFFFFFFF));
$l17 = ($l11 + $t277) & 0xFFFFFFFF;
do {
$t278 = ($l0 > 28);
if ($t278) { break 1; }
$t279 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 268435711;
if ($t279) { break 11; }
} while (false);
$l11 = (($l0 + 4294967292) & 0xFFFFFFFF) >> (2 & 31);
$t280 = ($l11 === 0);
if ($t280) { break 10; }
$t281 = __loadI3216U(((((((($l0 < 28)) ? $l0 : 28) << (1 & 31)) & 0xFFFFFFFF) + 1225128) & 0xFFFFFFFF));
$l0 = ($l22 - $t281) & 0xFFFFFFFF;
$t282 = ($l0 > $l22);
if ($t282) { break 7; }
$t283 = ($l17 >= 64);
if ($t283) { break 8; }
$l11 = ($l17 + $l11) & 0xFFFFFFFF;
$l23 = ($l0 << ($l17 & 63)) | $l23;
break 11;
} while (false);
F47::run(1209244009, 692);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 705);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 556);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(1209244009, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 582);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1209244009, 600);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(1209244009, 598);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 741);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = $l17;
} while (false);
do {
$t284 = ($l11 < 32);
if ($t284) { break 1; }
F656::run($l5, ($l23 & 0xFFFFFFFF));
$l11 = ($l11 + 4294967264) & 0xFFFFFFFF;
$l23 = __shru64($l23, 32);
} while (false);
$t285 = F2406::run($l8 & 65535);
$l1 = $t285;
$l14 = $l1 & 4294967295;
$t286 = !__ltu64($l14, $l27);
if ($t286) { break 3; }
$t287 = ($l11 >= 64);
if ($t287) { break 4; }
$t288 = !__ltu64($l14, $l25);
if ($t288) { break 5; }
$l0 = ($l1 & 0xFFFFFFFF);
$t289 = __loadI6416U((($l9 + (($l0 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = ($t289 << ($l11 & 63)) | $l23;
$t290 = __loadI328U((($l13 + $l0) & 0xFFFFFFFF));
$l11 = ($l11 + $t290) & 0xFFFFFFFF;
do {
$t291 = !__ltu64($l1, 4294967296);
if ($t291) { break 1; }
$l0 = $l11;
break 2;
} while (false);
$t292 = ($l11 >= 64);
if ($t292) { break 6; }
$l17 = ((__shru64($l1, 32)) & 0xFFFFFFFF);
$l0 = ($l11 + $l17) & 0xFFFFFFFF;
$l23 = ((($l8 & (((4294967295 << ($l17 & 31)) & 0xFFFFFFFF) ^ 4294967295))) << ($l11 & 63)) | $l23;
} while (false);
do {
do {
$t293 = ($l0 >= 32);
if ($t293) { break 1; }
$l11 = $l0;
break 2;
} while (false);
F656::run($l5, ($l23 & 0xFFFFFFFF));
$l11 = ($l0 + 4294967264) & 0xFFFFFFFF;
$l23 = __shru64($l23, 32);
} while (false);
$l18 = __add64($l18, -1);
$l24 = ($l24 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1209244009, 646);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(1209244009, 644);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 657);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F47::run(1209244009, 670);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t294 = !__ltu64($l18, $l21);
if ($t294) { break 1; }
$t295 = __loadI3216U((($l0 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t296 = __loadI328U((($l24 + $l11) & 0xFFFFFFFF));
F468::run($l3, $l5, $t295, $t296);
do {
do {
do {
do {
do {
$t297 = ($l11 + 4294967280) & 0xFFFFFFFF;
if ($t297 === 0) { break 1; } elseif ($t297 === 1) { break 2; } elseif ($t297 === 2) { break 3; } else { break 5; }
} while (false);
do {
$t298 = !__ltu64($l23, $l14);
if ($t298) { break 1; }
$l11 = 2;
break 4;
} while (false);
F48::run(1209244009, 503);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t299 = !__ltu64($l23, $l14);
if ($t299) { break 1; }
$l11 = 3;
break 3;
} while (false);
F48::run(1209244009, 515);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t300 = !__ltu64($l23, $l14);
if ($t300) { break 5; }
$l11 = 7;
} while (false);
$t301 = __loadI328U((($l17 + $l8) & 0xFFFFFFFF));
F468::run($l3, $l5, $t301, $l11);
} while (false);
$l23 = __add64($l23, 1);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1209244009, 492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 527);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1209244009, 468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F373::run($l3, $l5);
__storeI64($l4 + 64, $l31);
__storeI64($l4 + 56, $l26);
__storeI32($l4 + 52, $l30);
__storeI32($l4 + 48, $l12);
break 4;
} while (false);
$t302 = F74::run($l17, 4, 2306936221);
__storeI32($t302, $l11 & 255);
$l18 = 1;
} while (false);
$l23 = __add64($l18, $l23);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
}
}
