<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F939 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 3272) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l10 !== $l2);
if ($t0) { break 1; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l10 !== $l4);
if ($t1) { break 1; }
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l10 === $l6);
if ($t2) { break 2; }
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t3;
$l13 = ($l12 & 0xFFFFFFFF);
$l14 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l5 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l0 + 3272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t4;
$l13 = ((($l16 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l10 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l10 === 0);
if ($t5) { break 2; }
do {
do {
$t6 = __loadI64((($l13 + 16) & 0xFFFFFFFF));
$l17 = $t6;
$t7 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t7;
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t8;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = (int)(($l17 < -6917529027641081856));
$t10 = ($l19 !== (($l20) ? (((($l17 >> 56) & 255)) & 31) : $t9));
if ($t10) { break 1; }
$t11 = ($l19 === 0);
if ($t11) { break 2; }
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t14 = F21::run(($l18) ? $l13 : $t12, ($l20) ? $l15 : $t13, ($l19 & 0xFFFFFFFF));
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l13 = ($l13 + 4294967264) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l15 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t16;
do {
if (($addr = $l0 + 3288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t17 !== 0);
if ($t18) { break 1; }
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, $l12);
__storeI32($l8 + 4, 0);
__storeI32($l8, $l16);
F1400::run($l8, $l12, $l12, 4001820393);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t19;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t20;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3288, $t21);
__storeI64($l0 + 3280, $l10);
__storeI32($l0 + 3276, 0);
__storeI32($l0 + 3272, $l16);
} while (false);
__storeI32((((($l16 + (($l14 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l13);
$l10 = $l11;
continue 2;
} while (false);
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t22;
__storeI64($l8 + 16, $l10);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t23);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t24);
do {
do {
$t25 = ($l10 > 0);
if ($t25) { break 1; }
$t26 = ($l10 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F73::run($l8);
} while (false);
__storeI32($l8 + 28, $l7);
if (($addr = $l15 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 24, $t27);
F1723::run($l9, $l8);
$l10 = $l11;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t28;
$l13 = ($l12 & 0xFFFFFFFF);
$l14 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l3 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l0 + 3272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t29;
$l13 = ((($l16 + (($l13 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$l10 = $l12;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l10 === 0);
if ($t30) { break 2; }
do {
do {
$t31 = __loadI64((($l13 + 16) & 0xFFFFFFFF));
$l17 = $t31;
$t32 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t32;
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t33;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = (int)(($l17 < -6917529027641081856));
$t35 = ($l19 !== (($l20) ? (((($l17 >> 56) & 255)) & 31) : $t34));
if ($t35) { break 1; }
$t36 = ($l19 === 0);
if ($t36) { break 2; }
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t39 = F21::run(($l18) ? $l13 : $t37, ($l20) ? $l15 : $t38, ($l19 & 0xFFFFFFFF));
$t40 = ($t39 === 0);
if ($t40) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l13 = ($l13 + 4294967264) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l15 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t41;
$t42 = __loadI32((($l13 + 24) & 0xFFFFFFFF));
$l13 = $t42;
$t43 = (int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < __s32(0)));
$l15 = ($l13 + $l15) & 0xFFFFFFFF;
$t44 = ($t43 !== ((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < ($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13)))));
if ($t44) { break 2; }
do {
if (($addr = $l0 + 3288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 !== 0);
if ($t46) { break 1; }
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, $l12);
__storeI32($l8 + 4, 0);
__storeI32($l8, $l16);
F1400::run($l8, $l12, $l12, 4001820393);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t47;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t48;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3288, $t49);
__storeI64($l0 + 3280, $l10);
__storeI32($l0 + 3276, 0);
__storeI32($l0 + 3272, $l16);
} while (false);
__storeI32((((($l16 + (($l14 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l15);
$l10 = $l11;
continue 3;
} while (false);
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t50;
__storeI64($l8 + 16, $l10);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t51);
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t52);
do {
do {
$t53 = ($l10 > 0);
if ($t53) { break 1; }
$t54 = ($l10 !== -5764607523034234880);
if ($t54) { break 2; }
} while (false);
F73::run($l8);
} while (false);
__storeI32($l8 + 28, $l7);
if (($addr = $l15 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 24, $t55);
F1723::run($l9, $l8);
$l10 = $l11;
continue 2;
} while (false);
break;
}
F45::run(2000910196, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l0 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t56;
$l15 = ($l12 & 0xFFFFFFFF);
$l13 = ($l15 << (5 & 31)) & 0xFFFFFFFF;
$l14 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l20 = ($l1 + (((($l10 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l0 + 3272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t57;
$l10 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l10 === 0);
if ($t58) { break 2; }
$l15 = ($l16 + $l13) & 0xFFFFFFFF;
$t59 = __loadI32((($l15 + 4294967292) & 0xFFFFFFFF));
$l18 = $t59;
$t60 = ($l18 < $l7);
if ($t60) { break 2; }
do {
do {
$t61 = ($l18 !== $l7);
if ($t61) { break 1; }
$t62 = __loadI64((($l15 + 4294967280) & 0xFFFFFFFF));
$l17 = $t62;
$t63 = __loadI64((($l15 + 4294967272) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$l19 = ($l18) ? (((($l17 >> 56) & 255)) & 31) : $t63;
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t64;
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = (int)(($l17 < -6917529027641081856));
$t66 = ($l19 !== (($l21) ? (((($l17 >> 56) & 255)) & 31) : $t65));
if ($t66) { break 1; }
$t67 = ($l19 === 0);
if ($t67) { break 2; }
$l15 = ($l15 + 4294967264) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t70 = F21::run(($l18) ? $l15 : $t68, ($l21) ? $l20 : $t69, ($l19 & 0xFFFFFFFF));
$t71 = ($t70 === 0);
if ($t71) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : __add64($l10, -1));
$l13 = ($l13 + 4294967264) & 0xFFFFFFFF;
$l14 = ($l14 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l20 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t72;
do {
if (($addr = $l0 + 3288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t74 = ($t73 !== 0);
if ($t74) { break 1; }
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, $l12);
__storeI32($l8 + 4, 0);
__storeI32($l8, $l16);
F1400::run($l8, $l12, $l12, 4001820393);
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t75;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t76;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3288, $t77);
__storeI64($l0 + 3280, $l10);
__storeI32($l0 + 3276, 0);
__storeI32($l0 + 3272, $l16);
} while (false);
__storeI32((((($l16 + (($l14 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), $l13);
$l10 = $l11;
continue 2;
} while (false);
if (($addr = $l20 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t78;
__storeI64($l8 + 16, $l10);
if (($addr = $l20 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t79);
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8, $t80);
do {
do {
$t81 = ($l10 > 0);
if ($t81) { break 1; }
$t82 = ($l10 !== -5764607523034234880);
if ($t82) { break 2; }
} while (false);
F73::run($l8);
} while (false);
__storeI32($l8 + 28, $l7);
if (($addr = $l20 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 24, $t83);
F1723::run($l9, $l8);
$l10 = $l11;
continue 1;
}
}
}
