<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1889 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0.0;
$l69 = 0.0;
$l70 = 0.0;
$l71 = 0.0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l11 = ($__bloodpdfEngineG0 - 1968) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = ((int)(($l2 === 4294967295))) | ((int)(!__ltu64($l2, $l4)));
$l13 = $l12 | $l10;
$l14 = ($l1 + 760) & 0xFFFFFFFF;
$l15 = ($l6 + 32) & 0xFFFFFFFF;
$l16 = ($l6 + 64) & 0xFFFFFFFF;
$l17 = ($l1 + 3109) & 0xFFFFFFFF;
$l18 = ($l1 + 3110) & 0xFFFFFFFF;
$l19 = ($l1 + 1232) & 0xFFFFFFFF;
$l20 = ($l1 + 1080) & 0xFFFFFFFF;
$l21 = ($l1 + 1016) & 0xFFFFFFFF;
$l22 = ($l1 + 176) & 0xFFFFFFFF;
$l23 = ($l1 + 600) & 0xFFFFFFFF;
$l24 = ($l1 + 2504) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 2536);
$l25 = $t0;
$l26 = __add64($l25, 1);
$l27 = ($l3 + (__mul32($l2, 696))) & 0xFFFFFFFF;
$l28 = ((($l11 + 664) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l29 = ((($l11 + 64) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l30 = ((($l11 + 216) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l31 = ((($l11 + 1640) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l32 = ((($l11 + 280) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l33 = ((($l11 + 1704) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l34 = ((($l11 + 344) & 0xFFFFFFFF) + 48) & 0xFFFFFFFF;
$l35 = ((($l11 + 1864) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ((($l11 + 1584) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l37 = ((($l11 + 1536) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t1 = __loadF64($l5 + 24);
$l38 = $t1;
$t2 = __loadF64($l5 + 16);
$l39 = $t2;
$t3 = __loadF64($l5 + 8);
$l40 = $t3;
$t4 = __loadF64($l5);
$l41 = $t4;
$l3 = ((($l11 + 1368) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l42 = ($l1 + 3034) & 0xFFFFFFFF;
$l43 = ($l1 + 1840) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = ($l4 === $l26);
if ($t5) { break 1; }
$l44 = __sub64($l25, $l4);
do {
$l6 = (int)(($l25 === $l4));
$t6 = ($l6 === 0);
if ($t6) { break 1; }
__storeI32($l11 + 1948, 0);
$t7 = __loadI64($l1 + 2520);
$l45 = $t7;
$l2 = (int)(($l45 === 0));
__storeI64($l11 + 1960, ($l2) ? 0 : -5764607523034234880);
$t8 = __loadI32($l1 + 2504);
$l46 = (int)(($l45 < -6917529027641081856));
__storeI32($l11 + 1944, ($l46) ? $l24 : $t8);
$t9 = __loadI64($l1 + 2512);
__storeI64($l11 + 1952, ($l46) ? ((__shru64($l45, 56)) & 31) : $t9);
do {
$t10 = $l2;
if ($t10) { break 1; }
F73::run(($l11 + 1944) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 888) & 0xFFFFFFFF, $l23, 80);
do {
$t11 = __loadI328U($l11 + 888);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
F1890::run(($l11 + 888) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1864) & 0xFFFFFFFF, ($l11 + 888) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ($l11 + 728) & 0xFFFFFFFF, $l22, 160);
do {
$t13 = __loadI328U($l11 + 728);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
F1891::run(($l11 + 728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1704) & 0xFFFFFFFF, ($l11 + 728) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l11 + 664) & 0xFFFFFFFF, $l21, 64);
$t15 = __loadI328U($l11 + 664);
$t16 = ($t15 === 1);
if ($t16) { break 4; }
break 5;
} while (false);
$l45 = __add64($l44, -1);
$t17 = __ltu64($l45, $l25);
if ($t17) { break 2; }
F48::run(165882213, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l11 + 1968) & 0xFFFFFFFF;
return;
} while (false);
__storeI32($l11 + 1948, 0);
$t18 = __loadI32($l1 + 2528);
$l2 = ($t18 + (__mul32((($l45 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
$t19 = __loadI64((($l2 + 424) & 0xFFFFFFFF));
$l45 = $t19;
$l46 = (int)(($l45 === 0));
__storeI64($l11 + 1960, ($l46) ? 0 : -5764607523034234880);
$l47 = ($l2 + 408) & 0xFFFFFFFF;
$t20 = __loadI32($l47);
$t21 = $l47;
$l47 = (int)(($l45 < -6917529027641081856));
__storeI32($l11 + 1944, ($l47) ? $t21 : $t20);
$t22 = __loadI64((($l2 + 416) & 0xFFFFFFFF));
__storeI64($l11 + 1952, ($l47) ? ((__shru64($l45, 56)) & 31) : $t22);
do {
$t23 = $l46;
if ($t23) { break 1; }
F73::run(($l11 + 1944) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 888) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 80);
do {
$t24 = __loadI328U($l11 + 888);
$t25 = ($t24 !== 1);
if ($t25) { break 1; }
F1890::run(($l11 + 888) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1864) & 0xFFFFFFFF, ($l11 + 888) & 0xFFFFFFFF, 80);
__copy($__bloodpdfEngineM, ($l11 + 728) & 0xFFFFFFFF, $l2, 160);
do {
$t26 = __loadI328U($l11 + 728);
$t27 = ($t26 !== 1);
if ($t27) { break 1; }
F1891::run(($l11 + 728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1704) & 0xFFFFFFFF, ($l11 + 728) & 0xFFFFFFFF, 160);
__copy($__bloodpdfEngineM, ($l11 + 664) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF, 64);
$t28 = __loadI328U($l11 + 664);
$t29 = ($t28 !== 1);
if ($t29) { break 2; }
} while (false);
F1892::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
$l4 = __add64($l4, 1);
__copy($__bloodpdfEngineM, ($l11 + 1640) & 0xFFFFFFFF, ($l11 + 664) & 0xFFFFFFFF, 64);
do {
$t30 = __loadI64($l11 + 1960);
$l45 = $t30;
$t31 = __loadI64($l11 + 1952);
$l48 = (($l45 < -6917529027641081856)) ? ((__shru64($l45, 56)) & 31) : $t31;
$t32 = ($l48 !== 0);
if ($t32) { break 1; }
$t33 = __loadI328U($l11 + 1864);
$t34 = $t33 & 255;
if ($t34) { break 1; }
$t35 = __loadI328U($l11 + 1704);
$t36 = $t35 & 255;
if ($t36) { break 1; }
$t37 = __loadI328U($l11 + 664);
$t38 = $t37 & 255;
if ($t38) { break 1; }
do {
$t39 = __loadI328U($l11 + 1640);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
F501::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
$t41 = ($l45 < 1);
if ($t41) { continue 2; }
F64::run(($l11 + 1944) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
do {
do {
$t42 = $l6;
if ($t42) { break 1; }
$l49 = __add64($l44, -1);
$t43 = !__ltu64($l49, $l25);
if ($t43) { break 3; }
$t44 = __loadI32($l1 + 2528);
$l2 = ($t44 + (__mul32((($l49 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l11 + 1584) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l11 + 1536) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF, 48);
$t45 = __loadI328U((($l2 + 434) & 0xFFFFFFFF));
__storeI328($l11 + 1534, $t45);
$t46 = __loadI3216U((($l2 + 432) & 0xFFFFFFFF));
__storeI3216($l11 + 1532, $t46);
$l6 = ($l2 + 436) & 0xFFFFFFFF;
$l2 = ($l2 + 435) & 0xFFFFFFFF;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1584) & 0xFFFFFFFF, $l20, 56);
__copy($__bloodpdfEngineM, ($l11 + 1536) & 0xFFFFFFFF, $l19, 48);
$t47 = __loadI328U($l42);
__storeI328($l11 + 1534, $t47);
$t48 = __loadI3216U($l1 + 3032);
__storeI3216($l11 + 1532, $t48);
$l2 = $l18;
$l6 = $l17;
} while (false);
$t49 = __loadI328U($l6);
$l6 = $t49;
$t50 = __loadI328U($l2);
$l46 = $t50;
$l50 = $l38;
$l51 = $l39;
$l52 = $l40;
$l53 = $l41;
do {
$l47 = $l13 & 1;
$t51 = $l47;
if ($t51) { break 1; }
$t52 = __loadF64($l27 + 600);
$l54 = $t52;
do {
$t53 = __loadF64($l27 + 584);
$l55 = $t53;
$l2 = (int)(($l55 > (0.5)));
$t54 = $l2;
if ($t54) { break 1; }
$l50 = $l38;
$l51 = $l39;
$l52 = $l40;
$l53 = $l41;
$t55 = (((int)(($l54 > (0.5)))) === 0);
if ($t55) { break 2; }
} while (false);
$l53 = $l41;
do {
$l56 = (int)(($l54 > (0.5)));
$t56 = ($l56 === 0);
if ($t56) { break 1; }
$t57 = __loadF64($l27 + 592);
$l53 = $l41 - $t57;
} while (false);
$l50 = $l38;
$l52 = $l40;
do {
$t58 = ($l2 === 0);
if ($t58) { break 1; }
$t59 = __loadF64($l27 + 576);
$l52 = $l40 - $t59;
$l50 = $l55;
} while (false);
$l51 = ($l56) ? $l54 : $l39;
} while (false);
__storeF64($l11 + 1520, $l50);
__storeF64($l11 + 1512, $l51);
__storeF64($l11 + 1504, $l52);
__storeF64($l11 + 1496, $l53);
do {
do {
do {
do {
do {
do {
$l2 = $l10 & 1;
$t60 = $l2;
if ($t60) { break 1; }
do {
do {
do {
do {
$t61 = $l46;
if ($t61 === 0) { break 3; } elseif ($t61 === 1) { break 1; } else { break 2; }
} while (false);
F1512::run(($l11 + 632) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l16);
break 3;
} while (false);
F1512::run(($l11 + 600) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l16);
F1512::run(($l11 + 632) & 0xFFFFFFFF, ($l11 + 600) & 0xFFFFFFFF, $l15);
break 2;
} while (false);
$t62 = __loadI64($l11 + 1520);
__storeI64($l11 + 656, $t62);
$t63 = __loadI64($l11 + 1512);
__storeI64($l11 + 648, $t63);
$t64 = __loadI64($l11 + 1504);
__storeI64($l11 + 640, $t64);
$t65 = __loadI64($l11 + 1496);
__storeI64($l11 + 632, $t65);
} while (false);
$t66 = __loadI64($l11 + 656);
__storeI64($l11 + 1488, $t66);
$t67 = __loadI64($l11 + 648);
__storeI64($l11 + 1480, $t67);
$t68 = __loadI64($l11 + 640);
__storeI64($l11 + 1472, $t68);
$t69 = __loadI64($l11 + 632);
__storeI64($l11 + 1464, $t69);
$t70 = $l6;
if ($t70 === 0) { break 3; } elseif ($t70 === 1) { break 4; } elseif ($t70 === 2) { break 5; } elseif ($t70 === 3) { break 2; } else { break 3; }
} while (false);
$t71 = __loadI64($l5 + 24);
$l49 = $t71;
__storeI64($l11 + 656, $l49);
$t72 = __loadI64($l5 + 16);
$l57 = $t72;
__storeI64($l11 + 648, $l57);
$t73 = __loadI64($l5 + 8);
$l58 = $t73;
__storeI64($l11 + 640, $l58);
$t74 = __loadI64($l5);
$l59 = $t74;
__storeI64($l11 + 632, $l59);
__storeI64($l11 + 1464, $l59);
__storeI64($l11 + 1472, $l58);
__storeI64($l11 + 1480, $l57);
__storeI64($l11 + 1488, $l49);
} while (false);
$t75 = __loadI64($l8 + 24);
__storeI64($l11 + 1392, $t75);
$t76 = __loadI64($l8 + 16);
__storeI64($l11 + 1384, $t76);
$t77 = __loadI64($l8 + 8);
__storeI64($l11 + 1376, $t77);
$t78 = __loadI64($l8);
__storeI64($l11 + 1368, $t78);
__copy($__bloodpdfEngineM, $l3, $l9, 64);
break 4;
} while (false);
$t79 = __loadI64($l8 + 24);
__storeI64($l11 + 1392, $t79);
$t80 = __loadI64($l8 + 16);
__storeI64($l11 + 1384, $t80);
$t81 = __loadI64($l8 + 8);
__storeI64($l11 + 1376, $t81);
$t82 = __loadI64($l8);
__storeI64($l11 + 1368, $t82);
__copy($__bloodpdfEngineM, $l3, $l9, 64);
break 3;
} while (false);
F1512::run(($l11 + 568) & 0xFFFFFFFF, $l5, $l16);
F1509::run(($l11 + 1368) & 0xFFFFFFFF, ($l11 + 568) & 0xFFFFFFFF);
F1362::run($l3, $l7, $l16);
break 2;
} while (false);
F1512::run(($l11 + 536) & 0xFFFFFFFF, $l5, $l16);
F1512::run(($l11 + 504) & 0xFFFFFFFF, ($l11 + 536) & 0xFFFFFFFF, $l15);
F1509::run(($l11 + 1368) & 0xFFFFFFFF, ($l11 + 504) & 0xFFFFFFFF);
F1362::run(($l11 + 440) & 0xFFFFFFFF, $l7, $l16);
F1362::run($l3, ($l11 + 440) & 0xFFFFFFFF, $l15);
} while (false);
$t83 = __loadF64($l11 + 1392);
$l52 = $t83;
$t84 = __loadF64($l11 + 1376);
$l51 = $t84;
$t85 = __loadF64($l11 + 1368);
$l53 = $t85;
$t86 = __loadF64($l11 + 1384);
$l50 = $t86;
__copy($__bloodpdfEngineM, ($l11 + 1304) & 0xFFFFFFFF, $l3, 64);
do {
do {
do {
do {
$t87 = ($l50 <= (0.0));
if ($t87) { break 1; }
$t88 = ($l52 <= (0.0));
if ($t88) { break 1; }
$t89 = $l12;
if ($t89) { break 2; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t90 = $l2;
if ($t90) { break 4; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t91 = $l6;
if ($t91) { break 4; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t92 = __loadF64($l27 + 624);
$t93 = __loadF64($l27 + 616);
$t94 = (((int)(($t92 > $t93))) === 0);
if ($t94) { break 3; }
break 4;
} while (false);
do {
$t95 = __loadI328U($l11 + 1640);
$t96 = ($t95 !== 1);
if ($t96) { break 1; }
F501::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t97 = __loadI328U($l11 + 1704);
$t98 = ($t97 !== 1);
if ($t98) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
do {
$t99 = __loadI328U($l11 + 1864);
$t100 = ($t99 !== 1);
if ($t100) { break 1; }
F136::run(($l11 + 1864) & 0xFFFFFFFF);
} while (false);
$t101 = ($l45 < 1);
if ($t101) { continue 5; }
F64::run(($l11 + 1944) & 0xFFFFFFFF);
continue 5;
} while (false);
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t102 = $l2;
if ($t102) { break 2; }
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t103 = $l6;
if ($t103) { break 2; }
} while (false);
$l54 = $l53;
$l55 = $l51;
$l60 = $l50;
$l61 = $l52;
$t104 = __loadI328U($l1 + 3079);
$t105 = $t104;
if ($t105) { break 1; }
F1512::run(($l11 + 408) & 0xFFFFFFFF, $l5, $l16);
F1509::run(($l11 + 64) & 0xFFFFFFFF, ($l11 + 408) & 0xFFFFFFFF);
$t106 = __loadF64($l11 + 88);
$l62 = $t106;
$t107 = __loadF64($l11 + 80);
$l63 = $t107;
$t108 = __loadF64($l11 + 72);
$l64 = $t108;
$t109 = __loadF64($l11 + 64);
$l61 = $t109;
$l54 = $l53;
do {
$t110 = __loadI328U($l1 + 2756);
$t111 = ($t110 !== 2);
if ($t111) { break 1; }
$l54 = $l53;
$t112 = __loadI328U($l1 + 2755);
$t113 = ($t112 !== 255);
if ($t113) { break 1; }
$t114 = F152::run($l53, $l61);
$l54 = $t114;
} while (false);
$l55 = $l51;
do {
$t115 = __loadI328U($l1 + 2708);
$t116 = ($t115 !== 2);
if ($t116) { break 1; }
$l55 = $l51;
$t117 = __loadI328U($l1 + 2707);
$t118 = ($t117 !== 255);
if ($t118) { break 1; }
$t119 = F152::run($l51, $l64);
$l55 = $t119;
} while (false);
$l60 = $l53 + $l50;
do {
$t120 = __loadI328U($l1 + 2724);
$t121 = ($t120 !== 2);
if ($t121) { break 1; }
$t122 = __loadI328U($l1 + 2723);
$t123 = ($t122 !== 255);
if ($t123) { break 1; }
$t124 = F157::run($l60, $l61 + $l63);
$l60 = $t124;
} while (false);
$l61 = $l51 + $l52;
do {
$t125 = __loadI328U($l1 + 2740);
$t126 = ($t125 !== 2);
if ($t126) { break 1; }
$t127 = __loadI328U($l1 + 2739);
$t128 = ($t127 !== 255);
if ($t128) { break 1; }
$t129 = F157::run($l61, $l64 + $l62);
$l61 = $t129;
} while (false);
$l61 = $l61 - $l55;
$l60 = $l60 - $l54;
} while (false);
F1505::run(($l11 + 1302) & 0xFFFFFFFF, ($l11 + 1532) & 0xFFFFFFFF);
$t130 = __loadI328U($l11 + 1303);
$l46 = $t130;
$t131 = __loadI328U($l11 + 1302);
$l56 = $t131;
do {
do {
$t132 = __loadI64($l43);
$l49 = $t132;
$t133 = (((int)(($l49 === 0))) === 0);
if ($t133) { break 1; }
$l65 = 0;
break 2;
} while (false);
$t134 = __loadI32($l1 + 1832);
$t135 = __loadI328U((($t134 + (((__remu64($l44, $l49)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l65 = $t135;
} while (false);
do {
$t136 = ($l45 < 1);
if ($t136) { break 1; }
F64::run(($l11 + 1944) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
$t137 = ($l48 === 0);
if ($t137) { break 1; }
do {
$t138 = __loadI328U($l11 + 1640);
$t139 = ($t138 !== 1);
if ($t139) { break 1; }
F501::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t140 = __loadI328U($l11 + 1704);
$t141 = ($t140 !== 1);
if ($t141) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
do {
$t142 = __loadI328U($l11 + 1864);
$t143 = ($t142 !== 1);
if ($t143) { break 1; }
F136::run(($l11 + 1864) & 0xFFFFFFFF);
} while (false);
$t144 = $l12;
if ($t144) { continue 5; }
$t145 = __loadI64($l27 + 224);
$t146 = !__ltu64($l44, $t145);
if ($t146) { continue 5; }
$t147 = __loadI64($l27 + 200);
$t148 = __loadI32($l27 + 216);
$t149 = __loadI32((($t148 + (((($l44 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t149;
$t150 = !__ltu64($l2, $t147);
if ($t150) { continue 5; }
$t151 = __loadI32($l27 + 192);
$l6 = ($t151 + (__mul32($l2, 48))) & 0xFFFFFFFF;
$t152 = __loadF64($l6 + 24);
$l50 = $t152;
$t153 = ($l50 <= (0.0));
if ($t153) { continue 5; }
$t154 = __loadF64($l6 + 32);
$l52 = $t154;
$t155 = ($l52 <= (0.0));
if ($t155) { continue 5; }
$t156 = __loadF64($l11 + 1480);
$l64 = $t156;
$t157 = __loadF64($l11 + 1488);
$l63 = $t157;
F1504::run(($l11 + 48) & 0xFFFFFFFF, ($l11 + 1532) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l64, $l63, $l50, $l52);
$t158 = __loadF64($l11 + 56);
$l53 = $t158;
$t159 = __loadF64($l11 + 1464);
$t160 = __loadF64($l11 + 48);
$l51 = $t160;
F1506::run(($l11 + 1272) & 0xFFFFFFFF, $l56, $t159, $l64, $l54, $l51, ($l11 + 1536) & 0xFFFFFFFF);
$t161 = __loadI328U($l11 + 1288);
$l47 = $t161;
$t162 = __loadF64($l11 + 1280);
$l64 = $t162;
$t163 = __loadF64($l11 + 1272);
$l62 = $t163;
$t164 = __loadF64($l11 + 1472);
F1506::run(($l11 + 1248) & 0xFFFFFFFF, $l46, $t164, $l63, $l55, $l53, $l37);
$t165 = (($l51 + $l62) <= ($l54 + (0.01)));
if ($t165) { continue 5; }
$t166 = __loadF64($l11 + 1248);
$l52 = $t166;
$t167 = (($l53 + $l52) <= ($l55 + (0.01)));
if ($t167) { continue 5; }
$l54 = ($l54 + $l60) + (-0.01);
$t168 = ($l62 >= $l54);
if ($t168) { continue 5; }
$l55 = ($l55 + $l61) + (-0.01);
$t169 = ($l52 >= $l55);
if ($t169) { continue 5; }
$t170 = __loadI328U($l11 + 1264);
$l56 = $t170;
$t171 = __loadF64($l11 + 1256);
$l60 = $t171;
do {
$t172 = (($l65 & 255) === 0);
if ($t172) { break 1; }
$t173 = F283::run($l0, 624, 331764427);
$l2 = $t173;
__storeI328($l2 + 16, $l65);
__storeI64($l2 + 8, 4607182418800017408);
__storeI328($l2, 7);
$t174 = __loadI64($l0 + 8);
__storeI64($l0 + 8, __add64($t174, 1));
} while (false);
F920::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3);
$l2 = 0;
$l46 = $l47 & 1;
$l47 = $l56 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t175 = (((int)(($l52 < $l55))) === 0);
if ($t175) { break 3; }
$t176 = ($l2 > 255);
if ($t176) { break 3; }
$l50 = $l62;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t177 = (((int)(($l50 < $l54))) === 0);
if ($t177) { break 2; }
$t178 = ($l2 > 255);
if ($t178) { break 2; }
F1507::run($l0, $l6, ($l11 + 1464) & 0xFFFFFFFF, $l50, $l52, $l51, $l53);
do {
$t179 = ($l46 === 0);
if ($t179) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l50 = $l64 + $l50;
continue 2;
} while (false);
break;
}
$l2 = ($l2 + 1) & 0xFFFFFFFF;
} while (false);
$t180 = ($l47 === 0);
if ($t180) { break 3; }
$l52 = $l60 + $l52;
continue 1;
}
} while (false);
do {
do {
$t181 = $l2;
if ($t181) { break 1; }
F1509::run(($l11 + 1216) & 0xFFFFFFFF, ($l11 + 1464) & 0xFFFFFFFF);
break 2;
} while (false);
$t182 = __loadI64($l11 + 1488);
__storeI64($l11 + 1240, $t182);
$t183 = __loadI64($l11 + 1480);
__storeI64($l11 + 1232, $t183);
$t184 = __loadI64($l11 + 1472);
__storeI64($l11 + 1224, $t184);
$t185 = __loadI64($l11 + 1464);
__storeI64($l11 + 1216, $t185);
} while (false);
$t186 = __loadF64($l11 + 1232);
$l63 = $t186;
do {
do {
$t187 = __loadI328U($l11 + 1632);
$l2 = $t187;
$t188 = ($l2 !== 3);
if ($t188) { break 1; }
F511::run(($l11 + 32) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l63);
$t189 = __loadF64($l11 + 1240);
$l66 = $t189;
F511::run(($l11 + 16) & 0xFFFFFFFF, $l36, $l66);
$t190 = __loadF64($l11 + 40);
$t191 = __loadI64($l11 + 32);
$l64 = (($t191 === 0)) ? $l63 : $t190;
$t192 = __loadF64($l11 + 24);
$t193 = __loadI64($l11 + 16);
$l62 = (($t193 === 0)) ? $l66 : $t192;
break 2;
} while (false);
$l64 = $l63;
$t194 = __loadF64($l11 + 1240);
$l66 = $t194;
$l62 = $l66;
} while (false);
do {
do {
do {
$t195 = ($l64 <= (0.0));
if ($t195) { break 1; }
$t196 = ($l62 <= (0.0));
if ($t196) { break 1; }
F1504::run($l11, ($l11 + 1532) & 0xFFFFFFFF, ($l11 + 1584) & 0xFFFFFFFF, $l63, $l66, $l64, $l62);
$t197 = __loadF64($l11);
$l64 = $t197;
$t198 = F1882::run(($l11 + 1536) & 0xFFFFFFFF, $l63 - $l64);
$l67 = $t198;
$t199 = __loadF64($l11 + 8);
$l62 = $t199;
$t200 = F1882::run($l37, $l66 - $l62);
$t201 = __loadF64($l11 + 1224);
$l68 = $t201;
$l69 = $t200 + $l68;
$t202 = __loadF64($l11 + 1216);
$l70 = $t202;
$l71 = $l67 + $l70;
$t203 = (((int)(((\abs(($l71 - $l53))) < (0.01)))) === 0);
if ($t203) { break 3; }
$t204 = (((int)(((\abs(($l69 - $l51))) < (0.01)))) === 0);
if ($t204) { break 3; }
$t205 = (((int)(((\abs(($l64 - $l50))) < (0.01)))) === 0);
if ($t205) { break 3; }
$t206 = (((int)(((\abs(($l62 - $l52))) < (0.01)))) === 0);
if ($t206) { break 3; }
do {
$t207 = (($l65 & 255) === 0);
if ($t207) { break 1; }
$t208 = F283::run($l0, 624, 331764427);
$l2 = $t208;
__storeI328($l2 + 16, $l65);
__storeI64($l2 + 8, 4607182418800017408);
__storeI328($l2, 7);
$t209 = __loadI64($l0 + 8);
__storeI64($l0 + 8, __add64($t209, 1));
} while (false);
$t210 = __loadI328U($l11 + 1864);
$t211 = ($t210 === 0);
if ($t211) { break 2; }
do {
$t212 = __loadI328U($l11 + 1640);
$t213 = ($t212 !== 1);
if ($t213) { break 1; }
F501::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t214 = __loadI328U($l11 + 1704);
$t215 = ($t214 !== 1);
if ($t215) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l35, 72);
F1514::run(($l11 + 64) & 0xFFFFFFFF);
F136::run(($l11 + 1864) & 0xFFFFFFFF);
F1515::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
break 5;
} while (false);
do {
$t216 = __loadI328U($l11 + 1640);
$t217 = ($t216 !== 1);
if ($t217) { break 1; }
F501::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t218 = __loadI328U($l11 + 1704);
$t219 = ($t218 !== 1);
if ($t219) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t220 = __loadI328U($l11 + 1864);
$t221 = ($t220 !== 1);
if ($t221) { continue 6; }
F136::run(($l11 + 1864) & 0xFFFFFFFF);
continue 6;
} while (false);
$t222 = __loadI328U($l11 + 1640);
$l2 = $t222;
do {
$t223 = __loadI328U($l11 + 1704);
$t224 = ($t223 === 0);
if ($t224) { break 1; }
do {
$t225 = (($l2 & 255) !== 1);
if ($t225) { break 1; }
F501::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l33, 152);
F1514::run($l29);
F137::run(($l11 + 1704) & 0xFFFFFFFF);
F1516::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t226 = (($l2 & 255) === 0);
if ($t226) { break 3; }
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l28, 56);
F1514::run(($l11 + 64) & 0xFFFFFFFF);
F501::run(($l11 + 664) & 0xFFFFFFFF);
F1883::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3, ($l11 + 64) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
$t227 = $l47;
if ($t227) { break 1; }
do {
do {
$t228 = __loadF64($l27 + 584);
$t229 = ($t228 > (0.5));
if ($t229) { break 1; }
$t230 = __loadF64($l27 + 600);
$t231 = (((int)(($t230 > (0.5)))) === 0);
if ($t231) { break 3; }
$t232 = ($l2 !== 3);
if ($t232) { break 2; }
break 3;
} while (false);
$t233 = ($l2 === 3);
if ($t233) { break 2; }
} while (false);
$l72 = 0;
__storeI328($l11 + 1208, 0);
__storeF64($l11 + 1200, $l64);
__storeF64($l11 + 1192, $l71);
__storeI328($l11 + 1184, 0);
__storeF64($l11 + 1176, $l62);
__storeF64($l11 + 1168, $l69);
$l47 = 1;
$l73 = $l62;
$l52 = $l69;
$l74 = 0;
$l53 = $l64;
$l67 = $l71;
break 2;
} while (false);
F1506::run(($l11 + 1192) & 0xFFFFFFFF, $l56, $l70, $l63, $l54, $l64, ($l11 + 1536) & 0xFFFFFFFF);
$t234 = __loadI328U($l11 + 1208);
$l74 = $t234;
$t235 = __loadF64($l11 + 1200);
$l53 = $t235;
$t236 = __loadF64($l11 + 1192);
$l67 = $t236;
F1506::run(($l11 + 1168) & 0xFFFFFFFF, $l46, $l68, $l66, $l55, $l62, $l37);
$l47 = 0;
$t237 = __loadI328U($l11 + 1184);
$l72 = $t237;
$t238 = __loadF64($l11 + 1176);
$l73 = $t238;
$t239 = __loadF64($l11 + 1168);
$l52 = $t239;
} while (false);
do {
do {
do {
do {
$t240 = (($l64 + $l67) <= ($l54 + (0.01)));
if ($t240) { break 1; }
$t241 = (($l62 + $l52) <= ($l55 + (0.01)));
if ($t241) { break 1; }
$l51 = ($l54 + $l60) + (-0.01);
$t242 = ($l67 >= $l51);
if ($t242) { break 1; }
$l54 = ($l55 + $l61) + (-0.01);
$t243 = ($l52 >= $l54);
if ($t243) { break 1; }
do {
$t244 = (($l65 & 255) === 0);
if ($t244) { break 1; }
$t245 = F283::run($l0, 624, 331764427);
$l46 = $t245;
__storeI328($l46 + 16, $l65);
__storeI64($l46 + 8, 4607182418800017408);
__storeI328($l46, 7);
$t246 = __loadI64($l0 + 8);
__storeI64($l0 + 8, __add64($t246, 1));
} while (false);
$t247 = __loadI328U($l11 + 1864);
$l46 = $t247;
$t248 = $l6;
if ($t248) { break 4; }
$t249 = (($l46 & 255) === 0);
if ($t249) { break 4; }
$t250 = F1379::run(($l11 + 1304) & 0xFFFFFFFF);
$t251 = $t250 & 1;
if ($t251) { break 4; }
$t252 = ($l2 === 3);
if ($t252) { break 4; }
do {
$t253 = $l47;
if ($t253) { break 1; }
$t254 = (((int)(((\abs(($l71 - $l70))) < (0.01)))) === 0);
if ($t254) { break 5; }
$t255 = (((int)(((\abs(($l69 - $l68))) < (0.01)))) === 0);
if ($t255) { break 5; }
$t256 = (((int)(((\abs(($l64 - $l63))) < (0.01)))) === 0);
if ($t256) { break 5; }
$t257 = (((int)(((\abs(($l62 - $l66))) < (0.01)))) === 0);
if ($t257) { break 5; }
} while (false);
$t258 = __loadI328U($l11 + 1936);
$t259 = $t258;
if ($t259) { break 4; }
$t260 = __loadI328U($l11 + 1937);
$t261 = $t260 & 1;
if ($t261) { break 4; }
do {
$t262 = __loadI328U($l11 + 1640);
$t263 = ($t262 !== 1);
if ($t263) { break 1; }
F501::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t264 = __loadI328U($l11 + 1704);
$t265 = ($t264 !== 1);
if ($t265) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t266 = __loadI328U($l11 + 1938);
$l2 = $t266;
$l6 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t267 = (($l6 & 255) < 4);
if ($t267) { break 2; }
$t268 = __loadF64($l11 + 1896);
$l50 = $t268 * (0.017453292519943295);
$t269 = F221::run($l50);
$l53 = $t269;
$t270 = F220::run($l50);
$l50 = -$t270;
break 3;
} while (false);
do {
$t271 = __loadI328U($l11 + 1640);
$t272 = ($t271 !== 1);
if ($t272) { break 1; }
F501::run(($l11 + 664) & 0xFFFFFFFF);
} while (false);
do {
$t273 = __loadI328U($l11 + 1704);
$t274 = ($t273 !== 1);
if ($t274) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t275 = __loadI328U($l11 + 1864);
$t276 = ($t275 !== 1);
if ($t276) { continue 7; }
F136::run(($l11 + 1864) & 0xFFFFFFFF);
continue 7;
} while (false);
$l50 = sqrt((($l64 * $l64) + ($l62 * $l62)));
$l46 = (int)(($l50 > (1.0E-9)));
$l53 = ($l46) ? (__fdiv($l62, $l50)) : (0.7071067811865475);
$l53 = (($l2 < 3)) ? $l53 : (-$l53);
$l50 = ($l46) ? (__fdiv($l64, $l50)) : (0.7071067811865475);
do {
$t277 = $l6;
if ($t277 === 0) { break 1; } elseif ($t277 === 1) { break 2; } elseif ($t277 === 2) { break 2; } elseif ($t277 === 3) { break 1; } else { break 2; }
} while (false);
$l50 = -$l50;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 1096) & 0xFFFFFFFF, $l35, 72);
F1514::run(($l11 + 1096) & 0xFFFFFFFF);
F136::run(($l11 + 1864) & 0xFFFFFFFF);
__storeI328($l11 + 1161, 1);
$l52 = ($l62 * (0.5)) + $l52;
$l51 = (($l62 * (\abs($l50))) + ($l64 * (\abs($l53)))) * (0.5);
$l50 = $l50 * $l51;
__storeF64($l11 + 1152, $l52 + $l50);
$l54 = ($l64 * (0.5)) + $l67;
$l53 = $l53 * $l51;
__storeF64($l11 + 1144, $l54 + $l53);
__storeF64($l11 + 1136, $l52 - $l50);
__storeF64($l11 + 1128, $l54 - $l53);
F1509::run(($l11 + 1064) & 0xFFFFFFFF, $l5);
$t278 = __loadF64($l11 + 1080);
$t279 = __loadF64($l11 + 1088);
F1510::run(($l11 + 1000) & 0xFFFFFFFF, $l14, $t278, $t279);
F1515::run($l0, ($l11 + 1064) & 0xFFFFFFFF, ($l11 + 1000) & 0xFFFFFFFF, ($l11 + 1096) & 0xFFFFFFFF);
continue 5;
} while (false);
F920::run($l0, ($l11 + 1368) & 0xFFFFFFFF, $l3);
$l2 = 0;
$t280 = __loadI328U($l11 + 1640);
$l56 = $t280;
$t281 = __loadI328U($l11 + 1704);
$l47 = $t281;
$l6 = $l74 & 1;
$l72 = $l72 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t282 = (((int)(($l52 < $l54))) === 0);
if ($t282) { break 1; }
$l50 = $l67;
$t283 = ($l2 <= 255);
if ($t283) { break 2; }
do {
$t284 = (($l56 & 255) !== 1);
if ($t284) { break 1; }
F501::run(($l11 + 1640) & 0xFFFFFFFF);
} while (false);
do {
$t285 = (($l47 & 255) !== 1);
if ($t285) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t286 = $l46 & 255;
if ($t286) { break 3; }
break 6;
} while (false);
do {
$t287 = (($l56 & 255) !== 1);
if ($t287) { break 1; }
F501::run(($l11 + 1640) & 0xFFFFFFFF);
} while (false);
do {
$t288 = (($l47 & 255) !== 1);
if ($t288) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t289 = $l46 & 255;
if ($t289) { break 2; }
break 5;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t290 = (((int)(($l50 < $l51))) === 0);
if ($t290) { break 2; }
$t291 = ($l2 > 255);
if ($t291) { break 2; }
__storeF64($l11 + 992, $l62);
__storeF64($l11 + 984, $l64);
__storeF64($l11 + 976, $l52);
__storeF64($l11 + 968, $l50);
do {
do {
$t292 = (($l46 & 255) === 0);
if ($t292) { break 1; }
__storeI64($l34, 0);
__storeI64($l34 + 8, 0);
__storeI64($l11 + 368, 0);
__storeI64($l11 + 360, 0);
__storeI64($l11 + 352, 0);
__storeI64($l11 + 344, 0);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l35, 72);
F1514::run(($l11 + 64) & 0xFFFFFFFF);
__storeI64($l11 + 384, -4647714812233515008);
__storeI64($l11 + 376, -4647714812233515008);
F1515::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 344) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t293 = (($l47 & 255) === 0);
if ($t293) { break 1; }
__storeI64($l32, 0);
__storeI64($l32 + 8, 0);
__storeI64($l11 + 304, 0);
__storeI64($l11 + 296, 0);
__storeI64($l11 + 288, 0);
__storeI64($l11 + 280, 0);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l33, 152);
F1514::run($l29);
__storeI64($l11 + 320, -4647714812233515008);
__storeI64($l11 + 312, -4647714812233515008);
F1516::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 280) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
break 2;
} while (false);
$t294 = (($l56 & 255) === 0);
if ($t294) { break 1; }
__storeI64($l30, 0);
__storeI64($l30 + 8, 0);
__storeI64($l11 + 240, 0);
__storeI64($l11 + 232, 0);
__storeI64($l11 + 224, 0);
__storeI64($l11 + 216, 0);
__copy($__bloodpdfEngineM, ($l11 + 64) & 0xFFFFFFFF, $l31, 56);
F1514::run(($l11 + 64) & 0xFFFFFFFF);
__storeI64($l11 + 256, -4647714812233515008);
__storeI64($l11 + 248, -4647714812233515008);
F1883::run($l0, ($l11 + 968) & 0xFFFFFFFF, ($l11 + 216) & 0xFFFFFFFF, ($l11 + 64) & 0xFFFFFFFF);
} while (false);
do {
$t295 = ($l6 === 0);
if ($t295) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l50 = $l53 + $l50;
continue 2;
} while (false);
break;
}
$l2 = ($l2 + 1) & 0xFFFFFFFF;
} while (false);
$t296 = $l72;
if ($t296) { break 2; }
do {
$t297 = (($l56 & 255) !== 1);
if ($t297) { break 1; }
F501::run(($l11 + 1640) & 0xFFFFFFFF);
} while (false);
do {
$t298 = (($l47 & 255) !== 1);
if ($t298) { break 1; }
F137::run(($l11 + 1704) & 0xFFFFFFFF);
} while (false);
$t299 = (($l46 & 255) === 0);
if ($t299) { break 4; }
} while (false);
F136::run(($l11 + 1864) & 0xFFFFFFFF);
break 3;
} while (false);
$l52 = $l73 + $l52;
continue 1;
}
} while (false);
F1369::run($l0);
} while (false);
$t300 = (($l65 & 255) === 0);
if ($t300) { continue 2; }
$t301 = F283::run($l0, 624, 331764427);
__storeI328($t301, 8);
$t302 = __loadI64($l0 + 8);
__storeI64($l0 + 8, __add64($t302, 1));
continue 2;
} while (false);
break;
}
F48::run(165882213, 103);
throw new \RuntimeException('wasm trap: unreachable');
}
}
