<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F398 {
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
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0;
$l35 = 0.0;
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
$l19 = ($__bloodpdfEngineG0 - 19904) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l19;
__fill($__bloodpdfEngineM, ($l19 + 2640) & 0xFFFFFFFF, 0, 1736);
$t0 = __loadI32($l7);
$t1 = __loadI64($l7 + 8);
$l20 = $t1;
$l21 = (($l20 === 0)) ? 1298368 : $t0;
$t2 = __loadI32($l17);
$l22 = $t2;
$t3 = __loadI64($l17 + 8);
$l23 = $t3;
$l24 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = ($l23 !== $l24);
if ($t4) { break 1; }
$l24 = $l23;
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 184) & 0xFFFFFFFF, $l22, 104);
F332::run(($l19 + 184) & 0xFFFFFFFF);
F75::run(($l19 + 64) & 0xFFFFFFFF, 0, 0, 0, 104, 3306154057);
$t5 = __loadI64($l19 + 72);
$l25 = $t5;
$t6 = __loadI32($l19 + 64);
$l26 = $t6;
__copy($__bloodpdfEngineM, $l26, ($l19 + 184) & 0xFFFFFFFF, 104);
$t7 = F399::run($l26, 1, $l4, $l21, $l20, 0);
$l27 = $t7;
F154::run($l26, 1, $l25);
$l22 = ($l22 + 136) & 0xFFFFFFFF;
$l24 = __add64($l24, 1);
$t8 = (($l27 & 1) === 0);
if ($t8) { continue 1; }
break;
}
$l24 = __add64($l24, -1);
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, $l1, 104);
$l26 = 1;
do {
$t9 = F400::run(($l9 + 168) & 0xFFFFFFFF);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = F400::run(($l9 + 192) & 0xFFFFFFFF);
$l26 = ((int)(__ltu64($l24, $l23))) | $t11;
} while (false);
$l22 = 0;
__fill($__bloodpdfEngineM, ($l19 + 13000) & 0xFFFFFFFF, 0, 6904);
do {
$t12 = __loadI64($l4 + 264);
$t13 = __loadI32($l19 + 164);
$l27 = $t13;
$t14 = !__ltu64($l27, $t12);
if ($t14) { break 1; }
$t15 = __loadI32($l4 + 256);
$t16 = __loadI328U((((($t15 + (__mul32($l27, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l22 = $t16;
} while (false);
$t17 = __loadI32($l19 + 172);
F401::run(($l19 + 4424) & 0xFFFFFFFF, $l8, $l9, $l4, $l5, $l6, $l7, $l22, $t17);
__copy($__bloodpdfEngineM, ($l19 + 13000) & 0xFFFFFFFF, ($l19 + 4424) & 0xFFFFFFFF, 6904);
$l6 = ($l19 + 17352) & 0xFFFFFFFF;
do {
$t18 = __loadI328U($l19 + 17352);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
F402::run($l6);
} while (false);
__copy($__bloodpdfEngineM, $l6, $l15, 640);
$t20 = __loadI32($l19 + 19712);
$t21 = __loadI64($l19 + 19720);
$t22 = __loadI64($l19 + 19728);
F329::run($t20, $t21, $t22);
$t23 = __loadI64($l17 + 16);
__storeI64($l19 + 19728, $t23);
$t24 = __loadI64($l17 + 8);
__storeI64($l19 + 19720, $t24);
$t25 = __loadI64($l17);
__storeI64($l19 + 19712, $t25);
do {
do {
$t26 = __loadI64($l16 + 8);
$l25 = $t26;
$t27 = ($l25 === 0);
if ($t27) { break 1; }
F78::run(($l19 + 40) & 0xFFFFFFFF, 0, 0, 0, 232, $l25, 0, 2089719357);
__storeI64($l19 + 12984, 0);
__storeI32($l19 + 12980, 0);
$t28 = __loadI64($l19 + 56);
__storeI64($l19 + 12992, $t28);
$t29 = __loadI64($l19 + 40);
__storeI6432($l19 + 12976, $t29);
$t30 = __loadI64($l16 + 16);
$l23 = $t30;
$l24 = $l25;
$t31 = __loadI32($l16);
$l4 = $t31;
$l22 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l24 === 0);
if ($t32) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 12752) & 0xFFFFFFFF, $l22, 224);
do {
$t33 = ($l23 !== 0);
if ($t33) { break 1; }
F403::run(($l19 + 12752) & 0xFFFFFFFF);
} while (false);
$t34 = F283::run(($l19 + 12976) & 0xFFFFFFFF, 232, 2089719357);
$l17 = $t34;
__storeI328($l17, 1);
__copy($__bloodpdfEngineM, ($l17 + 8) & 0xFFFFFFFF, ($l19 + 12752) & 0xFFFFFFFF, 224);
$t35 = __loadI64($l19 + 12984);
__storeI64($l19 + 12984, __add64($t35, 1));
$l24 = __add64($l24, -1);
$l22 = ($l22 + 224) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t36 = __loadI64(0 + 1298136);
$l24 = $t36;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298136, ((($l20 === 4294967295)) ? 4294967295 : (__add64($l20, 1))) | ($l24 & -4294967296));
F328::run($l4, ($l4) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298136, $l24);
$t37 = __loadI32($l19 + 19664);
$t38 = __loadI64($l19 + 19672);
$t39 = __loadI64($l19 + 19680);
F404::run($t37, $t38, $t39);
$t40 = __loadI64($l19 + 12992);
__storeI64($l19 + 19680, $t40);
$t41 = __loadI64($l19 + 12984);
__storeI64($l19 + 19672, $t41);
$t42 = __loadI64($l19 + 12976);
__storeI64($l19 + 19664, $t42);
break 2;
} while (false);
$t43 = __loadI32($l16);
$t44 = __loadI64($l16 + 8);
$t45 = __loadI64($l16 + 16);
F328::run($t43, $t44, $t45);
} while (false);
F405::run(($l19 + 13000) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF);
__storeI328($l19 + 19899, 1);
$t46 = __loadI328U($l9 + 277);
__storeI328($l19 + 19900, $t46);
$l22 = 1;
do {
$t47 = $l26 & 1;
if ($t47) { break 1; }
$t48 = __loadI32($l19 + 19304);
$t49 = __loadI64($l19 + 19312);
$l24 = $t49;
$t50 = F399::run($l2, $l3, ($l19 + 17992) & 0xFFFFFFFF, (($l24 === 0)) ? 1298368 : $t48, $l24, 0);
$l22 = $t50;
} while (false);
$l15 = ($l19 + 19712) & 0xFFFFFFFF;
__storeI328($l19 + 19901, $l22 & 1);
$t51 = __loadI64($l19 + 120);
$l24 = __add64($t51, 1);
$t52 = __loadI32($l19 + 112);
$l22 = ($t52 + 84) & 0xFFFFFFFF;
$l16 = ($l19 + 112) & 0xFFFFFFFF;
$t53 = __loadI32($l19 + 18256);
$l26 = $t53;
$t54 = __loadI32($l19 + 18248);
$l4 = $t54;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = __add64($l24, -1);
$t55 = ($l24 === 0);
if ($t55) { break 2; }
$t56 = __loadI32($l22);
$l17 = $t56;
$t57 = ($l17 >= $l26);
if ($t57) { break 3; }
$l22 = ($l22 + 104) & 0xFFFFFFFF;
$t58 = __loadI328U((((($l4 + (__mul32($l17, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t59 = ($t58 !== 2);
if ($t59) { continue 1; }
break;
}
__storeI32($l19 + 19872, 1);
} while (false);
$t60 = __loadI64($l19 + 18968);
$t61 = __loadI32($l19 + 168);
$l22 = $t61;
$t62 = !__ltu64($l22, $t60);
if ($t62) { break 2; }
$t63 = __loadI32($l19 + 18960);
$l22 = ($t63 + (__mul32($l22, 96))) & 0xFFFFFFFF;
$t64 = __loadF64($l22 + 24);
$l28 = $t64;
$t65 = __loadF64($l22 + 64);
$l29 = $t65;
$t66 = __loadF64($l22 + 32);
$l30 = $t66;
$t67 = __loadF64($l22);
$l31 = $t67;
$t68 = F406::run(($l19 + 13000) & 0xFFFFFFFF);
$l32 = $t68;
$l5 = ($l19 + 17992) & 0xFFFFFFFF;
F407::run(($l19 + 80) & 0xFFFFFFFF, $l5, 0);
$l33 = (($l31 < ($l32 * (0.5)))) ? $l31 : (0.0);
do {
$l1 = ($l19 + 18832) & 0xFFFFFFFF;
$t69 = __loadI32($l19 + 19304);
$t70 = __loadI64($l19 + 19312);
$l24 = $t70;
$t71 = F408::run(($l19 + 80) & 0xFFFFFFFF, $l5, $l1, (($l24 === 0)) ? 1298368 : $t69, $l24);
$t72 = $t71 & 1;
if ($t72) { break 1; }
$t73 = __loadI3216U($l19 + 180);
$t74 = $t73 & 65535;
if ($t74) { break 1; }
$t75 = __loadI64($l19 + 18256);
$t76 = __loadI32($l19 + 164);
$l22 = $t76;
$t77 = !__ltu64($l22, $t75);
if ($t77) { break 4; }
$t78 = __loadI32($l19 + 18248);
$t79 = __loadI328U((((($t78 + (__mul32($l22, 3128))) & 0xFFFFFFFF) + 3085) & 0xFFFFFFFF));
$t80 = ($t79 !== 1);
if ($t80) { break 5; }
} while (false);
__storeI64($l19 + 12744, 0);
__storeI64($l19 + 12736, 0);
__storeI64($l19 + 12728, 0);
__storeI64($l19 + 12704, 0);
__storeI64($l19 + 12712, 0);
__storeI64($l19 + 12720, 0);
$t81 = __loadI64($l19 + 128);
$l23 = $t81;
$t82 = __loadI64($l19 + 120);
$l25 = $t82;
$l24 = $l25;
$t83 = __loadI32($l19 + 112);
$l17 = $t83;
$l22 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t84 = ($l24 === 0);
if ($t84) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 12456) & 0xFFFFFFFF, $l22, 104);
do {
$t85 = ($l23 !== 0);
if ($t85) { break 1; }
F332::run(($l19 + 12456) & 0xFFFFFFFF);
} while (false);
$t86 = __loadI328U($l19 + 12559);
F409::run(($t86 & 16) ? (($l19 + 12728) & 0xFFFFFFFF) : (($l19 + 12704) & 0xFFFFFFFF), ($l19 + 12456) & 0xFFFFFFFF);
$l24 = __add64($l24, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t87 = __loadI64(0 + 1298136);
$l24 = $t87;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298136, ((($l20 === 4294967295)) ? 4294967295 : (__add64($l20, 1))) | ($l24 & -4294967296));
F154::run($l17, ($l17) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298136, $l24);
$t88 = __loadI64($l19 + 12704);
__storeI64($l16, $t88);
$t89 = __loadI64($l19 + 12712);
__storeI64($l16 + 8, $t89);
$t90 = __loadI64($l19 + 12720);
__storeI64($l16 + 16, $t90);
F154::run(0, 0, 0);
$t91 = __loadF64($l19 + 19784);
__storeF64($l19 + 19784, $l33 + $t91);
__copy($__bloodpdfEngineM, ($l19 + 4424) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, 104);
__fill($__bloodpdfEngineM, ($l19 + 80) & 0xFFFFFFFF, 0, 104);
F410::run(($l19 + 13000) & 0xFFFFFFFF, ($l19 + 4424) & 0xFFFFFFFF, $l28, $l2, $l3, $l11, $l12, $l13);
$t92 = __loadI64($l19 + 12744);
$l23 = $t92;
$t93 = __loadI64($l19 + 12736);
$l25 = $t93;
$l24 = $l25;
$t94 = __loadI32($l19 + 12728);
$l17 = $t94;
$l22 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t95 = ($l24 === 0);
if ($t95) { break 2; }
__copy($__bloodpdfEngineM, ($l19 + 12600) & 0xFFFFFFFF, $l22, 104);
F410::run(($l19 + 13000) & 0xFFFFFFFF, ($l19 + 12600) & 0xFFFFFFFF, 0.0, $l2, $l3, $l11, $l12, $l13);
$l24 = __add64($l24, -1);
$l22 = ($l22 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t96 = __loadI64(0 + 1298136);
$l24 = $t96;
$l20 = $l24 & 4294967295;
__storeI64(0 + 1298136, ((($l20 === 4294967295)) ? 4294967295 : (__add64($l20, 1))) | ($l24 & -4294967296));
F154::run($l17, ($l17) ? ((($l23 === 0)) ? $l25 : 0) : $l25, $l23);
__storeI6432(0 + 1298136, $l24);
break 5;
} while (false);
F48::run(1044859678, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = ((int)(($l30 == (0.0)))) & ((int)(($l29 == (0.0))));
$t97 = F411::run(($l19 + 13000) & 0xFFFFFFFF);
F412::run(($l19 + 13000) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, 0, $l33 + $t97);
$t98 = __loadI32($l19 + 19304);
$t99 = __loadI64($l19 + 19312);
$l24 = $t99;
F413::run(($l19 + 4424) & 0xFFFFFFFF, ($l19 + 80) & 0xFFFFFFFF, $l1, (($l24 === 0)) ? 1298368 : $t98, $l24);
$t100 = __loadF64($l19 + 4432);
$l35 = $t100;
$t101 = __loadI64($l19 + 128);
$l36 = $t101;
$t102 = __loadI32($l19 + 112);
$l37 = $t102;
$t103 = __loadI64($l19 + 120);
$l25 = $t103;
F154::run(0, 0, 0);
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
F414::run(($l19 + 12456) & 0xFFFFFFFF, (($l25 === 0)) ? 1298368 : $l37, $l25, ($l19 + 13000) & 0xFFFFFFFF);
__fill($__bloodpdfEngineM, ($l19 + 12600) & 0xFFFFFFFF, 0, 48);
$t104 = __loadI32($l19 + 12576);
$l38 = $t104;
$t105 = __loadI64($l19 + 12584);
$l39 = $t105;
$l40 = (($l39 === 0)) ? 1298368 : $l38;
$t106 = __loadI32($l19 + 12552);
$t107 = __loadI64($l19 + 12560);
$l41 = $t107;
$l42 = (($l41 === 0)) ? 1298368 : $t106;
$t108 = __loadI32($l19 + 12528);
$l21 = $t108;
$t109 = __loadI64($l19 + 12536);
$l43 = $t109;
$l44 = (($l43 === 0)) ? 1298368 : $l21;
$t110 = __loadI32($l19 + 12504);
$t111 = __loadI64($l19 + 12512);
$l45 = $t111;
$l46 = (($l45 === 0)) ? 1298368 : $t110;
$t112 = __loadI32($l19 + 12480);
$t113 = __loadI64($l19 + 12488);
$l47 = $t113;
$l48 = (($l47 === 0)) ? 1298368 : $t112;
$t114 = __loadI32($l19 + 12456);
$t115 = __loadI64($l19 + 12464);
$l49 = $t115;
$l50 = (($l49 === 0)) ? 1298368 : $t114;
$l30 = $l29 + ($l30 + $l33);
$l23 = 0;
$l51 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = (__ltu64($l43, $l23)) ? $l23 : $l43;
$l7 = $l51 ^ 1;
$l22 = ($l23 & 0xFFFFFFFF);
$l17 = ($l37 + (__mul32($l22, 104))) & 0xFFFFFFFF;
$l24 = $l23;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t116 = ($l25 === $l24);
if ($t116) { break 3; }
__copy($__bloodpdfEngineM, ($l19 + 12352) & 0xFFFFFFFF, $l17, 104);
do {
$t117 = ($l36 !== 0);
if ($t117) { break 1; }
F332::run(($l19 + 12352) & 0xFFFFFFFF);
} while (false);
$t118 = __loadI64($l19 + 18256);
$t119 = __loadI32($l19 + 12436);
$l26 = $t119;
$t120 = !__ltu64($l26, $t118);
if ($t120) { break 4; }
$t121 = ($l20 === $l24);
if ($t121) { break 5; }
$l23 = __add64($l24, 1);
$t122 = __loadI328U((($l21 + $l22) & 0xFFFFFFFF));
$l4 = $t122;
$t123 = __loadI328U($l19 + 12455);
$l27 = $t123;
$t124 = __loadI32($l19 + 18248);
$l26 = ($t124 + (__mul32($l26, 3128))) & 0xFFFFFFFF;
$t125 = __loadI328U($l26 + 3036);
$t126 = (($t125 & 6) === 2);
if ($t126) { break 8; }
$t127 = __loadI328U($l26 + 3088);
$l16 = $t127;
$t128 = __loadF64($l19 + 12360);
$l31 = $t128;
$t129 = __loadI328U($l26 + 3087);
$l26 = $t129;
$t130 = (($l26 & 255) === 0);
if ($t130) { break 2; }
$t131 = __loadF64($l19 + 12376);
$l32 = $t131;
do {
do {
$t132 = __loadI32($l19 + 19848);
$t133 = (($l7 & ((int)(($t132 === 0)))) !== 1);
if ($t133) { break 1; }
$t134 = __loadI328U($l19 + 19894);
$t135 = $t134 & 1;
if ($t135) { break 2; }
} while (false);
F415::run(($l19 + 13000) & 0xFFFFFFFF, ($l19 + 12352) & 0xFFFFFFFF, $l28, $l26, $l16, $l31, $l32, $l4, $l35, 0, ($l19 + 12600) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l17 = ($l17 + 104) & 0xFFFFFFFF;
$l22 = ($l22 + 1) & 0xFFFFFFFF;
$l24 = $l23;
continue 2;
} while (false);
break;
}
$l29 = $l31 - $l35;
do {
do {
$t136 = ($l34 === 0);
if ($t136) { break 1; }
$t137 = F416::run($l33, $l29);
$l29 = $t137;
break 2;
} while (false);
$l29 = $l30 + $l29;
} while (false);
do {
$t138 = F417::run(($l19 + 13000) & 0xFFFFFFFF);
$t139 = (((int)(($l29 <= $t138))) === 0);
if ($t139) { break 1; }
$t140 = __loadF64($l19 + 19784);
__storeF64($l19 + 19784, $l29 + $t140);
} while (false);
F415::run(($l19 + 13000) & 0xFFFFFFFF, ($l19 + 12352) & 0xFFFFFFFF, $l28, $l26, $l16, $l31, $l32, $l4, $l31, 0, ($l19 + 12600) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13);
$l51 = 1;
continue 8;
} while (false);
$t141 = F418::run(($l19 + 13000) & 0xFFFFFFFF, ($l19 + 12600) & 0xFFFFFFFF, $l16, $l31, $l4);
$t142 = $t141 & 1;
if ($t142) { break 4; }
$l32 = $l31 - $l35;
$t143 = __loadI328U($l19 + 19894);
$l17 = $t143;
do {
do {
do {
$t144 = __loadI32($l19 + 19848);
$t145 = (($l7 & ((int)(($t144 === 0)))) !== 1);
if ($t145) { break 1; }
$t146 = $l17 & 1;
if ($t146) { break 2; }
} while (false);
$t147 = $l17 & 1;
if ($t147) { break 7; }
$t148 = F419::run($l4);
$t149 = $t148 & 1;
if ($t149) { break 7; }
$t150 = F417::run(($l19 + 13000) & 0xFFFFFFFF);
$t151 = (((int)(($l32 > ($t150 + (0.02))))) === 0);
if ($t151) { break 2; }
F420::run(($l19 + 13000) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
$t152 = ($l34 === 0);
if ($t152) { break 1; }
$t153 = F416::run($l33, $l32);
$l32 = $t153;
break 2;
} while (false);
$l32 = $l30 + $l32;
} while (false);
$t154 = F417::run(($l19 + 13000) & 0xFFFFFFFF);
$t155 = (((int)(($l32 <= $t154))) === 0);
if ($t155) { break 5; }
$t156 = __loadF64($l19 + 19784);
__storeF64($l19 + 19784, $l32 + $t156);
break 5;
} while (false);
do {
$t157 = (((int)(($l32 > (0.0)))) === 0);
if ($t157) { break 1; }
$t158 = __loadF64($l19 + 19784);
__storeF64($l19 + 19784, $l32 + $t158);
break 6;
} while (false);
$t159 = (((int)(($l32 < (0.0)))) === 0);
if ($t159) { break 5; }
$t160 = __loadF64($l19 + 19784);
$l35 = $t160;
$l32 = $l32 + $l35;
do {
$t161 = ($l35 < (0.0));
if ($t161) { break 1; }
$t162 = F152::run(0.0, $l32);
$l32 = $t162;
} while (false);
__storeF64($l19 + 19784, $l32);
break 5;
} while (false);
F421::run(($l19 + 12456) & 0xFFFFFFFF);
$t163 = __loadI64(0 + 1298136);
$l24 = $t163;
$l23 = $l24 & 4294967295;
__storeI64(0 + 1298136, ((($l23 === 4294967295)) ? 4294967295 : (__add64($l23, 1))) | ($l24 & -4294967296));
F154::run($l37, ($l37) ? ((($l36 === 0)) ? $l25 : 0) : $l25, $l36);
__storeI6432(0 + 1298136, $l24);
break 7;
} while (false);
F48::run(1044859678, 282);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 297);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l51 = 1;
} while (false);
$t164 = __loadF64($l19 + 12376);
$l35 = $l31 + $t164;
} while (false);
do {
do {
$t165 = __loadI328U($l19 + 19894);
$t166 = $t165;
if ($t166) { break 1; }
$t167 = !__ltu64($l24, $l39);
if ($t167) { break 2; }
$t168 = __loadI328U((($l38 + $l22) & 0xFFFFFFFF));
$t169 = ($t168 !== 1);
if ($t169) { break 1; }
$t170 = F419::run($l4);
$t171 = $t170 & 1;
if ($t171) { break 1; }
$t172 = F422::run($l24, $l25, $l50, $l49, $l48, $l47, $l46, $l45, $l44, $l43, $l42, $l41, $l40, $l39);
$l31 = $t172;
$t173 = (((int)(($l31 > (0.0)))) === 0);
if ($t173) { break 1; }
$t174 = F417::run(($l19 + 13000) & 0xFFFFFFFF);
$t175 = (((int)(($l31 > ($t174 + (0.02))))) === 0);
if ($t175) { break 1; }
$t176 = F406::run(($l19 + 13000) & 0xFFFFFFFF);
$t177 = (((int)(($l31 <= ($t176 + (0.02))))) === 0);
if ($t177) { break 1; }
F420::run(($l19 + 13000) & 0xFFFFFFFF);
} while (false);
F410::run(($l19 + 13000) & 0xFFFFFFFF, ($l19 + 12352) & 0xFFFFFFFF, ($l27 & 16) ? (0.0) : $l28, $l2, $l3, $l11, $l12, $l13);
$t178 = __loadI6432U($l19 + 19848);
F423::run(($l19 + 13000) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $t178);
continue 2;
} while (false);
break;
}
F48::run(1044859678, 560);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = ($l19 + 19304) & 0xFFFFFFFF;
F424::run(($l19 + 13000) & 0xFFFFFFFF);
$l22 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t179 = __loadI64($l19 + 19696);
$t180 = ($t179 === 0);
if ($t180) { break 2; }
$t181 = ($l22 > 999);
if ($t181) { break 2; }
$l22 = ($l22 + 1) & 0xFFFFFFFF;
F420::run(($l19 + 13000) & 0xFFFFFFFF);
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
$t182 = __loadI64($l19 + 19336);
$l24 = $t182;
$l23 = __add64($l24, -1);
$t183 = __ltu64($l24, $l23);
if ($t183) { break 1; }
$l7 = ($l19 + 19328) & 0xFFFFFFFF;
do {
$t184 = __ltu64($l24, 2);
if ($t184) { break 1; }
$t185 = __loadI328U($l19 + 19899);
$t186 = __loadI64($l19 + 19832);
$t187 = (((($t185 ^ 1) | ((int)(!__ltu64($l23, $t186)))) & 1) === 0);
if ($t187) { break 1; }
$t188 = __loadI32($l19 + 19328);
$l22 = ($t188 + (__mul32((($l23 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
$t189 = __loadI64((($l22 + 600) & 0xFFFFFFFF));
$t190 = ($t189 !== 0);
if ($t190) { break 1; }
$t191 = !__ltu64($l23, $l24);
if ($t191) { break 3; }
$t192 = __loadI64((($l22 + 744) & 0xFFFFFFFF));
$t193 = ($t192 !== 0);
if ($t193) { break 1; }
F425::run(($l19 + 4424) & 0xFFFFFFFF, $l7);
do {
do {
$t194 = __loadI328U($l19 + 4424);
$t195 = $t194;
if ($t195) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 11432) & 0xFFFFFFFF, ($l19 + 4432) & 0xFFFFFFFF, 920);
break 2;
} while (false);
F426::run(($l19 + 11432) & 0xFFFFFFFF, $l8, $l9);
} while (false);
F427::run(($l19 + 11432) & 0xFFFFFFFF);
$t196 = __loadI64($l19 + 19336);
$l24 = $t196;
} while (false);
__storeI32($l19 + 19872, 0);
F423::run(($l19 + 13000) & 0xFFFFFFFF, $l2, $l3, $l11, $l12, $l13, $l24);
$l22 = ($l19 + 19008) & 0xFFFFFFFF;
F362::run($l22);
__fill($__bloodpdfEngineM, $l22, 0, 168);
$t197 = __loadI32($l19 + 19352);
$t198 = __loadI64($l19 + 19360);
$t199 = __loadI64($l19 + 19368);
F428::run($t197, $t198, $t199);
__storeI64($l19 + 19368, 0);
__storeI64($l19 + 19360, 0);
__storeI64($l19 + 19352, 0);
$l22 = ($l19 + 19376) & 0xFFFFFFFF;
do {
$t200 = __loadI64($l19 + 19392);
$t201 = ($t200 < 1);
if ($t201) { break 1; }
F64::run($l22);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t202 = __loadI32($l19 + 19400);
$t203 = __loadI64($l19 + 19408);
$t204 = __loadI64($l19 + 19416);
F429::run($t202, $t203, $t204);
__storeI64($l19 + 19416, 0);
__storeI64($l19 + 19408, 0);
__storeI64($l19 + 19400, 0);
do {
$t205 = __loadI328U($l19 + 13000);
$t206 = ($t205 !== 1);
if ($t206) { break 1; }
F430::run(($l19 + 13000) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l19 + 13000) & 0xFFFFFFFF, 0, 2808);
do {
$t207 = __loadI328U($l19 + 17352);
$t208 = ($t207 !== 1);
if ($t208) { break 1; }
F402::run($l6);
} while (false);
__fill($__bloodpdfEngineM, $l6, 0, 640);
$l22 = ((($l19 + 13000) & 0xFFFFFFFF) + 2808) & 0xFFFFFFFF;
do {
$t209 = __loadI328U($l19 + 15808);
$t210 = ($t209 !== 1);
if ($t210) { break 1; }
F431::run($l22);
} while (false);
__fill($__bloodpdfEngineM, $l22, 0, 880);
$t211 = __loadI32($l19 + 19544);
$t212 = __loadI64($l19 + 19552);
$t213 = __loadI64($l19 + 19560);
F432::run($t211, $t212, $t213);
__storeI64($l19 + 19560, 0);
__storeI64($l19 + 19552, 0);
__storeI64($l19 + 19544, 0);
$t214 = __loadI32($l19 + 19568);
$t215 = __loadI64($l19 + 19576);
$t216 = __loadI64($l19 + 19584);
F433::run($t214, $t215, $t216);
__storeI64($l19 + 19584, 0);
__storeI64($l19 + 19576, 0);
__storeI64($l19 + 19568, 0);
$t217 = __loadI32($l19 + 19592);
$t218 = __loadI64($l19 + 19600);
$t219 = __loadI64($l19 + 19608);
F434::run($t217, $t218, $t219);
__storeI64($l19 + 19608, 0);
__storeI64($l19 + 19600, 0);
__storeI64($l19 + 19592, 0);
$l22 = ($l19 + 19616) & 0xFFFFFFFF;
do {
$t220 = __loadI64($l19 + 19632);
$t221 = ($t220 === 0);
if ($t221) { break 1; }
$t222 = __loadI6432U($l19 + 19616);
F85::run($t222);
} while (false);
$l2 = ($l19 + 19688) & 0xFFFFFFFF;
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$t223 = __loadI32($l19 + 19640);
$t224 = __loadI64($l19 + 19648);
$t225 = __loadI64($l19 + 19656);
F435::run($t223, $t224, $t225);
__storeI64($l19 + 19656, 0);
__storeI64($l19 + 19648, 0);
__storeI64($l19 + 19640, 0);
$t226 = __loadI32($l19 + 19664);
$t227 = __loadI64($l19 + 19672);
$t228 = __loadI64($l19 + 19680);
F404::run($t226, $t227, $t228);
__storeI64($l19 + 19680, 0);
__storeI64($l19 + 19672, 0);
__storeI64($l19 + 19664, 0);
do {
$t229 = __loadI64($l19 + 19704);
$t230 = ($t229 === 0);
if ($t230) { break 1; }
$t231 = __loadI6432U($l19 + 19688);
F85::run($t231);
} while (false);
$l24 = 0;
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$l22 = ($l19 + 19760) & 0xFFFFFFFF;
do {
$t232 = __loadI64($l19 + 19776);
$t233 = ($t232 === 0);
if ($t233) { break 1; }
$t234 = __loadI6432U($l19 + 19760);
F85::run($t234);
} while (false);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l22 = 0;
$l3 = 0;
do {
$t235 = __loadI64($l19 + 19336);
$l23 = $t235;
$t236 = ($l23 === 0);
if ($t236) { break 1; }
F78::run(($l19 + 16) & 0xFFFFFFFF, 0, 0, 0, 24, $l23, 0, 2089719357);
$t237 = __loadI64($l19 + 19336);
$l24 = $t237;
$t238 = __loadI32($l19 + 16);
$l22 = $t238;
$t239 = __loadI64($l19 + 32);
$l3 = $t239;
} while (false);
__storeI64($l19 + 11424, $l3);
__storeI64($l19 + 11416, 0);
__storeI32($l19 + 11412, 0);
__storeI32($l19 + 11408, $l22);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t240 = ($l24 === 0);
if ($t240) { break 2; }
$t241 = F74::run(($l19 + 11408) & 0xFFFFFFFF, 24, 2089719357);
$l22 = $t241;
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
$l24 = __add64($l24, -1);
continue 1;
}
} while (false);
$l4 = ($l19 + 11336) & 0xFFFFFFFF;
$l26 = ($l19 + 19176) & 0xFFFFFFFF;
$l6 = ($l19 + 19424) & 0xFFFFFFFF;
$l21 = ($l19 + 19472) & 0xFFFFFFFF;
$l24 = 0;
$l22 = 0;
$t242 = __loadI32($l19 + 11408);
$l16 = $t242;
$t243 = __loadI64($l19 + 11416);
$l23 = $t243;
$t244 = __loadI64($l19 + 19480);
$l3 = $t244;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t245 = ($l3 === $l24);
if ($t245) { break 2; }
$t246 = __loadI64($l19 + 19480);
$t247 = !__ltu64($l24, $t246);
if ($t247) { break 5; }
do {
$t248 = __loadI32($l19 + 19472);
$l2 = ($t248 + $l22) & 0xFFFFFFFF;
$t249 = __loadI32((($l2 + 60) & 0xFFFFFFFF));
$l17 = $t249;
$t250 = !__ltu64($l17, $l23);
if ($t250) { break 1; }
$t251 = __loadI32($l19 + 19424);
$t252 = __loadI64($l19 + 19432);
$l25 = $t252;
F436::run(($l19 + 11328) & 0xFFFFFFFF, $l2, $l26, (($l25 === 0)) ? 1298368 : $t251, $l25);
$t253 = __loadI328U($l19 + 11328);
$t254 = ($t253 === 0);
if ($t254) { break 1; }
$t255 = F74::run(($l16 + (__mul32($l17, 24))) & 0xFFFFFFFF, 72, 2263002861);
__copy($__bloodpdfEngineM, $t255, $l4, 72);
} while (false);
$l24 = __add64($l24, 1);
$l22 = ($l22 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t256 = __loadI32($l19 + 19472);
$t257 = __loadI64($l19 + 19480);
$t258 = __loadI64($l19 + 19488);
F351::run($t256, $t257, $t258);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
__fill($__bloodpdfEngineM, ($l19 + 4424) & 0xFFFFFFFF, 0, 128);
do {
$t259 = __loadI64($l19 + 19432);
$t260 = ($t259 === 0);
if ($t260) { break 1; }
F437::run(($l19 + 4400) & 0xFFFFFFFF, $l26);
$t261 = __loadI64($l19 + 4416);
$l23 = $t261;
$t262 = __loadI64($l19 + 4408);
$l25 = $t262;
$l24 = $l25;
$t263 = __loadI32($l19 + 4400);
$l17 = $t263;
$l22 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t264 = ($l24 === 0);
if ($t264) { break 6; }
do {
$t265 = __loadI64($l19 + 19432);
$t266 = __loadI32((($l22 + 24) & 0xFFFFFFFF));
$l2 = $t266;
$t267 = !__ltu64($l2, $t265);
if ($t267) { break 1; }
$t268 = __loadI64($l22 + 16);
$l3 = $t268;
__storeI64($l19 + 4392, $l3);
$t269 = __loadI64($l22 + 8);
__storeI64($l19 + 4384, $t269);
$t270 = __loadI64($l22);
__storeI64($l19 + 4376, $t270);
do {
do {
$t271 = ($l3 > 0);
if ($t271) { break 1; }
$t272 = ($l3 !== -5764607523034234880);
if ($t272) { break 2; }
} while (false);
F73::run(($l19 + 4376) & 0xFFFFFFFF);
} while (false);
$t273 = __loadI32($l19 + 19424);
$t274 = __loadI32((((($t273 + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l2 = ($t274 + 1) & 0xFFFFFFFF;
$t275 = ($l2 === 0);
if ($t275) { break 8; }
$t276 = __loadI32($l19 + 4376);
$t277 = __loadI32($l19 + 4380);
$t278 = __loadI64($l19 + 4384);
$t279 = __loadI64($l19 + 4392);
F384::run(($l19 + 4424) & 0xFFFFFFFF, $t276, $t277, $t278, $t279, $l2);
} while (false);
$l24 = __add64($l24, -1);
$l22 = ($l22 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t280 = __loadI64($l19 + 19440);
$t281 = ($t280 === 0);
if ($t281) { break 7; }
break 6;
} while (false);
F45::run(1044859678, 661);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 693);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1044859678, 753);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F438::run($l17, $l25, $l23);
$t282 = __loadI64($l19 + 19440);
$t283 = (((int)(($t282 === 0))) === 0);
if ($t283) { break 2; }
break 3;
} while (false);
F45::run(1044859678, 807);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t284 = __loadI6432U($l19 + 19424);
F85::run($t284);
} while (false);
$l41 = 0;
__storeI64($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
$t285 = __loadI64($l7);
$l24 = $t285;
__storeI64($l7, 0);
$t286 = __loadI64($l7 + 8);
$l3 = $t286;
__storeI64($l7 + 8, 0);
$t287 = __loadI64($l7 + 16);
$l23 = $t287;
__storeI64($l7 + 16, 0);
$t288 = __loadI64($l19 + 11408);
__storeI64($l19 + 4192, $t288);
$t289 = __loadI64($l19 + 11416);
__storeI64($l19 + 4200, $t289);
$t290 = __loadI64($l19 + 11424);
__storeI64($l19 + 4208, $t290);
__storeI64($l19 + 4168, $l24);
__storeI64($l19 + 4176, $l3);
__storeI64($l19 + 4184, $l23);
$t291 = __loadI64($l19 + 19464);
__storeI64($l19 + 4232, $t291);
$t292 = __loadI64($l19 + 19456);
__storeI64($l19 + 4224, $t292);
$t293 = __loadI64($l19 + 19448);
__storeI64($l19 + 4216, $t293);
__storeI64($l19 + 19464, 0);
__storeI64($l19 + 19456, 0);
__storeI64($l19 + 19448, 0);
$t294 = __loadI32($l19 + 19888);
__storeI32($l19 + 4368, $t294);
$t295 = __loadI64($l19 + 19864);
$l24 = $t295;
$l37 = ((($l19 + 2640) & 0xFFFFFFFF) + 664) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l37, $l5, 312);
$l17 = 0;
__fill($__bloodpdfEngineM, $l5, 0, 312);
$l51 = ($l19 + 3864) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l51, $l1, 176);
__fill($__bloodpdfEngineM, $l1, 0, 176);
$l16 = ($l19 + 3616) & 0xFFFFFFFF;
$l22 = ($l19 + 18584) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l16, $l22, 248);
__fill($__bloodpdfEngineM, $l22, 0, 248);
$t296 = __loadI64($l27);
$l3 = $t296;
__storeI64($l27, 0);
$t297 = __loadI64($l27 + 8);
$l23 = $t297;
__storeI64($l27 + 8, 0);
$t298 = __loadI64($l27 + 16);
$l25 = $t298;
__storeI64($l27 + 16, 0);
__storeI64($l19 + 4256, $l25);
__storeI64($l19 + 4248, $l23);
__storeI64($l19 + 4240, $l3);
$t299 = __loadI64($l19 + 19520);
$l3 = $t299;
__storeI64($l19 + 19520, 0);
__storeI64($l19 + 4264, $l3);
$t300 = __loadI64($l19 + 19528);
$l3 = $t300;
__storeI64($l19 + 19528, 0);
__storeI64($l19 + 4272, $l3);
$t301 = __loadI64($l19 + 19536);
$l3 = $t301;
__storeI64($l19 + 19536, 0);
__storeI64($l19 + 4280, $l3);
$l22 = ($l19 + 16688) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l19 + 2640) & 0xFFFFFFFF, $l22, 664);
__fill($__bloodpdfEngineM, $l22, 0, 664);
$t302 = __loadI64($l15);
$l3 = $t302;
__storeI64($l15, 0);
$t303 = __loadI64($l15 + 8);
$l23 = $t303;
__storeI64($l15 + 8, 0);
$t304 = __loadI64($l15 + 16);
$l25 = $t304;
__storeI64($l15 + 16, 0);
$t305 = __loadI64($l19 + 19512);
__storeI64($l19 + 4304, $t305);
$t306 = __loadI64($l19 + 19504);
__storeI64($l19 + 4296, $t306);
$t307 = __loadI64($l19 + 19496);
__storeI64($l19 + 4288, $t307);
__storeI64($l19 + 19496, 0);
__storeI64($l19 + 19504, 0);
__storeI64($l19 + 19512, 0);
__storeI64($l19 + 4312, $l3);
__storeI64($l19 + 4320, $l23);
__storeI64($l19 + 4328, $l25);
$l52 = ($l19 + 4040) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l52, ($l19 + 4424) & 0xFFFFFFFF, 128);
__storeI64($l19 + 4360, $l24);
$t308 = __loadI64($l19 + 19752);
__storeI64($l19 + 4352, $t308);
$t309 = __loadI64($l19 + 19744);
__storeI64($l19 + 4344, $t309);
$t310 = __loadI64($l19 + 19736);
__storeI64($l19 + 4336, $t310);
__storeI64($l19 + 19736, 0);
__storeI64($l19 + 19744, 0);
__storeI64($l19 + 19752, 0);
F439::run(($l19 + 13000) & 0xFFFFFFFF);
$l4 = ($l19 + 4240) & 0xFFFFFFFF;
do {
$t311 = __loadI64($l19 + 4320);
$t312 = ($t311 !== 0);
if ($t312) { break 1; }
F440::run(($l19 + 13000) & 0xFFFFFFFF);
F441::run($l37);
__copy($__bloodpdfEngineM, $l37, ($l19 + 13000) & 0xFFFFFFFF, 312);
F442::run(($l19 + 13000) & 0xFFFFFFFF);
F443::run($l51);
__copy($__bloodpdfEngineM, $l51, ($l19 + 13000) & 0xFFFFFFFF, 176);
F444::run(($l19 + 13000) & 0xFFFFFFFF);
F445::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l19 + 13000) & 0xFFFFFFFF, 248);
$t313 = __loadI32($l19 + 4240);
$t314 = __loadI64($l19 + 4248);
$t315 = __loadI64($l19 + 4256);
F334::run($t313, $t314, $t315);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
} while (false);
$l22 = ($l19 + 4168) & 0xFFFFFFFF;
$t316 = __loadI64($l19 + 4176);
$l24 = $t316;
$t317 = F378::run($l12, $l13);
$l2 = $t317;
$t318 = __loadI32($l19 + 4336);
$t319 = __loadI64($l19 + 4344);
$l3 = $t319;
$t320 = F378::run((($l3 === 0)) ? 1298368 : $t318, $l3);
$l7 = $t320;
$l27 = (int)(($l7 > $l2));
$l3 = 0;
do {
$t321 = ($l24 === 0);
if ($t321) { break 1; }
F285::run($l19, 160, $l24, 3306154057);
$t322 = __loadI64($l19 + 4176);
$l41 = $t322;
$t323 = __loadI32($l19);
$l17 = $t323;
$t324 = __loadI64($l19 + 8);
$l3 = $t324;
} while (false);
$l40 = ($l19 + 4192) & 0xFFFFFFFF;
$l44 = ($l19 + 4216) & 0xFFFFFFFF;
$l53 = ($l19 + 4264) & 0xFFFFFFFF;
$l26 = ($l19 + 4288) & 0xFFFFFFFF;
$l50 = ($l19 + 4312) & 0xFFFFFFFF;
$l42 = ($l19 + 4336) & 0xFFFFFFFF;
$l48 = ($l27) ? $l7 : $l2;
$l7 = ($l24 & 0xFFFFFFFF);
$t325 = __loadI32($l19 + 4168);
$l38 = $t325;
__storeI64($l22 + 8, 0);
$t326 = __loadI64($l19 + 4184);
$l54 = $t326;
__storeI64($l22 + 16, 0);
__storeI64($l22, 0);
__storeI64($l19 + 2632, $l3);
__storeI64($l19 + 2624, 0);
__storeI32($l19 + 2620, 0);
__storeI32($l19 + 2616, $l17);
__storeI64($l19 + 2592, 0);
__storeI64($l19 + 2600, 0);
__storeI64($l19 + 2608, 0);
__storeI64($l19 + 2568, 0);
__storeI64($l19 + 2576, 0);
__storeI64($l19 + 2584, 0);
$l21 = ($l19 + 697) & 0xFFFFFFFF;
$l46 = ($l19 + 616) & 0xFFFFFFFF;
$l17 = ($l19 + 640) & 0xFFFFFFFF;
$t327 = __loadI3216U($l19 + 290);
$l34 = $t327;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t328 = ($l20 === $l41);
if ($t328) { break 1; }
$l2 = ($l20 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l19 + 728) & 0xFFFFFFFF, ($l38 + (__mul32($l2, 920))) & 0xFFFFFFFF, 920);
do {
$t329 = ($l54 !== 0);
if ($t329) { break 1; }
F446::run(($l19 + 728) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l19 + 1648) & 0xFFFFFFFF, ($l19 + 728) & 0xFFFFFFFF, 920);
$t330 = __loadI64($l19 + 4200);
$l24 = $t330;
$t331 = __ltu64($l20, $l24);
if ($t331) { break 2; }
__storeI3216($l19 + 290, $l34);
F48::run(1653077028, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI3216($l19 + 290, $l34);
$t332 = __loadI32($l19 + 2568);
$t333 = __loadI64($l19 + 2576);
$t334 = __loadI64($l19 + 2584);
F438::run($t332, $t333, $t334);
$t335 = __loadI32($l19 + 2592);
$t336 = __loadI64($l19 + 2600);
$t337 = __loadI64($l19 + 2608);
F326::run($t335, $t336, $t337);
$t338 = __loadI32($l19 + 4192);
$t339 = __loadI64($l19 + 4200);
$t340 = __loadI64($l19 + 4208);
F447::run($t338, $t339, $t340);
__storeI64($l40 + 16, 0);
__storeI64($l40 + 8, 0);
__storeI64($l40, 0);
$t341 = __loadI32($l19 + 4240);
$t342 = __loadI64($l19 + 4248);
$t343 = __loadI64($l19 + 4256);
F334::run($t341, $t342, $t343);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$t344 = __loadI32($l19 + 4264);
$t345 = __loadI64($l19 + 4272);
$t346 = __loadI64($l19 + 4280);
F448::run($t344, $t345, $t346);
__storeI64($l53 + 16, 0);
__storeI64($l53 + 8, 0);
__storeI64($l53, 0);
$t347 = __loadI32($l19 + 4288);
$t348 = __loadI64($l19 + 4296);
$t349 = __loadI64($l19 + 4304);
F352::run($t347, $t348, $t349);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
$t350 = __loadI32($l19 + 4312);
$t351 = __loadI64($l19 + 4320);
$t352 = __loadI64($l19 + 4328);
F329::run($t350, $t351, $t352);
__storeI64($l50 + 16, 0);
__storeI64($l50 + 8, 0);
__storeI64($l50, 0);
do {
$t353 = __loadI328U($l18);
$t354 = ($t353 !== 1);
if ($t354) { break 1; }
F449::run($l18);
} while (false);
$t355 = __loadI64(0 + 1298136);
$l24 = $t355;
$l3 = $l24 & 4294967295;
__storeI64(0 + 1298136, ((($l3 === 4294967295)) ? 4294967295 : (__add64($l3, 1))) | ($l24 & -4294967296));
F450::run($l38, ($l38) ? ((($l54 === 0)) ? $l41 : 0) : $l41, $l54);
__storeI6432(0 + 1298136, $l24);
$t356 = __loadI64($l44);
$l24 = $t356;
__storeI64($l44, 0);
__storeI64($l0 + 152, $l24);
$t357 = __loadI64($l44 + 8);
$l24 = $t357;
__storeI64($l44 + 8, 0);
__storeI64($l0 + 160, $l24);
$t358 = __loadI64($l44 + 16);
$l24 = $t358;
__storeI64($l44 + 16, 0);
__storeI64($l0 + 168, $l24);
__copy($__bloodpdfEngineM, $l0, $l52, 128);
__fill($__bloodpdfEngineM, $l52, 0, 128);
$t359 = __loadI64($l42 + 16);
__storeI64($l0 + 192, $t359);
$t360 = __loadI64($l42 + 8);
__storeI64($l0 + 184, $t360);
$t361 = __loadI64($l42);
__storeI64($l0 + 176, $t361);
__storeI64($l42, 0);
__storeI64($l42 + 8, 0);
__storeI64($l42 + 16, 0);
$t362 = __loadI64($l19 + 2616);
__storeI64($l0 + 128, $t362);
$t363 = __loadI64($l19 + 2624);
__storeI64($l0 + 136, $t363);
$t364 = __loadI64($l19 + 2632);
__storeI64($l0 + 144, $t364);
F451::run(($l19 + 2640) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l19 + 19904) & 0xFFFFFFFF;
return;
} while (false);
$t365 = __loadI32($l19 + 4192);
$l22 = $t365;
do {
$t366 = __loadI64($l19 + 4208);
$t367 = ($t366 !== 0);
if ($t367) { break 1; }
__storeI64($l19 + 13016, 0);
__storeI64($l19 + 13008, $l24);
__storeI32($l19 + 13004, 0);
__storeI32($l19 + 13000, $l22);
F452::run(($l19 + 13000) & 0xFFFFFFFF, $l24, $l24);
__storeI32($l19 + 4196, 0);
$t368 = __loadI64($l19 + 13016);
__storeI64($l19 + 4208, $t368);
$t369 = __loadI64($l19 + 13008);
__storeI64($l19 + 4200, $t369);
$t370 = __loadI32($l19 + 13000);
$l22 = $t370;
__storeI32($l19 + 4192, $l22);
} while (false);
$l22 = ($l22 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t371 = __loadI64($l22);
$l24 = $t371;
__storeI64($l22, 0);
$t372 = __loadI64($l22 + 8);
$l3 = $t372;
__storeI64($l22 + 8, 0);
$t373 = __loadI64($l22 + 16);
$l23 = $t373;
__storeI64($l22 + 16, 0);
__storeI64($l19 + 720, $l23);
__storeI64($l19 + 712, $l3);
__storeI64($l19 + 704, $l24);
do {
do {
$t374 = __loadI64($l19 + 4272);
$l24 = $t374;
$t375 = !__ltu64($l20, $l24);
if ($t375) { break 1; }
$t376 = __loadI32($l19 + 4264);
$l22 = $t376;
do {
$t377 = __loadI64($l19 + 4280);
$t378 = ($t377 !== 0);
if ($t378) { break 1; }
__storeI64($l19 + 13016, 0);
__storeI64($l19 + 13008, $l24);
__storeI32($l19 + 13004, 0);
__storeI32($l19 + 13000, $l22);
F453::run(($l19 + 13000) & 0xFFFFFFFF, $l24, $l24, 3306154057);
__storeI32($l19 + 4268, 0);
$t379 = __loadI64($l19 + 13016);
__storeI64($l19 + 4280, $t379);
$t380 = __loadI64($l19 + 13008);
__storeI64($l19 + 4272, $t380);
$t381 = __loadI32($l19 + 13000);
$l22 = $t381;
__storeI32($l19 + 4264, $l22);
} while (false);
$l22 = ($l22 + (__mul32($l2, 168))) & 0xFFFFFFFF;
$t382 = __loadI328U($l22);
$l2 = $t382;
__storeI328($l22, 0);
$t383 = ($l2 === 0);
if ($t383) { break 1; }
__copy($__bloodpdfEngineM, ($l19 + 296) & 0xFFFFFFFF, ($l22 + 8) & 0xFFFFFFFF, 120);
$t384 = __loadI3216U($l22 + 161);
__storeI3216($l19 + 292, $t384);
$t385 = __loadI328U($l22 + 163);
__storeI328($l19 + 294, $t385);
$t386 = __loadI3216U($l22 + 166);
$l34 = $t386;
$t387 = __loadI328U($l22 + 165);
$l15 = $t387;
$t388 = __loadI328U($l22 + 164);
$l2 = $t388;
$t389 = __loadI328U($l22 + 160);
$l27 = $t389;
$t390 = __loadI32($l22 + 156);
$l6 = $t390;
$t391 = __loadI32($l22 + 152);
$l5 = $t391;
$t392 = __loadI32($l22 + 148);
$l1 = $t392;
$t393 = __loadI32($l22 + 144);
$l8 = $t393;
$t394 = __loadF64($l22 + 136);
$l31 = $t394;
$t395 = __loadF64($l22 + 128);
$l32 = $t395;
break 2;
} while (false);
$l8 = 0;
__fill($__bloodpdfEngineM, ($l19 + 296) & 0xFFFFFFFF, 0, 120);
$l5 = 1;
$t396 = __loadF64($l19 + 2120);
$l31 = $t396;
$t397 = __loadF64($l19 + 2112);
$l32 = $t397;
$l1 = 0;
$l6 = 0;
$l27 = 0;
$l2 = 1;
$l15 = 0;
} while (false);
$l20 = __add64($l20, 1);
__copy($__bloodpdfEngineM, ($l19 + 544) & 0xFFFFFFFF, ($l19 + 296) & 0xFFFFFFFF, 120);
$t398 = __loadI3216U($l19 + 292);
__storeI3216($l21, $t398);
$t399 = __loadI328U($l19 + 294);
__storeI328($l21 + 2, $t399);
__storeI328($l19 + 696, $l27);
__storeI32($l19 + 692, $l6);
__storeI32($l19 + 688, $l5);
__storeI32($l19 + 684, $l1);
__storeI32($l19 + 680, $l8);
__storeF64($l19 + 672, $l31);
__storeF64($l19 + 664, $l32);
__storeI3216($l19 + 702, $l34);
__storeI328($l19 + 701, $l15);
__storeI328($l19 + 700, $l2);
$t400 = __loadI32($l19 + 640);
$t401 = __loadI64($l19 + 648);
$t402 = __loadI64($l19 + 656);
F454::run($t400, $t401, $t402);
$t403 = __loadI64($l19 + 720);
__storeI64($l17 + 16, $t403);
$t404 = __loadI64($l19 + 712);
__storeI64($l17 + 8, $t404);
$t405 = __loadI64($l19 + 704);
__storeI64($l17, $t405);
do {
do {
do {
do {
do {
$t406 = __loadI64($l19 + 1976);
$l3 = $t406;
$t407 = ($l3 !== 0);
if ($t407) { break 1; }
$t408 = F349::run($l9);
$t409 = (($t408 & 1) === 0);
if ($t409) { break 2; }
} while (false);
$l22 = ($l20 & 0xFFFFFFFF);
F455::run($l26, 0);
$t410 = __loadI64($l19 + 2320);
$l24 = $t410;
$t411 = (((int)(($l24 === 0))) === 0);
if ($t411) { break 2; }
$l39 = 0;
__storeI64($l19 + 536, 0);
__storeI64($l19 + 528, 0);
__storeI64($l19 + 520, 0);
$l2 = 0;
$t412 = __loadI32($l19 + 2592);
$l27 = $t412;
$t413 = __loadI64($l19 + 2600);
$l43 = $t413;
$l24 = 0;
break 3;
} while (false);
$t414 = (($l2 & 1) === 0);
if ($t414) { break 3; }
$t415 = (($l27 & 1) === 0);
if ($t415) { break 3; }
F455::run($l26, 0);
F456::run(($l19 + 2640) & 0xFFFFFFFF, ($l19 + 544) & 0xFFFFFFFF, $l26, $l11);
break 3;
} while (false);
$t416 = __loadI32($l19 + 2592);
$l27 = $t416;
$t417 = __loadI64($l19 + 2600);
$l43 = $t417;
$t418 = __loadI32($l19 + 2312);
F457::run(($l19 + 520) & 0xFFFFFFFF, (($l43 === 0)) ? 1298368 : $l27, $l43, $t418, $l24);
$t419 = __loadI64($l19 + 536);
$l39 = $t419;
$t420 = __loadI32($l19 + 520);
$l2 = $t420;
$t421 = __loadI64($l19 + 528);
$l24 = $t421;
} while (false);
$t422 = __loadI64($l19 + 3768);
__storeI64($l19 + 512, $t422);
$t423 = __loadI64($l19 + 3744);
__storeI64($l19 + 504, $t423);
$t424 = __loadI64($l19 + 3720);
__storeI64($l19 + 496, $t424);
$t425 = __loadI64($l19 + 3696);
__storeI64($l19 + 488, $t425);
$t426 = __loadI64($l19 + 3848);
__storeI64($l19 + 480, $t426);
$t427 = __loadI64($l19 + 3840);
__storeI64($l19 + 472, $t427);
$t428 = __loadI64($l19 + 3832);
__storeI64($l19 + 464, $t428);
$t429 = __loadI64($l19 + 4248);
$l49 = $t429;
$t430 = __loadI32($l19 + 1968);
$t431 = __loadI32($l19 + 2568);
$t432 = __loadI64($l19 + 2576);
$l23 = $t432;
$l15 = (($l23 === 0)) ? 1298368 : $t431;
$t433 = __loadI32($l19 + 2336);
$t434 = __loadI64($l19 + 2344);
$l25 = $t434;
$l6 = (($l25 === 0)) ? 1298368 : $t433;
$t435 = __loadI32($l19 + 2360);
$t436 = __loadI64($l19 + 2368);
$l36 = $t436;
$l5 = (($l36 === 0)) ? 1298368 : $t435;
F458::run($l18, (($l3 === 0)) ? 1298368 : $t430, $l3, $l22, $l7, $l15, $l23, $l6, $l25, $l5, $l36, $l50, $l37, $l51, $l16, $l4, $l11);
$t437 = __loadF64($l19 + 2472);
$t438 = __loadF64($l19 + 2480);
$t439 = __loadF64($l19 + 2520);
$t440 = __loadF64($l19 + 2528);
$l1 = (int)(($l24 === 0));
$l3 = ($l1) ? $l43 : $l24;
$t441 = __loadI32($l19 + 2264);
$t442 = __loadI64($l19 + 2272);
$l43 = $t442;
$t443 = __loadI32($l19 + 2288);
$t444 = __loadI64($l19 + 2296);
$l47 = $t444;
$t445 = __loadI32($l19 + 4312);
$t446 = __loadI64($l19 + 4320);
$l45 = $t446;
F459::run($l26, ($l19 + 728) & 0xFFFFFFFF, $t437, $t438, $t439, $t440, $l22, $l7, $l10, (($l3 === 0)) ? 1298368 : (($l1) ? $l27 : $l2), $l3, (($l43 === 0)) ? 1298368 : $t441, $l43, (($l47 === 0)) ? 1298368 : $t443, $l47, $l11, $l12, $l13, (($l45 === 0)) ? 1298368 : $t445, $l45, $l15, $l23, $l6, $l25, $l5, $l36, $l37, $l51, $l16, $l4);
F326::run($l2, $l24, $l39);
F460::run($l16, ($l19 + 464) & 0xFFFFFFFF);
F461::run($l4, $l49);
__storeI64($l19 + 456, 0);
__storeI64($l19 + 448, 0);
__storeI64($l19 + 440, 0);
F462::run($l14, ($l19 + 728) & 0xFFFFFFFF, $l22, $l7, $l48, $l11, $l26, ($l19 + 440) & 0xFFFFFFFF);
$t447 = __loadI64($l19 + 456);
$l36 = $t447;
$t448 = __loadI64($l19 + 448);
$l43 = $t448;
$l24 = $l43;
$t449 = __loadI32($l19 + 440);
$l27 = $t449;
$l22 = $l27;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t450 = ($l24 === 0);
if ($t450) { break 2; }
$t451 = __loadI64((($l22 + 32) & 0xFFFFFFFF));
$l3 = $t451;
$t452 = __loadI64((($l22 + 40) & 0xFFFFFFFF));
$l23 = $t452;
$t453 = __loadI64((($l22 + 48) & 0xFFFFFFFF));
$l25 = $t453;
$t454 = __loadF64($l22);
$l31 = $t454;
$t455 = __loadF64($l22 + 8);
$l32 = $t455;
$t456 = __loadF64($l22 + 16);
$l28 = $t456;
$t457 = __loadF64($l22 + 24);
$l35 = $t457;
$t458 = F283::run($l17, 72, 3306154057);
$l2 = $t458;
__storeF64($l2 + 24, $l35);
__storeF64($l2 + 16, $l28);
__storeF64($l2 + 8, $l32);
__storeF64($l2, $l31);
__storeI64($l2 + 56, $l25);
__storeI64($l2 + 48, $l23);
__storeI64($l2 + 40, $l3);
__storeI32($l2 + 64, 0);
__storeI328($l2 + 32, 0);
$t459 = __loadI64($l19 + 648);
__storeI64($l19 + 648, __add64($t459, 1));
$l24 = __add64($l24, -1);
$l22 = ($l22 + 64) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t460 = __loadI64(0 + 1298136);
$l24 = $t460;
$l3 = $l24 & 4294967295;
__storeI64(0 + 1298136, ((($l3 === 4294967295)) ? 4294967295 : (__add64($l3, 1))) | ($l24 & -4294967296));
F351::run($l27, ($l27) ? ((($l36 === 0)) ? $l43 : 0) : $l43, $l36);
__storeI6432(0 + 1298136, $l24);
do {
$t461 = __loadI328U($l19 + 700);
$t462 = ($t461 !== 1);
if ($t462) { break 1; }
F456::run(($l19 + 2640) & 0xFFFFFFFF, ($l19 + 544) & 0xFFFFFFFF, $l26, $l11);
break 2;
} while (false);
$t463 = __loadI64($l26);
$l24 = $t463;
__storeI64($l26, 0);
$t464 = __loadI64($l26 + 8);
$l3 = $t464;
__storeI64($l26 + 8, 0);
$t465 = __loadI64($l26 + 16);
$l23 = $t465;
__storeI64($l26 + 16, 0);
__storeI64($l19 + 432, $l23);
__storeI64($l19 + 424, $l3);
__storeI64($l19 + 416, $l24);
F463::run($l46, ($l19 + 416) & 0xFFFFFFFF);
} while (false);
$t466 = __loadI32($l19 + 2288);
$t467 = __loadI64($l19 + 2296);
$l24 = $t467;
$t468 = __loadI32($l19 + 2360);
$t469 = __loadI64($l19 + 2368);
$l3 = $t469;
F464::run(($l19 + 2592) & 0xFFFFFFFF, ($l19 + 2568) & 0xFFFFFFFF, (($l24 === 0)) ? 1298368 : $t466, $l24, (($l3 === 0)) ? 1298368 : $t468, $l3);
F427::run(($l19 + 1648) & 0xFFFFFFFF);
$t470 = F68::run(($l19 + 2616) & 0xFFFFFFFF, 160, 3306154057);
__copy($__bloodpdfEngineM, $t470, ($l19 + 544) & 0xFFFFFFFF, 160);
continue 1;
}
}
}
