<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F262 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __ltu64(5, $l2);
if ($t0) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 21);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1055335);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t1 = __loadI328U($l1);
$l5 = $t1;
$t2 = (($l5 & 15) === 8);
if ($t2) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 35);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1059268);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t3 = __loadI328U((($l1 + 1) & 0xFFFFFFFF));
$t4 = ($l5 << (8 & 31)) & 0xFFFFFFFF;
$l5 = $t3;
$t5 = ((__remu(($t4 | $l5), 31)) === 0);
if ($t5) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 28);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1055012);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t6 = (($l5 & 32) === 0);
if ($t6) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 42);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1089356);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l4 + 224, 0);
__storeI64($l4 + 240, 0);
__storeI64($l4 + 248, 0);
$l6 = __add64($l2, -6);
__storeI64($l4 + 232, $l6);
$l7 = __add64(($l6 << (1 & 63)), 64);
$l8 = (__ltu64($l3, 134217728)) ? $l3 : 134217728;
F97::run(($l4 + 200) & 0xFFFFFFFF, (__ltu64($l7, $l8)) ? $l7 : $l8);
$l9 = ($l1 + 6) & 0xFFFFFFFF;
$l10 = ($l1 + 2) & 0xFFFFFFFF;
$l11 = 0;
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
$t7 = $l11;
if ($t7) { break 1; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 1);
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
$t8 = __loadI328U($l4 + 8);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = __loadI32($l4 + 16);
$l12 = $t10;
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 2);
$t11 = __loadI328U($l4 + 8);
$t12 = $t11;
if ($t12) { break 2; }
$t13 = __loadI32($l4 + 16);
$t14 = $t13;
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { break 5; } elseif ($t14 === 2) { break 14; } else { break 4; }
} while (false);
$t15 = __loadI64($l4 + 32);
$l7 = $t15;
$t16 = __loadI64($l4 + 24);
$l3 = $t16;
$t17 = __loadI32($l4 + 20);
$l10 = $t17;
$t18 = __loadI32($l4 + 16);
$l13 = $t18;
$t19 = __loadI64($l4 + 216);
$t20 = ($t19 === 0);
if ($t20) { break 22; }
$t21 = __loadI6432U($l4 + 200);
F85::run($t21);
break 22;
} while (false);
$t22 = __loadI64($l4 + 32);
$l7 = $t22;
$t23 = __loadI64($l4 + 24);
$l3 = $t23;
$t24 = __loadI32($l4 + 20);
$l10 = $t24;
$t25 = __loadI32($l4 + 16);
$l13 = $t25;
$t26 = __loadI64($l4 + 216);
$t27 = ($t26 === 0);
if ($t27) { break 21; }
$t28 = __loadI6432U($l4 + 200);
F85::run($t28);
break 21;
} while (false);
$t29 = __loadI64($l4 + 224);
$l3 = $t29;
$l5 = ($l9 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t30 = __loadI32($l4 + 244);
$l13 = (0 - ($t30 & 4294967288)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l13 === 0);
if ($t31) { break 2; }
$l7 = __add64($l3, -1);
$t32 = __ltu64($l3, $l7);
if ($t32) { break 11; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l3 = $l7;
continue 1;
}
} while (false);
__storeI64($l4 + 240, 0);
$l14 = __add64($l3, 4);
$t33 = __ltu64($l14, $l3);
if ($t33) { break 8; }
do {
$t34 = __loadI64($l4 + 232);
$l15 = $t34;
$t35 = !__ltu64($l15, $l14);
if ($t35) { break 1; }
do {
$t36 = __loadI64($l4 + 216);
$t37 = (((int)(($t36 === 0))) === 0);
if ($t37) { break 1; }
$l7 = 0;
$l13 = 1055969;
$l10 = 0;
$l3 = 30;
break 21;
} while (false);
$t38 = __loadI6432U($l4 + 200);
F85::run($t38);
$l3 = 30;
$l10 = 0;
$l13 = 1055969;
break 16;
} while (false);
$t39 = !__ltu64($l3, $l6);
if ($t39) { break 7; }
$l7 = __add64($l3, 1);
$t40 = !__ltu64($l7, $l6);
if ($t40) { break 6; }
$l16 = __add64($l3, 2);
$t41 = !__ltu64($l16, $l6);
if ($t41) { break 5; }
$l17 = __add64($l3, 3);
$t42 = !__ltu64($l17, $l6);
if ($t42) { break 4; }
do {
$t43 = __loadI648U((($l10 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t44 = __loadI648U((($l10 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = __loadI648U((($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t45 << (8 & 63);
$t46 = __loadI648U((($l10 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l17 = $t46;
$l7 = $l16 | $l17;
$t47 = (((($t43 << (8 & 63)) | $t44) ^ $l7) === 65535);
if ($t47) { break 1; }
do {
$t48 = __loadI64($l4 + 216);
$t49 = (((int)(($t48 === 0))) === 0);
if ($t49) { break 1; }
$l7 = 0;
$l13 = 1056245;
break 20;
} while (false);
$t50 = __loadI6432U($l4 + 200);
F85::run($t50);
$l3 = 35;
$l10 = 0;
$l13 = 1056245;
break 16;
} while (false);
do {
$l18 = __add64($l7, $l14);
$t51 = !__ltu64($l15, $l18);
if ($t51) { break 1; }
do {
$t52 = __loadI64($l4 + 216);
$t53 = (((int)(($t52 === 0))) === 0);
if ($t53) { break 1; }
$l7 = 0;
$l13 = 1050558;
break 19;
} while (false);
$t54 = __loadI6432U($l4 + 200);
F85::run($t54);
$l3 = 34;
$l10 = 0;
$l13 = 1050558;
break 16;
} while (false);
do {
do {
$t55 = __ltu64($l8, $l7);
if ($t55) { break 1; }
$t56 = __loadI64($l4 + 208);
$t57 = __ltu64((__sub64($l8, $l7)), $t56);
if ($t57) { break 1; }
$l14 = __add64($l16, $l17);
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t58 = ($l14 === $l7);
if ($t58) { break 3; }
$t59 = !__ltu64((__add64((__add64($l3, $l7)), 4)), $l6);
if ($t59) { break 6; }
$t60 = __loadI328U($l5);
$l13 = $t60;
$t61 = F74::run(($l4 + 200) & 0xFFFFFFFF, 1, 467938595);
__storeI328($t61, $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$t62 = __loadI64($l4 + 216);
$t63 = ($t62 === 0);
if ($t63) { break 17; }
$t64 = __loadI6432U($l4 + 200);
F85::run($t64);
break 15;
} while (false);
__storeI64($l4 + 224, $l18);
$l11 = $l12;
continue 13;
} while (false);
$l7 = 0;
$l13 = 1088103;
$l10 = 0;
$l3 = 28;
$t65 = __loadI64($l4 + 216);
$t66 = ($t65 === 0);
if ($t66) { break 19; }
$t67 = __loadI6432U($l4 + 200);
F85::run($t67);
break 19;
} while (false);
$t68 = F295::run(288, 1, 467938595);
$l7 = $t68;
$l13 = ($l7 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l13, 8, 288);
$l5 = ($l13 + 144) & 0xFFFFFFFF;
$l3 = 112;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t69 = ($l3 !== 0);
if ($t69) { break 1; }
$l5 = ($l13 + 256) & 0xFFFFFFFF;
$l3 = 24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l3 === 0);
if ($t70) { break 2; }
__storeI328($l5, 7);
$l3 = __add64($l3, -1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F836::run(($l4 + 72) & 0xFFFFFFFF, $l13, 288, 288);
F85::run($l7 & 4294967295);
$t71 = __loadI64($l4 + 96);
__storeI64($l4 + 192, $t71);
$t72 = __loadI64($l4 + 88);
__storeI64($l4 + 184, $t72);
$t73 = __loadI64($l4 + 80);
__storeI64($l4 + 176, $t73);
$t74 = __loadI64($l4 + 72);
__storeI64($l4 + 168, $t74);
$t75 = F295::run(32, 1, 467938595);
$l3 = $t75;
$l5 = ($l3 & 0xFFFFFFFF);
__storeI64($l5 + 24, 361700864190383365);
__storeI64($l5 + 16, 361700864190383365);
__storeI64($l5 + 8, 361700864190383365);
__storeI64($l5, 361700864190383365);
F836::run(($l4 + 40) & 0xFFFFFFFF, $l5, 32, 32);
F85::run($l3 & 4294967295);
$t76 = __loadI64($l4 + 64);
__storeI64($l4 + 160, $t76);
$t77 = __loadI64($l4 + 56);
__storeI64($l4 + 152, $t77);
$t78 = __loadI64($l4 + 48);
__storeI64($l4 + 144, $t78);
$t79 = __loadI64($l4 + 40);
__storeI64($l4 + 136, $t79);
break 12;
} while (false);
__storeI328($l5, 9);
$l3 = __add64($l3, -1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(233969297, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 95);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t80 = __loadI64($l4 + 216);
$l7 = $t80;
$t81 = __loadI64($l4 + 208);
$l3 = $t81;
$t82 = __loadI32($l4 + 204);
$l10 = $t82;
$t83 = __loadI32($l4 + 200);
$l13 = $t83;
break 11;
} while (false);
__storeI32($l4 + 96, 1);
__storeI32($l4 + 64, 1);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 168, 0);
__storeI64($l4 + 176, 0);
__storeI64($l4 + 184, 0);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 56, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
__storeI64($l4 + 152, 0);
$t84 = __loadI64($l4 + 96);
__storeI64($l4 + 192, $t84);
$t85 = __loadI64($l4 + 64);
__storeI64($l4 + 160, $t85);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 5);
do {
$t86 = __loadI328U($l4 + 8);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
$t88 = __loadI64($l4 + 32);
$l7 = $t88;
$t89 = __loadI64($l4 + 24);
$l3 = $t89;
$t90 = __loadI32($l4 + 20);
$l10 = $t90;
$t91 = __loadI32($l4 + 16);
$l13 = $t91;
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
$t92 = __loadI64($l4 + 216);
$t93 = ($t92 === 0);
if ($t93) { break 10; }
$t94 = __loadI6432U($l4 + 200);
F85::run($t94);
break 10;
} while (false);
do {
$t95 = __loadI32($l4 + 16);
$l5 = $t95;
$l19 = ($l5 + 257) & 0xFFFFFFFF;
$t96 = ($l19 < $l5);
if ($t96) { break 1; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 5);
do {
$t97 = __loadI328U($l4 + 8);
$t98 = ($t97 === 0);
if ($t98) { break 1; }
$t99 = __loadI64($l4 + 32);
$l7 = $t99;
$t100 = __loadI64($l4 + 24);
$l3 = $t100;
$t101 = __loadI32($l4 + 20);
$l10 = $t101;
$t102 = __loadI32($l4 + 16);
$l13 = $t102;
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
$t103 = __loadI64($l4 + 216);
$t104 = ($t103 === 0);
if ($t104) { break 11; }
$t105 = __loadI6432U($l4 + 200);
F85::run($t105);
break 11;
} while (false);
do {
$t106 = __loadI32($l4 + 16);
$l5 = ($t106 + 1) & 0xFFFFFFFF;
$t107 = ($l5 === 0);
if ($t107) { break 1; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 4);
do {
do {
do {
do {
$t108 = __loadI328U($l4 + 8);
$t109 = $t108;
if ($t109) { break 1; }
$t110 = __loadI32($l4 + 16);
$l20 = $t110;
$l13 = ($l20 + 4) & 0xFFFFFFFF;
$t111 = ($l13 < $l20);
if ($t111) { break 4; }
$l18 = $l19;
$l17 = $l5;
$t112 = F270::run(19, 1, 467938595);
$l14 = $t112;
$l20 = ($l14 & 0xFFFFFFFF);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t113 = ($l13 === $l5);
if ($t113) { break 4; }
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 3);
$t114 = __loadI328U($l4 + 8);
$t115 = $t114;
if ($t115) { break 3; }
$t116 = __loadI328U(((((($l5 < 18)) ? $l5 : 18) + 1243488) & 0xFFFFFFFF));
$t117 = __loadI32($l4 + 16);
__storeI328((($l20 + $t116) & 0xFFFFFFFF), $t117);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t118 = __loadI64($l4 + 32);
$l7 = $t118;
$t119 = __loadI64($l4 + 24);
$l3 = $t119;
$t120 = __loadI32($l4 + 20);
$l10 = $t120;
$t121 = __loadI32($l4 + 16);
$l13 = $t121;
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
$t122 = __loadI64($l4 + 216);
$t123 = ($t122 === 0);
if ($t123) { break 14; }
$t124 = __loadI6432U($l4 + 200);
F85::run($t124);
break 14;
} while (false);
$t125 = __loadI64($l4 + 32);
$l7 = $t125;
$t126 = __loadI64($l4 + 24);
$l3 = $t126;
$t127 = __loadI32($l4 + 20);
$l10 = $t127;
$t128 = __loadI32($l4 + 16);
$l13 = $t128;
F85::run($l14 & 4294967295);
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
$t129 = __loadI64($l4 + 216);
$t130 = ($t129 === 0);
if ($t130) { break 12; }
$t131 = __loadI6432U($l4 + 200);
F85::run($t131);
break 12;
} while (false);
F836::run(($l4 + 104) & 0xFFFFFFFF, $l20, 19, 19);
F85::run($l14 & 4294967295);
do {
do {
$l15 = __add64($l17, $l18);
$l21 = (int)(($l15 === 0));
$t132 = ($l21 === 0);
if ($t132) { break 1; }
$l20 = 0;
$l22 = 1298368;
break 2;
} while (false);
$t133 = F270::run($l15, 1, 467938595);
$l22 = ($t133 & 0xFFFFFFFF);
$l20 = $l22;
} while (false);
$l23 = ($l20 + 4294967295) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t134 = !__ltu64($l14, $l15);
if ($t134) { break 1; }
F1906::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 104) & 0xFFFFFFFF);
do {
do {
$t135 = __loadI328U($l4 + 8);
$t136 = $t135;
if ($t136) { break 1; }
$t137 = __loadI32($l4 + 16);
$l5 = $t137;
$t138 = ($l5 >= 16);
if ($t138) { break 2; }
__storeI328((($l20 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l14 = __add64($l14, 1);
continue 7;
} while (false);
$t139 = __loadI64($l4 + 32);
$l7 = $t139;
$t140 = __loadI64($l4 + 24);
$l3 = $t140;
$t141 = __loadI32($l4 + 20);
$l10 = $t141;
$t142 = __loadI32($l4 + 16);
$l13 = $t142;
F85::run($l20);
F1905::run(($l4 + 104) & 0xFFFFFFFF);
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
$t143 = __loadI64($l4 + 216);
$t144 = ($t143 === 0);
if ($t144) { break 17; }
$t145 = __loadI6432U($l4 + 200);
F85::run($t145);
break 17;
} while (false);
do {
do {
do {
do {
do {
$t146 = ($l5 + 4294967280) & 0xFFFFFFFF;
if ($t146 === 0) { break 1; } elseif ($t146 === 1) { break 2; } elseif ($t146 === 2) { break 5; } else { break 3; }
} while (false);
do {
$t147 = ($l14 !== 0);
if ($t147) { break 1; }
F85::run($l20);
F1905::run(($l4 + 104) & 0xFFFFFFFF);
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
do {
$t148 = __loadI64($l4 + 216);
$t149 = (((int)(($t148 === 0))) === 0);
if ($t149) { break 1; }
$l7 = 0;
$l13 = 1052190;
break 20;
} while (false);
$t150 = __loadI6432U($l4 + 200);
F85::run($t150);
$l3 = 34;
$l10 = 0;
$l13 = 1052190;
break 17;
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 2);
do {
$t151 = __loadI328U($l4 + 8);
$t152 = $t151;
if ($t152) { break 1; }
$t153 = __loadI32($l4 + 16);
$l5 = $t153;
$l24 = ($l5 + 3) & 0xFFFFFFFF;
$t154 = ($l24 < $l5);
if ($t154) { break 7; }
$l13 = ($l14 & 0xFFFFFFFF);
$l5 = ($l20 + $l13) & 0xFFFFFFFF;
$t155 = __loadI328U((($l23 + $l13) & 0xFFFFFFFF));
$l13 = $t155;
$l16 = $l24;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l14, $l3);
$t156 = !__ltu64($l3, $l16);
if ($t156) { break 5; }
$t157 = !__ltu64($l7, $l15);
if ($t157) { break 5; }
__storeI328($l5, $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$t158 = __loadI64($l4 + 32);
$l7 = $t158;
$t159 = __loadI64($l4 + 24);
$l3 = $t159;
$t160 = __loadI32($l4 + 20);
$l10 = $t160;
$t161 = __loadI32($l4 + 16);
$l13 = $t161;
F85::run($l20);
F1905::run(($l4 + 104) & 0xFFFFFFFF);
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
$t162 = __loadI64($l4 + 216);
$t163 = ($t162 === 0);
if ($t163) { break 20; }
$t164 = __loadI6432U($l4 + 200);
F85::run($t164);
break 20;
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 3);
do {
$t165 = __loadI328U($l4 + 8);
$t166 = $t165;
if ($t166) { break 1; }
$t167 = __loadI32($l4 + 16);
$l5 = $t167;
$l13 = ($l5 + 3) & 0xFFFFFFFF;
$t168 = ($l13 < $l5);
if ($t168) { break 7; }
$l3 = __add64($l14, $l13);
$l14 = (__ltu64($l3, $l15)) ? $l3 : $l15;
continue 9;
} while (false);
$t169 = __loadI64($l4 + 32);
$l7 = $t169;
$t170 = __loadI64($l4 + 24);
$l3 = $t170;
$t171 = __loadI32($l4 + 20);
$l10 = $t171;
$t172 = __loadI32($l4 + 16);
$l13 = $t172;
F85::run($l20);
F1905::run(($l4 + 104) & 0xFFFFFFFF);
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
$t173 = __loadI64($l4 + 216);
$t174 = ($t173 === 0);
if ($t174) { break 19; }
$t175 = __loadI6432U($l4 + 200);
F85::run($t175);
break 19;
} while (false);
F85::run($l20);
F1905::run(($l4 + 104) & 0xFFFFFFFF);
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
do {
$t176 = __loadI64($l4 + 216);
$t177 = (((int)(($t176 === 0))) === 0);
if ($t177) { break 1; }
$l7 = 0;
$l13 = 1055474;
break 17;
} while (false);
$t178 = __loadI6432U($l4 + 200);
F85::run($t178);
$l3 = 34;
$l10 = 0;
$l13 = 1055474;
break 14;
} while (false);
$l14 = $l7;
continue 6;
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, 7);
$t179 = __loadI328U($l4 + 8);
$t180 = ($t179 === 0);
if ($t180) { break 4; }
$t181 = __loadI64($l4 + 32);
$l7 = $t181;
$t182 = __loadI64($l4 + 24);
$l3 = $t182;
$t183 = __loadI32($l4 + 20);
$l10 = $t183;
$t184 = __loadI32($l4 + 16);
$l13 = $t184;
F85::run($l20);
F1905::run(($l4 + 104) & 0xFFFFFFFF);
F1905::run(($l4 + 40) & 0xFFFFFFFF);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
$t185 = __loadI64($l4 + 216);
$t186 = ($t185 === 0);
if ($t186) { break 16; }
$t187 = __loadI6432U($l4 + 200);
F85::run($t187);
break 16;
} while (false);
F1905::run(($l4 + 104) & 0xFFFFFFFF);
F836::run(($l4 + 168) & 0xFFFFFFFF, $l22, $l15, $l18);
F1905::run(($l4 + 72) & 0xFFFFFFFF);
F836::run(($l4 + 8) & 0xFFFFFFFF, ($l22 + $l19) & 0xFFFFFFFF, $l17, $l17);
do {
$t188 = $l21;
if ($t188) { break 1; }
F85::run($l20);
} while (false);
F1905::run(($l4 + 40) & 0xFFFFFFFF);
$t189 = __loadI64($l4 + 32);
__storeI64($l4 + 160, $t189);
$t190 = __loadI64($l4 + 24);
__storeI64($l4 + 152, $t190);
$t191 = __loadI64($l4 + 16);
__storeI64($l4 + 144, $t191);
$t192 = __loadI64($l4 + 8);
__storeI64($l4 + 136, $t192);
break 8;
} while (false);
F45::run(233969297, 394);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 443);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t193 = __loadI32($l4 + 16);
$l5 = $t193;
$l13 = ($l5 + 11) & 0xFFFFFFFF;
$t194 = ($l13 < $l5);
if ($t194) { break 1; }
$l3 = __add64($l14, $l13);
$l14 = (__ltu64($l3, $l15)) ? $l3 : $l15;
continue 2;
} while (false);
break;
}
F45::run(233969297, 468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F1906::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 168) & 0xFFFFFFFF);
do {
do {
do {
$t195 = __loadI328U($l4 + 8);
$t196 = $t195;
if ($t196) { break 1; }
$t197 = __loadI32($l4 + 16);
$l5 = $t197;
$t198 = ($l5 >= 256);
if ($t198) { break 3; }
$t199 = __loadI64($l4 + 208);
$t200 = __ltu64($t199, $l8);
if ($t200) { break 2; }
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
$t201 = __loadI64($l4 + 216);
$t202 = ($t201 === 0);
if ($t202) { break 11; }
$t203 = __loadI6432U($l4 + 200);
F85::run($t203);
break 9;
} while (false);
$t204 = __loadI64($l4 + 32);
$l7 = $t204;
$t205 = __loadI64($l4 + 24);
$l3 = $t205;
$t206 = __loadI32($l4 + 20);
$l10 = $t206;
$t207 = __loadI32($l4 + 16);
$l13 = $t207;
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
$t208 = __loadI64($l4 + 216);
$t209 = ($t208 === 0);
if ($t209) { break 13; }
$t210 = __loadI6432U($l4 + 200);
F85::run($t210);
break 13;
} while (false);
$t211 = F74::run(($l4 + 200) & 0xFFFFFFFF, 1, 467938595);
__storeI328($t211, $l5);
continue 2;
} while (false);
$t212 = ($l5 === 256);
if ($t212) { break 4; }
do {
$l13 = ($l5 + 4294967039) & 0xFFFFFFFF;
$t213 = ($l13 < 29);
if ($t213) { break 1; }
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
do {
$t214 = __loadI64($l4 + 216);
$t215 = (((int)(($t214 === 0))) === 0);
if ($t215) { break 1; }
$l7 = 0;
$l13 = 1055509;
$l10 = 0;
$l3 = 29;
break 13;
} while (false);
$t216 = __loadI6432U($l4 + 200);
F85::run($t216);
$l3 = 29;
$l10 = 0;
$l13 = 1055509;
break 8;
} while (false);
do {
do {
$t217 = ($l13 > 28);
if ($t217) { break 1; }
$l20 = 0;
$t218 = ((1 << ($l13 & 31)) & 0xFFFFFFFF) & 268435711;
if ($t218) { break 2; }
} while (false);
$l20 = (($l5 + 4294967035) & 0xFFFFFFFF) >> (2 & 31);
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, $l20);
do {
do {
do {
do {
do {
$t219 = __loadI328U($l4 + 8);
$t220 = $t219;
if ($t220) { break 1; }
$t221 = __loadI3216U(((((((($l13 < 28)) ? $l13 : 28) << (1 & 31)) & 0xFFFFFFFF) + 1225080) & 0xFFFFFFFF));
$l5 = $t221;
$t222 = __loadI32($l4 + 16);
$l13 = ($l5 + $t222) & 0xFFFFFFFF;
$t223 = ($l13 < $l5);
if ($t223) { break 5; }
F1906::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, ($l4 + 136) & 0xFFFFFFFF);
$t224 = __loadI328U($l4 + 8);
$t225 = $t224;
if ($t225) { break 2; }
$t226 = __loadI32($l4 + 16);
$l5 = $t226;
$t227 = ($l5 <= 29);
if ($t227) { break 4; }
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
$t228 = __loadI64($l4 + 216);
$t229 = (((int)(($t228 === 0))) === 0);
if ($t229) { break 3; }
$l7 = 0;
$l13 = 1055539;
$l10 = 0;
$l3 = 31;
break 16;
} while (false);
$t230 = __loadI64($l4 + 32);
$l7 = $t230;
$t231 = __loadI64($l4 + 24);
$l3 = $t231;
$t232 = __loadI32($l4 + 20);
$l10 = $t232;
$t233 = __loadI32($l4 + 16);
$l13 = $t233;
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
$t234 = __loadI64($l4 + 216);
$t235 = ($t234 === 0);
if ($t235) { break 15; }
$t236 = __loadI6432U($l4 + 200);
F85::run($t236);
break 15;
} while (false);
$t237 = __loadI64($l4 + 32);
$l7 = $t237;
$t238 = __loadI64($l4 + 24);
$l3 = $t238;
$t239 = __loadI32($l4 + 20);
$l10 = $t239;
$t240 = __loadI32($l4 + 16);
$l13 = $t240;
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
$t241 = __loadI64($l4 + 216);
$t242 = ($t241 === 0);
if ($t242) { break 14; }
$t243 = __loadI6432U($l4 + 200);
F85::run($t243);
break 14;
} while (false);
$t244 = __loadI6432U($l4 + 200);
F85::run($t244);
$l3 = 31;
$l10 = 0;
$l13 = 1055539;
break 9;
} while (false);
F91::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 224) & 0xFFFFFFFF, $l10, $l6, (($l5 < 4)) ? 0 : ((($l5 + 4294967294) & 0xFFFFFFFF) >> (1 & 31)));
do {
do {
do {
$t245 = __loadI328U($l4 + 8);
$t246 = $t245;
if ($t246) { break 1; }
$t247 = __loadI3216U((((($l5 << (1 & 31)) & 0xFFFFFFFF) + 1243508) & 0xFFFFFFFF));
$l20 = $t247;
$t248 = __loadI32($l4 + 16);
$l5 = ($l20 + $t248) & 0xFFFFFFFF;
$t249 = ($l5 < $l20);
if ($t249) { break 6; }
$t250 = ($l5 === 0);
if ($t250) { break 2; }
$t251 = __loadI64($l4 + 208);
$l14 = $t251;
$l7 = $l5;
$t252 = __ltu64($l14, $l7);
if ($t252) { break 2; }
do {
$l3 = $l13;
$t253 = __ltu64($l8, $l3);
if ($t253) { break 1; }
$t254 = !__ltu64((__sub64($l8, $l3)), $l14);
if ($t254) { break 4; }
} while (false);
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
$t255 = __loadI64($l4 + 216);
$t256 = ($t255 === 0);
if ($t256) { break 12; }
$t257 = __loadI6432U($l4 + 200);
F85::run($t257);
break 10;
} while (false);
$t258 = __loadI64($l4 + 32);
$l7 = $t258;
$t259 = __loadI64($l4 + 24);
$l3 = $t259;
$t260 = __loadI32($l4 + 20);
$l10 = $t260;
$t261 = __loadI32($l4 + 16);
$l13 = $t261;
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
$t262 = __loadI64($l4 + 216);
$t263 = ($t262 === 0);
if ($t263) { break 14; }
$t264 = __loadI6432U($l4 + 200);
F85::run($t264);
break 14;
} while (false);
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
do {
$t265 = __loadI64($l4 + 216);
$t266 = (((int)(($t265 === 0))) === 0);
if ($t266) { break 1; }
$l7 = 0;
$l13 = 1053158;
$l10 = 0;
$l3 = 36;
break 14;
} while (false);
$t267 = __loadI6432U($l4 + 200);
F85::run($t267);
$l3 = 36;
$l10 = 0;
$l13 = 1053158;
break 9;
} while (false);
$l7 = __sub64($l14, $l7);
$l5 = ((($l14 & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t268 = ($l3 === 0);
if ($t268) { continue 3; }
$t269 = __loadI64($l4 + 208);
$t270 = !__ltu64($l7, $t269);
if ($t270) { break 5; }
$t271 = __loadI32($l4 + 200);
$t272 = __loadI328U((($t271 + $l5) & 0xFFFFFFFF));
$l13 = $t272;
$t273 = F74::run(($l4 + 200) & 0xFFFFFFFF, 1, 467938595);
__storeI328($t273, $l13);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, -1);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
break;
}
F45::run(233969297, 565);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(233969297, 593);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(233969297, 635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1905::run(($l4 + 136) & 0xFFFFFFFF);
F1905::run(($l4 + 168) & 0xFFFFFFFF);
$l11 = $l12;
continue 1;
}
} while (false);
$l3 = 35;
$l10 = 0;
$l13 = 1057175;
} while (false);
$l7 = 0;
break 4;
} while (false);
$l7 = 0;
$l13 = 1057175;
break 2;
} while (false);
$l10 = 0;
$l3 = 34;
break 2;
} while (false);
$l10 = 0;
$l3 = 35;
} while (false);
$t274 = $l11;
if ($t274) { break 2; }
} while (false);
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, $l10);
__storeI32($l0 + 8, $l13);
__storeI328($l0, 1);
break 2;
} while (false);
$t275 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l5 = $t275;
do {
$t276 = F1643::run((($l3 === 0)) ? 1298368 : $l13, $l3);
$t277 = ($t276 === (((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)))));
if ($t277) { break 1; }
do {
$t278 = ($l7 === 0);
if ($t278) { break 1; }
F85::run($l13);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 31);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1056589);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, $l10);
__storeI32($l0 + 8, $l13);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 256) & 0xFFFFFFFF;
}
}
