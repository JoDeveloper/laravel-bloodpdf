<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F510 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0;
$l6 = ($__bloodpdfEngineG0 - 1760) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
F138::run(($l6 + 432) & 0xFFFFFFFF, 0, 0, 0, 4, $l3, 0, 1055508785);
$t1 = __loadI64($l6 + 448);
$l7 = $t1;
$t2 = __loadI32($l6 + 432);
$l8 = $t2;
F138::run(($l6 + 408) & 0xFFFFFFFF, 0, 0, 0, 4, $l3, 0, 1055508785);
$t3 = __loadI32($l6 + 408);
$l9 = $t3;
$t4 = __loadI64($l6 + 424);
$l10 = $t4;
} while (false);
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t5 = ($l11 === $l3);
if ($t5) { break 1; }
do {
do {
$l12 = ($l11 & 0xFFFFFFFF);
$l13 = ($l2 + (__mul32($l12, 192))) & 0xFFFFFFFF;
$t6 = __loadI328U($l13 + 188);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = __loadI64((($l13 + 96) & 0xFFFFFFFF));
$l14 = $t8;
$t9 = ($l14 !== 0);
if ($t9) { break 2; }
} while (false);
do {
do {
$t10 = __loadI64((($l13 + 80) & 0xFFFFFFFF));
$l14 = $t10;
$t11 = __loadI64((($l13 + 72) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
$l16 = ($l15) ? ((__shru64($l14, 56)) & 31) : $t11;
$t12 = ($l16 === 0);
if ($t12) { break 1; }
__storeI64($l6 + 1424, $l16);
__storeI32($l6 + 1420, 0);
$l17 = (int)(($l14 === 0));
__storeI64($l6 + 1432, ($l17) ? 0 : -5764607523034234880);
$t13 = __loadI32($l13 + 64);
__storeI32($l6 + 1416, ($l15) ? (($l13 + 64) & 0xFFFFFFFF) : $t13);
$t14 = $l17;
if ($t14) { break 2; }
F179::run(($l6 + 1416) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t15 = __loadI64((($l13 + 56) & 0xFFFFFFFF));
$l14 = $t15;
$t16 = __loadI64((($l13 + 48) & 0xFFFFFFFF));
$l15 = (int)(($l14 < -6917529027641081856));
$l16 = ($l15) ? ((__shru64($l14, 56)) & 31) : $t16;
$t17 = ($l16 === 0);
if ($t17) { break 1; }
__storeI64($l6 + 1424, $l16);
__storeI32($l6 + 1420, 0);
$l17 = (int)(($l14 === 0));
__storeI64($l6 + 1432, ($l17) ? 0 : -5764607523034234880);
$t18 = __loadI32($l13 + 40);
__storeI32($l6 + 1416, ($l15) ? (($l13 + 40) & 0xFFFFFFFF) : $t18);
$t19 = $l17;
if ($t19) { break 2; }
F179::run(($l6 + 1416) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l6 + 1432, 0);
__storeI64($l6 + 1424, 9);
__storeI32($l6 + 1420, 0);
__storeI32($l6 + 1416, 272493);
} while (false);
$t20 = __loadI64($l6 + 1432);
__storeI64($l6 + 1480, $t20);
$t21 = __loadI64($l6 + 1424);
__storeI64($l6 + 1472, $t21);
$t22 = __loadI64($l6 + 1416);
__storeI64($l6 + 1464, $t22);
__storeI64($l6 + 1272, 0);
__storeI64($l6 + 1280, 0);
__storeI64($l6 + 1288, 0);
__storeI64($l6 + 1296, 0);
__storeI64($l6 + 1552, 0);
__storeI64($l6 + 1544, 41);
__storeI32($l6 + 1540, 0);
__storeI32($l6 + 1536, 304211);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1536) & 0xFFFFFFFF);
F645::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1416) & 0xFFFFFFFF);
$t23 = __loadI32($l6 + 1464);
$t24 = __loadI64($l6 + 1480);
$l14 = $t24;
$l15 = (int)(($l14 < -6917529027641081856));
$l17 = ($l15) ? (($l6 + 1464) & 0xFFFFFFFF) : $t23;
do {
do {
do {
$t25 = __loadI64($l6 + 1472);
$l16 = ($l15) ? ((__shru64($l14, 56)) & 31) : $t25;
$t26 = ($l16 === 12);
if ($t26) { break 1; }
$l15 = 1;
$t27 = ($l16 !== 6);
if ($t27) { break 2; }
$t28 = F20::run($l17, 268211, 6);
$t29 = $t28;
if ($t29) { break 2; }
$t30 = ($l14 < 1);
if ($t30) { break 3; }
F61::run(($l6 + 1416) & 0xFFFFFFFF);
break 3;
} while (false);
$t31 = F20::run($l17, 265401, 12);
$l15 = (int)(($t31 !== 0));
} while (false);
do {
$t32 = ($l14 < 1);
if ($t32) { break 1; }
F61::run(($l6 + 1416) & 0xFFFFFFFF);
} while (false);
$t33 = ($l15 === 0);
if ($t33) { break 1; }
__storeI64($l6 + 1752, 0);
__storeI64($l6 + 1744, 27);
__storeI32($l6 + 1740, 0);
__storeI32($l6 + 1736, 269436);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1736) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1728, 0);
__storeI64($l6 + 1720, 3);
__storeI32($l6 + 1716, 0);
__storeI32($l6 + 1712, 278521);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1712) & 0xFFFFFFFF);
$t34 = __loadI64($l6 + 1296);
$l16 = $t34;
$t35 = __loadI64($l6 + 1280);
$l14 = $t35;
$t36 = __loadI32($l6 + 1272);
$l15 = $t36;
$t37 = __loadI64($l6 + 1288);
__storeI64($l6 + 1704, $t37);
__storeI32($l6 + 1688, $l15);
__storeI64($l6 + 1696, ($l15) ? ((__ltu64($l16, $l14)) ? $l16 : $l14) : $l14);
$t38 = F95::run($l1, ($l6 + 1688) & 0xFFFFFFFF);
$l15 = $t38;
break 3;
} while (false);
$t39 = __loadI328U($l1 + 497);
$l18 = $t39;
do {
do {
$t40 = __loadI64((($l13 + 56) & 0xFFFFFFFF));
$l16 = $t40;
$t41 = __loadI64((($l13 + 48) & 0xFFFFFFFF));
$l15 = (int)(($l16 < -6917529027641081856));
$l19 = ($l15) ? ((__shru64($l16, 56)) & 31) : $t41;
$t42 = ($l19 === 0);
if ($t42) { break 1; }
__storeI64($l6 + 1696, $l19);
__storeI32($l6 + 1692, 0);
$l17 = (int)(($l16 === 0));
__storeI64($l6 + 1704, ($l17) ? 0 : -5764607523034234880);
$t43 = __loadI32($l13 + 40);
__storeI32($l6 + 1688, ($l15) ? (($l13 + 40) & 0xFFFFFFFF) : $t43);
$t44 = $l17;
if ($t44) { break 2; }
F179::run(($l6 + 1688) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l6 + 1704, 0);
__storeI64($l6 + 1696, 15);
__storeI32($l6 + 1692, 0);
__storeI32($l6 + 1688, 264923);
} while (false);
$t45 = __loadI64($l6 + 1704);
__storeI64($l6 + 1752, $t45);
$t46 = __loadI64($l6 + 1696);
__storeI64($l6 + 1744, $t46);
$t47 = __loadI64($l6 + 1688);
__storeI64($l6 + 1736, $t47);
__storeI64($l6 + 1272, 0);
__storeI64($l6 + 1280, 0);
__storeI64($l6 + 1288, 0);
__storeI64($l6 + 1296, 0);
__storeI64($l6 + 1680, 0);
__storeI64($l6 + 1672, 9);
__storeI32($l6 + 1668, 0);
__storeI32($l6 + 1664, 306323);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1664) & 0xFFFFFFFF);
F93::run(($l6 + 1272) & 0xFFFFFFFF, $l14);
F120::run(($l6 + 392) & 0xFFFFFFFF, ($l6 + 1272) & 0xFFFFFFFF);
$t48 = __loadI32($l6 + 392);
$t49 = __loadI64($l6 + 400);
$t50 = __loadI32($l13 + 88);
$t51 = F523::run($l1, $t48, $t49, $t50, $l14, $l18);
$l20 = $t51;
F118::run(($l6 + 1272) & 0xFFFFFFFF);
$t52 = __loadI3216U($l13 + 14);
$t53 = __loadI3216U($l13 + 12);
$l15 = $t53;
$l15 = ($l15) ? $l15 : 1000;
$t54 = F646::run($t52, $l15);
$l16 = $t54;
$t55 = __loadI3216U($l13 + 16);
$t56 = F646::run($t55, $l15);
$l21 = $t56;
$l19 = $l16;
do {
$t57 = __loadI3216U($l13 + 20);
$l17 = $t57;
$t58 = ($l17 === 0);
if ($t58) { break 1; }
$t59 = F646::run($l17, $l15);
$l19 = $t59;
} while (false);
$t60 = __loadI3216U($l13 + 24);
$t61 = F646::run($t60, $l15);
$l22 = $t61;
$t62 = __loadI3216U($l13 + 26);
$t63 = F646::run($t62, $l15);
$l23 = $t63;
$t64 = __loadI3216U($l13 + 28);
$t65 = F646::run($t64, $l15);
$l24 = $t65;
$l14 = 0;
$t66 = __loadI3216U($l13 + 30);
$t67 = F646::run($t66, $l15);
$l25 = $t67;
__storeI64($l6 + 1464, 0);
__storeI64($l6 + 1472, 0);
__storeI64($l6 + 1480, 0);
__storeI64($l6 + 1488, 0);
__storeI64($l6 + 1656, 0);
__storeI64($l6 + 1648, 35);
$l15 = 0;
__storeI32($l6 + 1644, 0);
__storeI32($l6 + 1640, 305350);
$t68 = __loadI3216U($l13 + 32);
$l17 = $t68;
$t69 = __loadI32($l13 + 8);
$l26 = $t69;
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1640) & 0xFFFFFFFF);
F645::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1688) & 0xFFFFFFFF);
__storeI64($l6 + 1632, 0);
__storeI64($l6 + 1624, 8);
__storeI32($l6 + 1620, 0);
__storeI32($l6 + 1616, 304566);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1616) & 0xFFFFFFFF);
F93::run(($l6 + 1464) & 0xFFFFFFFF, (($l26) ? $l26 : 32));
__storeI64($l6 + 1608, 0);
__storeI64($l6 + 1600, 12);
__storeI32($l6 + 1596, 0);
__storeI32($l6 + 1592, 272789);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1592) & 0xFFFFFFFF);
F647::run(($l6 + 1464) & 0xFFFFFFFF, $l22);
F88::run(($l6 + 1464) & 0xFFFFFFFF, 32);
F647::run(($l6 + 1464) & 0xFFFFFFFF, $l23);
F88::run(($l6 + 1464) & 0xFFFFFFFF, 32);
F647::run(($l6 + 1464) & 0xFFFFFFFF, $l24);
F88::run(($l6 + 1464) & 0xFFFFFFFF, 32);
F647::run(($l6 + 1464) & 0xFFFFFFFF, $l25);
__storeI64($l6 + 1584, 0);
__storeI64($l6 + 1576, 15);
__storeI32($l6 + 1572, 0);
__storeI32($l6 + 1568, 305581);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1568) & 0xFFFFFFFF);
$t70 = __loadF64($l13);
F94::run(($l6 + 1464) & 0xFFFFFFFF, $t70);
__storeI64($l6 + 1528, 0);
__storeI64($l6 + 1520, 9);
__storeI32($l6 + 1516, 0);
__storeI32($l6 + 1512, 304395);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1512) & 0xFFFFFFFF);
F647::run(($l6 + 1464) & 0xFFFFFFFF, $l16);
__storeI64($l6 + 1264, 0);
__storeI64($l6 + 1256, 10);
__storeI32($l6 + 1252, 0);
__storeI32($l6 + 1248, 304384);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1248) & 0xFFFFFFFF);
F647::run(($l6 + 1464) & 0xFFFFFFFF, $l21);
__storeI64($l6 + 1240, 0);
__storeI64($l6 + 1232, 12);
__storeI32($l6 + 1228, 0);
__storeI32($l6 + 1224, 304412);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1224) & 0xFFFFFFFF);
F647::run(($l6 + 1464) & 0xFFFFFFFF, $l19);
__storeI64($l6 + 1216, 0);
__storeI64($l6 + 1208, 8);
__storeI32($l6 + 1204, 0);
__storeI32($l6 + 1200, 305856);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1200) & 0xFFFFFFFF);
F647::run(($l6 + 1464) & 0xFFFFFFFF, __s16(((($l17) ? $l17 : 80)) & 65535));
__storeI64($l6 + 1192, 0);
__storeI64($l6 + 1184, 12);
__storeI32($l6 + 1180, 0);
__storeI32($l6 + 1176, 306310);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1176) & 0xFFFFFFFF);
F93::run(($l6 + 1464) & 0xFFFFFFFF, $l20);
__storeI64($l6 + 1168, 0);
__storeI64($l6 + 1160, 7);
__storeI32($l6 + 1156, 0);
__storeI32($l6 + 1152, 278353);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1152) & 0xFFFFFFFF);
$t71 = __loadI64($l6 + 1488);
$l19 = $t71;
$t72 = __loadI64($l6 + 1472);
$l16 = $t72;
$t73 = __loadI32($l6 + 1464);
$l17 = $t73;
$t74 = __loadI64($l6 + 1480);
__storeI64($l6 + 1432, $t74);
__storeI32($l6 + 1416, $l17);
__storeI64($l6 + 1424, ($l17) ? ((__ltu64($l19, $l16)) ? $l19 : $l16) : $l16);
$t75 = F95::run($l1, ($l6 + 1416) & 0xFFFFFFFF);
$l27 = $t75;
$t76 = __loadI32($l13 + 112);
$l17 = $t76;
$l21 = 0;
$l20 = 0;
do {
$t77 = __loadI64($l13 + 120);
$l16 = $t77;
$l28 = (int)(($l16 === 0));
$t78 = $l28;
if ($t78) { break 1; }
F138::run(($l6 + 368) & 0xFFFFFFFF, 0, 0, 0, 4, $l16, 0, 2365085623);
$t79 = __loadI32($l6 + 368);
$l20 = $t79;
$t80 = __loadI64($l6 + 384);
$l21 = $t80;
} while (false);
$l26 = ($l28) ? 437376 : $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t81 = ($l16 !== $l14);
if ($t81) { break 1; }
$l19 = 1;
$l22 = (__ltu64(1, $l16)) ? $l16 : 1;
$l26 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t82 = ($l19 === $l22);
if ($t82) { break 1; }
$l15 = ($l20 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t83 = __loadI3216U($l15 + 2);
$l29 = $t83;
$t84 = __loadI3216U($l15);
$l17 = $t84;
$l15 = $l26;
$l14 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t85 = (((int)(($l14 === 0))) === 0);
if ($t85) { break 1; }
$l14 = 0;
break 4;
} while (false);
$t86 = __loadI3216U($l15);
$t87 = ($t86 <= ($l17 & 65535));
if ($t87) { break 3; }
$t88 = __loadI32($l15);
__storeI32((($l15 + 4) & 0xFFFFFFFF), $t88);
$l14 = __add64($l14, -1);
$l15 = ($l15 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F520::run(($l6 + 1416) & 0xFFFFFFFF, __add64(($l16 << (3 & 63)), 256));
__storeI64($l6 + 1144, 0);
__storeI64($l6 + 1136, 48);
__storeI32($l6 + 1132, 0);
__storeI32($l6 + 1128, 304162);
F89::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 1128) & 0xFFFFFFFF);
F645::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 1736) & 0xFFFFFFFF);
__storeI64($l6 + 1120, 0);
__storeI64($l6 + 1112, 74);
__storeI32($l6 + 1108, 0);
__storeI32($l6 + 1104, 278450);
F89::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 1104) & 0xFFFFFFFF);
__storeI64($l6 + 1096, 0);
__storeI64($l6 + 1088, 17);
__storeI32($l6 + 1084, 0);
__storeI32($l6 + 1080, 304788);
F89::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 1080) & 0xFFFFFFFF);
F93::run(($l6 + 1416) & 0xFFFFFFFF, $l27);
__storeI64($l6 + 1072, 0);
__storeI64($l6 + 1064, 13);
__storeI32($l6 + 1060, 0);
__storeI32($l6 + 1056, 301326);
F89::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 1056) & 0xFFFFFFFF);
do {
do {
$t89 = $l28;
if ($t89) { break 1; }
$l14 = 0;
__storeI64($l6 + 1048, 0);
__storeI64($l6 + 1040, 5);
__storeI32($l6 + 1036, 0);
__storeI32($l6 + 1032, 273242);
$l29 = ($l20 + 4) & 0xFFFFFFFF;
F89::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 1032) & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t90 = !__ltu64($l14, $l16);
if ($t90) { break 1; }
$l15 = ((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l26 = ($l20 + $l15) & 0xFFFFFFFF;
$t91 = __loadI3216U($l26);
$l17 = $t91;
F93::run(($l6 + 1416) & 0xFFFFFFFF, $l17 & 65535);
__storeI64($l6 + 1024, 0);
__storeI64($l6 + 1016, 2);
__storeI32($l6 + 1012, 0);
__storeI32($l6 + 1008, 273335);
F89::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 1008) & 0xFFFFFFFF);
$t92 = __loadI6416U($l26 + 2);
F93::run(($l6 + 1416) & 0xFFFFFFFF, $t92);
$l14 = __add64($l14, 1);
$l15 = ($l29 + $l15) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t93 = ($l16 !== $l14);
if ($t93) { break 1; }
$l14 = $l16;
break 4;
} while (false);
do {
$l17 = (($l17 & 65535) + 1) & 0xFFFFFFFF;
$l26 = $l17 & 65535;
$t94 = ($l26 !== $l17);
if ($t94) { break 1; }
$t95 = __loadI3216U($l15);
$t96 = ($t95 !== $l26);
if ($t96) { break 4; }
F88::run(($l6 + 1416) & 0xFFFFFFFF, 32);
$t97 = __loadI6416U((($l15 + 2) & 0xFFFFFFFF));
F93::run(($l6 + 1416) & 0xFFFFFFFF, $t97);
$l14 = __add64($l14, 1);
$t98 = __loadI3216U($l15);
$l17 = $t98;
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F38::run(1367470009, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t99 = ($l21 === 0);
if ($t99) { break 1; }
F70::run($l20);
} while (false);
F88::run(($l6 + 1416) & 0xFFFFFFFF, 93);
break 4;
} while (false);
__storeI64($l6 + 1000, 0);
__storeI64($l6 + 992, 2);
__storeI32($l6 + 988, 0);
__storeI32($l6 + 984, 305848);
F89::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 984) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t100 = ($l21 === 0);
if ($t100) { break 1; }
F70::run($l20);
} while (false);
__storeI64($l6 + 976, 0);
__storeI64($l6 + 968, 26);
__storeI32($l6 + 964, 0);
__storeI32($l6 + 960, 278234);
F89::run(($l6 + 1416) & 0xFFFFFFFF, ($l6 + 960) & 0xFFFFFFFF);
$t101 = __loadI64($l6 + 1440);
$l16 = $t101;
$t102 = __loadI64($l6 + 1424);
$l14 = $t102;
$t103 = __loadI32($l6 + 1416);
$l15 = $t103;
$t104 = __loadI64($l6 + 1432);
__storeI64($l6 + 1552, $t104);
__storeI32($l6 + 1536, $l15);
__storeI64($l6 + 1544, ($l15) ? ((__ltu64($l16, $l14)) ? $l16 : $l14) : $l14);
$t105 = F95::run($l1, ($l6 + 1536) & 0xFFFFFFFF);
$l15 = $t105;
do {
do {
$t106 = __loadI64((($l13 + 176) & 0xFFFFFFFF));
$l14 = $t106;
$t107 = __loadI64((($l13 + 168) & 0xFFFFFFFF));
$t108 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t107) === 0);
if ($t108) { break 1; }
F648::run(($l6 + 1712) & 0xFFFFFFFF, ($l13 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
$t109 = __loadI32($l13 + 136);
$t110 = __loadI64($l13 + 144);
$l14 = $t110;
F649::run(($l6 + 328) & 0xFFFFFFFF, (($l14 === 0)) ? 437376 : $t109, $l14, 437376, 0);
__storeI32($l6 + 940, 0);
$t111 = __loadI64($l6 + 344);
$l14 = $t111;
__storeI64($l6 + 952, $l14);
$t112 = __loadI64($l6 + 336);
__storeI64($l6 + 944, $t112);
$t113 = __loadI32($l6 + 328);
__storeI32($l6 + 936, $t113);
F648::run(($l6 + 1712) & 0xFFFFFFFF, ($l6 + 936) & 0xFFFFFFFF);
$t114 = ($l14 <= 0);
if ($t114) { break 1; }
F61::run(($l6 + 936) & 0xFFFFFFFF);
} while (false);
$t115 = __loadI32($l6 + 1712);
$l26 = $t115;
$t116 = __loadI64($l6 + 1720);
$l14 = $t116;
$t117 = F523::run($l1, 437376, 0, (($l14 === 0)) ? 437376 : $l26, $l14, $l18);
$l17 = $t117;
do {
$t118 = __loadI64($l6 + 1728);
$t119 = ($t118 === 0);
if ($t119) { break 1; }
F70::run($l26);
} while (false);
__storeI64($l6 + 1560, 0);
__storeI64($l6 + 1552, 0);
__storeI64($l6 + 1544, 0);
__storeI64($l6 + 1536, 0);
__storeI64($l6 + 928, 0);
__storeI64($l6 + 920, 41);
__storeI32($l6 + 916, 0);
__storeI32($l6 + 912, 304253);
F89::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 912) & 0xFFFFFFFF);
F645::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 1736) & 0xFFFFFFFF);
do {
$t120 = __loadI64($l6 + 1752);
$t121 = ($t120 < 1);
if ($t121) { break 1; }
F61::run(($l6 + 1736) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 904, 0);
__storeI64($l6 + 896, 41);
__storeI32($l6 + 892, 0);
__storeI32($l6 + 888, 272900);
F89::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 888) & 0xFFFFFFFF);
F93::run(($l6 + 1536) & 0xFFFFFFFF, $l15);
__storeI64($l6 + 880, 0);
__storeI64($l6 + 872, 17);
__storeI32($l6 + 868, 0);
__storeI32($l6 + 864, 305621);
F89::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 864) & 0xFFFFFFFF);
F93::run(($l6 + 1536) & 0xFFFFFFFF, $l17);
__storeI64($l6 + 856, 0);
__storeI64($l6 + 848, 7);
__storeI32($l6 + 844, 0);
__storeI32($l6 + 840, 278353);
F89::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 840) & 0xFFFFFFFF);
$t122 = __loadI64($l6 + 1560);
$l16 = $t122;
$t123 = __loadI64($l6 + 1544);
$l14 = $t123;
$t124 = __loadI32($l6 + 1536);
$l15 = $t124;
$t125 = __loadI64($l6 + 1552);
__storeI64($l6 + 832, $t125);
__storeI32($l6 + 816, $l15);
__storeI64($l6 + 824, ($l15) ? ((__ltu64($l16, $l14)) ? $l16 : $l14) : $l14);
$t126 = F95::run($l1, ($l6 + 816) & 0xFFFFFFFF);
$l15 = $t126;
break 6;
} while (false);
$l15 = ($l20 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l15 + 2, $l29);
__storeI3216($l15, $l17);
$l26 = ($l26 + 4) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
continue 1;
}
} while (false);
$t127 = __loadI32((($l26 + $l15) & 0xFFFFFFFF));
$l17 = $t127;
do {
$t128 = __ltu64($l14, $l21);
if ($t128) { break 1; }
F68::run(($l6 + 352) & 0xFFFFFFFF, $l20, $l14, $l21, 4, 2365085623);
$t129 = __loadI32($l6 + 352);
$l20 = $t129;
$t130 = __loadI64($l6 + 360);
$l21 = $t130;
} while (false);
__storeI32((($l20 + $l15) & 0xFFFFFFFF), $l17);
$l14 = __add64($l14, 1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F520::run(($l6 + 784) & 0xFFFFFFFF, __add64(($l3 << (4 & 63)), 16));
__storeI64($l6 + 712, 0);
__storeI64($l6 + 704, 2);
__storeI32($l6 + 700, 0);
__storeI32($l6 + 696, 278841);
F89::run(($l6 + 784) & 0xFFFFFFFF, ($l6 + 696) & 0xFFFFFFFF);
$l14 = $l3;
$l15 = $l8;
$l17 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t131 = ($l14 === 0);
if ($t131) { break 2; }
__storeI64($l6 + 688, 0);
__storeI64($l6 + 680, 3);
__storeI32($l6 + 676, 0);
__storeI32($l6 + 672, 273795);
$t132 = __loadI6432U($l15);
$t133 = __loadI32($l17);
F650::run(($l6 + 784) & 0xFFFFFFFF, ($l6 + 672) & 0xFFFFFFFF, $t132, $t133);
$l14 = __add64($l14, -1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l17 = ($l17 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l22 = 0;
__storeI64($l6 + 664, 0);
__storeI64($l6 + 656, 3);
$l29 = 0;
__storeI32($l6 + 652, 0);
__storeI32($l6 + 648, 278521);
F89::run(($l6 + 784) & 0xFFFFFFFF, ($l6 + 648) & 0xFFFFFFFF);
$t134 = __loadI32($l1 + 484);
$l17 = $t134;
$t135 = __loadI64($l6 + 808);
$l16 = $t135;
$t136 = __loadI64($l6 + 792);
$l14 = $t136;
$t137 = __loadI32($l6 + 784);
$l15 = $t137;
$t138 = __loadI64($l6 + 800);
__storeI64($l6 + 1288, $t138);
__storeI32($l6 + 1272, $l15);
__storeI64($l6 + 1280, ($l15) ? ((__ltu64($l16, $l14)) ? $l16 : $l14) : $l14);
F526::run($l1, $l17, ($l6 + 1272) & 0xFFFFFFFF);
do {
do {
do {
$t139 = __loadI328U($l1 + 184);
$t140 = (((($t139 + 4294967295) & 0xFFFFFFFF) & 255) > 5);
if ($t140) { break 1; }
$l14 = __add64($l5, 1);
$l15 = ($l4 + 85) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = __add64($l14, -1);
$t141 = ($l14 === 0);
if ($t141) { break 2; }
$t142 = __loadI328U($l15);
$l17 = $t142;
$l15 = ($l15 + 96) & 0xFFFFFFFF;
$t143 = ($l17 !== 2);
if ($t143) { continue 1; }
break;
}
$t144 = __loadI328U($l1 + 497);
$l13 = $t144;
__storeI64($l6 + 1264, 0);
__storeI64($l6 + 1256, 20);
__storeI32($l6 + 1252, 0);
__storeI32($l6 + 1248, 270886);
F651::run(($l6 + 1736) & 0xFFFFFFFF, ($l6 + 1248) & 0xFFFFFFFF);
__storeI64($l6 + 1240, 0);
__storeI64($l6 + 1232, 13);
__storeI32($l6 + 1228, 0);
__storeI32($l6 + 1224, 267451);
F652::run(($l6 + 1712) & 0xFFFFFFFF, ($l6 + 1224) & 0xFFFFFFFF);
F653::run(($l6 + 1688) & 0xFFFFFFFF, 63190, 65536, 54061);
F654::run(($l6 + 1664) & 0xFFFFFFFF, 48);
$t145 = __loadI64($l6 + 1680);
$l22 = $t145;
$t146 = __loadI64($l6 + 1672);
$l11 = $t146;
$l30 = -1;
$l31 = 1;
$l32 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t147 = ($l32 === 2);
if ($t147) { break 1; }
$l33 = 0;
$l34 = 1;
$l25 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t148 = ($l33 === 2);
if ($t148) { break 3; }
$l35 = 0;
$l36 = 1;
$l24 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t149 = ($l35 === 2);
if ($t149) { break 2; }
$l15 = ($l11 & 0xFFFFFFFF);
$l14 = 0;
$l16 = $l31;
$l19 = $l34;
$l21 = $l36;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = __add64($l11, $l14);
$t150 = ($l14 === 6);
if ($t150) { break 2; }
$l37 = __u64tof($l16);
$l38 = __u64tof($l19);
$l39 = ($l37 * (0.0139322)) + ($l38 * (0.0971045));
$l40 = __u64tof($l21);
$l41 = $l40 * (0.7141733);
$l42 = ($l40 * (0.0606169)) + (($l37 * (0.2225045)) + ($l38 * (0.7168786)));
$t151 = F655::run(($l40 * (0.1430804)) + (($l37 * (0.4360747)) + ($l38 * (0.3850649))));
$l26 = $t151;
$t152 = __loadI32($l6 + 1664);
$l17 = $t152;
do {
$t153 = __ltu64($l23, $l22);
if ($t153) { break 1; }
F68::run(($l6 + 280) & 0xFFFFFFFF, $l17, $l23, $l22, 1, 1838527445);
__storeI64($l6 + 1664, 0);
$t154 = __loadI32($l6 + 280);
$l17 = $t154;
__storeI32($l6 + 1664, $l17);
$t155 = __loadI64($l6 + 288);
$l22 = $t155;
} while (false);
$l37 = $l41 + $l39;
__storeI328((($l17 + $l15) & 0xFFFFFFFF), $l26);
$t156 = F655::run($l42);
$l26 = $t156;
do {
$l23 = __add64($l11, $l14);
$l43 = __add64($l23, 1);
$t157 = __ltu64($l43, $l22);
if ($t157) { break 1; }
F68::run(($l6 + 264) & 0xFFFFFFFF, $l17, $l43, $l22, 1, 1838527445);
__storeI64($l6 + 1664, 0);
$t158 = __loadI32($l6 + 264);
$l17 = $t158;
__storeI32($l6 + 1664, $l17);
$t159 = __loadI64($l6 + 272);
$l22 = $t159;
} while (false);
__storeI328((((($l17 + $l15) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF), $l26);
$t160 = F655::run($l37);
$l26 = $t160;
do {
$l23 = __add64($l23, 2);
$t161 = __ltu64($l23, $l22);
if ($t161) { break 1; }
F68::run(($l6 + 248) & 0xFFFFFFFF, $l17, $l23, $l22, 1, 1838527445);
__storeI64($l6 + 1664, 0);
$t162 = __loadI32($l6 + 248);
$l17 = $t162;
__storeI32($l6 + 1664, $l17);
$t163 = __loadI64($l6 + 256);
$l22 = $t163;
} while (false);
__storeI328((((($l17 + $l15) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF), $l26);
$l16 = __add64($l16, $l30);
$l19 = __add64($l19, $l25);
$l21 = __add64($l21, $l24);
$l14 = __add64($l14, 3);
$l15 = ($l15 + 3) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l24 = __add64($l24, 1);
$l36 = __add64($l36, -1);
$l35 = __add64($l35, 1);
$l11 = $l23;
continue 1;
}
} while (false);
$l25 = __add64($l25, 1);
$l34 = __add64($l34, -1);
$l33 = __add64($l33, 1);
continue 1;
}
} while (false);
__storeI64($l6 + 1672, $l11);
$t164 = __loadI32($l6 + 1664);
$l15 = $t164;
__storeI64($l6 + 1680, $l22);
F656::run(($l6 + 1640) & 0xFFFFFFFF, 4, 3, (($l11 === 0)) ? 437376 : $l15, $l11);
do {
$t165 = ($l22 === 0);
if ($t165) { break 1; }
F70::run($l15);
} while (false);
F654::run(($l6 + 1616) & 0xFFFFFFFF, 32);
$t166 = __loadI64($l6 + 1632);
$l19 = $t166;
$t167 = __loadI64($l6 + 1624);
$l14 = $t167;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t168 = ($l23 === 2);
if ($t168) { break 1; }
$l29 = ((($l23 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t169 = ($l11 === 2);
if ($t169) { break 3; }
$l22 = $l11 | $l23;
$l20 = ((($l11 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l15 = ($l14 & 0xFFFFFFFF);
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t170 = ($l16 === 2);
if ($t170) { break 2; }
$t171 = __loadI32($l6 + 1616);
$l17 = $t171;
do {
do {
do {
do {
$t172 = (($l22 | $l16) === 0);
if ($t172) { break 1; }
do {
$t173 = __ltu64($l14, $l19);
if ($t173) { break 1; }
F68::run(($l6 + 232) & 0xFFFFFFFF, $l17, $l14, $l19, 1, 1838527445);
__storeI64($l6 + 1616, 0);
$t174 = __loadI32($l6 + 232);
$l17 = $t174;
__storeI32($l6 + 1616, $l17);
$t175 = __loadI64($l6 + 240);
$l19 = $t175;
} while (false);
__storeI328((($l17 + $l15) & 0xFFFFFFFF), $l29);
do {
$l21 = __add64($l14, 1);
$t176 = __ltu64($l21, $l19);
if ($t176) { break 1; }
F68::run(($l6 + 216) & 0xFFFFFFFF, $l17, $l21, $l19, 1, 1838527445);
__storeI64($l6 + 1616, 0);
$t177 = __loadI32($l6 + 216);
$l17 = $t177;
__storeI32($l6 + 1616, $l17);
$t178 = __loadI64($l6 + 224);
$l19 = $t178;
} while (false);
__storeI328((((($l17 + $l15) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF), $l20);
$l26 = ((($l16 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
do {
$l21 = __add64($l14, 2);
$t179 = __ltu64($l21, $l19);
if ($t179) { break 1; }
F68::run(($l6 + 200) & 0xFFFFFFFF, $l17, $l21, $l19, 1, 1838527445);
__storeI64($l6 + 1616, 0);
$t180 = __loadI32($l6 + 200);
$l17 = $t180;
__storeI32($l6 + 1616, $l17);
$t181 = __loadI64($l6 + 208);
$l19 = $t181;
} while (false);
__storeI328((((($l17 + $l15) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF), $l26);
$l21 = __add64($l14, 3);
$t182 = !__ltu64($l21, $l19);
if ($t182) { break 2; }
$l26 = 0;
break 4;
} while (false);
do {
$t183 = __ltu64($l14, $l19);
if ($t183) { break 1; }
F68::run(($l6 + 168) & 0xFFFFFFFF, $l17, $l14, $l19, 1, 1838527445);
__storeI64($l6 + 1616, 0);
$t184 = __loadI32($l6 + 168);
$l17 = $t184;
__storeI32($l6 + 1616, $l17);
$t185 = __loadI64($l6 + 176);
$l19 = $t185;
} while (false);
__storeI328((($l17 + $l15) & 0xFFFFFFFF), 0);
do {
$l21 = __add64($l14, 1);
$t186 = __ltu64($l21, $l19);
if ($t186) { break 1; }
F68::run(($l6 + 152) & 0xFFFFFFFF, $l17, $l21, $l19, 1, 1838527445);
__storeI64($l6 + 1616, 0);
$t187 = __loadI32($l6 + 152);
$l17 = $t187;
__storeI32($l6 + 1616, $l17);
$t188 = __loadI64($l6 + 160);
$l19 = $t188;
} while (false);
__storeI328((((($l17 + $l15) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF), 0);
do {
$l21 = __add64($l14, 2);
$t189 = __ltu64($l21, $l19);
if ($t189) { break 1; }
F68::run(($l6 + 136) & 0xFFFFFFFF, $l17, $l21, $l19, 1, 1838527445);
__storeI64($l6 + 1616, 0);
$t190 = __loadI32($l6 + 136);
$l17 = $t190;
__storeI32($l6 + 1616, $l17);
$t191 = __loadI64($l6 + 144);
$l19 = $t191;
} while (false);
__storeI328((((($l17 + $l15) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF), 0);
do {
$l21 = __add64($l14, 3);
$t192 = !__ltu64($l21, $l19);
if ($t192) { break 1; }
$l26 = 255;
break 4;
} while (false);
F68::run(($l6 + 120) & 0xFFFFFFFF, $l17, $l21, $l19, 1, 1838527445);
$l26 = 255;
$t193 = __loadI64($l6 + 128);
$l19 = $t193;
$t194 = __loadI64($l6 + 120);
$l24 = $t194;
break 2;
} while (false);
F68::run(($l6 + 184) & 0xFFFFFFFF, $l17, $l21, $l19, 1, 1838527445);
$l26 = 0;
$t195 = __loadI64($l6 + 192);
$l19 = $t195;
$t196 = __loadI64($l6 + 184);
$l24 = $t196;
} while (false);
__storeI64($l6 + 1616, 0);
$l17 = ($l24 & 0xFFFFFFFF);
__storeI32($l6 + 1616, $l17);
} while (false);
__storeI328((($l17 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l26);
$l16 = __add64($l16, 1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l14 = __add64($l14, 4);
continue 1;
}
} while (false);
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
__storeI64($l6 + 1624, $l14);
$t197 = __loadI32($l6 + 1616);
$l15 = $t197;
__storeI64($l6 + 1632, $l19);
F656::run(($l6 + 1592) & 0xFFFFFFFF, 3, 4, (($l14 === 0)) ? 437376 : $l15, $l14);
do {
$t198 = ($l19 === 0);
if ($t198) { break 1; }
F70::run($l15);
} while (false);
__storeI64($l6 + 1104, 0);
F656::run(($l6 + 1568) & 0xFFFFFFFF, 3, 1, ($l6 + 1104) & 0xFFFFFFFF, 8);
$t199 = __loadI64($l6 + 1744);
$l16 = $t199;
$l19 = __add64(((__add64($l16, 3)) & 562949953421308), 204);
$t200 = __loadI64($l6 + 1720);
$l21 = $t200;
$l22 = __add64($l19, ((__add64($l21, 3)) & 562949953421308));
$t201 = __loadI64($l6 + 1696);
$l11 = $t201;
$l23 = __add64($l22, ((__add64($l11, 3)) & 562949953421308));
$t202 = __loadI64($l6 + 1648);
$l24 = $t202;
$l25 = __add64($l23, ((__add64($l24, 3)) & 562949953421308));
$t203 = __loadI64($l6 + 1600);
$l43 = $t203;
$l30 = __add64($l25, ((__add64($l43, 3)) & 562949953421308));
$t204 = __loadI64($l6 + 1576);
$l35 = $t204;
$l14 = __add64($l30, ((__add64($l35, 3)) & 562949953421308));
F520::run(($l6 + 1536) & 0xFFFFFFFF, $l14);
F657::run(($l6 + 1536) & 0xFFFFFFFF, ($l14 & 0xFFFFFFFF));
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 4098);
__storeI64($l6 + 1216, 0);
__storeI64($l6 + 1208, 4);
__storeI32($l6 + 1204, 0);
__storeI32($l6 + 1200, 266007);
F89::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 1200) & 0xFFFFFFFF);
__storeI64($l6 + 1192, 0);
__storeI64($l6 + 1184, 4);
__storeI32($l6 + 1180, 0);
__storeI32($l6 + 1176, 273519);
F89::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 1176) & 0xFFFFFFFF);
__storeI64($l6 + 1168, 0);
__storeI64($l6 + 1160, 4);
__storeI32($l6 + 1156, 0);
__storeI32($l6 + 1152, 305851);
F89::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 1152) & 0xFFFFFFFF);
F658::run(($l6 + 1536) & 0xFFFFFFFF, 58375);
F658::run(($l6 + 1536) & 0xFFFFFFFF, 256);
F658::run(($l6 + 1536) & 0xFFFFFFFF, 256);
F658::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F658::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F658::run(($l6 + 1536) & 0xFFFFFFFF, 0);
__storeI64($l6 + 1144, 0);
__storeI64($l6 + 1136, 4);
__storeI32($l6 + 1132, 0);
__storeI32($l6 + 1128, 266896);
F89::run(($l6 + 1536) & 0xFFFFFFFF, ($l6 + 1128) & 0xFFFFFFFF);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 3606446080);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 256);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 768802816);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 0);
$l14 = 44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t205 = ($l14 === 0);
if ($t205) { break 2; }
F88::run(($l6 + 1536) & 0xFFFFFFFF, 0);
$l14 = __add64($l14, -1);
continue 1;
}
} while (false);
F122::run(($l6 + 1536) & 0xFFFFFFFF, 100663296);
__storeI64($l6 + 1528, 7449355604741734704);
__storeI64($l6 + 1520, 4697890137230831732);
__storeI64($l6 + 1512, 7165352851372602211);
__storeI64($l6 + 1504, $l30);
__storeI64($l6 + 1496, $l25);
__storeI64($l6 + 1488, $l23);
__storeI64($l6 + 1480, $l22);
__storeI64($l6 + 1472, $l19);
__storeI64($l6 + 1464, 204);
__storeI64($l6 + 1456, $l35);
__storeI64($l6 + 1448, $l43);
__storeI64($l6 + 1440, $l24);
__storeI64($l6 + 1432, $l11);
__storeI64($l6 + 1424, $l21);
__storeI64($l6 + 1416, $l16);
$l15 = ($l6 + 1416) & 0xFFFFFFFF;
$l17 = ($l6 + 1464) & 0xFFFFFFFF;
$l26 = ($l6 + 1512) & 0xFFFFFFFF;
$l14 = 6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t206 = ($l14 === 0);
if ($t206) { break 2; }
$t207 = __loadI32($l26);
F657::run(($l6 + 1536) & 0xFFFFFFFF, $t207);
$t208 = __loadI32($l17);
F657::run(($l6 + 1536) & 0xFFFFFFFF, $t208);
$t209 = __loadI32($l15);
F657::run(($l6 + 1536) & 0xFFFFFFFF, $t209);
$l14 = __add64($l14, -1);
$l26 = ($l26 + 4) & 0xFFFFFFFF;
$l17 = ($l17 + 8) & 0xFFFFFFFF;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t210 = __loadI64($l6 + 1752);
__storeI64($l6 + 1288, $t210);
$t211 = __loadI64($l6 + 1744);
__storeI64($l6 + 1280, $t211);
$t212 = __loadI64($l6 + 1736);
__storeI64($l6 + 1272, $t212);
$t213 = __loadI64($l6 + 1712);
__storeI64($l6 + 1296, $t213);
$t214 = __loadI64($l6 + 1720);
__storeI64($l6 + 1304, $t214);
$t215 = __loadI64($l6 + 1728);
__storeI64($l6 + 1312, $t215);
$t216 = __loadI64($l6 + 1688);
__storeI64($l6 + 1320, $t216);
$t217 = __loadI64($l6 + 1696);
__storeI64($l6 + 1328, $t217);
$t218 = __loadI64($l6 + 1704);
__storeI64($l6 + 1336, $t218);
$t219 = __loadI64($l6 + 1656);
__storeI64($l6 + 1360, $t219);
$t220 = __loadI64($l6 + 1648);
__storeI64($l6 + 1352, $t220);
$t221 = __loadI64($l6 + 1640);
__storeI64($l6 + 1344, $t221);
$t222 = __loadI64($l6 + 1608);
__storeI64($l6 + 1384, $t222);
$t223 = __loadI64($l6 + 1600);
__storeI64($l6 + 1376, $t223);
$t224 = __loadI64($l6 + 1592);
__storeI64($l6 + 1368, $t224);
$t225 = __loadI64($l6 + 1584);
__storeI64($l6 + 1408, $t225);
$t226 = __loadI64($l6 + 1576);
__storeI64($l6 + 1400, $t226);
$t227 = __loadI64($l6 + 1568);
__storeI64($l6 + 1392, $t227);
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t228 = ($l14 === 6);
if ($t228) { break 1; }
$l15 = ((($l6 + 1272) & 0xFFFFFFFF) + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t229 = __loadI32($l15);
$t230 = __loadI64((($l15 + 8) & 0xFFFFFFFF));
$l16 = $t230;
F90::run(($l6 + 1536) & 0xFFFFFFFF, (($l16 === 0)) ? 437376 : $t229, $l16);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t231 = __loadI328U($l6 + 1560);
$t232 = (($t231 & 3) === 0);
if ($t232) { break 3; }
F88::run(($l6 + 1536) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
F659::run(($l6 + 1272) & 0xFFFFFFFF);
$t233 = __loadI64($l6 + 1552);
$l19 = $t233;
$t234 = __loadI32($l6 + 1536);
$l15 = $t234;
$t235 = __loadI64($l6 + 1560);
$l16 = $t235;
$t236 = __loadI64($l6 + 1544);
$l14 = $t236;
__storeI64($l6 + 1480, 0);
__storeI64($l6 + 1472, 4);
__storeI32($l6 + 1468, 0);
__storeI32($l6 + 1464, 301048);
F648::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1464) & 0xFFFFFFFF);
$t237 = __loadI32($l6 + 1272);
$l17 = $t237;
$t238 = __loadI64($l6 + 1280);
$l21 = $t238;
$l14 = ($l15) ? ((__ltu64($l16, $l14)) ? $l16 : $l14) : $l14;
$t239 = F523::run($l1, (($l21 === 0)) ? 437376 : $l17, $l21, (($l14 === 0)) ? 437376 : $l15, $l14, $l13);
$l29 = $t239;
do {
$t240 = __loadI64($l6 + 1288);
$t241 = ($t240 === 0);
if ($t241) { break 1; }
F70::run($l17);
} while (false);
do {
$t242 = ($l19 === 0);
if ($t242) { break 1; }
F70::run($l15);
} while (false);
F519::run($l1);
break 8;
} while (false);
$l14 = __add64($l14, 1);
continue 1;
}
} while (false);
$l23 = __add64($l23, 1);
continue 1;
}
} while (false);
$l30 = __add64($l30, 1);
$l31 = __add64($l31, -1);
$l32 = __add64($l32, 1);
continue 1;
}
} while (false);
$l12 = 0;
$l11 = 0;
$l13 = 0;
$t243 = ($l5 === 0);
if ($t243) { break 2; }
} while (false);
$l12 = $l29;
F138::run(($l6 + 96) & 0xFFFFFFFF, 0, 0, 0, 4, $l5, 0, 1055508785);
$t244 = __loadI64($l6 + 112);
$l22 = $t244;
$t245 = __loadI32($l6 + 96);
$l29 = $t245;
F138::run(($l6 + 72) & 0xFFFFFFFF, 0, 0, 0, 4, $l5, 0, 1055508785);
$t246 = __loadI32($l6 + 72);
$l13 = $t246;
$t247 = __loadI64($l6 + 88);
$l11 = $t247;
} while (false);
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t248 = ($l16 === $l5);
if ($t248) { break 2; }
$l26 = ($l16 & 0xFFFFFFFF);
$l17 = ($l4 + (__mul32($l26, 96))) & 0xFFFFFFFF;
$t249 = __loadI328U($l17 + 89);
$l15 = $t249;
$l19 = (($l15) ? $l15 : 8);
do {
do {
$t250 = __loadI328U($l17 + 84);
$t251 = $t250;
if ($t251) { break 1; }
$t252 = __loadI64($l17 + 8);
$l14 = $t252;
F520::run(($l6 + 1272) & 0xFFFFFFFF, __add64($l14, 240));
__storeI64($l6 + 1480, 0);
__storeI64($l6 + 1472, 41);
__storeI32($l6 + 1468, 0);
__storeI32($l6 + 1464, 305101);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1464) & 0xFFFFFFFF);
$t253 = __loadI6432U($l17 + 76);
F93::run(($l6 + 1272) & 0xFFFFFFFF, $t253);
__storeI64($l6 + 1432, 0);
__storeI64($l6 + 1424, 9);
__storeI32($l6 + 1420, 0);
__storeI32($l6 + 1416, 304425);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1416) & 0xFFFFFFFF);
$t254 = __loadI6432U($l17 + 80);
F93::run(($l6 + 1272) & 0xFFFFFFFF, $t254);
__storeI64($l6 + 1552, 0);
__storeI64($l6 + 1544, 13);
__storeI32($l6 + 1540, 0);
__storeI32($l6 + 1536, 305653);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1536) & 0xFFFFFFFF);
$t255 = __loadI328U($l17 + 85);
$l15 = $t255;
F660::run(($l6 + 1272) & 0xFFFFFFFF, $l15, $l12);
__storeI64($l6 + 1752, 0);
__storeI64($l6 + 1744, 19);
__storeI32($l6 + 1740, 0);
__storeI32($l6 + 1736, 304364);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1736) & 0xFFFFFFFF);
F93::run(($l6 + 1272) & 0xFFFFFFFF, $l19);
do {
$t256 = ($l15 !== 2);
if ($t256) { break 1; }
$t257 = __loadI328U($l17 + 86);
$t258 = (($t257 & 1) === 0);
if ($t258) { break 1; }
__storeI64($l6 + 1728, 0);
__storeI64($l6 + 1720, 26);
__storeI32($l6 + 1716, 0);
__storeI32($l6 + 1712, 272720);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1712) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1704, 0);
__storeI64($l6 + 1696, 28);
__storeI32($l6 + 1692, 0);
__storeI32($l6 + 1688, 305072);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1688) & 0xFFFFFFFF);
F93::run(($l6 + 1272) & 0xFFFFFFFF, $l14);
__storeI64($l6 + 1680, 0);
__storeI64($l6 + 1672, 11);
__storeI32($l6 + 1668, 0);
__storeI32($l6 + 1664, 306788);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1664) & 0xFFFFFFFF);
$t259 = __loadI32($l17);
F90::run(($l6 + 1272) & 0xFFFFFFFF, (($l14 === 0)) ? 437376 : $t259, $l14);
__storeI64($l6 + 1656, 0);
__storeI64($l6 + 1648, 10);
__storeI32($l6 + 1644, 0);
__storeI32($l6 + 1640, 267932);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1640) & 0xFFFFFFFF);
$t260 = __loadI64($l6 + 1296);
$l19 = $t260;
$t261 = __loadI64($l6 + 1280);
$l14 = $t261;
$t262 = __loadI32($l6 + 1272);
$l15 = $t262;
$t263 = __loadI64($l6 + 1288);
__storeI64($l6 + 1632, $t263);
__storeI32($l6 + 1616, $l15);
__storeI64($l6 + 1624, ($l15) ? ((__ltu64($l19, $l14)) ? $l19 : $l14) : $l14);
$t264 = F95::run($l1, ($l6 + 1616) & 0xFFFFFFFF);
$l15 = $t264;
break 2;
} while (false);
$t265 = __loadI328U($l1 + 497);
$l20 = $t265;
do {
do {
$t266 = __loadI64((($l17 + 32) & 0xFFFFFFFF));
$l14 = $t266;
$t267 = (((int)(($l14 === 0))) === 0);
if ($t267) { break 1; }
$l21 = 0;
break 2;
} while (false);
__storeI64($l6 + 1296, 0);
__storeI64($l6 + 1288, 0);
__storeI64($l6 + 1280, 0);
__storeI64($l6 + 1272, 0);
__storeI64($l6 + 1432, 0);
__storeI64($l6 + 1424, 38);
__storeI32($l6 + 1420, 0);
__storeI32($l6 + 1416, 305104);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1416) & 0xFFFFFFFF);
$t268 = __loadI6432U($l17 + 76);
F93::run(($l6 + 1272) & 0xFFFFFFFF, $t268);
__storeI64($l6 + 1552, 0);
__storeI64($l6 + 1544, 9);
__storeI32($l6 + 1540, 0);
__storeI32($l6 + 1536, 304425);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1536) & 0xFFFFFFFF);
$t269 = __loadI6432U($l17 + 80);
F93::run(($l6 + 1272) & 0xFFFFFFFF, $t269);
__storeI64($l6 + 1752, 0);
__storeI64($l6 + 1744, 44);
__storeI32($l6 + 1740, 0);
__storeI32($l6 + 1736, 300904);
F89::run(($l6 + 1272) & 0xFFFFFFFF, ($l6 + 1736) & 0xFFFFFFFF);
$t270 = __loadI328U($l17 + 88);
$l15 = $t270;
F120::run(($l6 + 56) & 0xFFFFFFFF, ($l6 + 1272) & 0xFFFFFFFF);
$t271 = __loadI32($l6 + 56);
$t272 = __loadI64($l6 + 64);
$t273 = __loadI32($l17 + 24);
$t274 = F661::run($l1, $t271, $t272, $t273, $l14, ($l15) ? 2 : $l20);
$l21 = ($t274 << (32 & 63)) | 1;
F118::run(($l6 + 1272) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1488, 0);
__storeI64($l6 + 1480, 0);
__storeI64($l6 + 1472, 0);
__storeI64($l6 + 1464, 0);
__storeI64($l6 + 1728, 0);
__storeI64($l6 + 1720, 38);
__storeI32($l6 + 1716, 0);
__storeI32($l6 + 1712, 305104);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1712) & 0xFFFFFFFF);
$t275 = __loadI6432U($l17 + 76);
$l23 = $t275;
F93::run(($l6 + 1464) & 0xFFFFFFFF, $l23);
__storeI64($l6 + 1704, 0);
__storeI64($l6 + 1696, 9);
__storeI32($l6 + 1692, 0);
__storeI32($l6 + 1688, 304425);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1688) & 0xFFFFFFFF);
$t276 = __loadI6432U($l17 + 80);
F93::run(($l6 + 1464) & 0xFFFFFFFF, $t276);
__storeI64($l6 + 1680, 0);
__storeI64($l6 + 1672, 13);
__storeI32($l6 + 1668, 0);
__storeI32($l6 + 1664, 305653);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1664) & 0xFFFFFFFF);
do {
do {
$t277 = __loadI64((($l17 + 56) & 0xFFFFFFFF));
$l14 = $t277;
$t278 = __ltu64(2, $l14);
if ($t278) { break 1; }
$t279 = __loadI328U($l17 + 85);
F660::run(($l6 + 1464) & 0xFFFFFFFF, $t279, $l12);
break 2;
} while (false);
__storeI64($l6 + 1656, 0);
__storeI64($l6 + 1648, 21);
__storeI32($l6 + 1644, 0);
__storeI32($l6 + 1640, 306216);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1640) & 0xFFFFFFFF);
F93::run(($l6 + 1464) & 0xFFFFFFFF, __add64((__divu64($l14, 3)), -1));
__storeI64($l6 + 1632, 0);
__storeI64($l6 + 1624, 2);
__storeI32($l6 + 1620, 0);
__storeI32($l6 + 1616, 278858);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1616) & 0xFFFFFFFF);
$t280 = __loadI32($l17 + 48);
$l15 = $t280;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t281 = ($l14 === 0);
if ($t281) { break 2; }
$t282 = __loadI328U($l15);
F662::run(($l6 + 1464) & 0xFFFFFFFF, $t282);
$l14 = __add64($l14, -1);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l6 + 1608, 0);
__storeI64($l6 + 1600, 2);
__storeI32($l6 + 1596, 0);
__storeI32($l6 + 1592, 272703);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1592) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 1584, 0);
__storeI64($l6 + 1576, 19);
__storeI32($l6 + 1572, 0);
__storeI32($l6 + 1568, 304364);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1568) & 0xFFFFFFFF);
F93::run(($l6 + 1464) & 0xFFFFFFFF, $l19);
do {
$t283 = __loadI328U($l17 + 90);
$t284 = ($t283 !== 15);
if ($t284) { break 1; }
$t285 = __loadI328U($l17 + 87);
$t286 = ($t285 !== 1);
if ($t286) { break 1; }
__storeI64($l6 + 1528, 0);
__storeI64($l6 + 1520, 39);
__storeI32($l6 + 1516, 0);
__storeI32($l6 + 1512, 304515);
$t287 = __loadI328U($l17 + 91);
$l15 = $t287;
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1512) & 0xFFFFFFFF);
F93::run(($l6 + 1464) & 0xFFFFFFFF, (($l15) ? $l15 : 3));
__storeI64($l6 + 1264, 0);
__storeI64($l6 + 1256, 19);
__storeI32($l6 + 1252, 0);
__storeI32($l6 + 1248, 304364);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1248) & 0xFFFFFFFF);
F93::run(($l6 + 1464) & 0xFFFFFFFF, $l19);
__storeI64($l6 + 1240, 0);
__storeI64($l6 + 1232, 10);
__storeI32($l6 + 1228, 0);
__storeI32($l6 + 1224, 304555);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1224) & 0xFFFFFFFF);
F93::run(($l6 + 1464) & 0xFFFFFFFF, $l23);
__storeI64($l6 + 1216, 0);
__storeI64($l6 + 1208, 3);
__storeI32($l6 + 1204, 0);
__storeI32($l6 + 1200, 278521);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1200) & 0xFFFFFFFF);
} while (false);
do {
$t288 = __loadI328U($l17 + 86);
$t289 = ($t288 !== 1);
if ($t289) { break 1; }
$t290 = __loadI328U($l17 + 85);
$t291 = ($t290 !== 2);
if ($t291) { break 1; }
__storeI64($l6 + 1192, 0);
__storeI64($l6 + 1184, 26);
__storeI32($l6 + 1180, 0);
__storeI32($l6 + 1176, 272720);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1176) & 0xFFFFFFFF);
} while (false);
do {
$t292 = (($l21 & 255) !== 1);
if ($t292) { break 1; }
__storeI64($l6 + 1168, 0);
__storeI64($l6 + 1160, 8);
__storeI32($l6 + 1156, 0);
__storeI32($l6 + 1152, 305011);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1152) & 0xFFFFFFFF);
F93::run(($l6 + 1464) & 0xFFFFFFFF, __shru64($l21, 32));
__storeI64($l6 + 1144, 0);
__storeI64($l6 + 1136, 4);
__storeI32($l6 + 1132, 0);
__storeI32($l6 + 1128, 273414);
F89::run(($l6 + 1464) & 0xFFFFFFFF, ($l6 + 1128) & 0xFFFFFFFF);
} while (false);
$t293 = __loadI328U($l17 + 87);
$l15 = $t293;
F120::run(($l6 + 40) & 0xFFFFFFFF, ($l6 + 1464) & 0xFFFFFFFF);
$t294 = __loadI32($l6 + 40);
$t295 = __loadI64($l6 + 48);
$t296 = __loadI32($l17);
$t297 = __loadI64($l17 + 8);
$l14 = $t297;
$t298 = F661::run($l1, $t294, $t295, (($l14 === 0)) ? 437376 : $t296, $l14, ($l15) ? 2 : $l20);
$l15 = $t298;
F118::run(($l6 + 1464) & 0xFFFFFFFF);
} while (false);
$t299 = __loadI32($l17 + 72);
$l17 = $t299;
do {
$t300 = __ltu64($l16, $l22);
if ($t300) { break 1; }
F68::run(($l6 + 24) & 0xFFFFFFFF, $l29, $l16, $l22, 4, 1055508785);
$t301 = __loadI32($l6 + 24);
$l29 = $t301;
$t302 = __loadI64($l6 + 32);
$l22 = $t302;
} while (false);
$l26 = ($l26 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l29 + $l26) & 0xFFFFFFFF), $l17);
do {
$t303 = __ltu64($l16, $l11);
if ($t303) { break 1; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l13, $l16, $l11, 4, 1055508785);
$t304 = __loadI32($l6 + 8);
$l13 = $t304;
$t305 = __loadI64($l6 + 16);
$l11 = $t305;
} while (false);
$l16 = __add64($l16, 1);
__storeI32((($l13 + $l26) & 0xFFFFFFFF), $l15);
F519::run($l1);
continue 1;
}
} while (false);
F520::run(($l6 + 752) & 0xFFFFFFFF, __add64(($l5 << (4 & 63)), 16));
__storeI64($l6 + 640, 0);
__storeI64($l6 + 632, 2);
__storeI32($l6 + 628, 0);
__storeI32($l6 + 624, 278841);
F89::run(($l6 + 752) & 0xFFFFFFFF, ($l6 + 624) & 0xFFFFFFFF);
$l14 = $l5;
$l15 = $l29;
$l17 = $l13;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t306 = ($l14 === 0);
if ($t306) { break 2; }
$t307 = __loadI6432U($l15);
$l16 = $t307;
__storeI64($l6 + 616, 0);
__storeI64($l6 + 608, 4);
__storeI32($l6 + 604, 0);
__storeI32($l6 + 600, 267990);
$t308 = __loadI32($l17);
F650::run(($l6 + 752) & 0xFFFFFFFF, ($l6 + 600) & 0xFFFFFFFF, $l16, $t308);
$l14 = __add64($l14, -1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
$l17 = ($l17 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l6 + 592, 0);
__storeI64($l6 + 584, 3);
__storeI32($l6 + 580, 0);
__storeI32($l6 + 576, 278521);
F89::run(($l6 + 752) & 0xFFFFFFFF, ($l6 + 576) & 0xFFFFFFFF);
$t309 = __loadI32($l1 + 488);
$l17 = $t309;
$t310 = __loadI64($l6 + 776);
$l16 = $t310;
$t311 = __loadI64($l6 + 760);
$l14 = $t311;
$t312 = __loadI32($l6 + 752);
$l15 = $t312;
$t313 = __loadI64($l6 + 768);
__storeI64($l6 + 1288, $t313);
__storeI32($l6 + 1272, $l15);
__storeI64($l6 + 1280, ($l15) ? ((__ltu64($l16, $l14)) ? $l16 : $l14) : $l14);
F526::run($l1, $l17, ($l6 + 1272) & 0xFFFFFFFF);
F520::run(($l6 + 720) & 0xFFFFFFFF, 64);
__storeI64($l6 + 568, 0);
__storeI64($l6 + 560, 9);
__storeI32($l6 + 556, 0);
__storeI32($l6 + 552, 304307);
F89::run(($l6 + 720) & 0xFFFFFFFF, ($l6 + 552) & 0xFFFFFFFF);
$t314 = __loadI6432U($l1 + 484);
F93::run(($l6 + 720) & 0xFFFFFFFF, $t314);
__storeI64($l6 + 544, 0);
__storeI64($l6 + 536, 4);
__storeI32($l6 + 532, 0);
__storeI32($l6 + 528, 273414);
F89::run(($l6 + 720) & 0xFFFFFFFF, ($l6 + 528) & 0xFFFFFFFF);
do {
$t315 = ($l5 === 0);
if ($t315) { break 1; }
__storeI64($l6 + 520, 0);
__storeI64($l6 + 512, 10);
__storeI32($l6 + 508, 0);
__storeI32($l6 + 504, 304450);
F89::run(($l6 + 720) & 0xFFFFFFFF, ($l6 + 504) & 0xFFFFFFFF);
$t316 = __loadI6432U($l1 + 488);
F93::run(($l6 + 720) & 0xFFFFFFFF, $t316);
__storeI64($l6 + 496, 0);
__storeI64($l6 + 488, 4);
__storeI32($l6 + 484, 0);
__storeI32($l6 + 480, 273414);
F89::run(($l6 + 720) & 0xFFFFFFFF, ($l6 + 480) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 472, 0);
__storeI64($l6 + 464, 3);
__storeI32($l6 + 460, 0);
__storeI32($l6 + 456, 278521);
F89::run(($l6 + 720) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF);
$t317 = __loadI32($l1 + 492);
$l17 = $t317;
$t318 = __loadI64($l6 + 744);
$l16 = $t318;
$t319 = __loadI64($l6 + 728);
$l14 = $t319;
$t320 = __loadI32($l6 + 720);
$l15 = $t320;
$t321 = __loadI64($l6 + 736);
__storeI64($l6 + 1288, $t321);
__storeI32($l6 + 1272, $l15);
__storeI64($l6 + 1280, ($l15) ? ((__ltu64($l16, $l14)) ? $l16 : $l14) : $l14);
F526::run($l1, $l17, ($l6 + 1272) & 0xFFFFFFFF);
F519::run($l1);
__storeI64($l0 + 88, $l11);
__storeI64($l0 + 80, $l5);
__storeI32($l0 + 76, 0);
__storeI32($l0 + 72, $l13);
__storeI64($l0 + 64, $l22);
__storeI64($l0 + 56, $l5);
__storeI32($l0 + 52, 0);
__storeI32($l0 + 48, $l29);
__storeI64($l0 + 40, $l10);
__storeI64($l0 + 32, $l3);
__storeI32($l0 + 28, 0);
__storeI32($l0 + 24, $l9);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
__storeI328($l1 + 498, 1);
$__bloodpdfEngineG0 = ($l6 + 1760) & 0xFFFFFFFF;
return;
} while (false);
$t322 = __loadI32($l13 + 184);
$l17 = $t322;
do {
$t323 = __ltu64($l11, $l7);
if ($t323) { break 1; }
F68::run(($l6 + 312) & 0xFFFFFFFF, $l8, $l11, $l7, 4, 1055508785);
$t324 = __loadI32($l6 + 312);
$l8 = $t324;
$t325 = __loadI64($l6 + 320);
$l7 = $t325;
} while (false);
$l26 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
__storeI32((($l8 + $l26) & 0xFFFFFFFF), $l17);
do {
$t326 = __ltu64($l11, $l10);
if ($t326) { break 1; }
F68::run(($l6 + 296) & 0xFFFFFFFF, $l9, $l11, $l10, 4, 1055508785);
$t327 = __loadI32($l6 + 296);
$l9 = $t327;
$t328 = __loadI64($l6 + 304);
$l10 = $t328;
} while (false);
$l11 = __add64($l11, 1);
__storeI32((($l9 + $l26) & 0xFFFFFFFF), $l15);
F519::run($l1);
continue 1;
}
}
}
