<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F547 {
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
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t0 + 1) & 0xFFFFFFFF;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l4 = ($l0 + 2688) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? $l1 : $t2;
$l8 = 0;
do {
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t4;
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t5;
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l5 < -6917529027641081856));
$t7 = ($l9 !== (($l6) ? (((($l5 >> 56) & 255)) & 31) : $t6));
if ($t7) { break 1; }
do {
$t8 = ($l9 === 0);
if ($t8) { break 1; }
if (($addr = $l0 + 2688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = F21::run($l7, ($l6) ? $l4 : $t9, ($l9 & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
if (($addr = $l0 + 3212) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t12 + 1) & 0xFFFFFFFF;
$t13 = ($l8 === 0);
if ($t13) { break 2; }
} while (false);
do {
do {
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $l3;
$l11 = (int)(($t14 !== $l10));
$t15 = $l11;
if ($t15) { break 1; }
$l12 = ($l2 + 32) & 0xFFFFFFFF;
$l13 = ($l0 + 2320) & 0xFFFFFFFF;
if (($addr = $l0 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $t16 + 1) ? $v64 : __add64($t16, 1));
if (($addr = $l0 + 2344) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t17 + 911) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t18 = ($l5 === 0);
if ($t18) { break 2; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t19;
$l6 = ($l6 + 920) & 0xFFFFFFFF;
$t20 = ($l14 === 0);
if ($t20) { continue 1; }
break;
}
if (($addr = $l0 + 3258) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $t22 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F548::run(($l2 + 1872) & 0xFFFFFFFF, $l13, ($l0 + 1616) & 0xFFFFFFFF, $l3, $l1, $t21, $t23, $l8);
break 2;
} while (false);
if (($addr = $l0 + 2672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $l3 & 1;
$l5 = $l14;
$t25 = !(($l5 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN));
if ($t25) { break 4; }
do {
if (($addr = $l0 + 2664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t26 + ((($l14 * 928) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
if (($addr = $l6 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t29;
if (($addr = $l6 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (int)(($l15 < -6917529027641081856));
$t31 = ((($l16) ? (((($l15 >> 56) & 255)) & 31) : $t30) !== $l9);
if ($t31) { break 1; }
do {
$t32 = ($l9 === 0);
if ($t32) { break 1; }
if (($addr = $l6 + 576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t34 = F21::run(($l16) ? (($l6 + 576) & 0xFFFFFFFF) : $t33, $l7, ($l9 & 0xFFFFFFFF));
$t35 = $t34;
if ($t35) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 952) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 920);
F443::run(($l2 + 952) & 0xFFFFFFFF);
F549::run($l0, ($l2 + 952) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l0 + 3258) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $t37 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F548::run(($l2 + 1872) & 0xFFFFFFFF, $l13, ($l0 + 1616) & 0xFFFFFFFF, $l3, $l1, $t36, $t38, $l8);
__copy($__bloodpdfEngineM, $l12, ($l2 + 1872) & 0xFFFFFFFF, 920);
F443::run($l12);
__storeI328($l2 + 24, 1);
if (($addr = $l0 + 2672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t39;
$t40 = !(($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t40) { break 3; }
if (($addr = $l0 + 2664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t41;
do {
if (($addr = $l0 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 !== 0);
if ($t43) { break 1; }
__storeI64($l2 + 968, 0);
__storeI64($l2 + 960, $l9);
__storeI32($l2 + 956, 0);
__storeI32($l2 + 952, $l6);
F550::run(($l2 + 952) & 0xFFFFFFFF, $l9, $l9);
if (($addr = $l2 + 952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t44;
if (($addr = $l2 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t45;
if (($addr = $l2 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2680, $t46);
__storeI64($l0 + 2672, $l5);
__storeI32($l0 + 2668, 0);
__storeI32($l0 + 2664, $l6);
} while (false);
do {
$l6 = ($l6 + ((($l14 * 928) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t47 !== 1);
if ($t48) { break 1; }
F551::run($l6);
} while (false);
__copy($__bloodpdfEngineM, $l6, ($l2 + 24) & 0xFFFFFFFF, 928);
} while (false);
F549::run($l0, ($l2 + 1872) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3208, $l3);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t49);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t50);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t51;
__storeI64($l2 + 16, $l5);
do {
do {
$t52 = ($l5 > 0);
if ($t52) { break 1; }
$t53 = ($l5 !== -5764607523034234880);
if ($t53) { break 2; }
} while (false);
F73::run($l2);
} while (false);
do {
if (($addr = $l0 + 2704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t56);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t57);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t58);
__storeI328($l0 + 3253, 0);
__storeI32($l0 + 3212, $l8);
__storeI3216($l0 + 3254, 1);
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 3144, $t59);
do {
do {
$t60 = $l11;
if ($t60) { break 1; }
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = !(($l10 ^ \PHP_INT_MIN) < ($t61 ^ \PHP_INT_MIN));
if ($t62) { break 2; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t64 = __loadI328U((((($t63 + ((($l3 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 563) & 0xFFFFFFFF));
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
__storeI32($l0 + 3240, 0);
} while (false);
do {
if (($addr = $l0 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t66;
$t67 = ($l5 === 0);
if ($t67) { break 1; }
__storeI64($l0 + 3056, 0);
if (($addr = $l0 + 3048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t68;
__storeI64($l0 + 3048, 0);
if (($addr = $l0 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t69;
__storeI64($l0 + 3064, 0);
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F552::run($l0, $l6, $l5, $t70, 1);
$t71 = ($l9 === 0);
if ($t71) { break 1; }
F85::run($l6);
} while (false);
if (($addr = $l0 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t72;
$t73 = ($l9 === 0);
if ($t73) { break 6; }
if (($addr = $l0 + 2712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t74;
$l5 = 0;
$l3 = ($l0 + 2712) & 0xFFFFFFFF;
__storeI64($l3, 0);
__storeI64($l3 + 8, 0);
if (($addr = $l0 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t75;
__storeI64($l3 + 16, 0);
$l1 = ($l13 + 120) & 0xFFFFFFFF;
$l17 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l1 + (((($l5 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t76 = ($l9 === $l5);
if ($t76) { break 2; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t77;
$l14 = ($l6 + 128) & 0xFFFFFFFF;
$l6 = $l14;
$t78 = ($l17 < $l18);
if ($t78) { continue 1; }
$l6 = $l14;
$t79 = ($l18 != $l18);
if ($t79) { continue 1; }
break;
}
$l17 = (($l17 == $l18)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l17))[1]))))[1]) : $l18;
continue 2;
} while (false);
break;
}
$t80 = F414::run($l0);
$l19 = $t80 + (0.5);
$l20 = 1.0E+18;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l13 + (((($l5 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = ($l9 === $l5);
if ($t81) { break 2; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
do {
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$t83 = ($t82 === 0);
if ($t83) { break 1; }
$t84 = __loadF64((($l6 + 120) & 0xFFFFFFFF));
$l18 = $t84 - $l17;
$t85 = (((int)(($l18 > (0.05)))) === 0);
if ($t85) { break 1; }
$t86 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$t87 = (($l18 + $t86) > $l19);
if ($t87) { break 2; }
} while (false);
$l6 = ($l6 + 128) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t88 = ($l20 < $l18);
if ($t88) { continue 2; }
$l20 = (($l20 == $l18)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l18))[1]) | (\unpack('q', \pack('e', $l20))[1]))))[1]) : $l18;
continue 2;
} while (false);
break;
}
$l8 = ($l0 + 2616) & 0xFFFFFFFF;
$l11 = ($l0 + 1896) & 0xFFFFFFFF;
$l19 = $l20 + (-0.05);
$l1 = ($l2 + 3016) & 0xFFFFFFFF;
$l7 = ($l2 + 2800) & 0xFFFFFFFF;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t89;
$l5 = $l9;
$l6 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t90 = ($l5 === 0);
if ($t90) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 3008) & 0xFFFFFFFF, $l6, 128);
do {
$t91 = ($l10 !== 0);
if ($t91) { break 1; }
F553::run(($l2 + 3008) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 952) & 0xFFFFFFFF, ($l2 + 3008) & 0xFFFFFFFF, 128);
if (($addr = $l2 + 952) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t92;
__storeI328($l2 + 952, 0);
$t93 = ($l14 === 0);
if ($t93) { break 2; }
if (($addr = $l2 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t94;
__copy($__bloodpdfEngineM, ($l2 + 2904) & 0xFFFFFFFF, $l1, 104);
do {
$l18 = $l18 - $l17;
$t95 = (((int)(($l18 >= $l19))) === 0);
if ($t95) { break 1; }
__copy($__bloodpdfEngineM, $l7, $l1, 104);
if (($addr = $l2 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t96;
F554::run(($l2 + 952) & 0xFFFFFFFF);
$t97 = F68::run($l3, 128, 1286043915);
$l14 = $t97;
__storeI328($l14, 1);
__copy($__bloodpdfEngineM, ($l14 + 1) & 0xFFFFFFFF, ($l2 + 2793) & 0xFFFFFFFF, 111);
__storeF64($l14 + 120, $l18 - $l20);
__storeF64($l14 + 112, $l21);
break 4;
} while (false);
$t98 = F555::run($l0);
$l21 = $t98;
if (($addr = $l2 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t99;
F554::run(($l2 + 952) & 0xFFFFFFFF);
$t100 = F408::run($l0);
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l2 + 2904) & 0xFFFFFFFF, $l21 + $l22, ($l18 + ($t100 + $t101)) - $t102, $l11, $l8);
F557::run($l0, ($l2 + 2904) & 0xFFFFFFFF, $l4);
F558::run($l0, $l4, ($l2 + 2904) & 0xFFFFFFFF);
break 3;
} while (false);
$t103 = __loadI64(0 + 1298456);
$l5 = $t103;
$l15 = $l5 & 4294967295;
__storeI64(0 + 1298456, ((($l15 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1)))) | ($l5 & -4294967296));
F426::run($l13, ($l13) ? ((($l10 === 0)) ? $l9 : 0) : $l9, $l10);
__storeI6432(0 + 1298456, $l5);
break 9;
} while (false);
F554::run(($l2 + 952) & 0xFFFFFFFF);
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l6 = ($l6 + 128) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1754789626, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1754789626, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1754789626, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1754789626, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1754789626, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 3136) & 0xFFFFFFFF;
}
}
