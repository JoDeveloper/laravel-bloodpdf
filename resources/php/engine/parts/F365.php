<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F365 {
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
$l21 = 0;
$l22 = 0;
$l2 = ($__bloodpdfEngineG0 - 1952) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__copy($__bloodpdfEngineM, ($l2 + 464) & 0xFFFFFFFF, 1224600, 464);
F1758::run(($l2 + 464) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l2, ($l2 + 464) & 0xFFFFFFFF, 464);
F1758::run($l2);
F1759::run(($l2 + 464) & 0xFFFFFFFF);
if (($addr = $l2 + 462) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t0;
if (($addr = $l2 + 461) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t1;
if (($addr = $l2 + 460) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t2;
if (($addr = $l2 + 459) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t3;
if (($addr = $l2 + 458) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t4;
if (($addr = $l2 + 457) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t5;
if (($addr = $l2 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t6;
if (($addr = $l2 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1368, $t7);
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1376, $t8);
if (($addr = $l2 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1384, $t9);
if (($addr = $l2 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1360, $t10);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1352, $t11);
if (($addr = $l2 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1344, $t12);
__copy($__bloodpdfEngineM, ($l2 + 1216) & 0xFFFFFFFF, $l2, 128);
__copy($__bloodpdfEngineM, ($l2 + 1088) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l2 + 960) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF, 128);
__storeI328($l2 + 935, $l9 & 1);
__storeI328($l2 + 934, $l8 & 1);
__storeI328($l2 + 933, $l7 & 1);
__storeI328($l2 + 932, $l6 & 1);
__storeI328($l2 + 931, $l5 & 1);
__storeI328($l2 + 930, $l4 & 1);
if (($addr = $l2 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 952, $t13);
if (($addr = $l2 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 944, $t14);
if (($addr = $l2 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 936, $t15);
$l10 = $l3 & 1;
$l11 = ((($l2 + 1864) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = ((($l2 + 1464) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF;
$l13 = ((($l2 + 1464) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t16;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l15 === $l14);
if ($t17) { break 2; }
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t18 + (__mul32((($l15 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l16 = ($l9 + 80) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 === 0);
if ($t20) { break 1; }
__storeI328($l2 + 931, 0);
$l10 = 1;
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l17 = ($l9 + 72) & 0xFFFFFFFF;
F1760::run(($l2 + 1864) & 0xFFFFFFFF, $l9);
if (($addr = $l2 + 1864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$t22 = ($t21 === 0);
if ($t22) { continue 1; }
if (($addr = $l2 + 1872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t23;
if (($addr = $l2 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t24;
F1761::run($l11, ($l2 + 935) & 0xFFFFFFFF, ($l2 + 934) & 0xFFFFFFFF, ($l2 + 933) & 0xFFFFFFFF, ($l2 + 932) & 0xFFFFFFFF, ($l2 + 931) & 0xFFFFFFFF, ($l2 + 930) & 0xFFFFFFFF);
do {
$l19 = (\is_int($v64 = $l18 + -1) ? $v64 : __add64($l18, -1));
$t25 = (($l18 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
if (($addr = $l2 + 1376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t26;
__copy($__bloodpdfEngineM, ($l2 + 1608) & 0xFFFFFFFF, ($l3 + (((($l19 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 128);
F1762::run(($l2 + 1608) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 1736) & 0xFFFFFFFF, ($l2 + 1608) & 0xFFFFFFFF, 128);
$l8 = ($l9 + 24) & 0xFFFFFFFF;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t27;
$l5 = 0;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __mul32((($l19 & 0xFFFFFFFF)), 56);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = $l19;
$t28 = ($l21 === $l22);
if ($t28) { break 2; }
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t29;
$l3 = ($l6 + $l4) & 0xFFFFFFFF;
$t30 = F66::run($l3, 1240648);
$l5 = $t30 | $l5;
do {
do {
$t31 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l19 = $t31;
$t32 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l19 < -6917529027641081856));
$l19 = ($l7) ? (((($l19 >> 56) & 255)) & 31) : $t32;
$t33 = ($l19 === 9);
if ($t33) { break 1; }
$t34 = ($l19 !== 14);
if ($t34) { break 2; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t36 = F21::run(($l7) ? $l3 : $t35, 1057886, 14);
$t37 = ($t36 === 0);
if ($t37) { break 5; }
break 2;
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t39 = F21::run(($l7) ? $l3 : $t38, 1053672, 9);
$t40 = ($t39 === 0);
if ($t40) { break 4; }
} while (false);
$l19 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$l4 = ($l4 + 56) & 0xFFFFFFFF;
$t41 = F341::run(((($l6 + $l4) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, 1224480);
$t42 = $t41 & 1;
if ($t42) { break 3; }
continue 1;
}
} while (false);
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t43;
$l19 = 0;
$l3 = 4294967240;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t44 = ($l22 !== $l19);
if ($t44) { break 1; }
$l19 = $l22;
break 3;
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3 + 56) & 0xFFFFFFFF;
$t46 = F299::run(($t45 + $l3) & 0xFFFFFFFF, 1247856);
$t47 = (($t46 & 1) === 0);
if ($t47) { continue 1; }
break;
}
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : __add64($l19, -1));
} while (false);
$l4 = (int)((($l19 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)));
do {
do {
do {
$t48 = ($l18 !== 1);
if ($t48) { break 1; }
if (($addr = $l2 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
if (($addr = $l2 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 === 0);
if ($t52) { break 2; }
} while (false);
$l3 = 0;
if (($addr = $l2 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t53;
break 2;
} while (false);
$l3 = 0;
if (($addr = $l2 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t54;
do {
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 === 0);
if ($t56) { break 1; }
$l19 = $l22;
break 2;
} while (false);
$l19 = 1;
$t57 = ((1 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
do {
do {
do {
$t58 = ($l22 & 0xFFFFFFFF);
if ($t58 === 0) { break 1; } elseif ($t58 === 1) { break 2; } else { break 1; }
} while (false);
$l19 = 0;
if (($addr = $l2 + 1792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t59;
$t60 = (((int)(($l22 === 0))) === 0);
if ($t60) { break 2; }
$l3 = 1;
break 3;
} while (false);
if (($addr = $l2 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t61;
if (($addr = $l2 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = (((($l22 < -6917529027641081856)) ? (((($l22 >> 56) & 255)) & 31) : $t62) !== 0);
if ($t63) { break 2; }
if (($addr = $l2 + 1792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($t64 === 0));
break 2;
} while (false);
if (($addr = $l2 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t65;
if (($addr = $l2 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = ((int)((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t66) === 0))) & ((int)(($l22 === 1)));
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 1464) & 0xFFFFFFFF, $l11, 80);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t67);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t68);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t69);
F680::run($l13);
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12, $t70);
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 8, $t71);
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 16, $t72);
if (($addr = $l9 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t73;
F681::run($l12);
__storeI328($l2 + 1603, $l3);
__storeI328($l2 + 1602, $l4);
__storeI328($l2 + 1601, $l5 & 1);
__storeI328($l2 + 1600, 0);
__storeI64($l2 + 1592, $l22);
$t74 = F74::run(($l2 + 1368) & 0xFFFFFFFF, 144, 2296586169);
__copy($__bloodpdfEngineM, $t74, ($l2 + 1464) & 0xFFFFFFFF, 144);
do {
$t75 = ($l19 === 0);
if ($t75) { break 1; }
if (($addr = $l2 + 1760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t76;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1440, $t77);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1448, $t78);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t79;
__storeI64($l2 + 1456, $l19);
do {
do {
$t80 = ($l19 > 0);
if ($t80) { break 1; }
$t81 = ($l19 !== -5764607523034234880);
if ($t81) { break 2; }
} while (false);
F73::run(($l2 + 1440) & 0xFFFFFFFF);
if (($addr = $l2 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t82;
} while (false);
F1763::run(($l2 + 1736) & 0xFFFFFFFF);
if (($addr = $l2 + 1440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1444) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1764::run(($l2 + 1216) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t83, $t84, $t85, $l19, $l20);
continue 5;
} while (false);
do {
if (($addr = $l2 + 1792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 === 0);
if ($t87) { break 1; }
if (($addr = $l2 + 1784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t88;
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1416, $t89);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1424, $t90);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t91;
__storeI64($l2 + 1432, $l19);
do {
do {
$t92 = ($l19 > 0);
if ($t92) { break 1; }
$t93 = ($l19 !== -5764607523034234880);
if ($t93) { break 2; }
} while (false);
F73::run(($l2 + 1416) & 0xFFFFFFFF);
if (($addr = $l2 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t94;
} while (false);
F1763::run(($l2 + 1736) & 0xFFFFFFFF);
if (($addr = $l2 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1420) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1764::run(($l2 + 1088) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t95, $t96, $t97, $l19, $l20);
continue 5;
} while (false);
do {
if (($addr = $l2 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t98;
if (($addr = $l2 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t100 = (((($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $t99) === 0);
if ($t100) { break 1; }
if (($addr = $l2 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t101;
__storeI64($l2 + 1408, $l19);
if (($addr = $l2 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1400, $t102);
if (($addr = $l2 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1392, $t103);
do {
do {
$t104 = ($l19 > 0);
if ($t104) { break 1; }
$t105 = ($l19 !== -5764607523034234880);
if ($t105) { break 2; }
} while (false);
F73::run(($l2 + 1392) & 0xFFFFFFFF);
if (($addr = $l2 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t106;
} while (false);
F1763::run(($l2 + 1736) & 0xFFFFFFFF);
if (($addr = $l2 + 1392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1396) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1764::run(($l2 + 960) & 0xFFFFFFFF, ($l2 + 1344) & 0xFFFFFFFF, $t107, $t108, $t109, $l19, $l20);
continue 5;
} while (false);
F1763::run(($l2 + 1736) & 0xFFFFFFFF);
$t110 = F74::run(($l2 + 936) & 0xFFFFFFFF, 4, 2296586169);
__storeI32($t110, $l20);
continue 4;
} while (false);
$l19 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$l10 = 1;
continue 1;
}
} while (false);
break;
}
F45::run(1148293084, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 400, $t111);
if (($addr = $l2 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 392, $t112);
if (($addr = $l2 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 384, $t113);
if (($addr = $l2 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 408, $t114);
if (($addr = $l2 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 416, $t115);
if (($addr = $l2 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 424, $t116);
__copy($__bloodpdfEngineM, $l0, ($l2 + 1216) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 128) & 0xFFFFFFFF, ($l2 + 1088) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l0 + 256) & 0xFFFFFFFF, ($l2 + 960) & 0xFFFFFFFF, 128);
__storeI328($l0 + 462, $l10);
if (($addr = $l2 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 448, $t117);
if (($addr = $l2 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 440, $t118);
if (($addr = $l2 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 432, $t119);
if (($addr = $l2 + 930) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t120 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 461, $t120);
if (($addr = $l2 + 931) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 460, $t121);
if (($addr = $l2 + 932) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t122 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 459, $t122);
if (($addr = $l2 + 933) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t123 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 458, $t123);
if (($addr = $l2 + 934) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t124 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 457, $t124);
if (($addr = $l2 + 935) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t125 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 456, $t125);
$__bloodpdfEngineG0 = ($l2 + 1952) & 0xFFFFFFFF;
}
}
