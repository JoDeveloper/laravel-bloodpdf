<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2260 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
$l12 = (int)(($l3 === 0));
$t0 = $l12;
if ($t0) { break 1; }
F78::run(($l7 + 160) & 0xFFFFFFFF, 0, 0, 0, 4, $l3, 0, 1055508785);
if (($addr = $l7 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1;
if (($addr = $l7 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2;
} while (false);
__storeI64($l7 + 344, $l11);
__storeI64($l7 + 336, 0);
__storeI32($l7 + 332, 0);
__storeI32($l7 + 328, $l10);
do {
$t3 = $l12;
if ($t3) { break 1; }
F78::run(($l7 + 136) & 0xFFFFFFFF, 0, 0, 0, 4, $l3, 0, 1055508785);
if (($addr = $l7 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t4;
if (($addr = $l7 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t5;
} while (false);
__storeI64($l7 + 320, $l8);
__storeI64($l7 + 312, 0);
__storeI32($l7 + 308, 0);
__storeI32($l7 + 304, $l9);
$l13 = ($l1 + 280) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t6 = ($l14 === $l3);
if ($t6) { break 1; }
do {
do {
$l15 = ($l2 + (__mul32((($l14 & 0xFFFFFFFF)), 192))) & 0xFFFFFFFF;
if (($addr = $l15 + 188) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$t9 = __loadI64((($l15 + 96) & 0xFFFFFFFF));
$l8 = $t9;
$t10 = ($l8 !== 0);
if ($t10) { break 2; }
} while (false);
do {
do {
$t11 = __loadI64((($l15 + 80) & 0xFFFFFFFF));
$l8 = $t11;
$t12 = __loadI64((($l15 + 72) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$l11 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t12;
$t13 = ($l11 === 0);
if ($t13) { break 1; }
__storeI64($l7 + 648, $l11);
__storeI32($l7 + 644, 0);
$l10 = (int)(($l8 === 0));
__storeI64($l7 + 656, ($l10) ? 0 : -5764607523034234880);
if (($addr = $l15 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 640, ($l9) ? (($l15 + 64) & 0xFFFFFFFF) : $t14);
$t15 = $l10;
if ($t15) { break 2; }
F73::run(($l7 + 640) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t16 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
$l8 = $t16;
$t17 = __loadI64((($l15 + 48) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$l11 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t17;
$t18 = ($l11 === 0);
if ($t18) { break 1; }
__storeI64($l7 + 648, $l11);
__storeI32($l7 + 644, 0);
$l10 = (int)(($l8 === 0));
__storeI64($l7 + 656, ($l10) ? 0 : -5764607523034234880);
if (($addr = $l15 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 640, ($l9) ? (($l15 + 40) & 0xFFFFFFFF) : $t19);
$t20 = $l10;
if ($t20) { break 2; }
F73::run(($l7 + 640) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 656, 0);
__storeI64($l7 + 648, 9);
__storeI32($l7 + 644, 0);
__storeI32($l7 + 640, 1060198);
} while (false);
if (($addr = $l7 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 464, $t21);
if (($addr = $l7 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 456, $t22);
if (($addr = $l7 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 448, $t23);
__storeI64($l7 + 424, 0);
__storeI64($l7 + 432, 0);
__storeI64($l7 + 440, 0);
F98::run(($l7 + 424) & 0xFFFFFFFF, 1091441, 41);
F1792::run(($l7 + 424) & 0xFFFFFFFF, ($l7 + 640) & 0xFFFFFFFF);
if (($addr = $l7 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t25;
$l9 = (int)(($l8 < -6917529027641081856));
$l12 = ($l9) ? (($l7 + 448) & 0xFFFFFFFF) : $t24;
do {
do {
if (($addr = $l7 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t26;
$t27 = ($l11 === 12);
if ($t27) { break 1; }
$l10 = 1;
$t28 = ($l11 !== 6);
if ($t28) { break 2; }
$t29 = F21::run($l12, 1055571, 6);
$t30 = $t29;
if ($t30) { break 2; }
$l9 = ($l7 + 424) & 0xFFFFFFFF;
$t31 = ($l8 < 1);
if ($t31) { break 5; }
F64::run(($l7 + 640) & 0xFFFFFFFF);
break 5;
} while (false);
$t32 = F21::run($l12, 1052497, 12);
$l10 = (int)(($t32 !== 0));
} while (false);
do {
$t33 = ($l8 < 1);
if ($t33) { break 1; }
F64::run(($l7 + 640) & 0xFFFFFFFF);
} while (false);
$l9 = ($l7 + 424) & 0xFFFFFFFF;
$t34 = ($l10 === 0);
if ($t34) { break 3; }
F98::run(($l7 + 424) & 0xFFFFFFFF, 1056847, 27);
break 3;
} while (false);
if (($addr = $l1 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t35;
do {
do {
$t36 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
$l11 = $t36;
$t37 = __loadI64((($l15 + 48) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l17 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $t37;
$t38 = ($l17 === 0);
if ($t38) { break 1; }
__storeI64($l7 + 920, $l17);
__storeI32($l7 + 916, 0);
$l10 = (int)(($l11 === 0));
__storeI64($l7 + 928, ($l10) ? 0 : -5764607523034234880);
if (($addr = $l15 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 912, ($l9) ? (($l15 + 40) & 0xFFFFFFFF) : $t39);
$t40 = $l10;
if ($t40) { break 2; }
F73::run(($l7 + 912) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 928, 0);
__storeI64($l7 + 920, 15);
__storeI32($l7 + 916, 0);
__storeI32($l7 + 912, 1051997);
} while (false);
if (($addr = $l7 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 656, $t41);
if (($addr = $l7 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 648, $t42);
if (($addr = $l7 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 640, $t43);
__storeI64($l7 + 592, 0);
__storeI64($l7 + 600, 0);
__storeI64($l7 + 608, 0);
F98::run(($l7 + 592) & 0xFFFFFFFF, 1093613, 9);
F726::run(($l7 + 592) & 0xFFFFFFFF, $l8);
if (($addr = $l7 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t44;
if (($addr = $l7 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t45;
if (($addr = $l15 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t47 = F1124::run($l13, (($l11 === 0)) ? 1298688 : $l9, $l11, $t46, $l8, $l16);
$l12 = $t47;
do {
if (($addr = $l7 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 === 0);
if ($t49) { break 1; }
F85::run($l9);
} while (false);
$t50 = __loadI3216S($l15 + 14);
$l10 = $t50;
do {
do {
do {
if (($addr = $l15 + 12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l9 = $t51;
$t52 = ($l9 === 1000);
if ($t52) { break 1; }
$t53 = $l9;
if ($t53) { break 2; }
} while (false);
$l17 = ($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10);
$t54 = __loadI6416S($l15 + 20);
$l8 = $t54;
$l8 = (($l8 === 0)) ? $l17 : $l8;
$t55 = __loadI6416S($l15 + 30);
$l18 = $t55;
$t56 = __loadI6416S($l15 + 28);
$l19 = $t56;
$t57 = __loadI6416S($l15 + 26);
$l20 = $t57;
$t58 = __loadI6416S($l15 + 24);
$l21 = $t58;
$t59 = __loadI6416S($l15 + 16);
$l22 = $t59;
break 2;
} while (false);
$t60 = __loadI3216S($l15 + 16);
$l23 = __divs32(((($t60 * 1000) & 0xFFFFFFFF)), $l9);
$l17 = __s32((__divs32(((($l10 * 1000) & 0xFFFFFFFF)), $l9)));
$l8 = $l17;
do {
$t61 = __loadI3216S($l15 + 20);
$l10 = $t61;
$t62 = ($l10 === 0);
if ($t62) { break 1; }
$l8 = __s32((__divs32(((($l10 * 1000) & 0xFFFFFFFF)), $l9)));
} while (false);
$l22 = ($l23 >= 0x80000000 ? $l23 - 0x100000000 : $l23);
$t63 = __loadI3216S($l15 + 30);
$l18 = __s32((__divs32(((($t63 * 1000) & 0xFFFFFFFF)), $l9)));
$t64 = __loadI3216S($l15 + 28);
$l19 = __s32((__divs32(((($t64 * 1000) & 0xFFFFFFFF)), $l9)));
$t65 = __loadI3216S($l15 + 26);
$l20 = __s32((__divs32(((($t65 * 1000) & 0xFFFFFFFF)), $l9)));
$t66 = __loadI3216S($l15 + 24);
$l21 = __s32((__divs32(((($t66 * 1000) & 0xFFFFFFFF)), $l9)));
} while (false);
$l11 = 0;
__storeI64($l7 + 400, 0);
__storeI64($l7 + 408, 0);
__storeI64($l7 + 416, 0);
if (($addr = $l15 + 32) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l9 = $t67;
if (($addr = $l15 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t68;
F98::run(($l7 + 400) & 0xFFFFFFFF, 1092593, 35);
F1792::run(($l7 + 400) & 0xFFFFFFFF, ($l7 + 912) & 0xFFFFFFFF);
F1422::run(($l7 + 400) & 0xFFFFFFFF, 1245648, (($l10) ? $l10 : 32));
F98::run(($l7 + 400) & 0xFFFFFFFF, 1060496, 12);
F2014::run(($l7 + 400) & 0xFFFFFFFF, $l21, $l20, $l19, $l18);
F98::run(($l7 + 400) & 0xFFFFFFFF, 1092824, 15);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F729::run(($l7 + 400) & 0xFFFFFFFF, $t69);
F2520::run(($l7 + 400) & 0xFFFFFFFF, 1244880, $l17);
F2520::run(($l7 + 400) & 0xFFFFFFFF, 1244520, $l22);
F2520::run(($l7 + 400) & 0xFFFFFFFF, 1244760, $l8);
F2520::run(($l7 + 400) & 0xFFFFFFFF, 1245768, __s16(((($l9) ? $l9 : 80)) & 65535));
F904::run(($l7 + 400) & 0xFFFFFFFF, 1244952, $l12);
F98::run(($l7 + 400) & 0xFFFFFFFF, 1068101, 3);
$t70 = F903::run($l13, ($l7 + 400) & 0xFFFFFFFF);
$l24 = $t70;
if (($addr = $l15 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t71;
$l10 = 0;
do {
if (($addr = $l15 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t72;
$l12 = (int)(($l8 === 0));
$t73 = $l12;
if ($t73) { break 1; }
F78::run(($l7 + 112) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 2365085623);
if (($addr = $l7 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t74;
if (($addr = $l7 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t75;
} while (false);
$l9 = ($l12) ? 1298688 : $l9;
__storeI64($l7 + 464, $l11);
__storeI64($l7 + 456, 0);
__storeI32($l7 + 452, 0);
__storeI32($l7 + 448, $l10);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t76 = ($l8 === 0);
if ($t76) { break 2; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t77;
$t78 = F74::run(($l7 + 448) & 0xFFFFFFFF, 4, 2365085623);
__storeI32($t78, $l10);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l17 = 1;
if (($addr = $l7 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t79;
$l18 = (((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 1;
if (($addr = $l7 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t80;
$l12 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t81 = ($l17 === $l18);
if ($t81) { break 1; }
$l9 = ($l23 + (((($l17 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l9 + 2) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l25 = $t82;
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t83;
$l9 = $l12;
$l8 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t84 = (((int)(($l8 === 0))) === 0);
if ($t84) { break 1; }
$l8 = 0;
break 4;
} while (false);
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t86 = ($t85 <= ($l10 & 65535));
if ($t86) { break 3; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32((($l9 + 4) & 0xFFFFFFFF), $t87);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t88;
F97::run(($l7 + 376) & 0xFFFFFFFF, __add64(($l11 << (3 & 63)), 256));
F98::run(($l7 + 376) & 0xFFFFFFFF, 1091392, 48);
F1792::run(($l7 + 376) & 0xFFFFFFFF, ($l7 + 912) & 0xFFFFFFFF);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1068030, 74);
F904::run(($l7 + 376) & 0xFFFFFFFF, 1245048, $l24);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1088415, 9);
do {
do {
$t89 = ($l11 === 0);
if ($t89) { break 1; }
F98::run(($l7 + 376) & 0xFFFFFFFF, 1060969, 5);
$l25 = ($l23 + 4) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t90 = !(($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t90) { break 1; }
$l9 = ((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l12 = ($l23 + $l9) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t91;
F726::run(($l7 + 376) & 0xFFFFFFFF, $l10 & 65535);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1061062, 2);
$t92 = __loadI6416U((($l12 + 2) & 0xFFFFFFFF));
F726::run(($l7 + 376) & 0xFFFFFFFF, $t92);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l9 = ($l25 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t93 = ($l11 !== $l8);
if ($t93) { break 1; }
$l8 = $l11;
break 4;
} while (false);
do {
$l10 = (($l10 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l10 & 65535;
$t94 = ($l12 !== $l10);
if ($t94) { break 1; }
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t96 = ($t95 !== $l12);
if ($t96) { break 4; }
F99::run(($l7 + 376) & 0xFFFFFFFF, 32);
$t97 = __loadI6416U((($l9 + 2) & 0xFFFFFFFF));
F726::run(($l7 + 376) & 0xFFFFFFFF, $t97);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l10 = $t98;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F45::run(1367470009, 302);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t99 = ($l17 === 0);
if ($t99) { break 1; }
F85::run($l23);
} while (false);
F99::run(($l7 + 376) & 0xFFFFFFFF, 93);
break 4;
} while (false);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1093093, 2);
continue 1;
}
} while (false);
$t100 = ($l17 === 0);
if ($t100) { break 1; }
F85::run($l23);
} while (false);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1067826, 26);
$t101 = F903::run($l13, ($l7 + 376) & 0xFFFFFFFF);
$l9 = $t101;
do {
do {
$t102 = __loadI64((($l15 + 176) & 0xFFFFFFFF));
$l8 = $t102;
$t103 = __loadI64((($l15 + 168) & 0xFFFFFFFF));
$t104 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t103) === 0);
if ($t104) { break 1; }
F668::run(($l7 + 448) & 0xFFFFFFFF, ($l15 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l15 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t106;
F724::run(($l7 + 88) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $t105, $l8, 1298688, 0);
__storeI32($l7 + 892, 0);
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t107;
__storeI64($l7 + 904, $l8);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 896, $t108);
if (($addr = $l7 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 888, $t109);
F668::run(($l7 + 448) & 0xFFFFFFFF, ($l7 + 888) & 0xFFFFFFFF);
$t110 = ($l8 <= 0);
if ($t110) { break 1; }
F64::run(($l7 + 888) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t111;
if (($addr = $l7 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t112;
$t113 = F1124::run($l13, 1298688, 0, (($l8 === 0)) ? 1298688 : $l12, $l8, $l16);
$l10 = $t113;
do {
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t115 = ($t114 === 0);
if ($t115) { break 1; }
F85::run($l12);
} while (false);
__storeI64($l7 + 368, 0);
__storeI64($l7 + 360, 0);
__storeI64($l7 + 352, 0);
F98::run(($l7 + 352) & 0xFFFFFFFF, 1091483, 41);
F1792::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 640) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F64::run(($l7 + 640) & 0xFFFFFFFF);
} while (false);
F904::run(($l7 + 352) & 0xFFFFFFFF, 1246152, $l9);
F904::run(($l7 + 352) & 0xFFFFFFFF, 1247184, $l10);
$l9 = ($l7 + 352) & 0xFFFFFFFF;
break 4;
} while (false);
$l9 = ($l23 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l9 + 2, $l25);
__storeI3216($l9, $l10);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
continue 1;
}
} while (false);
if (($addr = $l1 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t118;
if (($addr = $l1 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t119;
__storeI64($l1 + 408, 0);
if (($addr = $l1 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t120;
__storeI64($l1 + 416, 0);
if (($addr = $l1 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t121;
__storeI64($l1 + 424, 0);
$l8 = $l18;
$l9 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l8 === 0);
if ($t122) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 448) & 0xFFFFFFFF, $l9, 40);
do {
$t123 = ($l17 !== 0);
if ($t123) { break 1; }
F2521::run(($l7 + 448) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t124;
if (($addr = $l7 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t125;
F2490::run(($l7 + 640) & 0xFFFFFFFF, $l13, (($l11 === 0)) ? 1298688 : $l10, $l11, $l23);
if (($addr = $l7 + 484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t126;
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2522::run($l10, $l11, $t127);
F1930::run($l13, $l12, ($l7 + 640) & 0xFFFFFFFF);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l9 = ($l9 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
$t128 = __loadI64(0 + 1298456);
$l8 = $t128;
$l11 = $l8 & 4294967295;
__storeI64(0 + 1298456, ((($l11 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1)))) | ($l8 & -4294967296));
F2523::run($l25, ($l25) ? ((($l17 === 0)) ? $l18 : 0) : $l18, $l17);
__storeI6432(0 + 1298456, $l8);
F1125::run($l1);
if (($addr = $l7 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t129;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t130;
F97::run(($l7 + 280) & 0xFFFFFFFF, __add64((((\is_int($v64 = $l8 + $l17) ? $v64 : __add64($l8, $l17))) << (4 & 63)), 16));
F98::run(($l7 + 280) & 0xFFFFFFFF, 1068451, 2);
if (($addr = $l7 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t131;
if (($addr = $l7 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t132;
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t133;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t134 = ($l8 !== 0);
if ($t134) { break 1; }
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t135;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t136 = ($l17 === $l8);
if ($t136) { break 4; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1812::run(($l7 + 280) & 0xFFFFFFFF, 1246536, $l8, $t137);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$t138 = ($l11 === 0);
if ($t138) { break 3; }
$t139 = __loadI6432U((($l12 + $l9) & 0xFFFFFFFF));
$t140 = __loadI32((($l10 + $l9) & 0xFFFFFFFF));
F1812::run(($l7 + 280) & 0xFFFFFFFF, 1245096, $t139, $t140);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F98::run(($l7 + 280) & 0xFFFFFFFF, 1068101, 3);
if (($addr = $l1 + 852) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1930::run($l13, $t141, ($l7 + 280) & 0xFFFFFFFF);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t142;
$l25 = 0;
$l23 = 0;
if (($addr = $l1 + 560) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t143 = \ord($__bloodpdfEngineM[$addr]);
$t144 = (((($t143 + 4294967295) & 0xFFFFFFFF) & 255) > 5);
if ($t144) { break 2; }
$l8 = (\is_int($v64 = $l26 + 1) ? $v64 : __add64($l26, 1));
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t145 + 89) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t146 = (((int)(($l8 === 0))) === 0);
if ($t146) { break 1; }
$l23 = 0;
break 4;
} while (false);
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t147 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t147;
$l9 = ($l9 + 96) & 0xFFFFFFFF;
$t148 = ($l10 !== 2);
if ($t148) { continue 1; }
break;
}
if (($addr = $l1 + 865) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t149 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t149;
F2160::run(($l7 + 912) & 0xFFFFFFFF, 1247496);
F1791::run(($l7 + 888) & 0xFFFFFFFF, 1245456);
F883::run(($l7 + 864) & 0xFFFFFFFF, 63190, 65536, 54061);
F97::run(($l7 + 840) & 0xFFFFFFFF, 48);
$l27 = 0;
$l19 = -1;
$l28 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t150 = ($l27 === 2);
if ($t150) { break 1; }
$l29 = 0;
$l22 = 1;
$l3 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t151 = ($l29 === 2);
if ($t151) { break 3; }
$l20 = 0;
$l21 = 1;
$l14 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t152 = ($l20 === 2);
if ($t152) { break 2; }
$l8 = 2;
$l11 = $l28;
$l17 = $l22;
$l18 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t153 = ($l8 === 0);
if ($t153) { break 2; }
$l30 = __u64tof($l18);
$l31 = __u64tof($l11);
$l32 = __u64tof($l17);
$t154 = F1877::run(($l30 * (0.1430804)) + (($l31 * (0.4360747)) + ($l32 * (0.3850649))));
$l9 = $t154;
$t155 = F74::run(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t155, $l9);
$t156 = F1877::run(($l30 * (0.0606169)) + (($l31 * (0.2225045)) + ($l32 * (0.7168786))));
$l9 = $t156;
$t157 = F74::run(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t157, $l9);
$t158 = F1877::run(($l30 * (0.7141733)) + (($l31 * (0.0139322)) + ($l32 * (0.0971045))));
$l9 = $t158;
$t159 = F74::run(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t159, $l9);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l11 = (\is_int($v64 = $l11 + $l19) ? $v64 : __add64($l11, $l19));
$l17 = (\is_int($v64 = $l17 + $l3) ? $v64 : __add64($l17, $l3));
$l18 = (\is_int($v64 = $l18 + $l14) ? $v64 : __add64($l18, $l14));
continue 1;
}
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l20 = (\is_int($v64 = $l20 + 1) ? $v64 : __add64($l20, 1));
continue 1;
}
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l22 = (\is_int($v64 = $l22 + -1) ? $v64 : __add64($l22, -1));
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
continue 1;
}
} while (false);
if (($addr = $l7 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t160;
if (($addr = $l7 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t161;
F2483::run(($l7 + 816) & 0xFFFFFFFF, 4, 3, (($l8 === 0)) ? 1298688 : $l9, $l8);
do {
if (($addr = $l7 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 === 0);
if ($t163) { break 1; }
F85::run($l9);
} while (false);
F97::run(($l7 + 792) & 0xFFFFFFFF, 32);
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t164 = ($l18 === 2);
if ($t164) { break 1; }
$l23 = ((($l18 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t165 = ($l17 === 2);
if ($t165) { break 3; }
$l11 = $l17 | $l18;
$l12 = ((($l17 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t166 = ($l8 === 2);
if ($t166) { break 2; }
$t167 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
$l9 = $t167;
do {
do {
$t168 = (($l11 | $l8) === 0);
if ($t168) { break 1; }
__storeI328($l9, $l23);
$t169 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t169, $l12);
$l10 = ((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l9 = 0;
break 2;
} while (false);
$l10 = 0;
__storeI328($l9, 0);
$t170 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t170, 0);
$l9 = 255;
} while (false);
$t171 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t171, $l10);
$t172 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t172, $l9);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
continue 1;
}
} while (false);
if (($addr = $l7 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t173;
if (($addr = $l7 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t174;
F2483::run(($l7 + 768) & 0xFFFFFFFF, 3, 4, (($l8 === 0)) ? 1298688 : $l9, $l8);
do {
if (($addr = $l7 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t176 = ($t175 === 0);
if ($t176) { break 1; }
F85::run($l9);
} while (false);
__storeI64($l7 + 760, 0);
F2483::run(($l7 + 736) & 0xFFFFFFFF, 3, 1, ($l7 + 760) & 0xFFFFFFFF, 8);
if (($addr = $l7 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t177;
$l17 = __add64((((\is_int($v64 = $l11 + 3) ? $v64 : __add64($l11, 3))) & 562949953421308), 204);
if (($addr = $l7 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t178;
$l14 = __add64($l17, (((\is_int($v64 = $l18 + 3) ? $v64 : __add64($l18, 3))) & 562949953421308));
if (($addr = $l7 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t179;
$l19 = __add64($l14, (((\is_int($v64 = $l3 + 3) ? $v64 : __add64($l3, 3))) & 562949953421308));
if (($addr = $l7 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t180;
$l21 = __add64($l19, (((\is_int($v64 = $l20 + 3) ? $v64 : __add64($l20, 3))) & 562949953421308));
if (($addr = $l7 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t181;
$l28 = __add64($l21, (((\is_int($v64 = $l22 + 3) ? $v64 : __add64($l22, 3))) & 562949953421308));
if (($addr = $l7 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t182;
$l8 = __add64($l28, (((\is_int($v64 = $l29 + 3) ? $v64 : __add64($l29, 3))) & 562949953421308));
F97::run(($l7 + 712) & 0xFFFFFFFF, $l8);
F257::run(($l7 + 712) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF));
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
F716::run(($l7 + 712) & 0xFFFFFFFF, 4098);
F98::run(($l7 + 712) & 0xFFFFFFFF, 1053237, 4);
F98::run(($l7 + 712) & 0xFFFFFFFF, 1061234, 4);
F98::run(($l7 + 712) & 0xFFFFFFFF, 1093096, 4);
F718::run(($l7 + 712) & 0xFFFFFFFF, 58375);
F718::run(($l7 + 712) & 0xFFFFFFFF, 256);
F718::run(($l7 + 712) & 0xFFFFFFFF, 256);
F718::run(($l7 + 712) & 0xFFFFFFFF, 0);
F718::run(($l7 + 712) & 0xFFFFFFFF, 0);
F718::run(($l7 + 712) & 0xFFFFFFFF, 0);
F98::run(($l7 + 712) & 0xFFFFFFFF, 1054136, 4);
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
F716::run(($l7 + 712) & 0xFFFFFFFF, 3606446080);
F716::run(($l7 + 712) & 0xFFFFFFFF, 256);
F716::run(($l7 + 712) & 0xFFFFFFFF, 768802816);
F716::run(($l7 + 712) & 0xFFFFFFFF, 0);
$l8 = 44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t183 = ($l8 === 0);
if ($t183) { break 2; }
F99::run(($l7 + 712) & 0xFFFFFFFF, 0);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
continue 1;
}
} while (false);
F716::run(($l7 + 712) & 0xFFFFFFFF, 100663296);
__storeI64($l7 + 704, 7449355604741734704);
__storeI64($l7 + 696, 4697890137230831732);
__storeI64($l7 + 688, 7165352851372602211);
__storeI64($l7 + 680, $l28);
__storeI64($l7 + 672, $l21);
__storeI64($l7 + 664, $l19);
__storeI64($l7 + 656, $l14);
__storeI64($l7 + 648, $l17);
__storeI64($l7 + 640, 204);
__storeI64($l7 + 632, $l29);
__storeI64($l7 + 624, $l22);
__storeI64($l7 + 616, $l20);
__storeI64($l7 + 608, $l3);
__storeI64($l7 + 600, $l18);
__storeI64($l7 + 592, $l11);
$l9 = ($l7 + 592) & 0xFFFFFFFF;
$l10 = ($l7 + 640) & 0xFFFFFFFF;
$l12 = ($l7 + 688) & 0xFFFFFFFF;
$l8 = 6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t184 = ($l8 === 0);
if ($t184) { break 2; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F257::run(($l7 + 712) & 0xFFFFFFFF, $t185);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F257::run(($l7 + 712) & 0xFFFFFFFF, $t186);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F257::run(($l7 + 712) & 0xFFFFFFFF, $t187);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 464, $t188);
if (($addr = $l7 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 456, $t189);
if (($addr = $l7 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 448, $t190);
if (($addr = $l7 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 472, $t191);
if (($addr = $l7 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 480, $t192);
if (($addr = $l7 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 488, $t193);
if (($addr = $l7 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 496, $t194);
if (($addr = $l7 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 504, $t195);
if (($addr = $l7 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 512, $t196);
if (($addr = $l7 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 536, $t197);
if (($addr = $l7 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 528, $t198);
if (($addr = $l7 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 520, $t199);
if (($addr = $l7 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 560, $t200);
if (($addr = $l7 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 552, $t201);
if (($addr = $l7 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 544, $t202);
if (($addr = $l7 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 584, $t203);
if (($addr = $l7 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 576, $t204);
if (($addr = $l7 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 568, $t205);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t206 = ($l8 === 6);
if ($t206) { break 1; }
$l9 = ((($l7 + 448) & 0xFFFFFFFF) + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t208 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l11 = $t208;
F212::run(($l7 + 712) & 0xFFFFFFFF, (($l11 === 0)) ? 1298688 : $t207, $l11);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l7 + 720) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t209 = \ord($__bloodpdfEngineM[$addr]);
$t210 = (($t209 & 3) === 0);
if ($t210) { break 3; }
F99::run(($l7 + 712) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
F2524::run(($l7 + 448) & 0xFFFFFFFF);
if (($addr = $l7 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t211;
if (($addr = $l7 + 712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t212;
if (($addr = $l7 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t213;
F668::run(($l7 + 448) & 0xFFFFFFFF, 1244448);
if (($addr = $l7 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t214;
if (($addr = $l7 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t215;
$t216 = F1124::run($l13, (($l17 === 0)) ? 1298688 : $l10, $l17, (($l8 === 0)) ? 1298688 : $l9, $l8, $l15);
$l23 = $t216;
do {
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t218 = ($t217 === 0);
if ($t218) { break 1; }
F85::run($l10);
} while (false);
do {
$t219 = ($l11 === 0);
if ($t219) { break 1; }
F85::run($l9);
} while (false);
F1125::run($l1);
break 8;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$l18 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
continue 1;
}
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : __add64($l28, -1));
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : __add64($l27, 1));
continue 1;
}
} while (false);
F48::run(527754392, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
$l11 = 0;
do {
$l9 = (int)(($l26 === 0));
$t220 = $l9;
if ($t220) { break 1; }
F78::run(($l7 + 64) & 0xFFFFFFFF, 0, 0, 0, 4, $l26, 0, 1055508785);
if (($addr = $l7 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t221;
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t222;
} while (false);
__storeI64($l7 + 272, $l11);
__storeI64($l7 + 264, 0);
__storeI32($l7 + 260, 0);
__storeI32($l7 + 256, $l25);
$l10 = 0;
do {
$t223 = $l9;
if ($t223) { break 1; }
F78::run(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, $l26, 0, 1055508785);
if (($addr = $l7 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t224;
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t225;
} while (false);
__storeI64($l7 + 248, $l8);
$l8 = 0;
__storeI64($l7 + 240, 0);
__storeI32($l7 + 236, 0);
__storeI32($l7 + 232, $l10);
do {
do {
do {
do {
do {
do {
$t226 = ($l9 === 0);
if ($t226) { break 1; }
$l9 = 1298688;
break 2;
} while (false);
F1125::run($l1);
$t227 = __loadI6432U($l1 + 480);
$l18 = __add64(((\is_int($v64 = $t227 * 48) ? $v64 : __mul64($t227, 48))), 65536);
$l11 = $l26;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t228;
$l12 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t229 = ($l11 === 0);
if ($t229) { break 2; }
F1945::run(($l7 + 24) & 0xFFFFFFFF, $l5, $l6, $l12);
$l10 = $l12;
do {
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t231 = ($t230 !== 1);
if ($t231) { break 1; }
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t232;
$t233 = !(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t233) { break 8; }
$l10 = ($l5 + (__mul32((($l17 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
} while (false);
if (($addr = $l10 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = __add64(((\is_int($v64 = $t234 + $t235) ? $v64 : __add64($t234, $t235))), ($t236 << (1 & 63)));
$l17 = __add64((__add64((__add64($l17, ((($l17 >> 13) & 2251799813685247)))), $l8)), 1024);
$t237 = (($l17 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t237) { break 6; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l12 = ($l12 + 96) & 0xFFFFFFFF;
$l8 = $l17;
continue 1;
}
} while (false);
$l11 = (\is_int($v64 = $l8 + $l18) ? $v64 : __add64($l8, $l18));
$t238 = (($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t238) { break 3; }
do {
$t239 = (($l11 ^ \PHP_INT_MIN) < (262144 ^ \PHP_INT_MIN));
if ($t239) { break 1; }
if (($addr = $l1 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t240;
$l11 = (\is_int($v64 = $l8 + $l11) ? $v64 : __add64($l8, $l11));
$t241 = (($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t241) { break 3; }
$l10 = ($l1 + 688) & 0xFFFFFFFF;
F97::run(($l7 + 936) & 0xFFFFFFFF, $l11);
if (($addr = $l1 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t242;
F212::run(($l7 + 936) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $l12, $l8);
do {
if (($addr = $l1 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t244 = ($t243 === 0);
if ($t244) { break 1; }
F85::run($l12);
} while (false);
if (($addr = $l7 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t245);
if (($addr = $l7 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t246);
if (($addr = $l7 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t247);
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t249 = ($t248 !== 0);
if ($t249) { break 1; }
__storeI64($l7 + 464, 0);
__storeI64($l7 + 456, $l26);
__storeI32($l7 + 452, 0);
__storeI32($l7 + 448, $l9);
F503::run(($l7 + 448) & 0xFFFFFFFF, $l26, $l26, 1055508785);
if (($addr = $l7 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t250;
if (($addr = $l7 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t251;
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t252);
__storeI64($l4 + 8, $l8);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l9);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t253 = ($l26 === 0);
if ($t253) { break 1; }
F1945::run(($l7 + 8) & 0xFFFFFFFF, $l5, $l6, $l9);
do {
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t255 = ($t254 !== 1);
if ($t255) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t256;
$t257 = (($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t257) { break 3; }
F48::run(527754392, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t258 = __loadI32((($l9 + 72) & 0xFFFFFFFF));
$t259 = F2525::run($l1, $t258, $l9, $l23);
$l10 = $t259;
break 4;
} while (false);
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t260;
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t261;
F97::run(($l7 + 208) & 0xFFFFFFFF, __add64((((\is_int($v64 = $l11 + $l17) ? $v64 : __add64($l11, $l17))) << (4 & 63)), 16));
F98::run(($l7 + 208) & 0xFFFFFFFF, 1068451, 2);
$l8 = 0;
$l9 = 0;
if (($addr = $l7 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t262;
if (($addr = $l7 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t263;
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t264;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t265 = ($l11 !== $l8);
if ($t265) { break 1; }
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t266;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t267 = ($l17 === $l8);
if ($t267) { break 4; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1812::run(($l7 + 208) & 0xFFFFFFFF, 1246032, $l8, $t268);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$t269 = ($l18 === $l8);
if ($t269) { break 4; }
$t270 = __loadI6432U((($l12 + $l9) & 0xFFFFFFFF));
$t271 = __loadI32((($l10 + $l9) & 0xFFFFFFFF));
F1812::run(($l7 + 208) & 0xFFFFFFFF, 1246896, $t270, $t271);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
F98::run(($l7 + 208) & 0xFFFFFFFF, 1068101, 3);
if (($addr = $l1 + 856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1930::run($l13, $t272, ($l7 + 208) & 0xFFFFFFFF);
F97::run(($l7 + 184) & 0xFFFFFFFF, 128);
if (($addr = $l1 + 852) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F904::run(($l7 + 184) & 0xFFFFFFFF, 1246512, $t273);
do {
$t274 = (($l17 | $l11) === 0);
if ($t274) { break 1; }
if (($addr = $l1 + 856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F904::run(($l7 + 184) & 0xFFFFFFFF, 1244928, $t275);
} while (false);
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t277;
F2032::run(($l7 + 184) & 0xFFFFFFFF, 1246632, 1245312, (($l8 === 0)) ? 1298688 : $t276, $l8);
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t279;
F2032::run(($l7 + 184) & 0xFFFFFFFF, 1245504, 1245888, (($l8 === 0)) ? 1298688 : $t278, $l8);
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t281;
F2032::run(($l7 + 184) & 0xFFFFFFFF, 1245408, 1245672, (($l8 === 0)) ? 1298688 : $t280, $l8);
F98::run(($l7 + 184) & 0xFFFFFFFF, 1068101, 3);
if (($addr = $l1 + 860) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1930::run($l13, $t282, ($l7 + 184) & 0xFFFFFFFF);
F1125::run($l1);
F2185::run($l13);
__fill($__bloodpdfEngineM, $l13, 0, 72);
__storeI328($l1 + 866, 1);
__storeI64($l1 + 352, 1);
if (($addr = $l7 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t283);
if (($addr = $l7 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t284);
if (($addr = $l7 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t285);
if (($addr = $l7 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t286);
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t287);
if (($addr = $l7 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t288);
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t289);
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 56, $t290);
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t291);
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 88, $t292);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 80, $t293);
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 72, $t294);
$__bloodpdfEngineG0 = ($l7 + 960) & 0xFFFFFFFF;
return;
} while (false);
$t295 = __loadI32((($l9 + 72) & 0xFFFFFFFF));
$t296 = F2525::run($l1, $t295, ($l5 + (__mul32((($l8 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, $l23);
$l10 = $t296;
break 2;
} while (false);
F48::run(527754392, 232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t297 = __loadI32((($l9 + 72) & 0xFFFFFFFF));
$l12 = $t297;
$t298 = F74::run(($l7 + 256) & 0xFFFFFFFF, 4, 1055508785);
__storeI32($t298, $l12);
$t299 = F74::run(($l7 + 232) & 0xFFFFFFFF, 4, 1055508785);
__storeI32($t299, $l10);
do {
$t300 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$t301 = ($t300 === 0);
if ($t301) { break 1; }
$t302 = __loadI6432U($l9);
F85::run($t302);
} while (false);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
$l10 = ($l9 + 24) & 0xFFFFFFFF;
do {
$t303 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$t304 = ($t303 === 0);
if ($t304) { break 1; }
$t305 = __loadI6432U($l10);
F85::run($t305);
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
$l26 = (\is_int($v64 = $l26 + -1) ? $v64 : __add64($l26, -1));
$l9 = ($l9 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1380567668, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(527754392, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(846810778, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(846810778, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
F98::run($l9, 1068101, 3);
$t306 = F903::run($l13, $l9);
$l9 = $t306;
if (($addr = $l15 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t307;
$t308 = F74::run(($l7 + 328) & 0xFFFFFFFF, 4, 1055508785);
__storeI32($t308, $l10);
$t309 = F74::run(($l7 + 304) & 0xFFFFFFFF, 4, 1055508785);
__storeI32($t309, $l9);
F1125::run($l1);
continue 1;
}
}
}
