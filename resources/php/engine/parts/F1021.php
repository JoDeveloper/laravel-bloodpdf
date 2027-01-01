<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1021 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l13 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = 0;
do {
$t0 = ($l5 === 0);
if ($t0) { break 1; }
$l15 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l16 = $l6 & 1;
$l17 = (2 - $l16) & 0xFFFFFFFF;
$l18 = ($l16 + 1) & 0xFFFFFFFF;
$l19 = ($l10 & 0xFFFFFFFF);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l5 !== $l14);
if ($t1) { break 1; }
$l20 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l20 = $l20 ^ 4294967295;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l5 !== $l14);
if ($t2) { break 1; }
$l21 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l22 = __add64(((((2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : 2), -2);
$l14 = 0;
$l23 = $l4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l23;
$t3 = ($l21 === $l14);
if ($t3) { break 13; }
$t4 = ($l22 === $l14);
if ($t4) { break 13; }
do {
$l23 = ($l15 + 4) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t5;
$t6 = ($l20 >= $l19);
if ($t6) { break 1; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t7;
$t8 = ($l24 >= $l19);
if ($t8) { break 3; }
$t9 = __loadI32((($l15 + 8) & 0xFFFFFFFF));
$l25 = $t9;
$t10 = ($l25 >= $l19);
if ($t10) { break 4; }
$t11 = __loadI328U((($l9 + $l24) & 0xFFFFFFFF));
$l15 = $t11;
$t12 = __loadI328U((($l9 + $l25) & 0xFFFFFFFF));
$l24 = $t12;
do {
do {
do {
do {
$l20 = ($l9 + $l20) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 + 4294967290) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 4; } elseif ($t14 === 2) { break 2; } else { break 4; }
} while (false);
$l25 = $l15 & 255;
$l15 = 4;
$t15 = ($l25 !== 4);
if ($t15) { break 3; }
$t16 = (($l24 & 255) === 4);
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = (($l15 & 254) !== 4);
if ($t17) { break 2; }
$t18 = (($l15 & 255) !== ($l24 & 255));
if ($t18) { break 2; }
} while (false);
__storeI328($l20, $l15);
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 2;
} while (false);
break;
}
F48::run(1158896503, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 157);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t19;
$t20 = ($l23 >= $l19);
if ($t20) { break 3; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
do {
$l24 = ($l9 + $l23) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t21;
$t22 = (((($l23 + 4294967295) & 0xFFFFFFFF) & 255) > 2);
if ($t22) { break 1; }
$l20 = 0;
$t23 = (($l23 & 255) !== 3);
if ($t23) { continue 5; }
$l15 = 2;
break 3;
} while (false);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$t24 = (((int)((($l23 & 255) !== 4))) | $l20) & 1;
if ($t24) { continue 1; }
break;
}
$l15 = 5;
} while (false);
__storeI328($l24, $l15);
$l20 = 1;
continue 2;
} while (false);
break;
}
F48::run(1158896503, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l20 = ($l15 + 4) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t25;
$t26 = ($l23 >= $l19);
if ($t26) { break 1; }
do {
$l23 = ($l9 + $l23) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 !== 9);
if ($t28) { break 1; }
$l24 = $l7;
do {
$t29 = ($l14 === 0);
if ($t29) { break 1; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t30;
$l21 = $l15;
$t31 = !(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t31) { break 5; }
$l24 = 0;
$t32 = __loadI328U((($l2 + $l15) & 0xFFFFFFFF));
$t33 = (((($t32 + 4294967279) & 0xFFFFFFFF) & 255) < 4);
if ($t33) { break 1; }
$t34 = !(($l21 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t34) { break 6; }
$t35 = __loadI328U((($l9 + $l15) & 0xFFFFFFFF));
$l24 = $t35;
} while (false);
__storeI328($l23, $l24);
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l15 = $l20;
continue 2;
} while (false);
break;
}
F48::run(1158896503, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l21 = $l14;
$t36 = (($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
$l14 = $l5;
$l15 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t37 = ($l14 !== 0);
if ($t37) { break 1; }
$l14 = 0;
$l23 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l24 = (int)((($l23 & 255) !== 1));
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l5 === $l14);
if ($t38) { break 3; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t39;
$t40 = ($l23 >= $l19);
if ($t40) { break 5; }
$l20 = ($l9 + $l23) & 0xFFFFFFFF;
if (($addr = $l20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t41;
$t42 = (((($l23 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t42) { break 2; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$t43 = (($l23 & 255) !== 4);
if ($t43) { continue 1; }
$t44 = $l24;
if ($t44) { continue 1; }
break;
}
$l23 = 1;
__storeI328($l20, 1);
continue 3;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 2;
} while (false);
break;
}
$l21 = 0;
__storeI64($l13 + 88, 0);
__storeI64($l13 + 80, 0);
__storeI64($l13 + 72, 0);
__storeI64($l13 + 48, 0);
__storeI64($l13 + 56, 0);
__storeI64($l13 + 64, 0);
__storeI64($l13 + 24, 0);
__storeI64($l13 + 32, 0);
__storeI64($l13 + 40, 0);
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI64($l13 + 16, 0);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t45 = ($l21 === $l5);
if ($t45) { break 1; }
$l25 = ($l21 & 0xFFFFFFFF);
$t46 = __loadI32((($l4 + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t46;
$l14 = $l15;
$t47 = (($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t47) { break 2; }
F48::run(1158896503, 401);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l13 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$t50 = __loadI6432U($l13 + 48);
F85::run($t50);
} while (false);
if (($addr = $l13 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 === 0);
if ($t52) { break 2; }
$t53 = __loadI6432U($l13 + 72);
F85::run($t53);
break 2;
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$t54 = __loadI328U((($l9 + $l15) & 0xFFFFFFFF));
$t55 = $t54;
if ($t55) { continue 5; }
$t56 = !(($l14 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t56) { break 3; }
$l23 = 12296;
do {
do {
do {
$t57 = __loadI32((($l0 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t57;
$l27 = ($l26 + 4294958295) & 0xFFFFFFFF;
$t58 = $l27;
if ($t58 === 0) { break 3; } elseif ($t58 === 1) { break 1; } else { break 2; }
} while (false);
$l23 = 12297;
break 2;
} while (false);
$l23 = $l26;
$t59 = ($l26 > 65535);
if ($t59) { break 5; }
} while (false);
$l15 = 1218988;
$l14 = -2;
$l20 = $l23 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
$t60 = ((21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t60) { break 5; }
$l23 = ($l15 + 4) & 0xFFFFFFFF;
$l24 = ($l15 + 4) & 0xFFFFFFFF;
$l15 = $l24;
if (($addr = $l23) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 !== $l20);
if ($t62) { continue 1; }
break;
}
if (($addr = $l13 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = !((62 ^ \PHP_INT_MIN) < ($t63 ^ \PHP_INT_MIN));
if ($t64) { break 2; }
do {
if (($addr = $l13 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 === 0);
if ($t66) { break 1; }
$t67 = __loadI6432U($l13 + 48);
F85::run($t67);
} while (false);
do {
if (($addr = $l13 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 === 0);
if ($t69) { break 1; }
$t70 = __loadI6432U($l13 + 72);
F85::run($t70);
} while (false);
__storeI64($l13 + 8, 0);
__storeI64($l13 + 32, 0);
} while (false);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = $t71;
$l29 = (((1 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN))) ? $l28 : 1;
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t72;
$l22 = (((1 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN))) ? $l30 : 1;
$l27 = 0;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t73;
if (($addr = $l13 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t74;
$l14 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t75 = ($l14 === $l22);
if ($t75) { break 1; }
$t76 = ($l14 === $l29);
if ($t76) { break 2; }
$l21 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t77 = __loadI32((($l25 + $l15) & 0xFFFFFFFF));
$l24 = $t77;
$t78 = __loadI32((($l26 + $l15) & 0xFFFFFFFF));
$l0 = $t78;
$l15 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t79 = (((int)(($l14 === 0))) === 0);
if ($t79) { break 1; }
$l14 = 0;
break 5;
} while (false);
$l23 = ($l25 + $l15) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t80;
$t81 = ($l20 <= $l24);
if ($t81) { break 4; }
__storeI32((($l23 + 4) & 0xFFFFFFFF), $l20);
$l23 = ($l26 + $l15) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32((($l23 + 4) & 0xFFFFFFFF), $t82);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l0 = ($l4 + 4) & 0xFFFFFFFF;
$l31 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l14 = 0;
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
$t83 = ($l14 === $l30);
if ($t83) { break 1; }
$t84 = ($l14 !== $l28);
if ($t84) { break 2; }
F48::run(1158896503, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t86 = ($t85 === 0);
if ($t86) { break 1; }
F85::run($l26);
} while (false);
do {
if (($addr = $l13 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 === 0);
if ($t88) { break 1; }
F85::run($l25);
} while (false);
$l14 = 0;
break 2;
} while (false);
$l32 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t89 = __loadI32((($l26 + $l15) & 0xFFFFFFFF));
$l33 = $t89;
$l29 = $l33;
$l20 = 0;
$t90 = __loadI32((($l25 + $l15) & 0xFFFFFFFF));
$l24 = $t90;
$l27 = ($l24 << (2 & 31)) & 0xFFFFFFFF;
$l23 = ($l0 + $l27) & 0xFFFFFFFF;
$l15 = $l23;
$l34 = $l24;
$l21 = (\is_int($v64 = $l34 + 1) ? $v64 : __add64($l34, 1));
$l14 = $l21;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t91 = !(($l14 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t91) { break 2; }
$t92 = !(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t92) { break 14; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t93;
$t94 = ($l24 >= $l19);
if ($t94) { break 13; }
do {
$t95 = __loadI648U((($l9 + $l24) & 0xFFFFFFFF));
$l22 = $t95;
$l24 = ((($l22 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? (((__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
$t96 = (($l24 & 3) !== $l18);
if ($t96) { break 1; }
$l20 = $l18;
break 4;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l20 = ((int)((($l24 & 255) === $l17))) | $l20;
continue 1;
}
} while (false);
$l14 = $l32;
$t97 = (($l20 & 1) === 0);
if ($t97) { continue 14; }
$l15 = ($l31 + $l27) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l34 + -1) ? $v64 : __add64($l34, -1));
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$t98 = (((int)(($l14 === 0))) === 0);
if ($t98) { break 1; }
$l20 = $l7;
break 3;
} while (false);
$t99 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t99) { break 11; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t100;
$t101 = ($l20 >= $l19);
if ($t101) { break 10; }
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t102 = __loadI648U((($l9 + $l20) & 0xFFFFFFFF));
$l22 = $t102;
$l20 = ((($l22 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? (((__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
$t103 = (($l20 & 3) === 0);
if ($t103) { continue 1; }
break;
}
} while (false);
$t104 = !(($l34 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t104) { break 7; }
$t105 = __loadI32((($l4 + $l27) & 0xFFFFFFFF));
$l15 = $t105;
$t106 = ($l15 >= $l19);
if ($t106) { break 6; }
__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
$t107 = !(($l29 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t107) { break 5; }
$l24 = ($l33 << (2 & 31)) & 0xFFFFFFFF;
$t108 = __loadI32((($l4 + $l24) & 0xFFFFFFFF));
$l15 = $t108;
$t109 = ($l15 >= $l19);
if ($t109) { break 4; }
__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t110 = ($l5 === $l21);
if ($t110) { break 13; }
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t111;
$l14 = $l15;
$t112 = !(($l14 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t112) { break 4; }
$t113 = __loadI328U((($l2 + $l15) & 0xFFFFFFFF));
$t114 = ($t113 !== 9);
if ($t114) { break 13; }
$t115 = !(($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t115) { break 3; }
__storeI328((($l9 + $l15) & 0xFFFFFFFF), $l20);
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 1;
}
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t116 = (($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t116) { break 1; }
$l15 = $l6 & 255;
$l25 = ($l15 + 2) & 0xFFFFFFFF;
$l26 = (int)((($l25 & 255) !== $l25));
$l24 = ($l15 + 1) & 0xFFFFFFFF;
$l2 = (int)((($l24 & 255) !== $l24));
$l20 = $l6 | 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t117 = ($l5 === 0);
if ($t117) { break 33; }
do {
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t118;
$l14 = $l19;
$t119 = !(($l14 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t119) { break 1; }
$t120 = __loadI328U((($l9 + $l19) & 0xFFFFFFFF));
$l23 = $t120;
do {
do {
do {
do {
$t121 = $l16;
if ($t121) { break 1; }
$l15 = $l20;
do {
$t122 = ($l23 === 2);
if ($t122) { break 1; }
$l15 = (int)((($l23 & 254) === 4));
$t123 = (($l15 & $l26) === 1);
if ($t123) { break 3; }
$l15 = ($l15) ? $l25 : $l6;
} while (false);
$t124 = (($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t124) { break 4; }
F48::run(1158896503, 874);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l6;
$t125 = ($l23 > 5);
if ($t125) { break 2; }
$l15 = $l6;
$t126 = ((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 50) === 0);
if ($t126) { break 2; }
$l15 = $l24;
$t127 = ($l2 === 0);
if ($t127) { break 2; }
F45::run(1158896503, 913);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1158896503, 893);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t128 = !(($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t128) { break 4; }
} while (false);
__storeI328((($l11 + $l19) & 0xFFFFFFFF), $l15);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l4 = ($l4 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1158896503, 868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l15 = ($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t129;
$t130 = ($l23 >= $l19);
if ($t130) { break 1; }
do {
$t131 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$l23 = $t131;
$t132 = ($l23 > 5);
if ($t132) { break 1; }
$t133 = ((((1 << ($l23 & 31)) & 0xFFFFFFFF) & 54) === 0);
if ($t133) { break 1; }
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 5;
} while (false);
$l23 = $l15;
$l21 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t134 = ($l5 !== $l21);
if ($t134) { break 1; }
$l21 = $l5;
break 5;
} while (false);
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t135;
$t136 = ($l20 >= $l19);
if ($t136) { break 3; }
do {
$t137 = __loadI328U((($l9 + $l20) & 0xFFFFFFFF));
$l20 = $t137;
$t138 = ($l20 > 5);
if ($t138) { break 1; }
$t139 = ((1 << ($l20 & 31)) & 0xFFFFFFFF) & 54;
if ($t139) { break 5; }
} while (false);
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 1;
}
} while (false);
F48::run(1158896503, 763);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 787);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l7;
do {
do {
$t140 = ($l14 === 0);
if ($t140) { break 1; }
$t141 = __loadI32((($l15 + 4294967292) & 0xFFFFFFFF));
$l23 = $t141;
$t142 = ($l23 >= $l19);
if ($t142) { break 2; }
$t143 = __loadI648U((($l9 + $l23) & 0xFFFFFFFF));
$l22 = $t143;
$l23 = ((($l22 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? (((__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
} while (false);
$l20 = $l8;
do {
$t144 = !(($l21 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t144) { break 1; }
$t145 = __loadI32((($l4 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l20 = $t145;
$t146 = ($l20 >= $l19);
if ($t146) { break 4; }
$t147 = __loadI648U((($l9 + $l20) & 0xFFFFFFFF));
$l22 = $t147;
$l20 = ((($l22 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN))) ? (((__shru64(2207613321472, ($l22 << (3 & 63)))) & 0xFFFFFFFF)) : 0;
} while (false);
$l14 = (\is_int($v64 = $l21 - $l14) ? $v64 : __sub64($l21, $l14));
$l14 = ((($l21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN))) ? 0 : $l14;
$l24 = $l23 & 255;
$l20 = ($l24) ? ((($l24 === ($l20 & 255))) ? $l23 : $l18) : $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t148 = (((int)(($l14 === 0))) === 0);
if ($t148) { break 1; }
$l14 = $l21;
continue 4;
} while (false);
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t149;
$t150 = ($l23 >= $l19);
if ($t150) { break 5; }
__storeI328((($l9 + $l23) & 0xFFFFFFFF), $l20);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(1158896503, 808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 823);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 845);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 699);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 691);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 671);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 675);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 663);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 667);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 638);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 585);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = (\is_int($v64 = $l29 + 1) ? $v64 : __add64($l29, 1));
$l15 = ($l0 + $l24) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t151 = !(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t151) { break 3; }
do {
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t152;
$l21 = $l23;
$t153 = !(($l21 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t153) { break 1; }
$t154 = __loadI328U((($l2 + $l23) & 0xFFFFFFFF));
$t155 = ($t154 !== 9);
if ($t155) { break 4; }
$t156 = !(($l21 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t156) { break 3; }
__storeI328((($l9 + $l23) & 0xFFFFFFFF), $l20);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1158896503, 726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 734);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l32;
continue 1;
}
} while (false);
F48::run(1158896503, 503);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l25 + $l15) & 0xFFFFFFFF), $l24);
__storeI32((($l26 + $l15) & 0xFFFFFFFF), $l0);
$l27 = ($l27 + 4) & 0xFFFFFFFF;
$l14 = $l21;
continue 1;
}
} while (false);
F133::run(($l13 + 72) & 0xFFFFFFFF, $l25);
$t157 = __loadI3216U((($l24 + 2) & 0xFFFFFFFF));
F133::run(($l13 + 48) & 0xFFFFFFFF, $t157);
continue 3;
} while (false);
F48::run(1158896503, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = 12296;
do {
do {
do {
$t158 = $l27;
if ($t158 === 0) { break 3; } elseif ($t158 === 1) { break 1; } else { break 2; }
} while (false);
$l23 = 12297;
break 2;
} while (false);
$l23 = $l26;
$t159 = ($l26 > 65535);
if ($t159) { continue 2; }
} while (false);
$l15 = 1218994;
$l14 = -1;
$l24 = $l23 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : __add64($l14, 2));
$t160 = ((21 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t160) { continue 2; }
if (($addr = $l15) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l20 = $t161;
$l15 = $l23;
$t162 = ($l20 !== $l24);
if ($t162) { continue 1; }
break;
}
if (($addr = $l13 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t163;
$t164 = ($l32 === 0);
if ($t164) { continue 1; }
$l24 = 12296;
do {
do {
do {
$t165 = $l27;
if ($t165 === 0) { break 3; } elseif ($t165 === 1) { break 2; } else { break 1; }
} while (false);
$l24 = $l26;
break 2;
} while (false);
$l24 = 12297;
} while (false);
$l29 = (\is_int($v64 = $l32 + -1) ? $v64 : __add64($l32, -1));
if (($addr = $l13 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = ($l32 & 0xFFFFFFFF);
$l15 = ((($t166 + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
if (($addr = $l13 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t167;
$l14 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t168 = ($l14 === 0);
if ($t168) { continue 3; }
$t169 = !(($l29 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t169) { break 2; }
$l23 = ($l23 + 4294967295) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t170;
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
$t171 = ($l20 !== $l24);
if ($t171) { continue 1; }
break;
}
if (($addr = $l13 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t173 = __loadI32((($t172 + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F133::run(($l13 + 24) & 0xFFFFFFFF, $t173);
F133::run($l13, $l25);
do {
$t174 = !(($l14 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t174) { break 1; }
__storeI64($l13 + 80, $l14);
} while (false);
$t175 = !(($l14 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t175) { continue 2; }
__storeI64($l13 + 56, $l14);
continue 2;
} while (false);
break;
}
F48::run(1158896503, 467);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 353);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t176;
$t177 = ($l23 >= $l19);
if ($t177) { break 1; }
do {
$l23 = ($l9 + $l23) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t178 = \ord($__bloodpdfEngineM[$addr]);
$t179 = (((($t178 + 4294967290) & 0xFFFFFFFF) & 255) > 2);
if ($t179) { break 1; }
__storeI328($l23, 0);
} while (false);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1158896503, 320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$l15 = ($l4 + (((($l21 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t180;
$t181 = ($l23 >= $l19);
if ($t181) { break 1; }
do {
$t182 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$t183 = ($t182 === 7);
if ($t183) { break 1; }
$l14 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
continue 5;
} while (false);
$l23 = $l15;
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t184 = ($l5 !== $l14);
if ($t184) { break 1; }
$l14 = $l5;
break 5;
} while (false);
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t185;
$t186 = ($l20 >= $l19);
if ($t186) { break 3; }
$t187 = __loadI328U((($l9 + $l20) & 0xFFFFFFFF));
$t188 = ($t187 !== 7);
if ($t188) { break 4; }
$l23 = ($l23 + 4) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
F48::run(1158896503, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 249);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t189 = ($l21 === 0);
if ($t189) { break 1; }
$t190 = __loadI32((($l15 + 4294967292) & 0xFFFFFFFF));
$l23 = $t190;
$t191 = ($l23 >= $l19);
if ($t191) { break 3; }
$t192 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$t193 = ($t192 === 4);
if ($t193) { break 2; }
} while (false);
$t194 = !(($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t194) { continue 3; }
$t195 = __loadI32((($l4 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l23 = $t195;
$t196 = ($l23 >= $l19);
if ($t196) { break 4; }
$t197 = __loadI328U((($l9 + $l23) & 0xFFFFFFFF));
$t198 = ($t197 !== 4);
if ($t198) { continue 3; }
} while (false);
$l21 = (\is_int($v64 = $l14 - $l21) ? $v64 : __sub64($l14, $l21));
$l21 = ((($l14 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? 0 : $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t199 = ($l21 === 0);
if ($t199) { continue 3; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t200;
$t201 = ($l23 >= $l19);
if ($t201) { break 5; }
__storeI328((($l9 + $l23) & 0xFFFFFFFF), 4);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(1158896503, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1158896503, 296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l13 + 96) & 0xFFFFFFFF;
}
}
