<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2217 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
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
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 1536) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
__storeI64($l12 + 320, 0);
__storeI64($l12 + 312, 0);
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, 0);
__storeI64($l12 + 264, 0);
__storeI64($l12 + 272, 0);
__storeI64($l12 + 280, 0);
__storeI64($l12 + 288, 0);
__storeI64($l12 + 232, 0);
__storeI64($l12 + 240, 0);
__storeI64($l12 + 248, 0);
__storeI64($l12 + 256, 0);
__storeI64($l12 + 200, 0);
__storeI64($l12 + 208, 0);
__storeI64($l12 + 216, 0);
__storeI64($l12 + 224, 0);
do {
$t0 = ($l9 >= 13);
if ($t0) { break 1; }
if (($addr = $l6 + 440) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t1;
F1893::run(($l12 + 160) & 0xFFFFFFFF, $l0, $l1, 1231936, 3.0, $l13);
if (($addr = $l12 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t2;
if (($addr = $l12 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t3;
F1893::run(($l12 + 144) & 0xFFFFFFFF, $l0, $l1, 1232008, 3.0, $l13);
$l14 = (($l15 === 0)) ? (3.0) : $l14;
$t4 = ($l14 <= (0.0));
if ($t4) { break 1; }
if (($addr = $l12 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = (($t6 === 0)) ? (3.0) : $t5;
$t7 = ($l16 <= (0.0));
if ($t7) { break 1; }
F2206::run(($l12 + 120) & 0xFFFFFFFF, $l0, $l1, 1232032, 1232056);
$l17 = 0;
__storeI32($l12 + 1396, 0);
if (($addr = $l12 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t8;
__storeI64($l12 + 1408, $l15);
if (($addr = $l12 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t9;
__storeI64($l12 + 1400, $l18);
if (($addr = $l12 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t10;
__storeI32($l12 + 1392, $l19);
do {
$l20 = (int)(($l15 < -6917529027641081856));
$t11 = ((($l20) ? (((($l15 >> 56) & 255)) & 31) : $l18) !== 14);
if ($t11) { break 1; }
$t12 = F21::run(($l20) ? (($l12 + 1392) & 0xFFFFFFFF) : $l19, 1057747, 14);
$l17 = (int)(($t12 === 0));
} while (false);
do {
$t13 = ($l15 < 1);
if ($t13) { break 1; }
F64::run(($l12 + 1392) & 0xFFFFFFFF);
} while (false);
do {
do {
$t14 = ($l17 === 0);
if ($t14) { break 1; }
$l21 = 1.0;
break 2;
} while (false);
if (($addr = $l6 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t15;
$t16 = ($l21 <= (0.0));
if ($t16) { break 2; }
} while (false);
F1895::run(($l12 + 296) & 0xFFFFFFFF, $l0, $l1, 1232200);
do {
do {
if (($addr = $l12 + 296) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = $t17;
if ($t18) { break 1; }
$l17 = 0;
$l19 = 1088553;
$l15 = 1;
$l18 = 0;
break 2;
} while (false);
if (($addr = $l12 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t19;
if (($addr = $l12 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t20;
if (($addr = $l12 + 308) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t21;
if (($addr = $l12 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l19 = $t22;
} while (false);
__storeI64($l12 + 320, 0);
__storeI64($l12 + 312, 0);
__storeI64($l12 + 304, 0);
__storeI64($l12 + 296, 0);
__storeI64($l12 + 1384, $l18);
__storeI64($l12 + 1376, $l15);
__storeI32($l12 + 1372, $l17);
__storeI32($l12 + 1368, $l19);
F65::run(($l12 + 96) & 0xFFFFFFFF, ($l12 + 1368) & 0xFFFFFFFF);
if (($addr = $l12 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t23;
__storeI64($l12 + 1480, $l22);
if (($addr = $l12 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1472, $t24);
if (($addr = $l12 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1464, $t25);
F1744::run(($l12 + 72) & 0xFFFFFFFF, ($l12 + 1464) & 0xFFFFFFFF);
if (($addr = $l12 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t26;
if (($addr = $l12 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t27;
if (($addr = $l12 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t28;
do {
$t29 = ($l22 < 1);
if ($t29) { break 1; }
F64::run(($l12 + 1464) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 1284, 0);
__storeI64($l12 + 1296, $l15);
__storeI64($l12 + 1288, $l18);
__storeI32($l12 + 1280, $l17);
$l19 = (int)(($l15 < -6917529027641081856));
$l17 = ($l19) ? (($l12 + 1280) & 0xFFFFFFFF) : $l17;
do {
do {
do {
$l18 = ($l19) ? (((($l15 >> 56) & 255)) & 31) : $l18;
$t30 = ($l18 === 18);
if ($t30) { break 1; }
$t31 = ($l18 !== 4);
if ($t31) { break 2; }
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t33 = ($t32 !== 1869903201);
if ($t33) { break 2; }
do {
$t34 = ($l15 < 1);
if ($t34) { break 1; }
F64::run(($l12 + 1280) & 0xFFFFFFFF);
} while (false);
$l4 = $l4 * (57.29577951308232);
break 3;
} while (false);
$t35 = F21::run($l17, 1057770, 18);
$t36 = $t35;
if ($t36) { break 1; }
do {
$t37 = ($l15 < 1);
if ($t37) { break 1; }
F64::run(($l12 + 1280) & 0xFFFFFFFF);
} while (false);
$l4 = (($l5 & 1) ? ($l4 + (3.141592653589793)) : $l4) * (57.29577951308232);
break 2;
} while (false);
F1885::run(($l12 + 1512) & 0xFFFFFFFF, ($l12 + 1280) & 0xFFFFFFFF, 0);
do {
if (($addr = $l12 + 1512) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = ($t38 === 1);
if ($t39) { break 1; }
$l4 = 0.0;
$t40 = ($l15 < 1);
if ($t40) { break 2; }
F64::run(($l12 + 1280) & 0xFFFFFFFF);
break 2;
} while (false);
if (($addr = $l12 + 1528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t41;
if (($addr = $l12 + 1520) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t42;
__storeI32($l12 + 1420, 0);
__storeI32($l12 + 1416, $l17);
__storeI64($l12 + 1432, (($l15 === 0)) ? 0 : -5764607523034234880);
__storeI64($l12 + 1424, $l18);
do {
$t43 = !(($l18 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN));
if ($t43) { break 1; }
F48::run(1166430868, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F521::run(($l12 + 48) & 0xFFFFFFFF, ($l12 + 1416) & 0xFFFFFFFF, $l22, $l18, 1, 2332861737);
if (($addr = $l12 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1456, $t44);
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1448, $t45);
if (($addr = $l12 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l12 + 1440, $t46);
F65::run(($l12 + 24) & 0xFFFFFFFF, ($l12 + 1440) & 0xFFFFFFFF);
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t47;
if (($addr = $l12 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t48;
if (($addr = $l12 + 28) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t49;
if (($addr = $l12 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t50;
do {
if (($addr = $l12 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F64::run(($l12 + 1280) & 0xFFFFFFFF);
} while (false);
__storeI32($l12 + 1492, $l17);
__storeI32($l12 + 1488, $l5);
__storeI64($l12 + 1504, $l15);
__storeI64($l12 + 1496, $l18);
$l17 = 0;
do {
$l18 = __add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l18), -3);
$t53 = ((1 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN));
if ($t53) { break 1; }
do {
do {
$t54 = ($l18 & 0xFFFFFFFF);
if ($t54 === 0) { break 1; } elseif ($t54 === 1) { break 2; } else { break 1; }
} while (false);
$t55 = F21::run((($l15 < -6917529027641081856)) ? (($l12 + 1488) & 0xFFFFFFFF) : $l5, 1059863, 3);
$t56 = $t55;
if ($t56) { break 2; }
do {
$t57 = ($l15 < 1);
if ($t57) { break 1; }
F64::run(($l12 + 1488) & 0xFFFFFFFF);
} while (false);
$l4 = $l4 * (57.29577951308232);
break 3;
} while (false);
do {
$l5 = (($l15 < -6917529027641081856)) ? (($l12 + 1488) & 0xFFFFFFFF) : $l5;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t59 = ($t58 !== 1684107879);
if ($t59) { break 1; }
do {
$t60 = ($l15 < 1);
if ($t60) { break 1; }
F64::run(($l12 + 1488) & 0xFFFFFFFF);
} while (false);
$l4 = $l4 * (0.9);
break 3;
} while (false);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = (int)(($t61 === 1852994932));
} while (false);
do {
$t62 = ($l15 < 1);
if ($t62) { break 1; }
F64::run(($l12 + 1488) & 0xFFFFFFFF);
} while (false);
$l4 = ($l17) ? ($l4 * (360.0)) : $l4;
} while (false);
do {
if (($addr = $l12 + 1384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F64::run(($l12 + 1368) & 0xFFFFFFFF);
} while (false);
$l23 = $l16 * $l21;
$l24 = $l14 * $l21;
F1887::run(($l12 + 8) & 0xFFFFFFFF, $l4 * (0.017453292519943295));
$l15 = 0;
__storeI64($l12 + 1352, 0);
__storeI64($l12 + 1360, 0);
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t65;
__storeF64($l12 + 1344, $l4);
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t66;
__storeF64($l12 + 1328, $l25);
__storeF64($l12 + 1320, $l4);
__storeF64($l12 + 1336, -$l25);
F1978::run(($l12 + 1280) & 0xFFFFFFFF, $l0, $l1);
do {
do {
do {
do {
if (($addr = $l12 + 1280) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t67 = \ord($__bloodpdfEngineM[$addr]);
$t68 = ($t67 !== 1);
if ($t68) { break 1; }
if (($addr = $l12 + 1312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t69 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t69;
if (($addr = $l12 + 1304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t70;
if (($addr = $l12 + 1296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t71;
if (($addr = $l12 + 1288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t72;
F1895::run(($l12 + 264) & 0xFFFFFFFF, $l0, $l1, 1232080);
if (($addr = $l12 + 264) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t73 = \ord($__bloodpdfEngineM[$addr]);
$t74 = $t73;
if ($t74) { break 2; }
$l18 = 13;
$l5 = 0;
$l17 = 1052020;
break 3;
} while (false);
__fill($__bloodpdfEngineM, ($l12 + 1200) & 0xFFFFFFFF, 0, 40);
__storeF64($l12 + 1216, $l21);
__storeF64($l12 + 1192, $l21);
break 3;
} while (false);
if (($addr = $l12 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t75;
if (($addr = $l12 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t76;
if (($addr = $l12 + 276) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t77 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t77;
if (($addr = $l12 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t78 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t78;
} while (false);
__storeI64($l12 + 1264, $l18);
__storeI32($l12 + 1260, $l5);
__storeI32($l12 + 1256, $l17);
__storeI64($l12 + 520, 0);
__storeI64($l12 + 528, 0);
__storeF64($l12 + 544, $l23);
__storeF64($l12 + 536, $l24);
__storeI64($l12 + 1272, $l15);
F2198::run(($l12 + 1192) & 0xFFFFFFFF, $l21, $l4, $l14, $l16, ($l12 + 520) & 0xFFFFFFFF, ($l12 + 1256) & 0xFFFFFFFF);
$t79 = ($l15 < 1);
if ($t79) { break 1; }
F64::run(($l12 + 1256) & 0xFFFFFFFF);
} while (false);
__storeF64($l12 + 1248, $l16);
__storeF64($l12 + 1240, $l14);
F1895::run(($l12 + 232) & 0xFFFFFFFF, $l0, $l1, 1232104);
do {
do {
if (($addr = $l12 + 232) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t80 = \ord($__bloodpdfEngineM[$addr]);
$t81 = $t80;
if ($t81) { break 1; }
$l15 = 0;
$l5 = 0;
$l17 = 1088553;
$l18 = 1;
break 2;
} while (false);
if (($addr = $l12 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t82 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t82;
if (($addr = $l12 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t83 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t83;
if (($addr = $l12 + 244) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t84 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t84;
if (($addr = $l12 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t85 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t85;
} while (false);
__storeI64($l12 + 504, $l18);
__storeI32($l12 + 500, $l5);
__storeI32($l12 + 496, $l17);
__storeI64($l12 + 512, $l15);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t86 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t86;
$t87 = F2218::run(($l12 + 496) & 0xFFFFFFFF, $l14, $l13, 1245288, 1246176, $l21);
$l4 = $t87;
do {
$t88 = ($l15 < 1);
if ($t88) { break 1; }
F64::run(($l12 + 496) & 0xFFFFFFFF);
} while (false);
F1895::run(($l12 + 200) & 0xFFFFFFFF, $l0, $l1, 1231696);
do {
do {
if (($addr = $l12 + 200) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t89 = \ord($__bloodpdfEngineM[$addr]);
$t90 = $t89;
if ($t90) { break 1; }
$l15 = 0;
$l5 = 0;
$l17 = 1088553;
$l18 = 1;
break 2;
} while (false);
if (($addr = $l12 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t91 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t91;
if (($addr = $l12 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t92 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l18 = $t92;
if (($addr = $l12 + 212) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t93 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t93;
if (($addr = $l12 + 208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t94 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t94;
} while (false);
__storeI64($l12 + 480, $l18);
__storeI32($l12 + 476, $l5);
__storeI32($l12 + 472, $l17);
__storeI64($l12 + 488, $l15);
$t95 = F2218::run(($l12 + 472) & 0xFFFFFFFF, $l16, $l13, 1246560, 1245024, $l21);
$l13 = $t95;
do {
$t96 = ($l15 < 1);
if ($t96) { break 1; }
F64::run(($l12 + 472) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 384, 0);
__storeI64($l12 + 376, 4607182418800017408);
__storeI64($l12 + 392, 0);
__storeF64($l12 + 416, $l3);
__storeF64($l12 + 408, $l2);
__storeI64($l12 + 400, 4607182418800017408);
__storeI64($l12 + 432, 0);
__storeI64($l12 + 424, 4607182418800017408);
__storeI64($l12 + 440, 0);
__storeI64($l12 + 448, 4607182418800017408);
if (($addr = $l12 + 1232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t97 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 1200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t98 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 1216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t99 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 464, -($t97 + (($l4 * $t98) + ($l13 * $t99))));
if (($addr = $l12 + 1224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t100 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 1192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t101 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l12 + 1208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t102 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 456, -($t100 + (($l4 * $t101) + ($l13 * $t102))));
F1429::run(($l12 + 328) & 0xFFFFFFFF, ($l12 + 1320) & 0xFFFFFFFF, ($l12 + 424) & 0xFFFFFFFF);
F1429::run(($l12 + 1144) & 0xFFFFFFFF, ($l12 + 376) & 0xFFFFFFFF, ($l12 + 328) & 0xFFFFFFFF);
F1429::run(($l12 + 1096) & 0xFFFFFFFF, $l6, ($l12 + 1144) & 0xFFFFFFFF);
F1429::run(($l12 + 1048) & 0xFFFFFFFF, ($l12 + 1096) & 0xFFFFFFFF, ($l12 + 1192) & 0xFFFFFFFF);
if (($addr = $l6 + 474) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t103 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1566::run(($l12 + 552) & 0xFFFFFFFF, ($l12 + 1048) & 0xFFFFFFFF, $t103);
F1979::run(($l12 + 552) & 0xFFFFFFFF, $l0, $l1, $l14, $l16, $l8, 0);
do {
if (($addr = $l12 + 848) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t104 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t105 = ($t104 < 1);
if ($t105) { break 1; }
F64::run(($l12 + 832) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 836, 0);
__storeI32($l12 + 832, 1097352);
__storeI64($l12 + 844, 0);
__storeI32($l12 + 852, 0);
do {
if (($addr = $l12 + 872) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t106 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t107 = ($t106 < 1);
if ($t107) { break 1; }
F64::run(($l12 + 856) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 860, 0);
__storeI32($l12 + 856, 1097352);
__storeI64($l12 + 868, 0);
__storeI32($l12 + 876, 0);
do {
if (($addr = $l12 + 896) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t108 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t109 = ($t108 < 1);
if ($t109) { break 1; }
F64::run(($l12 + 880) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 884, 0);
__storeI32($l12 + 880, 1097352);
__storeI64($l12 + 892, 0);
__storeI32($l12 + 900, 0);
do {
if (($addr = $l12 + 1038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t110 = \ord($__bloodpdfEngineM[$addr]);
$t111 = $t110;
if ($t111) { break 1; }
if (($addr = $l12 + 968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t112 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t112;
$t113 = ($l13 <= (0.0));
if ($t113) { break 1; }
do {
if (($addr = $l6 + 416) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t114 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l13 * $t114;
$t115 = (((int)(($l13 < (0.999)))) === 0);
if ($t115) { break 1; }
F1833::run($l11, $l13);
} while (false);
do {
do {
if (($addr = $l12 + 1039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t116 = \ord($__bloodpdfEngineM[$addr]);
$t117 = $t116;
if ($t117) { break 1; }
F2208::run(($l12 + 176) & 0xFFFFFFFF, 0.0, 0.0, $l24, $l23, ($l12 + 1096) & 0xFFFFFFFF);
F1842::run($l11, ($l12 + 176) & 0xFFFFFFFF, 0);
F2200::run($l0, $l1, ($l12 + 552) & 0xFFFFFFFF, $l14, $l16, $l7, $l8, ($l9 + 1) & 0xFFFFFFFF, $l10, $l11);
F1569::run(($l12 + 552) & 0xFFFFFFFF);
F1409::run($l11);
break 2;
} while (false);
F2200::run($l0, $l1, ($l12 + 552) & 0xFFFFFFFF, $l14, $l16, $l7, $l8, ($l9 + 1) & 0xFFFFFFFF, $l10, $l11);
F1569::run(($l12 + 552) & 0xFFFFFFFF);
} while (false);
$t118 = (((int)(($l13 < (0.999)))) === 0);
if ($t118) { break 2; }
F1839::run($l11);
break 2;
} while (false);
F1569::run(($l12 + 552) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 1536) & 0xFFFFFFFF;
}
}
