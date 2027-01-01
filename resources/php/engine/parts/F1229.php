<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1229 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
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
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l7 = ($__bloodpdfEngineG0 - 16320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l1 + 1472) & 0xFFFFFFFF;
F873::run(($l7 + 496) & 0xFFFFFFFF, $l8, $l3);
if (($addr = $l7 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t0;
__storeI64($l7 + 16240, $l9);
if (($addr = $l7 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16232, $t1);
if (($addr = $l7 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16224, $t2);
$l10 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $l3;
$t4 = !(($l11 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI32((($t5 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t6;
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
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l10 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t9 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l7 + 16192) & 0xFFFFFFFF, $l12, $l4);
F143::run(($l7 + 16160) & 0xFFFFFFFF, $l12);
F507::run(($l7 + 16128) & 0xFFFFFFFF, $l12, $l4);
if (($addr = $l12 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI64((($l12 + 1960) & 0xFFFFFFFF));
if (($addr = $l12 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = F1173::run($l2, $t10, $t11, $t12, $t13, $t14);
$l13 = $t15;
if (($addr = $l12 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t16;
$l15 = (($l14 > (0.0))) ? $l14 : (10.0);
$t17 = F116::run($l2, $l13, $l15);
$l16 = $t17;
$t18 = F117::run($l2, $l13, $l15);
$l17 = $t18;
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t19;
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t20;
$l20 = 1;
do {
do {
do {
do {
do {
do {
$t21 = F672::run($l8, $l3, 1238808);
$t22 = $t21 & 1;
if ($t22) { break 1; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t23;
$t24 = !(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t24) { break 8; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t25;
$l23 = $l3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = $l23;
$t26 = __loadI32((($l22 + ((($l24 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l23 = $t26;
$t27 = ($l23 === 4294967295);
if ($t27) { break 2; }
do {
$t28 = F483::run($l8, $l23, 1238616);
$t29 = (($t28 & 1) === 0);
if ($t29) { break 1; }
$t30 = F672::run($l8, $l23, 1238808);
$t31 = (($t30 & 1) === 0);
if ($t31) { break 1; }
$l25 = 4294967295;
do {
$t32 = !(($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t32) { break 1; }
$l26 = 4;
$l27 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = 4294967295;
$t33 = __loadI32((((($l22 + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l26) & 0xFFFFFFFF));
$l27 = $t33;
$t34 = ($l27 === 4294967295);
if ($t34) { break 2; }
$t35 = !(($l27 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t35) { break 14; }
$l26 = 8;
$t36 = __loadI328U((((($l22 + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t37 = ($t36 !== 1);
if ($t37) { continue 1; }
$l25 = $l27;
$t38 = F483::run($l8, $l27, 1245624);
$t39 = (($t38 & 1) === 0);
if ($t39) { continue 1; }
break;
}
} while (false);
$t40 = ($l24 !== $l25);
if ($t40) { break 4; }
} while (false);
$t41 = (($l23 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t41) { continue 1; }
break;
}
F48::run(569605648, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 3014) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = $t42;
if ($t43) { break 2; }
$l23 = 4293616421;
break 3;
} while (false);
$l28 = 4278190080;
__storeI32($l7 + 1828, 4278190080);
$l25 = 1299609206;
$l23 = 4290290580;
$l27 = ($l12 + 3028) & 0xFFFFFFFF;
$t44 = F104::run($l27, ($l7 + 1828) & 0xFFFFFFFF);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 3; }
$l29 = 84;
$l30 = 21504;
$l24 = 5505024;
break 5;
} while (false);
if (($addr = $l12 + 3015) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t46;
} while (false);
if (($addr = $l12 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t47;
$l28 = $l24 & 4278190080;
$l25 = 4285953654;
$l20 = 0;
break 2;
} while (false);
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t48;
$l28 = $l24 & 4278190080;
} while (false);
$l30 = $l24;
$l29 = $l24;
} while (false);
$l26 = 255;
$l31 = (($l29 & 255) | (($l30 & 65280) | ($l24 & 16711680))) | $l28;
__storeI32($l7 + 16124, $l31);
do {
do {
$t49 = ($l20 === 0);
if ($t49) { break 1; }
$l32 = 1299609206;
$l27 = 4290290580;
break 2;
} while (false);
$l32 = 4285953654;
do {
if (($addr = $l12 + 3014) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$t51 = $t50;
if ($t51) { break 1; }
$l27 = 4294931712;
break 2;
} while (false);
$l26 = 255;
if (($addr = $l12 + 3015) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t52;
$t53 = (((int)(((((((float)($l27 & 255)) * (0.2126)) + (((float)(($l27 >> (8 & 31)) & 255)) * (0.7152))) + (((float)(($l27 >> (16 & 31)) & 255)) * (0.0722))) > (180.0)))) === 0);
if ($t53) { break 1; }
$l26 = 0;
} while (false);
$t54 = F1342::run($l2, $l13, $l15);
$l33 = $t54;
$t55 = F63::run(1238424, ($l7 + 16224) & 0xFFFFFFFF);
$l22 = $t55;
do {
$t56 = ($l9 < 1);
if ($t56) { break 1; }
F64::run(($l7 + 16224) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
$t57 = $l22;
if ($t57 === 0) { break 1; } elseif ($t57 === 1) { break 2; } elseif ($t57 === 2) { break 3; } elseif ($t57 === 3) { break 4; } else { break 5; }
} while (false);
F666::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1246128);
if (($addr = $l7 + 520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$t59 = $t58;
if ($t59) { break 21; }
$l21 = 0;
$l9 = 4;
$l22 = 0;
$l34 = 1050532;
break 22;
} while (false);
$t60 = F1365::run($l8, $l3, 1238760, 20);
$l27 = $t60;
$t61 = F1365::run($l8, $l3, 1238880, 2);
$l22 = $t61;
$t62 = F1174::run($l2, $l13, $l12);
$l35 = $t62;
if (($addr = $l7 + 16192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t63;
if (($addr = $l7 + 16208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t64;
if (($addr = $l7 + 16200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t65;
if (($addr = $l7 + 16216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l33 = $t66;
if (($addr = $l12 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$t70 = F1184::run($l2, $l13, 1243920, $l15, $t67, $t68, $t69);
$l37 = $t70;
$l38 = (float)$l22;
$l39 = (($l36 > (0.0))) ? $l36 : (1.5);
$l40 = (($l14 > (0.0))) ? $l14 : (1.5);
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = (($l17 > (0.0))) ? $l17 : (1.5);
$l42 = (($l33 > (0.0))) ? $l33 : (1.5);
$l14 = $l37 * (1.3333333333333333);
$l36 = $t71 + ($t72 + ($l41 + ($l42 + ((((\floor((((($l14 > (1.0))) ? $l14 : (($l15 * (1.3333333333333333)) * (0.6))) + (0.5)))) * ((float)$l27)) + (15.0)) * (0.75)))));
$t73 = ($l36 < $l4);
if ($t73) { break 12; }
$t74 = ($l4 != $l4);
if ($t74) { break 12; }
$l14 = $l4;
$t75 = ($l36 != $l4);
if ($t75) { break 13; }
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l36))[1]))))[1];
break 13;
} while (false);
$t76 = F672::run($l8, $l3, 1243896);
$l43 = $t76;
$t77 = F1365::run($l8, $l3, 1244088, 0);
$l44 = $t77;
__storeI64($l7 + 4408, 0);
__storeI64($l7 + 4400, 0);
__storeI64($l7 + 4392, 0);
__storeI64($l7 + 4372, 0);
__storeI32($l7 + 4368, 1097352);
__storeI64($l7 + 4380, 0);
__storeI32($l7 + 4388, 0);
__storeI64($l7 + 4348, 0);
__storeI32($l7 + 4344, 1097352);
__storeI64($l7 + 4356, 0);
__storeI32($l7 + 4364, 0);
$l27 = 4294967295;
do {
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t78;
$t79 = !(($l11 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t79) { break 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t81 = __loadI32((((($t80 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l27 = $t81;
} while (false);
break 16;
} while (false);
$t82 = F2433::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 20.0, 120.0);
$l14 = $t82;
$t83 = F2433::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 4.5, 12.0);
$l4 = $t83;
F2219::run(($l7 + 480) & 0xFFFFFFFF, $l8, $l3, 1238904);
if (($addr = $l7 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t84;
if (($addr = $l7 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t85;
F2219::run(($l7 + 464) & 0xFFFFFFFF, $l8, $l3, 1238928);
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t86;
$l15 = 0.0;
do {
$l36 = (($l4 < (4.5))) ? $l4 : (4.5);
$l35 = ($l4 - $l36) * (0.5);
$t87 = (((int)(($l35 >= (0.0)))) === 0);
if ($t87) { break 1; }
$l15 = $l35;
$t88 = ($l35 != (0.0));
if ($t88) { break 1; }
$l15 = 0.0;
} while (false);
if (($addr = $l7 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t89;
__storeF64($l7 + 2552, $l36);
__storeF64($l7 + 2544, $l14);
__storeF64($l7 + 2536, $l15);
__storeI64($l7 + 2528, 0);
__storeI64($l7 + 2504, 0);
__storeI64($l7 + 2512, 0);
__storeI64($l7 + 2520, 0);
$l17 = $l36 * (0.5);
F1396::run(($l7 + 2504) & 0xFFFFFFFF, 0.0, $l15, $l14, $l36, $l17, 4293914607);
$t90 = ($l21 === 1);
if ($t90) { break 13; }
break 12;
} while (false);
$t91 = F2433::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 20.0, 100.0);
$l15 = $t91;
$t92 = F2433::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 4.5, 12.0);
$l4 = $t92;
F2219::run(($l7 + 104) & 0xFFFFFFFF, $l8, $l3, 1238448);
if (($addr = $l7 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t93;
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t94;
F2219::run(($l7 + 88) & 0xFFFFFFFF, $l8, $l3, 1238904);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t95;
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t96;
F2219::run(($l7 + 72) & 0xFFFFFFFF, $l8, $l3, 1238928);
$l37 = 0.0;
$l14 = (($l21 === 0)) ? (0.0) : $l14;
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($t98 === 0)) ? $l14 : $t97;
$l35 = $l14;
do {
$l36 = (($l9 === 0)) ? (1.0) : $l36;
$t99 = ($l14 > $l36);
if ($t99) { break 1; }
$l35 = $l14;
$t100 = ($l36 != $l36);
if ($t100) { break 1; }
$l35 = $l36;
$t101 = ($l14 != $l36);
if ($t101) { break 1; }
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l36))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
$t102 = F372::run($l5, $l14, $l35);
$l5 = $t102;
do {
$t103 = (((int)(($l36 > $l14))) === 0);
if ($t103) { break 1; }
$t104 = F372::run(__fdiv(($l5 - $l14), ($l36 - $l14)), 0.0, 1.0);
$l37 = $t104;
} while (false);
F2219::run(($l7 + 56) & 0xFFFFFFFF, $l8, $l3, 1238856);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = F372::run((($t106 === 0)) ? $l14 : $t105, $l14, $l36);
$l35 = $t107;
F2219::run(($l7 + 40) & 0xFFFFFFFF, $l8, $l3, 1238568);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t110 = F372::run((($t109 === 0)) ? $l36 : $t108, $l35, $l36);
$l17 = $t110;
F2219::run(($l7 + 24) & 0xFFFFFFFF, $l8, $l3, 1238544);
do {
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = F372::run((($t112 === 0)) ? (($l14 + $l36) * (0.5)) : $t111, $l14, $l36);
$l14 = $t113;
$t114 = (((int)(($l14 < $l35))) === 0);
if ($t114) { break 1; }
$t115 = ($l5 <= $l35);
if ($t115) { break 8; }
$t116 = (((int)(($l5 <= $l17))) === 0);
if ($t116) { break 6; }
break 7;
} while (false);
$t117 = ($l14 > $l17);
if ($t117) { break 4; }
$l22 = (($l5 >= $l35)) ? ((($l5 <= $l17)) ? 4279270416 : 4278237695) : 4278237695;
break 8;
} while (false);
F48::run(569605648, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(569605648, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(569605648, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t118 = ($l5 >= $l17);
if ($t118) { break 3; }
$t119 = ($l5 >= $l35);
if ($t119) { break 2; }
} while (false);
$l22 = 4278270936;
break 3;
} while (false);
$l22 = 4278237695;
break 2;
} while (false);
$l22 = 4279270416;
} while (false);
$l17 = 0.0;
$l14 = 0.0;
do {
$l36 = (($l4 < (4.5))) ? $l4 : (4.5);
$l35 = ($l4 - $l36) * (0.5);
$t120 = (((int)(($l35 >= (0.0)))) === 0);
if ($t120) { break 1; }
$l14 = $l35;
$t121 = ($l35 != (0.0));
if ($t121) { break 1; }
$l14 = 0.0;
} while (false);
__storeF64($l7 + 2496, $l36);
__storeF64($l7 + 2488, $l15);
__storeF64($l7 + 2480, $l14);
__storeI64($l7 + 2472, 0);
__storeI64($l7 + 2448, 0);
__storeI64($l7 + 2456, 0);
__storeI64($l7 + 2464, 0);
F2384::run(($l7 + 2448) & 0xFFFFFFFF);
F2385::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, 0.0);
F2385::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 2472) & 0xFFFFFFFF, $l36 * (0.5));
__storeI64($l7 + 528, 4607182418800017408);
__storeI328($l7 + 520, 5);
F922::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF);
F1396::run(($l7 + 2448) & 0xFFFFFFFF, 0.0, $l14, $l15, $l36, 0.0, 4293914607);
__storeI328($l7 + 2232, 0);
__storeI328($l7 + 1832, 0);
__storeI328($l7 + 2152, 0);
__storeI328($l7 + 2312, 0);
__storeI328($l7 + 1992, 0);
$l26 = ($l7 + 2352) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l26, 0, 48);
__storeI32($l7 + 2439, 0);
__storeI64($l7 + 2432, 0);
__storeI3216($l7 + 2443, 0);
__storeI64($l7 + 2400, 4607182418800017408);
__storeI328($l7 + 2445, 0);
__storeI64($l7 + 2424, 4607182418800017408);
__storeI64($l7 + 2416, 4607182418800017408);
__storeI64($l7 + 2408, 0);
__storeI328($l7 + 2442, 1);
__storeI32($l7 + 2433, 1299609206);
__storeI328($l7 + 2432, 1);
F75::run(($l7 + 8) & 0xFFFFFFFF, 0, 4, 0, 56, 1139211297);
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t122;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t123;
__storeF64($l27 + 16, $l14);
__storeI64($l27 + 8, 0);
__storeI328($l27, 0);
__storeI328((($l27 + 224) & 0xFFFFFFFF), 3);
$l35 = $l36 + $l14;
__storeF64((($l27 + 184) & 0xFFFFFFFF), $l35);
__storeI64((($l27 + 176) & 0xFFFFFFFF), 0);
__storeI328((($l27 + 168) & 0xFFFFFFFF), 1);
__storeF64((($l27 + 128) & 0xFFFFFFFF), $l35);
__storeF64((($l27 + 120) & 0xFFFFFFFF), $l15);
__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l27 + 72) & 0xFFFFFFFF), $l14);
__storeF64((($l27 + 64) & 0xFFFFFFFF), $l15);
__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
__storeI64($l7 + 2360, 5);
__storeI32($l7 + 2356, 0);
__storeI64($l7 + 2368, $l21);
__storeI32($l7 + 2352, $l27);
do {
$l35 = $l15 + (-1.5);
$t124 = (((int)(($l35 >= (0.0)))) === 0);
if ($t124) { break 1; }
$l17 = $l35;
$t125 = ($l35 != (0.0));
if ($t125) { break 1; }
$l17 = 0.0;
} while (false);
$l5 = $l14 + (0.75);
$l33 = 0.0;
$l16 = 0.0;
do {
$l14 = $l36 + (-1.5);
$t126 = (((int)(($l14 >= (0.0)))) === 0);
if ($t126) { break 1; }
$l16 = $l14;
$t127 = ($l14 != (0.0));
if ($t127) { break 1; }
$l16 = 0.0;
} while (false);
F1768::run($l26, 0.75, $l5, $l17, $l16);
F1397::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 1832) & 0xFFFFFFFF);
__storeI328($l7 + 520, 6);
F922::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 520) & 0xFFFFFFFF);
F2386::run(($l7 + 2448) & 0xFFFFFFFF);
do {
$l36 = ($l15 * (1.3333333333333333)) + (-2.0);
$t128 = (((int)(($l36 >= (0.0)))) === 0);
if ($t128) { break 1; }
$l33 = $l36;
$t129 = ($l36 != (0.0));
if ($t129) { break 1; }
$l33 = 0.0;
} while (false);
$l17 = \floor((($l37 * $l33) + (0.25)));
$l36 = 1.0;
do {
$t130 = ($l14 < (1.0));
if ($t130) { break 1; }
$l36 = $l14;
$t131 = ($l14 != (1.0));
if ($t131) { break 1; }
$l36 = 1.0;
} while (false);
$l17 = $l17 * (0.75);
$l14 = 0.0;
do {
$t132 = (((int)(($l35 >= (0.0)))) === 0);
if ($t132) { break 1; }
$l14 = $l35;
$t133 = ($l35 != (0.0));
if ($t133) { break 1; }
$l14 = 0.0;
} while (false);
__storeF64($l7 + 1216, $l14);
__storeF64($l7 + 1208, $l5);
__storeI64($l7 + 1200, 4604930618986332160);
__storeF64($l7 + 1224, $l36);
F2383::run(($l7 + 2448) & 0xFFFFFFFF, ($l7 + 1200) & 0xFFFFFFFF, $l36 * (0.5), $l17, $l22);
F1109::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l15, $l4, ($l7 + 2448) & 0xFFFFFFFF, $l6);
break 11;
} while (false);
$l14 = $l36;
} while (false);
$t134 = F2433::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 30.0, $l14);
$l33 = $t134;
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t137 = F2433::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 16.0, (((($l35 * $l38) + $l40) + $l39) + $t135) + $t136);
$l37 = $t137;
$t138 = F2434::run($l12, $l20);
$l34 = $t138;
$t139 = (($l34 & 1) === 0);
if ($t139) { break 5; }
F2435::run(($l7 + 7816) & 0xFFFFFFFF, $l1, $l10, 1);
break 6;
} while (false);
$l35 = $l36;
do {
$l5 = (\floor(((($l14 * (1.3333333333333333)) * (0.2)) + (0.5)))) * (0.75);
$t140 = ($l36 > $l5);
if ($t140) { break 1; }
$l35 = $l36;
$t141 = ($l5 != $l5);
if ($t141) { break 1; }
do {
$t142 = ($l36 == $l5);
if ($t142) { break 1; }
$l35 = $l5;
break 2;
} while (false);
$l35 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l36))[1]))))[1];
} while (false);
do {
do {
$t143 = ($l35 < $l14);
if ($t143) { break 1; }
$t144 = ($l14 != $l14);
if ($t144) { break 1; }
$l5 = $l14;
$t145 = ($l35 != $l14);
if ($t145) { break 2; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l35))[1]))))[1];
break 2;
} while (false);
$l5 = $l35;
} while (false);
F1396::run(($l7 + 2504) & 0xFFFFFFFF, 0.0, $l15, $l5, $l36, $l17, $l27);
break 2;
} while (false);
$l5 = 0.001;
do {
$l35 = (($l9 === 0)) ? (1.0) : (\unpack('e', \pack('q', $l11))[1]);
$t146 = ($l35 < (0.001));
if ($t146) { break 1; }
$t147 = ($l35 != $l35);
if ($t147) { break 1; }
$l5 = $l35;
$t148 = ($l35 != (0.001));
if ($t148) { break 1; }
$l5 = 0.001;
} while (false);
$t149 = F372::run(__fdiv((\unpack('e', \pack('q', $l45))[1]), $l5), 0.0, 1.0);
F2383::run(($l7 + 2504) & 0xFFFFFFFF, ($l7 + 2528) & 0xFFFFFFFF, $l17, (\floor(((($l14 * (1.3333333333333333)) * $t149) + (1.0E-9)))) * (0.75), $l27);
} while (false);
$l33 = 1.0;
$l35 = 1.0;
do {
$l5 = $l14 + (-0.75);
$t150 = ($l5 < (1.0));
if ($t150) { break 1; }
$l35 = 1.0;
$t151 = ($l5 != $l5);
if ($t151) { break 1; }
$l35 = $l5;
$t152 = ($l5 != (1.0));
if ($t152) { break 1; }
$l35 = 1.0;
} while (false);
do {
$l36 = $l36 + (-0.75);
$t153 = ($l36 < (1.0));
if ($t153) { break 1; }
$l33 = $l36;
$t154 = ($l36 != (1.0));
if ($t154) { break 1; }
$l33 = 1.0;
} while (false);
$l15 = $l15 + (0.375);
$l36 = 0.0;
do {
$l5 = $l17 + (-0.375);
$t155 = (((int)(($l5 >= (0.0)))) === 0);
if ($t155) { break 1; }
$l36 = $l5;
$t156 = ($l5 != (0.0));
if ($t156) { break 1; }
$l36 = 0.0;
} while (false);
F2436::run(($l7 + 2504) & 0xFFFFFFFF, 0.375, $l15, $l35, $l33, $l36, 2155247222);
F1109::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l4, ($l7 + 2504) & 0xFFFFFFFF, $l6);
break 6;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t157 = ($l27 === 4294967295);
if ($t157) { break 1; }
$l9 = $l27;
$t158 = !(($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t158) { break 4; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = (($l27 * 28) & 0xFFFFFFFF);
$t160 = __loadI328U((((($t159 + $l25) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t161 = ($t160 !== 1);
if ($t161) { break 7; }
do {
$t162 = F483::run($l8, $l27, 1247760);
$t163 = $t162 & 1;
if ($t163) { break 1; }
$t164 = F483::run($l8, $l27, 1248480);
$t165 = (($t164 & 1) === 0);
if ($t165) { break 8; }
} while (false);
do {
$t166 = F483::run($l8, $l27, 1248480);
$l23 = $t166 & 1;
$t167 = $l23;
if ($t167) { break 1; }
$l26 = $l27;
break 3;
} while (false);
F666::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l27, 1246296);
do {
do {
if (($addr = $l7 + 520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t168 = \ord($__bloodpdfEngineM[$addr]);
$t169 = ($t168 === 1);
if ($t169) { break 1; }
$l21 = 0;
$l22 = 0;
$l26 = 1097352;
$l11 = 0;
break 2;
} while (false);
if (($addr = $l7 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t170;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t171;
if (($addr = $l7 + 532) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t172;
if (($addr = $l7 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t173;
} while (false);
__storeI64($l7 + 1528, $l11);
__storeI64($l7 + 1520, $l21);
__storeI32($l7 + 1516, $l22);
__storeI32($l7 + 1512, $l26);
F65::run(($l7 + 440) & 0xFFFFFFFF, ($l7 + 1512) & 0xFFFFFFFF);
if (($addr = $l7 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t174;
__storeI64($l7 + 4336, $l21);
if (($addr = $l7 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t175;
__storeI64($l7 + 4328, $l11);
if (($addr = $l7 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4320, $t176);
do {
if (($addr = $l7 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t178 = ($t177 < 1);
if ($t178) { break 1; }
F64::run(($l7 + 1512) & 0xFFFFFFFF);
} while (false);
do {
do {
$t179 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l11) === 0);
if ($t179) { break 1; }
$t180 = F68::run(($l7 + 4392) & 0xFFFFFFFF, 32, 1139211297);
$l22 = $t180;
__storeI328($l22 + 26, 0);
__storeI3216($l22 + 24, 256);
if (($addr = $l7 + 4336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t181);
if (($addr = $l7 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t182);
if (($addr = $l7 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t183);
break 2;
} while (false);
$t184 = ($l21 < 1);
if ($t184) { break 1; }
F64::run(($l7 + 4320) & 0xFFFFFFFF);
} while (false);
$l26 = 4294967295;
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t186 = !(($l9 ^ \PHP_INT_MIN) < ($t185 ^ \PHP_INT_MIN));
if ($t186) { break 2; }
$l34 = 4;
$l22 = 0;
break 3;
} while (false);
do {
$t187 = ($l43 ^ 4294967295) & ((int)(($l44 < 2)));
if ($t187) { break 1; }
do {
if (($addr = $l7 + 4360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t189 = ($t188 < 1);
if ($t189) { break 1; }
F64::run(($l7 + 4344) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 4384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t191 = ($t190 < 1);
if ($t191) { break 1; }
F64::run(($l7 + 4368) & 0xFFFFFFFF);
} while (false);
$l14 = 24.0;
if (($addr = $l12 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t193 = __loadI64((($l12 + 1960) & 0xFFFFFFFF));
if (($addr = $l12 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t194 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t196 = F1173::run($l2, $t192, $t193, 700, $t194, $t195);
$l34 = $t196;
if (($addr = $l7 + 4400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t197;
$l21 = $l45;
if (($addr = $l7 + 4392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t198;
$l27 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t199 = ($l21 === 0);
if ($t199) { break 2; }
$t200 = __loadI328U((($l27 + 26) & 0xFFFFFFFF));
$t201 = __loadI328U((($l27 + 25) & 0xFFFFFFFF));
if (($addr = $l12 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t203 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t204 = \ord($__bloodpdfEngineM[$addr]);
$t205 = F1184::run($l2, ($t201) ? $l34 : $l13, $l27, $l15, $t202, $t203, $t204);
$l36 = ((($t200) ? (15.0) : (1.5)) + $t205) + (1.5);
$l14 = (($l36 > $l14)) ? $l36 : $l14;
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l12 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4288, $t206);
if (($addr = $l12 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4280, $t207);
if (($addr = $l12 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4272, $t208);
if (($addr = $l12 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4248, $t209);
if (($addr = $l12 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4256, $t210);
if (($addr = $l12 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4264, $t211);
do {
do {
$t212 = F2434::run($l12, $l20);
$l25 = $t212;
$t213 = (($l25 & 1) === 0);
if ($t213) { break 1; }
F2435::run(($l7 + 4232) & 0xFFFFFFFF, $l1, $l10, 0);
break 2;
} while (false);
F1935::run(($l7 + 4232) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4294967295, $l32, 1.5, 1);
} while (false);
if (($addr = $l7 + 4240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t214;
if (($addr = $l7 + 4232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t215;
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t216;
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t217;
F508::run(($l7 + 304) & 0xFFFFFFFF, ($l7 + 4272) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t218;
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t219;
$l35 = $l37 + $l46;
do {
do {
if (($addr = $l7 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t221 = ($t220 !== 1);
if ($t221) { break 1; }
$l40 = 24.0;
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t222;
$l14 = \unpack('e', \pack('q', $l21))[1];
$t223 = ($l14 < (24.0));
if ($t223) { break 2; }
$t224 = ($l14 != $l14);
if ($t224) { break 2; }
$l40 = $l14;
$t225 = ($l14 != (24.0));
if ($t225) { break 2; }
$l40 = \unpack('e', \pack('q', ($l21 & 4627448617123184640)))[1];
break 2;
} while (false);
$l36 = 46.5;
do {
$l14 = $l14 + (11.25);
$t226 = ($l14 < (46.5));
if ($t226) { break 1; }
$t227 = ($l14 != $l14);
if ($t227) { break 1; }
$l36 = $l14;
$t228 = ($l14 != (46.5));
if ($t228) { break 1; }
$l36 = 46.5;
} while (false);
$l40 = $l35 + $l36;
$t229 = ($l40 < $l4);
if ($t229) { break 1; }
$t230 = ($l4 != $l4);
if ($t230) { break 1; }
do {
$t231 = ($l40 == $l4);
if ($t231) { break 1; }
$l40 = $l4;
break 2;
} while (false);
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
} while (false);
$l23 = ($l44) ? $l44 : 4;
$l14 = $l33 + (0.75);
$l36 = $l17 + $l41;
F508::run(($l7 + 288) & 0xFFFFFFFF, ($l7 + 4248) & 0xFFFFFFFF, $l5);
do {
do {
if (($addr = $l7 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t233 = ($t232 !== 1);
if ($t233) { break 1; }
$l33 = $l14;
if (($addr = $l7 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t234;
$l4 = \unpack('e', \pack('q', $l21))[1];
$t235 = ($l14 > $l4);
if ($t235) { break 2; }
$l33 = $l14;
$t236 = ($l4 != $l4);
if ($t236) { break 2; }
$l33 = $l4;
$t237 = ($l14 != $l4);
if ($t237) { break 2; }
$l33 = \unpack('e', \pack('q', ($l21 & (\unpack('q', \pack('e', $l14))[1]))))[1];
break 2;
} while (false);
$l33 = ($l14 * ((float)$l23)) + $l36;
} while (false);
$l42 = 0.0;
$l39 = 0.0;
do {
$l4 = $l40 - $l35;
$t238 = (((int)(($l4 >= (0.0)))) === 0);
if ($t238) { break 1; }
$l39 = $l4;
$t239 = ($l4 != (0.0));
if ($t239) { break 1; }
$l39 = 0.0;
} while (false);
$l21 = $l23;
do {
$l36 = $l33 - $l36;
$t240 = (((int)(($l36 >= (0.0)))) === 0);
if ($t240) { break 1; }
$l42 = $l36;
$t241 = ($l36 != (0.0));
if ($t241) { break 1; }
$l42 = 0.0;
} while (false);
__storeI64($l7 + 4208, 0);
__storeI64($l7 + 4216, 0);
__storeI64($l7 + 4224, 0);
$l36 = (\floor(((__fdiv($l39, (0.75))) + (1.0E-6)))) * (0.75);
$l27 = ((int)((($l21 ^ \PHP_INT_MIN) < ($l45 ^ \PHP_INT_MIN)))) & ((int)(($l36 > (19.25))));
if (($addr = $l1 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t242;
do {
$l22 = $l25 & 1;
$t243 = ($l22 === 0);
if ($t243) { break 1; }
F2230::run(($l7 + 4208) & 0xFFFFFFFF, $l35 + $l36, $l33, 0.75, $l32);
} while (false);
$l4 = $l36 + (-11.25);
$l35 = ($l22) ? $l17 : (0.0);
$l5 = ($l22) ? $l37 : (0.0);
do {
$t244 = ($l27 === 0);
if ($t244) { break 1; }
$l47 = ($l5 + $l36) + (-11.25);
F2384::run(($l7 + 4208) & 0xFFFFFFFF);
do {
do {
$t245 = $l25 & 1;
if ($t245) { break 1; }
$l48 = $l42 + (0.375);
break 2;
} while (false);
__storeF64($l7 + 1464, $l17);
__storeF64($l7 + 1456, $l37);
$l48 = $l42 + (0.375);
__storeF64($l7 + 1480, $l48);
__storeF64($l7 + 1472, $l36 + (0.375));
F2385::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1456) & 0xFFFFFFFF, 1.125);
} while (false);
__storeF64($l7 + 1448, $l48);
__storeI64($l7 + 1440, 4622733911263281152);
__storeF64($l7 + 1432, $l35);
__storeF64($l7 + 1424, $l47);
F2385::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1424) & 0xFFFFFFFF, 0.0);
F2413::run(($l7 + 4208) & 0xFFFFFFFF, $l47, $l35, 11.625, $l48, 4294638330);
F2413::run(($l7 + 4208) & 0xFFFFFFFF, $l47, $l35, 0.75, $l42, 4293454056);
F1396::run(($l7 + 4208) & 0xFFFFFFFF, ($l47 + (11.25)) + (-0.75), $l35, 0.75, $l42, 0.0, 4293783021);
$l48 = 1.0;
do {
$l49 = (__fdiv($l42, (0.75))) + (-8.0);
$t246 = ($l49 < (1.0));
if ($t246) { break 1; }
$l48 = $l49;
$t247 = ($l49 != (1.0));
if ($t247) { break 1; }
$l48 = 1.0;
} while (false);
$l49 = 8.0;
do {
$l48 = (\floor((($l48 * (__fdiv(((float)$l23), (__u64tof($l45))))) + (0.5)))) * (0.75);
$t248 = ($l48 < (8.0));
if ($t248) { break 1; }
$t249 = ($l48 != $l48);
if ($t249) { break 1; }
$l49 = $l48;
$t250 = ($l48 != (8.0));
if ($t250) { break 1; }
$l49 = 8.0;
} while (false);
F1396::run(($l7 + 4208) & 0xFFFFFFFF, $l47 + (3.0), $l35 + (2.25), 6.0, $l49, 3.0, 973078528);
F2386::run(($l7 + 4208) & 0xFFFFFFFF);
} while (false);
$l4 = ($l27) ? $l4 : $l36;
do {
$t251 = (($l25 & 1) === 0);
if ($t251) { break 1; }
F2384::run(($l7 + 4208) & 0xFFFFFFFF);
__storeF64($l7 + 1416, $l42);
__storeF64($l7 + 1408, $l36);
__storeF64($l7 + 1400, $l17);
__storeF64($l7 + 1392, $l37);
F2385::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1392) & 0xFFFFFFFF, 0.75);
__storeF64($l7 + 1384, $l42);
__storeF64($l7 + 1376, $l4);
__storeF64($l7 + 1368, $l17);
__storeF64($l7 + 1360, $l37);
F2385::run(($l7 + 4208) & 0xFFFFFFFF, ($l7 + 1360) & 0xFFFFFFFF, 0.0);
} while (false);
$l32 = ($l1 + 1752) & 0xFFFFFFFF;
F1396::run(($l7 + 4208) & 0xFFFFFFFF, $l5 + (-0.75), $l35 + (-0.75), $l4 + (0.75), $l42 + (1.5), 0.0, 4294967295);
$l11 = ((($l45 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN))) ? $l45 : $l21;
$l21 = 0;
$l28 = (($l29 & 255) | (($l30 & 65280) | ($l24 & 16711680))) ? $l31 : ((($l28 !== 4278190080)) ? $l31 : 4279242768);
$l24 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t252 = ($l11 === $l21);
if ($t252) { break 3; }
$l36 = $l14 * (__u64tof($l21));
$l27 = ($l26 + $l22) & 0xFFFFFFFF;
$t253 = __loadI328U((($l27 + 26) & 0xFFFFFFFF));
$l23 = $t253;
do {
$t254 = __loadI328U((($l27 + 24) & 0xFFFFFFFF));
$t255 = __loadI328U((($l27 + 25) & 0xFFFFFFFF));
$l8 = $t255;
$l12 = ($t254 & ($l8 ^ 1)) & 1;
$t256 = ($l12 === 0);
if ($t256) { break 1; }
F1396::run(($l7 + 4208) & 0xFFFFFFFF, $l5, $l35 + $l36, $l4, $l14, 0.0, 4291743438);
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l22 = ($l22 + 32) & 0xFFFFFFFF;
$t257 = __loadI64((($l27 + 16) & 0xFFFFFFFF));
$l9 = $t257;
$t258 = __loadI64((($l27 + 8) & 0xFFFFFFFF));
$t259 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t258) === 0);
if ($t259) { continue 1; }
break;
}
__storeI32($l7 + 4204, ($l20) ? $l31 : (($l12) ? $l28 : $l31));
$t260 = F126::run($l2, $l32, ($l8 & 1) ? $l34 : $l13, ((($l26 + $l22) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF, $l15, ($l7 + 4204) & 0xFFFFFFFF, (($l23 & 1) ? (15.0) : (1.5)) + $l37, $l16 + ($l36 + $l17), $l38, 0.0, 1, $l19, $l18, 0);
$l24 = (($l24 & 65535) + 1) & 0xFFFFFFFF;
$t261 = (($l24 & 65535) === $l24);
if ($t261) { continue 1; }
break;
}
F45::run(569605648, 2748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l7 + 4408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F430::run($l26, $l45, $t262);
$t263 = $l25 & 1;
if ($t263) { break 5; }
__storeI64($l7 + 4192, 0);
__storeI64($l7 + 4184, 0);
__storeI64($l7 + 4176, 0);
__storeI64($l7 + 4168, 0);
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4136, $t264);
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4144, $t265);
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4152, $t266);
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4160, $t267);
break 6;
} while (false);
do {
do {
do {
if (($addr = $l7 + 4384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t268;
if (($addr = $l7 + 4376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t270 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t269) === 0);
if ($t270) { break 1; }
$l27 = ($l7 + 4368) & 0xFFFFFFFF;
if (($addr = $l7 + 4360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 < 1);
if ($t272) { break 3; }
$l22 = ($l7 + 4344) & 0xFFFFFFFF;
break 2;
} while (false);
$l27 = ($l7 + 4344) & 0xFFFFFFFF;
$t273 = ($l21 < 1);
if ($t273) { break 2; }
$l22 = ($l7 + 4368) & 0xFFFFFFFF;
} while (false);
F64::run($l22);
} while (false);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t274;
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t275;
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4024, $t276);
__storeI64($l7 + 4016, $l9);
__storeI64($l7 + 4008, $l21);
if (($addr = $l12 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t278 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t279 = \ord($__bloodpdfEngineM[$addr]);
$t280 = F1184::run($l2, $l13, 1244232, $l15, $t277, $t278, $t279);
$l35 = $t280 * (4.0);
$l21 = 0;
if (($addr = $l12 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t282 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t283 = \ord($__bloodpdfEngineM[$addr]);
$t284 = F1184::run($l2, $l13, ($l7 + 4008) & 0xFFFFFFFF, $l15, $t281, $t282, $t283);
$l14 = $t284;
if (($addr = $l7 + 4392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t285;
if (($addr = $l7 + 4400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t286;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = ((($l21 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t287 = ($l9 === $l21);
if ($t287) { break 2; }
do {
$l22 = ($l26 + $l27) & 0xFFFFFFFF;
$t288 = __loadI328U((($l22 + 25) & 0xFFFFFFFF));
$t289 = $t288;
if ($t289) { break 1; }
$t290 = __loadI328U((($l22 + 26) & 0xFFFFFFFF));
if (($addr = $l12 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t292 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t293 = \ord($__bloodpdfEngineM[$addr]);
$t294 = F1184::run($l2, $l13, $l22, $l15, $t291, $t292, $t293);
$l36 = (($t290) ? $l35 : (0.0)) + $t294;
$t295 = ($l36 > $l14);
if ($t295) { break 4; }
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l27 = ($l27 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 4408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F430::run($l26, $l9, $t296);
if (($addr = $l7 + 16192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t297;
if (($addr = $l7 + 16208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t298;
F508::run(($l7 + 376) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 16216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t299;
$l40 = (($l36 > (3.0))) ? $l36 : (3.0);
if (($addr = $l7 + 16200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t300;
$l39 = (($l36 > (12.375))) ? $l36 : (12.375);
do {
do {
if (($addr = $l7 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t302 = ($t301 === 1);
if ($t302) { break 1; }
$l36 = 23.25;
do {
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t304 = $l39 + ($l14 + $l40);
$l14 = $t303;
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t305;
$l37 = $l14 + $l35;
$l14 = $t304 + ((($l14 == (0.0))) ? ((($l35 == (0.0))) ? (1.5) : $l37) : $l37);
$t306 = ($l14 < (23.25));
if ($t306) { break 1; }
$t307 = ($l14 != $l14);
if ($t307) { break 1; }
$l36 = $l14;
$t308 = ($l14 != (23.25));
if ($t308) { break 1; }
$l36 = 23.25;
} while (false);
$l37 = (\floor((($l36 * (1.3333333333333333)) + (0.5)))) * (0.75);
$t309 = ($l37 < $l4);
if ($t309) { break 2; }
$t310 = ($l4 != $l4);
if ($t310) { break 2; }
do {
$t311 = ($l37 == $l4);
if ($t311) { break 1; }
$l37 = $l4;
break 3;
} while (false);
$l37 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l37))[1]))))[1];
break 2;
} while (false);
$l37 = 30.0;
if (($addr = $l7 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t312;
$l14 = \unpack('e', \pack('q', $l21))[1];
$t313 = ($l14 < (30.0));
if ($t313) { break 1; }
$t314 = ($l14 != $l14);
if ($t314) { break 1; }
$l37 = $l14;
$t315 = ($l14 != (30.0));
if ($t315) { break 1; }
$l37 = \unpack('e', \pack('q', ($l21 & 4629137466983448576)))[1];
} while (false);
F508::run(($l7 + 360) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l5);
do {
do {
if (($addr = $l7 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t317 = ($t316 !== 1);
if ($t317) { break 1; }
$l5 = 12.0;
if (($addr = $l7 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t318;
$l14 = \unpack('e', \pack('q', $l21))[1];
$t319 = ($l14 < (12.0));
if ($t319) { break 2; }
$t320 = ($l14 != $l14);
if ($t320) { break 2; }
$l5 = $l14;
$t321 = ($l14 != (12.0));
if ($t321) { break 2; }
$l5 = \unpack('e', \pack('q', ($l21 & 4622945017495814144)))[1];
break 2;
} while (false);
$l5 = 16.5;
$l14 = $l33 + (3.0);
$t322 = ($l14 < (16.5));
if ($t322) { break 1; }
$t323 = ($l14 != $l14);
if ($t323) { break 1; }
$l5 = $l14;
$t324 = ($l14 != (16.5));
if ($t324) { break 1; }
$l5 = 16.5;
} while (false);
do {
do {
$t325 = F2434::run($l12, $l20);
$l34 = $t325;
$t326 = (($l34 & 1) === 0);
if ($t326) { break 1; }
F2435::run(($l7 + 3992) & 0xFFFFFFFF, $l1, $l10, 1);
break 2;
} while (false);
F1935::run(($l7 + 3992) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4294967295, $l32, 1.5, 1);
} while (false);
$l33 = 0.0;
$l42 = 0.0;
do {
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t327;
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t328;
$l14 = ($l37 - $l41) - $l48;
$t329 = (((int)(($l14 >= (0.0)))) === 0);
if ($t329) { break 1; }
$l42 = $l14;
$t330 = ($l14 != (0.0));
if ($t330) { break 1; }
$l42 = 0.0;
} while (false);
do {
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t331;
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t332;
$l14 = ($l5 - $l38) - $l49;
$t333 = (((int)(($l14 >= (0.0)))) === 0);
if ($t333) { break 1; }
$l33 = $l14;
$t334 = ($l14 != (0.0));
if ($t334) { break 1; }
$l33 = 0.0;
} while (false);
if (($addr = $l7 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t335;
do {
do {
do {
do {
if (($addr = $l7 + 4024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t336;
if (($addr = $l7 + 4016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t338 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t337) === 0);
if ($t338) { break 1; }
if (($addr = $l7 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1313::run(($l7 + 3680) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4008) & 0xFFFFFFFF, $l15, ($l7 + 16124) & 0xFFFFFFFF, $l40 + $l41, (($l17 + ($l16 + $l33)) * (0.5)) + $l38, $t339, 0.0, $l19, $l18);
do {
if (($addr = $l7 + 4024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t341 = ($t340 < 1);
if ($t341) { break 1; }
F64::run(($l7 + 4008) & 0xFFFFFFFF);
} while (false);
$l36 = 8.0;
do {
$l14 = ($l42 - $l40) + (-11.0);
$t342 = ($l14 < (8.0));
if ($t342) { break 1; }
$t343 = ($l14 != $l14);
if ($t343) { break 1; }
$l36 = $l14;
$t344 = ($l14 != (8.0));
if ($t344) { break 1; }
$l36 = 8.0;
} while (false);
if (($addr = $l7 + 3936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t345;
$t346 = ($l14 > ($l36 + (0.5)));
if ($t346) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 3368) & 0xFFFFFFFF, ($l7 + 3680) & 0xFFFFFFFF, 312);
break 3;
} while (false);
$l22 = 0;
$l26 = 0;
$t347 = ($l21 < 1);
if ($t347) { break 3; }
F64::run(($l7 + 4008) & 0xFFFFFFFF);
$l26 = 0;
$l22 = 0;
break 3;
} while (false);
do {
$t348 = (((int)(($l14 <= ($l36 + (0.01))))) === 0);
if ($t348) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 3368) & 0xFFFFFFFF, ($l7 + 3680) & 0xFFFFFFFF, 312);
break 2;
} while (false);
if (($addr = $l7 + 3960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t349;
$t350 = F1289::run($l2, $l22);
$l27 = $t350;
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, 3);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
do {
do {
if (($addr = $l7 + 3912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t351;
if (($addr = $l7 + 3920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t352;
$t353 = F1184::run($l2, $l22, ($l7 + 520) & 0xFFFFFFFF, $l4, $l15, $l19, $l18);
$l35 = $t353;
$t354 = ($l35 >= $l36);
if ($t354) { break 1; }
if (($addr = $l7 + 3978) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t355 = \ord($__bloodpdfEngineM[$addr]);
$t356 = $t355 & 1;
if ($t356) { break 1; }
F1028::run(($l7 + 16296) & 0xFFFFFFFF, ($l7 + 3800) & 0xFFFFFFFF);
__storeI64($l7 + 16288, 0);
__storeI64($l7 + 16280, 0);
__storeI64($l7 + 16272, 0);
$l14 = 0.0;
$l26 = ((int)(($l15 == (0.0)))) & ((int)((($l19 & 255) !== 1)));
if (($addr = $l7 + 16304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t357;
if (($addr = $l7 + 16296) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t358;
$l27 = $l8;
break 2;
} while (false);
if (($addr = $l7 + 3896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1313::run(($l7 + 3368) & 0xFFFFFFFF, $l2, $l22, ($l7 + 520) & 0xFFFFFFFF, $l4, ($l7 + 3973) & 0xFFFFFFFF, $t359, $t360, $l15, 0.0, $l19, $l18);
do {
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t362 = ($t361 < 1);
if ($t362) { break 1; }
F64::run(($l7 + 520) & 0xFFFFFFFF);
} while (false);
F125::run(($l7 + 3680) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t363 = ($l21 === 0);
if ($t363) { break 2; }
do {
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t365 = F1305::run($l2, $l22, $t364, $l4, $l26, $l18);
$l14 = $l14 + ($t365 + $l15);
$t366 = (($l35 + $l14) > $l36);
if ($t366) { break 1; }
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F133::run(($l7 + 16272) & 0xFFFFFFFF, $t367);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
$l27 = ($l27 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l7 + 16312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t369 = (((int)(($t368 === 0))) === 0);
if ($t369) { break 2; }
break 3;
} while (false);
if (($addr = $l7 + 16312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t371 = ($t370 === 0);
if ($t371) { break 2; }
} while (false);
F85::run($l8);
} while (false);
if (($addr = $l7 + 16272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t372;
if (($addr = $l7 + 16280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1029::run(($l7 + 336) & 0xFFFFFFFF, $l27, $t373);
__storeI32($l7 + 16252, 0);
if (($addr = $l7 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16264, $t374);
if (($addr = $l7 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16256, $t375);
if (($addr = $l7 + 336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 16248, $t376);
do {
if (($addr = $l7 + 16288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t378 = ($t377 === 0);
if ($t378) { break 1; }
F85::run($l27);
} while (false);
if (($addr = $l7 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t380;
$l27 = (int)(($l21 < -6917529027641081856));
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F92::run(($l7 + 16248) & 0xFFFFFFFF, ($l27) ? (($l7 + 520) & 0xFFFFFFFF) : $t379, ($l27) ? (((($l21 >> 56) & 255)) & 31) : $t381, 2100440179);
do {
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t383 = ($t382 < 1);
if ($t383) { break 1; }
F64::run(($l7 + 520) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 3896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1313::run(($l7 + 3368) & 0xFFFFFFFF, $l2, $l22, ($l7 + 16248) & 0xFFFFFFFF, $l4, ($l7 + 3973) & 0xFFFFFFFF, $t384, $t385, $l15, $t386, $l19, $l18);
do {
if (($addr = $l7 + 16264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t388 = ($t387 < 1);
if ($t388) { break 1; }
F64::run(($l7 + 16248) & 0xFFFFFFFF);
} while (false);
F125::run(($l7 + 3680) & 0xFFFFFFFF);
} while (false);
$t389 = F124::run(($l1 + 1752) & 0xFFFFFFFF, ($l7 + 3368) & 0xFFFFFFFF);
$l26 = $t389;
F125::run(($l7 + 3368) & 0xFFFFFFFF);
$l22 = 1;
} while (false);
__storeI64($l7 + 3360, 0);
__storeI64($l7 + 3352, 0);
__storeI64($l7 + 3344, 0);
do {
$l27 = $l34 & 1;
$t390 = ($l27 === 0);
if ($t390) { break 1; }
F2230::run(($l7 + 3344) & 0xFFFFFFFF, $l37, $l5, 0.001, 3212211830);
} while (false);
$l8 = (int)(($l47 > (0.0)));
$l12 = (int)(($l46 > (0.0)));
$l4 = ($l27) ? $l38 : (0.0);
$l35 = ($l27) ? $l41 : (0.0);
__storeI328($l7 + 3128, 0);
__storeI328($l7 + 2728, 0);
__storeI328($l7 + 3048, 0);
__storeI328($l7 + 3208, 0);
__storeI328($l7 + 2888, 0);
__fill($__bloodpdfEngineM, ($l7 + 3248) & 0xFFFFFFFF, 0, 48);
__storeI32($l7 + 3335, 0);
__storeI64($l7 + 3328, 0);
__storeI328($l7 + 3341, 0);
__storeI64($l7 + 3320, 4607182418800017408);
__storeI64($l7 + 3312, 4607182418800017408);
__storeI64($l7 + 3304, 0);
__storeI64($l7 + 3296, 4607182418800017408);
$l14 = 4.0;
do {
$l36 = $l42 + (-6.0);
$t391 = ($l36 < (4.0));
if ($t391) { break 1; }
$l14 = $l36;
$t392 = ($l36 != (4.0));
if ($t392) { break 1; }
$l14 = 4.0;
} while (false);
$l36 = ($l8) ? $l47 : (1.5);
$l15 = ($l12) ? $l46 : (1.5);
F75::run(($l7 + 320) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
if (($addr = $l7 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t393;
if (($addr = $l7 + 320) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t394;
$l14 = $l35 + $l14;
__storeF64($l27 + 8, $l14 + (-3.0));
__storeI328($l27, 0);
$l4 = ($l33 * (0.5)) + $l4;
$l35 = $l4 + (-1.5);
__storeF64((($l27 + 128) & 0xFFFFFFFF), $l35);
__storeF64((($l27 + 120) & 0xFFFFFFFF), $l14 + (3.0));
__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l27 + 72) & 0xFFFFFFFF), $l4 + (1.5));
__storeF64((($l27 + 64) & 0xFFFFFFFF), $l14);
__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
__storeF64($l27 + 16, $l35);
__storeI32($l7 + 3334, 4278190080);
__storeI328($l7 + 3333, 1);
__storeI64($l7 + 3256, 3);
__storeI32($l7 + 3252, 0);
__storeI3216($l7 + 3339, 0);
__storeI64($l7 + 3296, 4609434218613702656);
__storeI64($l7 + 3264, $l21);
__storeI32($l7 + 3248, $l27);
F1397::run(($l7 + 3344) & 0xFFFFFFFF, ($l7 + 2728) & 0xFFFFFFFF);
do {
do {
$t395 = (($l34 & 1) === 0);
if ($t395) { break 1; }
__storeI64($l7 + 2688, 0);
__storeI64($l7 + 2680, 0);
__storeI64($l7 + 2672, 0);
__storeI64($l7 + 2664, 0);
$l40 = $l40 + $l41;
$l36 = $l36 + $l49;
$l39 = $l39 + $l48;
$l15 = $l15 + $l38;
break 2;
} while (false);
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 2688, $t396);
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 2680, $t397);
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 2672, $t398);
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 2664, $t399);
} while (false);
__storeF64($l7 + 2720, $l40);
__storeF64($l7 + 2712, $l36);
__storeF64($l7 + 2704, $l39);
__storeF64($l7 + 2696, $l15);
F2437::run(($l7 + 2560) & 0xFFFFFFFF, $l1, $l3, $l23, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 2696) & 0xFFFFFFFF, ($l7 + 2664) & 0xFFFFFFFF, $l37, $l5, $l26, $l22, $l6);
do {
do {
$t400 = (($l34 & 1) === 0);
if ($t400) { break 1; }
__storeI64($l7 + 1272, 0);
__storeI64($l7 + 1264, 0);
__storeF64($l7 + 1280, $l37);
$l27 = ($l7 + 1264) & 0xFFFFFFFF;
break 2;
} while (false);
__storeF64($l7 + 1248, $l42);
__storeF64($l7 + 1240, $l38);
__storeF64($l7 + 1232, $l41);
$l27 = ($l7 + 1232) & 0xFFFFFFFF;
$l5 = $l33;
} while (false);
__storeF64($l27 + 24, $l5);
$l22 = ($l1 + 3080) & 0xFFFFFFFF;
F146::run(($l7 + 2560) & 0xFFFFFFFF, $l27, ($l1 + 2000) & 0xFFFFFFFF, $l22);
do {
$t401 = F147::run(($l7 + 2560) & 0xFFFFFFFF, $l22);
$l21 = $t401;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t402;
$t403 = !(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t403) { break 1; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t404;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t406 = ($t405 !== 0);
if ($t406) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
if (($addr = $l7 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t407;
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t408;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t409);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l27 + 248) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = ($l27 + 256) & 0xFFFFFFFF;
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t410, $t411, $t412);
if (($addr = $l7 + 3360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t413);
if (($addr = $l7 + 3352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t414);
if (($addr = $l7 + 3344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t415);
__copy($__bloodpdfEngineM, $l0, ($l7 + 2560) & 0xFFFFFFFF, 104);
break 15;
} while (false);
F48::run(569605648, 3281);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l14 = $l36;
continue 1;
}
} while (false);
$l22 = 1;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t416 = $l22;
if ($t416 === 0) { break 1; } elseif ($t416 === 1) { break 2; } else { break 2; }
} while (false);
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t418 = __loadI32((((($t417 + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + $l34) & 0xFFFFFFFF));
$l26 = $t418;
break 2;
} while (false);
$l27 = $l26;
$t419 = ($l27 === 4294967295);
if ($t419) { break 3; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $l27;
$t421 = !(($l21 ^ \PHP_INT_MIN) < ($t420 ^ \PHP_INT_MIN));
if ($t421) { break 4; }
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t423 = __loadI328U((((($t422 + ((($l27 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t424 = ($t423 !== 1);
if ($t424) { break 1; }
$t425 = F483::run($l8, $l27, 1247760);
$t426 = (($t425 & 1) === 0);
if ($t426) { break 1; }
F673::run(($l7 + 416) & 0xFFFFFFFF, $l8, $l27);
__storeI32($l7 + 1492, 0);
if (($addr = $l7 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1504, $t427);
if (($addr = $l7 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1496, $t428);
if (($addr = $l7 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 1488, $t429);
F65::run(($l7 + 392) & 0xFFFFFFFF, ($l7 + 1488) & 0xFFFFFFFF);
if (($addr = $l7 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t430;
__storeI64($l7 + 4312, $l45);
if (($addr = $l7 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4304, $t431);
if (($addr = $l7 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4296, $t432);
do {
if (($addr = $l7 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t434 = ($t433 < 1);
if ($t434) { break 1; }
F64::run(($l7 + 1488) & 0xFFFFFFFF);
} while (false);
$t435 = F672::run($l8, $l27, 1238520);
$l22 = $t435;
if (($addr = $l7 + 4312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t436;
__storeI64($l7 + 1184, $l11);
if (($addr = $l7 + 4304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1176, $t437);
if (($addr = $l7 + 4296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1168, $t438);
$l26 = $l22 & 1;
do {
do {
$t439 = ($l11 > 0);
if ($t439) { break 1; }
$t440 = ($l11 !== -5764607523034234880);
if ($t440) { break 2; }
} while (false);
F73::run(($l7 + 1168) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 1194, $l23);
__storeI328($l7 + 1193, 0);
__storeI328($l7 + 1192, $l26);
$t441 = F68::run(($l7 + 4392) & 0xFFFFFFFF, 32, 1139211297);
$l22 = $t441;
if (($addr = $l7 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 24, $t442);
if (($addr = $l7 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t443);
if (($addr = $l7 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t444);
if (($addr = $l7 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t445);
do {
if (($addr = $l7 + 4360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t446;
if (($addr = $l7 + 4352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t448 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t447) !== 0);
if ($t448) { break 1; }
if (($addr = $l7 + 4312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t449;
__storeI64($l7 + 1160, $l50);
if (($addr = $l7 + 4304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1152, $t450);
if (($addr = $l7 + 4296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1144, $t451);
do {
do {
$t452 = ($l50 > 0);
if ($t452) { break 1; }
$t453 = ($l50 !== -5764607523034234880);
if ($t453) { break 2; }
} while (false);
F73::run(($l7 + 1144) & 0xFFFFFFFF);
} while (false);
do {
$t454 = ($l11 < 1);
if ($t454) { break 1; }
F64::run(($l7 + 4344) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4360, $t455);
if (($addr = $l7 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4352, $t456);
if (($addr = $l7 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4344, $t457);
} while (false);
do {
$t458 = ($l26 === 0);
if ($t458) { break 1; }
do {
if (($addr = $l7 + 4384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t460 = ($t459 < 1);
if ($t460) { break 1; }
F64::run(($l7 + 4368) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 4312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4384, $t461);
if (($addr = $l7 + 4304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4376, $t462);
if (($addr = $l7 + 4296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4368, $t463);
break 2;
} while (false);
$t464 = ($l45 < 1);
if ($t464) { break 1; }
F64::run(($l7 + 4296) & 0xFFFFFFFF);
} while (false);
$l26 = 4294967295;
$t465 = ($l23 === 0);
if ($t465) { break 1; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t467 = (($l21 ^ \PHP_INT_MIN) < ($t466 ^ \PHP_INT_MIN));
if ($t467) { break 2; }
} while (false);
$l22 = 1;
continue 5;
} while (false);
$l34 = 8;
break 3;
} while (false);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t468;
break 7;
} while (false);
F48::run(569605648, 2186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = 0;
continue 1;
}
} while (false);
F48::run(569605648, 2113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2386::run(($l7 + 4208) & 0xFFFFFFFF);
__storeF64($l7 + 4192, $l37);
__storeF64($l7 + 4184, $l41);
__storeF64($l7 + 4176, $l46);
__storeF64($l7 + 4168, $l17);
__storeI64($l7 + 4136, 0);
__storeI64($l7 + 4144, 0);
__storeI64($l7 + 4152, 0);
__storeI64($l7 + 4160, 0);
} while (false);
F2437::run(($l7 + 4032) & 0xFFFFFFFF, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 4168) & 0xFFFFFFFF, ($l7 + 4136) & 0xFFFFFFFF, $l40, $l33, $l44, $l24, $l6);
do {
do {
$t469 = (($l25 & 1) === 0);
if ($t469) { break 1; }
__storeI64($l7 + 1336, 0);
__storeI64($l7 + 1328, 0);
__storeF64($l7 + 1344, $l40);
$l27 = ($l7 + 1328) & 0xFFFFFFFF;
break 2;
} while (false);
__storeF64($l7 + 1312, $l39);
__storeF64($l7 + 1304, $l17);
__storeF64($l7 + 1296, $l37);
$l27 = ($l7 + 1296) & 0xFFFFFFFF;
$l33 = $l42;
} while (false);
__storeF64($l27 + 24, $l33);
$l22 = ($l1 + 3080) & 0xFFFFFFFF;
F146::run(($l7 + 4032) & 0xFFFFFFFF, $l27, ($l1 + 2000) & 0xFFFFFFFF, $l22);
do {
do {
do {
if (($addr = $l7 + 4216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t471 = ($t470 === 0);
if ($t471) { break 1; }
$t472 = F147::run(($l7 + 4032) & 0xFFFFFFFF, $l22);
$l21 = $t472;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t473;
$t474 = !(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t474) { break 3; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t475;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t477 = ($t476 !== 0);
if ($t477) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
if (($addr = $l7 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t478;
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t479;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t480);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l27 + 248) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = ($l27 + 256) & 0xFFFFFFFF;
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t481, $t482, $t483);
if (($addr = $l7 + 4224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t484);
if (($addr = $l7 + 4216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t485);
if (($addr = $l7 + 4208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t486);
break 2;
} while (false);
if (($addr = $l7 + 4208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 4224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t487, 0, $t488);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 4032) & 0xFFFFFFFF, 104);
break 8;
} while (false);
F48::run(569605648, 2824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = 4294967295;
$t489 = !(($l9 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN));
if ($t489) { continue 1; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t491 = __loadI32((((($t490 + $l25) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l27 = $t491;
continue 1;
}
} while (false);
F1935::run(($l7 + 7816) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l25, 1.5, 1);
} while (false);
if (($addr = $l7 + 7824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t492;
if (($addr = $l7 + 7816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t493;
F497::run(($l7 + 4688) & 0xFFFFFFFF, $l1, $l12);
__storeI328($l7 + 7743, 3);
F673::run(($l7 + 264) & 0xFFFFFFFF, $l8, $l3);
__storeI32($l7 + 4668, 0);
if (($addr = $l7 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4680, $t494);
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4672, $t495);
if (($addr = $l7 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 4664, $t496);
F666::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1238688);
do {
do {
if (($addr = $l7 + 520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t497 = \ord($__bloodpdfEngineM[$addr]);
$t498 = $t497;
if ($t498) { break 1; }
__storeI64($l7 + 4644, 0);
__storeI32($l7 + 4640, 1097352);
__storeI64($l7 + 4652, 0);
__storeI32($l7 + 4660, 0);
break 2;
} while (false);
if (($addr = $l7 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4656, $t499);
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4648, $t500);
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4640, $t501);
} while (false);
F65::run(($l7 + 240) & 0xFFFFFFFF, ($l7 + 4664) & 0xFFFFFFFF);
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t502;
__storeI64($l7 + 1616, $l21);
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t503;
__storeI64($l7 + 1608, $l9);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1600, $t504);
$l9 = (($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9;
do {
$t505 = ($l21 < 1);
if ($t505) { break 1; }
F64::run(($l7 + 1600) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t506 = ($l9 === 0);
if ($t506) { break 1; }
if (($addr = $l7 + 4656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t507;
break 2;
} while (false);
if (($addr = $l7 + 4656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t508;
if (($addr = $l7 + 4648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t509 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t510 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $t509) === 0);
if ($t510) { break 1; }
$l27 = ($l7 + 4640) & 0xFFFFFFFF;
$l31 = 4285887861;
if (($addr = $l7 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t512 = ($t511 < 1);
if ($t512) { break 3; }
$l22 = ($l7 + 4664) & 0xFFFFFFFF;
break 2;
} while (false);
$l27 = ($l7 + 4664) & 0xFFFFFFFF;
$t513 = ($l21 < 1);
if ($t513) { break 2; }
$l22 = ($l7 + 4640) & 0xFFFFFFFF;
} while (false);
F64::run($l22);
} while (false);
__storeI32($l7 + 4612, $l31);
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t514;
__storeI64($l7 + 4632, $l21);
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t515;
__storeI64($l7 + 4624, $l9);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4616, $t516);
if (($addr = $l1 + 1968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t517;
do {
do {
$t518 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0);
if ($t518) { break 1; }
$l36 = 10.0;
do {
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t519;
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = ((($l33 - $l42) - $l41) - $l5) - $t520;
$t521 = ($l14 < (10.0));
if ($t521) { break 1; }
$t522 = ($l14 != $l14);
if ($t522) { break 1; }
$l36 = $l14;
$t523 = ($l14 != (10.0));
if ($t523) { break 1; }
$l36 = 10.0;
} while (false);
F1589::run(($l7 + 520) & 0xFFFFFFFF, $l2, $l13, ($l7 + 4616) & 0xFFFFFFFF, $l15, $l36, ($l7 + 4688) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 4632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t525 = ($t524 < 1);
if ($t525) { break 1; }
F64::run(($l7 + 4616) & 0xFFFFFFFF);
} while (false);
$l26 = ($l1 + 1752) & 0xFFFFFFFF;
$l17 = $l5 + $l42;
F865::run(($l7 + 4688) & 0xFFFFFFFF);
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t526 + $l40;
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l37 - $t527) + (1.0);
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t528;
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t529;
$l23 = ($l9 & 0xFFFFFFFF);
$l21 = 0;
if (($addr = $l7 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t530;
$l27 = $l25;
$l22 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t531 = ($l9 === $l21);
if ($t531) { break 2; }
do {
$l36 = $l35 + $l14;
$t532 = (((int)(($l36 > $l5))) === 0);
if ($t532) { break 1; }
F1591::run($l25, $l9, $l11);
$l23 = $l22;
break 6;
} while (false);
$t533 = F126::run($l2, $l26, $l13, $l27, $l15, ($l7 + 4612) & 0xFFFFFFFF, $l17, $l16 + $l14, $l4, 0.0, 1, $l19, $l18, 0);
$t534 = ($l21 === 65535);
if ($t534) { break 3; }
$l21 = (\is_int($v64 = $l21 + 1) ? $v64 : __add64($l21, 1));
$l27 = ($l27 + 48) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l14 = $l36;
continue 1;
}
} while (false);
F1591::run($l25, $l9, $l11);
break 3;
} while (false);
F45::run(569605648, 1890);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t535 = ($l21 < 1);
if ($t535) { break 1; }
F64::run(($l7 + 4616) & 0xFFFFFFFF);
} while (false);
F865::run(($l7 + 4688) & 0xFFFFFFFF);
$l23 = 0;
} while (false);
do {
do {
$t536 = (($l34 & 1) === 0);
if ($t536) { break 1; }
__storeI64($l7 + 4544, 0);
__storeI64($l7 + 4552, 0);
__storeI64($l7 + 4560, 0);
__storeI64($l7 + 4568, 0);
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 4600, $l42 + $t537);
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 4592, $l39 + $t538);
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 4584, $l41 + $t539);
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 4576, $l40 + $t540);
break 2;
} while (false);
__storeF64($l7 + 4600, $l42);
__storeF64($l7 + 4592, $l39);
__storeF64($l7 + 4584, $l41);
__storeF64($l7 + 4576, $l40);
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4544, $t541);
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4552, $t542);
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4560, $t543);
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t544 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4568, $t544);
} while (false);
F2437::run(($l7 + 4440) & 0xFFFFFFFF, $l1, $l3, $l12, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 4576) & 0xFFFFFFFF, ($l7 + 4544) & 0xFFFFFFFF, $l33, $l37, $l8, $l23, $l6);
$l36 = 0.0;
$l14 = 0.0;
do {
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t545;
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = ($l33 - $l4) - $t546;
$t547 = (((int)(($l15 >= (0.0)))) === 0);
if ($t547) { break 1; }
$l14 = $l15;
$t548 = ($l15 != (0.0));
if ($t548) { break 1; }
$l14 = 0.0;
} while (false);
do {
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t549;
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = ($l37 - $l35) - $t550;
$t551 = (((int)(($l15 >= (0.0)))) === 0);
if ($t551) { break 1; }
$l36 = $l15;
$t552 = ($l15 != (0.0));
if ($t552) { break 1; }
$l36 = 0.0;
} while (false);
__storeI64($l7 + 4432, 0);
__storeI64($l7 + 4424, 0);
__storeI64($l7 + 4416, 0);
do {
do {
$l27 = $l34 & 1;
$t553 = ($l27 === 0);
if ($t553) { break 1; }
__storeI64($l7 + 1576, 0);
__storeI64($l7 + 1568, 0);
__storeF64($l7 + 1592, $l37);
__storeF64($l7 + 1584, $l33);
F146::run(($l7 + 4440) & 0xFFFFFFFF, ($l7 + 1568) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
F2230::run(($l7 + 4416) & 0xFFFFFFFF, $l33, $l37, 0.001, 3212211830);
break 2;
} while (false);
__storeF64($l7 + 1560, $l36);
__storeF64($l7 + 1552, $l14);
__storeF64($l7 + 1544, $l35);
__storeF64($l7 + 1536, $l4);
F146::run(($l7 + 4440) & 0xFFFFFFFF, ($l7 + 1536) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
} while (false);
do {
$t554 = (((int)(($l14 >= (12.0)))) === 0);
if ($t554) { break 1; }
$t555 = (((int)(($l36 >= (12.0)))) === 0);
if ($t555) { break 1; }
$l14 = ($l14 + (($l27) ? $l4 : (0.0))) + (-1.5);
$l36 = ($l36 + (($l27) ? $l35 : (0.0))) + (-1.5);
F2438::run(($l7 + 4416) & 0xFFFFFFFF, $l14, $l36, 5.25, 2.25, 1929379840);
F2438::run(($l7 + 4416) & 0xFFFFFFFF, $l14, $l36, 4.5, 1.5, 1946157055);
} while (false);
do {
do {
do {
if (($addr = $l7 + 4424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t557 = ($t556 === 0);
if ($t557) { break 1; }
$t558 = F147::run(($l7 + 4440) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l21 = $t558;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t559;
$t560 = !(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t560) { break 3; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t561;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t563 = ($t562 !== 0);
if ($t563) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
if (($addr = $l7 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t564;
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t565;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t566);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l27 + 248) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = ($l27 + 256) & 0xFFFFFFFF;
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t567, $t568, $t569);
if (($addr = $l7 + 4432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t570);
if (($addr = $l7 + 4424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t571);
if (($addr = $l7 + 4416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t572);
break 2;
} while (false);
if (($addr = $l7 + 4416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 4432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t573, 0, $t574);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 4440) & 0xFFFFFFFF, 104);
break 4;
} while (false);
F48::run(569605648, 2071);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l7 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t575;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t576;
if (($addr = $l7 + 532) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t577;
if (($addr = $l7 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t578;
} while (false);
__storeI64($l7 + 1808, $l9);
__storeI32($l7 + 1804, $l22);
__storeI32($l7 + 1800, $l34);
__storeI64($l7 + 1816, $l21);
F670::run(($l7 + 216) & 0xFFFFFFFF, ($l7 + 1800) & 0xFFFFFFFF);
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t579;
__storeI64($l7 + 16112, $l9);
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16104, $t580);
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 16096, $t581);
do {
$t582 = ($l21 < 1);
if ($t582) { break 1; }
F64::run(($l7 + 1800) & 0xFFFFFFFF);
} while (false);
$t583 = F63::run(1238832, ($l7 + 16096) & 0xFFFFFFFF);
$l22 = $t583;
do {
$t584 = ($l9 < 1);
if ($t584) { break 1; }
F64::run(($l7 + 16096) & 0xFFFFFFFF);
} while (false);
do {
$t585 = $l22;
if ($t585) { break 1; }
F632::run(($l7 + 15992) & 0xFFFFFFFF, 2, $l10);
F872::run($l1, ($l7 + 15992) & 0xFFFFFFFF, $l3, $l6);
__copy($__bloodpdfEngineM, $l0, ($l7 + 15992) & 0xFFFFFFFF, 104);
break 2;
} while (false);
do {
$t586 = ($l22 > 2);
if ($t586) { break 1; }
F508::run(($l7 + 136) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
$l14 = 9.75;
do {
if (($addr = $l7 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t588 = ($t587 !== 1);
if ($t588) { break 1; }
$l14 = 6.0;
if (($addr = $l7 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t589;
$l36 = \unpack('e', \pack('q', $l21))[1];
$t590 = ($l36 < (6.0));
if ($t590) { break 1; }
$t591 = ($l36 != $l36);
if ($t591) { break 1; }
$l14 = $l36;
$t592 = ($l36 != (6.0));
if ($t592) { break 1; }
$l14 = \unpack('e', \pack('q', ($l21 & 4618441417868443648)))[1];
} while (false);
do {
if (($addr = $l7 + 16128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t594 = ($t593 != (0.0));
if ($t594) { break 1; }
if (($addr = $l7 + 16136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t596 = ($t595 != (0.0));
if ($t596) { break 1; }
if (($addr = $l7 + 16144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t598 = ($t597 != (0.0));
if ($t598) { break 1; }
if (($addr = $l7 + 16152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t600 = ($t599 != (0.0));
if ($t600) { break 1; }
__storeI64($l7 + 16136, 4612248968380809216);
__storeI64($l7 + 16128, 4612248968380809216);
$l34 = (int)(($l22 === 1));
__storeF64($l7 + 16152, ($l34) ? (3.0) : (3.75));
__storeF64($l7 + 16144, ($l34) ? (2.25) : (0.0));
} while (false);
$t601 = F672::run($l8, $l3, 1238592);
$l34 = $t601;
__storeI64($l7 + 15984, 0);
__storeI64($l7 + 15976, 0);
__storeI64($l7 + 15968, 0);
do {
do {
$t602 = ($l22 !== 1);
if ($t602) { break 1; }
do {
$t603 = (($l34 & 1) === 0);
if ($t603) { break 1; }
F1396::run(($l7 + 15968) & 0xFFFFFFFF, 0.0, 0.0, $l14, $l14, 1.5, $l27);
__storeI328($l7 + 15752, 0);
__storeI328($l7 + 15352, 0);
__storeI328($l7 + 15672, 0);
__storeI328($l7 + 15832, 0);
__storeI328($l7 + 15512, 0);
__fill($__bloodpdfEngineM, ($l7 + 15872) & 0xFFFFFFFF, 0, 48);
__storeI32($l7 + 15959, 0);
__storeI64($l7 + 15952, 0);
__storeI328($l7 + 15965, 0);
__storeI64($l7 + 15944, 4607182418800017408);
__storeI64($l7 + 15936, 4607182418800017408);
__storeI64($l7 + 15928, 0);
__storeI64($l7 + 15920, 4607182418800017408);
F75::run(($l7 + 120) & 0xFFFFFFFF, 0, 2, 0, 56, 1139211297);
if (($addr = $l7 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t604;
if (($addr = $l7 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t605;
__storeF64($l27 + 16, $l14 * (0.5));
$l36 = $l14 * (0.2);
__storeF64($l27 + 8, $l36);
__storeI328($l27, 0);
__storeF64((($l27 + 128) & 0xFFFFFFFF), $l36);
__storeF64((($l27 + 120) & 0xFFFFFFFF), $l14 * (0.8));
__storeI328((($l27 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l27 + 72) & 0xFFFFFFFF), $l14 * (0.7));
__storeF64((($l27 + 64) & 0xFFFFFFFF), $l14 * (0.4));
__storeI328((($l27 + 56) & 0xFFFFFFFF), 1);
__storeI32($l7 + 15958, (((($l26 << (16 & 31)) & 0xFFFFFFFF) | (($l26 << (8 & 31)) & 0xFFFFFFFF)) | $l26) | 4278190080);
__storeI328($l7 + 15957, 1);
__storeI64($l7 + 15880, 3);
__storeI32($l7 + 15876, 0);
__storeI3216($l7 + 15963, 0);
__storeF64($l7 + 15920, $l14 * (0.16));
__storeI64($l7 + 15888, $l21);
__storeI32($l7 + 15872, $l27);
F1397::run(($l7 + 15968) & 0xFFFFFFFF, ($l7 + 15352) & 0xFFFFFFFF);
break 3;
} while (false);
$l4 = 1.0;
$l35 = 1.0;
$l15 = 1.0;
do {
$l36 = $l14 + (-0.3);
$t606 = ($l36 < (1.0));
if ($t606) { break 1; }
$l15 = 1.0;
$l35 = (($l36 == (1.0))) ? (1.0) : $l36;
$t607 = ($l36 == (1.0));
if ($t607) { break 1; }
$l15 = $l36;
} while (false);
F1396::run(($l7 + 15968) & 0xFFFFFFFF, 0.15, 0.15, $l35, $l15, 1.5, 4294967295);
$l15 = 1.0;
do {
$l36 = $l14 + (-0.75);
$t608 = ($l36 < (1.0));
if ($t608) { break 1; }
$l15 = 1.0;
$l4 = (($l36 == (1.0))) ? (1.0) : $l36;
$t609 = ($l36 == (1.0));
if ($t609) { break 1; }
$l15 = $l36;
} while (false);
F2436::run(($l7 + 15968) & 0xFFFFFFFF, 0.375, 0.375, $l4, $l15, 1.5, $l32);
break 2;
} while (false);
$l36 = $l14 * (0.4846153846153846);
$l15 = $l36 + $l36;
$l4 = ($l14 - $l15) * (0.5);
F1396::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l36, 4294967295);
$l36 = $l14 * (0.46153846153846156);
$l15 = $l36 + $l36;
$l4 = ($l14 - $l15) * (0.5);
$l22 = $l34 & 1;
F2436::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l36, ($l22) ? $l27 : $l32);
$t610 = ($l22 === 0);
if ($t610) { break 1; }
$l36 = $l14 * (0.3);
$l15 = $l36 + $l36;
$l4 = ($l14 - $l15) * (0.5);
F1396::run(($l7 + 15968) & 0xFFFFFFFF, $l4, $l4, $l15, $l15, $l36, $l27);
} while (false);
F1109::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l14, ($l7 + 15968) & 0xFFFFFFFF, $l6);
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
$t611 = ($l22 + 4294967293) & 0xFFFFFFFF;
if ($t611 === 0) { break 1; } elseif ($t611 === 1) { break 2; } else { break 3; }
} while (false);
$t612 = F2433::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 24.0, 96.75);
$l14 = $t612;
$t613 = F2433::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 10.0, 12.0);
$l15 = $t613;
do {
if (($addr = $l7 + 16128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t615 = ($t614 != (0.0));
if ($t615) { break 1; }
if (($addr = $l7 + 16136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t617 = ($t616 != (0.0));
if ($t617) { break 1; }
if (($addr = $l7 + 16144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t619 = ($t618 != (0.0));
if ($t619) { break 1; }
if (($addr = $l7 + 16152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t621 = ($t620 != (0.0));
if ($t621) { break 1; }
__storeI64($l7 + 16152, 4609434218613702656);
__storeI64($l7 + 16144, 4609434218613702656);
__storeI64($l7 + 16136, 4609434218613702656);
__storeI64($l7 + 16128, 4609434218613702656);
} while (false);
F2219::run(($l7 + 200) & 0xFFFFFFFF, $l8, $l3, 1238448);
if (($addr = $l7 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t622;
if (($addr = $l7 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t623;
F2219::run(($l7 + 184) & 0xFFFFFFFF, $l8, $l3, 1238904);
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t624;
if (($addr = $l7 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t625 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t625;
F2219::run(($l7 + 168) & 0xFFFFFFFF, $l8, $l3, 1238928);
if (($addr = $l7 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t626 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t626;
if (($addr = $l7 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t627;
F2219::run(($l7 + 152) & 0xFFFFFFFF, $l8, $l3, 1238712);
$l35 = 0.5;
$l36 = (($l21 === 0)) ? (0.0) : $l36;
$l4 = (($l9 === 0)) ? (100.0) : $l4;
$l5 = (($l11 === 0)) ? (($l36 + $l4) * (0.5)) : $l5;
do {
if (($addr = $l7 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t628 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t629 = ($t628 !== 1);
if ($t629) { break 1; }
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t630 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t630;
$t631 = (((int)(($l17 > (0.0)))) === 0);
if ($t631) { break 1; }
$t632 = F372::run($l36 + ((\floor(((__fdiv(($l5 - $l36), $l17)) + (0.5)))) * $l17), $l36, $l4);
$l5 = $t632;
} while (false);
do {
$t633 = (((int)(($l4 > $l36))) === 0);
if ($t633) { break 1; }
$t634 = F372::run(__fdiv(($l5 - $l36), ($l4 - $l36)), 0.0, 1.0);
$l35 = $t634;
} while (false);
$l36 = $l15 + (-6.0);
$l4 = 0.0;
do {
$l5 = $l14 + (-11.25);
$t635 = (((int)(($l5 >= (0.0)))) === 0);
if ($t635) { break 1; }
$l4 = $l5;
$t636 = ($l5 != (0.0));
if ($t636) { break 1; }
$l4 = 0.0;
} while (false);
$l36 = $l36 * (0.5);
__storeI64($l7 + 15344, 0);
__storeI64($l7 + 15336, 0);
__storeI64($l7 + 15328, 0);
$l5 = ($l35 * $l4) + (0.375);
$l4 = 2.0;
do {
$l35 = $l14 + (-1.5);
$t637 = ($l35 < (2.0));
if ($t637) { break 1; }
$t638 = ($l35 != $l35);
if ($t638) { break 1; }
$l4 = $l35;
$t639 = ($l35 != (2.0));
if ($t639) { break 1; }
$l4 = 2.0;
} while (false);
__storeI64($l7 + 15320, 4618441417868443648);
__storeF64($l7 + 15312, $l4);
__storeF64($l7 + 15304, $l36);
__storeI64($l7 + 15296, 4604930618986332160);
F1396::run(($l7 + 15328) & 0xFFFFFFFF, 0.75, $l36, $l4, 6.0, 3.0, 4293914607);
$l4 = 0.0;
do {
$l35 = ($l5 + (5.625)) + (-0.75);
$t640 = (((int)(($l35 >= (0.0)))) === 0);
if ($t640) { break 1; }
$l4 = $l35;
$t641 = ($l35 != (0.0));
if ($t641) { break 1; }
$l4 = 0.0;
} while (false);
F2383::run(($l7 + 15328) & 0xFFFFFFFF, ($l7 + 15296) & 0xFFFFFFFF, 3.0, $l4, $l23);
__storeI328($l7 + 15080, 0);
__storeI328($l7 + 14680, 0);
__storeI328($l7 + 15000, 0);
__storeI328($l7 + 15160, 0);
__storeI328($l7 + 14840, 0);
$l27 = ($l7 + 15200) & 0xFFFFFFFF;
__fill($__bloodpdfEngineM, $l27, 0, 48);
__storeI32($l7 + 15287, 0);
__storeI64($l7 + 15280, 0);
__storeI3216($l7 + 15291, 0);
__storeI64($l7 + 15248, 4607182418800017408);
__storeI328($l7 + 15293, 0);
__storeI64($l7 + 15272, 4607182418800017408);
__storeI64($l7 + 15264, 4607182418800017408);
__storeI64($l7 + 15256, 0);
$l35 = $l36 + (0.375);
$l4 = 2.0;
do {
$l36 = $l14 + (-2.25);
$t642 = ($l36 < (2.0));
if ($t642) { break 1; }
$t643 = ($l36 != $l36);
if ($t643) { break 1; }
$l4 = $l36;
$t644 = ($l36 != (2.0));
if ($t644) { break 1; }
$l4 = 2.0;
} while (false);
F1768::run($l27, 1.125, $l35, $l4, 5.25);
__storeI32($l7 + 15286, 2155247222);
__storeI328($l7 + 15285, 1);
__storeI64($l7 + 15248, 4604930618986332160);
F1397::run(($l7 + 15328) & 0xFFFFFFFF, ($l7 + 14680) & 0xFFFFFFFF);
F1396::run(($l7 + 15328) & 0xFFFFFFFF, $l5, ($l15 + (-11.25)) * (0.5), 11.25, 11.25, 5.625, $l23);
F1109::run($l0, $l1, $l3, $l10, ($l7 + 16128) & 0xFFFFFFFF, $l14, $l15, ($l7 + 15328) & 0xFFFFFFFF, $l6);
break 8;
} while (false);
$t645 = F2433::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 14.0, 37.5);
$l14 = $t645;
$t646 = F2433::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, 20.25);
$l36 = $t646;
F666::run(($l7 + 14624) & 0xFFFFFFFF, $l8, $l3, 1238928);
$l23 = 4278190080;
do {
if (($addr = $l7 + 14624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t647 = \ord($__bloodpdfEngineM[$addr]);
$t648 = ($t647 === 0);
if ($t648) { break 1; }
if (($addr = $l7 + 14648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 14672, $t649);
if (($addr = $l7 + 14640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 14664, $t650);
if (($addr = $l7 + 14632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 14656, $t651);
$t652 = F2402::run(($l7 + 14656) & 0xFFFFFFFF);
$l21 = $t652;
do {
if (($addr = $l7 + 14672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t654 = ($t653 < 1);
if ($t654) { break 1; }
F64::run(($l7 + 14656) & 0xFFFFFFFF);
} while (false);
$t655 = (($l21 & 255) === 0);
if ($t655) { break 1; }
$l27 = (($l21 & 0xFFFFFFFF)) >> (8 & 31);
$l23 = (((((((($l21 >> 8) & 72057594037927935)) & 0xFFFFFFFF)) & 4278190080) | ($l27 & 16711680)) | ($l27 & 65280)) | ($l27 & 255);
} while (false);
$l27 = 239;
$l26 = 239;
$l34 = 239;
$l22 = 255;
do {
$t656 = __loadI328U((($l12 + 3027) & 0xFFFFFFFF));
$t657 = ($t656 === 0);
if ($t657) { break 1; }
if (($addr = $l12 + 3024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t658;
$l22 = $l27 >> (24 & 31);
$l34 = $l27 >> (16 & 31);
$l26 = $l27 >> (8 & 31);
} while (false);
F497::run(($l7 + 11496) & 0xFFFFFFFF, $l1, $l10);
__storeI64($l7 + 12312, 0);
__storeI64($l7 + 12304, 0);
__storeI64($l7 + 14192, 0);
__storeI64($l7 + 14199, 0);
__storeI64($l7 + 14208, 0);
__storeI64($l7 + 14215, 0);
__storeI64($l7 + 14224, 0);
__storeI64($l7 + 14231, 0);
__storeI64($l7 + 14240, 0);
__storeI64($l7 + 14247, 0);
__storeI64($l7 + 12296, -4647714812233515008);
__storeI64($l7 + 12288, -4647714812233515008);
$l34 = $l34 & 255;
$l26 = $l26 & 255;
$l27 = $l27 & 255;
__storeI32($l7 + 14520, (((($l22 << (24 & 31)) & 0xFFFFFFFF) | (($l34 << (16 & 31)) & 0xFFFFFFFF)) | (($l26 << (8 & 31)) & 0xFFFFFFFF)) | $l27);
$l27 = ((((int)(($l27 === 239))) & ((int)(($l26 === 239)))) & ((int)(($l34 === 239)))) & ((int)((($l22 & 255) === 255)));
$l15 = ($l27) ? (1.5) : (0.0);
__storeF64($l7 + 12280, $l15);
__storeF64($l7 + 12272, $l15);
__storeF64($l7 + 12264, $l15);
__storeF64($l7 + 12256, $l15);
$t659 = F139::run($l1, ($l7 + 11496) & 0xFFFFFFFF);
$l22 = $t659;
__storeI64($l7 + 11488, 0);
__storeI64($l7 + 11480, 0);
__storeI64($l7 + 11472, 0);
F2436::run(($l7 + 11472) & 0xFFFFFFFF, 0.375, 0.375, $l14 + (-0.75), $l36 + (-0.75), $l15, ($l27) ? $l25 : 4278190080);
$l35 = 1.0;
$l15 = 1.0;
do {
$l4 = $l14 + (-7.5);
$t660 = ($l4 < (1.0));
if ($t660) { break 1; }
$l15 = 1.0;
$t661 = ($l4 != $l4);
if ($t661) { break 1; }
$l15 = $l4;
$t662 = ($l4 != (1.0));
if ($t662) { break 1; }
$l15 = 1.0;
} while (false);
do {
$l4 = $l36 + (-9.0);
$t663 = ($l4 < (1.0));
if ($t663) { break 1; }
$t664 = ($l4 != $l4);
if ($t664) { break 1; }
$l35 = $l4;
$t665 = ($l4 != (1.0));
if ($t665) { break 1; }
$l35 = 1.0;
} while (false);
F1396::run(($l7 + 11472) & 0xFFFFFFFF, 3.75, 4.5, $l15, $l35, 0.0, $l23);
$l35 = 1.0;
$l15 = 1.0;
do {
$l4 = $l14 + (-8.25);
$t666 = ($l4 < (1.0));
if ($t666) { break 1; }
$l15 = 1.0;
$t667 = ($l4 != $l4);
if ($t667) { break 1; }
$l15 = $l4;
$t668 = ($l4 != (1.0));
if ($t668) { break 1; }
$l15 = 1.0;
} while (false);
$l27 = ($l7 + 1736) & 0xFFFFFFFF;
do {
$l4 = $l36 + (-9.75);
$t669 = ($l4 < (1.0));
if ($t669) { break 1; }
$t670 = ($l4 != $l4);
if ($t670) { break 1; }
$l35 = $l4;
$t671 = ($l4 != (1.0));
if ($t671) { break 1; }
$l35 = 1.0;
} while (false);
F2436::run(($l7 + 11472) & 0xFFFFFFFF, 4.125, 4.875, $l15, $l35, 0.0, 4286019447);
__fill($__bloodpdfEngineM, $l27, 0, 64);
if (($addr = $l7 + 16152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1728, $t672);
if (($addr = $l7 + 16144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1720, $t673);
if (($addr = $l7 + 16136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1712, $t674);
if (($addr = $l7 + 16128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t675 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 1704, $t675);
$t676 = F144::run(($l1 + 2000) & 0xFFFFFFFF, ($l7 + 1704) & 0xFFFFFFFF);
$l27 = $t676;
__storeI64($l7 + 1680, 0);
__storeI64($l7 + 1672, 0);
__storeF64($l7 + 1696, $l36);
__storeF64($l7 + 1688, $l14);
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, 0);
__storeI64($l7 + 520, 0);
F145::run(($l7 + 11368) & 0xFFFFFFFF, 13, ($l7 + 1672) & 0xFFFFFFFF, $l22, $l27, 0, 0, ($l7 + 520) & 0xFFFFFFFF);
$t677 = F147::run(($l7 + 11368) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l21 = $t677;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t678;
$t679 = !(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t679) { break 2; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t680;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t682 = ($t681 !== 0);
if ($t682) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
if (($addr = $l7 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t683;
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t684 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t684;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t685);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = ($l27 + 248) & 0xFFFFFFFF;
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = ($l27 + 256) & 0xFFFFFFFF;
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t686, $t687, $t688);
if (($addr = $l7 + 11488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t689);
if (($addr = $l7 + 11480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26, $t690);
if (($addr = $l7 + 11472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t691 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t691);
F872::run($l1, ($l7 + 11368) & 0xFFFFFFFF, $l3, $l6);
__copy($__bloodpdfEngineM, $l0, ($l7 + 11368) & 0xFFFFFFFF, 104);
break 7;
} while (false);
do {
$t692 = ((($l22 + 4294967291) & 0xFFFFFFFF) > 2);
if ($t692) { break 1; }
F666::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1238928);
do {
do {
do {
do {
if (($addr = $l7 + 520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t693 = \ord($__bloodpdfEngineM[$addr]);
$t694 = $t693;
if ($t694) { break 1; }
$l21 = 0;
$l9 = 6;
$l26 = 0;
$l27 = 1051566;
$t695 = ($l22 + 4294967290) & 0xFFFFFFFF;
if ($t695 === 0) { break 4; } elseif ($t695 === 1) { break 2; } else { break 3; }
} while (false);
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t696 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t696;
if (($addr = $l7 + 532) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t697;
if (($addr = $l7 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t698 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t698;
if (($addr = $l7 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t699 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t699;
break 3;
} while (false);
$l9 = 5;
$l27 = 1051982;
break 2;
} while (false);
$l9 = 0;
$l27 = 1097352;
$l21 = 0;
} while (false);
__storeI32($l7 + 11348, $l26);
__storeI32($l7 + 11344, $l27);
__storeI64($l7 + 11360, $l21);
__storeI64($l7 + 11352, $l9);
$l36 = 0.0;
do {
$l27 = (int)((((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0));
$t700 = $l27;
if ($t700) { break 1; }
if (($addr = $l12 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t702 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t703 = \ord($__bloodpdfEngineM[$addr]);
$t704 = F1184::run($l2, $l13, ($l7 + 11344) & 0xFFFFFFFF, $l15, $t701, $t702, $t703);
$l36 = $t704;
} while (false);
if (($addr = $l7 + 16216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t705 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t705;
$l14 = (($l14 > (0.0))) ? $l14 : (4.5);
__storeF64($l7 + 11336, $l14);
if (($addr = $l7 + 16192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t706;
$l35 = (($l35 > (0.0))) ? $l35 : (0.75);
__storeF64($l7 + 11312, $l35);
if (($addr = $l7 + 16208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t707 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t707;
$l17 = (($l17 > (0.0))) ? $l17 : (0.75);
__storeF64($l7 + 11328, $l17);
if (($addr = $l7 + 16200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t708;
$l37 = (($l37 > (0.0))) ? $l37 : (4.5);
__storeF64($l7 + 11320, $l37);
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t710 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t711 = F2433::run(($l12 + 1448) & 0xFFFFFFFF, $l4, ($l27) ? (12.0) : (16.0), (\ceil((((((($l36 + $l14) + $l37) + $t709) + $t710) * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$l4 = $t711;
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t712 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t714 = F2433::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, ((($l33 + $l35) + $l17) + $t712) + $t713);
$l5 = $t714;
__storeI32($l7 + 1668, 4293914607);
$t715 = F104::run(($l12 + 3024) & 0xFFFFFFFF, ($l7 + 1668) & 0xFFFFFFFF);
$t716 = (($t715 & 1) === 0);
if ($t716) { break 3; }
if (($addr = $l12 + 2708) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t717 = \ord($__bloodpdfEngineM[$addr]);
$t718 = ($t717 !== 9);
if ($t718) { break 3; }
__storeI32($l7 + 1664, 4278190080);
$t719 = F104::run(($l12 + 2704) & 0xFFFFFFFF, ($l7 + 1664) & 0xFFFFFFFF);
$t720 = (($t719 & 1) === 0);
if ($t720) { break 3; }
F497::run(($l7 + 8184) & 0xFFFFFFFF, $l1, $l10);
__storeI328($l7 + 10942, 0);
__storeI3216($l7 + 10940, 2);
__storeI32($l7 + 10936, $l25);
__storeI64($l7 + 10928, 4604930618986332160);
__storeI328($l7 + 10926, 0);
__storeI3216($l7 + 10924, 2);
__storeI32($l7 + 10920, $l25);
__storeI64($l7 + 10912, 4604930618986332160);
__storeI328($l7 + 10910, 0);
__storeI3216($l7 + 10908, 2);
__storeI32($l7 + 10904, $l25);
__storeI64($l7 + 10896, 4604930618986332160);
__storeI328($l7 + 10894, 0);
__storeI3216($l7 + 10892, 2);
__storeI32($l7 + 10888, $l25);
__storeI64($l7 + 10880, 4604930618986332160);
do {
$t721 = F1419::run(($l7 + 8944) & 0xFFFFFFFF);
$t722 = (($t721 & 1) === 0);
if ($t722) { break 1; }
__storeI64($l7 + 9000, 0);
__storeI64($l7 + 8992, 0);
__storeI64($l7 + 8984, -4647714812233515008);
__storeI64($l7 + 8976, -4647714812233515008);
__storeI64($l7 + 8968, 4609434218613702656);
__storeI64($l7 + 8960, 4609434218613702656);
__storeI64($l7 + 8952, 4609434218613702656);
__storeI64($l7 + 8944, 4609434218613702656);
} while (false);
if (($addr = $l7 + 11008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t723;
$t724 = F139::run($l1, ($l7 + 8184) & 0xFFFFFFFF);
$l22 = $t724;
break 6;
} while (false);
F666::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1238928);
do {
do {
if (($addr = $l7 + 520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t725 = \ord($__bloodpdfEngineM[$addr]);
$t726 = ($t725 === 1);
if ($t726) { break 1; }
$l9 = 0;
$l27 = 0;
$l26 = 1097352;
$l21 = 0;
break 2;
} while (false);
if (($addr = $l7 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t727 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t727;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t728 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t728;
if (($addr = $l7 + 532) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t729 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t729;
if (($addr = $l7 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t730 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t730;
} while (false);
__storeI64($l7 + 8160, $l21);
__storeI64($l7 + 8152, $l9);
__storeI32($l7 + 8148, $l27);
__storeI32($l7 + 8144, $l26);
F666::run(($l7 + 520) & 0xFFFFFFFF, $l8, $l3, 1238688);
do {
do {
if (($addr = $l7 + 520) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t731 = \ord($__bloodpdfEngineM[$addr]);
$t732 = $t731;
if ($t732) { break 1; }
__storeI64($l7 + 8124, 0);
__storeI32($l7 + 8120, 1097352);
__storeI64($l7 + 8132, 0);
__storeI32($l7 + 8140, 0);
break 2;
} while (false);
if (($addr = $l7 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t733 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8136, $t733);
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8128, $t734);
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8120, $t735);
} while (false);
do {
do {
do {
$t736 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) !== 0);
if ($t736) { break 1; }
if (($addr = $l7 + 8136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t737 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t737;
if (($addr = $l7 + 8128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t738 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = ((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t738) === 0)) ? $l31 : 4285887861;
$l27 = ($l7 + 8120) & 0xFFFFFFFF;
$t739 = ($l21 < 1);
if ($t739) { break 3; }
$l22 = ($l7 + 8144) & 0xFFFFFFFF;
break 2;
} while (false);
if (($addr = $l7 + 8136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t740 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t740;
do {
$t741 = ($l22 !== 8);
if ($t741) { break 1; }
do {
$t742 = ($l9 < 1);
if ($t742) { break 1; }
F64::run(($l7 + 8120) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 8100, 0);
__storeI32($l7 + 8096, 1097352);
__storeI64($l7 + 8108, 0);
__storeI32($l7 + 8116, 0);
F1028::run(($l7 + 8072) & 0xFFFFFFFF, ($l7 + 8144) & 0xFFFFFFFF);
do {
$t743 = ($l21 < 1);
if ($t743) { break 1; }
F64::run(($l7 + 8144) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t744;
do {
if (($addr = $l7 + 8088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t745 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t746 = ($t745 === 0);
if ($t746) { break 1; }
$t747 = __loadI6432U($l7 + 8072);
F85::run($t747);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t748 = (((int)(($l21 === 0))) === 0);
if ($t748) { break 1; }
$l27 = ($l7 + 8096) & 0xFFFFFFFF;
break 5;
} while (false);
F186::run(($l7 + 8096) & 0xFFFFFFFF, 1048963, 3, 1139211297);
$l21 = (\is_int($v64 = $l21 + -1) ? $v64 : __add64($l21, -1));
continue 1;
}
} while (false);
$l27 = ($l7 + 8144) & 0xFFFFFFFF;
$t749 = ($l9 < 1);
if ($t749) { break 2; }
$l22 = ($l7 + 8120) & 0xFFFFFFFF;
} while (false);
F64::run($l22);
} while (false);
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t750 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t750;
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t751 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t751;
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t752 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t752;
__storeI64($l7 + 8064, $l21);
__storeI64($l7 + 8056, $l9);
__storeI64($l7 + 8048, $l11);
if (($addr = $l7 + 16192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t753 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t753;
if (($addr = $l7 + 16200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l35 = $t754;
if (($addr = $l7 + 16208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t755 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t755;
if (($addr = $l7 + 16216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t756 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t756;
$t757 = F1365::run($l8, $l3, 1244088, 20);
$l27 = $t757;
$l37 = 0.0;
$l14 = (($l14 > (0.0))) ? $l14 : (1.5);
$l22 = (int)(($l17 > (0.0)));
$l35 = (($l35 > (0.0))) ? $l35 : (1.5);
$l26 = (int)(($l36 > (0.0)));
do {
$l40 = $l15 * (1.3333333333333333);
if (($addr = $l12 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t759 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t760 = \ord($__bloodpdfEngineM[$addr]);
$t761 = F1184::run($l2, $l13, 1243920, $l15, $t758, $t759, $t760);
$l42 = $t761 * (1.3333333333333333);
$t762 = \floor((($l40 * (1.05)) + (0.5)));
$l40 = \floor((((($l42 > (1.0))) ? $l42 : ($l40 * (0.525))) + (0.5)));
$l42 = $t762 - $l40;
$t763 = (((int)(($l42 >= (0.0)))) === 0);
if ($t763) { break 1; }
$l37 = $l42;
$t764 = ($l42 != (0.0));
if ($t764) { break 1; }
$l37 = 0.0;
} while (false);
$l17 = ($l22) ? $l17 : (0.75);
$l36 = ($l26) ? $l36 : (0.75);
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t765 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t766 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t765 + ($t766 + ($l35 + ($l14 + ((($l40 * ((float)$l27)) + $l37) * (0.75)))));
$t767 = ($l37 < $l4);
if ($t767) { break 3; }
$t768 = ($l4 != $l4);
if ($t768) { break 3; }
$l40 = $l4;
$t769 = ($l37 != $l4);
if ($t769) { break 4; }
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l37))[1]))))[1];
break 4;
} while (false);
F48::run(569605648, 997);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1935::run(($l7 + 8168) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, 4293914607, $l25, 0.0, 0);
if (($addr = $l7 + 8176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t770 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t770;
if (($addr = $l7 + 8168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t771 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t771;
break 3;
} while (false);
$l40 = $l37;
} while (false);
$t772 = F2433::run(($l12 + 1448) & 0xFFFFFFFF, $l4, 16.0, $l40);
$l4 = $t772;
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t773 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t774 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t775 = F2433::run(($l12 + 1472) & 0xFFFFFFFF, $l5, 12.0, ((($l33 + $l36) + $l17) + $t773) + $t774);
$l5 = $t775;
__storeI32($l7 + 1660, 4294967295);
do {
do {
$t776 = F104::run(($l12 + 3024) & 0xFFFFFFFF, ($l7 + 1660) & 0xFFFFFFFF);
$t777 = (($t776 & 1) === 0);
if ($t777) { break 1; }
if (($addr = $l12 + 2708) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t778 = \ord($__bloodpdfEngineM[$addr]);
$t779 = ((int)(($t778 !== 8))) | $l20;
if ($t779) { break 1; }
$l27 = 1;
F2435::run(($l7 + 8032) & 0xFFFFFFFF, $l1, $l10, 1);
break 2;
} while (false);
F1935::run(($l7 + 8032) & 0xFFFFFFFF, $l1, $l10, ($l7 + 16160) & 0xFFFFFFFF, ($l20) ? 1307570159 : 4294967295, $l25, 0.0, 1);
$l27 = 0;
} while (false);
__storeI32($l7 + 8028, $l31);
if (($addr = $l7 + 8032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t780 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t780;
do {
do {
do {
$t781 = (((($l21 < -6917529027641081856)) ? (((($l21 >> 56) & 255)) & 31) : $l9) === 0);
if ($t781) { break 1; }
$l26 = 1;
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t782 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t783 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t784 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t785 = F126::run($l2, ($l1 + 1752) & 0xFFFFFFFF, $l13, ($l7 + 8048) & 0xFFFFFFFF, $l15, ($l7 + 8028) & 0xFFFFFFFF, $l14 + $t782, $l16 + ($t783 + $l36), $t784, 0.0, 1, $l19, $l18, 0);
$l34 = $t785;
$t786 = ($l21 >= 1);
if ($t786) { break 2; }
break 3;
} while (false);
$l26 = 0;
$l34 = 0;
$t787 = ($l21 < 1);
if ($t787) { break 2; }
} while (false);
F64::run(($l7 + 8048) & 0xFFFFFFFF);
} while (false);
do {
do {
$t788 = ($l27 === 0);
if ($t788) { break 1; }
__storeI64($l7 + 7960, 0);
__storeI64($l7 + 7968, 0);
__storeI64($l7 + 7976, 0);
__storeI64($l7 + 7984, 0);
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 8016, $l14 + $t789);
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t790 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 8008, $l17 + $t790);
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t791 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 8000, $l35 + $t791);
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t792 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 7992, $l36 + $t792);
break 2;
} while (false);
__storeF64($l7 + 8016, $l14);
__storeF64($l7 + 8008, $l17);
__storeF64($l7 + 8000, $l35);
__storeF64($l7 + 7992, $l36);
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t793 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 7960, $t793);
if (($addr = $l7 + 16168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t794 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 7968, $t794);
if (($addr = $l7 + 16176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t795 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 7976, $t795);
if (($addr = $l7 + 16184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t796 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 7984, $t796);
} while (false);
F2437::run(($l7 + 7856) & 0xFFFFFFFF, $l1, $l3, $l22, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 7992) & 0xFFFFFFFF, ($l7 + 7960) & 0xFFFFFFFF, $l4, $l5, $l34, $l26, $l6);
do {
do {
$t797 = ($l27 === 0);
if ($t797) { break 1; }
__storeI64($l7 + 1632, 0);
__storeI64($l7 + 1624, 0);
__storeF64($l7 + 1648, $l5);
__storeF64($l7 + 1640, $l4);
$l27 = ($l1 + 3080) & 0xFFFFFFFF;
F146::run(($l7 + 7856) & 0xFFFFFFFF, ($l7 + 1624) & 0xFFFFFFFF, ($l1 + 2000) & 0xFFFFFFFF, $l27);
__storeI64($l7 + 7848, 0);
__storeI64($l7 + 7840, 0);
__storeI64($l7 + 7832, 0);
F2230::run(($l7 + 7832) & 0xFFFFFFFF, $l4, $l5, 0.001, 3212211830);
$t798 = F147::run(($l7 + 7856) & 0xFFFFFFFF, $l27);
$l21 = $t798;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t799;
$t800 = !(($l21 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t800) { break 2; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t801;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t803 = ($t802 !== 0);
if ($t803) { break 1; }
__storeI64($l7 + 536, 0);
__storeI64($l7 + 528, $l9);
__storeI32($l7 + 524, 0);
__storeI32($l7 + 520, $l27);
F148::run(($l7 + 520) & 0xFFFFFFFF, $l9, $l9, 1139211297);
if (($addr = $l7 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t804;
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t805;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t806);
__storeI64($l1 + 3088, $l9);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l27);
} while (false);
$l27 = ($l27 + (__mul32((($l21 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l22 = ($l27 + 240) & 0xFFFFFFFF;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($l27 + 248) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l27 = ($l27 + 256) & 0xFFFFFFFF;
if (($addr = $l27) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t809 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t807, $t808, $t809);
if (($addr = $l7 + 7848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t810 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27, $t810);
if (($addr = $l7 + 7840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t811 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t811);
if (($addr = $l7 + 7832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t812 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t812);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l7 + 7856) & 0xFFFFFFFF, 104);
break 3;
} while (false);
F48::run(569605648, 1604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t813 = $l27;
if ($t813) { break 1; }
do {
do {
$t814 = ($l13 < 14);
if ($t814) { break 1; }
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t816 = !__ltu64(((($l13 + 4294967282) & 0xFFFFFFFF)), $t815);
if ($t816) { break 1; }
$t817 = F1288::run(0.0, $l4, $l36, 1);
$l36 = $t817;
break 2;
} while (false);
$l36 = (($l4 > $l36)) ? ((($l4 - $l36) * (0.5)) + (0.0)) : (0.0);
} while (false);
do {
$t818 = ($l14 > $l36);
if ($t818) { break 1; }
$t819 = ($l36 != $l36);
if ($t819) { break 1; }
do {
$t820 = ($l14 == $l36);
if ($t820) { break 1; }
$l14 = $l36;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l36))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
$l27 = 1;
if (($addr = $l7 + 16160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t821 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t822 = F126::run($l2, ($l1 + 1752) & 0xFFFFFFFF, $l13, ($l7 + 11344) & 0xFFFFFFFF, $l15, ($l7 + 16124) & 0xFFFFFFFF, $l14, $l16 + ($t821 + $l35), $l17, 0.0, 1, $l19, $l18, 0);
$l26 = $t822;
$t823 = ($l21 < 1);
if ($t823) { break 3; }
break 2;
} while (false);
$l27 = 0;
$l26 = 0;
$t824 = ($l21 < 1);
if ($t824) { break 2; }
} while (false);
F64::run(($l7 + 11344) & 0xFFFFFFFF);
} while (false);
F2437::run($l0, $l1, $l3, $l22, ($l7 + 16128) & 0xFFFFFFFF, ($l7 + 11312) & 0xFFFFFFFF, ($l7 + 16160) & 0xFFFFFFFF, $l4, $l5, $l26, $l27, $l6);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 16320) & 0xFFFFFFFF;
}
}
