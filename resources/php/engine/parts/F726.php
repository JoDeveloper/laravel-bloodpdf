<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F726 {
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
$l4 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __ltu64(5, $l2);
if ($t0) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 21);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 267968);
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
__storeI32($l0 + 8, 271606);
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
__storeI32($l0 + 8, 267682);
__storeI328($l0, 1);
break 2;
} while (false);
do {
$t6 = (($l5 & 32) === 0);
if ($t6) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 42);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 302120);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l4 + 288, 0);
__storeI64($l4 + 272, 0);
__storeI328($l4 + 296, 0);
$l6 = __add64($l2, -6);
__storeI64($l4 + 280, $l6);
$l7 = __add64(($l6 << (1 & 63)), 64);
$l8 = (__ltu64($l3, 134217728)) ? $l3 : 134217728;
F654::run(($l4 + 248) & 0xFFFFFFFF, (__ltu64($l7, $l8)) ? $l7 : $l8);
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
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 1);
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
$t8 = __loadI328U($l4 + 56);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = __loadI32($l4 + 64);
$l12 = $t10;
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 2);
$t11 = __loadI328U($l4 + 56);
$t12 = $t11;
if ($t12) { break 2; }
$t13 = __loadI32($l4 + 64);
$t14 = $t13;
if ($t14 === 0) { break 3; } elseif ($t14 === 1) { break 5; } elseif ($t14 === 2) { break 14; } else { break 4; }
} while (false);
$t15 = __loadI64($l4 + 80);
$l7 = $t15;
$t16 = __loadI64($l4 + 72);
$l3 = $t16;
$t17 = __loadI32($l4 + 68);
$l13 = $t17;
$t18 = __loadI32($l4 + 64);
$l14 = $t18;
$t19 = __loadI64($l4 + 264);
$t20 = ($t19 === 0);
if ($t20) { break 22; }
$t21 = __loadI6432U($l4 + 248);
F70::run($t21);
break 22;
} while (false);
$t22 = __loadI64($l4 + 80);
$l7 = $t22;
$t23 = __loadI64($l4 + 72);
$l3 = $t23;
$t24 = __loadI32($l4 + 68);
$l13 = $t24;
$t25 = __loadI32($l4 + 64);
$l14 = $t25;
$t26 = __loadI64($l4 + 264);
$t27 = ($t26 === 0);
if ($t27) { break 21; }
$t28 = __loadI6432U($l4 + 248);
F70::run($t28);
break 21;
} while (false);
$t29 = __loadI64($l4 + 272);
$l7 = $t29;
$l5 = ($l9 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t30 = __loadI32($l4 + 292);
$l14 = (0 - ($t30 & 4294967288)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t31 = ($l14 === 0);
if ($t31) { break 2; }
$l3 = __add64($l7, -1);
$t32 = __ltu64($l7, $l3);
if ($t32) { break 11; }
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l7 = $l3;
continue 1;
}
} while (false);
__storeI64($l4 + 288, 0);
$l15 = __add64($l7, 4);
$t33 = __ltu64($l15, $l7);
if ($t33) { break 8; }
do {
$t34 = __loadI64($l4 + 280);
$l16 = $t34;
$t35 = !__ltu64($l16, $l15);
if ($t35) { break 1; }
do {
$t36 = __loadI64($l4 + 264);
$t37 = (((int)(($t36 === 0))) === 0);
if ($t37) { break 1; }
$l7 = 0;
$l14 = 268654;
$l13 = 0;
$l3 = 30;
break 21;
} while (false);
$t38 = __loadI6432U($l4 + 248);
F70::run($t38);
$l3 = 30;
$l13 = 0;
$l14 = 268654;
break 16;
} while (false);
$t39 = !__ltu64($l7, $l6);
if ($t39) { break 7; }
$l3 = __add64($l7, 1);
$t40 = !__ltu64($l3, $l6);
if ($t40) { break 6; }
$l17 = __add64($l7, 2);
$t41 = !__ltu64($l17, $l6);
if ($t41) { break 5; }
$l18 = __add64($l7, 3);
$t42 = !__ltu64($l18, $l6);
if ($t42) { break 4; }
do {
$t43 = __loadI648U((($l10 + (($l18 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t44 = __loadI648U((($l10 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = __loadI648U((($l10 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l17 = $t45 << (8 & 63);
$t46 = __loadI648U((($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l18 = $t46;
$l3 = $l17 | $l18;
$t47 = (((($t43 << (8 & 63)) | $t44) ^ $l3) === 65535);
if ($t47) { break 1; }
do {
$t48 = __loadI64($l4 + 264);
$t49 = (((int)(($t48 === 0))) === 0);
if ($t49) { break 1; }
$l7 = 0;
$l14 = 268870;
break 20;
} while (false);
$t50 = __loadI6432U($l4 + 248);
F70::run($t50);
$l3 = 35;
$l13 = 0;
$l14 = 268870;
break 16;
} while (false);
do {
$l19 = __add64($l3, $l15);
$t51 = !__ltu64($l16, $l19);
if ($t51) { break 1; }
do {
$t52 = __loadI64($l4 + 264);
$t53 = (((int)(($t52 === 0))) === 0);
if ($t53) { break 1; }
$l7 = 0;
$l14 = 263488;
break 19;
} while (false);
$t54 = __loadI6432U($l4 + 248);
F70::run($t54);
$l3 = 34;
$l13 = 0;
$l14 = 263488;
break 16;
} while (false);
do {
do {
$t55 = __ltu64($l8, $l3);
if ($t55) { break 1; }
$t56 = __loadI64($l4 + 256);
$l16 = $t56;
$t57 = __ltu64((__sub64($l8, $l3)), $l16);
if ($t57) { break 1; }
$l17 = __add64($l17, $l18);
$l14 = ($l16 & 0xFFFFFFFF);
$l3 = 0;
$t58 = __loadI64($l4 + 264);
$l18 = $t58;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t59 = ($l17 === $l3);
if ($t59) { break 3; }
$t60 = !__ltu64((__add64((__add64($l7, $l3)), 4)), $l6);
if ($t60) { break 6; }
$t61 = __loadI328U($l5);
$l13 = $t61;
$t62 = __loadI32($l4 + 248);
$l20 = $t62;
do {
$l15 = __add64($l16, $l3);
$t63 = __ltu64($l15, $l18);
if ($t63) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l20, $l15, $l18, 1, 467938595);
__storeI64($l4 + 248, 0);
$t64 = __loadI32($l4 + 8);
$l20 = $t64;
__storeI32($l4 + 248, $l20);
$t65 = __loadI64($l4 + 16);
$l18 = $t65;
__storeI64($l4 + 264, $l18);
} while (false);
__storeI328((($l20 + $l14) & 0xFFFFFFFF), $l13);
__storeI64($l4 + 256, __add64($l15, 1));
$l3 = __add64($l3, 1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t66 = __loadI64($l4 + 264);
$t67 = ($t66 === 0);
if ($t67) { break 17; }
$t68 = __loadI6432U($l4 + 248);
F70::run($t68);
break 15;
} while (false);
__storeI64($l4 + 272, $l19);
$l11 = $l12;
continue 13;
} while (false);
$l7 = 0;
$l14 = 301059;
$l13 = 0;
$l3 = 28;
$t69 = __loadI64($l4 + 264);
$t70 = ($t69 === 0);
if ($t70) { break 19; }
$t71 = __loadI6432U($l4 + 248);
F70::run($t71);
break 19;
} while (false);
$t72 = F720::run(288, 1, 467938595);
$l7 = $t72;
$l14 = ($l7 & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, $l14, 8, 288);
$l5 = ($l14 + 144) & 0xFFFFFFFF;
$l3 = 112;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t73 = ($l3 !== 0);
if ($t73) { break 1; }
$l5 = ($l14 + 256) & 0xFFFFFFFF;
$l3 = 24;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t74 = ($l3 === 0);
if ($t74) { break 2; }
__storeI328($l5, 7);
$l3 = __add64($l3, -1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1275::run(($l4 + 120) & 0xFFFFFFFF, $l14, 288, 288);
F70::run($l7 & 4294967295);
$t75 = __loadI64($l4 + 144);
__storeI64($l4 + 240, $t75);
$t76 = __loadI64($l4 + 136);
__storeI64($l4 + 232, $t76);
$t77 = __loadI64($l4 + 128);
__storeI64($l4 + 224, $t77);
$t78 = __loadI64($l4 + 120);
__storeI64($l4 + 216, $t78);
$t79 = F720::run(32, 1, 467938595);
$l3 = $t79;
$l5 = ($l3 & 0xFFFFFFFF);
__storeI64($l5 + 24, 361700864190383365);
__storeI64($l5 + 16, 361700864190383365);
__storeI64($l5 + 8, 361700864190383365);
__storeI64($l5, 361700864190383365);
F1275::run(($l4 + 88) & 0xFFFFFFFF, $l5, 32, 32);
F70::run($l3 & 4294967295);
$t80 = __loadI64($l4 + 112);
__storeI64($l4 + 208, $t80);
$t81 = __loadI64($l4 + 104);
__storeI64($l4 + 200, $t81);
$t82 = __loadI64($l4 + 96);
__storeI64($l4 + 192, $t82);
$t83 = __loadI64($l4 + 88);
__storeI64($l4 + 184, $t83);
break 12;
} while (false);
__storeI328($l5, 9);
$l3 = __add64($l3, -1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F41::run(233969297, 215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(233969297, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(233969297, 148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(233969297, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(233969297, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(233969297, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(233969297, 95);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t84 = __loadI64($l4 + 264);
$l7 = $t84;
$t85 = __loadI64($l4 + 256);
$l3 = $t85;
$t86 = __loadI32($l4 + 252);
$l13 = $t86;
$t87 = __loadI32($l4 + 248);
$l14 = $t87;
break 11;
} while (false);
__storeI32($l4 + 144, 1);
__storeI32($l4 + 112, 1);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 216, 0);
__storeI64($l4 + 224, 0);
__storeI64($l4 + 232, 0);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 96, 0);
__storeI64($l4 + 104, 0);
__storeI64($l4 + 184, 0);
__storeI64($l4 + 192, 0);
__storeI64($l4 + 200, 0);
$t88 = __loadI64($l4 + 144);
__storeI64($l4 + 240, $t88);
$t89 = __loadI64($l4 + 112);
__storeI64($l4 + 208, $t89);
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 5);
do {
$t90 = __loadI328U($l4 + 56);
$t91 = ($t90 === 0);
if ($t91) { break 1; }
$t92 = __loadI64($l4 + 80);
$l7 = $t92;
$t93 = __loadI64($l4 + 72);
$l3 = $t93;
$t94 = __loadI32($l4 + 68);
$l13 = $t94;
$t95 = __loadI32($l4 + 64);
$l14 = $t95;
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
$t96 = __loadI64($l4 + 264);
$t97 = ($t96 === 0);
if ($t97) { break 10; }
$t98 = __loadI6432U($l4 + 248);
F70::run($t98);
break 10;
} while (false);
do {
$t99 = __loadI32($l4 + 64);
$l5 = $t99;
$l21 = ($l5 + 257) & 0xFFFFFFFF;
$t100 = ($l21 < $l5);
if ($t100) { break 1; }
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 5);
do {
$t101 = __loadI328U($l4 + 56);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
$t103 = __loadI64($l4 + 80);
$l7 = $t103;
$t104 = __loadI64($l4 + 72);
$l3 = $t104;
$t105 = __loadI32($l4 + 68);
$l13 = $t105;
$t106 = __loadI32($l4 + 64);
$l14 = $t106;
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
$t107 = __loadI64($l4 + 264);
$t108 = ($t107 === 0);
if ($t108) { break 11; }
$t109 = __loadI6432U($l4 + 248);
F70::run($t109);
break 11;
} while (false);
do {
$t110 = __loadI32($l4 + 64);
$l5 = ($t110 + 1) & 0xFFFFFFFF;
$t111 = ($l5 === 0);
if ($t111) { break 1; }
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 4);
do {
do {
do {
do {
$t112 = __loadI328U($l4 + 56);
$t113 = $t112;
if ($t113) { break 1; }
$t114 = __loadI32($l4 + 64);
$l20 = $t114;
$l14 = ($l20 + 4) & 0xFFFFFFFF;
$t115 = ($l14 < $l20);
if ($t115) { break 4; }
$l19 = $l21;
$l18 = $l5;
$t116 = F721::run(19, 1, 467938595);
$l15 = $t116;
$l20 = ($l15 & 0xFFFFFFFF);
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t117 = ($l14 === $l5);
if ($t117) { break 4; }
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 3);
$t118 = __loadI328U($l4 + 56);
$t119 = $t118;
if ($t119) { break 3; }
$t120 = __loadI328U(((((($l5 < 18)) ? $l5 : 18) + 387518) & 0xFFFFFFFF));
$t121 = __loadI32($l4 + 64);
__storeI328((($l20 + $t120) & 0xFFFFFFFF), $t121);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t122 = __loadI64($l4 + 80);
$l7 = $t122;
$t123 = __loadI64($l4 + 72);
$l3 = $t123;
$t124 = __loadI32($l4 + 68);
$l13 = $t124;
$t125 = __loadI32($l4 + 64);
$l14 = $t125;
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
$t126 = __loadI64($l4 + 264);
$t127 = ($t126 === 0);
if ($t127) { break 14; }
$t128 = __loadI6432U($l4 + 248);
F70::run($t128);
break 14;
} while (false);
$t129 = __loadI64($l4 + 80);
$l7 = $t129;
$t130 = __loadI64($l4 + 72);
$l3 = $t130;
$t131 = __loadI32($l4 + 68);
$l13 = $t131;
$t132 = __loadI32($l4 + 64);
$l14 = $t132;
F70::run($l15 & 4294967295);
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
$t133 = __loadI64($l4 + 264);
$t134 = ($t133 === 0);
if ($t134) { break 12; }
$t135 = __loadI6432U($l4 + 248);
F70::run($t135);
break 12;
} while (false);
F1275::run(($l4 + 152) & 0xFFFFFFFF, $l20, 19, 19);
F70::run($l15 & 4294967295);
do {
do {
$l16 = __add64($l18, $l19);
$l22 = (int)(($l16 === 0));
$t136 = ($l22 === 0);
if ($t136) { break 1; }
$l20 = 0;
$l23 = 437376;
break 2;
} while (false);
$t137 = F721::run($l16, 1, 467938595);
$l23 = ($t137 & 0xFFFFFFFF);
$l20 = $l23;
} while (false);
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t138 = !__ltu64($l15, $l16);
if ($t138) { break 1; }
F1277::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, ($l4 + 152) & 0xFFFFFFFF);
do {
do {
$t139 = __loadI328U($l4 + 56);
$t140 = $t139;
if ($t140) { break 1; }
$t141 = __loadI32($l4 + 64);
$l5 = $t141;
$t142 = ($l5 >= 16);
if ($t142) { break 2; }
__storeI328((($l20 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l15 = __add64($l15, 1);
continue 7;
} while (false);
$t143 = __loadI64($l4 + 80);
$l7 = $t143;
$t144 = __loadI64($l4 + 72);
$l3 = $t144;
$t145 = __loadI32($l4 + 68);
$l13 = $t145;
$t146 = __loadI32($l4 + 64);
$l14 = $t146;
F70::run($l20);
F1276::run(($l4 + 152) & 0xFFFFFFFF);
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
$t147 = __loadI64($l4 + 264);
$t148 = ($t147 === 0);
if ($t148) { break 17; }
$t149 = __loadI6432U($l4 + 248);
F70::run($t149);
break 17;
} while (false);
do {
do {
do {
do {
do {
$t150 = ($l5 + 4294967280) & 0xFFFFFFFF;
if ($t150 === 0) { break 1; } elseif ($t150 === 1) { break 2; } elseif ($t150 === 2) { break 5; } else { break 3; }
} while (false);
do {
$t151 = ($l15 !== 0);
if ($t151) { break 1; }
F70::run($l20);
F1276::run(($l4 + 152) & 0xFFFFFFFF);
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
do {
$t152 = __loadI64($l4 + 264);
$t153 = (((int)(($t152 === 0))) === 0);
if ($t153) { break 1; }
$l7 = 0;
$l14 = 265094;
break 20;
} while (false);
$t154 = __loadI6432U($l4 + 248);
F70::run($t154);
$l3 = 34;
$l13 = 0;
$l14 = 265094;
break 17;
} while (false);
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 2);
do {
$t155 = __loadI328U($l4 + 56);
$t156 = $t155;
if ($t156) { break 1; }
$t157 = __loadI32($l4 + 64);
$l5 = $t157;
$l13 = ($l5 + 3) & 0xFFFFFFFF;
$t158 = ($l13 < $l5);
if ($t158) { break 7; }
$l5 = ($l20 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t159 = __loadI328U((($l5 + 4294967295) & 0xFFFFFFFF));
$l14 = $t159;
$l17 = $l13;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l15, $l3);
$t160 = !__ltu64($l3, $l17);
if ($t160) { break 5; }
$t161 = !__ltu64($l7, $l16);
if ($t161) { break 5; }
__storeI328($l5, $l14);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$t162 = __loadI64($l4 + 80);
$l7 = $t162;
$t163 = __loadI64($l4 + 72);
$l3 = $t163;
$t164 = __loadI32($l4 + 68);
$l13 = $t164;
$t165 = __loadI32($l4 + 64);
$l14 = $t165;
F70::run($l20);
F1276::run(($l4 + 152) & 0xFFFFFFFF);
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
$t166 = __loadI64($l4 + 264);
$t167 = ($t166 === 0);
if ($t167) { break 20; }
$t168 = __loadI6432U($l4 + 248);
F70::run($t168);
break 20;
} while (false);
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 3);
do {
$t169 = __loadI328U($l4 + 56);
$t170 = $t169;
if ($t170) { break 1; }
$t171 = __loadI32($l4 + 64);
$l5 = $t171;
$l14 = ($l5 + 3) & 0xFFFFFFFF;
$t172 = ($l14 < $l5);
if ($t172) { break 7; }
$l3 = __add64($l15, $l14);
$l15 = (__ltu64($l3, $l16)) ? $l3 : $l16;
continue 9;
} while (false);
$t173 = __loadI64($l4 + 80);
$l7 = $t173;
$t174 = __loadI64($l4 + 72);
$l3 = $t174;
$t175 = __loadI32($l4 + 68);
$l13 = $t175;
$t176 = __loadI32($l4 + 64);
$l14 = $t176;
F70::run($l20);
F1276::run(($l4 + 152) & 0xFFFFFFFF);
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
$t177 = __loadI64($l4 + 264);
$t178 = ($t177 === 0);
if ($t178) { break 19; }
$t179 = __loadI6432U($l4 + 248);
F70::run($t179);
break 19;
} while (false);
F70::run($l20);
F1276::run(($l4 + 152) & 0xFFFFFFFF);
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
do {
$t180 = __loadI64($l4 + 264);
$t181 = (((int)(($t180 === 0))) === 0);
if ($t181) { break 1; }
$l7 = 0;
$l14 = 268114;
break 17;
} while (false);
$t182 = __loadI6432U($l4 + 248);
F70::run($t182);
$l3 = 34;
$l13 = 0;
$l14 = 268114;
break 14;
} while (false);
$l15 = $l7;
continue 6;
} while (false);
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, 7);
$t183 = __loadI328U($l4 + 56);
$t184 = ($t183 === 0);
if ($t184) { break 4; }
$t185 = __loadI64($l4 + 80);
$l7 = $t185;
$t186 = __loadI64($l4 + 72);
$l3 = $t186;
$t187 = __loadI32($l4 + 68);
$l13 = $t187;
$t188 = __loadI32($l4 + 64);
$l14 = $t188;
F70::run($l20);
F1276::run(($l4 + 152) & 0xFFFFFFFF);
F1276::run(($l4 + 88) & 0xFFFFFFFF);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
$t189 = __loadI64($l4 + 264);
$t190 = ($t189 === 0);
if ($t190) { break 16; }
$t191 = __loadI6432U($l4 + 248);
F70::run($t191);
break 16;
} while (false);
F1276::run(($l4 + 152) & 0xFFFFFFFF);
F1275::run(($l4 + 216) & 0xFFFFFFFF, $l23, $l16, $l19);
F1276::run(($l4 + 120) & 0xFFFFFFFF);
F1275::run(($l4 + 56) & 0xFFFFFFFF, ($l23 + $l21) & 0xFFFFFFFF, $l18, $l18);
do {
$t192 = $l22;
if ($t192) { break 1; }
F70::run($l20);
} while (false);
F1276::run(($l4 + 88) & 0xFFFFFFFF);
$t193 = __loadI64($l4 + 80);
__storeI64($l4 + 208, $t193);
$t194 = __loadI64($l4 + 72);
__storeI64($l4 + 200, $t194);
$t195 = __loadI64($l4 + 64);
__storeI64($l4 + 192, $t195);
$t196 = __loadI64($l4 + 56);
__storeI64($l4 + 184, $t196);
break 8;
} while (false);
F38::run(233969297, 394);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(233969297, 443);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t197 = __loadI32($l4 + 64);
$l5 = $t197;
$l14 = ($l5 + 11) & 0xFFFFFFFF;
$t198 = ($l14 < $l5);
if ($t198) { break 1; }
$l3 = __add64($l15, $l14);
$l15 = (__ltu64($l3, $l16)) ? $l3 : $l16;
continue 2;
} while (false);
break;
}
F38::run(233969297, 468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(233969297, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(233969297, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(233969297, 292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t199 = __loadI64($l4 + 264);
$l17 = $t199;
$t200 = __loadI64($l4 + 256);
$l3 = $t200;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F1277::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, ($l4 + 216) & 0xFFFFFFFF);
do {
do {
do {
$t201 = __loadI328U($l4 + 56);
$t202 = $t201;
if ($t202) { break 1; }
$t203 = __loadI32($l4 + 64);
$l5 = $t203;
$t204 = ($l5 >= 256);
if ($t204) { break 3; }
$t205 = __ltu64($l3, $l8);
if ($t205) { break 2; }
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$t206 = __loadI64($l4 + 264);
$t207 = ($t206 === 0);
if ($t207) { break 11; }
$t208 = __loadI6432U($l4 + 248);
F70::run($t208);
break 9;
} while (false);
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
$t209 = __loadI32($l4 + 64);
$l14 = $t209;
$t210 = __loadI32($l4 + 68);
$l13 = $t210;
$t211 = __loadI64($l4 + 72);
$l3 = $t211;
$t212 = __loadI64($l4 + 80);
$l7 = $t212;
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$t213 = __loadI64($l4 + 264);
$t214 = ($t213 === 0);
if ($t214) { break 13; }
$t215 = __loadI6432U($l4 + 248);
F70::run($t215);
break 13;
} while (false);
$t216 = __loadI32($l4 + 248);
$l14 = $t216;
do {
$t217 = __ltu64($l3, $l17);
if ($t217) { break 1; }
F68::run(($l4 + 24) & 0xFFFFFFFF, $l14, $l3, $l17, 1, 467938595);
__storeI64($l4 + 248, 0);
$t218 = __loadI32($l4 + 24);
$l14 = $t218;
__storeI32($l4 + 248, $l14);
$t219 = __loadI64($l4 + 32);
$l17 = $t219;
} while (false);
__storeI328((($l14 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l3 = __add64($l3, 1);
continue 2;
} while (false);
$t220 = ($l5 === 256);
if ($t220) { break 4; }
do {
$l14 = ($l5 + 4294967039) & 0xFFFFFFFF;
$t221 = ($l14 < 29);
if ($t221) { break 1; }
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
do {
$t222 = __loadI64($l4 + 264);
$t223 = (((int)(($t222 === 0))) === 0);
if ($t223) { break 1; }
$l7 = 0;
$l14 = 268149;
$l13 = 0;
$l3 = 29;
break 13;
} while (false);
$t224 = __loadI6432U($l4 + 248);
F70::run($t224);
$l3 = 29;
$l13 = 0;
$l14 = 268149;
break 8;
} while (false);
do {
do {
$t225 = ($l14 > 28);
if ($t225) { break 1; }
$l20 = 0;
$t226 = ((1 << ($l14 & 31)) & 0xFFFFFFFF) & 268435711;
if ($t226) { break 2; }
} while (false);
$l20 = (($l5 + 4294967035) & 0xFFFFFFFF) >> (2 & 31);
} while (false);
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, $l20);
do {
do {
do {
do {
do {
$t227 = __loadI328U($l4 + 56);
$t228 = $t227;
if ($t228) { break 1; }
$t229 = __loadI3216U((((($l14 << (1 & 31)) & 0xFFFFFFFF) + 384100) & 0xFFFFFFFF));
$l5 = $t229;
$t230 = __loadI32($l4 + 64);
$l14 = ($l5 + $t230) & 0xFFFFFFFF;
$t231 = ($l14 < $l5);
if ($t231) { break 5; }
F1277::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, ($l4 + 184) & 0xFFFFFFFF);
$t232 = __loadI328U($l4 + 56);
$t233 = $t232;
if ($t233) { break 2; }
$t234 = __loadI32($l4 + 64);
$l5 = $t234;
$t235 = ($l5 <= 29);
if ($t235) { break 4; }
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$t236 = __loadI64($l4 + 264);
$t237 = (((int)(($t236 === 0))) === 0);
if ($t237) { break 3; }
$l7 = 0;
$l14 = 268179;
$l13 = 0;
$l3 = 31;
break 16;
} while (false);
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
$t238 = __loadI32($l4 + 64);
$l14 = $t238;
$t239 = __loadI32($l4 + 68);
$l13 = $t239;
$t240 = __loadI64($l4 + 72);
$l3 = $t240;
$t241 = __loadI64($l4 + 80);
$l7 = $t241;
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$t242 = __loadI64($l4 + 264);
$t243 = ($t242 === 0);
if ($t243) { break 15; }
$t244 = __loadI6432U($l4 + 248);
F70::run($t244);
break 15;
} while (false);
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
$t245 = __loadI32($l4 + 64);
$l14 = $t245;
$t246 = __loadI32($l4 + 68);
$l13 = $t246;
$t247 = __loadI64($l4 + 72);
$l3 = $t247;
$t248 = __loadI64($l4 + 80);
$l7 = $t248;
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$t249 = __loadI64($l4 + 264);
$t250 = ($t249 === 0);
if ($t250) { break 14; }
$t251 = __loadI6432U($l4 + 248);
F70::run($t251);
break 14;
} while (false);
$t252 = __loadI6432U($l4 + 248);
F70::run($t252);
$l3 = 31;
$l13 = 0;
$l14 = 268179;
break 9;
} while (false);
F219::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, $l10, $l6, (($l5 < 4)) ? 0 : ((($l5 + 4294967294) & 0xFFFFFFFF) >> (1 & 31)));
do {
do {
do {
$t253 = __loadI328U($l4 + 56);
$t254 = $t253;
if ($t254) { break 1; }
$t255 = __loadI3216U((((($l5 << (1 & 31)) & 0xFFFFFFFF) + 387538) & 0xFFFFFFFF));
$l20 = $t255;
$t256 = __loadI32($l4 + 64);
$l5 = ($l20 + $t256) & 0xFFFFFFFF;
$t257 = ($l5 < $l20);
if ($t257) { break 6; }
do {
$t258 = ($l5 === 0);
if ($t258) { break 1; }
$l15 = $l5;
$t259 = !__ltu64($l3, $l15);
if ($t259) { break 4; }
} while (false);
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$t260 = __loadI64($l4 + 264);
$t261 = (((int)(($t260 === 0))) === 0);
if ($t261) { break 2; }
$l7 = 0;
$l14 = 265943;
$l13 = 0;
$l3 = 36;
break 15;
} while (false);
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
$t262 = __loadI32($l4 + 64);
$l14 = $t262;
$t263 = __loadI32($l4 + 68);
$l13 = $t263;
$t264 = __loadI64($l4 + 72);
$l3 = $t264;
$t265 = __loadI64($l4 + 80);
$l7 = $t265;
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$t266 = __loadI64($l4 + 264);
$t267 = ($t266 === 0);
if ($t267) { break 14; }
$t268 = __loadI6432U($l4 + 248);
F70::run($t268);
break 14;
} while (false);
$t269 = __loadI6432U($l4 + 248);
F70::run($t269);
$l3 = 36;
$l13 = 0;
$l14 = 265943;
break 9;
} while (false);
do {
do {
$l7 = $l14;
$t270 = __ltu64($l8, $l7);
if ($t270) { break 1; }
$t271 = !__ltu64((__sub64($l8, $l7)), $l3);
if ($t271) { break 2; }
} while (false);
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$t272 = __loadI64($l4 + 264);
$t273 = ($t272 === 0);
if ($t273) { break 10; }
$t274 = __loadI6432U($l4 + 248);
F70::run($t274);
break 8;
} while (false);
$l16 = __sub64(0, $l15);
$l13 = (0 - $l5) & 0xFFFFFFFF;
$l5 = ($l3 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = __add64($l16, $l3);
$t275 = ($l7 === 0);
if ($t275) { continue 3; }
$t276 = !__ltu64($l15, $l3);
if ($t276) { break 5; }
$t277 = __loadI32($l4 + 248);
$l14 = $t277;
$t278 = __loadI328U((((($l14 + $l13) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF));
$l20 = $t278;
do {
$t279 = __ltu64($l3, $l17);
if ($t279) { break 1; }
F68::run(($l4 + 40) & 0xFFFFFFFF, $l14, $l3, $l17, 1, 467938595);
__storeI64($l4 + 248, 0);
$t280 = __loadI32($l4 + 40);
$l14 = $t280;
__storeI32($l4 + 248, $l14);
$t281 = __loadI64($l4 + 48);
$l17 = $t281;
} while (false);
__storeI328((($l14 + $l5) & 0xFFFFFFFF), $l20);
$l7 = __add64($l7, -1);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
break;
}
F38::run(233969297, 565);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(233969297, 593);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(233969297, 635);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 264, $l17);
__storeI64($l4 + 256, $l3);
F1276::run(($l4 + 184) & 0xFFFFFFFF);
F1276::run(($l4 + 216) & 0xFFFFFFFF);
$l11 = $l12;
continue 1;
}
} while (false);
$l3 = 35;
$l13 = 0;
$l14 = 269723;
} while (false);
$l7 = 0;
break 4;
} while (false);
$l7 = 0;
$l14 = 269723;
break 2;
} while (false);
$l13 = 0;
$l3 = 34;
break 2;
} while (false);
$l13 = 0;
$l3 = 35;
} while (false);
$t282 = $l11;
if ($t282) { break 2; }
} while (false);
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, $l13);
__storeI32($l0 + 8, $l14);
__storeI328($l0, 1);
break 2;
} while (false);
$t283 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l5 = $t283;
do {
$t284 = F1278::run((($l3 === 0)) ? 437376 : $l14, $l3);
$t285 = ($t284 === (((($l5 ^ (__rotl32($l5, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l5, 32 - (8 & 31)))));
if ($t285) { break 1; }
do {
$t286 = ($l7 === 0);
if ($t286) { break 1; }
F70::run($l14);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 31);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 269194);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l0 + 24, $l7);
__storeI64($l0 + 16, $l3);
__storeI32($l0 + 12, $l13);
__storeI32($l0 + 8, $l14);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 304) & 0xFFFFFFFF;
}
}
