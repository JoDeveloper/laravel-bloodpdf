<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F709 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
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
$l4 = ($__bloodpdfEngineG0 - 4560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 1800, 0);
__storeI64($l4 + 1792, 5);
__storeI32($l4 + 1788, 0);
__storeI32($l4 + 1784, 265666);
F297::run(($l4 + 2344) & 0xFFFFFFFF, $l1, ($l4 + 1784) & 0xFFFFFFFF);
__storeI64($l4 + 1776, 0);
__storeI64($l4 + 1768, 5);
__storeI32($l4 + 1764, 0);
__storeI32($l4 + 1760, 265660);
F297::run(($l4 + 2288) & 0xFFFFFFFF, $l1, ($l4 + 1760) & 0xFFFFFFFF);
__storeI64($l4 + 1752, 0);
__storeI64($l4 + 1744, 6);
__storeI32($l4 + 1740, 0);
__storeI32($l4 + 1736, 265825);
F297::run(($l4 + 2232) & 0xFFFFFFFF, $l1, ($l4 + 1736) & 0xFFFFFFFF);
$l5 = 10.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = F313::run(($l4 + 2232) & 0xFFFFFFFF);
$t1 = !__ltu64($l6, $t0);
if ($t1) { break 2; }
F305::run(($l4 + 2176) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, $l6);
__storeI64($l4 + 1728, 0);
__storeI64($l4 + 1720, 4);
__storeI32($l4 + 1716, 0);
__storeI32($l4 + 1712, 272415);
F297::run(($l4 + 2120) & 0xFFFFFFFF, ($l4 + 2176) & 0xFFFFFFFF, ($l4 + 1712) & 0xFFFFFFFF);
__storeI64($l4 + 1704, 0);
__storeI64($l4 + 1696, 10);
__storeI32($l4 + 1692, 0);
__storeI32($l4 + 1688, 269873);
F297::run(($l4 + 4312) & 0xFFFFFFFF, ($l4 + 2176) & 0xFFFFFFFF, ($l4 + 1688) & 0xFFFFFFFF);
do {
$t2 = __loadI328U($l4 + 2176);
$t3 = ($t2 < 2);
if ($t3) { break 1; }
F292::run(($l4 + 2176) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1632) & 0xFFFFFFFF, ($l4 + 4312) & 0xFFFFFFFF, 56);
$t4 = F302::run(($l4 + 1632) & 0xFFFFFFFF, 6.0);
$l12 = $t4;
do {
$t5 = __loadI328U($l4 + 1632);
$t6 = ($t5 < 2);
if ($t6) { break 1; }
F292::run(($l4 + 1632) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t7 = F313::run(($l4 + 2120) & 0xFFFFFFFF);
$t8 = !__ltu64($l13, $t7);
if ($t8) { break 1; }
F305::run(($l4 + 2064) & 0xFFFFFFFF, ($l4 + 2120) & 0xFFFFFFFF, $l13);
$t9 = __loadI328U($l4 + 2064);
$l14 = $t9;
$t10 = ($l14 === 5);
if ($t10) { break 2; }
$t11 = ($l14 < 2);
if ($t11) { break 3; }
F292::run(($l4 + 2064) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t12 = __loadI328U($l4 + 2120);
$t13 = ($t12 < 2);
if ($t13) { break 1; }
F292::run(($l4 + 2120) & 0xFFFFFFFF);
} while (false);
$l6 = __add64($l6, 1);
continue 4;
} while (false);
__storeI64($l4 + 1624, 0);
__storeI64($l4 + 1616, 1);
__storeI32($l4 + 1612, 0);
__storeI32($l4 + 1608, 263293);
F297::run(($l4 + 1552) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
$t14 = __loadI328U($l4 + 1552);
$l14 = $t14;
$t15 = ($l14 < 2);
if ($t15) { break 1; }
F292::run(($l4 + 1552) & 0xFFFFFFFF);
break 2;
} while (false);
$t16 = ($l14 === 0);
if ($t16) { break 2; }
} while (false);
__storeI64($l4 + 1544, 0);
__storeI64($l4 + 1536, 1);
__storeI32($l4 + 1532, 0);
__storeI32($l4 + 1528, 263119);
F297::run(($l4 + 1472) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1528) & 0xFFFFFFFF);
$t17 = __loadI328U($l4 + 1472);
$l14 = $t17;
$t18 = ($l14 < 2);
if ($t18) { break 2; }
F292::run(($l4 + 1472) & 0xFFFFFFFF);
break 3;
} while (false);
F292::run(($l4 + 2064) & 0xFFFFFFFF);
break 5;
} while (false);
$t19 = ($l14 === 0);
if ($t19) { break 2; }
} while (false);
__storeI64($l4 + 1464, 0);
__storeI64($l4 + 1456, 1);
__storeI32($l4 + 1452, 0);
__storeI32($l4 + 1448, 263293);
F297::run(($l4 + 1392) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1448) & 0xFFFFFFFF);
$t20 = F302::run(($l4 + 1392) & 0xFFFFFFFF, 0.0);
$l15 = $t20;
do {
$t21 = __loadI328U($l4 + 1392);
$t22 = ($t21 < 2);
if ($t22) { break 1; }
F292::run(($l4 + 1392) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1384, 0);
__storeI64($l4 + 1376, 1);
__storeI32($l4 + 1372, 0);
__storeI32($l4 + 1368, 263119);
F297::run(($l4 + 1312) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1368) & 0xFFFFFFFF);
$t23 = F302::run(($l4 + 1312) & 0xFFFFFFFF, 0.0);
$l16 = $t23;
do {
$t24 = __loadI328U($l4 + 1312);
$t25 = ($t24 < 2);
if ($t25) { break 1; }
F292::run(($l4 + 1312) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1304, 0);
__storeI64($l4 + 1296, 1);
__storeI32($l4 + 1292, 0);
__storeI32($l4 + 1288, 266781);
F297::run(($l4 + 4312) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF);
__storeI64($l4 + 1280, 0);
__storeI64($l4 + 1272, 10);
__storeI32($l4 + 1268, 0);
__storeI32($l4 + 1264, 269873);
F297::run(($l4 + 4256) & 0xFFFFFFFF, ($l4 + 2064) & 0xFFFFFFFF, ($l4 + 1264) & 0xFFFFFFFF);
F292::run(($l4 + 2064) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l4 + 1208) & 0xFFFFFFFF, ($l4 + 4256) & 0xFFFFFFFF, 56);
$t26 = F302::run(($l4 + 1208) & 0xFFFFFFFF, $l12);
$l17 = $t26;
do {
$t27 = __loadI328U($l4 + 1208);
$t28 = ($t27 < 2);
if ($t28) { break 1; }
F292::run(($l4 + 1208) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 1152) & 0xFFFFFFFF, ($l4 + 4312) & 0xFFFFFFFF, 56);
$t29 = F302::run(($l4 + 1152) & 0xFFFFFFFF, $l17 * (0.5));
$l17 = $t29;
do {
$t30 = __loadI328U($l4 + 1152);
$t31 = ($t30 < 2);
if ($t31) { break 1; }
F292::run(($l4 + 1152) & 0xFFFFFFFF);
} while (false);
$t32 = F319::run($l5, $l17 + (2.0));
$l5 = $t32;
$t33 = $l7 & 1;
if ($t33) { break 2; }
$l7 = 1;
$l8 = $l16;
$l9 = $l16;
$l10 = $l15;
$l11 = $l15;
break 3;
} while (false);
F292::run(($l4 + 2064) & 0xFFFFFFFF);
break 2;
} while (false);
$t34 = F318::run($l11, $l15);
$l11 = $t34;
$t35 = F319::run($l10, $l15);
$l10 = $t35;
$t36 = F318::run($l9, $l16);
$l9 = $t36;
$t37 = F319::run($l8, $l16);
$l8 = $t37;
$l7 = 1;
} while (false);
$l13 = __add64($l13, 1);
continue 1;
}
break;
}
} while (false);
do {
do {
do {
$t38 = $l7 & 1;
if ($t38) { break 1; }
do {
$t39 = __loadI328U($l4 + 2232);
$t40 = ($t39 < 2);
if ($t40) { break 1; }
F292::run(($l4 + 2232) & 0xFFFFFFFF);
} while (false);
do {
$t41 = __loadI328U($l4 + 2288);
$t42 = ($t41 < 2);
if ($t42) { break 1; }
F292::run(($l4 + 2288) & 0xFFFFFFFF);
} while (false);
$t43 = __loadI328U($l4 + 2344);
$t44 = ($t43 < 2);
if ($t44) { break 3; }
$l14 = ($l4 + 2344) & 0xFFFFFFFF;
break 2;
} while (false);
F321::run(($l4 + 600) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF, $l11, $l10);
$t45 = __loadF64($l4 + 616);
$l12 = $t45;
$t46 = __loadF64($l4 + 608);
$l10 = $t46;
$t47 = __loadF64($l4 + 600);
$l17 = $t47;
F321::run(($l4 + 576) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, $l9, $l8);
$t48 = __loadF64($l4 + 592);
$l18 = $t48;
$t49 = __loadF64($l4 + 584);
$l9 = $t49;
$t50 = __loadF64($l4 + 576);
$l8 = $t50;
F317::run(($l4 + 2032) & 0xFFFFFFFF, $l1, $l2, $l3);
__storeI64($l4 + 1144, 0);
__storeI64($l4 + 1136, 4);
__storeI32($l4 + 1132, 0);
__storeI32($l4 + 1128, 270674);
F297::run(($l4 + 1072) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, ($l4 + 1128) & 0xFFFFFFFF);
do {
$t51 = __loadI328U($l4 + 1072);
$l14 = $t51;
$t52 = ($l14 < 2);
if ($t52) { break 1; }
F292::run(($l4 + 1072) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1064, 0);
__storeI64($l4 + 1056, 4);
__storeI32($l4 + 1052, 0);
__storeI32($l4 + 1048, 270674);
$l15 = ($l14) ? (60.0) : (42.0);
F297::run(($l4 + 992) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 1048) & 0xFFFFFFFF);
do {
$t53 = __loadI328U($l4 + 992);
$l14 = $t53;
$t54 = ($l14 < 2);
if ($t54) { break 1; }
F292::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
$t55 = __loadF64($l4 + 2040);
$l16 = $t55;
$t56 = __loadF64($l4 + 2048);
$t57 = F319::run($l15, $l5);
$t58 = __loadF64($l4 + 2032);
$l15 = $t58;
$l11 = $t57 + $l15;
$t59 = F319::run($l5, 22.0);
$t60 = F319::run(1.0, ($t56 - ($l11 - $l15)) - $t59);
$l19 = $t60;
$t61 = __loadF64($l4 + 2056);
$t62 = F319::run(($l14) ? (48.0) : (32.0), $l5);
$t63 = F319::run(1.0, ($t61 - $l5) - $t62);
$l20 = $t63;
__storeI64($l4 + 984, 0);
__storeI64($l4 + 976, 7);
__storeI32($l4 + 972, 0);
__storeI32($l4 + 968, 270247);
F297::run(($l4 + 912) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$t64 = __loadI328U($l4 + 912);
$l14 = $t64;
$l7 = (int)(($l14 === 1));
$t65 = __loadI328U($l4 + 920);
$l21 = $t65;
do {
$t66 = ($l14 < 2);
if ($t66) { break 1; }
F292::run(($l4 + 912) & 0xFFFFFFFF);
} while (false);
$l2 = $l5 + $l16;
$l14 = $l7 & $l21;
__storeI64($l4 + 904, 0);
__storeI64($l4 + 896, 7);
__storeI32($l4 + 892, 0);
__storeI32($l4 + 888, 270247);
F297::run(($l4 + 832) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, ($l4 + 888) & 0xFFFFFFFF);
$t67 = __loadI328U($l4 + 832);
$l7 = $t67;
$t68 = __loadI328U($l4 + 840);
$l21 = ((int)(($l7 === 1))) & $t68;
do {
$t69 = ($l7 < 2);
if ($t69) { break 1; }
F292::run(($l4 + 832) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 2025, $l21);
__storeI328($l4 + 2024, $l14);
__storeF64($l4 + 2016, $l18);
__storeF64($l4 + 2008, $l12);
__storeF64($l4 + 2000, $l9);
__storeF64($l4 + 1992, $l8);
__storeF64($l4 + 1984, $l10);
__storeF64($l4 + 1976, $l17);
__storeF64($l4 + 1968, $l20);
__storeF64($l4 + 1960, $l19);
__storeF64($l4 + 1952, $l2);
__storeF64($l4 + 1944, $l11);
__storeI64($l4 + 824, 0);
__storeI64($l4 + 816, 9);
$l14 = 0;
__storeI32($l4 + 812, 0);
__storeI32($l4 + 808, 270796);
F297::run(($l4 + 1888) & 0xFFFFFFFF, $l1, ($l4 + 808) & 0xFFFFFFFF);
__storeI64($l4 + 4552, 0);
__storeI64($l4 + 4544, 9);
__storeI32($l4 + 4540, 0);
__storeI32($l4 + 4536, 270599);
F297::run(($l4 + 4312) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 4536) & 0xFFFFFFFF);
__storeI64($l4 + 4528, 0);
__storeI64($l4 + 4520, 9);
__storeI32($l4 + 4516, 0);
__storeI32($l4 + 4512, 270599);
F297::run(($l4 + 4256) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, ($l4 + 4512) & 0xFFFFFFFF);
__storeI64($l4 + 4504, 0);
__storeI64($l4 + 4496, 4);
__storeI32($l4 + 4492, 0);
__storeI32($l4 + 4488, 263330);
F297::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 4488) & 0xFFFFFFFF);
$t70 = __loadI328U($l4 + 4064);
$l7 = $t70;
$t71 = __loadI328U($l4 + 4072);
$l21 = ((int)(($l7 !== 1))) | $t71;
do {
$t72 = ($l7 < 2);
if ($t72) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
do {
$t73 = (($l21 & 1) === 0);
if ($t73) { break 1; }
__storeI64($l4 + 4480, 0);
__storeI64($l4 + 4472, 4);
__storeI32($l4 + 4468, 0);
__storeI32($l4 + 4464, 263330);
F297::run(($l4 + 4008) & 0xFFFFFFFF, ($l4 + 4312) & 0xFFFFFFFF, ($l4 + 4464) & 0xFFFFFFFF);
$t74 = __loadI328U($l4 + 4008);
$l7 = $t74;
$t75 = __loadI328U($l4 + 4016);
$l14 = ((int)(($l7 !== 1))) | $t75;
$t76 = ($l7 < 2);
if ($t76) { break 1; }
F292::run(($l4 + 4008) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 4456, 0);
__storeI64($l4 + 4448, 4);
$l7 = 0;
__storeI32($l4 + 4444, 0);
__storeI32($l4 + 4440, 263330);
F297::run(($l4 + 3952) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, ($l4 + 4440) & 0xFFFFFFFF);
$t77 = __loadI328U($l4 + 3952);
$l21 = $t77;
$t78 = __loadI328U($l4 + 3960);
$l22 = ((int)(($l21 !== 1))) | $t78;
do {
$t79 = ($l21 < 2);
if ($t79) { break 1; }
F292::run(($l4 + 3952) & 0xFFFFFFFF);
} while (false);
do {
$t80 = (($l22 & 1) === 0);
if ($t80) { break 1; }
__storeI64($l4 + 4432, 0);
__storeI64($l4 + 4424, 4);
__storeI32($l4 + 4420, 0);
__storeI32($l4 + 4416, 263330);
F297::run(($l4 + 3824) & 0xFFFFFFFF, ($l4 + 4256) & 0xFFFFFFFF, ($l4 + 4416) & 0xFFFFFFFF);
$t81 = __loadI328U($l4 + 3824);
$l21 = $t81;
$t82 = __loadI328U($l4 + 3832);
$l7 = ((int)(($l21 !== 1))) | $t82;
$t83 = ($l21 < 2);
if ($t83) { break 1; }
F292::run(($l4 + 3824) & 0xFFFFFFFF);
} while (false);
$l5 = $l2 + $l20;
$l3 = $l10 + ($l12 * (1.0E-7));
$l14 = $l14 & 1;
$l13 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = ($l13 === 512);
if ($t84) { break 2; }
do {
$l15 = $l17 + ($l12 * (__u64tof($l13)));
$t85 = (((int)(($l15 > $l3))) === 0);
if ($t85) { break 1; }
$t86 = __loadI328U($l4 + 4312);
$t87 = ($t86 >= 2);
if ($t87) { break 4; }
break 5;
} while (false);
$t88 = F710::run(($l4 + 1944) & 0xFFFFFFFF, $l15);
$l16 = $t88;
do {
$t89 = ($l14 === 0);
if ($t89) { break 1; }
__storeI64($l4 + 4408, 0);
__storeI64($l4 + 4400, 9);
__storeI32($l4 + 4396, 0);
__storeI32($l4 + 4392, 270826);
F297::run(($l4 + 3744) & 0xFFFFFFFF, ($l4 + 4312) & 0xFFFFFFFF, ($l4 + 4392) & 0xFFFFFFFF);
__storeI64($l4 + 4384, 0);
__storeI64($l4 + 4376, 7);
__storeI32($l4 + 4372, 0);
__storeI32($l4 + 4368, 272289);
F618::run($l0, $l16, $l2, $l16, $l5, ($l4 + 3744) & 0xFFFFFFFF, ($l4 + 4368) & 0xFFFFFFFF);
$t90 = __loadI328U($l4 + 3744);
$t91 = ($t90 < 2);
if ($t91) { break 1; }
F292::run(($l4 + 3744) & 0xFFFFFFFF);
} while (false);
F711::run($l0, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF, $l15, $l16, $l5, 1);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t92 = __loadI328U($l4 + 4312);
$t93 = ($t92 < 2);
if ($t93) { break 2; }
} while (false);
F292::run(($l4 + 4312) & 0xFFFFFFFF);
} while (false);
$l3 = $l11 + $l19;
$l12 = $l9 + ($l18 * (1.0E-7));
$l14 = $l7 & 1;
$l13 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l13 === 512);
if ($t94) { break 2; }
do {
$l15 = $l8 + ($l18 * (__u64tof($l13)));
$t95 = (((int)(($l15 > $l12))) === 0);
if ($t95) { break 1; }
$t96 = __loadI328U($l4 + 4256);
$t97 = ($t96 >= 2);
if ($t97) { break 4; }
break 5;
} while (false);
$t98 = F712::run(($l4 + 1944) & 0xFFFFFFFF, $l15);
$l16 = $t98;
do {
$t99 = ($l14 === 0);
if ($t99) { break 1; }
__storeI64($l4 + 4136, 0);
__storeI64($l4 + 4128, 9);
__storeI32($l4 + 4124, 0);
__storeI32($l4 + 4120, 270826);
F297::run(($l4 + 3568) & 0xFFFFFFFF, ($l4 + 4256) & 0xFFFFFFFF, ($l4 + 4120) & 0xFFFFFFFF);
__storeI64($l4 + 3944, 0);
__storeI64($l4 + 3936, 7);
__storeI32($l4 + 3932, 0);
__storeI32($l4 + 3928, 272289);
F618::run($l0, $l11, $l16, $l3, $l16, ($l4 + 3568) & 0xFFFFFFFF, ($l4 + 3928) & 0xFFFFFFFF);
$t100 = __loadI328U($l4 + 3568);
$t101 = ($t100 < 2);
if ($t101) { break 1; }
F292::run(($l4 + 3568) & 0xFFFFFFFF);
} while (false);
F711::run($l0, ($l4 + 2288) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF, $l15, $l11, $l16, 0);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t102 = __loadI328U($l4 + 4256);
$t103 = ($t102 < 2);
if ($t103) { break 2; }
} while (false);
F292::run(($l4 + 4256) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3920, 0);
__storeI64($l4 + 3912, 8);
__storeI32($l4 + 3908, 0);
__storeI32($l4 + 3904, 270609);
F297::run(($l4 + 4200) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 3904) & 0xFFFFFFFF);
__storeI64($l4 + 3896, 0);
__storeI64($l4 + 3888, 8);
__storeI32($l4 + 3884, 0);
__storeI32($l4 + 3880, 270609);
F297::run(($l4 + 4144) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, ($l4 + 3880) & 0xFFFFFFFF);
__storeI64($l4 + 3816, 0);
__storeI64($l4 + 3808, 4);
__storeI32($l4 + 3804, 0);
__storeI32($l4 + 3800, 263330);
F297::run(($l4 + 3488) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 3800) & 0xFFFFFFFF);
$t104 = __loadI328U($l4 + 3488);
$l14 = $t104;
$t105 = __loadI328U($l4 + 3496);
$l7 = ((int)(($l14 !== 1))) | $t105;
do {
$t106 = ($l14 < 2);
if ($t106) { break 1; }
F292::run(($l4 + 3488) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t107 = (($l7 & 1) === 0);
if ($t107) { break 1; }
__storeI64($l4 + 3736, 0);
__storeI64($l4 + 3728, 4);
__storeI32($l4 + 3724, 0);
__storeI32($l4 + 3720, 263330);
F297::run(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 4200) & 0xFFFFFFFF, ($l4 + 3720) & 0xFFFFFFFF);
$t108 = __loadI328U($l4 + 3408);
$l14 = $t108;
$t109 = __loadI328U($l4 + 3416);
$l7 = ((int)(($l14 !== 1))) | $t109;
do {
$t110 = ($l14 < 2);
if ($t110) { break 1; }
F292::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
$t111 = (($l7 & 1) === 0);
if ($t111) { break 2; }
__storeI64($l4 + 3712, 0);
__storeI64($l4 + 3704, 9);
__storeI32($l4 + 3700, 0);
__storeI32($l4 + 3696, 270826);
F297::run(($l4 + 3328) & 0xFFFFFFFF, ($l4 + 4200) & 0xFFFFFFFF, ($l4 + 3696) & 0xFFFFFFFF);
do {
$t112 = __loadI328U($l4 + 4200);
$t113 = ($t112 < 2);
if ($t113) { break 1; }
F292::run(($l4 + 4200) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3688, 0);
__storeI64($l4 + 3680, 7);
__storeI32($l4 + 3676, 0);
__storeI32($l4 + 3672, 300992);
F618::run($l0, $l11, $l5, $l3, $l5, ($l4 + 3328) & 0xFFFFFFFF, ($l4 + 3672) & 0xFFFFFFFF);
$t114 = __loadI328U($l4 + 3328);
$t115 = ($t114 < 2);
if ($t115) { break 4; }
$l14 = ($l4 + 3328) & 0xFFFFFFFF;
break 3;
} while (false);
$t116 = __loadI328U($l4 + 4200);
$t117 = ($t116 < 2);
if ($t117) { break 3; }
$l14 = ($l4 + 4200) & 0xFFFFFFFF;
break 2;
} while (false);
$t118 = __loadI328U($l4 + 4200);
$t119 = ($t118 < 2);
if ($t119) { break 2; }
$l14 = ($l4 + 4200) & 0xFFFFFFFF;
} while (false);
F292::run($l14);
} while (false);
__storeI64($l4 + 3664, 0);
__storeI64($l4 + 3656, 4);
__storeI32($l4 + 3652, 0);
__storeI32($l4 + 3648, 263330);
F297::run(($l4 + 3224) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, ($l4 + 3648) & 0xFFFFFFFF);
$t120 = __loadI328U($l4 + 3224);
$l14 = $t120;
$t121 = __loadI328U($l4 + 3232);
$l7 = ((int)(($l14 !== 1))) | $t121;
do {
$t122 = ($l14 < 2);
if ($t122) { break 1; }
F292::run(($l4 + 3224) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t123 = (($l7 & 1) === 0);
if ($t123) { break 1; }
__storeI64($l4 + 3640, 0);
__storeI64($l4 + 3632, 4);
__storeI32($l4 + 3628, 0);
__storeI32($l4 + 3624, 263330);
F297::run(($l4 + 3144) & 0xFFFFFFFF, ($l4 + 4144) & 0xFFFFFFFF, ($l4 + 3624) & 0xFFFFFFFF);
$t124 = __loadI328U($l4 + 3144);
$l14 = $t124;
$t125 = __loadI328U($l4 + 3152);
$l7 = ((int)(($l14 !== 1))) | $t125;
do {
$t126 = ($l14 < 2);
if ($t126) { break 1; }
F292::run(($l4 + 3144) & 0xFFFFFFFF);
} while (false);
$t127 = (($l7 & 1) === 0);
if ($t127) { break 2; }
__storeI64($l4 + 3560, 0);
__storeI64($l4 + 3552, 9);
__storeI32($l4 + 3548, 0);
__storeI32($l4 + 3544, 270826);
F297::run(($l4 + 2776) & 0xFFFFFFFF, ($l4 + 4144) & 0xFFFFFFFF, ($l4 + 3544) & 0xFFFFFFFF);
do {
$t128 = __loadI328U($l4 + 4144);
$t129 = ($t128 < 2);
if ($t129) { break 1; }
F292::run(($l4 + 4144) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3480, 0);
__storeI64($l4 + 3472, 7);
__storeI32($l4 + 3468, 0);
__storeI32($l4 + 3464, 300992);
F618::run($l0, $l11, $l2, $l11, $l5, ($l4 + 2776) & 0xFFFFFFFF, ($l4 + 3464) & 0xFFFFFFFF);
$t130 = __loadI328U($l4 + 2776);
$t131 = ($t130 < 2);
if ($t131) { break 4; }
$l14 = ($l4 + 2776) & 0xFFFFFFFF;
break 3;
} while (false);
$t132 = __loadI328U($l4 + 4144);
$t133 = ($t132 < 2);
if ($t133) { break 3; }
$l14 = ($l4 + 4144) & 0xFFFFFFFF;
break 2;
} while (false);
$t134 = __loadI328U($l4 + 4144);
$t135 = ($t134 < 2);
if ($t135) { break 2; }
$l14 = ($l4 + 4144) & 0xFFFFFFFF;
} while (false);
F292::run($l14);
} while (false);
__storeI64($l4 + 3400, 0);
__storeI64($l4 + 3392, 4);
__storeI32($l4 + 3388, 0);
__storeI32($l4 + 3384, 270674);
F297::run(($l4 + 2696) & 0xFFFFFFFF, ($l4 + 2344) & 0xFFFFFFFF, ($l4 + 3384) & 0xFFFFFFFF);
F314::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 2696) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t136 = __loadI64($l4 + 568);
$l13 = $t136;
__storeI64($l4 + 3320, $l13);
$t137 = __loadI64($l4 + 560);
__storeI64($l4 + 3312, $t137);
$t138 = __loadI64($l4 + 552);
__storeI64($l4 + 3304, $t138);
do {
$t139 = __loadI328U($l4 + 2696);
$t140 = ($t139 < 2);
if ($t140) { break 1; }
F292::run(($l4 + 2696) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3296, 0);
__storeI64($l4 + 3288, 6);
__storeI32($l4 + 3284, 0);
__storeI32($l4 + 3280, 270936);
__storeI328($l4 + 2616, 0);
__storeI64($l4 + 3216, 0);
__storeI64($l4 + 3208, 7);
__storeI32($l4 + 3204, 0);
__storeI32($l4 + 3200, 300981);
F324::run($l0, ($l4 + 3304) & 0xFFFFFFFF, $l11 + ($l19 * (0.5)), $l5 + (34.0), ($l4 + 3280) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF, ($l4 + 2616) & 0xFFFFFFFF, 12.0, ($l4 + 3200) & 0xFFFFFFFF);
do {
$t141 = ($l13 < 1);
if ($t141) { break 1; }
F61::run(($l4 + 3304) & 0xFFFFFFFF);
$t142 = __loadI64($l4 + 3296);
$t143 = ($t142 < 1);
if ($t143) { break 1; }
F61::run(($l4 + 3280) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l4 + 2456) & 0xFFFFFFFF, 0, 48);
__storeI64($l4 + 3136, 0);
__storeI64($l4 + 3128, 6);
__storeI32($l4 + 3124, 0);
__storeI32($l4 + 3120, 270181);
F628::run(($l4 + 2560) & 0xFFFFFFFF);
F629::run(($l4 + 2456) & 0xFFFFFFFF, ($l4 + 3120) & 0xFFFFFFFF, ($l4 + 2560) & 0xFFFFFFFF);
do {
$t144 = __loadI328U($l4 + 2560);
$t145 = ($t144 < 2);
if ($t145) { break 1; }
F292::run(($l4 + 2560) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3112, 0);
__storeI64($l4 + 3104, 4);
__storeI32($l4 + 3100, 0);
__storeI32($l4 + 3096, 270674);
F297::run(($l4 + 2504) & 0xFFFFFFFF, ($l4 + 2288) & 0xFFFFFFFF, ($l4 + 3096) & 0xFFFFFFFF);
F314::run(($l4 + 528) & 0xFFFFFFFF, ($l4 + 2504) & 0xFFFFFFFF, 309776, 0, 0, 0);
$t146 = __loadI64($l4 + 544);
$l13 = $t146;
__storeI64($l4 + 3088, $l13);
$t147 = __loadI64($l4 + 536);
__storeI64($l4 + 3080, $t147);
$t148 = __loadI64($l4 + 528);
__storeI64($l4 + 3072, $t148);
do {
$t149 = __loadI328U($l4 + 2504);
$t150 = ($t149 < 2);
if ($t150) { break 1; }
F292::run(($l4 + 2504) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3064, 0);
__storeI64($l4 + 3056, 6);
__storeI32($l4 + 3052, 0);
__storeI32($l4 + 3048, 270936);
$t151 = __loadI64($l4 + 2456);
__storeI64($l4 + 2408, $t151);
$t152 = __loadI64($l4 + 2464);
__storeI64($l4 + 2416, $t152);
$t153 = __loadI64($l4 + 2472);
__storeI64($l4 + 2424, $t153);
$t154 = __loadI64($l4 + 2480);
__storeI64($l4 + 2432, $t154);
$t155 = __loadI64($l4 + 2488);
__storeI64($l4 + 2440, $t155);
$t156 = __loadI64($l4 + 2496);
__storeI64($l4 + 2448, $t156);
__storeI328($l4 + 2400, 5);
__storeI64($l4 + 3040, 0);
__storeI64($l4 + 3032, 7);
__storeI32($l4 + 3028, 0);
__storeI32($l4 + 3024, 300981);
F324::run($l0, ($l4 + 3072) & 0xFFFFFFFF, 11.0, $l2 + ($l20 * (0.5)), ($l4 + 3048) & 0xFFFFFFFF, ($l4 + 2400) & 0xFFFFFFFF, ($l4 + 1888) & 0xFFFFFFFF, 12.0, ($l4 + 3024) & 0xFFFFFFFF);
do {
$t157 = ($l13 < 1);
if ($t157) { break 1; }
F61::run(($l4 + 3072) & 0xFFFFFFFF);
$t158 = __loadI64($l4 + 3064);
$t159 = ($t158 < 1);
if ($t159) { break 1; }
F61::run(($l4 + 3048) & 0xFFFFFFFF);
} while (false);
F292::run(($l4 + 2400) & 0xFFFFFFFF);
do {
$t160 = __loadI328U($l4 + 1888);
$t161 = ($t160 < 2);
if ($t161) { break 1; }
F292::run(($l4 + 1888) & 0xFFFFFFFF);
} while (false);
do {
$t162 = __loadI328U($l4 + 2288);
$t163 = ($t162 < 2);
if ($t163) { break 1; }
F292::run(($l4 + 2288) & 0xFFFFFFFF);
} while (false);
do {
$t164 = __loadI328U($l4 + 2344);
$t165 = ($t164 < 2);
if ($t165) { break 1; }
F292::run(($l4 + 2344) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 800, 0);
__storeI64($l4 + 792, 18);
__storeI32($l4 + 788, 0);
__storeI32($l4 + 784, 263381);
F297::run(($l4 + 728) & 0xFFFFFFFF, $l1, ($l4 + 784) & 0xFFFFFFFF);
F325::run($l0, ($l4 + 728) & 0xFFFFFFFF);
do {
$t166 = __loadI328U($l4 + 728);
$t167 = ($t166 < 2);
if ($t167) { break 1; }
F292::run(($l4 + 728) & 0xFFFFFFFF);
} while (false);
$l23 = (($l4 + 4392) & 0xFFFFFFFF);
$l24 = (($l4 + 4416) & 0xFFFFFFFF);
$l25 = (($l4 + 4440) & 0xFFFFFFFF);
$l26 = (($l4 + 4464) & 0xFFFFFFFF);
$l27 = (($l4 + 4488) & 0xFFFFFFFF);
$l28 = (($l4 + 4512) & 0xFFFFFFFF);
$l29 = (($l4 + 4536) & 0xFFFFFFFF);
$l30 = 0;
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
$t168 = F313::run(($l4 + 2232) & 0xFFFFFFFF);
$t169 = !__ltu64($l30, $t168);
if ($t169) { break 1; }
F305::run(($l4 + 1832) & 0xFFFFFFFF, ($l4 + 2232) & 0xFFFFFFFF, $l30);
__storeI64($l4 + 720, 0);
__storeI64($l4 + 712, 4);
__storeI32($l4 + 708, 0);
__storeI32($l4 + 704, 270504);
F297::run(($l4 + 648) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 704) & 0xFFFFFFFF);
F314::run(($l4 + 504) & 0xFFFFFFFF, ($l4 + 648) & 0xFFFFFFFF, 266284, 0, 7, 0);
$t170 = __loadI64($l4 + 520);
$l13 = $t170;
$t171 = __loadI64($l4 + 512);
$l6 = $t171;
$t172 = __loadI32($l4 + 508);
$l7 = $t172;
$t173 = __loadI32($l4 + 504);
$l14 = $t173;
do {
$t174 = __loadI328U($l4 + 648);
$t175 = ($t174 < 2);
if ($t175) { break 1; }
F292::run(($l4 + 648) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1812, $l7);
__storeI32($l4 + 1808, $l14);
__storeI64($l4 + 1824, $l13);
__storeI64($l4 + 1816, $l6);
$l7 = 0;
$l21 = (int)(($l13 < -6917529027641081856));
$l6 = __add64((($l21) ? ((__shru64($l13, 56)) & 31) : $l6), -4);
$t176 = __ltu64(3, $l6);
if ($t176) { break 6; }
$t177 = ($l6 & 0xFFFFFFFF);
if ($t177 === 0) { break 5; } elseif ($t177 === 1) { break 6; } elseif ($t177 === 2) { break 3; } elseif ($t177 === 3) { break 2; } else { break 5; }
} while (false);
$t178 = __loadI328U($l4 + 2232);
$t179 = ($t178 < 2);
if ($t179) { break 12; }
$l14 = ($l4 + 2232) & 0xFFFFFFFF;
break 11;
} while (false);
$t180 = F20::run(($l21) ? (($l4 + 1808) & 0xFFFFFFFF) : $l14, 266284, 7);
$t181 = $t180;
if ($t181) { break 4; }
$t182 = ($l13 >= 1);
if ($t182) { break 2; }
break 5;
} while (false);
$t183 = F20::run(($l21) ? (($l4 + 1808) & 0xFFFFFFFF) : $l14, 270966, 6);
$t184 = $t183;
if ($t184) { break 3; }
$t185 = ($l13 < 1);
if ($t185) { break 4; }
} while (false);
F61::run(($l4 + 1808) & 0xFFFFFFFF);
break 3;
} while (false);
$t186 = __loadI32((($l21) ? (($l4 + 1808) & 0xFFFFFFFF) : $l14));
$l7 = (int)(($t186 === 1701734764));
} while (false);
do {
$t187 = ($l13 < 1);
if ($t187) { break 1; }
F61::run(($l4 + 1808) & 0xFFFFFFFF);
} while (false);
$t188 = ($l7 === 0);
if ($t188) { break 2; }
} while (false);
F326::run(($l4 + 480) & 0xFFFFFFFF, $l1, $l30);
$t189 = __loadI64($l4 + 496);
$l31 = $t189;
__storeI64($l4 + 640, $l31);
$t190 = __loadI64($l4 + 488);
__storeI64($l4 + 632, $t190);
$t191 = __loadI64($l4 + 480);
__storeI64($l4 + 624, $t191);
__storeI64($l4 + 3816, 0);
__storeI64($l4 + 3808, 4);
__storeI32($l4 + 3804, 0);
__storeI32($l4 + 3800, 270504);
F297::run(($l4 + 3744) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3800) & 0xFFFFFFFF);
F314::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 3744) & 0xFFFFFFFF, 266284, 0, 7, 0);
$t192 = __loadI64($l4 + 472);
$l32 = $t192;
$t193 = __loadI64($l4 + 464);
$l13 = $t193;
$t194 = __loadI32($l4 + 460);
$l7 = $t194;
$t195 = __loadI32($l4 + 456);
$l14 = $t195;
do {
$t196 = __loadI328U($l4 + 3744);
$t197 = ($t196 < 2);
if ($t197) { break 1; }
F292::run(($l4 + 3744) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 4372, $l7);
__storeI32($l4 + 4368, $l14);
__storeI64($l4 + 3736, 0);
$l7 = 0;
__storeI32($l4 + 3724, 0);
__storeI32($l4 + 3720, 272415);
__storeI64($l4 + 3728, 4);
__storeI64($l4 + 4376, $l13);
__storeI64($l4 + 4384, $l32);
F297::run(($l4 + 4312) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3720) & 0xFFFFFFFF);
__storeI64($l4 + 3712, 0);
__storeI64($l4 + 3704, 9);
__storeI32($l4 + 3700, 0);
__storeI32($l4 + 3696, 270816);
F297::run(($l4 + 4256) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3696) & 0xFFFFFFFF);
__storeI64($l4 + 3688, 0);
__storeI64($l4 + 3680, 9);
__storeI32($l4 + 3676, 0);
__storeI32($l4 + 3672, 270826);
F297::run(($l4 + 4200) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3672) & 0xFFFFFFFF);
__storeI64($l4 + 3664, 0);
__storeI64($l4 + 3656, 9);
__storeI32($l4 + 3652, 0);
__storeI32($l4 + 3648, 270846);
F297::run(($l4 + 4144) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3648) & 0xFFFFFFFF);
__storeI64($l4 + 3640, 0);
__storeI64($l4 + 3632, 8);
__storeI32($l4 + 3628, 0);
__storeI32($l4 + 3624, 270590);
F297::run(($l4 + 3568) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3624) & 0xFFFFFFFF);
do {
$l33 = (int)(($l32 < -6917529027641081856));
$l34 = ($l33) ? ((__shru64($l32, 56)) & 31) : $l13;
$t198 = ($l34 !== 4);
if ($t198) { break 1; }
$t199 = __loadI32((($l33) ? (($l4 + 4368) & 0xFFFFFFFF) : $l14));
$l7 = (int)(($t199 === 1701734764));
} while (false);
$t200 = __loadI328U($l4 + 3576);
$l21 = $t200;
do {
$t201 = __loadI328U($l4 + 3568);
$l22 = $t201;
$t202 = ($l22 < 2);
if ($t202) { break 1; }
F292::run(($l4 + 3568) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3560, 0);
__storeI64($l4 + 3552, 12);
__storeI32($l4 + 3548, 0);
__storeI32($l4 + 3544, 265610);
F297::run(($l4 + 3488) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3544) & 0xFFFFFFFF);
$t203 = __loadI328U($l4 + 3496);
$l35 = $t203;
do {
$t204 = __loadI328U($l4 + 3488);
$l36 = $t204;
$t205 = ($l36 < 2);
if ($t205) { break 1; }
F292::run(($l4 + 3488) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3480, 0);
__storeI64($l4 + 3472, 6);
__storeI32($l4 + 3468, 0);
__storeI32($l4 + 3464, 268204);
F297::run(($l4 + 3408) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3464) & 0xFFFFFFFF);
F314::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 3408) & 0xFFFFFFFF, 270943, 0, 6, 0);
$t206 = __loadI64($l4 + 448);
$l37 = $t206;
__storeI64($l4 + 4136, $l37);
$t207 = __loadI64($l4 + 440);
__storeI64($l4 + 4128, $t207);
$t208 = __loadI64($l4 + 432);
__storeI64($l4 + 4120, $t208);
do {
$t209 = __loadI328U($l4 + 3408);
$t210 = ($t209 < 2);
if ($t210) { break 1; }
F292::run(($l4 + 3408) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3400, 0);
__storeI64($l4 + 3392, 10);
__storeI32($l4 + 3388, 0);
__storeI32($l4 + 3384, 269873);
F297::run(($l4 + 3328) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3384) & 0xFFFFFFFF);
$t211 = F302::run(($l4 + 3328) & 0xFFFFFFFF, 6.0);
$l3 = $t211;
do {
$t212 = __loadI328U($l4 + 3328);
$t213 = ($t212 < 2);
if ($t213) { break 1; }
F292::run(($l4 + 3328) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 3320, 0);
__storeI64($l4 + 3312, 6);
__storeI32($l4 + 3308, 0);
__storeI32($l4 + 3304, 268793);
F297::run(($l4 + 2560) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3304) & 0xFFFFFFFF);
__storeI64($l4 + 3296, 0);
__storeI64($l4 + 3288, 6);
__storeI32($l4 + 3284, 0);
__storeI32($l4 + 3280, 268793);
F297::run(($l4 + 3224) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3280) & 0xFFFFFFFF);
$t214 = __loadI328U($l4 + 3224);
$l38 = $t214;
$t215 = __loadI328U($l4 + 3232);
$l39 = ((int)(($l38 === 1))) & $t215;
do {
$t216 = ($l38 < 2);
if ($t216) { break 1; }
F292::run(($l4 + 3224) & 0xFFFFFFFF);
} while (false);
$l36 = (int)(($l36 === 1));
$t217 = __loadI328U($l4 + 2560);
$l38 = $t217;
$t218 = F302::run(($l4 + 2560) & 0xFFFFFFFF, ($l39) ? (0.5) : (0.0));
$l20 = $t218;
do {
$t219 = ($l38 < 2);
if ($t219) { break 1; }
F292::run(($l4 + 2560) & 0xFFFFFFFF);
} while (false);
$l22 = (int)(($l22 === 1));
$l35 = $l36 & $l35;
__storeI64($l4 + 3216, 0);
__storeI64($l4 + 3208, 12);
__storeI32($l4 + 3204, 0);
__storeI32($l4 + 3200, 270188);
F297::run(($l4 + 3144) & 0xFFFFFFFF, ($l4 + 1832) & 0xFFFFFFFF, ($l4 + 3200) & 0xFFFFFFFF);
$t220 = F302::run(($l4 + 3144) & 0xFFFFFFFF, 0.0);
$l2 = $t220;
do {
$t221 = __loadI328U($l4 + 3144);
$t222 = ($t221 < 2);
if ($t222) { break 1; }
F292::run(($l4 + 3144) & 0xFFFFFFFF);
} while (false);
$l21 = ($l22) ? $l21 : $l7;
$l13 = 0;
__storeI64($l4 + 2424, 0);
__storeI64($l4 + 2416, 0);
__storeI64($l4 + 2408, 0);
__storeI64($l4 + 2400, 0);
__storeI64($l4 + 2456, 0);
__storeI64($l4 + 2464, 0);
__storeI64($l4 + 2472, 0);
__storeI64($l4 + 2480, 0);
$l22 = $l35 ^ 1;
$l35 = ($l33) ? (($l4 + 4368) & 0xFFFFFFFF) : $l14;
$l19 = 0.0;
$l33 = 0;
$t223 = F712::run(($l4 + 1944) & 0xFFFFFFFF, 0.0);
$l5 = $t223;
$l11 = 0.0;
$l12 = 0.0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t224 = F313::run(($l4 + 4312) & 0xFFFFFFFF);
$l6 = $t224;
$l6 = (__ltu64($l13, $l6)) ? $l6 : $l13;
do {
do {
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
$t225 = ($l6 === $l13);
if ($t225) { break 1; }
F305::run(($l4 + 4064) & 0xFFFFFFFF, ($l4 + 4312) & 0xFFFFFFFF, $l13);
__storeI64($l4 + 3136, 0);
__storeI64($l4 + 3128, 1);
__storeI32($l4 + 3124, 0);
__storeI32($l4 + 3120, 263293);
F297::run(($l4 + 4008) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 3120) & 0xFFFFFFFF);
__storeI64($l4 + 3112, 0);
__storeI64($l4 + 3104, 1);
__storeI32($l4 + 3100, 0);
__storeI32($l4 + 3096, 263119);
F297::run(($l4 + 3952) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 3096) & 0xFFFFFFFF);
$t226 = F302::run(($l4 + 4008) & 0xFFFFFFFF, 0.0);
$l15 = $t226;
$t227 = F302::run(($l4 + 3952) & 0xFFFFFFFF, 0.0);
$l16 = $t227;
$l14 = ((((int)(($l15 < $l17))) | ((int)(($l16 < $l8)))) | ((int)(($l15 > $l10)))) | ((int)(($l16 > $l9)));
$t228 = __loadI328U($l4 + 4008);
$l7 = $t228;
$t229 = ($l7 < 2);
if ($t229) { break 2; }
F292::run(($l4 + 4008) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t230 = ($l37 < 1);
if ($t230) { break 1; }
F61::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
do {
$t231 = __loadI328U($l4 + 4256);
$t232 = ($t231 < 2);
if ($t232) { break 1; }
F292::run(($l4 + 4256) & 0xFFFFFFFF);
} while (false);
do {
$t233 = __loadI328U($l4 + 4312);
$t234 = ($t233 < 2);
if ($t234) { break 1; }
F292::run(($l4 + 4312) & 0xFFFFFFFF);
} while (false);
$t235 = ($l32 >= 1);
if ($t235) { break 12; }
break 13;
} while (false);
$t236 = $l7;
if ($t236) { break 1; }
$t237 = __loadI328U($l4 + 3952);
$t238 = ($t237 < 2);
if ($t238) { break 2; }
F292::run(($l4 + 3952) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t239 = __loadI328U($l4 + 3952);
$l7 = $t239;
$t240 = ($l7 < 2);
if ($t240) { break 1; }
F292::run(($l4 + 3952) & 0xFFFFFFFF);
} while (false);
$t241 = ((($l14 ^ 4294967295) & ((int)(($l7 !== 0)))) === 0);
if ($t241) { break 1; }
$t242 = F710::run(($l4 + 1944) & 0xFFFFFFFF, $l15);
$l15 = $t242;
$t243 = F712::run(($l4 + 1944) & 0xFFFFFFFF, $l16);
$l16 = $t243;
$t244 = (($l21 & 1) === 0);
if ($t244) { break 8; }
$t245 = $l33 & 1;
if ($t245) { break 5; }
__storeI64($l4 + 3944, 0);
__storeI32($l4 + 3932, 0);
__storeI32($l4 + 3928, 273465);
__storeI64($l4 + 3936, 1);
F303::run(($l4 + 408) & 0xFFFFFFFF, $l15);
$t246 = __loadI64($l4 + 424);
__storeI64($l4 + 3088, $t246);
$t247 = __loadI64($l4 + 416);
__storeI64($l4 + 3080, $t247);
$t248 = __loadI64($l4 + 408);
__storeI64($l4 + 3072, $t248);
F300::run(($l4 + 3072) & 0xFFFFFFFF, ($l4 + 3928) & 0xFFFFFFFF);
do {
$t249 = __loadI64($l4 + 3088);
$t250 = ($t249 < 1);
if ($t250) { break 1; }
F61::run(($l4 + 3072) & 0xFFFFFFFF);
} while (false);
$t251 = __loadI64($l4 + 3936);
$l6 = $t251;
$t252 = __loadI64($l4 + 3944);
$l40 = $t252;
$t253 = ($l40 < 1);
if ($t253) { break 3; }
$t254 = !__ltu64($l6, $l40);
if ($t254) { break 3; }
$t255 = __loadI32($l4 + 3928);
__storeI328((($t255 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 4;
} while (false);
do {
$t256 = __loadI328U($l4 + 4064);
$t257 = ($t256 < 2);
if ($t257) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
do {
$t258 = (($l21 & ($l14 | $l22)) !== 1);
if ($t258) { break 1; }
F636::run($l0, ($l4 + 2400) & 0xFFFFFFFF, $l12, $l5, $l11, $l5, ($l4 + 4200) & 0xFFFFFFFF, ($l4 + 4144) & 0xFFFFFFFF, ($l4 + 624) & 0xFFFFFFFF);
__storeI64($l4 + 2424, 0);
$l33 = 0;
} while (false);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
__storeI64($l4 + 4552, $l40);
__storeI64($l4 + 4544, $l6);
$t259 = __loadI64($l4 + 3928);
__storeI64($l4 + 4536, $t259);
F301::run(($l4 + 384) & 0xFFFFFFFF, $l29, 306681, 1, 3270693371);
$t260 = __loadI64($l4 + 400);
__storeI64($l4 + 3944, $t260);
$t261 = __loadI64($l4 + 384);
__storeI64($l4 + 3928, $t261);
$t262 = __loadI64($l4 + 392);
$l6 = $t262;
} while (false);
__storeI64($l4 + 3936, $l6);
F303::run(($l4 + 360) & 0xFFFFFFFF, $l16);
$t263 = __loadI64($l4 + 376);
__storeI64($l4 + 3064, $t263);
$t264 = __loadI64($l4 + 368);
__storeI64($l4 + 3056, $t264);
$t265 = __loadI64($l4 + 360);
__storeI64($l4 + 3048, $t265);
F300::run(($l4 + 3048) & 0xFFFFFFFF, ($l4 + 3928) & 0xFFFFFFFF);
do {
$t266 = __loadI64($l4 + 3064);
$t267 = ($t266 < 1);
if ($t267) { break 1; }
F61::run(($l4 + 3048) & 0xFFFFFFFF);
} while (false);
F89::run(($l4 + 2400) & 0xFFFFFFFF, ($l4 + 3928) & 0xFFFFFFFF);
do {
$t268 = __loadI64($l4 + 3944);
$t269 = ($t268 < 1);
if ($t269) { break 1; }
$l14 = ($l4 + 3928) & 0xFFFFFFFF;
$l12 = $l15;
break 3;
} while (false);
$l33 = 1;
$l19 = $l16;
$l11 = $l15;
$l12 = $l15;
break 4;
} while (false);
do {
do {
do {
$t270 = ($l20 > (0.0));
if ($t270) { break 1; }
__storeI64($l4 + 3896, 0);
__storeI64($l4 + 3888, 2);
__storeI32($l4 + 3884, 0);
__storeI32($l4 + 3880, 273509);
F303::run(($l4 + 336) & 0xFFFFFFFF, $l15);
$t271 = __loadI64($l4 + 352);
__storeI64($l4 + 2896, $t271);
$t272 = __loadI64($l4 + 344);
__storeI64($l4 + 2888, $t272);
$t273 = __loadI64($l4 + 336);
__storeI64($l4 + 2880, $t273);
F300::run(($l4 + 2880) & 0xFFFFFFFF, ($l4 + 3880) & 0xFFFFFFFF);
$t274 = __loadI64($l4 + 2896);
$t275 = ($t274 >= 1);
if ($t275) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 3920, 0);
__storeI64($l4 + 3912, 2);
__storeI32($l4 + 3908, 0);
__storeI32($l4 + 3904, 277768);
$l18 = ($l20 * ($l15 - $l11)) * (0.5);
F303::run(($l4 + 264) & 0xFFFFFFFF, $l11 + $l18);
$t276 = __loadI64($l4 + 280);
__storeI64($l4 + 3040, $t276);
$t277 = __loadI64($l4 + 272);
__storeI64($l4 + 3032, $t277);
$t278 = __loadI64($l4 + 264);
__storeI64($l4 + 3024, $t278);
F300::run(($l4 + 3024) & 0xFFFFFFFF, ($l4 + 3904) & 0xFFFFFFFF);
do {
$t279 = __loadI64($l4 + 3040);
$t280 = ($t279 < 1);
if ($t280) { break 1; }
F61::run(($l4 + 3024) & 0xFFFFFFFF);
} while (false);
$t281 = __loadI64($l4 + 3912);
$l6 = $t281;
do {
do {
$t282 = __loadI64($l4 + 3920);
$l40 = $t282;
$t283 = ($l40 < 1);
if ($t283) { break 1; }
$t284 = !__ltu64($l6, $l40);
if ($t284) { break 1; }
$t285 = __loadI32($l4 + 3904);
__storeI328((($t285 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 2;
} while (false);
__storeI64($l4 + 4504, $l40);
__storeI64($l4 + 4496, $l6);
$t286 = __loadI64($l4 + 3904);
__storeI64($l4 + 4488, $t286);
F301::run(($l4 + 240) & 0xFFFFFFFF, $l27, 306681, 1, 3270693371);
$t287 = __loadI64($l4 + 256);
__storeI64($l4 + 3920, $t287);
$t288 = __loadI64($l4 + 240);
__storeI64($l4 + 3904, $t288);
$t289 = __loadI64($l4 + 248);
$l6 = $t289;
} while (false);
__storeI64($l4 + 3912, $l6);
F303::run(($l4 + 216) & 0xFFFFFFFF, $l19);
$t290 = __loadI64($l4 + 232);
__storeI64($l4 + 3016, $t290);
$t291 = __loadI64($l4 + 224);
__storeI64($l4 + 3008, $t291);
$t292 = __loadI64($l4 + 216);
__storeI64($l4 + 3000, $t292);
F300::run(($l4 + 3000) & 0xFFFFFFFF, ($l4 + 3904) & 0xFFFFFFFF);
do {
$t293 = __loadI64($l4 + 3016);
$t294 = ($t293 < 1);
if ($t294) { break 1; }
F61::run(($l4 + 3000) & 0xFFFFFFFF);
} while (false);
$l11 = $l15 - $l18;
$t295 = __loadI64($l4 + 3912);
$l6 = $t295;
do {
do {
$t296 = __loadI64($l4 + 3920);
$l40 = $t296;
$t297 = ($l40 < 1);
if ($t297) { break 1; }
$t298 = !__ltu64($l6, $l40);
if ($t298) { break 1; }
$t299 = __loadI32($l4 + 3904);
__storeI328((($t299 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 2;
} while (false);
__storeI64($l4 + 4480, $l40);
__storeI64($l4 + 4472, $l6);
$t300 = __loadI64($l4 + 3904);
__storeI64($l4 + 4464, $t300);
F301::run(($l4 + 192) & 0xFFFFFFFF, $l26, 306681, 1, 3270693371);
$t301 = __loadI64($l4 + 208);
__storeI64($l4 + 3920, $t301);
$t302 = __loadI64($l4 + 192);
__storeI64($l4 + 3904, $t302);
$t303 = __loadI64($l4 + 200);
$l6 = $t303;
} while (false);
__storeI64($l4 + 3912, $l6);
F303::run(($l4 + 168) & 0xFFFFFFFF, $l11);
$t304 = __loadI64($l4 + 184);
__storeI64($l4 + 2992, $t304);
$t305 = __loadI64($l4 + 176);
__storeI64($l4 + 2984, $t305);
$t306 = __loadI64($l4 + 168);
__storeI64($l4 + 2976, $t306);
F300::run(($l4 + 2976) & 0xFFFFFFFF, ($l4 + 3904) & 0xFFFFFFFF);
do {
$t307 = __loadI64($l4 + 2992);
$t308 = ($t307 < 1);
if ($t308) { break 1; }
F61::run(($l4 + 2976) & 0xFFFFFFFF);
} while (false);
$t309 = __loadI64($l4 + 3912);
$l6 = $t309;
do {
do {
$t310 = __loadI64($l4 + 3920);
$l40 = $t310;
$t311 = ($l40 < 1);
if ($t311) { break 1; }
$t312 = !__ltu64($l6, $l40);
if ($t312) { break 1; }
$t313 = __loadI32($l4 + 3904);
__storeI328((($t313 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 2;
} while (false);
__storeI64($l4 + 4456, $l40);
__storeI64($l4 + 4448, $l6);
$t314 = __loadI64($l4 + 3904);
__storeI64($l4 + 4440, $t314);
F301::run(($l4 + 144) & 0xFFFFFFFF, $l25, 306681, 1, 3270693371);
$t315 = __loadI64($l4 + 160);
__storeI64($l4 + 3920, $t315);
$t316 = __loadI64($l4 + 144);
__storeI64($l4 + 3904, $t316);
$t317 = __loadI64($l4 + 152);
$l6 = $t317;
} while (false);
__storeI64($l4 + 3912, $l6);
F303::run(($l4 + 120) & 0xFFFFFFFF, $l16);
$t318 = __loadI64($l4 + 136);
__storeI64($l4 + 2968, $t318);
$t319 = __loadI64($l4 + 128);
__storeI64($l4 + 2960, $t319);
$t320 = __loadI64($l4 + 120);
__storeI64($l4 + 2952, $t320);
F300::run(($l4 + 2952) & 0xFFFFFFFF, ($l4 + 3904) & 0xFFFFFFFF);
do {
$t321 = __loadI64($l4 + 2968);
$t322 = ($t321 < 1);
if ($t322) { break 1; }
F61::run(($l4 + 2952) & 0xFFFFFFFF);
} while (false);
$t323 = __loadI64($l4 + 3912);
$l6 = $t323;
do {
do {
$t324 = __loadI64($l4 + 3920);
$l40 = $t324;
$t325 = ($l40 < 1);
if ($t325) { break 1; }
$t326 = !__ltu64($l6, $l40);
if ($t326) { break 1; }
$t327 = __loadI32($l4 + 3904);
__storeI328((($t327 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 2;
} while (false);
__storeI64($l4 + 4432, $l40);
__storeI64($l4 + 4424, $l6);
$t328 = __loadI64($l4 + 3904);
__storeI64($l4 + 4416, $t328);
F301::run(($l4 + 96) & 0xFFFFFFFF, $l24, 306681, 1, 3270693371);
$t329 = __loadI64($l4 + 112);
__storeI64($l4 + 3920, $t329);
$t330 = __loadI64($l4 + 96);
__storeI64($l4 + 3904, $t330);
$t331 = __loadI64($l4 + 104);
$l6 = $t331;
} while (false);
__storeI64($l4 + 3912, $l6);
F303::run(($l4 + 72) & 0xFFFFFFFF, $l15);
$t332 = __loadI64($l4 + 88);
__storeI64($l4 + 2944, $t332);
$t333 = __loadI64($l4 + 80);
__storeI64($l4 + 2936, $t333);
$t334 = __loadI64($l4 + 72);
__storeI64($l4 + 2928, $t334);
F300::run(($l4 + 2928) & 0xFFFFFFFF, ($l4 + 3904) & 0xFFFFFFFF);
do {
$t335 = __loadI64($l4 + 2944);
$t336 = ($t335 < 1);
if ($t336) { break 1; }
F61::run(($l4 + 2928) & 0xFFFFFFFF);
} while (false);
$t337 = __loadI64($l4 + 3912);
$l6 = $t337;
do {
do {
$t338 = __loadI64($l4 + 3920);
$l40 = $t338;
$t339 = ($l40 < 1);
if ($t339) { break 1; }
$t340 = !__ltu64($l6, $l40);
if ($t340) { break 1; }
$t341 = __loadI32($l4 + 3904);
__storeI328((($t341 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 2;
} while (false);
__storeI64($l4 + 4408, $l40);
__storeI64($l4 + 4400, $l6);
$t342 = __loadI64($l4 + 3904);
__storeI64($l4 + 4392, $t342);
F301::run(($l4 + 48) & 0xFFFFFFFF, $l23, 306681, 1, 3270693371);
$t343 = __loadI64($l4 + 64);
__storeI64($l4 + 3920, $t343);
$t344 = __loadI64($l4 + 48);
__storeI64($l4 + 3904, $t344);
$t345 = __loadI64($l4 + 56);
$l6 = $t345;
} while (false);
__storeI64($l4 + 3912, $l6);
F303::run(($l4 + 24) & 0xFFFFFFFF, $l16);
$t346 = __loadI64($l4 + 40);
__storeI64($l4 + 2920, $t346);
$t347 = __loadI64($l4 + 32);
__storeI64($l4 + 2912, $t347);
$t348 = __loadI64($l4 + 24);
__storeI64($l4 + 2904, $t348);
F300::run(($l4 + 2904) & 0xFFFFFFFF, ($l4 + 3904) & 0xFFFFFFFF);
do {
$t349 = __loadI64($l4 + 2920);
$t350 = ($t349 < 1);
if ($t350) { break 1; }
F61::run(($l4 + 2904) & 0xFFFFFFFF);
} while (false);
F89::run(($l4 + 2400) & 0xFFFFFFFF, ($l4 + 3904) & 0xFFFFFFFF);
$t351 = __loadI64($l4 + 3920);
$t352 = ($t351 < 1);
if ($t352) { break 4; }
$l14 = ($l4 + 3904) & 0xFFFFFFFF;
break 3;
} while (false);
F61::run(($l4 + 2880) & 0xFFFFFFFF);
} while (false);
$t353 = __loadI64($l4 + 3888);
$l6 = $t353;
do {
do {
$t354 = __loadI64($l4 + 3896);
$l40 = $t354;
$t355 = ($l40 < 1);
if ($t355) { break 1; }
$t356 = !__ltu64($l6, $l40);
if ($t356) { break 1; }
$t357 = __loadI32($l4 + 3880);
__storeI328((($t357 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF), 32);
$l6 = __add64($l6, 1);
break 2;
} while (false);
__storeI64($l4 + 4528, $l40);
__storeI64($l4 + 4520, $l6);
$t358 = __loadI64($l4 + 3880);
__storeI64($l4 + 4512, $t358);
F301::run(($l4 + 312) & 0xFFFFFFFF, $l28, 306681, 1, 3270693371);
$t359 = __loadI64($l4 + 328);
__storeI64($l4 + 3896, $t359);
$t360 = __loadI64($l4 + 312);
__storeI64($l4 + 3880, $t360);
$t361 = __loadI64($l4 + 320);
$l6 = $t361;
} while (false);
__storeI64($l4 + 3888, $l6);
F303::run(($l4 + 288) & 0xFFFFFFFF, $l16);
$t362 = __loadI64($l4 + 304);
__storeI64($l4 + 2872, $t362);
$t363 = __loadI64($l4 + 296);
__storeI64($l4 + 2864, $t363);
$t364 = __loadI64($l4 + 288);
__storeI64($l4 + 2856, $t364);
F300::run(($l4 + 2856) & 0xFFFFFFFF, ($l4 + 3880) & 0xFFFFFFFF);
do {
$t365 = __loadI64($l4 + 2872);
$t366 = ($t365 < 1);
if ($t366) { break 1; }
F61::run(($l4 + 2856) & 0xFFFFFFFF);
} while (false);
F89::run(($l4 + 2400) & 0xFFFFFFFF, ($l4 + 3880) & 0xFFFFFFFF);
$t367 = __loadI64($l4 + 3896);
$t368 = ($t367 < 1);
if ($t368) { break 2; }
$l14 = ($l4 + 3880) & 0xFFFFFFFF;
} while (false);
F61::run($l14);
} while (false);
$l33 = 1;
$l19 = $l16;
$l11 = $l15;
} while (false);
__storeI64($l4 + 2848, 0);
__storeI64($l4 + 2840, 9);
__storeI32($l4 + 2836, 0);
__storeI32($l4 + 2832, 270816);
F297::run(($l4 + 2776) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 2832) & 0xFFFFFFFF);
F328::run(($l4 + 2504) & 0xFFFFFFFF, ($l4 + 4256) & 0xFFFFFFFF, ($l4 + 2776) & 0xFFFFFFFF);
do {
$t369 = __loadI328U($l4 + 2776);
$t370 = ($t369 < 2);
if ($t370) { break 1; }
F292::run(($l4 + 2776) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 3824) & 0xFFFFFFFF, ($l4 + 2504) & 0xFFFFFFFF, 56);
__storeI64($l4 + 2768, 0);
__storeI64($l4 + 2760, 10);
__storeI32($l4 + 2756, 0);
__storeI32($l4 + 2752, 269873);
F297::run(($l4 + 2696) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 2752) & 0xFFFFFFFF);
$t371 = F302::run(($l4 + 2696) & 0xFFFFFFFF, $l3);
$l18 = $t371;
do {
$t372 = __loadI328U($l4 + 2696);
$t373 = ($t372 < 2);
if ($t373) { break 1; }
F292::run(($l4 + 2696) & 0xFFFFFFFF);
} while (false);
do {
do {
$t374 = ($l34 !== 6);
if ($t374) { break 1; }
$t375 = F20::run($l35, 270966, 6);
$t376 = $t375;
if ($t376) { break 1; }
__storeI64($l4 + 2688, 0);
__storeI64($l4 + 2680, 1);
__storeI32($l4 + 2676, 0);
__storeI32($l4 + 2672, 266781);
F297::run(($l4 + 2504) & 0xFFFFFFFF, ($l4 + 4064) & 0xFFFFFFFF, ($l4 + 2672) & 0xFFFFFFFF);
do {
$t377 = __loadI328U($l4 + 4064);
$t378 = ($t377 < 2);
if ($t378) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 2616) & 0xFFFFFFFF, ($l4 + 2504) & 0xFFFFFFFF, 56);
$t379 = F302::run(($l4 + 2616) & 0xFFFFFFFF, $l18 * (0.5));
$l18 = $t379;
$t380 = __loadI328U($l4 + 2616);
$t381 = ($t380 < 2);
if ($t381) { break 2; }
F292::run(($l4 + 2616) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t382 = __loadI328U($l4 + 4064);
$t383 = ($t382 < 2);
if ($t383) { break 1; }
F292::run(($l4 + 4064) & 0xFFFFFFFF);
} while (false);
$l18 = $l18 * (0.5);
} while (false);
F310::run(($l4 + 2456) & 0xFFFFFFFF, $l15, $l16, $l18 + $l18, ($l4 + 4120) & 0xFFFFFFFF, $l2, ($l4 + 3824) & 0xFFFFFFFF, ($l4 + 624) & 0xFFFFFFFF);
do {
$t384 = __loadI328U($l4 + 3824);
$t385 = ($t384 < 2);
if ($t385) { break 1; }
F292::run(($l4 + 3824) & 0xFFFFFFFF);
} while (false);
$t386 = __loadI64($l0 + 24);
$l40 = $t386;
$t387 = __loadI64($l4 + 2480);
$l6 = __add64($l40, $t387);
$t388 = __ltu64($l6, $l40);
if ($t388) { break 4; }
$t389 = __loadI64($l4 + 2424);
$l40 = __add64($l6, $t389);
$t390 = __ltu64($l40, $l6);
if ($t390) { break 5; }
$l13 = __add64($l13, 1);
$t391 = __ltu64($l40, 16777217);
if ($t391) { continue 1; }
break;
}
do {
$t392 = ($l37 < 1);
if ($t392) { break 1; }
F61::run(($l4 + 4120) & 0xFFFFFFFF);
} while (false);
do {
$t393 = __loadI328U($l4 + 4256);
$t394 = ($t393 < 2);
if ($t394) { break 1; }
F292::run(($l4 + 4256) & 0xFFFFFFFF);
} while (false);
do {
$t395 = __loadI328U($l4 + 4312);
$t396 = ($t395 < 2);
if ($t396) { break 1; }
F292::run(($l4 + 4312) & 0xFFFFFFFF);
} while (false);
$t397 = ($l32 < 1);
if ($t397) { break 2; }
} while (false);
F61::run(($l4 + 4368) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t398 = (($l21 & 1) === 0);
if ($t398) { break 1; }
F636::run($l0, ($l4 + 2400) & 0xFFFFFFFF, $l12, $l5, $l11, $l5, ($l4 + 4200) & 0xFFFFFFFF, ($l4 + 4144) & 0xFFFFFFFF, ($l4 + 624) & 0xFFFFFFFF);
F118::run(($l4 + 2400) & 0xFFFFFFFF);
do {
$t399 = __loadI328U($l4 + 4144);
$t400 = ($t399 < 2);
if ($t400) { break 1; }
F292::run(($l4 + 4144) & 0xFFFFFFFF);
} while (false);
$t401 = __loadI328U($l4 + 4200);
$t402 = ($t401 >= 2);
if ($t402) { break 2; }
break 3;
} while (false);
F118::run(($l4 + 2400) & 0xFFFFFFFF);
do {
$t403 = __loadI328U($l4 + 4144);
$t404 = ($t403 < 2);
if ($t404) { break 1; }
F292::run(($l4 + 4144) & 0xFFFFFFFF);
} while (false);
$t405 = __loadI328U($l4 + 4200);
$t406 = ($t405 < 2);
if ($t406) { break 2; }
} while (false);
F292::run(($l4 + 4200) & 0xFFFFFFFF);
} while (false);
F120::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 2456) & 0xFFFFFFFF);
$t407 = __loadI32($l4 + 8);
$t408 = __loadI64($l4 + 16);
F90::run($l0, $t407, $t408);
F118::run(($l4 + 2456) & 0xFFFFFFFF);
do {
$t409 = ($l31 < 1);
if ($t409) { break 1; }
F61::run(($l4 + 624) & 0xFFFFFFFF);
} while (false);
$t410 = __loadI328U($l4 + 1832);
$t411 = ($t410 >= 2);
if ($t411) { break 4; }
break 5;
} while (false);
F38::run(1635346685, 353);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1635346685, 352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t412 = __loadI328U($l4 + 1832);
$t413 = ($t412 < 2);
if ($t413) { break 2; }
} while (false);
F292::run(($l4 + 1832) & 0xFFFFFFFF);
} while (false);
$l30 = __add64($l30, 1);
continue 1;
}
} while (false);
F292::run($l14);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 4560) & 0xFFFFFFFF;
}
}
