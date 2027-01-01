<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1112 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l14 = ($__bloodpdfEngineG0 - 13552) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 <= 255);
if ($t1) { break 1; }
F632::run($l0, 0, 0);
break 2;
} while (false);
$l15 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2;
$l17 = $l3;
$t3 = !(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t5;
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 272);
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = !(($l15 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
do {
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = __loadI64((((($t8 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1336) & 0xFFFFFFFF));
$t10 = (((int)(($t9 === 0))) === 0);
if ($t10) { break 1; }
$l18 = 1;
$l19 = $l15;
break 3;
} while (false);
$l20 = ($l14 + 9856) & 0xFFFFFFFF;
$l21 = ($l14 + 9832) & 0xFFFFFFFF;
$l22 = ($l14 + 9800) & 0xFFFFFFFF;
F497::run(($l14 + 10376) & 0xFFFFFFFF, $l1, $l15);
if (($addr = $l14 + 11704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t11;
__storeI64($l14 + 11704, 0);
if (($addr = $l14 + 11712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t12;
__storeI64($l14 + 11712, 0);
if (($addr = $l14 + 11720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t13;
__storeI64($l14 + 11720, 0);
$l26 = ($l4 + 16) & 0xFFFFFFFF;
$l27 = ($l4 + 24) & 0xFFFFFFFF;
$l28 = (($l14 + 10272) & 0xFFFFFFFF) | 2;
$l29 = (($l14 + 10272) & 0xFFFFFFFF) | 1;
$l30 = ($l14 + 10112) & 0xFFFFFFFF;
$l31 = ($l14 + 10248) & 0xFFFFFFFF;
$l32 = ($l14 + 10216) & 0xFFFFFFFF;
$l33 = ($l14 + 10152) & 0xFFFFFFFF;
$l34 = ($l14 + 10089) & 0xFFFFFFFF;
$l35 = ($l14 + 9904) & 0xFFFFFFFF;
$l19 = ((($l14 + 10296) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l16 = $l24;
$l36 = $l23;
$l37 = 0;
$l38 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t14 = ($l16 === 0);
if ($t14) { break 1; }
__copy($__bloodpdfEngineM, ($l14 + 10296) & 0xFFFFFFFF, $l36, 80);
do {
$t15 = ($l25 !== 0);
if ($t15) { break 1; }
F929::run(($l14 + 10296) & 0xFFFFFFFF);
} while (false);
if (($addr = $l14 + 10312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t16;
__storeI64($l14 + 10288, $l39);
if (($addr = $l14 + 10304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t17;
__storeI64($l14 + 10280, $l40);
if (($addr = $l14 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t18;
__storeI64($l14 + 10272, $l41);
__storeI64($l14 + 10296, 0);
__storeI64($l14 + 10304, 0);
__storeI64($l14 + 10312, 0);
$l42 = ($l41 & 0xFFFFFFFF);
$l43 = (int)(($l39 < -6917529027641081856));
$l18 = ($l43) ? (($l14 + 10272) & 0xFFFFFFFF) : $l42;
do {
do {
do {
$l39 = ($l43) ? (((($l39 >> 56) & 255)) & 31) : $l40;
$l40 = (\is_int($v64 = $l39 + -6) ? $v64 : __add64($l39, -6));
$t19 = !((4 ^ \PHP_INT_MIN) < ($l40 ^ \PHP_INT_MIN));
if ($t19) { break 1; }
$t20 = ($l39 !== 3);
if ($t20) { break 2; }
$l44 = $l27;
$t21 = __loadI648U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t22 = __loadI648U($l18);
$t23 = __loadI648U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t24 = (((($t21 << (8 & 63)) | $t22) | ($t23 << (16 & 63))) !== 7368564);
if ($t24) { break 2; }
break 3;
} while (false);
do {
do {
$t25 = ($l40 & 0xFFFFFFFF);
if ($t25 === 0) { break 1; } elseif ($t25 === 1) { break 3; } elseif ($t25 === 2) { break 3; } elseif ($t25 === 3) { break 3; } elseif ($t25 === 4) { break 2; } else { break 1; }
} while (false);
$l44 = $l27;
$t26 = __loadI6432U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t27 = __loadI6432U($l18);
$l40 = ($t26 << (32 & 63)) | $t27;
$t28 = ($l40 === 7885649516067843938);
if ($t28) { break 3; }
$l44 = $l27;
$t29 = ($l40 !== 8388068008381736296);
if ($t29) { break 2; }
break 3;
} while (false);
do {
$t30 = __loadI328U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$l44 = $t30;
$t31 = ($l44 === 97);
if ($t31) { break 1; }
$t32 = ($l44 !== 105);
if ($t32) { break 2; }
$l44 = $l27;
$t33 = F21::run($l18, 1051705, 10);
$t34 = $t33;
if ($t34) { break 2; }
break 3;
} while (false);
$l44 = $l27;
$t35 = F21::run($l18, 1051694, 10);
$t36 = ($t35 === 0);
if ($t36) { break 2; }
} while (false);
$l44 = $l26;
} while (false);
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t37;
__storeI64($l19, 0);
__storeI64($l35, $l40);
if (($addr = $l19 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t38;
__storeI64($l19 + 8, 0);
__storeI64($l35 + 8, $l40);
if (($addr = $l19 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t39;
__storeI64($l19 + 16, 0);
__storeI64($l35 + 16, $l40);
__storeI328($l14 + 10088, 0);
__storeI328($l14 + 10000, 0);
if (($addr = $l1 + 3520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t40;
if (($addr = $l1 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t41;
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l40 = $t42;
if (($addr = $l14 + 10360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t43;
if (($addr = $l14 + 10368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t44;
if (($addr = $l14 + 13184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t45;
if (($addr = $l14 + 10344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t46;
if (($addr = $l14 + 10352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = $t47;
__copy($__bloodpdfEngineM, $l34, ($l14 + 9881) & 0xFFFFFFFF, 47);
__storeI64($l33, 0);
__storeI64($l33 + 8, 0);
__storeI64($l33 + 16, 0);
__storeI64($l32, 0);
__storeI64($l32 + 8, 0);
__storeI64($l31, 0);
__storeI64($l31 + 8, 0);
__storeI64($l31 + 13, 0);
__storeI64($l14 + 10144, $l40);
__storeI64($l14 + 10136, 1);
__storeF64($l14 + 10208, $l51);
__storeF64($l14 + 10200, $l46);
__storeF64($l14 + 10192, $l45);
__storeF64($l14 + 10184, $l50);
__storeF64($l14 + 10176, $l49);
__storeF64($l14 + 10240, $l48);
__storeF64($l14 + 10232, $l47);
do {
$l39 = (\is_int($v64 = $l39 + -3) ? $v64 : __add64($l39, -3));
$t48 = ((3 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t48) { break 1; }
do {
do {
do {
do {
do {
$t49 = ($l39 & 0xFFFFFFFF);
if ($t49 === 0) { break 1; } elseif ($t49 === 1) { break 4; } elseif ($t49 === 2) { break 2; } elseif ($t49 === 3) { break 3; } else { break 1; }
} while (false);
$t50 = __loadI648U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t51 = __loadI648U($l18);
$t52 = __loadI648U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t53 = (((($t50 << (8 & 63)) | $t51) | ($t52 << (16 & 63))) === 7368564);
if ($t53) { break 4; }
break 5;
} while (false);
$t54 = __loadI6432U((($l43) ? $l29 : (($l42 + 1) & 0xFFFFFFFF)));
$t55 = __loadI6432U($l18);
$t56 = ((($t54 << (32 & 63)) | $t55) === 8388068008398383474);
if ($t56) { break 3; }
break 4;
} while (false);
$t57 = __loadI6432U((($l43) ? $l28 : (($l42 + 2) & 0xFFFFFFFF)));
$t58 = __loadI6432U($l18);
$t59 = ((($t57 << (32 & 63)) | $t58) === 7885649516067843938);
if ($t59) { break 2; }
break 3;
} while (false);
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t61 = ($t60 !== 1952867692);
if ($t61) { break 2; }
} while (false);
__storeI64($l14 + 9992, 0);
__storeI64($l14 + 9984, 0);
__storeI64($l14 + 9976, 0);
F2016::run($l1, $l6, $l7, ($l14 + 9976) & 0xFFFFFFFF, 0);
if (($addr = $l14 + 10288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 16, $t62);
if (($addr = $l14 + 10280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21 + 8, $t63);
if (($addr = $l14 + 10272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l21, $t64);
do {
do {
if (($addr = $l14 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t65;
$t66 = ($l39 > 0);
if ($t66) { break 1; }
$t67 = ($l39 !== -5764607523034234880);
if ($t67) { break 2; }
} while (false);
F73::run($l21);
} while (false);
if (($addr = $l14 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 16, $t68);
if (($addr = $l14 + 9984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 8, $t69);
if (($addr = $l14 + 9976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20, $t70);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22, $t71);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 8, $t72);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 16, $t73);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l22 + 24, $t74);
__storeI328($l14 + 9792, 1);
do {
if (($addr = $l14 + 10000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t75 = \ord($__bloodpdfEngineM[$addr]);
$t76 = ($t75 !== 1);
if ($t76) { break 1; }
F2017::run(($l14 + 10000) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, ($l14 + 9792) & 0xFFFFFFFF, 88);
} while (false);
F1002::run(($l14 + 6664) & 0xFFFFFFFF, ($l14 + 10000) & 0xFFFFFFFF);
if (($addr = $l14 + 6664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t77 = \ord($__bloodpdfEngineM[$addr]);
$t78 = ($t77 !== 1);
if ($t78) { break 2; }
if (($addr = $l14 + 10168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t80;
if (($addr = $l14 + 10120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t82 = ($t79 !== ((($l39 < -6917529027641081856)) ? (((($l39 >> 56) & 255)) & 31) : $t81));
if ($t82) { break 2; }
if (($addr = $l14 + 6672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t83;
do {
if (($addr = $l14 + 10000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t84 = \ord($__bloodpdfEngineM[$addr]);
$t85 = ($t84 !== 1);
if ($t85) { break 1; }
F2017::run(($l14 + 10000) & 0xFFFFFFFF);
if (($addr = $l14 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t86;
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 88);
do {
$t87 = ($l39 < 1);
if ($t87) { break 1; }
F64::run($l30);
} while (false);
__storeI64($l30 + 16, 0);
__storeI64($l30 + 8, 0);
__storeI64($l30, 0);
$l43 = 1;
break 3;
} while (false);
$t88 = __loadI64(0 + 1298456);
$l16 = $t88;
$l39 = $l16 & 4294967295;
__storeI64(0 + 1298456, ((($l39 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l39 + 1) ? $v64 : __add64($l39, 1)))) | ($l16 & -4294967296));
F931::run($l23, ($l23) ? ((($l25 === 0)) ? $l24 : 0) : $l24, $l25);
__storeI6432(0 + 1298456, $l16);
if (($addr = $l14 + 11744) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
$l19 = $t89;
$l43 = ($l19) ? (($l14 + 13529) & 0xFFFFFFFF) : (($l14 + 13506) & 0xFFFFFFFF);
if (($addr = $l43 + 7) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l36 = $t90;
if (($addr = $l43 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l52 = $t91;
__copy($__bloodpdfEngineM, ($l14 + 6664) & 0xFFFFFFFF, ($l14 + 10376) & 0xFFFFFFFF, 3128);
$l18 = (int)((((($l19) ? $l38 : $l37) & 255) !== 1));
$t92 = F139::run($l1, ($l14 + 6664) & 0xFFFFFFFF);
$l19 = $t92;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t93;
break 5;
} while (false);
__storeI328($l14 + 10088, 0);
do {
if (($addr = $l14 + 10000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
$t95 = ($t94 !== 1);
if ($t95) { break 1; }
F2017::run(($l14 + 10000) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l14 + 10000) & 0xFFFFFFFF, 0, 88);
do {
if (($addr = $l14 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t96 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t97 = ($t96 < 1);
if ($t97) { break 1; }
F64::run($l30);
} while (false);
__storeI64($l30 + 16, 0);
__storeI64($l30 + 8, 0);
__storeI64($l30, 0);
__storeI64($l14 + 9968, 0);
__storeI64($l14 + 9960, 48);
$l43 = 0;
__storeI32($l14 + 9956, 0);
__storeI32($l14 + 9952, 1092026);
F191::run(($l14 + 10272) & 0xFFFFFFFF, ($l14 + 9952) & 0xFFFFFFFF);
F186::run(($l14 + 9952) & 0xFFFFFFFF, 1054295, 12, 2183022735);
if (($addr = $l14 + 9952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 9956) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 9960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 9968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F489::run($l1, $t98, $t99, $t100, $t101);
$l45 = 0.0;
} while (false);
__storeI328($l14 + 9944, $l43);
__storeI64($l14 + 9936, 0);
__storeF64($l14 + 9928, $l45);
do {
if (($addr = $l14 + 10288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t102;
if (($addr = $l14 + 10280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l43 = (int)(($l39 < -6917529027641081856));
$l39 = __add64((($l43) ? (((($l39 >> 56) & 255)) & 31) : $t103), -3);
$t104 = ((3 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t104) { break 1; }
if (($addr = $l14 + 10272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = ($l43) ? (($l14 + 10272) & 0xFFFFFFFF) : $t105;
do {
do {
do {
$t106 = ($l39 & 0xFFFFFFFF);
if ($t106 === 0) { break 1; } elseif ($t106 === 1) { break 4; } elseif ($t106 === 2) { break 4; } elseif ($t106 === 3) { break 2; } else { break 1; }
} while (false);
$t107 = F21::run($l43, 1054172, 3);
$t108 = $t107;
if ($t108) { break 3; }
$l43 = ($l14 + 13529) & 0xFFFFFFFF;
if (($addr = $l14 + 10088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t109 = \ord($__bloodpdfEngineM[$addr]);
$l38 = $t109;
break 2;
} while (false);
$t110 = F21::run($l43, 1055137, 6);
$t111 = $t110;
if ($t111) { break 2; }
$l43 = ($l14 + 13506) & 0xFFFFFFFF;
if (($addr = $l14 + 10088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t112 = \ord($__bloodpdfEngineM[$addr]);
$l37 = $t112;
} while (false);
if (($addr = $l34 + 15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43 + 15, $t113);
if (($addr = $l34 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43 + 8, $t114);
if (($addr = $l34) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43, $t115);
} while (false);
F1004::run(($l14 + 10376) & 0xFFFFFFFF, ($l14 + 10272) & 0xFFFFFFFF, ($l14 + 9928) & 0xFFFFFFFF);
do {
if (($addr = $l14 + 10288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F64::run(($l14 + 10272) & 0xFFFFFFFF);
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l36 = ($l36 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1091511367, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
$t118 = !(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t118) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t119;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t121 = ($t120 !== 0);
if ($t121) { break 1; }
__storeI64($l14 + 10392, 0);
__storeI64($l14 + 10384, $l16);
__storeI32($l14 + 10380, 0);
__storeI32($l14 + 10376, $l43);
F527::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
if (($addr = $l14 + 10376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t122;
if (($addr = $l14 + 10384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t123;
if (($addr = $l14 + 10392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t124);
__storeI64($l1 + 1424, $l16);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l43);
} while (false);
__storeI32((($l43 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t126 = !(($l19 ^ \PHP_INT_MIN) < ($t125 ^ \PHP_INT_MIN));
if ($t126) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, ($l14 + 3536) & 0xFFFFFFFF, ($t127 + ((($l19 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run(($l14 + 3536) & 0xFFFFFFFF);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t128;
F142::run(($l14 + 3504) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF, $l45);
F143::run(($l14 + 3472) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF);
F507::run(($l14 + 3440) & 0xFFFFFFFF, ($l14 + 3536) & 0xFFFFFFFF, $l45);
if (($addr = $l14 + 4976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3432, $t129);
if (($addr = $l14 + 4968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3424, $t130);
if (($addr = $l14 + 4960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3416, $t131);
if (($addr = $l14 + 4912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3392, $t132);
if (($addr = $l14 + 4920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3400, $t133);
if (($addr = $l14 + 4928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3408, $t134);
if (($addr = $l14 + 4888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3368, $t135);
if (($addr = $l14 + 4896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3376, $t136);
if (($addr = $l14 + 4904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3384, $t137);
if (($addr = $l14 + 4952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3360, $t138);
if (($addr = $l14 + 4944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3352, $t139);
if (($addr = $l14 + 4936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3344, $t140);
if (($addr = $l14 + 3480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l46 = $t141;
if (($addr = $l14 + 3496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l47 = $t142;
if (($addr = $l14 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t143;
if (($addr = $l14 + 3512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l49 = $t144;
if (($addr = $l14 + 3488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l53 = $t145;
if (($addr = $l14 + 3472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $t146;
if (($addr = $l14 + 3504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l55 = $t147;
if (($addr = $l14 + 3520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t148;
if (($addr = $l14 + 3464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = $t149;
if (($addr = $l14 + 5216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t150 = \ord($__bloodpdfEngineM[$addr]);
$l33 = $t150;
if (($addr = $l14 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l58 = $t151;
if (($addr = $l14 + 5168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t152 = \ord($__bloodpdfEngineM[$addr]);
$l35 = $t152;
if (($addr = $l14 + 3440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t153;
if (($addr = $l14 + 5144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t154 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t154;
if (($addr = $l14 + 3456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l51 = $t155;
if (($addr = $l14 + 5192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t156 = \ord($__bloodpdfEngineM[$addr]);
$l31 = $t156;
F873::run(($l14 + 48) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3);
if (($addr = $l14 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t157;
__storeI64($l14 + 3336, $l16);
if (($addr = $l14 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3328, $t158);
if (($addr = $l14 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 3320, $t159);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t161 = !(($l17 ^ \PHP_INT_MIN) < ($t160 ^ \PHP_INT_MIN));
if ($t161) { break 3; }
$l59 = ($l55 + $l56) + $l54;
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t163 = __loadI328U((((($t162 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t164 = F1166::run(($l14 + 3320) & 0xFFFFFFFF, $t163);
$l42 = $t164;
do {
$t165 = ($l16 < 1);
if ($t165) { break 1; }
F64::run(($l14 + 3320) & 0xFFFFFFFF);
} while (false);
$l60 = ($l31) ? $l51 : (0.0);
$l61 = ($l30) ? $l50 : (0.0);
$l62 = $l59 + $l53;
do {
if (($addr = $l14 + 6571) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t166 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t166;
$t167 = ($l44 !== 8);
if ($t167) { break 1; }
$l32 = ($l14 + 4984) & 0xFFFFFFFF;
$l59 = 0.0;
$l16 = 0;
$l22 = 1;
if (($addr = $l14 + 5000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t168 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t168;
$l44 = 1;
$l43 = 1;
break 7;
} while (false);
$l43 = 1;
$l32 = ($l14 + 4984) & 0xFFFFFFFF;
$l59 = 0.0;
$l16 = 0;
if (($addr = $l14 + 5000) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t169 = \ord($__bloodpdfEngineM[$addr]);
$l34 = $t169;
do {
$l44 = (int)(($l44 === 9));
$t170 = ((($l42 | $l44) & 1) === 0);
if ($t170) { break 1; }
$l22 = 1;
break 7;
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l50 = $t171;
F508::run(($l14 + 32) & 0xFFFFFFFF, ($l14 + 5008) & 0xFFFFFFFF, $l50);
$l16 = 0;
$l22 = 0;
if (($addr = $l14 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 !== 0);
if ($t173) { break 5; }
if (($addr = $l14 + 3384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t174 = \ord($__bloodpdfEngineM[$addr]);
$t175 = (($t174 & 255) === 0);
if ($t175) { break 5; }
if (($addr = $l14 + 3360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t176 = \ord($__bloodpdfEngineM[$addr]);
$t177 = (($t176 & 255) === 0);
if ($t177) { break 5; }
$l51 = 0.0;
do {
$t178 = F252::run(($l14 + 3368) & 0xFFFFFFFF, $l50);
$t179 = F252::run(($l14 + 3344) & 0xFFFFFFFF, $l50);
$l59 = (((($l50 - $t178) - $t179) - $l61) - $l60) - $l62;
$t180 = (((int)(($l59 >= (0.0)))) === 0);
if ($t180) { break 1; }
$l51 = $l59;
$t181 = ($l59 != (0.0));
if ($t181) { break 1; }
$l51 = 0.0;
} while (false);
$t182 = F1113::run(($l14 + 3536) & 0xFFFFFFFF, $l51, $l50, $l55, $l56, $l54, $l53);
$l50 = $t182;
F497::run(($l14 + 192) & 0xFFFFFFFF, $l1, $l19);
__storeI328($l14 + 1680, 1);
__storeI64($l14 + 1672, 0);
$l59 = $l62 + $l50;
if (($addr = $l14 + 3229) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t183 = \ord($__bloodpdfEngineM[$addr]);
__storeF64($l14 + 1664, ($t183) ? $l59 : $l50);
$t184 = F139::run($l1, ($l14 + 192) & 0xFFFFFFFF);
$l42 = $t184;
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t185;
$t186 = !(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t186) { break 4; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t187;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t189 = ($t188 !== 0);
if ($t189) { break 1; }
__storeI64($l14 + 10392, 0);
__storeI64($l14 + 10384, $l16);
__storeI32($l14 + 10380, 0);
__storeI32($l14 + 10376, $l43);
F527::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
if (($addr = $l14 + 10376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t190;
if (($addr = $l14 + 10384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t191;
if (($addr = $l14 + 10392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t192);
__storeI64($l1 + 1424, $l16);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l43);
} while (false);
__storeI32((($l43 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
$l16 = 1;
$l22 = 0;
$l44 = 0;
$l43 = 0;
break 6;
} while (false);
F48::run(521653692, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l44 = 0;
} while (false);
$l63 = $l48 + $l49;
$l50 = ($l35) ? $l58 : (0.0);
$l51 = ($l33) ? $l57 : (0.0);
__storeF64($l14 + 184, $l59);
__storeI64($l14 + 176, $l16);
do {
do {
if (($addr = $l14 + 3432) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t193 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t193;
$t194 = $l42;
if ($t194) { break 1; }
$t195 = (($l9 & 1) === 0);
if ($t195) { break 1; }
if (($addr = $l14 + 3408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t196 = \ord($__bloodpdfEngineM[$addr]);
$t197 = $t196 & 255;
if ($t197) { break 1; }
do {
do {
do {
$t198 = (($l8 & 1) === 0);
if ($t198) { break 1; }
$t199 = (((int)(($l12 >= (0.99)))) === 0);
if ($t199) { break 3; }
$l58 = 0.0;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = (($l10 - $t200) - $l51) - $l50;
$t201 = (((int)(($l57 >= (0.0)))) === 0);
if ($t201) { break 5; }
$l58 = $l57;
$t202 = ($l57 == (0.0));
if ($t202) { break 2; }
break 5;
} while (false);
$t203 = (((int)(($l12 <= (0.01)))) === 0);
if ($t203) { break 2; }
$l58 = 0.0;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l57 = ((($l45 + $t204) - $l10) - $l51) - $l50;
$t205 = (((int)(($l57 >= (0.0)))) === 0);
if ($t205) { break 4; }
$l58 = $l57;
$t206 = ($l57 != (0.0));
if ($t206) { break 4; }
} while (false);
$l58 = 0.0;
break 3;
} while (false);
$l58 = ($l45 - $l51) - $l50;
break 2;
} while (false);
$t207 = F252::run(($l14 + 3416) & 0xFFFFFFFF, $l45);
$t208 = F252::run(($l14 + 3392) & 0xFFFFFFFF, $l45);
$l58 = ((($l45 - $t207) - $t208) - $l51) - $l50;
} while (false);
$l57 = $l63 + $l47;
do {
do {
$t209 = $l43;
if ($t209) { break 1; }
$l55 = 0.0;
$l21 = 0;
$l53 = $l59 - $l62;
$t210 = (((int)(($l53 >= (0.0)))) === 0);
if ($t210) { break 2; }
$l55 = 0.0;
$t211 = ($l53 == (0.0));
if ($t211) { break 2; }
$l55 = $l53;
break 2;
} while (false);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t212;
F508::run(($l14 + 16) & 0xFFFFFFFF, ($l14 + 5008) & 0xFFFFFFFF, $l59);
do {
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t213 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t214 = ($t213 === 1);
if ($t214) { break 1; }
$l21 = 1;
$l55 = 0.0;
break 2;
} while (false);
$l21 = 0;
if (($addr = $l14 + 6573) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t215 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t217 = F1188::run($t215, \unpack('e', \pack('q', $t216))[1], $l55, $l56, $l54, $l53);
$t218 = F1113::run(($l14 + 3536) & 0xFFFFFFFF, $t217, $l59, $l55, $l56, $l54, $l53);
$l55 = $t218;
} while (false);
$l53 = $l57 + $l46;
F508::run($l14, $l32, $l45);
do {
do {
do {
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t220 = ($t219 !== 1);
if ($t220) { break 1; }
if (($addr = $l14 + 6573) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t221 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t223 = F509::run($t221, \unpack('e', \pack('q', $t222))[1], $l49, $l48, $l46, $l47);
$l54 = $t223;
break 2;
} while (false);
do {
$t224 = ($l22 === 0);
if ($t224) { break 1; }
$l47 = 0.0;
$l32 = 0;
break 3;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t225 = ($l42 === 0);
if ($t225) { break 1; }
if (($addr = $l14 + 3408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t226 = \ord($__bloodpdfEngineM[$addr]);
$t227 = $t226 & 255;
if ($t227) { break 2; }
} while (false);
if (($addr = $l14 + 6464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l56 = $t228;
$t229 = (($l21 | (((int)(($l56 > (0.001)))) ^ 1)) === 0);
if ($t229) { break 4; }
F942::run(($l14 + 10376) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$l54 = 0.0;
$l55 = 0.0;
do {
$t230 = (((int)(($l51 >= (0.0)))) === 0);
if ($t230) { break 1; }
$l55 = $l51;
$t231 = ($l51 != (0.0));
if ($t231) { break 1; }
$l55 = 0.0;
} while (false);
do {
$t232 = (((int)(($l50 >= (0.0)))) === 0);
if ($t232) { break 1; }
$l54 = $l50;
$t233 = ($l50 != (0.0));
if ($t233) { break 1; }
$l54 = 0.0;
} while (false);
if (($addr = $l14 + 10384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $l55 + $l54;
$l55 = $t234 - $l54;
if (($addr = $l14 + 10376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l54 = $t235 - $l54;
$t236 = ($l54 > $l58);
if ($t236) { break 3; }
$t237 = ($l58 != $l58);
if ($t237) { break 3; }
$t238 = ($l54 == $l58);
if ($t238) { break 2; }
$l54 = $l58;
break 3;
} while (false);
$l54 = 0.0;
$l55 = $l58 - $l53;
$t239 = (((int)(($l55 >= (0.0)))) === 0);
if ($t239) { break 6; }
$l54 = $l55;
$t240 = ($l55 == (0.0));
if ($t240) { break 4; }
break 6;
} while (false);
$l54 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l58))[1]) & (\unpack('q', \pack('e', $l54))[1]))))[1];
} while (false);
do {
$t241 = ($l55 < $l54);
if ($t241) { break 1; }
$t242 = ($l54 != $l54);
if ($t242) { break 1; }
do {
$t243 = ($l55 == $l54);
if ($t243) { break 1; }
$l55 = $l54;
break 2;
} while (false);
$l55 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l54))[1]) | (\unpack('q', \pack('e', $l55))[1]))))[1];
} while (false);
$l54 = $l55 - $l53;
break 4;
} while (false);
if (($addr = $l14 + 6573) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t244 = \ord($__bloodpdfEngineM[$addr]);
$t245 = ($t244 === 0);
if ($t245) { break 2; }
$l54 = 0.0;
$l55 = (($l62 + $l55) * $l56) - $l53;
$t246 = (((int)(($l55 >= (0.0)))) === 0);
if ($t246) { break 3; }
$l54 = $l55;
$t247 = ($l55 != (0.0));
if ($t247) { break 3; }
} while (false);
$l54 = 0.0;
break 2;
} while (false);
$l54 = $l55 * $l56;
} while (false);
$t248 = F510::run(($l14 + 3536) & 0xFFFFFFFF, $l54, $l45, $l49, $l48, $l46, $l47);
$l47 = $l53 + $t248;
$l32 = 1;
} while (false);
$l46 = $l45;
do {
$t249 = ($l42 === 0);
if ($t249) { break 1; }
$l46 = $l45;
$t250 = (($l44 & ((int)((($l34 & 255) === 0)))) === 0);
if ($t250) { break 1; }
$l46 = $l45;
if (($addr = $l14 + 3408) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t251 = \ord($__bloodpdfEngineM[$addr]);
$t252 = (($t251 & 255) === 0);
if ($t252) { break 1; }
$l46 = 0.0;
$t253 = F252::run(($l14 + 3416) & 0xFFFFFFFF, $l45);
$t254 = F252::run(($l14 + 3392) & 0xFFFFFFFF, $l45);
$l48 = ($l45 - $t253) - $t254;
$t255 = (((int)(($l48 >= (0.0)))) === 0);
if ($t255) { break 1; }
$l46 = $l48;
$t256 = ($l48 != (0.0));
if ($t256) { break 1; }
$l46 = 0.0;
} while (false);
if (($addr = $l1 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t257;
$l44 = ($l42 + 14) & 0xFFFFFFFF;
$t258 = ($l44 < $l42);
if ($t258) { break 2; }
__storeI32($l1 + 3612, $l44);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t259 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l48 = $t259;
F512::run(($l14 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, $l46, $l48, $l5, $l32, $l47, ($l14 + 176) & 0xFFFFFFFF);
if (($addr = $l1 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t260 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t260;
$l44 = ($l42 + 4294967282) & 0xFFFFFFFF;
$t261 = ($l44 > $l42);
if ($t261) { break 3; }
__storeI32($l1 + 3612, $l44);
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t262;
$t263 = !(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t263) { break 4; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t264;
do {
if (($addr = $l1 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t265 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t266 = ($t265 !== 0);
if ($t266) { break 1; }
__storeI64($l14 + 10392, 0);
__storeI64($l14 + 10384, $l16);
__storeI32($l14 + 10380, 0);
__storeI32($l14 + 10376, $l42);
F527::run(($l14 + 10376) & 0xFFFFFFFF, $l16, $l16, 1043307385);
if (($addr = $l14 + 10376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t267;
if (($addr = $l14 + 10384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t268;
if (($addr = $l14 + 10392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 1432, $t269);
__storeI64($l1 + 1424, $l16);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l42);
} while (false);
__storeI32((($l42 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l15);
do {
$t270 = $l43;
if ($t270) { break 1; }
__storeI32($l14 + 156, $l19);
} while (false);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t272 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 6628) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t273 = \ord($__bloodpdfEngineM[$addr]);
$t274 = F1115::run(($l14 + 3416) & 0xFFFFFFFF, ($l14 + 3392) & 0xFFFFFFFF, (int)(($l33 === 0)), (int)(($l35 === 0)), $l51, $l50, $t271, $l45, $t272, $l8, $l9, $l10, $l12, $t273);
$l46 = $t274;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 6610) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t277 = \ord($__bloodpdfEngineM[$addr]);
$t278 = F1116::run(($l14 + 3368) & 0xFFFFFFFF, ($l14 + 3344) & 0xFFFFFFFF, (int)(($l30 === 0)), (int)(($l31 === 0)), $l61, $l60, $t275, $l48, $t276, $l9, $l11, $l13, $t277);
$l45 = $t278;
F865::run(($l14 + 3536) & 0xFFFFFFFF);
if (($addr = $l14 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l1, ($l14 + 72) & 0xFFFFFFFF, $l46 - $t279, $l45 - $t280);
do {
$t281 = $l18 | ((int)(($l36 === 4294967295)));
if ($t281) { break 1; }
$t282 = F147::run(($l14 + 72) & 0xFFFFFFFF, ($l1 + 3080) & 0xFFFFFFFF);
$l16 = $t282;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t283;
$t284 = !(($l16 ^ \PHP_INT_MIN) < ($l39 ^ \PHP_INT_MIN));
if ($t284) { break 6; }
$l45 = $l45 - $l52;
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t285;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t287 = ($t286 !== 0);
if ($t287) { break 1; }
__storeI64($l14 + 10392, 0);
__storeI64($l14 + 10384, $l39);
__storeI32($l14 + 10380, 0);
__storeI32($l14 + 10376, $l19);
F148::run(($l14 + 10376) & 0xFFFFFFFF, $l39, $l39, 1043307385);
if (($addr = $l14 + 10376) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t288;
if (($addr = $l14 + 10384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t289;
if (($addr = $l14 + 10392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t290);
__storeI64($l1 + 3088, $l39);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l19);
} while (false);
$l19 = ($l19 + (__mul32((($l16 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
__storeF64((($l19 + 352) & 0xFFFFFFFF), $l45);
__storeI32((($l19 + 344) & 0xFFFFFFFF), $l36);
__storeI328((($l19 + 336) & 0xFFFFFFFF), 1);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l14 + 72) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l14 + 13552) & 0xFFFFFFFF;
return;
} while (false);
F45::run(521653692, 507);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(521653692, 526);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 530);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(521653692, 613);
throw new \RuntimeException('wasm trap: unreachable');
}
}
