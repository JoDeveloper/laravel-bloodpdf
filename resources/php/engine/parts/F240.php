<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F240 {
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
$l4 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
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
$l5 = $l1 & 65535;
$t0 = ($l5 === 65535);
if ($t0) { break 1; }
$t1 = $l5;
if ($t1) { break 2; }
__storeI328($l0 + 1382, 1);
$l5 = 0;
$t2 = __loadI328U($l0 + 1376);
$t3 = ($t2 === 0);
if ($t3) { break 14; }
do {
do {
$t4 = F183::run($l0, 65533);
$l6 = $t4;
$t5 = (($l6 & 65535) === 0);
if ($t5) { break 1; }
F1301::run(($l4 + 144) & 0xFFFFFFFF, $l0, $l6);
$t6 = __loadI64($l4 + 152);
$l7 = $t6;
do {
$t7 = __loadI64($l4 + 160);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI6432U($l4 + 144);
F70::run($t9);
} while (false);
$t10 = ($l7 === 0);
if ($t10) { break 2; }
} while (false);
do {
$t11 = F183::run($l0, 63);
$l6 = $t11;
$t12 = (($l6 & 65535) === 0);
if ($t12) { break 1; }
F1301::run(($l4 + 120) & 0xFFFFFFFF, $l0, $l6);
$t13 = __loadI64($l4 + 128);
$l7 = $t13;
do {
$t14 = __loadI64($l4 + 136);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI6432U($l4 + 120);
F70::run($t16);
} while (false);
$t17 = ($l7 === 0);
if ($t17) { break 2; }
} while (false);
$l6 = 65535;
$t18 = F183::run($l0, 32);
$l8 = $t18;
$t19 = (($l8 & 65535) === 0);
if ($t19) { break 1; }
F1301::run(($l4 + 96) & 0xFFFFFFFF, $l0, $l8);
$t20 = __loadI64($l4 + 104);
$l7 = $t20;
do {
$t21 = __loadI64($l4 + 112);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$t23 = __loadI6432U($l4 + 96);
F70::run($t23);
} while (false);
$l6 = (($l7 === 0)) ? $l8 : 4294967295;
} while (false);
$l8 = 63;
do {
$t24 = ((($l2 + 1) & 0xFFFFFFFF) < 2);
if ($t24) { break 1; }
$t25 = ((($l2 + 4294901762) & 0xFFFFFFFF) < 2);
if ($t25) { break 1; }
$t26 = ($l2 === 65279);
if ($t26) { break 1; }
$l8 = $l2;
} while (false);
$t27 = F1302::run($l0, $l6, $l8, $l3);
$l6 = $t27;
$t28 = (($l6 & 65535) === 0);
if ($t28) { break 14; }
$t29 = __loadI64($l0 + 1152);
$l7 = $t29;
$t30 = !__ltu64(($l6 & 65535), $l7);
if ($t30) { break 3; }
$t31 = __loadI32($l0 + 1144);
$l5 = $t31;
$l9 = $l6 & 65535;
$t32 = __loadI328U((($l5 + $l9) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 13; }
do {
$t34 = __loadI64($l0 + 1160);
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
__storeI64($l4 + 312, 0);
__storeI64($l4 + 328, 0);
__storeI64($l4 + 320, $l7);
__storeI32($l4 + 312, $l5);
F1143::run(($l4 + 312) & 0xFFFFFFFF, $l7, $l7, 3693084755);
$t36 = __loadI32($l4 + 312);
$l5 = $t36;
__storeI32($l0 + 1144, $l5);
$t37 = __loadI64($l4 + 320);
__storeI64($l0 + 1152, $t37);
$t38 = __loadI64($l4 + 328);
__storeI64($l0 + 1160, $t38);
} while (false);
__storeI328((($l5 + $l9) & 0xFFFFFFFF), 1);
$t39 = __loadI32($l0 + 1096);
$l5 = $t39;
do {
$t40 = __loadI64($l0 + 1104);
$l7 = $t40;
$t41 = __loadI64($l0 + 1112);
$l10 = $t41;
$t42 = __ltu64($l7, $l10);
if ($t42) { break 1; }
F68::run(($l4 + 80) & 0xFFFFFFFF, $l5, $l7, $l10, 8, 3693084755);
$t43 = __loadI32($l4 + 80);
$l5 = $t43;
$t44 = __loadI64($l4 + 88);
$l10 = $t44;
__storeI64($l0 + 1096, 0);
__storeI64($l0 + 1112, $l10);
__storeI32($l0 + 1096, $l5);
} while (false);
$l5 = ($l5 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l5 + 4, $l6);
__storeI32($l5, $l8);
__storeI64($l0 + 1104, __add64($l7, 1));
break 13;
} while (false);
$t45 = F1302::run($l0, 65535, $l2, $l3);
$l11 = $t45;
break 8;
} while (false);
$l10 = $l1 & 65535;
do {
$t46 = __loadI64($l0 + 1200);
$l7 = $t46;
$t47 = ($l7 !== 0);
if ($t47) { break 1; }
do {
$t48 = __loadI3216U($l0 + 696);
$l5 = $t48;
$t49 = ($l5 < 4097);
if ($t49) { break 1; }
$l6 = $l1 & 65535;
break 4;
} while (false);
do {
do {
$t50 = $l5;
if ($t50) { break 1; }
$l5 = 0;
$l7 = 0;
break 2;
} while (false);
$l7 = $l5;
$t51 = F721::run($l7, 2, 3693084755);
$l5 = ($t51 & 0xFFFFFFFF);
} while (false);
do {
$t52 = __loadI64($l0 + 1208);
$t53 = ($t52 === 0);
if ($t53) { break 1; }
$t54 = __loadI6432U($l0 + 1192);
F70::run($t54);
} while (false);
__storeI64($l0 + 1208, $l7);
__storeI64($l0 + 1200, $l7);
__storeI32($l0 + 1196, 0);
__storeI32($l0 + 1192, $l5);
} while (false);
$l6 = $l1 & 65535;
$t55 = !__ltu64($l10, $l7);
if ($t55) { break 2; }
$t56 = __loadI32($l0 + 1192);
$t57 = __loadI3216U((($t56 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t57;
$t58 = $l11;
if ($t58) { break 3; }
break 4;
} while (false);
F41::run(1846542377, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F582::run(($l4 + 64) & 0xFFFFFFFF, ($l0 + 712) & 0xFFFFFFFF, $l6);
$l5 = 0;
$t59 = __loadI64($l4 + 64);
$l7 = $t59;
$l8 = ((($l7 & 255) === 1)) ? ((((__shru64($l7, 16)) & 0xFFFFFFFF)) | 1) : 0;
$t60 = (($l8 & 1) === 0);
if ($t60) { break 2; }
$l11 = $l8 >> (16 & 31);
$t61 = ($l11 === 0);
if ($t61) { break 7; }
} while (false);
$t62 = (($l3 & 65535) !== 65535);
if ($t62) { break 2; }
$t63 = __loadI64($l0 + 1008);
$l10 = $t63;
$l7 = $l11;
$t64 = __ltu64($l7, $l10);
if ($t64) { break 3; }
F41::run(1846542377, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l0 + 712) & 0xFFFFFFFF;
$t65 = F1303::run($l0, $l1, 65535, ((($l3 & 65535) === 65535)) ? $l2 : 4294967295);
$l11 = $t65;
F584::run($l9, $l6, $l11 & 65535);
do {
$t66 = __loadI64($l0 + 1200);
$l7 = $t66;
$t67 = !__ltu64($l10, $l7);
if ($t67) { break 1; }
$t68 = __loadI32($l0 + 1192);
$l5 = $t68;
do {
$t69 = __loadI64($l0 + 1208);
$t70 = ($t69 !== 0);
if ($t70) { break 1; }
__storeI64($l4 + 264, 0);
__storeI64($l4 + 280, 0);
__storeI64($l4 + 272, $l7);
__storeI32($l4 + 264, $l5);
F1145::run(($l4 + 264) & 0xFFFFFFFF, $l7, $l7, 3693084755);
$t71 = __loadI32($l4 + 264);
$l5 = $t71;
__storeI32($l0 + 1192, $l5);
$t72 = __loadI64($l4 + 272);
__storeI64($l0 + 1200, $t72);
$t73 = __loadI64($l4 + 280);
__storeI64($l0 + 1208, $t73);
} while (false);
__storeI3216((($l5 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
} while (false);
F68::run(($l4 + 48) & 0xFFFFFFFF, 0, 0, 0, 2, 3693084755);
$t74 = __loadI64($l4 + 56);
$l12 = $t74;
$t75 = __loadI32($l4 + 48);
$l13 = $t75;
__storeI3216($l13, $l1);
$l14 = 0;
$l15 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t76 = !__ltu64($l14, $l15);
if ($t76) { break 1; }
$t77 = __loadI3216U((($l13 + (((($l14 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
F1301::run(($l4 + 168) & 0xFFFFFFFF, $l0, $t77);
$l14 = __add64($l14, 1);
$l7 = 0;
$t78 = __loadI64($l4 + 176);
$l10 = $t78;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = __loadI32($l4 + 168);
$l16 = $t79;
$l5 = ($l16 + (((($l7 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t80 = __loadI3216U($l0 + 696);
$l17 = $t80 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = ($l10 === $l7);
if ($t81) { break 4; }
$l7 = __add64($l7, 1);
$t82 = __loadI3216U($l5);
$l6 = $t82;
$l18 = $l6;
$l8 = ($l5 + 2) & 0xFFFFFFFF;
$l5 = $l8;
$t83 = F557::run($l9, $l6);
$t84 = $t83 & 1;
if ($t84) { continue 1; }
$l5 = $l8;
$t85 = ($l6 >= $l17);
if ($t85) { continue 1; }
break;
}
$t86 = F1303::run($l0, $l6, 65535, 4294967295);
$l5 = $t86;
F584::run($l9, $l6, $l5 & 65535);
do {
$t87 = __loadI64($l0 + 1200);
$l19 = $t87;
$t88 = !__ltu64($l18, $l19);
if ($t88) { break 1; }
$t89 = __loadI32($l0 + 1192);
$l8 = $t89;
do {
$t90 = __loadI64($l0 + 1208);
$t91 = ($t90 !== 0);
if ($t91) { break 1; }
__storeI64($l4 + 240, 0);
__storeI64($l4 + 256, 0);
__storeI64($l4 + 248, $l19);
__storeI32($l4 + 240, $l8);
F1145::run(($l4 + 240) & 0xFFFFFFFF, $l19, $l19, 3693084755);
$t92 = __loadI32($l4 + 240);
$l8 = $t92;
__storeI32($l0 + 1192, $l8);
$t93 = __loadI64($l4 + 248);
__storeI64($l0 + 1200, $t93);
$t94 = __loadI64($l4 + 256);
__storeI64($l0 + 1208, $t94);
} while (false);
__storeI3216((($l8 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l5);
} while (false);
do {
$t95 = __ltu64($l15, $l12);
if ($t95) { break 1; }
$t96 = ($l15 === -1);
if ($t96) { break 6; }
F68::run($l4, $l13, $l15, $l12, 2, 3693084755);
$t97 = __loadI32($l4);
$l13 = $t97;
$t98 = __loadI64($l4 + 8);
$l12 = $t98;
} while (false);
__storeI3216((($l13 + (((($l15 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
$l15 = __add64($l15, 1);
continue 1;
}
} while (false);
do {
$t99 = ($l12 === 0);
if ($t99) { break 1; }
F70::run($l13);
} while (false);
$t100 = (($l3 & 65535) === 65535);
if ($t100) { break 6; }
break 4;
} while (false);
$t101 = __loadI64($l4 + 184);
$t102 = ($t101 === 0);
if ($t102) { continue 1; }
F70::run($l16);
continue 1;
}
} while (false);
F44::run(1846542377, 396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t103 = F1302::run($l0, $l1, $l2, $l3);
$l11 = $t103;
break 2;
} while (false);
$t104 = __loadI32($l0 + 1000);
$l6 = $t104;
$t105 = __loadI32((($l6 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t105;
$t106 = ($l5 === $l2);
if ($t106) { break 2; }
do {
$t107 = ($l5 !== 4294967295);
if ($t107) { break 1; }
do {
$t108 = ((($l2 + 4294840320) & 0xFFFFFFFF) >= 2816);
if ($t108) { break 1; }
__storeI328($l0 + 1374, 1);
} while (false);
do {
$t109 = __loadI64($l0 + 1016);
$t110 = ($t109 !== 0);
if ($t110) { break 1; }
__storeI64($l4 + 288, 0);
__storeI64($l4 + 304, 0);
__storeI64($l4 + 296, $l10);
__storeI32($l4 + 288, $l6);
F169::run(($l4 + 288) & 0xFFFFFFFF, $l10, $l10, 3693084755);
$t111 = __loadI32($l4 + 288);
$l6 = $t111;
__storeI32($l0 + 1000, $l6);
$t112 = __loadI64($l4 + 296);
__storeI64($l0 + 1008, $t112);
$t113 = __loadI64($l4 + 304);
__storeI64($l0 + 1016, $t113);
} while (false);
__storeI32((($l6 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l2);
break 3;
} while (false);
$t114 = F1302::run($l0, $l1, $l2, 65535);
$l11 = $t114;
} while (false);
do {
$t115 = $l11 & 65535;
if ($t115) { break 1; }
$l5 = 0;
break 3;
} while (false);
$l7 = $l11 & 65535;
} while (false);
$t116 = __loadI64($l0 + 1152);
$l10 = $t116;
$t117 = !__ltu64($l7, $l10);
if ($t117) { break 2; }
do {
$t118 = __loadI32($l0 + 1144);
$l5 = $t118;
$l6 = $l11 & 65535;
$t119 = __loadI328U((($l5 + $l6) & 0xFFFFFFFF));
$t120 = $t119;
if ($t120) { break 1; }
do {
$t121 = ((($l2 + 1) & 0xFFFFFFFF) < 2);
if ($t121) { break 1; }
$t122 = ((($l2 + 4294901762) & 0xFFFFFFFF) < 2);
if ($t122) { break 1; }
$t123 = ($l2 === 57344);
if ($t123) { break 1; }
$t124 = ($l2 === 65279);
if ($t124) { break 1; }
do {
$t125 = __loadI64($l0 + 1160);
$t126 = ($t125 !== 0);
if ($t126) { break 1; }
__storeI64($l4 + 216, 0);
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, $l10);
__storeI32($l4 + 216, $l5);
F1143::run(($l4 + 216) & 0xFFFFFFFF, $l10, $l10, 3693084755);
$t127 = __loadI32($l4 + 216);
$l5 = $t127;
__storeI32($l0 + 1144, $l5);
$t128 = __loadI64($l4 + 224);
__storeI64($l0 + 1152, $t128);
$t129 = __loadI64($l4 + 232);
__storeI64($l0 + 1160, $t129);
} while (false);
__storeI328((($l5 + $l6) & 0xFFFFFFFF), 1);
$t130 = __loadI32($l0 + 1096);
$l5 = $t130;
do {
$t131 = __loadI64($l0 + 1104);
$l7 = $t131;
$t132 = __loadI64($l0 + 1112);
$l10 = $t132;
$t133 = __ltu64($l7, $l10);
if ($t133) { break 1; }
F68::run(($l4 + 16) & 0xFFFFFFFF, $l5, $l7, $l10, 8, 3693084755);
$t134 = __loadI32($l4 + 16);
$l5 = $t134;
$t135 = __loadI64($l4 + 24);
$l10 = $t135;
__storeI64($l0 + 1096, 0);
__storeI64($l0 + 1112, $l10);
__storeI32($l0 + 1096, $l5);
} while (false);
$l5 = ($l5 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l5 + 4, $l11);
__storeI32($l5, $l2);
__storeI64($l0 + 1104, __add64($l7, 1));
break 2;
} while (false);
$t136 = __loadI328U($l0 + 1377);
$t137 = ($t136 !== 1);
if ($t137) { break 1; }
do {
$t138 = __loadI64($l0 + 1160);
$t139 = ($t138 !== 0);
if ($t139) { break 1; }
__storeI64($l4 + 192, 0);
__storeI64($l4 + 208, 0);
__storeI64($l4 + 200, $l10);
__storeI32($l4 + 192, $l5);
F1143::run(($l4 + 192) & 0xFFFFFFFF, $l10, $l10, 3693084755);
$t140 = __loadI32($l4 + 192);
$l5 = $t140;
__storeI32($l0 + 1144, $l5);
$t141 = __loadI64($l4 + 200);
__storeI64($l0 + 1152, $t141);
$t142 = __loadI64($l4 + 208);
__storeI64($l0 + 1160, $t142);
} while (false);
__storeI328((($l5 + $l6) & 0xFFFFFFFF), 1);
$t143 = __loadI32($l0 + 1096);
$l5 = $t143;
do {
$t144 = __loadI64($l0 + 1104);
$l7 = $t144;
$t145 = __loadI64($l0 + 1112);
$l10 = $t145;
$t146 = __ltu64($l7, $l10);
if ($t146) { break 1; }
F68::run(($l4 + 32) & 0xFFFFFFFF, $l5, $l7, $l10, 8, 3693084755);
$t147 = __loadI32($l4 + 32);
$l5 = $t147;
$t148 = __loadI64($l4 + 40);
$l10 = $t148;
__storeI64($l0 + 1096, 0);
__storeI64($l0 + 1112, $l10);
__storeI32($l0 + 1096, $l5);
} while (false);
$l5 = ($l5 + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l5 + 4, $l11);
__storeI32($l5, 8203);
__storeI64($l0 + 1104, __add64($l7, 1));
} while (false);
$l5 = $l11;
} while (false);
__storeI328($l0 + 1382, 1);
break 3;
} while (false);
F41::run(1846542377, 420);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l6;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 336) & 0xFFFFFFFF;
return $l5;
}
}
