<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F975 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39, $l40, $l41, $l42, $l43, $l44) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l57 = 0.0;
$l58 = 0.0;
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
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l45 = ($__bloodpdfEngineG0 - 35008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l45;
__fill($__bloodpdfEngineM, ($l45 + 28536) & 0xFFFFFFFF, 0, 56);
do {
do {
do {
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t0;
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l47 = $t2;
$l48 = $l3;
$t3 = !(($l48 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l49 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t4;
$l51 = 1;
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t5;
$l53 = ($l52 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l53 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l54 = $t6;
do {
do {
if (($addr = $l53 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l55 = $t7;
$t8 = $l55 & 1;
if ($t8) { break 1; }
if (($addr = $l1 + 228) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t10 = ($l54 === $t9);
if ($t10) { break 2; }
} while (false);
if (($addr = $l0 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = (int)(($l3 === $t11));
} while (false);
$l56 = ($l50 + $l49) & 0xFFFFFFFF;
$l57 = $l13;
$l58 = $l12;
do {
$l59 = (int)(($l7 === 0));
$t12 = $l59;
if ($t12) { break 1; }
$l60 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l49 = ($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t13 = __loadF64((($l49 + 4294967264) & 0xFFFFFFFF));
$l58 = $t13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$t14 = ($l60 >= 1);
if ($t14) { break 1; }
$l57 = $l13;
break 3;
} while (false);
$l61 = ($l49 + 4294967292) & 0xFFFFFFFF;
$l62 = ($l49 + 4294967240) & 0xFFFFFFFF;
$l49 = $l62;
if (($addr = $l61) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 !== 1);
if ($t16) { continue 1; }
break;
}
if (($addr = $l62 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = $t17;
} while (false);
if (($addr = $l56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t18;
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 34952, $t19);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 34944, $t20);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 34936, $t21);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 34928, $t22);
do {
do {
$t23 = $l9 & 1;
if ($t23) { break 1; }
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t25;
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t27;
$t28 = F976::run($l0, $l1, $l2, $l3, $l4, $l5, $l56, $l59, (($l60 === 0)) ? 1298688 : $t24, $l60, (($l63 === 0)) ? 1298688 : $t26, $l63, ($l45 + 34928) & 0xFFFFFFFF);
$l49 = $t28;
$t29 = ($l49 === 4294967295);
if ($t29) { break 1; }
$t30 = !(($l48 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t30) { break 2; }
do {
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
__storeI64($l45 + 376, 0);
__storeI64($l45 + 368, $l46);
__storeI32($l45 + 364, 0);
__storeI32($l45 + 360, $l50);
F527::run(($l45 + 360) & 0xFFFFFFFF, $l46, $l46, 1011364563);
if (($addr = $l45 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t33;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t34;
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t35);
__storeI64($l15 + 8, $l60);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l50);
} while (false);
__storeI32((($l50 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l49);
$l62 = 0;
break 6;
} while (false);
do {
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 === 0);
if ($t37) { break 1; }
__storeI64($l28 + 8, 0);
} while (false);
do {
if (($addr = $l29 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t39 = ($t38 === 0);
if ($t39) { break 1; }
__storeI64($l29 + 8, 0);
} while (false);
do {
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t40 === 0);
if ($t41) { break 1; }
__storeI64($l30 + 8, 0);
} while (false);
do {
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 === 0);
if ($t43) { break 1; }
__storeI64($l31 + 8, 0);
} while (false);
do {
if (($addr = $l32 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t45 = ($t44 === 0);
if ($t45) { break 1; }
__storeI64($l32 + 8, 0);
} while (false);
do {
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t47 = ($t46 === 0);
if ($t47) { break 1; }
__storeI64($l33 + 8, 0);
} while (false);
do {
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = ($t48 === 0);
if ($t49) { break 1; }
__storeI64($l34 + 8, 0);
} while (false);
do {
if (($addr = $l35 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t51 = ($t50 === 0);
if ($t51) { break 1; }
__storeI64($l35 + 8, 0);
} while (false);
__storeI328($l45 + 34927, 0);
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F977::run(($l45 + 360) & 0xFFFFFFFF, $l0, $l3, $t52);
do {
do {
do {
do {
do {
if (($addr = $l45 + 360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 !== 1);
if ($t54) { break 1; }
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t55;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t56;
$t57 = !(($l63 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t58;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = (int)(($l64 < -6917529027641081856));
$l64 = ($l49) ? (((($l64 >> 56) & 255)) & 31) : $t59;
$t60 = (($l64 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t60) { break 5; }
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = ($l49) ? (($l0 + 192) & 0xFFFFFFFF) : $t61;
$l49 = ($l61 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t62 = __loadI328S($l49);
$t63 = (($t62 >= 0x80000000 ? $t62 - 0x100000000 : $t62) <= __s32(4294967231));
if ($t63) { break 4; }
do {
$t64 = ($l60 === $l64);
if ($t64) { break 1; }
$t65 = __loadI328S((($l61 + (($l60 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t66 = (($t65 >= 0x80000000 ? $t65 - 0x100000000 : $t65) <= __s32(4294967231));
if ($t66) { break 4; }
} while (false);
__storeI64($l45 + 288, -5764607523034234880);
__storeI32($l45 + 276, 0);
__storeI32($l45 + 272, $l49);
__storeI64($l45 + 280, (\is_int($v64 = $l60 - $l63) ? $v64 : __sub64($l60, $l63)));
$t67 = F378::run($l2, ($l45 + 272) & 0xFFFFFFFF);
$l60 = $t67;
$t68 = (($l60 & 255) !== 1);
if ($t68) { break 1; }
$l60 = (($l60 >> 32) & 4294967295);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t70 = !(($l60 ^ \PHP_INT_MIN) < ($t69 ^ \PHP_INT_MIN));
if ($t70) { break 2; }
if (($addr = $l2 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t71 + (__mul32((($l60 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t73 = __loadI64((($l49 + 8) & 0xFFFFFFFF));
$l60 = $t73;
F978::run((($l60 === 0)) ? 1298688 : $t72, $l60, $l0, $l1, $l2, $l3, $l6, $l7, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, ($l45 + 34927) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F977::run(($l45 + 360) & 0xFFFFFFFF, $l0, $l3, $t74);
if (($addr = $l45 + 360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$t76 = ($t75 !== 1);
if ($t76) { break 8; }
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t77;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t78;
$l9 = ($l2 + 128) & 0xFFFFFFFF;
$l61 = ($l0 + 192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = !(($l65 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN));
if ($t79) { break 9; }
$l49 = ($l65 & 0xFFFFFFFF);
$l60 = $l65;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t80 = ($l64 === $l60);
if ($t80) { break 10; }
do {
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t81;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = (int)(($l63 < -6917529027641081856));
$l66 = ($l62) ? (((($l63 >> 56) & 255)) & 31) : $t82;
$t83 = !(($l60 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN));
if ($t83) { break 1; }
do {
do {
if (($addr = $l61) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l62) ? $l61 : $t84;
$l8 = ($l4 + $l49) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$l62 = $t85;
$t86 = ($l62 > 32);
if ($t86) { break 1; }
$t87 = (((__shru64(4294981120, $l62)) & 0xFFFFFFFF)) & 1;
if ($t87) { break 2; }
} while (false);
$l65 = ((($l60 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN))) ? $l64 : $l60;
$l49 = $l8;
$l63 = $l60;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t88 = !(($l63 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN));
if ($t88) { break 1; }
$t89 = !(($l63 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN));
if ($t89) { break 2; }
$t90 = __loadI648U($l49);
$l67 = $t90;
$t91 = ((32 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN));
if ($t91) { break 3; }
$t92 = (((((__shru64(4294981120, $l67)) & 0xFFFFFFFF)) & 1) === 0);
if ($t92) { break 3; }
$l65 = $l63;
} while (false);
$t93 = (($l65 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t93) { break 4; }
$t94 = (($l66 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN));
if ($t94) { break 4; }
$t95 = (__s32((__s8_32($l62 & 255))) <= __s32(4294967231));
if ($t95) { break 5; }
do {
$t96 = ($l65 === $l66);
if ($t96) { break 1; }
$t97 = __loadI328S((($l4 + (($l65 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t98 = (($t97 >= 0x80000000 ? $t97 - 0x100000000 : $t97) <= __s32(4294967231));
if ($t98) { break 7; }
} while (false);
__storeI64($l45 + 264, -5764607523034234880);
__storeI32($l45 + 252, 0);
__storeI32($l45 + 248, $l8);
__storeI64($l45 + 256, (\is_int($v64 = $l65 - $l60) ? $v64 : __sub64($l65, $l60)));
$t99 = F378::run($l9, ($l45 + 248) & 0xFFFFFFFF);
$l60 = $t99;
$t100 = (($l60 & 255) !== 1);
if ($t100) { continue 11; }
$l60 = (($l60 >> 32) & 4294967295);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t102 = (($l60 ^ \PHP_INT_MIN) < ($t101 ^ \PHP_INT_MIN));
if ($t102) { break 7; }
F48::run(505682281, 275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l49 = ($l49 + 1) & 0xFFFFFFFF;
$l63 = (\is_int($v64 = $l63 + 1) ? $v64 : __add64($l63, 1));
continue 1;
}
} while (false);
F48::run(505682281, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 262);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t103 + (__mul32((($l60 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t105 = __loadI64((($l49 + 8) & 0xFFFFFFFF));
$l60 = $t105;
F978::run((($l60 === 0)) ? 1298688 : $t104, $l60, $l0, $l1, $l2, $l3, $l6, $l7, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, ($l45 + 34927) & 0xFFFFFFFF);
continue 4;
} while (false);
$l49 = ($l49 + 1) & 0xFFFFFFFF;
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
continue 2;
} while (false);
break;
}
break;
}
F48::run(505682281, 217);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = $l54;
do {
do {
do {
do {
do {
$t106 = $l55 & 1;
if ($t106) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = !(($l60 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN));
if ($t108) { break 3; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t110 = __loadI32((($t109 + (($l54 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l49 = $t110;
$t111 = ($l49 === 4294967295);
if ($t111) { break 3; }
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t113 = (($l49 ^ \PHP_INT_MIN) < ($t112 ^ \PHP_INT_MIN));
if ($t113) { break 2; }
F48::run(505682281, 324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t115 = (($l60 ^ \PHP_INT_MIN) < ($t114 ^ \PHP_INT_MIN));
if ($t115) { break 1; }
F48::run(505682281, 347);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F670::run(($l45 + 176) & 0xFFFFFFFF, ($t116 + ((($l54 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF);
if (($addr = $l45 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t117;
__storeI64($l45 + 34912, $l63);
if (($addr = $l45 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 34904, $t118);
if (($addr = $l45 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 34896, $t119);
$t120 = F378::run(($l2 + 256) & 0xFFFFFFFF, ($l45 + 34896) & 0xFFFFFFFF);
$l60 = $t120;
do {
$t121 = ($l63 < 1);
if ($t121) { break 1; }
F64::run(($l45 + 34896) & 0xFFFFFFFF);
} while (false);
$t122 = (($l60 & 255) !== 1);
if ($t122) { break 2; }
$l60 = (($l60 >> 32) & 4294967295);
if (($addr = $l2 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t124 = !(($l60 ^ \PHP_INT_MIN) < ($t123 ^ \PHP_INT_MIN));
if ($t124) { break 3; }
$l49 = ($l60 & 0xFFFFFFFF);
} while (false);
if (($addr = $l2 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t125 + ((($l49 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t127 = __loadI64((($l49 + 8) & 0xFFFFFFFF));
$l60 = $t127;
F978::run((($l60 === 0)) ? 1298688 : $t126, $l60, $l0, $l1, $l2, $l3, $l6, $l7, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, ($l45 + 34927) & 0xFFFFFFFF);
} while (false);
do {
$t128 = __loadI64((($l2 + 440) & 0xFFFFFFFF));
$l60 = $t128;
$t129 = ($l60 === 0);
if ($t129) { break 1; }
if (($addr = $l2 + 432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F978::run($t130, $l60, $l0, $l1, $l2, $l3, $l6, $l7, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, ($l45 + 34927) & 0xFFFFFFFF);
} while (false);
if (($addr = $l1 + 224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F977::run(($l45 + 34872) & 0xFFFFFFFF, $l0, $l3, $t131);
do {
if (($addr = $l45 + 34888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t132;
if (($addr = $l45 + 34872) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t133 = \ord($__bloodpdfEngineM[$addr]);
$l6 = $t133;
$l67 = ($l6) ? $l68 : 0;
if (($addr = $l45 + 34880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = $t134;
$l66 = ($l6) ? $l69 : 0;
$t135 = (($l67 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN));
if ($t135) { break 1; }
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t136;
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = (int)(($l60 < -6917529027641081856));
$l65 = ($l49) ? (((($l60 >> 56) & 255)) & 31) : $t137;
$t138 = !(($l65 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN));
if ($t138) { break 3; }
} while (false);
F48::run(505682281, 419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 361);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l49) ? (($l0 + 192) & 0xFFFFFFFF) : $t139;
do {
do {
do {
do {
do {
$t140 = ($l66 === $l65);
if ($t140) { break 1; }
$t141 = __loadI328S((($l4 + (($l66 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t142 = (($t141 >= 0x80000000 ? $t141 - 0x100000000 : $t141) <= __s32(4294967231));
if ($t142) { break 2; }
} while (false);
do {
do {
$t143 = ($l67 === $l65);
if ($t143) { break 1; }
$t144 = __loadI328S((($l4 + (($l67 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t145 = (($t144 >= 0x80000000 ? $t144 - 0x100000000 : $t144) <= __s32(4294967231));
if ($t145) { break 2; }
} while (false);
do {
if (($addr = $l45 + 34927) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t146 = \ord($__bloodpdfEngineM[$addr]);
$l70 = $t146;
$t147 = $l70;
if ($t147) { break 1; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t148;
$t149 = __loadI64((($l2 + 392) & 0xFFFFFFFF));
$l60 = $t149;
F979::run($l49, $l60, $l29);
F979::run($l49, $l60, $l30);
} while (false);
if (($addr = $l53) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t150;
if (($addr = $l53 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l9 = $t151;
if (($addr = $l53 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t152;
$t153 = ($l61 === 0);
if ($t153) { break 3; }
if (($addr = $l53 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = $t154;
$l49 = (($l62 * 12) & 0xFFFFFFFF);
$l60 = $l61;
$l63 = $l62;
if (($addr = $l53 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t155 = \ord($__bloodpdfEngineM[$addr]);
$l62 = $t155 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t156 = ($l60 === 0);
if ($t156) { break 4; }
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t158 = !(($l63 ^ \PHP_INT_MIN) < ($t157 ^ \PHP_INT_MIN));
if ($t158) { break 4; }
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t160 = __loadI32((($t159 + $l49) & 0xFFFFFFFF));
$l61 = $t160;
$l64 = $l61;
do {
do {
$t161 = ($l62 === 0);
if ($t161) { break 1; }
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t163 = !(($l64 ^ \PHP_INT_MIN) < ($t162 ^ \PHP_INT_MIN));
if ($t163) { break 2; }
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F670::run(($l45 + 152) & 0xFFFFFFFF, ($t164 + ((($l61 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF);
__storeI64($l45 + 35000, 0);
__storeI64($l45 + 34992, 118);
__storeI32($l45 + 34988, 0);
__storeI32($l45 + 34984, 1085412);
if (($addr = $l45 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t165;
__storeI64($l45 + 376, $l64);
if (($addr = $l45 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t166;
__storeI64($l45 + 368, $l71);
if (($addr = $l45 + 156) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l45 + 364, $t167);
if (($addr = $l45 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t168;
__storeI32($l45 + 360, $l61);
do {
$t169 = F383::run(($l45 + 34984) & 0xFFFFFFFF, ($l45 + 360) & 0xFFFFFFFF);
$t170 = (($t169 & 1) === 0);
if ($t170) { break 1; }
$l59 = 1;
$t171 = ($l64 < 1);
if ($t171) { break 9; }
F64::run(($l45 + 360) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI64($l45 + 34976, 0);
__storeI64($l45 + 34968, 400);
__storeI32($l45 + 34964, 0);
__storeI32($l45 + 34960, 1074362);
do {
$t172 = F383::run(($l45 + 34960) & 0xFFFFFFFF, ($l45 + 360) & 0xFFFFFFFF);
$t173 = (($t172 & 1) === 0);
if ($t173) { break 1; }
$l59 = 1;
$t174 = ($l64 < 1);
if ($t174) { break 9; }
F64::run(($l45 + 360) & 0xFFFFFFFF);
break 9;
} while (false);
do {
do {
do {
do {
$t175 = F483::run($l0, $l3, 1248336);
$t176 = (($t175 & 1) === 0);
if ($t176) { break 1; }
$l59 = 0;
$l72 = (int)(($l64 < -6917529027641081856));
$l71 = __add64((($l72) ? (((($l64 >> 56) & 255)) & 31) : $l71), -5);
$t177 = ((1 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t177) { break 4; }
$l61 = ($l72) ? (($l45 + 360) & 0xFFFFFFFF) : $l61;
$t178 = ($l71 & 0xFFFFFFFF);
if ($t178 === 0) { break 2; } elseif ($t178 === 1) { break 3; } else { break 2; }
} while (false);
$t179 = ($l64 < 1);
if ($t179) { break 5; }
F64::run(($l45 + 360) & 0xFFFFFFFF);
break 5;
} while (false);
$t180 = F21::run($l61, 1056482, 5);
$t181 = $t180;
if ($t181) { break 2; }
$l59 = 1;
$t182 = ($l64 < 1);
if ($t182) { break 10; }
F64::run(($l45 + 360) & 0xFFFFFFFF);
break 10;
} while (false);
$t183 = F21::run($l61, 1051721, 6);
$l59 = (int)(($t183 === 0));
} while (false);
do {
$t184 = ($l64 < 1);
if ($t184) { break 1; }
F64::run(($l45 + 360) & 0xFFFFFFFF);
} while (false);
$t185 = ($l59 === 0);
if ($t185) { break 2; }
break 7;
} while (false);
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = !(($l64 ^ \PHP_INT_MIN) < ($t186 ^ \PHP_INT_MIN));
if ($t187) { break 1; }
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t189 = __loadI328U((($t188 + $l61) & 0xFFFFFFFF));
$t190 = $t189;
if ($t190) { break 6; }
} while (false);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 12) & 0xFFFFFFFF;
$l63 = (\is_int($v64 = $l63 + 1) ? $v64 : __add64($l63, 1));
continue 1;
}
} while (false);
F52::run(505682281, 419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 230) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t192 = ($l9 === $t191);
if ($t192) { break 1; }
$l59 = 1;
$t193 = F980::run($l0, $l3);
$t194 = $t193 & 1;
if ($t194) { break 2; }
do {
do {
do {
do {
if (($addr = $l1 + 236) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t195 = \ord($__bloodpdfEngineM[$addr]);
$t196 = ($t195 !== 1);
if ($t196) { break 1; }
if (($addr = $l0 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t197;
$t198 = !(($l9 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN));
if ($t198) { break 2; }
if (($addr = $l0 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l73 = $t199;
do {
if (($addr = $l1 + 232) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l74 = (int)(($l9 === $t200));
$t201 = $l74;
if ($t201) { break 1; }
if (($addr = $l1 + 234) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t203 = ($l9 === $t202);
if ($t203) { break 1; }
$l49 = ($l73 + ((($l9 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l49 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t204;
if (($addr = $l49 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = (int)(($l60 < -6917529027641081856));
$l60 = __add64((($l61) ? (((($l60 >> 56) & 255)) & 31) : $t205), -2);
$t206 = ((3 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t206) { break 2; }
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($l61) ? $l49 : $t207;
do {
do {
$t208 = ($l60 & 0xFFFFFFFF);
if ($t208 === 0) { break 1; } elseif ($t208 === 1) { break 4; } elseif ($t208 === 2) { break 4; } elseif ($t208 === 3) { break 2; } else { break 1; }
} while (false);
$t209 = __loadI6416U($l49);
$t210 = ($t209 === 29300);
if ($t210) { break 2; }
break 3;
} while (false);
$t211 = __loadI6432U((($l49 + 1) & 0xFFFFFFFF));
$t212 = __loadI6432U($l49);
$l60 = ($t211 << (32 & 63)) | $t212;
$t213 = ($l60 === 7233173975518767220);
if ($t213) { break 1; }
$t214 = ($l60 === 8747238844642845300);
if ($t214) { break 1; }
$t215 = ($l60 !== 8390047116561442420);
if ($t215) { break 2; }
} while (false);
$l62 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l61 = $l8;
$t216 = ($l61 === 4294967295);
if ($t216) { break 2; }
$t217 = ($l62 > 3);
if ($t217) { break 2; }
$t218 = !(($l61 ^ \PHP_INT_MIN) < ($l47 ^ \PHP_INT_MIN));
if ($t218) { break 4; }
$l49 = ($l52 + ((($l61 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l49 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t219 = \ord($__bloodpdfEngineM[$addr]);
$t220 = ($t219 !== 1);
if ($t220) { break 2; }
if (($addr = $l49 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l59 = $t221;
$t222 = !(($l59 ^ \PHP_INT_MIN) < ($l64 ^ \PHP_INT_MIN));
if ($t222) { break 5; }
if (($addr = $l49 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l75 = $t223;
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t224;
$l49 = ($l73 + ((($l59 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t226;
$l59 = (int)(($l60 < -6917529027641081856));
$l72 = ($l59) ? $l49 : $t225;
if (($addr = $l49 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = ($l59) ? (((($l60 >> 56) & 255)) & 31) : $t227;
do {
do {
do {
do {
do {
$t228 = $l74;
if ($t228) { break 1; }
if (($addr = $l1 + 234) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t230 = ($l9 !== $t229);
if ($t230) { break 2; }
} while (false);
$l63 = (\is_int($v64 = $l60 + -2) ? $v64 : __add64($l60, -2));
$t231 = ((3 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t231) { break 3; }
do {
do {
do {
$t232 = ($l63 & 0xFFFFFFFF);
if ($t232 === 0) { break 1; } elseif ($t232 === 1) { break 6; } elseif ($t232 === 2) { break 6; } elseif ($t232 === 3) { break 2; } else { break 1; }
} while (false);
$t233 = __loadI6416U($l72);
$t234 = ($t233 === 29300);
if ($t234) { break 2; }
break 5;
} while (false);
$t235 = __loadI6432U((($l72 + 1) & 0xFFFFFFFF));
$t236 = __loadI6432U($l72);
$l63 = ($t235 << (32 & 63)) | $t236;
$t237 = ($l63 === 7233173975518767220);
if ($t237) { break 1; }
$t238 = ($l63 === 8747238844642845300);
if ($t238) { break 1; }
$t239 = ($l63 !== 8390047116561442420);
if ($t239) { break 3; }
} while (false);
$t240 = ($l75 === 0);
if ($t240) { break 1; }
$l59 = 1;
$t241 = F672::run($l0, $l61, 1230152);
$t242 = $t241 & 1;
if ($t242) { break 11; }
} while (false);
$t243 = ($l60 !== 5);
if ($t243) { break 2; }
} while (false);
$t244 = F21::run($l72, 1058726, 5);
$t245 = ($t244 === 0);
if ($t245) { break 2; }
} while (false);
$l62 = ($l62 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t246 = ($l75 === 0);
if ($t246) { break 1; }
$l59 = 1;
$t247 = F672::run($l0, $l61, 1229576);
$t248 = $t247 & 1;
if ($t248) { break 6; }
$l59 = 1;
$t249 = F672::run($l0, $l61, 1241056);
$t250 = $t249 & 1;
if ($t250) { break 6; }
$l59 = 1;
$t251 = F672::run($l0, $l61, 1229456);
$t252 = $t251 & 1;
if ($t252) { break 6; }
} while (false);
$l59 = 0;
break 5;
} while (false);
F48::run(414118551, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(414118551, 180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(414118551, 195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l59 = 1;
} while (false);
$l64 = (\is_int($v64 = $l67 - $l66) ? $v64 : __sub64($l67, $l66));
$l75 = ($l4 + (($l66 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l72 = 0;
$l9 = 0;
do {
$t253 = ($l7 !== 0);
if ($t253) { break 1; }
__storeI64($l45 + 240, -5764607523034234880);
__storeI64($l45 + 232, $l64);
$l72 = 0;
__storeI32($l45 + 228, 0);
__storeI32($l45 + 224, $l75);
do {
$t254 = F341::run(($l45 + 224) & 0xFFFFFFFF, 1240648);
$t255 = ($l59 | $t254) & 1;
if ($t255) { break 1; }
if (($addr = $l29 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t257 = ($t256 !== 0);
if ($t257) { break 1; }
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t259 = ($t258 !== 0);
if ($t259) { break 1; }
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t261 = ($t260 !== 0);
if ($t261) { break 1; }
$l9 = 0;
if (($addr = $l32 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t263 = ($t262 !== 0);
if ($t263) { break 2; }
$l72 = 0;
$l9 = 0;
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t265 = (($l70 | ($l55 & 1)) | ((int)(($t264 !== 0)))) | $l51;
if ($t265) { break 2; }
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t266;
$l60 = $l7 ^ (__mul64(((__mul64(($l56 ^ -3750763034362895579), 1099511628211)) ^ $l5), 1099511628211));
$l63 = $l7;
if (($addr = $l28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l70 = (($l7 === 0)) ? 1298688 : $t267;
$l49 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = (\is_int($v64 = $l60 * 1099511628211) ? $v64 : __mul64($l60, 1099511628211));
do {
$t268 = ($l63 !== 0);
if ($t268) { break 1; }
$l63 = $l67;
$l49 = $l75;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t269 = ($l66 === $l63);
if ($t269) { break 2; }
$l63 = (\is_int($v64 = $l63 + -1) ? $v64 : __add64($l63, -1));
$t270 = __loadI648U($l49);
$l60 = __mul64(($l60 ^ $t270), 1099511628211);
$l49 = ($l49 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l72 = ((((($l60 >> 32) & 4294967295)) ^ $l60) & 0xFFFFFFFF);
F545::run(($l45 + 136) & 0xFFFFFFFF, $l24, $l72);
if (($addr = $l45 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t271;
$l49 = ((($l60 & 255) === 0)) ? 4294967295 : ((((($l60 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l63 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l73 = ($l64 & 0xFFFFFFFF);
if (($addr = $l25 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t272;
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t273;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t274 = ($l49 !== 4294967295);
if ($t274) { break 1; }
$l9 = 1;
break 6;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t275 = ($l49 >= $l9);
if ($t275) { break 1; }
$l1 = ($l52 + (($l49 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t277 = ($t276 !== $l56);
if ($t277) { break 8; }
if (($addr = $l1 + 52) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t279 = ($t278 !== $l5);
if ($t279) { break 8; }
$t280 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l60 = $t280;
$t281 = ($l60 !== $l7);
if ($t281) { break 8; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t282 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = (($l60 === 0)) ? 1298688 : $t282;
$l60 = $l63;
$l61 = $l70;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$t283 = ($l60 === 0);
if ($t283) { break 2; }
if (($addr = $l61) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l62 = $t284;
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t285;
$l49 = ($l49 + 4) & 0xFFFFFFFF;
$l61 = ($l61 + 4) & 0xFFFFFFFF;
$t286 = ($l8 === $l62);
if ($t286) { continue 1; }
break 10;
}
} while (false);
$t287 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l60 = $t287;
$t288 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$l49 = (int)(($l60 < -6917529027641081856));
$t289 = ((($l49) ? (((($l60 >> 56) & 255)) & 31) : $t288) !== $l64);
if ($t289) { break 8; }
do {
$t290 = ($l67 === $l66);
if ($t290) { break 1; }
$l61 = ($l1 + 24) & 0xFFFFFFFF;
if (($addr = $l61) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t292 = F21::run(($l49) ? $l61 : $t291, $l75, $l73);
$t293 = $t292;
if ($t293) { break 9; }
} while (false);
$t294 = !(($l48 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t294) { break 2; }
$t295 = __loadI32((($l1 + 56) & 0xFFFFFFFF));
$l2 = $t295;
do {
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t297 = ($t296 !== 0);
if ($t297) { break 1; }
__storeI64($l45 + 376, 0);
__storeI64($l45 + 368, $l46);
__storeI32($l45 + 364, 0);
__storeI32($l45 + 360, $l50);
F527::run(($l45 + 360) & 0xFFFFFFFF, $l46, $l46, 1011364563);
if (($addr = $l45 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t298;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t299;
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t300);
__storeI64($l15 + 8, $l60);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l50);
} while (false);
__storeI32((($l50 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
$l62 = 0;
if (($addr = $l45 + 34958) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t301 = \ord($__bloodpdfEngineM[$addr]);
$t302 = ($t301 !== 1);
if ($t302) { break 14; }
if (($addr = $l45 + 34944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t303;
if (($addr = $l45 + 34936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t304;
$t305 = (($l60 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t305) { break 3; }
$t306 = (($l65 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t306) { break 3; }
do {
$t307 = ($l63 === $l65);
if ($t307) { break 1; }
$t308 = __loadI328S((($l4 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t309 = (($t308 >= 0x80000000 ? $t308 - 0x100000000 : $t308) <= __s32(4294967231));
if ($t309) { break 5; }
} while (false);
do {
$t310 = ($l60 === $l65);
if ($t310) { break 1; }
$t311 = __loadI328S((($l4 + (($l60 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t312 = (($t311 >= 0x80000000 ? $t311 - 0x100000000 : $t311) <= __s32(4294967231));
if ($t312) { break 6; }
} while (false);
F642::run(($l45 + 112) & 0xFFFFFFFF, ($l4 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l60 - $l63) ? $v64 : __sub64($l60, $l63)), 1011364563);
if (($addr = $l45 + 34928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t313;
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l66 = $t314;
$t315 = !(($l60 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN));
if ($t315) { break 6; }
$t316 = __loadI32((($l1 + 56) & 0xFFFFFFFF));
$l49 = $t316;
if (($addr = $l45 + 34959) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t317 = \ord($__bloodpdfEngineM[$addr]);
$l61 = $t317;
if (($addr = $l45 + 34956) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l36 = $t318;
if (($addr = $l45 + 34952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t319 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t319;
if (($addr = $l45 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t320;
if (($addr = $l45 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t321;
if (($addr = $l45 + 116) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t322;
if (($addr = $l45 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t323;
do {
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t324;
$l39 = ($l60 & 0xFFFFFFFF);
$t325 = __loadI32((($l38 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t325;
$t326 = ($l2 !== 4294967295);
if ($t326) { break 1; }
if (($addr = $l27 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t327;
$t328 = F74::run($l27, 48, 1011364563);
$l2 = $t328;
__storeI328($l2 + 44, $l61);
__storeI3216($l2 + 42, $l36);
__storeI3216($l2 + 40, $l54);
__storeI32($l2 + 36, $l49);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l0);
__storeI32($l2 + 24, $l56);
__storeI64($l2 + 16, $l63);
__storeI64($l2 + 8, $l64);
__storeI32($l2 + 4, $l8);
__storeI32($l2, $l37);
do {
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t330 = (((int)(($t329 === 0))) === 0);
if ($t330) { break 1; }
__storeI64($l45 + 376, 0);
__storeI64($l45 + 368, $l66);
__storeI32($l45 + 364, 0);
__storeI32($l45 + 360, $l38);
F527::run(($l45 + 360) & 0xFFFFFFFF, $l66, $l66, 1011364563);
if (($addr = $l45 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t331;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t332;
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t333);
__storeI64($l26 + 8, $l60);
__storeI32($l26 + 4, 0);
__storeI32($l26, $l38);
} while (false);
__storeI32((($l38 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l40);
break 15;
} while (false);
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t334;
$t335 = !(($l2 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t335) { break 7; }
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t336;
do {
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t338 = ($t337 !== 0);
if ($t338) { break 1; }
__storeI64($l45 + 376, 0);
__storeI64($l45 + 368, $l60);
__storeI32($l45 + 364, 0);
__storeI32($l45 + 360, $l38);
F981::run(($l45 + 360) & 0xFFFFFFFF, $l60, $l60);
if (($addr = $l45 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t339;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t340;
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 16, $t341);
__storeI64($l27 + 8, $l60);
__storeI32($l27 + 4, 0);
__storeI32($l27, $l38);
} while (false);
$l2 = ($l38 + ((($l2 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F64::run($l2);
__storeI328($l2 + 44, $l61);
__storeI3216($l2 + 42, $l36);
__storeI3216($l2 + 40, $l54);
__storeI32($l2 + 36, $l49);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l0);
__storeI32($l2 + 24, $l56);
__storeI64($l2 + 16, $l63);
__storeI64($l2 + 8, $l64);
__storeI32($l2 + 4, $l8);
__storeI32($l2, $l37);
break 14;
} while (false);
F48::run(505682281, 519);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 545);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 557);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 557);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 557);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 583);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 591);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t342 = __loadI32((($l1 + 60) & 0xFFFFFFFF));
$l49 = $t342;
continue 1;
}
} while (false);
$l63 = (\is_int($v64 = $l63 + -1) ? $v64 : __add64($l63, -1));
$t343 = __loadI6432U($l49);
$l60 = $l60 ^ $t343;
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
} while (false);
F982::run($l36);
F982::run($l37);
F982::run($l38);
F982::run($l39);
F982::run($l40);
F982::run($l41);
F982::run($l42);
F982::run($l43);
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
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t345 = !(($l56 ^ \PHP_INT_MIN) < ($t344 ^ \PHP_INT_MIN));
if ($t345) { break 1; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l45 + 31744) & 0xFFFFFFFF, ($t346 + ((($l56 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l45 + 31744) & 0xFFFFFFFF);
F983::run(($l45 + 28616) & 0xFFFFFFFF, ($l45 + 31744) & 0xFFFFFFFF);
do {
$t347 = ($l59 === 0);
if ($t347) { break 1; }
F984::run($l0, $l3, ($l45 + 28616) & 0xFFFFFFFF, $l36);
} while (false);
if (($addr = $l28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t348;
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t349;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t350 = ($l60 === 0);
if ($t350) { break 2; }
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t352;
$t353 = !(($l61 ^ \PHP_INT_MIN) < ($t351 ^ \PHP_INT_MIN));
if ($t353) { break 4; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F985::run($l36, ($t354 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l29) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t355;
if (($addr = $l29 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t356;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t357 = ($l60 === 0);
if ($t357) { break 2; }
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t359;
$t360 = !(($l61 ^ \PHP_INT_MIN) < ($t358 ^ \PHP_INT_MIN));
if ($t360) { break 5; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F985::run($l37, ($t361 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l30) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t362;
if (($addr = $l30 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t363;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t364 = ($l60 === 0);
if ($t364) { break 2; }
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t366;
$t367 = !(($l61 ^ \PHP_INT_MIN) < ($t365 ^ \PHP_INT_MIN));
if ($t367) { break 6; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F985::run($l38, ($t368 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l31) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t369;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t370;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t371 = ($l60 === 0);
if ($t371) { break 2; }
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t373;
$t374 = !(($l61 ^ \PHP_INT_MIN) < ($t372 ^ \PHP_INT_MIN));
if ($t374) { break 7; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F985::run($l39, ($t375 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t376;
if (($addr = $l32 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t377;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t378 = ($l60 === 0);
if ($t378) { break 2; }
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t380;
$t381 = !(($l61 ^ \PHP_INT_MIN) < ($t379 ^ \PHP_INT_MIN));
if ($t381) { break 8; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F985::run($l40, ($t382 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l33) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t383;
if (($addr = $l33 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t384;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t385 = ($l60 === 0);
if ($t385) { break 2; }
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t387;
$t388 = !(($l61 ^ \PHP_INT_MIN) < ($t386 ^ \PHP_INT_MIN));
if ($t388) { break 9; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F985::run($l41, ($t389 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t390 = ($l6 !== 1);
if ($t390) { break 1; }
$t391 = !(($l69 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t391) { break 1; }
$t392 = (($l65 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t392) { break 9; }
$l49 = ($l4 + (($l69 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t393 = __loadI328S($l49);
$t394 = (($t393 >= 0x80000000 ? $t393 - 0x100000000 : $t393) <= __s32(4294967231));
if ($t394) { break 10; }
do {
$t395 = ($l68 === $l65);
if ($t395) { break 1; }
$t396 = __loadI328S((($l4 + (($l68 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t397 = (($t396 >= 0x80000000 ? $t396 - 0x100000000 : $t396) <= __s32(4294967231));
if ($t397) { break 12; }
} while (false);
__storeI64($l45 + 216, -5764607523034234880);
__storeI32($l45 + 204, 0);
__storeI32($l45 + 200, $l49);
__storeI64($l45 + 208, (\is_int($v64 = $l68 - $l69) ? $v64 : __sub64($l68, $l69)));
F702::run(($l45 + 28592) & 0xFFFFFFFF, ($l45 + 200) & 0xFFFFFFFF);
$l61 = ($l45 + 28560) & 0xFFFFFFFF;
if (($addr = $l45 + 28600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l66 = $t398;
$l60 = $l66;
if (($addr = $l45 + 28592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t399;
$l62 = $l29;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t400 = ($l60 === 0);
if ($t400) { break 2; }
__copy($__bloodpdfEngineM, ($l45 + 28536) & 0xFFFFFFFF, $l62, 56);
F986::run(($l45 + 28536) & 0xFFFFFFFF);
if (($addr = $l45 + 28584) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t401 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t401;
$t402 = F280::run($l36, 80, 1011364563);
$l49 = $t402;
__storeI328($l49 + 72, ($l1) ? 5 : 3);
if (($addr = $l45 + 28552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 16, $t403);
if (($addr = $l45 + 28544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49 + 8, $t404);
if (($addr = $l45 + 28536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l49, $t405);
if (($addr = $l61) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t406;
__storeI64($l61, 0);
__storeI64($l49 + 24, $l63);
if (($addr = $l61 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t407;
__storeI64($l61 + 8, 0);
__storeI64($l49 + 32, $l63);
if (($addr = $l61 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t408;
__storeI64($l61 + 16, 0);
__storeI64($l49 + 40, $l63);
__storeI64($l45 + 28536, 0);
__storeI64($l45 + 28544, 0);
__storeI64($l45 + 28552, 0);
__storeI32($l49 + 64, 0);
__storeI64($l49 + 56, 0);
__storeI64($l49 + 48, 0);
__storeI32($l49 + 68, $l8);
if (($addr = $l36 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 8, (\is_int($v64 = $t409 + 1) ? $v64 : __add64($t409, 1)));
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l62 = ($l62 + 56) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l45 + 28608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F251::run($l29, $l66, $t410);
} while (false);
__copy($__bloodpdfEngineM, ($l45 + 25408) & 0xFFFFFFFF, ($l45 + 28616) & 0xFFFFFFFF, 3128);
__storeI64($l45 + 25400, 0);
__storeI64($l45 + 25392, 0);
__storeI64($l45 + 25384, 0);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t411;
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l77 = $t412;
$t413 = F987::run(($l45 + 25408) & 0xFFFFFFFF, ($l45 + 31744) & 0xFFFFFFFF, $l36, $l0, $l3, $l23, $l76, $l77, $l12, $l13, $l58, $l57, ($l45 + 25384) & 0xFFFFFFFF, $l55, $l44);
$l62 = $t413;
do {
do {
if (($addr = $l45 + 25392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t415 = ($t414 === 0);
if ($t415) { break 1; }
F767::run($l14, $l3, ($l45 + 25384) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l45 + 25384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l45 + 25400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F323::run($t416, 0, $t417);
} while (false);
do {
$t418 = ($l51 === 0);
if ($t418) { break 1; }
do {
do {
if (($addr = $l45 + 28458) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t419 = \ord($__bloodpdfEngineM[$addr]);
$t420 = ($t419 !== 1);
if ($t420) { break 1; }
if (($addr = $l45 + 28216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l78 = $t421;
if (($addr = $l45 + 28224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $l78 * $t422;
break 2;
} while (false);
if (($addr = $l45 + 28216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l78 = $t423;
if (($addr = $l45 + 28224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l79 = $t424;
} while (false);
do {
$t425 = ($l79 != $l77);
if ($t425) { break 1; }
$t426 = ($l78 == $l76);
if ($t426) { break 2; }
} while (false);
__storeF64($l11, $l79);
__storeF64($l10, $l78);
F622::run($l24);
__fill($__bloodpdfEngineM, $l24, 0, 128);
if (($addr = $l25) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l25 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l25 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F988::run($t427, $t428, $t429);
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t430;
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t431;
$l49 = 0;
$l60 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t432 = ($l60 === 64);
if ($t432) { break 2; }
$t433 = !(($l60 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t433) { break 14; }
do {
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t435 = ($t434 !== 0);
if ($t435) { break 1; }
__storeI64($l45 + 376, 0);
__storeI64($l45 + 368, $l63);
__storeI32($l45 + 364, 0);
__storeI32($l45 + 360, $l61);
F527::run(($l45 + 360) & 0xFFFFFFFF, $l63, $l63, 1011364563);
if (($addr = $l45 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t436;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t437;
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t438);
__storeI64($l26 + 8, $l63);
__storeI32($l26 + 4, 0);
__storeI32($l26, $l61);
} while (false);
__storeI32((($l61 + $l49) & 0xFFFFFFFF), 4294967295);
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F169::run($l27);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l46 = $t439;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t440;
} while (false);
$t441 = F989::run(($l45 + 31744) & 0xFFFFFFFF, $l56, ($l45 + 25408) & 0xFFFFFFFF);
__storeI32($l45 + 28396, $t441);
__copy($__bloodpdfEngineM, ($l45 + 360) & 0xFFFFFFFF, ($l45 + 25408) & 0xFFFFFFFF, 3128);
$t442 = F139::run($l14, ($l45 + 360) & 0xFFFFFFFF);
$l36 = $t442;
$t443 = !(($l48 ^ \PHP_INT_MIN) < ($l46 ^ \PHP_INT_MIN));
if ($t443) { break 12; }
do {
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t445 = ($t444 !== 0);
if ($t445) { break 1; }
__storeI64($l45 + 376, 0);
__storeI64($l45 + 368, $l46);
__storeI32($l45 + 364, 0);
__storeI32($l45 + 360, $l50);
F527::run(($l45 + 360) & 0xFFFFFFFF, $l46, $l46, 1011364563);
if (($addr = $l45 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l50 = $t446;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t447;
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t448);
__storeI64($l15 + 8, $l60);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l50);
} while (false);
__storeI32((($l50 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l36);
do {
if (($addr = $l37 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t450 = ($t449 === 0);
if ($t450) { break 1; }
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t452 = !(($l36 ^ \PHP_INT_MIN) < ($t451 ^ \PHP_INT_MIN));
if ($t452) { break 14; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t453 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F983::run(($l45 + 22256) & 0xFFFFFFFF, $l49);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F990::run(($l45 + 22256) & 0xFFFFFFFF, $l49, $l37, $l0, $l3, $l23, $t454, $t455, $l12, $l13, $l58, $l57, $l44);
do {
if (($addr = $l45 + 25342) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t456 = \ord($__bloodpdfEngineM[$addr]);
$t457 = ($t456 !== 1);
if ($t457) { break 1; }
$t458 = F989::run($l49, $l36, ($l45 + 22256) & 0xFFFFFFFF);
__storeI32($l45 + 25244, $t458);
__copy($__bloodpdfEngineM, ($l45 + 360) & 0xFFFFFFFF, ($l45 + 22256) & 0xFFFFFFFF, 3128);
$t459 = F139::run($l14, ($l45 + 360) & 0xFFFFFFFF);
F291::run($l16, $l3, $t459);
break 2;
} while (false);
F865::run(($l45 + 22256) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l38 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t461 = ($t460 === 0);
if ($t461) { break 1; }
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t463 = !(($l36 ^ \PHP_INT_MIN) < ($t462 ^ \PHP_INT_MIN));
if ($t463) { break 15; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t464 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F983::run(($l45 + 19128) & 0xFFFFFFFF, $l49);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F990::run(($l45 + 19128) & 0xFFFFFFFF, $l49, $l38, $l0, $l3, $l23, $t465, $t466, $l12, $l13, $l58, $l57, $l44);
do {
if (($addr = $l45 + 22214) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t467 = \ord($__bloodpdfEngineM[$addr]);
$t468 = ($t467 !== 1);
if ($t468) { break 1; }
$t469 = F989::run($l49, $l36, ($l45 + 19128) & 0xFFFFFFFF);
__storeI32($l45 + 22116, $t469);
__copy($__bloodpdfEngineM, ($l45 + 360) & 0xFFFFFFFF, ($l45 + 19128) & 0xFFFFFFFF, 3128);
$t470 = F139::run($l14, ($l45 + 360) & 0xFFFFFFFF);
F291::run($l17, $l3, $t470);
break 2;
} while (false);
F865::run(($l45 + 19128) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l39 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t472 = ($t471 === 0);
if ($t472) { break 1; }
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t474 = !(($l36 ^ \PHP_INT_MIN) < ($t473 ^ \PHP_INT_MIN));
if ($t474) { break 16; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t475 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F983::run(($l45 + 16000) & 0xFFFFFFFF, $l49);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F990::run(($l45 + 16000) & 0xFFFFFFFF, $l49, $l39, $l0, $l3, $l23, $t476, $t477, $l12, $l13, $l58, $l57, $l44);
__copy($__bloodpdfEngineM, ($l45 + 360) & 0xFFFFFFFF, ($l45 + 16000) & 0xFFFFFFFF, 3128);
$t478 = F139::run($l14, ($l45 + 360) & 0xFFFFFFFF);
F291::run($l18, $l3, $t478);
} while (false);
do {
if (($addr = $l40 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t480 = ($t479 === 0);
if ($t480) { break 1; }
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t482 = !(($l36 ^ \PHP_INT_MIN) < ($t481 ^ \PHP_INT_MIN));
if ($t482) { break 17; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t483 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F983::run(($l45 + 12872) & 0xFFFFFFFF, $l49);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F990::run(($l45 + 12872) & 0xFFFFFFFF, $l49, $l40, $l0, $l3, $l23, $t484, $t485, $l12, $l13, $l58, $l57, $l44);
$t486 = F989::run($l49, $l36, ($l45 + 12872) & 0xFFFFFFFF);
__storeI32($l45 + 15860, $t486);
__copy($__bloodpdfEngineM, ($l45 + 360) & 0xFFFFFFFF, ($l45 + 12872) & 0xFFFFFFFF, 3128);
$t487 = F139::run($l14, ($l45 + 360) & 0xFFFFFFFF);
F291::run($l19, $l3, $t487);
} while (false);
do {
if (($addr = $l41 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t489 = ($t488 === 0);
if ($t489) { break 1; }
F545::run(($l45 + 96) & 0xFFFFFFFF, $l19, $l3);
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l45 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t491;
$l49 = ((($l60 & 255) === 0)) ? $l36 : ((((($l60 >> 32) & 4294967295)) & 0xFFFFFFFF));
$t492 = !(($l49 ^ \PHP_INT_MIN) < ($t490 ^ \PHP_INT_MIN));
if ($t492) { break 18; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t493 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = ($t493 + ((($l49 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F983::run(($l45 + 9744) & 0xFFFFFFFF, $l61);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F990::run(($l45 + 9744) & 0xFFFFFFFF, $l61, $l41, $l0, $l3, $l23, $t494, $t495, $l12, $l13, $l58, $l57, $l44);
$l8 = 4294967295;
do {
if (($addr = $l45 + 12831) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t496 = \ord($__bloodpdfEngineM[$addr]);
$t497 = $t496;
if ($t497) { break 1; }
$t498 = F989::run($l61, $l49, ($l45 + 9744) & 0xFFFFFFFF);
$l8 = $t498;
} while (false);
__storeI32($l45 + 12732, $l8);
__copy($__bloodpdfEngineM, ($l45 + 360) & 0xFFFFFFFF, ($l45 + 9744) & 0xFFFFFFFF, 3128);
$t499 = F139::run($l14, ($l45 + 360) & 0xFFFFFFFF);
F291::run($l20, $l3, $t499);
} while (false);
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $l36;
$t501 = !(($l63 ^ \PHP_INT_MIN) < ($t500 ^ \PHP_INT_MIN));
if ($t501) { break 18; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t503 = __loadI328U((((($t502 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3115) & 0xFFFFFFFF));
$t504 = ($t503 !== 1);
if ($t504) { break 19; }
if (($addr = $l34) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t505;
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t506;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t507 = ($l60 === 0);
if ($t507) { break 2; }
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t509 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t509;
$t510 = !(($l61 ^ \PHP_INT_MIN) < ($t508 ^ \PHP_INT_MIN));
if ($t510) { break 22; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F985::run($l42, ($t511 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F983::run(($l45 + 6616) & 0xFFFFFFFF, ($l45 + 31744) & 0xFFFFFFFF);
F75::run(($l45 + 80) & 0xFFFFFFFF, 0, 0, 0, 112, 1011364563);
if (($addr = $l45 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t512;
if (($addr = $l45 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t513;
__storeI328($l49 + 32, 4);
__storeI64($l49 + 24, 0);
__storeI64($l49 + 16, 8);
__storeI32($l49 + 12, 0);
__storeI32($l49 + 8, 1057682);
__storeI328($l49, 5);
if (($addr = $l45 + 8760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l45 + 8768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l45 + 8776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F876::run($t514, $t515, $t516);
__storeI328($l45 + 9702, 1);
__storeI64($l45 + 8776, $l60);
__storeI64($l45 + 8768, 1);
__storeI32($l45 + 8764, 0);
__storeI32($l45 + 8760, $l49);
__storeI328($l45 + 9674, 7);
__storeI3216($l45 + 9666, 0);
__storeI64($l45 + 9432, 0);
if (($addr = $l45 + 34552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l45 + 9424, $t517 * (0.75));
do {
if (($addr = $l42 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t519 = ($t518 === 0);
if ($t519) { break 1; }
if (($addr = $l53) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t520;
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F990::run(($l45 + 6616) & 0xFFFFFFFF, ($l45 + 31744) & 0xFFFFFFFF, $l42, $l0, (($l49 === 4294967295)) ? $l3 : $l49, $l23, $t521, $t522, $l12, $l13, $l58, $l57, $l44);
} while (false);
F865::run(($l45 + 31744) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l45 + 360) & 0xFFFFFFFF, ($l45 + 6616) & 0xFFFFFFFF, 3128);
$t523 = F139::run($l14, ($l45 + 360) & 0xFFFFFFFF);
F291::run($l21, $l3, $t523);
if (($addr = $l35) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = $t524;
if (($addr = $l35 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t525;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t526 = ($l60 === 0);
if ($t526) { break 2; }
if (($addr = $l2 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l49) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l61 = $t528;
$t529 = !(($l61 ^ \PHP_INT_MIN) < ($t527 ^ \PHP_INT_MIN));
if ($t529) { break 23; }
if (($addr = $l2 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t530 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F985::run($l43, ($t530 + ((($l61 * 144) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l60 = (\is_int($v64 = $l60 + -1) ? $v64 : __add64($l60, -1));
$l49 = ($l49 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t532 = !(($l63 ^ \PHP_INT_MIN) < ($t531 ^ \PHP_INT_MIN));
if ($t532) { break 22; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l49 = ($t533 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F983::run(($l45 + 3488) & 0xFFFFFFFF, $l49);
F75::run(($l45 + 64) & 0xFFFFFFFF, 0, 1, 0, 112, 1011364563);
if (($addr = $l45 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t534;
if (($addr = $l45 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t535 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t535;
__storeI328($l2 + 32, 4);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 8);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 1057682);
__storeI328($l2, 5);
__storeI64((($l2 + 136) & 0xFFFFFFFF), 0);
__storeI64((($l2 + 128) & 0xFFFFFFFF), 2);
__storeI32((($l2 + 124) & 0xFFFFFFFF), 0);
__storeI32((($l2 + 120) & 0xFFFFFFFF), 1093905);
__storeI328((($l2 + 112) & 0xFFFFFFFF), 0);
if (($addr = $l45 + 5632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l45 + 5640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t537 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l45 + 5648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F876::run($t536, $t537, $t538);
__storeI328($l45 + 6574, 1);
__storeI64($l45 + 5648, $l60);
__storeI64($l45 + 5640, 2);
__storeI32($l45 + 5636, 0);
__storeI32($l45 + 5632, $l2);
do {
if (($addr = $l43 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t540 = ($t539 === 0);
if ($t540) { break 1; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F990::run(($l45 + 3488) & 0xFFFFFFFF, $l49, $l43, $l0, $l3, $l23, $t541, $t542, $l12, $l13, $l58, $l57, $l44);
} while (false);
__copy($__bloodpdfEngineM, ($l45 + 360) & 0xFFFFFFFF, ($l45 + 3488) & 0xFFFFFFFF, 3128);
$t543 = F139::run($l14, ($l45 + 360) & 0xFFFFFFFF);
F291::run($l22, $l3, $t543);
break 23;
} while (false);
F48::run(505682281, 651);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 673);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 686);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 699);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 725);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 738);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 755);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 755);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 755);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 859);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 881);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 891);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 946);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1001);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1040);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1096);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F865::run(($l45 + 31744) & 0xFFFFFFFF);
break 4;
} while (false);
F48::run(505682281, 1162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1258);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t544 = ($l9 === 0);
if ($t544) { break 1; }
do {
do {
do {
do {
do {
do {
if (($addr = $l14 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t546 = !(($l63 ^ \PHP_INT_MIN) < ($t545 ^ \PHP_INT_MIN));
if ($t546) { break 1; }
if (($addr = $l14 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t548 = __loadI328U((((($t547 + ((($l36 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3115) & 0xFFFFFFFF));
$t549 = $t548;
if ($t549) { break 7; }
F545::run(($l45 + 48) & 0xFFFFFFFF, $l24, $l72);
if (($addr = $l25 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t550 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t550;
if (($addr = $l45 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t551 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t551;
F642::run(($l45 + 24) & 0xFFFFFFFF, $l75, $l64, 1011364563);
if (($addr = $l45 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t552 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 336, $t552);
if (($addr = $l45 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t553 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 328, $t553);
if (($addr = $l45 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 320, $t554);
if (($addr = $l28) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 296, $t555);
if (($addr = $l28 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 304, $t556);
if (($addr = $l28 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l45 + 312, $t557);
F500::run(($l45 + 296) & 0xFFFFFFFF);
__storeI32($l45 + 356, ((($l60 & 255) === 0)) ? 4294967295 : ((((($l60 >> 32) & 4294967295)) & 0xFFFFFFFF)));
__storeI32($l45 + 352, $l36);
__storeI32($l45 + 348, $l5);
__storeI32($l45 + 344, $l56);
$t558 = F68::run($l25, 64, 1011364563);
__copy($__bloodpdfEngineM, $t558, ($l45 + 296) & 0xFFFFFFFF, 64);
F291::run($l24, $l72, $l2);
if (($addr = $l45 + 34958) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t559 = \ord($__bloodpdfEngineM[$addr]);
$t560 = ($t559 !== 1);
if ($t560) { break 7; }
if (($addr = $l45 + 34944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t561;
if (($addr = $l45 + 34936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t562;
$t563 = (($l60 ^ \PHP_INT_MIN) < ($l63 ^ \PHP_INT_MIN));
if ($t563) { break 2; }
$t564 = (($l65 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t564) { break 2; }
do {
$t565 = ($l63 === $l65);
if ($t565) { break 1; }
$t566 = __loadI328S((($l4 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t567 = (($t566 >= 0x80000000 ? $t566 - 0x100000000 : $t566) <= __s32(4294967231));
if ($t567) { break 4; }
} while (false);
do {
$t568 = ($l60 === $l65);
if ($t568) { break 1; }
$t569 = __loadI328S((($l4 + (($l60 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t570 = (($t569 >= 0x80000000 ? $t569 - 0x100000000 : $t569) <= __s32(4294967231));
if ($t570) { break 5; }
} while (false);
F642::run($l45, ($l4 + (($l63 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l60 - $l63) ? $v64 : __sub64($l60, $l63)), 1011364563);
if (($addr = $l45 + 34928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t571;
if (($addr = $l26 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l66 = $t572;
$t573 = !(($l60 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN));
if ($t573) { break 5; }
if (($addr = $l45 + 34959) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t574 = \ord($__bloodpdfEngineM[$addr]);
$l49 = $t574;
if (($addr = $l45 + 34956) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l61 = $t575;
if (($addr = $l45 + 34952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t576;
if (($addr = $l45 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t577;
if (($addr = $l45 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t578;
if (($addr = $l45 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t579;
if (($addr = $l45) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t580 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t580;
do {
if (($addr = $l26) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t581;
$l39 = ($l60 & 0xFFFFFFFF);
$t582 = __loadI32((($l38 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t582;
$t583 = ($l2 !== 4294967295);
if ($t583) { break 1; }
if (($addr = $l27 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t584 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t584;
$t585 = F74::run($l27, 48, 1011364563);
$l2 = $t585;
__storeI328($l2 + 44, $l49);
__storeI3216($l2 + 42, $l61);
__storeI3216($l2 + 40, $l54);
__storeI32($l2 + 36, $l36);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l0);
__storeI32($l2 + 24, $l56);
__storeI64($l2 + 16, $l63);
__storeI64($l2 + 8, $l64);
__storeI32($l2 + 4, $l8);
__storeI32($l2, $l37);
do {
if (($addr = $l26 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t587 = (((int)(($t586 === 0))) === 0);
if ($t587) { break 1; }
__storeI64($l45 + 376, 0);
__storeI64($l45 + 368, $l66);
__storeI32($l45 + 364, 0);
__storeI32($l45 + 360, $l38);
F527::run(($l45 + 360) & 0xFFFFFFFF, $l66, $l66, 1011364563);
if (($addr = $l45 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t588 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t588;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t589;
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l26 + 16, $t590);
__storeI64($l26 + 8, $l60);
__storeI32($l26 + 4, 0);
__storeI32($l26, $l38);
} while (false);
__storeI32((($l38 + (($l39 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l40);
break 8;
} while (false);
if (($addr = $l27 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t591;
$t592 = !(($l2 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t592) { break 6; }
if (($addr = $l27) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t593;
do {
if (($addr = $l27 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t595 = ($t594 !== 0);
if ($t595) { break 1; }
__storeI64($l45 + 376, 0);
__storeI64($l45 + 368, $l60);
__storeI32($l45 + 364, 0);
__storeI32($l45 + 360, $l38);
F981::run(($l45 + 360) & 0xFFFFFFFF, $l60, $l60);
if (($addr = $l45 + 360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t596;
if (($addr = $l45 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t597;
if (($addr = $l45 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l27 + 16, $t598);
__storeI64($l27 + 8, $l60);
__storeI32($l27 + 4, 0);
__storeI32($l27, $l38);
} while (false);
$l2 = ($l38 + ((($l2 * 48) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F64::run($l2);
__storeI328($l2 + 44, $l49);
__storeI3216($l2 + 42, $l61);
__storeI3216($l2 + 40, $l54);
__storeI32($l2 + 36, $l36);
__storeI32($l2 + 32, $l5);
__storeI32($l2 + 28, $l0);
__storeI32($l2 + 24, $l56);
__storeI64($l2 + 16, $l63);
__storeI64($l2 + 8, $l64);
__storeI32($l2 + 4, $l8);
__storeI32($l2, $l37);
break 7;
} while (false);
F48::run(505682281, 1324);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 1360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(505682281, 1360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1383);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(505682281, 1391);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l45 + 35008) & 0xFFFFFFFF;
return $l62;
}
}
