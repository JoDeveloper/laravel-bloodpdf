<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F697 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l11 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__fill($__bloodpdfEngineM, ($l11 + 696) & 0xFFFFFFFF, 0, 48);
do {
$t0 = ($l7 > 64);
if ($t0) { break 1; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !(($t1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
$t3 = F341::run($l1, 1233240);
$t4 = $t3 & 1;
if ($t4) { break 1; }
F702::run(($l11 + 888) & 0xFFFFFFFF, $l1);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
F2321::run((($l12 === 0)) ? 1298688 : $t5, $l12, ($l11 + 888) & 0xFFFFFFFF, $l2, $l3, (($l13 === 0)) ? 1298688 : $t7, $l13, $l9, $l10);
if (($addr = $l11 + 888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F251::run($t9, $t10, $t11);
break 2;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t12;
$l15 = ($l14 + 4294967272) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t13;
$l12 = -1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$t14 = ($l16 === $l12);
if ($t14) { break 2; }
$l15 = ($l15 + 24) & 0xFFFFFFFF;
$t15 = F341::run($l15, 1233264);
$t16 = (($t15 & 1) === 0);
if ($t16) { continue 1; }
break 3;
}
} while (false);
$t17 = (($l16 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
__storeI64($l11 + 952, 0);
__storeI64($l11 + 944, 0);
__storeI64($l11 + 936, 0);
F98::run(($l11 + 936) & 0xFFFFFFFF, 1089808, 4);
$l15 = $l14;
$l12 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l16 === $l12);
if ($t18) { break 2; }
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = (int)(($l12 === 0));
$l13 = __add64($t19, (($l17) ? 0 : 2));
$t20 = __loadI64((($l15 + 16) & 0xFFFFFFFF));
$l18 = $t20;
$t21 = __loadI64((($l15 + 8) & 0xFFFFFFFF));
$l19 = (int)(($l18 < -6917529027641081856));
$l20 = ($l19) ? (((($l18 >> 56) & 255)) & 31) : $t21;
$l18 = (\is_int($v64 = $l13 + $l20) ? $v64 : __add64($l13, $l20));
$t22 = (($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t22) { break 3; }
$l13 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
$t23 = ($l13 === 0);
if ($t23) { break 4; }
do {
$t24 = (($l13 ^ \PHP_INT_MIN) < (4097 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l11 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t25 === 0);
if ($t26) { break 7; }
$l13 = 0;
$l15 = 0;
$l17 = 1097352;
if (($addr = $l11 + 936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t27;
$l12 = 0;
break 6;
} while (false);
do {
$t28 = $l17;
if ($t28) { break 1; }
F98::run(($l11 + 936) & 0xFFFFFFFF, 1093908, 2);
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F98::run(($l11 + 936) & 0xFFFFFFFF, ($l19) ? $l15 : $t29, $l20);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F99::run(($l11 + 936) & 0xFFFFFFFF, 41);
if (($addr = $l11 + 936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t30;
if (($addr = $l11 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t31;
F639::run(($l11 + 288) & 0xFFFFFFFF, (($l12 === 0)) ? 1298688 : $l19, $l12);
if (($addr = $l11 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t32;
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t33;
if (($addr = $l11 + 292) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t34;
if (($addr = $l11 + 288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t35;
if (($addr = $l11 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 !== 0);
if ($t37) { break 3; }
break 5;
} while (false);
F45::run(1958911641, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1958911641, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l19);
break 2;
} while (false);
$l12 = 0;
$l15 = 0;
$l17 = 1097352;
$l13 = 0;
} while (false);
__storeI64($l11 + 880, $l13);
__storeI64($l11 + 872, $l12);
__storeI32($l11 + 868, $l15);
__storeI32($l11 + 864, $l17);
__storeI64($l11 + 840, 0);
__storeI64($l11 + 848, 0);
__storeI64($l11 + 856, 0);
$l21 = (($l16 === 0)) ? 1298688 : $l14;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t38;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($l12 < -6917529027641081856));
$l18 = ($l15) ? (((($l12 >> 56) & 255)) & 31) : $t39;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($l15) ? $l1 : $t40;
$l23 = ($l7 + 1) & 0xFFFFFFFF;
$l24 = ($l11 + 628) & 0xFFFFFFFF;
$l25 = (($l11 + 600) & 0xFFFFFFFF) | 4;
$l26 = ((($l11 + 336) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l27 = ((($l11 + 696) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l20 = 0;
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
$t41 = !(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t41) { break 1; }
$l15 = ($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l20;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l18 === $l13);
if ($t42) { break 2; }
do {
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t43;
$t44 = ((int)(($l7 < 33))) & (((__shru64(4294981120, $l7)) & 0xFFFFFFFF));
if ($t44) { break 1; }
$t45 = ($l7 === 59);
if ($t45) { break 1; }
$l19 = 0;
$l20 = $l13;
break 4;
} while (false);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
} while (false);
if (($addr = $l11 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 >= 1);
if ($t47) { break 3; }
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l28 = $l20;
$l15 = ($l22 + (($l28 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = $l19 & 255;
$l12 = $l28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t48 = (($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t48) { break 1; }
$l20 = $l12;
break 12;
} while (false);
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t49;
$t50 = ($l17 === 0);
if ($t50) { break 2; }
$l20 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
do {
$t51 = ($l7 !== 92);
if ($t51) { break 1; }
$t52 = !(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t52) { break 1; }
$l15 = ($l15 + 2) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
continue 2;
} while (false);
break;
}
$l19 = (($l7 === $l17)) ? 0 : $l19;
continue 2;
} while (false);
$l20 = (\is_int($v64 = $l28 + 1) ? $v64 : __add64($l28, 1));
do {
do {
do {
$t53 = ($l7 !== 92);
if ($t53) { break 1; }
$t54 = !(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
$l20 = (\is_int($v64 = $l28 + 2) ? $v64 : __add64($l28, 2));
break 2;
} while (false);
$l19 = $l7;
$t55 = ($l7 === 34);
if ($t55) { continue 3; }
$l19 = $l7;
$t56 = ($l7 === 39);
if ($t56) { continue 3; }
$t57 = ($l7 === 59);
if ($t57) { break 11; }
$t58 = ($l7 === 123);
if ($t58) { break 2; }
} while (false);
$l19 = 0;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l11 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t59;
$t60 = ($l12 === 0);
if ($t60) { break 1; }
if (($addr = $l11 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t61;
F639::run(($l11 + 240) & 0xFFFFFFFF, $l7, $l12);
if (($addr = $l11 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t62;
__storeI64($l11 + 472, $l12);
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 464, $t63);
if (($addr = $l11 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 456, $t64);
F702::run(($l11 + 384) & 0xFFFFFFFF, ($l11 + 456) & 0xFFFFFFFF);
do {
$t65 = ($l12 < 1);
if ($t65) { break 1; }
F64::run(($l11 + 456) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t66;
if (($addr = $l11 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t67;
if (($addr = $l11 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t68;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t70;
F2321::run($l21, $l16, ($l11 + 384) & 0xFFFFFFFF, $l2, $l3, (($l30 === 0)) ? 1298688 : $t69, $l30, $l9, $l10);
F251::run($l15, $l29, $l12);
do {
if (($addr = $l11 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t72 = ($t71 === 0);
if ($t72) { break 1; }
F85::run($l7);
} while (false);
__storeI64($l11 + 856, 0);
__storeI64($l11 + 848, 0);
__storeI64($l11 + 840, 0);
} while (false);
F67::run(($l11 + 216) & 0xFFFFFFFF, $l1, $l13, $l28);
if (($addr = $l11 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 448, $t73);
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 440, $t74);
if (($addr = $l11 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 432, $t75);
F65::run(($l11 + 192) & 0xFFFFFFFF, ($l11 + 432) & 0xFFFFFFFF);
if (($addr = $l11 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t76;
if (($addr = $l11 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t77;
if (($addr = $l11 + 196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t78;
if (($addr = $l11 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t79;
do {
if (($addr = $l11 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t81 = ($t80 < 1);
if ($t81) { break 1; }
F64::run(($l11 + 432) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 832, $l12);
__storeI64($l11 + 824, $l13);
__storeI32($l11 + 820, $l15);
__storeI32($l11 + 816, $l7);
$t82 = F696::run($l1, $l28);
$l12 = $t82;
F67::run(($l11 + 168) & 0xFFFFFFFF, $l1, $l20, $l12);
if (($addr = $l11 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t83;
__storeI64($l11 + 808, $l13);
if (($addr = $l11 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 800, $t84);
if (($addr = $l11 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 792, $t85);
$l20 = ((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1))) : $l18;
do {
$t86 = F66::run(($l11 + 816) & 0xFFFFFFFF, 1233216);
$t87 = (($t86 & 1) === 0);
if ($t87) { break 1; }
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t88;
if (($addr = $l11 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($l12 < -6917529027641081856));
$l13 = ($l15) ? (((($l12 >> 56) & 255)) & 31) : $t89;
if (($addr = $l11 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($l15) ? (($l11 + 816) & 0xFFFFFFFF) : $t90;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t91 = ($l13 !== $l12);
if ($t91) { break 1; }
$l12 = $l13;
break 10;
} while (false);
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t92;
$t93 = ((int)(($l7 < 33))) & (((__shru64(4294981120, $l7)) & 0xFFFFFFFF));
if ($t93) { break 9; }
$t94 = ($l7 === 40);
if ($t94) { break 9; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t95;
if (($addr = $l11 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t96) === 0);
if ($t97) { break 6; }
F688::run(($l11 + 312) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, 44);
do {
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 < 1);
if ($t99) { break 1; }
F64::run(($l11 + 816) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 576, 0);
__storeI64($l11 + 584, 0);
__storeI64($l11 + 592, 0);
if (($addr = $l11 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t100;
if (($addr = $l11 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t101;
$l13 = $l30;
if (($addr = $l11 + 312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t102;
$l15 = $l19;
if (($addr = $l11 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t103;
if (($addr = $l11 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = (((int)((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t104) === 0))) === 0);
if ($t105) { break 4; }
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t106 = ($l12 === $l16);
if ($t106) { break 6; }
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ((255 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN));
if ($t108) { break 6; }
$l29 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l17 = ($l14 + (__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l13 = $l30;
$l15 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t109 = ($l13 === 0);
if ($t109) { break 2; }
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t111 = ((255 ^ \PHP_INT_MIN) < ($t110 ^ \PHP_INT_MIN));
if ($t111) { break 2; }
F2322::run(($l11 + 120) & 0xFFFFFFFF, $l17, $l15);
if (($addr = $l11 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t112;
__storeI64($l11 + 544, $l12);
if (($addr = $l11 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t113;
__storeI64($l11 + 536, $l28);
if (($addr = $l11 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 528, $t114);
do {
do {
$t115 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l28) === 0);
if ($t115) { break 1; }
$t116 = F74::run(($l11 + 576) & 0xFFFFFFFF, 24, 2084747895);
$l7 = $t116;
if (($addr = $l11 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t117);
if (($addr = $l11 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t118);
if (($addr = $l11 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t119);
break 2;
} while (false);
$t120 = ($l12 < 1);
if ($t120) { break 1; }
F64::run(($l11 + 528) & 0xFFFFFFFF);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = $l29;
continue 1;
}
} while (false);
if (($addr = $l11 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t122 = ($t121 < 1);
if ($t122) { break 2; }
} while (false);
F64::run(($l11 + 864) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l11 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t123;
$t124 = ($l12 === 0);
if ($t124) { break 1; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t126 = !(($t125 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t126) { break 2; }
if (($addr = $l11 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t127;
F639::run($l11, $l15, $l12);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t128;
__storeI64($l11 + 424, $l12);
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 416, $t129);
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 408, $t130);
do {
if (($addr = $l11 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t132 = ($t131 === 0);
if ($t132) { break 1; }
F85::run($l15);
} while (false);
F702::run(($l11 + 480) & 0xFFFFFFFF, ($l11 + 408) & 0xFFFFFFFF);
do {
$t133 = ($l12 < 1);
if ($t133) { break 1; }
F64::run(($l11 + 408) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t135;
F2321::run($l21, $l16, ($l11 + 480) & 0xFFFFFFFF, $l2, $l3, (($l12 === 0)) ? 1298688 : $t134, $l12, $l9, $l10);
if (($addr = $l11 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F251::run($t136, $t137, $t138);
break 10;
} while (false);
if (($addr = $l11 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = ($t139 === 0);
if ($t140) { break 9; }
$t141 = __loadI6432U($l11 + 840);
F85::run($t141);
break 9;
} while (false);
if (($addr = $l11 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t143 = ($t142 === 0);
if ($t143) { break 8; }
$t144 = __loadI6432U($l11 + 840);
F85::run($t144);
break 8;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t145 = ($l13 === 0);
if ($t145) { break 2; }
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t147 = ((255 ^ \PHP_INT_MIN) < ($t146 ^ \PHP_INT_MIN));
if ($t147) { break 2; }
F2322::run(($l11 + 144) & 0xFFFFFFFF, ($l11 + 864) & 0xFFFFFFFF, $l15);
if (($addr = $l11 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t148;
__storeI64($l11 + 568, $l12);
if (($addr = $l11 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t149;
__storeI64($l11 + 560, $l28);
if (($addr = $l11 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 552, $t150);
do {
do {
$t151 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l28) === 0);
if ($t151) { break 1; }
$t152 = F74::run(($l11 + 576) & 0xFFFFFFFF, 24, 2084747895);
$l7 = $t152;
if (($addr = $l11 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t153);
if (($addr = $l11 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t154);
if (($addr = $l11 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t155);
break 2;
} while (false);
$t156 = ($l12 < 1);
if ($t156) { break 1; }
F64::run(($l11 + 552) & 0xFFFFFFFF);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l19, $l30, $l31);
do {
do {
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t157;
$t158 = ($l12 === 0);
if ($t158) { break 1; }
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t160 = !(($t159 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t160) { break 2; }
F697::run(($l11 + 576) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
if (($addr = $l11 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t161, $t162, $t163);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t165 = ($t164 < 1);
if ($t165) { break 6; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l11 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t166, 0, $t167);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 < 1);
if ($t169) { break 5; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 5;
} while (false);
if (($addr = $l11 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t170, $l12, $t171);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 < 1);
if ($t173) { break 4; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t174 = ($l13 < 1);
if ($t174) { break 1; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t175;
} while (false);
$t176 = ($l12 < 1);
if ($t176) { break 3; }
F64::run(($l11 + 816) & 0xFFFFFFFF);
break 3;
} while (false);
F67::run(($l11 + 96) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, 0, $l12);
if (($addr = $l11 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t177;
__storeI64($l11 + 952, $l30);
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 944, $t178);
if (($addr = $l11 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 936, $t179);
F670::run(($l11 + 72) & 0xFFFFFFFF, ($l11 + 936) & 0xFFFFFFFF);
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t180;
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t181;
if (($addr = $l11 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t182;
if (($addr = $l11 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t183;
do {
$t184 = ($l30 < 1);
if ($t184) { break 1; }
F64::run(($l11 + 936) & 0xFFFFFFFF);
} while (false);
F67::run(($l11 + 48) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l12, $l13);
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t185;
__storeI64($l11 + 928, $l12);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 920, $t186);
if (($addr = $l11 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 912, $t187);
F65::run(($l11 + 24) & 0xFFFFFFFF, ($l11 + 912) & 0xFFFFFFFF);
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t188;
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t189;
if (($addr = $l11 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t190;
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t191;
do {
$t192 = ($l12 < 1);
if ($t192) { break 1; }
F64::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t194 = ($t193 < 1);
if ($t194) { break 1; }
F64::run(($l11 + 816) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 772, $l7);
__storeI32($l11 + 768, $l15);
__storeI64($l11 + 760, $l13);
__storeI64($l11 + 752, $l30);
__storeI32($l11 + 748, $l17);
__storeI32($l11 + 744, $l19);
__storeI64($l11 + 784, $l28);
__storeI64($l11 + 776, $l29);
$l7 = 0;
do {
$l17 = (int)(($l28 < -6917529027641081856));
$l12 = __add64((($l17) ? (((($l28 >> 56) & 255)) & 31) : $l29), -6);
$t195 = ((4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t195) { break 1; }
do {
do {
do {
$t196 = ($l12 & 0xFFFFFFFF);
if ($t196 === 0) { break 1; } elseif ($t196 === 1) { break 4; } elseif ($t196 === 2) { break 4; } elseif ($t196 === 3) { break 3; } elseif ($t196 === 4) { break 2; } else { break 1; }
} while (false);
$t197 = F21::run(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1060138, 6);
$t198 = $t197;
if ($t198) { break 3; }
do {
$t199 = ($l28 < 1);
if ($t199) { break 1; }
F64::run(($l11 + 768) & 0xFFFFFFFF);
} while (false);
$t200 = F698::run(($l11 + 744) & 0xFFFFFFFF, $l5, $l6);
$l15 = $t200;
do {
if (($addr = $l11 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t202 = ($t201 < 1);
if ($t202) { break 1; }
F64::run(($l11 + 744) & 0xFFFFFFFF);
} while (false);
do {
$t203 = (($l15 & 1) === 0);
if ($t203) { break 1; }
F697::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t205 = ($t204 < 1);
if ($t205) { break 6; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t207 = ($t206 < 1);
if ($t207) { break 5; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 5;
} while (false);
$t208 = F21::run(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1053671, 10);
$l7 = (int)(($t208 === 0));
break 2;
} while (false);
$t209 = F21::run(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1052360, 9);
$t210 = $t209;
if ($t210) { break 1; }
do {
$t211 = ($l28 < 1);
if ($t211) { break 1; }
F64::run(($l11 + 768) & 0xFFFFFFFF);
} while (false);
$t212 = F699::run(($l11 + 744) & 0xFFFFFFFF);
$l15 = $t212;
do {
if (($addr = $l11 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = ($t213 < 1);
if ($t214) { break 1; }
F64::run(($l11 + 744) & 0xFFFFFFFF);
} while (false);
do {
$t215 = (($l15 & 1) === 0);
if ($t215) { break 1; }
F697::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t217 = ($t216 < 1);
if ($t217) { break 4; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t219 = ($t218 < 1);
if ($t219) { break 3; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t220 = ($l28 < 1);
if ($t220) { break 1; }
F64::run(($l11 + 768) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t221 = ($l7 === 0);
if ($t221) { break 1; }
F700::run(($l11 + 696) & 0xFFFFFFFF, ($l11 + 744) & 0xFFFFFFFF);
do {
if (($addr = $l11 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t223 = ($t222 < 1);
if ($t223) { break 1; }
F64::run(($l11 + 744) & 0xFFFFFFFF);
} while (false);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t224;
__storeI64($l27, 0);
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t225;
__storeI64($l27 + 8, 0);
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t226;
__storeI64($l27 + 16, 0);
if (($addr = $l11 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 688, $t227);
if (($addr = $l11 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 680, $t228);
if (($addr = $l11 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 672, $t229);
__storeI64($l11 + 696, 0);
__storeI64($l11 + 704, 0);
__storeI64($l11 + 712, 0);
__storeI64($l11 + 648, $l28);
__storeI64($l11 + 656, $l13);
__storeI64($l11 + 664, $l12);
$t230 = (((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l13) === 0);
if ($t230) { break 2; }
if (($addr = $l11 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t231);
if (($addr = $l11 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t232);
if (($addr = $l11 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t233);
if (($addr = $l11 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 352, $t234);
if (($addr = $l11 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 344, $t235);
if (($addr = $l11 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 336, $t236);
$t237 = F74::run($l4, 48, 2084747895);
__copy($__bloodpdfEngineM, $t237, ($l11 + 336) & 0xFFFFFFFF, 48);
F697::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
do {
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t239 = ($t238 < 1);
if ($t239) { break 1; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t240;
$t241 = ($l12 === 0);
if ($t241) { break 3; }
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
__storeI64($l4 + 8, $l12);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l11 + 600) & 0xFFFFFFFF, ($t242 + (__mul32((($l12 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
break 4;
} while (false);
do {
if (($addr = $l11 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t244 = ($t243 < 1);
if ($t244) { break 1; }
F64::run(($l11 + 744) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t246 = ($t245 < 1);
if ($t246) { break 5; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t247 = ($l12 < 1);
if ($t247) { break 1; }
F64::run(($l11 + 648) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t249 = ($t248 < 1);
if ($t249) { break 1; }
F64::run(($l11 + 672) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t251 = ($t250 < 1);
if ($t251) { break 4; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 4;
} while (false);
__storeI64($l25, 0);
__storeI64($l25 + 8, 0);
__storeI32($l25 + 16, 0);
__storeI64($l24, 0);
__storeI64($l24 + 8, 0);
__storeI32($l24 + 16, 0);
__storeI32($l11 + 600, 1097352);
__storeI32($l11 + 624, 1097352);
} while (false);
F701::run(($l11 + 600) & 0xFFFFFFFF);
break 2;
} while (false);
F67::run(($l11 + 264) & 0xFFFFFFFF, $l1, $l13, $l20);
if (($addr = $l11 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t252;
__storeI64($l11 + 520, $l12);
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t253;
__storeI64($l11 + 512, $l13);
if (($addr = $l11 + 268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 508, $t254);
if (($addr = $l11 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t255;
__storeI32($l11 + 504, $l15);
$l7 = (int)(($l12 < -6917529027641081856));
F98::run(($l11 + 840) & 0xFFFFFFFF, ($l7) ? (($l11 + 504) & 0xFFFFFFFF) : $l15, ($l7) ? (((($l12 >> 56) & 255)) & 31) : $l13);
do {
if (($addr = $l11 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F64::run(($l11 + 504) & 0xFFFFFFFF);
} while (false);
F99::run(($l11 + 840) & 0xFFFFFFFF, 59);
} while (false);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t259 = (($t258 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t259) { continue 1; }
break;
}
do {
if (($addr = $l11 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t261 = ($t260 === 0);
if ($t261) { break 1; }
$t262 = __loadI6432U($l11 + 840);
F85::run($t262);
} while (false);
if (($addr = $l11 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t264 = ($t263 < 1);
if ($t264) { break 1; }
F64::run(($l11 + 864) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 960) & 0xFFFFFFFF;
}
}
