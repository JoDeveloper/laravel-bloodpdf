<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2551 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
do {
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t2;
$t3 = ($l5 !== 4);
if ($t3) { break 1; }
$t4 = $l3;
if ($t4) { break 1; }
do {
$t5 = F299::run($l1, 1248288);
$t6 = $t5 & 1;
if ($t6) { break 1; }
$t7 = F299::run($l1, 1248024);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 2; }
} while (false);
$t9 = F2541::run($l0);
$l6 = $t9;
$t10 = ($l6 === 0);
if ($t10) { break 1; }
F2552::run($l0);
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = !(($l6 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
__storeI64($l0 + 448, $l6);
break 2;
} while (false);
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
do {
do {
do {
if (($addr = $l0 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t14;
$t15 = ($l6 !== 0);
if ($t15) { break 1; }
$t16 = (($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = __loadI32((((($t18 + (((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l8 = $t19;
$t20 = !(($l8 ^ \PHP_INT_MIN) < ($t17 ^ \PHP_INT_MIN));
if ($t20) { break 3; }
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t22 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l8 = $t23;
$t24 = !(($l8 ^ \PHP_INT_MIN) < ($t21 ^ \PHP_INT_MIN));
if ($t24) { break 2; }
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t25 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t26;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($l11 < -6917529027641081856));
$t28 = ((($l12) ? (((($l11 >> 56) & 255)) & 31) : $t27) !== $l5);
if ($t28) { break 1; }
if (($addr = $l9 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t29;
do {
$t30 = ($l5 === 0);
if ($t30) { break 1; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t33 = F21::run(($l12) ? $l10 : $t31, (($l4 < -6917529027641081856)) ? $l1 : $t32, ($l5 & 0xFFFFFFFF));
$t34 = $t33;
if ($t34) { break 2; }
} while (false);
F2545::run($l0);
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t35;
$t36 = ($l4 === 0);
if ($t36) { break 4; }
$t37 = $l9 & 1;
if ($t37) { break 4; }
do {
$t38 = F383::run(1248360, $l1);
$t39 = (($t38 & 1) === 0);
if ($t39) { break 1; }
__storeI64($l0 + 496, 0);
break 5;
} while (false);
if (($addr = $l0 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ((((__mul32((($l4 & 0xFFFFFFFF)), 12)) + $t40) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l4 === 0);
if ($t41) { break 5; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
if (($addr = $l3) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t42;
$l3 = ($l3 + 4294967284) & 0xFFFFFFFF;
$t43 = ($l10 !== $l8);
if ($t43) { continue 1; }
break;
}
__storeI64($l0 + 496, $l4);
break 4;
} while (false);
F670::run($l2, $l1);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t44;
__storeI64($l2 + 88, $l13);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t45;
__storeI64($l2 + 80, $l14);
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 76, $t46);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t47;
__storeI32($l2 + 72, $l12);
do {
do {
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t48;
$t49 = ($l5 === 0);
if ($t49) { break 1; }
do {
$t50 = ($l3 === 0);
if ($t50) { break 1; }
if (($addr = $l0 + 548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 === 0);
if ($t52) { break 2; }
} while (false);
$l4 = 0;
do {
$t53 = F383::run(1248360, ($l2 + 72) & 0xFFFFFFFF);
$t54 = $t53 & 1;
if ($t54) { break 1; }
$t55 = F383::run(1247904, ($l2 + 72) & 0xFFFFFFFF);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 2; }
$l8 = (int)(($l13 < -6917529027641081856));
$l11 = ($l8) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l15 = ($l11 & 0xFFFFFFFF);
$l4 = (\is_int($v64 = 1 - $l5) ? $v64 : __sub64(1, $l5));
$l16 = ($l8) ? (($l2 + 72) & 0xFFFFFFFF) : $l12;
if (($addr = $l0 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ((((__mul32((($l5 & 0xFFFFFFFF)), 12)) + $t57) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t58;
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t59;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = ($l4 === 1);
if ($t60) { break 3; }
if (($addr = $l8) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t61;
$t62 = !(($l10 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t62) { break 4; }
do {
do {
$l10 = ($l17 + ((($l10 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t63;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l5 < -6917529027641081856));
$t65 = ((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t64) !== $l11);
if ($t65) { break 1; }
$t66 = ($l11 === 0);
if ($t66) { break 2; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t68 = F21::run(($l9) ? $l10 : $t67, $l16, $l15);
$t69 = ($t68 === 0);
if ($t69) { break 2; }
} while (false);
$l8 = ($l8 + 4294967284) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 2;
} while (false);
break;
}
$l4 = (\is_int($v64 = 0 - $l4) ? $v64 : __sub64(0, $l4));
} while (false);
__storeI64($l0 + 496, $l4);
} while (false);
do {
$t70 = F383::run(1248408, ($l2 + 72) & 0xFFFFFFFF);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 1; }
$t72 = $l3;
if ($t72) { break 1; }
$t73 = ($l13 < 1);
if ($t73) { break 5; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
$l3 = (int)(($l13 < -6917529027641081856));
$l14 = ($l3) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l19 = ($l14 & 0xFFFFFFFF);
$l15 = ($l3) ? (($l2 + 72) & 0xFFFFFFFF) : $l12;
if (($addr = $l0 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ((((((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t74) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t75;
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t76;
$l18 = (\is_int($v64 = $l14 + -4) ? $v64 : __add64($l14, -4));
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t77 = ($l4 > 0);
if ($t77) { break 1; }
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ((((((($l7 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $t78) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t79;
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t80;
$l20 = (\is_int($v64 = $l14 + -4) ? $v64 : __add64($l14, -4));
$l5 = $l7;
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
$l4 = $l5;
$t81 = ($l4 < 2);
if ($t81) { break 1; }
$l5 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t82 = !(($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t82) { break 5; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t83;
$t84 = !(($l3 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t84) { break 6; }
$l10 = ($l16 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l10 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t85;
$t86 = !(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t86) { break 7; }
$l3 = ($l12 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t88;
$l9 = (int)(($l6 < -6917529027641081856));
$l17 = ($l9) ? $l3 : $t87;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l9) ? (((($l6 >> 56) & 255)) & 31) : $t89;
if (($addr = $l10 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$t91 = (($t90 & 1) === 0);
if ($t91) { break 2; }
__storeI64($l2 + 40, -5764607523034234880);
__storeI64($l2 + 32, $l6);
__storeI32($l2 + 28, 0);
__storeI32($l2 + 24, $l17);
$t92 = F299::run(($l2 + 24) & 0xFFFFFFFF, $l1);
$t93 = $t92 & 1;
if ($t93) { break 3; }
break 8;
} while (false);
$t94 = ($l13 < 1);
if ($t94) { break 14; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 14;
} while (false);
$t95 = ($l6 !== $l14);
if ($t95) { break 2; }
$t96 = ($l14 === 0);
if ($t96) { break 1; }
$t97 = F21::run($l17, $l15, $l19);
$t98 = $t97;
if ($t98) { break 2; }
} while (false);
do {
$t99 = ($l13 < 1);
if ($t99) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
F2552::run($l0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t101 = ($t100 < $l4);
if ($t101) { break 13; }
F2545::run($l0);
continue 1;
}
} while (false);
$t102 = ($l6 !== 5);
if ($t102) { break 4; }
$t103 = F21::run($l17, 1058726, 5);
$t104 = $t103;
if ($t104) { break 4; }
do {
$t105 = ((1 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t105) { break 1; }
do {
do {
$t106 = ($l20 & 0xFFFFFFFF);
if ($t106 === 0) { break 1; } elseif ($t106 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 === 2036625250);
if ($t108) { break 6; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t110 = ($t109 !== 1819112552);
if ($t110) { break 2; }
break 6;
} while (false);
$t111 = F21::run($l15, 1058726, 5);
$t112 = ($t111 === 0);
if ($t112) { break 5; }
} while (false);
$t113 = ($l13 < 1);
if ($t113) { break 11; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 11;
} while (false);
F48::run(775049434, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 330);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
$t114 = ($l6 === 0);
if ($t114) { break 1; }
if (($addr = $l8) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t115;
$t116 = !(($l3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t116) { break 2; }
$l3 = ($l12 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t118;
$l10 = (int)(($l5 < -6917529027641081856));
$l9 = ($l10) ? $l3 : $t117;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l10) ? (((($l5 >> 56) & 255)) & 31) : $t119;
do {
do {
do {
$t120 = __loadI328U((($l8 + 2) & 0xFFFFFFFF));
$t121 = (($t120 & 1) === 0);
if ($t121) { break 1; }
__storeI64($l2 + 64, -5764607523034234880);
__storeI64($l2 + 56, $l5);
__storeI32($l2 + 52, 0);
__storeI32($l2 + 48, $l9);
$t122 = F299::run(($l2 + 48) & 0xFFFFFFFF, $l1);
$t123 = $t122 & 1;
if ($t123) { break 2; }
break 6;
} while (false);
$t124 = ($l5 !== $l14);
if ($t124) { break 2; }
$t125 = ($l14 === 0);
if ($t125) { break 1; }
$t126 = F21::run($l9, $l15, $l19);
$t127 = $t126;
if ($t127) { break 2; }
} while (false);
do {
$t128 = ($l13 < 1);
if ($t128) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t129 = ($l6 < $l4);
if ($t129) { break 10; }
F2549::run($l0);
if (($addr = $l0 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t130;
continue 1;
}
} while (false);
$t131 = ($l5 !== 5);
if ($t131) { break 3; }
$t132 = F21::run($l9, 1058726, 5);
$t133 = $t132;
if ($t133) { break 3; }
do {
$t134 = ((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t134) { break 1; }
do {
do {
$t135 = ($l18 & 0xFFFFFFFF);
if ($t135 === 0) { break 1; } elseif ($t135 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t137 = ($t136 === 2036625250);
if ($t137) { break 5; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t139 = ($t138 !== 1819112552);
if ($t139) { break 2; }
break 5;
} while (false);
$t140 = F21::run($l15, 1058726, 5);
$t141 = ($t140 === 0);
if ($t141) { break 4; }
} while (false);
$t142 = ($l13 < 1);
if ($t142) { break 8; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 8;
} while (false);
F48::run(775049434, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l8 = ($l8 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(775049434, 183);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(775049434, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
}
}
