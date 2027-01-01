<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1068 {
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
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l4 = ($__bloodpdfEngineG0 - 704) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 256) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 648, $t0);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 640, $t1);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 632, $t2);
F670::run(($l4 + 232) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l4 + 624, $l5);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l4 + 616, $l6);
if (($addr = $l4 + 236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 612, $t5);
if (($addr = $l4 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
__storeI32($l4 + 608, $l7);
$l1 = 0;
do {
$l8 = (int)(($l5 < -6917529027641081856));
$t7 = ((($l8) ? (((($l5 >> 56) & 255)) & 31) : $l6) !== 4);
if ($t7) { break 1; }
$t8 = __loadI32((($l8) ? (($l4 + 608) & 0xFFFFFFFF) : $l7));
$l1 = (int)(($t8 === 1701736302));
} while (false);
do {
$t9 = ($l5 < 1);
if ($t9) { break 1; }
F64::run(($l4 + 608) & 0xFFFFFFFF);
} while (false);
$l8 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
$t10 = ($l1 === 0);
if ($t10) { break 1; }
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
__storeI328($l0, 1);
break 2;
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t13;
if (($addr = $l4 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t14;
$t15 = ($l6 !== 0);
if ($t15) { break 1; }
do {
$t16 = ($l5 < 1);
if ($t16) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l4 + 600, 0);
__storeI64($l4 + 592, 0);
__storeI64($l4 + 584, 0);
$l5 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t17 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
if (($addr = $l4 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t19;
$l1 = (((($l10 < -6917529027641081856)) ? (($l4 + 632) & 0xFFFFFFFF) : $t18) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l6 === $l5);
if ($t20) { break 2; }
$t21 = __loadI648U($l1);
$l11 = $t21;
$t22 = ((32 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t22) { break 3; }
$t23 = (((((__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0);
if ($t23) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
$t24 = ($l10 >= 1);
if ($t24) { break 4; }
break 5;
} while (false);
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ((31 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t26) { break 2; }
$l10 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l11 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = (int)(!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$t27 = $l12;
if ($t27) { break 8; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t28;
$t29 = ($l7 === 40);
if ($t29) { break 7; }
do {
$t30 = ($l7 > 32);
if ($t30) { break 1; }
$t31 = (((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1;
if ($t31) { break 8; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 < 1);
if ($t33) { break 3; }
break 2;
} while (false);
$t34 = ($l10 < 1);
if ($t34) { break 3; }
} while (false);
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 !== 0);
if ($t36) { break 1; }
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = __loadI6432U($l4 + 584);
F85::run($t39);
} while (false);
__storeI328($l0, 0);
break 5;
} while (false);
__storeI328($l0, 1);
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t40);
if (($addr = $l4 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t41);
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t42);
break 4;
} while (false);
$l10 = $l11;
} while (false);
F67::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF, $l5, $l10);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t43;
__storeI64($l4 + 480, $l5);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 472, $t44);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 464, $t45);
F670::run(($l4 + 184) & 0xFFFFFFFF, ($l4 + 464) & 0xFFFFFFFF);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t46;
__storeI64($l4 + 576, $l11);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 568, $t47);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 560, $t48);
do {
$t49 = ($l5 < 1);
if ($t49) { break 1; }
F64::run(($l4 + 464) & 0xFFFFFFFF);
} while (false);
do {
do {
$t50 = $l12;
if ($t50) { break 1; }
if (($addr = $l4 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (($t52 < -6917529027641081856)) ? (($l4 + 632) & 0xFFFFFFFF) : $t51;
$t53 = __loadI328U((($l7 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t54 = ($t53 === 40);
if ($t54) { break 2; }
} while (false);
do {
$t55 = ($l11 < 1);
if ($t55) { break 1; }
F64::run(($l4 + 560) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = ($t56 === 0);
if ($t57) { break 1; }
$t58 = __loadI6432U($l4 + 584);
F85::run($t58);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
$l1 = 1;
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l5 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l1 === 0);
if ($t61) { break 2; }
$t62 = !(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t62) { break 2; }
do {
do {
do {
$t63 = __loadI328U((($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t64 = ($t63 + 4294967256) & 0xFFFFFFFF;
if ($t64 === 0) { break 1; } elseif ($t64 === 1) { break 2; } else { break 3; }
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t65 = $l1;
if ($t65) { break 2; }
F45::run(980890993, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = __add64($l5, (((int)(($l1 !== 0)))));
continue 1;
}
} while (false);
F67::run(($l4 + 160) & 0xFFFFFFFF, ($l4 + 632) & 0xFFFFFFFF, $l10, $l5);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 456, $t66);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 448, $t67);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 440, $t68);
F65::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 440) & 0xFFFFFFFF);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t69;
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t70;
if (($addr = $l4 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t71;
if (($addr = $l4 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t72;
do {
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F64::run(($l4 + 440) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 552, $l10);
__storeI64($l4 + 544, $l13);
__storeI32($l4 + 540, $l1);
__storeI32($l4 + 536, $l7);
$l10 = ((int)((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))));
$t75 = F63::run(1229040, ($l4 + 560) & 0xFFFFFFFF);
$l1 = $t75;
do {
$t76 = ($l11 < 1);
if ($t76) { break 1; }
F64::run(($l4 + 560) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l5 + $l10) ? $v64 : __add64($l5, $l10));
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
$t77 = $l1;
if ($t77 === 0) { break 1; } elseif ($t77 === 1) { break 1; } elseif ($t77 === 2) { break 1; } elseif ($t77 === 3) { break 1; } elseif ($t77 === 4) { break 1; } elseif ($t77 === 5) { break 1; } elseif ($t77 === 6) { break 1; } elseif ($t77 === 7) { break 3; } elseif ($t77 === 8) { break 4; } elseif ($t77 === 9) { break 2; } else { break 5; }
} while (false);
F65::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t78;
__storeI64($l4 + 696, $l11);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t79;
__storeI64($l4 + 688, $l10);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 680, $t80);
do {
$l10 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l10;
$t81 = ($l10 !== 0);
if ($t81) { break 1; }
$l10 = 1;
$l13 = 4607182418800017408;
$t82 = ($l11 < 1);
if ($t82) { break 18; }
F64::run(($l4 + 680) & 0xFFFFFFFF);
break 18;
} while (false);
$t83 = F887::run(($l4 + 680) & 0xFFFFFFFF, 1246584);
$t84 = $t83 & 1;
if ($t84) { break 15; }
F889::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 680) & 0xFFFFFFFF);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t85;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t86;
if (($addr = $l4 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 >= 1);
if ($t88) { break 16; }
break 17;
} while (false);
F704::run(($l4 + 512) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI64($l4 + 504, 0);
__storeI64($l4 + 496, 0);
__storeI64($l4 + 488, 0);
if (($addr = $l4 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t91;
if (($addr = $l4 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t92;
if (($addr = $l4 + 512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t93;
$l12 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l7 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l13 === $l11);
if ($t94) { break 3; }
F1074::run(($l4 + 120) & 0xFFFFFFFF, $l1, $l3);
do {
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = ($t95 !== 1);
if ($t96) { break 1; }
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t97;
$t98 = F74::run(($l4 + 488) & 0xFFFFFFFF, 8, 1961781987);
__storeI64($t98, $l10);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t99 = F1092::run($l1, $l2);
$l10 = $t99;
$t100 = (($l10 & 255) !== 1);
if ($t100) { break 1; }
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l12 = (((($l10 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
F344::run($l7, $l13, $l14);
do {
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = ($t101 === 0);
if ($t102) { break 1; }
$t103 = __loadI6432U($l4 + 488);
F85::run($t103);
} while (false);
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 === 0);
if ($t105) { break 1; }
$t106 = __loadI6432U($l4 + 584);
F85::run($t106);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 < 1);
if ($t108) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 19;
} while (false);
F344::run($l7, $l13, $l14);
do {
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t109;
$t110 = (($l11 & 281474976710654) === 2);
if ($t110) { break 1; }
do {
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = ($t111 === 0);
if ($t112) { break 1; }
$t113 = __loadI6432U($l4 + 488);
F85::run($t113);
} while (false);
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t115 = ($t114 === 0);
if ($t115) { break 1; }
$t116 = __loadI6432U($l4 + 584);
F85::run($t116);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = ($t117 < 1);
if ($t118) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 19;
} while (false);
$l15 = 0.0;
do {
$t119 = (($l11 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t119) { break 1; }
do {
if (($addr = $l4 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t121 = __loadF64((($t120 + 16) & 0xFFFFFFFF));
$l15 = $t121;
$t122 = (((int)(($l15 >= (0.0)))) === 0);
if ($t122) { break 1; }
$t123 = ($l15 != (0.0));
if ($t123) { break 2; }
} while (false);
$l15 = 0.0;
} while (false);
do {
$t124 = ($l9 > 7);
if ($t124) { break 1; }
if (($addr = $l4 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t125;
$t126 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l16 = $t126;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t127;
do {
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 === 0);
if ($t129) { break 1; }
F85::run($l1);
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
__storeI32($l4 + 312, $l12);
__storeF64($l4 + 304, $l15);
__storeF64($l4 + 296, $l16);
__storeF64($l4 + 288, $l17);
__storeI328($l4 + 280, 9);
F2064::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 280) & 0xFFFFFFFF);
continue 18;
} while (false);
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t131 = ($t130 === 0);
if ($t131) { continue 17; }
$t132 = __loadI6432U($l4 + 488);
F85::run($t132);
continue 17;
} while (false);
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t133;
if (($addr = $l4 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t135 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t134) === 0);
if ($t135) { break 9; }
F886::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t136;
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t137;
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t139 = ($t138 >= 1);
if ($t139) { break 10; }
break 11;
} while (false);
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t140;
if (($addr = $l4 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t141) === 0);
if ($t142) { break 2; }
F1074::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 536) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t143;
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t144;
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t146 = ($t145 >= 1);
if ($t146) { break 3; }
break 4;
} while (false);
do {
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = ($t149 === 0);
if ($t150) { break 1; }
$t151 = __loadI6432U($l4 + 584);
F85::run($t151);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t153 = ($t152 < 1);
if ($t153) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 15;
} while (false);
$l15 = 0.0;
$t154 = ($l11 < 1);
if ($t154) { break 3; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
break 3;
} while (false);
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
$t155 = ($l11 !== 1);
if ($t155) { break 3; }
$l15 = \unpack('e', \pack('q', $l10))[1];
$t156 = ($l15 < (0.0));
if ($t156) { break 2; }
} while (false);
__storeF64($l4 + 328, $l15);
__storeI328($l4 + 320, 8);
F2064::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
continue 10;
} while (false);
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = ($t157 === 0);
if ($t158) { break 1; }
$t159 = __loadI6432U($l4 + 584);
F85::run($t159);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = ($t160 < 1);
if ($t161) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 === 0);
if ($t163) { break 1; }
$t164 = __loadI6432U($l4 + 584);
F85::run($t164);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t166 = ($t165 < 1);
if ($t166) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
$l10 = 0;
$t167 = ($l11 < 1);
if ($t167) { break 3; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
break 3;
} while (false);
F64::run(($l4 + 536) & 0xFFFFFFFF);
} while (false);
$t168 = ($l11 === 1);
if ($t168) { break 1; }
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t170 = ($t169 === 0);
if ($t170) { break 1; }
$t171 = __loadI6432U($l4 + 584);
F85::run($t171);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 < 1);
if ($t173) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 6;
} while (false);
__storeI64($l4 + 368, $l10);
__storeI328($l4 + 360, 7);
F2064::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF);
continue 4;
} while (false);
F67::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 680) & 0xFFFFFFFF, 0, (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1)));
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t174;
__storeI64($l4 + 672, $l11);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 664, $t175);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 656, $t176);
do {
if (($addr = $l4 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t178 = ($t177 < 1);
if ($t178) { break 1; }
F64::run(($l4 + 680) & 0xFFFFFFFF);
} while (false);
F889::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 656) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t179;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t180;
do {
$t181 = ($l11 < 1);
if ($t181) { break 1; }
F64::run(($l4 + 656) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
$l13 = 0;
$t182 = ($l14 !== 1);
if ($t182) { break 2; }
$l13 = \unpack('q', \pack('e', (__fdiv((\unpack('e', \pack('q', $l18))[1]), (100.0)))))[1];
$l10 = 1;
break 2;
} while (false);
F64::run(($l4 + 680) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t184 = ($t183 < 1);
if ($t184) { break 1; }
F64::run(($l4 + 536) & 0xFFFFFFFF);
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
$t185 = ($l10 !== 1);
if ($t185) { break 1; }
do {
$l15 = \unpack('e', \pack('q', $l13))[1];
$t186 = (((int)(($l15 < (0.0)))) === 0);
if ($t186) { break 1; }
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t188 = ($t187 === 0);
if ($t188) { break 1; }
$t189 = __loadI6432U($l4 + 584);
F85::run($t189);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t191 = ($t190 < 1);
if ($t191) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 12;
} while (false);
$l7 = 0;
$t192 = F372::run($l15, 0.0, 1.0);
$l16 = $t192;
$t193 = $l1;
if ($t193 === 0) { break 9; } elseif ($t193 === 1) { break 8; } elseif ($t193 === 2) { break 6; } elseif ($t193 === 3) { break 5; } elseif ($t193 === 4) { break 4; } elseif ($t193 === 5) { break 3; } else { break 2; }
} while (false);
do {
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t195 = ($t194 === 0);
if ($t195) { break 1; }
$t196 = __loadI6432U($l4 + 584);
F85::run($t196);
} while (false);
do {
if (($addr = $l4 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t198 = ($t197 < 1);
if ($t198) { break 1; }
F64::run(($l4 + 632) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
$l7 = 6;
break 5;
} while (false);
$l7 = 5;
break 6;
} while (false);
$l7 = 4;
break 5;
} while (false);
$l7 = 3;
break 2;
} while (false);
$l7 = 2;
} while (false);
$l16 = $l15;
break 2;
} while (false);
$l7 = 1;
} while (false);
__storeF64($l4 + 408, $l16);
__storeI328($l4 + 400, $l7);
F2064::run(($l4 + 584) & 0xFFFFFFFF, ($l4 + 400) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 704) & 0xFFFFFFFF;
}
}
