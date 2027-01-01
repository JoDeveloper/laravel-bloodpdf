<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1439 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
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
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0.0;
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
$l113 = 0;
$l114 = 0.0;
$l115 = 0;
$l116 = 0;
$l117 = 0;
$l118 = 0;
$l119 = 0;
$l120 = 0.0;
$l121 = 0;
$l122 = 0;
$l123 = 0;
$l124 = 0;
$l125 = 0.0;
$l126 = 0.0;
$l127 = 0;
$l128 = 0;
$l129 = 0;
$l130 = 0;
$l131 = 0;
$l132 = 0.0;
$l133 = 0.0;
$l134 = 0.0;
$l135 = 0.0;
$l136 = 0.0;
$l137 = 0.0;
$l138 = 0.0;
$l139 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 22560) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
$l12 = 0;
__fill($__bloodpdfEngineM, ($l11 + 22384) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l11 + 22280) & 0xFFFFFFFF, 0, 56);
__fill($__bloodpdfEngineM, ($l11 + 12496) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l11 + 12256) & 0xFFFFFFFF, 0, 240);
__storeI64($l11 + 11848, 0);
__storeI64($l11 + 11840, 0);
__storeI64($l11 + 11832, 0);
__storeI64($l11 + 11824, 0);
do {
$t0 = __loadI64($l1 + 1424);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1416);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t3;
} while (false);
do {
$t4 = __loadI64($l1 + 264);
$l13 = $l12;
$t5 = !__ltu64($l13, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l14 = ($t6 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
F142::run(($l11 + 22528) & 0xFFFFFFFF, $l14, $l4);
F143::run(($l11 + 22496) & 0xFFFFFFFF, $l14);
F510::run(($l11 + 22464) & 0xFFFFFFFF, $l14, $l4);
$t7 = __loadF64($l11 + 22512);
$l15 = $t7;
$t8 = __loadF64($l11 + 22496);
$l16 = $t8;
$t9 = __loadF64($l11 + 22544);
$l17 = $t9;
$t10 = __loadF64($l11 + 22528);
$l18 = $t10;
$l19 = ($l1 + 1472) & 0xFFFFFFFF;
F883::run(($l11 + 784) & 0xFFFFFFFF, $l19, $l3, $l6);
$t11 = __loadI64($l11 + 800);
__storeI64($l11 + 22456, $t11);
$t12 = __loadI64($l11 + 792);
__storeI64($l11 + 22448, $t12);
$t13 = __loadI64($l11 + 784);
__storeI64($l11 + 22440, $t13);
F1440::run(($l11 + 768) & 0xFFFFFFFF, $l1, $l2, $l3, $l14, ($l11 + 22528) & 0xFFFFFFFF, ($l11 + 22496) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l11 + 22464) & 0xFFFFFFFF);
$l20 = $l15 + ($l16 + ($l18 + $l17));
$l21 = 1;
$t14 = __loadF64($l11 + 776);
$l22 = $t14;
$t15 = __loadF64($l11 + 768);
$l8 = $t15;
do {
do {
do {
$t16 = (($l9 & 255) !== 1);
if ($t16) { break 1; }
$l23 = 0;
$t17 = F152::run(0.0, $l10 - $l20);
$l10 = $t17;
break 2;
} while (false);
F511::run(($l11 + 752) & 0xFFFFFFFF, ($l14 + 1472) & 0xFFFFFFFF, $l5);
do {
$t18 = __loadI64($l11 + 752);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$l21 = 1;
$l23 = 0;
$t20 = __loadI328U((($l14 + 3037) & 0xFFFFFFFF));
$t21 = __loadI64($l11 + 760);
$t22 = F1141::run($t20, \unpack('e', \pack('q', $t21))[1], $l18, $l17, $l16, $l15);
$t23 = F1066::run($l14, $t22, $l5, $l18, $l17, $l16, $l15);
$l10 = $t23;
break 2;
} while (false);
$t24 = __loadF64($l11 + 22536);
$t25 = __loadF64($l11 + 22552);
$t26 = __loadF64($l11 + 22504);
$t27 = __loadF64($l11 + 22520);
F1441::run(($l11 + 736) & 0xFFFFFFFF, $l14, $l8, $t24, $t25, $t26, $t27);
do {
$t28 = __loadI64($l11 + 736);
$t29 = ($t28 === 1);
if ($t29) { break 1; }
$l24 = 0.0;
$l21 = 0;
$l23 = 1;
$l10 = -1.0;
break 3;
} while (false);
$l21 = 1;
$l23 = 0;
$t30 = __loadI328U((($l14 + 3037) & 0xFFFFFFFF));
$t31 = __loadI64($l11 + 744);
$t32 = F1141::run($t30, \unpack('e', \pack('q', $t31))[1], $l18, $l17, $l16, $l15);
$t33 = F1066::run($l14, $t32, $l5, $l18, $l17, $l16, $l15);
$l10 = $t33;
} while (false);
$l24 = $l10;
} while (false);
$l25 = 0;
do {
$t34 = (((int)(($l5 < (0.0)))) === 0);
if ($t34) { break 1; }
$t35 = __loadI32($l1 + 3636);
$t36 = ($t35 !== $l3);
if ($t36) { break 1; }
$t37 = ($l23 === 0);
if ($t37) { break 1; }
$t38 = __loadI328U((($l14 + 1488) & 0xFFFFFFFF));
$t39 = $t38;
if ($t39) { break 1; }
$t40 = __loadI328U($l14 + 336);
$l25 = (int)(($t40 === 0));
} while (false);
$t41 = __loadF64($l14 + 2880);
$t42 = __loadF64($l14 + 2896);
$t43 = F621::run($t41 + ($l8 * (__fdiv($t42, (100.0)))));
$l26 = $t43;
do {
do {
$t44 = ($l21 === 0);
if ($t44) { break 1; }
$t45 = __loadF64($l14 + 2872);
$t46 = __loadF64($l14 + 2888);
$l4 = $t45 + ((__fdiv($t46, (100.0))) * $l24);
break 2;
} while (false);
$t47 = __loadF64($l14 + 2872);
$l4 = $t47;
} while (false);
$t48 = F621::run($l4);
$l27 = $t48;
$t49 = __loadI328U($l14 + 3104);
$l28 = $t49;
$t50 = __loadI328U($l14 + 3093);
$l29 = $t50;
$t51 = __loadI328U($l14 + 3090);
$l30 = $t51;
$t52 = __loadI328U($l14 + 3073);
$l31 = $t52;
$t53 = __loadI328U($l14 + 3091);
$l32 = $t53;
$t54 = __loadI328U($l14 + 3072);
$l33 = $t54;
$t55 = F155::run($l14);
$l34 = $t55;
$t56 = __loadI32($l14 + 2048);
$t57 = __loadI64($l14 + 2056);
$l35 = $t57;
F1442::run(($l11 + 22384) & 0xFFFFFFFF, (($l35 === 0)) ? 1298368 : $t56, $l35, 1, $l8, $l26);
$t58 = __loadI64($l11 + 22400);
__storeI64($l11 + 22376, $t58);
$t59 = __loadI64($l11 + 22392);
__storeI64($l11 + 22368, $t59);
$t60 = __loadI64($l11 + 22384);
__storeI64($l11 + 22360, $t60);
__storeI64($l11 + 22384, 0);
__storeI64($l11 + 22392, 0);
__storeI64($l11 + 22400, 0);
$t61 = __loadI64($l11 + 22408);
$l35 = $t61;
__storeI64($l11 + 22408, 0);
__storeI64($l11 + 22336, $l35);
$t62 = __loadI64($l11 + 22416);
$l35 = $t62;
__storeI64($l11 + 22416, 0);
__storeI64($l11 + 22344, $l35);
$t63 = __loadI64($l11 + 22424);
$l35 = $t63;
__storeI64($l11 + 22424, 0);
__storeI64($l11 + 22352, $l35);
$t64 = __loadI328U($l11 + 22432);
$l36 = $t64;
$t65 = __loadI32($l14 + 2072);
$t66 = __loadI64($l14 + 2080);
$l35 = $t66;
F1442::run(($l11 + 22280) & 0xFFFFFFFF, (($l35 === 0)) ? 1298368 : $t65, $l35, $l21, $l24, $l27);
$t67 = __loadI32($l11 + 22280);
$l37 = $t67;
__storeI64($l11 + 22280, 0);
$t68 = __loadI64($l11 + 22288);
$l38 = $t68;
__storeI64($l11 + 22288, 0);
$t69 = __loadI64($l11 + 22296);
$l39 = $t69;
__storeI64($l11 + 22296, 0);
$t70 = __loadI32($l11 + 22304);
$l40 = $t70;
__storeI64($l11 + 22304, 0);
$t71 = __loadI64($l11 + 22312);
$l41 = $t71;
__storeI64($l11 + 22312, 0);
$t72 = __loadI64($l11 + 22320);
$l42 = $t72;
__storeI64($l11 + 22320, 0);
$t73 = __loadI64($l14 + 2096);
__storeI64($l11 + 22256, $t73);
$t74 = __loadI64($l14 + 2104);
__storeI64($l11 + 22264, $t74);
$t75 = __loadI64($l14 + 2112);
__storeI64($l11 + 22272, $t75);
$t76 = __loadI328U($l11 + 22328);
$l43 = $t76;
F1443::run(($l11 + 22256) & 0xFFFFFFFF);
$t77 = __loadI64($l14 + 2136);
__storeI64($l11 + 22248, $t77);
$t78 = __loadI64($l14 + 2128);
__storeI64($l11 + 22240, $t78);
$t79 = __loadI64($l14 + 2120);
__storeI64($l11 + 22232, $t79);
F1443::run(($l11 + 22232) & 0xFFFFFFFF);
$t80 = __loadI64($l14 + 2256);
__storeI64($l11 + 22224, $t80);
$t81 = __loadI64($l14 + 2248);
__storeI64($l11 + 22216, $t81);
$t82 = __loadI64($l14 + 2240);
__storeI64($l11 + 22208, $t82);
F1444::run(($l11 + 22208) & 0xFFFFFFFF);
$t83 = __loadI64($l14 + 2232);
__storeI64($l11 + 22200, $t83);
$t84 = __loadI64($l14 + 2224);
__storeI64($l11 + 22192, $t84);
$t85 = __loadI64($l14 + 2216);
__storeI64($l11 + 22184, $t85);
F1444::run(($l11 + 22184) & 0xFFFFFFFF);
$t86 = __loadI32($l11 + 22208);
$l44 = $t86;
$t87 = __loadI64($l11 + 22216);
$l45 = $t87;
$l46 = (($l45 === 0)) ? 1298368 : $l44;
$t88 = F1445::run($l14, $l46, $l45, ($l11 + 22360) & 0xFFFFFFFF, ($l11 + 22336) & 0xFFFFFFFF);
$l47 = $t88;
$t89 = __loadI32($l14 + 2168);
$t90 = __loadI64($l14 + 2176);
$l35 = $t90;
$t91 = __loadI64($l11 + 22368);
$l48 = (__ltu64($l38, $l35)) ? $l35 : $l38;
F1446::run(($l11 + 22160) & 0xFFFFFFFF, (($l35 === 0)) ? 1298368 : $t89, $l35, $l47, $t91, $l48, ($l11 + 22256) & 0xFFFFFFFF, ($l11 + 22232) & 0xFFFFFFFF);
__storeI64($l11 + 22152, 0);
__storeI64($l11 + 22144, 0);
__storeI64($l11 + 22136, 0);
__storeI64($l11 + 22112, 0);
__storeI64($l11 + 22120, 0);
__storeI64($l11 + 22128, 0);
__storeI64($l11 + 22088, 0);
__storeI64($l11 + 22096, 0);
__storeI64($l11 + 22104, 0);
do {
$t92 = __loadI64($l1 + 264);
$t93 = !__ltu64($l13, $t92);
if ($t93) { break 1; }
$l49 = ($l11 + 984) & 0xFFFFFFFF;
$l6 = ((($l11 + 920) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l50 = ($l1 + 3200) & 0xFFFFFFFF;
$l51 = ($l1 + 3176) & 0xFFFFFFFF;
$t94 = __loadI64($l1 + 3208);
$l52 = $t94;
$t95 = __loadI64($l1 + 3184);
$l53 = $t95;
$t96 = __loadI32($l1 + 256);
__copy($__bloodpdfEngineM, ($l11 + 18960) & 0xFFFFFFFF, ($t96 + (__mul32($l12, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 18960) & 0xFFFFFFFF);
$t97 = F1447::run($l1, $l3, ($l11 + 18960) & 0xFFFFFFFF, $l8, $l21, $l24);
$l54 = $t97;
$t98 = F1313::run($l1, ($l11 + 18960) & 0xFFFFFFFF, $l3);
$l55 = $t98;
F805::run(($l11 + 18960) & 0xFFFFFFFF);
__storeI64($l11 + 18940, 0);
__storeI32($l11 + 18936, 1097374);
__storeI64($l11 + 18948, 0);
__storeI32($l11 + 18956, 0);
__storeI64($l11 + 18916, 0);
__storeI32($l11 + 18912, 1097374);
__storeI64($l11 + 18924, 0);
__storeI32($l11 + 18932, 0);
F822::run(($l11 + 720) & 0xFFFFFFFF, $l1, $l3);
do {
do {
$t99 = __loadI64($l11 + 720);
$l35 = $t99;
$t100 = (($l35 & 255) !== 1);
if ($t100) { break 1; }
$l35 = __shru64($l35, 32);
$t101 = __loadI64($l1 + 264);
$t102 = !__ltu64($l35, $t101);
if ($t102) { break 2; }
$t103 = __loadI32($l1 + 256);
$l14 = ($l35 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 15784) & 0xFFFFFFFF, ($t103 + (__mul32($l14, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 15784) & 0xFFFFFFFF);
do {
$t104 = __loadI328U($l11 + 18870);
$t105 = $t104;
if ($t105) { break 1; }
F805::run(($l11 + 15784) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t106 = __loadI328U($l11 + 18819);
$t107 = ($t106 === 20);
if ($t107) { break 1; }
$t108 = __loadI32($l11 + 17928);
$t109 = __loadI64($l11 + 17936);
$l35 = $t109;
F1148::run(($l11 + 696) & 0xFFFFFFFF, $l1, ($l11 + 15784) & 0xFFFFFFFF, (($l35 === 0)) ? 1298368 : $t108, $l35, $l3);
$t110 = __loadI64($l11 + 712);
__storeI64($l11 + 15776, $t110);
$t111 = __loadI64($l11 + 704);
__storeI64($l11 + 15768, $t111);
$t112 = __loadI64($l11 + 696);
__storeI64($l11 + 15760, $t112);
do {
do {
do {
$t113 = __loadI328U($l11 + 18820);
$t114 = ($t113 + 4294967294) & 0xFFFFFFFF;
if ($t114 === 0) { break 3; } elseif ($t114 === 1) { break 1; } else { break 2; }
} while (false);
F805::run(($l11 + 15784) & 0xFFFFFFFF);
$t115 = __loadI64($l11 + 22456);
__storeI64($l6 + 16, $t115);
$t116 = __loadI64($l11 + 22440);
__storeI64($l6, $t116);
$t117 = __loadI64($l11 + 22448);
__storeI64($l6 + 8, $t117);
__storeI328($l11 + 920, 0);
do {
do {
$t118 = __loadI64($l11 + 976);
$l35 = $t118;
$t119 = ($l35 > 0);
if ($t119) { break 1; }
$t120 = ($l35 !== -5764607523034234880);
if ($t120) { break 2; }
} while (false);
F73::run($l6);
} while (false);
$t121 = __loadI64($l11 + 15776);
__storeI64($l49 + 16, $t121);
$t122 = __loadI64($l11 + 15768);
__storeI64($l49 + 8, $t122);
$t123 = __loadI64($l11 + 15760);
__storeI64($l49, $t123);
__storeI32($l11 + 1040, $l3);
__storeI3216($l11 + 1052, 1);
__storeI32($l11 + 1044, $l14);
__storeI32($l11 + 1048, 0);
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1032, 0);
F488::run($l50, ($l11 + 920) & 0xFFFFFFFF);
break 4;
} while (false);
$t124 = __loadI328U($l11 + 18839);
F1448::run(($l11 + 672) & 0xFFFFFFFF, ($l11 + 15760) & 0xFFFFFFFF, $t124);
$t125 = __loadI64($l11 + 688);
$l35 = $t125;
$t126 = __loadI64($l11 + 680);
$l56 = $t126;
$t127 = __loadI32($l11 + 676);
$l9 = $t127;
$t128 = __loadI32($l11 + 672);
$l7 = $t128;
do {
$t129 = __loadI64($l11 + 15776);
$t130 = ($t129 < 1);
if ($t130) { break 1; }
F64::run(($l11 + 15760) & 0xFFFFFFFF);
} while (false);
do {
$t131 = __loadI64($l11 + 18952);
$t132 = ($t131 < 1);
if ($t132) { break 1; }
F64::run(($l11 + 18936) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 18952, $l35);
__storeI64($l11 + 18944, $l56);
__storeI32($l11 + 18940, $l9);
__storeI32($l11 + 18936, $l7);
$t133 = __loadI32($l11 + 18776);
$l9 = $t133;
F805::run(($l11 + 15784) & 0xFFFFFFFF);
__storeI328($l11 + 4262, 1);
__storeI3216($l11 + 4260, 256);
__storeI32($l11 + 4256, $l9);
__storeI32($l11 + 4252, $l14);
__storeI32($l11 + 4248, $l3);
F1449::run(($l11 + 22136) & 0xFFFFFFFF, ($l11 + 4248) & 0xFFFFFFFF);
break 3;
} while (false);
F805::run(($l11 + 15784) & 0xFFFFFFFF);
$t134 = __loadI64($l11 + 22456);
__storeI64($l6 + 16, $t134);
$t135 = __loadI64($l11 + 22440);
__storeI64($l6, $t135);
$t136 = __loadI64($l11 + 22448);
__storeI64($l6 + 8, $t136);
__storeI328($l11 + 920, 0);
do {
do {
$t137 = __loadI64($l11 + 976);
$l35 = $t137;
$t138 = ($l35 > 0);
if ($t138) { break 1; }
$t139 = ($l35 !== -5764607523034234880);
if ($t139) { break 2; }
} while (false);
F73::run($l6);
} while (false);
$t140 = __loadI64($l11 + 15776);
__storeI64($l49 + 16, $t140);
$t141 = __loadI64($l11 + 15768);
__storeI64($l49 + 8, $t141);
$t142 = __loadI64($l11 + 15760);
__storeI64($l49, $t142);
__storeI32($l11 + 1040, $l3);
__storeI3216($l11 + 1052, 1);
__storeI32($l11 + 1044, $l14);
__storeI32($l11 + 1048, 0);
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1032, 0);
F488::run($l51, ($l11 + 920) & 0xFFFFFFFF);
break 2;
} while (false);
F805::run(($l11 + 15784) & 0xFFFFFFFF);
} while (false);
F1450::run(($l11 + 15736) & 0xFFFFFFFF, $l1, $l3);
$l57 = ($l11 + 988) & 0xFFFFFFFF;
$t143 = __loadI64($l11 + 15744);
$l35 = $t143;
$t144 = __loadI32($l11 + 15736);
$l58 = $t144;
$l14 = $l58;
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
$t145 = ($l35 === 0);
if ($t145) { break 1; }
$t146 = __loadI64($l1 + 1624);
$t147 = __loadI32($l14);
$l9 = $t147;
$l56 = $l9;
$t148 = __ltu64($l56, $t146);
if ($t148) { break 2; }
F48::run(865874381, 367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t149 = __loadI64($l11 + 15752);
$t150 = ($t149 === 0);
if ($t150) { break 1; }
F85::run($l58);
} while (false);
F823::run(($l11 + 608) & 0xFFFFFFFF, $l1, $l3);
$t151 = __loadI64($l11 + 608);
$l35 = $t151;
$t152 = (($l35 & 255) !== 1);
if ($t152) { break 3; }
F1152::run($l1, $l3);
$l35 = __shru64($l35, 32);
$t153 = __loadI64($l1 + 264);
$t154 = __ltu64($l35, $t153);
if ($t154) { break 2; }
F48::run(865874381, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t155 = __loadI32($l1 + 1616);
$t156 = __loadI328U((((($t155 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$l7 = $t156;
$t157 = ($l7 + 4294967294) & 0xFFFFFFFF;
if ($t157 === 0) { break 1; } elseif ($t157 === 1) { break 12; } else { break 2; }
} while (false);
F474::run(($l11 + 648) & 0xFFFFFFFF, $l19, $l9);
$t158 = __loadI64($l11 + 664);
$l56 = $t158;
__storeI64($l11 + 4240, $l56);
$t159 = __loadI64($l11 + 656);
__storeI64($l11 + 4232, $t159);
$t160 = __loadI64($l11 + 648);
__storeI64($l11 + 4224, $t160);
$t161 = F1451::run(($l11 + 4224) & 0xFFFFFFFF);
$l7 = $t161;
do {
$t162 = ($l56 < 1);
if ($t162) { break 1; }
F64::run(($l11 + 4224) & 0xFFFFFFFF);
} while (false);
$t163 = $l7 & 1;
if ($t163) { break 11; }
$t164 = F1452::run($l1, $l12);
$l7 = $t164;
__storeI328($l11 + 4222, 1);
__storeI3216($l11 + 4220, 1);
__storeI32($l11 + 4216, 0);
__storeI32($l11 + 4212, $l7);
__storeI32($l11 + 4208, $l9);
F1449::run(($l11 + 22136) & 0xFFFFFFFF, ($l11 + 4208) & 0xFFFFFFFF);
break 11;
} while (false);
F814::run(($l11 + 624) & 0xFFFFFFFF, $l19, $l9);
$t165 = __loadI64($l11 + 640);
$l59 = $t165;
__storeI64($l11 + 15728, $l59);
$t166 = __loadI64($l11 + 632);
__storeI64($l11 + 15720, $t166);
$t167 = __loadI64($l11 + 624);
__storeI64($l11 + 15712, $t167);
do {
$t168 = ($l7 === 1);
if ($t168) { break 1; }
$t169 = ($l59 < 1);
if ($t169) { break 11; }
F64::run(($l11 + 15712) & 0xFFFFFFFF);
break 11;
} while (false);
$t170 = F1312::run(($l11 + 15712) & 0xFFFFFFFF);
$l7 = $t170;
do {
$t171 = ($l59 < 1);
if ($t171) { break 1; }
F64::run(($l11 + 15712) & 0xFFFFFFFF);
} while (false);
$t172 = $l7 & 1;
if ($t172) { break 10; }
$l7 = 0;
do {
$t173 = __loadI64($l1 + 1424);
$t174 = !__ltu64($l56, $t173);
if ($t174) { break 1; }
$t175 = __loadI32($l1 + 1416);
$t176 = __loadI32((($t175 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t176;
} while (false);
$t177 = __loadI64($l1 + 264);
$t178 = !__ltu64($l7, $t177);
if ($t178) { break 3; }
$t179 = __loadI32($l1 + 256);
$l60 = ($t179 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t180 = __loadI328U($l60 + 3035);
$t181 = ($t180 === 20);
if ($t181) { break 10; }
do {
do {
do {
$t182 = __loadI328U($l60 + 3036);
$t183 = ($t182 + 4294967294) & 0xFFFFFFFF;
if ($t183 === 0) { break 2; } elseif ($t183 === 1) { break 1; } else { break 3; }
} while (false);
$t184 = __loadI64($l1 + 3208);
$l56 = $t184;
$t185 = __loadI64($l11 + 22456);
__storeI64($l6 + 16, $t185);
$t186 = __loadI64($l11 + 22440);
__storeI64($l6, $t186);
$t187 = __loadI64($l11 + 22448);
__storeI64($l6 + 8, $t187);
__storeI328($l11 + 920, 0);
do {
do {
$t188 = __loadI64($l11 + 976);
$l59 = $t188;
$t189 = ($l59 > 0);
if ($t189) { break 1; }
$t190 = ($l59 !== -5764607523034234880);
if ($t190) { break 2; }
} while (false);
F73::run($l6);
} while (false);
__storeI32($l11 + 1040, $l9);
__storeI3216($l11 + 1052, 0);
__storeI32($l11 + 984, 1097374);
__storeI64($l11 + 1044, 0);
__fill($__bloodpdfEngineM, $l57, 0, 52);
F488::run($l50, ($l11 + 920) & 0xFFFFFFFF);
$t191 = F74::run(($l11 + 22088) & 0xFFFFFFFF, 16, 1731748763);
$l7 = $t191;
__storeI32($l7 + 8, $l9);
__storeI64($l7, $l56);
break 12;
} while (false);
$t192 = __loadI64($l1 + 3184);
$l56 = $t192;
$t193 = __loadI64($l11 + 22456);
__storeI64($l6 + 16, $t193);
$t194 = __loadI64($l11 + 22440);
__storeI64($l6, $t194);
$t195 = __loadI64($l11 + 22448);
__storeI64($l6 + 8, $t195);
__storeI328($l11 + 920, 0);
do {
do {
$t196 = __loadI64($l11 + 976);
$l59 = $t196;
$t197 = ($l59 > 0);
if ($t197) { break 1; }
$t198 = ($l59 !== -5764607523034234880);
if ($t198) { break 2; }
} while (false);
F73::run($l6);
} while (false);
__storeI32($l11 + 1040, $l9);
__storeI3216($l11 + 1052, 0);
__storeI32($l11 + 984, 1097374);
__storeI64($l11 + 1044, 0);
__fill($__bloodpdfEngineM, $l57, 0, 52);
F488::run($l51, ($l11 + 920) & 0xFFFFFFFF);
$t199 = F74::run(($l11 + 22112) & 0xFFFFFFFF, 16, 1731748763);
$l7 = $t199;
__storeI32($l7 + 8, $l9);
__storeI64($l7, $l56);
break 11;
} while (false);
__storeI328($l11 + 4206, 1);
__storeI3216($l11 + 4204, 0);
__storeI32($l11 + 4196, $l7);
__storeI32($l11 + 4192, $l9);
$t200 = __loadI32($l60 + 2992);
__storeI32($l11 + 4200, $t200);
F1449::run(($l11 + 22136) & 0xFFFFFFFF, ($l11 + 4192) & 0xFFFFFFFF);
break 10;
} while (false);
$t201 = __loadI32($l1 + 256);
$l14 = ($l35 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 12584) & 0xFFFFFFFF, ($t201 + (__mul32($l14, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 12584) & 0xFFFFFFFF);
do {
$t202 = __loadI328U($l11 + 15670);
$t203 = $t202;
if ($t203) { break 1; }
F805::run(($l11 + 12584) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t204 = __loadI328U($l11 + 15619);
$t205 = ($t204 === 20);
if ($t205) { break 1; }
$t206 = __loadI32($l11 + 14728);
$t207 = __loadI64($l11 + 14736);
$l35 = $t207;
F1148::run(($l11 + 584) & 0xFFFFFFFF, $l1, ($l11 + 12584) & 0xFFFFFFFF, (($l35 === 0)) ? 1298368 : $t206, $l35, $l3);
$t208 = __loadI64($l11 + 600);
__storeI64($l11 + 12576, $t208);
$t209 = __loadI64($l11 + 592);
__storeI64($l11 + 12568, $t209);
$t210 = __loadI64($l11 + 584);
__storeI64($l11 + 12560, $t210);
do {
do {
do {
$t211 = __loadI328U($l11 + 15620);
$t212 = ($t211 + 4294967294) & 0xFFFFFFFF;
if ($t212 === 0) { break 3; } elseif ($t212 === 1) { break 1; } else { break 2; }
} while (false);
F805::run(($l11 + 12584) & 0xFFFFFFFF);
$t213 = __loadI64($l11 + 22456);
__storeI64($l6 + 16, $t213);
$t214 = __loadI64($l11 + 22440);
__storeI64($l6, $t214);
$t215 = __loadI64($l11 + 22448);
__storeI64($l6 + 8, $t215);
__storeI328($l11 + 920, 0);
do {
do {
$t216 = __loadI64($l11 + 976);
$l35 = $t216;
$t217 = ($l35 > 0);
if ($t217) { break 1; }
$t218 = ($l35 !== -5764607523034234880);
if ($t218) { break 2; }
} while (false);
F73::run($l6);
} while (false);
$t219 = __loadI64($l11 + 12576);
__storeI64($l49 + 16, $t219);
$t220 = __loadI64($l11 + 12568);
__storeI64($l49 + 8, $t220);
$t221 = __loadI64($l11 + 12560);
__storeI64($l49, $t221);
__storeI32($l11 + 1040, $l3);
__storeI3216($l11 + 1052, 1);
__storeI32($l11 + 1044, $l14);
__storeI32($l11 + 1048, 0);
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1032, 0);
F488::run($l50, ($l11 + 920) & 0xFFFFFFFF);
break 4;
} while (false);
$t222 = __loadI328U($l11 + 15639);
F1448::run(($l11 + 560) & 0xFFFFFFFF, ($l11 + 12560) & 0xFFFFFFFF, $t222);
$t223 = __loadI64($l11 + 576);
$l35 = $t223;
$t224 = __loadI64($l11 + 568);
$l56 = $t224;
$t225 = __loadI32($l11 + 564);
$l9 = $t225;
$t226 = __loadI32($l11 + 560);
$l7 = $t226;
do {
$t227 = __loadI64($l11 + 12576);
$t228 = ($t227 < 1);
if ($t228) { break 1; }
F64::run(($l11 + 12560) & 0xFFFFFFFF);
} while (false);
do {
$t229 = __loadI64($l11 + 18928);
$t230 = ($t229 < 1);
if ($t230) { break 1; }
F64::run(($l11 + 18912) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 18928, $l35);
__storeI64($l11 + 18920, $l56);
__storeI32($l11 + 18916, $l9);
__storeI32($l11 + 18912, $l7);
$t231 = __loadI32($l11 + 15576);
$l9 = $t231;
F805::run(($l11 + 12584) & 0xFFFFFFFF);
__storeI328($l11 + 4190, 0);
__storeI3216($l11 + 4188, 256);
__storeI32($l11 + 4184, $l9);
__storeI32($l11 + 4180, $l14);
__storeI32($l11 + 4176, $l3);
F1449::run(($l11 + 22136) & 0xFFFFFFFF, ($l11 + 4176) & 0xFFFFFFFF);
break 3;
} while (false);
F805::run(($l11 + 12584) & 0xFFFFFFFF);
$t232 = __loadI64($l11 + 22456);
__storeI64($l6 + 16, $t232);
$t233 = __loadI64($l11 + 22440);
__storeI64($l6, $t233);
$t234 = __loadI64($l11 + 22448);
__storeI64($l6 + 8, $t234);
__storeI328($l11 + 920, 0);
do {
do {
$t235 = __loadI64($l11 + 976);
$l35 = $t235;
$t236 = ($l35 > 0);
if ($t236) { break 1; }
$t237 = ($l35 !== -5764607523034234880);
if ($t237) { break 2; }
} while (false);
F73::run($l6);
} while (false);
$t238 = __loadI64($l11 + 12576);
__storeI64($l49 + 16, $t238);
$t239 = __loadI64($l11 + 12568);
__storeI64($l49 + 8, $t239);
$t240 = __loadI64($l11 + 12560);
__storeI64($l49, $t240);
__storeI32($l11 + 1040, $l3);
__storeI3216($l11 + 1052, 1);
__storeI32($l11 + 1044, $l14);
__storeI32($l11 + 1048, 0);
__storeI64($l11 + 1008, 0);
__storeI64($l11 + 1016, 0);
__storeI64($l11 + 1024, 0);
__storeI64($l11 + 1032, 0);
F488::run($l51, ($l11 + 920) & 0xFFFFFFFF);
break 2;
} while (false);
F805::run(($l11 + 12584) & 0xFFFFFFFF);
} while (false);
$t241 = __loadI32($l11 + 22136);
$l14 = $t241;
$t242 = __loadI64($l11 + 22144);
$l35 = $t242;
F1453::run($l14, $l35);
__storeI64($l11 + 12552, 0);
__storeI64($l11 + 12544, 0);
__storeI64($l11 + 12536, 0);
$t243 = __loadI32($l1 + 256);
$t244 = __loadI64($l1 + 264);
$l56 = $t244;
$t245 = __loadI32($l11 + 22160);
$t246 = __loadI64($l11 + 22168);
$l59 = $t246;
$t247 = __loadI32($l11 + 22256);
$t248 = __loadI64($l11 + 22264);
$l61 = $t248;
$t249 = __loadI32($l11 + 22232);
$t250 = __loadI64($l11 + 22240);
$l62 = $t250;
F1454::run(($l11 + 920) & 0xFFFFFFFF, (($l56 === 0)) ? 1298368 : $t243, $l56, (($l35 === 0)) ? 1298368 : $l14, $l35, (($l59 === 0)) ? 1298368 : $t245, $l59, (($l61 === 0)) ? 1298368 : $t247, $l61, (($l62 === 0)) ? 1298368 : $t249, $l62, $l46, $l45, $l47, $l48, $l29, ($l11 + 22360) & 0xFFFFFFFF, ($l11 + 22336) & 0xFFFFFFFF, ($l11 + 12536) & 0xFFFFFFFF);
do {
$t251 = __loadI64($l11 + 22152);
$t252 = ($t251 === 0);
if ($t252) { break 1; }
F85::run($l14);
} while (false);
do {
$t253 = __loadI64($l11 + 22224);
$t254 = ($t253 === 0);
if ($t254) { break 1; }
F85::run($l44);
} while (false);
$t255 = __loadI64($l11 + 960);
$l63 = $t255;
$t256 = __loadI64($l11 + 952);
$l64 = $t256;
$t257 = __loadI64($l11 + 944);
$l61 = $t257;
$t258 = __loadI64($l11 + 928);
$l65 = $t258;
$t259 = __loadI64($l11 + 920);
$l66 = $t259;
$t260 = __loadI64($l11 + 936);
$l45 = $t260;
$t261 = __loadI32($l11 + 22336);
$l14 = $t261;
$t262 = __loadI64($l11 + 22344);
$l35 = $t262;
$t263 = __loadI32($l11 + 12536);
$l46 = $t263;
$t264 = __loadI64($l11 + 12544);
$l67 = $t264;
$l68 = (($l67 === 0)) ? 1298368 : $l46;
F1455::run(($l11 + 12496) & 0xFFFFFFFF, $l45, $l36, (($l35 === 0)) ? 1298368 : $l14, $l35, $l68, $l67, $l26);
do {
$t265 = __loadI64($l11 + 22352);
$t266 = ($t265 === 0);
if ($t266) { break 1; }
F85::run($l14);
} while (false);
$t267 = __loadI32($l11 + 12496);
$l14 = $t267;
$l35 = 0;
__storeI64($l11 + 12496, 0);
$t268 = __loadI64($l11 + 12504);
$l48 = $t268;
__storeI64($l11 + 12504, 0);
$t269 = __loadI64($l11 + 12512);
$l69 = $t269;
__storeI64($l11 + 12512, 0);
$t270 = __loadI64($l11 + 12520);
$l70 = $t270;
$t271 = __loadF64($l11 + 12528);
$l71 = $t271;
$t272 = __loadI32($l11 + 22360);
$l9 = $t272;
$t273 = __loadI64($l11 + 22368);
$l56 = $t273;
$l72 = (($l48 === 0)) ? 1298368 : $l14;
F1456::run(($l11 + 12256) & 0xFFFFFFFF, (($l56 === 0)) ? 1298368 : $l9, $l56, $l72, $l48, 1, $l8);
do {
$t274 = __loadI64($l11 + 22376);
$t275 = ($t274 === 0);
if ($t275) { break 1; }
F85::run($l9);
} while (false);
$t276 = __loadI32($l11 + 12400);
$l29 = $t276;
__storeI64($l11 + 12400, 0);
$t277 = __loadI64($l11 + 12408);
$l73 = $t277;
__storeI64($l11 + 12408, 0);
$t278 = __loadI64($l11 + 12416);
$l74 = $t278;
__storeI64($l11 + 12416, 0);
$t279 = __loadI32($l11 + 12424);
$l58 = $t279;
__storeI64($l11 + 12424, 0);
$t280 = __loadI64($l11 + 12432);
$l75 = $t280;
__storeI64($l11 + 12432, 0);
$t281 = __loadI64($l11 + 12440);
$l76 = $t281;
__storeI64($l11 + 12440, 0);
$t282 = __loadI64($l11 + 12456);
$l77 = $t282;
__storeI64($l11 + 12456, 0);
$t283 = __loadI64($l11 + 12464);
$l78 = $t283;
__storeI64($l11 + 12464, 0);
$t284 = __loadI32($l11 + 12448);
$l79 = $t284;
__storeI64($l11 + 12448, 0);
$t285 = __loadI64($l11 + 12272);
$l80 = $t285;
$t286 = __loadI64($l11 + 12264);
$l81 = $t286;
$t287 = __loadI32($l11 + 12256);
$l44 = $t287;
__storeI64($l11 + 12272, 0);
__storeI64($l11 + 12264, 0);
__storeI64($l11 + 12256, 0);
$t288 = __loadI64($l11 + 12296);
$l82 = $t288;
$t289 = __loadI64($l11 + 12288);
$l83 = $t289;
$t290 = __loadI32($l11 + 12280);
$l84 = $t290;
__storeI64($l11 + 12296, 0);
__storeI64($l11 + 12288, 0);
__storeI64($l11 + 12280, 0);
$t291 = __loadI64($l11 + 12320);
$l85 = $t291;
$t292 = __loadI64($l11 + 12312);
$l86 = $t292;
$t293 = __loadI32($l11 + 12304);
$l87 = $t293;
__storeI64($l11 + 12320, 0);
__storeI64($l11 + 12312, 0);
__storeI64($l11 + 12304, 0);
$t294 = __loadI64($l11 + 12344);
$l88 = $t294;
$t295 = __loadI64($l11 + 12336);
$l89 = $t295;
$t296 = __loadI32($l11 + 12328);
$l90 = $t296;
__storeI64($l11 + 12344, 0);
__storeI64($l11 + 12336, 0);
__storeI64($l11 + 12328, 0);
$t297 = __loadI64($l11 + 12368);
$l91 = $t297;
$t298 = __loadI64($l11 + 12360);
$l92 = $t298;
$t299 = __loadI32($l11 + 12352);
$l93 = $t299;
__storeI64($l11 + 12368, 0);
__storeI64($l11 + 12360, 0);
__storeI64($l11 + 12352, 0);
$t300 = __loadI64($l11 + 12392);
$l94 = $t300;
$t301 = __loadI64($l11 + 12384);
$l95 = $t301;
$t302 = __loadI32($l11 + 12376);
$l96 = $t302;
__storeI64($l11 + 12392, 0);
__storeI64($l11 + 12384, 0);
__storeI64($l11 + 12376, 0);
$t303 = __loadI64($l11 + 12488);
$l97 = $t303;
$t304 = __loadI64($l11 + 12480);
$l98 = $t304;
$t305 = __loadI32($l11 + 12472);
$l99 = $t305;
__storeI64($l11 + 12488, 0);
__storeI64($l11 + 12480, 0);
__storeI64($l11 + 12472, 0);
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t306 = ($l45 === $l35);
if ($t306) { break 2; }
$t307 = ($l48 === $l35);
if ($t307) { break 4; }
do {
$t308 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t309 = $t308;
if ($t309) { break 1; }
$t310 = !__ltu64($l35, $l81);
if ($t310) { break 6; }
$t311 = __loadI328U((($l44 + $l9) & 0xFFFFFFFF));
$t312 = (((($t311 + 4294967295) & 0xFFFFFFFF) & 255) > 3);
if ($t312) { break 8; }
$t313 = !__ltu64($l35, $l77);
if ($t313) { break 7; }
$t314 = __loadI328U((($l79 + $l9) & 0xFFFFFFFF));
$t315 = $t314;
if ($t315) { break 8; }
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t316 = ($l97 === 0);
if ($t316) { break 1; }
F85::run($l99);
} while (false);
do {
$t317 = ($l88 === 0);
if ($t317) { break 1; }
F85::run($l90);
} while (false);
$t318 = (((int)(($l80 === 0))) === 0);
if ($t318) { break 6; }
break 7;
} while (false);
F48::run(865874381, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 675);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 682);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = $l67;
$l9 = $l46;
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
$t319 = ($l35 === 0);
if ($t319) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 12200) & 0xFFFFFFFF, $l9, 56);
$t320 = __loadI64($l11 + 12216);
$t321 = ($t320 !== 1);
if ($t321) { break 15; }
$t322 = __loadI64($l11 + 12208);
$l56 = $t322;
$t323 = !__ltu64($l56, $l45);
if ($t323) { break 15; }
$t324 = !__ltu64($l56, $l48);
if ($t324) { break 13; }
$l7 = ($l56 & 0xFFFFFFFF);
$t325 = __loadI328U((($l14 + $l7) & 0xFFFFFFFF));
$t326 = $t325;
if ($t326) { break 15; }
$t327 = !__ltu64($l56, $l81);
if ($t327) { break 12; }
$t328 = !__ltu64($l56, $l83);
if ($t328) { break 11; }
$t329 = !__ltu64($l56, $l86);
if ($t329) { break 10; }
$t330 = __loadI328U((($l44 + $l7) & 0xFFFFFFFF));
$l60 = $t330;
$t331 = __loadI328U((($l84 + $l7) & 0xFFFFFFFF));
$l36 = $t331;
$l6 = 1;
do {
$l57 = ($l87 + $l7) & 0xFFFFFFFF;
$t332 = __loadI328U($l57);
$t333 = $t332;
if ($t333) { break 1; }
$l6 = 1;
$t334 = ($l36 === 0);
if ($t334) { break 1; }
$l6 = 1;
$t335 = ($l36 === 5);
if ($t335) { break 1; }
$l6 = (int)(($l36 === 6));
$t336 = $l6;
if ($t336) { break 1; }
$t337 = (((97 >> ($l60 & 31)) & 1) === 0);
if ($t337) { break 16; }
} while (false);
F1457::run(($l11 + 536) & 0xFFFFFFFF, $l1, $l2, ($l11 + 12200) & 0xFFFFFFFF, 1, $l8, ($l11 + 18936) & 0xFFFFFFFF, ($l11 + 18912) & 0xFFFFFFFF, 0);
$t338 = __loadF64($l11 + 544);
$l15 = $t338;
$t339 = __loadF64($l11 + 536);
$l16 = $t339;
do {
do {
do {
do {
do {
$t340 = $l60;
if ($t340 === 0) { break 2; } elseif ($t340 === 1) { break 5; } elseif ($t340 === 2) { break 5; } elseif ($t340 === 3) { break 5; } elseif ($t340 === 4) { break 5; } elseif ($t340 === 5) { break 1; } elseif ($t340 === 6) { break 3; } else { break 5; }
} while (false);
$l4 = $l16;
$t341 = __ltu64($l56, $l73);
if ($t341) { break 3; }
F48::run(865874381, 800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t342 = !__ltu64($l56, $l98);
if ($t342) { break 12; }
$t343 = __loadF64($l11 + 552);
$l4 = $t343;
do {
$t344 = __loadI328U((($l99 + $l7) & 0xFFFFFFFF));
$t345 = ($t344 !== 1);
if ($t345) { break 1; }
do {
$t346 = __loadI328U($l11 + 12248);
$t347 = $t346;
if ($t347) { break 1; }
$t348 = __loadI64($l1 + 264);
$t349 = __loadI32($l11 + 12244);
$l60 = $t349;
$t350 = !__ltu64($l60, $t348);
if ($t350) { break 13; }
$t351 = __loadI32($l1 + 256);
$t352 = __loadI328U((((($t351 + (__mul32($l60, 3128))) & 0xFFFFFFFF) + 1512) & 0xFFFFFFFF));
$t353 = $t352;
if ($t353) { break 2; }
} while (false);
$t354 = !__ltu64($l56, $l75);
if ($t354) { break 11; }
$t355 = __loadF64((($l58 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t356 = F157::run($l4, $t355);
$l4 = $t356;
} while (false);
$t357 = __ltu64($l56, $l73);
if ($t357) { break 2; }
F48::run(865874381, 838);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l15;
$t358 = !__ltu64($l56, $l73);
if ($t358) { break 8; }
} while (false);
$l60 = ($l29 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t359 = __loadF64($l60);
$t360 = F152::run($t359, $l4);
__storeF64($l60, $t360);
} while (false);
$t361 = ($l6 === 0);
if ($t361) { break 15; }
do {
do {
$t362 = __loadI328U($l57);
$t363 = ($t362 !== 1);
if ($t363) { break 1; }
$t364 = !__ltu64($l56, $l89);
if ($t364) { break 7; }
$t365 = __loadF64((($l90 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t366 = F157::run($l15, $t365);
$l4 = $t366;
break 2;
} while (false);
$l4 = (($l36 === 5)) ? $l16 : $l15;
} while (false);
$t367 = !__ltu64($l56, $l77);
if ($t367) { break 4; }
do {
$l6 = ($l79 + $l7) & 0xFFFFFFFF;
$t368 = __loadI328U($l6);
$t369 = ($t368 === 0);
if ($t369) { break 1; }
$t370 = !__ltu64($l56, $l75);
if ($t370) { break 3; }
__storeF64((($l58 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
__storeI328($l6, 0);
break 16;
} while (false);
$t371 = __ltu64($l56, $l75);
if ($t371) { break 3; }
F48::run(865874381, 894);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l49 = (($l77 === 0)) ? 1298368 : $l79;
$l100 = (($l73 === 0)) ? 1298368 : $l29;
F1458::run($l58, $l75, $l49, $l77, $l100, $l73, $l72, $l48, 0, $l45);
F1459::run(($l11 + 12176) & 0xFFFFFFFF, $l68, $l67);
$l68 = (($l75 === 0)) ? 1298368 : $l58;
$l101 = (($l89 === 0)) ? 1298368 : $l90;
$l102 = (($l86 === 0)) ? 1298368 : $l87;
$l103 = (($l95 === 0)) ? 1298368 : $l96;
$l104 = (($l98 === 0)) ? 1298368 : $l99;
$t372 = __loadI32($l11 + 12176);
$l36 = $t372;
$t373 = __loadI64($l11 + 12184);
$l105 = $t373;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t374 = ($l6 === 2);
if ($t374) { break 14; }
$l106 = ($l6 + 1) & 0xFFFFFFFF;
$l62 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t375 = ($l62 !== $l105);
if ($t375) { break 1; }
$l6 = $l106;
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
do {
$t376 = __loadI64((($l36 + (((($l62 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l35 = $t376;
$t377 = !__ltu64($l35, $l67);
if ($t377) { break 1; }
$l62 = __add64($l62, 1);
__copy($__bloodpdfEngineM, ($l11 + 12120) & 0xFFFFFFFF, ($l46 + (__mul32((($l35 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF, 56);
$l35 = 0;
__storeI64($l11 + 12112, 0);
__storeI64($l11 + 12104, 0);
__storeI64($l11 + 12096, 0);
__storeI64($l11 + 12072, 0);
__storeI64($l11 + 12080, 0);
__storeI64($l11 + 12088, 0);
__storeI64($l11 + 12048, 0);
__storeI64($l11 + 12056, 0);
__storeI64($l11 + 12064, 0);
__storeI64($l11 + 12024, 0);
__storeI64($l11 + 12032, 0);
__storeI64($l11 + 12040, 0);
$l7 = 0;
$l60 = 1;
$l15 = 0.0;
$t378 = __loadI64($l11 + 12128);
$l59 = $t378;
$t379 = __loadI64($l11 + 12136);
$l47 = $t379;
$l4 = 0.0;
$l107 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t380 = ($l47 === $l35);
if ($t380) { break 2; }
$l56 = __add64($l59, $l35);
$t381 = __ltu64($l56, $l59);
if ($t381) { break 4; }
$l35 = __add64($l35, 1);
$t382 = !__ltu64($l56, $l45);
if ($t382) { continue 1; }
$t383 = !__ltu64($l56, $l48);
if ($t383) { break 5; }
$l9 = ($l56 & 0xFFFFFFFF);
$t384 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t385 = $t384;
if ($t385) { continue 1; }
$t386 = !__ltu64($l56, $l92);
if ($t386) { break 6; }
do {
$t387 = __loadI328U((($l93 + $l9) & 0xFFFFFFFF));
$t388 = ($t387 !== 1);
if ($t388) { break 1; }
F753::run(($l11 + 12024) & 0xFFFFFFFF, $l56);
$l7 = 1;
} while (false);
$t389 = !__ltu64($l56, $l73);
if ($t389) { break 7; }
$t390 = !__ltu64($l56, $l98);
if ($t390) { break 8; }
$l57 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t391 = __loadF64((($l29 + $l57) & 0xFFFFFFFF));
$l16 = $t391;
do {
do {
$t392 = __loadI328U((($l99 + $l9) & 0xFFFFFFFF));
$t393 = ($t392 === 1);
if ($t393) { break 1; }
$l60 = 0;
break 2;
} while (false);
$t394 = !__ltu64($l56, $l75);
if ($t394) { break 10; }
$t395 = __loadF64((($l58 + $l57) & 0xFFFFFFFF));
$l15 = $l15 + $t395;
} while (false);
$t396 = !__ltu64($l56, $l81);
if ($t396) { break 10; }
do {
$t397 = __loadI328U((($l44 + $l9) & 0xFFFFFFFF));
$l57 = $t397;
$t398 = (((($l57 + 4294967295) & 0xFFFFFFFF) & 255) < 4);
if ($t398) { break 1; }
F753::run(($l11 + 12096) & 0xFFFFFFFF, $l56);
$t399 = (($l57 & 255) !== 6);
if ($t399) { break 1; }
F753::run(($l11 + 12072) & 0xFFFFFFFF, $l56);
} while (false);
$t400 = !__ltu64($l56, $l83);
if ($t400) { break 11; }
$t401 = !__ltu64($l56, $l86);
if ($t401) { break 12; }
$l107 = __add64($l107, 1);
$l4 = $l4 + $l16;
do {
$t402 = __loadI328U((($l84 + $l9) & 0xFFFFFFFF));
$t403 = (((($t402 + 4294967291) & 0xFFFFFFFF) & 255) < 252);
if ($t403) { break 1; }
$t404 = __loadI328U((($l87 + $l9) & 0xFFFFFFFF));
$t405 = (($t404 & 1) === 0);
if ($t405) { continue 2; }
} while (false);
F753::run(($l11 + 12048) & 0xFFFFFFFF, $l56);
continue 1;
}
} while (false);
do {
do {
$t406 = ((int)(($l6 === 0))) & $l7;
if ($t406) { break 1; }
$t407 = (((((int)(($l6 !== 1))) | $l7) & 1) === 0);
if ($t407) { break 1; }
$t408 = __loadI64($l11 + 12104);
$l35 = $t408;
$t409 = ($l35 !== 0);
if ($t409) { break 2; }
$t410 = __loadI64($l11 + 12056);
$t411 = ($t410 !== 0);
if ($t411) { break 2; }
$t412 = __loadI64($l11 + 12032);
$t413 = (((int)(($t412 === 0))) === 0);
if ($t413) { break 2; }
do {
$t414 = __loadI64($l11 + 12040);
$t415 = ($t414 === 0);
if ($t415) { break 1; }
$t416 = __loadI6432U($l11 + 12024);
F85::run($t416);
} while (false);
do {
$t417 = __loadI64($l11 + 12064);
$t418 = ($t417 === 0);
if ($t418) { break 1; }
$t419 = __loadI6432U($l11 + 12048);
F85::run($t419);
} while (false);
do {
$t420 = __loadI64($l11 + 12088);
$t421 = ($t420 === 0);
if ($t421) { break 1; }
$t422 = __loadI6432U($l11 + 12072);
F85::run($t422);
} while (false);
$t423 = __loadI64($l11 + 12112);
$t424 = ($t423 === 0);
if ($t424) { continue 21; }
$t425 = __loadI6432U($l11 + 12096);
F85::run($t425);
continue 21;
} while (false);
do {
$t426 = __loadI64($l11 + 12040);
$t427 = ($t426 === 0);
if ($t427) { break 1; }
$t428 = __loadI6432U($l11 + 12024);
F85::run($t428);
} while (false);
do {
$t429 = __loadI64($l11 + 12064);
$t430 = ($t429 === 0);
if ($t430) { break 1; }
$t431 = __loadI6432U($l11 + 12048);
F85::run($t431);
} while (false);
do {
$t432 = __loadI64($l11 + 12088);
$t433 = ($t432 === 0);
if ($t433) { break 1; }
$t434 = __loadI6432U($l11 + 12072);
F85::run($t434);
} while (false);
$t435 = __loadI64($l11 + 12112);
$t436 = ($t435 === 0);
if ($t436) { continue 20; }
$t437 = __loadI6432U($l11 + 12096);
F85::run($t437);
continue 20;
} while (false);
F1457::run(($l11 + 512) & 0xFFFFFFFF, $l1, $l2, ($l11 + 12120) & 0xFFFFFFFF, 1, $l8, ($l11 + 18936) & 0xFFFFFFFF, ($l11 + 18912) & 0xFFFFFFFF, 0);
$l16 = (__ltu64(1, $l107)) ? ($l26 * (__u64tof((__add64($l107, -1))))) : (0.0);
$t438 = __loadF64($l11 + 528);
$l17 = $t438;
$t439 = __loadF64($l11 + 520);
$l18 = $t439;
do {
$t440 = (($l60 & 1) === 0);
if ($t440) { break 1; }
do {
$t441 = __loadI328U($l11 + 12168);
$t442 = $t441;
if ($t442) { break 1; }
$t443 = __loadI64($l1 + 264);
$t444 = __loadI32($l11 + 12164);
$l9 = $t444;
$t445 = !__ltu64($l9, $t443);
if ($t445) { break 13; }
$t446 = __loadI32($l1 + 256);
$t447 = __loadI328U((((($t446 + (__mul32($l9, 3128))) & 0xFFFFFFFF) + 1512) & 0xFFFFFFFF));
$t448 = $t447;
if ($t448) { break 2; }
} while (false);
$t449 = F157::run($l17, $l15 + $l16);
$l17 = $t449;
} while (false);
$t450 = __loadI32($l11 + 12024);
$l9 = $t450;
$t451 = __loadI64($l11 + 12032);
$l56 = $t451;
$t452 = __loadI32($l11 + 12096);
$l60 = $t452;
$t453 = F152::run(0.0, $l17 - ($l4 + $l16));
F1460::run($l29, $l73, $l68, $l75, $l49, $l77, $l104, $l98, $l103, $l95, (($l56 === 0)) ? 1298368 : $l9, $l56, (($l35 === 0)) ? 1298368 : $l60, $l35, $l6, $t453);
do {
$t454 = __loadI64($l11 + 12040);
$t455 = ($t454 === 0);
if ($t455) { break 1; }
F85::run($l9);
} while (false);
do {
$t456 = __loadI64($l11 + 12112);
$t457 = ($t456 === 0);
if ($t457) { break 1; }
F85::run($l60);
} while (false);
$t458 = __loadI64($l11 + 12080);
$l107 = $t458;
$t459 = ($l107 === 0);
if ($t459) { break 15; }
$l4 = 0.0;
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t460 = ($l47 === $l35);
if ($t460) { break 2; }
$l56 = __add64($l59, $l35);
$t461 = __ltu64($l56, $l59);
if ($t461) { break 14; }
$l35 = __add64($l35, 1);
$t462 = !__ltu64($l56, $l45);
if ($t462) { continue 1; }
$t463 = !__ltu64($l56, $l48);
if ($t463) { break 15; }
$l9 = ($l56 & 0xFFFFFFFF);
$t464 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t465 = $t464;
if ($t465) { continue 1; }
$t466 = !__ltu64($l56, $l73);
if ($t466) { break 16; }
$t467 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t467;
continue 1;
}
} while (false);
do {
$t468 = F152::run(0.0, $l18 - ($l16 + $l4));
$l4 = $t468;
$t469 = (((int)(($l4 > (0.001)))) === 0);
if ($t469) { break 1; }
$t470 = __loadI32($l11 + 12072);
$l9 = $t470;
F1461::run($l29, $l73, $l9, $l107, $l68, $l75, $l49, $l77, $l104, $l98, $l103, $l95, $l4, 1, 0);
$t471 = __loadI64($l11 + 12088);
$t472 = (((int)(($t471 === 0))) === 0);
if ($t472) { break 18; }
break 19;
} while (false);
$t473 = __loadI64($l11 + 12088);
$t474 = ($t473 === 0);
if ($t474) { break 18; }
break 16;
} while (false);
F48::run(865874381, 921);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 950);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 971);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 986);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 997);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1004);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1034);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1041);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 1163);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1180);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t475 = __loadI64($l11 + 12088);
$t476 = ($t475 === 0);
if ($t476) { break 3; }
} while (false);
$t477 = __loadI32($l11 + 12072);
$l9 = $t477;
} while (false);
F85::run($l9);
} while (false);
do {
do {
do {
do {
do {
$t478 = $l7 & 1;
if ($t478) { break 1; }
$t479 = __loadI64($l11 + 12056);
$l35 = $t479;
$t480 = ($l35 === 0);
if ($t480) { break 2; }
$t481 = __loadI32($l11 + 12048);
$l9 = $t481;
F1462::run($l58, $l75, $l79, $l77, $l100, $l73, $l102, $l86, $l101, $l89, $l72, $l48, $l9, $l35, $l59, $l47, $l16, $l18);
$t482 = __loadI64($l11 + 12064);
$t483 = (((int)(($t482 === 0))) === 0);
if ($t483) { break 4; }
break 5;
} while (false);
$t484 = __loadI64($l11 + 12064);
$t485 = (((int)(($t484 === 0))) === 0);
if ($t485) { break 2; }
break 4;
} while (false);
$t486 = __loadI64($l11 + 12064);
$t487 = ($t486 === 0);
if ($t487) { break 3; }
} while (false);
$t488 = __loadI32($l11 + 12048);
$l9 = $t488;
} while (false);
F85::run($l9);
} while (false);
do {
$l35 = __add64($l59, $l47);
$t489 = __ltu64($l35, $l59);
if ($t489) { break 1; }
F1458::run($l58, $l75, $l49, $l77, $l100, $l73, $l72, $l48, $l59, $l35);
continue 2;
} while (false);
break;
}
break;
}
F45::run(865874381, 1250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 879);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l58 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t490 = __loadF64($l7);
$t491 = F152::run($t490, $l4);
__storeF64($l7, $t491);
break 12;
} while (false);
F48::run(865874381, 875);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 865);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 851);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 829);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 817);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 811);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 759);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 740);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 726);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t492 = __loadI64($l11 + 12192);
$t493 = ($t492 === 0);
if ($t493) { break 1; }
F85::run($l36);
} while (false);
do {
$t494 = ($l97 === 0);
if ($t494) { break 1; }
F85::run($l99);
} while (false);
do {
$t495 = ($l88 === 0);
if ($t495) { break 1; }
F85::run($l90);
} while (false);
$t496 = ($l80 === 0);
if ($t496) { break 4; }
break 3;
} while (false);
$l35 = __add64($l35, -1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l44);
} while (false);
$l108 = (($l73 === 0)) ? 1298368 : $l29;
$l9 = (($l92 === 0)) ? 1298368 : $l93;
F954::run($l58, $l75, $l79, $l77, $l108, $l73, $l9, $l92, $l72, $l48);
do {
$t497 = ($l78 === 0);
if ($t497) { break 1; }
F85::run($l79);
} while (false);
F1463::run($l29, $l73, (($l75 === 0)) ? 1298368 : $l58, $l75, $l9, $l92, $l72, $l48, $l8, $l71);
do {
$t498 = ($l76 === 0);
if ($t498) { break 1; }
F85::run($l58);
} while (false);
F1221::run($l29, $l73, $l9, $l92, (($l95 === 0)) ? 1298368 : $l96, $l95, $l72, $l48, $l8, $l71);
do {
$t499 = ($l94 === 0);
if ($t499) { break 1; }
F85::run($l96);
} while (false);
do {
$t500 = ($l91 === 0);
if ($t500) { break 1; }
F85::run($l93);
} while (false);
do {
do {
do {
do {
$t501 = ($l33 > 1);
if ($t501) { break 1; }
$l56 = 0;
$l59 = 0;
$l4 = $l71;
break 2;
} while (false);
do {
$t502 = ($l85 === 0);
if ($t502) { break 1; }
F85::run($l87);
} while (false);
$t503 = ($l82 === 0);
if ($t503) { break 3; }
break 2;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l56 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l7;
$l35 = $l56;
$t504 = ($l45 === $l35);
if ($t504) { break 2; }
$t505 = ($l48 === $l35);
if ($t505) { break 4; }
$l7 = ($l9 + 1) & 0xFFFFFFFF;
$l56 = __add64($l35, 1);
$t506 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t507 = $t506;
if ($t507) { continue 1; }
break;
}
$t508 = !__ltu64($l35, $l73);
if ($t508) { break 4; }
$t509 = !__ltu64($l35, $l86);
if ($t509) { break 5; }
$t510 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t510;
$t511 = __loadI328U((($l87 + $l9) & 0xFFFFFFFF));
$t512 = ($t511 === 1);
if ($t512) { continue 2; }
$t513 = !__ltu64($l35, $l83);
if ($t513) { break 6; }
$t514 = __loadI328U((($l84 + $l9) & 0xFFFFFFFF));
$l59 = __add64($l59, (((int)(($t514 === 0)))));
continue 2;
} while (false);
break;
}
$t515 = ($l59 === 0);
if ($t515) { break 9; }
$t516 = (((int)(($l8 > ($l4 + (0.001))))) === 0);
if ($t516) { break 8; }
$l4 = __fdiv(($l8 - $l4), (__u64tof($l59)));
$l35 = 0;
$l9 = $l14;
$l7 = $l87;
$l6 = $l84;
$l60 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t517 = ($l45 === $l35);
if ($t517) { break 1; }
$t518 = ($l48 !== $l35);
if ($t518) { break 2; }
F48::run(865874381, 1356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t519 = ($l85 === 0);
if ($t519) { break 1; }
F85::run($l87);
} while (false);
$t520 = (((int)(($l82 === 0))) === 0);
if ($t520) { break 12; }
break 13;
} while (false);
do {
$t521 = __loadI328U($l9);
$t522 = $t521;
if ($t522) { break 1; }
$t523 = !__ltu64($l35, $l86);
if ($t523) { break 7; }
$t524 = __loadI328U($l7);
$t525 = $t524;
if ($t525) { break 1; }
$t526 = !__ltu64($l35, $l83);
if ($t526) { break 8; }
$t527 = __loadI328U($l6);
$t528 = $t527;
if ($t528) { break 1; }
$t529 = !__ltu64($l35, $l73);
if ($t529) { break 9; }
$t530 = __loadF64($l60);
__storeF64($l60, $l4 + $t530);
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l60 = ($l60 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 1303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1312);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1322);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1360);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1373);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t531 = ($l85 === 0);
if ($t531) { break 1; }
F85::run($l87);
} while (false);
$t532 = (((int)(($l82 === 0))) === 0);
if ($t532) { break 2; }
break 3;
} while (false);
do {
$t533 = ($l85 === 0);
if ($t533) { break 1; }
F85::run($l87);
} while (false);
$t534 = ($l82 === 0);
if ($t534) { break 2; }
} while (false);
F85::run($l84);
} while (false);
$l56 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l56 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l7;
$l35 = $l56;
$t535 = ($l45 === $l35);
if ($t535) { break 2; }
$t536 = ($l48 === $l35);
if ($t536) { break 4; }
$l7 = ($l9 + 1) & 0xFFFFFFFF;
$l56 = __add64($l35, 1);
$t537 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t538 = $t537;
if ($t538) { continue 1; }
break;
}
$t539 = !__ltu64($l35, $l73);
if ($t539) { break 4; }
$t540 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l71 = $l71 + $t540;
continue 2;
} while (false);
break;
}
$l15 = 0.0;
$l4 = $l8 - $l71;
$t541 = F152::run(0.0, $l4);
$l16 = $t541;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t542 = ($l33 + 4294967293) & 0xFFFFFFFF;
if ($t542 === 0) { break 13; } elseif ($t542 === 1) { break 1; } elseif ($t542 === 2) { break 13; } elseif ($t542 === 3) { break 3; } elseif ($t542 === 4) { break 4; } elseif ($t542 === 5) { break 2; } elseif ($t542 === 6) { break 5; } elseif ($t542 === 7) { break 7; } elseif ($t542 === 8) { break 8; } else { break 1; }
} while (false);
$l4 = 0.0;
break 5;
} while (false);
$l4 = $l4 * (0.5);
break 11;
} while (false);
$l15 = 0.0;
$l4 = ($l28 & 255) ? $l4 : (0.0);
break 10;
} while (false);
$l15 = 0.0;
$l4 = ($l28 & 255) ? (0.0) : $l4;
break 9;
} while (false);
$l4 = 0.0;
$t543 = __ltu64(1, $l70);
if ($t543) { break 4; }
} while (false);
$l15 = 0.0;
break 7;
} while (false);
$l4 = 0.0;
$l15 = 0.0;
$t544 = ($l70 === 0);
if ($t544) { break 6; }
$l15 = __fdiv($l16, (__u64tof($l70)));
$l4 = $l15 * (0.5);
break 6;
} while (false);
$l35 = __add64($l70, 1);
$t545 = (((int)(($l35 === 0))) === 0);
if ($t545) { break 4; }
F45::run(865874381, 1468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = __fdiv($l16, (__u64tof((__add64($l70, -1)))));
break 4;
} while (false);
F48::run(865874381, 1388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = __fdiv($l16, (__u64tof($l35)));
$l15 = $l4;
} while (false);
$l9 = 0;
$l35 = 0;
do {
$l109 = (int)(($l45 === 0));
$t546 = $l109;
if ($t546) { break 1; }
F78::run(($l11 + 488) & 0xFFFFFFFF, 0, 0, 0, 8, $l45, 0, 1731748763);
$t547 = __loadI32($l11 + 488);
$l9 = $t547;
$t548 = __loadI64($l11 + 504);
$l35 = $t548;
} while (false);
$l16 = $l26 + $l15;
__storeI64($l11 + 12016, $l35);
__storeI64($l11 + 12008, 0);
__storeI32($l11 + 12004, 0);
__storeI32($l11 + 12000, $l9);
$t549 = __loadF64($l11 + 22520);
$t550 = __loadF64($l11 + 22552);
$l15 = $t549 + $t550;
do {
do {
$t551 = (($l28 & 255) === 0);
if ($t551) { break 1; }
$l4 = ($l8 + $l15) - $l4;
$l35 = 0;
$l59 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t552 = ($l45 === $l35);
if ($t552) { break 6; }
$t553 = ($l48 === $l35);
if ($t553) { break 2; }
$l56 = __add64($l35, 1);
do {
$t554 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t555 = ($t554 !== 1);
if ($t555) { break 1; }
F894::run(($l11 + 12000) & 0xFFFFFFFF, $l4);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = $l56;
continue 2;
} while (false);
break;
}
$t556 = !__ltu64($l35, $l73);
if ($t556) { break 3; }
$t557 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = ((($l59 === 0)) ? $l4 : ($l4 - $l16)) - $t557;
F894::run(($l11 + 12000) & 0xFFFFFFFF, $l4);
$l59 = __add64($l59, 1);
$l35 = $l56;
continue 2;
} while (false);
break;
}
F48::run(865874381, 1503);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1524);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l4 + $l15;
$l35 = 0;
$l59 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t558 = ($l45 === $l35);
if ($t558) { break 5; }
$t559 = ($l48 === $l35);
if ($t559) { break 2; }
$l56 = __add64($l35, 1);
do {
$t560 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t561 = ($t560 !== 1);
if ($t561) { break 1; }
F894::run(($l11 + 12000) & 0xFFFFFFFF, $l4);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = $l56;
continue 2;
} while (false);
break;
}
$l4 = (($l59 === 0)) ? $l4 : ($l16 + $l4);
F894::run(($l11 + 12000) & 0xFFFFFFFF, $l4);
$t562 = !__ltu64($l35, $l73);
if ($t562) { break 3; }
$l59 = __add64($l59, 1);
$t563 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t563;
$l35 = $l56;
continue 2;
} while (false);
break;
}
F48::run(865874381, 1549);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1573);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0;
$l35 = 0;
$l56 = 0;
$l7 = 0;
$l59 = 0;
do {
$t564 = __loadI64($l11 + 12544);
$l75 = $t564;
$l110 = (int)(($l75 === 0));
$t565 = $l110;
if ($t565) { break 1; }
F78::run(($l11 + 464) & 0xFFFFFFFF, 0, 0, 0, 112, $l75, 0, 1731748763);
$t566 = __loadI32($l11 + 464);
$l7 = $t566;
$t567 = __loadI64($l11 + 480);
$l59 = $t567;
$l56 = $l75;
} while (false);
__storeI64($l11 + 11992, $l59);
__storeI64($l11 + 11984, 0);
__storeI32($l11 + 11980, 0);
__storeI32($l11 + 11976, $l7);
$l59 = 0;
do {
$t568 = ($l56 === 0);
if ($t568) { break 1; }
F78::run(($l11 + 440) & 0xFFFFFFFF, 0, 0, 0, 8, $l56, 0, 1731748763);
$t569 = __loadI32($l11 + 440);
$l9 = $t569;
$t570 = __loadI64($l11 + 456);
$l59 = $t570;
$l35 = $l75;
} while (false);
__storeI64($l11 + 11968, $l59);
__storeI64($l11 + 11960, 0);
__storeI32($l11 + 11956, 0);
__storeI32($l11 + 11952, $l9);
$l56 = 0;
$l9 = 0;
$l59 = 0;
do {
$t571 = ($l35 === 0);
if ($t571) { break 1; }
F78::run(($l11 + 416) & 0xFFFFFFFF, 0, 0, 0, 8, $l35, 0, 1731748763);
$t572 = __loadI32($l11 + 416);
$l9 = $t572;
$t573 = __loadI64($l11 + 432);
$l59 = $t573;
$l56 = $l75;
} while (false);
__storeI64($l11 + 11944, $l59);
__storeI64($l11 + 11936, 0);
__storeI32($l11 + 11932, 0);
__storeI32($l11 + 11928, $l9);
$t574 = __loadI64($l1 + 3064);
$l67 = $t574;
F78::run(($l11 + 392) & 0xFFFFFFFF, 0, 0, 0, 88, __add64($l56, 1), 0, 1731748763);
__storeI64($l11 + 11912, 0);
__storeI32($l11 + 11908, 0);
$t575 = __loadI64($l11 + 408);
__storeI64($l11 + 11920, $t575);
$t576 = __loadI64($l11 + 392);
__storeI6432($l11 + 11904, $t576);
$l57 = (($l38 === 0)) ? 1298368 : $l37;
$l105 = 0;
$l107 = 0;
do {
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
$l35 = $l107;
$t577 = ($l35 === $l75);
if ($t577) { break 1; }
F1464::run(($l11 + 11904) & 0xFFFFFFFF, $l1);
$l107 = __add64($l35, 1);
$t578 = __loadI32($l11 + 12536);
$l9 = ($t578 + (__mul32((($l35 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t579 = __loadI328U($l9 + 50);
$l36 = $t579;
$t580 = __loadI328U($l9 + 49);
$l46 = $t580;
$t581 = __loadI328U($l9 + 48);
$l60 = $t581;
$t582 = __loadI32($l9 + 44);
$l7 = $t582;
$t583 = __loadI32($l9 + 40);
$l6 = $t583;
$t584 = __loadI64($l9 + 32);
$l105 = $t584;
$t585 = __loadI64($l9 + 24);
$l98 = $t585;
$t586 = __loadI64($l9 + 16);
$l47 = $t586;
$t587 = __loadI64($l9 + 8);
$l59 = $t587;
$l4 = 0.0;
$l35 = 0;
$l62 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t588 = ($l47 === $l35);
if ($t588) { break 3; }
$l56 = __add64($l59, $l35);
$t589 = __ltu64($l56, $l59);
if ($t589) { break 5; }
$l35 = __add64($l35, 1);
$t590 = !__ltu64($l56, $l45);
if ($t590) { continue 1; }
$t591 = !__ltu64($l56, $l48);
if ($t591) { break 6; }
$l9 = ($l56 & 0xFFFFFFFF);
$t592 = __loadI328U((($l14 + $l9) & 0xFFFFFFFF));
$t593 = $t592;
if ($t593) { continue 1; }
$t594 = !__ltu64($l56, $l73);
if ($t594) { break 7; }
$l62 = __add64($l62, 1);
$t595 = __loadF64((($l29 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t595;
continue 1;
}
} while (false);
do {
$t596 = __loadI64($l11 + 18928);
$t597 = ($t596 < 1);
if ($t597) { break 1; }
F64::run(($l11 + 18912) & 0xFFFFFFFF);
} while (false);
do {
$t598 = __loadI64($l11 + 18952);
$t599 = ($t598 < 1);
if ($t599) { break 1; }
F64::run(($l11 + 18936) & 0xFFFFFFFF);
} while (false);
F1464::run(($l11 + 11904) & 0xFFFFFFFF, $l1);
$t600 = __loadI64($l1 + 3064);
$l35 = $t600;
$l35 = (__ltu64($l35, $l67)) ? $l67 : $l35;
$l9 = ((($l67 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t601 = ($l67 === $l35);
if ($t601) { break 3; }
$t602 = __loadI64($l1 + 1424);
$l56 = $t602;
$t603 = __loadI32($l1 + 3056);
$l7 = ($t603 + $l9) & 0xFFFFFFFF;
$t604 = __loadI32($l7);
$l6 = $t604;
$t605 = !__ltu64($l6, $l56);
if ($t605) { break 9; }
$t606 = __loadI32((($l7 + 4) & 0xFFFFFFFF));
$l60 = $t606;
$t607 = __loadI32($l1 + 1416);
$l7 = $t607;
do {
$t608 = __loadI64($l1 + 1432);
$t609 = ($t608 !== 0);
if ($t609) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l7);
F528::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
$t610 = __loadI32($l11 + 920);
$l7 = $t610;
$t611 = __loadI64($l11 + 928);
$l56 = $t611;
$t612 = __loadI64($l11 + 936);
__storeI64($l1 + 1432, $t612);
__storeI64($l1 + 1424, $l56);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l7);
} while (false);
__storeI32((($l7 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l60);
$l35 = __add64($l35, -1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = (__ltu64(1, $l62)) ? ($l4 + ($l16 * (__u64tof((__add64($l62, -1)))))) : $l4;
F894::run(($l11 + 11952) & 0xFFFFFFFF, $l4);
do {
$t613 = (($l60 & 1) === 0);
if ($t613) { break 1; }
$t614 = __loadI64($l1 + 264);
$t615 = !__ltu64($l7, $t614);
if ($t615) { break 6; }
__storeI64($l11 + 11880, 0);
__storeI64($l11 + 11888, 0);
__storeI64($l11 + 11896, 0);
$t616 = __loadI32($l1 + 256);
$l9 = $t616;
F474::run(($l11 + 328) & 0xFFFFFFFF, $l19, $l6);
$t617 = __loadI64($l11 + 344);
__storeI64($l11 + 4168, $t617);
$t618 = __loadI64($l11 + 336);
__storeI64($l11 + 4160, $t618);
$t619 = __loadI64($l11 + 328);
__storeI64($l11 + 4152, $t619);
$l46 = ($l9 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t620 = __loadI328U($l46 + 3055);
F1448::run(($l11 + 304) & 0xFFFFFFFF, ($l11 + 4152) & 0xFFFFFFFF, $t620);
$t621 = __loadI64($l11 + 320);
$l35 = $t621;
$t622 = __loadI64($l11 + 312);
$l56 = $t622;
$t623 = __loadI32($l11 + 308);
$l9 = $t623;
$t624 = __loadI32($l11 + 304);
$l60 = $t624;
do {
$t625 = __loadI64($l11 + 4168);
$t626 = ($t625 < 1);
if ($t626) { break 1; }
F64::run(($l11 + 4152) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 11872, $l35);
__storeI64($l11 + 11864, $l56);
__storeI32($l11 + 11860, $l9);
__storeI32($l11 + 11856, $l60);
$t627 = __loadI64($l1 + 1624);
$t628 = !__ltu64($l6, $t627);
if ($t628) { break 7; }
$t629 = __loadI32($l1 + 1616);
$t630 = __loadI32((((($t629 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1166::run(($l11 + 11880) & 0xFFFFFFFF, $l2, ($l11 + 11856) & 0xFFFFFFFF, $l46, $l7, $t630, ($l11 + 22440) & 0xFFFFFFFF);
do {
$t631 = __loadI64($l11 + 11872);
$t632 = ($t631 < 1);
if ($t632) { break 1; }
F64::run(($l11 + 11856) & 0xFFFFFFFF);
} while (false);
$t633 = __loadI64($l11 + 11896);
__storeI64($l11 + 936, $t633);
$t634 = __loadI64($l11 + 11888);
__storeI64($l11 + 928, $t634);
$t635 = __loadI64($l11 + 11880);
__storeI64($l11 + 920, $t635);
$t636 = F152::run(1.0, $l4);
F1140::run(($l11 + 11824) & 0xFFFFFFFF, $l1, $l2, ($l11 + 920) & 0xFFFFFFFF, 0.0, 0.0, $t636, $l7);
__storeI64($l11 + 4120, 0);
__storeI64($l11 + 4128, 0);
__storeF64($l11 + 4136, $l4);
$t637 = __loadI64($l11 + 11824);
$l35 = $t637;
__storeI64($l11 + 11824, 0);
__storeI64($l11 + 11800, $l35);
$t638 = __loadI64($l11 + 11832);
$l35 = $t638;
__storeI64($l11 + 11832, 0);
__storeI64($l11 + 11808, $l35);
$t639 = __loadI64($l11 + 11840);
$l35 = $t639;
__storeI64($l11 + 11840, 0);
__storeI64($l11 + 11816, $l35);
$t640 = __loadF64($l11 + 11848);
__storeF64($l11 + 4144, $t640);
F145::run(($l11 + 8336) & 0xFFFFFFFF, 14, ($l11 + 4120) & 0xFFFFFFFF, $l7, 0, 0, 0, ($l11 + 11800) & 0xFFFFFFFF);
$l15 = $l10;
break 15;
} while (false);
$t641 = __loadI64($l1 + 264);
$l56 = $t641;
$l35 = $l7;
$t642 = $l46 & 1;
if ($t642) { break 12; }
$t643 = __ltu64($l35, $l56);
if ($t643) { break 13; }
F48::run(865874381, 1849);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t644 = __loadI64($l1 + 3064);
$t645 = !__ltu64($l67, $t644);
if ($t645) { break 1; }
__storeI64($l1 + 3064, $l67);
} while (false);
do {
do {
$t646 = ($l61 !== 0);
if ($t646) { break 1; }
$l7 = 0;
$l6 = 0;
$t647 = $l43 & 1;
if ($t647) { break 2; }
break 10;
} while (false);
$t648 = F270::run($l61, 1, 1731748763);
$l7 = ($t648 & 0xFFFFFFFF);
$t649 = (($l43 & 1) === 0);
if ($t649) { break 9; }
$t650 = F270::run($l61, 1, 1731748763);
$l6 = ($t650 & 0xFFFFFFFF);
} while (false);
$l35 = 0;
$t651 = __loadI32($l11 + 12536);
$l60 = $t651;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t652 = ($l35 !== $l75);
if ($t652) { break 1; }
$l35 = 0;
$l56 = __sub64(0, $l65);
$l60 = ($l40 - (($l65 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t653 = ($l61 === $l35);
if ($t653) { break 4; }
do {
$t654 = __ltu64($l35, $l65);
if ($t654) { break 1; }
$t655 = !__ltu64((__add64($l56, $l35)), $l41);
if ($t655) { break 1; }
$t656 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$t657 = ($t656 !== 1);
if ($t657) { break 1; }
$t658 = __loadI328U((($l6 + $l9) & 0xFFFFFFFF));
$t659 = $t658;
if ($t659) { break 1; }
__storeI328((($l7 + $l9) & 0xFFFFFFFF), 1);
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l62 = __add64($l35, 1);
$l9 = ($l60 + (__mul32((($l35 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t660 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
$l47 = $t660;
$l35 = 0;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t661 = ($l47 !== $l35);
if ($t661) { break 1; }
$l35 = $l62;
continue 3;
} while (false);
$t662 = __loadI64($l9);
$l59 = $t662;
$l56 = __add64($l59, $l35);
$t663 = __ltu64($l56, $l59);
if ($t663) { break 10; }
do {
$t664 = !__ltu64($l56, $l61);
if ($t664) { break 1; }
__storeI328((($l6 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF), 1);
} while (false);
$l35 = __add64($l35, 1);
continue 1;
}
break;
}
} while (false);
do {
$t665 = ($l61 === 0);
if ($t665) { break 1; }
F85::run($l6);
} while (false);
$t666 = ($l42 === 0);
if ($t666) { break 10; }
break 9;
} while (false);
F45::run(865874381, 1626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1636);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1644);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1678);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 1705);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2289);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2325);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t667 = ($l42 === 0);
if ($t667) { break 2; }
} while (false);
F85::run($l40);
} while (false);
$l77 = 0;
$l35 = $l61;
$l9 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t668 = ($l35 === 0);
if ($t668) { break 2; }
$l35 = __add64($l35, -1);
$t669 = __loadI648U($l9);
$l77 = __add64($l77, ($t669 ^ 1));
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l35 = 0;
$l9 = 0;
$l99 = 0;
$l87 = 0;
$l107 = 0;
$l58 = 0;
$l6 = 0;
$l56 = 0;
do {
$l111 = (int)(($l61 === 0));
$t670 = $l111;
if ($t670) { break 1; }
$t671 = F270::run($l61, 8, 1731748763);
$l56 = $t671;
$t672 = F270::run($l61, 8, 1731748763);
$l59 = $t672;
$t673 = F270::run($l61, 1, 1731748763);
$l47 = $t673;
F78::run(($l11 + 280) & 0xFFFFFFFF, 0, 0, 0, 1, $l61, 0, 1731748763);
$l58 = ($l56 & 0xFFFFFFFF);
$l87 = ($l59 & 0xFFFFFFFF);
$l99 = ($l47 & 0xFFFFFFFF);
$t674 = __loadI32($l11 + 280);
$l6 = $t674;
$t675 = __loadI64($l11 + 296);
$l56 = $t675;
$l107 = $l61;
} while (false);
__storeI64($l11 + 8328, $l56);
__storeI64($l11 + 8320, 0);
__storeI32($l11 + 8316, 0);
__storeI32($l11 + 8312, $l6);
do {
$t676 = $l111;
if ($t676) { break 1; }
F78::run(($l11 + 256) & 0xFFFFFFFF, 0, 0, 0, 1, $l61, 0, 1731748763);
$t677 = __loadI32($l11 + 256);
$l9 = $t677;
$t678 = __loadI64($l11 + 272);
$l35 = $t678;
} while (false);
__storeI64($l11 + 8304, $l35);
$l35 = 0;
__storeI64($l11 + 8296, 0);
__storeI32($l11 + 8292, 0);
__storeI32($l11 + 8288, $l9);
$l112 = 0;
$l40 = 0;
$l49 = 0;
$l60 = 0;
$l43 = 0;
do {
$t679 = $l111;
if ($t679) { break 1; }
$t680 = F270::run($l61, 1, 1731748763);
$l49 = ($t680 & 0xFFFFFFFF);
$t681 = F270::run($l61, 8, 1731748763);
$l40 = ($t681 & 0xFFFFFFFF);
$t682 = F270::run($l61, 1, 1731748763);
$l60 = ($t682 & 0xFFFFFFFF);
$t683 = F270::run($l61, 8, 1731748763);
$l112 = ($t683 & 0xFFFFFFFF);
$t684 = F270::run($l61, 1, 1731748763);
$l43 = ($t684 & 0xFFFFFFFF);
} while (false);
$t685 = __loadI32($l11 + 22184);
$l68 = $t685;
$t686 = __loadI64($l11 + 22192);
$l56 = $t686;
$l44 = (($l56 === 0)) ? 1298368 : $l68;
$l93 = ((($l11 + 8216) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l6 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t687 = ($l61 === $l35);
if ($t687) { break 1; }
F1465::run(($l11 + 8216) & 0xFFFFFFFF, $l35, $l65, $l57, $l38, $l44, $l56);
$t688 = __loadI328U($l11 + 8216);
$t689 = ($t688 !== 1);
if ($t689) { break 4; }
F1466::run(($l11 + 920) & 0xFFFFFFFF, $l93);
$t690 = __loadF64($l11 + 960);
$l18 = $t690;
$t691 = __loadF64($l11 + 952);
$l4 = $t691;
$t692 = __loadF64($l11 + 936);
$l15 = $t692;
$t693 = __loadF64($l11 + 928);
$l17 = $t693;
$t694 = __loadI328U($l11 + 968);
$l36 = $t694;
$t695 = __loadI328U($l11 + 944);
$l46 = $t695;
$t696 = __loadI328U($l11 + 920);
$l84 = $t696;
F1467::run(($l11 + 8312) & 0xFFFFFFFF, $l84);
F1467::run(($l11 + 8288) & 0xFFFFFFFF, $l46);
__storeI328((($l49 + $l9) & 0xFFFFFFFF), $l36);
$t697 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t698 = $t697;
if ($t698) { break 6; }
F1468::run(($l11 + 240) & 0xFFFFFFFF, $l84, $l17, $l15, $l21, $l24);
$t699 = !__ltu64($l35, $l107);
if ($t699) { break 3; }
$t700 = __loadF64($l11 + 248);
$t701 = __loadI64($l11 + 240);
$l15 = (($t701 === 0)) ? (0.0) : $t700;
__storeF64((($l58 + $l6) & 0xFFFFFFFF), $l15);
F1468::run(($l11 + 224) & 0xFFFFFFFF, $l46, $l4, $l18, $l21, $l24);
$t702 = __loadI64($l11 + 232);
$l47 = $t702;
$t703 = __loadI64($l11 + 224);
$l59 = $t703;
$t704 = $l36 & 1;
if ($t704) { break 2; }
$t705 = ($l59 !== 1);
if ($t705) { break 5; }
$t706 = F152::run($l15, \unpack('e', \pack('q', $l47))[1]);
__storeF64((($l87 + $l6) & 0xFFFFFFFF), $t706);
break 6;
} while (false);
do {
$t707 = __loadI64($l11 + 22200);
$t708 = ($t707 === 0);
if ($t708) { break 1; }
F85::run($l68);
} while (false);
do {
$t709 = ($l39 === 0);
if ($t709) { break 1; }
F85::run($l37);
} while (false);
$l104 = 0;
$l100 = 0;
$l37 = 0;
$l102 = 0;
do {
$t710 = $l111;
if ($t710) { break 1; }
$t711 = F270::run($l61, 8, 1731748763);
$l37 = ($t711 & 0xFFFFFFFF);
$t712 = F270::run($l61, 8, 1731748763);
$l100 = ($t712 & 0xFFFFFFFF);
$t713 = F270::run($l61, 8, 1731748763);
$l102 = ($t713 & 0xFFFFFFFF);
} while (false);
$l62 = 0;
$l86 = 0;
$l113 = 0;
$l79 = 0;
do {
$t714 = $l110;
if ($t714) { break 1; }
$t715 = F270::run($l75, 8, 1731748763);
$l113 = ($t715 & 0xFFFFFFFF);
$t716 = F270::run($l75, 8, 1731748763);
$l104 = ($t716 & 0xFFFFFFFF);
$t717 = F270::run($l75, 8, 1731748763);
$l79 = ($t717 & 0xFFFFFFFF);
$l86 = $l75;
} while (false);
$t718 = __loadI32($l11 + 11976);
$l103 = $t718;
$t719 = __loadI32($l11 + 12536);
$l46 = $t719;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l35 = $l62;
$t720 = ($l35 === $l86);
if ($t720) { break 1; }
do {
$t721 = ($l35 === $l75);
if ($t721) { break 1; }
do {
$t722 = ($l35 === $l105);
if ($t722) { break 1; }
$l62 = __add64($l35, 1);
$l6 = ($l35 & 0xFFFFFFFF);
$l9 = ($l46 + (__mul32($l6, 56))) & 0xFFFFFFFF;
$t723 = __loadI328U($l9 + 49);
$l93 = $t723;
$t724 = __loadI328U($l9 + 48);
$l57 = $t724;
$t725 = __loadI32($l9 + 44);
$l44 = $t725;
$t726 = __loadI32($l9 + 40);
$l84 = $t726;
$t727 = __loadI64($l9 + 32);
$l47 = $t727;
$t728 = __loadI64($l9 + 24);
$l59 = $t728;
$l36 = ($l103 + (__mul32($l6, 112))) & 0xFFFFFFFF;
$t729 = __loadI328U($l36);
$t730 = ($t729 === 0);
if ($t730) { continue 6; }
$t731 = __loadI64($l1 + 2136);
$t732 = __loadI32($l36 + 96);
$l9 = $t732;
$t733 = !__ltu64($l9, $t731);
if ($t733) { break 4; }
$t734 = __loadI32($l1 + 2128);
$l9 = ($t734 + (__mul32($l9, 96))) & 0xFFFFFFFF;
$t735 = __loadF64($l9 + 80);
$l15 = $t735;
$t736 = __loadF64($l9 + 64);
$l17 = $t736;
$t737 = __loadF64($l9 + 48);
$l18 = $t737;
$t738 = __loadF64($l9 + 32);
$l26 = $t738;
$l6 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$l68 = ($l104 + $l6) & 0xFFFFFFFF;
$t739 = __loadF64($l36 + 32);
$t740 = __loadF64($l9);
$l71 = $t740;
$t741 = __loadF64($l9 + 16);
$l114 = $t741;
$l4 = ($t739 + $l71) + $l114;
__storeF64($l68, $l4);
$l36 = 1;
$t742 = __ltu64($l47, 2);
if ($t742) { break 5; }
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t743 = ($l47 === $l35);
if ($t743) { break 6; }
do {
do {
$l56 = __add64($l59, $l35);
$t744 = __ltu64($l56, $l59);
if ($t744) { break 1; }
$t745 = !__ltu64($l56, $l61);
if ($t745) { break 2; }
$t746 = __loadI328U((($l60 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t747 = ($t746 === 0);
if ($t747) { break 2; }
$l36 = 0;
break 8;
} while (false);
F45::run(865874381, 2660);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
F48::run(865874381, 2618);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2614);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l90 = $l21 ^ 1;
$l115 = ($l1 + 1752) & 0xFFFFFFFF;
$l68 = ($l1 + 2000) & 0xFFFFFFFF;
$l35 = 0;
$t748 = __loadI32($l11 + 8288);
$l106 = $t748;
$t749 = __loadI64($l11 + 8296);
$l95 = $t749;
$t750 = __loadI32($l11 + 8312);
$l36 = $t750;
$t751 = __loadI64($l11 + 8320);
$l67 = $t751;
$t752 = __loadI64($l11 + 12544);
$l62 = $t752;
$l116 = (int)((($l31 & 255) === 7));
$l9 = 0;
$l6 = $l103;
$l57 = $l113;
$l44 = $l79;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t753 = ($l62 !== $l35);
if ($t753) { break 1; }
$l35 = 0;
$l9 = 0;
$l6 = 0;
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
do {
do {
do {
do {
do {
do {
$t754 = ($l61 === $l35);
if ($t754) { break 1; }
$l57 = ($l7 + $l9) & 0xFFFFFFFF;
$t755 = __loadI328U($l57);
$t756 = $t755;
if ($t756) { break 10; }
$t757 = __loadF64((($l100 + $l6) & 0xFFFFFFFF));
$l4 = $t757;
do {
$t758 = __loadF64((($l37 + $l6) & 0xFFFFFFFF));
$l15 = $t758;
$t759 = ($l15 > (0.0));
if ($t759) { break 1; }
$t760 = (((int)(($l4 > (0.0)))) === 0);
if ($t760) { break 11; }
} while (false);
$t761 = !__ltu64($l35, $l67);
if ($t761) { break 6; }
$t762 = __loadI328U((($l36 + $l9) & 0xFFFFFFFF));
$t763 = F1469::run($t762, $l21);
$t764 = (($t763 & 1) === 0);
if ($t764) { break 9; }
$t765 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t766 = ($t765 !== 1);
if ($t766) { break 2; }
break 7;
} while (false);
do {
$t767 = $l111;
if ($t767) { break 1; }
F85::run($l102);
F85::run($l100);
} while (false);
$t768 = __loadI64($l11 + 11984);
$l83 = $t768;
$l98 = 0;
break 2;
} while (false);
$t769 = !__ltu64($l35, $l107);
if ($t769) { break 3; }
$t770 = __loadI328U((($l99 + $l9) & 0xFFFFFFFF));
$t771 = $t770;
if ($t771) { break 5; }
$t772 = !__ltu64($l35, $l95);
if ($t772) { break 2; }
do {
do {
$t773 = __loadI328U((($l106 + $l9) & 0xFFFFFFFF));
$l44 = $t773;
$t774 = ((int)(($l44 === 1))) | ($l21 ^ 1);
if ($t774) { break 1; }
$t775 = (($l44 & 6) !== 2);
if ($t775) { break 7; }
break 2;
} while (false);
$t776 = ($l44 !== 1);
if ($t776) { break 6; }
} while (false);
$t777 = __loadF64((($l102 + $l6) & 0xFFFFFFFF));
$t778 = __loadF64((($l87 + $l6) & 0xFFFFFFFF));
$t779 = F157::run($l15 + $t777, $t778);
$l17 = $t779;
break 6;
} while (false);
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
$l105 = $l98;
$t780 = ($l105 === $l62);
if ($t780) { break 1; }
$l98 = __add64($l105, 1);
$l44 = ($l105 & 0xFFFFFFFF);
$l9 = ($l46 + (__mul32($l44, 56))) & 0xFFFFFFFF;
$t781 = __loadI328U($l9 + 49);
$l57 = $t781;
$t782 = __loadI32($l9 + 44);
$l6 = $t782;
$t783 = __loadI64($l9 + 32);
$l47 = $t783;
$t784 = __loadI64($l9 + 24);
$l59 = $t784;
$t785 = __loadI64($l9 + 16);
$l81 = $t785;
$t786 = __loadI328U($l9 + 48);
$t787 = $t786 & 1;
if ($t787) { continue 18; }
$t788 = $l57 & 1;
if ($t788) { continue 18; }
$t789 = __loadI64($l1 + 264);
$t790 = !__ltu64($l6, $t789);
if ($t790) { break 16; }
$t791 = __loadI32($l1 + 256);
$l9 = ($t791 + (__mul32($l6, 3128))) & 0xFFFFFFFF;
$t792 = __loadI328U($l9 + 3035);
$t793 = (($t792 & 30) !== 6);
if ($t793) { continue 18; }
$t794 = __loadI328U($l9 + 3078);
$t795 = ($t794 !== 1);
if ($t795) { continue 18; }
$l35 = 0;
__storeI64($l11 + 8208, 0);
__storeI64($l11 + 8200, 0);
__storeI64($l11 + 8192, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t796 = ($l47 === $l35);
if ($t796) { break 2; }
$l56 = __add64($l59, $l35);
$t797 = __ltu64($l56, $l59);
if ($t797) { break 17; }
do {
$t798 = !__ltu64($l56, $l61);
if ($t798) { break 1; }
$t799 = __loadI328U((($l7 + (($l56 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t800 = $t799;
if ($t800) { break 1; }
F753::run(($l11 + 8192) & 0xFFFFFFFF, $l56);
} while (false);
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
do {
$t801 = __loadI64($l11 + 8200);
$l59 = $t801;
$t802 = ($l59 !== 0);
if ($t802) { break 1; }
$t803 = __loadI64($l11 + 8208);
$t804 = ($t803 === 0);
if ($t804) { continue 19; }
break 18;
} while (false);
$t805 = !__ltu64($l105, $l83);
if ($t805) { break 14; }
do {
$l57 = ($l103 + (__mul32($l44, 112))) & 0xFFFFFFFF;
$t806 = __loadI328U($l57);
$t807 = $t806;
if ($t807) { break 1; }
$t808 = __loadI64($l11 + 8208);
$t809 = (((int)(($t808 === 0))) === 0);
if ($t809) { break 18; }
continue 19;
} while (false);
$t810 = __loadI64($l1 + 2136);
$t811 = __loadI32($l57 + 96);
$l6 = $t811;
$t812 = !__ltu64($l6, $t810);
if ($t812) { break 2; }
$t813 = __loadI32($l1 + 2128);
$l6 = ($t813 + (__mul32($l6, 96))) & 0xFFFFFFFF;
$t814 = __loadF64($l6 + 80);
$l15 = $t814;
$t815 = __loadF64($l6 + 16);
$l17 = $t815;
$t816 = __loadF64($l6 + 64);
$l18 = $t816;
$t817 = __loadF64($l6);
$l26 = $t817;
$l4 = $l27;
do {
$t818 = __loadI328U($l9 + 3075);
$t819 = ($t818 === 0);
if ($t819) { break 1; }
$t820 = __loadF64($l9 + 2872);
$l4 = $t820;
} while (false);
$l15 = $l17 + $l15;
$t821 = __loadF64($l6 + 48);
$l17 = $t821;
$l18 = $l26 + $l18;
$t822 = __loadF64($l6 + 32);
$l26 = $t822;
$l4 = $l27 - $l4;
do {
$t823 = __loadI328U($l9 + 3077);
$t824 = $t823;
if ($t824) { break 1; }
$t825 = __loadI64($l9 + 2056);
$l81 = $t825;
} while (false);
$l17 = $l17 + $l15;
$l18 = $l26 + $l18;
$l15 = $l4 * (0.5);
$l38 = (__ltu64(1, $l81)) ? $l81 : 1;
$l81 = __add64($l59, -1);
$t826 = __loadI64($l57 + 48);
$l56 = $t826;
$l35 = 0;
$t827 = __loadI32($l11 + 8192);
$l84 = $t827;
$l105 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ((__mul32((($l35 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t828 = ($l56 === $l35);
if ($t828) { break 1; }
$t829 = __loadI64($l1 + 264);
$t830 = __loadI32($l57 + 40);
$l44 = $t830;
$t831 = __loadI32((($l44 + $l9) & 0xFFFFFFFF));
$l6 = $t831;
$t832 = __ltu64($l6, $t829);
if ($t832) { break 2; }
F48::run(865874381, 3296);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t833 = __loadI64($l11 + 8208);
$t834 = ($t833 === 0);
if ($t834) { continue 21; }
break 20;
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 104) & 0xFFFFFFFF;
$t835 = __loadI32($l1 + 256);
$l6 = ($t835 + (__mul32($l6, 3128))) & 0xFFFFFFFF;
$t836 = __loadI328U($l6 + 3036);
$t837 = (($t836 & 6) === 2);
if ($t837) { continue 1; }
break;
}
$l9 = ((($l44 + $l9) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
$t838 = __loadI32((($l9 + 88) & 0xFFFFFFFF));
F111::run(($l11 + 920) & 0xFFFFFFFF, $t838, $l68);
$t839 = __loadF64($l9 + 24);
$l4 = $t839;
$t840 = __loadF64($l11 + 920);
$l26 = $t840;
$t841 = __loadF64($l11 + 936);
$l71 = $t841;
do {
do {
$t842 = __loadI32($l6 + 584);
$l9 = $t842;
$t843 = (__s32($l9) < __s32(1));
if ($t843) { break 1; }
$l47 = (($l9 + 4294967295) & 0xFFFFFFFF);
break 2;
} while (false);
$l47 = __divu64($l105, $l38);
} while (false);
$l47 = (__ltu64($l81, $l47)) ? $l81 : $l47;
$t844 = !__ltu64($l47, $l59);
if ($t844) { break 14; }
$l4 = ($l4 + $l26) + $l71;
$l9 = (int)(($l47 === 0));
$l4 = ($l9) ? ($l18 + $l4) : $l4;
$l92 = __add64($l47, 1);
$l4 = (($l92 === $l59)) ? ($l17 + $l4) : $l4;
$l4 = ($l9) ? $l4 : ($l4 - $l15);
$t845 = F152::run(0.0, (__ltu64($l92, $l59)) ? ($l4 - $l15) : $l4);
$l4 = $t845;
$t846 = __loadI64((($l84 + (((($l47 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t846;
$t847 = !__ltu64($l47, $l67);
if ($t847) { break 13; }
$t848 = !__ltu64($l47, $l95);
if ($t848) { break 12; }
$l9 = ($l47 & 0xFFFFFFFF);
$t849 = __loadI328U((($l106 + $l9) & 0xFFFFFFFF));
$l6 = $t849;
do {
$t850 = __loadI328U((($l36 + $l9) & 0xFFFFFFFF));
$l44 = $t850;
$t851 = F1469::run($l44, $l21);
$t852 = (($t851 & 1) === 0);
if ($t852) { break 1; }
$l26 = $l4;
do {
$t853 = $l44 & 255;
if ($t853) { break 1; }
$t854 = !__ltu64($l47, $l61);
if ($t854) { break 13; }
$l26 = $l4;
$t855 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t856 = $t855;
if ($t856) { break 1; }
$t857 = !__ltu64($l47, $l107);
if ($t857) { break 12; }
$l26 = $l4;
$t858 = __loadI328U((($l99 + $l9) & 0xFFFFFFFF));
$t859 = $t858;
if ($t859) { break 1; }
do {
do {
$l44 = $l6 & 255;
$t860 = ((int)(($l44 === 1))) | ($l21 ^ 1);
if ($t860) { break 1; }
$l26 = $l4;
$t861 = (($l6 & 6) === 2);
if ($t861) { break 2; }
break 3;
} while (false);
$l26 = $l4;
$t862 = ($l44 !== 1);
if ($t862) { break 2; }
} while (false);
$t863 = __loadF64((($l87 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t864 = F157::run($l4, $t863);
$l26 = $t864;
} while (false);
$t865 = !__ltu64($l47, $l107);
if ($t865) { break 10; }
$l44 = ($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t866 = __loadF64($l44);
$t867 = F152::run($t866, $l26);
__storeF64($l44, $t867);
} while (false);
$t868 = !__ltu64($l47, $l61);
if ($t868) { break 8; }
$l105 = __add64($l105, 1);
do {
do {
$t869 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t870 = $t869;
if ($t870) { break 1; }
$t871 = F1469::run($l6, $l21);
$t872 = (($t871 & 1) === 0);
if ($t872) { continue 3; }
break 2;
} while (false);
$t873 = __loadF64((($l40 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t874 = F157::run($l4, $t873);
$l4 = $t874;
} while (false);
$t875 = !__ltu64($l47, $l107);
if ($t875) { break 7; }
$l6 = ($l87 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$l9 = ($l99 + $l9) & 0xFFFFFFFF;
$t876 = __loadI328U($l9);
$t877 = $t876;
if ($t877) { break 1; }
$t878 = __loadF64($l6);
$t879 = F152::run($t878, $l4);
__storeF64($l6, $t879);
continue 2;
} while (false);
__storeF64($l6, $l4);
__storeI328($l9, 0);
continue 1;
}
} while (false);
$l9 = 0;
$l103 = 0;
do {
$t880 = $l111;
if ($t880) { break 1; }
$t881 = F270::run($l61, 1, 1731748763);
$l103 = ($t881 & 0xFFFFFFFF);
} while (false);
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t882 = ($l61 === $l35);
if ($t882) { break 2; }
$l6 = 0;
do {
$t883 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t884 = $t883;
if ($t884) { break 1; }
$t885 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t886 = $t885;
if ($t886) { break 1; }
$t887 = !__ltu64($l35, $l107);
if ($t887) { break 7; }
$t888 = __loadI328U((($l99 + $l9) & 0xFFFFFFFF));
$t889 = $t888;
if ($t889) { break 1; }
$t890 = !__ltu64($l35, $l95);
if ($t890) { break 6; }
$t891 = __loadI328U((($l106 + $l9) & 0xFFFFFFFF));
$l57 = $t891;
$l6 = (int)(($l57 === 1));
$t892 = $l6 | $l90;
if ($t892) { break 1; }
$l6 = (int)((($l57 & 6) === 2));
} while (false);
__storeI328((($l103 + $l9) & 0xFFFFFFFF), $l6);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l35 = 0;
__storeI64($l11 + 8184, 0);
__storeI64($l11 + 8176, 0);
__storeI64($l11 + 8168, 0);
$l9 = ($l46 + 49) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t893 = ($l62 === $l35);
if ($t893) { break 2; }
do {
$t894 = __loadI64((($l9 + 4294967279) & 0xFFFFFFFF));
$t895 = __ltu64($t894, 2);
if ($t895) { break 1; }
do {
$t896 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$t897 = $t896 & 1;
if ($t897) { break 1; }
$t898 = __loadI328U($l9);
$t899 = $t898 & 1;
if ($t899) { break 1; }
$t900 = __loadI64($l1 + 264);
$t901 = __loadI32((($l9 + 4294967291) & 0xFFFFFFFF));
$l6 = $t901;
$t902 = !__ltu64($l6, $t900);
if ($t902) { break 6; }
$t903 = __loadI32($l1 + 256);
$l6 = ($t903 + (__mul32($l6, 3128))) & 0xFFFFFFFF;
$t904 = __loadI328U($l6 + 3035);
$t905 = (($t904 & 30) !== 6);
if ($t905) { break 1; }
$t906 = __loadI328U($l6 + 3078);
$t907 = $t906;
if ($t907) { break 2; }
} while (false);
F753::run(($l11 + 8168) & 0xFFFFFFFF, $l35);
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t908 = __loadI64($l11 + 8176);
$l92 = $t908;
$l98 = (__ltu64(1, $l92)) ? $l92 : 1;
$t909 = __loadI32($l11 + 12536);
$l6 = $t909;
$t910 = __loadI32($l11 + 8168);
$l44 = $t910;
$l46 = $l44;
$l35 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t911 = ($l35 !== $l98);
if ($t911) { break 1; }
$l117 = (int)(($l107 === 0));
$l102 = ($l117) ? 1298368 : $l58;
$l100 = ($l117) ? 1298368 : $l99;
$l96 = ($l117) ? 1298368 : $l87;
$l118 = ($l111) ? 1298368 : $l7;
$l116 = ($l111) ? 1298368 : $l40;
$l119 = ($l111) ? 1298368 : $l49;
$l90 = ($l111) ? 1298368 : $l112;
$l33 = ($l111) ? 1298368 : $l103;
$l105 = 0;
$t912 = __loadI32($l11 + 11976);
$l101 = $t912;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t913 = ($l105 === $l92);
if ($t913) { break 1; }
$t914 = __loadI64((($l44 + (((($l105 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l98 = $t914;
$t915 = __ltu64($l98, $l62);
if ($t915) { break 2; }
F48::run(865874381, 3662);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t916 = __loadI64($l11 + 8184);
$t917 = ($t916 === 0);
if ($t917) { break 1; }
F85::run($l44);
} while (false);
do {
$t918 = $l111;
if ($t918) { break 1; }
F85::run($l103);
} while (false);
do {
$l9 = (int)(($l86 === 0));
$t919 = $l9;
if ($t919) { break 1; }
F85::run($l79);
} while (false);
$t920 = ($l111 === 0);
if ($t920) { break 3; }
$l44 = 1298368;
break 4;
} while (false);
$t921 = !__ltu64($l98, $l83);
if ($t921) { break 4; }
$l105 = __add64($l105, 1);
$l84 = ($l98 & 0xFFFFFFFF);
$l9 = ($l6 + (__mul32($l84, 56))) & 0xFFFFFFFF;
$t922 = __loadI64($l9 + 32);
$l47 = $t922;
$t923 = __loadI64($l9 + 24);
$l35 = $t923;
$l9 = ($l101 + (__mul32($l84, 112))) & 0xFFFFFFFF;
$t924 = __loadI328U($l9);
$t925 = ($t924 === 0);
if ($t925) { continue 1; }
$t926 = __loadI32((($l9 + 96) & 0xFFFFFFFF));
F111::run(($l11 + 920) & 0xFFFFFFFF, $t926, $l68);
$l56 = 0;
__storeI64($l11 + 8144, 0);
__storeI64($l11 + 8152, 0);
__storeI64($l11 + 8160, 0);
$t927 = __loadF64($l9 + 32);
$t928 = __loadF64($l11 + 920);
$t929 = __loadF64($l11 + 936);
$l17 = ($t927 + $t928) + $t929;
$l4 = 0.0;
$l46 = 0;
$l81 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t930 = ($l47 === $l56);
if ($t930) { break 2; }
$l59 = __add64($l35, $l56);
$t931 = __ltu64($l59, $l35);
if ($t931) { break 7; }
$l56 = __add64($l56, 1);
$t932 = !__ltu64($l59, $l61);
if ($t932) { continue 1; }
$l9 = ($l59 & 0xFFFFFFFF);
$t933 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t934 = $t933;
if ($t934) { continue 1; }
$t935 = !__ltu64($l59, $l107);
if ($t935) { break 8; }
$l81 = __add64($l81, 1);
$t936 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$l46 = $t936 | $l46;
$t937 = __loadF64((($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t937;
do {
$t938 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t939 = $t938;
if ($t939) { break 1; }
$t940 = !__ltu64($l59, $l95);
if ($t940) { break 10; }
$t941 = __loadI328U((($l106 + $l9) & 0xFFFFFFFF));
$t942 = F1469::run($t941, $l21);
$t943 = (($t942 & 1) === 0);
if ($t943) { continue 2; }
} while (false);
F753::run(($l11 + 8144) & 0xFFFFFFFF, $l59);
continue 1;
}
} while (false);
$l56 = 0;
__storeI64($l11 + 8136, 0);
__storeI64($l11 + 8128, 0);
__storeI64($l11 + 8120, 0);
$l18 = (__ltu64(1, $l81)) ? ($l27 * (__u64tof((__add64($l81, -1))))) : (0.0);
$l93 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t944 = ($l47 === $l56);
if ($t944) { break 2; }
$l59 = __add64($l35, $l56);
$t945 = __ltu64($l59, $l35);
if ($t945) { break 10; }
$l56 = __add64($l56, 1);
$t946 = !__ltu64($l59, $l61);
if ($t946) { continue 1; }
$l9 = ($l59 & 0xFFFFFFFF);
$t947 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t948 = $t947;
if ($t948) { continue 1; }
$t949 = !__ltu64($l59, $l67);
if ($t949) { break 11; }
$l57 = ($l36 + $l9) & 0xFFFFFFFF;
$t950 = __loadI328U($l57);
$t951 = F1469::run($t950, $l21);
$t952 = (($t951 & 1) === 0);
if ($t952) { continue 1; }
$t953 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$t954 = (($l46 & 1) !== $t953);
if ($t954) { continue 1; }
F753::run(($l11 + 8120) & 0xFFFFFFFF, $l59);
$t955 = __loadI328U($l57);
$l93 = ((int)(($t955 === 0))) & $l93;
continue 1;
}
} while (false);
$l15 = $l17;
do {
$t956 = (($l93 & 1) === 0);
if ($t956) { break 1; }
$t957 = !__ltu64($l98, $l86);
if ($t957) { break 11; }
$t958 = __loadF64((($l79 + (($l84 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t958;
} while (false);
$t959 = __loadI32($l11 + 8120);
$l9 = $t959;
$t960 = __loadI64($l11 + 8128);
$l56 = $t960;
F1461::run($l58, $l107, (($l56 === 0)) ? 1298368 : $l9, $l56, $l96, $l107, $l100, $l107, $l33, $l61, $l90, $l61, ($l15 - $l4) - $l18, $l46 ^ 1, $l46);
do {
$t961 = __loadI64($l11 + 8136);
$t962 = ($t961 === 0);
if ($t962) { break 1; }
F85::run($l9);
} while (false);
do {
do {
do {
do {
do {
$t963 = $l46 & 1;
if ($t963) { break 1; }
$t964 = __loadI64($l11 + 8152);
$l56 = $t964;
$t965 = ($l56 === 0);
if ($t965) { break 2; }
$t966 = __loadI32($l11 + 8144);
$l9 = $t966;
F1462::run($l87, $l107, $l99, $l107, $l102, $l107, $l119, $l61, $l116, $l61, $l118, $l61, $l9, $l56, $l35, $l47, $l18, $l17);
$t967 = __loadI64($l11 + 8160);
$t968 = (((int)(($t967 === 0))) === 0);
if ($t968) { break 4; }
break 5;
} while (false);
$t969 = __loadI64($l11 + 8160);
$t970 = (((int)(($t969 === 0))) === 0);
if ($t970) { break 2; }
break 4;
} while (false);
$t971 = __loadI64($l11 + 8160);
$t972 = ($t971 === 0);
if ($t972) { break 3; }
} while (false);
$t973 = __loadI32($l11 + 8144);
$l9 = $t973;
} while (false);
F85::run($l9);
} while (false);
$l56 = __add64($l35, $l47);
$t974 = __ltu64($l56, $l35);
if ($t974) { break 11; }
F1458::run($l87, $l107, $l100, $l107, $l102, $l107, $l118, $l61, $l35, $l56);
continue 1;
}
} while (false);
F85::run($l40);
$l44 = $l60;
} while (false);
F954::run($l87, $l107, $l99, $l107, $l102, $l107, $l44, $l61, $l118, $l61);
$l71 = __u64tof((__add64($l77, -1)));
$l17 = (__ltu64(1, $l77)) ? ($l27 * $l71) : (0.0);
do {
do {
$t975 = ($l23 === 0);
if ($t975) { break 1; }
__storeI64($l11 + 8112, $l107);
__storeI64($l11 + 8104, $l107);
$l36 = 0;
__storeI32($l11 + 8100, 0);
__storeI32($l11 + 8096, $l58);
F1470::run(($l11 + 8096) & 0xFFFFFFFF);
$l35 = 0;
$l9 = $l7;
$l46 = $l60;
$l57 = $l99;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t976 = ($l61 === $l35);
if ($t976) { break 3; }
do {
$t977 = __loadI328U($l9);
$t978 = $t977;
if ($t978) { break 1; }
$t979 = __loadI328U($l46);
$t980 = $t979;
if ($t980) { break 1; }
$t981 = !__ltu64($l35, $l107);
if ($t981) { break 13; }
$t982 = __loadI328U($l57);
$t983 = $t982;
if ($t983) { break 1; }
$t984 = __loadF64((($l87 + $l36) & 0xFFFFFFFF));
$l4 = $t984;
$l84 = ($l58 + $l36) & 0xFFFFFFFF;
$t985 = __loadF64($l84);
$t986 = (((int)(($l4 > $t985))) === 0);
if ($t986) { break 1; }
__storeF64($l84, $l4);
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l46 = ($l46 + 1) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l36 = ($l36 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t987 = $l9;
if ($t987) { break 1; }
F85::run($l104);
} while (false);
$l15 = 0.0;
$t988 = $l117;
if ($t988) { break 13; }
break 12;
} while (false);
$l35 = 0;
$t989 = ($l107 === 0);
if ($t989) { break 10; }
F85::run($l99);
break 10;
} while (false);
F48::run(865874381, 3667);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 3701);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3725);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 3770);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3788);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3815);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 3875);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3930);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0.0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t990 = ($l61 === $l35);
if ($t990) { break 2; }
$l56 = __add64($l35, 1);
do {
do {
$t991 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t992 = $t991;
if ($t992) { break 1; }
$t993 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$t994 = $t993;
if ($t994) { break 2; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = $l56;
continue 2;
} while (false);
break;
}
$t995 = !__ltu64($l35, $l107);
if ($t995) { break 3; }
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t996 = __loadF64((($l58 + $l9) & 0xFFFFFFFF));
$t997 = __loadF64((($l112 + $l9) & 0xFFFFFFFF));
$t998 = F152::run(1.0, $t997);
$t999 = F152::run($l18, __fdiv($t996, $t998));
$l18 = $t999;
$l35 = $l56;
continue 2;
} while (false);
break;
}
$l35 = 0;
$t1000 = __loadI64($l11 + 12544);
$l67 = $t1000;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l105 = (__ltu64($l67, $l35)) ? $l35 : $l67;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1001 = ($l35 === $l67);
if ($t1001) { break 1; }
$t1002 = ($l35 !== $l86);
if ($t1002) { break 2; }
F48::run(865874381, 3982);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = 0;
$t1003 = ($l86 === 0);
if ($t1003) { break 5; }
F85::run($l104);
break 5;
} while (false);
do {
$t1004 = ($l35 === $l105);
if ($t1004) { break 1; }
$l62 = __add64($l35, 1);
$l9 = ($l35 & 0xFFFFFFFF);
$t1005 = __loadF64((($l104 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t1005;
$l9 = ($l6 + (__mul32($l9, 56))) & 0xFFFFFFFF;
$t1006 = __loadI64((($l9 + 32) & 0xFFFFFFFF));
$l47 = $t1006;
$l15 = 0.0;
$l59 = 0;
$l9 = ($l9 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l35 = $l59;
$t1007 = ($l47 === $l35);
if ($t1007) { break 1; }
$t1008 = __loadI64($l9);
$l59 = $t1008;
$l56 = __add64($l59, $l35);
$t1009 = __ltu64($l56, $l59);
if ($t1009) { break 2; }
$l59 = __add64($l35, 1);
$t1010 = !__ltu64($l56, $l61);
if ($t1010) { continue 4; }
$l46 = ($l56 & 0xFFFFFFFF);
$t1011 = __loadI328U((($l7 + $l46) & 0xFFFFFFFF));
$t1012 = $t1011;
if ($t1012) { continue 4; }
$l4 = (($l35 === 0)) ? $l4 : ($l4 - $l27);
do {
$t1013 = __loadI328U((($l60 + $l46) & 0xFFFFFFFF));
$t1014 = ($t1013 === 0);
if ($t1014) { break 1; }
$t1015 = __loadF64((($l112 + (($l46 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $l15 + $t1015;
continue 5;
} while (false);
$t1016 = __ltu64($l56, $l107);
if ($t1016) { break 3; }
F48::run(865874381, 4037);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = $l62;
$t1017 = (((int)(($l15 > (0.0)))) === 0);
if ($t1017) { continue 5; }
$t1018 = F152::run(1.0, $l15);
$t1019 = F152::run($l18, __fdiv($l4, $t1018));
$l18 = $t1019;
$l35 = $l62;
continue 6;
} while (false);
F45::run(865874381, 3995);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1020 = __loadF64((($l58 + (($l46 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 - $t1020;
continue 1;
}
} while (false);
break;
}
break;
}
F48::run(865874381, 3990);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3968);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l46 = 0;
$l9 = $l7;
$l6 = $l60;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1021 = ($l61 !== $l35);
if ($t1021) { break 1; }
$l35 = 0;
$l15 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6;
$l56 = $l35;
$t1022 = ($l61 === $l56);
if ($t1022) { break 5; }
$l6 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = __add64($l56, 1);
$t1023 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1024 = $t1023;
if ($t1024) { continue 1; }
break;
}
$t1025 = !__ltu64($l56, $l107);
if ($t1025) { break 6; }
$t1026 = __loadF64((($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $l15 + $t1026;
continue 1;
}
} while (false);
do {
$t1027 = __loadI328U($l9);
$t1028 = $t1027;
if ($t1028) { break 1; }
$t1029 = __loadI328U($l6);
$t1030 = ($t1029 !== 1);
if ($t1030) { break 1; }
$t1031 = !__ltu64($l35, $l107);
if ($t1031) { break 4; }
$l36 = ($l58 + $l46) & 0xFFFFFFFF;
$t1032 = __loadF64($l36);
$t1033 = __loadF64((($l112 + $l46) & 0xFFFFFFFF));
$t1034 = F152::run($t1032, $l18 * $t1033);
__storeF64($l36, $t1034);
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l46 = ($l46 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t1035 = __loadI64($l1 + 264);
$t1036 = !__ltu64($l13, $t1035);
if ($t1036) { break 3; }
$t1037 = __loadI32($l1 + 256);
$t1038 = __loadF64($l11 + 22528);
$t1039 = __loadF64($l11 + 22544);
$t1040 = __loadF64($l11 + 22496);
$t1041 = __loadF64($l11 + 22512);
$t1042 = F1066::run(($t1037 + (__mul32($l12, 3128))) & 0xFFFFFFFF, $l15, $l5, $t1038, $t1039, $t1040, $t1041);
$l120 = $t1042;
do {
$t1043 = ($l25 === 0);
if ($t1043) { break 1; }
$t1044 = F152::run($l120, $l15);
$l120 = $t1044;
} while (false);
$l35 = 0;
$l9 = $l60;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1045 = ($l61 !== $l35);
if ($t1045) { break 1; }
$l56 = $l61;
break 3;
} while (false);
$l35 = __add64($l35, 1);
$t1046 = __loadI328U($l9);
$l6 = $t1046;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t1047 = ($l6 !== 1);
if ($t1047) { continue 1; }
break;
}
$l56 = __add64($l35, -1);
} while (false);
$l4 = 0.0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1048 = ($l61 === $l35);
if ($t1048) { break 2; }
$l35 = __add64($l35, 1);
do {
do {
$t1049 = __loadI328U((($l60 + $l9) & 0xFFFFFFFF));
$t1050 = ($t1049 !== 1);
if ($t1050) { break 1; }
$t1051 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1052 = ($t1051 !== 1);
if ($t1052) { break 2; }
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t1053 = __loadF64((($l112 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t1053;
continue 2;
} while (false);
break;
}
$l9 = (int)(__ltu64($l56, $l61));
do {
do {
do {
$t1054 = ((\abs(($l120 - $l15))) > (0.01));
if ($t1054) { break 1; }
$t1055 = (($l9 & ((int)(($l4 < (1.0))))) === 0);
if ($t1055) { break 2; }
} while (false);
$t1056 = ($l9 === 0);
if ($t1056) { break 2; }
do {
$t1057 = $l117;
if ($t1057) { break 1; }
F85::run($l58);
} while (false);
$t1058 = __loadI64($l11 + 8112);
$l95 = $t1058;
$t1059 = __loadI64($l11 + 8104);
$l92 = $t1059;
$t1060 = __loadI32($l11 + 8100);
$l101 = $t1060;
$t1061 = __loadI32($l11 + 8096);
$l58 = $t1061;
break 9;
} while (false);
$t1062 = __loadI64($l11 + 8112);
$t1063 = ($t1062 === 0);
if ($t1063) { break 7; }
$t1064 = __loadI32($l11 + 8096);
$l99 = $t1064;
break 6;
} while (false);
$l101 = 0;
$t1065 = __loadI64($l11 + 8112);
$t1066 = ($t1065 === 0);
if ($t1066) { break 4; }
$t1067 = __loadI6432U($l11 + 8096);
F85::run($t1067);
break 4;
} while (false);
F48::run(865874381, 4071);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4095);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l95 = $l107;
$l92 = $l107;
break 3;
} while (false);
F85::run($l99);
} while (false);
$l101 = 0;
$t1068 = ($l21 === 0);
if ($t1068) { break 2; }
$l95 = $l107;
$l92 = $l107;
$l120 = $l24;
} while (false);
F1463::run($l58, $l92, $l96, $l107, $l44, $l61, $l118, $l61, $l120, $l17);
do {
$t1069 = $l117;
if ($t1069) { break 1; }
F85::run($l87);
} while (false);
F1221::run($l58, $l92, $l44, $l61, $l90, $l61, $l118, $l61, $l120, $l17);
do {
do {
$t1070 = ($l61 !== 0);
if ($t1070) { break 1; }
$l46 = 1;
$t1071 = ($l30 > 1);
if ($t1071) { break 9; }
$t1072 = ($l77 === 0);
if ($t1072) { break 9; }
break 2;
} while (false);
F85::run($l112);
$l46 = 1;
$t1073 = ($l30 > 1);
if ($t1073) { break 6; }
$t1074 = ($l77 === 0);
if ($t1074) { break 6; }
} while (false);
$l35 = 0;
$l59 = 0;
$l4 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l35 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6;
$l56 = $l35;
$t1075 = ($l61 === $l56);
if ($t1075) { break 4; }
$l6 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = __add64($l56, 1);
$t1076 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1077 = $t1076;
if ($t1077) { continue 1; }
break;
}
$t1078 = !__ltu64($l56, $l92);
if ($t1078) { break 4; }
$t1079 = __loadI648U((($l43 + $l9) & 0xFFFFFFFF));
$l59 = __add64($l59, $t1079);
$t1080 = __loadF64((($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $l4 + $t1080;
continue 1;
}
} while (false);
do {
$t1081 = $l111;
if ($t1081) { break 1; }
F85::run($l43);
F85::run($l112);
} while (false);
$l101 = 0;
do {
$t1082 = $l117;
if ($t1082) { break 1; }
$l43 = $l87;
$l95 = $l107;
$l92 = $l107;
$l46 = 0;
$l120 = $l24;
$l121 = $l21;
break 6;
} while (false);
$l95 = 0;
$l92 = 0;
$l46 = 0;
$l120 = $l24;
$l121 = $l21;
break 7;
} while (false);
do {
$t1083 = ($l59 === 0);
if ($t1083) { break 1; }
$t1084 = (((int)((($l4 + (0.01)) < $l120))) === 0);
if ($t1084) { break 1; }
$l4 = __fdiv(($l120 - $l4), (__u64tof($l59)));
$l35 = 0;
$l9 = 0;
$l6 = $l58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1085 = ($l61 === $l35);
if ($t1085) { break 2; }
do {
$t1086 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1087 = $t1086;
if ($t1087) { break 1; }
$t1088 = __loadI328U((($l43 + $l9) & 0xFFFFFFFF));
$t1089 = ($t1088 !== 1);
if ($t1089) { break 1; }
$t1090 = !__ltu64($l35, $l92);
if ($t1090) { break 5; }
$t1091 = __loadF64($l6);
__storeF64($l6, $l4 + $t1091);
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l46 = 1;
$l121 = 1;
$t1092 = $l111;
if ($t1092) { break 6; }
break 4;
} while (false);
F48::run(865874381, 4239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l121 = 1;
} while (false);
F85::run($l43);
break 2;
} while (false);
$l121 = 1;
} while (false);
$l35 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6;
$l56 = $l35;
$t1093 = ($l61 === $l56);
if ($t1093) { break 2; }
$l6 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = __add64($l56, 1);
$t1094 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1095 = $t1094;
if ($t1095) { continue 1; }
break;
}
$t1096 = !__ltu64($l56, $l92);
if ($t1096) { break 3; }
$t1097 = __loadF64((($l58 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $l17 + $t1097;
continue 2;
} while (false);
break;
}
$l18 = 0.0;
$l4 = ($l46) ? ($l120 - $l17) : (0.0);
$t1098 = F152::run(0.0, $l4);
$l26 = $t1098;
do {
do {
do {
do {
do {
$t1099 = ($l30 + 4294967293) & 0xFFFFFFFF;
if ($t1099 === 0) { break 10; } elseif ($t1099 === 1) { break 4; } elseif ($t1099 === 2) { break 10; } elseif ($t1099 === 3) { break 1; } elseif ($t1099 === 4) { break 2; } elseif ($t1099 === 5) { break 3; } elseif ($t1099 === 6) { break 5; } else { break 4; }
} while (false);
$l4 = $l4 * (0.5);
break 9;
} while (false);
$l4 = 0.0;
$t1100 = __ltu64(1, $l77);
if ($t1100) { break 7; }
break 5;
} while (false);
$t1101 = (((int)(($l77 === 0))) === 0);
if ($t1101) { break 5; }
} while (false);
$l4 = 0.0;
break 3;
} while (false);
$l4 = __fdiv($l26, (__u64tof((__add64($l77, 1)))));
$l18 = $l4;
break 5;
} while (false);
F48::run(865874381, 4309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0.0;
break 3;
} while (false);
$l18 = __fdiv($l26, (__u64tof($l77)));
$l4 = $l18 * (0.5);
break 2;
} while (false);
$l18 = __fdiv($l26, $l71);
} while (false);
do {
do {
do {
do {
do {
$t1102 = __loadI64($l1 + 264);
$t1103 = !__ltu64($l13, $t1102);
if ($t1103) { break 1; }
$t1104 = __loadI32($l1 + 3576);
$l44 = $t1104;
$t1105 = __loadI32($l1 + 256);
$t1106 = __loadI328U((((($t1105 + (__mul32($l12, 3128))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$l84 = $t1106;
$l122 = 0;
$l123 = 0;
do {
$t1107 = __loadI64($l11 + 12544);
$l77 = $t1107;
$l124 = (int)(($l77 === 0));
$t1108 = $l124;
if ($t1108) { break 1; }
$t1109 = F270::run($l77, 8, 1731748763);
$l123 = ($t1109 & 0xFFFFFFFF);
} while (false);
$l103 = 0;
do {
$t1110 = $l111;
if ($t1110) { break 1; }
$t1111 = F270::run($l61, 8, 1731748763);
$l122 = ($t1111 & 0xFFFFFFFF);
$t1112 = F270::run($l61, 8, 1731748763);
$l103 = ($t1112 & 0xFFFFFFFF);
} while (false);
$l107 = 0;
__storeI64($l11 + 8088, 0);
__storeI64($l11 + 8080, 0);
__storeI64($l11 + 8072, 0);
$t1113 = __loadI32($l11 + 8288);
$l93 = $t1113;
$t1114 = __loadI64($l11 + 8296);
$l59 = $t1114;
$t1115 = __loadI32($l11 + 12536);
$l100 = $t1115;
$t1116 = __loadI32($l1 + 3580);
$t1117 = ($t1116 !== $l3);
if ($t1117) { break 2; }
$l9 = ($l100 + 49) & 0xFFFFFFFF;
$l35 = $l77;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1118 = ($l35 === 0);
if ($t1118) { break 2; }
do {
$t1119 = __loadI64((($l9 + 4294967279) & 0xFFFFFFFF));
$t1120 = ($t1119 !== 1);
if ($t1120) { break 1; }
$t1121 = __loadI64((($l9 + 4294967271) & 0xFFFFFFFF));
$l56 = $t1121;
$t1122 = !__ltu64($l56, $l61);
if ($t1122) { break 1; }
$l6 = ($l56 & 0xFFFFFFFF);
$t1123 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1124 = $t1123;
if ($t1124) { break 1; }
$t1125 = __loadI328U((($l9 + 4294967295) & 0xFFFFFFFF));
$l46 = $t1125;
$t1126 = __loadI32((($l9 + 4294967291) & 0xFFFFFFFF));
$l36 = $t1126;
$t1127 = __loadI328U($l9);
$l57 = $t1127;
do {
$t1128 = __loadI328U((($l49 + $l6) & 0xFFFFFFFF));
$t1129 = $t1128;
if ($t1129) { break 1; }
$t1130 = !__ltu64($l56, $l59);
if ($t1130) { break 7; }
$t1131 = __loadI328U((($l93 + $l6) & 0xFFFFFFFF));
$t1132 = F1469::run($t1131, $l21);
$t1133 = (($t1132 & 1) === 0);
if ($t1133) { break 2; }
} while (false);
do {
$t1134 = $l46 & 1;
if ($t1134) { break 1; }
$t1135 = $l57 & 1;
if ($t1135) { break 1; }
$t1136 = __loadI64($l1 + 264);
$t1137 = !__ltu64($l36, $t1136);
if ($t1137) { break 8; }
$t1138 = __loadI32($l1 + 256);
$t1139 = __loadI328U((((($t1138 + (__mul32($l36, 3128))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t1140 = $t1139;
if ($t1140) { break 2; }
} while (false);
F753::run(($l11 + 8072) & 0xFFFFFFFF, $l56);
} while (false);
$l35 = __add64($l35, -1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t1141 = __loadI32($l11 + 8072);
$l102 = $t1141;
$t1142 = __loadI64($l11 + 8080);
$l107 = $t1142;
$l104 = (($l107 === 0)) ? 1298368 : $l102;
break 5;
} while (false);
F48::run(865874381, 4384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l104 = 1298368;
$l102 = 0;
break 3;
} while (false);
F48::run(865874381, 4452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4463);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l125 = $l27 + $l18;
$l99 = ((int)(($l84 === 0))) | ((int)(($l44 === $l3)));
$l79 = 0;
$l35 = 0;
$t1143 = __loadI32($l11 + 11952);
$l46 = $t1143;
$t1144 = __loadI64($l11 + 11960);
$l67 = $t1144;
$t1145 = __loadI32($l11 + 11976);
$l6 = $t1145;
$t1146 = __loadI64($l11 + 11984);
$l62 = $t1146;
$t1147 = __loadI32($l11 + 8312);
$l84 = $t1147;
$t1148 = __loadI64($l11 + 8320);
$l47 = $t1148;
$l9 = $l100;
$l36 = $l123;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t1149 = ($l77 === $l35);
if ($t1149) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 8016) & 0xFFFFFFFF, $l9, 56);
$t1150 = __loadI64($l11 + 8048);
$t1151 = ($t1150 !== 1);
if ($t1151) { break 7; }
$t1152 = __loadI64($l11 + 8040);
$l56 = $t1152;
$t1153 = !__ltu64($l56, $l61);
if ($t1153) { break 7; }
$l57 = ($l56 & 0xFFFFFFFF);
$t1154 = __loadI328U((($l7 + $l57) & 0xFFFFFFFF));
$t1155 = $t1154;
if ($t1155) { break 7; }
$t1156 = !__ltu64($l56, $l47);
if ($t1156) { break 3; }
$t1157 = !__ltu64($l56, $l59);
if ($t1157) { break 2; }
$t1158 = __loadI328U((($l84 + $l57) & 0xFFFFFFFF));
$l44 = $t1158;
$t1159 = __loadI328U((($l49 + $l57) & 0xFFFFFFFF));
$t1160 = $t1159;
if ($t1160) { break 6; }
$t1161 = __loadI328U((($l93 + $l57) & 0xFFFFFFFF));
$l87 = $t1161;
$t1162 = F1469::run($l44, $l21);
$t1163 = $t1162 & 1;
if ($t1163) { break 6; }
$t1164 = F1469::run($l87, $l21);
$t1165 = $t1164 & 1;
if ($t1165) { break 6; }
$l106 = (int)((($l87 & 255) === 1));
$t1166 = $l106 | ($l21 ^ 1);
if ($t1166) { break 5; }
$t1167 = (($l87 & 6) !== 2);
if ($t1167) { break 6; }
break 7;
} while (false);
do {
$t1168 = __loadI64($l11 + 8088);
$t1169 = ($t1168 === 0);
if ($t1169) { break 1; }
F85::run($l102);
} while (false);
do {
$t1170 = $l111;
if ($t1170) { break 1; }
F85::run($l49);
} while (false);
do {
$t1171 = __loadI64($l11 + 8304);
$t1172 = ($t1171 === 0);
if ($t1172) { break 1; }
F85::run($l93);
} while (false);
do {
$t1173 = __loadI64($l11 + 8328);
$t1174 = ($t1173 === 0);
if ($t1174) { break 1; }
F85::run($l84);
} while (false);
$t1175 = (($l79 & 1) === 0);
if ($t1175) { break 3; }
$l18 = 0.0;
$l35 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l35 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l6;
do {
$l56 = $l35;
$t1176 = ($l61 !== $l56);
if ($t1176) { break 1; }
$l9 = ($l100 + 24) & 0xFFFFFFFF;
$l56 = 0;
$l35 = $l77;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1177 = ($l35 === 0);
if ($t1177) { break 4; }
$t1178 = __loadI64($l9);
$l59 = $t1178;
$l56 = (__ltu64($l56, $l59)) ? $l59 : $l56;
$l35 = __add64($l35, -1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = __add64($l56, 1);
$t1179 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1180 = $t1179;
if ($t1180) { continue 1; }
break;
}
$t1181 = !__ltu64($l56, $l92);
if ($t1181) { break 3; }
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t1182 = __loadF64((($l58 + $l9) & 0xFFFFFFFF));
$t1183 = __loadF64((($l103 + $l9) & 0xFFFFFFFF));
$t1184 = F152::run($l18 + $t1182, $t1183);
$l18 = $l125 + $t1184;
continue 2;
} while (false);
break;
}
$t1185 = F1471::run($l1, $l3, $l18 - $l125);
$l9 = $t1185 & 255;
$t1186 = ($l9 === 2);
if ($t1186) { break 4; }
$l35 = (($l9 === 1)) ? $l56 : $l61;
$l9 = ($l100 + 24) & 0xFFFFFFFF;
$l6 = $l123;
$l56 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1187 = ($l77 !== $l56);
if ($t1187) { break 1; }
$l56 = $l61;
$l9 = $l103;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1188 = ($l35 === 0);
if ($t1188) { break 7; }
do {
$t1189 = ($l56 === 0);
if ($t1189) { break 1; }
__storeI64($l9, 0);
$l35 = __add64($l35, -1);
$l56 = __add64($l56, -1);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(865874381, 4681);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t1190 = __loadI64($l9);
$t1191 = !__ltu64($t1190, $l35);
if ($t1191) { break 1; }
$t1192 = !__ltu64($l56, $l77);
if ($t1192) { break 2; }
__storeI64($l6, 0);
} while (false);
$l56 = __add64($l56, 1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(865874381, 4672);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4626);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4513);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4510);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = 0;
$l9 = 0;
$l56 = 0;
do {
$t1193 = $l111;
if ($t1193) { break 1; }
F78::run(($l11 + 160) & 0xFFFFFFFF, 0, 0, 0, 8, $l61, 0, 1731748763);
$t1194 = __loadI32($l11 + 160);
$l9 = $t1194;
$t1195 = __loadI64($l11 + 176);
$l56 = $t1195;
} while (false);
__storeI64($l11 + 8008, $l56);
__storeI64($l11 + 8000, 0);
__storeI32($l11 + 7996, 0);
__storeI32($l11 + 7992, $l9);
__storeI64($l11 + 7984, $l95);
__storeI64($l11 + 7976, $l92);
__storeI32($l11 + 7972, $l101);
__storeI32($l11 + 7968, $l58);
$t1196 = __loadF64($l11 + 22496);
$t1197 = __loadF64($l11 + 22528);
$l27 = $l4 + ($t1196 + $t1197);
F1470::run(($l11 + 7968) & 0xFFFFFFFF);
$l59 = 0;
$l4 = 0.0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l35 & 0xFFFFFFFF);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1198 = ($l61 === $l35);
if ($t1198) { break 2; }
$l56 = __add64($l35, 1);
$t1199 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t1200 = ($t1199 === 0);
if ($t1200) { break 3; }
F894::run(($l11 + 7992) & 0xFFFFFFFF, $l27);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l35 = $l56;
continue 1;
}
} while (false);
do {
$t1201 = $l111;
if ($t1201) { break 1; }
F85::run($l103);
} while (false);
$l15 = ($l23) ? $l15 : (0.0);
$l35 = $l61;
$l9 = $l60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1202 = ($l35 === 0);
if ($t1202) { break 3; }
$l35 = __add64($l35, -1);
$t1203 = __loadI328U($l9);
$l6 = $t1203;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t1204 = ($l6 === 0);
if ($t1204) { continue 1; }
break;
}
F85::run($l60);
break 4;
} while (false);
$l18 = (($l59 === 0)) ? $l27 : ($l125 + $l27);
F894::run(($l11 + 7992) & 0xFFFFFFFF, $l18);
do {
$l9 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t1205 = __loadF64((($l103 + $l9) & 0xFFFFFFFF));
$l26 = $t1205;
$t1206 = (((int)(($l26 > (0.0)))) === 0);
if ($t1206) { break 1; }
$t1207 = !__ltu64($l35, $l92);
if ($t1207) { break 6; }
$t1208 = __loadF64((($l58 + $l9) & 0xFFFFFFFF));
$t1209 = F152::run(0.0, ($l26 - $l18) - $t1208);
__storeF64((($l122 + $l9) & 0xFFFFFFFF), $t1209);
} while (false);
$t1210 = !__ltu64($l35, $l92);
if ($t1210) { break 4; }
$l6 = ($l58 + $l9) & 0xFFFFFFFF;
$t1211 = __loadF64($l6);
$l9 = ($l122 + $l9) & 0xFFFFFFFF;
$t1212 = __loadF64($l9);
$l26 = $t1211 + $t1212;
__storeF64($l6, $l26);
$l27 = $l18 + $l26;
$l59 = __add64($l59, 1);
$t1213 = __loadF64($l9);
$l4 = $l4 + $t1213;
$l35 = $l56;
continue 2;
} while (false);
break;
}
do {
$t1214 = $l111;
if ($t1214) { break 1; }
F85::run($l60);
} while (false);
$t1215 = F152::run($l15, $l17);
$l15 = $t1215;
} while (false);
do {
$t1216 = __loadI64($l11 + 11912);
$l81 = $t1216;
$t1217 = ($l81 === 0);
if ($t1217) { break 1; }
$l126 = $l4 + $l15;
$t1218 = __loadI32($l11 + 11904);
$l93 = $t1218;
F961::run(($l11 + 7896) & 0xFFFFFFFF, $l1, $l93);
$l127 = ($l1 + 3080) & 0xFFFFFFFF;
$l128 = ((($l11 + 809) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l129 = ($l11 + 6768) & 0xFFFFFFFF;
$l130 = ($l11 + 6720) & 0xFFFFFFFF;
$t1219 = __loadI64($l11 + 12544);
$l62 = $t1219;
$l67 = 0;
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
$l107 = $l67;
$t1220 = ($l107 === $l62);
if ($t1220) { break 1; }
$t1221 = __loadI64($l11 + 11984);
$l86 = $t1221;
$t1222 = __ltu64($l107, $l86);
if ($t1222) { break 2; }
F48::run(865874381, 4824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1472::run(($l11 + 7896) & 0xFFFFFFFF);
do {
$t1223 = __loadI64($l11 + 7984);
$t1224 = ($t1223 === 0);
if ($t1224) { break 1; }
$t1225 = __loadI6432U($l11 + 7968);
F85::run($t1225);
} while (false);
do {
$t1226 = $l111;
if ($t1226) { break 1; }
F85::run($l122);
} while (false);
do {
$t1227 = $l124;
if ($t1227) { break 1; }
F85::run($l123);
} while (false);
do {
$t1228 = $l110;
if ($t1228) { break 1; }
F85::run($l113);
} while (false);
do {
$t1229 = $l111;
if ($t1229) { break 1; }
F85::run($l37);
F85::run($l7);
} while (false);
$t1230 = __loadI64($l11 + 11912);
$t1231 = __loadI64($l11 + 11920);
F1473::run($l93, $t1230, $t1231);
do {
$t1232 = __loadI64($l11 + 11944);
$t1233 = ($t1232 === 0);
if ($t1233) { break 1; }
$t1234 = __loadI6432U($l11 + 11928);
F85::run($t1234);
} while (false);
do {
$t1235 = __loadI64($l11 + 11968);
$t1236 = ($t1235 === 0);
if ($t1236) { break 1; }
$t1237 = __loadI6432U($l11 + 11952);
F85::run($t1237);
} while (false);
do {
$t1238 = ($l69 === 0);
if ($t1238) { break 1; }
F85::run($l14);
} while (false);
$l35 = 0;
$l14 = 0;
$l56 = 0;
do {
$l60 = (int)(($l62 === 0));
$t1239 = $l60;
if ($t1239) { break 1; }
F78::run(($l11 + 112) & 0xFFFFFFFF, 0, 0, 0, 8, $l62, 0, 1731748763);
$t1240 = __loadI32($l11 + 112);
$l14 = $t1240;
$t1241 = __loadI64($l11 + 128);
$l56 = $t1241;
} while (false);
__storeI64($l11 + 4544, $l56);
__storeI64($l11 + 4536, 0);
__storeI32($l11 + 4532, 0);
__storeI32($l11 + 4528, $l14);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1242 = ($l62 === $l35);
if ($t1242) { break 3; }
F753::run(($l11 + 4528) & 0xFFFFFFFF, $l35);
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
$t1243 = __loadI32($l11 + 12536);
$l46 = ($l107 & 0xFFFFFFFF);
$l9 = ($t1243 + (__mul32($l46, 56))) & 0xFFFFFFFF;
$t1244 = __loadI328U($l9 + 49);
$l57 = $t1244;
$t1245 = __loadI328U($l9 + 48);
$l84 = $t1245;
$t1246 = __loadI32($l9 + 44);
$l44 = $t1246;
$t1247 = __loadI32($l9 + 40);
$l49 = $t1247;
$t1248 = __loadI64($l9 + 32);
$l47 = $t1248;
$t1249 = __loadI64($l9 + 24);
$l59 = $t1249;
$t1250 = __loadI64($l9 + 16);
$l83 = $t1250;
$t1251 = __loadI64($l9 + 8);
$l105 = $t1251;
$t1252 = __loadI32($l11 + 11976);
$l36 = $t1252;
$l103 = 0;
do {
$t1253 = __loadI64($l11 + 11992);
$t1254 = ($t1253 !== 0);
if ($t1254) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l86);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l36);
F585::run(($l11 + 920) & 0xFFFFFFFF, $l86, $l86, 1731748763);
__storeI32($l11 + 11980, 0);
$t1255 = __loadI64($l11 + 936);
$l35 = $t1255;
__storeI64($l11 + 11992, $l35);
$t1256 = __loadI64($l11 + 928);
$l86 = $t1256;
__storeI64($l11 + 11984, $l86);
$t1257 = __loadI32($l11 + 920);
$l36 = $t1257;
__storeI32($l11 + 11976, $l36);
$l103 = (int)(($l35 === 0));
} while (false);
$l67 = __add64($l107, 1);
$l104 = __mul32($l46, 112);
$l9 = ($l36 + $l104) & 0xFFFFFFFF;
$t1258 = __loadI328U($l9);
$l6 = $t1258;
__storeI328($l9, 0);
$t1259 = ($l6 === 0);
if ($t1259) { continue 14; }
__copy($__bloodpdfEngineM, ($l11 + 7792) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 104);
$t1260 = __loadI32($l11 + 7880);
$l131 = $t1260;
F111::run(($l11 + 920) & 0xFFFFFFFF, $l131, $l68);
do {
$t1261 = __loadI64($l1 + 264);
$t1262 = !__ltu64($l44, $t1261);
if ($t1262) { break 1; }
$t1263 = __loadF64($l11 + 944);
$l15 = $t1263;
$t1264 = __loadF64($l11 + 936);
$l26 = $t1264;
$t1265 = __loadF64($l11 + 928);
$l132 = $t1265;
$t1266 = __loadF64($l11 + 920);
$l71 = $t1266;
$t1267 = __loadI32($l1 + 256);
$l9 = $t1267;
$l60 = 0;
do {
$l33 = $l84 ^ 1;
$l117 = $l57 ^ 1;
$l87 = ($l33 & $l117) & 1;
$t1268 = ($l87 === 0);
if ($t1268) { break 1; }
F814::run(($l11 + 136) & 0xFFFFFFFF, $l19, $l49);
$t1269 = __loadI64($l1 + 1624);
$t1270 = !__ltu64($l49, $t1269);
if ($t1270) { break 12; }
$t1271 = __loadI64($l11 + 152);
$l35 = $t1271;
$t1272 = __loadI64($l11 + 144);
$l56 = $t1272;
$t1273 = __loadI32($l11 + 140);
$l6 = $t1273;
$t1274 = __loadI32($l11 + 136);
__storeI32($l11 + 4048, $t1274);
__storeI32($l11 + 4052, $l6);
__storeI64($l11 + 4056, $l56);
__storeI64($l11 + 4064, $l35);
$t1275 = __loadI32($l1 + 1616);
$t1276 = __loadI328U((((($t1275 + (__mul32($l49, 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t1277 = F1119::run(($l11 + 4048) & 0xFFFFFFFF, $t1276);
$l60 = $t1277;
$t1278 = ($l35 < 1);
if ($t1278) { break 1; }
F64::run(($l11 + 4048) & 0xFFFFFFFF);
} while (false);
$t1279 = __loadI64($l11 + 11960);
$t1280 = !__ltu64($l107, $t1279);
if ($t1280) { break 10; }
$l9 = ($l9 + (__mul32($l44, 3128))) & 0xFFFFFFFF;
$t1281 = __loadI32($l11 + 11952);
$l90 = ($l46 << (3 & 31)) & 0xFFFFFFFF;
$t1282 = __loadF64((($t1281 + $l90) & 0xFFFFFFFF));
$l18 = $t1282;
$l17 = 0.0;
$l35 = 0;
$l98 = 0;
$l4 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1283 = ($l47 === $l35);
if ($t1283) { break 2; }
$l56 = __add64($l59, $l35);
$t1284 = __ltu64($l56, $l59);
if ($t1284) { break 11; }
$l35 = __add64($l35, 1);
$t1285 = !__ltu64($l56, $l61);
if ($t1285) { continue 1; }
$l6 = ($l56 & 0xFFFFFFFF);
$t1286 = __loadI328U((($l7 + $l6) & 0xFFFFFFFF));
$t1287 = $t1286;
if ($t1287) { continue 1; }
$t1288 = !__ltu64($l56, $l92);
if ($t1288) { break 10; }
$l98 = __add64($l98, 1);
$l6 = ($l6 << (3 & 31)) & 0xFFFFFFFF;
$t1289 = __loadF64((($l122 + $l6) & 0xFFFFFFFF));
$l17 = $l17 + $t1289;
$t1290 = __loadF64((($l58 + $l6) & 0xFFFFFFFF));
$l4 = $l4 + $t1290;
continue 1;
}
} while (false);
do {
do {
$t1291 = __loadI328U($l9 + 3078);
$l100 = $t1291;
$t1292 = ($l100 !== 1);
if ($t1292) { break 1; }
$l57 = 1;
$t1293 = __loadI328U($l9 + 3035);
$t1294 = (($t1293 & 30) === 6);
if ($t1294) { break 2; }
} while (false);
$t1295 = __loadI328U($l9 + 3074);
$t1296 = F604::run($l31, $t1295);
$l57 = $t1296 & 255;
} while (false);
$t1297 = __loadI328U($l9 + 3092);
$l6 = $t1297;
$l119 = (($l6 === 7)) ? $l32 : $l6;
$t1298 = __loadI328U((($l9 + 1680) & 0xFFFFFFFF));
$l84 = $t1298;
$t1299 = __loadI328U((($l9 + 1656) & 0xFFFFFFFF));
$l101 = $t1299;
$t1300 = __loadI328U((($l9 + 1608) & 0xFFFFFFFF));
$l102 = $t1300;
$t1301 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$l40 = $t1301;
$l99 = $l60;
do {
$t1302 = __loadI328U((($l9 + 1632) & 0xFFFFFFFF));
$l79 = $t1302;
$t1303 = ($l79 === 0);
if ($t1303) { break 1; }
$l99 = $l60;
$t1304 = __loadI328U((($l9 + 1464) & 0xFFFFFFFF));
$t1305 = $t1304 & 255;
if ($t1305) { break 1; }
$l99 = $l60;
$t1306 = (($l84 & 255) === 0);
if ($t1306) { break 1; }
$l99 = ((int)((($l119 & 255) !== 1))) & $l60;
} while (false);
$t1307 = __loadI32($l9 + 2984);
$l106 = $t1307;
$t1308 = __loadI328U($l9 + 3036);
$l43 = $t1308;
$l96 = 0;
$l112 = 0;
$l6 = 0;
do {
$t1309 = ($l87 === 0);
if ($t1309) { break 1; }
$l112 = 0;
do {
$t1310 = __loadI328U($l9 + 3035);
$l6 = $t1310 & 30;
$t1311 = ($l6 !== 6);
if ($t1311) { break 1; }
$t1312 = __loadI328U($l9 + 3077);
$l112 = $t1312;
} while (false);
$l6 = ((int)(($l6 === 6))) & $l100;
} while (false);
do {
$l30 = $l60 & 1;
$t1313 = $l30;
if ($t1313) { break 1; }
$t1314 = __loadF64($l9 + 2928);
$t1315 = ($t1314 > (0.001));
if ($t1315) { break 1; }
$l96 = 1;
} while (false);
$l100 = 1;
do {
$t1316 = ($l57 === 1);
if ($t1316) { break 1; }
$l100 = ((int)(($l57 === 0))) & $l96;
} while (false);
$l96 = 0;
do {
$t1317 = ($l87 === 0);
if ($t1317) { break 1; }
$t1318 = F1474::run($l9);
$t1319 = __loadI32($l1 + 3572);
$l96 = $t1318 & ((int)(($t1319 < 6)));
} while (false);
__storeI64($l11 + 7784, 0);
__storeI64($l11 + 7776, 0);
$l116 = 0;
do {
$t1320 = __loadI328U($l1 + 3661);
$l23 = ($l6 ^ 1) & $t1320;
$t1321 = $l23;
if ($t1321) { break 1; }
$t1322 = !__ltu64($l67, $l81);
if ($t1322) { break 8; }
$t1323 = __loadI32((((($l93 + (__mul32((($l67 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF));
$t1324 = __loadI32((((($l93 + (__mul32($l46, 88))) & 0xFFFFFFFF) + 80) & 0xFFFFFFFF));
$l116 = (int)(($t1323 !== $t1324));
} while (false);
$l4 = (__ltu64(1, $l98)) ? ($l4 + ($l125 * (__u64tof((__add64($l98, -1)))))) : $l4;
$l17 = $l4 - $l17;
do {
$l102 = $l102 & 255;
$l101 = $l101 & 255;
$l87 = (((int)((($l40 & 255) === 0))) & ($l100 & (((int)(($l102 !== 0))) & ((int)(($l101 !== 0)))))) & $l33;
$t1325 = (($l6 | $l87) !== 1);
if ($t1325) { break 1; }
F142::run(($l11 + 920) & 0xFFFFFFFF, $l9, $l18);
$t1326 = __loadF64($l11 + 936);
$l114 = $t1326;
$t1327 = __loadF64($l11 + 920);
$l133 = $t1327;
F143::run(($l11 + 920) & 0xFFFFFFFF, $l9);
$t1328 = __loadF64($l11 + 920);
$l134 = $t1328;
$t1329 = __loadF64($l11 + 936);
$l135 = $t1329;
$l136 = (($l133 + $l114) + $l134) + $l135;
$t1330 = F152::run(0.0, (((($l6) ? $l17 : $l4) - $l71) - $l26) - $l136);
$l137 = $t1330;
$t1331 = F1066::run($l9, $l137, $l4, $l133, $l114, $l134, $l135);
$l138 = $t1331;
$l60 = 1;
do {
$t1332 = __loadI328U($l11 + 7894);
$l100 = $t1332;
$t1333 = ($l100 === 6);
if ($t1333) { break 1; }
do {
do {
$t1334 = __loadI328U($l9 + 3040);
$t1335 = $t1334;
if ($t1335 === 0) { break 1; } elseif ($t1335 === 1) { break 2; } elseif ($t1335 === 2) { break 3; } elseif ($t1335 === 3) { break 3; } else { break 2; }
} while (false);
$t1336 = __loadI328U($l9 + 3039);
$t1337 = (((($t1336 + 4294967295) & 0xFFFFFFFF) & 255) < 3);
if ($t1337) { break 2; }
} while (false);
$l60 = 0;
$t1338 = __ltu64($l47, 2);
if ($t1338) { break 1; }
$t1339 = __loadI328U($l9 + 3084);
$l60 = (int)(($t1339 === 2));
} while (false);
do {
do {
$t1340 = $l30;
if ($t1340) { break 1; }
$t1341 = __loadI328U($l9 + 336);
$t1342 = ($t1341 === 0);
if ($t1342) { break 2; }
} while (false);
$t1343 = __loadF64($l11 + 7816);
$t1344 = F1066::run($l9, $t1343 - $l136, $l4, $l133, $l114, $l134, $l135);
$l114 = $l136 + $t1344;
break 15;
} while (false);
$t1345 = $l60;
if ($t1345) { break 13; }
$t1346 = !__ltu64($l107, $l77);
if ($t1346) { break 7; }
$t1347 = __loadF64((($l123 + $l90) & 0xFFFFFFFF));
$l114 = $t1347;
break 14;
} while (false);
$l114 = 0.0;
$l100 = 1;
$l87 = 0;
$t1348 = ($l96 === 0);
if ($t1348) { break 14; }
$t1349 = __loadI64($l11 + 11936);
$t1350 = !__ltu64($l107, $t1349);
if ($t1350) { break 5; }
$t1351 = __loadI32($l11 + 11928);
$t1352 = __loadF64((($t1351 + $l90) & 0xFFFFFFFF));
$t1353 = (((int)(((\abs(($t1352 - $l4))) > (0.01)))) === 0);
if ($t1353) { break 14; }
$t1354 = __loadI64($l1 + 2136);
$t1355 = !__ltu64($l131, $t1354);
if ($t1355) { break 4; }
$l87 = 1;
$t1356 = __loadI32($l1 + 2128);
$l100 = ($t1356 + (__mul32($l131, 96))) & 0xFFFFFFFF;
$t1357 = __loadF64($l11 + 7816);
$l114 = $t1357;
$t1358 = F1475::run($l9, $l100, $l114, $l4);
$l136 = $t1358;
$l133 = \abs(($l136 - $l114));
$t1359 = F1475::run($l9, $l100, $l114, $l17);
$l114 = $t1359;
do {
$t1360 = ($l60 | $l116) & 1;
if ($t1360) { break 1; }
$t1361 = __loadI328U($l11 + 7894);
$l60 = $t1361;
$t1362 = ($l60 > 5);
if ($t1362) { break 1; }
$t1363 = ((((1 << ($l60 & 31)) & 0xFFFFFFFF) & 49) === 0);
if ($t1363) { break 1; }
do {
$t1364 = (($l60 & 14) !== 4);
if ($t1364) { break 1; }
$t1365 = ($l133 > (0.01));
if ($t1365) { break 2; }
$l87 = 1;
$t1366 = F1476::run($l9);
$t1367 = $t1366 & 1;
if ($t1367) { break 2; }
} while (false);
$t1368 = F1477::run($l1, $l49, 0);
$l87 = $t1368;
} while (false);
do {
$t1369 = (($l23 & $l87) !== 1);
if ($t1369) { break 1; }
$t1370 = __loadI32($l1 + 3588);
$l9 = ($t1370 + 1) & 0xFFFFFFFF;
$t1371 = ($l9 === 0);
if ($t1371) { break 4; }
__storeI32($l1 + 3588, $l9);
$l87 = 0;
} while (false);
$l100 = 0;
$t1372 = (((int)(($l133 > (0.01)))) === 0);
if ($t1372) { break 14; }
$t1373 = $l87 & 1;
if ($t1373) { break 14; }
F1478::run($l1, $l2, ($l11 + 7792) & 0xFFFFFFFF, $l136);
$l87 = 0;
$l100 = 0;
break 14;
} while (false);
F48::run(865874381, 4832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1374 = __loadI64($l11 + 4536);
$l47 = $t1374;
$l67 = (__ltu64(1, $l47)) ? $l47 : 1;
$t1375 = __loadI32($l11 + 12536);
$l9 = $t1375;
$t1376 = __loadI32($l11 + 4528);
$l7 = $t1376;
$l6 = $l7;
$l35 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t1377 = ($l35 === $l67);
if ($t1377) { break 1; }
$t1378 = __loadI64((($l7 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l48 = $t1378;
$t1379 = !__ltu64($l48, $l62);
if ($t1379) { break 3; }
$l107 = __add64($l35, 1);
$t1380 = __loadI64((($l9 + (__mul32((($l48 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF));
$l59 = $t1380;
$l14 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1381 = (((int)(($l35 === 0))) === 0);
if ($t1381) { break 1; }
$l35 = 0;
break 7;
} while (false);
$t1382 = __loadI64($l14);
$l56 = $t1382;
$t1383 = !__ltu64($l56, $l62);
if ($t1383) { break 3; }
$t1384 = __loadI64((($l9 + (__mul32((($l56 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF));
$t1385 = !__ltu64($l59, $t1384);
if ($t1385) { break 6; }
__storeI64((($l14 + 8) & 0xFFFFFFFF), $l56);
$l35 = __add64($l35, -1);
$l14 = ($l14 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t1386 = __loadI64($l11 + 12552);
$t1387 = ($t1386 === 0);
if ($t1387) { break 1; }
F85::run($l9);
} while (false);
$l14 = 0;
$l35 = 0;
do {
$t1388 = $l60;
if ($t1388) { break 1; }
F78::run(($l11 + 88) & 0xFFFFFFFF, 0, 0, 0, 104, $l62, 0, 1731748763);
$t1389 = __loadI32($l11 + 88);
$l14 = $t1389;
$t1390 = __loadI64($l11 + 104);
$l35 = $t1390;
} while (false);
__storeI64($l11 + 4520, $l35);
__storeI64($l11 + 4512, 0);
__storeI32($l11 + 4508, 0);
__storeI32($l11 + 4504, $l14);
$l60 = ($l11 + 4296) & 0xFFFFFFFF;
$t1391 = __loadI32($l11 + 11980);
$l46 = $t1391;
$t1392 = __loadI64($l11 + 11992);
$l59 = $t1392;
$t1393 = __loadI64($l11 + 11984);
$l56 = $t1393;
$t1394 = __loadI32($l11 + 11976);
$l6 = $t1394;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t1395 = ($l47 === 0);
if ($t1395) { break 1; }
$t1396 = __loadI64($l7);
$l35 = $t1396;
$t1397 = __ltu64($l35, $l56);
if ($t1397) { break 2; }
F48::run(865874381, 5941);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l11 + 11992, $l59);
__storeI64($l11 + 11984, $l56);
__storeI32($l11 + 11976, $l6);
__storeI32($l11 + 11980, $l46);
do {
$t1398 = __loadI64($l11 + 4544);
$t1399 = ($t1398 === 0);
if ($t1399) { break 1; }
$t1400 = __loadI6432U($l11 + 4528);
F85::run($t1400);
} while (false);
F602::run($l6, $l56, $l59);
$t1401 = __loadI64($l11 + 22120);
$l62 = $t1401;
$t1402 = __loadI64($l11 + 22096);
$t1403 = (((int)((($l62 | $t1402) === 0))) === 0);
if ($t1403) { break 3; }
do {
$t1404 = __loadI64($l11 + 8008);
$t1405 = ($t1404 === 0);
if ($t1405) { break 1; }
$t1406 = __loadI6432U($l11 + 7992);
F85::run($t1406);
} while (false);
do {
$t1407 = ($l95 === 0);
if ($t1407) { break 1; }
F85::run($l58);
} while (false);
do {
$t1408 = __loadI64($l11 + 12016);
$t1409 = ($t1408 === 0);
if ($t1409) { break 1; }
$t1410 = __loadI6432U($l11 + 12000);
F85::run($t1410);
} while (false);
do {
$t1411 = ($l74 === 0);
if ($t1411) { break 1; }
F85::run($l29);
} while (false);
do {
$t1412 = __loadI64($l11 + 22104);
$t1413 = ($t1412 === 0);
if ($t1413) { break 1; }
$t1414 = __loadI6432U($l11 + 22088);
F85::run($t1414);
} while (false);
do {
$t1415 = __loadI64($l11 + 22128);
$t1416 = ($t1415 === 0);
if ($t1416) { break 1; }
$t1417 = __loadI6432U($l11 + 22112);
F85::run($t1417);
} while (false);
$t1418 = __loadI32($l11 + 22160);
$t1419 = __loadI64($l11 + 22168);
$t1420 = __loadI64($l11 + 22176);
F1479::run($t1418, $t1419, $t1420);
$t1421 = __loadI32($l11 + 22232);
$t1422 = __loadI64($l11 + 22240);
$t1423 = __loadI64($l11 + 22248);
F1024::run($t1421, $t1422, $t1423);
$t1424 = __loadI32($l11 + 22256);
$t1425 = __loadI64($l11 + 22264);
$t1426 = __loadI64($l11 + 22272);
F1024::run($t1424, $t1425, $t1426);
break 6;
} while (false);
$l14 = ($l35 & 0xFFFFFFFF);
do {
$t1427 = ($l59 !== 0);
if ($t1427) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
$l46 = 0;
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l6);
F585::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
$t1428 = __loadI64($l11 + 936);
$l59 = $t1428;
$t1429 = __loadI64($l11 + 928);
$l56 = $t1429;
$t1430 = __loadI32($l11 + 920);
$l6 = $t1430;
} while (false);
$l14 = ($l6 + (__mul32($l14, 112))) & 0xFFFFFFFF;
$t1431 = __loadI328U($l14);
$l9 = $t1431;
__copy($__bloodpdfEngineM, ($l11 + 4289) & 0xFFFFFFFF, ($l14 + 1) & 0xFFFFFFFF, 111);
__storeI328($l14, 0);
do {
$t1432 = ($l9 === 0);
if ($t1432) { break 1; }
__copy($__bloodpdfEngineM, ($l11 + 4400) & 0xFFFFFFFF, $l60, 104);
F114::run(($l11 + 4504) & 0xFFFFFFFF, ($l11 + 4400) & 0xFFFFFFFF);
} while (false);
$l47 = __add64($l47, -1);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t1433 = __loadI64($l1 + 264);
$t1434 = !__ltu64($l13, $t1433);
if ($t1434) { break 1; }
do {
do {
$t1435 = ($l21 === 0);
if ($t1435) { break 1; }
$t1436 = __loadF64($l11 + 22544);
$l4 = $t1436;
$t1437 = __loadF64($l11 + 22528);
$l15 = $t1437;
$t1438 = __loadF64($l11 + 22496);
$l135 = $t1438;
$l17 = $l24;
break 2;
} while (false);
$t1439 = __loadI32($l1 + 256);
$l14 = ($t1439 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
F1480::run(($l11 + 72) & 0xFFFFFFFF, $l14, $l126, $l5, $l20);
do {
$t1440 = __loadI64($l11 + 72);
$t1441 = ($t1440 !== 1);
if ($t1441) { break 1; }
$t1442 = __loadI328U((($l14 + 3037) & 0xFFFFFFFF));
$t1443 = __loadI64($l11 + 80);
$t1444 = __loadF64($l11 + 22528);
$l15 = $t1444;
$t1445 = __loadF64($l11 + 22544);
$l4 = $t1445;
$t1446 = __loadF64($l11 + 22496);
$l135 = $t1446;
$t1447 = __loadF64($l11 + 22512);
$l16 = $t1447;
$t1448 = F1141::run($t1442, \unpack('e', \pack('q', $t1443))[1], $l15, $l4, $l135, $l16);
$t1449 = F1066::run($l14, $t1448, $l5, $l15, $l4, $l135, $l16);
$l17 = $t1449;
break 2;
} while (false);
$t1450 = __loadF64($l11 + 22528);
$l15 = $t1450;
$t1451 = __loadF64($l11 + 22544);
$l4 = $t1451;
$t1452 = __loadF64($l11 + 22496);
$l135 = $t1452;
$t1453 = __loadF64($l11 + 22512);
$t1454 = F1066::run($l14, $l126, $l5, $l15, $l4, $l135, $t1453);
$l17 = $t1454;
} while (false);
$t1455 = __loadI32($l11 + 22232);
$l87 = $t1455;
$t1456 = __loadI64($l11 + 22240);
$l77 = $t1456;
$l99 = (($l77 === 0)) ? 1298368 : $l87;
$t1457 = __loadI32($l11 + 22256);
$l72 = $t1457;
$t1458 = __loadI64($l11 + 22264);
$l83 = $t1458;
$l19 = (($l83 === 0)) ? 1298368 : $l72;
$t1459 = __loadF64($l11 + 22520);
$l134 = $t1459;
$t1460 = __loadF64($l11 + 22504);
$l132 = $l22 - $t1460;
$l44 = $l28 & 255;
$l138 = ($l44) ? $l134 : $l132;
$l137 = ($l44) ? $l132 : $l134;
$l136 = ($l44) ? (1.0) : (0.0);
$l133 = ($l44) ? (0.0) : (1.0);
$t1461 = __loadF64($l11 + 22552);
$l10 = $l134 + $t1461;
$l67 = __add64($l45, -1);
$l93 = (int)(__ltu64($l45, $l67));
$l75 = __sub64($l61, (((int)(($l61 !== 0)))));
$l18 = $l135 + $l15;
$l139 = $l17 + $l18;
$l125 = $l139 + $l4;
$l38 = __add64($l61, -1);
$l14 = ((($l38 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l103 = ($l58 + $l14) & 0xFFFFFFFF;
$t1462 = __loadI32($l11 + 7992);
$l84 = $t1462;
$l104 = ($l84 + $l14) & 0xFFFFFFFF;
$l14 = ((($l67 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l28 = ($l29 + $l14) & 0xFFFFFFFF;
$t1463 = __loadI32($l11 + 12000);
$l49 = $t1463;
$l100 = ($l49 + $l14) & 0xFFFFFFFF;
$t1464 = __loadI64($l11 + 8000);
$l81 = $t1464;
$t1465 = __loadI64($l11 + 12008);
$l98 = $t1465;
$t1466 = __loadI32($l11 + 22112);
$l46 = $t1466;
$t1467 = __loadI32($l11 + 22160);
$l57 = $t1467;
$t1468 = __loadI64($l11 + 22168);
$l105 = $t1468;
$l36 = $l34 & 1;
$l35 = 0;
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
do {
do {
do {
do {
$t1469 = ($l35 === $l62);
if ($t1469) { break 1; }
$l14 = ($l35 & 0xFFFFFFFF);
$l48 = __add64($l35, 1);
$l35 = $l48;
$l9 = ($l46 + (($l14 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1470 = __loadI64($l9);
$l47 = $t1470;
$t1471 = __loadI64($l1 + 3184);
$l107 = $t1471;
$t1472 = !__ltu64($l47, $l107);
if ($t1472) { continue 9; }
$l14 = 0;
do {
$t1473 = __loadI64($l1 + 1424);
$t1474 = __loadI32($l9 + 8);
$l9 = $t1474;
$t1475 = !__ltu64($l9, $t1473);
if ($t1475) { break 1; }
$t1476 = __loadI32($l1 + 1416);
$t1477 = __loadI32((($t1476 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t1477;
} while (false);
$t1478 = __loadI64($l1 + 264);
$t1479 = !__ltu64($l14, $t1478);
if ($t1479) { break 2; }
$l4 = 0.5;
$t1480 = __loadI32($l1 + 256);
$l14 = ($t1480 + (__mul32($l14, 3128))) & 0xFFFFFFFF;
$t1481 = __loadI328U($l14 + 3092);
$l9 = $t1481;
$t1482 = ((((($l9 === 7)) ? $l32 : $l9) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1482 === 0) { break 5; } elseif ($t1482 === 1) { break 7; } elseif ($t1482 === 2) { break 6; } elseif ($t1482 === 3) { break 8; } else { break 4; }
} while (false);
do {
$t1483 = __loadI64($l11 + 8008);
$t1484 = ($t1483 === 0);
if ($t1484) { break 1; }
F85::run($l84);
} while (false);
do {
$t1485 = ($l95 === 0);
if ($t1485) { break 1; }
F85::run($l58);
} while (false);
do {
$t1486 = __loadI64($l11 + 12016);
$t1487 = ($t1486 === 0);
if ($t1487) { break 1; }
F85::run($l49);
} while (false);
do {
$t1488 = ($l74 === 0);
if ($t1488) { break 1; }
F85::run($l29);
} while (false);
do {
$t1489 = __loadI64($l11 + 22128);
$t1490 = ($t1489 === 0);
if ($t1490) { break 1; }
F85::run($l46);
} while (false);
$t1491 = __loadI64($l11 + 22176);
F1479::run($l57, $l105, $t1491);
$t1492 = __loadI64($l11 + 22248);
F1024::run($l87, $l77, $t1492);
$t1493 = __loadI64($l11 + 22272);
F1024::run($l72, $l83, $t1493);
$t1494 = __loadI64($l11 + 22096);
$l35 = $t1494;
$t1495 = __loadI32($l11 + 22088);
$l6 = $t1495;
$l14 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t1496 = ($l35 === 0);
if ($t1496) { break 1; }
$t1497 = __loadI64($l14);
$l56 = $t1497;
$t1498 = __loadI64($l1 + 3208);
$l59 = $t1498;
$t1499 = !__ltu64($l56, $l59);
if ($t1499) { break 7; }
$l9 = 0;
do {
$t1500 = __loadI64($l1 + 1424);
$t1501 = __loadI32((($l14 + 8) & 0xFFFFFFFF));
$l7 = $t1501;
$t1502 = !__ltu64($l7, $t1500);
if ($t1502) { break 1; }
$t1503 = __loadI32($l1 + 1416);
$t1504 = __loadI32((($t1503 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t1504;
} while (false);
$t1505 = __loadI64($l1 + 264);
$t1506 = !__ltu64($l9, $t1505);
if ($t1506) { break 10; }
$l4 = 0.5;
$t1507 = __loadI32($l1 + 256);
$l9 = ($t1507 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t1508 = __loadI328U($l9 + 3092);
$l7 = $t1508;
$t1509 = ((((($l7 === 7)) ? $l32 : $l7) & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1509 === 0) { break 4; } elseif ($t1509 === 1) { break 2; } elseif ($t1509 === 2) { break 3; } elseif ($t1509 === 3) { break 6; } else { break 5; }
} while (false);
$t1510 = __loadI64($l11 + 22104);
$t1511 = ($t1510 === 0);
if ($t1511) { break 24; }
F85::run($l6);
break 24;
} while (false);
$l4 = 0.0;
break 4;
} while (false);
$l4 = 1.0;
break 3;
} while (false);
$l4 = $l133;
break 2;
} while (false);
$l4 = $l136;
} while (false);
$l15 = 0.0;
do {
$t1512 = __loadI328U($l9 + 3074);
$t1513 = F604::run($l31, $t1512);
$l9 = (($t1513 & 255) + 4294967293) & 0xFFFFFFFF;
$t1514 = ($l9 > 3);
if ($t1514) { break 1; }
$t1515 = __loadF64((($l9 << (3 & 31)) & 0xFFFFFFFF) + 1220520);
$l15 = $t1515;
} while (false);
$l16 = $l10 + ($l8 * $l4);
$t1516 = __loadI32($l1 + 3200);
$l7 = $t1516;
do {
$t1517 = __loadI64($l1 + 3216);
$t1518 = ($t1517 !== 0);
if ($t1518) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l59);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l7);
F174::run(($l11 + 920) & 0xFFFFFFFF, $l59, $l59, 1731748763);
$t1519 = __loadI32($l11 + 920);
$l7 = $t1519;
$t1520 = __loadI64($l11 + 928);
$l59 = $t1520;
$t1521 = __loadI64($l11 + 936);
__storeI64($l1 + 3216, $t1521);
__storeI64($l1 + 3208, $l59);
__storeI32($l1 + 3204, 0);
__storeI32($l1 + 3200, $l7);
} while (false);
$l9 = __mul32((($l56 & 0xFFFFFFFF)), 136);
__storeF64((((($l7 + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l16);
$t1522 = __loadI32($l50);
__storeF64((((($t1522 + $l9) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l18 + ($l17 * $l15));
$t1523 = __loadI32($l50);
__storeF64((((($t1523 + $l9) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l4);
$t1524 = __loadI32($l50);
__storeF64((((($t1524 + $l9) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l15);
$t1525 = __loadI32($l50);
__storeI328((((($t1525 + $l9) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
} while (false);
$l35 = __add64($l35, -1);
$l14 = ($l14 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 6040);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6854);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l136;
break 4;
} while (false);
$l4 = $l133;
break 3;
} while (false);
$l4 = 1.0;
break 2;
} while (false);
$l4 = 0.0;
} while (false);
$l15 = 0.0;
do {
$t1526 = __loadI328U($l14 + 3074);
$t1527 = F604::run($l31, $t1526);
$l9 = (($t1527 & 255) + 4294967293) & 0xFFFFFFFF;
$t1528 = ($l9 > 3);
if ($t1528) { break 1; }
$t1529 = __loadF64((($l9 << (3 & 31)) & 0xFFFFFFFF) + 1220520);
$l15 = $t1529;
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
$t1530 = ($l36 === 0);
if ($t1530) { break 1; }
do {
$t1531 = __loadI64((($l14 + 2208) & 0xFFFFFFFF));
$l35 = $t1531;
$t1532 = __loadI64((($l14 + 2200) & 0xFFFFFFFF));
$l6 = (int)(($l35 < -6917529027641081856));
$l59 = ($l6) ? ((__shru64($l35, 56)) & 31) : $t1532;
$t1533 = ($l59 === 0);
if ($t1533) { break 1; }
$l7 = ($l14 + 2192) & 0xFFFFFFFF;
$l60 = ($l59 & 0xFFFFFFFF);
$l35 = $l105;
$l14 = $l57;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1534 = ($l35 === 0);
if ($t1534) { break 3; }
do {
do {
$t1535 = __loadI64((($l14 + 16) & 0xFFFFFFFF));
$l56 = $t1535;
$t1536 = __loadI64((($l14 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l56 < -6917529027641081856));
$t1537 = ((($l9) ? ((__shru64($l56, 56)) & 31) : $t1536) !== $l59);
if ($t1537) { break 1; }
$t1538 = __loadI32($l14);
$t1539 = __loadI32($l7);
$t1540 = F21::run(($l9) ? $l14 : $t1538, ($l6) ? $l7 : $t1539, $l60);
$t1541 = ($t1540 === 0);
if ($t1541) { break 2; }
} while (false);
$l35 = __add64($l35, -1);
$l14 = ($l14 + 56) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t1542 = __loadI64($l14 + 40);
$l56 = $t1542;
$l35 = __add64($l56, $l66);
$t1543 = __ltu64($l35, $l56);
if ($t1543) { break 5; }
$t1544 = $l93;
if ($t1544) { break 6; }
$t1545 = __loadI64($l14 + 48);
$l59 = $t1545;
$l56 = __add64($l59, $l66);
$t1546 = !__ltu64($l56, $l59);
if ($t1546) { break 4; }
F45::run(865874381, 6132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l14 + 424) & 0xFFFFFFFF;
$t1547 = F1481::run($l7);
$l9 = $t1547;
$t1548 = $l9 & 1;
if ($t1548) { break 2; }
$l71 = $l132;
$l16 = $l134;
$t1549 = F1481::run(($l14 + 512) & 0xFFFFFFFF);
$t1550 = $t1549 & 1;
if ($t1550) { break 23; }
} while (false);
$l16 = $l10 + ($l8 * $l4);
$t1551 = __loadI32($l1 + 3176);
$l9 = $t1551;
do {
$t1552 = __loadI64($l1 + 3192);
$t1553 = (((int)(($t1552 === 0))) === 0);
if ($t1553) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l107);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F174::run(($l11 + 920) & 0xFFFFFFFF, $l107, $l107, 1731748763);
$t1554 = __loadI32($l11 + 920);
$l9 = $t1554;
$t1555 = __loadI64($l11 + 928);
$l35 = $t1555;
$t1556 = __loadI64($l11 + 936);
__storeI64($l1 + 3192, $t1556);
__storeI64($l1 + 3184, $l35);
__storeI32($l1 + 3180, 0);
__storeI32($l1 + 3176, $l9);
} while (false);
$l14 = ($l47 & 0xFFFFFFFF);
__storeF64((((($l9 + (__mul32($l14, 136))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l16);
$l16 = $l18 + ($l17 * $l15);
break 28;
} while (false);
$l71 = $l132;
$l16 = $l134;
$t1557 = ($l109 | ($l9 ^ 4294967295)) & 1;
if ($t1557) { break 21; }
$l60 = 1;
$l9 = 1;
do {
$t1558 = __loadI32($l14 + 496);
$l68 = $t1558;
$t1559 = $l68;
if ($t1559) { break 1; }
$t1560 = __loadI64((($l14 + 440) & 0xFFFFFFFF));
$l35 = $t1560;
$t1561 = __loadI64((($l14 + 432) & 0xFFFFFFFF));
$l9 = (int)((((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t1561) !== 0));
} while (false);
do {
$t1562 = __loadI32($l14 + 504);
$t1563 = $t1562;
if ($t1563) { break 1; }
$t1564 = __loadI64((($l14 + 464) & 0xFFFFFFFF));
$l35 = $t1564;
$t1565 = __loadI64((($l14 + 456) & 0xFFFFFFFF));
$l60 = (int)((((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t1565) !== 0));
} while (false);
$l6 = 1;
do {
$t1566 = __loadI32($l14 + 500);
$t1567 = ($t1566 > 1);
if ($t1567) { break 1; }
$t1568 = __loadI64((($l14 + 488) & 0xFFFFFFFF));
$l35 = $t1568;
$t1569 = __loadI64((($l14 + 480) & 0xFFFFFFFF));
$l6 = (int)((((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t1569) !== 0));
} while (false);
$l56 = 0;
do {
$t1570 = ($l9 === 0);
if ($t1570) { break 1; }
$t1571 = F1482::run($l68, $l7, $l64, $l19, $l83);
$l35 = $t1571;
$l56 = __add64($l35, $l66);
$t1572 = (((int)(($l66 < 0))) !== ((int)(($l56 < $l35))));
if ($t1572) { break 5; }
} while (false);
do {
do {
do {
$t1573 = ($l60 === 0);
if ($t1573) { break 1; }
$l60 = (int)(($l66 < 0));
$t1574 = __loadI32($l14 + 504);
$t1575 = F1482::run($t1574, ($l14 + 448) & 0xFFFFFFFF, $l64, $l19, $l83);
$l59 = $t1575;
$l35 = __add64($l59, $l66);
$t1576 = ($l60 === ((int)(($l35 < $l59))));
if ($t1576) { break 2; }
F45::run(865874381, 6313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1577 = (($l9 & $l6) !== 1);
if ($t1577) { break 2; }
F1483::run(($l11 + 56) & 0xFFFFFFFF, $l7, $l64, $l19, $l83);
$t1578 = __loadI64($l11 + 56);
$l35 = $t1578;
$l59 = __add64($l35, $l66);
$t1579 = (((int)(($l66 < 0))) !== ((int)(($l59 < $l35))));
if ($t1579) { break 7; }
$t1580 = __loadI64($l11 + 64);
$l35 = $t1580;
$t1581 = (int)(($l35 < 0));
$l35 = __add64($l59, $l35);
$t1582 = ($t1581 !== ((int)(($l35 < $l59))));
if ($t1582) { break 8; }
break 11;
} while (false);
$t1583 = (($l6 & ($l9 ^ 1)) !== 1);
if ($t1583) { break 10; }
F1483::run(($l11 + 40) & 0xFFFFFFFF, $l7, $l64, $l19, $l83);
$t1584 = __loadI64($l11 + 40);
$l59 = $t1584;
$l56 = __add64($l59, $l66);
$t1585 = ($l60 === ((int)(($l56 < $l59))));
if ($t1585) { break 11; }
F45::run(865874381, 6364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = $l137;
$l71 = $l138;
$t1586 = ($l9 === 0);
if ($t1586) { break 20; }
$l9 = 0;
$l35 = 0;
$l59 = $l56;
break 11;
} while (false);
$t1587 = __loadI64($l14 + 24);
$l107 = $t1587;
$l59 = __add64($l107, $l65);
$t1588 = __ltu64($l59, $l107);
if ($t1588) { break 6; }
$t1589 = __loadI64($l14 + 32);
$l86 = $t1589;
$l107 = __add64($l86, $l65);
$t1590 = __ltu64($l107, $l86);
if ($t1590) { break 7; }
$l35 = (__ltu64($l67, $l35)) ? $l67 : $l35;
$l56 = (__ltu64($l67, $l56)) ? $l67 : $l56;
$t1591 = $l44;
if ($t1591) { break 22; }
break 21;
} while (false);
F45::run(865874381, 6124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6127);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = $l137;
$t1592 = ($l9 === 0);
if ($t1592) { break 3; }
} while (false);
$l59 = (($l35 < $l56)) ? $l35 : $l56;
$l35 = (($l35 > $l56)) ? $l35 : $l56;
$l9 = 1;
} while (false);
$l26 = $l137;
do {
$t1593 = ($l59 < 0);
if ($t1593) { break 1; }
$l26 = $l137;
$t1594 = __ltu64($l45, $l59);
if ($t1594) { break 1; }
do {
do {
do {
do {
do {
$t1595 = ($l59 !== $l45);
if ($t1595) { break 1; }
do {
do {
$t1596 = $l44;
if ($t1596) { break 1; }
$t1597 = !__ltu64($l67, $l98);
if ($t1597) { break 2; }
$t1598 = !__ltu64($l67, $l73);
if ($t1598) { break 4; }
$t1599 = __loadF64($l100);
$t1600 = __loadF64($l28);
$l26 = $t1599 + $t1600;
break 8;
} while (false);
$t1601 = !__ltu64($l67, $l98);
if ($t1601) { break 4; }
$t1602 = __loadF64($l100);
$l26 = $t1602;
break 7;
} while (false);
F48::run(865874381, 6419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1603 = $l44;
if ($t1603) { break 4; }
$t1604 = !__ltu64($l59, $l98);
if ($t1604) { break 3; }
$t1605 = __loadF64((($l49 + (((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t1605;
break 5;
} while (false);
F48::run(865874381, 6424);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1606 = !__ltu64($l59, $l98);
if ($t1606) { break 3; }
$t1607 = !__ltu64($l59, $l73);
if ($t1607) { break 4; }
$l7 = ((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1608 = __loadF64((($l49 + $l7) & 0xFFFFFFFF));
$t1609 = __loadF64((($l29 + $l7) & 0xFFFFFFFF));
$l26 = $t1608 + $t1609;
} while (false);
$l71 = $l138;
$t1610 = ($l9 === 0);
if ($t1610) { break 9; }
} while (false);
$t1611 = ($l35 < 0);
if ($t1611) { break 7; }
$t1612 = __ltu64($l45, $l35);
if ($t1612) { break 7; }
do {
do {
$t1613 = ($l35 !== 0);
if ($t1613) { break 1; }
do {
$t1614 = ($l44 === 0);
if ($t1614) { break 1; }
$t1615 = ($l98 === 0);
if ($t1615) { break 6; }
$t1616 = ($l73 === 0);
if ($t1616) { break 7; }
$t1617 = __loadF64($l49);
$t1618 = __loadF64($l29);
$l71 = $t1617 + $t1618;
break 11;
} while (false);
$t1619 = (((int)(($l98 === 0))) === 0);
if ($t1619) { break 2; }
F48::run(865874381, 6478);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = __add64($l35, -1);
$t1620 = $l44;
if ($t1620) { break 6; }
$t1621 = __ltu64($l35, $l98);
if ($t1621) { break 7; }
F48::run(865874381, 6490);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1622 = __loadF64($l49);
$l71 = $t1622;
break 8;
} while (false);
F48::run(865874381, 6432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6436);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6472);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6475);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1623 = !__ltu64($l35, $l98);
if ($t1623) { break 1; }
$t1624 = __loadF64((($l49 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l71 = $t1624;
break 4;
} while (false);
F48::run(865874381, 6483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1625 = !__ltu64($l35, $l73);
if ($t1625) { break 1; }
$l9 = ((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1626 = __loadF64((($l49 + $l9) & 0xFFFFFFFF));
$t1627 = __loadF64((($l29 + $l9) & 0xFFFFFFFF));
$l71 = $t1626 + $t1627;
break 3;
} while (false);
F48::run(865874381, 6496);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l71 = $l138;
} while (false);
$t1628 = F157::run($l26, $l71);
$l16 = $t1628;
$t1629 = F152::run($l26, $l71);
$l71 = $t1629;
} while (false);
$l7 = ($l14 + 512) & 0xFFFFFFFF;
$t1630 = F1481::run($l7);
$l9 = $t1630;
do {
$t1631 = $l111;
if ($t1631) { break 1; }
$t1632 = (($l9 & 1) === 0);
if ($t1632) { break 1; }
$l60 = 1;
$l9 = 1;
do {
$t1633 = __loadI32($l14 + 584);
$l68 = $t1633;
$t1634 = $l68;
if ($t1634) { break 1; }
$t1635 = __loadI64((($l14 + 528) & 0xFFFFFFFF));
$l35 = $t1635;
$t1636 = __loadI64((($l14 + 520) & 0xFFFFFFFF));
$l9 = (int)((((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t1636) !== 0));
} while (false);
do {
$t1637 = __loadI32($l14 + 592);
$t1638 = $t1637;
if ($t1638) { break 1; }
$t1639 = __loadI64((($l14 + 552) & 0xFFFFFFFF));
$l35 = $t1639;
$t1640 = __loadI64((($l14 + 544) & 0xFFFFFFFF));
$l60 = (int)((((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t1640) !== 0));
} while (false);
$l6 = 1;
do {
$t1641 = __loadI32($l14 + 588);
$t1642 = ($t1641 > 1);
if ($t1642) { break 1; }
$t1643 = __loadI64((($l14 + 576) & 0xFFFFFFFF));
$l35 = $t1643;
$t1644 = __loadI64((($l14 + 568) & 0xFFFFFFFF));
$l6 = (int)((((($l35 < -6917529027641081856)) ? ((__shru64($l35, 56)) & 31) : $t1644) !== 0));
} while (false);
$l56 = 0;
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
$t1645 = ($l9 === 0);
if ($t1645) { break 1; }
$t1646 = F1482::run($l68, $l7, $l63, $l99, $l77);
$l35 = $t1646;
$l56 = __add64($l35, $l65);
$t1647 = (((int)(($l65 < 0))) !== ((int)(($l56 < $l35))));
if ($t1647) { break 2; }
} while (false);
do {
do {
do {
$t1648 = ($l60 === 0);
if ($t1648) { break 1; }
$l60 = (int)(($l65 < 0));
$t1649 = __loadI32($l14 + 592);
$t1650 = F1482::run($t1649, ($l14 + 536) & 0xFFFFFFFF, $l63, $l99, $l77);
$l59 = $t1650;
$l35 = __add64($l59, $l65);
$t1651 = ($l60 === ((int)(($l35 < $l59))));
if ($t1651) { break 2; }
F45::run(865874381, 6584);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1652 = (($l9 & $l6) !== 1);
if ($t1652) { break 2; }
F1483::run(($l11 + 24) & 0xFFFFFFFF, $l7, $l63, $l99, $l77);
$t1653 = __loadI64($l11 + 24);
$l35 = $t1653;
$l59 = __add64($l35, $l65);
$t1654 = (((int)(($l65 < 0))) !== ((int)(($l59 < $l35))));
if ($t1654) { break 4; }
$t1655 = __loadI64($l11 + 32);
$l35 = $t1655;
$t1656 = (int)(($l35 < 0));
$l35 = __add64($l59, $l35);
$t1657 = ($t1656 !== ((int)(($l35 < $l59))));
if ($t1657) { break 5; }
break 6;
} while (false);
$t1658 = (($l6 & ($l9 ^ 1)) !== 1);
if ($t1658) { break 5; }
F1483::run(($l11 + 8) & 0xFFFFFFFF, $l7, $l63, $l99, $l77);
$t1659 = __loadI64($l11 + 8);
$l59 = $t1659;
$l56 = __add64($l59, $l65);
$t1660 = ($l60 === ((int)(($l56 < $l59))));
if ($t1660) { break 6; }
F45::run(865874381, 6635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1661 = ($l9 === 0);
if ($t1661) { break 14; }
$l14 = 0;
$l35 = 0;
$l59 = $l56;
break 6;
} while (false);
F45::run(865874381, 6566);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6610);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 6609);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l26 = $l135;
$t1662 = ($l9 === 0);
if ($t1662) { break 3; }
} while (false);
$l59 = (($l35 < $l56)) ? $l35 : $l56;
$l35 = (($l35 > $l56)) ? $l35 : $l56;
$l14 = 1;
} while (false);
$l26 = $l135;
do {
$t1663 = ($l59 < 0);
if ($t1663) { break 1; }
$l26 = $l135;
$t1664 = __ltu64($l61, $l59);
if ($t1664) { break 1; }
do {
$t1665 = ($l59 !== $l61);
if ($t1665) { break 1; }
$t1666 = !__ltu64($l38, $l81);
if ($t1666) { break 4; }
$t1667 = !__ltu64($l38, $l92);
if ($t1667) { break 5; }
$t1668 = __loadF64($l104);
$t1669 = __loadF64($l103);
$l26 = $t1668 + $t1669;
break 2;
} while (false);
$t1670 = !__ltu64($l59, $l81);
if ($t1670) { break 5; }
$t1671 = __loadF64((($l84 + (((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t1671;
} while (false);
$t1672 = ($l14 === 0);
if ($t1672) { break 7; }
} while (false);
$t1673 = ($l35 < 0);
if ($t1673) { break 6; }
$t1674 = __ltu64($l61, $l35);
if ($t1674) { break 6; }
do {
do {
$t1675 = ($l35 === 0);
if ($t1675) { break 1; }
$l35 = __add64($l35, -1);
$t1676 = !__ltu64($l35, $l81);
if ($t1676) { break 2; }
$t1677 = !__ltu64($l35, $l92);
if ($t1677) { break 6; }
$l14 = ((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1678 = __loadF64((($l84 + $l14) & 0xFFFFFFFF));
$t1679 = __loadF64((($l58 + $l14) & 0xFFFFFFFF));
$l114 = $t1678 + $t1679;
break 14;
} while (false);
$t1680 = ($l81 === 0);
if ($t1680) { break 6; }
$t1681 = __loadF64($l84);
$l114 = $t1681;
break 13;
} while (false);
F48::run(865874381, 6727);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6683);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6688);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6733);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6721);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l114 = $l125;
break 6;
} while (false);
$l114 = $l125;
$l26 = $l135;
break 5;
} while (false);
$t1682 = __ltu64($l35, $l98);
if ($t1682) { break 2; }
F48::run(865874381, 6185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t1683 = !__ltu64($l56, $l98);
if ($t1683) { break 1; }
$t1684 = !__ltu64($l35, $l98);
if ($t1684) { break 2; }
$l14 = (int)(__ltu64($l35, $l73));
$l86 = $l35;
$l35 = $l56;
$t1685 = $l14;
if ($t1685) { break 4; }
F48::run(865874381, 6179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6170);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1686 = !__ltu64($l56, $l98);
if ($t1686) { break 4; }
$l86 = $l56;
$t1687 = __ltu64($l56, $l73);
if ($t1687) { break 1; }
F48::run(865874381, 6194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ((($l86 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1688 = __loadF64((($l49 + $l14) & 0xFFFFFFFF));
$t1689 = __loadF64((($l29 + $l14) & 0xFFFFFFFF));
$l71 = $t1688 + $t1689;
$t1690 = __loadF64((($l49 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t1690;
do {
$t1691 = ($l111 === 0);
if ($t1691) { break 1; }
$l114 = $l139;
$l26 = $l18;
break 2;
} while (false);
$l56 = (__ltu64($l75, $l59)) ? $l75 : $l59;
$t1692 = !__ltu64($l56, $l81);
if ($t1692) { break 5; }
$l35 = (__ltu64($l75, $l107)) ? $l75 : $l107;
$t1693 = !__ltu64($l35, $l81);
if ($t1693) { break 6; }
$t1694 = !__ltu64($l35, $l92);
if ($t1694) { break 7; }
$t1695 = __loadF64((($l84 + (((($l56 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t1695;
$l14 = ((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t1696 = __loadF64((($l84 + $l14) & 0xFFFFFFFF));
$t1697 = __loadF64((($l58 + $l14) & 0xFFFFFFFF));
$l114 = $t1696 + $t1697;
} while (false);
$t1698 = F152::run(0.0, $l71 - $l16);
$l71 = $t1698;
$t1699 = F152::run(0.0, $l114 - $l26);
$l114 = $t1699;
$t1700 = __loadI64($l1 + 3184);
$l35 = $t1700;
$t1701 = !__ltu64($l47, $l35);
if ($t1701) { break 7; }
$t1702 = __loadI32($l1 + 3176);
$l9 = $t1702;
do {
$t1703 = __loadI64($l1 + 3192);
$t1704 = ($t1703 !== 0);
if ($t1704) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l35);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F174::run(($l11 + 920) & 0xFFFFFFFF, $l35, $l35, 1731748763);
$t1705 = __loadI32($l11 + 920);
$l9 = $t1705;
$t1706 = __loadI64($l11 + 928);
$l35 = $t1706;
$t1707 = __loadI64($l11 + 936);
__storeI64($l1 + 3192, $t1707);
__storeI64($l1 + 3184, $l35);
__storeI32($l1 + 3180, 0);
__storeI32($l1 + 3176, $l9);
} while (false);
$l14 = ($l47 & 0xFFFFFFFF);
$l7 = __mul32($l14, 136);
$l9 = ($l9 + $l7) & 0xFFFFFFFF;
__storeF64($l9 + 32, $l114);
__storeF64($l9 + 24, $l71);
__storeF64($l9 + 16, $l26);
__storeF64($l9 + 8, $l16);
__storeI328($l9, 1);
$t1708 = __loadI32($l51);
__storeF64((((($t1708 + $l7) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l16 + ($l4 * $l71));
$l16 = $l26 + ($l15 * $l114);
} while (false);
$t1709 = __loadI32($l1 + 3176);
__storeF64((((($t1709 + (__mul32($l14, 136))) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l16);
$t1710 = __loadI64($l1 + 3184);
$l35 = $t1710;
$t1711 = !__ltu64($l47, $l35);
if ($t1711) { break 7; }
$t1712 = __loadI32($l1 + 3176);
$l9 = $t1712;
do {
$t1713 = __loadI64($l1 + 3192);
$t1714 = ($t1713 !== 0);
if ($t1714) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l35);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F174::run(($l11 + 920) & 0xFFFFFFFF, $l35, $l35, 1731748763);
$t1715 = __loadI32($l11 + 920);
$l9 = $t1715;
$t1716 = __loadI64($l11 + 928);
$l35 = $t1716;
$t1717 = __loadI64($l11 + 936);
__storeI64($l1 + 3192, $t1717);
__storeI64($l1 + 3184, $l35);
__storeI32($l1 + 3180, 0);
__storeI32($l1 + 3176, $l9);
} while (false);
$l14 = __mul32((($l47 & 0xFFFFFFFF)), 136);
__storeF64((((($l9 + $l14) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l4);
$t1718 = __loadI32($l51);
__storeF64((((($t1718 + $l14) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l15);
$t1719 = __loadI32($l51);
__storeI328((((($t1719 + $l14) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
$l35 = $l48;
continue 2;
} while (false);
break;
}
F48::run(865874381, 6191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6817);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5955);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5883);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1720 = ($l25 === 0);
if ($t1720) { break 1; }
$l21 = 1;
$t1721 = F152::run(($l121) ? $l120 : (0.0), $l126);
$l24 = $t1721;
} while (false);
$t1722 = __loadI64($l11 + 4520);
__storeI64($l11 + 936, $t1722);
$t1723 = __loadI64($l11 + 4512);
__storeI64($l11 + 928, $t1723);
$t1724 = __loadI64($l11 + 4504);
__storeI64($l11 + 920, $t1724);
F1484::run($l0, $l1, $l2, 5, $l3, $l12, ($l11 + 22528) & 0xFFFFFFFF, ($l11 + 22496) & 0xFFFFFFFF, ($l11 + 22464) & 0xFFFFFFFF, $l22, $l126, $l21, $l24, $l5, $l20, $l34, $l53, $l52, ($l11 + 22440) & 0xFFFFFFFF, ($l11 + 920) & 0xFFFFFFFF);
do {
$t1725 = __loadI64($l11 + 22456);
$t1726 = ($t1725 < 1);
if ($t1726) { break 1; }
F64::run(($l11 + 22440) & 0xFFFFFFFF);
} while (false);
F1315::run($l1, $l55);
F1485::run($l1, $l54);
__storeF64($l1 + 3512, $l27);
$__bloodpdfEngineG0 = ($l11 + 22560) & 0xFFFFFFFF;
return;
} while (false);
__storeI64((($l7 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l48);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l35 = $l107;
continue 1;
}
} while (false);
F45::run(865874381, 5390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5089);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 4879);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4855);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1727 = __loadF64($l11 + 7816);
$l114 = $t1727;
} while (false);
do {
do {
do {
do {
do {
$t1728 = ($l6 === 0);
if ($t1728) { break 1; }
$t1729 = !__ltu64($l107, $l77);
if ($t1729) { break 3; }
$t1730 = __loadF64((($l123 + $l90) & 0xFFFFFFFF));
$t1731 = F152::run($t1730, $l136 + $l137);
$l133 = $t1731;
break 2;
} while (false);
do {
$t1732 = ($l87 === 0);
if ($t1732) { break 1; }
$t1733 = F152::run($l114, $l136 + $l138);
$l133 = $t1733;
break 2;
} while (false);
$t1734 = __loadF64($l11 + 7816);
$l133 = $t1734;
} while (false);
$t1735 = __loadF64($l11 + 7816);
$l136 = \abs(($l133 - $t1735));
$l60 = 1;
$t1736 = __loadI32($l1 + 3584);
$t1737 = $l6 & ((int)(($t1736 < 10)));
if ($t1737) { break 3; }
do {
$t1738 = ($l136 > (0.01));
if ($t1738) { break 1; }
$t1739 = __loadI328U($l9 + 3108);
$l117 = ((int)(($t1739 === 2))) & $l117;
} while (false);
$t1740 = (($l117 & 1) === 0);
if ($t1740) { break 2; }
$t1741 = __loadI32($l1 + 3572);
$t1742 = ($t1741 > 5);
if ($t1742) { break 2; }
$t1743 = (($l100 & 14) === 4);
if ($t1743) { break 3; }
$t1744 = F1477::run($l1, $l49, 0);
$l60 = $l116 | $t1744;
break 3;
} while (false);
F48::run(865874381, 5196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = $l116;
} while (false);
do {
do {
do {
$t1745 = (($l23 & $l60) !== 1);
if ($t1745) { break 1; }
$t1746 = __loadI32($l1 + 3588);
$l9 = ($t1746 + 1) & 0xFFFFFFFF;
$t1747 = ($l9 === 0);
if ($t1747) { break 2; }
__storeI32($l1 + 3588, $l9);
break 3;
} while (false);
$t1748 = (($l60 & 1) === 0);
if ($t1748) { break 2; }
__storeF64($l11 + 7784, $l133);
__storeI64($l11 + 7776, 1);
$l114 = 0.0;
$l87 = 1;
$l100 = 1;
break 3;
} while (false);
F45::run(865874381, 5276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l114 = 0.0;
$l100 = 1;
$l87 = 0;
$t1749 = (((int)(($l136 > (0.01)))) === 0);
if ($t1749) { break 1; }
F1478::run($l1, $l2, ($l11 + 7792) & 0xFFFFFFFF, $l133);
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
$t1750 = !__ltu64($l107, $l81);
if ($t1750) { break 1; }
$t1751 = !__ltu64($l67, $l81);
if ($t1751) { break 2; }
$l9 = $l87 ^ 1;
F1486::run($l1, ($l11 + 7896) & 0xFFFFFFFF, ($l93 + (__mul32($l46, 88))) & 0xFFFFFFFF, ($l93 + (__mul32((($l67 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF, $l9);
do {
$t1752 = $l9 & 1;
if ($t1752) { break 1; }
do {
$l46 = ($l112 | $l6) & 1;
$t1753 = ($l46 === 0);
if ($t1753) { break 1; }
F500::run(($l11 + 4648) & 0xFFFFFFFF, $l1, $l44);
do {
$t1754 = (($l112 & 1) === 0);
if ($t1754) { break 1; }
$t1755 = __loadI32($l11 + 22256);
$t1756 = __loadI64($l11 + 22264);
$l35 = $t1756;
F1487::run(($l11 + 4648) & 0xFFFFFFFF, $l108, $l73, $l72, $l48, (($l35 === 0)) ? 1298368 : $t1755, $l35, $l105, $l83, $l18, $l16, (int)((($l28 & 255) !== 0)));
} while (false);
do {
$t1757 = ($l6 === 0);
if ($t1757) { break 1; }
F142::run(($l11 + 4616) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF, $l18);
F143::run(($l11 + 4584) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF);
F510::run(($l11 + 4552) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF, $l18);
do {
do {
$t1758 = __loadI328U($l11 + 7723);
$t1759 = ($t1758 !== 1);
if ($t1759) { break 1; }
$t1760 = __loadF64($l11 + 7520);
$l133 = $t1760;
break 2;
} while (false);
__storeI64($l11 + 7536, 0);
__storeF64($l11 + 7520, $l125);
$l133 = $l125;
} while (false);
$t1761 = __loadI32($l11 + 7968);
$t1762 = __loadI64($l11 + 7976);
$l35 = $t1762;
$t1763 = __loadF64($l11 + 4552);
$t1764 = __loadF64($l11 + 4584);
$t1765 = __loadF64($l11 + 4616);
$t1766 = __loadF64($l11 + 4568);
$t1767 = __loadF64($l11 + 4600);
$t1768 = __loadF64($l11 + 4632);
F1488::run(($l11 + 920) & 0xFFFFFFFF, (($l35 === 0)) ? 1298368 : $t1761, $l35, $l118, $l61, $l59, $l47, ($t1763 + $t1764) + $t1765, ($t1766 + $t1767) + $t1768, $l125, $l133);
do {
$t1769 = __loadI64($l11 + 6736);
$t1770 = ($t1769 === 0);
if ($t1770) { break 1; }
$t1771 = __loadI6432U($l11 + 6720);
F85::run($t1771);
} while (false);
$t1772 = __loadI64($l11 + 936);
__storeI64($l130 + 16, $t1772);
$t1773 = __loadI64($l11 + 928);
__storeI64($l130 + 8, $t1773);
$t1774 = __loadI64($l11 + 920);
__storeI64($l130, $t1774);
$t1775 = __loadI32($l11 + 22232);
$t1776 = __loadI64($l11 + 22240);
$l35 = $t1776;
F1489::run(($l11 + 920) & 0xFFFFFFFF, (($l35 === 0)) ? 1298368 : $t1775, $l35, $l59, $l47);
$t1777 = __loadI32($l11 + 6768);
$t1778 = __loadI64($l11 + 6776);
$t1779 = __loadI64($l11 + 6784);
F1024::run($t1777, $t1778, $t1779);
$t1780 = __loadI64($l11 + 936);
__storeI64($l129 + 16, $t1780);
$t1781 = __loadI64($l11 + 928);
__storeI64($l129 + 8, $t1781);
$t1782 = __loadI64($l11 + 920);
__storeI64($l129, $t1782);
__storeI328($l11 + 7726, 0);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 920) & 0xFFFFFFFF, ($l11 + 4648) & 0xFFFFFFFF, 3128);
$t1783 = F139::run($l1, ($l11 + 920) & 0xFFFFFFFF);
$l60 = $t1783;
$t1784 = __loadI64($l1 + 1424);
$l35 = $t1784;
$t1785 = !__ltu64($l49, $l35);
if ($t1785) { break 5; }
$t1786 = __loadI32($l1 + 1416);
$l9 = $t1786;
do {
$t1787 = __loadI64($l1 + 1432);
$t1788 = ($t1787 !== 0);
if ($t1788) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l35);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F528::run(($l11 + 920) & 0xFFFFFFFF, $l35, $l35, 1731748763);
$t1789 = __loadI32($l11 + 920);
$l9 = $t1789;
$t1790 = __loadI64($l11 + 928);
$l35 = $t1790;
$t1791 = __loadI64($l11 + 936);
__storeI64($l1 + 1432, $t1791);
__storeI64($l1 + 1424, $l35);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l49 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l60);
} while (false);
$t1792 = __loadI32($l1 + 3584);
$l9 = $t1792;
$l60 = ($l9 + $l6) & 0xFFFFFFFF;
$t1793 = ($l60 < $l9);
if ($t1793) { break 5; }
__storeI32($l1 + 3584, $l60);
$l9 = $l99 & $l96;
$t1794 = __loadF64($l11 + 7808);
F955::run(($l11 + 920) & 0xFFFFFFFF, $l1, $l2, $l49, $l18, $l4, ($l11 + 22440) & 0xFFFFFFFF, $l9 ^ 1, ($l9) ? (0.0) : $t1794, ($l11 + 7776) & 0xFFFFFFFF, $l93, $l81, $l107);
$t1795 = __loadI32($l11 + 7824);
$t1796 = __loadI64($l11 + 7832);
$t1797 = __loadI64($l11 + 7840);
F476::run($t1795, $t1796, $t1797);
__copy($__bloodpdfEngineM, ($l11 + 7792) & 0xFFFFFFFF, ($l11 + 920) & 0xFFFFFFFF, 104);
$t1798 = __loadI32($l1 + 3584);
$l9 = $t1798;
$l6 = ($l9 - $l6) & 0xFFFFFFFF;
$t1799 = ($l6 > $l9);
if ($t1799) { break 6; }
__storeI32($l1 + 3584, $l6);
$t1800 = ($l46 === 0);
if ($t1800) { break 1; }
$t1801 = __loadI64($l1 + 1424);
$l35 = $t1801;
$t1802 = !__ltu64($l49, $l35);
if ($t1802) { break 7; }
$t1803 = __loadI32($l1 + 1416);
$l9 = $t1803;
do {
$t1804 = __loadI64($l1 + 1432);
$t1805 = ($t1804 !== 0);
if ($t1805) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l35);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F528::run(($l11 + 920) & 0xFFFFFFFF, $l35, $l35, 1731748763);
$t1806 = __loadI32($l11 + 920);
$l9 = $t1806;
$t1807 = __loadI64($l11 + 928);
$l35 = $t1807;
$t1808 = __loadI64($l11 + 936);
__storeI64($l1 + 1432, $t1808);
__storeI64($l1 + 1424, $l35);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l49 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l44);
} while (false);
do {
do {
do {
$t1809 = ($l47 !== 1);
if ($t1809) { break 1; }
$t1810 = ($l57 !== 7);
if ($t1810) { break 1; }
$t1811 = ($l101 === 0);
if ($t1811) { break 1; }
$t1812 = $l102;
if ($t1812) { break 2; }
} while (false);
$t1813 = __loadF64($l11 + 7816);
$t1814 = F1490::run((int)(($l102 === 0)), (int)(($l101 === 0)), $l57, $l17, ($l100) ? $t1813 : $l114, $l71, $l26, 0, 0);
$l4 = $t1814;
break 2;
} while (false);
$t1815 = __loadI32($l1 + 256);
$t1816 = __loadI64($l1 + 264);
$l35 = $t1816;
$t1817 = F87::run(($l11 + 7792) & 0xFFFFFFFF, $l26, $l115, (($l35 === 0)) ? 1298368 : $t1815, $l35);
$l4 = $t1817;
$t1818 = !__ltu64($l107, $l75);
if ($t1818) { break 8; }
$t1819 = !__ltu64($l59, $l61);
if ($t1819) { break 9; }
$t1820 = __loadF64((($l37 + (((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1821 = __loadF64((($l113 + $l90) & 0xFFFFFFFF));
$t1822 = F152::run($t1821, $l4);
$t1823 = F152::run($l71, $t1820 - $t1822);
$l4 = $t1823;
} while (false);
do {
do {
do {
$t1824 = ((($l84 | $l79) & 255) === 0);
if ($t1824) { break 1; }
do {
$t1825 = $l84 & 255;
if ($t1825) { break 1; }
$t1826 = __loadF64($l11 + 7808);
$l15 = ($l18 - $t1826) - $l132;
$l15 = ($l28 & 255) ? $l15 : ((($l15 >= (0.0))) ? $l15 : (0.0));
break 3;
} while (false);
do {
$t1827 = $l79;
if ($t1827) { break 1; }
$t1828 = __loadF64($l11 + 7808);
$l17 = $l18 - $t1828;
$l15 = ($l28 & 255) ? (((($l17 - $l15) >= (0.0))) ? $l15 : $l17) : $l15;
break 3;
} while (false);
do {
do {
do {
do {
$t1829 = (($l119 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t1829 === 0) { break 3; } elseif ($t1829 === 1) { break 6; } elseif ($t1829 === 2) { break 2; } elseif ($t1829 === 3) { break 1; } else { break 4; }
} while (false);
$t1830 = __loadF64($l11 + 7808);
$l15 = $l15 + (((($l18 - $t1830) - $l15) - $l132) * (0.5));
break 5;
} while (false);
$t1831 = __loadF64($l11 + 7808);
$l15 = ($l18 - $t1831) - $l132;
break 4;
} while (false);
$t1832 = $l28 & 255;
if ($t1832) { break 4; }
$t1833 = __loadF64($l11 + 7808);
$l15 = ($l18 - $t1833) - $l132;
break 16;
} while (false);
$t1834 = (($l28 & 255) === 0);
if ($t1834) { break 15; }
$t1835 = __loadF64($l11 + 7808);
$l15 = ($l18 - $t1835) - $l132;
break 3;
} while (false);
$t1836 = __loadF64($l11 + 7808);
$l15 = $l18 - $t1836;
$l15 = (($l15 >= (0.0))) ? ($l15 * (0.5)) : (($l28 & 255) ? $l15 : (0.0));
} while (false);
$t1837 = (($l28 & 255) === 0);
if ($t1837) { break 13; }
} while (false);
$l35 = __add64($l105, $l83);
$t1838 = __ltu64($l35, $l105);
if ($t1838) { break 9; }
$l105 = __add64($l35, -1);
$t1839 = __ltu64($l35, $l105);
if ($t1839) { break 10; }
$t1840 = __loadI64($l11 + 12008);
$t1841 = !__ltu64($l105, $t1840);
if ($t1841) { break 11; }
break 13;
} while (false);
F48::run(865874381, 5412);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5413);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5536);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 5567);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 5592);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5603);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5650);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5645);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 5795);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 5794);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5792);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1842 = __loadI64($l11 + 12008);
$t1843 = __ltu64($l105, $t1842);
if ($t1843) { break 1; }
F48::run(865874381, 5801);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t1844 = __loadI64($l11 + 8000);
$t1845 = !__ltu64($l59, $t1844);
if ($t1845) { break 1; }
$t1846 = __loadI32($l11 + 12000);
$t1847 = __loadF64((($t1846 + (((($l105 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1848 = __loadF64($l11 + 7792);
$t1849 = __loadI32($l11 + 7992);
$t1850 = __loadF64((($t1849 + (((($l59 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1851 = __loadF64($l11 + 7800);
F113::run($l1, ($l11 + 7792) & 0xFFFFFFFF, ($l15 + $t1847) - $t1848, ($l4 + $t1850) - $t1851);
do {
$t1852 = $l43 & 255;
if ($t1852) { break 1; }
$t1853 = ($l106 === 2294967296);
if ($t1853) { break 1; }
$t1854 = F147::run(($l11 + 7792) & 0xFFFFFFFF, $l127);
$l35 = $t1854;
$t1855 = __loadI64($l1 + 3088);
$l56 = $t1855;
$t1856 = !__ltu64($l35, $l56);
if ($t1856) { break 4; }
$t1857 = __loadI32($l1 + 3080);
$l9 = $t1857;
do {
$t1858 = __loadI64($l1 + 3096);
$t1859 = ($t1858 !== 0);
if ($t1859) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F148::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
$t1860 = __loadI32($l11 + 920);
$l9 = $t1860;
$t1861 = __loadI64($l11 + 928);
$l56 = $t1861;
$t1862 = __loadI64($l11 + 936);
__storeI64($l1 + 3096, $t1862);
__storeI64($l1 + 3088, $l56);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l9);
} while (false);
__storeI32((((($l9 + (__mul32((($l35 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l106);
} while (false);
F871::run($l1, ($l11 + 7792) & 0xFFFFFFFF, $l8, $l10, (int)((($l28 & 255) !== 0)));
__copy($__bloodpdfEngineM, $l128, ($l11 + 7792) & 0xFFFFFFFF, 104);
$t1863 = !__ltu64($l107, $l86);
if ($t1863) { break 4; }
do {
$t1864 = ($l103 === 0);
if ($t1864) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l86);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l36);
F585::run(($l11 + 920) & 0xFFFFFFFF, $l86, $l86, 1731748763);
__storeI32($l11 + 11980, 0);
$t1865 = __loadI64($l11 + 936);
__storeI64($l11 + 11992, $t1865);
$t1866 = __loadI64($l11 + 928);
__storeI64($l11 + 11984, $t1866);
$t1867 = __loadI32($l11 + 920);
$l36 = $t1867;
__storeI32($l11 + 11976, $l36);
} while (false);
do {
$l9 = ($l36 + $l104) & 0xFFFFFFFF;
$t1868 = __loadI328U($l9);
$t1869 = ($t1868 !== 1);
if ($t1869) { break 1; }
F573::run($l9);
} while (false);
__storeI328($l9, 1);
__copy($__bloodpdfEngineM, ($l9 + 1) & 0xFFFFFFFF, ($l11 + 809) & 0xFFFFFFFF, 111);
continue 2;
} while (false);
break;
}
F48::run(865874381, 5808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 5856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4806);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4758);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4749);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1870 = $l106;
if ($t1870) { break 2; }
} while (false);
do {
$t1871 = $l99;
if ($t1871) { break 1; }
do {
$l87 = (int)((($l44 & 255) === 1));
$t1872 = $l87 | ($l21 ^ 1);
if ($t1872) { break 1; }
$t1873 = (($l44 & 6) !== 2);
if ($t1873) { break 2; }
break 3;
} while (false);
$t1874 = $l87;
if ($t1874) { break 2; }
} while (false);
do {
do {
do {
$t1875 = !__ltu64($l35, $l62);
if ($t1875) { break 1; }
$t1876 = __loadI328U($l6);
$t1877 = ($t1876 === 0);
if ($t1877) { break 4; }
do {
$t1878 = !__ltu64($l35, $l67);
if ($t1878) { break 1; }
$t1879 = !__ltu64($l56, $l92);
if ($t1879) { break 3; }
$t1880 = __loadF64($l46);
$l44 = ($l57 << (3 & 31)) & 0xFFFFFFFF;
$l57 = ($l58 + $l44) & 0xFFFFFFFF;
$t1881 = __loadF64($l57);
F1491::run(($l11 + 184) & 0xFFFFFFFF, $l1, $l2, ($l11 + 8016) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, $t1880, $t1881, $l56, $l104, $l107, ($l11 + 22440) & 0xFFFFFFFF);
$t1882 = __loadI64($l11 + 184);
$t1883 = ($t1882 !== 1);
if ($t1883) { break 5; }
$t1884 = __loadI64($l11 + 192);
$l56 = $t1884;
__storeI64($l36, $l56);
$t1885 = __loadF64($l57);
$l18 = \unpack('e', \pack('q', $l56))[1];
$t1886 = (($t1885 + (0.01)) < $l18);
if ($t1886) { break 4; }
$t1887 = ((int)(($l4 < (0.0)))) & ((int)(($l18 > (0.0))));
if ($t1887) { break 4; }
break 5;
} while (false);
F48::run(865874381, 4558);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 4561);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l57 = ($l103 + $l44) & 0xFFFFFFFF;
$t1888 = __loadF64($l57);
$t1889 = F152::run($t1888, $l18);
__storeF64($l57, $t1889);
$l79 = 1;
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 112) & 0xFFFFFFFF;
$l46 = ($l46 + 8) & 0xFFFFFFFF;
$l36 = ($l36 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
$t1890 = __loadI64((($l44 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l47 = $t1890;
$t1891 = !__ltu64($l47, $l62);
if ($t1891) { break 1; }
$l105 = __add64($l35, 1);
$t1892 = __loadI64((((($l6 + (__mul32((($l47 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF));
$l59 = $t1892;
$l9 = $l46;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1893 = (((int)(($l35 === 0))) === 0);
if ($t1893) { break 1; }
$l35 = 0;
break 5;
} while (false);
$t1894 = __loadI64($l9);
$l56 = $t1894;
$t1895 = !__ltu64($l56, $l62);
if ($t1895) { break 3; }
$t1896 = __loadI64((((($l6 + (__mul32((($l56 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF));
$t1897 = !__ltu64($l59, $t1896);
if ($t1897) { break 4; }
__storeI64((($l9 + 8) & 0xFFFFFFFF), $l56);
$l35 = __add64($l35, -1);
$l9 = ($l9 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 3607);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3621);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64((($l44 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l47);
$l46 = ($l46 + 8) & 0xFFFFFFFF;
$l35 = $l105;
continue 1;
}
} while (false);
F48::run(865874381, 3226);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3571);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3541);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3535);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3486);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3461);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3423);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3419);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3363);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3222);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 3193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1898 = __loadI6432U($l11 + 8192);
F85::run($t1898);
continue 1;
}
} while (false);
F48::run(865874381, 3039);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3033);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3022);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1899 = __loadF64((($l102 + $l6) & 0xFFFFFFFF));
$l17 = $l15 + $t1899;
} while (false);
$t1900 = !__ltu64($l35, $l107);
if ($t1900) { break 4; }
$l44 = ($l58 + $l6) & 0xFFFFFFFF;
$t1901 = __loadF64($l44);
$t1902 = F152::run($t1901, $l17);
__storeF64($l44, $t1902);
} while (false);
$l4 = $l15 + $l4;
do {
do {
$t1903 = __loadI328U((($l49 + $l9) & 0xFFFFFFFF));
$t1904 = $t1903;
if ($t1904) { break 1; }
$t1905 = !__ltu64($l35, $l95);
if ($t1905) { break 6; }
$t1906 = __loadI328U((($l106 + $l9) & 0xFFFFFFFF));
$t1907 = F1469::run($t1906, $l21);
$t1908 = $t1907 & 1;
if ($t1908) { break 2; }
break 3;
} while (false);
$t1909 = __loadF64((($l40 + $l6) & 0xFFFFFFFF));
$t1910 = F157::run($l4, $t1909);
$l4 = $t1910;
} while (false);
$t1911 = !__ltu64($l35, $l107);
if ($t1911) { break 5; }
$l44 = ($l87 + $l6) & 0xFFFFFFFF;
do {
$l84 = ($l99 + $l9) & 0xFFFFFFFF;
$t1912 = __loadI328U($l84);
$t1913 = $t1912;
if ($t1913) { break 1; }
$t1914 = __loadF64($l44);
$t1915 = F152::run($t1914, $l4);
__storeF64($l44, $t1915);
break 2;
} while (false);
__storeF64($l44, $l4);
__storeI328($l84, 0);
} while (false);
do {
$t1916 = __loadI328U($l57);
$t1917 = $t1916;
if ($t1917) { break 1; }
$t1918 = !__ltu64($l35, $l107);
if ($t1918) { break 6; }
$t1919 = __loadI328U((($l99 + $l9) & 0xFFFFFFFF));
$t1920 = $t1919;
if ($t1920) { break 1; }
$l57 = ($l87 + $l6) & 0xFFFFFFFF;
$t1921 = __loadF64($l57);
$t1922 = __loadF64((($l58 + $l6) & 0xFFFFFFFF));
$l4 = $t1922;
$t1923 = (((int)(($t1921 < $l4))) === 0);
if ($t1923) { break 1; }
__storeF64($l57, $l4);
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 3064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3077);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3091);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 3124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l84 = ($l46 + $l9) & 0xFFFFFFFF;
$t1924 = __loadI64((($l84 + 32) & 0xFFFFFFFF));
$t1925 = ($t1924 !== 1);
if ($t1925) { break 1; }
$t1926 = __loadI64((($l84 + 24) & 0xFFFFFFFF));
$l56 = $t1926;
$t1927 = !__ltu64($l56, $l61);
if ($t1927) { break 1; }
$l93 = ($l56 & 0xFFFFFFFF);
$t1928 = __loadI328U((($l7 + $l93) & 0xFFFFFFFF));
$t1929 = $t1928;
if ($t1929) { break 1; }
do {
do {
do {
do {
$t1930 = !__ltu64($l35, $l105);
if ($t1930) { break 1; }
$t1931 = __loadI328U($l6);
$t1932 = ($t1931 === 0);
if ($t1932) { break 5; }
$t1933 = __loadI328U((($l84 + 48) & 0xFFFFFFFF));
$l101 = $t1933;
$t1934 = __loadI32((($l84 + 44) & 0xFFFFFFFF));
$l84 = $t1934;
$t1935 = __loadI32((($l6 + 96) & 0xFFFFFFFF));
F111::run(($l11 + 920) & 0xFFFFFFFF, $t1935, $l68);
do {
$t1936 = __loadI64($l1 + 264);
$l59 = $t1936;
$t1937 = __ltu64($l84, $l59);
if ($t1937) { break 1; }
F48::run(865874381, 2768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1938 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$t1939 = __loadF64($l11 + 920);
$l17 = $t1939;
$t1940 = __loadF64($l11 + 936);
$l15 = $t1940;
$l4 = ($t1938 + $l17) + $l15;
$t1941 = __loadI32($l1 + 256);
$l96 = $t1941;
$l84 = ($l96 + (__mul32($l84, 3128))) & 0xFFFFFFFF;
$l33 = $l101 & 1;
$t1942 = $l33;
if ($t1942) { break 2; }
$t1943 = __loadI328U($l84 + 3074);
$t1944 = F604::run($l31, $t1943);
$t1945 = (($t1944 & 255) !== 7);
if ($t1945) { break 4; }
do {
$t1946 = __loadI328U($l84 + 3078);
$t1947 = ($t1946 !== 1);
if ($t1947) { break 1; }
$t1948 = __loadI328U($l84 + 3035);
$t1949 = (($t1948 & 30) === 6);
if ($t1949) { break 5; }
} while (false);
$t1950 = __loadI328U((($l84 + 1608) & 0xFFFFFFFF));
$t1951 = ($t1950 === 0);
if ($t1951) { break 4; }
$t1952 = __loadI328U((($l84 + 1656) & 0xFFFFFFFF));
$t1953 = ($t1952 === 0);
if ($t1953) { break 4; }
break 3;
} while (false);
F48::run(865874381, 2749);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1954 = ($l116 === 0);
if ($t1954) { break 2; }
} while (false);
$t1955 = F87::run(($l6 + 8) & 0xFFFFFFFF, $l15, $l115, $l96, $l59);
$l15 = $t1955;
$t1956 = !__ltu64($l35, $l75);
if ($t1956) { break 3; }
__storeF64($l57, $l15);
$l96 = ($l93 << (3 & 31)) & 0xFFFFFFFF;
$l101 = ($l37 + $l96) & 0xFFFFFFFF;
$t1957 = __loadF64($l101);
$l15 = $l15 + $l17;
$t1958 = F152::run($t1957, $l15);
__storeF64($l101, $t1958);
$l101 = ($l100 + $l96) & 0xFFFFFFFF;
$t1959 = __loadF64($l101);
$l17 = $l4 - $l15;
$t1960 = F152::run($t1959, $l17);
__storeF64($l101, $t1960);
do {
do {
$t1961 = $l21;
if ($t1961) { break 1; }
$t1962 = __loadI328U((($l49 + $l93) & 0xFFFFFFFF));
$t1963 = ($t1962 !== 1);
if ($t1963) { break 2; }
} while (false);
$t1964 = !__ltu64($l56, $l67);
if ($t1964) { break 6; }
$t1965 = __loadI328U((($l36 + $l93) & 0xFFFFFFFF));
$t1966 = $t1965;
if ($t1966) { break 1; }
$t1967 = __loadF64($l44);
$l17 = $t1967 - $l15;
} while (false);
$l101 = ($l102 + $l96) & 0xFFFFFFFF;
$t1968 = __loadF64($l101);
$t1969 = F152::run($t1968, $l17);
__storeF64($l101, $t1969);
} while (false);
$t1970 = !__ltu64($l56, $l67);
if ($t1970) { break 5; }
$t1971 = !__ltu64($l56, $l95);
if ($t1971) { break 6; }
$t1972 = __loadI328U((($l106 + $l93) & 0xFFFFFFFF));
$l101 = $t1972;
do {
$t1973 = __loadI328U((($l36 + $l93) & 0xFFFFFFFF));
$l96 = $t1973;
$t1974 = F1469::run($l96, $l21);
$t1975 = (($t1974 & 1) === 0);
if ($t1975) { break 1; }
$l15 = $l4;
do {
$t1976 = $l96 & 255;
if ($t1976) { break 1; }
$t1977 = !__ltu64($l35, $l86);
if ($t1977) { break 9; }
$t1978 = __loadF64($l44);
$l15 = $t1978;
$t1979 = __loadI328U((($l49 + $l93) & 0xFFFFFFFF));
$t1980 = $t1979;
if ($t1980) { break 1; }
$t1981 = !__ltu64($l56, $l107);
if ($t1981) { break 10; }
$t1982 = __loadI328U((($l99 + $l93) & 0xFFFFFFFF));
$t1983 = $t1982;
if ($t1983) { break 1; }
do {
do {
$l96 = $l101 & 255;
$t1984 = ((int)(($l96 === 1))) | $l90;
if ($t1984) { break 1; }
$t1985 = (($l101 & 6) === 2);
if ($t1985) { break 2; }
break 3;
} while (false);
$t1986 = ($l96 !== 1);
if ($t1986) { break 2; }
} while (false);
do {
$t1987 = $l33;
if ($t1987) { break 1; }
$t1988 = __loadI328U((($l84 + 1560) & 0xFFFFFFFF));
$t1989 = $t1988;
if ($t1989) { break 2; }
} while (false);
$t1990 = __loadF64((($l87 + (($l93 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t1991 = F157::run($l15, $t1990);
$l15 = $t1991;
} while (false);
$t1992 = !__ltu64($l56, $l107);
if ($t1992) { break 10; }
$l84 = ($l58 + (($l93 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1993 = __loadF64($l84);
$t1994 = F152::run($t1993, $l15);
__storeF64($l84, $t1994);
} while (false);
do {
do {
$t1995 = __loadI328U((($l49 + $l93) & 0xFFFFFFFF));
$t1996 = $t1995;
if ($t1996) { break 1; }
$t1997 = F1469::run($l101, $l21);
$t1998 = $t1997 & 1;
if ($t1998) { break 2; }
break 3;
} while (false);
$t1999 = __loadF64((($l40 + (($l93 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t2000 = F157::run($l4, $t1999);
$l4 = $t2000;
} while (false);
$t2001 = !__ltu64($l56, $l107);
if ($t2001) { break 10; }
$l84 = ($l87 + (($l93 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$l93 = ($l99 + $l93) & 0xFFFFFFFF;
$t2002 = __loadI328U($l93);
$t2003 = $t2002;
if ($t2003) { break 1; }
$t2004 = __loadF64($l84);
$t2005 = F152::run($t2004, $l4);
__storeF64($l84, $t2005);
break 2;
} while (false);
__storeF64($l84, $l4);
__storeI328($l93, 0);
} while (false);
$l35 = __add64($l35, 1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
$l6 = ($l6 + 112) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l44 = ($l44 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(865874381, 2819);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2859);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2880);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2884);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2897);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2915);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2938);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2963);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2623);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t2006 = $l57 & 1;
if ($t2006) { break 1; }
$l57 = 0;
do {
$t2007 = $l93 & 1;
if ($t2007) { break 1; }
F814::run(($l11 + 200) & 0xFFFFFFFF, $l19, $l84);
$t2008 = __loadI64($l1 + 1624);
$t2009 = !__ltu64($l84, $t2008);
if ($t2009) { break 3; }
$t2010 = __loadI64($l11 + 216);
$l35 = $t2010;
$t2011 = __loadI64($l11 + 208);
$l56 = $t2011;
$t2012 = __loadI32($l11 + 204);
$l9 = $t2012;
$t2013 = __loadI32($l11 + 200);
__storeI32($l11 + 4072, $t2013);
__storeI32($l11 + 4076, $l9);
__storeI64($l11 + 4080, $l56);
__storeI64($l11 + 4088, $l35);
$t2014 = __loadI32($l1 + 1616);
$t2015 = __loadI328U((((($t2014 + (__mul32($l84, 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t2016 = F1119::run(($l11 + 4072) & 0xFFFFFFFF, $t2015);
$l57 = $t2016;
$t2017 = ($l35 < 1);
if ($t2017) { break 1; }
F64::run(($l11 + 4072) & 0xFFFFFFFF);
} while (false);
$t2018 = __loadI64($l1 + 264);
$t2019 = !__ltu64($l44, $t2018);
if ($t2019) { break 4; }
$t2020 = __loadF64($l68);
$l4 = $t2020;
do {
$t2021 = __loadI32($l1 + 256);
$l9 = ($t2021 + (__mul32($l44, 3128))) & 0xFFFFFFFF;
$t2022 = __loadI328U($l9 + 3078);
$t2023 = ($t2022 !== 1);
if ($t2023) { break 1; }
$t2024 = __loadI328U($l9 + 3035);
$t2025 = (($t2024 & 30) === 6);
if ($t2025) { break 2; }
} while (false);
do {
do {
$t2026 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$l44 = $t2026;
$t2027 = $l44;
if ($t2027 === 0) { break 2; } elseif ($t2027 === 1) { break 1; } elseif ($t2027 === 2) { break 2; } else { break 1; }
} while (false);
$t2028 = ($l44 !== 3);
if ($t2028) { break 2; }
$t2029 = __loadF64((($l9 + 1480) & 0xFFFFFFFF));
$t2030 = ($t2029 == (0.0));
if ($t2030) { break 2; }
} while (false);
do {
$t2031 = __loadI328U((($l9 + 1560) & 0xFFFFFFFF));
$t2032 = ((int)(($t2031 !== 0))) | ($l36 ^ 1);
if ($t2032) { break 1; }
$t2033 = $l57 & 1;
if ($t2033) { break 2; }
$t2034 = F867::run($l9);
$t2035 = (($t2034 & 1) === 0);
if ($t2035) { break 2; }
} while (false);
$t2036 = F1066::run($l9, 0.0, -1.0, $l26, $l18, $l17, $l15);
$t2037 = F157::run($l4, $l114 + ($l71 + (((($t2036 + $l26) + $l18) + $l17) + $l15)));
$l4 = $t2037;
} while (false);
__storeF64((($l79 + $l6) & 0xFFFFFFFF), $l4);
continue 2;
} while (false);
break;
}
F48::run(865874381, 2695);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeF64((($l40 + $l6) & 0xFFFFFFFF), (($l59 === 0)) ? (1000000000.0) : (\unpack('e', \pack('q', $l47))[1]));
__storeI328((($l99 + $l9) & 0xFFFFFFFF), 1);
break 4;
} while (false);
F48::run(865874381, 2481);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1467::run(($l11 + 8312) & 0xFFFFFFFF, 0);
F1467::run(($l11 + 8288) & 0xFFFFFFFF, 0);
$t2038 = __loadI328U((($l7 + $l9) & 0xFFFFFFFF));
$t2039 = $t2038;
if ($t2039) { break 2; }
do {
$t2040 = !__ltu64($l35, $l107);
if ($t2040) { break 1; }
__storeI328((($l99 + $l9) & 0xFFFFFFFF), 1);
__storeI328((($l43 + $l9) & 0xFFFFFFFF), 1);
break 3;
} while (false);
F48::run(865874381, 2570);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l46 = $l46 & 255;
$t2041 = ($l46 === 4);
if ($t2041) { break 1; }
__storeI328((($l99 + $l9) & 0xFFFFFFFF), 1);
$t2042 = $l46;
if ($t2042) { break 2; }
__storeI328((($l43 + $l9) & 0xFFFFFFFF), 1);
break 2;
} while (false);
__storeI328((($l60 + $l9) & 0xFFFFFFFF), 1);
$t2043 = F152::run(0.0, $l4);
__storeF64((($l112 + $l6) & 0xFFFFFFFF), $t2043);
__storeI328((($l99 + $l9) & 0xFFFFFFFF), 1);
} while (false);
$l35 = __add64($l35, 1);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t2044 = !__ltu64($l35, $l56);
if ($t2044) { break 1; }
$t2045 = __loadI32($l1 + 256);
$l9 = ($t2045 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
F510::run(($l11 + 11768) & 0xFFFFFFFF, $l9, $l4);
$l15 = 0.0;
$l60 = 0;
do {
$t2046 = __loadI328U((($l9 + 1464) & 0xFFFFFFFF));
$t2047 = $t2046;
if ($t2047) { break 1; }
$t2048 = __loadI328U((($l9 + 1680) & 0xFFFFFFFF));
$t2049 = (($t2048 & 255) === 0);
if ($t2049) { break 1; }
$t2050 = __loadI328U((($l9 + 1632) & 0xFFFFFFFF));
$t2051 = (($t2050 & 255) === 0);
if ($t2051) { break 1; }
$t2052 = __loadI328U($l9 + 3092);
$l46 = $t2052;
$t2053 = ((((((($l46 === 7)) ? $l32 : $l46) + 4294967294) & 0xFFFFFFFF) & 255) < 5);
if ($t2053) { break 1; }
F142::run(($l11 + 920) & 0xFFFFFFFF, $l9, $l4);
$t2054 = __loadF64($l11 + 944);
$l15 = $t2054;
$t2055 = __loadF64($l11 + 928);
$l17 = $t2055;
F143::run(($l11 + 920) & 0xFFFFFFFF, $l9);
$t2056 = __loadF64($l11 + 944);
$l26 = $t2056;
$t2057 = __loadF64($l11 + 928);
$l71 = $t2057;
$l18 = (($l15 + $l17) + $l26) + $l71;
$t2058 = __loadF64($l11 + 11792);
$t2059 = __loadF64($l11 + 11776);
$t2060 = F152::run(0.0, (($l4 - $t2058) - $t2059) - $l18);
$t2061 = F513::run($l9, $t2060, $l4, $l17, $l15, $l71, $l26);
$l15 = $l18 + $t2061;
$l60 = 1;
} while (false);
do {
do {
do {
$t2062 = (($l36 & 1) === 0);
if ($t2062) { break 1; }
__storeI32($l11 + 4268, 0);
$t2063 = __loadI64($l11 + 18952);
$l35 = $t2063;
$l9 = (int)(($l35 === 0));
__storeI64($l11 + 4280, ($l9) ? 0 : -5764607523034234880);
$t2064 = __loadI32($l11 + 18936);
$l46 = (int)(($l35 < -6917529027641081856));
__storeI32($l11 + 4264, ($l46) ? (($l11 + 18936) & 0xFFFFFFFF) : $t2064);
$t2065 = __loadI64($l11 + 18944);
__storeI64($l11 + 4272, ($l46) ? ((__shru64($l35, 56)) & 31) : $t2065);
$t2066 = ($l9 === 0);
if ($t2066) { break 2; }
break 3;
} while (false);
__storeI32($l11 + 4268, 0);
$t2067 = __loadI64($l11 + 18928);
$l35 = $t2067;
$l9 = (int)(($l35 === 0));
__storeI64($l11 + 4280, ($l9) ? 0 : -5764607523034234880);
$t2068 = __loadI32($l11 + 18912);
$l46 = (int)(($l35 < -6917529027641081856));
__storeI32($l11 + 4264, ($l46) ? (($l11 + 18912) & 0xFFFFFFFF) : $t2068);
$t2069 = __loadI64($l11 + 18920);
__storeI64($l11 + 4272, ($l46) ? ((__shru64($l35, 56)) & 31) : $t2069);
$t2070 = $l9;
if ($t2070) { break 2; }
} while (false);
F73::run(($l11 + 4264) & 0xFFFFFFFF);
} while (false);
$t2071 = __loadI64($l11 + 4280);
__storeI64($l11 + 11760, $t2071);
$t2072 = __loadI64($l11 + 4272);
__storeI64($l11 + 11752, $t2072);
$t2073 = __loadI64($l11 + 4264);
__storeI64($l11 + 11744, $t2073);
F1492::run(($l11 + 8336) & 0xFFFFFFFF, $l1, $l2, $l7, $l6, ($l11 + 11744) & 0xFFFFFFFF, $l4, $l10, ($l11 + 22440) & 0xFFFFFFFF, $l60, $l15, 0, 0.0);
$l15 = $l10;
$t2074 = __loadI64($l11 + 11760);
$t2075 = ($t2074 < 1);
if ($t2075) { break 3; }
F64::run(($l11 + 11744) & 0xFFFFFFFF);
$l15 = $l10;
break 3;
} while (false);
F48::run(865874381, 1744);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2076 = __loadI32($l1 + 256);
$l9 = $t2076;
F814::run(($l11 + 368) & 0xFFFFFFFF, $l19, $l6);
do {
do {
do {
do {
$t2077 = __loadI64($l1 + 1624);
$l62 = $l6;
$t2078 = !__ltu64($l62, $t2077);
if ($t2078) { break 1; }
$l99 = __mul32($l7, 3128);
$l9 = ($l9 + $l99) & 0xFFFFFFFF;
$t2079 = __loadI64($l11 + 384);
$l56 = $t2079;
$t2080 = __loadI64($l11 + 376);
$l77 = $t2080;
$t2081 = __loadI32($l11 + 372);
$l60 = $t2081;
$t2082 = __loadI32($l11 + 368);
__storeI32($l11 + 4096, $t2082);
__storeI32($l11 + 4100, $l60);
__storeI64($l11 + 4104, $l77);
__storeI64($l11 + 4112, $l56);
$t2083 = __loadI32($l1 + 1616);
$t2084 = __loadI328U((((($t2083 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t2085 = F1119::run(($l11 + 4096) & 0xFFFFFFFF, $t2084);
$l60 = $t2085;
do {
$t2086 = ($l56 < 1);
if ($t2086) { break 1; }
F64::run(($l11 + 4096) & 0xFFFFFFFF);
} while (false);
F510::run(($l11 + 920) & 0xFFFFFFFF, $l9, $l4);
$l17 = 0.0;
$l44 = 0;
do {
$t2087 = __loadI328U((($l9 + 1464) & 0xFFFFFFFF));
$t2088 = ($t2087 === 0);
if ($t2088) { break 1; }
$l49 = 0;
break 5;
} while (false);
$l36 = ($l9 + 1632) & 0xFFFFFFFF;
$l58 = ($l9 + 1680) & 0xFFFFFFFF;
$l46 = 1;
$l84 = $l60;
do {
do {
do {
$t2089 = __loadI328U($l9 + 3092);
$l49 = $t2089;
$l49 = ((($l49 === 7)) ? $l32 : $l49) & 255;
$t2090 = $l49;
if ($t2090 === 0) { break 2; } elseif ($t2090 === 1) { break 3; } else { break 1; }
} while (false);
$l84 = $l60 | ((int)(($l49 !== 7)));
} while (false);
$l46 = $l84 ^ 1;
} while (false);
$t2091 = __loadF64($l11 + 944);
$l15 = $t2091;
$t2092 = __loadF64($l11 + 928);
$l18 = $t2092;
$t2093 = __loadI328U($l36);
$l49 = $t2093;
$t2094 = __loadI328U($l58);
$l36 = $t2094;
F142::run(($l11 + 920) & 0xFFFFFFFF, $l9, $l4);
$t2095 = __loadF64($l11 + 944);
$l26 = $t2095;
$t2096 = __loadF64($l11 + 928);
$l71 = $t2096;
F143::run(($l11 + 920) & 0xFFFFFFFF, $l9);
$t2097 = __loadF64($l11 + 944);
$l114 = $t2097;
$t2098 = __loadF64($l11 + 928);
$l133 = $t2098;
do {
$t2099 = (($l46 & 1) === 0);
if ($t2099) { break 1; }
$t2100 = (($l36 & 255) === 0);
if ($t2100) { break 1; }
$t2101 = $l49 & 255;
if ($t2101) { break 3; }
} while (false);
$l49 = 0;
$t2102 = $l60 & 1;
if ($t2102) { break 4; }
F888::run(($l11 + 920) & 0xFFFFFFFF, $l1, $l2, $l6, 0);
$t2103 = __loadF64($l11 + 920);
$t2104 = F152::run(0.0, $l15);
$t2105 = F152::run(0.0, $l18);
$l17 = $t2104 + $t2105;
$t2106 = F152::run(0.0, $t2103 - $l17);
$l136 = $t2106;
$l134 = (($l136 <= (0.0))) ? $l136 : ((\ceil((($l136 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$t2107 = __loadF64($l11 + 928);
$t2108 = F152::run(0.0, $t2107 - $l17);
$l136 = $t2108;
$t2109 = F152::run($l134, (($l136 <= (0.0))) ? $l136 : ((\ceil((($l136 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875)));
$l136 = $t2109;
$t2110 = F152::run(0.0, $l4 - $l17);
$t2111 = F152::run($l134, $t2110);
$t2112 = F157::run($t2111, $l136);
$l136 = $t2112;
break 3;
} while (false);
F48::run(865874381, 1864);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l136 = ($l4 - $l15) - $l18;
} while (false);
$l17 = (($l26 + $l71) + $l114) + $l133;
$t2113 = F152::run(0.0, $l136 - $l17);
$t2114 = F1493::run($l1, $l2, $l6, $l9, $t2113, $l4, $l71, $l26, $l133, $l114, $l18, $l15);
$l17 = $l17 + $t2114;
$l49 = 1;
} while (false);
$t2115 = __loadI328U($l9 + 3108);
$l46 = $t2115;
$l58 = (int)(($l46 === 2));
do {
do {
$t2116 = F1474::run($l9);
$t2117 = $t2116 & 1;
if ($t2117) { break 1; }
$l36 = 0;
$l15 = $l10;
break 2;
} while (false);
$l36 = 0;
$l15 = $l10;
$t2118 = __loadI32($l1 + 3572);
$t2119 = ($t2118 > 5);
if ($t2119) { break 1; }
$t2120 = __loadI32($l11 + 22184);
$t2121 = __loadI64($l11 + 22192);
$l56 = $t2121;
F1465::run(($l11 + 11672) & 0xFFFFFFFF, $l98, $l65, $l57, $l38, (($l56 === 0)) ? 1298368 : $t2120, $l56);
$l15 = -1.0;
do {
$t2122 = ($l105 !== 1);
if ($t2122) { break 1; }
F1494::run(($l11 + 352) & 0xFFFFFFFF, ($l11 + 11672) & 0xFFFFFFFF, $l21, $l24);
$t2123 = __loadF64($l11 + 360);
$t2124 = __loadI64($l11 + 352);
$l15 = (($t2124 === 0)) ? (-1.0) : $t2123;
} while (false);
$l44 = (int)(($l15 < (0.0)));
$l58 = ((int)(($l46 === 2))) & $l44;
$l36 = $l60 & $l44;
} while (false);
$l60 = 0;
$l46 = 0;
do {
$t2125 = __loadI328U($l9 + 3035);
$l84 = (int)((($t2125 & 30) !== 6));
$t2126 = $l84;
if ($t2126) { break 1; }
$t2127 = __loadI328U($l9 + 3077);
$l46 = $t2127;
} while (false);
do {
$t2128 = $l84;
if ($t2128) { break 1; }
$t2129 = __loadI328U($l9 + 3078);
$l60 = $t2129;
} while (false);
do {
$t2130 = (($l46 & 1) === 0);
if ($t2130) { break 1; }
F500::run(($l11 + 8544) & 0xFFFFFFFF, $l1, $l7);
$t2131 = __loadI32($l11 + 22256);
$t2132 = __loadI64($l11 + 22264);
$l56 = $t2132;
F1487::run(($l11 + 8544) & 0xFFFFFFFF, $l108, $l73, $l72, $l48, (($l56 === 0)) ? 1298368 : $t2131, $l56, $l59, $l47, $l4, $l16, (int)((($l28 & 255) !== 0)));
__copy($__bloodpdfEngineM, ($l11 + 920) & 0xFFFFFFFF, ($l11 + 8544) & 0xFFFFFFFF, 3128);
$t2133 = F139::run($l1, ($l11 + 920) & 0xFFFFFFFF);
$l84 = $t2133;
$t2134 = __loadI64($l1 + 1424);
$l56 = $t2134;
$t2135 = !__ltu64($l62, $l56);
if ($t2135) { break 4; }
$t2136 = __loadI32($l1 + 1416);
$l9 = $t2136;
do {
$t2137 = __loadI64($l1 + 1432);
$t2138 = ($t2137 !== 0);
if ($t2138) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F528::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
$t2139 = __loadI32($l11 + 920);
$l9 = $t2139;
$t2140 = __loadI64($l11 + 928);
$l56 = $t2140;
$t2141 = __loadI64($l11 + 936);
__storeI64($l1 + 1432, $t2141);
__storeI64($l1 + 1424, $l56);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l84);
} while (false);
do {
$t2142 = ($l36 === 0);
if ($t2142) { break 1; }
$t2143 = F1495::run($l1, $l7, 1);
$l84 = $t2143;
$t2144 = __loadI64($l1 + 1424);
$l56 = $t2144;
$t2145 = !__ltu64($l62, $l56);
if ($t2145) { break 5; }
$t2146 = __loadI32($l1 + 1416);
$l9 = $t2146;
do {
$t2147 = __loadI64($l1 + 1432);
$t2148 = ($t2147 !== 0);
if ($t2148) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F528::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
$t2149 = __loadI32($l11 + 920);
$l9 = $t2149;
$t2150 = __loadI64($l11 + 928);
$l56 = $t2150;
$t2151 = __loadI64($l11 + 936);
__storeI64($l1 + 1432, $t2151);
__storeI64($l1 + 1424, $l56);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l84);
} while (false);
$t2152 = __loadI328U($l1 + 3661);
$l84 = $t2152;
do {
$t2153 = ($l44 === 0);
if ($t2153) { break 1; }
__storeI328($l1 + 3661, 1);
} while (false);
$t2154 = __loadI32($l1 + 3572);
$l9 = ($t2154 + 1) & 0xFFFFFFFF;
$t2155 = ($l9 === 0);
if ($t2155) { break 5; }
__storeI32($l1 + 3572, $l9);
$t2156 = __loadI32($l1 + 3584);
$l9 = $t2156;
$l44 = ($l9 + $l60) & 0xFFFFFFFF;
$t2157 = ($l44 < $l9);
if ($t2157) { break 6; }
__storeI32($l1 + 3584, $l44);
F320::run(($l11 + 8440) & 0xFFFFFFFF, $l1, $l2, $l6, $l4, $l15, ($l11 + 22440) & 0xFFFFFFFF, $l49, $l17);
$t2158 = __loadI32($l1 + 3584);
$l9 = $t2158;
$l60 = ($l9 - $l60) & 0xFFFFFFFF;
$t2159 = ($l60 > $l9);
if ($t2159) { break 7; }
__storeI32($l1 + 3584, $l60);
$t2160 = __loadI32($l1 + 3572);
$l9 = $t2160;
$l60 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t2161 = ($l60 > $l9);
if ($t2161) { break 8; }
__storeI328($l1 + 3661, $l84);
__storeI32($l1 + 3572, $l60);
do {
$t2162 = ((($l36 | $l46) & 1) === 0);
if ($t2162) { break 1; }
$t2163 = __loadI64($l1 + 1424);
$l56 = $t2163;
$t2164 = !__ltu64($l62, $l56);
if ($t2164) { break 10; }
$t2165 = __loadI32($l1 + 1416);
$l9 = $t2165;
do {
$t2166 = __loadI64($l1 + 1432);
$t2167 = ($t2166 !== 0);
if ($t2167) { break 1; }
__storeI64($l11 + 936, 0);
__storeI64($l11 + 928, $l56);
__storeI32($l11 + 924, 0);
__storeI32($l11 + 920, $l9);
F528::run(($l11 + 920) & 0xFFFFFFFF, $l56, $l56, 1731748763);
$t2168 = __loadI32($l11 + 920);
$l9 = $t2168;
$t2169 = __loadI64($l11 + 928);
$l56 = $t2169;
$t2170 = __loadI64($l11 + 936);
__storeI64($l1 + 1432, $t2170);
__storeI64($l1 + 1424, $l56);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l9);
} while (false);
__storeI32((($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
} while (false);
do {
$t2171 = ($l58 === 0);
if ($t2171) { break 1; }
$t2172 = __loadI64($l1 + 264);
$t2173 = !__ltu64($l35, $t2172);
if ($t2173) { break 11; }
$t2174 = __loadI64($l1 + 2136);
$t2175 = __loadI32($l11 + 8528);
$l9 = $t2175;
$t2176 = !__ltu64($l9, $t2174);
if ($t2176) { break 12; }
$t2177 = __loadI32($l1 + 256);
$t2178 = __loadI32($l1 + 2128);
$t2179 = __loadF64($l11 + 8456);
$t2180 = F1496::run(($t2177 + $l99) & 0xFFFFFFFF, ($t2178 + (__mul32($l9, 96))) & 0xFFFFFFFF, $t2179);
F1478::run($l1, $l2, ($l11 + 8440) & 0xFFFFFFFF, $t2180);
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 8336) & 0xFFFFFFFF, ($l11 + 8440) & 0xFFFFFFFF, 104);
} while (false);
$t2181 = F283::run(($l11 + 11976) & 0xFFFFFFFF, 112, 1731748763);
$l9 = $t2181;
__storeI328($l9, 1);
__copy($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, ($l11 + 8336) & 0xFFFFFFFF, 104);
$t2182 = __loadI64($l11 + 11984);
$l105 = __add64($t2182, 1);
__storeI64($l11 + 11984, $l105);
F894::run(($l11 + 11928) & 0xFFFFFFFF, $l15);
continue 1;
}
} while (false);
F48::run(865874381, 2142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(865874381, 2217);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2229);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2243);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 2251);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = __add64($l35, -1);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(865874381, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(865874381, 6);
throw new \RuntimeException('wasm trap: unreachable');
}
}
