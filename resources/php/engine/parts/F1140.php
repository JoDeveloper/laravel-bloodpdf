<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1140 {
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
$l19 = 0.0;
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
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 7712) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l5 = 0;
if (($addr = $l0 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t2;
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l7 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l7 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI64((((($t6 + (__mul32((($l6 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$l5 = $t7;
} while (false);
$l8 = ($l0 + 2616) & 0xFFFFFFFF;
$l9 = ($l0 + 1896) & 0xFFFFFFFF;
$l10 = ($l0 + 2144) & 0xFFFFFFFF;
$l11 = ($l0 + 1304) & 0xFFFFFFFF;
$l12 = ($l0 + 4732) & 0xFFFFFFFF;
$l13 = ($l0 + 4728) & 0xFFFFFFFF;
$l14 = ($l0 + 4724) & 0xFFFFFFFF;
$l15 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = !(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 === 0);
if ($t10) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
__storeI64($l1, 0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t12;
__storeI64($l1 + 8, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t13;
__storeI64($l1 + 16, 0);
__storeI64($l4 + 24, $l17);
__storeI64($l4 + 16, $l16);
__storeI64($l4 + 8, $l6);
break 2;
} while (false);
if (($addr = $l0 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
if (($addr = $l0 + 4740) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t15;
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t16;
$t17 = F414::run($l0);
$l19 = $t17;
if (($addr = $l0 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1134::run(($l4 + 8) & 0xFFFFFFFF, $l0, $t18, $l15, $l19, $t19, $t20, ((int)(($l6 !== 0))) | (($l18 | $l7) ^ 1), $l2, $l3);
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t21;
if (($addr = $l4 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t22;
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t23;
$t24 = ($l22 !== 0);
if ($t24) { break 1; }
F153::run($l21, 0, $l20);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t25, $t26, $t27);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
$t30 = F1139::run($l0, $l2, (($l6 === 0)) ? 1298688 : $t28, $l6);
break 4;
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t32;
$t33 = F1139::run($l0, $l2, (($l6 === 0)) ? 1298688 : $t31, $l6);
$l23 = $t33;
$l24 = ($l23 ^ 4294967295) & 1;
$l25 = (\is_int($v64 = $l22 + $l15) ? $v64 : __add64($l22, $l15));
$l26 = 0;
$l27 = 0;
$l28 = $l22;
$l29 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t34 = (($l27 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
$l15 = $l25;
break 2;
} while (false);
$l30 = (\is_int($v64 = $l27 + $l15) ? $v64 : __add64($l27, $l15));
do {
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = (((int)(($t35 === 0))) === 0);
if ($t36) { break 1; }
$l31 = 1;
break 2;
} while (false);
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = F1133::run($t37, $t38, $l30);
$l31 = $t39;
} while (false);
$l6 = (\is_int($v64 = $l22 - $l27) ? $v64 : __sub64($l22, $l27));
$l32 = ((($l6 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l6 : $l31;
$l33 = ((($l31 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN))) ? $l31 : $l29;
$l18 = ($l21 + 40) & 0xFFFFFFFF;
$l19 = 0.0;
$l16 = 0;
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
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l18 + (__mul32((($l26 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l16;
$t40 = ($l33 === $l6);
if ($t40) { break 2; }
$t41 = !__ltu64(((\is_int($v64 = $l27 + $l6) ? $v64 : __add64($l27, $l6))), $l28);
if ($t41) { break 4; }
do {
$t42 = __loadF64((($l7 + 4294967280) & 0xFFFFFFFF));
$l34 = $t42;
$t43 = ($l34 > (0.0));
if ($t43) { break 1; }
$l16 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t44;
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$t45 = ($l17 === 0);
if ($t45) { continue 2; }
} while (false);
break;
}
$l16 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = ($l19 + $l34) + $t46;
continue 2;
} while (false);
break;
}
$l6 = (\is_int($v64 = $l32 + $l27) ? $v64 : __add64($l32, $l27));
$l7 = ((($l21 + (__mul32((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = !(($l6 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t47) { break 2; }
$t48 = F403::run($l0);
$t49 = (((int)(($l19 <= ($t48 + (0.02))))) === 0);
if ($t49) { break 2; }
$l16 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t50 = (($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t50) { break 4; }
$t51 = !(($l16 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t51) { break 5; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t52;
$t53 = __loadI32((((($l21 + (__mul32((($l16 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 84) & 0xFFFFFFFF));
$l18 = $t53;
$t54 = !(($l18 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t54) { break 6; }
$t55 = !(($l6 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t55) { break 7; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t56;
$t57 = !(($l35 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t57) { break 8; }
do {
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t58;
$t59 = __loadI328U((((($l36 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$t60 = (($t59 & 255) === 2);
if ($t60) { break 1; }
$t61 = __loadI328U((((($l36 + ((($l35 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$t62 = ($t61 !== 2);
if ($t62) { break 3; }
} while (false);
do {
do {
$t63 = __loadF64((($l7 + 4294967236) & 0xFFFFFFFF));
$l34 = $t63;
$t64 = ($l34 > (0.0));
if ($t64) { break 1; }
$t65 = __loadI64((($l7 + 4294967252) & 0xFFFFFFFF));
$t66 = ($t65 === 0);
if ($t66) { break 2; }
} while (false);
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = ($l19 + $l34) + $t67;
} while (false);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$t68 = !(($l27 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t68) { break 7; }
F632::run(($l4 + 4040) & 0xFFFFFFFF, 10, 0);
do {
$t69 = ($l20 !== 0);
if ($t69) { break 1; }
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, $l28);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l21);
F474::run(($l4 + 240) & 0xFFFFFFFF, $l28, $l28, 2528185329);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t70;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t71;
if (($addr = $l4 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t72;
} while (false);
$l7 = ($l21 + (__mul32((($l27 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l4 + 240) & 0xFFFFFFFF, $l7, 104);
__copy($__bloodpdfEngineM, $l7, ($l4 + 4040) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, ($l4 + 136) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF, 104);
F1138::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l12, $l14, $l13);
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t74;
$t75 = !(($l7 ^ \PHP_INT_MIN) < ($t73 ^ \PHP_INT_MIN));
if ($t75) { break 8; }
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t76 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$l36 = $t77;
if (($addr = $l7 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$l37 = $t78;
$t79 = F416::run($l37);
$l7 = $t79;
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t80;
$l18 = (int)(($l34 <= (0.0)));
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = (int)(($t81 === 0));
$t82 = (((int)(($l19 > (0.0)))) === 0);
if ($t82) { break 9; }
$t83 = F403::run($l0);
$t84 = (((int)(($l19 <= ($t83 + (0.02))))) === 0);
if ($t84) { break 9; }
break 10;
} while (false);
F48::run(1264092664, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1264092664, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 273);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $l34 + $t85;
} while (false);
$l18 = $l18 & $l35;
$l34 = 0.0;
do {
if (($addr = $l0 + 3252) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
if (($addr = $l0 + 4624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t89 = ($t88 != (0.0));
if ($t89) { break 1; }
$l34 = 0.0;
$t90 = F414::run($l0);
$t91 = (((int)(($t90 > (0.0)))) === 0);
if ($t91) { break 1; }
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t92;
} while (false);
$l35 = $l7;
do {
$t93 = $l18;
if ($t93) { break 1; }
$l35 = $l7;
if (($addr = $l0 + 4624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t95 = F414::run($l0);
$t96 = ((($l19 - $l34) + $t94) <= ($t95 + (0.02)));
if ($t96) { break 1; }
$l35 = 1;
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
do {
do {
do {
do {
$t97 = (($l35 & 1) === 0);
if ($t97) { break 1; }
if (($addr = $l0 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t98;
$l38 = (int)(($l6 !== 0));
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 4740) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$t101 = ((($l38 | (($t99 | $t100) ^ 1)) & 1) === 0);
if ($t101) { break 1; }
$l35 = 0;
do {
if (($addr = $l0 + 4736) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$t103 = ($t102 !== 1);
if ($t103) { break 1; }
if (($addr = $l0 + 4608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $l38 | ((int)(($t104 > (0.0))));
} while (false);
if (($addr = $l0 + 4738) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
F825::run($l0, ($l4 + 136) & 0xFFFFFFFF, $t105, $l6, $l35);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t107;
$t108 = F1152::run($l0, ($l7 & 1) ? $l37 : 0, $l35, $l24, ($l23 & 1) ? 0 : $l30, $l2, (($l6 === 0)) ? 1298688 : $t106, $l6);
$l7 = $t108;
__storeI328($l0 + 4740, 1);
$t109 = (($l7 & 1) === 0);
if ($t109) { break 1; }
$t110 = ((1 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t110) { break 8; }
$t111 = __ltu64(((\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1))), $l22);
if ($t111) { break 8; }
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t112;
$t113 = ($l16 === 0);
if ($t113) { break 2; }
if (($addr = $l0 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t114;
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t115;
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = ($t116 !== 0);
if ($t117) { break 1; }
__storeI64($l4 + 4056, 0);
__storeI64($l4 + 4048, $l16);
__storeI32($l4 + 4044, 0);
__storeI32($l4 + 4040, $l7);
F749::run(($l4 + 4040) & 0xFFFFFFFF, $l16, $l16, 3258723903);
if (($addr = $l4 + 4040) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t118;
if (($addr = $l4 + 4048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t119;
if (($addr = $l4 + 4056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t120);
__storeI64($l0 + 2864, $l16);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l7);
} while (false);
F750::run(($l4 + 4040) & 0xFFFFFFFF, $l7, $l11, $l10, $l9, $l8, $l3, 1);
__storeI64($l4 + 3928, 0);
__storeI64($l4 + 3920, 0);
__storeI64($l4 + 3912, 0);
F1142::run(($l4 + 3936) & 0xFFFFFFFF, ($l4 + 4040) & 0xFFFFFFFF, $l7, $l6, $l30, $l2, ($l4 + 3912) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 === 0);
if ($t122) { break 1; }
$t123 = __loadI6432U($l4 + 3912);
F85::run($t123);
} while (false);
do {
$t124 = (($l30 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t124) { break 1; }
if (($addr = $l7 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t125;
$t126 = !(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t126) { break 7; }
if (($addr = $l7 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t127;
$l37 = __mul32((($l6 & 0xFFFFFFFF)), 584);
$t128 = __loadI328U((((($l35 + $l37) & 0xFFFFFFFF) + 573) & 0xFFFFFFFF));
$t129 = $t128;
if ($t129) { break 1; }
$l6 = (\is_int($v64 = $l30 + -2) ? $v64 : __add64($l30, -2));
do {
if (($addr = $l7 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t131 = ($t130 !== 0);
if ($t131) { break 1; }
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, $l16);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l35);
F959::run(($l4 + 240) & 0xFFFFFFFF, $l16, $l16, 1187237217);
if (($addr = $l4 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t132;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t133;
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 2568, $t134);
__storeI64($l7 + 2560, $l16);
__storeI32($l7 + 2556, 0);
__storeI32($l7 + 2552, $l35);
} while (false);
$l35 = ($l35 + $l37) & 0xFFFFFFFF;
$l39 = ($l35 + 88) & 0xFFFFFFFF;
if (($addr = $l39) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t135;
$t136 = !(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t136) { break 8; }
$l40 = ($l35 + 80) & 0xFFFFFFFF;
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t137;
do {
$l41 = ($l35 + 96) & 0xFFFFFFFF;
if (($addr = $l41) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t139 = ($t138 !== 0);
if ($t139) { break 1; }
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, $l16);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l38);
F1150::run(($l4 + 240) & 0xFFFFFFFF, $l16, $l16, 1187237217);
if (($addr = $l4 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t140;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t141;
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l41, $t142);
__storeI64($l39, $l16);
__storeI32((($l35 + 84) & 0xFFFFFFFF), 0);
__storeI32($l40, $l38);
} while (false);
do {
$l35 = ($l38 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t144 = ($t143 === 0);
if ($t144) { break 1; }
$t145 = __loadI6432U($l35);
F85::run($t145);
} while (false);
__storeI64($l35 + 16, 0);
__storeI64($l35 + 8, 0);
__storeI64($l35, 0);
if (($addr = $l7 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI64((((($t146 + $l37) & 0xFFFFFFFF) + 488) & 0xFFFFFFFF), (\is_int($v64 = $l30 + -1) ? $v64 : __add64($l30, -1)));
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 240) & 0xFFFFFFFF, ($l4 + 4040) & 0xFFFFFFFF, 3672);
F754::run(($l4 + 240) & 0xFFFFFFFF, $l7, $l11, $l10, $l9, $l8, $l3, $l2);
__copy($__bloodpdfEngineM, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 3936) & 0xFFFFFFFF, 104);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t148;
$t149 = F1139::run($l0, $l2, (($l6 === 0)) ? 1298688 : $t147, $l6);
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t150, $t151, $t152);
__copy($__bloodpdfEngineM, ($l4 + 136) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 104);
F1138::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l12, $l14, $l13);
} while (false);
$t153 = $l18;
if ($t153) { break 8; }
if (($addr = $l0 + 4739) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t154 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4738) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t156 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 4608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F828::run($l0, ($l4 + 136) & 0xFFFFFFFF, $t154, $t155, $t156, $t157);
$t158 = F414::run($l0);
$l19 = $t158;
if (($addr = $l0 + 3252) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t159 = \ord($__bloodpdfEngineM[$addr]);
$t160 = ($t159 === 0);
if ($t160) { break 4; }
if (($addr = $l0 + 4624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $l19 - $t161;
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t162;
$t163 = (((int)(($l6 === 0))) === 0);
if ($t163) { break 2; }
$l7 = 1298688;
break 3;
} while (false);
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t164, $t165, $t166);
break 13;
} while (false);
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t167;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 !== 0);
if ($t169) { break 1; }
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, $l6);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l7);
F474::run(($l4 + 240) & 0xFFFFFFFF, $l6, $l6, 2528185329);
__storeI32($l4 + 172, 0);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 184, $t170);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 176, $t171);
if (($addr = $l4 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t172;
__storeI32($l4 + 168, $l7);
} while (false);
$l19 = $l19 + (0.02);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = ($l6 === 0);
if ($t173) { break 2; }
do {
$t174 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$t175 = (((int)(($t174 > $l19))) === 0);
if ($t175) { break 1; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t176;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $t177;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = $t178;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t179;
F827::run($l0, $l7, $l2);
__storeF64($l7 + 24, $l44);
__storeF64($l7 + 16, $l43);
__storeF64($l7 + 8, $l42);
__storeF64($l7, $l34);
} while (false);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t180;
$t181 = F555::run($l0);
if (($addr = $l0 + 4568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = ($t181 + $t182) + $t183;
$t184 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $t186;
$l34 = ($t184 + $t185) - $l42;
do {
do {
do {
if (($addr = $l4 + 228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t188 = ($t187 !== 4294967295);
if ($t188) { break 1; }
if (($addr = $l4 + 236) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t190 = $t189 & 65535;
if ($t190) { break 1; }
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t191;
$l7 = ($l18 + 92) & 0xFFFFFFFF;
$l6 = -1;
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t193 = ($l33 === $l6);
if ($t193) { break 3; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t195 = ($t194 !== 4294967295);
if ($t195) { break 2; }
$l35 = ($l7 + 4294967244) & 0xFFFFFFFF;
$l7 = ($l7 + 104) & 0xFFFFFFFF;
if (($addr = $l35) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t197 = ($t196 === 0);
if ($t197) { continue 1; }
break;
}
} while (false);
F556::run(($l4 + 136) & 0xFFFFFFFF, $l19, $l34, $l9, $l8);
F557::run($l0, ($l4 + 136) & 0xFFFFFFFF, $l37);
break 2;
} while (false);
__storeF64($l4 + 144, $l34 + $l42);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 136, $l19 + $t198);
$l17 = 0;
if (($addr = $l4 + 172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t199;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t200;
$l31 = $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t201 = ($l17 === $l33);
if ($t201) { break 2; }
$t202 = !(($l17 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t202) { break 8; }
$l35 = __mul32((($l17 & 0xFFFFFFFF)), 104);
$l7 = ($l18 + $l35) & 0xFFFFFFFF;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $l34 + $t203;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = $l19 + $t204;
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t205;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t206;
do {
$t207 = ($l32 !== 0);
if ($t207) { break 1; }
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, $l31);
$l38 = 0;
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l18);
F474::run(($l4 + 240) & 0xFFFFFFFF, $l31, $l31, 2528185329);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t208;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t209;
if (($addr = $l4 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t210;
} while (false);
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$l7 = ($l18 + $l35) & 0xFFFFFFFF;
__storeF64($l7 + 24, $l44);
__storeF64($l7 + 16, $l45);
__storeF64($l7 + 8, $l42);
__storeF64($l7, $l43);
$t211 = __loadI6416U($l7 + 100);
$l6 = $t211;
$t212 = __loadI6432U($l7 + 96);
$l16 = $t212;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t213 = ($l6 === 0);
if ($t213) { continue 2; }
F627::run($l9, $l16, $l19, $l34);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
break;
}
} while (false);
__storeI64($l4 + 184, $l32);
__storeI64($l4 + 176, $l31);
__storeI32($l4 + 168, $l18);
__storeI32($l4 + 172, $l38);
} while (false);
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t214;
$t215 = !(($l37 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t215) { break 6; }
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t216;
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t217;
do {
if (($addr = $l0 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t219 = ($t218 !== 0);
if ($t219) { break 1; }
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, $l6);
__storeI32($l4 + 244, 0);
__storeI32($l4 + 240, $l7);
F559::run(($l4 + 240) & 0xFFFFFFFF, $l6, $l6, 2528185329);
if (($addr = $l4 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t220;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t221;
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2656, $t222);
__storeI64($l0 + 2648, $l6);
__storeI32($l0 + 2644, 0);
__storeI32($l0 + 2640, $l7);
} while (false);
F406::run(((($l7 + ((($l37 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l4 + 136) & 0xFFFFFFFF);
__storeI328($l0 + 3254, 0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t224;
__storeF64($l0 + 3144, ($l19 + $t223) + $l34);
if (($addr = $l0 + 4704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 4704, $l34 + ($l19 + $t225));
if (($addr = $l0 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t226 + 1) ? $v64 : __add64($t226, 1));
$t227 = ($l6 === 0);
if ($t227) { break 7; }
__storeI64($l0 + 4672, $l6);
break 8;
} while (false);
F48::run(593618608, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(593618608, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t228, $t229, $t230);
$l15 = $l30;
break 6;
} while (false);
if (($addr = $l4 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t231, $t232, $t233);
break 4;
} while (false);
F48::run(1264092664, 633);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1264092664, 704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1264092664, 742);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t234 = F416::run($l36);
$t235 = (($t234 & 1) === 0);
if ($t235) { break 2; }
if (($addr = $l0 + 4736) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t236 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (\is_int($v64 = $l30 + 1) ? $v64 : __add64($l30, 1));
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t239;
$t240 = F1152::run($l0, $l36, $t236 & ((int)(($t237 !== 0))), 1, $l16, $l2, (($l6 === 0)) ? 1298688 : $t238, $l6);
$t241 = (($t240 & 1) === 0);
if ($t241) { break 2; }
$t242 = !__ltu64(((\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1))), $l22);
if ($t242) { break 2; }
$l15 = $l16;
} while (false);
F153::run($l21, $l28, $l20);
continue 3;
} while (false);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
$l26 = ($l26 + 1) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l29 + -1) ? $v64 : __add64($l29, -1));
continue 1;
}
break;
}
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t243, $t244, $t245);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 7712) & 0xFFFFFFFF;
}
}
