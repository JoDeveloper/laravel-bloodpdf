<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1739 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0.0;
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
$l37 = 0.0;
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
$l59 = 0.0;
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
$l70 = 0.0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 1408) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__fill($__bloodpdfEngineM, ($l12 + 1352) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l12 + 1248) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l12 + 872) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l12 + 560) & 0xFFFFFFFF, 0, 240);
do {
do {
$t0 = ($l11 <= 31);
if ($t0) { break 1; }
$l13 = $l8 + $l9;
$l14 = $l13;
break 2;
} while (false);
if (($addr = $l5 + 2048) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 2056) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2;
if (($addr = $l5 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = F619::run($t3);
$l16 = $t4;
F1482::run(($l12 + 1352) & 0xFFFFFFFF, (($l15 === 0)) ? 1298688 : $t1, $l15, 0, 0.0, $l16);
if (($addr = $l12 + 1368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1344, $t5);
if (($addr = $l12 + 1360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1336, $t6);
if (($addr = $l12 + 1352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1328, $t7);
__storeI64($l12 + 1352, 0);
__storeI64($l12 + 1360, 0);
__storeI64($l12 + 1368, 0);
if (($addr = $l12 + 1376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
__storeI64($l12 + 1376, 0);
__storeI64($l12 + 1304, $l15);
if (($addr = $l12 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t9;
__storeI64($l12 + 1384, 0);
__storeI64($l12 + 1312, $l15);
if (($addr = $l12 + 1392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t10;
__storeI64($l12 + 1392, 0);
__storeI64($l12 + 1320, $l15);
if (($addr = $l12 + 1400) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$l17 = $t11;
if (($addr = $l5 + 2072) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 2080) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t13;
if (($addr = $l5 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = F619::run($t14);
F1482::run(($l12 + 1248) & 0xFFFFFFFF, (($l15 === 0)) ? 1298688 : $t12, $l15, 0, 0.0, $t15);
$l18 = ($l12 + 1272) & 0xFFFFFFFF;
do {
if (($addr = $l12 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadI6432U($l12 + 1272);
F85::run($t18);
} while (false);
__storeI64($l18 + 16, 0);
__storeI64($l18 + 8, 0);
__storeI64($l18, 0);
if (($addr = $l12 + 1248) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t19;
__storeI64($l12 + 1248, 0);
if (($addr = $l12 + 1256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t20;
__storeI64($l12 + 1256, 0);
if (($addr = $l12 + 1264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t21;
__storeI64($l12 + 1264, 0);
if (($addr = $l5 + 2096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1224, $t22);
if (($addr = $l5 + 2104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1232, $t23);
if (($addr = $l5 + 2112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1240, $t24);
F1483::run(($l12 + 1224) & 0xFFFFFFFF);
if (($addr = $l5 + 2136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1216, $t25);
if (($addr = $l5 + 2128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1208, $t26);
if (($addr = $l5 + 2120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1200, $t27);
F1483::run(($l12 + 1200) & 0xFFFFFFFF);
if (($addr = $l5 + 2256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1192, $t28);
if (($addr = $l5 + 2248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1184, $t29);
if (($addr = $l5 + 2240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1176, $t30);
F1484::run(($l12 + 1176) & 0xFFFFFFFF);
if (($addr = $l12 + 1176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t31;
if (($addr = $l12 + 1184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t32;
$l22 = (($l21 === 0)) ? 1298688 : $l20;
$t33 = F1485::run($l5, $l22, $l21, ($l12 + 1328) & 0xFFFFFFFF, ($l12 + 1304) & 0xFFFFFFFF);
$l23 = $t33;
do {
$t34 = ($l15 === 0);
if ($t34) { break 1; }
F85::run($l18);
} while (false);
if (($addr = $l5 + 2168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 2176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t36;
if (($addr = $l12 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l24 = ((($l19 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l19;
F1486::run(($l12 + 1152) & 0xFFFFFFFF, (($l15 === 0)) ? 1298688 : $t35, $l15, $l23, $t37, $l24, ($l12 + 1224) & 0xFFFFFFFF, ($l12 + 1200) & 0xFFFFFFFF);
__storeI64($l12 + 1144, 0);
__storeI64($l12 + 1136, 0);
__storeI64($l12 + 1128, 0);
__storeI64($l12 + 1108, 0);
__storeI32($l12 + 1104, 1097352);
__storeI64($l12 + 1116, 0);
__storeI32($l12 + 1124, 0);
__storeI64($l12 + 1084, 0);
__storeI32($l12 + 1080, 1097352);
__storeI64($l12 + 1092, 0);
__storeI32($l12 + 1100, 0);
F880::run(($l12 + 264) & 0xFFFFFFFF, $l1, $l3);
do {
do {
if (($addr = $l12 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t38;
$t39 = (($l15 & 255) !== 1);
if ($t39) { break 1; }
$l15 = (($l15 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t41 = !(($l15 ^ \PHP_INT_MIN) < ($t40 ^ \PHP_INT_MIN));
if ($t41) { break 2; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = ($l15 & 0xFFFFFFFF);
$l18 = ($t42 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$t44 = ($t43 === 0);
if ($t44) { break 1; }
if (($addr = $l18 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t45 = \ord($__bloodpdfEngineM[$addr]);
$t46 = ($t45 === 20);
if ($t46) { break 1; }
if (($addr = $l18 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = (($t47 & 6) === 2);
if ($t48) { break 1; }
if (($addr = $l18 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t50;
F879::run(($l12 + 240) & 0xFFFFFFFF, $l1, $l18, (($l15 === 0)) ? 1298688 : $t49, $l15, $l3);
if (($addr = $l12 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1072, $t51);
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1064, $t52);
if (($addr = $l12 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1056, $t53);
if (($addr = $l18 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l12 + 216) & 0xFFFFFFFF, ($l12 + 1056) & 0xFFFFFFFF, $t54);
if (($addr = $l12 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t55;
if (($addr = $l12 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t56;
if (($addr = $l12 + 220) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t57;
if (($addr = $l12 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t58;
do {
if (($addr = $l12 + 1072) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l12 + 1056) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F64::run(($l12 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 1120, $l15);
__storeI64($l12 + 1112, $l19);
__storeI32($l12 + 1108, $l26);
__storeI32($l12 + 1104, $l27);
__storeI328($l12 + 366, 1);
__storeI3216($l12 + 364, 256);
__storeI32($l12 + 356, $l25);
__storeI32($l12 + 352, $l3);
if (($addr = $l18 + 2992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 360, $t63);
F1489::run(($l12 + 1128) & 0xFFFFFFFF, ($l12 + 352) & 0xFFFFFFFF);
} while (false);
F1490::run(($l12 + 1032) & 0xFFFFFFFF, $l1, $l3);
$l27 = ($l1 + 1472) & 0xFFFFFFFF;
if (($addr = $l12 + 1040) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t64;
if (($addr = $l12 + 1032) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l28 = $t65;
$l18 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t66 = ($l15 === 0);
if ($t66) { break 1; }
if (($addr = $l1 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t68;
$l19 = $l25;
$t69 = (($l19 ^ \PHP_INT_MIN) < ($t67 ^ \PHP_INT_MIN));
if ($t69) { break 2; }
F48::run(1165322637, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l12 + 1048) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t71 = ($t70 === 0);
if ($t71) { break 1; }
F85::run($l28);
} while (false);
F881::run(($l12 + 152) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l12 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t72;
$t73 = (($l15 & 255) !== 1);
if ($t73) { break 3; }
$l15 = (($l15 >> 32) & 4294967295);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t75 = (($l15 ^ \PHP_INT_MIN) < ($t74 ^ \PHP_INT_MIN));
if ($t75) { break 2; }
F48::run(1165322637, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
if (($addr = $l1 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t77 = __loadI328U((((($t76 + ((($l25 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$l26 = $t77;
$t78 = ($l26 + 4294967294) & 0xFFFFFFFF;
if ($t78 === 0) { break 1; } elseif ($t78 === 1) { break 6; } else { break 2; }
} while (false);
F471::run(($l12 + 192) & 0xFFFFFFFF, $l27, $l25);
if (($addr = $l12 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t79 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t79;
__storeI64($l12 + 344, $l19);
if (($addr = $l12 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t80 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 336, $t80);
if (($addr = $l12 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t81 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 328, $t81);
$t82 = F1491::run(($l12 + 328) & 0xFFFFFFFF);
$l26 = $t82;
do {
$t83 = ($l19 < 1);
if ($t83) { break 1; }
F64::run(($l12 + 328) & 0xFFFFFFFF);
} while (false);
$t84 = $l26 & 1;
if ($t84) { break 5; }
__storeI328($l12 + 326, 1);
__storeI3216($l12 + 324, 1);
__storeI32($l12 + 320, 0);
__storeI32($l12 + 316, $l4);
__storeI32($l12 + 312, $l25);
F1489::run(($l12 + 1128) & 0xFFFFFFFF, ($l12 + 312) & 0xFFFFFFFF);
break 5;
} while (false);
F873::run(($l12 + 168) & 0xFFFFFFFF, $l27, $l25);
if (($addr = $l12 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t85;
__storeI64($l12 + 1024, $l29);
if (($addr = $l12 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1016, $t86);
if (($addr = $l12 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t87 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1008, $t87);
do {
$t88 = ($l26 === 1);
if ($t88) { break 1; }
$t89 = ($l29 < 1);
if ($t89) { break 5; }
F64::run(($l12 + 1008) & 0xFFFFFFFF);
break 5;
} while (false);
$t90 = F1353::run(($l12 + 1008) & 0xFFFFFFFF);
$l26 = $t90;
do {
$t91 = ($l29 < 1);
if ($t91) { break 1; }
F64::run(($l12 + 1008) & 0xFFFFFFFF);
} while (false);
$t92 = $l26 & 1;
if ($t92) { break 4; }
$l26 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t94 = !(($l19 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN));
if ($t94) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t95 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t96 = __loadI32((($t95 + (($l25 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t96;
} while (false);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t98 = !(($l26 ^ \PHP_INT_MIN) < ($t97 ^ \PHP_INT_MIN));
if ($t98) { break 3; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = ($t99 + ((($l26 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l30 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t100 = \ord($__bloodpdfEngineM[$addr]);
$t101 = ($t100 === 20);
if ($t101) { break 4; }
if (($addr = $l30 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t102 = \ord($__bloodpdfEngineM[$addr]);
$t103 = (($t102 & 6) === 2);
if ($t103) { break 4; }
__storeI328($l12 + 310, 1);
__storeI3216($l12 + 308, 0);
__storeI32($l12 + 300, $l26);
__storeI32($l12 + 296, $l25);
if (($addr = $l30 + 2992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 304, $t104);
F1489::run(($l12 + 1128) & 0xFFFFFFFF, ($l12 + 296) & 0xFFFFFFFF);
break 4;
} while (false);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t105 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = ($l15 & 0xFFFFFFFF);
$l18 = ($t105 + ((($l25 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l18 + 3086) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t106 = \ord($__bloodpdfEngineM[$addr]);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
if (($addr = $l18 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t108 = \ord($__bloodpdfEngineM[$addr]);
$t109 = ($t108 === 20);
if ($t109) { break 1; }
if (($addr = $l18 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = (($t110 & 6) === 2);
if ($t111) { break 1; }
if (($addr = $l18 + 2144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l18 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t113 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t113;
F879::run(($l12 + 128) & 0xFFFFFFFF, $l1, $l18, (($l15 === 0)) ? 1298688 : $t112, $l15, $l3);
if (($addr = $l12 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1000, $t114);
if (($addr = $l12 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t115 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 992, $t115);
if (($addr = $l12 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t116 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 984, $t116);
if (($addr = $l18 + 3055) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t117 = \ord($__bloodpdfEngineM[$addr]);
F1488::run(($l12 + 104) & 0xFFFFFFFF, ($l12 + 984) & 0xFFFFFFFF, $t117);
if (($addr = $l12 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t118 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t118;
if (($addr = $l12 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t119 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t119;
if (($addr = $l12 + 108) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t120 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t120;
if (($addr = $l12 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t121 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t121;
do {
if (($addr = $l12 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t122 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t123 = ($t122 < 1);
if ($t123) { break 1; }
F64::run(($l12 + 984) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t124 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t125 = ($t124 < 1);
if ($t125) { break 1; }
F64::run(($l12 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 1096, $l15);
__storeI64($l12 + 1088, $l19);
__storeI32($l12 + 1084, $l26);
__storeI32($l12 + 1080, $l27);
__storeI328($l12 + 294, 0);
__storeI3216($l12 + 292, 256);
__storeI32($l12 + 284, $l25);
__storeI32($l12 + 280, $l3);
if (($addr = $l18 + 2992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t126 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l12 + 288, $t126);
F1489::run(($l12 + 1128) & 0xFFFFFFFF, ($l12 + 280) & 0xFFFFFFFF);
} while (false);
if (($addr = $l12 + 1128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t127 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t127;
if (($addr = $l12 + 1136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t128 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t128;
F1493::run($l18, $l15);
__storeI64($l12 + 976, 0);
__storeI64($l12 + 968, 0);
__storeI64($l12 + 960, 0);
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t129 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l31 = $t129;
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t130 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l32 = $t130;
if (($addr = $l12 + 1152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t131 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t131;
if (($addr = $l12 + 1160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t132 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t132;
if (($addr = $l12 + 1224) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t133 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t133;
if (($addr = $l12 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t134 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t134;
if (($addr = $l12 + 1200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t135 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l27 = $t135;
if (($addr = $l12 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t136 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t136;
if (($addr = $l5 + 3093) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t137 = \ord($__bloodpdfEngineM[$addr]);
F1494::run(($l12 + 912) & 0xFFFFFFFF, (($l32 === 0)) ? 1298688 : $l31, $l32, (($l15 === 0)) ? 1298688 : $l18, $l15, (($l19 === 0)) ? 1298688 : $l25, $l19, (($l29 === 0)) ? 1298688 : $l26, $l29, (($l33 === 0)) ? 1298688 : $l27, $l33, $l22, $l21, $l23, $l24, $t137, ($l12 + 1328) & 0xFFFFFFFF, ($l12 + 1304) & 0xFFFFFFFF, ($l12 + 960) & 0xFFFFFFFF);
do {
if (($addr = $l12 + 1144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t138 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t139 = ($t138 === 0);
if ($t139) { break 1; }
F85::run($l18);
} while (false);
if (($addr = $l12 + 1168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t140 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1519::run($l25, $l19, $t140);
do {
if (($addr = $l12 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t141 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t142 = ($t141 === 0);
if ($t142) { break 1; }
F85::run($l20);
} while (false);
if (($addr = $l12 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t143 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($l27, $l33, $t143);
if (($addr = $l12 + 1240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t144 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1072::run($l26, $l29, $t144);
if (($addr = $l12 + 928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t145 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l23 = $t145;
if (($addr = $l12 + 1304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t146 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t146;
if (($addr = $l12 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t147 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t147;
if (($addr = $l12 + 960) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t148 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l30 = $t148;
if (($addr = $l12 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t149 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l34 = $t149;
$l27 = (int)(($l34 === 0));
$l35 = ($l27) ? 1298688 : $l30;
F1495::run(($l12 + 872) & 0xFFFFFFFF, $l23, $l17, (($l15 === 0)) ? 1298688 : $l18, $l15, $l35, $l34, $l16);
do {
if (($addr = $l12 + 1320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t150 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t151 = ($t150 === 0);
if ($t151) { break 1; }
F85::run($l18);
} while (false);
if (($addr = $l12 + 872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t152 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l18 = $t152;
$l15 = 0;
__storeI64($l12 + 872, 0);
if (($addr = $l12 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t153 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l33 = $t153;
__storeI64($l12 + 880, 0);
if (($addr = $l12 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t154 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l36 = $t154;
__storeI64($l12 + 888, 0);
$l25 = 0;
if (($addr = $l12 + 904) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t155 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l37 = $t155;
$l19 = 0;
$l26 = 0;
$l29 = 0;
do {
$t156 = $l27;
if ($t156) { break 1; }
F78::run(($l12 + 80) & 0xFFFFFFFF, 0, 0, 0, 8, $l34, 0, 2330645275);
if (($addr = $l12 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t157 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t157;
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t158 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t158;
$l19 = $l34;
} while (false);
__storeI64($l12 + 864, $l29);
__storeI64($l12 + 856, 0);
__storeI32($l12 + 852, 0);
__storeI32($l12 + 848, $l26);
$l29 = 0;
do {
$t159 = ($l19 === 0);
if ($t159) { break 1; }
F78::run(($l12 + 56) & 0xFFFFFFFF, 0, 0, 0, 8, $l19, 0, 2330645275);
if (($addr = $l12 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t160 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t160;
if (($addr = $l12 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t161 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t161;
$l15 = $l34;
} while (false);
__storeI64($l12 + 840, $l29);
__storeI64($l12 + 832, 0);
__storeI32($l12 + 828, 0);
__storeI32($l12 + 824, $l25);
$l25 = 0;
$l19 = 0;
do {
$t162 = ($l15 === 0);
if ($t162) { break 1; }
F78::run(($l12 + 32) & 0xFFFFFFFF, 0, 0, 0, 8, $l15, 0, 2330645275);
if (($addr = $l12 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t163 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l25 = $t163;
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t164 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t164;
} while (false);
__storeI64($l12 + 816, $l19);
__storeI64($l12 + 808, 0);
__storeI32($l12 + 804, 0);
__storeI32($l12 + 800, $l25);
$l26 = ($l11 + 1) & 0xFFFFFFFF;
$l15 = $l34;
$l25 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t165 = ($l15 !== 0);
if ($t165) { break 1; }
do {
if (($addr = $l12 + 1096) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t166 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t167 = ($t166 < 1);
if ($t167) { break 1; }
F64::run(($l12 + 1080) & 0xFFFFFFFF);
} while (false);
do {
if (($addr = $l12 + 1120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t168 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t169 = ($t168 < 1);
if ($t169) { break 1; }
F64::run(($l12 + 1104) & 0xFFFFFFFF);
} while (false);
if (($addr = $l12 + 1328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t170 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t170;
if (($addr = $l12 + 1336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t171 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t171;
$l28 = (($l33 === 0)) ? 1298688 : $l18;
F1496::run(($l12 + 560) & 0xFFFFFFFF, (($l15 === 0)) ? 1298688 : $l1, $l15, $l28, $l33, 0, 0.0);
do {
if (($addr = $l12 + 1344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t172 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t173 = ($t172 === 0);
if ($t173) { break 1; }
F85::run($l1);
} while (false);
if (($addr = $l12 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t174 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 552, $t174);
if (($addr = $l12 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t175 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 544, $t175);
if (($addr = $l12 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t176 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 536, $t176);
F1510::run(($l12 + 536) & 0xFFFFFFFF);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t177 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 528, $t177);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t178 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 520, $t178);
if (($addr = $l12 + 728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t179 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 512, $t179);
F1510::run(($l12 + 512) & 0xFFFFFFFF);
if (($addr = $l12 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t180 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 504, $t180);
if (($addr = $l12 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t181 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 496, $t181);
if (($addr = $l12 + 752) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t182 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 488, $t182);
F2484::run(($l12 + 488) & 0xFFFFFFFF);
if (($addr = $l12 + 704) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t183 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l20 = $t183;
$l19 = 0;
__storeI64($l12 + 704, 0);
if (($addr = $l12 + 712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t184 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l38 = $t184;
__storeI64($l12 + 712, 0);
if (($addr = $l12 + 720) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t185 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l39 = $t185;
__storeI64($l12 + 720, 0);
if (($addr = $l12 + 728) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t186 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l40 = $t186;
__storeI64($l12 + 728, 0);
if (($addr = $l12 + 736) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t187 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l41 = $t187;
__storeI64($l12 + 736, 0);
if (($addr = $l12 + 744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t188 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l42 = $t188;
__storeI64($l12 + 744, 0);
if (($addr = $l12 + 752) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t189 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l43 = $t189;
__storeI64($l12 + 752, 0);
if (($addr = $l12 + 760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t190 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l44 = $t190;
__storeI64($l12 + 760, 0);
if (($addr = $l12 + 768) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t191 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l45 = $t191;
__storeI64($l12 + 768, 0);
$l46 = ($l12 + 632) & 0xFFFFFFFF;
$l47 = ((($l12 + 560) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l48 = ($l12 + 656) & 0xFFFFFFFF;
$l49 = ($l12 + 776) & 0xFFFFFFFF;
$l50 = ($l12 + 584) & 0xFFFFFFFF;
if (($addr = $l12 + 488) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t192 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t192;
if (($addr = $l12 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t193 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l51 = $t193;
if (($addr = $l12 + 512) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t194 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l52 = $t194;
if (($addr = $l12 + 520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t195 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l53 = $t195;
if (($addr = $l12 + 536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t196 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l22 = $t196;
if (($addr = $l12 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t197 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l54 = $t197;
if (($addr = $l12 + 800) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t198 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l55 = $t198;
if (($addr = $l12 + 808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t199 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l56 = $t199;
if (($addr = $l12 + 824) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t200 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l57 = $t200;
if (($addr = $l12 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t201 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l58 = $t201;
if (($addr = $l12 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t202 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t202;
if (($addr = $l12 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t203 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t203;
$l25 = 0;
$l26 = 0;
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
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t204 = ($l34 === $l19);
if ($t204) { break 1; }
$l2 = ($l30 + $l25) & 0xFFFFFFFF;
$t205 = __loadI64((($l2 + 16) & 0xFFFFFFFF));
$t206 = ($t205 !== 1);
if ($t206) { break 29; }
$t207 = __loadI64((($l2 + 8) & 0xFFFFFFFF));
$l15 = $t207;
$t208 = !(($l15 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t208) { break 29; }
$t209 = !(($l15 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t209) { break 8; }
$l1 = ($l15 & 0xFFFFFFFF);
$t210 = __loadI328U((($l18 + $l1) & 0xFFFFFFFF));
$t211 = $t210;
if ($t211) { break 29; }
if (($addr = $l12 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t212 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t213 = !(($l15 ^ \PHP_INT_MIN) < ($t212 ^ \PHP_INT_MIN));
if ($t213) { break 7; }
if (($addr = $l12 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t214 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t215 = !(($l15 ^ \PHP_INT_MIN) < ($t214 ^ \PHP_INT_MIN));
if ($t215) { break 6; }
$t216 = !(($l19 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t216) { break 5; }
$t217 = !(($l19 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t217) { break 4; }
$t218 = !(($l19 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN));
if ($t218) { break 3; }
if (($addr = $l12 + 560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t219 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t220 = __loadI328U((($t219 + $l1) & 0xFFFFFFFF));
$l27 = $t220;
if (($addr = $l12 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t221 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t222 = __loadI328U((($t221 + $l1) & 0xFFFFFFFF));
$l3 = $t222;
$t223 = __loadF64((($l11 + $l26) & 0xFFFFFFFF));
$l14 = $t223;
$t224 = __loadF64((($l57 + $l26) & 0xFFFFFFFF));
$l13 = $t224;
$l4 = 1;
$t225 = __loadF64((($l55 + $l26) & 0xFFFFFFFF));
$l59 = $t225;
do {
$t226 = __loadI328U((($l2 + 48) & 0xFFFFFFFF));
$t227 = $t226 & 1;
if ($t227) { break 1; }
$t228 = __loadI32((($l2 + 44) & 0xFFFFFFFF));
$l2 = $t228;
$t229 = !(($l2 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t229) { break 3; }
$t230 = __loadI328U((((($l31 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1512) & 0xFFFFFFFF));
$l4 = (int)(($t230 === 0));
} while (false);
$t231 = $l27;
if ($t231 === 0) { break 11; } elseif ($t231 === 1) { break 13; } elseif ($t231 === 2) { break 11; } elseif ($t231 === 3) { break 11; } elseif ($t231 === 4) { break 13; } elseif ($t231 === 5) { break 26; } elseif ($t231 === 6) { break 10; } else { break 13; }
} while (false);
do {
if (($addr = $l12 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t232 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t233 = ($t232 === 0);
if ($t233) { break 1; }
F85::run($l11);
} while (false);
$l60 = (($l51 === 0)) ? 1298688 : $l17;
$l61 = (($l54 === 0)) ? 1298688 : $l22;
F1498::run($l52, $l53, $l60, $l51, $l61, $l54, $l28, $l33, 0, $l23);
$l62 = (($l44 === 0)) ? 1298688 : $l43;
$l63 = (($l38 === 0)) ? 1298688 : $l20;
F1498::run($l40, $l41, $l62, $l44, $l63, $l38, $l28, $l33, 0, $l23);
F1499::run(($l12 + 464) & 0xFFFFFFFF, $l35, $l34);
$l64 = (($l41 === 0)) ? 1298688 : $l40;
$l35 = (($l53 === 0)) ? 1298688 : $l52;
$l65 = ($l12 + 680) & 0xFFFFFFFF;
if (($addr = $l12 + 464) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t234 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t234;
if (($addr = $l12 + 472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t235 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l66 = $t235;
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t236 = ($l26 === 2);
if ($t236) { break 9; }
$l67 = ($l26 + 1) & 0xFFFFFFFF;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t237 = ($l24 !== $l66);
if ($t237) { break 1; }
$l26 = $l67;
continue 3;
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
$t238 = __loadI64((($l17 + (((($l24 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l68 = $t238;
$t239 = !(($l68 ^ \PHP_INT_MIN) < ($l34 ^ \PHP_INT_MIN));
if ($t239) { break 1; }
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : __add64($l24, 1));
$l15 = 0;
__storeI64($l12 + 440, 0);
__storeI64($l12 + 448, 0);
__storeI64($l12 + 456, 0);
__storeI64($l12 + 416, 0);
__storeI64($l12 + 424, 0);
__storeI64($l12 + 432, 0);
__storeI64($l12 + 392, 0);
__storeI64($l12 + 400, 0);
__storeI64($l12 + 408, 0);
__storeI64($l12 + 368, 0);
__storeI64($l12 + 376, 0);
__storeI64($l12 + 384, 0);
$l27 = ($l68 & 0xFFFFFFFF);
$l1 = ($l30 + ((($l27 * 56) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t240 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t240;
if (($addr = $l1 + 44) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t241 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t241;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t242 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l21 = $t242;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t243 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t243;
$l25 = 0;
$l2 = 1;
$l59 = 0.0;
$l14 = 0.0;
$l13 = 0.0;
$l69 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t244 = ($l21 === $l15);
if ($t244) { break 2; }
$l19 = (\is_int($v64 = $l29 + $l15) ? $v64 : __add64($l29, $l15));
$t245 = (($l19 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t245) { break 4; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t246 = !(($l19 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t246) { continue 1; }
$t247 = !(($l19 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t247) { break 5; }
$l1 = ($l19 & 0xFFFFFFFF);
$t248 = __loadI328U((($l18 + $l1) & 0xFFFFFFFF));
$t249 = $t248;
if ($t249) { continue 1; }
if (($addr = $l12 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t250 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t251 = !(($l19 ^ \PHP_INT_MIN) < ($t250 ^ \PHP_INT_MIN));
if ($t251) { break 6; }
do {
if (($addr = $l12 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t252 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t253 = __loadI328U((($t252 + $l1) & 0xFFFFFFFF));
$t254 = ($t253 !== 1);
if ($t254) { break 1; }
F813::run(($l12 + 368) & 0xFFFFFFFF, $l19);
$l25 = 1;
} while (false);
$t255 = !(($l19 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN));
if ($t255) { break 7; }
$t256 = !(($l19 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t256) { break 8; }
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t257 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t258 = !(($l19 ^ \PHP_INT_MIN) < ($t257 ^ \PHP_INT_MIN));
if ($t258) { break 9; }
$l11 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t259 = __loadF64((($l22 + $l11) & 0xFFFFFFFF));
$l70 = $t259;
$t260 = __loadF64((($l20 + $l11) & 0xFFFFFFFF));
$l71 = $t260;
do {
do {
if (($addr = $l12 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t261 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t262 = __loadI328U((($t261 + $l1) & 0xFFFFFFFF));
$t263 = ($t262 === 1);
if ($t263) { break 1; }
$l2 = 0;
break 2;
} while (false);
$t264 = !(($l19 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN));
if ($t264) { break 11; }
$t265 = __loadF64((($l52 + $l11) & 0xFFFFFFFF));
$l59 = $l59 + $t265;
} while (false);
if (($addr = $l12 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t266 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t267 = !(($l19 ^ \PHP_INT_MIN) < ($t266 ^ \PHP_INT_MIN));
if ($t267) { break 11; }
do {
if (($addr = $l12 + 560) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t268 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t269 = __loadI328U((($t268 + $l1) & 0xFFFFFFFF));
$l11 = $t269;
$t270 = F1509::run($l11, 0);
$t271 = (($t270 & 1) === 0);
if ($t271) { break 1; }
F813::run(($l12 + 440) & 0xFFFFFFFF, $l19);
$t272 = (($l11 & 255) !== 6);
if ($t272) { break 1; }
F813::run(($l12 + 416) & 0xFFFFFFFF, $l19);
} while (false);
if (($addr = $l12 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t273 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t274 = !(($l19 ^ \PHP_INT_MIN) < ($t273 ^ \PHP_INT_MIN));
if ($t274) { break 12; }
$l69 = (\is_int($v64 = $l69 + 1) ? $v64 : __add64($l69, 1));
$l13 = $l13 + $l70;
$l14 = $l14 + $l71;
do {
if (($addr = $l12 + 608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t275 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t276 = __loadI328U((($t275 + $l1) & 0xFFFFFFFF));
$t277 = $t276;
if ($t277) { break 1; }
if (($addr = $l12 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t278 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t279 = !(($l19 ^ \PHP_INT_MIN) < ($t278 ^ \PHP_INT_MIN));
if ($t279) { break 14; }
if (($addr = $l12 + 584) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t280 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t281 = __loadI328U((($t280 + $l1) & 0xFFFFFFFF));
$t282 = F1509::run($t281, 0);
$t283 = (($t282 & 1) === 0);
if ($t283) { continue 2; }
} while (false);
F813::run(($l12 + 392) & 0xFFFFFFFF, $l19);
continue 1;
}
} while (false);
do {
$t284 = (((int)(($l26 === 0))) ^ $l25) & 1;
if ($t284) { break 1; }
do {
if (($addr = $l12 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t285 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t286 = ($t285 === 0);
if ($t286) { break 1; }
$t287 = __loadI6432U($l12 + 368);
F85::run($t287);
} while (false);
do {
if (($addr = $l12 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t288 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t289 = ($t288 === 0);
if ($t289) { break 1; }
$t290 = __loadI6432U($l12 + 392);
F85::run($t290);
} while (false);
do {
if (($addr = $l12 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t291 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t292 = ($t291 === 0);
if ($t292) { break 1; }
$t293 = __loadI6432U($l12 + 416);
F85::run($t293);
} while (false);
if (($addr = $l12 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t294 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t295 = ($t294 === 0);
if ($t295) { continue 19; }
$t296 = __loadI6432U($l12 + 440);
F85::run($t296);
continue 19;
} while (false);
do {
if (($addr = $l12 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t297 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l72 = $t297;
$t298 = ($l72 !== 0);
if ($t298) { break 1; }
if (($addr = $l12 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t299 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t300 = ($t299 !== 0);
if ($t300) { break 1; }
if (($addr = $l12 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t301 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t302 = ($t301 !== 0);
if ($t302) { break 1; }
do {
if (($addr = $l12 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t303 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t304 = ($t303 === 0);
if ($t304) { break 1; }
$t305 = __loadI6432U($l12 + 368);
F85::run($t305);
} while (false);
do {
if (($addr = $l12 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t306 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t307 = ($t306 === 0);
if ($t307) { break 1; }
$t308 = __loadI6432U($l12 + 392);
F85::run($t308);
} while (false);
do {
if (($addr = $l12 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t309 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t310 = ($t309 === 0);
if ($t310) { break 1; }
$t311 = __loadI6432U($l12 + 416);
F85::run($t311);
} while (false);
if (($addr = $l12 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t312 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t313 = ($t312 === 0);
if ($t313) { continue 19; }
$t314 = __loadI6432U($l12 + 440);
F85::run($t314);
continue 19;
} while (false);
$t315 = !(($l68 ^ \PHP_INT_MIN) < ($l58 ^ \PHP_INT_MIN));
if ($t315) { break 12; }
$l70 = (((1 ^ \PHP_INT_MIN) < ($l69 ^ \PHP_INT_MIN))) ? ($l16 * (__u64tof(((\is_int($v64 = $l69 + -1) ? $v64 : __add64($l69, -1)))))) : (0.0);
$l27 = ($l27 << (3 & 31)) & 0xFFFFFFFF;
$t316 = __loadF64((($l57 + $l27) & 0xFFFFFFFF));
$l71 = $t316;
do {
do {
$t317 = $l4 & 1;
if ($t317) { break 1; }
$t318 = !(($l3 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN));
if ($t318) { break 15; }
$l1 = (int)((($l68 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN)));
$t319 = __loadI328U((((($l31 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 1512) & 0xFFFFFFFF));
$t320 = (($l2 & ((int)(($t319 === 0)))) === 0);
if ($t320) { break 2; }
break 17;
} while (false);
$l1 = (int)((($l68 ^ \PHP_INT_MIN) < ($l56 ^ \PHP_INT_MIN)));
$t321 = $l2 & 1;
if ($t321) { break 16; }
} while (false);
$t322 = ($l1 === 0);
if ($t322) { break 14; }
$t323 = __loadF64((($l55 + $l27) & 0xFFFFFFFF));
$l73 = $t323;
break 16;
} while (false);
F48::run(1165322637, 732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1165322637, 761);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 771);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 782);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 798);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 805);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 809);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 817);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 848);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 901);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 930);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t324 = $l1;
if ($t324) { break 1; }
F48::run(1165322637, 924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t325 = __loadF64((($l55 + $l27) & 0xFFFFFFFF));
$l74 = $t325;
$l59 = $l59 + $l70;
$t326 = ($l74 < $l59);
if ($t326) { break 1; }
$t327 = ($l59 != $l59);
if ($t327) { break 1; }
$l73 = $l59;
$t328 = ($l74 != $l59);
if ($t328) { break 2; }
$l73 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l59))[1]) | (\unpack('q', \pack('e', $l74))[1]))))[1];
break 2;
} while (false);
$l73 = $l74;
} while (false);
$t329 = ($l71 < $l59);
if ($t329) { break 1; }
$t330 = ($l59 != $l59);
if ($t330) { break 1; }
$t331 = ($l71 != $l59);
if ($t331) { break 2; }
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l59))[1]) | (\unpack('q', \pack('e', $l71))[1]))))[1];
break 2;
} while (false);
$l59 = $l71;
} while (false);
if (($addr = $l12 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t332 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t332;
$l2 = (($l72 === 0)) ? 1298688 : $l3;
if (($addr = $l12 + 368) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t333 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t333;
if (($addr = $l12 + 376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t334 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t334;
$l27 = (($l68 === 0)) ? 1298688 : $l11;
if (($addr = $l12 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t335 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t336 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t336;
$l1 = (($l15 === 0)) ? 1298688 : $t335;
if (($addr = $l12 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t337 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t338 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t338;
$l4 = (($l19 === 0)) ? 1298688 : $t337;
do {
do {
$l13 = $l73 - ($l13 + $l70);
$t339 = (((int)(($l13 >= (0.0)))) === 0);
if ($t339) { break 1; }
$t340 = ($l13 != (0.0));
if ($t340) { break 2; }
} while (false);
$l13 = 0.0;
} while (false);
F1500::run($l22, $l54, $l35, $l53, $l60, $l51, $l4, $l19, $l1, $l15, $l27, $l68, $l2, $l72, $l26, $l13);
do {
do {
do {
do {
if (($addr = $l12 + 424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t341 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l69 = $t341;
$t342 = ($l69 === 0);
if ($t342) { break 1; }
$l13 = 0.0;
$l15 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t343 = ($l21 === $l15);
if ($t343) { break 2; }
$l19 = (\is_int($v64 = $l29 + $l15) ? $v64 : __add64($l29, $l15));
$t344 = (($l19 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t344) { break 3; }
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t345 = !(($l19 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN));
if ($t345) { continue 1; }
$t346 = !(($l19 ^ \PHP_INT_MIN) < ($l33 ^ \PHP_INT_MIN));
if ($t346) { break 4; }
$l1 = ($l19 & 0xFFFFFFFF);
$t347 = __loadI328U((($l18 + $l1) & 0xFFFFFFFF));
$t348 = $t347;
if ($t348) { continue 1; }
$t349 = !(($l19 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN));
if ($t349) { break 5; }
$t350 = __loadF64((($l22 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $l13 + $t350;
continue 1;
}
} while (false);
do {
$l13 = $l71 - ($l70 + $l13);
$t351 = (((int)(($l13 > (0.001)))) === 0);
if ($t351) { break 1; }
if (($addr = $l12 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t352 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t352;
if (($addr = $l12 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t353 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t354 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t354;
if (($addr = $l12 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t355 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t356 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t356;
F1501::run($l22, $l54, $l1, $l69, $l35, $l53, $l60, $l51, (($l15 === 0)) ? 1298688 : $t353, $l15, (($l19 === 0)) ? 1298688 : $t355, $l19, $l13, 1, 0);
if (($addr = $l12 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t357 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t358 = (((int)(($t357 === 0))) === 0);
if ($t358) { break 7; }
break 8;
} while (false);
if (($addr = $l12 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t359 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t360 = ($t359 === 0);
if ($t360) { break 7; }
break 5;
} while (false);
F45::run(1165322637, 981);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 991);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 998);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 432) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t361 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t362 = ($t361 === 0);
if ($t362) { break 3; }
} while (false);
if (($addr = $l12 + 416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t363 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t363;
} while (false);
F85::run($l1);
} while (false);
if (($addr = $l12 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t364 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t365 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t365;
$l1 = (($l15 === 0)) ? 1298688 : $t364;
if (($addr = $l12 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t366 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t367 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t367;
$l4 = (($l19 === 0)) ? 1298688 : $t366;
do {
do {
$l13 = $l59 - ($l14 + $l70);
$t368 = (((int)(($l13 >= (0.0)))) === 0);
if ($t368) { break 1; }
$t369 = ($l13 != (0.0));
if ($t369) { break 2; }
} while (false);
$l13 = 0.0;
} while (false);
F1500::run($l20, $l38, $l64, $l41, $l62, $l44, $l4, $l19, $l1, $l15, $l27, $l68, $l2, $l72, $l26, $l13);
do {
if (($addr = $l12 + 384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t370 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t371 = ($t370 === 0);
if ($t371) { break 1; }
F85::run($l11);
} while (false);
do {
if (($addr = $l12 + 456) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t372 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t373 = ($t372 === 0);
if ($t373) { break 1; }
F85::run($l3);
} while (false);
do {
do {
do {
do {
do {
$t374 = $l25 & 1;
if ($t374) { break 1; }
if (($addr = $l12 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t375 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t375;
$t376 = ($l15 === 0);
if ($t376) { break 2; }
if (($addr = $l12 + 608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t377 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t378 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t378;
if (($addr = $l12 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t379 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t380 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l68 = $t380;
if (($addr = $l12 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t381 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t381;
F1502::run($l40, $l41, $l43, $l44, $l63, $l38, (($l19 === 0)) ? 1298688 : $t377, $l19, (($l68 === 0)) ? 1298688 : $t379, $l68, $l28, $l33, $l1, $l15, $l29, $l21, $l70, $l71);
if (($addr = $l12 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t382 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t383 = (((int)(($t382 === 0))) === 0);
if ($t383) { break 4; }
break 5;
} while (false);
if (($addr = $l12 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t384 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t385 = (((int)(($t384 === 0))) === 0);
if ($t385) { break 2; }
break 4;
} while (false);
if (($addr = $l12 + 408) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t386 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t387 = ($t386 === 0);
if ($t387) { break 3; }
} while (false);
if (($addr = $l12 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t388 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t388;
} while (false);
F85::run($l1);
} while (false);
do {
$l15 = (\is_int($v64 = $l29 + $l21) ? $v64 : __add64($l29, $l21));
$t389 = (($l15 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t389) { break 1; }
F1498::run($l52, $l53, $l60, $l51, $l61, $l54, $l28, $l33, $l29, $l15);
F1498::run($l40, $l41, $l62, $l44, $l63, $l38, $l28, $l33, $l29, $l15);
continue 2;
} while (false);
break;
}
break;
}
F45::run(1165322637, 1096);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 463);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 448);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 443);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l12 + 480) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t390 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t391 = ($t390 === 0);
if ($t391) { break 1; }
F85::run($l17);
} while (false);
do {
if (($addr = $l12 + 504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t392 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t393 = ($t392 === 0);
if ($t393) { break 1; }
$t394 = __loadI6432U($l12 + 488);
F85::run($t394);
} while (false);
do {
if (($addr = $l12 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t395 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t396 = ($t395 === 0);
if ($t396) { break 1; }
$t397 = __loadI6432U($l12 + 512);
F85::run($t397);
} while (false);
do {
if (($addr = $l12 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t398 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t399 = ($t398 === 0);
if ($t399) { break 1; }
$t400 = __loadI6432U($l12 + 560);
F85::run($t400);
} while (false);
__storeI64($l12 + 576, 0);
__storeI64($l12 + 568, 0);
__storeI64($l12 + 560, 0);
do {
if (($addr = $l12 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t401 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t402 = ($t401 === 0);
if ($t402) { break 1; }
$t403 = __loadI6432U($l12 + 584);
F85::run($t403);
} while (false);
__storeI64($l50 + 16, 0);
__storeI64($l50 + 8, 0);
__storeI64($l50, 0);
do {
if (($addr = $l12 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t404 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t405 = ($t404 === 0);
if ($t405) { break 1; }
$t406 = __loadI6432U($l12 + 608);
F85::run($t406);
} while (false);
__storeI64($l47 + 16, 0);
__storeI64($l47 + 8, 0);
__storeI64($l47, 0);
do {
if (($addr = $l12 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t407 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t408 = ($t407 === 0);
if ($t408) { break 1; }
$t409 = __loadI6432U($l12 + 632);
F85::run($t409);
} while (false);
__storeI64($l46 + 16, 0);
__storeI64($l46 + 8, 0);
__storeI64($l46, 0);
do {
if (($addr = $l12 + 792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t410 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t411 = ($t410 === 0);
if ($t411) { break 1; }
$t412 = __loadI6432U($l12 + 776);
F85::run($t412);
} while (false);
__storeI64($l49 + 16, 0);
__storeI64($l49 + 8, 0);
__storeI64($l49, 0);
do {
if (($addr = $l12 + 816) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t413 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t414 = ($t413 === 0);
if ($t414) { break 1; }
$t415 = __loadI6432U($l12 + 800);
F85::run($t415);
} while (false);
do {
if (($addr = $l12 + 840) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t416 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t417 = ($t416 === 0);
if ($t417) { break 1; }
$t418 = __loadI6432U($l12 + 824);
F85::run($t418);
} while (false);
$l15 = 0;
do {
if (($addr = $l12 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t419 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t420 = ($t419 === 0);
if ($t420) { break 1; }
$t421 = __loadI6432U($l12 + 960);
F85::run($t421);
} while (false);
$l1 = 0;
$l26 = $l40;
$l25 = $l20;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t422 = ($l23 === $l15);
if ($t422) { break 1; }
$t423 = ($l33 !== $l15);
if ($t423) { break 2; }
F48::run(1165322637, 1124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t424 = ($l45 === 0);
if ($t424) { break 1; }
F85::run($l43);
} while (false);
do {
$t425 = ($l42 === 0);
if ($t425) { break 1; }
F85::run($l40);
} while (false);
$l27 = 0;
$l15 = 0;
if (($addr = $l12 + 680) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t426 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t426;
if (($addr = $l12 + 688) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t427 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t427;
if (($addr = $l12 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t428 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t428;
if (($addr = $l12 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t429 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l19 = $t429;
$l59 = 0.0;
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
$l1 = ($l15 & 0xFFFFFFFF);
$l25 = ($l2 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t430 = ($l38 === $l15);
if ($t430) { break 2; }
$t431 = ($l33 === $l15);
if ($t431) { break 4; }
do {
do {
$t432 = __loadI328U((($l28 + $l1) & 0xFFFFFFFF));
$t433 = $t432;
if ($t433) { break 1; }
$t434 = !(($l15 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t434) { break 7; }
$t435 = __loadI328U((($l26 + $l1) & 0xFFFFFFFF));
$t436 = ($t435 !== 1);
if ($t436) { break 1; }
$t437 = !(($l15 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t437) { break 8; }
if (($addr = $l25) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t438 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t438;
$t439 = ($l13 > (0.0));
if ($t439) { break 2; }
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l25 = ($l25 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l27 = 1;
$t440 = __loadF64((($l20 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = __fdiv($t440, $l13);
$t441 = ($l59 > $l13);
if ($t441) { continue 2; }
$t442 = ($l13 != $l13);
if ($t442) { continue 2; }
$l59 = (($l59 == $l13)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l59))[1]))))[1]) : $l13;
$l27 = 1;
continue 2;
} while (false);
break;
}
do {
$t443 = (($l27 ^ 4294967295) | (((int)(($l59 > (0.0)))) ^ 4294967295)) & 1;
if ($t443) { break 1; }
$l15 = 0;
$l1 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t444 = ($l38 === $l15);
if ($t444) { break 2; }
$t445 = ($l33 === $l15);
if ($t445) { break 6; }
do {
if (($addr = $l28) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t446 = \ord($__bloodpdfEngineM[$addr]);
$t447 = $t446;
if ($t447) { break 1; }
$t448 = !(($l15 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN));
if ($t448) { break 8; }
if (($addr = $l26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t449 = \ord($__bloodpdfEngineM[$addr]);
$t450 = ($t449 !== 1);
if ($t450) { break 1; }
$t451 = !(($l15 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t451) { break 9; }
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t452 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t452;
$t453 = (((int)(($l14 > (0.0)))) === 0);
if ($t453) { break 1; }
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t454 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t454;
$l14 = $l59 * $l14;
$t455 = ($l13 > $l14);
if ($t455) { break 1; }
do {
$t456 = ($l13 == $l14);
if ($t456) { break 1; }
$l13 = $l14;
break 2;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
__storeF64($l1, $l13);
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l28 = ($l28 + 1) & 0xFFFFFFFF;
$l26 = ($l26 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
if (($addr = $l12 + 672) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t457 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t458 = ($t457 === 0);
if ($t458) { break 1; }
$t459 = __loadI6432U($l12 + 656);
F85::run($t459);
} while (false);
$l19 = 0;
__storeI64($l48 + 16, 0);
__storeI64($l48 + 8, 0);
__storeI64($l48, 0);
do {
if (($addr = $l12 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t460 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t461 = ($t460 === 0);
if ($t461) { break 1; }
$t462 = __loadI6432U($l12 + 680);
F85::run($t462);
} while (false);
__storeI64($l65 + 16, 0);
__storeI64($l65 + 8, 0);
__storeI64($l65, 0);
$l14 = 0.0;
if (($addr = $l12 + 536) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t463 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l26 = $t463;
if (($addr = $l12 + 544) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t464 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l29 = $t464;
$l59 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = ($l19 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l25;
do {
do {
$l15 = $l19;
$t465 = ($l23 === $l15);
if ($t465) { break 1; }
$t466 = ($l33 !== $l15);
if ($t466) { break 2; }
F48::run(1165322637, 1171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t467 = ($l39 === 0);
if ($t467) { break 1; }
F85::run($l20);
} while (false);
do {
if (($addr = $l12 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t468 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t469 = ($t468 === 0);
if ($t469) { break 1; }
F85::run($l26);
} while (false);
do {
$t470 = ($l36 === 0);
if ($t470) { break 1; }
F85::run($l18);
} while (false);
$l13 = $l37 + $l59;
$l59 = $l13;
$l14 = $l37 + $l14;
$t471 = ($l13 > $l14);
if ($t471) { break 5; }
$l59 = $l13;
$t472 = ($l14 != $l14);
if ($t472) { break 5; }
$t473 = ($l13 == $l14);
if ($t473) { break 3; }
$l59 = $l14;
break 5;
} while (false);
$l25 = ($l1 + 1) & 0xFFFFFFFF;
$l19 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$t474 = __loadI328U((($l18 + $l1) & 0xFFFFFFFF));
$t475 = $t474;
if ($t475) { continue 1; }
break;
}
$t476 = !(($l15 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN));
if ($t476) { break 10; }
$t477 = !(($l15 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t477) { break 11; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t478 = __loadF64((($l26 + $l1) & 0xFFFFFFFF));
$l13 = $t478;
$l71 = $l13;
do {
$t479 = __loadF64((($l20 + $l1) & 0xFFFFFFFF));
$l70 = $t479;
$t480 = ($l13 > $l70);
if ($t480) { break 1; }
$l71 = $l13;
$t481 = ($l70 != $l70);
if ($t481) { break 1; }
do {
$t482 = ($l13 == $l70);
if ($t482) { break 1; }
$l71 = $l70;
break 2;
} while (false);
$l71 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
$l59 = $l59 + $l13;
$l14 = $l14 + $l71;
continue 2;
} while (false);
break;
}
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
do {
$t483 = $l10 & 1;
if ($t483) { break 1; }
$t484 = __loadI328U((($l5 + 1464) & 0xFFFFFFFF));
$t485 = $t484;
if ($t485) { break 1; }
if (($addr = $l5 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t486 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t487 = (((int)(($t486 > (0.001)))) === 0);
if ($t487) { break 1; }
if (($addr = $l5 + 1488) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t488 = \ord($__bloodpdfEngineM[$addr]);
$t489 = ($t488 !== 1);
if ($t489) { break 1; }
if (($addr = $l5 + 1472) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t490 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t491 = F1721::run($l5, $t490, -1.0, $l6, $l7);
$l59 = $t491;
$l13 = $l59;
} while (false);
$l14 = $l9 + ($l8 + $l59);
$l13 = $l9 + ($l8 + $l13);
break 44;
} while (false);
F48::run(786531368, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(786531368, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(786531368, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(786531368, 54);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(786531368, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(786531368, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 1179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 1190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t492 = __loadI328U((($l18 + $l1) & 0xFFFFFFFF));
$t493 = $t492;
if ($t493) { break 1; }
if (($addr = $l12 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t494 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t495 = !(($l15 ^ \PHP_INT_MIN) < ($t494 ^ \PHP_INT_MIN));
if ($t495) { break 2; }
if (($addr = $l12 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t496 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t497 = __loadI328U((($t496 + $l1) & 0xFFFFFFFF));
$t498 = $t497;
if ($t498) { break 1; }
$t499 = !(($l15 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t499) { break 4; }
$t500 = __loadI328U((($l43 + $l1) & 0xFFFFFFFF));
$t501 = $t500;
if ($t501) { break 1; }
$t502 = !(($l15 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t502) { break 5; }
$t503 = !(($l15 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t503) { break 6; }
if (($addr = $l26) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t504 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t504;
if (($addr = $l25) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t505 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t506 = (((int)(($l13 > $t505))) === 0);
if ($t506) { break 1; }
__storeF64($l25, $l13);
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l26 = ($l26 + 8) & 0xFFFFFFFF;
$l25 = ($l25 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1165322637, 1128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 1133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 1137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 1140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t507 = !(($l15 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN));
if ($t507) { break 1; }
$t508 = __loadF64((($l22 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l59 = $t508;
$t509 = ($l59 > $l13);
if ($t509) { break 2; }
$t510 = ($l13 != $l13);
if ($t510) { break 2; }
$l70 = $l13;
$t511 = ($l59 != $l13);
if ($t511) { break 4; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l59))[1]))))[1];
break 4;
} while (false);
F48::run(1165322637, 531);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l70 = $l59;
break 2;
} while (false);
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t512 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t513 = !(($l15 ^ \PHP_INT_MIN) < ($t512 ^ \PHP_INT_MIN));
if ($t513) { break 5; }
do {
if (($addr = $l12 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t514 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t515 = __loadI328U((($t514 + $l1) & 0xFFFFFFFF));
$t516 = (($l4 & $t515) !== 1);
if ($t516) { break 1; }
$t517 = !(($l15 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN));
if ($t517) { break 7; }
$t518 = __loadF64((($l52 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l70 = $t518;
$t519 = ($l59 < $l70);
if ($t519) { break 1; }
$t520 = ($l70 != $l70);
if ($t520) { break 1; }
do {
$t521 = ($l59 == $l70);
if ($t521) { break 1; }
$l59 = $l70;
break 2;
} while (false);
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) | (\unpack('q', \pack('e', $l59))[1]))))[1];
} while (false);
$t522 = !(($l15 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN));
if ($t522) { break 7; }
$t523 = __loadF64((($l22 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l70 = $t523;
$t524 = ($l70 > $l59);
if ($t524) { break 1; }
$t525 = ($l59 != $l59);
if ($t525) { break 1; }
do {
$t526 = ($l70 == $l59);
if ($t526) { break 1; }
$l70 = $l59;
break 2;
} while (false);
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l59))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
} while (false);
$l2 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
__storeF64((($l22 + $l2) & 0xFFFFFFFF), $l70);
$t527 = ($l27 > 6);
if ($t527) { break 1; }
$t528 = ((1 << ($l27 & 31)) & 0xFFFFFFFF) & 77;
if ($t528) { break 2; }
} while (false);
if (($addr = $l12 + 664) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t529 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t530 = (($l15 ^ \PHP_INT_MIN) < ($t529 ^ \PHP_INT_MIN));
if ($t530) { break 2; }
F48::run(1165322637, 602);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l12 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t531 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t532 = !(($l15 ^ \PHP_INT_MIN) < ($t531 ^ \PHP_INT_MIN));
if ($t532) { break 5; }
do {
do {
do {
if (($addr = $l12 + 608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t533 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t534 = __loadI328U((($t533 + $l1) & 0xFFFFFFFF));
$t535 = ($t534 === 0);
if ($t535) { break 1; }
if (($addr = $l12 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t536 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t537 = !(($l15 ^ \PHP_INT_MIN) < ($t536 ^ \PHP_INT_MIN));
if ($t537) { break 9; }
$l70 = $l14;
if (($addr = $l12 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t538 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t539 = __loadF64((($t538 + $l2) & 0xFFFFFFFF));
$l59 = $t539;
$t540 = ($l14 > $l59);
if ($t540) { break 2; }
$l70 = $l14;
$t541 = ($l59 != $l59);
if ($t541) { break 2; }
do {
$t542 = ($l14 == $l59);
if ($t542) { break 1; }
$l70 = $l59;
break 3;
} while (false);
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l59))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
break 2;
} while (false);
if (($addr = $l12 + 784) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t543 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t544 = !(($l15 ^ \PHP_INT_MIN) < ($t543 ^ \PHP_INT_MIN));
if ($t544) { break 9; }
$l59 = $l13;
if (($addr = $l12 + 776) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t545 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t546 = __loadI328U((($t545 + $l1) & 0xFFFFFFFF));
$t547 = (($l4 & $t546) === 0);
if ($t547) { break 2; }
$t548 = !(($l15 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t548) { break 10; }
$t549 = __loadF64((($l40 + $l2) & 0xFFFFFFFF));
$l70 = $t549;
} while (false);
$l59 = $l13;
$t550 = ($l13 < $l70);
if ($t550) { break 1; }
$l59 = $l13;
$t551 = ($l70 != $l70);
if ($t551) { break 1; }
do {
$t552 = ($l13 == $l70);
if ($t552) { break 1; }
$l59 = $l70;
break 2;
} while (false);
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l70))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
$t553 = !(($l15 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t553) { break 9; }
$t554 = __loadF64((($l20 + $l2) & 0xFFFFFFFF));
$l70 = $t554;
$t555 = ($l70 > $l59);
if ($t555) { break 13; }
$t556 = ($l59 != $l59);
if ($t556) { break 13; }
do {
$t557 = ($l70 == $l59);
if ($t557) { break 1; }
$l70 = $l59;
break 14;
} while (false);
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l59))[1]) & (\unpack('q', \pack('e', $l70))[1]))))[1];
break 13;
} while (false);
if (($addr = $l12 + 656) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t558 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t559 = __loadI328U((($t558 + $l1) & 0xFFFFFFFF));
$t560 = ($t559 === 0);
if ($t560) { break 13; }
$t561 = !(($l15 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t561) { break 9; }
$t562 = __loadF64((($l20 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l59 = $t562;
$t563 = ($l59 > $l13);
if ($t563) { break 10; }
$t564 = ($l13 != $l13);
if ($t564) { break 10; }
$l70 = $l13;
$t565 = ($l59 != $l13);
if ($t565) { break 12; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l59))[1]))))[1];
break 12;
} while (false);
F48::run(1165322637, 502);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 509);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 567);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 575);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 581);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 597);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 611);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l70 = $l59;
break 2;
} while (false);
do {
do {
do {
$t566 = !(($l15 ^ \PHP_INT_MIN) < ($l54 ^ \PHP_INT_MIN));
if ($t566) { break 1; }
$l27 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$l2 = ($l22 + $l27) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t567 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l59 = $t567;
$t568 = ($l59 > $l14);
if ($t568) { break 2; }
$t569 = ($l14 != $l14);
if ($t569) { break 2; }
$l70 = $l14;
$t570 = ($l59 != $l14);
if ($t570) { break 3; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l59))[1]))))[1];
break 3;
} while (false);
F48::run(1165322637, 483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l70 = $l59;
} while (false);
__storeF64($l2, $l70);
do {
do {
$t571 = !(($l15 ^ \PHP_INT_MIN) < ($l38 ^ \PHP_INT_MIN));
if ($t571) { break 1; }
$t572 = __loadF64((($l20 + $l27) & 0xFFFFFFFF));
$l59 = $t572;
$t573 = ($l59 > $l14);
if ($t573) { break 2; }
$t574 = ($l14 != $l14);
if ($t574) { break 2; }
$l70 = $l14;
$t575 = ($l59 != $l14);
if ($t575) { break 3; }
$l70 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l59))[1]))))[1];
break 3;
} while (false);
F48::run(1165322637, 545);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l70 = $l59;
} while (false);
__storeF64((($l20 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l70);
} while (false);
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l12 + 616) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t576 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t577 = !(($l15 ^ \PHP_INT_MIN) < ($t576 ^ \PHP_INT_MIN));
if ($t577) { break 1; }
do {
do {
do {
if (($addr = $l12 + 608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t578 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t579 = __loadI328U((($t578 + $l1) & 0xFFFFFFFF));
$t580 = ($t579 !== 1);
if ($t580) { break 1; }
if (($addr = $l12 + 640) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t581 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t582 = (($l15 ^ \PHP_INT_MIN) < ($t581 ^ \PHP_INT_MIN));
if ($t582) { break 2; }
F48::run(1165322637, 635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t583 = F1509::run($l3, 0);
$t584 = (($t583 & 1) === 0);
if ($t584) { break 10; }
$l13 = ((($l3 & 255) === 5)) ? $l14 : $l13;
break 2;
} while (false);
do {
if (($addr = $l12 + 632) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t585 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t586 = __loadF64((($t585 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l59 = $t586;
$t587 = ($l14 > $l59);
if ($t587) { break 1; }
$t588 = ($l59 != $l59);
if ($t588) { break 1; }
do {
$t589 = ($l14 == $l59);
if ($t589) { break 1; }
$l14 = $l59;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l59))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
$t590 = ($l13 < $l14);
if ($t590) { break 1; }
$t591 = ($l14 != $l14);
if ($t591) { break 1; }
do {
$t592 = ($l13 == $l14);
if ($t592) { break 1; }
$l13 = $l14;
break 2;
} while (false);
$l13 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
} while (false);
$t593 = !(($l15 ^ \PHP_INT_MIN) < ($l51 ^ \PHP_INT_MIN));
if ($t593) { break 2; }
do {
$l2 = ($l17 + $l1) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t594 = \ord($__bloodpdfEngineM[$addr]);
$t595 = $t594;
if ($t595) { break 1; }
$t596 = !(($l15 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN));
if ($t596) { break 5; }
$l2 = ($l52 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t597 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t597;
$t598 = ($l14 > $l13);
if ($t598) { break 6; }
$t599 = ($l13 != $l13);
if ($t599) { break 6; }
$l59 = $l13;
$t600 = ($l14 != $l13);
if ($t600) { break 7; }
$l59 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
break 7;
} while (false);
$t601 = !(($l15 ^ \PHP_INT_MIN) < ($l53 ^ \PHP_INT_MIN));
if ($t601) { break 3; }
__storeF64((($l52 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l13);
__storeI328($l2, 0);
break 7;
} while (false);
F48::run(1165322637, 618);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 647);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 651);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 666);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l59 = $l14;
} while (false);
__storeF64($l2, $l59);
} while (false);
$t602 = !(($l15 ^ \PHP_INT_MIN) < ($l44 ^ \PHP_INT_MIN));
if ($t602) { break 4; }
do {
$l2 = ($l43 + $l1) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t603 = \ord($__bloodpdfEngineM[$addr]);
$t604 = $t603;
if ($t604) { break 1; }
$t605 = !(($l15 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t605) { break 4; }
do {
$l1 = ($l40 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t606 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t606;
$t607 = ($l14 > $l13);
if ($t607) { break 1; }
$t608 = ($l13 != $l13);
if ($t608) { break 1; }
do {
$t609 = ($l14 == $l13);
if ($t609) { break 1; }
$l14 = $l13;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
__storeF64($l1, $l14);
break 2;
} while (false);
$t610 = !(($l15 ^ \PHP_INT_MIN) < ($l41 ^ \PHP_INT_MIN));
if ($t610) { break 5; }
__storeF64((($l40 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l13);
__storeI328($l2, 0);
} while (false);
$l19 = (\is_int($v64 = $l19 + 1) ? $v64 : __add64($l19, 1));
$l25 = ($l25 + 56) & 0xFFFFFFFF;
$l26 = ($l26 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1165322637, 690);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 671);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1165322637, 675);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1497::run(($l12 + 8) & 0xFFFFFFFF, $l1, $l2, $l25, 0, 0.0, ($l12 + 1104) & 0xFFFFFFFF, ($l12 + 1080) & 0xFFFFFFFF, $l26);
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t611 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t611;
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t612 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t612;
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t613 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F948::run(($l12 + 848) & 0xFFFFFFFF, $t613);
F948::run(($l12 + 824) & 0xFFFFFFFF, $l14);
F948::run(($l12 + 800) & 0xFFFFFFFF, $l13);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l25 = ($l25 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1165322637, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$l18 = ($l18 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1165322637, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l14);
__storeF64($l0, $l13);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$__bloodpdfEngineG0 = ($l12 + 1408) & 0xFFFFFFFF;
}
}
