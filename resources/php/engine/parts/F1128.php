<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1128 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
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
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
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
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0.0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l16 = ($__bloodpdfEngineG0 - 13792) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l16;
__fill($__bloodpdfEngineM, ($l16 + 10392) & 0xFFFFFFFF, 0, 3376);
__fill($__bloodpdfEngineM, ($l16 + 6912) & 0xFFFFFFFF, 0, 48);
__fill($__bloodpdfEngineM, ($l16 + 6176) & 0xFFFFFFFF, 0, 280);
F630::run(($l16 + 10392) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l13, $l14);
__copy($__bloodpdfEngineM, ($l16 + 7128) & 0xFFFFFFFF, ($l16 + 10392) & 0xFFFFFFFF, 3264);
__fill($__bloodpdfEngineM, ($l16 + 10392) & 0xFFFFFFFF, 0, 3264);
__storeI64($l16 + 7088, 0);
__storeI64($l16 + 7080, 0);
__storeI64($l16 + 7072, 0);
if (($addr = $l16 + 13672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 7120, $t0);
if (($addr = $l16 + 13664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 7112, $t1);
if (($addr = $l16 + 13656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 7104, $t2);
__storeI64($l16 + 13656, 0);
__storeI64($l16 + 13664, 0);
__storeI64($l16 + 13672, 0);
if (($addr = $l16 + 13728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l16 + 7096, $t3);
if (($addr = $l16 + 13704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t4;
if (($addr = $l16 + 13712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t5;
if (($addr = $l16 + 13720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t6;
if (($addr = $l16 + 13761) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$l20 = $t7;
if (($addr = $l16 + 13736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t8;
if (($addr = $l16 + 13744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t9;
if (($addr = $l16 + 13680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t10;
__storeI64($l16 + 13680, 0);
if (($addr = $l16 + 13688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t11;
__storeI64($l16 + 13688, 0);
if (($addr = $l16 + 13696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t12;
__storeI64($l16 + 13696, 0);
if (($addr = $l16 + 13760) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l16 + 7071, $t13);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l25 = $t15;
$l7 = (($l25 === 0)) ? 1298688 : $t14;
$l26 = ($l0 + 8) & 0xFFFFFFFF;
$l27 = ((($l16 + 6801) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l28 = ((($l16 + 6488) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l29 = ($l16 + 9272) & 0xFFFFFFFF;
$l5 = ($l16 + 9744) & 0xFFFFFFFF;
$l30 = ((($l16 + 145) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l31 = ((($l16 + 34) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l6 = ($l16 + 9024) & 0xFFFFFFFF;
$l32 = ($l16 + 6936) & 0xFFFFFFFF;
$l33 = ($l16 + 4896) & 0xFFFFFFFF;
$l34 = ($l16 + 4872) & 0xFFFFFFFF;
$l35 = ($l16 + 4648) & 0xFFFFFFFF;
$l36 = ($l16 + 4776) & 0xFFFFFFFF;
$l37 = ($l16 + 4752) & 0xFFFFFFFF;
$l38 = ($l16 + 4728) & 0xFFFFFFFF;
$l39 = ($l16 + 4544) & 0xFFFFFFFF;
$l40 = ($l16 + 4800) & 0xFFFFFFFF;
if (($addr = $l16 + 13752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t16;
$l1 = 0;
$l42 = 0;
$l43 = 1;
$l44 = $l22;
$l45 = $l21;
$l46 = $l17;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = $l1 & 255;
if ($t17) { break 2; }
$t18 = ($l42 === 32);
if ($t18) { break 2; }
F631::run(($l16 + 6912) & 0xFFFFFFFF, (($l23 === 0)) ? 1298688 : $l4, $l23, ($l16 + 7128) & 0xFFFFFFFF);
if (($addr = $l16 + 6936) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l47 = $t19;
$l48 = 0;
__storeI64($l32, 0);
if (($addr = $l16 + 6944) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l49 = $t20;
__storeI64($l32 + 8, 0);
if (($addr = $l16 + 6952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t21;
__storeI64($l32 + 16, 0);
if (($addr = $l16 + 6912) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t22;
__storeI64($l16 + 6912, 0);
if (($addr = $l16 + 6920) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t23;
__storeI64($l16 + 6920, 0);
if (($addr = $l16 + 6928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t24;
__storeI64($l16 + 6928, 0);
$l45 = $l45 + $l46;
$l14 = 1;
$l42 = ($l42 + 1) & 0xFFFFFFFF;
$l1 = 0;
if (($addr = $l16 + 7104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l55 = 1;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t27;
$l8 = (($l56 === 0)) ? 1298688 : $t26;
if (($addr = $l16 + 7108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t28;
if (($addr = $l16 + 7120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t29;
if (($addr = $l16 + 7112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t30;
$l9 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l59 = $l48;
$l14 = ($l4 + (__mul32((($l59 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l23 === $l59);
if ($t31) { break 2; }
__copy($__bloodpdfEngineM, ($l16 + 6592) & 0xFFFFFFFF, $l14, 104);
do {
$t32 = ($l24 !== 0);
if ($t32) { break 1; }
F329::run(($l16 + 6592) & 0xFFFFFFFF);
} while (false);
$l48 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
__copy($__bloodpdfEngineM, ($l16 + 6696) & 0xFFFFFFFF, ($l16 + 6592) & 0xFFFFFFFF, 104);
if (($addr = $l16 + 8696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t33;
$t34 = $l9;
if ($t34) { break 4; }
if (($addr = $l16 + 6780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t35;
$t36 = !(($l13 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t36) { break 9; }
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t38 = __loadI328U((((($t37 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t39 = ($t38 !== 2);
if ($t39) { break 3; }
if (($addr = $l16 + 6799) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
F407::run(($l16 + 7128) & 0xFFFFFFFF, ($l16 + 6592) & 0xFFFFFFFF, ($t40 & 16) ? (0.0) : $l46, $l7, $l25, $l10, $l8, $l56);
$l59 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l16 + 7120, $l57);
__storeI32($l16 + 7104, $l54);
__storeI64($l16 + 7112, $l58);
__storeI32($l16 + 7108, $l3);
do {
$t41 = ($l50 === 0);
if ($t41) { break 1; }
F85::run($l47);
} while (false);
do {
$t42 = ($l53 === 0);
if ($t42) { break 1; }
F85::run($l51);
} while (false);
$t43 = __loadI64(0 + 1298456);
$l59 = $t43;
$l60 = $l59 & 4294967295;
__storeI64(0 + 1298456, ((($l60 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1)))) | ($l59 & -4294967296));
F153::run($l4, ($l4) ? ((($l24 === 0)) ? $l23 : 0) : $l23, $l24);
__storeI6432(0 + 1298456, $l59);
$t44 = $l55 & 1;
if ($t44) { break 15; }
__copy($__bloodpdfEngineM, ($l16 + 6488) & 0xFFFFFFFF, $l27, 104);
if (($addr = $l16 + 9744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 9752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t46;
F410::run(($l16 + 6456) & 0xFFFFFFFF, ($l16 + 6488) & 0xFFFFFFFF, $l29, (($l59 === 0)) ? 1298688 : $t45, $l59);
if (($addr = $l16 + 6520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t47;
__storeI64($l28, 0);
if (($addr = $l16 + 6528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t48;
__storeI64($l28 + 8, 0);
if (($addr = $l16 + 6536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t49;
__storeI64($l28 + 16, 0);
F1129::run(($l16 + 6176) & 0xFFFFFFFF, ($l16 + 7128) & 0xFFFFFFFF, ($l16 + 6488) & 0xFFFFFFFF, $l46, 0);
__copy($__bloodpdfEngineM, ($l16 + 5912) & 0xFFFFFFFF, ($l16 + 6176) & 0xFFFFFFFF, 264);
__fill($__bloodpdfEngineM, ($l16 + 6176) & 0xFFFFFFFF, 0, 264);
if (($addr = $l16 + 6448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $t50;
if (($addr = $l16 + 6440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t51;
$t52 = F74::run(($l16 + 7104) & 0xFFFFFFFF, 264, 696894971);
__copy($__bloodpdfEngineM, $t52, ($l16 + 5912) & 0xFFFFFFFF, 264);
if (($addr = $l16 + 10380) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t53 = \ord($__bloodpdfEngineM[$addr]);
$t54 = ($t53 !== 1);
if ($t54) { break 5; }
F473::run(0, 0, 0);
if (($addr = $l16 + 6456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t55;
break 6;
} while (false);
do {
$t56 = ($l58 === 0);
if ($t56) { break 1; }
__copy($__bloodpdfEngineM, ($l16 + 256) & 0xFFFFFFFF, ($l16 + 6592) & 0xFFFFFFFF, 104);
do {
do {
$t57 = ($l57 === 0);
if ($t57) { break 1; }
$l59 = $l58;
break 2;
} while (false);
__storeI64($l16 + 13784, 0);
__storeI64($l16 + 13776, $l58);
$l3 = 0;
__storeI32($l16 + 13772, 0);
__storeI32($l16 + 13768, $l54);
F741::run(($l16 + 13768) & 0xFFFFFFFF, $l58, $l58, 696894971);
if (($addr = $l16 + 13784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l57 = $t58;
if (($addr = $l16 + 13776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t59;
if (($addr = $l16 + 13768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t60;
} while (false);
F406::run(((($l54 + (__mul32((($l58 & 0xFFFFFFFF)), 264))) & 0xFFFFFFFF) + 4294967160) & 0xFFFFFFFF, ($l16 + 256) & 0xFFFFFFFF);
$l58 = $l59;
continue 3;
} while (false);
if (($addr = $l16 + 6728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 6736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 6744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t61, $t62, $t63);
$l58 = 0;
continue 2;
} while (false);
break;
}
__storeI64($l16 + 7120, $l57);
__storeI32($l16 + 7104, $l54);
__storeI64($l16 + 7112, $l58);
__storeI32($l16 + 7108, $l3);
if (($addr = $l16 + 6780) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t64;
$t65 = !(($l14 ^ \PHP_INT_MIN) < ($l60 ^ \PHP_INT_MIN));
if ($t65) { break 5; }
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t66 + ((($l14 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t67;
do {
if (($addr = $l14 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t68 = \ord($__bloodpdfEngineM[$addr]);
$l14 = $t68;
$l13 = (int)((($l14 & 6) === 2));
$t69 = $l13;
if ($t69) { break 1; }
if (($addr = $l16 + 6704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t70;
F634::run(($l16 + 7128) & 0xFFFFFFFF, $l61 - $l41, $l43, ($l16 + 7071) & 0xFFFFFFFF, $l19, $l18, $l20, ($l16 + 7096) & 0xFFFFFFFF, 0);
if (($addr = $l16 + 6720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $l61 + $t71;
} while (false);
do {
$t72 = F1130::run(($l16 + 6696) & 0xFFFFFFFF);
$t73 = (($t72 & 1) === 0);
if ($t73) { break 1; }
__copy($__bloodpdfEngineM, $l30, ($l16 + 6592) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, ($l16 + 6960) & 0xFFFFFFFF, ($l16 + 145) & 0xFFFFFFFF, 111);
$l1 = 1;
$l14 = 0;
continue 10;
} while (false);
do {
$t74 = F1131::run(($l16 + 6696) & 0xFFFFFFFF, 0);
$t75 = (($t74 & 1) === 0);
if ($t75) { break 1; }
__copy($__bloodpdfEngineM, $l31, ($l16 + 6592) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, ($l16 + 6801) & 0xFFFFFFFF, ($l16 + 34) & 0xFFFFFFFF, 111);
$l14 = 0;
$l1 = 0;
$l55 = 0;
continue 2;
} while (false);
break;
}
do {
if (($addr = $l16 + 7096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t77 = ($t76 == (0.0));
if ($t77) { break 1; }
$t78 = $l13;
if ($t78) { break 1; }
if (($addr = $l16 + 6704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t80 = F635::run(($l16 + 6592) & 0xFFFFFFFF, $l6, $t79);
$l61 = $t80;
$t81 = (((int)(($l61 > (0.0)))) === 0);
if ($t81) { break 1; }
F636::run(($l16 + 7128) & 0xFFFFFFFF, ($l16 + 7104) & 0xFFFFFFFF, ($l16 + 7096) & 0xFFFFFFFF, $l61);
if (($addr = $l16 + 7104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t82;
} while (false);
do {
if (($addr = $l16 + 6720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l61 = $t83;
if (($addr = $l16 + 6788) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t86;
$l13 = (($l59 === 0)) ? 1298688 : $t85;
$t87 = F637::run(($l16 + 7128) & 0xFFFFFFFF, $l61, $t84, $l14, $l45, $l44, ($l16 + 7072) & 0xFFFFFFFF, $l7, $l25, $l10, $l13, $l59);
$t88 = (($t87 & 1) === 0);
if ($t88) { break 1; }
if (($addr = $l16 + 6728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t89 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 6736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t90 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 6744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t89, $t90, $t91);
break 8;
} while (false);
do {
$t92 = (($l9 & 255) !== 2);
if ($t92) { break 1; }
$t93 = !(($l48 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t93) { break 1; }
if (($addr = $l16 + 10382) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t94 = \ord($__bloodpdfEngineM[$addr]);
$t95 = $t94 & 1;
if ($t95) { break 1; }
$t96 = !(($l48 ^ \PHP_INT_MIN) < ($l52 ^ \PHP_INT_MIN));
if ($t96) { break 6; }
$t97 = !(($l48 ^ \PHP_INT_MIN) < ($l49 ^ \PHP_INT_MIN));
if ($t97) { break 7; }
do {
do {
$l14 = ((($l48 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t98 = __loadF64((($l51 + $l14) & 0xFFFFFFFF));
if (($addr = $l16 + 6704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l62 = $t98 - ($t99 + $l61);
$t100 = (((int)(($l62 >= (0.0)))) === 0);
if ($t100) { break 1; }
$t101 = ($l62 != (0.0));
if ($t101) { break 2; }
} while (false);
$l62 = 0.0;
} while (false);
$t102 = __loadF64((($l47 + $l14) & 0xFFFFFFFF));
$l61 = ($l62 + $l61) + $t102;
$t103 = F414::run(($l16 + 7128) & 0xFFFFFFFF);
$t104 = (((int)(($l61 > ($t103 + (0.02))))) === 0);
if ($t104) { break 1; }
$t105 = F403::run(($l16 + 7128) & 0xFFFFFFFF);
$t106 = (((int)(($l61 <= ($t105 + (0.02))))) === 0);
if ($t106) { break 1; }
F417::run(($l16 + 7128) & 0xFFFFFFFF);
} while (false);
if (($addr = $l16 + 6799) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t107 = \ord($__bloodpdfEngineM[$addr]);
F407::run(($l16 + 7128) & 0xFFFFFFFF, ($l16 + 6592) & 0xFFFFFFFF, ($t107 & 16) ? (0.0) : $l46, $l7, $l25, $l10, $l13, $l59);
$t108 = __loadI6432U($l16 + 10336);
F420::run(($l16 + 7128) & 0xFFFFFFFF, $l7, $l25, $l10, $l13, $l59, $t108);
break 7;
} while (false);
if (($addr = $l16 + 6488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t109 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t109;
F473::run(0, 0, 0);
$l46 = $l45 + ($l46 + $l41);
$l45 = 0.0;
} while (false);
$l43 = 0;
if (($addr = $l16 + 6464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t110 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t110;
continue 7;
} while (false);
F48::run(348447485, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 335);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 1;
$l1 = 0;
continue 1;
}
break;
}
} while (false);
F153::run($l4, $l23, $l24);
} while (false);
do {
do {
do {
do {
$t111 = (($l1 & 255) === 0);
if ($t111) { break 1; }
__copy($__bloodpdfEngineM, ($l16 + 5808) & 0xFFFFFFFF, ($l16 + 6967) & 0xFFFFFFFF, 104);
if (($addr = $l16 + 8696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5892) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t113;
$l48 = $l4;
$t114 = !(($l48 ^ \PHP_INT_MIN) < ($t112 ^ \PHP_INT_MIN));
if ($t114) { break 2; }
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = (($l4 * 3128) & 0xFFFFFFFF);
$t116 = __loadI328U((((($t115 + $l14) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
F568::run(($l16 + 7128) & 0xFFFFFFFF, $t116);
do {
if (($addr = $l16 + 8696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t117 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t118 = !(($l48 ^ \PHP_INT_MIN) < ($t117 ^ \PHP_INT_MIN));
if ($t118) { break 1; }
$l1 = ($l16 + 8432) & 0xFFFFFFFF;
if (($addr = $l16 + 5840) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t119;
__storeI64($l16 + 5840, 0);
if (($addr = $l16 + 5848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t120;
__storeI64($l16 + 5848, 0);
if (($addr = $l16 + 5856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t121;
__storeI64($l16 + 5856, 0);
__storeI64($l16 + 5784, 0);
__storeI64($l16 + 5792, 0);
__storeI64($l16 + 5800, 0);
__storeI64($l16 + 5760, 0);
__storeI64($l16 + 5768, 0);
__storeI64($l16 + 5776, 0);
__storeI64($l16 + 5736, 0);
__storeI64($l16 + 5744, 0);
__storeI64($l16 + 5752, 0);
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t122 + $l14) & 0xFFFFFFFF;
if (($addr = $l14 + 2912) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t123 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t123;
if (($addr = $l14 + 3079) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t124 = \ord($__bloodpdfEngineM[$addr]);
$l55 = $t124;
__storeI64($l16 + 5728, 0);
__storeI64($l16 + 5720, 0);
__storeI64($l16 + 5712, 0);
__storeI64($l16 + 5704, 0);
__storeI64($l16 + 5696, 0);
__storeI64($l16 + 5688, 0);
$l45 = 0.0;
$l9 = 0;
$l59 = 0;
$l47 = 0;
$l3 = 0;
$l57 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l8 + (__mul32((($l59 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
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
$t125 = ($l60 === $l59);
if ($t125) { break 1; }
__copy($__bloodpdfEngineM, ($l16 + 5584) & 0xFFFFFFFF, $l14, 104);
do {
$t126 = ($l23 !== 0);
if ($t126) { break 1; }
F329::run(($l16 + 5584) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
if (($addr = $l16 + 5686) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t127 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t127;
$t128 = ($l13 + 4294967289) & 0xFFFFFFFF;
if ($t128 === 0) { break 1; } elseif ($t128 === 1) { break 3; } elseif ($t128 === 2) { break 2; } else { break 3; }
} while (false);
F406::run(($l16 + 5760) & 0xFFFFFFFF, ($l16 + 5584) & 0xFFFFFFFF);
break 10;
} while (false);
F406::run(($l16 + 5712) & 0xFFFFFFFF, ($l16 + 5584) & 0xFFFFFFFF);
break 9;
} while (false);
do {
do {
do {
do {
do {
$t129 = ($l13 !== 8);
if ($t129) { break 1; }
if (($addr = $l16 + 5687) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t130 = \ord($__bloodpdfEngineM[$addr]);
$t131 = (($t130 & 255) === 1);
if ($t131) { break 2; }
} while (false);
$t132 = ($l13 + 4294967288) & 0xFFFFFFFF;
if ($t132 === 0) { break 3; } elseif ($t132 === 1) { break 2; } elseif ($t132 === 2) { break 3; } else { break 2; }
} while (false);
if (($addr = $l16 + 8696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5668) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t134;
$t135 = !(($l14 ^ \PHP_INT_MIN) < ($t133 ^ \PHP_INT_MIN));
if ($t135) { break 5; }
$l59 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = (($l14 * 3128) & 0xFFFFFFFF);
$t137 = __loadI328U((((($t136 + $l14) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l3 = $t137;
$t138 = __loadI6432U($l16 + 5680);
$l57 = $t138;
if (($addr = $l16 + 5584) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t139 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t139;
if (($addr = $l16 + 5616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t142 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t140, $t141, $t142);
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t144 = __loadI328U((((($t143 + $l14) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$l47 = $t144;
$l9 = 1;
continue 13;
} while (false);
if (($addr = $l16 + 8696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5668) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t146;
$t147 = (($l13 ^ \PHP_INT_MIN) < ($t145 ^ \PHP_INT_MIN));
if ($t147) { break 2; }
F48::run(348447485, 599);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t148 = $l9 & 1;
if ($t148) { break 1; }
F406::run(($l16 + 5736) & 0xFFFFFFFF, ($l16 + 5584) & 0xFFFFFFFF);
break 10;
} while (false);
if (($addr = $l16 + 5616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5632) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t151 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F473::run($t149, $t150, $t151);
break 9;
} while (false);
do {
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t153 = __loadI328U((((($t152 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3094) & 0xFFFFFFFF));
$t154 = ($t153 === 0);
if ($t154) { break 1; }
F406::run(($l16 + 5688) & 0xFFFFFFFF, ($l16 + 5584) & 0xFFFFFFFF);
break 9;
} while (false);
F406::run(($l16 + 5784) & 0xFFFFFFFF, ($l16 + 5584) & 0xFFFFFFFF);
break 8;
} while (false);
$t155 = __loadI64(0 + 1298456);
$l59 = $t155;
$l24 = $l59 & 4294967295;
__storeI64(0 + 1298456, ((($l24 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1)))) | ($l59 & -4294967296));
F153::run($l8, ($l8) ? ((($l23 === 0)) ? $l60 : 0) : $l60, $l23);
__storeI6432(0 + 1298456, $l59);
do {
$t156 = $l9 & 1;
if ($t156) { break 1; }
if (($addr = $l16 + 5688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t159 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t157, $t158, $t159);
if (($addr = $l16 + 5712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t162 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t160, $t161, $t162);
if (($addr = $l16 + 5736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t165 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t163, $t164, $t165);
if (($addr = $l16 + 5760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t167 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t166, $t167, $t168);
if (($addr = $l16 + 5784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t169 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5800) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t169, $t170, $t171);
F473::run(0, 0, 0);
do {
if (($addr = $l16 + 7088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 === 0);
if ($t173) { break 1; }
$t174 = __loadI6432U($l16 + 7072);
F85::run($t174);
} while (false);
if (($addr = $l16 + 7104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 7112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 7120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1132::run($t175, $t176, $t177);
F436::run(($l16 + 7128) & 0xFFFFFFFF);
do {
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t178 = \ord($__bloodpdfEngineM[$addr]);
$t179 = ($t178 !== 1);
if ($t179) { break 1; }
F446::run($l15);
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t180, $t181, $t182);
break 14;
} while (false);
do {
do {
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t184 = (((int)(($t183 === 0))) === 0);
if ($t184) { break 1; }
$l63 = 0.0;
break 2;
} while (false);
$l41 = 0.0;
do {
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t185;
if (($addr = $l14 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t187 = !(($l57 ^ \PHP_INT_MIN) < ($t186 ^ \PHP_INT_MIN));
if ($t187) { break 1; }
if (($addr = $l14 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t189 = __loadF64((((($t188 + (__mul32((($l57 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 552) & 0xFFFFFFFF));
$l41 = $t189;
} while (false);
$l63 = $l45 - $l41;
} while (false);
do {
$t190 = F416::run($l3);
$t191 = (($t190 & 1) === 0);
if ($t191) { break 1; }
F568::run(($l16 + 7128) & 0xFFFFFFFF, $l3);
} while (false);
if (($addr = $l16 + 5784) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t192 + 88) & 0xFFFFFFFF;
if (($addr = $l16 + 9408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t193;
$l8 = ($l23 & 0xFFFFFFFF);
$l44 = 0.0;
if (($addr = $l16 + 9400) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t194;
if (($addr = $l16 + 5792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t195;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t196 = ($l59 === 0);
if ($t196) { break 2; }
if (($addr = $l14) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t197;
$t198 = ($l13 >= $l8);
if ($t198) { break 4; }
$l13 = ($l9 + ((($l13 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t201 = __loadF64((($l14 + 4294967232) & 0xFFFFFFFF));
$l44 = $t199 + (($l44 + $t200) + $t201);
$l59 = (\is_int($v64 = $l59 + -1) ? $v64 : __add64($l59, -1));
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l16 + 5760) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l42 = $t202;
$l14 = ($l42 + 24) & 0xFFFFFFFF;
$l41 = 0.0;
if (($addr = $l16 + 5768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = $t203;
$l59 = $l24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t204 = ($l59 === 0);
if ($t204) { break 2; }
$l59 = (\is_int($v64 = $l59 + -1) ? $v64 : __add64($l59, -1));
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t205 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $l41 + $t205;
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l16 + 5712) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t206 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t206;
$l14 = ($l13 + 24) & 0xFFFFFFFF;
$l19 = 0.0;
if (($addr = $l16 + 5720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t207 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t207;
$l59 = $l60;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t208 = ($l59 === 0);
if ($t208) { break 2; }
$l59 = (\is_int($v64 = $l59 + -1) ? $v64 : __add64($l59, -1));
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t209 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $l19 + $t209;
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l16 + 5896) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t210 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t210;
$t211 = !(($l14 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t211) { break 3; }
if (($addr = $l16 + 8696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t213 = !(($l48 ^ \PHP_INT_MIN) < ($t212 ^ \PHP_INT_MIN));
if ($t213) { break 4; }
$l14 = ($l9 + ((($l14 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l14 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t215 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l45 = $t215;
$l64 = $t214 + $l45;
if (($addr = $l14 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t216 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l65 = $t216;
if (($addr = $l14 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t217 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l66 = $t217;
do {
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t218 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t219 = __loadI328U((((($t218 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t220 = ($t219 !== 1);
if ($t220) { break 1; }
if (($addr = $l16 + 10288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l16 + 10288, $l64 + $t221);
} while (false);
$l43 = 0;
$l3 = 0;
$l62 = 0.0;
do {
$l32 = (int)(($l24 === 0));
$t222 = $l32;
if ($t222) { break 1; }
$l3 = 0;
$l62 = 0.0;
$t223 = (((int)(($l41 > (0.0)))) === 0);
if ($t223) { break 1; }
$l3 = 0;
$l62 = 0.0;
$t224 = F403::run(($l16 + 7128) & 0xFFFFFFFF);
$t225 = (((int)(($l41 <= (($t224 * (0.25)) + (0.01))))) === 0);
if ($t225) { break 1; }
$t226 = F817::run($l42, $l24, $l1);
$l3 = $t226;
$l62 = ($l3 & 1) ? $l41 : (0.0);
} while (false);
$l14 = $l55 & 255;
$t227 = ($l60 === 0);
if ($t227) { break 5; }
$l61 = 0.0;
$t228 = (((int)(($l19 > (0.0)))) === 0);
if ($t228) { break 5; }
$t229 = F403::run(($l16 + 7128) & 0xFFFFFFFF);
$t230 = (((int)(($l19 <= (($t229 * (0.25)) + (0.01))))) === 0);
if ($t230) { break 6; }
$t231 = F817::run($l13, $l60, $l1);
$t232 = (($t231 & 1) === 0);
if ($t232) { break 6; }
$t233 = F403::run(($l16 + 7128) & 0xFFFFFFFF);
$t234 = (((int)((($l19 + $l62) <= (($t233 * (0.5)) + (0.01))))) === 0);
if ($t234) { break 6; }
$l61 = $l19 + (($l55 & 255) ? $l45 : (0.0));
$l43 = 1;
break 6;
} while (false);
F48::run(348447485, 558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 650);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 715);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 740);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l61 = 0.0;
} while (false);
$l45 = ($l14) ? (0.0) : $l18;
$l18 = $l66 + $l65;
if (($addr = $l16 + 9176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 5576, $t235);
if (($addr = $l16 + 9152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t236 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 5568, $t236);
if (($addr = $l16 + 9128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t237 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 5560, $t237);
if (($addr = $l16 + 9104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t238 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 5552, $t238);
if (($addr = $l16 + 9256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t239 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 5544, $t239);
if (($addr = $l16 + 9248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t240 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 5536, $t240);
if (($addr = $l16 + 9240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 5528, $t241);
if (($addr = $l16 + 9752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l50 = $t242;
F633::run(($l16 + 7128) & 0xFFFFFFFF, $l12);
$l66 = 0.0;
do {
do {
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t244 = (((int)(($t243 === 0))) === 0);
if ($t244) { break 1; }
$l8 = 1;
break 2;
} while (false);
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t245 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t246 = F1133::run($t245, $l57, 0);
$l8 = (int)(($t246 === 1));
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t247 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t248 = ($t247 === 0);
if ($t248) { break 1; }
$l66 = 0.0;
do {
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t249 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t249;
if (($addr = $l14 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t251 = !(($l57 ^ \PHP_INT_MIN) < ($t250 ^ \PHP_INT_MIN));
if ($t251) { break 1; }
if (($addr = $l14 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 10380) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t253 = \ord($__bloodpdfEngineM[$addr]);
$t254 = __loadF64((((($t252 + (__mul32((($l57 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + (($t253 & 1) ? 512 : 504)) & 0xFFFFFFFF));
$l66 = $t254;
} while (false);
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t255 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t255;
if (($addr = $l14 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t256 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t257 = !(($l57 ^ \PHP_INT_MIN) < ($t256 ^ \PHP_INT_MIN));
if ($t257) { break 1; }
if (($addr = $l14 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t258 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t259 = __loadI328U((((($t258 + (__mul32((($l57 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 575) & 0xFFFFFFFF));
$t260 = ($t259 !== 1);
if ($t260) { break 1; }
if (($addr = $l16 + 10382) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t261 = \ord($__bloodpdfEngineM[$addr]);
$t262 = $t261 & 1;
if ($t262) { break 1; }
F417::run(($l16 + 7128) & 0xFFFFFFFF);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t263 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t264 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t264;
$t265 = __loadI6432U($l16 + 10336);
F420::run(($l16 + 7128) & 0xFFFFFFFF, $l7, $l25, $l10, (($l59 === 0)) ? 1298688 : $t263, $l59, $t265);
} while (false);
$l60 = 0;
__storeI64($l16 + 5520, 0);
__storeI64($l16 + 5512, 0);
__storeI64($l16 + 5504, 0);
__storeI328($l16 + 5487, 0);
$l67 = $l41 + ($l44 + $l18);
$l41 = $l67 + ($l45 * (__u64tof(((\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1))))));
__storeF64($l16 + 5496, $l41);
__storeF64($l16 + 5488, $l41);
if (($addr = $l16 + 5736) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t266;
if (($addr = $l16 + 5744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t267 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t267;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t268 = ($l60 !== $l58);
if ($t268) { break 1; }
if (($addr = $l16 + 7096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t269 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t269;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
if (($addr = $l16 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t270 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t270;
do {
do {
if (($addr = $l16 + 5487) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t271 = \ord($__bloodpdfEngineM[$addr]);
$l13 = $t271;
$t272 = $l13;
if ($t272) { break 1; }
$t273 = ($l41 != (0.0));
if ($t273) { break 2; }
} while (false);
$l14 = (int)(($l59 === 0));
$l59 = 0;
$t274 = (($l8 & $l14) !== 1);
if ($t274) { break 5; }
} while (false);
F1134::run(($l16 + 5456) & 0xFFFFFFFF, ($l16 + 7128) & 0xFFFFFFFF, $l57, $l59, -1.0, $l45, $l61, 1, $l10, $l11);
if (($addr = $l16 + 5456) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t275;
do {
if (($addr = $l16 + 5464) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t276 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l60 = $t276;
$t277 = ($l60 !== 0);
if ($t277) { break 1; }
if (($addr = $l16 + 5472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($l9, 0, $t278);
break 5;
} while (false);
if (($addr = $l16 + 5472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t279 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t279;
$l59 = $l60;
$l14 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t280 = ($l59 === 0);
if ($t280) { break 2; }
__copy($__bloodpdfEngineM, ($l16 + 5352) & 0xFFFFFFFF, $l14, 104);
do {
$t281 = $l13;
if ($t281) { break 1; }
F1135::run(($l16 + 5352) & 0xFFFFFFFF, $l6, $l45, ($l16 + 5496) & 0xFFFFFFFF, ($l16 + 5488) & 0xFFFFFFFF, ($l16 + 5487) & 0xFFFFFFFF);
} while (false);
$l59 = (\is_int($v64 = $l59 + -1) ? $v64 : __add64($l59, -1));
$l14 = ($l14 + 104) & 0xFFFFFFFF;
F406::run(($l16 + 5504) & 0xFFFFFFFF, ($l16 + 5352) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t282 = __loadI64(0 + 1298456);
$l59 = $t282;
$l48 = $l59 & 4294967295;
__storeI64(0 + 1298456, ((($l48 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l48 + 1) ? $v64 : __add64($l48, 1)))) | ($l59 & -4294967296));
F153::run($l9, ($l9) ? ((($l23 === 0)) ? $l60 : 0) : $l60, $l23);
__storeI6432(0 + 1298456, $l59);
continue 1;
}
} while (false);
do {
$l13 = ($l4 + (__mul32((($l60 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l13 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t283 = \ord($__bloodpdfEngineM[$addr]);
$t284 = ($t283 !== 10);
if ($t284) { break 1; }
if (($addr = $l16 + 5487) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t285 = \ord($__bloodpdfEngineM[$addr]);
$t286 = $t285 & 1;
if ($t286) { break 1; }
F1135::run($l13, $l6, $l45, ($l16 + 5496) & 0xFFFFFFFF, ($l16 + 5488) & 0xFFFFFFFF, ($l16 + 5487) & 0xFFFFFFFF);
} while (false);
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
if (($addr = $l13 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t287 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t287;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t288 = ($l59 === 0);
if ($t288) { continue 2; }
do {
if (($addr = $l13 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t289 = \ord($__bloodpdfEngineM[$addr]);
$t290 = ($t289 === 10);
if ($t290) { break 1; }
if (($addr = $l16 + 5487) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t291 = \ord($__bloodpdfEngineM[$addr]);
$t292 = $t291 & 1;
if ($t292) { break 1; }
if (($addr = $l13 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t293 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1135::run(($t293 + $l14) & 0xFFFFFFFF, $l6, $l45, ($l16 + 5496) & 0xFFFFFFFF, ($l16 + 5488) & 0xFFFFFFFF, ($l16 + 5487) & 0xFFFFFFFF);
} while (false);
$l59 = (\is_int($v64 = $l59 + -1) ? $v64 : __add64($l59, -1));
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l44 = 0.0;
if (($addr = $l16 + 10380) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t294 = \ord($__bloodpdfEngineM[$addr]);
$l68 = ($t294) ? ((($l61 == (0.0))) ? (0.0) : $l45) : $l45;
do {
$t295 = ($l13 === 0);
if ($t295) { break 1; }
$t296 = ($l41 == (0.0));
if ($t296) { break 1; }
if (($addr = $l16 + 5488) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F636::run(($l16 + 7128) & 0xFFFFFFFF, ($l16 + 7104) & 0xFFFFFFFF, ($l16 + 7096) & 0xFFFFFFFF, $l61 + ($l68 + $t297));
} while (false);
do {
if (($addr = $l16 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t298 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t299 = (($l8 & ((int)(($t298 !== 0)))) !== 1);
if ($t299) { break 1; }
if (($addr = $l16 + 5504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t300 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $t300 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l44 = $l68 + $t301;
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
if (($addr = $l16 + 10382) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t302 = \ord($__bloodpdfEngineM[$addr]);
$t303 = $t302;
if ($t303) { break 1; }
$l41 = $l67 + $l44;
$t304 = F414::run(($l16 + 7128) & 0xFFFFFFFF);
$t305 = (((int)(($l41 > ($t304 + (0.02))))) === 0);
if ($t305) { break 1; }
$t306 = F403::run(($l16 + 7128) & 0xFFFFFFFF);
$t307 = (((int)(($l41 <= ($t306 + (0.02))))) === 0);
if ($t307) { break 1; }
F417::run(($l16 + 7128) & 0xFFFFFFFF);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t308 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t309;
$t310 = __loadI6432U($l16 + 10336);
F420::run(($l16 + 7128) & 0xFFFFFFFF, $l7, $l25, $l10, (($l59 === 0)) ? 1298688 : $t308, $l59, $t310);
do {
do {
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t311 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t312 = (((int)(($t311 === 0))) === 0);
if ($t312) { break 1; }
$l14 = 0;
break 2;
} while (false);
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t313 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t314 = F1136::run($t313, $l57, 0);
$l14 = $t314;
} while (false);
$t315 = (($l14 & 1) === 0);
if ($t315) { break 1; }
if (($addr = $l16 + 10387) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t316 = \ord($__bloodpdfEngineM[$addr]);
$t317 = (($t316 & 1) === 0);
if ($t317) { break 1; }
if (($addr = $l16 + 10360) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t318 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t319 = $t318;
if ($t319) { break 1; }
if (($addr = $l16 + 10320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t320 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t321 = __loadI6432U($l16 + 10336);
$t322 = ($t320 !== $t321);
if ($t322) { break 1; }
if (($addr = $l16 + 5504) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t323 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t324 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t325 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t323, $t324, $t325);
__storeI64($l16 + 5520, 0);
__storeI64($l16 + 5512, 0);
__storeI64($l16 + 5504, 0);
do {
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t326 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t326;
$t327 = ($l59 === 0);
if ($t327) { break 1; }
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t328 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t328;
do {
if (($addr = $l16 + 10000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t329 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t330 = ($t329 !== 0);
if ($t330) { break 1; }
__storeI64($l16 + 13784, 0);
__storeI64($l16 + 13776, $l59);
__storeI32($l16 + 13772, 0);
__storeI32($l16 + 13768, $l14);
F749::run(($l16 + 13768) & 0xFFFFFFFF, $l59, $l59, 696894971);
__storeI32($l16 + 9988, 0);
if (($addr = $l16 + 13784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t331 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 10000, $t331);
if (($addr = $l16 + 13776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 9992, $t332);
if (($addr = $l16 + 13768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t333;
__storeI32($l16 + 9984, $l14);
} while (false);
F472::run(($l14 + 2624) & 0xFFFFFFFF, 0);
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t334;
$t335 = ($l59 === 0);
if ($t335) { break 3; }
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t336;
do {
if (($addr = $l16 + 10000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t338 = ($t337 !== 0);
if ($t338) { break 1; }
__storeI64($l16 + 13784, 0);
__storeI64($l16 + 13776, $l59);
__storeI32($l16 + 13772, 0);
__storeI32($l16 + 13768, $l14);
F749::run(($l16 + 13768) & 0xFFFFFFFF, $l59, $l59, 696894971);
__storeI32($l16 + 9988, 0);
if (($addr = $l16 + 13784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t339 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 10000, $t339);
if (($addr = $l16 + 13776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t340 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 9992, $t340);
if (($addr = $l16 + 13768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t341;
__storeI32($l16 + 9984, $l14);
} while (false);
F472::run(($l14 + 2648) & 0xFFFFFFFF, 0);
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t342 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t342;
$t343 = ($l59 === 0);
if ($t343) { break 4; }
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t344 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t344;
do {
if (($addr = $l16 + 10000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t345 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t346 = ($t345 !== 0);
if ($t346) { break 1; }
__storeI64($l16 + 13784, 0);
__storeI64($l16 + 13776, $l59);
__storeI32($l16 + 13772, 0);
__storeI32($l16 + 13768, $l14);
F749::run(($l16 + 13768) & 0xFFFFFFFF, $l59, $l59, 696894971);
__storeI32($l16 + 9988, 0);
if (($addr = $l16 + 13784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t347 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 10000, $t347);
if (($addr = $l16 + 13776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t348 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 9992, $t348);
if (($addr = $l16 + 13768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t349 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t349;
__storeI32($l16 + 9984, $l14);
} while (false);
F467::run(($l14 + 2672) & 0xFFFFFFFF, 0);
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t350 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t350;
$t351 = ($l59 === 0);
if ($t351) { break 5; }
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t352;
do {
if (($addr = $l16 + 10000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t354 = ($t353 !== 0);
if ($t354) { break 1; }
__storeI64($l16 + 13784, 0);
__storeI64($l16 + 13776, $l59);
__storeI32($l16 + 13772, 0);
__storeI32($l16 + 13768, $l14);
F749::run(($l16 + 13768) & 0xFFFFFFFF, $l59, $l59, 696894971);
__storeI32($l16 + 9988, 0);
if (($addr = $l16 + 13784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 10000, $t355);
if (($addr = $l16 + 13776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 9992, $t356);
if (($addr = $l16 + 13768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = $t357;
__storeI32($l16 + 9984, $l14);
} while (false);
F1137::run(($l14 + 2696) & 0xFFFFFFFF, 0);
} while (false);
F457::run($l6, ($l16 + 5528) & 0xFFFFFFFF);
F458::run($l5, $l50);
} while (false);
if (($addr = $l16 + 10336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t358 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t359 = F408::run(($l16 + 7128) & 0xFFFFFFFF);
if (($addr = $l16 + 10272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t360 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F409::run(($l16 + 7128) & 0xFFFFFFFF, ($l16 + 5808) & 0xFFFFFFFF, $t358, $t359 + $t360);
F819::run(($l16 + 7128) & 0xFFFFFFFF, ($l16 + 5784) & 0xFFFFFFFF, $l46, 0);
if (($addr = $l16 + 9744) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 9752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t362 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t362;
$t363 = F405::run(($l16 + 5808) & 0xFFFFFFFF, $l1, $l29, (($l59 === 0)) ? 1298688 : $t361, $l59);
$l29 = $t363;
if (($addr = $l16 + 9776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 10336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l51 = $t365;
$t366 = !(($l51 ^ \PHP_INT_MIN) < ($t364 ^ \PHP_INT_MIN));
if ($t366) { break 4; }
if (($addr = $l16 + 10382) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t367 = \ord($__bloodpdfEngineM[$addr]);
$l27 = $t367;
if (($addr = $l16 + 9768) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t368 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t369 = __loadI64((((($t368 + ((($l51 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$l53 = $t369;
if (($addr = $l16 + 10272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l68 = $t370;
__storeF64($l16 + 10272, $l45 + ($l18 + $l68));
$l7 = ($l32) ? 1298688 : $l42;
F820::run(($l16 + 7128) & 0xFFFFFFFF, $l7, $l24, $l46, $l45, 1, 0);
$t371 = ($l58 === 0);
if ($t371) { break 5; }
$l28 = ((($l16 + 256) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l1 = ((($l16 + 256) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
if (($addr = $l16 + 5752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l52 = $t372;
$l9 = $l3 & 1;
$l56 = 0;
$l44 = 0.0;
$l60 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t373 = ($l56 === $l58);
if ($t373) { break 2; }
if (($addr = $l16 + 8696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t374 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = ($l4 + (__mul32((($l56 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l14 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t375;
$t376 = !(($l13 ^ \PHP_INT_MIN) < ($t374 ^ \PHP_INT_MIN));
if ($t376) { break 8; }
if (($addr = $l14 + 103) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t377 = \ord($__bloodpdfEngineM[$addr]);
$l32 = $t377;
if (($addr = $l14 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t378 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t378;
if (($addr = $l14 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t379;
if (($addr = $l14 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t380;
if (($addr = $l14 + 36) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l54 = $t381;
if (($addr = $l14 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t382;
__storeI32($l16 + 5344, 4294967295);
__storeI32($l16 + 5340, 4294967295);
if (($addr = $l16 + 8688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t383 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t384 = __loadI32((((($t383 + ((($l13 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3024) & 0xFFFFFFFF));
__storeI32($l16 + 5348, $t384);
do {
do {
$t385 = (($l3 & 255) !== 8);
if ($t385) { break 1; }
F473::run(0, 0, 0);
break 2;
} while (false);
__storeI64($l16 + 5328, 0);
__storeI64($l16 + 5320, 0);
__storeI64($l16 + 5312, 0);
$l42 = ($l14 + 56) & 0xFFFFFFFF;
if (($addr = $l42) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1, $t386);
if (($addr = $l42 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t387 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 8, $t387);
if (($addr = $l42 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l1 + 16, $t388);
if (($addr = $l42 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t389 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l1 + 24, $t389);
__storeI64($l16 + 304, $l23);
__storeI64($l16 + 296, $l48);
__storeI32($l16 + 292, $l54);
__storeI32($l16 + 288, $l8);
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 280, $t390);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t391 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 272, $t391);
if (($addr = $l14 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 264, $t392);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t393 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 256, $t393);
$l14 = ($l14 + 88) & 0xFFFFFFFF;
if (($addr = $l14 + 6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t394 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28 + 6, $t394);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l28, $t395);
__storeI32($l16 + 340, $l13);
__storeI328($l16 + 358, $l3);
__storeI328($l16 + 359, $l32);
F406::run(($l16 + 5312) & 0xFFFFFFFF, ($l16 + 256) & 0xFFFFFFFF);
if (($addr = $l16 + 5328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t396 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t396;
if (($addr = $l16 + 5320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t397 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l48 = $t397;
if (($addr = $l16 + 5312) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t398;
} while (false);
$l56 = (\is_int($v64 = $l56 + 1) ? $v64 : __add64($l56, 1));
$l59 = $l48;
$l14 = $l8;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t399 = ($l59 === 0);
if ($t399) { break 2; }
__copy($__bloodpdfEngineM, ($l16 + 5104) & 0xFFFFFFFF, $l14, 104);
do {
$t400 = ($l23 !== 0);
if ($t400) { break 1; }
F329::run(($l16 + 5104) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l16 + 5208) & 0xFFFFFFFF, ($l16 + 5104) & 0xFFFFFFFF, 104);
F1138::run(($l16 + 7128) & 0xFFFFFFFF, ($l16 + 5208) & 0xFFFFFFFF, ($l16 + 5348) & 0xFFFFFFFF, ($l16 + 5344) & 0xFFFFFFFF, ($l16 + 5340) & 0xFFFFFFFF);
do {
if (($addr = $l16 + 5232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l41 = $t401;
$t402 = (((int)(($l41 > (0.0)))) === 0);
if ($t402) { break 1; }
$t403 = F414::run(($l16 + 7128) & 0xFFFFFFFF);
$t404 = (((int)((($l61 + $l41) > ($t403 + (0.02))))) === 0);
if ($t404) { break 1; }
if (($addr = $l16 + 10382) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t405 = \ord($__bloodpdfEngineM[$addr]);
$t406 = $t405 & 1;
if ($t406) { break 1; }
F417::run(($l16 + 7128) & 0xFFFFFFFF);
if (($addr = $l16 + 10272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l16 + 10272, $l45 + ($l18 + $t407));
$l60 = 0;
$t408 = ($l9 === 0);
if ($t408) { break 1; }
F820::run(($l16 + 7128) & 0xFFFFFFFF, $l7, $l24, $l46, $l45, 0, 0);
} while (false);
if (($addr = $l16 + 10336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t409 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t409;
$t410 = F555::run(($l16 + 7128) & 0xFFFFFFFF);
$t411 = F408::run(($l16 + 7128) & 0xFFFFFFFF);
if (($addr = $l16 + 10272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t412 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 5216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run(($l16 + 5208) & 0xFFFFFFFF, $l46 + $t410, ($t411 + $t412) - $t413, $l6, $l5);
F557::run(($l16 + 7128) & 0xFFFFFFFF, ($l16 + 5208) & 0xFFFFFFFF, $l13);
F558::run(($l16 + 7128) & 0xFFFFFFFF, $l13, ($l16 + 5208) & 0xFFFFFFFF);
__storeI328($l16 + 10382, 0);
if (($addr = $l16 + 10272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t414 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l16 + 10272, $l45 + ($l41 + $t414));
$l60 = (\is_int($v64 = $l60 + 1) ? $v64 : __add64($l60, 1));
$t415 = ($l60 === 0);
if ($t415) { break 11; }
$l59 = (\is_int($v64 = $l59 + -1) ? $v64 : __add64($l59, -1));
$l14 = ($l14 + 104) & 0xFFFFFFFF;
$l44 = $l45 + ($l44 + $l41);
continue 1;
}
} while (false);
$t416 = __loadI64(0 + 1298456);
$l59 = $t416;
$l25 = $l59 & 4294967295;
__storeI64(0 + 1298456, ((($l25 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l25 + 1) ? $v64 : __add64($l25, 1)))) | ($l59 & -4294967296));
F153::run($l8, ($l8) ? ((($l23 === 0)) ? $l48 : 0) : $l48, $l23);
__storeI6432(0 + 1298456, $l59);
continue 1;
}
} while (false);
$t417 = __loadI64(0 + 1298456);
$l59 = $t417;
$l23 = $l59 & 4294967295;
__storeI64(0 + 1298456, ((($l23 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l23 + 1) ? $v64 : __add64($l23, 1)))) | ($l59 & -4294967296));
F153::run($l4, ($l4) ? ((($l52 === 0)) ? $l58 : 0) : $l58, $l52);
__storeI6432(0 + 1298456, $l59);
break 8;
} while (false);
F48::run(348447485, 1159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 1166);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 1173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(348447485, 1230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = 0;
if (($addr = $l16 + 5752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t418 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($l4, 0, $t418);
$l44 = 0.0;
break 3;
} while (false);
F48::run(348447485, 1266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(348447485, 1408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l29 & 1;
$l13 = 0;
do {
if (($addr = $l16 + 9992) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t420 = ($t419 === 0);
if ($t420) { break 1; }
$l13 = 0;
if (($addr = $l16 + 9984) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t421 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t421;
if (($addr = $l9 + 2560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t422 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t423 = !(($l57 ^ \PHP_INT_MIN) < ($t422 ^ \PHP_INT_MIN));
if ($t423) { break 1; }
if (($addr = $l9 + 2552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t424 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t425 = __loadI32((((($t424 + (__mul32((($l57 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF));
$l13 = $t425;
} while (false);
__fill($__bloodpdfEngineM, $l40, 0, 72);
__copy($__bloodpdfEngineM, ($l16 + 360) & 0xFFFFFFFF, ($l16 + 7128) & 0xFFFFFFFF, 3264);
__copy($__bloodpdfEngineM, $l39, ($l16 + 5808) & 0xFFFFFFFF, 104);
if (($addr = $l16 + 5776) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l38 + 16, $t426);
if (($addr = $l16 + 5768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l38 + 8, $t427);
if (($addr = $l16 + 5760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l38, $t428);
if (($addr = $l16 + 5712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37, $t429);
if (($addr = $l16 + 5720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t430 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 8, $t430);
if (($addr = $l16 + 5728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t431 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l37 + 16, $t431);
if (($addr = $l16 + 5688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t432 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36, $t432);
if (($addr = $l16 + 5696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t433 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 8, $t433);
if (($addr = $l16 + 5704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t434 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l36 + 16, $t434);
__copy($__bloodpdfEngineM, $l35, ($l16 + 5528) & 0xFFFFFFFF, 56);
if (($addr = $l16 + 7120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t435 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 16, $t435);
if (($addr = $l16 + 7112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t436 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34 + 8, $t436);
if (($addr = $l16 + 7104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t437 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l34, $t437);
if (($addr = $l16 + 7072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33, $t438);
if (($addr = $l16 + 7080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t439 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 8, $t439);
if (($addr = $l16 + 7088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t440 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l33 + 16, $t440);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t441 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 4704, $t441);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t442 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 4712, $t442);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t443 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 4720, $t443);
__storeI328($l16 + 5096, $l43);
__storeF64($l16 + 4976, $l19);
__storeF64($l16 + 4968, $l62);
__storeF64($l16 + 4960, $l45);
__storeF64($l16 + 4952, $l22);
__storeF64($l16 + 4944, $l21);
__storeF64($l16 + 4936, $l63);
__storeF64($l16 + 4928, $l46);
__storeF64($l16 + 4920, $l17);
__storeF64($l16 + 4984, $l61);
__storeI328($l16 + 5098, $l55);
__storeI328($l16 + 5097, $l14);
__storeF64($l16 + 4992, $l65);
__storeF64($l16 + 5000, $l64);
__storeI64($l16 + 5008, $l50);
__storeI32($l16 + 5080, $l51);
__storeF64($l16 + 5016, $l68);
__storeI64($l16 + 5024, $l53);
__storeI328($l16 + 5100, $l27);
$l14 = 1;
__storeI328($l16 + 5099, 1);
__storeI328($l16 + 5101, $l47);
__storeI32($l16 + 5092, $l13);
__storeI64($l16 + 5040, $l57);
__storeI64($l16 + 5032, $l60);
__storeI64($l16 + 5084, -1);
__storeI64($l16 + 5048, 0);
__copy($__bloodpdfEngineM, ((($l16 + 360) & 0xFFFFFFFF) + 3264) & 0xFFFFFFFF, $l15, 920);
__storeI328($l16 + 5102, 0);
__storeF64($l16 + 5064, $l44);
__storeF64($l16 + 5056, $l66);
__storeI64($l16 + 5072, 0);
if (($addr = $l11) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t444 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t445 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l59 = $t445;
$t446 = F1139::run(($l16 + 360) & 0xFFFFFFFF, $l10, (($l59 === 0)) ? 1298688 : $t444, $l59);
if (($addr = $l16 + 5520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t447 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 24, $t447);
if (($addr = $l16 + 5512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t448 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 16, $t448);
if (($addr = $l16 + 5504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t449 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l16 + 8, $t449);
F1140::run(($l16 + 360) & 0xFFFFFFFF, ($l16 + 8) & 0xFFFFFFFF, $l10, $l11);
F633::run(($l16 + 360) & 0xFFFFFFFF, $l12);
__copy($__bloodpdfEngineM, $l26, ($l16 + 360) & 0xFFFFFFFF, 4744);
break 8;
} while (false);
$l59 = (\is_int($v64 = $l59 + 1) ? $v64 : __add64($l59, 1));
$l14 = ($l14 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
F48::run(348447485, 479);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l16 + 7088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t450 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t451 = ($t450 === 0);
if ($t451) { break 1; }
$t452 = __loadI6432U($l16 + 7072);
F85::run($t452);
} while (false);
if (($addr = $l16 + 7104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t453 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 7112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l16 + 7120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t455 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1132::run($t453, $t454, $t455);
F436::run(($l16 + 7128) & 0xFFFFFFFF);
do {
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t456 = \ord($__bloodpdfEngineM[$addr]);
$t457 = ($t456 !== 1);
if ($t457) { break 1; }
F446::run($l15);
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t458 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t459 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F153::run($t458, $t459, $t460);
break 2;
} while (false);
F48::run(348447485, 470);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = 0;
} while (false);
__storeI328($l0, $l14);
$__bloodpdfEngineG0 = ($l16 + 13792) & 0xFFFFFFFF;
}
}
