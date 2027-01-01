<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F946 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l71 = 0.0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0.0;
$l75 = 0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0;
$l79 = 0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l84 = 0.0;
$l85 = 0;
$l86 = 0.0;
$l87 = 0.0;
$l19 = ($__bloodpdfEngineG0 - 4016) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
$l20 = 0;
$l21 = 0;
do {
$l22 = $l9 & 1;
$t0 = $l22;
if ($t0) { break 1; }
$l20 = 0;
$l21 = 0;
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t1;
$t2 = ($l23 === 0);
if ($t2) { break 1; }
$l20 = ((($l23 ^ \PHP_INT_MIN) < (2048 ^ \PHP_INT_MIN))) ? $l23 : 2048;
$t3 = F292::run($l20, 24, 1856675299);
$l21 = ($t3 & 0xFFFFFFFF);
$l24 = $l21;
$l23 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI32($l24, 4294967295);
__storeI64((($l24 + 8) & 0xFFFFFFFF), 0);
__storeI64((($l24 + 16) & 0xFFFFFFFF), 0);
$l24 = ($l24 + 24) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$t4 = (((int)(($l23 === 0))) === 0);
if ($t4) { continue 1; }
break;
}
} while (false);
__storeI64($l19 + 664, 0);
__storeI64($l19 + 656, 0);
__storeI64($l19 + 648, 0);
$l25 = ($l2 + 8) & 0xFFFFFFFF;
$l26 = ($l0 + 1472) & 0xFFFFFFFF;
$l27 = ($l13 + 1) & 0xFFFFFFFF;
$l28 = (int)(($l27 === 0));
$l29 = ((($l19 + 608) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t5;
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l31 = $t6;
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t7;
$l33 = ((($l19 + 536) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l34 = $t8;
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l35 = $t9;
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t10;
$l37 = ($l0 + 3376) & 0xFFFFFFFF;
$l38 = ($l0 + 576) & 0xFFFFFFFF;
$l39 = ($l0 + 704) & 0xFFFFFFFF;
$l40 = 0;
$l41 = 0;
$l42 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l25 + (__mul32((($l40 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = $l18;
$t11 = ($l3 === $l40);
if ($t11) { break 2; }
$l18 = ($l24 + 40) & 0xFFFFFFFF;
$l40 = (\is_int($v64 = $l40 + 1) ? $v64 : __add64($l40, 1));
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = $t12;
$t13 = ($l43 === 0);
if ($t13) { continue 1; }
break;
}
do {
$t14 = ((($l9 & $l42) & 1) === 0);
if ($t14) { break 1; }
$t15 = (((int)(($l20 === 0))) === 0);
if ($t15) { break 4; }
break 5;
} while (false);
do {
do {
$l44 = (int)(($l36 === 0));
$t16 = ($l44 === 0);
if ($t16) { break 1; }
$l45 = 0;
$l46 = 0;
break 2;
} while (false);
$t17 = F267::run($l36, 4, 1856675299);
$l45 = ($t17 & 0xFFFFFFFF);
$t18 = F267::run($l36, 8, 1856675299);
$l46 = ($t18 & 0xFFFFFFFF);
} while (false);
$l47 = ($l22) ? 1 : $l43;
$l42 = $l9 | $l42;
$t19 = __loadI32((($l24 + 4294967288) & 0xFFFFFFFF));
$l48 = $t19;
$l23 = 0;
$l49 = $l43;
$l50 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t20 = ($l23 === $l47);
if ($t20) { break 1; }
do {
do {
$t21 = ($l43 === $l23);
if ($t21) { break 1; }
do {
$l51 = (\is_int($v64 = $l41 + $l23) ? $v64 : __add64($l41, $l23));
$t22 = (($l51 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t22) { break 1; }
$l52 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l53 = (\is_int($v64 = $l43 - $l23) ? $v64 : __sub64($l43, $l23));
$l54 = ($l48 + (((($l23 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l54 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t23;
$l56 = 0;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l56;
$t24 = ($l23 === $l55);
if ($t24) { break 13; }
$l56 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
if (($addr = $l54) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = ($t25 + (__mul32((($l23 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
if (($addr = $l24 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t26;
$l23 = $l2;
$t27 = !(($l23 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t27) { continue 1; }
if (($addr = $l24 + 25) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t28;
if (($addr = $l24 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t29;
if (($addr = $l24 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = $t30;
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t31;
if (($addr = $l24 + 22) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l60 = $t32;
$l61 = $l60 & 65535;
$l62 = ((($l53 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l53 : $l61;
do {
if (($addr = $l24 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l63 = $t33;
$t34 = (($l63 & 65535) === 1);
if ($t34) { break 1; }
if (($addr = $l24 + 26) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l64 = $t35;
if (($addr = $l24 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$l65 = $t36;
if (($addr = $l24 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l66 = $t37;
$t38 = F74::run(($l19 + 648) & 0xFFFFFFFF, 48, 1856675299);
$l24 = $t38;
__storeI64($l24 + 40, $l62);
__storeI64($l24 + 32, $l51);
__storeI3216($l24 + 26, $l64);
__storeI328($l24 + 25, $l57);
__storeI328($l24 + 24, $l65);
__storeI3216($l24 + 22, $l60);
__storeI3216($l24 + 20, $l63);
__storeI32($l24 + 16, $l58);
__storeI32($l24 + 12, $l59);
__storeI32($l24 + 8, $l66);
__storeI32($l24 + 4, $l2);
__storeI32($l24, $l18);
continue 2;
} while (false);
do {
do {
do {
$t39 = (($l57 & 1) === 0);
if ($t39) { break 1; }
$t40 = $l22;
if ($t40) { continue 4; }
$t41 = ($l58 === 0);
if ($t41) { break 2; }
do {
do {
$l67 = $l59;
$t42 = !(($l67 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t42) { break 1; }
$l68 = (\is_int($v64 = $l58 + $l67) ? $v64 : __add64($l58, $l67));
$l69 = ((($l68 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l68 : $l5;
$l70 = ((($l67 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : $l67;
$l71 = 0.0;
$l72 = $l67;
$l73 = 0.0;
$l74 = 0.0;
break 2;
} while (false);
__fill($__bloodpdfEngineM, ($l19 + 608) & 0xFFFFFFFF, 0, 40);
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l4 + (((($l72 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l68 = $l72;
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
$t43 = ($l70 === $l68);
if ($t43) { break 3; }
$l72 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
do {
do {
do {
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t44;
$t45 = (($l24 >= 0x80000000 ? $l24 - 0x100000000 : $l24) >= __s32(4294967295));
if ($t45) { break 1; }
$l57 = $l24 & 1073741823;
F938::run(($l19 + 200) & 0xFFFFFFFF, $l0, $l57, (int)((($l24 & 1073741824) === 0)));
if (($addr = $l19 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t46;
$t47 = (($l75 & 255) !== 1);
if ($t47) { break 2; }
do {
$l68 = (($l75 >> 32) & 4294967295);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t49 = (($l68 ^ \PHP_INT_MIN) < ($t48 ^ \PHP_INT_MIN));
if ($t49) { break 1; }
F48::run(49552460, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = ($t50 + (__mul32((($l68 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if (($addr = $l24 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l24 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t52;
F879::run(($l19 + 176) & 0xFFFFFFFF, $l0, $l24, (($l68 === 0)) ? 1298688 : $t51, $l68, $l57);
if (($addr = $l19 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 3960, $t53);
if (($addr = $l19 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 3952, $t54);
if (($addr = $l19 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 3944, $t55);
F1618::run(($l19 + 3904) & 0xFFFFFFFF, $l1, $l24, ($l19 + 3944) & 0xFFFFFFFF);
do {
if (($addr = $l19 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t57 = ($t56 < 1);
if ($t57) { break 1; }
F64::run(($l19 + 3944) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l19 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t58;
$t59 = ($l74 > $l76);
if ($t59) { break 1; }
$t60 = ($l76 != $l76);
if ($t60) { break 1; }
do {
$t61 = ($l74 == $l76);
if ($t61) { break 1; }
$l74 = $l76;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
if (($addr = $l19 + 3912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t62;
$l77 = $l71 + $l76;
if (($addr = $l24 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t63 = \ord($__bloodpdfEngineM[$addr]);
$t64 = F1202::run($t63);
$l24 = $t64 & 1;
$l71 = ($l24) ? $l77 : (0.0);
$l76 = ($l24) ? $l77 : $l76;
break 13;
} while (false);
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $l24;
$t66 = !(($l75 ^ \PHP_INT_MIN) < ($t65 ^ \PHP_INT_MIN));
if ($t66) { break 6; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t68 = __loadI328U((((($t67 + ((($l24 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t69 = ($t68 + 4294967295) & 0xFFFFFFFF;
if ($t69 === 0) { break 4; } elseif ($t69 === 1) { break 2; } else { break 1; }
} while (false);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F482::run(($l19 + 264) & 0xFFFFFFFF, $l26, $l24);
if (($addr = $l19 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t70;
$t71 = (($l75 & 255) === 1);
if ($t71) { break 7; }
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t73 = ($t72 === 0);
if ($t73) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t74;
break 8;
} while (false);
$l18 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t76 = !(($l75 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN));
if ($t76) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t78 = __loadI32((($t77 + (($l24 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t78;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t80 = !(($l18 ^ \PHP_INT_MIN) < ($t79 ^ \PHP_INT_MIN));
if ($t80) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t81;
F873::run(($l19 + 280) & 0xFFFFFFFF, $l26, $l24);
if (($addr = $l19 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t82;
__storeI64($l19 + 3984, $l68);
if (($addr = $l19 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t83;
__storeI64($l19 + 3976, $l75);
if (($addr = $l19 + 284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19 + 3972, $t84);
if (($addr = $l19 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t85;
__storeI32($l19 + 3968, $l58);
do {
do {
do {
do {
do {
$l57 = ((($l57 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF;
if (($addr = $l57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t86 = \ord($__bloodpdfEngineM[$addr]);
$t87 = F1202::run($t86);
$t88 = (($t87 & 1) === 0);
if ($t88) { break 1; }
$t89 = ($l68 >= 1);
if ($t89) { break 2; }
break 4;
} while (false);
$l18 = (int)(($l68 < -6917529027641081856));
$l75 = __add64((($l18) ? (((($l68 >> 56) & 255)) & 31) : $l75), -2);
$t90 = ((1 ^ \PHP_INT_MIN) < ($l75 ^ \PHP_INT_MIN));
if ($t90) { break 2; }
do {
do {
$t91 = ($l75 & 0xFFFFFFFF);
if ($t91 === 0) { break 1; } elseif ($t91 === 1) { break 2; } else { break 1; }
} while (false);
$t92 = __loadI3216U((($l18) ? (($l19 + 3968) & 0xFFFFFFFF) : $l58));
$t93 = ($t92 !== 29282);
if ($t93) { break 3; }
$t94 = ($l68 >= 1);
if ($t94) { break 2; }
break 4;
} while (false);
$t95 = F21::run(($l18) ? (($l19 + 3968) & 0xFFFFFFFF) : $l58, 1053963, 3);
$t96 = $t95;
if ($t96) { break 2; }
$t97 = ($l68 < 1);
if ($t97) { break 3; }
} while (false);
F64::run(($l19 + 3968) & 0xFFFFFFFF);
break 2;
} while (false);
$t98 = F1228::run(($l19 + 3968) & 0xFFFFFFFF);
$l58 = $t98;
do {
$t99 = ($l68 < 1);
if ($t99) { break 1; }
F64::run(($l19 + 3968) & 0xFFFFFFFF);
} while (false);
$l18 = 0;
$t100 = (($l58 & 1) === 0);
if ($t100) { break 2; }
} while (false);
if (($addr = $l57) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
$l18 = (int)(($t101 !== 0));
} while (false);
$t102 = $l28;
if ($t102) { break 5; }
F942::run(($l19 + 3824) & 0xFFFFFFFF, $l0, $l1, $l24, $l27);
do {
if (($addr = $l19 + 3824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t103;
$t104 = ($l74 > $l76);
if ($t104) { break 1; }
$t105 = ($l76 != $l76);
if ($t105) { break 1; }
do {
$t106 = ($l74 == $l76);
if ($t106) { break 1; }
$l74 = $l76;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
if (($addr = $l19 + 3832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t107;
$l77 = $l71 + $l76;
$l71 = ($l18) ? $l77 : (0.0);
$l76 = ($l18) ? $l77 : $l76;
break 8;
} while (false);
$l76 = $l74;
do {
$t108 = ($l74 > $l73);
if ($t108) { break 1; }
$l76 = $l74;
$t109 = ($l73 != $l73);
if ($t109) { break 1; }
do {
$t110 = ($l74 == $l73);
if ($t110) { break 1; }
$l76 = $l73;
break 2;
} while (false);
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
__storeI64($l29, 0);
__storeI64($l29 + 8, 0);
__storeI328($l29 + 16, 0);
__storeF64($l19 + 616, $l76);
__storeF64($l19 + 608, $l74);
break 11;
} while (false);
F48::run(49552460, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(49552460, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(49552460, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(49552460, 227);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = (($l75 >> 32) & 4294967295);
$t112 = !(($l75 ^ \PHP_INT_MIN) < ($t111 ^ \PHP_INT_MIN));
if ($t112) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t114 = __loadI32((($t113 + (((($l75 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t114;
} while (false);
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t116 = (($l18 ^ \PHP_INT_MIN) < ($t115 ^ \PHP_INT_MIN));
if ($t116) { break 1; }
F48::run(49552460, 127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($t117 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 696) & 0xFFFFFFFF, $l18, 3128);
F135::run(($l19 + 696) & 0xFFFFFFFF);
if (($addr = $l19 + 3751) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t118;
F471::run(($l19 + 240) & 0xFFFFFFFF, $l26, $l24);
if (($addr = $l19 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 688, $t119);
if (($addr = $l19 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 680, $t120);
if (($addr = $l19 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 672, $t121);
F1619::run(($l19 + 216) & 0xFFFFFFFF, ($l19 + 672) & 0xFFFFFFFF, $l18, (int)(($l68 === $l67)), (int)(($l72 === $l69)));
if (($addr = $l19 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t122;
if (($addr = $l19 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t123;
if (($addr = $l19 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = $t124;
if (($addr = $l19 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t125;
do {
if (($addr = $l19 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t127 = ($t126 < 1);
if ($t127) { break 1; }
F64::run(($l19 + 672) & 0xFFFFFFFF);
} while (false);
__storeI64($l19 + 4008, $l68);
__storeI64($l19 + 4000, $l75);
__storeI32($l19 + 3996, $l24);
__storeI32($l19 + 3992, $l18);
F1541::run(($l19 + 3864) & 0xFFFFFFFF, $l1, ($l19 + 3992) & 0xFFFFFFFF, ($l19 + 696) & 0xFFFFFFFF);
do {
if (($addr = $l19 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t129 = ($t128 < 1);
if ($t129) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
F865::run(($l19 + 696) & 0xFFFFFFFF);
do {
if (($addr = $l19 + 3864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t130;
$t131 = ($l74 > $l76);
if ($t131) { break 1; }
$t132 = ($l76 != $l76);
if ($t132) { break 1; }
do {
$t133 = ($l74 == $l76);
if ($t133) { break 1; }
$l74 = $l76;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
if (($addr = $l19 + 3872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l71 + $t134;
$l71 = $l76;
} while (false);
$t135 = ($l73 > $l76);
if ($t135) { continue 1; }
$t136 = ($l76 != $l76);
if ($t136) { continue 1; }
$l73 = (($l73 == $l76)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l76;
continue 1;
}
} while (false);
$l57 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $l18;
$t138 = !(($l78 ^ \PHP_INT_MIN) < ($t137 ^ \PHP_INT_MIN));
if ($t138) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t140 = __loadI32((($t139 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l57 = $t140;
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
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l79 = $l57;
$t142 = !(($l79 ^ \PHP_INT_MIN) < ($t141 ^ \PHP_INT_MIN));
if ($t142) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = ($t143 + ((($l57 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l19 + 576) & 0xFFFFFFFF, $l24, $l6);
if (($addr = $l24 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t145 = __loadI328U((($l24 + 2756) & 0xFFFFFFFF));
$t146 = F941::run($t144, $t145);
$l80 = $t146;
if (($addr = $l24 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t148 = __loadI328U((($l24 + 2724) & 0xFFFFFFFF));
$t149 = F941::run($t147, $t148);
$l81 = $t149;
$l77 = $l80 + $l81;
$l82 = $l77 * (0.5);
$l60 = 0;
$l74 = $l77;
$l58 = 0;
do {
$l59 = $l8 & 1;
$t150 = ($l59 === 0);
if ($t150) { break 1; }
$l74 = $l82;
$l58 = 0;
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t151 = \ord($__bloodpdfEngineM[$addr]);
$t152 = ($t151 === 0);
if ($t152) { break 1; }
do {
$t153 = !__ltu64(((\is_int($v64 = $l51 + $l62) ? $v64 : __add64($l51, $l62))), $l51);
if ($t153) { break 1; }
F45::run(928337649, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t154;
$l75 = (\is_int($v64 = $l72 + 1) ? $v64 : __add64($l72, 1));
$t155 = ($l75 === 0);
if ($t155) { break 14; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t156;
$l61 = __add64($l50, (((($l49 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l49 : $l61));
$l69 = ((($l68 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l68 : $l61;
$l74 = 0.0;
$l67 = $l51;
$l71 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l62 = ((($l69 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))) ? $l67 : $l69;
$l68 = $l67;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t157 = ($l62 === $l68);
if ($t157) { break 2; }
do {
$t158 = (($l72 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t158) { break 1; }
F20::run(($l19 + 448) & 0xFFFFFFFF, $l68, 0, $l75, 0);
if (($addr = $l19 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t160 = (((int)(($t159 === 0))) === 0);
if ($t160) { break 7; }
if (($addr = $l19 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t161;
$l61 = (\is_int($v64 = $l70 + $l23) ? $v64 : __add64($l70, $l23));
$t162 = (($l61 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t162) { break 8; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t164 = !(($l61 ^ \PHP_INT_MIN) < ($t163 ^ \PHP_INT_MIN));
if ($t164) { break 9; }
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t166 = F945::run(($t165 + (__mul32((($l61 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l76 = $t166;
$t167 = ($l74 > $l76);
if ($t167) { break 1; }
$t168 = ($l76 != $l76);
if ($t168) { break 1; }
do {
$t169 = ($l74 == $l76);
if ($t169) { break 1; }
$l74 = $l76;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$t170 = !(($l23 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN));
if ($t170) { continue 1; }
break;
}
F20::run(($l19 + 432) & 0xFFFFFFFF, $l67, 0, $l75, 0);
if (($addr = $l19 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t172 = (((int)(($t171 === 0))) === 0);
if ($t172) { break 8; }
if (($addr = $l19 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t173;
$l62 = (\is_int($v64 = $l61 + $l23) ? $v64 : __add64($l61, $l23));
$t174 = (($l62 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t174) { break 9; }
$l61 = (\is_int($v64 = $l62 + 1) ? $v64 : __add64($l62, 1));
$t175 = ($l61 === 0);
if ($t175) { break 10; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t177 = !(($l61 ^ \PHP_INT_MIN) < ($t176 ^ \PHP_INT_MIN));
if ($t177) { break 11; }
$l67 = $l68;
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t179 = F945::run(($t178 + (__mul32((($l61 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l76 = $t179;
$t180 = ($l71 > $l76);
if ($t180) { continue 2; }
$l67 = $l68;
$t181 = ($l76 != $l76);
if ($t181) { continue 2; }
$l71 = (($l71 == $l76)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1]) : $l76;
$l67 = $l68;
continue 2;
} while (false);
break;
}
$l74 = ($l71 + $l74) * (0.5);
$l58 = 1;
} while (false);
if (($addr = $l19 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l74 + ($t182 + $t183);
$l71 = 0.0;
do {
do {
if (($addr = $l24 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t184 = \ord($__bloodpdfEngineM[$addr]);
$t185 = ($t184 !== 2);
if ($t185) { break 1; }
$l73 = 0.0;
break 2;
} while (false);
F508::run(($l19 + 416) & 0xFFFFFFFF, ($l24 + 1496) & 0xFFFFFFFF, $l6);
$l73 = 0.0;
if (($addr = $l19 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = ($t186 !== 1);
if ($t187) { break 1; }
if (($addr = $l19 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = \unpack('e', \pack('q', $t188))[1];
if (($addr = $l24 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t189 = \ord($__bloodpdfEngineM[$addr]);
$l73 = ($t189) ? $l73 : ($l76 + $l73);
$l60 = 1;
} while (false);
$l63 = 0;
do {
if (($addr = $l24 + 1536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t190 = \ord($__bloodpdfEngineM[$addr]);
$t191 = ($t190 === 2);
if ($t191) { break 1; }
F508::run(($l19 + 400) & 0xFFFFFFFF, ($l24 + 1520) & 0xFFFFFFFF, $l6);
if (($addr = $l19 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t193 = ($t192 !== 1);
if ($t193) { break 1; }
if (($addr = $l19 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = \unpack('e', \pack('q', $t194))[1];
if (($addr = $l24 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t195 = \ord($__bloodpdfEngineM[$addr]);
$l71 = ($t195) ? $l71 : ($l76 + $l71);
$l63 = 1;
} while (false);
do {
$t196 = ($l22 === 0);
if ($t196) { break 1; }
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t198 = !(($l23 ^ \PHP_INT_MIN) < ($t197 ^ \PHP_INT_MIN));
if ($t198) { break 10; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t200 = __loadI328U((($t199 + $l64) & 0xFFFFFFFF));
$t201 = $t200;
if ($t201) { continue 31; }
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t203 = !(($l23 ^ \PHP_INT_MIN) < ($t202 ^ \PHP_INT_MIN));
if ($t203) { break 11; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t205 = __loadI328U((($t204 + $l64) & 0xFFFFFFFF));
$t206 = $t205;
if ($t206) { continue 31; }
} while (false);
if (($addr = $l24 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t207 = \ord($__bloodpdfEngineM[$addr]);
$t208 = ($t207 !== 2);
if ($t208) { break 16; }
if (($addr = $l24 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l83 = $t209;
$t210 = (((int)(($l83 > (0.0)))) === 0);
if ($t210) { break 16; }
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t211;
$t212 = !(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t212) { break 11; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t213;
$l65 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t214 = __loadI328U((($l64 + $l65) & 0xFFFFFFFF));
$t215 = $t214;
if ($t215) { break 17; }
do {
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t217 = (((int)(($t216 === 0))) === 0);
if ($t217) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l68);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l64);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
if (($addr = $l19 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t218;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t219;
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 16, $t220);
__storeI64($l14 + 8, $l68);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l64);
} while (false);
$l64 = ($l64 + $l65) & 0xFFFFFFFF;
__storeF64($l64 + 8, $l83);
__storeI64($l64, 1);
if (($addr = $l24 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t221 = \ord($__bloodpdfEngineM[$addr]);
$t222 = $t221;
if ($t222) { break 17; }
$t223 = !(($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t223) { break 12; }
$l64 = ($l34 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l83 = $t224;
$t225 = ($l83 > $l76);
if ($t225) { break 14; }
$t226 = ($l76 != $l76);
if ($t226) { break 14; }
$l84 = $l76;
$t227 = ($l83 != $l76);
if ($t227) { break 15; }
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
break 15;
} while (false);
F48::run(928337649, 274);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 347);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 343);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 369);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 450);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 454);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 475);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 497);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 323);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l84 = $l83;
} while (false);
__storeF64($l64, $l84);
break 2;
} while (false);
F508::run(($l19 + 384) & 0xFFFFFFFF, ($l24 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
do {
if (($addr = $l19 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t229 = ($t228 !== 1);
if ($t229) { break 1; }
if (($addr = $l19 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l83 = \unpack('e', \pack('q', $t230))[1];
if (($addr = $l24 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t231 = \ord($__bloodpdfEngineM[$addr]);
$l83 = ($t231) ? $l83 : ($l76 + $l83);
$t232 = ($l63 === 0);
if ($t232) { break 2; }
$t233 = ($l83 < $l71);
if ($t233) { break 2; }
$t234 = ($l71 != $l71);
if ($t234) { break 2; }
$l84 = $l71;
$t235 = ($l83 != $l71);
if ($t235) { break 3; }
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l83))[1]))))[1];
break 3;
} while (false);
F1620::run(($l19 + 368) & 0xFFFFFFFF, $l26, $l18);
do {
if (($addr = $l19 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t237 = ($t236 === 1);
if ($t237) { break 1; }
F1621::run(($l19 + 352) & 0xFFFFFFFF, $l26, $l18, 1246992);
if (($addr = $l19 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t239 = ($t238 !== 1);
if ($t239) { break 4; }
if (($addr = $l19 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l83 = \unpack('e', \pack('q', $t240))[1];
if (($addr = $l24 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t241 = \ord($__bloodpdfEngineM[$addr]);
$l83 = ($t241) ? $l83 : ($l76 + $l83);
do {
do {
$t242 = ($l63 === 0);
if ($t242) { break 1; }
$t243 = ($l83 < $l71);
if ($t243) { break 1; }
$t244 = ($l71 != $l71);
if ($t244) { break 1; }
$l84 = $l71;
$t245 = ($l83 != $l71);
if ($t245) { break 2; }
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l83))[1]))))[1];
break 2;
} while (false);
$l84 = $l83;
} while (false);
do {
do {
$t246 = ($l60 === 0);
if ($t246) { break 1; }
$t247 = ($l84 > $l73);
if ($t247) { break 1; }
$t248 = ($l73 != $l73);
if ($t248) { break 1; }
$l83 = $l73;
$t249 = ($l84 != $l73);
if ($t249) { break 2; }
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
break 2;
} while (false);
$l83 = $l84;
} while (false);
do {
$t250 = ($l22 === 0);
if ($t250) { break 1; }
$t251 = (((int)(($l83 >= (0.0)))) === 0);
if ($t251) { break 5; }
} while (false);
do {
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t252;
$t253 = !(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t253) { break 1; }
do {
do {
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t254;
$l65 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l66 = ($l64 + $l65) & 0xFFFFFFFF;
if (($addr = $l66) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t255 = \ord($__bloodpdfEngineM[$addr]);
$t256 = $t255;
if ($t256) { break 1; }
$l84 = 0.0;
break 2;
} while (false);
if (($addr = $l66 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = $t257;
} while (false);
do {
$t258 = ($l84 > $l83);
if ($t258) { break 1; }
$t259 = ($l83 != $l83);
if ($t259) { break 1; }
do {
$t260 = ($l84 == $l83);
if ($t260) { break 1; }
$l84 = $l83;
break 2;
} while (false);
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l83))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
} while (false);
do {
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t262 = ($t261 !== 0);
if ($t262) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l68);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l64);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
if (($addr = $l19 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t263;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t264;
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t265);
__storeI64($l15 + 8, $l68);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l64);
} while (false);
$l64 = ($l64 + $l65) & 0xFFFFFFFF;
__storeF64($l64 + 8, $l84);
__storeI64($l64, 1);
break 5;
} while (false);
F48::run(928337649, 642);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t266;
$t267 = (($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t267) { break 1; }
F48::run(928337649, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t268;
$l65 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t269 = __loadI328U((($l64 + $l65) & 0xFFFFFFFF));
$t270 = $t269;
if ($t270) { break 3; }
if (($addr = $l19 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t271;
do {
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t273 = (((int)(($t272 === 0))) === 0);
if ($t273) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l68);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l64);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
if (($addr = $l19 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t274;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t275;
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 16, $t276);
__storeI64($l14 + 8, $l68);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l64);
} while (false);
$l64 = ($l64 + $l65) & 0xFFFFFFFF;
__storeI64($l64 + 8, $l72);
__storeI64($l64, 1);
if (($addr = $l24 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t277 = \ord($__bloodpdfEngineM[$addr]);
$t278 = $t277;
if ($t278) { break 3; }
do {
do {
do {
$t279 = !(($l23 ^ \PHP_INT_MIN) < ($l35 ^ \PHP_INT_MIN));
if ($t279) { break 1; }
$l64 = ($l34 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l83 = $t280;
$t281 = ($l83 > $l76);
if ($t281) { break 2; }
$t282 = ($l76 != $l76);
if ($t282) { break 2; }
$l84 = $l76;
$t283 = ($l83 != $l76);
if ($t283) { break 3; }
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l83))[1]))))[1];
break 3;
} while (false);
F48::run(928337649, 590);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l84 = $l83;
} while (false);
__storeF64($l64, $l84);
break 3;
} while (false);
$l84 = $l83;
} while (false);
do {
do {
$t284 = ($l60 === 0);
if ($t284) { break 1; }
$t285 = ($l84 > $l73);
if ($t285) { break 1; }
$t286 = ($l73 != $l73);
if ($t286) { break 1; }
$l83 = $l73;
$t287 = ($l84 != $l73);
if ($t287) { break 2; }
$l83 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
break 2;
} while (false);
$l83 = $l84;
} while (false);
do {
$t288 = ($l22 === 0);
if ($t288) { break 1; }
$t289 = (((int)(($l83 >= (0.0)))) === 0);
if ($t289) { break 2; }
} while (false);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t290;
$t291 = !(($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t291) { break 2; }
do {
do {
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t292;
$l65 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l66 = ($l64 + $l65) & 0xFFFFFFFF;
if (($addr = $l66) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t293 = \ord($__bloodpdfEngineM[$addr]);
$t294 = $t293;
if ($t294) { break 1; }
$l84 = 0.0;
break 2;
} while (false);
if (($addr = $l66 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = $t295;
} while (false);
do {
$t296 = ($l84 > $l83);
if ($t296) { break 1; }
$t297 = ($l83 != $l83);
if ($t297) { break 1; }
do {
$t298 = ($l84 == $l83);
if ($t298) { break 1; }
$l84 = $l83;
break 2;
} while (false);
$l84 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l83))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
} while (false);
do {
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t300 = ($t299 !== 0);
if ($t300) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l68);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l64);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l68, $l68, 1856675299);
if (($addr = $l19 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t301;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t302;
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t303);
__storeI64($l15 + 8, $l68);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l64);
} while (false);
$l64 = ($l64 + $l65) & 0xFFFFFFFF;
__storeF64($l64 + 8, $l84);
__storeI64($l64, 1);
} while (false);
$t304 = $l22;
if ($t304) { continue 13; }
do {
$l64 = ($l45 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t305 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t306 = $t305;
if ($t306) { break 1; }
__storeI32($l64, $l57);
__storeF64((($l46 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l76);
} while (false);
$t307 = ($l13 > 48);
if ($t307) { break 9; }
$t308 = !(($l79 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN));
if ($t308) { break 9; }
if (($addr = $l24 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t309 = \ord($__bloodpdfEngineM[$addr]);
$t310 = ($t309 !== 14);
if ($t310) { break 9; }
if (($addr = $l24 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t311 = \ord($__bloodpdfEngineM[$addr]);
$t312 = $t311;
if ($t312) { break 9; }
if (($addr = $l24 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t313 = \ord($__bloodpdfEngineM[$addr]);
$t314 = $t313;
if ($t314) { break 9; }
if (($addr = $l24 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t315 = \ord($__bloodpdfEngineM[$addr]);
$t316 = $t315;
if ($t316) { break 9; }
if (($addr = $l24 + 3067) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t317 = \ord($__bloodpdfEngineM[$addr]);
$t318 = $t317;
if ($t318) { break 9; }
if (($addr = $l24 + 3062) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t319 = \ord($__bloodpdfEngineM[$addr]);
$t320 = $t319;
if ($t320) { break 9; }
if (($addr = $l38) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t322 = ($t321 !== 0);
if ($t322) { break 9; }
if (($addr = $l39) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t324 = ($t323 !== 0);
if ($t324) { break 9; }
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t325;
$t326 = !(($l78 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t326) { break 9; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t327 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l65 = $t327;
$t328 = __loadI32((((($l65 + ((($l18 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l64 = $t328;
$t329 = ($l64 === 4294967295);
if ($t329) { break 9; }
$t330 = !(($l64 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t330) { break 2; }
$l65 = ($l65 + ((($l64 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t331 = __loadI32((($l65 + 8) & 0xFFFFFFFF));
$t332 = ($t331 !== 4294967295);
if ($t332) { break 9; }
$t333 = __loadI328U((($l65 + 26) & 0xFFFFFFFF));
$t334 = ($t333 !== 2);
if ($t334) { break 9; }
F873::run(($l19 + 328) & 0xFFFFFFFF, $l26, $l18);
if (($addr = $l19 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t335;
__storeI64($l19 + 3840, $l68);
if (($addr = $l19 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t336;
__storeI64($l19 + 3832, $l72);
if (($addr = $l19 + 332) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19 + 3828, $t337);
if (($addr = $l19 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l66 = $t338;
__storeI32($l19 + 3824, $l66);
$l65 = 1;
do {
do {
do {
$l85 = (int)(($l68 < -6917529027641081856));
$t339 = ((($l85) ? (((($l68 >> 56) & 255)) & 31) : $l72) !== 2);
if ($t339) { break 1; }
$l65 = ($l85) ? (($l19 + 3824) & 0xFFFFFFFF) : $l66;
if (($addr = $l65) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t341 = ($t340 === 25716);
if ($t341) { break 2; }
if (($addr = $l65) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l65 = (int)(($t342 !== 26740));
} while (false);
do {
$t343 = ($l68 < 1);
if ($t343) { break 1; }
F64::run(($l19 + 3824) & 0xFFFFFFFF);
} while (false);
$t344 = ($l65 === 0);
if ($t344) { break 2; }
break 11;
} while (false);
$t345 = ($l68 < 1);
if ($t345) { break 1; }
F64::run(($l19 + 3824) & 0xFFFFFFFF);
} while (false);
F471::run(($l19 + 304) & 0xFFFFFFFF, $l26, $l64);
if (($addr = $l19 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t346;
__storeI64($l19 + 4008, $l68);
if (($addr = $l19 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t347;
__storeI64($l19 + 4000, $l72);
if (($addr = $l19 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l19 + 3996, $t348);
if (($addr = $l19 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t349;
__storeI32($l19 + 3992, $l64);
do {
do {
$t350 = F1622::run(($l19 + 3992) & 0xFFFFFFFF);
$t351 = (($t350 & 1) === 0);
if ($t351) { break 1; }
$l65 = (int)(($l68 < -6917529027641081856));
$l61 = ($l65) ? (((($l68 >> 56) & 255)) & 31) : $l72;
$t352 = F1623::run(($l65) ? (($l19 + 3992) & 0xFFFFFFFF) : $l64, $l61);
$t353 = $t352 & 1;
if ($t353) { break 2; }
} while (false);
$t354 = ($l68 < 1);
if ($t354) { break 10; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
break 10;
} while (false);
do {
do {
$l18 = ($l21 + ((($l57 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l66 = $t355;
$t356 = ($l66 === 4294967295);
if ($t356) { break 1; }
if (($addr = $l18 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l86 = $t357;
if (($addr = $l18 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = $t358;
break 2;
} while (false);
if (($addr = $l24 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t360 = __loadI64((($l24 + 1960) & 0xFFFFFFFF));
if (($addr = $l24 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l24 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t362 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l24 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t364 = F1173::run($l1, $t359, $t360, $t361, $t362, $t363);
$l66 = $t364;
F142::run(($l19 + 696) & 0xFFFFFFFF, $l24, 0.0);
F143::run(($l19 + 3904) & 0xFFFFFFFF, $l24);
F507::run(($l19 + 3864) & 0xFFFFFFFF, $l24, 0.0);
if (($addr = $l19 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = ($t365 + $t366) + $t367;
$l83 = 0.0;
do {
if (($addr = $l19 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = $t368;
$t369 = (((int)(($l84 >= (0.0)))) === 0);
if ($t369) { break 1; }
$l83 = $l84;
$t370 = ($l84 != (0.0));
if ($t370) { break 1; }
$l83 = 0.0;
} while (false);
if (($addr = $l19 + 3912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l84 = $l76 + $t371;
do {
do {
if (($addr = $l19 + 3872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t372;
$t373 = (((int)(($l76 >= (0.0)))) === 0);
if ($t373) { break 1; }
$t374 = ($l76 != (0.0));
if ($t374) { break 2; }
} while (false);
$l76 = 0.0;
} while (false);
__storeF64($l18 + 8, $l84);
__storeI32($l18, $l66);
$l86 = $l83 + $l76;
__storeF64($l18 + 16, $l86);
} while (false);
$l76 = 0.0;
$l62 = 0;
$t375 = F1624::run($l1, $l66, $l24, ($l19 + 3992) & 0xFFFFFFFF);
$l83 = $t375;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l19 + 3992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t377;
$l85 = (int)(($l70 < -6917529027641081856));
$l64 = ($l85) ? (($l19 + 3992) & 0xFFFFFFFF) : $t376;
$l65 = ($l62 & 0xFFFFFFFF);
$l18 = ($l64 + $l65) & 0xFFFFFFFF;
$l68 = $l62;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = $l68;
$t378 = ($l61 === $l72);
if ($t378) { break 2; }
$l68 = (\is_int($v64 = $l72 + 1) ? $v64 : __add64($l72, 1));
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t379 = \ord($__bloodpdfEngineM[$addr]);
$l57 = $t379;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t380 = ($l57 !== 32);
if ($t380) { continue 1; }
break;
}
$t381 = (($l72 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t381) { break 5; }
if (($addr = $l19 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = ($l85) ? (((($l70 >> 56) & 255)) & 31) : $t382;
$t383 = (($l70 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN));
if ($t383) { break 5; }
do {
$t384 = ($l62 === $l70);
if ($t384) { break 1; }
$t385 = __loadI328S((($l64 + $l65) & 0xFFFFFFFF));
$t386 = (($t385 >= 0x80000000 ? $t385 - 0x100000000 : $t385) <= __s32(4294967231));
if ($t386) { break 7; }
} while (false);
__storeI64($l19 + 3984, -5764607523034234880);
__storeI32($l19 + 3972, 0);
__storeI64($l19 + 3976, (\is_int($v64 = $l72 - $l62) ? $v64 : __sub64($l72, $l62)));
__storeI32($l19 + 3968, ($l64 + $l65) & 0xFFFFFFFF);
$l62 = $l68;
$t387 = F1624::run($l1, $l66, $l24, ($l19 + 3968) & 0xFFFFFFFF);
$l87 = $t387;
$t388 = ($l76 > $l87);
if ($t388) { continue 2; }
$l62 = $l68;
$t389 = ($l87 != $l87);
if ($t389) { continue 2; }
$l76 = (($l76 == $l87)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1]) : $l87;
$l62 = $l68;
continue 2;
} while (false);
break;
}
$t390 = ($l62 === 0);
if ($t390) { break 5; }
if (($addr = $l19 + 4000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = ($l85) ? (((($l70 >> 56) & 255)) & 31) : $t391;
$t392 = !(($l68 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t392) { break 6; }
F48::run(1278931429, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 547);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1278931429, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1278931429, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1278931429, 223);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t393 = ($l70 < 1);
if ($t393) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
$l76 = 0.0;
$t394 = (((int)(($l83 >= (0.0)))) === 0);
if ($t394) { break 2; }
$l76 = $l83;
$t395 = ($l83 != (0.0));
if ($t395) { break 2; }
$l76 = 0.0;
break 2;
} while (false);
do {
$t396 = ($l68 === $l62);
if ($t396) { break 1; }
$t397 = __loadI328S((($l64 + $l65) & 0xFFFFFFFF));
$t398 = (($t397 >= 0x80000000 ? $t397 - 0x100000000 : $t397) <= __s32(4294967231));
if ($t398) { break 3; }
} while (false);
__storeI64($l19 + 3960, -5764607523034234880);
__storeI32($l19 + 3948, 0);
__storeI64($l19 + 3952, (\is_int($v64 = $l68 - $l62) ? $v64 : __sub64($l68, $l62)));
__storeI32($l19 + 3944, ($l64 + $l65) & 0xFFFFFFFF);
$t399 = F1624::run($l1, $l66, $l24, ($l19 + 3944) & 0xFFFFFFFF);
$l87 = $t399;
do {
if (($addr = $l19 + 4008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t401 = ($t400 < 1);
if ($t401) { break 1; }
F64::run(($l19 + 3992) & 0xFFFFFFFF);
} while (false);
$t402 = ($l76 > $l87);
if ($t402) { break 1; }
$t403 = ($l87 != $l87);
if ($t403) { break 1; }
do {
$t404 = ($l76 == $l87);
if ($t404) { break 1; }
$l76 = $l87;
break 2;
} while (false);
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l87))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
} while (false);
$l76 = $l86 + ($l84 + $l76);
do {
do {
$t405 = (((int)(($l83 >= (0.0)))) === 0);
if ($t405) { break 1; }
$t406 = ($l83 != (0.0));
if ($t406) { break 2; }
} while (false);
$l83 = 0.0;
} while (false);
__storeI328($l33 + 16, 0);
__storeI64($l33 + 8, 0);
__storeI64($l33, 0);
__storeF64($l19 + 536, $l76);
__storeF64($l19 + 544, $l86 + ($l84 + $l83));
break 3;
} while (false);
F52::run(1278931429, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1625::run(($l19 + 536) & 0xFFFFFFFF, $l0, $l1, $l18, $l13, 1);
} while (false);
do {
do {
$t407 = ($l58 === 0);
if ($t407) { break 1; }
do {
if (($addr = $l19 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l74 + ($t408 - $l77);
$t409 = (((int)(($l76 >= (0.0)))) === 0);
if ($t409) { break 1; }
$t410 = ($l76 != (0.0));
if ($t410) { break 3; }
} while (false);
$l76 = 0.0;
break 2;
} while (false);
$l84 = 0.0;
$l76 = 0.0;
do {
$t411 = ($l59 === 0);
if ($t411) { break 1; }
$l76 = 0.0;
$t412 = $l2;
if ($t412) { break 1; }
do {
$l76 = ($l10 - $l80) * (0.5);
$t413 = (((int)(($l76 >= (0.0)))) === 0);
if ($t413) { break 1; }
$t414 = ($l76 != (0.0));
if ($t414) { break 2; }
} while (false);
$l76 = 0.0;
} while (false);
$l83 = ($l59) ? $l82 : (0.0);
do {
$t415 = ($l59 === 0);
if ($t415) { break 1; }
$t416 = __ltu64(((\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1))), $l36);
if ($t416) { break 1; }
do {
$l84 = ($l11 - $l81) * (0.5);
$t417 = (((int)(($l84 >= (0.0)))) === 0);
if ($t417) { break 1; }
$t418 = ($l84 != (0.0));
if ($t418) { break 2; }
} while (false);
$l84 = 0.0;
} while (false);
do {
do {
if (($addr = $l19 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l83 = $t419 - $l83;
$t420 = (((int)(($l83 >= (0.0)))) === 0);
if ($t420) { break 1; }
$t421 = ($l83 != (0.0));
if ($t421) { break 2; }
} while (false);
$l83 = 0.0;
} while (false);
$l76 = $l84 + ($l76 + $l83);
} while (false);
$l76 = (($l76 <= (0.0))) ? $l76 : ((\ceil((($l76 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
do {
$t422 = ($l58 === 0);
if ($t422) { break 1; }
if (($addr = $l19 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l77 = $l74 + ($t423 - $l77);
break 2;
} while (false);
$l77 = 0.0;
$l74 = 0.0;
do {
$t424 = ($l59 === 0);
if ($t424) { break 1; }
$l74 = 0.0;
$t425 = $l2;
if ($t425) { break 1; }
do {
$l74 = ($l10 - $l80) * (0.5);
$t426 = (((int)(($l74 >= (0.0)))) === 0);
if ($t426) { break 1; }
$t427 = ($l74 != (0.0));
if ($t427) { break 2; }
} while (false);
$l74 = 0.0;
} while (false);
$l82 = ($l59) ? $l82 : (0.0);
do {
$t428 = ($l59 === 0);
if ($t428) { break 1; }
$t429 = __ltu64(((\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1))), $l36);
if ($t429) { break 1; }
do {
$l77 = ($l11 - $l81) * (0.5);
$t430 = (((int)(($l77 >= (0.0)))) === 0);
if ($t430) { break 1; }
$t431 = ($l77 != (0.0));
if ($t431) { break 2; }
} while (false);
$l77 = 0.0;
} while (false);
if (($addr = $l19 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l77 = $l77 + ($l74 + ($t432 - $l82));
} while (false);
$l74 = $l76;
do {
$t433 = ($l76 > $l77);
if ($t433) { break 1; }
$l74 = $l76;
$t434 = ($l77 != $l77);
if ($t434) { break 1; }
do {
$t435 = ($l76 == $l77);
if ($t435) { break 1; }
$l74 = $l77;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l77))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
} while (false);
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
do {
do {
do {
do {
$t436 = ($l60 === 0);
if ($t436) { break 1; }
$t437 = ($l76 > $l73);
if ($t437) { break 2; }
$t438 = ($l73 != $l73);
if ($t438) { break 2; }
$l77 = $l73;
$t439 = ($l76 != $l73);
if ($t439) { break 3; }
$l77 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
break 3;
} while (false);
$t440 = $l63;
if ($t440) { break 3; }
break 4;
} while (false);
$l77 = $l76;
} while (false);
do {
do {
$t441 = ($l74 > $l73);
if ($t441) { break 1; }
$t442 = ($l73 != $l73);
if ($t442) { break 1; }
$l76 = $l73;
$t443 = ($l74 != $l73);
if ($t443) { break 2; }
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l73))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
break 2;
} while (false);
$l76 = $l74;
} while (false);
do {
$t444 = $l63;
if ($t444) { break 1; }
$l74 = $l76;
$l76 = $l77;
break 3;
} while (false);
do {
$t445 = ($l73 > $l71);
if ($t445) { break 1; }
$t446 = ($l71 != $l71);
if ($t446) { break 1; }
do {
$t447 = ($l73 != $l71);
if ($t447) { break 1; }
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
} while (false);
$l74 = $l76;
$l76 = $l77;
break 2;
} while (false);
$l74 = $l76;
$l76 = $l77;
$l71 = $l73;
} while (false);
do {
do {
$t448 = ($l76 < $l71);
if ($t448) { break 1; }
$t449 = ($l71 != $l71);
if ($t449) { break 1; }
$l73 = $l71;
$t450 = ($l76 != $l71);
if ($t450) { break 2; }
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l76))[1]))))[1];
break 2;
} while (false);
$l73 = $l76;
} while (false);
do {
$t451 = ($l74 < $l71);
if ($t451) { break 1; }
$t452 = ($l71 != $l71);
if ($t452) { break 1; }
do {
$t453 = ($l74 == $l71);
if ($t453) { break 1; }
$l74 = $l71;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) | (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
$l76 = $l73;
} while (false);
do {
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l32 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t454;
$t455 = ($l71 > $l76);
if ($t455) { break 1; }
$t456 = ($l76 != $l76);
if ($t456) { break 1; }
do {
$t457 = ($l71 == $l76);
if ($t457) { break 1; }
$l71 = $l76;
break 2;
} while (false);
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
} while (false);
__storeF64($l24, $l71);
do {
$t458 = !(($l23 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t458) { break 1; }
do {
$l24 = ($l30 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t459;
$t460 = ($l76 > $l74);
if ($t460) { break 1; }
$t461 = ($l74 != $l74);
if ($t461) { break 1; }
do {
$t462 = ($l76 == $l74);
if ($t462) { break 1; }
$l76 = $l74;
break 2;
} while (false);
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
} while (false);
__storeF64($l24, $l76);
continue 4;
} while (false);
F48::run(928337649, 881);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F942::run(($l19 + 608) & 0xFFFFFFFF, $l0, $l1, $l18, $l13);
} while (false);
$l73 = 0.0;
do {
do {
$t463 = (($l8 & 1) === 0);
if ($t463) { break 1; }
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t464 = \ord($__bloodpdfEngineM[$addr]);
$t465 = ($t464 === 0);
if ($t465) { break 1; }
do {
$t466 = !__ltu64(((\is_int($v64 = $l51 + $l62) ? $v64 : __add64($l51, $l62))), $l51);
if ($t466) { break 1; }
F45::run(928337649, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t467 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t467;
$l75 = (\is_int($v64 = $l72 + 1) ? $v64 : __add64($l72, 1));
$t468 = ($l75 === 0);
if ($t468) { break 13; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t469;
$l61 = __add64($l50, (((($l49 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l49 : $l61));
$l69 = ((($l68 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN))) ? $l68 : $l61;
$l74 = 0.0;
$l67 = $l51;
$l71 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l62 = ((($l69 ^ \PHP_INT_MIN) < ($l67 ^ \PHP_INT_MIN))) ? $l67 : $l69;
$l68 = $l67;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t470 = ($l62 === $l68);
if ($t470) { break 2; }
do {
$t471 = (($l72 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t471) { break 1; }
F20::run(($l19 + 160) & 0xFFFFFFFF, $l68, 0, $l75, 0);
if (($addr = $l19 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t473 = (((int)(($t472 === 0))) === 0);
if ($t473) { break 6; }
if (($addr = $l19 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t474;
$l61 = (\is_int($v64 = $l70 + $l23) ? $v64 : __add64($l70, $l23));
$t475 = (($l61 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t475) { break 8; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t477 = !(($l61 ^ \PHP_INT_MIN) < ($t476 ^ \PHP_INT_MIN));
if ($t477) { break 9; }
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t478 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t479 = F945::run(($t478 + (__mul32((($l61 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l76 = $t479;
$t480 = ($l74 > $l76);
if ($t480) { break 1; }
$t481 = ($l76 != $l76);
if ($t481) { break 1; }
do {
$t482 = ($l74 == $l76);
if ($t482) { break 1; }
$l74 = $l76;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$t483 = !(($l23 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN));
if ($t483) { continue 1; }
break;
}
F20::run(($l19 + 144) & 0xFFFFFFFF, $l67, 0, $l75, 0);
if (($addr = $l19 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t485 = (((int)(($t484 === 0))) === 0);
if ($t485) { break 8; }
if (($addr = $l19 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t486;
$l62 = (\is_int($v64 = $l61 + $l23) ? $v64 : __add64($l61, $l23));
$t487 = (($l62 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t487) { break 9; }
$l61 = (\is_int($v64 = $l62 + 1) ? $v64 : __add64($l62, 1));
$t488 = ($l61 === 0);
if ($t488) { break 10; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t490 = !(($l61 ^ \PHP_INT_MIN) < ($t489 ^ \PHP_INT_MIN));
if ($t490) { break 11; }
$l67 = $l68;
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t492 = F945::run(($t491 + (__mul32((($l61 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l76 = $t492;
$t493 = ($l71 > $l76);
if ($t493) { continue 2; }
$l67 = $l68;
$t494 = ($l76 != $l76);
if ($t494) { continue 2; }
$l71 = (($l71 == $l76)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1]) : $l76;
$l67 = $l68;
continue 2;
} while (false);
break;
}
$l73 = ($l71 + $l74) * (0.5);
} while (false);
do {
$l18 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l32 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t495 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t495;
if (($addr = $l19 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t496;
$l74 = $l73 + $l76;
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$t497 = ($l71 > $l74);
if ($t497) { break 1; }
$t498 = ($l74 != $l74);
if ($t498) { break 1; }
do {
$t499 = ($l71 == $l74);
if ($t499) { break 1; }
$l71 = $l74;
break 2;
} while (false);
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
} while (false);
__storeF64($l24, $l71);
$t500 = !(($l23 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t500) { break 9; }
$l24 = ($l30 + $l18) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t501 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t501;
do {
if (($addr = $l19 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t502;
$t503 = ($l76 > $l71);
if ($t503) { break 1; }
$t504 = ($l71 != $l71);
if ($t504) { break 1; }
do {
$t505 = ($l76 == $l71);
if ($t505) { break 1; }
$l76 = $l71;
break 2;
} while (false);
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
} while (false);
do {
$l76 = $l73 + $l76;
$l76 = (($l76 <= (0.0))) ? $l76 : ((\ceil((($l76 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$t506 = ($l74 > $l76);
if ($t506) { break 1; }
$t507 = ($l76 != $l76);
if ($t507) { break 1; }
do {
$t508 = ($l74 == $l76);
if ($t508) { break 1; }
$l74 = $l76;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
__storeF64($l24, $l74);
continue 2;
} while (false);
break;
}
F45::run(928337649, 199);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 198);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 218);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 253);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t509 = $l22;
if ($t509) { break 1; }
$t510 = !((127 ^ \PHP_INT_MIN) < ($l43 ^ \PHP_INT_MIN));
if ($t510) { break 1; }
if (($addr = $l37) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t511;
$t512 = ($l23 === 0);
if ($t512) { break 1; }
$l72 = ((($l23 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l23 : $l36;
$l23 = 0;
$l54 = 40;
$l57 = $l45;
$l58 = $l46;
$l18 = $l32;
$l2 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t513 = ($l72 === $l23);
if ($t513) { break 2; }
do {
do {
if (($addr = $l0 + 3368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = ($t514 + $l54) & 0xFFFFFFFF;
$t515 = __loadI64((($l24 + 4294967272) & 0xFFFFFFFF));
$l68 = $t515;
$t516 = __loadI64((($l24 + 4294967264) & 0xFFFFFFFF));
$l60 = (int)((((($l68 < -6917529027641081856)) ? (((($l68 >> 56) & 255)) & 31) : $t516) === 0));
$t517 = ($l60 === 0);
if ($t517) { break 1; }
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t518;
$t519 = __loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
$t520 = (((($l68 < -6917529027641081856)) ? (((($l68 >> 56) & 255)) & 31) : $t519) === 0);
if ($t520) { break 2; }
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l57) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = $t522;
$t523 = !(($l59 ^ \PHP_INT_MIN) < ($t521 ^ \PHP_INT_MIN));
if ($t523) { break 4; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = ($t524 + ((($l59 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l58) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t525 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t525;
do {
$t526 = $l60;
if ($t526) { break 1; }
F1541::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l24 + 4294967256) & 0xFFFFFFFF, $l59);
do {
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t527 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t527;
if (($addr = $l19 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t528 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $l76 + $t528;
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$t529 = ($l71 > $l74);
if ($t529) { break 1; }
$t530 = ($l74 != $l74);
if ($t530) { break 1; }
do {
$t531 = ($l71 == $l74);
if ($t531) { break 1; }
$l71 = $l74;
break 2;
} while (false);
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
} while (false);
__storeF64($l18, $l71);
$t532 = !(($l23 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t532) { break 6; }
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t533;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $l76 + $t534;
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$t535 = ($l71 > $l74);
if ($t535) { break 1; }
$t536 = ($l74 != $l74);
if ($t536) { break 1; }
do {
$t537 = ($l71 == $l74);
if ($t537) { break 1; }
$l71 = $l74;
break 2;
} while (false);
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
} while (false);
__storeF64($l2, $l71);
} while (false);
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t538;
$t539 = __loadI64((($l24 + 4294967288) & 0xFFFFFFFF));
$t540 = (((($l68 < -6917529027641081856)) ? (((($l68 >> 56) & 255)) & 31) : $t539) === 0);
if ($t540) { break 1; }
F1541::run(($l19 + 696) & 0xFFFFFFFF, $l1, ($l24 + 4294967280) & 0xFFFFFFFF, $l59);
do {
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t541;
if (($addr = $l19 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $l76 + $t542;
$l74 = (($l74 <= (0.0))) ? $l74 : ((\ceil((($l74 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$t543 = ($l71 > $l74);
if ($t543) { break 1; }
$t544 = ($l74 != $l74);
if ($t544) { break 1; }
do {
$t545 = ($l71 == $l74);
if ($t545) { break 1; }
$l71 = $l74;
break 2;
} while (false);
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l74))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
} while (false);
__storeF64($l18, $l71);
$t546 = !(($l23 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN));
if ($t546) { break 6; }
do {
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t547;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l76 + $t548;
$l76 = (($l76 <= (0.0))) ? $l76 : ((\ceil((($l76 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$t549 = ($l74 > $l76);
if ($t549) { break 1; }
$t550 = ($l76 != $l76);
if ($t550) { break 1; }
do {
$t551 = ($l74 == $l76);
if ($t551) { break 1; }
$l74 = $l76;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
__storeF64($l2, $l74);
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l54 = ($l54 + 48) & 0xFFFFFFFF;
$l57 = ($l57 + 4) & 0xFFFFFFFF;
$l58 = ($l58 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t552 = $l44;
if ($t552) { break 1; }
F85::run($l46);
F85::run($l45);
} while (false);
$l23 = (\is_int($v64 = $l41 + $l43) ? $v64 : __add64($l41, $l43));
$t553 = (($l23 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t553) { break 4; }
$l41 = $l23;
continue 8;
} while (false);
F48::run(928337649, 923);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 965);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1002);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1014);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l49 = (\is_int($v64 = $l49 + -1) ? $v64 : __add64($l49, -1));
$l50 = (\is_int($v64 = $l50 + 1) ? $v64 : __add64($l50, 1));
$l23 = $l52;
continue 1;
}
} while (false);
break;
}
$t554 = ($l20 === 0);
if ($t554) { break 2; }
} while (false);
F85::run($l21);
} while (false);
do {
do {
do {
if (($addr = $l19 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t555 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t555;
$t556 = ($l62 === 0);
if ($t556) { break 1; }
if (($addr = $l19 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t557;
$l2 = $l54;
$l23 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t558 = ($l23 !== $l62);
if ($t558) { break 1; }
if (($addr = $l0 + 264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t559 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t559;
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t560;
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t561 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t561;
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t562 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t562;
if (($addr = $l16 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t563;
$l58 = $l9 & 1;
$l61 = 0;
break 2;
} while (false);
$l24 = ($l54 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
if (($addr = $l24 + 22) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 504, $t564);
if (($addr = $l24 + 30) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 512, $t565);
if (($addr = $l24 + 38) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l19 + 520, $t566);
if (($addr = $l24 + 46) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l19 + 528, $t567);
$l68 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
if (($addr = $l24 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t568;
if (($addr = $l24 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t569;
$l58 = ($l72 & 0xFFFFFFFF);
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t570;
$l59 = ($l56 & 0xFFFFFFFF);
$l60 = (((($l72 >> 32) & 4294967295)) & 0xFFFFFFFF);
$l63 = (((($l56 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($addr = $l24 + 20) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l64 = $t571;
$l18 = $l64 & 65535;
$l24 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t572 = (((int)(($l23 === 0))) === 0);
if ($t572) { break 1; }
$l23 = 0;
break 4;
} while (false);
$t573 = __loadI3216U((($l24 + 20) & 0xFFFFFFFF));
$t574 = ($t573 <= $l18);
if ($t574) { break 3; }
__copy($__bloodpdfEngineM, ($l24 + 48) & 0xFFFFFFFF, $l24, 48);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$l24 = ($l24 + 4294967248) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t575 = ($l61 === $l62);
if ($t575) { break 1; }
$l24 = 0;
do {
if (($addr = $l19 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = ($t576 + (__mul32((($l61 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t577 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t577;
$t578 = !(($l2 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t578) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t579 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t580 = __loadI32((($t579 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l24 = $t580;
} while (false);
$t581 = ($l24 < $l57);
if ($t581) { break 2; }
F48::run(928337649, 1103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t582 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t582;
if (($addr = $l19 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l67 = $t583;
$l66 = $l8 & 1;
$l75 = 0;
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
do {
do {
$t584 = ($l75 === $l67);
if ($t584) { break 1; }
$l18 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l19 + 648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t586 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = ($t586 + (__mul32((($l75 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
if (($addr = $l24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l64 = $t587;
$t588 = !(($l64 ^ \PHP_INT_MIN) < ($t585 ^ \PHP_INT_MIN));
if ($t588) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t590 = __loadI32((($t589 + (($l64 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l18 = $t590;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t592 = (($l18 ^ \PHP_INT_MIN) < ($t591 ^ \PHP_INT_MIN));
if ($t592) { break 2; }
F48::run(928337649, 1296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l19 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t594 = (((int)(($t593 === 0))) === 0);
if ($t594) { break 23; }
break 24;
} while (false);
$t595 = __loadI6416U($l24 + 20);
if (($addr = $l24 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t596;
$l68 = $l54;
$l23 = (\is_int($v64 = $t595 + $l68) ? $v64 : __add64($t595, $l68));
$l62 = ((($l23 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l23 : $l36;
if (($addr = $l24 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t597;
if (($addr = $l24 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t598;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l59 = ($t599 + ((($l18 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l19 + 472) & 0xFFFFFFFF, $l59, $l6);
if (($addr = $l59 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t601 = __loadI328U((($l59 + 2756) & 0xFFFFFFFF));
$t602 = F941::run($t600, $t601);
if (($addr = $l59 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t604 = __loadI328U((($l59 + 2724) & 0xFFFFFFFF));
$t605 = F941::run($t603, $t604);
$l71 = $t602 + $t605;
$l24 = 0;
$l11 = 0.0;
do {
do {
$t606 = $l66;
if ($t606) { break 1; }
$l77 = 0.0;
$l76 = $l71;
break 2;
} while (false);
$l77 = $l71 * (0.5);
do {
if (($addr = $l12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t607 = \ord($__bloodpdfEngineM[$addr]);
$t608 = $t607;
if ($t608) { break 1; }
$l76 = $l77;
break 2;
} while (false);
do {
$l23 = (\is_int($v64 = $l53 + $l23) ? $v64 : __add64($l53, $l23));
$t609 = !(($l23 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN));
if ($t609) { break 1; }
F45::run(928337649, 1338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t610 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t610;
$l55 = (\is_int($v64 = $l72 + 1) ? $v64 : __add64($l72, 1));
$t611 = ($l55 === 0);
if ($t611) { break 12; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t612;
$l23 = ((($l23 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN))) ? $l23 : $l56;
$l61 = ((($l23 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN))) ? $l53 : $l23;
$l74 = 0.0;
$l73 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l53;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t613 = ($l61 === $l23);
if ($t613) { break 2; }
do {
$t614 = (($l72 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t614) { break 1; }
F20::run(($l19 + 112) & 0xFFFFFFFF, $l23, 0, $l55, 0);
if (($addr = $l19 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t616 = (((int)(($t615 === 0))) === 0);
if ($t616) { break 15; }
if (($addr = $l19 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t617;
$l56 = (\is_int($v64 = $l70 + $l68) ? $v64 : __add64($l70, $l68));
$t618 = (($l56 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t618) { break 14; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t620 = !(($l56 ^ \PHP_INT_MIN) < ($t619 ^ \PHP_INT_MIN));
if ($t620) { break 13; }
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t622 = F945::run(($t621 + (__mul32((($l56 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l76 = $t622;
$t623 = ($l74 > $l76);
if ($t623) { break 1; }
$t624 = ($l76 != $l76);
if ($t624) { break 1; }
do {
$t625 = ($l74 == $l76);
if ($t625) { break 1; }
$l74 = $l76;
break 2;
} while (false);
$l74 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$t626 = (($l72 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t626) { continue 1; }
break;
}
F20::run(($l19 + 96) & 0xFFFFFFFF, $l53, 0, $l55, 0);
if (($addr = $l19 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t627 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t628 = (((int)(($t627 === 0))) === 0);
if ($t628) { break 10; }
if (($addr = $l19 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t629;
$l56 = (\is_int($v64 = $l70 + $l62) ? $v64 : __add64($l70, $l62));
$t630 = (($l56 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t630) { break 9; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t632 = !(($l56 ^ \PHP_INT_MIN) < ($t631 ^ \PHP_INT_MIN));
if ($t632) { break 8; }
$l53 = $l23;
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t633 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t634 = F945::run(($t633 + (__mul32((($l56 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l76 = $t634;
$t635 = ($l73 > $l76);
if ($t635) { continue 2; }
$l53 = $l23;
$t636 = ($l76 != $l76);
if ($t636) { continue 2; }
$l73 = (($l73 == $l76)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1]) : $l76;
$l53 = $l23;
continue 2;
} while (false);
break;
}
$l76 = ($l73 + $l74) * (0.5);
$l24 = 1;
} while (false);
if (($addr = $l19 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t637 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t637;
if (($addr = $l19 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t638 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l73 = $t638;
do {
$t639 = !__ltu64(((\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1))), $l62);
if ($t639) { break 1; }
$l23 = (\is_int($v64 = $l62 - $l68) ? $v64 : __sub64($l62, $l68));
$l72 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$t640 = (($l23 ^ \PHP_INT_MIN) < ($l72 ^ \PHP_INT_MIN));
if ($t640) { break 5; }
$l11 = $l7 * (__u64tof($l72));
} while (false);
$l75 = (\is_int($v64 = $l75 + 1) ? $v64 : __add64($l75, 1));
$l86 = $l76 + ($l73 + $l74);
do {
do {
$t641 = (($l9 & 1) === 0);
if ($t641) { break 1; }
if (($addr = $l59 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t642 = \ord($__bloodpdfEngineM[$addr]);
$t643 = ($t642 === 2);
if ($t643) { continue 3; }
F508::run(($l19 + 32) & 0xFFFFFFFF, ($l59 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
if (($addr = $l19 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t645 = ($t644 !== 1);
if ($t645) { break 1; }
if (($addr = $l19 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t646;
break 2;
} while (false);
F1620::run(($l19 + 16) & 0xFFFFFFFF, $l26, $l64);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t648 = ($t647 !== 0);
if ($t648) { continue 4; }
F1621::run($l19, $l26, $l64, 1246992);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t650 = ($t649 !== 1);
if ($t650) { continue 4; }
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t651;
} while (false);
do {
do {
$l76 = \unpack('e', \pack('q', $l23))[1];
if (($addr = $l59 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t652 = \ord($__bloodpdfEngineM[$addr]);
$l76 = (($t652) ? $l76 : ($l86 + $l76)) - $l11;
$t653 = (((int)(($l76 >= (0.0)))) === 0);
if ($t653) { break 1; }
$t654 = ($l76 != (0.0));
if ($t654) { break 2; }
} while (false);
$l76 = 0.0;
} while (false);
$l23 = (\is_int($v64 = $l62 - $l68) ? $v64 : __sub64($l62, $l68));
$t655 = (($l62 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t655) { break 5; }
$t656 = ($l23 === 0);
if ($t656) { continue 3; }
$l72 = ((($l68 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN))) ? $l62 : $l68;
$l76 = __fdiv($l76, (__u64tof($l23)));
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t657 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t657;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t658;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t659;
$l56 = ((($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l23;
$l18 = ($l68 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t660 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l61 = $t660;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t661 = ($l72 === $l68);
if ($t661) { continue 5; }
$t662 = ($l56 === $l68);
if ($t662) { break 6; }
$l23 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
do {
do {
$t663 = __loadI328U((($l2 + $l24) & 0xFFFFFFFF));
$t664 = $t663;
if ($t664) { break 1; }
$t665 = !(($l68 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t665) { break 6; }
$t666 = __loadI328U((($l54 + $l24) & 0xFFFFFFFF));
$t667 = ($t666 === 0);
if ($t667) { break 2; }
} while (false);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l68 = $l23;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t669 = ($t668 !== 0);
if ($t669) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l61);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l54);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l61, $l61, 1856675299);
if (($addr = $l19 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t670 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t670;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t671;
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t672);
__storeI64($l15 + 8, $l68);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l54);
} while (false);
$l24 = ($l54 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l24 + 8, $l76);
__storeI64($l24, 1);
$l68 = $l23;
continue 1;
}
} while (false);
F1625::run(($l19 + 696) & 0xFFFFFFFF, $l0, $l1, $l64, $l13, 1);
do {
do {
if (($addr = $l19 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = ($l24) ? ($l71 - $l76) : $l77;
$l84 = ($t673 - $l76) - $l11;
$t674 = (((int)(($l84 >= (0.0)))) === 0);
if ($t674) { break 1; }
$t675 = ($l84 != (0.0));
if ($t675) { break 2; }
} while (false);
$l84 = 0.0;
} while (false);
$l10 = $l84;
do {
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = ($t676 - $l76) - $l11;
$t677 = ($l84 > $l76);
if ($t677) { break 1; }
$l10 = $l84;
$t678 = ($l76 != $l76);
if ($t678) { break 1; }
do {
$t679 = ($l84 == $l76);
if ($t679) { break 1; }
$l10 = $l76;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l84))[1]))))[1];
} while (false);
$l61 = ((($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? $l51 : $l68;
$l8 = (int)((($l68 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN)));
$l72 = ($l8) ? $l62 : $l68;
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = $t680;
$l56 = ((($l68 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? $l69 : $l68;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t681;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t682 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t682;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t683;
$l53 = 0;
$l83 = 0.0;
$l24 = ($l54 << (3 & 31)) & 0xFFFFFFFF;
$l60 = ($l4 + $l24) & 0xFFFFFFFF;
$l18 = $l60;
$l63 = ($l22 + $l24) & 0xFFFFFFFF;
$l2 = $l63;
$l65 = ($l54 << (4 & 31)) & 0xFFFFFFFF;
$l24 = $l65;
$l23 = $l68;
$l81 = 0.0;
$l55 = 0;
$l82 = 0.0;
$l77 = 0.0;
$l73 = 0.0;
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
do {
do {
do {
do {
$t684 = ($l72 === $l23);
if ($t684) { break 1; }
$t685 = ($l61 === $l23);
if ($t685) { break 2; }
$t686 = ($l56 === $l23);
if ($t686) { break 3; }
if (($addr = $l18) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t687 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t687;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t688 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t688;
do {
$l54 = ($l57 + $l24) & 0xFFFFFFFF;
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t689 = \ord($__bloodpdfEngineM[$addr]);
$t690 = ($t689 !== 1);
if ($t690) { break 1; }
$t691 = __loadF64((($l54 + 8) & 0xFFFFFFFF));
$l76 = $l6 * (__fdiv($t691, (100.0)));
$t692 = ($l74 > $l76);
if ($t692) { break 20; }
$t693 = ($l76 != $l76);
if ($t693) { break 20; }
$t694 = ($l74 != $l76);
if ($t694) { break 21; }
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
break 21;
} while (false);
do {
$t695 = (($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t695) { break 1; }
F48::run(928337649, 1626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l54 = ($l58 + $l24) & 0xFFFFFFFF;
if (($addr = $l54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t696 = \ord($__bloodpdfEngineM[$addr]);
$t697 = ($t696 === 1);
if ($t697) { break 18; }
$l81 = $l81 + $l71;
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
$l76 = $l71;
break 20;
} while (false);
$t698 = (((int)(($l84 > $l73))) === 0);
if ($t698) { break 8; }
$l74 = $l84 - $l73;
$t699 = ($l55 === 0);
if ($t699) { break 7; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l71 = __fdiv($l74, (__u64tof($l55)));
$l54 = $l63;
$l2 = $l60;
$l23 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t700 = ($l72 === $l23);
if ($t700) { break 9; }
$t701 = ($l56 === $l23);
if ($t701) { break 4; }
do {
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t702 = \ord($__bloodpdfEngineM[$addr]);
$t703 = $t702;
if ($t703) { break 1; }
$t704 = !(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t704) { break 6; }
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t705 = \ord($__bloodpdfEngineM[$addr]);
$t706 = $t705;
if ($t706) { break 1; }
$l76 = $l71;
do {
$t707 = (((int)(($l81 > (0.001)))) === 0);
if ($t707) { break 1; }
$t708 = !(($l23 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t708) { break 8; }
if (($addr = $l54) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t709 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l74 * (__fdiv($t709, $l81));
} while (false);
$t710 = !(($l23 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t710) { break 8; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2, $l76 + $t711);
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l54 = ($l54 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(928337649, 1603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1608);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1690);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1694);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1705);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1718);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t712 = ($l53 === 0);
if ($t712) { break 1; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l80 = __fdiv($l74, (__u64tof($l53)));
$l2 = $l60;
$l23 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t713 = ($l72 === $l23);
if ($t713) { break 6; }
$t714 = ($l56 === $l23);
if ($t714) { break 3; }
do {
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t715 = \ord($__bloodpdfEngineM[$addr]);
$t716 = $t715;
if ($t716) { break 1; }
$t717 = !(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t717) { break 5; }
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t718 = \ord($__bloodpdfEngineM[$addr]);
$t719 = ($t718 !== 1);
if ($t719) { break 1; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t720 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t720;
$l71 = $l80;
do {
$t721 = (((int)(($l83 > (0.001)))) === 0);
if ($t721) { break 1; }
$l73 = $l76;
do {
$t722 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$l71 = $t722;
$t723 = ($l76 > $l71);
if ($t723) { break 1; }
$l73 = $l76;
$t724 = ($l71 != $l71);
if ($t724) { break 1; }
do {
$t725 = ($l76 == $l71);
if ($t725) { break 1; }
$l73 = $l71;
break 2;
} while (false);
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l71))[1]) & (\unpack('q', \pack('e', $l76))[1]))))[1];
} while (false);
$l71 = $l74 * (__fdiv($l73, $l83));
} while (false);
__storeF64($l2, $l71 + $l76);
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t726 = $l8;
if ($t726) { break 3; }
break 5;
} while (false);
F48::run(928337649, 1732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1737);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = (\is_int($v64 = $l62 - $l68) ? $v64 : __sub64($l62, $l68));
$l76 = __fdiv($l74, (__u64tof($l23)));
$l24 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t727 = ($l23 === 0);
if ($t727) { break 2; }
if (($addr = $l24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t728 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l24, $l76 + $t728);
$l23 = (\is_int($v64 = $l23 + -1) ? $v64 : __add64($l23, -1));
$l24 = ($l24 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t729 = (((int)(($l10 > $l77))) === 0);
if ($t729) { break 1; }
$l74 = $l10 - $l77;
do {
$t730 = ($l55 === 0);
if ($t730) { break 1; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l71 = __fdiv($l74, (__u64tof($l55)));
$l2 = $l63;
$l23 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t731 = ($l72 === $l23);
if ($t731) { break 3; }
$t732 = ($l56 === $l23);
if ($t732) { break 10; }
do {
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t733 = \ord($__bloodpdfEngineM[$addr]);
$t734 = $t733;
if ($t734) { break 1; }
$t735 = !(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t735) { break 10; }
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t736 = \ord($__bloodpdfEngineM[$addr]);
$t737 = $t736;
if ($t737) { break 1; }
$l76 = $l71;
do {
$t738 = (((int)(($l81 > (0.001)))) === 0);
if ($t738) { break 1; }
$t739 = !(($l23 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t739) { break 10; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t740 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l74 * (__fdiv($t740, $l81));
} while (false);
$t741 = !(($l23 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t741) { break 8; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t742 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2, $l76 + $t742);
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t743 = ($l53 === 0);
if ($t743) { break 1; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l73 = __fdiv($l74, (__u64tof($l53)));
$l2 = $l63;
$l23 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t744 = ($l72 === $l23);
if ($t744) { break 2; }
$t745 = ($l56 === $l23);
if ($t745) { break 5; }
do {
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t746 = \ord($__bloodpdfEngineM[$addr]);
$t747 = $t746;
if ($t747) { break 1; }
$t748 = !(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t748) { break 5; }
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t749 = \ord($__bloodpdfEngineM[$addr]);
$t750 = ($t749 !== 1);
if ($t750) { break 1; }
$l76 = $l73;
do {
$t751 = (((int)(($l83 > (0.001)))) === 0);
if ($t751) { break 1; }
do {
if (($addr = $l60) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t752 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l71 = $t752;
$t753 = __loadF64((($l18 + 8) & 0xFFFFFFFF));
$l76 = $t753;
$t754 = ($l71 > $l76);
if ($t754) { break 1; }
$t755 = ($l76 != $l76);
if ($t755) { break 1; }
do {
$t756 = ($l71 == $l76);
if ($t756) { break 1; }
$l71 = $l76;
break 2;
} while (false);
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l71))[1]))))[1];
} while (false);
$l76 = $l74 * (__fdiv($l71, $l83));
} while (false);
$t757 = !(($l23 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t757) { break 4; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2, $l76 + $t758);
} while (false);
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l60 = ($l60 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l59 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t759 = \ord($__bloodpdfEngineM[$addr]);
$t760 = ($t759 === 2);
if ($t760) { continue 13; }
F508::run(($l19 + 80) & 0xFFFFFFFF, ($l59 + 1448) & 0xFFFFFFFF, $l6);
do {
do {
if (($addr = $l19 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t761 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t762 = ($t761 !== 1);
if ($t762) { break 1; }
if (($addr = $l19 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t763 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t763;
break 2;
} while (false);
F1620::run(($l19 + 64) & 0xFFFFFFFF, $l26, $l64);
if (($addr = $l19 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t764 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t765 = ($t764 !== 0);
if ($t765) { continue 14; }
F1621::run(($l19 + 48) & 0xFFFFFFFF, $l26, $l64, 1246992);
if (($addr = $l19 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t766 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t767 = ($t766 !== 1);
if ($t767) { continue 14; }
if (($addr = $l19 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t768 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t768;
} while (false);
do {
do {
$l76 = \unpack('e', \pack('q', $l23))[1];
if (($addr = $l59 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t769 = \ord($__bloodpdfEngineM[$addr]);
$l76 = (($t769) ? $l76 : ($l86 + $l76)) - $l11;
$t770 = (((int)(($l76 >= (0.0)))) === 0);
if ($t770) { break 1; }
$t771 = ($l76 != (0.0));
if ($t771) { break 2; }
} while (false);
$l76 = 0.0;
} while (false);
$t772 = (((int)(($l76 > ($l82 + (0.001))))) === 0);
if ($t772) { continue 13; }
$l71 = $l76 - $l82;
do {
do {
do {
do {
do {
$t773 = ($l55 === 0);
if ($t773) { break 1; }
$l24 = ($l57 + $l65) & 0xFFFFFFFF;
$l18 = ($l58 + $l65) & 0xFFFFFFFF;
$l74 = __fdiv($l71, (__u64tof($l55)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t774 = ($l72 === $l68);
if ($t774) { continue 19; }
$t775 = ($l56 === $l68);
if ($t775) { break 6; }
do {
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t776 = \ord($__bloodpdfEngineM[$addr]);
$t777 = $t776;
if ($t777) { break 1; }
$t778 = !(($l68 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t778) { break 6; }
if (($addr = $l18) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t779 = \ord($__bloodpdfEngineM[$addr]);
$t780 = $t779;
if ($t780) { break 1; }
$l76 = $l74;
do {
$t781 = (((int)(($l81 > (0.001)))) === 0);
if ($t781) { break 1; }
$t782 = !(($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t782) { break 6; }
if (($addr = $l63) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t783 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $l71 * (__fdiv($t783, $l81));
} while (false);
$t784 = !(($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t784) { break 4; }
if (($addr = $l63) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t785 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l63, $l76 + $t785);
} while (false);
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 16) & 0xFFFFFFFF;
$l63 = ($l63 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t786 = ($l53 === 0);
if ($t786) { continue 17; }
$l74 = __fdiv($l71, (__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l56 = ((($l69 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l69;
$l18 = ($l68 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t787 = ($l72 === $l68);
if ($t787) { continue 24; }
$t788 = ($l56 === $l68);
if ($t788) { break 3; }
$l23 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
do {
do {
$t789 = __loadI328U((($l57 + $l24) & 0xFFFFFFFF));
$t790 = $t789;
if ($t790) { break 1; }
$t791 = !(($l68 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t791) { break 2; }
$l2 = ($l58 + $l24) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t792 = \ord($__bloodpdfEngineM[$addr]);
$t793 = ($t792 === 1);
if ($t793) { break 4; }
} while (false);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l68 = $l23;
continue 2;
} while (false);
break;
}
F48::run(928337649, 2025);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t794 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l76 = $t794;
$l73 = $l74;
$t795 = (((int)(($l83 > (0.001)))) === 0);
if ($t795) { break 4; }
$t796 = __loadF64((($l4 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l73 = $t796;
$t797 = ($l73 > $l76);
if ($t797) { break 2; }
$t798 = ($l76 != $l76);
if ($t798) { break 2; }
$l77 = $l76;
$t799 = ($l73 != $l76);
if ($t799) { break 3; }
$l77 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l76))[1]) & (\unpack('q', \pack('e', $l73))[1]))))[1];
break 3;
} while (false);
F48::run(928337649, 2020);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l77 = $l73;
} while (false);
$l73 = $l71 * (__fdiv($l77, $l83));
} while (false);
$l76 = $l76 + $l73;
do {
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t800 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t801 = ($t800 !== 0);
if ($t801) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l70);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l58);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l70, $l70, 1856675299);
if (($addr = $l19 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l58 = $t802;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t803 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t803;
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t804 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l15 + 16, $t804);
__storeI64($l15 + 8, $l68);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l58);
} while (false);
$l24 = ($l58 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l24 + 8, $l76);
__storeI64($l24, 1);
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t805;
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = $t806;
$l68 = $l23;
continue 1;
}
} while (false);
F48::run(928337649, 2006);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1993);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1982);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1978);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1889);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1861);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1842);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1829);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1818);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1814);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l76 = $l74;
do {
$t807 = __loadF64((($l54 + 8) & 0xFFFFFFFF));
$l80 = $t807;
$t808 = ($l74 > $l80);
if ($t808) { break 1; }
$l76 = $l74;
$t809 = ($l80 != $l80);
if ($t809) { break 1; }
do {
$t810 = ($l74 == $l80);
if ($t810) { break 1; }
$l76 = $l80;
break 2;
} while (false);
$l76 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l80))[1]) & (\unpack('q', \pack('e', $l74))[1]))))[1];
} while (false);
$l53 = (\is_int($v64 = $l53 + 1) ? $v64 : __add64($l53, 1));
$l83 = $l83 + $l76;
break 2;
} while (false);
$l76 = $l74;
} while (false);
$l73 = $l73 + $l74;
$l77 = $l77 + $l71;
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
$l18 = ($l18 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l82 = $l82 + $l76;
continue 1;
}
} while (false);
break;
}
F48::run(928337649, 1532);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1528);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1511);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1383);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1387);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1369);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(928337649, 1345);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t811 = __loadI6416U($l18 + 20);
$t812 = __loadI6432U($l18 + 4);
$l23 = $t812;
$l68 = (\is_int($v64 = $t811 + $l23) ? $v64 : __add64($t811, $l23));
$l68 = ((($l68 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l68 : $l36;
$l61 = (\is_int($v64 = $l61 + 1) ? $v64 : __add64($l61, 1));
do {
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t813 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l24 = ($t813 + ((($l24 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t814 = __loadI328U((($l24 + 1464) & 0xFFFFFFFF));
$t815 = $t814;
if ($t815 === 0) { break 2; } elseif ($t815 === 1) { continue 4; } elseif ($t815 === 2) { break 1; } else { continue 4; }
} while (false);
$t816 = __loadF64((($l24 + 1456) & 0xFFFFFFFF));
$l74 = $t816;
$t817 = ($l74 > (0.0));
if ($t817) { break 2; }
continue 3;
} while (false);
F1620::run(($l19 + 128) & 0xFFFFFFFF, $l26, $l2);
if (($addr = $l19 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t819 = ($t818 !== 1);
if ($t819) { continue 2; }
if (($addr = $l19 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t820 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t820;
} while (false);
do {
do {
do {
$t821 = $l58;
if ($t821) { break 1; }
$l72 = ((($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l23;
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t822 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t822;
$l56 = ((($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN))) ? $l70 : $l23;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t823 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t823;
$l53 = 0;
$l71 = 0.0;
$l68 = $l23;
$l76 = 0.0;
break 2;
} while (false);
$l56 = (\is_int($v64 = $l68 - $l23) ? $v64 : __sub64($l68, $l23));
$t824 = (($l68 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t824) { break 2; }
$t825 = ($l56 === 0);
if ($t825) { continue 3; }
$l72 = ((($l23 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN))) ? $l68 : $l23;
$l76 = __fdiv($l74, (__u64tof($l56)));
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t826 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t826;
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t827 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t827;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t828 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t828;
$l56 = ((($l53 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l53;
$l18 = ($l23 & 0xFFFFFFFF);
$l24 = ($l18 << (4 & 31)) & 0xFFFFFFFF;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t829;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t830 = ($l72 === $l23);
if ($t830) { continue 5; }
$t831 = ($l56 === $l23);
if ($t831) { break 6; }
$l68 = (\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1));
do {
do {
$t832 = __loadI328U((($l2 + $l24) & 0xFFFFFFFF));
$t833 = $t832;
if ($t833) { break 1; }
$t834 = !(($l23 ^ \PHP_INT_MIN) < ($l70 ^ \PHP_INT_MIN));
if ($t834) { break 9; }
$t835 = __loadI328U((($l54 + $l24) & 0xFFFFFFFF));
$t836 = ($t835 === 0);
if ($t836) { break 2; }
} while (false);
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = $l68;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t837 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t838 = ($t837 !== 0);
if ($t838) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l53);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l2);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l53, $l53, 1856675299);
if (($addr = $l19 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t839 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t839;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t840 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t840;
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t841 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 16, $t841);
__storeI64($l14 + 8, $l23);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l2);
} while (false);
$l24 = ($l2 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l24 + 8, $l76);
__storeI64($l24, 1);
$l23 = $l68;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l18 = ($l68 & 0xFFFFFFFF);
$l24 = ($l54 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t842 = ($l72 === $l68);
if ($t842) { break 3; }
$t843 = ($l56 === $l68);
if ($t843) { break 8; }
do {
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t844 = \ord($__bloodpdfEngineM[$addr]);
$t845 = ($t844 !== 1);
if ($t845) { break 1; }
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t846 = __loadF64((($l24 + 8) & 0xFFFFFFFF));
$l76 = $l76 + $t846;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t847 = !(($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t847) { break 1; }
$l68 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
$l53 = (\is_int($v64 = $l53 + 1) ? $v64 : __add64($l53, 1));
$t848 = __loadF64((($l22 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l71 = $l71 + $t848;
continue 2;
} while (false);
break;
}
F48::run(928337649, 1207);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t849 = (((int)(($l74 > ($l76 + (0.001))))) === 0);
if ($t849) { continue 2; }
$t850 = ($l53 === 0);
if ($t850) { continue 2; }
$l73 = $l74 - $l76;
$l74 = __fdiv($l73, (__u64tof($l53)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l56 = ((($l70 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN))) ? $l23 : $l70;
$l24 = ($l23 & 0xFFFFFFFF);
$l18 = ($l24 + 4294967295) & 0xFFFFFFFF;
$l24 = ($l54 + (($l24 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l68 = $l23;
$t851 = ($l72 === $l68);
if ($t851) { continue 4; }
$t852 = ($l56 === $l68);
if ($t852) { break 8; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l23 = (\is_int($v64 = $l68 + 1) ? $v64 : __add64($l68, 1));
if (($addr = $l24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t853 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t853;
$l24 = ($l24 + 16) & 0xFFFFFFFF;
$t854 = $l2;
if ($t854) { continue 1; }
break;
}
$l76 = $l74;
do {
$t855 = (((int)(($l71 > (0.001)))) === 0);
if ($t855) { break 1; }
$t856 = !(($l68 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t856) { break 9; }
$t857 = __loadF64((($l22 + (($l18 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l76 = $l73 * (__fdiv($t857, $l71));
} while (false);
do {
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t858 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t859 = ($t858 !== 0);
if ($t859) { break 1; }
__storeI64($l19 + 712, 0);
__storeI64($l19 + 704, $l70);
__storeI32($l19 + 700, 0);
__storeI32($l19 + 696, $l54);
F947::run(($l19 + 696) & 0xFFFFFFFF, $l70, $l70, 1856675299);
if (($addr = $l19 + 696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t860;
if (($addr = $l19 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t861;
if (($addr = $l19 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t862 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 16, $t862);
__storeI64($l14 + 8, $l68);
__storeI32($l14 + 4, 0);
__storeI32($l14, $l54);
} while (false);
$l24 = ($l54 + (($l18 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l24 + 8, $l76);
__storeI64($l24, 1);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t863 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t863;
continue 1;
}
} while (false);
break;
}
F45::run(928337649, 1144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(928337649, 1240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = ($l54 + (__mul32((($l23 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI3216($l24 + 20, $l64);
if (($addr = $l19 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 22, $t864);
if (($addr = $l19 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 30, $t865);
if (($addr = $l19 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t866 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l24 + 38, $t866);
if (($addr = $l19 + 528) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t867 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l24 + 46, $t867);
__storeI32($l24 + 16, $l57);
__storeI64($l24, $l59 | ($l63 << (32 & 63)));
__storeI64($l24 + 8, $l58 | ($l60 << (32 & 63)));
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$l23 = $l68;
continue 1;
}
} while (false);
if (($addr = $l19 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t868 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t869 = ($t868 === 0);
if ($t869) { break 2; }
} while (false);
$t870 = __loadI6432U($l19 + 648);
F85::run($t870);
} while (false);
$__bloodpdfEngineG0 = ($l19 + 4016) & 0xFFFFFFFF;
}
}
