<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2709 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
if (((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B10; }
if (((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B10; }
$l4 = ($l2 & 0xFFFFFFFF);
$l5 = ($l0 + $l4) & 0xFFFFFFFF;
$l1 = 0;
$l6 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
if (((($l6 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN)))) { goto B9; }
$l1 = $l6 & 4294967040;
$l7 = (\is_int($v64 = $l6 + -256) ? $v64 : namespace\__add64($l6, -256));
$l8 = 0;
$l9 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B28; }
$t4 = namespace\__loadI328U((($l9 + 48) & 0xFFFFFFFF));
$t5 = namespace\__loadI328U($l9 + 16);
$t6 = namespace\__loadI328U((($l9 + 80) & 0xFFFFFFFF));
$t7 = namespace\__loadI328U((($l9 + 112) & 0xFFFFFFFF));
$t8 = namespace\__loadI328U((($l9 + 144) & 0xFFFFFFFF));
$t9 = namespace\__loadI328U((($l9 + 176) & 0xFFFFFFFF));
$t10 = namespace\__loadI328U((($l9 + 208) & 0xFFFFFFFF));
$t11 = namespace\__loadI328U((($l9 + 240) & 0xFFFFFFFF));
$t12 = namespace\__loadI328U((($l9 + 32) & 0xFFFFFFFF));
$t13 = namespace\__loadI328U($l9);
$t14 = namespace\__loadI328U((($l9 + 64) & 0xFFFFFFFF));
$t15 = namespace\__loadI328U((($l9 + 96) & 0xFFFFFFFF));
$t16 = namespace\__loadI328U((($l9 + 128) & 0xFFFFFFFF));
$t17 = namespace\__loadI328U((($l9 + 160) & 0xFFFFFFFF));
$t18 = namespace\__loadI328U((($l9 + 192) & 0xFFFFFFFF));
$t19 = namespace\__loadI328U((($l9 + 224) & 0xFFFFFFFF));
$t20 = namespace\__loadI328U((($l9 + 49) & 0xFFFFFFFF));
$t21 = namespace\__loadI328U($l9 + 17);
$t22 = namespace\__loadI328U((($l9 + 81) & 0xFFFFFFFF));
$t23 = namespace\__loadI328U((($l9 + 113) & 0xFFFFFFFF));
$t24 = namespace\__loadI328U((($l9 + 145) & 0xFFFFFFFF));
$t25 = namespace\__loadI328U((($l9 + 177) & 0xFFFFFFFF));
$t26 = namespace\__loadI328U((($l9 + 209) & 0xFFFFFFFF));
$t27 = namespace\__loadI328U((($l9 + 241) & 0xFFFFFFFF));
$t28 = namespace\__loadI328U((($l9 + 33) & 0xFFFFFFFF));
$t29 = namespace\__loadI328U($l9 + 1);
$t30 = namespace\__loadI328U((($l9 + 65) & 0xFFFFFFFF));
$t31 = namespace\__loadI328U((($l9 + 97) & 0xFFFFFFFF));
$t32 = namespace\__loadI328U((($l9 + 129) & 0xFFFFFFFF));
$t33 = namespace\__loadI328U((($l9 + 161) & 0xFFFFFFFF));
$t34 = namespace\__loadI328U((($l9 + 193) & 0xFFFFFFFF));
$t35 = namespace\__loadI328U((($l9 + 225) & 0xFFFFFFFF));
$t36 = namespace\__loadI328U((($l9 + 50) & 0xFFFFFFFF));
$t37 = namespace\__loadI328U($l9 + 18);
$t38 = namespace\__loadI328U((($l9 + 82) & 0xFFFFFFFF));
$t39 = namespace\__loadI328U((($l9 + 114) & 0xFFFFFFFF));
$t40 = namespace\__loadI328U((($l9 + 146) & 0xFFFFFFFF));
$t41 = namespace\__loadI328U((($l9 + 178) & 0xFFFFFFFF));
$t42 = namespace\__loadI328U((($l9 + 210) & 0xFFFFFFFF));
$t43 = namespace\__loadI328U((($l9 + 242) & 0xFFFFFFFF));
$t44 = namespace\__loadI328U((($l9 + 34) & 0xFFFFFFFF));
$t45 = namespace\__loadI328U($l9 + 2);
$t46 = namespace\__loadI328U((($l9 + 66) & 0xFFFFFFFF));
$t47 = namespace\__loadI328U((($l9 + 98) & 0xFFFFFFFF));
$t48 = namespace\__loadI328U((($l9 + 130) & 0xFFFFFFFF));
$t49 = namespace\__loadI328U((($l9 + 162) & 0xFFFFFFFF));
$t50 = namespace\__loadI328U((($l9 + 194) & 0xFFFFFFFF));
$t51 = namespace\__loadI328U((($l9 + 226) & 0xFFFFFFFF));
$t52 = namespace\__loadI328U((($l9 + 51) & 0xFFFFFFFF));
$t53 = namespace\__loadI328U($l9 + 19);
$t54 = namespace\__loadI328U((($l9 + 83) & 0xFFFFFFFF));
$t55 = namespace\__loadI328U((($l9 + 115) & 0xFFFFFFFF));
$t56 = namespace\__loadI328U((($l9 + 147) & 0xFFFFFFFF));
$t57 = namespace\__loadI328U((($l9 + 179) & 0xFFFFFFFF));
$t58 = namespace\__loadI328U((($l9 + 211) & 0xFFFFFFFF));
$t59 = namespace\__loadI328U((($l9 + 243) & 0xFFFFFFFF));
$t60 = namespace\__loadI328U((($l9 + 35) & 0xFFFFFFFF));
$t61 = namespace\__loadI328U($l9 + 3);
$t62 = namespace\__loadI328U((($l9 + 67) & 0xFFFFFFFF));
$t63 = namespace\__loadI328U((($l9 + 99) & 0xFFFFFFFF));
$t64 = namespace\__loadI328U((($l9 + 131) & 0xFFFFFFFF));
$t65 = namespace\__loadI328U((($l9 + 163) & 0xFFFFFFFF));
$t66 = namespace\__loadI328U((($l9 + 195) & 0xFFFFFFFF));
$t67 = namespace\__loadI328U((($l9 + 227) & 0xFFFFFFFF));
$t68 = namespace\__loadI328U((($l9 + 54) & 0xFFFFFFFF));
$t69 = namespace\__loadI328U($l9 + 22);
$t70 = namespace\__loadI328U((($l9 + 86) & 0xFFFFFFFF));
$t71 = namespace\__loadI328U((($l9 + 118) & 0xFFFFFFFF));
$t72 = namespace\__loadI328U((($l9 + 150) & 0xFFFFFFFF));
$t73 = namespace\__loadI328U((($l9 + 182) & 0xFFFFFFFF));
$t74 = namespace\__loadI328U((($l9 + 214) & 0xFFFFFFFF));
$t75 = namespace\__loadI328U((($l9 + 246) & 0xFFFFFFFF));
$t76 = namespace\__loadI328U((($l9 + 38) & 0xFFFFFFFF));
$t77 = namespace\__loadI328U($l9 + 6);
$t78 = namespace\__loadI328U((($l9 + 70) & 0xFFFFFFFF));
$t79 = namespace\__loadI328U((($l9 + 102) & 0xFFFFFFFF));
$t80 = namespace\__loadI328U((($l9 + 134) & 0xFFFFFFFF));
$t81 = namespace\__loadI328U((($l9 + 166) & 0xFFFFFFFF));
$t82 = namespace\__loadI328U((($l9 + 198) & 0xFFFFFFFF));
$t83 = namespace\__loadI328U((($l9 + 230) & 0xFFFFFFFF));
$t84 = namespace\__loadI328U((($l9 + 55) & 0xFFFFFFFF));
$t85 = namespace\__loadI328U($l9 + 23);
$t86 = namespace\__loadI328U((($l9 + 87) & 0xFFFFFFFF));
$t87 = namespace\__loadI328U((($l9 + 119) & 0xFFFFFFFF));
$t88 = namespace\__loadI328U((($l9 + 151) & 0xFFFFFFFF));
$t89 = namespace\__loadI328U((($l9 + 183) & 0xFFFFFFFF));
$t90 = namespace\__loadI328U((($l9 + 215) & 0xFFFFFFFF));
$t91 = namespace\__loadI328U((($l9 + 247) & 0xFFFFFFFF));
$t92 = namespace\__loadI328U((($l9 + 39) & 0xFFFFFFFF));
$t93 = namespace\__loadI328U($l9 + 7);
$t94 = namespace\__loadI328U((($l9 + 71) & 0xFFFFFFFF));
$t95 = namespace\__loadI328U((($l9 + 103) & 0xFFFFFFFF));
$t96 = namespace\__loadI328U((($l9 + 135) & 0xFFFFFFFF));
$t97 = namespace\__loadI328U((($l9 + 167) & 0xFFFFFFFF));
$t98 = namespace\__loadI328U((($l9 + 199) & 0xFFFFFFFF));
$t99 = namespace\__loadI328U((($l9 + 231) & 0xFFFFFFFF));
$t100 = namespace\__loadI328U((($l9 + 52) & 0xFFFFFFFF));
$t101 = namespace\__loadI328U($l9 + 20);
$t102 = namespace\__loadI328U((($l9 + 84) & 0xFFFFFFFF));
$t103 = namespace\__loadI328U((($l9 + 116) & 0xFFFFFFFF));
$t104 = namespace\__loadI328U((($l9 + 148) & 0xFFFFFFFF));
$t105 = namespace\__loadI328U((($l9 + 180) & 0xFFFFFFFF));
$t106 = namespace\__loadI328U((($l9 + 212) & 0xFFFFFFFF));
$t107 = namespace\__loadI328U((($l9 + 244) & 0xFFFFFFFF));
$t108 = namespace\__loadI328U((($l9 + 36) & 0xFFFFFFFF));
$t109 = namespace\__loadI328U($l9 + 4);
$t110 = namespace\__loadI328U((($l9 + 68) & 0xFFFFFFFF));
$t111 = namespace\__loadI328U((($l9 + 100) & 0xFFFFFFFF));
$t112 = namespace\__loadI328U((($l9 + 132) & 0xFFFFFFFF));
$t113 = namespace\__loadI328U((($l9 + 164) & 0xFFFFFFFF));
$t114 = namespace\__loadI328U((($l9 + 196) & 0xFFFFFFFF));
$t115 = namespace\__loadI328U((($l9 + 228) & 0xFFFFFFFF));
$t116 = namespace\__loadI328U((($l9 + 53) & 0xFFFFFFFF));
$t117 = namespace\__loadI328U($l9 + 21);
$t118 = namespace\__loadI328U((($l9 + 85) & 0xFFFFFFFF));
$t119 = namespace\__loadI328U((($l9 + 117) & 0xFFFFFFFF));
$t120 = namespace\__loadI328U((($l9 + 149) & 0xFFFFFFFF));
$t121 = namespace\__loadI328U((($l9 + 181) & 0xFFFFFFFF));
$t122 = namespace\__loadI328U((($l9 + 213) & 0xFFFFFFFF));
$t123 = namespace\__loadI328U((($l9 + 245) & 0xFFFFFFFF));
$t124 = namespace\__loadI328U((($l9 + 37) & 0xFFFFFFFF));
$t125 = namespace\__loadI328U($l9 + 5);
$t126 = namespace\__loadI328U((($l9 + 69) & 0xFFFFFFFF));
$t127 = namespace\__loadI328U((($l9 + 101) & 0xFFFFFFFF));
$t128 = namespace\__loadI328U((($l9 + 133) & 0xFFFFFFFF));
$t129 = namespace\__loadI328U((($l9 + 165) & 0xFFFFFFFF));
$t130 = namespace\__loadI328U((($l9 + 197) & 0xFFFFFFFF));
$t131 = namespace\__loadI328U((($l9 + 229) & 0xFFFFFFFF));
$t132 = namespace\__loadI328U((($l9 + 56) & 0xFFFFFFFF));
$t133 = namespace\__loadI328U($l9 + 24);
$t134 = namespace\__loadI328U((($l9 + 88) & 0xFFFFFFFF));
$t135 = namespace\__loadI328U((($l9 + 120) & 0xFFFFFFFF));
$t136 = namespace\__loadI328U((($l9 + 152) & 0xFFFFFFFF));
$t137 = namespace\__loadI328U((($l9 + 184) & 0xFFFFFFFF));
$t138 = namespace\__loadI328U((($l9 + 216) & 0xFFFFFFFF));
$t139 = namespace\__loadI328U((($l9 + 248) & 0xFFFFFFFF));
$t140 = namespace\__loadI328U((($l9 + 40) & 0xFFFFFFFF));
$t141 = namespace\__loadI328U($l9 + 8);
$t142 = namespace\__loadI328U((($l9 + 72) & 0xFFFFFFFF));
$t143 = namespace\__loadI328U((($l9 + 104) & 0xFFFFFFFF));
$t144 = namespace\__loadI328U((($l9 + 136) & 0xFFFFFFFF));
$t145 = namespace\__loadI328U((($l9 + 168) & 0xFFFFFFFF));
$t146 = namespace\__loadI328U((($l9 + 200) & 0xFFFFFFFF));
$t147 = namespace\__loadI328U((($l9 + 232) & 0xFFFFFFFF));
$t148 = namespace\__loadI328U((($l9 + 57) & 0xFFFFFFFF));
$t149 = namespace\__loadI328U($l9 + 25);
$t150 = namespace\__loadI328U((($l9 + 89) & 0xFFFFFFFF));
$t151 = namespace\__loadI328U((($l9 + 121) & 0xFFFFFFFF));
$t152 = namespace\__loadI328U((($l9 + 153) & 0xFFFFFFFF));
$t153 = namespace\__loadI328U((($l9 + 185) & 0xFFFFFFFF));
$t154 = namespace\__loadI328U((($l9 + 217) & 0xFFFFFFFF));
$t155 = namespace\__loadI328U((($l9 + 249) & 0xFFFFFFFF));
$t156 = namespace\__loadI328U((($l9 + 41) & 0xFFFFFFFF));
$t157 = namespace\__loadI328U($l9 + 9);
$t158 = namespace\__loadI328U((($l9 + 73) & 0xFFFFFFFF));
$t159 = namespace\__loadI328U((($l9 + 105) & 0xFFFFFFFF));
$t160 = namespace\__loadI328U((($l9 + 137) & 0xFFFFFFFF));
$t161 = namespace\__loadI328U((($l9 + 169) & 0xFFFFFFFF));
$t162 = namespace\__loadI328U((($l9 + 201) & 0xFFFFFFFF));
$t163 = namespace\__loadI328U((($l9 + 233) & 0xFFFFFFFF));
$t164 = namespace\__loadI328U((($l9 + 58) & 0xFFFFFFFF));
$t165 = namespace\__loadI328U($l9 + 26);
$t166 = namespace\__loadI328U((($l9 + 90) & 0xFFFFFFFF));
$t167 = namespace\__loadI328U((($l9 + 122) & 0xFFFFFFFF));
$t168 = namespace\__loadI328U((($l9 + 154) & 0xFFFFFFFF));
$t169 = namespace\__loadI328U((($l9 + 186) & 0xFFFFFFFF));
$t170 = namespace\__loadI328U((($l9 + 218) & 0xFFFFFFFF));
$t171 = namespace\__loadI328U((($l9 + 250) & 0xFFFFFFFF));
$t172 = namespace\__loadI328U((($l9 + 42) & 0xFFFFFFFF));
$t173 = namespace\__loadI328U($l9 + 10);
$t174 = namespace\__loadI328U((($l9 + 74) & 0xFFFFFFFF));
$t175 = namespace\__loadI328U((($l9 + 106) & 0xFFFFFFFF));
$t176 = namespace\__loadI328U((($l9 + 138) & 0xFFFFFFFF));
$t177 = namespace\__loadI328U((($l9 + 170) & 0xFFFFFFFF));
$t178 = namespace\__loadI328U((($l9 + 202) & 0xFFFFFFFF));
$t179 = namespace\__loadI328U((($l9 + 234) & 0xFFFFFFFF));
$t180 = namespace\__loadI328U((($l9 + 59) & 0xFFFFFFFF));
$t181 = namespace\__loadI328U($l9 + 27);
$t182 = namespace\__loadI328U((($l9 + 91) & 0xFFFFFFFF));
$t183 = namespace\__loadI328U((($l9 + 123) & 0xFFFFFFFF));
$t184 = namespace\__loadI328U((($l9 + 155) & 0xFFFFFFFF));
$t185 = namespace\__loadI328U((($l9 + 187) & 0xFFFFFFFF));
$t186 = namespace\__loadI328U((($l9 + 219) & 0xFFFFFFFF));
$t187 = namespace\__loadI328U((($l9 + 251) & 0xFFFFFFFF));
$t188 = namespace\__loadI328U((($l9 + 43) & 0xFFFFFFFF));
$t189 = namespace\__loadI328U($l9 + 11);
$t190 = namespace\__loadI328U((($l9 + 75) & 0xFFFFFFFF));
$t191 = namespace\__loadI328U((($l9 + 107) & 0xFFFFFFFF));
$t192 = namespace\__loadI328U((($l9 + 139) & 0xFFFFFFFF));
$t193 = namespace\__loadI328U((($l9 + 171) & 0xFFFFFFFF));
$t194 = namespace\__loadI328U((($l9 + 203) & 0xFFFFFFFF));
$t195 = namespace\__loadI328U((($l9 + 235) & 0xFFFFFFFF));
$t196 = namespace\__loadI328U((($l9 + 62) & 0xFFFFFFFF));
$t197 = namespace\__loadI328U($l9 + 30);
$t198 = namespace\__loadI328U((($l9 + 94) & 0xFFFFFFFF));
$t199 = namespace\__loadI328U((($l9 + 126) & 0xFFFFFFFF));
$t200 = namespace\__loadI328U((($l9 + 158) & 0xFFFFFFFF));
$t201 = namespace\__loadI328U((($l9 + 190) & 0xFFFFFFFF));
$t202 = namespace\__loadI328U((($l9 + 222) & 0xFFFFFFFF));
$t203 = namespace\__loadI328U((($l9 + 254) & 0xFFFFFFFF));
$t204 = namespace\__loadI328U((($l9 + 46) & 0xFFFFFFFF));
$t205 = namespace\__loadI328U($l9 + 14);
$t206 = namespace\__loadI328U((($l9 + 78) & 0xFFFFFFFF));
$t207 = namespace\__loadI328U((($l9 + 110) & 0xFFFFFFFF));
$t208 = namespace\__loadI328U((($l9 + 142) & 0xFFFFFFFF));
$t209 = namespace\__loadI328U((($l9 + 174) & 0xFFFFFFFF));
$t210 = namespace\__loadI328U((($l9 + 206) & 0xFFFFFFFF));
$t211 = namespace\__loadI328U((($l9 + 238) & 0xFFFFFFFF));
$t212 = namespace\__loadI328U((($l9 + 63) & 0xFFFFFFFF));
$t213 = namespace\__loadI328U($l9 + 31);
$t214 = namespace\__loadI328U((($l9 + 95) & 0xFFFFFFFF));
$t215 = namespace\__loadI328U((($l9 + 127) & 0xFFFFFFFF));
$t216 = namespace\__loadI328U((($l9 + 159) & 0xFFFFFFFF));
$t217 = namespace\__loadI328U((($l9 + 191) & 0xFFFFFFFF));
$t218 = namespace\__loadI328U((($l9 + 223) & 0xFFFFFFFF));
$t219 = namespace\__loadI328U((($l9 + 255) & 0xFFFFFFFF));
$t220 = namespace\__loadI328U((($l9 + 47) & 0xFFFFFFFF));
$t221 = namespace\__loadI328U($l9 + 15);
$t222 = namespace\__loadI328U((($l9 + 79) & 0xFFFFFFFF));
$t223 = namespace\__loadI328U((($l9 + 111) & 0xFFFFFFFF));
$t224 = namespace\__loadI328U((($l9 + 143) & 0xFFFFFFFF));
$t225 = namespace\__loadI328U((($l9 + 175) & 0xFFFFFFFF));
$t226 = namespace\__loadI328U((($l9 + 207) & 0xFFFFFFFF));
$t227 = namespace\__loadI328U((($l9 + 239) & 0xFFFFFFFF));
$t228 = namespace\__loadI328U((($l9 + 60) & 0xFFFFFFFF));
$t229 = namespace\__loadI328U($l9 + 28);
$t230 = namespace\__loadI328U((($l9 + 92) & 0xFFFFFFFF));
$t231 = namespace\__loadI328U((($l9 + 124) & 0xFFFFFFFF));
$t232 = namespace\__loadI328U((($l9 + 156) & 0xFFFFFFFF));
$t233 = namespace\__loadI328U((($l9 + 188) & 0xFFFFFFFF));
$t234 = namespace\__loadI328U((($l9 + 220) & 0xFFFFFFFF));
$t235 = namespace\__loadI328U((($l9 + 252) & 0xFFFFFFFF));
$t236 = namespace\__loadI328U((($l9 + 44) & 0xFFFFFFFF));
$t237 = namespace\__loadI328U($l9 + 12);
$t238 = namespace\__loadI328U((($l9 + 76) & 0xFFFFFFFF));
$t239 = namespace\__loadI328U((($l9 + 108) & 0xFFFFFFFF));
$t240 = namespace\__loadI328U((($l9 + 140) & 0xFFFFFFFF));
$t241 = namespace\__loadI328U((($l9 + 172) & 0xFFFFFFFF));
$t242 = namespace\__loadI328U((($l9 + 204) & 0xFFFFFFFF));
$t243 = namespace\__loadI328U((($l9 + 236) & 0xFFFFFFFF));
$t244 = namespace\__loadI328U((($l9 + 61) & 0xFFFFFFFF));
$t245 = namespace\__loadI328U($l9 + 29);
$t246 = namespace\__loadI328U((($l9 + 93) & 0xFFFFFFFF));
$t247 = namespace\__loadI328U((($l9 + 125) & 0xFFFFFFFF));
$t248 = namespace\__loadI328U((($l9 + 157) & 0xFFFFFFFF));
$t249 = namespace\__loadI328U((($l9 + 189) & 0xFFFFFFFF));
$t250 = namespace\__loadI328U((($l9 + 221) & 0xFFFFFFFF));
$t251 = namespace\__loadI328U((($l9 + 253) & 0xFFFFFFFF));
$t252 = namespace\__loadI328U((($l9 + 45) & 0xFFFFFFFF));
$t253 = namespace\__loadI328U($l9 + 13);
$t254 = namespace\__loadI328U((($l9 + 77) & 0xFFFFFFFF));
$t255 = namespace\__loadI328U((($l9 + 109) & 0xFFFFFFFF));
$t256 = namespace\__loadI328U((($l9 + 141) & 0xFFFFFFFF));
$t257 = namespace\__loadI328U((($l9 + 173) & 0xFFFFFFFF));
$t258 = namespace\__loadI328U((($l9 + 205) & 0xFFFFFFFF));
$t259 = namespace\__loadI328U((($l9 + 237) & 0xFFFFFFFF));
if (((((((((((((((((($t4 | $t5) | $t6) | $t7) | $t8) | $t9) | $t10) | $t11) | ((((((($t12 | $t13) | $t14) | $t15) | $t16) | $t17) | $t18) | $t19)) & 128) >> (7 & 31)) | (((((((((($t20 | $t21) | $t22) | $t23) | $t24) | $t25) | $t26) | $t27) | ((((((($t28 | $t29) | $t30) | $t31) | $t32) | $t33) | $t34) | $t35)) & 128) >> (6 & 31))) | ((((((((((((($t36 | $t37) | $t38) | $t39) | $t40) | $t41) | $t42) | $t43) | ((((((($t44 | $t45) | $t46) | $t47) | $t48) | $t49) | $t50) | $t51)) & 128) >> (7 & 31)) | (((((((((($t52 | $t53) | $t54) | $t55) | $t56) | $t57) | $t58) | $t59) | ((((((($t60 | $t61) | $t62) | $t63) | $t64) | $t65) | $t66) | $t67)) & 128) >> (6 & 31))) << (2 & 31)) & 0xFFFFFFFF)) | (((((((((((((($t68 | $t69) | $t70) | $t71) | $t72) | $t73) | $t74) | $t75) | ((((((($t76 | $t77) | $t78) | $t79) | $t80) | $t81) | $t82) | $t83)) & 128) >> (7 & 31)) | (((((((((($t84 | $t85) | $t86) | $t87) | $t88) | $t89) | $t90) | $t91) | ((((((($t92 | $t93) | $t94) | $t95) | $t96) | $t97) | $t98) | $t99)) & 128) >> (6 & 31))) << (6 & 31)) & 0xFFFFFFFF) | ((((((((((((($t100 | $t101) | $t102) | $t103) | $t104) | $t105) | $t106) | $t107) | ((((((($t108 | $t109) | $t110) | $t111) | $t112) | $t113) | $t114) | $t115)) & 128) >> (7 & 31)) | (((((((((($t116 | $t117) | $t118) | $t119) | $t120) | $t121) | $t122) | $t123) | ((((((($t124 | $t125) | $t126) | $t127) | $t128) | $t129) | $t130) | $t131)) & 128) >> (6 & 31))) << (4 & 31)) & 0xFFFFFFFF))) | ((((((((((((((($t132 | $t133) | $t134) | $t135) | $t136) | $t137) | $t138) | $t139) | ((((((($t140 | $t141) | $t142) | $t143) | $t144) | $t145) | $t146) | $t147)) & 128) >> (7 & 31)) | (((((((((($t148 | $t149) | $t150) | $t151) | $t152) | $t153) | $t154) | $t155) | ((((((($t156 | $t157) | $t158) | $t159) | $t160) | $t161) | $t162) | $t163)) & 128) >> (6 & 31))) | ((((((((((((($t164 | $t165) | $t166) | $t167) | $t168) | $t169) | $t170) | $t171) | ((((((($t172 | $t173) | $t174) | $t175) | $t176) | $t177) | $t178) | $t179)) & 128) >> (7 & 31)) | (((((((((($t180 | $t181) | $t182) | $t183) | $t184) | $t185) | $t186) | $t187) | ((((((($t188 | $t189) | $t190) | $t191) | $t192) | $t193) | $t194) | $t195)) & 128) >> (6 & 31))) << (2 & 31)) & 0xFFFFFFFF)) | (((((((((((((($t196 | $t197) | $t198) | $t199) | $t200) | $t201) | $t202) | $t203) | ((((((($t204 | $t205) | $t206) | $t207) | $t208) | $t209) | $t210) | $t211)) & 128) >> (7 & 31)) | (((((((((($t212 | $t213) | $t214) | $t215) | $t216) | $t217) | $t218) | $t219) | ((((((($t220 | $t221) | $t222) | $t223) | $t224) | $t225) | $t226) | $t227)) & 128) >> (6 & 31))) << (6 & 31)) & 0xFFFFFFFF) | ((((((((((((($t228 | $t229) | $t230) | $t231) | $t232) | $t233) | $t234) | $t235) | ((((((($t236 | $t237) | $t238) | $t239) | $t240) | $t241) | $t242) | $t243)) & 128) >> (7 & 31)) | (((((((((($t244 | $t245) | $t246) | $t247) | $t248) | $t249) | $t250) | $t251) | ((((((($t252 | $t253) | $t254) | $t255) | $t256) | $t257) | $t258) | $t259)) & 128) >> (6 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535) === 0))) { goto B27; }
$l1 = $l8;
B28:
$l8 = $l3;
if ((($l1 !== $l6))) { goto B9; }
goto B8;
B27:
$l9 = ($l9 + 256) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 256) ? $v64 : namespace\__add64($l8, 256));
continue 1;
}
B10:
F49::run(1216340125);
namespace\__trap();
B9:
if (((($l6 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN)))) { goto B304; }
$l8 = (\is_int($v64 = $l6 + -64) ? $v64 : namespace\__add64($l6, -64));
$l9 = ($l0 + (((($l1 & 0xFFFFFFFF)) + $l4) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B309; }
$t264 = namespace\__loadI328U((($l9 + 48) & 0xFFFFFFFF));
$t265 = namespace\__loadI328U((($l9 + 49) & 0xFFFFFFFF));
$t266 = namespace\__loadI328U((($l9 + 50) & 0xFFFFFFFF));
$t267 = namespace\__loadI328U((($l9 + 51) & 0xFFFFFFFF));
$t268 = namespace\__loadI328U((($l9 + 54) & 0xFFFFFFFF));
$t269 = namespace\__loadI328U((($l9 + 55) & 0xFFFFFFFF));
$t270 = namespace\__loadI328U((($l9 + 52) & 0xFFFFFFFF));
$t271 = namespace\__loadI328U((($l9 + 53) & 0xFFFFFFFF));
$t272 = namespace\__loadI328U((($l9 + 56) & 0xFFFFFFFF));
$t273 = namespace\__loadI328U((($l9 + 57) & 0xFFFFFFFF));
$t274 = namespace\__loadI328U((($l9 + 58) & 0xFFFFFFFF));
$t275 = namespace\__loadI328U((($l9 + 59) & 0xFFFFFFFF));
$t276 = namespace\__loadI328U((($l9 + 62) & 0xFFFFFFFF));
$t277 = namespace\__loadI328U((($l9 + 63) & 0xFFFFFFFF));
$t278 = namespace\__loadI328U((($l9 + 60) & 0xFFFFFFFF));
$t279 = namespace\__loadI328U((($l9 + 61) & 0xFFFFFFFF));
$t280 = namespace\__loadI328U((($l9 + 32) & 0xFFFFFFFF));
$t281 = namespace\__loadI328U((($l9 + 33) & 0xFFFFFFFF));
$t282 = namespace\__loadI328U((($l9 + 34) & 0xFFFFFFFF));
$t283 = namespace\__loadI328U((($l9 + 35) & 0xFFFFFFFF));
$t284 = namespace\__loadI328U((($l9 + 38) & 0xFFFFFFFF));
$t285 = namespace\__loadI328U((($l9 + 39) & 0xFFFFFFFF));
$t286 = namespace\__loadI328U((($l9 + 36) & 0xFFFFFFFF));
$t287 = namespace\__loadI328U((($l9 + 37) & 0xFFFFFFFF));
$t288 = namespace\__loadI328U((($l9 + 40) & 0xFFFFFFFF));
$t289 = namespace\__loadI328U((($l9 + 41) & 0xFFFFFFFF));
$t290 = namespace\__loadI328U((($l9 + 42) & 0xFFFFFFFF));
$t291 = namespace\__loadI328U((($l9 + 43) & 0xFFFFFFFF));
$t292 = namespace\__loadI328U((($l9 + 46) & 0xFFFFFFFF));
$t293 = namespace\__loadI328U((($l9 + 47) & 0xFFFFFFFF));
$t294 = namespace\__loadI328U((($l9 + 44) & 0xFFFFFFFF));
$t295 = namespace\__loadI328U((($l9 + 45) & 0xFFFFFFFF));
$t296 = namespace\__loadI328U($l9 + 16);
$t297 = namespace\__loadI328U($l9 + 17);
$t298 = namespace\__loadI328U($l9 + 18);
$t299 = namespace\__loadI328U($l9 + 19);
$t300 = namespace\__loadI328U($l9 + 22);
$t301 = namespace\__loadI328U($l9 + 23);
$t302 = namespace\__loadI328U($l9 + 20);
$t303 = namespace\__loadI328U($l9 + 21);
$t304 = namespace\__loadI328U($l9 + 24);
$t305 = namespace\__loadI328U($l9 + 25);
$t306 = namespace\__loadI328U($l9 + 26);
$t307 = namespace\__loadI328U($l9 + 27);
$t308 = namespace\__loadI328U($l9 + 30);
$t309 = namespace\__loadI328U($l9 + 31);
$t310 = namespace\__loadI328U($l9 + 28);
$t311 = namespace\__loadI328U($l9 + 29);
$t312 = namespace\__loadI328U($l9);
$t313 = namespace\__loadI328U($l9 + 1);
$t314 = namespace\__loadI328U($l9 + 2);
$t315 = namespace\__loadI328U($l9 + 3);
$t316 = namespace\__loadI328U($l9 + 6);
$t317 = namespace\__loadI328U($l9 + 7);
$t318 = namespace\__loadI328U($l9 + 4);
$t319 = namespace\__loadI328U($l9 + 5);
$t320 = namespace\__loadI328U($l9 + 8);
$t321 = namespace\__loadI328U($l9 + 9);
$t322 = namespace\__loadI328U($l9 + 10);
$t323 = namespace\__loadI328U($l9 + 11);
$t324 = namespace\__loadI328U($l9 + 14);
$t325 = namespace\__loadI328U($l9 + 15);
$t326 = namespace\__loadI328U($l9 + 12);
$t327 = namespace\__loadI328U($l9 + 13);
$l7 = (((((((($t264 >> (7 & 31)) | (($t265 >> (6 & 31)) & 2)) | (((($t266 >> (7 & 31)) | (($t267 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t268 >> (7 & 31)) | (($t269 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t270 >> (7 & 31)) | (($t271 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) | (((((($t272 >> (7 & 31)) | (($t273 >> (6 & 31)) & 2)) | (((($t274 >> (7 & 31)) | (($t275 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t276 >> (7 & 31)) | (($t277 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t278 >> (7 & 31)) | (($t279 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) << (48 & 63)) | (((((((($t280 >> (7 & 31)) | (($t281 >> (6 & 31)) & 2)) | (((($t282 >> (7 & 31)) | (($t283 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t284 >> (7 & 31)) | (($t285 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t286 >> (7 & 31)) | (($t287 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) | (((((($t288 >> (7 & 31)) | (($t289 >> (6 & 31)) & 2)) | (((($t290 >> (7 & 31)) | (($t291 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t292 >> (7 & 31)) | (($t293 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t294 >> (7 & 31)) | (($t295 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) << (32 & 63))) | ((((((((($t296 >> (7 & 31)) | (($t297 >> (6 & 31)) & 2)) | (((($t298 >> (7 & 31)) | (($t299 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t300 >> (7 & 31)) | (($t301 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t302 >> (7 & 31)) | (($t303 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) | (((((($t304 >> (7 & 31)) | (($t305 >> (6 & 31)) & 2)) | (((($t306 >> (7 & 31)) | (($t307 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t308 >> (7 & 31)) | (($t309 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t310 >> (7 & 31)) | (($t311 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) << (16 & 63)) | ((((((($t312 >> (7 & 31)) | (($t313 >> (6 & 31)) & 2)) | (((($t314 >> (7 & 31)) | (($t315 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t316 >> (7 & 31)) | (($t317 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t318 >> (7 & 31)) | (($t319 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) | (((((($t320 >> (7 & 31)) | (($t321 >> (6 & 31)) & 2)) | (((($t322 >> (7 & 31)) | (($t323 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t324 >> (7 & 31)) | (($t325 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t326 >> (7 & 31)) | (($t327 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535));
if ((($l7 === 0))) { goto B314; }
$l8 = namespace\__add64(((\is_int($v64 = $l1 + $l2) ? $v64 : namespace\__add64($l1, $l2))), (namespace\__ctz64($l7)));
goto B8;
B314:
$l9 = ($l9 + 64) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 64) ? $v64 : namespace\__add64($l1, 64));
continue 1;
}
B309:
$l8 = $l3;
if ((($l1 === $l6))) { goto B8; }
B304:
if (((($l6 ^ \PHP_INT_MIN) < (32 ^ \PHP_INT_MIN)))) { goto B394; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 + -32) ? $v64 : namespace\__add64($l6, -32))), $l1))) { goto B394; }
$l9 = ($l5 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t332 = namespace\__loadI328U($l9 + 24);
$t333 = namespace\__loadI328U($l9 + 25);
$t334 = namespace\__loadI328U($l9 + 26);
$t335 = namespace\__loadI328U($l9 + 27);
$t336 = namespace\__loadI328U($l9 + 30);
$t337 = namespace\__loadI328U($l9 + 31);
$t338 = namespace\__loadI328U($l9 + 28);
$t339 = namespace\__loadI328U($l9 + 29);
$t340 = namespace\__loadI328U($l9 + 16);
$t341 = namespace\__loadI328U($l9 + 17);
$t342 = namespace\__loadI328U($l9 + 18);
$t343 = namespace\__loadI328U($l9 + 19);
$t344 = namespace\__loadI328U($l9 + 22);
$t345 = namespace\__loadI328U($l9 + 23);
$t346 = namespace\__loadI328U($l9 + 20);
$t347 = namespace\__loadI328U($l9 + 21);
$t348 = namespace\__loadI328U($l9);
$t349 = namespace\__loadI328U($l9 + 1);
$t350 = namespace\__loadI328U($l9 + 2);
$t351 = namespace\__loadI328U($l9 + 3);
$t352 = namespace\__loadI328U($l9 + 6);
$t353 = namespace\__loadI328U($l9 + 7);
$t354 = namespace\__loadI328U($l9 + 4);
$t355 = namespace\__loadI328U($l9 + 5);
$t356 = namespace\__loadI328U($l9 + 8);
$t357 = namespace\__loadI328U($l9 + 9);
$t358 = namespace\__loadI328U($l9 + 10);
$t359 = namespace\__loadI328U($l9 + 11);
$t360 = namespace\__loadI328U($l9 + 14);
$t361 = namespace\__loadI328U($l9 + 15);
$t362 = namespace\__loadI328U($l9 + 12);
$t363 = namespace\__loadI328U($l9 + 13);
$l9 = ((((((($t332 >> (7 & 31)) | (($t333 >> (6 & 31)) & 2)) | (((($t334 >> (7 & 31)) | (($t335 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t336 >> (7 & 31)) | (($t337 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t338 >> (7 & 31)) | (($t339 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) << (24 & 31)) & 0xFFFFFFFF) | (((((($t340 >> (7 & 31)) | (($t341 >> (6 & 31)) & 2)) | (((($t342 >> (7 & 31)) | (($t343 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t344 >> (7 & 31)) | (($t345 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t346 >> (7 & 31)) | (($t347 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) << (16 & 31)) & 0xFFFFFFFF)) | (((((($t348 >> (7 & 31)) | (($t349 >> (6 & 31)) & 2)) | (((($t350 >> (7 & 31)) | (($t351 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t352 >> (7 & 31)) | (($t353 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t354 >> (7 & 31)) | (($t355 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) | (((((($t356 >> (7 & 31)) | (($t357 >> (6 & 31)) & 2)) | (((($t358 >> (7 & 31)) | (($t359 >> (6 & 31)) & 2)) << (2 & 31)) & 0xFFFFFFFF)) | ((((($t360 >> (7 & 31)) | (($t361 >> (6 & 31)) & 2)) << (6 & 31)) & 0xFFFFFFFF) | (((($t362 >> (7 & 31)) | (($t363 >> (6 & 31)) & 2)) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535);
if ((($l9 === 0))) { goto B399; }
$l8 = namespace\__add64(((\is_int($v64 = $l1 + $l2) ? $v64 : namespace\__add64($l1, $l2))), ((namespace\__ctz32($l9))));
goto B8;
B399:
$l1 = (\is_int($v64 = $l1 + 32) ? $v64 : namespace\__add64($l1, 32));
B394:
if (((($l6 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B441; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 + -16) ? $v64 : namespace\__add64($l6, -16))), $l1))) { goto B441; }
$l9 = ($l5 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t367 = namespace\__loadI328S($l9);
$t368 = namespace\__loadI328U($l9 + 1);
$t369 = namespace\__loadI328U($l9 + 3);
$t370 = namespace\__loadI328U($l9 + 2);
$t371 = namespace\__loadI328U($l9 + 4);
$t372 = namespace\__loadI328U($l9 + 5);
$t373 = namespace\__loadI328U($l9 + 7);
$t374 = namespace\__loadI328U($l9 + 6);
$t375 = namespace\__loadI328U($l9 + 12);
$t376 = namespace\__loadI328U($l9 + 13);
$t377 = namespace\__loadI328U($l9 + 15);
$t378 = namespace\__loadI328U($l9 + 14);
$t379 = namespace\__loadI328S($l9 + 8);
$t380 = namespace\__loadI328U($l9 + 9);
$t381 = namespace\__loadI328U($l9 + 11);
$t382 = namespace\__loadI328U($l9 + 10);
$l9 = (((((int)((($t367 >= 0x80000000 ? $t367 - 0x100000000 : $t367) < namespace\__s32(0)))) | ((((int)((namespace\__s32((($t368 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((namespace\__s32((($t369 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((namespace\__s32((($t370 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((namespace\__s32((($t371 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) | ((((int)((namespace\__s32((($t372 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((namespace\__s32((($t373 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((namespace\__s32((($t374 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((namespace\__s32((($t375 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) | ((((int)((namespace\__s32((($t376 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((namespace\__s32((($t377 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((namespace\__s32((($t378 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($t379 >= 0x80000000 ? $t379 - 0x100000000 : $t379) < namespace\__s32(0)))) | ((((int)((namespace\__s32((($t380 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((namespace\__s32((($t381 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((namespace\__s32((($t382 << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF));
if (((($l9 & 65535) === 0))) { goto B446; }
$l8 = namespace\__add64(((\is_int($v64 = $l1 + $l2) ? $v64 : namespace\__add64($l1, $l2))), ((namespace\__ctz32($l9))));
goto B8;
B446:
$l1 = (\is_int($v64 = $l1 + 16) ? $v64 : namespace\__add64($l1, 16));
B441:
if (((($l6 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B472; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 + -8) ? $v64 : namespace\__add64($l6, -8))), $l1))) { goto B472; }
$l8 = (namespace\__loadI64((($l5 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & -9187201950435737472;
if ((($l8 === 0))) { goto B477; }
$l8 = namespace\__add64(((\is_int($v64 = $l1 + $l2) ? $v64 : namespace\__add64($l1, $l2))), (namespace\__shru64((namespace\__ctz64($l8)), 3)));
goto B8;
B477:
$l1 = (\is_int($v64 = $l1 + 8) ? $v64 : namespace\__add64($l1, 8));
B472:
$l8 = ((($l6 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : $l6;
$l9 = ($l0 + (((($l1 & 0xFFFFFFFF)) + $l4) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l1))) { goto B492; }
$t389 = namespace\__loadI328S($l9);
if (((($t389 >= 0x80000000 ? $t389 - 0x100000000 : $t389) >= namespace\__s32(0)))) { goto B491; }
$l8 = $l1;
B492:
$l8 = (\is_int($v64 = $l8 + $l2) ? $v64 : namespace\__add64($l8, $l2));
goto B8;
B491:
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
continue 1;
}
B8:
if (((($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B508; }
if (((($l3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B508; }
$s0 = $l8;
return $s0;
B508:
F50::run(1216340125, 8);
namespace\__trap();
}
}
