<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1065 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 1216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
do {
$t0 = ($l11 > 31);
if ($t0) { break 1; }
$t1 = __loadI328U($l10 + 12);
$t2 = ($t1 === 1);
if ($t2) { break 1; }
do {
$t3 = F1060::run($l1);
$t4 = $t3 & 1;
if ($t4) { break 1; }
$l11 = ($l0 + 8) & 0xFFFFFFFF;
$t5 = __loadI64($l1 + 16);
__storeI64($l11 + 16, $t5);
$t6 = __loadI64($l1 + 8);
__storeI64($l11 + 8, $t6);
$t7 = __loadI64($l1);
__storeI64($l11, $t7);
$l13 = 1;
do {
$t8 = __loadI64($l0 + 24);
$l14 = $t8;
$t9 = ($l14 > 0);
if ($t9) { break 1; }
$t10 = ($l14 !== -5764607523034234880);
if ($t10) { break 3; }
} while (false);
F179::run($l11);
break 2;
} while (false);
$l15 = ((($l12 + 416) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t11 = __loadI64($l1 + 16);
$l14 = $t11;
$t12 = __loadI64($l1 + 8);
$l13 = (int)(($l14 < -6917529027641081856));
$l16 = ($l13) ? ((__shru64($l14, 56)) & 31) : $t12;
F520::run(($l12 + 896) & 0xFFFFFFFF, $l16);
$t13 = __loadI32($l1);
$l17 = ($l13) ? $l1 : $t13;
$l18 = ($l7 + 128) & 0xFFFFFFFF;
$l19 = ($l11 + 1) & 0xFFFFFFFF;
$l20 = ((($l12 + 928) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = ((($l12 + 960) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l12 + 992) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ((($l12 + 1048) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ((($l12 + 568) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = ((($l12 + 792) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l26 = ((($l12 + 680) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = ((($l12 + 736) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t14 = __loadI64($l8 + 8);
$l28 = $t14;
$t15 = __loadI32($l8);
$l29 = $t15;
$l30 = ($l7 + 264) & 0xFFFFFFFF;
$l31 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t16 = !__ltu64($l31, $l16);
if ($t16) { break 1; }
$l32 = __add64($l31, 4);
$t17 = __ltu64($l16, $l32);
if ($t17) { break 2; }
F78::run(($l12 + 216) & 0xFFFFFFFF, $l1, $l31, $l32);
__storeI64($l12 + 536, 0);
__storeI64($l12 + 528, 4);
__storeI32($l12 + 524, 0);
__storeI32($l12 + 520, 302549);
$t18 = __loadI64($l12 + 232);
$l14 = $t18;
__storeI64($l12 + 560, $l14);
$t19 = __loadI64($l12 + 224);
__storeI64($l12 + 552, $t19);
$t20 = __loadI64($l12 + 216);
__storeI64($l12 + 544, $t20);
$t21 = F674::run(($l12 + 544) & 0xFFFFFFFF, ($l12 + 520) & 0xFFFFFFFF);
$l13 = $t21;
do {
$t22 = ($l14 < 1);
if ($t22) { break 1; }
F61::run(($l12 + 544) & 0xFFFFFFFF);
} while (false);
$t23 = (($l13 & 1) === 0);
if ($t23) { break 2; }
$l33 = 1;
$l11 = 0;
$l34 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = (__s32($l33) < __s32(1));
if ($t24) { break 4; }
$l13 = ($l17 + (($l34 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = $l35 & 255;
$l14 = $l34;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = !__ltu64($l14, $l16);
if ($t25) { break 6; }
$t26 = __loadI328U($l13);
$l11 = $t26;
$t27 = ($l36 === 0);
if ($t27) { break 2; }
$l37 = __add64($l14, 1);
do {
$t28 = ($l11 !== 92);
if ($t28) { break 1; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = __add64($l14, 2);
$t29 = __ltu64($l37, $l16);
if ($t29) { continue 2; }
} while (false);
break;
}
$l35 = (($l11 === $l36)) ? 0 : $l35;
$l34 = $l37;
continue 2;
} while (false);
break;
}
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
$t30 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t30 === 0) { break 11; } elseif ($t30 === 1) { break 2; } elseif ($t30 === 2) { break 2; } elseif ($t30 === 3) { break 2; } elseif ($t30 === 4) { break 2; } elseif ($t30 === 5) { break 11; } elseif ($t30 === 6) { break 1; } elseif ($t30 === 7) { break 3; } else { break 2; }
} while (false);
$l13 = ($l33 + 1) & 0xFFFFFFFF;
$t31 = (__s32($l13) < __s32($l33));
if ($t31) { break 3; }
$l11 = 0;
$l33 = $l13;
break 10;
} while (false);
$l11 = 0;
break 9;
} while (false);
$l11 = 0;
$l33 = ($l33 + 4294967295) & 0xFFFFFFFF;
$t32 = $l33;
if ($t32) { break 8; }
F78::run(($l12 + 192) & 0xFFFFFFFF, $l1, $l32, $l34);
$t33 = __loadI64($l12 + 208);
$l14 = $t33;
__storeI64($l12 + 888, $l14);
$t34 = __loadI64($l12 + 200);
$l37 = $t34;
__storeI64($l12 + 880, $l37);
$t35 = __loadI32($l12 + 196);
__storeI32($l12 + 876, $t35);
$t36 = __loadI32($l12 + 192);
$l13 = $t36;
__storeI32($l12 + 872, $l13);
$l11 = (int)(($l14 < -6917529027641081856));
$l37 = ($l11) ? ((__shru64($l14, 56)) & 31) : $l37;
$l38 = ($l11) ? (($l12 + 872) & 0xFFFFFFFF) : $l13;
$l32 = 0;
$l11 = 0;
$l39 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l38 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = $l32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = (int)(!__ltu64($l14, $l37));
$t37 = $l35;
if ($t37) { break 5; }
$t38 = __loadI328U($l13);
$l11 = $t38;
$l33 = $l36 & 255;
$t39 = ($l33 === 0);
if ($t39) { break 2; }
$l31 = __add64($l14, 1);
do {
$t40 = ($l11 !== 92);
if ($t40) { break 1; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = __add64($l14, 2);
$t41 = __ltu64($l31, $l37);
if ($t41) { continue 2; }
} while (false);
break;
}
$l36 = (($l11 === $l33)) ? 0 : $l36;
$l32 = $l31;
continue 2;
} while (false);
break;
}
do {
do {
do {
do {
do {
$t42 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t42 === 0) { break 4; } elseif ($t42 === 1) { break 3; } elseif ($t42 === 2) { break 3; } elseif ($t42 === 3) { break 3; } elseif ($t42 === 4) { break 3; } elseif ($t42 === 5) { break 4; } elseif ($t42 === 6) { break 1; } elseif ($t42 === 7) { break 2; } else { break 3; }
} while (false);
$l13 = ($l39 + 1) & 0xFFFFFFFF;
$t43 = (__s32($l13) < __s32($l39));
if ($t43) { break 8; }
$l11 = 0;
$l39 = $l13;
break 3;
} while (false);
$l11 = 0;
$l39 = ($l39 - ((int)((__s32($l39) > __s32(0))))) & 0xFFFFFFFF;
break 2;
} while (false);
$l13 = (int)(($l11 !== 44));
$l11 = 0;
$t44 = $l13;
if ($t44) { break 1; }
$t45 = ($l39 === 0);
if ($t45) { break 2; }
} while (false);
$l32 = __add64($l32, 1);
continue 2;
} while (false);
break;
}
F78::run(($l12 + 144) & 0xFFFFFFFF, ($l12 + 872) & 0xFFFFFFFF, 0, $l32);
$t46 = __loadI64($l12 + 160);
__storeI64($l12 + 512, $t46);
$t47 = __loadI64($l12 + 152);
__storeI64($l12 + 504, $t47);
$t48 = __loadI64($l12 + 144);
__storeI64($l12 + 496, $t48);
F59::run(($l12 + 120) & 0xFFFFFFFF, ($l12 + 496) & 0xFFFFFFFF);
$t49 = __loadI64($l12 + 136);
$l40 = $t49;
$t50 = __loadI64($l12 + 128);
$l31 = $t50;
$t51 = __loadI32($l12 + 124);
$l11 = $t51;
$t52 = __loadI32($l12 + 120);
$l13 = $t52;
$t53 = __loadI64($l12 + 512);
$t54 = ($t53 < 1);
if ($t54) { break 2; }
F61::run(($l12 + 496) & 0xFFFFFFFF);
break 2;
} while (false);
F59::run(($l12 + 168) & 0xFFFFFFFF, ($l12 + 872) & 0xFFFFFFFF);
$l32 = 0;
$t55 = __loadI64($l12 + 184);
$l40 = $t55;
$t56 = __loadI64($l12 + 176);
$l31 = $t56;
$t57 = __loadI32($l12 + 172);
$l11 = $t57;
$t58 = __loadI32($l12 + 168);
$l13 = $t58;
} while (false);
__storeI32($l12 + 848, $l13);
__storeI32($l12 + 852, $l11);
__storeI64($l12 + 856, $l31);
__storeI64($l12 + 864, $l40);
do {
do {
do {
$t59 = !__ltu64($l14, $l37);
if ($t59) { break 1; }
$t60 = __loadI64($l12 + 888);
$l14 = $t60;
$t61 = __loadI64($l12 + 880);
F78::run(($l12 + 96) & 0xFFFFFFFF, ($l12 + 872) & 0xFFFFFFFF, __add64($l32, 1), (($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t61);
$t62 = __loadI64($l12 + 112);
$l14 = $t62;
$t63 = __loadI64($l12 + 104);
$l37 = $t63;
$t64 = __loadI32($l12 + 100);
$l11 = $t64;
$t65 = __loadI32($l12 + 96);
$l36 = $t65;
do {
$t66 = __loadI64($l12 + 888);
$t67 = ($t66 < 1);
if ($t67) { break 1; }
F61::run(($l12 + 872) & 0xFFFFFFFF);
} while (false);
__storeI64($l12 + 488, $l14);
__storeI64($l12 + 480, $l37);
__storeI32($l12 + 476, $l11);
__storeI32($l12 + 472, $l36);
F59::run(($l12 + 72) & 0xFFFFFFFF, ($l12 + 472) & 0xFFFFFFFF);
$t68 = __loadI64($l12 + 88);
$l14 = $t68;
$t69 = __loadI64($l12 + 80);
$l37 = $t69;
$t70 = __loadI32($l12 + 76);
$l11 = $t70;
$t71 = __loadI32($l12 + 72);
$l36 = $t71;
$t72 = __loadI64($l12 + 488);
$t73 = ($t72 < 1);
if ($t73) { break 3; }
$l33 = ($l12 + 472) & 0xFFFFFFFF;
break 2;
} while (false);
$l37 = 0;
$l11 = 0;
$l36 = 309776;
do {
$t74 = __loadI64($l12 + 888);
$t75 = ($t74 >= 1);
if ($t75) { break 1; }
$l14 = 0;
break 3;
} while (false);
$l33 = ($l12 + 872) & 0xFFFFFFFF;
$l14 = 0;
} while (false);
F61::run($l33);
} while (false);
__storeI64($l12 + 840, $l14);
__storeI64($l12 + 832, $l37);
__storeI32($l12 + 828, $l11);
__storeI32($l12 + 824, $l36);
do {
$t76 = __loadI32($l10 + 8);
$l11 = $t76;
$t77 = ($l11 < 1024);
if ($t77) { break 1; }
do {
$t78 = ($l14 < 1);
if ($t78) { break 1; }
F61::run(($l12 + 824) & 0xFFFFFFFF);
} while (false);
do {
$t79 = ($l40 < 1);
if ($t79) { break 1; }
F61::run(($l12 + 848) & 0xFFFFFFFF);
} while (false);
F118::run(($l12 + 896) & 0xFFFFFFFF);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 15;
} while (false);
__storeI32($l10 + 8, ($l11 + 1) & 0xFFFFFFFF);
$t80 = __loadI64($l12 + 848);
__storeI64($l12 + 448, $t80);
$t81 = __loadI64($l12 + 856);
__storeI64($l12 + 456, $t81);
$t82 = __loadI64($l12 + 864);
$l14 = $t82;
__storeI64($l12 + 464, $l14);
do {
do {
$t83 = ($l14 > 0);
if ($t83) { break 1; }
$t84 = ($l14 !== -5764607523034234880);
if ($t84) { break 2; }
} while (false);
F179::run(($l12 + 448) & 0xFFFFFFFF);
$t85 = __loadI64($l12 + 464);
$l14 = $t85;
} while (false);
$t86 = F1067::run($l29, $l28, ($l12 + 448) & 0xFFFFFFFF);
$l11 = $t86;
do {
$t87 = ($l14 < 1);
if ($t87) { break 1; }
F61::run(($l12 + 448) & 0xFFFFFFFF);
} while (false);
do {
$t88 = (($l11 & 1) === 0);
if ($t88) { break 1; }
do {
$t89 = __loadI64($l12 + 840);
$t90 = ($t89 < 1);
if ($t90) { break 1; }
F61::run(($l12 + 824) & 0xFFFFFFFF);
} while (false);
F118::run(($l12 + 896) & 0xFFFFFFFF);
$t91 = __loadI64($l12 + 864);
__storeI64($l15 + 16, $t91);
$t92 = __loadI64($l12 + 856);
__storeI64($l15 + 8, $t92);
$t93 = __loadI64($l12 + 848);
__storeI64($l15, $t93);
do {
do {
$t94 = __loadI64($l12 + 440);
$l14 = $t94;
$t95 = ($l14 > 0);
if ($t95) { break 1; }
$t96 = ($l14 !== -5764607523034234880);
if ($t96) { break 2; }
} while (false);
F179::run($l15);
} while (false);
do {
$t97 = ($l40 < 1);
if ($t97) { break 1; }
F61::run(($l12 + 848) & 0xFFFFFFFF);
} while (false);
__storeI328($l12 + 416, 1);
do {
$t98 = __loadI328U($l9);
$t99 = ($t98 !== 1);
if ($t99) { break 1; }
F1066::run($l9);
} while (false);
$t100 = __loadI64($l12 + 440);
__storeI64($l9 + 24, $t100);
$t101 = __loadI64($l12 + 432);
__storeI64($l9 + 16, $t101);
$t102 = __loadI64($l12 + 424);
__storeI64($l9 + 8, $t102);
$t103 = __loadI64($l12 + 416);
__storeI64($l9, $t103);
$l13 = 0;
break 15;
} while (false);
$t104 = ($l6 !== 4294967295);
if ($t104) { break 3; }
$l11 = (int)(($l40 < -6917529027641081856));
$l31 = ($l11) ? ((__shru64($l40, 56)) & 31) : $l31;
$l36 = ($l31 & 0xFFFFFFFF);
$l33 = ($l11) ? (($l12 + 848) & 0xFFFFFFFF) : $l13;
$l14 = 1;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t105 = !__ltu64($l14, $l3);
if ($t105) { break 5; }
do {
$t106 = __loadI64((($l13 + 16) & 0xFFFFFFFF));
$l37 = $t106;
$t107 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
$l11 = (int)(($l37 < -6917529027641081856));
$t108 = ((($l11) ? ((__shru64($l37, 56)) & 31) : $t107) !== $l31);
if ($t108) { break 1; }
do {
$t109 = ($l31 === 0);
if ($t109) { break 1; }
$t110 = __loadI32($l13);
$t111 = F20::run(($l11) ? $l13 : $t110, $l33, $l36);
$t112 = $t111;
if ($t112) { break 2; }
} while (false);
$l13 = ($l2 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t113 = __loadI64($l13 + 16);
__storeI64($l27 + 16, $t113);
$t114 = __loadI64($l13 + 8);
__storeI64($l27 + 8, $t114);
$t115 = __loadI64($l13);
__storeI64($l27, $t115);
$l13 = 1;
do {
$t116 = __loadI64($l12 + 760);
$l14 = $t116;
$t117 = ($l14 > 0);
if ($t117) { break 1; }
$t118 = ($l14 !== -5764607523034234880);
if ($t118) { break 11; }
} while (false);
F179::run($l27);
break 10;
} while (false);
$l14 = __add64($l14, 2);
$l13 = ($l13 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F38::run(1745679537, 244);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1745679537, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t119 = __loadI64($l30);
$t120 = ($t119 !== 0);
if ($t120) { break 1; }
$t121 = __loadI64($l7 + 136);
$t122 = ($t121 === 0);
if ($t122) { break 2; }
} while (false);
F1068::run(($l12 + 1048) & 0xFFFFFFFF, $l18, ($l12 + 848) & 0xFFFFFFFF);
$l11 = $l6;
do {
do {
$t123 = __loadI328U($l12 + 1048);
$t124 = ($t123 === 0);
if ($t124) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + 1136) & 0xFFFFFFFF, $l23, 80);
$l11 = $l6;
do {
$t125 = __loadI328U($l12 + 1208);
$t126 = ($t125 === 1);
if ($t126) { break 1; }
F1057::run(($l12 + 992) & 0xFFFFFFFF, $l7, $l6, ($l12 + 848) & 0xFFFFFFFF);
do {
$t127 = __loadI328U($l12 + 992);
$t128 = ($t127 === 0);
if ($t128) { break 1; }
$t129 = __loadI64($l22 + 16);
$l14 = $t129;
__storeI64($l12 + 1040, $l14);
$t130 = __loadI64($l22 + 8);
$l37 = $t130;
__storeI64($l12 + 1032, $l37);
$t131 = __loadI64($l22);
__storeI64($l12 + 1024, $t131);
$l13 = (int)(($l14 < -6917529027641081856));
$t132 = ((($l13) ? ((__shru64($l14, 56)) & 31) : $l37) !== 19);
if ($t132) { break 7; }
$t133 = __loadI32($l12 + 1024);
$t134 = F20::run(($l13) ? (($l12 + 1024) & 0xFFFFFFFF) : $t133, 272635, 19);
$t135 = $t134;
if ($t135) { break 7; }
$t136 = ($l14 < 1);
if ($t136) { break 1; }
F61::run($l22);
} while (false);
$t137 = __loadI328U($l12 + 1209);
$t138 = ($t137 !== 1);
if ($t138) { break 3; }
F1069::run(($l12 + 48) & 0xFFFFFFFF, ($l12 + 1136) & 0xFFFFFFFF);
$t139 = __loadI64($l12 + 64);
__storeI64($l12 + 760, $t139);
$t140 = __loadI64($l12 + 56);
__storeI64($l12 + 752, $t140);
$t141 = __loadI64($l12 + 48);
__storeI64($l12 + 744, $t141);
F1070::run(($l12 + 1136) & 0xFFFFFFFF);
break 7;
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l11;
$t142 = ($l13 === 4294967295);
if ($t142) { break 2; }
F1057::run(($l12 + 960) & 0xFFFFFFFF, $l7, $l13, ($l12 + 848) & 0xFFFFFFFF);
do {
$t143 = __loadI328U($l12 + 960);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
F1070::run(($l12 + 1136) & 0xFFFFFFFF);
$t145 = __loadI64($l21 + 16);
$l14 = $t145;
__storeI64($l12 + 1040, $l14);
$t146 = __loadI64($l21 + 8);
$l37 = $t146;
__storeI64($l12 + 1032, $l37);
$t147 = __loadI64($l21);
__storeI64($l12 + 1024, $t147);
$l13 = (int)(($l14 < -6917529027641081856));
$t148 = ((($l13) ? ((__shru64($l14, 56)) & 31) : $l37) !== 19);
if ($t148) { break 7; }
$t149 = __loadI32($l12 + 1024);
$t150 = F20::run(($l13) ? (($l12 + 1024) & 0xFFFFFFFF) : $t149, 272635, 19);
$t151 = $t150;
if ($t151) { break 7; }
$t152 = ($l14 < 1);
if ($t152) { break 6; }
F61::run($l21);
break 6;
} while (false);
$l11 = 4294967295;
$t153 = !__ltu64($l13, $l5);
if ($t153) { continue 1; }
$t154 = __loadI32((($l4 + (__mul32($l13, 28))) & 0xFFFFFFFF));
$l11 = $t154;
continue 1;
}
} while (false);
do {
$t155 = __loadI328U($l12 + 1209);
$t156 = ($t155 !== 1);
if ($t156) { break 1; }
F1069::run(($l12 + 24) & 0xFFFFFFFF, ($l12 + 1136) & 0xFFFFFFFF);
$t157 = __loadI64($l12 + 40);
__storeI64($l12 + 760, $t157);
$t158 = __loadI64($l12 + 32);
__storeI64($l12 + 752, $t158);
$t159 = __loadI64($l12 + 24);
__storeI64($l12 + 744, $t159);
F1070::run(($l12 + 1136) & 0xFFFFFFFF);
break 7;
} while (false);
F1070::run(($l12 + 1136) & 0xFFFFFFFF);
break 3;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = $l11;
$t160 = ($l13 === 4294967295);
if ($t160) { break 3; }
F1057::run(($l12 + 928) & 0xFFFFFFFF, $l7, $l13, ($l12 + 848) & 0xFFFFFFFF);
do {
$t161 = __loadI328U($l12 + 928);
$t162 = ($t161 === 0);
if ($t162) { break 1; }
$t163 = __loadI64($l20 + 16);
$l14 = $t163;
__storeI64($l12 + 1152, $l14);
$t164 = __loadI64($l20 + 8);
$l37 = $t164;
__storeI64($l12 + 1144, $l37);
$t165 = __loadI64($l20);
__storeI64($l12 + 1136, $t165);
do {
$l13 = (int)(($l14 < -6917529027641081856));
$t166 = ((($l13) ? ((__shru64($l14, 56)) & 31) : $l37) !== 19);
if ($t166) { break 1; }
$t167 = __loadI32($l12 + 1136);
$t168 = F20::run(($l13) ? (($l12 + 1136) & 0xFFFFFFFF) : $t167, 272635, 19);
$t169 = $t168;
if ($t169) { break 1; }
$t170 = ($l14 < 1);
if ($t170) { break 5; }
F61::run($l20);
break 5;
} while (false);
$t171 = __loadI64($l20);
__storeI64($l27, $t171);
$t172 = __loadI64($l20 + 8);
__storeI64($l27 + 8, $t172);
$t173 = __loadI64($l20 + 16);
__storeI64($l27 + 16, $t173);
break 7;
} while (false);
$l11 = 4294967295;
$t174 = !__ltu64($l13, $l5);
if ($t174) { continue 1; }
$t175 = __loadI32((($l4 + (__mul32($l13, 28))) & 0xFFFFFFFF));
$l11 = $t175;
continue 1;
}
} while (false);
F1070::run(($l12 + 1136) & 0xFFFFFFFF);
} while (false);
$l13 = 0;
break 4;
} while (false);
$t176 = __loadI64($l21);
__storeI64($l27, $t176);
$t177 = __loadI64($l21 + 8);
__storeI64($l27 + 8, $t177);
$t178 = __loadI64($l21 + 16);
__storeI64($l27 + 16, $t178);
break 2;
} while (false);
F1070::run(($l12 + 1136) & 0xFFFFFFFF);
$t179 = __loadI64($l22);
__storeI64($l27, $t179);
$t180 = __loadI64($l22 + 8);
__storeI64($l27 + 8, $t180);
$t181 = __loadI64($l22 + 16);
__storeI64($l27 + 16, $t181);
} while (false);
$l13 = 1;
} while (false);
__storeI328($l12 + 736, $l13);
__storeI328($l12 + 792, 0);
do {
do {
do {
do {
do {
do {
do {
do {
$t182 = ($l13 === 0);
if ($t182) { break 1; }
$t183 = __loadI64($l27 + 16);
__storeI64($l12 + 784, $t183);
$t184 = __loadI64($l27 + 8);
__storeI64($l12 + 776, $t184);
$t185 = __loadI64($l27);
__storeI64($l12 + 768, $t185);
$t186 = __loadI64($l8);
__storeI64($l12 + 392, $t186);
$t187 = __loadI64($l8 + 8);
__storeI64($l12 + 400, $t187);
$t188 = __loadI64($l8 + 16);
__storeI64($l12 + 408, $t188);
F601::run(($l12 + 392) & 0xFFFFFFFF);
$t189 = __loadI64($l12 + 408);
__storeI64($l12 + 728, $t189);
$t190 = __loadI64($l12 + 400);
__storeI64($l12 + 720, $t190);
$t191 = __loadI64($l12 + 392);
__storeI64($l12 + 712, $t191);
$t192 = __loadI64($l12 + 864);
$l14 = $t192;
__storeI64($l12 + 384, $l14);
$t193 = __loadI64($l12 + 848);
__storeI64($l12 + 368, $t193);
$t194 = __loadI64($l12 + 856);
__storeI64($l12 + 376, $t194);
$t195 = ($l14 > 0);
if ($t195) { break 2; }
$t196 = ($l14 === -5764607523034234880);
if ($t196) { break 2; }
break 3;
} while (false);
do {
$t197 = ($l40 < 1);
if ($t197) { break 1; }
F61::run(($l12 + 848) & 0xFFFFFFFF);
} while (false);
__storeI328($l12 + 680, 0);
$t198 = __loadI328U($l10 + 12);
$t199 = ($t198 === 0);
if ($t199) { break 5; }
break 3;
} while (false);
F179::run(($l12 + 368) & 0xFFFFFFFF);
} while (false);
do {
$t200 = ($l40 < 1);
if ($t200) { break 1; }
F61::run(($l12 + 848) & 0xFFFFFFFF);
} while (false);
$t201 = __loadI32($l12 + 712);
$l13 = $t201;
do {
$t202 = __loadI64($l12 + 720);
$l14 = $t202;
$t203 = __loadI64($l12 + 728);
$l37 = $t203;
$t204 = __ltu64($l14, $l37);
if ($t204) { break 1; }
F68::run(($l12 + 8) & 0xFFFFFFFF, $l13, $l14, $l37, 24, 3491359075);
__storeI64($l12 + 712, 0);
$t205 = __loadI32($l12 + 8);
$l13 = $t205;
__storeI32($l12 + 712, $l13);
$t206 = __loadI64($l12 + 16);
$l37 = $t206;
__storeI64($l12 + 728, $l37);
} while (false);
$l11 = ($l13 + (__mul32((($l14 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t207 = __loadI64($l12 + 384);
__storeI64($l11 + 16, $t207);
$t208 = __loadI64($l12 + 376);
__storeI64($l11 + 8, $t208);
$t209 = __loadI64($l12 + 368);
__storeI64($l11, $t209);
$l14 = __add64($l14, 1);
__storeI64($l12 + 720, $l14);
F1065::run(($l12 + 680) & 0xFFFFFFFF, ($l12 + 768) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 712) & 0xFFFFFFFF, ($l12 + 792) & 0xFFFFFFFF, $l10, $l19);
F69::run($l13, $l14, $l37);
do {
$t210 = __loadI64($l12 + 784);
$t211 = ($t210 < 1);
if ($t211) { break 1; }
F61::run(($l12 + 768) & 0xFFFFFFFF);
} while (false);
$t212 = __loadI328U($l12 + 680);
$l13 = $t212;
$t213 = __loadI328U($l10 + 12);
$t214 = ($t213 === 0);
if ($t214) { break 2; }
$t215 = (($l13 & 255) !== 1);
if ($t215) { break 1; }
F1066::run(($l12 + 680) & 0xFFFFFFFF);
} while (false);
do {
$t216 = __loadI328U($l12 + 792);
$t217 = ($t216 !== 1);
if ($t217) { break 1; }
F1066::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
do {
$t218 = __loadI64($l12 + 840);
$t219 = ($t218 < 1);
if ($t219) { break 1; }
F61::run(($l12 + 824) & 0xFFFFFFFF);
} while (false);
F118::run(($l12 + 896) & 0xFFFFFFFF);
$l13 = 0;
break 10;
} while (false);
$t220 = __loadI328U($l12 + 792);
$l11 = $t220;
do {
$t221 = (($l13 & 255) === 0);
if ($t221) { break 1; }
do {
$t222 = (($l11 & 255) !== 1);
if ($t222) { break 1; }
F1066::run(($l12 + 792) & 0xFFFFFFFF);
} while (false);
do {
$t223 = __loadI64($l12 + 840);
$t224 = ($t223 < 1);
if ($t224) { break 1; }
F61::run(($l12 + 824) & 0xFFFFFFFF);
} while (false);
$t225 = __loadI64($l26 + 16);
$l14 = $t225;
__storeI64($l12 + 672, $l14);
$t226 = __loadI64($l26 + 8);
$l37 = $t226;
__storeI64($l12 + 664, $l37);
$t227 = __loadI64($l26);
__storeI64($l12 + 656, $t227);
do {
do {
$l37 = (($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l37;
$t228 = __ltu64(65536, $l37);
if ($t228) { break 1; }
$t229 = __loadI64($l10);
$l31 = $t229;
$t230 = !__ltu64((__sub64(65536, $l37)), $l31);
if ($t230) { break 2; }
} while (false);
do {
$t231 = ($l14 < 1);
if ($t231) { break 1; }
F61::run($l26);
} while (false);
F118::run(($l12 + 896) & 0xFFFFFFFF);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 11;
} while (false);
__storeI64($l10, __add64($l31, $l37));
F89::run(($l12 + 896) & 0xFFFFFFFF, $l26);
$t232 = ($l14 < 1);
if ($t232) { break 4; }
$l13 = ($l12 + 656) & 0xFFFFFFFF;
break 3;
} while (false);
$t233 = (($l11 & 255) === 0);
if ($t233) { break 1; }
$t234 = __loadI64($l25);
__storeI64($l12 + 344, $t234);
$t235 = __loadI64($l25 + 8);
__storeI64($l12 + 352, $t235);
$t236 = __loadI64($l25 + 16);
$l14 = $t236;
__storeI64($l12 + 360, $l14);
$t237 = __loadI64($l12 + 816);
$l37 = $t237;
do {
do {
$t238 = ($l14 > 0);
if ($t238) { break 1; }
$t239 = ($l14 !== -5764607523034234880);
if ($t239) { break 2; }
} while (false);
F179::run(($l12 + 344) & 0xFFFFFFFF);
$t240 = __loadI64($l12 + 360);
$l14 = $t240;
} while (false);
$t241 = F1067::run($l29, $l28, ($l12 + 344) & 0xFFFFFFFF);
$l13 = $t241;
do {
$t242 = ($l14 < 1);
if ($t242) { break 1; }
F61::run(($l12 + 344) & 0xFFFFFFFF);
} while (false);
do {
$t243 = (($l13 & 1) === 0);
if ($t243) { break 1; }
do {
$t244 = __loadI64($l12 + 840);
$t245 = ($t244 < 1);
if ($t245) { break 1; }
F61::run(($l12 + 824) & 0xFFFFFFFF);
} while (false);
F118::run(($l12 + 896) & 0xFFFFFFFF);
$t246 = __loadI64($l25 + 16);
__storeI64($l12 + 336, $t246);
$t247 = __loadI64($l25 + 8);
__storeI64($l12 + 328, $t247);
$t248 = __loadI64($l25);
__storeI64($l12 + 320, $t248);
do {
$t249 = __loadI328U($l9);
$t250 = ($t249 !== 1);
if ($t250) { break 1; }
F1066::run($l9);
} while (false);
__storeI328($l9, 1);
$t251 = __loadI64($l12 + 313);
__storeI64($l9 + 1, $t251);
$t252 = __loadI64($l12 + 321);
__storeI64($l9 + 9, $t252);
$t253 = __loadI64($l12 + 329);
__storeI64($l9 + 17, $t253);
$t254 = __loadI64($l12 + 336);
__storeI64($l9 + 24, $t254);
$l13 = 0;
break 10;
} while (false);
$t255 = ($l37 < 1);
if ($t255) { break 1; }
F61::run($l25);
} while (false);
do {
do {
do {
$t256 = $l35;
if ($t256) { break 1; }
__storeI328($l12 + 624, 0);
F1065::run(($l12 + 568) & 0xFFFFFFFF, ($l12 + 824) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 624) & 0xFFFFFFFF, $l10, $l19);
do {
$t257 = __loadI64($l12 + 840);
$t258 = ($t257 < 1);
if ($t258) { break 1; }
F61::run(($l12 + 824) & 0xFFFFFFFF);
} while (false);
$t259 = __loadI328U($l12 + 568);
$t260 = ($t259 === 0);
if ($t260) { break 2; }
do {
$t261 = __loadI328U($l12 + 624);
$t262 = ($t261 !== 1);
if ($t262) { break 1; }
F1066::run(($l12 + 624) & 0xFFFFFFFF);
} while (false);
$t263 = __loadI64($l24 + 16);
$l14 = $t263;
__storeI64($l12 + 616, $l14);
$t264 = __loadI64($l24 + 8);
$l37 = $t264;
__storeI64($l12 + 608, $l37);
$t265 = __loadI64($l24);
__storeI64($l12 + 600, $t265);
do {
$l37 = (($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l37;
$t266 = __ltu64(65536, $l37);
if ($t266) { break 1; }
$t267 = __loadI64($l10);
$l31 = $t267;
$t268 = !__ltu64((__sub64(65536, $l37)), $l31);
if ($t268) { break 4; }
} while (false);
do {
$t269 = ($l14 < 1);
if ($t269) { break 1; }
F61::run($l24);
} while (false);
F118::run(($l12 + 896) & 0xFFFFFFFF);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 11;
} while (false);
do {
$t270 = __loadI64($l12 + 840);
$t271 = ($t270 < 1);
if ($t271) { break 1; }
F61::run(($l12 + 824) & 0xFFFFFFFF);
} while (false);
F118::run(($l12 + 896) & 0xFFFFFFFF);
$l13 = 0;
break 10;
} while (false);
F118::run(($l12 + 896) & 0xFFFFFFFF);
$l13 = 0;
$t272 = __loadI328U($l12 + 624);
$t273 = ($t272 === 0);
if ($t273) { break 9; }
$t274 = __loadI64($l12 + 648);
__storeI64($l12 + 305, $t274);
$t275 = __loadI64($l12 + 640);
__storeI64($l12 + 297, $t275);
$t276 = __loadI64($l12 + 632);
__storeI64($l12 + 289, $t276);
do {
$t277 = __loadI328U($l9);
$t278 = ($t277 !== 1);
if ($t278) { break 1; }
F1066::run($l9);
} while (false);
__storeI328($l9, 1);
$t279 = __loadI64($l12 + 282);
__storeI64($l9 + 1, $t279);
$t280 = __loadI64($l12 + 290);
__storeI64($l9 + 9, $t280);
$t281 = __loadI64($l12 + 298);
__storeI64($l9 + 17, $t281);
$t282 = __loadI64($l12 + 305);
__storeI64($l9 + 24, $t282);
break 9;
} while (false);
__storeI64($l10, __add64($l31, $l37));
F89::run(($l12 + 896) & 0xFFFFFFFF, $l24);
$t283 = ($l14 < 1);
if ($t283) { break 2; }
$l13 = ($l12 + 600) & 0xFFFFFFFF;
} while (false);
F61::run($l13);
} while (false);
$l31 = __add64($l34, 1);
$t284 = ($l31 !== 0);
if ($t284) { continue 5; }
F38::run(1745679537, 511);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l34 = __add64($l34, 1);
continue 1;
}
} while (false);
F120::run(($l12 + 264) & 0xFFFFFFFF, ($l12 + 896) & 0xFFFFFFFF);
$t285 = __loadI32($l12 + 264);
$t286 = __loadI64($l12 + 272);
F598::run(($l12 + 240) & 0xFFFFFFFF, $t285, $t286);
$t287 = __loadI32($l12 + 240);
$l13 = $t287;
$t288 = __loadI32($l12 + 244);
$l11 = $t288;
$t289 = __loadI64($l12 + 248);
$l14 = $t289;
$t290 = __loadI64($l12 + 256);
__storeI64($l0 + 24, $t290);
__storeI64($l0 + 16, $l14);
__storeI32($l0 + 12, $l11);
__storeI32($l0 + 8, $l13);
F118::run(($l12 + 896) & 0xFFFFFFFF);
$l13 = 1;
break 3;
} while (false);
do {
$t291 = __loadI64($l10);
$l14 = $t291;
$t292 = __ltu64($l14, 65536);
if ($t292) { break 1; }
F118::run(($l12 + 896) & 0xFFFFFFFF);
__storeI328($l10 + 12, 1);
$l13 = 0;
break 3;
} while (false);
__storeI64($l10, __add64($l14, 1));
$t293 = __loadI328U((($l17 + (($l31 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F88::run(($l12 + 896) & 0xFFFFFFFF, $t293);
$l31 = __add64($l31, 1);
continue 1;
}
} while (false);
__storeI328($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 1216) & 0xFFFFFFFF;
}
}
