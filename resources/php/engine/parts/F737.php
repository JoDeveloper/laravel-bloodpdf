<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F737 {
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
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l4 = ($__bloodpdfEngineG0 - 1200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
do {
do {
$t2 = $l3 & 1;
if ($t2) { break 1; }
$t3 = ($l6 === 0);
if ($t3) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ((((($l6 & 0xFFFFFFFF)) + ((($l5 < -6917529027641081856)) ? $l2 : $t4)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l8 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 0);
if ($t5) { break 2; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t6;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t7 = ($l9 !== 62);
if ($t7) { continue 1; }
break 3;
}
} while (false);
$l8 = 0;
} while (false);
do {
if (($addr = $l1 + 796) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 1; }
do {
$t10 = $l3 & 1;
if ($t10) { break 1; }
$t11 = (($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t11) { break 2; }
} while (false);
__storeI328($l1 + 796, 1);
$t12 = (($l6 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = (($l5 < -6917529027641081856)) ? $l2 : $t13;
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 239);
if ($t15) { break 1; }
$t16 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t17 = ($t16 !== 187);
if ($t17) { break 1; }
$t18 = __loadI328U((($l7 + 2) & 0xFFFFFFFF));
$t19 = ($t18 !== 191);
if ($t19) { break 1; }
__storeI64($l1 + 752, 3);
} while (false);
$l10 = ($l0 + 24) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l6 + -2) ? $v64 : __add64($l6, -2));
$l12 = (\is_int($v64 = $l6 + -32) ? $v64 : __add64($l6, -32));
$l13 = ($l1 + 512) & 0xFFFFFFFF;
$l14 = ($l1 + 624) & 0xFFFFFFFF;
$l15 = ($l1 + 488) & 0xFFFFFFFF;
$l16 = ($l1 + 72) & 0xFFFFFFFF;
$l17 = ($l1 + 24) & 0xFFFFFFFF;
$l18 = ($l1 + 48) & 0xFFFFFFFF;
$l19 = ($l1 + 344) & 0xFFFFFFFF;
$l20 = ($l1 + 368) & 0xFFFFFFFF;
$l21 = ($l1 + 728) & 0xFFFFFFFF;
$l22 = ($l1 + 572) & 0xFFFFFFFF;
$l23 = ($l1 + 576) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = (($l5 < -6917529027641081856)) ? $l2 : $t20;
$l25 = ($l24 + 2) & 0xFFFFFFFF;
$l26 = ($l24 + 1) & 0xFFFFFFFF;
$l27 = ($l24 + 11) & 0xFFFFFFFF;
$l28 = ((((($l6 & 0xFFFFFFFF)) + $l24) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l29 = (($l4 + 1152) & 0xFFFFFFFF) | 4;
$l30 = (($l4 + 1176) & 0xFFFFFFFF) | 4;
if (($addr = $l1 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t21;
do {
do {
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
$t22 = (($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$l6 = $l31;
break 2;
} while (false);
$l32 = ($l31 & 0xFFFFFFFF);
$l7 = ($l24 + $l32) & 0xFFFFFFFF;
$l33 = 0;
$l5 = $l31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t23 = ($l6 !== $l5);
if ($t23) { break 1; }
$l5 = $l6;
break 3;
} while (false);
do {
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t24;
$t25 = ($l9 === 38);
if ($t25) { break 1; }
$t26 = ($l9 === 60);
if ($t26) { break 4; }
break 2;
} while (false);
$l33 = 1;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
do {
$t27 = !(($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
do {
do {
do {
$l34 = $l3 & 1;
$t28 = $l34;
if ($t28) { break 1; }
$t29 = ($l5 === $l6);
if ($t29) { break 2; }
} while (false);
if (($addr = $l1 + 584) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t30;
$l35 = $l5;
break 2;
} while (false);
$l35 = $l6;
do {
$t31 = (($l33 & 1) === 0);
if ($t31) { break 1; }
$l36 = (__ltu64(((\is_int($v64 = $l31 + 32) ? $v64 : __add64($l31, 32))), $l6)) ? $l12 : $l31;
$l7 = $l28;
$l35 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = !(($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t32) { break 2; }
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l37 = $t33;
$l9 = ($l37 + 4294967287) & 0xFFFFFFFF;
$t34 = ($l9 > 29);
if ($t34) { break 1; }
$t35 = ((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t35) { break 3; }
$t36 = ($l9 === 29);
if ($t36) { break 4; }
} while (false);
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t37 = ($l37 !== 59);
if ($t37) { continue 1; }
break;
}
} while (false);
$l35 = $l6;
} while (false);
if (($addr = $l1 + 584) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t38;
$t39 = !(($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t39) { break 1; }
$t40 = (($l7 & 1) === 0);
if ($t40) { break 1; }
$l36 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$t41 = __loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l35 = (($t41 === 13)) ? $l36 : $l35;
$l7 = 1;
} while (false);
do {
$t42 = !(($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t42) { break 1; }
$t43 = (($l7 & 1) === 0);
if ($t43) { break 1; }
__storeI328($l1 + 584, 0);
do {
do {
$t44 = __loadI328U((($l24 + $l32) & 0xFFFFFFFF));
$l7 = $t44;
$t45 = ($l7 !== 13);
if ($t45) { break 1; }
$l36 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
$t46 = (($l36 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t46) { break 2; }
$l31 = $l36;
break 3;
} while (false);
$l31 = __add64($l31, (((int)(($l7 === 10)))));
break 2;
} while (false);
$t47 = __loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = (($t47 === 10)) ? ((\is_int($v64 = $l31 + 2) ? $v64 : __add64($l31, 2))) : $l36;
} while (false);
do {
$t48 = !(($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t48) { break 1; }
F2529::run($l1, $l2, $l31, $l35, $l33);
} while (false);
$t49 = $l34;
if ($t49) { break 1; }
$t50 = !(($l35 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t50) { break 1; }
__storeI328($l0, 0);
__storeI64($l1 + 752, $l35);
break 18;
} while (false);
do {
$t51 = (($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t51) { break 1; }
$l6 = $l5;
break 2;
} while (false);
__storeI328($l1 + 584, 0);
$l35 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
do {
$t52 = $l3 & 1;
if ($t52) { break 1; }
$l7 = 0;
do {
$l9 = (int)(!(($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$t53 = $l9;
if ($t53) { break 1; }
$t54 = __loadI328U((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t54;
$t55 = !(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t55) { break 1; }
$t56 = (($l7 & 255) === 47);
if ($t56) { break 2; }
} while (false);
do {
$l31 = (\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3));
$l33 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$t57 = $l33;
if ($t57) { break 1; }
$t58 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t59 = ($t58 !== 62);
if ($t59) { break 1; }
$l7 = $l7 & 255;
$t60 = ((int)(($l7 !== 63))) & ((int)(($l7 !== 33)));
if ($t60) { break 2; }
} while (false);
$t61 = $l9;
if ($t61) { break 17; }
do {
do {
do {
$l38 = ($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t62 = __loadI328S($l38);
$l34 = $t62;
$t63 = ($l34 !== 33);
if ($t63) { break 1; }
do {
$t64 = $l33;
if ($t64) { break 1; }
$t65 = __loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t66 = ($t65 !== 45);
if ($t66) { break 1; }
$t67 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t68 = ($t67 !== 45);
if ($t68) { break 1; }
F1934::run(($l4 + 432) & 0xFFFFFFFF, $l2, 1248168, (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4)));
if (($addr = $l4 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = (($t70 === 0)) ? $t69 : $l6;
$l36 = (\is_int($v64 = $l31 + 3) ? $v64 : __add64($l31, 3));
$t71 = (($l36 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t71) { break 4; }
$t72 = (($l6 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t72) { break 21; }
break 5;
} while (false);
do {
$t73 = !__ltu64(((\is_int($v64 = $l5 + 8) ? $v64 : __add64($l5, 8))), $l6);
if ($t73) { break 1; }
$t74 = F2286::run($l2, $l5, 1248240);
$t75 = (($t74 & 1) === 0);
if ($t75) { break 1; }
F1934::run(($l4 + 448) & 0xFFFFFFFF, $l2, 1247808, (\is_int($v64 = $l5 + 9) ? $v64 : __add64($l5, 9)));
if (($addr = $l4 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = (($t77 === 0)) ? $t76 : $l6;
$l36 = (\is_int($v64 = $l31 + 3) ? $v64 : __add64($l31, 3));
$t78 = (($l36 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t78) { break 3; }
$t79 = (($l6 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t79) { break 21; }
break 5;
} while (false);
$t80 = $l33;
if ($t80) { break 20; }
do {
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$t82 = ($t81 !== 91);
if ($t82) { break 1; }
$t83 = !__ltu64(((\is_int($v64 = $l5 + 9) ? $v64 : __add64($l5, 9))), $l6);
if ($t83) { break 21; }
} while (false);
$l31 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = !(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t84) { break 21; }
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t85;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t86 = ($l9 !== 62);
if ($t86) { continue 1; }
break 5;
}
} while (false);
do {
$t87 = (($l34 & 4294967279) !== 47);
if ($t87) { break 1; }
$l31 = (\is_int($v64 = $l11 - $l5) ? $v64 : __sub64($l11, $l5));
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t88 = ($l31 === 0);
if ($t88) { break 21; }
$l31 = (\is_int($v64 = $l31 + -1) ? $v64 : __add64($l31, -1));
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t89;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t90 = ($l9 !== 62);
if ($t90) { continue 1; }
break 5;
}
} while (false);
$t91 = ((((($l34 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t91) { break 3; }
$l7 = $l38;
$l31 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t92 = !(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t92) { break 20; }
do {
$t93 = __loadI328S($l7);
$l37 = $t93;
$t94 = F2287::run($l37);
$t95 = $t94 & 1;
if ($t95) { break 1; }
$l9 = 0;
$l36 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t96 = !(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t96) { break 22; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t97;
do {
do {
$l32 = $l9 & 255;
$t98 = ($l32 === 0);
if ($t98) { break 1; }
$l9 = (($l33 === $l32)) ? 0 : $l9;
break 2;
} while (false);
do {
$t99 = ($l33 === 34);
if ($t99) { break 1; }
$t100 = ($l33 === 39);
if ($t100) { break 1; }
do {
$t101 = ($l33 === 62);
if ($t101) { break 1; }
$l9 = 0;
break 3;
} while (false);
$l31 = (\is_int($v64 = $l31 - $l35) ? $v64 : __sub64($l31, $l35));
$t102 = ((8 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t102) { break 8; }
$t103 = (((1 << ($l31 & 63)) & 352) === 0);
if ($t103) { break 8; }
do {
do {
$t104 = (($l34 >= 0x80000000 ? $l34 - 0x100000000 : $l34) <= __s32(4294967231));
if ($t104) { break 1; }
$t105 = (($l37 >= 0x80000000 ? $l37 - 0x100000000 : $l37) <= __s32(4294967231));
if ($t105) { break 2; }
F642::run(($l4 + 504) & 0xFFFFFFFF, $l38, $l31, 3546845631);
if (($addr = $l4 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t106;
__storeI64($l4 + 1168, $l39);
if (($addr = $l4 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1160, $t107);
if (($addr = $l4 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1152, $t108);
F670::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t109;
__storeI64($l4 + 1192, $l31);
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t110;
__storeI64($l4 + 1184, $l40);
if (($addr = $l4 + 484) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 1180, $t111);
if (($addr = $l4 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t112;
__storeI32($l4 + 1176, $l7);
do {
$t113 = ($l39 < 1);
if ($t113) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$l9 = (int)(($l31 < -6917529027641081856));
$l39 = __add64((($l9) ? (((($l31 >> 56) & 255)) & 31) : $l40), -5);
$t114 = ((1 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t114) { break 1; }
do {
do {
$t115 = ($l39 & 0xFFFFFFFF);
if ($t115 === 0) { break 1; } elseif ($t115 === 1) { break 2; } else { break 1; }
} while (false);
$t116 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1058343, 5);
$t117 = $t116;
if ($t117) { break 2; }
break 3;
} while (false);
$t118 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l7, 1050824, 6);
$t119 = ($t118 === 0);
if ($t119) { break 2; }
} while (false);
$t120 = F2530::run(($l4 + 1176) & 0xFFFFFFFF);
$t121 = (($t120 & 1) === 0);
if ($t121) { break 2; }
} while (false);
$l39 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
F2531::run(($l4 + 464) & 0xFFFFFFFF, $l2, $l39, ($l4 + 1176) & 0xFFFFFFFF);
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t122;
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t123;
do {
$t124 = ($l31 < 1);
if ($t124) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
$t125 = !(($l39 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t125) { break 27; }
$t126 = (($l6 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t126) { break 27; }
$t127 = (($l40 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t127) { break 11; }
break 27;
} while (false);
$t128 = ($l31 < 1);
if ($t128) { break 10; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
break 10;
} while (false);
F52::run(1773422815, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1773422815, 305);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l33;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
continue 1;
}
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
continue 1;
}
} while (false);
F45::run(1773422815, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1773422815, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = (($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t129) { break 2; }
F2532::run($l1);
} while (false);
__storeI64($l1 + 752, $l6);
$t130 = (($l3 & 1) === 0);
if ($t130) { break 2; }
__storeI328($l0, 2);
break 16;
} while (false);
$l32 = ($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t131 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t131;
do {
$l31 = (\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3));
$l9 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$t132 = $l9;
if ($t132) { break 1; }
$t133 = ($l7 !== 33);
if ($t133) { break 1; }
$t134 = __loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t135 = ($t134 !== 45);
if ($t135) { break 1; }
$t136 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t137 = ($t136 !== 45);
if ($t137) { break 1; }
$l31 = (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4));
F1934::run(($l4 + 8) & 0xFFFFFFFF, $l2, 1248168, $l31);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($t139 === 0)) ? $t138 : $l6;
F2533::run($l1, $l2, $l31, $l5);
$l31 = (\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3));
$t140 = (($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t140) { break 3; }
$l31 = ((($l6 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l6 : $l31;
continue 14;
} while (false);
do {
do {
do {
do {
$t141 = !__ltu64(((\is_int($v64 = $l5 + 8) ? $v64 : __add64($l5, 8))), $l6);
if ($t141) { break 1; }
$t142 = ($l7 !== 33);
if ($t142) { break 1; }
$t143 = F2286::run($l2, $l5, 1248240);
$t144 = (($t143 & 1) === 0);
if ($t144) { break 2; }
$l31 = (\is_int($v64 = $l5 + 9) ? $v64 : __add64($l5, 9));
F1934::run(($l4 + 24) & 0xFFFFFFFF, $l2, 1247808, $l31);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($t146 === 0)) ? $t145 : $l6;
do {
do {
do {
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t149 = ((int)(($t147 !== 0))) & ((int)(($t148 === 0)));
if ($t149) { break 1; }
if (($addr = $l1 + 552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 === 0);
if ($t151) { break 2; }
} while (false);
F2529::run($l1, $l2, $l31, $l5, 0);
break 2;
} while (false);
F2533::run($l1, $l2, $l31, $l5);
} while (false);
$l31 = (\is_int($v64 = $l5 + 3) ? $v64 : __add64($l5, 3));
$t152 = (($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t152) { break 7; }
$l31 = ((($l6 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN))) ? $l6 : $l31;
continue 17;
} while (false);
$t153 = ($l7 === 63);
if ($t153) { break 1; }
$t154 = ($l7 === 47);
if ($t154) { break 2; }
$t155 = ($l7 !== 33);
if ($t155) { break 3; }
} while (false);
$l31 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t156 = (($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t156) { break 1; }
$l31 = $l6;
continue 17;
} while (false);
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t157 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t157;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t158 = ($l9 === 62);
if ($t158) { continue 16; }
continue 1;
}
} while (false);
do {
$l35 = (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4));
$t159 = !(($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t159) { break 1; }
$t160 = __loadI328U((($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t161 = ($t160 !== 116);
if ($t161) { break 1; }
$t162 = __loadI328U((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t163 = ($t162 !== 62);
if ($t163) { break 1; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = ($t164 !== 0);
if ($t165) { break 1; }
if (($addr = $l1 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t166;
$t167 = (($l35 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t167) { break 1; }
$l7 = $l22;
do {
$t168 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t168;
$t169 = ($l9 === 100);
if ($t169) { break 1; }
$t170 = ($l9 !== 114);
if ($t170) { break 2; }
$l7 = $l23;
} while (false);
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$t173 = __loadI32((($t172 + (((($l31 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t173;
$t174 = !(($l33 ^ \PHP_INT_MIN) < ($t171 ^ \PHP_INT_MIN));
if ($t174) { break 6; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = ($t175 + ((($l33 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l33 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t178 = ($t176 !== $t177);
if ($t178) { break 1; }
if (($addr = $l33 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t179 = \ord($__bloodpdfEngineM[$addr]);
$t180 = $t179;
if ($t180) { break 1; }
__storeI64($l1 + 448, $l31);
$l31 = (\is_int($v64 = $l5 + 5) ? $v64 : __add64($l5, 5));
$t181 = ($l9 !== 114);
if ($t181) { continue 15; }
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t183 = ($t182 === 4294967295);
if ($t183) { continue 15; }
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t185 = $t184;
if ($t185) { continue 15; }
$t186 = F2534::run($l1);
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t188 = ($t186 !== $t187);
if ($t188) { continue 15; }
$t189 = F2535::run($l1);
$t190 = (($t189 & 1) === 0);
if ($t190) { continue 15; }
__storeI64($l1 + 752, $l31);
__storeI328($l0 + 20, 1);
__storeI328($l0, 1);
if (($addr = $l1 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t191;
__storeI64($l10, $l5);
if (($addr = $l1 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t192);
if (($addr = $l1 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t193);
if (($addr = $l1 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 24, $t194);
if (($addr = $l1 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 16, $t195);
__storeI6432($l0 + 12, $l5);
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 8, $t196);
break 17;
} while (false);
$l35 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$l31 = ((($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l35;
$l7 = ($l25 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t197 = (($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t197) { break 1; }
$l35 = $l31;
break 15;
} while (false);
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t198 = \ord($__bloodpdfEngineM[$addr]);
$l9 = ($t198 + 4294967287) & 0xFFFFFFFF;
$t199 = ($l9 > 23);
if ($t199) { break 14; }
$t200 = ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t200) { break 14; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
continue 1;
}
} while (false);
do {
$t201 = ((((($l7 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t201) { break 1; }
$t202 = ($l7 !== 116);
if ($t202) { break 12; }
$t203 = $l9;
if ($t203) { break 12; }
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t205 = $t204;
if ($t205) { break 12; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t207 = ($t206 !== 0);
if ($t207) { break 12; }
$t208 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t208;
do {
$l33 = ($l5 & 0xFFFFFFFF);
$t209 = __loadI328U((($l25 + $l33) & 0xFFFFFFFF));
$l9 = $t209;
$t210 = ($l9 !== 114);
if ($t210) { break 1; }
$t211 = ($l7 === 62);
if ($t211) { break 11; }
} while (false);
$t212 = ($l9 !== 100);
if ($t212) { break 12; }
do {
$t213 = ($l7 === 62);
if ($t213) { break 1; }
$t214 = ($l7 !== 32);
if ($t214) { break 13; }
} while (false);
$t215 = F2534::run($l1);
$l9 = $t215;
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t217 = !(($l9 ^ \PHP_INT_MIN) < ($t216 ^ \PHP_INT_MIN));
if ($t217) { break 6; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t219 = __loadI3216U((((($t218 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t221 = ($t219 !== $t220);
if ($t221) { break 12; }
do {
$t222 = ($l7 !== 62);
if ($t222) { break 1; }
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t224 = ($t223 === 4294967295);
if ($t224) { break 12; }
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t226 = $t225;
if ($t226) { break 12; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 772) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t228;
$l9 = ($t227 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t229;
$l31 = $l7;
$l35 = ((($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l31;
$l31 = (\is_int($v64 = $l35 - $l31) ? $v64 : __sub64($l35, $l31));
$l33 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t230 = ($l31 === 0);
if ($t230) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t232 = $t231;
if ($t232) { break 2; }
$l33 = $l7;
} while (false);
$l7 = ($l33 + 1) & 0xFFFFFFFF;
$t233 = ($l7 === 0);
if ($t233) { break 11; }
__storeI32($l1 + 772, $l7);
break 14;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t234 = ($l7 === 0);
if ($t234) { break 9; }
__storeI32($l1 + 772, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + -1) ? $v64 : __add64($l31, -1));
continue 1;
}
} while (false);
$t235 = !__ltu64(((\is_int($v64 = $l5 + 12) ? $v64 : __add64($l5, 12))), $l6);
if ($t235) { break 12; }
$t236 = F2286::run($l2, (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4)), 1248384);
$t237 = (($t236 & 1) === 0);
if ($t237) { break 12; }
$l36 = (\is_int($v64 = $l5 + 11) ? $v64 : __add64($l5, 11));
$l39 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l7 = ($l27 + $l33) & 0xFFFFFFFF;
$l31 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t238 = (($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t238) { break 1; }
$l31 = $l39;
break 11;
} while (false);
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t239 = \ord($__bloodpdfEngineM[$addr]);
$t240 = ($t239 + 4294967262) & 0xFFFFFFFF;
if ($t240 === 0) { break 11; } elseif ($t240 === 1) { break 1; } elseif ($t240 === 2) { break 1; } elseif ($t240 === 3) { break 1; } elseif ($t240 === 4) { break 14; } else { break 1; }
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
continue 1;
}
} while (false);
F2532::run($l1);
$l31 = $l35;
continue 13;
} while (false);
__storeI328($l0, 0);
break 14;
} while (false);
F45::run(874170571, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 534);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 669);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
$t241 = !(($l39 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t241) { break 3; }
$l33 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l33) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t242 = \ord($__bloodpdfEngineM[$addr]);
$t243 = ($t242 !== 34);
if ($t243) { break 3; }
$t244 = __loadI328U((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t245 = ($t244 !== 62);
if ($t245) { break 3; }
do {
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t247 = ($t246 === 4294967295);
if ($t247) { break 1; }
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t249 = $t248;
if ($t249) { break 1; }
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 772) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t251;
$l9 = ($t250 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t252;
$l5 = $l7;
$l35 = ((($l5 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l5;
$l5 = (\is_int($v64 = $l35 - $l5) ? $v64 : __sub64($l35, $l5));
$l32 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t253 = ($l5 === 0);
if ($t253) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t255 = $t254;
if ($t255) { break 2; }
$l32 = $l7;
} while (false);
$l7 = ($l32 + 1) & 0xFFFFFFFF;
$t256 = ($l7 === 0);
if ($t256) { break 3; }
__storeI32($l1 + 772, $l7);
break 4;
} while (false);
do {
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t257 = ($l7 === 0);
if ($t257) { break 1; }
__storeI32($l1 + 772, $l7);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
continue 2;
} while (false);
break;
}
F45::run(874170571, 1362);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t258;
do {
do {
do {
$l5 = (\is_int($v64 = $l31 - $l36) ? $v64 : __sub64($l31, $l36));
$l32 = ($l5 & 0xFFFFFFFF);
$t259 = ($l32 === 0);
if ($t259) { break 1; }
$l7 = ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t260 = __loadI328S($l7);
$t261 = (($t260 >= 0x80000000 ? $t260 - 0x100000000 : $t260) <= __s32(4294967231));
if ($t261) { break 2; }
$t262 = __loadI328S($l33);
$t263 = (($t262 >= 0x80000000 ? $t262 - 0x100000000 : $t262) <= __s32(4294967231));
if ($t263) { break 3; }
F98::run($l20, $l7, $l5);
} while (false);
if (($addr = $l1 + 578) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l33 = $t264;
$t265 = F74::run($l19, 12, 1748341143);
$l7 = $t265;
__storeI32($l7 + 8, $l32);
__storeI32($l7 + 4, $l9);
__storeI32($l7, $l33);
$t266 = F2536::run($l1, $l2, (\is_int($v64 = $l31 + 2) ? $v64 : __add64($l31, 2)), 1);
$l31 = $t266;
continue 7;
} while (false);
F52::run(874170571, 1396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 1396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t267 = F2534::run($l1);
$l7 = $t267;
do {
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t269 = !(($l7 ^ \PHP_INT_MIN) < ($t268 ^ \PHP_INT_MIN));
if ($t269) { break 1; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t271 = __loadI3216U((((($t270 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t273 = ($t271 !== $t272);
if ($t273) { break 3; }
F2537::run($l1);
do {
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t275 = ($t274 === 4294967295);
if ($t275) { break 1; }
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t277 = $t276;
if ($t277) { break 1; }
__storeI32($l1 + 772, 0);
} while (false);
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t280 = F2538::run($l1, 1, $t278, 0, $t279, 0);
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t282 = F2539::run($l1, $t280, $t281, 0);
$l31 = (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4));
continue 5;
} while (false);
F48::run(874170571, 1088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t283 = F2536::run($l1, $l2, (\is_int($v64 = $l5 + 4) ? $v64 : __add64($l5, 4)), 0);
$l31 = $t283;
continue 3;
} while (false);
$l39 = ((($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l35;
$l7 = $l32;
$l31 = $l35;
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
do {
do {
$t284 = !(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t284) { break 1; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t285 = \ord($__bloodpdfEngineM[$addr]);
$t286 = F2287::run($t285);
$t287 = $t286 & 1;
if ($t287) { break 2; }
$l39 = $l31;
} while (false);
$t288 = F2540::run($l2, $l35, $l39);
$l41 = $t288 & 1;
$t289 = $l41;
if ($t289) { break 4; }
do {
$t290 = !(($l5 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t290) { break 1; }
$t291 = !(($l6 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t291) { break 4; }
} while (false);
F48::run(874170571, 1473);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
continue 1;
}
} while (false);
$t292 = __loadI328S($l32);
$t293 = (($t292 >= 0x80000000 ? $t292 - 0x100000000 : $t292) <= __s32(4294967231));
if ($t293) { break 7; }
do {
$t294 = ($l39 === $l6);
if ($t294) { break 1; }
$t295 = __loadI328S((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t296 = (($t295 >= 0x80000000 ? $t295 - 0x100000000 : $t295) <= __s32(4294967231));
if ($t296) { break 7; }
} while (false);
F642::run(($l4 + 408) & 0xFFFFFFFF, $l32, (\is_int($v64 = $l39 - $l35) ? $v64 : __sub64($l39, $l35)), 1748341143);
if (($addr = $l4 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t297;
__storeI64($l4 + 904, $l36);
if (($addr = $l4 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 896, $t298);
if (($addr = $l4 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 888, $t299);
F670::run(($l4 + 384) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF);
if (($addr = $l4 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t300;
if (($addr = $l4 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t301;
if (($addr = $l4 + 388) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t302;
if (($addr = $l4 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t303;
do {
$t304 = ($l36 < 1);
if ($t304) { break 1; }
F64::run(($l4 + 888) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 964, $l9);
__storeI64($l4 + 976, $l5);
__storeI64($l4 + 968, $l31);
$l9 = (int)(($l5 < -6917529027641081856));
$l42 = ($l9) ? (((($l5 >> 56) & 255)) & 31) : $l31;
__storeI32($l4 + 960, $l7);
$l32 = ($l9) ? (($l4 + 960) & 0xFFFFFFFF) : $l7;
break 2;
} while (false);
__storeI64($l4 + 976, 0);
__storeI64($l4 + 968, 0);
__storeI32($l4 + 964, 0);
__storeI32($l4 + 960, 1097352);
$t305 = !(($l5 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t305) { break 4; }
$t306 = (($l6 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t306) { break 4; }
$t307 = __loadI328S($l32);
$t308 = (($t307 >= 0x80000000 ? $t307 - 0x100000000 : $t307) <= __s32(4294967231));
if ($t308) { break 3; }
do {
$t309 = ($l39 === $l6);
if ($t309) { break 1; }
$t310 = __loadI328S((($l24 + (($l39 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t311 = (($t310 >= 0x80000000 ? $t310 - 0x100000000 : $t310) <= __s32(4294967231));
if ($t311) { break 3; }
} while (false);
$l42 = (\is_int($v64 = $l39 - $l35) ? $v64 : __sub64($l39, $l35));
} while (false);
$l38 = 0;
do {
$l43 = (int)(($l42 !== 3));
$t312 = $l43;
if ($t312) { break 1; }
$t313 = F21::run($l32, 1056717, 3);
$l38 = (int)(($t313 === 0));
} while (false);
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = (((int)(($t314 !== 0))) & ((int)(($t315 === 0)))) | $l38;
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t316;
if (($addr = $l1 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t317;
$l40 = $l5 & 4294967295;
$l46 = (\is_int($v64 = 1 - $l40) ? $v64 : __sub64(1, $l40));
$l37 = __mul32((($l5 & 0xFFFFFFFF)), 12);
$l31 = $l39;
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l47 = 0;
do {
do {
do {
do {
do {
do {
$t318 = !(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t318) { break 1; }
$l7 = ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = $l36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t319 = ($l6 === $l5);
if ($t319) { break 2; }
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t320 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t320;
$l9 = ($l33 + 4294967287) & 0xFFFFFFFF;
$t321 = ($l9 > 23);
if ($t321) { break 1; }
$t322 = ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t322) { break 1; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l5 = $l31;
continue 2;
} while (false);
break;
}
do {
$t323 = ($l33 === 47);
if ($t323) { break 1; }
$l9 = $l7;
$l48 = $l5;
$t324 = ($l33 !== 62);
if ($t324) { break 3; }
$l31 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
break 2;
} while (false);
$l31 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l36 = $l31;
$t325 = !(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t325) { continue 7; }
$l36 = $l31;
$t326 = __loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t327 = ($t326 !== 62);
if ($t327) { continue 7; }
$l31 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$l47 = 1;
} while (false);
if (($addr = $l1 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t328;
$l49 = (\is_int($v64 = $l5 - $l40) ? $v64 : __sub64($l5, $l40));
$t329 = (($l5 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t329) { break 3; }
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t331 = ($t330 === 0);
if ($t331) { break 4; }
do {
$t332 = !(($l40 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t332) { break 1; }
__storeI64($l1 + 352, $l40);
} while (false);
do {
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t334 = !(($l45 ^ \PHP_INT_MIN) < ($t333 ^ \PHP_INT_MIN));
if ($t334) { break 1; }
__storeI64($l1 + 376, $l45);
} while (false);
$l7 = 1;
do {
$t335 = ($l42 !== 8);
if ($t335) { break 1; }
if (($addr = $l32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $l47 | ((int)(($t336 !== 7310575213499737460)));
} while (false);
do {
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t338 = ($t337 < 1);
if ($t338) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t339 = $l7;
if ($t339) { continue 13; }
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t340 + 1) & 0xFFFFFFFF;
$t341 = ($l7 === 0);
if ($t341) { break 2; }
__storeI32($l1 + 556, $l7);
continue 13;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t342 = (($l48 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t342) { break 1; }
$l36 = $l6;
break 6;
} while (false);
do {
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t343 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t343;
$l34 = ($l33 + 4294967287) & 0xFFFFFFFF;
$t344 = ($l34 > 23);
if ($t344) { break 1; }
$t345 = ((1 << ($l34 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t345) { break 2; }
} while (false);
do {
$l33 = ($l33 + 4294967249) & 0xFFFFFFFF;
$t346 = ($l33 > 15);
if ($t346) { break 1; }
$t347 = ((1 << ($l33 & 31)) & 0xFFFFFFFF) & 49153;
if ($t347) { break 2; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
$l48 = $l31;
continue 2;
} while (false);
break;
}
$l36 = $l48;
$t348 = ($l48 !== $l5);
if ($t348) { break 4; }
$l31 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l36 = $l31;
continue 5;
} while (false);
F45::run(874170571, 1551);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(776167931, 478);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
$l34 = (int)(($l42 !== 4));
$t349 = ($l34 | $l44) & 1;
if ($t349) { break 1; }
do {
do {
do {
if (($addr = $l32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t351 = ($t350 === 1819112552);
if ($t351) { break 1; }
if (($addr = $l32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t353 = ($t352 === 1684104552);
if ($t353) { break 1; }
if (($addr = $l32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t355 = ($t354 !== 2036625250);
if ($t355) { break 2; }
} while (false);
$t356 = F2541::run($l1);
$t357 = ($t356 !== 0);
if ($t357) { break 2; }
} while (false);
if (($addr = $l32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t359 = ($t358 !== 1819112552);
if ($t359) { break 2; }
if (($addr = $l1 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t361 = (($t360 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t361) { break 2; }
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t364 = __loadI32((($t363 + 4) & 0xFFFFFFFF));
$l7 = $t364;
$t365 = !(($l7 ^ \PHP_INT_MIN) < ($t362 ^ \PHP_INT_MIN));
if ($t365) { break 3; }
if (($addr = $l1 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t368 = __loadI3216U((((($t367 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t368;
$t369 = !(($l7 ^ \PHP_INT_MIN) < ($t366 ^ \PHP_INT_MIN));
if ($t369) { break 4; }
if (($addr = $l1 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t370 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t371;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l5 < -6917529027641081856));
$t373 = ((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t372) !== 4);
if ($t373) { break 2; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t375 = __loadI32((($l9) ? $l7 : $t374));
$t376 = ($t375 !== 1819112552);
if ($t376) { break 2; }
} while (false);
do {
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t378 = ($t377 < 1);
if ($t378) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l1 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t380 = !(($l40 ^ \PHP_INT_MIN) < ($t379 ^ \PHP_INT_MIN));
if ($t380) { break 1; }
__storeI64($l1 + 352, $l40);
} while (false);
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t382 = !(($l45 ^ \PHP_INT_MIN) < ($t381 ^ \PHP_INT_MIN));
if ($t382) { continue 15; }
__storeI64($l1 + 376, $l45);
continue 15;
} while (false);
do {
$l50 = $l44 & 1;
$t383 = ($l50 === 0);
if ($t383) { break 1; }
do {
$t384 = ($l38 === 0);
if ($t384) { break 1; }
$t385 = F2542::run($l1, 1248336);
$l41 = $t385;
break 7;
} while (false);
$t386 = F2543::run($l1, $l2, $l35, $l39);
$l41 = $t386;
break 6;
} while (false);
$t387 = $l41;
if ($t387) { break 3; }
$t388 = F2542::run($l1, ($l4 + 960) & 0xFFFFFFFF);
$l41 = $t388;
break 4;
} while (false);
F48::run(874170571, 1603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1598);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t389 = F2543::run($l1, $l2, $l35, $l39);
$l41 = $t389;
} while (false);
__storeI64($l4 + 664, -5764607523034234880);
__storeI64($l4 + 656, $l42);
__storeI32($l4 + 652, 0);
__storeI32($l4 + 648, $l32);
do {
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t391 = $t390;
if ($t391) { break 1; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t393 = ($t392 !== 0);
if ($t393) { break 1; }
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
if (($addr = $l1 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t394;
$t395 = !__ltu64(($l41 & 65535), $l5);
if ($t395) { break 1; }
if (($addr = $l1 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t396;
$l7 = $l41 & 65535;
$t397 = __loadI32((($l33 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t397;
$t398 = (($l9 & 74) === 0);
if ($t398) { break 12; }
do {
do {
if (($addr = $l1 + 572) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t400 = ($l7 === $t399);
if ($t400) { break 1; }
if (($addr = $l1 + 574) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t402 = ($l7 === ($t401 & 65535));
if ($t402) { break 1; }
do {
$t403 = (($l9 & 2) === 0);
if ($t403) { break 1; }
F2544::run($l1, 1248528, 256);
} while (false);
if (($addr = $l23) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t405 = ($l7 !== $t404);
if ($t405) { break 2; }
$t406 = F2534::run($l1);
$l7 = $t406;
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t408 = !(($l7 ^ \PHP_INT_MIN) < ($t407 ^ \PHP_INT_MIN));
if ($t408) { break 8; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t410 = __loadI3216U((((($t409 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t412 = ($t410 === $t411);
if ($t412) { break 14; }
F2544::run($l1, 1248504, 16384);
F2544::run($l1, 1247976, 16384);
F2544::run($l1, 1248264, 16384);
F2544::run($l1, 1247688, 32768);
F2544::run($l1, 1247712, 32768);
$t413 = F2534::run($l1);
$l7 = $t413;
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t415 = !(($l7 ^ \PHP_INT_MIN) < ($t414 ^ \PHP_INT_MIN));
if ($t415) { break 9; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t416 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t417 = \ord($__bloodpdfEngineM[$addr]);
$t418 = ($t417 !== 1);
if ($t418) { break 14; }
if (($addr = $l1 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l7 = $t420;
$t421 = !(($l7 ^ \PHP_INT_MIN) < ($t419 ^ \PHP_INT_MIN));
if ($t421) { break 10; }
if (($addr = $l1 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t422 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t423;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l5 < -6917529027641081856));
$t425 = ((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t424) !== 5);
if ($t425) { break 14; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t427 = F21::run(($l9) ? $l7 : $t426, 1058726, 5);
$t428 = $t427;
if ($t428) { break 14; }
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t430 = F2538::run($l1, 1, $t429, 0, 0, 0);
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t432 = F2539::run($l1, $t430, $t431, 0);
break 14;
} while (false);
$t433 = F2534::run($l1);
$l7 = $t433;
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t434;
$t435 = !(($l7 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t435) { break 3; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t437 = __loadI3216U((((($t436 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t437;
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t439 = ($l7 === $t438);
if ($t439) { break 13; }
$t440 = !(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t440) { break 4; }
do {
$t441 = __loadI328U((($l33 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t442 = $t441 & 48;
if ($t442) { break 1; }
F2544::run($l1, 1248504, 8192);
F2544::run($l1, 1247976, 8192);
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t443;
} while (false);
$t444 = F2534::run($l1);
$l7 = $t444;
$t445 = !(($l7 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t445) { break 5; }
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t446 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t447 = \ord($__bloodpdfEngineM[$addr]);
$t448 = ($t447 !== 1);
if ($t448) { break 13; }
if (($addr = $l1 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l7 = $t450;
$t451 = !(($l7 ^ \PHP_INT_MIN) < ($t449 ^ \PHP_INT_MIN));
if ($t451) { break 6; }
if (($addr = $l1 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t452 + ((($l7 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t453;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l5 < -6917529027641081856));
$t455 = ((($l9) ? (((($l5 >> 56) & 255)) & 31) : $t454) !== 5);
if ($t455) { break 13; }
do {
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l9) ? $l7 : $t456;
$t457 = __loadI6432U((($l7 + 1) & 0xFFFFFFFF));
$t458 = __loadI6432U($l7);
$l5 = ($t457 << (32 & 63)) | $t458;
$t459 = ($l5 === 7233173975518767220);
if ($t459) { break 1; }
$t460 = ($l5 === 8747238844642845300);
if ($t460) { break 1; }
$t461 = ($l5 === 8390047116561442420);
if ($t461) { break 1; }
$t462 = ($l5 !== 7308324465885208948);
if ($t462) { break 14; }
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t464 = F2538::run($l1, 1, $t463, 0, 0, 0);
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t466 = F2539::run($l1, $t464, $t465, 0);
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t468 = F2538::run($l1, 1, $t467, 0, 0, 0);
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t470 = F2539::run($l1, $t468, $t469, 0);
break 14;
} while (false);
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t472 = F2538::run($l1, 1, $t471, 0, 0, 0);
if (($addr = $l1 + 576) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t474 = F2539::run($l1, $t472, $t473, 0);
break 13;
} while (false);
$t475 = (($l9 & 8) === 0);
if ($t475) { break 11; }
$t476 = F2534::run($l1);
$l7 = $t476;
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t478 = !(($l7 ^ \PHP_INT_MIN) < ($t477 ^ \PHP_INT_MIN));
if ($t478) { break 9; }
if (($addr = $l1 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t481 = __loadI3216U((((($t480 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l7 = $t481;
$t482 = !(($l7 ^ \PHP_INT_MIN) < ($t479 ^ \PHP_INT_MIN));
if ($t482) { break 10; }
if (($addr = $l1 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t484 = __loadI328U((($t483 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t485 = (($t484 & 8) === 0);
if ($t485) { break 12; }
F2545::run($l1);
break 12;
} while (false);
F48::run(1771844996, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 237);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 285);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1771844996, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t486 = F63::run(1248192, ($l4 + 648) & 0xFFFFFFFF);
$t487 = $t486;
if ($t487 === 0) { break 7; } elseif ($t487 === 1) { break 6; } elseif ($t487 === 2) { break 8; } elseif ($t487 === 3) { break 8; } elseif ($t487 === 4) { break 5; } elseif ($t487 === 5) { break 4; } elseif ($t487 === 6) { break 2; } elseif ($t487 === 7) { break 2; } elseif ($t487 === 8) { break 2; } elseif ($t487 === 9) { break 2; } elseif ($t487 === 10) { break 3; } elseif ($t487 === 11) { break 1; } else { break 9; }
} while (false);
F2544::run($l1, 1248120, 65536);
break 8;
} while (false);
F2544::run($l1, 1248504, 32768);
F2544::run($l1, 1247976, 32768);
F2544::run($l1, 1248264, 32768);
F2544::run($l1, 1248072, 32768);
F2544::run($l1, 1247952, 32768);
F2544::run($l1, 1247880, 32768);
} while (false);
F2544::run($l1, 1247688, 32768);
F2544::run($l1, 1247712, 32768);
break 6;
} while (false);
F2544::run($l1, 1247760, 4096);
F2544::run($l1, 1248480, 4096);
break 5;
} while (false);
F2544::run($l1, 1247760, 2048);
break 4;
} while (false);
F2544::run($l1, 1247784, 512);
break 3;
} while (false);
F2544::run($l1, 1247664, 131072);
break 2;
} while (false);
F2544::run($l1, 1247928, 1024);
F2544::run($l1, 1248456, 1024);
} while (false);
do {
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t488;
$t489 = ($l33 === 4294967295);
if ($t489) { break 1; }
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t491 = $t490;
if ($t491) { break 1; }
do {
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t493 = (($l41 & 65535) === $t492);
if ($t493) { break 1; }
$t494 = ($l42 !== 5);
if ($t494) { break 2; }
$t495 = F21::run($l32, 1059871, 5);
$t496 = ($t495 === 0);
if ($t496) { break 1; }
$t497 = F21::run($l32, 1050892, 5);
$t498 = $t497;
if ($t498) { break 2; }
} while (false);
if (($addr = $l1 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $t499 + 1) ? $v64 : __add64($t499, 1));
if (($addr = $l1 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t500;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t501 = ($l5 === 0);
if ($t501) { break 2; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t502;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t503 = ($l9 !== $l33);
if ($t503) { continue 1; }
break 3;
}
} while (false);
__storeI64($l1 + 536, 0);
__storeI32($l1 + 760, 4294967295);
} while (false);
if (($addr = $l23) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t505 = (($l41 & 65535) !== $t504);
if ($t505) { break 1; }
F2537::run($l1);
} while (false);
$l51 = ($l49 & 0xFFFFFFFF);
$l52 = $l44 ^ 1;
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
$t506 = $l34;
if ($t506) { break 1; }
$t507 = ($l51 === 0);
if ($t507) { break 1; }
if (($addr = $l32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t509 = ((((int)(($t508 === 1635018093))) & $l52) === 0);
if ($t509) { break 1; }
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t511 = $t510;
if ($t511) { break 1; }
$l48 = 0;
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
__storeI32($l30 + 16, 0);
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI32($l29 + 16, 0);
$l53 = 1097352;
__storeI32($l4 + 1176, 1097352);
__storeI32($l4 + 1152, 1097352);
$l5 = $l49 & 4294967295;
$l54 = 0;
$l46 = 0;
$l45 = 0;
$l35 = $l40;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t512 = ($l5 === 0);
if ($t512) { break 2; }
if (($addr = $l1 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t514 = !(($l35 ^ \PHP_INT_MIN) < ($t513 ^ \PHP_INT_MIN));
if ($t514) { break 4; }
if (($addr = $l1 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t516 + $l37) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t517;
$t518 = !(($l33 ^ \PHP_INT_MIN) < ($t515 ^ \PHP_INT_MIN));
if ($t518) { break 5; }
$t519 = __loadI32((($l7 + 8) & 0xFFFFFFFF));
$l34 = $t519;
$t520 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$l9 = $t520;
__storeI64($l4 + 1096, -5764607523034234880);
__storeI32($l4 + 1084, 0);
if (($addr = $l1 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t521 + ((($l33 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t523;
$l33 = (int)(($l36 < -6917529027641081856));
$l38 = ($l33) ? $l7 : $t522;
__storeI32($l4 + 1080, $l38);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = ($l33) ? (((($l36 >> 56) & 255)) & 31) : $t524;
__storeI64($l4 + 1088, $l36);
do {
do {
$t525 = F299::run(($l4 + 1080) & 0xFFFFFFFF, 1248216);
$t526 = (($t525 & 1) === 0);
if ($t526) { break 1; }
$l36 = $l34;
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t527;
$t528 = __ltu64($l39, ((\is_int($v64 = $l36 + $l9) ? $v64 : __add64($l36, $l9))));
if ($t528) { break 8; }
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F639::run(($l4 + 288) & 0xFFFFFFFF, (((($l39 === 0)) ? 1298688 : $t529) + $l9) & 0xFFFFFFFF, $l36);
if (($addr = $l4 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1144, $t530);
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1136, $t531);
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1128, $t532);
F65::run(($l4 + 264) & 0xFFFFFFFF, ($l4 + 1128) & 0xFFFFFFFF);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t533;
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t534;
if (($addr = $l4 + 268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t535;
if (($addr = $l4 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t536;
do {
if (($addr = $l4 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t538 = ($t537 < 1);
if ($t538) { break 1; }
F64::run(($l4 + 1128) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1112, $l39);
__storeI32($l4 + 1108, $l7);
__storeI32($l4 + 1104, $l9);
__storeI64($l4 + 1120, $l36);
F670::run(($l4 + 240) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t539;
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t540;
if (($addr = $l4 + 244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t541;
if (($addr = $l4 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = $t542;
do {
$t543 = ($l36 < 1);
if ($t543) { break 1; }
F64::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
do {
$t544 = ($l48 < 1);
if ($t544) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1192, $l39);
__storeI64($l4 + 1184, $l45);
__storeI32($l4 + 1180, $l7);
__storeI32($l4 + 1176, $l53);
$l48 = $l39;
break 2;
} while (false);
__storeI64($l4 + 1072, -5764607523034234880);
__storeI64($l4 + 1064, $l36);
__storeI32($l4 + 1060, 0);
__storeI32($l4 + 1056, $l38);
$t545 = F299::run(($l4 + 1056) & 0xFFFFFFFF, 1247856);
$t546 = (($t545 & 1) === 0);
if ($t546) { break 1; }
$l36 = $l34;
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t547;
$t548 = __ltu64($l39, ((\is_int($v64 = $l36 + $l9) ? $v64 : __add64($l36, $l9))));
if ($t548) { break 8; }
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F639::run(($l4 + 312) & 0xFFFFFFFF, (((($l39 === 0)) ? 1298688 : $t549) + $l9) & 0xFFFFFFFF, $l36);
$l7 = (int)(($l46 < 1));
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t550;
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t551;
if (($addr = $l4 + 316) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t552;
if (($addr = $l4 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t553;
do {
$t554 = $l7;
if ($t554) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1168, $l46);
__storeI64($l4 + 1160, $l54);
__storeI32($l4 + 1156, $l9);
__storeI32($l4 + 1152, $l33);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l37 = ($l37 + 12) & 0xFFFFFFFF;
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
continue 1;
}
} while (false);
do {
$t555 = (((($l46 < -6917529027641081856)) ? (((($l46 >> 56) & 255)) & 31) : $l54) !== 0);
if ($t555) { break 1; }
do {
$t556 = ($l46 < 1);
if ($t556) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
$t557 = ($l48 < 1);
if ($t557) { break 2; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
break 2;
} while (false);
$l7 = 0;
do {
$l9 = (int)(($l48 < -6917529027641081856));
$l5 = __add64((($l9) ? (((($l48 >> 56) & 255)) & 31) : $l45), -6);
$t558 = ((5 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t558) { break 1; }
do {
do {
do {
do {
$t559 = ($l5 & 0xFFFFFFFF);
if ($t559 === 0) { break 1; } elseif ($t559 === 1) { break 3; } elseif ($t559 === 2) { break 4; } elseif ($t559 === 3) { break 5; } elseif ($t559 === 4) { break 5; } elseif ($t559 === 5) { break 2; } else { break 1; }
} while (false);
$t560 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1053413, 6);
$t561 = $t560;
if ($t561) { break 4; }
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t562;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t564 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t563) !== 0);
if ($t564) { break 4; }
do {
$t565 = ($l48 < 1);
if ($t565) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t566;
} while (false);
do {
$t567 = ($l5 < 1);
if ($t567) { break 1; }
F64::run($l17);
} while (false);
if (($addr = $l4 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 16, $t568);
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17 + 8, $t569);
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l17, $t570);
break 5;
} while (false);
$t571 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1054444, 11);
$t572 = $t571;
if ($t572) { break 3; }
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t573;
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t575 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t574) !== 0);
if ($t575) { break 3; }
do {
$t576 = ($l48 < 1);
if ($t576) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t577;
} while (false);
do {
$t578 = ($l5 < 1);
if ($t578) { break 1; }
F64::run($l18);
} while (false);
if (($addr = $l4 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t579);
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t580);
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t581);
break 4;
} while (false);
$t582 = F21::run(($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53, 1052062, 7);
$t583 = $t582;
if ($t583) { break 2; }
do {
$t584 = ($l48 < 1);
if ($t584) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l1 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t586 = ($t585 < 1);
if ($t586) { break 1; }
F64::run($l18);
} while (false);
if (($addr = $l4 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 16, $t587);
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18 + 8, $t588);
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l18, $t589);
break 3;
} while (false);
$t590 = __loadI64((($l9) ? (($l4 + 1176) & 0xFFFFFFFF) : $l53));
$l7 = (int)(($t590 === 8314896635104159083));
} while (false);
do {
$t591 = ($l48 < 1);
if ($t591) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
do {
do {
$t592 = ($l7 === 0);
if ($t592) { break 1; }
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t593;
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t595 = (((int)((((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t594) === 0))) === 0);
if ($t595) { break 2; }
do {
$t596 = ($l5 < 1);
if ($t596) { break 1; }
F64::run($l16);
} while (false);
if (($addr = $l4 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t597);
if (($addr = $l4 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t598);
if (($addr = $l4 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16, $t599);
break 3;
} while (false);
$t600 = ($l46 < 1);
if ($t600) { break 2; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
break 2;
} while (false);
$t601 = ($l46 < 1);
if ($t601) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t603 = !__ltu64(($l41 & 65535), $t602);
if ($t603) { break 5; }
do {
if (($addr = $l1 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $l41 & 65535;
$t605 = __loadI32((($t604 + (($l55 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l53 = $t605;
$l38 = $l44 | ((int)((($l53 & 1) === 0)));
$t606 = (($l47 & $l38) !== 1);
if ($t606) { break 1; }
do {
$t607 = $l50;
if ($t607) { break 1; }
$l38 = 1;
if (($addr = $l1 + 580) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t610 = ((((int)(($l55 === $t608))) | ((int)(($t609 !== 0)))) !== 1);
if ($t610) { break 2; }
} while (false);
$l38 = 0;
} while (false);
$l9 = ($l40 & 0xFFFFFFFF);
$l7 = $l53 & 128;
do {
do {
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t612 = (($l52 & ((int)(($t611 === 0)))) !== 1);
if ($t612) { break 1; }
$t613 = $l7;
if ($t613) { break 1; }
$t614 = F2546::run($l1);
$l5 = $t614;
$t615 = (($l5 & 255) !== 1);
if ($t615) { break 1; }
$t616 = F2547::run($l1, (((($l5 >> 32) & 4294967295)) & 0xFFFFFFFF), 1, $l41, 0, $l9, $l51);
$l56 = $t616;
break 2;
} while (false);
$t617 = F2538::run($l1, 1, $l41, $l44, $l9, $l51);
$l56 = $t617;
} while (false);
do {
$t618 = ((($l38 & $l52) & 1) === 0);
if ($t618) { break 1; }
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t620 = $t619;
if ($t620) { break 1; }
$t621 = $l7;
if ($t621) { break 1; }
__storeI64($l4 + 640, -5764607523034234880);
__storeI64($l4 + 632, $l42);
__storeI32($l4 + 628, 0);
__storeI32($l4 + 624, $l32);
$t622 = F383::run(1247904, ($l4 + 624) & 0xFFFFFFFF);
$l7 = $t622;
if (($addr = $l1 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t623;
do {
do {
$t624 = (($l7 & 1) === 0);
if ($t624) { break 1; }
$t625 = (($l5 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t625) { break 2; }
} while (false);
$t626 = ($l42 !== 1);
if ($t626) { break 2; }
if (($addr = $l32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t627 = \ord($__bloodpdfEngineM[$addr]);
$t628 = ($t627 !== 112);
if ($t628) { break 2; }
$t629 = ($l5 === 0);
if ($t629) { break 2; }
do {
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t631 = ($t630 < 1);
if ($t631) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t632 = F2539::run($l1, $l56, $l41, 0);
if (($addr = $l1 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t633;
$l5 = 0;
$l7 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t634 = ($l35 === $l5);
if ($t634) { continue 32; }
if (($addr = $l1 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t636 = !(($l5 ^ \PHP_INT_MIN) < ($t635 ^ \PHP_INT_MIN));
if ($t636) { break 9; }
if (($addr = $l1 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t637 + $l7) & 0xFFFFFFFF;
$t638 = __loadI3216U((($l9 + 4294967288) & 0xFFFFFFFF));
$l33 = $t638;
$t639 = __loadI32((($l9 + 4294967292) & 0xFFFFFFFF));
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t641 = F2538::run($l1, 1, $l33, 0, $t639, $t640);
$t642 = F2539::run($l1, $t641, $l33, 0);
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
} while (false);
$t643 = F74::run($l15, 12, 1748341143);
$l7 = $t643;
__storeI32($l7 + 8, $l51);
__storeI32($l7 + 4, $l9);
__storeI3216($l7, $l41);
} while (false);
do {
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t645 = ($l44 | ((int)(($t644 === 4294967295)))) & 1;
if ($t645) { break 1; }
do {
$t646 = ($l42 !== 5);
if ($t646) { break 1; }
$t647 = F21::run($l32, 1058726, 5);
$t648 = $t647;
if ($t648) { break 1; }
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t649 + 1) & 0xFFFFFFFF;
$t650 = ($l7 === 0);
if ($t650) { break 9; }
__storeI32($l1 + 776, $l7);
break 2;
} while (false);
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t652 = $t651;
if ($t652) { break 1; }
do {
if (($addr = $l23) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t654 = ($l55 !== $t653);
if ($t654) { break 1; }
__storeI32($l1 + 772, 0);
break 2;
} while (false);
do {
if (($addr = $l1 + 572) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t656 = ($l55 === $t655);
if ($t656) { break 1; }
if (($addr = $l1 + 574) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t658 = ($l55 !== ($t657 & 65535));
if ($t658) { break 2; }
} while (false);
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 772) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t660;
$l9 = ($t659 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t661;
$l5 = $l7;
$l35 = ((($l5 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN))) ? $l45 : $l5;
$l5 = (\is_int($v64 = $l35 - $l5) ? $v64 : __sub64($l35, $l5));
$l57 = ($l35 & 0xFFFFFFFF);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t662 = ($l5 === 0);
if ($t662) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t663 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t664 = $t663;
if ($t664) { break 2; }
$l57 = $l7;
} while (false);
$t665 = $l51;
if ($t665) { break 3; }
$l58 = 1;
break 4;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t666 = ($l7 === 0);
if ($t666) { break 12; }
__storeI32($l1 + 772, $l7);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l36 = __add64(($l49 & 4294967295), $l40);
if (($addr = $l1 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = $t667;
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t668;
if (($addr = $l1 + 564) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t669;
if (($addr = $l1 + 560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t670;
if (($addr = $l1 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l60 = $t671;
if (($addr = $l1 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t672;
$l58 = 1;
$l61 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t673 = ($l40 === $l36);
if ($t673) { break 2; }
$t674 = !(($l40 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t674) { break 2; }
do {
$l7 = ($l60 + (__mul32((($l40 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t675;
$t676 = ((((int)(($l47 === $l51))) | ((int)(($l47 === $l52)))) !== 1);
if ($t676) { break 1; }
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t677;
$t678 = ($l9 === 0);
if ($t678) { break 1; }
if (($addr = $l7 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t679;
$l5 = (\is_int($v64 = $l48 - $l7) ? $v64 : __sub64($l48, $l7));
$l35 = ((($l48 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? 0 : $l5;
$l7 = ($l59 + $l7) & 0xFFFFFFFF;
$l5 = $l9;
$l33 = 0;
$l34 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t680 = ($l5 === 0);
if ($t680) { break 2; }
$t681 = ($l35 === 0);
if ($t681) { break 2; }
do {
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t682 = \ord($__bloodpdfEngineM[$addr]);
$l37 = (($t682 + 4294967248) & 0xFFFFFFFF) & 255;
$l9 = (int)(($l37 < 10));
$t683 = $l9;
if ($t683) { break 1; }
$t684 = (($l33 & 1) === 0);
if ($t684) { break 2; }
break 5;
} while (false);
$t685 = ($l34 > 99999);
if ($t685) { break 1; }
$l34 = (((($l34 * 10) & 0xFFFFFFFF)) + $l37) & 0xFFFFFFFF;
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l35 = (\is_int($v64 = $l35 + -1) ? $v64 : __add64($l35, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l33 = $l9;
continue 1;
}
} while (false);
$t686 = (($l33 & 1) === 0);
if ($t686) { break 2; }
} while (false);
do {
$t687 = ($l47 !== $l52);
if ($t687) { break 1; }
$l58 = ($l34) ? ((($l34 < 1000)) ? $l34 : 1000) : $l58;
break 2;
} while (false);
$l61 = (($l34 < 65534)) ? $l34 : 65534;
} while (false);
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : __add64($l40, 1));
continue 1;
}
} while (false);
do {
$t688 = $l61;
if ($t688) { break 1; }
__storeI328($l1 + 797, 1);
break 2;
} while (false);
$t689 = ($l61 === 1);
if ($t689) { break 1; }
$t690 = ($l57 > 999);
if ($t690) { break 1; }
do {
$l7 = ($l57 + $l58) & 0xFFFFFFFF;
$l35 = ((($l7 < 1000)) ? $l7 : 1000);
$t691 = !(($l45 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t691) { break 1; }
F1643::run($l21, (\is_int($v64 = $l35 - $l45) ? $v64 : __sub64($l35, $l45)));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t693 = !(($t692 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t693) { break 2; }
$t694 = F74::run($l21, 4, 1748341143);
__storeI32($t694, 0);
continue 1;
}
} while (false);
if (($addr = $l1 + 772) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t695;
} while (false);
$l5 = $l57;
$l35 = ((($l5 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN))) ? $l35 : $l5;
$l7 = ($l57 << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t696 = ($l35 === $l5);
if ($t696) { break 2; }
if (($addr = $l1 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t697;
$t698 = !(($l5 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t698) { break 13; }
do {
if (($addr = $l1 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t699 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t699;
$t700 = __loadI32((($l9 + $l7) & 0xFFFFFFFF));
$t701 = ($l61 <= $t700);
if ($t701) { break 1; }
do {
if (($addr = $l1 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t703 = ($t702 !== 0);
if ($t703) { break 1; }
__storeI64($l4 + 1192, 0);
__storeI64($l4 + 1184, $l36);
__storeI32($l4 + 1180, 0);
__storeI32($l4 + 1176, $l9);
F527::run(($l4 + 1176) & 0xFFFFFFFF, $l36, $l36, 1748341143);
if (($addr = $l4 + 1176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t704;
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t705;
if (($addr = $l4 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 744, $t706);
__storeI64($l1 + 736, $l36);
__storeI32($l1 + 732, 0);
__storeI32($l1 + 728, $l9);
} while (false);
__storeI32((($l9 + $l7) & 0xFFFFFFFF), $l61);
} while (false);
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l1 + 772) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t707;
} while (false);
$t708 = ($l57 > 99999);
if ($t708) { break 1; }
__storeI32($l1 + 772, ($l57 + $l58) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t709 = (($l38 & 1) === 0);
if ($t709) { break 1; }
$t710 = F2539::run($l1, $l56, $l41, $l44);
$l7 = $t710;
$t711 = ($l50 === 0);
if ($t711) { break 2; }
$l9 = 0;
do {
$t712 = ($l42 !== 5);
if ($t712) { break 1; }
$t713 = F21::run($l32, 1058343, 5);
$l9 = (int)(($t713 === 0));
} while (false);
do {
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t714 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t715 = ($t714 < 1);
if ($t715) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t716 = ($l9 === 0);
if ($t716) { continue 32; }
F2531::run(($l4 + 88) & 0xFFFFFFFF, $l2, $l31, 1247592);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t717 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t717;
do {
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t718;
$t719 = !(($l31 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t719) { break 1; }
do {
$t720 = (($l7 & 1) === 0);
if ($t720) { break 1; }
F2529::run($l1, $l2, $l31, $l35, 0);
} while (false);
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t721 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t722 = $t721;
if ($t722) { break 1; }
$t723 = (($l6 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t723) { break 22; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t724 = __loadI328S($l9);
$t725 = (($t724 >= 0x80000000 ? $t724 - 0x100000000 : $t724) <= __s32(4294967231));
if ($t725) { break 23; }
do {
$t726 = ($l35 === $l6);
if ($t726) { break 1; }
$t727 = __loadI328S((($l24 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t728 = (($t727 >= 0x80000000 ? $t727 - 0x100000000 : $t727) <= __s32(4294967231));
if ($t728) { break 25; }
} while (false);
__storeI64($l4 + 544, -5764607523034234880);
__storeI32($l4 + 532, 0);
__storeI32($l4 + 528, $l9);
$l36 = (\is_int($v64 = $l35 - $l31) ? $v64 : __sub64($l35, $l31));
__storeI64($l4 + 536, $l36);
F65::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t729 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t729;
__storeI64($l4 + 832, $l31);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t730 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t730;
__storeI64($l4 + 824, $l35);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t731 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 816, $t731);
$l35 = (($l31 < -6917529027641081856)) ? (((($l31 >> 56) & 255)) & 31) : $l35;
do {
$t732 = ($l31 < 1);
if ($t732) { break 1; }
F64::run(($l4 + 816) & 0xFFFFFFFF);
} while (false);
$t733 = ($l35 === 0);
if ($t733) { break 1; }
F642::run(($l4 + 40) & 0xFFFFFFFF, $l9, $l36, 1748341143);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t734;
if (($addr = $l4 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t735;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t736;
$t737 = F74::run($l13, 24, 1748341143);
$l9 = $t737;
__storeI64($l9 + 16, $l36);
__storeI64($l9 + 8, $l35);
__storeI64($l9, $l31);
} while (false);
$t738 = (($l7 & 1) === 0);
if ($t738) { break 3; }
F2545::run($l1);
$l31 = $l5;
continue 32;
} while (false);
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t739 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t740 = ($t739 < 1);
if ($t740) { continue 31; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
continue 31;
} while (false);
do {
do {
if (($addr = $l1 + 568) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t741 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t742 = ($l55 !== $t741);
if ($t742) { break 1; }
F2537::run($l1);
break 2;
} while (false);
if (($addr = $l1 + 570) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t744 = ($l55 !== $t743);
if ($t744) { break 1; }
if (($addr = $l1 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t745 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t746 = ($t745 !== 4294967295);
if ($t746) { break 1; }
if (($addr = $l1 + 799) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t747 = \ord($__bloodpdfEngineM[$addr]);
$t748 = $t747 & 1;
if ($t748) { break 1; }
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t749 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t750 = $t749;
if ($t750) { break 1; }
__storeI32($l1 + 780, $l56);
__storeI64($l1 + 784, 0);
__storeI32($l1 + 648, $l56);
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t751 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 640, $t751);
if (($addr = $l1 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t752 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 632, $t752);
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t753 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 624, $t753);
} while (false);
do {
$t754 = $l43;
if ($t754) { break 1; }
$t755 = F21::run($l32, 1057868, 3);
$t756 = $t755;
if ($t756) { break 1; }
__storeI328($l1 + 584, 1);
} while (false);
do {
$t757 = (($l53 & 4) === 0);
if ($t757) { break 1; }
__storeI64($l4 + 616, -5764607523034234880);
__storeI32($l4 + 604, 0);
__storeI32($l4 + 600, $l32);
__storeI64($l4 + 608, $l42);
F2531::run(($l4 + 224) & 0xFFFFFFFF, $l2, $l31, ($l4 + 600) & 0xFFFFFFFF);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t758;
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t759;
do {
$t760 = ($l42 !== 8);
if ($t760) { break 1; }
if (($addr = $l32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t761 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t762 = ($t761 !== 7018141357218227572);
if ($t762) { break 1; }
$t763 = !(($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t763) { break 1; }
$t764 = !(($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t764) { break 13; }
do {
do {
$t765 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t765;
$t766 = ($l9 !== 13);
if ($t766) { break 1; }
$l36 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
$t767 = (($l36 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t767) { break 2; }
$l31 = $l36;
break 3;
} while (false);
$l31 = __add64($l31, (((int)(($l9 === 10)))));
break 2;
} while (false);
$t768 = !(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t768) { break 14; }
$t769 = __loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = (($t769 === 10)) ? ((\is_int($v64 = $l31 + 2) ? $v64 : __add64($l31, 2))) : $l36;
} while (false);
__storeI64($l4 + 592, -5764607523034234880);
__storeI64($l4 + 584, $l42);
__storeI32($l4 + 580, 0);
__storeI32($l4 + 576, $l32);
do {
$l33 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
$t770 = (($l7 ^ 4294967295) | $l33) & 1;
if ($t770) { break 1; }
$t771 = F2530::run(($l4 + 576) & 0xFFFFFFFF);
F2529::run($l1, $l2, $l31, $l5, $t771);
} while (false);
$l9 = 0;
do {
do {
do {
do {
do {
$t772 = ($l42 !== 5);
if ($t772) { break 1; }
$t773 = F21::run($l32, 1058343, 5);
$l9 = $t773;
do {
$t774 = $l33;
if ($t774) { break 1; }
$t775 = $l9;
if ($t775) { break 1; }
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t776 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t777 = ($t776 === 0);
if ($t777) { break 3; }
} while (false);
$t778 = F21::run($l32, 1058432, 5);
$l9 = (int)(($t778 === 0));
} while (false);
do {
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t779 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t780 = ($t779 < 1);
if ($t780) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t781 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t782 = (($l9 & ((int)(($t781 === 0)))) === 0);
if ($t782) { break 4; }
$t783 = $l33;
if ($t783) { break 4; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t784 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t784;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t785 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t786 = (((($l36 < -6917529027641081856)) ? (((($l36 >> 56) & 255)) & 31) : $t785) !== 0);
if ($t786) { break 4; }
$t787 = (($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t787) { break 21; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t788 = __loadI328S($l9);
$t789 = (($t788 >= 0x80000000 ? $t788 - 0x100000000 : $t788) <= __s32(4294967231));
if ($t789) { break 22; }
do {
$t790 = ($l5 === $l6);
if ($t790) { break 1; }
$t791 = __loadI328S((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t792 = (($t791 >= 0x80000000 ? $t791 - 0x100000000 : $t791) <= __s32(4294967231));
if ($t792) { break 24; }
} while (false);
F642::run(($l4 + 200) & 0xFFFFFFFF, $l9, (\is_int($v64 = $l5 - $l31) ? $v64 : __sub64($l5, $l31)), 1748341143);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t793 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t793;
__storeI64($l4 + 856, $l5);
if (($addr = $l4 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t794 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t794;
__storeI64($l4 + 848, $l31);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t795 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 840, $t795);
$t796 = F341::run(($l4 + 840) & 0xFFFFFFFF, 1247832);
$t797 = $t796 & 1;
if ($t797) { break 2; }
if (($addr = $l4 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t798 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t798;
__storeI64($l4 + 1192, $l5);
if (($addr = $l4 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1184, $t799);
if (($addr = $l4 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t800 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1176, $t800);
do {
do {
$t801 = ($l5 > 0);
if ($t801) { break 1; }
$t802 = ($l5 !== -5764607523034234880);
if ($t802) { break 2; }
} while (false);
F73::run(($l4 + 1176) & 0xFFFFFFFF);
if (($addr = $l4 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t803 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t803;
} while (false);
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t804;
if (($addr = $l4 + 1180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t805;
if (($addr = $l4 + 1176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t806;
break 3;
} while (false);
do {
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t808 = ($t807 < 1);
if ($t808) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
$t809 = (($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t809) { break 17; }
$l9 = ($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t810 = __loadI328S($l9);
$t811 = (($t810 >= 0x80000000 ? $t810 - 0x100000000 : $t810) <= __s32(4294967231));
if ($t811) { break 18; }
do {
$t812 = ($l5 === $l6);
if ($t812) { break 1; }
$t813 = __loadI328S((($l24 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t814 = (($t813 >= 0x80000000 ? $t813 - 0x100000000 : $t813) <= __s32(4294967231));
if ($t814) { break 20; }
} while (false);
__storeI64($l4 + 568, -5764607523034234880);
__storeI32($l4 + 556, 0);
__storeI32($l4 + 552, $l9);
$l36 = (\is_int($v64 = $l5 - $l31) ? $v64 : __sub64($l5, $l31));
__storeI64($l4 + 560, $l36);
F65::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 552) & 0xFFFFFFFF);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t815;
__storeI64($l4 + 880, $l5);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t816;
__storeI64($l4 + 872, $l31);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t817 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 864, $t817);
$l31 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l31;
do {
$t818 = ($l5 < 1);
if ($t818) { break 1; }
F64::run(($l4 + 864) & 0xFFFFFFFF);
} while (false);
$t819 = ($l31 === 0);
if ($t819) { break 3; }
F642::run(($l4 + 104) & 0xFFFFFFFF, $l9, $l36, 1748341143);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t820 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t820;
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t821 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t821;
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t822 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t822;
$t823 = F74::run($l13, 24, 1748341143);
$l9 = $t823;
__storeI64($l9 + 16, $l36);
__storeI64($l9 + 8, $l31);
__storeI64($l9, $l5);
break 3;
} while (false);
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l31;
F97::run(($l4 + 1176) & 0xFFFFFFFF, $l5);
F2548::run(($l4 + 840) & 0xFFFFFFFF, 0, $l5, 0, ($l4 + 1176) & 0xFFFFFFFF);
if (($addr = $l4 + 1176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t824 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t824;
if (($addr = $l4 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t825 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t825;
F639::run(($l4 + 176) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l32, $l5);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t826 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t826;
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t827 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t827;
if (($addr = $l4 + 180) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t828 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t828;
if (($addr = $l4 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t829;
if (($addr = $l4 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t830 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t831 = ($t830 === 0);
if ($t831) { break 1; }
F85::run($l32);
} while (false);
do {
if (($addr = $l4 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t832 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t833 = ($t832 < 1);
if ($t833) { break 1; }
F64::run(($l4 + 840) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 952, $l5);
__storeI64($l4 + 944, $l31);
__storeI32($l4 + 940, $l9);
__storeI32($l4 + 936, $l33);
F65::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 936) & 0xFFFFFFFF);
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t834 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t834;
__storeI64($l4 + 928, $l5);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t835 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t835;
__storeI64($l4 + 920, $l31);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t836 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 912, $t836);
do {
if (($addr = $l4 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t837 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t838 = ($t837 < 1);
if ($t838) { break 1; }
F64::run(($l4 + 936) & 0xFFFFFFFF);
} while (false);
do {
$t839 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l31) === 0);
if ($t839) { break 1; }
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t840 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t841 = ($t840 < 1);
if ($t841) { break 1; }
F64::run($l1);
} while (false);
if (($addr = $l4 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t842 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t842);
if (($addr = $l4 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t843 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t843);
if (($addr = $l4 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t844 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t844);
break 2;
} while (false);
$t845 = ($l5 < 1);
if ($t845) { break 1; }
F64::run(($l4 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t846 = (($l7 & 1) === 0);
if ($t846) { break 1; }
F2545::run($l1);
$l31 = $l35;
continue 32;
} while (false);
F2549::run($l1);
$l31 = $l35;
continue 31;
} while (false);
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t848 = ($t847 < 1);
if ($t848) { continue 30; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
continue 30;
} while (false);
F2549::run($l1);
$l31 = $l5;
continue 29;
} while (false);
F48::run(2033683269, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2033683269, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2033683269, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2033683269, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1762);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1898);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1938);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 1992);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2078);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 2358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 2358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t849 = $l44 & 1;
if ($t849) { break 1; }
$t850 = F2540::run($l2, $l5, $l36);
$t851 = (($t850 & 1) === 0);
if ($t851) { break 2; }
} while (false);
$t852 = F2543::run($l1, $l2, $l5, $l36);
$l7 = $t852;
break 2;
} while (false);
do {
$t853 = __loadI328S($l7);
$t854 = (($t853 >= 0x80000000 ? $t853 - 0x100000000 : $t853) >= __s32(4294967232));
if ($t854) { break 1; }
F52::run(776167931, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t855 = ($l36 === $l6);
if ($t855) { break 1; }
$t856 = __loadI328S((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t857 = (($t856 >= 0x80000000 ? $t856 - 0x100000000 : $t856) <= __s32(4294967231));
if ($t857) { break 3; }
} while (false);
F642::run(($l4 + 360) & 0xFFFFFFFF, $l7, (\is_int($v64 = $l36 - $l5) ? $v64 : __sub64($l36, $l5)), 1552335863);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t858 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t858;
__storeI64($l4 + 1168, $l49);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t859 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1160, $t859);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1152, $t860);
F670::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 1152) & 0xFFFFFFFF);
if (($addr = $l4 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t861;
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t862 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t862;
if (($addr = $l4 + 340) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t863 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t863;
if (($addr = $l4 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t864;
do {
$t865 = ($l49 < 1);
if ($t865) { break 1; }
F64::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1184, $l54);
__storeI32($l4 + 1180, $l7);
__storeI32($l4 + 1176, $l9);
__storeI64($l4 + 1192, $l5);
$t866 = F2542::run($l1, ($l4 + 1176) & 0xFFFFFFFF);
$l7 = $t866;
$t867 = ($l5 < 1);
if ($t867) { break 1; }
F64::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
$l53 = $l7 & 65535;
$l7 = ((((($l6 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? $l6 : $l48) & 0xFFFFFFFF);
$l33 = ($l25 + $l7) & 0xFFFFFFFF;
$l9 = ($l26 + $l7) & 0xFFFFFFFF;
$l7 = ($l24 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t868 = ($l6 !== $l36);
if ($t868) { break 1; }
if (($addr = $l1 + 376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t869 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t869;
$l34 = 0;
$l36 = $l6;
break 4;
} while (false);
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t870 = \ord($__bloodpdfEngineM[$addr]);
$l34 = ($t870 + 4294967287) & 0xFFFFFFFF;
$t871 = ($l34 > 23);
if ($t871) { break 1; }
$t872 = ((((1 << ($l34 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t872) { break 1; }
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
$l36 = $l31;
continue 2;
} while (false);
break;
}
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t873 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t873;
$l47 = ($l48 & 0xFFFFFFFF);
$l34 = 0;
$t874 = !(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t874) { break 2; }
$t875 = __loadI328U((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t876 = ($t875 !== 61);
if ($t876) { break 2; }
$l5 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
$l31 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t877 = ($l6 === $l5);
if ($t877) { break 1; }
$l36 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t878 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t878;
$t879 = ((($l7 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t879) { break 2; }
$t880 = ((($l7 + 4294967284) & 0xFFFFFFFF) < 2);
if ($t880) { break 2; }
do {
do {
do {
$t881 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t881 === 0) { break 5; } elseif ($t881 === 1) { break 2; } elseif ($t881 === 2) { break 3; } else { break 1; }
} while (false);
$t882 = ($l7 === 39);
if ($t882) { break 2; }
} while (false);
$l49 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l31 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t883 = (($l31 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t883) { break 1; }
$l31 = $l49;
break 3;
} while (false);
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t884 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t884;
$l33 = ($l7 + 4294967287) & 0xFFFFFFFF;
$t885 = ($l33 > 23);
if ($t885) { break 1; }
$t886 = ((1 << ($l33 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t886) { break 3; }
} while (false);
$t887 = ($l7 === 62);
if ($t887) { break 2; }
$l36 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
do {
$t888 = ($l7 !== 47);
if ($t888) { break 1; }
$t889 = !(($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t889) { break 1; }
$t890 = __loadI328U((($l9 + 1) & 0xFFFFFFFF));
$t891 = ($t890 === 62);
if ($t891) { break 3; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l31 = $l36;
continue 1;
}
} while (false);
F2548::run($l2, $l5, $l31, 1, $l20);
do {
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t892 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t892;
$l36 = (\is_int($v64 = $l5 - $l48) ? $v64 : __sub64($l5, $l48));
$t893 = (($l5 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t893) { break 1; }
$l34 = ($l36 & 0xFFFFFFFF);
break 3;
} while (false);
F45::run(776167931, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l31 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l9 = 0;
$l36 = __add64(((\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1))), 2);
$l5 = $l36;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l52 = (int)(!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
$t894 = $l52;
if ($t894) { break 1; }
if (($addr = $l33) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t895 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t895;
$t896 = ($l34 !== $l7);
if ($t896) { break 2; }
$l31 = $l5;
} while (false);
$l5 = (\is_int($v64 = $l31 - $l36) ? $v64 : __sub64($l31, $l36));
F2550::run($l1, $l5);
do {
do {
$t897 = $l9 & 1;
if ($t897) { break 1; }
$l34 = 0;
$t898 = !(($l36 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t898) { break 7; }
$t899 = ($l36 === $l6);
if ($t899) { break 2; }
$t900 = __loadI328S((($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t901 = (($t900 >= 0x80000000 ? $t900 - 0x100000000 : $t900) > __s32(4294967231));
if ($t901) { break 2; }
F52::run(776167931, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t902 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t902;
F2548::run($l2, $l36, $l31, 1, $l20);
if (($addr = $l1 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t903 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t903;
$l5 = (\is_int($v64 = $l36 - $l5) ? $v64 : __sub64($l36, $l5));
$t904 = !(($l36 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t904) { break 4; }
F45::run(776167931, 328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t905 = ($l31 === $l6);
if ($t905) { break 1; }
$t906 = __loadI328S((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t907 = (($t906 >= 0x80000000 ? $t906 - 0x100000000 : $t906) <= __s32(4294967231));
if ($t907) { break 5; }
} while (false);
F98::run($l20, ($l24 + (($l36 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5);
$l34 = ($l5 & 0xFFFFFFFF);
break 5;
} while (false);
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l9 = ((int)(($l34 === 38))) | $l9;
continue 1;
}
} while (false);
$l34 = ($l5 & 0xFFFFFFFF);
break 2;
} while (false);
F52::run(776167931, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t908 = $l52;
if ($t908) { break 1; }
$t909 = __loadI328U((($l24 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l31 = __add64($l31, (((int)(($t909 === $l7)))));
} while (false);
$l36 = $l31;
break 4;
} while (false);
$l33 = ($l33 + 1) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l5 = $l36;
continue 1;
}
} while (false);
F52::run(776167931, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t910 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t910 + $l37) & 0xFFFFFFFF;
if (($addr = $l1 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t911 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t911;
$l5 = __add64($l46, (((($l40 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l40));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t912 = ($l5 === 0);
if ($t912) { break 2; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t913 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t913;
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$t914 = ($l9 === $l53);
if ($t914) { continue 3; }
continue 1;
}
} while (false);
$t915 = F74::run($l19, 12, 1552335863);
$l7 = $t915;
__storeI32($l7 + 8, $l34);
__storeI32($l7 + 4, $l47);
__storeI32($l7, $l53);
continue 1;
}
} while (false);
F52::run(874170571, 1483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 1483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(874170571, 1483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 1473);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 1473);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l36 = ((($l35 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l35;
$l33 = ($l35 & 0xFFFFFFFF);
$l7 = ($l24 + $l33) & 0xFFFFFFFF;
$l5 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t916 = ($l36 === $l5);
if ($t916) { break 1; }
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t917 = \ord($__bloodpdfEngineM[$addr]);
$t918 = F2287::run($t917);
$t919 = $t918 & 1;
if ($t919) { break 2; }
$l36 = $l5;
} while (false);
$l5 = ((($l36 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l36;
$l32 = ($l36 & 0xFFFFFFFF);
$l7 = ($l24 + $l32) & 0xFFFFFFFF;
$l31 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t920 = ($l5 !== $l31);
if ($t920) { break 1; }
$l31 = $l6;
break 3;
} while (false);
$l31 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t921 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t921;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t922 = ($l9 !== 62);
if ($t922) { continue 1; }
break;
}
} while (false);
$t923 = !(($l35 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t923) { continue 3; }
do {
do {
do {
do {
do {
do {
do {
do {
$t924 = ($l35 === $l6);
if ($t924) { break 1; }
$t925 = __loadI328S((($l24 + $l33) & 0xFFFFFFFF));
$t926 = (($t925 >= 0x80000000 ? $t925 - 0x100000000 : $t925) <= __s32(4294967231));
if ($t926) { break 2; }
} while (false);
do {
$t927 = ($l36 === $l6);
if ($t927) { break 1; }
$t928 = __loadI328S((($l24 + $l32) & 0xFFFFFFFF));
$t929 = (($t928 >= 0x80000000 ? $t928 - 0x100000000 : $t928) <= __s32(4294967231));
if ($t929) { break 3; }
} while (false);
$l5 = (\is_int($v64 = $l36 - $l35) ? $v64 : __sub64($l36, $l35));
$l7 = ($l24 + $l33) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t930 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t931 = ($t930 === 0);
if ($t931) { break 1; }
__storeI64($l4 + 808, -5764607523034234880);
__storeI64($l4 + 800, $l5);
__storeI32($l4 + 796, 0);
__storeI32($l4 + 792, $l7);
$t932 = F299::run(($l4 + 792) & 0xFFFFFFFF, 1248000);
$t933 = (($t932 & 1) === 0);
if ($t933) { continue 11; }
if (($addr = $l1 + 556) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t934 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t934;
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t935 = ($l7 > $l9);
if ($t935) { break 4; }
__storeI32($l1 + 556, $l7);
$t936 = $l7;
if ($t936) { continue 11; }
F2551::run($l1, 1248000);
continue 11;
} while (false);
do {
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t937 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t938 = ($t937 !== 4294967295);
if ($t938) { break 1; }
$l9 = 0;
break 7;
} while (false);
__storeI64($l4 + 784, -5764607523034234880);
__storeI64($l4 + 776, $l5);
__storeI32($l4 + 772, 0);
__storeI32($l4 + 768, $l7);
$t939 = F299::run(($l4 + 768) & 0xFFFFFFFF, 1248264);
$l9 = $t939;
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t940 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t941 = ($t940 === 4294967295);
if ($t941) { break 6; }
__storeI64($l4 + 760, -5764607523034234880);
__storeI64($l4 + 752, $l5);
__storeI32($l4 + 748, 0);
__storeI32($l4 + 744, $l7);
do {
do {
$t942 = F299::run(($l4 + 744) & 0xFFFFFFFF, 1247952);
$t943 = $t942 & 1;
if ($t943) { break 1; }
__storeI64($l4 + 736, -5764607523034234880);
__storeI64($l4 + 728, $l5);
__storeI32($l4 + 724, 0);
__storeI32($l4 + 720, $l7);
$t944 = F299::run(($l4 + 720) & 0xFFFFFFFF, 1248048);
$l33 = $t944;
__storeI64($l4 + 712, -5764607523034234880);
__storeI64($l4 + 704, $l5);
__storeI32($l4 + 700, 0);
__storeI32($l4 + 696, $l7);
F2551::run($l1, ($l4 + 696) & 0xFFFFFFFF);
$t945 = $l33 & 1;
if ($t945) { break 2; }
break 9;
} while (false);
__storeI64($l4 + 712, -5764607523034234880);
__storeI64($l4 + 704, $l5);
__storeI32($l4 + 700, 0);
__storeI32($l4 + 696, $l7);
F2551::run($l1, ($l4 + 696) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t946 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t947 = ($t946 === 0);
if ($t947) { break 4; }
__storeI64($l4 + 688, -5764607523034234880);
__storeI64($l4 + 680, $l5);
__storeI32($l4 + 676, 0);
__storeI32($l4 + 672, $l7);
$t948 = F299::run(($l4 + 672) & 0xFFFFFFFF, 1248048);
$t949 = (($t948 & 1) === 0);
if ($t949) { continue 10; }
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t950 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t950;
$l9 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t951 = ($l9 > $l7);
if ($t951) { break 5; }
__storeI32($l1 + 776, $l9);
continue 10;
} while (false);
F52::run(874170571, 828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(874170571, 828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(874170571, 849);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l1 + 536, 0);
__storeI32($l1 + 760, 4294967295);
continue 6;
} while (false);
F45::run(874170571, 909);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 712, -5764607523034234880);
__storeI64($l4 + 704, $l5);
__storeI32($l4 + 700, 0);
__storeI32($l4 + 696, $l7);
F2551::run($l1, ($l4 + 696) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t952 = (($l9 & 1) === 0);
if ($t952) { break 1; }
if (($addr = $l1 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t953 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t954 = ($t953 === 0);
if ($t954) { break 2; }
} while (false);
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t955 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t955;
break 2;
} while (false);
$t956 = F2534::run($l1);
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t957 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t957;
$t958 = ($t956 !== $l9);
if ($t958) { break 1; }
$t959 = F2535::run($l1);
$t960 = (($t959 & 1) === 0);
if ($t960) { continue 4; }
__storeI64($l1 + 752, $l31);
__storeI328($l0 + 20, 1);
__storeI328($l0, 1);
if (($addr = $l1 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t961 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t961;
__storeI64($l10, $l5);
if (($addr = $l1 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t962 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t962);
if (($addr = $l1 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t963 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t963);
if (($addr = $l1 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t964 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 24, $t964);
if (($addr = $l1 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t965 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 16, $t965);
__storeI6432($l0 + 12, $l5);
if (($addr = $l1 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t966 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 8, $t966);
break 6;
} while (false);
$t967 = ($l9 !== 4294967295);
if ($t967) { continue 3; }
if (($addr = $l1 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t968 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t969 = $t968;
if ($t969) { continue 3; }
if (($addr = $l1 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t970 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t971 = ($t970 === 4294967295);
if ($t971) { continue 3; }
if (($addr = $l1 + 799) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t972 = \ord($__bloodpdfEngineM[$addr]);
$t973 = $t972 & 1;
if ($t973) { continue 3; }
if (($addr = $l1 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t974 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t975 = $t974;
if ($t975) { continue 3; }
if (($addr = $l1 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t976 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t977 = (((int)(($t976 === 0))) === 0);
if ($t977) { continue 3; }
$t978 = F2534::run($l1);
if (($addr = $l1 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t979 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t980 = ($t978 !== $t979);
if ($t980) { continue 3; }
__storeI64($l4 + 1192, -5764607523034234880);
__storeI64($l4 + 1184, $l5);
__storeI32($l4 + 1180, 0);
__storeI32($l4 + 1176, $l7);
$t981 = F299::run(($l4 + 1176) & 0xFFFFFFFF, 1247592);
$t982 = $t981 & 1;
if ($t982) { continue 3; }
__storeI64($l4 + 1168, -5764607523034234880);
__storeI64($l4 + 1160, $l5);
__storeI32($l4 + 1156, 0);
__storeI32($l4 + 1152, $l7);
$t983 = F299::run(($l4 + 1152) & 0xFFFFFFFF, 1247736);
$t984 = $t983 & 1;
if ($t984) { continue 3; }
__storeI64($l4 + 1144, -5764607523034234880);
__storeI64($l4 + 1136, $l5);
__storeI32($l4 + 1132, 0);
__storeI32($l4 + 1128, $l7);
$t985 = F299::run(($l4 + 1128) & 0xFFFFFFFF, 1247640);
$t986 = $t985 & 1;
if ($t986) { continue 3; }
__storeI64($l4 + 1120, -5764607523034234880);
__storeI64($l4 + 1112, $l5);
__storeI32($l4 + 1108, 0);
__storeI32($l4 + 1104, $l7);
$t987 = F299::run(($l4 + 1104) & 0xFFFFFFFF, 1248312);
$t988 = $t987 & 1;
if ($t988) { continue 3; }
__storeI64($l4 + 1096, -5764607523034234880);
__storeI64($l4 + 1088, $l5);
__storeI32($l4 + 1084, 0);
__storeI32($l4 + 1080, $l7);
$t989 = F299::run(($l4 + 1080) & 0xFFFFFFFF, 1247616);
$t990 = $t989 & 1;
if ($t990) { continue 3; }
__storeI64($l4 + 1072, -5764607523034234880);
__storeI64($l4 + 1064, $l5);
__storeI32($l4 + 1060, 0);
__storeI32($l4 + 1056, $l7);
$t991 = F299::run(($l4 + 1056) & 0xFFFFFFFF, 1248000);
$t992 = $t991 & 1;
if ($t992) { continue 3; }
__storeI64($l4 + 1048, -5764607523034234880);
__storeI64($l4 + 1040, $l5);
__storeI32($l4 + 1036, 0);
__storeI32($l4 + 1032, $l7);
$t993 = F299::run(($l4 + 1032) & 0xFFFFFFFF, 1248120);
$t994 = $t993 & 1;
if ($t994) { continue 3; }
__storeI64($l4 + 1024, -5764607523034234880);
__storeI64($l4 + 1016, $l5);
__storeI32($l4 + 1012, 0);
__storeI32($l4 + 1008, $l7);
$t995 = F299::run(($l4 + 1008) & 0xFFFFFFFF, 1248288);
$t996 = $t995 & 1;
if ($t996) { continue 3; }
__storeI64($l4 + 1000, -5764607523034234880);
__storeI64($l4 + 992, $l5);
__storeI32($l4 + 988, 0);
__storeI32($l4 + 984, $l7);
$t997 = F299::run(($l4 + 984) & 0xFFFFFFFF, 1248024);
$t998 = $t997 & 1;
if ($t998) { continue 3; }
do {
if (($addr = $l1 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t999 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t999 + 1) & 0xFFFFFFFF;
$t1000 = ($l7 === 0);
if ($t1000) { break 1; }
__storeI32($l1 + 784, $l7);
if (($addr = $l1 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1001 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1002 = ($l7 < $t1001);
if ($t1002) { continue 4; }
__storeI64($l1 + 752, $l31);
__storeI328($l1 + 798, 1);
__storeI328($l0 + 20, 0);
__storeI328($l0, 1);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1003 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10, $t1003);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1004 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 8, $t1004);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1005 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 16, $t1005);
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1006 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l10 + 24, $t1006);
if (($addr = $l1 + 788) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1007 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 16, $t1007);
if (($addr = $l1 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1008 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l0 + 12, $t1008);
if (($addr = $l1 + 780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1009 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 8, $t1009);
break 6;
} while (false);
F45::run(874170571, 1005);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
continue 1;
}
break;
}
} while (false);
__storeI328($l0, 0);
__storeI64($l1 + 752, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1200) & 0xFFFFFFFF;
}
}
