<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1221 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l14 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t3;
} while (false);
do {
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l15 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
do {
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t6 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t7 = __loadI328U((($l15 + 1608) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { break 1; }
$l16 = 0.0;
break 2;
} while (false);
$t9 = F252::run(($l15 + 1592) & 0xFFFFFFFF, $l5);
$l16 = $t9;
} while (false);
do {
$t10 = (($l7 & 1) === 0);
if ($t10) { break 1; }
$t11 = ($l8 > $l16);
if ($t11) { break 3; }
$t12 = ($l16 != $l16);
if ($t12) { break 3; }
$l17 = $l16;
$t13 = ($l8 != $l16);
if ($t13) { break 4; }
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
break 4;
} while (false);
$l16 = ($l10 & 1) ? $l16 : (0.0);
break 4;
} while (false);
F48::run(132072412, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = $l8;
} while (false);
do {
$t14 = ($l9 < $l16);
if ($t14) { break 1; }
$t15 = ($l16 != $l16);
if ($t15) { break 1; }
do {
$t16 = ($l9 == $l16);
if ($t16) { break 1; }
$l9 = $l16;
break 2;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
$l16 = $l17 + $l9;
} while (false);
$l7 = ($l0 + 24) & 0xFFFFFFFF;
if (($addr = $l15 + 3088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $l6 + $l16;
$t18 = F964::run($l12, $l13, $t17, $l18);
$l17 = $t18;
do {
do {
do {
$t19 = F1165::run($l1, $l2, $l3);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 1; }
F965::run(($l14 + 8) & 0xFFFFFFFF, $l12, $l13, $l4, $l5, $l17, $l17 + (0.01));
do {
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t22;
$l9 = $t21 - $l16;
$t23 = (((int)(($l9 > (0.001)))) === 0);
if ($t23) { break 1; }
$t24 = (((int)(($l9 < $l5))) === 0);
if ($t24) { break 1; }
F1167::run(($l14 + 96) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l14 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = $t25;
if ($t26) { break 1; }
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
$l16 = $l16 - $l4;
$l5 = $l9;
break 4;
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
break 2;
} while (false);
do {
do {
do {
do {
$t27 = (($l11 & 1) === 0);
if ($t27) { break 1; }
F142::run(($l14 + 272) & 0xFFFFFFFF, $l15, $l5);
F143::run(($l14 + 240) & 0xFFFFFFFF, $l15);
F507::run(($l14 + 208) & 0xFFFFFFFF, $l15, $l5);
F508::run(($l14 + 24) & 0xFFFFFFFF, ($l15 + 1448) & 0xFFFFFFFF, $l5);
do {
do {
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$t30 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
if (($addr = $l14 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t32;
if (($addr = $l14 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t33;
if (($addr = $l14 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t34;
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t35;
$t36 = F509::run($t30, \unpack('e', \pack('q', $t31))[1], $l16, $l9, $l8, $l19);
$t37 = F510::run($l15, $t36, $l5, $l16, $l9, $l8, $l19);
$l16 = ((($t37 + $l9) + $l16) + $l19) + $l8;
$t38 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$l1 = $t38;
break 2;
} while (false);
$l20 = 0.0;
do {
if (($addr = $l14 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t40 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
if (($addr = $l14 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t42 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$l1 = $t42;
if (($addr = $l14 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t43;
if (($addr = $l14 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t44;
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t45;
if (($addr = $l14 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t46;
$l21 = ((((($l5 - (($t40) ? $t39 : (0.0))) - (($l1) ? $t41 : (0.0))) - $l16) - $l9) - $l8) - $l19;
$t47 = (((int)(($l21 >= (0.0)))) === 0);
if ($t47) { break 1; }
$l20 = $l21;
$t48 = ($l21 != (0.0));
if ($t48) { break 1; }
$l20 = 0.0;
} while (false);
$t49 = F510::run($l15, $l20, $l5, $l9, $l16, $l19, $l8);
$l16 = ((($t49 + $l16) + $l9) + $l8) + $l19;
} while (false);
$t50 = $l1 & 255;
if ($t50) { break 2; }
$l8 = 0.0;
do {
$l9 = $l5 - $l16;
$t51 = (((int)(($l9 >= (0.0)))) === 0);
if ($t51) { break 1; }
$l8 = $l9;
$t52 = ($l9 != (0.0));
if ($t52) { break 1; }
$l8 = 0.0;
} while (false);
do {
$t53 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t54 = $t53;
if ($t54) { break 1; }
$l9 = $l8 * (0.5);
break 4;
} while (false);
$l9 = 0.0;
if (($addr = $l14 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l8 - $t55;
$t56 = (((int)(($l8 >= (0.0)))) === 0);
if ($t56) { break 3; }
$l9 = $l8;
$t57 = ($l8 != (0.0));
if ($t57) { break 3; }
$l9 = 0.0;
break 3;
} while (false);
do {
do {
$t58 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t59 = ($t58 === 0);
if ($t59) { break 1; }
$t60 = F252::run(($l15 + 1664) & 0xFFFFFFFF, $l5);
$l16 = $t60;
break 2;
} while (false);
F508::run(($l14 + 40) & 0xFFFFFFFF, ($l15 + 1448) & 0xFFFFFFFF, $l5);
$l16 = 0.0;
if (($addr = $l14 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
if (($addr = $l14 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t63;
F142::run(($l14 + 176) & 0xFFFFFFFF, $l15, $l5);
F143::run(($l14 + 144) & 0xFFFFFFFF, $l15);
$l20 = 0.0;
do {
$t64 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
if (($addr = $l14 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t65;
if (($addr = $l14 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t66;
if (($addr = $l14 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t67;
if (($addr = $l14 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t68;
$t69 = F509::run($t64, \unpack('e', \pack('q', $l22))[1], $l16, $l9, $l8, $l19);
$t70 = F510::run($l15, $t69, $l5, $l16, $l9, $l8, $l19);
$l16 = $l5 - (((($t70 + $l9) + $l16) + $l19) + $l8);
$t71 = (((int)(($l16 >= (0.0)))) === 0);
if ($t71) { break 1; }
$l20 = $l16;
$t72 = ($l16 != (0.0));
if ($t72) { break 1; }
$l20 = 0.0;
} while (false);
do {
$t73 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$t74 = $t73;
if ($t74) { break 1; }
$l16 = $l20 * (0.5);
break 2;
} while (false);
$l16 = 0.0;
$t75 = F252::run(($l15 + 1616) & 0xFFFFFFFF, $l5);
$l9 = $l20 - $t75;
$t76 = (((int)(($l9 >= (0.0)))) === 0);
if ($t76) { break 1; }
$l16 = $l9;
$t77 = ($l9 != (0.0));
if ($t77) { break 1; }
$l16 = 0.0;
} while (false);
$l4 = $l4 + $l16;
break 3;
} while (false);
if (($addr = $l14 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t78;
} while (false);
$l4 = (($l4 + $l5) - $l9) - $l16;
} while (false);
__storeI64($l14 + 136, 0);
__storeI64($l14 + 128, 0);
__storeI64($l14 + 120, 0);
$l8 = $l17 + (0.1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l13 === 0);
if ($t79) { break 2; }
do {
$t80 = __loadF64((($l12 + 8) & 0xFFFFFFFF));
$l16 = $t80;
$t81 = __loadF64((($l12 + 24) & 0xFFFFFFFF));
$l9 = $t81;
$t82 = (((int)((($l16 + $l9) > $l8))) === 0);
if ($t82) { break 1; }
__storeF64($l14 + 80, $l9);
__storeF64($l14 + 64, $l16 - $l17);
$t83 = __loadI328U((($l12 + 32) & 0xFFFFFFFF));
__storeI328($l14 + 88, $t83);
$t84 = __loadF64((($l12 + 16) & 0xFFFFFFFF));
__storeF64($l14 + 72, $t84);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l14 + 56, $t85 - $l4);
F966::run(($l14 + 120) & 0xFFFFFFFF, ($l14 + 56) & 0xFFFFFFFF);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l14 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16, $t86);
if (($addr = $l14 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8, $t87);
if (($addr = $l14 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7, $t88);
} while (false);
$l16 = 0.0;
} while (false);
__storeF64($l0 + 8, $l16);
__storeF64($l0, $l5);
__storeF64($l0 + 16, $l6 + ($l17 - $l18));
$__bloodpdfEngineG0 = ($l14 + 304) & 0xFFFFFFFF;
}
}
