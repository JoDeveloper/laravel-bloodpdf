<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F768 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0;
$l51 = 0;
$l52 = 0.0;
$l53 = 0;
$l54 = 0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0.0;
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
$l68 = 0.0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0;
$l73 = 0.0;
$l74 = 0;
$l75 = 0;
$l76 = 0.0;
$l77 = 0.0;
$l78 = 0.0;
$l79 = 0.0;
$l80 = 0;
$l81 = 0;
$l82 = 0.0;
$l83 = 0;
$l84 = 0;
$l85 = 0;
$l86 = 0.0;
$l87 = 0.0;
$l88 = 0.0;
$l89 = 0.0;
$l90 = 0.0;
$l91 = 0.0;
$l92 = 0.0;
$l93 = 0;
$l94 = 0;
$l95 = 0;
$l96 = 0;
$l97 = 0;
$l98 = 0;
$l99 = 0.0;
$l100 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 5888) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
__storeI3216($l10 + 968, 0);
__storeI64($l10 + 960, 0);
__storeI64($l10 + 952, 0);
__storeI64($l10 + 944, 0);
__storeI64($l10 + 1084, 0);
__storeI32($l10 + 1080, 309776);
__storeI64($l10 + 1092, 0);
__storeI32($l10 + 1100, 0);
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 3728);
$t3 = __loadI32($l1 + 92);
$l12 = $t3;
$l13 = $l12;
$t4 = __ltu64($l13, $t2);
if ($t4) { break 1; }
F41::run(1903025958, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t5 = __loadI32($l0 + 3720);
$t6 = __loadI328U((($t5 + (__mul32($l12, 2936))) & 0xFFFFFFFF) + 2852);
$t7 = ($t6 + 4294967294) & 0xFFFFFFFF;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 3; } else { break 2; }
} while (false);
$l11 = 0;
F769::run($l0, $l1, $l2, 0, 0.0, $l5, $l6, $l7, $l8, $l9);
break 2;
} while (false);
$t8 = __loadI328U($l1 + 110);
$l14 = $t8;
$l15 = 0;
$l16 = ($l1 + 8) & 0xFFFFFFFF;
$l17 = ($l0 + 3464) & 0xFFFFFFFF;
$t9 = F381::run($l16, $l17, 0);
$l11 = $t9;
$t10 = F382::run($l16, $l17, 0);
$l18 = $t10;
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
$t11 = __loadI64($l0 + 3728);
$t12 = !__ltu64($l13, $t11);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 3720);
$l19 = ($t13 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
$t14 = __loadI32($l19 + 2816);
$l20 = $t14;
$t15 = __loadI32($l19 + 2812);
$l21 = $t15;
$t16 = __loadI328U($l19 + 2899);
$l22 = $t16;
$t17 = __loadI328U($l19 + 2886);
$l23 = $t17;
$t18 = __loadI328U($l19 + 2898);
$l24 = $t18;
do {
$t19 = F279::run($l19);
$t20 = $t19 & 1;
if ($t20) { break 1; }
$t21 = __loadI64((($l19 + 1832) & 0xFFFFFFFF));
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
$t23 = F756::run($l19);
$t24 = $t23 & 1;
if ($t24) { break 1; }
$t25 = __loadI328U($l19 + 2854);
$t26 = $t25;
if ($t26) { break 1; }
$t27 = __loadF64($l19 + 2616);
$t28 = ($t27 < (0.999));
if ($t28) { break 1; }
$l15 = 1;
} while (false);
$l25 = $l11 & 255;
$l26 = $l18 & 255;
$l27 = ($l0 + 4728) & 0xFFFFFFFF;
$t29 = __loadF64($l1 + 32);
$l28 = $t29;
$t30 = F770::run($l19);
$l29 = $t30;
$t31 = __loadI32($l1 + 96);
$l19 = ($l0 + 4304) & 0xFFFFFFFF;
$t32 = F771::run($t31, $l19);
$l30 = $t32;
$t33 = __loadF64($l0 + 5160);
$l31 = $t33;
do {
do {
$t34 = __loadI32($l1 + 100);
$l11 = $t34;
$t35 = ($l11 === 4294967295);
if ($t35) { break 1; }
$t36 = __loadI64($l0 + 4736);
$t37 = !__ltu64($l11, $t36);
if ($t37) { break 1; }
$t38 = __loadI32($l27);
$t39 = __loadF64((($t38 + (__mul32($l11, 672))) & 0xFFFFFFFF) + 616);
$l32 = $t39;
$t40 = ($l32 > (0.5));
if ($t40) { break 2; }
} while (false);
$l32 = $l31;
} while (false);
$t41 = F387::run($l25);
$l33 = $t41;
$t42 = F387::run($l26);
$l34 = $t42;
$t43 = __loadI64($l0 + 3728);
$l35 = $t43;
$t44 = !__ltu64($l13, $l35);
if ($t44) { break 2; }
$l36 = 0;
do {
$t45 = __loadI32($l0 + 3720);
$l18 = $t45;
$t46 = __loadI328U((($l18 + (__mul32($l12, 2936))) & 0xFFFFFFFF) + 2901);
$t47 = $t46;
if ($t47) { break 1; }
do {
$t48 = ($l14 + 4294967295) & 0xFFFFFFFF;
if ($t48 === 0) { break 2; } elseif ($t48 === 1) { break 1; } elseif ($t48 === 2) { break 2; } else { break 1; }
} while (false);
$l36 = ($l35 & 0xFFFFFFFF);
$t49 = __loadI32($l1 + 92);
$l11 = $t49;
$l37 = 0;
$l12 = $l16;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l38 = $l11;
$t50 = ($l38 >= $l36);
if ($t50) { break 8; }
do {
do {
$t51 = ($l37 === 32);
if ($t51) { break 1; }
$t52 = __loadI64((($l12 + 40) & 0xFFFFFFFF));
$l13 = $t52;
$t53 = ($l13 === 0);
if ($t53) { break 1; }
$t54 = __loadI3216U($l12 + 100);
$t55 = $t54;
if ($t55) { break 1; }
$t56 = __loadI32($l12 + 32);
$l12 = $t56;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l13 === 0);
if ($t57) { break 5; }
$t58 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l11 = $t58;
$t59 = ($l11 >= $l36);
if ($t59) { break 12; }
do {
$l39 = ($l18 + (__mul32($l11, 2936))) & 0xFFFFFFFF;
$t60 = __loadI328U($l39 + 2852);
$t61 = (($t60 & 6) === 2);
if ($t61) { break 1; }
$t62 = __loadI328U($l39 + 2901);
$t63 = ($t62 === 0);
if ($t63) { break 4; }
} while (false);
$l13 = __add64($l13, -1);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l12 = ($l18 + (__mul32($l38, 2936))) & 0xFFFFFFFF;
$t64 = __loadI64($l12 + 2248);
$l13 = $t64;
__storeI64($l10 + 4904, $l13);
$t65 = __loadI64($l12 + 2240);
__storeI64($l10 + 4896, $t65);
$t66 = __loadI64($l12 + 2232);
__storeI64($l10 + 4888, $t66);
$l12 = ($l10 + 4888) & 0xFFFFFFFF;
do {
$t67 = ($l13 > 0);
if ($t67) { break 1; }
$t68 = ($l13 !== -5764607523034234880);
if ($t68) { break 6; }
} while (false);
F179::run(($l10 + 4888) & 0xFFFFFFFF);
break 4;
} while (false);
$l37 = ($l37 + 1) & 0xFFFFFFFF;
do {
$t69 = __loadI328U($l12 + 102);
$t70 = ($t69 + 4294967295) & 0xFFFFFFFF;
if ($t70 === 0) { break 1; } elseif ($t70 === 1) { continue 2; } elseif ($t70 === 2) { break 1; } else { continue 2; }
} while (false);
break;
}
$l12 = ($l18 + (__mul32($l38, 2936))) & 0xFFFFFFFF;
$t71 = __loadI64($l12 + 2248);
$l13 = $t71;
__storeI64($l10 + 4904, $l13);
$t72 = __loadI64($l12 + 2240);
__storeI64($l10 + 4896, $t72);
$t73 = __loadI64($l12 + 2232);
__storeI64($l10 + 4888, $t73);
$l12 = ($l10 + 4888) & 0xFFFFFFFF;
do {
$t74 = ($l13 > 0);
if ($t74) { break 1; }
$t75 = ($l13 !== -5764607523034234880);
if ($t75) { break 4; }
} while (false);
F179::run(($l10 + 4888) & 0xFFFFFFFF);
break 2;
} while (false);
$l12 = ($l18 + (__mul32($l38, 2936))) & 0xFFFFFFFF;
$t76 = __loadI64($l12 + 2248);
$l13 = $t76;
__storeI64($l10 + 4904, $l13);
$t77 = __loadI64($l12 + 2240);
__storeI64($l10 + 4896, $t77);
$t78 = __loadI64($l12 + 2232);
__storeI64($l10 + 4888, $t78);
$l12 = ($l10 + 4888) & 0xFFFFFFFF;
do {
$t79 = ($l13 > 0);
if ($t79) { break 1; }
$t80 = ($l13 !== -5764607523034234880);
if ($t80) { break 3; }
} while (false);
F179::run(($l10 + 4888) & 0xFFFFFFFF);
} while (false);
$t81 = __loadI64($l10 + 4904);
$l13 = $t81;
} while (false);
$t82 = __loadI64($l12 + 8);
$l35 = $t82;
__storeI64($l10 + 1088, $l35);
$t83 = __loadI32($l12 + 4);
__storeI32($l10 + 1084, $t83);
$t84 = __loadI32($l12);
$l12 = $t84;
__storeI32($l10 + 1080, $l12);
__storeI64($l10 + 1096, $l13);
$l18 = ($l0 + 4800) & 0xFFFFFFFF;
do {
do {
$l11 = (int)(($l13 < -6917529027641081856));
$l35 = ($l11) ? ((__shru64($l13, 56)) & 31) : $l35;
$t85 = __loadI64($l0 + 4816);
$l13 = $t85;
$t86 = __loadI64($l0 + 4808);
$l39 = (int)(($l13 < -6917529027641081856));
$t87 = ($l35 !== (($l39) ? ((__shru64($l13, 56)) & 31) : $t86));
if ($t87) { break 1; }
$t88 = ($l35 === 0);
if ($t88) { break 2; }
$t89 = __loadI32($l0 + 4800);
$t90 = F20::run(($l11) ? (($l10 + 1080) & 0xFFFFFFFF) : $l12, ($l39) ? $l18 : $t89, ($l35 & 0xFFFFFFFF));
$t91 = ($t90 === 0);
if ($t91) { break 2; }
} while (false);
do {
do {
$t92 = __loadI328U($l0 + 5205);
$t93 = $t92;
if ($t93) { break 1; }
$t94 = __loadI328U($l0 + 5204);
$t95 = $t94;
if ($t95) { break 2; }
} while (false);
$t96 = __loadI32($l0 + 5168);
$l11 = $t96;
F596::run(($l10 + 4888) & 0xFFFFFFFF, ($l0 + 4608) & 0xFFFFFFFF, ($l0 + 3776) & 0xFFFFFFFF, $l11, ($l10 + 1080) & 0xFFFFFFFF, 1, 0);
F772::run(($l10 + 584) & 0xFFFFFFFF, ($l10 + 4888) & 0xFFFFFFFF);
$t97 = __loadI328U($l0 + 4052);
$l12 = $t97;
$t98 = __loadF64($l10 + 592);
$l40 = $t98;
$t99 = __loadF64($l10 + 584);
$l41 = $t99;
__copy($__bloodpdfEngineM, ($l10 + 1104) & 0xFFFFFFFF, ($l10 + 4888) & 0xFFFFFFFF, 568);
F597::run(($l10 + 1672) & 0xFFFFFFFF, $l12, ($l10 + 1104) & 0xFFFFFFFF);
$t100 = __loadI64($l0 + 4760);
$l35 = $t100;
$l42 = $l11;
$t101 = !__ltu64($l42, $l35);
if ($t101) { break 8; }
$t102 = __loadI32($l0 + 4752);
$l12 = $t102;
$l39 = ($l12 + (__mul32($l11, 896))) & 0xFFFFFFFF;
$t103 = __loadF64($l39 + 816);
$l43 = $t103;
$t104 = __loadF64($l39 + 808);
$l44 = $t104;
$t105 = __loadF64($l10 + 2088);
$t106 = __loadI328U($l10 + 2100);
$t107 = F773::run($t105, $t106);
$l31 = $t107;
$t108 = __loadF64($l10 + 2216);
$l45 = $t108;
$t109 = __loadF64($l10 + 2176);
$l46 = $t109;
$t110 = __loadF64($l10 + 2040);
$t111 = __loadI328U($l10 + 2052);
$t112 = F773::run($t110, $t111);
$l47 = $t112;
$t113 = __loadI64($l10 + 1096);
$l13 = $t113;
__storeI64($l10 + 2472, $l13);
$t114 = __loadI64($l10 + 1080);
__storeI64($l10 + 2456, $t114);
$t115 = __loadI64($l10 + 1088);
__storeI64($l10 + 2464, $t115);
$t116 = __loadF64($l10 + 2152);
$l48 = $t116;
$t117 = __loadF64($l10 + 2192);
$l49 = $t117;
do {
do {
$t118 = ($l13 > 0);
if ($t118) { break 1; }
$t119 = ($l13 !== -5764607523034234880);
if ($t119) { break 2; }
} while (false);
F179::run(($l10 + 2456) & 0xFFFFFFFF);
} while (false);
$l31 = $l31 + $l46;
$l46 = $l47 + $l48;
do {
$t120 = __loadI64($l0 + 4768);
$t121 = ($t120 !== 0);
if ($t121) { break 1; }
__storeI64($l10 + 1104, 0);
__storeI64($l10 + 1120, 0);
__storeI64($l10 + 1112, $l35);
__storeI32($l10 + 1104, $l12);
F363::run(($l10 + 1104) & 0xFFFFFFFF, $l35, $l35, 70872843);
$t122 = __loadI32($l10 + 1104);
$l12 = $t122;
__storeI32($l0 + 4752, $l12);
$t123 = __loadI64($l10 + 1112);
__storeI64($l0 + 4760, $t123);
$t124 = __loadI64($l10 + 1120);
__storeI64($l0 + 4768, $t124);
} while (false);
$l31 = $l31 + $l45;
$l45 = $l46 + $l49;
$l39 = __mul32($l11, 896);
$l36 = ($l12 + $l39) & 0xFFFFFFFF;
$l12 = ($l36 + 568) & 0xFFFFFFFF;
do {
$t125 = __loadI64($l36 + 584);
$t126 = ($t125 < 1);
if ($t126) { break 1; }
F61::run($l12);
} while (false);
$t127 = __loadI64($l10 + 2472);
__storeI64($l12 + 16, $t127);
$t128 = __loadI64($l10 + 2464);
__storeI64($l12 + 8, $t128);
$t129 = __loadI64($l10 + 2456);
__storeI64($l12, $t129);
$t130 = __loadI32($l0 + 4752);
$l12 = $t130;
$l39 = ($l12 + $l39) & 0xFFFFFFFF;
__storeF64($l39 + 816, $l45);
__storeF64($l39 + 808, $l31);
$t131 = __loadI64($l0 + 4760);
$l13 = $t131;
$t132 = !__ltu64($l42, $l13);
if ($t132) { break 9; }
$l46 = (\ceil((($l41 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
$t133 = __loadI64($l0 + 4768);
$t134 = ($t133 !== 0);
if ($t134) { break 1; }
__storeI64($l10 + 3392, 0);
__storeI64($l10 + 3408, 0);
__storeI64($l10 + 3400, $l13);
__storeI32($l10 + 3392, $l12);
F363::run(($l10 + 3392) & 0xFFFFFFFF, $l13, $l13, 70872843);
$t135 = __loadI32($l10 + 3392);
$l12 = $t135;
__storeI32($l0 + 4752, $l12);
$t136 = __loadI64($l10 + 3400);
$l13 = $t136;
__storeI64($l0 + 4760, $l13);
$t137 = __loadI64($l10 + 3408);
__storeI64($l0 + 4768, $t137);
} while (false);
__storeF64((($l12 + (__mul32($l11, 896))) & 0xFFFFFFFF) + 824, $l46);
$t138 = !__ltu64($l42, $l13);
if ($t138) { break 10; }
$l46 = (\ceil((($l40 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
$t139 = __loadI64($l0 + 4768);
$t140 = ($t139 !== 0);
if ($t140) { break 1; }
__storeI64($l10 + 3280, 0);
__storeI64($l10 + 3296, 0);
__storeI64($l10 + 3288, $l13);
__storeI32($l10 + 3280, $l12);
F363::run(($l10 + 3280) & 0xFFFFFFFF, $l13, $l13, 70872843);
$t141 = __loadI32($l10 + 3280);
$l12 = $t141;
__storeI32($l0 + 4752, $l12);
$t142 = __loadI64($l10 + 3288);
$l13 = $t142;
__storeI64($l0 + 4760, $l13);
$t143 = __loadI64($l10 + 3296);
__storeI64($l0 + 4768, $t143);
} while (false);
$l39 = __mul32($l11, 896);
__storeF64((($l12 + $l39) & 0xFFFFFFFF) + 832, $l46);
$t144 = !__ltu64($l42, $l13);
if ($t144) { break 11; }
$t145 = __loadF64((($l12 + $l39) & 0xFFFFFFFF) + 848);
$l40 = (\ceil((((__fdiv($l40, $t145)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
do {
$t146 = __loadI64($l0 + 4768);
$t147 = ($t146 !== 0);
if ($t147) { break 1; }
__storeI64($l10 + 3168, 0);
__storeI64($l10 + 3184, 0);
__storeI64($l10 + 3176, $l13);
__storeI32($l10 + 3168, $l12);
F363::run(($l10 + 3168) & 0xFFFFFFFF, $l13, $l13, 70872843);
$t148 = __loadI32($l10 + 3168);
$l12 = $t148;
__storeI32($l0 + 4752, $l12);
$t149 = __loadI64($l10 + 3176);
__storeI64($l0 + 4760, $t149);
$t150 = __loadI64($l10 + 3184);
__storeI64($l0 + 4768, $t150);
} while (false);
$l39 = __mul32($l11, 896);
__storeF64((($l12 + $l39) & 0xFFFFFFFF) + 840, $l40);
$l39 = ($l12 + $l39) & 0xFFFFFFFF;
F486::run($l39);
__copy($__bloodpdfEngineM, $l39, ($l10 + 1672) & 0xFFFFFFFF, 568);
$t151 = __loadI64($l10 + 1096);
$l13 = $t151;
__storeI64($l10 + 2360, $l13);
$t152 = __loadI64($l10 + 1088);
__storeI64($l10 + 2352, $t152);
$t153 = __loadI64($l10 + 1080);
__storeI64($l10 + 2344, $t153);
do {
do {
$t154 = ($l13 > 0);
if ($t154) { break 1; }
$t155 = ($l13 !== -5764607523034234880);
if ($t155) { break 2; }
} while (false);
F179::run(($l10 + 2344) & 0xFFFFFFFF);
} while (false);
do {
$t156 = __loadI64($l0 + 4816);
$t157 = ($t156 < 1);
if ($t157) { break 1; }
F61::run($l18);
$t158 = __loadI32($l0 + 4752);
$l12 = $t158;
} while (false);
$l31 = $l31 - $l44;
$t159 = __loadI64($l10 + 2360);
__storeI64($l18 + 16, $t159);
$t160 = __loadI64($l10 + 2352);
__storeI64($l18 + 8, $t160);
$t161 = __loadI64($l10 + 2344);
__storeI64($l18, $t161);
__storeI32($l0 + 5172, 0);
do {
$l12 = ($l12 + (__mul32($l11, 896))) & 0xFFFFFFFF;
$t162 = __loadI328U($l12 + 563);
$t163 = ($t162 !== 1);
if ($t163) { break 1; }
__storeI32($l0 + 5196, 0);
} while (false);
$l45 = $l45 - $l43;
do {
$t164 = ((\abs($l31)) > (0.01));
if ($t164) { break 1; }
$t165 = (((int)(((\abs($l45)) > (0.01)))) === 0);
if ($t165) { break 3; }
} while (false);
$l36 = ($l0 + 4056) & 0xFFFFFFFF;
$t166 = __loadI64($l12 + 600);
$l50 = $t166;
$l12 = 0;
$l11 = __mul32($l11, 896);
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t167 = ($l50 === $l13);
if ($t167) { break 3; }
$t168 = __loadI64($l0 + 4760);
$l51 = $t168;
$t169 = !__ltu64($l42, $l51);
if ($t169) { break 13; }
$t170 = __loadI32($l0 + 4752);
$l18 = $t170;
$t171 = __loadI64((($l18 + $l11) & 0xFFFFFFFF) + 600);
$l35 = $t171;
$t172 = !__ltu64($l13, $l35);
if ($t172) { break 14; }
do {
$t173 = __loadI64($l0 + 4768);
$t174 = ($t173 !== 0);
if ($t174) { break 1; }
__storeI64($l10 + 2848, 0);
__storeI64($l10 + 2864, 0);
__storeI64($l10 + 2856, $l51);
__storeI32($l10 + 2848, $l18);
F363::run(($l10 + 2848) & 0xFFFFFFFF, $l51, $l51, 70872843);
$t175 = __loadI32($l10 + 2848);
$l18 = $t175;
__storeI32($l0 + 4752, $l18);
$t176 = __loadI64($l10 + 2856);
__storeI64($l0 + 4760, $t176);
$t177 = __loadI64($l10 + 2864);
__storeI64($l0 + 4768, $t177);
$t178 = __loadI64((($l18 + $l11) & 0xFFFFFFFF) + 600);
$l35 = $t178;
} while (false);
$t179 = !__ltu64($l13, $l35);
if ($t179) { break 15; }
$l18 = ($l18 + $l11) & 0xFFFFFFFF;
$t180 = __loadI32($l18 + 592);
$l39 = $t180;
do {
$t181 = __loadI64($l18 + 608);
$t182 = ($t181 !== 0);
if ($t182) { break 1; }
__storeI64($l10 + 2568, 0);
__storeI64($l10 + 2584, 0);
__storeI64($l10 + 2576, $l35);
__storeI32($l10 + 2568, $l39);
F353::run(($l10 + 2568) & 0xFFFFFFFF, $l35, $l35, 70872843);
$t183 = __loadI32($l10 + 2568);
$l39 = $t183;
__storeI32($l18 + 592, $l39);
$t184 = __loadI64($l10 + 2576);
__storeI64($l18 + 600, $t184);
$t185 = __loadI64($l10 + 2584);
__storeI64($l18 + 608, $t185);
} while (false);
F360::run(($l39 + $l12) & 0xFFFFFFFF, $l31, $l45, $l36, $l27);
$l13 = __add64($l13, 1);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F757::run($l0, ($l10 + 1080) & 0xFFFFFFFF);
__storeI328($l0 + 5206, 1);
} while (false);
$l36 = 1;
} while (false);
F553::run($l0, $l25);
do {
$t186 = __loadI32($l3);
$t187 = __loadI64($l3 + 8);
$l42 = $t187;
$l37 = (($l42 === 0)) ? 437376 : $t186;
$t188 = F774::run($l0, $l1, $l37, $l42, $l4, $l7, $l8, $l9);
$t189 = (($t188 & 1) === 0);
if ($t189) { break 1; }
$t190 = __loadI328U($l1);
$t191 = (($t190 & 255) === 0);
if ($t191) { break 1; }
$t192 = __loadI64($l0 + 4760);
$t193 = __loadI32($l0 + 5168);
$l12 = $t193;
$t194 = !__ltu64($l12, $t192);
if ($t194) { break 13; }
$t195 = __loadI32($l0 + 4752);
$t196 = __loadF64((($t195 + (__mul32($l12, 896))) & 0xFFFFFFFF) + 824);
$l30 = $t196;
do {
do {
$t197 = __loadI32($l1 + 100);
$l12 = $t197;
$t198 = ($l12 === 4294967295);
if ($t198) { break 1; }
$t199 = __loadI64($l0 + 4736);
$t200 = !__ltu64($l12, $t199);
if ($t200) { break 1; }
$t201 = __loadI32($l0 + 4728);
$t202 = __loadF64((($t201 + (__mul32($l12, 672))) & 0xFFFFFFFF) + 616);
$l32 = $t202;
$t203 = ($l32 > (0.5));
if ($t203) { break 2; }
} while (false);
$l32 = $l30;
} while (false);
$t204 = __loadI32($l1 + 96);
$t205 = F771::run($t204, $l19);
$l30 = $t205;
} while (false);
do {
do {
do {
do {
$t206 = ((($l33 | $l34) & 1) === 0);
if ($t206) { break 1; }
$t207 = __loadI328U($l1);
$l12 = $t207;
__storeI328($l1, 0);
$t208 = ($l12 === 0);
if ($t208) { break 3; }
__copy($__bloodpdfEngineM, ($l10 + 976) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
do {
$t209 = (($l33 & 1) === 0);
if ($t209) { break 1; }
F775::run(($l10 + 976) & 0xFFFFFFFF, $l17, 0);
} while (false);
do {
$t210 = (($l34 & 1) === 0);
if ($t210) { break 1; }
F776::run(($l10 + 976) & 0xFFFFFFFF, $l17, 0);
} while (false);
$l12 = ($l1 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 792) & 0xFFFFFFFF, ($l10 + 976) & 0xFFFFFFFF, 104);
do {
$t211 = __loadI328U($l1);
$t212 = ($t211 !== 1);
if ($t212) { break 1; }
F364::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l12, ($l10 + 785) & 0xFFFFFFFF, 111);
break 2;
} while (false);
$t213 = __loadI328U($l1);
$t214 = ($t213 === 0);
if ($t214) { break 2; }
} while (false);
$t215 = __loadF64($l1 + 32);
$l28 = $t215;
$t216 = __loadI32($l1 + 92);
$l34 = $t216;
$l50 = $l34;
$t217 = ($l14 === 4);
if ($t217) { break 2; }
break 18;
} while (false);
$l18 = 1;
$l25 = 0;
$t218 = __loadI64($l10 + 1096);
$t219 = ($t218 < 1);
if ($t219) { break 16; }
F61::run(($l10 + 1080) & 0xFFFFFFFF);
break 16;
} while (false);
$t220 = __loadI64($l0 + 3728);
$l13 = $t220;
$t221 = !__ltu64($l50, $l13);
if ($t221) { break 13; }
$t222 = __loadI32($l0 + 3720);
$l25 = $t222;
$t223 = __loadI328U((($l25 + (__mul32($l34, 2936))) & 0xFFFFFFFF) + 2854);
$t224 = $t223;
if ($t224) { break 16; }
$t225 = (($l23 & 255) < 2);
if ($t225) { break 16; }
$t226 = __loadI32($l1 + 40);
$l33 = ($t226 + 84) & 0xFFFFFFFF;
$l39 = ($l13 & 0xFFFFFFFF);
$t227 = __loadF64($l1 + 16);
$l31 = $t227;
$t228 = __loadI64($l1 + 48);
$l35 = $t228;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l33 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l11;
$t229 = ($l35 === $l13);
if ($t229) { break 18; }
$t230 = __loadI32($l12);
$l18 = $t230;
$t231 = ($l18 >= $l39);
if ($t231) { break 16; }
$l13 = __add64($l13, 1);
$l11 = ($l12 + 104) & 0xFFFFFFFF;
$t232 = __loadI328U((($l25 + (__mul32($l18, 2936))) & 0xFFFFFFFF) + 2852);
$t233 = ($t232 > 1);
if ($t233) { continue 1; }
break;
}
$l12 = ($l12 + 4294967212) & 0xFFFFFFFF;
$t234 = __loadF64($l12 + 8);
$t235 = __loadF64($l12 + 24);
$t236 = F55::run($l28, ($t234 + $t235) - $l31);
$l28 = $t236;
continue 1;
}
} while (false);
F41::run(1903025958, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 247);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1966535251, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1966535251, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(35436421, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(35436421, 105);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(35436421, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(35436421, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(35436421, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(35436421, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(35436421, 181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 370);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 387);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l39 = 0;
$l34 = 0;
$l33 = 1;
$l11 = 0;
break 2;
} while (false);
$l39 = 0;
$l11 = 0;
do {
do {
do {
do {
do {
$t237 = __loadI64($l1 + 48);
$l33 = (int)(($t237 === 0));
$t238 = (($l15 & ($l33 & ((int)(($l14 === 0))))) !== 1);
if ($t238) { break 1; }
$l11 = 1;
$t239 = __loadI3216U($l1 + 108);
$t240 = ($t239 === 0);
if ($t240) { break 1; }
do {
$t241 = $l29 & 1;
if ($t241) { break 1; }
$l11 = 0;
$t242 = __loadI328U($l0 + 5207);
$t243 = ($t242 !== 1);
if ($t243) { break 2; }
} while (false);
$t244 = __loadI64($l0 + 3728);
$t245 = !__ltu64($l50, $t244);
if ($t245) { break 2; }
do {
do {
$t246 = __loadI32($l0 + 3720);
$l12 = ($t246 + (__mul32($l34, 2936))) & 0xFFFFFFFF;
$t247 = __loadI328U($l12 + 2866);
$t248 = ($t247 !== 1);
if ($t248) { break 1; }
$t249 = __loadF64($l12 + 2632);
$t250 = __loadF64($l12 + 2640);
$l31 = $t249 * $t250;
break 2;
} while (false);
$t251 = __loadF64($l12 + 2640);
$l31 = $t251;
} while (false);
$t252 = __loadI64($l0 + 4440);
$t253 = __loadI32($l1 + 96);
$l12 = $t253;
$t254 = !__ltu64($l12, $t252);
if ($t254) { break 3; }
$t255 = __loadI32($l0 + 4432);
$l12 = ($t255 + (__mul32($l12, 96))) & 0xFFFFFFFF;
$t256 = __loadF64($l12 + 48);
$t257 = __loadF64($l12 + 80);
$t258 = __loadF64($l12 + 32);
$t259 = __loadF64($l12 + 64);
$l11 = (int)(($l28 > (($t256 + ($t257 + ($l31 + ($t258 + $t259)))) + (0.5))));
} while (false);
do {
do {
$t260 = __loadI32($l1 + 100);
$l12 = $t260;
$t261 = ($l12 !== 4294967295);
if ($t261) { break 1; }
$l34 = 0;
break 2;
} while (false);
$l34 = 0;
$t262 = __loadI64($l0 + 4736);
$t263 = !__ltu64($l12, $t262);
if ($t263) { break 1; }
$l39 = 1;
do {
$t264 = __loadI32($l27);
$l12 = __mul32($l12, 672);
$l18 = ($t264 + $l12) & 0xFFFFFFFF;
$t265 = __loadI64((($l18 + 464) & 0xFFFFFFFF));
$t266 = ($t265 !== 0);
if ($t266) { break 1; }
$t267 = __loadI64((($l18 + 488) & 0xFFFFFFFF));
$l39 = (int)(($t267 !== 0));
} while (false);
$t268 = __loadI32($l27);
$t269 = __loadI32((($t268 + $l12) & 0xFFFFFFFF) + 644);
$l34 = $l15 & ((int)(($t269 > 1)));
} while (false);
$t270 = F777::run($l16);
$l25 = $t270;
do {
$t271 = ($l36 === 0);
if ($t271) { break 1; }
$t272 = __loadI64($l10 + 1096);
__storeI64($l10 + 912, $t272);
$t273 = __loadI64($l10 + 1088);
__storeI64($l10 + 904, $t273);
$t274 = __loadI64($l10 + 1080);
__storeI64($l10 + 896, $t274);
break 5;
} while (false);
do {
$t275 = __loadI64($l10 + 1096);
$t276 = ($t275 < 1);
if ($t276) { break 1; }
F61::run(($l10 + 1080) & 0xFFFFFFFF);
} while (false);
$t277 = __loadI64($l0 + 4816);
$l13 = $t277;
__storeI64($l10 + 912, $l13);
$t278 = __loadI64($l0 + 4808);
__storeI64($l10 + 904, $t278);
$t279 = __loadI64($l0 + 4800);
__storeI64($l10 + 896, $t279);
$t280 = ($l13 > 0);
if ($t280) { break 3; }
$t281 = ($l13 === -5764607523034234880);
if ($t281) { break 3; }
break 4;
} while (false);
F41::run(1903025958, 451);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F179::run(($l10 + 896) & 0xFFFFFFFF);
} while (false);
$t282 = __loadI64($l10 + 912);
$l13 = $t282;
$t283 = __loadI32($l1 + 40);
$t284 = __loadI64($l1 + 48);
$t285 = F778::run($t283, $t284, $l17, ($l10 + 896) & 0xFFFFFFFF);
$l12 = $t285;
do {
$t286 = ($l13 < 1);
if ($t286) { break 1; }
F61::run(($l10 + 896) & 0xFFFFFFFF);
} while (false);
$l18 = $l12 ^ 1;
} while (false);
do {
$t287 = __loadI328U($l0 + 5205);
$t288 = ($t287 !== 1);
if ($t288) { break 1; }
$t289 = __loadI328U($l0 + 5206);
$t290 = ($t289 !== 1);
if ($t290) { break 1; }
__storeI328($l0 + 5206, 0);
$t291 = F350::run($l0);
$t292 = (((int)(($l30 <= $t291))) === 0);
if ($t292) { break 1; }
$t293 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l30 + $t293);
} while (false);
$t294 = F350::run($l0);
$l30 = $t294;
$t295 = F377::run($l0);
$l45 = $t295;
do {
do {
do {
do {
do {
do {
do {
do {
$t296 = __loadI64($l0 + 5048);
$t297 = (((int)(($t296 === 0))) === 0);
if ($t297) { break 1; }
$l31 = 0.0;
$l12 = 0;
break 2;
} while (false);
$t298 = __loadI64($l0 + 4760);
$t299 = __loadI32($l0 + 5168);
$l12 = $t299;
$t300 = !__ltu64($l12, $t298);
if ($t300) { break 2; }
$t301 = __loadI32($l0 + 4752);
$l12 = ($t301 + (__mul32($l12, 896))) & 0xFFFFFFFF;
$t302 = __loadF64($l12 + 872);
$t303 = __loadF64($l12 + 880);
$t304 = __loadI64($l12 + 744);
F779::run(($l10 + 4888) & 0xFFFFFFFF, $l0, $l1, $t302, $t303, $t304);
$t305 = __loadF64($l10 + 4888);
$t306 = __loadF64($l12 + 872);
$l31 = $t305 - $t306;
$l31 = (($l31 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l31))[1]) & 9223372036854775807))) ? (0.0) : $l31) : (0.0);
$t307 = __loadI328U($l10 + 4912);
$l12 = $l25 & $t307;
} while (false);
do {
do {
$t308 = (($l18 & 1) === 0);
if ($t308) { break 1; }
do {
$l31 = $l28 + $l31;
$l40 = $l30 + (0.5);
$t309 = (((int)(($l31 <= $l40))) === 0);
if ($t309) { break 1; }
F780::run($l0, $l1, $l2);
$t310 = ($l36 === 0);
if ($t310) { break 9; }
__storeI328($l0 + 5204, 1);
break 9;
} while (false);
do {
$t311 = (($l12 & 1) === 0);
if ($t311) { break 1; }
$t312 = (((int)(($l31 <= ($l45 + (0.5))))) === 0);
if ($t312) { break 1; }
$t313 = __loadI328U($l0 + 5205);
$t314 = $t313 & 1;
if ($t314) { break 1; }
F388::run($l0);
F780::run($l0, $l1, $l2);
$t315 = ($l36 === 0);
if ($t315) { break 9; }
__storeI328($l0 + 5204, 1);
break 9;
} while (false);
$t316 = (($l24 & 255) !== 2);
if ($t316) { break 1; }
$t317 = __loadI328U($l0 + 5205);
$t318 = $t317;
if ($t318) { break 1; }
$t319 = (((int)(($l28 > $l40))) === 0);
if ($t319) { break 1; }
F388::run($l0);
do {
$t320 = F774::run($l0, $l1, $l37, $l42, $l4, $l7, $l8, $l9);
$t321 = (($t320 & 1) === 0);
if ($t321) { break 1; }
$t322 = __loadI328U($l1);
$t323 = (($t322 & 255) === 0);
if ($t323) { break 1; }
$t324 = __loadI64($l0 + 4760);
$t325 = __loadI32($l0 + 5168);
$l12 = $t325;
$t326 = !__ltu64($l12, $t324);
if ($t326) { break 3; }
$t327 = __loadI32($l0 + 4752);
$t328 = __loadF64((($t327 + (__mul32($l12, 896))) & 0xFFFFFFFF) + 824);
$l32 = $t328;
$t329 = __loadF64($l1 + 32);
$l28 = $t329;
$t330 = __loadI32($l1 + 100);
$l12 = $t330;
$t331 = ($l12 === 4294967295);
if ($t331) { break 1; }
$t332 = __loadI64($l0 + 4736);
$t333 = !__ltu64($l12, $t332);
if ($t333) { break 1; }
$t334 = __loadI32($l0 + 4728);
$t335 = __loadF64((($t334 + (__mul32($l12, 672))) & 0xFFFFFFFF) + 616);
$l30 = $t335;
$t336 = (((int)(($l30 > (0.5)))) === 0);
if ($t336) { break 1; }
$l32 = $l30;
} while (false);
$t337 = F350::run($l0);
$l30 = $t337;
$t338 = F377::run($l0);
$l45 = $t338;
$t339 = (((int)(($l28 <= ($l30 + (0.5))))) === 0);
if ($t339) { break 1; }
F780::run($l0, $l1, $l2);
$t340 = ($l36 === 0);
if ($t340) { break 8; }
__storeI328($l0 + 5204, 1);
break 8;
} while (false);
do {
do {
do {
do {
$t341 = ($l11 === 0);
if ($t341) { break 1; }
$l31 = $l30 + (0.5);
$t342 = (((int)(($l28 > $l31))) === 0);
if ($t342) { break 1; }
$t343 = __loadI32($l0 + 5180);
$l12 = $t343;
$l11 = ($l12 + (($l42 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t344 = ($l11 < $l12);
if ($t344) { break 4; }
$t345 = ($l11 > 127);
if ($t345) { break 1; }
$l40 = $l45 + (0.5);
do {
$t346 = (($l24 & 255) !== 2);
if ($t346) { break 1; }
$t347 = (((int)(($l28 > $l40))) === 0);
if ($t347) { break 2; }
} while (false);
do {
$t348 = __loadI328U($l1);
$t349 = ($t348 === 0);
if ($t349) { break 1; }
$t350 = __loadI3216U($l1 + 108);
$t351 = (($t350 & 65535) === 0);
if ($t351) { break 1; }
$t352 = __loadI64($l0 + 3728);
$t353 = __loadI32($l1 + 92);
$l12 = $t353;
$t354 = !__ltu64($l12, $t352);
if ($t354) { break 4; }
do {
do {
$t355 = __loadI32($l0 + 3720);
$l12 = ($t355 + (__mul32($l12, 2936))) & 0xFFFFFFFF;
$t356 = __loadI328U($l12 + 2866);
$t357 = ($t356 !== 1);
if ($t357) { break 1; }
$t358 = __loadF64($l12 + 2632);
$t359 = __loadF64($l12 + 2640);
$l46 = $t358 * $t359;
break 2;
} while (false);
$t360 = __loadF64($l12 + 2640);
$l46 = $t360;
} while (false);
$t361 = __loadI64($l0 + 4440);
$t362 = __loadI32($l1 + 96);
$l12 = $t362;
$t363 = !__ltu64($l12, $t361);
if ($t363) { break 3; }
do {
$t364 = __loadI32($l0 + 4432);
$l12 = ($t364 + (__mul32($l12, 96))) & 0xFFFFFFFF;
$t365 = __loadF64($l12 + 32);
$t366 = __loadF64($l12 + 64);
$l12 = (int)((($l46 + ($t365 + $t366)) > $l31));
$t367 = ($l12 === 0);
if ($t367) { break 1; }
$t368 = (((int)(($l28 > $l40))) === 0);
if ($t368) { break 3; }
} while (false);
$t369 = ($l12 === 0);
if ($t369) { break 1; }
$t370 = __loadI328U($l0 + 5205);
$t371 = $t370;
if ($t371) { break 1; }
F388::run($l0);
} while (false);
F781::run($l0, $l1, $l2, $l5, $l6, $l7, $l9);
__storeI328($l0 + 5204, 1);
break 11;
} while (false);
do {
$t372 = __loadI32($l0 + 5180);
$l12 = $t372;
$l11 = ($l12 + (($l42 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t373 = ($l11 < $l12);
if ($t373) { break 1; }
do {
do {
$t374 = ($l11 > 127);
if ($t374) { break 1; }
$t375 = F782::run($l14);
$t376 = ($l33 | $t375) & 1;
if ($t376) { break 1; }
do {
do {
$t377 = $l18 & 1;
if ($t377) { break 1; }
$l31 = $l45 + (0.5);
break 2;
} while (false);
$l31 = $l45 + (0.5);
$t378 = (($l24 & 255) !== 2);
if ($t378) { break 1; }
$t379 = ($l28 <= $l31);
if ($t379) { break 2; }
} while (false);
$t380 = $l39 & ((int)(($l28 <= $l31)));
if ($t380) { break 1; }
$t381 = ($l34 === 0);
if ($t381) { break 9; }
$t382 = __loadI328U($l1);
$l12 = $t382;
$l11 = 0;
__storeI328($l1, 0);
$t383 = $l12;
if ($t383) { break 2; }
break 12;
} while (false);
do {
$t384 = __loadI328U($l0 + 5205);
$t385 = $t384;
if ($t385) { break 1; }
$t386 = (((int)(($l28 > ($l30 + (0.5))))) === 0);
if ($t386) { break 1; }
F388::run($l0);
$t387 = F774::run($l0, $l1, $l37, $l42, $l4, $l7, $l8, $l9);
} while (false);
F780::run($l0, $l1, $l2);
$t388 = ($l36 === 0);
if ($t388) { break 12; }
__storeI328($l0 + 5204, 1);
break 12;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 2240) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l10 + 3392) & 0xFFFFFFFF, 0, 111);
__fill($__bloodpdfEngineM, ($l10 + 3280) & 0xFFFFFFFF, 0, 111);
do {
$t389 = __loadI64($l0 + 4736);
$l13 = $t389;
$t390 = __loadI32($l10 + 2332);
$l1 = $t390;
$t391 = !__ltu64($l1, $l13);
if ($t391) { break 1; }
do {
$t392 = __loadI64($l0 + 3728);
$t393 = __loadI32($l10 + 2324);
$l3 = $t393;
$t394 = __ltu64($l3, $t392);
if ($t394) { break 1; }
F41::run(592564970, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t395 = __loadI64($l0 + 4440);
$t396 = __loadI32($l10 + 2328);
$l18 = $t396;
$t397 = !__ltu64($l18, $t395);
if ($t397) { break 1; }
$t398 = __loadI32($l0 + 4728);
$l8 = $t398;
$l1 = ($l8 + (__mul32($l1, 672))) & 0xFFFFFFFF;
$t399 = __loadI32($l1 + 644);
$l12 = $t399;
$t400 = __loadF64($l1 + 568);
$l28 = $t400;
$t401 = __loadF64($l1 + 560);
$l52 = $t401;
$t402 = __loadI32($l0 + 3720);
$l1 = ($t402 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
$t403 = __loadI328U($l1 + 2917);
$l29 = $t403;
$t404 = __loadI328U($l1 + 2910);
$l3 = $t404;
$t405 = __loadI328U($l1 + 2899);
$l53 = $t405;
$t406 = __loadI32($l0 + 4432);
$l1 = ($t406 + (__mul32($l18, 96))) & 0xFFFFFFFF;
$t407 = __loadF64($l1 + 64);
$l30 = $t407;
$t408 = __loadF64($l1 + 32);
$l32 = $t408;
$t409 = __loadF64($l1 + 80);
$l31 = $t409;
$t410 = __loadF64($l1 + 48);
$l45 = $t410;
F175::run(($l10 + 3912) & 0xFFFFFFFF, ($l10 + 2240) & 0xFFFFFFFF, $l19, $l8, $l13);
$t411 = __loadI64($l10 + 2288);
__storeI64($l10 + 3904, $t411);
$t412 = __loadI64($l10 + 2280);
$l54 = $t412;
__storeI64($l10 + 3896, $l54);
$t413 = __loadI64($l10 + 2272);
__storeI64($l10 + 3888, $t413);
__storeI64($l10 + 2272, 0);
__storeI64($l10 + 2280, 0);
__storeI64($l10 + 2288, 0);
F783::run(($l10 + 3864) & 0xFFFFFFFF, ($l10 + 3888) & 0xFFFFFFFF);
__storeI328($l10 + 4888, 0);
$l55 = $l45 + $l31;
$l56 = $l32 + $l30;
$l57 = $l28 * (0.5);
$l43 = $l52 + $l28;
$l1 = (($l12 > 1)) ? $l12 : 1;
$l58 = $l1;
$l59 = __add64($l58, -1);
$l37 = ($l0 + 4056) & 0xFFFFFFFF;
$l60 = ((($l10 + 3504) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l61 = ((($l10 + 3392) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l62 = ((($l10 + 3280) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l63 = ((($l10 + 3168) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l64 = ((($l10 + 1104) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l22 = ((($l10 + 2848) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l65 = ((($l10 + 2344) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l66 = ((($l10 + 2456) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l67 = ((($l10 + 2568) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l68 = (float)$l1;
$l24 = ((($l10 + 4888) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = (($l10 + 4888) & 0xFFFFFFFF) | 1;
$l69 = $l3 & 1;
$l18 = 0;
$l70 = 0;
$l71 = 1;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l72 = $l53 & 1;
$l38 = $l71 & 1;
$l73 = ($l38) ? $l56 : (($l72) ? $l56 : (0.0));
$l74 = (($l70 > 256)) ? $l70 : 256;
$l34 = $l18;
$l33 = $l18;
$l4 = $l18;
$l39 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t414 = __ltu64($l13, $l54);
if ($t414) { break 1; }
$t415 = (($l39 & 255) === 0);
if ($t415) { break 14; }
} while (false);
$t416 = ($l70 === $l74);
if ($t416) { break 12; }
$t417 = __loadI32($l0 + 5168);
$l15 = $t417;
$t418 = F358::run($l0);
$l28 = $t418;
$t419 = F359::run($l0);
$l30 = $t419;
$t420 = __loadF64($l0 + 5112);
$l32 = $t420;
$l75 = 0;
$t421 = F350::run($l0);
$l76 = $t421;
__storeI64($l10 + 3840, 0);
__storeI64($l10 + 3848, 0);
__storeI64($l10 + 3856, 0);
$l70 = ($l70 + 1) & 0xFFFFFFFF;
$l77 = $l30 + $l32;
$l78 = $l76 + $l77;
$l79 = $l2 + $l28;
$t422 = __loadF64($l10 + 3912);
$l48 = $l79 + $t422;
$l23 = 0;
$t423 = __loadI64($l10 + 3880);
$l80 = $t423;
$t424 = __loadI64($l10 + 3872);
$l50 = $t424;
$l25 = 0;
$l14 = 0;
$l81 = 0;
$l82 = $l73 + $l77;
$l30 = $l82;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l83 = __sub64(3, $l13);
$l1 = __mul32((($l13 & 0xFFFFFFFF)), 112);
$l31 = 0.0;
$t425 = __loadI64($l10 + 3856);
$l84 = $t425;
$t426 = __loadI64($l10 + 3848);
$l42 = $t426;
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
$l12 = $l39 & 255;
$t427 = ((((int)(__ltu64($l13, $l54))) | ((int)(($l12 !== 0)))) !== 1);
if ($t427) { break 1; }
$t428 = ($l25 > 511);
if ($t428) { break 1; }
$l49 = $l78 - $l30;
do {
do {
do {
$t429 = !__ltu64($l13, $l54);
if ($t429) { break 1; }
$t430 = ($l12 === 0);
if ($t430) { break 2; }
} while (false);
$l25 = ($l25 + 1) & 0xFFFFFFFF;
__storeI64($l10 + 3856, $l84);
__storeI64($l10 + 3848, $l42);
$t431 = __loadI32($l10 + 3864);
$l8 = $t431;
$l3 = $l39;
break 2;
} while (false);
$t432 = !__ltu64($l13, $l50);
if ($t432) { break 5; }
do {
$t433 = __loadI32($l10 + 3864);
$l8 = $t433;
$l12 = ($l8 + $l1) & 0xFFFFFFFF;
$t434 = __loadI328U($l12);
$t435 = ($t434 === 0);
if ($t435) { break 1; }
$t436 = __loadI64($l0 + 3728);
$t437 = __loadI32((($l12 + 92) & 0xFFFFFFFF));
$l3 = $t437;
$t438 = !__ltu64($l3, $t436);
if ($t438) { break 7; }
$t439 = __loadI32($l0 + 3720);
$t440 = __loadI328U((($t439 + (__mul32($l3, 2936))) & 0xFFFFFFFF) + 2909);
$t441 = ($t440 !== 1);
if ($t441) { break 1; }
__storeI64($l10 + 3832, 0);
__storeI64($l10 + 3824, 0);
__storeI64($l10 + 3816, 0);
__storeI64($l10 + 3808, 0);
$t442 = __loadF64((($l12 + 32) & 0xFFFFFFFF));
$l28 = $t442;
$t443 = __loadI32((($l12 + 96) & 0xFFFFFFFF));
F233::run(($l10 + 3808) & 0xFFFFFFFF, $t443, $l19);
$t444 = $l14 & 1;
if ($t444) { break 5; }
$l32 = 0.0;
do {
$t445 = ($l38 === 0);
if ($t445) { break 1; }
$l32 = 0.0;
$t446 = __loadF64($l10 + 3808);
$l45 = $t446;
$t447 = ($l45 < (0.0));
if ($t447) { break 1; }
$t448 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l45))[1]) & 9223372036854775807));
if ($t448) { break 1; }
$l32 = (($l45 > (0.0))) ? $l45 : (0.0);
} while (false);
$t449 = (((int)((($l28 + $l32) > ($l49 + (0.5))))) === 0);
if ($t449) { break 19; }
$t450 = __loadI328U($l0 + 5205);
$t451 = ($t450 !== 1);
if ($t451) { break 4; }
break 19;
} while (false);
$l25 = ($l25 + 1) & 0xFFFFFFFF;
__storeI64($l10 + 3856, $l84);
__storeI64($l10 + 3848, $l42);
$l3 = 0;
} while (false);
__storeI64($l10 + 3880, $l80);
$l85 = (__ltu64($l13, $l54)) ? $l54 : $l13;
__storeI64($l10 + 3872, $l50);
$l51 = (__ltu64($l50, $l13)) ? $l13 : $l50;
$l16 = __mul32((($l13 & 0xFFFFFFFF)), 112);
$l1 = ($l8 + $l16) & 0xFFFFFFFF;
$l35 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t452 = ($l85 !== $l35);
if ($t452) { break 1; }
$l51 = $l85;
break 9;
} while (false);
$t453 = ($l51 === $l35);
if ($t453) { break 7; }
do {
$t454 = __loadI328U($l1);
$t455 = ($t454 === 0);
if ($t455) { break 1; }
do {
$t456 = __loadI64($l0 + 3728);
$t457 = __loadI32((($l1 + 92) & 0xFFFFFFFF));
$l12 = $t457;
$t458 = !__ltu64($l12, $t456);
if ($t458) { break 1; }
$t459 = __loadI32($l0 + 3720);
$t460 = __loadI328U((($t459 + (__mul32($l12, 2936))) & 0xFFFFFFFF) + 2909);
$t461 = ($t460 === 0);
if ($t461) { break 2; }
$l51 = $l35;
break 10;
} while (false);
F41::run(592564970, 342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
__storeI64($l10 + 3856, $l84);
__storeI64($l10 + 3848, $l42);
__storeI64($l10 + 3880, $l80);
__storeI64($l10 + 3872, $l50);
$t462 = (($l14 & 1) === 0);
if ($t462) { break 7; }
break 11;
} while (false);
__storeI64($l10 + 3856, $l84);
__storeI64($l10 + 3848, $l42);
__storeI64($l10 + 3880, $l80);
__storeI64($l10 + 3872, $l50);
$l39 = 0;
break 7;
} while (false);
$t463 = __loadF64($l10 + 3808);
$t464 = F784::run($l31, $t463);
$l32 = $t464;
$t465 = (((int)((($l28 + $l32) > ($l49 + (0.5))))) === 0);
if ($t465) { break 14; }
__storeI64($l10 + 3856, $l84);
__storeI64($l10 + 3848, $l42);
__storeI64($l10 + 3880, $l80);
__storeI64($l10 + 3872, $l50);
break 9;
} while (false);
F41::run(592564970, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(592564970, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(592564970, 339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l12 = $l14 & 1;
$t466 = ($l12 === 0);
if ($t466) { break 1; }
$l39 = $l4;
$l3 = $l4;
$l31 = (($l31 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l31))[1]) & 9223372036854775807))) ? (0.0) : $l31) : (0.0);
$l49 = $l49 - $l31;
$t467 = (((int)(($l49 <= (0.5)))) === 0);
if ($t467) { break 2; }
break 7;
} while (false);
$l31 = 0.0;
$t468 = (((int)(($l49 <= (0.5)))) === 0);
if ($t468) { break 1; }
$t469 = __loadI328U($l0 + 5205);
$t470 = ($t469 !== 1);
if ($t470) { break 3; }
} while (false);
do {
do {
do {
do {
do {
$t471 = (($l3 & 255) === 0);
if ($t471) { break 1; }
$t472 = __loadF64($l10 + 4920);
$l28 = $t472;
$l1 = $l24;
break 2;
} while (false);
$l28 = 0.0;
$l1 = 0;
$t473 = !__ltu64($l13, $l51);
if ($t473) { break 2; }
$t474 = !__ltu64($l13, $l50);
if ($t474) { break 3; }
$l3 = ($l8 + $l16) & 0xFFFFFFFF;
$t475 = __loadI328U($l3);
$t476 = ($t475 === 0);
if ($t476) { break 2; }
$l1 = ($l3 + 8) & 0xFFFFFFFF;
$t477 = __loadF64($l3 + 32);
$l28 = $t477;
} while (false);
$t478 = F785::run($l1, $l17, $l19);
$l1 = $t478;
} while (false);
do {
$t479 = $l12;
if ($t479) { break 1; }
$t480 = __loadI328U($l0 + 5205);
$l1 = $l1 | $t480;
} while (false);
do {
$t481 = $l1 & 1;
if ($t481) { break 1; }
$t482 = ($l28 > ($l49 + (0.5)));
if ($t482) { break 3; }
} while (false);
$l12 = (($l50 === 0)) ? 437376 : $l8;
$l28 = $l49 - ((($l85 !== $l35)) ? (0.0) : (($l72) ? (0.0) : $l55));
F786::run(($l10 + 144) & 0xFFFFFFFF, ($l10 + 4888) & 0xFFFFFFFF, $l12, $l50, $l13, $l51, $l17, $l19, $l58, (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0));
$l86 = $l49;
do {
do {
do {
$t483 = __loadI64($l10 + 144);
$t484 = __ltu64($l58, $t483);
if ($t484) { break 1; }
$l86 = $l49;
$t485 = $l69;
if ($t485) { break 1; }
do {
do {
$t486 = $l4 & 255;
if ($t486) { break 1; }
$l45 = 0.0;
$l39 = 1;
$l32 = 0.0;
$l28 = 0.0;
break 2;
} while (false);
$t487 = __loadI32($l10 + 4984);
F233::run(($l10 + 3672) & 0xFFFFFFFF, $t487, $l19);
$l45 = 0.0;
do {
$t488 = F785::run($l24, $l17, $l19);
$t489 = $t488 & 1;
if ($t489) { break 1; }
$l45 = 0.0;
$t490 = __loadF64($l10 + 4920);
$l28 = $t490;
$t491 = ($l28 < (0.0));
if ($t491) { break 1; }
$t492 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807));
if ($t492) { break 1; }
$l45 = (($l28 > (0.0))) ? $l28 : (0.0);
} while (false);
$t493 = __loadF64($l10 + 3672);
$l28 = $t493;
$t494 = __loadF64($l10 + 4920);
$l28 = ((($l28 < (0.0))) ? (0.0) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : (((($l28 > (0.0))) ? $l28 : (0.0)) + (0.0)))) + $t494;
$l39 = 0;
$t495 = __loadF64($l10 + 3688);
$l32 = $t495;
} while (false);
$l3 = ($l8 + 4294967184) & 0xFFFFFFFF;
$l35 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l85 = (__ltu64($l50, $l35)) ? $l35 : $l50;
$l42 = (__ltu64($l51, $l35)) ? $l35 : $l51;
$l1 = ($l3 + (__mul32((($l35 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t496 = ($l42 === $l35);
if ($t496) { break 2; }
$t497 = ($l85 === $l35);
if ($t497) { break 6; }
$l35 = __add64($l35, 1);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$t498 = __loadI328U($l1);
$t499 = ($t498 === 0);
if ($t499) { continue 1; }
break;
}
$t500 = __loadI32((($l1 + 96) & 0xFFFFFFFF));
F233::run(($l10 + 3640) & 0xFFFFFFFF, $t500, $l19);
do {
$t501 = F785::run(($l1 + 8) & 0xFFFFFFFF, $l17, $l19);
$t502 = $t501 & 1;
if ($t502) { break 1; }
$t503 = __loadF64($l1 + 32);
$t504 = F55::run($l45, $t503);
$l45 = $t504;
} while (false);
$t505 = __loadF64($l10 + 3640);
$l40 = $t505;
do {
do {
$t506 = (($l39 & 1) === 0);
if ($t506) { break 1; }
$l32 = 0.0;
$t507 = ($l40 < (0.0));
if ($t507) { break 2; }
$t508 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l40))[1]) & 9223372036854775807));
if ($t508) { break 2; }
$l32 = (($l40 > (0.0))) ? $l40 : (0.0);
break 2;
} while (false);
$t509 = F784::run($l32, $l40);
$l32 = $t509;
} while (false);
$t510 = __loadF64($l1 + 32);
$l28 = ($l28 + $l32) + $t510;
$l39 = 0;
$t511 = __loadF64($l10 + 3656);
$l32 = $t511;
continue 2;
} while (false);
break;
}
$t512 = !__ltu64((__sub64($l51, $l13)), -3);
if ($t512) { break 2; }
$l35 = __add64($l51, $l83);
$t513 = F55::run($l45, (__fdiv(((($l32 > (0.0))) ? ($l32 + $l28) : $l28), $l68)) + (0.01));
$l28 = $t513;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t514 = ($l35 === 0);
if ($t514) { break 2; }
F786::run(($l10 + 128) & 0xFFFFFFFF, ($l10 + 4888) & 0xFFFFFFFF, $l12, $l50, $l13, $l51, $l17, $l19, $l58, $l28);
$t515 = __loadI64($l10 + 128);
$t516 = !__ltu64($l58, $t515);
if ($t516) { break 2; }
$t517 = __loadF64($l10 + 136);
$l32 = $t517;
$t518 = ($l32 <= (0.0));
if ($t518) { break 2; }
$l35 = __add64($l35, -1);
$l28 = $l28 + $l32;
continue 1;
}
} while (false);
$t519 = F54::run($l28, $l49);
$l86 = $t519;
} while (false);
$l20 = $l71 & ($l14 ^ 1);
$l16 = 0;
$l40 = 0.0;
$l85 = 0;
$l3 = 0;
$l41 = 0.0;
$l12 = 0;
$l28 = $l30 + $l31;
$l30 = $l28;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l4 & 255;
$t520 = ((((int)(($l1 !== 0))) | ((int)(__ltu64($l13, $l51)))) !== 1);
if ($t520) { break 9; }
$t521 = ($l3 > 1023);
if ($t521) { break 9; }
__storeI64($l10 + 3632, 0);
__storeI64($l10 + 3624, 0);
__storeI64($l10 + 3616, 0);
__storeI64($l10 + 3608, 0);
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
$t522 = ($l1 === 0);
if ($t522) { break 1; }
$t523 = __loadF64($l10 + 4920);
$l46 = $t523;
$t524 = __loadI32($l10 + 4984);
F233::run(($l10 + 3608) & 0xFFFFFFFF, $t524, $l19);
$t525 = __loadI64($l0 + 3728);
$t526 = __loadI32($l10 + 4980);
$l4 = $t526;
$t527 = __ltu64($l4, $t525);
if ($t527) { break 2; }
F41::run(592564970, 742);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t528 = __ltu64($l13, $l50);
if ($t528) { break 1; }
F41::run(592564970, 768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l8 + (__mul32((($l13 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t529 = __loadI328U($l4);
$t530 = ($t529 === 0);
if ($t530) { break 4; }
$t531 = __loadF64($l4 + 32);
$l46 = $t531;
$t532 = __loadI32((($l4 + 96) & 0xFFFFFFFF));
F233::run(($l10 + 3608) & 0xFFFFFFFF, $t532, $l19);
$t533 = __loadI64($l0 + 3728);
$t534 = __loadI32($l4 + 92);
$l39 = $t534;
$t535 = __ltu64($l39, $t533);
if ($t535) { break 2; }
F41::run(592564970, 784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t536 = __loadI32($l0 + 3720);
$l4 = ($t536 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t537 = __loadI328U($l4 + 2897);
$l39 = $t537;
$t538 = __loadI328U($l4 + 2896);
$l36 = $t538;
$l31 = 0.0;
$t539 = F785::run($l24, $l17, $l19);
$l4 = $t539;
break 2;
} while (false);
$t540 = __loadI32($l0 + 3720);
$l39 = ($t540 + (__mul32($l39, 2936))) & 0xFFFFFFFF;
$t541 = __loadI328U($l39 + 2896);
$l36 = $t541;
$t542 = __loadI328U($l39 + 2897);
$l39 = $t542;
$t543 = F785::run(($l4 + 8) & 0xFFFFFFFF, $l17, $l19);
$l4 = $t543;
$t544 = __loadF64($l10 + 3624);
$t545 = F787::run($l8, $l50, $l13, $l51, $l39, $t544, $l17, $l19, $l86);
$l31 = $t545;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t546 = $l12 & 1;
if ($t546) { break 1; }
$l12 = 0;
do {
$t547 = (($l20 & ((int)(($l35 === 0)))) === 1);
if ($t547) { break 1; }
$l45 = 0.0;
break 3;
} while (false);
$l45 = 0.0;
$l35 = 0;
$t548 = __loadF64($l10 + 3608);
$l32 = $t548;
$t549 = ($l32 < (0.0));
if ($t549) { break 2; }
$t550 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l32))[1]) & 9223372036854775807));
if ($t550) { break 2; }
$l45 = (($l32 > (0.0))) ? $l32 : (0.0);
break 2;
} while (false);
do {
$t551 = (($l36 & 255) === 7);
if ($t551) { break 1; }
$t552 = __loadF64($l10 + 3608);
$t553 = F784::run($l41, $t552);
$l45 = $t553;
$t554 = (($l16 & 255) === 7);
if ($t554) { break 1; }
$l12 = 1;
break 2;
} while (false);
$l35 = __add64($l35, 1);
$t555 = ($l35 === 0);
if ($t555) { break 2; }
$t556 = !__ltu64($l35, $l58);
if ($t556) { break 25; }
$l16 = 0;
$l45 = 0.0;
$t557 = F55::run($l40, $l30 - $l28);
$l40 = $t557;
$l41 = 0.0;
$l12 = 0;
$l30 = $l28;
} while (false);
$l47 = $l31 + $l46;
$l87 = $l30 - $l28;
$l44 = ($l86 - $l87) - $l45;
$l32 = $l44 + (0.5);
do {
$t558 = (($l4 ^ 4294967295) | (((int)(($l31 <= (0.0)))) ^ 4294967295)) & 1;
if ($t558) { break 1; }
$t559 = (((int)(($l47 > $l32))) === 0);
if ($t559) { break 1; }
do {
$t560 = ($l1 === 0);
if ($t560) { break 1; }
__storeI328($l10 + 4888, 0);
__copy($__bloodpdfEngineM, ($l10 + 3504) & 0xFFFFFFFF, $l24, 104);
break 8;
} while (false);
$t561 = __ltu64($l13, $l50);
if ($t561) { break 6; }
F41::run(592564970, 939);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t562 = ($l12 ^ 1) | (((int)(($l47 > $l32))) ^ 1);
if ($t562) { break 1; }
$l35 = __add64($l35, 1);
$t563 = ($l35 === 0);
if ($t563) { break 3; }
$t564 = !__ltu64($l35, $l58);
if ($t564) { break 25; }
$l16 = 0;
$l45 = 0.0;
$t565 = F55::run($l40, $l87);
$l40 = $t565;
$l41 = 0.0;
$l12 = 0;
$l30 = $l28;
} while (false);
do {
$t566 = ($l1 === 0);
if ($t566) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 2848) & 0xFFFFFFFF, $l21, 111);
__storeI328($l10 + 4888, 0);
break 5;
} while (false);
$t567 = __ltu64($l13, $l50);
if ($t567) { break 3; }
F41::run(592564970, 1192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(592564970, 866);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(592564970, 1148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t568 = ($l80 !== 0);
if ($t568) { break 1; }
__storeI64($l10 + 3992, 0);
__storeI64($l10 + 4008, 0);
__storeI64($l10 + 4000, $l50);
__storeI32($l10 + 3992, $l8);
F788::run(($l10 + 3992) & 0xFFFFFFFF, $l50, $l50, 1185129941);
__storeI64($l10 + 3864, 0);
$t569 = __loadI32($l10 + 3992);
$l8 = $t569;
__storeI32($l10 + 3864, $l8);
$t570 = __loadI64($l10 + 4008);
$l80 = $t570;
$t571 = __loadI64($l10 + 4000);
$l50 = $t571;
} while (false);
$l1 = ($l8 + (__mul32((($l13 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t572 = __loadI328U($l1);
$l18 = $t572;
__copy($__bloodpdfEngineM, ($l10 + 2848) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
__storeI328($l1, 0);
$l13 = __add64($l13, 1);
$t573 = ($l18 === 0);
if ($t573) { break 13; }
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 2960) & 0xFFFFFFFF, $l22, 104);
$l42 = $l35;
do {
do {
$t574 = (($l29 & 255) === 0);
if ($t574) { break 1; }
$l42 = __sub64($l59, $l35);
$t575 = __ltu64($l59, $l42);
if ($t575) { break 2; }
} while (false);
$t576 = __loadF64($l10 + 3632);
$t577 = __loadF64($l10 + 2960);
$l30 = $l45 + $l30;
$t578 = __loadF64($l10 + 2968);
F360::run(($l10 + 2960) & 0xFFFFFFFF, ($t576 + ($l48 + ($l43 * (__u64tof($l42))))) - $t577, $l30 - $t578, $l37, $l27);
F361::run($l0, ($l10 + 2960) & 0xFFFFFFFF, $l15);
$l12 = (int)(__ltu64($l85, $l35));
$l30 = $l46 + $l30;
$t579 = F55::run($l40, $l30 - $l28);
$l40 = $t579;
$t580 = __loadI32($l10 + 3840);
$l1 = $t580;
$t581 = __loadF64($l10 + 3624);
$l41 = $t581;
do {
$t582 = __loadI64($l10 + 3848);
$l42 = $t582;
$t583 = __loadI64($l10 + 3856);
$l83 = $t583;
$t584 = __ltu64($l42, $l83);
if ($t584) { break 1; }
F68::run(($l10 + 112) & 0xFFFFFFFF, $l1, $l42, $l83, 104, 1185129941);
__storeI64($l10 + 3840, 0);
$t585 = __loadI32($l10 + 112);
$l1 = $t585;
__storeI32($l10 + 3840, $l1);
$t586 = __loadI64($l10 + 120);
__storeI64($l10 + 3856, $t586);
} while (false);
$l85 = ($l12) ? $l35 : $l85;
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l42 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 2960) & 0xFFFFFFFF, 104);
__storeI64($l10 + 3848, __add64($l42, 1));
$l12 = 1;
break 8;
} while (false);
F38::run(592564970, 1214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t587 = ($l80 !== 0);
if ($t587) { break 1; }
__storeI64($l10 + 4016, 0);
__storeI64($l10 + 4032, 0);
__storeI64($l10 + 4024, $l50);
__storeI32($l10 + 4016, $l8);
F788::run(($l10 + 4016) & 0xFFFFFFFF, $l50, $l50, 1185129941);
__storeI64($l10 + 3864, 0);
$t588 = __loadI32($l10 + 4016);
$l8 = $t588;
__storeI32($l10 + 3864, $l8);
$t589 = __loadI64($l10 + 4032);
$l80 = $t589;
$t590 = __loadI64($l10 + 4024);
$l50 = $t590;
} while (false);
$l1 = ($l8 + (__mul32((($l13 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t591 = __loadI328U($l1);
$l18 = $t591;
__copy($__bloodpdfEngineM, ($l10 + 1104) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
__storeI328($l1, 0);
$t592 = ($l18 === 0);
if ($t592) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 3504) & 0xFFFFFFFF, $l64, 104);
$l13 = __add64($l13, 1);
} while (false);
$l18 = 0;
do {
$t593 = ($l12 | $l14) & 1;
if ($t593) { break 1; }
$t594 = __loadI328U($l0 + 5205);
$l18 = $t594 & ((int)(($l35 === 0)));
} while (false);
$t595 = (((int)(($l44 <= (0.5)))) === 0);
if ($t595) { break 2; }
$t596 = $l18;
if ($t596) { break 2; }
__copy($__bloodpdfEngineM, $l62, ($l10 + 3504) & 0xFFFFFFFF, 104);
break 3;
} while (false);
$l13 = __add64($l13, 1);
break 9;
} while (false);
do {
do {
$t597 = __loadF64($l10 + 3528);
$l88 = $t597;
$t598 = (((int)(($l88 <= $l32))) === 0);
if ($t598) { break 1; }
__copy($__bloodpdfEngineM, $l61, ($l10 + 3504) & 0xFFFFFFFF, 104);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t599 = __loadI64($l0 + 3728);
$t600 = __loadI32($l10 + 3588);
$l1 = $t600;
$t601 = !__ltu64($l1, $t599);
if ($t601) { break 1; }
$t602 = __loadI64($l0 + 4440);
$t603 = __loadI32($l10 + 3592);
$l4 = $t603;
$t604 = !__ltu64($l4, $t602);
if ($t604) { break 2; }
$t605 = __loadI32($l0 + 3720);
$l1 = ($t605 + (__mul32($l1, 2936))) & 0xFFFFFFFF;
$t606 = __loadI32($l0 + 4432);
__copy($__bloodpdfEngineM, ($l10 + 4584) & 0xFFFFFFFF, ($t606 + (__mul32($l4, 96))) & 0xFFFFFFFF, 96);
$t607 = __loadF64($l10 + 4616);
$l31 = $t607;
$t608 = __loadF64($l10 + 4648);
$l46 = $t608;
$t609 = __loadF64($l10 + 4632);
$l47 = $t609;
$t610 = __loadF64($l10 + 4664);
$l89 = $t610;
$t611 = __loadI32($l0 + 4728);
$t612 = __loadI64($l0 + 4736);
$l42 = $t612;
F175::run(($l10 + 4552) & 0xFFFFFFFF, ($l10 + 3504) & 0xFFFFFFFF, $l19, (($l42 === 0)) ? 437376 : $t611, $l42);
$l89 = $l89 + $l47;
$l90 = $l46 + $l31;
do {
$t613 = __loadI64($l10 + 3544);
$l83 = $t613;
$t614 = ($l83 !== 0);
if ($t614) { break 1; }
do {
do {
$t615 = __loadI3216U($l10 + 3604);
$l4 = $t615;
$t616 = $l4;
if ($t616) { break 1; }
$l32 = 0.5;
break 2;
} while (false);
do {
$t617 = __loadI328U($l1 + 2866);
$t618 = ($t617 !== 1);
if ($t618) { break 1; }
$t619 = __loadF64($l1 + 2632);
$t620 = __loadF64($l1 + 2640);
$l32 = $t619 * $t620;
break 2;
} while (false);
$t621 = __loadF64($l1 + 2640);
$l32 = $t621;
} while (false);
do {
$t622 = (((int)(($l44 < (($l90 + $l32) + (-0.5))))) === 0);
if ($t622) { break 1; }
do {
$t623 = $l18;
if ($t623) { break 1; }
__copy($__bloodpdfEngineM, $l62, ($l10 + 3504) & 0xFFFFFFFF, 104);
break 11;
} while (false);
__copy($__bloodpdfEngineM, $l61, ($l10 + 3504) & 0xFFFFFFFF, 104);
break 9;
} while (false);
do {
do {
$l32 = $l88 - $l44;
$t624 = (((int)(($l32 > (0.0)))) === 0);
if ($t624) { break 1; }
$t625 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l32))[1]) & 9223372036854775807));
if ($t625) { break 1; }
$t626 = (((int)(($l32 <= (0.5)))) === 0);
if ($t626) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, $l61, ($l10 + 3504) & 0xFFFFFFFF, 104);
break 9;
} while (false);
$t627 = __loadF64($l10 + 3520);
$l47 = $t627;
__storeF64($l10 + 4080, $l47);
$t628 = __loadF64($l10 + 3512);
$l31 = $t628;
__storeF64($l10 + 4072, $l31);
$t629 = __loadF64($l10 + 3504);
$l88 = $t629;
__storeF64($l10 + 4064, $l88);
$t630 = __loadF64($l10 + 4568);
$l91 = $t630;
__storeF64($l10 + 4536, $l91);
$t631 = __loadF64($l10 + 4560);
__storeF64($l10 + 4528, $t631);
$t632 = __loadF64($l10 + 4552);
$l92 = $t632;
__storeF64($l10 + 4520, $l92);
__storeF64($l10 + 4088, $l44);
$l46 = $l44 - $l90;
__storeF64($l10 + 4544, (($l46 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l46))[1]) & 9223372036854775807))) ? (0.0) : $l46) : (0.0));
__storeI64($l10 + 4264, 0);
__storeI64($l10 + 4256, 0);
__storeI64($l10 + 4248, 0);
F789::run(($l10 + 4416) & 0xFFFFFFFF, ($l10 + 3504) & 0xFFFFFFFF, ($l10 + 4064) & 0xFFFFFFFF, ($l10 + 4520) & 0xFFFFFFFF, 1, 0, ($l10 + 4248) & 0xFFFFFFFF, $l17, $l19, $l27);
$t633 = __loadI32($l10 + 4504);
$t634 = F790::run($l19, $t633, ($l10 + 4584) & 0xFFFFFFFF, 1, 0);
__storeI32($l10 + 4504, $t634);
do {
$t635 = ($l4 === 0);
if ($t635) { break 1; }
__storeI3216($l10 + 4516, $l4);
$t636 = __loadI32($l10 + 3600);
__storeI32($l10 + 4512, $t636);
} while (false);
__storeF64($l10 + 4400, $l47);
__storeF64($l10 + 4392, $l31);
__storeF64($l10 + 4384, $l88);
__storeF64($l10 + 4368, $l91);
__storeF64($l10 + 4360, $l31);
__storeF64($l10 + 4352, $l92);
__storeF64($l10 + 4408, $l32);
$l32 = $l32 - $l89;
__storeF64($l10 + 4376, (($l32 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l32))[1]) & 9223372036854775807))) ? (0.0) : $l32) : (0.0));
__storeI64($l10 + 4184, 0);
__storeI64($l10 + 4176, 0);
__storeI64($l10 + 4168, 0);
$l18 = 0;
F789::run(($l10 + 4248) & 0xFFFFFFFF, ($l10 + 3504) & 0xFFFFFFFF, ($l10 + 4384) & 0xFFFFFFFF, ($l10 + 4352) & 0xFFFFFFFF, 0, 1, ($l10 + 4168) & 0xFFFFFFFF, $l17, $l19, $l27);
$t637 = __loadI32($l10 + 3536);
$t638 = __loadI64($l10 + 3552);
F141::run($t637, 0, $t638);
$t639 = __loadI32($l10 + 4336);
$t640 = F790::run($l19, $t639, ($l10 + 4584) & 0xFFFFFFFF, 0, 1);
__storeI32($l10 + 4336, $t640);
__copy($__bloodpdfEngineM, $l61, ($l10 + 4416) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l62, ($l10 + 4248) & 0xFFFFFFFF, 104);
break 5;
} while (false);
$l4 = 1;
$l36 = 1;
do {
$t641 = F777::run(($l10 + 3504) & 0xFFFFFFFF);
$t642 = (($t641 & 1) === 0);
if ($t642) { break 1; }
$t643 = __loadI32($l1 + 2816);
$l4 = $t643;
$l36 = (($l4 > 1)) ? $l4 : 1;
$t644 = __loadI32($l1 + 2812);
$l1 = $t644;
$l4 = (($l1 > 1)) ? $l1 : 1;
} while (false);
$t645 = __loadI32($l10 + 3536);
$l33 = $t645;
$l1 = ($l33 + 24) & 0xFFFFFFFF;
$l84 = __add64($l83, -1);
$l42 = 0;
$t646 = __loadF64($l10 + 4560);
$l91 = $t646;
$l31 = $l91;
$l46 = $l90;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t647 = ($l83 !== $l42);
if ($t647) { break 1; }
$l42 = $l83;
break 5;
} while (false);
do {
$t648 = __loadF64((($l1 + 4294967280) & 0xFFFFFFFF));
$l47 = $t648;
$l31 = $l47 - $l31;
$t649 = __loadF64($l1);
$t650 = $l46 + ((($l31 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l31))[1]) & 9223372036854775807))) ? (0.0) : $l31) : (0.0));
$l31 = $t649;
$l46 = $t650 + $l31;
$t651 = (((int)(((((($l84 === $l42)) ? $l89 : (0.0)) + $l46) <= $l32))) === 0);
if ($t651) { break 1; }
$l42 = __add64($l42, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l31 = $l31 + $l47;
continue 2;
} while (false);
break;
}
$t652 = $l18 | ((int)(!__ltu64($l42, $l4)));
if ($t652) { break 3; }
__copy($__bloodpdfEngineM, $l62, ($l10 + 3504) & 0xFFFFFFFF, 104);
break 8;
} while (false);
F41::run(853141783, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(853141783, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l1 = (int)(($l42 !== 0));
$t653 = $l18 | $l1;
if ($t653) { break 1; }
__copy($__bloodpdfEngineM, $l62, ($l10 + 3504) & 0xFFFFFFFF, 104);
break 6;
} while (false);
do {
$l93 = ($l1) ? $l42 : 1;
$t654 = __ltu64($l93, $l83);
if ($t654) { break 1; }
__copy($__bloodpdfEngineM, $l61, ($l10 + 3504) & 0xFFFFFFFF, 104);
break 5;
} while (false);
do {
$l42 = $l4;
$t655 = !__ltu64($l42, $l93);
if ($t655) { break 1; }
$l84 = $l36;
$l94 = __sub64($l83, $l93);
$t656 = !__ltu64($l94, $l84);
if ($t656) { break 1; }
$l84 = __sub64($l84, $l94);
$l94 = __sub64($l93, $l84);
$l94 = (__ltu64($l42, $l94)) ? $l94 : $l42;
$l93 = (__ltu64($l84, $l93)) ? ((__ltu64($l94, $l93)) ? $l94 : $l93) : $l42;
} while (false);
$l42 = 0;
__storeI64($l60, 0);
__storeI64($l60 + 8, 0);
$t657 = __loadI64($l10 + 3552);
$l95 = $t657;
__storeI64($l60 + 16, 0);
$l1 = 0;
F138::run(($l10 + 88) & 0xFFFFFFFF, 0, 0, 0, 104, $l93, 0, 1706283567);
__storeI32($l10 + 4228, 0);
$t658 = __loadI32($l10 + 88);
$l36 = $t658;
__storeI32($l10 + 4224, $l36);
$t659 = __loadI64($l10 + 104);
$l96 = $t659;
$l97 = 0;
do {
$t660 = ($l83 === $l93);
if ($t660) { break 1; }
F138::run(($l10 + 64) & 0xFFFFFFFF, 0, 0, 0, 104, __sub64($l83, $l93), 0, 1706283567);
$t661 = __loadI32($l10 + 64);
$l1 = $t661;
$t662 = __loadI64($l10 + 80);
$l97 = $t662;
} while (false);
__storeI32($l10 + 4204, 0);
__storeI32($l10 + 4200, $l1);
$l98 = 0;
$l94 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __mul32((($l42 & 0xFFFFFFFF)), 104);
$l18 = ($l33 + (__mul32((($l94 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l84 = $l94;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t663 = ($l83 === $l84);
if ($t663) { break 2; }
__copy($__bloodpdfEngineM, ($l10 + 4416) & 0xFFFFFFFF, $l18, 104);
do {
$t664 = ($l95 !== 0);
if ($t664) { break 1; }
F140::run(($l10 + 4416) & 0xFFFFFFFF);
} while (false);
do {
$t665 = !__ltu64($l94, $l93);
if ($t665) { break 1; }
do {
$t666 = __ltu64($l98, $l96);
if ($t666) { break 1; }
F68::run(($l10 + 32) & 0xFFFFFFFF, $l36, $l98, $l96, 104, 1706283567);
__storeI64($l10 + 4224, 0);
$t667 = __loadI32($l10 + 32);
$l36 = $t667;
__storeI32($l10 + 4224, $l36);
$t668 = __loadI64($l10 + 40);
$l96 = $t668;
} while (false);
$l94 = __add64($l84, 1);
__copy($__bloodpdfEngineM, ($l36 + (__mul32((($l98 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 4416) & 0xFFFFFFFF, 104);
$l98 = __add64($l98, 1);
continue 4;
} while (false);
do {
$t669 = __ltu64($l42, $l97);
if ($t669) { break 1; }
F68::run(($l10 + 48) & 0xFFFFFFFF, $l1, $l42, $l97, 104, 1706283567);
__storeI64($l10 + 4200, 0);
$t670 = __loadI32($l10 + 48);
$l1 = $t670;
__storeI32($l10 + 4200, $l1);
$t671 = __loadI64($l10 + 56);
$l97 = $t671;
} while (false);
__copy($__bloodpdfEngineM, ($l1 + $l4) & 0xFFFFFFFF, ($l10 + 4416) & 0xFFFFFFFF, 104);
$l84 = __add64($l84, 1);
$l18 = ($l18 + 104) & 0xFFFFFFFF;
$l4 = ($l4 + 104) & 0xFFFFFFFF;
$l42 = __add64($l42, 1);
continue 1;
}
} while (false);
break;
}
$t672 = __loadI64(0 + 437080);
$l84 = $t672;
$l93 = $l84 & 4294967295;
__storeI64(0 + 437080, ((($l93 === 4294967295)) ? 4294967295 : (__add64($l93, 1))) | ($l84 & -4294967296));
__storeI64($l10 + 4240, $l96);
__storeI64($l10 + 4216, $l97);
__storeI64($l10 + 4208, $l42);
__storeI64($l10 + 4232, $l98);
F142::run($l33, ($l33) ? ((($l95 === 0)) ? $l83 : 0) : $l83, $l95);
__storeI6432(0 + 437080, $l84);
$l83 = __add64($l98, -1);
$t673 = __ltu64($l98, $l83);
if ($t673) { break 2; }
$l18 = ($l36 + (__mul32((($l83 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t674 = __loadF64($l18 + 24);
$l32 = $t674;
$t675 = __loadF64($l18 + 8);
$l46 = $t675;
$t676 = __loadF64($l10 + 3520);
$l47 = $t676;
__storeF64($l10 + 4536, $l47);
$t677 = __loadF64($l10 + 3512);
$l31 = $t677;
__storeF64($l10 + 4528, $l31);
$t678 = __loadF64($l10 + 3504);
$l92 = $t678;
__storeF64($l10 + 4520, $l92);
$t679 = __loadF64($l10 + 4568);
$l99 = $t679;
__storeF64($l10 + 4400, $l99);
$t680 = __loadF64($l10 + 4552);
$l100 = $t680;
__storeF64($l10 + 4384, $l100);
__storeF64($l10 + 4392, $l91);
$l32 = ($l46 + $l32) - $l91;
$l32 = (($l32 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l32))[1]) & 9223372036854775807))) ? (0.0) : $l32) : (0.0);
__storeF64($l10 + 4408, $l32);
$l32 = $l90 + $l32;
__storeF64($l10 + 4544, (($l44 > $l32)) ? ((($l44 < $l88)) ? $l44 : $l32) : $l32);
F789::run(($l10 + 4248) & 0xFFFFFFFF, ($l10 + 3504) & 0xFFFFFFFF, ($l10 + 4520) & 0xFFFFFFFF, ($l10 + 4384) & 0xFFFFFFFF, 1, 0, ($l10 + 4224) & 0xFFFFFFFF, $l17, $l19, $l27);
$t681 = __loadI32($l10 + 4336);
$t682 = F790::run($l19, $t681, ($l10 + 4584) & 0xFFFFFFFF, 1, 0);
__storeI32($l10 + 4336, $t682);
$t683 = ($l42 === 0);
if ($t683) { break 3; }
$l18 = ($l1 + (__mul32((($l42 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t684 = __loadF64((($l18 + 4294967200) & 0xFFFFFFFF));
$t685 = __loadF64((($l18 + 4294967216) & 0xFFFFFFFF));
$t686 = __loadF64($l1 + 8);
$l44 = $t686;
$l32 = ($t684 + $t685) - $l44;
$l46 = (($l32 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l32))[1]) & 9223372036854775807))) ? (0.0) : $l32) : (0.0);
$l32 = $l31 - $l44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t687 = ($l42 === 0);
if ($t687) { break 2; }
F360::run($l1, 0.0, $l32, $l37, $l27);
$l42 = __add64($l42, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l10 + 4368, $l47);
__storeF64($l10 + 4360, $l31);
__storeF64($l10 + 4352, $l92);
__storeF64($l10 + 4184, $l99);
__storeF64($l10 + 4176, $l31);
__storeF64($l10 + 4168, $l100);
__storeF64($l10 + 4192, $l46);
__storeF64($l10 + 4376, $l89 + $l46);
$l18 = 0;
F789::run(($l10 + 4064) & 0xFFFFFFFF, ($l10 + 3504) & 0xFFFFFFFF, ($l10 + 4352) & 0xFFFFFFFF, ($l10 + 4168) & 0xFFFFFFFF, 0, 1, ($l10 + 4200) & 0xFFFFFFFF, $l17, $l19, $l27);
$t688 = __loadI32($l10 + 3536);
$t689 = __loadI64($l10 + 3544);
$t690 = __loadI64($l10 + 3552);
F141::run($t688, $t689, $t690);
$t691 = __loadI32($l10 + 4152);
$t692 = F790::run($l19, $t691, ($l10 + 4584) & 0xFFFFFFFF, 0, 1);
__storeI32($l10 + 4152, $t692);
__copy($__bloodpdfEngineM, $l61, ($l10 + 4248) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l62, ($l10 + 4064) & 0xFFFFFFFF, 104);
} while (false);
$l1 = 0;
break 5;
} while (false);
F38::run(853141783, 495);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(853141783, 580);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
$l18 = 1;
break 2;
} while (false);
$l1 = 1;
$l18 = 0;
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 2568) & 0xFFFFFFFF, ($l10 + 3392) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l10 + 3392) & 0xFFFFFFFF, 0, 111);
__copy($__bloodpdfEngineM, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 3280) & 0xFFFFFFFF, 111);
__fill($__bloodpdfEngineM, ($l10 + 3280) & 0xFFFFFFFF, 0, 111);
do {
do {
do {
do {
$t693 = $l1;
if ($t693) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 3064) & 0xFFFFFFFF, $l67, 104);
$l42 = $l35;
do {
$t694 = (($l29 & 255) === 0);
if ($t694) { break 1; }
$l42 = __sub64($l59, $l35);
$t695 = __ltu64($l59, $l42);
if ($t695) { break 7; }
} while (false);
$t696 = __loadF64($l10 + 3088);
$l32 = $t696;
$t697 = __loadF64($l10 + 3632);
$t698 = __loadF64($l10 + 3064);
$l30 = $l45 + $l30;
$t699 = __loadF64($l10 + 3072);
F360::run(($l10 + 3064) & 0xFFFFFFFF, ($t697 + ($l48 + ($l43 * (__u64tof($l42))))) - $t698, $l30 - $t699, $l37, $l27);
F361::run($l0, ($l10 + 3064) & 0xFFFFFFFF, $l15);
$l4 = (int)(__ltu64($l85, $l35));
$l30 = $l30 + $l32;
$t700 = F55::run($l40, $l30 - $l28);
$l40 = $t700;
$t701 = __loadI32($l10 + 3840);
$l1 = $t701;
do {
$t702 = __loadI64($l10 + 3848);
$l42 = $t702;
$t703 = __loadI64($l10 + 3856);
$l83 = $t703;
$t704 = __ltu64($l42, $l83);
if ($t704) { break 1; }
F68::run(($l10 + 16) & 0xFFFFFFFF, $l1, $l42, $l83, 104, 1185129941);
__storeI64($l10 + 3840, 0);
$t705 = __loadI32($l10 + 16);
$l1 = $t705;
__storeI32($l10 + 3840, $l1);
$t706 = __loadI64($l10 + 24);
__storeI64($l10 + 3856, $t706);
} while (false);
$l85 = ($l4) ? $l35 : $l85;
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l42 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 3064) & 0xFFFFFFFF, 104);
__storeI64($l10 + 3848, __add64($l42, 1));
$t707 = $l18;
if ($t707) { break 2; }
__copy($__bloodpdfEngineM, $l66, $l63, 104);
do {
$t708 = __loadI328U($l10 + 4888);
$t709 = ($t708 !== 1);
if ($t709) { break 1; }
F364::run(($l10 + 4888) & 0xFFFFFFFF);
} while (false);
__storeI328($l10 + 4888, 1);
__copy($__bloodpdfEngineM, $l21, ($l10 + 2456) & 0xFFFFFFFF, 111);
$l35 = __add64($l35, 1);
$t710 = ($l35 === 0);
if ($t710) { break 7; }
$t711 = __ltu64($l35, $l58);
if ($t711) { break 3; }
break 9;
} while (false);
$t712 = $l18;
if ($t712) { break 9; }
__copy($__bloodpdfEngineM, $l65, $l63, 104);
do {
$t713 = __loadI328U($l10 + 4888);
$t714 = ($t713 !== 1);
if ($t714) { break 1; }
F364::run(($l10 + 4888) & 0xFFFFFFFF);
} while (false);
__storeI328($l10 + 4888, 1);
__copy($__bloodpdfEngineM, $l21, ($l10 + 2344) & 0xFFFFFFFF, 111);
$l35 = __add64($l35, 1);
$t715 = ($l35 === 0);
if ($t715) { break 7; }
$t716 = !__ltu64($l35, $l58);
if ($t716) { break 8; }
$l16 = 0;
$l41 = 0.0;
$t717 = F55::run($l40, $l87);
$l40 = $t717;
break 3;
} while (false);
$l12 = 1;
$t718 = __loadF64($l10 + 3624);
$l41 = $t718;
break 3;
} while (false);
$l16 = 0;
$l41 = 0.0;
} while (false);
$l12 = 0;
$l30 = $l28;
break 6;
} while (false);
$l16 = $l39;
break 5;
} while (false);
F38::run(592564970, 987);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(592564970, 1060);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(592564970, 1107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 1;
$l34 = 1;
$l33 = 1;
break 10;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t719 = __loadI328U($l10 + 4888);
$l18 = $t719;
$l34 = $l18;
$l33 = $l18;
$l4 = $l18;
continue 1;
}
} while (false);
F38::run(592564970, 634);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(592564970, 561);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(592564970, 418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t720 = $l12;
if ($t720) { break 5; }
} while (false);
$t721 = __loadI328U($l0 + 5205);
$t722 = $t721;
if ($t722) { break 4; }
} while (false);
do {
$t723 = ($l81 === 0);
if ($t723) { break 1; }
F70::run($l23);
} while (false);
$t724 = __loadI32($l10 + 3840);
F142::run($t724, $l42, $l84);
F388::run($l0);
continue 11;
} while (false);
$l12 = 1;
} while (false);
__storeI64($l10 + 3872, $l50);
__storeI64($l10 + 3880, $l80);
$l3 = ((int)((($l33 & 255) !== 0))) | ((int)(__ltu64($l13, $l51)));
do {
$t725 = (($l12 & 1) === 0);
if ($t725) { break 1; }
$t726 = (((int)(($l41 > (0.0)))) === 0);
if ($t726) { break 1; }
$t727 = $l3;
if ($t727) { break 1; }
$t728 = F54::run($l49, $l41 + ($l30 - $l28));
$t729 = F55::run($l40, $t728);
$l40 = $t729;
} while (false);
$l30 = ($l3) ? ((($l49 > $l40)) ? $l49 : $l40) : $l40;
do {
do {
do {
$t730 = ($l85 === 0);
if ($t730) { break 1; }
$t731 = ($l30 > (0.0));
if ($t731) { break 2; }
} while (false);
$l30 = $l28 + $l30;
break 2;
} while (false);
$l35 = 0;
do {
do {
$t732 = $l29 & 255;
if ($t732) { break 1; }
$l51 = 0;
break 2;
} while (false);
$l51 = __sub64($l59, $l85);
$t733 = __ltu64($l59, $l51);
if ($t733) { break 4; }
$l85 = (__ltu64($l59, $l51)) ? $l51 : $l59;
} while (false);
$l85 = __sub64($l51, $l85);
$l30 = $l28 + $l30;
$l1 = __mul32((($l75 & 0xFFFFFFFF)), 24);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l42 = __add64($l75, $l35);
$t734 = ((__add64($l85, $l35)) === 0);
if ($t734) { break 2; }
do {
$t735 = __ltu64($l42, $l81);
if ($t735) { break 1; }
$t736 = ((__add64($l42, 1)) === 0);
if ($t736) { break 7; }
F68::run($l10, $l23, $l42, $l81, 24, 1185129941);
$t737 = __loadI32($l10);
$l23 = $t737;
$t738 = __loadI64($l10 + 8);
$l81 = $t738;
} while (false);
$l12 = ($l23 + $l1) & 0xFFFFFFFF;
__storeF64($l12, $l57 + ($l52 + ($l48 + ($l43 * (__u64tof((__add64($l51, $l35))))))));
__storeF64((($l12 + 16) & 0xFFFFFFFF), $l30);
__storeF64((($l12 + 8) & 0xFFFFFFFF), $l28);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
$l75 = $l42;
} while (false);
$l14 = 1;
$l33 = 0;
$l4 = 0;
$l39 = 0;
$t739 = ($l3 === 0);
if ($t739) { continue 8; }
} while (false);
$t740 = __loadF64($l10 + 2256);
__storeF64($l10 + 2832, $t740);
__storeF64($l10 + 2824, $l77);
$t741 = __loadF64($l10 + 3928);
__storeF64($l10 + 2800, $t741);
__storeF64($l10 + 2784, $l48);
$t742 = __loadF64($l10 + 2240);
__storeF64($l10 + 2816, $l79 + $t742);
__storeF64($l10 + 2792, $l82);
$l28 = $l30 - $l82;
$l12 = ((int)(!__ltu64($l13, $l54))) & ((int)((($l34 & 255) === 0)));
$l32 = ($l12) ? $l55 : (($l72) ? $l55 : (0.0));
$l28 = ($l73 + ((($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0))) + $l32;
$l30 = ($l12) ? $l28 : ((($l76 > $l28)) ? $l76 : $l28);
__storeF64($l10 + 2840, $l30);
$l28 = ($l30 - $l73) - $l32;
__storeF64($l10 + 2808, (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0));
do {
$t743 = ($l38 === 0);
if ($t743) { break 1; }
F379::run($l0, ($l10 + 2240) & 0xFFFFFFFF, $l15, $l77);
} while (false);
F789::run(($l10 + 2680) & 0xFFFFFFFF, ($l10 + 2240) & 0xFFFFFFFF, ($l10 + 2816) & 0xFFFFFFFF, ($l10 + 2784) & 0xFFFFFFFF, $l71, $l12, ($l10 + 3840) & 0xFFFFFFFF, $l17, $l19, $l27);
$t744 = F254::run(($l10 + 2680) & 0xFFFFFFFF, $l27);
$l35 = $t744;
$t745 = __loadI64($l0 + 4736);
$l42 = $t745;
$t746 = !__ltu64($l35, $l42);
if ($t746) { break 3; }
$t747 = __loadI32($l0 + 4728);
$l1 = $t747;
do {
$t748 = __loadI64($l0 + 4744);
$t749 = ($t748 !== 0);
if ($t749) { break 1; }
__storeI64($l10 + 3968, 0);
__storeI64($l10 + 3984, 0);
__storeI64($l10 + 3976, $l42);
__storeI32($l10 + 3968, $l1);
F255::run(($l10 + 3968) & 0xFFFFFFFF, $l42, $l42, 1185129941);
$t750 = __loadI32($l10 + 3968);
$l1 = $t750;
__storeI32($l27, $l1);
$t751 = __loadI64($l10 + 3976);
__storeI64($l27 + 8, $t751);
$t752 = __loadI64($l10 + 3984);
__storeI64($l27 + 16, $t752);
} while (false);
$l3 = __mul32((($l35 & 0xFFFFFFFF)), 672);
$l8 = ($l1 + $l3) & 0xFFFFFFFF;
$l1 = ($l8 + 456) & 0xFFFFFFFF;
do {
$t753 = __loadI64($l8 + 472);
$t754 = ($t753 === 0);
if ($t754) { break 1; }
$t755 = __loadI6432U($l1);
F70::run($t755);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
do {
$t756 = __loadI32($l27);
$l1 = ($t756 + $l3) & 0xFFFFFFFF;
$t757 = __loadI64($l1 + 496);
$t758 = ($t757 === 0);
if ($t758) { break 1; }
$t759 = __loadI6432U($l1 + 480);
F70::run($t759);
} while (false);
__storeI64($l1 + 496, $l81);
__storeI64($l1 + 488, $l75);
__storeI32($l1 + 484, 0);
__storeI32($l1 + 480, $l23);
$t760 = __loadI64($l0 + 4760);
$l35 = $t760;
$t761 = !__ltu64($l15, $l35);
if ($t761) { break 4; }
$t762 = __loadI32($l0 + 4752);
$l1 = $t762;
do {
$t763 = __loadI64($l0 + 4768);
$t764 = ($t763 !== 0);
if ($t764) { break 1; }
__storeI64($l10 + 3944, 0);
__storeI64($l10 + 3960, 0);
__storeI64($l10 + 3952, $l35);
__storeI32($l10 + 3944, $l1);
F363::run(($l10 + 3944) & 0xFFFFFFFF, $l35, $l35, 1185129941);
$t765 = __loadI32($l10 + 3944);
$l1 = $t765;
__storeI32($l0 + 4752, $l1);
$t766 = __loadI64($l10 + 3952);
__storeI64($l0 + 4760, $t766);
$t767 = __loadI64($l10 + 3960);
__storeI64($l0 + 4768, $t767);
} while (false);
F272::run(((($l1 + (__mul32($l15, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 2680) & 0xFFFFFFFF);
$l71 = 0;
__storeI328($l0 + 5205, 0);
$t768 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l30 + $t768);
$t769 = $l12;
if ($t769) { continue 9; }
F388::run($l0);
$t770 = __loadI6432U($l0 + 5168);
F390::run($l0, $l5, $l6, $l7, $l9, $t770);
continue 9;
} while (false);
F38::run(592564970, 1337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(592564970, 1368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(592564970, 1504);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(592564970, 1520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t771 = ($l80 !== 0);
if ($t771) { break 1; }
__storeI64($l10 + 4040, 0);
__storeI64($l10 + 4056, 0);
__storeI64($l10 + 4048, $l50);
__storeI32($l10 + 4040, $l8);
F788::run(($l10 + 4040) & 0xFFFFFFFF, $l50, $l50, 1185129941);
__storeI64($l10 + 3864, 0);
$t772 = __loadI32($l10 + 4040);
$l8 = $t772;
__storeI32($l10 + 3864, $l8);
$t773 = __loadI64($l10 + 4056);
$l80 = $t773;
$t774 = __loadI64($l10 + 4048);
$l50 = $t774;
} while (false);
$l12 = ($l8 + $l1) & 0xFFFFFFFF;
$t775 = __loadI328U($l12);
$l3 = $t775;
__storeI328($l12, 0);
do {
$t776 = ($l3 === 0);
if ($t776) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 3704) & 0xFFFFFFFF, ($l12 + 8) & 0xFFFFFFFF, 104);
$t777 = __loadF64($l10 + 3832);
$t778 = __loadF64($l10 + 3704);
$l30 = $l30 + $l32;
$t779 = __loadF64($l10 + 3712);
F360::run(($l10 + 3704) & 0xFFFFFFFF, ($l48 + $t777) - $t778, $l30 - $t779, $l37, $l27);
F361::run($l0, ($l10 + 3704) & 0xFFFFFFFF, $l15);
$t780 = __loadI32($l10 + 3840);
$l12 = $t780;
$t781 = __loadF64($l10 + 3824);
$l31 = $t781;
do {
$t782 = __ltu64($l42, $l84);
if ($t782) { break 1; }
F68::run(($l10 + 160) & 0xFFFFFFFF, $l12, $l42, $l84, 104, 1185129941);
__storeI64($l10 + 3840, 0);
$t783 = __loadI32($l10 + 160);
$l12 = $t783;
__storeI32($l10 + 3840, $l12);
$t784 = __loadI64($l10 + 168);
$l84 = $t784;
} while (false);
$l30 = $l28 + $l30;
__copy($__bloodpdfEngineM, ($l12 + (__mul32((($l42 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 3704) & 0xFFFFFFFF, 104);
$l42 = __add64($l42, 1);
$l14 = 1;
} while (false);
$l25 = ($l25 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l83 = __add64($l83, -1);
$l13 = __add64($l13, 1);
continue 1;
}
break;
}
break;
}
break;
}
} while (false);
F41::run(592564970, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(592564970, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1903025958, 936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 866);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 847);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1903025958, 819);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 766);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 623);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
do {
$t785 = ($l14 + 4294967292) & 0xFFFFFFFF;
if ($t785 === 0) { break 2; } elseif ($t785 === 1) { break 3; } elseif ($t785 === 2) { break 1; } else { break 4; }
} while (false);
$t786 = __loadI328U($l1);
$l19 = $t786;
$l11 = 0;
__storeI328($l1, 0);
do {
$t787 = ($l19 === 0);
if ($t787) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 4888) & 0xFFFFFFFF, $l16, 104);
F791::run($l0, ($l10 + 4888) & 0xFFFFFFFF, $l2, $l5, $l6, $l7, $l8, $l9);
} while (false);
__storeI328($l0 + 5204, 1);
F553::run($l0, $l26);
break 10;
} while (false);
$t788 = (($l23 & 255) > 1);
if ($t788) { break 2; }
} while (false);
$t789 = __loadI328U($l1);
$l12 = $t789;
$l11 = 0;
__storeI328($l1, 0);
$t790 = ($l12 === 0);
if ($t790) { break 3; }
__copy($__bloodpdfEngineM, ($l10 + 3168) & 0xFFFFFFFF, $l16, 104);
$l13 = 0;
__storeI64($l10 + 3200, 0);
__storeI64($l10 + 3208, 0);
__storeI64($l10 + 3216, 0);
$t791 = __loadI64($l1 + 40);
$l35 = $t791;
__storeI64($l10 + 4352, $l35);
$t792 = __loadI64($l1 + 48);
$l85 = $t792;
__storeI64($l10 + 4360, $l85);
$t793 = __loadI64($l1 + 56);
__storeI64($l10 + 4368, $t793);
$l12 = ($l35 & 0xFFFFFFFF);
do {
$t794 = ($l85 === 0);
if ($t794) { break 1; }
$l1 = ($l12 + 4294967192) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t795 = ($l85 !== $l13);
if ($t795) { break 1; }
$l13 = $l85;
break 3;
} while (false);
$l13 = __add64($l13, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t796 = F792::run($l1, $l17, $l19);
$t797 = (($t796 & 1) === 0);
if ($t797) { continue 1; }
break;
}
$l13 = __add64($l13, -1);
} while (false);
do {
$t798 = __loadI64($l0 + 3728);
$t799 = __loadI32($l10 + 3252);
$l66 = $t799;
$l59 = $l66;
$t800 = !__ltu64($l59, $t798);
if ($t800) { break 1; }
$t801 = __loadI32($l0 + 3720);
$t802 = __loadI328U((($t801 + (__mul32($l66, 2936))) & 0xFFFFFFFF) + 2898);
$l39 = $t802;
do {
$t803 = __loadI328U($l10 + 3270);
$t804 = ($t803 === 5);
if ($t804) { break 1; }
$t805 = F377::run($l0);
$l28 = $t805;
$t806 = __loadF64($l10 + 3192);
$l30 = $t806;
$t807 = ($l30 > ($l28 + (0.5)));
if ($t807) { break 1; }
do {
$t808 = !__ltu64($l13, $l85);
if ($t808) { break 1; }
$t809 = (($l39 & 255) === 2);
if ($t809) { break 1; }
$t810 = F350::run($l0);
$t811 = ($l30 > ($t810 + (0.5)));
if ($t811) { break 2; }
} while (false);
__storeI64($l10 + 4184, 0);
__storeI64($l10 + 4176, 0);
__storeI64($l10 + 4168, 0);
$l67 = 0;
break 5;
} while (false);
__storeI64($l10 + 4168, 0);
do {
$t812 = __loadI32($l0 + 5192);
$l1 = ($t812 + 1) & 0xFFFFFFFF;
$t813 = ($l1 === 0);
if ($t813) { break 1; }
__storeI32($l0 + 5192, $l1);
__storeI64($l10 + 4352, 0);
$l4 = 0;
$t814 = __loadI64($l10 + 4368);
$l51 = $t814;
$l13 = $l85;
$l1 = $l12;
$l25 = 0;
$l18 = 0;
$l58 = 0;
$l42 = 0;
$l54 = 0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t815 = ($l13 === 0);
if ($t815) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 3280) & 0xFFFFFFFF, $l1, 104);
do {
$t816 = ($l51 !== 0);
if ($t816) { break 1; }
F140::run(($l10 + 3280) & 0xFFFFFFFF);
} while (false);
$t817 = __loadI64($l0 + 3728);
$t818 = __loadI32($l10 + 3364);
$l3 = $t818;
$t819 = !__ltu64($l3, $t817);
if ($t819) { break 2; }
do {
$t820 = __loadI32($l0 + 3720);
$t821 = __loadI328U((($t820 + (__mul32($l3, 2936))) & 0xFFFFFFFF) + 2852);
$t822 = ($t821 !== 2);
if ($t822) { break 1; }
do {
do {
$t823 = !__ltu64($l42, $l58);
if ($t823) { break 1; }
$l3 = $l4;
break 2;
} while (false);
F68::run(($l10 + 552) & 0xFFFFFFFF, $l4, $l42, $l58, 104, 2668262901);
__storeI64($l10 + 4168, 0);
$t824 = __loadI32($l10 + 552);
$l3 = $t824;
__storeI32($l10 + 4168, $l3);
$t825 = __loadI64($l10 + 560);
$l58 = $t825;
$l4 = $l3;
} while (false);
$l50 = $l42;
$l42 = __add64($l42, 1);
break 6;
} while (false);
$t826 = !__ltu64($l35, $l54);
if ($t826) { break 3; }
$l3 = $l25;
break 4;
} while (false);
$t827 = __loadI64(0 + 437080);
$l13 = $t827;
$l50 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l50 === 4294967295)) ? 4294967295 : (__add64($l50, 1))) | ($l13 & -4294967296));
__storeI64($l10 + 4368, $l54);
__storeI64($l10 + 4360, $l35);
__storeI64($l10 + 4184, $l58);
__storeI64($l10 + 4176, $l42);
F142::run($l12, ($l12) ? ((($l51 === 0)) ? $l85 : 0) : $l85, $l51);
__storeI6432(0 + 437080, $l13);
$l67 = 1;
$l12 = $l18;
$l85 = $l35;
break 10;
} while (false);
F41::run(1334131450, 95);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F68::run(($l10 + 568) & 0xFFFFFFFF, $l25, $l35, $l54, 104, 2668262901);
__storeI64($l10 + 4352, 0);
$t828 = __loadI32($l10 + 568);
$l3 = $t828;
__storeI32($l10 + 4352, $l3);
$t829 = __loadI64($l10 + 576);
$l54 = $t829;
$l25 = $l3;
} while (false);
$l50 = $l35;
$l18 = $l3;
$l35 = __add64($l35, 1);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l50 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 3280) & 0xFFFFFFFF, 104);
$l13 = __add64($l13, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F38::run(1334131450, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t830 = __loadI64($l10 + 4368);
F142::run($l12, 0, $t830);
__copy($__bloodpdfEngineM, ($l10 + 4888) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, 104);
F793::run($l0, ($l10 + 4888) & 0xFFFFFFFF, $l2);
break 3;
} while (false);
do {
$t831 = (($l25 & 1) === 0);
if ($t831) { break 1; }
F781::run($l0, $l1, $l2, $l5, $l6, $l7, $l9);
__storeI328($l0 + 5204, 1);
break 7;
} while (false);
$t832 = __loadI328U($l1);
$l8 = $t832;
$l23 = 0;
__storeI328($l1, 0);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t833 = ($l8 === 0);
if ($t833) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 1104) & 0xFFFFFFFF, $l16, 104);
$t834 = __loadI64($l0 + 4440);
$t835 = __loadI32($l10 + 1192);
$l12 = $t835;
$t836 = __ltu64($l12, $t834);
if ($t836) { break 2; }
F41::run(229756985, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l10 + 962, 0);
__storeI64($l10 + 954, 0);
__storeI64($l10 + 946, 0);
$l46 = -1.0;
$l48 = 0.0;
$l24 = 0;
$l34 = 0;
$l15 = 0;
$l49 = 0.0;
$l41 = 0.0;
$l43 = 0.0;
$l30 = 0.0;
$l40 = 0.0;
$l45 = 0.0;
break 2;
} while (false);
$t837 = __loadI64($l0 + 3728);
$l13 = $t837;
$t838 = __loadI32($l10 + 1188);
$l7 = $t838;
$t839 = !__ltu64($l7, $l13);
if ($t839) { break 2; }
$t840 = __loadI32($l1 + 92);
$l11 = $t840;
$t841 = !__ltu64($l11, $l13);
if ($t841) { break 3; }
$t842 = __loadI32($l0 + 4432);
$l12 = ($t842 + (__mul32($l12, 96))) & 0xFFFFFFFF;
$t843 = __loadI32($l0 + 4728);
$l39 = $t843;
$t844 = __loadI64($l0 + 4736);
$l13 = $t844;
$l18 = (($l13 === 0)) ? 437376 : $l39;
$t845 = __loadI32($l0 + 3720);
$l25 = $t845;
$l11 = ($l25 + (__mul32($l11, 2936))) & 0xFFFFFFFF;
$l5 = 2294967296;
do {
$t846 = __loadI32($l1 + 100);
$l4 = $t846;
$t847 = ($l4 === 4294967295);
if ($t847) { break 1; }
$t848 = !__ltu64($l4, $l13);
if ($t848) { break 1; }
$t849 = __loadI32((($l18 + (__mul32($l4, 672))) & 0xFFFFFFFF) + 640);
$l5 = $t849;
} while (false);
$t850 = __loadF64($l12 + 48);
$l31 = $t850;
$t851 = __loadF64($l12 + 80);
$l45 = $t851;
$t852 = __loadF64($l12 + 32);
$l47 = $t852;
$t853 = __loadF64($l12 + 64);
$l48 = $t853;
$l4 = __mul32($l7, 2936);
$t854 = __loadF64($l12 + 88);
$l40 = $t854;
$t855 = __loadF64($l12 + 72);
$l49 = $t855;
$t856 = __loadF64($l12 + 56);
$l41 = $t856;
$t857 = __loadF64($l12 + 40);
$l43 = $t857;
$t858 = __loadF64($l12 + 24);
$l44 = $t858;
$t859 = __loadF64($l12 + 8);
$l86 = $t859;
do {
do {
$t860 = __loadI328U((($l11 + 2852) & 0xFFFFFFFF));
$l12 = $t860;
$t861 = ($l12 > 4);
if ($t861) { break 1; }
$l34 = 1;
$t862 = ((1 << ($l12 & 31)) & 0xFFFFFFFF) & 22;
if ($t862) { break 2; }
} while (false);
$l34 = 1;
$t863 = F794::run($l11, $l5);
$t864 = $t863 & 1;
if ($t864) { break 1; }
$t865 = __loadI328U($l11 + 2854);
$t866 = $t865;
if ($t866) { break 1; }
$t867 = __loadI328U($l11 + 2855);
$t868 = $t867;
if ($t868) { break 1; }
$t869 = __loadI328U($l11 + 2856);
$l34 = (int)(($t869 !== 0));
} while (false);
$l11 = ($l25 + $l4) & 0xFFFFFFFF;
$t870 = F378::run(($l10 + 1104) & 0xFFFFFFFF, $l17, $l19, $l18, $l13);
$l7 = $t870;
$l12 = 0;
do {
$t871 = __loadI32($l10 + 1196);
$l4 = $t871;
$t872 = ($l4 === 4294967295);
if ($t872) { break 1; }
$l12 = 0;
$t873 = !__ltu64($l4, $l13);
if ($t873) { break 1; }
$t874 = __loadI64((($l39 + (__mul32($l4, 672))) & 0xFFFFFFFF) + 248);
$l12 = (int)(($t874 !== 0));
} while (false);
$l7 = $l34 | $l7;
$t875 = __loadI328U($l11 + 2852);
$l4 = $t875;
$t876 = __loadF64($l10 + 1112);
$l30 = $t876;
$t877 = __loadI3216U($l10 + 1204);
$l25 = $t877;
F175::run(($l10 + 3392) & 0xFFFFFFFF, $l16, $l19, $l18, $l13);
$l18 = (int)(($l25 !== 0));
$l46 = -1.0;
do {
$t878 = __loadI328U((($l11 + 1336) & 0xFFFFFFFF));
$t879 = $t878;
if ($t879) { break 1; }
$l46 = $l86 + ($l44 + ($l43 + ($l41 + ($l49 + $l40))));
} while (false);
$l5 = ($l1 + 1) & 0xFFFFFFFF;
$l40 = $l45 + $l31;
$l45 = $l48 + $l47;
$l15 = $l7 & 1;
$l24 = (int)(($l4 !== 0));
$l25 = $l12 | $l18;
$t880 = __loadI64($l10 + 1144);
$l13 = $t880;
$t881 = __loadI32($l10 + 1136);
$l12 = ((((__mul32((($l13 & 0xFFFFFFFF)), 104)) + $t881) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l18 = ($l10 + 1136) & 0xFFFFFFFF;
$t882 = __loadI328U($l11 + 2917);
$l23 = $t882;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t883 = (((int)(($l13 === 0))) === 0);
if ($t883) { break 1; }
$l48 = 0.0;
break 3;
} while (false);
$t884 = __loadI64($l0 + 3728);
$t885 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l11 = $t885;
$t886 = !__ltu64($l11, $t884);
if ($t886) { break 6; }
do {
do {
$t887 = __loadI32($l0 + 3720);
$l11 = ($t887 + (__mul32($l11, 2936))) & 0xFFFFFFFF;
$t888 = __loadI328U($l11 + 2852);
$t889 = ($t888 === 2);
if ($t889) { break 1; }
$t890 = __loadI328U($l11 + 2901);
$t891 = ($t890 === 0);
if ($t891) { break 2; }
} while (false);
$l13 = __add64($l13, -1);
$l12 = ($l12 + 4294967192) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t892 = __loadI32((($l12 + 88) & 0xFFFFFFFF));
F233::run(($l10 + 4888) & 0xFFFFFFFF, $t892, $l19);
$l48 = 0.0;
$t893 = __loadF64($l10 + 4904);
$l31 = $t893;
$t894 = (((int)(($l31 > (0.0)))) === 0);
if ($t894) { break 1; }
$t895 = __loadF64($l10 + 3400);
$t896 = __loadF64($l10 + 3416);
$t897 = __loadF64($l12 + 8);
$t898 = __loadF64($l12 + 24);
$t899 = F620::run((($t895 + $t896) - $t897) - $t898, 0.0, $l31);
$l48 = $t899;
} while (false);
$t900 = __loadI32($l0 + 5168);
$t901 = F359::run($l0);
$t902 = __loadF64($l0 + 5112);
F379::run($l0, ($l10 + 1104) & 0xFFFFFFFF, $t900, $t901 + $t902);
$t903 = __loadI64($l18);
$l13 = $t903;
__storeI64($l18, 0);
$t904 = __loadI64($l18 + 8);
$l35 = $t904;
__storeI64($l18 + 8, 0);
$t905 = __loadI64($l18 + 16);
$l42 = $t905;
__storeI64($l18 + 16, 0);
__storeI64($l10 + 3296, $l42);
__storeI64($l10 + 3288, $l35);
__storeI64($l10 + 3280, $l13);
do {
do {
do {
$t906 = $l4;
if ($t906) { break 1; }
$t907 = ((($l7 | $l25) & 1) === 0);
if ($t907) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 4895) & 0xFFFFFFFF, ($l10 + 1104) & 0xFFFFFFFF, 104);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l5, ($l10 + 4888) & 0xFFFFFFFF, 111);
break 2;
} while (false);
F141::run(0, 0, 0);
} while (false);
$t908 = __loadI64($l10 + 3280);
__storeI64($l10 + 946, $t908);
$t909 = __loadI64($l10 + 3288);
__storeI64($l10 + 954, $t909);
$t910 = __loadI64($l10 + 3296);
__storeI64($l10 + 962, $t910);
$t911 = __loadF64($l10 + 3400);
$l43 = $t911;
$t912 = __loadF64($l10 + 3416);
$l49 = $l43 + $t912;
$t913 = __loadF64($l10 + 3392);
$l41 = $t913;
} while (false);
$t914 = __loadI64($l10 + 946);
$l13 = $t914;
__storeI64($l10 + 946, 0);
__storeI64($l10 + 920, $l13);
$t915 = __loadI64($l10 + 954);
$l13 = $t915;
__storeI64($l10 + 954, 0);
__storeI64($l10 + 928, $l13);
$t916 = __loadI64($l10 + 962);
$l13 = $t916;
__storeI64($l10 + 962, 0);
__storeI64($l10 + 936, $l13);
do {
$t917 = $l8;
if ($t917) { break 1; }
$t918 = __loadI32($l10 + 920);
$t919 = __loadI64($l10 + 928);
$t920 = __loadI64($l10 + 936);
F142::run($t918, $t919, $t920);
$l11 = 0;
break 14;
} while (false);
do {
$t921 = (((int)(($l45 > (0.0)))) === 0);
if ($t921) { break 1; }
$t922 = F350::run($l0);
$t923 = (((int)(($l45 > $t922))) === 0);
if ($t923) { break 1; }
$t924 = __loadI328U($l0 + 5205);
$t925 = $t924;
if ($t925) { break 1; }
F388::run($l0);
} while (false);
do {
$l38 = ($l15 | $l24) | $l34;
$t926 = ($l38 === 0);
if ($t926) { break 1; }
$t927 = __loadI32($l0 + 5192);
$l12 = ($t927 + 1) & 0xFFFFFFFF;
$t928 = ($l12 === 0);
if ($t928) { break 5; }
__storeI32($l0 + 5192, $l12);
} while (false);
$t929 = __loadI64($l0 + 4760);
$l13 = $t929;
$t930 = __loadI32($l0 + 5168);
$l37 = $t930;
$l42 = $l37;
$t931 = !__ltu64($l42, $l13);
if ($t931) { break 5; }
$t932 = __loadF64($l0 + 5112);
$l47 = $t932;
$t933 = __loadI32($l0 + 4752);
$l12 = __mul32($l37, 896);
$t934 = __loadI64((($t933 + $l12) & 0xFFFFFFFF) + 600);
$l83 = $t934;
do {
$t935 = $l15;
if ($t935) { break 1; }
$l33 = 0;
$l58 = 0;
$l54 = 0;
break 7;
} while (false);
$l58 = __sub64($l13, $l42);
$l12 = ($l12 + 600) & 0xFFFFFFFF;
$l54 = 0;
$l33 = 0;
$l11 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t936 = ($l58 === $l13);
if ($t936) { break 7; }
$t937 = __loadI32($l0 + 4752);
$t938 = __loadI64((($t937 + $l12) & 0xFFFFFFFF));
$l35 = $t938;
do {
$t939 = __ltu64($l13, $l54);
if ($t939) { break 1; }
F68::run(($l10 + 432) & 0xFFFFFFFF, $l33, $l13, $l54, 8, 3806051917);
$t940 = __loadI32($l10 + 432);
$l33 = $t940;
$t941 = __loadI64($l10 + 440);
$l54 = $t941;
} while (false);
__storeI64((($l33 + $l11) & 0xFFFFFFFF), $l35);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l12 = ($l12 + 896) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
F41::run(229756985, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(262239600, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(229756985, 152);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1903025958, 1162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 1174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t942 = __loadF64($l0 + 5144);
$l87 = $t942;
$t943 = __loadF64($l0 + 5136);
$l89 = $t943;
$t944 = __loadI32($l0 + 5176);
$l62 = $t944;
do {
do {
do {
do {
do {
do {
do {
do {
$t945 = ($l24 === 0);
if ($t945) { break 1; }
__storeI32($l0 + 5176, $l37);
$t946 = __loadI64($l0 + 4760);
$t947 = !__ltu64($l42, $t946);
if ($t947) { break 2; }
$t948 = __loadI32($l0 + 4752);
$t949 = __loadF64((($t948 + (__mul32($l37, 896))) & 0xFFFFFFFF) + 816);
$l31 = $t949;
__storeF64($l0 + 5144, $l30);
__storeF64($l0 + 5136, $l47 + $l31);
} while (false);
$t950 = __loadF64($l0 + 5128);
$l44 = $t950;
$t951 = __loadF64($l0 + 5120);
$l86 = $t951;
do {
$t952 = (($l22 & 1) === 0);
if ($t952) { break 1; }
__storeF64($l0 + 5128, $l40 + $l44);
__storeF64($l0 + 5120, $l45 + $l86);
} while (false);
$t953 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l45 + $t953);
do {
$t954 = (((int)(($l45 > (0.0)))) === 0);
if ($t954) { break 1; }
__storeI328($l0 + 5205, 0);
$t955 = ($l36 === 0);
if ($t955) { break 1; }
__storeI328($l0 + 5204, 1);
} while (false);
do {
$t956 = __loadI328U($l1);
$t957 = ($t956 === 0);
if ($t957) { break 1; }
$l12 = 0;
do {
$t958 = __loadI32($l1 + 100);
$l11 = $t958;
$t959 = ($l11 === 4294967295);
if ($t959) { break 1; }
$t960 = __loadI64($l0 + 4736);
$t961 = !__ltu64($l11, $t960);
if ($t961) { break 1; }
$t962 = __loadI32($l27);
$t963 = __loadI64((((($t962 + (__mul32($l11, 672))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$l12 = (int)(($t963 !== 0));
} while (false);
$t964 = __loadI3216U($l1 + 108);
$l18 = $t964;
do {
$t965 = $l12;
if ($t965) { break 1; }
$t966 = (($l18 & 65535) === 0);
if ($t966) { break 2; }
} while (false);
$l42 = $l11;
$l8 = 0;
do {
$t967 = ($l11 === 4294967295);
if ($t967) { break 1; }
$t968 = __loadI64($l0 + 4736);
$t969 = !__ltu64($l42, $t968);
if ($t969) { break 1; }
$t970 = __loadI32($l27);
$t971 = __loadI64((((($t970 + (__mul32($l11, 672))) & 0xFFFFFFFF) + 248) & 0xFFFFFFFF));
$l8 = (int)(($t971 !== 0));
} while (false);
do {
do {
$t972 = $l8;
if ($t972) { break 1; }
$t973 = (($l18 & 65535) === 0);
if ($t973) { break 2; }
} while (false);
$l13 = $l18 & 65535;
$l12 = ($l0 + 4056) & 0xFFFFFFFF;
$t974 = __loadI32($l0 + 5168);
$l4 = $t974;
$t975 = F358::run($l0);
$l30 = $l2 + $t975;
$t976 = F359::run($l0);
$t977 = __loadF64($l1 + 16);
$l31 = ($l47 + $t976) - $t977;
$t978 = __loadI32($l1 + 104);
$l7 = $t978;
$l35 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t979 = ($l13 === 0);
if ($t979) { break 2; }
F362::run($l12, $l35, $l30, $l31);
$l13 = __add64($l13, -1);
$l35 = __add64($l35, 1);
continue 1;
}
} while (false);
$t980 = __loadI32($l0 + 4728);
$t981 = __loadI64($l0 + 4736);
$l13 = $t981;
F175::run(($l10 + 4888) & 0xFFFFFFFF, $l16, $l19, (($l13 === 0)) ? 437376 : $t980, $l13);
$t982 = __loadF64($l1 + 8);
$l31 = $t982;
$t983 = F359::run($l0);
$l52 = $t983;
__storeI64($l10 + 4712, 0);
__storeI64($l10 + 4720, 0);
__storeI64($l10 + 4728, 0);
__storeI3216($l10 + 4782, 14);
__storeI64($l10 + 4768, -4294967296);
__storeI32($l10 + 4760, 0);
__storeI64($l10 + 4736, -4167731427214848790);
__storeI3216($l10 + 4780, $l18);
__storeI32($l10 + 4776, $l7);
__storeI64($l10 + 4704, 0);
__storeF64($l10 + 4680, $l30 + $l31);
__storeI64($l10 + 4744, 0);
__storeI64($l10 + 4752, -4167731427214848790);
$t984 = __loadI32($l1 + 92);
__storeI32($l10 + 4764, $t984);
$t985 = __loadF64($l1 + 24);
__storeF64($l10 + 4696, $t985);
__storeF64($l10 + 4688, $l47 + $l52);
do {
$t986 = ($l8 === 0);
if ($t986) { break 1; }
$t987 = __loadI64($l0 + 4736);
$l13 = $t987;
$t988 = !__ltu64($l42, $l13);
if ($t988) { break 5; }
$t989 = __loadI32($l0 + 4728);
$l12 = $t989;
do {
$t990 = __loadI64($l0 + 4744);
$t991 = ($t990 !== 0);
if ($t991) { break 1; }
__storeI64($l10 + 3392, 0);
__storeI64($l10 + 3408, 0);
__storeI64($l10 + 3400, $l13);
__storeI32($l10 + 3392, $l12);
F255::run(($l10 + 3392) & 0xFFFFFFFF, $l13, $l13, 3179835185);
$t992 = __loadI32($l10 + 3392);
$l12 = $t992;
__storeI32($l27, $l12);
$t993 = __loadI64($l10 + 3400);
__storeI64($l27 + 8, $t993);
$t994 = __loadI64($l10 + 3408);
__storeI64($l27 + 16, $t994);
} while (false);
$l12 = ($l12 + (__mul32($l11, 672))) & 0xFFFFFFFF;
$t995 = __loadI64($l12 + 240);
$l13 = $t995;
__storeI64($l12 + 240, 0);
$t996 = __loadI64($l12 + 248);
$l35 = $t996;
__storeI64($l12 + 248, 0);
$t997 = __loadI64($l12 + 256);
$l50 = $t997;
__storeI64($l12 + 256, 0);
__storeI64($l10 + 2584, $l50);
__storeI64($l10 + 2576, $l35);
__storeI64($l10 + 2568, $l13);
$t998 = __loadF64($l10 + 4888);
$l31 = $t998;
$t999 = F359::run($l0);
$l52 = $t999;
__storeI64($l10 + 1128, 0);
__storeF64($l10 + 1104, $l30 + $l31);
$t1000 = __loadF64($l10 + 4904);
__storeF64($l10 + 1120, $t1000);
__storeF64($l10 + 1112, $l45 + ($l47 + $l52));
F253::run(($l10 + 4680) & 0xFFFFFFFF, ($l10 + 1104) & 0xFFFFFFFF, $l19, $l27);
$t1001 = F254::run(($l10 + 4680) & 0xFFFFFFFF, $l27);
$l13 = $t1001;
$t1002 = __loadI64($l0 + 4736);
$l35 = $t1002;
$t1003 = !__ltu64($l13, $l35);
if ($t1003) { break 6; }
$t1004 = __loadI32($l0 + 4728);
$l12 = $t1004;
do {
$t1005 = __loadI64($l0 + 4744);
$t1006 = ($t1005 !== 0);
if ($t1006) { break 1; }
__storeI64($l10 + 3280, 0);
__storeI64($l10 + 3296, 0);
__storeI64($l10 + 3288, $l35);
__storeI32($l10 + 3280, $l12);
F255::run(($l10 + 3280) & 0xFFFFFFFF, $l35, $l35, 3179835185);
$t1007 = __loadI32($l10 + 3280);
$l12 = $t1007;
__storeI32($l27, $l12);
$t1008 = __loadI64($l10 + 3288);
__storeI64($l27 + 8, $t1008);
$t1009 = __loadI64($l10 + 3296);
__storeI64($l27 + 16, $t1009);
} while (false);
$l12 = ($l12 + (__mul32((($l13 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
$t1010 = __loadI32($l12 + 240);
$t1011 = __loadI64($l12 + 248);
$t1012 = __loadI64($l12 + 256);
F420::run($t1010, $t1011, $t1012);
$t1013 = __loadI64($l10 + 2584);
__storeI64($l12 + 256, $t1013);
$t1014 = __loadI64($l10 + 2576);
__storeI64($l12 + 248, $t1014);
$t1015 = __loadI64($l10 + 2568);
__storeI64($l12 + 240, $t1015);
} while (false);
do {
$t1016 = ($l11 === 4294967295);
if ($t1016) { break 1; }
$t1017 = __loadI64($l0 + 4736);
$t1018 = !__ltu64($l42, $t1017);
if ($t1018) { break 1; }
$t1019 = __loadI32($l27);
$t1020 = __loadI32((($t1019 + (__mul32($l11, 672))) & 0xFFFFFFFF) + 640);
$t1021 = ($t1020 === 2294967296);
if ($t1021) { break 1; }
$t1022 = F254::run(($l10 + 4680) & 0xFFFFFFFF, $l27);
$l13 = $t1022;
$t1023 = __loadI64($l0 + 4736);
$l35 = $t1023;
$t1024 = !__ltu64($l42, $l35);
if ($t1024) { break 7; }
$t1025 = !__ltu64($l13, $l35);
if ($t1025) { break 8; }
$t1026 = __loadI32($l0 + 4728);
$l12 = $t1026;
$t1027 = __loadI32((($l12 + (__mul32($l11, 672))) & 0xFFFFFFFF) + 640);
$l11 = $t1027;
do {
$t1028 = __loadI64($l0 + 4744);
$t1029 = ($t1028 !== 0);
if ($t1029) { break 1; }
__storeI64($l10 + 3168, 0);
__storeI64($l10 + 3184, 0);
__storeI64($l10 + 3176, $l35);
__storeI32($l10 + 3168, $l12);
F255::run(($l10 + 3168) & 0xFFFFFFFF, $l35, $l35, 3179835185);
$t1030 = __loadI32($l10 + 3168);
$l12 = $t1030;
__storeI32($l27, $l12);
$t1031 = __loadI64($l10 + 3176);
__storeI64($l27 + 8, $t1031);
$t1032 = __loadI64($l10 + 3184);
__storeI64($l27 + 16, $t1032);
} while (false);
__storeI32((($l12 + (__mul32((($l13 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF) + 640, $l11);
} while (false);
$t1033 = __loadI64($l0 + 4760);
$l13 = $t1033;
$t1034 = !__ltu64($l4, $l13);
if ($t1034) { break 8; }
$t1035 = __loadI32($l0 + 4752);
$l12 = $t1035;
do {
$t1036 = __loadI64($l0 + 4768);
$t1037 = ($t1036 !== 0);
if ($t1037) { break 1; }
__storeI64($l10 + 2848, 0);
__storeI64($l10 + 2864, 0);
__storeI64($l10 + 2856, $l13);
__storeI32($l10 + 2848, $l12);
F363::run(($l10 + 2848) & 0xFFFFFFFF, $l13, $l13, 3179835185);
$t1038 = __loadI32($l10 + 2848);
$l12 = $t1038;
__storeI32($l0 + 4752, $l12);
$t1039 = __loadI64($l10 + 2856);
__storeI64($l0 + 4760, $t1039);
$t1040 = __loadI64($l10 + 2864);
__storeI64($l0 + 4768, $t1040);
} while (false);
F272::run(((($l12 + (__mul32($l4, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 4680) & 0xFFFFFFFF);
} while (false);
$t1041 = ($l36 === 0);
if ($t1041) { break 1; }
__storeI328($l0 + 5204, 1);
} while (false);
$l12 = (int)(($l20 > 1));
$l11 = (int)(($l21 > 1));
$t1042 = __loadI64($l10 + 928);
$l35 = $t1042;
$t1043 = F377::run($l0);
$l30 = $t1043;
$l13 = 0;
$l25 = 0;
$l42 = 0;
$l5 = 0;
$l50 = 0;
$l27 = 0;
$l9 = 0;
$l39 = 0;
$l51 = 0;
$l14 = 0;
$l6 = 0;
$l16 = 0;
$l85 = 0;
do {
$t1044 = ($l35 === 0);
if ($t1044) { break 1; }
F138::run(($l10 + 408) & 0xFFFFFFFF, 0, 0, 0, 8, $l35, 0, 3806051917);
$t1045 = __loadI64($l10 + 424);
$l42 = $t1045;
$t1046 = __loadI32($l10 + 408);
$l25 = $t1046;
F138::run(($l10 + 384) & 0xFFFFFFFF, 0, 0, 0, 8, $l35, 0, 3806051917);
$t1047 = __loadI64($l10 + 400);
$l50 = $t1047;
$t1048 = __loadI32($l10 + 384);
$l5 = $t1048;
F138::run(($l10 + 360) & 0xFFFFFFFF, 0, 0, 0, 8, $l35, 0, 3806051917);
$t1049 = __loadI64($l10 + 376);
$l9 = $t1049;
$t1050 = __loadI32($l10 + 360);
$l27 = $t1050;
F138::run(($l10 + 336) & 0xFFFFFFFF, 0, 0, 0, 1, $l35, 0, 3806051917);
$t1051 = __loadI64($l10 + 352);
$l51 = $t1051;
$t1052 = __loadI32($l10 + 336);
$l39 = $t1052;
F138::run(($l10 + 312) & 0xFFFFFFFF, 0, 0, 0, 1, $l35, 0, 3806051917);
$t1053 = __loadI64($l10 + 328);
$l6 = $t1053;
$t1054 = __loadI32($l10 + 312);
$l14 = $t1054;
F138::run(($l10 + 288) & 0xFFFFFFFF, 0, 0, 0, 1, $l35, 0, 3806051917);
$t1055 = __loadI32($l10 + 288);
$l16 = $t1055;
$t1056 = __loadI64($l10 + 304);
$l85 = $t1056;
} while (false);
$l36 = ($l12) ? $l20 : 1;
$l20 = ($l11) ? $l21 : 1;
$l29 = $l29 & 1;
$l31 = $l30 * (0.45);
$t1057 = __loadI32($l10 + 920);
$l12 = $t1057;
$l11 = 0;
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1058 = ($l35 === $l13);
if ($t1058) { break 2; }
$t1059 = __loadI64($l0 + 3728);
$t1060 = __loadI32((($l12 + 84) & 0xFFFFFFFF));
$l8 = $t1060;
$t1061 = !__ltu64($l8, $t1059);
if ($t1061) { break 9; }
$t1062 = __loadI32($l0 + 3720);
$l4 = $t1062;
$l7 = ($l12 + 8) & 0xFFFFFFFF;
$t1063 = __loadF64($l7);
$l30 = $t1063;
do {
$t1064 = __ltu64($l13, $l42);
if ($t1064) { break 1; }
F68::run(($l10 + 272) & 0xFFFFFFFF, $l25, $l13, $l42, 8, 3806051917);
$t1065 = __loadI32($l10 + 272);
$l25 = $t1065;
$t1066 = __loadI64($l10 + 280);
$l42 = $t1066;
} while (false);
__storeF64((($l25 + $l11) & 0xFFFFFFFF), $l30);
$t1067 = __loadF64($l7);
$t1068 = __loadF64((($l12 + 24) & 0xFFFFFFFF));
$l30 = $t1067 + $t1068;
do {
$t1069 = __ltu64($l13, $l50);
if ($t1069) { break 1; }
F68::run(($l10 + 256) & 0xFFFFFFFF, $l5, $l13, $l50, 8, 3806051917);
$t1070 = __loadI32($l10 + 256);
$l5 = $t1070;
$t1071 = __loadI64($l10 + 264);
$l50 = $t1071;
} while (false);
__storeF64((($l5 + $l11) & 0xFFFFFFFF), $l30);
$t1072 = F380::run($l12, $l17, $l19, $l31);
$l30 = $t1072;
do {
$t1073 = __ltu64($l13, $l9);
if ($t1073) { break 1; }
F68::run(($l10 + 240) & 0xFFFFFFFF, $l27, $l13, $l9, 8, 3806051917);
$t1074 = __loadI32($l10 + 240);
$l27 = $t1074;
$t1075 = __loadI64($l10 + 248);
$l9 = $t1075;
} while (false);
$l8 = __mul32($l8, 2936);
__storeF64((($l27 + $l11) & 0xFFFFFFFF), $l30);
$t1076 = F381::run($l12, $l17, 0);
$l7 = $t1076 & 255;
do {
$t1077 = __ltu64($l13, $l51);
if ($t1077) { break 1; }
F68::run(($l10 + 224) & 0xFFFFFFFF, $l39, $l13, $l51, 1, 3806051917);
$t1078 = __loadI32($l10 + 224);
$l39 = $t1078;
$t1079 = __loadI64($l10 + 232);
$l51 = $t1079;
} while (false);
$l8 = ($l4 + $l8) & 0xFFFFFFFF;
__storeI328((($l39 + $l18) & 0xFFFFFFFF), $l7);
$t1080 = F382::run($l12, $l17, 0);
$l4 = $t1080 & 255;
do {
$t1081 = __ltu64($l13, $l6);
if ($t1081) { break 1; }
F68::run(($l10 + 208) & 0xFFFFFFFF, $l14, $l13, $l6, 1, 3806051917);
$t1082 = __loadI32($l10 + 208);
$l14 = $t1082;
$t1083 = __loadI64($l10 + 216);
$l6 = $t1083;
} while (false);
__storeI328((($l14 + $l18) & 0xFFFFFFFF), $l4);
$l4 = 0;
do {
$t1084 = __loadI328U($l8 + 2852);
$t1085 = (($t1084 & 6) === 2);
if ($t1085) { break 1; }
$t1086 = __loadI328U($l8 + 2901);
$l4 = (int)(($t1086 === 0));
} while (false);
do {
$t1087 = __ltu64($l13, $l85);
if ($t1087) { break 1; }
F68::run(($l10 + 192) & 0xFFFFFFFF, $l16, $l13, $l85, 1, 3806051917);
$t1088 = __loadI32($l10 + 192);
$l16 = $t1088;
$t1089 = __loadI64($l10 + 200);
$l85 = $t1089;
} while (false);
__storeI328((($l16 + $l18) & 0xFFFFFFFF), $l4);
$l13 = __add64($l13, 1);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F783::run(($l10 + 600) & 0xFFFFFFFF, ($l10 + 920) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l10 + 624) & 0xFFFFFFFF, $l1, 112);
__storeI328($l1, 0);
__fill($__bloodpdfEngineM, ((($l10 + 624) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF, 0, 42);
$l80 = $l20;
$l75 = $l36;
$t1090 = __loadI32($l3);
$l1 = $t1090;
$t1091 = __loadI32($l0 + 5168);
$l19 = $t1091;
$t1092 = __loadF64($l0 + 5112);
$l30 = $t1092;
do {
$t1093 = __loadI64($l3 + 8);
$l13 = $t1093;
$t1094 = __loadI64($l3 + 16);
$l84 = $t1094;
$t1095 = __ltu64($l13, $l84);
if ($t1095) { break 1; }
F68::run(($l10 + 176) & 0xFFFFFFFF, $l1, $l13, $l84, 568, 3806051917);
$t1096 = __loadI32($l10 + 176);
$l1 = $t1096;
$t1097 = __loadI64($l10 + 184);
$l84 = $t1097;
__storeI64($l3, 0);
__storeI64($l3 + 16, $l84);
__storeI32($l3, $l1);
} while (false);
$l0 = ($l1 + (__mul32((($l13 & 0xFFFFFFFF)), 568))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l0, ($l10 + 624) & 0xFFFFFFFF, 160);
__storeI64($l0 + 320, $l85);
__storeI64($l0 + 312, $l35);
__storeI32($l0 + 308, 0);
__storeI32($l0 + 304, $l16);
__storeI64($l0 + 296, $l6);
__storeI64($l0 + 288, $l35);
__storeI32($l0 + 284, 0);
__storeI32($l0 + 280, $l14);
__storeI64($l0 + 272, $l51);
__storeI64($l0 + 264, $l35);
__storeI32($l0 + 260, 0);
__storeI32($l0 + 256, $l39);
__storeI64($l0 + 248, $l9);
__storeI64($l0 + 240, $l35);
__storeI32($l0 + 236, 0);
__storeI32($l0 + 232, $l27);
__storeI64($l0 + 224, $l50);
__storeI64($l0 + 216, $l35);
__storeI32($l0 + 212, 0);
__storeI32($l0 + 208, $l5);
__storeI64($l0 + 200, $l42);
__storeI64($l0 + 192, $l35);
__storeI32($l0 + 188, 0);
__storeI32($l0 + 184, $l25);
__storeI64($l0 + 176, $l54);
__storeI64($l0 + 168, $l58);
__storeI32($l0 + 164, 0);
__storeI32($l0 + 160, $l33);
__storeI64($l0 + 352, 0);
__storeI64($l0 + 360, 0);
__storeI64($l0 + 368, 0);
__storeF64($l0 + 376, $l2);
__storeF64($l0 + 384, $l86);
__storeF64($l0 + 392, $l44);
__storeF64($l0 + 400, $l45);
__storeF64($l0 + 408, $l40);
__storeF64($l0 + 416, $l28);
__storeF64($l0 + 440, $l32);
__storeF64($l0 + 448, $l41);
__storeF64($l0 + 456, $l46);
__storeF64($l0 + 464, $l49);
__storeF64($l0 + 472, $l47);
__storeI64($l0 + 480, $l83);
__storeF64($l0 + 488, $l89);
__storeF64($l0 + 496, $l87);
__storeF64($l0 + 504, $l48);
__storeF64($l0 + 512, $l43);
__storeI64($l0 + 520, 0);
__storeI64($l0 + 528, $l35);
__storeF64($l0 + 536, $l30);
__storeI32($l0 + 544, $l37);
__storeI32($l0 + 548, $l62);
__storeI32($l0 + 552, $l19);
__storeI328($l0 + 563, $l38);
__storeI328($l0 + 562, $l23);
__storeI328($l0 + 561, $l22);
__storeI328($l0 + 560, $l34);
__storeI328($l0 + 559, $l24);
__storeI328($l0 + 558, $l15);
__storeI328($l0 + 557, $l29);
__storeI328($l0 + 556, $l26);
__storeI64($l0 + 432, $l75);
__storeI64($l0 + 424, $l80);
$t1098 = __loadI64($l10 + 616);
__storeI64($l0 + 344, $t1098);
$t1099 = __loadI64($l10 + 608);
__storeI64($l0 + 336, $t1099);
$t1100 = __loadI64($l10 + 600);
__storeI64($l0 + 328, $t1100);
__storeI64($l3 + 8, __add64($l13, 1));
$l11 = 1;
break 14;
} while (false);
F41::run(1903025958, 1224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1589917592, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1589917592, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1589917592, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1589917592, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1589917592, 196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1903025958, 1373);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
$l13 = 0;
$l75 = 0;
$l29 = 0;
do {
$t1101 = ($l85 === 0);
if ($t1101) { break 1; }
F138::run(($l10 + 528) & 0xFFFFFFFF, 0, 0, 0, 8, $l85, 0, 2668262901);
$t1102 = __loadI32($l10 + 528);
$l29 = $t1102;
$t1103 = __loadI64($l10 + 544);
$l75 = $t1103;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1104 = ($l85 !== $l13);
if ($t1104) { break 1; }
$l51 = (__ltu64(1, $l85)) ? $l85 : 1;
$l3 = $l29;
$l13 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t1105 = ($l13 === $l51);
if ($t1105) { break 1; }
$t1106 = __loadI64((($l29 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l42 = $t1106;
$t1107 = !__ltu64($l42, $l85);
if ($t1107) { break 3; }
$l50 = __add64($l13, 1);
$t1108 = __loadF64((($l12 + (__mul32((($l42 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8);
$l28 = $t1108 + (0.5);
$l1 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1109 = (((int)(($l13 === 0))) === 0);
if ($t1109) { break 1; }
$l13 = 0;
break 6;
} while (false);
$t1110 = __loadI64($l1);
$l35 = $t1110;
$t1111 = !__ltu64($l35, $l85);
if ($t1111) { break 3; }
$t1112 = __loadF64((($l12 + (__mul32((($l35 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 8);
$t1113 = (((int)(($t1112 > $l28))) === 0);
if ($t1113) { break 5; }
__storeI64((($l1 + 8) & 0xFFFFFFFF), $l35);
$l13 = __add64($l13, -1);
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t1114 = __loadI32($l0 + 5168);
$t1115 = F359::run($l0);
$t1116 = __loadF64($l0 + 5112);
F379::run($l0, ($l10 + 3168) & 0xFFFFFFFF, $t1114, $t1115 + $t1116);
do {
$t1117 = __loadI64($l0 + 4440);
$t1118 = __loadI32($l10 + 3256);
$l1 = $t1118;
$t1119 = !__ltu64($l1, $t1117);
if ($t1119) { break 1; }
$t1120 = __loadI32($l0 + 4432);
$l1 = ($t1120 + (__mul32($l1, 96))) & 0xFFFFFFFF;
$t1121 = __loadF64($l1 + 80);
$l28 = $t1121;
$t1122 = __loadF64($l1 + 48);
$l30 = $t1122;
$t1123 = __loadF64($l1 + 32);
$t1124 = __loadF64($l1 + 64);
$l47 = $t1123 + $t1124;
$l63 = 0;
do {
$t1125 = $l67;
if ($t1125) { break 1; }
$t1126 = __loadI32($l0 + 4728);
$t1127 = __loadI64($l0 + 4736);
$l13 = $t1127;
$t1128 = F378::run(($l10 + 3168) & 0xFFFFFFFF, $l17, $l19, (($l13 === 0)) ? 437376 : $t1126, $l13);
$l63 = $t1128;
} while (false);
do {
$t1129 = (((int)(($l47 > (0.0)))) === 0);
if ($t1129) { break 1; }
$t1130 = F350::run($l0);
$t1131 = (((int)(($l47 > $t1130))) === 0);
if ($t1131) { break 1; }
$t1132 = __loadI328U($l0 + 5205);
$t1133 = $t1132;
if ($t1133) { break 1; }
F388::run($l0);
} while (false);
$t1134 = __loadI32($l0 + 5168);
$l65 = $t1134;
__storeI32($l10 + 3608, $l65);
$t1135 = __loadF64($l0 + 5112);
$l49 = $t1135;
__storeF64($l10 + 3808, $l49);
do {
$t1136 = __loadI64($l0 + 4760);
$l13 = $t1136;
$l81 = $l65;
$t1137 = !__ltu64($l81, $l13);
if ($t1137) { break 1; }
$t1138 = __loadI32($l0 + 4752);
$l1 = __mul32($l65, 896);
$t1139 = __loadI64((($t1138 + $l1) & 0xFFFFFFFF) + 600);
__storeI64($l10 + 3672, $t1139);
$l64 = 0;
$l84 = 0;
$l72 = 1;
do {
$t1140 = ($l67 === 0);
if ($t1140) { break 1; }
$l84 = __sub64($l13, $l81);
$l1 = ($l1 + 600) & 0xFFFFFFFF;
$l13 = 0;
$l64 = 0;
$l12 = 0;
$l42 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1141 = ($l84 === $l13);
if ($t1141) { break 2; }
$t1142 = __loadI32($l0 + 4752);
$t1143 = __loadI64((($t1142 + $l1) & 0xFFFFFFFF));
$l35 = $t1143;
do {
$t1144 = __ltu64($l13, $l42);
if ($t1144) { break 1; }
F68::run(($l10 + 496) & 0xFFFFFFFF, $l64, $l13, $l42, 8, 2668262901);
$t1145 = __loadI32($l10 + 496);
$l64 = $t1145;
$t1146 = __loadI64($l10 + 504);
$l42 = $t1146;
} while (false);
__storeI64((($l64 + $l12) & 0xFFFFFFFF), $l35);
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 896) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$l72 = (int)(($l42 === 0));
} while (false);
__storeI64($l10 + 3640, 0);
__storeI328($l10 + 2816, 1);
do {
$t1147 = __loadI64($l0 + 3728);
$t1148 = !__ltu64($l59, $t1147);
if ($t1148) { break 1; }
$l41 = $l30 + $l28;
$t1149 = __loadF64($l0 + 5128);
$l43 = $t1149;
do {
$t1150 = __loadI32($l0 + 3720);
$t1151 = __loadI328U((($t1150 + (__mul32($l66, 2936))) & 0xFFFFFFFF) + 2899);
$t1152 = ($t1151 !== 1);
if ($t1152) { break 1; }
__storeF64($l0 + 5128, $l41 + $l43);
} while (false);
$l24 = ($l0 + 5112) & 0xFFFFFFFF;
$t1153 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l47 + $t1153);
$t1154 = __loadI32($l0 + 4728);
$t1155 = __loadI64($l0 + 4736);
$l13 = $t1155;
F175::run(($l10 + 4888) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, $l19, (($l13 === 0)) ? 437376 : $t1154, $l13);
$l70 = ($l29 + 8) & 0xFFFFFFFF;
$l33 = ($l0 + 4800) & 0xFFFFFFFF;
$l16 = ($l0 + 3776) & 0xFFFFFFFF;
$l36 = ($l0 + 4608) & 0xFFFFFFFF;
$l37 = ($l0 + 4056) & 0xFFFFFFFF;
$t1156 = __loadF64($l10 + 4896);
$l32 = $t1156;
F783::run(($l10 + 3912) & 0xFFFFFFFF, ($l10 + 4352) & 0xFFFFFFFF);
$l23 = ($l10 + 1111) & 0xFFFFFFFF;
$l61 = (int)((($l39 & 255) === 2));
$l51 = 0;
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
$t1157 = !__ltu64($l51, $l85);
if ($t1157) { break 1; }
$l18 = ((($l51 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$l14 = ($l29 + $l18) & 0xFFFFFFFF;
$t1158 = __loadI64($l14);
$l13 = $t1158;
$t1159 = __loadI64($l10 + 3920);
$l42 = $t1159;
$t1160 = !__ltu64($l13, $l42);
if ($t1160) { break 13; }
$t1161 = __loadI32($l10 + 3912);
$l39 = $t1161;
$l1 = ($l39 + (__mul32((($l13 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t1162 = __loadI328U($l1);
$t1163 = $t1162;
if ($t1163) { break 2; }
$l45 = 0.0;
$l31 = 0.0;
break 3;
} while (false);
$t1164 = __loadI32($l10 + 3912);
$t1165 = __loadI64($l10 + 3920);
$t1166 = __loadI64($l10 + 3928);
F795::run($t1164, $t1165, $t1166);
do {
$t1167 = ($l75 === 0);
if ($t1167) { break 1; }
F70::run($l29);
} while (false);
__storeF64($l0 + 5128, $l43);
$t1168 = __loadF64($l0 + 5112);
$l30 = $l41 + $t1168;
__storeF64($l0 + 5112, $l30);
$t1169 = ($l67 === 0);
if ($t1169) { break 3; }
$t1170 = __loadI64($l0 + 3728);
$t1171 = !__ltu64($l59, $t1170);
if ($t1171) { break 7; }
$t1172 = __loadI32($l0 + 3720);
$t1173 = F770::run(($t1172 + (__mul32($l66, 2936))) & 0xFFFFFFFF);
$t1174 = (($t1173 & 1) === 0);
if ($t1174) { break 5; }
$t1175 = __loadF64($l10 + 3192);
$l28 = $l49 + $t1175;
$l1 = ((__mul32($l65, 896)) + 832) & 0xFFFFFFFF;
$t1176 = __loadI32($l0 + 5168);
$l12 = $t1176;
$l35 = ((($l65 > $l12)) ? $l65 : $l12);
$l13 = $l81;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1177 = ($l35 === $l13);
if ($t1177) { break 5; }
$t1178 = __loadI64($l0 + 4760);
$t1179 = !__ltu64($l13, $t1178);
if ($t1179) { break 7; }
$l13 = __add64($l13, 1);
$t1180 = __loadI32($l0 + 4752);
$t1181 = __loadF64((($t1180 + $l1) & 0xFFFFFFFF));
$l28 = $l28 - $t1181;
$l1 = ($l1 + 896) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t1182 = __loadF64($l1 + 16);
$l45 = $t1182;
$t1183 = __loadF64($l1 + 32);
$l31 = $l45 + $t1183;
} while (false);
$l13 = __add64($l51, 1);
$l80 = (__ltu64($l13, $l85)) ? $l85 : $l13;
$l50 = __add64($l80, -1);
$l1 = ($l70 + $l18) & 0xFFFFFFFF;
$l13 = $l51;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l15 = (int)(($l50 === $l13));
$t1184 = ($l15 === 0);
if ($t1184) { break 1; }
$l13 = $l50;
break 3;
} while (false);
$t1185 = __loadI64($l1);
$l35 = $t1185;
$t1186 = !__ltu64($l35, $l42);
if ($t1186) { break 11; }
do {
do {
$l12 = ($l39 + (__mul32((($l35 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t1187 = __loadI328U($l12);
$t1188 = $t1187;
if ($t1188) { break 1; }
$l30 = 0.0;
$l28 = 0.0;
break 2;
} while (false);
$t1189 = __loadF64($l12 + 16);
$l28 = $t1189;
$t1190 = __loadF64($l12 + 32);
$l30 = $l28 + $t1190;
} while (false);
do {
$t1191 = (((int)(($l28 < ($l31 + (-1.0))))) === 0);
if ($t1191) { break 1; }
$l13 = __add64($l13, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t1192 = F55::run($l31, $l30);
$l31 = $t1192;
continue 2;
} while (false);
break;
}
$l80 = __add64($l13, 1);
} while (false);
$l28 = $l45 - $l32;
$l30 = (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0);
$l28 = $l31 - $l45;
$l32 = (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0);
$l1 = 0;
$l35 = $l51;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l38 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l29 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1193 = __ltu64($l13, $l35);
if ($t1193) { break 2; }
$t1194 = __loadI64($l1);
$l50 = $t1194;
$t1195 = !__ltu64($l50, $l42);
if ($t1195) { break 12; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l35 = __add64($l35, 1);
$l12 = ($l39 + (__mul32((($l50 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t1196 = __loadI328U($l12);
$t1197 = ($t1196 === 0);
if ($t1197) { continue 1; }
break;
}
$t1198 = __loadI64($l0 + 3728);
$t1199 = __loadI32($l12 + 92);
$l1 = $t1199;
$t1200 = !__ltu64($l1, $t1198);
if ($t1200) { break 10; }
$t1201 = __loadI32($l0 + 3720);
$l12 = ($t1201 + (__mul32($l1, 2936))) & 0xFFFFFFFF;
$t1202 = __loadI328U($l12 + 2897);
$l1 = $t1202;
do {
do {
$t1203 = __loadI328U($l12 + 2896);
$l12 = $t1203;
$t1204 = (((($l12 + 4294967293) & 0xFFFFFFFF) & 255) < 4);
if ($t1204) { break 1; }
$t1205 = (($l12 & 255) !== 1);
if ($t1205) { break 2; }
$t1206 = $l3 & 255;
if ($t1206) { break 2; }
} while (false);
$l3 = $l12;
} while (false);
$l12 = ((int)((($l1 & 255) === 1))) & ((int)((($l38 & 255) === 0)));
$t1207 = (((($l1 + 4294967293) & 0xFFFFFFFF) & 255) < 4);
if ($t1207) { continue 3; }
$t1208 = $l12;
if ($t1208) { continue 3; }
continue 2;
} while (false);
break;
}
break;
}
$l1 = 0;
$t1209 = F387::run($l3);
$l4 = $t1209;
$t1210 = $l61;
if ($t1210) { break 13; }
$t1211 = __loadI328U($l0 + 5205);
$t1212 = $t1211;
if ($t1212) { break 13; }
$t1213 = F350::run($l0);
$t1214 = (((int)((($l30 + $l32) > ($t1213 + (0.5))))) === 0);
if ($t1214) { break 13; }
$t1215 = F350::run($l0);
$t1216 = __loadI328U($l10 + 2816);
$t1217 = __loadI64($l10 + 3640);
$l40 = $t1215 - ((($t1217 !== 0)) ? $l30 : (($t1216 & 1) ? $l30 : (0.0)));
$t1218 = ($l40 <= (1.0));
if ($t1218) { break 13; }
$l58 = __sub64($l80, $l51);
$l18 = ($l29 + $l18) & 0xFFFFFFFF;
$l46 = $l40 + (-0.5);
$l25 = 0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l18 + (((($l35 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1219 = ($l58 !== $l35);
if ($t1219) { break 1; }
$l1 = $l25;
break 17;
} while (false);
$t1220 = __loadI64($l1);
$l50 = $t1220;
$t1221 = !__ltu64($l50, $l42);
if ($t1221) { break 9; }
do {
do {
$l12 = ($l39 + (__mul32((($l50 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t1222 = __loadI328U($l12);
$t1223 = ($t1222 === 0);
if ($t1223) { break 1; }
$l50 = __add64($l35, 1);
$t1224 = __loadF64($l12 + 16);
$l28 = $t1224 - $l45;
$l28 = (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0);
$t1225 = ($l28 >= $l46);
if ($t1225) { break 4; }
$t1226 = __loadF64($l12 + 32);
$l28 = $l40 - $l28;
$l48 = $l28 + (0.5);
$t1227 = (((int)(($t1226 <= $l48))) === 0);
if ($t1227) { break 2; }
} while (false);
$l35 = __add64($l35, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = 0;
$l12 = ($l12 + 8) & 0xFFFFFFFF;
$t1228 = F792::run($l12, $l17, $l19);
$t1229 = (($t1228 & 1) === 0);
if ($t1229) { break 15; }
$l25 = 1;
$l35 = $l50;
$t1230 = F380::run($l12, $l17, $l19, $l28);
$t1231 = (((int)(($t1230 > $l48))) === 0);
if ($t1231) { continue 2; }
break 15;
} while (false);
$l25 = 1;
$l35 = $l50;
continue 1;
}
} while (false);
do {
$t1232 = $l72;
if ($t1232) { break 1; }
F70::run($l64);
} while (false);
$t1233 = __loadI32($l10 + 4168);
$t1234 = __loadI64($l10 + 4176);
$t1235 = __loadI64($l10 + 4184);
F142::run($t1233, $t1234, $t1235);
$t1236 = (($l63 & 1) === 0);
if ($t1236) { break 10; }
$t1237 = __loadI32($l10 + 3608);
$t1238 = __loadF64($l10 + 3808);
$t1239 = __loadF64($l0 + 5112);
$t1240 = __loadI64($l10 + 3672);
$t1241 = __loadI328U($l10 + 2816);
F551::run($l0, ($l10 + 3168) & 0xFFFFFFFF, $l2, $t1237, $t1238, $t1239, $t1240, $t1241, 1);
F141::run(0, 0, 0);
break 30;
} while (false);
$t1242 = F377::run($l0);
$t1243 = F54::run($l28, $t1242);
$t1244 = F55::run($l30, $t1243);
__storeF64($l0 + 5112, $t1244);
} while (false);
$t1245 = __loadI32($l0 + 4728);
$t1246 = __loadI64($l0 + 4736);
$l13 = $t1246;
F175::run(($l10 + 2848) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, $l19, (($l13 === 0)) ? 437376 : $t1245, $l13);
$t1247 = __loadF64($l10 + 3176);
$l47 = $t1247;
F783::run(($l10 + 2240) & 0xFFFFFFFF, ($l10 + 4168) & 0xFFFFFFFF);
do {
$t1248 = __loadI32($l0 + 5168);
$l1 = ($t1248 + 1) & 0xFFFFFFFF;
$t1249 = ($l1 === 0);
if ($t1249) { break 1; }
$l39 = (($l84 === 0)) ? 437376 : $l64;
$l75 = ((($l65 > $l1)) ? $l65 : $l1);
$t1250 = __loadF64($l10 + 3184);
$l48 = $t1250;
$t1251 = __loadF64($l10 + 3168);
$l41 = $t1251;
$t1252 = __loadI64($l10 + 2256);
$l83 = $t1252;
$t1253 = __loadI64($l10 + 2248);
$l85 = $t1253;
$l9 = $l81;
$l45 = $l47;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1254 = ($l9 === $l75);
if ($t1254) { break 15; }
$t1255 = __loadI64($l0 + 4760);
$l35 = $t1255;
$t1256 = !__ltu64($l9, $l35);
if ($t1256) { break 5; }
$t1257 = __loadI6432U($l0 + 5168);
$l54 = $t1257;
$l6 = 0;
__storeI64($l10 + 4584, 0);
$t1258 = __loadI32($l0 + 4752);
$l5 = ($l9 & 0xFFFFFFFF);
$l3 = __mul32($l5, 896);
$l1 = ($t1258 + $l3) & 0xFFFFFFFF;
$l7 = (int)(($l9 === $l54));
$t1259 = __loadF64((($l7) ? $l24 : (($l1 + 832) & 0xFFFFFFFF)));
$l25 = (int)(($l9 === $l81));
$l32 = ($l25) ? $l49 : (0.0);
$l28 = $t1259 - $l32;
$l30 = (__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28;
$l12 = (int)(($l28 > (0.0)));
$t1260 = __loadF64($l1 + 816);
$l28 = $t1260;
$t1261 = __loadF64($l1 + 808);
$l31 = $t1261;
$l51 = 0;
do {
$l13 = __sub64($l9, $l81);
$t1262 = !__ltu64($l13, $l84);
if ($t1262) { break 1; }
$t1263 = __loadI64((($l39 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l51 = $t1263;
} while (false);
$l80 = __add64($l9, 1);
$l30 = ($l12) ? $l30 : (0.0);
$l32 = $l32 + $l28;
$l31 = $l2 + $l31;
$l4 = __mul32((($l51 & 0xFFFFFFFF)), 104);
$t1264 = __loadI64($l1 + 600);
$l13 = $t1264;
$l58 = __sub64($l51, ((__ltu64($l13, $l51)) ? $l51 : $l13));
$l8 = 0;
$l12 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1265 = ((__add64($l58, $l13)) === 0);
if ($t1265) { break 2; }
$t1266 = !__ltu64($l9, $l35);
if ($t1266) { break 6; }
$l50 = __add64($l51, $l13);
$t1267 = __loadI32($l0 + 4752);
$l1 = $t1267;
$t1268 = __loadI64((($l1 + $l3) & 0xFFFFFFFF) + 600);
$l42 = $t1268;
$t1269 = !__ltu64($l50, $l42);
if ($t1269) { break 5; }
do {
$t1270 = __loadI64($l0 + 4768);
$t1271 = ($t1270 !== 0);
if ($t1271) { break 1; }
__storeI64($l10 + 2344, 0);
__storeI64($l10 + 2360, 0);
__storeI64($l10 + 2352, $l35);
__storeI32($l10 + 2344, $l1);
F363::run(($l10 + 2344) & 0xFFFFFFFF, $l35, $l35, 3013669345);
$t1272 = __loadI32($l10 + 2344);
$l1 = $t1272;
__storeI32($l0 + 4752, $l1);
$t1273 = __loadI64($l10 + 2352);
__storeI64($l0 + 4760, $t1273);
$t1274 = __loadI64($l10 + 2360);
__storeI64($l0 + 4768, $t1274);
$t1275 = __loadI64((($l1 + $l3) & 0xFFFFFFFF) + 600);
$l42 = $t1275;
} while (false);
$t1276 = !__ltu64($l50, $l42);
if ($t1276) { break 4; }
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
$t1277 = __loadI32($l1 + 592);
$l18 = $t1277;
do {
$t1278 = __loadI64($l1 + 608);
$t1279 = ($t1278 !== 0);
if ($t1279) { break 1; }
__storeI64($l10 + 4416, 0);
__storeI64($l10 + 4432, 0);
__storeI64($l10 + 4424, $l42);
__storeI32($l10 + 4416, $l18);
F353::run(($l10 + 4416) & 0xFFFFFFFF, $l42, $l42, 3013669345);
$t1280 = __loadI32($l10 + 4416);
$l18 = $t1280;
__storeI32($l1 + 592, $l18);
$t1281 = __loadI64($l10 + 4424);
__storeI64($l1 + 600, $t1281);
$t1282 = __loadI64($l10 + 4432);
__storeI64($l1 + 608, $t1282);
} while (false);
$l1 = ((($l18 + $l4) & 0xFFFFFFFF) + $l12) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l10 + 3392) & 0xFFFFFFFF, $l1, 104);
__fill($__bloodpdfEngineM, $l1, 0, 56);
__storeI64((($l1 + 88) & 0xFFFFFFFF), -4294967296);
__storeI64((($l1 + 80) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 96) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 72) & 0xFFFFFFFF), -4167731427214848790);
__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 56) & 0xFFFFFFFF), -4167731427214848790);
do {
$t1283 = __ltu64($l13, $l6);
if ($t1283) { break 1; }
F68::run(($l10 + 480) & 0xFFFFFFFF, $l8, $l13, $l6, 104, 3013669345);
__storeI64($l10 + 4584, 0);
$t1284 = __loadI32($l10 + 480);
$l8 = $t1284;
__storeI32($l10 + 4584, $l8);
$t1285 = __loadI64($l10 + 488);
$l6 = $t1285;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + $l12) & 0xFFFFFFFF, ($l10 + 3392) & 0xFFFFFFFF, 104);
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$t1286 = __loadI64($l0 + 4760);
$l35 = $t1286;
continue 1;
}
} while (false);
__storeI64($l10 + 4600, $l6);
__storeI64($l10 + 4592, $l13);
do {
$t1287 = !__ltu64($l9, $l35);
if ($t1287) { break 1; }
$t1288 = __loadI32($l0 + 4752);
$l1 = $t1288;
do {
$t1289 = __loadI64($l0 + 4768);
$t1290 = ($t1289 !== 0);
if ($t1290) { break 1; }
__storeI64($l10 + 4248, 0);
__storeI64($l10 + 4264, 0);
__storeI64($l10 + 4256, $l35);
__storeI32($l10 + 4248, $l1);
F363::run(($l10 + 4248) & 0xFFFFFFFF, $l35, $l35, 3013669345);
$t1291 = __loadI32($l10 + 4248);
$l1 = $t1291;
__storeI32($l0 + 4752, $l1);
$t1292 = __loadI64($l10 + 4256);
__storeI64($l0 + 4760, $t1292);
$t1293 = __loadI64($l10 + 4264);
__storeI64($l0 + 4768, $t1293);
} while (false);
F796::run(((($l1 + $l3) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l51);
$l40 = $l32 - $l45;
$l45 = $l45 + $l30;
$l28 = $l45 + (-0.001);
$l35 = 0;
$t1294 = __loadI32($l10 + 2240);
$l8 = $t1294;
$l50 = $l85;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l42 = (__ltu64($l35, $l50)) ? $l50 : $l35;
$l18 = ($l35 & 0xFFFFFFFF);
$l1 = __mul32($l18, 112);
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1295 = ($l85 === $l35);
if ($t1295) { break 2; }
$t1296 = ($l42 === $l35);
if ($t1296) { break 3; }
$l12 = ($l8 + $l1) & 0xFFFFFFFF;
$t1297 = __loadI328U($l12);
$t1298 = ($t1297 === 0);
if ($t1298) { break 5; }
F797::run(($l10 + 4552) & 0xFFFFFFFF, $l0, ($l12 + 8) & 0xFFFFFFFF);
do {
do {
do {
$t1299 = __loadI328U($l10 + 4552);
$t1300 = ($t1299 !== 1);
if ($t1300) { break 1; }
$t1301 = __loadI6432U($l10 + 4560);
$t1302 = __ltu64($l9, $t1301);
if ($t1302) { break 2; }
$t1303 = __loadF64($l10 + 4568);
$l46 = $t1303;
break 9;
} while (false);
$t1304 = $l7;
if ($t1304) { break 7; }
$t1305 = __loadF64((($l12 + 16) & 0xFFFFFFFF));
$t1306 = (((int)(($t1305 >= $l28))) === 0);
if ($t1306) { break 2; }
} while (false);
$l35 = __add64($l35, 1);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$l18 = ($l18 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l35 = __add64($l35, 1);
$l46 = $l40;
break 6;
} while (false);
__storeI64($l10 + 4600, $l6);
__storeI64($l10 + 4592, $l13);
__storeF64($l10 + 2592, $l30);
__storeF64($l10 + 2584, $l48);
__storeF64($l10 + 2576, $l32);
__storeF64($l10 + 2568, $l31 + $l41);
$l40 = 0.0;
$t1307 = __loadF64($l10 + 2856);
$l46 = $t1307;
$l28 = ($l25) ? ($l46 - $l47) : (0.0);
do {
$t1308 = ($l9 !== $l54);
if ($t1308) { break 1; }
$t1309 = __loadF64($l10 + 3192);
$t1310 = __loadF64($l10 + 2872);
$l40 = (($l47 + $t1309) - $l46) - $t1310;
} while (false);
$t1311 = __loadF64($l10 + 2864);
__storeF64($l10 + 2472, $t1311);
__storeF64($l10 + 2464, $l32 + $l28);
$t1312 = __loadF64($l10 + 2848);
__storeF64($l10 + 2456, $l31 + $t1312);
$l28 = ($l30 - $l28) - $l40;
__storeF64($l10 + 2480, (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0));
F789::run(($l10 + 4888) & 0xFFFFFFFF, ($l10 + 3168) & 0xFFFFFFFF, ($l10 + 2568) & 0xFFFFFFFF, ($l10 + 2456) & 0xFFFFFFFF, $l25, $l7, ($l10 + 4584) & 0xFFFFFFFF, $l17, $l19, $l27);
$t1313 = __loadI64($l0 + 4760);
$l13 = $t1313;
$t1314 = !__ltu64($l9, $l13);
if ($t1314) { break 2; }
$t1315 = __loadI32($l0 + 4752);
$l1 = $t1315;
do {
$t1316 = __loadI64($l0 + 4768);
$t1317 = ($t1316 !== 0);
if ($t1317) { break 1; }
__storeI64($l10 + 3504, 0);
__storeI64($l10 + 3520, 0);
__storeI64($l10 + 3512, $l13);
__storeI32($l10 + 3504, $l1);
F363::run(($l10 + 3504) & 0xFFFFFFFF, $l13, $l13, 3013669345);
$t1318 = __loadI32($l10 + 3504);
$l1 = $t1318;
__storeI32($l0 + 4752, $l1);
$t1319 = __loadI64($l10 + 3512);
__storeI64($l0 + 4760, $t1319);
$t1320 = __loadI64($l10 + 3520);
__storeI64($l0 + 4768, $t1320);
} while (false);
F272::run(((($l1 + $l3) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 4888) & 0xFFFFFFFF);
$l9 = $l80;
$l85 = $l50;
continue 8;
} while (false);
F41::run(1506834672, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1506834672, 259);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l46 = $l40;
} while (false);
$l35 = __add64($l35, 1);
} while (false);
do {
$t1321 = ($l83 !== 0);
if ($t1321) { break 1; }
__storeI64($l10 + 4064, 0);
__storeI64($l10 + 4080, 0);
__storeI64($l10 + 4072, $l50);
__storeI32($l10 + 4064, $l8);
F788::run(($l10 + 4064) & 0xFFFFFFFF, $l50, $l50, 3013669345);
__storeI64($l10 + 2240, 0);
$t1322 = __loadI32($l10 + 4064);
$l8 = $t1322;
__storeI32($l10 + 2240, $l8);
$t1323 = __loadI64($l10 + 4080);
$l83 = $t1323;
$t1324 = __loadI64($l10 + 4072);
$l50 = $t1324;
} while (false);
$l1 = ($l8 + (__mul32($l18, 112))) & 0xFFFFFFFF;
$t1325 = __loadI328U($l1);
$l12 = $t1325;
__storeI328($l1, 0);
$t1326 = ($l12 === 0);
if ($t1326) { continue 1; }
__copy($__bloodpdfEngineM, ($l10 + 5784) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
F360::run(($l10 + 5784) & 0xFFFFFFFF, $l31, $l46, $l37, $l27);
F361::run($l0, ($l10 + 5784) & 0xFFFFFFFF, $l5);
$t1327 = __loadI32($l10 + 4584);
$l1 = $t1327;
do {
$t1328 = __ltu64($l13, $l6);
if ($t1328) { break 1; }
F68::run(($l10 + 464) & 0xFFFFFFFF, $l1, $l13, $l6, 104, 3013669345);
__storeI64($l10 + 4584, 0);
$t1329 = __loadI32($l10 + 464);
$l1 = $t1329;
__storeI32($l10 + 4584, $l1);
$t1330 = __loadI64($l10 + 472);
$l6 = $t1330;
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l10 + 5784) & 0xFFFFFFFF, 104);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
break;
}
F41::run(1506834672, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1506834672, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1506834672, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1506834672, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1506834672, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1506834672, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 752);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1395797795, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 455);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 445);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 382);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F141::run(0, 0, 0);
break 20;
} while (false);
$t1331 = __loadI32($l10 + 2240);
F795::run($t1331, $l85, $l83);
do {
$t1332 = $l72;
if ($t1332) { break 1; }
F70::run($l64);
} while (false);
$t1333 = __loadI32($l10 + 3200);
$t1334 = __loadI64($l10 + 3208);
$t1335 = __loadI64($l10 + 3216);
F141::run($t1333, $t1334, $t1335);
do {
$t1336 = __loadI32($l0 + 5192);
$l1 = $t1336;
$l19 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1337 = ($l19 > $l1);
if ($t1337) { break 1; }
__storeI32($l0 + 5192, $l19);
break 20;
} while (false);
F38::run(1334131450, 809);
throw new \RuntimeException('wasm trap: unreachable');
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
$t1338 = ($l67 === 0);
if ($t1338) { break 1; }
$t1339 = F377::run($l0);
$l1 = $l1 | ((int)(($l32 > ($t1339 + (0.5)))));
$t1340 = $l4 & 1;
if ($t1340) { break 2; }
$l12 = 1;
$t1341 = (($l1 & 1) === 0);
if ($t1341) { break 3; }
break 5;
} while (false);
$l1 = 0;
$t1342 = (($l4 & 1) === 0);
if ($t1342) { break 2; }
} while (false);
$t1343 = __loadI64($l10 + 3640);
$t1344 = (((int)(($t1343 === 0))) === 0);
if ($t1344) { break 2; }
$t1345 = __loadI328U($l0 + 5205);
$t1346 = ($t1345 !== 1);
if ($t1346) { break 2; }
$t1347 = (((($l3 + 4294967289) & 0xFFFFFFFF) & 255) >= 252);
if ($t1347) { break 2; }
$l12 = $l1;
break 4;
} while (false);
$l12 = 0;
$t1348 = __loadI328U($l0 + 5205);
$t1349 = $t1348;
if ($t1349) { break 2; }
$t1350 = F350::run($l0);
$t1351 = (((int)((($l30 + $l32) > ($t1350 + (0.5))))) === 0);
if ($t1351) { break 2; }
F798::run($l0, ($l10 + 3168) & 0xFFFFFFFF, $l2, $l63, $l47, 0, ($l10 + 3608) & 0xFFFFFFFF, ($l10 + 3808) & 0xFFFFFFFF, ($l10 + 3672) & 0xFFFFFFFF, ($l10 + 2816) & 0xFFFFFFFF, ($l10 + 3640) & 0xFFFFFFFF);
break 4;
} while (false);
F798::run($l0, ($l10 + 3168) & 0xFFFFFFFF, $l2, $l63, $l47, $l3, ($l10 + 3608) & 0xFFFFFFFF, ($l10 + 3808) & 0xFFFFFFFF, ($l10 + 3672) & 0xFFFFFFFF, ($l10 + 2816) & 0xFFFFFFFF, ($l10 + 3640) & 0xFFFFFFFF);
$t1352 = $l1 & 1;
if ($t1352) { break 4; }
break 3;
} while (false);
$t1353 = (((int)(($l30 > (0.0)))) === 0);
if ($t1353) { break 1; }
$t1354 = __loadI64($l10 + 3640);
$t1355 = __loadI328U($l10 + 2816);
$t1356 = (((((int)(($t1354 !== 0))) | $t1355) & 1) === 0);
if ($t1356) { break 1; }
$t1357 = __loadF64($l24);
__storeF64($l24, $l30 + $t1357);
$t1358 = ($l12 === 0);
if ($t1358) { break 2; }
break 3;
} while (false);
$t1359 = $l12 & 1;
if ($t1359) { break 2; }
} while (false);
$t1360 = __loadI32($l0 + 5168);
$l3 = $t1360;
$t1361 = F358::run($l0);
$l28 = $l2 + $t1361;
$t1362 = F359::run($l0);
$t1363 = __loadF64($l0 + 5112);
$l30 = ($t1362 + $t1363) - $l45;
$l58 = $l3;
$t1364 = __loadI64($l10 + 3928);
$l50 = $t1364;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1365 = __ltu64($l13, $l51);
if ($t1365) { break 2; }
$t1366 = __loadI64($l14);
$l35 = $t1366;
$t1367 = !__ltu64($l35, $l42);
if ($t1367) { break 3; }
$l1 = ($l35 & 0xFFFFFFFF);
do {
$t1368 = ($l50 !== 0);
if ($t1368) { break 1; }
__storeI64($l10 + 4520, 0);
__storeI64($l10 + 4536, 0);
__storeI64($l10 + 4528, $l42);
__storeI32($l10 + 4520, $l39);
F788::run(($l10 + 4520) & 0xFFFFFFFF, $l42, $l42, 2668262901);
__storeI64($l10 + 3912, 0);
$t1369 = __loadI32($l10 + 4520);
$l39 = $t1369;
__storeI32($l10 + 3912, $l39);
$t1370 = __loadI64($l10 + 4536);
$l50 = $t1370;
$t1371 = __loadI64($l10 + 4528);
$l42 = $t1371;
} while (false);
$l1 = ($l39 + (__mul32($l1, 112))) & 0xFFFFFFFF;
$t1372 = __loadI328U($l1);
$l12 = $t1372;
__copy($__bloodpdfEngineM, ($l10 + 1104) & 0xFFFFFFFF, ($l1 + 1) & 0xFFFFFFFF, 111);
__storeI328($l1, 0);
do {
do {
$t1373 = ($l12 === 0);
if ($t1373) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 4784) & 0xFFFFFFFF, $l23, 104);
F360::run(($l10 + 4784) & 0xFFFFFFFF, $l28, $l30, $l37, $l27);
F361::run($l0, ($l10 + 4784) & 0xFFFFFFFF, $l3);
$t1374 = __loadI64($l0 + 4760);
$l35 = $t1374;
$t1375 = !__ltu64($l58, $l35);
if ($t1375) { break 2; }
$t1376 = __loadI32($l0 + 4752);
$l1 = $t1376;
do {
$t1377 = __loadI64($l0 + 4768);
$t1378 = ($t1377 !== 0);
if ($t1378) { break 1; }
__storeI64($l10 + 4384, 0);
__storeI64($l10 + 4400, 0);
__storeI64($l10 + 4392, $l35);
__storeI32($l10 + 4384, $l1);
F363::run(($l10 + 4384) & 0xFFFFFFFF, $l35, $l35, 2668262901);
$t1379 = __loadI32($l10 + 4384);
$l1 = $t1379;
__storeI32($l0 + 4752, $l1);
$t1380 = __loadI64($l10 + 4392);
__storeI64($l0 + 4760, $t1380);
$t1381 = __loadI64($l10 + 4400);
__storeI64($l0 + 4768, $t1381);
} while (false);
F272::run(((($l1 + (__mul32($l3, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 4784) & 0xFFFFFFFF);
} while (false);
$l51 = __add64($l51, 1);
$l14 = ($l14 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(1334131450, 685);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1382 = __loadF64($l24);
__storeF64($l24, $l32 + $t1382);
__storeI64($l10 + 3920, $l42);
__storeI64($l10 + 3928, $l50);
break 3;
} while (false);
F41::run(1334131450, 664);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1383 = __loadI328U($l0 + 5207);
$l71 = $t1383;
__storeI328($l0 + 5207, 1);
$t1384 = __loadI32($l0 + 5180);
$l1 = ($t1384 + 1) & 0xFFFFFFFF;
$t1385 = ($l1 === 0);
if ($t1385) { break 2; }
$l54 = __sub64($l80, $l51);
$t1386 = __loadI328U($l0 + 5204);
$l21 = $t1386;
$t1387 = __loadI328U($l0 + 5205);
$l22 = $t1387;
$t1388 = __loadF64($l0 + 5112);
$l40 = $t1388;
$t1389 = __loadI32($l0 + 5168);
$l18 = $t1389;
__storeI32($l0 + 5180, $l1);
$l62 = ($l18 + 128) & 0xFFFFFFFF;
$l20 = ((__mul32($l18, 896)) + 568) & 0xFFFFFFFF;
$l83 = $l18;
$l50 = 0;
$t1390 = __loadI64($l10 + 3928);
$l58 = $t1390;
$l46 = $l40;
$l34 = $l18;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1391 = ($l50 === $l54);
if ($t1391) { break 2; }
$t1392 = __loadI64((($l14 + (((($l50 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $t1392;
$t1393 = !__ltu64($l13, $l42);
if ($t1393) { break 6; }
$l1 = ($l13 & 0xFFFFFFFF);
do {
$t1394 = ($l58 !== 0);
if ($t1394) { break 1; }
__storeI64($l10 + 2848, 0);
__storeI64($l10 + 2864, 0);
__storeI64($l10 + 2856, $l42);
__storeI32($l10 + 2848, $l39);
F788::run(($l10 + 2848) & 0xFFFFFFFF, $l42, $l42, 164928061);
$t1395 = __loadI64($l10 + 2864);
$l58 = $t1395;
$t1396 = __loadI64($l10 + 2856);
$l42 = $t1396;
$t1397 = __loadI32($l10 + 2848);
$l39 = $t1397;
} while (false);
$l50 = __add64($l50, 1);
$l1 = ($l39 + (__mul32($l1, 112))) & 0xFFFFFFFF;
$t1398 = __loadI328U($l1);
$l12 = $t1398;
__storeI328($l1, 0);
$t1399 = ($l12 === 0);
if ($t1399) { continue 1; }
__copy($__bloodpdfEngineM, ($l10 + 3392) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
$t1400 = __loadF64($l10 + 3400);
$l28 = $l40 + ($t1400 - $l45);
$t1401 = __loadI64($l0 + 4760);
$l35 = $t1401;
$l1 = 0;
$l12 = $l20;
$l13 = $l83;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1402 = ($l1 !== 128);
if ($t1402) { break 1; }
$l1 = $l62;
break 3;
} while (false);
$t1403 = !__ltu64($l13, $l35);
if ($t1403) { break 9; }
do {
$t1404 = __loadI32($l0 + 4752);
$l4 = $t1404;
$l3 = ($l4 + $l12) & 0xFFFFFFFF;
$t1405 = __loadF64((($l3 + 272) & 0xFFFFFFFF));
$t1406 = __loadF64($l0 + 5128);
$l30 = $t1405 - $t1406;
$t1407 = (((int)(($l28 < ($l30 + (-0.01))))) === 0);
if ($t1407) { break 1; }
$l1 = ($l13 & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t1408 = __loadF64($l0 + 5120);
$l32 = $t1408;
$t1409 = ($l30 <= ($l32 + (0.5)));
if ($t1409) { break 1; }
$t1410 = (($l18 ^ $l1) === 4294967295);
if ($t1410) { break 11; }
$l28 = $l28 - $l30;
do {
$l25 = ((($l18 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t1411 = __ltu64($l25, $l35);
if ($t1411) { break 1; }
$t1412 = __loadI64($l3 + 16);
$l35 = $t1412;
__storeI64($l10 + 2584, $l35);
$t1413 = __loadI64($l3 + 8);
__storeI64($l10 + 2576, $t1413);
$t1414 = __loadI64($l3);
__storeI64($l10 + 2568, $t1414);
do {
do {
$t1415 = ($l35 > 0);
if ($t1415) { break 1; }
$t1416 = ($l35 !== -5764607523034234880);
if ($t1416) { break 2; }
} while (false);
F179::run(($l10 + 2568) & 0xFFFFFFFF);
$t1417 = __loadI32($l0 + 4752);
$l4 = $t1417;
$t1418 = __loadI64($l10 + 2584);
$l35 = $t1418;
} while (false);
$t1419 = __loadI328U($l0 + 5208);
$t1420 = __loadF64($l4 + 848);
F558::run(($l10 + 4888) & 0xFFFFFFFF, $l36, $l16, $l25, ($l10 + 2568) & 0xFFFFFFFF, $t1419, $t1420, 0);
do {
$t1421 = ($l35 < 1);
if ($t1421) { break 1; }
F61::run(($l10 + 2568) & 0xFFFFFFFF);
} while (false);
$t1422 = __loadI32($l0 + 4752);
$l3 = $t1422;
do {
$t1423 = __loadI64($l0 + 4760);
$l35 = $t1423;
$t1424 = __loadI64($l0 + 4768);
$l51 = $t1424;
$t1425 = __ltu64($l35, $l51);
if ($t1425) { break 1; }
F180::run(($l10 + 448) & 0xFFFFFFFF, $l3, $l35, $l51, 896, 164928061);
$t1426 = __loadI32($l10 + 448);
$l3 = $t1426;
$t1427 = __loadI64($l10 + 456);
$l51 = $t1427;
__storeI64($l0 + 4752, 0);
__storeI64($l0 + 4768, $l51);
__storeI32($l0 + 4752, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l3 + (__mul32((($l35 & 0xFFFFFFFF)), 896))) & 0xFFFFFFFF, ($l10 + 4888) & 0xFFFFFFFF, 896);
$l35 = __add64($l35, 1);
__storeI64($l0 + 4760, $l35);
} while (false);
$l28 = $l28 + $l32;
$l12 = ($l12 + 896) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = ($l18 + $l1) & 0xFFFFFFFF;
} while (false);
__storeI32($l0 + 5168, $l1);
$t1428 = !__ltu64($l1, $l35);
if ($t1428) { break 9; }
$t1429 = __loadI32($l0 + 4752);
$l12 = ($t1429 + (__mul32($l1, 896))) & 0xFFFFFFFF;
$t1430 = __loadI64($l12 + 568);
__storeI64($l10 + 2456, $t1430);
$t1431 = __loadI64($l12 + 576);
__storeI64($l10 + 2464, $t1431);
$t1432 = __loadI64($l12 + 584);
$l13 = $t1432;
__storeI64($l10 + 2472, $l13);
do {
do {
$t1433 = ($l13 > 0);
if ($t1433) { break 1; }
$t1434 = ($l13 !== -5764607523034234880);
if ($t1434) { break 2; }
} while (false);
F179::run(($l10 + 2456) & 0xFFFFFFFF);
} while (false);
do {
$t1435 = __loadI64($l0 + 4816);
$t1436 = ($t1435 < 1);
if ($t1436) { break 1; }
F61::run($l33);
} while (false);
$t1437 = __loadI64($l10 + 2472);
__storeI64($l33 + 16, $t1437);
$t1438 = __loadI64($l10 + 2464);
__storeI64($l33 + 8, $t1438);
$t1439 = __loadI64($l10 + 2456);
__storeI64($l33, $t1439);
__storeF64($l24, (($l28 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l28))[1]) & 9223372036854775807))) ? (0.0) : $l28) : (0.0));
$l12 = $l21;
$l3 = $l22;
do {
$t1440 = ($l1 === $l18);
if ($t1440) { break 1; }
$t1441 = __loadF64($l0 + 5120);
$l3 = (int)(($l28 <= ($t1441 + (0.5))));
$l12 = 0;
} while (false);
__storeI328($l0 + 5204, $l12);
__storeI328($l0 + 5205, $l3 & 1);
F383::run($l0, ($l10 + 3392) & 0xFFFFFFFF, $l2, $l5, $l6, $l7, $l8, $l9);
do {
$t1442 = __loadI32($l0 + 5168);
$l1 = $t1442;
$t1443 = ($l1 <= $l34);
if ($t1443) { break 1; }
__storeI64($l10 + 3928, $l58);
__storeI64($l10 + 3920, $l42);
__storeI32($l10 + 3912, $l39);
$t1444 = __loadF64($l24);
$l46 = $t1444;
$l34 = $l1;
continue 2;
} while (false);
$t1445 = ($l1 !== $l34);
if ($t1445) { continue 1; }
$t1446 = __loadF64($l24);
$l28 = $t1446;
$t1447 = (((int)(($l28 > $l46))) === 0);
if ($t1447) { continue 1; }
__storeI64($l10 + 3928, $l58);
__storeI64($l10 + 3920, $l42);
__storeI32($l10 + 3912, $l39);
$l46 = $l28;
continue 1;
}
} while (false);
__storeI64($l10 + 3928, $l58);
__storeI64($l10 + 3920, $l42);
__storeI32($l10 + 3912, $l39);
$t1448 = __loadI32($l0 + 5180);
$l1 = $t1448;
$l12 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t1449 = ($l12 > $l1);
if ($t1449) { break 8; }
__storeI328($l0 + 5207, $l71);
__storeI32($l0 + 5180, $l12);
__storeI32($l0 + 5168, $l34);
$t1450 = __loadI64($l0 + 4760);
$t1451 = !__ltu64($l34, $t1450);
if ($t1451) { break 9; }
$t1452 = __loadI32($l0 + 4752);
$l1 = ($t1452 + (__mul32($l34, 896))) & 0xFFFFFFFF;
$t1453 = __loadI64($l1 + 568);
__storeI64($l10 + 2344, $t1453);
$t1454 = __loadI64($l1 + 576);
__storeI64($l10 + 2352, $t1454);
$t1455 = __loadI64($l1 + 584);
$l13 = $t1455;
__storeI64($l10 + 2360, $l13);
do {
do {
$t1456 = ($l13 > 0);
if ($t1456) { break 1; }
$t1457 = ($l13 !== -5764607523034234880);
if ($t1457) { break 2; }
} while (false);
F179::run(($l10 + 2344) & 0xFFFFFFFF);
} while (false);
do {
$t1458 = __loadI64($l0 + 4816);
$t1459 = ($t1458 < 1);
if ($t1459) { break 1; }
F61::run($l33);
} while (false);
$t1460 = __loadI64($l10 + 2360);
__storeI64($l33 + 16, $t1460);
$t1461 = __loadI64($l10 + 2352);
__storeI64($l33 + 8, $t1461);
$t1462 = __loadI64($l10 + 2344);
__storeI64($l33, $t1462);
__storeI328($l0 + 5204, 1);
__storeF64($l0 + 5112, $l46);
} while (false);
__storeI328($l0 + 5205, 0);
$t1463 = __loadI64($l10 + 3640);
$l13 = __add64($t1463, 1);
$t1464 = ($l13 === 0);
if ($t1464) { break 9; }
__storeI64($l10 + 3640, $l13);
$t1465 = F387::run($l38);
$l1 = $t1465;
$l51 = $l80;
$l32 = $l31;
$t1466 = $l15;
if ($t1466) { continue 2; }
$l51 = $l80;
$l32 = $l31;
$t1467 = (($l1 & 1) === 0);
if ($t1467) { continue 2; }
F798::run($l0, ($l10 + 3168) & 0xFFFFFFFF, $l2, $l63, $l47, $l38, ($l10 + 3608) & 0xFFFFFFFF, ($l10 + 3808) & 0xFFFFFFFF, ($l10 + 3672) & 0xFFFFFFFF, ($l10 + 2816) & 0xFFFFFFFF, ($l10 + 3640) & 0xFFFFFFFF);
$l51 = $l80;
$l32 = $l31;
continue 2;
} while (false);
break;
}
F38::run(82464030, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(82464030, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(82464030, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(82464030, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(82464030, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(82464030, 225);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(82464030, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1334131450, 706);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1334131450, 131);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64((($l29 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l13 = $l50;
continue 1;
}
} while (false);
do {
$t1468 = __ltu64($l13, $l75);
if ($t1468) { break 1; }
F68::run(($l10 + 512) & 0xFFFFFFFF, $l29, $l13, $l75, 8, 2668262901);
$t1469 = __loadI32($l10 + 512);
$l29 = $t1469;
$t1470 = __loadI64($l10 + 520);
$l75 = $t1470;
} while (false);
__storeI64((($l29 + $l1) & 0xFFFFFFFF), $l13);
$l13 = __add64($l13, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l0 + 5204, 1);
F553::run($l0, $l26);
break 5;
} while (false);
$t1471 = (($l39 & 255) !== 1);
if ($t1471) { break 1; }
F364::run(($l10 + 4888) & 0xFFFFFFFF);
} while (false);
$t1472 = __loadI32($l10 + 3864);
$t1473 = __loadI64($l10 + 3872);
$t1474 = __loadI64($l10 + 3880);
F795::run($t1472, $t1473, $t1474);
$t1475 = __loadI32($l10 + 2272);
$t1476 = __loadI64($l10 + 2280);
$t1477 = __loadI64($l10 + 2288);
F141::run($t1475, $t1476, $t1477);
} while (false);
__storeI328($l0 + 5204, 1);
F553::run($l0, $l26);
break 2;
} while (false);
F553::run($l0, $l26);
$l11 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l10 + 5888) & 0xFFFFFFFF;
return $l11;
}
}
