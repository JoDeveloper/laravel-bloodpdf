<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F827 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$t5 = !(($l6 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$l5 = ($l7 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7 + $t8;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t9 + $t10;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
$l11 = $l9 + $l10;
if (($addr = $l0 + 1560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t12 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t13 = __loadI328U((($l12 + 3058) & 0xFFFFFFFF));
$l6 = $t13;
do {
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t14;
$t15 = ($l13 === 0);
if ($t15) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t16;
$t17 = (($l6 & 255) === 1);
if ($t17) { break 5; }
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t18;
$t19 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t19) { break 4; }
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t21 = __loadF64((($l7 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = ($t20 - $t21) - $l11;
$t22 = (((int)(($l14 > (0.01)))) === 0);
if ($t22) { break 5; }
do {
do {
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$l15 = $l13;
break 2;
} while (false);
__storeI64($l3 + 88, 0);
__storeI64($l3 + 80, $l13);
__storeI32($l3 + 76, 0);
__storeI32($l3 + 72, $l2);
F474::run(($l3 + 72) & 0xFFFFFFFF, $l13, $l13, 3358143105);
if (($addr = $l3 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t25;
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t26;
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 48, $t27);
__storeI64($l1 + 40, $l15);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, $l2);
} while (false);
$l7 = ($l0 + 2616) & 0xFFFFFFFF;
$l6 = ($l0 + 1896) & 0xFFFFFFFF;
$l14 = -$l14;
$l5 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l13 === 0);
if ($t28) { break 2; }
F556::run($l5, 0.0, $l14, $l6, $l7);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = __loadI6416U($l1 + 100);
$l13 = $t29;
$t30 = __loadI6432U($l1 + 96);
$l4 = $t30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l13 === 0);
if ($t31) { break 2; }
F627::run($l6, $l4, 0.0, $l14);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
if (($addr = $l0 + 2272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t32;
if (($addr = $l0 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t33;
break 6;
} while (false);
do {
do {
$t34 = __loadI6416U($l1 + 100);
$l13 = $t34;
$t35 = ($l13 === 0);
if ($t35) { break 1; }
$l5 = ($l0 + 1896) & 0xFFFFFFFF;
$t36 = __loadI6432U($l1 + 96);
$l4 = $t36;
F1158::run(($l3 + 40) & 0xFFFFFFFF, $l5, $l4);
if (($addr = $l3 + 70) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F141::run(($l3 + 20) & 0xFFFFFFFF, $l5, $t37);
$t38 = __loadF32($l3 + 20);
$l16 = $t38;
if (($addr = $l3 + 28) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l0 = $t39;
$t40 = F1174::run($l2, $l0, $l12);
$l10 = $t40;
$t41 = (($l6 & 255) === 1);
if ($t41) { break 2; }
$l17 = $l16;
$t42 = F116::run($l2, $l0, $l17);
$l14 = $t42;
$t43 = F117::run($l2, $l0, $l17);
$l17 = -$t43;
$l6 = 0;
do {
$t44 = ($l0 < 14);
if ($t44) { break 1; }
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(__ltu64(((($l0 + 4294967282) & 0xFFFFFFFF)), $t45));
} while (false);
F140::run($l3, $l6, $l10, $l14, $l17);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t46 - (($l11 + $l14) + $t47);
$t48 = (((int)(($l14 > (0.01)))) === 0);
if ($t48) { break 2; }
$l14 = -$l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l13 === 0);
if ($t49) { break 3; }
F627::run($l5, $l4, 0.0, $l14);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : __add64($l4, 1));
continue 1;
}
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t50;
$l14 = $l9 + $l8;
$t51 = ($l11 < $l14);
if ($t51) { break 1; }
$t52 = ($l14 != $l14);
if ($t52) { break 1; }
do {
$t53 = ($l11 == $l14);
if ($t53) { break 1; }
$l11 = $l14;
break 2;
} while (false);
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
__storeF64($l1 + 24, $l11);
break 7;
} while (false);
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t54;
$l14 = $l8 + ($l9 + $l10);
$t55 = ($l11 < $l14);
if ($t55) { break 1; }
$t56 = ($l14 != $l14);
if ($t56) { break 1; }
do {
$t57 = ($l11 == $l14);
if ($t57) { break 1; }
$l11 = $l14;
break 2;
} while (false);
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
__storeF64($l1 + 24, $l11);
break 6;
} while (false);
F48::run(1679071552, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1679071552, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1679071552, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l13;
} while (false);
$l2 = ($l2 + 88) & 0xFFFFFFFF;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ($l2 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l15 === $l13);
if ($t58) { break 2; }
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t59;
$t60 = !(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t60) { break 5; }
do {
do {
$t61 = __loadF64((((($l7 + ((($l6 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l14 = $t61;
$t62 = (((int)(($l14 >= (0.0)))) === 0);
if ($t62) { break 1; }
$t63 = ($l14 != (0.0));
if ($t63) { break 2; }
} while (false);
$l14 = 0.0;
} while (false);
$l6 = ($l5 + 4294967232) & 0xFFFFFFFF;
$l0 = ($l5 + 4294967216) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l5 = ($l5 + 104) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $l14 + ($t64 + $t65);
$t66 = ($l11 > $l14);
if ($t66) { continue 1; }
$t67 = ($l14 != $l14);
if ($t67) { continue 1; }
break;
}
$l11 = (($l11 == $l14)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1]) : $l14;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t68;
$l14 = $l8 + ($l11 - $l10);
$t69 = ($l9 < $l14);
if ($t69) { break 1; }
$t70 = ($l14 != $l14);
if ($t70) { break 1; }
do {
$t71 = ($l9 == $l14);
if ($t71) { break 1; }
$l9 = $l14;
break 2;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
__storeF64($l1 + 24, $l9);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1679071552, 121);
throw new \RuntimeException('wasm trap: unreachable');
}
}
