<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F249 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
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
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 15904) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__fill($__bloodpdfEngineM, ($l7 + 104) & 0xFFFFFFFF, 0, 344);
__storeI64($l7 + 96, 0);
__storeI64($l7 + 88, 0);
__storeI64($l7 + 72, 0);
__storeI64($l7 + 80, 0);
__storeI64($l7 + 56, 0);
__storeI64($l7 + 64, 0);
__storeI64($l7 + 40, 0);
__storeI64($l7 + 48, 0);
__storeI64($l7 + 24, 0);
__storeI64($l7 + 31, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7 + 15, 0);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
do {
do {
if (($addr = $l2 + 276) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
break 2;
} while (false);
$l8 = (($l8 <= (0.0))) ? (0.0) : (\ceil(($l8 + (-1.0E-6))));
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
$l9 = (($l9 <= (0.0))) ? (0.0) : (\ceil(($l9 + (-1.0E-6))));
} while (false);
if (($addr = $l2 + 275) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t5;
if (($addr = $l2 + 274) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t6;
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t7;
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
if (($addr = $l2 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t9;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t10;
__fill($__bloodpdfEngineM, ($l7 + 1088) & 0xFFFFFFFF, 0, 320);
__storeI328($l7 + 1480, 0);
__fill($__bloodpdfEngineM, ((($l7 + 1480) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF, 0, 63);
__storeI64($l7 + 1871, 0);
__storeI64($l7 + 1864, 0);
__storeI64($l7 + 1880, 0);
__storeI64($l7 + 1887, 0);
__storeI64($l7 + 1896, 0);
__storeI64($l7 + 1903, 0);
__storeI32($l7 + 2033, 0);
__storeI328($l7 + 2032, 0);
__storeF64($l7 + 1984, (($l15 <= (0.0))) ? (0.0) : (\floor(($l15 + (1.0E-6)))));
__storeF64($l7 + 1976, (($l14 <= (0.0))) ? (0.0) : (\floor(($l14 + (1.0E-6)))));
__storeF64($l7 + 1968, (($l13 <= (0.0))) ? (0.0) : (\floor(($l13 + (1.0E-6)))));
__storeF64($l7 + 1960, (($l12 <= (0.0))) ? (0.0) : (\floor(($l12 + (1.0E-6)))));
__storeF64($l7 + 1952, ($l11) ? $l8 : $l9);
__storeF64($l7 + 1944, ($l11) ? $l9 : $l8);
__storeI64($l7 + 1992, 4622945017495814144);
__storeI64($l7 + 1912, 0);
__storeI64($l7 + 1920, 0);
__storeI64($l7 + 1928, 0);
__storeI64($l7 + 1936, 0);
__storeI64($l7 + 2024, 0);
__storeI64($l7 + 2016, 0);
__storeI64($l7 + 2008, 0);
__storeI64($l7 + 2000, 0);
__storeI32($l7 + 2037, 0);
__storeI32($l7 + 2040, 0);
__storeI328($l7 + 1376, 0);
__storeI328($l7 + 1312, 0);
__storeI328($l7 + 1248, 0);
__storeI328($l7 + 1184, 0);
__storeI328($l7 + 1120, 0);
$l16 = ((($l7 + 1088) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l16, 0, 72);
__storeI328($l7 + 1087, 2);
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t12;
$l2 = (($l17 === 0)) ? 1298688 : $t11;
$l18 = (int)((($l3 & 1) === 0));
$l19 = (int)(($l3 === 0));
F1677::run(($l7 + 1480) & 0xFFFFFFFF, ($l7 + 1088) & 0xFFFFFFFF, ($l7 + 1087) & 0xFFFFFFFF, $l2, $l17, 1244976, $l3, $l6, $l18, $l19, $l5, $l10);
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t13;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = (((($l20 < -6917529027641081856)) ? (((($l20 >> 56) & 255)) & 31) : $t14) === 0);
if ($t15) { break 1; }
F1677::run(($l7 + 1480) & 0xFFFFFFFF, ($l7 + 1088) & 0xFFFFFFFF, ($l7 + 1087) & 0xFFFFFFFF, $l2, $l17, $l4, $l3, $l6, $l18, $l19, $l5, $l10);
} while (false);
do {
do {
do {
if (($addr = $l7 + 1087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t16;
$t17 = ($l2 !== 2);
if ($t17) { break 1; }
$t18 = ($l11 === 0);
if ($t18) { break 1; }
if (($addr = $l7 + 2042) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 1; }
__storeI328($l7 + 1087, 1);
$l2 = 1;
break 2;
} while (false);
$t21 = ($l2 === 2);
if ($t21) { break 2; }
} while (false);
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t22;
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t23;
$t24 = ($l8 == $l9);
if ($t24) { break 1; }
$t25 = ((($l2 ^ ((int)(($l8 > $l9)))) & 1) === 0);
if ($t25) { break 1; }
__storeF64($l7 + 1952, $l8);
__storeF64($l7 + 1944, $l9);
} while (false);
$l6 = ((($l7 + 1088) & 0xFFFFFFFF) + 368) & 0xFFFFFFFF;
$l5 = ($l7 + 1432) & 0xFFFFFFFF;
do {
do {
if (($addr = $l7 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t26;
$t27 = ($l17 === 0);
if ($t27) { break 1; }
$l2 = ($l7 + 1008) & 0xFFFFFFFF;
__storeI64($l2 + 7, 0);
__storeI64($l2, 0);
$l2 = ($l7 + 1024) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 7, 0);
$l2 = ($l7 + 1040) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 7, 0);
$l2 = ($l7 + 1056) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 7, 0);
$l2 = ($l7 + 792) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
$l2 = ($l7 + 816) & 0xFFFFFFFF;
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeI328($l7 + 784, 1);
__storeI64($l7 + 768, 0);
__storeI64($l7 + 776, 0);
__storeI328($l7 + 808, 1);
__storeI328($l7 + 832, 1);
$l2 = ((($l7 + 768) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
$l2 = ($l7 + 864) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
$l2 = ($l7 + 888) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
$l2 = ($l7 + 912) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
$l2 = ($l7 + 936) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
$l2 = ($l7 + 960) & 0xFFFFFFFF;
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
__storeI328($l7 + 856, 1);
__storeI328($l7 + 880, 1);
__storeI328($l7 + 904, 1);
__storeI328($l7 + 928, 1);
__storeI328($l7 + 952, 1);
__storeI328($l7 + 976, 4);
$l10 = ($l7 + 984) & 0xFFFFFFFF;
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
__storeI32($l7 + 1072, 0);
__storeI328($l7 + 1076, 1);
if (($addr = $l7 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t28;
if (($addr = $l7 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t29;
if (($addr = $l7 + 1408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t30;
if (($addr = $l7 + 1432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t31;
$l2 = $l18;
if (($addr = $l7 + 1456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t32;
$l3 = $l19;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t33 = ($l17 === 0);
if ($t33) { break 1; }
$t34 = __loadI6432U($l2);
$l23 = $t34;
$l24 = (\is_int($v64 = $l22 + $l23) ? $v64 : __add64($l22, $l23));
$t35 = !(($l21 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t35) { break 2; }
F48::run(1691416839, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l7 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 === 0);
if ($t37) { break 1; }
F85::run($l18);
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
do {
if (($addr = $l7 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 === 0);
if ($t39) { break 1; }
F85::run($l19);
} while (false);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t40;
__storeI64($l16, 0);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t41;
__storeI64($l16 + 8, 0);
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t42;
__storeI64($l16 + 16, 0);
__storeI64($l7 + 12792, $l22);
__storeI64($l7 + 12784, $l20);
__storeI64($l7 + 12776, $l17);
if (($addr = $l7 + 984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F251::run($t43, $t44, $t45);
if (($addr = $l7 + 12792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t46);
if (($addr = $l7 + 12784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t47);
if (($addr = $l7 + 12776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t48);
__copy($__bloodpdfEngineM, ($l7 + 456) & 0xFFFFFFFF, ($l7 + 768) & 0xFFFFFFFF, 312);
do {
if (($addr = $l7 + 1480) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = ($t49 !== 1);
if ($t50) { break 1; }
F1678::run(($l7 + 1480) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 1480, 1);
__copy($__bloodpdfEngineM, (($l7 + 1480) & 0xFFFFFFFF) | 1, ($l7 + 449) & 0xFFFFFFFF, 319);
break 4;
} while (false);
do {
do {
$t51 = (((int)(($l21 === 0))) === 0);
if ($t51) { break 1; }
$l11 = 1298688;
break 2;
} while (false);
$l11 = ($l4 + (__mul32((($l22 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
} while (false);
do {
$t52 = ($l20 === 0);
if ($t52) { break 1; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1679::run(($l7 + 768) & 0xFFFFFFFF, $l11, $l23, $t53, $t54, $t55);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l20 = (\is_int($v64 = $l20 + -1) ? $v64 : __add64($l20, -1));
$l22 = $l24;
continue 2;
} while (false);
break;
}
F48::run(1691416839, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l7 + 1408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F251::run($t56, $t57, $t58);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
do {
if (($addr = $l7 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 === 0);
if ($t60) { break 1; }
$t61 = __loadI6432U($l7 + 1432);
F85::run($t61);
} while (false);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
do {
if (($addr = $l7 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = ($t62 === 0);
if ($t63) { break 1; }
$t64 = __loadI6432U($l7 + 1456);
F85::run($t64);
} while (false);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
} while (false);
do {
if (($addr = $l7 + 1088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = ($t65 !== 1);
if ($t66) { break 1; }
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t68 = F252::run(($l7 + 1096) & 0xFFFFFFFF, $t67);
__storeF64($l7 + 1960, $t68);
} while (false);
do {
if (($addr = $l7 + 1120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$t70 = ($t69 !== 1);
if ($t70) { break 1; }
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t72 = F252::run(($l7 + 1128) & 0xFFFFFFFF, $t71);
__storeF64($l7 + 1968, $t72);
} while (false);
do {
if (($addr = $l7 + 1152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$t74 = ($t73 !== 1);
if ($t74) { break 1; }
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t76 = F252::run(($l7 + 1160) & 0xFFFFFFFF, $t75);
__storeF64($l7 + 1976, $t76);
} while (false);
do {
if (($addr = $l7 + 1184) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$t78 = ($t77 !== 1);
if ($t78) { break 1; }
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t80 = F252::run(($l7 + 1192) & 0xFFFFFFFF, $t79);
__storeF64($l7 + 1984, $t80);
} while (false);
do {
if (($addr = $l7 + 1216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$t82 = ($t81 !== 1);
if ($t82) { break 1; }
$l8 = 0.0;
do {
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t84 = F252::run(($l7 + 1224) & 0xFFFFFFFF, $t83);
$l9 = $t84;
$t85 = (((int)(($l9 >= (0.0)))) === 0);
if ($t85) { break 1; }
$l8 = $l9;
$t86 = ($l9 != (0.0));
if ($t86) { break 1; }
$l8 = 0.0;
} while (false);
__storeF64($l7 + 2000, $l8);
} while (false);
do {
if (($addr = $l7 + 1248) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t87 = \ord($__bloodpdfEngineM[$addr]);
$t88 = ($t87 !== 1);
if ($t88) { break 1; }
$l8 = 0.0;
do {
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t90 = F252::run(($l7 + 1256) & 0xFFFFFFFF, $t89);
$l9 = $t90;
$t91 = (((int)(($l9 >= (0.0)))) === 0);
if ($t91) { break 1; }
$l8 = $l9;
$t92 = ($l9 != (0.0));
if ($t92) { break 1; }
$l8 = 0.0;
} while (false);
__storeF64($l7 + 2008, $l8);
} while (false);
do {
if (($addr = $l7 + 1280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t93 = \ord($__bloodpdfEngineM[$addr]);
$t94 = ($t93 !== 1);
if ($t94) { break 1; }
$l8 = 0.0;
do {
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t96 = F252::run(($l7 + 1288) & 0xFFFFFFFF, $t95);
$l9 = $t96;
$t97 = (((int)(($l9 >= (0.0)))) === 0);
if ($t97) { break 1; }
$l8 = $l9;
$t98 = ($l9 != (0.0));
if ($t98) { break 1; }
$l8 = 0.0;
} while (false);
__storeF64($l7 + 2016, $l8);
} while (false);
do {
if (($addr = $l7 + 1312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = ($t99 !== 1);
if ($t100) { break 1; }
$l8 = 0.0;
do {
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t102 = F252::run(($l7 + 1320) & 0xFFFFFFFF, $t101);
$l9 = $t102;
$t103 = (((int)(($l9 >= (0.0)))) === 0);
if ($t103) { break 1; }
$l8 = $l9;
$t104 = ($l9 != (0.0));
if ($t104) { break 1; }
$l8 = 0.0;
} while (false);
__storeF64($l7 + 2024, $l8);
} while (false);
do {
if (($addr = $l7 + 1344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
$t106 = ($t105 !== 1);
if ($t106) { break 1; }
$l8 = 0.0;
do {
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t108 = F252::run(($l7 + 1352) & 0xFFFFFFFF, $t107);
$l9 = $t108;
$t109 = (((int)(($l9 >= (0.0)))) === 0);
if ($t109) { break 1; }
$l8 = $l9;
$t110 = ($l9 != (0.0));
if ($t110) { break 1; }
$l8 = 0.0;
} while (false);
__storeF64($l7 + 1920, $l8);
__storeI64($l7 + 1912, 1);
} while (false);
do {
if (($addr = $l7 + 1376) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
$t112 = ($t111 !== 1);
if ($t112) { break 1; }
$l8 = 0.0;
do {
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t114 = F252::run(($l7 + 1384) & 0xFFFFFFFF, $t113);
$l9 = $t114;
$t115 = (((int)(($l9 >= (0.0)))) === 0);
if ($t115) { break 1; }
$l8 = $l9;
$t116 = ($l9 != (0.0));
if ($t116) { break 1; }
$l8 = 0.0;
} while (false);
__storeF64($l7 + 1936, $l8);
__storeI64($l7 + 1928, 1);
} while (false);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l7 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = ($t117 === 0);
if ($t118) { break 1; }
do {
do {
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t120 = ($t119 === 0);
if ($t120) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l7 + 2656) & 0xFFFFFFFF, $t121, 3128);
F135::run(($l7 + 2656) & 0xFFFFFFFF);
break 2;
} while (false);
F842::run(($l7 + 12776) & 0xFFFFFFFF);
if (($addr = $l7 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 15584, $t122);
__copy($__bloodpdfEngineM, ($l7 + 2656) & 0xFFFFFFFF, ($l7 + 12776) & 0xFFFFFFFF, 3128);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 9648) & 0xFFFFFFFF, ($l7 + 2656) & 0xFFFFFFFF, 3128);
F983::run(($l7 + 6520) & 0xFFFFFFFF, ($l7 + 9648) & 0xFFFFFFFF);
__storeI64($l7 + 6464, 0);
__storeI64($l7 + 6456, 4618441417868443648);
__storeI64($l7 + 6472, 0);
__storeI64($l7 + 6496, 0);
__storeI64($l7 + 6488, 4624971637328130867);
__storeI64($l7 + 6480, 4624971637328130867);
__storeI64($l7 + 6504, 0);
__storeI328($l7 + 6512, 0);
__storeI64($l7 + 6392, 0);
__storeI64($l7 + 6400, 0);
__storeI64($l7 + 6408, 0);
if (($addr = $l7 + 12456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t123;
__storeF64($l7 + 6448, $l12);
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t124;
__storeF64($l7 + 6440, $l8);
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t125;
__storeF64($l7 + 6432, $l9);
__storeF64($l7 + 6424, $l12);
__storeF64($l7 + 6416, $l12);
if (($addr = $l7 + 1824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t127;
F1651::run(($l7 + 6520) & 0xFFFFFFFF, ($l7 + 9648) & 0xFFFFFFFF, (($l17 === 0)) ? 1298688 : $t126, $l17, ($l7 + 6416) & 0xFFFFFFFF, ($l7 + 6392) & 0xFFFFFFFF);
if (($addr = $l7 + 6392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 6400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 6408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F382::run($t128, $t129, $t130);
$l25 = ((($l7 + 2048) & 0xFFFFFFFF) + 320) & 0xFFFFFFFF;
if (($addr = $l7 + 1804) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t131;
if (($addr = $l7 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t132;
if (($addr = $l7 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t133;
$l29 = $l28;
$l24 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = ($l24 === $l28);
if ($t134) { break 2; }
$t135 = !(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t135) { break 4; }
if (($addr = $l7 + 1800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t136;
$l19 = __mul32((($l24 & 0xFFFFFFFF)), 608);
$t137 = __loadI328U((((($l2 + $l19) & 0xFFFFFFFF) + 594) & 0xFFFFFFFF));
$l3 = $t137;
do {
$t138 = ($l27 !== 0);
if ($t138) { break 1; }
__storeI64($l7 + 2064, 0);
__storeI64($l7 + 2056, $l29);
$l26 = 0;
__storeI32($l7 + 2052, 0);
__storeI32($l7 + 2048, $l2);
F377::run(($l7 + 2048) & 0xFFFFFFFF, $l29, $l29, 3879617757);
if (($addr = $l7 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1808, $t139);
if (($addr = $l7 + 2048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t140;
__storeI32($l7 + 1800, $l2);
if (($addr = $l7 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t141;
} while (false);
$l30 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$l2 = ($l2 + $l19) & 0xFFFFFFFF;
$l11 = ($l2 + 248) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t142;
$l21 = 0;
__storeI64($l11, 0);
$l11 = ($l2 + 256) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t143;
__storeI64($l11, 0);
$l2 = ($l2 + 264) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t144;
__storeI64($l2, 0);
__storeI64($l7 + 6384, $l22);
__storeI64($l7 + 6376, $l20);
__storeI64($l7 + 6368, $l17);
if (($addr = $l7 + 12456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1650::run(($l7 + 2048) & 0xFFFFFFFF, $l3, ($l7 + 6368) & 0xFFFFFFFF, ($l7 + 6520) & 0xFFFFFFFF, $t145, $l9, $l8);
__copy($__bloodpdfEngineM, ($l7 + 6072) & 0xFFFFFFFF, ($l7 + 2048) & 0xFFFFFFFF, 296);
if (($addr = $l7 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t146;
if (($addr = $l7 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t147;
if (($addr = $l7 + 2348) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t148;
if (($addr = $l7 + 2344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t149;
__copy($__bloodpdfEngineM, ($l7 + 5784) & 0xFFFFFFFF, $l25, 288);
if (($addr = $l7 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t150;
if (($addr = $l7 + 1800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t151;
$l16 = ($l33 + $l19) & 0xFFFFFFFF;
$l18 = ($l16 + 304) & 0xFFFFFFFF;
$l34 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t152 = ($l21 === $l23);
if ($t152) { break 2; }
$l2 = ($l21 & 0xFFFFFFFF);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l10 = (($l2 * 472) & 0xFFFFFFFF);
$l2 = ($l5 + $l10) & 0xFFFFFFFF;
$l4 = ($l2 + 408) & 0xFFFFFFFF;
$t153 = __loadI64((($l2 + 424) & 0xFFFFFFFF));
$l17 = $t153;
$t154 = __loadI64((($l2 + 416) & 0xFFFFFFFF));
$l1 = (int)(($l17 < -6917529027641081856));
$l22 = ($l1) ? (((($l17 >> 56) & 255)) & 31) : $t154;
$t155 = ($l22 === 0);
if ($t155) { continue 1; }
$t156 = !(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t156) { break 7; }
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t157;
$l6 = ($l22 & 0xFFFFFFFF);
$l2 = 408;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t158 = ($l17 === 0);
if ($t158) { continue 2; }
do {
do {
$t159 = __loadI32((($l16 + 296) & 0xFFFFFFFF));
$l3 = ($t159 + $l2) & 0xFFFFFFFF;
$t160 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l20 = $t160;
$t161 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l20 < -6917529027641081856));
$t162 = ((($l11) ? (((($l20 >> 56) & 255)) & 31) : $t161) !== $l22);
if ($t162) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t165 = F21::run(($l11) ? $l3 : $t163, ($l1) ? $l4 : $t164, $l6);
$t166 = ($t165 === 0);
if ($t166) { break 2; }
} while (false);
$l17 = (\is_int($v64 = $l17 + -1) ? $v64 : __add64($l17, -1));
$l2 = ($l2 + 472) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t167 = __loadI64((($l3 + 56) & 0xFFFFFFFF));
$l17 = $t167;
do {
$t168 = ($l31 !== 0);
if ($t168) { break 1; }
__storeI64($l7 + 2064, 0);
__storeI64($l7 + 2056, $l34);
$l32 = 0;
__storeI32($l7 + 2052, 0);
__storeI32($l7 + 2048, $l5);
F380::run(($l7 + 2048) & 0xFFFFFFFF, $l34, $l34, 3879617757);
if (($addr = $l7 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t169;
if (($addr = $l7 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t170;
if (($addr = $l7 + 2048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t171;
} while (false);
__storeI64((((($l5 + $l10) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF), $l17);
continue 1;
}
} while (false);
$t172 = !(($l24 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t172) { break 6; }
do {
$t173 = ($l27 !== 0);
if ($t173) { break 1; }
__storeI64($l7 + 2064, 0);
__storeI64($l7 + 2056, $l29);
$l26 = 0;
__storeI32($l7 + 2052, 0);
__storeI32($l7 + 2048, $l33);
F377::run(($l7 + 2048) & 0xFFFFFFFF, $l29, $l29, 3879617757);
if (($addr = $l7 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t174;
__storeI64($l7 + 1808, $l29);
if (($addr = $l7 + 2048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t175;
__storeI32($l7 + 1800, $l33);
if (($addr = $l7 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t176;
} while (false);
$l2 = ($l33 + $l19) & 0xFFFFFFFF;
F1680::run($l2);
__copy($__bloodpdfEngineM, $l2, ($l7 + 6072) & 0xFFFFFFFF, 296);
__storeI64($l2 + 312, $l31);
__storeI64($l2 + 304, $l34);
__storeI32($l2 + 300, $l32);
__storeI32($l2 + 296, $l5);
__copy($__bloodpdfEngineM, ($l2 + 320) & 0xFFFFFFFF, ($l7 + 5784) & 0xFFFFFFFF, 288);
$l24 = $l30;
continue 1;
}
} while (false);
__storeI32($l7 + 1804, $l26);
__storeI64($l7 + 1816, $l27);
F865::run(($l7 + 6520) & 0xFFFFFFFF);
F865::run(($l7 + 9648) & 0xFFFFFFFF);
} while (false);
$l8 = 0.0;
$l9 = 0.0;
do {
if (($addr = $l7 + 1908) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$t178 = ($t177 < 2);
if ($t178) { break 1; }
$l9 = 0.0;
if (($addr = $l7 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t179;
$t180 = (((int)(($l12 >= (0.0)))) === 0);
if ($t180) { break 1; }
$l9 = $l12;
$t181 = ($l12 != (0.0));
if ($t181) { break 1; }
$l9 = 0.0;
} while (false);
do {
if (($addr = $l7 + 1876) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t182 = \ord($__bloodpdfEngineM[$addr]);
$t183 = ($t182 < 2);
if ($t183) { break 1; }
$l8 = 0.0;
if (($addr = $l7 + 1864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t184;
$t185 = (((int)(($l12 >= (0.0)))) === 0);
if ($t185) { break 1; }
$l8 = $l12;
$t186 = ($l12 != (0.0));
if ($t186) { break 1; }
$l8 = 0.0;
} while (false);
$l12 = 0.0;
$l13 = 0.0;
do {
if (($addr = $l7 + 1860) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t187 = \ord($__bloodpdfEngineM[$addr]);
$t188 = ($t187 < 2);
if ($t188) { break 1; }
$l13 = 0.0;
if (($addr = $l7 + 1848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t189;
$t190 = (((int)(($l14 >= (0.0)))) === 0);
if ($t190) { break 1; }
$l13 = $l14;
$t191 = ($l14 != (0.0));
if ($t191) { break 1; }
$l13 = 0.0;
} while (false);
do {
if (($addr = $l7 + 1892) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
$t193 = ($t192 < 2);
if ($t193) { break 1; }
$l12 = 0.0;
if (($addr = $l7 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t194;
$t195 = (((int)(($l14 >= (0.0)))) === 0);
if ($t195) { break 1; }
$l12 = $l14;
$t196 = ($l14 != (0.0));
if ($t196) { break 1; }
$l12 = 0.0;
} while (false);
do {
if (($addr = $l7 + 1912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t197 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t197;
$t198 = ($l2 !== 1);
if ($t198) { break 1; }
if (($addr = $l7 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t199;
if (($addr = $l7 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l9 + $l8) + $t200) + $t201;
do {
do {
if (($addr = $l7 + 2037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t202 = \ord($__bloodpdfEngineM[$addr]);
$t203 = ($t202 === 0);
if ($t203) { break 1; }
$t204 = ($l14 > $l8);
if ($t204) { break 2; }
$t205 = ($l8 != $l8);
if ($t205) { break 2; }
do {
$t206 = ($l14 == $l8);
if ($t206) { break 1; }
$l14 = $l8;
break 3;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
break 2;
} while (false);
$l14 = $l14 + $l8;
} while (false);
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 2041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t209 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t209;
if (($addr = $l7 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 2039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t211 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t211;
$l8 = ($l11) ? (0.0) : $t210;
$l9 = $t207 - (($l14 + (($l3) ? (0.0) : $t208)) + $l8);
$t212 = $l11 & $l3;
if ($t212) { break 5; }
do {
$t213 = ($l3 === 0);
if ($t213) { break 1; }
__storeF64($l7 + 1984, $l9);
break 7;
} while (false);
$l8 = $l8 + $l9;
break 6;
} while (false);
do {
if (($addr = $l7 + 2041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t214 = \ord($__bloodpdfEngineM[$addr]);
$t215 = ($t214 === 0);
if ($t215) { break 1; }
__storeI64($l7 + 1984, 0);
} while (false);
$l8 = 0.0;
if (($addr = $l7 + 2039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t216 = \ord($__bloodpdfEngineM[$addr]);
$t217 = ($t216 !== 1);
if ($t217) { break 6; }
break 5;
} while (false);
__storeI32($l7 + 1804, $l26);
__storeI64($l7 + 1816, $l27);
F48::run(1939808878, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l7 + 1804, $l26);
__storeI64($l7 + 1816, $l27);
F48::run(1939808878, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l7 + 1804, $l26);
__storeI64($l7 + 1816, $l27);
F48::run(1939808878, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l9 * (0.5);
__storeF64($l7 + 1984, $l8);
} while (false);
__storeF64($l7 + 1968, $l8);
} while (false);
$l3 = ($l7 + 1896) & 0xFFFFFFFF;
$l11 = ($l7 + 1880) & 0xFFFFFFFF;
$l4 = ($l7 + 1864) & 0xFFFFFFFF;
$l16 = ((($l7 + 1480) & 0xFFFFFFFF) + 368) & 0xFFFFFFFF;
do {
do {
do {
do {
if (($addr = $l7 + 1928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t218 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t218;
$t219 = ($l1 !== 1);
if ($t219) { break 1; }
if (($addr = $l7 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t220;
if (($addr = $l7 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l13 + $l12) + $t221) + $t222;
do {
do {
if (($addr = $l7 + 2037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t223 = \ord($__bloodpdfEngineM[$addr]);
$t224 = ($t223 === 0);
if ($t224) { break 1; }
$t225 = ($l8 > $l9);
if ($t225) { break 2; }
$t226 = ($l9 != $l9);
if ($t226) { break 2; }
do {
$t227 = ($l8 == $l9);
if ($t227) { break 1; }
$l8 = $l9;
break 3;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
break 2;
} while (false);
$l8 = $l8 + $l9;
} while (false);
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 2038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t230 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t230;
if (($addr = $l7 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 2040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t232 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t232;
$l12 = ($l5) ? (0.0) : $t231;
$l8 = $t228 - (($l8 + (($l6) ? (0.0) : $t229)) + $l12);
$t233 = $l5 & $l6;
if ($t233) { break 2; }
do {
$t234 = ($l6 === 0);
if ($t234) { break 1; }
__storeF64($l7 + 1960, $l8);
break 4;
} while (false);
$l12 = $l12 + $l8;
break 3;
} while (false);
do {
if (($addr = $l7 + 2038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t235 = \ord($__bloodpdfEngineM[$addr]);
$t236 = ($t235 === 0);
if ($t236) { break 1; }
__storeI64($l7 + 1960, 0);
} while (false);
$l12 = 0.0;
if (($addr = $l7 + 2040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t237 = \ord($__bloodpdfEngineM[$addr]);
$t238 = $t237;
if ($t238) { break 2; }
if (($addr = $l7 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t239;
break 3;
} while (false);
$l12 = $l8 * (0.5);
__storeF64($l7 + 1960, $l12);
} while (false);
__storeF64($l7 + 1976, $l12);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 104) & 0xFFFFFFFF, ($l7 + 1480) & 0xFFFFFFFF, 344);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 88, $t240);
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 96, $t241);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 72, $t242);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 80, $t243);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 56, $t244);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 64, $t245);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 40, $t246);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 48, $t247);
if (($addr = $l7 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t248;
if (($addr = $l7 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t249;
if (($addr = $l7 + 1824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t250;
if (($addr = $l7 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 31, $t251);
if (($addr = $l7 + 1913) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 24, $t252);
if (($addr = $l7 + 1929) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t253);
if (($addr = $l7 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 15, $t254);
$t255 = __loadI648U((($l7 + 2036) & 0xFFFFFFFF));
$l22 = $t255;
if (($addr = $l7 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t256;
if (($addr = $l7 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t257;
if (($addr = $l7 + 1984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t258;
if (($addr = $l7 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t259;
if (($addr = $l7 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t260;
if (($addr = $l7 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t261;
if (($addr = $l7 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t262;
if (($addr = $l7 + 2043) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t263 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t263;
if (($addr = $l7 + 2042) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t264 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t264;
if (($addr = $l7 + 2037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t265 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t265;
$t266 = __loadI6432U($l7 + 2032);
$l21 = $t266;
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t267;
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t268;
F251::run($l3, $l20, $l17);
$l13 = 0.0;
$l40 = (($l9 > (0.0))) ? ((($l9 < (1000000000.0))) ? $l9 : (841.89)) : (841.89);
$l41 = (($l8 < (1000000000.0))) ? $l8 : (595.28);
$l3 = (int)(($l8 > (0.0)));
$l17 = $l22 << (32 & 63);
do {
do {
$t269 = ($l1 === 0);
if ($t269) { break 1; }
do {
$t270 = (((int)(($l14 >= (0.0)))) === 0);
if ($t270) { break 1; }
$l13 = $l14;
$t271 = ($l14 != (0.0));
if ($t271) { break 1; }
$l13 = 0.0;
} while (false);
$l9 = 0.0;
$t272 = (((int)(($l12 >= (0.0)))) === 0);
if ($t272) { break 2; }
$l9 = 0.0;
$t273 = ($l12 == (0.0));
if ($t273) { break 2; }
$l9 = $l12;
break 2;
} while (false);
$l8 = $l40 * (0.45);
$t274 = F372::run($l14, 0.0, $l8);
$l13 = $t274;
$t275 = F372::run($l12, 0.0, $l8);
$l9 = $t275;
} while (false);
$l14 = ($l3) ? $l41 : (595.28);
$l17 = $l21 | $l17;
do {
do {
$t276 = ($l2 === 0);
if ($t276) { break 1; }
$l12 = 0.0;
$l8 = 0.0;
do {
$t277 = (((int)(($l15 >= (0.0)))) === 0);
if ($t277) { break 1; }
$l8 = $l15;
$t278 = ($l15 != (0.0));
if ($t278) { break 1; }
$l8 = 0.0;
} while (false);
$t279 = (((int)(($l35 >= (0.0)))) === 0);
if ($t279) { break 2; }
$l12 = 0.0;
$t280 = ($l35 == (0.0));
if ($t280) { break 2; }
$l12 = $l35;
break 2;
} while (false);
$l12 = $l14 * (0.45);
$t281 = F372::run($l15, 0.0, $l12);
$l8 = $t281;
$t282 = F372::run($l35, 0.0, $l12);
$l12 = $t282;
} while (false);
__storeI64($l0 + 360, 0);
__storeI64($l0 + 352, 0);
__storeI64($l0 + 344, 0);
if (($addr = $l7 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 320, $t283);
if (($addr = $l7 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 328, $t284);
if (($addr = $l7 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 336, $t285);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 368, $t286);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 376, $t287);
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 384, $t288);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 392, $t289);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 408, $t290);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 400, $t291);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 416, $t292);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 424, $t293);
__copy($__bloodpdfEngineM, $l0, ($l7 + 104) & 0xFFFFFFFF, 320);
__storeI648((($l0 + 556) & 0xFFFFFFFF), (($l17 >> 32) & 4294967295));
__storeI6432($l0 + 552, $l17);
__storeF64($l0 + 504, $l8);
__storeF64($l0 + 496, $l9);
__storeF64($l0 + 488, $l12);
__storeF64($l0 + 480, $l13);
__storeF64($l0 + 472, $l40);
__storeF64($l0 + 464, $l14);
__storeF64($l0 + 544, $l39);
__storeF64($l0 + 536, $l38);
__storeF64($l0 + 528, $l37);
__storeF64($l0 + 520, $l36);
__storeI64($l0 + 512, 4622945017495814144);
__storeI328($l0 + 432, $l2);
__storeI328($l0 + 448, $l1);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 433, $t294);
if (($addr = $l7 + 31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 440, $t295);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 449, $t296);
if (($addr = $l7 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 456, $t297);
__storeI328($l0 + 563, $l11);
__storeI328($l0 + 562, $l4);
__storeI32($l0 + 558, 0);
__storeI328($l0 + 557, $l16);
$__bloodpdfEngineG0 = ($l7 + 15904) & 0xFFFFFFFF;
}
}
