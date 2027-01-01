<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F897 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l37, $l38, $l39) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l63 = 0.0;
$l64 = 0.0;
$l65 = 0;
$l66 = 0;
$l67 = 0;
$l68 = 0;
$l69 = 0;
$l70 = 0;
$l71 = 0;
$l72 = 0.0;
$l40 = ($__bloodpdfEngineG0 - 2656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l40;
$l41 = 0;
__storeI64($l40 + 2024, 0);
__storeI64($l40 + 2016, 0);
__storeI64($l40 + 2008, 0);
__storeI64($l40 + 2000, 0);
$l42 = $l25 & 1;
$l43 = $l24 & 1;
$l44 = $l22 & 1;
$l45 = $l21 & 1;
$t0 = __loadI32($l3);
$l46 = $t0;
$t1 = __loadI64($l3 + 8);
$l47 = $t1;
$l48 = ($l40 + 304) & 0xFFFFFFFF;
$l49 = ($l40 + 800) & 0xFFFFFFFF;
$l50 = ($l40 + 872) & 0xFFFFFFFF;
$l51 = ($l40 + 856) & 0xFFFFFFFF;
$l52 = ($l40 + 840) & 0xFFFFFFFF;
$l53 = ($l40 + 824) & 0xFFFFFFFF;
$l54 = ($l40 + 608) & 0xFFFFFFFF;
$l55 = ($l40 + 488) & 0xFFFFFFFF;
$l56 = ($l40 + 656) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t2 = ($l41 !== $l47);
if ($t2) { break 1; }
$l57 = 0;
break 3;
} while (false);
$l58 = __add64($l41, 1);
$l59 = ($l46 + (((($l41 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t3 = __loadI64($l59 + 8);
$l60 = __add64($t3, 1);
$l61 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l57 = ($l61 + 28) & 0xFFFFFFFF;
do {
$l60 = __add64($l60, -1);
$t4 = (((int)(($l60 === 0))) === 0);
if ($t4) { break 1; }
$l41 = $l58;
continue 3;
} while (false);
$t5 = __loadI32($l59);
$l62 = ($t5 + $l61) & 0xFFFFFFFF;
$l61 = $l57;
$t6 = __loadI3216U($l62);
$t7 = ($t6 < 2);
if ($t7) { continue 1; }
break;
}
break;
}
$l57 = (int)(__ltu64($l41, $l47));
} while (false);
do {
do {
do {
do {
do {
$l62 = (int)(($l5 === 0));
$t8 = ($l62 === 0);
if ($t8) { break 1; }
$l63 = 0.0;
break 2;
} while (false);
$l61 = $l4;
do {
$t9 = (($l22 & 1) === 0);
if ($t9) { break 1; }
$l60 = __add64($l7, -1);
$t10 = __ltu64($l7, $l60);
if ($t10) { break 4; }
$t11 = !__ltu64($l60, $l5);
if ($t11) { break 3; }
$l61 = ($l4 + (((($l60 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$t12 = __loadF64($l61);
$l63 = $t12;
} while (false);
do {
$t13 = __loadI328U($l3 + 37);
$t14 = ($t13 !== 1);
if ($t14) { break 1; }
$l61 = 0;
$l60 = 0;
do {
$t15 = ($l47 === 0);
if ($t15) { break 1; }
F78::run(($l40 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
$t16 = __loadI32($l40 + 8);
$l61 = $t16;
$t17 = __loadI64($l40 + 24);
$l60 = $t17;
} while (false);
__storeI64($l40 + 2648, $l60);
__storeI64($l40 + 2640, 0);
__storeI32($l40 + 2636, 0);
__storeI32($l40 + 2632, $l61);
$l61 = ($l46 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t18 = ($l47 !== 0);
if ($t18) { break 1; }
$t19 = __loadI32($l3);
$t20 = __loadI64($l3 + 8);
$t21 = __loadI64($l3 + 16);
F1108::run($t19, $t20, $t21);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
__storeI64($l40 + 1304, 0);
__storeF64($l40 + 1296, $l34);
__storeI64($l40 + 1288, 0);
__storeF64($l40 + 1280, $l63);
$t22 = __loadI328U($l3 + 36);
$t23 = __loadI32($l3 + 32);
F145::run($l0, $t22, ($l40 + 1280) & 0xFFFFFFFF, $t23, 0, 0, 0, ($l40 + 2632) & 0xFFFFFFFF);
break 6;
} while (false);
$l57 = 0;
do {
$t24 = __loadI32($l61);
$l62 = $t24;
$t25 = ($l62 === 4294967295);
if ($t25) { break 1; }
$t26 = __loadI64($l1 + 1424);
$t27 = !__ltu64($l62, $t26);
if ($t27) { break 1; }
$t28 = __loadI32($l1 + 1416);
$t29 = __loadI32((($t28 + (($l62 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l57 = $t29;
} while (false);
__storeI64($l40 + 1112, 0);
__storeI64($l40 + 1104, 0);
__storeI64($l40 + 1096, 0);
__storeI64($l40 + 1336, 0);
__storeF64($l40 + 1328, $l34);
__storeI64($l40 + 1320, 0);
__storeF64($l40 + 1312, $l63);
F145::run(($l40 + 992) & 0xFFFFFFFF, 10, ($l40 + 1312) & 0xFFFFFFFF, $l57, 0, 0, 0, ($l40 + 1096) & 0xFFFFFFFF);
$l47 = __add64($l47, -1);
$l61 = ($l61 + 32) & 0xFFFFFFFF;
F114::run(($l40 + 2632) & 0xFFFFFFFF, ($l40 + 992) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
do {
$t30 = (($l23 & 1) === 0);
if ($t30) { break 1; }
$t31 = __loadI328U($l3 + 36);
$t32 = ($t31 !== 8);
if ($t32) { break 1; }
$t33 = __ltu64($l47, 128);
if ($t33) { break 1; }
$t34 = __loadI64($l1 + 264);
$t35 = __loadI32($l3 + 32);
$l57 = $t35;
$t36 = !__ltu64($l57, $t34);
if ($t36) { break 2; }
$t37 = __loadI32($l1 + 256);
$t38 = __loadI32((((($t37 + (__mul32($l57, 3128))) & 0xFFFFFFFF) + 3024) & 0xFFFFFFFF));
$l59 = $t38;
$l61 = 0;
$l60 = 0;
do {
$t39 = $l62;
if ($t39) { break 1; }
F78::run(($l40 + 200) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 378967519);
$t40 = __loadI32($l40 + 200);
$l61 = $t40;
$t41 = __loadI64($l40 + 216);
$l60 = $t41;
} while (false);
__storeI64($l40 + 2624, $l60);
__storeI64($l40 + 2616, 0);
__storeI32($l40 + 2612, 0);
__storeI32($l40 + 2608, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l5 === 0);
if ($t42) { break 2; }
$t43 = __loadF64($l4);
F894::run(($l40 + 2608) & 0xFFFFFFFF, $t43);
$l5 = __add64($l5, -1);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t44 = ($l7 === 0);
if ($t44) { break 1; }
F78::run(($l40 + 176) & 0xFFFFFFFF, 0, 0, 0, 8, $l7, 0, 378967519);
$t45 = __loadI32($l40 + 176);
$l61 = $t45;
$t46 = __loadI64($l40 + 192);
$l60 = $t46;
} while (false);
__storeI64($l40 + 2600, $l60);
__storeI64($l40 + 2592, 0);
__storeI32($l40 + 2588, 0);
__storeI32($l40 + 2584, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t47 = ($l7 === 0);
if ($t47) { break 2; }
$t48 = __loadF64($l6);
F894::run(($l40 + 2584) & 0xFFFFFFFF, $t48);
$l7 = __add64($l7, -1);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t49 = ($l9 === 0);
if ($t49) { break 1; }
F78::run(($l40 + 152) & 0xFFFFFFFF, 0, 0, 0, 8, $l9, 0, 378967519);
$t50 = __loadI32($l40 + 152);
$l61 = $t50;
$t51 = __loadI64($l40 + 168);
$l60 = $t51;
} while (false);
__storeI64($l40 + 2576, $l60);
__storeI64($l40 + 2568, 0);
__storeI32($l40 + 2564, 0);
__storeI32($l40 + 2560, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = ($l9 === 0);
if ($t52) { break 2; }
$t53 = __loadF64($l8);
F894::run(($l40 + 2560) & 0xFFFFFFFF, $t53);
$l9 = __add64($l9, -1);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t54 = ($l11 === 0);
if ($t54) { break 1; }
F78::run(($l40 + 128) & 0xFFFFFFFF, 0, 0, 0, 1, $l11, 0, 378967519);
$t55 = __loadI32($l40 + 128);
$l61 = $t55;
$t56 = __loadI64($l40 + 144);
$l60 = $t56;
} while (false);
__storeI64($l40 + 2552, $l60);
__storeI64($l40 + 2544, 0);
__storeI32($l40 + 2540, 0);
__storeI32($l40 + 2536, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t57 = ($l11 === 0);
if ($t57) { break 2; }
$t58 = __loadI328U($l10);
F908::run(($l40 + 2536) & 0xFFFFFFFF, $t58);
$l11 = __add64($l11, -1);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t59 = ($l13 === 0);
if ($t59) { break 1; }
F78::run(($l40 + 104) & 0xFFFFFFFF, 0, 0, 0, 4, $l13, 0, 378967519);
$t60 = __loadI32($l40 + 104);
$l61 = $t60;
$t61 = __loadI64($l40 + 120);
$l60 = $t61;
} while (false);
__storeI64($l40 + 2528, $l60);
__storeI64($l40 + 2520, 0);
__storeI32($l40 + 2516, 0);
__storeI32($l40 + 2512, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l13 === 0);
if ($t62) { break 2; }
$t63 = __loadI32($l12);
F2440::run(($l40 + 2512) & 0xFFFFFFFF, $t63);
$l13 = __add64($l13, -1);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t64 = ($l15 === 0);
if ($t64) { break 1; }
F78::run(($l40 + 80) & 0xFFFFFFFF, 0, 0, 0, 4, $l15, 0, 378967519);
$t65 = __loadI32($l40 + 80);
$l61 = $t65;
$t66 = __loadI64($l40 + 96);
$l60 = $t66;
} while (false);
__storeI64($l40 + 2504, $l60);
__storeI64($l40 + 2496, 0);
__storeI32($l40 + 2492, 0);
__storeI32($l40 + 2488, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l15 === 0);
if ($t67) { break 2; }
$t68 = __loadI32($l14);
F133::run(($l40 + 2488) & 0xFFFFFFFF, $t68);
$l15 = __add64($l15, -1);
$l14 = ($l14 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t69 = ($l27 === 0);
if ($t69) { break 1; }
F78::run(($l40 + 56) & 0xFFFFFFFF, 0, 0, 0, 16, $l27, 0, 378967519);
$t70 = __loadI32($l40 + 56);
$l61 = $t70;
$t71 = __loadI64($l40 + 72);
$l60 = $t71;
} while (false);
__storeI64($l40 + 2480, $l60);
__storeI64($l40 + 2472, 0);
__storeI32($l40 + 2468, 0);
__storeI32($l40 + 2464, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t72 = ($l27 === 0);
if ($t72) { break 2; }
$t73 = F74::run(($l40 + 2464) & 0xFFFFFFFF, 16, 378967519);
$l61 = $t73;
$t74 = __loadI64($l26 + 8);
__storeI64($l61 + 8, $t74);
$t75 = __loadI64($l26);
__storeI64($l61, $t75);
$l27 = __add64($l27, -1);
$l26 = ($l26 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = 0;
$l60 = 0;
do {
$t76 = ($l29 === 0);
if ($t76) { break 1; }
F78::run(($l40 + 32) & 0xFFFFFFFF, 0, 0, 0, 16, $l29, 0, 378967519);
$t77 = __loadI32($l40 + 32);
$l61 = $t77;
$t78 = __loadI64($l40 + 48);
$l60 = $t78;
} while (false);
__storeI64($l40 + 2456, $l60);
__storeI64($l40 + 2448, 0);
__storeI32($l40 + 2444, 0);
__storeI32($l40 + 2440, $l61);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l29 === 0);
if ($t79) { break 2; }
$t80 = F74::run(($l40 + 2440) & 0xFFFFFFFF, 16, 378967519);
$l61 = $t80;
$t81 = __loadI64($l28 + 8);
__storeI64($l61 + 8, $t81);
$t82 = __loadI64($l28);
__storeI64($l61, $t82);
$l29 = __add64($l29, -1);
$l28 = ($l28 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l40 + 408, 0);
$t83 = __loadI32($l1 + 3400);
$l61 = $t83;
__fill($__bloodpdfEngineM, $l56, 0, 96);
$t84 = __loadI64($l3 + 16);
__storeI64($l55 + 16, $t84);
$t85 = __loadI64($l3 + 8);
__storeI64($l55 + 8, $t85);
$t86 = __loadI64($l3);
__storeI64($l55, $t86);
__storeI64($l3, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3 + 16, 0);
$t87 = __loadI64($l40 + 2512);
__storeI64($l54, $t87);
$t88 = __loadI64($l40 + 2520);
__storeI64($l54 + 8, $t88);
$t89 = __loadI64($l40 + 2528);
__storeI64($l54 + 16, $t89);
$t90 = __loadI64($l30);
__storeI64($l53, $t90);
$t91 = __loadI64($l30 + 8);
__storeI64($l53 + 8, $t91);
$t92 = __loadI64($l31 + 8);
__storeI64($l52 + 8, $t92);
$t93 = __loadI64($l31);
__storeI64($l52, $t93);
$t94 = __loadI64($l32 + 8);
__storeI64($l51 + 8, $t94);
$t95 = __loadI64($l32);
__storeI64($l51, $t95);
$t96 = __loadI64($l33 + 8);
__storeI64($l50 + 8, $t96);
$t97 = __loadI64($l33);
__storeI64($l50, $t97);
$t98 = __loadI64($l36 + 16);
__storeI64($l49 + 16, $t98);
$t99 = __loadI64($l36 + 8);
__storeI64($l49 + 8, $t99);
$t100 = __loadI64($l36);
__storeI64($l49, $t100);
$l62 = ($l1 + 3392) & 0xFFFFFFFF;
do {
do {
$t101 = __loadI64($l40 + 816);
$l60 = $t101;
$t102 = ($l60 > 0);
if ($t102) { break 1; }
$t103 = ($l60 !== -5764607523034234880);
if ($t103) { break 2; }
} while (false);
F73::run($l49);
} while (false);
__storeI64($l40 + 896, 0);
__storeI64($l40 + 888, 0);
$t104 = __loadI64($l40 + 2608);
__storeI64($l40 + 512, $t104);
$t105 = __loadI64($l40 + 2616);
__storeI64($l40 + 520, $t105);
$t106 = __loadI64($l40 + 2624);
__storeI64($l40 + 528, $t106);
$t107 = __loadI64($l40 + 2584);
__storeI64($l40 + 536, $t107);
$t108 = __loadI64($l40 + 2592);
__storeI64($l40 + 544, $t108);
$t109 = __loadI64($l40 + 2600);
__storeI64($l40 + 552, $t109);
$t110 = __loadI64($l40 + 2560);
__storeI64($l40 + 560, $t110);
$t111 = __loadI64($l40 + 2568);
__storeI64($l40 + 568, $t111);
$t112 = __loadI64($l40 + 2576);
__storeI64($l40 + 576, $t112);
__storeI32($l40 + 968, $l18);
__storeI32($l40 + 972, $l57);
__storeI64($l40 + 904, 0);
__storeI64($l40 + 912, 0);
__storeI64($l40 + 920, 0);
__storeI32($l40 + 980, 0);
$t113 = __loadI64($l40 + 2552);
__storeI64($l40 + 600, $t113);
$t114 = __loadI64($l40 + 2544);
__storeI64($l40 + 592, $t114);
$t115 = __loadI64($l40 + 2536);
__storeI64($l40 + 584, $t115);
$t116 = __loadI64($l40 + 2488);
__storeI64($l40 + 632, $t116);
$t117 = __loadI64($l40 + 2496);
__storeI64($l40 + 640, $t117);
$t118 = __loadI64($l40 + 2504);
__storeI64($l40 + 648, $t118);
__storeI328($l40 + 987, $l42);
__storeI328($l40 + 986, $l43);
__storeI328($l40 + 985, $l44);
__storeI328($l40 + 984, $l45);
__storeF64($l40 + 936, $l20);
__storeF64($l40 + 928, $l19);
$t119 = __loadI64($l40 + 2464);
__storeI64($l40 + 752, $t119);
$t120 = __loadI64($l40 + 2472);
__storeI64($l40 + 760, $t120);
$t121 = __loadI64($l40 + 2480);
__storeI64($l40 + 768, $t121);
$t122 = __loadI64($l40 + 2456);
__storeI64($l40 + 792, $t122);
$t123 = __loadI64($l40 + 2448);
__storeI64($l40 + 784, $t123);
$t124 = __loadI64($l40 + 2440);
__storeI64($l40 + 776, $t124);
__storeI32($l40 + 976, $l59);
__storeF64($l40 + 960, $l63);
__storeF64($l40 + 952, $l35);
__storeF64($l40 + 944, $l34);
$t125 = F74::run($l62, 584, 378967519);
__copy($__bloodpdfEngineM, $t125, ($l40 + 408) & 0xFFFFFFFF, 584);
__storeF64($l40 + 1272, __u64tof((__mul64($l47, 20))));
__storeF64($l40 + 1264, $l34);
__storeI64($l40 + 1256, 0);
__storeF64($l40 + 1248, $l63);
__storeI64($l40 + 1008, 0);
__storeI64($l40 + 1000, 0);
__storeI64($l40 + 992, 0);
F145::run(($l40 + 2336) & 0xFFFFFFFF, 8, ($l40 + 1248) & 0xFFFFFFFF, $l57, 0, $l61, 0, ($l40 + 992) & 0xFFFFFFFF);
__storeI328($l40 + 2439, 1);
__copy($__bloodpdfEngineM, $l0, ($l40 + 2336) & 0xFFFFFFFF, 104);
break 5;
} while (false);
$l60 = 0;
__storeI64($l40 + 2328, 0);
__storeI64($l40 + 2320, 0);
__storeI64($l40 + 2312, 0);
do {
do {
$t126 = $l57;
if ($t126) { break 1; }
$l61 = 0;
do {
$t127 = ($l47 === 0);
if ($t127) { break 1; }
F78::run(($l40 + 272) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
$t128 = __loadI32($l40 + 272);
$l61 = $t128;
$t129 = __loadI64($l40 + 288);
$l60 = $t129;
} while (false);
__storeI64($l40 + 2304, $l60);
$l60 = 0;
__storeI64($l40 + 2296, 0);
__storeI32($l40 + 2292, 0);
__storeI32($l40 + 2288, $l61);
$l61 = ($l46 + 28) & 0xFFFFFFFF;
$l64 = 0.0;
$l41 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t130 = ($l47 !== $l60);
if ($t130) { break 1; }
do {
$t131 = __loadI64($l40 + 2328);
$t132 = ($t131 === 0);
if ($t132) { break 1; }
$t133 = __loadI6432U($l40 + 2312);
F85::run($t133);
} while (false);
$t134 = __loadI32($l3);
$t135 = __loadI64($l3 + 8);
$t136 = __loadI64($l3 + 16);
F1108::run($t134, $t135, $t136);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t137 = (((int)(($l41 === 0))) === 0);
if ($t137) { break 3; }
$l64 = 0.0;
break 4;
} while (false);
$l58 = __add64($l38, $l60);
$t138 = __ltu64($l58, $l38);
if ($t138) { break 5; }
$t139 = __loadI328U($l61);
$l57 = $t139;
F1107::run(($l40 + 2184) & 0xFFFFFFFF, $l1, $l2, $l46, $l47, $l60, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l34, $l35, $l36, $l63, $l64, ($l40 + 2312) & 0xFFFFFFFF, $l37, $l58, $l39);
$t140 = __loadF64($l40 + 2208);
$l64 = ($l57) ? $l64 : ($l20 + ($l64 + $t140));
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l60 = __add64($l60, 1);
$l41 = __add64($l41, (($l57 ^ 1)));
F114::run(($l40 + 2288) & 0xFFFFFFFF, ($l40 + 2184) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t141 = F152::run(0.0, $l64 - $l20);
$l64 = $t141;
} while (false);
__storeF64($l40 + 1240, $l64);
__storeF64($l40 + 1232, $l34);
__storeI64($l40 + 1224, 0);
__storeF64($l40 + 1216, $l63);
$t142 = __loadI328U($l3 + 36);
$t143 = __loadI32($l3 + 32);
$l61 = $t143;
F145::run(($l40 + 2080) & 0xFFFFFFFF, $t142, ($l40 + 1216) & 0xFFFFFFFF, $l61, 0, 0, 0, ($l40 + 2288) & 0xFFFFFFFF);
$t144 = __loadI328U($l3 + 24);
F2473::run($l1, $l2, ($l40 + 2080) & 0xFFFFFFFF, $t144, $l61, 0, $l16, $l17, $l20);
do {
$t145 = __loadI648U($l3 + 24);
$t146 = ($t145 !== 1);
if ($t146) { break 1; }
F907::run($l1, $l2, ($l40 + 2080) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l40 + 2080) & 0xFFFFFFFF, 104);
break 6;
} while (false);
$t147 = F270::run($l47, 8, 378967519);
$l65 = $t147;
$t148 = F270::run($l47, 1, 378967519);
$l66 = $t148;
$t149 = F270::run($l47, 1, 378967519);
$l67 = $t149;
F78::run(($l40 + 248) & 0xFFFFFFFF, 0, 0, 0, 24, $l47, 0, 378967519);
__storeI64($l40 + 2064, 0);
__storeI32($l40 + 2060, 0);
$t150 = __loadI64($l40 + 264);
__storeI64($l40 + 2072, $t150);
$t151 = __loadI64($l40 + 248);
__storeI6432($l40 + 2056, $t151);
F78::run(($l40 + 224) & 0xFFFFFFFF, 0, 0, 0, 104, $l47, 0, 378967519);
__storeI64($l40 + 2040, 0);
__storeI32($l40 + 2036, 0);
$t152 = __loadI64($l40 + 240);
__storeI64($l40 + 2048, $t152);
$t153 = __loadI64($l40 + 224);
__storeI6432($l40 + 2032, $t153);
$l23 = ($l65 & 0xFFFFFFFF);
$l55 = ($l66 & 0xFFFFFFFF);
$l50 = ($l67 & 0xFFFFFFFF);
$l54 = ($l46 + 60) & 0xFFFFFFFF;
$l68 = 0;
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
$t154 = ($l47 !== $l68);
if ($t154) { break 1; }
do {
$t155 = __loadI64($l40 + 2328);
$t156 = ($t155 === 0);
if ($t156) { break 1; }
$t157 = __loadI6432U($l40 + 2312);
F85::run($t157);
} while (false);
$l15 = 0;
__storeI64($l40 + 1968, 0);
__storeI64($l40 + 1960, 0);
__storeI64($l40 + 1952, 0);
$t158 = __loadI32($l40 + 2056);
$l10 = $t158;
$t159 = __loadI64($l40 + 2064);
$l68 = $t159;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = $l15;
$t160 = ($l47 === $l29);
if ($t160) { break 3; }
$l15 = __add64($l29, 1);
$l61 = ($l29 & 0xFFFFFFFF);
$l62 = ($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t161 = __loadI328U($l62 + 28);
$t162 = $t161;
if ($t162) { continue 1; }
$l41 = __sub64($l47, $l29);
$l57 = 24;
$l28 = ($l10 + (__mul32($l61, 24))) & 0xFFFFFFFF;
$t163 = __loadI64($l62 + 8);
$l27 = $t163;
$l60 = 0;
$l61 = 22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t164 = ($l27 === $l60);
if ($t164) { continue 2; }
do {
$t165 = __loadI32($l62);
$t166 = __loadI6416U((($t165 + $l61) & 0xFFFFFFFF));
$l58 = $t166;
$l58 = (__ltu64($l41, $l58)) ? $l41 : $l58;
$t167 = __ltu64($l58, 2);
if ($t167) { break 1; }
$t168 = !__ltu64($l29, $l68);
if ($t168) { break 6; }
$t169 = __loadI64($l28 + 8);
$t170 = !__ltu64($l60, $t169);
if ($t170) { break 1; }
$t171 = __loadI32($l28);
$t172 = __loadF64((($t171 + $l57) & 0xFFFFFFFF));
$l64 = $t172;
$t173 = F68::run(($l40 + 1952) & 0xFFFFFFFF, 32, 378967519);
$l59 = $t173;
__storeF64($l59 + 24, $l64);
__storeI64($l59 + 16, $l58);
__storeI64($l59 + 8, __add64($l58, $l29));
__storeI64($l59, $l29);
} while (false);
$l60 = __add64($l60, 1);
$l61 = ($l61 + 28) & 0xFFFFFFFF;
$l57 = ($l57 + 104) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l49 = ($l68 & 0xFFFFFFFF);
$l62 = ($l46 + (($l49 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t174 = __loadI328U($l62 + 28);
$t175 = ($t174 !== 1);
if ($t175) { break 3; }
$l69 = __sub64($l47, $l68);
$t176 = __loadI64($l62 + 8);
$l70 = $t176;
$l58 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t177 = ($l58 === $l70);
if ($t177) { break 2; }
$l61 = ($l58 & 0xFFFFFFFF);
$l58 = __add64($l58, 1);
$t178 = __loadI32($l62);
$t179 = __loadI6416U((((($t178 + (__mul32($l61, 28))) & 0xFFFFFFFF) + 22) & 0xFFFFFFFF));
$l60 = $t179;
$l60 = (__ltu64($l69, $l60)) ? $l69 : $l60;
$t180 = __ltu64($l60, 2);
if ($t180) { continue 1; }
$l41 = __add64($l60, $l68);
$l60 = $l68;
$l61 = $l54;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l57 = ($l61 + 32) & 0xFFFFFFFF;
$l60 = __add64($l60, 1);
$t181 = !__ltu64($l60, $l41);
if ($t181) { continue 2; }
$t182 = __loadI328U($l61);
$l59 = $t182;
$l61 = $l57;
$t183 = $l59;
if ($t183) { continue 1; }
break 6;
}
break;
}
} while (false);
$t184 = __loadI328U($l1 + 3659);
$t185 = $t184;
if ($t185) { break 3; }
__storeI64((($l23 + (($l49 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
$t186 = F74::run(($l40 + 2056) & 0xFFFFFFFF, 24, 378967519);
$l61 = $t186;
__storeI64($l61 + 16, 0);
__storeI64($l61 + 8, 0);
__storeI64($l61, 0);
break 4;
} while (false);
$t187 = __loadI64($l40 + 1960);
$l69 = $t187;
$l13 = (__ltu64(1, $l69)) ? $l69 : 1;
$l62 = 0;
$t188 = __loadI32($l40 + 1952);
$l59 = $t188;
$l60 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t189 = ($l60 !== $l13);
if ($t189) { break 1; }
$l28 = ($l46 + 28) & 0xFFFFFFFF;
$l25 = ($l46 + 4294967292) & 0xFFFFFFFF;
$l26 = ($l46 + 60) & 0xFFFFFFFF;
$l14 = ($l50 + 1) & 0xFFFFFFFF;
$l8 = ($l23 + 8) & 0xFFFFFFFF;
$l11 = 0;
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
$t190 = ($l11 === $l69);
if ($t190) { break 1; }
$l61 = ($l59 + (((($l11 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t191 = __loadI64($l61);
$l13 = $t191;
$l29 = (__ltu64($l47, $l13)) ? $l13 : $l47;
$t192 = __loadI64($l61 + 8);
$l27 = $t192;
$l58 = (__ltu64($l27, $l13)) ? $l13 : $l27;
$l11 = __add64($l11, 1);
$t193 = __loadF64($l61 + 24);
$l35 = $t193;
$l64 = 0.0;
$l41 = 0;
$l60 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l28 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t194 = ($l58 === $l60);
if ($t194) { break 5; }
$t195 = ($l29 === $l60);
if ($t195) { break 4; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = __add64($l60, 1);
$t196 = __loadI328U($l61);
$l62 = $t196;
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$t197 = $l62;
if ($t197) { continue 1; }
break;
}
$l41 = __add64($l41, 1);
$t198 = __loadF64((($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l64 = $l64 + $t198;
continue 1;
}
} while (false);
do {
$t199 = __loadI64($l40 + 1968);
$t200 = ($t199 === 0);
if ($t200) { break 1; }
F85::run($l59);
} while (false);
F85::run($l67 & 4294967295);
F85::run($l66 & 4294967295);
$l24 = ($l37 + 8) & 0xFFFFFFFF;
$l25 = ($l1 + 3080) & 0xFFFFFFFF;
$l35 = 0.0;
$t201 = __loadI64($l40 + 2072);
$l71 = $t201;
$l9 = $l47;
$l11 = 0;
$l67 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l70 = (__ltu64($l9, $l11)) ? $l11 : $l9;
$l26 = ($l46 + 28) & 0xFFFFFFFF;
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
$t202 = ($l11 === $l68);
if ($t202) { break 1; }
$t203 = ($l11 !== $l70);
if ($t203) { break 2; }
F48::run(189483759, 1137);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l65 & 4294967295);
$t204 = __loadI32($l3);
$t205 = __loadI64($l3 + 8);
$t206 = __loadI64($l3 + 16);
F1108::run($t204, $t205, $t206);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$t207 = __loadI64(0 + 1298136);
$l60 = $t207;
$l47 = $l60 & 4294967295;
__storeI64(0 + 1298136, ((($l47 === 4294967295)) ? 4294967295 : (__add64($l47, 1))) | ($l60 & -4294967296));
F1098::run($l10, ($l10) ? ((($l71 === 0)) ? $l68 : 0) : $l68, $l71);
__storeI6432(0 + 1298136, $l60);
$t208 = (((int)(($l67 === 0))) === 0);
if ($t208) { break 2; }
$l64 = 0.0;
break 3;
} while (false);
$t209 = ($l11 === $l47);
if ($t209) { break 3; }
$l57 = ($l11 & 0xFFFFFFFF);
$l61 = ($l10 + (__mul32($l57, 24))) & 0xFFFFFFFF;
$l62 = ($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = 0;
do {
$l59 = ($l46 + (($l57 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t210 = __loadI32($l59 + 24);
$l57 = $t210;
$t211 = ($l57 === 4294967295);
if ($t211) { break 1; }
$t212 = __loadI64($l1 + 1424);
$t213 = !__ltu64($l57, $t212);
if ($t213) { break 1; }
$t214 = __loadI32($l1 + 1416);
$t215 = __loadI32((($t214 + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = $t215;
} while (false);
$l69 = __add64($l11, 1);
$t216 = __loadI64($l61 + 16);
$l15 = $t216;
$t217 = __loadI64($l61 + 8);
$l27 = $t217;
$t218 = __loadI32($l61 + 4);
$l8 = $t218;
$t219 = __loadI32($l61);
$l28 = $t219;
$t220 = __loadF64($l62);
$l64 = $t220;
do {
$t221 = __loadI328U($l59 + 28);
$t222 = ($t221 !== 1);
if ($t222) { break 1; }
$t223 = __loadI328U($l1 + 3659);
$t224 = (($t223 & 1) === 0);
if ($t224) { break 11; }
} while (false);
$l41 = 0;
$l13 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = (__ltu64($l41, $l13)) ? $l13 : $l41;
$l61 = ($l41 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ((($l28 + (__mul32($l61, 104))) & 0xFFFFFFFF) + 103) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l60 = $l41;
$t225 = ($l27 === $l60);
if ($t225) { break 2; }
$t226 = ($l58 === $l60);
if ($t226) { break 7; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l41 = __add64($l60, 1);
$t227 = __loadI328U($l61);
$l62 = $t227;
$l61 = ($l61 + 104) & 0xFFFFFFFF;
$t228 = $l62 & 4;
if ($t228) { continue 1; }
break;
}
$t229 = __loadI64($l59 + 8);
$t230 = !__ltu64($l60, $t229);
if ($t230) { break 7; }
$t231 = __loadI32($l59);
$l61 = ($t231 + (__mul32($l57, 28))) & 0xFFFFFFFF;
$t232 = __loadI64($l61 + 16);
__storeI64($l40 + 1568, $t232);
$t233 = __loadI64($l61);
__storeI64($l40 + 1552, $t233);
$t234 = __loadI64($l61 + 8);
__storeI64($l40 + 1560, $t234);
$t235 = __loadI32($l61 + 24);
__storeI32($l40 + 1576, $t235);
$t236 = __loadI6416U($l40 + 1574);
$l60 = __add64($l11, $t236);
$l9 = (__ltu64($l47, $l60)) ? $l47 : $l60;
$t237 = __loadI32($l3);
$l46 = ($t237 + 28) & 0xFFFFFFFF;
$t238 = __loadI64($l3 + 8);
$l70 = $t238;
$l66 = 0;
$l19 = 0.0;
$t239 = __loadI328U($l1 + 3659);
$l26 = $t239 & 1;
$l60 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = (__ltu64($l9, $l60)) ? $l60 : $l9;
$l29 = (__ltu64($l70, $l60)) ? $l60 : $l70;
$l61 = ($l60 & 0xFFFFFFFF);
$l62 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t240 = ($l58 === $l60);
if ($t240) { break 2; }
$t241 = ($l29 === $l60);
if ($t241) { break 11; }
$l62 = ($l62 + 1) & 0xFFFFFFFF;
$l60 = __add64($l60, 1);
do {
$t242 = __loadI328U($l61);
$t243 = ($t242 !== 1);
if ($t243) { break 1; }
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$t244 = ($l26 === 0);
if ($t244) { continue 2; }
} while (false);
break;
}
$l66 = __add64($l66, 1);
$t245 = __loadF64((($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l19 = $l19 + $t245;
continue 2;
} while (false);
break;
}
$l19 = (__ltu64(1, $l66)) ? ($l19 + ($l20 * (__u64tof((__add64($l66, -1)))))) : $l19;
do {
$t246 = ($l15 !== 0);
if ($t246) { break 1; }
__storeI64($l40 + 1008, 0);
__storeI64($l40 + 1000, $l13);
$l8 = 0;
__storeI32($l40 + 996, 0);
__storeI32($l40 + 992, $l28);
F477::run(($l40 + 992) & 0xFFFFFFFF, $l13, $l13, 378967519);
$t247 = __loadI64($l40 + 1008);
$l15 = $t247;
$t248 = __loadI64($l40 + 1000);
$l13 = $t248;
$t249 = __loadI32($l40 + 992);
$l28 = $t249;
} while (false);
F1100::run($l1, $l2, ($l28 + (__mul32($l57, 104))) & 0xFFFFFFFF, ($l40 + 1552) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l19, $l35);
continue 2;
} while (false);
break;
}
__storeI64($l40 + 1008, $l15);
__storeI64($l40 + 1000, $l13);
__storeI32($l40 + 996, $l8);
__storeI32($l40 + 992, $l28);
__storeF64($l40 + 1176, $l64);
__storeF64($l40 + 1168, $l34);
__storeF64($l40 + 1160, $l35);
__storeF64($l40 + 1152, $l63);
F145::run(($l40 + 1448) & 0xFFFFFFFF, 10, ($l40 + 1152) & 0xFFFFFFFF, $l14, 0, 0, 0, ($l40 + 992) & 0xFFFFFFFF);
$t250 = __loadI328U($l37);
$t251 = $t250;
if ($t251) { break 7; }
break 8;
} while (false);
$t252 = F152::run(0.0, $l35 - $l20);
$l64 = $t252;
} while (false);
__storeF64($l40 + 1144, $l64);
__storeF64($l40 + 1136, $l34);
__storeI64($l40 + 1128, 0);
__storeF64($l40 + 1120, $l63);
$t253 = __loadI328U($l3 + 36);
$t254 = __loadI32($l3 + 32);
$l61 = $t254;
F145::run(($l40 + 1344) & 0xFFFFFFFF, $t253, ($l40 + 1120) & 0xFFFFFFFF, $l61, 0, 0, 0, ($l40 + 2032) & 0xFFFFFFFF);
$t255 = __loadI328U($l3 + 24);
$t256 = __loadI328U($l3 + 37);
F2473::run($l1, $l2, ($l40 + 1344) & 0xFFFFFFFF, $t255, $l61, $t256, $l16, $l17, $l20);
do {
$t257 = __loadI648U($l3 + 24);
$t258 = ($t257 !== 1);
if ($t258) { break 1; }
F907::run($l1, $l2, ($l40 + 1344) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l40 + 1344) & 0xFFFFFFFF, 104);
break 33;
} while (false);
F48::run(189483759, 1142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t259 = F147::run(($l40 + 1448) & 0xFFFFFFFF, $l25);
$l60 = $t259;
do {
$l41 = __add64($l38, $l11);
$t260 = !__ltu64($l41, $l38);
if ($t260) { break 1; }
F45::run(189483759, 1418);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1101::run($l48, $l24, $l41, $l4, $l5, $l6, $l7, $l22);
__storeI328($l40 + 296, 1);
$t261 = __loadI64($l1 + 3088);
$l41 = $t261;
$t262 = !__ltu64($l60, $l41);
if ($t262) { break 2; }
$t263 = __loadI32($l1 + 3080);
$l61 = $t263;
do {
$t264 = __loadI64($l1 + 3096);
$t265 = ($t264 !== 0);
if ($t265) { break 1; }
__storeI64($l40 + 1008, 0);
__storeI64($l40 + 1000, $l41);
__storeI32($l40 + 996, 0);
__storeI32($l40 + 992, $l61);
F148::run(($l40 + 992) & 0xFFFFFFFF, $l41, $l41, 378967519);
$t266 = __loadI32($l40 + 992);
$l61 = $t266;
$t267 = __loadI64($l40 + 1000);
$l41 = $t267;
$t268 = __loadI64($l40 + 1008);
__storeI64($l1 + 3096, $t268);
__storeI64($l1 + 3088, $l41);
__storeI32($l1 + 3084, 0);
__storeI32($l1 + 3080, $l61);
} while (false);
do {
$l61 = ($l61 + (__mul32((($l60 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$t269 = __loadI328U($l61);
$t270 = ($t269 !== 1);
if ($t270) { break 1; }
F705::run($l61);
} while (false);
__copy($__bloodpdfEngineM, $l61, ($l40 + 296) & 0xFFFFFFFF, 112);
} while (false);
do {
$t271 = __loadI32($l59 + 24);
$l61 = $t271;
$t272 = ($l61 === 4294967295);
if ($t272) { break 1; }
F813::run($l1, ($l40 + 1448) & 0xFFFFFFFF, $l61, $l36);
F907::run($l1, $l2, ($l40 + 1448) & 0xFFFFFFFF);
} while (false);
$l67 = __add64($l67, 1);
$l35 = $l20 + ($l35 + $l64);
F114::run(($l40 + 2032) & 0xFFFFFFFF, ($l40 + 1448) & 0xFFFFFFFF);
$t273 = __loadI32($l3);
$l46 = $t273;
$t274 = __loadI64($l3 + 8);
$l9 = $t274;
$l11 = $l69;
continue 4;
} while (false);
F48::run(189483759, 1409);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = 0;
__storeI64($l40 + 1944, 0);
__storeI64($l40 + 1936, 0);
__storeI64($l40 + 1928, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t275 = ($l60 === $l27);
if ($t275) { break 2; }
$l61 = ($l60 & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l40 + 1720) & 0xFFFFFFFF, ($l28 + (__mul32($l61, 104))) & 0xFFFFFFFF, 104);
do {
$t276 = ($l15 !== 0);
if ($t276) { break 1; }
F332::run(($l40 + 1720) & 0xFFFFFFFF);
} while (false);
$l29 = __add64($l60, 1);
__copy($__bloodpdfEngineM, ($l40 + 1824) & 0xFFFFFFFF, ($l40 + 1720) & 0xFFFFFFFF, 104);
do {
do {
$t277 = __loadI64($l59 + 8);
$t278 = !__ltu64($l60, $t277);
if ($t278) { break 1; }
do {
do {
do {
$t279 = __loadI328U($l40 + 1927);
$t280 = $t279 & 4;
if ($t280) { break 1; }
$t281 = __loadI32($l59);
$l61 = ($t281 + (__mul32($l61, 28))) & 0xFFFFFFFF;
$t282 = __loadI64($l61 + 16);
__storeI64($l40 + 1704, $t282);
$t283 = __loadI64($l61);
__storeI64($l40 + 1688, $t283);
$t284 = __loadI64($l61 + 8);
__storeI64($l40 + 1696, $t284);
$t285 = __loadI32($l61 + 24);
__storeI32($l40 + 1712, $t285);
$t286 = __loadI6416U($l40 + 1710);
$l60 = __add64($l11, $t286);
$t287 = !__ltu64($l69, ((__ltu64($l60, $l47)) ? $l60 : $l47));
if ($t287) { break 2; }
$l41 = (__ltu64($l47, $l60)) ? $l47 : $l60;
$l13 = 0;
$l64 = 0.0;
$l60 = $l11;
break 3;
} while (false);
$t288 = __loadI32($l40 + 1856);
$t289 = __loadI64($l40 + 1864);
$t290 = __loadI64($l40 + 1872);
F476::run($t288, $t289, $t290);
$l60 = $l29;
continue 5;
} while (false);
$t291 = __loadI32($l40 + 1856);
$t292 = __loadI64($l40 + 1864);
$t293 = __loadI64($l40 + 1872);
F476::run($t291, $t292, $t293);
$l60 = $l29;
continue 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l58 = (__ltu64($l9, $l60)) ? $l60 : $l9;
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l26 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t294 = ($l41 === $l60);
if ($t294) { break 2; }
$t295 = ($l58 === $l60);
if ($t295) { break 5; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = __add64($l60, 1);
$t296 = __loadI328U($l61);
$l62 = $t296;
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$t297 = $l62;
if ($t297) { continue 1; }
break;
}
$l13 = __add64($l13, 1);
$t298 = __loadF64((($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l64 = $l64 + $t298;
continue 2;
} while (false);
break;
}
do {
do {
$t299 = __ltu64(1, $l13);
if ($t299) { break 1; }
do {
$t300 = ($l13 & 0xFFFFFFFF);
if ($t300 === 0) { break 1; } elseif ($t300 === 1) { break 3; } else { break 1; }
} while (false);
$t301 = __loadI32($l40 + 1856);
$t302 = __loadI64($l40 + 1864);
$t303 = __loadI64($l40 + 1872);
F476::run($t301, $t302, $t303);
$l60 = $l29;
continue 5;
} while (false);
$l64 = $l64 + ($l20 * (__u64tof((__add64($l13, -1)))));
} while (false);
F1100::run($l1, $l2, ($l40 + 1824) & 0xFFFFFFFF, ($l40 + 1688) & 0xFFFFFFFF, $l7, $l4, $l5, $l22, $l64, $l35);
F114::run(($l40 + 1928) & 0xFFFFFFFF, ($l40 + 1824) & 0xFFFFFFFF);
$l60 = $l29;
continue 3;
} while (false);
$t304 = __loadI32($l40 + 1856);
$t305 = __loadI64($l40 + 1864);
$t306 = __loadI64($l40 + 1872);
F476::run($t304, $t305, $t306);
$l60 = $l29;
continue 2;
} while (false);
break;
}
F48::run(189483759, 1215);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t307 = __loadI64(0 + 1298136);
$l60 = $t307;
$l41 = $l60 & 4294967295;
__storeI64(0 + 1298136, ((($l41 === 4294967295)) ? 4294967295 : (__add64($l41, 1))) | ($l60 & -4294967296));
F154::run($l28, ($l28) ? ((($l15 === 0)) ? $l27 : 0) : $l27, $l15);
__storeI6432(0 + 1298136, $l60);
__storeI64($l40 + 1208, 0);
__storeF64($l40 + 1200, $l34);
__storeF64($l40 + 1192, $l35);
__storeF64($l40 + 1184, $l63);
F145::run(($l40 + 1584) & 0xFFFFFFFF, 10, ($l40 + 1184) & 0xFFFFFFFF, $l14, 0, 0, 0, ($l40 + 1928) & 0xFFFFFFFF);
F114::run(($l40 + 2032) & 0xFFFFFFFF, ($l40 + 1584) & 0xFFFFFFFF);
$l11 = $l69;
continue 1;
}
break;
}
} while (false);
F48::run(189483759, 850);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l64 = (__ltu64(1, $l41)) ? ($l64 + ($l20 * (__u64tof((__add64($l41, -1)))))) : $l64;
$t308 = ($l35 <= ($l64 + (0.001)));
if ($t308) { continue 1; }
$t309 = !__ltu64($l13, $l27);
if ($t309) { continue 1; }
$l35 = $l35 - $l64;
$l9 = 0;
$l41 = __add64($l13, 1);
$l60 = $l41;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = (__ltu64($l47, $l60)) ? $l60 : $l47;
$l61 = ($l60 & 0xFFFFFFFF);
$l57 = ($l61 + 4294967295) & 0xFFFFFFFF;
$l61 = ($l28 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t310 = ($l27 === $l60);
if ($t310) { break 2; }
$t311 = ($l15 === $l60);
if ($t311) { break 4; }
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l60 = __add64($l60, 1);
$t312 = __loadI328U($l61);
$l62 = $t312;
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$t313 = $l62;
if ($t313) { continue 1; }
break;
}
$t314 = __loadI648U((($l50 + $l57) & 0xFFFFFFFF));
$l9 = __add64($l9, $t314);
continue 2;
} while (false);
break;
}
do {
do {
$t315 = ($l9 !== 0);
if ($t315) { break 1; }
$l72 = 0.0;
$l60 = $l13;
$l19 = 0.0;
break 2;
} while (false);
$l62 = ($l13 & 0xFFFFFFFF);
$l57 = ($l14 + $l62) & 0xFFFFFFFF;
$l64 = __fdiv($l35, (__u64tof($l9)));
$l61 = ($l26 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l62 = ($l8 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t316 = ($l27 === $l41);
if ($t316) { continue 4; }
$t317 = !__ltu64($l41, $l47);
if ($t317) { break 5; }
do {
$t318 = __loadI328U($l61);
$t319 = $t318;
if ($t319) { break 1; }
$t320 = __loadI328U($l57);
$t321 = ($t320 !== 1);
if ($t321) { break 1; }
$t322 = __loadF64($l62);
__storeF64($l62, $l64 + $t322);
} while (false);
$l41 = __add64($l41, 1);
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l62 = ($l60 & 0xFFFFFFFF);
$l61 = ($l28 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = ($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t323 = ($l58 === $l60);
if ($t323) { break 2; }
$t324 = ($l29 === $l60);
if ($t324) { break 7; }
$l60 = __add64($l60, 1);
do {
do {
$t325 = __loadI328U($l61);
$t326 = $t325;
if ($t326) { break 1; }
$t327 = __loadF64($l57);
$l64 = $t327;
$t328 = ($l64 > (0.001));
if ($t328) { break 2; }
} while (false);
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
$l62 = ($l62 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t329 = __loadI328U((($l55 + $l62) & 0xFFFFFFFF));
$l19 = ($t329) ? $l19 : ($l19 + $l64);
$l72 = $l72 + $l64;
continue 2;
} while (false);
break;
}
do {
$t330 = (((int)(($l19 > (0.001)))) === 0);
if ($t330) { break 1; }
$l60 = __sub64($l58, $l13);
$l41 = __sub64($l29, $l13);
$l62 = ($l13 & 0xFFFFFFFF);
$l57 = ($l55 + $l62) & 0xFFFFFFFF;
$l61 = ($l28 + (($l62 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l62 = ($l23 + (($l62 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t331 = ($l60 === 0);
if ($t331) { continue 4; }
$t332 = ($l41 === 0);
if ($t332) { break 7; }
do {
$t333 = __loadI328U($l61);
$t334 = $t333;
if ($t334) { break 1; }
$t335 = __loadI328U($l57);
$t336 = $t335;
if ($t336) { break 1; }
$t337 = __loadF64($l62);
$l64 = $t337;
$t338 = (((int)(($l64 > (0.001)))) === 0);
if ($t338) { break 1; }
__storeF64($l62, $l64 + ($l35 * (__fdiv($l64, $l19))));
} while (false);
$l60 = __add64($l60, -1);
$l41 = __add64($l41, -1);
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 1) & 0xFFFFFFFF;
$l62 = ($l62 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t339 = (((int)(($l72 <= (0.001)))) === 0);
if ($t339) { break 1; }
$l61 = ($l25 + (((($l27 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l27 = __add64($l27, -1);
$t340 = __ltu64($l13, $l27);
if ($t340) { break 1; }
$l27 = $l13;
break 3;
} while (false);
$t341 = !__ltu64($l27, $l47);
if ($t341) { break 9; }
$t342 = __loadI328U($l61);
$l57 = $t342;
$l61 = ($l61 + 4294967264) & 0xFFFFFFFF;
$t343 = $l57;
if ($t343) { continue 1; }
break;
}
} while (false);
$t344 = !__ltu64($l27, $l47);
if ($t344) { break 8; }
$l61 = ($l27 & 0xFFFFFFFF);
$t345 = __loadI328U((((($l46 + (($l61 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 28) & 0xFFFFFFFF));
$t346 = $t345;
if ($t346) { continue 3; }
$l61 = ($l23 + (($l61 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t347 = __loadF64($l61);
__storeF64($l61, $l35 + $t347);
continue 3;
} while (false);
$l60 = __sub64($l58, $l13);
$l41 = __sub64($l29, $l13);
$l57 = ($l13 & 0xFFFFFFFF);
$l61 = ($l28 + (($l57 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l57 = ($l23 + (($l57 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t348 = ($l60 === 0);
if ($t348) { continue 3; }
$t349 = ($l41 === 0);
if ($t349) { break 9; }
do {
$t350 = __loadI328U($l61);
$t351 = $t350;
if ($t351) { break 1; }
$t352 = __loadF64($l57);
$l64 = $t352;
$t353 = (((int)(($l64 > (0.001)))) === 0);
if ($t353) { break 1; }
__storeF64($l57, $l64 + ($l35 * (__fdiv($l64, $l72))));
} while (false);
$l60 = __add64($l60, -1);
$l41 = __add64($l41, -1);
$l61 = ($l61 + 32) & 0xFFFFFFFF;
$l57 = ($l57 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F48::run(189483759, 911);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 943);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 973);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1019);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1064);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1080);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 1101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l27 = __add64($l60, 1);
$l61 = ($l59 + (((($l60 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t354 = __loadF64($l61 + 24);
$l64 = $t354;
$t355 = __loadI64($l61 + 16);
$l29 = $t355;
$t356 = __loadI64($l61 + 8);
$l41 = $t356;
$t357 = __loadI64($l61);
$l15 = $t357;
$l57 = $l62;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t358 = (((int)(($l60 === 0))) === 0);
if ($t358) { break 1; }
$l60 = 0;
break 3;
} while (false);
do {
$l61 = ($l59 + $l57) & 0xFFFFFFFF;
$t359 = __loadI64((($l61 + 8) & 0xFFFFFFFF));
$l58 = $t359;
$t360 = __ltu64($l41, $l58);
if ($t360) { break 1; }
$t361 = ($l58 !== $l41);
if ($t361) { break 3; }
$t362 = __loadI64((($l61 + 16) & 0xFFFFFFFF));
$t363 = !__ltu64($l29, $t362);
if ($t363) { break 3; }
} while (false);
$t364 = __loadI64($l61);
__storeI64((($l61 + 32) & 0xFFFFFFFF), $t364);
$t365 = __loadI64($l61 + 8);
__storeI64((($l61 + 40) & 0xFFFFFFFF), $t365);
$t366 = __loadI64($l61 + 16);
__storeI64((($l61 + 48) & 0xFFFFFFFF), $t366);
$t367 = __loadI64($l61 + 24);
__storeI64((($l61 + 56) & 0xFFFFFFFF), $t367);
$l60 = __add64($l60, -1);
$l57 = ($l57 + 4294967264) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l61 = ($l59 + (((($l60 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeF64($l61 + 24, $l64);
__storeI64($l61 + 16, $l29);
__storeI64($l61 + 8, $l41);
__storeI64($l61, $l15);
$l62 = ($l62 + 32) & 0xFFFFFFFF;
$l60 = $l27;
continue 1;
}
} while (false);
F48::run(189483759, 743);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l60 = __add64($l38, $l68);
$t368 = __ltu64($l60, $l38);
if ($t368) { break 3; }
F1097::run(($l40 + 2000) & 0xFFFFFFFF, $l1, $l2, $l46, $l47, $l68, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l13, $l14, $l15, $l18, $l19, $l21, $l22, 1, $l24, $l25, $l26, $l27, $l28, $l29, $l30, $l31, $l32, $l33, $l35, $l36, ($l40 + 2312) & 0xFFFFFFFF, $l37, $l60, $l39);
$t369 = __loadF64($l40 + 2024);
$l64 = $t369;
$t370 = __loadI328U($l1 + 3659);
$t371 = __loadI328U($l62 + 28);
__storeF64((($l23 + (($l49 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($t371) ? (($t370 & 1) ? $l64 : (0.0)) : $l64);
$t372 = __loadI64($l40 + 2016);
__storeI64($l40 + 1992, $t372);
$t373 = __loadI64($l40 + 2008);
__storeI64($l40 + 1984, $t373);
$t374 = __loadI64($l40 + 2000);
__storeI64($l40 + 1976, $t374);
__storeI64($l40 + 2000, 0);
__storeI64($l40 + 2008, 0);
__storeI64($l40 + 2016, 0);
do {
$t375 = __loadI32($l62 + 24);
$l57 = $t375;
$t376 = ($l57 === 4294967295);
if ($t376) { break 1; }
$l61 = 0;
do {
$t377 = __loadI64($l1 + 1424);
$t378 = !__ltu64($l57, $t377);
if ($t378) { break 1; }
$t379 = __loadI32($l1 + 1416);
$t380 = __loadI32((($t379 + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l61 = $t380;
} while (false);
$t381 = __loadI64($l1 + 264);
$t382 = !__ltu64($l61, $t381);
if ($t382) { break 5; }
$t383 = __loadI32($l1 + 256);
$t384 = __loadI328U((((($t383 + (__mul32($l61, 3128))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t385 = ($t384 !== 1);
if ($t385) { break 1; }
__storeI328((($l55 + $l49) & 0xFFFFFFFF), 1);
} while (false);
$l12 = ($l50 + $l49) & 0xFFFFFFFF;
$l49 = ($l55 + $l49) & 0xFFFFFFFF;
$l41 = __sub64($l47, $l68);
$t386 = __loadI64($l62 + 8);
$l60 = $t386;
$l61 = 25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t387 = ($l60 === 0);
if ($t387) { break 2; }
do {
do {
$t388 = __loadI32($l62);
$l57 = ($t388 + $l61) & 0xFFFFFFFF;
$t389 = __loadI6416U((($l57 + 4294967293) & 0xFFFFFFFF));
$l58 = $t389;
$t390 = __ltu64(((__ltu64($l41, $l58)) ? $l41 : $l58), 2);
if ($t390) { break 1; }
__storeI328($l12, 1);
break 2;
} while (false);
$t391 = __loadI328U($l57);
$t392 = $t391 & 1;
if ($t392) { break 1; }
$l59 = 0;
do {
$t393 = __loadI64($l1 + 1424);
$t394 = __loadI32((($l57 + 4294967271) & 0xFFFFFFFF));
$l57 = $t394;
$t395 = !__ltu64($l57, $t393);
if ($t395) { break 1; }
$t396 = __loadI32($l1 + 1416);
$t397 = __loadI32((($t396 + (($l57 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l59 = $t397;
} while (false);
$t398 = __loadI64($l1 + 264);
$t399 = !__ltu64($l59, $t398);
if ($t399) { break 8; }
$t400 = __loadI32($l1 + 256);
$t401 = __loadI328U((((($t400 + (__mul32($l59, 3128))) & 0xFFFFFFFF) + 1488) & 0xFFFFFFFF));
$t402 = ($t401 !== 1);
if ($t402) { break 1; }
__storeI328($l49, 1);
} while (false);
$l60 = __add64($l60, -1);
$l61 = ($l61 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t403 = F74::run(($l40 + 2056) & 0xFFFFFFFF, 24, 378967519);
$l61 = $t403;
$t404 = __loadI64($l40 + 1992);
__storeI64($l61 + 16, $t404);
$t405 = __loadI64($l40 + 1984);
__storeI64($l61 + 8, $t405);
$t406 = __loadI64($l40 + 1976);
__storeI64($l61, $t406);
} while (false);
$l68 = __add64($l68, 1);
$l54 = ($l54 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(189483759, 594);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 618);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 674);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(189483759, 380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(189483759, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(189483759, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l40 + 2656) & 0xFFFFFFFF;
}
}
