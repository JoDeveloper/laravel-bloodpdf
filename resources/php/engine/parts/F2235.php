<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2235 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
F187::run($l0, 1234824);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2;
F187::run($l0, 1246656);
F208::run(($l8 + 312) & 0xFFFFFFFF, $l10);
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3;
__storeI64($l8 + 864, $l11);
if (($addr = $l8 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 856, $t4);
if (($addr = $l8 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 848, $t5);
F187::run($l0, ($l8 + 848) & 0xFFFFFFFF);
do {
$t6 = ($l11 < 1);
if ($t6) { break 1; }
F64::run(($l8 + 848) & 0xFFFFFFFF);
} while (false);
F99::run($l0, 32);
F208::run(($l8 + 288) & 0xFFFFFFFF, $l9);
if (($addr = $l8 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
__storeI64($l8 + 840, $l11);
if (($addr = $l8 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 832, $t8);
if (($addr = $l8 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 824, $t9);
F187::run($l0, ($l8 + 824) & 0xFFFFFFFF);
do {
$t10 = ($l11 < 1);
if ($t10) { break 1; }
F64::run(($l8 + 824) & 0xFFFFFFFF);
} while (false);
$l12 = (int)(($l7 > (0.0)));
$l13 = $l12 & ((int)(((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))));
$l14 = (\is_int($v64 = 0 - $l2) ? $v64 : __sub64(0, $l2));
$l10 = $l7 * (0.5);
$l15 = $l3 & $l12;
$l12 = (($l8 + 896) & 0xFFFFFFFF) | 4;
$l16 = $l3 & 1;
$l17 = $l1;
$l11 = 2;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l18 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t11 = (($l18 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
$t12 = ((((int)((((\is_int($v64 = $l14 + $l11) ? $v64 : __add64($l14, $l11))) === 1))) & $l15) === 0);
if ($t12) { break 3; }
} while (false);
$l19 = ($l1 + (((((__remu64($l18, $l2)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t14;
do {
do {
$t15 = $l13;
if ($t15) { break 1; }
F187::run($l0, 1245912);
break 2;
} while (false);
$t16 = !__ltu64(((\is_int($v64 = $l11 + -2) ? $v64 : __add64($l11, -2))), $l2);
if ($t16) { break 4; }
$t17 = __loadF64((($l17 + 8) & 0xFFFFFFFF));
$l20 = $t17;
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t18;
do {
do {
$t19 = $l16;
if ($t19) { break 1; }
$l19 = 0;
$t20 = ($l11 === 2);
if ($t20) { break 2; }
} while (false);
$l19 = ((__remu64((__add64(((\is_int($v64 = $l2 + $l11) ? $v64 : __add64($l2, $l11))), -3)), $l2)) & 0xFFFFFFFF);
} while (false);
$l19 = ($l1 + (($l19 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t21;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t22;
do {
do {
$t23 = $l16;
if ($t23) { break 1; }
$l24 = $l18;
$t24 = ($l2 === $l11);
if ($t24) { break 2; }
} while (false);
$l24 = __remu64($l11, $l2);
} while (false);
__storeI64($l8 + 936, 0);
__storeI64($l8 + 928, 2);
__storeI32($l8 + 924, 0);
__storeI32($l8 + 920, 1065477);
$l19 = ($l1 + (((($l24 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t25;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t26;
F208::run(($l8 + 120) & 0xFFFFFFFF, $l21 + ($l10 * ($l9 - $l23)));
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 816, $t27);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 808, $t28);
if (($addr = $l8 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 800, $t29);
F191::run(($l8 + 800) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = ($t30 < 1);
if ($t31) { break 1; }
F64::run(($l8 + 800) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 920) & 0xFFFFFFFF, 1093912, 1, 2570252327);
F208::run(($l8 + 96) & 0xFFFFFFFF, $l20 + ($l10 * ($l7 - $l22)));
if (($addr = $l8 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 792, $t32);
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 784, $t33);
if (($addr = $l8 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 776, $t34);
F191::run(($l8 + 776) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run(($l8 + 776) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 920) & 0xFFFFFFFF, 1093912, 1, 2570252327);
F208::run(($l8 + 72) & 0xFFFFFFFF, $l9 - ($l10 * ($l26 - $l21)));
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 768, $t37);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 760, $t38);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 752, $t39);
F191::run(($l8 + 752) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 < 1);
if ($t41) { break 1; }
F64::run(($l8 + 752) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 920) & 0xFFFFFFFF, 1093912, 1, 2570252327);
F208::run(($l8 + 48) & 0xFFFFFFFF, $l7 - ($l10 * ($l25 - $l20)));
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 744, $t42);
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 736, $t43);
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 728, $t44);
F191::run(($l8 + 728) & 0xFFFFFFFF, ($l8 + 920) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 < 1);
if ($t46) { break 1; }
F64::run(($l8 + 728) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 920) & 0xFFFFFFFF, 1093912, 1, 2570252327);
F187::run($l0, ($l8 + 920) & 0xFFFFFFFF);
if (($addr = $l8 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F64::run(($l8 + 920) & 0xFFFFFFFF);
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI32($l12 + 16, 0);
__storeI32($l8 + 896, 1097352);
F208::run(($l8 + 24) & 0xFFFFFFFF, $l9);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 720, $t49);
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 712, $t50);
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 704, $t51);
F191::run(($l8 + 704) & 0xFFFFFFFF, ($l8 + 896) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 < 1);
if ($t53) { break 1; }
F64::run(($l8 + 704) & 0xFFFFFFFF);
} while (false);
F186::run(($l8 + 896) & 0xFFFFFFFF, 1093912, 1, 2570252327);
F208::run($l8, $l7);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 696, $t54);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 688, $t55);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 680, $t56);
F191::run(($l8 + 680) & 0xFFFFFFFF, ($l8 + 896) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l8 + 680) & 0xFFFFFFFF);
} while (false);
F187::run($l0, ($l8 + 896) & 0xFFFFFFFF);
do {
if (($addr = $l8 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l8 + 896) & 0xFFFFFFFF);
} while (false);
$t61 = ($l18 === -1);
if ($t61) { break 4; }
$l17 = ($l17 + 16) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
do {
$t62 = (($l3 & 1) === 0);
if ($t62) { break 1; }
F187::run($l0, 1233912);
} while (false);
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$t64 = $t63;
if ($t64) { break 1; }
$l11 = 0;
$l2 = 4;
$l12 = 0;
$l17 = 1058055;
break 5;
} while (false);
F182::run(($l8 + 624) & 0xFFFFFFFF, $l6, 1245264);
F246::run(($l8 + 264) & 0xFFFFFFFF, ($l8 + 624) & 0xFFFFFFFF, $l5);
if (($addr = $l8 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t65;
if (($addr = $l8 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t66;
if (($addr = $l8 + 268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t67;
if (($addr = $l8 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t68;
if (($addr = $l8 + 624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$t70 = ($t69 > 1);
if ($t70) { break 3; }
break 4;
} while (false);
F48::run(1285126163, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1285126163, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F178::run(($l8 + 624) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 888, $l11);
__storeI64($l8 + 880, $l2);
__storeI32($l8 + 876, $l12);
__storeI32($l8 + 872, $l17);
F182::run(($l8 + 568) & 0xFFFFFFFF, $l6, 1234272);
$t71 = F195::run(($l8 + 568) & 0xFFFFFFFF, 0.22);
$l7 = $t71;
do {
if (($addr = $l8 + 568) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t72 = \ord($__bloodpdfEngineM[$addr]);
$t73 = ($t72 < 2);
if ($t73) { break 1; }
F178::run(($l8 + 568) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232824);
F190::run(($l8 + 240) & 0xFFFFFFFF, ($l8 + 872) & 0xFFFFFFFF);
if (($addr = $l8 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t74;
__storeI64($l8 + 560, $l2);
if (($addr = $l8 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 552, $t75);
if (($addr = $l8 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 544, $t76);
do {
$t77 = ($l11 < 1);
if ($t77) { break 1; }
F64::run(($l8 + 872) & 0xFFFFFFFF);
} while (false);
F187::run($l0, ($l8 + 544) & 0xFFFFFFFF);
do {
$t78 = ($l2 < 1);
if ($t78) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232872);
F208::run(($l8 + 216) & 0xFFFFFFFF, $l7);
if (($addr = $l8 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t79;
__storeI64($l8 + 536, $l11);
if (($addr = $l8 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 528, $t80);
if (($addr = $l8 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 520, $t81);
F187::run($l0, ($l8 + 520) & 0xFFFFFFFF);
do {
$t82 = ($l11 < 1);
if ($t82) { break 1; }
F64::run(($l8 + 520) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232488);
F182::run(($l8 + 464) & 0xFFFFFFFF, $l4, 1245264);
F246::run(($l8 + 192) & 0xFFFFFFFF, ($l8 + 464) & 0xFFFFFFFF, $l5);
if (($addr = $l8 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t83;
__storeI64($l8 + 456, $l11);
if (($addr = $l8 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 448, $t84);
if (($addr = $l8 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 440, $t85);
do {
if (($addr = $l8 + 464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$t87 = ($t86 < 2);
if ($t87) { break 1; }
F178::run(($l8 + 464) & 0xFFFFFFFF);
} while (false);
F190::run(($l8 + 168) & 0xFFFFFFFF, ($l8 + 440) & 0xFFFFFFFF);
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t88;
__storeI64($l8 + 432, $l2);
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 424, $t89);
if (($addr = $l8 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 416, $t90);
do {
$t91 = ($l11 < 1);
if ($t91) { break 1; }
F64::run(($l8 + 440) & 0xFFFFFFFF);
} while (false);
F187::run($l0, ($l8 + 416) & 0xFFFFFFFF);
do {
$t92 = ($l2 < 1);
if ($t92) { break 1; }
F64::run(($l8 + 416) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1232752);
F182::run(($l8 + 360) & 0xFFFFFFFF, $l4, 1246992);
$t93 = F195::run(($l8 + 360) & 0xFFFFFFFF, 2.0);
$l7 = $t93;
do {
if (($addr = $l8 + 360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
$t95 = ($t94 < 2);
if ($t95) { break 1; }
F178::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
F208::run(($l8 + 144) & 0xFFFFFFFF, $l7);
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t96;
__storeI64($l8 + 352, $l11);
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 344, $t97);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 336, $t98);
F187::run($l0, ($l8 + 336) & 0xFFFFFFFF);
do {
$t99 = ($l11 < 1);
if ($t99) { break 1; }
F64::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
F187::run($l0, 1235208);
F480::run($l0, $l4);
F187::run($l0, 1232560);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 944) & 0xFFFFFFFF;
}
}
