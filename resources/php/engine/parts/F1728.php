<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1728 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l8 = ($__bloodpdfEngineG0 - 624) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI64($l8 + 144, 0);
__storeI64($l8 + 136, 0);
__storeI64($l8 + 128, 0);
__storeI64($l8 + 120, 0);
do {
do {
do {
$t0 = ($l6 > 24);
if ($t0) { break 1; }
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
$t2 = ($l9 === 0);
if ($t2) { break 1; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t3;
$t4 = (($l2 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 2;
} while (false);
__storeI32($l7 + 8, ($l9 + 4294967295) & 0xFFFFFFFF);
F873::run(($l8 + 96) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l8 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t5;
__storeI64($l8 + 560, $l11);
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t6;
__storeI64($l8 + 552, $l12);
if (($addr = $l8 + 100) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 548, $t7);
if (($addr = $l8 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
__storeI32($l8 + 544, $l13);
$l9 = (int)(($l11 < -6917529027641081856));
$l14 = ($l9) ? (($l8 + 544) & 0xFFFFFFFF) : $l13;
$l15 = 0;
$l16 = 1;
do {
do {
do {
do {
$l12 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $l12;
$l17 = (\is_int($v64 = $l12 + -2) ? $v64 : __add64($l12, -2));
$t9 = !((8 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$l9 = 1;
break 2;
} while (false);
$l9 = 1;
do {
do {
do {
do {
do {
do {
$t10 = ($l17 & 0xFFFFFFFF);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 7; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 6; } elseif ($t10 === 4) { break 4; } elseif ($t10 === 5) { break 3; } elseif ($t10 === 6) { break 7; } elseif ($t10 === 7) { break 7; } elseif ($t10 === 8) { break 5; } else { break 1; }
} while (false);
$l16 = 1;
$t11 = __loadI328U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF));
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l13 = ((($t11 << (8 & 31)) & 0xFFFFFFFF) | $t12) & 65535;
$t13 = ($l13 === 26989);
if ($t13) { break 7; }
$t14 = ($l13 === 28269);
if ($t14) { break 7; }
$l9 = 1;
$l18 = 1;
$l19 = 1;
$t15 = ($l13 !== 28525);
if ($t15) { break 6; }
break 8;
} while (false);
$l15 = 0;
$l16 = 0;
do {
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 1752457581);
if ($t17) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = (int)(($t18 !== 2003792493));
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t19;
$l9 = ((int)(($l9 !== 1651864429))) & ((int)(($l9 !== 1886745453)));
break 5;
} while (false);
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
$t20 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 3) & 0xFFFFFFFF));
$t21 = __loadI6432U($l14);
$t22 = ((($t20 << (32 & 63)) | $t21) !== 8103509970918929261);
if ($t22) { break 4; }
break 6;
} while (false);
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
$t23 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 2) & 0xFFFFFFFF));
$t24 = __loadI6432U($l14);
$t25 = ((($t23 << (32 & 63)) | $t24) !== 8243105118265701741);
if ($t25) { break 3; }
break 5;
} while (false);
$l16 = 1;
$l15 = 0;
$l9 = 1;
$l18 = 0;
$l19 = 0;
$t26 = F21::run($l14, 1053481, 10);
$t27 = ($t26 === 0);
if ($t27) { break 4; }
break 2;
} while (false);
$l9 = 1;
$l18 = 0;
$t28 = F21::run($l14, 1050657, 5);
$l16 = (int)(($t28 !== 0));
$t29 = __loadI6432U(((((($l11 < -6917529027641081856)) ? (($l8 + 544) & 0xFFFFFFFF) : $l13) + 1) & 0xFFFFFFFF));
$t30 = __loadI6432U($l14);
$l17 = ($t29 << (32 & 63)) | $t30;
$l15 = (int)(($l17 === 8392569456515445869));
$l19 = $l15;
$t31 = ($l17 === 8243124913787268973);
if ($t31) { break 3; }
} while (false);
do {
$t32 = ($l16 === 0);
if ($t32) { break 1; }
$t33 = ($l9 === 0);
if ($t33) { break 1; }
$l18 = $l9;
$l19 = $l15;
$t34 = $l15;
if ($t34) { break 3; }
do {
do {
$l17 = (\is_int($v64 = $l12 + -5) ? $v64 : __add64($l12, -5));
$t35 = ((4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t35) { break 1; }
do {
do {
do {
$t36 = ($l17 & 0xFFFFFFFF);
if ($t36 === 0) { break 1; } elseif ($t36 === 1) { break 4; } elseif ($t36 === 2) { break 4; } elseif ($t36 === 3) { break 4; } elseif ($t36 === 4) { break 2; } else { break 1; }
} while (false);
$l19 = 0;
$l18 = 1;
$t37 = F21::run($l14, 1060002, 5);
$t38 = $t37;
if ($t38) { break 2; }
break 4;
} while (false);
$t39 = F21::run($l14, 1053195, 9);
$t40 = $t39;
if ($t40) { break 2; }
$l19 = 0;
$l18 = 1;
break 3;
} while (false);
$l16 = 1;
$t41 = F21::run($l14, 1050880, 5);
$t42 = ($t41 === 0);
if ($t42) { break 5; }
} while (false);
do {
$t43 = ($l11 < 1);
if ($t43) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 5;
} while (false);
$l16 = 1;
break 3;
} while (false);
$l18 = $l9;
$l19 = $l15;
break 2;
} while (false);
$l18 = 1;
$l19 = 1;
} while (false);
__storeI64($l8 + 536, 0);
__storeI64($l8 + 528, 0);
__storeI64($l8 + 520, 0);
__fill($__bloodpdfEngineM, ($l8 + 464) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 512, 1);
F97::run(($l8 + 440) & 0xFFFFFFFF, 16);
$l20 = ($l6 + 1) & 0xFFFFFFFF;
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t45 = __loadI32((((($t44 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l6 = $t45;
$l21 = \unpack('q', \pack('e', $l5))[1];
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t46 = ($l6 === 4294967295);
if ($t46) { break 1; }
do {
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t47;
$t48 = $l15;
if ($t48) { break 1; }
do {
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t50 = ($t49 === 0);
if ($t50) { break 1; }
$t51 = __loadI6432U($l8 + 440);
F85::run($t51);
} while (false);
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t52, $t53, $t54);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t55, $t56, $t57);
do {
$t58 = ($l11 < 1);
if ($t58) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 9;
} while (false);
$l17 = $l6;
$t59 = !(($l17 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t59) { break 2; }
do {
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($t60 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t61 = __loadI328U((($l9 + 26) & 0xFFFFFFFF));
$l13 = $t61;
$t62 = ($l13 !== 1);
if ($t62) { break 1; }
do {
$t63 = ($l12 !== 9);
if ($t63) { break 1; }
$t64 = F21::run($l14, 1053195, 9);
$t65 = $t64;
if ($t65) { break 1; }
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 === 0);
if ($t67) { break 1; }
do {
$t68 = F483::run($l1, $l6, 1225392);
$t69 = $t68 & 1;
if ($t69) { break 1; }
$t70 = F483::run($l1, $l6, 1225440);
$t71 = (($t70 & 1) === 0);
if ($t71) { break 2; }
} while (false);
$l6 = 4294967295;
do {
$t72 = !(($l17 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t72) { break 1; }
$t73 = __loadI32((($l9 + 8) & 0xFFFFFFFF));
$l6 = $t73;
} while (false);
__storeI32($l7 + 8, ($l15 + 4294967295) & 0xFFFFFFFF);
continue 9;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t74 = $l19;
if ($t74) { break 1; }
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t75;
$t76 = $l16 & ((int)(((2 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN))));
if ($t76) { break 1; }
$t77 = ($l18 === 0);
if ($t77) { break 2; }
$l22 = $l5;
$t78 = ($l12 !== 5);
if ($t78) { break 8; }
$t79 = F21::run($l14, 1050880, 5);
$t80 = $t79;
if ($t80) { break 3; }
$t81 = ($l17 === 0);
if ($t81) { break 3; }
break 5;
} while (false);
do {
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t83 = ($t82 === 0);
if ($t83) { break 1; }
$t84 = __loadI6432U($l8 + 440);
F85::run($t84);
} while (false);
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t85, $t86, $t87);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t88 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t88, $t89, $t90);
do {
$t91 = ($l11 < 1);
if ($t91) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 16;
} while (false);
$t92 = ($l17 !== 0);
if ($t92) { break 2; }
$l22 = $l5;
$t93 = ($l12 !== 5);
if ($t93) { break 6; }
} while (false);
$t94 = F21::run($l14, 1060002, 5);
$l15 = (int)(($t94 === 0));
break 3;
} while (false);
$l23 = 0.7;
$t95 = ($l12 !== 5);
if ($t95) { break 3; }
} while (false);
$l15 = 1;
} while (false);
$t96 = F21::run($l14, 1060002, 5);
$l13 = $t96;
$l22 = $l5;
$t97 = ($l15 === 0);
if ($t97) { break 2; }
$l23 = ($l13) ? (0.7) : (0.91);
} while (false);
$l22 = $l5;
$l23 = $l5 * $l23;
$l23 = (($l23 > (4.0))) ? $l23 : (4.0);
$t98 = ($l5 < $l23);
if ($t98) { break 1; }
$l22 = $l5;
$t99 = ($l23 != $l23);
if ($t99) { break 1; }
do {
$t100 = ($l5 == $l23);
if ($t100) { break 1; }
$l22 = $l23;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) | $l21)))[1];
} while (false);
F1728::run(($l8 + 384) & 0xFFFFFFFF, $l1, $l6, $l3, $l4, $l22, $l20, $l7);
do {
if (($addr = $l8 + 432) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t101 = \ord($__bloodpdfEngineM[$addr]);
$t102 = $t101;
if ($t102) { break 1; }
if (($addr = $l8 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t103, $t104, $t105);
do {
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 === 0);
if ($t107) { break 1; }
$t108 = __loadI6432U($l8 + 440);
F85::run($t108);
} while (false);
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t109, $t110, $t111);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t112, $l17, $t113);
do {
$t114 = ($l11 < 1);
if ($t114) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 10;
} while (false);
do {
$t115 = $l16;
if ($t115) { break 1; }
if (($addr = $l8 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1880::run(($l8 + 464) & 0xFFFFFFFF, ($l8 + 384) & 0xFFFFFFFF, $t116, 0.0);
if (($addr = $l8 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t117, $t118, $t119);
break 8;
} while (false);
$t120 = F74::run(($l8 + 520) & 0xFFFFFFFF, 56, 4020410099);
__copy($__bloodpdfEngineM, $t120, ($l8 + 384) & 0xFFFFFFFF, 56);
break 7;
} while (false);
__storeI32($l7 + 8, ($l15 + 4294967295) & 0xFFFFFFFF);
$t121 = ($l13 === 2);
if ($t121) { break 5; }
break 6;
} while (false);
do {
do {
do {
do {
do {
$t122 = ($l19 === 0);
if ($t122) { break 1; }
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t123, $t124, $t125);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t126, $t127, $t128);
F264::run(($l8 + 24) & 0xFFFFFFFF, ($l8 + 440) & 0xFFFFFFFF);
__storeI32($l8 + 340, 0);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t129;
__storeI64($l8 + 352, $l10);
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 344, $t130);
if (($addr = $l8 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l8 + 336, $t131);
F65::run($l8, ($l8 + 336) & 0xFFFFFFFF);
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t132;
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t133;
if (($addr = $l8 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t134;
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t135;
do {
$t136 = ($l10 < 1);
if ($t136) { break 1; }
F64::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
F666::run(($l8 + 120) & 0xFFFFFFFF, $l1, $l2, 1225368);
if (($addr = $l8 + 120) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t137 = \ord($__bloodpdfEngineM[$addr]);
$t138 = $t137;
if ($t138) { break 2; }
$l10 = 0;
__storeI64($l8 + 204, 0);
__storeI32($l8 + 200, 1097352);
__storeI64($l8 + 212, 0);
__storeI32($l8 + 220, 0);
$l17 = 0;
break 3;
} while (false);
do {
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t140 = ($t139 === 0);
if ($t140) { break 1; }
$t141 = __loadI6432U($l8 + 440);
F85::run($t141);
} while (false);
$t142 = $l16;
if ($t142) { break 4; }
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t143, $t144, $t145);
$l6 = 1;
do {
$t146 = ($l12 !== 5);
if ($t146) { break 1; }
$t147 = F21::run($l14, 1050657, 5);
$l6 = (int)(($t147 !== 0));
} while (false);
do {
$t148 = ($l11 < 1);
if ($t148) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t149;
$t150 = $l6 | ((int)(($l10 === 0)));
if ($t150) { break 3; }
F1881::run($l0, ($l8 + 464) & 0xFFFFFFFF, $l5);
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t151, $l10, $t152);
break 11;
} while (false);
if (($addr = $l8 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t153;
__storeI64($l8 + 216, $l10);
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t154;
__storeI64($l8 + 208, $l17);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 200, $t155);
} while (false);
$l6 = 1;
do {
$l1 = (int)(($l10 < -6917529027641081856));
$t156 = ((($l1) ? (((($l10 >> 56) & 255)) & 31) : $l17) !== 6);
if ($t156) { break 1; }
if (($addr = $l8 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t158 = F21::run(($l1) ? (($l8 + 200) & 0xFFFFFFFF) : $t157, 1055763, 6);
$l6 = (int)(($t158 !== 0));
} while (false);
do {
$t159 = ($l10 < 1);
if ($t159) { break 1; }
F64::run(($l8 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l8 + 160, $l24);
__storeI32($l8 + 156, $l7);
__storeI32($l8 + 152, $l9);
__storeI64($l8 + 168, $l12);
F1730::run($l0, $l3, $l4, ($l8 + 544) & 0xFFFFFFFF, ($l8 + 152) & 0xFFFFFFFF, $l5, $l6);
do {
$t160 = ($l12 < 1);
if ($t160) { break 1; }
F64::run(($l8 + 152) & 0xFFFFFFFF);
} while (false);
$t161 = ($l11 < 1);
if ($t161) { break 9; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
break 9;
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l8 + 464) & 0xFFFFFFFF, 56);
break 8;
} while (false);
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t162, $t163, $t164);
$t165 = ($l12 === 9);
if ($t165) { break 2; }
break 3;
} while (false);
F48::run(2010205049, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t166 = F21::run($l14, 1053195, 9);
$t167 = $t166;
if ($t167) { break 1; }
do {
$t168 = ($l11 < 1);
if ($t168) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t169;
do {
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t170;
$t171 = ($l10 === 1);
if ($t171) { break 1; }
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($l6, $l10, $t172);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 6;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l6, 56);
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($l6, 0, $t173);
break 5;
} while (false);
do {
$t174 = $l18;
if ($t174) { break 1; }
$l17 = 2;
$l13 = 0;
do {
do {
$l10 = (\is_int($v64 = $l12 + -4) ? $v64 : __add64($l12, -4));
$t175 = !((6 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN));
if ($t175) { break 1; }
$l9 = 0;
$l15 = 0;
break 2;
} while (false);
$l9 = 0;
$l15 = 0;
do {
do {
do {
do {
do {
do {
$t176 = ($l10 & 0xFFFFFFFF);
if ($t176 === 0) { break 2; } elseif ($t176 === 1) { break 4; } elseif ($t176 === 2) { break 3; } elseif ($t176 === 3) { break 5; } elseif ($t176 === 4) { break 7; } elseif ($t176 === 5) { break 7; } elseif ($t176 === 6) { break 1; } else { break 2; }
} while (false);
$l9 = 0;
$l15 = 0;
$t177 = F21::run($l14, 1053481, 10);
$t178 = $t177;
if ($t178) { break 6; }
$l9 = 1;
break 5;
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t179;
$l13 = (int)(($l6 === 1886745453));
$l15 = (int)(($l6 === 1651864429));
$l9 = 0;
break 5;
} while (false);
$t180 = F21::run($l14, 1053770, 6);
$l9 = (int)(($t180 === 0));
$l15 = $l9;
break 4;
} while (false);
$l15 = 0;
$t181 = F21::run($l14, 1053492, 5);
$l9 = (int)(($t181 === 0));
$l13 = $l9;
break 3;
} while (false);
$l9 = 0;
$l15 = 0;
$l13 = 0;
$t182 = F21::run($l14, 1054026, 7);
$t183 = $t182;
if ($t183) { break 2; }
} while (false);
$l17 = 3;
$l15 = 1;
$l13 = 1;
} while (false);
do {
do {
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t184;
$t185 = ($l12 === $l17);
if ($t185) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, 49);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t186;
break 2;
} while (false);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t187;
__fill($__bloodpdfEngineM, ($l8 + 568) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 616, 1);
$l10 = 1;
$l16 = ($l1 + 24) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t188;
$l23 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l16 + (__mul32((($l10 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t189 = ($l17 === $l10);
if ($t189) { break 2; }
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t190;
$l7 = ($l6 + 56) & 0xFFFFFFFF;
$l6 = $l7;
$t191 = ($l23 > $l22);
if ($t191) { continue 1; }
$l6 = $l7;
$t192 = ($l22 != $l22);
if ($t192) { continue 1; }
break;
}
$l23 = (($l23 == $l22)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1]) : $l22;
continue 2;
} while (false);
break;
}
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l1, ($l9) ? (($l23 - $l25) * (0.5)) : (0.0), 0.0);
do {
$t193 = ($l15 === 0);
if ($t193) { break 1; }
$l6 = ($l1 + 56) & 0xFFFFFFFF;
do {
do {
$t194 = ($l9 === 0);
if ($t194) { break 1; }
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t196 = __loadF64((($l1 + 88) & 0xFFFFFFFF));
$l22 = ($l5 * (0.06)) + ($t195 + $t196);
$t197 = __loadF64((($l1 + 80) & 0xFFFFFFFF));
$l25 = ($l23 - $t197) * (0.5);
break 2;
} while (false);
do {
$t198 = __loadF64((($l1 + 88) & 0xFFFFFFFF));
$l22 = ($l5 * (0.04)) + $t198;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t199 + ($l5 * (-0.2));
$t200 = ($l22 > $l25);
if ($t200) { break 1; }
$t201 = ($l25 != $l25);
if ($t201) { break 1; }
do {
$t202 = ($l22 == $l25);
if ($t202) { break 1; }
$l22 = $l25;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t203;
} while (false);
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l6, $l25, $l22);
} while (false);
do {
$t204 = ($l13 === 0);
if ($t204) { break 1; }
$l6 = ($l1 + (__mul32((($l17 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$l7 = ($l6 + 4294967240) & 0xFFFFFFFF;
do {
do {
$t205 = ($l9 === 0);
if ($t205) { break 1; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t207 = __loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$l22 = ($l5 * (0.06)) + ($t206 + $t207);
$t208 = __loadF64((($l6 + 4294967264) & 0xFFFFFFFF));
$l23 = ($l23 - $t208) * (0.5);
break 2;
} while (false);
do {
$t209 = __loadF64((($l6 + 4294967280) & 0xFFFFFFFF));
$l22 = ($l5 * (0.04)) + $t209;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t210 + ($l5 * (-0.08));
$t211 = ($l22 > $l23);
if ($t211) { break 1; }
$t212 = ($l23 != $l23);
if ($t212) { break 1; }
do {
$t213 = ($l22 == $l23);
if ($t213) { break 1; }
$l22 = $l23;
break 2;
} while (false);
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l22))[1]))))[1];
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t214;
} while (false);
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l7, $l23, -$l22);
} while (false);
if (($addr = $l8 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l8 + 592, ($l5 * (0.05)) + $t215);
__copy($__bloodpdfEngineM, $l0, ($l8 + 568) & 0xFFFFFFFF, 56);
} while (false);
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($l1, $l12, $t216);
$t217 = ($l11 < 1);
if ($t217) { break 5; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
break 5;
} while (false);
do {
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t218;
$t219 = ($l10 === 2);
if ($t219) { break 1; }
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t220 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t220, $l10, $t221);
do {
$t222 = ($l11 < 1);
if ($t222) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 5;
} while (false);
$l7 = 0;
do {
$t223 = ($l12 !== 5);
if ($t223) { break 1; }
$t224 = F21::run($l14, 1050880, 5);
$l7 = (int)(($t224 === 0));
} while (false);
do {
$t225 = ($l11 < 1);
if ($t225) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t226 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t226;
do {
$t227 = ($l7 === 0);
if ($t227) { break 1; }
F1881::run(($l8 + 280) & 0xFFFFFFFF, $l6, $l5);
__fill($__bloodpdfEngineM, ($l8 + 224) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 272, 1);
$t228 = __loadF64((($l6 + 80) & 0xFFFFFFFF));
F1880::run(($l8 + 224) & 0xFFFFFFFF, ($l8 + 280) & 0xFFFFFFFF, $t228, 0.0);
if (($addr = $l8 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t229 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t229;
if (($addr = $l8 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t230 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t230;
if (($addr = $l8 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t231 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t231, $t232, $t233);
$t234 = __loadF64((($l6 + 96) & 0xFFFFFFFF));
F1880::run(($l8 + 224) & 0xFFFFFFFF, ($l6 + 56) & 0xFFFFFFFF, 0.0, ((($l5 + $l22) * (0.45)) - $l5) - $t234);
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($l6, 2, $t235);
__copy($__bloodpdfEngineM, $l0, ($l8 + 224) & 0xFFFFFFFF, 56);
break 5;
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 568) & 0xFFFFFFFF, 0, 48);
__storeI328($l8 + 616, 1);
$l7 = ($l6 + 56) & 0xFFFFFFFF;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t236;
$l25 = $l23;
do {
$t237 = __loadF64((($l6 + 80) & 0xFFFFFFFF));
$l22 = $t237;
$t238 = ($l23 > $l22);
if ($t238) { break 1; }
$l25 = $l23;
$t239 = ($l22 != $l22);
if ($t239) { break 1; }
$l25 = $l22;
$t240 = ($l23 != $l22);
if ($t240) { break 1; }
$l25 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l22))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
} while (false);
$l25 = ($l5 * (0.28)) + $l25;
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t242 = ($l25 - $l23) * (0.5);
$l23 = $l5 * (0.09);
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l6, $t242, (-$t241) - $l23);
$t243 = __loadF64((($l6 + 88) & 0xFFFFFFFF));
F1880::run(($l8 + 568) & 0xFFFFFFFF, $l7, ($l25 - $l22) * (0.5), $l23 + $t243);
F1882::run(($l8 + 568) & 0xFFFFFFFF, $l5 * (0.04), 0.0, $l25 + ($l5 * (-0.08)), $l5 * (0.065));
__storeF64($l8 + 592, $l25);
__copy($__bloodpdfEngineM, $l0, ($l8 + 568) & 0xFFFFFFFF, 56);
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($l6, 2, $t244);
break 4;
} while (false);
F471::run(($l8 + 72) & 0xFFFFFFFF, $l1, $l6);
if (($addr = $l8 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t245;
__storeI64($l8 + 376, $l17);
if (($addr = $l8 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t246;
__storeI64($l8 + 368, $l24);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 360, $t247);
do {
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t248 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t248;
$l24 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l24;
$t249 = !(($l26 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t249) { break 1; }
do {
$t250 = ($l17 < 1);
if ($t250) { break 1; }
F64::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t252 = ($t251 === 0);
if ($t252) { break 1; }
$t253 = __loadI6432U($l8 + 440);
F85::run($t253);
} while (false);
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t254 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t254, $t255, $t256);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t257, $t258, $t259);
do {
$t260 = ($l11 < 1);
if ($t260) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 4;
} while (false);
__storeI64($l7, (\is_int($v64 = $l26 - $l24) ? $v64 : __sub64($l26, $l24)));
do {
do {
do {
$t261 = $l19;
if ($t261) { break 1; }
F65::run(($l8 + 48) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF);
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t262;
__storeI64($l8 + 192, $l17);
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t263;
__storeI64($l8 + 184, $l24);
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 176, $t264);
if (($addr = $l8 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t266 = ($t265 >= 1);
if ($t266) { break 2; }
break 3;
} while (false);
do {
if (($addr = $l8 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l26 = $t267;
$l24 = (\is_int($v64 = $l26 + $l24) ? $v64 : __add64($l26, $l24));
$t268 = (($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN));
if ($t268) { break 1; }
do {
$t269 = !((4096 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN));
if ($t269) { break 1; }
do {
$t270 = ($l17 < 1);
if ($t270) { break 1; }
F64::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t272 = ($t271 === 0);
if ($t272) { break 1; }
$t273 = __loadI6432U($l8 + 440);
F85::run($t273);
} while (false);
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t274 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t274, $t275, $t276);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t277, $t278, $t279);
do {
$t280 = ($l11 < 1);
if ($t280) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 7;
} while (false);
F187::run(($l8 + 440) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF);
if (($addr = $l8 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t282 = ($t281 < 1);
if ($t282) { break 4; }
F64::run(($l8 + 360) & 0xFFFFFFFF);
break 4;
} while (false);
F45::run(2010205049, 296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l8 + 360) & 0xFFFFFFFF);
} while (false);
$l24 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l24;
do {
$t283 = ($l17 < 1);
if ($t283) { break 1; }
F64::run(($l8 + 176) & 0xFFFFFFFF);
} while (false);
$t284 = ($l24 === 0);
if ($t284) { break 1; }
do {
if (($addr = $l8 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t286 = ($t285 === 0);
if ($t286) { break 1; }
$t287 = __loadI6432U($l8 + 440);
F85::run($t287);
} while (false);
if (($addr = $l8 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t288, $t289, $t290);
if (($addr = $l8 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1879::run($t291, $t292, $t293);
do {
$t294 = ($l11 < 1);
if ($t294) { break 1; }
F64::run(($l8 + 544) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 49);
break 3;
} while (false);
$t295 = __loadI32((($l9 + 8) & 0xFFFFFFFF));
$l6 = $t295;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l8 + 624) & 0xFFFFFFFF;
}
}
