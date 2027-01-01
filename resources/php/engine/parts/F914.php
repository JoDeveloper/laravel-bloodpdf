<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F914 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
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
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 1.0E-6;
do {
$t0 = ($l1 < (1.0E-6));
if ($t0) { break 1; }
$t1 = ($l1 != $l1);
if ($t1) { break 1; }
$l3 = $l1;
$t2 = ($l1 != (1.0E-6));
if ($t2) { break 1; }
$l3 = 1.0E-6;
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l7;
$l9 = $l5;
$t4 = ($l9 === $l4);
if ($t4) { break 2; }
$l10 = 1;
do {
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t5;
$l12 = __mul32((($l9 & 0xFFFFFFFF)), 40);
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
if (($addr = $l13 + 38) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$t7 = $t6;
if ($t7) { break 1; }
if (($addr = $l13 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l10 = ((int)(($t8 !== 0))) | $l6;
} while (false);
$l5 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l6 = $l10;
$l7 = $l8;
if (($addr = $l13 + 37) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { continue 1; }
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = __fdiv($t11, $l3);
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t12;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t13;
$t14 = ($l15 !== 0);
if ($t14) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t15;
__storeI64($l2 + 264, 0);
__storeI64($l2 + 256, $l15);
__storeI32($l2 + 252, 0);
__storeI32($l2 + 248, $l11);
F1671::run(($l2 + 248) & 0xFFFFFFFF, $l15, $l15, 2212467323);
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t16;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t17;
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t18;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
$l1 = $l14 + $l1;
__storeI64((((($l11 + $l12) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), 0);
do {
$t19 = ($l9 === 0);
if ($t19) { break 1; }
do {
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = !(($l8 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
$t22 = __loadF64((($l11 + (__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF));
$l14 = $t22;
$t23 = ($l1 > $l14);
if ($t23) { break 3; }
$t24 = ($l14 != $l14);
if ($t24) { break 3; }
$t25 = ($l1 == $l14);
if ($t25) { break 2; }
$l1 = $l14;
break 3;
} while (false);
F48::run(1106233661, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
do {
$t26 = ($l15 !== 0);
if ($t26) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
__storeI64($l2 + 264, 0);
__storeI64($l2 + 256, $l15);
__storeI32($l2 + 252, 0);
__storeI32($l2 + 248, $l11);
F1671::run(($l2 + 248) & 0xFFFFFFFF, $l15, $l15, 2212467323);
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t28;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t29;
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t30;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
__storeF64((($l11 + $l12) & 0xFFFFFFFF), $l1);
$l6 = $l10;
$l7 = $l9;
$t31 = !__ltu64(((\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1))), $l9);
if ($t31) { continue 1; }
$l12 = __mul32((($l8 & 0xFFFFFFFF)), 40);
$t32 = __loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l7 = (\is_int($v64 = $l9 - $l8) ? $v64 : __sub64($l9, $l8));
$l14 = __fdiv(($l1 - $t32), (__u64tof($l7)));
$l13 = ($l12 + 77) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t33;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t34 = ($l7 !== $l8);
if ($t34) { break 1; }
$l6 = $l10;
$l7 = $l9;
continue 3;
} while (false);
$t35 = __loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l1 = ($l14 * (__u64tof($l8))) + $t35;
do {
$t36 = ($l15 !== 0);
if ($t36) { break 1; }
__storeI64($l2 + 264, 0);
__storeI64($l2 + 256, $l16);
__storeI32($l2 + 252, 0);
__storeI32($l2 + 248, $l11);
F1671::run(($l2 + 248) & 0xFFFFFFFF, $l16, $l16, 2212467323);
if (($addr = $l2 + 248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t37;
if (($addr = $l2 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t38;
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t39;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l16);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
$l6 = ($l11 + $l13) & 0xFFFFFFFF;
__storeI328($l6, 0);
__storeF64((($l6 + 4294967259) & 0xFFFFFFFF), $l1);
$l13 = ($l13 + 40) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
break;
}
} while (false);
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t40;
$t41 = (($l6 & ((int)(((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))))) !== 1);
if ($t41) { break 1; }
F78::run($l2, 0, 0, 0, 40, $l7 << (2 & 63), 0, 2212467323);
__storeI64($l2 + 232, 0);
__storeI32($l2 + 228, 0);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 240, $t42);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l2 + 224, $t43);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t44;
if (($addr = $l17 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t45;
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t46;
$t47 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t47;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l1);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI328($l13 + 38, 0);
__storeI3216($l13 + 36, 0);
__storeI32($l13 + 32, $l11);
__storeI64($l2 + 216, 4606912202822375178);
__storeI64($l2 + 208, 4606461842859638129);
__storeI64($l2 + 200, 4605831338911806259);
__storeI64($l2 + 192, 4604930618986332160);
__storeI64($l2 + 184, 4603939827068310651);
__storeI64($l2 + 176, 4602858963157741732);
__storeI64($l2 + 168, 4601237667291888353);
__storeI64($l2 + 160, 4599436227440940155);
__storeI64($l2 + 152, 4597094355634707497);
__storeI64($l2 + 144, 4594212051873190380);
__storeI64($l2 + 136, 4590429028186199163);
__storeI64($l2 + 128, 4585925428558828667);
__storeI64($l2 + 120, 4579800533065604792);
$l12 = ((($l2 + 80) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = ((($l2 + 40) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l15 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t48 = ($l15 === $l7);
if ($t48) { break 1; }
$l11 = ($l17 + (__mul32((($l15 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, $l11, 40);
if (($addr = $l2 + 118) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t49;
do {
do {
do {
if (($addr = $l2 + 116) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t50;
$t51 = ($l6 === 0);
if ($t51) { break 1; }
$t52 = (($l13 & 1) === 0);
if ($t52) { break 2; }
} while (false);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t53;
$t54 = (($l13 & 1) === 0);
if ($t54) { break 5; }
if (($addr = $l2 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t55;
__storeI32($l2 + 28, $l19);
$t56 = __loadI32((($l11 + 4294967288) & 0xFFFFFFFF));
$l13 = $t56;
__storeI32($l2 + 32, $l13);
$t57 = __loadF64((($l11 + 4294967256) & 0xFFFFFFFF));
$l20 = $t57;
$l14 = $l18 - $l20;
$t58 = (((int)(($l14 > (1.0E-6)))) === 0);
if ($t58) { break 5; }
if (($addr = $l2 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = __fdiv((($t59 + (__fdiv($t60, $l3))) - $l20), $l14);
$t61 = (((int)(($l1 <= (0.0001)))) === 0);
if ($t61) { break 2; }
$l1 = $l20 + ($l14 * (0.0001));
break 4;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, ($l11 + 4294967256) & 0xFFFFFFFF, 40);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t62;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t63;
$t64 = (((int)(($l18 > ($l14 + (1.0E-6))))) === 0);
if ($t64) { break 4; }
$l20 = $l18 - $l14;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t65 = ($l8 === 16);
if ($t65) { break 5; }
$l1 = (__u64tof($l8)) * (0.0625);
F1672::run(($l2 + 36) & 0xFFFFFFFF, $l10, $l12, $l1, $l6);
if (($addr = $l2 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t66;
$t67 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t67;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l14 + ($l1 * $l20));
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI32($l13 + 36, 0);
__storeI32($l13 + 32, $l11);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
do {
$t68 = (((int)(($l1 >= (0.9999)))) === 0);
if ($t68) { break 1; }
$l1 = $l18 + ($l14 * (-0.0001));
$l19 = $l13;
break 3;
} while (false);
$t69 = (((int)(((\abs(($l1 + (-0.5)))) > (0.001)))) === 0);
if ($t69) { break 3; }
$t70 = F1673::run($l1);
$l21 = __fdiv((-1.0), $t70);
$l11 = ($l2 + 120) & 0xFFFFFFFF;
$l8 = 13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t71 = ($l8 === 0);
if ($t71) { break 4; }
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l1 = $t72;
$t73 = F1673::run($l1);
$t74 = F1674::run($l21 * $t73);
$t75 = F372::run($t74, 0.0, 1.0);
F1672::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $t75, $l6);
if (($addr = $l2 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t76;
$t77 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t77;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l20 + ($l14 * $l1));
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI32($l13 + 36, 0);
__storeI32($l13 + 32, $l19);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t79 = ($t78 === 0);
if ($t79) { break 1; }
F85::run($l17);
} while (false);
if (($addr = $l2 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t80);
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t81);
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t82);
break 4;
} while (false);
$t83 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t83;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l1);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI328($l13 + 38, 0);
__storeI3216($l13 + 36, 0);
__storeI32($l13 + 32, $l19);
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
if (($addr = $l2 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t84;
$t85 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t85;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l18);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI328($l13 + 38, 0);
__storeI3216($l13 + 36, 0);
__storeI32($l13 + 32, $l11);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 272) & 0xFFFFFFFF;
}
}
