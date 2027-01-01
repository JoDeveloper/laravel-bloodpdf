<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1841 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, 0);
__storeI64($l2 + 72, 0);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l5) ? $l1 : $t2;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l14;
$l16 = $l13;
do {
do {
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = F1884::run($l1, $l3);
$l3 = $t4;
$t5 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
do {
do {
$t6 = __loadI328U((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t6;
$t7 = ((((($l5 & 223) + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t7) { break 1; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
break 2;
} while (false);
$l5 = $l7;
$t8 = (($l7 & 255) === 0);
if ($t8) { break 2; }
} while (false);
do {
$t9 = (($l5 & 223) !== 90);
if ($t9) { break 1; }
F1302::run(($l2 + 72) & 0xFFFFFFFF);
$l7 = 0;
break 3;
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
$l7 = ($l5 | 32) & 255;
$t10 = ($l7 === 109);
if ($t10) { break 1; }
$t11 = ($l7 === 108);
if ($t11) { break 2; }
$t12 = ($l7 === 104);
if ($t12) { break 5; }
$l17 = $l5 & 255;
$t13 = ($l17 + 4294967215) & 0xFFFFFFFF;
if ($t13 === 0) { break 9; } elseif ($t13 === 1) { break 4; } elseif ($t13 === 2) { break 7; } elseif ($t13 === 3) { break 9; } elseif ($t13 === 4) { break 4; } elseif ($t13 === 5) { break 6; } else { break 3; }
} while (false);
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 !== 1);
if ($t15) { break 12; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t16;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t17);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = ($t18 !== 1);
if ($t19) { break 12; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t20;
$l7 = (int)((($l5 & 255) === 109));
$l12 = ($l7) ? ($l15 + $l13) : $l13;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t21;
$l11 = ($l7) ? ($l16 + $l13) : $l13;
F1300::run(($l2 + 72) & 0xFFFFFFFF, $l12, $l11);
$l7 = ($l7) ? 108 : 76;
break 13;
} while (false);
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$t23 = ($t22 !== 1);
if ($t23) { break 11; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t24;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t25);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = ($t26 !== 1);
if ($t27) { break 11; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t28;
$l7 = (int)((($l5 & 255) === 108));
$l14 = ($l7) ? ($l15 + $l13) : $l13;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t29;
$l13 = ($l7) ? ($l16 + $l13) : $l13;
F1301::run(($l2 + 72) & 0xFFFFFFFF, $l14, $l13);
break 10;
} while (false);
$l18 = 1;
do {
$t30 = ($l17 + 4294967183) & 0xFFFFFFFF;
if ($t30 === 0) { break 8; } elseif ($t30 === 1) { break 2; } elseif ($t30 === 2) { break 6; } elseif ($t30 === 3) { break 8; } elseif ($t30 === 4) { break 2; } elseif ($t30 === 5) { break 4; } else { break 1; }
} while (false);
$t31 = ($l17 === 67);
if ($t31) { break 4; }
$t32 = ($l17 === 99);
if ($t32) { break 5; }
} while (false);
$t33 = ($l7 !== 97);
if ($t33) { break 9; }
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
$t35 = ($t34 !== 1);
if ($t35) { break 9; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t36;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t37);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = ($t38 !== 1);
if ($t39) { break 9; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t40;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t41);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = ($t42 !== 1);
if ($t43) { break 9; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t44;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1886::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t45);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
$t47 = ($t46 !== 1);
if ($t47) { break 9; }
if (($addr = $l2 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t48 = \ord($__bloodpdfEngineM[$addr]);
$l22 = $t48;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1886::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t49);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$t51 = ($t50 !== 1);
if ($t51) { break 9; }
if (($addr = $l2 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t52 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t52;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t53);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = ($t54 !== 1);
if ($t55) { break 9; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t56;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t57);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$t59 = ($t58 === 1);
if ($t59) { break 7; }
break 9;
} while (false);
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = ($t60 !== 1);
if ($t61) { break 8; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t62;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t63;
$l14 = ((($l5 & 255) === 104)) ? ($l15 + $l13) : $l13;
F1301::run(($l2 + 72) & 0xFFFFFFFF, $l14, $l16);
$l7 = $l5;
$l8 = $l5;
$l13 = $l16;
continue 10;
} while (false);
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$t65 = ($t64 !== 1);
if ($t65) { break 7; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t66;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t67;
$l13 = (($l17 === 118)) ? ($l16 + $l13) : $l13;
F1301::run(($l2 + 72) & 0xFFFFFFFF, $l15, $l13);
$l7 = $l5;
$l8 = $l5;
$l14 = $l15;
continue 9;
} while (false);
$l18 = 0;
} while (false);
do {
do {
$t68 = ($l7 === 99);
if ($t68) { break 1; }
$l7 = (($l8 + 4294967229) & 0xFFFFFFFF) & 207;
$l23 = ($l7) ? $l16 : (($l16 + $l16) - $l9);
$l19 = ($l7) ? $l15 : (($l15 + $l15) - $l10);
break 2;
} while (false);
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t69 = \ord($__bloodpdfEngineM[$addr]);
$t70 = ($t69 !== 1);
if ($t70) { break 6; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t71;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t72);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$t74 = ($t73 !== 1);
if ($t74) { break 6; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t75;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t76;
$l23 = ($l18) ? ($l16 + $l14) : $l14;
$l19 = ($l18) ? ($l15 + $l13) : $l13;
} while (false);
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$t78 = ($t77 !== 1);
if ($t78) { break 5; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t79;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t80);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t81 = \ord($__bloodpdfEngineM[$addr]);
$t82 = ($t81 !== 1);
if ($t82) { break 5; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t83;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t84);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$t86 = ($t85 !== 1);
if ($t86) { break 5; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t87;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t88);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
$t90 = ($t89 !== 1);
if ($t90) { break 5; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t91;
$l10 = ($l18) ? ($l15 + $l13) : $l13;
$l9 = ($l18) ? ($l16 + $l14) : $l14;
$l14 = ($l18) ? ($l15 + $l21) : $l21;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t92;
$l13 = ($l18) ? ($l16 + $l13) : $l13;
F1843::run(($l2 + 72) & 0xFFFFFFFF, $l19, $l23, $l10, $l9, $l14, $l13);
break 4;
} while (false);
$l18 = 0;
} while (false);
do {
do {
do {
$t93 = ($l7 === 113);
if ($t93) { break 1; }
$l21 = $l16;
$l23 = $l15;
do {
$l7 = $l8 & 255;
$t94 = ($l7 + 4294967215) & 0xFFFFFFFF;
if ($t94 === 0) { break 3; } elseif ($t94 === 1) { break 4; } elseif ($t94 === 2) { break 4; } elseif ($t94 === 3) { break 3; } else { break 1; }
} while (false);
$l21 = $l16;
$l23 = $l15;
$t95 = ($l7 + 4294967183) & 0xFFFFFFFF;
if ($t95 === 0) { break 2; } elseif ($t95 === 1) { break 3; } elseif ($t95 === 2) { break 3; } elseif ($t95 === 3) { break 2; } else { break 3; }
} while (false);
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$t97 = ($t96 !== 1);
if ($t97) { break 5; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t98;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t99);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$t101 = ($t100 !== 1);
if ($t101) { break 5; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t102;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t103;
$l21 = ($l18) ? ($l16 + $l14) : $l14;
$l23 = ($l18) ? ($l15 + $l13) : $l13;
break 2;
} while (false);
$l21 = ($l16 + $l16) - $l9;
$l23 = ($l15 + $l15) - $l10;
} while (false);
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t104 = \ord($__bloodpdfEngineM[$addr]);
$t105 = ($t104 !== 1);
if ($t105) { break 3; }
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t106;
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1885::run(($l2 + 48) & 0xFFFFFFFF, $l1, $t107);
if (($addr = $l2 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = ($t108 !== 1);
if ($t109) { break 3; }
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t110;
$l14 = ($l18) ? ($l15 + $l13) : $l13;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t111;
$l13 = ($l18) ? ($l16 + $l13) : $l13;
F1843::run(($l2 + 72) & 0xFFFFFFFF, $l15 + (($l23 - $l15) * (0.6666666666666666)), $l16 + (($l21 - $l16) * (0.6666666666666666)), $l14 + (($l23 - $l14) * (0.6666666666666666)), $l13 + (($l21 - $l13) * (0.6666666666666666)), $l14, $l13);
$l7 = $l5;
$l8 = $l5;
$l9 = $l21;
$l10 = $l23;
continue 5;
} while (false);
if (($addr = $l2 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t112;
if (($addr = $l2 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t113;
$l7 = (int)(($l17 === 97));
$l13 = ($l7) ? ($l16 + $l13) : $l13;
do {
$l14 = ($l7) ? ($l15 + $l14) : $l14;
$l23 = $l15 - $l14;
$t114 = (((int)(((\abs($l23)) < (1.0E-9)))) === 0);
if ($t114) { break 1; }
$l7 = $l5;
$l8 = $l5;
$t115 = ((\abs(($l16 - $l13))) < (1.0E-9));
if ($t115) { continue 5; }
} while (false);
do {
$l24 = \abs($l19);
$t116 = ($l24 < (1.0E-9));
if ($t116) { break 1; }
$l25 = \abs($l20);
$t117 = ($l25 < (1.0E-9));
if ($t117) { break 1; }
do {
$t118 = F22::run($l21, 360.0);
$l21 = $t118;
$t119 = (((int)(($l21 < (0.0)))) === 0);
if ($t119) { break 1; }
$l21 = $l21 + (360.0);
$t120 = ($l21 != (360.0));
if ($t120) { break 1; }
$l21 = 0.0;
} while (false);
F1887::run(($l2 + 32) & 0xFFFFFFFF, $l21 * (0.017453292519943295));
do {
$l26 = $l23 * (0.5);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t121;
$l27 = ($l16 - $l13) * (0.5);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t122;
$l28 = ($l26 * $l21) + ($l27 * $l23);
$l29 = $l28 * $l28;
$l30 = $l19 * $l19;
$l19 = ($l27 * $l21) - ($l26 * $l23);
$l27 = $l19 * $l19;
$l26 = $l20 * $l20;
$l20 = (__fdiv($l29, $l30)) + (__fdiv($l27, $l26));
$t123 = (((int)(($l20 > (1.0)))) === 0);
if ($t123) { break 1; }
$l20 = sqrt($l20);
$l25 = $l25 * $l20;
$l26 = $l25 * $l25;
$l24 = $l24 * $l20;
$l30 = $l24 * $l24;
} while (false);
$l20 = 0.0;
do {
$l29 = $l29 * $l26;
$l27 = $l27 * $l30;
$l31 = $l29 + $l27;
$t124 = (((int)(($l31 > (1.0E-12)))) === 0);
if ($t124) { break 1; }
$l30 = (($l26 * $l30) - $l27) - $l29;
$t125 = (((int)(($l30 > (0.0)))) === 0);
if ($t125) { break 1; }
$l20 = sqrt((__fdiv($l30, $l31)));
} while (false);
$l30 = (($l18 ^ $l22) & 1) ? $l20 : (-$l20);
$l20 = (__fdiv(($l19 * $l24), $l25)) * $l30;
$l26 = -$l28;
$l30 = (__fdiv(($l25 * $l26), $l24)) * $l30;
$l27 = ($l23 * $l20) + ($l21 * $l30);
$l29 = ($l16 + $l13) * (0.5);
$l31 = ($l21 * $l20) - ($l23 * $l30);
$l15 = ($l15 + $l14) * (0.5);
$l16 = __fdiv(($l28 - $l20), $l24);
$l28 = __fdiv(($l19 - $l30), $l25);
$t126 = F1888::run(1.0, 0.0, $l16, $l28);
$l32 = $t126;
$t127 = F1888::run($l16, $l28, __fdiv(($l26 - $l20), $l24), __fdiv(((-$l19) - $l30), $l25));
$l16 = $t127;
do {
do {
$t128 = $l18 & 1;
if ($t128) { break 1; }
$t129 = (((int)(($l16 > (0.0)))) === 0);
if ($t129) { break 2; }
$l16 = $l16 + (-6.283185307179586);
break 2;
} while (false);
$t130 = (((int)(($l16 < (0.0)))) === 0);
if ($t130) { break 1; }
$l16 = $l16 + (6.283185307179586);
} while (false);
$l20 = $l29 + $l27;
$l28 = $l15 + $l31;
$l15 = \ceil((__fdiv((\abs($l16)), (1.5707963267948966))));
$l33 = (($l15 < (1.0))) ? 1 : (__sat_u64($l15));
$l34 = (\is_int($v64 = $l33 + -1) ? $v64 : __add64($l33, -1));
$l27 = __fdiv($l16, (__u64tof($l33)));
$t131 = F1757::run($l27 * (0.25));
$l16 = $t131 * (1.3333333333333333);
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t132 = ($l33 === $l35);
if ($t132) { break 3; }
$l30 = $l32 + ($l27 * (__u64tof($l35)));
F1887::run(($l2 + 16) & 0xFFFFFFFF, $l30);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t133;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t134;
F1887::run($l2, $l27 + $l30);
$l30 = $l25 * ($l15 + ($l16 * $l19));
$l15 = $l24 * ($l19 - ($l16 * $l15));
$l29 = ($l21 * $l30) + ($l20 + ($l23 * $l15));
$l31 = ($l28 + ($l21 * $l15)) - ($l23 * $l30);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l30 = $t135;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l26 = $t136;
$l15 = $l25 * ($l30 - ($l16 * $l26));
$l19 = $l24 * ($l26 + ($l16 * $l30));
$l36 = ($l21 * $l15) + ($l20 + ($l23 * $l19));
$l37 = ($l28 + ($l21 * $l19)) - ($l23 * $l15);
$l15 = $l14;
$l19 = $l13;
do {
$t137 = ($l34 === $l35);
if ($t137) { break 1; }
$l15 = $l25 * $l30;
$l30 = $l24 * $l26;
$l19 = ($l21 * $l15) + ($l20 + ($l23 * $l30));
$l15 = ($l28 + ($l21 * $l30)) - ($l23 * $l15);
} while (false);
F1843::run(($l2 + 72) & 0xFFFFFFFF, $l31, $l29, $l37, $l36, $l15, $l19);
$l35 = (\is_int($v64 = $l35 + 1) ? $v64 : __add64($l35, 1));
continue 1;
}
} while (false);
F1301::run(($l2 + 72) & 0xFFFFFFFF, $l14, $l13);
} while (false);
$l7 = $l5;
$l8 = $l5;
continue 3;
} while (false);
if (($addr = $l2 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t138);
if (($addr = $l2 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t139);
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t140);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
$l8 = $l5;
$l13 = $l11;
$l14 = $l12;
continue 1;
}
}
}
