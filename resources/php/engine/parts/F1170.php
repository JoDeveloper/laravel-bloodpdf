<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1170 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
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
$l71 = 0;
$l72 = 0.0;
$l73 = 0;
$l74 = 0;
$l75 = 0.0;
$l76 = 0.0;
$l77 = 0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0.0;
$l81 = 0.0;
$l82 = 0.0;
$l83 = 0;
$l84 = 0.0;
$l85 = 0.0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0;
$l89 = 0;
$l90 = 0;
$l91 = 0;
$l92 = 0;
$l93 = 0.0;
$l94 = 0.0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0;
$l100 = 0;
$l101 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 11952) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
__storeI64($l11 + 4688, 0);
__storeI64($l11 + 4680, 0);
__storeI64($l11 + 4672, 0);
__storeI64($l11 + 4664, 0);
$l12 = 0;
do {
$t0 = __loadI64($l1 + 1424);
$l13 = $l3;
$t1 = !__ltu64($l13, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1416);
$t3 = __loadI32((($t2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t3;
} while (false);
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$l14 = $l12;
$t5 = !__ltu64($l14, $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l1 + 256);
$l15 = ($t6 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
F142::run(($l11 + 11920) & 0xFFFFFFFF, $l15, $l4);
F143::run(($l11 + 11888) & 0xFFFFFFFF, $l15);
F510::run(($l11 + 11856) & 0xFFFFFFFF, $l15, $l4);
$t7 = __loadF64($l11 + 11904);
$l16 = $t7;
$t8 = __loadF64($l11 + 11888);
$l17 = $t8;
$t9 = __loadF64($l11 + 11936);
$l18 = $t9;
$t10 = __loadF64($l11 + 11920);
$l19 = $t10;
$l20 = ($l1 + 1472) & 0xFFFFFFFF;
F884::run(($l11 + 560) & 0xFFFFFFFF, $l20, $l3, $l6);
$t11 = __loadI64($l11 + 576);
__storeI64($l11 + 11848, $t11);
$t12 = __loadI64($l11 + 568);
__storeI64($l11 + 11840, $t12);
$t13 = __loadI64($l11 + 560);
__storeI64($l11 + 11832, $t13);
F1171::run(($l11 + 544) & 0xFFFFFFFF, $l1, $l2, $l3, $l15, ($l11 + 11920) & 0xFFFFFFFF, ($l11 + 11888) & 0xFFFFFFFF, $l4, $l5, $l7, $l8, ($l11 + 11856) & 0xFFFFFFFF);
$l21 = $l16 + ($l17 + ($l19 + $l18));
$l22 = 1;
$t14 = __loadF64($l11 + 552);
$l23 = $t14;
$t15 = __loadF64($l11 + 544);
$l8 = $t15;
do {
do {
do {
$t16 = (($l9 & 255) !== 1);
if ($t16) { break 1; }
$l24 = 0;
$t17 = F152::run(0.0, $l10 - $l21);
$l25 = $t17;
break 2;
} while (false);
F511::run(($l11 + 528) & 0xFFFFFFFF, ($l15 + 1472) & 0xFFFFFFFF, $l5);
do {
$t18 = __loadI64($l11 + 528);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$l22 = 1;
$l24 = 0;
$t20 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t21 = __loadI64($l11 + 536);
$t22 = F1117::run($t20, \unpack('e', \pack('q', $t21))[1], $l19, $l18, $l17, $l16);
$t23 = F1042::run($l15, $t22, $l5, $l19, $l18, $l17, $l16);
$l25 = $t23;
break 2;
} while (false);
$t24 = __loadF64($l11 + 11928);
$t25 = __loadF64($l11 + 11944);
$t26 = __loadF64($l11 + 11896);
$t27 = __loadF64($l11 + 11912);
F1172::run(($l11 + 512) & 0xFFFFFFFF, $l15, $l8, $t24, $t25, $t26, $t27);
do {
$t28 = __loadI64($l11 + 512);
$t29 = ($t28 === 1);
if ($t29) { break 1; }
$l26 = 0.0;
$l22 = 0;
$l24 = 1;
$l25 = -1.0;
break 3;
} while (false);
$l22 = 1;
$l24 = 0;
$t30 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t31 = __loadI64($l11 + 520);
$t32 = F1117::run($t30, \unpack('e', \pack('q', $t31))[1], $l19, $l18, $l17, $l16);
$t33 = F1042::run($l15, $t32, $l5, $l19, $l18, $l17, $l16);
$l25 = $t33;
} while (false);
$l26 = $l25;
} while (false);
do {
do {
do {
do {
$t34 = __loadI328U($l15 + 3070);
$l9 = $t34;
$t35 = $l9;
if ($t35) { break 1; }
$t36 = __loadI328U($l15 + 3104);
$l27 = $t36;
break 2;
} while (false);
$t37 = __loadI328U($l15 + 3104);
$l27 = $t37;
$t38 = ($l9 !== 1);
if ($t38) { break 2; }
} while (false);
$l6 = 1;
$l28 = $l27 ^ ((int)(($l9 === 1)));
break 2;
} while (false);
$l28 = (int)(($l9 === 3));
$l6 = 0;
} while (false);
$t39 = __loadF64($l15 + 2880);
$t40 = __loadF64($l15 + 2896);
$l4 = $t39 + ($l8 * (__fdiv($t40, (100.0))));
do {
do {
$t41 = ($l22 === 0);
if ($t41) { break 1; }
$t42 = __loadF64($l15 + 2872);
$t43 = __loadF64($l15 + 2888);
$l16 = $t42 + ($l26 * (__fdiv($t43, (100.0))));
break 2;
} while (false);
$t44 = __loadF64($l15 + 2872);
$l16 = $t44;
} while (false);
$l29 = 0;
$t45 = F622::run(($l6) ? $l4 : $l16);
$l30 = $t45;
$t46 = F622::run(($l6) ? $l16 : $l4);
$l31 = $t46;
$t47 = ($l24 === 0);
if ($t47) { break 2; }
$t48 = __loadI328U($l15 + 336);
$t49 = $t48;
if ($t49) { break 2; }
F511::run(($l11 + 496) & 0xFFFFFFFF, ($l15 + 1568) & 0xFFFFFFFF, $l5);
$t50 = __loadI64($l11 + 496);
$l32 = (int)(($t50 !== 0));
$t51 = $l6 | $l32;
if ($t51) { break 3; }
F511::run(($l11 + 480) & 0xFFFFFFFF, ($l15 + 1544) & 0xFFFFFFFF, $l5);
$t52 = __loadI64($l11 + 480);
$l29 = (int)(($t52 === 0));
$l32 = 0;
break 3;
} while (false);
F48::run(269434734, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = 1;
} while (false);
$t53 = __loadI328U($l15 + 3072);
$l33 = $t53;
$t54 = __loadI328U($l15 + 3090);
$l34 = $t54;
$t55 = __loadI328U($l15 + 3073);
$l35 = $t55;
$t56 = __loadI328U($l15 + 3071);
$l36 = $t56;
$t57 = F155::run($l15);
$l37 = $t57;
__storeI64($l11 + 11824, 0);
__storeI64($l11 + 11816, 0);
__storeI64($l11 + 11808, 0);
__storeI64($l11 + 11784, 0);
__storeI64($l11 + 11792, 0);
__storeI64($l11 + 11800, 0);
__storeI64($l11 + 11760, 0);
__storeI64($l11 + 11768, 0);
__storeI64($l11 + 11776, 0);
__storeI64($l11 + 11752, 0);
do {
$t58 = __loadI64($l1 + 264);
$t59 = !__ltu64($l14, $t58);
if ($t59) { break 1; }
$l38 = ($l11 + 816) & 0xFFFFFFFF;
$l17 = ($l6) ? $l8 : $l26;
$l39 = ($l1 + 3200) & 0xFFFFFFFF;
$l40 = ($l1 + 3176) & 0xFFFFFFFF;
$l41 = $l6 ^ 1;
$t60 = __loadI64($l1 + 3208);
$l42 = $t60;
$t61 = __loadI64($l1 + 3184);
$l43 = $t61;
$t62 = __loadI32($l1 + 256);
$l44 = __mul32($l12, 3128);
__copy($__bloodpdfEngineM, ($l11 + 8624) & 0xFFFFFFFF, ($t62 + $l44) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 8624) & 0xFFFFFFFF);
$t63 = F1173::run($l1, $l3, ($l11 + 8624) & 0xFFFFFFFF, $l8, $l22, $l26);
$l45 = $t63;
$t64 = F1174::run($l1, ($l11 + 8624) & 0xFFFFFFFF, $l3);
$l46 = $t64;
F807::run(($l11 + 8624) & 0xFFFFFFFF);
F1175::run($l1, $l2, $l3, 1, $l6, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 11752) & 0xFFFFFFFF, ($l11 + 11808) & 0xFFFFFFFF);
F1176::run(($l11 + 8600) & 0xFFFFFFFF, $l1, $l3);
$l47 = $l29 ^ 1;
$l48 = ($l1 + 1752) & 0xFFFFFFFF;
$l49 = ($l1 + 3080) & 0xFFFFFFFF;
$l50 = ((int)((($l36 & 255) === 0))) & $l22;
$l51 = ($l11 + 872) & 0xFFFFFFFF;
$l52 = ((($l11 + 776) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF;
$l53 = ($l11 + 844) & 0xFFFFFFFF;
$l54 = (($l11 + 776) & 0xFFFFFFFF) | 4;
$l55 = ($l11 + 6784) & 0xFFFFFFFF;
$l56 = ($l11 + 6808) & 0xFFFFFFFF;
$l57 = ($l11 + 5096) & 0xFFFFFFFF;
$l58 = ($l11 + 6736) & 0xFFFFFFFF;
$l59 = ($l11 + 6856) & 0xFFFFFFFF;
$l60 = ($l11 + 6832) & 0xFFFFFFFF;
$l61 = ($l11 + 6760) & 0xFFFFFFFF;
$l62 = ($l11 + 7312) & 0xFFFFFFFF;
$t65 = __loadI64($l11 + 8608);
$l63 = $t65;
$l64 = ($l11 + 6896) & 0xFFFFFFFF;
$l65 = ($l11 + 6968) & 0xFFFFFFFF;
$l15 = 0;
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
$t66 = ($l63 === 0);
if ($t66) { break 1; }
$t67 = __loadI64($l1 + 1624);
$t68 = __loadI32($l11 + 8600);
$t69 = __loadI32((($t68 + $l15) & 0xFFFFFFFF));
$l9 = $t69;
$l66 = $l9;
$t70 = __ltu64($l66, $t67);
if ($t70) { break 2; }
F48::run(269434734, 280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t71 = __loadI64($l11 + 8616);
$t72 = ($t71 === 0);
if ($t72) { break 1; }
$t73 = __loadI6432U($l11 + 8600);
F85::run($t73);
} while (false);
$l52 = 0;
F1175::run($l1, $l2, $l3, 0, $l6, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 11752) & 0xFFFFFFFF, ($l11 + 11808) & 0xFFFFFFFF);
$t74 = __loadI32($l11 + 11808);
$l67 = $t74;
$t75 = __loadI64($l11 + 11816);
$l68 = $t75;
$t76 = ($l29 === 0);
if ($t76) { break 3; }
$l4 = (__ltu64(1, $l68)) ? ($l30 * (__u64tof((__add64($l68, -1))))) : (0.0);
$l15 = ($l67 + 104) & 0xFFFFFFFF;
$l63 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l63 === 0);
if ($t77) { break 3; }
$t78 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t79 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t80 = __loadF64($l15);
$l4 = $l4 + (($t78 + $t79) + $t80);
$l63 = __add64($l63, -1);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t81 = __loadI32($l1 + 1616);
$l7 = ($t81 + (__mul32($l9, 28))) & 0xFFFFFFFF;
$t82 = __loadI328U($l7 + 26);
$l67 = $t82;
$t83 = ($l67 + 4294967294) & 0xFFFFFFFF;
if ($t83 === 0) { break 1; } elseif ($t83 === 1) { break 16; } else { break 2; }
} while (false);
F474::run(($l11 + 456) & 0xFFFFFFFF, $l20, $l9);
$t84 = __loadI64($l11 + 472);
$l66 = $t84;
__storeI64($l11 + 8592, $l66);
$t85 = __loadI64($l11 + 464);
__storeI64($l11 + 8584, $t85);
$t86 = __loadI64($l11 + 456);
__storeI64($l11 + 8576, $t86);
do {
$t87 = F1177::run(($l11 + 8576) & 0xFFFFFFFF);
$t88 = (($t87 & 1) === 0);
if ($t88) { break 1; }
$t89 = ($l66 < 1);
if ($t89) { break 16; }
F64::run(($l11 + 8576) & 0xFFFFFFFF);
break 16;
} while (false);
$t90 = __loadI64($l1 + 264);
$t91 = !__ltu64($l14, $t90);
if ($t91) { break 7; }
$t92 = __loadI32($l1 + 256);
$l7 = ($t92 + $l44) & 0xFFFFFFFF;
$t93 = __loadI328U($l7 + 3055);
F1178::run(($l11 + 432) & 0xFFFFFFFF, ($l11 + 8576) & 0xFFFFFFFF, $t93);
$t94 = __loadI64($l11 + 448);
$l66 = $t94;
$t95 = __loadI64($l11 + 440);
$l69 = $t95;
$t96 = __loadI32($l11 + 436);
$l67 = $t96;
$t97 = __loadI32($l11 + 432);
$l70 = $t97;
do {
$t98 = __loadI64($l11 + 8592);
$t99 = ($t98 < 1);
if ($t99) { break 1; }
F64::run(($l11 + 8576) & 0xFFFFFFFF);
} while (false);
__storeI64($l11 + 8568, $l66);
__storeI64($l11 + 8560, $l69);
__storeI32($l11 + 8556, $l67);
__storeI32($l11 + 8552, $l70);
do {
do {
$t100 = ($l6 === 0);
if ($t100) { break 1; }
F1179::run(($l11 + 776) & 0xFFFFFFFF, $l2, ($l11 + 8552) & 0xFFFFFFFF, $l7);
$t101 = __loadF64($l11 + 784);
$l4 = $t101;
break 2;
} while (false);
__storeI64($l11 + 8544, 0);
__storeI64($l11 + 8536, 0);
__storeI64($l11 + 8528, 0);
F1142::run(($l11 + 8528) & 0xFFFFFFFF, $l2, ($l11 + 8552) & 0xFFFFFFFF, $l7, $l12, 0, ($l11 + 11832) & 0xFFFFFFFF);
$t102 = __loadI64($l1 + 1904);
__storeI64($l11 + 8520, $t102);
$t103 = __loadI64($l1 + 1880);
__storeI64($l11 + 8512, $t103);
$t104 = __loadI64($l1 + 1856);
__storeI64($l11 + 8504, $t104);
$t105 = __loadI64($l1 + 1832);
__storeI64($l11 + 8496, $t105);
$t106 = __loadI64($l1 + 1984);
__storeI64($l11 + 8488, $t106);
$t107 = __loadI64($l1 + 1976);
__storeI64($l11 + 8480, $t107);
$t108 = __loadI64($l1 + 1968);
__storeI64($l11 + 8472, $t108);
$t109 = __loadI64($l1 + 3088);
$l66 = $t109;
$t110 = __loadI64($l11 + 8544);
__storeI64($l11 + 792, $t110);
$t111 = __loadI64($l11 + 8536);
__storeI64($l11 + 784, $t111);
$t112 = __loadI64($l11 + 8528);
__storeI64($l11 + 776, $t112);
$t113 = F152::run(1.0, $l8);
F1116::run(($l11 + 8440) & 0xFFFFFFFF, $l1, $l2, ($l11 + 776) & 0xFFFFFFFF, 0.0, 0.0, $t113, $l12);
$t114 = __loadF64($l11 + 8464);
$l4 = $t114;
$t115 = __loadI32($l11 + 8440);
$t116 = __loadI64($l11 + 8448);
$t117 = __loadI64($l11 + 8456);
F1180::run($t115, $t116, $t117);
F460::run($l48, ($l11 + 8472) & 0xFFFFFFFF);
F461::run($l49, $l66);
} while (false);
$t118 = F1181::run($l1, $l12);
$l7 = $t118;
__storeI64($l52, 0);
__storeI64($l52 + 8, 0);
__storeI32($l52 + 16, 0);
$t119 = __loadI64($l11 + 8568);
__storeI64($l11 + 792, $t119);
$t120 = __loadI64($l11 + 8560);
__storeI64($l11 + 784, $t120);
$t121 = __loadI64($l11 + 8552);
__storeI64($l11 + 776, $t121);
__storeI32($l11 + 912, $l9);
__storeI32($l11 + 800, 1097345);
__storeI32($l11 + 916, $l7);
__storeI64($l11 + 920, 4294967296);
__storeI64($l11 + 864, 4741671816366391296);
__storeI64($l11 + 856, 0);
__storeF64($l11 + 848, $l4);
$t122 = F152::run(0.0, $l4);
__storeF64($l11 + 840, $t122);
__storeF64($l11 + 832, $l4);
$t123 = __loadI64($l11 + 11752);
$l66 = $t123;
__storeI64($l11 + 824, $l66);
__storeI64($l51 + 16, 0);
__storeI64($l51 + 8, 0);
__storeI64($l51, 0);
__storeI3216($l11 + 928, 0);
__storeI64($l11 + 896, 4607182418800017408);
__storeI64($l11 + 904, 0);
F1182::run(($l11 + 11808) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
$l66 = __add64($l66, 1);
$t124 = ($l66 === 0);
if ($t124) { break 6; }
__storeI64($l11 + 11752, $l66);
break 15;
} while (false);
$t125 = __loadI328U($l7 + 27);
$l70 = $t125;
F816::run(($l11 + 408) & 0xFFFFFFFF, $l20, $l9);
$t126 = __loadI64($l11 + 424);
$l69 = $t126;
__storeI64($l11 + 8432, $l69);
$t127 = __loadI64($l11 + 416);
__storeI64($l11 + 8424, $t127);
$t128 = __loadI64($l11 + 408);
__storeI64($l11 + 8416, $t128);
do {
do {
$t129 = ($l67 !== 1);
if ($t129) { break 1; }
$t130 = F1183::run(($l11 + 8416) & 0xFFFFFFFF);
$t131 = (($t130 & 1) === 0);
if ($t131) { break 2; }
} while (false);
$t132 = ($l69 < 1);
if ($t132) { break 15; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
break 15;
} while (false);
$l7 = 0;
do {
$t133 = __loadI64($l1 + 1424);
$t134 = !__ltu64($l66, $t133);
if ($t134) { break 1; }
$t135 = __loadI32($l1 + 1416);
$t136 = __loadI32((($t135 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t136;
} while (false);
do {
$t137 = F921::run($l1, $l7, $l8, $l25, $l41);
$l67 = $t137;
$t138 = ($l67 === $l7);
if ($t138) { break 1; }
$t139 = __loadI64($l1 + 1424);
$l71 = $t139;
$t140 = !__ltu64($l66, $l71);
if ($t140) { break 5; }
$t141 = __loadI32($l1 + 1416);
$l7 = $t141;
do {
$t142 = __loadI64($l1 + 1432);
$t143 = ($t142 !== 0);
if ($t143) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l71);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l7);
F530::run(($l11 + 776) & 0xFFFFFFFF, $l71, $l71, 538869469);
$t144 = __loadI32($l11 + 776);
$l7 = $t144;
$t145 = __loadI64($l11 + 784);
$l66 = $t145;
$t146 = __loadI64($l11 + 792);
__storeI64($l1 + 1432, $t146);
__storeI64($l1 + 1424, $l66);
__storeI32($l1 + 1420, 0);
__storeI32($l1 + 1416, $l7);
} while (false);
__storeI32((($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l67);
$l7 = $l67;
} while (false);
$t147 = __loadI64($l1 + 264);
$l66 = $l7;
$t148 = !__ltu64($l66, $t147);
if ($t148) { break 3; }
$t149 = __loadI32($l1 + 256);
$l67 = __mul32($l7, 3128);
__copy($__bloodpdfEngineM, ($l11 + 776) & 0xFFFFFFFF, ($t149 + $l67) & 0xFFFFFFFF, 3128);
F135::run(($l11 + 776) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 5288) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 3128);
do {
$t150 = __loadI328U($l11 + 8323);
$t151 = ($t150 !== 20);
if ($t151) { break 1; }
F807::run(($l11 + 5288) & 0xFFFFFFFF);
$t152 = ($l69 < 1);
if ($t152) { break 15; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
break 15;
} while (false);
do {
do {
do {
$t153 = __loadI328U($l11 + 8324);
$t154 = ($t153 + 4294967294) & 0xFFFFFFFF;
if ($t154 === 0) { break 2; } elseif ($t154 === 1) { break 1; } else { break 3; }
} while (false);
F807::run(($l11 + 5288) & 0xFFFFFFFF);
do {
$t155 = ($l69 < 1);
if ($t155) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
$t156 = __loadI64($l1 + 3208);
$l66 = $t156;
$t157 = __loadI64($l11 + 11848);
__storeI64($l38 + 16, $t157);
$t158 = __loadI64($l11 + 11832);
__storeI64($l38, $t158);
$t159 = __loadI64($l11 + 11840);
__storeI64($l38 + 8, $t159);
__storeI328($l11 + 776, 0);
do {
do {
$t160 = __loadI64($l11 + 832);
$l69 = $t160;
$t161 = ($l69 > 0);
if ($t161) { break 1; }
$t162 = ($l69 !== -5764607523034234880);
if ($t162) { break 2; }
} while (false);
F73::run($l38);
} while (false);
__storeI32($l11 + 896, $l9);
__storeI3216($l11 + 908, 0);
__storeI32($l11 + 840, 1097345);
__storeI64($l11 + 900, 0);
__fill($__bloodpdfEngineM, $l53, 0, 52);
F488::run($l39, ($l11 + 776) & 0xFFFFFFFF);
$t163 = F74::run(($l11 + 11760) & 0xFFFFFFFF, 16, 538869469);
$l7 = $t163;
__storeI32($l7 + 8, $l9);
__storeI64($l7, $l66);
break 16;
} while (false);
F807::run(($l11 + 5288) & 0xFFFFFFFF);
do {
$t164 = ($l69 < 1);
if ($t164) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
$t165 = __loadI64($l1 + 3184);
$l66 = $t165;
$t166 = __loadI64($l11 + 11848);
__storeI64($l38 + 16, $t166);
$t167 = __loadI64($l11 + 11832);
__storeI64($l38, $t167);
$t168 = __loadI64($l11 + 11840);
__storeI64($l38 + 8, $t168);
__storeI328($l11 + 776, 0);
do {
do {
$t169 = __loadI64($l11 + 832);
$l69 = $t169;
$t170 = ($l69 > 0);
if ($t170) { break 1; }
$t171 = ($l69 !== -5764607523034234880);
if ($t171) { break 2; }
} while (false);
F73::run($l38);
} while (false);
__storeI32($l11 + 896, $l9);
__storeI3216($l11 + 908, 0);
__storeI32($l11 + 840, 1097345);
__storeI64($l11 + 900, 0);
__fill($__bloodpdfEngineM, $l53, 0, 52);
F488::run($l40, ($l11 + 776) & 0xFFFFFFFF);
$t172 = F74::run(($l11 + 11784) & 0xFFFFFFFF, 16, 538869469);
$l7 = $t172;
__storeI32($l7 + 8, $l9);
__storeI64($l7, $l66);
break 15;
} while (false);
F142::run(($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l8);
F143::run(($l11 + 5224) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF);
F510::run(($l11 + 776) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l8);
$t173 = __loadF64($l11 + 792);
$l72 = $t173;
$t174 = __loadF64($l11 + 784);
$l10 = $t174;
$l73 = $l6 & 1;
$t175 = __loadI328U((((($l11 + 5288) & 0xFFFFFFFF) + (($l73) ? 1632 : 1656)) & 0xFFFFFFFF));
$l74 = $t175;
$t176 = __loadF64($l11 + 776);
$l75 = $t176;
$t177 = __loadF64($l11 + 800);
$l76 = $t177;
$t178 = __loadI328U((($l73) ? $l65 : $l64));
$l77 = $t178;
$t179 = __loadF64($l11 + 5256);
$l4 = $t179;
$t180 = __loadF64($l11 + 5272);
$l78 = $t180;
$t181 = __loadF64($l11 + 5224);
$l79 = $t181;
$t182 = __loadF64($l11 + 5240);
$l80 = $t182;
$l19 = (($l4 + $l78) + $l79) + $l80;
$t183 = __loadF64($l11 + 8152);
$l81 = $t183;
$t184 = __loadF64($l11 + 8144);
$l82 = $t184;
$t185 = __loadI32($l11 + 8280);
$l83 = $t185;
do {
do {
do {
do {
do {
do {
do {
do {
$t186 = ($l6 === 0);
if ($t186) { break 1; }
$t187 = __loadF64($l11 + 5280);
$l84 = $t187;
$t188 = __loadF64($l11 + 5264);
$l85 = $t188;
$t189 = __loadF64($l11 + 5248);
$l86 = $t189;
$t190 = __loadF64($l11 + 5232);
$l87 = $t190;
$l18 = (($l84 + $l85) + $l86) + $l87;
$t191 = F486::run($l20, $l9, 1219704);
$t192 = $t191 & 1;
if ($t192) { break 2; }
$t193 = F1155::run(($l11 + 8416) & 0xFFFFFFFF, $l70);
$t194 = (($t193 & 1) === 0);
if ($t194) { break 19; }
$t195 = __loadI328U($l11 + 6752);
$t196 = (($t195 & 255) === 0);
if ($t196) { break 3; }
break 19;
} while (false);
do {
$t197 = ($l69 < 1);
if ($t197) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
$t198 = __loadI328U($l11 + 8325);
$l88 = $t198;
F511::run(($l11 + 392) & 0xFFFFFFFF, $l62, $l25);
$t199 = __loadF64($l11 + 400);
$l87 = $t199;
$t200 = __loadI64($l11 + 392);
$l89 = $t200;
$t201 = __loadI328U($l11 + 7328);
$l90 = $t201;
F511::run(($l11 + 376) & 0xFFFFFFFF, $l61, $l25);
$t202 = __loadI64($l11 + 384);
$l91 = $t202;
$t203 = __loadI64($l11 + 376);
$l69 = $t203;
F511::run(($l11 + 360) & 0xFFFFFFFF, $l60, $l25);
$t204 = __loadF64($l11 + 368);
$l85 = $t204;
$t205 = __loadI64($l11 + 360);
$l71 = $t205;
F511::run(($l11 + 344) & 0xFFFFFFFF, $l59, $l25);
$t206 = __loadF64($l11 + 352);
$l86 = $t206;
$t207 = __loadI64($l11 + 344);
$l68 = $t207;
$t208 = __loadI328U($l11 + 6848);
$t209 = $t208;
if ($t209) { break 3; }
$t210 = F868::run(($l11 + 5288) & 0xFFFFFFFF);
$t211 = $t210 & 1;
if ($t211) { break 3; }
$t212 = ($l89 === 0);
if ($t212) { break 4; }
$l92 = 1;
break 15;
} while (false);
$t213 = __loadI328U($l11 + 6752);
$t214 = $t213;
if ($t214) { break 17; }
} while (false);
$t215 = __loadI64($l1 + 3088);
$l66 = $t215;
do {
do {
$t216 = F486::run($l20, $l9, 1219704);
$t217 = (($t216 & 1) === 0);
if ($t217) { break 1; }
F1157::run(($l11 + 5120) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l25, 1244952, 0, 0.0);
break 2;
} while (false);
F1156::run(($l11 + 5120) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l25, 1244952, 0, 0.0);
} while (false);
F461::run($l49, $l66);
$t218 = F152::run(0.0, $l76);
$l16 = $t218;
$t219 = __loadF64($l11 + 5136);
$l93 = $t219;
$t220 = __loadI32($l11 + 5152);
$t221 = __loadI64($l11 + 5160);
$t222 = __loadI64($l11 + 5168);
F476::run($t220, $t221, $t222);
__storeI64($l57, 0);
__storeI64($l57 + 8, 0);
__storeI328($l57 + 16, 0);
$t223 = F152::run(0.0, $l10);
$l16 = ($l16 + $l93) + $t223;
__storeF64($l11 + 5088, $l16);
__storeF64($l11 + 5080, $l16);
$l93 = $l16;
break 17;
} while (false);
$t224 = (($l90 & 255) !== 9);
if ($t224) { break 2; }
$l92 = 0;
break 12;
} while (false);
$l92 = $l32 & ((int)(($l81 > (0.0))));
$t225 = (($l90 & 255) === 9);
if ($t225) { break 3; }
$t226 = $l92;
if ($t226) { break 3; }
$t227 = ($l69 === 0);
if ($t227) { break 2; }
break 10;
} while (false);
$t228 = (((int)((($l89 | $l69) === 0))) === 0);
if ($t228) { break 9; }
} while (false);
$l92 = 0;
} while (false);
$t229 = $l92 | $l47;
if ($t229) { break 8; }
$t230 = (($l90 & 255) === 9);
if ($t230) { break 8; }
$l92 = 0;
$t231 = ($l71 !== 0);
if ($t231) { break 8; }
$t232 = ($l68 !== 0);
if ($t232) { break 8; }
$t233 = __loadI328U($l11 + 5624);
$t234 = $t233 & 255;
if ($t234) { break 8; }
$t235 = __loadF64($l11 + 8216);
$l16 = $t235;
F807::run(($l11 + 5288) & 0xFFFFFFFF);
$l70 = 1;
$l92 = 0;
$l18 = $l19;
$t236 = ($l16 <= (0.001));
if ($t236) { break 10; }
break 9;
} while (false);
$t237 = (((int)(($l4 < (0.0)))) === 0);
if ($t237) { break 1; }
$l15 = ($l67 + 153) & 0xFFFFFFFF;
$l63 = $l68;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t238 = ($l63 === 0);
if ($t238) { break 2; }
do {
$t239 = __loadI328U($l15);
$t240 = ($t239 !== 1);
if ($t240) { break 1; }
$l9 = ($l15 + 4294967199) & 0xFFFFFFFF;
$t241 = __loadF64($l9);
$l4 = $t241;
$t242 = __loadI32((($l15 + 4294967279) & 0xFFFFFFFF));
$t243 = F1184::run($l1, $l2, $t242, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF);
$l16 = $t243;
__storeF64($l9, $l16);
$t244 = F152::run(0.0, $l16 - $l4);
__storeF64((($l15 + 4294967207) & 0xFFFFFFFF), $t244);
$t245 = F152::run($l4, $l16);
__storeF64((($l15 + 4294967215) & 0xFFFFFFFF), $t245);
} while (false);
$l63 = __add64($l63, -1);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l71 = (__ltu64(1, $l68)) ? $l68 : 1;
$l69 = -1;
$l66 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t246 = ($l66 === $l71);
if ($t246) { break 1; }
$l66 = __add64($l66, 1);
$l63 = $l69;
$l9 = $l52;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t247 = ($l63 === 0);
if ($t247) { break 3; }
$l15 = ($l67 + $l9) & 0xFFFFFFFF;
$t248 = __loadI32((($l15 + 144) & 0xFFFFFFFF));
$t249 = __loadI32((($l15 + 304) & 0xFFFFFFFF));
$t250 = (__s32($t248) <= __s32($t249));
if ($t250) { break 3; }
$l7 = ($l15 + 160) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l11 + 4888) & 0xFFFFFFFF, $l7, 160);
F1185::run(($l11 + 4888) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l11 + 616) & 0xFFFFFFFF, $l15, 160);
F1185::run(($l11 + 616) & 0xFFFFFFFF);
F1186::run($l7);
__copy($__bloodpdfEngineM, $l7, ($l11 + 616) & 0xFFFFFFFF, 160);
F1186::run($l15);
__copy($__bloodpdfEngineM, $l15, ($l11 + 4888) & 0xFFFFFFFF, 160);
$l63 = __add64($l63, 1);
$l9 = ($l9 + 4294967136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
$t251 = ($l6 === 0);
if ($t251) { break 1; }
$l94 = $l26;
$l26 = $l8;
break 2;
} while (false);
do {
$t252 = $l24;
if ($t252) { break 1; }
$l94 = $l26;
break 2;
} while (false);
$l4 = (__ltu64(1, $l68)) ? ($l30 * (__u64tof((__add64($l68, -1))))) : (0.0);
$l15 = ($l67 + 104) & 0xFFFFFFFF;
$l63 = $l68;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t253 = ($l63 === 0);
if ($t253) { break 2; }
$t254 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t255 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t256 = __loadF64($l15);
$l4 = $l4 + (($t254 + $t255) + $t256);
$l63 = __add64($l63, -1);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t257 = __loadI64($l1 + 264);
$t258 = !__ltu64($l14, $t257);
if ($t258) { break 2; }
$t259 = __loadI32($l1 + 256);
$l15 = ($t259 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
F1187::run(($l11 + 216) & 0xFFFFFFFF, $l15, $l4, $l5, $l21);
$t260 = __loadF64($l11 + 11904);
$l16 = $t260;
$t261 = __loadF64($l11 + 11888);
$l18 = $t261;
$t262 = __loadF64($l11 + 11936);
$l19 = $t262;
$t263 = __loadF64($l11 + 11920);
$l10 = $t263;
$l76 = $l4;
do {
$t264 = __loadI64($l11 + 216);
$l63 = $t264;
$t265 = ($l63 !== 1);
if ($t265) { break 1; }
$t266 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t267 = __loadI64($l11 + 224);
$t268 = F1117::run($t266, \unpack('e', \pack('q', $t267))[1], $l10, $l19, $l18, $l16);
$l76 = $t268;
} while (false);
$t269 = F1042::run($l15, $l76, $l5, $l10, $l19, $l18, $l16);
$l94 = $t269;
do {
$t270 = ($l63 !== 0);
if ($t270) { break 1; }
$t271 = ($l94 != $l4);
if ($t271) { break 1; }
$l94 = $l26;
$l26 = $l17;
break 2;
} while (false);
$l25 = (($l63 === 0)) ? $l25 : $l94;
$l22 = 1;
$l26 = $l94;
} while (false);
__storeI64($l11 + 4880, 0);
__storeI64($l11 + 4872, 0);
__storeI64($l11 + 4864, 0);
$t272 = ($l68 === 0);
if ($t272) { break 3; }
do {
$t273 = (($l36 & 255) === 0);
if ($t273) { break 1; }
$t274 = (($l22 | $l6) === 0);
if ($t274) { break 1; }
$l7 = ($l67 + 104) & 0xFFFFFFFF;
$l17 = $l26 + (0.01);
$l66 = 0;
$l4 = 0.0;
$l69 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l71 = (__ltu64($l68, $l66)) ? $l66 : $l68;
$l15 = ($l7 + (__mul32((($l66 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l63 = $l66;
$t275 = ($l68 === $l63);
if ($t275) { break 1; }
$t276 = ($l71 === $l63);
if ($t276) { break 2; }
$l66 = __add64($l63, 1);
$t277 = __loadF64((($l15 + 4294967264) & 0xFFFFFFFF));
$t278 = __loadF64((($l15 + 4294967288) & 0xFFFFFFFF));
$t279 = __loadF64($l15);
$l16 = ($t277 + $t278) + $t279;
$l9 = (int)(__ltu64($l69, $l63));
$t280 = ($l9 === 0);
if ($t280) { break 3; }
$t281 = (((int)(((($l30 + $l4) + $l16) > $l17))) === 0);
if ($t281) { break 3; }
__storeI64($l11 + 4032, $l63);
__storeI64($l11 + 4024, $l69);
F937::run(($l11 + 4864) & 0xFFFFFFFF, ($l11 + 4024) & 0xFFFFFFFF);
$l4 = $l16;
$l69 = $l63;
continue 5;
} while (false);
$t282 = !__ltu64($l69, $l68);
if ($t282) { break 8; }
__storeI64($l11 + 4008, $l69);
$l15 = ($l11 + 4008) & 0xFFFFFFFF;
break 7;
} while (false);
F48::run(269434734, 1589);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
$l4 = ($l4 + (($l9) ? $l30 : (0.0))) + $l16;
continue 1;
}
break;
}
} while (false);
__storeI64($l11 + 4040, 0);
$l15 = ($l11 + 4040) & 0xFFFFFFFF;
break 2;
} while (false);
F48::run(269434734, 1500);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l15 + 8, $l68);
F937::run(($l11 + 4864) & 0xFFFFFFFF, $l15);
} while (false);
$l15 = $l36 & 255;
$t283 = __loadF64($l11 + 11920);
$l4 = $t283;
$t284 = __loadF64($l11 + 11888);
$l16 = $t284;
$t285 = __loadF64($l11 + 11944);
$l17 = $t285;
$t286 = __loadF64($l11 + 11912);
$l18 = $t286;
do {
do {
do {
$t287 = __loadI64($l11 + 4872);
$l95 = $t287;
$t288 = ($l95 !== 1);
if ($t288) { break 1; }
$l29 = ((int)(($l15 === 0))) | ((int)(($l34 < 2)));
break 2;
} while (false);
$l29 = 0;
$t289 = (((int)(($l95 === 0))) === 0);
if ($t289) { break 1; }
$l63 = 0;
$l56 = 1;
$l7 = 0;
break 2;
} while (false);
$l56 = 0;
F78::run(($l11 + 192) & 0xFFFFFFFF, 0, 0, 0, 24, $l95, 0, 538869469);
$t290 = __loadI32($l11 + 192);
$l7 = $t290;
$t291 = __loadI64($l11 + 208);
$l63 = $t291;
} while (false);
__storeI64($l11 + 4856, $l63);
$l63 = 0;
__storeI64($l11 + 4848, 0);
$l9 = 0;
__storeI32($l11 + 4844, 0);
__storeI32($l11 + 4840, $l7);
$l7 = 0;
$l66 = 0;
do {
$t292 = $l56;
if ($t292) { break 1; }
F78::run(($l11 + 168) & 0xFFFFFFFF, 0, 0, 0, 8, $l95, 0, 538869469);
$t293 = __loadI32($l11 + 168);
$l7 = $t293;
$t294 = __loadI64($l11 + 184);
$l66 = $t294;
} while (false);
__storeI64($l11 + 4832, $l66);
__storeI64($l11 + 4824, 0);
__storeI32($l11 + 4820, 0);
__storeI32($l11 + 4816, $l7);
do {
$t295 = $l56;
if ($t295) { break 1; }
F78::run(($l11 + 144) & 0xFFFFFFFF, 0, 0, 0, 8, $l95, 0, 538869469);
$t296 = __loadI32($l11 + 144);
$l9 = $t296;
$t297 = __loadI64($l11 + 160);
$l63 = $t297;
} while (false);
__storeI64($l11 + 4808, $l63);
$l63 = 0;
__storeI64($l11 + 4800, 0);
$l7 = 0;
__storeI32($l11 + 4796, 0);
__storeI32($l11 + 4792, $l9);
$l9 = 0;
$l66 = 0;
do {
$t298 = $l56;
if ($t298) { break 1; }
F78::run(($l11 + 120) & 0xFFFFFFFF, 0, 0, 0, 8, $l95, 0, 538869469);
$t299 = __loadI32($l11 + 120);
$l9 = $t299;
$t300 = __loadI64($l11 + 136);
$l66 = $t300;
} while (false);
$l61 = $l27 & $l41;
$l15 = (int)(($l15 === 2));
__storeI64($l11 + 4784, $l66);
__storeI64($l11 + 4776, 0);
__storeI32($l11 + 4772, 0);
__storeI32($l11 + 4768, $l9);
do {
$t301 = $l56;
if ($t301) { break 1; }
F78::run(($l11 + 96) & 0xFFFFFFFF, 0, 0, 0, 8, $l95, 0, 538869469);
$t302 = __loadI32($l11 + 96);
$l7 = $t302;
$t303 = __loadI64($l11 + 112);
$l63 = $t303;
} while (false);
$l65 = $l61 ^ $l15;
$l75 = $l16 + $l4;
$l82 = $l18 + $l17;
__storeI64($l11 + 4760, $l63);
__storeI64($l11 + 4752, 0);
__storeI32($l11 + 4748, 0);
__storeI32($l11 + 4744, $l7);
$l64 = $l22 & $l29;
$l55 = $l6 | $l22;
$l51 = ($l1 + 2000) & 0xFFFFFFFF;
$l24 = $l35 & 255;
$l62 = $l29 & ((int)(($l24 === 0)));
$l70 = __mul32($l12, 3128);
$l96 = 0;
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
$t304 = ($l96 === $l95);
if ($t304) { break 1; }
$t305 = __loadI64($l11 + 4872);
$t306 = !__ltu64($l96, $t305);
if ($t306) { break 2; }
$t307 = __loadI32($l11 + 4864);
$l15 = ($t307 + (((($l96 & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t308 = __loadI64($l15 + 8);
$l63 = $t308;
$t309 = __loadI64($l15);
$l69 = $t309;
$l97 = __sub64($l63, $l69);
$t310 = __ltu64($l63, $l97);
if ($t310) { break 3; }
$l96 = __add64($l96, 1);
$l66 = (__ltu64($l63, $l69)) ? $l69 : $l63;
$l63 = $l66;
$t311 = __loadI64($l11 + 11816);
$l91 = $t311;
$l71 = (__ltu64($l91, $l69)) ? $l69 : $l91;
$l68 = $l71;
$t312 = __loadI32($l11 + 11808);
$l52 = $t312;
$l44 = ($l69 & 0xFFFFFFFF);
$l7 = __mul32($l44, 160);
$l9 = ($l52 + $l7) & 0xFFFFFFFF;
$l15 = $l9;
$l18 = (__ltu64(1, $l97)) ? ($l30 * (__u64tof((__add64($l97, -1))))) : (0.0);
$l4 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t313 = ($l69 === $l63);
if ($t313) { break 2; }
$t314 = ($l69 === $l68);
if ($t314) { break 6; }
__storeI328((($l15 + 152) & 0xFFFFFFFF), 0);
$t315 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$t316 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t317 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l4 = (($l4 + $t315) + $t316) + $t317;
$l63 = __add64($l63, -1);
$l68 = __add64($l68, -1);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l17 = $l26 - $l4;
$l15 = $l44;
$l63 = $l69;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t318 = ($l66 === $l63);
if ($t318) { break 2; }
do {
do {
do {
$t319 = (((int)(($l17 > (0.01)))) === 0);
if ($t319) { break 1; }
$t320 = !__ltu64($l63, $l91);
if ($t320) { break 10; }
$l67 = ($l63 & 0xFFFFFFFF);
$t321 = __loadF64((($l9 + 112) & 0xFFFFFFFF));
$t322 = ($t321 <= (0.0));
if ($t322) { break 2; }
$t323 = __loadF64((($l9 + 56) & 0xFFFFFFFF));
$t324 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
$t325 = ($t323 > $t324);
if ($t325) { break 2; }
break 3;
} while (false);
$t326 = !__ltu64($l63, $l91);
if ($t326) { break 10; }
$l67 = $l15;
$t327 = __loadF64((($l9 + 120) & 0xFFFFFFFF));
$t328 = ($t327 <= (0.0));
if ($t328) { break 1; }
$l67 = $l15;
$t329 = __loadF64((($l9 + 56) & 0xFFFFFFFF));
$t330 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
$t331 = (((int)(($t329 < $t330))) === 0);
if ($t331) { break 2; }
} while (false);
__storeI328((((($l52 + (__mul32($l67, 160))) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF), 1);
} while (false);
$l63 = __add64($l63, 1);
$l9 = ($l9 + 160) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t332 = ($l55 === 0);
if ($t332) { break 19; }
$l19 = 0.0;
$l63 = $l69;
$l4 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l52 + (__mul32((($l63 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t333 = ($l66 === $l63);
if ($t333) { break 2; }
$t334 = ($l71 === $l63);
if ($t334) { break 10; }
$l63 = __add64($l63, 1);
$t335 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t336 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t335 + $t336;
do {
$t337 = __loadI328U((($l15 + 152) & 0xFFFFFFFF));
$t338 = ($t337 !== 1);
if ($t338) { break 1; }
$t339 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t339);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t340 = __loadF64($l15 + 56);
$l19 = $l16 + ($l19 + $t340);
continue 2;
} while (false);
break;
}
$l98 = __add64($l97, 2);
$t341 = __ltu64($l98, $l97);
if ($t341) { break 8; }
$l53 = ($l52 + 152) & 0xFFFFFFFF;
$l99 = 0;
$l89 = __sub64(0, $l66);
$l57 = (0 - (($l44 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l72 = ($l26 - $l4) - $l19;
$l85 = -$l72;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t342 = ($l99 === $l98);
if ($t342) { break 20; }
$l99 = __add64($l99, 1);
$l68 = 0;
$l76 = 0.0;
$l63 = $l69;
$l84 = 0.0;
$l19 = 0.0;
$l10 = 0.0;
$l4 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = ($l52 + (__mul32((($l63 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t343 = ($l66 === $l63);
if ($t343) { break 2; }
$t344 = ($l71 === $l63);
if ($t344) { break 13; }
$l63 = __add64($l63, 1);
$t345 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$t346 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t345 + $t346;
do {
$t347 = __loadI328U((($l15 + 152) & 0xFFFFFFFF));
$t348 = ($t347 !== 1);
if ($t348) { break 1; }
$t349 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $l16 + ($l4 + $t349);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l68 = __add64($l68, 1);
$t350 = __loadF64($l15 + 120);
$l81 = $t350;
$l84 = $l84 + $l81;
$t351 = __loadF64($l15 + 112);
$l19 = $l19 + $t351;
$t352 = __loadF64($l15 + 64);
$l76 = $l76 + ($l81 * $t352);
$t353 = __loadF64($l15 + 56);
$l10 = $l16 + ($l10 + $t353);
continue 2;
} while (false);
break;
}
$t354 = ($l68 === 0);
if ($t354) { break 20; }
do {
do {
$l54 = (int)(($l97 === 0));
$t355 = ($l54 === 0);
if ($t355) { break 1; }
$l44 = 0;
break 2;
} while (false);
$t356 = F270::run($l97, 8, 538869469);
$l44 = ($t356 & 0xFFFFFFFF);
} while (false);
$l16 = ($l26 - $l4) - $l10;
do {
do {
$t357 = (((int)(($l17 > (0.01)))) === 0);
if ($t357) { break 1; }
do {
$t358 = (((int)(($l16 > (0.01)))) === 0);
if ($t358) { break 1; }
$t359 = (((int)(($l19 > (0.0)))) === 0);
if ($t359) { break 1; }
do {
$t360 = (((int)(($l19 < (1.0)))) === 0);
if ($t360) { break 1; }
$t361 = F152::run(0.0, $l72);
$t362 = F157::run($l16, $l19 * $t361);
$l16 = $t362;
} while (false);
$l4 = 0.0;
$l63 = $l69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l68 = __add64($l63, -1);
$l100 = __sub64(0, ((__ltu64($l91, $l63)) ? $l63 : $l91));
$l9 = ($l53 + (__mul32((($l63 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l9;
$l63 = $l68;
$t363 = ((__add64($l89, $l63)) === -1);
if ($t363) { break 5; }
$t364 = ((__add64($l100, $l63)) === -1);
if ($t364) { break 16; }
$l9 = ($l15 + 160) & 0xFFFFFFFF;
$l68 = __add64($l63, 1);
$t365 = __loadI328U($l15);
$t366 = $t365;
if ($t366) { continue 1; }
break;
}
$l63 = __add64($l63, 2);
$l15 = ($l15 + 4294967144) & 0xFFFFFFFF;
$t367 = __loadF64($l15 + 80);
$l10 = $t367;
$t368 = __loadF64($l15 + 56);
$t369 = __loadF64($l15 + 112);
$l76 = $t368 + ($l16 * (__fdiv($t369, $l19)));
$t370 = __loadF64($l15 + 88);
$t371 = F152::run($l10, $t370);
$t372 = F375::run($l76, $l10, $t371);
$l10 = $t372;
__storeF64((($l15 + 72) & 0xFFFFFFFF), $l10);
$l10 = $l10 - $l76;
__storeF64((($l44 + (((((__sub64($l68, $l69)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
$l4 = $l4 + $l10;
continue 1;
}
} while (false);
$t373 = ($l54 === 0);
if ($t373) { break 24; }
break 26;
} while (false);
$t374 = (((int)(($l16 < (-0.01)))) === 0);
if ($t374) { break 22; }
$t375 = (((int)(($l76 > (0.0)))) === 0);
if ($t375) { break 22; }
$l16 = -$l16;
do {
$t376 = (((int)(($l84 < (1.0)))) === 0);
if ($t376) { break 1; }
$t377 = F152::run(0.0, $l85);
$t378 = F157::run($l16, $l84 * $t377);
$l16 = $t378;
} while (false);
$l4 = 0.0;
$l63 = $l69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l68 = __add64($l63, -1);
$l100 = __sub64(0, ((__ltu64($l91, $l63)) ? $l63 : $l91));
$l9 = ($l53 + (__mul32((($l63 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l9;
$l63 = $l68;
$t379 = ((__add64($l89, $l63)) === -1);
if ($t379) { break 3; }
$t380 = ((__add64($l100, $l63)) === -1);
if ($t380) { break 15; }
$l9 = ($l15 + 160) & 0xFFFFFFFF;
$l68 = __add64($l63, 1);
$t381 = __loadI328U($l15);
$t382 = $t381;
if ($t382) { continue 1; }
break;
}
$l63 = __add64($l63, 2);
$l15 = ($l15 + 4294967144) & 0xFFFFFFFF;
$t383 = __loadF64($l15 + 80);
$l19 = $t383;
$t384 = __loadF64($l15 + 56);
$t385 = __loadF64($l15 + 120);
$t386 = __loadF64($l15 + 64);
$l10 = $t384 - ($l16 * (__fdiv(($t385 * $t386), $l76)));
$t387 = __loadF64($l15 + 88);
$t388 = F152::run($l19, $t387);
$t389 = F375::run($l10, $l19, $t388);
$l19 = $t389;
__storeF64((($l15 + 72) & 0xFFFFFFFF), $l19);
$l19 = $l19 - $l10;
__storeF64((($l44 + (((((__sub64($l68, $l69)) & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l19);
$l4 = $l4 + $l19;
continue 1;
}
} while (false);
$t390 = ((\abs($l4)) < (0.01));
if ($t390) { break 21; }
$l41 = ($l44 + $l57) & 0xFFFFFFFF;
$l38 = 0;
$l63 = $l69;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l68 = (__ltu64($l91, $l63)) ? $l63 : $l91;
$l9 = ($l63 & 0xFFFFFFFF);
$l15 = ($l52 + (__mul32($l9, 160))) & 0xFFFFFFFF;
$l9 = ($l41 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t391 = ($l66 === $l63);
if ($t391) { break 1; }
$t392 = ($l68 !== $l63);
if ($t392) { break 2; }
F48::run(269434734, 2192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t393 = $l54;
if ($t393) { break 1; }
F85::run($l44);
} while (false);
$t394 = $l38 & 1;
if ($t394) { continue 4; }
break 23;
} while (false);
$l63 = __add64($l63, 1);
do {
do {
$l67 = ($l15 + 152) & 0xFFFFFFFF;
$t395 = __loadI328U($l67);
$t396 = $t395;
if ($t396) { break 1; }
$t397 = __loadF64($l9);
$l16 = $t397;
$t398 = ((int)(($l4 > (0.0)))) & ((int)(($l16 > (0.01))));
if ($t398) { break 2; }
$t399 = ((int)(($l4 < (0.0)))) & ((int)(($l16 < (-0.01))));
if ($t399) { break 2; }
} while (false);
$l15 = ($l15 + 160) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l38 = 1;
__storeI328($l67, 1);
continue 1;
}
break;
}
} while (false);
$l17 = __u64tof((__add64($l95, -1)));
$l4 = (__ltu64(1, $l95)) ? ($l31 * $l17) : (0.0);
$l63 = 0;
$t400 = __loadI64($l11 + 4824);
$l69 = $t400;
$t401 = __loadI32($l11 + 4816);
$l9 = $t401;
$l15 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t402 = ($l95 === $l63);
if ($t402) { break 2; }
$t403 = ($l69 === $l63);
if ($t403) { break 13; }
$l63 = __add64($l63, 1);
$t404 = __loadF64($l15);
$l4 = $l4 + $t404;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
do {
$t405 = ($l6 === 0);
if ($t405) { break 1; }
do {
$t406 = $l22;
if ($t406) { break 1; }
do {
do {
$t407 = __loadI64($l1 + 264);
$t408 = !__ltu64($l14, $t407);
if ($t408) { break 1; }
$t409 = __loadI32($l1 + 256);
$l15 = ($t409 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
F511::run(($l11 + 16) & 0xFFFFFFFF, ($l15 + 1544) & 0xFFFFFFFF, $l5);
$t410 = __loadI64($l11 + 16);
$t411 = ($t410 === 1);
if ($t411) { break 2; }
break 20;
} while (false);
F48::run(269434734, 3201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l93 = 0.0;
$t412 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t413 = __loadI64($l11 + 24);
$t414 = __loadF64($l11 + 11920);
$t415 = __loadF64($l11 + 11936);
$t416 = __loadF64($l11 + 11888);
$t417 = __loadF64($l11 + 11904);
$t418 = F1117::run($t412, \unpack('e', \pack('q', $t413))[1], $t414, $t415, $t416, $t417);
$l18 = $t418;
$l15 = (int)(($l18 > $l4));
$l16 = ($l15) ? $l18 : (0.0);
$t419 = ($l95 !== 1);
if ($t419) { break 17; }
$l15 = $l22;
$l101 = 0.0;
$t420 = ($l18 > $l4);
if ($t420) { break 3; }
break 20;
} while (false);
$l15 = 1;
$l16 = $l94;
$t421 = ($l95 !== 1);
if ($t421) { break 16; }
$l16 = $l94;
$l15 = $l22;
break 2;
} while (false);
$l15 = 1;
$l16 = $l8;
$t422 = ($l95 !== 1);
if ($t422) { break 15; }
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
$t423 = ($l15 === 0);
if ($t423) { break 1; }
$t424 = (($l36 & 255) === 0);
if ($t424) { break 2; }
} while (false);
$t425 = (($l36 & 255) === 0);
if ($t425) { break 3; }
$t426 = ($l34 < 2);
if ($t426) { break 3; }
$t427 = (((int)(($l69 === 0))) === 0);
if ($t427) { break 2; }
F48::run(269434734, 3285);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t428 = ($l69 === 0);
if ($t428) { break 21; }
__storeF64($l9, $l16);
break 24;
} while (false);
$t429 = __loadF64($l9);
$l4 = $l16 - $t429;
$t430 = ($l34 + 4294967294) & 0xFFFFFFFF;
if ($t430 === 0) { break 3; } elseif ($t430 === 1) { break 4; } elseif ($t430 === 2) { break 5; } elseif ($t430 === 3) { break 6; } elseif ($t430 === 4) { break 7; } elseif ($t430 === 5) { break 8; } elseif ($t430 === 6) { break 2; } elseif ($t430 === 7) { break 2; } else { break 3; }
} while (false);
$t431 = ($l69 === 0);
if ($t431) { break 20; }
$t432 = __loadF64($l9);
$t433 = F152::run($t432, $l16);
__storeF64($l9, $t433);
break 22;
} while (false);
$l93 = 0.0;
do {
$t434 = (((int)(($l4 > (0.0)))) === 0);
if ($t434) { break 1; }
$l101 = $l4 * (0.5);
break 24;
} while (false);
$l101 = ($l65) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
break 23;
} while (false);
$l93 = 0.0;
$l101 = ($l65) ? $l4 : (0.0);
break 22;
} while (false);
$l93 = 0.0;
$l101 = ($l65) ? (0.0) : $l4;
break 21;
} while (false);
$l93 = 0.0;
$l101 = ($l61) ? $l4 : (0.0);
break 20;
} while (false);
$l93 = 0.0;
$l101 = ($l61) ? (0.0) : $l4;
break 19;
} while (false);
$l101 = $l4 * (0.5);
$l93 = 0.0;
break 18;
} while (false);
$l93 = 0.0;
$l101 = ($l65) ? ((($l4 < (0.0))) ? $l4 : (0.0)) : (0.0);
break 17;
} while (false);
F48::run(269434734, 1716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 1720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1742);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1782);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1801);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1837);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 1877);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 1901);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2017);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l93 = 0.0;
$t435 = __ltu64($l95, 2);
if ($t435) { break 2; }
$l101 = 0.0;
$t436 = ($l15 === 0);
if ($t436) { break 3; }
$l93 = 0.0;
$l4 = $l16 - $l4;
$t437 = F152::run(0.0, $l4);
$l16 = $t437;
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
$t438 = $l34;
if ($t438 === 0) { break 1; } elseif ($t438 === 1) { break 1; } elseif ($t438 === 2) { break 10; } elseif ($t438 === 3) { break 2; } elseif ($t438 === 4) { break 3; } elseif ($t438 === 5) { break 4; } elseif ($t438 === 6) { break 5; } elseif ($t438 === 7) { break 6; } elseif ($t438 === 8) { break 7; } else { break 8; }
} while (false);
$l93 = 0.0;
$t439 = (((int)(($l16 > (0.0)))) === 0);
if ($t439) { break 10; }
$l4 = __fdiv($l16, (__u64tof($l95)));
$l63 = $l95;
$l66 = $l69;
$l15 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t440 = ($l63 === 0);
if ($t440) { break 12; }
$t441 = ($l66 === 0);
if ($t441) { break 9; }
$t442 = __loadF64($l15);
__storeF64($l15, $l4 + $t442);
$l63 = __add64($l63, -1);
$l66 = __add64($l66, -1);
$l15 = ($l15 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l93 = 0.0;
$l101 = ($l65) ? (0.0) : $l4;
break 12;
} while (false);
$l93 = 0.0;
$l101 = ($l61) ? $l4 : (0.0);
break 11;
} while (false);
$l93 = 0.0;
$l101 = ($l61) ? (0.0) : $l4;
break 10;
} while (false);
$l101 = $l4 * (0.5);
break 9;
} while (false);
$t443 = (((int)(($l4 > (0.0)))) === 0);
if ($t443) { break 4; }
$l93 = __fdiv($l16, $l17);
break 7;
} while (false);
$t444 = (((int)(($l4 > (0.0)))) === 0);
if ($t444) { break 3; }
$l93 = __fdiv($l16, (__u64tof($l95)));
$l101 = $l93 * (0.5);
break 7;
} while (false);
$l93 = 0.0;
$t445 = (((int)(($l4 > (0.0)))) === 0);
if ($t445) { break 3; }
$l93 = __fdiv($l16, (__u64tof((__add64($l95, 1)))));
$l101 = $l93;
break 6;
} while (false);
F48::run(269434734, 3384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l93 = 0.0;
} while (false);
$l101 = ($l65) ? $l4 : $l93;
break 3;
} while (false);
$l93 = 0.0;
} while (false);
$l101 = 0.0;
} while (false);
do {
do {
$t446 = ($l56 === 0);
if ($t446) { break 1; }
$l32 = 1;
$l57 = 0;
break 2;
} while (false);
$t447 = F270::run($l95, 8, 538869469);
$l57 = ($t447 & 0xFFFFFFFF);
$l32 = (int)(($l95 === 0));
} while (false);
$l63 = __add64($l95, -1);
$l66 = 0;
$l85 = $l101;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t448 = ($l63 === -1);
if ($t448) { break 2; }
$l71 = ($l65) ? $l63 : $l66;
$l15 = ((($l71 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
__storeF64((($l57 + $l15) & 0xFFFFFFFF), $l85);
$t449 = !__ltu64($l71, $l69);
if ($t449) { break 3; }
$l63 = __add64($l63, -1);
$l66 = __add64($l66, 1);
$t450 = __loadF64((($l9 + $l15) & 0xFFFFFFFF));
$l85 = $l93 + ($l31 + ($l85 + $t450));
continue 1;
}
} while (false);
__storeI64($l11 + 4280, 0);
__storeI64($l11 + 4272, 0);
__storeI64($l11 + 4264, 0);
$l84 = ($l22) ? $l94 : (-1.0);
$l20 = ($l6) ? 24 : 32;
$l60 = $l27 & $l6;
$l59 = __mul32($l3, 28);
$l71 = 0;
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
$t451 = ($l71 === $l95);
if ($t451) { break 1; }
$t452 = __loadI64($l11 + 4872);
$t453 = __ltu64($l71, $t452);
if ($t453) { break 2; }
F48::run(269434734, 3534);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t454 = $l32;
if ($t454) { break 1; }
F85::run($l57);
} while (false);
do {
$t455 = __loadI64($l11 + 4760);
$t456 = ($t455 === 0);
if ($t456) { break 1; }
$t457 = __loadI6432U($l11 + 4744);
F85::run($t457);
} while (false);
do {
$t458 = __loadI64($l11 + 4784);
$t459 = ($t458 === 0);
if ($t459) { break 1; }
$t460 = __loadI6432U($l11 + 4768);
F85::run($t460);
} while (false);
do {
$t461 = __loadI64($l11 + 4808);
$t462 = ($t461 === 0);
if ($t462) { break 1; }
$t463 = __loadI6432U($l11 + 4792);
F85::run($t463);
} while (false);
do {
$t464 = __loadI64($l11 + 4832);
$t465 = ($t464 === 0);
if ($t465) { break 1; }
$t466 = __loadI6432U($l11 + 4816);
F85::run($t466);
} while (false);
$t467 = __loadI32($l11 + 4840);
$t468 = __loadI64($l11 + 4848);
$t469 = __loadI64($l11 + 4856);
F1188::run($t467, $t468, $t469);
do {
$t470 = __loadI64($l11 + 4880);
$t471 = ($t470 === 0);
if ($t471) { break 1; }
$t472 = __loadI6432U($l11 + 4864);
F85::run($t472);
} while (false);
$t473 = __loadI32($l11 + 11808);
$t474 = __loadI64($l11 + 11816);
$t475 = __loadI64($l11 + 11824);
F1189::run($t473, $t474, $t475);
$t476 = ($l6 === 0);
if ($t476) { break 2; }
$l30 = ($l56) ? $l101 : (($l85 - $l31) - $l93);
break 3;
} while (false);
$t477 = __loadI32($l11 + 4864);
$l9 = ($l71 & 0xFFFFFFFF);
$l15 = ($t477 + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t478 = __loadI64($l15 + 8);
$l97 = $t478;
$t479 = __loadI64($l15);
$l68 = $t479;
$l63 = __sub64($l97, $l68);
$t480 = __ltu64($l97, $l63);
if ($t480) { break 6; }
$t481 = __loadI64($l11 + 4824);
$t482 = !__ltu64($l71, $t481);
if ($t482) { break 5; }
$t483 = __loadI64($l11 + 4776);
$t484 = !__ltu64($l71, $t483);
if ($t484) { break 4; }
$t485 = __loadI64($l11 + 4752);
$t486 = !__ltu64($l71, $t485);
if ($t486) { break 3; }
$l15 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$t487 = __loadF64((($l57 + $l15) & 0xFFFFFFFF));
$l72 = $t487;
$t488 = __loadI32($l11 + 4816);
$t489 = __loadF64((($t488 + $l15) & 0xFFFFFFFF));
$l76 = $t489;
$l16 = 0.0;
$t490 = __loadI32($l11 + 4768);
$t491 = __loadF64((($t490 + $l15) & 0xFFFFFFFF));
$l4 = ($l55) ? ($l26 - $t491) : (0.0);
do {
$t492 = __loadI32($l11 + 4744);
$t493 = __loadI64((($t492 + $l15) & 0xFFFFFFFF));
$l66 = $t493;
$l7 = (int)(($l66 === 0));
$t494 = $l7;
if ($t494) { break 1; }
$t495 = F152::run(0.0, $l4);
$l16 = __fdiv($t495, (__u64tof($l66)));
} while (false);
$l17 = ($l7) ? $l4 : ((($l4 > (0.0))) ? (0.0) : $l4);
$t496 = F152::run(0.0, $l17);
$l18 = $t496;
do {
do {
$t497 = $l7;
if ($t497) { break 1; }
$t498 = ($l4 <= (0.0));
if ($t498) { break 2; }
} while (false);
$l4 = 0.0;
$l10 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t499 = $l33;
if ($t499 === 0) { break 7; } elseif ($t499 === 1) { break 7; } elseif ($t499 === 2) { break 7; } elseif ($t499 === 3) { break 1; } elseif ($t499 === 4) { break 2; } elseif ($t499 === 5) { break 3; } elseif ($t499 === 6) { break 22; } elseif ($t499 === 7) { break 4; } elseif ($t499 === 8) { break 5; } elseif ($t499 === 9) { break 6; } elseif ($t499 === 10) { break 8; } else { break 9; }
} while (false);
$l10 = 0.0;
$l4 = ($l28) ? (0.0) : $l17;
break 21;
} while (false);
$l10 = 0.0;
$l4 = ($l60) ? $l17 : (0.0);
break 20;
} while (false);
$l10 = 0.0;
$l4 = ($l60) ? (0.0) : $l17;
break 19;
} while (false);
$l10 = 0.0;
$l4 = ($l6) ? $l17 : (0.0);
break 18;
} while (false);
$l4 = $l17 * (0.5);
$l10 = 0.0;
break 17;
} while (false);
$t500 = __ltu64($l63, 2);
if ($t500) { break 1; }
$t501 = ($l18 > (0.0));
if ($t501) { break 15; }
} while (false);
$l10 = 0.0;
$l4 = ($l28) ? $l17 : (0.0);
break 15;
} while (false);
do {
$t502 = ($l63 === 0);
if ($t502) { break 1; }
$t503 = ($l18 > (0.0));
if ($t503) { break 13; }
} while (false);
$l10 = 0.0;
$l4 = ($l28) ? ((($l17 < (0.0))) ? $l17 : (0.0)) : (0.0);
break 14;
} while (false);
$t504 = ($l18 > (0.0));
if ($t504) { break 10; }
$l10 = 0.0;
$l4 = ($l28) ? ((($l17 < (0.0))) ? $l17 : (0.0)) : (0.0);
break 13;
} while (false);
$l10 = 0.0;
$l4 = ($l28) ? $l4 : (0.0);
break 12;
} while (false);
$t505 = __loadI32($l11 + 4264);
$l15 = ($t505 + 88) & 0xFFFFFFFF;
$t506 = __loadI64($l11 + 4272);
$l63 = $t506;
$l4 = $l75;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t507 = ($l63 === 0);
if ($t507) { break 2; }
$t508 = __loadI32($l15);
F111::run(($l11 + 776) & 0xFFFFFFFF, $t508, $l51);
$l9 = ($l15 + 4294967232) & 0xFFFFFFFF;
$l7 = ($l15 + 4294967216) & 0xFFFFFFFF;
$l63 = __add64($l63, -1);
$l15 = ($l15 + 104) & 0xFFFFFFFF;
$t509 = __loadF64($l7);
$t510 = __loadF64($l9);
$t511 = __loadF64($l11 + 792);
$t512 = F152::run($l4, ($t509 + $t510) + $t511);
$l4 = $t512;
continue 1;
}
} while (false);
$t513 = F152::run(0.0, $l4 - $l75);
$l30 = $t513;
} while (false);
do {
do {
do {
do {
$t514 = __loadI64($l11 + 11792);
$l63 = $t514;
$t515 = __loadI64($l11 + 11768);
$t516 = (($l63 | $t515) === 0);
if ($t516) { break 1; }
$t517 = __loadI64($l1 + 264);
$t518 = !__ltu64($l14, $t517);
if ($t518) { break 4; }
$l18 = $l94;
$t519 = $l22;
if ($t519) { break 3; }
$t520 = __loadI32($l1 + 256);
$l15 = ($t520 + (__mul32($l12, 3128))) & 0xFFFFFFFF;
F1187::run($l11, $l15, $l30, $l5, $l21);
$t521 = __loadI64($l11);
$t522 = ($t521 !== 1);
if ($t522) { break 2; }
$t523 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t524 = __loadI64($l11 + 8);
$t525 = __loadF64($l11 + 11920);
$l4 = $t525;
$t526 = __loadF64($l11 + 11936);
$l16 = $t526;
$t527 = __loadF64($l11 + 11888);
$l17 = $t527;
$t528 = __loadF64($l11 + 11904);
$l18 = $t528;
$t529 = F1117::run($t523, \unpack('e', \pack('q', $t524))[1], $l4, $l16, $l17, $l18);
$t530 = F1042::run($l15, $t529, $l5, $l4, $l16, $l17, $l18);
$l18 = $t530;
break 3;
} while (false);
do {
$t531 = __loadI64($l11 + 11776);
$t532 = ($t531 === 0);
if ($t532) { break 1; }
$t533 = __loadI6432U($l11 + 11760);
F85::run($t533);
} while (false);
$t534 = __loadI64($l11 + 11800);
$t535 = ($t534 === 0);
if ($t535) { break 9; }
$t536 = __loadI32($l11 + 11784);
$l67 = $t536;
break 8;
} while (false);
$t537 = __loadF64($l11 + 11920);
$t538 = __loadF64($l11 + 11936);
$t539 = __loadF64($l11 + 11888);
$t540 = __loadF64($l11 + 11904);
$t541 = F1042::run($l15, $l30, $l5, $t537, $t538, $t539, $t540);
$l18 = $t541;
} while (false);
$l4 = 0.5;
do {
do {
do {
do {
do {
do {
do {
$t542 = ($l33 + 4294967293) & 0xFFFFFFFF;
if ($t542 === 0) { break 1; } elseif ($t542 === 1) { break 3; } elseif ($t542 === 2) { break 2; } elseif ($t542 === 3) { break 4; } elseif ($t542 === 4) { break 5; } elseif ($t542 === 5) { break 7; } elseif ($t542 === 6) { break 6; } elseif ($t542 === 7) { break 7; } elseif ($t542 === 8) { break 7; } else { break 6; }
} while (false);
$l4 = ($l28) ? (0.0) : (1.0);
break 6;
} while (false);
$l4 = ($l60) ? (0.0) : (1.0);
break 5;
} while (false);
$l4 = ($l60) ? (1.0) : (0.0);
break 4;
} while (false);
$l4 = 0.0;
break 3;
} while (false);
$l4 = ($l6) ? (1.0) : (0.0);
break 2;
} while (false);
$l4 = ($l28) ? (1.0) : (0.0);
} while (false);
$l25 = ($l65) ? (1.0) : (0.0);
$l10 = ($l65) ? (0.0) : (1.0);
$l76 = ($l61) ? (1.0) : (0.0);
$l84 = ($l61) ? (0.0) : (1.0);
$t543 = __loadI32($l11 + 11784);
$l67 = $t543;
$l15 = $l67;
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
$t544 = ($l63 === 0);
if ($t544) { break 1; }
$t545 = __loadI64($l15);
$l66 = $t545;
$t546 = __loadI64($l1 + 3184);
$l69 = $t546;
$t547 = !__ltu64($l66, $l69);
if ($t547) { break 9; }
$l9 = 0;
do {
$t548 = __loadI64($l1 + 1424);
$t549 = __loadI32((($l15 + 8) & 0xFFFFFFFF));
$l7 = $t549;
$t550 = !__ltu64($l7, $t548);
if ($t550) { break 1; }
$t551 = __loadI32($l1 + 1416);
$t552 = __loadI32((($t551 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t552;
} while (false);
$t553 = __loadI64($l1 + 264);
$t554 = !__ltu64($l9, $t553);
if ($t554) { break 2; }
$l16 = 0.5;
$t555 = __loadI32($l1 + 256);
$t556 = __loadI328U((((($t555 + (__mul32($l9, 3128))) & 0xFFFFFFFF) + 3074) & 0xFFFFFFFF));
$t557 = F605::run($l35, $t556);
$t558 = (($t557 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t558 === 0) { break 7; } elseif ($t558 === 1) { break 6; } elseif ($t558 === 2) { break 5; } elseif ($t558 === 3) { break 8; } else { break 4; }
} while (false);
do {
$t559 = __loadI64($l11 + 11800);
$t560 = ($t559 === 0);
if ($t560) { break 1; }
F85::run($l67);
} while (false);
$t561 = __loadI64($l11 + 11768);
$l63 = $t561;
$t562 = __loadI32($l11 + 11760);
$l67 = $t562;
$l15 = $l67;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t563 = ($l63 === 0);
if ($t563) { break 2; }
do {
$t564 = __loadI64($l15);
$l66 = $t564;
$t565 = __loadI64($l1 + 3208);
$l69 = $t565;
$t566 = !__ltu64($l66, $l69);
if ($t566) { break 1; }
$l9 = 0;
do {
$t567 = __loadI64($l1 + 1424);
$t568 = __loadI32((($l15 + 8) & 0xFFFFFFFF));
$l7 = $t568;
$t569 = !__ltu64($l7, $t567);
if ($t569) { break 1; }
$t570 = __loadI32($l1 + 1416);
$t571 = __loadI32((($t570 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t571;
} while (false);
$t572 = __loadI64($l1 + 264);
$t573 = !__ltu64($l9, $t572);
if ($t573) { break 5; }
$l16 = 0.5;
do {
do {
do {
do {
do {
$t574 = __loadI32($l1 + 256);
$t575 = __loadI328U((((($t574 + (__mul32($l9, 3128))) & 0xFFFFFFFF) + 3074) & 0xFFFFFFFF));
$t576 = F605::run($l35, $t575);
$t577 = (($t576 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t577 === 0) { break 1; } elseif ($t577 === 1) { break 2; } elseif ($t577 === 2) { break 3; } elseif ($t577 === 3) { break 5; } else { break 4; }
} while (false);
$l16 = $l10;
break 4;
} while (false);
$l16 = $l76;
break 3;
} while (false);
$l16 = $l84;
break 2;
} while (false);
$l16 = $l25;
} while (false);
$l17 = ($l6) ? $l16 : $l4;
$l16 = ($l6) ? $l4 : $l16;
$l19 = $l82 + ($l8 * $l16);
$t578 = __loadI32($l1 + 3200);
$l7 = $t578;
do {
$t579 = __loadI64($l1 + 3216);
$t580 = ($t579 !== 0);
if ($t580) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l69);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l7);
F174::run(($l11 + 776) & 0xFFFFFFFF, $l69, $l69, 538869469);
$t581 = __loadI32($l11 + 776);
$l7 = $t581;
$t582 = __loadI64($l11 + 784);
$l69 = $t582;
$t583 = __loadI64($l11 + 792);
__storeI64($l1 + 3216, $t583);
__storeI64($l1 + 3208, $l69);
__storeI32($l1 + 3204, 0);
__storeI32($l1 + 3200, $l7);
} while (false);
$l9 = __mul32((($l66 & 0xFFFFFFFF)), 136);
__storeF64((((($l7 + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l19);
$t584 = __loadI32($l39);
__storeF64((((($t584 + $l9) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l75 + ($l18 * $l17));
$t585 = __loadI32($l39);
__storeF64((((($t585 + $l9) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l16);
$t586 = __loadI32($l39);
__storeF64((((($t586 + $l9) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l17);
$t587 = __loadI32($l39);
__storeI328((((($t587 + $l9) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
} while (false);
$l63 = __add64($l63, -1);
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t588 = __loadI64($l11 + 11776);
$t589 = ($t588 === 0);
if ($t589) { break 16; }
break 15;
} while (false);
F48::run(269434734, 4488);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 4593);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l25;
break 4;
} while (false);
$l16 = $l84;
break 3;
} while (false);
$l16 = $l76;
break 2;
} while (false);
$l16 = $l10;
} while (false);
$l17 = ($l6) ? $l16 : $l4;
$l16 = ($l6) ? $l4 : $l16;
$l19 = $l82 + ($l8 * $l16);
$t590 = __loadI32($l1 + 3176);
$l7 = $t590;
do {
$t591 = __loadI64($l1 + 3192);
$t592 = ($t591 !== 0);
if ($t592) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l69);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l7);
F174::run(($l11 + 776) & 0xFFFFFFFF, $l69, $l69, 538869469);
$t593 = __loadI32($l11 + 776);
$l7 = $t593;
$t594 = __loadI64($l11 + 784);
$l69 = $t594;
$t595 = __loadI64($l11 + 792);
__storeI64($l1 + 3192, $t595);
__storeI64($l1 + 3184, $l69);
__storeI32($l1 + 3180, 0);
__storeI32($l1 + 3176, $l7);
} while (false);
$l9 = __mul32((($l66 & 0xFFFFFFFF)), 136);
__storeF64((((($l7 + $l9) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF), $l19);
$t596 = __loadI32($l40);
__storeF64((((($t596 + $l9) & 0xFFFFFFFF) + 96) & 0xFFFFFFFF), $l75 + ($l18 * $l17));
$t597 = __loadI32($l40);
__storeF64((((($t597 + $l9) & 0xFFFFFFFF) + 104) & 0xFFFFFFFF), $l16);
$t598 = __loadI32($l40);
__storeF64((((($t598 + $l9) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF), $l17);
$t599 = __loadI32($l40);
__storeI328((((($t599 + $l9) & 0xFFFFFFFF) + 133) & 0xFFFFFFFF), 1);
} while (false);
$l63 = __add64($l63, -1);
$l15 = ($l15 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(269434734, 4406);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3554);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3550);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3542);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 3538);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l67);
} while (false);
$t600 = __loadI64($l11 + 4280);
__storeI64($l11 + 792, $t600);
$t601 = __loadI64($l11 + 4272);
__storeI64($l11 + 784, $t601);
$t602 = __loadI64($l11 + 4264);
__storeI64($l11 + 776, $t602);
F1190::run($l0, $l1, $l2, 4, $l3, $l12, ($l11 + 11920) & 0xFFFFFFFF, ($l11 + 11888) & 0xFFFFFFFF, ($l11 + 11856) & 0xFFFFFFFF, $l23, $l30, $l22, $l94, $l5, $l21, $l37, $l43, $l42, ($l11 + 11832) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
do {
$t603 = __loadI64($l11 + 11848);
$t604 = ($t603 < 1);
if ($t604) { break 1; }
F64::run(($l11 + 11832) & 0xFFFFFFFF);
} while (false);
F1191::run($l1, $l46);
F1192::run($l1, $l45);
$__bloodpdfEngineG0 = ($l11 + 11952) & 0xFFFFFFFF;
return;
} while (false);
do {
$l66 = __add64($l63, 1);
$t605 = ($l66 === 0);
if ($t605) { break 1; }
$l10 = __fdiv($l18, (__u64tof($l66)));
$l4 = $l10;
break 4;
} while (false);
F45::run(269434734, 3722);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = __fdiv($l18, (__u64tof($l63)));
$l4 = $l10 * (0.5);
break 2;
} while (false);
$l10 = __fdiv($l18, (__u64tof((__add64($l63, -1)))));
} while (false);
$t606 = __loadI64($l11 + 4800);
$t607 = !__ltu64($l71, $t606);
if ($t607) { break 4; }
$t608 = __loadI32($l11 + 4792);
$t609 = __loadF64((($t608 + $l15) & 0xFFFFFFFF));
$l80 = $t609;
do {
do {
$l36 = (int)(($l63 === 0));
$t610 = ($l36 === 0);
if ($t610) { break 1; }
$l24 = 0;
break 2;
} while (false);
$t611 = F270::run($l63, 8, 538869469);
$l24 = ($t611 & 0xFFFFFFFF);
} while (false);
$l99 = __add64($l71, 1);
$l63 = __add64(($l68 ^ -1), $l97);
$t612 = __loadI32($l11 + 4840);
$l70 = $t612;
$l44 = __mul32($l9, 24);
$l9 = ($l70 + $l44) & 0xFFFFFFFF;
$l66 = 0;
$t613 = __loadI64($l11 + 4848);
$l89 = $t613;
$t614 = __loadI32($l11 + 11808);
$l52 = $t614;
$t615 = __loadI64($l11 + 11816);
$l100 = $t615;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t616 = ($l63 !== -1);
if ($t616) { break 1; }
$l69 = __sub64($l68, $l97);
$l81 = $l75 + $l72;
$l72 = $l82 + $l72;
$l67 = __mul32((($l68 & 0xFFFFFFFF)), 160);
$l63 = 0;
$l7 = 8;
$t617 = __loadI32($l11 + 4844);
$l34 = $t617;
$t618 = __loadI64($l11 + 4856);
$l91 = $t618;
$l52 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t619 = ((__add64($l69, $l63)) === 0);
if ($t619) { break 1; }
$t620 = __loadI64($l11 + 11816);
$t621 = __ltu64((__add64($l68, $l63)), $t620);
if ($t621) { break 2; }
F48::run(269434734, 3835);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l11 + 4856, $l91);
__storeI64($l11 + 4848, $l89);
__storeI32($l11 + 4840, $l70);
__storeI32($l11 + 4844, $l34);
$l71 = $l99;
$t622 = $l36;
if ($t622) { continue 5; }
F85::run($l24);
$l71 = $l99;
continue 5;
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
$t623 = !__ltu64($l71, $l89);
if ($t623) { break 1; }
$t624 = __loadI64((((($l70 + $l44) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l66 = $t624;
$t625 = !__ltu64($l63, $l66);
if ($t625) { break 2; }
$t626 = __loadI32($l11 + 11808);
$l41 = $t626;
do {
$t627 = ($l91 !== 0);
if ($t627) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l89);
$l34 = 0;
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l70);
F1193::run(($l11 + 776) & 0xFFFFFFFF, $l89, $l89);
$t628 = __loadI64($l11 + 792);
$l91 = $t628;
$t629 = __loadI64($l11 + 784);
$l89 = $t629;
$t630 = __loadI32($l11 + 776);
$l70 = $t630;
$t631 = __loadI64((($l70 + $l44) & 0xFFFFFFFF) + 8);
$l66 = $t631;
} while (false);
$t632 = !__ltu64($l63, $l66);
if ($t632) { break 3; }
$l15 = ($l70 + $l44) & 0xFFFFFFFF;
$t633 = __loadI32($l15);
$l9 = $t633;
do {
$t634 = __loadI64($l15 + 16);
$t635 = ($t634 !== 0);
if ($t635) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l66);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l9);
F586::run(($l11 + 776) & 0xFFFFFFFF, $l66, $l66, 538869469);
$t636 = __loadI32($l11 + 776);
$l9 = $t636;
$t637 = __loadI64($l11 + 784);
$l66 = $t637;
$t638 = __loadI64($l11 + 792);
__storeI64($l15 + 16, $t638);
__storeI64($l15 + 8, $l66);
__storeI32($l15 + 4, 0);
__storeI32($l15, $l9);
} while (false);
$l38 = ($l9 + $l7) & 0xFFFFFFFF;
$l15 = ($l38 + 4294967288) & 0xFFFFFFFF;
$t639 = __loadI328U($l15);
$l9 = $t639;
__storeI328($l15, 0);
$t640 = ($l9 === 0);
if ($t640) { break 10; }
__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, $l38, 104);
$t641 = __loadI32($l11 + 4248);
F111::run(($l11 + 776) & 0xFFFFFFFF, $t641, $l51);
do {
$t642 = __loadI64($l1 + 264);
$l9 = ($l41 + $l67) & 0xFFFFFFFF;
$l54 = ($l9 + 140) & 0xFFFFFFFF;
$t643 = __loadI32($l54);
$l15 = $t643;
$t644 = !__ltu64($l15, $t642);
if ($t644) { break 1; }
$t645 = __loadF64($l11 + 800);
$l19 = $t645;
$t646 = __loadF64($l11 + 792);
$l17 = $t646;
$t647 = __loadF64($l11 + 784);
$l10 = $t647;
$t648 = __loadF64($l11 + 776);
$l18 = $t648;
$t649 = __loadF64((($l9 + 96) & 0xFFFFFFFF));
$t650 = __loadI328U((($l9 + 150) & 0xFFFFFFFF));
$l4 = $t649 + (($t650) ? $l16 : (0.0));
$t651 = __loadI32($l1 + 256);
$l15 = ($t651 + (__mul32($l15, 3128))) & 0xFFFFFFFF;
$t652 = __loadI32($l15 + 2984);
$l38 = $t652;
$t653 = __loadI328U($l15 + 3036);
$l29 = $t653;
$t654 = __loadI328U($l15 + 3074);
$t655 = F605::run($l35, $t654);
$l41 = $t655 & 255;
do {
do {
do {
do {
do {
$t656 = ($l6 === 0);
if ($t656) { break 1; }
$l53 = ($l15 + 1656) & 0xFFFFFFFF;
$t657 = __loadI328U((($l15 + 1608) & 0xFFFFFFFF));
$l54 = $t657;
$l64 = 0;
do {
$t658 = __loadI328U((($l9 + 148) & 0xFFFFFFFF));
$l62 = $t658;
$t659 = $l62;
if ($t659) { break 1; }
$t660 = __loadI328U((($l9 + 149) & 0xFFFFFFFF));
$t661 = $t660;
if ($t661) { break 1; }
$t662 = __loadI328U($l11 + 4262);
$t663 = (($t662 & 255) !== 4);
if ($t663) { break 1; }
$t664 = $l22;
if ($t664) { break 1; }
$t665 = __loadI328U($l15 + 3070);
$l64 = (int)(($t665 > 1));
} while (false);
$t666 = __loadI328U($l53);
$l53 = $t666;
$l54 = $l54 & 255;
$t667 = ($l54 === 0);
if ($t667) { break 13; }
$t668 = (($l53 & 255) === 0);
if ($t668) { break 13; }
$t669 = __loadI328U((($l15 + 1488) & 0xFFFFFFFF));
$t670 = ($t669 | ((($l41 === 1)) ? 0 : $l41)) & 255;
if ($t670) { break 12; }
F142::run(($l11 + 776) & 0xFFFFFFFF, $l15, $l8);
$t671 = __loadF64($l11 + 792);
$l19 = $t671;
$t672 = __loadF64($l11 + 776);
$l10 = $t672;
F143::run(($l11 + 776) & 0xFFFFFFFF, $l15);
$t673 = __loadF64($l11 + 776);
$l78 = $t673;
$t674 = __loadF64($l11 + 792);
$l79 = $t674;
$l86 = (($l10 + $l19) + $l78) + $l79;
$t675 = __loadF64($l11 + 4184);
$l87 = $t675;
$t676 = F152::run(0.0, (($l76 - $l18) - $l17) - $l86);
$t677 = F1042::run($l15, $t676, $l25, $l10, $l19, $l78, $l79);
$t678 = F152::run($l87, $l86 + $t677);
$l19 = $t678;
$t679 = ($l62 === 0);
if ($t679) { break 2; }
break 11;
} while (false);
$t680 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$l53 = $t680;
$t681 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$l64 = $t681;
$t682 = ($l64 === 0);
if ($t682) { break 4; }
$t683 = ($l41 > 1);
if ($t683) { break 4; }
$t684 = (($l53 & 255) === 0);
if ($t684) { break 4; }
$t685 = __loadI328U((($l15 + 1464) & 0xFFFFFFFF));
$t686 = $t685;
if ($t686) { break 4; }
$t687 = __loadI328U((($l9 + 148) & 0xFFFFFFFF));
$t688 = $t687;
if ($t688) { break 4; }
F142::run(($l11 + 776) & 0xFFFFFFFF, $l15, $l8);
$t689 = __loadF64($l11 + 800);
$l17 = $t689;
$t690 = __loadF64($l11 + 784);
$l18 = $t690;
F143::run(($l11 + 776) & 0xFFFFFFFF, $l15);
$t691 = __loadF64($l11 + 800);
$l86 = $t691;
$t692 = __loadF64($l11 + 784);
$l87 = $t692;
$l78 = (($l17 + $l18) + $l86) + $l87;
$t693 = F152::run(0.0, (($l76 - $l19) - $l10) - $l78);
$l79 = $t693;
$l62 = ($l9 + 149) & 0xFFFFFFFF;
$t694 = __loadI328U($l62);
$t695 = ($t694 !== 1);
if ($t695) { break 2; }
$t696 = F513::run($l15, $l79, $l8, $l18, $l17, $l87, $l86);
$l17 = $t696;
break 3;
} while (false);
$t697 = __loadI328U((($l9 + 149) & 0xFFFFFFFF));
$t698 = $t697;
if ($t698) { break 9; }
do {
$t699 = $l64;
if ($t699) { break 1; }
do {
$t700 = __loadI328U($l11 + 4262);
$l64 = $t700;
$t701 = ($l64 !== 5);
if ($t701) { break 1; }
$t702 = __loadI328U($l15 + 1584);
$t703 = ($t702 !== 4);
if ($t703) { break 2; }
} while (false);
$t704 = (((int)(($l19 > ($l87 + (0.01))))) === 0);
if ($t704) { break 10; }
$t705 = ((($l64 + 4294967292) & 0xFFFFFFFF) < 3);
if ($t705) { break 1; }
$t706 = __loadI32((($l9 + 136) & 0xFFFFFFFF));
$t707 = F1194::run($l1, $t706, 0);
$t708 = (($t707 & 1) === 0);
if ($t708) { break 10; }
} while (false);
__storeF64($l11 + 3928, $l19);
__storeI64($l11 + 3920, 1);
$t709 = __loadI32((($l9 + 136) & 0xFFFFFFFF));
$t710 = __loadF64((($l9 + 72) & 0xFFFFFFFF));
F515::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t709, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, 1, $t710, ($l11 + 3920) & 0xFFFFFFFF);
$t711 = __loadI32($l11 + 4192);
$t712 = __loadI64($l11 + 4200);
$t713 = __loadI64($l11 + 4208);
F476::run($t711, $t712, $t713);
__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
break 10;
} while (false);
$t714 = __loadI32((($l9 + 136) & 0xFFFFFFFF));
$t715 = F1195::run($l1, $l2, $t714, $l15, $l79, $l8, $l18, $l17, $l87, $l86, $l10, $l19);
$l17 = $t715;
} while (false);
$l17 = $l78 + $l17;
$t716 = __loadF64($l11 + 4176);
$t717 = (((int)(((\abs(($l17 - $t716))) > (0.01)))) === 0);
if ($t717) { break 1; }
$t718 = __loadF64($l11 + 4184);
$l18 = $t718;
do {
$t719 = __loadI328U($l62);
$t720 = ($t719 !== 1);
if ($t720) { break 1; }
$t721 = __loadI64($l1 + 1624);
$t722 = !__ltu64($l13, $t721);
if ($t722) { break 7; }
$t723 = __loadI32($l54);
$t724 = __loadI32($l1 + 1616);
$t725 = __loadI32((((($t724 + $l59) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1043::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t723, $t725, ($l9 + 24) & 0xFFFFFFFF, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, 1, $l17, 1, $l18);
$t726 = __loadI32($l11 + 4192);
$t727 = __loadI64($l11 + 4200);
$t728 = __loadI64($l11 + 4208);
F476::run($t726, $t727, $t728);
__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
break 2;
} while (false);
__storeF64($l11 + 3912, $l18);
__storeI64($l11 + 3904, 1);
$t729 = __loadI32((($l9 + 136) & 0xFFFFFFFF));
F515::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t729, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, 1, $l17, ($l11 + 3904) & 0xFFFFFFFF);
$t730 = __loadI32($l11 + 4192);
$t731 = __loadI64($l11 + 4200);
$t732 = __loadI64($l11 + 4208);
F476::run($t730, $t731, $t732);
__copy($__bloodpdfEngineM, ($l11 + 4160) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF, 104);
} while (false);
$t733 = __loadF64($l11 + 4176);
$t734 = F1196::run((int)((($l53 & 255) === 0)), (int)(($l64 === 0)), $l41, $l76, $t733, $l19, $l10, $l65, $l61);
$l18 = $l72 + $t734;
$t735 = __loadF64($l52);
$l17 = $l4 + ($l75 + $t735);
break 10;
} while (false);
F48::run(269434734, 3852);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3839);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 4219);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t736 = (((int)(($l19 > ($l87 + (0.01))))) === 0);
if ($t736) { break 1; }
F1197::run($l1, $l2, ($l11 + 4160) & 0xFFFFFFFF, $l19);
} while (false);
$t737 = ($l41 !== 7);
if ($t737) { break 1; }
$t738 = __loadI32($l1 + 256);
$t739 = __loadI64($l1 + 264);
$l66 = $t739;
$t740 = F87::run(($l11 + 4160) & 0xFFFFFFFF, $l17, $l48, (($l66 === 0)) ? 1298624 : $t738, $l66);
$t741 = F152::run($l18, $l80 - $t740);
$l17 = $t741;
break 2;
} while (false);
$t742 = __loadF64($l11 + 4184);
$t743 = F1196::run((int)(($l54 === 0)), (int)((($l53 & 255) === 0)), $l41, $l76, $t742, $l18, $l17, $l65, $l61);
$l17 = $t743;
} while (false);
$l17 = $l81 + $l17;
$t744 = __loadF64($l52);
$l18 = $l4 + ($l82 + $t744);
} while (false);
$t745 = __loadF64($l11 + 4160);
$t746 = __loadF64($l11 + 4168);
F113::run($l1, ($l11 + 4160) & 0xFFFFFFFF, $l18 - $t745, $l17 - $t746);
do {
$t747 = $l29 & 255;
if ($t747) { break 1; }
$t748 = ($l38 === 2294967296);
if ($t748) { break 1; }
$t749 = F147::run(($l11 + 4160) & 0xFFFFFFFF, $l49);
$l66 = $t749;
$t750 = __loadI64($l1 + 3088);
$l100 = $t750;
$t751 = !__ltu64($l66, $l100);
if ($t751) { break 3; }
$t752 = __loadI32($l1 + 3080);
$l15 = $t752;
do {
$t753 = __loadI64($l1 + 3096);
$t754 = ($t753 !== 0);
if ($t754) { break 1; }
__storeI64($l11 + 792, 0);
__storeI64($l11 + 784, $l100);
__storeI32($l11 + 780, 0);
__storeI32($l11 + 776, $l15);
F148::run(($l11 + 776) & 0xFFFFFFFF, $l100, $l100, 538869469);
$t755 = __loadI32($l11 + 776);
$l15 = $t755;
$t756 = __loadI64($l11 + 784);
$l100 = $t756;
$t757 = __loadI64($l11 + 792);
__storeI64($l1 + 3096, $t757);
__storeI64($l1 + 3088, $l100);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l15);
} while (false);
__storeI32((((($l15 + (__mul32((($l66 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF), $l38);
} while (false);
$t758 = __loadF64($l11 + 4184);
$t759 = __loadF64((($l9 + 128) & 0xFFFFFFFF));
$t760 = F152::run($t758, $t759);
__storeF64($l11 + 4184, $t760);
F872::run($l1, ($l11 + 4160) & 0xFFFFFFFF, $l8, $l84, $l27);
F114::run(($l11 + 4264) & 0xFFFFFFFF, ($l11 + 4160) & 0xFFFFFFFF);
} while (false);
$l63 = __add64($l63, 1);
$l67 = ($l67 + 160) & 0xFFFFFFFF;
$l7 = ($l7 + 112) & 0xFFFFFFFF;
$l52 = ($l52 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(269434734, 4317);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l69 = ($l28) ? $l63 : $l66;
$l91 = __add64($l69, $l68);
$t761 = !__ltu64($l91, $l100);
if ($t761) { break 1; }
$l15 = ($l52 + (__mul32((($l91 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
$t762 = __loadF64($l15 + 96);
$l17 = $t762;
$t763 = __loadI328U($l15 + 150);
$l7 = $t763;
$t764 = __loadF64($l15 + 104);
$l18 = $t764;
$t765 = __loadI328U($l15 + 151);
$l15 = $t765;
$l67 = ($l69 & 0xFFFFFFFF);
__storeF64((($l24 + (($l67 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l4);
$t766 = !__ltu64($l71, $l89);
if ($t766) { break 4; }
$t767 = __loadI64($l9 + 8);
$t768 = !__ltu64($l69, $t767);
if ($t768) { break 5; }
$l18 = $l18 + (($l15) ? $l16 : (0.0));
$l17 = $l17 + (($l7) ? $l16 : (0.0));
do {
do {
$t769 = __loadI32($l9);
$l15 = ($t769 + (__mul32($l67, 112))) & 0xFFFFFFFF;
$t770 = __loadI328U($l15);
$t771 = $t770;
if ($t771) { break 1; }
$l19 = 0.0;
break 2;
} while (false);
$t772 = __loadF64((($l15 + $l20) & 0xFFFFFFFF));
$l19 = $t772;
} while (false);
$l66 = __add64($l66, 1);
$l63 = __add64($l63, -1);
$l4 = $l10 + ($l30 + ($l18 + (($l4 + $l17) + $l19)));
continue 2;
} while (false);
break;
}
break;
}
F48::run(269434734, 3770);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3743);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 3522);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t773 = ($l97 === 0);
if ($t773) { break 4; }
break 3;
} while (false);
$t774 = $l54;
if ($t774) { break 3; }
} while (false);
F85::run($l44);
} while (false);
F78::run(($l11 + 72) & 0xFFFFFFFF, 0, 0, 0, 112, $l97, 0, 538869469);
$t775 = __loadI32($l11 + 72);
$l15 = $t775;
$t776 = __loadI64($l11 + 88);
$l63 = $t776;
break 2;
} while (false);
$l63 = 0;
$l15 = 0;
} while (false);
__storeI64($l11 + 4736, $l63);
$l63 = 0;
__storeI64($l11 + 4728, 0);
__storeI32($l11 + 4724, 0);
__storeI32($l11 + 4720, $l15);
$l19 = 0.0;
$l72 = 0.0;
$l81 = 0.0;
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
$t777 = ($l66 === $l69);
if ($t777) { break 1; }
$t778 = __loadI64($l11 + 11816);
$t779 = !__ltu64($l69, $t778);
if ($t779) { break 2; }
do {
$t780 = __loadI32($l11 + 11808);
$l67 = $t780;
$l15 = ($l67 + $l7) & 0xFFFFFFFF;
$t781 = __loadI328U((($l15 + 150) & 0xFFFFFFFF));
$t782 = ($t781 !== 1);
if ($t782) { break 1; }
$l63 = __add64($l63, 1);
$t783 = ($l63 === 0);
if ($t783) { break 4; }
} while (false);
do {
$t784 = __loadI328U((($l15 + 151) & 0xFFFFFFFF));
$t785 = ($t784 !== 1);
if ($t785) { break 1; }
$l63 = __add64($l63, 1);
$t786 = ($l63 === 0);
if ($t786) { break 5; }
} while (false);
do {
$l52 = ($l15 + 148) & 0xFFFFFFFF;
$t787 = __loadI328U($l52);
$t788 = ($t787 !== 1);
if ($t788) { break 1; }
__storeI64($l11 + 4712, 0);
__storeI64($l11 + 4704, 0);
__storeI64($l11 + 4696, 0);
$t789 = __loadI64($l1 + 264);
$t790 = !__ltu64($l14, $t789);
if ($t790) { break 6; }
$t791 = __loadI64($l1 + 1624);
$t792 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$l9 = $t792;
$t793 = !__ltu64($l9, $t791);
if ($t793) { break 7; }
$t794 = __loadI32($l1 + 256);
$t795 = __loadI32($l1 + 1616);
$t796 = __loadI32((((($t795 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1142::run(($l11 + 4696) & 0xFFFFFFFF, $l2, $l15, ($t794 + $l70) & 0xFFFFFFFF, $l12, $t796, ($l11 + 11832) & 0xFFFFFFFF);
do {
do {
$t797 = ($l6 === 0);
if ($t797) { break 1; }
$t798 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l4 = $t798;
break 2;
} while (false);
do {
do {
$t799 = ($l24 === 1);
if ($t799) { break 1; }
$l4 = $l8;
$t800 = ($l62 === 0);
if ($t800) { break 2; }
break 3;
} while (false);
$l4 = $l8;
$t801 = $l29;
if ($t801) { break 2; }
} while (false);
$t802 = __loadI64($l1 + 264);
$t803 = !__ltu64($l14, $t802);
if ($t803) { break 9; }
$t804 = __loadI32($l1 + 256);
F1179::run(($l11 + 776) & 0xFFFFFFFF, $l2, $l15, ($t804 + $l70) & 0xFFFFFFFF);
$t805 = __loadF64($l11 + 776);
$t806 = __loadF64($l11 + 784);
$t807 = F157::run($l8, $t806);
$t808 = F152::run($t805, $t807);
$l4 = $t808;
} while (false);
$t809 = __loadI64($l11 + 4712);
__storeI64($l11 + 792, $t809);
$t810 = __loadI64($l11 + 4704);
__storeI64($l11 + 784, $t810);
$t811 = __loadI64($l11 + 4696);
__storeI64($l11 + 776, $t811);
$l17 = 0.0;
$t812 = F152::run(1.0, $l4);
F1116::run(($l11 + 4664) & 0xFFFFFFFF, $l1, $l2, ($l11 + 776) & 0xFFFFFFFF, 0.0, 0.0, $t812, $l12);
__storeI64($l11 + 3976, 0);
__storeI64($l11 + 3984, 0);
__storeF64($l11 + 3992, $l4);
$t813 = __loadI64($l11 + 4664);
$l71 = $t813;
__storeI64($l11 + 4664, 0);
__storeI64($l11 + 4640, $l71);
$t814 = __loadI64($l11 + 4672);
$l71 = $t814;
__storeI64($l11 + 4672, 0);
__storeI64($l11 + 4648, $l71);
$t815 = __loadI64($l11 + 4680);
$l71 = $t815;
__storeI64($l11 + 4680, 0);
__storeI64($l11 + 4656, $l71);
$t816 = __loadF64($l11 + 4688);
__storeF64($l11 + 4000, $t816);
$t817 = __loadI32((($l15 + 140) & 0xFFFFFFFF));
F145::run(($l11 + 4056) & 0xFFFFFFFF, 14, ($l11 + 3976) & 0xFFFFFFFF, $t817, 0, 0, 0, ($l11 + 4640) & 0xFFFFFFFF);
break 17;
} while (false);
$t818 = __loadI32((($l15 + 140) & 0xFFFFFFFF));
$l9 = $t818;
$l71 = $l9;
$t819 = __loadI64($l1 + 264);
$l68 = $t819;
$l41 = ($l15 + 149) & 0xFFFFFFFF;
$t820 = __loadI328U($l41);
$t821 = $t820;
if ($t821) { break 15; }
do {
do {
$t822 = $l6;
if ($t822) { break 1; }
$t823 = __ltu64($l71, $l68);
if ($t823) { break 2; }
F48::run(269434734, 2614);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t824 = !__ltu64($l71, $l68);
if ($t824) { break 9; }
$l17 = 0.0;
$l71 = 0;
$t825 = __loadI32($l1 + 256);
$l9 = ($t825 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t826 = __loadI328U($l9 + 3074);
$t827 = F605::run($l35, $t826);
$t828 = ((((int)((($t827 & 255) < 2))) & $l64) === 0);
if ($t828) { break 14; }
$t829 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$t830 = $t829;
if ($t830) { break 14; }
$t831 = __loadI328U((($l9 + 1608) & 0xFFFFFFFF));
$t832 = ($t831 === 0);
if ($t832) { break 14; }
$l4 = 0.0;
$t833 = __loadI328U((($l9 + 1656) & 0xFFFFFFFF));
$t834 = ($t833 === 0);
if ($t834) { break 15; }
F510::run(($l11 + 776) & 0xFFFFFFFF, $l9, $l8);
F142::run(($l11 + 584) & 0xFFFFFFFF, $l9, $l8);
$t835 = __loadF64($l11 + 600);
$l4 = $t835;
$t836 = __loadF64($l11 + 584);
$l16 = $t836;
F143::run(($l11 + 584) & 0xFFFFFFFF, $l9);
$t837 = __loadF64($l11 + 584);
$l76 = $t837;
$t838 = __loadF64($l11 + 600);
$l84 = $t838;
$l10 = (($l16 + $l4) + $l76) + $l84;
$t839 = __loadF64($l11 + 776);
$t840 = __loadF64($l11 + 792);
$t841 = F152::run(0.0, (($l94 - $t839) - $t840) - $l10);
$t842 = F1042::run($l9, $t841, $l94, $l16, $l4, $l76, $l84);
$l4 = $l10 + $t842;
$l71 = 1;
break 15;
} while (false);
$l16 = 0.0;
$l44 = 0;
$t843 = __loadI32($l1 + 256);
$l9 = ($t843 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t844 = __loadI328U((($l9 + 1464) & 0xFFFFFFFF));
$t845 = $t844;
if ($t845) { break 12; }
$t846 = __loadI328U($l9 + 3074);
$t847 = F605::run($l35, $t846);
$l38 = $t847;
F510::run(($l11 + 776) & 0xFFFFFFFF, $l9, $l8);
$t848 = __loadF64($l11 + 800);
$l4 = $t848;
$t849 = __loadF64($l11 + 784);
$l17 = $t849;
F142::run(($l11 + 4592) & 0xFFFFFFFF, $l9, $l8);
F143::run(($l11 + 4560) & 0xFFFFFFFF, $l9);
$t850 = __loadF64($l11 + 4616);
$l76 = $t850;
$t851 = __loadF64($l11 + 4600);
$l84 = $t851;
$t852 = __loadF64($l11 + 4584);
$l85 = $t852;
$t853 = __loadF64($l11 + 4568);
$l86 = $t853;
$l10 = (($l76 + $l84) + $l85) + $l86;
do {
$l38 = $l38 & 255;
$t854 = ($l38 === 1);
if ($t854) { break 1; }
$t855 = (($l29 & ((int)(($l38 === 0)))) === 0);
if ($t855) { break 11; }
break 10;
} while (false);
$t856 = $l29;
if ($t856) { break 9; }
break 10;
} while (false);
do {
$t857 = ($l6 === 0);
if ($t857) { break 1; }
do {
$t858 = ($l81 > (0.0));
if ($t858) { break 1; }
$t859 = (((int)(($l72 > (0.0)))) === 0);
if ($t859) { break 2; }
} while (false);
$t860 = F152::run($l19, $l72 + $l81);
$l19 = $t860;
} while (false);
$t861 = F74::run(($l11 + 4840) & 0xFFFFFFFF, 24, 538869469);
$l15 = $t861;
$t862 = __loadI64($l11 + 4736);
__storeI64($l15 + 16, $t862);
$t863 = __loadI64($l11 + 4728);
__storeI64($l15 + 8, $t863);
$t864 = __loadI64($l11 + 4720);
__storeI64($l15, $t864);
F895::run(($l11 + 4816) & 0xFFFFFFFF, $l19);
F895::run(($l11 + 4792) & 0xFFFFFFFF, $l81);
F895::run(($l11 + 4768) & 0xFFFFFFFF, $l18);
F755::run(($l11 + 4744) & 0xFFFFFFFF, $l63);
continue 17;
} while (false);
F48::run(269434734, 2255);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 2266);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 2275);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2291);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2299);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 2520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t865 = __loadI328U((($l9 + 1680) & 0xFFFFFFFF));
$t866 = ($t865 === 0);
if ($t866) { break 1; }
$t867 = __loadI328U((($l9 + 1632) & 0xFFFFFFFF));
$t868 = ($t867 === 0);
if ($t868) { break 1; }
$t869 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t870 = F152::run(0.0, (($l8 - $l4) - $l17) - $l10);
$t871 = F1195::run($l1, $l2, $t869, $l9, $t870, $l8, $l84, $l76, $l86, $l85, $l17, $l4);
$l16 = $l10 + $t871;
break 2;
} while (false);
$l53 = ($l15 + 136) & 0xFFFFFFFF;
$t872 = __loadI32($l53);
$l38 = $t872;
$t873 = F486::run($l20, $l38, 1219704);
$t874 = $t873 & 1;
if ($t874) { break 2; }
do {
do {
do {
$t875 = __loadI64($l1 + 1624);
$t876 = !__ltu64($l38, $t875);
if ($t876) { break 1; }
do {
$t877 = __loadI32($l1 + 1616);
$l54 = ($t877 + (__mul32($l38, 28))) & 0xFFFFFFFF;
$t878 = __loadI328U($l54 + 26);
$t879 = ($t878 !== 1);
if ($t879) { break 1; }
$t880 = __loadI328U($l54 + 27);
$l54 = $t880;
F816::run(($l11 + 48) & 0xFFFFFFFF, $l20, $l38);
$t881 = __loadI64($l11 + 64);
$l71 = $t881;
__storeI64($l11 + 600, $l71);
$t882 = __loadI64($l11 + 56);
__storeI64($l11 + 592, $t882);
$t883 = __loadI64($l11 + 48);
__storeI64($l11 + 584, $t883);
$t884 = F1155::run(($l11 + 584) & 0xFFFFFFFF, $l54);
$l54 = $t884;
do {
$t885 = ($l71 < 1);
if ($t885) { break 1; }
F64::run(($l11 + 584) & 0xFFFFFFFF);
} while (false);
$t886 = (($l54 & 1) === 0);
if ($t886) { break 1; }
F1198::run(($l11 + 776) & 0xFFFFFFFF, $l20, $l38, 0);
do {
$t887 = __loadI328U($l11 + 2282);
$t888 = ($t887 !== 1);
if ($t888) { break 1; }
$t889 = __loadI328U($l11 + 2280);
$t890 = $t889 & 1;
if ($t890) { break 1; }
$t891 = __loadI328U($l11 + 2281);
$l38 = $t891;
F1199::run(($l11 + 776) & 0xFFFFFFFF);
$t892 = $l38;
if ($t892) { break 2; }
$t893 = __loadI328U((($l9 + 1488) & 0xFFFFFFFF));
$t894 = $t893;
if ($t894) { break 2; }
$t895 = __loadF64($l9 + 2928);
$t896 = (((int)(($t895 <= (0.001)))) === 0);
if ($t896) { break 2; }
break 7;
} while (false);
F1199::run(($l11 + 776) & 0xFFFFFFFF);
} while (false);
$t897 = __loadF64($l9 + 2928);
$t898 = (((int)(($t897 > (0.001)))) === 0);
if ($t898) { break 2; }
$t899 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
$l16 = $t899;
do {
$t900 = __loadI328U($l9 + 3037);
$t901 = $t900;
if ($t901) { break 1; }
$t902 = __loadF64($l11 + 4592);
$t903 = __loadF64($l11 + 4608);
$t904 = __loadF64($l11 + 4560);
$t905 = __loadF64($l11 + 4576);
$t906 = F152::run(0.0, ((($l16 - $t902) - $t903) - $t904) - $t905);
$l16 = $t906;
} while (false);
$t907 = __loadI32($l53);
$t908 = F957::run($l9, $l16, ($l11 + 4592) & 0xFFFFFFFF, ($l11 + 4560) & 0xFFFFFFFF);
$t909 = F1195::run($l1, $l2, $t907, $l9, $t908, $l8, $l84, $l76, $l86, $l85, $l17, $l4);
$l4 = $t909;
break 3;
} while (false);
F48::run(1303717084, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t910 = __loadI32($l53);
F889::run(($l11 + 776) & 0xFFFFFFFF, $l1, $l2, $t910, 0);
$t911 = __loadI32($l53);
$t912 = __loadF64($l11 + 784);
$t913 = F152::run(0.0, $l4);
$t914 = F152::run(0.0, $l17);
$l16 = $t913 + $t914;
$t915 = F152::run(0.0, $t912 - $l16);
$t916 = F152::run(0.0, $l8 - $l16);
$t917 = F157::run($t915, $t916);
$t918 = F152::run(0.0, $t917 - $l10);
$t919 = F1195::run($l1, $l2, $t911, $l9, $t918, $l8, $l84, $l76, $l86, $l85, $l17, $l4);
$l4 = $t919;
} while (false);
$l16 = $l10 + $l4;
} while (false);
$l44 = 1;
} while (false);
$l38 = ($l67 + (__mul32((($l69 & 0xFFFFFFFF)), 160))) & 0xFFFFFFFF;
F511::run(($l11 + 32) & 0xFFFFFFFF, ($l9 + 2024) & 0xFFFFFFFF, $l25);
do {
do {
do {
do {
$t920 = __loadI64($l11 + 32);
$t921 = ($t920 !== 0);
if ($t921) { break 1; }
$l53 = ($l15 + 72) & 0xFFFFFFFF;
$t922 = __loadF64($l53);
$t923 = __loadF64((($l15 + 56) & 0xFFFFFFFF));
$t924 = ((\abs(($t922 - $t923))) > (0.001));
if ($t924) { break 1; }
do {
$t925 = __loadF64((($l15 + 112) & 0xFFFFFFFF));
$t926 = ($t925 > (0.0));
if ($t926) { break 1; }
$t927 = __loadF64((($l15 + 120) & 0xFFFFFFFF));
$t928 = ($t927 > (0.0));
if ($t928) { break 1; }
do {
$t929 = __loadI328U($l9 + 1584);
$t930 = ($t929 === 4);
if ($t930) { break 1; }
$t931 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t932 = F1200::run($l1, $t931, 0);
$t933 = $t932 & 1;
if ($t933) { break 2; }
} while (false);
$t934 = __loadI32($l1 + 3636);
$l67 = $t934;
$t935 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$l54 = $t935;
__storeI32($l1 + 3636, $l54);
$l38 = ($l38 + 136) & 0xFFFFFFFF;
break 4;
} while (false);
$t936 = __loadI32($l1 + 3636);
$l67 = $t936;
$l38 = ($l15 + 136) & 0xFFFFFFFF;
$t937 = __loadI32($l38);
$l54 = $t937;
__storeI32($l1 + 3636, $l54);
$t938 = ($l22 === 0);
if ($t938) { break 3; }
break 2;
} while (false);
$t939 = __loadI32($l1 + 3636);
$l67 = $t939;
$t940 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
__storeI32($l1 + 3636, $t940);
$l38 = ($l38 + 136) & 0xFFFFFFFF;
} while (false);
F142::run(($l11 + 4528) & 0xFFFFFFFF, $l9, $l8);
F143::run(($l11 + 4496) & 0xFFFFFFFF, $l9);
$l41 = ($l15 + 72) & 0xFFFFFFFF;
$t941 = __loadF64($l41);
$l4 = $t941;
do {
$t942 = __loadI328U($l9 + 3037);
$t943 = $t942;
if ($t943) { break 1; }
$t944 = __loadF64($l11 + 4528);
$t945 = __loadF64($l11 + 4544);
$t946 = __loadF64($l11 + 4496);
$t947 = __loadF64($l11 + 4512);
$l4 = ((($l4 - $t944) - $t945) - $t946) - $t947;
} while (false);
$t948 = F1201::run($l1, $l15, $l25);
$l52 = $t948;
$t949 = __loadI32($l38);
$l9 = $t949;
do {
$t950 = (($l52 & 1) === 0);
if ($t950) { break 1; }
__storeI64($l11 + 3960, 1);
$t951 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
__storeI64($l11 + 3968, $t951);
F515::run(($l11 + 4392) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, $l44, $l16, ($l11 + 3960) & 0xFFFFFFFF);
$t952 = __loadF64($l11 + 4416);
$l4 = $t952;
$t953 = __loadF64($l41);
__storeF64($l11 + 4416, $t953);
$t954 = __loadI328U($l11 + 4494);
$l9 = $t954;
__copy($__bloodpdfEngineM, ($l11 + 4056) & 0xFFFFFFFF, ($l11 + 4392) & 0xFFFFFFFF, 104);
$l17 = ($l9) ? $l4 : (0.0);
break 3;
} while (false);
$l17 = 0.0;
__storeI328($l11 + 3952, 1);
__storeI64($l11 + 3944, 0);
$t955 = F152::run(0.0, $l4);
__storeF64($l11 + 3936, $t955);
F863::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, $l44, $l16, ($l11 + 3936) & 0xFFFFFFFF);
break 2;
} while (false);
F320::run(($l11 + 4288) & 0xFFFFFFFF, $l1, $l2, $l54, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, $l44, $l16);
$l17 = 0.0;
do {
$t956 = (((int)(($l25 < (0.0)))) === 0);
if ($t956) { break 1; }
$t957 = __loadI328U((($l15 + 153) & 0xFFFFFFFF));
$t958 = $t957;
if ($t958) { break 1; }
$t959 = __loadI328U($l41);
$t960 = $t959;
if ($t960) { break 1; }
$t961 = __loadI328U($l52);
$t962 = $t961;
if ($t962) { break 1; }
$t963 = __loadF64($l11 + 4312);
$l4 = $t963;
$t964 = __loadF64($l53);
$t965 = (((int)(($l4 > ($t964 + (0.01))))) === 0);
if ($t965) { break 1; }
$t966 = __loadI32($l38);
$t967 = F1200::run($l1, $t966, 0);
$t968 = (($t967 & 1) === 0);
if ($t968) { break 1; }
$t969 = __loadF64($l53);
__storeF64($l11 + 4312, $t969);
$l17 = $l4;
} while (false);
__copy($__bloodpdfEngineM, ($l11 + 4056) & 0xFFFFFFFF, ($l11 + 4288) & 0xFFFFFFFF, 104);
} while (false);
__storeI32($l1 + 3636, $l67);
break 4;
} while (false);
$l4 = 0.0;
} while (false);
__storeF64($l11 + 4632, $l4);
__storeI64($l11 + 4624, $l71);
$t970 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t971 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
F515::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $t970, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, 1, $t971, ($l11 + 4624) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t972 = !__ltu64($l71, $l68);
if ($t972) { break 1; }
$t973 = __loadI32($l1 + 256);
$l67 = ($t973 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t974 = __loadI328U($l67 + 3074);
$t975 = F605::run($l35, $t974);
$l52 = $t975 & 255;
do {
do {
do {
$t976 = ($l6 === 0);
if ($t976) { break 1; }
$l17 = 0.0;
$l44 = 0;
$t977 = ((int)(($l52 < 2))) & $l64;
if ($t977) { break 2; }
break 7;
} while (false);
$l17 = 0.0;
$l44 = 0;
$t978 = __loadI328U((($l67 + 1464) & 0xFFFFFFFF));
$t979 = ($t978 === 0);
if ($t979) { break 2; }
break 4;
} while (false);
$t980 = __loadI328U((($l67 + 1488) & 0xFFFFFFFF));
$t981 = $t980;
if ($t981) { break 5; }
$t982 = __loadI328U((($l67 + 1608) & 0xFFFFFFFF));
$t983 = ($t982 === 0);
if ($t983) { break 5; }
$l4 = 0.0;
$t984 = __loadI328U((($l67 + 1656) & 0xFFFFFFFF));
$t985 = ($t984 === 0);
if ($t985) { break 6; }
F510::run(($l11 + 776) & 0xFFFFFFFF, $l67, $l8);
F142::run(($l11 + 584) & 0xFFFFFFFF, $l67, $l8);
$t986 = __loadF64($l11 + 600);
$l4 = $t986;
$t987 = __loadF64($l11 + 584);
$l16 = $t987;
F143::run(($l11 + 584) & 0xFFFFFFFF, $l67);
$t988 = __loadF64($l11 + 584);
$l76 = $t988;
$t989 = __loadF64($l11 + 600);
$l84 = $t989;
$l10 = (($l16 + $l4) + $l76) + $l84;
$t990 = __loadF64($l11 + 776);
$t991 = __loadF64($l11 + 792);
$t992 = F152::run(0.0, (($l94 - $t990) - $t991) - $l10);
$t993 = F1042::run($l67, $t992, $l94, $l16, $l4, $l76, $l84);
$l4 = $l10 + $t993;
$l44 = 1;
break 6;
} while (false);
do {
do {
$t994 = ($l52 === 1);
if ($t994) { break 1; }
$t995 = (($l29 & ((int)(($l52 === 0)))) === 0);
if ($t995) { break 4; }
break 2;
} while (false);
$t996 = ($l29 === 0);
if ($t996) { break 3; }
} while (false);
$t997 = __loadI328U((($l67 + 1680) & 0xFFFFFFFF));
$t998 = ($t997 === 0);
if ($t998) { break 2; }
$l4 = 0.0;
$t999 = __loadI328U((($l67 + 1632) & 0xFFFFFFFF));
$t1000 = ($t999 === 0);
if ($t1000) { break 3; }
F510::run(($l11 + 776) & 0xFFFFFFFF, $l67, $l8);
$l44 = 1;
$t1001 = __loadF64($l11 + 800);
$t1002 = __loadF64($l11 + 784);
$t1003 = F152::run(0.0, ($l8 - $t1001) - $t1002);
$l4 = $t1003;
break 3;
} while (false);
F48::run(269434734, 2367);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0.0;
} while (false);
$t1004 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t1005 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
F1202::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $t1004, ($l15 + 24) & 0xFFFFFFFF, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, $l44, $l4, 1, $t1005);
break 3;
} while (false);
$l4 = 0.0;
} while (false);
$t1006 = __loadI32((($l15 + 136) & 0xFFFFFFFF));
$t1007 = __loadF64((($l15 + 72) & 0xFFFFFFFF));
F1202::run(($l11 + 4056) & 0xFFFFFFFF, $l1, $l2, $l9, $t1006, ($l15 + 24) & 0xFFFFFFFF, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF, 1, $t1007, $l44, $l4);
} while (false);
$t1008 = __loadF64($l11 + 4080);
$l16 = $t1008;
$t1009 = __loadF64($l11 + 4072);
$l4 = $t1009;
$t1010 = __loadI32($l11 + 4144);
F111::run(($l11 + 776) & 0xFFFFFFFF, $t1010, $l51);
$t1011 = __loadF64($l11 + 776);
$l10 = $t1011;
$t1012 = __loadF64($l11 + 792);
$l76 = $t1012;
$t1013 = __loadF64($l11 + 800);
$t1014 = __loadF64($l11 + 784);
$l84 = ($l6) ? (($l16 + $l10) + $l76) : (($l4 + $t1013) + $t1014);
$t1015 = F152::run($l19, $l84);
$l19 = $t1015;
do {
do {
do {
$t1016 = $l6;
if ($t1016) { break 1; }
$l4 = $l16;
break 2;
} while (false);
$t1017 = __loadI64($l1 + 264);
$l71 = $t1017;
$t1018 = __loadI32((($l15 + 140) & 0xFFFFFFFF));
$l9 = $t1018;
$t1019 = !__ltu64($l9, $l71);
if ($t1019) { break 2; }
$t1020 = __loadI32($l1 + 256);
$l67 = $t1020;
$l9 = ($l67 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t1021 = __loadI328U($l9 + 3074);
$t1022 = F605::run($l35, $t1021);
$t1023 = (($t1022 & 255) !== 7);
if ($t1023) { break 1; }
$t1024 = __loadI328U((($l9 + 1608) & 0xFFFFFFFF));
$t1025 = ($t1024 === 0);
if ($t1025) { break 1; }
$t1026 = __loadI328U((($l9 + 1656) & 0xFFFFFFFF));
$t1027 = ($t1026 === 0);
if ($t1027) { break 1; }
$t1028 = F87::run(($l11 + 4056) & 0xFFFFFFFF, $l76, $l48, $l67, $l71);
$l16 = $t1028 + $l10;
$t1029 = F152::run($l81, $l16);
$l81 = $t1029;
$t1030 = F152::run($l72, $l84 - $l16);
$l72 = $t1030;
} while (false);
$t1031 = __loadF64((($l15 + 96) & 0xFFFFFFFF));
$l4 = $t1031 + ($l18 + $l4);
$t1032 = __loadF64((($l15 + 104) & 0xFFFFFFFF));
$l16 = $t1032;
do {
$t1033 = (((int)(($l17 > (0.0)))) === 0);
if ($t1033) { break 1; }
$t1034 = __loadI32($l11 + 11808);
__storeF64((((($t1034 + $l7) & 0xFFFFFFFF) + 128) & 0xFFFFFFFF), $l17);
} while (false);
$l18 = $l16 + $l4;
$t1035 = F283::run(($l11 + 4720) & 0xFFFFFFFF, 112, 538869469);
$l15 = $t1035;
__copy($__bloodpdfEngineM, ($l15 + 8) & 0xFFFFFFFF, ($l11 + 4056) & 0xFFFFFFFF, 104);
__storeI328($l15, 1);
$t1036 = __loadI64($l11 + 4728);
__storeI64($l11 + 4728, __add64($t1036, 1));
$l69 = __add64($l69, 1);
$l7 = ($l7 + 160) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
F48::run(269434734, 3042);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l69 = __add64($l69, -1);
$l52 = ($l52 + 160) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(269434734, 453);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 440);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(269434734, 400);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(269434734, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F807::run(($l11 + 5288) & 0xFFFFFFFF);
$l70 = 0;
$l92 = 0;
$l18 = $l19;
break 3;
} while (false);
F807::run(($l11 + 5288) & 0xFFFFFFFF);
} while (false);
$l70 = 0;
$t1037 = F1184::run($l1, $l2, $l9, $l8, $l25, ($l11 + 11832) & 0xFFFFFFFF);
$l18 = $t1037;
} while (false);
do {
do {
do {
do {
$t1038 = __loadI64($l1 + 264);
$t1039 = !__ltu64($l66, $t1038);
if ($t1039) { break 1; }
$t1040 = __loadI32($l1 + 256);
$l67 = ($t1040 + $l67) & 0xFFFFFFFF;
do {
do {
$t1041 = ($l69 === 1);
if ($t1041) { break 1; }
F1187::run(($l11 + 328) & 0xFFFFFFFF, $l67, $l18 - $l19, $l25, $l19);
$l84 = $l18;
$t1042 = __loadI64($l11 + 328);
$t1043 = ($t1042 !== 1);
if ($t1043) { break 2; }
$t1044 = __loadI64($l11 + 336);
$l91 = $t1044;
} while (false);
$t1045 = __loadI328U((($l67 + 3037) & 0xFFFFFFFF));
$t1046 = F1117::run($t1045, \unpack('e', \pack('q', $l91))[1], $l4, $l78, $l79, $l80);
$l84 = $l19 + $t1046;
} while (false);
$l16 = $l18;
do {
$t1047 = (($l90 & 255) === 9);
if ($t1047) { break 1; }
$l16 = $l84;
$t1048 = ($l89 !== 1);
if ($t1048) { break 1; }
$t1049 = __loadI328U((($l67 + 3037) & 0xFFFFFFFF));
$t1050 = F1117::run($t1049, $l87, $l4, $l78, $l79, $l80);
$l16 = $l19 + $t1050;
} while (false);
$l4 = $l19;
do {
$t1051 = ($l92 === 0);
if ($t1051) { break 1; }
$t1052 = F157::run($l18, $l84);
$l4 = $t1052;
} while (false);
do {
do {
do {
do {
$t1053 = ($l71 !== 1);
if ($t1053) { break 1; }
$t1054 = $l88 & 255;
if ($t1054) { break 2; }
$l4 = $l19 + $l85;
$t1055 = ($l68 !== 1);
if ($t1055) { break 6; }
break 7;
} while (false);
$t1056 = ($l68 === 1);
if ($t1056) { break 2; }
break 5;
} while (false);
$t1057 = F152::run($l85, $l19);
$l4 = $t1057;
$t1058 = ($l68 !== 1);
if ($t1058) { break 4; }
break 2;
} while (false);
$t1059 = (($l88 & 255) === 0);
if ($t1059) { break 4; }
} while (false);
$t1060 = F152::run($l86, $l19);
$l84 = $t1060;
break 4;
} while (false);
F48::run(269434734, 1158);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l84 = 1000000000.0;
break 2;
} while (false);
$l84 = $l19 + $l86;
} while (false);
do {
$t1061 = __loadI328U((($l67 + 1560) & 0xFFFFFFFF));
$t1062 = $t1061;
if ($t1062) { break 1; }
$t1063 = F157::run($l4, $l84);
$l4 = $t1063;
} while (false);
$l18 = $l19;
break 3;
} while (false);
F1203::run(($l11 + 5080) & 0xFFFFFFFF, $l1, $l2, $l9, 0, 1);
$t1064 = __loadF64($l11 + 5088);
$l16 = $t1064;
$t1065 = __loadF64($l11 + 5080);
$l93 = $t1065;
} while (false);
F510::run(($l11 + 776) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, 0.0);
$t1066 = __loadF64($l11 + 800);
$t1067 = F152::run(0.0, $t1066);
$t1068 = __loadF64($l11 + 784);
$t1069 = F152::run(0.0, $t1068);
$l94 = $t1067 + $t1069;
$t1070 = F152::run($l18, $l93 - $l94);
$l101 = $t1070;
$t1071 = F152::run($l101, $l16 - $l94);
$l93 = $t1071;
do {
$t1072 = __loadI32($l11 + 7240);
$t1073 = __loadI64($l11 + 7248);
$t1074 = __loadI3216U($l11 + 8300);
$t1075 = __loadI328U($l11 + 8337);
$t1076 = F1102::run($l2, $t1072, $t1073, $t1074, $t1075, 100.0);
$l67 = $t1076;
$t1077 = ($l67 < 14);
if ($t1077) { break 1; }
$t1078 = __loadI64($l2 + 32);
$t1079 = !__ltu64(((($l67 + 4294967282) & 0xFFFFFFFF)), $t1078);
if ($t1079) { break 1; }
$l93 = (($l93 <= (0.0))) ? $l93 : ((\ceil((($l93 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
} while (false);
$l92 = 0;
$l94 = 0.0;
do {
do {
$t1080 = __loadF64($l11 + 8216);
$l67 = (int)(($t1080 > (0.001)));
$t1081 = ($l67 === 0);
if ($t1081) { break 1; }
F511::run(($l11 + 312) & 0xFFFFFFFF, $l61, $l25);
do {
do {
$t1082 = __loadI64($l11 + 312);
$t1083 = ($t1082 !== 1);
if ($t1083) { break 1; }
$t1084 = __loadI328U($l11 + 8325);
$l90 = $t1084;
$t1085 = __loadI64($l11 + 320);
$t1086 = F1117::run($l90, \unpack('e', \pack('q', $t1085))[1], $l4, $l78, $l79, $l80);
$t1087 = F1042::run(($l11 + 5288) & 0xFFFFFFFF, $t1086, $l25, $l4, $l78, $l79, $l80);
$l4 = $t1087;
break 2;
} while (false);
$t1088 = ($l50 === 0);
if ($t1088) { break 2; }
$t1089 = __loadI328U($l11 + 8362);
$t1090 = F605::run($l35, $t1089);
$t1091 = (($t1090 & 255) > 1);
if ($t1091) { break 2; }
$t1092 = __loadI328U($l11 + 6896);
$t1093 = ($t1092 === 0);
if ($t1093) { break 2; }
$l16 = $l93;
$t1094 = __loadI328U($l11 + 6944);
$t1095 = (($t1094 & 255) === 0);
if ($t1095) { break 3; }
$t1096 = F152::run(0.0, (($l26 - $l75) - $l72) - $l19);
$t1097 = F1042::run(($l11 + 5288) & 0xFFFFFFFF, $t1096, $l26, $l4, $l78, $l79, $l80);
$l4 = $t1097;
$t1098 = __loadI328U($l11 + 8325);
$l90 = $t1098;
} while (false);
$l92 = 1;
$t1099 = F957::run(($l11 + 5288) & 0xFFFFFFFF, ($l90 & 255) ? ($l19 + $l4) : $l4, ($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5224) & 0xFFFFFFFF);
$l94 = $l18 + $t1099;
$l16 = $l94;
break 2;
} while (false);
$l16 = $l93;
} while (false);
do {
$t1100 = __loadI328U($l11 + 7328);
$t1101 = ($t1100 === 9);
if ($t1101) { break 1; }
F1204::run(($l11 + 296) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l62, $l8, $l85, $l84, $l87, $l86, $l10, $l76);
do {
$t1102 = __loadI64($l11 + 296);
$t1103 = ($t1102 !== 1);
if ($t1103) { break 1; }
$t1104 = __loadI64($l11 + 304);
$t1105 = F622::run($l18 + (\unpack('e', \pack('q', $t1104))[1]));
$l16 = $t1105;
break 2;
} while (false);
F1204::run(($l11 + 280) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l58, $l8, $l85, $l84, $l87, $l86, $l10, $l76);
do {
$t1106 = __loadI64($l11 + 280);
$t1107 = ($t1106 !== 1);
if ($t1107) { break 1; }
$t1108 = __loadI64($l11 + 288);
$t1109 = F622::run($l18 + (\unpack('e', \pack('q', $t1108))[1]));
$l16 = $t1109;
break 2;
} while (false);
$l16 = $l94;
$t1110 = $l92;
if ($t1110) { break 1; }
$t1111 = F1205::run($l2, ($l11 + 5288) & 0xFFFFFFFF);
$l90 = $t1111;
$t1112 = F152::run(0.0, $l93 - $l18);
$l4 = $t1112;
do {
$t1113 = ($l90 < 14);
if ($t1113) { break 1; }
$t1114 = __loadI64($l2 + 32);
$t1115 = !__ltu64(((($l90 + 4294967282) & 0xFFFFFFFF)), $t1114);
if ($t1115) { break 1; }
$l16 = $l93;
$t1116 = (((int)(($l4 > (0.0)))) === 0);
if ($t1116) { break 2; }
$l16 = $l18 + ((\ceil((($l4 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
break 2;
} while (false);
$l16 = $l93;
} while (false);
F1204::run(($l11 + 264) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l56, $l8, $l85, $l84, $l87, $l86, $l10, $l76);
$t1117 = __loadF64($l11 + 272);
$l4 = $t1117;
$t1118 = __loadI64($l11 + 264);
$l66 = $t1118;
F1204::run(($l11 + 248) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l55, $l8, $l85, $l84, $l87, $l86, $l10, $l76);
$l90 = (int)(($l66 === 1));
$l19 = $l18 + $l4;
do {
do {
$t1119 = __loadI64($l11 + 248);
$t1120 = ($t1119 !== 1);
if ($t1120) { break 1; }
$t1121 = __loadF64($l11 + 256);
$l4 = $t1121;
do {
$t1122 = ($l69 < 1);
if ($t1122) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
$l4 = $l18 + $l4;
break 2;
} while (false);
do {
$t1123 = F868::run(($l11 + 5288) & 0xFFFFFFFF);
$t1124 = (($t1123 & 1) === 0);
if ($t1124) { break 1; }
$l4 = $l18;
$t1125 = ($l69 < 1);
if ($t1125) { break 2; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
$l4 = $l18;
break 2;
} while (false);
$t1126 = F1155::run(($l11 + 8416) & 0xFFFFFFFF, $l70);
$l70 = $t1126;
do {
$t1127 = ($l69 < 1);
if ($t1127) { break 1; }
F64::run(($l11 + 8416) & 0xFFFFFFFF);
} while (false);
$l4 = $l18;
$t1128 = __loadI328U($l11 + 8326);
$t1129 = $l70 & ((int)(($t1128 !== 0)));
if ($t1129) { break 1; }
F1204::run(($l11 + 232) & 0xFFFFFFFF, $l1, $l2, $l9, ($l11 + 5288) & 0xFFFFFFFF, $l58, $l8, $l85, $l84, $l87, $l86, $l10, $l76);
do {
$t1130 = __loadI64($l11 + 232);
$t1131 = ($t1130 !== 1);
if ($t1131) { break 1; }
$t1132 = __loadI64($l11 + 240);
$t1133 = F157::run($l101, $l18 + (\unpack('e', \pack('q', $t1132))[1]));
$l4 = $t1133;
break 2;
} while (false);
do {
$t1134 = $l92;
if ($t1134) { break 1; }
$l4 = $l101;
break 2;
} while (false);
$t1135 = F157::run($l101, $l94);
$l4 = $t1135;
} while (false);
$l84 = ($l90) ? $l19 : (1000000000.0);
do {
$t1136 = ($l67 === 0);
if ($t1136) { break 1; }
$t1137 = __loadI328U($l11 + 6752);
$t1138 = $t1137 & 255;
if ($t1138) { break 1; }
$t1139 = __loadI328U($l11 + 6776);
$t1140 = $t1139 & 255;
if ($t1140) { break 1; }
F956::run(($l11 + 5048) & 0xFFFFFFFF, ($l11 + 5288) & 0xFFFFFFFF, $l8, $l25, ($l11 + 5256) & 0xFFFFFFFF, ($l11 + 5224) & 0xFFFFFFFF);
$t1141 = __loadF64($l11 + 5056);
$l19 = $t1141;
$t1142 = __loadI328U($l11 + 5048);
$l67 = $t1142;
do {
$t1143 = __loadI328U($l11 + 5064);
$t1144 = ($t1143 !== 1);
if ($t1144) { break 1; }
$t1145 = __loadF64($l11 + 5072);
$t1146 = F157::run($l84, $l18 + $t1145);
$l84 = $t1146;
} while (false);
$t1147 = (($l67 & 255) !== 1);
if ($t1147) { break 1; }
$t1148 = F152::run($l4, $l18 + $l19);
$l4 = $t1148;
} while (false);
$t1149 = __loadI328U($l11 + 6800);
$l67 = $t1149;
F807::run(($l11 + 5288) & 0xFFFFFFFF);
$l70 = 0;
$t1150 = $l67;
if ($t1150) { break 1; }
$t1151 = F157::run($l4, $l84);
$l4 = $t1151;
} while (false);
$t1152 = F152::run(0.0, $l16 - $l18);
$l18 = $t1152;
$t1153 = F152::run($l4, $l84);
$t1154 = F375::run($l16, $l4, $t1153);
$l19 = $t1154;
$t1155 = __loadI64($l11 + 11752);
$l66 = $t1155;
__storeI64($l54, 0);
__storeI64($l54 + 8, 0);
__storeI32($l54 + 16, 0);
__storeI64($l52, 0);
__storeI64($l52 + 8, 0);
__storeI32($l52 + 16, 0);
__storeI32($l11 + 912, $l9);
__storeI3216($l11 + 924, 0);
__storeI32($l11 + 776, 1097345);
__storeI32($l11 + 800, 1097345);
__storeI32($l11 + 920, $l83);
__storeI32($l11 + 916, $l7);
__storeI328($l11 + 927, (int)(($l74 === 0)));
__storeI328($l11 + 926, (int)(($l77 === 0)));
__storeF64($l11 + 880, ($l74) ? (($l73) ? $l10 : $l72) : (0.0));
__storeF64($l11 + 872, ($l77) ? (($l73) ? $l76 : $l75) : (0.0));
__storeF64($l11 + 864, $l84);
__storeF64($l11 + 856, $l4);
__storeF64($l11 + 848, $l19);
__storeF64($l11 + 840, $l18);
__storeF64($l11 + 832, $l16);
__storeI64($l11 + 824, $l66);
__storeI328($l11 + 929, $l70);
__storeI328($l11 + 928, 0);
__storeF64($l11 + 896, $l81);
__storeF64($l11 + 888, $l82);
__storeI64($l11 + 904, 0);
F1182::run(($l11 + 11808) & 0xFFFFFFFF, ($l11 + 776) & 0xFFFFFFFF);
do {
$l66 = __add64($l66, 1);
$t1156 = ($l66 === 0);
if ($t1156) { break 1; }
__storeI64($l11 + 11752, $l66);
break 2;
} while (false);
F45::run(269434734, 1303);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l63 = __add64($l63, -1);
$l15 = ($l15 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(269434734, 234);
throw new \RuntimeException('wasm trap: unreachable');
}
}
