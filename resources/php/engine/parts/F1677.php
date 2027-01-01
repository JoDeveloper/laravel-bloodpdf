<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1677 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l12 = ($__bloodpdfEngineG0 - 1280) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
do {
$l13 = ($l6 + 1) & 0xFFFFFFFF;
$t0 = ($l13 === 0);
if ($t0) { break 1; }
$l14 = ($l7 + 1) & 0xFFFFFFFF;
$t1 = ($l14 === 0);
if ($t1) { break 2; }
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (int)(($l15 < -6917529027641081856));
$l16 = ($l6) ? (((($l15 >> 56) & 255)) & 31) : $t3;
$l17 = ($l16 & 0xFFFFFFFF);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($l6) ? $l5 : $t4;
$l19 = ($l0 + 320) & 0xFFFFFFFF;
$l20 = ($l0 + 344) & 0xFFFFFFFF;
$l21 = ($l1 + 320) & 0xFFFFFFFF;
$l22 = ($l1 + 368) & 0xFFFFFFFF;
$l23 = ($l1 + 344) & 0xFFFFFFFF;
$l24 = ($l0 + 416) & 0xFFFFFFFF;
$l25 = ($l0 + 400) & 0xFFFFFFFF;
$l26 = ($l0 + 384) & 0xFFFFFFFF;
$l27 = ($l0 + 368) & 0xFFFFFFFF;
$l28 = ($l1 + 289) & 0xFFFFFFFF;
$l29 = ($l1 + 257) & 0xFFFFFFFF;
$l30 = ($l1 + 225) & 0xFFFFFFFF;
$l31 = ($l1 + 193) & 0xFFFFFFFF;
$l32 = ($l1 + 161) & 0xFFFFFFFF;
$l33 = ($l1 + 129) & 0xFFFFFFFF;
$l34 = ($l1 + 97) & 0xFFFFFFFF;
$l35 = ($l1 + 65) & 0xFFFFFFFF;
$l36 = ($l1 + 33) & 0xFFFFFFFF;
$l37 = ($l1 + 1) & 0xFFFFFFFF;
$l38 = (($l9 & 1) ? 4294967294 : 4294967295) & (($l8 & 1) ? 4294967287 : 4294967291);
$l39 = ((($l12 + 8) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF;
$l40 = ((($l12 + 8) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF;
$l41 = ($l12 + 472) & 0xFFFFFFFF;
$l42 = ($l12 + 280) & 0xFFFFFFFF;
$l43 = ($l12 + 232) & 0xFFFFFFFF;
$l44 = ((($l12 + 728) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l45 = $l11 & 1;
$l46 = $l10 & 1;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l47 = $l10 & 255;
$t5 = ($l47 > 7);
if ($t5) { break 2; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l15 === $l4);
if ($t6) { continue 2; }
$l5 = ($l15 & 0xFFFFFFFF);
$l48 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l15 = $l48;
$l8 = ($l3 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8 + 904) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 !== 1);
if ($t8) { continue 1; }
do {
do {
$t9 = __loadI64((($l8 + 776) & 0xFFFFFFFF));
$l15 = $t9;
$t10 = __loadI64((($l8 + 768) & 0xFFFFFFFF));
$l5 = (int)(($l15 < -6917529027641081856));
$l49 = ($l5) ? (((($l15 >> 56) & 255)) & 31) : $t10;
$l6 = (int)(($l49 === 0));
$t11 = $l6;
if ($t11) { break 1; }
$l15 = $l48;
$t12 = ($l16 === 0);
if ($t12) { continue 3; }
$l15 = $l48;
$t13 = ($l49 !== $l16);
if ($t13) { continue 3; }
$l15 = $l48;
$l7 = ($l8 + 760) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = F21::run(($l5) ? $l7 : $t14, $l18, $l17);
$t16 = $t15;
if ($t16) { continue 3; }
$t17 = __loadI64((($l8 + 680) & 0xFFFFFFFF));
$l15 = $t17;
$t18 = __loadI64((($l8 + 672) & 0xFFFFFFFF));
$l5 = (int)(($l15 < -6917529027641081856));
$l49 = ($l5) ? (((($l15 >> 56) & 255)) & 31) : $t18;
$t19 = ($l49 === 0);
if ($t19) { break 2; }
$l15 = $l48;
$t20 = ($l49 !== $l16);
if ($t20) { continue 3; }
$l15 = $l48;
if (($addr = $l8 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t22 = F21::run(($l5) ? (($l8 + 664) & 0xFFFFFFFF) : $t21, $l18, $l17);
$t23 = $t22;
if ($t23) { continue 3; }
break 2;
} while (false);
$l15 = $l48;
if (($addr = $l8 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t24;
if (($addr = $l8 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l49 < -6917529027641081856));
$t26 = ((($l5) ? (((($l49 >> 56) & 255)) & 31) : $t25) !== $l16);
if ($t26) { continue 2; }
$t27 = ($l16 === 0);
if ($t27) { break 1; }
$l15 = $l48;
if (($addr = $l8 + 664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t29 = F21::run(($l5) ? (($l8 + 664) & 0xFFFFFFFF) : $t28, $l18, $l17);
$t30 = $t29;
if ($t30) { continue 2; }
} while (false);
do {
if (($addr = $l8 + 912) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t31;
$t32 = $l5;
if ($t32) { break 1; }
if (($addr = $l8 + 901) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$l5 = ((__shru64(8724414720, ((($t33 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
} while (false);
$l15 = $l48;
$t34 = ($l38 & $l5) & 255;
if ($t34) { continue 1; }
do {
if (($addr = $l8 + 911) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t35;
$t36 = ($l7 !== 1);
if ($t36) { break 1; }
$l6 = ($l6) ? $l13 : $l14;
if (($addr = $l8 + 892) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t37;
do {
if (($addr = $l8 + 888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t38;
$t39 = $l11;
if ($t39) { break 1; }
$l15 = $l48;
$t40 = ($l6 !== $l9);
if ($t40) { continue 3; }
break 2;
} while (false);
$l15 = $l48;
$l49 = __sub64((($l6 >= 0x80000000 ? $l6 - 0x100000000 : $l6)), (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9)));
$l50 = ($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11);
$t41 = $l49;
$l49 = __divs64($l49, $l50);
$t42 = ($t41 !== ((\is_int($v64 = $l49 * $l50) ? $v64 : __mul64($l49, $l50))));
if ($t42) { continue 2; }
$l15 = $l48;
$t43 = ($l49 < 0);
if ($t43) { continue 2; }
} while (false);
$l15 = $l48;
$t44 = (((((((((($l5 >> (1 & 31)) & 1) + ($l5 & 1)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) | ((int)((($l5 & 12) !== 0)))) !== $l47);
if ($t44) { continue 1; }
do {
do {
do {
$t45 = ($l45 === 0);
if ($t45) { break 1; }
do {
if (($addr = $l8 + 784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t46;
$t47 = ($l6 !== 1);
if ($t47) { break 1; }
__storeI328($l0 + 562, 1);
if (($addr = $l8 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 464, $t48);
} while (false);
do {
if (($addr = $l8 + 800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t49 = \ord($__bloodpdfEngineM[$addr]);
$t50 = ($t49 !== 1);
if ($t50) { break 1; }
__storeI328($l0 + 562, 1);
if (($addr = $l8 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 472, $t51);
} while (false);
if (($addr = $l8 + 902) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t52;
$t53 = $l6;
if ($t53) { break 2; }
$t54 = (($l5 & 255) !== 2);
if ($t54) { break 2; }
break 3;
} while (false);
if (($addr = $l8 + 902) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t55;
$t56 = ($l5 !== 2);
if ($t56) { break 1; }
if (($addr = $l8 + 784) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t57 = \ord($__bloodpdfEngineM[$addr]);
$t58 = ($t57 !== 1);
if ($t58) { break 2; }
if (($addr = $l8 + 800) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$t60 = ($t59 !== 1);
if ($t60) { break 2; }
if (($addr = $l8 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = $t61;
if (($addr = $l8 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $t62;
$t63 = ($l51 == $l52);
if ($t63) { break 2; }
$l5 = (($l51 > $l52)) ? 1 : 2;
} while (false);
__storeI328($l2, $l5);
} while (false);
do {
do {
if (($addr = $l8 + 906) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = ($t64 !== 1);
if ($t65) { break 1; }
__storeI328($l1, 0);
__storeI328($l0 + 558, 1);
break 2;
} while (false);
if (($addr = $l8 + 320) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
if (($addr = $l8 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t68);
if (($addr = $l8 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t69);
if (($addr = $l8 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t70);
__storeI328($l1, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37, $t71);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 8, $t72);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 16, $t73);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 23, $t74);
__storeI328($l0 + 558, 0);
} while (false);
do {
do {
if (($addr = $l8 + 907) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$t76 = ($t75 !== 1);
if ($t76) { break 1; }
__storeI328($l1 + 32, 0);
__storeI328($l0 + 559, 1);
break 2;
} while (false);
if (($addr = $l8 + 352) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$t78 = ($t77 === 0);
if ($t78) { break 1; }
if (($addr = $l8 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t79);
if (($addr = $l8 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t80);
if (($addr = $l8 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t81);
__storeI328($l1 + 32, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36, $t82);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 8, $t83);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 16, $t84);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 23, $t85);
__storeI328($l0 + 559, 0);
} while (false);
do {
do {
if (($addr = $l8 + 908) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$t87 = ($t86 !== 1);
if ($t87) { break 1; }
__storeI328($l1 + 64, 0);
__storeI328($l0 + 560, 1);
break 2;
} while (false);
if (($addr = $l8 + 384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t88 = \ord($__bloodpdfEngineM[$addr]);
$t89 = ($t88 === 0);
if ($t89) { break 1; }
if (($addr = $l8 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t90);
if (($addr = $l8 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t91);
if (($addr = $l8 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t92);
__storeI328($l1 + 64, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t93);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 8, $t94);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 16, $t95);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 23, $t96);
__storeI328($l0 + 560, 0);
} while (false);
do {
do {
if (($addr = $l8 + 909) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t97 = \ord($__bloodpdfEngineM[$addr]);
$t98 = ($t97 !== 1);
if ($t98) { break 1; }
__storeI328($l1 + 96, 0);
__storeI328($l0 + 561, 1);
break 2;
} while (false);
if (($addr = $l8 + 416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$t100 = ($t99 === 0);
if ($t100) { break 1; }
if (($addr = $l8 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t101);
if (($addr = $l8 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t102);
if (($addr = $l8 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t103);
__storeI328($l1 + 96, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34, $t104);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 8, $t105);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 16, $t106);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 23, $t107);
__storeI328($l0 + 561, 0);
} while (false);
do {
if (($addr = $l8 + 448) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = ($t108 === 0);
if ($t109) { break 1; }
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t110);
if (($addr = $l8 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t111);
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t112);
__storeI328($l1 + 128, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t113);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t114);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t115);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 23, $t116);
} while (false);
do {
if (($addr = $l8 + 480) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t117 = \ord($__bloodpdfEngineM[$addr]);
$t118 = ($t117 === 0);
if ($t118) { break 1; }
if (($addr = $l8 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t119);
if (($addr = $l8 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t120);
if (($addr = $l8 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t121);
__storeI328($l1 + 160, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32, $t122);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32 + 8, $t123);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32 + 16, $t124);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l32 + 23, $t125);
} while (false);
do {
if (($addr = $l8 + 512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t126 = \ord($__bloodpdfEngineM[$addr]);
$t127 = ($t126 === 0);
if ($t127) { break 1; }
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t128);
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t129);
if (($addr = $l8 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t130);
__storeI328($l1 + 192, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31, $t131);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31 + 8, $t132);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31 + 16, $t133);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l31 + 23, $t134);
} while (false);
do {
if (($addr = $l8 + 544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t135 = \ord($__bloodpdfEngineM[$addr]);
$t136 = ($t135 === 0);
if ($t136) { break 1; }
if (($addr = $l8 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t137);
if (($addr = $l8 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t138);
if (($addr = $l8 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t139);
__storeI328($l1 + 224, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30, $t140);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30 + 8, $t141);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30 + 16, $t142);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l30 + 23, $t143);
} while (false);
do {
if (($addr = $l8 + 576) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t144 = \ord($__bloodpdfEngineM[$addr]);
$t145 = ($t144 === 0);
if ($t145) { break 1; }
if (($addr = $l8 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t146);
if (($addr = $l8 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t147);
if (($addr = $l8 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t148);
__storeI328($l1 + 256, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29, $t149);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29 + 8, $t150);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29 + 16, $t151);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l29 + 23, $t152);
} while (false);
do {
if (($addr = $l8 + 608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t153 = \ord($__bloodpdfEngineM[$addr]);
$t154 = ($t153 === 0);
if ($t154) { break 1; }
if (($addr = $l8 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 16, $t155);
if (($addr = $l8 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44 + 8, $t156);
if (($addr = $l8 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l44, $t157);
__storeI328($l1 + 288, 1);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t158);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 8, $t159);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 16, $t160);
if (($addr = $l12 + 751) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 23, $t161);
} while (false);
do {
if (($addr = $l8 + 905) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t162 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t162;
$t163 = ($l5 === 2);
if ($t163) { break 1; }
__storeI328($l0 + 557, $l5);
} while (false);
do {
if (($addr = $l8 + 896) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t164 = \ord($__bloodpdfEngineM[$addr]);
$t165 = ($t164 !== 1);
if ($t165) { break 1; }
__storeI328($l0 + 552, 1);
if (($addr = $l8 + 897) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 553, $t166);
} while (false);
do {
if (($addr = $l8 + 903) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t167 = \ord($__bloodpdfEngineM[$addr]);
$t168 = ($t167 !== 1);
if ($t168) { break 1; }
if (($addr = $l8 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 8, $t169);
if (($addr = $l8 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t170);
if (($addr = $l8 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t171);
if (($addr = $l8 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 8, $t172);
if (($addr = $l8 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25, $t173);
if (($addr = $l8 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l25 + 8, $t174);
if (($addr = $l8 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24, $t175);
if (($addr = $l8 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 8, $t176);
} while (false);
do {
if (($addr = $l8 + 910) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t177 = \ord($__bloodpdfEngineM[$addr]);
$t178 = ($t177 !== 1);
if ($t178) { break 1; }
__storeI328($l0 + 563, 1);
} while (false);
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t179 = \ord($__bloodpdfEngineM[$addr]);
$t180 = ($t179 === 0);
if ($t180) { break 1; }
if (($addr = $l8 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t181;
$t182 = F74::run($l23, 4, 3926114385);
__storeI6432($t182, $l15);
if (($addr = $l8 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = $t183;
$t184 = F74::run($l22, 8, 3926114385);
__storeF64($t184, $l51);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t185 = ($l15 === 0);
if ($t185) { break 2; }
if (($addr = $l8 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l12 + 672) & 0xFFFFFFFF, ($t186 + $l5) & 0xFFFFFFFF, 56);
F986::run(($l12 + 672) & 0xFFFFFFFF);
$t187 = F74::run($l21, 56, 3926114385);
__copy($__bloodpdfEngineM, $t187, ($l12 + 672) & 0xFFFFFFFF, 56);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t188 = ($l46 === 0);
if ($t188) { break 1; }
if (($addr = $l8 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 512, $t189);
if (($addr = $l8 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t190;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t191 = ($l15 === 0);
if ($t191) { break 2; }
if (($addr = $l8 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l12 + 616) & 0xFFFFFFFF, ($t192 + $l5) & 0xFFFFFFFF, 56);
F986::run(($l12 + 616) & 0xFFFFFFFF);
$t193 = F74::run($l20, 56, 3926114385);
__copy($__bloodpdfEngineM, $t193, ($l12 + 616) & 0xFFFFFFFF, 56);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l8 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t194;
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t195 = ($l54 === $l53);
if ($t195) { break 2; }
if (($addr = $l8 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l12 + 8) & 0xFFFFFFFF, ($t196 + (__mul32((($l54 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF, 608);
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : __add64($l54, 1));
F1681::run(($l12 + 8) & 0xFFFFFFFF);
if (($addr = $l0 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t197;
$l6 = ($l11 + 594) & 0xFFFFFFFF;
if (($addr = $l0 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t198;
$l50 = 0;
$l5 = 4294967295;
if (($addr = $l12 + 602) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t199 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t199 & 255;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l50;
$t200 = ($l49 === $l15);
if ($t200) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l50 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t201 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t201;
$l6 = ($l6 + 608) & 0xFFFFFFFF;
$t202 = ($l7 !== $l9);
if ($t202) { continue 1; }
break;
}
if (($addr = $l12 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F876::run($t203, $t204, $t205);
__storeI64($l43 + 16, 0);
__storeI64($l43 + 8, 0);
__storeI64($l43, 0);
do {
if (($addr = $l12 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t207 = ($t206 < 1);
if ($t207) { break 1; }
F64::run($l42);
} while (false);
__storeI64($l42 + 16, 0);
__storeI64($l42 + 8, 0);
__storeI64($l42, 0);
if (($addr = $l12 + 472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t208, $t209, $t210);
__storeI64($l41 + 16, 0);
__storeI64($l41 + 8, 0);
__storeI64($l41, 0);
if (($addr = $l12 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t211;
if (($addr = $l12 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t212;
__storeI64($l40 + 8, 0);
if (($addr = $l12 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t213;
__storeI64($l40 + 16, 0);
__storeI64($l40, 0);
if (($addr = $l0 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t214;
$l50 = $l55;
$l6 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t215 = ($l50 === 0);
if ($t215) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 1200) & 0xFFFFFFFF, $l6, 56);
do {
$t216 = ($l56 !== 0);
if ($t216) { break 1; }
F986::run(($l12 + 1200) & 0xFFFFFFFF);
} while (false);
$t217 = !(($l15 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t217) { break 11; }
do {
$t218 = ($l57 !== 0);
if ($t218) { break 1; }
__storeI64($l12 + 1272, 0);
__storeI64($l12 + 1264, $l49);
__storeI32($l12 + 1260, 0);
__storeI32($l12 + 1256, $l11);
F377::run(($l12 + 1256) & 0xFFFFFFFF, $l49, $l49, 1082845905);
if (($addr = $l12 + 1256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t219;
if (($addr = $l12 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t220;
if (($addr = $l12 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t221;
__storeI64($l0 + 336, $l57);
__storeI64($l0 + 328, $l49);
__storeI32($l0 + 324, 0);
__storeI32($l0 + 320, $l11);
} while (false);
$t222 = F74::run(((($l11 + ((($l5 * 608) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF, 56, 2263002861);
__copy($__bloodpdfEngineM, $t222, ($l12 + 1200) & 0xFFFFFFFF, 56);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
$l6 = ($l6 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t223 = __loadI64(0 + 1298456);
$l50 = $t223;
$l58 = $l50 & 4294967295;
__storeI64(0 + 1298456, ((($l58 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l58 + 1) ? $v64 : __add64($l58, 1)))) | ($l50 & -4294967296));
F251::run($l7, ($l7) ? ((($l56 === 0)) ? $l55 : 0) : $l55, $l56);
__storeI6432(0 + 1298456, $l50);
if (($addr = $l12 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t224;
__storeI64($l39, 0);
if (($addr = $l12 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t225;
__storeI64($l39 + 8, 0);
if (($addr = $l12 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t226;
__storeI64($l39 + 16, 0);
if (($addr = $l19) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t227;
$l50 = $l55;
$l6 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t228 = ($l50 === 0);
if ($t228) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 728) & 0xFFFFFFFF, $l6, 472);
do {
$t229 = ($l56 !== 0);
if ($t229) { break 1; }
F1682::run(($l12 + 728) & 0xFFFFFFFF);
} while (false);
$t230 = !(($l15 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t230) { break 12; }
do {
$t231 = ($l57 !== 0);
if ($t231) { break 1; }
__storeI64($l12 + 1272, 0);
__storeI64($l12 + 1264, $l49);
__storeI32($l12 + 1260, 0);
__storeI32($l12 + 1256, $l7);
F377::run(($l12 + 1256) & 0xFFFFFFFF, $l49, $l49, 1082845905);
if (($addr = $l12 + 1256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t232;
if (($addr = $l12 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t233;
if (($addr = $l12 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t234;
__storeI64($l0 + 336, $l57);
__storeI64($l0 + 328, $l49);
__storeI32($l0 + 324, 0);
__storeI32($l0 + 320, $l7);
} while (false);
$t235 = F74::run(((($l7 + ((($l5 * 608) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF, 472, 2263002861);
__copy($__bloodpdfEngineM, $t235, ($l12 + 728) & 0xFFFFFFFF, 472);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
$l6 = ($l6 + 472) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t236 = __loadI64(0 + 1298456);
$l15 = $t236;
$l49 = $l15 & 4294967295;
__storeI64(0 + 1298456, ((($l49 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l49 + 1) ? $v64 : __add64($l49, 1)))) | ($l15 & -4294967296));
F382::run($l9, ($l9) ? ((($l56 === 0)) ? $l55 : 0) : $l55, $l56);
__storeI6432(0 + 1298456, $l15);
continue 2;
} while (false);
$t237 = F68::run($l19, 608, 1082845905);
__copy($__bloodpdfEngineM, $t237, ($l12 + 8) & 0xFFFFFFFF, 608);
continue 1;
}
} while (false);
$l15 = $l48;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l12 + 1280) & 0xFFFFFFFF;
return;
} while (false);
F45::run(501640547, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(501640547, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(541422952, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(541422952, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
