<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1824 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 864) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
do {
$t0 = ($l11 > 31);
if ($t0) { break 1; }
if (($addr = $l10 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1 & 1;
if ($t2) { break 1; }
do {
$t3 = F1393::run($l1);
$t4 = $t3 & 1;
if ($t4) { break 1; }
$l11 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t6);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t7);
$l13 = 1;
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t8;
$t9 = ($l14 > 0);
if ($t9) { break 1; }
$t10 = ($l14 !== -5764607523034234880);
if ($t10) { break 3; }
} while (false);
F73::run($l11);
break 2;
} while (false);
$l15 = ((($l12 + 328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t11;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = (int)(($l14 < -6917529027641081856));
$l16 = ($l13) ? (((($l14 >> 56) & 255)) & 31) : $t12;
F97::run(($l12 + 840) & 0xFFFFFFFF, $l16);
$l17 = ($l11 + 1) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l13) ? $l1 : $t13;
$l19 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l20 = ((($l12 + 456) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = ((($l12 + 736) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l12 + 680) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ((($l12 + 568) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ((($l12 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t14;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t15;
$l27 = 0;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l28 & 0xFFFFFFFF);
$l29 = $l27 & 255;
$l14 = $l28;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = !(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t16) { break 3; }
$l30 = ($l18 + $l13) & 0xFFFFFFFF;
if (($addr = $l30) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t17;
$t18 = ($l29 === 0);
if ($t18) { break 2; }
$l31 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
do {
$t19 = ($l11 !== 92);
if ($t19) { break 1; }
$t20 = !(($l31 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
F99::run(($l12 + 840) & 0xFFFFFFFF, 92);
$t21 = __loadI328U((($l30 + 1) & 0xFFFFFFFF));
F99::run(($l12 + 840) & 0xFFFFFFFF, $t21);
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
continue 2;
} while (false);
break;
}
F99::run(($l12 + 840) & 0xFFFFFFFF, $l11);
$l27 = (($l11 === $l29)) ? 0 : $l27;
$l28 = $l31;
continue 24;
} while (false);
$t22 = ($l11 === 34);
if ($t22) { break 2; }
$t23 = ($l11 === 39);
if ($t23) { break 2; }
do {
do {
$t24 = ($l28 === 0);
if ($t24) { break 1; }
$t25 = __loadI328U((($l19 + $l13) & 0xFFFFFFFF));
$l13 = $t25;
$t26 = F1825::run($l13);
$t27 = $t26 & 1;
if ($t27) { break 2; }
$t28 = ($l13 === 45);
if ($t28) { break 2; }
$t29 = ($l13 === 95);
if ($t29) { break 2; }
} while (false);
$l32 = (\is_int($v64 = $l28 + 4) ? $v64 : __add64($l28, 4));
$t30 = (($l16 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t30) { break 1; }
F67::run(($l12 + 176) & 0xFFFFFFFF, $l1, $l28, $l32);
if (($addr = $l12 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t31;
__storeI64($l12 + 448, $l14);
if (($addr = $l12 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 440, $t32);
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 432, $t33);
$t34 = F299::run(($l12 + 432) & 0xFFFFFFFF, 1225232);
$l13 = $t34;
do {
$t35 = ($l14 < 1);
if ($t35) { break 1; }
F64::run(($l12 + 432) & 0xFFFFFFFF);
} while (false);
$t36 = (($l13 & 1) === 0);
if ($t36) { break 1; }
$l27 = 1;
$l11 = 0;
$l33 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l18 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = $l33;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = !(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t37) { break 4; }
$t38 = (($l27 >= 0x80000000 ? $l27 - 0x100000000 : $l27) < __s32(1));
if ($t38) { break 4; }
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t39;
$l34 = $l29 & 255;
$t40 = ($l34 === 0);
if ($t40) { break 2; }
$l31 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
do {
$t41 = ($l11 !== 92);
if ($t41) { break 1; }
$t42 = !(($l31 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t42) { break 1; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
continue 2;
} while (false);
break;
}
$l29 = (($l11 === $l34)) ? 0 : $l29;
$l33 = $l31;
continue 2;
} while (false);
break;
}
do {
do {
do {
do {
$t43 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t43 === 0) { break 4; } elseif ($t43 === 1) { break 3; } elseif ($t43 === 2) { break 3; } elseif ($t43 === 3) { break 3; } elseif ($t43 === 4) { break 3; } elseif ($t43 === 5) { break 4; } elseif ($t43 === 6) { break 1; } elseif ($t43 === 7) { break 2; } else { break 3; }
} while (false);
$l13 = ($l27 + 1) & 0xFFFFFFFF;
$t44 = (($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l27 >= 0x80000000 ? $l27 - 0x100000000 : $l27));
if ($t44) { break 10; }
$l11 = 0;
$l27 = $l13;
break 3;
} while (false);
$l11 = 0;
$l27 = ($l27 + 4294967295) & 0xFFFFFFFF;
$t45 = $l27;
if ($t45) { break 2; }
$l14 = $l33;
break 5;
} while (false);
$l11 = 0;
} while (false);
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : __add64($l33, 1));
continue 2;
} while (false);
break;
}
$t46 = $l27;
if ($t46) { break 2; }
} while (false);
F67::run(($l12 + 152) & 0xFFFFFFFF, $l1, $l32, $l14);
if (($addr = $l12 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t47;
__storeI64($l12 + 832, $l31);
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t48;
__storeI64($l12 + 824, $l28);
if (($addr = $l12 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 820, $t49);
if (($addr = $l12 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t50;
__storeI32($l12 + 816, $l13);
$l11 = (int)(($l31 < -6917529027641081856));
$l28 = ($l11) ? (((($l31 >> 56) & 255)) & 31) : $l28;
$l34 = ($l11) ? (($l12 + 816) & 0xFFFFFFFF) : $l13;
$l32 = 0;
$l11 = 0;
$l35 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l30 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l34 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l31 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)));
$t51 = $l29;
if ($t51) { break 5; }
if (($addr = $l13) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t52;
$l27 = $l30 & 255;
$t53 = ($l27 === 0);
if ($t53) { break 2; }
$l33 = (\is_int($v64 = $l31 + 1) ? $v64 : __add64($l31, 1));
do {
$t54 = ($l11 !== 92);
if ($t54) { break 1; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 2) ? $v64 : __add64($l31, 2));
$t55 = (($l33 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t55) { continue 2; }
} while (false);
break;
}
$l30 = (($l11 === $l27)) ? 0 : $l30;
$l32 = $l33;
continue 2;
} while (false);
break;
}
do {
do {
do {
do {
do {
$t56 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t56 === 0) { break 4; } elseif ($t56 === 1) { break 3; } elseif ($t56 === 2) { break 3; } elseif ($t56 === 3) { break 3; } elseif ($t56 === 4) { break 3; } elseif ($t56 === 5) { break 4; } elseif ($t56 === 6) { break 1; } elseif ($t56 === 7) { break 2; } else { break 3; }
} while (false);
$l13 = ($l35 + 1) & 0xFFFFFFFF;
$t57 = (($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35));
if ($t57) { break 12; }
$l11 = 0;
$l35 = $l13;
break 3;
} while (false);
$l11 = 0;
$l35 = ($l35 - ((int)((($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35) > __s32(0))))) & 0xFFFFFFFF;
break 2;
} while (false);
$l13 = (int)(($l11 !== 44));
$l11 = 0;
$t58 = $l13;
if ($t58) { break 1; }
$t59 = ($l35 === 0);
if ($t59) { break 2; }
} while (false);
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1));
continue 2;
} while (false);
break;
}
F67::run(($l12 + 104) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, 0, $l32);
if (($addr = $l12 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 424, $t60);
if (($addr = $l12 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 416, $t61);
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 408, $t62);
F65::run(($l12 + 80) & 0xFFFFFFFF, ($l12 + 408) & 0xFFFFFFFF);
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t63;
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t64;
if (($addr = $l12 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t65;
if (($addr = $l12 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t66;
if (($addr = $l12 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t68 = ($t67 < 1);
if ($t68) { break 2; }
F64::run(($l12 + 408) & 0xFFFFFFFF);
break 2;
} while (false);
F65::run(($l12 + 128) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF);
$l32 = 0;
if (($addr = $l12 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t69;
if (($addr = $l12 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t70;
if (($addr = $l12 + 132) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t71;
if (($addr = $l12 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t72;
} while (false);
__storeI32($l12 + 792, $l11);
__storeI32($l12 + 796, $l13);
__storeI64($l12 + 800, $l36);
__storeI64($l12 + 808, $l33);
do {
do {
do {
$t73 = !(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN));
if ($t73) { break 1; }
if (($addr = $l12 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t74;
if (($addr = $l12 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F67::run(($l12 + 56) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, (\is_int($v64 = $l32 + 1) ? $v64 : __add64($l32, 1)), (($l31 < -6917529027641081856)) ? (((($l31 >> 56) & 255)) & 31) : $t75);
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t76;
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t77;
if (($addr = $l12 + 60) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t78;
if (($addr = $l12 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t79;
do {
if (($addr = $l12 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l12 + 816) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 400, $l31);
__storeI64($l12 + 392, $l28);
__storeI32($l12 + 388, $l13);
__storeI32($l12 + 384, $l11);
F65::run(($l12 + 32) & 0xFFFFFFFF, ($l12 + 384) & 0xFFFFFFFF);
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t82;
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t83;
if (($addr = $l12 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t84;
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t85;
if (($addr = $l12 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t87 = ($t86 < 1);
if ($t87) { break 3; }
$l30 = ($l12 + 384) & 0xFFFFFFFF;
break 2;
} while (false);
$l28 = 0;
$l13 = 0;
$l11 = 1097352;
do {
if (($addr = $l12 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t89 = ($t88 >= 1);
if ($t89) { break 1; }
$l31 = 0;
break 3;
} while (false);
$l30 = ($l12 + 816) & 0xFFFFFFFF;
$l31 = 0;
} while (false);
F64::run($l30);
} while (false);
__storeI64($l12 + 784, $l31);
__storeI64($l12 + 776, $l28);
__storeI32($l12 + 772, $l13);
__storeI32($l12 + 768, $l11);
do {
if (($addr = $l10 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t90;
$t91 = ($l13 < 1024);
if ($t91) { break 1; }
do {
$t92 = ($l31 < 1);
if ($t92) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
do {
$t93 = ($l33 < 1);
if ($t93) { break 1; }
F64::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$t96 = __loadI6432U($l12 + 840);
F85::run($t96);
} while (false);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 26;
} while (false);
__storeI32($l10 + 8, ($l13 + 1) & 0xFFFFFFFF);
if (($addr = $l12 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 360, $t97);
if (($addr = $l12 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 368, $t98);
if (($addr = $l12 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t99;
__storeI64($l12 + 376, $l31);
do {
do {
$t100 = ($l31 > 0);
if ($t100) { break 1; }
$t101 = ($l31 !== -5764607523034234880);
if ($t101) { break 2; }
} while (false);
F73::run(($l12 + 360) & 0xFFFFFFFF);
if (($addr = $l12 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t102;
} while (false);
$t103 = F1607::run($l26, $l25, ($l12 + 360) & 0xFFFFFFFF);
$l13 = $t103;
do {
$t104 = ($l31 < 1);
if ($t104) { break 1; }
F64::run(($l12 + 360) & 0xFFFFFFFF);
} while (false);
do {
$t105 = (($l13 & 1) === 0);
if ($t105) { break 1; }
do {
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = ($t108 === 0);
if ($t109) { break 1; }
$t110 = __loadI6432U($l12 + 840);
F85::run($t110);
} while (false);
if (($addr = $l12 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t111);
if (($addr = $l12 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 8, $t112);
if (($addr = $l12 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15, $t113);
do {
do {
if (($addr = $l12 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t114;
$t115 = ($l14 > 0);
if ($t115) { break 1; }
$t116 = ($l14 !== -5764607523034234880);
if ($t116) { break 2; }
} while (false);
F73::run($l15);
} while (false);
do {
$t117 = ($l33 < 1);
if ($t117) { break 1; }
F64::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
__storeI328($l12 + 328, 1);
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$t119 = ($t118 !== 1);
if ($t119) { break 1; }
F1024::run($l9);
} while (false);
if (($addr = $l12 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 24, $t120);
if (($addr = $l12 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t121);
if (($addr = $l12 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t122);
if (($addr = $l12 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t123);
$l13 = 0;
break 26;
} while (false);
do {
do {
$t124 = ($l6 !== 4294967295);
if ($t124) { break 1; }
F1820::run(($l12 + 680) & 0xFFFFFFFF, $l2, $l3, ($l12 + 792) & 0xFFFFFFFF);
break 2;
} while (false);
F1821::run(($l12 + 680) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF);
} while (false);
__storeI328($l12 + 736, 0);
do {
if (($addr = $l12 + 680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t125 = \ord($__bloodpdfEngineM[$addr]);
$t126 = ($t125 === 0);
if ($t126) { break 1; }
if (($addr = $l22 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 728, $t127);
if (($addr = $l22 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 720, $t128);
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 712, $t129);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 304, $t130);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 312, $t131);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 320, $t132);
F994::run(($l12 + 304) & 0xFFFFFFFF);
if (($addr = $l12 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 672, $t133);
if (($addr = $l12 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 664, $t134);
if (($addr = $l12 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 656, $t135);
if (($addr = $l12 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t136;
__storeI64($l12 + 296, $l31);
if (($addr = $l12 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 280, $t137);
if (($addr = $l12 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 288, $t138);
$t139 = ($l31 > 0);
if ($t139) { break 7; }
$t140 = ($l31 === -5764607523034234880);
if ($t140) { break 7; }
break 8;
} while (false);
$t141 = ($l33 < 1);
if ($t141) { break 8; }
F64::run(($l12 + 792) & 0xFFFFFFFF);
break 8;
} while (false);
do {
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t142;
$t143 = (($l14 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN));
if ($t143) { break 1; }
do {
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t145 = ($t144 === 0);
if ($t145) { break 1; }
$t146 = __loadI6432U($l12 + 840);
F85::run($t146);
} while (false);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 25;
} while (false);
__storeI64($l10, (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1)));
if (($addr = $l30) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t147 = \ord($__bloodpdfEngineM[$addr]);
F99::run(($l12 + 840) & 0xFFFFFFFF, $t147);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : __add64($l28, 1));
break 22;
} while (false);
if (($addr = $l12 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t148;
if (($addr = $l12 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t149;
F639::run(($l12 + 200) & 0xFFFFFFFF, (($l14 === 0)) ? 1298688 : $l30, $l14);
if (($addr = $l12 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t150;
if (($addr = $l12 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t151;
if (($addr = $l12 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t152;
if (($addr = $l12 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t153);
__storeI64($l0 + 16, $l14);
__storeI32($l0 + 12, $l11);
__storeI32($l0 + 8, $l13);
$l13 = 1;
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t155 = ($t154 === 0);
if ($t155) { break 23; }
F85::run($l30);
break 23;
} while (false);
F99::run(($l12 + 840) & 0xFFFFFFFF, $l11);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : __add64($l28, 1));
$l27 = $l11;
continue 21;
} while (false);
F45::run(1745679537, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1745679537, 354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l12 + 280) & 0xFFFFFFFF);
} while (false);
$t156 = F74::run(($l12 + 656) & 0xFFFFFFFF, 24, 3491359075);
$l13 = $t156;
if (($addr = $l12 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t157);
if (($addr = $l12 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t158);
if (($addr = $l12 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t159);
F1824::run(($l12 + 248) & 0xFFFFFFFF, ($l12 + 712) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 656) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, $l10, $l17);
if (($addr = $l12 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t160, $t161, $t162);
if (($addr = $l12 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 648, $t163);
if (($addr = $l12 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 640, $t164);
if (($addr = $l12 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 632, $t165);
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 624, $t166);
$t167 = ($l6 === 4294967295);
if ($t167) { break 3; }
$t168 = F1393::run(($l12 + 712) & 0xFFFFFFFF);
$l13 = $t168;
do {
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t170 = ($t169 < 1);
if ($t170) { break 1; }
F64::run(($l12 + 712) & 0xFFFFFFFF);
} while (false);
$t171 = (($l13 & 1) === 0);
if ($t171) { break 2; }
if (($addr = $l12 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t172 = \ord($__bloodpdfEngineM[$addr]);
$t173 = ($t172 === 0);
if ($t173) { break 5; }
F1826::run(($l12 + 8) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF, $l24);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t174;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t175;
if (($addr = $l12 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t176;
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t177;
do {
if (($addr = $l12 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t178 = \ord($__bloodpdfEngineM[$addr]);
$t179 = ($t178 !== 1);
if ($t179) { break 1; }
F1024::run(($l12 + 624) & 0xFFFFFFFF);
} while (false);
do {
$t180 = ($l33 < 1);
if ($t180) { break 1; }
F64::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 604, $l11);
__storeI32($l12 + 600, $l13);
__storeI64($l12 + 616, $l31);
__storeI64($l12 + 608, $l28);
$l11 = (int)(($l31 < -6917529027641081856));
$t181 = ((($l11) ? (((($l31 >> 56) & 255)) & 31) : $l28) !== 19);
if ($t181) { break 4; }
$t182 = F21::run(($l11) ? (($l12 + 600) & 0xFFFFFFFF) : $l13, 1060322, 19);
$t183 = $t182;
if ($t183) { break 4; }
$t184 = ($l31 < 1);
if ($t184) { break 1; }
F64::run(($l12 + 600) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI328($l12 + 568, 0);
break 7;
} while (false);
$t185 = ($l33 < 1);
if ($t185) { break 5; }
break 4;
} while (false);
do {
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 < 1);
if ($t187) { break 1; }
F64::run(($l12 + 712) & 0xFFFFFFFF);
} while (false);
$t188 = ($l33 >= 1);
if ($t188) { break 3; }
break 4;
} while (false);
if (($addr = $l12 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23, $t189);
if (($addr = $l12 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 8, $t190);
if (($addr = $l12 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 16, $t191);
__storeI328($l12 + 568, 1);
if (($addr = $l10 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
$t193 = $t192;
if ($t193) { break 5; }
if (($addr = $l12 + 736) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t194 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t194;
break 8;
} while (false);
$t195 = ($l33 < 1);
if ($t195) { break 2; }
} while (false);
F64::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
if (($addr = $l12 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 592, $t196);
if (($addr = $l12 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 584, $t197);
if (($addr = $l12 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 576, $t198);
if (($addr = $l12 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t199;
__storeI64($l12 + 568, $l31);
$l11 = ($l31 & 0xFFFFFFFF);
} while (false);
if (($addr = $l10 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t200 = \ord($__bloodpdfEngineM[$addr]);
$t201 = ($t200 === 0);
if ($t201) { break 3; }
$t202 = (($l11 & 255) !== 1);
if ($t202) { break 2; }
} while (false);
F1024::run(($l12 + 568) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 736) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t203 = \ord($__bloodpdfEngineM[$addr]);
$t204 = ($t203 !== 1);
if ($t204) { break 1; }
F1024::run(($l12 + 736) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t206 = ($t205 < 1);
if ($t206) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t208 = ($t207 === 0);
if ($t208) { break 8; }
$t209 = __loadI6432U($l12 + 840);
F85::run($t209);
break 8;
} while (false);
if (($addr = $l12 + 736) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t210 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t210;
$t211 = (($l11 & 255) === 0);
if ($t211) { break 2; }
} while (false);
do {
$t212 = (($l13 & 255) !== 1);
if ($t212) { break 1; }
F1024::run(($l12 + 736) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
if (($addr = $l23 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t215;
__storeI64($l12 + 560, $l28);
if (($addr = $l23 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t216;
__storeI64($l12 + 552, $l31);
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 544, $t217);
do {
do {
$l13 = (int)(($l28 < -6917529027641081856));
$l31 = ($l13) ? (((($l28 >> 56) & 255)) & 31) : $l31;
$t218 = ((65536 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t218) { break 1; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t219;
$t220 = !__ltu64(((\is_int($v64 = 65536 - $l31) ? $v64 : __sub64(65536, $l31))), $l33);
if ($t220) { break 2; }
} while (false);
do {
$t221 = ($l28 < 1);
if ($t221) { break 1; }
F64::run(($l12 + 544) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t223 = ($t222 === 0);
if ($t223) { break 1; }
$t224 = __loadI6432U($l12 + 840);
F85::run($t224);
} while (false);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 7;
} while (false);
__storeI64($l10, (\is_int($v64 = $l33 + $l31) ? $v64 : __add64($l33, $l31)));
if (($addr = $l12 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F98::run(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 544) & 0xFFFFFFFF) : $t225, $l31);
if (($addr = $l12 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t227 = ($t226 < 1);
if ($t227) { break 3; }
$l13 = ($l12 + 544) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t228 = (($l13 & 255) === 0);
if ($t228) { break 1; }
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 224, $t229);
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 232, $t230);
if (($addr = $l21 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t231;
__storeI64($l12 + 240, $l31);
if (($addr = $l12 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t232;
do {
do {
$t233 = ($l31 > 0);
if ($t233) { break 1; }
$t234 = ($l31 !== -5764607523034234880);
if ($t234) { break 2; }
} while (false);
F73::run(($l12 + 224) & 0xFFFFFFFF);
if (($addr = $l12 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t235;
} while (false);
$t236 = F1607::run($l26, $l25, ($l12 + 224) & 0xFFFFFFFF);
$l13 = $t236;
do {
$t237 = ($l31 < 1);
if ($t237) { break 1; }
F64::run(($l12 + 224) & 0xFFFFFFFF);
} while (false);
do {
$t238 = (($l13 & 1) === 0);
if ($t238) { break 1; }
do {
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t240 = ($t239 < 1);
if ($t240) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t242 = ($t241 === 0);
if ($t242) { break 1; }
$t243 = __loadI6432U($l12 + 840);
F85::run($t243);
} while (false);
if (($addr = $l21 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 271, $t244);
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 263, $t245);
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 255, $t246);
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$t248 = ($t247 !== 1);
if ($t248) { break 1; }
F1024::run($l9);
} while (false);
__storeI328($l9, 1);
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1, $t249);
if (($addr = $l12 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 9, $t250);
if (($addr = $l12 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 17, $t251);
if (($addr = $l12 + 271) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 24, $t252);
$l13 = 0;
break 7;
} while (false);
$t253 = ($l28 < 1);
if ($t253) { break 1; }
F64::run($l21);
} while (false);
do {
do {
do {
$t254 = $l29;
if ($t254) { break 1; }
__storeI328($l12 + 512, 0);
F1824::run(($l12 + 456) & 0xFFFFFFFF, ($l12 + 768) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 512) & 0xFFFFFFFF, $l10, $l17);
do {
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t256 = ($t255 < 1);
if ($t256) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
if (($addr = $l12 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t257 = \ord($__bloodpdfEngineM[$addr]);
$t258 = ($t257 === 0);
if ($t258) { break 2; }
do {
if (($addr = $l12 + 512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t259 = \ord($__bloodpdfEngineM[$addr]);
$t260 = ($t259 !== 1);
if ($t260) { break 1; }
F1024::run(($l12 + 512) & 0xFFFFFFFF);
} while (false);
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t261;
__storeI64($l12 + 504, $l28);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t262;
__storeI64($l12 + 496, $l31);
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 488, $t263);
do {
$l13 = (int)(($l28 < -6917529027641081856));
$l31 = ($l13) ? (((($l28 >> 56) & 255)) & 31) : $l31;
$t264 = ((65536 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t264) { break 1; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t265;
$t266 = !__ltu64(((\is_int($v64 = 65536 - $l31) ? $v64 : __sub64(65536, $l31))), $l33);
if ($t266) { break 4; }
} while (false);
do {
$t267 = ($l28 < 1);
if ($t267) { break 1; }
F64::run(($l12 + 488) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t269 = ($t268 === 0);
if ($t269) { break 1; }
$t270 = __loadI6432U($l12 + 840);
F85::run($t270);
} while (false);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 8;
} while (false);
do {
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 < 1);
if ($t272) { break 1; }
F64::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t274 = ($t273 === 0);
if ($t274) { break 7; }
$t275 = __loadI6432U($l12 + 840);
F85::run($t275);
break 7;
} while (false);
do {
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t277 = ($t276 === 0);
if ($t277) { break 1; }
$t278 = __loadI6432U($l12 + 840);
F85::run($t278);
} while (false);
$l13 = 0;
if (($addr = $l12 + 512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t279 = \ord($__bloodpdfEngineM[$addr]);
$t280 = ($t279 === 0);
if ($t280) { break 6; }
if (($addr = $l12 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 271, $t281);
if (($addr = $l12 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 263, $t282);
if (($addr = $l12 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 255, $t283);
do {
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t284 = \ord($__bloodpdfEngineM[$addr]);
$t285 = ($t284 !== 1);
if ($t285) { break 1; }
F1024::run($l9);
} while (false);
__storeI328($l9, 1);
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 1, $t286);
if (($addr = $l12 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 9, $t287);
if (($addr = $l12 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 17, $t288);
if (($addr = $l12 + 271) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 24, $t289);
break 6;
} while (false);
__storeI64($l10, (\is_int($v64 = $l33 + $l31) ? $v64 : __add64($l33, $l31)));
if (($addr = $l12 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F98::run(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 488) & 0xFFFFFFFF) : $t290, $l31);
if (($addr = $l12 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = ($t291 < 1);
if ($t292) { break 2; }
$l13 = ($l12 + 488) & 0xFFFFFFFF;
} while (false);
F64::run($l13);
} while (false);
$l28 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t293 = ($l28 !== 0);
if ($t293) { break 1; }
F45::run(1745679537, 647);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = 0;
continue 1;
}
} while (false);
__storeI328($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 864) & 0xFFFFFFFF;
}
}
