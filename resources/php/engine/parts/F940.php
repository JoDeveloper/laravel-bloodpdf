<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F940 {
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
$l5 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
__storeI64($l5 + 648, 0);
__storeI64($l5 + 640, 0);
__storeI64($l5 + 632, 0);
__storeI64($l5 + 608, 0);
__storeI64($l5 + 616, 0);
__storeI64($l5 + 624, 0);
__storeI64($l5 + 584, 0);
__storeI64($l5 + 592, 0);
__storeI64($l5 + 600, 0);
__storeI64($l5 + 560, 0);
__storeI64($l5 + 568, 0);
__storeI64($l5 + 576, 0);
__storeI64($l5 + 536, 0);
__storeI64($l5 + 544, 0);
__storeI64($l5 + 552, 0);
__storeI64($l5 + 528, 0);
__storeI64($l5 + 520, 0);
__storeI64($l5 + 512, 0);
__storeI64($l5 + 504, 0);
__storeI64($l5 + 496, 0);
__storeI64($l5 + 488, 0);
__storeI64($l5 + 480, 0);
__storeI328($l5 + 479, 0);
__storeI64($l5 + 448, 0);
__storeI64($l5 + 456, 0);
__storeI64($l5 + 464, 0);
__storeI64($l5 + 424, 0);
__storeI64($l5 + 432, 0);
__storeI64($l5 + 440, 0);
__storeI64($l5 + 400, 0);
__storeI64($l5 + 408, 0);
__storeI64($l5 + 416, 0);
__storeI64($l5 + 376, 0);
__storeI64($l5 + 384, 0);
__storeI64($l5 + 392, 0);
__storeI64($l5 + 368, 0);
__storeI64($l5 + 360, 0);
__storeI64($l5 + 352, 0);
__storeI64($l5 + 336, 0);
__storeI64($l5 + 344, 0);
__storeI64($l5 + 328, 0);
__storeI64($l5 + 320, 0);
F938::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l2, 1);
do {
do {
$t0 = __loadI648U($l5 + 48);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l7 = $l2 | 2147483648;
$l6 = 0;
$l8 = 0;
break 2;
} while (false);
$l8 = 1;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t2 = $l8;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 2; }
} while (false);
F133::run(($l5 + 320) & 0xFFFFFFFF, $l7);
$l8 = 1;
continue 2;
} while (false);
do {
do {
$t3 = ($l6 === $l4);
if ($t3) { break 1; }
$t4 = __loadI32((($l3 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t4;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
break 2;
} while (false);
F938::run(($l5 + 32) & 0xFFFFFFFF, $l1, $l2, 0);
do {
$t5 = __loadI648U($l5 + 32);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
F133::run(($l5 + 320) & 0xFFFFFFFF, $l2 | 3221225472);
} while (false);
$l9 = ($l1 + 1472) & 0xFFFFFFFF;
$l6 = 0;
if (($addr = $l5 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
$l11 = ($l5 + 91) & 0xFFFFFFFF;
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
do {
$t8 = ($l6 === $l10);
if ($t8) { break 1; }
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
if (($addr = $l5 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI32((($t9 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t10;
$t11 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) >= __s32(4294967295));
if ($t11) { break 2; }
F133::run(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 17;
} while (false);
do {
if (($addr = $l5 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI6432U($l5 + 320);
F85::run($t14);
} while (false);
F2440::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
do {
if (($addr = $l5 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadI6432U($l5 + 376);
F85::run($t17);
} while (false);
__storeI64($l5 + 240, 0);
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, 0);
if (($addr = $l5 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t18;
if (($addr = $l5 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t19;
$l6 = $l10;
if (($addr = $l5 + 448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t20;
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l6 === 0);
if ($t21) { break 3; }
__copy($__bloodpdfEngineM, ($l5 + 184) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2441::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 184) & 0xFFFFFFFF);
continue 1;
}
} while (false);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t22;
$l13 = $l8;
$t23 = !(($l13 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t23) { break 2; }
$l6 = $l4;
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t24;
$l7 = ($l2 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t25 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t26 = ($t25 + 4294967295) & 0xFFFFFFFF;
if ($t26 === 0) { break 2; } elseif ($t26 === 1) { break 1; } else { continue 17; }
} while (false);
F133::run(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 16;
} while (false);
F873::run(($l5 + 8) & 0xFFFFFFFF, $l9, $l8);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t27;
__storeI64($l5 + 312, $l14);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t28;
__storeI64($l5 + 304, $l6);
if (($addr = $l5 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 300, $t29);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t30;
__storeI32($l5 + 296, $l3);
do {
$t31 = F1353::run(($l5 + 296) & 0xFFFFFFFF);
$t32 = (($t31 & 1) === 0);
if ($t32) { break 1; }
$l6 = $l4;
$t33 = ($l14 < 1);
if ($t33) { continue 16; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
$l6 = $l4;
continue 16;
} while (false);
$l15 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t34;
$t35 = !(($l13 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t37 = __loadI32((($t36 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t37;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t38;
$t39 = !(($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t39) { break 3; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t40;
$l18 = ($l17 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t41;
$t42 = ($l19 !== 20);
if ($t42) { break 1; }
$l6 = $l4;
$t43 = ($l14 < 1);
if ($t43) { continue 16; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
$l6 = $l4;
continue 16;
} while (false);
do {
do {
do {
$l20 = (int)(($l14 < -6917529027641081856));
$l6 = ($l20) ? (((($l14 >> 56) & 255)) & 31) : $l6;
$t44 = ($l6 !== 7);
if ($t44) { break 1; }
$t45 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1054473, 7);
$t46 = ($t45 === 0);
if ($t46) { break 2; }
$t47 = ($l19 === 17);
if ($t47) { break 2; }
$t48 = ($l19 + 4294967281) & 0xFFFFFFFF;
if ($t48 === 0) { break 11; } elseif ($t48 === 1) { break 9; } else { break 15; }
} while (false);
$t49 = ($l19 !== 17);
if ($t49) { break 2; }
} while (false);
do {
$t50 = ($l14 < 1);
if ($t50) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$t51 = F74::run(($l5 + 632) & 0xFFFFFFFF, 4, 2714198241);
__storeI32($t51, $l8);
$l6 = $l4;
continue 16;
} while (false);
$t52 = ($l6 === 8);
if ($t52) { break 5; }
$t53 = ($l19 === 16);
if ($t53) { break 6; }
$t54 = ($l6 === 3);
if ($t54) { break 4; }
break 7;
} while (false);
$t55 = __loadI64(0 + 1298456);
$l6 = $t55;
$l12 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1)))) | ($l6 & -4294967296));
F954::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
__storeI6432(0 + 1298456, $l6);
if (($addr = $l5 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t56;
if (($addr = $l5 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t57;
$l6 = $l10;
if (($addr = $l5 + 424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t58;
$l8 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t59 = ($l6 === 0);
if ($t59) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 144) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2441::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t60 = __loadI64(0 + 1298456);
$l6 = $t60;
$l12 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1)))) | ($l6 & -4294967296));
F954::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
__storeI6432(0 + 1298456, $l6);
if (($addr = $l5 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t61;
if (($addr = $l5 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t62;
$l6 = $l10;
if (($addr = $l5 + 400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t63;
$l8 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l6 === 0);
if ($t64) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 104) & 0xFFFFFFFF, $l8, 40);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2441::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t65 = __loadI64(0 + 1298456);
$l6 = $t65;
$l12 = $l6 & 4294967295;
__storeI64(0 + 1298456, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1)))) | ($l6 & -4294967296));
F954::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
__storeI6432(0 + 1298456, $l6);
if (($addr = $l5 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t66);
if (($addr = $l5 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t67);
if (($addr = $l5 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t68);
if (($addr = $l5 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t69);
if (($addr = $l5 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 56, $t70);
if (($addr = $l5 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 64, $t71);
if (($addr = $l5 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 72, $t72);
if (($addr = $l5 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 80, $t73);
if (($addr = $l5 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 88, $t74);
if (($addr = $l5 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 112, $t75);
if (($addr = $l5 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 104, $t76);
if (($addr = $l5 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 96, $t77);
if (($addr = $l5 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 120, $t78);
if (($addr = $l5 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 128, $t79);
if (($addr = $l5 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 136, $t80);
if (($addr = $l5 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 168, $t81);
if (($addr = $l5 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 176, $t82);
if (($addr = $l5 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 184, $t83);
if (($addr = $l5 + 479) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t84;
if (($addr = $l5 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 208, $t85);
if (($addr = $l5 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 200, $t86);
if (($addr = $l5 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 192, $t87);
if (($addr = $l5 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t88);
if (($addr = $l5 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t89);
if (($addr = $l5 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t90);
if (($addr = $l5 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 160, $t91);
if (($addr = $l5 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 152, $t92);
if (($addr = $l5 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 144, $t93);
if (($addr = $l5 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 216, $t94);
__storeI328($l0 + 224, $l8);
$__bloodpdfEngineG0 = ($l5 + 656) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1357099120, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1357099120, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t95 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1055423, 3);
$t96 = ($t95 === 0);
if ($t96) { break 4; }
$t97 = ($l19 === 15);
if ($t97) { break 4; }
break 9;
} while (false);
$t98 = __loadI64((($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3));
$t99 = ($t98 === 8103505641675190115);
if ($t99) { break 1; }
$t100 = ($l19 !== 16);
if ($t100) { break 2; }
} while (false);
do {
$t101 = ($l14 < 1);
if ($t101) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l21 = ($l13 & 0xFFFFFFFF);
if (($addr = $l18 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t102;
$l23 = 0;
if (($addr = $l5 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t103;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t104;
$t105 = ($l7 === 4294967295);
if ($t105) { break 2; }
$l6 = $l7;
$t106 = !(($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t106) { break 5; }
$l3 = 0;
do {
$t107 = !(($l6 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t107) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t109 = __loadI32((($t108 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t109;
} while (false);
$t110 = ($l3 >= $l21);
if ($t110) { break 6; }
do {
$l19 = ($l2 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t111 = __loadI328U((($l19 + 26) & 0xFFFFFFFF));
$t112 = ($t111 !== 1);
if ($t112) { break 1; }
$l20 = ($l17 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t113 = F483::run($l9, $l7, 1239032);
$t114 = $t113 & 1;
if ($t114) { break 1; }
if (($addr = $l20 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t115 = \ord($__bloodpdfEngineM[$addr]);
$t116 = ($t115 !== 15);
if ($t116) { break 2; }
} while (false);
$l23 = 1;
$l24 = 1;
do {
$t117 = (($l22 & 255) === 2);
if ($t117) { break 1; }
if (($addr = $l20 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$l24 = (int)(($t118 === 2));
} while (false);
F2442::run($l9, $l7, $l20, $l3, $l24, 1, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
} while (false);
$l7 = ($l19 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t119 = $l23 & 1;
if ($t119) { break 1; }
F2442::run($l9, $l8, $l18, $l15, (int)((($l22 & 255) === 2)), 0, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
} while (false);
if (($addr = $l5 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t120;
$l12 = (\is_int($v64 = $l6 - $l13) ? $v64 : __sub64($l6, $l13));
$t121 = (($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t121) { break 5; }
$l6 = $l4;
$t122 = ($l12 === 0);
if ($t122) { continue 9; }
$t123 = F74::run(($l5 + 488) & 0xFFFFFFFF, 24, 2714198241);
$l8 = $t123;
__storeI32($l8 + 16, $l15);
__storeI64($l8 + 8, $l12);
__storeI64($l8, $l13);
do {
$t124 = F949::run($l18);
$t125 = $t124 & 1;
if ($t125) { break 1; }
$t126 = F943::run($l18);
$l8 = $t126;
$t127 = (($l22 & 255) === 2);
if ($t127) { break 1; }
$l6 = $l4;
$t128 = (($l8 & 1) === 0);
if ($t128) { continue 10; }
} while (false);
__storeI328($l5 + 479, 1);
$l6 = $l4;
continue 9;
} while (false);
$t129 = ($l19 !== 15);
if ($t129) { break 5; }
} while (false);
do {
$t130 = ($l14 < 1);
if ($t130) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
if (($addr = $l18 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t131 = \ord($__bloodpdfEngineM[$addr]);
F2442::run($l9, $l8, $l18, $l15, (int)(($t131 === 2)), 1, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
$l6 = $l4;
continue 7;
} while (false);
F48::run(1357099120, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1357099120, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1357099120, 283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t132 = ($l6 !== 5);
if ($t132) { break 1; }
$t133 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1059871, 5);
$l7 = (int)(($t133 === 0));
$l2 = 1;
break 2;
} while (false);
$l2 = 0;
$l7 = 0;
} while (false);
do {
do {
do {
do {
$t134 = F2443::run($l7, $l19, 11);
$t135 = (($t134 & 1) === 0);
if ($t135) { break 1; }
do {
$t136 = ($l14 < 1);
if ($t136) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
if (($addr = $l18 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t137 = \ord($__bloodpdfEngineM[$addr]);
$l7 = (int)(($t137 === 2));
F2444::run(($l5 + 272) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
if (($addr = $l5 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t139 = (((int)(($t138 === 0))) === 0);
if ($t139) { break 2; }
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 7);
if (($addr = $l5 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 64, $t140);
if (($addr = $l5 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 72, $t141);
if (($addr = $l5 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t142);
__storeI328($l5 + 101, $l7);
F2441::run(($l5 + 448) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 5;
} while (false);
$l7 = 0;
do {
$t143 = ($l2 === 0);
if ($t143) { break 1; }
$t144 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1050892, 5);
$l7 = (int)(($t144 === 0));
} while (false);
$t145 = F2443::run($l7, $l19, 12);
$t146 = (($t145 & 1) === 0);
if ($t146) { break 2; }
do {
$t147 = ($l14 < 1);
if ($t147) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
if (($addr = $l18 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t148 = \ord($__bloodpdfEngineM[$addr]);
$l7 = (int)(($t148 === 2));
F2444::run(($l5 + 248) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
if (($addr = $l5 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = (((int)(($t149 === 0))) === 0);
if ($t150) { break 3; }
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 9);
if (($addr = $l5 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 64, $t151);
if (($addr = $l5 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 72, $t152);
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t153);
__storeI328($l5 + 101, $l7);
F2441::run(($l5 + 400) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 4;
} while (false);
F2440::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 8);
if (($addr = $l5 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 64, $t154);
if (($addr = $l5 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 72, $t155);
if (($addr = $l5 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t156);
__storeI328($l5 + 101, $l7);
F2441::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 3;
} while (false);
$l7 = 0;
do {
$t157 = ($l2 === 0);
if ($t157) { break 1; }
$t158 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1050011, 5);
$l7 = (int)(($t158 === 0));
} while (false);
do {
$t159 = ($l14 < 1);
if ($t159) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
do {
do {
$t160 = $l7;
if ($t160) { break 1; }
if (($addr = $l18 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
$t162 = ($t161 !== 10);
if ($t162) { break 2; }
} while (false);
F2440::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
if (($addr = $l18 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t163 = \ord($__bloodpdfEngineM[$addr]);
$l7 = (int)(($t163 === 2));
F2444::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI328($l5 + 101, $l7);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 8);
F2441::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 3;
} while (false);
$l6 = $l4;
if (($addr = $l18 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t164 = \ord($__bloodpdfEngineM[$addr]);
$t165 = (($t164 & 6) === 2);
if ($t165) { continue 2; }
F133::run(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 2;
} while (false);
F2440::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 8);
if (($addr = $l5 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 64, $t166);
if (($addr = $l5 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 72, $t167);
if (($addr = $l5 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t168);
__storeI328($l5 + 101, $l7);
F2441::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
}
} while (false);
$l8 = 0;
continue 1;
}
}
}
