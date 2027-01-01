<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1698 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l2 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t0;
if (($addr = $l2 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t1;
do {
do {
do {
do {
if (($addr = $l2 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t2;
$t3 = $l9;
if ($t3) { break 1; }
$l10 = 0;
$l11 = 1;
$t4 = (((($l8 + 4294967295) & 0xFFFFFFFF) & 255) < 3);
if ($t4) { break 3; }
$t5 = (($l7 & 255) === 0);
if ($t5) { break 2; }
$t6 = (($l8 & 255) === 0);
if ($t6) { break 3; }
if (($addr = $l2 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t7;
break 3;
} while (false);
$l10 = 0;
$l11 = 1;
$t8 = $l8 & 255;
if ($t8) { break 2; }
$t9 = ($l9 !== 4);
if ($t9) { break 2; }
$l11 = 1;
if (($addr = $l2 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t10 ^ 1;
break 2;
} while (false);
if (($addr = $l2 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t11;
$t12 = $l8 & 255;
if ($t12) { break 1; }
do {
$t13 = (($l11 & 1) === 0);
if ($t13) { break 1; }
$l10 = $l11 ^ 1;
$l11 = 1;
break 2;
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$l12 = $l1;
do {
if (($addr = $l1 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t14;
if (($addr = $l1 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t15;
$l15 = ((int)(($l13 === 6))) & (((int)(($l14 !== 4294967295))) & ((int)((($l14 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))));
$t16 = ($l15 !== 1);
if ($t16) { break 1; }
$l12 = ($l4 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t17 = __loadI328U((($l12 + 152) & 0xFFFFFFFF));
$l12 = ($t17) ? (($l12 + 160) & 0xFFFFFFFF) : $l1;
} while (false);
F1549::run(($l6 + 448) & 0xFFFFFFFF, $l12);
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t19;
$t20 = !(($l12 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN));
if ($t20) { break 1; }
if (($addr = $l3 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($t21 + ((($l12 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 352) & 0xFFFFFFFF, $l3, 96);
if (($addr = $l6 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1550::run(($l6 + 288) & 0xFFFFFFFF, ($l2 + 760) & 0xFFFFFFFF, $t22, $t23);
do {
do {
$t24 = ($l13 !== 6);
if ($t24) { break 1; }
if (($addr = $l2 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
if (($addr = $l6 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 280, $t27);
if (($addr = $l6 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 272, $t28);
if (($addr = $l6 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 264, $t29);
if (($addr = $l6 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 256, $t30);
__copy($__bloodpdfEngineM, ($l6 + 192) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, 64);
break 2;
} while (false);
$l3 = ($l3 + 64) & 0xFFFFFFFF;
F1552::run($l6, ($l6 + 448) & 0xFFFFFFFF, $l3);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 280, $t31);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 272, $t32);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 264, $t33);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 256, $t34);
F1402::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, $l3);
} while (false);
do {
$t35 = ($l15 === 0);
if ($t35) { break 1; }
$t36 = __loadI328U((((($l4 + ((($l14 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF));
$t37 = ($t36 === 0);
if ($t37) { break 1; }
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (\is_int($v64 = $t38 + 1) ? $v64 : __add64($t38, 1));
$l3 = 102;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t39 = ($l5 === 0);
if ($t39) { break 2; }
do {
do {
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t41 = __loadI328U((($t40 + $l3) & 0xFFFFFFFF));
$l14 = $t41;
$t42 = ($l14 > 10);
if ($t42) { break 1; }
$t43 = ((1 << ($l14 & 31)) & 0xFFFFFFFF) & 1408;
if ($t43) { break 2; }
} while (false);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t44 = ($l14 !== 9);
if ($t44) { continue 2; }
} while (false);
break;
}
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 <= (0.0));
if ($t46) { break 1; }
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t48 = (((int)(($t47 <= (0.0)))) === 0);
if ($t48) { break 2; }
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
$l14 = ($l6 + 128) & 0xFFFFFFFF;
$l1 = 1;
$l3 = 1;
do {
$t49 = ($l9 === 4);
if ($t49) { break 1; }
$l3 = 0;
$t50 = (($l7 & 255) === 4);
if ($t50) { break 3; }
} while (false);
$t51 = (($l8 & 255) === 4);
if ($t51) { break 5; }
$l1 = 0;
$t52 = (($l7 & 255) !== 4);
if ($t52) { break 4; }
break 3;
} while (false);
F48::run(119430884, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = (int)(((($l9 | $l8) & 255) === 0));
$l1 = 1;
$t53 = (($l8 & 255) === 4);
if ($t53) { break 3; }
} while (false);
$l1 = (int)(((($l9 | $l8) & 255) === 0));
} while (false);
$t54 = $l3;
if ($t54) { break 1; }
$l9 = 0;
$t55 = ($l1 === 0);
if ($t55) { break 2; }
} while (false);
if (($addr = $l2 + 3043) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t56 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t56;
if (($addr = $l2 + 2800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t58 = ($t57 > (0.0));
if ($t58) { break 2; }
$t59 = ($l8 !== 1);
if ($t59) { break 2; }
$l9 = $l1;
} while (false);
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 120, $t60);
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 112, $t61);
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 104, $t62);
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 96, $t63);
__copy($__bloodpdfEngineM, $l14, ($l6 + 192) & 0xFFFFFFFF, 64);
$l8 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t64 = $l8;
if ($t64 === 0) { break 3; } elseif ($t64 === 1) { break 2; } elseif ($t64 === 2) { break 1; } else { break 3; }
} while (false);
$l8 = ($l6 + 384) & 0xFFFFFFFF;
F1552::run(($l6 + 96) & 0xFFFFFFFF, ($l6 + 256) & 0xFFFFFFFF, $l8);
F1402::run($l14, ($l6 + 192) & 0xFFFFFFFF, $l8);
break 3;
} while (false);
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 120, $t65);
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 112, $t66);
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 104, $t67);
if (($addr = $l6 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 96, $t68);
__copy($__bloodpdfEngineM, $l14, ($l6 + 192) & 0xFFFFFFFF, 64);
break 2;
} while (false);
if (($addr = $l6 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 120, $t69);
if (($addr = $l6 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 112, $t70);
if (($addr = $l6 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 104, $t71);
if (($addr = $l6 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 96, $t72);
__copy($__bloodpdfEngineM, $l14, ($l6 + 288) & 0xFFFFFFFF, 64);
} while (false);
$l8 = 1;
$l9 = $l1;
} while (false);
$l16 = 0.0;
do {
$t73 = ($l8 === 0);
if ($t73) { break 1; }
if (($addr = $l2 + 2800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t74;
} while (false);
$l1 = ($l0 + 40) & 0xFFFFFFFF;
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t75;
if (($addr = $l6 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t76;
do {
do {
$t77 = (($l11 & 1) === 0);
if ($t77) { break 1; }
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t78;
if (($addr = $l6 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t79;
$l21 = 0.0;
$l22 = ($l3) ? $l16 : (0.0);
$t80 = $l10 & 1;
if ($t80) { break 2; }
$l16 = ($l9) ? $l16 : (0.0);
do {
$l19 = $l19 + ($l22 + $l22);
$t81 = (((int)(($l19 >= (0.0)))) === 0);
if ($t81) { break 1; }
$l21 = $l19;
$t82 = ($l19 != (0.0));
if ($t82) { break 1; }
$l21 = 0.0;
} while (false);
$l19 = 0.0;
do {
$l17 = $l17 + ($l16 + $l16);
$t83 = (((int)(($l17 >= (0.0)))) === 0);
if ($t83) { break 1; }
$l19 = $l17;
$t84 = ($l17 != (0.0));
if ($t84) { break 1; }
$l19 = 0.0;
} while (false);
$l17 = $l18 - $l16;
$l18 = $l20 - $l22;
do {
do {
$t85 = ($l22 > (0.0));
if ($t85) { break 1; }
$t86 = ($l16 > (0.0));
if ($t86) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 32) & 0xFFFFFFFF, $l14, 64);
break 2;
} while (false);
do {
$t87 = ($l22 < $l16);
if ($t87) { break 1; }
$t88 = ($l16 != $l16);
if ($t88) { break 1; }
do {
$t89 = ($l22 == $l16);
if ($t89) { break 1; }
$l22 = $l16;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
F1767::run(($l6 + 32) & 0xFFFFFFFF, $l14, $l22);
} while (false);
__storeF64($l0 + 32, $l19);
__storeF64($l0 + 24, $l21);
__storeF64($l0 + 16, $l17);
__storeF64($l0 + 8, $l18);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l1, ($l6 + 32) & 0xFFFFFFFF, 64);
break 3;
} while (false);
$l22 = 0.0;
$l16 = ($l9) ? $l16 : (0.0);
$l18 = $l18 - $l16;
do {
$l16 = $l17 + ($l16 + $l16);
$t90 = (((int)(($l16 >= (0.0)))) === 0);
if ($t90) { break 1; }
$l22 = $l16;
$t91 = ($l16 != (0.0));
if ($t91) { break 1; }
$l22 = 0.0;
} while (false);
__storeF64($l0 + 32, $l22);
__storeI64($l0 + 24, 4686111960511545344);
__storeF64($l0 + 16, $l18);
__storeI64($l0 + 8, -4541763675970600960);
__fill($__bloodpdfEngineM, $l1, 0, 64);
__storeI64($l0 + 80, -4647714812233515008);
__storeI64($l0 + 72, -4647714812233515008);
__storeI328($l0, 1);
break 2;
} while (false);
$l17 = $l20 - $l22;
$l16 = 0.0;
do {
$l22 = $l19 + ($l22 + $l22);
$t92 = (((int)(($l22 >= (0.0)))) === 0);
if ($t92) { break 1; }
$l16 = $l22;
$t93 = ($l22 != (0.0));
if ($t93) { break 1; }
$l16 = 0.0;
} while (false);
__storeI64($l0 + 32, 4686111960511545344);
__storeF64($l0 + 24, $l16);
__storeI64($l0 + 16, -4541763675970600960);
__storeF64($l0 + 8, $l17);
__fill($__bloodpdfEngineM, $l1, 0, 64);
__storeI64($l0 + 80, -4647714812233515008);
__storeI64($l0 + 72, -4647714812233515008);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 480) & 0xFFFFFFFF;
}
}
