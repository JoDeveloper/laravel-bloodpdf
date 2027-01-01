<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1752 {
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
$l10 = 0.0;
$l11 = 0.0;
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
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l2 = ($__bloodpdfEngineG0 - 1024) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 <= 64);
if ($t1) { break 1; }
__storeI328($l0, 0);
break 2;
} while (false);
F1746::run($l1);
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t4;
$t5 = (($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
__storeI328($l0, 0);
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
do {
$l7 = ($l1 + 112) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l5) ? $l7 : $t6;
$l5 = ($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t7;
$t8 = ($l9 !== 40);
if ($t8) { break 1; }
__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t9 + 1) & 0xFFFFFFFF;
$t10 = ($l5 === 0);
if ($t10) { break 2; }
__storeI32($l1 + 264, $l5);
F1002::run(($l2 + 888) & 0xFFFFFFFF, $l1);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t11;
$l8 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t12 = ($l8 > $l5);
if ($t12) { break 3; }
__storeI32($l1 + 264, $l8);
do {
if (($addr = $l2 + 888) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$l5 = ($l0 + 8) & 0xFFFFFFFF;
F1746::run($l1);
$l8 = ($l2 + 896) & 0xFFFFFFFF;
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t15;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l4 < -6917529027641081856));
$t18 = !__ltu64($l3, (($l9) ? (((($l4 >> 56) & 255)) & 31) : $t17));
if ($t18) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t20 = __loadI328U((((($l9) ? $l7 : $t19) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t21 = ($t20 !== 41);
if ($t21) { break 1; }
__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
} while (false);
__storeI328($l0, 1);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5, $t22);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 8, $t23);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 16, $t24);
break 11;
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
do {
$t25 = ($l9 + 4294967253) & 0xFFFFFFFF;
if ($t25 === 0) { break 9; } elseif ($t25 === 1) { break 1; } elseif ($t25 === 2) { break 9; } else { break 1; }
} while (false);
$t26 = ((((($l9 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t26) { break 7; }
$l9 = 0;
$l4 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t27) { break 2; }
do {
do {
$t28 = __loadI328U((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t28;
$t29 = (((($l5 + 4294967248) & 0xFFFFFFFF) & 255) > 9);
if ($t29) { break 1; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t30 = ($l4 !== 0);
if ($t30) { break 2; }
F45::run(1971883119, 1274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = (((int)((($l5 & 255) !== 46))) | $l9) & 1;
if ($t31) { break 3; }
$l9 = 1;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t32 = ($l4 === 0);
if ($t32) { break 6; }
} while (false);
__storeI64($l1 + 168, $l4);
continue 1;
}
} while (false);
do {
$t33 = ($l4 !== $l3);
if ($t33) { break 1; }
__storeI328($l0, 0);
break 10;
} while (false);
F67::run(($l2 + 312) & 0xFFFFFFFF, $l7, $l3, $l4);
if (($addr = $l2 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t34;
__storeI64($l2 + 472, $l4);
if (($addr = $l2 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 464, $t35);
if (($addr = $l2 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 456, $t36);
F889::run(($l2 + 296) & 0xFFFFFFFF, ($l2 + 456) & 0xFFFFFFFF);
if (($addr = $l2 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t37;
if (($addr = $l2 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t38;
do {
$t39 = ($l4 < 1);
if ($t39) { break 1; }
F64::run(($l2 + 456) & 0xFFFFFFFF);
} while (false);
do {
$t40 = ($l3 !== 1);
if ($t40) { break 1; }
$l10 = \unpack('e', \pack('q', $l6))[1];
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t41;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t42;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (int)(($l4 < -6917529027641081856));
$l3 = ($l8) ? (((($l4 >> 56) & 255)) & 31) : $t43;
$t44 = !(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t44) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t46 = __loadI328U((((($l8) ? $l7 : $t45) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t47 = ($t46 === 37);
if ($t47) { break 7; }
} while (false);
$l5 = ($l6 & 0xFFFFFFFF);
$l4 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t48) { break 8; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t50 = __loadI328U((((($l8) ? $l7 : $t49) + $l5) & 0xFFFFFFFF));
$t51 = ((((($t50 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t51) { break 8; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t52 = ($l4 === 0);
if ($t52) { break 6; }
__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l0, 0);
break 9;
} while (false);
F45::run(1971883119, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1971883119, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1971883119, 1292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1971883119, 1382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
__storeI64($l1 + 168, $l4);
if (($addr = $l1 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
if (($addr = $l1 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 8, __fdiv(($t55 * $l10), (100.0)));
break 4;
} while (false);
F67::run(($l2 + 272) & 0xFFFFFFFF, $l7, $l6, $l4);
if (($addr = $l2 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t56;
__storeI64($l2 + 352, $l6);
if (($addr = $l2 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 344, $t57);
if (($addr = $l2 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 336, $t58);
F670::run(($l2 + 248) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF);
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t59;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t60;
if (($addr = $l2 + 252) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t61;
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t62;
do {
$t63 = ($l6 < 1);
if ($t63) { break 1; }
F64::run(($l2 + 336) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 436, $l7);
__storeI32($l2 + 432, $l5);
__storeI64($l2 + 448, $l4);
__storeI64($l2 + 440, $l3);
do {
$l7 = (int)(($l4 < -6917529027641081856));
$t64 = ((($l7) ? (((($l4 >> 56) & 255)) & 31) : $l3) !== 1);
if ($t64) { break 1; }
$t65 = __loadI328U((($l7) ? (($l2 + 432) & 0xFFFFFFFF) : $l5));
$t66 = ($t65 !== 37);
if ($t66) { break 1; }
if (($addr = $l1 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$t68 = ($t67 !== 1);
if ($t68) { break 1; }
if (($addr = $l1 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t69;
do {
$t70 = ($l4 < 1);
if ($t70) { break 1; }
F64::run(($l2 + 432) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, __fdiv(($l11 * $l10), (100.0)));
break 4;
} while (false);
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1753::run($l0, $l10, ($l2 + 432) & 0xFFFFFFFF, $t71, $t72, $t73, $t74, $t75, $t76, $t77, $t78, $t79, $t80, $t81);
$t82 = ($l4 < 1);
if ($t82) { break 3; }
F64::run(($l2 + 432) & 0xFFFFFFFF);
break 3;
} while (false);
$l9 = ((($l2 + 536) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l6 = ((($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l3;
$l4 = $l3;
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
do {
do {
$t83 = ($l6 === $l4);
if ($t83) { break 1; }
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = ((((($t84 & 223) + 4294967231) & 0xFFFFFFFF) & 255) <= 25);
if ($t85) { break 2; }
$l6 = $l4;
} while (false);
F67::run(($l2 + 224) & 0xFFFFFFFF, $l7, $l3, $l6);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t86;
__storeI64($l2 + 424, $l3);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 416, $t87);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 408, $t88);
F670::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 408) & 0xFFFFFFFF);
if (($addr = $l2 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t89;
__storeI64($l2 + 848, $l4);
if (($addr = $l2 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 840, $t90);
if (($addr = $l2 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 832, $t91);
do {
$t92 = ($l3 < 1);
if ($t92) { break 1; }
F64::run(($l2 + 408) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t93;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l3 < -6917529027641081856));
$t95 = !__ltu64($l6, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t94));
if ($t95) { break 3; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t97 = ($l5) ? $l7 : $t96;
$l5 = ($l6 & 0xFFFFFFFF);
$t98 = __loadI328U((($t97 + $l5) & 0xFFFFFFFF));
$t99 = ($t98 !== 40);
if ($t99) { break 3; }
$t100 = F63::run(1224552, ($l2 + 832) & 0xFFFFFFFF);
$l12 = $t100;
do {
$t101 = ($l4 < 1);
if ($t101) { break 1; }
F64::run(($l2 + 832) & 0xFFFFFFFF);
} while (false);
do {
$t102 = (($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) > __s32(4294967295));
if ($t102) { break 1; }
__storeI328($l0, 0);
break 21;
} while (false);
do {
do {
$t103 = $l12;
if ($t103) { break 1; }
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t104;
$l6 = (\is_int($v64 = $l4 + 7) ? $v64 : __add64($l4, 7));
$t105 = (($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t105) { break 2; }
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t106;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l3 < -6917529027641081856));
$l3 = ($l5) ? (((($l3 >> 56) & 255)) & 31) : $t107;
if (($addr = $l1 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ((((($l4 & 0xFFFFFFFF)) + (($l5) ? $l7 : $t108)) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l4 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l1 + 168, $l4);
$t109 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t109) { break 2; }
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = ($t110 + 4294967255) & 0xFFFFFFFF;
if ($t111 === 0) { break 3; } elseif ($t111 === 1) { break 1; } elseif ($t111 === 2) { break 1; } elseif ($t111 === 3) { break 3; } else { break 1; }
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
F67::run(($l2 + 40) & 0xFFFFFFFF, $l7, $l6, $l4);
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 960, $t112);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 952, $t113);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 944, $t114);
F704::run(($l2 + 920) & 0xFFFFFFFF, ($l2 + 944) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = ($t115 < 1);
if ($t116) { break 1; }
F64::run(($l2 + 944) & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t117;
if (($addr = $l2 + 920) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t118;
do {
if (($addr = $l2 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t119;
$t120 = ($l4 === 2);
if ($t120) { break 1; }
F344::run($l9, $l4, $l13);
__storeI328($l0, 0);
break 23;
} while (false);
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
$t122 = ($t121 === 0);
if ($t122) { break 19; }
$l5 = ($l9 + 24) & 0xFFFFFFFF;
$l14 = 0;
do {
do {
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t123;
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = __add64(((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t124), -4);
$t125 = ((2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t125) { break 1; }
$l8 = ($l1 + 40) & 0xFFFFFFFF;
do {
do {
do {
$t126 = ($l3 & 0xFFFFFFFF);
if ($t126 === 0) { break 1; } elseif ($t126 === 1) { break 2; } elseif ($t126 === 2) { break 3; } else { break 1; }
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t128 = __loadI32(((($l4 < -6917529027641081856)) ? $l8 : $t127));
$t129 = ($t128 !== 1952867692);
if ($t129) { break 3; }
$l15 = 1;
break 4;
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t131 = F21::run((($l4 < -6917529027641081856)) ? $l8 : $t130, 1051657, 5);
$t132 = $t131;
if ($t132) { break 2; }
$l15 = 1;
$l14 = 1;
break 3;
} while (false);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t134 = F21::run((($l4 < -6917529027641081856)) ? $l8 : $t133, 1055137, 6);
$l14 = (int)(($t134 === 0));
} while (false);
$l15 = 0;
} while (false);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t136 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$l4 = $t136;
$l12 = (int)(($l4 < -6917529027641081856));
$l8 = ($l12) ? $l5 : $t135;
do {
$t137 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
$l4 = ($l12) ? (((($l4 >> 56) & 255)) & 31) : $t137;
$l3 = (\is_int($v64 = $l4 + -5) ? $v64 : __add64($l4, -5));
$t138 = ((1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t138) { break 1; }
do {
do {
$t139 = ($l3 & 0xFFFFFFFF);
if ($t139 === 0) { break 2; } elseif ($t139 === 1) { break 1; } else { break 2; }
} while (false);
$t140 = F21::run($l8, 1053570, 6);
$t141 = $t140;
if ($t141) { break 2; }
$l10 = 0.5;
break 20;
} while (false);
$t142 = F21::run($l8, 1050812, 5);
$t143 = ($t142 === 0);
if ($t143) { break 18; }
} while (false);
do {
$t144 = ($l4 !== (($l15) ? 4 : 3));
if ($t144) { break 1; }
$t145 = F21::run($l8, ($l15) ? 1051826 : 1054172, ($l4 & 0xFFFFFFFF));
$t146 = ($t145 === 0);
if ($t146) { break 18; }
} while (false);
$t147 = ($l4 === 3);
if ($t147) { break 14; }
break 15;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
__storeI64($l1 + 168, $l6);
do {
do {
do {
$t148 = ($l12 > 3);
if ($t148) { break 1; }
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t149;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (int)(($l4 < -6917529027641081856));
$l3 = ($l8) ? (((($l4 >> 56) & 255)) & 31) : $t150;
if (($addr = $l1 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ((($l5 + (($l8) ? $l7 : $t151)) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l4 = $l6;
$l8 = 1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t152 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t152) { break 2; }
$t153 = (($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) < __s32(1));
if ($t153) { break 2; }
do {
do {
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t154 = \ord($__bloodpdfEngineM[$addr]);
$t155 = ($t154 + 4294967256) & 0xFFFFFFFF;
if ($t155 === 0) { break 1; } elseif ($t155 === 1) { break 2; } else { break 3; }
} while (false);
$l16 = ($l8 + 1) & 0xFFFFFFFF;
$t156 = (($l16 >= 0x80000000 ? $l16 - 0x100000000 : $l16) < ($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8));
if ($t156) { break 8; }
$l8 = $l16;
break 2;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t157 = ($l8 === 0);
if ($t157) { break 4; }
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t158 = ($l8 === 0);
if ($t158) { break 1; }
__storeI328($l0, 0);
break 25;
} while (false);
F67::run(($l2 + 104) & 0xFFFFFFFF, $l7, $l6, $l4);
if (($addr = $l2 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t159;
__storeI64($l2 + 400, $l4);
if (($addr = $l2 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 392, $t160);
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 384, $t161);
F65::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 384) & 0xFFFFFFFF);
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t162;
__storeI64($l2 + 824, $l3);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 816, $t163);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 808, $t164);
do {
$t165 = ($l4 < 1);
if ($t165) { break 1; }
F64::run(($l2 + 384) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $t166 + 1) ? $v64 : __add64($t166, 1));
$t167 = ($l4 === 0);
if ($t167) { break 2; }
__storeI64($l1 + 168, $l4);
F886::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 808) & 0xFFFFFFFF);
do {
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 !== 1);
if ($t169) { break 1; }
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t170;
do {
$t171 = ($l3 < 1);
if ($t171) { break 1; }
F64::run(($l2 + 808) & 0xFFFFFFFF);
} while (false);
$l10 = __fdiv(($l10 * (3.141592653589793)), (180.0));
break 16;
} while (false);
do {
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t172 + 1) & 0xFFFFFFFF;
$t173 = $l5;
if ($t173) { break 1; }
F45::run(1971883119, 338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9, $t174);
if (($addr = $l2 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 8, $t175);
if (($addr = $l2 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 16, $t176);
__storeI328($l2 + 624, 0);
__storeI328($l2 + 536, 0);
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t177;
if (($addr = $l1 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t178;
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t179;
if (($addr = $l1 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t180;
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t181;
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t182;
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t183;
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t184;
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t185;
if (($addr = $l1 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t186;
if (($addr = $l1 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t187;
__storeI64($l2 + 704, 0);
__storeF64($l2 + 720, $l25);
__storeF64($l2 + 728, $l24);
__storeF64($l2 + 736, $l23);
__storeF64($l2 + 744, $l22);
__storeF64($l2 + 752, $l21);
__storeF64($l2 + 760, $l20);
__storeF64($l2 + 768, $l19);
__storeF64($l2 + 776, $l18);
__storeF64($l2 + 784, $l17);
__storeF64($l2 + 792, $l11);
__storeF64($l2 + 712, $l10);
if (($addr = $l1 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 680, $t188);
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 672, $t189);
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 696, $t190);
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 688, $t191);
if (($addr = $l1 + 268) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t192 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 804, $t192);
__storeI32($l2 + 800, $l5);
F1002::run(($l2 + 968) & 0xFFFFFFFF, ($l2 + 536) & 0xFFFFFFFF);
F1003::run(($l2 + 536) & 0xFFFFFFFF);
if (($addr = $l2 + 968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t193 = \ord($__bloodpdfEngineM[$addr]);
$t194 = ($t193 === 1);
if ($t194) { break 14; }
__storeI328($l0, 0);
break 24;
} while (false);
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
$t195 = ($l12 !== 7);
if ($t195) { break 1; }
F1746::run($l1);
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t196;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l4 < -6917529027641081856));
$l3 = ($l9) ? (((($l4 >> 56) & 255)) & 31) : $t197;
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t198;
$l5 = ($l6 & 0xFFFFFFFF);
$l4 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t199 = !(($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t199) { break 2; }
do {
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t201 = __loadI328U((((($l9) ? $l7 : $t200) + $l5) & 0xFFFFFFFF));
$l8 = $t201;
$t202 = ((((($l8 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t202) { break 1; }
$t203 = ($l8 !== 45);
if ($t203) { break 3; }
} while (false);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t204 = ($l4 === 0);
if ($t204) { break 14; }
__storeI64($l1 + 168, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F67::run(($l2 + 176) & 0xFFFFFFFF, $l7, $l6, $l4);
if (($addr = $l2 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t205;
__storeI64($l2 + 376, $l4);
if (($addr = $l2 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 368, $t206);
if (($addr = $l2 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 360, $t207);
F670::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
if (($addr = $l2 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t208;
__storeI64($l2 + 528, $l3);
if (($addr = $l2 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 520, $t209);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 512, $t210);
do {
$t211 = ($l4 < 1);
if ($t211) { break 1; }
F64::run(($l2 + 360) & 0xFFFFFFFF);
} while (false);
F1746::run($l1);
$t212 = F63::run(1224576, ($l2 + 512) & 0xFFFFFFFF);
$l5 = $t212;
do {
$t213 = ($l3 < 1);
if ($t213) { break 1; }
F64::run(($l2 + 512) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
do {
$t214 = (($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < __s32(0));
if ($t214) { break 1; }
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t215;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t216;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l3 < -6917529027641081856));
$t218 = !__ltu64($l4, (($l9) ? (((($l3 >> 56) & 255)) & 31) : $t217));
if ($t218) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t220 = __loadI328U((((($l9) ? $l7 : $t219) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l8 = (int)(($t220 === 44));
$l6 = ($l8) ? ((\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1))) : $l6;
$l8 = ($l8) ? $l5 : 0;
} while (false);
__storeI64($l1 + 168, $l6);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t221 + 1) & 0xFFFFFFFF;
$t222 = ($l5 === 0);
if ($t222) { break 11; }
__storeI32($l1 + 264, $l5);
F1002::run(($l2 + 968) & 0xFFFFFFFF, $l1);
do {
if (($addr = $l2 + 968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t223 = \ord($__bloodpdfEngineM[$addr]);
$t224 = ($t223 !== 1);
if ($t224) { break 1; }
if (($addr = $l2 + 992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t225 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t225;
if (($addr = $l2 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t226;
if (($addr = $l2 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t227;
if (($addr = $l2 + 996) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 507, $t228);
if (($addr = $l2 + 993) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 504, $t229);
F1746::run($l1);
$l15 = 1;
$l10 = 0.0;
$l11 = 1.0;
$l12 = 0;
do {
do {
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t230;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t231;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l3 < -6917529027641081856));
$t233 = !__ltu64($l4, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t232));
if ($t233) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t235 = __loadI328U((((($l5) ? $l7 : $t234) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t236 = ($t235 !== 44);
if ($t236) { break 1; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
__storeI64($l1 + 168, $l4);
F1002::run(($l2 + 968) & 0xFFFFFFFF, $l1);
$l12 = 1;
if (($addr = $l2 + 968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t237 = \ord($__bloodpdfEngineM[$addr]);
$t238 = ($t237 !== 1);
if ($t238) { break 2; }
if (($addr = $l2 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t239;
if (($addr = $l2 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t240;
if (($addr = $l2 + 992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t241 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t241;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t242;
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t243 = ($l9 > $l5);
if ($t243) { break 12; }
__storeI32($l1 + 264, $l9);
F1746::run($l1);
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t244;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t245;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l3 < -6917529027641081856));
$t247 = !__ltu64($l6, (($l5) ? (((($l3 >> 56) & 255)) & 31) : $t246));
if ($t247) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t249 = __loadI328U((((($l5) ? $l7 : $t248) + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t250 = ($t249 === 41);
if ($t250) { break 3; }
} while (false);
__storeI328($l0, 0);
break 38;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t251;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t252 = ($l7 <= $l5);
if ($t252) { break 12; }
F45::run(1971883119, 565);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l1 + 168, (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1)));
$t253 = ((($l12 | $l16) & 1) === 0);
if ($t253) { break 9; }
$t254 = ($l15 ^ $l16) & 1;
if ($t254) { break 9; }
do {
if (($addr = $l1 + 268) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t255 = \ord($__bloodpdfEngineM[$addr]);
$t256 = ($t255 === 0);
if ($t256) { break 1; }
F67::run(($l2 + 128) & 0xFFFFFFFF, $l7, $l4, $l6);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t257;
__storeI64($l2 + 496, $l4);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 488, $t258);
if (($addr = $l2 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 480, $t259);
do {
do {
$t260 = F341::run(($l2 + 480) & 0xFFFFFFFF, 1244088);
$t261 = (($t260 & 1) === 0);
if ($t261) { break 1; }
$t262 = ($l4 < 1);
if ($t262) { break 2; }
F64::run(($l2 + 480) & 0xFFFFFFFF);
break 2;
} while (false);
$t263 = F341::run(($l2 + 480) & 0xFFFFFFFF, 1246584);
$l1 = $t263;
do {
$t264 = ($l4 < 1);
if ($t264) { break 1; }
F64::run(($l2 + 480) & 0xFFFFFFFF);
} while (false);
$t265 = (($l1 & 1) === 0);
if ($t265) { break 2; }
} while (false);
__storeI328($l0 + 24, $l16);
__storeF64($l0 + 16, $l18);
__storeF64($l0 + 8, $l17);
__storeI328($l0, 1);
if (($addr = $l2 + 504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 25, $t266);
if (($addr = $l2 + 507) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 28, $t267);
break 37;
} while (false);
do {
$t268 = ($l10 == (0.0));
if ($t268) { break 1; }
$t269 = ($l11 != (0.0));
if ($t269) { break 1; }
$t270 = ($l17 != (0.0));
if ($t270) { break 1; }
__storeI328($l0 + 24, 0);
$t271 = F1754::run($l8, $l18, $l10);
__storeF64($l0 + 16, $t271);
__storeI64($l0 + 8, 0);
__storeI328($l0, 1);
break 37;
} while (false);
do {
$t272 = ($l11 == (0.0));
if ($t272) { break 1; }
$t273 = ($l18 != (0.0));
if ($t273) { break 1; }
$t274 = ($l10 != (0.0));
if ($t274) { break 1; }
__storeI328($l0 + 24, $l16 & 1);
__storeI64($l0 + 16, 0);
$t275 = F1754::run($l8, $l17, $l11);
__storeF64($l0 + 8, $t275);
__storeI328($l0, 1);
break 37;
} while (false);
__storeI328($l0, 0);
break 36;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t276;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t277 = ($l7 <= $l5);
if ($t277) { break 2; }
F45::run(1971883119, 511);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l2 + 1000, 0);
__storeI64($l2 + 1008, 0);
__storeI64($l2 + 1016, 0);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t278 + 1) & 0xFFFFFFFF;
$t279 = ($l5 === 0);
if ($t279) { break 6; }
__storeI32($l1 + 264, $l5);
$l5 = ($l2 + 976) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F1002::run(($l2 + 968) & 0xFFFFFFFF, $l1);
if (($addr = $l2 + 968) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t280 = \ord($__bloodpdfEngineM[$addr]);
$t281 = ($t280 !== 1);
if ($t281) { break 2; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 960, $t282);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 952, $t283);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 944, $t284);
$t285 = F74::run(($l2 + 1000) & 0xFFFFFFFF, 24, 4097357247);
$l8 = $t285;
if (($addr = $l2 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t286);
if (($addr = $l2 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t287);
if (($addr = $l2 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t288);
F1746::run($l1);
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t289;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t290;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (int)(($l3 < -6917529027641081856));
$t292 = !__ltu64($l4, (($l8) ? (((($l3 >> 56) & 255)) & 31) : $t291));
if ($t292) { break 1; }
do {
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t294 = __loadI328U((((($l8) ? $l7 : $t293) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t295 = ($t294 + 4294967255) & 0xFFFFFFFF;
if ($t295 === 0) { break 5; } elseif ($t295 === 1) { break 2; } elseif ($t295 === 2) { break 2; } elseif ($t295 === 3) { break 1; } else { break 2; }
} while (false);
__storeI64($l1 + 168, (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)));
continue 2;
} while (false);
break;
}
$t296 = ($l12 > 13);
if ($t296) { break 3; }
do {
if (($addr = $l2 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t298 = ($t297 === 0);
if ($t298) { break 1; }
$t299 = __loadI6432U($l2 + 1000);
F85::run($t299);
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t300;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t301 = ($l7 > $l5);
if ($t301) { break 8; }
__storeI32($l1 + 264, $l7);
break 22;
} while (false);
do {
if (($addr = $l2 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t303 = ($t302 === 0);
if ($t303) { break 1; }
$t304 = __loadI6432U($l2 + 1000);
F85::run($t304);
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t305;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t306 = ($l7 <= $l5);
if ($t306) { break 20; }
F45::run(2048678623, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l1 + 168, (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1)));
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t307;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t308 = ($l7 > $l5);
if ($t308) { break 4; }
__storeI32($l1 + 264, $l7);
do {
if (($addr = $l2 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t309;
$t310 = ($l4 !== 0);
if ($t310) { break 1; }
if (($addr = $l2 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t312 = ($t311 === 0);
if ($t312) { break 20; }
$t313 = __loadI6432U($l2 + 1000);
F85::run($t313);
break 20;
} while (false);
if (($addr = $l2 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t314;
if (($addr = $l2 + 1000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t315;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t316;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t317;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t318;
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
$t319 = ($l12 + 4294967292) & 0xFFFFFFFF;
if ($t319 === 0) { break 1; } elseif ($t319 === 1) { break 2; } elseif ($t319 === 2) { break 3; } elseif ($t319 === 3) { break 11; } elseif ($t319 === 4) { break 4; } elseif ($t319 === 5) { break 4; } elseif ($t319 === 6) { break 9; } elseif ($t319 === 7) { break 5; } elseif ($t319 === 8) { break 6; } elseif ($t319 === 9) { break 7; } elseif ($t319 === 10) { break 10; } elseif ($t319 === 11) { break 11; } elseif ($t319 === 12) { break 11; } elseif ($t319 === 13) { break 8; } else { break 11; }
} while (false);
do {
$t320 = ($l6 === 0);
if ($t320) { break 1; }
F85::run($l5);
} while (false);
do {
do {
$t321 = ($l4 !== 1);
if ($t321) { break 1; }
$t322 = (($l13 & 0xFFFFFFFF)) & 1;
if ($t322) { break 2; }
} while (false);
__storeI328($l0, 0);
break 45;
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
$t323 = F1755::run($l10);
__storeF64($l0 + 8, $t323);
__storeI328($l0, 1);
break 44;
} while (false);
do {
do {
$t324 = (((($l13 & 0xFFFFFFFF)) & 1) === 0);
if ($t324) { break 1; }
$t325 = ((2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t325) { break 1; }
$t326 = (((int)(($l10 <= (0.0)))) === 0);
if ($t326) { break 2; }
} while (false);
do {
$t327 = ($l6 === 0);
if ($t327) { break 1; }
F85::run($l5);
} while (false);
__storeI328($l0, 0);
break 44;
} while (false);
do {
do {
$t328 = ($l4 !== 2);
if ($t328) { break 1; }
$t329 = __loadI328U((($l5 + 40) & 0xFFFFFFFF));
$l1 = $t329;
$t330 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l11 = $t330;
do {
$t331 = ($l6 === 0);
if ($t331) { break 1; }
F85::run($l5);
} while (false);
$t332 = (($l1 & 1) === 0);
if ($t332) { break 14; }
$t333 = ($l11 <= (0.0));
if ($t333) { break 14; }
$t334 = F1756::run($l10);
$t335 = F1756::run($l11);
$l10 = __fdiv($t334, $t335);
break 2;
} while (false);
do {
$t336 = ($l6 === 0);
if ($t336) { break 1; }
F85::run($l5);
} while (false);
$t337 = F1756::run($l10);
$l10 = $t337;
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l10);
__storeI328($l0, 1);
break 43;
} while (false);
do {
$t338 = ($l6 === 0);
if ($t338) { break 1; }
F85::run($l5);
} while (false);
do {
do {
$t339 = ($l4 !== 1);
if ($t339) { break 1; }
$t340 = ($l11 == (0.0));
if ($t340) { break 2; }
} while (false);
__storeI328($l0, 0);
break 43;
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, \abs($l10));
__storeI328($l0 + 24, (($l13 & 0xFFFFFFFF)) & 1);
break 42;
} while (false);
do {
$t341 = ($l4 === 2);
if ($t341) { break 1; }
do {
$t342 = ($l6 === 0);
if ($t342) { break 1; }
F85::run($l5);
} while (false);
__storeI328($l0, 0);
break 42;
} while (false);
$t343 = __loadI328U((($l5 + 40) & 0xFFFFFFFF));
$l1 = $t343;
$t344 = __loadF64((($l5 + 32) & 0xFFFFFFFF));
$l17 = $t344;
$t345 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l18 = $t345;
do {
$t346 = ($l6 === 0);
if ($t346) { break 1; }
F85::run($l5);
} while (false);
do {
$l5 = ($l13 & 0xFFFFFFFF);
$t347 = (($l5 & 1) === ($l1 & 1));
if ($t347) { break 1; }
__storeI328($l0, 0);
break 42;
} while (false);
do {
$t348 = ($l17 == (0.0));
if ($t348) { break 1; }
$t349 = ($l18 != (0.0));
if ($t349) { break 1; }
$t350 = ($l10 == (0.0));
if ($t350) { break 10; }
} while (false);
do {
$t351 = ($l18 == (0.0));
if ($t351) { break 1; }
$t352 = ($l11 != (0.0));
if ($t352) { break 1; }
$t353 = ($l17 != (0.0));
if ($t353) { break 1; }
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeI328($l0 + 24, $l5 & 1);
$l11 = __fdiv($l10, $l18);
__storeF64($l0 + 8, $l10 - ($l18 * ((($l12 === 8)) ? (\floor($l11)) : (__ftrunc($l11)))));
break 42;
} while (false);
__storeI328($l0, 0);
break 41;
} while (false);
do {
$t354 = ($l6 === 0);
if ($t354) { break 1; }
F85::run($l5);
} while (false);
do {
do {
$t355 = ($l4 !== 1);
if ($t355) { break 1; }
$t356 = (((($l13 & 0xFFFFFFFF)) & 1) === 0);
if ($t356) { break 1; }
$t357 = ($l10 >= (0.0));
if ($t357) { break 2; }
} while (false);
__storeI328($l0, 0);
break 41;
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, sqrt($l10));
break 40;
} while (false);
do {
$t358 = ($l6 === 0);
if ($t358) { break 1; }
F85::run($l5);
} while (false);
do {
$t359 = ($l4 !== 1);
if ($t359) { break 1; }
$t360 = ($l11 != (0.0));
if ($t360) { break 1; }
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, (($l10 > (0.0))) ? (1.0) : ((($l10 < (0.0))) ? (-1.0) : (0.0)));
break 40;
} while (false);
__storeI328($l0, 0);
break 39;
} while (false);
$l7 = (($l13 & 0xFFFFFFFF)) & 1;
$l1 = $l5;
$l10 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t361 = ($l4 === 0);
if ($t361) { break 2; }
$t362 = __loadI328U((($l1 + 16) & 0xFFFFFFFF));
$t363 = ($l7 !== $t362);
if ($t363) { break 3; }
$t364 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$t365 = ($t364 != (0.0));
if ($t365) { break 3; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t366;
$l10 = $l10 + ($l11 * $l11);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t367 = ($l6 === 0);
if ($t367) { break 1; }
F85::run($l5);
} while (false);
__storeI328($l0 + 24, $l7);
__storeI64($l0 + 16, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, sqrt($l10));
break 39;
} while (false);
do {
$t368 = ($l6 === 0);
if ($t368) { break 1; }
F85::run($l5);
} while (false);
__storeI328($l0, 0);
break 38;
} while (false);
$t369 = (($l4 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t369) { break 23; }
$t370 = __loadI64((($l5 + 64) & 0xFFFFFFFF));
$l4 = $t370;
$t371 = __loadF64((($l5 + 56) & 0xFFFFFFFF));
$l18 = $t371;
$t372 = __loadF64((($l5 + 48) & 0xFFFFFFFF));
$l19 = $t372;
$t373 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$l3 = $t373;
$t374 = __loadF64((($l5 + 32) & 0xFFFFFFFF));
$l20 = $t374;
$t375 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l21 = $t375;
do {
$t376 = ($l6 === 0);
if ($t376) { break 1; }
F85::run($l5);
} while (false);
if (($addr = $l1 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t377;
$l22 = $l10 + ((__fdiv($l11, (100.0))) * $l17);
do {
$l23 = $l21 + ((__fdiv($l20, (100.0))) * $l17);
$l17 = $l19 + ((__fdiv($l18, (100.0))) * $l17);
$t378 = (((int)(($l23 > $l17))) === 0);
if ($t378) { break 1; }
__storeI328($l0, 1);
$l1 = (int)(($l22 > $l17));
__storeI64($l0 + 24, ($l1) ? $l13 : $l4);
__storeF64($l0 + 16, ($l1) ? $l11 : $l18);
__storeF64($l0 + 8, ($l1) ? $l10 : $l19);
break 38;
} while (false);
__storeI328($l0, 1);
do {
$t379 = (((int)(($l23 < $l22))) === 0);
if ($t379) { break 1; }
__storeI64($l0 + 24, $l13);
__storeF64($l0 + 16, $l11);
__storeF64($l0 + 8, $l10);
break 38;
} while (false);
__storeI64($l0 + 24, $l3);
__storeF64($l0 + 16, $l20);
__storeF64($l0 + 8, $l21);
break 37;
} while (false);
$t380 = ($l4 !== 2);
if ($t380) { break 24; }
$t381 = (($l13 & 0xFFFFFFFF)) & 1;
if ($t381) { break 23; }
break 24;
} while (false);
do {
$t382 = ($l6 === 0);
if ($t382) { break 1; }
F85::run($l5);
} while (false);
__storeI64($l0 + 24, $l13);
__storeF64($l0 + 16, $l11);
__storeF64($l0 + 8, $l10);
__storeI328($l0, 1);
break 35;
} while (false);
if (($addr = $l1 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t383;
$l17 = $l10 + ((__fdiv($l11, (100.0))) * $l18);
$l7 = (int)(($l12 === 15));
$l8 = (int)(($l12 !== 16));
$l3 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = $l11;
$l20 = $l10;
$l19 = $l17;
$l1 = ($l5 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t384 = ($l4 === $l3);
if ($t384) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t385;
$t386 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l11 = $t386;
$l17 = $l10 + ($l18 * (__fdiv($l11, (100.0))));
$t387 = ($l7 === 0);
if ($t387) { break 2; }
$t388 = (((int)(($l17 < $l19))) === 0);
if ($t388) { break 3; }
break 5;
} while (false);
do {
$t389 = ($l6 === 0);
if ($t389) { break 1; }
F85::run($l5);
} while (false);
__storeI64($l0 + 24, $l13);
__storeF64($l0 + 16, $l21);
__storeF64($l0 + 8, $l20);
__storeI328($l0, 1);
break 39;
} while (false);
$t390 = $l8;
if ($t390) { break 1; }
$t391 = ($l17 > $l19);
if ($t391) { break 3; }
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t392;
continue 1;
}
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 264, $l7);
break 33;
} while (false);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 8, 0);
__storeI328($l0, 1);
$l10 = __fdiv($l11, $l17);
__storeF64($l0 + 16, $l11 - ($l17 * ((($l12 === 8)) ? (\floor($l10)) : (__ftrunc($l10)))));
break 32;
} while (false);
__storeI328($l0, 0);
break 31;
} while (false);
F45::run(2048678623, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2048678623, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2048678623, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, 0);
break 27;
} while (false);
F45::run(1971883119, 582);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, 0);
__storeI32($l1 + 264, $l7);
break 25;
} while (false);
F45::run(1971883119, 500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1971883119, 440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1971883119, 312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1971883119, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1109764972, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
__storeI64($l1 + 168, $l6);
$t393 = F63::run(1224504, ($l2 + 832) & 0xFFFFFFFF);
$l8 = $t393;
do {
$t394 = ($l4 < 1);
if ($t394) { break 1; }
F64::run(($l2 + 832) & 0xFFFFFFFF);
} while (false);
$l10 = 33554428.0;
$l7 = 1;
$l5 = 1;
do {
do {
do {
do {
do {
do {
do {
$t395 = $l8;
if ($t395 === 0) { break 1; } elseif ($t395 === 1) { break 7; } elseif ($t395 === 2) { break 3; } elseif ($t395 === 3) { break 4; } else { break 2; }
} while (false);
if (($addr = $l1 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t396 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t396;
if (($addr = $l1 + 268) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t397 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t397;
$t398 = $l8;
if ($t398) { break 5; }
$t399 = $l5 & 255;
if ($t399) { break 5; }
} while (false);
$l7 = 0;
break 5;
} while (false);
$l10 = 3.141592653589793;
break 2;
} while (false);
$l10 = 2.718281828459045;
} while (false);
$l5 = 1;
break 2;
} while (false);
if (($addr = $l1 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t400;
$l10 = ($l8) ? (($l5 & 255) ? $l10 : (0.0)) : $l10;
$l5 = 0;
} while (false);
__storeI328($l0 + 24, $l5);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l10);
__storeI328($l0, $l7);
break 17;
} while (false);
__storeI32($l1 + 264, $l7);
} while (false);
__storeI328($l0, 0);
break 15;
} while (false);
do {
$t401 = ($l6 === 0);
if ($t401) { break 1; }
F85::run($l5);
} while (false);
__storeI328($l0, 0);
break 14;
} while (false);
$t402 = __loadI328U((($l5 + 40) & 0xFFFFFFFF));
$t403 = $t402;
if ($t403) { break 2; }
} while (false);
do {
$t404 = ($l6 === 0);
if ($t404) { break 1; }
F85::run($l5);
} while (false);
__storeI328($l0, 0);
break 12;
} while (false);
$t405 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l11 = $t405;
do {
$t406 = ($l6 === 0);
if ($t406) { break 1; }
F85::run($l5);
} while (false);
do {
do {
$t407 = F1659::run($l10, $l11);
$l11 = $t407;
$l10 = \abs($l11);
$t408 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l10))[1]));
if ($t408) { break 1; }
$t409 = ($l10 != (INF));
if ($t409) { break 2; }
} while (false);
__storeI328($l0, 0);
break 12;
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l11);
__storeI328($l0, 1);
break 11;
} while (false);
do {
if (($addr = $l2 + 992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t410 = \ord($__bloodpdfEngineM[$addr]);
$t411 = (($t410 & 1) === 0);
if ($t411) { break 1; }
if (($addr = $l2 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t412;
break 2;
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
do {
do {
do {
do {
$t413 = ($l12 + 4294967295) & 0xFFFFFFFF;
if ($t413 === 0) { break 1; } elseif ($t413 === 1) { break 2; } else { break 3; }
} while (false);
$t414 = F219::run($l10);
$l10 = $t414;
break 3;
} while (false);
$t415 = F218::run($l10);
$l10 = $t415;
break 2;
} while (false);
$t416 = F1757::run($l10);
$l10 = $t416;
} while (false);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l10);
__storeI328($l0, 1);
break 9;
} while (false);
$t417 = F21::run($l8, 1059339, 3);
$t418 = ($t417 === 0);
if ($t418) { break 2; }
} while (false);
do {
$t419 = ($l4 !== (($l15) ? 5 : 6));
if ($t419) { break 1; }
$t420 = F21::run($l8, ($l15) ? 1051657 : 1055137, ($l4 & 0xFFFFFFFF));
$t421 = ($t420 === 0);
if ($t421) { break 2; }
} while (false);
$l8 = 0;
do {
$t422 = F887::run($l5, 1246584);
$t423 = (($t422 & 1) === 0);
if ($t423) { break 1; }
do {
$l3 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$t424 = (($l4 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t424) { break 1; }
F67::run(($l2 + 16) & 0xFFFFFFFF, $l5, 0, $l3);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t425;
__storeI64($l2 + 1016, $l4);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1008, $t426);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 1000, $t427);
F889::run($l2, ($l2 + 1000) & 0xFFFFFFFF);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t428;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t429;
do {
$t430 = ($l4 < 1);
if ($t430) { break 1; }
F64::run(($l2 + 1000) & 0xFFFFFFFF);
} while (false);
$t431 = ($l3 !== 1);
if ($t431) { break 2; }
$l10 = __fdiv((\unpack('e', \pack('q', $l6))[1]), (100.0));
break 5;
} while (false);
F45::run(1092094820, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break 5;
} while (false);
$l10 = 1.0;
break 2;
} while (false);
$l10 = 0.0;
} while (false);
$l26 = ($l1 + 8) & 0xFFFFFFFF;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t432;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t433;
$l12 = ($l6 & 0xFFFFFFFF);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($l5) ? $l9 : $t434;
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t435;
if (($addr = $l1 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ((((((($l4 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF) + $t436) & 0xFFFFFFFF) + 4294967232) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t437 = ($l4 === 0);
if ($t437) { break 2; }
do {
do {
$t438 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l3 = $t438;
$t439 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l8 = (int)(($l3 < -6917529027641081856));
$t440 = ((($l8) ? (((($l3 >> 56) & 255)) & 31) : $t439) !== $l6);
if ($t440) { break 1; }
$t441 = ($l6 === 0);
if ($t441) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t443 = F21::run(($l8) ? $l5 : $t442, $l16, $l12);
$t444 = ($t443 === 0);
if ($t444) { break 2; }
} while (false);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l5 = ($l5 + 4294967232) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
do {
$t445 = ($l15 === 0);
if ($t445) { break 1; }
$t446 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$t447 = __loadF64((($l5 + 40) & 0xFFFFFFFF));
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t446 + ($l10 * $t447)) - $t448;
break 2;
} while (false);
$t449 = __loadF64((($l5 + 32) & 0xFFFFFFFF));
$t450 = __loadF64((($l5 + 48) & 0xFFFFFFFF));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t449 + ($l10 * $t450)) - $t451;
} while (false);
do {
$t452 = ($l14 === 0);
if ($t452) { break 1; }
$t453 = __loadF64((($l26 + (($l15) ? 16 : 24)) & 0xFFFFFFFF));
$l10 = $t453 - $l10;
} while (false);
$t454 = __loadF64((($l5 + 32) & 0xFFFFFFFF));
$l11 = $t454;
$t455 = __loadI32((($l5 + 56) & 0xFFFFFFFF));
$l12 = $t455;
$l8 = 1;
break 2;
} while (false);
$l8 = 0;
} while (false);
F344::run($l9, 2, $l13);
__storeI328($l2 + 968, 0);
do {
do {
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t456;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t457;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$t459 = !__ltu64($l3, (($l5) ? (((($l4 >> 56) & 255)) & 31) : $t458));
if ($t459) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t461 = __loadI328U((((($l5) ? $l7 : $t460) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t462 = ($t461 !== 44);
if ($t462) { break 1; }
__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t463 + 1) & 0xFFFFFFFF;
$t464 = ($l5 === 0);
if ($t464) { break 2; }
__storeI32($l1 + 264, $l5);
F1002::run(($l2 + 968) & 0xFFFFFFFF, $l1);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t465;
$l9 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t466 = ($l9 > $l5);
if ($t466) { break 3; }
__storeI32($l1 + 264, $l9);
} while (false);
F1746::run($l1);
do {
do {
if (($addr = $l1 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t467;
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t468;
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t470 = !__ltu64($l3, ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t469));
if ($t470) { break 1; }
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t472 = __loadI328U(((((($l4 < -6917529027641081856)) ? $l7 : $t471) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t473 = ($t472 === 41);
if ($t473) { break 2; }
} while (false);
__storeI328($l0, 0);
break 5;
} while (false);
__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
do {
$t474 = ($l8 === 0);
if ($t474) { break 1; }
__storeF64($l1 + 104, $l11);
__storeI32($l1 + 96, $l12);
__storeI328($l1 + 88, 1);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l10);
__storeI328($l0, 1);
break 5;
} while (false);
if (($addr = $l2 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t475);
if (($addr = $l2 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t476);
if (($addr = $l2 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t477);
if (($addr = $l2 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t478);
break 4;
} while (false);
F45::run(1109764972, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1109764972, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l1 + 168, (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1)));
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t479 + 1) & 0xFFFFFFFF;
$t480 = ($l5 === 0);
if ($t480) { break 1; }
__storeI32($l1 + 264, $l5);
F1752::run(($l2 + 856) & 0xFFFFFFFF, $l1);
if (($addr = $l1 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t481;
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t482 = ($l7 > $l5);
if ($t482) { break 2; }
__storeI32($l1 + 264, $l7);
do {
$t483 = ($l9 !== 43);
if ($t483) { break 1; }
if (($addr = $l2 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t484);
if (($addr = $l2 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t485);
if (($addr = $l2 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t486);
if (($addr = $l2 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t487);
break 4;
} while (false);
do {
if (($addr = $l2 + 856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t488 = \ord($__bloodpdfEngineM[$addr]);
$t489 = ($t488 !== 1);
if ($t489) { break 1; }
__storeI328($l0, 1);
if (($addr = $l2 + 880) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t490 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 24, $t490 & 1);
if (($addr = $l2 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, -$t491);
if (($addr = $l2 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 8, -$t492);
break 4;
} while (false);
__storeI328($l0, 0);
break 3;
} while (false);
F45::run(1971883119, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1971883119, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1024) & 0xFFFFFFFF;
}
}
