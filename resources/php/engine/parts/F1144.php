<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1144 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l78 = 0;
$l79 = 0;
$l80 = 0;
$l81 = 0;
$l82 = 0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0;
$l87 = 0.0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0.0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0.0;
$l101 = 0.0;
$l102 = 0.0;
$l103 = 0.0;
$l104 = 0.0;
$l105 = 0.0;
$l106 = 0.0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0;
$l114 = 0.0;
$l115 = 0.0;
$l116 = 0.0;
$l117 = 0;
$l118 = 0;
$l119 = 0;
$l120 = 0.0;
$l121 = 0.0;
$l122 = 0.0;
$l123 = 0;
$l124 = 0;
$l125 = 0;
$l126 = 0;
$l127 = 0.0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l39 = ($__bloodpdfEngineG0 - 9376) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l39;
do {
do {
do {
do {
do {
do {
$t0 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l40 = 0;
$l41 = 0;
do {
$l42 = ($l3 + (((($l5 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = __loadI64((($l42 + 8) & 0xFFFFFFFF));
$l43 = $t1;
$l44 = (int)(($l43 === 0));
$t2 = $l44;
if ($t2) { break 1; }
F78::run(($l39 + 360) & 0xFFFFFFFF, 0, 0, 0, 104, $l43, 0, 2186586251);
if (($addr = $l39 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t3;
if (($addr = $l39 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t4;
} while (false);
__storeI64($l39 + 2144, $l41);
__storeI64($l39 + 2136, 0);
__storeI32($l39 + 2132, 0);
__storeI32($l39 + 2128, $l40);
do {
if (($addr = $l42 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l45 = $t5;
$t6 = ($l45 === 4294967295);
if ($t6) { break 1; }
$l17 = 0;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l45 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI32((($t9 + (($l45 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t10;
} while (false);
$l46 = 0;
$l47 = 1;
$l48 = $l19 & 1;
$t11 = ($l48 === 0);
if ($t11) { break 6; }
$l46 = 0;
$l47 = 1;
$t12 = $l20 & 1;
if ($t12) { break 6; }
$l46 = 0;
$l47 = 1;
$t13 = $l21 & 1;
if ($t13) { break 6; }
$l46 = 0;
$l47 = 1;
$t14 = $l37 & 1;
if ($t14) { break 6; }
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15;
if ($t16) { break 4; }
$t17 = ($l43 !== $l9);
if ($t17) { break 4; }
$t18 = $l44;
if ($t18) { break 4; }
$t19 = (($l7 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN));
if ($t19) { break 4; }
$l41 = $l13;
$l40 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l41 === 0);
if ($t20) { break 2; }
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l47 = 1;
if (($addr = $l40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t21;
$l40 = ($l40 + 1) & 0xFFFFFFFF;
$t22 = ($l44 === 0);
if ($t22) { continue 1; }
break 5;
}
} while (false);
$t23 = ($l5 === 0);
if ($t23) { break 4; }
$l46 = 0;
$l47 = 1;
$t24 = !__ltu64(((\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1))), $l4);
if ($t24) { break 6; }
$l49 = (\is_int($v64 = $l5 + 2) ? $v64 : __add64($l5, 2));
$l50 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l50 === $l49);
if ($t25) { break 2; }
$l47 = 1;
$l40 = ($l3 + (((($l50 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l40 + 28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = $t26;
if ($t27) { break 5; }
if (($addr = $l40 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t28 !== $l9);
if ($t29) { break 5; }
$l51 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t30;
$l41 = 0;
$l44 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t31 = ($l9 !== $l41);
if ($t31) { break 1; }
$l50 = $l51;
continue 3;
} while (false);
$l47 = 1;
$l46 = 0;
$l40 = ($l52 + $l44) & 0xFFFFFFFF;
$t32 = __loadI328U((($l40 + 25) & 0xFFFFFFFF));
$t33 = $t32 & 1;
if ($t33) { break 9; }
$t34 = __loadI6432U((($l40 + 4) & 0xFFFFFFFF));
$t35 = ($l41 !== $t34);
if ($t35) { break 9; }
$t36 = __loadI3216U((($l40 + 20) & 0xFFFFFFFF));
$t37 = (($t36 & 65535) !== 1);
if ($t37) { break 9; }
$t38 = __loadI3216U((($l40 + 22) & 0xFFFFFFFF));
$t39 = (($t38 & 65535) !== 1);
if ($t39) { break 9; }
do {
$t40 = ($l50 === $l5);
if ($t40) { break 1; }
$l53 = 0;
$l54 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t41;
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t42;
$t43 = !(($l40 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t43) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t45 = __loadI32((($t44 + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l54 = $t45;
} while (false);
do {
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t47 = __loadI32((($t46 + $l44) & 0xFFFFFFFF));
$l40 = $t47;
$t48 = !(($l40 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t48) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t50 = __loadI32((($t49 + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l53 = $t50;
} while (false);
$t51 = ($l54 !== $l53);
if ($t51) { break 7; }
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l46 = 1;
if (($addr = $l38 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t52;
$t53 = ($l41 === 0);
if ($t53) { break 5; }
$l50 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
if (($addr = $l38) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t54;
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t55;
$l41 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t56 = (((int)(($l41 === 0))) === 0);
if ($t56) { break 1; }
$l46 = 0;
$l47 = 0;
break 8;
} while (false);
$l50 = (\is_int($v64 = $l50 + -1) ? $v64 : __add64($l50, -1));
$t57 = ($l50 === 0);
if ($t57) { break 3; }
$l53 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t59;
$t60 = !(($l54 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN));
if ($t60) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t62 = __loadI32((($t61 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l53 = $t62;
} while (false);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t63;
$l40 = ($l40 + 12) & 0xFFFFFFFF;
$t64 = ($l54 === $l53);
if ($t64) { continue 1; }
break;
}
__storeI64($l38 + 8, 0);
break 5;
} while (false);
F48::run(1093293125, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1093293125, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l46 = 0;
break 3;
} while (false);
$l46 = 0;
} while (false);
$l47 = 1;
} while (false);
$l56 = ($l39 + 448) & 0xFFFFFFFF;
$l57 = ($l39 + 416) & 0xFFFFFFFF;
$l58 = $l21 & 1;
$l59 = ($l58) ? 0 : ((\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1)));
$l60 = ((($l5 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN))) ? $l59 : $l5;
if (($addr = $l33 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t65;
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = (($l41 < -6917529027641081856)) ? (((($l41 >> 56) & 255)) & 31) : $t66;
$l62 = (\is_int($v64 = 0 - $l43) ? $v64 : __sub64(0, $l43));
$l63 = ($l1 + 1472) & 0xFFFFFFFF;
$l64 = ($l1 + 3080) & 0xFFFFFFFF;
$l65 = ($l1 + 1752) & 0xFFFFFFFF;
$l66 = ($l1 + 2000) & 0xFFFFFFFF;
$l67 = ($l42 + 4294967264) & 0xFFFFFFFF;
$l68 = ($l42 + 4294967272) & 0xFFFFFFFF;
$l69 = (\is_int($v64 = $l4 - $l5) ? $v64 : __sub64($l4, $l5));
$l70 = $l17;
$l71 = ((($l39 + 480) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l72 = ((($l39 + 1544) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l73 = ((($l39 + 1816) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l74 = ((($l39 + 608) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l75 = ((($l39 + 6192) & 0xFFFFFFFF) + 2712) & 0xFFFFFFFF;
$l76 = ((($l39 + 6192) & 0xFFFFFFFF) + 2744) & 0xFFFFFFFF;
$l77 = ((($l39 + 6192) & 0xFFFFFFFF) + 2728) & 0xFFFFFFFF;
$l78 = ((($l39 + 6192) & 0xFFFFFFFF) + 2696) & 0xFFFFFFFF;
$l79 = ($l39 + 2200) & 0xFFFFFFFF;
$l80 = ((($l39 + 2152) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l81 = ((($l39 + 2152) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l82 = ((($l39 + 2032) & 0xFFFFFFFF) + 64) & 0xFFFFFFFF;
$l83 = ((($l39 + 2032) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l84 = $l22 & 1;
$l85 = $l23 & 1;
$l86 = 0;
$l87 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = (\is_int($v64 = $l62 + $l86) ? $v64 : __add64($l62, $l86));
$l88 = ($l86 & 0xFFFFFFFF);
$l44 = (($l88 * 28) & 0xFFFFFFFF);
if (($addr = $l38) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t67 + ((($l88 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l23 = ($l88 << (3 & 31)) & 0xFFFFFFFF;
$l21 = ($l6 + $l23) & 0xFFFFFFFF;
$l23 = ($l8 + $l23) & 0xFFFFFFFF;
if (($addr = $l38 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l89 = $t68;
$l49 = __sub64($l86, (((($l89 ^ \PHP_INT_MIN) < ($l86 ^ \PHP_INT_MIN))) ? $l86 : $l89));
$l41 = 0;
$l90 = $l86;
$l91 = $l87;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = (((\is_int($v64 = $l55 + $l41) ? $v64 : __add64($l55, $l41))) === 0);
if ($t69) { break 2; }
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l92 = $t70;
$l22 = ($l92 + $l44) & 0xFFFFFFFF;
$t71 = __loadI3216U((($l22 + 20) & 0xFFFFFFFF));
$l93 = $t71;
if (($addr = $l22) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t72;
$t73 = __loadI328U((($l22 + 25) & 0xFFFFFFFF));
$l94 = $t73;
$t74 = __loadI6416U((($l22 + 22) & 0xFFFFFFFF));
$l95 = $t74;
$t75 = __loadI32((($l22 + 16) & 0xFFFFFFFF));
$l52 = $t75;
$t76 = __loadI32((($l22 + 12) & 0xFFFFFFFF));
$l96 = $t76;
$t77 = __loadI32((($l22 + 4) & 0xFFFFFFFF));
$l97 = $t77;
do {
$t78 = ($l47 === 0);
if ($t78) { break 1; }
$l90 = $l86;
$l91 = $l87;
break 7;
} while (false);
$t79 = F1799::run($l1, $l54);
$l50 = $t79;
$t80 = (($l50 & 255) !== 1);
if ($t80) { break 6; }
$t81 = (((\is_int($v64 = $l49 + $l41) ? $v64 : __add64($l49, $l41))) === 0);
if ($t81) { break 3; }
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = __loadI32((($l40 + 8) & 0xFFFFFFFF));
$l53 = $t83;
$t84 = !(($l53 ^ \PHP_INT_MIN) < ($t82 ^ \PHP_INT_MIN));
if ($t84) { break 4; }
$t85 = __loadI32((($l40 + 4) & 0xFFFFFFFF));
$l98 = $t85;
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l99 = $t86;
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l39 + 2032) & 0xFFFFFFFF, ($t87 + ((($l53 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF, 96);
if (($addr = $l21) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1800::run(($l39 + 1816) & 0xFFFFFFFF, $l1, $l2, (((($l50 >> 32) & 4294967295)) & 0xFFFFFFFF), $l99, $t88, $t89, $l83, $l82, $l53);
do {
if (($addr = $l39 + 1816) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$t91 = ($t90 === 0);
if ($t91) { break 1; }
__copy($__bloodpdfEngineM, ($l39 + 1928) & 0xFFFFFFFF, $l73, 104);
__storeI32($l39 + 2012, $l98);
do {
if (($addr = $l39 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = $t92;
$t93 = ($l91 > $l100);
if ($t93) { break 1; }
$t94 = ($l100 != $l100);
if ($t94) { break 1; }
do {
$t95 = ($l91 == $l100);
if ($t95) { break 1; }
$l91 = $l100;
break 2;
} while (false);
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
} while (false);
$l90 = (\is_int($v64 = $l90 + 1) ? $v64 : __add64($l90, 1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
$l40 = ($l40 + 12) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l88 = ($l88 + 1) & 0xFFFFFFFF;
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
F113::run(($l39 + 2128) & 0xFFFFFFFF, ($l39 + 1928) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$l90 = (\is_int($v64 = $l86 + $l41) ? $v64 : __add64($l86, $l41));
$l86 = (\is_int($v64 = $l90 + 1) ? $v64 : __add64($l90, 1));
break 6;
} while (false);
if (($addr = $l1 + 3659) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$t97 = $t96;
if ($t97) { break 3; }
if (($addr = $l42) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t98;
$l40 = ($l35 + 24) & 0xFFFFFFFF;
$t99 = __loadI64((($l42 + 8) & 0xFFFFFFFF));
$l50 = $t99;
$l41 = 0;
if (($addr = $l39 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t100;
if (($addr = $l39 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l88 = $t101;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t102 = ($l55 === $l41);
if ($t102) { break 4; }
do {
do {
$t103 = !(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t103) { break 1; }
if (($addr = $l40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t104;
$t105 = ($l44 > 7);
if ($t105) { break 1; }
$t106 = ((1 << ($l44 & 31)) & 0xFFFFFFFF) & 229;
if ($t106) { break 2; }
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t107 = F292::run($l55, 16, 65407143);
$l90 = $t107;
$l52 = ($l90 & 0xFFFFFFFF);
do {
$l40 = ((($l55 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF;
$t108 = ($l40 === 0);
if ($t108) { break 1; }
__fill($__bloodpdfEngineM, $l52, 0, $l40);
} while (false);
$t109 = F267::run($l55, 8, 65407143);
$l95 = $t109;
$l99 = ($l95 & 0xFFFFFFFF);
$l87 = -1.0;
$l41 = 0;
$l100 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l101 = $l100;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l22 = ($l41 & 0xFFFFFFFF);
$l23 = ($l35 + ((($l22 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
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
$t110 = ($l55 === $l41);
if ($t110) { break 2; }
do {
do {
$t111 = !(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t111) { break 1; }
$t112 = __loadI328U((($l23 + 24) & 0xFFFFFFFF));
$l40 = $t112;
$t113 = ($l40 > 7);
if ($t113) { break 1; }
$t114 = ((1 << ($l40 & 31)) & 0xFFFFFFFF) & 229;
if ($t114) { break 2; }
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l23 = ($l23 + 28) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t115;
$l44 = ($l88 + ((($l22 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l44 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t116;
$t117 = !(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t117) { break 2; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l98 = $t118;
$l40 = ($l98 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l40 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = $t119 + $t120;
if (($addr = $l40 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t121;
if (($addr = $l40 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l103 = $t122;
do {
do {
$l47 = ($l44 + 40) & 0xFFFFFFFF;
if (($addr = $l47) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t123;
$t124 = ($l51 === 0);
if ($t124) { break 1; }
if (($addr = $l44 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l104 = $t125;
$l105 = $l100 + $l104;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t126;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t127;
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = __mul32((($l49 & 0xFFFFFFFF)), 104);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l49;
$t128 = ($l51 === $l5);
if ($t128) { break 2; }
do {
if (($addr = $l44 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = ($t129 + $l40) & 0xFFFFFFFF;
$t130 = __loadI32((($l53 + 84) & 0xFFFFFFFF));
$l21 = $t130;
$t131 = !(($l21 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t131) { break 1; }
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
$t132 = __loadI328U((((($l54 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t133 = (($t132 & 6) === 2);
if ($t133) { continue 2; }
} while (false);
break;
}
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
if (($addr = $l53 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t134;
$t135 = !(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t135) { break 7; }
if (($addr = $l53 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l53 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l106 = $t136 + $t137;
do {
do {
$t138 = __loadF64((((($l98 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l100 = $t138;
$t139 = (((int)(($l100 >= (0.0)))) === 0);
if ($t139) { break 1; }
$t140 = ($l100 != (0.0));
if ($t140) { break 2; }
} while (false);
$l100 = 0.0;
} while (false);
$l100 = $l106 + $l100;
$t141 = ($l105 > $l100);
if ($t141) { continue 2; }
$t142 = ($l100 != $l100);
if ($t142) { continue 2; }
$l105 = (($l105 == $l100)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l105))[1]))))[1]) : $l100;
continue 2;
} while (false);
break;
}
$l100 = $l105 - $l104;
break 2;
} while (false);
if (($addr = $l44 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t144 = ($t143 === 0);
if ($t144) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l44 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t146;
$t147 = !(($l40 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN));
if ($t147) { break 5; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t148;
$t149 = __loadI6432U($l44 + 96);
F1158::run(($l39 + 6192) & 0xFFFFFFFF, $l65, $t149);
if (($addr = $l39 + 6222) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F141::run(($l39 + 6192) & 0xFFFFFFFF, $l65, $t150);
if (($addr = $l39 + 6200) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t152 = F1174::run($l2, $t151, ($l21 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l100 = $l100 + $t152;
} while (false);
$l103 = ($l103 + $l102) + $l100;
__storeF64((($l99 + (($l22 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l103);
F1801::run(($l39 + 40) & 0xFFFFFFFF, $l44, $l65, $l1, 0);
do {
if (($addr = $l39 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t154 = ($t153 !== 1);
if ($t154) { break 1; }
if (($addr = $l44 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l106 = $t155;
if (($addr = $l39 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l105 = \unpack('e', \pack('q', $t156))[1];
break 9;
} while (false);
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t157;
if (($addr = $l44 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t158;
$t159 = !(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t159) { break 5; }
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l98 = $t160;
$l40 = ($l98 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l40 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l40 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l44 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l106 = $t163;
$l105 = $t161 + ($t162 + $l106);
if (($addr = $l47) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t164;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t165;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t166;
$l49 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = __mul32((($l49 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l49;
$t167 = ($l51 === $l5);
if ($t167) { break 10; }
do {
if (($addr = $l44 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = ($t168 + $l40) & 0xFFFFFFFF;
$t169 = __loadI32((($l53 + 84) & 0xFFFFFFFF));
$l21 = $t169;
$t170 = !(($l21 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t170) { break 1; }
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
$t171 = __loadI328U((((($l54 + ((($l21 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t172 = (($t171 & 6) === 2);
if ($t172) { continue 2; }
} while (false);
break;
}
$l49 = (\is_int($v64 = $l5 + 1) ? $v64 : __add64($l5, 1));
if (($addr = $l53 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t173;
$t174 = !(($l40 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t174) { break 7; }
if (($addr = $l53 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l53 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t175 + $t176;
do {
do {
$t177 = __loadF64((((($l98 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l100 = $t177;
$t178 = (((int)(($l100 >= (0.0)))) === 0);
if ($t178) { break 1; }
$t179 = ($l100 != (0.0));
if ($t179) { break 2; }
} while (false);
$l100 = 0.0;
} while (false);
$l100 = $l102 + $l100;
$t180 = ($l105 > $l100);
if ($t180) { continue 1; }
$t181 = ($l100 != $l100);
if ($t181) { continue 1; }
$l105 = (($l105 == $l100)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l105))[1]))))[1]) : $l100;
continue 1;
}
} while (false);
$t182 = ($l87 < (0.0));
if ($t182) { break 6; }
do {
$l100 = $l101 + $l87;
$t183 = ($l91 > $l100);
if ($t183) { break 1; }
$t184 = ($l100 != $l100);
if ($t184) { break 1; }
do {
$t185 = ($l91 == $l100);
if ($t185) { break 1; }
$l91 = $l100;
break 2;
} while (false);
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
} while (false);
$l41 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t186 = ($l41 === $l55);
if ($t186) { break 7; }
$l21 = ($l41 & 0xFFFFFFFF);
$l49 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l41 = $l49;
$l40 = ($l52 + (($l21 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l40) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t187 = \ord($__bloodpdfEngineM[$addr]);
$t188 = ($t187 !== 1);
if ($t188) { continue 1; }
$l41 = $l49;
if (($addr = $l40 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = $l87 - $t189;
$t190 = (((int)(($l100 > (0.01)))) === 0);
if ($t190) { continue 1; }
$l23 = ($l88 + ((($l21 * 104) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t191 = __loadI6416U($l23 + 100);
$l41 = $t191;
$t192 = __loadI6432U($l23 + 96);
$l50 = $t192;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t193 = ($l41 === 0);
if ($t193) { break 2; }
F627::run($l65, $l50, 0.0, $l100);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
continue 1;
}
} while (false);
do {
do {
if (($addr = $l23 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t194;
$t195 = (((int)(($l41 === 0))) === 0);
if ($t195) { break 1; }
$l40 = 1298688;
break 2;
} while (false);
if (($addr = $l23 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t196;
if (($addr = $l23 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t198 = ($t197 !== 0);
if ($t198) { break 1; }
__storeI64($l39 + 6208, 0);
__storeI64($l39 + 6200, $l41);
__storeI32($l39 + 6196, 0);
__storeI32($l39 + 6192, $l40);
F474::run(($l39 + 6192) & 0xFFFFFFFF, $l41, $l41, 227335307);
if (($addr = $l39 + 6192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t199;
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t200;
if (($addr = $l39 + 6208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 48, $t201);
__storeI64($l23 + 40, $l50);
__storeI32($l23 + 36, 0);
__storeI32($l23 + 32, $l40);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t202 = ($l41 === 0);
if ($t202) { break 2; }
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t204 = __loadI32((($l40 + 84) & 0xFFFFFFFF));
$l44 = $t204;
$t205 = !(($l44 ^ \PHP_INT_MIN) < ($t203 ^ \PHP_INT_MIN));
if ($t205) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t207 = __loadI328U((((($t206 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t208 = (($t207 & 6) === 2);
if ($t208) { break 2; }
} while (false);
F112::run($l1, $l40, 0.0, $l100);
} while (false);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l41 = $l49;
$t209 = __loadF64((($l99 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l100 = $l100 + $t209;
$l40 = ($l23 + 24) & 0xFFFFFFFF;
if (($addr = $l40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t211 = (((int)(($l100 > $t210))) === 0);
if ($t211) { continue 1; }
__storeF64($l40, $l100);
$l41 = $l49;
continue 1;
}
} while (false);
F48::run(897218295, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(897218295, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(897218295, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1606273483, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1606273483, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l95 & 4294967295);
F85::run($l90 & 4294967295);
break 6;
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l40 = ($l52 + (($l22 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l100 = $l105 - $l106;
__storeF64($l40 + 8, $l100);
__storeI64($l40, 1);
$l87 = (($l100 > $l87)) ? $l100 : $l87;
$t212 = __loadI3216U((($l23 + 22) & 0xFFFFFFFF));
$t213 = ($t212 > 1);
if ($t213) { continue 1; }
$l100 = $l103 - $l100;
$t214 = (((int)(($l100 > (0.0)))) === 0);
if ($t214) { continue 1; }
$t215 = ($l100 > $l101);
if ($t215) { continue 2; }
continue 1;
}
break;
}
} while (false);
F48::run(1093293125, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1093293125, 141);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t216 = ($l45 === 4294967295);
if ($t216) { break 1; }
$l40 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t218 = !(($l45 ^ \PHP_INT_MIN) < ($t217 ^ \PHP_INT_MIN));
if ($t218) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t220 = __loadI32((($t219 + (($l45 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t220;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t222 = !(($l40 ^ \PHP_INT_MIN) < ($t221 ^ \PHP_INT_MIN));
if ($t222) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t223 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F508::run(($l39 + 24) & 0xFFFFFFFF, ($l40 + 1472) & 0xFFFFFFFF, $l32);
do {
if (($addr = $l39 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t225 = ($t224 !== 1);
if ($t225) { break 1; }
if (($addr = $l39 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t227 = F619::run(\unpack('e', \pack('q', $t226))[1]);
$l100 = $t227;
$t228 = ($l91 > $l100);
if ($t228) { break 1; }
$t229 = ($l100 != $l100);
if ($t229) { break 1; }
do {
$t230 = ($l91 == $l100);
if ($t230) { break 1; }
$l91 = $l100;
break 2;
} while (false);
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
} while (false);
F508::run(($l39 + 8) & 0xFFFFFFFF, ($l40 + 1544) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t232 = ($t231 !== 1);
if ($t232) { break 1; }
if (($addr = $l39 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t234 = F619::run(\unpack('e', \pack('q', $t233))[1]);
$l100 = $t234;
$t235 = ($l91 > $l100);
if ($t235) { break 1; }
$t236 = ($l100 != $l100);
if ($t236) { break 1; }
do {
$t237 = ($l91 == $l100);
if ($t237) { break 1; }
$l91 = $l100;
break 2;
} while (false);
$l91 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l100))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
} while (false);
if (($addr = $l39 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t238);
if (($addr = $l39 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t239);
if (($addr = $l39 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t240);
__storeF64($l0 + 24, $l91);
$__bloodpdfEngineG0 = ($l39 + 9376) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1093293125, 1626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l86 = __add64(((\is_int($v64 = $l86 + $l41) ? $v64 : __add64($l86, $l41))), 1);
} while (false);
$l51 = $l97;
$l107 = __add64(($l93 & 65535), $l51);
$l108 = (int)((($l107 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)));
$l49 = ($l108) ? $l107 : $l9;
$l109 = (int)((($l51 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN)));
$l50 = ($l109) ? $l49 : $l51;
$l110 = 0;
$l100 = 0.0;
$l41 = $l51;
$l102 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = ($l41 & 0xFFFFFFFF);
$l21 = ($l12 + $l40) & 0xFFFFFFFF;
$l44 = ($l40 << (3 & 31)) & 0xFFFFFFFF;
$l40 = ($l10 + $l44) & 0xFFFFFFFF;
$l53 = ($l8 + $l44) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l44 = $l53;
$t241 = ($l50 === $l41);
if ($t241) { break 2; }
$l23 = 1;
do {
$t242 = !(($l41 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t242) { break 1; }
if (($addr = $l21) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t243 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t243 ^ 1;
} while (false);
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l53 = ($l44 + 8) & 0xFFFFFFFF;
$t244 = __loadF64((((($l41 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l40 : $l44));
$l100 = $l100 + $t244;
$l40 = ($l40 + 8) & 0xFFFFFFFF;
$l55 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$l41 = $l55;
$t245 = (($l23 & 1) === 0);
if ($t245) { continue 1; }
break;
}
$l110 = (\is_int($v64 = $l110 + 1) ? $v64 : __add64($l110, 1));
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $l102 + $t246;
$l41 = $l55;
continue 2;
} while (false);
break;
}
do {
do {
do {
do {
do {
do {
do {
$t247 = !__ltu64(((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1))), $l49);
if ($t247) { break 1; }
$l41 = (\is_int($v64 = $l49 - $l51) ? $v64 : __sub64($l49, $l51));
$l55 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$t248 = (($l41 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t248) { break 2; }
$l100 = ($l18 * (__u64tof($l55))) + $l100;
} while (false);
$l99 = 0;
do {
$l98 = $l94 & 1;
$t249 = $l98;
if ($t249) { break 1; }
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t251 = !(($l54 ^ \PHP_INT_MIN) < ($t250 ^ \PHP_INT_MIN));
if ($t251) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t253 = __loadI32((($t252 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l99 = $t253;
} while (false);
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l111 = $l99;
$t255 = !(($l111 ^ \PHP_INT_MIN) < ($t254 ^ \PHP_INT_MIN));
if ($t255) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = (($l99 * 3128) & 0xFFFFFFFF);
$l40 = ($t256 + $l53) & 0xFFFFFFFF;
if (($addr = $l40 + 3081) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t257 = \ord($__bloodpdfEngineM[$addr]);
$l112 = $t257;
do {
do {
$t258 = ($l98 === 0);
if ($t258) { break 1; }
__storeI64($l39 + 1095, 0);
__storeI64($l39 + 1088, 0);
__storeI64($l39 + 1111, 0);
__storeI64($l39 + 1104, 0);
__storeI64($l39 + 1127, 0);
__storeI64($l39 + 1120, 0);
__storeI64($l39 + 1072, 0);
__storeI64($l39 + 1079, 0);
if (($addr = $l39 + 1100) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t259 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t259;
if (($addr = $l39 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t260;
if (($addr = $l39 + 1116) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t261 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t261;
if (($addr = $l39 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l105 = $t262;
if (($addr = $l39 + 1132) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t263 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t263;
if (($addr = $l39 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l106 = $t264;
break 2;
} while (false);
F523::run(($l39 + 1120) & 0xFFFFFFFF, ($l40 + 2696) & 0xFFFFFFFF);
if (($addr = $l39 + 1132) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t265 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t265;
if (($addr = $l39 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l106 = $t266;
F523::run(($l39 + 1104) & 0xFFFFFFFF, ($l40 + 2728) & 0xFFFFFFFF);
if (($addr = $l39 + 1116) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t267 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t267;
if (($addr = $l39 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l105 = $t268;
F523::run(($l39 + 1088) & 0xFFFFFFFF, ($l40 + 2744) & 0xFFFFFFFF);
if (($addr = $l39 + 1100) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t269 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t269;
if (($addr = $l39 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t270;
F523::run(($l39 + 1072) & 0xFFFFFFFF, ($l40 + 2712) & 0xFFFFFFFF);
} while (false);
$l113 = ((($l69 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN))) ? $l69 : $l95;
$t271 = F941::run($l106, $l23);
$l114 = $t271;
$t272 = F941::run($l105, $l21);
$l115 = $t272;
$t273 = F941::run($l87, $l44);
$l103 = $t273;
if (($addr = $l39 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1084) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t275 = \ord($__bloodpdfEngineM[$addr]);
$t276 = F941::run($t274, $t275);
$l116 = $t276;
if (($addr = $l39 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1808, $t277);
if (($addr = $l39 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1800, $t278);
if (($addr = $l39 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1784, $t279);
if (($addr = $l39 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1792, $t280);
if (($addr = $l39 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1768, $t281);
if (($addr = $l39 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1776, $t282);
if (($addr = $l39 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1752, $t283);
if (($addr = $l39 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1760, $t284);
$l94 = 1;
do {
$t285 = $l19 & 1;
if ($t285) { break 1; }
$l117 = (int)(($l114 > (0.0)));
$l118 = (int)(($l115 > (0.0)));
$l119 = (int)(($l103 > (0.0)));
$l93 = (int)(($l116 > (0.0)));
$l120 = $l116;
$l104 = $l103;
$l121 = $l115;
$l122 = $l114;
break 8;
} while (false);
do {
if (($addr = $l35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t286 = \ord($__bloodpdfEngineM[$addr]);
$t287 = ($t286 === 0);
if ($t287) { break 1; }
$l41 = (\is_int($v64 = $l36 + $l113) ? $v64 : __add64($l36, $l113));
$t288 = !(($l41 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t288) { break 4; }
F45::run(1093293125, 423);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t289 = ($l5 === 0);
if ($t289) { break 1; }
__storeI64($l39 + 1727, 0);
__storeI64($l39 + 1720, 0);
$l55 = $l59;
$t290 = $l58;
if ($t290) { break 2; }
$l55 = $l59;
$t291 = (($l93 & 65535) !== 1);
if ($t291) { break 2; }
$l55 = $l59;
if (($addr = $l68) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t293 = !(($l90 ^ \PHP_INT_MIN) < ($t292 ^ \PHP_INT_MIN));
if ($t293) { break 2; }
$l55 = $l59;
if (($addr = $l67) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t294 + ((($l88 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l40 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t296 = ($t295 !== $l97);
if ($t296) { break 2; }
$l55 = $l59;
if (($addr = $l40 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t298 = ($t297 !== 1);
if ($t298) { break 2; }
$l55 = $l59;
if (($addr = $l40 + 22) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t300 = ($t299 !== 1);
if ($t300) { break 2; }
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1802::run(($l39 + 1720) & 0xFFFFFFFF, $l1, $t301, 1);
break 6;
} while (false);
do {
$t302 = $l84;
if ($t302) { break 1; }
F524::run(($l39 + 1800) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, $l28);
if (($addr = $l39 + 1800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1812) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t304 = \ord($__bloodpdfEngineM[$addr]);
$t305 = F941::run($t303, $t304);
$l117 = (int)(($t305 > (0.0)));
break 8;
} while (false);
__storeI64($l39 + 1743, 0);
__storeI64($l39 + 1736, 0);
$l41 = ((($l25 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l25 : $l49;
$l50 = (\is_int($v64 = $l41 - $l51) ? $v64 : __sub64($l41, $l51));
$l41 = ((($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? 0 : $l50;
$l40 = ($l24 + (($l97 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t306 = ($l41 === 0);
if ($t306) { break 2; }
F524::run(($l39 + 592) & 0xFFFFFFFF, ($l39 + 1736) & 0xFFFFFFFF, $l40);
if (($addr = $l39 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t307 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1744, $t307);
if (($addr = $l39 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1736, $t308);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1803::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, ($l39 + 1736) & 0xFFFFFFFF, 1);
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1808, $t309);
if (($addr = $l39 + 6192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1800, $t310);
break 6;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t311 = ($l55 === $l60);
if ($t311) { break 5; }
$l21 = ($l3 + (((($l55 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t312;
$l44 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t313 = ($l41 === 0);
if ($t313) { break 2; }
do {
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t314 + $l44) & 0xFFFFFFFF;
$t315 = __loadI6416U((($l40 + 22) & 0xFFFFFFFF));
$t316 = (((\is_int($v64 = $l55 + $t315) ? $v64 : __add64($l55, $t315))) !== $l5);
if ($t316) { break 1; }
$t317 = __loadI6432U((($l40 + 4) & 0xFFFFFFFF));
$l50 = $t317;
$t318 = !(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t318) { break 1; }
$t319 = __loadI6416U((($l40 + 20) & 0xFFFFFFFF));
$t320 = !__ltu64($l51, ((\is_int($v64 = $t319 + $l50) ? $v64 : __add64($t319, $l50))));
if ($t320) { break 1; }
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1802::run(($l39 + 848) & 0xFFFFFFFF, $l1, $t321, 1);
F524::run(($l39 + 576) & 0xFFFFFFFF, ($l39 + 1720) & 0xFFFFFFFF, ($l39 + 848) & 0xFFFFFFFF);
if (($addr = $l39 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1728, $t322);
if (($addr = $l39 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1720, $t323);
} while (false);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l44 = ($l44 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
continue 1;
}
} while (false);
F48::run(1093293125, 315);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1093293125, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l35 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t324;
$l123 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
$t325 = ($l123 === 0);
if ($t325) { break 1; }
if (($addr = $l35 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l124 = $t326;
F20::run(($l39 + 320) & 0xFFFFFFFF, $l36, 0, $l55, 0);
$l125 = ((($l41 ^ \PHP_INT_MIN) < ($l124 ^ \PHP_INT_MIN))) ? $l41 : $l124;
F20::run(($l39 + 336) & 0xFFFFFFFF, $l125, 0, $l55, 0);
if (($addr = $l39 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = (int)(($t327 !== 0));
if (($addr = $l39 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = (int)(($t328 !== 0));
$l106 = 0.0;
if (($addr = $l39 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l126 = $t329;
if (($addr = $l39 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t330 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l107 = $t330;
$l95 = $l51;
$l101 = 0.0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = ((int)(!(($l124 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN)))) & ((int)((($l95 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN))));
$l90 = $l95;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l41 = $l90;
$t331 = ($l50 !== $l41);
if ($t331) { break 1; }
$l90 = ((($l125 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l125;
$l105 = 0.0;
$l107 = $l36;
$l104 = 0.0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l41 = $l107;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t332 = ($l90 === $l41);
if ($t332) { break 2; }
do {
$t333 = (($l55 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t333) { break 1; }
F20::run(($l39 + 304) & 0xFFFFFFFF, $l41, 0, $l123, 0);
if (($addr = $l39 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t335 = (((int)(($t334 === 0))) === 0);
if ($t335) { break 5; }
if (($addr = $l39 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t336;
$l50 = (\is_int($v64 = $l95 + $l51) ? $v64 : __add64($l95, $l51));
$t337 = (($l50 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN));
if ($t337) { break 6; }
if (($addr = $l35 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t339 = !(($l50 ^ \PHP_INT_MIN) < ($t338 ^ \PHP_INT_MIN));
if ($t339) { break 7; }
if (($addr = $l35 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t341 = F945::run(($t340 + (__mul32((($l50 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l87 = $t341;
$t342 = ($l105 > $l87);
if ($t342) { break 1; }
$t343 = ($l87 != $l87);
if ($t343) { break 1; }
do {
$t344 = ($l105 == $l87);
if ($t344) { break 1; }
$l105 = $l87;
break 2;
} while (false);
$l105 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l105))[1]))))[1];
} while (false);
$l41 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$t345 = (($l55 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t345) { continue 1; }
break;
}
F20::run(($l39 + 288) & 0xFFFFFFFF, $l107, 0, $l123, 0);
if (($addr = $l39 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t347 = (((int)(($t346 === 0))) === 0);
if ($t347) { break 6; }
if (($addr = $l39 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l95 = $t348;
$l50 = (\is_int($v64 = $l95 + $l49) ? $v64 : __add64($l95, $l49));
$t349 = (($l50 ^ \PHP_INT_MIN) < ($l95 ^ \PHP_INT_MIN));
if ($t349) { break 7; }
if (($addr = $l35 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t351 = !(($l50 ^ \PHP_INT_MIN) < ($t350 ^ \PHP_INT_MIN));
if ($t351) { break 8; }
$l107 = $l41;
if (($addr = $l35 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t353 = F945::run(($t352 + (__mul32((($l50 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l87 = $t353;
$t354 = ($l104 > $l87);
if ($t354) { continue 2; }
$l107 = $l41;
$t355 = ($l87 != $l87);
if ($t355) { continue 2; }
$l104 = (($l104 == $l87)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l104))[1]))))[1]) : $l87;
$l107 = $l41;
continue 2;
} while (false);
break;
}
$l121 = $l101 * (0.5);
$l122 = $l106 * (0.5);
$l40 = $l20 & 1;
$l120 = (($l40) ? $l105 : $l104) * (0.5);
$l104 = (($l40) ? $l104 : $l105) * (0.5);
$l93 = 0;
$l94 = 0;
$l119 = 0;
$l118 = 0;
$l117 = 0;
break 20;
} while (false);
F45::run(1093293125, 510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1093293125, 509);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1093293125, 505);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1093293125, 528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1093293125, 527);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1093293125, 523);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t356 = ($l40 === 0);
if ($t356) { break 1; }
$t357 = $l44;
if ($t357) { break 3; }
$l90 = (\is_int($v64 = $l107 + $l41) ? $v64 : __add64($l107, $l41));
$t358 = (($l90 ^ \PHP_INT_MIN) < ($l107 ^ \PHP_INT_MIN));
if ($t358) { break 5; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t360 = !(($l90 ^ \PHP_INT_MIN) < ($t359 ^ \PHP_INT_MIN));
if ($t360) { break 6; }
if (($addr = $l35 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t362 = F945::run(($t361 + (__mul32((($l90 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l87 = $t362;
$t363 = ($l106 > $l87);
if ($t363) { break 1; }
$t364 = ($l87 != $l87);
if ($t364) { break 1; }
do {
$t365 = ($l106 == $l87);
if ($t365) { break 1; }
$l106 = $l87;
break 2;
} while (false);
$l106 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l106))[1]))))[1];
} while (false);
$l90 = (\is_int($v64 = $l41 + 1) ? $v64 : __add64($l41, 1));
$t366 = !(($l95 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t366) { continue 1; }
break;
}
$t367 = $l21;
if ($t367) { break 5; }
$l41 = (\is_int($v64 = $l126 + $l41) ? $v64 : __add64($l126, $l41));
$t368 = (($l41 ^ \PHP_INT_MIN) < ($l126 ^ \PHP_INT_MIN));
if ($t368) { break 6; }
if (($addr = $l35 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t370 = !(($l41 ^ \PHP_INT_MIN) < ($t369 ^ \PHP_INT_MIN));
if ($t370) { break 7; }
$l95 = $l90;
if (($addr = $l35 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t372 = F945::run(($t371 + (__mul32((($l41 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l87 = $t372;
$t373 = ($l101 > $l87);
if ($t373) { continue 2; }
$l95 = $l90;
$t374 = ($l87 != $l87);
if ($t374) { continue 2; }
$l101 = (($l101 == $l87)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l101))[1]))))[1]) : $l87;
$l95 = $l90;
continue 2;
} while (false);
break;
}
F45::run(1093293125, 460);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1093293125, 459);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1093293125, 455);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1093293125, 483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1093293125, 482);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1093293125, 478);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1093293125, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1803::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1120) & 0xFFFFFFFF, ($l39 + 1720) & 0xFFFFFFFF, 1);
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1808, $t375);
if (($addr = $l39 + 6192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1800, $t376);
} while (false);
if (($addr = $l39 + 6208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t377 = \ord($__bloodpdfEngineM[$addr]);
$l117 = $t377;
} while (false);
do {
do {
do {
do {
do {
$l41 = (\is_int($v64 = $l113 + $l5) ? $v64 : __add64($l113, $l5));
$t378 = !(($l41 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t378) { break 1; }
__storeI64($l39 + 1711, 0);
__storeI64($l39 + 1704, 0);
$l21 = ($l3 + (((($l41 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l21 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t379;
$t380 = $l58;
if ($t380) { break 2; }
$t381 = (($l93 & 65535) !== 1);
if ($t381) { break 2; }
$t382 = !(($l90 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t382) { break 2; }
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t383 + ((($l88 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l40 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t385 = ($t384 !== $l97);
if ($t385) { break 2; }
if (($addr = $l40 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t387 = ($t386 !== 1);
if ($t387) { break 2; }
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1802::run(($l39 + 1704) & 0xFFFFFFFF, $l1, $t388, 0);
break 3;
} while (false);
do {
$t389 = $l85;
if ($t389) { break 1; }
F524::run(($l39 + 1784) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, $l29);
if (($addr = $l39 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1796) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t391 = \ord($__bloodpdfEngineM[$addr]);
$t392 = F941::run($t390, $t391);
$l118 = (int)(($t392 > (0.0)));
break 5;
} while (false);
__storeI64($l39 + 1695, 0);
__storeI64($l39 + 1688, 0);
$l41 = ((($l27 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN))) ? $l27 : $l49;
$l50 = (\is_int($v64 = $l41 - $l51) ? $v64 : __sub64($l41, $l51));
$l41 = ((($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN))) ? 0 : $l50;
$l40 = ($l26 + (($l97 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t393 = ($l41 === 0);
if ($t393) { break 2; }
F524::run(($l39 + 544) & 0xFFFFFFFF, ($l39 + 1688) & 0xFFFFFFFF, $l40);
if (($addr = $l39 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1696, $t394);
if (($addr = $l39 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1688, $t395);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1803::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, ($l39 + 1688) & 0xFFFFFFFF, 0);
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1792, $t396);
if (($addr = $l39 + 6192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1784, $t397);
break 3;
} while (false);
$l40 = 20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t398 = ($l41 === 0);
if ($t398) { break 2; }
do {
if (($addr = $l21) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = ($t399 + $l40) & 0xFFFFFFFF;
$t400 = __loadI6432U((($l44 + 4294967280) & 0xFFFFFFFF));
$l50 = $t400;
$t401 = !(($l50 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t401) { break 1; }
$t402 = __loadI6416U($l44);
$t403 = !__ltu64($l51, ((\is_int($v64 = $t402 + $l50) ? $v64 : __add64($t402, $l50))));
if ($t403) { break 1; }
$t404 = __loadI32((($l44 + 4294967276) & 0xFFFFFFFF));
F1802::run(($l39 + 832) & 0xFFFFFFFF, $l1, $t404, 0);
F524::run(($l39 + 560) & 0xFFFFFFFF, ($l39 + 1704) & 0xFFFFFFFF, ($l39 + 832) & 0xFFFFFFFF);
if (($addr = $l39 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1712, $t405);
if (($addr = $l39 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1704, $t406);
} while (false);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1803::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1104) & 0xFFFFFFFF, ($l39 + 1704) & 0xFFFFFFFF, 0);
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1792, $t407);
if (($addr = $l39 + 6192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1784, $t408);
} while (false);
if (($addr = $l39 + 6208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t409 = \ord($__bloodpdfEngineM[$addr]);
$l118 = $t409;
} while (false);
do {
do {
$t410 = $l97;
if ($t410) { break 1; }
F524::run(($l39 + 1768) & 0xFFFFFFFF, ($l39 + 1088) & 0xFFFFFFFF, $l30);
if (($addr = $l39 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1780) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t412 = \ord($__bloodpdfEngineM[$addr]);
$t413 = F941::run($t411, $t412);
$l119 = (int)(($t413 > (0.0)));
break 2;
} while (false);
do {
do {
$t414 = ($l90 === 0);
if ($t414) { break 1; }
$t415 = __loadI6416U((($l22 + 4294967288) & 0xFFFFFFFF));
$t416 = __loadI6432U((($l22 + 4294967272) & 0xFFFFFFFF));
$t417 = (((\is_int($v64 = $t415 + $t416) ? $v64 : __add64($t415, $t416))) !== $l51);
if ($t417) { break 1; }
$t418 = __loadI32((($l22 + 4294967268) & 0xFFFFFFFF));
F1802::run(($l39 + 1672) & 0xFFFFFFFF, $l1, $t418, 3);
break 2;
} while (false);
do {
$t419 = ($l58 === 0);
if ($t419) { break 1; }
F1804::run(($l39 + 1672) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l51, 1);
break 2;
} while (false);
__storeI64($l39 + 1679, 0);
__storeI64($l39 + 1672, 0);
} while (false);
F1803::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1088) & 0xFFFFFFFF, ($l39 + 1672) & 0xFFFFFFFF, 1);
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1776, $t420);
if (($addr = $l39 + 6192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1768, $t421);
if (($addr = $l39 + 6208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t422 = \ord($__bloodpdfEngineM[$addr]);
$l119 = $t422;
} while (false);
do {
do {
$t423 = $l108;
if ($t423) { break 1; }
F524::run(($l39 + 1752) & 0xFFFFFFFF, ($l39 + 1072) & 0xFFFFFFFF, $l31);
if (($addr = $l39 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1764) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t425 = \ord($__bloodpdfEngineM[$addr]);
$t426 = F941::run($t424, $t425);
$l87 = $t426;
$l93 = (int)(($l87 > (0.0)));
break 2;
} while (false);
do {
do {
$t427 = !(($l86 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN));
if ($t427) { break 1; }
$l40 = ($l92 + (__mul32((($l86 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t428 = __loadI6432U($l40 + 4);
$t429 = ($l107 !== $t428);
if ($t429) { break 1; }
if (($addr = $l40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1802::run(($l39 + 1656) & 0xFFFFFFFF, $l1, $t430, 2);
break 2;
} while (false);
do {
$t431 = ($l58 === 0);
if ($t431) { break 1; }
F1804::run(($l39 + 1656) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l107, 0);
break 2;
} while (false);
__storeI64($l39 + 1663, 0);
__storeI64($l39 + 1656, 0);
} while (false);
F1803::run(($l39 + 6192) & 0xFFFFFFFF, ($l39 + 1072) & 0xFFFFFFFF, ($l39 + 1656) & 0xFFFFFFFF, 0);
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1760, $t432);
if (($addr = $l39 + 6192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t433;
__storeI64($l39 + 1752, $l41);
if (($addr = $l39 + 6208) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t434 = \ord($__bloodpdfEngineM[$addr]);
$l93 = $t434;
if (($addr = $l39 + 1764) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t435 = \ord($__bloodpdfEngineM[$addr]);
$t436 = F941::run(\unpack('e', \pack('q', $l41))[1], $t435);
$l87 = $t436;
} while (false);
$l120 = $l87 * (0.5);
if (($addr = $l39 + 1800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1812) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t438 = \ord($__bloodpdfEngineM[$addr]);
$t439 = F941::run($t437, $t438);
$l122 = $t439 * (0.5);
if (($addr = $l39 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1796) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t441 = \ord($__bloodpdfEngineM[$addr]);
$t442 = F941::run($t440, $t441);
$l121 = $t442 * (0.5);
if (($addr = $l39 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1780) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t444 = \ord($__bloodpdfEngineM[$addr]);
$t445 = F941::run($t443, $t444);
$l104 = $t445 * (0.5);
} while (false);
$l87 = (((1 ^ \PHP_INT_MIN) < ($l110 ^ \PHP_INT_MIN))) ? ($l102 + ($l18 * (__u64tof(((\is_int($v64 = $l110 + -1) ? $v64 : __add64($l110, -1))))))) : $l102;
$l88 = $l109 & ((int)(($l110 === 0)));
$l127 = 0.0;
do {
$l41 = ($l20 & 1) ? (__sub64($l49, (((int)(($l49 !== 0)))))) : $l51;
$t446 = !(($l41 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t446) { break 1; }
$t447 = __loadF64((($l6 + (((($l41 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l127 = $t447;
} while (false);
$l101 = ($l88) ? $l100 : $l87;
do {
do {
$t448 = ($l98 === 0);
if ($t448) { break 1; }
__storeI64($l39 + 6136, 0);
__storeI64($l39 + 6144, 0);
__storeI64($l39 + 6152, 0);
__storeI64($l39 + 6160, 0);
__storeI64($l39 + 5704, 0);
__storeI64($l39 + 5712, 0);
__storeI64($l39 + 5720, 0);
__storeI64($l39 + 5728, 0);
__storeI64($l39 + 5408, 0);
__storeI64($l39 + 5416, 0);
__storeI64($l39 + 5424, 0);
__storeI64($l39 + 5432, 0);
$l105 = 0.0;
$l100 = 0.0;
do {
$l87 = ($l101 - $l104) - $l120;
$t449 = (((int)(($l87 >= (0.0)))) === 0);
if ($t449) { break 1; }
$l100 = $l87;
$t450 = ($l87 != (0.0));
if ($t450) { break 1; }
$l100 = 0.0;
} while (false);
__storeI64($l39 + 9368, 0);
__storeI64($l39 + 9360, 0);
__storeI64($l39 + 9352, 0);
__storeI64($l39 + 9328, 0);
__storeI64($l39 + 9336, 0);
__storeI64($l39 + 9344, 0);
$l22 = 0;
__storeI328($l39 + 9327, 0);
$l50 = (($l52) ? $l96 : 0);
$l41 = (\is_int($v64 = $l50 + $l52) ? $v64 : __add64($l50, $l52));
$l41 = ($l52) ? (((($l41 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN))) ? $l41 : $l16) : 1;
$l55 = ((($l50 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN))) ? $l41 : $l50;
$l103 = $l127 + $l104;
$l106 = 0.0;
$l87 = $l122;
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
$t451 = ($l50 === $l55);
if ($t451) { break 1; }
$l40 = $l54;
do {
$t452 = ($l52 === 0);
if ($t452) { break 1; }
$t453 = !(($l50 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t453) { break 3; }
$t454 = __loadI32((($l15 + (((($l50 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t454;
} while (false);
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
do {
$t455 = (($l40 >= 0x80000000 ? $l40 - 0x100000000 : $l40) > __s32(4294967294));
if ($t455) { break 1; }
$l44 = $l40 & 1073741823;
$l21 = $l40 & 1073741824;
$l23 = (int)(($l21 === 0));
F938::run(($l39 + 128) & 0xFFFFFFFF, $l1, $l44, $l23);
if (($addr = $l39 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t456;
$t457 = (($l41 & 255) !== 1);
if ($t457) { continue 13; }
do {
$l41 = (($l41 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t459 = !(($l41 ^ \PHP_INT_MIN) < ($t458 ^ \PHP_INT_MIN));
if ($t459) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l53 = ($l41 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, ($t460 + ((($l53 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l39 + 2152) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l39 + 6192) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 3128);
$l40 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t462 = !(($l44 ^ \PHP_INT_MIN) < ($t461 ^ \PHP_INT_MIN));
if ($t462) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t464 = __loadI32((($t463 + (($l44 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l40 = $t464;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t466 = !(($l40 ^ \PHP_INT_MIN) < ($t465 ^ \PHP_INT_MIN));
if ($t466) { break 5; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t468 = __loadI328U((((($t467 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t469 = (($t468 & 30) === 8);
if ($t469) { break 1; }
$t470 = $l21;
if ($t470) { break 1; }
if (($addr = $l39 + 8608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t471;
if (($addr = $l39 + 8632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t472;
do {
if (($addr = $l39 + 8584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t473;
$t474 = ($l90 !== 0);
if ($t474) { break 1; }
$t475 = ($l41 !== 0);
if ($t475) { break 1; }
$t476 = ($l51 === 0);
if ($t476) { break 2; }
} while (false);
if (($addr = $l39 + 8576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 8624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 8600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 3596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F939::run($l1, (($l90 === 0)) ? 1298688 : $t477, $l90, (($l41 === 0)) ? 1298688 : $t478, $l41, (($l51 === 0)) ? 1298688 : $t479, $l51, $t480);
} while (false);
do {
if (($addr = $l39 + 9227) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t481 = \ord($__bloodpdfEngineM[$addr]);
$t482 = F1202::run($t481);
$t483 = (($t482 & 1) === 0);
if ($t483) { break 1; }
F865::run(($l39 + 6192) & 0xFFFFFFFF);
F1355::run($l1, $l2, ($l39 + 9328) & 0xFFFFFFFF, $l44, $l17, $l23, $l100, $l32, -1.0, $l20, $l33, ($l39 + 9327) & 0xFFFFFFFF);
continue 15;
} while (false);
do {
$t484 = ($l21 === 0);
if ($t484) { break 1; }
F1199::run($l1, $l44);
} while (false);
if (($addr = $l39 + 9328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t486;
$t487 = F1171::run((($l41 === 0)) ? 1298688 : $t485, $l41);
$t488 = (($t487 & 1) === 0);
if ($t488) { break 6; }
if (($addr = $l39 + 9344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 6184, $t489);
if (($addr = $l39 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 6176, $t490);
if (($addr = $l39 + 9328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 6168, $t491);
__storeI64($l39 + 9328, 0);
__storeI64($l39 + 9336, 0);
__storeI64($l39 + 9344, 0);
$l40 = $l22 & 1;
$l87 = ($l40) ? (($l105 + $l106) + $l87) : $l87;
F1187::run(($l39 + 6136) & 0xFFFFFFFF, $l1, $l2, ($l39 + 6168) & 0xFFFFFFFF, $l103, $l87, $l100, $l17);
if (($addr = $l39 + 6136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t492;
__storeI64($l39 + 6136, 0);
if (($addr = $l39 + 6144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t493;
__storeI64($l39 + 6144, 0);
if (($addr = $l39 + 6152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t494;
__storeI64($l39 + 6152, 0);
$l106 = ($l40) ? (0.0) : $l106;
$l105 = ($l40) ? (0.0) : $l105;
if (($addr = $l39 + 6160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t495;
$l41 = $l51;
$l40 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t496 = ($l41 === 0);
if ($t496) { break 2; }
__copy($__bloodpdfEngineM, ($l39 + 6032) & 0xFFFFFFFF, $l40, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
F113::run(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 6032) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l22 = 0;
$t497 = __loadI64(0 + 1298456);
$l41 = $t497;
$l95 = $l41 & 4294967295;
__storeI64(0 + 1298456, ((($l95 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l95 + 1) ? $v64 : __add64($l95, 1)))) | ($l41 & -4294967296));
F153::run($l21, ($l21) ? ((($l90 === 0)) ? $l51 : 0) : $l51, $l90);
__storeI6432(0 + 1298456, $l41);
__storeI328($l39 + 9327, 0);
$l87 = $l87 + $l102;
break 13;
} while (false);
F48::run(1578288557, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $l40;
$t499 = !(($l41 ^ \PHP_INT_MIN) < ($t498 ^ \PHP_INT_MIN));
if ($t499) { break 5; }
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = (($l40 * 28) & 0xFFFFFFFF);
$t501 = __loadI328U((((($t500 + $l44) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t502 = ($t501 + 4294967295) & 0xFFFFFFFF;
if ($t502 === 0) { break 2; } elseif ($t502 === 1) { break 1; } else { continue 14; }
} while (false);
F471::run(($l39 + 216) & 0xFFFFFFFF, $l63, $l40);
if (($addr = $l39 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t503;
__storeI64($l39 + 5832, $l51);
if (($addr = $l39 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 5824, $t504);
if (($addr = $l39 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 5816, $t505);
do {
if (($addr = $l39 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t507 = ($t506 !== 0);
if ($t507) { break 1; }
$t508 = F1491::run(($l39 + 5816) & 0xFFFFFFFF);
$t509 = (($t508 & 1) === 0);
if ($t509) { break 1; }
$t510 = ($l51 < 1);
if ($t510) { continue 14; }
F64::run(($l39 + 5816) & 0xFFFFFFFF);
continue 14;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t512 = !(($l70 ^ \PHP_INT_MIN) < ($t511 ^ \PHP_INT_MIN));
if ($t512) { break 7; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t513 + ((($l17 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F1185::run(($l39 + 5784) & 0xFFFFFFFF, $l2, $l40);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t515 = !(($l41 ^ \PHP_INT_MIN) < ($t514 ^ \PHP_INT_MIN));
if ($t515) { break 8; }
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t517 = __loadI32((((($t516 + $l44) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1186::run(($l39 + 9328) & 0xFFFFFFFF, $l2, ($l39 + 5816) & 0xFFFFFFFF, $l40, $l17, $t517, $l33, 0, 1, ($l39 + 5784) & 0xFFFFFFFF, ($l39 + 9327) & 0xFFFFFFFF);
if (($addr = $l39 + 5832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t519 = ($t518 < 1);
if ($t519) { continue 13; }
F64::run(($l39 + 5816) & 0xFFFFFFFF);
continue 13;
} while (false);
F873::run(($l39 + 192) & 0xFFFFFFFF, $l63, $l40);
if (($addr = $l39 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t520;
__storeI64($l39 + 5776, $l51);
if (($addr = $l39 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t521;
__storeI64($l39 + 5768, $l90);
if (($addr = $l39 + 196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l39 + 5764, $t522);
if (($addr = $l39 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t523;
__storeI32($l39 + 5760, $l21);
do {
$t524 = F1353::run(($l39 + 5760) & 0xFFFFFFFF);
$t525 = (($t524 & 1) === 0);
if ($t525) { break 1; }
$t526 = ($l51 < 1);
if ($t526) { continue 13; }
F64::run(($l39 + 5760) & 0xFFFFFFFF);
continue 13;
} while (false);
$l44 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t528 = !(($l41 ^ \PHP_INT_MIN) < ($t527 ^ \PHP_INT_MIN));
if ($t528) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t530 = __loadI32((($t529 + (($l40 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l44 = $t530;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t532 = !(($l44 ^ \PHP_INT_MIN) < ($t531 ^ \PHP_INT_MIN));
if ($t532) { break 8; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = ((($t533 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF;
if (($addr = $l23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t534 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t534;
$t535 = ($l44 !== 20);
if ($t535) { break 1; }
$t536 = ($l51 < 1);
if ($t536) { continue 13; }
F64::run(($l39 + 5760) & 0xFFFFFFFF);
continue 13;
} while (false);
do {
do {
do {
do {
do {
do {
$t537 = F1202::run($l44);
$t538 = (($t537 & 1) === 0);
if ($t538) { break 1; }
$t539 = ($l51 >= 1);
if ($t539) { break 2; }
break 5;
} while (false);
$l44 = (int)(($l51 < -6917529027641081856));
$l41 = __add64((($l44) ? (((($l51 >> 56) & 255)) & 31) : $l90), -2);
$t540 = ((1 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t540) { break 2; }
do {
do {
$t541 = ($l41 & 0xFFFFFFFF);
if ($t541 === 0) { break 1; } elseif ($t541 === 1) { break 2; } else { break 1; }
} while (false);
$t542 = __loadI3216U((($l44) ? (($l39 + 5760) & 0xFFFFFFFF) : $l21));
$t543 = ($t542 !== 29282);
if ($t543) { break 3; }
$t544 = ($l51 >= 1);
if ($t544) { break 2; }
break 4;
} while (false);
$t545 = F21::run(($l44) ? (($l39 + 5760) & 0xFFFFFFFF) : $l21, 1053963, 3);
$t546 = $t545;
if ($t546) { break 2; }
$t547 = ($l51 < 1);
if ($t547) { break 3; }
} while (false);
F64::run(($l39 + 5760) & 0xFFFFFFFF);
break 2;
} while (false);
$t548 = F1228::run(($l39 + 5760) & 0xFFFFFFFF);
$l44 = $t548;
do {
$t549 = ($l51 < 1);
if ($t549) { break 1; }
F64::run(($l39 + 5760) & 0xFFFFFFFF);
} while (false);
$t550 = (($l44 & 1) === 0);
if ($t550) { break 3; }
} while (false);
if (($addr = $l23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t551 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t551;
} while (false);
$t552 = (($l44 & 255) === 0);
if ($t552) { break 1; }
F1352::run($l1, $l2, ($l39 + 9328) & 0xFFFFFFFF, $l40, $l17, $l100, $l32, -1.0, $l20, $l33, ($l39 + 9327) & 0xFFFFFFFF);
continue 13;
} while (false);
if (($addr = $l39 + 9328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t554;
$t555 = F1171::run((($l41 === 0)) ? 1298688 : $t553, $l41);
$t556 = (($t555 & 1) === 0);
if ($t556) { break 9; }
if (($addr = $l39 + 9344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 5752, $t557);
if (($addr = $l39 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 5744, $t558);
if (($addr = $l39 + 9328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 5736, $t559);
__storeI64($l39 + 9328, 0);
__storeI64($l39 + 9336, 0);
__storeI64($l39 + 9344, 0);
$l44 = $l22 & 1;
$l87 = ($l44) ? (($l105 + $l106) + $l87) : $l87;
F1187::run(($l39 + 5704) & 0xFFFFFFFF, $l1, $l2, ($l39 + 5736) & 0xFFFFFFFF, $l103, $l87, $l100, $l17);
if (($addr = $l39 + 5704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t560;
__storeI64($l39 + 5704, 0);
if (($addr = $l39 + 5712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t561;
__storeI64($l39 + 5712, 0);
if (($addr = $l39 + 5720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l90 = $t562;
__storeI64($l39 + 5720, 0);
$l116 = ($l44) ? (0.0) : $l106;
$l114 = ($l44) ? (0.0) : $l105;
if (($addr = $l39 + 5728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l105 = $t563;
$l41 = $l51;
$l44 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t564 = ($l41 === 0);
if ($t564) { break 2; }
__copy($__bloodpdfEngineM, ($l39 + 5600) & 0xFFFFFFFF, $l44, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l44 = ($l44 + 104) & 0xFFFFFFFF;
F113::run(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5600) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$l22 = 0;
$t565 = __loadI64(0 + 1298456);
$l41 = $t565;
$l95 = $l41 & 4294967295;
__storeI64(0 + 1298456, ((($l95 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l95 + 1) ? $v64 : __add64($l95, 1)))) | ($l41 & -4294967296));
F153::run($l21, ($l21) ? ((($l90 === 0)) ? $l51 : 0) : $l51, $l90);
__storeI6432(0 + 1298456, $l41);
__storeI328($l39 + 9327, 0);
$l87 = $l87 + $l105;
break 10;
} while (false);
do {
do {
do {
if (($addr = $l39 + 9328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t567;
$t568 = F1171::run((($l41 === 0)) ? 1298688 : $t566, $l41);
$t569 = (($t568 & 1) === 0);
if ($t569) { break 1; }
if (($addr = $l39 + 9344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 5456, $t570);
if (($addr = $l39 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 5448, $t571);
if (($addr = $l39 + 9328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 5440, $t572);
__storeI64($l39 + 9328, 0);
__storeI64($l39 + 9336, 0);
__storeI64($l39 + 9344, 0);
F1178::run(0, 0, 0);
$l87 = ($l22 & 1) ? (($l105 + $l106) + $l87) : $l87;
F1187::run(($l39 + 5408) & 0xFFFFFFFF, $l1, $l2, ($l39 + 5440) & 0xFFFFFFFF, $l103, $l87, $l100, $l17);
if (($addr = $l39 + 5432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = $t573;
if (($addr = $l39 + 5424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t574;
if (($addr = $l39 + 5416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t575;
$l41 = $l55;
if (($addr = $l39 + 5408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t576;
$l40 = $l44;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t577 = ($l41 === 0);
if ($t577) { break 3; }
__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, $l40, 104);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
F113::run(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF);
continue 1;
}
} while (false);
if (($addr = $l39 + 9328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 9336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 9344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1178::run($t578, $t579, $t580);
$t581 = (($l22 & 1) === 0);
if ($t581) { break 2; }
$l87 = ($l105 + $l106) + $l87;
break 2;
} while (false);
$t582 = __loadI64(0 + 1298456);
$l41 = $t582;
$l51 = $l41 & 4294967295;
__storeI64(0 + 1298456, ((($l51 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l51 + 1) ? $v64 : __add64($l51, 1)))) | ($l41 & -4294967296));
F153::run($l44, ($l44) ? ((($l50 === 0)) ? $l55 : 0) : $l55, $l50);
__storeI6432(0 + 1298456, $l41);
$l87 = $l87 + $l100;
} while (false);
__fill($__bloodpdfEngineM, ($l39 + 5312) & 0xFFFFFFFF, 0, 64);
__storeF64($l39 + 5400, $l104);
__storeF64($l39 + 5384, $l120);
__storeF64($l39 + 5376, $l122);
__storeF64($l39 + 5392, $l121);
$t583 = F1189::run($l1, ($l39 + 5312) & 0xFFFFFFFF);
$l40 = $t583;
__storeF64($l39 + 5304, $l121 + $l87);
__storeF64($l39 + 5296, $l101);
__storeI64($l39 + 5288, 0);
__storeF64($l39 + 5280, $l127);
F145::run(($l39 + 864) & 0xFFFFFFFF, 11, ($l39 + 5280) & 0xFFFFFFFF, 0, $l40, 0, 0, ($l39 + 9352) & 0xFFFFFFFF);
break 13;
} while (false);
F48::run(1578288557, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1578288557, 95);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1172::run(($l39 + 9328) & 0xFFFFFFFF);
break 7;
} while (false);
F48::run(1578288557, 325);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1578288557, 358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1578288557, 376);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1578288557, 413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1172::run(($l39 + 9328) & 0xFFFFFFFF);
$l114 = $l105;
$l116 = $l106;
} while (false);
F317::run(($l39 + 5496) & 0xFFFFFFFF, $l1, $l2, $l40, $l100, $l32, $l33, 0, 0.0);
if (($addr = $l39 + 5584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l39 + 5464) & 0xFFFFFFFF, $t584, $l66);
if (($addr = $l39 + 5480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1210::run(($l39 + 176) & 0xFFFFFFFF, $t585);
if (($addr = $l39 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t586;
if (($addr = $l39 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l105 = $t587;
if (($addr = $l39 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l106 = $t588;
do {
$t589 = (($l22 & 1) === 0);
if ($t589) { break 1; }
F1210::run(($l39 + 160) & 0xFFFFFFFF, $l102);
if (($addr = $l39 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l39 + 144) & 0xFFFFFFFF, $l116, $l114, $t590, $t591);
if (($addr = $l39 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t592 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t592 + $t593;
} while (false);
if (($addr = $l39 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 5496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t595 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $l87 + $l102;
if (($addr = $l39 + 5504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l1, ($l39 + 5496) & 0xFFFFFFFF, ($l103 + $t594) - $t595, $l87 - $t596);
if (($addr = $l39 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $l87 + $t597;
F113::run(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5496) & 0xFFFFFFFF);
$l22 = 1;
continue 2;
} while (false);
if (($addr = $l39 + 8336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 8344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t599;
F1195::run(($l39 + 104) & 0xFFFFFFFF, $l1, ($l39 + 6192) & 0xFFFFFFFF, (($l41 === 0)) ? 1298688 : $t598, $l41, $l44);
if (($addr = $l39 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 6024, $t600);
if (($addr = $l39 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 6016, $t601);
if (($addr = $l39 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 6008, $t602);
F507::run(($l39 + 5976) & 0xFFFFFFFF, ($l39 + 6192) & 0xFFFFFFFF, $l100);
if (($addr = $l39 + 7656) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t603 = \ord($__bloodpdfEngineM[$addr]);
$l40 = $t603;
F865::run(($l39 + 6192) & 0xFFFFFFFF);
do {
do {
$t604 = ($l40 === 0);
if ($t604) { break 1; }
$l102 = 0.0;
$l40 = 0;
break 2;
} while (false);
$l102 = 0.0;
$l40 = 1;
if (($addr = $l39 + 6000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t605 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 5984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l116 = ($l100 - $t605) - $t606;
$t607 = (((int)(($l116 >= (0.0)))) === 0);
if ($t607) { break 1; }
$t608 = ($l116 == (0.0));
if ($t608) { break 1; }
$l102 = $l116;
} while (false);
F1532::run(($l39 + 2152) & 0xFFFFFFFF, $l1, $l2, $l53, $l44, ($l39 + 6008) & 0xFFFFFFFF, $l100, $l32, $l33, $l40, $l102, 0, 0.0);
do {
if (($addr = $l39 + 6024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t610 = ($t609 < 1);
if ($t610) { break 1; }
F64::run(($l39 + 6008) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l39 + 5872) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 104);
if (($addr = $l39 + 5960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F110::run(($l39 + 5840) & 0xFFFFFFFF, $t611, $l66);
if (($addr = $l39 + 5840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t612;
do {
$t613 = (($l22 & 1) === 0);
if ($t613) { break 1; }
F1210::run(($l39 + 88) & 0xFFFFFFFF, $l102);
if (($addr = $l39 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t614 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1211::run(($l39 + 72) & 0xFFFFFFFF, $l106, $l105, $t614, $t615);
if (($addr = $l39 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l102 = $t616 + $t617;
} while (false);
if (($addr = $l39 + 5864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t618 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 5872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $l87 + $l102;
if (($addr = $l39 + 5880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t620 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l1, ($l39 + 5872) & 0xFFFFFFFF, ($l103 + $t618) - $t619, $l87 - $t620);
if (($addr = $l39 + 5856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1210::run(($l39 + 56) & 0xFFFFFFFF, $t621);
if (($addr = $l39 + 5896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $l87 + $t622;
if (($addr = $l39 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l105 = $t623;
if (($addr = $l39 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t624 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l106 = $t624;
F113::run(($l39 + 9352) & 0xFFFFFFFF, ($l39 + 5872) & 0xFFFFFFFF);
$l22 = 1;
continue 1;
}
} while (false);
$l100 = ($l48) ? (($l116 - $l120) + ($l101 + ($l103 - $l104))) : $l101;
do {
do {
$t625 = ($l47 === 0);
if ($t625) { break 1; }
$t626 = ($l61 !== 0);
if ($t626) { break 1; }
$t627 = F1799::run($l1, $l54);
$l41 = $t627;
$t628 = (($l41 & 255) !== 1);
if ($t628) { break 1; }
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t630 = !(($l111 ^ \PHP_INT_MIN) < ($t629 ^ \PHP_INT_MIN));
if ($t630) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t631 + $l53) & 0xFFFFFFFF;
if (($addr = $l40 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t632 = \ord($__bloodpdfEngineM[$addr]);
$t633 = (($t632 & 28) === 4);
if ($t633) { break 2; }
if (($addr = $l40 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t634 = \ord($__bloodpdfEngineM[$addr]);
$t635 = $t634;
if ($t635) { break 2; }
if (($addr = $l40 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t636 = \ord($__bloodpdfEngineM[$addr]);
$t637 = $t636;
if ($t637) { break 2; }
if (($addr = $l40 + 3004) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t639 = ($t638 > 1);
if ($t639) { break 2; }
$t640 = __loadI328U((($l40 + 2280) & 0xFFFFFFFF));
$t641 = $t640;
if ($t641) { break 2; }
if (($addr = $l40 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t642 = \ord($__bloodpdfEngineM[$addr]);
$t643 = ($t642 > 1);
if ($t643) { break 2; }
if (($addr = $l40 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t645 = ($t644 != (0.0));
if ($t645) { break 2; }
if (($addr = $l40 + 2968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t647 = ($t646 != (0.0));
if ($t647) { break 2; }
if (($addr = $l40 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t649 = ($t648 != (0.0));
if ($t649) { break 2; }
if (($addr = $l40 + 3101) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t650 = \ord($__bloodpdfEngineM[$addr]);
$t651 = $t650;
if ($t651) { break 2; }
if (($addr = $l40 + 3097) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t652 = \ord($__bloodpdfEngineM[$addr]);
$t653 = $t652;
if ($t653) { break 2; }
if (($addr = $l40 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t654 = \ord($__bloodpdfEngineM[$addr]);
$t655 = $t654;
if ($t655) { break 2; }
if (($addr = $l40 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t656 = \ord($__bloodpdfEngineM[$addr]);
$t657 = $t656;
if ($t657) { break 2; }
$t658 = __loadI64((($l40 + 2520) & 0xFFFFFFFF));
$l50 = $t658;
$t659 = __loadI64((($l40 + 2512) & 0xFFFFFFFF));
$t660 = (((($l50 < -6917529027641081856)) ? (((($l50 >> 56) & 255)) & 31) : $t659) !== 0);
if ($t660) { break 2; }
if (($addr = $l40 + 2984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t661 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t662 = ($t661 !== 2294967296);
if ($t662) { break 2; }
$t663 = __loadI328U((($l40 + 1488) & 0xFFFFFFFF));
$t664 = $t663;
if ($t664) { break 2; }
$t665 = F252::run(($l40 + 1544) & 0xFFFFFFFF, $l32);
$t666 = ($t665 > (0.0));
if ($t666) { break 2; }
F508::run(($l39 + 272) & 0xFFFFFFFF, ($l40 + 1568) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t667 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t668 = ($t667 !== 0);
if ($t668) { break 2; }
if (($addr = $l40 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t670 = ($t669 > (0.001));
if ($t670) { break 2; }
F142::run(($l39 + 6192) & 0xFFFFFFFF, $l40, $l100);
__storeF64($l39 + 2176, $l104);
__storeF64($l39 + 2168, $l121);
__storeF64($l39 + 2160, $l120);
__storeF64($l39 + 2152, $l122);
F1800::run(($l39 + 1544) & 0xFFFFFFFF, $l1, $l2, (((($l41 >> 32) & 4294967295)) & 0xFFFFFFFF), $l99, $l127, $l101, ($l39 + 6192) & 0xFFFFFFFF, ($l39 + 2152) & 0xFFFFFFFF, 4294967295);
if (($addr = $l39 + 1544) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t671 = \ord($__bloodpdfEngineM[$addr]);
$t672 = ($t671 === 0);
if ($t672) { break 3; }
__copy($__bloodpdfEngineM, ($l39 + 864) & 0xFFFFFFFF, $l72, 104);
break 4;
} while (false);
F48::run(1591976934, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l39 + 1544, 0);
} while (false);
do {
$t673 = (($l46 & ((int)(($l89 !== 0)))) !== 1);
if ($t673) { break 1; }
__storeI64($l38 + 8, 0);
} while (false);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t675 = !(($l111 ^ \PHP_INT_MIN) < ($t674 ^ \PHP_INT_MIN));
if ($t675) { break 1; }
do {
do {
do {
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t677 = __loadI328U((((($t676 + $l53) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t678 = ($t677 + 4294967292) & 0xFFFFFFFF;
if ($t678 === 0) { break 1; } elseif ($t678 === 1) { break 1; } elseif ($t678 === 2) { break 2; } elseif ($t678 === 3) { break 2; } else { break 3; }
} while (false);
F1232::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l100, $l32, $l33, 1, $l100, 0, 0.0);
break 3;
} while (false);
F1233::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l100, $l32, $l33, 1, $l100, 0, 0.0);
break 2;
} while (false);
F513::run(($l39 + 968) & 0xFFFFFFFF, $l1, $l2, $l54, $l100, $l32, $l33, 1, $l100);
} while (false);
__copy($__bloodpdfEngineM, ($l39 + 1440) & 0xFFFFFFFF, ($l39 + 968) & 0xFFFFFFFF, 104);
if (($addr = $l39 + 1528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t679 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t679;
F1805::run(($l39 + 1408) & 0xFFFFFFFF, $l40, $l66);
do {
do {
do {
$t680 = ($l48 === 0);
if ($t680) { break 1; }
__storeF64($l39 + 1456, $l101);
$l100 = $l122 - $l114;
do {
$l87 = $l104 - $l103;
$t681 = ($l87 != (0.0));
if ($t681) { break 1; }
$t682 = ($l100 == (0.0));
if ($t682) { break 4; }
} while (false);
$t683 = __loadI6416U($l39 + 1540);
$l41 = $t683;
$t684 = __loadI6432U($l39 + 1536);
$l50 = $t684;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t685 = ($l41 === 0);
if ($t685) { break 3; }
F627::run($l65, $l50, $l87, $l100);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
continue 1;
}
} while (false);
if (($addr = $l1 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t687 = (($l40 ^ \PHP_INT_MIN) < ($t686 ^ \PHP_INT_MIN));
if ($t687) { break 4; }
F48::run(1093293125, 1370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
if (($addr = $l39 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t688;
$t689 = (((int)(($l41 === 0))) === 0);
if ($t689) { break 1; }
$l40 = 1298688;
break 2;
} while (false);
if (($addr = $l39 + 1472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t690;
if (($addr = $l39 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t691 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t692 = ($t691 !== 0);
if ($t692) { break 1; }
__storeI64($l39 + 6208, 0);
__storeI64($l39 + 6200, $l41);
__storeI32($l39 + 6196, 0);
__storeI32($l39 + 6192, $l40);
F474::run(($l39 + 6192) & 0xFFFFFFFF, $l41, $l41, 2186586251);
__storeI32($l39 + 1476, 0);
if (($addr = $l39 + 6208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1488, $t693);
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l39 + 1480, $t694);
if (($addr = $l39 + 6192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t695;
__storeI32($l39 + 1472, $l40);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t696 = ($l41 === 0);
if ($t696) { break 2; }
F112::run($l1, $l40, $l87, $l100);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
if (($addr = $l39 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t697 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = ($l121 + $l122) + ($t697 - ($l114 + $l115));
$t698 = (((int)(($l100 >= (0.0)))) === 0);
if ($t698) { break 1; }
$t699 = ($l100 != (0.0));
if ($t699) { break 2; }
} while (false);
$l100 = 0.0;
} while (false);
__storeF64($l39 + 1464, $l100);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t700 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1524) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t701 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t701;
$t702 = !(($l40 ^ \PHP_INT_MIN) < ($t700 ^ \PHP_INT_MIN));
if ($t702) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t703 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t703 + ((($l40 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l40 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t704 = \ord($__bloodpdfEngineM[$addr]);
$t705 = ($t704 === 0);
if ($t705) { break 6; }
F508::run(($l39 + 256) & 0xFFFFFFFF, ($l40 + 1472) & 0xFFFFFFFF, $l32);
$l105 = 0.0;
do {
if (($addr = $l39 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t706 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t707 = ($t706 !== 1);
if ($t707) { break 1; }
do {
if (($addr = $l39 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l105 = \unpack('e', \pack('q', $t708))[1];
$t709 = (((int)(($l105 >= (0.0)))) === 0);
if ($t709) { break 1; }
$t710 = ($l105 != (0.0));
if ($t710) { break 2; }
} while (false);
$l105 = 0.0;
} while (false);
F508::run(($l39 + 240) & 0xFFFFFFFF, ($l40 + 1544) & 0xFFFFFFFF, $l32);
if (($addr = $l39 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t712 = ($t711 !== 1);
if ($t712) { break 4; }
if (($addr = $l39 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t713 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t713;
$l87 = \unpack('e', \pack('q', $l41))[1];
$t714 = ($l105 > $l87);
if ($t714) { break 4; }
$t715 = ($l87 != $l87);
if ($t715) { break 4; }
$t716 = ($l105 != $l87);
if ($t716) { break 5; }
$l87 = \unpack('e', \pack('q', ($l41 & (\unpack('q', \pack('e', $l105))[1]))))[1];
break 5;
} while (false);
F48::run(1093293125, 1163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 2128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t717 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t717 + ((($l40 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l40 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l57, $t718);
if (($addr = $l40 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t719 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l57 + 8, $t719);
if (($addr = $l40 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t720 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l57 + 16, $t720);
if (($addr = $l40 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t721 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l57 + 24, $t721);
if (($addr = $l40 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t722 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56, $t722);
if (($addr = $l40 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t723 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 8, $t723);
if (($addr = $l40 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t724 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 16, $t724);
if (($addr = $l40 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t725 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l56 + 24, $t725);
__storeI64($l39 + 384, 0);
__storeI64($l39 + 392, 0);
__storeI64($l39 + 400, 0);
__storeI64($l39 + 408, 0);
__copy($__bloodpdfEngineM, ($l39 + 640) & 0xFFFFFFFF, ($l39 + 384) & 0xFFFFFFFF, 96);
$l40 = ($l39 + 640) & 0xFFFFFFFF;
break 5;
} while (false);
F48::run(1093293125, 1296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l87 = $l105;
} while (false);
$t726 = (((int)(($l87 > $l100))) === 0);
if ($t726) { break 1; }
if (($addr = $l40 + 3058) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t727 = \ord($__bloodpdfEngineM[$addr]);
F1806::run($l1, $l2, ($l39 + 1440) & 0xFFFFFFFF, $t727, $l87 - $l100);
} while (false);
if (($addr = $l39 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t728 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l71, $t728);
if (($addr = $l39 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t729 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l71 + 8, $t729);
if (($addr = $l39 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t730 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l71 + 16, $t730);
if (($addr = $l39 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t731 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l71 + 24, $t731);
__storeI64($l39 + 504, 0);
__storeI64($l39 + 496, 0);
__storeI64($l39 + 488, 0);
__storeI64($l39 + 480, 0);
__copy($__bloodpdfEngineM, ($l39 + 736) & 0xFFFFFFFF, ($l39 + 480) & 0xFFFFFFFF, 64);
__storeF64($l39 + 824, $l104);
__storeF64($l39 + 816, $l121);
__storeF64($l39 + 808, $l120);
__storeF64($l39 + 800, $l122);
$l40 = ($l39 + 736) & 0xFFFFFFFF;
} while (false);
$t732 = F1189::run($l1, $l40);
$l40 = $t732;
__storeI328($l39 + 1542, 11);
__storeI32($l39 + 1528, $l40);
__copy($__bloodpdfEngineM, ($l39 + 864) & 0xFFFFFFFF, ($l39 + 1440) & 0xFFFFFFFF, 104);
$l46 = 0;
} while (false);
__copy($__bloodpdfEngineM, ($l39 + 1304) & 0xFFFFFFFF, ($l39 + 864) & 0xFFFFFFFF, 104);
do {
do {
$t733 = ($l88 === 0);
if ($t733) { break 1; }
do {
do {
do {
$t734 = ($l113 !== 1);
if ($t734) { break 1; }
if (($addr = $l39 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t735 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t735;
if (($addr = $l39 + 1336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t737 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t738 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t736, $t737, $t738);
$t739 = ($l91 > $l87);
if ($t739) { break 2; }
$t740 = ($l87 != $l87);
if ($t740) { break 2; }
$t741 = ($l91 != $l87);
if ($t741) { break 3; }
$l87 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
break 3;
} while (false);
if (($addr = $l39 + 1336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t742 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t743 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l39 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t744 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t742, $t743, $t744);
} while (false);
$l87 = $l91;
} while (false);
__storeI64($l74, 0);
__storeI64($l74 + 8, 0);
__storeI64($l74 + 16, 0);
__storeI64($l39 + 6208, 0);
__storeI64($l39 + 6200, 0);
__storeI64($l39 + 6192, 0);
__storeF64($l39 + 608, $l127);
F145::run(($l39 + 1200) & 0xFFFFFFFF, 11, ($l39 + 608) & 0xFFFFFFFF, $l99, 0, 0, 0, ($l39 + 6192) & 0xFFFFFFFF);
__storeI328($l39 + 1303, 4);
$l40 = ($l39 + 1200) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
do {
do {
$t745 = ($l48 === 0);
if ($t745) { break 1; }
$l40 = 0;
$l100 = 0.0;
$l87 = 0.0;
$l44 = 0;
$l21 = 0;
$l23 = 0;
$l22 = 0;
do {
$t746 = (($l94 & $l117) !== 1);
if ($t746) { break 1; }
if (($addr = $l39 + 1815) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t747 = \ord($__bloodpdfEngineM[$addr]);
$l128 = $t747;
if (($addr = $l39 + 1814) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t748 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t748;
if (($addr = $l39 + 1813) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t749 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t749;
if (($addr = $l39 + 1812) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t750 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t750;
if (($addr = $l39 + 1808) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t751 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t751;
if (($addr = $l39 + 1800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t752 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t752;
} while (false);
__storeI328($l39 + 1199, $l128);
__storeI328($l39 + 1198, $l22);
__storeI328($l39 + 1197, $l23);
__storeI328($l39 + 1196, $l21);
__storeI32($l39 + 1192, $l44);
__storeF64($l39 + 1184, $l87);
$l44 = 0;
$l21 = 0;
$l23 = 0;
do {
$t753 = (($l94 & $l118) !== 1);
if ($t753) { break 1; }
if (($addr = $l39 + 1799) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t754 = \ord($__bloodpdfEngineM[$addr]);
$l129 = $t754;
if (($addr = $l39 + 1798) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t755 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t755;
if (($addr = $l39 + 1797) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t756 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t756;
if (($addr = $l39 + 1796) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t757 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t757;
if (($addr = $l39 + 1792) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t758;
if (($addr = $l39 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t759 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = $t759;
} while (false);
__storeI328($l39 + 1183, $l129);
__storeI328($l39 + 1182, $l23);
__storeI328($l39 + 1181, $l21);
__storeI328($l39 + 1180, $l44);
__storeI32($l39 + 1176, $l40);
__storeF64($l39 + 1168, $l100);
$l40 = 0;
$l100 = 0.0;
$l87 = 0.0;
$l44 = 0;
$l21 = 0;
$l23 = 0;
$l22 = 0;
do {
$t760 = (($l94 & $l119) !== 1);
if ($t760) { break 1; }
if (($addr = $l39 + 1783) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t761 = \ord($__bloodpdfEngineM[$addr]);
$l130 = $t761;
if (($addr = $l39 + 1782) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t762 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t762;
if (($addr = $l39 + 1781) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t763 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t763;
if (($addr = $l39 + 1780) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t764 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t764;
if (($addr = $l39 + 1776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t765 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t765;
if (($addr = $l39 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t766 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t766;
} while (false);
__storeI328($l39 + 1167, $l130);
__storeI328($l39 + 1166, $l22);
__storeI328($l39 + 1165, $l23);
__storeI328($l39 + 1164, $l21);
__storeI32($l39 + 1160, $l44);
__storeF64($l39 + 1152, $l87);
$l44 = 0;
$l21 = 0;
$l23 = 0;
do {
$t767 = (($l94 & $l93) !== 1);
if ($t767) { break 1; }
if (($addr = $l39 + 1767) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t768 = \ord($__bloodpdfEngineM[$addr]);
$l131 = $t768;
if (($addr = $l39 + 1766) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t769 = \ord($__bloodpdfEngineM[$addr]);
$l23 = $t769;
if (($addr = $l39 + 1765) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t770 = \ord($__bloodpdfEngineM[$addr]);
$l21 = $t770;
if (($addr = $l39 + 1764) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t771 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t771;
if (($addr = $l39 + 1760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t772;
if (($addr = $l39 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t773 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l100 = $t773;
} while (false);
__storeI328($l39 + 1151, $l131);
__storeI328($l39 + 1150, $l23);
__storeI328($l39 + 1149, $l21);
__storeI328($l39 + 1148, $l44);
__storeI32($l39 + 1144, $l40);
__storeF64($l39 + 1136, $l100);
if (($addr = $l39 + 1388) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t774 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l44 = $t774;
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t775;
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t776 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t776;
$l41 = $l50;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t777 = ($l41 === 0);
if ($t777) { break 2; }
__copy($__bloodpdfEngineM, ($l39 + 2152) & 0xFFFFFFFF, $l40, 80);
do {
do {
if (($addr = $l39 + 2216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t779 = ($t778 !== $l44);
if ($t779) { break 1; }
if (($addr = $l39 + 2228) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t780 = \ord($__bloodpdfEngineM[$addr]);
$t781 = (($t780 & 1) === 0);
if ($t781) { break 1; }
if (($addr = $l39 + 2224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t782 = \ord($__bloodpdfEngineM[$addr]);
$t783 = $t782 & 255;
if ($t783) { break 1; }
if (($addr = $l39 + 2225) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t784 = \ord($__bloodpdfEngineM[$addr]);
$t785 = $t784 & 255;
if ($t785) { break 1; }
if (($addr = $l39 + 2226) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t786 = \ord($__bloodpdfEngineM[$addr]);
$t787 = $t786 & 255;
if ($t787) { break 1; }
if (($addr = $l39 + 2227) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t788 = \ord($__bloodpdfEngineM[$addr]);
$t789 = $t788 & 255;
if ($t789) { break 1; }
$t790 = F1807::run(($l39 + 2152) & 0xFFFFFFFF, ($l39 + 1184) & 0xFFFFFFFF);
$t791 = (($t790 & 1) === 0);
if ($t791) { break 1; }
$t792 = F1807::run($l81, ($l39 + 1168) & 0xFFFFFFFF);
$t793 = (($t792 & 1) === 0);
if ($t793) { break 1; }
$t794 = F1807::run($l80, ($l39 + 1152) & 0xFFFFFFFF);
$t795 = (($t794 & 1) === 0);
if ($t795) { break 1; }
$t796 = F1807::run($l79, ($l39 + 1136) & 0xFFFFFFFF);
$t797 = $t796 & 1;
if ($t797) { break 2; }
} while (false);
$l41 = (\is_int($v64 = $l41 + -1) ? $v64 : __add64($l41, -1));
$l40 = ($l40 + 80) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l39 + 2220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t798 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t798;
break 2;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t800 = !(($l44 ^ \PHP_INT_MIN) < ($t799 ^ \PHP_INT_MIN));
if ($t800) { break 3; }
do {
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t801 + ((($l44 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l40 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t802 = \ord($__bloodpdfEngineM[$addr]);
$t803 = ($t802 === 0);
if ($t803) { break 1; }
$t804 = F1807::run(($l40 + 2696) & 0xFFFFFFFF, ($l39 + 1184) & 0xFFFFFFFF);
$t805 = (($t804 & 1) === 0);
if ($t805) { break 1; }
$t806 = F1807::run(($l40 + 2728) & 0xFFFFFFFF, ($l39 + 1168) & 0xFFFFFFFF);
$t807 = (($t806 & 1) === 0);
if ($t807) { break 1; }
$t808 = F1807::run(($l40 + 2744) & 0xFFFFFFFF, ($l39 + 1152) & 0xFFFFFFFF);
$t809 = (($t808 & 1) === 0);
if ($t809) { break 1; }
$l21 = $l44;
$t810 = F1807::run(($l40 + 2712) & 0xFFFFFFFF, ($l39 + 1136) & 0xFFFFFFFF);
$t811 = $t810 & 1;
if ($t811) { break 2; }
} while (false);
F497::run(($l39 + 6192) & 0xFFFFFFFF, $l1, $l44);
if (($addr = $l39 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t812 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l78 + 8, $t812);
if (($addr = $l39 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t813 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l78, $t813);
if (($addr = $l39 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t814 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l77, $t814);
if (($addr = $l39 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l77 + 8, $t815);
if (($addr = $l39 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l76, $t816);
if (($addr = $l39 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t817 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l76 + 8, $t817);
if (($addr = $l39 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l75, $t818);
if (($addr = $l39 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t819 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l75 + 8, $t819);
__storeI328($l39 + 9271, 1);
$t820 = F139::run($l1, ($l39 + 6192) & 0xFFFFFFFF);
$l21 = $t820;
} while (false);
$t821 = ((63 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t821) { break 1; }
$t822 = F280::run($l34, 80, 1593827985);
$l40 = $t822;
__storeI328($l40 + 76, 1);
__storeI32($l40 + 72, 0);
__storeI32($l40 + 64, $l44);
if (($addr = $l39 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t823 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 8, $t823);
if (($addr = $l39 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t824 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40, $t824);
if (($addr = $l39 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t825 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 16, $t825);
if (($addr = $l39 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t826 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 24, $t826);
if (($addr = $l39 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t827 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 32, $t827);
if (($addr = $l39 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t828 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 40, $t828);
if (($addr = $l39 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 48, $t829);
if (($addr = $l39 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t830 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l40 + 56, $t830);
__storeI32($l40 + 68, $l21);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t831 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 8, (\is_int($v64 = $t831 + 1) ? $v64 : __add64($t831, 1)));
} while (false);
__storeI32($l39 + 1388, $l21);
} while (false);
do {
$t832 = (($l46 & 1) === 0);
if ($t832) { break 1; }
if (($addr = $l39 + 1388) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t833 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t833;
$t834 = F74::run($l38, 12, 2186586251);
$l40 = $t834;
__storeI64($l40 + 4, $l41);
__storeI32($l40, $l99);
} while (false);
do {
$t835 = $l48;
if ($t835) { break 1; }
$t836 = $l98;
if ($t836) { break 1; }
$t837 = (($l112 & 255) === 0);
if ($t837) { break 1; }
if (($addr = $l39 + 1404) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t838 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t839 = $t838 & 65535;
if ($t839) { break 1; }
if (($addr = $l39 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t840 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t841 = ($t840 !== 0);
if ($t841) { break 1; }
do {
if (($addr = $l39 + 1396) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t842 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t842;
$t843 = ($l40 === 4294967295);
if ($t843) { break 1; }
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t844 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t845 = !(($l40 ^ \PHP_INT_MIN) < ($t844 ^ \PHP_INT_MIN));
if ($t845) { break 1; }
if (($addr = $l64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t846 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = ($t846 + ((($l40 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t847 = __loadI328U((($l40 + 648) & 0xFFFFFFFF));
$t848 = $t847;
if ($t848) { break 2; }
$t849 = __loadI64((($l40 + 248) & 0xFFFFFFFF));
$t850 = ($t849 !== 0);
if ($t850) { break 2; }
} while (false);
if (($addr = $l39 + 1407) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t851 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l39 + 1407, $t851 | 4);
} while (false);
do {
$t852 = (($l37 & 1) === 0);
if ($t852) { break 1; }
$t853 = F147::run(($l39 + 1304) & 0xFFFFFFFF, $l64);
$l41 = $t853;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t854 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t854;
$t855 = !(($l41 ^ \PHP_INT_MIN) < ($l50 ^ \PHP_INT_MIN));
if ($t855) { break 3; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t856 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t856;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t857 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t858 = ($t857 !== 0);
if ($t858) { break 1; }
__storeI64($l39 + 6208, 0);
__storeI64($l39 + 6200, $l50);
__storeI32($l39 + 6196, 0);
__storeI32($l39 + 6192, $l40);
F148::run(($l39 + 6192) & 0xFFFFFFFF, $l50, $l50, 2186586251);
if (($addr = $l39 + 6192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t859 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t859;
if (($addr = $l39 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t860;
if (($addr = $l39 + 6208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t861);
__storeI64($l1 + 3088, $l50);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l40);
} while (false);
$l44 = __mul32((($l41 & 0xFFFFFFFF)), 696);
__storeI32((((($l40 + $l44) & 0xFFFFFFFF) + 668) & 0xFFFFFFFF), $l97);
if (($addr = $l64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t862 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI6432((((($t862 + $l44) & 0xFFFFFFFF) + 672) & 0xFFFFFFFF), $l49);
} while (false);
__storeI328($l39 + 1406, 11);
$l40 = ($l39 + 1304) & 0xFFFFFFFF;
$t863 = ($l113 !== 1);
if ($t863) { break 3; }
if (($addr = $l39 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l87 = $t864;
$t865 = ($l91 > $l87);
if ($t865) { break 3; }
$t866 = ($l87 != $l87);
if ($t866) { break 3; }
$t867 = ($l91 != $l87);
if ($t867) { break 4; }
$l87 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l91))[1]))))[1];
break 4;
} while (false);
F48::run(796913992, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1093293125, 1565);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l87 = $l91;
} while (false);
F113::run(($l39 + 2128) & 0xFFFFFFFF, $l40);
continue 1;
}
}
}
