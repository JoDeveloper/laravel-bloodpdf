<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1042 {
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
$l71 = 0;
$l72 = 0;
$l73 = 0;
$l74 = 0.0;
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 10816) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__fill($__bloodpdfEngineM, ($l7 + 4512) & 0xFFFFFFFF, 0, 48);
__storeI64($l7 + 4152, 0);
__storeI64($l7 + 4144, 0);
__storeI64($l7 + 4136, 0);
__storeI64($l7 + 4128, 0);
__storeI64($l7 + 3968, 0);
__storeI64($l7 + 3976, 0);
__storeI64($l7 + 3984, 0);
__storeI64($l7 + 3992, 0);
__storeI64($l7 + 3592, 0);
__storeI64($l7 + 3600, 0);
__storeI64($l7 + 3608, 0);
__storeI64($l7 + 3616, 0);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
$l9 = (int)(($l8 < -6917529027641081856));
$l10 = ($l9) ? $l2 : $t0;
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
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $t2;
$l11 = (\is_int($v64 = $l8 + -20) ? $v64 : __add64($l8, -20));
$t3 = !((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
do {
do {
do {
$t4 = ($l8 === 28);
if ($t4) { break 1; }
$t5 = ($l8 === 9);
if ($t5) { break 3; }
$t6 = ($l8 === 14);
if ($t6) { break 2; }
$t7 = ($l8 !== 3);
if ($t7) { break 15; }
$t8 = F21::run($l10, 1055687, 3);
$t9 = $t8;
if ($t9) { break 15; }
$l9 = 0;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t10;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = __add64(((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t11), -5);
$t12 = ((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t12) { break 22; }
do {
do {
do {
$t13 = ($l11 & 0xFFFFFFFF);
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 25; } elseif ($t13 === 2) { break 1; } else { break 2; }
} while (false);
do {
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l8 < -6917529027641081856)) ? $l4 : $t14;
$t15 = F21::run($l4, 1055786, 7);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = F21::run($l4, 1051369, 7);
$t18 = $t17;
if ($t18) { break 25; }
if (($addr = $l0 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t19;
if (($addr = $l0 + 3105) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t20;
if (($addr = $l0 + 3106) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t21;
__copy($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, $l1, 3128);
F135::run(($l7 + 5256) & 0xFFFFFFFF);
F865::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
break 3;
} while (false);
if (($addr = $l0 + 3106) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t22 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t22;
if (($addr = $l0 + 3105) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t23;
if (($addr = $l0 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t24;
F842::run(($l7 + 5256) & 0xFFFFFFFF);
F865::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
break 2;
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = F21::run((($l8 < -6917529027641081856)) ? $l4 : $t25, 1051849, 5);
$t27 = $t26;
if ($t27) { break 23; }
if (($addr = $l0 + 3106) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t28;
if (($addr = $l0 + 3105) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t29;
if (($addr = $l0 + 3104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t30;
F983::run(($l7 + 5256) & 0xFFFFFFFF, $l1);
F865::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l7 + 5256) & 0xFFFFFFFF, 3128);
$l1 = ($l0 + 3106) & 0xFFFFFFFF;
$l12 = ($l0 + 3105) & 0xFFFFFFFF;
$l10 = ($l0 + 3104) & 0xFFFFFFFF;
} while (false);
__storeI328($l12, $l2);
__storeI328($l10, $l4);
__storeI328($l1, $l9);
break 21;
} while (false);
$t31 = F21::run($l10, 1056027, 28);
$t32 = $t31;
if ($t32) { break 14; }
break 19;
} while (false);
$t33 = F21::run($l10, 1058922, 14);
$t34 = $t33;
if ($t34) { break 13; }
$l2 = 0;
break 2;
} while (false);
$t35 = F21::run($l10, 1054240, 9);
$t36 = $t35;
if ($t36) { break 12; }
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t37;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($l8 < -6917529027641081856));
$t39 = ((($l12) ? (((($l8 >> 56) & 255)) & 31) : $t38) === 4);
if ($t39) { break 1; }
$l2 = 1;
break 2;
} while (false);
$l2 = 1;
$l9 = 1;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t41 = __loadI32((($l12) ? $l4 : $t40));
$t42 = ($t41 === 1869903201);
if ($t42) { break 3; }
} while (false);
$l9 = 0;
do {
do {
do {
$t43 = F63::run(1219400, $l4);
$t44 = $t43;
if ($t44 === 0) { break 3; } elseif ($t44 === 1) { break 3; } elseif ($t44 === 2) { break 3; } elseif ($t44 === 3) { break 3; } elseif ($t44 === 4) { break 3; } elseif ($t44 === 5) { break 2; } elseif ($t44 === 6) { break 1; } elseif ($t44 === 7) { break 1; } else { break 21; }
} while (false);
if (($addr = $l1 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$l9 = (int)((((($t45 + 4294967293) & 0xFFFFFFFF) & 255) < 254));
$t46 = $l2;
if ($t46) { break 4; }
break 5;
} while (false);
$t47 = ($l2 === 0);
if ($t47) { break 6; }
$l9 = 0;
break 3;
} while (false);
$t48 = ($l2 === 0);
if ($t48) { break 4; }
$l9 = 1;
break 2;
} while (false);
$t49 = ($l11 & 0xFFFFFFFF);
if ($t49 === 0) { break 8; } elseif ($t49 === 1) { break 9; } else { break 8; }
} while (false);
$t50 = F21::run($l10, 1054240, 9);
$t51 = $t50;
if ($t51) { break 1; }
$l2 = 0;
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t52;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l10) ? (((($l8 >> 56) & 255)) & 31) : $t53), -5);
$t54 = ((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t54) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l10) ? $l4 : $t55;
do {
do {
do {
$t56 = ($l8 & 0xFFFFFFFF);
if ($t56 === 0) { break 2; } elseif ($t56 === 1) { break 4; } elseif ($t56 === 2) { break 1; } else { break 2; }
} while (false);
$t57 = F21::run($l4, 1051369, 7);
$t58 = ($t57 === 0);
if ($t58) { break 2; }
$t59 = F21::run($l4, 1059118, 7);
$l2 = (int)(($t59 === 0));
break 3;
} while (false);
$t60 = F21::run($l4, 1051849, 5);
$t61 = $t60;
if ($t61) { break 2; }
} while (false);
if (($addr = $l1 + 3056) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t62 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t62;
} while (false);
__storeI328($l0 + 3056, $l2 & 1);
} while (false);
$t63 = ($l9 === 0);
if ($t63) { break 2; }
} while (false);
$l4 = 0;
if (($addr = $l0 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t64 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t64;
$t65 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t65 === 0) { break 4; } elseif ($t65 === 1) { break 2; } else { break 3; }
} while (false);
if (($addr = $l0 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t66 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t66;
$t67 = (((57 >> ($l4 & 31)) & 1) === 0);
if ($t67) { break 3; }
$l4 = ((__shru64(2203351777281, ((($l4 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
break 3;
} while (false);
$l4 = 3;
break 2;
} while (false);
$l4 = $l2;
} while (false);
__storeI328($l0 + 3055, $l4);
break 9;
} while (false);
$t68 = F21::run($l10, 1056035, 20);
$t69 = ($t68 === 0);
if ($t69) { break 7; }
break 2;
} while (false);
$t70 = F21::run($l10, 1051879, 21);
$t71 = $t70;
if ($t71) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t72;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t73), -4);
$t74 = ((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t74) { break 2; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l2) ? $l4 : $t75;
do {
do {
do {
do {
do {
do {
$t76 = ($l8 & 0xFFFFFFFF);
if ($t76 === 0) { break 1; } elseif ($t76 === 1) { break 4; } elseif ($t76 === 2) { break 8; } elseif ($t76 === 3) { break 2; } else { break 1; }
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t78 = ($t77 === 1869903201);
if ($t78) { break 2; }
break 7;
} while (false);
$t79 = F21::run($l4, 1055786, 7);
$t80 = $t79;
if ($t80) { break 3; }
} while (false);
__storeI328($l0 + 2304, 0);
__storeI64($l0 + 2296, 0);
__storeI64($l0 + 2288, 0);
break 10;
} while (false);
$t81 = F21::run($l4, 1051849, 5);
$t82 = ($t81 === 0);
if ($t82) { break 2; }
break 4;
} while (false);
$t83 = F21::run($l4, 1051369, 7);
$t84 = $t83;
if ($t84) { break 3; }
} while (false);
if (($addr = $l1 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2304, $t85);
if (($addr = $l1 + 2296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2296, $t86);
if (($addr = $l1 + 2288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2288, $t87);
break 7;
} while (false);
do {
$t88 = F341::run($l4, 1235688);
$l13 = $t88;
$l9 = $l13 & 1;
$t89 = ($l9 === 0);
if ($t89) { break 1; }
do {
$t90 = F341::run($l4, 1220024);
$t91 = (($t90 & 1) === 0);
if ($t91) { break 1; }
do {
$t92 = ($l8 !== 6);
if ($t92) { break 1; }
$t93 = F21::run($l10, 1051721, 6);
$t94 = $t93;
if ($t94) { break 1; }
$t95 = F66::run($l4, 1220024);
$t96 = (($t95 & 1) === 0);
if ($t96) { break 1; }
$t97 = F887::run($l4, 1244328);
$t98 = $t97 & 1;
if ($t98) { break 3; }
} while (false);
do {
if (($addr = $l0 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t100 = ($t99 < 1);
if ($t100) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089583);
break 2;
} while (false);
$t101 = F341::run($l4, 1235160);
$t102 = (($t101 & 1) === 0);
if ($t102) { break 1; }
F891::run(($l7 + 5216) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 5216) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t103 = \ord($__bloodpdfEngineM[$addr]);
$t104 = $t103;
if ($t104) { break 1; }
F888::run(($l7 + 5192) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 5192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t105 = \ord($__bloodpdfEngineM[$addr]);
$t106 = $t105;
if ($t106) { break 1; }
do {
if (($addr = $l0 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t108 = ($t107 < 1);
if ($t108) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 7);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089595);
} while (false);
$t109 = F1043::run($l2);
$l12 = $t109;
do {
do {
$t110 = $l9;
if ($t110) { break 1; }
if (($addr = $l0 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t112 = ($t111 !== 0);
if ($t112) { break 1; }
$t113 = __loadI64((($l1 + 1336) & 0xFFFFFFFF));
$t114 = ($t113 === 0);
if ($t114) { break 2; }
} while (false);
if (($addr = $l1 + 1328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t115;
if (($addr = $l1 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t116;
$l14 = ($l0 + 1328) & 0xFFFFFFFF;
do {
do {
do {
$t117 = F1044::run(1218840, $l12);
$t118 = (($t117 & 1) === 0);
if ($t118) { break 1; }
F928::run($l14, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t119;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = __add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t120), -5);
$t121 = ((2 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t121) { break 3; }
do {
do {
$t122 = ($l16 & 0xFFFFFFFF);
if ($t122 === 0) { break 2; } elseif ($t122 === 1) { break 5; } elseif ($t122 === 2) { break 1; } else { break 2; }
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = (($l15 < -6917529027641081856)) ? $l4 : $t123;
$t124 = F21::run($l17, 1051369, 7);
$t125 = $t124;
if ($t125) { break 3; }
$l9 = (($l11 === 0)) ? 1298688 : $l9;
$l18 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t126 = ($l11 === 0);
if ($t126) { break 6; }
do {
$t127 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$l15 = $t127;
$t128 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l15 < -6917529027641081856));
$t129 = ((($l17) ? (((($l15 >> 56) & 255)) & 31) : $t128) !== $l8);
if ($t129) { break 1; }
do {
$t130 = ($l8 === 0);
if ($t130) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t132 = F21::run(($l17) ? $l9 : $t131, $l10, $l18);
$t133 = $t132;
if ($t133) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, $l9, 80);
F929::run(($l7 + 5256) & 0xFFFFFFFF);
$t134 = F74::run($l14, 80, 3197809227);
__copy($__bloodpdfEngineM, $t134, ($l7 + 5256) & 0xFFFFFFFF, 80);
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t136 = F21::run((($l15 < -6917529027641081856)) ? $l4 : $t135, 1051849, 5);
$t137 = ($t136 === 0);
if ($t137) { break 4; }
break 3;
} while (false);
$l9 = 1054153;
$l11 = 10;
$l15 = 13;
$l17 = 1055115;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t138 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t138 === 0) { break 2; } elseif ($t138 === 1) { break 7; } elseif ($t138 === 2) { break 3; } elseif ($t138 === 3) { break 4; } elseif ($t138 === 4) { break 8; } elseif ($t138 === 5) { break 5; } elseif ($t138 === 6) { break 6; } else { break 1; }
} while (false);
$t139 = ($l12 === 19);
if ($t139) { break 8; }
$t140 = ($l12 !== 24);
if ($t140) { break 11; }
F933::run($l14, 1240936, $l3, $l6);
break 11;
} while (false);
do {
$t141 = (($l5 & 1) === 0);
if ($t141) { break 1; }
$l9 = 1051636;
$l11 = 12;
$l15 = 11;
$l17 = 1051806;
break 6;
} while (false);
$l9 = 1051806;
$l11 = 11;
$l15 = 12;
$l17 = 1051636;
break 5;
} while (false);
do {
$t142 = (($l5 & 1) === 0);
if ($t142) { break 1; }
$l9 = 1051649;
$l11 = 13;
$l15 = 12;
$l17 = 1051818;
break 5;
} while (false);
$l9 = 1051818;
$l11 = 12;
$l15 = 13;
$l17 = 1051649;
break 4;
} while (false);
$l9 = 1054164;
$l11 = 11;
$l15 = 14;
$l17 = 1055129;
break 3;
} while (false);
do {
$t143 = (($l5 & 1) === 0);
if ($t143) { break 1; }
$l9 = 1051657;
$l11 = 5;
$l15 = 4;
$l17 = 1051826;
break 3;
} while (false);
$l9 = 1051826;
$l11 = 4;
$l15 = 5;
$l17 = 1051657;
break 2;
} while (false);
$l9 = 1054172;
$l11 = 3;
$l15 = 6;
$l17 = 1055137;
} while (false);
__storeI64($l7 + 9240, 0);
__storeI64($l7 + 9232, $l11);
__storeI32($l7 + 9228, 0);
__storeI32($l7 + 9224, $l9);
__storeI64($l7 + 10296, 0);
__storeI64($l7 + 10288, $l15);
__storeI32($l7 + 10284, 0);
__storeI32($l7 + 10280, $l17);
F928::run($l14, ($l7 + 9224) & 0xFFFFFFFF);
F928::run($l14, ($l7 + 10280) & 0xFFFFFFFF);
F704::run(($l7 + 8824) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t144;
if (($addr = $l7 + 8824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t145;
do {
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t146;
$t147 = __ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : __add64($l11, -3))), -2);
if ($t147) { break 1; }
do {
do {
do {
$t148 = ((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t148) { break 1; }
do {
do {
$t149 = ($l11 & 0xFFFFFFFF);
if ($t149 === 0) { break 1; } elseif ($t149 === 1) { break 3; } elseif ($t149 === 2) { break 2; } else { break 1; }
} while (false);
F48::run(1670654724, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t150 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$l16 = $t150;
__storeI64($l7 + 8400, $l16);
$t151 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
__storeI64($l7 + 8392, $t151);
$t152 = __loadI64((($l9 + 24) & 0xFFFFFFFF));
__storeI64($l7 + 8384, $t152);
$t153 = ($l16 > 0);
if ($t153) { break 2; }
$t154 = ($l16 === -5764607523034234880);
if ($t154) { break 2; }
break 3;
} while (false);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t155;
__storeI64($l7 + 8400, $l16);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t156);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t157);
$t158 = ($l16 > 0);
if ($t158) { break 1; }
$t159 = ($l16 !== -5764607523034234880);
if ($t159) { break 2; }
} while (false);
F73::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5272, $t160);
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5264, $t161);
if (($addr = $l7 + 8384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5256, $t162);
F932::run($l14, ($l7 + 9224) & 0xFFFFFFFF, $l9, $l6);
F932::run($l14, ($l7 + 10280) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, $l6);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t164 = ($t163 < 1);
if ($t164) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
F344::run($l9, $l11, $l15);
break 5;
} while (false);
F933::run($l14, 1244976, $l3, $l6);
break 4;
} while (false);
F933::run($l14, 1241032, $l3, $l6);
break 3;
} while (false);
$t165 = F21::run($l17, 1055786, 7);
$t166 = ($t165 === 0);
if ($t166) { break 2; }
} while (false);
F932::run($l14, $l2, $l3, $l6);
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t168;
$l9 = (int)(($l11 < -6917529027641081856));
$l14 = ($l9) ? $l4 : $t167;
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $t169;
$t170 = ($l11 !== 7);
if ($t170) { break 1; }
$t171 = F21::run($l14, 1051369, 7);
$t172 = ($t171 === 0);
if ($t172) { break 3; }
$t173 = F21::run($l14, 1055786, 7);
$t174 = $t173;
if ($t174) { break 5; }
$t175 = ($l12 !== 85);
if ($t175) { break 2; }
break 5;
} while (false);
$t176 = ($l11 !== 5);
if ($t176) { break 4; }
$t177 = F21::run($l14, 1051849, 5);
$t178 = $t177;
if ($t178) { break 4; }
do {
$l15 = (\is_int($v64 = $l8 + -9) ? $v64 : __add64($l8, -9));
$t179 = ((12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t179) { break 1; }
do {
do {
do {
do {
do {
do {
$t180 = ($l15 & 0xFFFFFFFF);
if ($t180 === 0) { break 2; } elseif ($t180 === 1) { break 7; } elseif ($t180 === 2) { break 5; } elseif ($t180 === 3) { break 4; } elseif ($t180 === 4) { break 7; } elseif ($t180 === 5) { break 3; } elseif ($t180 === 6) { break 6; } elseif ($t180 === 7) { break 7; } elseif ($t180 === 8) { break 7; } elseif ($t180 === 9) { break 7; } elseif ($t180 === 10) { break 7; } elseif ($t180 === 11) { break 7; } elseif ($t180 === 12) { break 1; } else { break 2; }
} while (false);
$t181 = F21::run($l10, 1051879, 21);
$t182 = ($t181 === 0);
if ($t182) { break 8; }
break 6;
} while (false);
$t183 = F21::run($l10, 1054240, 9);
$t184 = ($t183 === 0);
if ($t184) { break 7; }
break 5;
} while (false);
$t185 = F21::run($l10, 1058922, 14);
$t186 = ($t185 === 0);
if ($t186) { break 6; }
break 4;
} while (false);
$t187 = F21::run($l10, 1058947, 12);
$t188 = ($t187 === 0);
if ($t188) { break 5; }
break 3;
} while (false);
$t189 = F21::run($l10, 1050397, 11);
$t190 = ($t189 === 0);
if ($t190) { break 4; }
break 2;
} while (false);
$t191 = F21::run($l10, 1058313, 15);
$t192 = ($t191 === 0);
if ($t192) { break 3; }
} while (false);
$t193 = F1043::run($l2);
$t194 = F1044::run(1225632, $t193);
$l9 = $t194;
$t195 = ($l12 !== 85);
if ($t195) { break 3; }
$t196 = $l9 & 1;
if ($t196) { break 3; }
$t197 = F21::run($l14, 1051849, 5);
$t198 = $t197;
if ($t198) { break 4; }
} while (false);
$l9 = 0;
break 2;
} while (false);
$l9 = 1;
} while (false);
$t199 = F1045::run($l2);
$l17 = $t199;
$t200 = (($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < __s32(0));
if ($t200) { break 1; }
do {
$t201 = (($l9 & 1) === 0);
if ($t201) { break 1; }
F1046::run($l0, $l1, $l17);
break 3;
} while (false);
F842::run(($l7 + 5256) & 0xFFFFFFFF);
F1046::run($l0, ($l7 + 5256) & 0xFFFFFFFF, $l17);
F865::run(($l7 + 5256) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = 1;
do {
$t202 = F66::run($l2, 1241056);
$t203 = (($t202 & 1) === 0);
if ($t203) { break 1; }
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t205 = F1047::run(($l0 + 2696) & 0xFFFFFFFF, ($l0 + 2712) & 0xFFFFFFFF, ($l0 + 2728) & 0xFFFFFFFF, ($l0 + 2744) & 0xFFFFFFFF, $l2, $l3, $t204, $l6, $l5);
$t206 = $t205 & 1;
if ($t206) { break 11; }
} while (false);
do {
do {
$t207 = ($l8 !== 11);
if ($t207) { break 1; }
$t208 = F21::run($l10, 1058223, 11);
$t209 = $t208;
if ($t209) { break 1; }
$t210 = F66::run($l3, 1240648);
$t211 = (($t210 & 1) === 0);
if ($t211) { break 2; }
$t212 = F341::run($l3, 1219376);
$t213 = $t212 & 1;
if ($t213) { break 2; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t214;
__storeI64($l7 + 3168, $l8);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3160, $t215);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3152, $t216);
do {
do {
$t217 = ($l8 > 0);
if ($t217) { break 1; }
$t218 = ($l8 !== -5764607523034234880);
if ($t218) { break 2; }
} while (false);
F73::run(($l7 + 3152) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 1304) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t220 = ($t219 < 1);
if ($t220) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 3168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t221);
if (($addr = $l7 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t222);
if (($addr = $l7 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t223);
break 3;
} while (false);
do {
$t224 = (($l13 & 1) === 0);
if ($t224) { break 1; }
$t225 = F341::run($l4, 1219064);
$l2 = $t225;
$t226 = ((($l12 + 4294967283) & 0xFFFFFFFF) > 4294967291);
if ($t226) { break 1; }
$t227 = (($l2 & 1) === 0);
if ($t227) { break 1; }
do {
if (($addr = $l0 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t229 = ($t228 < 1);
if ($t229) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 8);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089568);
} while (false);
do {
do {
do {
$t230 = ($l8 === 23);
if ($t230) { break 1; }
$t231 = ($l8 !== 15);
if ($t231) { break 2; }
$t232 = F21::run($l10, 1054203, 15);
$t233 = $t232;
if ($t233) { break 2; }
break 3;
} while (false);
$t234 = F21::run($l10, 1054195, 23);
$t235 = ($t234 === 0);
if ($t235) { break 2; }
} while (false);
do {
$t236 = (($l13 & ((int)(($l12 !== 150)))) === 0);
if ($t236) { break 1; }
$t237 = F341::run($l4, 1220240);
$t238 = (($t237 & 1) === 0);
if ($t238) { break 1; }
F1048::run(($l7 + 5136) & 0xFFFFFFFF, $l4, 1220240);
do {
if (($addr = $l7 + 5136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t239 = \ord($__bloodpdfEngineM[$addr]);
$t240 = $t239;
if ($t240) { break 1; }
do {
if (($addr = $l0 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t242 = ($t241 < 1);
if ($t242) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089546);
break 2;
} while (false);
if (($addr = $l7 + 5160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5184, $t243);
if (($addr = $l7 + 5152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t244 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5176, $t244);
if (($addr = $l7 + 5144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5168, $t245);
__storeI328($l7 + 3411, 1);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 3412, $t246);
F1049::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 5168) & 0xFFFFFFFF, ($l7 + 3411) & 0xFFFFFFFF, 0, 1);
do {
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t247 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t247;
$t248 = ($l2 !== 1);
if ($t248) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, ($l7 + 5264) & 0xFFFFFFFF, 40);
F1050::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 5184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t250 = ($t249 < 1);
if ($t250) { break 1; }
F64::run(($l7 + 5168) & 0xFFFFFFFF);
} while (false);
$t251 = ($l2 === 1);
if ($t251) { break 1; }
do {
if (($addr = $l0 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t253 = ($t252 < 1);
if ($t253) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089546);
} while (false);
$l9 = 0;
$t254 = (($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < __s32(0));
if ($t254) { break 12; }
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
$t255 = $l12;
if ($t255 === 0) { break 101; } elseif ($t255 === 1) { break 1; } elseif ($t255 === 2) { break 100; } elseif ($t255 === 3) { break 99; } elseif ($t255 === 4) { break 2; } elseif ($t255 === 5) { break 2; } elseif ($t255 === 6) { break 3; } elseif ($t255 === 7) { break 4; } elseif ($t255 === 8) { break 98; } elseif ($t255 === 9) { break 5; } elseif ($t255 === 10) { break 5; } elseif ($t255 === 11) { break 5; } elseif ($t255 === 12) { break 5; } elseif ($t255 === 13) { break 6; } elseif ($t255 === 14) { break 97; } elseif ($t255 === 15) { break 6; } elseif ($t255 === 16) { break 6; } elseif ($t255 === 17) { break 6; } elseif ($t255 === 18) { break 6; } elseif ($t255 === 19) { break 7; } elseif ($t255 === 20) { break 5; } elseif ($t255 === 21) { break 5; } elseif ($t255 === 22) { break 5; } elseif ($t255 === 23) { break 5; } elseif ($t255 === 24) { break 7; } elseif ($t255 === 25) { break 5; } elseif ($t255 === 26) { break 5; } elseif ($t255 === 27) { break 5; } elseif ($t255 === 28) { break 5; } elseif ($t255 === 29) { break 96; } elseif ($t255 === 30) { break 8; } elseif ($t255 === 31) { break 8; } elseif ($t255 === 32) { break 8; } elseif ($t255 === 33) { break 8; } elseif ($t255 === 34) { break 95; } elseif ($t255 === 35) { break 9; } elseif ($t255 === 36) { break 260; } elseif ($t255 === 37) { break 260; } elseif ($t255 === 38) { break 260; } elseif ($t255 === 39) { break 9; } elseif ($t255 === 40) { break 94; } elseif ($t255 === 41) { break 257; } elseif ($t255 === 42) { break 93; } elseif ($t255 === 43) { break 256; } elseif ($t255 === 44) { break 92; } elseif ($t255 === 45) { break 91; } elseif ($t255 === 46) { break 90; } elseif ($t255 === 47) { break 89; } elseif ($t255 === 48) { break 88; } elseif ($t255 === 49) { break 87; } elseif ($t255 === 50) { break 253; } elseif ($t255 === 51) { break 253; } elseif ($t255 === 52) { break 86; } elseif ($t255 === 53) { break 243; } elseif ($t255 === 54) { break 85; } elseif ($t255 === 55) { break 241; } elseif ($t255 === 56) { break 84; } elseif ($t255 === 57) { break 83; } elseif ($t255 === 58) { break 82; } elseif ($t255 === 59) { break 238; } elseif ($t255 === 60) { break 81; } elseif ($t255 === 61) { break 80; } elseif ($t255 === 62) { break 79; } elseif ($t255 === 63) { break 78; } elseif ($t255 === 64) { break 77; } elseif ($t255 === 65) { break 232; } elseif ($t255 === 66) { break 232; } elseif ($t255 === 67) { break 76; } elseif ($t255 === 68) { break 75; } elseif ($t255 === 69) { break 74; } elseif ($t255 === 70) { break 73; } elseif ($t255 === 71) { break 223; } elseif ($t255 === 72) { break 223; } elseif ($t255 === 73) { break 72; } elseif ($t255 === 74) { break 71; } elseif ($t255 === 75) { break 69; } elseif ($t255 === 76) { break 68; } elseif ($t255 === 77) { break 67; } elseif ($t255 === 78) { break 66; } elseif ($t255 === 79) { break 65; } elseif ($t255 === 80) { break 64; } elseif ($t255 === 81) { break 63; } elseif ($t255 === 82) { break 208; } elseif ($t255 === 83) { break 208; } elseif ($t255 === 84) { break 6; } elseif ($t255 === 85) { break 62; } elseif ($t255 === 86) { break 61; } elseif ($t255 === 87) { break 207; } elseif ($t255 === 88) { break 207; } elseif ($t255 === 89) { break 206; } elseif ($t255 === 90) { break 206; } elseif ($t255 === 91) { break 206; } elseif ($t255 === 92) { break 206; } elseif ($t255 === 93) { break 205; } elseif ($t255 === 94) { break 205; } elseif ($t255 === 95) { break 204; } elseif ($t255 === 96) { break 204; } elseif ($t255 === 97) { break 60; } elseif ($t255 === 98) { break 59; } elseif ($t255 === 99) { break 58; } elseif ($t255 === 100) { break 57; } elseif ($t255 === 101) { break 56; } elseif ($t255 === 102) { break 55; } elseif ($t255 === 103) { break 54; } elseif ($t255 === 104) { break 203; } elseif ($t255 === 105) { break 203; } elseif ($t255 === 106) { break 53; } elseif ($t255 === 107) { break 202; } elseif ($t255 === 108) { break 202; } elseif ($t255 === 109) { break 201; } elseif ($t255 === 110) { break 201; } elseif ($t255 === 111) { break 52; } elseif ($t255 === 112) { break 51; } elseif ($t255 === 113) { break 188; } elseif ($t255 === 114) { break 187; } elseif ($t255 === 115) { break 186; } elseif ($t255 === 116) { break 185; } elseif ($t255 === 117) { break 50; } elseif ($t255 === 118) { break 184; } elseif ($t255 === 119) { break 49; } elseif ($t255 === 120) { break 48; } elseif ($t255 === 121) { break 47; } elseif ($t255 === 122) { break 46; } elseif ($t255 === 123) { break 179; } elseif ($t255 === 124) { break 5; } elseif ($t255 === 125) { break 178; } elseif ($t255 === 126) { break 188; } elseif ($t255 === 127) { break 187; } elseif ($t255 === 128) { break 186; } elseif ($t255 === 129) { break 185; } elseif ($t255 === 130) { break 177; } elseif ($t255 === 131) { break 45; } elseif ($t255 === 132) { break 176; } elseif ($t255 === 133) { break 176; } elseif ($t255 === 134) { break 44; } elseif ($t255 === 135) { break 43; } elseif ($t255 === 136) { break 42; } elseif ($t255 === 137) { break 168; } elseif ($t255 === 138) { break 168; } elseif ($t255 === 139) { break 168; } elseif ($t255 === 140) { break 168; } elseif ($t255 === 141) { break 168; } elseif ($t255 === 142) { break 168; } elseif ($t255 === 143) { break 167; } elseif ($t255 === 144) { break 167; } elseif ($t255 === 145) { break 41; } elseif ($t255 === 146) { break 166; } elseif ($t255 === 147) { break 166; } elseif ($t255 === 148) { break 166; } elseif ($t255 === 149) { break 166; } elseif ($t255 === 150) { break 7; } elseif ($t255 === 151) { break 166; } elseif ($t255 === 152) { break 166; } elseif ($t255 === 153) { break 40; } elseif ($t255 === 154) { break 39; } elseif ($t255 === 155) { break 38; } elseif ($t255 === 156) { break 37; } elseif ($t255 === 157) { break 36; } elseif ($t255 === 158) { break 35; } elseif ($t255 === 159) { break 34; } elseif ($t255 === 160) { break 33; } elseif ($t255 === 161) { break 32; } elseif ($t255 === 162) { break 176; } elseif ($t255 === 163) { break 149; } elseif ($t255 === 164) { break 31; } elseif ($t255 === 165) { break 30; } elseif ($t255 === 166) { break 29; } elseif ($t255 === 167) { break 28; } elseif ($t255 === 168) { break 141; } elseif ($t255 === 169) { break 141; } elseif ($t255 === 170) { break 27; } elseif ($t255 === 171) { break 138; } elseif ($t255 === 172) { break 137; } elseif ($t255 === 173) { break 26; } elseif ($t255 === 174) { break 25; } elseif ($t255 === 175) { break 24; } elseif ($t255 === 176) { break 23; } elseif ($t255 === 177) { break 22; } elseif ($t255 === 178) { break 21; } elseif ($t255 === 179) { break 20; } elseif ($t255 === 180) { break 132; } elseif ($t255 === 181) { break 19; } elseif ($t255 === 182) { break 18; } elseif ($t255 === 183) { break 17; } elseif ($t255 === 184) { break 124; } elseif ($t255 === 185) { break 16; } elseif ($t255 === 186) { break 15; } elseif ($t255 === 187) { break 14; } elseif ($t255 === 188) { break 114; } elseif ($t255 === 189) { break 114; } elseif ($t255 === 190) { break 113; } elseif ($t255 === 191) { break 13; } elseif ($t255 === 192) { break 12; } elseif ($t255 === 193) { break 109; } elseif ($t255 === 194) { break 109; } elseif ($t255 === 195) { break 108; } elseif ($t255 === 196) { break 107; } elseif ($t255 === 197) { break 107; } elseif ($t255 === 198) { break 107; } elseif ($t255 === 199) { break 106; } elseif ($t255 === 200) { break 106; } elseif ($t255 === 201) { break 11; } elseif ($t255 === 202) { break 320; } elseif ($t255 === 203) { break 10; } else { break 320; }
} while (false);
$t256 = F66::run($l4, 1219040);
$t257 = $t256 & 1;
if ($t257) { break 301; }
break 302;
} while (false);
$t258 = F1051::run($l4);
$l4 = $t258 & 255;
$t259 = ($l4 === 5);
if ($t259) { break 318; }
$t260 = ($l12 !== 4);
if ($t260) { break 296; }
__storeI328($l0 + 3039, $l4);
if (($addr = $l0 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t261 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3038, ($l4) ? $l4 : $t261);
break 309;
} while (false);
$l9 = 0;
$t262 = F63::run(1219448, $l4);
$l4 = $t262;
$t263 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t263) { break 317; }
do {
$t264 = ($l4 < 3);
if ($t264) { break 1; }
if (($addr = $l1 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t265 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t265;
} while (false);
__storeI328($l0 + 3041, $l4);
break 308;
} while (false);
$t266 = ($l11 === 4);
if ($t266) { break 292; }
break 293;
} while (false);
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t267 = \ord($__bloodpdfEngineM[$addr]);
$t268 = ($t267 !== 1);
if ($t268) { break 315; }
if (($addr = $l7 + 5280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5080, $t269);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5072, $t270);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5064, $t271);
$t272 = ($l12 + 4294967287) & 0xFFFFFFFF;
if ($t272 === 0) { break 289; } elseif ($t272 === 1) { break 288; } elseif ($t272 === 2) { break 287; } elseif ($t272 === 3) { break 286; } elseif ($t272 === 4) { break 277; } elseif ($t272 === 5) { break 277; } elseif ($t272 === 6) { break 277; } elseif ($t272 === 7) { break 277; } elseif ($t272 === 8) { break 277; } elseif ($t272 === 9) { break 277; } elseif ($t272 === 10) { break 277; } elseif ($t272 === 11) { break 285; } elseif ($t272 === 12) { break 284; } elseif ($t272 === 13) { break 283; } elseif ($t272 === 14) { break 282; } elseif ($t272 === 15) { break 277; } elseif ($t272 === 16) { break 281; } elseif ($t272 === 17) { break 280; } elseif ($t272 === 18) { break 279; } elseif ($t272 === 19) { break 278; } else { break 277; }
} while (false);
F1052::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, (int)(($l12 === 84)));
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t273 = \ord($__bloodpdfEngineM[$addr]);
$t274 = ($t273 !== 1);
if ($t274) { break 314; }
if (($addr = $l7 + 5280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5056, $t275);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5048, $t276);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5040, $t277);
$t278 = ($l12 + 4294967283) & 0xFFFFFFFF;
if ($t278 === 0) { break 275; } elseif ($t278 === 1) { break 270; } elseif ($t278 === 2) { break 274; } elseif ($t278 === 3) { break 273; } elseif ($t278 === 4) { break 272; } elseif ($t278 === 5) { break 271; } else { break 270; }
} while (false);
F1053::run(($l7 + 4832) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 4832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t279 = \ord($__bloodpdfEngineM[$addr]);
$t280 = ($t279 !== 1);
if ($t280) { break 313; }
$l9 = ($l7 + 4912) & 0xFFFFFFFF;
$l2 = ($l7 + 4888) & 0xFFFFFFFF;
$l4 = ((($l7 + 4832) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = ($l7 + 4840) & 0xFFFFFFFF;
$t281 = ($l12 === 19);
if ($t281) { break 260; }
$t282 = ($l12 !== 24);
if ($t282) { break 259; }
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1704, $t283);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1696, $t284);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1688, $t285);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1712, $t286);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1720, $t287);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1728, $t288);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1736, $t289);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1744, $t290);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1752, $t291);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1776, $t292);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1768, $t293);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1760, $t294);
break 304;
} while (false);
F704::run(($l7 + 8384) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t295;
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t296;
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t297;
$t298 = !__ltu64(-3, ((\is_int($v64 = $l11 + -3) ? $v64 : __add64($l11, -3))));
if ($t298) { break 257; }
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t299 = \ord($__bloodpdfEngineM[$addr]);
$t300 = ($t299 !== 1);
if ($t300) { break 257; }
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t301;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t302 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t302;
do {
do {
do {
do {
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t303 = \ord($__bloodpdfEngineM[$addr]);
$t304 = ($t303 + 4294967295) & 0xFFFFFFFF;
if ($t304 === 0) { break 1; } elseif ($t304 === 1) { break 2; } elseif ($t304 === 2) { break 3; } else { break 261; }
} while (false);
$l2 = 0;
$t305 = (((int)(($l20 < (0.0)))) === 0);
if ($t305) { break 3; }
break 260;
} while (false);
$l20 = 0.0;
$t306 = ($l19 < (0.0));
if ($t306) { break 259; }
} while (false);
$t307 = F1054::run($l19);
$l2 = $t307;
} while (false);
$l10 = ($l12 + 4294967266) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t308 = ($l11 !== 2);
if ($t308) { break 1; }
F891::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
F344::run($l4, 2, $l8);
$l9 = 0;
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t309 = \ord($__bloodpdfEngineM[$addr]);
$t310 = ($t309 !== 1);
if ($t310) { break 321; }
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t311;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t312;
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t313 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t313;
$t314 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ($t314 === 0) { break 2; } elseif ($t314 === 1) { break 3; } elseif ($t314 === 2) { break 4; } else { break 321; }
} while (false);
F344::run($l4, 1, $l8);
$t315 = $l10 & 255;
if ($t315 === 0) { break 5; } elseif ($t315 === 1) { break 6; } elseif ($t315 === 2) { break 7; } else { break 8; }
} while (false);
$t316 = ($l19 < (0.0));
if ($t316) { break 319; }
$l22 = (($l4 === 2)) ? (0.0) : (__f32($l19));
$l4 = 0;
break 3;
} while (false);
$t317 = ($l21 < (0.0));
if ($t317) { break 318; }
} while (false);
$l22 = (($l4 === 2)) ? (0.0) : (__f32($l19));
$t318 = F1054::run($l21);
$l4 = $t318;
} while (false);
do {
do {
do {
do {
$t319 = $l10 & 255;
if ($t319 === 0) { break 1; } elseif ($t319 === 1) { break 2; } elseif ($t319 === 2) { break 3; } else { break 4; }
} while (false);
__storeI3216($l0 + 816, $l4);
__storeI3216($l0 + 808, $l2);
__storeF32($l0 + 792, $l22);
break 263;
} while (false);
__storeI3216($l0 + 818, $l4);
__storeI3216($l0 + 810, $l2);
__storeF32($l0 + 796, $l22);
break 261;
} while (false);
__storeI3216($l0 + 820, $l4);
__storeI3216($l0 + 812, $l2);
__storeF32($l0 + 800, $l22);
break 259;
} while (false);
__storeI3216($l0 + 822, $l4);
__storeI3216($l0 + 814, $l2);
__storeF32($l0 + 804, $l22);
break 257;
} while (false);
__storeI3216($l0 + 816, 0);
__storeI3216($l0 + 808, $l2);
__storeI32($l0 + 792, 3212836864);
break 259;
} while (false);
__storeI3216($l0 + 818, 0);
__storeI3216($l0 + 810, $l2);
__storeI32($l0 + 796, 3212836864);
break 257;
} while (false);
__storeI3216($l0 + 820, 0);
__storeI3216($l0 + 812, $l2);
__storeI32($l0 + 800, 3212836864);
break 255;
} while (false);
__storeI3216($l0 + 822, 0);
__storeI3216($l0 + 814, $l2);
__storeI32($l0 + 804, 3212836864);
break 253;
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
if (($addr = $l0 + 2528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t320;
__storeI64($l0 + 2528, 0);
if (($addr = $l0 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t321 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t321;
__storeI64($l0 + 2536, 0);
if (($addr = $l0 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t322 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t322;
__storeI64($l0 + 2544, 0);
$l26 = ($l0 + 1080) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 10280) & 0xFFFFFFFF, $l26, 56);
$l27 = ($l0 + 1232) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 10224) & 0xFFFFFFFF, $l27, 48);
$l28 = ($l0 + 600) & 0xFFFFFFFF;
$t323 = __loadI328U((($l0 + 3034) & 0xFFFFFFFF));
$l4 = $t323;
if (($addr = $l0 + 3032) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l2 = $t324;
if (($addr = $l0 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t325 = \ord($__bloodpdfEngineM[$addr]);
$l29 = $t325;
if (($addr = $l0 + 3110) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t326 = \ord($__bloodpdfEngineM[$addr]);
$l30 = $t326;
do {
if (($addr = $l0 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t327 = \ord($__bloodpdfEngineM[$addr]);
$t328 = ($t327 !== 1);
if ($t328) { break 1; }
F136::run($l28);
} while (false);
__storeI328($l0 + 600, 0);
$l31 = ($l0 + 176) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t329 = \ord($__bloodpdfEngineM[$addr]);
$t330 = ($t329 !== 1);
if ($t330) { break 1; }
F137::run($l31);
} while (false);
__storeI328($l0 + 176, 0);
$l32 = ($l0 + 1016) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t331 = \ord($__bloodpdfEngineM[$addr]);
$t332 = ($t331 !== 1);
if ($t332) { break 1; }
F498::run($l32);
} while (false);
__storeI328($l0 + 1016, 0);
$l33 = ($l0 + 2504) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t334 = ($t333 < 1);
if ($t334) { break 1; }
F64::run($l33);
} while (false);
$l4 = ($l4 << (16 & 31)) & 0xFFFFFFFF;
__storeI64($l0 + 2508, 0);
__storeI32($l0 + 2504, 1097352);
__storeI64($l0 + 2516, 0);
__storeI32($l0 + 2524, 0);
do {
$l34 = (int)(($l12 !== 39));
$t335 = $l34;
if ($t335) { break 1; }
__storeI32($l0 + 3024, 0);
__storeI328($l7 + 8400, 0);
__storeI64($l7 + 8392, 0);
__storeI64($l7 + 8384, 0);
__storeI64($l7 + 8408, 0);
__storeI64($l7 + 8416, 0);
__storeI328($l7 + 8424, 0);
__copy($__bloodpdfEngineM, $l26, ($l7 + 8384) & 0xFFFFFFFF, 48);
__storeI328($l0 + 1128, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
__storeI64($l0 + 1256, 0);
__storeI328($l0 + 1248, 2);
__storeI64($l0 + 1264, 0);
__storeI3216($l0 + 3033, 0);
__storeI328($l0 + 3032, 0);
__storeI328($l0 + 1272, 2);
__storeI3216($l0 + 3109, 256);
} while (false);
$l35 = ($l0 + 2528) & 0xFFFFFFFF;
$l36 = $l2 | $l4;
F688::run(($l7 + 10000) & 0xFFFFFFFF, $l3, 44);
$l37 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$l38 = ((($l7 + 8984) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = ((($l7 + 9064) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l40 = ($l7 + 5640) & 0xFFFFFFFF;
$l41 = ($l7 + 5584) & 0xFFFFFFFF;
$l42 = ((($l7 + 9224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l43 = ((($l7 + 10168) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l44 = ((($l7 + 8824) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l45 = ($l7 + 5668) & 0xFFFFFFFF;
$l46 = ($l7 + 5664) & 0xFFFFFFFF;
$l47 = ($l7 + 5497) & 0xFFFFFFFF;
$l48 = ($l7 + 5496) & 0xFFFFFFFF;
$l13 = ($l7 + 8831) & 0xFFFFFFFF;
$l49 = ($l7 + 5417) & 0xFFFFFFFF;
$l50 = ((($l7 + 5256) & 0xFFFFFFFF) + 160) & 0xFFFFFFFF;
$l51 = (($l7 + 5256) & 0xFFFFFFFF) | 1;
$l5 = (($l7 + 10112) & 0xFFFFFFFF) | 4;
$l52 = ($l7 + 5616) & 0xFFFFFFFF;
$l53 = ($l7 + 5560) & 0xFFFFFFFF;
if (($addr = $l7 + 10016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t336;
if (($addr = $l7 + 10008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t337;
if (($addr = $l7 + 10000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l56 = $t338;
$l57 = (int)(($l12 === 39));
$l58 = ($l0 + 3034) & 0xFFFFFFFF;
$l14 = ($l7 + 5690) & 0xFFFFFFFF;
$l59 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t339 = ($l59 === $l55);
if ($t339) { break 1; }
$l3 = 0;
__storeI328($l53 + 16, 0);
__storeI64($l53 + 8, 0);
__storeI64($l53, 0);
__storeI64($l41, 0);
__storeI64($l41 + 8, 0);
__storeI328($l41 + 16, 0);
__storeI64($l52, 0);
__storeI64($l52 + 8, 0);
__storeI64($l40, 0);
__storeI64($l40 + 8, 0);
__storeI328($l7 + 5632, 2);
__storeI328($l7 + 5608, 0);
__storeI328($l7 + 5656, 2);
__storeI328($l7 + 5416, 0);
__storeI328($l7 + 5496, 0);
__storeI328($l7 + 5256, 0);
__storeI32($l7 + 5664, 1097352);
__storeI64($l45 + 15, 0);
__storeI64($l45 + 8, 0);
__storeI64($l45, 0);
$l60 = 1;
__storeI3216($l7 + 5691, 1);
$l4 = ($l56 + (__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l61 = 0;
$l12 = 0;
do {
$t340 = $l57;
if ($t340) { break 1; }
do {
do {
$l8 = __remu64($l59, $l37);
$t341 = ($l8 !== 0);
if ($t341) { break 1; }
__copy($__bloodpdfEngineM, $l53, ($l7 + 10280) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l52, ($l7 + 10224) & 0xFFFFFFFF, 48);
$l12 = $l36;
$l60 = $l30;
$l61 = $l29;
break 2;
} while (false);
$l2 = ($l23 + (__mul32((($l8 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l53, ($l2 + 4294967160) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l52, ($l2 + 4294967216) & 0xFFFFFFFF, 48);
$l9 = ($l2 + 4294967288) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t343 = __loadI328U((($l9 + 2) & 0xFFFFFFFF));
$l12 = $t342 | (($t343 << (16 & 31)) & 0xFFFFFFFF);
$t344 = __loadI328U((($l2 + 4294967292) & 0xFFFFFFFF));
$l61 = $t344;
$t345 = __loadI328U((($l2 + 4294967291) & 0xFFFFFFFF));
$l60 = $t345;
} while (false);
__storeI3216($l7 + 5688, $l12);
__storeI328($l14, $l12 >> (16 & 31));
__storeI328($l7 + 5692, $l61);
__storeI328($l7 + 5691, $l60);
} while (false);
$l62 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
F688::run(($l7 + 9944) & 0xFFFFFFFF, $l4, 47);
$l63 = 0;
if (($addr = $l7 + 9960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l64 = $t346;
if (($addr = $l7 + 9952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t347;
if (($addr = $l7 + 9944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l66 = $t348;
$l16 = 0;
$l11 = 0;
$l17 = 0;
$l67 = 0;
$l68 = 0;
$l1 = 0;
$l69 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t349 = ($l63 === $l65);
if ($t349) { break 3; }
__storeI64($l5, 0);
__storeI64($l5 + 8, 0);
__storeI32($l5 + 16, 0);
__storeI32($l7 + 10112, 1097352);
F704::run(($l7 + 9888) & 0xFFFFFFFF, ($l66 + (__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l70 = (\is_int($v64 = $l63 + 1) ? $v64 : __add64($l63, 1));
if (($addr = $l7 + 9904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t350;
if (($addr = $l7 + 9896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t351;
$l8 = $l72;
if (($addr = $l7 + 9888) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t352;
$l4 = $l18;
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
$t353 = ($l8 === 0);
if ($t353) { break 1; }
F670::run(($l7 + 224) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t354;
__storeI64($l7 + 10072, $l15);
if (($addr = $l7 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10064, $t355);
if (($addr = $l7 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10056, $t356);
do {
$t357 = F66::run(($l7 + 10056) & 0xFFFFFFFF, 1239856);
$t358 = (($t357 & 1) === 0);
if ($t358) { break 1; }
do {
$t359 = ($l15 < 1);
if ($t359) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
F708::run(($l7 + 200) & 0xFFFFFFFF, $l4, 0);
$l2 = (int)(($l11 < 1));
if (($addr = $l7 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t360;
if (($addr = $l7 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t361;
if (($addr = $l7 + 204) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t362;
if (($addr = $l7 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t363;
do {
$t364 = $l2;
if ($t364) { break 1; }
F64::run($l46);
} while (false);
__storeI64($l7 + 5680, $l11);
__storeI64($l7 + 5672, $l16);
__storeI32($l7 + 5668, $l9);
__storeI32($l7 + 5664, $l10);
break 9;
} while (false);
do {
$t365 = F1055::run(($l7 + 10056) & 0xFFFFFFFF);
$l2 = $t365 & 255;
$t366 = ($l2 === 4);
if ($t366) { break 1; }
do {
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t368 = ($t367 < 1);
if ($t368) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$l9 = $l1 & 255;
$l1 = 2;
do {
do {
$t369 = $l9;
if ($t369 === 0) { break 1; } elseif ($t369 === 1) { break 2; } else { break 11; }
} while (false);
$t370 = F1056::run($l2, $l2);
$l12 = ($t370 & 0xFFFFFFFF);
__storeI328($l14, $l12 >> (16 & 31));
__storeI3216($l7 + 5688, $l12);
$l1 = 1;
$l3 = $l2;
break 10;
} while (false);
$t371 = F1056::run($l3, $l2);
$l12 = ($t371 & 0xFFFFFFFF);
__storeI328($l14, $l12 >> (16 & 31));
__storeI3216($l7 + 5688, $l12);
break 9;
} while (false);
$t372 = F1057::run(($l7 + 10056) & 0xFFFFFFFF);
$l15 = $t372;
$t373 = (($l15 & 255) === 1);
if ($t373) { break 7; }
do {
do {
$t374 = F66::run(($l7 + 10056) & 0xFFFFFFFF, 1236016);
$t375 = $t374 & 1;
if ($t375) { break 1; }
$t376 = F66::run(($l7 + 10056) & 0xFFFFFFFF, 1236064);
$t377 = (($t376 & 1) === 0);
if ($t377) { break 2; }
} while (false);
do {
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t379 = ($t378 < 1);
if ($t379) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1058::run(($l7 + 9224) & 0xFFFFFFFF, $l4, $t380, $l6);
if (($addr = $l7 + 9224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t381 = \ord($__bloodpdfEngineM[$addr]);
$t382 = ($t381 === 0);
if ($t382) { break 9; }
__copy($__bloodpdfEngineM, $l13, $l42, 56);
do {
$t383 = (($l17 & 255) !== 1);
if ($t383) { break 1; }
F498::run($l48);
} while (false);
$l17 = 1;
__storeI328($l7 + 5496, 1);
__copy($__bloodpdfEngineM, $l47, ($l7 + 8824) & 0xFFFFFFFF, 63);
break 9;
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t384;
F1059::run(($l7 + 9064) & 0xFFFFFFFF, $l4, $l2, $l6);
do {
if (($addr = $l7 + 9064) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t385 = \ord($__bloodpdfEngineM[$addr]);
$t386 = ($t385 === 0);
if ($t386) { break 1; }
do {
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t388 = ($t387 < 1);
if ($t388) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l13, $l39, 152);
$t389 = (($l68 & 255) === 1);
if ($t389) { break 6; }
break 7;
} while (false);
F1060::run(($l7 + 8984) & 0xFFFFFFFF, $l4, $l2, $l6);
do {
if (($addr = $l7 + 8984) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t390 = \ord($__bloodpdfEngineM[$addr]);
$t391 = ($t390 === 0);
if ($t391) { break 1; }
do {
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t393 = ($t392 < 1);
if ($t393) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l13, $l38, 72);
$t394 = (($l67 & 255) === 1);
if ($t394) { break 4; }
break 5;
} while (false);
do {
do {
do {
do {
do {
do {
$t395 = $l34;
if ($t395) { break 1; }
do {
$t396 = F1061::run(($l7 + 10056) & 0xFFFFFFFF);
$l9 = $t396 & 255;
$t397 = ($l9 === 3);
if ($t397) { break 1; }
do {
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t399 = ($t398 < 1);
if ($t399) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
do {
$l2 = $l69 & 255;
$t400 = $l2;
if ($t400) { break 1; }
__storeI328($l7 + 5691, $l9);
$l60 = $l9;
} while (false);
__storeI328($l7 + 5692, $l9);
$l69 = ($l2 + 1) & 0xFFFFFFFF;
$t401 = (($l69 & 255) !== $l69);
if ($t401) { break 9; }
$l61 = $l9;
break 15;
} while (false);
do {
if (($addr = $l0 + 3119) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t402 = \ord($__bloodpdfEngineM[$addr]);
$t403 = F1062::run($l4, $l2, $t402);
$l15 = $t403;
$t404 = (($l15 & 255) !== 1);
if ($t404) { break 1; }
$l2 = (((($l15 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t406 = ($t405 < 1);
if ($t406) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
__storeI32($l0 + 3024, $l2);
break 15;
} while (false);
$l2 = 1;
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t407;
if (($addr = $l7 + 10064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l15 < -6917529027641081856));
$l73 = __add64((($l9) ? (((($l15 >> 56) & 255)) & 31) : $t408), -4);
$t409 = ((2 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN));
if ($t409) { break 5; }
if (($addr = $l7 + 10056) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l9) ? (($l7 + 10056) & 0xFFFFFFFF) : $t410;
$t411 = ($l73 & 0xFFFFFFFF);
if ($t411 === 0) { break 2; } elseif ($t411 === 1) { break 4; } elseif ($t411 === 2) { break 3; } else { break 2; }
} while (false);
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t413 = ($t412 < 1);
if ($t413) { break 13; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 13;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t415 = ($t414 !== 1701736302);
if ($t415) { break 3; }
$t416 = ($l15 < 1);
if ($t416) { break 12; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 12;
} while (false);
$t417 = F21::run($l9, 1055645, 6);
$t418 = $t417;
if ($t418) { break 2; }
$t419 = ($l15 < 1);
if ($t419) { break 11; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 11;
} while (false);
$t420 = F21::run($l9, 1059495, 5);
$t421 = ($t420 === 0);
if ($t421) { break 2; }
$t422 = F21::run($l9, 1055801, 5);
$l2 = (int)(($t422 !== 0));
} while (false);
do {
$t423 = ($l15 < 1);
if ($t423) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t424 = ($l2 === 0);
if ($t424) { break 9; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t426 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l15 = $t426;
$l2 = (int)(($l15 < -6917529027641081856));
$t427 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
F92::run(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t425, ($l2) ? (((($l15 >> 56) & 255)) & 31) : $t427, 3932425071);
F186::run(($l7 + 10112) & 0xFFFFFFFF, 1093912, 1, 3932425071);
break 9;
} while (false);
$t428 = ($l15 < 1);
if ($t428) { break 8; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 8;
} while (false);
F344::run($l18, $l72, $l71);
do {
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t429;
if (($addr = $l7 + 10120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t431 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t430) === 0);
if ($t431) { break 1; }
$t432 = (((int)(($l63 === 0))) === 0);
if ($t432) { break 2; }
F1063::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF, $l6, 0.0);
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t434 = ($t433 < 1);
if ($t434) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
if (($addr = $l44) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43, $t435);
if (($addr = $l44 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43 + 8, $t436);
if (($addr = $l44 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l43 + 16, $t437);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10184, $t438);
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10176, $t439);
if (($addr = $l7 + 8824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10168, $t440);
__copy($__bloodpdfEngineM, $l52, ($l7 + 10168) & 0xFFFFFFFF, 48);
$l63 = $l70;
continue 11;
} while (false);
$l63 = $l70;
$t441 = ($l8 < 1);
if ($t441) { continue 10; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
$l63 = $l70;
continue 10;
} while (false);
F1064::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t443 = ($t442 < 1);
if ($t443) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l53, ($l7 + 8824) & 0xFFFFFFFF, 56);
$l63 = $l70;
continue 9;
} while (false);
F45::run(1966212535, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F136::run($l50);
} while (false);
$l67 = 1;
__storeI328($l7 + 5416, 1);
__copy($__bloodpdfEngineM, $l49, ($l7 + 8824) & 0xFFFFFFFF, 79);
break 4;
} while (false);
F137::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$l68 = 1;
__storeI328($l7 + 5256, 1);
__copy($__bloodpdfEngineM, $l51, ($l7 + 8824) & 0xFFFFFFFF, 159);
break 2;
} while (false);
$l12 = (($l15 & 0xFFFFFFFF)) >> (8 & 31);
do {
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t445 = ($t444 < 1);
if ($t445) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
__storeI328($l14, $l12 >> (16 & 31));
__storeI3216($l7 + 5688, $l12);
$l1 = 2;
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F344::run($l56, $l55, $l54);
F138::run($l23, $l24, $l25);
break 304;
} while (false);
F344::run($l66, $l65, $l64);
$l4 = ((((int)((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) | ((int)((($l67 & 255) !== 0)))) | ((int)((($l68 & 255) !== 0)))) | ((int)((($l17 & 255) !== 0)));
do {
do {
do {
$t446 = ($l59 === 0);
if ($t446) { break 1; }
$t447 = ($l4 === 0);
if ($t447) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 440);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$t448 = F74::run($l35, 440, 3932425071);
__copy($__bloodpdfEngineM, $t448, ($l7 + 8384) & 0xFFFFFFFF, 440);
$l59 = $l62;
continue 4;
} while (false);
$t449 = $l57 | $l4;
if ($t449) { break 2; }
F1065::run(($l7 + 5256) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 3;
} while (false);
F1065::run(($l7 + 5256) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 2;
} while (false);
if (($addr = $l46) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t450;
__storeI64($l46, 0);
if (($addr = $l46 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t451;
__storeI64($l46 + 8, 0);
if (($addr = $l46 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t452;
__storeI64($l46 + 16, 0);
__storeI64($l7 + 9848, $l15);
__storeI64($l7 + 9840, $l11);
__storeI64($l7 + 9832, $l8);
do {
if (($addr = $l0 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t454 = ($t453 < 1);
if ($t454) { break 1; }
F64::run($l33);
} while (false);
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t455);
if (($addr = $l7 + 9840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t456 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t456);
if (($addr = $l7 + 9832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t457);
__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, $l50, 80);
__fill($__bloodpdfEngineM, $l50, 0, 80);
do {
if (($addr = $l28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t458 = \ord($__bloodpdfEngineM[$addr]);
$t459 = ($t458 !== 1);
if ($t459) { break 1; }
F136::run($l28);
} while (false);
__copy($__bloodpdfEngineM, $l28, ($l7 + 8824) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 160);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 160);
do {
if (($addr = $l31) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t460 = \ord($__bloodpdfEngineM[$addr]);
$t461 = ($t460 !== 1);
if ($t461) { break 1; }
F137::run($l31);
} while (false);
__copy($__bloodpdfEngineM, $l31, ($l7 + 8824) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l7 + 8824) & 0xFFFFFFFF, $l48, 64);
__fill($__bloodpdfEngineM, $l48, 0, 64);
do {
if (($addr = $l32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t462 = \ord($__bloodpdfEngineM[$addr]);
$t463 = ($t462 !== 1);
if ($t463) { break 1; }
F498::run($l32);
} while (false);
__copy($__bloodpdfEngineM, $l32, ($l7 + 8824) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, $l27, $l52, 48);
__copy($__bloodpdfEngineM, $l26, $l53, 56);
__storeI328($l58, $l12 >> (16 & 31));
__storeI3216($l0 + 3032, $l12);
__storeI328($l0 + 3110, $l60);
__storeI328($l0 + 3109, $l61);
$l59 = $l62;
continue 1;
}
} while (false);
$t464 = ($l11 !== 4);
if ($t464) { break 92; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t466 = ($t465 === 1869903201);
if ($t466) { break 93; }
break 310;
} while (false);
$l8 = (\is_int($v64 = $l11 + -11) ? $v64 : __add64($l11, -11));
$t467 = ((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t467) { break 309; }
$t468 = ($l8 & 0xFFFFFFFF);
if ($t468 === 0) { break 94; } elseif ($t468 === 1) { break 309; } elseif ($t468 === 2) { break 93; } else { break 94; }
} while (false);
do {
$t469 = ($l11 !== 6);
if ($t469) { break 1; }
$t470 = F21::run($l14, 1055763, 6);
$t471 = $t470;
if ($t471) { break 1; }
if (($addr = $l0 + 2672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F997::run($t472, $t473, $t474);
__storeI64($l0 + 2688, 0);
__storeI64($l0 + 2680, 0);
__storeI64($l0 + 2672, 0);
break 308;
} while (false);
__storeI64($l7 + 8400, 0);
__storeI64($l7 + 8392, 0);
__storeI64($l7 + 8384, 0);
F688::run(($l7 + 9224) & 0xFFFFFFFF, $l3, 44);
$l9 = ($l7 + 5264) & 0xFFFFFFFF;
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t475 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t475;
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t476;
$l8 = $l71;
if (($addr = $l7 + 9224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t477 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t477;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t478 = ($l8 === 0);
if ($t478) { break 1; }
F704::run(($l7 + 10280) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t479 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t479;
if (($addr = $l7 + 10280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t480;
do {
if (($addr = $l7 + 10288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t481;
$t482 = (((int)(($l15 === 0))) === 0);
if ($t482) { break 1; }
F344::run($l2, 0, $l11);
break 7;
} while (false);
F709::run(($l7 + 5256) & 0xFFFFFFFF, $l2);
do {
do {
do {
do {
do {
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t483 = \ord($__bloodpdfEngineM[$addr]);
$t484 = ($t483 === 0);
if ($t484) { break 1; }
do {
if (($addr = $l7 + 5280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t485;
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t487 = (((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t486) !== 4);
if ($t487) { break 1; }
$t488 = ($l15 === 1);
if ($t488) { break 6; }
F670::run(($l7 + 2968) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 2968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t489;
if (($addr = $l7 + 2972) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t490;
if (($addr = $l7 + 2976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t491;
if (($addr = $l7 + 2984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t492;
F344::run($l2, $l15, $l11);
__storeI64($l7 + 8840, $l16);
__storeI64($l7 + 8832, $l63);
__storeI32($l7 + 8828, $l12);
__storeI32($l7 + 8824, $l10);
$l2 = (int)(($l16 < -6917529027641081856));
$l11 = __add64((($l2) ? (((($l16 >> 56) & 255)) & 31) : $l63), -2);
$t493 = ((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t493) { break 5; }
$l2 = ($l2) ? (($l7 + 8824) & 0xFFFFFFFF) : $l10;
$t494 = ($l11 & 0xFFFFFFFF);
if ($t494 === 0) { break 4; } elseif ($t494 === 1) { break 3; } else { break 4; }
} while (false);
$t495 = ($l16 < 1);
if ($t495) { break 1; }
F64::run($l9);
} while (false);
F344::run($l2, $l15, $l11);
break 10;
} while (false);
$t496 = F21::run($l2, 1057032, 3);
$t497 = $t496;
if ($t497) { break 2; }
$l10 = 0;
$t498 = ($l16 < 1);
if ($t498) { break 8; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 8;
} while (false);
if (($addr = $l2) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t500 = ($t499 === 28271);
if ($t500) { break 6; }
} while (false);
$t501 = F1027::run(($l7 + 8824) & 0xFFFFFFFF);
$l11 = $t501;
$l2 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t503 = ($t502 >= 1);
if ($t503) { break 3; }
break 4;
} while (false);
F344::run($l2, 1, $l11);
$l10 = 1;
break 5;
} while (false);
F344::run($l1, $l71, $l70);
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t504;
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t505;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t506 = ($l8 === 0);
if ($t506) { break 1; }
$t507 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l11 = $t507;
$t508 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$t509 = ((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t508) !== 4);
if ($t509) { break 3; }
do {
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t510 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l2) ? $l4 : $t510;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t511 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t512 = ($t511 !== 1836412532);
if ($t512) { break 1; }
$t513 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
__storeI328($l0 + 3103, (int)(($t513 !== 0)));
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t515 = ($t514 !== 1667330662);
if ($t515) { break 2; }
$t516 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
$t517 = ($t516 === 0);
if ($t517) { break 2; }
__storeI328($l0 + 3103, 2);
break 3;
} while (false);
if (($addr = $l0 + 2672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t518 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t519 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F997::run($t518, $t519, $t520);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t521 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2688, $t521);
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t522 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2680, $t522);
if (($addr = $l7 + 8384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2672, $t523);
break 316;
} while (false);
do {
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t524 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t525 = ($t524 === 1634167148);
if ($t525) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t526 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t527 = ($t526 !== 1885564275);
if ($t527) { break 2; }
$t528 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
__storeI328($l0 + 3101, (int)(($t528 !== 0)));
break 2;
} while (false);
$t529 = __loadI32((($l4 + 24) & 0xFFFFFFFF));
__storeI328($l0 + 3102, (int)(($t529 === 0)));
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$l10 = ((($l11 & 255) === 0)) ? 1 : $l2;
break 2;
} while (false);
$l10 = 1;
$t530 = ($l16 < 1);
if ($t530) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t531 = F68::run(($l7 + 8384) & 0xFFFFFFFF, 32, 2145620787);
$l2 = $t531;
__storeI32($l2 + 24, $l10);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t532 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t532);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t533);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t534 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t534);
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = (\is_int($v64 = $l11 + -3) ? $v64 : __add64($l11, -3));
$t535 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t535) { break 307; }
$t536 = ($l8 & 0xFFFFFFFF);
if ($t536 === 0) { break 97; } elseif ($t536 === 1) { break 98; } else { break 97; }
} while (false);
$t537 = ($l11 === 6);
if ($t537) { break 104; }
$t538 = ($l11 === 12);
if ($t538) { break 103; }
break 105;
} while (false);
$t539 = F63::run(1219904, $l4);
$t540 = $t539;
if ($t540 === 0) { break 107; } elseif ($t540 === 1) { break 106; } else { break 305; }
} while (false);
F1066::run(($l7 + 3592) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 3608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t541 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t541;
if (($addr = $l7 + 3600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t542;
if (($addr = $l7 + 3592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t543;
if (($addr = $l7 + 3616) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t544 = \ord($__bloodpdfEngineM[$addr]);
$t545 = ($t544 === 0);
if ($t545) { break 107; }
if (($addr = $l7 + 3596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t546 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t546;
if (($addr = $l0 + 2600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t547 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t548 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F876::run($t547, $t548, $t549);
__storeI64($l0 + 2616, $l15);
__storeI64($l0 + 2608, $l8);
__storeI32($l0 + 2604, $l2);
__storeI32($l0 + 2600, $l4);
break 303;
} while (false);
$t550 = F63::run(1219136, $l4);
$t551 = $t550;
if ($t551 === 0) { break 110; } elseif ($t551 === 1) { break 109; } elseif ($t551 === 2) { break 108; } else { break 303; }
} while (false);
$t552 = F63::run(1219616, $l4);
$t553 = $t552;
if ($t553 === 0) { break 112; } elseif ($t553 === 1) { break 111; } elseif ($t553 === 2) { break 110; } else { break 302; }
} while (false);
F704::run(($l7 + 3624) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 3632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t554 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t554;
$t555 = (((int)(($l11 === 0))) === 0);
if ($t555) { break 112; }
if (($addr = $l7 + 3624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t556 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t556, 0, $t557);
break 301;
} while (false);
$t558 = F1067::run($l4);
$l4 = $t558 & 255;
$t559 = ($l4 === 16);
if ($t559) { break 300; }
__storeI328($l0 + 3044, $l4);
break 299;
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t560 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1068::run(($l7 + 3696) & 0xFFFFFFFF, $l3, $t560, $l6);
if (($addr = $l7 + 3696) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t561 = \ord($__bloodpdfEngineM[$addr]);
$t562 = ($t561 === 0);
if ($t562) { break 299; }
$l4 = ($l0 + 1928) & 0xFFFFFFFF;
$l2 = ($l7 + 3704) & 0xFFFFFFFF;
if (($addr = $l0 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t563 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t564 = (((int)(($t563 === 0))) === 0);
if ($t564) { break 112; }
break 113;
} while (false);
F704::run(($l7 + 3728) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 3728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t565 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t565;
if (($addr = $l7 + 3736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t566 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t566;
$t567 = !__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : __add64($l11, -3))), -2);
if ($t567) { break 113; }
if (($addr = $l7 + 3744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l1, $l11, $t568);
break 298;
} while (false);
F65::run(($l7 + 2824) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t569;
__storeI64($l7 + 5272, $l15);
if (($addr = $l7 + 2832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t570 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5264, $t570);
if (($addr = $l7 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t571 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5256, $t571);
F670::run(($l7 + 2800) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
if (($addr = $l7 + 2816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t572;
if (($addr = $l7 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t573 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t573;
if (($addr = $l7 + 2804) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t574 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t574;
if (($addr = $l7 + 2800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t575 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t575;
do {
$t576 = ($l15 < 1);
if ($t576) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 8388, $l2);
__storeI32($l7 + 8384, $l4);
__storeI64($l7 + 8400, $l8);
__storeI64($l7 + 8392, $l11);
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t577 = ((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4);
if ($t577) { break 1; }
$t578 = __loadI32((($l2) ? (($l7 + 8384) & 0xFFFFFFFF) : $l4));
$t579 = ($t578 !== 1701736302);
if ($t579) { break 1; }
$l4 = 0;
do {
$t580 = ($l8 >= 1);
if ($t580) { break 1; }
break 3;
} while (false);
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 2;
} while (false);
F704::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
do {
$t581 = ($l8 < 1);
if ($t581) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t582 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t582;
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t583;
$t584 = __ltu64(((\is_int($v64 = $l8 + -4) ? $v64 : __add64($l8, -4))), -3);
if ($t584) { break 114; }
F1069::run(($l7 + 2784) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t586 = ($t585 !== 1);
if ($t586) { break 114; }
if (($addr = $l7 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t587;
$l11 = $l15;
do {
$t588 = !((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t588) { break 1; }
F1069::run(($l7 + 2768) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 2768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t590 = ($t589 !== 1);
if ($t590) { break 115; }
if (($addr = $l7 + 2776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t591 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t591;
$t592 = ($l8 !== 3);
if ($t592) { break 1; }
F1069::run(($l7 + 2752) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
if (($addr = $l7 + 2752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t593 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t593;
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 3, $t594);
$l4 = 1;
$t595 = ($l8 !== 1);
if ($t595) { break 299; }
break 2;
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t596);
$l4 = 1;
} while (false);
__storeI64($l0 + 976, $l11);
__storeI64($l0 + 968, $l15);
$l9 = 1;
__storeI328($l0 + 960, 1);
__storeI328($l0 + 952, $l4);
break 297;
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 48);
F65::run(($l7 + 2728) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t597;
__storeI64($l7 + 8400, $l15);
if (($addr = $l7 + 2736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t598 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t598);
if (($addr = $l7 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t599);
F670::run(($l7 + 2704) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if (($addr = $l7 + 2720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t600 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t600;
if (($addr = $l7 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t601 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t601;
if (($addr = $l7 + 2708) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t602 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t602;
if (($addr = $l7 + 2704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t603 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t603;
do {
$t604 = ($l15 < 1);
if ($t604) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 8828, $l2);
__storeI32($l7 + 8824, $l4);
__storeI64($l7 + 8840, $l8);
__storeI64($l7 + 8832, $l11);
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t605 = ((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4);
if ($t605) { break 1; }
$t606 = __loadI32((($l2) ? (($l7 + 8824) & 0xFFFFFFFF) : $l4));
$t607 = ($t606 !== 1701736302);
if ($t607) { break 1; }
$l4 = 0;
$l2 = 2;
do {
$t608 = ($l8 >= 1);
if ($t608) { break 1; }
break 3;
} while (false);
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 2;
} while (false);
F704::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t610 = ($t609 < 1);
if ($t610) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 9224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t611;
do {
do {
do {
do {
do {
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t612;
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t613 = ((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t613) { break 1; }
do {
do {
$t614 = ($l8 & 0xFFFFFFFF);
if ($t614 === 0) { break 1; } elseif ($t614 === 1) { break 2; } elseif ($t614 === 2) { break 3; } elseif ($t614 === 3) { break 4; } else { break 1; }
} while (false);
F886::run(($l7 + 2608) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t615;
if (($addr = $l7 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t616;
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 1, $t617);
$t618 = ($l11 !== 1);
if ($t618) { break 299; }
$l4 = 1;
$l2 = 2;
break 7;
} while (false);
$l2 = ($l7 + 5280) & 0xFFFFFFFF;
do {
do {
do {
$t619 = F383::run(1235112, $l4);
$t620 = (($t619 & 1) === 0);
if ($t620) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t621 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t621;
__storeI64($l7 + 5272, $l8);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t622 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5264, $t622);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t623 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5256, $t623);
do {
do {
$t624 = ($l8 > 0);
if ($t624) { break 1; }
$t625 = ($l8 !== -5764607523034234880);
if ($t625) { break 2; }
} while (false);
F73::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$t626 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
__storeI64($l2 + 16, $t626);
$t627 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
__storeI64($l2 + 8, $t627);
$t628 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
__storeI64($l2, $t628);
if (($addr = $l7 + 5296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t629;
$t630 = ($l8 > 0);
if ($t630) { break 2; }
$t631 = ($l8 === -5764607523034234880);
if ($t631) { break 2; }
break 3;
} while (false);
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$t632 = F383::run(1235112, $l9);
$t633 = (($t632 & 1) === 0);
if ($t633) { break 5; }
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t634;
__storeI64($l7 + 5272, $l8);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5264, $t635);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5256, $t636);
do {
do {
$t637 = ($l8 > 0);
if ($t637) { break 1; }
$t638 = ($l8 !== -5764607523034234880);
if ($t638) { break 2; }
} while (false);
F73::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t639);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t640);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t641 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t641);
if (($addr = $l7 + 5296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t642;
$t643 = ($l8 > 0);
if ($t643) { break 1; }
$t644 = ($l8 !== -5764607523034234880);
if ($t644) { break 2; }
} while (false);
F73::run($l2);
} while (false);
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t645);
if (($addr = $l7 + 5256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t646 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10224, $t646);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10280, $t647);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t648 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10288, $t648);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t649 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10296, $t649);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t650;
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t651;
F886::run(($l7 + 2624) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
if (($addr = $l7 + 2632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t652 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t652;
if (($addr = $l7 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t653 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t653;
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t655 = ($t654 < 1);
if ($t655) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
do {
$t656 = ($l15 !== 1);
if ($t656) { break 1; }
do {
$l4 = (int)(($l11 < -6917529027641081856));
$l15 = ($l4) ? (((($l11 >> 56) & 255)) & 31) : $l16;
$t657 = ($l15 !== 1);
if ($t657) { break 1; }
if (($addr = $l7 + 10224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t658 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t659 = __loadI328U((($l4) ? (($l7 + 10224) & 0xFFFFFFFF) : $t658));
$t660 = ($t659 !== 122);
if ($t660) { break 1; }
$l4 = 1;
$l2 = 2;
$t661 = ($l11 < 1);
if ($t661) { break 7; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
break 8;
} while (false);
$l4 = 0;
$t662 = F218::run((\unpack('e', \pack('q', $l8))[1]) * (0.017453292519943295));
$l19 = $t662;
do {
$t663 = ($l15 !== 1);
if ($t663) { break 1; }
if (($addr = $l7 + 10224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t664 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t665 = __loadI328U(((($l11 < -6917529027641081856)) ? (($l7 + 10224) & 0xFFFFFFFF) : $t664));
$l4 = (int)(($t665 === 120));
} while (false);
do {
$t666 = ($l11 < 1);
if ($t666) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$l20 = ($l4) ? $l19 : (1.0);
$l8 = ($l4) ? 4607182418800017408 : (\unpack('q', \pack('e', $l19))[1]);
$l2 = 1;
$l4 = 1;
break 7;
} while (false);
$t667 = ($l11 < 1);
if ($t667) { break 298; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
break 298;
} while (false);
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l11, $t668);
break 297;
} while (false);
F889::run(($l7 + 2688) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t669 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t670 = ($t669 === 1);
if ($t670) { break 2; }
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t671 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 4, $t671);
break 296;
} while (false);
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t672);
break 295;
} while (false);
if (($addr = $l7 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t673 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t673;
F889::run(($l7 + 2672) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 2672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t674 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t675 = ($t674 === 1);
if ($t675) { break 1; }
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t676 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 4, $t676);
break 295;
} while (false);
if (($addr = $l7 + 2680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t677 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t677;
F889::run(($l7 + 2656) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
do {
do {
if (($addr = $l7 + 2656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t678 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t679 = ($t678 !== 1);
if ($t679) { break 1; }
if (($addr = $l7 + 2664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t680 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t680;
F886::run(($l7 + 2640) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l7 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t681 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t681;
if (($addr = $l7 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t682 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t682;
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t683 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 4, $t683);
$t684 = ($l8 === 1);
if ($t684) { break 2; }
break 296;
} while (false);
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t685 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 4, $t685);
break 295;
} while (false);
$l8 = 0;
$l4 = 1;
$l2 = 2;
$t686 = (($l11 & 9223372036854775807) !== 0);
if ($t686) { break 1; }
$t687 = (($l15 & 9223372036854775807) !== 0);
if ($t687) { break 1; }
$t688 = ($l20 == (0.0));
if ($t688) { break 1; }
$l8 = \unpack('q', \pack('e', ((($l20 < (0.0))) ? (-$l19) : $l19)))[1];
break 2;
} while (false);
} while (false);
__storeF64($l0 + 912, $l20);
__storeI64($l0 + 904, $l8);
__storeI328($l0 + 896, $l2);
__storeI328($l0 + 888, $l4);
break 295;
} while (false);
F65::run(($l7 + 2584) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t689 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t689;
__storeI64($l7 + 8400, $l11);
if (($addr = $l7 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t690 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t690);
if (($addr = $l7 + 2584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t691 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t691);
F670::run(($l7 + 2560) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if (($addr = $l7 + 2576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t692 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t692;
__storeI64($l7 + 8840, $l8);
if (($addr = $l7 + 2568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t693 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t693;
__storeI64($l7 + 8832, $l15);
if (($addr = $l7 + 2564) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t694 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 8828, $t694);
if (($addr = $l7 + 2560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t695 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t695;
__storeI32($l7 + 8824, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t696 = ((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4);
if ($t696) { break 1; }
$t697 = __loadI32((($l9) ? (($l7 + 8824) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t697 === 1701736302));
} while (false);
do {
$t698 = ($l8 < 1);
if ($t698) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t699 = ($l4 === 0);
if ($t699) { break 1; }
$l4 = 0;
do {
$t700 = ($l11 >= 1);
if ($t700) { break 1; }
break 3;
} while (false);
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 2;
} while (false);
F704::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
do {
$t701 = ($l11 < 1);
if ($t701) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t702 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t702;
if (($addr = $l7 + 9224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t703 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t703;
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t704;
$t705 = !__ltu64(-4, ((\is_int($v64 = $l8 + -4) ? $v64 : __add64($l8, -4))));
if ($t705) { break 2; }
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t706 = \ord($__bloodpdfEngineM[$addr]);
$t707 = ($t706 !== 1);
if ($t707) { break 2; }
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t708 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t708;
$l19 = 0.0;
$l20 = 0.0;
do {
do {
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t709 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t709;
$t710 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t710 === 0) { break 2; } elseif ($t710 === 1) { break 1; } elseif ($t710 === 2) { break 1; } else { break 4; }
} while (false);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t711 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t711;
} while (false);
$l74 = (($l2 === 2)) ? (0.0) : $l21;
$l21 = 0.0;
do {
$t712 = ($l8 === 1);
if ($t712) { break 1; }
F891::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t713 = \ord($__bloodpdfEngineM[$addr]);
$t714 = ($t713 !== 1);
if ($t714) { break 3; }
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t715 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t715;
$l21 = 0.0;
do {
do {
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t716 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t716;
$t717 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t717 === 0) { break 2; } elseif ($t717 === 1) { break 1; } elseif ($t717 === 2) { break 1; } else { break 5; }
} while (false);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t718 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t718;
} while (false);
$l19 = (($l2 === 2)) ? (0.0) : $l19;
$t719 = ($l8 !== 3);
if ($t719) { break 1; }
F891::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l6);
F344::run($l4, 3, $l11);
$l4 = 1;
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t720 = \ord($__bloodpdfEngineM[$addr]);
$t721 = ($t720 !== 1);
if ($t721) { break 294; }
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t722 = \ord($__bloodpdfEngineM[$addr]);
$t723 = ($t722 !== 1);
if ($t723) { break 294; }
break 2;
} while (false);
F344::run($l4, $l8, $l11);
$l4 = 1;
} while (false);
__storeF64($l0 + 864, $l21);
__storeF64($l0 + 856, $l20);
__storeF64($l0 + 848, $l19);
__storeF64($l0 + 840, $l74);
__storeI328($l0 + 832, 0);
__storeI328($l0 + 824, $l4);
break 295;
} while (false);
F344::run($l4, $l8, $l11);
break 291;
} while (false);
F706::run(($l7 + 2544) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t724 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t725 = ($t724 !== 1);
if ($t725) { break 294; }
if (($addr = $l7 + 2552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t726 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2960, $t726);
break 293;
} while (false);
$t727 = F63::run(1219952, $l4);
$t728 = $t727;
if ($t728 === 0) { break 113; } elseif ($t728 === 1) { break 113; } elseif ($t728 === 2) { break 112; } elseif ($t728 === 3) { break 112; } else { break 293; }
} while (false);
F704::run(($l7 + 3776) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 3776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t729 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t729;
if (($addr = $l7 + 3784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t730 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t730;
$t731 = (((int)(($l15 === 0))) === 0);
if ($t731) { break 114; }
if (($addr = $l7 + 3792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t732 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l10, 0, $t732);
break 292;
} while (false);
F688::run(($l7 + 3896) & 0xFFFFFFFF, $l3, 47);
if (($addr = $l7 + 3896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t733 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t733;
if (($addr = $l7 + 3904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t734 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t734;
$t735 = !__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : __add64($l8, -3))), -2);
if ($t735) { break 114; }
if (($addr = $l7 + 3912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t736 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t736);
break 291;
} while (false);
$t737 = ($l11 === 4);
if ($t737) { break 114; }
break 115;
} while (false);
$t738 = F63::run(1219856, $l4);
$t739 = $t738;
if ($t739 === 0) { break 117; } elseif ($t739 === 1) { break 116; } elseif ($t739 === 2) { break 115; } else { break 289; }
} while (false);
$t740 = F63::run(1219832, $l4);
$t741 = $t740;
if ($t741 === 0) { break 119; } elseif ($t741 === 1) { break 118; } else { break 288; }
} while (false);
$t742 = F63::run(1219976, $l4);
$t743 = $t742;
if ($t743 === 0) { break 120; } elseif ($t743 === 1) { break 119; } else { break 287; }
} while (false);
$t744 = F63::run(1220096, $l4);
$t745 = $t744;
if ($t745 === 0) { break 121; } elseif ($t745 === 1) { break 120; } else { break 286; }
} while (false);
$t746 = F1070::run($l0, $l4, $l3, 0, $l6);
$l9 = $t746;
break 285;
} while (false);
$t747 = F63::run(1219880, $l4);
$t748 = $t747;
if ($t748 === 0) { break 121; } elseif ($t748 === 1) { break 120; } else { break 284; }
} while (false);
F704::run(($l7 + 4024) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 4024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t749 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t749;
if (($addr = $l7 + 4032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t750 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t750;
$t751 = !__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : __add64($l8, -3))), -2);
if ($t751) { break 121; }
if (($addr = $l7 + 4040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t752 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t752);
break 283;
} while (false);
F65::run(($l7 + 2360) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t753 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5272, $t753);
if (($addr = $l7 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t754 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5264, $t754);
if (($addr = $l7 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t755 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5256, $t755);
F670::run(($l7 + 2336) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
if (($addr = $l7 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t756 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t756;
__storeI64($l7 + 8400, $l8);
if (($addr = $l7 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t757 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t757);
if (($addr = $l7 + 2336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t758 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t758);
$t759 = F341::run(($l7 + 8384) & 0xFFFFFFFF, 1221112);
$l4 = $t759;
do {
$t760 = ($l8 < 1);
if ($t760) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
do {
do {
$t761 = (($l4 & 1) === 0);
if ($t761) { break 1; }
F688::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 47);
do {
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t762 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t763 = ($t762 < 1);
if ($t763) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t764 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t764;
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t765 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t765;
$t766 = ($l8 === 2);
if ($t766) { break 2; }
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t767 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t767);
break 34;
} while (false);
do {
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t768 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t769 = ($t768 < 1);
if ($t769) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$l9 = 0;
$t770 = F1071::run($l0, $l3, $l6);
$t771 = (($t770 & 1) === 0);
if ($t771) { break 283; }
__storeI328($l0 + 3093, 0);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t772 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t773 = ($t772 === 0);
if ($t773) { break 1; }
$t774 = __loadI6432U($l4);
F85::run($t774);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t775 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t776 = ($t775 === 0);
if ($t776) { break 1; }
$t777 = __loadI6432U($l4);
F85::run($t777);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 78;
} while (false);
F65::run(($l7 + 2312) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t778 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9240, $t778);
if (($addr = $l7 + 2320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t779 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t779);
if (($addr = $l7 + 2312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t780 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t780);
F65::run(($l7 + 2288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 2304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t781 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10296, $t781);
if (($addr = $l7 + 2296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t782 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10288, $t782);
if (($addr = $l7 + 2288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t783 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10280, $t783);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t784 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t784);
F670::run(($l7 + 2264) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
if (($addr = $l7 + 2280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t785 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t785;
__storeI64($l7 + 10240, $l8);
if (($addr = $l7 + 2272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t786 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10232, $t786);
if (($addr = $l7 + 2264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t787 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10224, $t787);
F670::run(($l7 + 2240) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
if (($addr = $l7 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t788 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t788;
__storeI64($l7 + 10184, $l11);
if (($addr = $l7 + 2248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t789 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10176, $t789);
if (($addr = $l7 + 2240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t790 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10168, $t790);
if (($addr = $l0 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t791 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t792 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t793 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t791, $t792, $t793);
__storeI64($l0 + 2184, 0);
__storeI64($l0 + 2176, 0);
__storeI64($l0 + 2168, 0);
do {
$t794 = F341::run(($l7 + 10224) & 0xFFFFFFFF, 1221112);
$t795 = (($t794 & 1) === 0);
if ($t795) { break 1; }
do {
$t796 = ($l11 < 1);
if ($t796) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
$t797 = F341::run(($l7 + 10224) & 0xFFFFFFFF, 1221088);
$l4 = $t797;
do {
$t798 = ($l8 < 1);
if ($t798) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3093, ($l4 & 1) ? 2 : 0);
__storeI64($l7 + 10112, 0);
__storeI64($l7 + 10120, 0);
__storeI64($l7 + 10128, 0);
F704::run(($l7 + 10056) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t799 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t800 = ($t799 < 1);
if ($t800) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t801 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t801;
if (($addr = $l7 + 10064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t802 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t802;
$l11 = $l63;
if (($addr = $l7 + 10056) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t803 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t803;
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t804 = ($l11 === 0);
if ($t804) { break 1; }
F670::run(($l7 + 2168) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t805 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t805;
__storeI64($l7 + 10072, $l8);
if (($addr = $l7 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t806 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t806;
__storeI64($l7 + 10064, $l15);
if (($addr = $l7 + 2172) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t807 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10060, $t807);
if (($addr = $l7 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t808 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t808;
__storeI32($l7 + 10056, $l9);
$l2 = 1;
$l10 = (int)(($l8 < -6917529027641081856));
$l15 = __add64((($l10) ? (((($l8 >> 56) & 255)) & 31) : $l15), -5);
$t809 = ((4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t809) { break 2; }
do {
do {
$t810 = ($l15 & 0xFFFFFFFF);
if ($t810 === 0) { break 1; } elseif ($t810 === 1) { break 4; } elseif ($t810 === 2) { break 4; } elseif ($t810 === 3) { break 4; } elseif ($t810 === 4) { break 2; } else { break 1; }
} while (false);
$t811 = F21::run(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1057805, 5);
$l2 = (int)(($t811 !== 0));
break 3;
} while (false);
$t812 = F21::run(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1050376, 9);
$t813 = $t812;
if ($t813) { break 2; }
$t814 = ($l8 < 1);
if ($t814) { break 3; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 3;
} while (false);
F344::run($l12, $l63, $l16);
if (($addr = $l7 + 10112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t815 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t815;
if (($addr = $l7 + 10120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t816 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t816;
F639::run(($l7 + 2144) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $l4, $l8);
if (($addr = $l7 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t817 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t817;
__storeI64($l7 + 10016, $l8);
if (($addr = $l7 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t818 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t818;
__storeI64($l7 + 10008, $l11);
if (($addr = $l7 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t819 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10000, $t819);
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t820 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t821 = ($t820 === 0);
if ($t821) { break 1; }
F85::run($l4);
} while (false);
do {
do {
$t822 = (((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0);
if ($t822) { break 1; }
do {
$t823 = ($l8 < 1);
if ($t823) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9960, 0);
__storeI64($l7 + 9952, 0);
__storeI64($l7 + 9944, 0);
break 2;
} while (false);
F1073::run(($l7 + 9944) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l6);
$t824 = ($l8 <= 0);
if ($t824) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t825 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t826 = ($t825 === 0);
if ($t826) { break 1; }
$t827 = __loadI6432U($l4);
F85::run($t827);
} while (false);
if (($addr = $l7 + 9960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t828 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t828);
if (($addr = $l7 + 9952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t829 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t829);
if (($addr = $l7 + 9944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t830 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t830);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t831 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t832 = ($t831 === 0);
if ($t832) { break 1; }
$t833 = __loadI6432U($l4);
F85::run($t833);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t834 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t835 = ($t834 === 0);
if ($t835) { break 1; }
$t836 = __loadI6432U($l4);
F85::run($t836);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
F1073::run(($l7 + 9888) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t837 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t838 = ($t837 < 1);
if ($t838) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t839 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t840 = ($t839 === 0);
if ($t840) { break 1; }
$t841 = __loadI6432U($l4);
F85::run($t841);
} while (false);
if (($addr = $l7 + 9904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t842 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t842);
if (($addr = $l7 + 9896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t843 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t843);
if (($addr = $l7 + 9888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t844 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t844);
break 81;
} while (false);
do {
$t845 = ($l8 < 1);
if ($t845) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t846 = ($l2 === 0);
if ($t846) { break 1; }
do {
if (($addr = $l7 + 10120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t848 = ($t847 === 0);
if ($t848) { break 1; }
F99::run(($l7 + 10112) & 0xFFFFFFFF, 32);
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t849 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t850 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t850;
$l2 = (int)(($l8 < -6917529027641081856));
$t851 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
F98::run(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t849, ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t851);
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t852 = ($l8 < 1);
if ($t852) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
do {
$t853 = F341::run(($l7 + 10168) & 0xFFFFFFFF, 1221112);
$t854 = (($t853 & 1) === 0);
if ($t854) { break 1; }
$t855 = F341::run(($l7 + 10168) & 0xFFFFFFFF, 1221088);
$l4 = $t855;
do {
$t856 = ($l11 < 1);
if ($t856) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3093, ($l4 & 1) ? 3 : 1);
__storeI64($l7 + 10112, 0);
__storeI64($l7 + 10120, 0);
__storeI64($l7 + 10128, 0);
F704::run(($l7 + 10056) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t857 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t858 = ($t857 < 1);
if ($t858) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t859 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t859;
if (($addr = $l7 + 10064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t860 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t860;
$l11 = $l63;
if (($addr = $l7 + 10056) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t861 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t861;
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t862 = ($l11 === 0);
if ($t862) { break 1; }
F670::run(($l7 + 2216) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t863 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t863;
__storeI64($l7 + 10072, $l8);
if (($addr = $l7 + 2224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t864 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t864;
__storeI64($l7 + 10064, $l15);
if (($addr = $l7 + 2220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t865 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10060, $t865);
if (($addr = $l7 + 2216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t866 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t866;
__storeI32($l7 + 10056, $l9);
$l2 = 1;
$l10 = (int)(($l8 < -6917529027641081856));
$l15 = __add64((($l10) ? (((($l8 >> 56) & 255)) & 31) : $l15), -5);
$t867 = ((4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t867) { break 2; }
do {
do {
$t868 = ($l15 & 0xFFFFFFFF);
if ($t868 === 0) { break 1; } elseif ($t868 === 1) { break 4; } elseif ($t868 === 2) { break 4; } elseif ($t868 === 3) { break 4; } elseif ($t868 === 4) { break 2; } else { break 1; }
} while (false);
$t869 = F21::run(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1057805, 5);
$l2 = (int)(($t869 !== 0));
break 3;
} while (false);
$t870 = F21::run(($l10) ? (($l7 + 10056) & 0xFFFFFFFF) : $l9, 1050376, 9);
$t871 = $t870;
if ($t871) { break 2; }
$t872 = ($l8 < 1);
if ($t872) { break 3; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
break 3;
} while (false);
F344::run($l12, $l63, $l16);
if (($addr = $l7 + 10112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t873 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t873;
if (($addr = $l7 + 10120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t874 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t874;
F639::run(($l7 + 2192) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $l4, $l8);
if (($addr = $l7 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t875 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t875;
__storeI64($l7 + 10016, $l8);
if (($addr = $l7 + 2200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t876 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t876;
__storeI64($l7 + 10008, $l11);
if (($addr = $l7 + 2192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t877 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10000, $t877);
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t878 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t879 = ($t878 === 0);
if ($t879) { break 1; }
F85::run($l4);
} while (false);
do {
do {
$t880 = (((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0);
if ($t880) { break 1; }
do {
$t881 = ($l8 < 1);
if ($t881) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9960, 0);
__storeI64($l7 + 9952, 0);
__storeI64($l7 + 9944, 0);
break 2;
} while (false);
F1073::run(($l7 + 9944) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l6);
$t882 = ($l8 <= 0);
if ($t882) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t883 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t884 = ($t883 === 0);
if ($t884) { break 1; }
$t885 = __loadI6432U($l4);
F85::run($t885);
} while (false);
if (($addr = $l7 + 9960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t886 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t886);
if (($addr = $l7 + 9952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t887 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t887);
if (($addr = $l7 + 9944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t888 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t888);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t889 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t890 = ($t889 === 0);
if ($t890) { break 1; }
$t891 = __loadI6432U($l4);
F85::run($t891);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
F1073::run(($l7 + 9888) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t892 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t893 = ($t892 < 1);
if ($t893) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t894 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t895 = ($t894 === 0);
if ($t895) { break 1; }
$t896 = __loadI6432U($l4);
F85::run($t896);
} while (false);
if (($addr = $l7 + 9904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t897 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t897);
if (($addr = $l7 + 9896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t898 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t898);
if (($addr = $l7 + 9888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t899 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t899);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t900 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t901 = ($t900 === 0);
if ($t901) { break 1; }
$t902 = __loadI6432U($l4);
F85::run($t902);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 81;
} while (false);
do {
$t903 = ($l8 < 1);
if ($t903) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t904 = ($l2 === 0);
if ($t904) { break 1; }
do {
if (($addr = $l7 + 10120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t905 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t906 = ($t905 === 0);
if ($t906) { break 1; }
F99::run(($l7 + 10112) & 0xFFFFFFFF, 32);
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t907 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t908 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t908;
$l2 = (int)(($l8 < -6917529027641081856));
$t909 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
F98::run(($l7 + 10112) & 0xFFFFFFFF, ($l2) ? $l4 : $t907, ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t909);
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t910 = ($l11 < 1);
if ($t910) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t911 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t912 = ($t911 < 1);
if ($t912) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t913 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t914 = ($t913 < 1);
if ($t914) { break 32; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
break 32;
} while (false);
$t915 = F1071::run($l0, $l3, $l6);
$l9 = $t915;
break 281;
} while (false);
do {
$l8 = (\is_int($v64 = $l11 + -4) ? $v64 : __add64($l11, -4));
$t916 = !((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t916) { break 1; }
$l8 = (\is_int($v64 = $l11 + -16) ? $v64 : __add64($l11, -16));
$t917 = ((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t917) { break 126; }
$t918 = ($l8 & 0xFFFFFFFF);
if ($t918 === 0) { break 124; } elseif ($t918 === 1) { break 126; } elseif ($t918 === 2) { break 126; } elseif ($t918 === 3) { break 122; } else { break 124; }
} while (false);
$t919 = ($l8 & 0xFFFFFFFF);
if ($t919 === 0) { break 119; } elseif ($t919 === 1) { break 125; } elseif ($t919 === 2) { break 120; } else { break 119; }
} while (false);
F1066::run(($l7 + 4128) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 4144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t920 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4120, $t920);
if (($addr = $l7 + 4136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t921 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4112, $t921);
if (($addr = $l7 + 4128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t922 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4104, $t922);
if (($addr = $l7 + 4152) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t923 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t923;
if (($addr = $l0 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t924 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t925 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t926 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F876::run($t924, $t925, $t926);
__storeI328($l0 + 3086, $l4);
if (($addr = $l7 + 4120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t927 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2160, $t927);
if (($addr = $l7 + 4112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t928 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2152, $t928);
if (($addr = $l7 + 4104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t929 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2144, $t929);
break 278;
} while (false);
$t930 = F63::run(1219304, $l4);
$t931 = $t930;
if ($t931 === 0) { break 128; } elseif ($t931 === 1) { break 127; } else { break 278; }
} while (false);
__storeI64($l7 + 5256, 0);
__storeI64($l7 + 5264, 0);
__storeI64($l7 + 5272, 0);
F704::run(($l7 + 8384) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t932 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t932;
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t933 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t933;
$l8 = $l16;
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t934 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t934;
$l4 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t935 = ($l8 === 0);
if ($t935) { break 2; }
F1074::run(($l7 + 2080) & 0xFFFFFFFF, $l4, $l6);
do {
if (($addr = $l7 + 2080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t936 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t937 = ($t936 !== 1);
if ($t937) { break 1; }
if (($addr = $l7 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t938 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t938;
$t939 = F74::run(($l7 + 5256) & 0xFFFFFFFF, 8, 1499350083);
__storeI64($t939, $l11);
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l2, $l16, $l15);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t940 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t940;
if (($addr = $l7 + 5256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t941 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t941;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t942 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t942;
$t943 = ((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t943) { break 129; }
$t944 = ($l11 & 0xFFFFFFFF);
if ($t944 === 0) { break 128; } elseif ($t944 === 1) { break 130; } else { break 128; }
} while (false);
$t945 = F63::run(1220216, $l4);
$t946 = $t945;
if ($t946 === 0) { break 131; } elseif ($t946 === 1) { break 130; } else { break 276; }
} while (false);
__storeI64($l7 + 8384, 0);
__storeI64($l7 + 8392, 0);
__storeI64($l7 + 8400, 0);
__storeI64($l7 + 5256, 0);
__storeI64($l7 + 5264, 0);
__storeI64($l7 + 5272, 0);
__storeI64($l7 + 5280, 0);
F65::run(($l7 + 2008) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t947 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t947;
__storeI64($l7 + 8840, $l11);
if (($addr = $l7 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t948 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t948;
__storeI64($l7 + 8832, $l16);
if (($addr = $l7 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t949 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8824, $t949);
F670::run(($l7 + 1984) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
if (($addr = $l7 + 2000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t950 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t950;
__storeI64($l7 + 10072, $l8);
if (($addr = $l7 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t951 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t951;
__storeI64($l7 + 10064, $l15);
if (($addr = $l7 + 1988) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t952 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10060, $t952);
if (($addr = $l7 + 1984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t953 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t953;
__storeI32($l7 + 10056, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t954 = ((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4);
if ($t954) { break 1; }
$t955 = __loadI32((($l9) ? (($l7 + 10056) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t955 === 1701736302));
} while (false);
do {
$t956 = ($l8 < 1);
if ($t956) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t957 = $l4;
if ($t957) { break 1; }
$t958 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0);
if ($t958) { break 2; }
} while (false);
do {
$t959 = ($l11 < 1);
if ($t959) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 10016, 0);
__storeI64($l7 + 10008, 0);
__storeI64($l7 + 10000, 0);
break 2;
} while (false);
F688::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF, 44);
do {
$t960 = ($l11 < 1);
if ($t960) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 9224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t961 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t961;
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t962 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t962;
$l11 = $l70;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t963 = ($l11 === 0);
if ($t963) { break 2; }
F65::run(($l7 + 1960) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 1976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t964 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t964;
__storeI64($l7 + 10296, $l8);
if (($addr = $l7 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t965 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t965;
__storeI64($l7 + 10288, $l15);
if (($addr = $l7 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t966 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10280, $t966);
do {
do {
$t967 = (((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) === 0);
if ($t967) { break 1; }
$t968 = ($l8 < 1);
if ($t968) { break 2; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
break 2;
} while (false);
F1075::run(($l7 + 1944) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, 1244232);
do {
do {
do {
if (($addr = $l7 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t969 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t970 = ($t969 !== 0);
if ($t970) { break 1; }
if (($addr = $l7 + 1952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t971 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t971;
F67::run(($l7 + 1920) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, 0, $l15);
if (($addr = $l7 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t972 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10184, $t972);
if (($addr = $l7 + 1928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t973 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10176, $t973);
if (($addr = $l7 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t974 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10168, $t974);
F65::run(($l7 + 1896) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
if (($addr = $l7 + 1912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t975 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t975;
__storeI64($l7 + 10808, $l8);
if (($addr = $l7 + 1904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t976 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t976;
__storeI64($l7 + 10800, $l16);
if (($addr = $l7 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t977 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10792, $t977);
do {
if (($addr = $l7 + 10184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t978 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t979 = ($t978 < 1);
if ($t979) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t980 = ($l15 === 0);
if ($t980) { break 8; }
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t981 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t981;
if (($addr = $l7 + 10288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t982 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F67::run(($l7 + 1872) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF, $l15, (($l63 < -6917529027641081856)) ? (((($l63 >> 56) & 255)) & 31) : $t982);
if (($addr = $l7 + 1888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t983 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t983;
if (($addr = $l7 + 1880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t984 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t984;
if (($addr = $l7 + 1876) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t985 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t985;
if (($addr = $l7 + 1872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t986 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t986;
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t987 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t988 = ($t987 < 1);
if ($t988) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 10128, $l15);
__storeI64($l7 + 10120, $l63);
__storeI32($l7 + 10116, $l2);
__storeI32($l7 + 10112, $l9);
F65::run(($l7 + 1848) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
if (($addr = $l7 + 1864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t989 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t989;
if (($addr = $l7 + 1856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t990 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t990;
if (($addr = $l7 + 1852) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t991 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t991;
if (($addr = $l7 + 1848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t992 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t992;
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t993 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t994 = ($t993 < 1);
if ($t994) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 10240, $l15);
__storeI64($l7 + 10232, $l63);
__storeI32($l7 + 10228, $l2);
__storeI32($l7 + 10224, $l9);
F1066::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10224) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t995 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t996 = ($t995 < 1);
if ($t996) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 5260) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t997 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t997;
if (($addr = $l7 + 5256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t998 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t998;
__storeI64($l7 + 5256, 0);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t999 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t999;
__storeI64($l7 + 5264, 0);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1000 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t1000;
__storeI64($l7 + 5272, 0);
$t1001 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l16) === 0);
if ($t1001) { break 2; }
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1002 = \ord($__bloodpdfEngineM[$addr]);
$t1003 = ($t1002 === 0);
if ($t1003) { break 3; }
$t1004 = F74::run(($l7 + 8384) & 0xFFFFFFFF, 48, 4168146017);
$l2 = $t1004;
__storeI64($l2 + 40, $l63);
__storeI64($l2 + 32, $l15);
__storeI32($l2 + 28, $l10);
__storeI32($l2 + 24, $l9);
if (($addr = $l7 + 10808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1005 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t1005);
if (($addr = $l7 + 10800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1006 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t1006);
if (($addr = $l7 + 10792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1007 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t1007);
break 4;
} while (false);
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1008 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1009 = ($t1008 < 1);
if ($t1009) { break 3; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
break 3;
} while (false);
F876::run($l9, $l15, $l63);
$t1010 = ($l8 < 1);
if ($t1010) { break 2; }
F64::run(($l7 + 10792) & 0xFFFFFFFF);
break 2;
} while (false);
F876::run($l9, $l15, $l63);
$t1011 = ($l8 < 1);
if ($t1011) { break 1; }
F64::run(($l7 + 10792) & 0xFFFFFFFF);
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 9224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1012 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1013 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t1012, $l70, $t1013);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1014 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10016, $t1014);
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1015 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10008, $t1015);
if (($addr = $l7 + 8384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1016 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10000, $t1016);
} while (false);
if (($addr = $l0 + 2360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1017 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1018 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1019 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1076::run($t1017, $t1018, $t1019);
if (($addr = $l7 + 10016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1020 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2376, $t1020);
if (($addr = $l7 + 10008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1021 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2368, $t1021);
if (($addr = $l7 + 10000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1022 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2360, $t1022);
$l9 = 1;
break 276;
} while (false);
F45::run(2084073008, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1023 = F63::run(1219712, $l4);
$t1024 = $t1023;
if ($t1024 === 0) { break 135; } elseif ($t1024 === 1) { break 134; } else { break 274; }
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 5256) & 0xFFFFFFFF, 0, 72);
__fill($__bloodpdfEngineM, ($l7 + 8384) & 0xFFFFFFFF, 0, 72);
F65::run(($l7 + 1800) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 1816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1025 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10296, $t1025);
if (($addr = $l7 + 1808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1026 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10288, $t1026);
if (($addr = $l7 + 1800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1027 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10280, $t1027);
F670::run(($l7 + 1776) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
if (($addr = $l7 + 1792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1028 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1028;
__storeI64($l7 + 10240, $l8);
if (($addr = $l7 + 1784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1029 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1029;
__storeI64($l7 + 10232, $l11);
if (($addr = $l7 + 1780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1030 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10228, $t1030);
if (($addr = $l7 + 1776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1031 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1031;
__storeI32($l7 + 10224, $l4);
do {
do {
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$l11 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$t1032 = ($l11 !== 4);
if ($t1032) { break 1; }
$t1033 = __loadI32((($l2) ? (($l7 + 10224) & 0xFFFFFFFF) : $l4));
$t1034 = ($t1033 !== 1701736302);
if ($t1034) { break 1; }
$t1035 = ($l8 < 1);
if ($t1035) { break 2; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t1036 = ($l8 < 1);
if ($t1036) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
$t1037 = ($l11 !== 0);
if ($t1037) { break 2; }
} while (false);
$l6 = 0;
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1038 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1039 = ($t1038 < 1);
if ($t1039) { break 2; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
break 2;
} while (false);
F704::run(($l7 + 10168) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1040 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1041 = ($t1040 < 1);
if ($t1041) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l48 = ($l7 + 10777) & 0xFFFFFFFF;
$l46 = ($l7 + 10754) & 0xFFFFFFFF;
$l43 = ($l7 + 10729) & 0xFFFFFFFF;
$l18 = ($l7 + 10722) & 0xFFFFFFFF;
$l42 = ($l7 + 10697) & 0xFFFFFFFF;
__storeI64($l7 + 10116, 0);
__storeI32($l7 + 10112, 1097352);
__storeI64($l7 + 10124, 0);
$l9 = 0;
__storeI32($l7 + 10132, 0);
if (($addr = $l7 + 10184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1042 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t1042;
if (($addr = $l7 + 10176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1043 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1043;
if (($addr = $l7 + 10168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1044 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1044;
$l8 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l10 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1045 = ($l15 === $l8);
if ($t1045) { break 2; }
F670::run(($l7 + 1752) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 1768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1046 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1046;
__storeI64($l7 + 10072, $l11);
if (($addr = $l7 + 1760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1047 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10064, $t1047);
if (($addr = $l7 + 1752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1048 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10056, $t1048);
$t1049 = F63::run(1220456, ($l7 + 10056) & 0xFFFFFFFF);
$l2 = $t1049;
do {
$t1050 = ($l11 < 1);
if ($t1050) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$t1051 = ($l2 < 7);
if ($t1051) { break 3; }
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1052 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1052;
if (($addr = $l7 + 10120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1053 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1054 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1053) !== 0);
if ($t1054) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1055 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1055;
__storeI64($l7 + 9456, $l16);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1056 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9448, $t1056);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1057 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9440, $t1057);
do {
do {
$t1058 = ($l16 > 0);
if ($t1058) { break 1; }
$t1059 = ($l16 !== -5764607523034234880);
if ($t1059) { break 2; }
} while (false);
F73::run(($l7 + 9440) & 0xFFFFFFFF);
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1060 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1060;
} while (false);
do {
$t1061 = ($l11 < 1);
if ($t1061) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 9456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1062 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10128, $t1062);
if (($addr = $l7 + 9448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1063 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10120, $t1063);
if (($addr = $l7 + 9440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1064 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10112, $t1064);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l10, $l15, $l63);
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1065 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1065;
if (($addr = $l7 + 10120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1066 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1067 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1066) === 0);
if ($t1067) { break 1; }
F65::run(($l7 + 1728) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
if (($addr = $l7 + 1744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1068 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1068;
if (($addr = $l7 + 1736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1069 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1069;
if (($addr = $l7 + 1732) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1070 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1070;
if (($addr = $l7 + 1728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1071 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1071;
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1072 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1073 = ($t1072 < 1);
if ($t1073) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 10016, $l8);
__storeI64($l7 + 10008, $l11);
__storeI32($l7 + 10004, $l4);
__storeI32($l7 + 10000, $l2);
F670::run(($l7 + 1704) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF);
if (($addr = $l7 + 1720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1074 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1074;
__storeI64($l7 + 9960, $l8);
if (($addr = $l7 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1075 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9952, $t1075);
if (($addr = $l7 + 1704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1076 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9944, $t1076);
do {
$t1077 = F887::run(($l7 + 9944) & 0xFFFFFFFF, 1244328);
$t1078 = $t1077 & 1;
if ($t1078) { break 1; }
do {
$t1079 = ($l8 < 1);
if ($t1079) { break 1; }
F64::run(($l7 + 9944) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
if (($addr = $l7 + 10016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1080 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1081 = ($t1080 < 1);
if ($t1081) { break 5; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
break 5;
} while (false);
F1075::run(($l7 + 1688) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF, 1235688);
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
if (($addr = $l7 + 1688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1082 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1083 = ($t1082 !== 0);
if ($t1083) { break 1; }
if (($addr = $l7 + 1696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1084 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1084;
F67::run(($l7 + 1664) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF, 0, $l8);
if (($addr = $l7 + 1680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1085 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1085;
__storeI64($l7 + 9904, $l11);
if (($addr = $l7 + 1672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1086 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9896, $t1086);
if (($addr = $l7 + 1664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1087 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9888, $t1087);
do {
if (($addr = $l7 + 9960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1088 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1089 = ($t1088 < 1);
if ($t1089) { break 1; }
F64::run(($l7 + 9944) & 0xFFFFFFFF);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t1090 = ($l8 === 0);
if ($t1090) { break 7; }
if (($addr = $l7 + 10016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1091 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1091;
if (($addr = $l7 + 10008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1092 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t1092;
$l16 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$t1093 = (($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t1093) { break 6; }
F67::run(($l7 + 1640) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF, $l8, $l16);
if (($addr = $l7 + 1656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1094 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9568, $t1094);
if (($addr = $l7 + 1648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1095 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9560, $t1095);
if (($addr = $l7 + 1640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1096 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9552, $t1096);
do {
if (($addr = $l7 + 10016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1097 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1098 = ($t1097 < 1);
if ($t1098) { break 1; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
} while (false);
F65::run(($l7 + 1616) & 0xFFFFFFFF, ($l7 + 9552) & 0xFFFFFFFF);
if (($addr = $l7 + 1632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1099 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1099;
if (($addr = $l7 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1100;
if (($addr = $l7 + 1620) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1101 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1101;
if (($addr = $l7 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1102 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1102;
do {
if (($addr = $l7 + 9568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1104 = ($t1103 < 1);
if ($t1104) { break 1; }
F64::run(($l7 + 9552) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9848, $l8);
__storeI64($l7 + 9840, $l15);
__storeI32($l7 + 9836, $l4);
__storeI32($l7 + 9832, $l2);
$t1105 = F63::run(1220528, ($l7 + 9888) & 0xFFFFFFFF);
$l4 = $t1105;
do {
$t1106 = ($l11 < 1);
if ($t1106) { break 1; }
F64::run(($l7 + 9888) & 0xFFFFFFFF);
} while (false);
$t1107 = $l4;
if ($t1107 === 0) { break 2; } elseif ($t1107 === 1) { break 3; } elseif ($t1107 === 2) { break 4; } elseif ($t1107 === 3) { break 5; } elseif ($t1107 === 4) { break 9; } else { break 8; }
} while (false);
do {
if (($addr = $l7 + 9960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1109 = ($t1108 < 1);
if ($t1109) { break 1; }
F64::run(($l7 + 9944) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
if (($addr = $l7 + 10016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1111 = ($t1110 < 1);
if ($t1111) { break 18; }
F64::run(($l7 + 10000) & 0xFFFFFFFF);
break 18;
} while (false);
F670::run(($l7 + 1448) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF);
if (($addr = $l7 + 1464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1112;
__storeI64($l7 + 9240, $l11);
if (($addr = $l7 + 1456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t1113);
if (($addr = $l7 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t1114);
F1075::run(($l7 + 1432) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, 1220576);
if (($addr = $l7 + 1432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1116 = ($t1115 === 0);
if ($t1116) { break 12; }
do {
$t1117 = ($l11 < 1);
if ($t1117) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1118;
if (($addr = $l7 + 9840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1119;
break 13;
} while (false);
F1077::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1121 = ($t1120 < 1);
if ($t1121) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9240, $t1122);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t1123);
if (($addr = $l7 + 5256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t1124);
F1078::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1126 = ($t1125 < 1);
if ($t1126) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
do {
if (($addr = $l7 + 8824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1127 = \ord($__bloodpdfEngineM[$addr]);
$t1128 = $t1127;
if ($t1128) { break 1; }
$l42 = 1;
break 2;
} while (false);
if (($addr = $l7 + 8833) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10672, $t1129);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10679, $t1130);
if (($addr = $l7 + 8858) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10664, $t1131);
if (($addr = $l7 + 8862) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1132 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 10668, $t1132);
if (($addr = $l7 + 8857) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1133 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t1133;
if (($addr = $l7 + 8856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1134 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t1134;
if (($addr = $l7 + 8848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1135;
if (($addr = $l7 + 8832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1136 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t1136;
} while (false);
if (($addr = $l7 + 5281) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10648, $t1137);
if (($addr = $l7 + 5288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10655, $t1138);
if (($addr = $l7 + 5306) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1139 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10640, $t1139);
if (($addr = $l7 + 5310) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1140 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 10644, $t1140);
$l6 = 3;
if (($addr = $l7 + 5320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1141;
if (($addr = $l7 + 5312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1142;
if (($addr = $l7 + 5305) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1143 = \ord($__bloodpdfEngineM[$addr]);
$l68 = $t1143;
if (($addr = $l7 + 5304) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1144 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t1144;
if (($addr = $l7 + 5296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1145;
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1146 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t1146;
$l66 = $l9;
break 17;
} while (false);
F1077::run(($l7 + 8384) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, $l6);
do {
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1148 = ($t1147 < 1);
if ($t1148) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9240, $t1149);
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t1150);
if (($addr = $l7 + 8384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t1151);
F704::run(($l7 + 9776) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1153 = ($t1152 < 1);
if ($t1153) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$l4 = 1;
if (($addr = $l7 + 9792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1154;
if (($addr = $l7 + 9776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1155 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1155;
do {
if (($addr = $l7 + 9784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1156 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1156;
$l12 = (int)(($l11 === 0));
$t1157 = ($l12 === 0);
if ($t1157) { break 1; }
$l42 = 1;
break 9;
} while (false);
F1078::run(($l7 + 8824) & 0xFFFFFFFF, $l2, $l6);
do {
do {
if (($addr = $l7 + 8824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1158 = \ord($__bloodpdfEngineM[$addr]);
$t1159 = $t1158;
if ($t1159) { break 1; }
$l42 = 1;
break 2;
} while (false);
if (($addr = $l7 + 8833) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10672, $t1160);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10679, $t1161);
if (($addr = $l7 + 8858) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1162 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10664, $t1162);
if (($addr = $l7 + 8862) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1163 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 10668, $t1163);
if (($addr = $l7 + 8857) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1164 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t1164;
if (($addr = $l7 + 8856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1165 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t1165;
if (($addr = $l7 + 8848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1166;
if (($addr = $l7 + 8832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1167 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t1167;
} while (false);
$t1168 = ($l11 === 1);
if ($t1168) { break 8; }
F1078::run(($l7 + 8824) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l6);
F344::run($l2, $l11, $l15);
do {
if (($addr = $l7 + 8824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1169 = \ord($__bloodpdfEngineM[$addr]);
$t1170 = $t1169;
if ($t1170) { break 1; }
$l4 = 1;
break 10;
} while (false);
if (($addr = $l7 + 8833) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10648, $t1171);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10655, $t1172);
if (($addr = $l7 + 8858) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1173 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10640, $t1173);
if (($addr = $l7 + 8862) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1174 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 10644, $t1174);
if (($addr = $l7 + 8832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1175 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t1175;
if (($addr = $l7 + 8848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1176;
if (($addr = $l7 + 8856) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1177 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t1177;
if (($addr = $l7 + 8857) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1178 = \ord($__bloodpdfEngineM[$addr]);
$l68 = $t1178;
break 9;
} while (false);
F688::run(($l7 + 9776) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 44);
do {
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1180 = ($t1179 < 1);
if ($t1180) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 9776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1181 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1181;
do {
do {
if (($addr = $l7 + 9784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1182;
$t1183 = (((int)(($l16 === 0))) === 0);
if ($t1183) { break 1; }
$l10 = 0;
$l11 = 0;
break 2;
} while (false);
F65::run(($l7 + 1496) & 0xFFFFFFFF, $l14);
if (($addr = $l7 + 1512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1184;
__storeI64($l7 + 9512, $l11);
if (($addr = $l7 + 1504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9504, $t1185);
if (($addr = $l7 + 1496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9496, $t1186);
F670::run(($l7 + 1472) & 0xFFFFFFFF, ($l7 + 9496) & 0xFFFFFFFF);
if (($addr = $l7 + 1488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1187;
if (($addr = $l7 + 1480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1188;
if (($addr = $l7 + 1476) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1189;
if (($addr = $l7 + 1472) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1190 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1190;
do {
$t1191 = ($l11 < 1);
if ($t1191) { break 1; }
F64::run(($l7 + 9496) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 9724, $l2);
__storeI32($l7 + 9720, $l4);
__storeI64($l7 + 9736, $l8);
__storeI64($l7 + 9728, $l15);
$l11 = 0;
do {
do {
do {
$l2 = (int)(($l8 < -6917529027641081856));
$t1192 = ((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 7);
if ($t1192) { break 1; }
$l4 = ($l2) ? (($l7 + 9720) & 0xFFFFFFFF) : $l4;
$t1193 = F21::run($l4, 1059842, 7);
$t1194 = ($t1193 === 0);
if ($t1194) { break 2; }
$t1195 = F21::run($l4, 1054308, 7);
$l11 = ((int)(($t1195 === 0)));
} while (false);
$l10 = 0;
$t1196 = ($l8 >= 1);
if ($t1196) { break 2; }
break 3;
} while (false);
$l11 = 1;
$l10 = 1;
$t1197 = ($l8 < 1);
if ($t1197) { break 2; }
} while (false);
F64::run(($l7 + 9720) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9680, 0);
__storeI64($l7 + 9672, 0);
__storeI64($l7 + 9664, 0);
$l8 = (\is_int($v64 = $l16 - $l11) ? $v64 : __sub64($l16, $l11));
$l8 = ((($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
$l4 = ($l14 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l7 + 9232) & 0xFFFFFFFF;
$l1 = ((($l7 + 8824) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t1198 = ($l8 === 0);
if ($t1198) { break 1; }
F704::run(($l7 + 9384) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 9400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1199;
if (($addr = $l7 + 9384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1200;
if (($addr = $l7 + 9392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1201;
$t1202 = !((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t1202) { break 2; }
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1203 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1203;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1204 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1204;
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1205 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1205;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1206 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t1206;
F1079::run(($l7 + 9224) & 0xFFFFFFFF, $l2, $l20, $l19, $l21, $l74);
if (($addr = $l7 + 9224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1207 = \ord($__bloodpdfEngineM[$addr]);
$t1208 = ($t1207 !== 1);
if ($t1208) { break 2; }
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9624, $t1209);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9616, $t1210);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1211 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9608, $t1211);
F1079::run(($l7 + 9224) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l20, $l19, $l21, $l74);
F344::run($l2, $l15, $l11);
if (($addr = $l7 + 9224) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1212 = \ord($__bloodpdfEngineM[$addr]);
$t1213 = ($t1212 !== 1);
if ($t1213) { break 4; }
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t1214);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t1215);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1216 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t1216);
if (($addr = $l7 + 9608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8824, $t1217);
if (($addr = $l7 + 9616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8832, $t1218);
if (($addr = $l7 + 9624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8840, $t1219);
$t1220 = F74::run(($l7 + 9664) & 0xFFFFFFFF, 48, 3310737105);
__copy($__bloodpdfEngineM, $t1220, ($l7 + 8824) & 0xFFFFFFFF, 48);
break 4;
} while (false);
if (($addr = $l7 + 9792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1221 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l14, $l16, $t1221);
if (($addr = $l7 + 9672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1223 = ((2 ^ \PHP_INT_MIN) < ($t1222 ^ \PHP_INT_MIN));
if ($t1223) { break 2; }
$l6 = 0;
if (($addr = $l7 + 9680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1225 = ($t1224 === 0);
if ($t1225) { break 18; }
$t1226 = __loadI6432U($l7 + 9664);
F85::run($t1226);
break 18;
} while (false);
F344::run($l2, $l15, $l11);
break 2;
} while (false);
if (($addr = $l7 + 9665) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10672, $t1227);
if (($addr = $l7 + 9672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10679, $t1228);
$l6 = 5;
if (($addr = $l7 + 9680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1229;
if (($addr = $l7 + 9664) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1230 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t1230;
break 7;
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1655368552, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1655368552, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1231 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1232 = ($t1231 < 1);
if ($t1232) { break 11; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
break 11;
} while (false);
F688::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 44);
do {
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1234 = ($t1233 < 1);
if ($t1234) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9780, 0);
__storeI32($l7 + 9776, 1097352);
__storeI64($l7 + 9788, 0);
__storeI32($l7 + 9796, 0);
do {
do {
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1235;
$t1236 = (($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t1236) { break 1; }
if (($addr = $l7 + 9224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1237 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1237;
F65::run(($l7 + 1568) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1238;
__storeI64($l7 + 9736, $l15);
if (($addr = $l7 + 1576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9728, $t1239);
if (($addr = $l7 + 1568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9720, $t1240);
F670::run(($l7 + 1544) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
if (($addr = $l7 + 1560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1241;
__storeI64($l7 + 9680, $l8);
if (($addr = $l7 + 1552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1242;
__storeI64($l7 + 9672, $l16);
if (($addr = $l7 + 1548) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1243 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 9668, $t1243);
if (($addr = $l7 + 1544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1244 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1244;
__storeI32($l7 + 9664, $l2);
do {
$t1245 = ($l15 < 1);
if ($t1245) { break 1; }
F64::run(($l7 + 9720) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
do {
$l12 = (int)(($l8 < -6917529027641081856));
$t1246 = ((($l12) ? (((($l8 >> 56) & 255)) & 31) : $l16) !== 7);
if ($t1246) { break 1; }
$t1247 = F21::run(($l12) ? (($l7 + 9664) & 0xFFFFFFFF) : $l2, 1059842, 7);
$l10 = (int)(($t1247 === 0));
} while (false);
do {
$t1248 = ($l8 < 1);
if ($t1248) { break 1; }
F64::run(($l7 + 9664) & 0xFFFFFFFF);
} while (false);
F65::run(($l7 + 1520) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1249 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1249;
if (($addr = $l7 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1250;
if (($addr = $l7 + 1536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1251 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1251;
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l11, $t1252);
__storeI64($l7 + 9792, $l8);
__storeI64($l7 + 9784, $l16);
__storeI64($l7 + 9776, $l15);
break 2;
} while (false);
if (($addr = $l7 + 9224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1253 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1253;
do {
do {
$t1254 = ($l11 === 1);
if ($t1254) { break 1; }
$l8 = 0;
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1255 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 0, $t1255);
break 2;
} while (false);
F65::run(($l7 + 1592) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 1592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1256;
if (($addr = $l7 + 1600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1257;
if (($addr = $l7 + 1608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1258 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1258;
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1259 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 1, $t1259);
__storeI64($l7 + 9792, $l8);
__storeI64($l7 + 9784, $l15);
__storeI64($l7 + 9776, $l11);
} while (false);
$l10 = 0;
} while (false);
F709::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF);
do {
$t1260 = ($l8 < 1);
if ($t1260) { break 1; }
F64::run(($l7 + 9776) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
if (($addr = $l7 + 8824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1261 = \ord($__bloodpdfEngineM[$addr]);
$t1262 = ($t1261 === 0);
if ($t1262) { break 10; }
if (($addr = $l7 + 8848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1263;
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1265 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1264) === 0);
if ($t1265) { break 2; }
if (($addr = $l7 + 8833) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10672, $t1266);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10679, $t1267);
$l6 = 6;
if (($addr = $l7 + 8832) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1268 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t1268;
} while (false);
$l18 = $l9;
break 10;
} while (false);
$t1269 = ($l8 < 1);
if ($t1269) { break 8; }
F64::run(($l7 + 8832) & 0xFFFFFFFF);
break 8;
} while (false);
F344::run($l2, $l11, $l15);
do {
$t1270 = ($l12 === 0);
if ($t1270) { break 1; }
break 2;
} while (false);
if (($addr = $l7 + 10679) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1271 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10655, $t1271);
if (($addr = $l7 + 10672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1272 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10648, $t1272);
if (($addr = $l7 + 10664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1273 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10640, $t1273);
if (($addr = $l7 + 10668) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1274 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 10644, $t1274);
$l47 = $l10;
$l68 = $l18;
$l16 = $l8;
$l4 = $l42;
} while (false);
if (($addr = $l7 + 8425) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 8824, $t1275);
if (($addr = $l7 + 8428) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 8827, $t1276);
if (($addr = $l7 + 8432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8831, $t1277);
if (($addr = $l7 + 8448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1278 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1278;
if (($addr = $l7 + 8440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1279 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1279;
$l6 = 4;
if (($addr = $l7 + 8424) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1280 = \ord($__bloodpdfEngineM[$addr]);
$l66 = $t1280;
if (($addr = $l7 + 8416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1281 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1281;
if (($addr = $l7 + 8408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1282;
break 7;
} while (false);
if (($addr = $l7 + 1440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1283 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1283;
$t1284 = ($l11 < 1);
if ($t1284) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
F67::run(($l7 + 1408) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, 0, $l8);
if (($addr = $l7 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1285;
__storeI64($l7 + 9736, $l11);
if (($addr = $l7 + 1416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1286 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9728, $t1286);
if (($addr = $l7 + 1408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9720, $t1287);
F65::run(($l7 + 1384) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
if (($addr = $l7 + 1400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1288;
__storeI64($l7 + 9792, $l15);
if (($addr = $l7 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9784, $t1289);
if (($addr = $l7 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9776, $t1290);
do {
$t1291 = ($l11 < 1);
if ($t1291) { break 1; }
F64::run(($l7 + 9720) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1292 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1292;
if (($addr = $l7 + 9840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1293;
$t1294 = !(($l8 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t1294) { break 1; }
F67::run(($l7 + 1360) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF, (\is_int($v64 = $l8 + 7) ? $v64 : __add64($l8, 7)), $l16);
if (($addr = $l7 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1295;
__storeI64($l7 + 9680, $l8);
if (($addr = $l7 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1296 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9672, $t1296);
if (($addr = $l7 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9664, $t1297);
do {
if (($addr = $l7 + 9848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1299 = ($t1298 < 1);
if ($t1299) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
F65::run(($l7 + 1336) & 0xFFFFFFFF, ($l7 + 9664) & 0xFFFFFFFF);
if (($addr = $l7 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1300 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1300;
__storeI64($l7 + 9624, $l11);
if (($addr = $l7 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9616, $t1301);
if (($addr = $l7 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9608, $t1302);
do {
$t1303 = ($l8 < 1);
if ($t1303) { break 1; }
F64::run(($l7 + 9664) & 0xFFFFFFFF);
} while (false);
F1080::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 9608) & 0xFFFFFFFF, $l6);
do {
$t1304 = ($l11 < 1);
if ($t1304) { break 1; }
F64::run(($l7 + 9608) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8824) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1305 = \ord($__bloodpdfEngineM[$addr]);
$t1306 = $t1305;
if ($t1306) { break 3; }
__storeI64($l7 + 9503, 0);
__storeI64($l7 + 9496, 0);
break 2;
} while (false);
do {
$t1307 = ($l11 < 1);
if ($t1307) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 9503, 0);
__storeI64($l7 + 9496, 0);
} while (false);
$l20 = 0.0;
$l2 = 0;
$l75 = -1.0;
$l12 = 0;
$l1 = 0;
$l14 = 0;
$l3 = 0;
$l17 = 0;
$l5 = 0;
$l13 = 0;
$l19 = 0.0;
$l76 = -1.0;
$l77 = -1.0;
$l22 = -1.0;
$l44 = 0;
break 2;
} while (false);
if (($addr = $l7 + 8849) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9496, $t1308);
if (($addr = $l7 + 8856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9503, $t1309);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1310 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1310;
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1311 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1311;
if (($addr = $l7 + 8894) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1312 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1312;
if (($addr = $l7 + 8892) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1313 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1313;
if (($addr = $l7 + 8890) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1314 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l17 = $t1314;
if (($addr = $l7 + 8888) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1315 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1315;
if (($addr = $l7 + 8886) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1316 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1316;
if (($addr = $l7 + 8884) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1317 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1317;
if (($addr = $l7 + 8882) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1318 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l12 = $t1318;
if (($addr = $l7 + 8880) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1319 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1319;
if (($addr = $l7 + 8848) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1320 = \ord($__bloodpdfEngineM[$addr]);
$l44 = $t1320;
$t1321 = __loadF32($l7 + 8864);
$l22 = $t1321;
$t1322 = __loadF32($l7 + 8868);
$l77 = $t1322;
$t1323 = __loadF32($l7 + 8872);
$l76 = $t1323;
$t1324 = __loadF32($l7 + 8876);
$l75 = $t1324;
} while (false);
F1053::run(($l7 + 10688) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF, $l6);
do {
$t1325 = ($l15 < 1);
if ($t1325) { break 1; }
F64::run(($l7 + 9776) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 10688) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1326 = \ord($__bloodpdfEngineM[$addr]);
$t1327 = ($t1326 === 1);
if ($t1327) { break 1; }
$l6 = 0;
break 5;
} while (false);
if (($addr = $l42) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1328 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10672, $t1328);
if (($addr = $l42 + 7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10679, $t1329);
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1330 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10664, $t1330);
if (($addr = $l18 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1331 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 10668, $t1331);
if (($addr = $l7 + 10696) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1332 = \ord($__bloodpdfEngineM[$addr]);
$l42 = $t1332;
if (($addr = $l7 + 10712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1333;
if (($addr = $l7 + 10720) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1334 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t1334;
if (($addr = $l7 + 10721) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1335 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t1335;
if (($addr = $l7 + 10728) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1336 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t1336;
if (($addr = $l7 + 10744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1337;
if (($addr = $l7 + 10752) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1338 = \ord($__bloodpdfEngineM[$addr]);
$l47 = $t1338;
if (($addr = $l7 + 10753) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1339 = \ord($__bloodpdfEngineM[$addr]);
$l68 = $t1339;
if (($addr = $l7 + 10760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1340;
if (($addr = $l7 + 10768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1341;
if (($addr = $l7 + 10776) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1342 = \ord($__bloodpdfEngineM[$addr]);
$l66 = $t1342;
if (($addr = $l43 + 7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10655, $t1343);
if (($addr = $l43) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10648, $t1344);
if (($addr = $l46 + 4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1345 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l7 + 10644, $t1345);
if (($addr = $l46) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1346 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10640, $t1346);
if (($addr = $l48 + 7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8831, $t1347);
if (($addr = $l48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8824, $t1348);
if (($addr = $l7 + 9503) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9391, $t1349);
if (($addr = $l7 + 9496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9384, $t1350);
$l6 = 2;
$l48 = $l9;
$l9 = $l44;
break 5;
} while (false);
do {
$t1351 = ($l8 < 1);
if ($t1351) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
$l6 = $l12 & 1;
$l42 = $l9;
break 4;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l9 = ((__shru64(50462976, ((($l2 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
}
} while (false);
} while (false);
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1352 = \ord($__bloodpdfEngineM[$addr]);
$t1353 = (((($t1352 + 4294967291) & 0xFFFFFFFF) & 255) < 2);
if ($t1353) { break 135; }
break 136;
} while (false);
F1063::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, 50.0);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8400, $t1354);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t1355);
if (($addr = $l7 + 5256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t1356);
if (($addr = $l7 + 5280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8408, $t1357);
if (($addr = $l7 + 5288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8416, $t1358);
if (($addr = $l7 + 5296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8424, $t1359);
__copy($__bloodpdfEngineM, ($l0 + 1136) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, 48);
$l9 = 1;
break 272;
} while (false);
$l9 = 0;
$t1360 = F63::run(1219088, $l4);
$l4 = $t1360;
$t1361 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t1361) { break 271; }
__storeI328($l0 + 3089, (($l4 < 4)) ? $l4 : 4);
$l9 = 1;
break 271;
} while (false);
F1074::run(($l7 + 1152) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 1152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1363 = ($t1362 !== 1);
if ($t1363) { break 270; }
if (($addr = $l7 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2920, $t1364);
$l9 = 1;
break 270;
} while (false);
$t1365 = F63::run(1219352, $l4);
$t1366 = $t1365;
if ($t1366 === 0) { break 143; } elseif ($t1366 === 1) { break 142; } elseif ($t1366 === 2) { break 141; } elseif ($t1366 === 3) { break 140; } elseif ($t1366 === 4) { break 139; } elseif ($t1366 === 5) { break 138; } else { break 269; }
} while (false);
$t1367 = F63::run(1220120, $l4);
$t1368 = $t1367;
if ($t1368 === 0) { break 148; } elseif ($t1368 === 1) { break 147; } elseif ($t1368 === 2) { break 146; } elseif ($t1368 === 3) { break 145; } elseif ($t1368 === 4) { break 144; } elseif ($t1368 === 5) { break 143; } else { break 268; }
} while (false);
$t1369 = F1081::run($l4);
$l4 = $t1369 & 255;
$t1370 = ($l4 === 10);
if ($t1370) { break 267; }
__storeI328($l0 + 3090, $l4);
$l9 = 1;
break 267;
} while (false);
$t1371 = F341::run($l4, 1219232);
$l2 = $t1371;
$t1372 = F341::run($l4, 1221088);
$l4 = $t1372 & 1;
__storeI328($l0 + 3093, ($l2 & 1) ? (($l4) ? 3 : 1) : (($l4) ? 2 : 0));
$l9 = 1;
break 266;
} while (false);
do {
$t1373 = F341::run($l3, 1233480);
$t1374 = (($t1373 & 1) === 0);
if ($t1374) { break 1; }
F688::run(($l7 + 8384) & 0xFFFFFFFF, $l3, 47);
$l11 = 4;
do {
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1375;
$t1376 = !((4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t1376) { break 1; }
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1377 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t1377, $l8, $t1378);
break 267;
} while (false);
do {
do {
$t1379 = (((int)(($l8 === 0))) === 0);
if ($t1379) { break 1; }
$l15 = 0;
$l4 = 0;
$l2 = 1054303;
$l9 = 0;
break 2;
} while (false);
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1380 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F65::run(($l7 + 1064) & 0xFFFFFFFF, $t1380);
$l4 = (int)(($l8 !== 1));
if (($addr = $l7 + 1080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1381 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1381;
if (($addr = $l7 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1382;
if (($addr = $l7 + 1068) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1383 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1383;
if (($addr = $l7 + 1064) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1384 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1384;
} while (false);
__storeI64($l7 + 8840, $l15);
__storeI64($l7 + 8832, $l11);
__storeI32($l7 + 8828, $l9);
__storeI32($l7 + 8824, $l2);
do {
do {
$t1385 = ($l4 === 0);
if ($t1385) { break 1; }
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1386 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F65::run(($l7 + 1040) & 0xFFFFFFFF, ($t1386 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 1056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10016, $t1387);
if (($addr = $l7 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10008, $t1388);
if (($addr = $l7 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1389 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10000, $t1389);
break 2;
} while (false);
do {
$t1390 = F1082::run(($l7 + 8824) & 0xFFFFFFFF);
$t1391 = (($t1390 & 1) === 0);
if ($t1391) { break 1; }
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1392;
__storeI64($l7 + 10016, $l11);
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10008, $t1393);
if (($addr = $l7 + 8824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10000, $t1394);
do {
$t1395 = ($l11 > 0);
if ($t1395) { break 1; }
$t1396 = ($l11 !== -5764607523034234880);
if ($t1396) { break 3; }
} while (false);
F73::run(($l7 + 10000) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 10016, 0);
__storeI64($l7 + 10008, 4);
__storeI32($l7 + 10004, 0);
__storeI32($l7 + 10000, 1054303);
} while (false);
if (($addr = $l7 + 10016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9240, $t1397);
if (($addr = $l7 + 10008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t1398);
if (($addr = $l7 + 10000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t1399);
do {
do {
$t1400 = (($l8 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t1400) { break 1; }
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1401 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F65::run(($l7 + 1016) & 0xFFFFFFFF, ($t1401 + 48) & 0xFFFFFFFF);
if (($addr = $l7 + 1032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1402 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9960, $t1402);
if (($addr = $l7 + 1024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1403 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9952, $t1403);
if (($addr = $l7 + 1016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9944, $t1404);
break 2;
} while (false);
do {
$t1405 = F1082::run(($l7 + 8824) & 0xFFFFFFFF);
$t1406 = (($t1405 & 1) === 0);
if ($t1406) { break 1; }
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1407;
__storeI64($l7 + 9960, $l11);
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1408 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9952, $t1408);
if (($addr = $l7 + 8824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9944, $t1409);
do {
$t1410 = ($l11 > 0);
if ($t1410) { break 1; }
$t1411 = ($l11 !== -5764607523034234880);
if ($t1411) { break 3; }
} while (false);
F73::run(($l7 + 9944) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 9960, 0);
__storeI64($l7 + 9952, 4);
__storeI32($l7 + 9948, 0);
__storeI32($l7 + 9944, 1054303);
} while (false);
if (($addr = $l7 + 9960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1412 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10296, $t1412);
if (($addr = $l7 + 9952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10288, $t1413);
if (($addr = $l7 + 9944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1414 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10280, $t1414);
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1415 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1415;
do {
do {
$t1416 = ($l8 !== 4);
if ($t1416) { break 1; }
F65::run(($l7 + 992) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l7 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1417 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9904, $t1417);
if (($addr = $l7 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9896, $t1418);
if (($addr = $l7 + 992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9888, $t1419);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 4, $t1420);
break 2;
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t1421);
do {
$t1422 = F1082::run(($l7 + 9224) & 0xFFFFFFFF);
$t1423 = (($t1422 & 1) === 0);
if ($t1423) { break 1; }
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1424;
__storeI64($l7 + 9904, $l8);
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1425 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9896, $t1425);
if (($addr = $l7 + 9224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9888, $t1426);
do {
$t1427 = ($l8 > 0);
if ($t1427) { break 1; }
$t1428 = ($l8 !== -5764607523034234880);
if ($t1428) { break 3; }
} while (false);
F73::run(($l7 + 9888) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 9904, 0);
__storeI64($l7 + 9896, 4);
__storeI32($l7 + 9892, 0);
__storeI32($l7 + 9888, 1054303);
} while (false);
if (($addr = $l7 + 9904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10240, $t1429);
if (($addr = $l7 + 9896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10232, $t1430);
if (($addr = $l7 + 9888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10224, $t1431);
__storeI64($l7 + 10172, 0);
__storeI32($l7 + 10168, 1097352);
__storeI64($l7 + 10180, 0);
__storeI32($l7 + 10188, 0);
F191::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1433 = ($t1432 < 1);
if ($t1433) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
F186::run(($l7 + 10168) & 0xFFFFFFFF, 1093901, 3, 4054531921);
F191::run(($l7 + 10280) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1435 = ($t1434 < 1);
if ($t1435) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
F1083::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1437 = ($t1436 < 1);
if ($t1437) { break 1; }
F64::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1084::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
__storeI64($l7 + 10116, 0);
__storeI32($l7 + 10112, 1097352);
__storeI64($l7 + 10124, 0);
__storeI32($l7 + 10132, 0);
F191::run(($l7 + 9224) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1439 = ($t1438 < 1);
if ($t1439) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
F186::run(($l7 + 10112) & 0xFFFFFFFF, 1093901, 3, 4054531921);
F191::run(($l7 + 10224) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1441 = ($t1440 < 1);
if ($t1441) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
F1083::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1443 = ($t1442 < 1);
if ($t1443) { break 1; }
F64::run(($l7 + 10112) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1084::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
do {
if (($addr = $l0 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1445 = ($t1444 < 1);
if ($t1445) { break 1; }
F64::run(($l0 + 2192) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2196, 0);
__storeI32($l0 + 2192, 1097352);
__storeI64($l0 + 2204, 0);
__storeI32($l0 + 2212, 0);
break 257;
} while (false);
F65::run(($l7 + 1112) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 1128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1446 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10072, $t1446);
if (($addr = $l7 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10064, $t1447);
if (($addr = $l7 + 1112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10056, $t1448);
do {
do {
$t1449 = F1027::run(($l7 + 10056) & 0xFFFFFFFF);
$t1450 = (((int)((($t1449 & 255) === 0))) === 0);
if ($t1450) { break 1; }
F670::run(($l7 + 1088) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
if (($addr = $l7 + 1104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1451 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1451;
__storeI64($l7 + 9848, $l8);
if (($addr = $l7 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9840, $t1452);
if (($addr = $l7 + 1088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1453 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9832, $t1453);
$t1454 = F66::run(($l7 + 9832) & 0xFFFFFFFF, 1233408);
$l4 = $t1454;
do {
$t1455 = ($l8 < 1);
if ($t1455) { break 1; }
F64::run(($l7 + 9832) & 0xFFFFFFFF);
} while (false);
$t1456 = (($l4 & 1) === 0);
if ($t1456) { break 2; }
} while (false);
F1083::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1458 = ($t1457 < 1);
if ($t1458) { break 1; }
F64::run(($l7 + 10056) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1084::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 5256) & 0xFFFFFFFF, 88);
F1084::run(($l0 + 424) & 0xFFFFFFFF);
__storeI64($l0 + 428, 0);
__storeI32($l0 + 424, 1097352);
__storeI64($l0 + 436, 0);
__storeI32($l0 + 444, 0);
__storeI64($l0 + 452, 0);
__storeI32($l0 + 448, 1097352);
__storeI64($l0 + 460, 0);
__storeI32($l0 + 468, 0);
__storeI64($l0 + 476, 0);
__storeI32($l0 + 472, 1097352);
__storeI64($l0 + 484, 0);
__storeI64($l0 + 492, 0);
__storeI64($l0 + 500, 1);
do {
if (($addr = $l0 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1460 = ($t1459 < 1);
if ($t1460) { break 1; }
F64::run(($l0 + 2192) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2196, 0);
__storeI32($l0 + 2192, 1097352);
__storeI64($l0 + 2204, 0);
__storeI32($l0 + 2212, 0);
break 257;
} while (false);
if (($addr = $l7 + 10072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1461 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9792, $t1461);
if (($addr = $l7 + 10064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1462 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9784, $t1462);
if (($addr = $l7 + 10056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1463 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9776, $t1463);
$l4 = ($l0 + 2192) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1465 = ($t1464 < 1);
if ($t1465) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 9792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1466 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t1466);
if (($addr = $l7 + 9784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1467 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t1467);
if (($addr = $l7 + 9776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t1468);
F1084::run(($l0 + 512) & 0xFFFFFFFF);
__storeI64($l0 + 516, 0);
__storeI32($l0 + 512, 1097352);
__storeI64($l0 + 524, 0);
__storeI32($l0 + 532, 0);
__storeI64($l0 + 540, 0);
__storeI32($l0 + 536, 1097352);
__storeI64($l0 + 548, 0);
__storeI32($l0 + 556, 0);
__storeI64($l0 + 564, 0);
__storeI32($l0 + 560, 1097352);
__storeI64($l0 + 572, 0);
__storeI64($l0 + 580, 0);
__storeI64($l0 + 588, 1);
F1084::run(($l0 + 424) & 0xFFFFFFFF);
__storeI64($l0 + 428, 0);
__storeI32($l0 + 424, 1097352);
__storeI64($l0 + 436, 0);
__storeI32($l0 + 444, 0);
__storeI64($l0 + 452, 0);
__storeI32($l0 + 448, 1097352);
__storeI64($l0 + 460, 0);
__storeI32($l0 + 468, 0);
__storeI64($l0 + 476, 0);
__storeI32($l0 + 472, 1097352);
__storeI64($l0 + 484, 0);
__storeI64($l0 + 492, 0);
__storeI64($l0 + 500, 1);
break 256;
} while (false);
__storeI64($l7 + 8384, 0);
__storeI64($l7 + 8392, 0);
__storeI64($l7 + 8400, 0);
F65::run(($l7 + 968) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1469;
__storeI64($l7 + 8840, $l15);
if (($addr = $l7 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1470 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1470;
__storeI64($l7 + 8832, $l16);
if (($addr = $l7 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1471 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8824, $t1471);
F670::run(($l7 + 944) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
if (($addr = $l7 + 960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1472;
__storeI64($l7 + 10296, $l8);
if (($addr = $l7 + 952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1473 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1473;
__storeI64($l7 + 10288, $l11);
if (($addr = $l7 + 948) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1474 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10284, $t1474);
if (($addr = $l7 + 944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1475 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1475;
__storeI32($l7 + 10280, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t1476 = ((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4);
if ($t1476) { break 1; }
$t1477 = __loadI32((($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t1477 === 1701736302));
} while (false);
do {
$t1478 = ($l8 < 1);
if ($t1478) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t1479 = ($l4 === 0);
if ($t1479) { break 1; }
do {
$t1480 = ($l15 < 1);
if ($t1480) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 4368, 0);
__storeI64($l7 + 4360, 0);
__storeI64($l7 + 4352, 0);
break 2;
} while (false);
$l8 = 0;
do {
$l11 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l16;
$t1481 = ($l11 !== 0);
if ($t1481) { break 1; }
$l8 = 0;
$l4 = 0;
$t1482 = ($l15 < 1);
if ($t1482) { break 3; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
$l8 = 0;
break 3;
} while (false);
$l9 = ($l7 + 5264) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t1483 = !(($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t1483) { break 1; }
if (($addr = $l7 + 8824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1484 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1485;
$l4 = (((($l15 < -6917529027641081856)) ? (($l7 + 8824) & 0xFFFFFFFF) : $t1484) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1486 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t1486;
$t1487 = ($l2 === 34);
if ($t1487) { break 2; }
$t1488 = ($l2 === 39);
if ($t1488) { break 2; }
$t1489 = ($l2 > 32);
if ($t1489) { break 3; }
$t1490 = (((((__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1) === 0);
if ($t1490) { break 3; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 6;
} while (false);
do {
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1492 = ($t1491 < 1);
if ($t1492) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1493 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1493;
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1494;
$t1495 = ($l8 === 0);
if ($t1495) { break 3; }
$t1496 = F1085::run($l4, $l8);
$t1497 = (($t1496 & 1) === 0);
if ($t1497) { break 3; }
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4368, $t1498);
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4360, $t1499);
if (($addr = $l7 + 8384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4352, $t1500);
break 7;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1501 = ($l11 !== $l8);
if ($t1501) { break 1; }
$l8 = $l11;
break 5;
} while (false);
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1502 = \ord($__bloodpdfEngineM[$addr]);
$t1503 = ($t1502 === $l2);
if ($t1503) { break 4; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
$t1504 = ($l15 < 1);
if ($t1504) { break 4; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1505;
break 6;
} while (false);
F67::run(($l7 + 920) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF, $l15, $l8);
if (($addr = $l7 + 936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9240, $t1506);
if (($addr = $l7 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t1507);
if (($addr = $l7 + 920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1508 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t1508);
F1086::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1509 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1510 = ($t1509 < 1);
if ($t1510) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1511 = \ord($__bloodpdfEngineM[$addr]);
$t1512 = ($t1511 === 0);
if ($t1512) { break 1; }
$l8 = __add64($l8, (((int)((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))))));
$t1513 = F74::run(($l7 + 8384) & 0xFFFFFFFF, 24, 4018314813);
$l4 = $t1513;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1514 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t1514);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1515 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t1515);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t1516);
continue 2;
} while (false);
break;
}
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1517 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1518 = ($t1517 < 1);
if ($t1518) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1519 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1519;
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1520;
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1521 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1521;
break 3;
} while (false);
if (($addr = $l0 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1523 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t1522, $t1523, $t1524);
if (($addr = $l7 + 4368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1525 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2184, $t1525);
if (($addr = $l7 + 4360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1526 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2176, $t1526);
if (($addr = $l7 + 4352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1527 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2168, $t1527);
$l9 = 1;
break 266;
} while (false);
$l11 = 0;
} while (false);
F1072::run($l4, $l8, $l11);
$l9 = 0;
break 264;
} while (false);
F1087::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
break 263;
} while (false);
F1088::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
break 262;
} while (false);
F1087::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
break 261;
} while (false);
F1088::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
break 260;
} while (false);
$t1528 = F1027::run($l4);
$l8 = $t1528;
$t1529 = (($l8 & 255) !== 1);
if ($t1529) { break 259; }
__storeI6432($l0 + 2992, (($l8 >> 32) & 4294967295));
$l9 = 1;
break 259;
} while (false);
$l12 = ($l0 + 1328) & 0xFFFFFFFF;
F928::run($l12, 1220752);
do {
do {
do {
do {
$t1530 = F63::run(1220776, $l4);
$t1531 = $t1530;
if ($t1531 === 0) { break 1; } elseif ($t1531 === 1) { break 2; } elseif ($t1531 === 2) { break 3; } else { break 4; }
} while (false);
__storeI64($l0 + 2864, 0);
__storeI64($l0 + 2856, 0);
__storeI64($l0 + 2024, 0);
__storeI64($l0 + 2032, 0);
__storeI328($l0 + 2040, 0);
break 56;
} while (false);
__storeI64($l0 + 2864, 4607182418800017408);
__storeI64($l0 + 2856, 4607182418800017408);
__storeI64($l0 + 2024, 0);
__storeI64($l0 + 2032, 0);
__storeI328($l0 + 2040, 0);
break 55;
} while (false);
__storeI64($l0 + 2864, 4607182418800017408);
__storeI64($l0 + 2856, 0);
__storeI64($l0 + 2024, 0);
__storeI64($l0 + 2032, 0);
__storeI328($l0 + 2040, 0);
break 54;
} while (false);
F704::run(($l7 + 8384) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1532 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1532;
$t1533 = __ltu64(-4, ((\is_int($v64 = $l16 + -4) ? $v64 : __add64($l16, -4))));
if ($t1533) { break 1; }
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1534 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1535 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t1534, $l16, $t1535);
break 9;
} while (false);
__storeI64($l7 + 8840, 0);
__storeI64($l7 + 8832, 0);
__storeI64($l7 + 8824, 0);
__storeI64($l7 + 9228, 0);
__storeI32($l7 + 9224, 1097352);
__storeI64($l7 + 9236, 0);
__storeI32($l7 + 9244, 0);
$l17 = ($l7 + 5281) & 0xFFFFFFFF;
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t1536;
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1537 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1537;
$l14 = 0;
$l8 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1538 = ($l16 === $l8);
if ($t1538) { break 1; }
F670::run(($l7 + 896) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1539 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1539;
__storeI64($l7 + 10296, $l11);
if (($addr = $l7 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1540 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1540;
__storeI64($l7 + 10288, $l15);
if (($addr = $l7 + 900) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1541 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10284, $t1541);
if (($addr = $l7 + 896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1542 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1542;
__storeI32($l7 + 10280, $l9);
$l10 = (int)(($l11 < -6917529027641081856));
$l63 = ($l10) ? (((($l11 >> 56) & 255)) & 31) : $l15;
$l15 = (\is_int($v64 = $l63 + -4) ? $v64 : __add64($l63, -4));
$t1543 = ((3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t1543) { break 6; }
$l9 = ($l10) ? (($l7 + 10280) & 0xFFFFFFFF) : $l9;
$t1544 = ($l15 & 0xFFFFFFFF);
if ($t1544 === 0) { break 2; } elseif ($t1544 === 1) { break 6; } elseif ($t1544 === 2) { break 6; } elseif ($t1544 === 3) { break 3; } else { break 2; }
} while (false);
F344::run($l1, $l16, $l70);
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1545 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1545;
$l4 = (int)(($l8 !== 0));
$t1546 = $l4;
if ($t1546) { break 4; }
$t1547 = $l14 & 255;
if ($t1547) { break 4; }
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1548 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1549 = ($t1548 < 1);
if ($t1549) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1550 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1551 = ($t1550 === 0);
if ($t1551) { break 16; }
$t1552 = __loadI6432U($l7 + 8824);
F85::run($t1552);
break 16;
} while (false);
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1553 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1554 = ($t1553 === 1869903201);
if ($t1554) { break 2; }
break 4;
} while (false);
$t1555 = F21::run($l9, 1051173, 7);
$t1556 = $t1555;
if ($t1556) { break 3; }
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
do {
$t1557 = (($l14 & 255) === 0);
if ($t1557) { break 1; }
do {
$t1558 = ($l11 < 1);
if ($t1558) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
F344::run($l1, $l16, $l70);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1559 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1560 = ($t1559 < 1);
if ($t1560) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1561 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1562 = ($t1561 === 0);
if ($t1562) { break 14; }
$t1563 = __loadI6432U($l7 + 8824);
F85::run($t1563);
break 14;
} while (false);
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1564 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($t1564 !== 0));
$l3 = 0;
do {
$t1565 = ($l63 !== 7);
if ($t1565) { break 1; }
$t1566 = F21::run($l9, 1051173, 7);
$l3 = ($t1566) ? 0 : 9;
} while (false);
$l2 = $l4 | $l2;
$l21 = 0.0;
$l14 = 1;
$l19 = 0.0;
$t1567 = ($l11 < 1);
if ($t1567) { continue 5; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
$l19 = 0.0;
continue 5;
} while (false);
do {
do {
do {
do {
$t1568 = $l4;
if ($t1568) { break 1; }
__storeI64($l0 + 2856, 4607182418800017408);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1569;
break 2;
} while (false);
if (($addr = $l7 + 8824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1570 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1570;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1571 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2856, $t1571);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1572;
$t1573 = ($l8 === 1);
if ($t1573) { break 1; }
$t1574 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$l20 = $t1574;
$t1575 = (((int)(($l11 === 0))) === 0);
if ($t1575) { break 2; }
break 3;
} while (false);
do {
$t1576 = (((int)(($l11 === 0))) === 0);
if ($t1576) { break 1; }
$l20 = 1.0;
break 3;
} while (false);
$l20 = 1.0;
if (($addr = $l7 + 8824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1577 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1577;
} while (false);
F85::run($l4);
} while (false);
__storeF64($l0 + 2864, $l20);
do {
do {
$t1578 = $l14 & 255;
if ($t1578) { break 1; }
$l19 = 0.0;
$l3 = 2;
$l21 = 0.0;
break 2;
} while (false);
if (($addr = $l7 + 10171) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1579 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 5259, $t1579);
if (($addr = $l7 + 10168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1580 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 5256, $t1580);
} while (false);
__storeI328($l0 + 2040, $l3);
__storeF64($l0 + 2032, $l19);
__storeF64($l0 + 2024, $l21);
if (($addr = $l7 + 5256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1581 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 2041, $t1581);
if (($addr = $l7 + 5259) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1582 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 2044, $t1582);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1583 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1583;
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1584 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1585 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1584) === 0);
if ($t1585) { break 1; }
F932::run($l12, 1220752, ($l7 + 9224) & 0xFFFFFFFF, $l6);
$t1586 = ($l8 < 1);
if ($t1586) { break 58; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
break 58;
} while (false);
$t1587 = ($l8 < 1);
if ($t1587) { break 57; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
break 57;
} while (false);
F889::run(($l7 + 880) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
if (($addr = $l7 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1588 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1588;
if (($addr = $l7 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1589 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1589;
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1590 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1591 = ($t1590 < 1);
if ($t1591) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l63 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t1592 = ($l15 !== 1);
if ($t1592) { break 2; }
do {
$l20 = \unpack('e', \pack('q', $l11))[1];
$t1593 = (((((int)(($l20 < (0.0)))) | $l2) & 1) === 0);
if ($t1593) { break 1; }
F344::run($l1, $l16, $l70);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1594 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1595 = ($t1594 < 1);
if ($t1595) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1597 = ($t1596 === 0);
if ($t1597) { break 12; }
$t1598 = __loadI6432U($l7 + 8824);
F85::run($t1598);
break 12;
} while (false);
do {
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1600 = ((1 ^ \PHP_INT_MIN) < ($t1599 ^ \PHP_INT_MIN));
if ($t1600) { break 1; }
$t1601 = F74::run(($l7 + 8824) & 0xFFFFFFFF, 8, 1969480345);
__storeI64($t1601, $l11);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 0;
continue 2;
} while (false);
break;
}
do {
$t1602 = $l14 & 255;
if ($t1602) { break 1; }
$l21 = 0.0;
$l14 = 1;
$l19 = 0.0;
$l3 = 1;
$l8 = $l63;
$l2 = 1;
$t1603 = ($l20 == (0.0));
if ($t1603) { continue 3; }
F344::run($l1, $l16, $l70);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1604 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1605 = ($t1604 < 1);
if ($t1605) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1606 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1607 = ($t1606 === 0);
if ($t1607) { break 11; }
$t1608 = __loadI6432U($l7 + 8824);
F85::run($t1608);
break 11;
} while (false);
F344::run($l1, $l16, $l70);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1609 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1610 = ($t1609 < 1);
if ($t1610) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1611 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1612 = ($t1611 === 0);
if ($t1612) { break 10; }
$t1613 = __loadI6432U($l7 + 8824);
F85::run($t1613);
break 10;
} while (false);
F1052::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6, 1);
do {
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1614 = \ord($__bloodpdfEngineM[$addr]);
$t1615 = ($t1614 === 1);
if ($t1615) { break 1; }
F344::run($l1, $l16, $l70);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1616 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1617 = ($t1616 < 1);
if ($t1617) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1619 = ($t1618 === 0);
if ($t1619) { break 10; }
$t1620 = __loadI6432U($l7 + 8824);
F85::run($t1620);
break 10;
} while (false);
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1621 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10112, $t1621);
if (($addr = $l17 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1622 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10115, $t1622);
do {
$t1623 = (($l14 & 255) === 0);
if ($t1623) { break 1; }
F344::run($l1, $l16, $l70);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1624 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1625 = ($t1624 < 1);
if ($t1625) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1626 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1627 = ($t1626 === 0);
if ($t1627) { break 10; }
$t1628 = __loadI6432U($l7 + 8824);
F85::run($t1628);
break 10;
} while (false);
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1629 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t1629;
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1630 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1630;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1631 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t1631;
if (($addr = $l7 + 10112) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1632 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10168, $t1632);
if (($addr = $l7 + 10115) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1633 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10171, $t1633);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1634 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10224, $t1634);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10232, $t1635);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1636 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1636;
__storeI64($l7 + 10240, $l8);
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1637 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1637;
do {
do {
$t1638 = ($l8 > 0);
if ($t1638) { break 1; }
$t1639 = ($l8 !== -5764607523034234880);
if ($t1639) { break 2; }
} while (false);
F73::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
$l4 = (int)(($l11 !== 0));
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1641 = ($t1640 < 1);
if ($t1641) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
$l2 = $l4 | $l2;
if (($addr = $l7 + 10240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9240, $t1642);
if (($addr = $l7 + 10232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1643 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t1643);
if (($addr = $l7 + 10224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t1644);
$l14 = 1;
$l8 = $l63;
continue 1;
}
} while (false);
if (($addr = $l0 + 3074) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1645 = \ord($__bloodpdfEngineM[$addr]);
$t1646 = F885::run($l4);
$l4 = $t1646 & 255;
__storeI328($l0 + 3074, (($l4 === 9)) ? $t1645 : $l4);
$l9 = 1;
break 257;
} while (false);
if (($addr = $l0 + 3073) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1647 = \ord($__bloodpdfEngineM[$addr]);
$t1648 = F1089::run($l4);
$l4 = $t1648 & 255;
__storeI328($l0 + 3073, (($l4 === 8)) ? $t1647 : $l4);
$l9 = 1;
break 256;
} while (false);
$t1649 = F61::run($l4);
$l4 = $t1649 & 255;
$t1650 = ($l4 === 12);
if ($t1650) { break 255; }
__storeI328($l0 + 3072, $l4);
$l9 = 1;
break 255;
} while (false);
F704::run(($l7 + 4584) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 4584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1651 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1651;
if (($addr = $l7 + 4592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1652 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1652;
$t1653 = __ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : __add64($l11, -3))), -2);
if ($t1653) { break 144; }
$l12 = 0;
$l8 = 0;
if (($addr = $l7 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1654;
$l1 = 0;
$l2 = 0;
$l9 = 0;
break 143;
} while (false);
$t1655 = F63::run(1219160, $l4);
$t1656 = $t1655;
if ($t1656 === 0) { break 146; } elseif ($t1656 === 1) { break 145; } elseif ($t1656 === 2) { break 144; } else { break 253; }
} while (false);
$t1657 = F63::run(1219664, $l4);
$t1658 = $t1657;
if ($t1658 === 0) { break 149; } elseif ($t1658 === 1) { break 148; } elseif ($t1658 === 2) { break 147; } elseif ($t1658 === 3) { break 146; } else { break 252; }
} while (false);
F704::run(($l7 + 5256) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1659 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t1659;
$t1660 = ($l16 !== 0);
if ($t1660) { break 1; }
if (($addr = $l7 + 5256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1661 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1662 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t1661, 0, $t1662);
break 2;
} while (false);
__storeI64($l7 + 8388, 0);
__storeI32($l7 + 8384, 1097352);
__storeI64($l7 + 8396, 0);
__storeI32($l7 + 8404, 0);
__storeI64($l7 + 8828, 0);
__storeI32($l7 + 8824, 1097352);
__storeI64($l7 + 8836, 0);
__storeI32($l7 + 8844, 0);
__storeI64($l7 + 9228, 0);
__storeI32($l7 + 9224, 1097352);
__storeI64($l7 + 9236, 0);
__storeI32($l7 + 9244, 0);
$l12 = ($l7 + 10616) & 0xFFFFFFFF;
$l10 = (($l7 + 8824) & 0xFFFFFFFF) | 4;
$l14 = (($l7 + 8384) & 0xFFFFFFFF) | 4;
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1663 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t1663;
$l11 = $l16;
if (($addr = $l7 + 5256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1664 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1664;
$l4 = $l3;
$l6 = 0;
$l1 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t1665 = ($l11 === 0);
if ($t1665) { break 1; }
F670::run(($l7 + 840) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1666 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1666;
__storeI64($l7 + 10296, $l8);
if (($addr = $l7 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1667 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1667;
__storeI64($l7 + 10288, $l15);
if (($addr = $l7 + 844) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1668 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10284, $t1668);
if (($addr = $l7 + 840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1669 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1669;
__storeI32($l7 + 10280, $l2);
do {
$l9 = (int)(($l8 < -6917529027641081856));
$l15 = __add64((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15), -6);
$t1670 = ((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t1670) { break 1; }
$l2 = ($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2;
do {
do {
$t1671 = ($l15 & 0xFFFFFFFF);
if ($t1671 === 0) { break 2; } elseif ($t1671 === 1) { break 1; } else { break 2; }
} while (false);
$t1672 = F21::run($l2, 1058985, 7);
$t1673 = $t1672;
if ($t1673) { break 2; }
$l6 = 0;
$t1674 = ($l8 < 1);
if ($t1674) { break 8; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
break 8;
} while (false);
$t1675 = F21::run($l2, 1058999, 6);
$t1676 = ($t1675 === 0);
if ($t1676) { break 6; }
} while (false);
do {
$t1677 = F66::run(($l7 + 10280) & 0xFFFFFFFF, 1239856);
$t1678 = (($t1677 & 1) === 0);
if ($t1678) { break 1; }
do {
$t1679 = ($l8 < 1);
if ($t1679) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
F708::run(($l7 + 816) & 0xFFFFFFFF, $l4, 0);
if (($addr = $l7 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1680 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1680;
__storeI64($l7 + 10240, $l8);
if (($addr = $l7 + 824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1681 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1681;
__storeI64($l7 + 10232, $l15);
if (($addr = $l7 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1682 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10224, $t1682);
do {
$t1683 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0);
if ($t1683) { break 1; }
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1684 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1685 = ($t1684 < 1);
if ($t1685) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 10240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9240, $t1686);
if (($addr = $l7 + 10232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1687 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t1687);
if (($addr = $l7 + 10224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1688 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t1688);
break 8;
} while (false);
do {
$t1689 = ($l8 < 1);
if ($t1689) { break 1; }
F64::run(($l7 + 10224) & 0xFFFFFFFF);
} while (false);
F344::run($l3, $l16, $l63);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1690 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1691 = ($t1690 < 1);
if ($t1691) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1692 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1693 = ($t1692 < 1);
if ($t1693) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1694 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1695 = ($t1694 < 1);
if ($t1695) { break 9; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 9;
} while (false);
F709::run(($l7 + 10608) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 10608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1696 = \ord($__bloodpdfEngineM[$addr]);
$t1697 = ($t1696 === 0);
if ($t1697) { break 4; }
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1698 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1699 = ($t1698 < 1);
if ($t1699) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1700 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1701 = ($t1700 >= 1);
if ($t1701) { break 2; }
break 3;
} while (false);
F344::run($l3, $l16, $l63);
__storeI328($l0 + 3068, $l1);
$l4 = ($l0 + 1976) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1702 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1703 = ($t1702 < 1);
if ($t1703) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t1704);
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1705 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t1705);
if (($addr = $l7 + 8384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1706 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t1706);
$l4 = ($l0 + 2624) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1707 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1708 = ($t1707 < 1);
if ($t1708) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1709 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t1709);
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1710 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t1710);
if (($addr = $l7 + 8824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t1711);
$l9 = 1;
__storeI328($l0 + 3069, $l6 & 1);
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1712 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1713 = ($t1712 < 1);
if ($t1713) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1714 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t1714);
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1715 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t1715);
if (($addr = $l7 + 9224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1716 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t1716);
break 257;
} while (false);
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1717 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8400, $t1717);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1718 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t1718);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1719 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t1719);
do {
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1720 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1721 = ($t1720 < 1);
if ($t1721) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI32($l10 + 16, 0);
__storeI32($l7 + 8824, 1097352);
$l1 = 20;
break 3;
} while (false);
$t1722 = F1090::run(($l7 + 10280) & 0xFFFFFFFF);
$l1 = $t1722 & 255;
do {
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1723 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1724 = ($t1723 < 1);
if ($t1724) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
do {
$t1725 = ($l1 === 21);
if ($t1725) { break 1; }
do {
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1726 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1727 = ($t1726 < 1);
if ($t1727) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI32($l14 + 16, 0);
__storeI32($l7 + 8384, 1097352);
do {
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1728 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1729 = ($t1728 < 1);
if ($t1729) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI32($l10 + 16, 0);
__storeI32($l7 + 8824, 1097352);
break 3;
} while (false);
do {
$t1730 = F341::run($l4, 1235688);
$t1731 = $t1730 & 1;
if ($t1731) { break 1; }
do {
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1732 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1733 = ($t1732 < 1);
if ($t1733) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI32($l14 + 16, 0);
__storeI32($l7 + 8384, 1097352);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1734 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10168, $t1734);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1735 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10176, $t1735);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1736 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1736;
__storeI64($l7 + 10184, $l8);
do {
do {
$t1737 = ($l8 > 0);
if ($t1737) { break 1; }
$t1738 = ($l8 !== -5764607523034234880);
if ($t1738) { break 2; }
} while (false);
F73::run(($l7 + 10168) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1739 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1740 = ($t1739 < 1);
if ($t1740) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 10184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1741 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8840, $t1741);
if (($addr = $l7 + 10176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1742 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8832, $t1742);
if (($addr = $l7 + 10168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1743 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8824, $t1743);
$l1 = 4;
break 3;
} while (false);
F344::run($l3, $l16, $l63);
do {
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1744 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1745 = ($t1744 < 1);
if ($t1745) { break 1; }
F64::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1746 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1747 = ($t1746 < 1);
if ($t1747) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1748 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1749 = ($t1748 < 1);
if ($t1749) { break 4; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 4;
} while (false);
$l6 = 1;
$t1750 = ($l8 < 1);
if ($t1750) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
break 250;
} while (false);
$t1751 = F63::run(1220192, $l4);
$t1752 = $t1751;
if ($t1752 === 0) { break 148; } elseif ($t1752 === 1) { break 147; } else { break 249; }
} while (false);
F709::run(($l7 + 4632) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 4632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1753 = \ord($__bloodpdfEngineM[$addr]);
$t1754 = ($t1753 === 0);
if ($t1754) { break 148; }
__storeI328($l0 + 3068, 20);
$l4 = ($l0 + 1976) & 0xFFFFFFFF;
$l2 = ($l7 + 4640) & 0xFFFFFFFF;
if (($addr = $l0 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1755 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1756 = ($t1755 >= 1);
if ($t1756) { break 149; }
break 150;
} while (false);
$t1757 = F63::run(1219112, $l4);
$t1758 = $t1757;
if ($t1758 === 0) { break 153; } elseif ($t1758 === 1) { break 152; } elseif ($t1758 === 2) { break 151; } else { break 247; }
} while (false);
$t1759 = ($l11 !== 9);
if ($t1759) { break 153; }
$t1760 = F21::run($l14, 1055681, 9);
__storeI328($l0 + 3062, (int)(($t1760 === 0)));
$l4 = 0;
break 154;
} while (false);
$l9 = 0;
$t1761 = F63::run(1219568, $l4);
$l4 = $t1761;
$t1762 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t1762) { break 245; }
__storeI328($l0 + 3106, (($l4 < 5)) ? $l4 : 5);
$l9 = 1;
break 245;
} while (false);
$t1763 = F63::run(1219544, $l4);
$t1764 = $t1763;
if ($t1764 === 0) { break 155; } elseif ($t1764 === 1) { break 154; } else { break 244; }
} while (false);
$l9 = 0;
$t1765 = F63::run(1219208, $l4);
$l4 = $t1765;
$t1766 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t1766) { break 243; }
__storeI328($l0 + 3098, (($l4 < 6)) ? $l4 : 6);
$l9 = 1;
break 243;
} while (false);
$t1767 = F63::run(1220072, $l4);
$t1768 = $t1767;
if ($t1768 === 0) { break 156; } elseif ($t1768 === 1) { break 155; } else { break 242; }
} while (false);
$t1769 = ($l11 === 4);
if ($t1769) { break 156; }
$t1770 = ($l11 !== 9);
if ($t1770) { break 157; }
$t1771 = F21::run($l14, 1051026, 9);
$t1772 = $t1771;
if ($t1772) { break 157; }
$l9 = 1;
__storeI328($l0 + 3100, 1);
__storeI64($l0 + 2936, 0);
__storeI64($l0 + 2944, 0);
break 241;
} while (false);
$t1773 = F1091::run($l4);
$l4 = $t1773 & 255;
$t1774 = ($l4 === 5);
if ($t1774) { break 240; }
__storeI328($l0 + 3099, $l4);
$l9 = 1;
break 240;
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1775 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1776 = F1092::run($l3, $t1775);
$l8 = $t1776;
$t1777 = (($l8 & 255) !== 1);
if ($t1777) { break 239; }
$l9 = 1;
__storeI328($l0 + 3019, 1);
__storeI6432($l0 + 3020, (($l8 >> 8) & 72057594037927935));
break 239;
} while (false);
F704::run(($l7 + 8384) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 8384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1778 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t1778;
do {
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1779 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t1779;
$t1780 = ($l63 !== 0);
if ($t1780) { break 1; }
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1781 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l17, 0, $t1781);
break 239;
} while (false);
$l10 = 0;
$l20 = 0.0;
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1782 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t1782;
$l11 = $l63;
$l4 = $l17;
$l12 = 0;
$l19 = 0.0;
$l5 = 0;
$l13 = 0;
$l1 = 0;
$l14 = 0;
$l3 = 0;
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
$t1783 = ($l11 === 0);
if ($t1783) { break 1; }
F670::run(($l7 + 768) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1784 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1784;
__storeI64($l7 + 8840, $l8);
if (($addr = $l7 + 776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1785 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1785;
__storeI64($l7 + 8832, $l15);
if (($addr = $l7 + 772) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1786 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 8828, $t1786);
if (($addr = $l7 + 768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1787 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1787;
__storeI32($l7 + 8824, $l2);
$l9 = (int)(($l8 < -6917529027641081856));
$l2 = ($l9) ? (($l7 + 8824) & 0xFFFFFFFF) : $l2;
$l16 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15;
$l15 = (\is_int($v64 = $l16 + -4) ? $v64 : __add64($l16, -4));
$t1788 = ((8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t1788) { break 6; }
$t1789 = ($l15 & 0xFFFFFFFF);
if ($t1789 === 0) { break 5; } elseif ($t1789 === 1) { break 6; } elseif ($t1789 === 2) { break 6; } elseif ($t1789 === 3) { break 6; } elseif ($t1789 === 4) { break 4; } elseif ($t1789 === 5) { break 2; } elseif ($t1789 === 6) { break 6; } elseif ($t1789 === 7) { break 6; } elseif ($t1789 === 8) { break 3; } else { break 5; }
} while (false);
F344::run($l17, $l63, $l70);
__storeI328($l0 + 3099, $l10);
__storeI328($l0 + 3061, $l1 & 1);
__storeI328($l0 + 3060, $l14 & 1);
__storeI328($l0 + 3059, $l3 & 1);
__storeI32($l0 + 3020, $l13);
__storeI328($l0 + 3019, $l5);
__storeI328($l0 + 3100, $l12 & 1);
__storeF64($l0 + 2936, $l19);
__storeF64($l0 + 2944, $l20);
break 237;
} while (false);
$t1790 = F21::run($l2, 1058069, 9);
$t1791 = $t1790;
if ($t1791) { break 4; }
$l3 = 1;
$t1792 = ($l8 < 1);
if ($t1792) { break 6; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 6;
} while (false);
$t1793 = F21::run($l2, 1056551, 12);
$t1794 = $t1793;
if ($t1794) { break 3; }
$l14 = 1;
$t1795 = ($l8 < 1);
if ($t1795) { break 5; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 5;
} while (false);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1796 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1797 = ($t1796 !== 7308895159765530223);
if ($t1797) { break 2; }
$l1 = 1;
$t1798 = ($l8 < 1);
if ($t1798) { break 4; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1799 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1800 = ($t1799 === 1701736302);
if ($t1800) { break 2; }
} while (false);
do {
do {
$t1801 = F1091::run(($l7 + 8824) & 0xFFFFFFFF);
$l9 = $t1801 & 255;
$t1802 = ($l9 === 5);
if ($t1802) { break 1; }
$t1803 = ($l8 < 1);
if ($t1803) { break 2; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = 0;
do {
do {
do {
do {
$t1804 = ($l16 === 4);
if ($t1804) { break 1; }
$t1805 = ($l16 !== 9);
if ($t1805) { break 2; }
$t1806 = F21::run($l2, 1051026, 9);
$l9 = (int)(($t1806 === 0));
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1807 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1808 = ($t1807 !== 1869903201);
if ($t1808) { break 1; }
$l12 = 0;
$l20 = 0.0;
$t1809 = ($l8 < 1);
if ($t1809) { break 2; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t1810 = ($l8 < 1);
if ($t1810) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$t1811 = ($l9 === 0);
if ($t1811) { break 2; }
$l20 = 0.0;
$l12 = 1;
} while (false);
$l19 = 0.0;
break 4;
} while (false);
do {
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1812 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1813 = F1092::run($l4, $t1812);
$l8 = $t1813;
$t1814 = (($l8 & 255) !== 1);
if ($t1814) { break 1; }
$l13 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l5 = 1;
break 4;
} while (false);
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
do {
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1815 = \ord($__bloodpdfEngineM[$addr]);
$t1816 = ($t1815 !== 1);
if ($t1816) { break 1; }
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1817 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t1817;
$l12 = 0;
$l19 = 0.0;
do {
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1818 = \ord($__bloodpdfEngineM[$addr]);
$t1819 = ($t1818 + 4294967295) & 0xFFFFFFFF;
if ($t1819 === 0) { break 1; } elseif ($t1819 === 1) { break 5; } else { break 2; }
} while (false);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1820 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t1820;
$l20 = 0.0;
break 4;
} while (false);
F344::run($l17, $l63, $l70);
break 237;
} while (false);
$l10 = $l9;
break 2;
} while (false);
$l1 = 0;
do {
$t1821 = ($l8 < 1);
if ($t1821) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$l14 = 0;
$l3 = 0;
} while (false);
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t1822 = F63::run(1219424, $l4);
$l4 = $t1822;
$t1823 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) <= __s32(4294967295));
if ($t1823) { break 156; }
__storeI328($l0 + 2568, 0);
__storeI64($l0 + 2560, 0);
__storeI64($l0 + 2552, 0);
__storeI328($l0 + 3058, (($l4 < 7)) ? $l4 : 7);
$l9 = 1;
break 237;
} while (false);
F889::run(($l7 + 752) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1824 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1825 = ($t1824 !== 1);
if ($t1825) { break 156; }
if (($addr = $l7 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1826 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1826;
$t1827 = (((int)(((\unpack('e', \pack('q', $l8))[1]) >= (0.0)))) === 0);
if ($t1827) { break 236; }
__storeI328($l0 + 3057, 0);
__storeI64($l0 + 2848, $l8);
break 227;
} while (false);
F704::run(($l7 + 4696) & 0xFFFFFFFF, $l4);
$l20 = 0.0;
$l4 = 0;
$l16 = 0;
if (($addr = $l7 + 4712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1828 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t1828;
if (($addr = $l7 + 4704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1829 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1829;
if (($addr = $l7 + 4696) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1830 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t1830;
$l1 = 0;
$l19 = 0.0;
$l10 = 0;
break 157;
} while (false);
$l9 = 0;
$t1831 = F63::run(1219784, $l4);
$l2 = $t1831;
$t1832 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0));
if ($t1832) { break 234; }
$l4 = 0;
$t1833 = $l2;
if ($t1833 === 0) { break 166; } elseif ($t1833 === 1) { break 165; } elseif ($t1833 === 2) { break 164; } elseif ($t1833 === 3) { break 163; } elseif ($t1833 === 4) { break 162; } elseif ($t1833 === 5) { break 161; } elseif ($t1833 === 6) { break 160; } elseif ($t1833 === 7) { break 159; } else { break 158; }
} while (false);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1834 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1835 = F1026::run($l0, $l3, $t1834, $l6);
$l9 = $t1835;
break 233;
} while (false);
F705::run(($l7 + 5256) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1836 = \ord($__bloodpdfEngineM[$addr]);
$t1837 = ($t1836 !== 1);
if ($t1837) { break 232; }
if (($addr = $l7 + 5264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1838 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t1838;
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1839 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2952, $t1839);
__storeI328($l0 + 3049, $l4);
break 223;
} while (false);
$t1840 = F383::run(1219808, $l4);
$t1841 = (($t1840 & 1) === 0);
if ($t1841) { break 165; }
if (($addr = $l1 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1842 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t1843 = F1023::run($l3, $t1842);
__storeI3216($l0 + 3012, $t1843);
break 222;
} while (false);
F693::run(($l7 + 688) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1844 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1845 = ($t1844 !== 1);
if ($t1845) { break 230; }
if (($addr = $l7 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1846 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2808, $t1846);
break 221;
} while (false);
F1025::run(($l7 + 4720) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 4728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1847 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1848 = ($t1847 === 0);
if ($t1848) { break 164; }
if (($addr = $l0 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1849 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1850 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1851 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t1849, $t1850, $t1851);
if (($addr = $l7 + 4736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1852 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1968, $t1852);
if (($addr = $l7 + 4728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1853 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1960, $t1853);
if (($addr = $l7 + 4720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1854 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1952, $t1854);
break 220;
} while (false);
if (($addr = $l1 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1855 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t1856 = F1022::run($l0, $l3, $l6, $t1855);
$l9 = $t1856;
break 228;
} while (false);
F704::run(($l7 + 8824) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1857 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1857;
if (($addr = $l7 + 8824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1858 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1858;
do {
do {
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1859 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1859;
$t1860 = (($l11 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t1860) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1861 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1861;
__storeI64($l7 + 8400, $l15);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1862 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t1862);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1863 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t1863);
do {
do {
$t1864 = ($l15 > 0);
if ($t1864) { break 1; }
$t1865 = ($l15 !== -5764607523034234880);
if ($t1865) { break 2; }
} while (false);
F73::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$l2 = ((($l7 + 10560) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
F186::run(($l7 + 8384) & 0xFFFFFFFF, 1093912, 1, 3247544739);
$l9 = ($l4 + 24) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1866 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1867 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l15 = $t1867;
$t1868 = $l9;
$l9 = (int)(($l15 < -6917529027641081856));
$t1869 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
F92::run(($l7 + 8384) & 0xFFFFFFFF, ($l9) ? $t1868 : $t1866, ($l9) ? (((($l15 >> 56) & 255)) & 31) : $t1869, 3247544739);
F344::run($l4, $l11, $l8);
F1063::run(($l7 + 10560) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, $l6, 50.0);
$l4 = ($l7 + 10560) & 0xFFFFFFFF;
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1870 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1871 = ($t1870 < 1);
if ($t1871) { break 2; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = ((($l7 + 10512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
F344::run($l4, $l11, $l8);
F1063::run(($l7 + 10512) & 0xFFFFFFFF, $l3, $l6, 50.0);
$l4 = ($l7 + 10512) & 0xFFFFFFFF;
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1872 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5272, $t1872);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1873 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5264, $t1873);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1874 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5256, $t1874);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1875 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5280, $t1875);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1876 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5288, $t1876);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1877 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5296, $t1877);
__copy($__bloodpdfEngineM, ($l0 + 1184) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF, 48);
break 218;
} while (false);
$t1878 = ($l11 === 4);
if ($t1878) { break 164; }
break 165;
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1879 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3119) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1880 = \ord($__bloodpdfEngineM[$addr]);
$t1881 = F1062::run($l3, $t1879, $t1880);
$l8 = $t1881;
$t1882 = (($l8 & 255) !== 1);
if ($t1882) { break 225; }
__storeI6432($l0 + 3024, (($l8 >> 8) & 72057594037927935));
break 216;
} while (false);
F1080::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1883 = \ord($__bloodpdfEngineM[$addr]);
$t1884 = ($t1883 !== 1);
if ($t1884) { break 224; }
__copy($__bloodpdfEngineM, ($l7 + 4768) & 0xFFFFFFFF, ($l7 + 5264) & 0xFFFFFFFF, 64);
__copy($__bloodpdfEngineM, ($l0 + 760) & 0xFFFFFFFF, ($l7 + 4768) & 0xFFFFFFFF, 64);
break 215;
} while (false);
$t1885 = F66::run($l4, 1220024);
$t1886 = $t1885 & 1;
if ($t1886) { break 171; }
break 172;
} while (false);
$t1887 = F887::run($l4, 1246584);
$t1888 = $t1887 & 1;
if ($t1888) { break 197; }
F889::run(($l7 + 144) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1889 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1890 = ($t1889 !== 1);
if ($t1890) { break 222; }
if (($addr = $l7 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1891 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1892 = F372::run(\unpack('e', \pack('q', $t1891))[1], 0.0, 1.0);
__storeF64($l0 + 2792, $t1892);
break 213;
} while (false);
F704::run(($l7 + 5088) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 5088) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1893 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1893;
if (($addr = $l7 + 5096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1894 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1894;
$t1895 = !__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : __add64($l8, -3))), -2);
if ($t1895) { break 200; }
if (($addr = $l7 + 5104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1896 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t1896);
break 221;
} while (false);
$t1897 = F63::run(1219496, $l4);
$t1898 = $t1897;
if ($t1898 === 0) { break 201; } elseif ($t1898 === 1) { break 200; } else { break 220; }
} while (false);
$t1899 = F63::run(1219472, $l4);
$l4 = $t1899;
$t1900 = ($l11 === 12);
if ($t1900) { break 205; }
$t1901 = ($l11 === 19);
if ($t1901) { break 204; }
break 206;
} while (false);
$t1902 = ($l11 !== 7);
if ($t1902) { break 218; }
$t1903 = F21::run($l14, 1059118, 7);
$t1904 = $t1903;
if ($t1904) { break 218; }
} while (false);
__storeI328($l0 + 3056, (int)(($l11 !== 4)));
break 216;
} while (false);
$t1905 = F21::run($l14, 1060012, 13);
$t1906 = $t1905;
if ($t1906) { break 216; }
__storeI328($l0 + 3054, 0);
break 215;
} while (false);
do {
do {
do {
do {
do {
do {
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1907 = \ord($__bloodpdfEngineM[$addr]);
$t1908 = ($t1907 + 4294967181) & 0xFFFFFFFF;
if ($t1908 === 0) { break 2; } elseif ($t1908 === 1) { break 221; } elseif ($t1908 === 2) { break 221; } elseif ($t1908 === 3) { break 1; } else { break 221; }
} while (false);
$t1909 = __loadI328U((($l14 + 9) & 0xFFFFFFFF));
$l4 = $t1909;
$t1910 = ($l4 === 108);
if ($t1910) { break 3; }
$t1911 = ($l4 !== 114);
if ($t1911) { break 220; }
$t1912 = F21::run($l14, 1055411, 11);
$t1913 = ($t1912 === 0);
if ($t1913) { break 2; }
break 220;
} while (false);
$t1914 = __loadI328U((($l14 + 9) & 0xFFFFFFFF));
$l4 = $t1914;
$t1915 = ($l4 === 108);
if ($t1915) { break 3; }
$t1916 = ($l4 !== 114);
if ($t1916) { break 219; }
$t1917 = F21::run($l14, 1055399, 11);
$t1918 = $t1917;
if ($t1918) { break 219; }
} while (false);
$l9 = 1;
__storeI328($l0 + 3054, 1);
break 218;
} while (false);
$t1919 = F21::run($l14, 1053439, 11);
$t1920 = $t1919;
if ($t1920) { break 217; }
break 2;
} while (false);
$t1921 = F21::run($l14, 1053427, 11);
$t1922 = $t1921;
if ($t1922) { break 216; }
} while (false);
__storeI328($l0 + 3054, 2);
break 214;
} while (false);
$t1923 = F383::run(1219928, $l4);
$t1924 = (($t1923 & 1) === 0);
if ($t1924) { break 214; }
do {
do {
$t1925 = ($l11 !== 9);
if ($t1925) { break 1; }
$l4 = 1;
$t1926 = F21::run($l14, 1052037, 9);
$t1927 = ($t1926 === 0);
if ($t1927) { break 2; }
$t1928 = F21::run($l14, 1054809, 9);
$t1929 = ($t1928 === 0);
if ($t1929) { break 2; }
} while (false);
$l4 = 0;
} while (false);
__storeI328($l0 + 3042, $l4);
break 213;
} while (false);
do {
do {
do {
do {
$t1930 = ($l11 !== 4);
if ($t1930) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1931 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1932 = ($t1931 === 1701736302);
if ($t1932) { break 2; }
} while (false);
$t1933 = F341::run($l4, 1221584);
$t1934 = (($t1933 & 1) === 0);
if ($t1934) { break 216; }
$t1935 = ($l11 !== 4);
if ($t1935) { break 2; }
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1936 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1937 = ($t1936 !== 1701736302);
if ($t1937) { break 1; }
__storeI64($l7 + 3420, 0);
__storeI32($l7 + 3416, 1097352);
__storeI64($l7 + 3428, 0);
__storeI32($l7 + 3436, 0);
break 2;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1938 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1938;
__storeI64($l7 + 3432, $l11);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1939 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3424, $t1939);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1940 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3416, $t1940);
do {
$t1941 = ($l11 > 0);
if ($t1941) { break 1; }
$t1942 = ($l11 !== -5764607523034234880);
if ($t1942) { break 2; }
} while (false);
F73::run(($l7 + 3416) & 0xFFFFFFFF);
} while (false);
$l2 = ($l0 + 1856) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1943 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1944 = ($t1943 < 1);
if ($t1944) { break 1; }
F64::run($l2);
} while (false);
if (($addr = $l7 + 3432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1945 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t1945);
if (($addr = $l7 + 3424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1946 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t1946);
if (($addr = $l7 + 3416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1947 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t1947);
$l9 = 1;
$t1948 = ($l8 !== 4);
if ($t1948) { break 213; }
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1949 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1950 = ($t1949 !== 1802723693);
if ($t1950) { break 213; }
$t1951 = F341::run($l4, 1220000);
__storeI328($l0 + 3042, $t1951 & 1);
break 212;
} while (false);
__storeI64($l7 + 3528, 0);
__storeI64($l7 + 3520, 0);
__storeI64($l7 + 3512, 0);
F688::run(($l7 + 3488) & 0xFFFFFFFF, $l4, 44);
if (($addr = $l7 + 3496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1952 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1952;
$l8 = $l15;
if (($addr = $l7 + 3488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1953 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t1953;
$l4 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1954 = ($l8 === 0);
if ($t1954) { break 2; }
F65::run(($l7 + 2992) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 3008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1955 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t1955;
__storeI64($l7 + 3192, $l11);
if (($addr = $l7 + 3000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1956 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3184, $t1956);
if (($addr = $l7 + 2992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1957 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3176, $t1957);
$t1958 = F1067::run(($l7 + 3176) & 0xFFFFFFFF);
$l2 = $t1958 & 255;
do {
$t1959 = ($l11 < 1);
if ($t1959) { break 1; }
F64::run(($l7 + 3176) & 0xFFFFFFFF);
} while (false);
do {
$t1960 = ($l2 === 16);
if ($t1960) { break 1; }
$t1961 = F74::run(($l7 + 3512) & 0xFFFFFFFF, 1, 495802353);
__storeI328($t1961, $l2);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
if (($addr = $l7 + 3504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1962 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l10, $l15, $t1962);
if (($addr = $l7 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1963 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1964 = ($t1963 === 0);
if ($t1964) { break 213; }
$t1965 = __loadI6432U($l7 + 3512);
F85::run($t1965);
break 213;
} while (false);
if (($addr = $l7 + 3504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1966 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l10, $l15, $t1966);
do {
if (($addr = $l7 + 3520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1967 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1968 = ($t1967 === 0);
if ($t1968) { break 1; }
$l4 = ($l0 + 1832) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1969 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1970 = ($t1969 === 0);
if ($t1970) { break 1; }
$t1971 = __loadI6432U($l4);
F85::run($t1971);
} while (false);
if (($addr = $l7 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1972 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t1972);
if (($addr = $l7 + 3520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1973 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t1973);
if (($addr = $l7 + 3512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1974 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t1974);
break 212;
} while (false);
if (($addr = $l7 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1975 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1976 = ($t1975 === 0);
if ($t1976) { break 212; }
$t1977 = __loadI6432U($l7 + 3512);
F85::run($t1977);
break 212;
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1978 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1068::run(($l7 + 3536) & 0xFFFFFFFF, $l3, $t1978, $l6);
if (($addr = $l7 + 3536) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1979 = \ord($__bloodpdfEngineM[$addr]);
$t1980 = ($t1979 === 0);
if ($t1980) { break 211; }
$l4 = ($l0 + 1808) & 0xFFFFFFFF;
$l2 = ($l7 + 3544) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1981 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1982 = ($t1981 === 0);
if ($t1982) { break 1; }
$t1983 = __loadI6432U($l4);
F85::run($t1983);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1984 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t1984);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1985 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t1985);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1986 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t1986);
break 210;
} while (false);
$t1987 = F21::run($l14, 1055687, 3);
$t1988 = $t1987;
if ($t1988) { break 210; }
break 2;
} while (false);
do {
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1989 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1990 = ($t1989 === 1701736302);
if ($t1990) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1991 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1992 = ($t1991 === 1869903201);
if ($t1992) { break 2; }
break 210;
} while (false);
__storeI328($l0 + 3123, 1);
break 208;
} while (false);
__storeI328($l0 + 3123, 0);
break 207;
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1993 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1093::run(($l7 + 3568) & 0xFFFFFFFF, $l3, $t1993, $l6, 1);
do {
do {
$t1994 = ($l11 !== 4);
if ($t1994) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1995 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1996 = ($t1995 !== 1701736302);
if ($t1996) { break 1; }
if (($addr = $l7 + 3576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1997 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1997;
break 2;
} while (false);
if (($addr = $l7 + 3576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1998 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1998;
F688::run(($l7 + 3200) & 0xFFFFFFFF, $l3, 44);
if (($addr = $l7 + 3200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1999 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2000 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2000;
if (($addr = $l7 + 3216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2001 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t1999, $l11, $t2001);
$t2002 = ($l8 === $l11);
if ($t2002) { break 1; }
if (($addr = $l7 + 3584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2003 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2004 = ($t2003 === 0);
if ($t2004) { break 208; }
$t2005 = __loadI6432U($l7 + 3568);
F85::run($t2005);
break 208;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l7 + 3568) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2006 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2006;
$l4 = ($l10 + 24) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t2007 = ($l8 === 0);
if ($t2007) { break 2; }
do {
$t2008 = __loadI328U((($l4 + 12) & 0xFFFFFFFF));
$t2009 = $t2008 & 1;
if ($t2009) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2010 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2011 = ($t2010 != (0.0));
if ($t2011) { break 1; }
$l2 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 40) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2012 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2013 = (((int)(($t2012 < (0.0)))) === 0);
if ($t2013) { continue 2; }
} while (false);
break;
}
if (($addr = $l7 + 3584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2014 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2015 = ($t2014 === 0);
if ($t2015) { break 208; }
F85::run($l10);
break 208;
} while (false);
$l4 = ($l0 + 2648) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2016 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2017 = ($t2016 === 0);
if ($t2017) { break 1; }
$t2018 = __loadI6432U($l4);
F85::run($t2018);
} while (false);
if (($addr = $l7 + 3584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2019 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2019);
if (($addr = $l7 + 3576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2020 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2020);
if (($addr = $l7 + 3568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2021 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2021);
break 206;
} while (false);
do {
$t2022 = ($l11 !== 4);
if ($t2022) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2023 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2024 = ($t2023 !== 1701736302);
if ($t2024) { break 1; }
do {
if (($addr = $l0 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2025 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2026 = ($t2025 < 1);
if ($t2026) { break 1; }
F64::run(($l0 + 1880) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1884, 0);
__storeI32($l0 + 1880, 1097352);
__storeI64($l0 + 1892, 0);
__storeI32($l0 + 1900, 0);
$l9 = 1;
do {
if (($addr = $l0 + 680) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2027 = \ord($__bloodpdfEngineM[$addr]);
$t2028 = ($t2027 !== 1);
if ($t2028) { break 1; }
F136::run(($l0 + 680) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 3120, 1);
__storeI64($l0 + 2976, 4636737291354636288);
__storeI328($l0 + 680, 0);
break 207;
} while (false);
F704::run(($l7 + 9224) & 0xFFFFFFFF, $l3);
$l12 = ($l0 + 681) & 0xFFFFFFFF;
$l10 = ($l0 + 680) & 0xFFFFFFFF;
$l1 = ((($l7 + 5256) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ($l7 + 8391) & 0xFFFFFFFF;
$l9 = 0;
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2029 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2029;
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2030 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2030;
$l8 = $l16;
if (($addr = $l7 + 9224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2031 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2031;
$l2 = $l17;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2032 = ($l8 === 0);
if ($t2032) { break 2; }
do {
do {
$t2033 = $l9 & 1;
if ($t2033) { break 1; }
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2034 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1060::run(($l7 + 5256) & 0xFFFFFFFF, $l2, $t2034, $l6);
do {
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2035 = \ord($__bloodpdfEngineM[$addr]);
$t2036 = $t2035;
if ($t2036) { break 1; }
$l9 = 0;
break 3;
} while (false);
__copy($__bloodpdfEngineM, $l14, $l1, 72);
do {
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2037 = \ord($__bloodpdfEngineM[$addr]);
$t2038 = ($t2037 !== 1);
if ($t2038) { break 1; }
F136::run($l10);
} while (false);
$l9 = 1;
__storeI328($l10, 1);
__copy($__bloodpdfEngineM, $l12, ($l7 + 8384) & 0xFFFFFFFF, 79);
break 2;
} while (false);
$t2039 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l11 = $t2039;
$t2040 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l9) ? (((($l11 >> 56) & 255)) & 31) : $t2040), -1);
$t2041 = ((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2041) { break 4; }
do {
do {
do {
$t2042 = ($l11 & 0xFFFFFFFF);
if ($t2042 === 0) { break 2; } elseif ($t2042 === 1) { break 7; } elseif ($t2042 === 2) { break 7; } elseif ($t2042 === 3) { break 1; } else { break 2; }
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2043 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2044 = __loadI32((($l9) ? $l2 : $t2043));
$t2045 = ($t2044 === 1819044198);
if ($t2045) { break 2; }
break 6;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2046 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2047 = __loadI328U((($l9) ? $l2 : $t2046));
$t2048 = ($t2047 !== 47);
if ($t2048) { break 5; }
} while (false);
$l9 = 1;
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l17, $l16, $l15);
$l2 = 1;
$t2049 = $l9 & 1;
if ($t2049) { break 2; }
do {
$t2050 = F341::run($l4, 1227792);
$t2051 = $t2050 & 1;
if ($t2051) { break 1; }
$l9 = 0;
$t2052 = F341::run($l4, 1236016);
$t2053 = (($t2052 & 1) === 0);
if ($t2053) { break 210; }
} while (false);
do {
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2054 = \ord($__bloodpdfEngineM[$addr]);
$t2055 = ($t2054 !== 1);
if ($t2055) { break 1; }
F136::run($l10);
} while (false);
__storeI328($l10, 0);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2056 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t2056);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2057 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t2057);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2058 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2058;
__storeI64($l7 + 8400, $l8);
do {
do {
$t2059 = ($l8 > 0);
if ($t2059) { break 1; }
$t2060 = ($l8 !== -5764607523034234880);
if ($t2060) { break 2; }
} while (false);
F73::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 1880) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2061 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2062 = ($t2061 < 1);
if ($t2062) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2063 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2063);
if (($addr = $l7 + 8392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2064 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2064);
if (($addr = $l7 + 8384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2065 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2065);
break 4;
} while (false);
F65::run(($l7 + 2944) & 0xFFFFFFFF, $l2);
if (($addr = $l7 + 2944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2066 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2066;
if (($addr = $l7 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2067 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2067;
if (($addr = $l7 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2068 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2068;
F344::run($l17, $l16, $l15);
__storeI64($l7 + 8400, $l8);
__storeI64($l7 + 8392, $l11);
__storeI64($l7 + 8384, $l63);
do {
do {
$t2069 = F887::run(($l7 + 8384) & 0xFFFFFFFF, 1246584);
$t2070 = $t2069 & 1;
if ($t2070) { break 1; }
F889::run(($l7 + 2928) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if (($addr = $l7 + 2936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2071 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2071;
if (($addr = $l7 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2072 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2072;
do {
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2073 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2074 = ($t2073 < 1);
if ($t2074) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$t2075 = ($l8 === 1);
if ($t2075) { break 2; }
$l2 = 1;
break 3;
} while (false);
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t2076 = (($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2076) { break 5; }
F67::run(($l7 + 2904) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF, 0, $l11);
if (($addr = $l7 + 2920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2077 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2077;
__storeI64($l7 + 8840, $l8);
if (($addr = $l7 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2078 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8832, $t2078);
if (($addr = $l7 + 2904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2079 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8824, $t2079);
do {
if (($addr = $l7 + 8400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2080 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2081 = ($t2080 < 1);
if ($t2081) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
F889::run(($l7 + 2888) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
if (($addr = $l7 + 2896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2082 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2082;
if (($addr = $l7 + 2888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2083 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2083;
do {
$t2084 = ($l8 < 1);
if ($t2084) { break 1; }
F64::run(($l7 + 8824) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$t2085 = ($l11 !== 1);
if ($t2085) { break 2; }
$t2086 = F372::run(\unpack('e', \pack('q', $l15))[1], 0.0, 100.0);
$l20 = $t2086;
break 3;
} while (false);
$l20 = 0.0;
$l2 = 0;
$l19 = \unpack('e', \pack('q', $l11))[1];
$t2087 = (((int)(($l19 >= (0.0)))) === 0);
if ($t2087) { break 2; }
$l20 = 0.0;
$t2088 = ($l19 == (0.0));
if ($t2088) { break 2; }
$l20 = $l19;
break 2;
} while (false);
$l20 = 100.0;
} while (false);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2089 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2089;
__storeI64($l7 + 10296, $l8);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2090 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10288, $t2090);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2091 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10280, $t2091);
do {
do {
$t2092 = ($l8 > 0);
if ($t2092) { break 1; }
$t2093 = ($l8 !== -5764607523034234880);
if ($t2093) { break 2; }
} while (false);
F73::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
$l4 = ($l0 + 1880) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2094 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2095 = ($t2094 < 1);
if ($t2095) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 10296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2096 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2096);
if (($addr = $l7 + 10288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2097 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2097);
if (($addr = $l7 + 10280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2098 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2098);
__storeI328($l0 + 3120, $l2);
__storeF64($l0 + 2976, $l20);
} while (false);
$l9 = 1;
break 205;
} while (false);
F45::run(1210956568, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2099 = F21::run($l14, 1052720, 12);
$t2100 = $t2099;
if ($t2100) { break 2; }
$l4 = 1;
break 3;
} while (false);
$t2101 = F21::run($l14, 1055763, 6);
$t2102 = $t2101;
if ($t2102) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 3;
} while (false);
__storeI328($l0 + 3103, $l4);
break 199;
} while (false);
__storeI328($l0 + 3118, 1);
break 198;
} while (false);
__storeI328($l0 + 3118, 0);
break 197;
} while (false);
F876::run($l4, $l8, $l15);
$l8 = (\is_int($v64 = $l11 + -4) ? $v64 : __add64($l11, -4));
$t2103 = ((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t2103) { break 197; }
do {
do {
do {
$t2104 = ($l8 & 0xFFFFFFFF);
if ($t2104 === 0) { break 2; } elseif ($t2104 === 1) { break 200; } elseif ($t2104 === 2) { break 1; } else { break 2; }
} while (false);
$t2105 = F21::run($l14, 1055763, 6);
$t2106 = $t2105;
if ($t2106) { break 199; }
break 2;
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2107 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2108 = ($t2107 !== 1701736302);
if ($t2108) { break 198; }
} while (false);
if (($addr = $l0 + 2600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2109 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F876::run($t2109, $t2110, $t2111);
__storeI64($l0 + 2616, 0);
__storeI64($l0 + 2608, 0);
__storeI64($l0 + 2600, 0);
break 196;
} while (false);
do {
$t2112 = ($l11 !== 4);
if ($t2112) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2114 = ($t2113 !== 1701736302);
if ($t2114) { break 1; }
__storeI328($l0 + 3125, 0);
break 196;
} while (false);
$t2115 = F1027::run($l4);
$l8 = $t2115;
$t2116 = (($l8 & 255) !== 1);
if ($t2116) { break 196; }
$l8 = (($l8 >> 32) & 4294967295);
$t2117 = ((((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) > 63);
if ($t2117) { break 196; }
__storeI648($l0 + 3125, $l8);
break 195;
} while (false);
__storeI328($l0 + 3117, 2);
break 194;
} while (false);
__storeI328($l0 + 3117, 1);
break 193;
} while (false);
__storeI328($l0 + 3117, 0);
break 192;
} while (false);
__storeI328($l0 + 3116, 2);
break 191;
} while (false);
__storeI328($l0 + 3116, 1);
break 190;
} while (false);
__storeI328($l0 + 3116, 0);
break 189;
} while (false);
if (($addr = $l7 + 3624) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2118 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2118;
do {
$t2119 = ($l11 !== 1);
if ($t2119) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2120;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l8 < -6917529027641081856));
$t2122 = ((($l4) ? (((($l8 >> 56) & 255)) & 31) : $t2121) !== 4);
if ($t2122) { break 1; }
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2123 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2124 = __loadI32((($l4) ? $l2 : $t2123));
$t2125 = ($t2124 !== 1701736302);
if ($t2125) { break 1; }
if (($addr = $l7 + 3640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l2, 1, $t2126);
__storeI3216($l0 + 3047, 0);
break 189;
} while (false);
$l9 = 0;
$l8 = 0;
if (($addr = $l7 + 3640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2127;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l2 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2128 = ($l11 === $l8);
if ($t2128) { break 2; }
do {
$t2129 = F63::run(1219760, $l4);
$t2130 = $t2129;
if ($t2130 === 0) { break 4; } elseif ($t2130 === 1) { break 4; } elseif ($t2130 === 2) { break 7; } elseif ($t2130 === 3) { break 5; } elseif ($t2130 === 4) { break 1; } elseif ($t2130 === 5) { break 1; } elseif ($t2130 === 6) { break 1; } else { break 6; }
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F344::run($l2, $l11, $l15);
__storeI328($l0 + 3048, $l9 & 1);
__storeI328($l0 + 3047, $l10 & 1);
break 194;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l9 = 1;
break 4;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l9 = 1;
continue 4;
} while (false);
F344::run($l2, $l11, $l15);
break 188;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
} while (false);
$l10 = 1;
continue 1;
}
} while (false);
do {
$t2131 = ($l11 !== 4);
if ($t2131) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2132 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2133 = ($t2132 !== 1869903201);
if ($t2133) { break 1; }
__storeI3216($l0 + 3045, 0);
break 188;
} while (false);
F688::run(($l7 + 3672) & 0xFFFFFFFF, $l4, 44);
$l11 = 0;
if (($addr = $l7 + 3672) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2134;
do {
if (($addr = $l7 + 3680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2135;
$t2136 = ($l16 !== 0);
if ($t2136) { break 1; }
if (($addr = $l7 + 3688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l10, 0, $t2137);
break 189;
} while (false);
$l12 = 0;
if (($addr = $l7 + 3688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2138;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l10 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l2 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t2139 = ($l16 === $l11);
if ($t2139) { break 1; }
F65::run(($l7 + 2864) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2140;
__storeI64($l7 + 3664, $l8);
if (($addr = $l7 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2141;
__storeI64($l7 + 3656, $l15);
if (($addr = $l7 + 2864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3648, $t2142);
do {
$t2143 = (((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) === 0);
if ($t2143) { break 1; }
do {
$t2144 = ($l8 < 1);
if ($t2144) { break 1; }
F64::run(($l7 + 3648) & 0xFFFFFFFF);
} while (false);
F344::run($l10, $l16, $l63);
break 191;
} while (false);
$t2145 = F383::run(1219688, ($l7 + 3648) & 0xFFFFFFFF);
$t2146 = $t2145 & 1;
if ($t2146) { break 2; }
$t2147 = F383::run(1219520, ($l7 + 3648) & 0xFFFFFFFF);
$l9 = $t2147;
$t2148 = ($l8 >= 1);
if ($t2148) { break 3; }
break 4;
} while (false);
F344::run($l10, $l16, $l63);
__storeI328($l0 + 3046, $l12 & 1);
__storeI328($l0 + 3045, $l2 & 1);
break 192;
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l12 = 1;
$t2149 = ($l8 < 1);
if ($t2149) { continue 4; }
F64::run(($l7 + 3648) & 0xFFFFFFFF);
continue 4;
} while (false);
F64::run(($l7 + 3648) & 0xFFFFFFFF);
} while (false);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = $l9 | $l2;
continue 1;
}
break;
}
} while (false);
$t2150 = __loadI6432U($l4);
F85::run($t2150);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2151);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2152);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2153);
break 185;
} while (false);
$l12 = 1;
$l14 = 0;
$l8 = 0;
if (($addr = $l7 + 3744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2154;
$l2 = 0;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2155 = ($l11 === $l8);
if ($t2155) { break 2; }
$t2156 = F1061::run($l4);
$l9 = $t2156 & 255;
$t2157 = ($l9 === 3);
if ($t2157) { break 3; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l10 = $l2 & 1;
$l2 = 1;
$l12 = $l9;
$t2158 = ($l10 === 0);
if ($t2158) { continue 1; }
break 4;
}
} while (false);
F344::run($l1, $l11, $l15);
$t2159 = ((($l2 | $l14) & 1) === 0);
if ($t2159) { break 183; }
__storeI328($l0 + 3043, $l12);
__storeF64($l0 + 2800, $l20);
break 187;
} while (false);
F1074::run(($l7 + 2848) & 0xFFFFFFFF, $l4, $l6);
if (($addr = $l7 + 2848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2160 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2161 = ($t2160 !== 1);
if ($t2161) { break 1; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
if (($addr = $l7 + 2856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = \unpack('e', \pack('q', $t2162))[1];
$l4 = $l14 | ((int)(($l20 < (0.0))));
$l14 = 1;
$t2163 = (($l4 & 1) === 0);
if ($t2163) { continue 2; }
} while (false);
break;
}
F344::run($l1, $l11, $l15);
break 181;
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2164);
break 184;
} while (false);
do {
$t2165 = ($l11 !== 4);
if ($t2165) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2167 = ($t2166 !== 1869903201);
if ($t2167) { break 1; }
__storeI32($l0 + 3015, 0);
__storeI328($l0 + 3014, 0);
break 183;
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2168 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2169 = F1092::run($l3, $t2168);
$l8 = $t2169;
$t2170 = (($l8 & 255) !== 1);
if ($t2170) { break 183; }
__storeI328($l0 + 3014, 1);
__storeI6432($l0 + 3015, (($l8 >> 8) & 72057594037927935));
break 182;
} while (false);
do {
$t2171 = ($l11 !== 4);
if ($t2171) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2172 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2173 = ($t2172 !== 1701736302);
if ($t2173) { break 1; }
do {
if (($addr = $l0 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2175 = ($t2174 < 1);
if ($t2175) { break 1; }
F64::run(($l0 + 2000) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2004, 0);
__storeI32($l0 + 2000, 1097352);
__storeI64($l0 + 2012, 0);
__storeI32($l0 + 2020, 0);
break 182;
} while (false);
F708::run(($l7 + 2520) & 0xFFFFFFFF, $l3, 0);
if (($addr = $l7 + 2536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2176;
__storeI64($l7 + 3768, $l8);
if (($addr = $l7 + 2528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2177;
__storeI64($l7 + 3760, $l11);
if (($addr = $l7 + 2520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3752, $t2178);
do {
$t2179 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0);
if ($t2179) { break 1; }
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2181 = ($t2180 < 1);
if ($t2181) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 3768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2182);
if (($addr = $l7 + 3760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2183);
if (($addr = $l7 + 3752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2184);
break 182;
} while (false);
$t2185 = ($l8 < 1);
if ($t2185) { break 177; }
F64::run(($l7 + 3752) & 0xFFFFFFFF);
break 178;
} while (false);
__storeI328($l0 + 3114, 0);
break 180;
} while (false);
__storeI328($l0 + 3114, 1);
break 179;
} while (false);
do {
$t2186 = ($l11 !== 4);
if ($t2186) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2188 = ($t2187 !== 1701736302);
if ($t2188) { break 1; }
__storeI328($l0 + 3112, 0);
__storeI32($l0 + 3008, 0);
break 179;
} while (false);
F889::run(($l7 + 2504) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2189 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2190 = ($t2189 !== 1);
if ($t2190) { break 179; }
if (($addr = $l7 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2191 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2191;
$t2192 = (((int)(($l20 >= (1.0)))) === 0);
if ($t2192) { break 179; }
$t2193 = ((__ftrunc($l20)) != $l20);
if ($t2193) { break 179; }
__storeI328($l0 + 3112, (int)(($l12 === 169)));
__storeI32($l0 + 3008, __sat_u32($l20));
break 178;
} while (false);
$l9 = 0;
$l8 = 0;
if (($addr = $l7 + 3792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2194 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2194;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __mul32((($l8 & 0xFFFFFFFF)), 24);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2195 = ($l15 === $l8);
if ($t2195) { break 2; }
do {
$l2 = ($l10 + $l4) & 0xFFFFFFFF;
$t2196 = F383::run(1219736, $l2);
$t2197 = $t2196 & 1;
if ($t2197) { break 1; }
F344::run($l10, $l15, $l16);
break 178;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$t2198 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$l11 = $t2198;
$t2199 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t2199), -4);
$t2200 = ((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2200) { continue 1; }
break;
}
$l4 = ((($l10 + $l4) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
do {
do {
$t2201 = ($l11 & 0xFFFFFFFF);
if ($t2201 === 0) { break 2; } elseif ($t2201 === 1) { break 1; } else { break 2; }
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2203 = F21::run(($l2) ? $l4 : $t2202, 1051663, 5);
$l12 = ((int)(($t2203 === 0))) | $l12;
continue 3;
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2204 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2205 = __loadI32((($l2) ? $l4 : $t2204));
$l9 = ((int)(($t2205 === 1802658148))) | $l9;
continue 2;
} while (false);
break;
}
F344::run($l10, $l15, $l16);
__storeI328($l0 + 3119, ($l9 & ($l12 ^ 4294967295)) & 1);
break 177;
} while (false);
F65::run(($l7 + 2480) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2206 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2206;
__storeI64($l7 + 3888, $l16);
if (($addr = $l7 + 2488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3880, $t2207);
if (($addr = $l7 + 2480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2208 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3872, $t2208);
F670::run(($l7 + 2456) & 0xFFFFFFFF, ($l7 + 3872) & 0xFFFFFFFF);
if (($addr = $l7 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2209 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2209;
__storeI64($l7 + 3864, $l11);
if (($addr = $l7 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2210 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2210;
__storeI64($l7 + 3856, $l15);
if (($addr = $l7 + 2460) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2211 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 3852, $t2211);
if (($addr = $l7 + 2456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2212 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2212;
__storeI32($l7 + 3848, $l9);
$l2 = 0;
do {
$l10 = (int)(($l11 < -6917529027641081856));
$t2213 = ((($l10) ? (((($l11 >> 56) & 255)) & 31) : $l15) !== 4);
if ($t2213) { break 1; }
$t2214 = __loadI32((($l10) ? (($l7 + 3848) & 0xFFFFFFFF) : $l9));
$l2 = (int)(($t2214 === 1701736302));
} while (false);
do {
$t2215 = ($l11 < 1);
if ($t2215) { break 1; }
F64::run(($l7 + 3848) & 0xFFFFFFFF);
} while (false);
do {
do {
$t2216 = ($l2 === 0);
if ($t2216) { break 1; }
do {
$t2217 = ($l16 < 1);
if ($t2217) { break 1; }
F64::run(($l7 + 3872) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 3828, 0);
__storeI32($l7 + 3824, 1097352);
__storeI64($l7 + 3836, 0);
__storeI32($l7 + 3844, 0);
break 2;
} while (false);
if (($addr = $l7 + 3888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2218 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3840, $t2218);
if (($addr = $l7 + 3880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2219 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3832, $t2219);
if (($addr = $l7 + 3872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2220 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3824, $t2220);
} while (false);
do {
do {
$t2221 = ($l8 !== 2);
if ($t2221) { break 1; }
F65::run(($l7 + 2432) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2222 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2222;
__storeI64($l7 + 3240, $l8);
if (($addr = $l7 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2223 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3232, $t2223);
if (($addr = $l7 + 2432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2224 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3224, $t2224);
if (($addr = $l7 + 3912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2225 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t2225);
F670::run(($l7 + 2408) & 0xFFFFFFFF, ($l7 + 3224) & 0xFFFFFFFF);
if (($addr = $l7 + 2424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2226 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2226;
__storeI64($l7 + 3816, $l11);
if (($addr = $l7 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2227 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3808, $t2227);
if (($addr = $l7 + 2408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2228 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3800, $t2228);
do {
$t2229 = ($l8 < 1);
if ($t2229) { break 1; }
F64::run(($l7 + 3224) & 0xFFFFFFFF);
} while (false);
$t2230 = F63::run(1219856, ($l7 + 3800) & 0xFFFFFFFF);
$l2 = $t2230;
do {
$t2231 = ($l11 < 1);
if ($t2231) { break 1; }
F64::run(($l7 + 3800) & 0xFFFFFFFF);
} while (false);
$t2232 = ($l2 < 3);
if ($t2232) { break 2; }
if (($addr = $l7 + 3840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2233 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2234 = ($t2233 >= 1);
if ($t2234) { break 172; }
break 174;
} while (false);
if (($addr = $l7 + 3912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 1, $t2235);
$l2 = 0;
} while (false);
$l4 = ($l0 + 2480) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2237 = ($t2236 < 1);
if ($t2237) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 3840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2238);
if (($addr = $l7 + 3832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2239);
if (($addr = $l7 + 3824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2240);
__storeI328($l0 + 3108, $l2);
break 176;
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2242 = ($t2241 !== 1701736302);
if ($t2242) { break 1; }
do {
if (($addr = $l0 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2244 = ($t2243 < 1);
if ($t2244) { break 1; }
F64::run(($l0 + 2480) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2484, 0);
__storeI32($l0 + 2480, 1097352);
__storeI64($l0 + 2492, 0);
__storeI32($l0 + 2500, 0);
break 175;
} while (false);
F65::run(($l7 + 2384) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2245 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2245;
__storeI64($l7 + 3936, $l8);
if (($addr = $l7 + 2392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2246 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2246;
__storeI64($l7 + 3928, $l11);
if (($addr = $l7 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3920, $t2247);
do {
$t2248 = (((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0);
if ($t2248) { break 1; }
$t2249 = ($l8 < 1);
if ($t2249) { break 176; }
F64::run(($l7 + 3920) & 0xFFFFFFFF);
break 176;
} while (false);
$l4 = ($l0 + 2480) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2251 = ($t2250 < 1);
if ($t2251) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 3936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2252 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2252);
if (($addr = $l7 + 3928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2253 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2253);
if (($addr = $l7 + 3920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2254 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2254);
break 174;
} while (false);
__storeI328($l0 + 3108, 2);
break 173;
} while (false);
__storeI328($l0 + 3108, 1);
break 172;
} while (false);
__storeI328($l0 + 3108, 0);
break 171;
} while (false);
do {
do {
$t2255 = ($l11 !== 4);
if ($t2255) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2256 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2257 = ($t2256 === 1701736302);
if ($t2257) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2258 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2259 = ($t2258 !== 1869903201);
if ($t2259) { break 1; }
__storeI328($l0 + 3107, 0);
if (($addr = $l0 + 2456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2260 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2261 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2262 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2260, $t2261, $t2262);
__storeI64($l0 + 2472, 0);
__storeI64($l0 + 2464, 0);
__storeI64($l0 + 2456, 0);
break 172;
} while (false);
F1066::run(($l7 + 3968) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 3984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2263 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2263;
if (($addr = $l7 + 3976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2264;
if (($addr = $l7 + 3968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2265 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t2265;
do {
if (($addr = $l7 + 3992) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2266 = \ord($__bloodpdfEngineM[$addr]);
$t2267 = $t2266;
if ($t2267) { break 1; }
F876::run($l10, $l15, $l16);
break 173;
} while (false);
__storeI64($l7 + 3960, 0);
__storeI64($l7 + 3952, 0);
__storeI64($l7 + 3944, 0);
$l8 = $l15;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t2268 = ($l8 === 0);
if ($t2268) { break 1; }
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2269 = \ord($__bloodpdfEngineM[$addr]);
$t2270 = $t2269;
if ($t2270) { break 1; }
$t2271 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
$l11 = $t2271;
__storeI64($l7 + 3032, $l11);
$t2272 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
__storeI64($l7 + 3024, $t2272);
$t2273 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
__storeI64($l7 + 3016, $t2273);
$t2274 = ($l11 > 0);
if ($t2274) { break 3; }
$t2275 = ($l11 === -5764607523034234880);
if ($t2275) { break 3; }
break 4;
} while (false);
F876::run($l10, $l15, $l16);
if (($addr = $l7 + 3944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2276 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2277 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2276, $t2277, $t2278);
break 176;
} while (false);
F876::run($l10, $l15, $l16);
do {
if (($addr = $l7 + 3952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2279;
$t2280 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t2280) { break 1; }
if (($addr = $l7 + 3944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2281 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2282 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2281, $l8, $t2282);
break 176;
} while (false);
do {
$t2283 = (($l8 & 1) === 0);
if ($t2283) { break 1; }
if (($addr = $l7 + 3944) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2284 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2284, $l8, $t2285);
break 176;
} while (false);
__storeI328($l0 + 3107, 0);
if (($addr = $l0 + 2456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2286 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2286, $t2287, $t2288);
if (($addr = $l7 + 3960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2472, $t2289);
if (($addr = $l7 + 3952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2290 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2464, $t2290);
if (($addr = $l7 + 3944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2456, $t2291);
break 174;
} while (false);
F73::run(($l7 + 3016) & 0xFFFFFFFF);
} while (false);
$t2292 = F74::run(($l7 + 3944) & 0xFFFFFFFF, 24, 495802353);
$l2 = $t2292;
if (($addr = $l7 + 3032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2293 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t2293);
if (($addr = $l7 + 3024) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t2294);
if (($addr = $l7 + 3016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2295 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t2295);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l0 + 3107, 1);
if (($addr = $l0 + 2456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2296 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2296, $t2297, $t2298);
__storeI64($l0 + 2472, 0);
__storeI64($l0 + 2464, 0);
__storeI64($l0 + 2456, 0);
break 170;
} while (false);
__storeI328($l0 + 3096, 1);
break 169;
} while (false);
__storeI328($l0 + 3096, 0);
break 168;
} while (false);
__storeI328($l0 + 3095, 1);
break 167;
} while (false);
__storeI328($l0 + 3095, 0);
break 166;
} while (false);
__storeI328($l0 + 3111, 1);
break 165;
} while (false);
__storeI328($l0 + 3111, 0);
break 164;
} while (false);
__storeI328($l0 + 3081, 1);
break 163;
} while (false);
__storeI328($l0 + 3081, 0);
break 162;
} while (false);
do {
do {
do {
do {
do {
$t2299 = F1081::run($l4);
$l2 = $t2299 & 255;
$t2300 = ($l2 === 10);
if ($t2300) { break 1; }
$t2301 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t2301) { break 3; }
break 2;
} while (false);
if (($addr = $l7 + 4040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2302 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2302);
break 166;
} while (false);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2303;
__storeI64($l7 + 3456, $l11);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2304 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3448, $t2304);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2305 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3440, $t2305);
$t2306 = ($l11 > 0);
if ($t2306) { break 2; }
$t2307 = ($l11 !== -5764607523034234880);
if ($t2307) { break 3; }
break 2;
} while (false);
$t2308 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l11 = $t2308;
__storeI64($l7 + 3456, $l11);
$t2309 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
__storeI64($l7 + 3448, $t2309);
$t2310 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
__storeI64($l7 + 3440, $t2310);
$t2311 = ($l11 > 0);
if ($t2311) { break 1; }
$t2312 = ($l11 !== -5764607523034234880);
if ($t2312) { break 2; }
} while (false);
F73::run(($l7 + 3440) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 3456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2313 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4016, $t2313);
if (($addr = $l7 + 3448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2314 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4008, $t2314);
if (($addr = $l7 + 3440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4000, $t2315);
$t2316 = F61::run(($l7 + 4000) & 0xFFFFFFFF);
$l10 = $t2316 & 255;
do {
if (($addr = $l7 + 4016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2317 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2318 = ($t2317 < 1);
if ($t2318) { break 1; }
F64::run(($l7 + 4000) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 4040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2319 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2319);
$t2320 = ($l10 === 12);
if ($t2320) { break 162; }
__storeI328($l0 + 3072, $l10);
__storeI328($l0 + 3090, $l2);
break 161;
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2321 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2322 = ($t2321 === 1701736302);
if ($t2322) { break 3; }
break 6;
} while (false);
$t2323 = __loadI6432U((($l14 + 2) & 0xFFFFFFFF));
$t2324 = __loadI6432U($l14);
$t2325 = ((($t2323 << (32 & 63)) | $t2324) !== 7809643567067066222);
if ($t2325) { break 5; }
break 4;
} while (false);
$t2326 = F21::run($l14, 1052940, 19);
$t2327 = $t2326;
if ($t2327) { break 4; }
} while (false);
$l9 = 1;
__storeI328($l0 + 3102, 1);
break 158;
} while (false);
$t2328 = F21::run($l14, 1052943, 16);
$t2329 = $t2328;
if ($t2329) { break 2; }
} while (false);
__storeI328($l0 + 3102, 0);
break 155;
} while (false);
__storeI328($l0 + 3102, 2);
break 154;
} while (false);
F1094::run(($l7 + 4048) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 4048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2330 = \ord($__bloodpdfEngineM[$addr]);
$t2331 = ($t2330 !== 1);
if ($t2331) { break 145; }
$l2 = ($l7 + 4056) & 0xFFFFFFFF;
$l9 = ((($l7 + 4048) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = $l5 & (((int)(($l12 === 151))) | (((int)(($l12 === 146))) | ((int)(($l12 === 148)))));
$l4 = ($l10) ? $l2 : $l9;
$l2 = ($l10) ? $l9 : $l2;
do {
do {
do {
do {
do {
do {
$t2332 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t2332 === 0) { break 1; } elseif ($t2332 === 1) { break 2; } elseif ($t2332 === 2) { break 3; } elseif ($t2332 === 3) { break 4; } elseif ($t2332 === 4) { break 6; } elseif ($t2332 === 5) { break 5; } else { break 6; }
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2333 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1680, $t2333);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1672, $t2334);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2335 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1664, $t2335);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1616, $t2336);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1624, $t2337);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1632, $t2338);
break 158;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1608, $t2339);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1600, $t2340);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1592, $t2341);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1640, $t2342);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2343 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1648, $t2343);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2344 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1656, $t2344);
break 157;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1776, $t2345);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2346 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1768, $t2346);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1760, $t2347);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1712, $t2348);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1720, $t2349);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1728, $t2350);
break 156;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1704, $t2351);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1696, $t2352);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1688, $t2353);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1736, $t2354);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1744, $t2355);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1752, $t2356);
break 155;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1440, $t2357);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2358 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t2358);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1424, $t2359);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1376, $t2360);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1384, $t2361);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1392, $t2362);
break 154;
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2363 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1368, $t2363);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1360, $t2364);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1352, $t2365);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1400, $t2366);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1408, $t2367);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1416, $t2368);
break 153;
} while (false);
$t2369 = F1027::run($l4);
$l8 = $t2369;
$t2370 = (($l8 & 255) !== 1);
if ($t2370) { break 153; }
$l4 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t2371 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(1));
if ($t2371) { break 153; }
do {
$t2372 = ($l12 !== 143);
if ($t2372) { break 1; }
__storeI32($l0 + 2996, $l4);
break 153;
} while (false);
__storeI32($l0 + 3000, $l4);
break 152;
} while (false);
F65::run(($l7 + 2120) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2373;
__storeI64($l7 + 5272, $l8);
if (($addr = $l7 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5264, $t2374);
if (($addr = $l7 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 5256, $t2375);
F670::run(($l7 + 2096) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
if (($addr = $l7 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2376 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2376;
__storeI64($l7 + 8400, $l11);
if (($addr = $l7 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2377 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8392, $t2377);
if (($addr = $l7 + 2096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t2378);
do {
$t2379 = ($l8 < 1);
if ($t2379) { break 1; }
F64::run(($l7 + 5256) & 0xFFFFFFFF);
} while (false);
$t2380 = F63::run(1225064, ($l7 + 8384) & 0xFFFFFFFF);
$l4 = $t2380;
do {
$t2381 = ($l11 < 1);
if ($t2381) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$t2382 = ($l4 >= 11);
if ($t2382) { break 152; }
if (($addr = $l4 + 1225088) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2383 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2383;
do {
$t2384 = ($l12 > 138);
if ($t2384) { break 1; }
__storeI328($l0 + 3082, $l4);
break 152;
} while (false);
do {
$t2385 = ($l12 > 140);
if ($t2385) { break 1; }
__storeI328($l0 + 3083, $l4);
break 152;
} while (false);
__storeI328($l0 + 3084, $l4);
break 151;
} while (false);
__storeI328($l0 + 3080, 0);
break 150;
} while (false);
__storeI328($l0 + 3080, 1);
break 149;
} while (false);
$t2386 = ($l8 === 0);
if ($t2386) { break 149; }
F85::run($l4);
break 149;
} while (false);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2387 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2904, $t2387);
$t2388 = __loadF64((($l4 + 8) & 0xFFFFFFFF));
$l20 = $t2388;
do {
$t2389 = ($l8 === 0);
if ($t2389) { break 1; }
F85::run($l4);
} while (false);
__storeF64($l0 + 2912, $l20);
$l9 = 1;
break 148;
} while (false);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2390 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2390;
__storeF64($l0 + 2904, $l20);
do {
$t2391 = ($l8 === 0);
if ($t2391) { break 1; }
F85::run($l4);
} while (false);
__storeF64($l0 + 2912, $l20);
$l9 = 1;
break 147;
} while (false);
__storeI328($l0 + 3079, 0);
$l9 = 1;
break 146;
} while (false);
__storeI328($l0 + 3079, 1);
$l9 = 1;
break 145;
} while (false);
__storeI64($l7 + 5256, 0);
__storeI64($l7 + 5264, 0);
__storeI64($l7 + 5272, 0);
F65::run(($l7 + 2056) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 2072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2392;
__storeI64($l7 + 8400, $l11);
if (($addr = $l7 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2393;
__storeI64($l7 + 8392, $l16);
if (($addr = $l7 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 8384, $t2394);
F670::run(($l7 + 2032) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
if (($addr = $l7 + 2048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2395;
__storeI64($l7 + 10296, $l8);
if (($addr = $l7 + 2040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2396;
__storeI64($l7 + 10288, $l15);
if (($addr = $l7 + 2036) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2397 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 10284, $t2397);
if (($addr = $l7 + 2032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2398 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2398;
__storeI32($l7 + 10280, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t2399 = ((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4);
if ($t2399) { break 1; }
$t2400 = __loadI32((($l9) ? (($l7 + 10280) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t2400 === 1701736302));
} while (false);
do {
$t2401 = ($l8 < 1);
if ($t2401) { break 1; }
F64::run(($l7 + 10280) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t2402 = $l4;
if ($t2402) { break 1; }
$t2403 = (((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0);
if ($t2403) { break 2; }
} while (false);
do {
$t2404 = ($l11 < 1);
if ($t2404) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 4176, 0);
__storeI64($l7 + 4168, 0);
__storeI64($l7 + 4160, 0);
break 2;
} while (false);
F704::run(($l7 + 8824) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
do {
$t2405 = ($l11 < 1);
if ($t2405) { break 1; }
F64::run(($l7 + 8384) & 0xFFFFFFFF);
} while (false);
$l10 = (int)(($l12 === 133));
if (($addr = $l7 + 8824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2406 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t2406;
if (($addr = $l7 + 8832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2407;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2408 = !(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t2408) { break 2; }
$l4 = ($l9 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2409 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2409;
__storeI64($l7 + 9240, $l11);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9232, $t2410);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2411 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 9224, $t2411);
do {
do {
$t2412 = ($l11 > 0);
if ($t2412) { break 1; }
$t2413 = ($l11 !== -5764607523034234880);
if ($t2413) { break 2; }
} while (false);
F73::run(($l7 + 9224) & 0xFFFFFFFF);
} while (false);
do {
do {
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t2414 = (($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t2414) { break 1; }
$l2 = $l10;
break 2;
} while (false);
$l2 = $l10;
$t2415 = F1027::run(($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l16 = $t2415;
$t2416 = (($l16 & 255) !== 1);
if ($t2416) { break 1; }
$l11 = (\is_int($v64 = $l8 + 2) ? $v64 : __add64($l8, 2));
$l2 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
} while (false);
$t2417 = F68::run(($l7 + 5256) & 0xFFFFFFFF, 32, 1834559415);
$l4 = $t2417;
__storeI32($l4 + 24, $l2);
if (($addr = $l7 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2418);
if (($addr = $l7 + 9232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2419);
if (($addr = $l7 + 9224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2420 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2420);
$l8 = $l11;
continue 1;
}
} while (false);
if (($addr = $l7 + 8840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2421 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l9, $l15, $t2421);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2422 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4176, $t2422);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2423 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4168, $t2423);
if (($addr = $l7 + 5256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2424 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4160, $t2424);
} while (false);
do {
$t2425 = ($l12 !== 132);
if ($t2425) { break 1; }
if (($addr = $l0 + 2384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2426 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1095::run($t2426, $t2427, $t2428);
if (($addr = $l7 + 4176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2400, $t2429);
if (($addr = $l7 + 4168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2392, $t2430);
if (($addr = $l7 + 4160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2384, $t2431);
$l9 = 1;
break 145;
} while (false);
do {
$t2432 = ($l12 !== 133);
if ($t2432) { break 1; }
if (($addr = $l0 + 2432) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2433 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1095::run($t2433, $t2434, $t2435);
if (($addr = $l7 + 4176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2448, $t2436);
if (($addr = $l7 + 4168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2440, $t2437);
if (($addr = $l7 + 4160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2432, $t2438);
$l9 = 1;
break 145;
} while (false);
if (($addr = $l0 + 2408) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2439 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1095::run($t2439, $t2440, $t2441);
if (($addr = $l7 + 4176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2424, $t2442);
if (($addr = $l7 + 4168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2416, $t2443);
if (($addr = $l7 + 4160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2408, $t2444);
$l9 = 1;
break 144;
} while (false);
do {
do {
$t2445 = ($l11 !== 4);
if ($t2445) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2447 = ($t2446 !== 1869903201);
if ($t2447) { break 1; }
$l8 = 0;
$l4 = 0;
$l2 = 1097352;
$l11 = 0;
break 2;
} while (false);
F65::run(($l7 + 1824) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 1840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2448;
if (($addr = $l7 + 1832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2449;
if (($addr = $l7 + 1828) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2450 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2450;
if (($addr = $l7 + 1824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2451 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2451;
} while (false);
do {
if (($addr = $l0 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2452 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2453 = ($t2452 < 1);
if ($t2453) { break 1; }
F64::run(($l0 + 2336) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2352, $l11);
__storeI64($l0 + 2344, $l8);
__storeI32($l0 + 2340, $l4);
__storeI32($l0 + 2336, $l2);
$l9 = 1;
break 143;
} while (false);
F704::run(($l7 + 4192) & 0xFFFFFFFF, $l4);
$l10 = ($l0 + 2281) & 0xFFFFFFFF;
$l9 = ($l7 + 5281) & 0xFFFFFFFF;
if (($addr = $l7 + 4200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2454;
$l8 = $l15;
if (($addr = $l7 + 4192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2455 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2455;
$l4 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2456 = ($l8 === 0);
if ($t2456) { break 2; }
do {
do {
$t2457 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l11 = $t2457;
$t2458 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$t2459 = ((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t2458) !== 4);
if ($t2459) { break 1; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2460 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2461 = __loadI32((($l2) ? $l4 : $t2460));
$t2462 = ($t2461 === 1869903201);
if ($t2462) { break 2; }
} while (false);
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
do {
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2463 = \ord($__bloodpdfEngineM[$addr]);
$t2464 = ($t2463 !== 1);
if ($t2464) { break 1; }
if (($addr = $l9) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2465 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 4184, $t2465);
if (($addr = $l9 + 3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2466 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 4187, $t2466);
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2467 = \ord($__bloodpdfEngineM[$addr]);
$t2468 = ($t2467 !== 1);
if ($t2468) { break 2; }
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2469 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2469;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2470 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2264, $t2470);
__storeI328($l0 + 2280, 1);
if (($addr = $l7 + 4184) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2471 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10, $t2471);
if (($addr = $l7 + 4187) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2472 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l10 + 3, $t2472);
__storeF64($l0 + 2272, $l20);
break 2;
} while (false);
$t2473 = F1027::run($l4);
$l11 = $t2473;
$t2474 = (($l11 & 255) !== 1);
if ($t2474) { break 1; }
$l2 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t2475 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= __s32(0));
if ($t2475) { break 1; }
__storeI32($l0 + 3004, $l2);
} while (false);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l7 + 4208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2476 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, $l15, $t2476);
$l9 = 1;
break 142;
} while (false);
do {
$t2477 = ($l11 !== 4);
if ($t2477) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2478 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2479 = ($t2478 !== 1869903201);
if ($t2479) { break 1; }
__storeI32($l0 + 3004, 0);
$l9 = 1;
break 142;
} while (false);
$t2480 = F1027::run($l4);
$l8 = $t2480;
$t2481 = (($l8 & 255) !== 1);
if ($t2481) { break 141; }
$l4 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t2482 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(1));
if ($t2482) { break 141; }
__storeI32($l0 + 3004, $l4);
$l9 = 1;
break 141;
} while (false);
__storeI328($l0 + 3094, 0);
$l9 = 1;
break 140;
} while (false);
__storeI328($l0 + 3094, 1);
$l9 = 1;
break 139;
} while (false);
F1096::run($l0);
} while (false);
__storeI328($l0 + 8, $l42);
__storeI328($l0, $l6);
if (($addr = $l7 + 10672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 9, $t2483);
if (($addr = $l7 + 10679) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t2484);
__storeI328($l0 + 33, $l18);
__storeI328($l0 + 32, $l10);
__storeI64($l0 + 24, $l8);
if (($addr = $l7 + 10664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2485 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 34, $t2485);
if (($addr = $l7 + 10668) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2486 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 38, $t2486);
__storeI328($l0 + 40, $l4);
if (($addr = $l7 + 10648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 41, $t2487);
if (($addr = $l7 + 10655) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t2488);
__storeI328($l0 + 65, $l68);
__storeI328($l0 + 64, $l47);
__storeI64($l0 + 56, $l16);
__storeI64($l0 + 72, $l15);
__storeI64($l0 + 80, $l11);
__storeI328($l0 + 88, $l66);
__storeI328($l0 + 120, $l9);
__storeF64($l0 + 112, $l19);
__storeF64($l0 + 104, $l20);
if (($addr = $l7 + 10640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2489 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 66, $t2489);
if (($addr = $l7 + 10644) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2490 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 70, $t2490);
if (($addr = $l7 + 8824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 89, $t2491);
if (($addr = $l7 + 8831) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2492 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 96, $t2492);
if (($addr = $l7 + 9384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2493 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 121, $t2493);
if (($addr = $l7 + 9391) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 128, $t2494);
__storeI3216($l0 + 158, $l14);
__storeI3216($l0 + 156, $l1);
__storeI3216($l0 + 154, $l12);
__storeI3216($l0 + 152, $l2);
__storeI328($l0 + 168, $l48);
__storeF32($l0 + 148, $l75);
__storeF32($l0 + 144, $l76);
__storeF32($l0 + 140, $l77);
__storeF32($l0 + 136, $l22);
__storeI3216($l0 + 160, $l3);
__storeI3216($l0 + 162, $l17);
__storeI3216($l0 + 164, $l5);
__storeI3216($l0 + 166, $l13);
$l9 = 1;
break 137;
} while (false);
do {
$t2495 = ($l11 !== 4);
if ($t2495) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2496 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2497 = ($t2496 !== 1869903201);
if ($t2497) { break 1; }
__storeI64($l0 + 2928, 0);
$l9 = 1;
break 137;
} while (false);
F65::run(($l7 + 1312) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 1328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2498 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2498;
__storeI64($l7 + 4256, $l8);
if (($addr = $l7 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2499 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2499;
__storeI64($l7 + 4248, $l11);
if (($addr = $l7 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4240, $t2500);
do {
do {
do {
do {
do {
$t2501 = F66::run(($l7 + 4240) & 0xFFFFFFFF, 1219328);
$t2502 = (($t2501 & 1) === 0);
if ($t2502) { break 1; }
F67::run(($l7 + 1240) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 5, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11);
if (($addr = $l7 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2503 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2503;
__storeI64($l7 + 3288, $l15);
if (($addr = $l7 + 1248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3280, $t2504);
if (($addr = $l7 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2505 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3272, $t2505);
F65::run(($l7 + 1216) & 0xFFFFFFFF, ($l7 + 3272) & 0xFFFFFFFF);
if (($addr = $l7 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2506 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2506;
if (($addr = $l7 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2507 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2507;
if (($addr = $l7 + 1220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2508 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2508;
if (($addr = $l7 + 1216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2509 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2509;
do {
$t2510 = ($l15 < 1);
if ($t2510) { break 1; }
F64::run(($l7 + 3272) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2511 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2512 = ($t2511 >= 1);
if ($t2512) { break 2; }
break 3;
} while (false);
$t2513 = F887::run(($l7 + 4240) & 0xFFFFFFFF, 1219184);
$t2514 = (($t2513 & 1) === 0);
if ($t2514) { break 3; }
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l8 + -5) ? $v64 : __add64($l8, -5));
$t2515 = (($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2515) { break 4; }
F67::run(($l7 + 1288) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 0, $l11);
if (($addr = $l7 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2516 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2516;
__storeI64($l7 + 3264, $l15);
if (($addr = $l7 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2517 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3256, $t2517);
if (($addr = $l7 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2518 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3248, $t2518);
F65::run(($l7 + 1264) & 0xFFFFFFFF, ($l7 + 3248) & 0xFFFFFFFF);
if (($addr = $l7 + 1280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2519 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2519;
if (($addr = $l7 + 1272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2520 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2520;
if (($addr = $l7 + 1268) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2521 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2521;
if (($addr = $l7 + 1264) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2522 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2522;
do {
$t2523 = ($l15 < 1);
if ($t2523) { break 1; }
F64::run(($l7 + 3248) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2524 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2525 = ($t2524 < 1);
if ($t2525) { break 2; }
} while (false);
F64::run(($l7 + 4240) & 0xFFFFFFFF);
} while (false);
__storeI64($l7 + 4256, $l8);
__storeI64($l7 + 4248, $l11);
__storeI32($l7 + 4244, $l4);
__storeI32($l7 + 4240, $l2);
} while (false);
do {
do {
do {
$t2526 = F341::run(($l7 + 4240) & 0xFFFFFFFF, 1233480);
$t2527 = (($t2526 & 1) === 0);
if ($t2527) { break 1; }
F688::run(($l7 + 4216) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF, 47);
do {
if (($addr = $l7 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2528 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2529 = ($t2528 < 1);
if ($t2529) { break 1; }
F64::run(($l7 + 4240) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 4216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2530 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2530;
if (($addr = $l7 + 4224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2531;
$t2532 = ($l8 !== 2);
if ($t2532) { break 2; }
F889::run(($l7 + 1184) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2533 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2534 = ($t2533 !== 1);
if ($t2534) { break 3; }
if (($addr = $l7 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2535 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2535;
F889::run(($l7 + 1168) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 1176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2536 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2536;
if (($addr = $l7 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2537 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2537;
if (($addr = $l7 + 4232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2538 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t2538);
$t2539 = ($l8 !== 1);
if ($t2539) { break 140; }
$t2540 = (((int)(($l20 > (0.0)))) === 0);
if ($t2540) { break 140; }
$t2541 = (((int)(($l19 > (0.0)))) === 0);
if ($t2541) { break 140; }
__storeF64($l0 + 2928, __fdiv($l20, $l19));
$l9 = 1;
break 140;
} while (false);
F889::run(($l7 + 1200) & 0xFFFFFFFF, ($l7 + 4240) & 0xFFFFFFFF);
if (($addr = $l7 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2542 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2542;
if (($addr = $l7 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2543;
do {
if (($addr = $l7 + 4256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2544 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2545 = ($t2544 < 1);
if ($t2545) { break 1; }
F64::run(($l7 + 4240) & 0xFFFFFFFF);
} while (false);
$t2546 = ($l11 !== 1);
if ($t2546) { break 139; }
$t2547 = (((int)(((\unpack('e', \pack('q', $l8))[1]) > (0.0)))) === 0);
if ($t2547) { break 139; }
__storeI64($l0 + 2928, $l8);
$l9 = 1;
break 139;
} while (false);
if (($addr = $l7 + 4232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2548 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2548);
break 138;
} while (false);
if (($addr = $l7 + 4232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2549 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t2549);
break 137;
} while (false);
F45::run(247901176, 2999);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2550 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2551 = F1092::run($l3, $t2550);
$l8 = $t2551;
$t2552 = (($l8 & 255) !== 1);
if ($t2552) { break 135; }
$l4 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
do {
$t2553 = ($l12 !== 116);
if ($t2553) { break 1; }
$l9 = 1;
__storeI328($l0 + 2774, 1);
__storeI32($l0 + 2768, $l4);
break 136;
} while (false);
$l9 = 1;
__storeI328($l0 + 2790, 1);
__storeI32($l0 + 2784, $l4);
break 135;
} while (false);
$t2554 = F1097::run($l4);
$l4 = $t2554 & 255;
$t2555 = ($l4 === 10);
if ($t2555) { break 134; }
do {
$t2556 = ($l12 !== 115);
if ($t2556) { break 1; }
__storeI328($l0 + 2772, $l4);
$l9 = 1;
break 135;
} while (false);
__storeI328($l0 + 2788, $l4);
$l9 = 1;
break 134;
} while (false);
F1098::run(($l7 + 1136) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2557 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2558 = ($t2557 !== 1);
if ($t2558) { break 133; }
if (($addr = $l7 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2559 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2559;
do {
$t2560 = ($l12 !== 114);
if ($t2560) { break 1; }
$l9 = 1;
__storeI328($l0 + 2773, 1);
__storeI64($l0 + 2760, $l8);
break 134;
} while (false);
$l9 = 1;
__storeI328($l0 + 2789, 1);
__storeI64($l0 + 2776, $l8);
break 133;
} while (false);
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2561 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1099::run(($l7 + 4264) & 0xFFFFFFFF, $l3, $t2561, $l6);
do {
$t2562 = ($l12 !== 113);
if ($t2562) { break 1; }
if (($addr = $l7 + 4278) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2563 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 2774, $t2563);
if (($addr = $l7 + 4276) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2564 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l0 + 2772, $t2564);
if (($addr = $l7 + 4272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2565 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 2768, $t2565);
if (($addr = $l7 + 4264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2566 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2760, $t2566);
$l9 = 1;
break 133;
} while (false);
if (($addr = $l7 + 4272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2567 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2784, $t2567);
if (($addr = $l7 + 4264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2568 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2776, $t2568);
$l9 = 1;
break 132;
} while (false);
$l9 = 1;
__storeI328($l0 + 3088, ($l5 & 1) ? 1 : 2);
break 131;
} while (false);
$l9 = 1;
__storeI328($l0 + 3088, ($l5 & 1) ? 2 : 1);
break 130;
} while (false);
__storeI328($l0 + 3088, 0);
$l9 = 1;
break 129;
} while (false);
__storeI328($l0 + 3088, 3);
$l9 = 1;
break 128;
} while (false);
__storeI328($l0 + 3088, 2);
$l9 = 1;
break 127;
} while (false);
$l9 = 1;
__storeI328($l0 + 3088, 1);
break 126;
} while (false);
$l9 = 1;
__storeI328($l0 + 3115, 1);
__storeI328($l0 + 3087, 0);
break 125;
} while (false);
__storeI328($l0 + 3115, 0);
$l9 = 1;
__storeI328($l0 + 3087, ($l5 & 1) ? 1 : 2);
break 124;
} while (false);
__storeI328($l0 + 3115, 0);
$l9 = 1;
__storeI328($l0 + 3087, ($l5 & 1) ? 2 : 1);
break 123;
} while (false);
__storeI328($l0 + 3115, 0);
__storeI328($l0 + 3087, 0);
$l9 = 1;
break 122;
} while (false);
__storeI328($l0 + 3115, 0);
__storeI328($l0 + 3087, 2);
$l9 = 1;
break 121;
} while (false);
__storeI328($l0 + 3115, 0);
$l9 = 1;
__storeI328($l0 + 3087, 1);
break 120;
} while (false);
F704::run(($l7 + 4304) & 0xFFFFFFFF, $l4);
do {
if (($addr = $l7 + 4312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2569 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2569;
$t2570 = __ltu64(-3, ((\is_int($v64 = $l8 + -3) ? $v64 : __add64($l8, -3))));
if ($t2570) { break 1; }
if (($addr = $l7 + 4304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2571 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2572 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2571, $l8, $t2572);
break 120;
} while (false);
if (($addr = $l7 + 4304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2573 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2573;
do {
do {
do {
$t2574 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t2574) { break 1; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2575 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2575;
__storeI64($l7 + 3480, $l11);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2576 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3472, $t2576);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2577 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3464, $t2577);
$t2578 = ($l11 > 0);
if ($t2578) { break 2; }
$t2579 = ($l11 === -5764607523034234880);
if ($t2579) { break 2; }
break 3;
} while (false);
$t2580 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l11 = $t2580;
__storeI64($l7 + 3480, $l11);
$t2581 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
__storeI64($l7 + 3472, $t2581);
$t2582 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
__storeI64($l7 + 3464, $t2582);
$t2583 = ($l11 > 0);
if ($t2583) { break 1; }
$t2584 = ($l11 !== -5764607523034234880);
if ($t2584) { break 2; }
} while (false);
F73::run(($l7 + 3464) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 3480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2585 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2585;
__storeI64($l7 + 4296, $l11);
if (($addr = $l7 + 3472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2586 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2586;
__storeI64($l7 + 4288, $l15);
if (($addr = $l7 + 3464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2587 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4280, $t2587);
do {
do {
$l2 = (int)(($l11 < -6917529027641081856));
$t2588 = ((($l2) ? (((($l11 >> 56) & 255)) & 31) : $l15) !== 8);
if ($t2588) { break 1; }
if (($addr = $l7 + 4280) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2589 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2590 = __loadI64((($l2) ? (($l7 + 4280) & 0xFFFFFFFF) : $t2589));
$t2591 = ($t2590 !== 7308895159548338530);
if ($t2591) { break 1; }
$l2 = 2;
$t2592 = ($l11 < 1);
if ($t2592) { break 2; }
F64::run(($l7 + 3464) & 0xFFFFFFFF);
break 2;
} while (false);
$t2593 = F1100::run(($l7 + 4280) & 0xFFFFFFFF);
$l2 = $t2593 & 255;
do {
$t2594 = ($l11 < 1);
if ($t2594) { break 1; }
F64::run(($l7 + 4280) & 0xFFFFFFFF);
} while (false);
$t2595 = ($l2 !== 8);
if ($t2595) { break 1; }
if (($addr = $l7 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2596 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2596);
break 120;
} while (false);
do {
$t2597 = ($l12 === 109);
if ($t2597) { break 1; }
$t2598 = F885::run($l4);
$l10 = $t2598;
if (($addr = $l7 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2599 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2599);
$l4 = $l10 & 255;
$t2600 = ($l4 === 9);
if ($t2600) { break 120; }
__storeI328($l0 + 3092, $l2);
__storeI328($l0 + 3074, $l4);
$l9 = 1;
break 120;
} while (false);
$t2601 = F1089::run($l4);
$l10 = $t2601;
if (($addr = $l7 + 4320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2602 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2602);
$l4 = $l10 & 255;
$t2603 = ($l4 === 8);
if ($t2603) { break 119; }
__storeI328($l0 + 3091, $l2);
__storeI328($l0 + 3073, $l4);
$l9 = 1;
break 119;
} while (false);
$t2604 = F1100::run($l4);
$l4 = $t2604 & 255;
$t2605 = ($l4 === 8);
if ($t2605) { break 118; }
do {
$t2606 = ($l12 !== 107);
if ($t2606) { break 1; }
__storeI328($l0 + 3091, $l4);
$l9 = 1;
break 119;
} while (false);
__storeI328($l0 + 3092, $l4);
$l9 = 1;
break 118;
} while (false);
F1073::run(($l7 + 4328) & 0xFFFFFFFF, $l3, $l6);
do {
do {
do {
$t2607 = ($l12 === 104);
if ($t2607) { break 1; }
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if (($addr = $l0 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2608 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2609 = (((int)(($t2608 === 0))) === 0);
if ($t2609) { break 2; }
break 3;
} while (false);
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2610 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2611 = ($t2610 === 0);
if ($t2611) { break 1; }
$t2612 = __loadI6432U($l4);
F85::run($t2612);
} while (false);
if (($addr = $l7 + 4344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2613 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2613);
if (($addr = $l7 + 4336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2614 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2614);
if (($addr = $l7 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2615 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2615);
$l9 = 1;
break 119;
} while (false);
$t2616 = __loadI6432U($l4);
F85::run($t2616);
} while (false);
if (($addr = $l7 + 4344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2617 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2617);
if (($addr = $l7 + 4336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2618 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2618);
if (($addr = $l7 + 4328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2619 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2619);
$l9 = 1;
break 117;
} while (false);
F1083::run(($l7 + 4376) & 0xFFFFFFFF, $l3);
do {
$t2620 = ($l12 !== 95);
if ($t2620) { break 1; }
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1084::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 4376) & 0xFFFFFFFF, 88);
$l9 = 1;
break 117;
} while (false);
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1084::run($l4);
__copy($__bloodpdfEngineM, $l4, ($l7 + 4376) & 0xFFFFFFFF, 88);
$l9 = 1;
break 116;
} while (false);
$l2 = ((($l7 + 4512) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
do {
do {
do {
do {
$t2621 = ($l11 !== 7);
if ($t2621) { break 1; }
$t2622 = F21::run($l14, 1059442, 7);
$t2623 = ($t2622 === 0);
if ($t2623) { break 2; }
} while (false);
$t2624 = F66::run($l4, 1231128);
$t2625 = $t2624 & 1;
if ($t2625) { break 1; }
$t2626 = F66::run($l4, 1231200);
$t2627 = (($t2626 & 1) === 0);
if ($t2627) { break 2; }
} while (false);
__fill($__bloodpdfEngineM, ($l7 + 4512) & 0xFFFFFFFF, 0, 48);
$l4 = 1;
break 2;
} while (false);
F1101::run(($l7 + 4512) & 0xFFFFFFFF, $l3, $l6);
$l4 = 0;
} while (false);
if (($addr = $l7 + 4528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2628 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4504, $t2628);
if (($addr = $l7 + 4520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2629 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4496, $t2629);
if (($addr = $l7 + 4512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2630 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4488, $t2630);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2631 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4464, $t2631);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2632 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4472, $t2632);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2633 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4480, $t2633);
do {
$t2634 = ($l12 !== 93);
if ($t2634) { break 1; }
__storeI328($l0 + 3077, $l4);
$l4 = ($l0 + 2048) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2635 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2636 = ($t2635 === 0);
if ($t2636) { break 1; }
$t2637 = __loadI6432U($l4);
F85::run($t2637);
} while (false);
if (($addr = $l7 + 4504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2638 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2638);
if (($addr = $l7 + 4496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2639 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2639);
if (($addr = $l7 + 4488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2640 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2640);
if (($addr = $l0 + 2096) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2641 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2642 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2643 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t2641, $t2642, $t2643);
if (($addr = $l7 + 4480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2644 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2112, $t2644);
if (($addr = $l7 + 4472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2645 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2104, $t2645);
if (($addr = $l7 + 4464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2646 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2096, $t2646);
$l9 = 1;
break 116;
} while (false);
__storeI328($l0 + 3078, $l4);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2647 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2648 = ($t2647 === 0);
if ($t2648) { break 1; }
$t2649 = __loadI6432U($l4);
F85::run($t2649);
} while (false);
if (($addr = $l7 + 4504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2650 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2650);
if (($addr = $l7 + 4496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2651 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2651);
if (($addr = $l7 + 4488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2652 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2652);
if (($addr = $l0 + 2120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2653 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2654 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2655 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($t2653, $t2654, $t2655);
if (($addr = $l7 + 4480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2656 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2136, $t2656);
if (($addr = $l7 + 4472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2657 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2128, $t2657);
if (($addr = $l7 + 4464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2658 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2120, $t2658);
$l9 = 1;
break 115;
} while (false);
F1102::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2659 = \ord($__bloodpdfEngineM[$addr]);
$t2660 = ($t2659 !== 1);
if ($t2660) { break 114; }
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2661 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2661;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2662 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2662;
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2663 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2663 & 1;
do {
$t2664 = ($l12 >= 91);
if ($t2664) { break 1; }
__storeI328($l0 + 3075, $l4);
__storeF64($l0 + 2888, $l19);
__storeF64($l0 + 2872, $l20);
$l9 = 1;
break 115;
} while (false);
__storeI328($l0 + 3076, $l4);
__storeF64($l0 + 2896, $l19);
__storeF64($l0 + 2880, $l20);
$l9 = 1;
break 114;
} while (false);
F704::run(($l7 + 4560) & 0xFFFFFFFF, $l3);
do {
if (($addr = $l7 + 4568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2665 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2665;
$t2666 = __ltu64(-3, ((\is_int($v64 = $l8 + -3) ? $v64 : __add64($l8, -3))));
if ($t2666) { break 1; }
if (($addr = $l7 + 4560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2667 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 4576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2668 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2667, $l8, $t2668);
break 114;
} while (false);
if (($addr = $l7 + 4560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2669 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2669;
F1102::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
do {
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2670 = \ord($__bloodpdfEngineM[$addr]);
$t2671 = ($t2670 === 1);
if ($t2671) { break 1; }
if (($addr = $l7 + 4576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2672 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2672);
break 114;
} while (false);
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2673 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2673;
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2674 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2674;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2675 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2675;
do {
do {
$t2676 = ($l8 !== 2);
if ($t2676) { break 1; }
F1102::run(($l7 + 5256) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
if (($addr = $l7 + 4576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2677 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t2677);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2678 = \ord($__bloodpdfEngineM[$addr]);
$t2679 = ($t2678 !== 1);
if ($t2679) { break 115; }
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2680 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t2680;
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2681 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t2681;
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2682 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2682;
break 2;
} while (false);
if (($addr = $l7 + 4576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2683 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t2683);
$l4 = $l2;
$l21 = $l20;
$l74 = $l19;
} while (false);
__storeI328($l0 + 3075, $l2 & 1);
__storeF64($l0 + 2888, $l19);
__storeF64($l0 + 2872, $l20);
__storeF64($l0 + 2896, $l74);
__storeF64($l0 + 2880, $l21);
$l9 = 1;
__storeI328($l0 + 3076, $l4 & 1);
break 113;
} while (false);
F889::run(($l7 + 864) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2684 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2685 = ($t2684 !== 1);
if ($t2685) { break 112; }
if (($addr = $l7 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2686 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = \unpack('e', \pack('q', $t2686))[1];
$l20 = (($l20 < (0.0))) ? (0.0) : $l20;
do {
$t2687 = ($l12 !== 82);
if ($t2687) { break 1; }
__storeF64($l0 + 2856, $l20);
$l9 = 1;
break 113;
} while (false);
__storeF64($l0 + 2864, $l20);
$l9 = 1;
break 112;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l10 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t2688 = ($l11 === $l8);
if ($t2688) { break 1; }
$l15 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t2689 = F63::run(1219640, $l4);
$t2690 = $t2689;
if ($t2690 === 0) { break 2; } elseif ($t2690 === 1) { break 3; } elseif ($t2690 === 2) { break 4; } elseif ($t2690 === 3) { break 5; } elseif ($t2690 === 4) { break 8; } elseif ($t2690 === 5) { break 9; } elseif ($t2690 === 6) { break 10; } else { break 11; }
} while (false);
F344::run($l10, $l11, $l16);
__storeI328($l0 + 3071, $l12);
__storeI328($l0 + 3070, $l9);
$l9 = 1;
break 122;
} while (false);
$t2691 = $l2 & 1;
if ($t2691) { break 9; }
$l9 = 0;
break 4;
} while (false);
$l9 = 1;
$t2692 = (($l2 & 1) === 0);
if ($t2692) { break 3; }
break 8;
} while (false);
$t2693 = $l2 & 1;
if ($t2693) { break 7; }
$l9 = 2;
break 2;
} while (false);
$t2694 = $l2 & 1;
if ($t2694) { break 6; }
$l9 = 3;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
continue 1;
}
} while (false);
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
$l12 = 0;
$t2695 = ($l4 === 0);
if ($t2695) { continue 4; }
break 3;
} while (false);
$l12 = 1;
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
$t2696 = $l4;
if ($t2696) { break 2; }
continue 3;
} while (false);
$l4 = $l1 & 1;
$l12 = 2;
$l8 = $l15;
$l1 = 1;
$t2697 = ($l4 === 0);
if ($t2697) { continue 2; }
} while (false);
break;
}
F344::run($l10, $l11, $l16);
$l9 = 0;
break 111;
} while (false);
if (($addr = $l7 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2698 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l10, $l11, $t2698);
break 110;
} while (false);
__storeI328($l0 + 3071, 2);
$l9 = 1;
break 109;
} while (false);
$l9 = 1;
__storeI328($l0 + 3071, 1);
break 108;
} while (false);
__storeI328($l0 + 3071, 0);
$l9 = 1;
break 107;
} while (false);
__storeI328($l0 + 3070, 3);
$l9 = 1;
break 106;
} while (false);
__storeI328($l0 + 3070, 2);
$l9 = 1;
break 105;
} while (false);
$l9 = 1;
__storeI328($l0 + 3070, 1);
break 104;
} while (false);
__storeI328($l0 + 3070, 0);
$l9 = 1;
break 103;
} while (false);
__storeI328($l0 + 3069, 0);
$l9 = 1;
break 102;
} while (false);
$l9 = 1;
__storeI328($l0 + 3069, 1);
break 101;
} while (false);
do {
do {
do {
$t2699 = F1090::run($l3);
$l4 = $t2699 & 255;
$t2700 = ($l4 === 21);
if ($t2700) { break 1; }
__storeI328($l0 + 3068, $l4);
if (($addr = $l0 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2701 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2702 = ($t2701 >= 1);
if ($t2702) { break 2; }
break 3;
} while (false);
F65::run(($l7 + 792) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2703 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2703;
__storeI64($l7 + 4624, $l8);
if (($addr = $l7 + 800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2704 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2704;
__storeI64($l7 + 4616, $l11);
if (($addr = $l7 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2705 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 4608, $t2705);
do {
do {
do {
$t2706 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0);
if ($t2706) { break 1; }
$t2707 = F341::run(($l7 + 4608) & 0xFFFFFFFF, 1244232);
$t2708 = $t2707 & 1;
if ($t2708) { break 2; }
$t2709 = F341::run(($l7 + 4608) & 0xFFFFFFFF, 1235688);
$t2710 = $t2709 & 1;
if ($t2710) { break 3; }
__storeI328($l0 + 3068, 4);
do {
if (($addr = $l0 + 1992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2711 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2712 = ($t2711 < 1);
if ($t2712) { break 1; }
F64::run(($l0 + 1976) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1980, 0);
__storeI32($l0 + 1976, 1097352);
__storeI64($l0 + 1988, 0);
__storeI32($l0 + 1996, 0);
$l4 = ($l0 + 2624) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2713 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2714 = ($t2713 < 1);
if ($t2714) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 4624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2715 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2715);
if (($addr = $l7 + 4616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2716 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2716);
if (($addr = $l7 + 4608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2717 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2717);
$l9 = 1;
break 105;
} while (false);
$t2718 = ($l8 < 1);
if ($t2718) { break 104; }
F64::run(($l7 + 4608) & 0xFFFFFFFF);
break 104;
} while (false);
$t2719 = ($l8 < 1);
if ($t2719) { break 103; }
F64::run(($l7 + 4608) & 0xFFFFFFFF);
break 103;
} while (false);
$t2720 = ($l8 < 1);
if ($t2720) { break 102; }
F64::run(($l7 + 4608) & 0xFFFFFFFF);
break 102;
} while (false);
F64::run(($l0 + 1976) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1980, 0);
__storeI32($l0 + 1976, 1097352);
__storeI64($l0 + 1988, 0);
__storeI32($l0 + 1996, 0);
do {
if (($addr = $l0 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2721 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2722 = ($t2721 < 1);
if ($t2722) { break 1; }
F64::run(($l0 + 2624) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2628, 0);
__storeI32($l0 + 2624, 1097352);
__storeI64($l0 + 2636, 0);
__storeI32($l0 + 2644, 0);
$l9 = 1;
break 100;
} while (false);
F64::run($l4);
} while (false);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2723 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t2723);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2724 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t2724);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2725 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t2725);
do {
if (($addr = $l0 + 2640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2726 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2727 = ($t2726 < 1);
if ($t2727) { break 1; }
F64::run(($l0 + 2624) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2628, 0);
__storeI32($l0 + 2624, 1097352);
__storeI64($l0 + 2636, 0);
__storeI32($l0 + 2644, 0);
$l9 = 1;
break 98;
} while (false);
$l9 = 1;
$t2728 = F383::run(1219592, $l4);
__storeI328($l0 + 3066, $t2728 & 1);
$l4 = 0;
do {
$t2729 = ($l11 !== 8);
if ($t2729) { break 1; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2730 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($t2730 === 7310016644531187297));
} while (false);
__storeI328($l0 + 3067, $l4);
break 97;
} while (false);
__storeI3216($l0 + 3064, 256);
$l9 = 1;
break 96;
} while (false);
__storeI3216($l0 + 3064, 0);
$l9 = 1;
break 95;
} while (false);
$l9 = 1;
__storeI3216($l0 + 3064, 1);
break 94;
} while (false);
__storeI328($l0 + 3062, 0);
$t2731 = ($l11 !== 8);
if ($t2731) { break 2; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2732 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($t2732 === 7812726301368083819));
} while (false);
__storeI328($l0 + 3063, $l4);
$l9 = 1;
break 92;
} while (false);
__storeI328($l0 + 3063, 0);
$l9 = 1;
$t2733 = ($l11 !== 10);
if ($t2733) { break 91; }
$t2734 = F21::run($l14, 1059231, 10);
$t2735 = $t2734;
if ($t2735) { break 91; }
$l9 = 1;
__storeI328($l0 + 3066, 1);
break 91;
} while (false);
__storeI3216($l0 + 3104, 0);
$l9 = 1;
break 90;
} while (false);
$l9 = 1;
__storeI3216($l0 + 3104, 1);
break 89;
} while (false);
$l9 = 0;
$t2736 = F63::run(1219280, $l4);
$l4 = $t2736;
$t2737 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t2737) { break 88; }
do {
$t2738 = ($l12 === 65);
if ($t2738) { break 1; }
$t2739 = ($l4 > 4);
if ($t2739) { break 89; }
} while (false);
__storeI328($l0 + 3101, (($l4 < 5)) ? (((__shru64(8606712321, ($l4 << (3 & 63)))) & 0xFFFFFFFF)) : 0);
$l9 = 1;
$t2740 = ($l12 !== 65);
if ($t2740) { break 88; }
__storeI328($l0 + 3102, 0);
__storeI328($l0 + 3103, (int)(($l4 === 5)));
break 88;
} while (false);
__storeI328($l0 + 3097, 0);
$l9 = 1;
break 87;
} while (false);
$l9 = 1;
__storeI328($l0 + 3097, 1);
break 86;
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2741 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2742 = ($t2741 === 1869903201);
if ($t2742) { break 2; }
} while (false);
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2743 = \ord($__bloodpdfEngineM[$addr]);
$t2744 = ($t2743 !== 1);
if ($t2744) { break 84; }
do {
do {
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2745 = \ord($__bloodpdfEngineM[$addr]);
$t2746 = ($t2745 + 4294967295) & 0xFFFFFFFF;
if ($t2746 === 0) { break 2; } elseif ($t2746 === 1) { break 1; } else { break 86; }
} while (false);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2747 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2747;
__storeI328($l0 + 3100, 0);
__storeI64($l0 + 2936, 0);
__storeF64($l0 + 2944, $l20);
$l9 = 1;
break 85;
} while (false);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2748 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2748;
__storeI328($l0 + 3100, 0);
__storeF64($l0 + 2936, $l20);
__storeI64($l0 + 2944, 0);
$l9 = 1;
break 84;
} while (false);
__storeI64($l0 + 2936, 0);
__storeI328($l0 + 3100, 0);
__storeI64($l0 + 2944, 0);
$l9 = 1;
break 83;
} while (false);
do {
$t2749 = ($l11 !== 4);
if ($t2749) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2750 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2751 = ($t2750 !== 1701736302);
if ($t2751) { break 1; }
__storeI328($l0 + 3061, 0);
__storeI3216($l0 + 3059, 0);
$l9 = 1;
break 83;
} while (false);
F704::run(($l7 + 4664) & 0xFFFFFFFF, $l4);
$l8 = 0;
if (($addr = $l7 + 4664) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2752 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t2752;
do {
if (($addr = $l7 + 4672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2753 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2753;
$t2754 = ($l15 !== 0);
if ($t2754) { break 1; }
if (($addr = $l7 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2755 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l12, 0, $t2755);
break 83;
} while (false);
$l11 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l2 = 0;
if (($addr = $l7 + 4680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2756 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2756;
$l1 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l12 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l2;
$l4 = $l9;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t2757 = ($l11 === $l8);
if ($t2757) { break 2; }
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
$t2758 = F63::run(1219256, $l4);
$t2759 = $t2758;
if ($t2759 === 0) { continue 1; } elseif ($t2759 === 1) { break 4; } elseif ($t2759 === 2) { break 5; } else { break 3; }
}
} while (false);
F344::run($l12, $l15, $l16);
$l9 = 1;
__storeI328($l0 + 3061, $l1 & 1);
__storeI328($l0 + 3060, $l14 & 1);
__storeI328($l0 + 3059, $l10 & 1);
break 87;
} while (false);
F344::run($l12, $l15, $l16);
$l9 = 0;
break 86;
} while (false);
$l14 = 1;
break 2;
} while (false);
$l1 = 1;
} while (false);
$l2 = $l10;
continue 1;
}
} while (false);
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2760 = \ord($__bloodpdfEngineM[$addr]);
$t2761 = ($t2760 !== 1);
if ($t2761) { break 81; }
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2762 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2762;
if (($addr = $l7 + 5281) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2763 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 4688, $t2763);
if (($addr = $l7 + 5284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2764 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 4691, $t2764);
$t2765 = (((($l4 + 4294967295) & 0xFFFFFFFF) & 255) >= 2);
if ($t2765) { break 81; }
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2766 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2766;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2767 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2552, $t2767);
__storeI328($l0 + 2568, $l4);
__storeI328($l0 + 3058, 0);
if (($addr = $l7 + 4688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2768 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 2569, $t2768);
if (($addr = $l7 + 4691) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2769 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 2572, $t2769);
__storeF64($l0 + 2560, $l20);
$l9 = 1;
break 81;
} while (false);
F1074::run(($l7 + 736) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2770 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2771 = ($t2770 !== 1);
if ($t2771) { break 80; }
if (($addr = $l7 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2772 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2772;
$t2773 = (((int)(((\unpack('e', \pack('q', $l8))[1]) >= (0.0)))) === 0);
if ($t2773) { break 80; }
$l9 = 1;
__storeI328($l0 + 3057, 1);
__storeI64($l0 + 2848, $l8);
break 80;
} while (false);
$l9 = 0;
$t2774 = F63::run(1220144, $l4);
$l4 = $t2774;
$t2775 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t2775) { break 79; }
do {
$t2776 = ($l4 < 6);
if ($t2776) { break 1; }
if (($addr = $l1 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2777 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2777;
} while (false);
__storeI328($l0 + 3055, $l4);
break 70;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l4;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l4;
$l2 = __mul32((($l16 & 0xFFFFFFFF)), 24);
$l8 = $l16;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t2778 = ($l15 === $l8);
if ($t2778) { break 1; }
$l4 = ($l12 + $l2) & 0xFFFFFFFF;
$t2779 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l11 = $t2779;
$t2780 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l9) ? (((($l11 >> 56) & 255)) & 31) : $t2780), -7);
$t2781 = ((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2781) { break 4; }
$l16 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$t2782 = ($l11 & 0xFFFFFFFF);
if ($t2782 === 0) { break 3; } elseif ($t2782 === 1) { break 4; } elseif ($t2782 === 2) { break 2; } else { break 3; }
} while (false);
F344::run($l12, $l15, $l63);
$l9 = 1;
$t2783 = (($l10 & 1) === 0);
if ($t2783) { break 81; }
__storeF64($l0 + 2968, $l20);
__storeF64($l0 + 2840, $l19);
__storeI328($l0 + 3122, $l14 & 1);
__storeI328($l0 + 3121, $l1 & 1);
break 86;
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2784 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2785 = F21::run(($l9) ? $l4 : $t2784, 1058123, 9);
$t2786 = $t2785;
if ($t2786) { break 2; }
$l4 = 1;
$t2787 = $l14 & 1;
if ($t2787) { break 5; }
continue 7;
} while (false);
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2788 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2789 = F21::run(($l9) ? $l4 : $t2788, 1056839, 7);
$t2790 = ($t2789 === 0);
if ($t2790) { break 3; }
} while (false);
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l4, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2791 = \ord($__bloodpdfEngineM[$addr]);
$t2792 = ($t2791 !== 1);
if ($t2792) { break 3; }
$t2793 = $l10 & 1;
if ($t2793) { break 3; }
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2794 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2794;
$l20 = 0.0;
do {
do {
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2795 = \ord($__bloodpdfEngineM[$addr]);
$t2796 = ($t2795 + 4294967295) & 0xFFFFFFFF;
if ($t2796 === 0) { break 2; } elseif ($t2796 === 1) { break 1; } else { break 5; }
} while (false);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2797 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2797;
$l19 = 0.0;
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l10 = 1;
continue 1;
}
} while (false);
$l4 = 1;
$t2798 = (($l1 & 1) === 0);
if ($t2798) { continue 2; }
} while (false);
break;
}
break;
}
F344::run($l12, $l15, $l63);
break 73;
} while (false);
$l9 = 0;
$t2799 = F63::run(1220168, $l4);
$l4 = $t2799;
$t2800 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t2800) { break 77; }
do {
$t2801 = ($l4 < 4);
if ($t2801) { break 1; }
if (($addr = $l1 + 3053) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2802 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2802;
} while (false);
__storeI328($l0 + 3053, $l4);
break 68;
} while (false);
if (($addr = $l1 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2803 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2803;
$l4 = (($l4 === 4)) ? 1 : $l4;
break 8;
} while (false);
$l4 = 6;
break 7;
} while (false);
if (($addr = $l1 + 3052) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2804 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2804;
break 6;
} while (false);
$l4 = 3;
break 5;
} while (false);
$l4 = 5;
break 4;
} while (false);
$l4 = 2;
break 3;
} while (false);
$l4 = 1;
break 2;
} while (false);
$l4 = 4;
} while (false);
__storeI328($l0 + 3052, $l4);
break 59;
} while (false);
do {
do {
$t2805 = ($l11 !== 6);
if ($t2805) { break 1; }
$t2806 = F21::run($l14, 1055763, 6);
$t2807 = $t2806;
if ($t2807) { break 1; }
$l8 = 0;
break 2;
} while (false);
F1074::run(($l7 + 720) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2808 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2809 = ($t2808 !== 1);
if ($t2809) { break 68; }
if (($addr = $l7 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2810 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2810;
} while (false);
do {
$t2811 = ($l12 !== 50);
if ($t2811) { break 1; }
__storeI64($l0 + 2824, $l8);
break 59;
} while (false);
__storeI64($l0 + 2832, $l8);
break 58;
} while (false);
F889::run(($l7 + 704) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2812 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2813 = ($t2812 !== 1);
if ($t2813) { break 66; }
if (($addr = $l7 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2814 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2814;
$t2815 = (((int)(($l20 >= (1.0)))) === 0);
if ($t2815) { break 66; }
$t2816 = (((int)(($l20 <= (1000.0)))) === 0);
if ($t2816) { break 66; }
$t2817 = F372::run($l20, 100.0, 900.0);
$l20 = $t2817;
__storeI3216($l0 + 3012, (($l20 != $l20)) ? 0 : (__sat_u32((__fmin((__fmax($l20, (0.0))), (65535.0))))));
break 57;
} while (false);
if (($addr = $l7 + 4720) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2818 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 4736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2819 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t2818, 0, $t2819);
break 65;
} while (false);
do {
$t2820 = ($l11 !== 12);
if ($t2820) { break 1; }
$t2821 = F21::run($l14, 1053324, 12);
$t2822 = $t2821;
if ($t2822) { break 1; }
if (($addr = $l1 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2823 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 3028, $t2823);
break 56;
} while (false);
if (($addr = $l1 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2824 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3119) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2825 = \ord($__bloodpdfEngineM[$addr]);
$t2826 = F1062::run($l3, $t2824, $t2825);
$l8 = $t2826;
$t2827 = (($l8 & 255) !== 1);
if ($t2827) { break 64; }
__storeI6432($l0 + 3028, (($l8 >> 8) & 72057594037927935));
break 55;
} while (false);
do {
$t2828 = ($l11 !== 4);
if ($t2828) { break 1; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2829 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2830 = ($t2829 !== 1701736302);
if ($t2830) { break 1; }
$l4 = ($l0 + 1904) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2831 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2832 = ($t2831 === 0);
if ($t2832) { break 1; }
$t2833 = __loadI6432U($l4);
F85::run($t2833);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 55;
} while (false);
__storeI64($l7 + 10504, 0);
__storeI64($l7 + 10496, 0);
__storeI64($l7 + 10488, 0);
F65::run(($l7 + 664) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2834 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10480, $t2834);
if (($addr = $l7 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2835 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10472, $t2835);
if (($addr = $l7 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2836 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10464, $t2836);
F670::run(($l7 + 640) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF);
if (($addr = $l7 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2837 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2837;
__storeI64($l7 + 9376, $l8);
if (($addr = $l7 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2838 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2838;
__storeI64($l7 + 9368, $l11);
if (($addr = $l7 + 644) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2839 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 9364, $t2839);
if (($addr = $l7 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2840 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2840;
__storeI32($l7 + 9360, $l2);
$l4 = 0;
do {
$l9 = (int)(($l8 < -6917529027641081856));
$t2841 = ((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4);
if ($t2841) { break 1; }
$t2842 = __loadI32((($l9) ? (($l7 + 9360) & 0xFFFFFFFF) : $l2));
$l4 = (int)(($t2842 === 1701736302));
} while (false);
do {
$t2843 = ($l8 < 1);
if ($t2843) { break 1; }
F64::run(($l7 + 9360) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 10480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2844 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2844;
do {
do {
$t2845 = $l4;
if ($t2845) { break 1; }
if (($addr = $l7 + 10472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2846 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t2846;
$t2847 = ($l15 !== 0);
if ($t2847) { break 2; }
} while (false);
$t2848 = ($l8 < 1);
if ($t2848) { break 59; }
F64::run(($l7 + 10464) & 0xFFFFFFFF);
break 59;
} while (false);
$l10 = ((($l7 + 10000) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l7 + 9776) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l1 = ((($l7 + 9720) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = ((($l7 + 9440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l17 = ((($l7 + 9384) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t2849 = !(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN));
if ($t2849) { break 1; }
if (($addr = $l7 + 10464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2850 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 10480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2851 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (($t2851 < -6917529027641081856)) ? (($l7 + 10464) & 0xFFFFFFFF) : $t2850;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2852 = ($l15 !== $l8);
if ($t2852) { break 1; }
$l8 = $l15;
break 4;
} while (false);
$t2853 = __loadI648U($l4);
$l11 = $t2853;
$t2854 = ((32 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2854) { break 3; }
$t2855 = (((((__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0);
if ($t2855) { break 3; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
if (($addr = $l7 + 10480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2856 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2857 = ($t2856 >= 1);
if ($t2857) { break 2; }
break 4;
} while (false);
$l16 = ((($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l8;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = (int)(($l16 === $l11));
$t2858 = $l9;
if ($t2858) { break 2; }
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2859 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2859;
$t2860 = ($l2 === 40);
if ($t2860) { break 1; }
do {
$t2861 = ($l2 > 32);
if ($t2861) { break 1; }
$t2862 = (((__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1;
if ($t2862) { break 2; }
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 2;
} while (false);
break;
}
$l16 = $l11;
} while (false);
F67::run(($l7 + 616) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF, $l8, $l16);
if (($addr = $l7 + 632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2863 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2863;
__storeI64($l7 + 10352, $l8);
if (($addr = $l7 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2864 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10344, $t2864);
if (($addr = $l7 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2865 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10336, $t2865);
F670::run(($l7 + 592) & 0xFFFFFFFF, ($l7 + 10336) & 0xFFFFFFFF);
if (($addr = $l7 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2866 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t2866;
__storeI64($l7 + 10456, $l70);
if (($addr = $l7 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2867 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10448, $t2867);
if (($addr = $l7 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2868 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10440, $t2868);
do {
$t2869 = ($l8 < 1);
if ($t2869) { break 1; }
F64::run(($l7 + 10336) & 0xFFFFFFFF);
} while (false);
do {
$t2870 = $l9;
if ($t2870) { break 1; }
if (($addr = $l7 + 10464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2871 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 10480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2872 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (((($t2872 < -6917529027641081856)) ? (($l7 + 10464) & 0xFFFFFFFF) : $t2871) + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2873 = \ord($__bloodpdfEngineM[$addr]);
$t2874 = ($t2873 === 40);
if ($t2874) { break 3; }
} while (false);
do {
$t2875 = ($l70 < 1);
if ($t2875) { break 1; }
F64::run(($l7 + 10440) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 10480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2876 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2877 = ($t2876 < 1);
if ($t2877) { break 3; }
} while (false);
F64::run(($l7 + 10464) & 0xFFFFFFFF);
break 2;
} while (false);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l11 = ((($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l16;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 0;
$l8 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2878 = ($l11 !== $l8);
if ($t2878) { break 1; }
$l63 = $l11;
break 5;
} while (false);
do {
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2879 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t2879;
$t2880 = ($l9 !== 41);
if ($t2880) { break 1; }
$t2881 = $l2;
if ($t2881) { break 1; }
$l63 = $l8;
break 5;
} while (false);
do {
do {
do {
$t2882 = ($l9 + 4294967256) & 0xFFFFFFFF;
if ($t2882 === 0) { break 1; } elseif ($t2882 === 1) { break 2; } else { break 3; }
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t2883 = $l2;
if ($t2883) { break 2; }
F45::run(9434904, 133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t2884 = ($l9 > $l2);
if ($t2884) { break 4; }
$l2 = $l9;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
continue 1;
}
} while (false);
if (($addr = $l7 + 10504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2885 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2885;
if (($addr = $l7 + 10488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2886 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2886;
do {
if (($addr = $l7 + 10496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2887 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2887;
$t2888 = (((int)(($l11 === 0))) === 0);
if ($t2888) { break 1; }
$l9 = 0;
$t2889 = ($l8 === 0);
if ($t2889) { break 67; }
F85::run($l4);
break 67;
} while (false);
if (($addr = $l7 + 10492) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2890 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2890;
do {
if (($addr = $l0 + 1920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2891 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2892 = ($t2891 === 0);
if ($t2892) { break 1; }
$t2893 = __loadI6432U($l0 + 1904);
F85::run($t2893);
} while (false);
__storeI64($l0 + 1920, $l8);
__storeI64($l0 + 1912, $l11);
__storeI32($l0 + 1908, $l2);
__storeI32($l0 + 1904, $l4);
break 57;
} while (false);
F45::run(9434904, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F67::run(($l7 + 568) & 0xFFFFFFFF, ($l7 + 10464) & 0xFFFFFFFF, $l16, $l63);
if (($addr = $l7 + 584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2894 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10432, $t2894);
if (($addr = $l7 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2895 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10424, $t2895);
if (($addr = $l7 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2896 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 10416, $t2896);
F688::run(($l7 + 9336) & 0xFFFFFFFF, ($l7 + 10416) & 0xFFFFFFFF, 44);
$l4 = (int)(($l11 !== $l8));
do {
if (($addr = $l7 + 10432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2897 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2898 = ($t2897 < 1);
if ($t2898) { break 1; }
F64::run(($l7 + 10416) & 0xFFFFFFFF);
} while (false);
$l8 = $l4;
if (($addr = $l7 + 9352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2899 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2899;
if (($addr = $l7 + 9344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2900 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t2900;
if (($addr = $l7 + 9336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2901 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2901;
$t2902 = F63::run(1218800, ($l7 + 10440) & 0xFFFFFFFF);
$l2 = $t2902;
do {
$t2903 = ($l70 < 1);
if ($t2903) { break 1; }
F64::run(($l7 + 10440) & 0xFFFFFFFF);
} while (false);
$l8 = (\is_int($v64 = $l63 + $l8) ? $v64 : __add64($l63, $l8));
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
$t2904 = $l2;
if ($t2904 === 0) { break 2; } elseif ($t2904 === 1) { break 4; } elseif ($t2904 === 2) { break 4; } elseif ($t2904 === 3) { break 5; } elseif ($t2904 === 4) { break 5; } elseif ($t2904 === 5) { break 5; } elseif ($t2904 === 6) { break 6; } elseif ($t2904 === 7) { break 7; } elseif ($t2904 === 8) { break 7; } elseif ($t2904 === 9) { break 7; } elseif ($t2904 === 10) { break 9; } elseif ($t2904 === 11) { break 12; } elseif ($t2904 === 12) { break 1; } elseif ($t2904 === 13) { break 13; } elseif ($t2904 === 14) { break 14; } elseif ($t2904 === 15) { break 6; } elseif ($t2904 === 16) { break 8; } elseif ($t2904 === 17) { break 15; } elseif ($t2904 === 18) { break 11; } elseif ($t2904 === 19) { break 11; } elseif ($t2904 === 20) { break 16; } else { break 33; }
} while (false);
$t2905 = ((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2905) { break 2; }
break 32;
} while (false);
$t2906 = ($l11 === 0);
if ($t2906) { break 31; }
} while (false);
F890::run(($l7 + 9312) & 0xFFFFFFFF, $l4, $l6);
if (($addr = $l7 + 9328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2907 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7 + 9312) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2908 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2908;
$l21 = ($l2) ? $t2907 : (0.0);
if (($addr = $l7 + 9320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2909 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = ($l2) ? $t2909 : (0.0);
$t2910 = ($l11 === 1);
if ($t2910) { break 14; }
F890::run(($l7 + 9288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
F344::run($l4, $l11, $l16);
$l20 = 0.0;
$l19 = 0.0;
if (($addr = $l7 + 9288) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2911 = \ord($__bloodpdfEngineM[$addr]);
$t2912 = ($t2911 === 0);
if ($t2912) { break 29; }
if (($addr = $l7 + 9304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2913 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2913;
if (($addr = $l7 + 9296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2914 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2914;
break 29;
} while (false);
$t2915 = ($l11 === 0);
if ($t2915) { break 18; }
F890::run(($l7 + 10392) & 0xFFFFFFFF, $l4, $l6);
F344::run($l4, $l11, $l16);
if (($addr = $l7 + 10392) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2916 = \ord($__bloodpdfEngineM[$addr]);
$t2917 = ($t2916 !== 1);
if ($t2917) { continue 30; }
if (($addr = $l7 + 10408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2918 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2918;
if (($addr = $l7 + 10400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2919 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2919;
do {
$t2920 = ($l2 !== 1);
if ($t2920) { break 1; }
__storeI64($l7 + 8416, 0);
__storeF64($l7 + 8408, $l20);
__storeI64($l7 + 8400, 0);
__storeF64($l7 + 8392, $l19);
__storeI328($l7 + 8384, 0);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 8384) & 0xFFFFFFFF);
continue 31;
} while (false);
__storeF64($l7 + 8856, $l20);
__storeI64($l7 + 8848, 0);
__storeF64($l7 + 8840, $l19);
__storeI64($l7 + 8832, 0);
__storeI328($l7 + 8824, 0);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 8824) & 0xFFFFFFFF);
continue 30;
} while (false);
$t2921 = ($l11 === 0);
if ($t2921) { break 17; }
F889::run(($l7 + 264) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2922 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2923 = ($t2922 !== 1);
if ($t2923) { break 28; }
if (($addr = $l7 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2924 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2924;
$t2925 = ($l2 !== 3);
if ($t2925) { break 13; }
do {
$t2926 = ($l11 === 1);
if ($t2926) { break 1; }
F889::run(($l7 + 248) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2927 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2927;
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2928 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2928;
F344::run($l4, $l11, $l16);
$l19 = (($l63 === 0)) ? $l20 : $l19;
break 27;
} while (false);
F344::run($l4, 1, $l16);
$l19 = $l20;
break 26;
} while (false);
$t2929 = ($l11 === 0);
if ($t2929) { break 16; }
F886::run(($l7 + 280) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2930 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t2930;
if (($addr = $l7 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2931 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2931;
F344::run($l4, $l11, $l16);
$t2932 = ($l63 !== 1);
if ($t2932) { continue 28; }
__storeI328($l7 + 10280, 2);
__storeI64($l7 + 10288, $l70);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10280) & 0xFFFFFFFF);
continue 28;
} while (false);
$t2933 = ($l11 === 0);
if ($t2933) { break 15; }
F886::run(($l7 + 312) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2934 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2935 = ($t2934 !== 1);
if ($t2935) { break 26; }
if (($addr = $l7 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2936 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2936;
do {
$t2937 = ($l2 !== 7);
if ($t2937) { break 1; }
$t2938 = ($l11 === 1);
if ($t2938) { break 13; }
F886::run(($l7 + 296) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2939 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t2939;
if (($addr = $l7 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2940 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t2940;
F344::run($l4, $l11, $l16);
$t2941 = ($l70 !== 1);
if ($t2941) { break 24; }
__storeI64($l7 + 10232, $l63);
__storeI328($l7 + 10224, 3);
__storeI64($l7 + 10240, $l71);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10224) & 0xFFFFFFFF);
continue 28;
} while (false);
F344::run($l4, $l11, $l16);
$t2942 = ($l2 !== 9);
if ($t2942) { break 23; }
__storeI64($l7 + 10176, $l63);
__storeI328($l7 + 10168, 5);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10168) & 0xFFFFFFFF);
continue 27;
} while (false);
$t2943 = !((15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2943) { break 25; }
break 2;
} while (false);
$t2944 = !((5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2944) { break 24; }
} while (false);
F889::run(($l7 + 408) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2945 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2945;
if (($addr = $l7 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2946 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t2946;
F889::run(($l7 + 392) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2947 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2947;
if (($addr = $l7 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2948 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t2948;
$l2 = (int)(($l2 === 10));
$l9 = ($l4 + (($l2) ? 48 : 96)) & 0xFFFFFFFF;
F889::run(($l7 + 376) & 0xFFFFFFFF, $l9);
if (($addr = $l7 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2949 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t2949;
if (($addr = $l7 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2950 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t2950;
F889::run(($l7 + 360) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$l63 = ($l2) ? 4 : 12;
$t2951 = !(($l63 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2951) { break 10; }
if (($addr = $l7 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2952 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l65 = $t2952;
if (($addr = $l7 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2953 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t2953;
F889::run(($l7 + 344) & 0xFFFFFFFF, ($l4 + (__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l63 = $l63 | 1;
$t2954 = !(($l63 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2954) { break 11; }
if (($addr = $l7 + 352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2955 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t2955;
if (($addr = $l7 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2956 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l62 = $t2956;
F889::run(($l7 + 328) & 0xFFFFFFFF, ($l4 + (__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
if (($addr = $l7 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2957 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2957;
if (($addr = $l7 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2958 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l78 = $t2958;
F344::run($l4, $l11, $l16);
__storeF64($l7 + 10096, (($l62 === 0)) ? (0.0) : ((\unpack('e', \pack('q', $l59))[1]) * (0.75)));
__storeF64($l7 + 10088, (($l65 === 0)) ? (1.0) : $l74);
__storeF64($l7 + 10080, (($l72 === 0)) ? (0.0) : $l21);
__storeF64($l7 + 10072, (($l71 === 0)) ? (0.0) : $l19);
__storeF64($l7 + 10064, (($l70 === 0)) ? (1.0) : $l20);
__storeI328($l7 + 10056, 6);
__storeF64($l7 + 10104, (($l63 === 0)) ? (0.0) : ($l78 * (0.75)));
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10056) & 0xFFFFFFFF);
continue 24;
} while (false);
$t2959 = ($l11 === 0);
if ($t2959) { break 11; }
F886::run(($l7 + 488) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2960 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t2960;
if (($addr = $l7 + 488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2961 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2961;
F344::run($l4, $l11, $l16);
$t2962 = ($l63 !== 1);
if ($t2962) { continue 23; }
do {
$t2963 = (($l12 & 1) === 0);
if ($t2963) { break 1; }
__storeI64($l7 + 9672, $l70);
__storeI328($l7 + 9664, (($l2 === 18)) ? 8 : 9);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9664) & 0xFFFFFFFF);
$l12 = 1;
continue 24;
} while (false);
$t2964 = F218::run((\unpack('e', \pack('q', $l70))[1]) * (0.017453292519943295));
$l20 = $t2964;
__storeI328($l7 + 9608, 1);
$l4 = (int)(($l2 === 18));
__storeF64($l7 + 9624, ($l4) ? $l20 : (1.0));
__storeF64($l7 + 9616, ($l4) ? (1.0) : $l20);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9608) & 0xFFFFFFFF);
$l12 = 0;
continue 23;
} while (false);
$t2965 = ($l11 === 0);
if ($t2965) { break 10; }
F891::run(($l7 + 10360) & 0xFFFFFFFF, $l4, $l6);
if (($addr = $l7 + 10360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2966 = \ord($__bloodpdfEngineM[$addr]);
$t2967 = ($t2966 === 0);
if ($t2967) { break 16; }
F344::run($l4, $l11, $l16);
break 17;
} while (false);
$t2968 = ($l11 === 0);
if ($t2968) { break 9; }
F889::run(($l7 + 440) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2969 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2969;
F344::run($l4, $l11, $l16);
$t2970 = ($l63 === 0);
if ($t2970) { continue 21; }
__storeI64($l7 + 9960, 4607182418800017408);
__storeI64($l7 + 9952, 4607182418800017408);
__storeI328($l7 + 9944, 1);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9944) & 0xFFFFFFFF);
continue 21;
} while (false);
$t2971 = !((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2971) { break 19; }
F889::run(($l7 + 472) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2972 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2972;
if (($addr = $l7 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2973 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2973;
F889::run(($l7 + 456) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2974 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2974;
if (($addr = $l7 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2975 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t2975;
F344::run($l4, $l11, $l16);
__storeF64($l7 + 9896, (($l63 === 0)) ? (1.0) : $l20);
__storeI328($l7 + 9888, 1);
__storeF64($l7 + 9904, (($l70 === 0)) ? (1.0) : $l19);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9888) & 0xFFFFFFFF);
continue 20;
} while (false);
$t2976 = ($l11 === 0);
if ($t2976) { break 7; }
F891::run(($l7 + 10360) & 0xFFFFFFFF, $l4, $l6);
F344::run($l4, $l11, $l16);
if (($addr = $l7 + 10360) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2977 = \ord($__bloodpdfEngineM[$addr]);
$t2978 = ($t2977 !== 1);
if ($t2978) { break 12; }
do {
if (($addr = $l7 + 10384) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2979 = \ord($__bloodpdfEngineM[$addr]);
$t2980 = ($t2979 !== 1);
if ($t2980) { break 1; }
if (($addr = $l7 + 10368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2981 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2981;
$t2982 = ($l20 > (0.0));
if ($t2982) { break 12; }
} while (false);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI64($l14 + 16, 0);
__storeI64($l14 + 24, 0);
__storeI328($l7 + 9776, 0);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9776) & 0xFFFFFFFF);
$l12 = 1;
continue 19;
} while (false);
$t2983 = !((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2983) { break 17; }
F889::run(($l7 + 552) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2984 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l74 = $t2984;
if (($addr = $l7 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2985 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l70 = $t2985;
F889::run(($l7 + 536) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if (($addr = $l7 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2986 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t2986;
if (($addr = $l7 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2987 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l71 = $t2987;
F889::run(($l7 + 520) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
if (($addr = $l7 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2988 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l78 = $t2988;
if (($addr = $l7 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2989 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t2989;
F886::run(($l7 + 504) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
if (($addr = $l7 + 512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2990 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t2990;
if (($addr = $l7 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2991 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t2991;
F344::run($l4, $l11, $l16);
$t2992 = ($l63 !== 1);
if ($t2992) { continue 18; }
$l21 = (($l71 === 0)) ? (0.0) : $l20;
$l20 = (($l72 === 0)) ? (0.0) : $l78;
do {
$l74 = (($l70 === 0)) ? (0.0) : $l74;
$l4 = (int)(($l74 != (0.0)));
$t2993 = $l4;
if ($t2993) { break 1; }
$t2994 = ($l21 != (0.0));
if ($t2994) { break 1; }
$t2995 = ($l20 != (0.0));
if ($t2995) { break 10; }
} while (false);
$l78 = (($l74 * $l74) + ($l21 * $l21)) + ($l20 * $l20);
$t2996 = ($l20 != (0.0));
if ($t2996) { break 8; }
$t2997 = ($l78 > (0.0));
if ($t2997) { break 7; }
break 8;
} while (false);
F344::run($l4, 1, $l16);
$l20 = 0.0;
$l19 = 0.0;
break 15;
} while (false);
F344::run($l4, $l11, $l16);
$l4 = (int)(($l2 === 4));
$l19 = ($l4) ? (1.0) : $l20;
$l20 = ($l4) ? $l20 : (1.0);
break 13;
} while (false);
F344::run($l4, 1, $l16);
break 11;
} while (false);
F48::run(9434904, 438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(9434904, 447);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F344::run($l4, 0, $l16);
continue 12;
} while (false);
$t2998 = ($l12 | ($l4 & ((int)(($l21 != (0.0)))))) & 1;
if ($t2998) { break 1; }
$t2999 = F218::run($l19 * (0.017453292519943295));
$l20 = $t2999;
__storeI328($l7 + 9496, 1);
$l4 = (int)(($l74 == (0.0)));
__storeF64($l7 + 9512, ($l4) ? (1.0) : $l20);
__storeF64($l7 + 9504, ($l4) ? $l20 : (1.0));
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9496) & 0xFFFFFFFF);
$l12 = 0;
continue 11;
} while (false);
do {
$t3000 = ($l78 != (0.0));
if ($t3000) { break 1; }
__storeI64($l3, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 24, 0);
__storeI328($l7 + 9440, 0);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9440) & 0xFFFFFFFF);
continue 11;
} while (false);
$l19 = $l19 * (0.008726646259971648);
$t3001 = F219::run($l19);
$l79 = $t3001;
$t3002 = F218::run($l19);
$l80 = $t3002;
$t3003 = F219::run($l19);
$l81 = $t3003;
$t3004 = F219::run($l19);
$l82 = $t3004;
__storeI64($l17, 0);
__storeI64($l17 + 8, 0);
__storeI328($l7 + 9384, 6);
$l19 = sqrt($l78);
$l74 = __fdiv($l74, $l19);
$l20 = __fdiv($l20, $l19);
$l83 = $l20 * $l20;
$l78 = ($l74 * $l74) + $l83;
$t3005 = $l78 + $l78;
$l78 = $l81 * $l82;
__storeF64($l7 + 9416, (1.0) - ($t3005 * $l78));
$l19 = __fdiv($l21, $l19);
$l21 = ($l19 * $l19) + $l83;
__storeF64($l7 + 9392, (1.0) - (($l21 + $l21) * $l78));
$l19 = ($l74 * $l19) * $l78;
$l20 = $l20 * ($l79 * $l80);
$l21 = $l19 - $l20;
__storeF64($l7 + 9408, $l21 + $l21);
$l20 = $l20 + $l19;
__storeF64($l7 + 9400, $l20 + $l20);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9384) & 0xFFFFFFFF);
continue 10;
} while (false);
__storeI328($l7 + 9552, 2);
__storeF64($l7 + 9560, (($l20 < (0.0))) ? (-$l19) : $l19);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9552) & 0xFFFFFFFF);
continue 9;
} while (false);
__storeF64($l7 + 9840, $l20);
__storeI328($l7 + 9832, 7);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9832) & 0xFFFFFFFF);
$l12 = 1;
continue 8;
} while (false);
__storeI64($l1, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 24, 0);
__storeI328($l7 + 9720, 0);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9720) & 0xFFFFFFFF);
$l12 = 1;
continue 7;
} while (false);
F889::run(($l7 + 424) & 0xFFFFFFFF, $l4);
if (($addr = $l7 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3006 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l63 = $t3006;
F344::run($l4, $l11, $l16);
$t3007 = ($l63 === 0);
if ($t3007) { continue 6; }
} while (false);
__storeI64($l10, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 24, 0);
__storeI328($l7 + 10000, 0);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10000) & 0xFFFFFFFF);
continue 5;
} while (false);
__storeI64($l7 + 10120, $l63);
__storeI328($l7 + 10112, 4);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 10112) & 0xFFFFFFFF);
continue 4;
} while (false);
__storeF64($l7 + 9240, $l19);
__storeF64($l7 + 9232, $l20);
__storeI328($l7 + 9224, 1);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 9224) & 0xFFFFFFFF);
continue 3;
} while (false);
__storeF64($l7 + 5288, $l19);
__storeF64($l7 + 5280, $l21);
__storeF64($l7 + 5272, $l20);
__storeF64($l7 + 5264, $l74);
__storeI328($l7 + 5256, 0);
F892::run(($l7 + 10488) & 0xFFFFFFFF, ($l7 + 5256) & 0xFFFFFFFF);
continue 2;
} while (false);
F344::run($l4, $l11, $l16);
continue 1;
}
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3008 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3009 = ($t3008 !== 1701736302);
if ($t3009) { break 1; }
$l4 = ($l0 + 1784) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3010 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3011 = ($t3010 === 0);
if ($t3011) { break 1; }
$t3012 = __loadI6432U($l4);
F85::run($t3012);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 53;
} while (false);
$l9 = 0;
if (($addr = $l0 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3013 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1093::run(($l7 + 4744) & 0xFFFFFFFF, $l3, $t3013, $l6, 0);
do {
if (($addr = $l7 + 4752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3014 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3015 = (((int)(($t3014 === 0))) === 0);
if ($t3015) { break 1; }
if (($addr = $l7 + 4760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3016 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3017 = ($t3016 === 0);
if ($t3017) { break 62; }
$t3018 = __loadI6432U($l7 + 4744);
F85::run($t3018);
break 62;
} while (false);
$l4 = ($l0 + 1784) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 1800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3019 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3020 = ($t3019 === 0);
if ($t3020) { break 1; }
$t3021 = __loadI6432U($l4);
F85::run($t3021);
} while (false);
if (($addr = $l7 + 4760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3022 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t3022);
if (($addr = $l7 + 4752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3023 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t3023);
if (($addr = $l7 + 4744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3024 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t3024);
break 52;
} while (false);
F1103::run($l0, $l12, $l3, $l6);
break 51;
} while (false);
__storeF64($l0 + 784, $l20);
break 50;
} while (false);
__storeF64($l0 + 776, $l20);
break 49;
} while (false);
__storeF64($l0 + 768, $l20);
break 48;
} while (false);
__storeF64($l0 + 760, $l20);
break 47;
} while (false);
F344::run($l4, $l11, $l8);
break 50;
} while (false);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3025 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1368, $t3025);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3026 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1360, $t3026);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3027 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1352, $t3027);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3028 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1376, $t3028);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3029 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1384, $t3029);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3030 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1392, $t3030);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3031 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1400, $t3031);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3032 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1408, $t3032);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3033 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1416, $t3033);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3034 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1440, $t3034);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3035 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t3035);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3036 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1424, $t3036);
break 45;
} while (false);
if (($addr = $l10 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3037 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1608, $t3037);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3038 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1600, $t3038);
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3039 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1592, $t3039);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3040 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1616, $t3040);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3041 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1624, $t3041);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3042 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1632, $t3042);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3043 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1640, $t3043);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3044 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1648, $t3044);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3045 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1656, $t3045);
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3046 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1680, $t3046);
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3047 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1672, $t3047);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3048 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1664, $t3048);
break 44;
} while (false);
$t3049 = F887::run($l4, 1244328);
$t3050 = (($t3049 & 1) === 0);
if ($t3050) { break 1; }
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t3051 = (($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t3051) { break 2; }
F67::run(($l7 + 176) & 0xFFFFFFFF, $l4, 10, $l8);
if (($addr = $l7 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3052 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3052;
__storeI64($l7 + 3328, $l8);
if (($addr = $l7 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3053 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3320, $t3053);
if (($addr = $l7 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3054 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3312, $t3054);
F688::run(($l7 + 5256) & 0xFFFFFFFF, ($l7 + 3312) & 0xFFFFFFFF, 44);
do {
$t3055 = ($l8 < 1);
if ($t3055) { break 1; }
F64::run(($l7 + 3312) & 0xFFFFFFFF);
} while (false);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3056 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3056;
if (($addr = $l7 + 5256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3057 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3057;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3058 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3058;
$t3059 = ($l11 !== 2);
if ($t3059) { break 3; }
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3060 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3060;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3061 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l11 < -6917529027641081856));
$t3062 = ((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t3061) !== 4);
if ($t3062) { break 4; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3063 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3064 = __loadI32((($l2) ? $l4 : $t3063));
$t3065 = ($t3064 !== 1869903201);
if ($t3065) { break 4; }
$t3066 = __loadI64((($l4 + 40) & 0xFFFFFFFF));
$l11 = $t3066;
__storeI64($l7 + 4976, $l11);
$t3067 = __loadI64((($l4 + 32) & 0xFFFFFFFF));
__storeI64($l7 + 4968, $t3067);
$t3068 = __loadI64((($l4 + 24) & 0xFFFFFFFF));
__storeI64($l7 + 4960, $t3068);
do {
do {
$t3069 = ($l11 > 0);
if ($t3069) { break 1; }
$t3070 = ($l11 !== -5764607523034234880);
if ($t3070) { break 2; }
} while (false);
F73::run(($l7 + 4960) & 0xFFFFFFFF);
} while (false);
F344::run($l4, 2, $l8);
__storeI64($l7 + 3296, 0);
__storeI64($l7 + 3304, 0);
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3071 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 5032, $t3071);
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3072 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 5024, $t3072);
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3073 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 5016, $t3073);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3074 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t3074;
__storeF64($l7 + 5008, $l20);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3075 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 5000, $t3075);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3076 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 4992, $t3076);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3077 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 4984, $t3077);
F1104::run(($l7 + 160) & 0xFFFFFFFF, ($l7 + 4960) & 0xFFFFFFFF, ($l7 + 3296) & 0xFFFFFFFF, $l20);
do {
if (($addr = $l7 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3078 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3079 = ($t3078 === 0);
if ($t3079) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 3048) & 0xFFFFFFFF, ($l7 + 4960) & 0xFFFFFFFF, 80);
$l9 = 1;
do {
if (($addr = $l0 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3080 = \ord($__bloodpdfEngineM[$addr]);
$t3081 = ($t3080 !== 1);
if ($t3081) { break 1; }
F920::run(($l0 + 336) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 336, 1);
__copy($__bloodpdfEngineM, ($l0 + 337) & 0xFFFFFFFF, ($l7 + 3041) & 0xFFFFFFFF, 87);
__storeI328($l0 + 1488, 0);
__storeI64($l0 + 1480, 0);
__storeI64($l0 + 1472, 0);
break 53;
} while (false);
F64::run(($l7 + 4960) & 0xFFFFFFFF);
break 7;
} while (false);
$l9 = 0;
F1052::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6, 0);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3082 = \ord($__bloodpdfEngineM[$addr]);
$t3083 = ($t3082 !== 1);
if ($t3083) { break 51; }
if (($addr = $l7 + 5280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3084 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3084;
__storeI64($l7 + 4952, $l8);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3085 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3085;
__storeI64($l7 + 4944, $l11);
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3086 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t3086;
__storeI64($l7 + 4936, $l15);
__storeI64($l0 + 1488, $l8);
__storeI64($l0 + 1480, $l11);
__storeI64($l0 + 1472, $l15);
$l4 = ($l0 + 336) & 0xFFFFFFFF;
$l9 = 1;
if (($addr = $l0 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3087 = \ord($__bloodpdfEngineM[$addr]);
$t3088 = ($t3087 === 1);
if ($t3088) { break 4; }
break 5;
} while (false);
F45::run(247901176, 931);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F344::run($l4, $l11, $l8);
break 4;
} while (false);
F344::run($l4, 2, $l8);
break 3;
} while (false);
F920::run($l4);
} while (false);
__storeI328($l4, 0);
break 46;
} while (false);
do {
if (($addr = $l0 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3089 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3090 = ($t3089 < 1);
if ($t3090) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
$l9 = 0;
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1089583);
break 45;
} while (false);
if (($addr = $l7 + 5056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3091 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2040, $t3091);
if (($addr = $l7 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3092 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2032, $t3092);
if (($addr = $l7 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3093 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2024, $t3093);
break 35;
} while (false);
if (($addr = $l7 + 5056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3094 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1584, $t3094);
if (($addr = $l7 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3095 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1576, $t3095);
if (($addr = $l7 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3096 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1568, $t3096);
break 34;
} while (false);
if (($addr = $l7 + 5056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3097 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1560, $t3097);
if (($addr = $l7 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3098 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1552, $t3098);
if (($addr = $l7 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3099 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1544, $t3099);
break 33;
} while (false);
if (($addr = $l7 + 5056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3100 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1536, $t3100);
if (($addr = $l7 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3101 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1528, $t3101);
if (($addr = $l7 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3102 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1520, $t3102);
break 32;
} while (false);
if (($addr = $l7 + 5056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3103 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1512, $t3103);
if (($addr = $l7 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1504, $t3104);
if (($addr = $l7 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3105 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1496, $t3105);
break 31;
} while (false);
if (($addr = $l7 + 5056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1464, $t3106);
if (($addr = $l7 + 5048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3107 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1456, $t3107);
if (($addr = $l7 + 5040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1448, $t3108);
break 30;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3109 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2280, $t3109);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3110 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2272, $t3110);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3111 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 2264, $t3111);
break 29;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1776, $t3112);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1768, $t3113);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1760, $t3114);
break 28;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1752, $t3115);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1744, $t3116);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1736, $t3117);
break 27;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1728, $t3118);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1720, $t3119);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1712, $t3120);
break 26;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1704, $t3121);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1696, $t3122);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3123 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1688, $t3123);
break 25;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1680, $t3124);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3125 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1672, $t3125);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3126 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1664, $t3126);
break 24;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3127 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1656, $t3127);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1648, $t3128);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3129 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1640, $t3129);
break 23;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1632, $t3130);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3131 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1624, $t3131);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1616, $t3132);
break 22;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1608, $t3133);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1600, $t3134);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3135 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1592, $t3135);
break 21;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1440, $t3136);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3137 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1432, $t3137);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1424, $t3138);
break 20;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3139 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1416, $t3139);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1408, $t3140);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1400, $t3141);
break 19;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1392, $t3142);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1384, $t3143);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1376, $t3144);
break 18;
} while (false);
if (($addr = $l7 + 5080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1368, $t3145);
if (($addr = $l7 + 5072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3146 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1360, $t3146);
if (($addr = $l7 + 5064) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 1352, $t3147);
break 17;
} while (false);
do {
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t3148 = (($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t3148) { break 1; }
F67::run(($l7 + 120) & 0xFFFFFFFF, $l4, 0, $l8);
if (($addr = $l7 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3149;
__storeI64($l7 + 3352, $l8);
if (($addr = $l7 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3344, $t3150);
if (($addr = $l7 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3336, $t3151);
F889::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 3336) & 0xFFFFFFFF);
if (($addr = $l7 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3152 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t3152;
if (($addr = $l7 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3153;
do {
$t3154 = ($l8 < 1);
if ($t3154) { break 1; }
F64::run(($l7 + 3336) & 0xFFFFFFFF);
} while (false);
$t3155 = ($l11 !== 1);
if ($t3155) { break 26; }
$t3156 = F372::run(__fdiv((\unpack('e', \pack('q', $l15))[1]), (100.0)), 0.0, 1.0);
__storeF64($l0 + 2792, $t3156);
break 17;
} while (false);
F45::run(247901176, 789);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3158 = ($t3157 !== 1869903201);
if ($t3158) { break 1; }
__storeI32($l0 + 2984, 2294967296);
break 15;
} while (false);
$t3159 = F1027::run($l4);
$l8 = $t3159;
$t3160 = (($l8 & 255) !== 1);
if ($t3160) { break 23; }
__storeI6432($l0 + 2984, (($l8 >> 32) & 4294967295));
break 14;
} while (false);
__storeI328($l0 + 3040, $l4);
if (($addr = $l0 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3161 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3038, ($l4) ? $l4 : $t3161);
break 13;
} while (false);
do {
do {
do {
$t3162 = F1051::run($l4);
$l2 = $t3162 & 255;
$t3163 = ($l2 === 5);
if ($t3163) { break 1; }
$t3164 = ($l8 !== 2);
if ($t3164) { break 2; }
$t3165 = F1051::run(($l4 + 24) & 0xFFFFFFFF);
$l10 = $t3165;
if (($addr = $l7 + 5104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, 2, $t3166);
$l4 = $l10 & 255;
$t3167 = ($l4 !== 5);
if ($t3167) { break 3; }
break 24;
} while (false);
if (($addr = $l7 + 5104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t3168);
break 23;
} while (false);
if (($addr = $l7 + 5104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3169 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($l4, $l8, $t3169);
$l4 = $l2;
} while (false);
__storeI328($l0 + 3040, $l4);
__storeI328($l0 + 3039, $l2);
__storeI328($l0 + 3038, ($l2) ? $l2 : $l4);
break 12;
} while (false);
__storeI328($l0 + 3037, 0);
break 11;
} while (false);
$l9 = 1;
__storeI328($l0 + 3037, 1);
break 19;
} while (false);
$t3170 = F887::run($l4, 1244328);
$t3171 = (($t3170 & 1) === 0);
if ($t3171) { break 1; }
F65::run(($l7 + 80) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t3172;
__storeI64($l7 + 3400, $l15);
if (($addr = $l7 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3173 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3392, $t3173);
if (($addr = $l7 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3384, $t3174);
F65::run(($l7 + 56) & 0xFFFFFFFF, $l3);
if (($addr = $l7 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3175;
__storeI64($l7 + 3144, $l8);
if (($addr = $l7 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3176;
__storeI64($l7 + 3136, $l11);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3128, $t3177);
$l11 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
do {
$t3178 = ($l8 < 1);
if ($t3178) { break 1; }
F64::run(($l7 + 3128) & 0xFFFFFFFF);
} while (false);
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : __add64($l11, -1));
$t3179 = (($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t3179) { break 2; }
F67::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 3384) & 0xFFFFFFFF, 8, $l8);
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t3180;
__storeI64($l7 + 3376, $l16);
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3368, $t3181);
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l7 + 3360, $t3182);
do {
$t3183 = ($l15 < 1);
if ($t3183) { break 1; }
F64::run(($l7 + 3384) & 0xFFFFFFFF);
} while (false);
F65::run(($l7 + 8) & 0xFFFFFFFF, ($l7 + 3360) & 0xFFFFFFFF);
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3184;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3185;
if (($addr = $l7 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t3186;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3187 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3187;
do {
$t3188 = ($l16 < 1);
if ($t3188) { break 1; }
F64::run(($l7 + 3360) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 5116, $l2);
__storeI32($l7 + 5112, $l4);
__storeI64($l7 + 5128, $l11);
__storeI64($l7 + 5120, $l8);
do {
do {
$l2 = (int)(($l11 < -6917529027641081856));
$l8 = ($l2) ? (((($l11 >> 56) & 255)) & 31) : $l8;
$t3189 = ($l8 === 0);
if ($t3189) { break 1; }
$l4 = ($l2) ? (($l7 + 5112) & 0xFFFFFFFF) : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3190 = ($l8 === 0);
if ($t3190) { break 3; }
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3191 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t3191;
$t3192 = ((int)(($l2 < 33))) & (((__shru64(4294981120, $l2)) & 0xFFFFFFFF));
if ($t3192) { break 2; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t3193 = (($l2 & 254) !== 40);
if ($t3193) { continue 1; }
break;
}
} while (false);
$t3194 = ($l11 < 1);
if ($t3194) { break 19; }
F64::run(($l7 + 5112) & 0xFFFFFFFF);
break 19;
} while (false);
__storeI328($l0 + 3036, 0);
$l4 = ($l0 + 2576) & 0xFFFFFFFF;
do {
if (($addr = $l0 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3196 = ($t3195 < 1);
if ($t3196) { break 1; }
F64::run($l4);
} while (false);
if (($addr = $l7 + 5128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 16, $t3197);
if (($addr = $l7 + 5120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3198 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 8, $t3198);
if (($addr = $l7 + 5112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4, $t3199);
break 9;
} while (false);
$l9 = 0;
$t3200 = F63::run(1220048, $l4);
$l4 = $t3200;
$t3201 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t3201) { break 17; }
do {
if (($addr = $l0 + 2592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3202 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3203 = ($t3202 < 1);
if ($t3203) { break 1; }
F64::run(($l0 + 2576) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 2580, 0);
__storeI32($l0 + 2576, 1097352);
__storeI64($l0 + 2588, 0);
__storeI32($l0 + 2596, 0);
__storeI328($l0 + 3036, (($l4 < 4)) ? $l4 : 4);
break 8;
} while (false);
F45::run(247901176, 543);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3204 = F21::run($l14, 1050301, 19);
$t3205 = $t3204;
if ($t3205) { break 2; }
__storeI328($l0 + 3113, 0);
$l2 = 5;
break 3;
} while (false);
$t3206 = F21::run($l14, 1050288, 12);
$t3207 = $t3206;
if ($t3207) { break 1; }
__storeI328($l0 + 3113, 0);
$l2 = 4;
break 2;
} while (false);
$l9 = 0;
$t3208 = (($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < __s32(0));
if ($t3208) { break 13; }
__storeI328($l0 + 3113, (int)(((($l4 + 4294967275) & 0xFFFFFFFF) < 2)));
$l2 = 3;
$t3209 = ($l4 > 21);
if ($t3209) { break 1; }
if (($addr = $l4 + 1220264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3210 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t3210;
} while (false);
__storeI328($l0 + 3035, $l2);
break 3;
} while (false);
$t3211 = F1070::run($l0, $l4, $l3, 1, $l6);
$l9 = $t3211;
break 11;
} while (false);
$t3212 = ($l11 !== 4);
if ($t3212) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3213 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3214 = ($t3213 !== 1701736302);
if ($t3214) { break 2; }
do {
if (($addr = $l0 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3215 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3216 = ($t3215 < 1);
if ($t3216) { break 1; }
F64::run(($l0 + 1304) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1308, 0);
__storeI32($l0 + 1304, 1097352);
__storeI64($l0 + 1316, 0);
__storeI32($l0 + 1324, 0);
} while (false);
$l9 = 1;
break 9;
} while (false);
do {
if (($addr = $l0 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3217 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3218 = ($t3217 < 1);
if ($t3218) { break 1; }
F64::run(($l0 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 1296, 0);
__storeI64($l0 + 1288, 11);
$l9 = 0;
__storeI32($l0 + 1284, 0);
__storeI32($l0 + 1280, 1058223);
break 8;
} while (false);
F64::run(($l7 + 3824) & 0xFFFFFFFF);
break 3;
} while (false);
F891::run(($l7 + 5256) & 0xFFFFFFFF, $l3, $l6);
if (($addr = $l7 + 5256) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3219 = \ord($__bloodpdfEngineM[$addr]);
$t3220 = ($t3219 !== 1);
if ($t3220) { break 2; }
if (($addr = $l7 + 5280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3221 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t3221;
if (($addr = $l7 + 5281) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3222 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 5248, $t3222);
if (($addr = $l7 + 5284) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3223 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 5251, $t3223);
$t3224 = (((($l4 + 4294967295) & 0xFFFFFFFF) & 255) < 2);
if ($t3224) { break 3; }
} while (false);
$l9 = 0;
break 5;
} while (false);
$l9 = 0;
break 4;
} while (false);
if (($addr = $l7 + 5272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3225 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t3225;
if (($addr = $l7 + 5264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3226 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 2288, $t3226);
__storeI328($l0 + 2304, $l4);
if (($addr = $l7 + 5248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3227 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 2305, $t3227);
if (($addr = $l7 + 5251) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3228 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 2308, $t3228);
__storeF64($l0 + 2296, $l20);
break 2;
} while (false);
$l9 = 0;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3229 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t3229;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3230 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t3230), -5);
$t3231 = ((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t3231) { break 2; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3232 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l2) ? $l4 : $t3232;
do {
do {
do {
do {
do {
$t3233 = ($l8 & 0xFFFFFFFF);
if ($t3233 === 0) { break 1; } elseif ($t3233 === 1) { break 7; } elseif ($t3233 === 2) { break 2; } else { break 1; }
} while (false);
$t3234 = __loadI6432U((($l4 + 1) & 0xFFFFFFFF));
$t3235 = __loadI6432U($l4);
$l8 = ($t3234 << (32 & 63)) | $t3235;
$t3236 = ($l8 === 7305798934770314355);
if ($t3236) { break 2; }
$t3237 = ($l8 === 7308901756768840803);
if ($t3237) { break 3; }
$t3238 = ($l8 === 8387236799033077365);
if ($t3238) { break 2; }
break 6;
} while (false);
$t3239 = __loadI6432U((($l4 + 3) & 0xFFFFFFFF));
$t3240 = __loadI6432U($l4);
$l8 = ($t3239 << (32 & 63)) | $t3240;
$t3241 = ($l8 === 8388361560772865641);
if ($t3241) { break 3; }
$t3242 = ($l8 !== 7809639177727340137);
if ($t3242) { break 5; }
} while (false);
__storeI328($l0 + 3085, 0);
break 3;
} while (false);
$l9 = 1;
__storeI328($l0 + 3085, 1);
break 3;
} while (false);
if (($addr = $l1 + 3085) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3243 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 3085, $t3243);
} while (false);
$l9 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 10816) & 0xFFFFFFFF;
return $l9;
}
}
