<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1186 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0;
$l61 = 0;
$l62 = 0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0;
$l75 = 0;
$l76 = 0;
$l77 = 0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 1552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
if (($addr = $l3 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l12 = ($l3 + 2312) & 0xFFFFFFFF;
F925::run(($l11 + 352) & 0xFFFFFFFF, $l2, $t0, $l12, $l10);
if (($addr = $l11 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 832, $t1);
if (($addr = $l11 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 824, $t2);
if (($addr = $l11 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 816, $t3);
do {
if (($addr = $l3 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
$t5 = ($l13 === 0);
if ($t5) { break 1; }
if (($addr = $l3 + 2672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t7 = ($l13 === 0);
if ($t7) { break 2; }
do {
do {
$t8 = __loadI64((($l10 + 16) & 0xFFFFFFFF));
$l14 = $t8;
$t9 = __loadI64((($l10 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l14 < -6917529027641081856));
$t10 = ((($l2) ? (((($l14 >> 56) & 255)) & 31) : $t9) !== 4);
if ($t10) { break 1; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI32((($l2) ? $l10 : $t11));
$t13 = ($t12 !== 1667330662);
if ($t13) { break 1; }
$t14 = __loadI32((($l10 + 24) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { break 2; }
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l10 = ($l10 + 32) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t16 = F341::run(($l11 + 816) & 0xFFFFFFFF, 1233480);
$t17 = (($t16 & 1) === 0);
if ($t17) { break 1; }
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t18;
if (($addr = $l11 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l13 < -6917529027641081856));
$l14 = ($l10) ? (((($l13 >> 56) & 255)) & 31) : $t19;
F97::run(($l11 + 984) & 0xFFFFFFFF, $l14);
if (($addr = $l11 + 816) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l10) ? (($l11 + 816) & 0xFFFFFFFF) : $t20;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t21 = !(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t21) { break 1; }
$l10 = ($l13 & 0xFFFFFFFF);
$l15 = (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2));
$t22 = !(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t22) { break 4; }
$l16 = ($l2 + $l10) & 0xFFFFFFFF;
$t23 = __loadI328U((($l16 + 1) & 0xFFFFFFFF));
$t24 = ($t23 !== 47);
if ($t24) { break 4; }
$t25 = __loadI328U((($l2 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l17 = $t25;
do {
do {
do {
if (($addr = $l16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$l16 = $t26;
$t27 = ($l16 + 4294967247) & 0xFFFFFFFF;
if ($t27 === 0) { break 3; } elseif ($t27 === 1) { break 2; } elseif ($t27 === 2) { break 1; } else { break 2; }
} while (false);
$t28 = (($l17 & 255) !== 52);
if ($t28) { break 6; }
$l10 = 1048576;
$l15 = 2;
break 5;
} while (false);
$t29 = ($l16 !== 50);
if ($t29) { break 5; }
$t30 = (($l17 & 255) !== 51);
if ($t30) { break 5; }
$l10 = 1049024;
$l15 = 3;
break 4;
} while (false);
$l16 = (($l17 + 4294967246) & 0xFFFFFFFF) & 255;
$t31 = ($l16 < 3);
if ($t31) { break 2; }
break 4;
} while (false);
F264::run(($l11 + 328) & 0xFFFFFFFF, ($l11 + 984) & 0xFFFFFFFF);
if (($addr = $l11 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t32;
if (($addr = $l11 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t33;
if (($addr = $l11 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t34;
do {
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t36 = ($t35 < 1);
if ($t36) { break 1; }
F64::run(($l11 + 816) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 832, $l13);
__storeI64($l11 + 824, $l14);
__storeI32($l11 + 820, 0);
__storeI32($l11 + 816, $l10);
break 6;
} while (false);
$t37 = __loadI64((($l16 << (3 & 31)) & 0xFFFFFFFF) + 1230984);
$l15 = $t37;
$t38 = ($l15 === 0);
if ($t38) { break 2; }
$t39 = __loadI32((($l16 << (2 & 31)) & 0xFFFFFFFF) + 1230968);
$l10 = $t39;
} while (false);
F98::run(($l11 + 984) & 0xFFFFFFFF, $l10, $l15);
$l15 = 3;
break 2;
} while (false);
$t40 = __loadI328U((($l2 + $l10) & 0xFFFFFFFF));
F99::run(($l11 + 984) & 0xFFFFFFFF, $t40);
$l15 = 1;
} while (false);
$l13 = (\is_int($v64 = $l13 + $l15) ? $v64 : __add64($l13, $l15));
continue 1;
}
} while (false);
do {
do {
do {
if (($addr = $l3 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t41;
$t42 = ($l10 > 5);
if ($t42) { break 1; }
$l18 = 1;
$t43 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 44) === 0);
if ($t43) { break 1; }
F1350::run(($l11 + 304) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l10);
if (($addr = $l11 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t44;
if (($addr = $l11 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t45;
if (($addr = $l11 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t46;
if (($addr = $l11 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t47;
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 >= 1);
if ($t49) { break 2; }
break 3;
} while (false);
if (($addr = $l3 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1351::run(($l11 + 280) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l10, $t50);
$l18 = 0;
if (($addr = $l11 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t51;
if (($addr = $l11 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t52;
if (($addr = $l11 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t53;
if (($addr = $l11 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t54;
if (($addr = $l11 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t56 = ($t55 < 1);
if ($t56) { break 2; }
} while (false);
F64::run(($l11 + 816) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 792, $l16);
__storeI32($l11 + 796, $l2);
__storeI64($l11 + 800, $l14);
__storeI64($l11 + 808, $l13);
do {
do {
$t57 = (((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) !== 0);
if ($t57) { break 1; }
$t58 = ($l13 < 1);
if ($t58) { break 2; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
break 2;
} while (false);
$t59 = F1369::run($l1, $l3);
$l17 = $t59;
if (($addr = $l3 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t60;
$t61 = F116::run($l1, $l17, $l19);
$l20 = $t61;
$t62 = F117::run($l1, $l17, $l19);
$l21 = $t62;
$t63 = F1174::run($l1, $l17, $l3);
$l22 = $t63;
if (($addr = $l3 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t65 = __loadI64((($l3 + 1960) & 0xFFFFFFFF));
if (($addr = $l3 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l23 = $t66;
if (($addr = $l3 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$l24 = $t67;
$t68 = F1219::run($l1, $l17, $t64, $t65, $l23, $l24, 32);
$l25 = $t68;
$l26 = $l19;
do {
if (($addr = $l3 + 3101) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t69;
$t70 = ($l27 !== 2);
if ($t70) { break 1; }
$l26 = 0.0;
$t71 = ($l19 <= (0.0));
if ($t71) { break 1; }
$l26 = (\floor(((($l19 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
} while (false);
if (($addr = $l3 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l28 = $t72;
if (($addr = $l3 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t73;
if (($addr = $l3 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t74 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t74;
$t75 = F1184::run($l1, $l25, 1244232, $l26, $l28, $l29, $l30);
$l31 = $t75;
if (($addr = $l3 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l32 = $t76;
F1175::run(($l11 + 720) & 0xFFFFFFFF, $l1, $l17, $l3);
do {
$t77 = (($l8 & 1) === 0);
if ($t77) { break 1; }
__storeI64($l11 + 720, 0);
__storeI328($l11 + 780, 0);
__storeI64($l11 + 728, 0);
__storeI328($l11 + 736, 0);
} while (false);
$l2 = (int)(($l10 === 4));
__copy($__bloodpdfEngineM, ($l11 + 648) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, 72);
__storeF64($l11 + 672, $l26);
$t78 = F152::run($l3);
$l8 = $t78 & 1;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0.0;
do {
$l37 = $l7 & 1;
$t79 = ($l37 === 0);
if ($t79) { break 1; }
$t80 = F252::run(($l3 + 1760) & 0xFFFFFFFF, 0.0);
if (($addr = $l3 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t82 = __loadI328U((($l3 + 2756) & 0xFFFFFFFF));
$t83 = F941::run($t81, $t82);
$l34 = $t80 + $t83;
$t84 = F252::run(($l3 + 1712) & 0xFFFFFFFF, 0.0);
if (($addr = $l3 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t86 = __loadI328U((($l3 + 2724) & 0xFFFFFFFF));
$t87 = F941::run($t85, $t86);
$l35 = $t84 + $t87;
$t88 = F252::run(($l3 + 1688) & 0xFFFFFFFF, 0.0);
if (($addr = $l3 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t90 = __loadI328U((($l3 + 2708) & 0xFFFFFFFF));
$t91 = F941::run($t89, $t90);
$l33 = $t88 + $t91;
$t92 = F252::run(($l3 + 1736) & 0xFFFFFFFF, 0.0);
if (($addr = $l3 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t94 = __loadI328U((($l3 + 2740) & 0xFFFFFFFF));
$t95 = F941::run($t93, $t94);
$l36 = $t92 + $t95;
} while (false);
$l38 = ((($l11 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l16 = $l18 | $l2;
$l26 = -$l21;
$l39 = $l31 + $l32;
$l40 = ($l37) ? $l4 : 4294967295;
$l41 = ($l8) ? $l4 : 4294967295;
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t96;
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t97;
$l42 = $l7 & 1;
$l43 = ($l11 + 1176) & 0xFFFFFFFF;
$l44 = ($l11 + 1304) & 0xFFFFFFFF;
$l45 = ($l11 + 1272) & 0xFFFFFFFF;
$l46 = ((($l11 + 1008) & 0xFFFFFFFF) + 72) & 0xFFFFFFFF;
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t98;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t99;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t100;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t101;
$l51 = (($l11 + 1456) & 0xFFFFFFFF) | 4;
$l52 = ($l11 + 1152) & 0xFFFFFFFF;
$l53 = ((($l11 + 1008) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l54 = ((($l11 + 1360) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t102;
$l56 = (int)(($l10 === 5));
$l57 = ($l3 + 1960) & 0xFFFFFFFF;
$l13 = 0;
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
do {
do {
do {
do {
do {
do {
$t103 = !(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t103) { break 1; }
if (($addr = $l11 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t105;
$l37 = (int)(($l58 < -6917529027641081856));
$l8 = ($l37) ? (($l11 + 792) & 0xFFFFFFFF) : $t104;
$l59 = ($l13 & 0xFFFFFFFF);
$l10 = ($l8 + $l59) & 0xFFFFFFFF;
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t106;
$t107 = (($l16 & ((int)(($l2 === 10)))) === 0);
if ($t107) { break 2; }
__storeI328($l11 + 1008, 4);
F1191::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l17, 0.0, $l20, $l26, $l22, $l6);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 17;
} while (false);
do {
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = ($t108 < 1);
if ($t109) { break 1; }
F64::run(($l11 + 792) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t110;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t111;
$t112 = ($l15 === 0);
if ($t112) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t113;
$l14 = $l13;
break 3;
} while (false);
do {
$t114 = ($l18 ^ 1) | ((int)(($l2 !== 9)));
if ($t114) { break 1; }
if (($addr = $l3 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t115;
if (($addr = $l3 + 3057) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l11 + 1024, $t116);
__storeF64($l11 + 1016, $l21);
__storeI328($l11 + 1008, 2);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l25, 0.0, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 16;
} while (false);
$t117 = ($l2 === 9);
if ($t117) { break 12; }
$t118 = ($l2 === 32);
if ($t118) { break 12; }
$l60 = 1;
$l15 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l61 = 0;
$t119 = !(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t119) { break 14; }
if (($addr = $l11 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l15 & 0xFFFFFFFF);
$t122 = __loadI328U(((((($t121 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t120) + $l2) & 0xFFFFFFFF));
$l10 = $t122;
$t123 = ($l10 === 9);
if ($t123) { break 14; }
$t124 = ($l10 === 32);
if ($t124) { break 14; }
$l10 = __s8_32($l10 & 255);
$t125 = $l16 & ((int)(($l10 === 10)));
if ($t125) { break 14; }
do {
$t126 = F1370::run(($l11 + 792) & 0xFFFFFFFF, $l13, $l15);
$t127 = (($t126 & 1) === 0);
if ($t127) { break 1; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
break 15;
} while (false);
do {
$t128 = ($l10 !== 63);
if ($t128) { break 1; }
$l60 = 1;
$l62 = 0;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t129 = F1348::run(($l11 + 792) & 0xFFFFFFFF, $l15);
$t130 = (($t129 & 1) === 0);
if ($t130) { continue 2; }
break 16;
} while (false);
do {
$t131 = (($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) < __s32(0));
if ($t131) { break 1; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l60 = 1;
continue 2;
} while (false);
F158::run(($l11 + 608) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l15);
if (($addr = $l11 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t132;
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
if (($addr = $l11 + 608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t133;
$t134 = ($l10 === 173);
if ($t134) { break 1; }
$t135 = ($l10 === 8212);
if ($t135) { break 2; }
do {
$t136 = ($l10 === 8288);
if ($t136) { break 1; }
$t137 = ($l10 !== 8203);
if ($t137) { break 4; }
$l62 = 1;
$l60 = 1;
break 27;
} while (false);
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : __add64($l15, $l58));
$t138 = (($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t138) { break 6; }
$l60 = 0;
$l15 = $l58;
continue 12;
} while (false);
$l61 = 1;
if (($addr = $l3 + 3064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t139 = \ord($__bloodpdfEngineM[$addr]);
$t140 = ($t139 !== 1);
if ($t140) { break 22; }
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : __add64($l15, $l58));
$t141 = (($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t141) { break 6; }
$l60 = 1;
$l15 = $l58;
continue 11;
} while (false);
$l60 = 1;
$t142 = F1349::run(($l11 + 792) & 0xFFFFFFFF, $l15, $l13);
$t143 = (($t142 & 1) === 0);
if ($t143) { break 2; }
break 20;
} while (false);
$t144 = ((($l10 + 4294959085) & 0xFFFFFFFF) > 1);
if ($t144) { break 2; }
} while (false);
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : __add64($l15, $l58));
$t145 = (($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t145) { break 4; }
$l60 = 1;
$l15 = $l58;
$l62 = 0;
$t146 = F1348::run(($l11 + 792) & 0xFFFFFFFF, $l58);
$t147 = (($t146 & 1) === 0);
if ($t147) { continue 8; }
break 22;
} while (false);
if (($addr = $l3 + 3063) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t148 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t148;
do {
$t149 = ((($l10 + 4294963643) & 0xFFFFFFFF) < 4294967291);
if ($t149) { break 1; }
$t150 = $l8 & 1;
if ($t150) { break 1; }
$l10 = 1;
do {
$t151 = (($l15 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t151) { break 1; }
$l10 = 1;
if (($addr = $l11 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (((($t153 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t152) + $l2) & 0xFFFFFFFF;
$t154 = __loadI328U((($l2 + 4294967293) & 0xFFFFFFFF));
$t155 = ($t154 !== 224);
if ($t155) { break 1; }
$l10 = 1;
$t156 = __loadI328U((($l2 + 4294967294) & 0xFFFFFFFF));
$t157 = ($t156 !== 185);
if ($t157) { break 1; }
$t158 = __loadI328U((($l2 + 4294967295) & 0xFFFFFFFF));
$l10 = (int)(($t158 !== 140));
} while (false);
$t159 = $l60 & (((int)((($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) & $l10);
if ($t159) { break 19; }
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : __add64($l15, $l58));
$t160 = (($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t160) { break 5; }
$l60 = 1;
$l15 = $l58;
continue 8;
} while (false);
do {
do {
$t161 = $l8 & 1;
if ($t161) { break 1; }
$t162 = F159::run($l10);
$t163 = $t162 & 1;
if ($t163) { break 2; }
break 8;
} while (false);
$t164 = ((($l10 + 4294955007) & 0xFFFFFFFF) < 2);
if ($t164) { break 1; }
$t165 = ($l10 !== 65292);
if ($t165) { break 7; }
} while (false);
do {
$t166 = (($l60 ^ 4294967295) | ((int)(!(($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))))) & 1;
if ($t166) { break 1; }
$l60 = 1;
$t167 = F162::run($l10);
$t168 = (($t167 & 1) === 0);
if ($t168) { break 18; }
} while (false);
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : __add64($l15, $l58));
$t169 = (($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t169) { break 5; }
$l60 = 1;
$l15 = $l58;
$t170 = F160::run($l10);
$t171 = $t170 & 1;
if ($t171) { continue 7; }
$t172 = !(($l58 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t172) { continue 7; }
do {
if (($addr = $l11 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t175 = __loadI328U(((((($t174 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t173) + (($l58 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = ($t175 + 4294967287) & 0xFFFFFFFF;
$t176 = ($l10 > 23);
if ($t176) { break 1; }
$t177 = ((1 << ($l10 & 31)) & 0xFFFFFFFF) & 8388611;
if ($t177) { continue 8; }
} while (false);
F158::run(($l11 + 592) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l15);
if (($addr = $l11 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t178;
$t179 = ($l10 === 8288);
if ($t179) { continue 7; }
$l60 = 1;
$l62 = 0;
$t180 = F162::run($l10);
$t181 = $t180 & 1;
if ($t181) { continue 7; }
break 21;
} while (false);
F45::run(950921479, 562);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 702);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 750);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l58 = (\is_int($v64 = $l15 + $l58) ? $v64 : __add64($l15, $l58));
$t182 = (($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t182) { break 1; }
$l60 = 1;
$l15 = $l58;
continue 2;
} while (false);
break;
}
F45::run(950921479, 808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t183 = !(($l55 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t183) { break 2; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t184;
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l13);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l10);
F1182::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
if (($addr = $l11 + 1008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t185;
if (($addr = $l11 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t186;
if (($addr = $l11 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t187;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l14);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
$l58 = (\is_int($v64 = $l13 - $l55) ? $v64 : __sub64($l13, $l55));
$l13 = ((($l13 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN))) ? 0 : $l58;
$l10 = ((((__mul32((($l55 & 0xFFFFFFFF)), 352)) + $l10) & 0xFFFFFFFF) + 316) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t188 = ($l13 === 0);
if ($t188) { break 2; }
__storeI32($l10, $l4);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l10 = ($l10 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t189 = $l5;
if ($t189) { break 2; }
$l13 = $l14;
break 7;
} while (false);
$t190 = $l5;
if ($t190) { break 2; }
break 5;
} while (false);
$t191 = (((int)(($l15 === 0))) === 0);
if ($t191) { break 2; }
$l13 = $l14;
} while (false);
$t192 = !(($l55 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t192) { break 3; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t193;
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l13);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l10);
F1182::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
if (($addr = $l11 + 1008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t194;
if (($addr = $l11 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t195;
if (($addr = $l11 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t196;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l58);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
$l14 = $l13;
break 2;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t197;
$l58 = $l14;
} while (false);
$l13 = (\is_int($v64 = $l14 - $l55) ? $v64 : __sub64($l14, $l55));
$l13 = ((($l14 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
$l10 = ((((__mul32((($l55 & 0xFFFFFFFF)), 352)) + $l10) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t198 = (((int)(($l13 === 0))) === 0);
if ($t198) { break 1; }
$l13 = $l58;
break 4;
} while (false);
__storeI32($l10, $l5);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l10 = ($l10 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = 0;
} while (false);
$t199 = (($l7 & 1) === 0);
if ($t199) { break 7; }
$t200 = !(($l55 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t200) { break 7; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t201;
$l2 = 0;
do {
$t202 = ($l15 !== 0);
if ($t202) { break 1; }
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l13);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l10);
F1182::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
if (($addr = $l11 + 1008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t203;
if (($addr = $l11 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t204;
if (($addr = $l11 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t205;
__storeI64($l0 + 16, $l14);
__storeI64($l0 + 8, $l13);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
$l2 = (int)(($l14 === 0));
} while (false);
__storeF64((((($l10 + (__mul32((($l55 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 264) & 0xFFFFFFFF), $l34);
do {
$l14 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$t206 = !(($l55 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t206) { break 1; }
$t207 = __loadI328U((($l10 + (__mul32((($l14 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF));
$l14 = (($t207 === 5)) ? ((\is_int($v64 = $l13 + -2) ? $v64 : __add64($l13, -2))) : $l14;
} while (false);
do {
$t208 = ($l2 === 0);
if ($t208) { break 1; }
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1016, $l13);
__storeI32($l11 + 1012, 0);
__storeI32($l11 + 1008, $l10);
F1182::run(($l11 + 1008) & 0xFFFFFFFF, $l13, $l13, 1901842959);
if (($addr = $l11 + 1008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t209;
if (($addr = $l11 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t210;
if (($addr = $l11 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t211);
__storeI64($l0 + 8, $l13);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
__storeF64((((($l10 + (__mul32((($l14 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 272) & 0xFFFFFFFF), $l35);
break 7;
} while (false);
$l62 = 0;
break 4;
} while (false);
$l62 = 0;
$l60 = 1;
break 3;
} while (false);
do {
do {
do {
do {
$t212 = ($l18 === 0);
if ($t212) { break 1; }
$t213 = $l56;
if ($t213) { break 2; }
$l63 = (\is_int($v64 = $l14 - $l13) ? $v64 : __sub64($l14, $l13));
$l10 = ($l8 + $l59) & 0xFFFFFFFF;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t214 = ($l63 !== $l15);
if ($t214) { break 1; }
$l15 = $l63;
$l63 = $l14;
break 6;
} while (false);
do {
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t215 = \ord($__bloodpdfEngineM[$addr]);
$t216 = ($t215 !== 32);
if ($t216) { break 1; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
continue 2;
} while (false);
break;
}
$l63 = (\is_int($v64 = $l13 + $l15) ? $v64 : __add64($l13, $l15));
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t217 = ($l14 !== $l13);
if ($t217) { break 1; }
$l13 = $l14;
break 4;
} while (false);
do {
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t218 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t218;
$t219 = ($l2 === 32);
if ($t219) { break 1; }
$t220 = ($l2 !== 9);
if ($t220) { break 4; }
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
} while (false);
$l63 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$l15 = ((int)(($l2 === 32)));
break 2;
} while (false);
__storeI328($l11 + 1040, 1);
__storeI64($l11 + 1032, 0);
__storeI64($l11 + 1024, 1);
__storeI32($l11 + 1020, 0);
__storeI32($l11 + 1016, 1093912);
__storeI328($l11 + 1008, 1);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 648) & 0xFFFFFFFF, $l40, $l41, $l25, $l39, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
continue 4;
} while (false);
__storeI32($l11 + 500, 0);
__storeI32($l11 + 496, $l8);
__storeI64($l11 + 512, (($l58 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = ($l37) ? (((($l58 >> 56) & 255)) & 31) : $t221;
__storeI64($l11 + 504, $l58);
do {
$t222 = (($l63 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t222) { break 1; }
$t223 = (($l58 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t223) { break 1; }
F521::run(($l11 + 256) & 0xFFFFFFFF, ($l11 + 496) & 0xFFFFFFFF, $l13, $l63, 0, 1901842959);
if (($addr = $l11 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t224;
__storeI64($l11 + 624, $l58);
if (($addr = $l11 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t225;
__storeI64($l11 + 640, $l13);
if (($addr = $l11 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t226;
__storeI64($l11 + 632, $l64);
__storeI64($l11 + 488, $l13);
__storeI64($l11 + 472, $l58);
__storeI64($l11 + 480, $l64);
do {
do {
$t227 = ($l13 > 0);
if ($t227) { break 1; }
$t228 = ($l13 !== -5764607523034234880);
if ($t228) { break 2; }
} while (false);
F73::run(($l11 + 472) & 0xFFFFFFFF);
} while (false);
do {
$t229 = ($l13 < 1);
if ($t229) { break 1; }
F64::run(($l11 + 624) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l38 + 16, $t230);
if (($addr = $l11 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l38 + 8, $t231);
if (($addr = $l11 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l38, $t232);
$t233 = F1184::run($l1, $l25, ($l11 + 472) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t233;
__storeI328($l11 + 1040, 0);
__storeI328($l11 + 1008, 1);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l25, $l21 + ($l32 * (__u64tof($l15))), $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l13 = $l63;
continue 4;
} while (false);
F48::run(950921479, 370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l62 = 0;
$l60 = 0;
} while (false);
do {
$t234 = !(($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t234) { break 1; }
__storeI32($l11 + 452, 0);
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t235;
__storeI64($l11 + 464, (($l58 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l11 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l58 < -6917529027641081856));
__storeI32($l11 + 448, ($l10) ? (($l11 + 792) & 0xFFFFFFFF) : $t236);
if (($addr = $l11 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = ($l10) ? (((($l58 >> 56) & 255)) & 31) : $t237;
__storeI64($l11 + 456, $l58);
do {
do {
do {
do {
do {
do {
$t238 = (($l58 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t238) { break 1; }
F521::run(($l11 + 232) & 0xFFFFFFFF, ($l11 + 448) & 0xFFFFFFFF, $l13, $l15, 0, 1901842959);
if (($addr = $l11 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t239;
__storeI64($l11 + 568, $l58);
if (($addr = $l11 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t240;
__storeI64($l11 + 584, $l13);
if (($addr = $l11 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t241;
__storeI64($l11 + 576, $l63);
__storeI64($l11 + 560, $l13);
__storeI64($l11 + 544, $l58);
__storeI64($l11 + 552, $l63);
do {
do {
$t242 = ($l13 > 0);
if ($t242) { break 1; }
$t243 = ($l13 !== -5764607523034234880);
if ($t243) { break 2; }
} while (false);
F73::run(($l11 + 544) & 0xFFFFFFFF);
} while (false);
do {
$t244 = ($l13 < 1);
if ($t244) { break 1; }
F64::run(($l11 + 568) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t245;
if (($addr = $l11 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t246;
if (($addr = $l11 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 976, $t247);
__storeI64($l11 + 968, $l58);
__storeI64($l11 + 960, $l13);
if (($addr = $l3 + 3065) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t248 = \ord($__bloodpdfEngineM[$addr]);
$t249 = ($t248 !== 1);
if ($t249) { break 5; }
if (($addr = $l3 + 3064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t250 = \ord($__bloodpdfEngineM[$addr]);
$t251 = $t250;
if ($t251) { break 5; }
F65::run(($l11 + 208) & 0xFFFFFFFF, $l12);
if (($addr = $l11 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t252;
__storeI64($l11 + 1376, $l63);
if (($addr = $l11 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1368, $t253);
if (($addr = $l11 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1360, $t254);
F670::run(($l11 + 184) & 0xFFFFFFFF, ($l11 + 1360) & 0xFFFFFFFF);
if (($addr = $l11 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t255;
if (($addr = $l11 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t256;
if (($addr = $l11 + 188) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t257;
if (($addr = $l11 + 184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t258;
do {
$t259 = ($l63 < 1);
if ($t259) { break 1; }
F64::run(($l11 + 1360) & 0xFFFFFFFF);
} while (false);
__storeI32($l11 + 1012, $l2);
__storeI32($l11 + 1008, $l10);
__storeI64($l11 + 1024, $l13);
__storeI64($l11 + 1016, $l58);
do {
$l63 = (($l13 >> 56) & 255);
$l2 = (int)(($l13 < -6917529027641081856));
$t260 = __ltu64(1, (($l2) ? ($l63 & 30) : $l58));
if ($t260) { break 1; }
$t261 = ($l13 >= 1);
if ($t261) { break 4; }
break 6;
} while (false);
$t262 = F66::run(($l11 + 1008) & 0xFFFFFFFF, 1220824);
$t263 = (($t262 & 1) === 0);
if ($t263) { break 2; }
do {
do {
do {
do {
$t264 = ((($l2) ? ($l63 & 31) : $l58) !== 2);
if ($t264) { break 1; }
$t265 = ($l13 >= 1);
if ($t265) { break 2; }
break 4;
} while (false);
$t266 = __loadI328U((((($l2) ? (($l11 + 1008) & 0xFFFFFFFF) : $l10) + 2) & 0xFFFFFFFF));
$l10 = $t266;
$t267 = ($l10 !== 45);
if ($t267) { break 2; }
$t268 = ($l13 < 1);
if ($t268) { break 3; }
} while (false);
F64::run(($l11 + 1008) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t269 = ($l13 < 1);
if ($t269) { break 1; }
F64::run(($l11 + 1008) & 0xFFFFFFFF);
} while (false);
$t270 = ($l10 !== 95);
if ($t270) { break 6; }
} while (false);
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t271;
if (($addr = $l11 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t273 = __ltu64(((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t272), 5);
if ($t273) { break 5; }
$t274 = F1371::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF);
$t275 = (($t274 & 1) === 0);
if ($t275) { break 5; }
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t276;
if (($addr = $l11 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l64 < -6917529027641081856));
$l63 = ($l10) ? (((($l64 >> 56) & 255)) & 31) : $t277;
$l65 = 0;
if (($addr = $l11 + 960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t278;
$l10 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t279 = ($l63 !== $l65);
if ($t279) { break 1; }
$l65 = $l63;
break 6;
} while (false);
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t280 = \ord($__bloodpdfEngineM[$addr]);
$t281 = ((((($t280 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t281) { break 5; }
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l65 = (\is_int($v64 = $l65 + 1) ? $v64 : __add64($l65, 1));
continue 1;
}
} while (false);
F48::run(950921479, 830);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t282 = ($l13 < 1);
if ($t282) { break 3; }
} while (false);
F64::run(($l11 + 1008) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = ((($l8 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l13 = $l63;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = $l13;
$t283 = !(($l65 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t283) { break 2; }
$l13 = (\is_int($v64 = $l58 + -1) ? $v64 : __add64($l58, -1));
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t284 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t284;
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$t285 = ((((($l2 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t285) { continue 1; }
break;
}
$t286 = __ltu64(((\is_int($v64 = $l58 - $l65) ? $v64 : __sub64($l58, $l65))), 5);
if ($t286) { break 1; }
__storeI64($l11 + 872, $l63);
__storeI32($l11 + 868, 0);
__storeI32($l11 + 864, $l8);
__storeI64($l11 + 880, (($l64 === 0)) ? 0 : -5764607523034234880);
F521::run(($l11 + 160) & 0xFFFFFFFF, ($l11 + 864) & 0xFFFFFFFF, $l65, $l58, 0, 73452479);
if (($addr = $l11 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t287;
__storeI64($l11 + 936, $l58);
if (($addr = $l11 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t288;
__storeI64($l11 + 952, $l13);
if (($addr = $l11 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t289;
__storeI64($l11 + 944, $l63);
__storeI64($l11 + 928, $l13);
__storeI64($l11 + 912, $l58);
__storeI64($l11 + 920, $l63);
do {
do {
$t290 = ($l13 > 0);
if ($t290) { break 1; }
$t291 = ($l13 !== -5764607523034234880);
if ($t291) { break 2; }
} while (false);
F73::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
do {
$t292 = ($l13 < 1);
if ($t292) { break 1; }
F64::run(($l11 + 936) & 0xFFFFFFFF);
} while (false);
$l63 = 0;
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
$l59 = 1;
$l37 = 0;
do {
if (($addr = $l11 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l66 = $t293;
if (($addr = $l11 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l66 < -6917529027641081856));
$l67 = ($l10) ? (((($l66 >> 56) & 255)) & 31) : $t294;
$t295 = (($l67 ^ \PHP_INT_MIN) < (5 ^ \PHP_INT_MIN));
if ($t295) { break 1; }
F97::run(($l11 + 1360) & 0xFFFFFFFF, (\is_int($v64 = $l67 + 2) ? $v64 : __add64($l67, 2)));
F1372::run(($l11 + 1360) & 0xFFFFFFFF, 46);
if (($addr = $l11 + 912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l10) ? (($l11 + 912) & 0xFFFFFFFF) : $t296;
$l13 = $l67;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t297 = ($l13 === 0);
if ($t297) { break 2; }
do {
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t298 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t298;
$t299 = (((($l10 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t299) { break 1; }
$l8 = $l10 & 255;
$t300 = ($l8 <= 96);
if ($t300) { break 5; }
$t301 = ($l8 < 123);
if ($t301) { break 2; }
if (($addr = $l11 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t303 = (((int)(($t302 === 0))) === 0);
if ($t303) { break 6; }
break 8;
} while (false);
$l10 = $l10 | 32;
} while (false);
F1372::run(($l11 + 1360) & 0xFFFFFFFF, $l10);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1372::run(($l11 + 1360) & 0xFFFFFFFF, 46);
$l58 = 1;
if (($addr = $l11 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t304;
$t305 = F267::run((\is_int($v64 = $l64 + 1) ? $v64 : __add64($l64, 1)), 1, 949930561);
$l68 = $t305;
F97::run(($l11 + 1528) & 0xFFFFFFFF, 16);
F97::run(($l11 + 1504) & 0xFFFFFFFF, 17);
$l69 = ($l68 & 0xFFFFFFFF);
if (($addr = $l11 + 1360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l70 = $t306;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t307 = ((1288 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t307) { break 4; }
$l10 = ((($l58 & 0xFFFFFFFF)) + 1085531) & 0xFFFFFFFF;
$l2 = $l10;
$l13 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l71 = 1289;
do {
do {
$t308 = ($l13 === 1289);
if ($t308) { break 1; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t309 = \ord($__bloodpdfEngineM[$addr]);
$t310 = ($t309 !== 59);
if ($t310) { break 2; }
$l71 = $l13;
} while (false);
__storeI64($l11 + 1512, 0);
__storeI64($l11 + 1536, 0);
F1372::run(($l11 + 1504) & 0xFFFFFFFF, 0);
$l13 = (\is_int($v64 = $l71 - $l58) ? $v64 : __sub64($l71, $l58));
$l13 = ((($l71 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN))) ? 0 : $l13;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t311 = ($l13 === 0);
if ($t311) { break 2; }
do {
do {
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t312 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t312;
$l8 = ($l2 + 4294967248) & 0xFFFFFFFF;
$t313 = (($l8 & 255) < 10);
if ($t313) { break 1; }
F1372::run(($l11 + 1528) & 0xFFFFFFFF, $l2);
F1372::run(($l11 + 1504) & 0xFFFFFFFF, 0);
break 2;
} while (false);
if (($addr = $l11 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t314;
$l63 = (\is_int($v64 = $l58 + -1) ? $v64 : __add64($l58, -1));
$t315 = (($l58 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t315) { break 4; }
if (($addr = $l11 + 1504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((($t316 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l8);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t317;
$t318 = !__ltu64(((\is_int($v64 = $l63 + -1) ? $v64 : __add64($l63, -1))), $l64);
if ($t318) { break 2; }
$l72 = (\is_int($v64 = $l63 + 1) ? $v64 : __add64($l63, 1));
$l73 = (\is_int($v64 = $l64 - $l63) ? $v64 : __sub64($l64, $l63));
$l58 = 0;
if (($addr = $l11 + 1504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l74 = $t319;
if (($addr = $l11 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t320;
if (($addr = $l11 + 1528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l76 = $t321;
$l59 = $l69;
$l37 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t322 = (($l73 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t322) { break 3; }
$l77 = (\is_int($v64 = $l58 + 1) ? $v64 : __add64($l58, 1));
$l13 = 0;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t323 = ($l63 !== $l13);
if ($t323) { break 1; }
$l10 = 0;
$l13 = $l72;
$l58 = $l75;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t324 = ($l13 === 0);
if ($t324) { break 5; }
$t325 = ($l58 === 0);
if ($t325) { break 4; }
do {
$t326 = __loadI328U((($l74 + $l10) & 0xFFFFFFFF));
$l2 = $t326;
$l8 = ($l59 + $l10) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t327 = \ord($__bloodpdfEngineM[$addr]);
$t328 = ($l2 <= $t327);
if ($t328) { break 1; }
__storeI328($l8, $l2);
} while (false);
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : __add64($l13, -1));
$l58 = (\is_int($v64 = $l58 + -1) ? $v64 : __add64($l58, -1));
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t329 = !__ltu64(((\is_int($v64 = $l58 + $l13) ? $v64 : __add64($l58, $l13))), $l64);
if ($t329) { break 1; }
$l2 = ($l76 + $l10) & 0xFFFFFFFF;
$l8 = ($l37 + $l10) & 0xFFFFFFFF;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t330 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t331 = \ord($__bloodpdfEngineM[$addr]);
$t332 = ($t330 !== $t331);
if ($t332) { break 4; }
continue 2;
} while (false);
break;
}
F48::run(474965280, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(474965280, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l59 = ($l59 + 1) & 0xFFFFFFFF;
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l58 = $l77;
continue 1;
}
} while (false);
F45::run(474965280, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l58 = (\is_int($v64 = $l71 + 1) ? $v64 : __add64($l71, 1));
continue 3;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
break;
}
} while (false);
if (($addr = $l11 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t334 = ($t333 === 0);
if ($t334) { break 3; }
} while (false);
$t335 = __loadI6432U($l11 + 1360);
F85::run($t335);
break 2;
} while (false);
do {
if (($addr = $l11 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t337 = ($t336 === 0);
if ($t337) { break 1; }
$t338 = __loadI6432U($l11 + 1504);
F85::run($t338);
} while (false);
do {
if (($addr = $l11 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t340 = ($t339 === 0);
if ($t340) { break 1; }
$t341 = __loadI6432U($l11 + 1528);
F85::run($t341);
} while (false);
do {
if (($addr = $l11 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t343 = ($t342 === 0);
if ($t343) { break 1; }
F85::run($l70);
} while (false);
$l58 = (\is_int($v64 = $l67 + -4) ? $v64 : __add64($l67, -4));
$l10 = ($l69 + 3) & 0xFFFFFFFF;
$l63 = __add64(((((2 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN))) ? $l64 : 2), -2);
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t344 = ($l58 === $l13);
if ($t344) { break 2; }
$t345 = ($l63 === $l13);
if ($t345) { break 3; }
do {
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t346 = \ord($__bloodpdfEngineM[$addr]);
$t347 = (($t346 & 1) === 0);
if ($t347) { break 1; }
F813::run(($l11 + 1008) & 0xFFFFFFFF, (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2)));
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
continue 1;
}
} while (false);
F85::run($l68 & 4294967295);
if (($addr = $l11 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = (int)(($t348 === 0));
if (($addr = $l11 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t349;
if (($addr = $l11 + 1008) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t350;
break 2;
} while (false);
F48::run(474965280, 242);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t351 = ($l66 < 1);
if ($t351) { break 1; }
F64::run(($l11 + 912) & 0xFFFFFFFF);
} while (false);
$t352 = ($l63 !== 0);
if ($t352) { break 2; }
$t353 = $l59;
if ($t353) { break 1; }
F85::run($l37);
} while (false);
do {
do {
do {
do {
$t354 = ($l27 === 0);
if ($t354) { break 1; }
F1264::run(($l11 + 88) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF, 1, $l12);
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t355;
__storeI64($l11 + 904, $l13);
if (($addr = $l11 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 896, $t356);
if (($addr = $l11 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 888, $t357);
$t358 = F1371::run($l1, $l17, ($l11 + 888) & 0xFFFFFFFF);
$l10 = $t358;
do {
$t359 = ($l13 < 1);
if ($t359) { break 1; }
F64::run(($l11 + 888) & 0xFFFFFFFF);
} while (false);
$t360 = $l10 & 1;
if ($t360) { break 2; }
} while (false);
$t361 = F1371::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF);
$t362 = (($t361 & 1) === 0);
if ($t362) { break 3; }
$t363 = ($l27 === 0);
if ($t363) { break 2; }
} while (false);
F1028::run(($l11 + 1528) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF);
if (($addr = $l11 + 1528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l74 = $t364;
$l69 = ($l74 + 4) & 0xFFFFFFFF;
if (($addr = $l3 + 3101) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t365 = \ord($__bloodpdfEngineM[$addr]);
$l70 = $t365;
$l13 = 0;
if (($addr = $l11 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t366;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t367 = !(($l13 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t367) { break 1; }
$l10 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t368 = __loadI32((($l74 + $l10) & 0xFFFFFFFF));
$l2 = $t368;
$t369 = F1031::run($l2);
$l37 = $t369;
F75::run(($l11 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, 2338211961);
if (($addr = $l11 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t370;
if (($addr = $l11 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t371;
__storeI32($l8, $l2);
__storeI32($l11 + 1508, 0);
__storeI64($l11 + 1520, $l63);
__storeI32($l11 + 1504, $l8);
$l76 = (int)((($l70 & 255) === 2));
$l59 = $l37 | $l76;
$l10 = ($l69 + $l10) & 0xFFFFFFFF;
__storeI64($l11 + 1512, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t372 = ($l58 !== $l13);
if ($t372) { break 1; }
$l13 = $l58;
break 4;
} while (false);
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t373;
$t374 = F1031::run($l8);
$l2 = $t374;
$t375 = ($l37 ^ $l2) & 1;
if ($t375) { break 3; }
$t376 = ($l59 ^ ($l76 | $l2)) & 1;
if ($t376) { break 3; }
F133::run(($l11 + 1504) & 0xFFFFFFFF, $l8);
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l11 + 1544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t378 = ($t377 === 0);
if ($t378) { break 1; }
F85::run($l74);
} while (false);
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t380 = ($t379 < 1);
if ($t380) { break 6; }
F64::run(($l11 + 960) & 0xFFFFFFFF);
break 6;
} while (false);
if (($addr = $l11 + 1504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t381;
if (($addr = $l11 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1029::run(($l11 + 24) & 0xFFFFFFFF, $l2, $t382);
if (($addr = $l11 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t383;
if (($addr = $l11 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t384;
if (($addr = $l11 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t385;
do {
if (($addr = $l11 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t387 = ($t386 === 0);
if ($t387) { break 1; }
F85::run($l2);
} while (false);
__storeI64($l11 + 1496, $l63);
__storeI64($l11 + 1488, $l64);
__storeI32($l11 + 1484, 0);
__storeI32($l11 + 1480, $l10);
do {
do {
$t388 = (($l37 & 1) === 0);
if ($t388) { break 1; }
if (($addr = $l11 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t389;
__storeI64($l11 + 1472, $l63);
if (($addr = $l11 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1464, $t390);
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1456, $t391);
do {
do {
$t392 = ($l63 > 0);
if ($t392) { break 1; }
$t393 = ($l63 !== -5764607523034234880);
if ($t393) { break 2; }
} while (false);
F73::run(($l11 + 1456) & 0xFFFFFFFF);
} while (false);
F1264::run($l11, ($l11 + 1480) & 0xFFFFFFFF, 1, $l12);
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t394;
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t395;
if (($addr = $l11 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t396;
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t397;
if (($addr = $l11 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t399 = ($t398 < 1);
if ($t399) { break 2; }
F64::run(($l11 + 1480) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l51, 0);
__storeI64($l51 + 8, 0);
$l2 = 0;
__storeI32($l51 + 16, 0);
__storeI32($l11 + 1456, 1097352);
} while (false);
__storeI64($l11 + 1448, $l63);
__storeI64($l11 + 1440, $l64);
__storeI32($l11 + 1436, $l2);
__storeI32($l11 + 1432, $l10);
if (($addr = $l3 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t400;
$l31 = $l21;
do {
$t401 = (($l59 & 1) === 0);
if ($t401) { break 1; }
$l31 = 0.0;
$t402 = ($l21 <= (0.0));
if ($t402) { break 1; }
$l31 = (\floor(((($l21 * (1.3333333333333333)) * (0.7)) + (0.5)))) * (0.75);
} while (false);
F1175::run(($l11 + 1360) & 0xFFFFFFFF, $l1, $l17, $l3);
__storeF64($l11 + 1384, $l31);
$t403 = F116::run($l1, $l17, $l21);
$l78 = $t403;
$t404 = F117::run($l1, $l17, $l21);
$l79 = $t404;
$t405 = F1174::run($l1, $l17, $l3);
$l21 = $t405;
if (($addr = $l3 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t407 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l3 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t408 = \ord($__bloodpdfEngineM[$addr]);
$t409 = F1337::run($l1, $l17, ($l11 + 1432) & 0xFFFFFFFF, $l31, $t406, $t407, $t408);
$l31 = $t409;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 16, $t410);
if (($addr = $l11 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 16, $t411);
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 8, $t412);
if (($addr = $l11 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53, $t413);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52, $t414);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t415 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l52 + 8, $t415);
__storeI328($l11 + 1008, 0);
$l79 = -$l79;
do {
do {
if (($addr = $l11 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t416;
$t417 = ($l63 > 0);
if ($t417) { break 1; }
$t418 = ($l63 !== -5764607523034234880);
if ($t418) { break 2; }
} while (false);
F73::run($l52);
} while (false);
__copy($__bloodpdfEngineM, $l46, ($l11 + 1360) & 0xFFFFFFFF, 72);
__storeI64($l45, 0);
__storeI64($l45 + 8, 0);
__storeI32($l11 + 1332, $l17);
__storeI32($l11 + 1328, $l41);
__storeI32($l11 + 1324, 4294967295);
__storeI32($l11 + 1320, $l40);
__storeI328($l11 + 1352, $l42);
__storeF64($l11 + 1264, $l47);
__storeF64($l11 + 1256, $l48);
__storeF64($l11 + 1248, $l49);
__storeF64($l11 + 1240, $l50);
__storeF64($l11 + 1232, $l21);
__storeF64($l11 + 1224, $l21);
__storeF64($l11 + 1216, $l79);
__storeF64($l11 + 1208, $l78);
__storeF64($l11 + 1200, $l31);
__storeI32($l11 + 1336, 0);
__storeF64($l11 + 1296, $l36);
__storeF64($l11 + 1288, $l33);
__storeI64($l44 + 8, 0);
__storeI64($l44, 0);
if (($addr = $l11 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43, $t419);
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43 + 8, $t420);
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43 + 16, $t421);
__storeI32($l11 + 1348, 4294967295);
__storeI64($l11 + 1340, -1);
__storeI328($l11 + 1353, 0);
F1176::run($l0, ($l11 + 1008) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t422 = F1337::run($l1, $l17, ($l11 + 960) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t422;
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 16, $t423);
if (($addr = $l11 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 8, $t424);
if (($addr = $l11 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53, $t425);
__storeI328($l11 + 1008, 0);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
break 3;
} while (false);
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t426;
if (($addr = $l11 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t427;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l58 = $l13;
$t428 = !(($l58 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t428) { break 1; }
F119::run(($l11 + 840) & 0xFFFFFFFF, ($l11 + 960) & 0xFFFFFFFF, $l58);
if (($addr = $l11 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t429;
if (($addr = $l11 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t430;
$t431 = ((($l10 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t431) { continue 3; }
$t432 = ($l10 === 8419);
if ($t432) { continue 3; }
F1373::run(($l11 + 1528) & 0xFFFFFFFF, $l1, $l17, $l3, ($l11 + 960) & 0xFFFFFFFF, $l58);
__storeI32($l11 + 1460, 0);
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t433;
__storeI64($l11 + 1472, (($l13 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l11 + 960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l13 < -6917529027641081856));
__storeI32($l11 + 1456, ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t434);
if (($addr = $l11 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = ($l10) ? (((($l13 >> 56) & 255)) & 31) : $t435;
__storeI64($l11 + 1464, $l64);
do {
if (($addr = $l11 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t436;
$t437 = (($l13 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t437) { break 1; }
$t438 = !(($l64 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t438) { break 3; }
} while (false);
F48::run(36726239, 406);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t440 = ($t439 < 1);
if ($t440) { break 4; }
F64::run(($l11 + 960) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l11 + 1544) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l2 = $t441;
if (($addr = $l11 + 1528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t442;
F521::run(($l11 + 64) & 0xFFFFFFFF, ($l11 + 1456) & 0xFFFFFFFF, $l58, $l13, 0, 73452479);
if (($addr = $l11 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t443;
__storeI64($l11 + 1504, $l64);
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t444;
__storeI64($l11 + 1520, $l58);
if (($addr = $l11 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t445;
__storeI64($l11 + 1512, $l65);
__storeI64($l11 + 1448, $l58);
__storeI64($l11 + 1432, $l64);
__storeI64($l11 + 1440, $l65);
do {
do {
$t446 = ($l58 > 0);
if ($t446) { break 1; }
$t447 = ($l58 !== -5764607523034234880);
if ($t447) { break 2; }
} while (false);
F73::run(($l11 + 1432) & 0xFFFFFFFF);
} while (false);
do {
$t448 = ($l58 < 1);
if ($t448) { break 1; }
F64::run(($l11 + 1504) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1496, $t449);
if (($addr = $l11 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1488, $t450);
if (($addr = $l11 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1480, $t451);
$l21 = $l26;
$l31 = $l20;
$l78 = $l22;
do {
if (($addr = $l3 + 3051) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t452 = \ord($__bloodpdfEngineM[$addr]);
$t453 = ($t452 !== 1);
if ($t453) { break 1; }
$l21 = $l26;
$l31 = $l20;
$l78 = $l22;
$t454 = ($l10 === $l17);
if ($t454) { break 1; }
$t455 = F116::run($l1, $l10, $l19);
$l31 = $t455;
$t456 = F117::run($l1, $l10, $l19);
$l21 = -$t456;
$t457 = F1342::run($l1, $l10, $l19);
$l78 = $t457;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, 72);
__storeI3216($l11 + 1056, $l2);
do {
$t458 = ($l10 === $l17);
if ($t458) { break 1; }
$t459 = F1265::run($l1, $l10, $l23);
__storeI328($l11 + 1070, $t459 & 1);
$l79 = 32767.0;
do {
if (($addr = $l3 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t461 = F1347::run($l1, $l10, $l24, $t460);
$t462 = F1251::run($t461 * (2000.0));
$l80 = $t462;
$t463 = ($l80 > (32767.0));
if ($t463) { break 1; }
$t464 = ($l80 != $l80);
if ($t464) { break 1; }
$t465 = ($l80 == (32767.0));
if ($t465) { break 1; }
$l79 = -32767.0;
$t466 = ($l80 < (-32767.0));
if ($t466) { break 1; }
$l79 = $l80;
$t467 = ($l80 != (-32767.0));
if ($t467) { break 1; }
$l79 = -32767.0;
} while (false);
__storeI3216($l11 + 1058, (($l79 != $l79)) ? 0 : (__sat_s32((__fmin((__fmax($l79, (-32768.0))), (32767.0))))));
} while (false);
do {
do {
$t468 = (($l2 & 65535) === 0);
if ($t468) { break 1; }
$t469 = F123::run($l1, $l10, $l2, $l19, $l28);
$l79 = $t469;
break 2;
} while (false);
$t470 = F1337::run($l1, $l10, ($l11 + 1480) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l79 = $t470;
} while (false);
if (($addr = $l11 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54 + 16, $t471);
if (($addr = $l11 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54 + 8, $t472);
if (($addr = $l11 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l54, $t473);
__storeI328($l11 + 1360, 0);
F1362::run($l0, ($l11 + 1360) & 0xFFFFFFFF, ($l11 + 1008) & 0xFFFFFFFF, $l40, $l41, $l10, $l79, $l31, $l21, $l78, $l9, $l6, $l7, $l33, $l36);
continue 1;
}
} while (false);
$l64 = 0;
if (($addr = $l3 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t476 = F1219::run($l1, $l17, $t474, $t475, $l23, $l24, 45);
$l2 = $t476;
$t477 = F1297::run($l1, $l2, 8208);
$l10 = $t477;
__storeI64($l11 + 1376, 0);
__storeI32($l11 + 1364, 0);
$l10 = $l10 & 1;
__storeI64($l11 + 1368, ($l10) ? 3 : 1);
__storeI32($l11 + 1360, ($l10) ? 1049185 : 1088715);
$t478 = F1184::run($l1, $l2, ($l11 + 1360) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t478;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t479;
$l73 = ((($l71 >> 56) & 255)) & 31;
if (($addr = $l11 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t480;
$l8 = (int)(($l71 < -6917529027641081856));
$l77 = ($l8) ? $l73 : $l72;
$l10 = ($l37 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t481 = ($l63 === $l13);
if ($t481) { break 1; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = (\is_int($v64 = $l65 + $t482) ? $v64 : __add64($l65, $t482));
$t483 = !(($l58 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN));
if ($t483) { break 2; }
F45::run(36726239, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t484 = $l59;
if ($t484) { break 1; }
F85::run($l37);
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t485;
$l73 = ((($l71 >> 56) & 255)) & 31;
if (($addr = $l11 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t486;
} while (false);
$l10 = (int)(($l71 < -6917529027641081856));
$l13 = ($l10) ? $l73 : $l72;
$t487 = !(($l64 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t487) { break 3; }
__storeI64($l11 + 848, $l13);
__storeI32($l11 + 844, 0);
__storeI64($l11 + 856, (($l71 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l11 + 960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 840, ($l10) ? (($l11 + 960) & 0xFFFFFFFF) : $t488);
F521::run(($l11 + 112) & 0xFFFFFFFF, ($l11 + 840) & 0xFFFFFFFF, $l64, $l13, 0, 73452479);
if (($addr = $l11 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t489;
__storeI64($l11 + 1480, $l58);
if (($addr = $l11 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t490;
__storeI64($l11 + 1496, $l13);
if (($addr = $l11 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t491;
__storeI64($l11 + 1488, $l63);
__storeI64($l11 + 1472, $l13);
__storeI64($l11 + 1456, $l58);
__storeI64($l11 + 1464, $l63);
do {
do {
$t492 = ($l13 > 0);
if ($t492) { break 1; }
$t493 = ($l13 !== -5764607523034234880);
if ($t493) { break 2; }
} while (false);
F73::run(($l11 + 1456) & 0xFFFFFFFF);
} while (false);
do {
$t494 = ($l13 < 1);
if ($t494) { break 1; }
F64::run(($l11 + 1480) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l11 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t496 = ($t495 < 1);
if ($t496) { break 1; }
F64::run(($l11 + 960) & 0xFFFFFFFF);
} while (false);
$t497 = F1337::run($l1, $l17, ($l11 + 1456) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t497;
if (($addr = $l11 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 16, $t498);
if (($addr = $l11 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 8, $t499);
if (($addr = $l11 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53, $t500);
__storeI328($l11 + 1008, 0);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
break 5;
} while (false);
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t501 = !(($l64 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t501) { continue 1; }
$t502 = !(($l58 ^ \PHP_INT_MIN) < ($l77 ^ \PHP_INT_MIN));
if ($t502) { continue 1; }
break;
}
__storeI64($l11 + 1440, $l77);
__storeI32($l11 + 1436, 0);
__storeI64($l11 + 1448, (($l71 === 0)) ? 0 : -5764607523034234880);
if (($addr = $l11 + 960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l11 + 1432, ($l8) ? (($l11 + 960) & 0xFFFFFFFF) : $t503);
F521::run(($l11 + 136) & 0xFFFFFFFF, ($l11 + 1432) & 0xFFFFFFFF, $l64, $l58, 0, 73452479);
if (($addr = $l11 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l77 = $t504;
__storeI64($l11 + 1528, $l77);
if (($addr = $l11 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t505;
__storeI64($l11 + 1544, $l64);
if (($addr = $l11 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t506;
__storeI64($l11 + 1536, $l71);
__storeI64($l11 + 904, $l64);
__storeI64($l11 + 888, $l77);
__storeI64($l11 + 896, $l71);
do {
do {
$t507 = ($l64 > 0);
if ($t507) { break 1; }
$t508 = ($l64 !== -5764607523034234880);
if ($t508) { break 2; }
} while (false);
F73::run(($l11 + 888) & 0xFFFFFFFF);
} while (false);
do {
$t509 = ($l64 < 1);
if ($t509) { break 1; }
F64::run(($l11 + 1528) & 0xFFFFFFFF);
} while (false);
if (($addr = $l11 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1520, $t510);
if (($addr = $l11 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1512, $t511);
if (($addr = $l11 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 1504, $t512);
$t513 = F1337::run($l1, $l17, ($l11 + 1504) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l31 = $t513;
if (($addr = $l11 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 16, $t514);
if (($addr = $l11 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53 + 8, $t515);
if (($addr = $l11 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l53, $t516);
__storeI328($l11 + 1008, 0);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l17, $l31, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
__storeI328($l11 + 1008, 5);
F1362::run($l0, ($l11 + 1008) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l40, $l41, $l2, $l21, $l20, $l26, $l22, $l9, $l6, $l7, $l33, $l36);
$l64 = $l58;
continue 2;
} while (false);
break;
}
$t517 = ($l71 < 1);
if ($t517) { break 1; }
F64::run(($l11 + 960) & 0xFFFFFFFF);
} while (false);
$l13 = $l15;
$t518 = ($l60 === 0);
if ($t518) { continue 1; }
do {
do {
do {
do {
do {
do {
$t519 = ($l61 === 0);
if ($t519) { break 1; }
if (($addr = $l11 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (((($t521 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t520) + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
$t522 = ($l15 === 0);
if ($t522) { break 4; }
$t523 = !(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t523) { break 3; }
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t524 = \ord($__bloodpdfEngineM[$addr]);
$t525 = ($t524 !== 194);
if ($t525) { break 3; }
$t526 = __loadI328U((($l10 + 1) & 0xFFFFFFFF));
$t527 = ($t526 !== 173);
if ($t527) { break 3; }
$l10 = ($l10 + 2) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 2) ? $v64 : __add64($l13, 2));
continue 1;
}
} while (false);
$l21 = 0.0;
$l2 = 4294967295;
$t528 = ($l62 === 0);
if ($t528) { break 4; }
if (($addr = $l11 + 792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (((($t530 < -6917529027641081856)) ? (($l11 + 792) & 0xFFFFFFFF) : $t529) + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = (\is_int($v64 = $l15 + 2) ? $v64 : __add64($l15, 2));
$t531 = (($l13 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t531) { break 4; }
$t532 = !(($l13 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN));
if ($t532) { break 5; }
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t533 = \ord($__bloodpdfEngineM[$addr]);
$t534 = ($t533 !== 226);
if ($t534) { break 5; }
$t535 = __loadI328U((($l10 + 1) & 0xFFFFFFFF));
$t536 = ($t535 !== 128);
if ($t536) { break 5; }
$t537 = __loadI328U((($l10 + 2) & 0xFFFFFFFF));
$t538 = ($t537 !== 139);
if ($t538) { break 5; }
$l10 = ($l10 + 3) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l15 + 3) ? $v64 : __add64($l15, 3));
continue 1;
}
} while (false);
if (($addr = $l3 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l57) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t541 = F1219::run($l1, $l17, $t539, $t540, $l23, $l24, 45);
$l10 = $t541;
$t542 = F1297::run($l1, $l10, 8208);
$l2 = $t542;
__storeI64($l11 + 536, 0);
__storeI32($l11 + 524, 0);
$l2 = $l2 & 1;
__storeI64($l11 + 528, ($l2) ? 3 : 1);
__storeI32($l11 + 520, ($l2) ? 1049185 : 1088715);
$t543 = F1184::run($l1, $l10, ($l11 + 520) & 0xFFFFFFFF, $l19, $l28, $l29, $l30);
$l21 = $t543;
$l2 = $l41;
$l8 = $l40;
break 4;
} while (false);
F45::run(950921479, 872);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(950921479, 939);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 4294967295;
$l10 = $l17;
$l13 = $l15;
} while (false);
__storeI328($l11 + 376, 5);
F1362::run($l0, ($l11 + 376) & 0xFFFFFFFF, ($l11 + 720) & 0xFFFFFFFF, $l8, $l2, $l10, $l21, $l20, $l26, $l22, $l9, $l6, $l7 & $l61, $l33, $l36);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l11 + 1552) & 0xFFFFFFFF;
}
}
