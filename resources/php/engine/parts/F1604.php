<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1604 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
do {
$t0 = ((128 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t1 === 0);
if ($t2) { break 1; }
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l2 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($t5 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = __loadI328U((($l8 + 26) & 0xFFFFFFFF));
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
do {
$t8 = __loadI64((($l3 + 16) & 0xFFFFFFFF));
$l9 = $t8;
$t9 = __loadI64((($l3 + 8) & 0xFFFFFFFF));
$t10 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t9) === 0);
if ($t10) { break 1; }
$t11 = F1605::run($l0, $l2, $l3);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 2; }
} while (false);
$l10 = ($l0 + 192) & 0xFFFFFFFF;
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t13;
$l7 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l11 === 0);
if ($t14) { break 2; }
if (($addr = $l3 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t15;
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F977::run(($l6 + 216) & 0xFFFFFFFF, $l0, $l2, $t16);
if (($addr = $l6 + 216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 !== 1);
if ($t18) { break 6; }
do {
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t20;
$t21 = (($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t22;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($l14 < -6917529027641081856));
$l14 = ($l15) ? (((($l14 >> 56) & 255)) & 31) : $t23;
$t24 = (($l14 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($l15) ? $l10 : $t25;
do {
$t26 = ($l13 === $l14);
if ($t26) { break 1; }
$t27 = __loadI328S((($l15 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t28 = (($t27 >= 0x80000000 ? $t27 - 0x100000000 : $t27) <= __s32(4294967231));
if ($t28) { break 6; }
} while (false);
do {
$t29 = ($l9 === $l14);
if ($t29) { break 1; }
$t30 = __loadI328S((($l15 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t31 = (($t30 >= 0x80000000 ? $t30 - 0x100000000 : $t30) <= __s32(4294967231));
if ($t31) { break 5; }
} while (false);
$l16 = (\is_int($v64 = $l9 - $l13) ? $v64 : __sub64($l9, $l13));
$l12 = ($l12 + $l7) & 0xFFFFFFFF;
$t32 = __loadI64((($l12 + 16) & 0xFFFFFFFF));
$l14 = $t32;
$t33 = __loadI64((($l12 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l14 < -6917529027641081856));
$t34 = ($l16 !== (($l17) ? (((($l14 >> 56) & 255)) & 31) : $t33));
if ($t34) { break 7; }
do {
$t35 = ($l9 === $l13);
if ($t35) { break 1; }
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t37 = F21::run(($l15 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l17) ? $l12 : $t36, ($l16 & 0xFFFFFFFF));
$t38 = $t37;
if ($t38) { break 8; }
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t39;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l19 === $l18);
if ($t40) { break 4; }
if (($addr = $l3 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t41;
if (($addr = $l1 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F977::run(($l6 + 216) & 0xFFFFFFFF, $l0, $l2, $t42);
if (($addr = $l6 + 216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = ($t43 !== 1);
if ($t44) { break 5; }
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t45;
if (($addr = $l6 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t46;
$t47 = (($l9 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t47) { break 7; }
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t48;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = __ltu64(((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t49), $l9);
if ($t50) { break 7; }
F521::run(($l6 + 72) & 0xFFFFFFFF, $l10, $l13, $l9, 0, 2008008859);
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t51;
__storeI64($l6 + 208, $l20);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t52;
__storeI64($l6 + 200, $l9);
if (($addr = $l6 + 76) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 196, $t53);
if (($addr = $l6 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t54;
__storeI32($l6 + 192, $l12);
$l7 = ($l7 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t55;
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (int)(($l13 < -6917529027641081856));
$l21 = ($l15) ? (((($l13 >> 56) & 255)) & 31) : $t56;
$l17 = (int)(($l20 < -6917529027641081856));
$l14 = ($l17) ? (((($l20 >> 56) & 255)) & 31) : $l9;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = ($l15) ? $l7 : $t57;
$l12 = ($l17) ? (($l6 + 192) & 0xFFFFFFFF) : $l12;
$l9 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l17 = (int)(!(($l9 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)));
$t58 = $l17;
if ($t58) { break 1; }
$l7 = ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t59 = ($l14 !== $l9);
if ($t59) { break 1; }
$l16 = $l14;
break 5;
} while (false);
$t60 = __loadI648U($l7);
$l13 = $t60;
$t61 = ((32 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t61) { break 3; }
$t62 = (((((__shru64(4294981120, $l13)) & 0xFFFFFFFF)) & 1) === 0);
if ($t62) { break 3; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
continue 1;
}
} while (false);
$t63 = ($l20 < 1);
if ($t63) { break 10; }
break 4;
} while (false);
$l16 = $l9;
} while (false);
$l9 = ((($l16 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? $l14 : $l16;
$l15 = ($l16 & 0xFFFFFFFF);
$l7 = ($l12 + $l15) & 0xFFFFFFFF;
$l13 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t64 = ($l9 === $l13);
if ($t64) { break 1; }
$t65 = __loadI648U($l7);
$l11 = $t65;
$t66 = ((32 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t66) { break 2; }
$t67 = (((((__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0);
if ($t67) { break 2; }
$l9 = $l13;
} while (false);
$t68 = !(($l16 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t68) { continue 3; }
$t69 = (((\is_int($v64 = $l9 - $l16) ? $v64 : __sub64($l9, $l16))) !== $l21);
if ($t69) { continue 3; }
$t70 = F867::run(($l12 + $l15) & 0xFFFFFFFF, $l21, $l22, $l21);
$t71 = (($t70 & 1) === 0);
if ($t71) { continue 3; }
$t72 = ($l20 > 0);
if ($t72) { break 4; }
break 5;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
break;
}
} while (false);
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t73 = $l17;
if ($t73) { break 6; }
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
continue 1;
}
} while (false);
F52::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1241794622, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t74;
$l22 = ($l8 + 26) & 0xFFFFFFFF;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t75 = ($l16 === $l21);
if ($t75) { break 1; }
if (($addr = $l22) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t76 = \ord($__bloodpdfEngineM[$addr]);
$t77 = ($t76 !== 1);
if ($t77) { break 7; }
if (($addr = $l8 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t78;
$t79 = ($l12 === 0);
if ($t79) { break 7; }
if (($addr = $l3 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = ($t80 + (__mul32((($l16 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
if (($addr = $l8 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t81;
if (($addr = $l8 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t82;
$l7 = (($l15 * 12) & 0xFFFFFFFF);
$l9 = $l12;
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t83 = ($l9 === 0);
if ($t83) { break 8; }
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t85 = !(($l13 ^ \PHP_INT_MIN) < ($t84 ^ \PHP_INT_MIN));
if ($t85) { break 8; }
do {
do {
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t87 + $l7) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t88;
$t89 = !(($l15 ^ \PHP_INT_MIN) < ($t86 ^ \PHP_INT_MIN));
if ($t89) { break 1; }
$t90 = __loadI6432U((($l12 + 4) & 0xFFFFFFFF));
$l11 = $t90;
$t91 = __loadI6432U((($l12 + 8) & 0xFFFFFFFF));
$l14 = $t91;
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t93 = F299::run(($t92 + ((($l15 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l17);
$t94 = $t93 & 1;
if ($t94) { break 2; }
} while (false);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l7 = ($l7 + 12) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 2;
} while (false);
break;
}
if (($addr = $l17 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t95 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t95;
$t96 = ($l24 === 0);
if ($t96) { break 5; }
$l9 = (\is_int($v64 = $l11 + $l14) ? $v64 : __add64($l11, $l14));
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t97;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($l13 < -6917529027641081856));
$l20 = ($l12) ? (((($l13 >> 56) & 255)) & 31) : $t98;
$l7 = (int)((($l20 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
$l13 = ($l7) ? 0 : $l9;
$l9 = ($l7) ? 0 : $l11;
$l15 = 1;
if (($addr = $l17 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = ($t99 + 4294967295) & 0xFFFFFFFF;
if ($t100 === 0) { break 4; } elseif ($t100 === 1) { break 3; } else { break 2; }
} while (false);
do {
$t101 = __loadI64((($l3 + 104) & 0xFFFFFFFF));
$l9 = $t101;
$t102 = (((int)(($l9 === 0))) === 0);
if ($t102) { break 1; }
$l7 = 1;
break 8;
} while (false);
if (($addr = $l3 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t104 = F1606::run($l0, $l1, $l2, $t103, $l9, $l4, $l5);
$l7 = $t104;
break 7;
} while (false);
$t105 = $l23 & 1;
if ($t105) { break 1; }
__storeI64($l6 + 112, 0);
__storeI64($l6 + 104, 335);
__storeI32($l6 + 100, 0);
__storeI32($l6 + 96, 1079278);
$t106 = F383::run(($l6 + 96) & 0xFFFFFFFF, $l17);
$l15 = $t106;
break 2;
} while (false);
$l15 = 0;
} while (false);
do {
do {
do {
do {
do {
$t107 = (($l13 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t107) { break 1; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l12) ? $l10 : $t108;
do {
$t109 = ($l9 === $l20);
if ($t109) { break 1; }
$t110 = __loadI328S((($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t111 = (($t110 >= 0x80000000 ? $t110 - 0x100000000 : $t110) <= __s32(4294967231));
if ($t111) { break 3; }
} while (false);
do {
$t112 = ($l13 === $l20);
if ($t112) { break 1; }
$t113 = __loadI328S((($l12 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t114 = (($t113 >= 0x80000000 ? $t113 - 0x100000000 : $t113) <= __s32(4294967231));
if ($t114) { break 4; }
} while (false);
F642::run(($l6 + 48) & 0xFFFFFFFF, ($l12 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l7) ? 0 : $l14, 1722439437);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t115;
__storeI64($l6 + 232, $l9);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t116;
__storeI64($l6 + 224, $l13);
if (($addr = $l6 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t117;
__storeI32($l6 + 220, $l7);
if (($addr = $l6 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t118;
__storeI32($l6 + 216, $l12);
do {
$l15 = $l15 & 1;
$t119 = ($l15 === 0);
if ($t119) { break 1; }
$l23 = (int)(($l9 < 1));
F670::run(($l6 + 24) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t120;
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t121;
if (($addr = $l6 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t122;
if (($addr = $l6 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t123;
$t124 = $l23;
if ($t124) { break 1; }
F64::run(($l6 + 216) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 208, $l9);
__storeI64($l6 + 200, $l13);
__storeI32($l6 + 196, $l7);
__storeI32($l6 + 192, $l12);
$l7 = ($l17 + 24) & 0xFFFFFFFF;
do {
$t125 = ($l15 === 0);
if ($t125) { break 1; }
F670::run($l6, $l7);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 136, $t126);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 128, $t127);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 120, $t128);
break 6;
} while (false);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t129;
__storeI64($l6 + 136, $l9);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 128, $t130);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 120, $t131);
$t132 = ($l9 > 0);
if ($t132) { break 4; }
$t133 = ($l9 === -5764607523034234880);
if ($t133) { break 4; }
break 5;
} while (false);
F48::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(861219718, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 184, $t134);
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 176, $t135);
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 168, $t136);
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
$t137 = ($l24 + 4294967295) & 0xFFFFFFFF;
if ($t137 === 0) { break 6; } elseif ($t137 === 1) { break 1; } elseif ($t137 === 2) { break 2; } elseif ($t137 === 3) { break 3; } elseif ($t137 === 4) { break 4; } elseif ($t137 === 5) { break 5; } else { break 6; }
} while (false);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t138;
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t139) === 0);
if ($t140) { break 8; }
F704::run(($l6 + 144) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF);
do {
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t143;
if (($addr = $l6 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t144;
$t145 = F1607::run($l12, $l9, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t145;
if (($addr = $l6 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l9, $t146);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t148 = ($t147 < 1);
if ($t148) { break 12; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
$t149 = $l7 & 1;
if ($t149) { break 13; }
break 15;
} while (false);
if (($addr = $l6 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t151;
$l7 = (int)(($l9 < -6917529027641081856));
$l12 = ($l7) ? (($l6 + 192) & 0xFFFFFFFF) : $t150;
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l7) ? (((($l9 >> 56) & 255)) & 31) : $t152;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t153;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l13 < -6917529027641081856));
$l14 = ($l7) ? (((($l13 >> 56) & 255)) & 31) : $t154;
$t155 = ($l11 === $l14);
if ($t155) { break 5; }
break 6;
} while (false);
do {
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t156;
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t157) === 0);
if ($t158) { break 1; }
$t159 = F66::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t159;
do {
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = ($t160 < 1);
if ($t161) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = ($t162 < 1);
if ($t163) { break 11; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t164 = $l7 & 1;
if ($t164) { break 12; }
break 14;
} while (false);
do {
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t166 = ($t165 < 1);
if ($t166) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t168 = ($t167 >= 1);
if ($t168) { break 7; }
break 13;
} while (false);
do {
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t169;
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t171 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t170) === 0);
if ($t171) { break 1; }
$t172 = F887::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t172;
do {
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t174 = ($t173 < 1);
if ($t174) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t176 = ($t175 < 1);
if ($t176) { break 10; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t177 = (($l7 & 1) === 0);
if ($t177) { break 13; }
break 11;
} while (false);
do {
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t179 = ($t178 < 1);
if ($t179) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t181 = ($t180 < 1);
if ($t181) { break 12; }
break 6;
} while (false);
do {
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t182;
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t184 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t183) === 0);
if ($t184) { break 1; }
$t185 = F341::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$l7 = $t185;
do {
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 < 1);
if ($t187) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t189 = ($t188 < 1);
if ($t189) { break 9; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t190 = $l7 & 1;
if ($t190) { break 10; }
break 12;
} while (false);
do {
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t192 = ($t191 < 1);
if ($t192) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t194 = ($t193 >= 1);
if ($t194) { break 5; }
break 11;
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t195;
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($l9 < -6917529027641081856));
$l11 = ($l12) ? (((($l9 >> 56) & 255)) & 31) : $t196;
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t197;
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l13 < -6917529027641081856));
$t199 = ($l11 === (($l7) ? (((($l13 >> 56) & 255)) & 31) : $t198));
if ($t199) { break 5; }
$l7 = 0;
break 6;
} while (false);
do {
$t200 = ($l11 === 0);
if ($t200) { break 1; }
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t202 = F21::run($l12, ($l7) ? (($l6 + 168) & 0xFFFFFFFF) : $t201, ($l11 & 0xFFFFFFFF));
$t203 = $t202;
if ($t203) { break 2; }
} while (false);
do {
$t204 = ($l13 < 1);
if ($t204) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t205;
} while (false);
$t206 = ($l9 < 1);
if ($t206) { break 7; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
$t207 = F66::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$t208 = (($t207 & 1) === 0);
if ($t208) { break 1; }
$t209 = !(($l14 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t209) { break 2; }
do {
$t210 = ($l13 < 1);
if ($t210) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t211;
} while (false);
$t212 = __loadI328U((($l12 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t212;
do {
$t213 = ($l9 < 1);
if ($t213) { break 1; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
} while (false);
$t214 = (($l7 & 255) === 45);
if ($t214) { break 8; }
break 10;
} while (false);
do {
$t215 = ($l13 < 1);
if ($t215) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t216;
} while (false);
$t217 = ($l9 >= 1);
if ($t217) { break 3; }
break 9;
} while (false);
do {
$t218 = ($l13 < 1);
if ($t218) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t219;
} while (false);
$t220 = ($l9 >= 1);
if ($t220) { break 2; }
break 8;
} while (false);
do {
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t222 = ($t221 < 1);
if ($t222) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t224 = ($t223 < 1);
if ($t224) { break 7; }
} while (false);
F64::run(($l6 + 192) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t225 = (((int)(($l11 === 0))) === 0);
if ($t225) { break 1; }
$l7 = 1;
break 2;
} while (false);
if (($addr = $l6 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t228 = F21::run(($l12) ? (($l6 + 192) & 0xFFFFFFFF) : $t226, ($l7) ? (($l6 + 168) & 0xFFFFFFFF) : $t227, ($l11 & 0xFFFFFFFF));
$l7 = (int)(($t228 === 0));
} while (false);
do {
$t229 = ($l13 < 1);
if ($t229) { break 1; }
F64::run(($l6 + 120) & 0xFFFFFFFF);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t230;
} while (false);
$t231 = ($l9 < 1);
if ($t231) { break 1; }
F64::run(($l6 + 192) & 0xFFFFFFFF);
$t232 = $l7;
if ($t232) { break 2; }
break 4;
} while (false);
$t233 = (($l7 & 1) === 0);
if ($t233) { break 3; }
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
} while (false);
$l7 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(1004004429, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
