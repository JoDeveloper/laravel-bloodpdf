<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F287 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 3200) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t0;
__storeI64($l2 + 24, 0);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
__storeI64($l2 + 32, 0);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
__storeI64($l2 + 40, 0);
__storeI64($l4 + 2112, $l7);
__storeI64($l4 + 2104, $l6);
__storeI64($l4 + 2096, $l5);
F254::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 2096) & 0xFFFFFFFF);
$l8 = ((($l4 + 136) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
if (($addr = $l4 + 136) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3;
if ($t4) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 2408) & 0xFFFFFFFF, $l8, 792);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
$l8 = ($l7 & 0xFFFFFFFF);
$l9 = ($l8 + 14) & 0xFFFFFFFF;
$t6 = ($l9 < $l8);
if ($t6) { break 4; }
F65::run(($l4 + 112) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
__storeI64($l4 + 2136, $l5);
if (($addr = $l4 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
__storeI64($l4 + 2128, $l6);
if (($addr = $l4 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2120, $t9);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
do {
$t10 = ($l5 < 1);
if ($t10) { break 1; }
F64::run(($l4 + 2120) & 0xFFFFFFFF);
} while (false);
$l10 = (int)(($l6 === 0));
$t11 = $l10;
if ($t11) { break 2; }
F65::run(($l4 + 88) & 0xFFFFFFFF, $l2);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2160, $t12);
if (($addr = $l4 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2152, $t13);
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2144, $t14);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run($l2);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
break 3;
} while (false);
$l11 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 16, $t17);
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11 + 8, $t18);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l11, $t19);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run($l2);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
__storeI328($l0, 1);
break 4;
} while (false);
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run($l2);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
if (($addr = $l4 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t24;
if (($addr = $l4 + 2504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = (((($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t25) === 0);
if ($t26) { break 1; }
if (($addr = $l4 + 2512) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t27;
__storeI64($l4 + 2160, $l5);
if (($addr = $l4 + 2504) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2152, $t28);
if (($addr = $l4 + 2496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2144, $t29);
do {
$t30 = ($l5 > 0);
if ($t30) { break 1; }
$t31 = ($l5 !== -5764607523034234880);
if ($t31) { break 3; }
} while (false);
F73::run(($l4 + 2144) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l4 + 2160, 0);
__storeI64($l4 + 2152, 10);
__storeI32($l4 + 2148, 0);
__storeI32($l4 + 2144, 1057012);
} while (false);
if (($addr = $l4 + 2160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2400, $t32);
if (($addr = $l4 + 2152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2392, $t33);
if (($addr = $l4 + 2144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2384, $t34);
F288::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 2384) & 0xFFFFFFFF);
$l12 = 0;
__storeI32($l4 + 2364, 0);
if (($addr = $l4 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2376, $t35);
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2368, $t36);
if (($addr = $l4 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l4 + 2360, $t37);
do {
do {
if (($addr = $l4 + 2416) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = (($t38 & 1) === 0);
if ($t39) { break 1; }
$l13 = 1;
break 2;
} while (false);
$l13 = 1;
$t40 = F289::run(($l4 + 2360) & 0xFFFFFFFF);
$t41 = $t40 & 1;
if ($t41) { break 1; }
$l13 = 0;
$t42 = F290::run(($l4 + 2360) & 0xFFFFFFFF);
$l12 = $t42;
} while (false);
do {
do {
if (($addr = $l2 + 56) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l14 = $t43;
$t44 = ($l14 === 0);
if ($t44) { break 1; }
$t45 = ($l6 !== 0);
if ($t45) { break 2; }
$t46 = ($l14 !== 400);
if ($t46) { break 2; }
if (($addr = $l2 + 58) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t48 = $t47 & 65535;
if ($t48) { break 2; }
} while (false);
if (($addr = $l4 + 3184) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l14 = $t49;
} while (false);
if (($addr = $l2 + 60) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t50 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t50;
if (($addr = $l4 + 3190) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t51 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t51;
$l15 = 0;
__fill($__bloodpdfEngineM, ($l4 + 2232) & 0xFFFFFFFF, 0, 128);
F291::run(($l4 + 2232) & 0xFFFFFFFF, 0, 0);
$l5 = 0;
F75::run(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t52;
if (($addr = $l4 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l17 = $t53;
__storeI3216($l17, 0);
$l18 = ($l11) ? $l11 : (($l8 & 1) ? 1 : $l11);
$l6 = 0;
$l19 = 0;
do {
if (($addr = $l4 + 3192) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t54 = \ord($__bloodpdfEngineM[$addr]);
$t55 = ($t54 !== 1);
if ($t55) { break 1; }
$l5 = 9025;
$t56 = F292::run(9025, 2, 962019231);
$l15 = ($t56 & 0xFFFFFFFF);
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI3216($l8, 32768);
$l8 = ($l8 + 2) & 0xFFFFFFFF;
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$t57 = ($l5 !== 0);
if ($t57) { continue 1; }
break;
}
$l6 = 256;
$t58 = F267::run(256, 8, 962019231);
$l19 = ($t58 & 0xFFFFFFFF);
$l5 = 9025;
} while (false);
$l3 = $l3 & 1;
$l8 = ($l1 + 24) & 0xFFFFFFFF;
$l12 = $l12 & 1;
$l10 = ($l10) ? $l18 : $l11;
F293::run(($l4 + 2168) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, $l7);
do {
if (($addr = $l4 + 2168) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t59 = \ord($__bloodpdfEngineM[$addr]);
$l18 = $t59;
$t60 = ($l18 !== 1);
if ($t60) { break 1; }
$t61 = F74::run(($l1 + 48) & 0xFFFFFFFF, 56, 962019231);
__copy($__bloodpdfEngineM, $t61, ($l4 + 2176) & 0xFFFFFFFF, 56);
} while (false);
if (($addr = $l2 + 58) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t62 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l11 = $t62;
F75::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
if (($addr = $l4 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t63 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t63;
if (($addr = $l4 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t64 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t64;
__storeI3216($l1, 65535);
F75::run(($l4 + 16) & 0xFFFFFFFF, 0, 0, 0, 4, 962019231);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t65 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l20 = $t65;
if (($addr = $l4 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t66 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t66;
__storeI32($l21, 0);
F75::run($l4, 0, 0, 0, 1, 962019231);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t67 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l22 = $t67;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t68 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l23 = $t68;
__storeI328($l23, 0);
$t69 = F267::run(128, 2, 962019231);
$l24 = $t69;
__fill($__bloodpdfEngineM, ($l4 + 1984) & 0xFFFFFFFF, 0, 57);
__fill($__bloodpdfEngineM, ($l4 + 1856) & 0xFFFFFFFF, 0, 128);
if (($addr = $l4 + 2376) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t70 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2064, $t70);
if (($addr = $l4 + 2368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t71 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2056, $t71);
if (($addr = $l4 + 2360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t72 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2048, $t72);
if (($addr = $l4 + 2384) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t73 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2072, $t73);
if (($addr = $l4 + 2392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t74 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2080, $t74);
if (($addr = $l4 + 2400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t75 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l4 + 2088, $t75);
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t76 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l25 = $t76;
__copy($__bloodpdfEngineM, ($l4 + 936) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, 792);
__copy($__bloodpdfEngineM, ((($l4 + 936) & 0xFFFFFFFF) + 792) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, 128);
$t77 = F74::run($l8, 1624, 962019231);
$l8 = $t77;
__copy($__bloodpdfEngineM, $l8, ($l4 + 936) & 0xFFFFFFFF, 1160);
__storeI64($l8 + 1224, $l20);
__storeI64($l8 + 1216, 1);
__storeI32($l8 + 1212, 0);
__storeI32($l8 + 1208, $l21);
__storeI64($l8 + 1200, $l7);
__storeI64($l8 + 1192, 1);
__storeI32($l8 + 1188, 0);
__storeI32($l8 + 1184, $l1);
__storeI64($l8 + 1176, $l16);
__storeI64($l8 + 1168, 1);
__storeI32($l8 + 1164, 0);
__storeI32($l8 + 1160, $l17);
__fill($__bloodpdfEngineM, ($l8 + 1232) & 0xFFFFFFFF, 0, 120);
__storeI64($l8 + 1400, 0);
__storeI64($l8 + 1392, 128);
__storeI64($l8 + 1384, 128);
__storeI32($l8 + 1380, 0);
__storeI6432($l8 + 1376, $l24);
__storeI64($l8 + 1368, $l22);
__storeI64($l8 + 1360, 1);
__storeI32($l8 + 1356, 0);
__storeI32($l8 + 1352, $l23);
__storeI64($l8 + 1408, 0);
__storeI64($l8 + 1416, 0);
__storeI64($l8 + 1464, $l6);
__storeI64($l8 + 1456, $l6);
__storeI32($l8 + 1452, 0);
__storeI32($l8 + 1448, $l19);
__storeI64($l8 + 1440, $l5);
__storeI64($l8 + 1432, $l5);
__storeI32($l8 + 1428, 0);
__storeI32($l8 + 1424, $l15);
__fill($__bloodpdfEngineM, ($l8 + 1472) & 0xFFFFFFFF, 0, 120);
__storeI328($l8 + 1616, 0);
__storeI328($l8 + 1615, $l3);
__storeI328($l8 + 1614, $l12);
__storeI328($l8 + 1613, $l13);
__storeI328($l8 + 1612, $l10);
__storeI3216($l8 + 1610, 0);
__storeI328($l8 + 1609, $l18);
__storeI328($l8 + 1608, 0);
$l2 = $l14 & 65535;
__storeI3216($l8 + 1606, (($l11 > $l2)) ? $l11 : $l2);
__storeI3216($l8 + 1604, $l14);
__storeI32($l8 + 1600, $l9);
__storeF64($l8 + 1592, $l25);
__storeI32($l0 + 8, $l9);
__storeI328($l0, 0);
break 2;
} while (false);
F45::run(481009615, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3200) & 0xFFFFFFFF;
}
}
