<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1647 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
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
$l7 = ($__bloodpdfEngineG0 - 7728) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l0 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
$t1 = ($l8 === 0);
if ($t1) { break 1; }
if (($addr = $l0 + 4592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2;
if (($addr = $l0 + 2856) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
do {
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = (((int)(($t4 === 0))) === 0);
if ($t5) { break 1; }
__storeI64($l7 + 4048, 0);
__storeI64($l7 + 4040, $l8);
__storeI32($l7 + 4036, 0);
__storeI32($l7 + 4032, $l10);
F749::run(($l7 + 4032) & 0xFFFFFFFF, $l8, $l8, 3408609177);
if (($addr = $l7 + 4032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
if (($addr = $l7 + 4040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
if (($addr = $l7 + 4048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2872, $t8);
__storeI64($l0 + 2864, $l8);
__storeI32($l0 + 2860, 0);
__storeI32($l0 + 2856, $l10);
} while (false);
$l11 = (int)(($l9 > (0.0)));
__storeI64($l7 + 7704, 0);
__storeI64($l7 + 7712, 0);
__storeI64($l7 + 7720, 0);
$l12 = ($l0 + 1304) & 0xFFFFFFFF;
$l13 = ($l0 + 2144) & 0xFFFFFFFF;
$l14 = ($l0 + 1896) & 0xFFFFFFFF;
$l15 = ($l0 + 2616) & 0xFFFFFFFF;
F750::run(($l7 + 4032) & 0xFFFFFFFF, $l10, $l12, $l13, $l14, $l15, $l6, 0);
$l16 = 4294967295;
do {
if (($addr = $l7 + 5656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t9;
$t10 = !(($l1 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
if (($addr = $l7 + 5648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI32((((($t11 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l16 = $t12;
} while (false);
$l3 = ($l11) ? $l9 : $l3;
$l18 = ($l7 + 7184) & 0xFFFFFFFF;
$l19 = ($l7 + 7056) & 0xFFFFFFFF;
$l20 = ($l7 + 6032) & 0xFFFFFFFF;
$l21 = ($l7 + 7112) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l16;
$t13 = ($l1 === 4294967295);
if ($t13) { break 2; }
$l8 = $l1;
do {
$t14 = ($l1 < $l2);
if ($t14) { break 1; }
$t15 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t15) { break 5; }
if (($addr = $l7 + 5648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t17 = __loadI328U((((($t16 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
$l16 = 0;
do {
if (($addr = $l7 + 5456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = !(($l8 ^ \PHP_INT_MIN) < ($t19 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
if (($addr = $l7 + 5448) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = __loadI32((($t21 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t22;
} while (false);
if (($addr = $l7 + 4296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = !(($l16 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN));
if ($t24) { break 6; }
if (($addr = $l7 + 4288) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t25 + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = ($t26 === 20);
if ($t27) { break 1; }
do {
do {
do {
if (($addr = $l11 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = ($t28 + 4294967294) & 0xFFFFFFFF;
if ($t29 === 0) { break 1; } elseif ($t29 === 1) { break 3; } else { break 2; }
} while (false);
F1112::run(($l7 + 3824) & 0xFFFFFFFF, ($l7 + 4032) & 0xFFFFFFFF, $l5, $l1, $l19, 1244976, 1298688, 0, 0, 0, 0.0, 0.0, 0.0, 0.0);
if (($addr = $l7 + 3927) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l7 + 3927, $t30 | 16);
F113::run(($l7 + 7704) & 0xFFFFFFFF, ($l7 + 3824) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t31 = __loadI64((($l11 + 2592) & 0xFFFFFFFF));
$l17 = $t31;
$t32 = __loadI64((($l11 + 2584) & 0xFFFFFFFF));
$t33 = (((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t32) === 0);
if ($t33) { break 1; }
$t34 = F1358::run(($l7 + 4032) & 0xFFFFFFFF, $l5, $l1, $l16, 1244976);
$l11 = $t34;
F632::run(($l7 + 3720) & 0xFFFFFFFF, 0, $l16);
$t35 = F147::run(($l7 + 3720) & 0xFFFFFFFF, $l21);
$l17 = $t35;
if (($addr = $l7 + 7120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t36;
$t37 = !(($l17 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t37) { break 9; }
if (($addr = $l7 + 7112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t38;
do {
if (($addr = $l7 + 7128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
__storeI64($l7 + 64, 0);
__storeI64($l7 + 56, $l22);
__storeI32($l7 + 52, 0);
__storeI32($l7 + 48, $l16);
F148::run(($l7 + 48) & 0xFFFFFFFF, $l22, $l22, 709401675);
__storeI32($l7 + 7116, 0);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 7128, $t41);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 7120, $t42);
if (($addr = $l7 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t43;
__storeI32($l7 + 7112, $l16);
} while (false);
__storeI32((((($l16 + (__mul32((($l17 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF), $l11);
F113::run(($l7 + 7704) & 0xFFFFFFFF, ($l7 + 3720) & 0xFFFFFFFF);
break 3;
} while (false);
if (($addr = $l7 + 7712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t44;
F753::run(($l7 + 4032) & 0xFFFFFFFF, $l5, $l1, $l3, $l4, 1244976, 0, 0.0, ($l7 + 7704) & 0xFFFFFFFF);
if (($addr = $l7 + 7712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t45;
$l22 = ((($l22 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))) ? $l17 : $l22;
$l16 = __mul32((($l17 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l22 === $l17);
if ($t46) { break 3; }
if (($addr = $l7 + 7712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t48 = !(($l17 ^ \PHP_INT_MIN) < ($t47 ^ \PHP_INT_MIN));
if ($t48) { break 10; }
if (($addr = $l7 + 7704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t50 = __loadI32((((($t49 + $l16) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
F110::run(($l7 + 48) & 0xFFFFFFFF, $t50, $l20);
if (($addr = $l7 + 7712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = !(($l17 ^ \PHP_INT_MIN) < ($t51 ^ \PHP_INT_MIN));
if ($t52) { break 11; }
do {
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 7704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t54 + $l16) & 0xFFFFFFFF;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t53 - $t55;
$t56 = (((int)(((\abs($l9)) > (0.0001)))) === 0);
if ($t56) { break 1; }
F112::run(($l7 + 4032) & 0xFFFFFFFF, $l11, $l9, 0.0);
} while (false);
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$l16 = ($l16 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1112::run(($l7 + 3928) & 0xFFFFFFFF, ($l7 + 4032) & 0xFFFFFFFF, $l5, $l1, $l19, 1244976, 1298688, 0, 0, 0, 0.0, 0.0, 0.0, 0.0);
F113::run($l18, ($l7 + 3928) & 0xFFFFFFFF);
} while (false);
$l16 = 4294967295;
if (($addr = $l7 + 5656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t57;
$t58 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t58) { continue 1; }
if (($addr = $l7 + 5648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t60 = __loadI32((((($t59 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l16 = $t60;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 48) & 0xFFFFFFFF, ($l7 + 4032) & 0xFFFFFFFF, 3672);
F754::run(($l7 + 48) & 0xFFFFFFFF, $l10, $l12, $l13, $l14, $l15, $l6, $l5);
if (($addr = $l7 + 7704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 24, $t61);
if (($addr = $l7 + 7712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 32, $t62);
if (($addr = $l7 + 7720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 40, $t63);
break 7;
} while (false);
__storeI64($l7 + 40, 0);
__storeI64($l7 + 32, 0);
__storeI64($l7 + 24, 0);
break 6;
} while (false);
F48::run(354700837, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(354700837, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(354700837, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(354700837, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(354700837, 168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t65;
$l1 = (($l8 === 0)) ? 1298688 : $t64;
$t66 = F1139::run($l0, $l5, $l1, $l8);
__storeI328($l7 + 15, 0);
if (($addr = $l0 + 4712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 16, $t67);
if (($addr = $l0 + 4560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 4584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1648::run($l0, ($l7 + 24) & 0xFFFFFFFF, $t68 + $t69, ($l7 + 16) & 0xFFFFFFFF, ($l7 + 15) & 0xFFFFFFFF, $l5, $l1, $l8);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 4712, $t70);
$__bloodpdfEngineG0 = ($l7 + 7728) & 0xFFFFFFFF;
}
}
