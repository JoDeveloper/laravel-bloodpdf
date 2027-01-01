<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1227 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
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
$l87 = 0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0;
$l102 = 0;
$l103 = 0;
$l104 = 0;
$l105 = 0;
$l106 = 0;
$l107 = 0;
$l108 = 0;
$l109 = 0;
$l110 = 0;
$l111 = 0;
$l112 = 0;
$l113 = 0.0;
$l114 = 0.0;
$l115 = 0.0;
$l116 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 16448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
__fill($__bloodpdfEngineM, ($l9 + 8000) & 0xFFFFFFFF, 0, 288);
__fill($__bloodpdfEngineM, ($l9 + 6120) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l9 + 2584) & 0xFFFFFFFF, 0, 1776);
__storeI64($l9 + 1944, 0);
__storeI64($l9 + 1936, 0);
__storeI64($l9 + 1928, 0);
__storeI64($l9 + 1920, 0);
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $l3;
$t1 = !(($l11 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t3;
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
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($t6 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F142::run(($l9 + 10520) & 0xFFFFFFFF, $l12, $l4);
F143::run(($l9 + 10488) & 0xFFFFFFFF, $l12);
F507::run(($l9 + 10456) & 0xFFFFFFFF, $l12, $l4);
$l13 = ($l1 + 1472) & 0xFFFFFFFF;
F666::run(($l9 + 1920) & 0xFFFFFFFF, $l13, $l3, 1225944);
do {
do {
if (($addr = $l9 + 1920) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7;
if ($t8) { break 1; }
$l14 = 0;
$l15 = 1097352;
$l16 = 0;
$l17 = 0;
break 2;
} while (false);
if (($addr = $l9 + 1944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t9;
if (($addr = $l9 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t10;
if (($addr = $l9 + 1932) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t11;
if (($addr = $l9 + 1928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t12;
} while (false);
__storeI64($l9 + 1944, 0);
__storeI64($l9 + 1936, 0);
__storeI64($l9 + 1928, 0);
__storeI64($l9 + 1920, 0);
__storeI64($l9 + 10448, $l17);
__storeI64($l9 + 10440, $l16);
__storeI32($l9 + 10436, $l14);
__storeI32($l9 + 10432, $l15);
F1944::run(($l9 + 8616) & 0xFFFFFFFF, $l1, ($l9 + 10432) & 0xFFFFFFFF);
do {
if (($addr = $l9 + 10448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t14 = ($t13 < 1);
if ($t14) { break 1; }
F64::run(($l9 + 10432) & 0xFFFFFFFF);
} while (false);
$l18 = 0;
$l19 = 1;
do {
if (($addr = $l9 + 8616) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15;
if ($t16) { break 1; }
$l15 = 0;
break 9;
} while (false);
if (($addr = $l9 + 8648) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t17;
if (($addr = $l9 + 8640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t18;
if (($addr = $l9 + 8632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t19;
if (($addr = $l9 + 8624) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = ($t20 === 0);
if ($t21) { break 2; }
if (($addr = $l9 + 8652) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l9 + 8308, $t22);
__storeI32($l9 + 8304, $l20);
__storeF64($l9 + 8296, $l21);
__storeF64($l9 + 8288, $l22);
F1384::run(($l9 + 8000) & 0xFFFFFFFF, ($l9 + 8288) & 0xFFFFFFFF);
if (($addr = $l9 + 8304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t23 >= 1);
if ($t24) { break 3; }
break 4;
} while (false);
F48::run(1783214370, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = ($l9 + 8424) & 0xFFFFFFFF;
if (($addr = $l12 + 1928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t26;
$l14 = (($l16 === 0)) ? 1298688 : $t25;
$l24 = $l21 * (0.75);
$l25 = $l22 * (0.75);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l19 = 0;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$t27 = ($l16 === 0);
if ($t27) { break 5; }
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t28;
$l14 = ($l14 + 40) & 0xFFFFFFFF;
$t29 = (((($l15 + 4294967295) & 0xFFFFFFFF) & 255) < 7);
if ($t29) { break 4; }
continue 1;
}
} while (false);
F64::run(($l9 + 8288) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 7720) & 0xFFFFFFFF, ($l9 + 8000) & 0xFFFFFFFF, 280);
$l15 = 0;
__fill($__bloodpdfEngineM, ($l9 + 8000) & 0xFFFFFFFF, 0, 280);
do {
if (($addr = $l9 + 8280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t30;
$t31 = (($l16 & 255) === 1);
if ($t31) { break 1; }
F337::run(($l9 + 7720) & 0xFFFFFFFF);
break 5;
} while (false);
$l19 = 1;
$l26 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
F1385::run(($l9 + 6208) & 0xFFFFFFFF, ($l9 + 7720) & 0xFFFFFFFF, $l26, 1);
if (($addr = $l9 + 7704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t32;
if (($addr = $l9 + 7688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t33;
if (($addr = $l9 + 7696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t34;
__copy($__bloodpdfEngineM, ($l9 + 8664) & 0xFFFFFFFF, ($l9 + 6208) & 0xFFFFFFFF, 1480);
$l28 = 0;
__storeI328($l9 + 6208, 0);
F1386::run(($l9 + 6208) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l9 + 10152) & 0xFFFFFFFF, ($l9 + 7720) & 0xFFFFFFFF, 280);
$l24 = (($l21 > (0.0))) ? $l21 : (100.0);
$l25 = (($l22 > (0.0))) ? $l22 : (100.0);
$l15 = 1;
$l14 = 1;
$l23 = 1;
break 5;
} while (false);
$l29 = ($l1 + 3128) & 0xFFFFFFFF;
if (($addr = $l1 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (\is_int($v64 = $t35 + 1) ? $v64 : __add64($t35, 1));
if (($addr = $l1 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t36 + 72) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$t37 = ($l16 === 0);
if ($t37) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t38;
$l26 = ($l14 + 96) & 0xFFFFFFFF;
$l14 = $l26;
$t39 = ($l15 !== $l20);
if ($t39) { continue 1; }
break;
}
if (($addr = $l1 + 2688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t40;
if (($addr = $l1 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t41;
$l14 = ($l26 + 4294967128) & 0xFFFFFFFF;
F1945::run(($l9 + 80) & 0xFFFFFFFF, (($l16 === 0)) ? 1298688 : $l15, $l16, $l14);
do {
if (($addr = $l9 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t43 = ($t42 !== 1);
if ($t43) { break 1; }
if (($addr = $l9 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t44;
$t45 = !(($l17 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t45) { break 3; }
$l14 = ($l15 + (__mul32((($l17 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
} while (false);
__copy($__bloodpdfEngineM, $l23, $l14, 96);
F504::run($l23);
__storeI328($l9 + 8416, 1);
__copy($__bloodpdfEngineM, ($l9 + 8520) & 0xFFFFFFFF, $l23, 96);
if (($addr = $l1 + 3128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t46 + 72) & 0xFFFFFFFF;
if (($addr = $l1 + 3136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t47;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l16 === 0);
if ($t48) { break 2; }
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t49;
$l14 = (($l26 > $l14)) ? $l26 : $l14;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l15 = ($l15 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$l30 = ($l14 + 1) & 0xFFFFFFFF;
$t50 = ($l30 === 0);
if ($t50) { break 1; }
if (($addr = $l12 + 1928) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t51;
if (($addr = $l12 + 1936) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t52;
__fill($__bloodpdfEngineM, ($l9 + 10632) & 0xFFFFFFFF, 0, 40);
do {
do {
if (($addr = $l9 + 8596) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t53;
$t54 = ($l31 === 0);
if ($t54) { break 1; }
if (($addr = $l9 + 8600) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l32 = $t55;
$t56 = $l32;
if ($t56) { break 2; }
} while (false);
__storeI328($l9 + 8312, 0);
break 9;
} while (false);
$l14 = (($l16 === 0)) ? 1298688 : $l14;
$l33 = ($l9 + 8344) & 0xFFFFFFFF;
$l34 = ($l9 + 8368) & 0xFFFFFFFF;
$l35 = ($l9 + 8320) & 0xFFFFFFFF;
__storeI64($l9 + 14416, 0);
__storeI64($l9 + 14408, 0);
__storeI64($l9 + 14400, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l16 === 0);
if ($t57) { break 2; }
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t58 = \ord($__bloodpdfEngineM[$addr]);
$t59 = ($t58 + 4294967295) & 0xFFFFFFFF;
if ($t59 === 0) { break 1; } elseif ($t59 === 1) { break 5; } elseif ($t59 === 2) { break 6; } elseif ($t59 === 3) { break 3; } elseif ($t59 === 4) { break 4; } elseif ($t59 === 5) { break 2; } elseif ($t59 === 6) { break 7; } else { break 8; }
} while (false);
$t60 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$t61 = F372::run($t60, 0.0, 1.0);
F1946::run(($l9 + 14400) & 0xFFFFFFFF, (1.0) - $t61);
break 7;
} while (false);
do {
do {
$t62 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$l22 = $t62;
$t63 = (((int)(($l22 >= (0.0)))) === 0);
if ($t63) { break 1; }
$t64 = ($l22 != (0.0));
if ($t64) { break 2; }
} while (false);
$l22 = 0.0;
} while (false);
F1946::run(($l9 + 14400) & 0xFFFFFFFF, $l22);
break 6;
} while (false);
$t65 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$t66 = F372::run($t65, 0.0, 1.0);
$l22 = (1.0) - $t66;
F1947::run(($l9 + 14400) & 0xFFFFFFFF, ($l22 * (0.607)) + (0.393), (0.769) - ($l22 * (0.769)), (0.189) - ($l22 * (0.189)), 0.0, (0.349) - ($l22 * (0.349)), ($l22 * (0.314)) + (0.686), (0.168) - ($l22 * (0.168)), 0.0, (0.272) - ($l22 * (0.272)), (0.534) - ($l22 * (0.534)), ($l22 * (0.869)) + (0.131), 0.0);
break 5;
} while (false);
$t67 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$t68 = F372::run($t67, 0.0, 1.0);
$l22 = $t68;
F1948::run(($l9 + 14400) & 0xFFFFFFFF, (1.0) - ($l22 + $l22), $l22);
break 4;
} while (false);
do {
do {
$t69 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$l22 = $t69;
$t70 = (((int)(($l22 >= (0.0)))) === 0);
if ($t70) { break 1; }
$t71 = ($l22 != (0.0));
if ($t71) { break 2; }
} while (false);
$l22 = 0.0;
} while (false);
F1948::run(($l9 + 14400) & 0xFFFFFFFF, $l22, 0.0);
break 3;
} while (false);
do {
do {
$t72 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$l22 = $t72;
$t73 = (((int)(($l22 >= (0.0)))) === 0);
if ($t73) { break 1; }
$t74 = ($l22 != (0.0));
if ($t74) { break 2; }
} while (false);
$l22 = 0.0;
} while (false);
F1948::run(($l9 + 14400) & 0xFFFFFFFF, $l22, (0.5) - ($l22 * (0.5)));
break 2;
} while (false);
$t75 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$l22 = $t75 * (0.017453292519943295);
$t76 = F218::run($l22);
$l21 = $t76;
$t77 = F219::run($l22);
$l22 = $t77;
$l36 = (0.715) - ($l21 * (0.715));
$l37 = $l22 * (0.715);
$l38 = (0.072) - ($l21 * (0.072));
$l39 = (0.213) - ($l21 * (0.213));
F1947::run(($l9 + 14400) & 0xFFFFFFFF, (($l21 * (0.787)) + (0.213)) - ($l22 * (0.213)), $l36 - $l37, $l38 + ($l22 * (0.928)), 0.0, $l39 + ($l22 * (0.143)), (($l21 * (0.285)) + (0.715)) + ($l22 * (0.14)), $l38 + ($l22 * (-0.283)), 0.0, $l39 - ($l22 * (0.787)), $l36 + $l37, (($l21 * (0.928)) + (0.072)) + ($l22 * (0.072)), 0.0);
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l14 = ($l14 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l9 + 14416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t78;
if (($addr = $l9 + 14400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t79;
do {
if (($addr = $l9 + 14408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t80;
$t81 = ($l17 !== 0);
if ($t81) { break 1; }
do {
$t82 = ($l18 === 0);
if ($t82) { break 1; }
F85::run($l40);
} while (false);
__storeI328($l9 + 8312, 0);
break 9;
} while (false);
do {
$l41 = (\is_int($v64 = $l32 * $l31) ? $v64 : __mul64($l32, $l31));
$t83 = __ltu64(-4194305, ((\is_int($v64 = $l41 + -4194305) ? $v64 : __add64($l41, -4194305))));
if ($t83) { break 1; }
do {
$t84 = ($l18 === 0);
if ($t84) { break 1; }
F85::run($l40);
} while (false);
__storeI328($l9 + 8312, 0);
break 9;
} while (false);
if (($addr = $l9 + 8608) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t85 = \ord($__bloodpdfEngineM[$addr]);
$l26 = $t85;
$t86 = $l26;
if ($t86) { break 4; }
if (($addr = $l9 + 8528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t87;
$t88 = (($l42 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN));
if ($t88) { break 6; }
if (($addr = $l9 + 8520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = (($l42 === 0)) ? 1298688 : $t89;
if (($addr = $l43) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t90 = \ord($__bloodpdfEngineM[$addr]);
$t91 = ($t90 !== 255);
if ($t91) { break 6; }
$l44 = ($l43 + 1) & 0xFFFFFFFF;
if (($addr = $l44) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t92 = \ord($__bloodpdfEngineM[$addr]);
$t93 = ($t92 !== 216);
if ($t93) { break 6; }
__fill($__bloodpdfEngineM, ($l9 + 14400) & 0xFFFFFFFF, 0, 1024);
F1949::run(($l9 + 13472) & 0xFFFFFFFF);
F1949::run(((($l9 + 13472) & 0xFFFFFFFF) + 232) & 0xFFFFFFFF);
F1949::run(((($l9 + 13472) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF);
F1949::run(((($l9 + 13472) & 0xFFFFFFFF) + 696) & 0xFFFFFFFF);
F1949::run(($l9 + 12544) & 0xFFFFFFFF);
F1949::run(((($l9 + 12544) & 0xFFFFFFFF) + 232) & 0xFFFFFFFF);
F1949::run(((($l9 + 12544) & 0xFFFFFFFF) + 464) & 0xFFFFFFFF);
F1949::run(((($l9 + 12544) & 0xFFFFFFFF) + 696) & 0xFFFFFFFF);
__storeI64($l9 + 12528, 1);
__storeI64($l9 + 12520, 1);
__storeI64($l9 + 12512, 1);
__storeI64($l9 + 12504, 1);
__storeI32($l9 + 12540, 0);
__storeI64($l9 + 12496, 1);
__storeI64($l9 + 12488, 1);
__storeI64($l9 + 12480, 1);
__storeI64($l9 + 12472, 1);
__storeI64($l9 + 12440, 0);
__storeI64($l9 + 12448, 0);
__storeI64($l9 + 12456, 0);
__storeI64($l9 + 12464, 0);
__storeI64($l9 + 12408, 0);
__storeI64($l9 + 12416, 0);
__storeI64($l9 + 12424, 0);
__storeI64($l9 + 12432, 0);
__storeI64($l9 + 12376, 0);
__storeI64($l9 + 12384, 0);
__storeI64($l9 + 12392, 0);
__storeI64($l9 + 12400, 0);
$l45 = ($l43 + 2) & 0xFFFFFFFF;
$l46 = ($l43 + 17) & 0xFFFFFFFF;
$l47 = ($l9 + 12112) & 0xFFFFFFFF;
$l48 = 2;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$l16 = (\is_int($v64 = $l48 + 2) ? $v64 : __add64($l48, 2));
$t94 = (($l16 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t94) { break 1; }
$t95 = (($l42 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t95) { break 3; }
do {
$l14 = ($l43 + (($l48 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t96 = \ord($__bloodpdfEngineM[$addr]);
$t97 = ($t96 !== 255);
if ($t97) { break 1; }
$l54 = ((($l42 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN))) ? $l48 : $l42;
$l16 = $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t98 = ($l54 === $l16);
if ($t98) { break 5; }
do {
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t99 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t99;
$t100 = ($l15 === 255);
if ($t100) { break 1; }
$t101 = ($l15 === 217);
if ($t101) { break 6; }
$l23 = $l15 & 248;
$l48 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$t102 = ($l15 < 2);
if ($t102) { continue 10; }
$t103 = ($l23 === 208);
if ($t103) { continue 10; }
$l55 = (\is_int($v64 = $l16 + 3) ? $v64 : __add64($l16, 3));
$t104 = (($l42 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t104) { break 6; }
$t105 = __loadI648U((($l43 + (($l48 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t106 = __loadI648U((($l14 + 2) & 0xFFFFFFFF));
$l54 = ($t105 << (8 & 63)) | $t106;
$t107 = (($l54 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t107) { break 5; }
$l48 = (\is_int($v64 = $l54 + $l48) ? $v64 : __add64($l54, $l48));
$t108 = (($l42 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t108) { break 5; }
do {
do {
do {
do {
do {
do {
do {
$t109 = (($l15 & 254) !== 192);
if ($t109) { break 1; }
$t110 = !(($l54 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t110) { break 2; }
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 23;
} while (false);
do {
$t111 = ($l15 + 4294967078) & 0xFFFFFFFF;
if ($t111 === 0) { break 14; } elseif ($t111 === 1) { break 4; } elseif ($t111 === 2) { continue 17; } elseif ($t111 === 3) { break 15; } else { break 1; }
} while (false);
$t112 = ($l15 + 4294967102) & 0xFFFFFFFF;
if ($t112 === 0) { break 2; } elseif ($t112 === 1) { continue 16; } elseif ($t112 === 2) { break 15; } else { continue 16; }
} while (false);
do {
$t113 = __loadI328U((($l43 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t114 = ($t113 === 8);
if ($t114) { break 1; }
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 22;
} while (false);
$t115 = __loadI328U((($l14 + 6) & 0xFFFFFFFF));
$t116 = __loadI328U((($l14 + 7) & 0xFFFFFFFF));
$l53 = (($t115 << (8 & 31)) & 0xFFFFFFFF) | $t116;
$t117 = ($l53 === 0);
if ($t117) { break 5; }
$t118 = __loadI328U((($l14 + 4) & 0xFFFFFFFF));
$t119 = __loadI328U((($l14 + 5) & 0xFFFFFFFF));
$l52 = (($t118 << (8 & 31)) & 0xFFFFFFFF) | $t119;
$t120 = ($l52 === 0);
if ($t120) { break 5; }
$t121 = __loadI328U((($l14 + 8) & 0xFFFFFFFF));
$l15 = $t121;
$t122 = ((($l15 & 4294967293) & 255) !== 1);
if ($t122) { break 5; }
do {
$t123 = ((__mul32($l53, $l52)) <= 4194304);
if ($t123) { break 1; }
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 22;
} while (false);
$l51 = $l15 & 255;
$t124 = __ltu64($l48, (__add64((__add64($l16, ((\is_int($v64 = $l51 * 3) ? $v64 : __mul64($l51, 3))))), 9)));
if ($t124) { break 4; }
$l16 = 0;
$l56 = ($l9 + 12440) & 0xFFFFFFFF;
$l57 = ($l9 + 12472) & 0xFFFFFFFF;
$l58 = ($l9 + 12504) & 0xFFFFFFFF;
$l15 = ($l9 + 12540) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t125 = ($l51 !== $l16);
if ($t125) { break 1; }
$l49 = 1;
continue 17;
} while (false);
$t126 = ($l16 === 4);
if ($t126) { break 4; }
$t127 = __loadI328U((($l14 + 9) & 0xFFFFFFFF));
__storeI328($l15, $t127);
do {
do {
$t128 = __loadI328U((($l14 + 10) & 0xFFFFFFFF));
$l23 = $t128;
$t129 = (((($l23 + 4294967216) & 0xFFFFFFFF) & 255) < 192);
if ($t129) { break 1; }
$l28 = $l23 & 15;
$t130 = ($l28 === 0);
if ($t130) { break 1; }
$t131 = ($l28 < 5);
if ($t131) { break 2; }
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 23;
} while (false);
__storeI64($l57, $l28);
__storeI64($l58, ($l23 >> (4 & 31)));
do {
$t132 = __loadI648U((($l14 + 11) & 0xFFFFFFFF));
$l54 = $t132;
$t133 = (($l54 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t133) { break 1; }
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 23;
} while (false);
__storeI64($l56, $l54);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l14 = ($l14 + 3) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l58 = ($l58 + 8) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l56 = ($l56 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 20;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t134 = !(($l55 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t134) { continue 14; }
do {
$l15 = ($l55 & 0xFFFFFFFF);
$t135 = __loadI328U((($l43 + $l15) & 0xFFFFFFFF));
$l14 = $t135;
$t136 = (($l14 & 236) === 0);
if ($t136) { break 1; }
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 21;
} while (false);
do {
$l57 = (int)(($l14 < 16));
$l59 = __add64((($l57) ? 64 : 128), ((\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1))));
$t137 = !(($l48 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t137) { break 1; }
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 21;
} while (false);
$l23 = ($l44 + $l15) & 0xFFFFFFFF;
$l15 = ($l45 + $l15) & 0xFFFFFFFF;
$l14 = ((($l9 + 14400) & 0xFFFFFFFF) + ((($l14 << (8 & 31)) & 0xFFFFFFFF) & 768)) & 0xFFFFFFFF;
$l16 = 0;
$l54 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t138 = ($l16 !== 128);
if ($t138) { break 1; }
$l55 = $l59;
continue 3;
} while (false);
do {
do {
do {
do {
$t139 = $l57;
if ($t139) { break 1; }
$l60 = (\is_int($v64 = $l55 + $l16) ? $v64 : __add64($l55, $l16));
$t140 = __ltu64(((\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1))), $l42);
if ($t140) { break 2; }
F48::run(1641701901, 498);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t141 = !__ltu64(((\is_int($v64 = $l55 + $l54) ? $v64 : __add64($l55, $l54))), $l42);
if ($t141) { break 1; }
if (($addr = $l23) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t142 = \ord($__bloodpdfEngineM[$addr]);
$l28 = $t142;
break 3;
} while (false);
F48::run(1641701901, 490);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t143 = !__ltu64(((\is_int($v64 = $l60 + 2) ? $v64 : __add64($l60, 2))), $l42);
if ($t143) { break 2; }
$t144 = __loadI328U((($l15 + 4294967295) & 0xFFFFFFFF));
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t145 = \ord($__bloodpdfEngineM[$addr]);
$l28 = (($t144 << (8 & 31)) & 0xFFFFFFFF) | $t145;
} while (false);
__storeI32($l14, $l28);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : __add64($l54, 1));
$l23 = ($l23 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 2) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 2) ? $v64 : __add64($l16, 2));
continue 2;
} while (false);
break;
}
break;
}
F48::run(1641701901, 507);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1641701901, 328);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 17;
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 16;
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
} while (false);
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
continue 7;
} while (false);
F45::run(1641701901, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 11;
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t146 = $l49 & ((int)(((5 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN))));
if ($t146) { break 1; }
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 10;
} while (false);
do {
$t147 = __loadI648U((($l43 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t148 = ($l51 !== $t147);
if ($t148) { break 1; }
$t149 = __ltu64($l48, (__add64((__add64($l16, ($l51 << (1 & 63)))), 7)));
if ($t149) { break 1; }
$l61 = (\is_int($v64 = $l16 + 4) ? $v64 : __add64($l16, 4));
$l62 = (\is_int($v64 = $l16 + 5) ? $v64 : __add64($l16, 5));
$l54 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t150 = ($l54 !== $l51);
if ($t150) { break 1; }
$l16 = 0;
$l14 = 0;
$l63 = 1;
$l64 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t151 = ($l51 === $l16);
if ($t151) { break 3; }
$t152 = ($l16 === 4);
if ($t152) { break 4; }
$t153 = __loadI64((((($l9 + 12472) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF));
$l54 = $t153;
$l63 = ((($l63 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN))) ? $l54 : $l63;
$t154 = __loadI64((((($l9 + 12504) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF));
$l54 = $t154;
$l64 = ((($l64 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN))) ? $l54 : $l64;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
} while (false);
$l55 = $l54 << (1 & 63);
$t155 = __loadI328U((($l43 + ((((\is_int($v64 = $l62 + $l55) ? $v64 : __add64($l62, $l55))) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t155;
$t156 = ($l14 > 63);
if ($t156) { break 4; }
$l15 = $l14 & 15;
$t157 = ($l15 > 3);
if ($t157) { break 4; }
$l60 = (\is_int($v64 = $l54 + 1) ? $v64 : __add64($l54, 1));
$l59 = $l15;
$l65 = ($l14 >> (4 & 31));
$l16 = 0;
$l14 = 0;
$t158 = __loadI328U((($l43 + ((((\is_int($v64 = $l55 + $l61) ? $v64 : __add64($l55, $l61))) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l23 = $t158 & 255;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t159 = ($l51 === $l16);
if ($t159) { break 2; }
$t160 = ($l16 === 4);
if ($t160) { break 5; }
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l15 = ((($l9 + 12540) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF;
$l28 = ($l14 + 1) & 0xFFFFFFFF;
$l14 = $l28;
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t161 = \ord($__bloodpdfEngineM[$addr]);
$t162 = ($t161 !== $l23);
if ($t162) { continue 1; }
break;
}
$l14 = ($l28 + 4294967295) & 0xFFFFFFFF;
break 6;
} while (false);
do {
$t163 = ((3 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN));
if ($t163) { break 1; }
$l14 = ($l54 & 0xFFFFFFFF);
break 6;
} while (false);
F48::run(1641701901, 854);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t164 = !__ltu64($l64, 2305843009213693952);
if ($t164) { break 1; }
do {
$t165 = !__ltu64($l63, 2305843009213693952);
if ($t165) { break 1; }
do {
$l66 = $l53;
$l67 = $l64 << (3 & 63);
$l16 = (\is_int($v64 = $l66 + $l67) ? $v64 : __add64($l66, $l67));
$t166 = (($l16 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN));
if ($t166) { break 1; }
do {
$l54 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$t167 = (($l16 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN));
if ($t167) { break 1; }
$l68 = __divu64($l54, $l67);
do {
$l69 = $l52;
$l70 = $l63 << (3 & 63);
$l16 = (\is_int($v64 = $l69 + $l70) ? $v64 : __add64($l69, $l70));
$t168 = (($l16 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN));
if ($t168) { break 1; }
do {
$l55 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$t169 = (($l16 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t169) { break 1; }
__fill($__bloodpdfEngineM, ($l9 + 15936) & 0xFFFFFFFF, 0, 512);
$l54 = 0;
$l15 = ($l9 + 15936) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t170 = ($l54 === 8);
if ($t170) { break 1; }
$l21 = (($l54 === 0)) ? (0.7071067811865475) : (1.0);
$l36 = __u64tof($l54);
$l16 = 0;
$l14 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t171 = ($l16 === 8);
if ($t171) { break 3; }
$l22 = __u64tof($l16);
$t172 = F218::run(((($l22 + $l22) + (1.0)) * $l36) * (0.19634954084936207));
__storeF64($l14, ($l21 * $t172) * (0.5));
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 11504) & 0xFFFFFFFF, ($l9 + 15936) & 0xFFFFFFFF, 512);
$l71 = __divu64($l55, $l70);
$l56 = 0;
$l65 = 0;
$l54 = 0;
$l28 = 0;
do {
$l16 = (\is_int($v64 = $l66 * $l69) ? $v64 : __mul64($l66, $l69));
$t173 = ($l16 === 0);
if ($t173) { break 1; }
$l54 = (\is_int($v64 = $l16 * 3) ? $v64 : __mul64($l16, 3));
$t174 = F267::run($l54, 1, 3283403803);
$l28 = ($t174 & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 11488, 0);
__storeI64($l9 + 11480, $l48);
__storeI328($l9 + 11496, 0);
__storeI64($l9 + 11464, 0);
__storeI64($l9 + 11472, 0);
do {
if (($addr = $l9 + 12472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t175;
if (($addr = $l9 + 12504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l73 = $t176;
$l16 = (\is_int($v64 = $l72 * $l73) ? $v64 : __mul64($l72, $l73));
$t177 = ($l16 === 0);
if ($t177) { break 1; }
$l65 = $l16 << (6 & 63);
$t178 = F267::run($l65, 8, 3283403803);
$l56 = ($t178 & 0xFFFFFFFF);
} while (false);
$l44 = 0;
$l45 = 0;
do {
if (($addr = $l9 + 12512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l74 = $t179;
if (($addr = $l9 + 12480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l75 = $t180;
$l62 = (((1 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? (((\is_int($v64 = $l74 * $l75) ? $v64 : __mul64($l74, $l75))) << (6 & 63)) : 1;
$l76 = (int)(($l62 === 0));
$t181 = $l76;
if ($t181) { break 1; }
$t182 = F292::run($l62, 8, 3283403803);
$l45 = ($t182 & 0xFFFFFFFF);
$l14 = $l45;
$l16 = $l62;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l14, 4638707616191610880);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$t183 = ($l16 !== 0);
if ($t183) { continue 1; }
break;
}
} while (false);
do {
if (($addr = $l9 + 12520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l77 = $t184;
if (($addr = $l9 + 12488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l78 = $t185;
$l15 = (int)(((2 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN)));
$l61 = ($l15) ? (((\is_int($v64 = $l77 * $l78) ? $v64 : __mul64($l77, $l78))) << (6 & 63)) : 1;
$l79 = (int)(($l61 === 0));
$t186 = $l79;
if ($t186) { break 1; }
$t187 = F292::run($l61, 8, 3283403803);
$l44 = ($t187 & 0xFFFFFFFF);
$l14 = $l44;
$l16 = $l61;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l14, 4638707616191610880);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$t188 = ($l16 !== 0);
if ($t188) { continue 1; }
break;
}
} while (false);
$l80 = ($l15) ? ($l77 << (3 & 63)) : 1;
$l81 = (((1 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN))) ? ($l74 << (3 & 63)) : 1;
$l82 = (($l53 * 3) & 0xFFFFFFFF);
$l83 = $l73 << (3 & 63);
$l84 = __mul32((($l64 & 0xFFFFFFFF)), 24);
$l85 = __mul32((__mul32($l53, (($l63 & 0xFFFFFFFF)))), 24);
$l86 = ((($l9 + 11208) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l87 = $l28;
$l88 = 0;
$l89 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t189 = !(($l88 ^ \PHP_INT_MIN) < ($l71 ^ \PHP_INT_MIN));
if ($t189) { break 1; }
$l90 = (\is_int($v64 = $l88 * $l70) ? $v64 : __mul64($l88, $l70));
$l88 = (\is_int($v64 = $l88 + 1) ? $v64 : __add64($l88, 1));
$l91 = ($l89 ^ 4294967295);
$l92 = 0;
$l93 = $l87;
$l94 = 0;
break 2;
} while (false);
do {
$t190 = $l79;
if ($t190) { break 1; }
F85::run($l44);
} while (false);
do {
$t191 = $l76;
if ($t191) { break 1; }
F85::run($l45);
} while (false);
do {
$t192 = ($l65 === 0);
if ($t192) { break 1; }
F85::run($l56);
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
__storeI64($l9 + 10664, $l54);
__storeI64($l9 + 10656, $l54);
__storeI32($l9 + 10652, 0);
__storeI32($l9 + 10648, $l28);
__storeI32($l9 + 10644, $l52);
__storeI32($l9 + 10640, $l53);
__storeI328($l9 + 10632, 1);
__storeI64($l9 + 10664, 0);
__storeI64($l9 + 10656, 0);
__storeI64($l9 + 10648, 0);
$l55 = $l54;
break 24;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t193 = !(($l94 ^ \PHP_INT_MIN) < ($l68 ^ \PHP_INT_MIN));
if ($t193) { break 2; }
do {
$t194 = ($l50 === 0);
if ($t194) { break 1; }
$t195 = ($l89 === 0);
if ($t195) { break 1; }
$t196 = __remu($l89, $l50);
if ($t196) { break 1; }
__storeI328($l9 + 11496, 0);
__storeI32($l9 + 11492, 0);
if (($addr = $l9 + 11480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t197;
$l55 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l48 = __add64((((($l55 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN))) ? $l42 : $l55), -1);
$l14 = ($l43 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$t198 = ($l55 === 0);
if ($t198) { break 2; }
do {
$t199 = (($l55 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t199) { break 1; }
$l16 = $l48;
break 4;
} while (false);
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t200 = \ord($__bloodpdfEngineM[$addr]);
$t201 = ($t200 === 255);
if ($t201) { break 3; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = $l55;
continue 1;
}
} while (false);
F45::run(1641701901, 1055);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l55 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l48 = __add64((((($l55 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN))) ? $l42 : $l55), -1);
$l14 = ($l43 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$t202 = ($l55 === 0);
if ($t202) { break 2; }
do {
$t203 = (($l55 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t203) { break 1; }
$l16 = $l48;
break 4;
} while (false);
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t204 = \ord($__bloodpdfEngineM[$addr]);
$t205 = ($t204 !== 255);
if ($t205) { break 3; }
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l16 = $l55;
continue 1;
}
} while (false);
F45::run(1641701901, 1081);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l9 + 11480, $l16);
do {
$t206 = !(($l16 ^ \PHP_INT_MIN) < ($l42 ^ \PHP_INT_MIN));
if ($t206) { break 1; }
$t207 = __loadI328U((($l43 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t208 = (($t207 & 248) !== 208);
if ($t208) { break 1; }
__storeI64($l9 + 11480, (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1)));
} while (false);
__storeI64($l9 + 11472, 0);
__storeI64($l9 + 11464, 0);
} while (false);
$l95 = (\is_int($v64 = $l94 + 1) ? $v64 : __add64($l94, 1));
$l59 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t209 = ($l59 === $l51);
if ($t209) { break 2; }
do {
$t210 = ($l59 === 4);
if ($t210) { break 1; }
$l96 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
$l58 = ($l59 & 0xFFFFFFFF);
$l14 = ($l58 << (3 & 31)) & 0xFFFFFFFF;
$t211 = __loadI64((((($l9 + 12504) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF));
$l97 = $t211;
$l98 = $l97 << (6 & 63);
$l99 = $l97 << (3 & 63);
$l15 = ($l97 & 0xFFFFFFFF);
$l47 = ($l15 << (6 & 31)) & 0xFFFFFFFF;
$l100 = ($l15 << (9 & 31)) & 0xFFFFFFFF;
$l101 = ((($l9 + 12376) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF;
$l102 = ((($l9 + 11464) & 0xFFFFFFFF) + (($l58 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l103 = ((($l9 + 12408) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF;
$t212 = __loadI64((((($l9 + 12472) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF));
$l104 = $t212;
$t213 = __loadI64((((($l9 + 12440) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF));
$l105 = $t213 << (6 & 63);
$l106 = ((($l9 + 14400) & 0xFFFFFFFF) + (((($l105 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l107 = 0;
$l108 = 0;
$l109 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t214 = ($l109 !== $l104);
if ($t214) { break 1; }
$l59 = $l96;
continue 4;
} while (false);
$l109 = (\is_int($v64 = $l109 + 1) ? $v64 : __add64($l109, 1));
$l110 = 0;
$l111 = $l108;
$l49 = $l107;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t215 = ($l110 === $l97);
if ($t215) { break 2; }
$l14 = 0;
__fill($__bloodpdfEngineM, $l86, 0, 252);
do {
if (($addr = $l103) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t217 = F1951::run($l43, $l42, ($l9 + 11480) & 0xFFFFFFFF, ((($l9 + 13472) & 0xFFFFFFFF) + ((($t216 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l15 = $t217;
$t218 = ((($l15 + 4294967295) & 0xFFFFFFFF) > 15);
if ($t218) { break 1; }
$t219 = F1952::run($l43, $l42, ($l9 + 11480) & 0xFFFFFFFF, $l15);
$t220 = F1953::run($t219, $l15);
$l14 = $t220;
} while (false);
do {
do {
if (($addr = $l102) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t221;
$t222 = (int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < __s32(0)));
$l14 = ($l15 + $l14) & 0xFFFFFFFF;
$t223 = ($t222 !== ((int)((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) < ($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15)))));
if ($t223) { break 1; }
__storeI32($l102, $l14);
do {
$t224 = __loadI6432S($l106);
$l16 = __mul64((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14)), $t224);
$l14 = ($l16 & 0xFFFFFFFF);
$t225 = (((((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF)) !== ((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) >> (31 & 31)) & 0xFFFFFFFF));
if ($t225) { break 1; }
$l110 = (\is_int($v64 = $l110 + 1) ? $v64 : __add64($l110, 1));
__storeI32($l9 + 11208, $l14);
$l16 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t226 = ((63 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t226) { break 1; }
if (($addr = $l101) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t227 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t228 = F1951::run($l43, $l42, ($l9 + 11480) & 0xFFFFFFFF, ((($l9 + 12544) & 0xFFFFFFFF) + ((($t227 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$l14 = $t228;
$l15 = $l14 >> (4 & 31);
do {
$l14 = $l14 & 15;
$t229 = $l14;
if ($t229) { break 1; }
$t230 = ($l15 !== 15);
if ($t230) { break 2; }
$l16 = (\is_int($v64 = $l16 + 16) ? $v64 : __add64($l16, 16));
continue 4;
} while (false);
$l16 = (\is_int($v64 = $l16 + $l15) ? $v64 : __add64($l16, $l15));
$t231 = !((63 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN));
if ($t231) { break 2; }
} while (false);
$l23 = 0;
__fill($__bloodpdfEngineM, ($l9 + 15936) & 0xFFFFFFFF, 0, 512);
$l112 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t232 = ($l112 === 8);
if ($t232) { break 1; }
$l60 = $l112 << (3 & 63);
$l48 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t233 = ($l48 === 8);
if ($t233) { break 3; }
$l22 = 0.0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ((($l9 + 11208) & 0xFFFFFFFF) + (((($l23 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = $l16;
$t234 = ($l55 === 8);
if ($t234) { break 2; }
$l16 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t235;
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$t236 = ($l15 === 0);
if ($t236) { continue 1; }
break;
}
$t237 = __loadF64((((($l9 + 11504) & 0xFFFFFFFF) + (((((__add64(($l55 << (3 & 63)), $l48)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l22 = $l22 + ($t237 * ((float)($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15)));
continue 2;
} while (false);
break;
}
__storeF64((((($l9 + 15936) & 0xFFFFFFFF) + ((((($l48 | $l60) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l22);
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, ($l9 + 15424) & 0xFFFFFFFF, 0, 512);
$l48 = 0;
$l57 = ($l9 + 15936) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t238 = ($l48 === 8);
if ($t238) { break 1; }
$l55 = 0;
$l23 = ($l9 + 11504) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t239 = ($l55 === 8);
if ($t239) { break 3; }
$l22 = 0.0;
$l16 = 8;
$l14 = $l57;
$l15 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t240 = ($l16 === 0);
if ($t240) { break 2; }
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $l22 + ($t241 * $t242);
$l14 = ($l14 + 64) & 0xFFFFFFFF;
$l15 = ($l15 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t243 = F372::run($l22 + (128.0), 0.0, 255.0);
__storeF64((((($l9 + 15424) & 0xFFFFFFFF) + (((((__add64(($l55 << (3 & 63)), $l48)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t243);
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l9 + 10696) & 0xFFFFFFFF, ($l9 + 15424) & 0xFFFFFFFF, 512);
$l60 = 0;
$l57 = ($l9 + 10696) & 0xFFFFFFFF;
$l48 = $l111;
$l46 = $l49;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t244 = ($l60 === 8);
if ($t244) { break 10; }
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
$l16 = 0;
$l15 = $l46;
$l14 = $l57;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t245 = ($l16 === 8);
if ($t245) { break 2; }
$l55 = (\is_int($v64 = $l48 + $l16) ? $v64 : __add64($l48, $l16));
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t246 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t246;
do {
do {
do {
$t247 = ((1 ^ \PHP_INT_MIN) < ($l59 ^ \PHP_INT_MIN));
if ($t247) { break 1; }
do {
do {
$t248 = $l58;
if ($t248 === 0) { break 1; } elseif ($t248 === 1) { break 2; } else { break 1; }
} while (false);
$l23 = $l56;
$t249 = (($l55 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN));
if ($t249) { break 3; }
F48::run(1641701901, 1334);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l45;
$t250 = (($l55 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t250) { break 2; }
F48::run(1641701901, 1343);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l23 = $l44;
$t251 = !(($l55 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t251) { break 2; }
} while (false);
__storeF64((($l23 + $l15) & 0xFFFFFFFF), $l22);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1641701901, 1348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l48 = (\is_int($v64 = $l48 + $l99) ? $v64 : __add64($l48, $l99));
$l46 = ($l46 + $l47) & 0xFFFFFFFF;
$l57 = ($l57 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l48 = (\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1));
continue 1;
}
} while (false);
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l112 = (\is_int($v64 = $l112 + 1) ? $v64 : __add64($l112, 1));
continue 1;
}
} while (false);
do {
$t252 = F1952::run($l43, $l42, ($l9 + 11480) & 0xFFFFFFFF, $l14);
$t253 = F1953::run($t252, $l14);
$t254 = __loadI6432S((((($l9 + 14400) & 0xFFFFFFFF) + ((((($l16 | $l105) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l55 = __mul64((($t253 >= 0x80000000 ? $t253 - 0x100000000 : $t253)), $t254);
$l14 = ($l55 & 0xFFFFFFFF);
$t255 = (((((($l55 >> 32) & 4294967295)) & 0xFFFFFFFF)) !== ((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) >> (31 & 31)) & 0xFFFFFFFF));
if ($t255) { break 1; }
$t256 = __loadI328U((((($l16 & 0xFFFFFFFF)) + 1238360) & 0xFFFFFFFF));
__storeI32((((($l9 + 11208) & 0xFFFFFFFF) + (($t256 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
continue 2;
} while (false);
break;
}
F45::run(1641701901, 1279);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1641701901, 1201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1641701901, 1192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l111 = (\is_int($v64 = $l111 + 8) ? $v64 : __add64($l111, 8));
$l49 = ($l49 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l108 = (\is_int($v64 = $l108 + $l98) ? $v64 : __add64($l108, $l98));
$l107 = ($l107 + $l100) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(1641701901, 1139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t257 = ($l94 === $l91);
if ($t257) { break 1; }
$l89 = ($l89 + 1) & 0xFFFFFFFF;
$l16 = 0;
$l58 = $l93;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t258 = ($l16 === $l70);
if ($t258) { break 3; }
$t259 = !__ltu64(((\is_int($v64 = $l16 + $l90) ? $v64 : __add64($l16, $l90))), $l69);
if ($t259) { break 3; }
$l97 = (\is_int($v64 = $l16 + 1) ? $v64 : __add64($l16, 1));
$l111 = (\is_int($v64 = $l16 * $l78) ? $v64 : __mul64($l16, $l78));
$l110 = (\is_int($v64 = $l16 * $l75) ? $v64 : __mul64($l16, $l75));
$l99 = (\is_int($v64 = $l16 * $l72) ? $v64 : __mul64($l16, $l72));
$l48 = 0;
$l16 = $l67;
$l55 = $l92;
$l59 = 0;
$l60 = 0;
$l14 = $l58;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t260 = ($l16 === 0);
if ($t260) { break 2; }
$t261 = !(($l55 ^ \PHP_INT_MIN) < ($l66 ^ \PHP_INT_MIN));
if ($t261) { break 2; }
do {
do {
do {
do {
$l112 = __add64((__mul64($l83, (__divu64($l99, $l63)))), (__divu64($l48, $l64)));
$t262 = !(($l112 ^ \PHP_INT_MIN) < ($l65 ^ \PHP_INT_MIN));
if ($t262) { break 1; }
$t263 = __loadF64((($l56 + (((($l112 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l22 = $t263;
do {
$t264 = ($l51 !== 1);
if ($t264) { break 1; }
do {
$t265 = (((int)(($l22 <= (0.0)))) === 0);
if ($t265) { break 1; }
$l15 = 0;
$l23 = 0;
$l57 = 0;
break 5;
} while (false);
$l21 = \floor(($l22 + (0.5)));
$l15 = (($l22 >= (255.0))) ? 4294967295 : ((($l21 != $l21)) ? 0 : (__sat_u32((__fmin((__fmax($l21, (0.0))), (255.0))))));
$l23 = $l15;
$l57 = $l15;
break 4;
} while (false);
$l112 = __add64((__mul64((__divu64($l110, $l63)), $l81)), (__divu64($l60, $l64)));
$t266 = (($l112 ^ \PHP_INT_MIN) < ($l62 ^ \PHP_INT_MIN));
if ($t266) { break 2; }
F48::run(1641701901, 1492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1641701901, 1439);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l105 = __add64((__mul64((__divu64($l111, $l63)), $l80)), (__divu64($l59, $l64)));
$t267 = !(($l105 ^ \PHP_INT_MIN) < ($l61 ^ \PHP_INT_MIN));
if ($t267) { break 2; }
$t268 = __loadF64((($l45 + (((($l112 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t268 + (-128.0);
$l23 = 0;
$l57 = 0;
do {
$t269 = __loadF64((($l44 + (((($l105 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l36 = $t269 + (-128.0);
$l37 = $l22 + ($l36 * (1.402));
$t270 = ($l37 <= (0.0));
if ($t270) { break 1; }
$l38 = \floor(($l37 + (0.5)));
$l57 = (($l37 >= (255.0))) ? 4294967295 : ((($l38 != $l38)) ? 0 : (__sat_u32((__fmin((__fmax($l38, (0.0))), (255.0))))));
} while (false);
do {
$l36 = ($l22 + ($l21 * (-0.344136))) + ($l36 * (-0.714136));
$t271 = ($l36 <= (0.0));
if ($t271) { break 1; }
$l37 = \floor(($l36 + (0.5)));
$l23 = (($l36 >= (255.0))) ? 4294967295 : ((($l37 != $l37)) ? 0 : (__sat_u32((__fmin((__fmax($l37, (0.0))), (255.0))))));
} while (false);
do {
$l22 = $l22 + ($l21 * (1.772));
$t272 = (((int)(($l22 <= (0.0)))) === 0);
if ($t272) { break 1; }
$l15 = 0;
break 2;
} while (false);
$l21 = \floor(($l22 + (0.5)));
$l15 = (($l22 >= (255.0))) ? 4294967295 : ((($l21 != $l21)) ? 0 : (__sat_u32((__fmin((__fmax($l21, (0.0))), (255.0))))));
} while (false);
__storeI328($l14, $l57);
__storeI328((($l14 + 2) & 0xFFFFFFFF), $l15);
__storeI328((($l14 + 1) & 0xFFFFFFFF), $l23);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l55 = (\is_int($v64 = $l55 + 1) ? $v64 : __add64($l55, 1));
$l48 = (\is_int($v64 = $l48 + $l73) ? $v64 : __add64($l48, $l73));
$l59 = (\is_int($v64 = $l59 + $l77) ? $v64 : __add64($l59, $l77));
$l60 = (\is_int($v64 = $l60 + $l74) ? $v64 : __add64($l60, $l74));
$l14 = ($l14 + 3) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1641701901, 1502);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l58 = ($l58 + $l82) & 0xFFFFFFFF;
$l16 = $l97;
continue 1;
}
} while (false);
F45::run(1641701901, 1355);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l92 = (\is_int($v64 = $l92 + $l67) ? $v64 : __add64($l92, $l67));
$l93 = ($l93 + $l84) & 0xFFFFFFFF;
$l94 = $l95;
continue 1;
}
} while (false);
$l87 = ($l87 + $l85) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = ($l15 + 64) & 0xFFFFFFFF;
$l54 = (\is_int($v64 = $l54 + 1) ? $v64 : __add64($l54, 1));
continue 1;
}
} while (false);
F45::run(1641701901, 940);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1641701901, 941);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1641701901, 931);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1641701901, 932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1641701901, 926);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1641701901, 922);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1641701901, 899);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1641701901, 843);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 12;
} while (false);
$l14 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
__storeI64((((($l9 + 12376) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF), $l59);
__storeI64((((($l9 + 12408) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF), $l65);
$l54 = $l60;
continue 1;
}
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 9;
} while (false);
$t273 = (($l54 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t273) { continue 2; }
$t274 = __loadI328U((($l43 + (($l55 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t275 = __loadI328U((($l14 + 4) & 0xFFFFFFFF));
$l50 = (($t274 << (8 & 31)) & 0xFFFFFFFF) | $t275;
continue 2;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t276 = !(($l55 ^ \PHP_INT_MIN) < ($l48 ^ \PHP_INT_MIN));
if ($t276) { continue 2; }
do {
do {
$l23 = ($l55 & 0xFFFFFFFF);
$t277 = __loadI328U((($l43 + $l23) & 0xFFFFFFFF));
$l101 = $t277;
$t278 = ($l101 > 31);
if ($t278) { break 1; }
$l102 = $l101 & 15;
$t279 = ($l102 > 3);
if ($t279) { break 1; }
$l60 = (\is_int($v64 = $l55 + 17) ? $v64 : __add64($l55, 17));
$t280 = (($l48 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t280) { break 1; }
__fill($__bloodpdfEngineM, ($l9 + 12248) & 0xFFFFFFFF, 0, 128);
$l14 = ($l44 + $l23) & 0xFFFFFFFF;
$l16 = 0;
$l15 = ($l9 + 12248) & 0xFFFFFFFF;
$l54 = 16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t281 = ($l54 === 0);
if ($t281) { break 2; }
$t282 = __loadI648U($l14);
$l55 = $t282;
__storeI64($l15, $l55);
$l54 = (\is_int($v64 = $l54 + -1) ? $v64 : __add64($l54, -1));
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + $l55) ? $v64 : __add64($l16, $l55));
continue 1;
}
} while (false);
do {
$l55 = (\is_int($v64 = $l16 + $l60) ? $v64 : __add64($l16, $l60));
$t283 = !(($l48 ^ \PHP_INT_MIN) < ($l55 ^ \PHP_INT_MIN));
if ($t283) { break 1; }
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 11;
} while (false);
F1949::run(($l9 + 12016) & 0xFFFFFFFF);
__storeI328($l9 + 12244, 1);
F97::run(($l9 + 10672) & 0xFFFFFFFF, $l16);
do {
if (($addr = $l9 + 12032) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t284 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t285 = ($t284 === 0);
if ($t285) { break 1; }
$t286 = __loadI6432U($l9 + 12016);
F85::run($t286);
} while (false);
if (($addr = $l9 + 10688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 12032, $t287);
if (($addr = $l9 + 10680) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 12024, $t288);
if (($addr = $l9 + 10672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t289 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 12016, $t289);
$l14 = ($l46 + $l23) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t290 = ($l16 !== 0);
if ($t290) { break 1; }
$l58 = 0;
$l23 = ($l9 + 12248) & 0xFFFFFFFF;
$l16 = 16;
$l14 = $l47;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t291 = ($l16 === 0);
if ($t291) { break 7; }
do {
do {
if (($addr = $l23) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t292 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t292;
$t293 = (($l28 >= 0x80000000 ? $l28 - 0x100000000 : $l28) < __s32(1));
if ($t293) { break 1; }
__storeI32((($l14 + 4294967228) & 0xFFFFFFFF), $l15);
__storeI32((($l14 + 68) & 0xFFFFFFFF), $l58);
$l56 = (int)((($l28 >= 0x80000000 ? $l28 - 0x100000000 : $l28) < __s32(0)));
$l57 = ($l15 + $l28) & 0xFFFFFFFF;
$t294 = ($l56 !== ((int)((($l57 >= 0x80000000 ? $l57 - 0x100000000 : $l57) < ($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15)))));
if ($t294) { break 6; }
__storeI32($l14, ($l57 + 4294967295) & 0xFFFFFFFF);
$l15 = ($l58 + $l28) & 0xFFFFFFFF;
$t295 = ($l56 !== ((int)((($l15 >= 0x80000000 ? $l15 - 0x100000000 : $l15) < ($l58 >= 0x80000000 ? $l58 - 0x100000000 : $l58)))));
if ($t295) { break 7; }
$l58 = $l15;
break 2;
} while (false);
__storeI32($l14, 4294967295);
$l57 = $l15;
} while (false);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l23 = ($l23 + 8) & 0xFFFFFFFF;
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l15 = ($l57 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t296 = \ord($__bloodpdfEngineM[$addr]);
$l15 = $t296;
$t297 = F74::run(($l9 + 12016) & 0xFFFFFFFF, 1, 3283403803);
__storeI328($t297, $l15);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1641701901, 682);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1641701901, 688);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1950::run(($l9 + 12544) & 0xFFFFFFFF);
F1950::run(($l9 + 13472) & 0xFFFFFFFF);
break 9;
} while (false);
$l14 = (((($l101 < 16)) ? (($l9 + 13472) & 0xFFFFFFFF) : (($l9 + 12544) & 0xFFFFFFFF)) + ((($l102 * 232) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F721::run($l14);
__copy($__bloodpdfEngineM, $l14, ($l9 + 12016) & 0xFFFFFFFF, 232);
continue 1;
}
break;
}
} while (false);
F45::run(1783214370, 147);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l28 = 0;
__storeI328($l9 + 8416, 0);
break 8;
} while (false);
F48::run(1783214370, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t298 = ($l26 !== 1);
if ($t298) { break 3; }
if (($addr = $l9 + 8613) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t299 = \ord($__bloodpdfEngineM[$addr]);
$t300 = (($t299 & 255) !== 8);
if ($t300) { break 3; }
if (($addr = $l9 + 8576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t302 = (((int)(($t301 === 0))) === 0);
if ($t302) { break 3; }
do {
do {
if (($addr = $l9 + 8609) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t303 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t303;
$t304 = ($l14 !== 1);
if ($t304) { break 1; }
$l16 = 3;
break 2;
} while (false);
$t305 = $l14;
if ($t305) { break 4; }
$l16 = 1;
} while (false);
F1943::run(($l9 + 10600) & 0xFFFFFFFF, $l23, $l41, $l16);
if (($addr = $l9 + 10600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t306 = \ord($__bloodpdfEngineM[$addr]);
$t307 = ($t306 === 0);
if ($t307) { break 3; }
if (($addr = $l9 + 10624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t308;
if (($addr = $l9 + 10616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t309;
if (($addr = $l9 + 10608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t310 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t310;
$t311 = ($l14 === 1);
if ($t311) { break 1; }
F97::run(($l9 + 10576) & 0xFFFFFFFF, (\is_int($v64 = $l41 * 3) ? $v64 : __mul64($l41, 3)));
$l16 = $l41;
$l15 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t312 = ($l16 === 0);
if ($t312) { break 1; }
$t313 = (((int)(($l54 === 0))) === 0);
if ($t313) { break 2; }
F48::run(805025521, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t314 = ($l55 === 0);
if ($t314) { break 1; }
F85::run($l28);
} while (false);
if (($addr = $l9 + 10592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t315 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t315;
if (($addr = $l9 + 10584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t316 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t316;
if (($addr = $l9 + 10576) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t317 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t317;
break 3;
} while (false);
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t318 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t318;
$t319 = F74::run(($l9 + 10576) & 0xFFFFFFFF, 1, 1610051043);
__storeI328($t319, $l14);
$t320 = F74::run(($l9 + 10576) & 0xFFFFFFFF, 1, 1610051043);
__storeI328($t320, $l14);
$t321 = F74::run(($l9 + 10576) & 0xFFFFFFFF, 1, 1610051043);
__storeI328($t321, $l14);
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l54 = (\is_int($v64 = $l54 + -1) ? $v64 : __add64($l54, -1));
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t322 = !__ltu64($l54, ((\is_int($v64 = $l41 * 3) ? $v64 : __mul64($l41, 3))));
if ($t322) { break 1; }
do {
$t323 = ($l55 === 0);
if ($t323) { break 1; }
F85::run($l28);
} while (false);
do {
$t324 = ($l18 === 0);
if ($t324) { break 1; }
F85::run($l40);
} while (false);
__storeI328($l9 + 8312, 0);
$t325 = $l26;
if ($t325) { break 4; }
F1954::run(($l9 + 10632) & 0xFFFFFFFF);
break 4;
} while (false);
$l42 = __divu64($l17, 12);
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t326 = ($l17 === $l41);
if ($t326) { break 1; }
$l57 = __mul32((($l17 & 0xFFFFFFFF)), 3);
$t327 = __loadI328U((($l28 + $l57) & 0xFFFFFFFF));
$l22 = __fdiv(((float)$t327), (255.0));
$l58 = ($l57 + 2) & 0xFFFFFFFF;
$t328 = __loadI328U((($l28 + $l58) & 0xFFFFFFFF));
$l21 = __fdiv(((float)$t328), (255.0));
$l56 = ($l57 + 1) & 0xFFFFFFFF;
$t329 = __loadI328U((($l28 + $l56) & 0xFFFFFFFF));
$l36 = __fdiv(((float)$t329), (255.0));
$l16 = $l42;
$l14 = $l40;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t330 = ($l16 === 0);
if ($t330) { break 3; }
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t332 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$t333 = __loadF64((($l14 + 16) & 0xFFFFFFFF));
$t334 = __loadF64((($l14 + 24) & 0xFFFFFFFF));
$t335 = F372::run(((($l22 * $t331) + ($l36 * $t332)) + ($l21 * $t333)) + $t334, 0.0, 1.0);
$l37 = $t335;
$l15 = ($l14 + 72) & 0xFFFFFFFF;
$t336 = __loadF64((($l14 + 32) & 0xFFFFFFFF));
$t337 = __loadF64((($l14 + 40) & 0xFFFFFFFF));
$t338 = __loadF64((($l14 + 48) & 0xFFFFFFFF));
$t339 = __loadF64((($l14 + 56) & 0xFFFFFFFF));
$t340 = F372::run(((($l22 * $t336) + ($l36 * $t337)) + ($l21 * $t338)) + $t339, 0.0, 1.0);
$l38 = $t340;
$l26 = ($l14 + 64) & 0xFFFFFFFF;
$l20 = ($l14 + 80) & 0xFFFFFFFF;
$l23 = ($l14 + 88) & 0xFFFFFFFF;
$l16 = (\is_int($v64 = $l16 + -1) ? $v64 : __add64($l16, -1));
$l14 = ($l14 + 96) & 0xFFFFFFFF;
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l20) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t343 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l23) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t345 = F372::run(((($l22 * $t341) + ($l36 * $t342)) + ($l21 * $t343)) + $t344, 0.0, 1.0);
$l21 = $t345;
$l36 = $l38;
$l22 = $l37;
continue 1;
}
} while (false);
do {
$t346 = ($l18 === 0);
if ($t346) { break 1; }
F85::run($l40);
} while (false);
F303::run(($l9 + 10552) & 0xFFFFFFFF, (($l54 === 0)) ? 1298688 : $l28, $l54);
do {
$t347 = ($l55 === 0);
if ($t347) { break 1; }
F85::run($l28);
} while (false);
__storeI64($l34 + 16, 0);
__storeI64($l34 + 8, 0);
__storeI64($l34, 0);
if (($addr = $l9 + 8544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t348);
if (($addr = $l9 + 8552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t349);
if (($addr = $l9 + 8560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t350);
F284::run($l33);
if (($addr = $l9 + 10552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t351 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35, $t351);
if (($addr = $l9 + 10560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 8, $t352);
if (($addr = $l9 + 10568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l35 + 16, $t353);
__storeI32($l9 + 8392, $l30);
__storeI328($l9 + 8413, 8);
__storeI32($l9 + 8400, $l32);
__storeI32($l9 + 8396, $l31);
__storeI3216($l9 + 8414, 0);
__storeI64($l9 + 8404, 72058697844523008);
if (($addr = $l9 + 8612) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t354 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l9 + 8412, $t354);
$l28 = 1;
__storeI328($l9 + 8312, 1);
do {
if (($addr = $l9 + 10632) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t355 = \ord($__bloodpdfEngineM[$addr]);
$t356 = ($t355 !== 1);
if ($t356) { break 1; }
F1954::run(($l9 + 10632) & 0xFFFFFFFF);
} while (false);
F1383::run(($l9 + 8520) & 0xFFFFFFFF);
F621::run($l29, $l35);
$l20 = $l30;
break 7;
} while (false);
$l14 = 0;
do {
$l22 = $l22 * (255.0);
$t357 = ($l22 <= (0.0));
if ($t357) { break 1; }
$l37 = \floor(($l22 + (0.5)));
$l14 = (($l22 >= (255.0))) ? 4294967295 : ((($l37 != $l37)) ? 0 : (__sat_u32((__fmin((__fmax($l37, (0.0))), (255.0))))));
} while (false);
do {
$t358 = ($l55 !== 0);
if ($t358) { break 1; }
__storeI64($l9 + 14416, 0);
__storeI64($l9 + 14408, $l54);
__storeI32($l9 + 14404, 0);
__storeI32($l9 + 14400, $l28);
F1955::run(($l9 + 14400) & 0xFFFFFFFF, $l54, $l54, 1610051043);
if (($addr = $l9 + 14416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t359;
if (($addr = $l9 + 14408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t360;
if (($addr = $l9 + 14400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t361;
} while (false);
__storeI328((($l28 + $l57) & 0xFFFFFFFF), $l14);
$l14 = 0;
$l15 = 0;
do {
$l22 = $l36 * (255.0);
$t362 = ($l22 <= (0.0));
if ($t362) { break 1; }
$l36 = \floor(($l22 + (0.5)));
$l15 = (($l22 >= (255.0))) ? 4294967295 : ((($l36 != $l36)) ? 0 : (__sat_u32((__fmin((__fmax($l36, (0.0))), (255.0))))));
} while (false);
__storeI328((($l28 + $l56) & 0xFFFFFFFF), $l15);
do {
$l22 = $l21 * (255.0);
$t363 = ($l22 <= (0.0));
if ($t363) { break 1; }
$l21 = \floor(($l22 + (0.5)));
$l14 = (($l22 >= (255.0))) ? 4294967295 : ((($l21 != $l21)) ? 0 : (__sat_u32((__fmin((__fmax($l21, (0.0))), (255.0))))));
} while (false);
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
__storeI328((($l28 + $l58) & 0xFFFFFFFF), $l14);
continue 1;
}
} while (false);
__storeI328($l9 + 10632, 0);
} while (false);
do {
$t364 = ($l18 !== 0);
if ($t364) { break 1; }
__storeI328($l9 + 8312, 0);
break 2;
} while (false);
F85::run($l40);
__storeI328($l9 + 8312, 0);
} while (false);
F1383::run(($l9 + 8520) & 0xFFFFFFFF);
} while (false);
$l28 = 0;
} while (false);
$l18 = ($l20 << (32 & 63)) | 1;
$l14 = 1;
$l15 = 0;
$l23 = 0;
$l27 = 0.0;
break 2;
} while (false);
$l14 = 0;
$l24 = 0.0;
$l25 = 0.0;
$l23 = 0;
$l27 = 0.0;
$l28 = 0;
} while (false);
if (($addr = $l1 + 3528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t365;
F508::run(($l9 + 64) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
if (($addr = $l9 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t366;
if (($addr = $l9 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t367;
F508::run(($l9 + 48) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l5);
if (($addr = $l9 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l55 = $t368;
if (($addr = $l9 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t369 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t369;
F1621::run(($l9 + 32) & 0xFFFFFFFF, $l13, $l3, 1246992);
if (($addr = $l9 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t370;
if (($addr = $l9 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t371 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t371;
F1621::run(($l9 + 16) & 0xFFFFFFFF, $l13, $l3, 1240312);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t372;
if (($addr = $l9 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t373 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t373;
do {
do {
$t374 = ($l41 !== 1);
if ($t374) { break 1; }
$l13 = 1;
$t375 = __loadI328U((($l12 + 3037) & 0xFFFFFFFF));
if (($addr = $l9 + 10528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t376 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t380 = F509::run($t375, \unpack('e', \pack('q', $l42))[1], $t376, $t377, $t378, $t379);
$l36 = $t380;
break 2;
} while (false);
$l13 = ($l60 & 0xFFFFFFFF);
$l36 = \unpack('e', \pack('q', $l48))[1];
} while (false);
$l20 = (int)(($l5 < (0.0)));
do {
$t381 = ($l16 !== 1);
if ($t381) { break 1; }
$t382 = __loadI328U((($l12 + 3037) & 0xFFFFFFFF));
if (($addr = $l9 + 10520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t385 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t387 = F1188::run($t382, \unpack('e', \pack('q', $l55))[1], $t383, $t384, $t385, $t386);
$l54 = \unpack('q', \pack('e', $t387))[1];
$l17 = 1;
} while (false);
$l21 = ($l20) ? $l22 : $l5;
__storeI328($l9 + 6176, 0);
$l20 = ($l17 & 0xFFFFFFFF);
do {
do {
$t388 = ($l14 === 0);
if ($t388) { break 1; }
$l29 = ($l16 & 0xFFFFFFFF);
do {
do {
if (($addr = $l12 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t389;
$l31 = (int)(($l22 > (0.001)));
$t390 = (($l23 | $l31) === 0);
if ($t390) { break 1; }
$l22 = ($l31) ? $l22 : $l27;
break 2;
} while (false);
$l22 = (($l24 > (0.001))) ? (__fdiv($l25, $l24)) : (1.0);
} while (false);
F1956::run($l9, $l12, $l7, $l8, $l13, $l36, $l20, \unpack('e', \pack('q', $l54))[1], $l29, \unpack('e', \pack('q', $l55))[1], $l25, $l24, $l22, $l4, $l21, ($l9 + 10520) & 0xFFFFFFFF, ($l9 + 10488) & 0xFFFFFFFF);
$l30 = 0;
$l113 = 0.0;
if (($addr = $l9 + 10520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t391;
if (($addr = $l9 + 10488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t392;
if (($addr = $l9 + 10544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t393;
if (($addr = $l9 + 10512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t394;
if (($addr = $l9 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t395;
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t396;
break 2;
} while (false);
F1722::run(($l9 + 6120) & 0xFFFFFFFF, $l1, $l2, $l3, $l12);
if (($addr = $l9 + 6136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 6176, $t397);
if (($addr = $l9 + 6144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 6184, $t398);
if (($addr = $l9 + 6152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t399 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 6192, $t399);
if (($addr = $l9 + 6160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t400 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 6200, $t400);
do {
do {
$t401 = (($l7 & 255) !== 1);
if ($t401) { break 1; }
$l22 = 0.0;
if (($addr = $l9 + 10544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t402 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t402;
if (($addr = $l9 + 10528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t403 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t403;
if (($addr = $l9 + 10512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t404;
if (($addr = $l9 + 10496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t405 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t405;
$l8 = ((($l8 - $l36) - $l37) - $l5) - $l38;
$t406 = (((int)(($l8 >= (0.0)))) === 0);
if ($t406) { break 2; }
$l22 = 0.0;
$t407 = ($l8 == (0.0));
if ($t407) { break 2; }
$l22 = $l8;
break 2;
} while (false);
if (($addr = $l9 + 6120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t408 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = ((($l13 & 255) === 1)) ? $l36 : $t408;
if (($addr = $l9 + 10512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t409;
if (($addr = $l9 + 10496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t410;
if (($addr = $l9 + 10544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t411 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l36 = $t411;
if (($addr = $l9 + 10528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t412;
} while (false);
if (($addr = $l9 + 6168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t413;
if (($addr = $l9 + 6128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l113 = $t414;
$t415 = F510::run($l12, $l22, $l4, $l37, $l36, $l38, $l5);
$l22 = $t415;
do {
$t416 = (($l20 & 255) !== 1);
if ($t416) { break 1; }
if (($addr = $l9 + 10520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t417 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t417;
if (($addr = $l9 + 10536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t419;
if (($addr = $l9 + 10504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t420 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t421 = F1113::run($l12, \unpack('e', \pack('q', $l54))[1], $l21, $l37, $t418, $l38, $t420);
$l21 = $t421;
break 2;
} while (false);
if (($addr = $l9 + 10520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t422;
if (($addr = $l9 + 10536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t423 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l38 = $t424;
if (($addr = $l9 + 10504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t425 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t426 = F1113::run($l12, $l113, $l21, $l37, $t423, $l38, $t425);
$l21 = $t426;
} while (false);
$l39 = $l38 + $l37;
$l8 = $l5 + $l36;
do {
do {
$t427 = (((int)(($l22 > (0.0)))) === 0);
if ($t427) { break 1; }
$t428 = (((int)(($l21 > (0.0)))) === 0);
if ($t428) { break 1; }
$l36 = $l21;
$l5 = $l22;
do {
if (($addr = $l12 + 3089) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t429 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t429;
$t430 = ($l20 === 0);
if ($t430) { break 1; }
$l36 = $l21;
$l5 = $l22;
$t431 = $l23 & (((int)(($l27 > (0.001)))) ^ 1);
if ($t431) { break 1; }
$l27 = (($l24 > (0.001))) ? (__fdiv($l25, $l24)) : (1.0);
$l114 = __fdiv($l22, $l21);
$l36 = $l24;
$l5 = $l25;
do {
do {
do {
do {
do {
$t432 = ($l20 + 4294967295) & 0xFFFFFFFF;
if ($t432 === 0) { break 1; } elseif ($t432 === 1) { break 2; } elseif ($t432 === 2) { break 6; } elseif ($t432 === 3) { break 4; } else { break 1; }
} while (false);
$t433 = (((int)(($l27 > $l114))) === 0);
if ($t433) { break 2; }
break 4;
} while (false);
$t434 = (((int)(($l27 > $l114))) === 0);
if ($t434) { break 3; }
} while (false);
$l5 = $l27 * $l21;
$l36 = $l21;
break 3;
} while (false);
$l20 = (int)(($l27 > $l114));
$l36 = ($l20) ? $l22 : ($l27 * $l21);
$t435 = $l36;
$t436 = ((int)(($l25 <= $l36))) ^ 1;
$l36 = ($l20) ? (__fdiv($l22, $l27)) : $l21;
$l20 = $t436 | (((int)(($l24 <= $l36))) ^ 1);
$l5 = ($l20) ? $t435 : $l25;
$l36 = ($l20) ? $l36 : $l24;
break 2;
} while (false);
$l36 = __fdiv($l22, $l27);
$l5 = $l22;
} while (false);
$t437 = F1919::run(($l12 + 1136) & 0xFFFFFFFF, $l22 - $l5);
$l8 = $l8 + $t437;
$t438 = F1919::run(($l12 + 1160) & 0xFFFFFFFF, $l21 - $l36);
$l24 = $l39 + $t438;
break 2;
} while (false);
$l36 = $l21;
$l5 = $l22;
$l24 = $l39;
} while (false);
__storeI328($l9 + 2584, $l15);
__copy($__bloodpdfEngineM, (($l9 + 2584) & 0xFFFFFFFF) | 1, ($l9 + 10145) & 0xFFFFFFFF, 287);
__storeI32($l9 + 2872, $l26);
__copy($__bloodpdfEngineM, ($l9 + 2876) & 0xFFFFFFFF, ($l9 + 8660) & 0xFFFFFFFF, 1484);
__copy($__bloodpdfEngineM, ($l9 + 144) & 0xFFFFFFFF, ($l9 + 2584) & 0xFFFFFFFF, 1776);
F1957::run(($l9 + 144) & 0xFFFFFFFF, ($l9 + 2584) & 0xFFFFFFFF);
do {
do {
if (($addr = $l9 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t439 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t439;
$t440 = $l13;
if ($t440) { break 1; }
$l23 = 12;
$l16 = 0;
$l29 = 0;
$l31 = 0;
$l17 = 0;
break 2;
} while (false);
$l15 = ($l9 + 2592) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l9 + 5840) & 0xFFFFFFFF, $l15, 280);
__fill($__bloodpdfEngineM, $l15, 0, 280);
if (($addr = $l9 + 2872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t441;
$l26 = ($l9 + 2880) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l9 + 4360) & 0xFFFFFFFF, $l26, 1480);
__fill($__bloodpdfEngineM, $l26, 0, 1480);
__storeI64($l9 + 2120, 0);
__storeI64($l9 + 2112, 0);
__storeF64($l9 + 2136, $l36);
__storeF64($l9 + 2128, $l5);
if (($addr = $l12 + 3028) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1387::run(($l9 + 120) & 0xFFFFFFFF, $l1, $l2, ($l9 + 5840) & 0xFFFFFFFF, $l15, ($l9 + 2112) & 0xFFFFFFFF, $t442, ($l9 + 4360) & 0xFFFFFFFF);
F337::run(($l9 + 5840) & 0xFFFFFFFF);
F349::run(0, 0, 0);
$l23 = 13;
if (($addr = $l9 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t443;
if (($addr = $l9 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t444;
if (($addr = $l9 + 124) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t445;
if (($addr = $l9 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t446 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l29 = $t446;
} while (false);
if (($addr = $l9 + 10504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t447;
if (($addr = $l9 + 10536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l27 = $t448;
if (($addr = $l9 + 10544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l115 = $t449;
if (($addr = $l9 + 10528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l9 + 10512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t451 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l116 = $t451;
if (($addr = $l9 + 10496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l114 = ((($l22 + $l115) + $t450) + $l116) + $t452;
F1958::run($l12, $l4, $l114, $l7, ($l9 + 10456) & 0xFFFFFFFF);
if (($addr = $l9 + 6176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t453 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t453;
do {
do {
do {
do {
do {
do {
$t454 = $l14;
if ($t454) { break 1; }
$t455 = (((int)(($l22 > (0.0)))) === 0);
if ($t455) { break 2; }
$t456 = (((int)(($l21 > (0.0)))) === 0);
if ($t456) { break 3; }
$l26 = 0;
$l15 = 0;
$t457 = (($l20 & 255) === 0);
if ($t457) { break 6; }
if (($addr = $l9 + 6200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2576, $t458);
if (($addr = $l9 + 6192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2568, $t459);
if (($addr = $l9 + 6184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2560, $t460);
if (($addr = $l12 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t461 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t462 = F116::run($l2, $l30, $t461);
$l4 = $t462;
if (($addr = $l12 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t464 = F117::run($l2, $l30, $t463);
$l22 = $t464;
if (($addr = $l12 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t465 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 2824) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t466 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 3102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t467 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l12 + 3103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t468 = \ord($__bloodpdfEngineM[$addr]);
F1313::run(($l9 + 2248) & 0xFFFFFFFF, $l2, $l30, ($l9 + 2560) & 0xFFFFFFFF, $t465, ($l12 + 3028) & 0xFFFFFFFF, $l116 + $l115, ((($l4 + ((($l113 > (0.0))) ? $l113 : $l21)) - $l22) * (0.5)) + $l39, $t466, 0.0, $t467, $t468);
do {
if (($addr = $l9 + 2576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t469 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t470 = ($t469 < 1);
if ($t470) { break 1; }
F64::run(($l9 + 2560) & 0xFFFFFFFF);
} while (false);
$l14 = ($l1 + 1752) & 0xFFFFFFFF;
$t471 = F124::run($l14, ($l9 + 2248) & 0xFFFFFFFF);
$l15 = $t471;
F125::run(($l9 + 2248) & 0xFFFFFFFF);
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t472 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t473 = !(($l11 ^ \PHP_INT_MIN) < ($t472 ^ \PHP_INT_MIN));
if ($t473) { break 4; }
$l26 = 1;
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t474 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t475 = __loadI32((((($t474 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$l12 = $t475;
$t476 = ($l12 === 0);
if ($t476) { break 6; }
F105::run($l14, $l15, $l12);
break 6;
} while (false);
$l26 = 0;
$l15 = 0;
$t477 = (($l20 & 255) !== 1);
if ($t477) { break 5; }
F1024::run(($l9 + 6176) & 0xFFFFFFFF);
break 4;
} while (false);
$l26 = 0;
$l15 = 0;
$t478 = (($l20 & 255) !== 1);
if ($t478) { break 4; }
F1024::run(($l9 + 6176) & 0xFFFFFFFF);
break 3;
} while (false);
$l26 = 0;
$l15 = 0;
$t479 = (($l20 & 255) !== 1);
if ($t479) { break 3; }
F1024::run(($l9 + 6176) & 0xFFFFFFFF);
break 2;
} while (false);
F48::run(1783214370, 721);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = 0;
$l15 = 0;
} while (false);
$l14 = ($l9 + 2048) & 0xFFFFFFFF;
if (($addr = $l9 + 10520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t480 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14, $t480);
if (($addr = $l9 + 10528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t481 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 8, $t481);
if (($addr = $l9 + 10536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t482 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 16, $t482);
if (($addr = $l9 + 10544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t483 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 24, $t483);
$l14 = ($l9 + 2080) & 0xFFFFFFFF;
if (($addr = $l9 + 10488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t484 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14, $t484);
if (($addr = $l9 + 10496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t485 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 8, $t485);
if (($addr = $l9 + 10504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 16, $t486);
if (($addr = $l9 + 10512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t487 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l14 + 24, $t487);
if (($addr = $l9 + 10480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t488 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2040, $t488);
if (($addr = $l9 + 10472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t489 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2032, $t489);
if (($addr = $l9 + 10464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2024, $t490);
if (($addr = $l9 + 10456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t491 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l9 + 2016, $t491);
$l12 = ($l1 + 2000) & 0xFFFFFFFF;
$t492 = F144::run($l12, ($l9 + 2016) & 0xFFFFFFFF);
$l14 = $t492;
__storeI64($l9 + 1992, 0);
__storeI64($l9 + 1984, 0);
__storeF64($l9 + 2008, ((($l21 + $l37) + $l27) + $l38) + $l25);
__storeF64($l9 + 2000, $l114);
__storeI64($l9 + 96, 0);
__storeI64($l9 + 104, 0);
__storeI64($l9 + 112, 0);
F145::run(($l9 + 2144) & 0xFFFFFFFF, $l23, ($l9 + 1984) & 0xFFFFFFFF, $l10, $l14, $l15, $l26, ($l9 + 96) & 0xFFFFFFFF);
do {
$t493 = ($l13 === 0);
if ($t493) { break 1; }
if (($addr = $l9 + 2247) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t494 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l9 + 2247, $t494 | 8);
} while (false);
__storeF64($l9 + 1976, $l36);
__storeF64($l9 + 1968, $l5);
__storeF64($l9 + 1960, $l24);
__storeF64($l9 + 1952, $l8);
$l14 = ($l1 + 3080) & 0xFFFFFFFF;
F146::run(($l9 + 2144) & 0xFFFFFFFF, ($l9 + 1952) & 0xFFFFFFFF, $l12, $l14);
do {
do {
do {
$t495 = $l19 & ((int)(($l16 === 0)));
if ($t495) { break 1; }
$t496 = F147::run(($l9 + 2144) & 0xFFFFFFFF, $l14);
$l54 = $t496;
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t497 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t497;
$t498 = !(($l54 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t498) { break 3; }
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t499 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t499;
do {
if (($addr = $l1 + 3096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t500 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t501 = ($t500 !== 0);
if ($t501) { break 1; }
__storeI64($l9 + 14416, 0);
__storeI64($l9 + 14408, $l41);
__storeI32($l9 + 14404, 0);
__storeI32($l9 + 14400, $l12);
F148::run(($l9 + 14400) & 0xFFFFFFFF, $l41, $l41, 3566428741);
if (($addr = $l9 + 14400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t502 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t502;
if (($addr = $l9 + 14408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t503 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t503;
if (($addr = $l9 + 14416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 3096, $t504);
__storeI64($l1 + 3088, $l41);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l12);
} while (false);
$l15 = __mul32((($l54 & 0xFFFFFFFF)), 696);
__storeI64((((($l12 + $l15) & 0xFFFFFFFF) + 648) & 0xFFFFFFFF), $l18);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI328((((($t505 + $l15) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF), $l28);
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t506 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t506 + $l15) & 0xFFFFFFFF;
$l15 = ($l14 + 240) & 0xFFFFFFFF;
if (($addr = $l15) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t507 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = ($l14 + 248) & 0xFFFFFFFF;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t508 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = ($l14 + 256) & 0xFFFFFFFF;
if (($addr = $l19) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t509 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t507, $t508, $t509);
__storeI64($l19, $l17);
__storeI64($l12, $l16);
__storeI32((($l14 + 244) & 0xFFFFFFFF), $l31);
__storeI32($l15, $l29);
break 2;
} while (false);
F349::run($l29, 0, $l17);
} while (false);
F872::run($l1, ($l9 + 2144) & 0xFFFFFFFF, $l3, $l6);
F961::run($l1, $l2, ($l9 + 2144) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, $l0, ($l9 + 2144) & 0xFFFFFFFF, 104);
do {
if (($addr = $l9 + 2584) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t510 = \ord($__bloodpdfEngineM[$addr]);
$t511 = ($t510 !== 1);
if ($t511) { break 1; }
F1959::run(($l9 + 2584) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 16448) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1783214370, 802);
throw new \RuntimeException('wasm trap: unreachable');
}
}
