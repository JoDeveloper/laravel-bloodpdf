<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F368 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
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
$l114 = 0;
$l115 = 0;
$l116 = 0;
$l117 = 0;
$l118 = 0;
$l119 = 0;
$l120 = 0;
$l121 = 0;
$l122 = 0;
$l123 = 0;
$l19 = ($__bloodpdfEngineG0 - 21056) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
__fill($__bloodpdfEngineM, ($l19 + 5488) & 0xFFFFFFFF, 0, 1480);
__fill($__bloodpdfEngineM, ($l19 + 4544) & 0xFFFFFFFF, 0, 896);
__fill($__bloodpdfEngineM, ($l19 + 2440) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l19 + 2224) & 0xFFFFFFFF, 0, 64);
$t0 = __loadI32($l7);
$t1 = __loadI64($l7 + 8);
$l20 = $t1;
$l21 = (($l20 === 0)) ? 437376 : $t0;
$l22 = ($l0 + 152) & 0xFFFFFFFF;
$t2 = __loadI32($l17);
$l23 = $t2;
$t3 = __loadI64($l17 + 8);
$l24 = $t3;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = ($l24 !== $l25);
if ($t4) { break 1; }
$l20 = $l24;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 1528) & 0xFFFFFFFF, $l23, 104);
F140::run(($l19 + 1528) & 0xFFFFFFFF);
F68::run(($l19 + 432) & 0xFFFFFFFF, 0, 0, 0, 104, 3306154057);
$t5 = __loadI64($l19 + 440);
$l26 = $t5;
$t6 = __loadI32($l19 + 432);
$l27 = $t6;
__copy($__bloodpdfEngineM, $l27, ($l19 + 1528) & 0xFFFFFFFF, 104);
$t7 = F369::run($l27, 1, $l4, $l21, $l20, 0);
$l28 = $t7;
F142::run($l27, 1, $l26);
$l23 = ($l23 + 136) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
$t8 = (($l28 & 1) === 0);
if ($t8) { continue 1; }
break;
}
$l20 = __add64($l25, -1);
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 1424) & 0xFFFFFFFF, $l1, 104);
$t9 = F370::run($l9);
$l29 = $t9;
$l23 = 0;
__fill($__bloodpdfEngineM, ($l19 + 14160) & 0xFFFFFFFF, 0, 5216);
do {
$t10 = __loadI64($l4 + 264);
$t11 = __loadI32($l19 + 1508);
$l21 = $t11;
$l30 = $l21;
$t12 = !__ltu64($l30, $t10);
if ($t12) { break 1; }
$t13 = __loadI32($l4 + 256);
$t14 = __loadI328U((($t13 + (__mul32($l21, 2936))) & 0xFFFFFFFF) + 2917);
$l23 = $t14;
} while (false);
$t15 = __loadI32($l19 + 1516);
$l1 = $t15;
F371::run(($l19 + 7944) & 0xFFFFFFFF, $l8, $l9, $l4, $l5, $l6, $l7, $l23, $l1);
__copy($__bloodpdfEngineM, ($l19 + 14160) & 0xFFFFFFFF, ($l19 + 7944) & 0xFFFFFFFF, 5216);
$l31 = ($l19 + 16048) & 0xFFFFFFFF;
do {
$t16 = __loadI328U($l19 + 16048);
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
F372::run($l31);
} while (false);
__copy($__bloodpdfEngineM, $l31, $l15, 632);
$t18 = __loadI32($l19 + 19248);
$t19 = __loadI64($l19 + 19256);
$t20 = __loadI64($l19 + 19264);
F373::run($t18, $t19, $t20);
$t21 = __loadI64($l17 + 16);
__storeI64($l19 + 19264, $t21);
$t22 = __loadI64($l17 + 8);
__storeI64($l19 + 19256, $t22);
$t23 = __loadI64($l17);
__storeI64($l19 + 19248, $t23);
do {
do {
do {
$t24 = __loadI64($l16 + 8);
$l26 = $t24;
$t25 = ($l26 === 0);
if ($t25) { break 1; }
F138::run(($l19 + 408) & 0xFFFFFFFF, 0, 0, 0, 232, $l26, 0, 2089719357);
$t26 = __loadI64($l16 + 16);
$l32 = $t26;
$l23 = 8;
$t27 = __loadI32($l19 + 408);
$l4 = $t27;
$t28 = __loadI64($l19 + 424);
$l33 = $t28;
$t29 = __loadI32($l16);
$l17 = $t29;
$l27 = $l17;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l26 === $l25);
if ($t30) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 20680) & 0xFFFFFFFF, $l27, 224);
do {
$t31 = ($l32 !== 0);
if ($t31) { break 1; }
F374::run(($l19 + 20680) & 0xFFFFFFFF);
} while (false);
do {
$t32 = __ltu64($l25, $l33);
if ($t32) { break 1; }
$t33 = ($l25 === -1);
if ($t33) { break 5; }
F68::run(($l19 + 392) & 0xFFFFFFFF, $l4, $l25, $l33, 232, 2089719357);
$t34 = __loadI32($l19 + 392);
$l4 = $t34;
$t35 = __loadI64($l19 + 400);
$l33 = $t35;
} while (false);
$l28 = ($l4 + $l23) & 0xFFFFFFFF;
__storeI328((($l28 + 4294967288) & 0xFFFFFFFF), 1);
__copy($__bloodpdfEngineM, $l28, ($l19 + 20680) & 0xFFFFFFFF, 224);
$l25 = __add64($l25, 1);
$l27 = ($l27 + 224) & 0xFFFFFFFF;
$l23 = ($l23 + 232) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t36 = __loadI64(0 + 437080);
$l25 = $t36;
$l34 = $l25 & 4294967295;
__storeI64(0 + 437080, ((($l34 === 4294967295)) ? 4294967295 : (__add64($l34, 1))) | ($l25 & -4294967296));
F375::run($l17, ($l17) ? ((($l32 === 0)) ? $l26 : 0) : $l26, $l32);
__storeI6432(0 + 437080, $l25);
$t37 = __loadI32($l19 + 19200);
$t38 = __loadI64($l19 + 19208);
$t39 = __loadI64($l19 + 19216);
F376::run($t37, $t38, $t39);
__storeI64($l19 + 19216, $l33);
__storeI64($l19 + 19208, $l26);
__storeI32($l19 + 19204, 0);
__storeI32($l19 + 19200, $l4);
break 3;
} while (false);
$t40 = __loadI32($l16);
$t41 = __loadI64($l16 + 8);
$t42 = __loadI64($l16 + 16);
F375::run($t40, $t41, $t42);
break 2;
} while (false);
F44::run(1044859678, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = ((int)(__ltu64($l20, $l24))) | $l29;
do {
do {
$t43 = ($l1 === 4294967295);
if ($t43) { break 1; }
$t44 = __loadI64($l19 + 18896);
$t45 = !__ltu64($l1, $t44);
if ($t45) { break 1; }
$t46 = __loadI32($l19 + 18888);
$l23 = ($t46 + (__mul32($l1, 672))) & 0xFFFFFFFF;
$t47 = __loadI32($l23 + 656);
$l28 = $t47;
$t48 = ($l28 === 4294967295);
if ($t48) { break 1; }
__storeI32($l19 + 19344, $l28);
$t49 = __loadI32($l23 + 660);
__storeI32($l19 + 19348, $t49);
break 2;
} while (false);
$t50 = __loadI64($l19 + 17888);
$t51 = !__ltu64($l30, $t50);
if ($t51) { break 1; }
$t52 = __loadI32($l19 + 17880);
$l23 = ($t52 + (__mul32($l21, 2936))) & 0xFFFFFFFF;
$t53 = __loadI328U((($l23 + 2843) & 0xFFFFFFFF));
$t54 = ($t53 === 0);
if ($t54) { break 1; }
$t55 = __loadI32($l23 + 2840);
__storeI32($l19 + 19360, $t55);
$l23 = ($l19 + 17624) & 0xFFFFFFFF;
F365::run(($l19 + 7944) & 0xFFFFFFFF, $l23, $l21);
__storeI32($l19 + 10784, 0);
$t56 = F168::run($l23, ($l19 + 7944) & 0xFFFFFFFF);
$l21 = $t56;
__storeI32($l19 + 1508, $l21);
} while (false);
__storeI328($l19 + 19369, 1);
$t57 = __loadI328U($l9 + 277);
__storeI328($l19 + 19370, $t57);
$l23 = 1;
do {
$t58 = $l27 & 1;
if ($t58) { break 1; }
$t59 = __loadI32($l19 + 18888);
$t60 = __loadI64($l19 + 18896);
$l25 = $t60;
$t61 = F369::run($l2, $l3, ($l19 + 17624) & 0xFFFFFFFF, (($l25 === 0)) ? 437376 : $t59, $l25, 0);
$l23 = $t61;
} while (false);
$l35 = ($l19 + 19248) & 0xFFFFFFFF;
__storeI328($l19 + 19371, $l23 & 1);
$t62 = __loadI32($l19 + 1456);
$l36 = $t62;
$l23 = ($l36 + 84) & 0xFFFFFFFF;
$l17 = ($l19 + 1456) & 0xFFFFFFFF;
$l25 = -1;
$t63 = __loadI32($l19 + 17888);
$l28 = $t63;
$t64 = __loadI32($l19 + 17880);
$l4 = $t64;
$t65 = __loadI64($l19 + 1464);
$l24 = $t65;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = __add64($l25, 1);
$t66 = ($l24 === $l25);
if ($t66) { break 2; }
$t67 = __loadI32($l23);
$l27 = $t67;
$t68 = ($l27 >= $l28);
if ($t68) { break 3; }
$l23 = ($l23 + 104) & 0xFFFFFFFF;
$t69 = __loadI328U((($l4 + (__mul32($l27, 2936))) & 0xFFFFFFFF) + 2852);
$t70 = ($t69 !== 2);
if ($t70) { continue 1; }
break;
}
__storeI32($l19 + 19352, 1);
} while (false);
do {
$t71 = __loadI64($l19 + 18600);
$t72 = __loadI32($l19 + 1512);
$l23 = $t72;
$t73 = !__ltu64($l23, $t71);
if ($t73) { break 1; }
$t74 = __loadI32($l19 + 18592);
$l23 = ($t74 + (__mul32($l23, 96))) & 0xFFFFFFFF;
$t75 = __loadF64($l23 + 24);
$l37 = $t75;
$t76 = __loadF64($l23 + 64);
$l38 = $t76;
$t77 = __loadF64($l23 + 32);
$l39 = $t77;
$t78 = __loadF64($l23);
$l40 = $t78;
$t79 = F377::run(($l19 + 14160) & 0xFFFFFFFF);
$l41 = (($l40 < ($t79 * (0.5)))) ? $l40 : (0.0);
do {
do {
do {
do {
do {
do {
do {
$l4 = ($l19 + 17624) & 0xFFFFFFFF;
$l1 = ($l19 + 18464) & 0xFFFFFFFF;
$t80 = __loadI32($l19 + 18888);
$t81 = __loadI64($l19 + 18896);
$l25 = $t81;
$t82 = F378::run(($l19 + 1424) & 0xFFFFFFFF, $l4, $l1, (($l25 === 0)) ? 437376 : $t80, $l25);
$t83 = $t82 & 1;
if ($t83) { break 1; }
$t84 = __loadI3216U($l19 + 1524);
$t85 = $t84 & 65535;
if ($t85) { break 1; }
$t86 = __loadI64($l19 + 17888);
$t87 = !__ltu64($l21, $t86);
if ($t87) { break 7; }
$t88 = __loadI32($l19 + 17880);
$t89 = __loadI328U((($t88 + (__mul32($l21, 2936))) & 0xFFFFFFFF) + 2899);
$t90 = ($t89 === 1);
if ($t90) { break 1; }
$l23 = (int)(($l39 == (0.0)));
$l27 = (int)(($l38 == (0.0)));
$t91 = F359::run(($l19 + 14160) & 0xFFFFFFFF);
F379::run(($l19 + 14160) & 0xFFFFFFFF, ($l19 + 1424) & 0xFFFFFFFF, 0, $l41 + $t91);
$t92 = __loadI32($l19 + 18888);
$t93 = __loadI64($l19 + 18896);
$l25 = $t93;
F175::run(($l19 + 7040) & 0xFFFFFFFF, ($l19 + 1424) & 0xFFFFFFFF, $l1, (($l25 === 0)) ? 437376 : $t92, $l25);
$t94 = __loadF64($l19 + 7048);
$l42 = $t94;
$t95 = __loadI64($l19 + 1472);
$l20 = $t95;
$l25 = 0;
F142::run(0, 0, 0);
__storeI64($l17 + 16, 0);
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
$t96 = F377::run(($l19 + 14160) & 0xFFFFFFFF);
$l40 = $t96;
$l32 = 0;
$l15 = 0;
$l33 = 0;
$l6 = 0;
$l30 = 0;
$l16 = 0;
$l34 = 0;
$l5 = 0;
$l43 = 0;
$l29 = 0;
$l44 = 0;
$l45 = 0;
do {
$t97 = ($l24 === 0);
if ($t97) { break 1; }
F138::run(($l19 + 368) & 0xFFFFFFFF, 0, 0, 0, 8, $l24, 0, 2089719357);
$t98 = __loadI64($l19 + 384);
$l44 = $t98;
$t99 = __loadI32($l19 + 368);
$l45 = $t99;
F138::run(($l19 + 344) & 0xFFFFFFFF, 0, 0, 0, 8, $l24, 0, 2089719357);
$t100 = __loadI64($l19 + 360);
$l43 = $t100;
$t101 = __loadI32($l19 + 344);
$l29 = $t101;
F138::run(($l19 + 320) & 0xFFFFFFFF, 0, 0, 0, 8, $l24, 0, 2089719357);
$t102 = __loadI64($l19 + 336);
$l34 = $t102;
$t103 = __loadI32($l19 + 320);
$l5 = $t103;
F138::run(($l19 + 296) & 0xFFFFFFFF, 0, 0, 0, 1, $l24, 0, 2089719357);
$t104 = __loadI64($l19 + 312);
$l30 = $t104;
$t105 = __loadI32($l19 + 296);
$l16 = $t105;
F138::run(($l19 + 272) & 0xFFFFFFFF, 0, 0, 0, 1, $l24, 0, 2089719357);
$t106 = __loadI64($l19 + 288);
$l33 = $t106;
$t107 = __loadI32($l19 + 272);
$l6 = $t107;
F138::run(($l19 + 248) & 0xFFFFFFFF, 0, 0, 0, 1, $l24, 0, 2089719357);
$t108 = __loadI32($l19 + 248);
$l15 = $t108;
$t109 = __loadI64($l19 + 264);
$l32 = $t109;
} while (false);
$l46 = $l23 & $l27;
$l47 = $l40 * (0.45);
$l23 = $l36;
$l27 = 0;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t110 = ($l24 === $l25);
if ($t110) { break 3; }
$t111 = __loadI64($l19 + 17888);
$t112 = __loadI32((($l23 + 84) & 0xFFFFFFFF));
$l21 = $t112;
$t113 = !__ltu64($l21, $t111);
if ($t113) { break 5; }
$t114 = __loadI32($l19 + 17880);
$l17 = $t114;
$l7 = ($l23 + 8) & 0xFFFFFFFF;
$t115 = __loadF64($l7);
$l40 = $t115;
do {
$t116 = __ltu64($l25, $l44);
if ($t116) { break 1; }
F68::run(($l19 + 232) & 0xFFFFFFFF, $l45, $l25, $l44, 8, 2089719357);
$t117 = __loadI32($l19 + 232);
$l45 = $t117;
$t118 = __loadI64($l19 + 240);
$l44 = $t118;
} while (false);
__storeF64((($l45 + $l27) & 0xFFFFFFFF), $l40);
$t119 = __loadF64((($l23 + 24) & 0xFFFFFFFF));
$l40 = $t119;
$t120 = __loadF64($l7);
$l48 = $t120;
do {
$t121 = __ltu64($l25, $l43);
if ($t121) { break 1; }
$t122 = ($l25 === -1);
if ($t122) { break 5; }
F68::run(($l19 + 216) & 0xFFFFFFFF, $l29, $l25, $l43, 8, 2089719357);
$t123 = __loadI32($l19 + 216);
$l29 = $t123;
$t124 = __loadI64($l19 + 224);
$l43 = $t124;
} while (false);
__storeF64((($l29 + $l27) & 0xFFFFFFFF), $l48 + $l40);
$t125 = F380::run($l23, $l4, $l1, $l47);
$l40 = $t125;
do {
$t126 = __ltu64($l25, $l34);
if ($t126) { break 1; }
F68::run(($l19 + 200) & 0xFFFFFFFF, $l5, $l25, $l34, 8, 2089719357);
$t127 = __loadI32($l19 + 200);
$l5 = $t127;
$t128 = __loadI64($l19 + 208);
$l34 = $t128;
} while (false);
$l21 = __mul32($l21, 2936);
__storeF64((($l5 + $l27) & 0xFFFFFFFF), $l40);
$t129 = F381::run($l23, $l4, 0);
$l7 = $t129 & 255;
do {
$t130 = __ltu64($l25, $l30);
if ($t130) { break 1; }
F68::run(($l19 + 184) & 0xFFFFFFFF, $l16, $l25, $l30, 1, 2089719357);
$t131 = __loadI32($l19 + 184);
$l16 = $t131;
$t132 = __loadI64($l19 + 192);
$l30 = $t132;
} while (false);
$l21 = ($l17 + $l21) & 0xFFFFFFFF;
__storeI328((($l16 + $l28) & 0xFFFFFFFF), $l7);
$t133 = F382::run($l23, $l4, 0);
$l17 = $t133 & 255;
do {
$t134 = __ltu64($l25, $l33);
if ($t134) { break 1; }
F68::run(($l19 + 168) & 0xFFFFFFFF, $l6, $l25, $l33, 1, 2089719357);
$t135 = __loadI32($l19 + 168);
$l6 = $t135;
$t136 = __loadI64($l19 + 176);
$l33 = $t136;
} while (false);
__storeI328((($l6 + $l28) & 0xFFFFFFFF), $l17);
$l17 = 0;
do {
$t137 = __loadI328U($l21 + 2852);
$t138 = (($t137 & 6) === 2);
if ($t138) { break 1; }
$t139 = __loadI328U($l21 + 2901);
$l17 = (int)(($t139 === 0));
} while (false);
do {
$t140 = __ltu64($l25, $l32);
if ($t140) { break 1; }
F68::run(($l19 + 152) & 0xFFFFFFFF, $l15, $l25, $l32, 1, 2089719357);
$t141 = __loadI32($l19 + 152);
$l15 = $t141;
$t142 = __loadI64($l19 + 160);
$l32 = $t142;
} while (false);
__storeI328((($l15 + $l28) & 0xFFFFFFFF), $l17);
$l25 = __add64($l25, 1);
$l23 = ($l23 + 104) & 0xFFFFFFFF;
$l27 = ($l27 + 8) & 0xFFFFFFFF;
$l28 = ($l28 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l28 = 0;
$t143 = __loadI64($l19 + 1472);
$l32 = $t143;
$l25 = 0;
$l33 = 0;
$l30 = 0;
$l21 = 0;
$l26 = 0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l27 = __mul32((($l26 & 0xFFFFFFFF)), 104);
$l23 = ($l36 + (__mul32((($l25 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t144 = ($l24 === $l25);
if ($t144) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 20256) & 0xFFFFFFFF, $l23, 104);
do {
$t145 = ($l32 !== 0);
if ($t145) { break 1; }
F140::run(($l19 + 20256) & 0xFFFFFFFF);
} while (false);
do {
$t146 = __loadI328U($l19 + 20359);
$t147 = (($t146 & 16) === 0);
if ($t147) { break 1; }
do {
$t148 = __ltu64($l26, $l20);
if ($t148) { break 1; }
$t149 = ($l26 === -1);
if ($t149) { break 9; }
F68::run(($l19 + 136) & 0xFFFFFFFF, $l28, $l26, $l20, 104, 2089719357);
$t150 = __loadI32($l19 + 136);
$l28 = $t150;
$t151 = __loadI64($l19 + 144);
$l20 = $t151;
} while (false);
__copy($__bloodpdfEngineM, ($l28 + $l27) & 0xFFFFFFFF, ($l19 + 20256) & 0xFFFFFFFF, 104);
$l25 = __add64($l25, 1);
$l27 = ($l27 + 104) & 0xFFFFFFFF;
$l23 = ($l23 + 104) & 0xFFFFFFFF;
$l26 = __add64($l26, 1);
continue 2;
} while (false);
break;
}
do {
$t152 = __ltu64($l33, $l30);
if ($t152) { break 1; }
$t153 = ($l33 === -1);
if ($t153) { break 8; }
F68::run(($l19 + 120) & 0xFFFFFFFF, $l21, $l33, $l30, 104, 2089719357);
$t154 = __loadI32($l19 + 120);
$l21 = $t154;
$t155 = __loadI64($l19 + 128);
$l30 = $t155;
} while (false);
$l25 = __add64($l25, 1);
__copy($__bloodpdfEngineM, ($l21 + (__mul32((($l33 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l19 + 20256) & 0xFFFFFFFF, 104);
$l33 = __add64($l33, 1);
continue 2;
} while (false);
break;
}
$t156 = __loadI64(0 + 437080);
$l25 = $t156;
$l34 = $l25 & 4294967295;
__storeI64(0 + 437080, ((($l34 === 4294967295)) ? 4294967295 : (__add64($l34, 1))) | ($l25 & -4294967296));
F142::run($l36, ($l36) ? ((($l32 === 0)) ? $l24 : 0) : $l24, $l32);
__storeI6432(0 + 437080, $l25);
F142::run(0, 0, 0);
__storeI64($l19 + 1472, $l30);
__storeI64($l19 + 1464, $l33);
__storeI32($l19 + 1460, 0);
__storeI32($l19 + 1456, $l21);
$t157 = __loadF64($l19 + 19272);
__storeF64($l19 + 19272, $l41 + $t157);
__copy($__bloodpdfEngineM, ($l19 + 7040) & 0xFFFFFFFF, ($l19 + 1424) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l19 + 1424) & 0xFFFFFFFF, 0, 104);
F383::run(($l19 + 14160) & 0xFFFFFFFF, ($l19 + 7040) & 0xFFFFFFFF, $l37, $l2, $l3, $l11, $l12, $l13);
$l25 = $l26;
$l23 = $l28;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t158 = ($l25 === 0);
if ($t158) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 19400) & 0xFFFFFFFF, $l23, 104);
do {
$t159 = ($l20 !== 0);
if ($t159) { break 1; }
F140::run(($l19 + 19400) & 0xFFFFFFFF);
} while (false);
F383::run(($l19 + 14160) & 0xFFFFFFFF, ($l19 + 19400) & 0xFFFFFFFF, 0.0, $l2, $l3, $l11, $l12, $l13);
$l25 = __add64($l25, -1);
$l23 = ($l23 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t160 = __loadI64(0 + 437080);
$l25 = $t160;
$l24 = $l25 & 4294967295;
__storeI64(0 + 437080, ((($l24 === 4294967295)) ? 4294967295 : (__add64($l24, 1))) | ($l25 & -4294967296));
F142::run($l28, ($l28) ? ((($l20 === 0)) ? $l26 : 0) : $l26, $l20);
__storeI6432(0 + 437080, $l25);
break 9;
} while (false);
__fill($__bloodpdfEngineM, ($l19 + 20256) & 0xFFFFFFFF, 0, 42);
$l38 = $l38 + ($l39 + $l41);
$l49 = 0;
$l26 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l49 ^ 1;
$l25 = $l26;
$l23 = ($l25 & 0xFFFFFFFF);
$l27 = ($l36 + (__mul32($l23, 104))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t161 = ($l24 === $l25);
if ($t161) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 14056) & 0xFFFFFFFF, $l27, 104);
do {
$t162 = ($l20 !== 0);
if ($t162) { break 1; }
F140::run(($l19 + 14056) & 0xFFFFFFFF);
} while (false);
$t163 = __loadI64($l19 + 17888);
$t164 = __loadI32($l19 + 14140);
$l28 = $t164;
$t165 = __ltu64($l28, $t163);
if ($t165) { break 2; }
F41::run(1044859678, 455);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t166 = ($l32 === 0);
if ($t166) { break 1; }
F70::run($l15);
} while (false);
do {
$t167 = ($l33 === 0);
if ($t167) { break 1; }
F70::run($l6);
} while (false);
do {
$t168 = ($l30 === 0);
if ($t168) { break 1; }
F70::run($l16);
} while (false);
do {
$t169 = ($l34 === 0);
if ($t169) { break 1; }
F70::run($l5);
} while (false);
do {
$t170 = ($l43 === 0);
if ($t170) { break 1; }
F70::run($l29);
} while (false);
do {
$t171 = ($l44 === 0);
if ($t171) { break 1; }
F70::run($l45);
} while (false);
$t172 = __loadI64(0 + 437080);
$l25 = $t172;
$l26 = $l25 & 4294967295;
__storeI64(0 + 437080, ((($l26 === 4294967295)) ? 4294967295 : (__add64($l26, 1))) | ($l25 & -4294967296));
F142::run($l36, ($l36) ? ((($l20 === 0)) ? $l24 : 0) : $l24, $l20);
__storeI6432(0 + 437080, $l25);
break 13;
} while (false);
$l26 = __add64($l25, 1);
$t173 = __loadI328U((($l16 + $l23) & 0xFFFFFFFF));
$l21 = $t173;
$t174 = __loadI328U($l19 + 14159);
$l50 = $t174;
$t175 = __loadI32($l19 + 17880);
$l28 = ($t175 + (__mul32($l28, 2936))) & 0xFFFFFFFF;
$t176 = __loadI328U($l28 + 2852);
$t177 = (($t176 & 6) === 2);
if ($t177) { break 3; }
$t178 = __loadI328U($l28 + 2902);
$l17 = $t178;
$t179 = __loadF64($l19 + 14064);
$l40 = $t179;
$t180 = __loadI328U($l28 + 2901);
$l28 = $t180;
$t181 = (($l28 & 255) === 0);
if ($t181) { break 2; }
$t182 = __loadF64($l19 + 14080);
$l48 = $t182;
do {
do {
$t183 = __loadI32($l19 + 19328);
$t184 = (($l7 & ((int)(($t183 === 0)))) !== 1);
if ($t184) { break 1; }
$t185 = __loadI328U($l19 + 19365);
$t186 = $t185 & 1;
if ($t186) { break 2; }
} while (false);
F384::run(($l19 + 14160) & 0xFFFFFFFF, ($l19 + 14056) & 0xFFFFFFFF, $l37, $l28, $l17, $l40, $l48, $l21, $l42, 0, ($l19 + 20256) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l27 = ($l27 + 104) & 0xFFFFFFFF;
$l23 = ($l23 + 1) & 0xFFFFFFFF;
$l25 = $l26;
continue 2;
} while (false);
break;
}
$l47 = $l40 - $l42;
do {
do {
$t187 = ($l46 === 0);
if ($t187) { break 1; }
$t188 = F385::run($l41, $l47);
$l47 = $t188;
break 2;
} while (false);
$l47 = $l38 + $l47;
} while (false);
do {
$t189 = F350::run(($l19 + 14160) & 0xFFFFFFFF);
$t190 = (((int)(($l47 <= $t189))) === 0);
if ($t190) { break 1; }
$t191 = __loadF64($l19 + 19272);
__storeF64($l19 + 19272, $l47 + $t191);
} while (false);
F384::run(($l19 + 14160) & 0xFFFFFFFF, ($l19 + 14056) & 0xFFFFFFFF, $l37, $l28, $l17, $l40, $l48, $l21, $l40, 0, ($l19 + 20256) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l49 = 1;
continue 3;
} while (false);
do {
do {
$t192 = F386::run(($l19 + 14160) & 0xFFFFFFFF, ($l19 + 20256) & 0xFFFFFFFF, $l17, $l40, $l21);
$t193 = $t192 & 1;
if ($t193) { break 1; }
$l48 = $l40 - $l42;
$t194 = __loadI328U($l19 + 19365);
$l27 = $t194;
do {
do {
do {
$t195 = __loadI32($l19 + 19328);
$t196 = (($l7 & ((int)(($t195 === 0)))) !== 1);
if ($t196) { break 1; }
$t197 = $l27 & 1;
if ($t197) { break 2; }
} while (false);
$t198 = $l27 & 1;
if ($t198) { break 4; }
$t199 = F387::run($l21);
$t200 = $t199 & 1;
if ($t200) { break 4; }
$t201 = F350::run(($l19 + 14160) & 0xFFFFFFFF);
$t202 = (((int)(($l48 > ($t201 + (0.5))))) === 0);
if ($t202) { break 2; }
F388::run(($l19 + 14160) & 0xFFFFFFFF);
break 4;
} while (false);
do {
do {
$t203 = ($l46 === 0);
if ($t203) { break 1; }
$t204 = F385::run($l41, $l48);
$l48 = $t204;
break 2;
} while (false);
$l48 = $l38 + $l48;
} while (false);
$t205 = F350::run(($l19 + 14160) & 0xFFFFFFFF);
$t206 = (((int)(($l48 <= $t205))) === 0);
if ($t206) { break 2; }
$t207 = __loadF64($l19 + 19272);
__storeF64($l19 + 19272, $l48 + $t207);
break 2;
} while (false);
do {
$t208 = (((int)(($l48 > (0.0)))) === 0);
if ($t208) { break 1; }
$t209 = __loadF64($l19 + 19272);
__storeF64($l19 + 19272, $l48 + $t209);
break 3;
} while (false);
$t210 = (((int)(($l48 < (0.0)))) === 0);
if ($t210) { break 2; }
$t211 = __loadF64($l19 + 19272);
$l47 = $t211;
$l48 = $l48 + $l47;
do {
do {
$t212 = (((int)(($l47 < (0.0)))) === 0);
if ($t212) { break 1; }
$l47 = $l48;
break 2;
} while (false);
$l47 = 0.0;
$t213 = ($l48 < (0.0));
if ($t213) { break 1; }
$t214 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l48))[1]) & 9223372036854775807));
if ($t214) { break 1; }
$l47 = (($l48 > (0.0))) ? $l48 : (0.0);
} while (false);
__storeF64($l19 + 19272, $l47);
break 2;
} while (false);
$l49 = 1;
} while (false);
$t215 = __loadF64($l19 + 14080);
$l42 = $l40 + $t215;
} while (false);
do {
do {
$t216 = __loadI328U($l19 + 19365);
$t217 = $t216;
if ($t217) { break 1; }
$t218 = !__ltu64($l25, $l24);
if ($t218) { break 2; }
$t219 = __loadI328U((($l15 + $l23) & 0xFFFFFFFF));
$t220 = ($t219 !== 1);
if ($t220) { break 1; }
$t221 = F387::run($l21);
$t222 = $t221 & 1;
if ($t222) { break 1; }
$t223 = F389::run($l25, $l24, $l45, $l24, $l29, $l24, $l5, $l24, $l16, $l24, $l6, $l24, $l15, $l24);
$l40 = $t223;
$t224 = (((int)(($l40 > (0.0)))) === 0);
if ($t224) { break 1; }
$t225 = F350::run(($l19 + 14160) & 0xFFFFFFFF);
$t226 = (((int)(($l40 > ($t225 + (0.5))))) === 0);
if ($t226) { break 1; }
$t227 = F377::run(($l19 + 14160) & 0xFFFFFFFF);
$t228 = (((int)(($l40 <= ($t227 + (0.5))))) === 0);
if ($t228) { break 1; }
F388::run(($l19 + 14160) & 0xFFFFFFFF);
} while (false);
F383::run(($l19 + 14160) & 0xFFFFFFFF, ($l19 + 14056) & 0xFFFFFFFF, ($l50 & 16) ? (0.0) : $l37, $l2, $l3, $l11, $l12, $l13);
$t229 = __loadI6432U($l19 + 19328);
F390::run(($l19 + 14160) & 0xFFFFFFFF, $l2, $l3, $l11, $l13, $t229);
continue 2;
} while (false);
break;
}
F41::run(1044859678, 732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1044859678, 394);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1044859678, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1044859678, 290);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1044859678, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1044859678, 264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1044859678, 210);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1044859678, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ($l19 + 18888) & 0xFFFFFFFF;
$l23 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t230 = __loadI64($l19 + 19232);
$t231 = ($t230 === 0);
if ($t231) { break 2; }
$t232 = ($l23 > 999);
if ($t232) { break 2; }
$l23 = ($l23 + 1) & 0xFFFFFFFF;
F388::run(($l19 + 14160) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t233 = __loadI64($l19 + 18920);
$l25 = $t233;
$l26 = __add64($l25, -1);
$t234 = __ltu64($l25, $l26);
if ($t234) { break 1; }
$l16 = ($l19 + 18912) & 0xFFFFFFFF;
do {
$t235 = __ltu64($l25, 2);
if ($t235) { break 1; }
$t236 = __loadI328U($l19 + 19369);
$t237 = __loadI64($l19 + 19312);
$t238 = (((($t236 ^ 1) | ((int)(!__ltu64($l26, $t237)))) & 1) === 0);
if ($t238) { break 1; }
$t239 = __loadI32($l19 + 18912);
$l23 = ($t239 + (__mul32((($l26 & 0xFFFFFFFF)), 896))) & 0xFFFFFFFF;
$t240 = __loadI64((($l23 + 600) & 0xFFFFFFFF));
$t241 = ($t240 !== 0);
if ($t241) { break 1; }
$t242 = !__ltu64($l26, $l25);
if ($t242) { break 3; }
$t243 = __loadI64((($l23 + 744) & 0xFFFFFFFF));
$t244 = ($t243 !== 0);
if ($t244) { break 1; }
$t245 = __loadI328U($l23 + 892);
$t246 = $t245;
if ($t246) { break 1; }
F391::run(($l19 + 7040) & 0xFFFFFFFF, $l16);
do {
do {
$t247 = __loadI328U($l19 + 7040);
$t248 = $t247;
if ($t248) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 13160) & 0xFFFFFFFF, ($l19 + 7048) & 0xFFFFFFFF, 896);
break 2;
} while (false);
F392::run(($l19 + 13160) & 0xFFFFFFFF, $l8, $l9);
} while (false);
F393::run(($l19 + 13160) & 0xFFFFFFFF);
$t249 = __loadI64($l19 + 18920);
$l25 = $t249;
} while (false);
__storeI32($l19 + 19352, 0);
F390::run(($l19 + 14160) & 0xFFFFFFFF, $l2, $l3, $l11, $l13, $l25);
$l23 = ($l19 + 18768) & 0xFFFFFFFF;
F394::run($l23);
__fill($__bloodpdfEngineM, $l23, 0, 120);
$t250 = __loadI32($l19 + 18936);
$t251 = __loadI64($l19 + 18944);
$t252 = __loadI64($l19 + 18952);
F395::run($t250, $t251, $t252);
__storeI64($l19 + 18952, 0);
__storeI64($l19 + 18944, 0);
__storeI64($l19 + 18936, 0);
$l23 = ($l19 + 18960) & 0xFFFFFFFF;
do {
$t253 = __loadI64($l19 + 18976);
$t254 = ($t253 < 1);
if ($t254) { break 1; }
F61::run($l23);
} while (false);
__storeI64($l23 + 16, 0);
__storeI64($l23 + 8, 0);
__storeI64($l23, 0);
do {
$t255 = __loadI328U($l19 + 14160);
$t256 = ($t255 !== 1);
if ($t256) { break 1; }
F343::run(($l19 + 14160) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l19 + 14160) & 0xFFFFFFFF, 0, 1888);
do {
$t257 = __loadI328U($l19 + 16048);
$t258 = ($t257 !== 1);
if ($t258) { break 1; }
F372::run($l31);
} while (false);
__fill($__bloodpdfEngineM, $l31, 0, 632);
$l23 = ($l19 + 16680) & 0xFFFFFFFF;
do {
$t259 = __loadI328U($l19 + 16680);
$t260 = ($t259 !== 1);
if ($t260) { break 1; }
F396::run($l23);
} while (false);
__fill($__bloodpdfEngineM, $l23, 0, 512);
$t261 = __loadI32($l19 + 19104);
$t262 = __loadI64($l19 + 19112);
$t263 = __loadI64($l19 + 19120);
F397::run($t261, $t262, $t263);
__storeI64($l19 + 19120, 0);
__storeI64($l19 + 19112, 0);
__storeI64($l19 + 19104, 0);
$t264 = __loadI32($l19 + 19128);
$t265 = __loadI64($l19 + 19136);
$t266 = __loadI64($l19 + 19144);
F398::run($t264, $t265, $t266);
__storeI64($l19 + 19144, 0);
__storeI64($l19 + 19136, 0);
__storeI64($l19 + 19128, 0);
$t267 = __loadI32($l19 + 19152);
$t268 = __loadI64($l19 + 19160);
$t269 = __loadI64($l19 + 19168);
F399::run($t267, $t268, $t269);
__storeI64($l19 + 19168, 0);
__storeI64($l19 + 19160, 0);
__storeI64($l19 + 19152, 0);
$l23 = ($l19 + 19176) & 0xFFFFFFFF;
do {
$t270 = __loadI64($l19 + 19192);
$t271 = ($t270 === 0);
if ($t271) { break 1; }
$t272 = __loadI6432U($l19 + 19176);
F70::run($t272);
} while (false);
$l27 = ($l19 + 19224) & 0xFFFFFFFF;
__storeI64($l23 + 16, 0);
__storeI64($l23 + 8, 0);
__storeI64($l23, 0);
$t273 = __loadI32($l19 + 19200);
$t274 = __loadI64($l19 + 19208);
$t275 = __loadI64($l19 + 19216);
F376::run($t273, $t274, $t275);
__storeI64($l19 + 19216, 0);
__storeI64($l19 + 19208, 0);
__storeI64($l19 + 19200, 0);
do {
$t276 = __loadI64($l19 + 19240);
$t277 = ($t276 === 0);
if ($t277) { break 1; }
$t278 = __loadI6432U($l19 + 19224);
F70::run($t278);
} while (false);
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
$l23 = 0;
$l26 = 0;
$l24 = 0;
$l28 = 0;
do {
$t279 = __loadI64($l19 + 18920);
$l25 = $t279;
$t280 = ($l25 === 0);
if ($t280) { break 1; }
F138::run(($l19 + 96) & 0xFFFFFFFF, 0, 0, 0, 24, $l25, 0, 2089719357);
$t281 = __loadI64($l19 + 18920);
$l26 = $t281;
$t282 = __loadI32($l19 + 96);
$l28 = $t282;
$t283 = __loadI64($l19 + 112);
$l24 = $t283;
} while (false);
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t284 = ($l26 === $l25);
if ($t284) { break 2; }
do {
$t285 = __ltu64($l25, $l24);
if ($t285) { break 1; }
F68::run(($l19 + 80) & 0xFFFFFFFF, $l28, $l25, $l24, 24, 2089719357);
$t286 = __loadI32($l19 + 80);
$l28 = $t286;
$t287 = __loadI64($l19 + 88);
$l24 = $t287;
} while (false);
$l27 = ($l28 + $l23) & 0xFFFFFFFF;
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
$l25 = __add64($l25, 1);
$l23 = ($l23 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l17 = ($l19 + 19656) & 0xFFFFFFFF;
$l6 = ($l19 + 18984) & 0xFFFFFFFF;
$l21 = ($l19 + 18640) & 0xFFFFFFFF;
$l15 = ($l19 + 19032) & 0xFFFFFFFF;
$l23 = 0;
$t288 = __loadI64($l19 + 19040);
$l20 = $t288;
$l25 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t289 = ($l20 === $l25);
if ($t289) { break 2; }
$t290 = __loadI64($l19 + 19040);
$t291 = !__ltu64($l25, $t290);
if ($t291) { break 5; }
do {
$t292 = __loadI32($l19 + 19032);
$l27 = ($t292 + $l23) & 0xFFFFFFFF;
$t293 = __loadI32((($l27 + 60) & 0xFFFFFFFF));
$l2 = $t293;
$t294 = !__ltu64($l2, $l26);
if ($t294) { break 1; }
$t295 = __loadI32($l19 + 18984);
$t296 = __loadI64($l19 + 18992);
$l3 = $t296;
F400::run(($l19 + 19648) & 0xFFFFFFFF, $l27, $l21, (($l3 === 0)) ? 437376 : $t295, $l3);
$t297 = __loadI328U($l19 + 19648);
$t298 = ($t297 === 0);
if ($t298) { break 1; }
$l27 = ($l28 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t299 = __loadI32($l27);
$l2 = $t299;
do {
$t300 = __loadI64($l27 + 8);
$l3 = $t300;
$t301 = __loadI64($l27 + 16);
$l32 = $t301;
$t302 = __ltu64($l3, $l32);
if ($t302) { break 1; }
F68::run(($l19 + 64) & 0xFFFFFFFF, $l2, $l3, $l32, 72, 2752809117);
$t303 = __loadI32($l19 + 64);
$l2 = $t303;
$t304 = __loadI64($l19 + 72);
$l32 = $t304;
__storeI64($l27, 0);
__storeI64($l27 + 16, $l32);
__storeI32($l27, $l2);
} while (false);
__copy($__bloodpdfEngineM, ($l2 + (__mul32((($l3 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF, $l17, 72);
__storeI64($l27 + 8, __add64($l3, 1));
} while (false);
$l25 = __add64($l25, 1);
$l23 = ($l23 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t305 = __loadI32($l19 + 19032);
$t306 = __loadI64($l19 + 19040);
$t307 = __loadI64($l19 + 19048);
F401::run($t305, $t306, $t307);
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
__fill($__bloodpdfEngineM, ($l19 + 7040) & 0xFFFFFFFF, 0, 128);
do {
$t308 = __loadI64($l19 + 18992);
$t309 = ($t308 === 0);
if ($t309) { break 1; }
F402::run(($l19 + 20552) & 0xFFFFFFFF, $l21);
$t310 = __loadI64($l19 + 20560);
$l3 = $t310;
$l25 = $l3;
$t311 = __loadI32($l19 + 20552);
$l2 = $t311;
$l23 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t312 = ($l25 === 0);
if ($t312) { break 6; }
do {
$t313 = __loadI64($l19 + 18992);
$t314 = __loadI32((($l23 + 24) & 0xFFFFFFFF));
$l27 = $t314;
$t315 = !__ltu64($l27, $t313);
if ($t315) { break 1; }
$t316 = __loadI64($l23 + 16);
$l20 = $t316;
__storeI64($l19 + 20120, $l20);
$t317 = __loadI64($l23 + 8);
__storeI64($l19 + 20112, $t317);
$t318 = __loadI64($l23);
__storeI64($l19 + 20104, $t318);
do {
do {
$t319 = ($l20 > 0);
if ($t319) { break 1; }
$t320 = ($l20 !== -5764607523034234880);
if ($t320) { break 2; }
} while (false);
F179::run(($l19 + 20104) & 0xFFFFFFFF);
} while (false);
$t321 = __loadI32($l19 + 18984);
$t322 = __loadI32((($t321 + (($l27 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8);
$l27 = ($t322 + 1) & 0xFFFFFFFF;
$t323 = ($l27 === 0);
if ($t323) { break 8; }
$t324 = __loadI32($l19 + 20104);
$t325 = __loadI32($l19 + 20108);
$t326 = __loadI64($l19 + 20112);
$t327 = __loadI64($l19 + 20120);
F403::run(($l19 + 7040) & 0xFFFFFFFF, $t324, $t325, $t326, $t327, $l27);
} while (false);
$l25 = __add64($l25, -1);
$l23 = ($l23 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t328 = __loadI64($l19 + 19000);
$t329 = ($t328 === 0);
if ($t329) { break 7; }
break 6;
} while (false);
F38::run(1044859678, 824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1044859678, 856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1044859678, 916);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t330 = __loadI64($l19 + 20568);
F404::run($l2, $l3, $t330);
$t331 = __loadI64($l19 + 19000);
$t332 = (((int)(($t331 === 0))) === 0);
if ($t332) { break 2; }
break 3;
} while (false);
F38::run(1044859678, 970);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t333 = __loadI6432U($l19 + 18984);
F70::run($t333);
} while (false);
$l51 = 0;
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$t334 = __loadI64($l16);
$l25 = $t334;
__storeI64($l16, 0);
$t335 = __loadI64($l16 + 8);
$l20 = $t335;
__storeI64($l16 + 8, 0);
$t336 = __loadI64($l16 + 16);
$l3 = $t336;
__storeI64($l16 + 16, 0);
__storeI64($l19 + 6824, $l24);
__storeI64($l19 + 6816, $l26);
$l52 = 0;
__storeI32($l19 + 6812, 0);
__storeI32($l19 + 6808, $l28);
$t337 = __loadI64($l19 + 19008);
__storeI64($l19 + 6832, $t337);
$t338 = __loadI64($l19 + 19016);
__storeI64($l19 + 6840, $t338);
$t339 = __loadI64($l19 + 19024);
__storeI64($l19 + 6848, $t339);
__storeI64($l19 + 6784, $l25);
__storeI64($l19 + 6792, $l20);
__storeI64($l19 + 6800, $l3);
__storeI64($l19 + 19008, 0);
__storeI64($l19 + 19024, 0);
__storeI64($l19 + 19016, 0);
$t340 = __loadI32($l19 + 19360);
__storeI32($l19 + 6960, $t340);
$t341 = __loadI64($l19 + 19344);
$l25 = $t341;
$l53 = ((($l19 + 5488) & 0xFFFFFFFF) + 432) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l53, $l4, 312);
__fill($__bloodpdfEngineM, $l4, 0, 312);
$l54 = ($l19 + 6480) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l54, $l1, 176);
__fill($__bloodpdfEngineM, $l1, 0, 176);
$l46 = ($l19 + 6232) & 0xFFFFFFFF;
$l23 = ($l19 + 18216) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l46, $l23, 248);
__fill($__bloodpdfEngineM, $l23, 0, 248);
$t342 = __loadI64($l7);
$l26 = $t342;
__storeI64($l7, 0);
$t343 = __loadI64($l7 + 8);
$l24 = $t343;
__storeI64($l7 + 8, 0);
$t344 = __loadI64($l7 + 16);
$l20 = $t344;
__storeI64($l7 + 16, 0);
__storeI64($l19 + 6872, $l20);
__storeI64($l19 + 6864, $l24);
__storeI64($l19 + 6856, $l26);
$t345 = __loadI64($l19 + 19080);
$l26 = $t345;
__storeI64($l19 + 19080, 0);
__storeI64($l19 + 6880, $l26);
$t346 = __loadI64($l19 + 19088);
$l26 = $t346;
__storeI64($l19 + 19088, 0);
__storeI64($l19 + 6888, $l26);
$t347 = __loadI64($l19 + 19096);
$l26 = $t347;
__storeI64($l19 + 19096, 0);
__storeI64($l19 + 6896, $l26);
$l23 = ($l19 + 17192) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 5488) & 0xFFFFFFFF, $l23, 432);
__fill($__bloodpdfEngineM, $l23, 0, 432);
$t348 = __loadI64($l35);
$l26 = $t348;
__storeI64($l35, 0);
$t349 = __loadI64($l35 + 8);
$l24 = $t349;
__storeI64($l35 + 8, 0);
$t350 = __loadI64($l35 + 16);
$l20 = $t350;
__storeI64($l35 + 16, 0);
$t351 = __loadI64($l19 + 19072);
__storeI64($l19 + 6920, $t351);
$t352 = __loadI64($l19 + 19064);
__storeI64($l19 + 6912, $t352);
$t353 = __loadI64($l19 + 19056);
__storeI64($l19 + 6904, $t353);
__storeI64($l19 + 19056, 0);
__storeI64($l19 + 19064, 0);
__storeI64($l19 + 19072, 0);
__storeI64($l19 + 6928, $l26);
__storeI64($l19 + 6936, $l24);
__storeI64($l19 + 6944, $l20);
$l55 = ($l19 + 6656) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l55, ($l19 + 7040) & 0xFFFFFFFF, 128);
__storeI64($l19 + 6952, $l25);
F405::run(($l19 + 14160) & 0xFFFFFFFF);
$l16 = ($l19 + 6856) & 0xFFFFFFFF;
do {
$t354 = __loadI64($l19 + 6936);
$t355 = ($t354 !== 0);
if ($t355) { break 1; }
F406::run(($l19 + 14160) & 0xFFFFFFFF);
F407::run($l53);
__copy($__bloodpdfEngineM, $l53, ($l19 + 14160) & 0xFFFFFFFF, 312);
F408::run(($l19 + 14160) & 0xFFFFFFFF);
F409::run($l54);
__copy($__bloodpdfEngineM, $l54, ($l19 + 14160) & 0xFFFFFFFF, 176);
F410::run(($l19 + 14160) & 0xFFFFFFFF);
F411::run($l46);
__copy($__bloodpdfEngineM, $l46, ($l19 + 14160) & 0xFFFFFFFF, 248);
$t356 = __loadI32($l19 + 6856);
$t357 = __loadI64($l19 + 6864);
$t358 = __loadI64($l19 + 6872);
F412::run($t356, $t357, $t358);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
} while (false);
$l23 = ($l19 + 6784) & 0xFFFFFFFF;
$t359 = __loadI64($l19 + 6792);
$l25 = $t359;
$t360 = F413::run($l12, $l13);
$l56 = $t360;
$l57 = 0;
do {
$t361 = ($l25 === 0);
if ($t361) { break 1; }
F414::run(($l19 + 48) & 0xFFFFFFFF, 160, $l25, 3306154057);
$t362 = __loadI64($l19 + 6792);
$l51 = $t362;
$t363 = __loadI32($l19 + 48);
$l52 = $t363;
$t364 = __loadI64($l19 + 56);
$l57 = $t364;
} while (false);
$l58 = ($l19 + 6808) & 0xFFFFFFFF;
$l59 = ($l19 + 6832) & 0xFFFFFFFF;
$l60 = ($l19 + 6880) & 0xFFFFFFFF;
$l17 = ($l19 + 6904) & 0xFFFFFFFF;
$l61 = ($l19 + 6928) & 0xFFFFFFFF;
$l62 = ($l25 & 0xFFFFFFFF);
$t365 = __loadI32($l19 + 6784);
$l63 = $t365;
__storeI64($l23 + 8, 0);
$t366 = __loadI64($l19 + 6800);
$l64 = $t366;
__storeI64($l23 + 16, 0);
__storeI64($l23, 0);
__storeI64($l19 + 5480, 0);
__storeI64($l19 + 5472, 0);
__storeI64($l19 + 5464, 0);
__storeI64($l19 + 5440, 0);
__storeI64($l19 + 5448, 0);
__storeI64($l19 + 5456, 0);
$l65 = ($l18 + 8) & 0xFFFFFFFF;
$l66 = ($l18 + 1) & 0xFFFFFFFF;
$l67 = ((($l19 + 14160) & 0xFFFFFFFF) + 440) & 0xFFFFFFFF;
$l68 = ((($l19 + 14160) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
$l69 = ((($l19 + 14160) & 0xFFFFFFFF) + 1336) & 0xFFFFFFFF;
$l70 = ($l19 + 15520) & 0xFFFFFFFF;
$l71 = ($l19 + 17328) & 0xFFFFFFFF;
$l72 = ($l19 + 17304) & 0xFFFFFFFF;
$l73 = ($l19 + 17280) & 0xFFFFFFFF;
$l74 = ($l19 + 17256) & 0xFFFFFFFF;
$l75 = ($l19 + 17232) & 0xFFFFFFFF;
$l76 = ($l19 + 17208) & 0xFFFFFFFF;
$l77 = ($l19 + 17184) & 0xFFFFFFFF;
$l78 = ($l19 + 17136) & 0xFFFFFFFF;
$l79 = ($l19 + 17112) & 0xFFFFFFFF;
$l80 = ($l19 + 17088) & 0xFFFFFFFF;
$l81 = ($l19 + 17064) & 0xFFFFFFFF;
$l82 = ($l19 + 17040) & 0xFFFFFFFF;
$l83 = ($l19 + 16992) & 0xFFFFFFFF;
$l84 = ($l19 + 15368) & 0xFFFFFFFF;
$l85 = ($l19 + 17160) & 0xFFFFFFFF;
$l86 = ($l19 + 16344) & 0xFFFFFFFF;
$l87 = ($l19 + 3008) & 0xFFFFFFFF;
$l88 = ($l19 + 16936) & 0xFFFFFFFF;
$l89 = ((($l19 + 2480) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF;
$l90 = ($l19 + 16216) & 0xFFFFFFFF;
$l91 = ($l19 + 3136) & 0xFFFFFFFF;
$l92 = ($l19 + 17016) & 0xFFFFFFFF;
$l93 = ($l19 + 3320) & 0xFFFFFFFF;
$l94 = ($l19 + 16968) & 0xFFFFFFFF;
$l95 = ($l19 + 15792) & 0xFFFFFFFF;
$l96 = ($l19 + 16040) & 0xFFFFFFFF;
$l97 = ($l19 + 2880) & 0xFFFFFFFF;
$l98 = ((($l19 + 2480) & 0xFFFFFFFF) + 272) & 0xFFFFFFFF;
$l99 = ($l19 + 3296) & 0xFFFFFFFF;
$l100 = ((($l19 + 7944) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF;
$l101 = ((($l19 + 7944) & 0xFFFFFFFF) + 440) & 0xFFFFFFFF;
$l102 = ((($l19 + 7944) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
$l103 = ((($l19 + 7944) & 0xFFFFFFFF) + 1336) & 0xFFFFFFFF;
$l28 = ((($l19 + 2224) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l50 = ($l19 + 5184) & 0xFFFFFFFF;
$l104 = ($l19 + 480) & 0xFFFFFFFF;
$l35 = ($l19 + 5256) & 0xFFFFFFFF;
$l4 = ((($l19 + 2440) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l36 = ($l19 + 5232) & 0xFFFFFFFF;
$l105 = ($l19 + 5208) & 0xFFFFFFFF;
$l31 = ($l19 + 5160) & 0xFFFFFFFF;
$l8 = ($l19 + 4888) & 0xFFFFFFFF;
$l49 = ($l19 + 4864) & 0xFFFFFFFF;
$l106 = ($l19 + 3617) & 0xFFFFFFFF;
$l45 = ($l19 + 3560) & 0xFFFFFFFF;
$l15 = ((($l19 + 4544) & 0xFFFFFFFF) + 784) & 0xFFFFFFFF;
$l6 = ($l19 + 5304) & 0xFFFFFFFF;
$l5 = ($l19 + 5280) & 0xFFFFFFFF;
$l29 = ($l19 + 5136) & 0xFFFFFFFF;
$l7 = ((($l19 + 4544) & 0xFFFFFFFF) + 568) & 0xFFFFFFFF;
$l34 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t367 = ($l34 === $l51);
if ($t367) { break 1; }
$l1 = ($l34 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 3648) & 0xFFFFFFFF, ($l63 + (__mul32($l1, 896))) & 0xFFFFFFFF, 896);
do {
$t368 = ($l64 !== 0);
if ($t368) { break 1; }
F415::run(($l19 + 3648) & 0xFFFFFFFF);
} while (false);
F393::run(($l19 + 4544) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 4544) & 0xFFFFFFFF, ($l19 + 3648) & 0xFFFFFFFF, 896);
do {
$t369 = __loadI64($l19 + 5128);
$t370 = ($t369 < 1);
if ($t370) { break 1; }
F61::run($l7);
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
$t371 = __loadI32($l19 + 5136);
$t372 = __loadI64($l19 + 5144);
$t373 = __loadI64($l19 + 5152);
F142::run($t371, $t372, $t373);
__storeI64($l29 + 16, 0);
__storeI64($l29 + 8, 0);
__storeI64($l29, 0);
$t374 = __loadI32($l19 + 5280);
$t375 = __loadI64($l19 + 5288);
$t376 = __loadI64($l19 + 5296);
F142::run($t374, $t375, $t376);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
__storeI64($l5, 0);
do {
$t377 = __loadI64($l19 + 5320);
$t378 = ($t377 === 0);
if ($t378) { break 1; }
$t379 = __loadI6432U($l19 + 5304);
F70::run($t379);
} while (false);
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$t380 = __loadI32($l19 + 5328);
$t381 = __loadI64($l19 + 5336);
$t382 = __loadI64($l19 + 5344);
F416::run($t380, $t381, $t382);
__storeI64($l15 + 16, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15, 0);
$t383 = __loadI64($l19 + 6816);
$l25 = $t383;
$t384 = __ltu64($l34, $l25);
if ($t384) { break 2; }
F41::run(1653077028, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t385 = __loadI32($l19 + 5440);
$t386 = __loadI64($l19 + 5448);
$t387 = __loadI64($l19 + 5456);
F404::run($t385, $t386, $t387);
$t388 = __loadI32($l19 + 5464);
$t389 = __loadI64($l19 + 5472);
$t390 = __loadI64($l19 + 5480);
F417::run($t388, $t389, $t390);
$t391 = __loadI32($l19 + 6808);
$t392 = __loadI64($l19 + 6816);
$t393 = __loadI64($l19 + 6824);
F418::run($t391, $t392, $t393);
__storeI64($l58 + 16, 0);
__storeI64($l58 + 8, 0);
__storeI64($l58, 0);
$t394 = __loadI32($l19 + 6856);
$t395 = __loadI64($l19 + 6864);
$t396 = __loadI64($l19 + 6872);
F412::run($t394, $t395, $t396);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
$t397 = __loadI32($l19 + 6880);
$t398 = __loadI64($l19 + 6888);
$t399 = __loadI64($l19 + 6896);
F419::run($t397, $t398, $t399);
__storeI64($l60 + 16, 0);
__storeI64($l60 + 8, 0);
__storeI64($l60, 0);
$t400 = __loadI32($l19 + 6904);
$t401 = __loadI64($l19 + 6912);
$t402 = __loadI64($l19 + 6920);
F420::run($t400, $t401, $t402);
__storeI64($l17 + 16, 0);
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
$t403 = __loadI32($l19 + 6928);
$t404 = __loadI64($l19 + 6936);
$t405 = __loadI64($l19 + 6944);
F373::run($t403, $t404, $t405);
__storeI64($l61 + 16, 0);
__storeI64($l61 + 8, 0);
__storeI64($l61, 0);
do {
$t406 = __loadI328U($l18);
$t407 = ($t406 !== 1);
if ($t407) { break 1; }
F421::run($l18);
} while (false);
$t408 = __loadI64(0 + 437080);
$l25 = $t408;
$l26 = $l25 & 4294967295;
__storeI64(0 + 437080, ((($l26 === 4294967295)) ? 4294967295 : (__add64($l26, 1))) | ($l25 & -4294967296));
F422::run($l63, ($l63) ? ((($l64 === 0)) ? $l51 : 0) : $l51, $l64);
__storeI6432(0 + 437080, $l25);
$t409 = __loadI64($l59);
$l25 = $t409;
__storeI64($l59, 0);
__storeI64($l22, $l25);
$t410 = __loadI64($l59 + 8);
$l25 = $t410;
__storeI64($l59 + 8, 0);
__storeI64($l22 + 8, $l25);
$t411 = __loadI64($l59 + 16);
$l25 = $t411;
__storeI64($l59 + 16, 0);
__storeI64($l22 + 16, $l25);
__copy($__bloodpdfEngineM, $l0, $l55, 128);
__fill($__bloodpdfEngineM, $l55, 0, 128);
__storeI64($l0 + 144, $l57);
__storeI64($l0 + 136, $l51);
__storeI32($l0 + 132, 0);
__storeI32($l0 + 128, $l52);
F423::run(($l19 + 5488) & 0xFFFFFFFF);
F393::run(($l19 + 4544) & 0xFFFFFFFF);
do {
$t412 = __loadI328U($l19 + 2440);
$t413 = ($t412 !== 1);
if ($t413) { break 1; }
F424::run(($l19 + 2440) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l19 + 21056) & 0xFFFFFFFF;
return;
} while (false);
$t414 = __loadI32($l19 + 6808);
$l23 = $t414;
do {
$t415 = __loadI64($l19 + 6824);
$t416 = ($t415 !== 0);
if ($t416) { break 1; }
__storeI64($l19 + 7016, 0);
__storeI64($l19 + 7032, 0);
__storeI64($l19 + 7024, $l25);
__storeI32($l19 + 7016, $l23);
F425::run(($l19 + 7016) & 0xFFFFFFFF, $l25, $l25);
__storeI64($l19 + 6808, 0);
$t417 = __loadI32($l19 + 7016);
$l23 = $t417;
__storeI32($l19 + 6808, $l23);
$t418 = __loadI64($l19 + 7032);
__storeI64($l19 + 6824, $t418);
$t419 = __loadI64($l19 + 7024);
__storeI64($l19 + 6816, $t419);
} while (false);
$l23 = ($l23 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$t420 = __loadI64($l23);
$l25 = $t420;
__storeI64($l23, 0);
$t421 = __loadI64($l23 + 8);
$l26 = $t421;
__storeI64($l23 + 8, 0);
$t422 = __loadI64($l23 + 16);
$l24 = $t422;
__storeI64($l23 + 16, 0);
__storeI64($l19 + 3640, $l24);
__storeI64($l19 + 3632, $l26);
__storeI64($l19 + 3624, $l25);
do {
do {
$t423 = __loadI64($l19 + 6888);
$l25 = $t423;
$t424 = !__ltu64($l34, $l25);
if ($t424) { break 1; }
$t425 = __loadI32($l19 + 6880);
$l23 = $t425;
do {
$t426 = __loadI64($l19 + 6896);
$t427 = ($t426 !== 0);
if ($t427) { break 1; }
__storeI64($l19 + 6992, 0);
__storeI64($l19 + 7008, 0);
__storeI64($l19 + 7000, $l25);
__storeI32($l19 + 6992, $l23);
F426::run(($l19 + 6992) & 0xFFFFFFFF, $l25, $l25, 3306154057);
__storeI64($l19 + 6880, 0);
$t428 = __loadI32($l19 + 6992);
$l23 = $t428;
__storeI32($l19 + 6880, $l23);
$t429 = __loadI64($l19 + 7008);
__storeI64($l19 + 6896, $t429);
$t430 = __loadI64($l19 + 7000);
__storeI64($l19 + 6888, $t430);
} while (false);
$l23 = ($l23 + (__mul32($l1, 168))) & 0xFFFFFFFF;
$t431 = __loadI32($l23 + 156);
$l21 = $t431;
$t432 = __loadI32($l23 + 152);
$l107 = $t432;
$t433 = __loadI32($l23 + 148);
$l108 = $t433;
$t434 = __loadI32($l23 + 144);
$l109 = $t434;
$t435 = __loadI3216U($l23 + 166);
$l110 = $t435;
$t436 = __loadI328U($l23 + 165);
$l111 = $t436;
$t437 = __loadI328U($l23 + 164);
$l27 = $t437;
$t438 = __loadI328U($l23 + 160);
$l2 = $t438;
$t439 = __loadF64($l23 + 136);
$l40 = $t439;
$t440 = __loadF64($l23 + 128);
$l48 = $t440;
$t441 = __loadI64($l23 + 120);
$l25 = $t441;
$t442 = __loadI64($l23 + 112);
$l26 = $t442;
$t443 = __loadI32($l23 + 104);
$l112 = $t443;
$t444 = __loadI64($l23 + 96);
$l24 = $t444;
$t445 = __loadI64($l23 + 88);
$l20 = $t445;
$t446 = __loadI32($l23 + 84);
$l113 = $t446;
$t447 = __loadI32($l23 + 80);
$l114 = $t447;
$t448 = __loadI64($l23 + 72);
$l3 = $t448;
$t449 = __loadI64($l23 + 64);
$l32 = $t449;
$t450 = __loadI32($l23 + 60);
$l115 = $t450;
$t451 = __loadI32($l23 + 56);
$l116 = $t451;
$t452 = __loadI64($l23 + 48);
$l33 = $t452;
$t453 = __loadI64($l23 + 40);
$l30 = $t453;
$t454 = __loadI32($l23 + 36);
$l117 = $t454;
$t455 = __loadI32($l23 + 32);
$l118 = $t455;
$t456 = __loadI64($l23 + 24);
$l44 = $t456;
$t457 = __loadI64($l23 + 16);
$l119 = $t457;
$t458 = __loadI32($l23 + 12);
$l120 = $t458;
$t459 = __loadI32($l23 + 8);
$l121 = $t459;
$t460 = __loadI328U($l23);
$l122 = $t460;
__storeI328($l23, 0);
$t461 = ($l122 === 0);
if ($t461) { break 1; }
$t462 = __loadI328U($l23 + 163);
__storeI328($l19 + 1638, $t462);
$t463 = __loadI3216U($l23 + 161);
__storeI3216($l19 + 1636, $t463);
$l123 = $l110;
break 2;
} while (false);
$l111 = 0;
$l27 = 1;
$l25 = 0;
$t464 = __loadF64($l19 + 5016);
$l40 = $t464;
$t465 = __loadF64($l19 + 5008);
$l48 = $t465;
$l2 = 0;
$l26 = 0;
$l112 = 0;
$l24 = 0;
$l20 = 0;
$l113 = 0;
$l114 = 0;
$l3 = 0;
$l32 = 0;
$l115 = 0;
$l116 = 0;
$l33 = 0;
$l30 = 0;
$l117 = 0;
$l118 = 0;
$l44 = 0;
$l119 = 0;
$l120 = 0;
$l121 = 0;
$l109 = 0;
$l108 = 0;
$l107 = 1;
$l21 = 0;
} while (false);
$l43 = __add64($l34, 1);
__storeI32($l19 + 3600, $l109);
__storeI328($l19 + 3616, $l2);
__storeF64($l19 + 3592, $l40);
__storeF64($l19 + 3584, $l48);
__storeI64($l19 + 3552, $l24);
__storeI64($l19 + 3544, $l20);
__storeI32($l19 + 3540, $l113);
__storeI32($l19 + 3536, $l114);
__storeI64($l19 + 3528, $l3);
__storeI64($l19 + 3520, $l32);
__storeI32($l19 + 3516, $l115);
__storeI32($l19 + 3512, $l116);
__storeI64($l19 + 3504, $l33);
__storeI64($l19 + 3496, $l30);
__storeI32($l19 + 3492, $l117);
__storeI32($l19 + 3488, $l118);
__storeI64($l19 + 3480, $l44);
__storeI64($l19 + 3472, $l119);
__storeI32($l19 + 3468, $l120);
__storeI32($l19 + 3464, $l121);
__storeI32($l19 + 3604, $l108);
__storeI32($l19 + 3608, $l107);
__storeI32($l19 + 3612, $l21);
$t466 = __loadI328U($l19 + 1638);
__storeI328($l106 + 2, $t466);
$t467 = __loadI3216U($l19 + 1636);
__storeI3216($l106, $t467);
__storeI3216($l19 + 3622, $l123);
__storeI328($l19 + 3621, $l111);
__storeI328($l19 + 3620, $l27);
F427::run($l112, $l26, $l25);
$t468 = __loadI64($l19 + 3640);
__storeI64($l45 + 16, $t468);
$t469 = __loadI64($l19 + 3632);
__storeI64($l45 + 8, $t469);
$t470 = __loadI64($l19 + 3624);
__storeI64($l45, $t470);
do {
do {
do {
do {
do {
$t471 = __loadI64($l19 + 4872);
$t472 = ($t471 !== 0);
if ($t472) { break 1; }
$t473 = F428::run($l9);
$t474 = (($t473 & 1) === 0);
if ($t474) { break 2; }
} while (false);
F429::run($l17, 0);
$t475 = __loadI64($l19 + 5216);
$l25 = $t475;
$t476 = (((int)(($l25 === 0))) === 0);
if ($t476) { break 2; }
$t477 = __loadI32($l19 + 5208);
$t478 = __loadI64($l19 + 5224);
F417::run($t477, 0, $t478);
__storeI64($l105 + 16, 0);
__storeI64($l105 + 8, 0);
__storeI64($l105, 0);
$l23 = ($l19 + 3440) & 0xFFFFFFFF;
break 3;
} while (false);
$t479 = __loadI32($l19 + 4864);
$t480 = __loadI64($l19 + 4880);
F430::run($t479, 0, $t480);
__storeI64($l49 + 16, 0);
__storeI64($l49 + 8, 0);
__storeI64($l49, 0);
$t481 = __loadI32($l19 + 4888);
$t482 = __loadI64($l19 + 4896);
$t483 = __loadI64($l19 + 4904);
F431::run($t481, $t482, $t483);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
$t484 = __loadI32($l19 + 5160);
$t485 = __loadI64($l19 + 5168);
$t486 = __loadI64($l19 + 5176);
F417::run($t484, $t485, $t486);
__storeI64($l31 + 16, 0);
__storeI64($l31 + 8, 0);
__storeI64($l31, 0);
$t487 = __loadI32($l19 + 5208);
$t488 = __loadI64($l19 + 5216);
$t489 = __loadI64($l19 + 5224);
F417::run($t487, $t488, $t489);
__storeI64($l105 + 16, 0);
__storeI64($l105 + 8, 0);
__storeI64($l105, 0);
$t490 = __loadI32($l19 + 5232);
$t491 = __loadI64($l19 + 5240);
$t492 = __loadI64($l19 + 5248);
F404::run($t490, $t491, $t492);
__storeI64($l36 + 16, 0);
__storeI64($l36 + 8, 0);
__storeI64($l36, 0);
$t493 = (($l27 & 1) === 0);
if ($t493) { break 3; }
$t494 = (($l2 & 1) === 0);
if ($t494) { break 3; }
F429::run($l17, 0);
F432::run(($l19 + 5488) & 0xFFFFFFFF, ($l19 + 3464) & 0xFFFFFFFF, $l17, $l11);
break 3;
} while (false);
$t495 = __loadI32($l19 + 5464);
$t496 = __loadI64($l19 + 5472);
$l26 = $t496;
$t497 = __loadI32($l19 + 5208);
F433::run(($l19 + 3440) & 0xFFFFFFFF, (($l26 === 0)) ? 437376 : $t495, $l26, $t497, $l25);
$t498 = __loadI32($l19 + 5208);
$t499 = __loadI64($l19 + 5216);
$t500 = __loadI64($l19 + 5224);
F417::run($t498, $t499, $t500);
$l23 = $l105;
} while (false);
__storeI64($l23 + 16, 0);
__storeI64($l23 + 8, 0);
__storeI64($l23, 0);
$t501 = __loadI64($l19 + 6384);
__storeI64($l19 + 3432, $t501);
$t502 = __loadI64($l19 + 6360);
__storeI64($l19 + 3424, $t502);
$t503 = __loadI64($l19 + 6336);
__storeI64($l19 + 3416, $t503);
$t504 = __loadI64($l19 + 6312);
__storeI64($l19 + 3408, $t504);
$t505 = __loadI64($l19 + 6464);
__storeI64($l19 + 3400, $t505);
$t506 = __loadI64($l19 + 6456);
__storeI64($l19 + 3392, $t506);
$t507 = __loadI64($l19 + 6448);
__storeI64($l19 + 3384, $t507);
$t508 = __loadI328U($l18);
$l23 = $t508;
__storeI328($l18, 0);
$t509 = __loadI64($l19 + 6864);
$l32 = $t509;
do {
$t510 = ($l23 === 0);
if ($t510) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 2480) & 0xFFFFFFFF, $l65, 904);
$l33 = ($l43 << (32 & 63)) | 1;
$l24 = 0;
$t511 = __loadI64($l19 + 4872);
$l3 = $t511;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t512 = ($l24 === $l3);
if ($t512) { break 1; }
$t513 = __loadI32($l19 + 4864);
$l23 = ($t513 + (__mul32((($l24 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t514 = __loadI32($l23 + 224);
$t515 = __loadI64($l23 + 232);
$l25 = $t515;
F434::run(($l19 + 14160) & 0xFFFFFFFF, (($l25 === 0)) ? 437376 : $t514, $l25);
do {
$t516 = __loadI328U($l19 + 2440);
$t517 = ($t516 !== 1);
if ($t517) { break 1; }
F424::run(($l19 + 2440) & 0xFFFFFFFF);
} while (false);
$l24 = __add64($l24, 1);
__copy($__bloodpdfEngineM, ($l19 + 2440) & 0xFFFFFFFF, ($l19 + 14160) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l19 + 1384) & 0xFFFFFFFF, ($l19 + 2440) & 0xFFFFFFFF, 40);
F435::run(($l19 + 1384) & 0xFFFFFFFF, ($l19 + 2440) & 0xFFFFFFFF);
$t518 = __loadI328U($l19 + 1384);
$t519 = ($t518 === 0);
if ($t519) { continue 3; }
$t520 = __loadI64($l4);
$l25 = $t520;
__storeI64($l4, 0);
$t521 = __loadI64($l4 + 8);
$l26 = $t521;
__storeI64($l4 + 8, 0);
$t522 = __loadI64($l4 + 16);
$l20 = $t522;
__storeI64($l4 + 16, 0);
__storeI64($l19 + 2432, $l20);
__storeI64($l19 + 2424, $l26);
__storeI64($l19 + 2416, $l25);
$t523 = __loadI328U($l19 + 2472);
$t524 = __loadI32($l19 + 5440);
$t525 = __loadI64($l19 + 5448);
$l25 = $t525;
$t526 = __loadI32($l19 + 5232);
$t527 = __loadI64($l19 + 5240);
$l26 = $t527;
$t528 = __loadI32($l19 + 5256);
$t529 = __loadI64($l19 + 5264);
$l20 = $t529;
$t530 = F436::run(($l19 + 2416) & 0xFFFFFFFF, $t523, (($l25 === 0)) ? 437376 : $t524, $l25, (($l26 === 0)) ? 437376 : $t526, $l26, (($l20 === 0)) ? 437376 : $t528, $l20);
$l25 = $t530;
do {
$t531 = __loadI64($l19 + 2432);
$t532 = ($t531 < 1);
if ($t532) { break 1; }
F61::run(($l19 + 2416) & 0xFFFFFFFF);
} while (false);
$t533 = (($l25 & 255) !== 1);
if ($t533) { continue 3; }
$l20 = __shru64($l25, 32);
$l2 = ($l20 & 0xFFFFFFFF);
$l27 = 0;
__fill($__bloodpdfEngineM, ($l19 + 14160) & 0xFFFFFFFF, 0, 3304);
$t534 = __loadI32($l19 + 3344);
$l23 = ($t534 + 48) & 0xFFFFFFFF;
$l25 = 0;
$t535 = __loadI64($l19 + 3352);
$l26 = $t535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t536 = ($l26 === $l25);
if ($t536) { continue 4; }
do {
$t537 = __loadI32($l23);
$t538 = ($t537 === $l2);
if ($t538) { break 1; }
$l23 = ($l23 + 72) & 0xFFFFFFFF;
$l27 = ($l27 + 1) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
continue 2;
} while (false);
break;
}
__copy($__bloodpdfEngineM, ($l19 + 7944) & 0xFFFFFFFF, $l53, 312);
__fill($__bloodpdfEngineM, $l53, 0, 308);
$t539 = __loadI64($l99 + 16);
__storeI64($l103 + 16, $t539);
$t540 = __loadI64($l99 + 8);
__storeI64($l103 + 8, $t540);
$t541 = __loadI64($l99);
__storeI64($l103, $t541);
__storeI64($l99, 0);
__storeI64($l99 + 8, 0);
__storeI64($l99 + 16, 0);
__copy($__bloodpdfEngineM, $l102, $l98, 128);
__fill($__bloodpdfEngineM, $l98, 0, 128);
__copy($__bloodpdfEngineM, $l101, $l97, 128);
__fill($__bloodpdfEngineM, $l97, 0, 128);
__fill($__bloodpdfEngineM, $l100, 0, 641);
F437::run(($l19 + 13160) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 20680) & 0xFFFFFFFF, ($l19 + 2480) & 0xFFFFFFFF, 272);
__copy($__bloodpdfEngineM, ($l19 + 2480) & 0xFFFFFFFF, ($l19 + 13160) & 0xFFFFFFFF, 272);
__fill($__bloodpdfEngineM, ($l19 + 13160) & 0xFFFFFFFF, 0, 80);
__storeI64($l19 + 13248, 4194304);
__storeI64($l19 + 13240, 32);
$t542 = __loadF64($l19 + 3368);
$t543 = __loadF64($l19 + 3376);
F438::run(($l19 + 14160) & 0xFFFFFFFF, ($l19 + 20680) & 0xFFFFFFFF, ($l19 + 7944) & 0xFFFFFFFF, ($l19 + 13160) & 0xFFFFFFFF, $t542, $t543);
__copy($__bloodpdfEngineM, ($l19 + 13160) & 0xFFFFFFFF, $l54, 176);
__fill($__bloodpdfEngineM, $l54, 0, 176);
F409::run($l96);
__copy($__bloodpdfEngineM, $l96, ($l19 + 13160) & 0xFFFFFFFF, 176);
F410::run(($l19 + 13160) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 20680) & 0xFFFFFFFF, $l46, 248);
__copy($__bloodpdfEngineM, $l46, ($l19 + 13160) & 0xFFFFFFFF, 248);
F411::run($l95);
__copy($__bloodpdfEngineM, $l95, ($l19 + 20680) & 0xFFFFFFFF, 248);
$t544 = __loadI64($l16);
$l26 = $t544;
__storeI64($l16, 0);
$t545 = __loadI64($l16 + 8);
$l30 = $t545;
__storeI64($l16 + 8, 0);
$t546 = __loadI64($l16 + 16);
$l44 = $t546;
__storeI64($l16 + 16, 0);
__storeI64($l19 + 13176, $l44);
__storeI64($l19 + 13168, $l30);
__storeI64($l19 + 13160, $l26);
$t547 = __loadI32($l19 + 16968);
$t548 = __loadI64($l19 + 16976);
$t549 = __loadI64($l19 + 16984);
F412::run($t547, $t548, $t549);
$t550 = __loadI64($l19 + 13176);
__storeI64($l94 + 16, $t550);
$t551 = __loadI64($l19 + 13168);
__storeI64($l94 + 8, $t551);
$t552 = __loadI64($l19 + 13160);
__storeI64($l94, $t552);
$t553 = __loadI64($l93);
$l26 = $t553;
__storeI64($l93, 0);
$t554 = __loadI64($l93 + 8);
$l30 = $t554;
__storeI64($l93 + 8, 0);
$t555 = __loadI64($l93 + 16);
$l44 = $t555;
__storeI64($l93 + 16, 0);
__storeI64($l19 + 13176, $l44);
__storeI64($l19 + 13168, $l30);
__storeI64($l19 + 13160, $l26);
$t556 = __loadI32($l19 + 17016);
$t557 = __loadI64($l19 + 17024);
$t558 = __loadI64($l19 + 17032);
F439::run($t556, $t557, $t558);
$t559 = __loadI64($l19 + 13176);
__storeI64($l92 + 16, $t559);
$t560 = __loadI64($l19 + 13168);
__storeI64($l92 + 8, $t560);
$t561 = __loadI64($l19 + 13160);
__storeI64($l92, $t561);
__copy($__bloodpdfEngineM, ($l19 + 13160) & 0xFFFFFFFF, $l91, 128);
__fill($__bloodpdfEngineM, $l91, 0, 128);
F440::run($l90);
__copy($__bloodpdfEngineM, $l90, ($l19 + 13160) & 0xFFFFFFFF, 128);
$t562 = __loadI64($l89 + 24);
__storeI64($l88 + 24, $t562);
$t563 = __loadI64($l89 + 16);
__storeI64($l88 + 16, $t563);
$t564 = __loadI64($l89 + 8);
__storeI64($l88 + 8, $t564);
$t565 = __loadI64($l89);
__storeI64($l88, $t565);
__copy($__bloodpdfEngineM, ($l19 + 20552) & 0xFFFFFFFF, $l87, 128);
F441::run(($l19 + 20552) & 0xFFFFFFFF);
F440::run($l86);
__copy($__bloodpdfEngineM, $l86, ($l19 + 20552) & 0xFFFFFFFF, 128);
$t566 = __loadI64($l19 + 3352);
$t567 = __ltu64($l25, $t566);
if ($t567) { break 2; }
F41::run(595353755, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l104, ($l19 + 2480) & 0xFFFFFFFF, 904);
__storeI328($l18, 1);
__copy($__bloodpdfEngineM, $l66, ($l19 + 473) & 0xFFFFFFFF, 911);
break 3;
} while (false);
$t568 = __loadI32($l19 + 3344);
$l23 = ($t568 + (__mul32($l27, 72))) & 0xFFFFFFFF;
$t569 = __loadI64($l23 + 24);
__storeI64($l19 + 20528, $t569);
$t570 = __loadI64($l23 + 32);
__storeI64($l19 + 20536, $t570);
$t571 = __loadI64($l23 + 40);
__storeI64($l19 + 20544, $t571);
F442::run(($l19 + 20528) & 0xFFFFFFFF);
$t572 = __loadI32($l19 + 17160);
$t573 = __loadI64($l19 + 17168);
$t574 = __loadI64($l19 + 17176);
F443::run($t572, $t573, $t574);
$t575 = __loadI64($l19 + 20544);
__storeI64($l85 + 16, $t575);
$t576 = __loadI64($l19 + 20536);
__storeI64($l85 + 8, $t576);
$t577 = __loadI64($l19 + 20528);
__storeI64($l85, $t577);
$t578 = __loadI32($l23 + 60);
__storeI32($l19 + 17404, $t578);
$t579 = __loadI32($l23 + 64);
__storeI32($l19 + 17408, $t579);
__storeI64($l19 + 17388, $l33);
__storeI32($l19 + 17396, $l62);
$t580 = __loadI32($l23 + 52);
$t581 = __loadI32($l23 + 56);
F166::run(($l19 + 20952) & 0xFFFFFFFF, ($l19 + 14160) & 0xFFFFFFFF, $l11, $t580, $t581, $l23);
do {
$t582 = __loadI328U($l19 + 15368);
$t583 = ($t582 !== 1);
if ($t583) { break 1; }
F444::run($l84);
} while (false);
__fill($__bloodpdfEngineM, $l84, 0, 128);
$t584 = __loadI32($l19 + 16992);
$t585 = __loadI64($l19 + 17000);
$t586 = __loadI64($l19 + 17008);
F445::run($t584, $t585, $t586);
__storeI64($l83 + 16, 0);
__storeI64($l83 + 8, 0);
__storeI64($l83, 0);
$t587 = __loadI32($l19 + 17040);
$t588 = __loadI64($l19 + 17048);
$t589 = __loadI64($l19 + 17056);
F142::run($t587, $t588, $t589);
__storeI64($l82 + 16, 0);
__storeI64($l82 + 8, 0);
__storeI64($l82, 0);
$t590 = __loadI32($l19 + 17064);
$t591 = __loadI64($l19 + 17072);
$t592 = __loadI64($l19 + 17080);
F446::run($t590, $t591, $t592);
__storeI64($l81 + 16, 0);
__storeI64($l81 + 8, 0);
__storeI64($l81, 0);
$t593 = __loadI32($l19 + 17088);
$t594 = __loadI64($l19 + 17096);
$t595 = __loadI64($l19 + 17104);
F446::run($t593, $t594, $t595);
__storeI64($l80 + 16, 0);
__storeI64($l80 + 8, 0);
__storeI64($l80, 0);
do {
$t596 = __loadI64($l19 + 17128);
$t597 = ($t596 === 0);
if ($t597) { break 1; }
$t598 = __loadI6432U($l19 + 17112);
F70::run($t598);
} while (false);
__storeI64($l79 + 16, 0);
__storeI64($l79 + 8, 0);
__storeI64($l79, 0);
do {
$t599 = __loadI64($l19 + 17152);
$t600 = ($t599 === 0);
if ($t600) { break 1; }
$t601 = __loadI6432U($l19 + 17136);
F70::run($t601);
} while (false);
__storeI64($l78 + 16, 0);
__storeI64($l78 + 8, 0);
__storeI64($l78, 0);
$t602 = __loadI32($l19 + 17160);
$t603 = __loadI64($l19 + 17168);
$t604 = __loadI64($l19 + 17176);
F443::run($t602, $t603, $t604);
__storeI64($l85 + 16, 0);
__storeI64($l85 + 8, 0);
__storeI64($l85, 0);
$t605 = __loadI32($l19 + 17184);
$t606 = __loadI64($l19 + 17192);
$t607 = __loadI64($l19 + 17200);
F447::run($t605, $t606, $t607);
__storeI64($l77 + 16, 0);
__storeI64($l77 + 8, 0);
__storeI64($l77, 0);
$t608 = __loadI32($l19 + 17208);
$t609 = __loadI64($l19 + 17216);
$t610 = __loadI64($l19 + 17224);
F69::run($t608, $t609, $t610);
__storeI64($l76 + 16, 0);
__storeI64($l76 + 8, 0);
__storeI64($l76, 0);
$t611 = __loadI32($l19 + 17232);
$t612 = __loadI64($l19 + 17240);
$t613 = __loadI64($l19 + 17248);
F448::run($t611, $t612, $t613);
__storeI64($l75 + 16, 0);
__storeI64($l75 + 8, 0);
__storeI64($l75, 0);
do {
$t614 = __loadI64($l19 + 17272);
$t615 = ($t614 === 0);
if ($t615) { break 1; }
$t616 = __loadI6432U($l19 + 17256);
F70::run($t616);
} while (false);
__storeI64($l74 + 16, 0);
__storeI64($l74 + 8, 0);
__storeI64($l74, 0);
$t617 = __loadI32($l19 + 17280);
$t618 = __loadI64($l19 + 17288);
$t619 = __loadI64($l19 + 17296);
F375::run($t617, $t618, $t619);
__storeI64($l73 + 16, 0);
__storeI64($l73 + 8, 0);
__storeI64($l73, 0);
$t620 = __loadI32($l19 + 17304);
$t621 = __loadI64($l19 + 17312);
$t622 = __loadI64($l19 + 17320);
F373::run($t620, $t621, $t622);
__storeI64($l72 + 16, 0);
__storeI64($l72 + 8, 0);
__storeI64($l72, 0);
$t623 = __loadI32($l19 + 17328);
$t624 = __loadI64($l19 + 17336);
$t625 = __loadI64($l19 + 17344);
F449::run($t623, $t624, $t625);
__storeI64($l71 + 16, 0);
__storeI64($l71 + 8, 0);
__storeI64($l71, 0);
__copy($__bloodpdfEngineM, ($l19 + 20256) & 0xFFFFFFFF, $l70, 272);
__fill($__bloodpdfEngineM, $l70, 0, 272);
F450::run(($l19 + 2480) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 2480) & 0xFFFFFFFF, ($l19 + 20256) & 0xFFFFFFFF, 272);
$t626 = __loadI64($l69);
$l25 = $t626;
__storeI64($l69, 0);
$t627 = __loadI64($l69 + 8);
$l26 = $t627;
__storeI64($l69 + 8, 0);
$t628 = __loadI64($l69 + 16);
$l30 = $t628;
__storeI64($l69 + 16, 0);
__storeI64($l19 + 20248, $l30);
__storeI64($l19 + 20240, $l26);
__storeI64($l19 + 20232, $l25);
do {
$t629 = __loadI64($l19 + 3312);
$t630 = ($t629 === 0);
if ($t630) { break 1; }
$t631 = __loadI6432U($l19 + 3296);
F70::run($t631);
} while (false);
$t632 = __loadI64($l19 + 20248);
__storeI64($l99 + 16, $t632);
$t633 = __loadI64($l19 + 20240);
__storeI64($l99 + 8, $t633);
$t634 = __loadI64($l19 + 20232);
__storeI64($l99, $t634);
__copy($__bloodpdfEngineM, ($l19 + 20104) & 0xFFFFFFFF, $l68, 128);
__fill($__bloodpdfEngineM, $l68, 0, 128);
F451::run($l98);
__copy($__bloodpdfEngineM, $l98, ($l19 + 20104) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l19 + 19976) & 0xFFFFFFFF, $l67, 128);
__fill($__bloodpdfEngineM, $l67, 0, 128);
F451::run($l97);
__copy($__bloodpdfEngineM, $l97, ($l19 + 19976) & 0xFFFFFFFF, 128);
$t635 = __loadI64($l92);
$l25 = $t635;
__storeI64($l92, 0);
$t636 = __loadI64($l92 + 8);
$l26 = $t636;
__storeI64($l92 + 8, 0);
$t637 = __loadI64($l92 + 16);
$l30 = $t637;
__storeI64($l92 + 16, 0);
__storeI64($l19 + 19968, $l30);
__storeI64($l19 + 19960, $l26);
__storeI64($l19 + 19952, $l25);
$t638 = __loadI32($l19 + 3320);
$t639 = __loadI64($l19 + 3328);
$t640 = __loadI64($l19 + 3336);
F439::run($t638, $t639, $t640);
$t641 = __loadI64($l19 + 19968);
__storeI64($l93 + 16, $t641);
$t642 = __loadI64($l19 + 19960);
__storeI64($l93 + 8, $t642);
$t643 = __loadI64($l19 + 19952);
__storeI64($l93, $t643);
__copy($__bloodpdfEngineM, ($l19 + 19824) & 0xFFFFFFFF, $l90, 128);
__fill($__bloodpdfEngineM, $l90, 0, 128);
F440::run($l91);
__copy($__bloodpdfEngineM, $l91, ($l19 + 19824) & 0xFFFFFFFF, 128);
__copy($__bloodpdfEngineM, ($l19 + 7040) & 0xFFFFFFFF, ($l19 + 14160) & 0xFFFFFFFF, 312);
__fill($__bloodpdfEngineM, ($l19 + 14160) & 0xFFFFFFFF, 0, 312);
F407::run($l53);
__copy($__bloodpdfEngineM, $l53, ($l19 + 7040) & 0xFFFFFFFF, 312);
__copy($__bloodpdfEngineM, ($l19 + 19648) & 0xFFFFFFFF, $l96, 176);
__fill($__bloodpdfEngineM, $l96, 0, 176);
F409::run($l54);
__copy($__bloodpdfEngineM, $l54, ($l19 + 19648) & 0xFFFFFFFF, 176);
__copy($__bloodpdfEngineM, ($l19 + 19400) & 0xFFFFFFFF, $l95, 248);
__fill($__bloodpdfEngineM, $l95, 0, 248);
F411::run($l46);
__copy($__bloodpdfEngineM, $l46, ($l19 + 19400) & 0xFFFFFFFF, 248);
$t644 = __loadI64($l94);
$l25 = $t644;
__storeI64($l94, 0);
$t645 = __loadI64($l94 + 8);
$l26 = $t645;
__storeI64($l94 + 8, 0);
$t646 = __loadI64($l94 + 16);
$l30 = $t646;
__storeI64($l94 + 16, 0);
__storeI64($l19 + 19392, $l30);
__storeI64($l19 + 19384, $l26);
__storeI64($l19 + 19376, $l25);
F412::run(0, 0, 0);
$t647 = __loadI64($l19 + 19392);
__storeI64($l16 + 16, $t647);
$t648 = __loadI64($l19 + 19384);
__storeI64($l16 + 8, $t648);
$t649 = __loadI64($l19 + 19376);
__storeI64($l16, $t649);
__copy($__bloodpdfEngineM, ($l19 + 2312) & 0xFFFFFFFF, ($l19 + 20952) & 0xFFFFFFFF, 104);
F452::run(($l19 + 14160) & 0xFFFFFFFF);
do {
$t650 = __loadI64($l19 + 6936);
$l25 = $t650;
$t651 = __ltu64($l20, $l25);
if ($t651) { break 1; }
F41::run(1653077028, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t652 = __loadI32($l19 + 6928);
$l23 = $t652;
do {
$t653 = __loadI64($l19 + 6944);
$t654 = ($t653 !== 0);
if ($t654) { break 1; }
__storeI64($l19 + 6968, 0);
__storeI64($l19 + 6984, 0);
__storeI64($l19 + 6976, $l25);
__storeI32($l19 + 6968, $l23);
F453::run(($l19 + 6968) & 0xFFFFFFFF, $l25, $l25);
__storeI64($l19 + 6928, 0);
$t655 = __loadI32($l19 + 6968);
$l23 = $t655;
__storeI32($l19 + 6928, $l23);
$t656 = __loadI64($l19 + 6984);
__storeI64($l19 + 6944, $t656);
$t657 = __loadI64($l19 + 6976);
__storeI64($l19 + 6936, $t657);
} while (false);
$l23 = ($l23 + (__mul32($l2, 136))) & 0xFFFFFFFF;
$t658 = __loadI32((($l23 + 32) & 0xFFFFFFFF));
$t659 = __loadI64((($l23 + 40) & 0xFFFFFFFF));
$t660 = __loadI64((($l23 + 48) & 0xFFFFFFFF));
F141::run($t658, $t659, $t660);
__copy($__bloodpdfEngineM, $l23, ($l19 + 2312) & 0xFFFFFFFF, 104);
continue 1;
}
} while (false);
$l23 = ($l43 & 0xFFFFFFFF);
$t661 = __loadF64($l19 + 5408);
$l40 = $t661;
$t662 = __loadF64($l19 + 5400);
$l48 = $t662;
$t663 = __loadF64($l19 + 5376);
$l37 = $t663;
$t664 = __loadF64($l19 + 5368);
$l47 = $t664;
do {
do {
$t665 = __loadI64($l19 + 3448);
$l25 = $t665;
$t666 = ($l25 !== 0);
if ($t666) { break 1; }
$t667 = __loadI32($l19 + 5464);
$t668 = __loadI64($l19 + 5472);
$l26 = $t668;
$l27 = (($l26 === 0)) ? 437376 : $t667;
$t669 = __loadI32($l19 + 3440);
$l2 = $t669;
break 2;
} while (false);
$t670 = __loadI32($l19 + 3440);
$l2 = $t670;
$l27 = $l2;
$l26 = $l25;
} while (false);
$t671 = __loadI32($l19 + 5160);
$t672 = __loadI64($l19 + 5168);
$l24 = $t672;
$t673 = __loadI32($l19 + 5184);
$t674 = __loadI64($l19 + 5192);
$l20 = $t674;
$t675 = __loadI32($l19 + 6928);
$t676 = __loadI64($l19 + 6936);
$l3 = $t676;
$t677 = __loadI32($l19 + 5440);
$t678 = __loadI64($l19 + 5448);
$l33 = $t678;
$t679 = __loadI32($l19 + 5232);
$t680 = __loadI64($l19 + 5240);
$l30 = $t680;
$t681 = __loadI32($l19 + 5256);
$t682 = __loadI64($l19 + 5264);
$l44 = $t682;
F454::run($l17, ($l19 + 4544) & 0xFFFFFFFF, $l47, $l37, $l48, $l40, $l23, $l62, $l10, $l27, $l26, (($l24 === 0)) ? 437376 : $t671, $l24, (($l20 === 0)) ? 437376 : $t673, $l20, $l11, $l12, $l13, (($l3 === 0)) ? 437376 : $t675, $l3, (($l33 === 0)) ? 437376 : $t677, $l33, (($l30 === 0)) ? 437376 : $t679, $l30, (($l44 === 0)) ? 437376 : $t681, $l44, $l53, $l54, $l46, $l16);
$t683 = __loadI64($l19 + 3456);
F417::run($l2, $l25, $t683);
$t684 = __loadI32($l19 + 5160);
$t685 = __loadI64($l19 + 5168);
$t686 = __loadI64($l19 + 5176);
F417::run($t684, $t685, $t686);
$l25 = 0;
__storeI64($l31 + 16, 0);
__storeI64($l31 + 8, 0);
__storeI64($l31, 0);
$t687 = __loadI32($l19 + 5232);
$t688 = __loadI64($l19 + 5240);
$t689 = __loadI64($l19 + 5248);
F404::run($t687, $t688, $t689);
__storeI64($l36 + 16, 0);
__storeI64($l36 + 8, 0);
__storeI64($l36, 0);
F351::run($l46, ($l19 + 3384) & 0xFFFFFFFF);
F352::run($l16, $l32);
__storeI64($l19 + 2304, 0);
__storeI64($l19 + 2296, 0);
__storeI64($l19 + 2288, 0);
F455::run($l14, ($l19 + 4544) & 0xFFFFFFFF, $l23, $l62, $l56, $l11, $l17, ($l19 + 2288) & 0xFFFFFFFF);
$t690 = __loadI32($l19 + 4864);
$t691 = __loadI64($l19 + 4872);
$t692 = __loadI64($l19 + 4880);
F430::run($t690, $t691, $t692);
__storeI64($l49 + 16, 0);
__storeI64($l49 + 8, 0);
__storeI64($l49, 0);
$t693 = __loadI32($l19 + 4888);
$t694 = __loadI64($l19 + 4896);
$t695 = __loadI64($l19 + 4904);
F431::run($t693, $t694, $t695);
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
$t696 = __loadI64($l19 + 3568);
$l30 = $t696;
$l27 = __mul32((($l30 & 0xFFFFFFFF)), 72);
$t697 = __loadI64($l19 + 3576);
$l33 = $t697;
$t698 = __loadI64($l19 + 2304);
$l32 = $t698;
$t699 = __loadI64($l19 + 2296);
$l3 = $t699;
$t700 = __loadI32($l19 + 2288);
$l21 = $t700;
$l2 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = __add64($l30, $l25);
$t701 = ($l3 === $l25);
if ($t701) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 2224) & 0xFFFFFFFF, $l2, 64);
do {
$t702 = ($l32 !== 0);
if ($t702) { break 1; }
F179::run($l28);
} while (false);
$t703 = __loadI32($l19 + 3560);
$l23 = $t703;
do {
$t704 = __ltu64($l26, $l33);
if ($t704) { break 1; }
F68::run(($l19 + 32) & 0xFFFFFFFF, $l23, $l26, $l33, 72, 3306154057);
__storeI64($l19 + 3560, 0);
$t705 = __loadI32($l19 + 32);
$l23 = $t705;
__storeI32($l19 + 3560, $l23);
$t706 = __loadI64($l19 + 40);
$l33 = $t706;
} while (false);
$l23 = ($l23 + $l27) & 0xFFFFFFFF;
$t707 = __loadI64($l19 + 2248);
__storeI64($l23 + 24, $t707);
$t708 = __loadI64($l19 + 2240);
__storeI64($l23 + 16, $t708);
$t709 = __loadI64($l19 + 2232);
__storeI64($l23 + 8, $t709);
$t710 = __loadI64($l19 + 2224);
__storeI64($l23, $t710);
$t711 = __loadI64($l28);
$l26 = $t711;
__storeI64($l28, 0);
$t712 = __loadI64($l28 + 8);
$l24 = $t712;
__storeI64($l28 + 8, 0);
$t713 = __loadI64($l28 + 16);
$l20 = $t713;
__storeI64($l28 + 16, 0);
__storeI64((($l23 + 40) & 0xFFFFFFFF), $l26);
__storeI64((($l23 + 48) & 0xFFFFFFFF), $l24);
__storeI64((($l23 + 56) & 0xFFFFFFFF), $l20);
__storeI328((($l23 + 32) & 0xFFFFFFFF), 0);
__storeI32((($l23 + 64) & 0xFFFFFFFF), 0);
$l25 = __add64($l25, 1);
$l2 = ($l2 + 64) & 0xFFFFFFFF;
$l27 = ($l27 + 72) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t714 = __loadI64(0 + 437080);
$l25 = $t714;
$l24 = $l25 & 4294967295;
__storeI64(0 + 437080, ((($l24 === 4294967295)) ? 4294967295 : (__add64($l24, 1))) | ($l25 & -4294967296));
__storeI64($l19 + 3576, $l33);
__storeI64($l19 + 3568, $l26);
F401::run($l21, ($l21) ? ((($l32 === 0)) ? $l3 : 0) : $l3, $l32);
__storeI6432(0 + 437080, $l25);
do {
$t715 = __loadI328U($l19 + 3620);
$t716 = ($t715 !== 1);
if ($t716) { break 1; }
F432::run(($l19 + 5488) & 0xFFFFFFFF, ($l19 + 3464) & 0xFFFFFFFF, $l17, $l11);
break 2;
} while (false);
$t717 = __loadI32($l19 + 6904);
$l2 = $t717;
$l25 = 0;
__storeI64($l17, 0);
$t718 = __loadI64($l19 + 6912);
$l24 = $t718;
__storeI64($l17 + 8, 0);
$t719 = __loadI64($l19 + 6920);
$l20 = $t719;
__storeI64($l17 + 16, 0);
$t720 = __loadI64($l19 + 3544);
$l32 = $t720;
$l21 = __mul32((($l32 & 0xFFFFFFFF)), 584);
$l23 = 0;
$t721 = __loadI64($l19 + 3552);
$l3 = $t721;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = __add64($l32, $l25);
$t722 = ($l24 === $l25);
if ($t722) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 1640) & 0xFFFFFFFF, ($l2 + $l23) & 0xFFFFFFFF, 584);
do {
$t723 = ($l20 !== 0);
if ($t723) { break 1; }
F456::run(($l19 + 1640) & 0xFFFFFFFF);
} while (false);
$t724 = __loadI32($l19 + 3536);
$l27 = $t724;
do {
$t725 = __ltu64($l26, $l3);
if ($t725) { break 1; }
F68::run(($l19 + 16) & 0xFFFFFFFF, $l27, $l26, $l3, 584, 3306154057);
__storeI64($l19 + 3536, 0);
$t726 = __loadI32($l19 + 16);
$l27 = $t726;
__storeI32($l19 + 3536, $l27);
$t727 = __loadI64($l19 + 24);
$l3 = $t727;
} while (false);
__copy($__bloodpdfEngineM, ((($l27 + $l21) & 0xFFFFFFFF) + $l23) & 0xFFFFFFFF, ($l19 + 1640) & 0xFFFFFFFF, 584);
$l25 = __add64($l25, 1);
$l23 = ($l23 + 584) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t728 = __loadI64(0 + 437080);
$l25 = $t728;
$l32 = $l25 & 4294967295;
__storeI64(0 + 437080, ((($l32 === 4294967295)) ? 4294967295 : (__add64($l32, 1))) | ($l25 & -4294967296));
__storeI64($l19 + 3552, $l3);
__storeI64($l19 + 3544, $l26);
F420::run($l2, ($l2) ? ((($l20 === 0)) ? $l24 : 0) : $l24, $l20);
__storeI6432(0 + 437080, $l25);
} while (false);
$l23 = 0;
$t729 = __loadI64($l19 + 5192);
$l26 = $t729;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t730 = ($l26 === 0);
if ($t730) { break 2; }
$t731 = __loadI32($l19 + 5184);
$l2 = $t731;
$l27 = ($l2 + $l23) & 0xFFFFFFFF;
$t732 = __loadI64((($l27 + 24) & 0xFFFFFFFF));
__storeI64($l19 + 448, $t732);
$t733 = __loadI64((($l27 + 32) & 0xFFFFFFFF));
__storeI64($l19 + 456, $t733);
$t734 = __loadI64((($l27 + 40) & 0xFFFFFFFF));
$l25 = $t734;
__storeI64($l19 + 464, $l25);
do {
do {
$t735 = ($l25 > 0);
if ($t735) { break 1; }
$t736 = ($l25 !== -5764607523034234880);
if ($t736) { break 2; }
} while (false);
F179::run(($l19 + 448) & 0xFFFFFFFF);
$t737 = __loadI64($l19 + 464);
$l25 = $t737;
$t738 = __loadI32($l19 + 5184);
$l2 = $t738;
} while (false);
$t739 = __loadI32($l19 + 448);
$t740 = __loadI32($l19 + 452);
$t741 = __loadI64($l19 + 456);
F457::run(($l19 + 5464) & 0xFFFFFFFF, ($l2 + $l23) & 0xFFFFFFFF, $t739, $t740, $t741, $l25);
$l26 = __add64($l26, -1);
$l23 = ($l23 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t742 = __loadI32($l19 + 5184);
$t743 = __loadI64($l19 + 5192);
$t744 = __loadI64($l19 + 5200);
F417::run($t742, $t743, $t744);
__storeI64($l50 + 16, 0);
__storeI64($l50 + 8, 0);
__storeI64($l50, 0);
$l23 = 0;
$t745 = __loadI64($l19 + 5264);
$l25 = $t745;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t746 = ($l25 === 0);
if ($t746) { break 2; }
$t747 = __loadI32($l19 + 5256);
$l27 = ($t747 + $l23) & 0xFFFFFFFF;
$t748 = __loadI32((($l27 + 24) & 0xFFFFFFFF));
F177::run(($l19 + 5440) & 0xFFFFFFFF, $l27, $t748);
$l25 = __add64($l25, -1);
$l23 = ($l23 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t749 = __loadI32($l19 + 5256);
$t750 = __loadI64($l19 + 5264);
$t751 = __loadI64($l19 + 5272);
F404::run($t749, $t750, $t751);
__storeI64($l35 + 16, 0);
__storeI64($l35 + 8, 0);
__storeI64($l35, 0);
do {
$t752 = __ltu64($l34, $l57);
if ($t752) { break 1; }
F180::run($l19, $l52, $l34, $l57, 160, 3306154057);
$t753 = __loadI32($l19);
$l52 = $t753;
$t754 = __loadI64($l19 + 8);
$l57 = $t754;
} while (false);
__copy($__bloodpdfEngineM, ($l52 + (__mul32($l1, 160))) & 0xFFFFFFFF, ($l19 + 3464) & 0xFFFFFFFF, 160);
$l34 = $l43;
continue 1;
}
}
}
