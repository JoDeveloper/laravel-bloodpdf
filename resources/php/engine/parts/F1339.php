<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1339 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l8 = (\is_int($v64 = $l4 - $l3) ? $v64 : __sub64($l4, $l3));
$t1 = ((255 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
F1539::run(($l5 + 152) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
do {
do {
if (($addr = $l5 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
if (($addr = $l5 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
break 2;
} while (false);
if (($addr = $l5 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
if (($addr = $l5 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t8;
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$l6 = ((($l10 >> 56) & 255)) & 31;
break 2;
} while (false);
$l6 = ((($l10 >> 56) & 255)) & 31;
$t10 = ($l4 !== ((($l10 < -6917529027641081856)) ? $l6 : $l11));
if ($t10) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
__storeI64($l5 + 96, $l4);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 88, $t12);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t13);
do {
$t14 = ($l4 > 0);
if ($t14) { break 1; }
$t15 = ($l4 !== -5764607523034234880);
if ($t15) { break 3; }
} while (false);
F73::run(($l5 + 80) & 0xFFFFFFFF);
break 2;
} while (false);
$l12 = (int)(($l10 < -6917529027641081856));
$l6 = ($l12) ? $l6 : $l11;
$t16 = (($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t16) { break 2; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($l12) ? $l2 : $t17;
$l12 = ($l13 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t18 = __loadI328S($l12);
$t19 = (($t18 >= 0x80000000 ? $t18 - 0x100000000 : $t18) <= __s32(4294967231));
if ($t19) { break 3; }
do {
$t20 = ($l4 === $l6);
if ($t20) { break 1; }
$t21 = __loadI328S((($l13 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = (($t21 >= 0x80000000 ? $t21 - 0x100000000 : $t21) <= __s32(4294967231));
if ($t22) { break 5; }
} while (false);
F642::run(($l5 + 24) & 0xFFFFFFFF, $l12, $l8, 2488860541);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 96, $t23);
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 88, $t24);
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 80, $t25);
} while (false);
if (($addr = $l5 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t26;
F1540::run(($l5 + 128) & 0xFFFFFFFF, $l1, ($l5 + 80) & 0xFFFFFFFF, 1, 1, 0);
do {
$t27 = ($l4 < 1);
if ($t27) { break 1; }
F64::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t28;
$t29 = (($l4 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN));
if ($t29) { break 1; }
do {
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t31 = (((int)(($t30 === 0))) === 0);
if ($t31) { break 1; }
$l6 = 0;
$l7 = 0;
break 9;
} while (false);
$t32 = __loadI6432U($l5 + 128);
F85::run($t32);
$l7 = 0;
$l6 = 0;
break 8;
} while (false);
if (($addr = $l5 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1341::run(($l5 + 104) & 0xFFFFFFFF, $l1, (($l4 === 0)) ? 1298688 : $t33, $l4);
if (($addr = $l5 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t34;
if (($addr = $l5 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t35;
do {
if (($addr = $l1 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t36;
$t37 = ($l6 !== 0);
if ($t37) { break 1; }
$t38 = F267::run(49152, 4, 2488860541);
$l12 = ($t38 & 0xFFFFFFFF);
do {
if (($addr = $l1 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$t41 = __loadI6432U($l1 + 1472);
F85::run($t41);
} while (false);
__storeI64($l1 + 1488, 49152);
__storeI64($l1 + 1480, 49152);
__storeI32($l1 + 1476, 0);
__storeI32($l1 + 1472, $l12);
$t42 = F267::run(16384, 4, 2488860541);
$l12 = ($t42 & 0xFFFFFFFF);
do {
if (($addr = $l1 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t44 = ($t43 === 0);
if ($t44) { break 1; }
$t45 = __loadI6432U($l1 + 1496);
F85::run($t45);
} while (false);
__storeI64($l1 + 1512, 16384);
__storeI64($l1 + 1504, 16384);
__storeI32($l1 + 1500, 0);
__storeI32($l1 + 1496, $l12);
$t46 = F267::run(16384, 4, 2488860541);
$l12 = ($t46 & 0xFFFFFFFF);
do {
if (($addr = $l1 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = __loadI6432U($l1 + 1520);
F85::run($t49);
} while (false);
__storeI64($l1 + 1536, 16384);
__storeI64($l1 + 1528, 16384);
__storeI32($l1 + 1524, 0);
__storeI32($l1 + 1520, $l12);
break 6;
} while (false);
if (($addr = $l1 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t50;
do {
if (($addr = $l1 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t51;
$t52 = __ltu64(120000, ((\is_int($v64 = $l4 + $l17) ? $v64 : __add64($l4, $l17))));
if ($t52) { break 1; }
$t53 = __ltu64(((\is_int($v64 = $l16 + $l8) ? $v64 : __add64($l16, $l8))), 393217);
if ($t53) { break 6; }
} while (false);
do {
$t54 = ($l16 === 0);
if ($t54) { break 1; }
__storeI64($l1 + 1552, 0);
} while (false);
do {
$t55 = ($l17 === 0);
if ($t55) { break 1; }
__storeI64($l1 + 1576, 0);
} while (false);
if (($addr = $l1 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t56;
if (($addr = $l1 + 1472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t57;
$l4 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l4 === 49152);
if ($t58) { break 6; }
$t59 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t59) { break 5; }
do {
$t60 = ($l16 !== 0);
if ($t60) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l6);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l13);
F527::run(($l5 + 184) & 0xFFFFFFFF, $l6, $l6, 2488860541);
if (($addr = $l5 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t61;
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t62;
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t63;
__storeI64($l1 + 1488, $l16);
__storeI64($l1 + 1480, $l6);
__storeI32($l1 + 1476, 0);
__storeI32($l1 + 1472, $l13);
} while (false);
__storeI32((($l13 + $l12) & 0xFFFFFFFF), 0);
$l4 = (\is_int($v64 = $l4 + 3) ? $v64 : __add64($l4, 3));
$l12 = ($l12 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1244430270, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (int)(($l10 < -6917529027641081856));
$l4 = ($l12) ? (((($l10 >> 56) & 255)) & 31) : $l11;
$l6 = (\is_int($v64 = $l4 - $l3) ? $v64 : __sub64($l4, $l3));
$l6 = ((($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? 0 : $l6;
$l13 = ($l1 + 1544) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ((($l12) ? $l2 : $t64) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 1552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t65;
$l4 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t66 = ($l4 === 0);
if ($t66) { break 2; }
$t67 = ($l6 === 0);
if ($t67) { break 5; }
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t68;
$t69 = F74::run($l13, 1, 2488860541);
__storeI328($t69, $l2);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l13 = ($l1 + 1568) & 0xFFFFFFFF;
if (($addr = $l1 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t70;
if (($addr = $l5 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t71;
$l4 = $l16;
if (($addr = $l5 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t72;
$l12 = $l19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t73 = ($l4 === 0);
if ($t73) { break 2; }
if (($addr = $l12 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l5 + 72, $t74);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 64, $t75);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 56, $t76);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l5 + 48, $t77);
$t78 = F74::run($l13, 28, 2488860541);
$l2 = $t78;
if (($addr = $l5 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l2 + 24, $t79);
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t80);
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t81);
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t82);
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
$l12 = ($l12 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F20::run($l5, $l7, 0, 3, 0);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t84 = (((int)(($t83 === 0))) === 0);
if ($t84) { break 4; }
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t85;
if (($addr = $l1 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t86;
$t87 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t87) { break 5; }
if (($addr = $l1 + 1472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t88;
do {
if (($addr = $l1 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t90 = ($t89 !== 0);
if ($t90) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l6);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l12);
F527::run(($l5 + 184) & 0xFFFFFFFF, $l6, $l6, 2488860541);
if (($addr = $l5 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t91;
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t92;
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1488, $t93);
__storeI64($l1 + 1480, $l6);
__storeI32($l1 + 1476, 0);
__storeI32($l1 + 1472, $l12);
} while (false);
__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l10 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
$t94 = !(($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t94) { break 6; }
__storeI32((($l12 + (((($l10 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), (($l18 << (8 & 31)) & 0xFFFFFFFF) | (($l8 & 0xFFFFFFFF)));
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : __add64($l4, 2));
do {
if (($addr = $l5 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t96 = ($t95 === 0);
if ($t96) { break 1; }
F85::run($l19);
} while (false);
$t97 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t97) { break 7; }
__storeI32((($l12 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ((($l16 & 0xFFFFFFFF)) & 255) | (((($l3 & 0xFFFFFFFF)) << (8 & 31)) & 0xFFFFFFFF));
if (($addr = $l1 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t98;
$t99 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t99) { break 8; }
$l20 = __f32($l15);
if (($addr = $l1 + 1496) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t100;
do {
if (($addr = $l1 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = ($t101 !== 0);
if ($t102) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l4);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l12);
F1336::run(($l5 + 184) & 0xFFFFFFFF, $l4, $l4, 2488860541);
if (($addr = $l5 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t103;
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t104;
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1512, $t105);
__storeI64($l1 + 1504, $l4);
__storeI32($l1 + 1500, 0);
__storeI32($l1 + 1496, $l12);
} while (false);
$l2 = ($l7 & 0xFFFFFFFF);
__storeF32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
if (($addr = $l1 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t106;
$t107 = !(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t107) { break 9; }
$l20 = __f32($l14);
if (($addr = $l1 + 1520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t108;
do {
if (($addr = $l1 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t110 = ($t109 !== 0);
if ($t110) { break 1; }
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, $l4);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, $l12);
F1336::run(($l5 + 184) & 0xFFFFFFFF, $l4, $l4, 2488860541);
if (($addr = $l5 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t111;
if (($addr = $l5 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t112;
if (($addr = $l5 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1536, $t113);
__storeI64($l1 + 1528, $l4);
__storeI32($l1 + 1524, 0);
__storeI32($l1 + 1520, $l12);
} while (false);
__storeF32((($l12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l20);
} while (false);
$l6 = 1;
} while (false);
__storeI64($l0, $l6);
__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l5 + 208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1244430270, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1244430270, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1244430270, 217);
throw new \RuntimeException('wasm trap: unreachable');
}
}
