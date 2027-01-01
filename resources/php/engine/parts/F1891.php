<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1891 {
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
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__fill($__bloodpdfEngineM, ((($l2 + 456) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, 40);
__storeI64($l2 + 480, 4607182418800017408);
__storeI64($l2 + 456, 4607182418800017408);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l4) ? $l1 : $t2;
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$l8 = ((($l2 + 168) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l2 + 264) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ((($l2 + 360) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l11 = ((($l2 + 312) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l12 = ((($l2 + 312) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
$l4 = ($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l5 === $l3);
if ($t4) { break 3; }
do {
do {
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t5;
$l14 = ($l13 + 4294967287) & 0xFFFFFFFF;
$t6 = ($l14 > 23);
if ($t6) { break 1; }
$t7 = ((1 << ($l14 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t7) { break 2; }
} while (false);
$t8 = ($l13 === 44);
if ($t8) { break 1; }
$l15 = __s8_32($l13 & 255);
$l14 = $l4;
$l16 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = (($l16 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l16 = $l5;
break 4;
} while (false);
do {
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l13 = ($t10 + 4294967287) & 0xFFFFFFFF;
$t11 = ($l13 > 31);
if ($t11) { break 1; }
$t12 = ((1 << ($l13 & 31)) & 0xFFFFFFFF) & 2155872283;
if ($t12) { break 4; }
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 2;
} while (false);
break;
}
do {
do {
$t13 = (($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) <= __s32(4294967231));
if ($t13) { break 1; }
do {
do {
$t14 = ($l16 === $l5);
if ($t14) { break 1; }
$t15 = __loadI328S((($l6 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t16 = (($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= __s32(4294967231));
if ($t16) { break 2; }
} while (false);
__storeI64($l2 + 112, -5764607523034234880);
__storeI32($l2 + 100, 0);
__storeI32($l2 + 96, $l4);
__storeI64($l2 + 104, (\is_int($v64 = $l16 - $l3) ? $v64 : __sub64($l16, $l3)));
F1744::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 96) & 0xFFFFFFFF);
__storeI32($l2 + 436, 0);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t17;
__storeI64($l2 + 448, $l17);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t18;
__storeI64($l2 + 440, $l18);
if (($addr = $l2 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t19;
__storeI32($l2 + 432, $l15);
$l4 = ($l16 & 0xFFFFFFFF);
$l14 = ($l7 + $l4) & 0xFFFFFFFF;
$l4 = ($l6 + $l4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t20 = ($l5 === $l16);
if ($t20) { break 1; }
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l13 = ($t21 + 4294967287) & 0xFFFFFFFF;
$t22 = ($l13 > 31);
if ($t22) { break 1; }
$t23 = ((1 << ($l13 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t23) { break 3; }
$t24 = ($l13 === 31);
if ($t24) { break 2; }
} while (false);
$t25 = ($l17 < 1);
if ($t25) { break 8; }
F64::run(($l2 + 432) & 0xFFFFFFFF);
break 8;
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l3 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t26 = (($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t26) { break 1; }
$l19 = $l5;
break 2;
} while (false);
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 !== 41);
if ($t28) { break 2; }
$l19 = $l3;
} while (false);
F521::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l16, $l19, 1, 192324439);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t29;
__storeI64($l2 + 424, $l16);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t30;
__storeI64($l2 + 416, $l20);
if (($addr = $l2 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 412, $t31);
if (($addr = $l2 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t32;
__storeI32($l2 + 408, $l4);
$l3 = ((int)((($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))));
do {
do {
$l14 = (int)(($l17 < -6917529027641081856));
$l18 = __add64((($l14) ? (((($l17 >> 56) & 255)) & 31) : $l18), -5);
$t33 = ((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t33) { break 1; }
do {
do {
$t34 = ($l18 & 0xFFFFFFFF);
if ($t34 === 0) { break 2; } elseif ($t34 === 1) { break 1; } else { break 2; }
} while (false);
$t35 = F21::run(($l14) ? (($l2 + 432) & 0xFFFFFFFF) : $l15, 1057701, 6);
$t36 = $t35;
if ($t36) { break 2; }
$l21 = 1;
break 3;
} while (false);
$l21 = 1;
$l14 = ($l14) ? (($l2 + 432) & 0xFFFFFFFF) : $l15;
$t37 = F21::run($l14, 1050094, 5);
$t38 = ($t37 === 0);
if ($t38) { break 2; }
$t39 = F21::run($l14, 1049817, 5);
$t40 = ($t39 === 0);
if ($t40) { break 2; }
} while (false);
$l21 = 0;
} while (false);
$l3 = (\is_int($v64 = $l19 + $l3) ? $v64 : __add64($l19, $l3));
$l18 = 0;
__storeI64($l2 + 120, 0);
__storeI64($l2 + 128, 0);
__storeI64($l2 + 136, 0);
$l14 = (int)(($l16 < -6917529027641081856));
$l20 = ($l14) ? (((($l16 >> 56) & 255)) & 31) : $l20;
$l13 = ($l14) ? (($l2 + 408) & 0xFFFFFFFF) : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = !(($l18 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t41) { break 8; }
F1885::run(($l2 + 552) & 0xFFFFFFFF, ($l2 + 408) & 0xFFFFFFFF, $l18);
if (($addr = $l2 + 552) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = ($t42 !== 1);
if ($t43) { break 8; }
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t44;
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t45;
$l18 = ((($l19 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN))) ? $l20 : $l19;
$l15 = ($l19 & 0xFFFFFFFF);
$l4 = ($l13 + $l15) & 0xFFFFFFFF;
$l16 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t46 = ($l18 === $l16);
if ($t46) { break 1; }
do {
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t47;
$t48 = ($l14 < 65);
if ($t48) { break 1; }
$t49 = ($l14 < 91);
if ($t49) { break 4; }
$t50 = (((($l14 + 4294967199) & 0xFFFFFFFF) & 255) >= 26);
if ($t50) { break 2; }
break 4;
} while (false);
$t51 = ($l14 === 37);
if ($t51) { break 3; }
} while (false);
$l18 = $l16;
} while (false);
do {
do {
do {
do {
$t52 = !(($l19 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t52) { break 1; }
$t53 = (($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t53) { break 2; }
$l4 = ($l13 + $l15) & 0xFFFFFFFF;
$t54 = __loadI328S($l4);
$t55 = (($t54 >= 0x80000000 ? $t54 - 0x100000000 : $t54) <= __s32(4294967231));
if ($t55) { break 3; }
do {
$t56 = ($l18 === $l20);
if ($t56) { break 1; }
$t57 = __loadI328S((($l13 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t58 = (($t57 >= 0x80000000 ? $t57 - 0x100000000 : $t57) <= __s32(4294967231));
if ($t58) { break 5; }
} while (false);
__storeI64($l2 + 520, -5764607523034234880);
__storeI32($l2 + 508, 0);
__storeI32($l2 + 504, $l4);
__storeI64($l2 + 512, (\is_int($v64 = $l18 - $l19) ? $v64 : __sub64($l18, $l19)));
F1744::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 504) & 0xFFFFFFFF);
__storeI32($l2 + 532, 0);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t59;
__storeI64($l2 + 544, $l16);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t60;
__storeI64($l2 + 536, $l19);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t61;
__storeI32($l2 + 528, $l4);
$l14 = (int)(($l16 < -6917529027641081856));
$l19 = ($l14) ? (((($l16 >> 56) & 255)) & 31) : $l19;
do {
do {
do {
do {
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t63 = $l21 & ((int)(($t62 === 0)));
if ($t63) { break 1; }
$l15 = 0;
do {
$t64 = ($l19 !== 2);
if ($t64) { break 1; }
$l4 = ($l14) ? (($l2 + 528) & 0xFFFFFFFF) : $l4;
if (($addr = $l4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 === 29808);
if ($t66) { break 3; }
if (($addr = $l4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 === 28265);
if ($t68) { break 4; }
if (($addr = $l4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t70 = ($t69 === 28003);
if ($t70) { break 5; }
if (($addr = $l4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($t71 === 28013));
} while (false);
do {
$t72 = ($l16 < 1);
if ($t72) { break 1; }
F64::run(($l2 + 528) & 0xFFFFFFFF);
} while (false);
$l22 = ($l15) ? ($l22 * (3.7795275590551185)) : $l22;
break 5;
} while (false);
$l15 = 0;
do {
do {
$l19 = (\is_int($v64 = $l19 + -3) ? $v64 : __add64($l19, -3));
$t73 = ((1 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t73) { break 1; }
do {
do {
$t74 = ($l19 & 0xFFFFFFFF);
if ($t74 === 0) { break 1; } elseif ($t74 === 1) { break 2; } else { break 1; }
} while (false);
$t75 = F21::run(($l14) ? (($l2 + 528) & 0xFFFFFFFF) : $l4, 1059863, 3);
$t76 = $t75;
if ($t76) { break 2; }
do {
$t77 = ($l16 < 1);
if ($t77) { break 1; }
F64::run(($l2 + 528) & 0xFFFFFFFF);
} while (false);
$l22 = $l22 * (57.29577951308232);
break 7;
} while (false);
$l4 = ($l14) ? (($l2 + 528) & 0xFFFFFFFF) : $l4;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 === 1852994932);
if ($t79) { break 2; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($t80 === 1684107879));
} while (false);
do {
$t81 = ($l16 < 1);
if ($t81) { break 1; }
F64::run(($l2 + 528) & 0xFFFFFFFF);
} while (false);
$l22 = ($l15) ? ($l22 * (0.9)) : $l22;
break 5;
} while (false);
do {
$t82 = ($l16 < 1);
if ($t82) { break 1; }
F64::run(($l2 + 528) & 0xFFFFFFFF);
} while (false);
$l22 = $l22 * (360.0);
break 4;
} while (false);
do {
$t83 = ($l16 < 1);
if ($t83) { break 1; }
F64::run(($l2 + 528) & 0xFFFFFFFF);
} while (false);
$l22 = $l22 * (1.3333333333333333);
break 3;
} while (false);
do {
$t84 = ($l16 < 1);
if ($t84) { break 1; }
F64::run(($l2 + 528) & 0xFFFFFFFF);
} while (false);
$l22 = $l22 * (96.0);
break 2;
} while (false);
do {
$t85 = ($l16 < 1);
if ($t85) { break 1; }
F64::run(($l2 + 528) & 0xFFFFFFFF);
} while (false);
$l22 = $l22 * (37.79527559055118);
} while (false);
$t86 = F74::run(($l2 + 120) & 0xFFFFFFFF, 8, 575607891);
__storeF64($t86, $l22);
continue 6;
} while (false);
F48::run(287803945, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(287803945, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(287803945, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
break;
}
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
continue 1;
}
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
} while (false);
F52::run(96162219, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(96162219, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t87;
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t88;
if (($addr = $l2 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t89;
$t90 = F63::run(1225488, ($l2 + 432) & 0xFFFFFFFF);
$l14 = $t90;
do {
$t91 = ($l17 < 1);
if ($t91) { break 1; }
F64::run(($l2 + 432) & 0xFFFFFFFF);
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
$t92 = $l14;
if ($t92 === 0) { break 8; } elseif ($t92 === 1) { break 9; } elseif ($t92 === 2) { break 10; } elseif ($t92 === 3) { break 1; } elseif ($t92 === 4) { break 2; } elseif ($t92 === 5) { break 3; } elseif ($t92 === 6) { break 4; } elseif ($t92 === 7) { break 5; } elseif ($t92 === 8) { break 6; } elseif ($t92 === 9) { break 7; } else { break 11; }
} while (false);
do {
$t93 = ($l16 === 0);
if ($t93) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t94;
do {
$t95 = ($l18 === 0);
if ($t95) { break 1; }
F85::run($l4);
} while (false);
$t96 = F1757::run($l22 * (0.017453292519943295));
$l22 = $t96;
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI64($l2 + 336, 4607182418800017408);
__storeF64($l2 + 328, $l22);
__storeI64($l2 + 320, 0);
break 24;
} while (false);
$t97 = ($l18 === 0);
if ($t97) { break 22; }
F85::run($l4);
break 22;
} while (false);
do {
$t98 = ($l16 === 0);
if ($t98) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t99;
do {
$t100 = ($l18 === 0);
if ($t100) { break 1; }
F85::run($l4);
} while (false);
$t101 = F1757::run($l22 * (0.017453292519943295));
$l22 = $t101;
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI64($l2 + 336, 4607182418800017408);
__storeI64($l2 + 328, 0);
__storeF64($l2 + 320, $l22);
break 23;
} while (false);
$t102 = ($l18 === 0);
if ($t102) { break 21; }
F85::run($l4);
break 21;
} while (false);
$t103 = ((5 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t103) { break 9; }
$t104 = ($l18 === 0);
if ($t104) { break 20; }
F85::run($l4);
break 20;
} while (false);
do {
$t105 = ($l16 === 0);
if ($t105) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t106;
do {
$t107 = ($l18 === 0);
if ($t107) { break 1; }
F85::run($l4);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l2 + 312, 4607182418800017408);
__storeI64($l2 + 352, 0);
__storeF64($l2 + 344, $l22);
__storeI64($l2 + 336, 4607182418800017408);
break 22;
} while (false);
$t108 = ($l18 === 0);
if ($t108) { break 19; }
F85::run($l4);
break 19;
} while (false);
do {
$t109 = ($l16 === 0);
if ($t109) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t110;
do {
$t111 = ($l18 === 0);
if ($t111) { break 1; }
F85::run($l4);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l2 + 312, 4607182418800017408);
__storeF64($l2 + 352, $l22);
__storeI64($l2 + 344, 0);
__storeI64($l2 + 336, 4607182418800017408);
break 21;
} while (false);
$t112 = ($l18 === 0);
if ($t112) { break 18; }
F85::run($l4);
break 18;
} while (false);
do {
$t113 = ($l16 === 0);
if ($t113) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t114;
do {
$t115 = ($l18 === 0);
if ($t115) { break 1; }
F85::run($l4);
} while (false);
__fill($__bloodpdfEngineM, $l12, 0, 40);
__storeI64($l2 + 336, 4607182418800017408);
__storeF64($l2 + 312, $l22);
break 20;
} while (false);
$t116 = ($l18 === 0);
if ($t116) { break 17; }
F85::run($l4);
break 17;
} while (false);
do {
$t117 = ($l16 === 0);
if ($t117) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t118;
do {
$t119 = ($l18 === 0);
if ($t119) { break 1; }
F85::run($l4);
} while (false);
__fill($__bloodpdfEngineM, $l12, 0, 40);
__storeF64($l2 + 336, $l22);
break 18;
} while (false);
$t120 = ($l18 === 0);
if ($t120) { break 16; }
F85::run($l4);
break 16;
} while (false);
$t121 = ($l16 === 0);
if ($t121) { break 14; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t122;
$t123 = ($l16 === 1);
if ($t123) { break 11; }
$t124 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$l23 = $t124;
$t125 = (((int)(($l18 === 0))) === 0);
if ($t125) { break 12; }
break 13;
} while (false);
$t126 = ($l16 === 0);
if ($t126) { break 9; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t127;
$t128 = ($l16 === 1);
if ($t128) { break 6; }
$t129 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$l23 = $t129;
$t130 = (((int)(($l18 === 0))) === 0);
if ($t130) { break 7; }
break 8;
} while (false);
$t131 = ($l16 === 0);
if ($t131) { break 4; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1887::run(($l2 + 32) & 0xFFFFFFFF, $t132 * (0.017453292519943295));
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t133;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t134;
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeF64($l2 + 384, $l23);
__storeF64($l2 + 368, $l22);
__storeF64($l2 + 360, $l23);
__storeF64($l2 + 376, -$l22);
$t135 = !((2 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t135) { break 3; }
__storeI64($l9, 0);
__storeI64($l9 + 8, 0);
__storeI64($l2 + 288, 4607182418800017408);
__storeI64($l2 + 264, 4607182418800017408);
$t136 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
$l22 = $t136;
__storeF64($l2 + 304, $l22);
$t137 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$l23 = $t137;
__storeF64($l2 + 296, $l23);
$l23 = -$l23;
F1429::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
do {
$t138 = ($l18 === 0);
if ($t138) { break 1; }
F85::run($l4);
} while (false);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
__copy($__bloodpdfEngineM, ($l2 + 216) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 48);
__storeF64($l2 + 208, -$l22);
__storeF64($l2 + 200, $l23);
__storeI64($l2 + 192, 4607182418800017408);
__storeI64($l2 + 168, 4607182418800017408);
F1429::run(($l2 + 312) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, ($l2 + 168) & 0xFFFFFFFF);
break 15;
} while (false);
$t139 = ($l18 === 0);
if ($t139) { break 12; }
F85::run($l4);
break 12;
} while (false);
$t140 = __loadF64((($l4 + 40) & 0xFFFFFFFF));
$l22 = $t140;
$t141 = __loadF64((($l4 + 32) & 0xFFFFFFFF));
$l23 = $t141;
$t142 = __loadF64((($l4 + 24) & 0xFFFFFFFF));
$l24 = $t142;
$t143 = __loadF64((($l4 + 16) & 0xFFFFFFFF));
$l25 = $t143;
$t144 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$l26 = $t144;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t145;
do {
$t146 = ($l18 === 0);
if ($t146) { break 1; }
F85::run($l4);
} while (false);
__storeF64($l2 + 352, $l22);
__storeF64($l2 + 344, $l23);
__storeF64($l2 + 336, $l24);
__storeF64($l2 + 328, $l25);
__storeF64($l2 + 320, $l26);
__storeF64($l2 + 312, $l27);
break 13;
} while (false);
do {
$t147 = ($l18 === 0);
if ($t147) { break 1; }
F85::run($l4);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 312) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF, 48);
break 12;
} while (false);
$t148 = ($l18 === 0);
if ($t148) { break 9; }
F85::run($l4);
break 9;
} while (false);
$l23 = $l22;
$t149 = ($l18 === 0);
if ($t149) { break 2; }
} while (false);
F85::run($l4);
} while (false);
__fill($__bloodpdfEngineM, $l12, 0, 40);
__storeF64($l2 + 336, $l23);
__storeF64($l2 + 312, $l22);
break 8;
} while (false);
$t150 = ($l18 === 0);
if ($t150) { break 5; }
F85::run($l4);
break 5;
} while (false);
$l23 = 0.0;
$t151 = ($l18 === 0);
if ($t151) { break 2; }
} while (false);
F85::run($l4);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI64($l2 + 312, 4607182418800017408);
__storeF64($l2 + 352, $l23);
__storeF64($l2 + 344, $l22);
__storeI64($l2 + 336, 4607182418800017408);
break 4;
} while (false);
$t152 = ($l18 === 0);
if ($t152) { break 1; }
F85::run($l4);
} while (false);
__fill($__bloodpdfEngineM, $l12, 0, 40);
__storeI64($l2 + 336, 4607182418800017408);
} while (false);
__storeI64($l2 + 312, 4607182418800017408);
} while (false);
F1429::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 456) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l2 + 456) & 0xFFFFFFFF, ($l2 + 120) & 0xFFFFFFFF, 48);
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l2 + 456) & 0xFFFFFFFF, 48);
$__bloodpdfEngineG0 = ($l2 + 576) & 0xFFFFFFFF;
}
}
