<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1372 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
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
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0.0;
$l39 = 0.0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l6 = ($__bloodpdfEngineG0 - 1392) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = $l3 + (-0.01);
$l8 = $l3 + (0.01);
$l9 = ($l0 + 1632) & 0xFFFFFFFF;
$l10 = ((($l6 + 672) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF;
$l11 = ($l6 + 1333) & 0xFFFFFFFF;
$l12 = ($l6 + 1160) & 0xFFFFFFFF;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$t0 = __loadI64($l2 + 8);
$l16 = $t0;
$l17 = $l16;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = __loadI32($l2);
$l18 = ((($t1 + (__mul32((($l17 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l19 = __add64($l17, -1);
$l17 = $l19;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l17 === -1);
if ($t2) { break 6; }
do {
do {
$t3 = !__ltu64($l19, $l16);
if ($t3) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 672) & 0xFFFFFFFF, $l18, 104);
F140::run(($l6 + 672) & 0xFFFFFFFF);
$t4 = __loadF64($l6 + 696);
$l20 = $t4;
$t5 = __loadF64($l6 + 688);
$l21 = $t5;
$t6 = __loadF64($l6 + 680);
$l22 = $t6;
$t7 = __loadI64($l6 + 720);
$l23 = $t7;
$t8 = __loadI64($l6 + 712);
$l24 = $t8;
$t9 = __loadI32($l6 + 708);
$l25 = $t9;
$t10 = __loadI32($l6 + 704);
$l26 = $t10;
$t11 = __loadF64($l6 + 672);
$l27 = $t11;
__copy($__bloodpdfEngineM, ($l6 + 1352) & 0xFFFFFFFF, $l10, 40);
$t12 = __loadI32($l6 + 768);
$l28 = $t12;
$t13 = __loadI3216U($l6 + 772);
$l29 = $t13;
$t14 = ($l29 === 0);
if ($t14) { break 2; }
$t15 = __loadI328U($l6 + 775);
$l30 = $t15;
$t16 = __loadI328U($l6 + 774);
$l31 = $t16;
$l18 = ((($l28 + $l29) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l32 = $l29;
$l33 = __add64((__add64($l32, $l28)), -1);
$t17 = __loadI328U($l4);
$l29 = $t17;
$t18 = __loadF64($l5);
$l34 = $t18;
$l19 = 0;
$l35 = 0;
$l28 = 0;
$l36 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l37 = (int)(($l32 === $l19));
$t19 = $l37;
if ($t19) { break 8; }
F1193::run(($l6 + 432) & 0xFFFFFFFF, $l9, $l33);
__copy($__bloodpdfEngineM, ($l6 + 1112) & 0xFFFFFFFF, ($l6 + 432) & 0xFFFFFFFF, 240);
$t20 = __loadF64($l6 + 1256);
$l38 = $t20;
$t21 = __loadF64($l6 + 1296);
$l39 = $l38 + $t21;
$t22 = ((int)(($l39 <= $l8))) & $l29;
if ($t22) { break 7; }
do {
$t23 = (((int)(($l38 >= $l7))) === 0);
if ($t23) { break 1; }
do {
$t24 = __ltu64($l19, $l36);
if ($t24) { break 1; }
F68::run(($l6 + 192) & 0xFFFFFFFF, $l35, $l19, $l36, 4, 1546488243);
$t25 = __loadI32($l6 + 192);
$l35 = $t25;
$t26 = __loadI64($l6 + 200);
$l36 = $t26;
} while (false);
__storeI32((($l35 + $l28) & 0xFFFFFFFF), $l18);
$l29 = 1;
__storeI328($l4, 1);
$t27 = __loadF64($l6 + 1256);
$l38 = $t27;
F98::run(($l6 + 1112) & 0xFFFFFFFF);
$t28 = F54::run($l34, $l38);
$l34 = $t28;
__storeF64($l5, $l34);
$l33 = __add64($l33, -1);
$l18 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l28 = ($l28 + 4) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
continue 2;
} while (false);
break;
}
F1362::run(($l6 + 1088) & 0xFFFFFFFF, $l12);
$t29 = F1368::run($l12);
$l29 = $t29;
$t30 = __loadI32($l6 + 1088);
$l40 = $t30;
$t31 = __loadI64($l6 + 1096);
$l41 = $t31;
$l42 = (($l41 === 0)) ? 437376 : $l40;
$l34 = $l39 - $l3;
$l38 = (($l34 < (0.0))) ? (0.01) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l34))[1]) & 9223372036854775807))) ? (0.01) : (((($l34 > (0.0))) ? $l34 : (0.0)) + (0.01)));
$l33 = 0;
$l43 = $l41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l44 = $l33;
$t32 = !__ltu64($l44, $l43);
if ($t32) { break 1; }
$l33 = __add64((__sub64($l43, $l44)), 1);
$t33 = ($l33 === 0);
if ($t33) { break 2; }
$l33 = __add64((__shru64($l33, 1)), $l44);
do {
do {
$t34 = (($l29 & 1) === 0);
if ($t34) { break 1; }
F1366::run(($l6 + 80) & 0xFFFFFFFF, $l42, $l41, $l33);
$t35 = __loadI64($l6 + 96);
$l45 = $t35;
$t36 = __loadI64($l6 + 88);
$l46 = $t36;
$t37 = __loadI32($l6 + 84);
$l18 = $t37;
$t38 = __loadI32($l6 + 80);
$l28 = $t38;
break 2;
} while (false);
F1367::run(($l6 + 104) & 0xFFFFFFFF, $l42, $l41, $l33);
$t39 = __loadI64($l6 + 120);
$l45 = $t39;
$t40 = __loadI64($l6 + 112);
$l46 = $t40;
$t41 = __loadI32($l6 + 108);
$l18 = $t41;
$t42 = __loadI32($l6 + 104);
$l28 = $t42;
} while (false);
__storeI32($l6 + 1064, $l28);
__storeI32($l6 + 1068, $l18);
__storeI64($l6 + 1072, $l46);
__storeI64($l6 + 1080, $l45);
$t43 = __loadI32($l6 + 1320);
$t44 = __loadF64($l6 + 1272);
$t45 = __loadF64($l6 + 1280);
$t46 = F1371::run($l1, $t43, ($l6 + 1064) & 0xFFFFFFFF, $t44, $t45, 0);
$l34 = $t46;
do {
$t47 = __loadI64($l6 + 1080);
$t48 = ($t47 < 1);
if ($t48) { break 1; }
F61::run(($l6 + 1064) & 0xFFFFFFFF);
} while (false);
$t49 = ($l34 <= $l38);
if ($t49) { continue 4; }
$l43 = __add64($l33, -1);
$t50 = !__ltu64($l33, $l43);
if ($t50) { break 3; }
F38::run(773244121, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t51 = ($l44 === 0);
if ($t51) { break 1; }
$t52 = (($l29 & 1) === 0);
if ($t52) { break 2; }
F1366::run(($l6 + 144) & 0xFFFFFFFF, $l42, $l41, $l44);
$t53 = __loadI64($l6 + 160);
$l33 = $t53;
$t54 = __loadI64($l6 + 152);
$l44 = $t54;
$t55 = __loadI32($l6 + 148);
$l18 = $t55;
$t56 = __loadI32($l6 + 144);
$l28 = $t56;
$t57 = __loadI64($l6 + 1104);
$t58 = (((int)(($t57 === 0))) === 0);
if ($t58) { break 3; }
break 4;
} while (false);
$t59 = __loadI64($l6 + 1104);
$t60 = ($t59 === 0);
if ($t60) { break 12; }
F70::run($l40);
break 12;
} while (false);
F1367::run(($l6 + 168) & 0xFFFFFFFF, $l42, $l41, $l44);
$t61 = __loadI64($l6 + 184);
$l33 = $t61;
$t62 = __loadI64($l6 + 176);
$l44 = $t62;
$t63 = __loadI32($l6 + 172);
$l18 = $t63;
$t64 = __loadI32($l6 + 168);
$l28 = $t64;
$t65 = __loadI64($l6 + 1104);
$t66 = ($t65 === 0);
if ($t66) { break 2; }
} while (false);
F70::run($l40);
} while (false);
__storeI32($l6 + 1040, $l28);
__storeI32($l6 + 1044, $l18);
__storeI64($l6 + 1048, $l44);
__storeI64($l6 + 1056, $l33);
$t67 = __loadI32($l6 + 1320);
$t68 = __loadF64($l6 + 1272);
$t69 = __loadF64($l6 + 1256);
$t70 = __loadF64($l6 + 1264);
$t71 = __loadF64($l6 + 1280);
$t72 = __loadF64($l6 + 1288);
F1205::run(($l6 + 432) & 0xFFFFFFFF, $l1, $t67, ($l6 + 1040) & 0xFFFFFFFF, $t68, $l11, $t69, $t70, $t71, $t72, 0);
do {
$t73 = __loadI64($l6 + 1056);
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F61::run(($l6 + 1040) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 800) & 0xFFFFFFFF, ($l6 + 432) & 0xFFFFFFFF, 240);
$t75 = __loadI328U($l6 + 1337);
__storeI328($l6 + 1025, $t75);
$t76 = __loadF64($l6 + 984);
$l34 = $l39 - $t76;
__storeF64($l6 + 944, $l34);
$t77 = F242::run($l9, ($l6 + 800) & 0xFFFFFFFF);
$l18 = $t77;
F98::run(($l6 + 800) & 0xFFFFFFFF);
$t78 = __loadI32($l6 + 1324);
$l28 = $t78;
F98::run(($l6 + 1112) & 0xFFFFFFFF);
F225::run($l9, $l18, $l28);
do {
$t79 = __ltu64($l19, $l36);
if ($t79) { break 1; }
F68::run(($l6 + 128) & 0xFFFFFFFF, $l35, $l19, $l36, 4, 1546488243);
$t80 = __loadI32($l6 + 128);
$l35 = $t80;
$t81 = __loadI64($l6 + 136);
$l36 = $t81;
} while (false);
__storeI32((($l35 + (((($l19 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l18);
__storeI328($l4, 1);
$t82 = __loadF64($l5);
$t83 = F54::run($t82, $l34);
__storeF64($l5, $t83);
$l19 = __add64($l19, 1);
$l37 = 0;
break 12;
} while (false);
F38::run(773244121, 137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l33 = $l44;
continue 1;
}
} while (false);
F41::run(773244121, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t84 = ($l24 === 0);
if ($t84) { break 1; }
__storeI64($l6 + 792, $l23);
__storeI64($l6 + 784, $l24);
__storeI32($l6 + 780, $l25);
__storeI32($l6 + 776, $l26);
F1372::run($l0, $l1, ($l6 + 776) & 0xFFFFFFFF, $l3, $l4, $l5);
F142::run(0, 0, 0);
$t85 = __loadI64($l6 + 792);
$l23 = $t85;
$t86 = __loadI32($l6 + 776);
$l26 = $t86;
$t87 = __loadI64($l6 + 784);
$l24 = $t87;
$t88 = ($l24 === 0);
if ($t88) { break 2; }
$t89 = __loadF64($l6 + 696);
$l20 = $t89;
$t90 = __loadF64($l6 + 688);
$l21 = $t90;
$t91 = __loadF64($l6 + 680);
$l22 = $t91;
$t92 = __loadI32($l6 + 780);
$l25 = $t92;
__copy($__bloodpdfEngineM, ($l6 + 352) & 0xFFFFFFFF, $l10, 40);
$t93 = __loadI328U($l6 + 775);
$l29 = $t93;
$t94 = __loadI328U($l6 + 774);
$l35 = $t94;
__fill($__bloodpdfEngineM, ($l6 + 1352) & 0xFFFFFFFF, 0, 40);
$l37 = ($l6 + 352) & 0xFFFFFFFF;
$t95 = __ltu64($l15, $l14);
if ($t95) { break 6; }
break 5;
} while (false);
$t96 = ($l27 >= $l7);
if ($t96) { break 2; }
} while (false);
F142::run($l26, 0, $l23);
$l18 = ($l18 + 4294967192) & 0xFFFFFFFF;
$l17 = __add64($l17, -1);
continue 2;
} while (false);
break;
}
__storeI328($l4, 1);
$t97 = __loadF64($l5);
$t98 = F54::run($t97, $l27);
__storeF64($l5, $t98);
$t99 = __loadF64($l6 + 696);
$l20 = $t99;
$t100 = __loadF64($l6 + 688);
$l21 = $t100;
$t101 = __loadF64($l6 + 680);
$l22 = $t101;
__copy($__bloodpdfEngineM, ($l6 + 312) & 0xFFFFFFFF, $l10, 40);
$t102 = __loadI328U($l6 + 775);
$l29 = $t102;
$t103 = __loadI328U($l6 + 774);
$l35 = $t103;
__fill($__bloodpdfEngineM, ($l6 + 1352) & 0xFFFFFFFF, 0, 40);
$l37 = ($l6 + 312) & 0xFFFFFFFF;
$l24 = 0;
$t104 = __ltu64($l15, $l14);
if ($t104) { break 2; }
} while (false);
F68::run(($l6 + 48) & 0xFFFFFFFF, $l13, $l15, $l14, 104, 1546488243);
$t105 = __loadI32($l6 + 48);
$l13 = $t105;
$t106 = __loadI64($l6 + 56);
$l14 = $t106;
} while (false);
$l18 = ($l13 + (__mul32((($l15 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__storeF64($l18 + 24, $l20);
__storeF64($l18 + 16, $l21);
__storeF64($l18 + 8, $l22);
__storeI64($l18 + 48, $l23);
__storeI64($l18 + 40, $l24);
__storeI32($l18 + 36, $l25);
__storeI32($l18 + 32, $l26);
__storeF64($l18, $l27);
__copy($__bloodpdfEngineM, ($l18 + 56) & 0xFFFFFFFF, $l37, 40);
__storeI328($l18 + 103, $l29);
__storeI328($l18 + 102, $l35);
__storeI3216($l18 + 100, 0);
__storeI32($l18 + 96, $l28);
$l15 = __add64($l15, 1);
continue 6;
} while (false);
F98::run(($l6 + 1112) & 0xFFFFFFFF);
} while (false);
$t107 = (((int)(($l19 === 0))) === 0);
if ($t107) { break 2; }
do {
$t108 = ($l36 === 0);
if ($t108) { break 1; }
F70::run($l35);
} while (false);
F142::run($l26, $l24, $l23);
$t109 = ($l32 === $l19);
if ($t109) { continue 4; }
} while (false);
$t110 = (((int)(($l15 === 0))) === 0);
if ($t110) { break 2; }
$l25 = 0;
$l17 = 0;
$l23 = 0;
break 4;
} while (false);
$l28 = ($l19 & 0xFFFFFFFF);
$l18 = ((($l35 + (($l28 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t111 = __loadI64($l0 + 1848);
$l33 = $t111;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t112 = ($l19 === 0);
if ($t112) { break 2; }
$t113 = __loadI6432U($l18);
$t114 = F1361::run($l9, $t113);
$l18 = ($l18 + 4294967292) & 0xFFFFFFFF;
$l19 = __add64($l19, -1);
continue 1;
}
} while (false);
do {
$t115 = ($l36 === 0);
if ($t115) { break 1; }
F70::run($l35);
} while (false);
$l29 = ($l33 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l6 + 392) & 0xFFFFFFFF, ($l6 + 1352) & 0xFFFFFFFF, 40);
__fill($__bloodpdfEngineM, ($l6 + 1352) & 0xFFFFFFFF, 0, 40);
do {
$t116 = __ltu64($l15, $l14);
if ($t116) { break 1; }
F68::run(($l6 + 64) & 0xFFFFFFFF, $l13, $l15, $l14, 104, 1546488243);
$t117 = __loadI32($l6 + 64);
$l13 = $t117;
$t118 = __loadI64($l6 + 72);
$l14 = $t118;
} while (false);
$l18 = ($l13 + (__mul32((($l15 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
__storeF64($l18 + 24, $l20);
__storeF64($l18 + 16, $l21);
__storeF64($l18 + 8, $l22);
__storeI64($l18 + 48, $l23);
__storeI64($l18 + 40, $l24);
__storeI32($l18 + 36, $l25);
__storeI32($l18 + 32, $l26);
__storeF64($l18, $l27);
__copy($__bloodpdfEngineM, ($l18 + 56) & 0xFFFFFFFF, ($l6 + 392) & 0xFFFFFFFF, 40);
__storeI328($l18 + 103, $l30);
__storeI328($l18 + 102, $l31);
__storeI3216($l18 + 100, $l28);
__storeI32($l18 + 96, $l29);
$l15 = __add64($l15, 1);
$t119 = $l37;
if ($t119) { continue 2; }
} while (false);
break;
}
F138::run(($l6 + 24) & 0xFFFFFFFF, 0, 0, 0, 104, $l15, 0, 1546488243);
$t120 = __loadI32($l6 + 24);
$l25 = $t120;
$t121 = __loadI64($l6 + 40);
$l23 = $t121;
$l17 = $l15;
} while (false);
$l26 = ((((__mul32((($l17 & 0xFFFFFFFF)), 104)) + $l13) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l19 = 0;
$l18 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l17 === $l19);
if ($t122) { break 2; }
__copy($__bloodpdfEngineM, ($l6 + 208) & 0xFFFFFFFF, $l26, 104);
F140::run(($l6 + 208) & 0xFFFFFFFF);
do {
$t123 = __ltu64($l19, $l23);
if ($t123) { break 1; }
$t124 = ($l19 === -1);
if ($t124) { break 4; }
F68::run(($l6 + 8) & 0xFFFFFFFF, $l25, $l19, $l23, 104, 1546488243);
$t125 = __loadI32($l6 + 8);
$l25 = $t125;
$t126 = __loadI64($l6 + 16);
$l23 = $t126;
} while (false);
__copy($__bloodpdfEngineM, ($l25 + $l18) & 0xFFFFFFFF, ($l6 + 208) & 0xFFFFFFFF, 104);
$l18 = ($l18 + 104) & 0xFFFFFFFF;
$l26 = ($l26 + 4294967192) & 0xFFFFFFFF;
$l19 = __add64($l19, 1);
continue 1;
}
} while (false);
F142::run($l13, $l15, $l14);
$t127 = __loadI32($l2);
$t128 = __loadI64($l2 + 8);
$t129 = __loadI64($l2 + 16);
F142::run($t127, $t128, $t129);
__storeI64($l2 + 16, $l23);
__storeI64($l2 + 8, $l15);
__storeI32($l2 + 4, 0);
__storeI32($l2, $l25);
$__bloodpdfEngineG0 = ($l6 + 1392) & 0xFFFFFFFF;
return;
} while (false);
F44::run(773244121, 395);
throw new \RuntimeException('wasm trap: unreachable');
}
}
