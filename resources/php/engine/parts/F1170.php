<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1170 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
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
$l20 = 0.0;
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
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0;
$l4 = ($__bloodpdfEngineG0 - 5472) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI328($l2 + 700, 0);
__storeI64($l4 + 336, 0);
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, 0);
__storeI64($l4 + 312, 0);
do {
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
do {
$l6 = ($l2 + 288) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = F1171::run($l7, $l5);
$t4 = $t3 & 1;
if ($t4) { break 1; }
F1172::run($l6);
break 2;
} while (false);
do {
if (($addr = $l2 + 681) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
__storeI328($l2 + 686, 0);
__storeI328($l2 + 681, 0);
if (($addr = $l2 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
__storeI64($l2 + 464, 0);
if (($addr = $l2 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
__storeI64($l2 + 472, 0);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 576, ($l8 + $l9) + $t9);
} while (false);
if (($addr = $l2 + 292) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t10;
__storeI64($l6, 0);
__storeI64($l6 + 8, 0);
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t11;
__storeI64($l6 + 16, 0);
do {
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t12;
$t13 = !(($l3 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
if (($addr = $l2 + 192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t14;
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t15;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t16;
$l14 = ($l13 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t17 = __loadI328U((($l14 + 3104) & 0xFFFFFFFF));
$l15 = $t17;
if (($addr = $l2 + 680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = $t18;
if ($t19) { break 5; }
if (($addr = $l14 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 !== 18);
if ($t21) { break 5; }
if (($addr = $l14 + 3069) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = $t22;
if ($t23) { break 5; }
if (($addr = $l2 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F545::run(($l4 + 168) & 0xFFFFFFFF, ($l0 + 744) & 0xFFFFFFFF, $t24);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t25;
$t26 = (($l16 & 255) !== 1);
if ($t26) { break 5; }
do {
$l16 = (($l16 >> 32) & 4294967295);
$t27 = (($l16 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
F48::run(1123697117, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = ($l13 + (__mul32((($l16 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l17 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = __loadI64((($l17 + 1960) & 0xFFFFFFFF));
if (($addr = $l17 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l17 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l17 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t33 = F1173::run($l1, $t28, $t29, $t30, $t31, $t32);
$l18 = $t33;
if (($addr = $l17 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t35 = F116::run($l1, $l18, $t34);
$l9 = $t35;
if (($addr = $l17 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t37 = F117::run($l1, $l18, $t36);
$l19 = $t37;
$l20 = -$l19;
if (($addr = $l17 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t38 == $t39);
if ($t40) { break 2; }
break 3;
} while (false);
F48::run(1123697117, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l17 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l14 + 3050) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = ($t41 !== $t42);
if ($t43) { break 1; }
if (($addr = $l17 + 3051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l14 + 3051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t44 !== $t45);
if ($t46) { break 1; }
$l19 = $l9 - $l19;
break 2;
} while (false);
$t47 = F1174::run($l1, $l18, $l17);
$l19 = $t47;
} while (false);
F1175::run(($l4 + 2272) & 0xFFFFFFFF, $l1, $l18, $l17);
F282::run(($l4 + 152) & 0xFFFFFFFF, 352, (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1)), 2247394235);
__storeI64($l4 + 704, 0);
__storeI32($l4 + 700, 0);
__storeI64($l4 + 2348, 0);
__storeI32($l4 + 2344, 1097352);
__storeI64($l4 + 2356, 0);
__storeI32($l4 + 2364, 0);
__storeI64($l4 + 2212, 0);
__storeI32($l4 + 2208, 1097352);
__storeI328($l4 + 2200, 0);
__storeI64($l4 + 2220, 0);
__storeI32($l4 + 2228, 0);
__storeI32($l4 + 2524, $l18);
__storeI32($l4 + 2520, 4294967295);
__storeI64($l4 + 2512, -1);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 712, $t48);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l4 + 696, $t49);
__storeI328($l4 + 2544, 0);
__storeI64($l4 + 2456, 4618441417868443648);
__storeI64($l4 + 2448, 4613937818241073152);
__storeI64($l4 + 2440, 4621256167635550208);
__storeI64($l4 + 2432, 4622945017495814144);
__storeI64($l4 + 2424, 0);
__storeF64($l4 + 2416, $l19);
__storeF64($l4 + 2408, $l20);
__storeF64($l4 + 2400, $l9);
__storeI64($l4 + 2392, 0);
__storeI32($l4 + 2528, 0);
__fill($__bloodpdfEngineM, ($l4 + 2464) & 0xFFFFFFFF, 0, 48);
__storeI32($l4 + 2540, 4294967295);
__storeI64($l4 + 2532, -1);
__storeI328($l4 + 2545, 0);
__storeI32($l4 + 2368, 1097352);
__storeI64($l4 + 2372, 0);
__storeI64($l4 + 2380, 0);
__storeI32($l4 + 2388, 0);
F1176::run(($l4 + 696) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF);
$l16 = $l5;
$l14 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = ($l16 === 0);
if ($t50) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, $l14, 352);
do {
$t51 = ($l11 !== 0);
if ($t51) { break 1; }
F1177::run(($l4 + 344) & 0xFFFFFFFF);
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1176::run(($l4 + 696) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t52 = __loadI64(0 + 1298456);
$l16 = $t52;
$l21 = $l16 & 4294967295;
__storeI64(0 + 1298456, ((($l21 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1)))) | ($l16 & -4294967296));
F1178::run($l7, (($l11 === 0)) ? $l5 : 0, $l11);
__storeI6432(0 + 1298456, $l16);
if (($addr = $l4 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t53;
if (($addr = $l4 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t54;
if (($addr = $l4 + 700) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t55;
if (($addr = $l4 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t56;
} while (false);
$l9 = ($l6) ? $l8 : (-1.0);
do {
if (($addr = $l2 + 698) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = $t57;
if ($t58) { break 1; }
__storeI328($l2 + 698, 1);
if (($addr = $l2 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F545::run(($l4 + 136) & 0xFFFFFFFF, ($l0 + 1000) & 0xFFFFFFFF, $t59);
do {
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t60;
$t61 = (($l16 & 255) === 1);
if ($t61) { break 1; }
if (($addr = $l2 + 672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t62;
$t63 = ($l6 === 4294967295);
if ($t63) { break 2; }
$l16 = $l6 << (32 & 63);
} while (false);
__storeI64($l4 + 2104, 0);
__storeI64($l4 + 2112, 0);
__storeI64($l4 + 2120, 0);
__storeI64($l4 + 2128, 0);
$l22 = (($l16 >> 32) & 4294967295);
$l23 = ($l22 & 0xFFFFFFFF);
$l24 = ($l4 + 1912) & 0xFFFFFFFF;
$l25 = ($l4 + 1456) & 0xFFFFFFFF;
$l26 = ($l4 + 1424) & 0xFFFFFFFF;
$l27 = ((($l4 + 1096) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = 0;
$l6 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l5 === $l16);
if ($t64) { break 2; }
do {
do {
do {
$l14 = ($l7 + $l6) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t65;
$t66 = $l18;
if ($t66 === 0) { break 2; } elseif ($t66 === 1) { break 3; } elseif ($t66 === 2) { break 3; } elseif ($t66 === 3) { break 5; } else { break 1; }
} while (false);
$t67 = ($l18 !== 8);
if ($t67) { break 2; }
break 4;
} while (false);
$t68 = __loadI64((($l14 + 24) & 0xFFFFFFFF));
$l21 = $t68;
$t69 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$t70 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t69) === 0);
if ($t70) { break 1; }
$l18 = ($l14 + 8) & 0xFFFFFFFF;
$t71 = F1179::run($l18);
$t72 = $t71 & 1;
if ($t72) { break 1; }
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$t74 = $t73;
if ($t74) { break 3; }
$t75 = __loadI64((($l14 + 24) & 0xFFFFFFFF));
$l21 = $t75;
$t76 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l28 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t76;
$l21 = 0;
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
$t77 = (($l21 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t77) { break 1; }
$l21 = 0;
break 2;
} while (false);
F158::run(($l4 + 2200) & 0xFFFFFFFF, $l18, $l21);
if (($addr = $l4 + 2200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t79 = F1180::run($t78);
$t80 = $t79 & 1;
if ($t80) { break 2; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = F1181::run($l18, $l21);
$l21 = $t81;
$t82 = !(($l21 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t82) { break 2; }
F158::run(($l4 + 1488) & 0xFFFFFFFF, $l18, $l21);
if (($addr = $l4 + 1488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t84 = F1180::run($t83);
$t85 = $t84 & 1;
if ($t85) { continue 1; }
break;
}
} while (false);
__storeI64($l4 + 5452, 0);
__storeI32($l4 + 5448, 1097352);
__storeI64($l4 + 5460, 0);
__storeI32($l4 + 5468, 0);
__storeI64($l4 + 5428, 0);
__storeI32($l4 + 5424, 1097352);
__storeI64($l4 + 5436, 0);
__storeI32($l4 + 5444, 0);
$t86 = ($l21 === 0);
if ($t86) { break 3; }
break 4;
} while (false);
$t87 = F1181::run($l18, $l21);
$l21 = $t87;
continue 1;
}
} while (false);
$l29 = (($l4 + 5424) & 0xFFFFFFFF) | 4;
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t88;
__storeI64($l4 + 5416, $l21);
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5408, $t89);
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5400, $t90);
$t91 = ($l21 > 0);
if ($t91) { break 2; }
$t92 = ($l21 === -5764607523034234880);
if ($t92) { break 2; }
break 3;
} while (false);
do {
$t93 = __loadI64((($l14 + 24) & 0xFFFFFFFF));
$l28 = $t93;
$t94 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$t95 = __ltu64(((($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $t94), $l21);
if ($t95) { break 1; }
F521::run(($l4 + 112) & 0xFFFFFFFF, $l18, 0, $l21, 0, 789259259);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t96;
__storeI64($l4 + 5400, $l30);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t97;
__storeI64($l4 + 5416, $l28);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t98;
__storeI64($l4 + 5408, $l31);
__storeI64($l4 + 1208, $l28);
__storeI64($l4 + 1192, $l30);
__storeI64($l4 + 1200, $l31);
do {
do {
$t99 = ($l28 > 0);
if ($t99) { break 1; }
$t100 = ($l28 !== -5764607523034234880);
if ($t100) { break 2; }
} while (false);
F73::run(($l4 + 1192) & 0xFFFFFFFF);
} while (false);
do {
$t101 = ($l28 < 1);
if ($t101) { break 1; }
F64::run(($l4 + 5400) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t103 = ($t102 < 1);
if ($t103) { break 1; }
F64::run(($l4 + 5448) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5464, $t104);
if (($addr = $l4 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5456, $t105);
if (($addr = $l4 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5448, $t106);
$t107 = __loadI64((($l14 + 24) & 0xFFFFFFFF));
$l28 = $t107;
$t108 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
F521::run(($l4 + 88) & 0xFFFFFFFF, $l18, $l21, (($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $t108, 0, 789259259);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t109;
__storeI64($l4 + 5376, $l28);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t110;
__storeI64($l4 + 5392, $l21);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t111;
__storeI64($l4 + 5384, $l30);
__storeI64($l4 + 1184, $l21);
__storeI64($l4 + 1168, $l28);
__storeI64($l4 + 1176, $l30);
do {
do {
$t112 = ($l21 > 0);
if ($t112) { break 1; }
$t113 = ($l21 !== -5764607523034234880);
if ($t113) { break 2; }
} while (false);
F73::run(($l4 + 1168) & 0xFFFFFFFF);
} while (false);
do {
$t114 = ($l21 < 1);
if ($t114) { break 1; }
F64::run(($l4 + 5376) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5440, $t115);
if (($addr = $l4 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5432, $t116);
if (($addr = $l4 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5424, $t117);
break 4;
} while (false);
F48::run(394629629, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l4 + 5400) & 0xFFFFFFFF);
if (($addr = $l4 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t119 = ($t118 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 5448) & 0xFFFFFFFF);
} while (false);
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
if (($addr = $l4 + 5416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5464, $t120);
if (($addr = $l4 + 5408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5456, $t121);
if (($addr = $l4 + 5400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5448, $t122);
__storeI32($l4 + 5424, 1097352);
} while (false);
$t123 = __loadI64((($l14 + 160) & 0xFFFFFFFF));
$l21 = $t123;
__storeI64($l4 + 5368, $l21);
$t124 = __loadI64((($l14 + 152) & 0xFFFFFFFF));
__storeI64($l4 + 5360, $t124);
$t125 = __loadI64((($l14 + 144) & 0xFFFFFFFF));
__storeI64($l4 + 5352, $t125);
do {
do {
$t126 = ($l21 > 0);
if ($t126) { break 1; }
$t127 = ($l21 !== -5764607523034234880);
if ($t127) { break 2; }
} while (false);
F73::run(($l4 + 5352) & 0xFFFFFFFF);
} while (false);
$t128 = __loadI32((($l14 + 328) & 0xFFFFFFFF));
$l18 = $t128;
do {
do {
do {
do {
do {
if (($addr = $l4 + 5440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t129;
if (($addr = $l4 + 5432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t131 = (((int)((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t130) === 0))) === 0);
if ($t131) { break 1; }
do {
$t132 = ($l21 < 1);
if ($t132) { break 1; }
F64::run(($l4 + 5424) & 0xFFFFFFFF);
} while (false);
F282::run(($l4 + 72) & 0xFFFFFFFF, 352, $l5, 789259259);
$l21 = 0;
__storeI64($l4 + 5336, 0);
__storeI32($l4 + 5332, 0);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 5344, $t133);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l4 + 5328, $t134);
$l14 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t135 = ($l5 === $l21);
if ($t135) { break 3; }
do {
$t136 = ($l16 === $l21);
if ($t136) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 2200) & 0xFFFFFFFF, $l14, 352);
F1177::run(($l4 + 2200) & 0xFFFFFFFF);
F1176::run(($l4 + 5328) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF);
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 5440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 16, $t137);
if (($addr = $l4 + 5424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t138);
if (($addr = $l4 + 5432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 8, $t139);
$t140 = __loadI328U((($l14 + 130) & 0xFFFFFFFF));
$l32 = $t140;
$t141 = __loadI328U((($l14 + 129) & 0xFFFFFFFF));
$l33 = $t141;
$t142 = __loadF64((($l14 + 104) & 0xFFFFFFFF));
$l19 = $t142;
$t143 = __loadF64((($l14 + 96) & 0xFFFFFFFF));
$l20 = $t143;
$t144 = __loadI32((($l14 + 324) & 0xFFFFFFFF));
$l29 = $t144;
if (($addr = $l4 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t145;
$t146 = ($l28 > 0);
if ($t146) { break 2; }
$t147 = ($l28 === -5764607523034234880);
if ($t147) { break 2; }
break 3;
} while (false);
if (($addr = $l4 + 5344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t148;
if (($addr = $l4 + 5336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t149;
if (($addr = $l4 + 5332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t150;
if (($addr = $l4 + 5328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t151;
F1178::run($l7, $l5, $l11);
$l11 = $l21;
$l5 = $l28;
$l7 = $l14;
break 3;
} while (false);
F73::run($l27);
} while (false);
$l27 = 0;
__storeI328($l4 + 1096, 0);
do {
$t152 = ($l11 !== 0);
if ($t152) { break 1; }
__storeI64($l4 + 2216, 0);
__storeI64($l4 + 2208, $l5);
$l10 = 0;
__storeI32($l4 + 2204, 0);
__storeI32($l4 + 2200, $l7);
F1182::run(($l4 + 2200) & 0xFFFFFFFF, $l5, $l5, 789259259);
if (($addr = $l4 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t153;
if (($addr = $l4 + 2200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t154;
if (($addr = $l4 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t155;
$l27 = (int)(($l11 === 0));
} while (false);
do {
do {
$l14 = ($l7 + ((($l17 * 352) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t156 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t156;
$t157 = ($l34 > 7);
if ($t157) { break 1; }
$t158 = ((1 << ($l34 & 31)) & 0xFFFFFFFF) & 180;
if ($t158) { break 2; }
} while (false);
F1183::run($l14);
} while (false);
__copy($__bloodpdfEngineM, $l14, ($l4 + 1096) & 0xFFFFFFFF, 72);
$t159 = F1184::run($l1, $l29, ($l4 + 5424) & 0xFFFFFFFF, $l20, $l19, $l33, $l32);
$l20 = $t159;
do {
$t160 = ($l21 < 1);
if ($t160) { break 1; }
F64::run(($l4 + 5424) & 0xFFFFFFFF);
} while (false);
do {
$t161 = ($l27 === 0);
if ($t161) { break 1; }
__storeI64($l4 + 2216, 0);
__storeI64($l4 + 2208, $l5);
$l10 = 0;
__storeI32($l4 + 2204, 0);
__storeI32($l4 + 2200, $l7);
F1182::run(($l4 + 2200) & 0xFFFFFFFF, $l5, $l5, 789259259);
if (($addr = $l4 + 2216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t162;
if (($addr = $l4 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t163;
if (($addr = $l4 + 2200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t164;
} while (false);
__storeF64((((($l7 + ((($l17 * 352) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 192) & 0xFFFFFFFF), $l20);
} while (false);
do {
do {
do {
$t165 = !(($l22 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t165) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 2200) & 0xFFFFFFFF, ($l13 + ((($l23 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l4 + 2200) & 0xFFFFFFFF);
__storeI64($l4 + 2192, 0);
__storeI64($l4 + 2184, 0);
__storeI64($l4 + 2176, 0);
F1185::run(($l4 + 2144) & 0xFFFFFFFF, $l1, ($l4 + 2200) & 0xFFFFFFFF);
__storeI328($l4 + 2143, 0);
F1186::run(($l4 + 2176) & 0xFFFFFFFF, $l1, ($l4 + 5448) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l23, $l18, ($l4 + 5352) & 0xFFFFFFFF, 0, 0, ($l4 + 2144) & 0xFFFFFFFF, ($l4 + 2143) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = ($t166 < 1);
if ($t167) { break 1; }
F64::run(($l4 + 5448) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t168;
$t169 = ($l21 !== 0);
if ($t169) { break 1; }
if (($addr = $l4 + 2176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1178::run($t170, 0, $t171);
F865::run(($l4 + 2200) & 0xFFFFFFFF);
if (($addr = $l4 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 < 1);
if ($t173) { break 7; }
F64::run(($l4 + 5352) & 0xFFFFFFFF);
break 7;
} while (false);
do {
if (($addr = $l4 + 5287) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
$t175 = ($t174 === 0);
if ($t175) { break 1; }
do {
if (($addr = $l4 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t177 = ($t176 < 1);
if ($t177) { break 1; }
F64::run(($l4 + 5352) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t178;
F142::run(($l4 + 720) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l19);
F143::run(($l4 + 1288) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF);
F507::run(($l4 + 1216) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l19);
if (($addr = $l4 + 2176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t179 + 192) & 0xFFFFFFFF;
$l20 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t180 = ($l21 === 0);
if ($t180) { break 2; }
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $l20 + $t181;
$l6 = ($l6 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t182;
if (($addr = $l4 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t183;
F508::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 3648) & 0xFFFFFFFF, $l19);
if (($addr = $l4 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t184;
if (($addr = $l4 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t185;
if (($addr = $l4 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t186;
$l40 = ($l37 + $l38) + $l39;
if (($addr = $l4 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t187;
if (($addr = $l4 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $t188;
if (($addr = $l4 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = $t189;
$l44 = ($l41 + $l42) + $l43;
do {
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t191 = ($t190 !== 1);
if ($t191) { break 1; }
if (($addr = $l4 + 5237) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t194 = F509::run($t192, \unpack('e', \pack('q', $t193))[1], $l42, $l41, $l35, $l43);
$t195 = F510::run(($l4 + 2200) & 0xFFFFFFFF, $t194, $l19, $l42, $l41, $l35, $l43);
$l20 = $t195;
} while (false);
$l40 = $l40 + $l36;
$l42 = $l44 + $l35;
if (($addr = $l4 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1088, $t196);
if (($addr = $l4 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1080, $t197);
if (($addr = $l4 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1072, $t198);
F1187::run(($l4 + 2104) & 0xFFFFFFFF, $l0, $l1, ($l4 + 1072) & 0xFFFFFFFF, $l43 + $l41, $l39 + $l37, $l20 + (2.0), $l23);
if (($addr = $l4 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2096, $t199);
if (($addr = $l4 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2088, $t200);
if (($addr = $l4 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2080, $t201);
if (($addr = $l4 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t202;
F508::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 3672) & 0xFFFFFFFF, $l8);
do {
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t204 = ($t203 !== 1);
if ($t204) { break 1; }
if (($addr = $l4 + 5237) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t205 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t207 = F1188::run($t205, \unpack('e', \pack('q', $t206))[1], $l37, $l38, $l39, $l36);
$l35 = $t207;
} while (false);
if (($addr = $l4 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t208);
if (($addr = $l4 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t209);
if (($addr = $l4 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t210);
if (($addr = $l4 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 24, $t211);
if (($addr = $l4 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25, $t212);
if (($addr = $l4 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 8, $t213);
if (($addr = $l4 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 16, $t214);
if (($addr = $l4 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 24, $t215);
if (($addr = $l4 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1416, $t216);
if (($addr = $l4 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1408, $t217);
if (($addr = $l4 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1400, $t218);
if (($addr = $l4 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1392, $t219);
$t220 = F1189::run($l0, ($l4 + 1392) & 0xFFFFFFFF);
$l6 = $t220;
__storeI64($l4 + 1368, 0);
__storeI64($l4 + 1360, 0);
__storeF64($l4 + 1384, $l40 + $l35);
__storeF64($l4 + 1376, $l42 + $l20);
F145::run(($l4 + 1488) & 0xFFFFFFFF, 0, ($l4 + 1360) & 0xFFFFFFFF, $l23, $l6, 0, 0, ($l4 + 2080) & 0xFFFFFFFF);
if (($addr = $l4 + 5287) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t221 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4 + 5288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t222 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F963::run($l0, ($l4 + 1488) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF, $t221, $t222, $t223, $l19, $l9, (int)((($l15 & 255) !== 0)), $t224, ($l2 + 312) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
F865::run(($l4 + 2200) & 0xFFFFFFFF);
__storeI328($l2 + 683, 1);
__storeI328($l2 + 680, 1);
break 7;
} while (false);
F282::run(($l4 + 24) & 0xFFFFFFFF, 352, __add64(((\is_int($v64 = $l5 + $l21) ? $v64 : __add64($l5, $l21))), 2), 789259259);
$l12 = 0;
__storeI64($l4 + 1368, 0);
__storeI32($l4 + 1364, 0);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1376, $t225);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l4 + 1360, $t226);
$l14 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t227 = ($l16 === $l12);
if ($t227) { break 2; }
$t228 = ($l5 === $l12);
if ($t228) { break 4; }
__copy($__bloodpdfEngineM, ($l4 + 1488) & 0xFFFFFFFF, $l14, 352);
$l14 = ($l14 + 352) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
F1177::run(($l4 + 1488) & 0xFFFFFFFF);
F1176::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1488) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
do {
do {
do {
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t229;
$t230 = F134::run(($l4 + 2200) & 0xFFFFFFFF, $l8);
$t231 = (($t230 & 1) === 0);
if ($t231) { break 1; }
F142::run(($l4 + 1488) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l8);
F143::run(($l4 + 720) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF);
F507::run(($l4 + 1288) & 0xFFFFFFFF, ($l4 + 2200) & 0xFFFFFFFF, $l8);
if (($addr = $l0 + 3592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t232;
$l14 = ($l10 + 1) & 0xFFFFFFFF;
$t233 = ($l14 === 0);
if ($t233) { break 7; }
__storeI32($l0 + 3592, $l14);
if (($addr = $l4 + 4152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 4160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 5212) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 5249) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t237 = \ord($__bloodpdfEngineM[$addr]);
$t238 = F1173::run($l1, $t234, $t235, $t236, $t237, 100.0);
$l18 = $t238;
if (($addr = $l4 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t240 = F116::run($l1, $l18, $t239);
$l35 = $t240;
if (($addr = $l4 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t242 = F117::run($l1, $l18, $t241);
$l20 = $t242;
$t243 = F1174::run($l1, $l18, ($l4 + 2200) & 0xFFFFFFFF);
$l8 = $t243;
if (($addr = $l4 + 4752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2080, $t244);
if (($addr = $l4 + 4760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2088, $t245);
if (($addr = $l4 + 4768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2096, $t246);
if (($addr = $l4 + 5258) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t247;
if (($addr = $l4 + 5255) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t248 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t248;
if (($addr = $l4 + 5032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t249;
if (($addr = $l4 + 5024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = $t250;
if (($addr = $l4 + 5303) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t251 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t251;
if (($addr = $l4 + 5302) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t252 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t252;
if (($addr = $l4 + 5228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t253;
if (($addr = $l4 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t254;
if (($addr = $l4 + 5241) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t255 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t255;
if (($addr = $l4 + 5265) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t256 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t256;
if (($addr = $l4 + 5254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t257 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t257;
if (($addr = $l4 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t258;
if (($addr = $l4 + 5262) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t259 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t259;
if (($addr = $l4 + 5266) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t260 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t260;
if (($addr = $l4 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t261;
if (($addr = $l4 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t262;
if (($addr = $l4 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t263;
if (($addr = $l4 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $t264;
if (($addr = $l4 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t265;
if (($addr = $l4 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t266;
if (($addr = $l4 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t267;
if (($addr = $l4 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 16, $t268);
if (($addr = $l4 + 5352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24, $t269);
if (($addr = $l4 + 5360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 8, $t270);
$l46 = -$l20;
$l44 = $l44 + $l38;
$l20 = $l40 + $l42;
$l19 = $l19 + $l39;
$l47 = $l17 | (($l13 << (1 & 31)) & 0xFFFFFFFF);
$l37 = $l37 + $l45;
$l17 = ($l4 + 4752) & 0xFFFFFFFF;
if (($addr = $l4 + 5304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t271;
do {
do {
if (($addr = $l4 + 1928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t272;
$t273 = ($l21 > 0);
if ($t273) { break 1; }
$t274 = ($l21 !== -5764607523034234880);
if ($t274) { break 2; }
} while (false);
F73::run($l24);
} while (false);
__storeI32($l4 + 2068, $l23);
__storeI32($l4 + 2064, $l10);
__storeF64($l4 + 2008, $l8);
__storeF64($l4 + 2000, $l8);
__storeF64($l4 + 1992, $l46);
__storeF64($l4 + 1984, $l35);
__storeF64($l4 + 1976, $l37);
__storeF64($l4 + 1968, $l44);
if (($addr = $l4 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t275;
__storeF64($l4 + 1960, $l8);
__storeF64($l4 + 1952, $l20);
if (($addr = $l4 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t276;
__storeF64($l4 + 1944, $l35);
__storeF64($l4 + 1936, $l19);
if (($addr = $l4 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t277;
if (($addr = $l4 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t278;
if (($addr = $l4 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t279;
if (($addr = $l4 + 2168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l42 = $t280;
if (($addr = $l4 + 5285) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t281 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t281;
__storeF64($l4 + 1864, $l36);
__storeF64($l4 + 1872, $l43);
__storeF64($l4 + 1880, $l41);
__storeI32($l4 + 1892, $l29);
__storeI32($l4 + 2072, $l18);
__storeI328($l4 + 1904, $l47);
__storeI328($l4 + 1903, $l34);
__storeI328($l4 + 1901, $l32);
__storeI328($l4 + 1900, $l14);
__storeI328($l4 + 1899, $l27);
__storeI328($l4 + 1898, $l25);
__storeI328($l4 + 1897, $l26);
__storeI328($l4 + 1896, $l33);
__storeI32($l4 + 1888, 0);
__storeI328($l4 + 1902, 0);
if (($addr = $l4 + 2096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1856, $t282);
if (($addr = $l4 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1848, $t283);
if (($addr = $l4 + 2080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1840, $t284);
__storeI328($l4 + 2077, $l13);
__storeI328($l4 + 2076, $l23);
__storeF64($l4 + 2040, $l42);
__storeF64($l4 + 2032, $l40);
__storeF64($l4 + 2024, $l39);
__storeF64($l4 + 2016, $l37);
__storeI64($l4 + 2048, 0);
__storeI64($l4 + 2056, 0);
__copy($__bloodpdfEngineM, ($l4 + 1488) & 0xFFFFFFFF, ($l4 + 1840) & 0xFFFFFFFF, 240);
F73::run(($l4 + 1560) & 0xFFFFFFFF);
$t285 = F1190::run(($l4 + 1488) & 0xFFFFFFFF);
__storeI32($l4 + 728, $t285);
__storeI328($l4 + 720, 6);
if (($addr = $l4 + 5228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 1340, $t286);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1288, $t287);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1296, $t288);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1304, $t289);
if (($addr = $l4 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t290;
if (($addr = $l4 + 5024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = $t291;
if (($addr = $l4 + 5032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t292;
if (($addr = $l4 + 5241) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t293 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t293;
if (($addr = $l4 + 5302) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l27 = $t294;
if (($addr = $l4 + 5255) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t295 = \ord($__bloodpdfEngineM[$addr]);
$l25 = $t295;
if (($addr = $l4 + 5258) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t296 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t296;
if (($addr = $l4 + 5262) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t297 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t297;
if (($addr = $l4 + 5266) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t298 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t298;
__storeI32($l4 + 1336, 0);
__storeI328($l4 + 1352, $l29 | (($l33 << (1 & 31)) & 0xFFFFFFFF));
__storeI328($l4 + 1348, $l26);
__storeI328($l4 + 1347, $l25);
__storeI3216($l4 + 1345, $l27);
__storeI328($l4 + 1344, $l14);
__storeF64($l4 + 1328, $l36);
__storeF64($l4 + 1320, $l43);
__storeF64($l4 + 1312, $l41);
__storeI328($l4 + 1350, 0);
if (($addr = $l4 + 5265) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t299 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l4 + 1349, $t299);
if (($addr = $l4 + 5254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t300 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l4 + 1351, $t300);
F1191::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF, $l18, 0.0, 0.0, 0.0, 0.0, ($l4 + 5352) & 0xFFFFFFFF);
if (($addr = $l4 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t301;
if (($addr = $l4 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t302;
$l21 = $l28;
if (($addr = $l4 + 2176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t303;
$l14 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t304 = ($l21 === 0);
if ($t304) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 1488) & 0xFFFFFFFF, $l14, 352);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1176::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1488) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F865::run(($l4 + 2200) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t306 = ($t305 < 1);
if ($t306) { break 1; }
F64::run(($l4 + 5352) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t307;
$l12 = $l21;
if (($addr = $l4 + 2176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t308;
$l14 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t309 = ($l12 === 0);
if ($t309) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 1488) & 0xFFFFFFFF, $l14, 352);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l14 = ($l14 + 352) & 0xFFFFFFFF;
F1176::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1488) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t310 = __loadI64(0 + 1298456);
$l21 = $t310;
$l22 = $l21 & 4294967295;
__storeI64(0 + 1298456, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1)))) | ($l21 & -4294967296));
F1178::run($l27, ($l27) ? ((($l12 === 0)) ? $l28 : 0) : $l28, $l12);
__storeI6432(0 + 1298456, $l21);
F64::run($l24);
__storeI328($l4 + 769, $l13);
__storeI328($l4 + 768, $l23);
__storeF64($l4 + 760, $l35);
__storeF64($l4 + 752, $l19);
__storeF64($l4 + 744, $l8);
__storeF64($l4 + 736, $l20);
__storeI32($l4 + 728, $l10);
__storeI328($l4 + 720, 7);
if (($addr = $l4 + 5228) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 1268, $t311);
if (($addr = $l4 + 5262) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t312 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t312;
if (($addr = $l4 + 5266) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t313 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t313;
if (($addr = $l4 + 5241) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t314 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t314;
if (($addr = $l4 + 5255) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t315 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t315;
if (($addr = $l4 + 5258) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t316 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t316;
if (($addr = $l4 + 5302) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l25 = $t317;
if (($addr = $l4 + 5032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t318;
if (($addr = $l4 + 5024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t319;
if (($addr = $l4 + 5008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l4 + 1240, $t320);
__storeF64($l4 + 1248, $l20);
__storeF64($l4 + 1256, $l8);
__storeI3216($l4 + 1273, $l25);
__storeI32($l4 + 1264, 0);
__storeI328($l4 + 1276, $l27);
__storeI328($l4 + 1275, $l23);
__storeI328($l4 + 1272, $l13);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1232, $t321);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1224, $t322);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1216, $t323);
__storeI328($l4 + 1280, $l14 | (($l10 << (1 & 31)) & 0xFFFFFFFF));
if (($addr = $l4 + 5265) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t324 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t324;
if (($addr = $l4 + 5254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t325 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l4 + 1279, $t325);
__storeI328($l4 + 1278, 0);
__storeI328($l4 + 1277, $l14);
F865::run(($l4 + 2200) & 0xFFFFFFFF);
F1191::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF, ($l4 + 1216) & 0xFFFFFFFF, $l18, 0.0, 0.0, 0.0, 0.0, ($l4 + 5352) & 0xFFFFFFFF);
if (($addr = $l4 + 5368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t327 = ($t326 < 1);
if ($t327) { break 2; }
F64::run(($l4 + 5352) & 0xFFFFFFFF);
break 2;
} while (false);
$t328 = __loadI64(0 + 1298456);
$l12 = $t328;
$l22 = $l12 & 4294967295;
__storeI64(0 + 1298456, ((($l22 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1)))) | ($l12 & -4294967296));
F1178::run($l17, ($l17) ? ((($l28 === 0)) ? $l21 : 0) : $l21, $l28);
__storeI6432(0 + 1298456, $l12);
} while (false);
$l6 = ($l7 + $l6) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t329 = !(($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t329) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 720) & 0xFFFFFFFF, $l6, 352);
$l6 = ($l6 + 352) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
F1177::run(($l4 + 720) & 0xFFFFFFFF);
F1176::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF);
continue 1;
}
} while (false);
if (($addr = $l4 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t330;
if (($addr = $l4 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t331;
if (($addr = $l4 + 1364) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t332;
if (($addr = $l4 + 1360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t333;
F1178::run($l7, $l5, $l11);
$l11 = $l16;
$l5 = $l21;
$l7 = $l6;
break 6;
} while (false);
F48::run(394629629, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(394629629, 473);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(394629629, 508);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l17 = ($l17 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l16 = 0;
do {
if (($addr = $l2 + 699) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t334 = \ord($__bloodpdfEngineM[$addr]);
$t335 = $t334;
if ($t335) { break 1; }
__storeI328($l2 + 699, 1);
if (($addr = $l2 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F545::run(($l4 + 8) & 0xFFFFFFFF, ($l0 + 872) & 0xFFFFFFFF, $t336);
$l16 = 1;
do {
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t337;
$t338 = (($l21 & 255) === 1);
if ($t338) { break 1; }
if (($addr = $l2 + 668) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t339;
$l21 = (($l6 === 4294967295)) ? 0 : (($l6 << (32 & 63)) | 1);
$l16 = $l21 & 1;
} while (false);
$l16 = ($l21 & -4294967296) | $l16;
} while (false);
__storeI64($l4 + 200, $l11);
__storeI64($l4 + 192, $l5);
__storeI32($l4 + 188, $l10);
__storeI32($l4 + 184, $l7);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l2 + 264) & 0xFFFFFFFF;
F1192::run(($l4 + 312) & 0xFFFFFFFF, $l0, $l1, ($l4 + 184) & 0xFFFFFFFF, $t340, $t341, $t342, $t343, $l9, (int)((($l15 & 255) !== 0)), $l3, ($l16 & 0xFFFFFFFF), (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF), ($l2 + 312) & 0xFFFFFFFF, $l14);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t344;
do {
do {
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t345;
$t346 = ($l5 !== 0);
if ($t346) { break 1; }
$t347 = (((int)(($l8 > (0.0)))) === 0);
if ($t347) { break 2; }
} while (false);
__storeI328($l2 + 683, 1);
__storeI328($l2 + 680, 1);
} while (false);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t348;
$l16 = $l5;
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t349;
$l6 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t350 = ($l16 === 0);
if ($t350) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 208) & 0xFFFFFFFF, $l6, 104);
F113::run($l14, ($l4 + 208) & 0xFFFFFFFF);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l6 = ($l6 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t351 = __loadI64(0 + 1298456);
$l16 = $t351;
$l11 = $l16 & 4294967295;
__storeI64(0 + 1298456, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1)))) | ($l16 & -4294967296));
F153::run($l17, ($l17) ? ((($l21 === 0)) ? $l5 : 0) : $l5, $l21);
__storeI6432(0 + 1298456, $l16);
if (($addr = $l2 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 576, $l8 + $t352);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 5472) & 0xFFFFFFFF;
}
}
