<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1275 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = ((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l5;
$l15 = ((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l6;
$l16 = ($l4 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = $l12 & 1;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 4294967295;
$l22 = 0;
$l23 = 0;
$l7 = -1;
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l7;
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
$t0 = ($l15 === $l6);
if ($t0) { break 1; }
$t1 = ($l14 === $l6);
if ($t1) { break 2; }
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = $t2;
$t3 = !(($l27 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
$l7 = $l26;
do {
do {
do {
$l12 = ($l2 + (__mul32((($l27 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t4;
$t5 = ($l28 + 4294967291) & 0xFFFFFFFF;
if ($t5 === 0) { break 13; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 2; } else { break 3; }
} while (false);
if (($addr = $l12 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = F1268::run($t6);
$l12 = $t7;
if (($addr = $l12 + 237) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t8;
$t9 = __loadF64((($l12 + (($l28) ? 120 : 104)) & 0xFFFFFFFF));
$t10 = __loadF64((($l12 + (($l28) ? 112 : 96)) & 0xFFFFFFFF));
$l29 = $t9 + $t10;
$l28 = 0;
do {
if (($addr = $l12 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t11;
$t12 = ($l30 < 14);
if ($t12) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l28 = (int)(__ltu64(((($l30 + 4294967282) & 0xFFFFFFFF)), $t13));
} while (false);
$l8 = $l8 + $l29;
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t15;
if (($addr = $l12 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t16;
F140::run(($l13 + 16) & 0xFFFFFFFF, $l28, $t14, $l29, $l31);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l29 + $t17;
$l12 = (int)(($l29 > ($l9 + (1.0E-6))));
$l9 = ($l12) ? $l29 : $l9;
$l23 = ($l12 ^ 1) & $l23;
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $l31 + $t18;
$t19 = ($l10 > $l29);
if ($t19) { break 11; }
$t20 = ($l29 != $l29);
if ($t20) { break 11; }
do {
$t21 = ($l10 == $l29);
if ($t21) { break 1; }
$l7 = $l26;
$l10 = $l29;
break 13;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
break 11;
} while (false);
if (($addr = $l12 + 49) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t22;
$t23 = __loadF64((($l12 + (($l28) ? 40 : 24)) & 0xFFFFFFFF));
$t24 = __loadF64((($l12 + (($l28) ? 32 : 16)) & 0xFFFFFFFF));
$l8 = $l8 + ($t23 + $t24);
break 10;
} while (false);
$l31 = 0.0;
do {
if (($addr = $l12 + 344) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
if (($addr = $l12 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t27 + $t28;
} while (false);
if (($addr = $l12 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $l8 + $t29;
$l33 = (int)(($l28 === 8));
$t30 = $l33;
if ($t30) { break 4; }
$l34 = 0;
$l35 = 0;
do {
if (($addr = $l12 + 132) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t31;
$t32 = $l30;
if ($t32) { break 1; }
$l35 = 0;
$t33 = __loadI328U((($l12 + 88) & 0xFFFFFFFF));
$t34 = $t33;
if ($t34) { break 1; }
$l35 = 1;
if (($addr = $l12 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 !== $l21);
if ($t36) { break 1; }
if (($addr = $l12 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t37 != $l20);
if ($t38) { break 1; }
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t40 = ($t39 != $l19);
if ($t40) { break 1; }
if (($addr = $l12 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 == $l18);
if ($t42) { break 9; }
} while (false);
do {
if (($addr = $l12 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t43;
$t44 = ($l36 < 14);
if ($t44) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = (int)(__ltu64(((($l36 + 4294967282) & 0xFFFFFFFF)), $t45));
} while (false);
if (($addr = $l12 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t46;
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t47;
if (($addr = $l12 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t48;
F140::run($l13, $l34, $l8, $l29, $l37);
$l34 = (int)(($l30 < 6));
$l36 = ($l12 + 72) & 0xFFFFFFFF;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t49;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l39 = $t50;
$t51 = $l33;
if ($t51) { break 5; }
$t52 = ($l30 < 6);
if ($t52) { break 5; }
if (($addr = $l12 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l33 = $t53;
$t54 = ($l33 < 14);
if ($t54) { break 5; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t55;
$l27 = (($l33 + 4294967282) & 0xFFFFFFFF);
$l40 = ((($l27 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? ((\floor((($l29 * (1.3333333333333333)) + (0.5)))) * (0.75)) : $l29;
$t56 = !(($l27 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t56) { break 6; }
$l41 = (\floor((($l37 * (1.3333333333333333)) + (0.5)))) * (0.75);
break 7;
} while (false);
__storeI64($l0 + 48, $l22);
__storeI64($l0 + 40, $l24);
__storeI64($l0 + 32, $l25);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l10);
__storeF64($l0 + 8, $l9);
__storeF64($l0, $l8);
__storeI328($l0 + 56, $l23 & 1);
$__bloodpdfEngineG0 = ($l13 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1722380465, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1722380465, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l36 = ($l12 + 72) & 0xFFFFFFFF;
if (($addr = $l12 + 132) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t57;
$l34 = (int)(($l30 < 6));
$l35 = 0;
if (($addr = $l12 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t58;
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t59;
if (($addr = $l12 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t60;
$l38 = ($l8 - ($l29 + $l37)) * (0.5);
$l39 = $l38;
} while (false);
$l40 = $l29;
} while (false);
$l41 = $l37;
} while (false);
do {
do {
do {
$t61 = ($l30 + 4294967295) & 0xFFFFFFFF;
if ($t61 === 0) { break 1; } elseif ($t61 === 1) { break 2; } elseif ($t61 === 2) { break 2; } elseif ($t61 === 3) { break 1; } else { break 2; }
} while (false);
$t62 = ($l11 > $l8);
if ($t62) { break 2; }
$t63 = ($l8 != $l8);
if ($t63) { break 2; }
do {
$t64 = ($l11 == $l8);
if ($t64) { break 1; }
$l11 = $l8;
break 3;
} while (false);
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
break 2;
} while (false);
$l40 = $l39 + $l40;
do {
do {
$l41 = $l38 + $l41;
if (($addr = $l12 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t65;
if (($addr = $l12 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t70 = F111::run($l30, $l36, $l40, $l41, (($l38 > (0.0))) ? $l38 : $l8, $t66, $t67, $t68, $t69);
$l38 = $t70;
$l40 = $l40 - $l38;
$l30 = (int)(($l40 > ($l9 + (1.0E-6))));
$t71 = (($l30 & $l34) === 1);
if ($t71) { break 1; }
$l40 = ($l30) ? $l40 : $l9;
$l23 = $l30 | $l23;
break 2;
} while (false);
$t72 = __loadI328U((($l12 + 88) & 0xFFFFFFFF));
$l23 = (int)(($t72 !== 0));
} while (false);
do {
$l9 = $l41 + $l38;
$t73 = ($l10 > $l9);
if ($t73) { break 1; }
$t74 = ($l9 != $l9);
if ($t74) { break 1; }
do {
$t75 = ($l10 == $l9);
if ($t75) { break 1; }
$l10 = $l9;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l9))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$l9 = $l40;
} while (false);
$t76 = ($l35 === 0);
if ($t76) { break 1; }
if (($addr = $l12 + 324) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t77;
$l18 = $l37;
$l19 = $l29;
$l20 = $l8;
} while (false);
$l8 = $l31 + $l32;
$l7 = -1;
do {
do {
do {
do {
do {
do {
$t78 = $l28;
if ($t78 === 0) { break 2; } elseif ($t78 === 1) { break 1; } elseif ($t78 === 2) { break 8; } elseif ($t78 === 3) { break 3; } else { break 8; }
} while (false);
$l25 = (\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1));
$t79 = (((int)(($l25 === 0))) === 0);
if ($t79) { break 7; }
F45::run(1722380465, 393);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t80 = ($l17 === 0);
if ($t80) { break 1; }
$t81 = ($l26 === -1);
if ($t81) { break 1; }
$t82 = !(($l26 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t82) { break 3; }
$t83 = __loadI64((($l4 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t83;
$t84 = !(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t84) { break 4; }
do {
$t85 = F157::run(($l2 + (__mul32((($l7 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF);
$t86 = $t85 & 1;
if ($t86) { break 1; }
$t87 = F161::run($l12);
$t88 = (($t87 & 1) === 0);
if ($t88) { break 2; }
} while (false);
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$t89 = ($l24 === 0);
if ($t89) { break 5; }
} while (false);
$l7 = $l6;
break 6;
} while (false);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$t90 = (((int)(($l22 === 0))) === 0);
if ($t90) { break 5; }
F45::run(1722380465, 436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1722380465, 415);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1722380465, 415);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1722380465, 422);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l26;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l16 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
}
}
}
