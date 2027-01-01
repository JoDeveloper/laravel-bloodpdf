<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F976 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
do {
do {
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
$l14 = $l3;
$t1 = !(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2;
$l16 = ($l15 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l17 = $t3;
$l18 = $l17;
do {
do {
if (($addr = $l16 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t4;
$t5 = $l19 & 1;
if ($t5) { break 1; }
$l20 = 0;
if (($addr = $l1 + 228) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t7 = ($l17 === $t6);
if ($t7) { break 2; }
} while (false);
if (($addr = $l0 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = (int)(($l3 !== $t8));
} while (false);
$l21 = $l19 ^ 1;
if (($addr = $l16 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t9;
if (($addr = $l16 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t10;
$l16 = 1;
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = !(($l18 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN));
if ($t12) { break 3; }
do {
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t13 + ((($l17 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t14;
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = __add64(((($l18 < -6917529027641081856)) ? (((($l18 >> 56) & 255)) & 31) : $t15), -5);
$t16 = ((1 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t16) { break 1; }
do {
do {
$t17 = ($l24 & 0xFFFFFFFF);
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = F21::run((($l18 < -6917529027641081856)) ? $l16 : $t18, 1050608, 5);
$t20 = $t19;
if ($t20) { break 2; }
break 4;
} while (false);
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = F21::run((($l18 < -6917529027641081856)) ? $l16 : $t21, 1054423, 6);
$t23 = ($t22 === 0);
if ($t23) { break 3; }
} while (false);
$l16 = 1;
break 3;
} while (false);
F48::run(408105967, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = 0;
} while (false);
$l19 = 4294967295;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l2 + 460) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$t25 = (($l20 & (($l7 & ($l16 & $t24)) & $l21)) !== 1);
if ($t25) { break 1; }
if (($addr = $l1 + 230) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t27 = ($l17 === $t26);
if ($t27) { break 1; }
$l16 = 1;
do {
if (($addr = $l1 + 236) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$l16 = 0;
if (($addr = $l1 + 232) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t31 = ($l17 === $t30);
if ($t31) { break 1; }
if (($addr = $l1 + 234) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l16 = (int)(($l17 !== $t32));
} while (false);
$t33 = ($l4 === $l3);
if ($t33) { break 1; }
$t34 = ($l4 === 4294967295);
if ($t34) { break 1; }
$t35 = ($l16 === 0);
if ($t35) { break 1; }
$l18 = $l4;
$t36 = !(($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t36) { break 2; }
$l19 = 4294967295;
$l16 = ($l15 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l16 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
$t38 = $t37 & 1;
if ($t38) { break 1; }
if (($addr = $l16 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t40 = $t39;
if ($t40) { break 1; }
if (($addr = $l16 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l20 = $t41;
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t42;
do {
do {
$t43 = $l22;
if ($t43 === 0) { break 2; } elseif ($t43 === 1) { break 1; } else { break 3; }
} while (false);
$l19 = 4294967295;
if (($addr = $l1 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t44;
$t45 = ($l7 === 4294967295);
if ($t45) { break 2; }
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = !(($l23 ^ \PHP_INT_MIN) < ($t46 ^ \PHP_INT_MIN));
if ($t47) { break 2; }
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = ($t48 + ((($l23 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 !== $l7);
if ($t50) { break 2; }
$t51 = __loadI6432U($l21 + 4);
$l24 = $t51;
$t52 = __loadI6432U($l21 + 8);
$l25 = (\is_int($v64 = $l24 + $t52) ? $v64 : __add64($l24, $t52));
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t53;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t55 = __ltu64(((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t54), $l25);
if ($t55) { break 1; }
__storeI64($l12 + 16, $l25);
__storeI64($l12 + 8, $l24);
} while (false);
__storeI3216($l12 + 28, $l20);
__storeI32($l12 + 24, $l16);
__storeI328($l12 + 30, 1);
do {
if (($addr = $l2 + 456) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$t57 = ($t56 !== 1);
if ($t57) { break 1; }
$l7 = 0;
$l19 = 0;
do {
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t58;
$t59 = !(($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t59) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t61 = __loadI32((($t60 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $t61;
} while (false);
do {
$t62 = !(($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t62) { break 1; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t64 = __loadI32((($t63 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t64;
} while (false);
$l3 = ((($l7 << (1 & 31)) & 0xFFFFFFFF) & 2) | ($l19 & 1);
__storeI328($l12 + 31, $l3);
if (($addr = $l2 + 461) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = ($t65 !== 1);
if ($t66) { break 1; }
do {
$t67 = ($l19 === 1);
if ($t67) { break 1; }
$t68 = ($l7 !== 1);
if ($t68) { break 2; }
} while (false);
$l3 = (($l19 === 1)) ? ($l3 | 4) : $l3;
__storeI328($l12 + 31, (($l7 === 1)) ? ($l3 | 8) : $l3);
} while (false);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t69;
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t70;
$t71 = (($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t71) { break 3; }
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t72;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l14 < -6917529027641081856));
$l14 = ($l3) ? (((($l14 >> 56) & 255)) & 31) : $t73;
$t74 = (($l14 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t74) { break 3; }
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l3) ? (($l0 + 192) & 0xFFFFFFFF) : $t75;
do {
$t76 = ($l13 === $l14);
if ($t76) { break 1; }
$t77 = __loadI328S((($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t78 = (($t77 >= 0x80000000 ? $t77 - 0x100000000 : $t77) <= __s32(4294967231));
if ($t78) { break 5; }
} while (false);
do {
$t79 = ($l18 === $l14);
if ($t79) { break 1; }
$t80 = __loadI328S((($l0 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t81 = (($t80 >= 0x80000000 ? $t80 - 0x100000000 : $t80) <= __s32(4294967231));
if ($t81) { break 6; }
} while (false);
if (($addr = $l12 + 31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t82 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t82;
$l14 = (\is_int($v64 = $l18 - $l13) ? $v64 : __sub64($l18, $l13));
$l2 = ($l14 & 0xFFFFFFFF);
$l3 = __mul32(((__mul32(((__mul32(((__mul32(($l16 ^ (__mul32(($l6 ^ 37), 51))), 51)) ^ $l5), 51)) ^ $l7), 51)) ^ $l2), 51);
$l1 = ($l0 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$l21 = (int)(($l18 === $l13));
$t83 = $l21;
if ($t83) { break 1; }
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = __loadI328U((((($l1 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l3 = __mul32(((__mul32(($l3 ^ $t84), 51)) ^ $t85), 51);
} while (false);
$l0 = $l3 & 63;
$l18 = $l0;
__storeI64($l12, $l18);
$t86 = !(($l18 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t86) { break 6; }
$l19 = 4294967295;
$t87 = __loadI32((($l8 + (($l0 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l0 = $t87;
$t88 = ($l0 === 4294967295);
if ($t88) { break 1; }
$t89 = !(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t89) { break 7; }
$l0 = ($l10 + ((($l0 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t91 = ($t90 !== $l6);
if ($t91) { break 1; }
if (($addr = $l0 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t93 = ($t92 !== $l16);
if ($t93) { break 1; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t95 = ($t94 !== $l5);
if ($t95) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t97 = ($t96 !== $l17);
if ($t97) { break 1; }
if (($addr = $l0 + 42) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t99 = ($t98 !== ($l20 & 65535));
if ($t99) { break 1; }
if (($addr = $l0 + 44) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$t101 = ($t100 !== $l7);
if ($t101) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t102;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l18 < -6917529027641081856));
$t104 = ((($l3) ? (((($l18 >> 56) & 255)) & 31) : $t103) !== $l14);
if ($t104) { break 1; }
do {
$t105 = $l21;
if ($t105) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t107 = F21::run(($l3) ? $l0 : $t106, $l1, $l2);
$t108 = $t107;
if ($t108) { break 2; }
} while (false);
if (($addr = $l0 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t109;
} while (false);
$s0 = $l19;
return $s0;
} while (false);
F48::run(408105967, 94);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(408105967, 268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(408105967, 268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(408105967, 268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(408105967, 288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(408105967, 297);
throw new \RuntimeException('wasm trap: unreachable');
}
}
