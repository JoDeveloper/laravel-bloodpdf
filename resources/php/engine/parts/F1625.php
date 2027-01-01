<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1625 {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l6 = ($__bloodpdfEngineG0 - 3408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 440, 0);
__storeI64($l6 + 432, 0);
__storeI64($l6 + 424, 0);
__storeI64($l6 + 416, 0);
__storeI64($l6 + 384, 0);
__storeI64($l6 + 392, 0);
__storeI64($l6 + 400, 0);
__storeI64($l6 + 408, 0);
__storeI64($l6 + 352, 0);
__storeI64($l6 + 360, 0);
__storeI64($l6 + 368, 0);
__storeI64($l6 + 376, 0);
do {
do {
$t0 = ($l4 <= 48);
if ($t0) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, 40);
break 2;
} while (false);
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
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
$l8 = $l3;
$t2 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l9 = ($l1 + 1472) & 0xFFFFFFFF;
do {
do {
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
$l11 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 1; } else { break 3; }
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 40);
break 35;
} while (false);
F471::run(($l6 + 24) & 0xFFFFFFFF, $l9, $l3);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3048, $t6);
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3040, $t7);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 3032, $t8);
F482::run(($l6 + 8) & 0xFFFFFFFF, $l9, $l3);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t9;
$t10 = (($l8 & 255) === 1);
if ($t10) { break 32; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 === 0);
if ($t12) { break 4; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1541::run($l0, $l2, ($l6 + 3032) & 0xFFFFFFFF, $t13);
if (($addr = $l6 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t14 > 0);
if ($t15) { break 33; }
break 34;
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 40);
break 33;
} while (false);
if (($addr = $l11 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t16;
F873::run(($l6 + 328) & 0xFFFFFFFF, $l9, $l3);
if (($addr = $l6 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t17;
__storeI64($l6 + 2712, $l13);
if (($addr = $l6 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t18;
__storeI64($l6 + 2704, $l14);
if (($addr = $l6 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 2700, $t19);
if (($addr = $l6 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t20;
__storeI32($l6 + 2696, $l15);
do {
$t21 = F1353::run(($l6 + 2696) & 0xFFFFFFFF);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
do {
$t23 = ($l13 < 1);
if ($t23) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 40);
break 33;
} while (false);
$l16 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t24;
$l18 = (int)(!(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)));
$t25 = $l18;
if ($t25) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = __loadI32((($t26 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t27;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t28;
$t29 = !(($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t29) { break 3; }
do {
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t30;
$l20 = ($l19 + ((($l16 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l20 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t31;
$t32 = ($l21 === 20);
if ($t32) { break 1; }
$t33 = ($l4 === 0);
if ($t33) { break 2; }
if (($addr = $l20 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = (($t34 & 6) !== 2);
if ($t35) { break 2; }
} while (false);
do {
$t36 = ($l13 < 1);
if ($t36) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 40);
break 33;
} while (false);
$l22 = 0.0;
F142::run(($l6 + 2664) & 0xFFFFFFFF, $l20, 0.0);
F143::run(($l6 + 2632) & 0xFFFFFFFF, $l20);
F507::run(($l6 + 3032) & 0xFFFFFFFF, $l20, 0.0);
if (($addr = $l6 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t37;
if (($addr = $l6 + 2672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t38;
$l25 = $l23 + $l24;
if (($addr = $l6 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t39;
$l27 = 0.0;
do {
if (($addr = $l6 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t40;
$t41 = (((int)(($l28 >= (0.0)))) === 0);
if ($t41) { break 1; }
$l27 = $l28;
$t42 = ($l28 != (0.0));
if ($t42) { break 1; }
$l27 = 0.0;
} while (false);
$l28 = $l25 + $l26;
if (($addr = $l6 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t43;
do {
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l29 = $t44;
$t45 = (((int)(($l29 >= (0.0)))) === 0);
if ($t45) { break 1; }
$l22 = $l29;
$t46 = ($l29 != (0.0));
if ($t46) { break 1; }
$l22 = 0.0;
} while (false);
$l28 = $l28 + $l25;
$l29 = $l27 + $l22;
do {
do {
$l30 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14;
$l14 = (\is_int($v64 = $l30 + -4) ? $v64 : __add64($l30, -4));
$t47 = ((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t47) { break 1; }
do {
do {
$t48 = ($l14 & 0xFFFFFFFF);
if ($t48 === 0) { break 1; } elseif ($t48 === 1) { break 2; } else { break 1; }
} while (false);
$t49 = __loadI32(((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15));
$t50 = ($t49 !== 1752457581);
if ($t50) { break 2; }
do {
$t51 = ($l13 < 1);
if ($t51) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l20 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
$t54 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t56 = F509::run($t54, $t55, $l24, $l23, $l25, $l26);
$l22 = $t56;
break 2;
} while (false);
$t57 = F1726::run($l2, $l20);
if (($addr = $l20 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1727::run(($l6 + 3032) & 0xFFFFFFFF, $l9, $l3, $l2, $t57, $t58);
if (($addr = $l6 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t59;
if (($addr = $l6 + 3032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t60, $t61, $t62);
} while (false);
do {
if (($addr = $l20 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$t64 = ($t63 !== 1);
if ($t64) { break 1; }
$t65 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t67 = F509::run($t65, $t66, $l24, $l23, $l25, $l26);
$l27 = $t67;
$t68 = ($l22 < $l27);
if ($t68) { break 1; }
$t69 = ($l27 != $l27);
if ($t69) { break 1; }
do {
$t70 = ($l22 == $l27);
if ($t70) { break 1; }
$l22 = $l27;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) | (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
do {
if (($addr = $l20 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t71 = \ord($__bloodpdfEngineM[$addr]);
$t72 = ($t71 !== 1);
if ($t72) { break 1; }
$t73 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t75 = F509::run($t73, $t74, $l24, $l23, $l25, $l26);
$l27 = $t75;
$t76 = ($l22 > $l27);
if ($t76) { break 1; }
$t77 = ($l27 != $l27);
if ($t77) { break 1; }
do {
$t78 = ($l22 == $l27);
if ($t78) { break 1; }
$l22 = $l27;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$l22 = $l29 + ($l28 + $l22);
__storeF64($l0 + 8, $l22);
__storeF64($l0, $l22);
break 35;
} while (false);
$t79 = F21::run((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15, 1058726, 5);
$t80 = ($t79 === 0);
if ($t80) { break 2; }
$t81 = (($l21 & 30) === 8);
if ($t81) { break 2; }
break 31;
} while (false);
$t82 = (($l21 & 30) !== 8);
if ($t82) { break 30; }
} while (false);
do {
$t83 = ($l13 < 1);
if ($t83) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
do {
$t84 = $l18;
if ($t84) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t86 = __loadI32((($t85 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t86;
} while (false);
$t87 = !(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t87) { break 4; }
$l31 = 0.0;
$l20 = ($l19 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l6 + 3352) & 0xFFFFFFFF, $l20, 0.0);
F143::run(($l6 + 3320) & 0xFFFFFFFF, $l20);
F507::run(($l6 + 3288) & 0xFFFFFFFF, $l20, 0.0);
$l32 = 0.0;
$l33 = 0.0;
do {
if (($addr = $l20 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t88;
$t89 = $l12;
if ($t89) { break 1; }
if (($addr = $l20 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t90;
if (($addr = $l6 + 3376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t91;
if (($addr = $l6 + 3360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t92;
} while (false);
if (($addr = $l6 + 3296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t93;
if (($addr = $l6 + 3312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t94;
F1490::run(($l6 + 3264) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l6 + 3264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t95;
if (($addr = $l6 + 3272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t96;
F940::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l3, (($l8 === 0)) ? 1298688 : $l9, $l8);
do {
if (($addr = $l6 + 3280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = ($t97 === 0);
if ($t98) { break 1; }
F85::run($l9);
} while (false);
$l9 = ($l6 + 2728) & 0xFFFFFFFF;
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l25 = 0.0;
$l8 = 0;
if (($addr = $l6 + 3032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t99;
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t100;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l4 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t101 = ($l7 === $l8);
if ($t101) { break 2; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F942::run(($l6 + 2920) & 0xFFFFFFFF, $l1, $l2, $t102, $l11);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l6 + 2920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t103;
$t104 = ($l25 > $l22);
if ($t104) { continue 1; }
$t105 = ($l22 != $l22);
if ($t105) { continue 1; }
break;
}
$l25 = (($l25 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1]) : $l22;
continue 2;
} while (false);
break;
}
F523::run(($l6 + 3016) & 0xFFFFFFFF, ($l20 + 2744) & 0xFFFFFFFF);
F523::run(($l6 + 3000) & 0xFFFFFFFF, ($l20 + 2712) & 0xFFFFFFFF);
do {
do {
$t106 = ($l12 === 0);
if ($t106) { break 1; }
if (($addr = $l6 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3028) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = F941::run($t107, $t108);
$l23 = $t109 * (0.5);
if (($addr = $l6 + 3000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3012) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t111 = \ord($__bloodpdfEngineM[$addr]);
$t112 = F941::run($t110, $t111);
$l24 = $t112 * (0.5);
break 2;
} while (false);
if (($addr = $l6 + 3328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t113;
if (($addr = $l6 + 3344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t114;
} while (false);
$l36 = 0;
do {
if (($addr = $l6 + 3248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l37 = $t115;
$t116 = ($l37 !== 0);
if ($t116) { break 1; }
F1732::run(($l6 + 3032) & 0xFFFFFFFF);
$l26 = $l24 + ($l23 + ($l32 + $l31));
$l27 = $l26;
do {
$t117 = ($l26 > $l25);
if ($t117) { break 1; }
$l27 = $l26;
$t118 = ($l25 != $l25);
if ($t118) { break 1; }
do {
$t119 = ($l26 == $l25);
if ($t119) { break 1; }
$l27 = $l25;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
} while (false);
$t120 = $l5 & 1;
if ($t120) { break 26; }
if (($addr = $l20 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t121 = \ord($__bloodpdfEngineM[$addr]);
$t122 = ($t121 !== 1);
if ($t122) { break 26; }
$t123 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t125 = F619::run($t124);
$t126 = F509::run($t123, $t125, $l31, $l32, $l24, $l23);
$l25 = $l26 + $t126;
$t127 = ($l27 > $l25);
if ($t127) { break 24; }
$t128 = ($l25 != $l25);
if ($t128) { break 24; }
$l22 = $l25;
$t129 = ($l27 != $l25);
if ($t129) { break 25; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
break 25;
} while (false);
if (($addr = $l6 + 3200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t130;
$l3 = ($l10 + 8) & 0xFFFFFFFF;
if (($addr = $l6 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t131;
$l8 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t132 = ($l8 === 0);
if ($t132) { break 2; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (\is_int($v64 = $l36 + $t133) ? $v64 : __add64($l36, $t133));
$t134 = (($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t134) { break 7; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l3 = ($l3 + 40) & 0xFFFFFFFF;
$l36 = $l7;
continue 1;
}
} while (false);
if (($addr = $l20 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t135 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t135;
$l3 = 0;
do {
$t136 = ($l12 === 0);
if ($t136) { break 1; }
$t137 = __ltu64(254, ((\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1))));
if ($t137) { break 1; }
if (($addr = $l6 + 3152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t139;
if (($addr = $l6 + 3176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t141;
F944::run($l9, $l1, (($l13 === 0)) ? 1298688 : $l10, $l13, (($l8 === 0)) ? 1298688 : $t138, $l8, (($l7 === 0)) ? 1298688 : $t140, $l7, $l20, $l37, $l36, (int)((($l4 & 255) !== 0)));
$l3 = 1;
} while (false);
__storeI328($l6 + 2720, $l3);
__copy($__bloodpdfEngineM, ($l6 + 2920) & 0xFFFFFFFF, ($l6 + 2720) & 0xFFFFFFFF, 80);
$t142 = ($l12 === 0);
if ($t142) { break 7; }
if (($addr = $l6 + 2920) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t143 = \ord($__bloodpdfEngineM[$addr]);
$t144 = (($t143 & 255) === 0);
if ($t144) { break 7; }
$l14 = (\is_int($v64 = $l37 + 1) ? $v64 : __add64($l37, 1));
$t145 = (((int)(($l14 === 0))) === 0);
if ($t145) { break 6; }
F45::run(18849389, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626380424, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1285996029, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626380424, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(18849389, 243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l4 & 255;
$l38 = ($l3) ? 0 : $l37;
$l39 = ($l3) ? $l37 : 0;
$l27 = 0.0;
if (($addr = $l6 + 2952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t146;
if (($addr = $l6 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t147;
$l8 = 0;
$l26 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = (\is_int($v64 = $l14 * $l8) ? $v64 : __mul64($l14, $l8));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = ($l36 === $l8);
if ($t148) { break 2; }
F20::run(($l6 + 48) & 0xFFFFFFFF, $l8, 0, $l14, 0);
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t150 = (((int)(($t149 === 0))) === 0);
if ($t150) { break 5; }
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l30 = $t151;
$l13 = (\is_int($v64 = $l30 + $l39) ? $v64 : __add64($l30, $l39));
$t152 = (($l13 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN));
if ($t152) { break 6; }
$t153 = !(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t153) { break 7; }
do {
$t154 = F945::run(($l3 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l22 = $t154;
$t155 = ($l27 > $l22);
if ($t155) { break 1; }
$t156 = ($l22 != $l22);
if ($t156) { break 1; }
do {
$t157 = ($l27 == $l22);
if ($t157) { break 1; }
$l27 = $l22;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
} while (false);
$l13 = (\is_int($v64 = $l7 + $l38) ? $v64 : __add64($l7, $l38));
$t158 = (($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t158) { break 8; }
$t159 = !(($l13 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t159) { break 9; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l7 = (\is_int($v64 = $l7 + $l14) ? $v64 : __add64($l7, $l14));
$t160 = F945::run(($l3 + (__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l22 = $t160;
$t161 = ($l26 > $l22);
if ($t161) { continue 1; }
$t162 = ($l22 != $l22);
if ($t162) { continue 1; }
break;
}
$l26 = (($l26 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1]) : $l22;
continue 2;
} while (false);
break;
}
$l24 = $l26 * (0.5);
$l23 = $l27 * (0.5);
} while (false);
$t163 = F292::run($l37, 16, 37698779);
$l3 = ($t163 & 0xFFFFFFFF);
$l15 = 0;
do {
$l4 = ((($l37 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$l9 = (int)(($l4 === 0));
$t164 = $l9;
if ($t164) { break 1; }
__fill($__bloodpdfEngineM, $l3, 0, $l4);
} while (false);
__storeI64($l6 + 2912, $l37);
__storeI64($l6 + 2904, $l37);
__storeI32($l6 + 2900, 0);
__storeI32($l6 + 2896, $l3);
$t165 = F292::run($l37, 16, 37698779);
$l3 = ($t165 & 0xFFFFFFFF);
do {
$t166 = $l9;
if ($t166) { break 1; }
__fill($__bloodpdfEngineM, $l3, 0, $l4);
} while (false);
__storeI64($l6 + 2888, $l37);
__storeI64($l6 + 2880, $l37);
__storeI32($l6 + 2876, 0);
__storeI32($l6 + 2872, $l3);
$t167 = F267::run($l37, 8, 37698779);
$l8 = $t167;
__storeI64($l6 + 2864, $l37);
__storeI64($l6 + 2856, $l37);
__storeI6432($l6 + 2848, $l8);
__storeI32($l6 + 2852, 0);
$t168 = F267::run($l37, 8, 37698779);
$l8 = $t168;
__storeI64($l6 + 2840, $l37);
__storeI64($l6 + 2832, $l37);
__storeI6432($l6 + 2824, $l8);
__storeI32($l6 + 2828, 0);
$t169 = F267::run($l37, 8, 37698779);
$l8 = $t169;
__storeI64($l6 + 2816, $l37);
__storeI64($l6 + 2808, $l37);
__storeI6432($l6 + 2800, $l8);
__storeI32($l6 + 2804, 0);
$l22 = $l23 + ($l32 + $l31);
do {
if (($addr = $l20 + 3080) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t170 = \ord($__bloodpdfEngineM[$addr]);
$t171 = ($t170 === 0);
if ($t171) { break 1; }
$t172 = __loadI328U((($l20 + 1464) & 0xFFFFFFFF));
$l15 = (int)(($t172 !== 0));
} while (false);
$l26 = $l24 + $l22;
if (($addr = $l6 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t173;
$l7 = ((($l8 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN))) ? $l8 : $l37;
$l4 = 8;
$l3 = 0;
$l9 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t174 = ($l7 === $l8);
if ($t174) { break 2; }
do {
do {
do {
if (($addr = $l6 + 3056) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t175 + $l3) & 0xFFFFFFFF;
$t176 = __loadI328U((($l10 + 16) & 0xFFFFFFFF));
$l16 = $t176;
$t177 = ($l16 === 2);
if ($t177) { break 1; }
$t178 = ($l16 !== 1);
if ($t178) { break 3; }
do {
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t179;
$t180 = ($l22 > (0.0));
if ($t180) { break 1; }
$t181 = (($l15 & ((int)(($l22 >= (0.0))))) === 0);
if ($t181) { break 4; }
} while (false);
if (($addr = $l6 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t182;
$t183 = !(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t183) { break 12; }
if (($addr = $l6 + 2872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t184;
if (($addr = $l6 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t186 = ($t185 !== 0);
if ($t186) { break 2; }
__storeI64($l6 + 3400, 0);
__storeI64($l6 + 3392, $l13);
__storeI32($l6 + 3388, 0);
__storeI32($l6 + 3384, $l10);
F947::run(($l6 + 3384) & 0xFFFFFFFF, $l13, $l13, 37698779);
__storeI32($l6 + 2876, 0);
if (($addr = $l6 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 2888, $t187);
if (($addr = $l6 + 3392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 2880, $t188);
if (($addr = $l6 + 3384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t189;
__storeI32($l6 + 2872, $l10);
break 2;
} while (false);
$t190 = __loadF64((($l10 + 8) & 0xFFFFFFFF));
$l22 = $t190;
$t191 = (((int)(($l22 > (0.0)))) === 0);
if ($t191) { break 2; }
if (($addr = $l6 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t192;
$t193 = !(($l8 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t193) { break 10; }
if (($addr = $l6 + 2896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t194;
if (($addr = $l6 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t196 = ($t195 !== 0);
if ($t196) { break 1; }
__storeI64($l6 + 3400, 0);
__storeI64($l6 + 3392, $l13);
__storeI32($l6 + 3388, 0);
__storeI32($l6 + 3384, $l10);
F947::run(($l6 + 3384) & 0xFFFFFFFF, $l13, $l13, 37698779);
__storeI32($l6 + 2900, 0);
if (($addr = $l6 + 3400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 2912, $t197);
if (($addr = $l6 + 3392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 2904, $t198);
if (($addr = $l6 + 3384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t199;
__storeI32($l6 + 2896, $l10);
} while (false);
$l10 = ($l10 + $l4) & 0xFFFFFFFF;
__storeF64($l10, $l22);
__storeI64((($l10 + 4294967288) & 0xFFFFFFFF), 1);
} while (false);
do {
if (($addr = $l6 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t201 = !(($l8 ^ \PHP_INT_MIN) < ($t200 ^ \PHP_INT_MIN));
if ($t201) { break 1; }
if (($addr = $l6 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = ($t202 + $l3) & 0xFFFFFFFF;
$t203 = __loadI328U((($l10 + 16) & 0xFFFFFFFF));
$t204 = ($t203 !== 1);
if ($t204) { break 1; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t205;
$t206 = (((int)(($l22 > (0.0)))) === 0);
if ($t206) { break 1; }
$t207 = !(($l8 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t207) { break 11; }
do {
if (($addr = $l6 + 2848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t208 + $l9) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t209;
$t210 = ($l27 > $l22);
if ($t210) { break 1; }
do {
$t211 = ($l27 == $l22);
if ($t211) { break 1; }
$l27 = $l22;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
} while (false);
__storeF64($l16, $l27);
do {
if (($addr = $l6 + 2824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = ($t212 + $l9) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t213;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t214;
$t215 = ($l27 > $l22);
if ($t215) { break 1; }
$t216 = ($l22 != $l22);
if ($t216) { break 1; }
do {
$t217 = ($l27 == $l22);
if ($t217) { break 1; }
$l27 = $l22;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
} while (false);
__storeF64($l16, $l27);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 3000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3012) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
$t220 = F941::run($t218, $t219);
$l22 = $t220;
if (($addr = $l6 + 3200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t222;
if (($addr = $l6 + 3224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t224;
if (($addr = $l6 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 3028) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t226 = \ord($__bloodpdfEngineM[$addr]);
$t227 = F941::run($t225, $t226);
F946::run($l1, $l2, (($l8 === 0)) ? 1298688 : $t221, $l8, (($l7 === 0)) ? 1298688 : $t223, $l7, 0.0, $l33, $l12, $l15, $t227, $l22, ($l6 + 2920) & 0xFFFFFFFF, $l11, ($l6 + 2896) & 0xFFFFFFFF, ($l6 + 2872) & 0xFFFFFFFF, ($l6 + 2848) & 0xFFFFFFFF, ($l6 + 2824) & 0xFFFFFFFF, ($l6 + 2800) & 0xFFFFFFFF);
do {
if (($addr = $l6 + 2920) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t228 = \ord($__bloodpdfEngineM[$addr]);
$t229 = ($t228 !== 1);
if ($t229) { break 1; }
F953::run(($l6 + 2920) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
if (($addr = $l6 + 2800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t230;
if (($addr = $l6 + 2872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t231;
if (($addr = $l6 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t232;
if (($addr = $l6 + 2896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t233;
if (($addr = $l6 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t234;
if (($addr = $l6 + 2824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t235;
if (($addr = $l6 + 2848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t236;
if (($addr = $l6 + 3104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t237;
if (($addr = $l6 + 3112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t238;
if (($addr = $l6 + 3248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t239;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l29 = 0.0;
$l43 = 0.0;
$l17 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l4 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = ((($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l14;
$l30 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t240 = ($l13 === $l8);
if ($t240) { break 1; }
$t241 = ($l7 !== $l8);
if ($t241) { break 2; }
$l8 = $l30;
break 4;
} while (false);
F85::run($l16);
F85::run($l2);
F85::run($l9);
do {
if (($addr = $l6 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t243 = ($t242 === 0);
if ($t243) { break 1; }
F85::run($l10);
} while (false);
do {
if (($addr = $l6 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t245 = ($t244 === 0);
if ($t245) { break 1; }
F85::run($l11);
} while (false);
F1732::run(($l6 + 3032) & 0xFFFFFFFF);
$t246 = (((int)(($l41 > (0.001)))) === 0);
if ($t246) { break 7; }
$l22 = 0.0;
do {
$t247 = (((int)(($l41 < (100.0)))) === 0);
if ($t247) { break 1; }
$t248 = (((int)(($l42 > (0.001)))) === 0);
if ($t248) { break 1; }
$t249 = (((int)(($l41 < (99.999)))) === 0);
if ($t249) { break 1; }
$l22 = $l42 * (__fdiv((100.0), ((100.0) - $l41)));
} while (false);
$t250 = ($l22 > $l40);
if ($t250) { break 6; }
$t251 = ($l40 != $l40);
if ($t251) { break 6; }
$t252 = ($l22 == $l40);
if ($t252) { break 4; }
$l22 = $l40;
break 6;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t253 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t253;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t254 = $l1;
if ($t254) { continue 1; }
break;
}
$l7 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
} while (false);
$t255 = !(($l7 ^ \PHP_INT_MIN) < ($l37 ^ \PHP_INT_MIN));
if ($t255) { break 13; }
$l1 = ($l7 & 0xFFFFFFFF);
$l3 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t256 = __loadF64((($l9 + $l3) & 0xFFFFFFFF));
$l22 = $t256;
$l27 = $l22;
do {
$t257 = __loadF64((($l2 + $l3) & 0xFFFFFFFF));
$l28 = $t257;
$t258 = ($l22 > $l28);
if ($t258) { break 1; }
$l27 = $l22;
$t259 = ($l28 != $l28);
if ($t259) { break 1; }
do {
$t260 = ($l22 == $l28);
if ($t260) { break 1; }
$l27 = $l28;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
$t261 = !(($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t261) { break 14; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
do {
do {
do {
$l1 = ($l1 << (4 & 31)) & 0xFFFFFFFF;
$l15 = ($l11 + $l1) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t262 = \ord($__bloodpdfEngineM[$addr]);
$t263 = $t262;
if ($t263) { break 1; }
$t264 = !(($l7 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t264) { break 18; }
$l3 = ($l10 + $l1) & 0xFFFFFFFF;
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t265 = \ord($__bloodpdfEngineM[$addr]);
$t266 = ($t265 !== 1);
if ($t266) { break 3; }
$l27 = $l22;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t267;
$t268 = ($l22 > $l28);
if ($t268) { break 3; }
$l27 = $l22;
$t269 = ($l28 != $l28);
if ($t269) { break 3; }
$t270 = ($l22 == $l28);
if ($t270) { break 2; }
$l27 = $l28;
break 3;
} while (false);
do {
do {
$l28 = (100.0) - $l41;
$t271 = (((int)(($l28 >= (0.0)))) === 0);
if ($t271) { break 1; }
$t272 = ($l28 != (0.0));
if ($t272) { break 2; }
} while (false);
$l28 = 0.0;
} while (false);
$l29 = $l29 + $l27;
$l43 = $l43 + $l22;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t274 = F372::run($t273, 0.0, $l28);
$l22 = $t274;
$l41 = $l41 + $l22;
$t275 = (((int)(($l27 > (0.0)))) === 0);
if ($t275) { continue 4; }
$t276 = (((int)(($l22 > (0.001)))) === 0);
if ($t276) { continue 4; }
do {
do {
$t277 = __loadF64((($l16 + $l3) & 0xFFFFFFFF));
$l27 = $l27 - $t277;
$t278 = (((int)(($l27 >= (0.0)))) === 0);
if ($t278) { break 1; }
$t279 = ($l27 != (0.0));
if ($t279) { break 2; }
} while (false);
$l27 = 0.0;
} while (false);
$l22 = (__fdiv((100.0), $l22)) * $l27;
$t280 = ($l40 > $l22);
if ($t280) { continue 4; }
$t281 = ($l22 != $l22);
if ($t281) { continue 4; }
$l40 = (($l40 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1]) : $l22;
continue 4;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l28))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
$l42 = $l42 + $l27;
$l29 = $l29 + $l27;
$l43 = $l43 + $l22;
continue 2;
} while (false);
break;
}
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
$t282 = ($l29 > $l22);
if ($t282) { break 1; }
$t283 = ($l22 != $l22);
if ($t283) { break 1; }
do {
$t284 = ($l29 == $l22);
if ($t284) { break 1; }
$l29 = $l22;
break 2;
} while (false);
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l29))[1]))))[1];
} while (false);
do {
$l22 = (($l17 === 0)) ? (0.0) : ($l33 * (__u64tof(((\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1))))));
$l28 = $l26 + ($l43 + $l22);
$t285 = ($l28 > $l25);
if ($t285) { break 1; }
$t286 = ($l25 != $l25);
if ($t286) { break 1; }
do {
$t287 = ($l28 == $l25);
if ($t287) { break 1; }
$l28 = $l25;
break 2;
} while (false);
$l28 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
} while (false);
$l27 = $l28;
do {
$l22 = $l26 + ($l22 + $l29);
$t288 = ($l28 > $l22);
if ($t288) { break 1; }
$l27 = $l28;
$t289 = ($l22 != $l22);
if ($t289) { break 1; }
do {
$t290 = ($l28 == $l22);
if ($t290) { break 1; }
$l27 = $l22;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
} while (false);
$t291 = $l5 & 1;
if ($t291) { break 14; }
if (($addr = $l20 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t292 = \ord($__bloodpdfEngineM[$addr]);
$t293 = ($t292 !== 1);
if ($t293) { break 14; }
$t294 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t296 = F619::run($t295);
$t297 = F509::run($t294, $t296, $l31, $l32, $l24, $l23);
$l27 = $l26 + $t297;
$t298 = ($l28 > $l27);
if ($t298) { break 12; }
$t299 = ($l27 != $l27);
if ($t299) { break 12; }
$l22 = $l27;
$t300 = ($l28 != $l27);
if ($t300) { break 13; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l28))[1]))))[1];
break 13;
} while (false);
F45::run(18849389, 326);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(18849389, 325);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(18849389, 338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 334);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 507);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 592);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(18849389, 609);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = $l28;
} while (false);
do {
$t301 = ($l22 > $l27);
if ($t301) { break 1; }
$t302 = ($l27 != $l27);
if ($t302) { break 1; }
$t303 = ($l22 != $l27);
if ($t303) { break 3; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 3;
} while (false);
$l27 = $l22;
break 2;
} while (false);
$l22 = $l28;
} while (false);
do {
do {
if (($addr = $l20 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t304 = \ord($__bloodpdfEngineM[$addr]);
$t305 = ($t304 !== 1);
if ($t305) { break 1; }
do {
$t306 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t308 = F509::run($t306, $t307, $l31, $l32, $l24, $l23);
$l25 = $l26 + $t308;
$t309 = ($l27 < $l25);
if ($t309) { break 1; }
$t310 = ($l25 != $l25);
if ($t310) { break 1; }
do {
$t311 = ($l27 == $l25);
if ($t311) { break 1; }
$l27 = $l25;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
} while (false);
$l25 = $l22;
$t312 = ($l22 > $l27);
if ($t312) { break 2; }
$l25 = $l22;
$t313 = ($l27 != $l27);
if ($t313) { break 2; }
$t314 = ($l22 != $l27);
if ($t314) { break 1; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 2;
} while (false);
$l25 = $l27;
} while (false);
if (($addr = $l20 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t315 = \ord($__bloodpdfEngineM[$addr]);
$t316 = ($t315 === 1);
if ($t316) { break 5; }
break 6;
} while (false);
$l22 = $l27;
} while (false);
do {
$t317 = ($l22 > $l25);
if ($t317) { break 1; }
$t318 = ($l25 != $l25);
if ($t318) { break 1; }
do {
$t319 = ($l22 == $l25);
if ($t319) { break 1; }
$l27 = $l25;
break 4;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 3;
} while (false);
$l27 = $l22;
break 2;
} while (false);
$l22 = $l27;
} while (false);
do {
do {
if (($addr = $l20 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t320 = \ord($__bloodpdfEngineM[$addr]);
$t321 = ($t320 !== 1);
if ($t321) { break 1; }
do {
$t322 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t324 = F509::run($t322, $t323, $l31, $l32, $l24, $l23);
$l25 = $l26 + $t324;
$t325 = ($l27 < $l25);
if ($t325) { break 1; }
$t326 = ($l25 != $l25);
if ($t326) { break 1; }
do {
$t327 = ($l27 == $l25);
if ($t327) { break 1; }
$l27 = $l25;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
} while (false);
$l25 = $l22;
$t328 = ($l22 > $l27);
if ($t328) { break 2; }
$l25 = $l22;
$t329 = ($l27 != $l27);
if ($t329) { break 2; }
$t330 = ($l22 != $l27);
if ($t330) { break 1; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 2;
} while (false);
$l25 = $l27;
} while (false);
if (($addr = $l20 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t331 = \ord($__bloodpdfEngineM[$addr]);
$t332 = ($t331 !== 1);
if ($t332) { break 2; }
} while (false);
do {
do {
$t333 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t335 = F509::run($t333, $t334, $l31, $l32, $l24, $l23);
$l27 = $l26 + $t335;
$t336 = ($l22 > $l27);
if ($t336) { break 1; }
$t337 = ($l27 != $l27);
if ($t337) { break 1; }
$l26 = $l27;
$t338 = ($l22 != $l27);
if ($t338) { break 2; }
$l26 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 2;
} while (false);
$l26 = $l22;
} while (false);
do {
$t339 = ($l25 > $l27);
if ($t339) { break 1; }
$t340 = ($l27 != $l27);
if ($t340) { break 1; }
do {
$t341 = ($l25 == $l27);
if ($t341) { break 1; }
$l22 = $l26;
$l25 = $l27;
break 3;
} while (false);
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1];
} while (false);
$l22 = $l26;
} while (false);
$l27 = 0.0;
$l26 = 0.0;
do {
$t342 = (((int)(($l34 >= (0.0)))) === 0);
if ($t342) { break 1; }
$l26 = $l34;
$t343 = ($l34 != (0.0));
if ($t343) { break 1; }
$l26 = 0.0;
} while (false);
do {
$t344 = (((int)(($l35 >= (0.0)))) === 0);
if ($t344) { break 1; }
$l27 = $l35;
$t345 = ($l35 != (0.0));
if ($t345) { break 1; }
$l27 = 0.0;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$l27 = $l27 + $l26;
__storeF64($l0 + 8, $l27 + $l25);
__storeF64($l0, $l27 + $l22);
break 4;
} while (false);
do {
$t346 = $l5 & 1;
if ($t346) { break 1; }
if (($addr = $l20 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t347 = \ord($__bloodpdfEngineM[$addr]);
$t348 = ($t347 !== 1);
if ($t348) { break 1; }
do {
do {
$t349 = __loadI328U((($l20 + 1536) & 0xFFFFFFFF));
$l21 = $t349;
$t350 = ($l21 === 2);
if ($t350) { break 1; }
$t351 = ($l21 !== 3);
if ($t351) { break 2; }
$t352 = __loadF64((($l20 + 1528) & 0xFFFFFFFF));
$t353 = ($t352 == (0.0));
if ($t353) { break 2; }
} while (false);
do {
$t354 = ($l30 !== 3);
if ($t354) { break 1; }
$t355 = F21::run((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15, 1056982, 3);
$t356 = ($t355 === 0);
if ($t356) { break 3; }
} while (false);
$t357 = F1225::run(($l6 + 2696) & 0xFFFFFFFF, $l12);
$t358 = $t357 & 1;
if ($t358) { break 2; }
} while (false);
do {
$t359 = ($l13 < 1);
if ($t359) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
if (($addr = $l20 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t360;
$t361 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
$l3 = $t361;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$t362 = F619::run($l22);
$t363 = F509::run($l3, $t362, $l24, $l23, $l25, $l26);
$l22 = $l29 + ($l28 + $t363);
__storeF64($l0 + 8, $l22);
__storeF64($l0, $l22);
break 4;
} while (false);
do {
$t364 = F1225::run(($l6 + 2696) & 0xFFFFFFFF, $l12);
$t365 = (($t364 & 1) === 0);
if ($t365) { break 1; }
do {
$t366 = ($l13 < 1);
if ($t366) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
F1385::run(($l6 + 1120) & 0xFFFFFFFF, $l9, $l3, 0);
if (($addr = $l20 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t367;
if (($addr = $l6 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t368;
$l27 = (($l22 > (0.001))) ? $l22 : ((($l27 > (0.001))) ? $l27 : (2.0));
if (($addr = $l6 + 2625) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t369 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t369;
if (($addr = $l6 + 2624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t370 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t370;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l6 + 2626) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t371 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t371;
$t372 = ($l4 !== 1);
if ($t372) { break 1; }
$t373 = $l3 & 1;
if ($t373) { break 1; }
$t374 = (($l1 & 1) === 0);
if ($t374) { break 2; }
} while (false);
do {
$t375 = (($l3 & 1) === 0);
if ($t375) { break 1; }
if (($addr = $l6 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t376;
$t377 = ($l22 > (0.0));
if ($t377) { break 3; }
} while (false);
$l22 = 225.0;
$t378 = (($l1 & 1) === 0);
if ($t378) { break 4; }
$l22 = 225.0;
if (($addr = $l6 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t379;
$t380 = (((int)(($l31 > (0.0)))) === 0);
if ($t380) { break 3; }
$l22 = ($l4) ? ($l27 * $l31) : (225.0);
break 3;
} while (false);
F1386::run(($l6 + 1120) & 0xFFFFFFFF);
$l22 = 0.0;
$l31 = 0.0;
break 5;
} while (false);
$t381 = (($l1 & 1) === 0);
if ($t381) { break 2; }
if (($addr = $l6 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t382;
} while (false);
$t383 = ($l31 > (0.0));
if ($t383) { break 2; }
} while (false);
$l31 = ($l4) ? (__fdiv($l22, $l27)) : (112.5);
F1386::run(($l6 + 1120) & 0xFFFFFFFF);
break 2;
} while (false);
F1386::run(($l6 + 1120) & 0xFFFFFFFF);
} while (false);
$t384 = F1733::run($l20, $l22, $l31, $l27, 0, 0.0, 0, 0.0, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF);
F1734::run($l0, $l20, $t384, $l24, $l23, $l25, $l26, $l28 + $l29);
break 4;
} while (false);
do {
do {
do {
do {
$t385 = F1228::run(($l6 + 2696) & 0xFFFFFFFF);
$t386 = (($t385 & 1) === 0);
if ($t386) { break 1; }
$t387 = F63::run(1223920, ($l6 + 2696) & 0xFFFFFFFF);
$l1 = $t387;
do {
$t388 = ($l13 < 1);
if ($t388) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
if (($addr = $l20 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t390 = __loadI64((($l20 + 1960) & 0xFFFFFFFF));
if (($addr = $l20 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t392 = \ord($__bloodpdfEngineM[$addr]);
$t393 = F1173::run($l2, $t389, $t390, $t391, $t392, 100.0);
$l4 = $t393;
if (($addr = $l20 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t394;
$l27 = (($l22 > (0.0))) ? $l22 : (10.0);
$l22 = 64.0;
do {
do {
do {
do {
do {
$t395 = $l1;
if ($t395 === 0) { break 1; } elseif ($t395 === 1) { break 2; } elseif ($t395 === 2) { break 9; } elseif ($t395 === 3) { break 3; } elseif ($t395 === 4) { break 4; } else { break 5; }
} while (false);
F666::run(($l6 + 416) & 0xFFFFFFFF, $l9, $l3, 1246128);
if (($addr = $l6 + 416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t396 = \ord($__bloodpdfEngineM[$addr]);
$t397 = $t396;
if ($t397) { break 6; }
$l7 = 0;
$l8 = 4;
$l1 = 0;
$l5 = 1050532;
break 7;
} while (false);
$t398 = F1365::run($l9, $l3, 1238760, 20);
$l3 = $t398;
if (($addr = $l20 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t400 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l20 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t401 = \ord($__bloodpdfEngineM[$addr]);
$t402 = F1184::run($l2, $l4, 1223848, $l27, $t399, $t400, $t401);
$l22 = $t402;
$l22 = ((($l22 > (1.0))) ? $l22 : ($l27 * (0.6))) * ((float)$l3);
break 7;
} while (false);
$l22 = $l27 * (10.0);
break 6;
} while (false);
$l22 = $l27 * (5.0);
break 5;
} while (false);
$l22 = 120.0;
break 4;
} while (false);
$l12 = 0;
do {
$l14 = (\is_int($v64 = $l30 + -2) ? $v64 : __add64($l30, -2));
$t403 = ((1 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t403) { break 1; }
do {
do {
$t404 = ($l14 & 0xFFFFFFFF);
if ($t404 === 0) { break 2; } elseif ($t404 === 1) { break 1; } else { break 2; }
} while (false);
$t405 = F21::run((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15, 1056982, 3);
$t406 = $t405;
if ($t406) { break 2; }
do {
$t407 = ($l13 < 1);
if ($t407) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
F666::run(($l6 + 352) & 0xFFFFFFFF, $l9, $l3, 1225944);
do {
do {
if (($addr = $l6 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t408 = \ord($__bloodpdfEngineM[$addr]);
$t409 = $t408;
if ($t409) { break 1; }
$l7 = 0;
$l4 = 0;
$l5 = 1097352;
$l8 = 0;
break 2;
} while (false);
if (($addr = $l6 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t410;
if (($addr = $l6 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t411;
if (($addr = $l6 + 364) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t412;
if (($addr = $l6 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t413;
} while (false);
__storeI64($l6 + 1056, $l7);
__storeI32($l6 + 1052, $l4);
__storeI32($l6 + 1048, $l5);
__storeI64($l6 + 1064, $l8);
F1621::run(($l6 + 312) & 0xFFFFFFFF, $l9, $l3, 1246992);
if (($addr = $l6 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t414;
if (($addr = $l6 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t415;
F1621::run(($l6 + 296) & 0xFFFFFFFF, $l9, $l3, 1240312);
if (($addr = $l6 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t416;
if (($addr = $l6 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t417;
F1735::run(($l6 + 3032) & 0xFFFFFFFF, $l1, ($l6 + 1048) & 0xFFFFFFFF);
do {
$t418 = ($l8 < 1);
if ($t418) { break 1; }
F64::run(($l6 + 1048) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l6 + 3032) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t419 = \ord($__bloodpdfEngineM[$addr]);
$t420 = ($t419 !== 1);
if ($t420) { break 1; }
if (($addr = $l6 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t421;
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t422;
do {
if (($addr = $l20 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t423;
$t424 = ($l31 > (0.001));
if ($t424) { break 1; }
do {
if (($addr = $l6 + 3056) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t425 = \ord($__bloodpdfEngineM[$addr]);
$t426 = (($t425 & 255) !== 1);
if ($t426) { break 1; }
if (($addr = $l6 + 3064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t427;
break 2;
} while (false);
$l31 = (($l27 > (0.001))) ? (__fdiv($l32, $l27)) : (1.0);
} while (false);
$t428 = F1733::run($l20, $l32, $l27, $l31, $l7, $l22, $l14, \unpack('e', \pack('q', $l13))[1], ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF);
F1734::run($l0, $l20, $t428, $l24, $l23, $l25, $l26, $l28 + $l29);
break 9;
} while (false);
F1722::run(($l6 + 992) & 0xFFFFFFFF, $l1, $l2, $l3, $l20);
if (($addr = $l6 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t429;
F1736::run(($l6 + 992) & 0xFFFFFFFF);
F508::run(($l6 + 280) & 0xFFFFFFFF, ($l20 + 1448) & 0xFFFFFFFF, 0.0);
do {
do {
if (($addr = $l6 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t431 = ($t430 !== 1);
if ($t431) { break 1; }
$t432 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l6 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t434 = F509::run($t432, \unpack('e', \pack('q', $t433))[1], $l24, $l23, $l25, $l26);
$l22 = $t434;
break 2;
} while (false);
$l22 = ((($l7 & 255) === 0)) ? $l27 : $l22;
} while (false);
$t435 = F510::run($l20, $l22, 0.0, $l24, $l23, $l25, $l26);
F1734::run($l0, $l20, $t435, $l24, $l23, $l25, $l26, $l28 + $l29);
break 8;
} while (false);
$t436 = __loadI3216U(((($l13 < -6917529027641081856)) ? (($l6 + 2696) & 0xFFFFFFFF) : $l15));
$l12 = (int)(($t436 === 29300));
} while (false);
do {
$t437 = ($l13 < 1);
if ($t437) { break 1; }
F64::run(($l6 + 2696) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
$t438 = $l12;
if ($t438) { break 1; }
if (($addr = $l20 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t439 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t439;
$t440 = ($l15 !== 13);
if ($t440) { break 2; }
} while (false);
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l22 = 0.0;
$l8 = 0;
$l27 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t441;
$t442 = ($l3 === 4294967295);
if ($t442) { break 2; }
$t443 = !(($l3 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t443) { break 6; }
do {
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t444 = __loadI328U((($l4 + 26) & 0xFFFFFFFF));
$t445 = ($t444 !== 1);
if ($t445) { break 1; }
F942::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l5);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t446 = ($l8 === 0);
if ($t446) { break 6; }
if (($addr = $l6 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $l27 + $t447;
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $l22 + $t448;
} while (false);
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l26 = 0.0;
do {
$t449 = ($l8 === 0);
if ($t449) { break 1; }
if (($addr = $l20 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t450 = \ord($__bloodpdfEngineM[$addr]);
$t451 = $t450;
if ($t451) { break 1; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t452 = ($l8 === 0);
if ($t452) { break 3; }
if (($addr = $l20 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t453 * (__u64tof($l8));
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l29 + ($l28 + ($l22 + $l26)));
__storeF64($l0, $l29 + ($l28 + ($l27 + $l26)));
break 11;
} while (false);
$l12 = $l15 & 30;
$t454 = ($l12 !== 4);
if ($t454) { break 4; }
if (($addr = $l20 + 3070) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t455 = \ord($__bloodpdfEngineM[$addr]);
$t456 = ($t455 > 1);
if ($t456) { break 4; }
__storeI3216($l6 + 990, 1);
$l23 = 0.0;
$l13 = 0;
$l14 = 0;
$l27 = 0.0;
$l26 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = $l23;
$l16 = ((($l6 + 990) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t457 = ($l13 === 3);
if ($t457) { break 2; }
if (($addr = $l16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t458 = \ord($__bloodpdfEngineM[$addr]);
F1737::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $t458);
do {
if (($addr = $l6 + 3032) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t459 = \ord($__bloodpdfEngineM[$addr]);
$t460 = ($t459 !== 1);
if ($t460) { break 1; }
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t461;
$t462 = ($l22 > $l25);
if ($t462) { break 4; }
$t463 = ($l25 != $l25);
if ($t463) { break 4; }
$l23 = $l25;
$t464 = ($l22 != $l25);
if ($t464) { break 5; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 5;
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l16 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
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
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t465;
$t466 = ($l3 === 4294967295);
if ($t466) { break 1; }
$l8 = $l3;
$t467 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t467) { break 2; }
do {
do {
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t468 = __loadI328U((($l4 + 26) & 0xFFFFFFFF));
$t469 = ($t468 + 4294967295) & 0xFFFFFFFF;
if ($t469 === 0) { break 2; } elseif ($t469 === 1) { break 1; } else { break 12; }
} while (false);
F471::run(($l6 + 112) & 0xFFFFFFFF, $l9, $l3);
if (($addr = $l6 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t470;
__storeI64($l6 + 536, $l8);
if (($addr = $l6 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 528, $t471);
if (($addr = $l6 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 520, $t472);
$t473 = F1491::run(($l6 + 520) & 0xFFFFFFFF);
$l11 = $t473;
do {
$t474 = ($l8 < 1);
if ($t474) { break 1; }
F64::run(($l6 + 520) & 0xFFFFFFFF);
} while (false);
$t475 = $l11 & 1;
if ($t475) { break 11; }
F1738::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l6 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t476;
$t477 = ($l22 > $l25);
if ($t477) { break 7; }
$t478 = ($l25 != $l25);
if ($t478) { break 7; }
$l23 = $l25;
$t479 = ($l22 != $l25);
if ($t479) { break 8; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 8;
} while (false);
F873::run(($l6 + 88) & 0xFFFFFFFF, $l9, $l3);
if (($addr = $l6 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t480;
__storeI64($l6 + 512, $l13);
if (($addr = $l6 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 504, $t481);
if (($addr = $l6 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 496, $t482);
$t483 = F1353::run(($l6 + 496) & 0xFFFFFFFF);
$l11 = $t483;
do {
$t484 = ($l13 < 1);
if ($t484) { break 1; }
F64::run(($l6 + 496) & 0xFFFFFFFF);
} while (false);
$t485 = $l11 & 1;
if ($t485) { break 10; }
$l11 = 0;
do {
$t486 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t486) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t488 = __loadI32((($t487 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t488;
} while (false);
$t489 = ($l11 >= $l16);
if ($t489) { break 3; }
$l11 = ($l19 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t490 = \ord($__bloodpdfEngineM[$addr]);
$t491 = ($t490 === 20);
if ($t491) { break 10; }
if (($addr = $l11 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t492 = \ord($__bloodpdfEngineM[$addr]);
$t493 = (($t492 & 6) === 2);
if ($t493) { break 10; }
F942::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l15);
do {
do {
if (($addr = $l11 + 2040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t494 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t494;
$t495 = ($l12 === 9);
if ($t495) { break 1; }
if (($addr = $l6 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t496;
do {
$t497 = ($l12 === 1);
if ($t497) { break 1; }
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t498;
break 3;
} while (false);
F142::run(($l6 + 952) & 0xFFFFFFFF, $l11, 0.0);
F143::run(($l6 + 920) & 0xFFFFFFFF, $l11);
F507::run(($l6 + 3032) & 0xFFFFFFFF, $l11, 0.0);
if (($addr = $l6 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l31 = $t499;
if (($addr = $l6 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t500;
if (($addr = $l6 + 944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = $t501;
$l23 = ($l31 + $l32) + $l43;
$l24 = 0.0;
do {
if (($addr = $l6 + 3056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t502;
$t503 = (((int)(($l34 >= (0.0)))) === 0);
if ($t503) { break 1; }
$l24 = $l34;
$t504 = ($l34 != (0.0));
if ($t504) { break 1; }
$l24 = 0.0;
} while (false);
if (($addr = $l6 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l34 = $t505;
$l35 = $l23 + $l34;
do {
do {
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t506;
$t507 = (((int)(($l23 >= (0.0)))) === 0);
if ($t507) { break 1; }
$t508 = ($l23 != (0.0));
if ($t508) { break 2; }
} while (false);
$l23 = 0.0;
} while (false);
$l23 = $l24 + $l23;
$t509 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$l12 = $t509;
if (($addr = $l11 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t511 = F509::run($l12, $t510, $l32, $l31, $l34, $l43);
$t512 = F510::run($l11, $t511, 0.0, $l32, $l31, $l34, $l43);
$l24 = $l23 + ($l35 + $t512);
do {
do {
do {
if (($addr = $l11 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t514 = ($t513 != (0.0));
if ($t514) { break 1; }
$t515 = ($l25 > $l24);
if ($t515) { break 5; }
$t516 = ($l24 != $l24);
if ($t516) { break 5; }
$t517 = ($l25 != $l24);
if ($t517) { break 2; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) & (\unpack('q', \pack('e', $l25))[1]))))[1];
break 5;
} while (false);
do {
if (($addr = $l11 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t518 = \ord($__bloodpdfEngineM[$addr]);
$t519 = ($t518 !== 1);
if ($t519) { break 1; }
if (($addr = $l11 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t521 = F509::run($l12, $t520, $l32, $l31, $l34, $l43);
$l25 = $l23 + ($l35 + $t521);
break 5;
} while (false);
do {
$t522 = F923::run($l11);
$t523 = (($t522 & 1) === 0);
if ($t523) { break 1; }
$l25 = $l35 + $l23;
break 5;
} while (false);
F1625::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, 1);
if (($addr = $l6 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t524;
$t525 = ($l25 < $l24);
if ($t525) { break 4; }
$t526 = ($l24 != $l24);
if ($t526) { break 4; }
$t527 = ($l25 == $l24);
if ($t527) { break 2; }
} while (false);
$l25 = $l24;
break 3;
} while (false);
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) | (\unpack('q', \pack('e', $l25))[1]))))[1];
break 2;
} while (false);
F1625::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, 1);
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t528;
if (($addr = $l6 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t529;
} while (false);
$t530 = ($l22 > $l25);
if ($t530) { break 4; }
$t531 = ($l25 != $l25);
if ($t531) { break 4; }
$l23 = $l25;
$t532 = ($l22 != $l25);
if ($t532) { break 5; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 5;
} while (false);
$l25 = 0.0;
do {
$t533 = (($l14 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t533) { break 1; }
if (($addr = $l20 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t534 * (__u64tof(((\is_int($v64 = $l14 + -1) ? $v64 : __add64($l14, -1)))));
} while (false);
if (($addr = $l20 + 3071) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t535 = \ord($__bloodpdfEngineM[$addr]);
$l22 = ($t535) ? $l22 : ($l26 + $l25);
$l27 = $l27 + $l25;
do {
$t536 = $l5 & 1;
if ($t536) { break 1; }
$t537 = __loadI328U((($l20 + 1464) & 0xFFFFFFFF));
$t538 = $t537;
if ($t538) { break 1; }
if (($addr = $l20 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t540 = (((int)(($t539 > (0.001)))) === 0);
if ($t540) { break 1; }
if (($addr = $l20 + 1488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t541 = \ord($__bloodpdfEngineM[$addr]);
$t542 = ($t541 !== 1);
if ($t542) { break 1; }
if (($addr = $l20 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t544 = F1721::run($l20, $t543, -1.0, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF);
$l27 = $t544;
$l22 = $l27;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l29 + ($l28 + $l27));
__storeF64($l0, $l29 + ($l28 + $l22));
break 23;
} while (false);
F48::run(1626380424, 849);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626380424, 954);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l22;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t545 = ($l14 !== 0);
if ($t545) { break 3; }
F45::run(1626380424, 1159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l22;
} while (false);
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
$t546 = ($l14 === 0);
if ($t546) { break 2; }
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t547;
} while (false);
$l27 = $l27 + $l24;
$l26 = $l26 + $l25;
$l3 = ($l4 + 8) & 0xFFFFFFFF;
$l22 = $l23;
continue 3;
} while (false);
F45::run(1626380424, 917);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l23 = $l22;
} while (false);
if (($addr = $l6 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $l27 + $t548;
$l26 = $l26 + $l25;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : __add64($l14, 1));
continue 1;
}
} while (false);
F45::run(1626380424, 752);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1626380424, 725);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626380424, 690);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t549 = ($l12 !== 6);
if ($t549) { break 1; }
F1739::run($l0, $l1, $l2, $l3, $l16, $l20, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF, $l28, $l29, $l5, $l4);
break 7;
} while (false);
do {
$t550 = (($l15 & 30) !== 4);
if ($t550) { break 1; }
__storeI3216($l6 + 918, 1);
$l27 = 0.0;
$l13 = 0;
$l22 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = ((($l6 + 918) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t551 = ($l13 === 3);
if ($t551) { break 2; }
if (($addr = $l16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t552 = \ord($__bloodpdfEngineM[$addr]);
F1737::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $t552);
do {
if (($addr = $l6 + 3032) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t553 = \ord($__bloodpdfEngineM[$addr]);
$t554 = ($t553 !== 1);
if ($t554) { break 1; }
do {
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t555;
$t556 = ($l22 > $l26);
if ($t556) { break 1; }
$t557 = ($l26 != $l26);
if ($t557) { break 1; }
do {
$t558 = ($l22 == $l26);
if ($t558) { break 1; }
$l22 = $l26;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
if (($addr = $l6 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t559;
$t560 = ($l27 > $l26);
if ($t560) { continue 4; }
$t561 = ($l26 != $l26);
if ($t561) { continue 4; }
$l27 = (($l27 == $l26)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1]) : $l26;
continue 4;
} while (false);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$l15 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = ($l11 + 4) & 0xFFFFFFFF;
$l16 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t562;
$t563 = ($l3 === 4294967295);
if ($t563) { break 1; }
$l8 = $l3;
$t564 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t564) { break 2; }
do {
do {
$l4 = ($l10 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t565 = __loadI328U((($l4 + 26) & 0xFFFFFFFF));
$t566 = ($t565 + 4294967295) & 0xFFFFFFFF;
if ($t566 === 0) { break 2; } elseif ($t566 === 1) { break 1; } else { break 7; }
} while (false);
F471::run(($l6 + 160) & 0xFFFFFFFF, $l9, $l3);
if (($addr = $l6 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t567;
__storeI64($l6 + 488, $l8);
if (($addr = $l6 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 480, $t568);
if (($addr = $l6 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 472, $t569);
$t570 = F1491::run(($l6 + 472) & 0xFFFFFFFF);
$l11 = $t570;
do {
$t571 = ($l8 < 1);
if ($t571) { break 1; }
F64::run(($l6 + 472) & 0xFFFFFFFF);
} while (false);
$t572 = $l11 & 1;
if ($t572) { break 6; }
F1738::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3);
if (($addr = $l6 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t573;
$t574 = ($l22 > $l26);
if ($t574) { break 5; }
$t575 = ($l26 != $l26);
if ($t575) { break 5; }
do {
$t576 = ($l22 == $l26);
if ($t576) { break 1; }
$l22 = $l26;
break 6;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 5;
} while (false);
F873::run(($l6 + 136) & 0xFFFFFFFF, $l9, $l3);
if (($addr = $l6 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t577;
__storeI64($l6 + 464, $l13);
if (($addr = $l6 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 456, $t578);
if (($addr = $l6 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 448, $t579);
$t580 = F1353::run(($l6 + 448) & 0xFFFFFFFF);
$l11 = $t580;
do {
$t581 = ($l13 < 1);
if ($t581) { break 1; }
F64::run(($l6 + 448) & 0xFFFFFFFF);
} while (false);
$t582 = $l11 & 1;
if ($t582) { break 5; }
$l11 = 0;
do {
$t583 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t583) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t585 = __loadI32((($t584 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t585;
} while (false);
$t586 = ($l11 >= $l16);
if ($t586) { break 3; }
$l11 = ($l19 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t587 = \ord($__bloodpdfEngineM[$addr]);
$t588 = ($t587 === 20);
if ($t588) { break 5; }
if (($addr = $l11 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t589 = \ord($__bloodpdfEngineM[$addr]);
$t590 = (($t589 & 6) === 2);
if ($t590) { break 5; }
F942::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l3, $l15);
if (($addr = $l6 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t591;
$t592 = ($l22 > $l26);
if ($t592) { break 4; }
$t593 = ($l26 != $l26);
if ($t593) { break 4; }
do {
$t594 = ($l22 == $l26);
if ($t594) { break 1; }
$l22 = $l26;
break 5;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
break 4;
} while (false);
do {
$t595 = $l5 & 1;
if ($t595) { break 1; }
$t596 = __loadI328U((($l20 + 1464) & 0xFFFFFFFF));
$t597 = $t596;
if ($t597) { break 1; }
if (($addr = $l20 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t599 = (((int)(($t598 > (0.001)))) === 0);
if ($t599) { break 1; }
if (($addr = $l20 + 1488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t600 = \ord($__bloodpdfEngineM[$addr]);
$t601 = ($t600 !== 1);
if ($t601) { break 1; }
if (($addr = $l20 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t603 = F1721::run($l20, $t602, -1.0, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF);
$l27 = $t603;
$l22 = $l27;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l29 + ($l28 + $l27));
__storeF64($l0, $l29 + ($l28 + $l22));
break 12;
} while (false);
F48::run(1626380424, 1322);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626380424, 1416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t604;
$t605 = ($l27 > $l26);
if ($t605) { break 1; }
$t606 = ($l26 != $l26);
if ($t606) { break 1; }
do {
$t607 = ($l27 == $l26);
if ($t607) { break 1; }
$l27 = $l26;
break 2;
} while (false);
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l26))[1]) & (\unpack('q', \pack('e', $l27))[1]))))[1];
} while (false);
$l3 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1740::run(($l6 + 872) & 0xFFFFFFFF, $l1, $l2, $l3, 1);
__copy($__bloodpdfEngineM, ($l6 + 832) & 0xFFFFFFFF, ($l6 + 872) & 0xFFFFFFFF, 40);
do {
if (($addr = $l6 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t608 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t608;
$t609 = ($l22 != (0.0));
if ($t609) { break 1; }
__storeI328($l6 + 864, 1);
} while (false);
$l44 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = ($l11 + 4) & 0xFFFFFFFF;
$l11 = (int)(($l22 > (0.0)));
if (($addr = $l20 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t610 = \ord($__bloodpdfEngineM[$addr]);
$l45 = 44 >> ($t610 & 31);
$l15 = ($l8 & 0xFFFFFFFF);
$l46 = ($l20 + 1960) & 0xFFFFFFFF;
$l43 = 0.0;
$l31 = 0.0;
$l34 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = $l11;
if (($addr = $l6 + 864) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t611 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t611;
$l21 = $l47;
if (($addr = $l6 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t612;
$l32 = $l35;
$l27 = $l43;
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
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t613;
$t614 = ($l4 === 4294967295);
if ($t614) { break 3; }
$l8 = $l4;
$t615 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t615) { break 4; }
do {
do {
$l16 = ($l10 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t616 = __loadI328U((($l16 + 26) & 0xFFFFFFFF));
$t617 = ($t616 + 4294967295) & 0xFFFFFFFF;
if ($t617 === 0) { break 2; } elseif ($t617 === 1) { break 1; } else { break 4; }
} while (false);
F471::run(($l6 + 232) & 0xFFFFFFFF, $l9, $l4);
if (($addr = $l6 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t618;
__storeI64($l6 + 824, $l8);
if (($addr = $l6 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t619;
__storeI64($l6 + 816, $l13);
if (($addr = $l6 + 236) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 812, $t620);
if (($addr = $l6 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t621;
__storeI32($l6 + 808, $l11);
do {
do {
do {
do {
do {
$l4 = $l45 & 1;
$t622 = $l4;
if ($t622) { break 1; }
do {
$t623 = F1491::run(($l6 + 808) & 0xFFFFFFFF);
$t624 = (($t623 & 1) === 0);
if ($t624) { break 1; }
do {
$t625 = ($l8 < 1);
if ($t625) { break 1; }
F64::run(($l6 + 808) & 0xFFFFFFFF);
} while (false);
do {
$t626 = (($l18 & ((int)(($l27 == (0.0))))) !== 1);
if ($t626) { break 1; }
if (($addr = $l20 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l46) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t630 = \ord($__bloodpdfEngineM[$addr]);
$t631 = F1173::run($l2, $t627, $t628, $t629, $t630, 100.0);
if (($addr = $l20 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t632 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t634 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l20 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t635 = \ord($__bloodpdfEngineM[$addr]);
$t636 = F1184::run($l2, $t631, 1244232, $t632, $t633, $t634, $t635);
if (($addr = $l20 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t636 + $t637;
} while (false);
$l4 = ($l16 + 8) & 0xFFFFFFFF;
$l32 = 0.0;
$l21 = 0;
continue 8;
} while (false);
__storeI328($l6 + 864, $l21);
__storeF64($l6 + 856, $l32);
$t638 = (($l18 & 1) === 0);
if ($t638) { break 3; }
$l43 = $l27;
break 2;
} while (false);
__storeI328($l6 + 864, $l47);
__storeF64($l6 + 856, $l35);
} while (false);
if (($addr = $l6 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t639;
__storeI64($l6 + 608, $l8);
if (($addr = $l6 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 600, $t640);
if (($addr = $l6 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t641 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 592, $t641);
do {
do {
$t642 = ($l8 > 0);
if ($t642) { break 1; }
$t643 = ($l8 !== -5764607523034234880);
if ($t643) { break 2; }
} while (false);
F73::run(($l6 + 592) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 800, $t644);
if (($addr = $l6 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 792, $t645);
if (($addr = $l6 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 784, $t646);
$t647 = $l4;
if ($t647) { break 3; }
$l27 = $l43;
break 2;
} while (false);
$l4 = (int)(($l8 < -6917529027641081856));
$l13 = ($l4) ? (((($l8 >> 56) & 255)) & 31) : $l13;
$t648 = F1741::run(($l6 + 808) & 0xFFFFFFFF);
$l8 = $t648;
$t649 = (($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t649) { break 8; }
F642::run(($l6 + 208) & 0xFFFFFFFF, ((($l4) ? (($l6 + 808) & 0xFFFFFFFF) : $l11) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l13 - $l8) ? $v64 : __sub64($l13, $l8)), 2863797501);
if (($addr = $l6 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t650;
__storeI64($l6 + 592, $l8);
if (($addr = $l6 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t651;
__storeI64($l6 + 608, $l13);
if (($addr = $l6 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t652;
__storeI64($l6 + 600, $l14);
__storeI64($l6 + 784, $l8);
__storeI64($l6 + 792, $l14);
__storeI64($l6 + 800, $l13);
} while (false);
if (($addr = $l6 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t653;
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t654;
if (($addr = $l6 + 784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t655 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t655;
$t656 = F1742::run(($l6 + 784) & 0xFFFFFFFF, 0);
$l14 = $t656;
$l11 = (int)(($l8 < -6917529027641081856));
$t657 = __ltu64((($l11) ? (((($l8 >> 56) & 255)) & 31) : $l13), $l14);
if ($t657) { break 8; }
F642::run(($l6 + 184) & 0xFFFFFFFF, ($l11) ? (($l6 + 784) & 0xFFFFFFFF) : $l4, $l14, 1774442475);
if (($addr = $l6 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t658;
__storeI64($l6 + 568, $l14);
if (($addr = $l6 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t659;
__storeI64($l6 + 584, $l8);
if (($addr = $l6 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t660;
__storeI64($l6 + 576, $l13);
__storeI64($l6 + 776, $l8);
__storeI64($l6 + 768, $l13);
__storeI64($l6 + 760, $l14);
if (($addr = $l6 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t662 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l13;
$l8 = $t661;
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(__ltu64($t662, ((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t663)));
$l43 = $l27;
break 18;
} while (false);
if (($addr = $l6 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t664;
__storeI64($l6 + 584, $l8);
if (($addr = $l6 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t665 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 576, $t665);
if (($addr = $l6 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t666 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 568, $t666);
$t667 = ($l8 > 0);
if ($t667) { break 15; }
$t668 = ($l8 === -5764607523034234880);
if ($t668) { break 15; }
break 16;
} while (false);
$l11 = 0;
do {
$t669 = !(($l8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t669) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t671 = __loadI32((($t670 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t671;
} while (false);
$t672 = ($l11 >= $l15);
if ($t672) { break 7; }
do {
do {
$l11 = ($l19 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l11 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t673 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t673;
$t674 = ($l12 === 20);
if ($t674) { break 1; }
if (($addr = $l11 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t675 = \ord($__bloodpdfEngineM[$addr]);
$t676 = (($t675 & 6) !== 2);
if ($t676) { break 2; }
} while (false);
$l4 = ($l16 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeI328($l6 + 864, $l21);
__storeF64($l6 + 856, $l32);
F873::run(($l6 + 256) & 0xFFFFFFFF, $l9, $l4);
if (($addr = $l6 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t677;
__storeI64($l6 + 712, $l8);
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t678;
__storeI64($l6 + 704, $l13);
if (($addr = $l6 + 260) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l6 + 700, $t679);
if (($addr = $l6 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t680;
__storeI32($l6 + 696, $l11);
do {
$l21 = (int)(($l8 < -6917529027641081856));
$t681 = ((($l21) ? (((($l8 >> 56) & 255)) & 31) : $l13) !== 2);
if ($t681) { break 1; }
$t682 = __loadI3216U((($l21) ? (($l6 + 696) & 0xFFFFFFFF) : $l11));
$t683 = ($t682 !== 29282);
if ($t683) { break 1; }
do {
$t684 = ($l8 < 1);
if ($t684) { break 1; }
F64::run(($l6 + 696) & 0xFFFFFFFF);
} while (false);
do {
$t685 = ($l31 > $l22);
if ($t685) { break 1; }
$t686 = ($l22 != $l22);
if ($t686) { break 1; }
do {
$t687 = ($l31 == $l22);
if ($t687) { break 1; }
$l31 = $l22;
break 2;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
} while (false);
$l11 = 0;
__storeI328($l6 + 864, 0);
__storeI64($l6 + 856, 0);
$l43 = 0.0;
break 13;
} while (false);
do {
do {
do {
$t688 = F1202::run($l12);
$t689 = (($t688 & 1) === 0);
if ($t689) { break 1; }
$t690 = ($l8 < 1);
if ($t690) { break 2; }
F64::run(($l6 + 696) & 0xFFFFFFFF);
break 2;
} while (false);
$t691 = F1166::run(($l6 + 696) & 0xFFFFFFFF, 0);
$l11 = $t691;
do {
$t692 = ($l8 < 1);
if ($t692) { break 1; }
F64::run(($l6 + 696) & 0xFFFFFFFF);
} while (false);
$t693 = (($l11 & 1) === 0);
if ($t693) { break 2; }
} while (false);
F942::run(($l6 + 656) & 0xFFFFFFFF, $l1, $l2, $l4, $l44);
$l43 = 0.0;
$l11 = 1;
F1743::run(($l6 + 832) & 0xFFFFFFFF, ($l6 + 656) & 0xFFFFFFFF);
if (($addr = $l6 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = (($l18 & 1) ? ((($l27 > (0.0))) ? ($l27 + $l22) : $l22) : $l22) + $t694;
break 17;
} while (false);
do {
$t695 = ($l31 > $l22);
if ($t695) { break 1; }
$t696 = ($l22 != $l22);
if ($t696) { break 1; }
do {
$t697 = ($l31 == $l22);
if ($t697) { break 1; }
$l31 = $l22;
break 2;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
} while (false);
__storeI328($l6 + 864, 0);
__storeI64($l6 + 856, 0);
F942::run(($l6 + 3032) & 0xFFFFFFFF, $l1, $l2, $l4, $l44);
do {
if (($addr = $l6 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t698 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t698;
$t699 = ($l34 > $l22);
if ($t699) { break 1; }
$t700 = ($l22 != $l22);
if ($t700) { break 1; }
do {
$t701 = ($l34 == $l22);
if ($t701) { break 1; }
$l34 = $l22;
break 2;
} while (false);
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1];
} while (false);
$l11 = 0;
$l43 = 0.0;
if (($addr = $l6 + 3040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t702;
$t703 = ($l31 > $l27);
if ($t703) { break 12; }
$t704 = ($l27 != $l27);
if ($t704) { break 12; }
do {
$t705 = ($l31 == $l27);
if ($t705) { break 1; }
$l22 = 0.0;
$l31 = $l27;
break 17;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
break 12;
} while (false);
__storeI328($l6 + 864, $l21);
__storeF64($l6 + 856, $l32);
$l43 = $l27;
$l11 = $l18;
break 15;
} while (false);
__storeI328($l6 + 864, $l21);
__storeF64($l6 + 856, $l32);
F1740::run(($l6 + 616) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
do {
do {
if (($addr = $l6 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t706;
$t707 = ($l32 > (0.0));
if ($t707) { break 1; }
if (($addr = $l6 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t709 = (((int)(($t708 > (0.0)))) === 0);
if ($t709) { break 2; }
} while (false);
$l22 = (($l18 & 1) ? ((($l27 > (0.0))) ? ($l27 + $l22) : $l22) : $l22) + $l32;
F1743::run(($l6 + 832) & 0xFFFFFFFF, ($l6 + 616) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l6 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t710;
$t711 = ($l34 > $l27);
if ($t711) { break 1; }
$t712 = ($l27 != $l27);
if ($t712) { break 1; }
do {
$t713 = ($l34 == $l27);
if ($t713) { break 1; }
$l34 = $l27;
break 2;
} while (false);
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l27))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1];
} while (false);
do {
$t714 = ($l31 > $l22);
if ($t714) { break 1; }
$t715 = ($l22 != $l22);
if ($t715) { break 1; }
do {
$t716 = ($l31 == $l22);
if ($t716) { break 1; }
$l31 = $l22;
break 2;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
} while (false);
$t717 = $l5 & 1;
if ($t717) { break 9; }
$t718 = __loadI328U((($l20 + 1464) & 0xFFFFFFFF));
$t719 = $t718;
if ($t719) { break 7; }
if (($addr = $l20 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t720 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t721 = (((int)(($t720 > (0.001)))) === 0);
if ($t721) { break 7; }
if (($addr = $l20 + 1488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t722 = \ord($__bloodpdfEngineM[$addr]);
$t723 = ($t722 !== 1);
if ($t723) { break 7; }
if (($addr = $l20 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t724 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t725 = F1721::run($l20, $t724, -1.0, ($l6 + 2664) & 0xFFFFFFFF, ($l6 + 2632) & 0xFFFFFFFF);
$l22 = $t725;
$t726 = ($l34 > $l22);
if ($t726) { break 5; }
$t727 = ($l22 != $l22);
if ($t727) { break 5; }
$l32 = $l22;
$t728 = ($l34 != $l22);
if ($t728) { break 6; }
$l32 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l34))[1]))))[1];
break 6;
} while (false);
F48::run(1626380424, 1586);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1431898750, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(887221237, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626380424, 1801);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = $l34;
} while (false);
$t729 = ($l31 > $l22);
if ($t729) { break 2; }
$t730 = ($l22 != $l22);
if ($t730) { break 2; }
do {
$t731 = ($l31 == $l22);
if ($t731) { break 1; }
$l31 = $l22;
break 3;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
break 2;
} while (false);
$l32 = $l34;
} while (false);
do {
do {
if (($addr = $l20 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t732 = \ord($__bloodpdfEngineM[$addr]);
$t733 = ($t732 === 1);
if ($t733) { break 1; }
$l27 = $l32;
break 2;
} while (false);
do {
do {
$t734 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t736 = F509::run($t734, $t735, $l24, $l23, $l25, $l26);
$l22 = $t736;
$t737 = ($l32 > $l22);
if ($t737) { break 1; }
$t738 = ($l22 != $l22);
if ($t738) { break 1; }
$l27 = $l22;
$t739 = ($l32 != $l22);
if ($t739) { break 2; }
$l27 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l32))[1]))))[1];
break 2;
} while (false);
$l27 = $l32;
} while (false);
$t740 = ($l31 > $l22);
if ($t740) { break 1; }
$t741 = ($l22 != $l22);
if ($t741) { break 1; }
do {
$t742 = ($l31 == $l22);
if ($t742) { break 1; }
$l31 = $l22;
break 2;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
} while (false);
do {
if (($addr = $l20 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t743 = \ord($__bloodpdfEngineM[$addr]);
$t744 = ($t743 === 1);
if ($t744) { break 1; }
$l34 = $l27;
break 2;
} while (false);
do {
do {
$t745 = __loadI328U((($l20 + 3037) & 0xFFFFFFFF));
if (($addr = $l20 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t746 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t747 = F509::run($t745, $t746, $l24, $l23, $l25, $l26);
$l22 = $t747;
$t748 = ($l27 < $l22);
if ($t748) { break 1; }
$t749 = ($l22 != $l22);
if ($t749) { break 1; }
$l34 = $l22;
$t750 = ($l27 != $l22);
if ($t750) { break 2; }
$l34 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) | (\unpack('q', \pack('e', $l27))[1]))))[1];
break 2;
} while (false);
$l34 = $l27;
} while (false);
$t751 = ($l31 < $l22);
if ($t751) { break 1; }
$t752 = ($l22 != $l22);
if ($t752) { break 1; }
do {
$t753 = ($l31 == $l22);
if ($t753) { break 1; }
$l31 = $l22;
break 2;
} while (false);
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) | (\unpack('q', \pack('e', $l31))[1]))))[1];
} while (false);
$l22 = $l29 + ($l28 + $l34);
do {
if (($addr = $l20 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t754 = \ord($__bloodpdfEngineM[$addr]);
$t755 = ($t754 !== 2);
if ($t755) { break 1; }
__storeF64($l6 + 832, $l22);
__storeF64($l6 + 840, $l29 + ($l28 + $l31));
__copy($__bloodpdfEngineM, $l0, ($l6 + 832) & 0xFFFFFFFF, 40);
break 13;
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0, $l22);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l29 + ($l28 + $l31));
break 12;
} while (false);
$l22 = 0.0;
break 4;
} while (false);
F73::run(($l6 + 568) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t756 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 776, $t756);
if (($addr = $l6 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t757 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 768, $t757);
if (($addr = $l6 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l6 + 760, $t758);
$l4 = 0;
} while (false);
F1541::run(($l6 + 720) & 0xFFFFFFFF, $l2, ($l6 + 760) & 0xFFFFFFFF, $l20);
do {
if (($addr = $l6 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t760 = ($t759 < 1);
if ($t760) { break 1; }
F64::run(($l6 + 760) & 0xFFFFFFFF);
} while (false);
if (($addr = $l6 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t761 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t761;
$l11 = (int)(($l8 < -6917529027641081856));
$l13 = ((($l8 >> 56) & 255)) & 31;
if (($addr = $l6 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t762;
do {
$t763 = ($l8 < 1);
if ($t763) { break 1; }
F64::run(($l6 + 784) & 0xFFFFFFFF);
} while (false);
$l13 = ($l11) ? $l13 : $l14;
if (($addr = $l6 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t764 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t764;
if (($addr = $l6 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t765 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t765;
do {
$t766 = ($l8 < 1);
if ($t766) { break 1; }
F64::run(($l6 + 808) & 0xFFFFFFFF);
} while (false);
do {
$t767 = !(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t767) { break 1; }
__storeI328($l6 + 752, 0);
__storeI64($l6 + 736, 0);
} while (false);
do {
$t768 = ($l4 === 0);
if ($t768) { break 1; }
__storeI328($l6 + 752, 0);
__storeI64($l6 + 744, 0);
} while (false);
do {
do {
if (($addr = $l6 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t769 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t769;
$t770 = ($l27 > (0.0));
if ($t770) { break 1; }
if (($addr = $l6 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t772 = ($t771 > (0.0));
if ($t772) { break 1; }
$l32 = $l43;
$l11 = $l18;
break 2;
} while (false);
$l32 = 0.0;
$l11 = 1;
$l22 = (($l18 & 1) ? ((($l43 > (0.0))) ? ($l43 + $l22) : $l22) : $l22) + $l27;
F1743::run(($l6 + 832) & 0xFFFFFFFF, ($l6 + 720) & 0xFFFFFFFF);
} while (false);
do {
$t773 = (($l4 & $l11) === 1);
if ($t773) { break 1; }
$l43 = $l32;
break 2;
} while (false);
if (($addr = $l20 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t774 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l46) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t776 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t777 = \ord($__bloodpdfEngineM[$addr]);
$t778 = F1173::run($l2, $t774, $t775, $t776, $t777, 100.0);
if (($addr = $l20 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t779 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t780 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t781 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l20 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t782 = \ord($__bloodpdfEngineM[$addr]);
$t783 = F1184::run($l2, $t778, 1244232, $t779, $t780, $t781, $t782);
if (($addr = $l20 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t784 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l43 = $t783 + $t784;
$l11 = 1;
} while (false);
$l4 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l6 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t785 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t785;
if (($addr = $l6 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t786 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t786;
if (($addr = $l6 + 428) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t787;
if (($addr = $l6 + 424) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t788 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t788;
} while (false);
__storeI64($l6 + 552, $l8);
__storeI32($l6 + 548, $l1);
__storeI32($l6 + 544, $l5);
__storeI64($l6 + 560, $l7);
F670::run(($l6 + 64) & 0xFFFFFFFF, ($l6 + 544) & 0xFFFFFFFF);
if (($addr = $l6 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t789;
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t790 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t790;
if (($addr = $l6 + 68) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t791 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t791;
if (($addr = $l6 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t792 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t792;
do {
$t793 = ($l7 < 1);
if ($t793) { break 1; }
F64::run(($l6 + 544) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1112, $l8);
__storeI64($l6 + 1104, $l13);
__storeI32($l6 + 1100, $l5);
__storeI32($l6 + 1096, $l1);
do {
do {
do {
do {
do {
do {
do {
do {
$t794 = F63::run(1223872, ($l6 + 1096) & 0xFFFFFFFF);
$t795 = $t794;
if ($t795 === 0) { break 2; } elseif ($t795 === 1) { break 3; } elseif ($t795 === 2) { break 4; } elseif ($t795 === 3) { break 5; } elseif ($t795 === 4) { break 1; } elseif ($t795 === 5) { break 1; } elseif ($t795 === 6) { break 1; } else { break 6; }
} while (false);
$l5 = 0;
$l7 = __add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l13), -5);
$t796 = ((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t796) { break 6; }
do {
do {
$t797 = ($l7 & 0xFFFFFFFF);
if ($t797 === 0) { break 1; } elseif ($t797 === 1) { break 2; } else { break 1; }
} while (false);
$t798 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 1096) & 0xFFFFFFFF) : $l1, 1051976, 5);
$l5 = (int)(($t798 === 0));
break 7;
} while (false);
$t799 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 1096) & 0xFFFFFFFF) : $l1, 1051559, 6);
$t800 = $t799;
if ($t800) { break 6; }
$l1 = 1051566;
$l7 = 6;
$t801 = ($l8 < 1);
if ($t801) { break 7; }
F64::run(($l6 + 1096) & 0xFFFFFFFF);
break 7;
} while (false);
$l22 = 0.0;
$t802 = ($l8 < 1);
if ($t802) { break 7; }
F64::run(($l6 + 1096) & 0xFFFFFFFF);
break 7;
} while (false);
$l22 = 10.0;
$t803 = ($l8 < 1);
if ($t803) { break 6; }
F64::run(($l6 + 1096) & 0xFFFFFFFF);
break 6;
} while (false);
$l22 = 10.0;
$t804 = ($l8 < 1);
if ($t804) { break 5; }
F64::run(($l6 + 1096) & 0xFFFFFFFF);
break 5;
} while (false);
$l22 = 24.0;
$t805 = ($l8 < 1);
if ($t805) { break 4; }
F64::run(($l6 + 1096) & 0xFFFFFFFF);
break 4;
} while (false);
do {
$t806 = ($l8 < 1);
if ($t806) { break 1; }
F64::run(($l6 + 1096) & 0xFFFFFFFF);
} while (false);
$t807 = F1365::run($l9, $l3, 1244088, 20);
if (($addr = $l20 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t809 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l20 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t810 = \ord($__bloodpdfEngineM[$addr]);
$t811 = F1184::run($l2, $l4, 1223848, $l27, $t808, $t809, $t810);
$l22 = $t811;
$l22 = (((float)$t807) + (1.0)) * ((($l22 > (1.0))) ? $l22 : ($l27 * (0.56)));
break 3;
} while (false);
do {
$t812 = ($l8 < 1);
if ($t812) { break 1; }
F64::run(($l6 + 1096) & 0xFFFFFFFF);
} while (false);
$l1 = ($l5) ? 1051982 : 1054430;
$l7 = ($l5) ? 5 : 6;
} while (false);
F666::run(($l6 + 384) & 0xFFFFFFFF, $l9, $l3, 1238928);
do {
do {
if (($addr = $l6 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t813 = \ord($__bloodpdfEngineM[$addr]);
$t814 = $t813;
if ($t814) { break 1; }
$l3 = 0;
$l8 = 0;
break 2;
} while (false);
if (($addr = $l6 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t815;
if (($addr = $l6 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t816;
if (($addr = $l6 + 396) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t817 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t817;
if (($addr = $l6 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t818;
} while (false);
__storeI64($l6 + 1080, $l7);
__storeI32($l6 + 1076, $l3);
__storeI32($l6 + 1072, $l1);
__storeI64($l6 + 1088, $l8);
if (($addr = $l20 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t819 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t820 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l20 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t821 = \ord($__bloodpdfEngineM[$addr]);
$t822 = F1184::run($l2, $l4, ($l6 + 1072) & 0xFFFFFFFF, $l27, $t819, $t820, $t821);
$l22 = $t822;
do {
$t823 = ($l8 < 1);
if ($t823) { break 1; }
F64::run(($l6 + 1072) & 0xFFFFFFFF);
} while (false);
$l22 = $l22 + (16.0);
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$l22 = $l29 + ($l28 + $l22);
__storeF64($l0 + 8, $l22);
__storeF64($l0, $l22);
break 3;
} while (false);
$l3 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t824 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l8 >> 32) & 4294967295);
$t825 = !(($l8 ^ \PHP_INT_MIN) < ($t824 ^ \PHP_INT_MIN));
if ($t825) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t826 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t827 = __loadI32((($t826 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t827;
} while (false);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t828 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t829 = (($l3 ^ \PHP_INT_MIN) < ($t828 ^ \PHP_INT_MIN));
if ($t829) { break 1; }
F48::run(1285996029, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t830 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1541::run($l0, $l2, ($l6 + 3032) & 0xFFFFFFFF, ($t830 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
if (($addr = $l6 + 3048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t831 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t832 = ($t831 < 1);
if ($t832) { break 2; }
} while (false);
F64::run(($l6 + 3032) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 3408) & 0xFFFFFFFF;
}
}
