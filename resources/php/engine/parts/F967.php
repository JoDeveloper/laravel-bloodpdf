<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F967 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = __loadI64((($l0 + 240) & 0xFFFFFFFF));
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
if (($addr = $l0 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$l8 = -1;
do {
if (($addr = $l0 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t6 = !__ltu64(($l1 & 65535), $t5);
if ($t6) { break 1; }
if (($addr = $l0 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t8 = __loadI64((($t7 + ((($l1 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t8;
$t9 = ($l8 === 0);
if ($t9) { break 3; }
} while (false);
$l9 = (($l6 === 0)) ? 1298688 : $l5;
$l10 = ($l7 + 20) & 0xFFFFFFFF;
$l11 = $l1 & 65535;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = !(($l12 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t10) { break 4; }
do {
$l0 = __mul32((($l12 & 0xFFFFFFFF)), 36);
$l14 = ($l7 + $l0) & 0xFFFFFFFF;
if (($addr = $l14 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l15 = $t11;
$t12 = (((__shru64($l8, $l15)) & 0xFFFFFFFF)) & 1;
if ($t12) { break 1; }
$l14 = ($l14 + 20) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = ($l4 !== $l12);
if ($t13) { break 1; }
$l12 = $l4;
continue 4;
} while (false);
if (($addr = $l14) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 !== $l15);
if ($t15) { continue 3; }
$l14 = ($l14 + 36) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l14 + 32) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t17 = ($l11 < $t16);
if ($t17) { break 1; }
if (($addr = $l14 + 34) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t19 = ($l11 > $t18);
if ($t19) { break 1; }
$t20 = __loadI6432U($l14 + 16);
$l16 = $t20;
do {
do {
do {
do {
do {
if (($addr = $l14 + 22) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t22 = ($t21 + 4294967295) & 0xFFFFFFFF;
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { break 2; } else { break 6; }
} while (false);
$t23 = __loadI6432U($l14 + 4);
$t24 = F277::run($l9, $l6, $t23, $l16, $l1);
$l17 = $t24;
$t25 = (($l17 & 255) !== 1);
if ($t25) { break 5; }
$l17 = (($l17 >> 32) & 4294967295);
$t26 = __loadI6416U($l14 + 24);
$t27 = !(($l17 ^ \PHP_INT_MIN) < ($t26 ^ \PHP_INT_MIN));
if ($t27) { break 5; }
$t28 = __loadI6432U($l14);
$l18 = $t28;
$t29 = F256::run($l9, $l6, __add64((__add64($l18, ($l17 << (1 & 63)))), 10));
$l18 = __add64($l18, ($t29 & 65535));
$l17 = (\is_int($v64 = $l18 + 2) ? $v64 : __add64($l18, 2));
$t30 = (($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t30) { break 5; }
$t31 = (($l6 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t31) { break 5; }
$t32 = F256::run($l5, $l6, $l18);
$l19 = $t32;
$t33 = __loadI6416U($l14 + 28);
$l20 = $t33;
$l18 = $l19 & 65535;
$l21 = __add64(((\is_int($v64 = $l20 * $l18) ? $v64 : __mul64($l20, $l18))), $l17);
$t34 = (($l16 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t34) { break 5; }
$t35 = (($l6 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t35) { break 5; }
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = !(($l16 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t36) { break 6; }
$l22 = __add64((__shru64(((\is_int($v64 = $l18 - $l16) ? $v64 : __sub64($l18, $l16))), 1)), $l16);
F20::run(($l3 + 16) & 0xFFFFFFFF, $l22, 0, $l20, 0);
do {
do {
do {
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = (((int)(($t37 === 0))) === 0);
if ($t38) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = (\is_int($v64 = $l17 + $t39) ? $v64 : __add64($l17, $t39));
$t40 = (($l21 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t40) { break 2; }
do {
$l19 = $l2 & 65535;
$t41 = F256::run($l9, $l6, $l21);
$l23 = $t41 & 65535;
$t42 = ($l19 >= $l23);
if ($t42) { break 1; }
$l18 = $l22;
continue 5;
} while (false);
$t43 = ($l19 > $l23);
if ($t43) { break 3; }
$l16 = (\is_int($v64 = $l21 + 2) ? $v64 : __add64($l21, 2));
$t44 = !(($l16 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t44) { break 6; }
F45::run(2081852927, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2081852927, 207);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2081852927, 203);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$t45 = ($l16 !== 0);
if ($t45) { continue 1; }
break;
}
F45::run(2081852927, 228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = __loadI6432U($l14 + 4);
$t47 = F277::run($l9, $l6, $t46, $l16, $l1);
$t48 = (($t47 & 255) === 0);
if ($t48) { break 4; }
$t49 = __loadI6432U($l14 + 8);
$t50 = F968::run($l9, $l6, $t49, $l16, $l1);
$l19 = $t50;
$t51 = __loadI6432U($l14 + 12);
$t52 = F968::run($l9, $l6, $t51, $l16, $l2);
$l23 = $t52;
do {
if (($addr = $l14 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t54 = (($l19 & 65535) >= $t53);
if ($t54) { break 1; }
if (($addr = $l14 + 26) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l24 = $t55;
$t56 = (($l23 & 65535) >= $l24);
if ($t56) { break 1; }
$t57 = __loadI6432U($l14);
$t58 = __loadI6416U($l14 + 28);
$t59 = __loadI6416U($l14 + 30);
$l18 = __add64((__add64($t57, (__mul64((__add64((__mul64($l24, ($l19 & 65535))), ($l23 & 65535))), $t58)))), $t59);
$l17 = (\is_int($v64 = $l18 + 18) ? $v64 : __add64($l18, 18));
$t60 = (($l16 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t60) { break 1; }
$t61 = (($l6 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t61) { break 1; }
$t62 = F261::run($l5, $l6, (\is_int($v64 = $l18 + 16) ? $v64 : __add64($l18, 16)));
$l14 = __s16_32($t62 & 65535);
$l19 = ($l13 + $l14) & 0xFFFFFFFF;
$t63 = (((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < __s32(0)))) === ((int)((($l19 >= 0x80000000 ? $l19 - 0x100000000 : $l19) < ($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13)))));
if ($t63) { break 3; }
F45::run(2081852927, 340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = $l13;
break 2;
} while (false);
$t64 = __loadI6416U($l14 + 30);
$l17 = (\is_int($v64 = $l16 + $t64) ? $v64 : __add64($l16, $t64));
$t65 = (($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t65) { break 2; }
$t66 = F261::run($l9, $l6, $l17);
$l14 = __s16_32($t66 & 65535);
$l19 = ($l13 + $l14) & 0xFFFFFFFF;
$t67 = (((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < __s32(0)))) === ((int)((($l19 >= 0x80000000 ? $l19 - 0x100000000 : $l19) < ($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13)))));
if ($t67) { break 1; }
F45::run(2081852927, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ($l10 + $l0) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t68 = ($l4 !== $l12);
if ($t68) { break 1; }
$l12 = $l4;
break 2;
} while (false);
if (($addr = $l14) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t70 = ($t69 === $l15);
if ($t70) { break 2; }
} while (false);
$l13 = $l19;
continue 5;
} while (false);
$l14 = ($l14 + 36) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
F45::run(2081852927, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
continue 1;
}
} while (false);
$t71 = __loadI64((($l0 + 216) & 0xFFFFFFFF));
$l22 = $t71;
$t72 = ($l22 === 0);
if ($t72) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t74;
$l14 = (($l16 === 0)) ? 1298688 : $t73;
$l15 = (($l1 << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535);
if (($addr = $l0 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t75;
$l0 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t76 = ($l12 === $l22);
if ($t76) { break 1; }
$l21 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l7 = ($l11 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t77 = __loadI6416U($l7 + 4);
$l8 = $t77;
$t78 = __loadI6432U($l7);
$l6 = $t78;
do {
if (($addr = $l7 + 6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t79 = \ord($__bloodpdfEngineM[$addr]);
$t80 = ($t79 !== 1);
if ($t80) { break 1; }
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = !(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t81) { break 6; }
$l18 = __add64((__shru64(((\is_int($v64 = $l8 - $l4) ? $v64 : __sub64($l8, $l4))), 1)), $l4);
F20::run($l3, $l18, 0, 6, 0);
do {
do {
do {
do {
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = (((int)(($t82 === 0))) === 0);
if ($t83) { break 1; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (\is_int($v64 = $l6 + $t84) ? $v64 : __add64($l6, $t84));
$t85 = (($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t85) { break 2; }
$t86 = F256::run($l14, $l16, $l12);
$l7 = $t86;
$l17 = (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2));
$t87 = (($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t87) { break 3; }
do {
$t88 = F256::run($l14, $l16, $l17);
$l7 = (($l7 << (16 & 31)) & 0xFFFFFFFF) | ($t88 & 65535);
$t89 = ($l15 >= $l7);
if ($t89) { break 1; }
$l8 = $l18;
continue 6;
} while (false);
$t90 = ($l15 > $l7);
if ($t90) { break 4; }
$l4 = (\is_int($v64 = $l12 + 4) ? $v64 : __add64($l12, 4));
$t91 = !(($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t91) { break 9; }
F45::run(1116377085, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1116377085, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1116377085, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1116377085, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = (\is_int($v64 = $l18 + 1) ? $v64 : __add64($l18, 1));
continue 1;
}
} while (false);
$l4 = 0;
break 2;
} while (false);
$l13 = __s16_32($l0 & 65535);
break 6;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = __add64($l6, ((\is_int($v64 = $l4 * 6) ? $v64 : __mul64($l4, 6))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l17;
$t92 = ($l8 === $l4);
if ($t92) { break 4; }
$l17 = (\is_int($v64 = $l12 + 6) ? $v64 : __add64($l12, 6));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t93 = F256::run($l14, $l16, $l12);
$t94 = F256::run($l14, $l16, (\is_int($v64 = $l12 + 2) ? $v64 : __add64($l12, 2)));
$t95 = (((($t93 << (16 & 31)) & 0xFFFFFFFF) | ($t94 & 65535)) !== $l15);
if ($t95) { continue 1; }
break;
}
$t96 = F261::run($l14, $l16, (\is_int($v64 = $l12 + 4) ? $v64 : __add64($l12, 4)));
$l7 = $t96;
$l0 = ($l7 & 65535) ? $l7 : $l0;
continue 1;
}
} while (false);
$t97 = F261::run($l14, $l16, $l4);
$l7 = $t97;
$l0 = ($l7 & 65535) ? $l7 : $l0;
} while (false);
$l12 = $l21;
continue 1;
}
} while (false);
$l13 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l13;
}
}
