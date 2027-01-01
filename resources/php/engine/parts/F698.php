<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F698 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F65::run(($l3 + 104) & 0xFFFFFFFF, $l0);
if (($addr = $l3 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
__storeI64($l3 + 144, $l4);
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 136, $t1);
if (($addr = $l3 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 128, $t2);
F670::run(($l3 + 80) & 0xFFFFFFFF, ($l3 + 128) & 0xFFFFFFFF);
if (($addr = $l3 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
__storeI64($l3 + 192, $l5);
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l3 + 184, $l6);
if (($addr = $l3 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 176, $t5);
$l7 = $l5;
do {
$t6 = ($l4 < 1);
if ($t6) { break 1; }
F64::run(($l3 + 128) & 0xFFFFFFFF);
if (($addr = $l3 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t7;
if (($addr = $l3 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
} while (false);
do {
do {
$t9 = (((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l6) !== 0);
if ($t9) { break 1; }
$l0 = 1;
$t10 = ($l5 < 1);
if ($t10) { break 2; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
F688::run(($l3 + 152) & 0xFFFFFFFF, ($l3 + 176) & 0xFFFFFFFF, 44);
do {
$t11 = ($l5 < 1);
if ($t11) { break 1; }
F64::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
if (($addr = $l3 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
if (($addr = $l3 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t13;
if (($addr = $l3 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t15 = ($l6 === $l9);
if ($t15) { break 1; }
F65::run(($l3 + 56) & 0xFFFFFFFF, ($l10 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l3 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t16;
__storeI64($l3 + 264, $l4);
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 256, $t17);
if (($addr = $l3 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 248, $t18);
F670::run(($l3 + 32) & 0xFFFFFFFF, ($l3 + 248) & 0xFFFFFFFF);
if (($addr = $l3 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t19;
__storeI64($l3 + 312, $l7);
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t20;
__storeI64($l3 + 304, $l5);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 296, $t21);
do {
$t22 = ($l4 < 1);
if ($t22) { break 1; }
F64::run(($l3 + 248) & 0xFFFFFFFF);
if (($addr = $l3 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t23;
if (($addr = $l3 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
} while (false);
do {
do {
do {
$t25 = (((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l5) !== 0);
if ($t25) { break 1; }
$t26 = ($l7 >= 1);
if ($t26) { break 2; }
break 8;
} while (false);
F704::run(($l3 + 200) & 0xFFFFFFFF, ($l3 + 296) & 0xFFFFFFFF);
if (($addr = $l3 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t27;
if (($addr = $l3 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t28;
if (($addr = $l3 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t29;
$t30 = ($l5 !== 0);
if ($t30) { break 2; }
F344::run($l0, 0, $l11);
if (($addr = $l3 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t31 < 1);
if ($t32) { break 7; }
} while (false);
F64::run(($l3 + 296) & 0xFFFFFFFF);
break 6;
} while (false);
$l12 = 0;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t33;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = (int)(($l7 < -6917529027641081856));
$l7 = __add64((($l13) ? (((($l7 >> 56) & 255)) & 31) : $t34), -3);
$t35 = ((1 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t35) { break 3; }
do {
$t36 = ($l7 & 0xFFFFFFFF);
if ($t36 === 0) { break 1; } elseif ($t36 === 1) { break 3; } else { break 1; }
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t38 = F21::run(($l13) ? $l0 : $t37, 1050904, 3);
$l14 = $t38;
$t39 = ($l5 === 1);
if ($t39) { break 3; }
$l13 = 0;
$t40 = $l14;
if ($t40) { break 4; }
$t41 = F66::run(($l0 + 24) & 0xFFFFFFFF, 1235688);
$l13 = $t41 ^ 1;
$l12 = $l13;
break 4;
} while (false);
F344::run($l10, $l9, $l8);
$l0 = 0;
break 7;
} while (false);
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t43 = __loadI32((($l13) ? $l0 : $t42));
$l13 = (int)(($t43 === 2037149295));
break 2;
} while (false);
$l13 = 0;
} while (false);
do {
do {
do {
$l7 = $l13 & 1;
$t44 = !(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t44) { break 1; }
$l14 = $l13 & 1;
$l13 = ($l0 + ((($l14 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t45 = F66::run($l13, 1235688);
$t46 = $t45 & 1;
if ($t46) { break 1; }
do {
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t47;
$l15 = ((($l4 >> 56) & 255)) & 31;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t48;
$l17 = (int)(($l4 < -6917529027641081856));
$t49 = ((($l17) ? $l15 : $l16) !== 3);
if ($t49) { break 1; }
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t51 = F21::run(($l17) ? $l13 : $t50, 1050904, 3);
$t52 = ($t51 === 0);
if ($t52) { break 2; }
} while (false);
do {
if (($addr = $l3 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t54 = ($t53 < 1);
if ($t54) { break 1; }
F64::run(($l3 + 296) & 0xFFFFFFFF);
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t55;
$l15 = ((($l4 >> 56) & 255)) & 31;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t56;
} while (false);
do {
$l17 = (int)(($l4 < -6917529027641081856));
$l4 = __add64((($l17) ? $l15 : $l16), -3);
$t57 = ((2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t57) { break 1; }
do {
do {
$t58 = ($l4 & 0xFFFFFFFF);
if ($t58 === 0) { break 2; } elseif ($t58 === 1) { break 3; } elseif ($t58 === 2) { break 1; } else { break 2; }
} while (false);
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t60 = F21::run(($l17) ? $l13 : $t59, 1051139, 5);
$t61 = $t60;
if ($t61) { break 2; }
break 4;
} while (false);
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t63 = F21::run(($l17) ? $l13 : $t62, 1055687, 3);
$t64 = ($t63 === 0);
if ($t64) { break 3; }
} while (false);
$l18 = 0;
break 3;
} while (false);
F344::run($l0, $l5, $l11);
$t65 = F991::run(($l3 + 296) & 0xFFFFFFFF, $l1, $l2, 12.0, 0, 1, 0);
$l0 = $t65;
do {
if (($addr = $l3 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t67 = ($t66 < 1);
if ($t67) { break 1; }
F64::run(($l3 + 296) & 0xFFFFFFFF);
$t68 = $l0 & 1;
if ($t68) { break 4; }
break 5;
} while (false);
$t69 = $l0 & 1;
if ($t69) { break 3; }
break 4;
} while (false);
$l18 = 1;
} while (false);
do {
do {
$l15 = ($l14) ? 2 : 1;
$t70 = !(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t70) { break 1; }
do {
$l13 = ($l0 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t71;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = (int)(($l4 < -6917529027641081856));
$t73 = ((($l14) ? (((($l4 >> 56) & 255)) & 31) : $t72) !== 3);
if ($t73) { break 1; }
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t75 = F21::run(($l14) ? $l13 : $t74, 1059343, 3);
$l15 = ($t75) ? $l15 : ($l7 | 2);
} while (false);
$t76 = !(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t76) { break 1; }
__storeI64($l3 + 288, 0);
__storeI64($l3 + 280, 0);
__storeI64($l3 + 272, 0);
$l14 = __mul32((($l15 & 0xFFFFFFFF)), 24);
$l7 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l5 === $l7);
if ($t77) { break 2; }
do {
$t78 = !(($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t78) { break 1; }
F99::run(($l3 + 272) & 0xFFFFFFFF, 32);
} while (false);
$l13 = ($l0 + $l14) & 0xFFFFFFFF;
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t80 = __loadI64((($l13 + 16) & 0xFFFFFFFF));
$l4 = $t80;
$l17 = (int)(($l4 < -6917529027641081856));
$t81 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
F98::run(($l3 + 272) & 0xFFFFFFFF, ($l17) ? $l13 : $t79, ($l17) ? (((($l4 >> 56) & 255)) & 31) : $t81);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l14 = ($l14 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l0, $l5, $l11);
if (($addr = $l3 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t82;
if (($addr = $l3 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t83;
F639::run(($l3 + 8) & 0xFFFFFFFF, (($l7 === 0)) ? 1298688 : $l0, $l7);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t84;
__storeI64($l3 + 240, $l7);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 232, $t85);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l3 + 224, $t86);
do {
if (($addr = $l3 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t88 = ($t87 === 0);
if ($t88) { break 1; }
F85::run($l0);
} while (false);
$t89 = F991::run(($l3 + 224) & 0xFFFFFFFF, $l1, $l2, 12.0, 0, 1, 0);
$l0 = $t89;
$t90 = ($l7 < 1);
if ($t90) { break 2; }
F64::run(($l3 + 224) & 0xFFFFFFFF);
break 2;
} while (false);
F344::run($l0, $l5, $l11);
$l0 = 1;
} while (false);
$t91 = (($l12 & 1) === ($l18 & $l0));
if ($t91) { break 2; }
} while (false);
F344::run($l10, $l9, $l8);
$l0 = 1;
break 3;
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 320) & 0xFFFFFFFF;
return $l0;
}
}
