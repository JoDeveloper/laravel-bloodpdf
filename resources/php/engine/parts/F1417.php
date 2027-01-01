<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1417 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t0;
$t1 = !((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$l10 = ($l4 - $t2) - $l9;
do {
do {
if (($addr = $l5 + 65) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t4;
$t5 = ($l11 !== 1);
if ($t5) { break 1; }
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t7;
$l14 = $l12 - $l13;
if (($addr = $l5 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t9;
$t10 = F911::run($l14, $l15 - $l16);
$t11 = ($t10 < (1.0E-6));
if ($t11) { break 3; }
$l15 = $l4 - $l15;
$l16 = $l4 - $l16;
break 2;
} while (false);
do {
do {
if (($addr = $l5 + 66) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t12;
$l18 = ($l17 + 4294967295) & 0xFFFFFFFF;
$t13 = (($l18 & 255) < 4);
if ($t13) { break 1; }
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14 * (0.017453292519943295);
$t15 = F219::run($l4);
$l15 = $t15;
$t16 = F218::run($l4);
$l4 = $t16;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
break 2;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
$l4 = sqrt((($l9 * $l9) + ($l12 * $l12)));
$l19 = (int)(($l4 > (1.0E-9)));
$l15 = ($l19) ? (__fdiv($l9, $l4)) : (0.7071067811865475);
$l15 = (($l17 < 3)) ? $l15 : (-$l15);
$l4 = ($l19) ? (__fdiv($l12, $l4)) : (0.7071067811865475);
do {
$t19 = $l18;
if ($t19 === 0) { break 2; } elseif ($t19 === 1) { break 1; } elseif ($t19 === 2) { break 1; } elseif ($t19 === 3) { break 2; } else { break 1; }
} while (false);
$l4 = -$l4;
} while (false);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t20 + ($l12 * (0.5));
$l16 = (($l9 * ((($l4 < (0.0))) ? (-$l4) : $l4)) + ($l12 * ((($l15 < (0.0))) ? (-$l15) : $l15))) * (0.5);
$l15 = $l15 * $l16;
$l12 = $l14 + $l15;
$l13 = $l14 - $l15;
$l14 = $l12 - $l13;
$l20 = $l10 + ($l9 * (0.5));
$l4 = $l4 * $l16;
$l15 = $l20 + $l4;
$l16 = $l20 - $l4;
} while (false);
__storeF64($l6 + 256, $l12);
__storeF64($l6 + 240, $l13);
__storeF64($l6 + 248, $l16);
__storeF64($l6 + 264, $l15);
$l20 = $l15 - $l16;
$t21 = F911::run($l14, $l20);
$l21 = $t21;
if (($addr = $l5 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t22;
do {
do {
do {
$t23 = ($l11 === 0);
if ($t23) { break 1; }
$t24 = (((int)(($l21 > (1.0E-6)))) === 0);
if ($t24) { break 1; }
$t25 = $l17 & 1;
if ($t25) { break 2; }
} while (false);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1457::run(($l6 + 128) & 0xFFFFFFFF, $t26, $l8, $l17, $l21);
break 2;
} while (false);
__storeF64($l6 + 184, $l10);
__storeF64($l6 + 176, $l10);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t27;
__storeF64($l6 + 224, $l4);
__storeF64($l6 + 208, $l4);
$l15 = $l9 + $l10;
__storeF64($l6 + 200, $l15);
__storeF64($l6 + 192, $l15);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $l4 + $t28;
__storeF64($l6 + 232, $l4);
__storeF64($l6 + 216, $l4);
$l22 = ($l14 * $l14) + ($l20 * $l20);
$l15 = 1000000000.0;
$l12 = -1000000000.0;
$l11 = ($l6 + 176) & 0xFFFFFFFF;
$l17 = ($l6 + 208) & 0xFFFFFFFF;
$l23 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = ($l23 === 0);
if ($t29) { break 2; }
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = __fdiv((($l14 * ($t30 - $l13)) + ($l20 * ($t31 - $l16))), $l22);
$l12 = (($l4 > $l12)) ? $l4 : $l12;
$l15 = (($l4 < $l15)) ? $l4 : $l15;
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l24 = -32.0;
do {
$l4 = \floor($l15);
$t32 = ($l4 < (-32.0));
if ($t32) { break 1; }
$t33 = ($l4 != $l4);
if ($t33) { break 1; }
$l24 = $l4;
$t34 = ($l4 != (-32.0));
if ($t34) { break 1; }
$l24 = -32.0;
} while (false);
$l25 = 32.0;
do {
$l4 = \ceil($l12);
$t35 = ($l4 > (32.0));
if ($t35) { break 1; }
$t36 = ($l4 != $l4);
if ($t36) { break 1; }
$l25 = $l4;
$t37 = ($l4 != (32.0));
if ($t37) { break 1; }
$l25 = 32.0;
} while (false);
do {
$l12 = $l25 - $l24;
$t38 = (((int)(($l12 > (1.0)))) === 0);
if ($t38) { break 1; }
$t39 = (((int)(($l12 <= (64.0)))) === 0);
if ($t39) { break 1; }
do {
$t40 = ($l24 < (0.0));
if ($t40) { break 1; }
$t41 = (((int)(($l25 > (1.0)))) === 0);
if ($t41) { break 2; }
} while (false);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1457::run(($l6 + 152) & 0xFFFFFFFF, $t42, $l8, 0, $l21);
if (($addr = $l6 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t43;
$l27 = __sat_u64($l12);
F20::run(($l6 + 32) & 0xFFFFFFFF, $l26, 0, $l27, 0);
do {
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = (((int)(($t44 === 0))) === 0);
if ($t45) { break 1; }
do {
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t46;
$l8 = (\is_int($v64 = $l23 + 2) ? $v64 : __add64($l23, 2));
$t47 = (($l8 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t47) { break 1; }
F78::run(($l6 + 8) & 0xFFFFFFFF, 0, 0, 0, 40, $l8, 0, 2375794663);
__storeI64($l6 + 136, 0);
__storeI32($l6 + 132, 0);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 144, $t48);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l6 + 128, $t49);
$l15 = -1.0;
if (($addr = $l6 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t50;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t51 = ($l8 === $l27);
if ($t51) { break 1; }
$l22 = __u64tof($l8);
$l23 = $l26;
$l17 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l23 === 0);
if ($t52) { break 3; }
if (($addr = $l17) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = __fdiv(($t53 + $l22), $l12);
do {
$t54 = (((int)(($l15 < (0.99999)))) === 0);
if ($t54) { break 1; }
$t55 = (((int)(($l4 <= $l15))) === 0);
if ($t55) { break 1; }
do {
$l4 = $l15 + (1.0E-5);
$t56 = ($l4 > (1.0));
if ($t56) { break 1; }
$t57 = ($l4 != (1.0));
if ($t57) { break 2; }
} while (false);
$l4 = 1.0;
} while (false);
$t58 = __loadI32((($l17 + 32) & 0xFFFFFFFF));
$l5 = $t58;
$t59 = F74::run(($l6 + 128) & 0xFFFFFFFF, 40, 2375794663);
$l11 = $t59;
__storeI64($l11 + 8, 0);
__storeF64($l11, $l4);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 24, 0);
__storeI328($l11 + 38, 0);
__storeI3216($l11 + 36, 0);
__storeI32($l11 + 32, $l5);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$l17 = ($l17 + 40) & 0xFFFFFFFF;
$l15 = $l4;
continue 1;
}
} while (false);
do {
if (($addr = $l6 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 === 0);
if ($t61) { break 1; }
F85::run($l18);
} while (false);
__storeF64($l6 + 264, ($l20 * $l25) + $l16);
__storeF64($l6 + 256, ($l14 * $l25) + $l13);
__storeF64($l6 + 248, ($l20 * $l24) + $l16);
__storeF64($l6 + 240, ($l14 * $l24) + $l13);
break 6;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
F45::run(1187897331, 372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1187897331, 373);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1457::run(($l6 + 128) & 0xFFFFFFFF, $t62, $l8, 1, $l21);
} while (false);
do {
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t63;
$t64 = ((1 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t64) { break 1; }
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t66 = ($t65 === 0);
if ($t66) { break 2; }
$t67 = __loadI6432U($l6 + 128);
F85::run($t67);
break 2;
} while (false);
$l11 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l6 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t68;
$t69 = F897::run($l1, $l17, $l23, 0);
$t70 = F898::run($l1, 2, 0, ($l6 + 240) & 0xFFFFFFFF, 4, $t69);
$l5 = $t70;
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t71;
$t72 = F74::run(($l2 + 120) & 0xFFFFFFFF, 4, 2375794663);
__storeI32($t72, $l5);
__storeI328($l6 + 48, 0);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t73;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F894::run(($l6 + 104) & 0xFFFFFFFF, $l1, $l2, $l17, $l23, 2, ($l6 + 240) & 0xFFFFFFFF, 4, $l4, $l10, $l4 + $t74, $l9 + $l10, ($l6 + 48) & 0xFFFFFFFF);
do {
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = ($t75 === 0);
if ($t76) { break 1; }
F85::run($l17);
} while (false);
__storeI6432($l0 + 33, 0);
__storeI32($l0 + 40, $l7);
__storeI328($l0 + 32, 0);
if (($addr = $l6 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 24, $t77);
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t78);
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t79);
__storeI648((($l0 + 39) & 0xFFFFFFFF), 0);
__storeI6416((($l0 + 37) & 0xFFFFFFFF), 0);
$l7 = 1;
} while (false);
__storeI328($l0, $l7);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
