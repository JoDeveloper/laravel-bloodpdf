<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1117 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
$l58 = 0.0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0;
$l23 = ($__bloodpdfEngineG0 - 1088) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l23;
$l24 = ($l4 + 624) & 0xFFFFFFFF;
$l25 = ($l1 + 240) & 0xFFFFFFFF;
$l26 = ($l1 + 120) & 0xFFFFFFFF;
$l27 = ($l1 + 168) & 0xFFFFFFFF;
$l28 = ($l1 + 216) & 0xFFFFFFFF;
$l29 = ($l23 + 240) & 0xFFFFFFFF;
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
$t0 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l30 = 0;
do {
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
if (($addr = $l1 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3 & 1;
if ($t4) { break 1; }
$t5 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
$t6 = __loadI328U((($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF));
$l31 = $t6;
$t7 = ($l31 > 26);
if ($t7) { break 1; }
$t8 = ((((1 << ($l31 & 31)) & 0xFFFFFFFF) & 100630528) === 0);
if ($t8) { break 1; }
F1119::run($l3, $l2);
F98::run($l2, 1094917, 14);
$l30 = 1;
} while (false);
$t9 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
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
$l32 = ($l6 & 0xFFFFFFFF);
$l31 = ($l4 + ((($l32 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = $t10;
if ($t11 === 0) { break 3; } elseif ($t11 === 1) { break 4; } elseif ($t11 === 2) { break 5; } elseif ($t11 === 3) { break 6; } elseif ($t11 === 4) { break 7; } elseif ($t11 === 5) { break 8; } elseif ($t11 === 6) { break 1; } elseif ($t11 === 7) { break 9; } elseif ($t11 === 8) { break 1; } elseif ($t11 === 9) { break 10; } elseif ($t11 === 10) { break 1; } elseif ($t11 === 11) { break 11; } elseif ($t11 === 12) { break 12; } elseif ($t11 === 13) { break 13; } elseif ($t11 === 14) { break 2; } elseif ($t11 === 15) { break 14; } elseif ($t11 === 16) { break 15; } elseif ($t11 === 17) { break 16; } elseif ($t11 === 18) { break 17; } elseif ($t11 === 19) { break 18; } elseif ($t11 === 20) { break 19; } elseif ($t11 === 21) { break 20; } elseif ($t11 === 22) { break 22; } elseif ($t11 === 23) { break 21; } elseif ($t11 === 24) { break 23; } elseif ($t11 === 25) { break 24; } elseif ($t11 === 26) { break 25; } else { break 3; }
} while (false);
F1119::run($l3, $l2);
F98::run($l2, 1094861, 2);
F721::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
break 63;
} while (false);
$t12 = __loadI64((($l31 + 16) & 0xFFFFFFFF));
$l33 = $t12;
$t13 = ($l33 === 0);
if ($t13) { break 62; }
if (($addr = $l31 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t14;
F1119::run($l3, $l2);
if (($addr = $l31 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l35 = $t15;
$l32 = ($l35 + 152) & 0xFFFFFFFF;
$l36 = $l33;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l37 = 0;
$t16 = ($l36 === 0);
if ($t16) { break 2; }
$t17 = __loadI32((($l32 + 128) & 0xFFFFFFFF));
$l38 = $t17;
do {
do {
do {
do {
$t18 = ($l22 === 0);
if ($t18) { break 1; }
$t19 = ($l38 < 14);
if ($t19) { break 3; }
$t20 = ($l38 < $l22);
if ($t20) { break 2; }
break 3;
} while (false);
$t21 = F1416::run($l10, $l11, $l38);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 2; }
} while (false);
if (($addr = $l32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 !== 0);
if ($t24) { break 2; }
} while (false);
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1));
$l32 = ($l32 + 312) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l39 = (\is_int($v64 = $l6 + 2) ? $v64 : __add64($l6, 2));
$t25 = !(($l39 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
$t26 = !(($l39 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t26) { break 30; }
$t27 = __loadI328U((($l4 + (__mul32((($l39 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF));
$t28 = ($t27 !== 3);
if ($t28) { break 1; }
$l39 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l32 = ($l4 + (__mul32((($l39 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
if (($addr = $l32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = ($t29 !== 19);
if ($t30) { break 1; }
if (($addr = $l32 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t31;
if (($addr = $l32 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t32;
$l38 = ($l32 + 40) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l23 + 768) & 0xFFFFFFFF, $l38, 64);
if (($addr = $l32 + 169) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ($t33 !== 1);
if ($t34) { break 1; }
$t35 = (((int)(($l41 > (0.0)))) === 0);
if ($t35) { break 1; }
$t36 = (((int)(($l40 > (0.0)))) === 0);
if ($t36) { break 1; }
if (($addr = $l32 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t38 = (($t37 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t38) { break 1; }
$l42 = ($l32 + 8) & 0xFFFFFFFF;
F1417::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l42, $l9, ($l32 + 104) & 0xFFFFFFFF);
if (($addr = $l23 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t39 = \ord($__bloodpdfEngineM[$addr]);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l23 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t42;
$t43 = (($l32 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN));
if ($t43) { break 2; }
F48::run(503956476, 570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = $l6;
break 2;
} while (false);
if (($addr = $l23 + 260) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t44;
if (($addr = $l23 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t45;
__storeI328($l23 + 168, 0);
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t47 = __loadI32((($t46 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t48 = F1418::run($l0, $l1, $t47, ($l23 + 168) & 0xFFFFFFFF);
$l32 = $t48;
F98::run($l2, 1094001, 2);
$l37 = 1;
do {
$t49 = F1419::run(($l23 + 768) & 0xFFFFFFFF);
$t50 = $t49 & 1;
if ($t50) { break 1; }
F1420::run($l2, $l42, $l38, $l9, 8);
F98::run($l2, 1094034, 4);
} while (false);
F1421::run($l2, $l44, $l43);
F1422::run($l2, 1220912, $l32);
F98::run($l2, 1094819, 8);
F1423::run($l1, $l2, $l35, $l33, $l9, $l10, $l11, $l22);
F98::run($l2, 1094853, 5);
F721::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
} while (false);
$l42 = 1;
do {
$l6 = (\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1));
$t51 = !(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t51) { break 1; }
$t52 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t52) { break 29; }
$l32 = ($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
if (($addr = $l32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$l38 = ($t53 + 4294967277) & 0xFFFFFFFF;
$t54 = (($l38 & 255) > 2);
if ($t54) { break 1; }
$l38 = (($l38 << (2 & 31)) & 0xFFFFFFFF) & 1020;
if (($addr = $l38 + 1221044) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t56 = __loadI64((($l32 + $t55) & 0xFFFFFFFF));
$l6 = $t56;
$t57 = (($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
if (($addr = $l38 + 1221032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t59 = __loadI32((($l32 + $t58) & 0xFFFFFFFF));
$l38 = (($l6 === 0)) ? 1298688 : $t59;
$l32 = ($l38 + 75) & 0xFFFFFFFF;
if (($addr = $l38 + 35) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t61 = ($l6 === 0);
if ($t61) { break 2; }
if (($addr = $l32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t62;
$l32 = ($l32 + 40) & 0xFFFFFFFF;
$t63 = ($l38 === ($l35 & 255));
if ($t63) { continue 1; }
break;
}
$l42 = 0;
} while (false);
$t64 = $l37;
if ($t64) { break 51; }
do {
do {
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t65 = \ord($__bloodpdfEngineM[$addr]);
$t66 = ((($l42 & (($l34 | $t65) ^ 4294967295)) & ((int)(($l36 !== 0)))) !== 1);
if ($t66) { break 1; }
$t67 = ($l21 < 8);
if ($t67) { break 2; }
} while (false);
F98::run($l2, 1093962, 8);
if (($addr = $l31 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1423::run($l1, $l2, $t68, $l33, $l9, $l10, $l11, $l22);
F98::run($l2, 1093992, 8);
break 52;
} while (false);
F98::run($l2, 1093971, 8);
if (($addr = $l31 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t69;
F1423::run($l1, $l2, $l31, $l33, $l9, $l10, $l11, $l22);
F98::run($l2, 1093992, 8);
$l6 = 0;
F78::run($l23, 0, 0, 0, 624, $l33, 0, 1007912953);
__storeI64($l23 + 752, 0);
__storeI32($l23 + 748, 0);
if (($addr = $l23 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l23 + 760, $t70);
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI6432($l23 + 744, $t71);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t72 = ($l33 === 0);
if ($t72) { break 2; }
__copy($__bloodpdfEngineM, ($l23 + 432) & 0xFFFFFFFF, $l31, 312);
F1424::run(($l23 + 432) & 0xFFFFFFFF);
__storeI32($l23 + 725, 4278190080);
$t73 = F280::run(($l23 + 744) & 0xFFFFFFFF, 624, 1007912953);
$l32 = $t73;
__storeI328($l32, 25);
__copy($__bloodpdfEngineM, ($l32 + 8) & 0xFFFFFFFF, ($l23 + 432) & 0xFFFFFFFF, 312);
if (($addr = $l23 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t74 + 1) ? $v64 : __add64($t74, 1));
__storeI64($l23 + 752, $l6);
$l33 = (\is_int($v64 = $l33 + -1) ? $v64 : __add64($l33, -1));
$l31 = ($l31 + 312) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l23 + 744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t75;
$t76 = F1425::run($l0, $l1, (($l6 === 0)) ? 1298688 : $l31, $l6, 1, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l32 = $t76;
if (($addr = $l23 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($l31, $l6, $t77);
F1426::run($l2, $l32);
F721::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
break 51;
} while (false);
if (($addr = $l1 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t78 = \ord($__bloodpdfEngineM[$addr]);
$t79 = ($t78 === 0);
if ($t79) { break 61; }
if (($addr = $l31 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t80;
F1119::run($l3, $l2);
F1415::run($l1, $l2, $l31);
__storeI328($l1 + 273, 1);
break 61;
} while (false);
if (($addr = $l1 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$t82 = ($t81 === 0);
if ($t82) { break 60; }
F1119::run($l3, $l2);
F98::run($l2, 1094912, 4);
__storeI328($l1 + 273, 0);
break 60;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t83;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t84;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t85;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t86;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t87;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t88;
$t89 = F74::run($l25, 48, 1007912953);
$l31 = $t89;
__storeF64($l31 + 40, $l48);
__storeF64($l31 + 32, $l47);
__storeF64($l31 + 24, $l46);
__storeF64($l31 + 16, $l45);
__storeF64($l31 + 8, $l40);
__storeF64($l31, $l41);
F1119::run($l3, $l2);
F98::run($l2, 1094001, 2);
break 59;
} while (false);
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t90;
$t91 = (((int)(($l36 === 0))) === 0);
if ($t91) { break 56; }
$l45 = 0.0;
$l48 = 1.0;
$l40 = 0.0;
$l41 = 0.0;
$l46 = 0.0;
$l47 = 1.0;
break 57;
} while (false);
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t92;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t93;
F1119::run($l3, $l2);
$t94 = F896::run($l0, $l1, $l40, $l41);
F1426::run($l2, $t94);
break 57;
} while (false);
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t95;
F1119::run($l3, $l2);
$l33 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t96 = F1427::run($l4, $l5, $l33, $l7, 0);
$l36 = $t96;
do {
$t97 = ($l21 > 7);
if ($t97) { break 1; }
$t98 = (($l33 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t98) { break 54; }
} while (false);
F98::run($l2, 1094001, 2);
$t99 = F896::run($l0, $l1, $l41, $l41);
F1426::run($l2, $t99);
break 56;
} while (false);
if (($addr = $l31 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t100;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t101;
F1119::run($l3, $l2);
$l33 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t102 = F1427::run($l4, $l5, $l33, $l7, 1);
$l36 = $t102;
do {
$t103 = ($l21 > 7);
if ($t103) { break 1; }
$t104 = (($l33 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t104) { break 52; }
} while (false);
F98::run($l2, 1094001, 2);
$t105 = F1428::run($l0, $l1, $l41, $l41, $l32);
F1426::run($l2, $t105);
break 55;
} while (false);
if (($addr = $l31 + 8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t106;
F1119::run($l3, $l2);
$t107 = ($l21 < 8);
if ($t107) { break 47; }
break 48;
} while (false);
if (($addr = $l31 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t108;
if (($addr = $l31 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t109;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t110;
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t111;
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t112;
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t113;
F1119::run($l3, $l2);
__storeF64($l23 + 856, $l40);
__storeF64($l23 + 848, -$l41);
__storeF64($l23 + 840, -$l48);
__storeF64($l23 + 832, $l47);
__storeF64($l23 + 864, $l46 + ($l9 * $l41));
__storeF64($l23 + 872, ($l9 * ((1.0) - $l40)) - $l45);
F1429::run(($l23 + 232) & 0xFFFFFFFF, $l1, ($l23 + 832) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l1, ($l23 + 232) & 0xFFFFFFFF, 48);
F1430::run($l2, ($l23 + 832) & 0xFFFFFFFF);
break 53;
} while (false);
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t114;
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t115;
F1119::run($l3, $l2);
do {
$t116 = (((int)(($l41 > (0.0)))) === 0);
if ($t116) { break 1; }
$t117 = ($l40 > (0.0));
if ($t117) { break 44; }
} while (false);
F98::run($l2, 1094208, 11);
break 44;
} while (false);
if (($addr = $l31 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t118 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t118;
F1119::run($l3, $l2);
if (($addr = $l31 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t120;
F1431::run($l2, (($l36 === 0)) ? 1298688 : $t119, $l36, $l9);
$t121 = ($l32 === 0);
if ($t121) { break 41; }
F98::run($l2, 1094039, 5);
break 51;
} while (false);
if (($addr = $l31 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l23 + 428, $t122);
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t124 = (((int)(($t123 > (0.0)))) === 0);
if ($t124) { break 50; }
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t126 = (((int)(($t125 > (0.0)))) === 0);
if ($t126) { break 50; }
F1432::run($l0, $l1, $l2, $l3, ($l31 + 8) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, ($l23 + 428) & 0xFFFFFFFF, $l9);
break 50;
} while (false);
if (($addr = $l31 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l23 + 424, $t127);
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t129 = (((int)(($t128 > (0.0)))) === 0);
if ($t129) { break 49; }
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t131 = (((int)(($t130 > (0.0)))) === 0);
if ($t131) { break 49; }
__storeI64($l23 + 136, 0);
__storeI64($l23 + 144, 0);
__storeI64($l23 + 152, 0);
__storeI64($l23 + 160, 0);
$l32 = ($l31 + 8) & 0xFFFFFFFF;
if (($addr = $l31 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1433::run($l0, $l1, $l2, $l3, 0, $l32, $l32, ($l31 + 40) & 0xFFFFFFFF, ($l23 + 136) & 0xFFFFFFFF, ($l23 + 424) & 0xFFFFFFFF, $t132, $l9);
break 49;
} while (false);
if (($addr = $l31 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l23 + 420, $t133);
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t135 = (((int)(($t134 > (0.0)))) === 0);
if ($t135) { break 48; }
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t137 = (((int)(($t136 > (0.0)))) === 0);
if ($t137) { break 48; }
if (($addr = $l31 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1433::run($l0, $l1, $l2, $l3, 1, ($l31 + 8) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, ($l31 + 72) & 0xFFFFFFFF, ($l31 + 136) & 0xFFFFFFFF, ($l23 + 420) & 0xFFFFFFFF, $t138, $l9);
break 48;
} while (false);
if (($addr = $l31 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t139;
__storeI32($l23 + 416, $l38);
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t140;
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t141;
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t142;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t143;
if (($addr = $l31 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t144 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t144;
if (($addr = $l31 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t145;
F1119::run($l3, $l2);
$t146 = ($l41 <= (0.0));
if ($t146) { break 47; }
$l38 = $l38 >> (24 & 31);
$t147 = ($l38 === 0);
if ($t147) { break 47; }
$t148 = ($l32 === 0);
if ($t148) { break 47; }
$t149 = ($l32 === 1);
if ($t149) { break 47; }
$t150 = ($l45 <= (0.0));
if ($t150) { break 47; }
$t151 = ($l47 <= (0.0));
if ($t151) { break 47; }
$l37 = ($l31 + 8) & 0xFFFFFFFF;
F98::run($l2, 1094001, 2);
F1434::run($l0, $l1, $l2, $l38);
F1435::run(($l23 + 232) & 0xFFFFFFFF, ($l31 + 40) & 0xFFFFFFFF, $l45, $l47);
do {
do {
do {
do {
$t152 = $l32;
if ($t152 === 0) { break 3; } elseif ($t152 === 1) { break 3; } elseif ($t152 === 2) { break 3; } elseif ($t152 === 3) { break 3; } elseif ($t152 === 4) { break 3; } elseif ($t152 === 5) { break 4; } elseif ($t152 === 6) { break 1; } elseif ($t152 === 7) { break 1; } elseif ($t152 === 8) { break 2; } elseif ($t152 === 9) { break 2; } else { break 3; }
} while (false);
F1436::run(($l23 + 1020) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
F1038::run(($l23 + 1016) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
if (($addr = $l23 + 1020) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t153;
if (($addr = $l23 + 1016) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t154;
$l32 = (int)(($l32 === 6));
__storeI32($l23 + 1012, ($l32) ? $l31 : $l38);
__storeI32($l23 + 1008, ($l32) ? $l38 : $l31);
$l46 = $l41 * (0.5);
do {
$t155 = F1419::run(($l23 + 232) & 0xFFFFFFFF);
$t156 = (($t155 & 1) === 0);
if ($t156) { break 1; }
do {
$l49 = $l46 + ($l45 + $l40);
$l45 = $l40 - $l46;
$l50 = $l49 - $l45;
$l40 = $l50 * (0.5);
$l51 = $l9 - ($l48 - $l46);
$l46 = $l9 - ($l46 + ($l47 + $l48));
$l47 = $l51 - $l46;
$l48 = $l47 * (0.5);
$t157 = ($l40 < $l48);
if ($t157) { break 1; }
$t158 = ($l48 != $l48);
if ($t158) { break 1; }
do {
$t159 = ($l40 == $l48);
if ($t159) { break 1; }
$l40 = $l48;
break 2;
} while (false);
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
} while (false);
do {
$t160 = ($l41 < $l40);
if ($t160) { break 1; }
$t161 = ($l40 != $l40);
if ($t161) { break 1; }
do {
$t162 = ($l41 == $l40);
if ($t162) { break 1; }
$l41 = $l40;
break 2;
} while (false);
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) | (\unpack('q', \pack('e', $l41))[1]))))[1];
} while (false);
$l40 = $l41 * (0.5);
F1437::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l45, $l51 - $l40, $l50, $l40);
$l48 = $l51 - $l41;
F1437::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l45, $l48, $l50, $l40);
F1437::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l45, $l46 + $l40, $l50, $l40);
F1437::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l45, $l46, $l50, $l40);
F98::run($l2, 1094001, 2);
$l50 = $l49 - $l41;
$l52 = $l41 + $l46;
F1438::run($l2, $l49, $l51, $l50, $l48, $l50, $l52, $l49, $l46, 1244352, 1244184, 1240072);
F1437::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l50, $l46, $l40, $l47);
F1437::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l49 - $l40, $l46, $l40, $l47);
F98::run($l2, 1094861, 2);
F98::run($l2, 1094001, 2);
$l41 = $l45 + $l41;
F1438::run($l2, $l45, $l51, $l41, $l48, $l41, $l52, $l45, $l46, 1244352, 1244184, 1240072);
F1437::run($l2, ($l23 + 1012) & 0xFFFFFFFF, $l45, $l46, $l40, $l47);
F1437::run($l2, ($l23 + 1008) & 0xFFFFFFFF, $l45 + $l40, $l46, $l40, $l47);
F98::run($l2, 1094861, 2);
break 35;
} while (false);
$l41 = $l41 * (0.25);
F1439::run(($l23 + 1056) & 0xFFFFFFFF, $l37, $l41);
F1440::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1441::run($l2, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 944) & 0xFFFFFFFF, $l46, ($l23 + 1012) & 0xFFFFFFFF, ($l23 + 1008) & 0xFFFFFFFF, $l9);
$l41 = -$l41;
F1439::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l41);
F1440::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1441::run($l2, ($l23 + 1024) & 0xFFFFFFFF, ($l23 + 880) & 0xFFFFFFFF, $l46, ($l23 + 1008) & 0xFFFFFFFF, ($l23 + 1012) & 0xFFFFFFFF, $l9);
break 34;
} while (false);
F1436::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
F1038::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 416) & 0xFFFFFFFF);
if (($addr = $l23 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t163;
if (($addr = $l23 + 880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t164;
$l32 = (int)(($l32 === 8));
__storeI32($l23 + 1056, ($l32) ? $l31 : $l38);
__storeI32($l23 + 1024, ($l32) ? $l38 : $l31);
do {
$t165 = F1419::run(($l23 + 232) & 0xFFFFFFFF);
$t166 = (($t165 & 1) === 0);
if ($t166) { break 1; }
do {
$l50 = $l41 * (0.5);
$l51 = $l50 + ($l45 + $l40);
$l40 = $l40 - $l50;
$l52 = $l51 - $l40;
$l46 = $l52 * (0.5);
$l49 = $l9 - ($l48 - $l50);
$l45 = $l9 - ($l50 + ($l47 + $l48));
$l47 = ($l49 - $l45) * (0.5);
$t167 = ($l46 < $l47);
if ($t167) { break 1; }
$t168 = ($l47 != $l47);
if ($t168) { break 1; }
do {
$t169 = ($l46 == $l47);
if ($t169) { break 1; }
$l46 = $l47;
break 2;
} while (false);
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l46))[1]))))[1];
} while (false);
do {
$t170 = ($l41 < $l46);
if ($t170) { break 1; }
$t171 = ($l46 != $l46);
if ($t171) { break 1; }
do {
$t172 = ($l41 == $l46);
if ($t172) { break 1; }
$l41 = $l46;
break 2;
} while (false);
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l46))[1]) | (\unpack('q', \pack('e', $l41))[1]))))[1];
} while (false);
$l46 = $l49 - $l41;
F1437::run($l2, ($l23 + 1056) & 0xFFFFFFFF, $l40, $l46, $l52, $l41);
F1437::run($l2, ($l23 + 1024) & 0xFFFFFFFF, $l40, $l45, $l52, $l41);
$l47 = $l51 - $l41;
F1438::run($l2, $l47, $l46, $l47, $l45, $l51, $l45, $l51, $l49, 1244352, 1244184, 1240264);
F1442::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
$l46 = $l40 + $l41;
F1438::run($l2, $l40, $l49, $l40, $l45, $l46, $l41 + $l45, $l46, $l49, 1244352, 1244184, 1240264);
break 34;
} while (false);
F1441::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l41, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 1024) & 0xFFFFFFFF, $l9);
break 33;
} while (false);
F1443::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l41);
do {
do {
$l31 = (int)(($l32 === 4));
$l35 = ((int)(($l41 > (1.5)))) & $l31;
$t173 = $l35;
if ($t173) { break 1; }
$t174 = ($l32 === 3);
if ($t174) { break 2; }
$t175 = ((int)(($l41 <= (1.5)))) & $l31;
if ($t175) { break 2; }
break 32;
} while (false);
$t176 = F1419::run(($l23 + 232) & 0xFFFFFFFF);
$t177 = (($t176 & 1) === 0);
if ($t177) { break 31; }
$l51 = 1.0;
$l49 = 1.0;
do {
$l46 = $l41 + $l41;
$l41 = \floor(((__fdiv($l45, $l46)) + (0.5)));
$t178 = ($l41 < (1.0));
if ($t178) { break 1; }
$l49 = 1.0;
$t179 = ($l41 != $l41);
if ($t179) { break 1; }
$l49 = $l41;
$t180 = ($l41 != (1.0));
if ($t180) { break 1; }
$l49 = 1.0;
} while (false);
do {
$l41 = \floor(((__fdiv($l47, $l46)) + (0.5)));
$t181 = ($l41 < (1.0));
if ($t181) { break 1; }
$t182 = ($l41 != $l41);
if ($t182) { break 1; }
$l51 = $l41;
$t183 = ($l41 != (1.0));
if ($t183) { break 1; }
$l51 = 1.0;
} while (false);
F98::run($l2, 1094782, 11);
$l36 = 0;
$l33 = __add64((__sat_u64($l49)), 1);
$t184 = ($l33 === 0);
if ($t184) { break 16; }
$l46 = $l9 - $l48;
$l50 = $l45 + $l40;
$l48 = $l9 - ($l47 + $l48);
$l39 = __sat_u64($l51);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t185 = ($l33 === $l36);
if ($t185) { break 2; }
$l41 = $l40 + (__fdiv(($l45 * (__u64tof($l36))), $l49));
F1444::run($l2, $l41, $l46, 1240360);
F1444::run($l2, $l41, $l46, 1244184);
F1444::run($l2, $l41, $l48, 1240360);
F1444::run($l2, $l41, $l48, 1244184);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
continue 1;
}
} while (false);
do {
$t186 = (($l39 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t186) { break 1; }
$l36 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t187 = ($l39 === $l36);
if ($t187) { break 2; }
$l41 = $l46 - (__fdiv(($l47 * (__u64tof($l36))), $l51));
F1444::run($l2, $l40, $l41, 1240360);
F1444::run($l2, $l40, $l41, 1244184);
F1444::run($l2, $l50, $l41, 1240360);
F1444::run($l2, $l50, $l41, 1244184);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
continue 1;
}
} while (false);
F98::run($l2, 1094831, 2);
break 33;
} while (false);
$t188 = F1419::run(($l23 + 232) & 0xFFFFFFFF);
$t189 = (($t188 & 1) === 0);
if ($t189) { break 30; }
$l51 = (($l41 > (0.5))) ? $l41 : (0.5);
$l53 = $l51 + $l51;
$l37 = (int)(($l41 >= (2.25)));
$l31 = (int)(($l32 === 4));
$l54 = ($l31) ? $l41 : (($l37) ? $l53 : ($l51 * (3.0)));
$l50 = $l41 * (0.5);
$l55 = $l45 + $l40;
$l49 = $l50 + $l55;
$l45 = $l40 - $l50;
$l56 = $l47 + $l48;
$l52 = $l56 - $l50;
$l46 = $l9 - ($l50 + $l56);
$l47 = $l9 - ($l48 - $l50);
$l57 = $l50 + $l48;
do {
$t190 = ($l31 === 0);
if ($t190) { break 1; }
$l58 = $l41;
$l59 = $l41;
break 29;
} while (false);
$l60 = $l49 - $l45;
$l61 = $l47 - $l46;
do {
$t191 = ($l37 === 0);
if ($t191) { break 1; }
$l53 = 2.0;
$l51 = 2.0;
do {
$l58 = $l41 * (3.0);
$l54 = \floor(((__fdiv(($l41 + $l60), $l58)) + (0.5)));
$t192 = ($l54 < (2.0));
if ($t192) { break 1; }
$l51 = 2.0;
$t193 = ($l54 != $l54);
if ($t193) { break 1; }
$l51 = $l54;
$t194 = ($l54 != (2.0));
if ($t194) { break 1; }
$l51 = 2.0;
} while (false);
do {
$l54 = \floor(((__fdiv(($l41 + $l61), $l58)) + (0.5)));
$t195 = ($l54 < (2.0));
if ($t195) { break 1; }
$t196 = ($l54 != $l54);
if ($t196) { break 1; }
$l53 = $l54;
$t197 = ($l54 != (2.0));
if ($t197) { break 1; }
$l53 = 2.0;
} while (false);
$l58 = __fdiv($l61, (($l53 + $l53) + ($l53 + (-1.0))));
$l54 = $l58 + $l58;
$l59 = __fdiv($l60, (($l51 + $l51) + ($l51 + (-1.0))));
$l60 = $l59 + $l59;
break 30;
} while (false);
$l58 = ($l31) ? $l41 : (($l37) ? $l41 : $l53);
$l59 = $l58;
do {
$l62 = $l51 * (6.0);
$t198 = (((int)(($l60 > $l62))) === 0);
if ($t198) { break 1; }
$l59 = $l58;
$l63 = \floor(((__fdiv(($l53 + $l60), ($l51 * (5.0)))) + (0.5)));
$t199 = (((int)(($l63 >= (2.0)))) === 0);
if ($t199) { break 1; }
$l59 = $l51;
$l60 = __fdiv(($l60 - ($l54 * $l63)), ($l63 + (-1.0)));
$t200 = ($l51 > $l60);
if ($t200) { break 1; }
$l59 = $l51;
$t201 = ($l60 != $l60);
if ($t201) { break 1; }
do {
$t202 = ($l51 == $l60);
if ($t202) { break 1; }
$l59 = $l60;
break 2;
} while (false);
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l60))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
} while (false);
$t203 = (((int)(($l61 > $l62))) === 0);
if ($t203) { break 28; }
$l53 = \floor(((__fdiv(($l53 + $l61), ($l51 * (5.0)))) + (0.5)));
$t204 = (((int)(($l53 >= (2.0)))) === 0);
if ($t204) { break 28; }
$l58 = __fdiv(($l61 - ($l54 * $l53)), ($l53 + (-1.0)));
$t205 = ($l51 > $l58);
if ($t205) { break 27; }
$t206 = ($l58 != $l58);
if ($t206) { break 27; }
$t207 = ($l51 != $l58);
if ($t207) { break 28; }
$l58 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l58))[1]) & (\unpack('q', \pack('e', $l51))[1]))))[1];
break 28;
} while (false);
$t208 = (((int)(($l41 < (1.5)))) === 0);
if ($t208) { break 30; }
F1443::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l41);
F98::run($l2, 1094797, 7);
F1420::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094831, 2);
break 31;
} while (false);
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t210 = (((int)(($t209 > (0.0)))) === 0);
if ($t210) { break 46; }
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t211 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t212 = ($t211 > (0.0));
if ($t212) { break 34; }
break 46;
} while (false);
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t214 = (((int)(($t213 > (0.0)))) === 0);
if ($t214) { break 45; }
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t216 = ($t215 > (0.0));
if ($t216) { break 32; }
break 45;
} while (false);
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t217;
$t218 = (((int)(($l41 > (0.0)))) === 0);
if ($t218) { break 44; }
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t219;
$t220 = ($l40 > (0.0));
if ($t220) { break 30; }
break 44;
} while (false);
if (($addr = $l31 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t221;
__storeI32($l23 + 228, $l32);
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t222;
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t223;
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t224 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t224;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t225 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t225;
if (($addr = $l31 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t226 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t226;
if (($addr = $l31 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t227;
F1119::run($l3, $l2);
$t228 = ($l47 <= (0.0));
if ($t228) { break 43; }
$l31 = $l32 >> (24 & 31);
$t229 = ($l31 === 0);
if ($t229) { break 43; }
do {
$t230 = (((int)(((\abs(($l41 - $l45))) <= (0.001)))) === 0);
if ($t230) { break 1; }
$t231 = ((\abs(($l50 - $l48))) <= (0.001));
if ($t231) { break 44; }
} while (false);
$l46 = $l45;
do {
$t232 = ($l45 < $l41);
if ($t232) { break 1; }
$l46 = $l45;
$t233 = ($l41 != $l41);
if ($t233) { break 1; }
$l46 = $l41;
$t234 = ($l45 != $l41);
if ($t234) { break 1; }
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) | (\unpack('q', \pack('e', $l45))[1]))))[1];
} while (false);
$l49 = $l45;
do {
$t235 = ($l45 > $l41);
if ($t235) { break 1; }
$l49 = $l45;
$t236 = ($l41 != $l41);
if ($t236) { break 1; }
$l49 = $l41;
$t237 = ($l45 != $l41);
if ($t237) { break 1; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l45))[1]))))[1];
} while (false);
F98::run($l2, 1094001, 2);
F1434::run($l0, $l1, $l2, $l31);
F1445::run($l2, ($l23 + 228) & 0xFFFFFFFF);
$l40 = $l9 - $l48;
do {
do {
do {
do {
do {
$t238 = $l38;
if ($t238 === 0) { break 1; } elseif ($t238 === 1) { break 4; } elseif ($t238 === 2) { break 3; } elseif ($t238 === 3) { break 2; } elseif ($t238 === 4) { break 5; } else { break 1; }
} while (false);
F729::run($l2, $l47);
F98::run($l2, 1093922, 3);
F1446::run($l2, 2, $l47);
F1447::run($l2, $l45, $l40, $l41, $l9 - $l50);
break 25;
} while (false);
$t239 = ($l47 < (2.25));
if ($t239) { break 22; }
break 23;
} while (false);
$t240 = ($l47 < (2.25));
if ($t240) { break 19; }
break 20;
} while (false);
F729::run($l2, (($l47 > (0.5))) ? $l47 : (0.5));
F98::run($l2, 1094794, 10);
$l46 = (($l47 > (0.75))) ? $l47 : (0.75);
$l47 = $l9 - $l50;
F1447::run($l2, $l45, $l40 + $l46, $l41, $l47 + $l46);
F1447::run($l2, $l45, $l40 - $l46, $l41, $l47 - $l46);
break 22;
} while (false);
$l45 = 1.0;
do {
$l41 = \floor((($l47 * (1.3333333333333333)) + (0.5)));
$t241 = ($l41 < (1.0));
if ($t241) { break 1; }
$t242 = ($l41 != $l41);
if ($t242) { break 1; }
$l45 = $l41;
$t243 = ($l41 != (1.0));
if ($t243) { break 1; }
$l45 = 1.0;
} while (false);
$l41 = $l45 * (0.75);
$l45 = $l47 * (1.61);
$l48 = ((($l45 > (1.4))) ? $l45 : (1.4)) * (1.3333);
$l45 = ($l41 + $l48) * (2.5);
F1448::run($l2, $l46, $l40 + ($l45 * (-0.5)), $l49 - $l46, $l45, 1228464);
F729::run($l2, $l41);
F98::run($l2, 1094763, 18);
$l41 = $l47 * (3.666667);
$l47 = (($l41 > (3.6))) ? $l41 : (3.6);
$l36 = __sat_s64((\floor((__fdiv($l46, $l47)))));
$l41 = $l47 * ((float)$l36);
F1444::run($l2, $l41, $l40, 1244352);
$l51 = $l47 * (0.667);
$l50 = $l47 * (0.333);
$l46 = $l49 + $l47;
$l49 = -$l48;
$l31 = ($l36 & 0xFFFFFFFF);
break 16;
} while (false);
if (($addr = $l31 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t244;
__storeI32($l23 + 224, $l38);
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t245;
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t246;
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t247;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t248;
if (($addr = $l31 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t249 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t249;
if (($addr = $l31 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t250;
F1119::run($l3, $l2);
$t251 = ($l41 <= (0.0));
if ($t251) { break 42; }
$l31 = $l38 >> (24 & 31);
$t252 = ($l31 === 0);
if ($t252) { break 42; }
$t253 = ($l32 < 2);
if ($t253) { break 42; }
$l48 = $l47 - $l46;
$l49 = $l45 - $l40;
$l50 = sqrt((($l48 * $l48) + ($l49 * $l49)));
$t254 = ($l50 <= (1.0E-6));
if ($t254) { break 42; }
do {
do {
do {
$t255 = (((int)(((\abs($l48)) >= (\abs($l49))))) === 0);
if ($t255) { break 1; }
$l49 = __fdiv($l49, $l50);
$l48 = __fdiv((-$l48), $l50);
$t256 = ($l48 > (0.0));
if ($t256) { break 2; }
break 3;
} while (false);
$l48 = __fdiv($l48, $l50);
$l49 = __fdiv((-$l49), $l50);
$t257 = (((int)(($l49 > (0.0)))) === 0);
if ($t257) { break 2; }
} while (false);
$l48 = -$l48;
$l49 = -$l49;
} while (false);
F98::run($l2, 1094001, 2);
F1434::run($l0, $l1, $l2, $l31);
do {
do {
do {
do {
do {
do {
do {
$t258 = $l32;
if ($t258 === 0) { break 4; } elseif ($t258 === 1) { break 4; } elseif ($t258 === 2) { break 4; } elseif ($t258 === 3) { break 6; } elseif ($t258 === 4) { break 4; } elseif ($t258 === 5) { break 5; } elseif ($t258 === 6) { break 7; } elseif ($t258 === 7) { break 7; } elseif ($t258 === 8) { break 1; } elseif ($t258 === 9) { break 2; } else { break 4; }
} while (false);
F1436::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
F1038::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l23 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l23 + 232, $t259);
F1443::run($l2, ($l23 + 232) & 0xFFFFFFFF, $l41);
F98::run($l2, 1094797, 7);
F1447::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
break 18;
} while (false);
F1443::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
F1446::run($l2, $l32, $l41);
F1447::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
break 17;
} while (false);
$t260 = (((int)(($l41 < (1.5)))) === 0);
if ($t260) { break 15; }
F1443::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
F98::run($l2, 1094797, 7);
F1447::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
break 16;
} while (false);
F1443::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l41);
$l48 = (($l41 > (0.5))) ? $l41 : (0.5);
$l49 = $l48 * (3.0);
$l31 = (int)(($l41 >= (2.25)));
$t261 = ($l31 === 0);
if ($t261) { break 12; }
$t262 = ($l50 > $l49);
if ($t262) { break 11; }
break 12;
} while (false);
F1436::run(($l23 + 232) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
F1038::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 224) & 0xFFFFFFFF);
if (($addr = $l23 + 232) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t263;
if (($addr = $l23 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t264;
$l32 = (int)(($l32 === 6));
__storeI32($l23 + 880, ($l32) ? $l31 : $l38);
__storeI32($l23 + 1056, ($l32) ? $l38 : $l31);
F1443::run($l2, ($l23 + 880) & 0xFFFFFFFF, $l41 * (0.5));
F98::run($l2, 1094797, 7);
$l50 = $l41 * (0.25);
$l41 = $l50 * $l49;
$l48 = $l50 * $l48;
F1447::run($l2, $l46 + $l41, $l9 - ($l40 + $l48), $l47 + $l41, $l9 - ($l45 + $l48));
F1445::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
F1447::run($l2, $l46 - $l41, $l9 - ($l40 - $l48), $l47 - $l41, $l9 - ($l45 - $l48));
break 14;
} while (false);
F1119::run($l3, $l2);
F1449::run($l0, $l1, $l2, ($l31 + 8) & 0xFFFFFFFF, $l9);
break 41;
} while (false);
F1450::run($l0, $l1, $l2, $l3, ($l31 + 8) & 0xFFFFFFFF, $l9, $l10, $l11, $l22);
break 40;
} while (false);
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t265;
$t266 = (((int)(($l40 > (0.0)))) === 0);
if ($t266) { break 39; }
if (($addr = $l31 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t267;
$t268 = ($l41 > (0.0));
if ($t268) { break 24; }
break 39;
} while (false);
$__bloodpdfEngineG0 = ($l23 + 1088) & 0xFFFFFFFF;
return;
} while (false);
F48::run(503956476, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(503956476, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(503956476, 530);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(503956476, 649);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(733209589, 597);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l51 = 2.0;
do {
$l48 = \floor(((__fdiv(($l50 + $l48), $l49)) + (0.5)));
$t269 = ($l48 < (2.0));
if ($t269) { break 1; }
$t270 = ($l48 != $l48);
if ($t270) { break 1; }
$l51 = $l48;
$t271 = ($l48 != (2.0));
if ($t271) { break 1; }
$l51 = 2.0;
} while (false);
$l49 = __fdiv($l50, (($l51 + $l51) + ($l51 + (-1.0))));
$l51 = $l49 + $l49;
break 2;
} while (false);
$l52 = $l48 + $l48;
$l51 = ($l31) ? $l52 : $l49;
$l49 = ($l31) ? $l41 : $l52;
$t272 = (((int)(($l50 > ($l48 * (6.0))))) === 0);
if ($t272) { break 1; }
$l52 = \floor(((__fdiv(($l50 + $l52), ($l48 * (5.0)))) + (0.5)));
$t273 = (((int)(($l52 >= (2.0)))) === 0);
if ($t273) { break 1; }
do {
$l49 = __fdiv(($l50 - ($l51 * $l52)), ($l52 + (-1.0)));
$t274 = ($l48 > $l49);
if ($t274) { break 1; }
$t275 = ($l49 != $l49);
if ($t275) { break 1; }
$t276 = ($l48 != $l49);
if ($t276) { break 2; }
$l49 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l49))[1]) & (\unpack('q', \pack('e', $l48))[1]))))[1];
break 2;
} while (false);
$l49 = $l48;
} while (false);
do {
$t277 = (((int)(($l41 < (2.25)))) === 0);
if ($t277) { break 1; }
do {
$t278 = (((int)(((\abs(($l46 - $l47))) < (0.001)))) === 0);
if ($t278) { break 1; }
F1442::run($l2, ($l23 + 224) & 0xFFFFFFFF);
$l47 = $l40;
do {
$t279 = ($l40 < $l45);
if ($t279) { break 1; }
$l47 = $l40;
$t280 = ($l45 != $l45);
if ($t280) { break 1; }
$l47 = $l45;
$t281 = ($l40 != $l45);
if ($t281) { break 1; }
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) | (\unpack('q', \pack('e', $l40))[1]))))[1];
} while (false);
$l47 = $l9 - $l47;
do {
$t282 = ($l40 > $l45);
if ($t282) { break 1; }
$t283 = ($l45 != $l45);
if ($t283) { break 1; }
do {
$t284 = ($l40 == $l45);
if ($t284) { break 1; }
$l40 = $l45;
break 2;
} while (false);
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
} while (false);
F1451::run($l2, $l46 + ($l41 * (-0.5)), $l47, $l9 - $l40, $l41, $l51, $l49);
break 4;
} while (false);
$t285 = (((int)(((\abs(($l40 - $l45))) < (0.001)))) === 0);
if ($t285) { break 1; }
F1442::run($l2, ($l23 + 224) & 0xFFFFFFFF);
$l45 = $l46;
do {
$t286 = ($l46 < $l47);
if ($t286) { break 1; }
$l45 = $l46;
$t287 = ($l47 != $l47);
if ($t287) { break 1; }
$l45 = $l47;
$t288 = ($l46 != $l47);
if ($t288) { break 1; }
$l45 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) | (\unpack('q', \pack('e', $l46))[1]))))[1];
} while (false);
do {
$t289 = ($l46 > $l47);
if ($t289) { break 1; }
$t290 = ($l47 != $l47);
if ($t290) { break 1; }
do {
$t291 = ($l46 == $l47);
if ($t291) { break 1; }
$l46 = $l47;
break 2;
} while (false);
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l47))[1]) & (\unpack('q', \pack('e', $l46))[1]))))[1];
} while (false);
F1452::run($l2, $l45, $l46, ($l9 - $l40) + ($l41 * (-0.5)), $l41, $l51, $l49);
break 3;
} while (false);
F1453::run($l2, $l51, $l49);
F1447::run($l2, $l46, $l9 - $l40, $l47, $l9 - $l45);
break 2;
} while (false);
$l51 = 1.0;
do {
$l50 = \floor((__fdiv(((\floor((($l41 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t292 = ($l50 < (1.0));
if ($t292) { break 1; }
$t293 = ($l50 != $l50);
if ($t293) { break 1; }
$l51 = $l50;
$t294 = ($l50 != (1.0));
if ($t294) { break 1; }
$l51 = 1.0;
} while (false);
$l50 = $l51 * (0.75);
F1443::run($l2, ($l23 + 224) & 0xFFFFFFFF, $l50);
F98::run($l2, 1094797, 7);
$l50 = ($l41 - $l50) * (0.5);
$l41 = $l49 * $l50;
$l48 = $l48 * $l50;
F1447::run($l2, $l46 + $l41, $l9 - ($l40 + $l48), $l47 + $l41, $l9 - ($l45 + $l48));
F1447::run($l2, $l46 - $l41, $l9 - ($l40 - $l48), $l47 - $l41, $l9 - ($l45 - $l48));
} while (false);
F98::run($l2, 1094861, 2);
break 28;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t295 = (((int)(($l41 < $l46))) === 0);
if ($t295) { break 2; }
$l45 = $l40 + (($l31 & 1) ? $l49 : $l48);
F1444::run($l2, $l50 + $l41, $l45, 1244232);
F1444::run($l2, $l51 + $l41, $l45, 1244232);
$l41 = $l47 + $l41;
F1444::run($l2, $l41, $l40, 1244280);
$l31 = $l31 ^ 1;
continue 1;
}
} while (false);
F98::run($l2, 1094831, 2);
break 5;
} while (false);
$t296 = (((int)(((\abs(($l48 - $l50))) < (0.001)))) === 0);
if ($t296) { break 1; }
$l41 = 1.0;
do {
$l45 = \floor((($l47 * (1.3333333333333333)) + (0.5)));
$t297 = ($l45 < (1.0));
if ($t297) { break 1; }
$l41 = $l45;
$t298 = ($l45 != (1.0));
if ($t298) { break 1; }
$l41 = 1.0;
} while (false);
F1442::run($l2, ($l23 + 228) & 0xFFFFFFFF);
$l48 = 0.1;
do {
$l41 = $l41 * (0.75);
$l45 = $l41 + $l41;
$t299 = ($l45 < (0.1));
if ($t299) { break 1; }
$l48 = $l45;
$t300 = ($l45 != (0.1));
if ($t300) { break 1; }
$l48 = 0.1;
} while (false);
$l47 = $l41 * (0.5);
$l50 = $l40 - $l47;
$l36 = \unpack('q', \pack('e', $l41))[1];
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t301 = (((int)((($l47 + $l46) <= $l49))) === 0);
if ($t301) { break 5; }
$t302 = ($l31 > 4095);
if ($t302) { break 5; }
$l45 = $l41;
do {
$l40 = $l49 - $l46;
$t303 = ($l41 < $l40);
if ($t303) { break 1; }
$l45 = $l41;
$t304 = ($l40 != $l40);
if ($t304) { break 1; }
do {
$t305 = ($l41 == $l40);
if ($t305) { break 1; }
$l45 = $l40;
break 2;
} while (false);
$l45 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) | $l36)))[1];
} while (false);
F1448::run($l2, $l46, $l50, $l45, $l41, 1240528);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$l46 = $l48 + $l46;
continue 1;
}
} while (false);
F729::run($l2, $l47);
F98::run($l2, 1093922, 3);
F1446::run($l2, 4, $l47);
F1447::run($l2, $l45, $l40, $l41, $l9 - $l50);
break 3;
} while (false);
$t306 = (((int)(((\abs(($l48 - $l50))) < (0.001)))) === 0);
if ($t306) { break 1; }
$l41 = 1.0;
do {
$l45 = \floor((($l47 * (1.3333333333333333)) + (0.5)));
$t307 = ($l45 < (1.0));
if ($t307) { break 1; }
$l41 = $l45;
$t308 = ($l45 != (1.0));
if ($t308) { break 1; }
$l41 = 1.0;
} while (false);
$l41 = $l41 * (0.75);
$l47 = $l41 * (3.0);
$l45 = $l41 + $l41;
do {
$l48 = $l49 - $l46;
$t309 = (((int)(($l48 > ($l41 * (6.0))))) === 0);
if ($t309) { break 1; }
$l50 = \floor(((__fdiv(($l48 + $l45), ($l41 * (5.0)))) + (0.5)));
$t310 = (((int)(($l50 >= (2.0)))) === 0);
if ($t310) { break 1; }
$l45 = $l41;
$l48 = __fdiv(($l48 - ($l47 * $l50)), ($l50 + (-1.0)));
$t311 = ($l41 > $l48);
if ($t311) { break 1; }
$l45 = $l41;
$t312 = ($l48 != $l48);
if ($t312) { break 1; }
do {
$t313 = ($l41 == $l48);
if ($t313) { break 1; }
$l45 = $l48;
break 2;
} while (false);
$l45 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l48))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
} while (false);
F1442::run($l2, ($l23 + 228) & 0xFFFFFFFF);
F1452::run($l2, $l46, $l49, $l40 + ($l41 * (-0.5)), $l41, $l47, $l45);
break 2;
} while (false);
F729::run($l2, $l47);
F98::run($l2, 1093922, 3);
F1446::run($l2, 3, $l47);
F1447::run($l2, $l45, $l40, $l41, $l9 - $l50);
} while (false);
F98::run($l2, 1094861, 2);
break 22;
} while (false);
$l58 = $l51;
} while (false);
$l60 = $l54;
} while (false);
$l51 = $l55 - $l50;
$l52 = $l9 - $l52;
$l53 = $l50 + $l40;
$l50 = $l9 - $l57;
do {
$t314 = ($l41 < (2.25));
if ($t314) { break 1; }
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l32 = $l31 & 255;
$t315 = ($l32 > 3);
if ($t315) { break 5; }
F1454::run($l2, $l31, $l45, $l49, $l47, $l46, $l53, $l51, $l50, $l52);
do {
do {
$t316 = ($l32 > 1);
if ($t316) { break 1; }
F1453::run($l2, $l60, $l59);
$l41 = $l9 - (($l31 & 255) ? $l56 : $l48);
F1447::run($l2, $l45, $l41, $l49, $l41);
break 2;
} while (false);
F1453::run($l2, $l54, $l58);
$l41 = ((($l31 & 255) === 2)) ? $l40 : $l55;
F1447::run($l2, $l41, $l47, $l41, $l46);
} while (false);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
F98::run($l2, 1094861, 2);
continue 1;
}
} while (false);
F1442::run($l2, ($l23 + 416) & 0xFFFFFFFF);
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t317 = (($l31 & 255) > 3);
if ($t317) { break 4; }
do {
$t318 = ($l38 === 255);
if ($t318) { break 1; }
F1454::run($l2, $l31, $l45, $l49, $l47, $l46, $l53, $l51, $l50, $l52);
} while (false);
do {
do {
$l37 = $l31 & 255;
$t319 = ($l37 > 1);
if ($t319) { break 1; }
$l40 = ($l37) ? $l46 : $l50;
do {
$t320 = ($l32 !== 4);
if ($t320) { break 1; }
F1455::run($l2, 1, 1, $l45, $l49, $l40, $l41, $l41, $l41);
break 3;
} while (false);
F1452::run($l2, $l45, $l49, $l40, $l41, $l60, $l59);
break 2;
} while (false);
$l40 = (($l37 === 2)) ? $l45 : $l51;
do {
$t321 = ($l32 === 4);
if ($t321) { break 1; }
F1451::run($l2, $l40, $l47, $l46, $l41, $l54, $l58);
break 2;
} while (false);
F1455::run($l2, 0, 1, $l50, $l46, $l40, $l41, $l41, $l41);
} while (false);
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$t322 = ($l38 === 255);
if ($t322) { continue 1; }
F98::run($l2, 1094861, 2);
continue 1;
}
} while (false);
do {
$t323 = F1419::run(($l23 + 232) & 0xFFFFFFFF);
$t324 = $t323 & 1;
if ($t324) { break 1; }
$t325 = ((int)(($l32 !== 3))) & ($l35 ^ 1);
if ($t325) { break 1; }
$t326 = __loadF32($l23 + 276);
$l64 = $t326;
$l31 = (int)(($l64 < (0.0)));
$l49 = $l64;
$t327 = __loadF32($l23 + 264);
$l64 = $t327;
$l38 = (int)(($l64 < (0.0)));
$l50 = $l64;
$l53 = 0.0;
$l54 = 0.0;
do {
if (($addr = $l23 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t328;
if (($addr = $l23 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t329;
$l48 = ($l45 - $l40) - $l46;
$t330 = (((int)(($l48 >= (0.0)))) === 0);
if ($t330) { break 1; }
$l54 = $l48;
$t331 = ($l48 != (0.0));
if ($t331) { break 1; }
$l54 = 0.0;
} while (false);
$t332 = __loadF32($l23 + 272);
$l64 = $t332;
$l35 = (int)(($l64 < (0.0)));
$l51 = $l64;
$t333 = __loadF32($l23 + 268);
$l64 = $t333;
$l42 = (int)(($l64 < (0.0)));
$l52 = $l64;
if (($addr = $l23 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t334;
$l49 = ($l31) ? $l48 : $l49;
$l50 = ($l38) ? $l40 : $l50;
do {
if (($addr = $l23 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t336 = $l45 - $l48;
$l45 = $t335;
$l58 = $t336 - $l45;
$t337 = (((int)(($l58 >= (0.0)))) === 0);
if ($t337) { break 1; }
$l53 = $l58;
$t338 = ($l58 != (0.0));
if ($t338) { break 1; }
$l53 = 0.0;
} while (false);
$l51 = ($l35) ? $l45 : $l51;
$l52 = ($l42) ? $l46 : $l52;
$l58 = $l54 + $l53;
$l53 = 0.0;
$l54 = 0.0;
do {
$l59 = ($l47 - $l50) - $l49;
$t339 = (((int)(($l59 >= (0.0)))) === 0);
if ($t339) { break 1; }
$l54 = $l59;
$t340 = ($l59 != (0.0));
if ($t340) { break 1; }
$l54 = 0.0;
} while (false);
$l54 = $l58 + $l54;
do {
$l47 = ($l47 - $l52) - $l51;
$t341 = (((int)(($l47 >= (0.0)))) === 0);
if ($t341) { break 1; }
$l53 = $l47;
$t342 = ($l47 != (0.0));
if ($t342) { break 1; }
$l53 = 0.0;
} while (false);
$l40 = ($l50 * $l50) + ($l40 * $l40);
$t343 = ($l54 + $l53) + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l52 * $l52) + ($l46 * $l46);
$t344 = $t343 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l51 * $l51) + ($l45 * $l45);
$t345 = $t344 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
$l40 = ($l49 * $l49) + ($l48 * $l48);
$l40 = $t345 + ((sqrt(($l40 + $l40))) * (0.7853981633974483));
do {
do {
do {
do {
$t346 = ($l32 !== 3);
if ($t346) { break 1; }
$t347 = (((int)(($l41 >= (2.25)))) === 0);
if ($t347) { break 2; }
$l45 = 4.0;
do {
$l41 = \floor(((__fdiv($l40, ($l41 * (3.0)))) + (0.5)));
$t348 = ($l41 < (4.0));
if ($t348) { break 1; }
$t349 = ($l41 != $l41);
if ($t349) { break 1; }
$l45 = $l41;
$t350 = ($l41 != (4.0));
if ($t350) { break 1; }
$l45 = 4.0;
} while (false);
$l41 = __fdiv($l40, ($l45 * (3.0)));
$l45 = $l41 + $l41;
break 3;
} while (false);
$l45 = 4.0;
do {
$l41 = \floor(((__fdiv($l40, ($l41 + $l41))) + (0.5)));
$t351 = ($l41 < (4.0));
if ($t351) { break 1; }
$t352 = ($l41 != $l41);
if ($t352) { break 1; }
$l45 = $l41;
$t353 = ($l41 != (4.0));
if ($t353) { break 1; }
$l45 = 4.0;
} while (false);
F98::run($l2, 1093632, 7);
F729::run($l2, __fdiv($l40, $l45));
F98::run($l2, 1094798, 6);
break 3;
} while (false);
$l46 = 4.0;
do {
$l45 = \floor((__fdiv($l40, ($l41 * (5.0)))));
$t354 = ($l45 < (4.0));
if ($t354) { break 1; }
$t355 = ($l45 != $l45);
if ($t355) { break 1; }
$l46 = $l45;
$t356 = ($l45 != (4.0));
if ($t356) { break 1; }
$l46 = 4.0;
} while (false);
$l45 = $l41 * (3.0);
$l40 = __fdiv(($l40 - ($l45 * $l46)), $l46);
$t357 = ($l41 > $l40);
if ($t357) { break 1; }
$t358 = ($l40 != $l40);
if ($t358) { break 1; }
do {
$t359 = ($l41 == $l40);
if ($t359) { break 1; }
$l41 = $l40;
break 2;
} while (false);
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l40))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
} while (false);
F1453::run($l2, $l45, $l41);
} while (false);
F1420::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094831, 2);
break 3;
} while (false);
F1446::run($l2, $l32, $l41);
F1420::run($l2, $l37, ($l23 + 232) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094831, 2);
break 2;
} while (false);
$l45 = 1.0;
do {
$l40 = \floor((__fdiv(((\floor((($l41 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t360 = ($l40 < (1.0));
if ($t360) { break 1; }
$t361 = ($l40 != $l40);
if ($t361) { break 1; }
$l45 = $l40;
$t362 = ($l40 != (1.0));
if ($t362) { break 1; }
$l45 = 1.0;
} while (false);
$l40 = $l45 * (0.75);
$l41 = ($l41 - $l40) * (0.5);
F1439::run(($l23 + 1056) & 0xFFFFFFFF, $l37, $l41);
$l45 = -$l41;
F1439::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l45);
F1443::run($l2, ($l23 + 416) & 0xFFFFFFFF, $l40);
F98::run($l2, 1094797, 7);
F1440::run(($l23 + 944) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l41);
F1420::run($l2, ($l23 + 1056) & 0xFFFFFFFF, ($l23 + 944) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094831, 2);
if (($addr = $l23 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t364 = (((int)(($t363 > (0.0)))) === 0);
if ($t364) { break 1; }
if (($addr = $l23 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t366 = (((int)(($t365 > (0.0)))) === 0);
if ($t366) { break 1; }
F1440::run(($l23 + 880) & 0xFFFFFFFF, ($l23 + 232) & 0xFFFFFFFF, $l45);
F1420::run($l2, ($l23 + 1024) & 0xFFFFFFFF, ($l23 + 880) & 0xFFFFFFFF, $l9, 8);
F98::run($l2, 1094831, 2);
} while (false);
F98::run($l2, 1094861, 2);
break 16;
} while (false);
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t367;
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t368;
if (($addr = $l31 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l38 = $t369;
do {
if (($addr = $l1 + 268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t371 = ($t370 === 0);
if ($t371) { break 1; }
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = (\is_int($v64 = $t372 + 1) ? $v64 : __add64($t372, 1));
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t373;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1));
$t374 = ($l36 === 0);
if ($t374) { break 2; }
if (($addr = $l31) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t375;
$l31 = ($l31 + 4) & 0xFFFFFFFF;
$t376 = ($l32 !== $l38);
if ($t376) { continue 1; }
break 3;
}
} while (false);
$t377 = F74::run($l28, 4, 1007912953);
__storeI32($t377, $l38);
} while (false);
F1119::run($l3, $l2);
F98::run($l2, 1094001, 2);
F1456::run($l2, $l40);
F98::run($l2, 1093887, 5);
F1456::run($l2, $l41);
F99::run($l2, 32);
F1456::run($l2, $l46);
F99::run($l2, 32);
F1456::run($l2, ($l9 - $l45) - $l41);
F98::run($l2, 1055362, 7);
F726::run($l2, $l38);
F98::run($l2, 1094834, 6);
break 15;
} while (false);
$l32 = ($l31 + 40) & 0xFFFFFFFF;
$l38 = ($l31 + 8) & 0xFFFFFFFF;
do {
if (($addr = $l31 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t378;
$t379 = ($l36 !== 1);
if ($t379) { break 1; }
if (($addr = $l31 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1432::run($l0, $l1, $l2, $l3, $l38, $l32, ($t380 + 32) & 0xFFFFFFFF, $l9);
break 15;
} while (false);
$t381 = ($l36 === 0);
if ($t381) { break 14; }
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t382;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t383;
if (($addr = $l31 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l31 + 154) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t385 = \ord($__bloodpdfEngineM[$addr]);
F1457::run(($l23 + 944) & 0xFFFFFFFF, $t384, $l36, $t385, 1.0);
do {
do {
do {
if (($addr = $l23 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t386;
$t387 = ((1 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN));
if ($t387) { break 1; }
if (($addr = $l23 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t389 = (((int)(($t388 === 0))) === 0);
if ($t389) { break 2; }
break 17;
} while (false);
if (($addr = $l31 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t390;
if (($addr = $l31 + 153) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t391 = \ord($__bloodpdfEngineM[$addr]);
$l45 = ($t391) ? ($l40 * $l45) : $l45;
do {
if (($addr = $l31 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t392;
if (($addr = $l31 + 152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t393 = \ord($__bloodpdfEngineM[$addr]);
$l51 = ($t393) ? ($l41 * $l46) : $l46;
$l46 = \abs($l51);
$l47 = $l41 - $l51;
$l50 = \abs($l47);
$t394 = ($l46 > $l50);
if ($t394) { break 1; }
$t395 = ($l47 != $l47);
if ($t395) { break 1; }
do {
$t396 = ($l46 == $l50);
if ($t396) { break 1; }
$l46 = $l50;
break 2;
} while (false);
$l46 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l50))[1]) & (\unpack('q', \pack('e', $l46))[1]))))[1];
} while (false);
do {
$l47 = \abs($l45);
$l50 = $l40 - $l45;
$l52 = \abs($l50);
$t397 = ($l47 > $l52);
if ($t397) { break 1; }
$t398 = ($l50 != $l50);
if ($t398) { break 1; }
do {
$t399 = ($l47 == $l52);
if ($t399) { break 1; }
$l47 = $l52;
break 2;
} while (false);
$l47 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l52))[1]) & (\unpack('q', \pack('e', $l47))[1]))))[1];
} while (false);
$t400 = F911::run($l46, $l47);
$l46 = $t400 + (2.0);
$t401 = (((int)(($l46 <= (0.1)))) === 0);
if ($t401) { break 2; }
if (($addr = $l23 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t403 = ($t402 === 0);
if ($t403) { break 16; }
} while (false);
$t404 = __loadI6432U($l23 + 944);
F85::run($t404);
break 15;
} while (false);
if (($addr = $l23 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t405;
if (($addr = $l31 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t406 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t406;
$l50 = $l51 + $l48;
$l45 = $l9 - ($l49 + $l45);
$t407 = F1458::run($l0, $l37, $l36, $l47, $l50, $l45, $l46, 0);
$l31 = $t407;
F895::run(($l23 + 1024) & 0xFFFFFFFF, $l37, $l36);
do {
do {
do {
if (($addr = $l23 + 1024) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t408 = \ord($__bloodpdfEngineM[$addr]);
$t409 = ($t408 !== 1);
if ($t409) { break 1; }
do {
if (($addr = $l23 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t411 = ($t410 === 0);
if ($t411) { break 1; }
F85::run($l37);
} while (false);
if (($addr = $l1 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t412;
$t413 = F74::run($l26, 4, 3804613169);
__storeI32($t413, $l31);
$l36 = 0;
break 2;
} while (false);
do {
if (($addr = $l23 + 1025) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t414 = \ord($__bloodpdfEngineM[$addr]);
$t415 = ($t414 !== 1);
if ($t415) { break 1; }
do {
if (($addr = $l23 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t417 = ($t416 === 0);
if ($t417) { break 1; }
F85::run($l37);
} while (false);
if (($addr = $l1 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t418;
$t419 = F74::run($l26, 4, 3804613169);
__storeI32($t419, $l31);
if (($addr = $l23 + 1026) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t420 = \ord($__bloodpdfEngineM[$addr]);
$t421 = F896::run($l0, $l1, __fdiv(((float)$t420), (255.0)), 1.0);
$l36 = ($t421 << (32 & 63)) | 1;
break 2;
} while (false);
__storeI64($l23 + 896, 0);
__storeI64($l23 + 888, 0);
__storeI64($l23 + 880, 0);
$l49 = ($l9 - $l49) - $l40;
$l41 = $l41 + $l48;
$l40 = $l40 + $l49;
F1121::run(($l23 + 880) & 0xFFFFFFFF, $l48, $l49, $l41, $l40);
F904::run(($l23 + 880) & 0xFFFFFFFF, 1220960, $l31);
F98::run(($l23 + 880) & 0xFFFFFFFF, 1068013, 6);
F668::run(($l23 + 1056) & 0xFFFFFFFF, 1220984);
if (($addr = $l23 + 880) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t422;
if (($addr = $l23 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t423;
if (($addr = $l23 + 1056) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t424;
if (($addr = $l23 + 1064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t425;
$t426 = F1124::run($l0, (($l33 === 0)) ? 1298688 : $l31, $l33, (($l39 === 0)) ? 1298688 : $l42, $l39, 0);
$l35 = $t426;
do {
if (($addr = $l23 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t428 = ($t427 === 0);
if ($t428) { break 1; }
F85::run($l42);
} while (false);
do {
if (($addr = $l23 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t430 = ($t429 === 0);
if ($t430) { break 1; }
F85::run($l31);
} while (false);
if (($addr = $l1 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t431;
$t432 = F74::run($l27, 4, 3804613169);
__storeI32($t432, $l35);
$l35 = 1;
$t433 = F1458::run($l0, $l37, $l36, $l47, $l50, $l45, $l46, 1);
$l42 = $t433;
do {
if (($addr = $l23 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t435 = ($t434 === 0);
if ($t435) { break 1; }
F85::run($l37);
} while (false);
$l37 = 0;
__storeI328($l23 + 232, 0);
$t436 = F899::run($l0, $l1, $l42, $l48, $l49, $l41, $l40, ($l23 + 232) & 0xFFFFFFFF);
$l36 = ($t436 << (32 & 63)) | 1;
break 2;
} while (false);
$l31 = 0;
$l35 = 0;
} while (false);
__storeI328($l23 + 24, 0);
F1459::run($l0, $l1, $l2, $l3, $l38, $l32, $l9, $l37, ($l36 & 0xFFFFFFFF), (((($l36 >> 32) & 4294967295)) & 0xFFFFFFFF), ($l23 + 24) & 0xFFFFFFFF, $l35, $l31, 8);
break 14;
} while (false);
$l38 = ($l31 + 40) & 0xFFFFFFFF;
$l32 = ($l31 + 8) & 0xFFFFFFFF;
do {
$t437 = __loadI64((($l31 + 168) & 0xFFFFFFFF));
$l36 = $t437;
$t438 = ($l36 !== 1);
if ($t438) { break 1; }
if (($addr = $l31 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1432::run($l0, $l1, $l2, $l3, $l32, $l38, ($t439 + 32) & 0xFFFFFFFF, $l9);
break 14;
} while (false);
F909::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, ($l31 + 104) & 0xFFFFFFFF, 0.0);
do {
if (($addr = $l23 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t440 = \ord($__bloodpdfEngineM[$addr]);
$t441 = ($t440 !== 1);
if ($t441) { break 1; }
__copy($__bloodpdfEngineM, ($l23 + 328) & 0xFFFFFFFF, $l29, 88);
if (($addr = $l23 + 408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l23 + 400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t443 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l23 + 404) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1459::run($l0, $l1, $l2, $l3, $l32, $l38, $l9, $t442, $t443, $t444, ($l23 + 328) & 0xFFFFFFFF, 0, 0, 8);
break 14;
} while (false);
$t445 = ($l36 === 0);
if ($t445) { break 13; }
if (($addr = $l31 + 160) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1432::run($l0, $l1, $l2, $l3, $l32, $l38, ((($t446 + (__mul32((($l36 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF, $l9);
break 13;
} while (false);
$l38 = ($l31 + 104) & 0xFFFFFFFF;
$l37 = ($l31 + 40) & 0xFFFFFFFF;
$l32 = ($l31 + 8) & 0xFFFFFFFF;
do {
if (($addr = $l31 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t448 = ($t447 !== 1);
if ($t448) { break 1; }
if (($addr = $l38) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1432::run($l0, $l1, $l2, $l3, $l32, $l37, ($t449 + 32) & 0xFFFFFFFF, $l9);
break 13;
} while (false);
F1417::run(($l23 + 232) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, $l38);
if (($addr = $l23 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t450 = \ord($__bloodpdfEngineM[$addr]);
$t451 = ($t450 !== 1);
if ($t451) { break 12; }
__storeI328($l23 + 80, 0);
if (($addr = $l23 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l23 + 256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t453 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l23 + 260) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1459::run($l0, $l1, $l2, $l3, $l32, $l37, $l9, $t452, $t453, $t454, ($l23 + 80) & 0xFFFFFFFF, 0, 0, 4);
break 12;
} while (false);
$l6 = $l39;
break 11;
} while (false);
F98::run($l2, 1094034, 4);
break 10;
} while (false);
$l32 = ($l31 + 40) & 0xFFFFFFFF;
F1435::run(($l23 + 232) & 0xFFFFFFFF, $l32, $l41, $l40);
do {
if (($addr = $l23 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t455;
if (($addr = $l23 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t456;
$t457 = ($l40 > $l41);
if ($t457) { break 1; }
$t458 = ($l41 != $l41);
if ($t458) { break 1; }
do {
$t459 = ($l40 == $l41);
if ($t459) { break 1; }
$l40 = $l41;
break 2;
} while (false);
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
} while (false);
do {
if (($addr = $l23 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t460;
if (($addr = $l23 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t461;
$t462 = ($l41 > $l45);
if ($t462) { break 1; }
$t463 = ($l45 != $l45);
if ($t463) { break 1; }
do {
$t464 = ($l41 == $l45);
if ($t464) { break 1; }
$l41 = $l45;
break 2;
} while (false);
$l41 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l45))[1]) & (\unpack('q', \pack('e', $l41))[1]))))[1];
} while (false);
$l31 = ($l31 + 8) & 0xFFFFFFFF;
do {
$t465 = ($l40 > $l41);
if ($t465) { break 1; }
$t466 = ($l41 != $l41);
if ($t466) { break 1; }
do {
$t467 = ($l40 == $l41);
if ($t467) { break 1; }
$l40 = $l41;
break 2;
} while (false);
$l40 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l41))[1]) & (\unpack('q', \pack('e', $l40))[1]))))[1];
} while (false);
F1420::run($l2, $l31, $l32, $l9, (($l40 <= (2.5))) ? 2 : 4);
} while (false);
F98::run($l2, 1094034, 4);
break 8;
} while (false);
$t468 = __loadI64((($l31 + 24) & 0xFFFFFFFF));
$l65 = $t468;
$t469 = ($l65 === 0);
if ($t469) { break 1; }
if (($addr = $l31 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t470 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l37 = $t470;
$t471 = F1425::run($l0, $l1, $l37, $l65, $l38, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l31 = $t471;
F98::run($l2, 1094001, 2);
F1426::run($l2, $l31);
$l32 = (($l32 * 624) & 0xFFFFFFFF);
$l31 = ($l24 + $l32) & 0xFFFFFFFF;
$l38 = 1;
$l39 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$l36 = $l39;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t472 = (($l36 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t472) { break 1; }
$l66 = $l7;
break 2;
} while (false);
$t473 = ($l5 === $l36);
if ($t473) { break 4; }
do {
do {
if (($addr = $l31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t474 = \ord($__bloodpdfEngineM[$addr]);
$t475 = ($t474 + 4294967287) & 0xFFFFFFFF;
if ($t475 === 0) { break 1; } elseif ($t475 === 1) { break 2; } else { break 4; }
} while (false);
$l38 = ($l38 + 1) & 0xFFFFFFFF;
$t476 = $l38;
if ($t476) { break 3; }
F45::run(503956476, 291);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l38 = ($l38 + 4294967295) & 0xFFFFFFFF;
$t477 = $l38;
if ($t477) { break 2; }
$l66 = $l36;
} while (false);
$l36 = ((($l7 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l7 : $l36;
$l33 = ((($l39 ^ \PHP_INT_MIN) < ($l36 ^ \PHP_INT_MIN))) ? $l36 : $l39;
$t478 = F1460::run($l37, $l65);
$l37 = $t478;
$l36 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t479 = ($l33 === $l36);
if ($t479) { break 6; }
do {
do {
$t480 = ($l5 === $l36);
if ($t480) { break 1; }
do {
do {
do {
do {
do {
$l31 = ($l4 + $l32) & 0xFFFFFFFF;
$t481 = __loadI328U((($l31 + 624) & 0xFFFFFFFF));
$l38 = $t481;
$t482 = ($l38 + 4294967282) & 0xFFFFFFFF;
if ($t482 === 0) { break 2; } elseif ($t482 === 1) { break 7; } elseif ($t482 === 2) { break 2; } else { break 1; }
} while (false);
$t483 = ($l38 + 4294967272) & 0xFFFFFFFF;
if ($t483 === 0) { break 2; } elseif ($t483 === 1) { break 6; } elseif ($t483 === 2) { break 1; } else { break 3; }
} while (false);
$t484 = (($l37 & 1) === 0);
if ($t484) { break 5; }
break 3;
} while (false);
do {
$t485 = __loadI328U((($l31 + 952) & 0xFFFFFFFF));
$t486 = ($t485 === 0);
if ($t486) { break 1; }
$t487 = __loadI32((($l31 + 960) & 0xFFFFFFFF));
$t488 = __loadI64((($l31 + 968) & 0xFFFFFFFF));
$l65 = $t488;
$t489 = F1461::run((($l65 === 0)) ? 1298688 : $t487, $l65);
$t490 = $t489 & 1;
if ($t490) { break 3; }
} while (false);
do {
$t491 = __loadI328U((($l31 + 1032) & 0xFFFFFFFF));
$t492 = ($t491 === 0);
if ($t492) { break 1; }
$t493 = __loadI32((($l31 + 1040) & 0xFFFFFFFF));
$t494 = __loadI64((($l31 + 1048) & 0xFFFFFFFF));
$l65 = $t494;
$t495 = F1461::run((($l65 === 0)) ? 1298688 : $t493, $l65);
$t496 = $t495 & 1;
if ($t496) { break 3; }
} while (false);
do {
$t497 = __loadI328U((($l31 + 632) & 0xFFFFFFFF));
$t498 = ($t497 === 0);
if ($t498) { break 1; }
$t499 = __loadI32((($l31 + 696) & 0xFFFFFFFF));
$t500 = __loadI64((($l31 + 704) & 0xFFFFFFFF));
$l65 = $t500;
$t501 = F1461::run((($l65 === 0)) ? 1298688 : $t499, $l65);
$t502 = $t501 & 1;
if ($t502) { break 3; }
} while (false);
$t503 = __loadI328U((($l31 + 792) & 0xFFFFFFFF));
$t504 = ($t503 === 0);
if ($t504) { break 4; }
$t505 = __loadI32((($l31 + 856) & 0xFFFFFFFF));
$t506 = __loadI64((($l31 + 864) & 0xFFFFFFFF));
$l65 = $t506;
$t507 = F1461::run((($l65 === 0)) ? 1298688 : $t505, $l65);
$t508 = $t507 & 1;
if ($t508) { break 2; }
break 4;
} while (false);
$t509 = ($l38 !== 9);
if ($t509) { break 3; }
} while (false);
$t510 = !(($l36 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN));
if ($t510) { break 8; }
F1462::run($l0, $l1, $l2, $l4, $l5, $l39, $l66, 1.0, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = (\is_int($v64 = $l66 + -1) ? $v64 : __add64($l66, -1));
break 8;
} while (false);
F48::run(1984834427, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
$l32 = ($l32 + 624) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l31 = ($l31 + 624) & 0xFFFFFFFF;
$l36 = (\is_int($v64 = $l36 + 1) ? $v64 : __add64($l36, 1));
continue 1;
}
} while (false);
F48::run(503956476, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F98::run($l2, 1094001, 2);
} while (false);
F721::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
break 5;
} while (false);
F1462::run($l0, $l1, $l2, $l4, $l5, $l33, $l36, $l41, $l32, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l36;
break 4;
} while (false);
F1462::run($l0, $l1, $l2, $l4, $l5, $l33, $l36, $l41, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l36;
break 3;
} while (false);
$l36 = (\is_int($v64 = $l36 + -1) ? $v64 : __add64($l36, -1));
__storeI64($l1 + 248, $l36);
if (($addr = $l1 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = ($t511 + (__mul32((($l36 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
if (($addr = $l31 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t512;
if (($addr = $l31 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t513 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l40 = $t513;
if (($addr = $l31 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t514;
if (($addr = $l31 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t515 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t515;
if (($addr = $l31 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t516 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t516;
if (($addr = $l31) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t517 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t517;
} while (false);
__storeF64($l1 + 32, $l40);
__storeF64($l1 + 8, $l46);
__storeF64($l1 + 24, $l47);
__storeF64($l1, $l48);
__storeF64($l1 + 40, $l41);
__storeF64($l1 + 16, $l45);
F1119::run($l3, $l2);
F98::run($l2, 1094861, 2);
F721::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
} while (false);
do {
$t518 = ($l30 === 0);
if ($t518) { break 1; }
F98::run($l2, 1094912, 4);
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
$t519 = ($l6 !== 0);
if ($t519) { continue 1; }
break;
}
F45::run(503956476, 1212);
throw new \RuntimeException('wasm trap: unreachable');
}
}
