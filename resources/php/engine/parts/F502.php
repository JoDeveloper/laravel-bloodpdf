<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F502 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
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
$l3 = ($__bloodpdfEngineG0 - 1744) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l3 + 1060) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 8);
$l5 = $t0;
$l6 = ((($l3 + 512) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l7 = ($l3 + 840) & 0xFFFFFFFF;
$l8 = ((($l3 + 896) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l12 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = $l13;
$t1 = ($l12 === 14);
if ($t1) { break 2; }
$t2 = ($l5 === $l12);
if ($t2) { break 4; }
$l13 = ($l14 + 1) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
$t3 = __loadI32($l1);
$t4 = __loadI328U((($t3 + $l14) & 0xFFFFFFFF));
$t5 = ($t4 !== 1);
if ($t5) { continue 1; }
break;
}
$l13 = (((($l14 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l14 : 0;
F816::run(($l3 + 896) & 0xFFFFFFFF, $l13);
__fill($__bloodpdfEngineM, $l8, 0, 72);
__storeI64($l4, 0);
__storeI64($l4 + 8, 0);
__storeI32($l4 + 16, 0);
__storeI328($l3 + 1084, 0);
__storeI32($l3 + 1080, $l14);
__storeI64($l3 + 952, 0);
__storeI32($l3 + 940, 0);
__storeI32($l3 + 1056, 309776);
__storeI64($l3 + 976, 0);
__storeI32($l3 + 964, 0);
$l14 = $l13 & 255;
$t6 = __loadI648U($l14 + 378760);
$l15 = $t6;
__storeI64($l3 + 944, $l15);
__storeI64($l3 + 968, $l15);
$t7 = __loadI32((($l14 << (2 & 31)) & 0xFFFFFFFF) + 378776);
$l14 = $t7;
__storeI32($l3 + 936, $l14);
__storeI32($l3 + 960, $l14);
do {
$t8 = __ltu64($l11, $l10);
if ($t8) { break 1; }
F180::run(($l3 + 496) & 0xFFFFFFFF, $l9, $l11, $l10, 192, 491623999);
$t9 = __loadI32($l3 + 496);
$l9 = $t9;
$t10 = __loadI64($l3 + 504);
$l10 = $t10;
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 192))) & 0xFFFFFFFF, ($l3 + 896) & 0xFFFFFFFF, 192);
$l11 = __add64($l11, 1);
continue 2;
} while (false);
break;
}
$l16 = ((($l3 + 704) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF;
$l17 = ($l3 + 772) & 0xFFFFFFFF;
$l18 = ((($l3 + 704) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l19 = (($l3 + 1088) & 0xFFFFFFFF) | 4;
$t11 = __loadI64($l1 + 32);
$l20 = $t11;
$l21 = (($l3 + 1208) & 0xFFFFFFFF);
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ((__mul32((($l22 & 0xFFFFFFFF)), 1384)) + 1382) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t12 = ($l20 === $l22);
if ($t12) { break 2; }
$l22 = __add64($l22, 1);
$t13 = __loadI32($l1 + 24);
$l4 = $t13;
$l13 = ($l4 + $l14) & 0xFFFFFFFF;
$l8 = ($l14 + 1384) & 0xFFFFFFFF;
$l14 = $l8;
$t14 = __loadI328U($l13);
$t15 = ($t14 !== 1);
if ($t15) { continue 1; }
break;
}
do {
$l23 = ((($l4 + $l8) & 0xFFFFFFFF) + 4294964530) & 0xFFFFFFFF;
$t16 = __loadI64($l23 + 960);
$l5 = $t16;
$t17 = !__ltu64((__add64($l5, -65536)), -65535);
if ($t17) { break 1; }
$l14 = 263894;
$l24 = 0;
$l12 = 26;
$l5 = 0;
break 5;
} while (false);
$t18 = __loadI32($l23 + 1096);
$l25 = $t18;
$t19 = __loadI64($l23 + 1104);
$l26 = $t19;
$l27 = (int)(($l26 === 0));
$l28 = ($l27) ? 437376 : $l25;
$t20 = __loadI32($l23 + 952);
$l14 = (($l5 === 0)) ? 437376 : $t20;
$l29 = ($l23 + 712) & 0xFFFFFFFF;
$t21 = __loadI32($l23 + 976);
$l4 = $t21;
$t22 = __loadI64($l23 + 984);
$l15 = $t22;
$l30 = 0;
__storeI64($l3 + 1448, 0);
__storeI64($l3 + 1456, 0);
__storeI64($l3 + 1464, 0);
__storeI64($l3 + 1472, 0);
$t23 = __loadI32($l23 + 64);
$l13 = $t23;
$t24 = __loadI64($l23 + 72);
$l31 = $t24;
$t25 = __loadI32($l23 + 40);
$l32 = $t25;
$t26 = __loadI64($l23 + 48);
$l33 = $t26;
$l34 = $l5 << (2 & 63);
F520::run(($l3 + 1416) & 0xFFFFFFFF, __add64($l34, 4));
$l35 = (($l33 === 0)) ? 437376 : $l32;
$l36 = (($l31 === 0)) ? 437376 : $l13;
$l12 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l14 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l37 = ($l30 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l5 === $l12);
if ($t27) { break 2; }
F657::run(($l3 + 1416) & 0xFFFFFFFF, $l37);
do {
do {
$t28 = __loadI3216U($l13);
$l8 = $t28;
$t29 = ($l8 === 65535);
if ($t29) { break 1; }
$t30 = __loadI3216U($l23 + 696);
$t31 = ($l8 >= $t30);
if ($t31) { break 1; }
$l38 = $l8;
$t32 = F817::run($l23, $l38);
$l8 = $t32;
$t33 = F817::run($l23, __add64($l38, 1));
$l39 = $t33;
$t34 = ($l39 <= $l8);
if ($t34) { break 1; }
$t35 = __loadI6432U($l23 + 648);
$l38 = $t35;
$l40 = $l39;
$t36 = !__ltu64($l33, (__add64($l38, $l40)));
if ($t36) { break 2; }
} while (false);
$l12 = __add64($l12, 1);
$l13 = ($l13 + 2) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l41 = $l8;
$l42 = __add64($l38, $l41);
$l43 = __sub64($l40, $l41);
F90::run(($l3 + 1448) & 0xFFFFFFFF, ($l32 + (($l42 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l43);
do {
$t37 = __ltu64($l43, 10);
if ($t37) { break 1; }
$t38 = F724::run($l32, $l33, $l42);
$t39 = (__s32((__s16_32($t38 & 65535))) > __s32(4294967295));
if ($t39) { break 1; }
$l38 = 10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = __add64($l38, 4);
$t40 = __ltu64($l40, $l38);
if ($t40) { break 7; }
$t41 = __ltu64($l43, $l40);
if ($t41) { break 2; }
$l40 = __add64($l38, $l42);
$t42 = F724::run($l35, $l33, $l40);
$l13 = $t42;
$t43 = F724::run($l35, $l33, __add64($l40, 2));
F582::run(($l3 + 480) & 0xFFFFFFFF, $l29, $t43 & 65535);
$l40 = __add64($l30, $l38);
$t44 = __ltu64($l40, $l30);
if ($t44) { break 6; }
$l41 = __add64($l40, 2);
$t45 = __ltu64($l41, $l40);
if ($t45) { break 5; }
$t46 = __loadI64($l3 + 480);
$l40 = $t46;
F818::run(($l3 + 1448) & 0xFFFFFFFF, $l41, ((($l40 & 255) === 1)) ? (((__shru64($l40, 32)) & 0xFFFFFFFF)) : 0);
$l38 = __add64((($l13 & 1) ? 8 : 6), $l38);
do {
do {
$t47 = (($l13 & 8) === 0);
if ($t47) { break 1; }
$l40 = 2;
break 2;
} while (false);
do {
$t48 = (($l13 & 64) === 0);
if ($t48) { break 1; }
$l40 = 4;
break 2;
} while (false);
$l40 = (($l13 >> (4 & 31)) & 8);
} while (false);
$l38 = __add64($l38, $l40);
$t49 = $l13 & 32;
if ($t49) { continue 1; }
break;
}
} while (false);
$l12 = __add64($l12, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t50 = __loadI64($l3 + 1472);
$l30 = $t50;
$t51 = (($l30 & 3) === 0);
if ($t51) { continue 3; }
F88::run(($l3 + 1448) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
break;
}
F657::run(($l3 + 1416) & 0xFFFFFFFF, $l37);
do {
$t52 = ($l30 !== 0);
if ($t52) { break 1; }
F122::run(($l3 + 1448) & 0xFFFFFFFF, 0);
} while (false);
F520::run(($l3 + 1384) & 0xFFFFFFFF, $l34);
$t53 = __loadI6416U($l23 + 692);
$l40 = $t53;
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l5 === $l12);
if ($t54) { break 2; }
$t55 = __loadI3216U($l14);
$l13 = $t55;
do {
do {
$t56 = !__ltu64($l12, $l15);
if ($t56) { break 1; }
$t57 = __loadI6416U($l4);
$l38 = $t57;
$t58 = ($l38 === 65535);
if ($t58) { break 1; }
$l37 = ((__divu64((__add64((__mul64($l38, $l40)), 500)), 1000)) & 0xFFFFFFFF);
break 2;
} while (false);
$t59 = F222::run($l23, $l13);
$l37 = $t59;
} while (false);
$l8 = 0;
do {
$l39 = $l13 & 65535;
$t60 = ($l39 === 65535);
if ($t60) { break 1; }
$t61 = __loadI3216U($l23 + 696);
$t62 = ($l39 >= $t61);
if ($t62) { break 1; }
$l38 = $l13 & 65535;
$t63 = __loadI6432U($l23 + 632);
$l30 = $t63;
do {
do {
$t64 = __loadI3216U($l23 + 698);
$l13 = $t64;
$t65 = ($l39 >= ($l13 & 65535));
if ($t65) { break 1; }
$l38 = __add64(($l38 << (2 & 63)), $l30);
$t66 = __ltu64($l33, (__add64($l38, 4)));
if ($t66) { break 3; }
$l38 = __add64($l38, 2);
break 2;
} while (false);
$l38 = __add64(((__add64(($l13 & 65535), $l38)) << (1 & 63)), $l30);
$t67 = __ltu64($l33, (__add64($l38, 2)));
if ($t67) { break 2; }
} while (false);
$t68 = F724::run($l32, $l33, $l38);
$l8 = $t68;
} while (false);
F725::run(($l3 + 1384) & 0xFFFFFFFF, $l37);
F725::run(($l3 + 1384) & 0xFFFFFFFF, $l8);
$l12 = __add64($l12, 1);
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F727::run(($l3 + 1576) & 0xFFFFFFFF, $l36, $l31, 1751474532);
$t69 = __loadI328U($l3 + 1576);
$t70 = $t69;
if ($t70) { break 5; }
$t71 = __loadI32($l3 + 1592);
$l14 = $t71;
F520::run(($l3 + 1352) & 0xFFFFFFFF, 54);
do {
$t72 = __ltu64($l33, (__add64($l14, 54)));
if ($t72) { break 1; }
F90::run(($l3 + 1352) & 0xFFFFFFFF, ($l32 + $l14) & 0xFFFFFFFF, 54);
F819::run(($l3 + 1352) & 0xFFFFFFFF, 8, 0);
F818::run(($l3 + 1352) & 0xFFFFFFFF, 50, 1);
F818::run(($l3 + 1352) & 0xFFFFFFFF, 52, 0);
F727::run(($l3 + 1576) & 0xFFFFFFFF, $l36, $l31, 1751672161);
do {
do {
$t73 = __loadI328U($l3 + 1576);
$t74 = $t73;
if ($t74) { break 1; }
$t75 = __loadI32($l3 + 1592);
$l14 = $t75;
F520::run(($l3 + 1320) & 0xFFFFFFFF, 36);
$t76 = __ltu64($l33, (__add64($l14, 36)));
if ($t76) { break 2; }
F90::run(($l3 + 1320) & 0xFFFFFFFF, ($l32 + $l14) & 0xFFFFFFFF, 36);
$l13 = ($l5 & 0xFFFFFFFF);
F818::run(($l3 + 1320) & 0xFFFFFFFF, 34, $l13);
F727::run(($l3 + 1576) & 0xFFFFFFFF, $l36, $l31, 1835104368);
do {
do {
$t77 = __loadI328U($l3 + 1576);
$t78 = $t77;
if ($t78) { break 1; }
$t79 = __loadI32($l3 + 1592);
$l14 = $t79;
$t80 = __loadI6432U($l3 + 1596);
$l12 = $t80;
F520::run(($l3 + 1288) & 0xFFFFFFFF, $l12);
$t81 = __ltu64($l33, (__add64($l12, $l14)));
if ($t81) { break 2; }
F90::run(($l3 + 1288) & 0xFFFFFFFF, ($l32 + $l14) & 0xFFFFFFFF, $l12);
F818::run(($l3 + 1288) & 0xFFFFFFFF, 4, $l13);
$t82 = __loadI64($l3 + 1472);
$l12 = $t82;
$t83 = __loadI64($l3 + 1456);
$l5 = $t83;
$l41 = (__ltu64($l12, $l5)) ? $l12 : $l5;
$t84 = __loadI32($l3 + 1448);
$l44 = $t84;
$t85 = __loadI64($l3 + 1440);
$l12 = $t85;
$t86 = __loadI64($l3 + 1424);
$l15 = $t86;
$l42 = (__ltu64($l12, $l15)) ? $l12 : $l15;
$t87 = __loadI32($l3 + 1416);
$l45 = $t87;
$t88 = __loadI64($l3 + 1408);
$l12 = $t88;
$t89 = __loadI64($l3 + 1392);
$l38 = $t89;
$l46 = (__ltu64($l12, $l38)) ? $l12 : $l38;
$t90 = __loadI32($l3 + 1384);
$l47 = $t90;
$t91 = __loadI64($l3 + 1312);
$l12 = $t91;
$t92 = __loadI64($l3 + 1296);
$l30 = $t92;
$l48 = (__ltu64($l12, $l30)) ? $l12 : $l30;
$t93 = __loadI32($l3 + 1288);
$l49 = $t93;
$t94 = __loadI64($l3 + 1344);
$l12 = $t94;
$t95 = __loadI64($l3 + 1328);
$l40 = $t95;
$l50 = (__ltu64($l12, $l40)) ? $l12 : $l40;
$t96 = __loadI32($l3 + 1320);
$l51 = $t96;
$t97 = __loadI64($l3 + 1376);
$l12 = $t97;
$t98 = __loadI64($l3 + 1360);
$l34 = $t98;
$l52 = (__ltu64($l12, $l34)) ? $l12 : $l34;
$t99 = __loadI32($l3 + 1352);
$l53 = $t99;
$t100 = __loadI64($l3 + 1464);
$l54 = $t100;
$t101 = __loadI64($l3 + 1432);
$l55 = $t101;
$t102 = __loadI64($l3 + 1400);
$l56 = $t102;
$t103 = __loadI64($l3 + 1304);
$l57 = $t103;
$t104 = __loadI64($l3 + 1336);
$l58 = $t104;
$t105 = __loadI64($l3 + 1368);
$l59 = $t105;
$l29 = 0;
$l12 = 0;
$l43 = 0;
do {
$t106 = $l27;
if ($t106) { break 1; }
F138::run(($l3 + 456) & 0xFFFFFFFF, 0, 0, 0, 8, $l26, 0, 2344548699);
$t107 = __loadI32($l3 + 456);
$l29 = $t107;
$t108 = __loadI64($l3 + 472);
$l43 = $t108;
} while (false);
$l60 = ($l44) ? $l41 : $l5;
$l42 = ($l45) ? $l42 : $l15;
$l46 = ($l47) ? $l46 : $l38;
$l48 = ($l49) ? $l48 : $l30;
$l50 = ($l51) ? $l50 : $l40;
$l52 = ($l53) ? $l52 : $l34;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l28 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = $l12;
$t109 = ($l26 === $l5);
if ($t109) { break 2; }
$l12 = __add64($l5, 1);
$t110 = __loadI32($l14);
$l13 = $t110;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$t111 = ($l13 > 1114111);
if ($t111) { continue 1; }
break;
}
$l5 = ($l13 << (32 & 63)) | $l5;
do {
$t112 = __ltu64($l30, $l43);
if ($t112) { break 1; }
F68::run(($l3 + 440) & 0xFFFFFFFF, $l29, $l30, $l43, 8, 2344548699);
$t113 = __loadI32($l3 + 440);
$l29 = $t113;
$t114 = __loadI64($l3 + 448);
$l43 = $t114;
} while (false);
__storeI64((($l29 + (((($l30 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
$l30 = __add64($l30, 1);
continue 2;
} while (false);
break;
}
F735::run($l29, $l30);
$l38 = 0;
$l28 = 0;
$l13 = 1;
$l12 = 0;
$l41 = 0;
$l15 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = (__ltu64($l30, $l12)) ? $l12 : $l30;
$l5 = __add64($l15, -1);
$l37 = (int)(__ltu64($l15, $l5));
$l14 = ($l29 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l39 = ($l28 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = $l13 & 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t115 = ($l30 === $l12);
if ($t115) { break 1; }
$t116 = ($l40 !== $l12);
if ($t116) { break 2; }
F41::run(1172274349, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t117 = ($l43 === 0);
if ($t117) { break 1; }
F70::run($l29);
} while (false);
$l27 = ($l28 + 12) & 0xFFFFFFFF;
$l29 = 0;
$l5 = 0;
$l30 = 0;
$l26 = 0;
$l61 = 0;
$l40 = 0;
$l62 = 0;
$l34 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t118 = !__ltu64($l5, $l38);
if ($t118) { break 3; }
$t119 = !__ltu64($l5, $l15);
if ($t119) { break 2; }
$l12 = __add64($l5, 1);
$l13 = ((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l14 = ($l27 + $l13) & 0xFFFFFFFF;
$l13 = ($l28 + $l13) & 0xFFFFFFFF;
$t120 = __loadI3216U($l13 + 4);
$l25 = $t120;
$l4 = $l25;
$t121 = __loadI32($l13);
$l39 = $t121;
$l13 = $l39;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t122 = ($l38 !== $l12);
if ($t122) { break 1; }
$l5 = $l38;
break 2;
} while (false);
$t123 = ($l15 === $l12);
if ($t123) { break 2; }
$l8 = (($l13 & 65535) + 1) & 0xFFFFFFFF;
$l37 = $l8 & 65535;
$t124 = ($l37 !== $l8);
if ($t124) { break 3; }
$l5 = __add64($l5, 1);
$t125 = __loadI3216U((($l14 + 4294967292) & 0xFFFFFFFF));
$t126 = ($l37 !== $t125);
if ($t126) { break 1; }
$l8 = (($l4 & 65535) + 1) & 0xFFFFFFFF;
$l37 = $l8 & 65535;
$t127 = ($l37 !== $l8);
if ($t127) { break 4; }
$t128 = __loadI3216U($l14);
$t129 = ($t128 === $l37);
if ($t129) { break 5; }
$l5 = $l12;
} while (false);
do {
$t130 = __ltu64($l30, $l34);
if ($t130) { break 1; }
$t131 = ($l30 === -1);
if ($t131) { break 7; }
F68::run(($l3 + 208) & 0xFFFFFFFF, $l62, $l30, $l34, 2, 2344548699);
$t132 = __loadI32($l3 + 208);
$l62 = $t132;
$t133 = __loadI64($l3 + 216);
$l34 = $t133;
} while (false);
$l14 = ((($l30 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
__storeI3216((($l62 + $l14) & 0xFFFFFFFF), $l39);
do {
$t134 = __ltu64($l30, $l40);
if ($t134) { break 1; }
F68::run(($l3 + 192) & 0xFFFFFFFF, $l61, $l30, $l40, 2, 2344548699);
$t135 = __loadI32($l3 + 192);
$l61 = $t135;
$t136 = __loadI64($l3 + 200);
$l40 = $t136;
} while (false);
__storeI3216((($l61 + $l14) & 0xFFFFFFFF), $l13);
$l13 = ($l25 - $l39) & 0xFFFFFFFF;
do {
$t137 = __ltu64($l30, $l26);
if ($t137) { break 1; }
F68::run(($l3 + 176) & 0xFFFFFFFF, $l29, $l30, $l26, 2, 2344548699);
$t138 = __loadI32($l3 + 176);
$l29 = $t138;
$t139 = __loadI64($l3 + 184);
$l26 = $t139;
} while (false);
$l30 = __add64($l30, 1);
__storeI3216((($l29 + $l14) & 0xFFFFFFFF), $l13);
continue 7;
} while (false);
F41::run(1172274349, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1172274349, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1172274349, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F44::run(1172274349, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1172274349, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
do {
do {
do {
do {
do {
do {
$t140 = !__ltu64($l30, $l34);
if ($t140) { break 1; }
$l39 = 0;
break 2;
} while (false);
$t141 = ($l30 === -1);
if ($t141) { break 2; }
F68::run(($l3 + 408) & 0xFFFFFFFF, $l62, $l30, $l34, 2, 2344548699);
$t142 = __loadI64($l3 + 416);
$l39 = (int)(($t142 === 0));
$t143 = __loadI32($l3 + 408);
$l62 = $t143;
} while (false);
$l4 = ($l30 & 0xFFFFFFFF);
$l14 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
__storeI3216((($l62 + $l14) & 0xFFFFFFFF), 65535);
do {
$t144 = __ltu64($l30, $l40);
if ($t144) { break 1; }
F68::run(($l3 + 392) & 0xFFFFFFFF, $l61, $l30, $l40, 2, 2344548699);
$t145 = __loadI64($l3 + 400);
$l8 = (int)(($t145 === 0));
$t146 = __loadI32($l3 + 392);
$l61 = $t146;
} while (false);
__storeI3216((($l61 + $l14) & 0xFFFFFFFF), 65535);
$l13 = 0;
do {
do {
$t147 = !__ltu64($l30, $l26);
if ($t147) { break 1; }
$l25 = 0;
break 2;
} while (false);
F68::run(($l3 + 376) & 0xFFFFFFFF, $l29, $l30, $l26, 2, 2344548699);
$t148 = __loadI64($l3 + 384);
$l25 = (int)(($t148 === 0));
$t149 = __loadI32($l3 + 376);
$l29 = $t149;
} while (false);
__storeI3216((($l29 + $l14) & 0xFFFFFFFF), 1);
$l37 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = ($l37 << (1 & 31)) & 0xFFFFFFFF;
$l12 = $l4 & 65534;
$l14 = 2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t150 = __ltu64($l12, (($l14 & 65535) << (1 & 63)));
if ($t150) { break 2; }
$l13 = (($l13 & 65535) + 1) & 0xFFFFFFFF;
$t151 = (($l13 & 65535) !== $l13);
if ($t151) { break 4; }
$l14 = ($l14 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l3 + 1600, 0);
__storeI64($l3 + 1592, 0);
__storeI64($l3 + 1584, 0);
__storeI64($l3 + 1576, 0);
F658::run(($l3 + 1576) & 0xFFFFFFFF, 1024);
F725::run(($l3 + 1576) & 0xFFFFFFFF, ((($l37 << (3 & 31)) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF);
F658::run(($l3 + 1576) & 0xFFFFFFFF, 0);
F725::run(($l3 + 1576) & 0xFFFFFFFF, $l4);
F725::run(($l3 + 1576) & 0xFFFFFFFF, $l14);
F725::run(($l3 + 1576) & 0xFFFFFFFF, $l13);
$l13 = (($l4 & 65535) - ($l14 & 65535)) & 0xFFFFFFFF;
$t152 = (($l13 & 65535) !== $l13);
if ($t152) { break 3; }
$l12 = 0;
$l14 = $l61;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F725::run(($l3 + 1576) & 0xFFFFFFFF, $l13);
do {
$t153 = !__ltu64($l30, $l12);
if ($t153) { break 1; }
$t154 = $l8;
if ($t154) { break 6; }
F70::run($l61);
break 6;
} while (false);
$l12 = __add64($l12, 1);
$t155 = __loadI3216U($l14);
$l13 = $t155;
$l14 = ($l14 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F44::run(1172274349, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1172274349, 218);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1172274349, 252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 0;
$l13 = 0;
$l14 = $l62;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F725::run(($l3 + 1576) & 0xFFFFFFFF, $l13);
$t156 = __ltu64($l30, $l12);
if ($t156) { break 2; }
$l12 = __add64($l12, 1);
$t157 = __loadI3216U($l14);
$l13 = $t157;
$l14 = ($l14 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t158 = $l39;
if ($t158) { break 1; }
F70::run($l62);
} while (false);
$l12 = 0;
$l14 = $l29;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t159 = !__ltu64($l30, $l12);
if ($t159) { break 1; }
$t160 = $l25;
if ($t160) { break 3; }
F70::run($l29);
break 3;
} while (false);
$t161 = __loadI3216U($l14);
F725::run(($l3 + 1576) & 0xFFFFFFFF, $t161);
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$l12 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t162 = __ltu64($l30, $l12);
if ($t162) { break 2; }
F658::run(($l3 + 1576) & 0xFFFFFFFF, 0);
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$t163 = __loadI64($l3 + 1584);
$l26 = $t163;
$t164 = __loadI64($l3 + 1600);
$l40 = $t164;
$t165 = __loadI32($l3 + 1576);
$l63 = $t165;
$t166 = __loadI64($l3 + 1592);
$l34 = $t166;
do {
do {
$l64 = (int)(!__ltu64($l38, $l15));
$t167 = $l64;
if ($t167) { break 1; }
$l12 = 0;
__storeI64($l3 + 1568, 0);
__storeI64($l3 + 1560, 0);
__storeI64($l3 + 1552, 0);
__storeI64($l3 + 1544, 0);
$l62 = ($l15 & 0xFFFFFFFF);
$l30 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t168 = !__ltu64($l12, $l15);
if ($t168) { break 3; }
$l13 = 4294967295;
$l14 = ($l12 & 0xFFFFFFFF);
$t169 = (($l14 ^ 4294967295) + $l62) & 0xFFFFFFFF;
$l14 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
$l4 = ($l28 + $l14) & 0xFFFFFFFF;
$t170 = __loadI32($l4);
$l8 = $t170;
$l61 = ($t169 + $l8) & 0xFFFFFFFF;
$l38 = __add64($l12, 1);
$l14 = ($l27 + $l14) & 0xFFFFFFFF;
$t171 = __loadI3216U($l4 + 4);
$l29 = $t171;
$l4 = 0;
$l37 = $l8;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l5 = $l38;
$t172 = ($l15 !== $l5);
if ($t172) { break 1; }
$l25 = $l61;
$l5 = $l15;
break 3;
} while (false);
$t173 = ($l8 === $l13);
if ($t173) { break 3; }
$l12 = __add64($l12, 1);
do {
$l25 = ($l8 + $l4) & 0xFFFFFFFF;
$t174 = __loadI32((($l14 + 4294967292) & 0xFFFFFFFF));
$t175 = ((($l25 + 1) & 0xFFFFFFFF) === $t174);
if ($t175) { break 1; }
$l25 = $l37;
$l5 = $l12;
break 3;
} while (false);
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l38 = __add64($l5, 1);
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t176 = __loadI3216U($l14);
$l39 = $t176;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t177 = ($l39 === (($l29 + $l4) & 0xFFFFFFFF));
if ($t177) { continue 1; }
break;
}
} while (false);
F657::run(($l3 + 1544) & 0xFFFFFFFF, $l8);
F657::run(($l3 + 1544) & 0xFFFFFFFF, $l25);
F657::run(($l3 + 1544) & 0xFFFFFFFF, $l29);
$l30 = __add64($l30, 1);
$t178 = ($l30 === 0);
if ($t178) { break 3; }
$l12 = $l5;
continue 2;
} while (false);
break;
}
F38::run(1172274349, 341);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1172274349, 383);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t179 = ($l41 === 0);
if ($t179) { break 1; }
F70::run($l28);
} while (false);
__storeI64($l3 + 1536, 0);
__storeI64($l3 + 1528, 0);
__storeI64($l3 + 1520, 0);
__storeI64($l3 + 1512, 0);
F658::run(($l3 + 1512) & 0xFFFFFFFF, 3072);
F658::run(($l3 + 1512) & 0xFFFFFFFF, 0);
F19::run(($l3 + 352) & 0xFFFFFFFF, $l30, 0, 12, 0);
do {
do {
$t180 = __loadI64($l3 + 360);
$t181 = (((int)(($t180 === 0))) === 0);
if ($t181) { break 1; }
$t182 = __loadI64($l3 + 352);
$l12 = $t182;
$l5 = __add64($l12, 16);
$t183 = __ltu64($l5, $l12);
if ($t183) { break 2; }
F657::run(($l3 + 1512) & 0xFFFFFFFF, ($l5 & 0xFFFFFFFF));
F122::run(($l3 + 1512) & 0xFFFFFFFF, 0);
F657::run(($l3 + 1512) & 0xFFFFFFFF, ($l30 & 0xFFFFFFFF));
F120::run(($l3 + 336) & 0xFFFFFFFF, ($l3 + 1544) & 0xFFFFFFFF);
$t184 = __loadI32($l3 + 336);
$t185 = __loadI64($l3 + 344);
F90::run(($l3 + 1512) & 0xFFFFFFFF, $t184, $t185);
F118::run(($l3 + 1544) & 0xFFFFFFFF);
$t186 = __loadI64($l3 + 1536);
$l5 = $t186;
$t187 = __loadI64($l3 + 1520);
$l12 = $t187;
$t188 = __loadI32($l3 + 1512);
$l4 = $t188;
$l5 = ($l4) ? ((__ltu64($l5, $l12)) ? $l5 : $l12) : $l12;
$t189 = __loadI64($l3 + 1528);
$l13 = (int)(($t189 === 0));
$l14 = 2;
break 4;
} while (false);
F38::run(1172274349, 403);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1172274349, 401);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = 1;
$l4 = 0;
$l5 = 0;
do {
$t190 = ($l41 === 0);
if ($t190) { break 1; }
F70::run($l28);
$l13 = 1;
} while (false);
$l14 = 1;
} while (false);
$l12 = ($l63) ? ((__ltu64($l40, $l26)) ? $l40 : $l26) : $l26;
__storeI64($l3 + 1504, 0);
__storeI64($l3 + 1496, 0);
__storeI64($l3 + 1488, 0);
__storeI64($l3 + 1480, 0);
F658::run(($l3 + 1480) & 0xFFFFFFFF, 0);
F725::run(($l3 + 1480) & 0xFFFFFFFF, $l14);
F658::run(($l3 + 1480) & 0xFFFFFFFF, 768);
F658::run(($l3 + 1480) & 0xFFFFFFFF, 256);
$l14 = (($l14 << (3 & 31)) & 0xFFFFFFFF) | 4;
F657::run(($l3 + 1480) & 0xFFFFFFFF, $l14);
do {
do {
$t191 = $l64;
if ($t191) { break 1; }
F658::run(($l3 + 1480) & 0xFFFFFFFF, 768);
F658::run(($l3 + 1480) & 0xFFFFFFFF, 2560);
$l8 = ($l14 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t192 = ($l8 < $l14);
if ($t192) { break 2; }
F657::run(($l3 + 1480) & 0xFFFFFFFF, $l8);
} while (false);
F90::run(($l3 + 1480) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $l63, $l12);
do {
$t193 = ($l34 === 0);
if ($t193) { break 1; }
F70::run($l63);
} while (false);
do {
$t194 = $l64;
if ($t194) { break 1; }
F90::run(($l3 + 1480) & 0xFFFFFFFF, (($l5 === 0)) ? 437376 : $l4, $l5);
} while (false);
do {
$t195 = $l13;
if ($t195) { break 1; }
F70::run($l4);
} while (false);
$t196 = __loadI64($l3 + 1496);
$l26 = $t196;
$t197 = __loadI32($l3 + 1480);
$l27 = $t197;
$t198 = __loadI64($l3 + 1504);
$l5 = $t198;
$t199 = __loadI64($l3 + 1488);
$l12 = $t199;
do {
do {
$t200 = __loadI64((($l23 + 104) & 0xFFFFFFFF));
$l15 = $t200;
$t201 = __loadI64((($l23 + 96) & 0xFFFFFFFF));
$t202 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t201) === 0);
if ($t202) { break 1; }
$t203 = __loadI64($l23 + 104);
$l15 = $t203;
__storeI64($l3 + 1528, $l15);
$t204 = __loadI64($l23 + 96);
__storeI64($l3 + 1520, $t204);
$t205 = __loadI64($l23 + 88);
__storeI64($l3 + 1512, $t205);
do {
$t206 = ($l15 > 0);
if ($t206) { break 1; }
$t207 = ($l15 !== -5764607523034234880);
if ($t207) { break 3; }
} while (false);
F179::run(($l3 + 1512) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 1528, 0);
__storeI64($l3 + 1520, 8);
__storeI32($l3 + 1516, 0);
__storeI32($l3 + 1512, 273786);
} while (false);
$l14 = (int)(__ltu64($l5, $l12));
do {
do {
$t208 = __loadI64((($l23 + 128) & 0xFFFFFFFF));
$l15 = $t208;
$t209 = __loadI64((($l23 + 120) & 0xFFFFFFFF));
$t210 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t209) === 0);
if ($t210) { break 1; }
$l13 = ($l23 + 112) & 0xFFFFFFFF;
$t211 = __loadI64($l13 + 16);
$l15 = $t211;
__storeI64($l3 + 1496, $l15);
$t212 = __loadI64($l13 + 8);
__storeI64($l3 + 1488, $t212);
$t213 = __loadI64($l13);
__storeI64($l3 + 1480, $t213);
do {
$t214 = ($l15 > 0);
if ($t214) { break 1; }
$t215 = ($l15 !== -5764607523034234880);
if ($t215) { break 3; }
} while (false);
F179::run(($l3 + 1480) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 1496, 0);
__storeI64($l3 + 1488, 15);
__storeI32($l3 + 1484, 0);
__storeI32($l3 + 1480, 264923);
} while (false);
$l15 = ($l14) ? $l5 : $l12;
__storeI64($l3 + 1600, 0);
__storeI64($l3 + 1592, 0);
__storeI64($l3 + 1584, 0);
__storeI64($l3 + 1576, 0);
F68::run(($l3 + 320) & 0xFFFFFFFF, 0, 3, 0, 2, 820831263);
$t216 = __loadI64($l3 + 320);
$l40 = $t216;
$l13 = ($l40 & 0xFFFFFFFF);
__storeI64($l13, 1688867040264193);
$t217 = __loadI64($l3 + 1528);
$l5 = $t217;
__storeI64($l3 + 1648, $l5);
$t218 = __loadI64($l3 + 1512);
__storeI64($l3 + 1632, $t218);
$t219 = __loadI64($l3 + 1520);
__storeI64($l3 + 1640, $t219);
do {
do {
$t220 = ($l5 > 0);
if ($t220) { break 1; }
$t221 = ($l5 !== -5764607523034234880);
if ($t221) { break 2; }
} while (false);
F179::run(($l3 + 1632) & 0xFFFFFFFF);
} while (false);
$l34 = ($l27) ? $l15 : $l12;
$l12 = 0;
F68::run(($l3 + 304) & 0xFFFFFFFF, 0, 3, 0, 24, 820831263);
$t222 = __loadI64($l3 + 312);
$l41 = $t222;
$t223 = __loadI32($l3 + 304);
$l25 = $t223;
$t224 = __loadI64($l3 + 1648);
__storeI64($l25 + 16, $t224);
$t225 = __loadI64($l3 + 1640);
__storeI64($l25 + 8, $t225);
$t226 = __loadI64($l3 + 1632);
__storeI64($l25, $t226);
__storeI64((($l25 + 40) & 0xFFFFFFFF), 0);
__storeI64((($l25 + 32) & 0xFFFFFFFF), 7);
$l28 = 0;
__storeI32((($l25 + 28) & 0xFFFFFFFF), 0);
__storeI32((($l25 + 24) & 0xFFFFFFFF), 266741);
$t227 = __loadI64($l3 + 1512);
__storeI64((($l25 + 48) & 0xFFFFFFFF), $t227);
$t228 = __loadI64($l3 + 1520);
__storeI64((($l25 + 56) & 0xFFFFFFFF), $t228);
$t229 = __loadI64($l3 + 1528);
__storeI64((($l25 + 64) & 0xFFFFFFFF), $t229);
$t230 = __loadI64($l3 + 1480);
__storeI64((($l25 + 72) & 0xFFFFFFFF), $t230);
$t231 = __loadI64($l3 + 1488);
__storeI64((($l25 + 80) & 0xFFFFFFFF), $t231);
$t232 = __loadI64($l3 + 1496);
__storeI64((($l25 + 88) & 0xFFFFFFFF), $t232);
$l30 = 0;
$l29 = 0;
$l38 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t233 = ($l12 === 4);
if ($t233) { break 2; }
$l39 = ($l12 & 0xFFFFFFFF);
$l14 = ($l25 + (__mul32($l39, 24))) & 0xFFFFFFFF;
$t234 = __loadI32($l14);
$t235 = __loadI64($l14 + 16);
$l5 = $t235;
$l37 = (int)(($l5 < -6917529027641081856));
$l8 = ($l37) ? $l14 : $t234;
$t236 = __loadI3216U($l3 + 1600);
$l4 = $t236;
do {
do {
$t237 = __loadI64($l14 + 8);
$l5 = ($l37) ? ((__shru64($l5, 56)) & 31) : $t237;
$t238 = (((int)(($l5 === 0))) === 0);
if ($t238) { break 1; }
$l5 = 0;
break 2;
} while (false);
$t239 = __loadI328S($l8);
$t240 = (__s32($t239) <= __s32(4294967231));
if ($t240) { break 5; }
} while (false);
$l15 = __add64($l12, 1);
__storeI64($l3 + 1672, 0);
__storeI64($l3 + 1664, $l5);
__storeI32($l3 + 1656, $l8);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t241 = F112::run(($l3 + 1656) & 0xFFFFFFFF);
$l14 = $t241;
$t242 = ($l14 === 1114112);
if ($t242) { break 2; }
$t243 = ($l14 > 65535);
if ($t243) { continue 1; }
F725::run(($l3 + 1576) & 0xFFFFFFFF, $l14);
continue 1;
}
} while (false);
do {
$t244 = __ltu64($l12, $l38);
if ($t244) { break 1; }
F68::run(($l3 + 288) & 0xFFFFFFFF, $l29, $l12, $l38, 2, 820831263);
$t245 = __loadI32($l3 + 288);
$l29 = $t245;
$t246 = __loadI64($l3 + 296);
$l38 = $t246;
} while (false);
$l8 = ($l39 << (1 & 31)) & 0xFFFFFFFF;
__storeI3216((($l29 + $l8) & 0xFFFFFFFF), $l4);
$t247 = __loadI3216U($l3 + 1600);
$l14 = ($t247 - ($l4 & 65535)) & 0xFFFFFFFF;
$t248 = (($l14 & 65535) !== $l14);
if ($t248) { break 3; }
do {
$t249 = __ltu64($l12, $l30);
if ($t249) { break 1; }
F68::run(($l3 + 272) & 0xFFFFFFFF, $l28, $l12, $l30, 2, 820831263);
$t250 = __loadI32($l3 + 272);
$l28 = $t250;
$t251 = __loadI64($l3 + 280);
$l30 = $t251;
} while (false);
__storeI3216((($l28 + $l8) & 0xFFFFFFFF), $l14);
$l12 = $l15;
continue 1;
}
} while (false);
$l12 = 4;
F69::run($l25, 4, $l41);
__storeI64($l3 + 1544, 0);
__storeI64($l3 + 1552, 0);
__storeI64($l3 + 1560, 0);
__storeI64($l3 + 1568, 0);
$t252 = __loadI64($l3 + 1600);
$l15 = $t252;
$t253 = __loadI64($l3 + 1592);
$l41 = $t253;
$t254 = __loadI64($l3 + 1584);
$l5 = $t254;
$t255 = __loadI32($l3 + 1576);
$l37 = $t255;
F658::run(($l3 + 1544) & 0xFFFFFFFF, 0);
F658::run(($l3 + 1544) & 0xFFFFFFFF, 1024);
$l8 = 54;
$l14 = $l28;
$l4 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F725::run(($l3 + 1544) & 0xFFFFFFFF, $l8);
do {
$t256 = ($l12 !== 0);
if ($t256) { break 1; }
$l12 = (__ltu64($l15, $l5)) ? $l15 : $l5;
do {
$t257 = ($l30 === 0);
if ($t257) { break 1; }
F70::run($l28);
} while (false);
$l12 = ($l37) ? $l12 : $l5;
do {
$t258 = ($l38 === 0);
if ($t258) { break 1; }
F70::run($l29);
} while (false);
F70::run($l40 & 4294967295);
F90::run(($l3 + 1544) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $l37, $l12);
do {
$t259 = ($l41 === 0);
if ($t259) { break 1; }
F70::run($l37);
} while (false);
$t260 = __loadI64($l3 + 1560);
$l38 = $t260;
$t261 = __loadI32($l3 + 1544);
$l14 = $t261;
$t262 = __loadI64($l3 + 1568);
$l5 = $t262;
$t263 = __loadI64($l3 + 1552);
$l12 = $t263;
__storeI64($l3 + 1600, 0);
__storeI64($l3 + 1592, 0);
__storeI64($l3 + 1584, 0);
__storeI64($l3 + 1576, 0);
F122::run(($l3 + 1576) & 0xFFFFFFFF, 768);
F728::run(($l3 + 1544) & 0xFFFFFFFF, $l36, $l31, 1886352244);
$l40 = ($l14) ? ((__ltu64($l5, $l12)) ? $l5 : $l12) : $l12;
do {
do {
do {
$t264 = __loadI328U($l3 + 1544);
$t265 = ($t264 !== 1);
if ($t265) { break 1; }
$t266 = __loadI32($l3 + 1560);
$t267 = ($t266 < 32);
if ($t267) { break 1; }
$t268 = __loadI32($l3 + 1556);
$l13 = $t268;
$t269 = !__ltu64($l33, (__add64($l13, 32)));
if ($t269) { break 2; }
} while (false);
$l12 = 28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t270 = ($l12 === 0);
if ($t270) { break 3; }
F88::run(($l3 + 1576) & 0xFFFFFFFF, 0);
$l12 = __add64($l12, -1);
continue 1;
}
} while (false);
F90::run(($l3 + 1576) & 0xFFFFFFFF, ((($l32 + $l13) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF, 28);
} while (false);
$t271 = __loadI32($l3 + 1576);
$l13 = $t271;
$t272 = __loadI64($l3 + 1600);
$l15 = $t272;
$t273 = __loadI64($l3 + 1584);
$l12 = $t273;
$t274 = __loadI64($l3 + 1592);
$l41 = $t274;
$l5 = 0;
F180::run(($l3 + 256) & 0xFFFFFFFF, 0, 8, 0, 32, 113519515);
$t275 = __loadI64($l3 + 264);
$l30 = $t275;
$t276 = __loadI32($l3 + 256);
$l4 = $t276;
__storeI32($l4 + 24, 1751474532);
__storeI64($l4 + 16, $l59);
__storeI64($l4 + 8, $l52);
__storeI32($l4, $l53);
__storeI32((($l4 + 280) & 0xFFFFFFFF), 1886352244);
__storeI64((($l4 + 272) & 0xFFFFFFFF), $l41);
__storeI64((($l4 + 264) & 0xFFFFFFFF), ($l13) ? ((__ltu64($l15, $l12)) ? $l15 : $l12) : $l12);
__storeI32((($l4 + 256) & 0xFFFFFFFF), $l13);
__storeI32((($l4 + 248) & 0xFFFFFFFF), 1851878757);
__storeI64((($l4 + 240) & 0xFFFFFFFF), $l38);
__storeI64((($l4 + 232) & 0xFFFFFFFF), $l40);
__storeI32((($l4 + 224) & 0xFFFFFFFF), $l14);
__storeI32((($l4 + 216) & 0xFFFFFFFF), 1668112752);
__storeI64((($l4 + 208) & 0xFFFFFFFF), $l26);
__storeI64((($l4 + 200) & 0xFFFFFFFF), $l34);
__storeI32((($l4 + 192) & 0xFFFFFFFF), $l27);
__storeI32((($l4 + 184) & 0xFFFFFFFF), 1735162214);
__storeI64((($l4 + 176) & 0xFFFFFFFF), $l54);
__storeI64((($l4 + 168) & 0xFFFFFFFF), $l60);
__storeI32((($l4 + 160) & 0xFFFFFFFF), $l44);
__storeI32((($l4 + 152) & 0xFFFFFFFF), 1819239265);
__storeI64((($l4 + 144) & 0xFFFFFFFF), $l55);
__storeI64((($l4 + 136) & 0xFFFFFFFF), $l42);
__storeI32((($l4 + 128) & 0xFFFFFFFF), $l45);
__storeI32((($l4 + 120) & 0xFFFFFFFF), 1752003704);
__storeI64((($l4 + 112) & 0xFFFFFFFF), $l56);
__storeI64((($l4 + 104) & 0xFFFFFFFF), $l46);
__storeI32((($l4 + 96) & 0xFFFFFFFF), $l47);
__storeI32((($l4 + 88) & 0xFFFFFFFF), 1835104368);
__storeI64((($l4 + 80) & 0xFFFFFFFF), $l57);
__storeI64((($l4 + 72) & 0xFFFFFFFF), $l48);
__storeI32((($l4 + 64) & 0xFFFFFFFF), $l49);
__storeI32((($l4 + 56) & 0xFFFFFFFF), 1751672161);
__storeI64((($l4 + 48) & 0xFFFFFFFF), $l58);
__storeI64((($l4 + 40) & 0xFFFFFFFF), $l50);
__storeI32((($l4 + 32) & 0xFFFFFFFF), $l51);
__storeI32($l3 + 1284, 1886545264);
__storeI64($l3 + 1276, 7449362185239684973);
__storeI64($l3 + 1268, 7167043539125350194);
$l34 = 9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = __add64($l5, 1);
$l14 = ((($l3 + 1268) & 0xFFFFFFFF) + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t277 = ($l12 === 6);
if ($t277) { break 2; }
$t278 = __loadI32($l14);
$l13 = $t278;
F728::run(($l3 + 1576) & 0xFFFFFFFF, $l36, $l31, $l13);
do {
do {
$t279 = __loadI328U($l3 + 1576);
$t280 = ($t279 !== 1);
if ($t280) { break 1; }
$t281 = __loadI32($l3 + 1592);
$l8 = $t281;
$l5 = $l8;
$t282 = __loadI32($l3 + 1588);
$l37 = $t282;
$t283 = __ltu64($l33, (__add64($l5, $l37)));
if ($t283) { break 1; }
$t284 = $l8;
if ($t284) { break 2; }
} while (false);
$l12 = __add64($l12, 1);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F520::run(($l3 + 1232) & 0xFFFFFFFF, $l5);
F90::run(($l3 + 1232) & 0xFFFFFFFF, ($l35 + $l37) & 0xFFFFFFFF, $l5);
$t285 = __loadI64($l3 + 1256);
$l15 = $t285;
$t286 = __loadI64($l3 + 1240);
$l5 = $t286;
$t287 = __loadI32($l3 + 1232);
$l8 = $t287;
$l5 = ($l8) ? ((__ltu64($l15, $l5)) ? $l15 : $l5) : $l5;
$t288 = __loadI64($l3 + 1248);
$l15 = $t288;
do {
$t289 = __ltu64($l34, $l30);
if ($t289) { break 1; }
F180::run(($l3 + 240) & 0xFFFFFFFF, $l4, $l34, $l30, 32, 113519515);
$t290 = __loadI32($l3 + 240);
$l4 = $t290;
$t291 = __loadI64($l3 + 248);
$l30 = $t291;
} while (false);
$l14 = ($l4 + (((($l34 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l14 + 24, $l13);
__storeI64($l14 + 16, $l15);
__storeI64($l14 + 8, $l5);
__storeI32($l14, $l8);
$l34 = __add64($l34, 1);
$l5 = $l12;
continue 2;
} while (false);
break;
}
$l12 = 1;
$l25 = 0;
$l26 = -1;
$l5 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t292 = ($l12 === $l34);
if ($t292) { break 1; }
$l40 = __add64($l12, 1);
$l15 = $l26;
$l13 = $l25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t293 = ($l15 === 0);
if ($t293) { break 7; }
$l38 = __add64($l12, -1);
$t294 = !__ltu64($l38, $l5);
if ($t294) { break 6; }
$t295 = !__ltu64($l12, $l5);
if ($t295) { break 5; }
$l14 = ($l4 + $l13) & 0xFFFFFFFF;
$t296 = __loadI32((($l14 + 24) & 0xFFFFFFFF));
$t297 = __loadI32((($l14 + 56) & 0xFFFFFFFF));
$t298 = ($t296 <= $t297);
if ($t298) { break 7; }
do {
$t299 = ($l30 !== 0);
if ($t299) { break 1; }
__storeI64($l3 + 1656, 0);
__storeI64($l3 + 1672, 0);
__storeI64($l3 + 1664, $l5);
__storeI32($l3 + 1656, $l4);
F820::run(($l3 + 1656) & 0xFFFFFFFF, $l5, $l5);
$t300 = __loadI64($l3 + 1672);
$l30 = $t300;
$t301 = __loadI64($l3 + 1664);
$l5 = $t301;
$t302 = __loadI32($l3 + 1656);
$l4 = $t302;
} while (false);
$l14 = ($l4 + $l13) & 0xFFFFFFFF;
$t303 = __loadI64($l14 + 24);
__storeI64($l3 + 1600, $t303);
$t304 = __loadI64($l14 + 16);
__storeI64($l3 + 1592, $t304);
$t305 = __loadI64($l14 + 8);
__storeI64($l3 + 1584, $t305);
$t306 = __loadI64($l14);
__storeI64($l3 + 1576, $t306);
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI64($l14 + 16, 0);
__storeI32($l14 + 24, 0);
$t307 = !__ltu64($l12, $l5);
if ($t307) { break 4; }
do {
$t308 = ($l30 !== 0);
if ($t308) { break 1; }
__storeI64($l3 + 1632, 0);
__storeI64($l3 + 1648, 0);
__storeI64($l3 + 1640, $l5);
__storeI32($l3 + 1632, $l4);
F820::run(($l3 + 1632) & 0xFFFFFFFF, $l5, $l5);
$t309 = __loadI64($l3 + 1648);
$l30 = $t309;
$t310 = __loadI64($l3 + 1640);
$l5 = $t310;
$t311 = __loadI32($l3 + 1632);
$l4 = $t311;
} while (false);
$l14 = ($l4 + $l13) & 0xFFFFFFFF;
$l8 = ($l14 + 56) & 0xFFFFFFFF;
$t312 = __loadI64($l8);
__storeI64($l3 + 1568, $t312);
$l37 = ($l14 + 48) & 0xFFFFFFFF;
$t313 = __loadI64($l37);
__storeI64($l3 + 1560, $t313);
$l39 = ($l14 + 40) & 0xFFFFFFFF;
$t314 = __loadI64($l39);
__storeI64($l3 + 1552, $t314);
$l14 = ($l14 + 32) & 0xFFFFFFFF;
$t315 = __loadI64($l14);
__storeI64($l3 + 1544, $t315);
$t316 = __loadI64($l3 + 1576);
__storeI64($l14, $t316);
$t317 = __loadI64($l3 + 1584);
__storeI64($l39, $t317);
$t318 = __loadI64($l3 + 1592);
__storeI64($l37, $t318);
$t319 = __loadI64($l3 + 1600);
__storeI64($l8, $t319);
$t320 = !__ltu64($l38, $l5);
if ($t320) { break 3; }
do {
$t321 = ($l30 !== 0);
if ($t321) { break 1; }
__storeI64($l3 + 1608, 0);
__storeI64($l3 + 1624, 0);
__storeI64($l3 + 1616, $l5);
__storeI32($l3 + 1608, $l4);
F820::run(($l3 + 1608) & 0xFFFFFFFF, $l5, $l5);
$t322 = __loadI64($l3 + 1624);
$l30 = $t322;
$t323 = __loadI64($l3 + 1616);
$l5 = $t323;
$t324 = __loadI32($l3 + 1608);
$l4 = $t324;
} while (false);
$l14 = ($l4 + $l13) & 0xFFFFFFFF;
$t325 = __loadI64($l14 + 24);
__storeI64($l3 + 1536, $t325);
$t326 = __loadI64($l14 + 16);
__storeI64($l3 + 1528, $t326);
$t327 = __loadI64($l14 + 8);
__storeI64($l3 + 1520, $t327);
$t328 = __loadI64($l14);
__storeI64($l3 + 1512, $t328);
$t329 = __loadI64($l3 + 1544);
__storeI64($l14, $t329);
$t330 = __loadI64($l3 + 1552);
__storeI64($l14 + 8, $t330);
$t331 = __loadI64($l3 + 1560);
__storeI64($l14 + 16, $t331);
$t332 = __loadI64($l3 + 1568);
__storeI64($l14 + 24, $t332);
$l15 = __add64($l15, 1);
$l13 = ($l13 + 4294967264) & 0xFFFFFFFF;
F118::run(($l3 + 1512) & 0xFFFFFFFF);
$l12 = $l38;
continue 1;
}
} while (false);
$l12 = $l5 << (4 & 63);
$l14 = 16;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t333 = __ltu64($l12, (($l14 & 65535) << (1 & 63)));
if ($t333) { break 2; }
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l14 = ($l14 << (1 & 31)) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l26 = 0;
__storeI64($l3 + 1504, 0);
__storeI64($l3 + 1496, 0);
__storeI64($l3 + 1488, 0);
__storeI64($l3 + 1480, 0);
F122::run(($l3 + 1480) & 0xFFFFFFFF, 256);
F725::run(($l3 + 1480) & 0xFFFFFFFF, ($l5 & 0xFFFFFFFF));
F725::run(($l3 + 1480) & 0xFFFFFFFF, $l14);
F725::run(($l3 + 1480) & 0xFFFFFFFF, $l13);
F725::run(($l3 + 1480) & 0xFFFFFFFF, ((($l12 & 0xFFFFFFFF)) - $l14) & 0xFFFFFFFF);
$l12 = $l12 | 12;
$l15 = $l5;
$l14 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t334 = ($l15 !== 0);
if ($t334) { break 1; }
$l12 = 0;
break 3;
} while (false);
$t335 = __loadI32($l14);
$l13 = ($l14 + 8) & 0xFFFFFFFF;
$t336 = __loadI64($l13);
$l38 = $t336;
$t337 = F821::run((($l38 === 0)) ? 437376 : $t335, $l38);
$l8 = $t337;
$t338 = __loadI64($l13);
$l38 = $t338;
$t339 = __loadI32((($l14 + 24) & 0xFFFFFFFF));
$l13 = $t339;
F657::run(($l3 + 1480) & 0xFFFFFFFF, $l13);
F657::run(($l3 + 1480) & 0xFFFFFFFF, $l8);
F657::run(($l3 + 1480) & 0xFFFFFFFF, ($l12 & 0xFFFFFFFF));
F657::run(($l3 + 1480) & 0xFFFFFFFF, ($l38 & 0xFFFFFFFF));
$l26 = (($l13 === 1751474532)) ? $l12 : $l26;
$l15 = __add64($l15, -1);
$l14 = ($l14 + 32) & 0xFFFFFFFF;
$l12 = __add64(((__add64($l38, 3)) & 562949953421308), $l12);
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t340 = ($l12 === $l5);
if ($t340) { break 1; }
$l14 = ($l4 + (((($l12 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t341 = __loadI32($l14);
$t342 = __loadI64($l14 + 8);
$l15 = $t342;
F90::run(($l3 + 1480) & 0xFFFFFFFF, (($l15 === 0)) ? 437376 : $t341, $l15);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t343 = __loadI328U($l3 + 1504);
$t344 = (($t343 & 3) === 0);
if ($t344) { break 3; }
F88::run(($l3 + 1480) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
$t345 = __loadI64($l3 + 1504);
$l12 = $t345;
do {
$t346 = ($l26 === 0);
if ($t346) { break 1; }
$t347 = __ltu64($l12, (__add64($l26, 12)));
if ($t347) { break 1; }
F120::run(($l3 + 224) & 0xFFFFFFFF, ($l3 + 1480) & 0xFFFFFFFF);
$t348 = __loadI32($l3 + 224);
$t349 = __loadI64($l3 + 232);
$t350 = F821::run($t348, $t349);
F819::run(($l3 + 1480) & 0xFFFFFFFF, __add64($l26, 8), (2981146554 - $t350) & 0xFFFFFFFF);
$t351 = __loadI64($l3 + 1504);
$l12 = $t351;
} while (false);
$t352 = __loadI32($l3 + 1480);
$l14 = $t352;
$t353 = __loadI64($l3 + 1488);
$l15 = $t353;
$t354 = __loadI64($l3 + 1496);
$l38 = $t354;
F664::run($l4, $l5, $l30);
__storeI64($l3 + 1176, $l38);
__storeI64($l3 + 1168, ($l14) ? ((__ltu64($l12, $l15)) ? $l12 : $l15) : $l15);
__storeI32($l3 + 1164, $l24);
__storeI32($l3 + 1160, $l14);
break 32;
} while (false);
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
F41::run(409347378, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(409347378, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(409347378, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(409347378, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = __add64($l26, -1);
$l25 = ($l25 + 32) & 0xFFFFFFFF;
$l12 = $l40;
continue 1;
}
} while (false);
F658::run(($l3 + 1544) & 0xFFFFFFFF, 768);
F658::run(($l3 + 1544) & 0xFFFFFFFF, 256);
F658::run(($l3 + 1544) & 0xFFFFFFFF, 2308);
$t355 = __loadI3216U($l13);
F725::run(($l3 + 1544) & 0xFFFFFFFF, $t355);
$t356 = __loadI3216U($l14);
F725::run(($l3 + 1544) & 0xFFFFFFFF, $t356);
$l12 = __add64($l12, -1);
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$t357 = __loadI3216U($l4);
$l8 = $t357;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F38::run(410415631, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(410415631, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1172274349, 461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t358 = __loadI6432U($l14);
$l5 = $t358;
$t359 = !__ltu64($l5, $l26);
if ($t359) { break 2; }
$l12 = __add64($l12, 1);
$l13 = ($l25 + (((($l5 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t360 = ($l4 === 0);
if ($t360) { break 1; }
$t361 = __loadI32($l13);
$l8 = $t361;
break 2;
} while (false);
$t362 = $l37;
if ($t362) { break 5; }
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$t363 = __loadI32($l39);
$t364 = __loadI32($l13);
$l8 = $t364;
$t365 = ($t363 === $l8);
if ($t365) { continue 2; }
} while (false);
break;
}
do {
$t366 = __ltu64($l15, $l41);
if ($t366) { break 1; }
$t367 = ($l15 === -1);
if ($t367) { break 5; }
F68::run(($l3 + 424) & 0xFFFFFFFF, $l28, $l15, $l41, 8, 2344548699);
$t368 = __loadI32($l3 + 424);
$l28 = $t368;
$t369 = __loadI64($l3 + 432);
$l41 = $t369;
} while (false);
$l38 = __add64($l38, (((int)(($l8 < 65535)))));
$t370 = __loadI64($l13);
__storeI64((($l28 + (((($l15 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t370);
$l15 = __add64($l15, 1);
$l13 = 0;
continue 2;
} while (false);
break;
}
F41::run(1172274349, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1172274349, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1172274349, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t371 = __loadI64($l3 + 1600);
$l5 = $t371;
$t372 = __loadI64($l3 + 1592);
$l12 = $t372;
$t373 = __loadI32($l3 + 1588);
$l24 = $t373;
$t374 = __loadI32($l3 + 1584);
$l14 = $t374;
F118::run(($l3 + 1320) & 0xFFFFFFFF);
F118::run(($l3 + 1352) & 0xFFFFFFFF);
break 10;
} while (false);
F41::run(56759757, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t375 = __loadI64($l3 + 1600);
$l5 = $t375;
$t376 = __loadI64($l3 + 1592);
$l12 = $t376;
$t377 = __loadI32($l3 + 1588);
$l24 = $t377;
$t378 = __loadI32($l3 + 1584);
$l14 = $t378;
F118::run(($l3 + 1352) & 0xFFFFFFFF);
break 8;
} while (false);
F41::run(56759757, 181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(56759757, 144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(819165120, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(819165120, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(819165120, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t379 = (($l2 & 1) === 0);
if ($t379) { break 1; }
$t380 = ($l11 !== 0);
if ($t380) { break 1; }
F816::run(($l3 + 512) & 0xFFFFFFFF, 0);
__storeI32($l3 + 696, 0);
__fill($__bloodpdfEngineM, $l6, 0, 72);
__storeI328($l3 + 700, 0);
__storeI64($l3 + 568, 0);
__storeI64($l3 + 560, 9);
__storeI32($l3 + 556, 0);
__storeI32($l3 + 552, 272493);
__storeI64($l3 + 676, 0);
__storeI32($l3 + 672, 309776);
__storeI64($l3 + 592, 0);
__storeI64($l3 + 584, 9);
__storeI32($l3 + 580, 0);
__storeI32($l3 + 576, 272493);
__storeI64($l3 + 684, 0);
__storeI32($l3 + 692, 0);
do {
$t381 = ($l10 !== 0);
if ($t381) { break 1; }
F180::run(($l3 + 8) & 0xFFFFFFFF, $l9, 0, 0, 192, 491623999);
$t382 = __loadI32($l3 + 8);
$l9 = $t382;
$t383 = __loadI64($l3 + 16);
$l10 = $t383;
} while (false);
__copy($__bloodpdfEngineM, $l9, ($l3 + 512) & 0xFFFFFFFF, 192);
$l11 = 1;
} while (false);
__storeI64($l0 + 16, $l10);
__storeI64($l0 + 8, $l11);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
$__bloodpdfEngineG0 = ($l3 + 1744) & 0xFFFFFFFF;
return;
} while (false);
$t384 = __loadI64($l3 + 1600);
$l5 = $t384;
$t385 = __loadI64($l3 + 1592);
$l12 = $t385;
$t386 = __loadI32($l3 + 1588);
$l24 = $t386;
$t387 = __loadI32($l3 + 1584);
$l14 = $t387;
} while (false);
F118::run(($l3 + 1384) & 0xFFFFFFFF);
F118::run(($l3 + 1416) & 0xFFFFFFFF);
F118::run(($l3 + 1448) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 1200, $l5);
__storeI64($l3 + 1192, $l12);
__storeI32($l3 + 1188, $l24);
__storeI32($l3 + 1184, $l14);
F61::run(($l3 + 1184) & 0xFFFFFFFF);
$t388 = __loadI64($l23 + 56);
__storeI64($l3 + 1176, $t388);
$t389 = __loadI64($l23 + 48);
__storeI64($l3 + 1168, $t389);
$t390 = __loadI64($l23 + 40);
__storeI64($l3 + 1160, $t390);
F663::run(($l3 + 1160) & 0xFFFFFFFF);
} while (false);
$l14 = 0;
$l12 = 0;
$l5 = 0;
$l37 = 0;
$l15 = 0;
do {
$t391 = __loadI64($l23 + 960);
$l38 = $t391;
$t392 = ($l38 === 0);
if ($t392) { break 1; }
F138::run(($l3 + 152) & 0xFFFFFFFF, 0, 0, 0, 4, $l38, 0, 491623999);
$t393 = __loadI64($l23 + 960);
$l5 = $t393;
$t394 = __loadI32($l3 + 152);
$l37 = $t394;
$t395 = __loadI64($l3 + 168);
$l15 = $t395;
} while (false);
$l39 = ($l23 + 1096) & 0xFFFFFFFF;
$l13 = 2;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t396 = ($l5 === $l12);
if ($t396) { break 2; }
$t397 = __loadI64($l23 + 984);
$t398 = !__ltu64($l12, $t397);
if ($t398) { break 3; }
do {
$t399 = __loadI32($l23 + 976);
$t400 = __loadI3216U((($t399 + $l14) & 0xFFFFFFFF));
$l4 = $t400;
$t401 = ($l4 !== 65535);
if ($t401) { break 1; }
$t402 = __loadI32($l23 + 952);
$t403 = __loadI3216U((($t402 + $l14) & 0xFFFFFFFF));
$t404 = F738::run($l23, $t403);
$l4 = $t404;
} while (false);
do {
$t405 = __ltu64($l12, $l15);
if ($t405) { break 1; }
F68::run(($l3 + 136) & 0xFFFFFFFF, $l37, $l12, $l15, 4, 491623999);
$t406 = __loadI32($l3 + 136);
$l37 = $t406;
$t407 = __loadI64($l3 + 144);
$l15 = $t407;
} while (false);
$l8 = ($l37 + $l13) & 0xFFFFFFFF;
__storeI3216($l8, $l4);
__storeI3216((($l8 + 4294967294) & 0xFFFFFFFF), ($l12 & 0xFFFFFFFF));
$l12 = __add64($l12, 1);
$l14 = ($l14 + 2) & 0xFFFFFFFF;
$l13 = ($l13 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t408 = __loadI64((($l23 + 128) & 0xFFFFFFFF));
$l12 = $t408;
$t409 = __loadI64((($l23 + 120) & 0xFFFFFFFF));
$l14 = ($l23 + (((((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t409) === 0)) ? 928 : 112)) & 0xFFFFFFFF;
$t410 = __loadI64($l14 + 16);
$l12 = $t410;
$t411 = __loadI64($l14 + 8);
$l13 = (int)(($l12 < -6917529027641081856));
$l12 = ($l13) ? ((__shru64($l12, 56)) & 31) : $t411;
F520::run(($l3 + 1712) & 0xFFFFFFFF, $l12);
$t412 = __loadI32($l14);
$l13 = ($l13) ? $l14 : $t412;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t413 = ($l12 === 0);
if ($t413) { break 2; }
do {
do {
$t414 = __loadI328U($l13);
$l14 = $t414;
$t415 = (((($l14 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t415) { break 1; }
$t416 = ((((($l14 & 4294967263) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t416) { break 1; }
$l4 = $l14 & 255;
$t417 = ($l4 === 95);
if ($t417) { break 1; }
$t418 = ($l4 !== 45);
if ($t418) { break 2; }
} while (false);
F88::run(($l3 + 1712) & 0xFFFFFFFF, $l14);
} while (false);
$l12 = __add64($l12, -1);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F567::run(($l3 + 112) & 0xFFFFFFFF, ($l3 + 1712) & 0xFFFFFFFF);
__storeI32($l3 + 1580, 0);
$t419 = __loadI64($l3 + 128);
$l12 = $t419;
__storeI64($l3 + 1592, $l12);
$t420 = __loadI64($l3 + 120);
$l38 = $t420;
__storeI64($l3 + 1584, $l38);
$t421 = __loadI32($l3 + 112);
$l14 = $t421;
__storeI32($l3 + 1576, $l14);
do {
$t422 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l38) !== 0);
if ($t422) { break 1; }
$l13 = (int)(($l12 < 1));
$l14 = 264064;
$l38 = 13;
$l12 = 0;
$t423 = $l13;
if ($t423) { break 1; }
F61::run(($l3 + 1576) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 1152, $l12);
__storeI64($l3 + 1144, $l38);
__storeI32($l3 + 1140, 0);
__storeI32($l3 + 1136, $l14);
$t424 = __loadI32($l23 + 1368);
$l14 = $t424;
$t425 = __loadI32($l23 + 960);
$l13 = $t425;
$l12 = 6;
F520::run(($l3 + 1680) & 0xFFFFFFFF, 6);
$l14 = ((__mul32($l14, 2654435761)) ^ (__mul32($l13, 40503))) ^ 1513888638;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t426 = ($l12 === 0);
if ($t426) { break 2; }
$l13 = __divu($l14, 26);
F88::run(($l3 + 1680) & 0xFFFFFFFF, ((((__mul32($l13, 230)) + $l14) & 0xFFFFFFFF) + 65) & 0xFFFFFFFF);
$l14 = ($l13 ^ ($l14 >> (5 & 31))) ^ 2654435769;
$l12 = __add64($l12, -1);
continue 1;
}
} while (false);
F567::run(($l3 + 88) & 0xFFFFFFFF, ($l3 + 1680) & 0xFFFFFFFF);
$t427 = __loadI32($l3 + 88);
$l14 = $t427;
$t428 = __loadI64($l3 + 96);
$l12 = $t428;
$t429 = __loadI64($l3 + 104);
$l38 = $t429;
__storeI64($l19, 0);
__storeI64($l19 + 8, 0);
__storeI32($l19 + 16, 0);
__storeI32($l3 + 1116, 0);
__storeI32($l3 + 1088, 309776);
__storeI64($l3 + 1128, $l38);
__storeI64($l3 + 1120, $l12);
__storeI32($l3 + 1112, $l14);
F300::run(($l3 + 1112) & 0xFFFFFFFF, ($l3 + 1088) & 0xFFFFFFFF);
do {
$t430 = __loadI64($l3 + 1128);
$t431 = ($t430 < 1);
if ($t431) { break 1; }
F61::run(($l3 + 1112) & 0xFFFFFFFF);
} while (false);
$t432 = __loadI64($l3 + 1096);
$l12 = $t432;
do {
do {
$t433 = __loadI64($l3 + 1104);
$l38 = $t433;
$t434 = ($l38 < 1);
if ($t434) { break 1; }
$t435 = !__ltu64($l12, $l38);
if ($t435) { break 1; }
$t436 = __loadI32($l3 + 1088);
__storeI328((($t436 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF), 43);
$l12 = __add64($l12, 1);
break 2;
} while (false);
__storeI64($l3 + 1224, $l38);
__storeI64($l3 + 1216, $l12);
$t437 = __loadI64($l3 + 1088);
__storeI64($l3 + 1208, $t437);
F301::run(($l3 + 64) & 0xFFFFFFFF, $l21, 301660, 1, 491623999);
$t438 = __loadI64($l3 + 80);
__storeI64($l3 + 1104, $t438);
$t439 = __loadI64($l3 + 64);
__storeI64($l3 + 1088, $t439);
$t440 = __loadI64($l3 + 72);
$l12 = $t440;
} while (false);
__storeI64($l3 + 1096, $l12);
F300::run(($l3 + 1136) & 0xFFFFFFFF, ($l3 + 1088) & 0xFFFFFFFF);
do {
$t441 = __loadI64($l3 + 1152);
$t442 = ($t441 < 1);
if ($t442) { break 1; }
F61::run(($l3 + 1136) & 0xFFFFFFFF);
} while (false);
$t443 = __loadI32($l23 + 1096);
$t444 = __loadI64($l23 + 1104);
$l12 = $t444;
$t445 = __loadI32($l23 + 1120);
$t446 = __loadI64($l23 + 1128);
$l38 = $t446;
F649::run(($l3 + 40) & 0xFFFFFFFF, (($l12 === 0)) ? 437376 : $t443, $l12, (($l38 === 0)) ? 437376 : $t445, $l38);
$t447 = __loadI32($l23 + 1368);
$l14 = $t447;
$t448 = __loadI32($l3 + 40);
$l13 = $t448;
$t449 = __loadI64($l3 + 48);
$l12 = $t449;
$t450 = __loadI64($l3 + 56);
$l38 = $t450;
__copy($__bloodpdfEngineM, ($l3 + 704) & 0xFFFFFFFF, $l23, 40);
$t451 = __loadI64($l39 + 16);
__storeI64($l7 + 16, $t451);
$t452 = __loadI64($l39 + 8);
__storeI64($l7 + 8, $t452);
$t453 = __loadI64($l39);
__storeI64($l7, $t453);
F822::run($l7);
__storeI64($l17, 0);
__storeI64($l17 + 8, 0);
__storeI32($l17 + 16, 0);
$t454 = __loadI64($l3 + 1088);
__storeI64($l18, $t454);
$t455 = __loadI64($l3 + 1096);
__storeI64($l18 + 8, $t455);
$t456 = __loadI64($l3 + 1104);
__storeI64($l18 + 16, $t456);
$t457 = __loadI64($l3 + 1160);
__storeI64($l16, $t457);
$t458 = __loadI64($l3 + 1168);
__storeI64($l16 + 8, $t458);
$t459 = __loadI64($l3 + 1176);
__storeI64($l16 + 16, $t459);
__storeI32($l3 + 888, $l14);
__storeI328($l3 + 892, 1);
__storeI32($l3 + 768, 309776);
__storeI64($l3 + 880, $l38);
__storeI64($l3 + 872, $l12);
__storeI32($l3 + 868, 0);
__storeI32($l3 + 864, $l13);
__storeI64($l3 + 832, $l15);
__storeI64($l3 + 824, $l5);
__storeI32($l3 + 820, 0);
__storeI32($l3 + 816, $l37);
do {
$t460 = __ltu64($l11, $l10);
if ($t460) { break 1; }
F180::run(($l3 + 24) & 0xFFFFFFFF, $l9, $l11, $l10, 192, 491623999);
$t461 = __loadI32($l3 + 24);
$l9 = $t461;
$t462 = __loadI64($l3 + 32);
$l10 = $t462;
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l11 & 0xFFFFFFFF)), 192))) & 0xFFFFFFFF, ($l3 + 704) & 0xFFFFFFFF, 192);
$l11 = __add64($l11, 1);
continue 2;
} while (false);
break;
}
F41::run(245811999, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(245811999, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
