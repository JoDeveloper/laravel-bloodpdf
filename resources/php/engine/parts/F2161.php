<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2161 {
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
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l4 = ($__bloodpdfEngineG0 - 1008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
__fill($__bloodpdfEngineM, ($l4 + 544) & 0xFFFFFFFF, 0, 48);
__storeI64($l4 + 824, 0);
__storeI64($l4 + 816, 0);
__storeI64($l4 + 808, 0);
F75::run(($l4 + 352) & 0xFFFFFFFF, 0, 0, 0, 24, 1994294689);
if (($addr = $l4 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l4 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
__storeI64($l4 + 792, 1);
__storeI32($l4 + 788, 0);
__storeI64($l4 + 800, $l6);
__storeI32($l4 + 784, $l7);
F65::run(($l4 + 328) & 0xFFFFFFFF, $l1);
if (($addr = $l4 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
__storeI64($l4 + 776, $l8);
if (($addr = $l4 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 768, $t3);
if (($addr = $l4 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 760, $t4);
F670::run(($l4 + 304) & 0xFFFFFFFF, ($l4 + 760) & 0xFFFFFFFF);
if (($addr = $l4 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
__storeI64($l4 + 752, $l9);
if (($addr = $l4 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
__storeI64($l4 + 744, $l10);
if (($addr = $l4 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 740, $t7);
if (($addr = $l4 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t8;
__storeI32($l4 + 736, $l1);
do {
$l11 = (int)(($l9 < -6917529027641081856));
$t9 = ((($l11) ? (((($l9 >> 56) & 255)) & 31) : $l10) !== 4);
if ($t9) { break 1; }
$t10 = __loadI32((($l11) ? (($l4 + 736) & 0xFFFFFFFF) : $l1));
$l5 = (int)(($t10 === 1701736302));
} while (false);
do {
$t11 = ($l9 < 1);
if ($t11) { break 1; }
F64::run(($l4 + 736) & 0xFFFFFFFF);
if (($addr = $l4 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
} while (false);
do {
do {
do {
$t13 = $l5;
if ($t13) { break 1; }
$l10 = 0;
if (($addr = $l4 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l8 < -6917529027641081856));
$l12 = ($l5) ? (((($l8 >> 56) & 255)) & 31) : $t14;
$t15 = ($l12 !== 0);
if ($t15) { break 2; }
} while (false);
do {
$t16 = ($l8 < 1);
if ($t16) { break 1; }
F64::run(($l4 + 760) & 0xFFFFFFFF);
} while (false);
F1072::run($l7, 1, $l6);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 2;
} while (false);
$l13 = ($l0 + 24) & 0xFFFFFFFF;
__storeI64($l4 + 920, 0);
__storeI64($l4 + 912, 0);
__storeI64($l4 + 904, 0);
if (($addr = $l4 + 760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l5) ? (($l4 + 760) & 0xFFFFFFFF) : $t17;
$l15 = ($l14 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t18 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$l6 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l7 = ($l10 & 0xFFFFFFFF);
$l1 = ($l15 + $l7) & 0xFFFFFFFF;
$l11 = ($l14 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l11;
$l9 = $l6;
$l5 = $l1;
$l8 = $l10;
$t19 = ($l12 === $l8);
if ($t19) { break 2; }
$l10 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t20;
$t21 = ($l16 > 32);
if ($t21) { break 1; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l11 = ($l7 + 1) & 0xFFFFFFFF;
$t22 = (((__shru64(4294981120, $l16)) & 0xFFFFFFFF)) & 1;
if ($t22) { continue 2; }
} while (false);
break;
}
$t23 = ($l16 === 91);
if ($t23) { break 5; }
$l10 = ((($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l8;
$l5 = 0;
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = !(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t24) { break 5; }
do {
do {
if (($addr = $l7) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t25;
$t26 = ($l1 !== 40);
if ($t26) { break 1; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$t27 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5));
if ($t27) { break 5; }
$l5 = $l1;
break 2;
} while (false);
do {
do {
$t28 = ($l1 !== 41);
if ($t28) { break 1; }
$t29 = (($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > __s32(0));
if ($t29) { break 2; }
} while (false);
$t30 = $l5;
if ($t30) { break 2; }
$t31 = ($l1 === 91);
if ($t31) { break 6; }
$l5 = 0;
$t32 = ((int)(($l1 < 33))) & (((__shru64(4294981120, $l1)) & 0xFFFFFFFF));
if ($t32) { break 6; }
break 2;
} while (false);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
if (($addr = $l4 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t33;
if (($addr = $l4 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t34;
if (($addr = $l4 + 904) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t35;
do {
if (($addr = $l4 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F64::run(($l4 + 760) & 0xFFFFFFFF);
} while (false);
$l19 = ((($l4 + 544) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l20 = $l3 & 1;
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
do {
$t38 = ($l9 === $l18);
if ($t38) { break 1; }
if (($addr = $l4 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t39;
$t40 = ((255 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t40) { break 1; }
$l21 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
do {
$l7 = ($l16 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t41 = F66::run($l7, 1232368);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 1; }
$t43 = F887::run($l7, 1245600);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t45;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t46;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t47 = (($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t47) { break 3; }
F67::run(($l4 + 24) & 0xFFFFFFFF, $l7, 1, $l10);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 728, $t48);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 720, $t49);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 712, $t50);
F704::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run(($l4 + 712) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t53 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l4 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t54;
if (($addr = $l4 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t55;
if (($addr = $l4 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t56;
$l10 = $l23;
if (($addr = $l4 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t57;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l10 === 0);
if ($t58) { break 5; }
F65::run($l4, $l7);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t59;
__storeI64($l4 + 680, $l9);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t60;
__storeI64($l4 + 672, $l8);
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t61;
__storeI32($l4 + 668, $l5);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t62;
__storeI32($l4 + 664, $l1);
do {
do {
$t63 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l8) === 0);
if ($t63) { break 1; }
$t64 = !(($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t64) { break 8; }
F2162::run($l11, $l1, $l5, $l8, $l9);
break 2;
} while (false);
$t65 = ($l9 < 1);
if ($t65) { break 1; }
F64::run(($l4 + 664) & 0xFFFFFFFF);
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F670::run(($l4 + 256) & 0xFFFFFFFF, $l7);
if (($addr = $l4 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t66;
__storeI64($l4 + 656, $l9);
if (($addr = $l4 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 648, $t67);
if (($addr = $l4 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 640, $t68);
$t69 = F66::run(($l4 + 640) & 0xFFFFFFFF, 1231032);
$t70 = $t69 & 1;
if ($t70) { break 6; }
$t71 = ($l9 < 1);
if ($t71) { break 7; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
break 7;
} while (false);
F344::run($l16, $l18, $l17);
if (($addr = $l4 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t72;
$l7 = ($l5 + 8) & 0xFFFFFFFF;
$l9 = -1;
if (($addr = $l4 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t73;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$t74 = ($l8 === $l9);
if ($t74) { break 5; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t75;
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$t76 = ($l10 === 0);
if ($t76) { continue 1; }
break;
}
if (($addr = $l4 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 16, $t77);
if (($addr = $l4 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13 + 8, $t78);
if (($addr = $l4 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l13, $t79);
if (($addr = $l4 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t80);
if (($addr = $l4 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t81);
if (($addr = $l4 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t82);
break 15;
} while (false);
F45::run(997147344, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F344::run($l3, $l23, $l22);
break 5;
} while (false);
F48::run(997147344, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l4 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($l5, $l8, $t83);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13, 0);
if (($addr = $l4 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t84);
if (($addr = $l4 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t85);
if (($addr = $l4 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t86);
break 11;
} while (false);
$t87 = F887::run(($l4 + 640) & 0xFFFFFFFF, 1244328);
$l5 = $t87;
do {
$t88 = ($l9 < 1);
if ($t88) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
$t89 = (($l5 & 1) === 0);
if ($t89) { break 1; }
do {
$t90 = ($l20 === 0);
if ($t90) { break 1; }
F344::run($l16, $l18, $l17);
if (($addr = $l4 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t91, $t92, $t93);
do {
if (($addr = $l4 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 === 0);
if ($t95) { break 1; }
$t96 = __loadI6432U($l4 + 808);
F85::run($t96);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 11;
} while (false);
do {
do {
do {
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t97;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t98;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t99 = (($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t99) { break 1; }
F67::run(($l4 + 96) & 0xFFFFFFFF, $l7, 7, $l10);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 632, $t100);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 624, $t101);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 616, $t102);
F688::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 616) & 0xFFFFFFFF, 44);
do {
if (($addr = $l4 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t104 = ($t103 < 1);
if ($t104) { break 1; }
F64::run(($l4 + 616) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t105;
if (($addr = $l4 + 480) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t106;
if (($addr = $l4 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t107;
$t108 = (($l10 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t108) { break 2; }
F65::run(($l4 + 72) & 0xFFFFFFFF, $l7);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t109;
__storeI64($l4 + 520, $l8);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 512, $t110);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 504, $t111);
F670::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF);
if (($addr = $l4 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t112;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t113;
if (($addr = $l4 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t114;
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t115;
do {
$t116 = ($l8 < 1);
if ($t116) { break 1; }
F64::run(($l4 + 504) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 608, $l12);
__storeI64($l4 + 600, $l22);
__storeI32($l4 + 596, $l5);
__storeI32($l4 + 592, $l1);
F2161::run(($l4 + 544) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l2, 1);
F344::run($l7, $l10, $l9);
if (($addr = $l4 + 568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t117;
__storeI64($l19, 0);
if (($addr = $l4 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t118;
__storeI64($l19 + 8, 0);
if (($addr = $l4 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t119;
__storeI64($l19 + 16, 0);
if (($addr = $l4 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t120;
__storeI64($l4 + 544, 0);
if (($addr = $l4 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t121;
__storeI64($l4 + 552, 0);
if (($addr = $l4 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t122;
__storeI64($l4 + 560, 0);
do {
$t123 = (((int)(($l12 === 0))) === 0);
if ($t123) { break 1; }
F1072::run($l11, $l22, $l24);
do {
$t124 = ($l25 === 0);
if ($t124) { break 1; }
F85::run($l3);
} while (false);
$l9 = $l21;
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t126 = ($t125 < 1);
if ($t126) { continue 7; }
F64::run(($l4 + 592) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t127;
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l9 < -6917529027641081856));
$l9 = __add64((($l7) ? (((($l9 >> 56) & 255)) & 31) : $t128), -8);
$t129 = ((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t129) { break 3; }
if (($addr = $l4 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l7) ? (($l4 + 592) & 0xFFFFFFFF) : $t130;
do {
do {
do {
$t131 = ($l9 & 0xFFFFFFFF);
if ($t131 === 0) { break 1; } elseif ($t131 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t133 = ($t132 === 8388348126283724129);
if ($t133) { break 2; }
break 5;
} while (false);
$t134 = F21::run($l7, 1055652, 9);
$t135 = $t134;
if ($t135) { break 4; }
} while (false);
F1072::run($l11, $l22, $l24);
$l26 = 0;
do {
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t136;
if (($addr = $l4 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l9 < -6917529027641081856));
$t138 = ((($l7) ? (((($l9 >> 56) & 255)) & 31) : $t137) !== 9);
if ($t138) { break 1; }
if (($addr = $l4 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t140 = F21::run(($l7) ? (($l4 + 592) & 0xFFFFFFFF) : $t139, 1055652, 9);
$l26 = (int)(($t140 === 0));
} while (false);
do {
$t141 = ($l9 < 1);
if ($t141) { break 1; }
F64::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
$l27 = $l26 ^ 1;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t142 = ($l12 === 0);
if ($t142) { break 1; }
$t143 = !((255 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t143) { break 2; }
$l9 = $l21;
$t144 = ($l25 === 0);
if ($t144) { continue 9; }
F85::run($l3);
break 8;
} while (false);
$l9 = $l21;
$t145 = ($l25 === 0);
if ($t145) { continue 8; }
F85::run($l3);
break 7;
} while (false);
$t146 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$l28 = $t146;
$t147 = __loadF64((($l7 + 32) & 0xFFFFFFFF));
$l29 = $t147;
$t148 = __loadF64((($l7 + 40) & 0xFFFFFFFF));
$l30 = $t148;
$t149 = __loadI328U((($l7 + 48) & 0xFFFFFFFF));
$l1 = $t149;
$t150 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$l31 = $t150;
$t151 = __loadF64((($l7 + 16) & 0xFFFFFFFF));
$l32 = $t151;
$t152 = __loadI328U((($l7 + 49) & 0xFFFFFFFF));
$l11 = $t152;
$t153 = __loadI328U((($l7 + 52) & 0xFFFFFFFF));
$l14 = $t153;
$t154 = __loadI328U((($l7 + 53) & 0xFFFFFFFF));
$l15 = $t154;
$t155 = __loadI3216U((($l7 + 54) & 0xFFFFFFFF));
$l33 = $t155;
$t156 = __loadI328U((($l7 + 56) & 0xFFFFFFFF));
$l34 = $t156;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t157;
$t158 = F803::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689);
$l5 = $t158;
__storeI328($l5 + 56, $l34 & 1);
__storeI3216($l5 + 54, $l33);
__storeI328($l5 + 53, $l15 & 1);
__storeI328($l5 + 52, $l14 & 1);
__storeI328($l5 + 51, $l27);
__storeI328($l5 + 50, $l26);
__storeI328($l5 + 49, $l11 & 1);
__storeF64($l5 + 16, $l32);
__storeF64($l5 + 8, $l31);
__storeF64($l5, $l35);
__storeI328($l5 + 48, $l1);
__storeF64($l5 + 40, $l30);
__storeF64($l5 + 32, $l29);
__storeF64($l5 + 24, $l28);
if (($addr = $l4 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t159 + 1) ? $v64 : __add64($t159, 1));
__storeI64($l4 + 816, $l6);
$t160 = F74::run(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689);
$l5 = $t160;
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : __add64($l12, -1));
$l7 = ($l7 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(997147344, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F344::run($l7, $l10, $l9);
break 3;
} while (false);
$t161 = F1027::run(($l4 + 592) & 0xFFFFFFFF);
$l9 = $t161;
$l7 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
do {
if (($addr = $l4 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 < 1);
if ($t163) { break 1; }
F64::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
$l7 = ((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > __s32(1))) ? $l7 : 1;
$l36 = ((($l9 & 255) === 0)) ? 1 : ((((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < __s32(64))) ? $l7 : 64));
$l14 = ($l11 + 24) & 0xFFFFFFFF;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t164 = ($l23 === $l36);
if ($t164) { break 1; }
if (($addr = $l4 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t165;
$t166 = !((255 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t166) { break 2; }
F1072::run($l11, $l22, $l24);
$l9 = $l21;
$t167 = ($l25 === 0);
if ($t167) { continue 6; }
F85::run($l3);
break 5;
} while (false);
F1072::run($l11, $l22, $l24);
$l9 = $l21;
$t168 = ($l25 === 0);
if ($t168) { continue 5; }
F85::run($l3);
break 4;
} while (false);
do {
$t169 = ($l22 === 0);
if ($t169) { break 1; }
if (($addr = $l4 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t170 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t171;
$l7 = 0;
if (($addr = $l4 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t172;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t173 = ($l10 === 0);
if ($t173) { break 2; }
do {
$t174 = !(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t174) { break 1; }
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t175 + $l7) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 456, $t176);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 464, $t177);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t178;
__storeI64($l4 + 472, $l9);
do {
do {
$t179 = ($l9 > 0);
if ($t179) { break 1; }
$t180 = ($l9 !== -5764607523034234880);
if ($t180) { break 2; }
} while (false);
F73::run(($l4 + 456) & 0xFFFFFFFF);
if (($addr = $l4 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t181;
} while (false);
if (($addr = $l4 + 456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 460) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2162::run($l1, $t182, $t183, $t184, $l9);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(997147344, 236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l9 = 0;
$l7 = $l14;
$l5 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t185 = ($l12 === $l9);
if ($t185) { continue 2; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
if (($addr = $l4 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ((255 ^ \PHP_INT_MIN) < ($t186 ^ \PHP_INT_MIN));
if ($t187) { continue 2; }
__copy($__bloodpdfEngineM, ($l4 + 392) & 0xFFFFFFFF, $l5, 64);
$t188 = F68::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689);
__copy($__bloodpdfEngineM, $t188, ($l4 + 392) & 0xFFFFFFFF, 64);
do {
do {
$t189 = !(($l9 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t189) { break 1; }
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 384, $t190);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 376, $t191);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 368, $t192);
F994::run(($l4 + 368) & 0xFFFFFFFF);
$t193 = F74::run(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689);
$l1 = $t193;
if (($addr = $l4 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t194);
if (($addr = $l4 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t195);
if (($addr = $l4 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t196);
break 2;
} while (false);
$t197 = F74::run(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689);
$l1 = $t197;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
} while (false);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 64) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F65::run(($l4 + 232) & 0xFFFFFFFF, $l7);
if (($addr = $l4 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 1000, $t198);
if (($addr = $l4 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 992, $t199);
if (($addr = $l4 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 984, $t200);
F670::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF);
if (($addr = $l4 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t201;
__storeI64($l4 + 976, $l9);
if (($addr = $l4 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t202;
__storeI64($l4 + 968, $l10);
if (($addr = $l4 + 212) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 964, $t203);
if (($addr = $l4 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t204;
__storeI32($l4 + 960, $l7);
$l5 = (int)(($l9 < -6917529027641081856));
$l7 = ($l5) ? (($l4 + 960) & 0xFFFFFFFF) : $l7;
do {
do {
do {
do {
do {
$l6 = ((($l9 >> 56) & 255)) & 31;
$l8 = ($l5) ? $l6 : $l10;
$t205 = ($l8 === 11);
if ($t205) { break 1; }
$t206 = ($l8 !== 4);
if ($t206) { break 2; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t208 = ($t207 !== 1869903201);
if ($t208) { break 2; }
do {
$t209 = ($l9 < 1);
if ($t209) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t211 = ($t210 < 1);
if ($t211) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$l1 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l11 = 0;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 0;
break 4;
} while (false);
do {
$t212 = F21::run($l7, 1051169, 11);
$t213 = $t212;
if ($t213) { break 1; }
do {
$t214 = ($l9 < 1);
if ($t214) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t216 = ($t215 < 1);
if ($t216) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l33 = 6;
$l1 = 5;
$l5 = 5;
break 3;
} while (false);
$t217 = F21::run($l7, 1051145, 11);
$t218 = $t217;
if ($t218) { break 1; }
do {
$t219 = ($l9 < 1);
if ($t219) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t221 = ($t220 < 1);
if ($t221) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
$l11 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l33 = 7;
$l1 = 6;
$l5 = 6;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t222 = F66::run(($l4 + 960) & 0xFFFFFFFF, 1231008);
$t223 = (($t222 & 1) === 0);
if ($t223) { break 1; }
$t224 = F887::run(($l4 + 960) & 0xFFFFFFFF, 1244328);
$t225 = (($t224 & 1) === 0);
if ($t225) { break 1; }
do {
$t226 = ($l9 < 1);
if ($t226) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t227;
if (($addr = $l4 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t228;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t229 = (($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t229) { break 2; }
F67::run(($l4 + 120) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 12, $l10);
if (($addr = $l4 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t230;
__storeI64($l4 + 952, $l9);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 944, $t231);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 936, $t232);
do {
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t234 = ($t233 < 1);
if ($t234) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1235::run(($l4 + 904) & 0xFFFFFFFF, ($l4 + 936) & 0xFFFFFFFF, $t235, $t236, $t237, $t238, $t239, $t240, $t241, $t242, $t243, 0.0, 0.0);
do {
$t244 = ($l9 < 1);
if ($t244) { break 1; }
F64::run(($l4 + 936) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t245 = \ord($__bloodpdfEngineM[$addr]);
$t246 = ($t245 !== 1);
if ($t246) { break 12; }
if (($addr = $l4 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t247;
if (($addr = $l4 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t248;
do {
if (($addr = $l4 + 928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t249 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t249 & 255;
$t250 = ($l7 !== 1);
if ($t250) { break 1; }
$t251 = (((int)(($l28 >= (0.0)))) === 0);
if ($t251) { break 1; }
$l11 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = \unpack('q', \pack('e', $l28))[1];
$l29 = 0.0;
$l33 = 8;
$l1 = 1;
$l5 = 0;
break 6;
} while (false);
do {
$t252 = ($l7 !== 2);
if ($t252) { break 1; }
$t253 = (((int)(($l29 >= (0.0)))) === 0);
if ($t253) { break 1; }
$l5 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l9 = \unpack('q', \pack('e', $l29))[1];
$l29 = 0.0;
$l33 = 8;
$l11 = 1;
$l1 = 2;
break 6;
} while (false);
$t254 = ($l7 !== 3);
if ($t254) { break 12; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l30 = 0.0;
$l33 = 8;
$l11 = 0;
$l1 = 3;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l31 = $l29;
break 7;
} while (false);
do {
do {
$t255 = F66::run(($l4 + 960) & 0xFFFFFFFF, 1231080);
$t256 = (($t255 & 1) === 0);
if ($t256) { break 1; }
$t257 = F887::run(($l4 + 960) & 0xFFFFFFFF, 1244328);
$t258 = (($t257 & 1) === 0);
if ($t258) { break 1; }
do {
$t259 = ($l9 < 1);
if ($t259) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t260;
if (($addr = $l4 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t261;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$t262 = (($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t262) { break 4; }
F67::run(($l4 + 144) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 7, $l10);
if (($addr = $l4 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t263;
__storeI64($l4 + 896, $l9);
if (($addr = $l4 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 888, $t264);
if (($addr = $l4 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 880, $t265);
do {
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t267 = ($t266 < 1);
if ($t267) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
F688::run(($l4 + 832) & 0xFFFFFFFF, ($l4 + 880) & 0xFFFFFFFF, 44);
do {
$t268 = ($l9 < 1);
if ($t268) { break 1; }
F64::run(($l4 + 880) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t269;
if (($addr = $l4 + 832) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t270;
if (($addr = $l4 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t271;
$t272 = ($l10 !== 2);
if ($t272) { break 2; }
F2163::run(($l4 + 904) & 0xFFFFFFFF, $l7, $l2, 0);
if (($addr = $l4 + 904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t273 = \ord($__bloodpdfEngineM[$addr]);
$t274 = ($t273 !== 1);
if ($t274) { break 2; }
if (($addr = $l4 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t275;
if (($addr = $l4 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t276;
if (($addr = $l4 + 912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t277 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t277;
F2163::run(($l4 + 904) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l2, 1);
F344::run($l7, 2, $l9);
if (($addr = $l4 + 904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t278 = \ord($__bloodpdfEngineM[$addr]);
$t279 = ($t278 !== 1);
if ($t279) { break 13; }
if (($addr = $l4 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t280;
if (($addr = $l4 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t281;
if (($addr = $l4 + 912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t282 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t282;
$l7 = $l1 & 255;
$l3 = (int)(($l7 === 2));
$l14 = (int)((($l5 & 255) === 2));
$l15 = (int)(($l7 === 4));
$l10 = 0;
$l29 = 0.0;
$l33 = 5;
$l11 = 0;
break 12;
} while (false);
do {
$t283 = F887::run(($l4 + 960) & 0xFFFFFFFF, 1231056);
$t284 = (($t283 & 1) === 0);
if ($t284) { break 1; }
do {
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t286 = ($t285 < 1);
if ($t286) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t287;
$l6 = ((($l9 >> 56) & 255)) & 31;
if (($addr = $l4 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t288;
} while (false);
$l9 = (($l9 < -6917529027641081856)) ? $l6 : $l10;
$l10 = (\is_int($v64 = $l9 + -2) ? $v64 : __add64($l9, -2));
$t289 = (($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t289) { break 5; }
F67::run(($l4 + 184) & 0xFFFFFFFF, ($l4 + 960) & 0xFFFFFFFF, 0, $l10);
if (($addr = $l4 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t290;
__storeI64($l4 + 872, $l10);
if (($addr = $l4 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 864, $t291);
if (($addr = $l4 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 856, $t292);
do {
if (($addr = $l4 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t294 = ($t293 < 1);
if ($t294) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
F889::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 856) & 0xFFFFFFFF);
if (($addr = $l4 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t295;
if (($addr = $l4 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t296;
do {
$t297 = ($l10 < 1);
if ($t297) { break 1; }
F64::run(($l4 + 856) & 0xFFFFFFFF);
} while (false);
$t298 = ($l8 !== 1);
if ($t298) { break 13; }
$t299 = (((int)(((\unpack('e', \pack('q', $l9))[1]) >= (0.0)))) === 0);
if ($t299) { break 13; }
$l11 = 0;
__storeI32($l4 + 531, 0);
__storeI32($l4 + 528, 0);
$l29 = 0.0;
$l15 = 1;
$l1 = 4;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l33 = 4;
break 7;
} while (false);
do {
$t300 = ($l9 < 1);
if ($t300) { break 1; }
F64::run(($l4 + 960) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1235::run(($l4 + 904) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, $t301, $t302, $t303, $t304, $t305, $t306, $t307, $t308, $t309, 0.0, 0.0);
do {
if (($addr = $l4 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t311 = ($t310 < 1);
if ($t311) { break 1; }
F64::run(($l4 + 984) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t312 = \ord($__bloodpdfEngineM[$addr]);
$t313 = ($t312 !== 1);
if ($t313) { break 12; }
if (($addr = $l4 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t314;
if (($addr = $l4 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t315;
do {
if (($addr = $l4 + 928) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t316 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t316 & 255;
$t317 = ($l7 !== 1);
if ($t317) { break 1; }
$t318 = (((int)(($l28 >= (0.0)))) === 0);
if ($t318) { break 1; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l29 = 0.0;
$l11 = 0;
$l1 = 1;
$l5 = 1;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 1;
$l31 = 0.0;
$l30 = 0.0;
break 9;
} while (false);
do {
$t319 = ($l7 !== 2);
if ($t319) { break 1; }
$t320 = (((int)(($l32 >= (0.0)))) === 0);
if ($t320) { break 1; }
$l9 = \unpack('q', \pack('e', $l32))[1];
$l29 = 0.0;
$l15 = 0;
$l11 = 1;
$l1 = 2;
$l5 = 2;
$l3 = 1;
$l14 = 1;
$l33 = 2;
$l31 = 0.0;
$l30 = 0.0;
$l28 = $l32;
break 9;
} while (false);
$t321 = ($l7 !== 3);
if ($t321) { break 12; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l11 = 0;
$l1 = 3;
$l5 = 3;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 3;
$l29 = $l32;
$l31 = $l32;
$l30 = $l32;
break 8;
} while (false);
F344::run($l7, $l10, $l9);
break 11;
} while (false);
F45::run(1262399412, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1262399412, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1262399412, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
$l14 = 0;
$l15 = 0;
} while (false);
$l31 = 0.0;
$l30 = 0.0;
} while (false);
$l28 = 0.0;
} while (false);
$l10 = $l9;
break 3;
} while (false);
$l3 = 0;
$l14 = 0;
$l15 = 0;
} while (false);
$l31 = 0.0;
$l30 = 0.0;
$l28 = 0.0;
$l10 = 0;
} while (false);
if (($addr = $l4 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 536, $t322);
if (($addr = $l4 + 531) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 539, $t323);
$t324 = F68::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689);
$l7 = $t324;
__storeI328($l7 + 56, $l11);
__storeI328($l7 + 55, $l1);
__storeI328($l7 + 54, $l5);
__storeI328($l7 + 53, $l3);
__storeI328($l7 + 52, $l14);
__storeI3216($l7 + 50, 0);
__storeI328($l7 + 49, $l15);
__storeI328($l7 + 48, $l33);
__storeF64($l7 + 40, $l29);
__storeF64($l7 + 32, $l31);
__storeF64($l7 + 24, $l30);
__storeI64($l7 + 16, $l9);
__storeF64($l7 + 8, $l28);
__storeI64($l7, $l10);
if (($addr = $l4 + 536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 57, $t325);
if (($addr = $l4 + 539) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 60, $t326);
$t327 = F74::run(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689);
$l7 = $t327;
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
} while (false);
$l9 = $l21;
continue 1;
}
} while (false);
F45::run(1424731586, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l9;
} while (false);
$t328 = !(($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t328) { continue 3; }
break 2;
} while (false);
$l6 = ((($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l9;
$t329 = !(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t329) { break 2; }
$l9 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t330 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t330;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t331 = ($l7 !== 93);
if ($t331) { continue 1; }
break;
}
$l6 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
} while (false);
$l10 = ((($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? (__add64(((\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1))), 2)) : $l6;
} while (false);
F67::run(($l4 + 280) & 0xFFFFFFFF, ($l4 + 760) & 0xFFFFFFFF, $l8, $l10);
if (($addr = $l4 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t332;
if (($addr = $l4 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t333;
if (($addr = $l4 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t334;
$t335 = F74::run(($l4 + 904) & 0xFFFFFFFF, 24, 2849463173);
$l7 = $t335;
__storeI64($l7 + 16, $l6);
__storeI64($l7 + 8, $l8);
__storeI64($l7, $l9);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 1008) & 0xFFFFFFFF;
}
}
