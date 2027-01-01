<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1198 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0;
$l5 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = !__ltu64($l3, 33);
if ($t0) { break 1; }
$l6 = 1050663;
$l7 = 18;
break 2;
} while (false);
$l6 = 1057832;
$l7 = 21;
$t1 = __loadI328U($l2);
$t2 = ($t1 !== 137);
if ($t2) { break 1; }
$t3 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$t4 = ($t3 !== 80);
if ($t4) { break 1; }
$t5 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$t6 = ($t5 !== 78);
if ($t6) { break 1; }
$t7 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$t8 = ($t7 !== 71);
if ($t8) { break 1; }
$t9 = __loadI328U((($l2 + 4) & 0xFFFFFFFF));
$t10 = ($t9 !== 13);
if ($t10) { break 1; }
$t11 = __loadI328U((($l2 + 5) & 0xFFFFFFFF));
$t12 = ($t11 !== 10);
if ($t12) { break 1; }
$t13 = __loadI328U((($l2 + 6) & 0xFFFFFFFF));
$t14 = ($t13 !== 26);
if ($t14) { break 1; }
$t15 = __loadI328U((($l2 + 7) & 0xFFFFFFFF));
$t16 = ($t15 !== 10);
if ($t16) { break 1; }
__storeI64($l5 + 240, 0);
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, 0);
__storeI64($l5 + 168, 0);
__storeI64($l5 + 176, 0);
__storeI64($l5 + 184, 0);
__storeI64($l5 + 200, 0);
__storeI64($l5 + 208, 0);
__storeI64($l5 + 216, 0);
__storeI64($l5 + 144, 0);
__storeI64($l5 + 152, 0);
__storeI64($l5 + 160, 0);
$l8 = ($l2 + 8) & 0xFFFFFFFF;
$l9 = 0;
$l7 = 8;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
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
$l19 = __add64($l7, 12);
$t17 = __ltu64($l3, $l19);
if ($t17) { break 1; }
do {
$l20 = __add64($l7, 8);
$t18 = F1204::run($l2, $l3, $l7);
$l21 = $t18;
$l22 = $l21;
$l23 = __add64($l20, $l22);
$l24 = __add64($l23, 4);
$t19 = !__ltu64($l3, $l24);
if ($t19) { break 1; }
do {
$t20 = __loadI64($l5 + 160);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = __loadI6432U($l5 + 144);
F85::run($t22);
} while (false);
do {
$t23 = __loadI64($l5 + 216);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = __loadI6432U($l5 + 200);
F85::run($t25);
} while (false);
do {
$t26 = __loadI64($l5 + 184);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI6432U($l5 + 168);
F85::run($t28);
} while (false);
$l6 = 1055858;
$l7 = 19;
$t29 = __loadI64($l5 + 240);
$t30 = (((int)(($t29 === 0))) === 0);
if ($t30) { break 18; }
break 21;
} while (false);
$l25 = ($l7 & 0xFFFFFFFF);
$l26 = ($l2 + $l25) & 0xFFFFFFFF;
$t31 = __loadI328U((($l26 + 7) & 0xFFFFFFFF));
$l27 = $t31;
$t32 = __loadI328U((($l26 + 6) & 0xFFFFFFFF));
$l28 = $t32;
$t33 = __loadI328U((($l26 + 5) & 0xFFFFFFFF));
$l29 = $t33;
do {
$l7 = __add64($l7, 4);
$l30 = ($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t34 = __loadI328U($l30);
$l31 = $t34;
$t35 = $l31 & 32;
if ($t35) { break 1; }
$l32 = __sub64($l23, $l7);
$l6 = 4294967295;
$l33 = 0;
$t36 = F1204::run($l2, $l3, $l23);
$l34 = $t36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t37 = ($l33 === $l32);
if ($t37) { break 1; }
$t38 = __loadI328U((($l30 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $l6 ^ $t38;
$l7 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t39 = ($l7 === 0);
if ($t39) { break 3; }
$l35 = $l6 >> (1 & 31);
$l6 = ($l6 & 1) ? ($l35 ^ 3988292384) : $l35;
$l7 = __add64($l7, -1);
continue 1;
}
} while (false);
$t40 = (($l6 ^ $l34) === 4294967295);
if ($t40) { break 3; }
do {
$t41 = __loadI64($l5 + 160);
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$t43 = __loadI6432U($l5 + 144);
F85::run($t43);
} while (false);
do {
$t44 = __loadI64($l5 + 216);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI6432U($l5 + 200);
F85::run($t46);
} while (false);
do {
$t47 = __loadI64($l5 + 184);
$t48 = ($t47 === 0);
if ($t48) { break 1; }
$t49 = __loadI6432U($l5 + 168);
F85::run($t49);
} while (false);
$l6 = 1061532;
$l7 = 21;
$t50 = __loadI64($l5 + 240);
$t51 = (((int)(($t50 === 0))) === 0);
if ($t51) { break 20; }
break 23;
} while (false);
$l33 = __add64($l33, 1);
continue 1;
}
} while (false);
$l7 = $l24;
do {
do {
do {
do {
do {
do {
$t52 = ($l31 + 4294967193) & 0xFFFFFFFF;
if ($t52 === 0) { break 2; } elseif ($t52 === 1) { continue 25; } elseif ($t52 === 2) { break 4; } else { break 1; }
} while (false);
do {
do {
$t53 = ($l31 + 4294967181) & 0xFFFFFFFF;
if ($t53 === 0) { break 4; } elseif ($t53 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t54 = ($l31 === 80);
if ($t54) { break 1; }
$l7 = $l24;
$t55 = ($l31 !== 73);
if ($t55) { continue 26; }
$l7 = $l24;
do {
$t56 = ($l29 + 4294967228) & 0xFFFFFFFF;
if ($t56 === 0) { break 7; } elseif ($t56 === 1) { break 8; } elseif ($t56 === 2) { continue 27; } elseif ($t56 === 3) { continue 27; } elseif ($t56 === 4) { break 1; } else { continue 27; }
} while (false);
$l7 = $l24;
$t57 = (($l28 & 255) !== 68);
if ($t57) { continue 26; }
$l7 = $l24;
$t58 = (($l27 & 255) !== 82);
if ($t58) { continue 26; }
do {
$t59 = ($l21 > 12);
if ($t59) { break 1; }
do {
$t60 = __loadI64($l5 + 160);
$t61 = ($t60 === 0);
if ($t61) { break 1; }
$t62 = __loadI6432U($l5 + 144);
F85::run($t62);
} while (false);
do {
$t63 = __loadI64($l5 + 216);
$t64 = ($t63 === 0);
if ($t64) { break 1; }
$t65 = __loadI6432U($l5 + 200);
F85::run($t65);
} while (false);
do {
$t66 = __loadI64($l5 + 184);
$t67 = ($t66 === 0);
if ($t67) { break 1; }
$t68 = __loadI6432U($l5 + 168);
F85::run($t68);
} while (false);
$l6 = 1056185;
$l7 = 29;
$t69 = __loadI64($l5 + 240);
$t70 = (((int)(($t69 === 0))) === 0);
if ($t70) { break 25; }
break 28;
} while (false);
$t71 = F1204::run($l2, $l3, $l20);
$l18 = $t71;
do {
$t72 = F1204::run($l2, $l3, $l19);
$l9 = $t72;
$t73 = ((((16384 - $l9) & 0xFFFFFFFF) | ((16384 - $l18) & 0xFFFFFFFF)) < 16384);
if ($t73) { break 1; }
do {
$t74 = __loadI64($l5 + 160);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
$t76 = __loadI6432U($l5 + 144);
F85::run($t76);
} while (false);
do {
$t77 = __loadI64($l5 + 216);
$t78 = ($t77 === 0);
if ($t78) { break 1; }
$t79 = __loadI6432U($l5 + 200);
F85::run($t79);
} while (false);
do {
$t80 = __loadI64($l5 + 184);
$t81 = ($t80 === 0);
if ($t81) { break 1; }
$t82 = __loadI6432U($l5 + 168);
F85::run($t82);
} while (false);
$l6 = 1052641;
$l7 = 22;
$t83 = __loadI64($l5 + 240);
$t84 = (((int)(($t83 === 0))) === 0);
if ($t84) { break 25; }
break 28;
} while (false);
do {
$t85 = __ltu64((__mul64($l9, $l18)), 67108865);
if ($t85) { break 1; }
do {
$t86 = __loadI64($l5 + 160);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
$t88 = __loadI6432U($l5 + 144);
F85::run($t88);
} while (false);
do {
$t89 = __loadI64($l5 + 216);
$t90 = ($t89 === 0);
if ($t90) { break 1; }
$t91 = __loadI6432U($l5 + 200);
F85::run($t91);
} while (false);
do {
$t92 = __loadI64($l5 + 184);
$t93 = ($t92 === 0);
if ($t93) { break 1; }
$t94 = __loadI6432U($l5 + 168);
F85::run($t94);
} while (false);
$l6 = 1051443;
$l7 = 31;
$t95 = __loadI64($l5 + 240);
$t96 = (((int)(($t95 === 0))) === 0);
if ($t96) { break 25; }
break 28;
} while (false);
do {
do {
$t97 = __loadI328U((($l26 + 18) & 0xFFFFFFFF));
$t98 = $t97 & 255;
if ($t98) { break 1; }
$t99 = __loadI328U((($l26 + 19) & 0xFFFFFFFF));
$t100 = $t99 & 255;
if ($t100) { break 1; }
$t101 = __loadI328U((($l26 + 20) & 0xFFFFFFFF));
$l15 = $t101;
$t102 = (($l15 & 255) > 1);
if ($t102) { break 1; }
do {
$t103 = __loadI328U((($l26 + 16) & 0xFFFFFFFF));
$l17 = $t103;
$l6 = ($l17 + 4294967295) & 0xFFFFFFFF;
$t104 = ((($l17 ^ $l6) & 255) <= ($l6 & 255));
if ($t104) { break 1; }
$t105 = $l17 & 31;
if ($t105) { break 3; }
} while (false);
do {
$t106 = __loadI64($l5 + 160);
$t107 = ($t106 === 0);
if ($t107) { break 1; }
$t108 = __loadI6432U($l5 + 144);
F85::run($t108);
} while (false);
do {
$t109 = __loadI64($l5 + 216);
$t110 = ($t109 === 0);
if ($t110) { break 1; }
$t111 = __loadI6432U($l5 + 200);
F85::run($t111);
} while (false);
do {
$t112 = __loadI64($l5 + 184);
$t113 = ($t112 === 0);
if ($t113) { break 1; }
$t114 = __loadI6432U($l5 + 168);
F85::run($t114);
} while (false);
$l6 = 1056086;
$l7 = 21;
$t115 = __loadI64($l5 + 240);
$t116 = (((int)(($t115 === 0))) === 0);
if ($t116) { break 26; }
break 29;
} while (false);
do {
$t117 = __loadI64($l5 + 160);
$t118 = ($t117 === 0);
if ($t118) { break 1; }
$t119 = __loadI6432U($l5 + 144);
F85::run($t119);
} while (false);
do {
$t120 = __loadI64($l5 + 216);
$t121 = ($t120 === 0);
if ($t121) { break 1; }
$t122 = __loadI6432U($l5 + 200);
F85::run($t122);
} while (false);
do {
$t123 = __loadI64($l5 + 184);
$t124 = ($t123 === 0);
if ($t124) { break 1; }
$t125 = __loadI6432U($l5 + 168);
F85::run($t125);
} while (false);
$l6 = 1059178;
$l7 = 44;
$t126 = __loadI64($l5 + 240);
$t127 = (((int)(($t126 === 0))) === 0);
if ($t127) { break 25; }
break 28;
} while (false);
do {
$t128 = __loadI328U((($l26 + 17) & 0xFFFFFFFF));
$l16 = $t128;
$l6 = $l16 & 255;
$t129 = ((int)(($l6 !== 4))) & ((int)((($l16 & 251) !== 2)));
if ($t129) { break 1; }
$t130 = ($l17 === 8);
if ($t130) { break 1; }
$t131 = ($l17 === 16);
if ($t131) { break 1; }
do {
$t132 = __loadI64($l5 + 160);
$t133 = ($t132 === 0);
if ($t133) { break 1; }
$t134 = __loadI6432U($l5 + 144);
F85::run($t134);
} while (false);
do {
$t135 = __loadI64($l5 + 216);
$t136 = ($t135 === 0);
if ($t136) { break 1; }
$t137 = __loadI6432U($l5 + 200);
F85::run($t137);
} while (false);
do {
$t138 = __loadI64($l5 + 184);
$t139 = ($t138 === 0);
if ($t139) { break 1; }
$t140 = __loadI6432U($l5 + 168);
F85::run($t140);
} while (false);
$l6 = 1057927;
$l7 = 36;
$t141 = __loadI64($l5 + 240);
$t142 = (((int)(($t141 === 0))) === 0);
if ($t142) { break 25; }
break 28;
} while (false);
$l14 = 1;
$l7 = $l24;
$t143 = ($l6 !== 3);
if ($t143) { continue 26; }
$l7 = $l24;
$t144 = ($l17 !== 16);
if ($t144) { continue 26; }
do {
$t145 = __loadI64($l5 + 160);
$t146 = ($t145 === 0);
if ($t146) { break 1; }
$t147 = __loadI6432U($l5 + 144);
F85::run($t147);
} while (false);
do {
$t148 = __loadI64($l5 + 216);
$t149 = ($t148 === 0);
if ($t149) { break 1; }
$t150 = __loadI6432U($l5 + 200);
F85::run($t150);
} while (false);
do {
$t151 = __loadI64($l5 + 184);
$t152 = ($t151 === 0);
if ($t152) { break 1; }
$t153 = __loadI6432U($l5 + 168);
F85::run($t153);
} while (false);
$l6 = 1061468;
$l7 = 26;
$t154 = __loadI64($l5 + 240);
$t155 = (((int)(($t154 === 0))) === 0);
if ($t155) { break 24; }
break 27;
} while (false);
$l7 = $l24;
$t156 = ($l29 !== 76);
if ($t156) { continue 25; }
$l7 = $l24;
$t157 = (($l28 & 255) !== 84);
if ($t157) { continue 25; }
$l7 = $l24;
$t158 = (($l27 & 255) !== 69);
if ($t158) { continue 25; }
$l7 = __remu64($l22, 3);
do {
$t159 = ((($l21 + 4294967295) & 0xFFFFFFFF) > 767);
if ($t159) { break 1; }
$t160 = ($l7 !== 0);
if ($t160) { break 1; }
$t161 = __loadI64($l5 + 232);
$t162 = __ltu64(768, (__add64($t161, $l22)));
if ($t162) { break 1; }
$l6 = ($l8 + $l25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t163 = ($l22 === 0);
if ($t163) { break 26; }
$t164 = __loadI328U($l6);
$l35 = $t164;
$t165 = F74::run(($l5 + 224) & 0xFFFFFFFF, 1, 277993151);
__storeI328($t165, $l35);
$l22 = __add64($l22, -1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t166 = __loadI64($l5 + 160);
$t167 = ($t166 === 0);
if ($t167) { break 1; }
$t168 = __loadI6432U($l5 + 144);
F85::run($t168);
} while (false);
do {
$t169 = __loadI64($l5 + 216);
$t170 = ($t169 === 0);
if ($t170) { break 1; }
$t171 = __loadI6432U($l5 + 200);
F85::run($t171);
} while (false);
do {
$t172 = __loadI64($l5 + 184);
$t173 = ($t172 === 0);
if ($t173) { break 1; }
$t174 = __loadI6432U($l5 + 168);
F85::run($t174);
} while (false);
$l6 = 1056215;
$l7 = 29;
$t175 = __loadI64($l5 + 240);
$t176 = (((int)(($t175 === 0))) === 0);
if ($t176) { break 23; }
break 26;
} while (false);
$l7 = $l24;
$t177 = ($l29 !== 82);
if ($t177) { continue 24; }
$l7 = $l24;
$t178 = (($l28 & 255) !== 78);
if ($t178) { continue 24; }
$l7 = $l24;
$t179 = (($l27 & 255) !== 83);
if ($t179) { continue 24; }
$t180 = ($l21 > 256);
if ($t180) { break 21; }
$t181 = __loadI64($l5 + 176);
$t182 = __ltu64(256, (__add64($t181, $l22)));
if ($t182) { break 21; }
$l6 = ($l8 + $l25) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t183 = ($l22 === 0);
if ($t183) { break 24; }
$t184 = __loadI328U($l6);
$l35 = $t184;
$t185 = F74::run(($l5 + 168) & 0xFFFFFFFF, 1, 277993151);
__storeI328($t185, $l35);
$l22 = __add64($l22, -1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = $l24;
$t186 = ($l21 < 4);
if ($t186) { continue 23; }
$l7 = $l24;
$t187 = ($l29 !== 65);
if ($t187) { continue 23; }
$l7 = $l24;
$t188 = (($l28 & 255) !== 77);
if ($t188) { continue 23; }
$l7 = $l24;
$t189 = (($l27 & 255) !== 65);
if ($t189) { continue 23; }
$t190 = F1204::run($l2, $l3, $l20);
$l13 = $t190;
break 22;
} while (false);
$l12 = ((((int)(($l29 === 82))) & ((int)((($l28 & 255) === 71)))) & ((int)((($l27 & 255) === 66)))) | $l12;
break 21;
} while (false);
$l11 = ((((int)(($l29 === 67))) & ((int)((($l28 & 255) === 67)))) & ((int)((($l27 & 255) === 80)))) | $l11;
break 20;
} while (false);
$l7 = $l24;
$t191 = ($l21 === 0);
if ($t191) { continue 20; }
$l7 = $l24;
$t192 = (($l28 & 255) !== 65);
if ($t192) { continue 20; }
$l7 = $l24;
$t193 = (($l27 & 255) !== 84);
if ($t193) { continue 20; }
$t194 = F74::run(($l5 + 200) & 0xFFFFFFFF, 8, 277993151);
__storeI64($t194, $l20);
$t195 = F74::run(($l5 + 144) & 0xFFFFFFFF, 8, 277993151);
__storeI64($t195, $l22);
$l33 = __add64($l10, $l22);
$t196 = __ltu64($l33, $l10);
if ($t196) { break 3; }
$l7 = $l24;
$l10 = $l33;
continue 20;
} while (false);
$l7 = $l24;
$t197 = (($l28 & 255) !== 78);
if ($t197) { continue 19; }
$l7 = $l24;
$t198 = (($l27 & 255) !== 68);
if ($t198) { continue 19; }
} while (false);
do {
$t199 = $l14 & 1;
if ($t199) { break 1; }
do {
$t200 = __loadI64($l5 + 160);
$t201 = ($t200 === 0);
if ($t201) { break 1; }
$t202 = __loadI6432U($l5 + 144);
F85::run($t202);
} while (false);
do {
$t203 = __loadI64($l5 + 216);
$t204 = ($t203 === 0);
if ($t204) { break 1; }
$t205 = __loadI6432U($l5 + 200);
F85::run($t205);
} while (false);
do {
$t206 = __loadI64($l5 + 184);
$t207 = ($t206 === 0);
if ($t207) { break 1; }
$t208 = __loadI6432U($l5 + 168);
F85::run($t208);
} while (false);
$l6 = 1055835;
$l7 = 22;
$t209 = __loadI64($l5 + 240);
$t210 = (((int)(($t209 === 0))) === 0);
if ($t210) { break 17; }
break 20;
} while (false);
$t211 = __loadI64($l5 + 232);
$l24 = $t211;
do {
$t212 = (($l16 & 255) !== 3);
if ($t212) { break 1; }
$t213 = __ltu64(2, $l24);
if ($t213) { break 1; }
do {
$t214 = __loadI64($l5 + 160);
$t215 = ($t214 === 0);
if ($t215) { break 1; }
$t216 = __loadI6432U($l5 + 144);
F85::run($t216);
} while (false);
do {
$t217 = __loadI64($l5 + 216);
$t218 = ($t217 === 0);
if ($t218) { break 1; }
$t219 = __loadI6432U($l5 + 200);
F85::run($t219);
} while (false);
do {
$t220 = __loadI64($l5 + 184);
$t221 = ($t220 === 0);
if ($t221) { break 1; }
$t222 = __loadI6432U($l5 + 168);
F85::run($t222);
} while (false);
$l6 = 1055878;
$l7 = 30;
$t223 = __loadI64($l5 + 240);
$t224 = (((int)(($t223 === 0))) === 0);
if ($t224) { break 17; }
break 20;
} while (false);
do {
$t225 = ($l10 !== 0);
if ($t225) { break 1; }
do {
$t226 = __loadI64($l5 + 160);
$t227 = ($t226 === 0);
if ($t227) { break 1; }
$t228 = __loadI6432U($l5 + 144);
F85::run($t228);
} while (false);
do {
$t229 = __loadI64($l5 + 216);
$t230 = ($t229 === 0);
if ($t230) { break 1; }
$t231 = __loadI6432U($l5 + 200);
F85::run($t231);
} while (false);
do {
$t232 = __loadI64($l5 + 184);
$t233 = ($t232 === 0);
if ($t233) { break 1; }
$t234 = __loadI6432U($l5 + 168);
F85::run($t234);
} while (false);
$l6 = 1055812;
$l7 = 22;
$t235 = __loadI64($l5 + 240);
$t236 = ($t235 === 0);
if ($t236) { break 20; }
break 17;
} while (false);
$t237 = __loadI64($l5 + 160);
$l19 = $t237;
$t238 = __loadI64($l5 + 152);
$l32 = $t238;
$t239 = __loadI32($l5 + 144);
$l30 = $t239;
$t240 = __loadI64($l5 + 216);
$l36 = $t240;
$t241 = __loadI64($l5 + 208);
$l33 = $t241;
$t242 = __loadI32($l5 + 200);
$l26 = $t242;
$t243 = __loadI64($l5 + 184);
$l37 = $t243;
$t244 = __loadI64($l5 + 176);
$l23 = $t244;
$t245 = __loadI32($l5 + 172);
$l25 = $t245;
$t246 = __loadI32($l5 + 168);
$l29 = $t246;
$t247 = __loadI64($l5 + 240);
$l20 = $t247;
$t248 = __loadI32($l5 + 228);
$l21 = $t248;
$t249 = __loadI32($l5 + 224);
$l31 = $t249;
F97::run(($l5 + 120) & 0xFFFFFFFF, $l10);
$l6 = $l26;
$l35 = $l30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t250 = ($l33 === 0);
if ($t250) { break 2; }
$t251 = ($l32 === 0);
if ($t251) { break 4; }
$t252 = __loadI64($l6);
$l7 = $t252;
$t253 = __loadI64($l35);
$l22 = __add64($l7, $t253);
$t254 = __ltu64($l22, $l7);
if ($t254) { break 5; }
$t255 = __ltu64($l3, $l22);
if ($t255) { break 6; }
F1205::run(($l5 + 120) & 0xFFFFFFFF, ($l2 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l22, $l7));
$l33 = __add64($l33, -1);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l35 = ($l35 + 8) & 0xFFFFFFFF;
$l32 = __add64($l32, -1);
continue 1;
}
} while (false);
$t256 = __loadI64($l5 + 136);
$l22 = $t256;
$t257 = __loadI64($l5 + 128);
$l32 = $t257;
$t258 = __loadI32($l5 + 124);
$l35 = $t258;
$t259 = __loadI32($l5 + 120);
$l2 = $t259;
do {
$t260 = ($l36 === 0);
if ($t260) { break 1; }
F85::run($l26);
} while (false);
do {
$t261 = ($l19 === 0);
if ($t261) { break 1; }
F85::run($l30);
} while (false);
$l14 = ($l12 | ((int)(((($l13 + 4293967295) & 0xFFFFFFFF) < 4293968295)))) | $l11;
do {
$t262 = (($l4 & 1) === 0);
if ($t262) { break 1; }
$t263 = $l15 & 255;
if ($t263) { break 1; }
$t264 = (($l14 ^ 4294967295) | ((int)(($l23 !== 0)))) & 1;
if ($t264) { break 1; }
$t265 = __ltu64($l32, 6);
if ($t265) { break 1; }
$t266 = __loadI328U($l2);
$l6 = $t266;
$t267 = (($l6 & 143) !== 8);
if ($t267) { break 1; }
$t268 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$l4 = $t268;
$t269 = $l4 & 32;
if ($t269) { break 1; }
$t270 = __remu(((($l6 << (8 & 31)) & 0xFFFFFFFF) | $l4), 31);
if ($t270) { break 1; }
$l6 = $l16 & 255;
$l30 = $l17 & 255;
$l26 = (int)(($l30 < 9));
$l4 = (((int)(($l6 === 3))) & $l26) & (((int)(__ltu64((__add64($l24, -3)), 766))) & ((int)(((__remu64($l24, 3)) === 0))));
do {
$l30 = ((int)(($l6 === 2))) & ((int)(($l30 === 8)));
$t271 = ($l6) ? $l30 : $l26;
if ($t271) { break 1; }
$t272 = ($l4 === 0);
if ($t272) { break 2; }
} while (false);
do {
$t273 = ($l37 === 0);
if ($t273) { break 1; }
F85::run($l29);
} while (false);
$l26 = ($l30) ? 3 : 1;
do {
$t274 = $l4;
if ($t274) { break 1; }
$l24 = 0;
do {
$t275 = ($l20 === 0);
if ($t275) { break 1; }
F85::run($l31);
} while (false);
$l31 = 0;
$l21 = 0;
$l20 = 0;
} while (false);
__storeI328($l0 + 96, 1);
__storeI32($l0 + 80, $l1);
__storeI328($l0 + 101, $l17);
__storeI32($l0 + 88, $l9);
__storeI32($l0 + 84, $l18);
__storeI328($l0 + 97, $l30);
$l6 = 0;
__storeI328($l0 + 98, 0);
__storeI64($l0 + 24, $l22);
__storeI64($l0 + 16, $l32);
__storeI32($l0 + 12, $l35);
__storeI32($l0 + 8, $l2);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI64($l0 + 48, 0);
__storeI328($l0 + 103, $l26);
__storeI328($l0 + 102, 15);
__storeI3216($l0 + 99, 1);
__storeI32($l0 + 56, $l31);
__storeI32($l0 + 60, $l21);
__storeI64($l0 + 64, $l24);
__storeI64($l0 + 72, $l20);
break 14;
} while (false);
do {
$l6 = $l16 & 255;
$t276 = ($l6 > 6);
if ($t276) { break 1; }
$t277 = (((93 >> ($l6 & 31)) & 1) === 0);
if ($t277) { break 1; }
$t278 = __loadI64(((($l16 & 255) << (3 & 31)) & 0xFFFFFFFF) + 1238064);
$l38 = __mul64($t278, ($l17 & 255));
$l39 = $l9;
$l36 = $l18;
do {
do {
$t279 = (($l15 & 255) === 0);
if ($t279) { break 1; }
$l7 = 0;
$l19 = 0;
break 2;
} while (false);
F20::run(($l5 + 64) & 0xFFFFFFFF, $l39, 0, __add64((__shru64((__add64((__mul64($l38, $l36)), 7)), 3)), 1), 0);
$t280 = __loadI64($l5 + 72);
$t281 = (((int)(($t280 === 0))) === 0);
if ($t281) { break 7; }
$t282 = __loadI64($l5 + 64);
$l19 = $t282;
break 14;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = ((($l7 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l35;
$t283 = ($l7 === 7);
if ($t283) { break 15; }
$l35 = ($l6 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
$t284 = __loadI648U((($l6 + 1238029) & 0xFFFFFFFF));
$l3 = $t284;
$t285 = !__ltu64($l3, $l36);
if ($t285) { continue 1; }
$t286 = __loadI648U((($l6 + 1236364) & 0xFFFFFFFF));
$l33 = $t286;
$t287 = !__ltu64($l33, $l39);
if ($t287) { continue 1; }
break;
}
$t288 = __loadI648U((($l35 + 1236377) & 0xFFFFFFFF));
$l10 = $t288;
$l3 = __add64((__sub64($l36, $l3)), $l10);
$l40 = __add64($l3, -1);
$t289 = __ltu64($l3, $l40);
if ($t289) { break 8; }
$t290 = __loadI648U((($l35 + 1236370) & 0xFFFFFFFF));
$t291 = __sub64($l39, $l33);
$l33 = $t290;
$l3 = __add64($t291, $l33);
$l41 = __add64($l3, -1);
$t292 = __ltu64($l3, $l41);
if ($t292) { break 9; }
F20::run(($l5 + 96) & 0xFFFFFFFF, __divu64($l40, $l10), 0, $l38, 0);
$l3 = __divu64($l41, $l33);
$t293 = __loadI64($l5 + 104);
$t294 = (((int)(($t293 === 0))) === 0);
if ($t294) { break 10; }
$t295 = __loadI64($l5 + 96);
$l33 = $t295;
$l10 = __add64($l33, 7);
$t296 = __ltu64($l10, $l33);
if ($t296) { break 11; }
F20::run(($l5 + 80) & 0xFFFFFFFF, $l3, 0, __add64((__shru64($l10, 3)), 1), 0);
$t297 = __loadI64($l5 + 88);
$t298 = (((int)(($t297 === 0))) === 0);
if ($t298) { break 12; }
$t299 = __loadI64($l5 + 80);
$l3 = __add64($l19, $t299);
$t300 = __ltu64($l3, $l19);
if ($t300) { break 13; }
$l19 = $l3;
continue 1;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 26);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1057964);
do {
$t301 = ($l37 === 0);
if ($t301) { break 1; }
F85::run($l29);
} while (false);
do {
$t302 = ($l20 === 0);
if ($t302) { break 1; }
F85::run($l31);
} while (false);
$l6 = 1;
$t303 = ($l22 === 0);
if ($t303) { break 14; }
F85::run($l2);
break 14;
} while (false);
F45::run(138996575, 550);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(228108285, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(228108285, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(228108285, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(3259577, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(3259577, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(3259577, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(3259577, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(3259577, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(3259577, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(3259577, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l42 = ($l0 + 8) & 0xFFFFFFFF;
F262::run(($l5 + 224) & 0xFFFFFFFF, (($l32 === 0)) ? 1298368 : $l2, $l32, $l19);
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
$t304 = __loadI328U($l5 + 224);
$t305 = $t304;
if ($t305) { break 1; }
$t306 = __loadI64($l5 + 248);
$l43 = $t306;
$t307 = __loadI64($l5 + 240);
$l44 = $t307;
$t308 = __loadI32($l5 + 232);
$l30 = $t308;
do {
$t309 = ($l22 === 0);
if ($t309) { break 1; }
F85::run($l2);
} while (false);
$l27 = $l16 & 3;
$l6 = 1;
$l45 = 0;
do {
do {
$l35 = $l16 & 255;
$t310 = $l35;
if ($t310) { break 1; }
$t311 = __ltu64(1, $l23);
if ($t311) { break 2; }
} while (false);
do {
$t312 = ($l35 !== 2);
if ($t312) { break 1; }
$t313 = __ltu64(5, $l23);
if ($t313) { break 2; }
} while (false);
$l35 = $l16 & 255;
$l45 = (int)(($l35 === 6));
do {
$t314 = ($l35 !== 3);
if ($t314) { break 1; }
$t315 = ($l23 !== 0);
if ($t315) { break 2; }
} while (false);
$l6 = (int)((($l16 & 5) === 4));
} while (false);
$l7 = __mul64($l39, $l36);
F20::run(($l5 + 48) & 0xFFFFFFFF, $l7, 0, ($l27) ? 3 : 1, 0);
$t316 = __loadI64($l5 + 56);
$t317 = (((int)(($t316 === 0))) === 0);
if ($t317) { break 3; }
$l35 = (int)(__ltu64(8, $l38));
$l26 = 0;
$l28 = 0;
do {
$t318 = __loadI64($l5 + 48);
$l3 = $t318;
$l46 = (int)(($l3 === 0));
$t319 = $l46;
if ($t319) { break 1; }
$t320 = F270::run($l3, 1, 898773109);
$l28 = ($t320 & 0xFFFFFFFF);
} while (false);
$l33 = ($l35) ? $l38 : 8;
$l32 = 0;
do {
$t321 = (($l6 & ((int)(($l7 !== 0)))) !== 1);
if ($t321) { break 1; }
$t322 = F295::run($l7, 1, 898773109);
$l26 = ($t322 & 0xFFFFFFFF);
do {
$l35 = ($l7 & 0xFFFFFFFF);
$t323 = ($l35 === 0);
if ($t323) { break 1; }
__fill($__bloodpdfEngineM, $l26, 255, $l35);
} while (false);
$l32 = $l7;
} while (false);
$l47 = __shru64($l33, 3);
__storeI328($l5 + 281, $l16);
__storeI328($l5 + 280, $l17);
__storeI32($l5 + 276, $l9);
__storeI32($l5 + 272, $l18);
__storeI64($l5 + 264, $l37);
__storeI64($l5 + 256, $l23);
__storeI32($l5 + 252, $l25);
__storeI32($l5 + 248, $l29);
__storeI64($l5 + 240, $l20);
__storeI64($l5 + 232, $l24);
__storeI32($l5 + 228, $l21);
__storeI32($l5 + 224, $l31);
$t324 = $l15 & 255;
if ($t324) { break 5; }
$l7 = __mul64($l38, $l36);
$l48 = __shru64((__add64($l7, 7)), 3);
$l49 = __add64($l48, 1);
F20::run($l5, $l39, 0, $l49, 0);
$t325 = __loadI64($l5 + 8);
$t326 = (((int)(($t325 === 0))) === 0);
if ($t326) { break 4; }
$t327 = __loadI64($l5);
$t328 = !__ltu64($l44, $t327);
if ($t328) { break 2; }
F1206::run(($l5 + 224) & 0xFFFFFFFF);
do {
$t329 = ($l32 === 0);
if ($t329) { break 1; }
F85::run($l26);
} while (false);
do {
$t330 = $l46;
if ($t330) { break 1; }
F85::run($l28);
} while (false);
do {
$t331 = ($l43 === 0);
if ($t331) { break 1; }
F85::run($l30);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 25);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1059692);
$l6 = 1;
break 30;
} while (false);
$l6 = ($l5 + 232) & 0xFFFFFFFF;
$t332 = __loadI64($l6 + 16);
__storeI64($l42 + 16, $t332);
$t333 = __loadI64($l6 + 8);
__storeI64($l42 + 8, $t333);
$t334 = __loadI64($l6);
__storeI64($l42, $t334);
do {
$t335 = ($l37 === 0);
if ($t335) { break 1; }
F85::run($l29);
} while (false);
do {
$t336 = ($l20 === 0);
if ($t336) { break 1; }
F85::run($l31);
} while (false);
$l6 = 1;
$t337 = ($l22 === 0);
if ($t337) { break 29; }
F85::run($l2);
break 29;
} while (false);
$l33 = 0;
do {
do {
$t338 = ($l7 !== 0);
if ($t338) { break 1; }
__storeI64($l5 + 200, 0);
$l2 = 0;
$l31 = 0;
break 2;
} while (false);
$t339 = F270::run($l48, 1, 898773109);
$l7 = $t339;
$t340 = F270::run($l48, 1, 898773109);
$l33 = $t340;
__storeI32($l5 + 204, 0);
$l31 = ($l7 & 0xFFFFFFFF);
$l2 = ($l33 & 0xFFFFFFFF);
$l33 = $l48;
} while (false);
__storeI64($l5 + 216, $l33);
__storeI64($l5 + 208, $l33);
__storeI32($l5 + 200, $l2);
$l34 = (($l44 === 0)) ? 1298368 : $l30;
$l19 = __mul64($l36, 3);
$l8 = __mul32($l18, 3);
$l12 = $l45 & ((int)((($l17 & 255) === 8)));
$l11 = 0;
$l20 = 0;
$l21 = $l28;
$l50 = 0;
$l25 = $l26;
$l51 = $l33;
$l52 = $l33;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t341 = ($l24 === $l39);
if ($t341) { break 1; }
$l7 = __mul64($l24, $l49);
$t342 = __loadI328U((($l34 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F1207::run(($l5 + 168) & 0xFFFFFFFF, $t342, $l34, $l44, __add64($l7, 1), (($l51 === 0)) ? 1298368 : $l31, $l51, (int)(($l24 !== 0)), $l48, $l47, ($l5 + 200) & 0xFFFFFFFF);
$t343 = __loadI328U($l5 + 168);
$t344 = ($t343 === 0);
if ($t344) { break 2; }
$t345 = __loadI64($l5 + 192);
__storeI64($l42 + 16, $t345);
$t346 = __loadI64($l5 + 184);
__storeI64($l42 + 8, $t346);
$t347 = __loadI64($l5 + 176);
__storeI64($l42, $t347);
do {
$t348 = __loadI64($l5 + 216);
$t349 = ($t348 === 0);
if ($t349) { break 1; }
$t350 = __loadI6432U($l5 + 200);
F85::run($t350);
} while (false);
do {
$t351 = ($l52 === 0);
if ($t351) { break 1; }
F85::run($l31);
} while (false);
F1206::run(($l5 + 224) & 0xFFFFFFFF);
do {
$t352 = ($l32 === 0);
if ($t352) { break 1; }
F85::run($l26);
} while (false);
do {
$t353 = $l46;
if ($t353) { break 1; }
F85::run($l28);
} while (false);
$l6 = 1;
$t354 = ($l43 === 0);
if ($t354) { break 31; }
F85::run($l30);
break 31;
} while (false);
do {
$t355 = ($l33 === 0);
if ($t355) { break 1; }
F85::run($l2);
} while (false);
do {
$t356 = ($l52 === 0);
if ($t356) { break 1; }
F85::run($l31);
} while (false);
F1206::run(($l5 + 224) & 0xFFFFFFFF);
$t357 = (((int)(($l43 === 0))) === 0);
if ($t357) { break 15; }
break 16;
} while (false);
$t358 = __loadI64($l5 + 208);
$l23 = $t358;
$t359 = __loadI32($l5 + 200);
$l29 = $t359;
do {
do {
$t360 = $l12;
if ($t360) { break 1; }
$l35 = (($l23 === 0)) ? 1298368 : $l29;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t361 = ($l36 === $l7);
if ($t361) { break 3; }
F1208::run(($l5 + 224) & 0xFFFFFFFF, $l35, $l23, $l7, $l7, $l24, (int)(($l27 === 0)), $l6, $l28, $l3, $l26, $l32);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$l41 = __mul64((__shru64($l23, 2)), 3);
$l10 = __mul64((__shru64((__add64($l23, 3)), 2)), 3);
$l37 = __mul64((__shru64((__add64($l23, 2)), 2)), 3);
$l40 = __mul64((__shru64((__add64(((__ltu64(2, $l23)) ? $l23 : 2), 1)), 2)), 3);
$l7 = 0;
$l2 = $l21;
$l33 = $l50;
$l4 = $l25;
$l35 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t362 = ($l19 === $l7);
if ($t362) { break 2; }
$t363 = ($l10 === $l7);
if ($t363) { break 7; }
$l22 = __add64($l20, $l7);
$t364 = !__ltu64($l22, $l3);
if ($t364) { break 8; }
$t365 = __loadI328U($l35);
__storeI328($l2, $t365);
$t366 = ($l37 === $l7);
if ($t366) { break 9; }
$t367 = !__ltu64((__add64($l22, 1)), $l3);
if ($t367) { break 10; }
$t368 = __loadI328U((($l35 + 1) & 0xFFFFFFFF));
__storeI328((($l2 + 1) & 0xFFFFFFFF), $t368);
$t369 = ($l40 === $l7);
if ($t369) { break 11; }
$t370 = !__ltu64((__add64($l22, 2)), $l3);
if ($t370) { break 12; }
$t371 = __loadI328U((($l35 + 2) & 0xFFFFFFFF));
__storeI328((($l2 + 2) & 0xFFFFFFFF), $t371);
$t372 = ($l41 === $l7);
if ($t372) { break 13; }
$t373 = !__ltu64($l33, $l32);
if ($t373) { break 14; }
$t374 = __loadI328U((($l35 + 3) & 0xFFFFFFFF));
__storeI328($l4, $t374);
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$l33 = __add64($l33, 1);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l35 = ($l35 + 4) & 0xFFFFFFFF;
$l7 = __add64($l7, 3);
continue 1;
}
} while (false);
$l24 = __add64($l24, 1);
$t375 = __loadI64($l5 + 216);
$l7 = $t375;
__storeI64($l5 + 216, $l52);
__storeI64($l5 + 208, $l51);
$t376 = __loadI32($l5 + 204);
$l35 = $t376;
__storeI32($l5 + 204, $l11);
__storeI32($l5 + 200, $l31);
$l20 = __add64($l20, $l19);
$l21 = ($l21 + $l8) & 0xFFFFFFFF;
$l50 = __add64($l50, $l36);
$l25 = ($l25 + $l18) & 0xFFFFFFFF;
$l2 = $l31;
$l33 = $l52;
$l51 = $l23;
$l52 = $l7;
$l31 = $l29;
$l11 = $l35;
continue 1;
}
} while (false);
F45::run(449386554, 267);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l51 = 0;
$l37 = 0;
break 9;
} while (false);
F48::run(449386554, 390);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 386);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 401);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 414);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 427);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 421);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ((($l51 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = $l2;
$t377 = ($l51 === 7);
if ($t377) { break 2; }
$l2 = ($l35 + 1) & 0xFFFFFFFF;
$l51 = __add64($l51, 1);
$t378 = __loadI648U((($l35 + 1238029) & 0xFFFFFFFF));
$l22 = $t378;
$t379 = !__ltu64($l22, $l36);
if ($t379) { continue 1; }
$t380 = __loadI648U((($l35 + 1236364) & 0xFFFFFFFF));
$l52 = $t380;
$t381 = !__ltu64($l52, $l39);
if ($t381) { continue 1; }
break;
}
$t382 = __loadI648U((($l2 + 1236377) & 0xFFFFFFFF));
$l10 = $t382;
$l7 = __add64((__sub64($l36, $l22)), $l10);
$l33 = __add64($l7, -1);
$t383 = __ltu64($l7, $l33);
if ($t383) { break 5; }
$l20 = __divu64($l33, $l10);
$t384 = __loadI648U((($l2 + 1236370) & 0xFFFFFFFF));
$l53 = $t384;
$l7 = __add64((__sub64($l39, $l52)), $l53);
$l33 = __add64($l7, -1);
$t385 = __ltu64($l7, $l33);
if ($t385) { break 6; }
F20::run(($l5 + 32) & 0xFFFFFFFF, $l20, 0, $l38, 0);
$l48 = __divu64($l33, $l53);
$t386 = __loadI64($l5 + 40);
$t387 = (((int)(($t386 === 0))) === 0);
if ($t387) { break 7; }
$t388 = __loadI64($l5 + 32);
$l7 = $t388;
$l33 = __add64($l7, 7);
$t389 = __ltu64($l33, $l7);
if ($t389) { break 8; }
$l49 = __shru64($l33, 3);
$l54 = __add64($l49, 1);
F20::run(($l5 + 16) & 0xFFFFFFFF, $l48, 0, $l54, 0);
$t390 = __loadI64($l5 + 24);
$t391 = (((int)(($t390 === 0))) === 0);
if ($t391) { break 9; }
$t392 = __loadI64($l5 + 16);
$l7 = __add64($l37, $t392);
$t393 = __ltu64($l7, $l37);
if ($t393) { break 10; }
do {
$t394 = !__ltu64($l44, $l7);
if ($t394) { break 1; }
F1206::run(($l5 + 224) & 0xFFFFFFFF);
do {
$t395 = ($l32 === 0);
if ($t395) { break 1; }
F85::run($l26);
} while (false);
F85::run($l28);
do {
$t396 = ($l43 === 0);
if ($t396) { break 1; }
F85::run($l30);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 36);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1059681);
$l6 = 1;
break 19;
} while (false);
$l4 = 0;
$l40 = 0;
$l35 = 0;
$l7 = 0;
$l2 = 0;
do {
$t397 = __ltu64($l33, 8);
if ($t397) { break 1; }
$t398 = F270::run($l49, 1, 898773109);
$l2 = ($t398 & 0xFFFFFFFF);
$t399 = F270::run($l49, 1, 898773109);
$l35 = ($t399 & 0xFFFFFFFF);
$l7 = $l49;
} while (false);
$l33 = $l7;
$l31 = 0;
$l41 = $l7;
$l50 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l5 + 216, $l33);
__storeI64($l5 + 208, $l7);
__storeI32($l5 + 204, $l4);
__storeI32($l5 + 200, $l35);
do {
do {
$t400 = !__ltu64($l40, $l48);
if ($t400) { break 1; }
$t401 = __ltu64($l37, $l44);
if ($t401) { break 2; }
F48::run(449386554, 546);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t402 = ($l33 === 0);
if ($t402) { break 1; }
F85::run($l35);
} while (false);
$t403 = ($l50 === 0);
if ($t403) { continue 4; }
F85::run($l2);
continue 4;
} while (false);
$t404 = __loadI328U((($l30 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F1207::run(($l5 + 168) & 0xFFFFFFFF, $t404, $l30, $l44, __add64($l37, 1), (($l41 === 0)) ? 1298368 : $l2, $l41, (int)(($l40 !== 0)), $l49, $l47, ($l5 + 200) & 0xFFFFFFFF);
do {
do {
$t405 = __loadI328U($l5 + 168);
$t406 = $t405;
if ($t406) { break 1; }
$l19 = __add64($l52, (__mul64($l40, $l53)));
$t407 = __ltu64($l19, $l52);
if ($t407) { break 14; }
$l40 = __add64($l40, 1);
$t408 = __loadI32($l5 + 200);
$l29 = $t408;
$t409 = __loadI64($l5 + 208);
$l23 = $t409;
$l35 = (($l23 === 0)) ? 1298368 : $l29;
$l37 = __add64($l37, $l54);
$l33 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t410 = !__ltu64($l7, $l20);
if ($t410) { break 3; }
$l24 = __add64($l22, $l33);
$t411 = __ltu64($l24, $l22);
if ($t411) { break 16; }
F1208::run(($l5 + 224) & 0xFFFFFFFF, $l35, $l23, $l7, $l24, $l19, (int)(($l27 === 0)), $l6, $l28, $l3, $l26, $l32);
$l33 = __add64($l33, $l10);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$t412 = __loadI64($l5 + 192);
__storeI64($l42 + 16, $t412);
$t413 = __loadI64($l5 + 184);
__storeI64($l42 + 8, $t413);
$t414 = __loadI64($l5 + 176);
__storeI64($l42, $t414);
do {
$t415 = __loadI64($l5 + 216);
$t416 = ($t415 === 0);
if ($t416) { break 1; }
$t417 = __loadI6432U($l5 + 200);
F85::run($t417);
} while (false);
do {
$t418 = ($l50 === 0);
if ($t418) { break 1; }
F85::run($l2);
} while (false);
F1206::run(($l5 + 224) & 0xFFFFFFFF);
do {
$t419 = ($l32 === 0);
if ($t419) { break 1; }
F85::run($l26);
} while (false);
F85::run($l28);
$l6 = 1;
$t420 = ($l43 === 0);
if ($t420) { break 20; }
F85::run($l30);
break 20;
} while (false);
$l35 = $l2;
$l4 = $l31;
$l7 = $l41;
$l33 = $l50;
$l2 = $l29;
$t421 = __loadI32($l5 + 204);
$l31 = $t421;
$l41 = $l23;
$t422 = __loadI64($l5 + 216);
$l50 = $t422;
continue 1;
}
} while (false);
break;
}
F1206::run(($l5 + 224) & 0xFFFFFFFF);
$t423 = ($l43 === 0);
if ($t423) { break 2; }
} while (false);
F85::run($l30);
} while (false);
$t424 = ($l6 === 0);
if ($t424) { break 9; }
$l7 = $l32;
$l6 = $l26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t425 = ($l7 === 0);
if ($t425) { break 2; }
$l7 = __add64($l7, -1);
$t426 = __loadI328U($l6);
$l35 = $t426;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t427 = ($l35 === 255);
if ($t427) { continue 1; }
break 14;
}
} while (false);
$t428 = ($l32 === 0);
if ($t428) { break 11; }
break 10;
} while (false);
F45::run(449386554, 492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 502);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 513);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 523);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 521);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 576);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 586);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t429 = ($l32 === 0);
if ($t429) { break 2; }
} while (false);
F85::run($l26);
} while (false);
$l32 = 0;
$l26 = 0;
} while (false);
do {
$t430 = $l14 & 1;
if ($t430) { break 1; }
$l55 = __fdiv((100000.0), ((float)$l13));
$l7 = 0;
$t431 = F270::run(256, 1, 1473619567);
$l33 = $t431;
$l2 = ($l33 & 0xFFFFFFFF);
$l6 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t432 = ($l7 === 256);
if ($t432) { break 2; }
do {
do {
$t433 = F1209::run(__fdiv((__u64tof($l7)), (255.0)), $l55);
$l56 = $t433;
$t434 = (((int)(($l56 <= (0.0031308)))) === 0);
if ($t434) { break 1; }
$l56 = $l56 * (12.92);
break 2;
} while (false);
$t435 = F1209::run($l56, 0.4166666666666667);
$l56 = ($t435 * (1.055)) + (-0.055);
} while (false);
$t436 = F375::run($l56, 0.0, 1.0);
$t437 = F1210::run($t436 * (255.0));
$l35 = __sat_s32($t437);
__storeI328($l6, ((__s32($l35) < __s32(0))) ? 0 : ((($l35 < 255)) ? $l35 : 255));
$l7 = __add64($l7, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = $l3;
$l6 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t438 = ($l7 !== 0);
if ($t438) { break 1; }
F85::run($l33 & 4294967295);
break 3;
} while (false);
$t439 = __loadI328U($l6);
$t440 = __loadI328U((($l2 + $t439) & 0xFFFFFFFF));
__storeI328($l6, $t440);
$l7 = __add64($l7, -1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t441 = (($l45 & ((int)(($l32 !== 0)))) !== 1);
if ($t441) { break 1; }
$l8 = __mul32($l18, 3);
$l48 = __mul64($l36, 3);
$l57 = __add64($l36, -1);
$l43 = __add64($l39, -1);
$l14 = 0;
$l40 = $l32;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t442 = ($l7 === $l39);
if ($t442) { break 2; }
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
$l37 = __mul64($l7, $l36);
$l6 = (int)(($l7 === 0));
$l33 = ($l6) ? 0 : (__sub64($l37, $l36));
$t443 = !__ltu64($l33, $l32);
if ($t443) { break 1; }
$t444 = !__ltu64($l37, $l32);
if ($t444) { break 2; }
$l53 = __add64($l7, 1);
$l35 = (int)(__ltu64($l53, $l39));
$l22 = __add64((($l35) ? $l36 : 0), $l37);
$t445 = !__ltu64($l22, $l32);
if ($t445) { break 3; }
$l24 = ($l6) ? $l7 : 1;
$l23 = __sub64($l7, $l24);
$l54 = __mul64($l36, $l23);
$l10 = __add64((__mul64($l48, $l23)), 2);
$l6 = ($l14 - (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l34 = ($l26 + (__mul32($l18, $l6))) & 0xFFFFFFFF;
$l11 = ($l28 + (__mul32($l8, $l6))) & 0xFFFFFFFF;
$t446 = __loadI328U((($l26 + (($l37 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t447 = __loadI328U((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t448 = __loadI328U((($l26 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l21 = ($t446 | $t447) | $t448;
$l47 = ($l35) ? $l53 : $l43;
$l50 = __add64($l22, 1);
$l44 = __add64($l37, 1);
$l52 = __add64($l33, 1);
$l19 = 0;
$l38 = __sub64($l7, (((int)(($l7 !== 0)))));
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = $l25;
$l25 = $l21;
$l7 = $l19;
$t449 = ($l7 === $l36);
if ($t449) { break 23; }
$l21 = 0;
do {
$l19 = __add64($l7, 1);
$t450 = !__ltu64($l19, $l36);
if ($t450) { break 1; }
$l33 = __add64($l52, $l7);
$t451 = !__ltu64($l33, $l32);
if ($t451) { break 6; }
$l22 = __add64($l44, $l7);
$t452 = !__ltu64($l22, $l32);
if ($t452) { break 7; }
$l24 = __add64($l50, $l7);
$t453 = !__ltu64($l24, $l32);
if ($t453) { break 8; }
$t454 = __loadI328U((($l26 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t455 = __loadI328U((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t456 = __loadI328U((($l26 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l21 = ($t454 | $t455) | $t456;
} while (false);
$t457 = ($l7 === $l40);
if ($t457) { break 8; }
do {
$l33 = __add64($l7, $l37);
$t458 = __loadI328U((($l26 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t459 = $t458;
if ($t459) { break 1; }
$t460 = (((($l6 | $l25) | $l21) & 255) === 0);
if ($t460) { break 1; }
$l33 = __mul64($l33, 3);
$t461 = !__ltu64($l33, $l3);
if ($t461) { break 10; }
$l16 = ($l28 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t462 = __loadI328U($l16);
$t463 = $t462;
if ($t463) { break 1; }
$l22 = __add64($l33, 1);
$t464 = !__ltu64($l22, $l3);
if ($t464) { break 11; }
$t465 = __loadI328U((($l28 + (($l22 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t466 = $t465;
if ($t466) { break 1; }
$l33 = __add64($l33, 2);
$t467 = !__ltu64($l33, $l3);
if ($t467) { break 12; }
$t468 = __loadI328U((($l28 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t469 = $t468;
if ($t469) { break 1; }
$l33 = (($l7 === 0)) ? $l7 : 1;
$l20 = __mul64($l33, -3);
$l6 = ($l33 & 0xFFFFFFFF);
$l12 = ($l34 - $l6) & 0xFFFFFFFF;
$l13 = ($l11 + (__mul32($l6, 4294967293))) & 0xFFFFFFFF;
$l23 = (__ltu64($l19, $l36)) ? $l19 : $l57;
$l49 = __sub64($l7, (((int)(($l7 !== 0)))));
$l30 = 0;
$l24 = $l54;
$l51 = $l10;
$l41 = $l38;
$l31 = 0;
$l4 = 0;
$l2 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t470 = __ltu64($l47, $l41);
if ($t470) { break 2; }
$l35 = $l12;
$l6 = $l13;
$l33 = $l51;
$l7 = $l49;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t471 = __ltu64($l23, $l7);
if ($t471) { break 2; }
$t472 = !__ltu64((__add64($l24, $l7)), $l32);
if ($t472) { break 17; }
do {
$t473 = __loadI328U($l35);
$t474 = ($t473 === 0);
if ($t474) { break 1; }
$l22 = __add64($l20, $l33);
$t475 = !__ltu64((__add64($l22, -2)), $l3);
if ($t475) { break 19; }
$t476 = __loadI328U($l6);
$l29 = ($l2 + $t476) & 0xFFFFFFFF;
$t477 = ($l29 < $l2);
if ($t477) { break 20; }
$t478 = !__ltu64((__add64($l22, -1)), $l3);
if ($t478) { break 21; }
$t479 = __loadI328U((($l6 + 1) & 0xFFFFFFFF));
$l2 = ($l4 + $t479) & 0xFFFFFFFF;
$t480 = ($l2 < $l4);
if ($t480) { break 22; }
$t481 = !__ltu64($l22, $l3);
if ($t481) { break 23; }
$t482 = __loadI328U((($l6 + 2) & 0xFFFFFFFF));
$l4 = ($l30 + $t482) & 0xFFFFFFFF;
$t483 = ($l4 < $l30);
if ($t483) { break 24; }
$l31 = ($l31 + 1) & 0xFFFFFFFF;
$t484 = ($l31 === 0);
if ($t484) { break 25; }
$l30 = $l4;
$l4 = $l2;
$l2 = $l29;
} while (false);
$l35 = ($l35 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 3) & 0xFFFFFFFF;
$l33 = __add64($l33, 3);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$l12 = ($l12 + $l18) & 0xFFFFFFFF;
$l13 = ($l13 + $l8) & 0xFFFFFFFF;
$l24 = __add64($l24, $l36);
$l51 = __add64($l51, $l48);
$l41 = __add64($l41, 1);
continue 1;
}
} while (false);
$t485 = ($l31 === 0);
if ($t485) { break 1; }
$l6 = $l31 >> (1 & 31);
$l35 = ($l2 + $l6) & 0xFFFFFFFF;
$t486 = ($l35 < $l2);
if ($t486) { break 21; }
__storeI328($l16, __divu($l35, $l31));
$l35 = ($l4 + $l6) & 0xFFFFFFFF;
$t487 = ($l35 < $l4);
if ($t487) { break 22; }
__storeI328((($l16 + 1) & 0xFFFFFFFF), __divu($l35, $l31));
$l6 = ($l30 + $l6) & 0xFFFFFFFF;
$t488 = ($l6 < $l30);
if ($t488) { break 23; }
__storeI328((($l16 + 2) & 0xFFFFFFFF), __divu($l6, $l31));
} while (false);
$l34 = ($l34 + 1) & 0xFFFFFFFF;
$l11 = ($l11 + 3) & 0xFFFFFFFF;
$l10 = __add64($l10, 3);
continue 1;
}
} while (false);
F48::run(449386554, 707);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 710);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 713);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 743);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 750);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 766);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 788);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 793);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 885);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 899);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 896);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 907);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 904);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(449386554, 917);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 914);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 955);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 969);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(449386554, 983);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$l40 = __sub64($l40, $l36);
$l7 = $l53;
continue 1;
}
} while (false);
$l6 = ($l0 + 56) & 0xFFFFFFFF;
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
__storeI328($l0 + 96, 1);
__storeI32($l0 + 80, $l1);
__storeI64($l0 + 24, $l3);
__storeI64($l0 + 16, $l3);
$l6 = 0;
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l28);
__storeI32($l0 + 88, $l9);
__storeI32($l0 + 84, $l18);
__storeI3216($l0 + 102, 0);
__storeI32($l0 + 98, 134217728);
__storeI64($l0 + 48, $l32);
__storeI64($l0 + 40, $l32);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l26);
__storeI328($l0 + 97, (int)(($l27 !== 0)));
} while (false);
__storeI32($l0 + 92, $l6);
} while (false);
__storeI328($l0, $l6);
break 6;
} while (false);
do {
$t489 = __loadI64($l5 + 160);
$t490 = ($t489 === 0);
if ($t490) { break 1; }
$t491 = __loadI6432U($l5 + 144);
F85::run($t491);
} while (false);
do {
$t492 = __loadI64($l5 + 216);
$t493 = ($t492 === 0);
if ($t493) { break 1; }
$t494 = __loadI6432U($l5 + 200);
F85::run($t494);
} while (false);
do {
$t495 = __loadI64($l5 + 184);
$t496 = ($t495 === 0);
if ($t496) { break 1; }
$t497 = __loadI6432U($l5 + 168);
F85::run($t497);
} while (false);
$l6 = 1056155;
$l7 = 29;
$t498 = __loadI64($l5 + 240);
$t499 = ($t498 === 0);
if ($t499) { break 4; }
} while (false);
$t500 = __loadI6432U($l5 + 224);
F85::run($t500);
break 3;
} while (false);
$l7 = $l24;
continue 1;
}
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, $l7);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l6);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 288) & 0xFFFFFFFF;
}
}
