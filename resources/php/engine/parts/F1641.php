<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1641 {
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
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l5 = ($__bloodpdfEngineG0 - 12640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l0 + 256) & 0xFFFFFFFF;
$l7 = ($l0 + 2776) & 0xFFFFFFFF;
$l8 = ($l0 + 2240) & 0xFFFFFFFF;
$l9 = ($l0 + 2752) & 0xFFFFFFFF;
$l10 = ($l0 + 2728) & 0xFFFFFFFF;
$l11 = ($l0 + 2704) & 0xFFFFFFFF;
$l12 = ($l0 + 2680) & 0xFFFFFFFF;
$l13 = ($l0 + 2656) & 0xFFFFFFFF;
$l14 = ($l0 + 2632) & 0xFFFFFFFF;
$l15 = ($l0 + 2608) & 0xFFFFFFFF;
$l16 = ($l0 + 2584) & 0xFFFFFFFF;
$l17 = ($l0 + 2560) & 0xFFFFFFFF;
$l18 = ($l0 + 2536) & 0xFFFFFFFF;
$l19 = ($l0 + 2512) & 0xFFFFFFFF;
$l20 = ($l0 + 2488) & 0xFFFFFFFF;
$l21 = ($l0 + 2464) & 0xFFFFFFFF;
$l22 = ($l0 + 2440) & 0xFFFFFFFF;
$l23 = ($l0 + 2416) & 0xFFFFFFFF;
$l24 = ($l0 + 2392) & 0xFFFFFFFF;
$l25 = ($l0 + 2320) & 0xFFFFFFFF;
$l26 = ($l0 + 2112) & 0xFFFFFFFF;
$l27 = ($l0 + 776) & 0xFFFFFFFF;
$l28 = ($l0 + 1984) & 0xFFFFFFFF;
$l29 = ($l0 + 1856) & 0xFFFFFFFF;
$l30 = ($l0 + 1728) & 0xFFFFFFFF;
$l31 = ($l0 + 1600) & 0xFFFFFFFF;
$l32 = ($l0 + 1472) & 0xFFFFFFFF;
$l33 = ($l0 + 1344) & 0xFFFFFFFF;
$l34 = ($l0 + 1216) & 0xFFFFFFFF;
$l35 = ($l0 + 2808) & 0xFFFFFFFF;
$l36 = ($l0 + 2800) & 0xFFFFFFFF;
$l37 = ($l0 + 2368) & 0xFFFFFFFF;
$l38 = ($l0 + 2344) & 0xFFFFFFFF;
$l39 = ($l0 + 2296) & 0xFFFFFFFF;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t1;
$t2 = ($l41 === 0);
if ($t2) { break 1; }
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
__storeI64($l4 + 8, $l41);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = ($t3 + (((($l41 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t4;
$l44 = $l43;
$t5 = !(($l44 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t5) { continue 4; }
if (($addr = $l42 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = $t6;
if (($addr = $l42 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l46 = $t7;
if (($addr = $l42 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t8;
do {
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t9;
$l48 = ($l47 + ((($l43 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t10 = __loadI328U((($l48 + 26) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 3; } else { break 4; }
} while (false);
$l49 = ($l47 + 24) & 0xFFFFFFFF;
$l50 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l42 = ($l49 + (__mul32((($l41 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t12 = ($l40 !== $l41);
if ($t12) { break 1; }
$l41 = $l40;
break 3;
} while (false);
do {
do {
$t13 = __loadI328U((($l42 + 2) & 0xFFFFFFFF));
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l51 = $t16;
$t17 = !(($l51 ^ \PHP_INT_MIN) < ($t15 ^ \PHP_INT_MIN));
if ($t17) { break 2; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = ($t18 + ((($l51 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l51 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t19;
if (($addr = $l51 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = (int)(($l52 < -6917529027641081856));
$t21 = ((($l53) ? (((($l52 >> 56) & 255)) & 31) : $t20) !== 4);
if ($t21) { break 1; }
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = ($l53) ? $l51 : $t22;
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 === 1819112552);
if ($t24) { break 5; }
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 === 1280136264);
if ($t26) { break 5; }
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 === 2036625250);
if ($t28) { break 4; }
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 === 1497648962);
if ($t30) { break 4; }
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l42 = ($l42 + 28) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(203952207, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F842::run($l5);
__copy($__bloodpdfEngineM, ($l5 + 9512) & 0xFFFFFFFF, $l5, 3128);
__storeI328($l5 + 12547, 0);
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
$t31 = $l50 & 1;
if ($t31) { break 1; }
__storeI64($l5 + 9504, 0);
__storeI64($l5 + 9496, 0);
__storeI64($l5 + 9488, 0);
do {
$t32 = F378::run($l6, 1248024);
$l52 = $t32;
$t33 = (($l52 & 255) !== 1);
if ($t33) { break 1; }
do {
$l52 = (($l52 >> 32) & 4294967295);
if (($addr = $l0 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t35 = (($l52 ^ \PHP_INT_MIN) < ($t34 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
F48::run(203952207, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = ($t36 + (__mul32((($l52 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t37;
if (($addr = $l51 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l52 === 0);
if ($t39) { break 2; }
if (($addr = $l0 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t41;
$t42 = !(($l51 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN));
if ($t42) { break 6; }
do {
if (($addr = $l0 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = ($t43 + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l51 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$t45 = $t44;
if ($t45) { break 1; }
if (($addr = $l51 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t49 = F1699::run($t48);
$t50 = (($t49 & 1) === 0);
if ($t50) { break 1; }
F985::run(($l5 + 9488) & 0xFFFFFFFF, $l51);
} while (false);
$l52 = (\is_int($v64 = $l52 + -1) ? $v64 : __add64($l52, -1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t51;
if (($addr = $l0 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t52;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l52 === 0);
if ($t53) { break 2; }
if (($addr = $l0 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t55;
$t56 = !(($l51 ^ \PHP_INT_MIN) < ($t54 ^ \PHP_INT_MIN));
if ($t56) { break 7; }
do {
if (($addr = $l0 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = ($t57 + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l51 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$t59 = $t58;
if ($t59) { break 1; }
if (($addr = $l51 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 !== 1);
if ($t61) { break 1; }
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t62;
if (($addr = $l53 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 !== 1);
if ($t64) { break 1; }
if (($addr = $l53 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $t65) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$t67 = ($t66 !== 10);
if ($t67) { break 1; }
$t68 = __loadI64((($l53 + 32) & 0xFFFFFFFF));
$t69 = ($t68 !== 0);
if ($t69) { break 1; }
$t70 = __loadI64((($l53 + 56) & 0xFFFFFFFF));
$t71 = ($t70 !== 0);
if ($t71) { break 1; }
F985::run(($l5 + 9488) & 0xFFFFFFFF, $l51);
} while (false);
$l52 = (\is_int($v64 = $l52 + -1) ? $v64 : __add64($l52, -1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l5 + 9496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 !== 0);
if ($t73) { break 2; }
if (($addr = $l5 + 9488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 9504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t74, 0, $t75);
} while (false);
$t76 = !(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t76) { break 2; }
break 10;
} while (false);
__storeI64($l5 + 9480, 0);
__storeI64($l5 + 9472, 0);
__storeI64($l5 + 9464, 0);
F842::run($l5);
if (($addr = $l0 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $t77;
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l55 = $t78;
if (($addr = $l0 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t79;
if (($addr = $l0 + 2800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = $t80;
__copy($__bloodpdfEngineM, ($l5 + 3128) & 0xFFFFFFFF, $l5, 3128);
$l50 = 0;
$t81 = F987::run(($l5 + 9512) & 0xFFFFFFFF, ($l5 + 3128) & 0xFFFFFFFF, ($l5 + 9488) & 0xFFFFFFFF, $l1, $l43, $l27, $l57, $l56, $l55, $l54, $l55, $l54, ($l5 + 9464) & 0xFFFFFFFF, 0, $l8);
$l42 = $t81;
F865::run(($l5 + 3128) & 0xFFFFFFFF);
if (($addr = $l5 + 9464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 9472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 9480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F323::run($t82, $t83, $t84);
if (($addr = $l5 + 9488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 9496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 9504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t85, $t86, $t87);
if (($addr = $l5 + 12320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $t88;
__storeF64($l0 + 2800, $l54);
if (($addr = $l5 + 12328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l55 = $t89;
if (($addr = $l5 + 12562) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
__storeF64($l0 + 2808, ($t90) ? ($l54 * $l55) : $l55);
$l45 = ($l42 & 1) ? $l43 : $l45;
$t91 = (($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t91) { break 8; }
} while (false);
$l41 = 0;
__storeI64($l5 + 9456, 0);
__storeI64($l5 + 9448, 0);
__storeI64($l5 + 9440, 0);
$l42 = 0;
$l52 = 0;
do {
$t92 = F378::run($l6, 1248288);
$l58 = $t92;
$t93 = (($l58 & 255) !== 1);
if ($t93) { break 1; }
$l41 = (($l58 >> 32) & 4294967295);
if (($addr = $l0 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = !(($l41 ^ \PHP_INT_MIN) < ($t94 ^ \PHP_INT_MIN));
if ($t95) { break 4; }
if (($addr = $l0 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = ($t96 + (__mul32((($l41 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = $t97;
if (($addr = $l42 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t98;
$l61 = 0;
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l42 = ($l59 + (((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t99 = ($l60 === $l41);
if ($t99) { break 2; }
if (($addr = $l0 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t101;
$t102 = !(($l51 ^ \PHP_INT_MIN) < ($t100 ^ \PHP_INT_MIN));
if ($t102) { break 8; }
if (($addr = $l0 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = ($t103 + ((($l51 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l51 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t104;
$l52 = (\is_int($v64 = $l58 + -1) ? $v64 : __add64($l58, -1));
$t105 = (($l58 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN));
if ($t105) { break 9; }
do {
do {
if (($addr = $l51) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t106;
$l49 = ($l52 & 0xFFFFFFFF);
$t107 = F1699::run(($l53 + (($l49 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t108 = (($t107 & 1) === 0);
if ($t108) { break 1; }
$t109 = ((1 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN));
if ($t109) { break 1; }
do {
$t110 = $l49;
if ($t110 === 0) { break 3; } elseif ($t110 === 1) { break 1; } else { break 3; }
} while (false);
if (($addr = $l53 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t111;
if (($addr = $l53 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = (int)(($l52 < -6917529027641081856));
$t113 = ((($l49) ? (((($l52 >> 56) & 255)) & 31) : $t112) !== 4);
if ($t113) { break 1; }
if (($addr = $l53) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t115 = __loadI32((($l49) ? $l53 : $t114));
$t116 = ($t115 !== 1819112552);
if ($t116) { break 1; }
$t117 = F1699::run($l53);
$t118 = $t117 & 1;
if ($t118) { break 2; }
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l42 = ($l42 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
if (($addr = $l51 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t119 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t119;
F985::run(($l5 + 9440) & 0xFFFFFFFF, $l51);
$l61 = ($l42 ^ 1) | $l61;
continue 2;
} while (false);
break;
}
$t120 = $l61 & 1;
if ($t120) { break 7; }
if (($addr = $l5 + 9456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t121;
if (($addr = $l5 + 9448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t122;
if (($addr = $l5 + 9440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t123;
} while (false);
F1700::run($l42, $l52, $l41);
$t124 = $l50 & 1;
if ($t124) { break 8; }
break 7;
} while (false);
F48::run(203952207, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(203952207, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l5, ($l5 + 9512) & 0xFFFFFFFF, 3128);
F135::run($l5);
__copy($__bloodpdfEngineM, ($l5 + 6312) & 0xFFFFFFFF, $l5, 3128);
__storeI64($l5 + 6288, 0);
__storeI64($l5 + 6296, 0);
__storeI64($l5 + 6304, 0);
if (($addr = $l0 + 2800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $t127;
if (($addr = $l0 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l55 = $t128;
$t129 = F987::run(($l5 + 9512) & 0xFFFFFFFF, ($l5 + 6312) & 0xFFFFFFFF, ($l5 + 9440) & 0xFFFFFFFF, $l1, $l43, $l27, $t125, $t126, $l54, $l55, $l54, $l55, ($l5 + 6288) & 0xFFFFFFFF, 0, $l8);
$l42 = $t129;
if (($addr = $l5 + 6288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 6296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 6304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F323::run($t130, $t131, $t132);
F865::run(($l5 + 6312) & 0xFFFFFFFF);
if (($addr = $l5 + 9440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 9448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 9456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1700::run($t133, $t134, $t135);
$l45 = ($l42 & 1) ? $l43 : $l45;
} while (false);
__copy($__bloodpdfEngineM, $l5, ($l5 + 9512) & 0xFFFFFFFF, 3128);
$t136 = F139::run($l3, $l5);
$l51 = $t136;
do {
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t137;
$t138 = !(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t138) { break 1; }
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t139;
do {
if (($addr = $l0 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t141 = ($t140 !== 0);
if ($t141) { break 1; }
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l41);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l42);
F527::run($l5, $l41, $l41, 407904415);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t142;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t143;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2312, $t144);
__storeI64($l0 + 2304, $l41);
__storeI32($l0 + 2300, 0);
__storeI32($l0 + 2296, $l42);
} while (false);
__storeI32((($l42 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l51);
break 3;
} while (false);
F48::run(203952207, 402);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F865::run(($l5 + 9512) & 0xFFFFFFFF);
} while (false);
$t145 = ($l46 > 127);
if ($t145) { continue 6; }
do {
if (($addr = $l0 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = ($t146 === 0);
if ($t147) { break 1; }
__storeI64($l0 + 2784, 0);
} while (false);
$l42 = ($l48 + 4) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t148;
$t149 = ($l42 === 4294967295);
if ($t149) { break 2; }
$t150 = F74::run($l7, 4, 407904415);
__storeI32($t150, $l42);
$t151 = !(($l42 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t151) { break 3; }
$l42 = ((($l47 + ((($l42 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l53 = ($l46 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t152;
$l51 = ((((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t153 = ($l41 === 0);
if ($t153) { continue 8; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t155 = __loadI32((($t154 + $l51) & 0xFFFFFFFF));
$l47 = $t155;
$t156 = F74::run($l4, 16, 407904415);
$l42 = $t156;
__storeI32($l42 + 12, $l45);
__storeI32($l42 + 8, $l53);
__storeI32($l42 + 4, $l43);
__storeI32($l42, $l47);
$l51 = ($l51 + 4294967292) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
continue 1;
}
} while (false);
F48::run(203952207, 440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l50 = 1;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 12640) & 0xFFFFFFFF;
return;
} while (false);
__storeI64($l5 + 6272, 0);
__storeI64($l5 + 6264, 0);
__storeI64($l5 + 6256, 0);
__storeI64($l5 + 6280, 4294967295);
do {
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = !(($l42 ^ \PHP_INT_MIN) < ($t157 ^ \PHP_INT_MIN));
if ($t158) { break 1; }
do {
do {
do {
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t160 = __loadI32((($t159 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
if (($addr = $l0 + 2344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t162;
if (($addr = $l0 + 2368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t164;
$t165 = F976::run($l1, $l2, $l0, $l43, $l42, $l45, $t160, 1, (($l41 === 0)) ? 1298688 : $t161, $l41, (($l52 === 0)) ? 1298688 : $t163, $l52, ($l5 + 6256) & 0xFFFFFFFF);
$l51 = $t165;
$t166 = ($l51 === 4294967295);
if ($t166) { break 1; }
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t167;
$t168 = !(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t168) { break 3; }
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t169;
do {
if (($addr = $l0 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t171 = ($t170 !== 0);
if ($t171) { break 1; }
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l41);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l42);
F527::run($l5, $l41, $l41, 407904415);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t172;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t173;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2312, $t174);
__storeI64($l0 + 2304, $l41);
__storeI32($l0 + 2300, 0);
__storeI32($l0 + 2296, $l42);
} while (false);
__storeI32((($l42 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l51);
break 2;
} while (false);
if (($addr = $l0 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t177 = F975::run($l1, $l2, $l0, $l43, $l42, $l45, 1298688, 0, ($l5 + 6256) & 0xFFFFFFFF, 1, $l36, $l35, $t175, $t176, $l3, $l39, $l34, $l33, $l32, $l31, $l30, $l29, $l28, $l27, $l26, $l25, $l38, $l37, $l24, $l23, $l22, $l21, $l20, $l19, $l18, $l17, $l16, $l15, $l14, $l13, $l12, $l11, $l10, $l9, $l8);
$l42 = $t177;
F322::run(0, 0, 0);
$l45 = ($l42 & 1) ? $l43 : $l45;
} while (false);
$t178 = ($l46 > 127);
if ($t178) { continue 4; }
$t179 = __loadI32((($l48 + 4) & 0xFFFFFFFF));
$l42 = $t179;
$t180 = ($l42 === 4294967295);
if ($t180) { continue 4; }
do {
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t182 = !(($l44 ^ \PHP_INT_MIN) < ($t181 ^ \PHP_INT_MIN));
if ($t182) { break 1; }
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t184 = __loadI32((($t183 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l49 = $t184;
do {
if (($addr = $l0 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t186 = ($t185 === 0);
if ($t186) { break 1; }
__storeI64($l0 + 2784, 0);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t187 = ($l42 === 4294967295);
if ($t187) { break 1; }
$l41 = $l42;
$t188 = !(($l41 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t188) { break 2; }
do {
$l51 = ($l47 + ((($l42 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t189 = __loadI328U((($l51 + 26) & 0xFFFFFFFF));
$t190 = ($t189 !== 1);
if ($t190) { break 1; }
$t191 = F74::run($l7, 4, 407904415);
__storeI32($t191, $l42);
break 5;
} while (false);
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t192;
$t193 = (($l41 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN));
if ($t193) { break 3; }
F48::run(203952207, 686);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l53 = ($l46 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t194;
$l51 = ((((($l41 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t195 = ($l41 === 0);
if ($t195) { continue 10; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t197 = __loadI32((($t196 + $l51) & 0xFFFFFFFF));
$l47 = $t197;
$t198 = F74::run($l4, 16, 407904415);
$l42 = $t198;
__storeI32($l42 + 12, $l45);
__storeI32($l42 + 8, $l53);
__storeI32($l42 + 4, $l43);
__storeI32($l42, $l47);
$l51 = ($l51 + 4294967292) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
continue 1;
}
} while (false);
F48::run(203952207, 680);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t199;
do {
if (($addr = $l0 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t201 = ($t200 !== 0);
if ($t201) { break 1; }
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l52);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l53);
F527::run($l5, $l52, $l52, 407904415);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t202;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t203;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2312, $t204);
__storeI64($l0 + 2304, $l41);
__storeI32($l0 + 2300, 0);
__storeI32($l0 + 2296, $l53);
} while (false);
__storeI32((($l53 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l49);
} while (false);
$t205 = __loadI32((($l51 + 8) & 0xFFFFFFFF));
$l42 = $t205;
continue 1;
}
} while (false);
F48::run(203952207, 653);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 516);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t206;
$t207 = !(($l42 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t207) { break 1; }
$t208 = !(($l44 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t208) { break 3; }
if (($addr = $l0 + 2296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t209;
$t210 = __loadI32((($l51 + (($l42 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l42 = $t210;
do {
if (($addr = $l0 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t212 = ($t211 !== 0);
if ($t212) { break 1; }
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, $l41);
__storeI32($l5 + 4, 0);
__storeI32($l5, $l51);
F527::run($l5, $l41, $l41, 407904415);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t213;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t214;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2312, $t215);
__storeI64($l0 + 2304, $l41);
__storeI32($l0 + 2300, 0);
__storeI32($l0 + 2296, $l51);
} while (false);
__storeI32((($l51 + (($l43 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
continue 2;
} while (false);
break;
}
F48::run(203952207, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(203952207, 489);
throw new \RuntimeException('wasm trap: unreachable');
}
}
