<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F290 {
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
$t0 = __loadI64($l2 + 24);
$l5 = $t0;
__storeI64($l2 + 24, 0);
$t1 = __loadI64($l2 + 32);
$l6 = $t1;
__storeI64($l2 + 32, 0);
$t2 = __loadI64($l2 + 40);
$l7 = $t2;
__storeI64($l2 + 40, 0);
__storeI64($l4 + 2112, $l7);
__storeI64($l4 + 2104, $l6);
__storeI64($l4 + 2096, $l5);
F257::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 2096) & 0xFFFFFFFF);
$l8 = ((($l4 + 136) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t3 = __loadI328U($l4 + 136);
$t4 = $t3;
if ($t4) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 2408) & 0xFFFFFFFF, $l8, 792);
$t5 = __loadI64($l1 + 32);
$l7 = $t5;
$l8 = ($l7 & 0xFFFFFFFF);
$l9 = ($l8 + 14) & 0xFFFFFFFF;
$t6 = ($l9 < $l8);
if ($t6) { break 4; }
F65::run(($l4 + 112) & 0xFFFFFFFF, $l2);
$t7 = __loadI64($l4 + 128);
$l5 = $t7;
__storeI64($l4 + 2136, $l5);
$t8 = __loadI64($l4 + 120);
$l6 = $t8;
__storeI64($l4 + 2128, $l6);
$t9 = __loadI64($l4 + 112);
__storeI64($l4 + 2120, $t9);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l6;
do {
$t10 = ($l5 < 1);
if ($t10) { break 1; }
F64::run(($l4 + 2120) & 0xFFFFFFFF);
} while (false);
$l10 = (int)(($l6 === 0));
$t11 = $l10;
if ($t11) { break 2; }
F65::run(($l4 + 88) & 0xFFFFFFFF, $l2);
$t12 = __loadI64($l4 + 104);
__storeI64($l4 + 2160, $t12);
$t13 = __loadI64($l4 + 96);
__storeI64($l4 + 2152, $t13);
$t14 = __loadI64($l4 + 88);
__storeI64($l4 + 2144, $t14);
do {
$t15 = __loadI64($l2 + 16);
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
$t17 = __loadI64($l8 + 16);
__storeI64($l11 + 16, $t17);
$t18 = __loadI64($l8 + 8);
__storeI64($l11 + 8, $t18);
$t19 = __loadI64($l8);
__storeI64($l11, $t19);
do {
$t20 = __loadI64($l2 + 16);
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
$t22 = __loadI64($l2 + 16);
$t23 = ($t22 < 1);
if ($t23) { break 1; }
F64::run($l2);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
do {
$t24 = __loadI64($l4 + 2512);
$l5 = $t24;
$t25 = __loadI64($l4 + 2504);
$t26 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t25) === 0);
if ($t26) { break 1; }
$t27 = __loadI64($l4 + 2512);
$l5 = $t27;
__storeI64($l4 + 2160, $l5);
$t28 = __loadI64($l4 + 2504);
__storeI64($l4 + 2152, $t28);
$t29 = __loadI64($l4 + 2496);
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
$t32 = __loadI64($l4 + 2160);
__storeI64($l4 + 2400, $t32);
$t33 = __loadI64($l4 + 2152);
__storeI64($l4 + 2392, $t33);
$t34 = __loadI64($l4 + 2144);
__storeI64($l4 + 2384, $t34);
F291::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 2384) & 0xFFFFFFFF);
$l12 = 0;
__storeI32($l4 + 2364, 0);
$t35 = __loadI64($l4 + 80);
__storeI64($l4 + 2376, $t35);
$t36 = __loadI64($l4 + 72);
__storeI64($l4 + 2368, $t36);
$t37 = __loadI32($l4 + 64);
__storeI32($l4 + 2360, $t37);
do {
do {
$t38 = __loadI328U($l4 + 2416);
$t39 = (($t38 & 1) === 0);
if ($t39) { break 1; }
$l13 = 1;
break 2;
} while (false);
$l13 = 1;
$t40 = F292::run(($l4 + 2360) & 0xFFFFFFFF);
$t41 = $t40 & 1;
if ($t41) { break 1; }
$l13 = 0;
$t42 = F293::run(($l4 + 2360) & 0xFFFFFFFF);
$l12 = $t42;
} while (false);
do {
do {
$t43 = __loadI3216U($l2 + 56);
$l14 = $t43;
$t44 = ($l14 === 0);
if ($t44) { break 1; }
$t45 = ($l6 !== 0);
if ($t45) { break 2; }
$t46 = ($l14 !== 400);
if ($t46) { break 2; }
$t47 = __loadI3216U($l2 + 58);
$t48 = $t47 & 65535;
if ($t48) { break 2; }
} while (false);
$t49 = __loadI3216U($l4 + 3184);
$l14 = $t49;
} while (false);
$t50 = __loadI328U($l2 + 60);
$l11 = $t50;
$t51 = __loadI328U($l4 + 3190);
$l8 = $t51;
$l15 = 0;
__fill($__bloodpdfEngineM, ($l4 + 2232) & 0xFFFFFFFF, 0, 128);
F294::run(($l4 + 2232) & 0xFFFFFFFF, 0, 0);
$l5 = 0;
F75::run(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
$t52 = __loadI64($l4 + 56);
$l16 = $t52;
$t53 = __loadI32($l4 + 48);
$l17 = $t53;
__storeI3216($l17, 0);
$l18 = ($l11) ? $l11 : (($l8 & 1) ? 1 : $l11);
$l6 = 0;
$l19 = 0;
do {
$t54 = __loadI328U($l4 + 3192);
$t55 = ($t54 !== 1);
if ($t55) { break 1; }
$l5 = 9025;
$t56 = F295::run(9025, 2, 962019231);
$l15 = ($t56 & 0xFFFFFFFF);
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI3216($l8, 32768);
$l8 = ($l8 + 2) & 0xFFFFFFFF;
$l5 = __add64($l5, -1);
$t57 = ($l5 !== 0);
if ($t57) { continue 1; }
break;
}
$l6 = 256;
$t58 = F270::run(256, 8, 962019231);
$l19 = ($t58 & 0xFFFFFFFF);
$l5 = 9025;
} while (false);
$l3 = $l3 & 1;
$l8 = ($l1 + 24) & 0xFFFFFFFF;
$l12 = $l12 & 1;
$l10 = ($l10) ? $l18 : $l11;
F296::run(($l4 + 2168) & 0xFFFFFFFF, ($l4 + 2408) & 0xFFFFFFFF, $l7);
do {
$t59 = __loadI328U($l4 + 2168);
$l18 = $t59;
$t60 = ($l18 !== 1);
if ($t60) { break 1; }
$t61 = F74::run(($l1 + 48) & 0xFFFFFFFF, 56, 962019231);
__copy($__bloodpdfEngineM, $t61, ($l4 + 2176) & 0xFFFFFFFF, 56);
} while (false);
$t62 = __loadI3216U($l2 + 58);
$l11 = $t62;
F75::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 2, 962019231);
$t63 = __loadI64($l4 + 40);
$l7 = $t63;
$t64 = __loadI32($l4 + 32);
$l1 = $t64;
__storeI3216($l1, 65535);
F75::run(($l4 + 16) & 0xFFFFFFFF, 0, 0, 0, 4, 962019231);
$t65 = __loadI64($l4 + 24);
$l20 = $t65;
$t66 = __loadI32($l4 + 16);
$l21 = $t66;
__storeI32($l21, 0);
F75::run($l4, 0, 0, 0, 1, 962019231);
$t67 = __loadI64($l4 + 8);
$l22 = $t67;
$t68 = __loadI32($l4);
$l23 = $t68;
__storeI328($l23, 0);
$t69 = F270::run(128, 2, 962019231);
$l24 = $t69;
__fill($__bloodpdfEngineM, ($l4 + 1984) & 0xFFFFFFFF, 0, 57);
__fill($__bloodpdfEngineM, ($l4 + 1856) & 0xFFFFFFFF, 0, 128);
$t70 = __loadI64($l4 + 2376);
__storeI64($l4 + 2064, $t70);
$t71 = __loadI64($l4 + 2368);
__storeI64($l4 + 2056, $t71);
$t72 = __loadI64($l4 + 2360);
__storeI64($l4 + 2048, $t72);
$t73 = __loadI64($l4 + 2384);
__storeI64($l4 + 2072, $t73);
$t74 = __loadI64($l4 + 2392);
__storeI64($l4 + 2080, $t74);
$t75 = __loadI64($l4 + 2400);
__storeI64($l4 + 2088, $t75);
$t76 = __loadF64($l2 + 48);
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
