<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2480 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l4 > 15);
if ($t0) { break 1; }
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = ($l6 === 0);
if ($t2) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t4;
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI328U((((($t6 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t8 = (($t7 & 28) === 4);
if ($t8) { break 1; }
do {
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t10;
$t11 = !(($l7 ^ \PHP_INT_MIN) < ($t9 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t12 + ((($l7 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = ((($l3 - $t13) - $t14) - $t15) - $t16;
$t17 = (((int)(($l8 > (0.0)))) === 0);
if ($t17) { break 2; }
if (($addr = $l2 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t18;
do {
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 !== 0);
if ($t20) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l6);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l9);
F474::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2110436227);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t21;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t22;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t23);
__storeI64($l2 + 40, $l10);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l9);
} while (false);
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l10 = 0;
$l12 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l9 + (__mul32((($l10 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l13 = \abs($l12);
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l6 === $l10);
if ($t24) { break 2; }
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI32((($l4 + 84) & 0xFFFFFFFF));
$l7 = $t26;
$t27 = !(($l7 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t28 + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l7 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = (($t29 & 6) === 2);
if ($t30) { break 1; }
if (($addr = $l7 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$t32 = $t31;
if ($t32) { break 1; }
do {
$t33 = (((int)(($l13 > (0.001)))) === 0);
if ($t33) { break 1; }
F112::run($l0, $l4, 0.0, $l12);
} while (false);
do {
$t34 = __loadI328U((($l7 + 1488) & 0xFFFFFFFF));
$l14 = $t34;
$t35 = ($l14 === 2);
if ($t35) { break 1; }
$t36 = ($l14 !== 3);
if ($t36) { break 2; }
$t37 = __loadF64((($l7 + 1480) & 0xFFFFFFFF));
$t38 = ($t37 == (0.0));
if ($t38) { break 2; }
} while (false);
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t40 = __loadI32((($l4 + 88) & 0xFFFFFFFF));
$l14 = $t40;
$t41 = !(($l14 ^ \PHP_INT_MIN) < ($t39 ^ \PHP_INT_MIN));
if ($t41) { break 5; }
do {
if (($addr = $l0 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t42 + ((($l14 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t43;
if (($addr = $l14 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t44;
if (($addr = $l14 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t45;
if (($addr = $l14 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t46;
$l19 = (($l15 + $l16) + $l17) + $l18;
$t47 = __loadI328U((($l7 + 3037) & 0xFFFFFFFF));
$t48 = F252::run(($l7 + 1472) & 0xFFFFFFFF, $l8);
$t49 = F1188::run($t47, $t48, $l15, $l16, $l17, $l18);
$t50 = F1113::run($l7, $t49, $l8, $l15, $l16, $l17, $l18);
$l15 = $l19 + $t50;
$t51 = __loadF64((($l4 + 24) & 0xFFFFFFFF));
$l16 = $t51;
$t52 = (((int)(($l15 > ($l16 + (0.01))))) === 0);
if ($t52) { break 1; }
F1518::run($l0, $l1, $l4, $l15);
break 9;
} while (false);
$t53 = (((int)(($l15 < ($l16 + (-0.01))))) === 0);
if ($t53) { break 1; }
if (($addr = $l7 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = $t54;
if ($t55) { break 2; }
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeF64($l4 + 24, $l15);
if (($addr = $l4 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t56;
$t57 = ($l7 === 4294967295);
if ($t57) { break 5; }
if (($addr = $l0 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t58;
$t59 = !(($l7 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t59) { break 5; }
if (($addr = $l0 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t60;
$l21 = (($l7 * 696) & 0xFFFFFFFF);
$l7 = ($l14 + $l21) & 0xFFFFFFFF;
$t61 = __loadI328U((($l7 + 112) & 0xFFFFFFFF));
$t62 = ($t61 !== 1);
if ($t62) { break 5; }
$l22 = ($l7 + 136) & 0xFFFFFFFF;
$l23 = ($l7 + 128) & 0xFFFFFFFF;
$l7 = ($l7 + 120) & 0xFFFFFFFF;
do {
do {
$l17 = $l15 - $l19;
$t63 = (((int)(($l17 >= (0.0)))) === 0);
if ($t63) { break 1; }
$t64 = ($l17 != (0.0));
if ($t64) { break 2; }
} while (false);
$l17 = 0.0;
} while (false);
if (($addr = $l22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t65;
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t66;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t67;
if (($addr = $l0 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t69 = ($t68 === 0);
if ($t69) { break 3; }
break 4;
} while (false);
$t70 = (((int)(($l12 > (0.0)))) === 0);
if ($t70) { break 7; }
do {
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t71;
$l15 = $l12 + $l16;
$t72 = ($l3 < $l15);
if ($t72) { break 1; }
$t73 = ($l15 != $l15);
if ($t73) { break 1; }
do {
$t74 = ($l3 == $l15);
if ($t74) { break 1; }
$l3 = $l15;
break 2;
} while (false);
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
$t75 = (((int)(($l3 > $l16))) === 0);
if ($t75) { break 7; }
__storeF64($l2 + 24, $l3);
F961::run($l0, $l1, $l2);
break 7;
} while (false);
F48::run(1055218113, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l20);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l14);
F148::run(($l5 + 8) & 0xFFFFFFFF, $l20, $l20, 2110436227);
if (($addr = $l5 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t76;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t77;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 3096, $t78);
__storeI64($l0 + 3088, $l20);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l14);
} while (false);
$l7 = ($l14 + $l21) & 0xFFFFFFFF;
__storeF64((($l7 + 144) & 0xFFFFFFFF), $l17);
__storeF64((($l7 + 136) & 0xFFFFFFFF), $l19);
__storeF64((($l7 + 128) & 0xFFFFFFFF), $l13);
__storeF64((($l7 + 120) & 0xFFFFFFFF), $l18);
__storeI328((($l7 + 112) & 0xFFFFFFFF), 1);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
F2480::run($l0, $l1, $l4, $l15, $l11);
$l12 = $l12 + ($l15 - $l16);
continue 1;
}
} while (false);
F48::run(1055218113, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
