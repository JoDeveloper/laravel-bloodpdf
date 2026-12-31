<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1581 {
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
$l4 = ($__bloodpdfEngineG0 - 1632) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 1040) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l4 + 1000) & 0xFFFFFFFF, 0, 40);
__storeI64($l4 + 1252, 0);
__storeI32($l4 + 1248, 309776);
__storeI64($l4 + 1260, 0);
__storeI32($l4 + 1268, 0);
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
$t1 = __loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l5 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l7 = ($l6) ? $l1 : $t2;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = (($l4 + 1584) & 0xFFFFFFFF) | 4;
$l11 = ((($l4 + 1448) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = ((($l4 + 968) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ((($l4 + 1040) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l14 = ((($l4 + 1000) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l15 = ((($l4 + 928) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l16 = (($l4 + 1080) & 0xFFFFFFFF) | 4;
$l17 = ((($l4 + 928) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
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
$l30 = 1;
$l31 = 0;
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
$t3 = __loadI64($l2);
$l32 = $t3;
$t4 = !__ltu64($l32, $l5);
if ($t4) { break 1; }
do {
$t5 = __loadI328U((($l7 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = ($l6 > 32);
if ($t6) { break 1; }
$t7 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t7) { break 2; }
} while (false);
do {
do {
do {
do {
do {
do {
$t8 = ($l6 + 4294967261) & 0xFFFFFFFF;
if ($t8 === 0) { break 4; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 2; } elseif ($t8 === 3) { break 2; } elseif ($t8 === 4) { break 2; } elseif ($t8 === 5) { break 2; } elseif ($t8 === 6) { break 2; } elseif ($t8 === 7) { break 3; } elseif ($t8 === 8) { break 7; } elseif ($t8 === 9) { break 7; } elseif ($t8 === 10) { break 2; } elseif ($t8 === 11) { break 5; } else { break 1; }
} while (false);
do {
$t9 = ($l6 + 4294967238) & 0xFFFFFFFF;
if ($t9 === 0) { break 11; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 2; } elseif ($t9 === 3) { break 2; } elseif ($t9 === 4) { break 7; } else { break 1; }
} while (false);
$t10 = ($l6 === 91);
if ($t10) { break 5; }
$t11 = ($l6 === 126);
if ($t11) { break 6; }
} while (false);
$t12 = ((((($l6 & 223) + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t12) { break 7; }
$t13 = ($l6 + 4294967204) & 0xFFFFFFFF;
if ($t13 === 0) { break 7; } elseif ($t13 === 1) { break 8; } elseif ($t13 === 2) { break 8; } elseif ($t13 === 3) { break 7; } else { break 6; }
} while (false);
__storeI64($l2, __add64($l32, 1));
$l30 = 0;
continue 17;
} while (false);
__storeI64($l2, __add64($l32, 1));
F1583::run(($l4 + 72) & 0xFFFFFFFF, $l1, $l2);
$t14 = __loadI64($l4 + 88);
$l32 = $t14;
__storeI64($l4 + 1240, $l32);
$t15 = __loadI64($l4 + 80);
$l33 = $t15;
__storeI64($l4 + 1232, $l33);
$t16 = __loadI64($l4 + 72);
__storeI64($l4 + 1224, $t16);
do {
$t17 = (((($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $l33) === 0);
if ($t17) { break 1; }
do {
$t18 = __ltu64($l19, $l20);
if ($t18) { break 1; }
F68::run(($l4 + 56) & 0xFFFFFFFF, $l18, $l19, $l20, 24, 3061604525);
$t19 = __loadI32($l4 + 56);
$l18 = $t19;
$t20 = __loadI64($l4 + 64);
$l20 = $t20;
} while (false);
$l6 = ($l18 + (__mul32((($l19 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t21 = __loadI64($l4 + 1240);
__storeI64($l6 + 16, $t21);
$t22 = __loadI64($l4 + 1232);
__storeI64($l6 + 8, $t22);
$t23 = __loadI64($l4 + 1224);
__storeI64($l6, $t23);
$l19 = __add64($l19, 1);
$l30 = 0;
continue 17;
} while (false);
do {
$t24 = ($l32 < 1);
if ($t24) { break 1; }
F61::run(($l4 + 1224) & 0xFFFFFFFF);
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t25 = __loadI64($l4 + 1264);
$t26 = ($t25 < 1);
if ($t26) { break 18; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 18;
} while (false);
__storeI64($l2, __add64($l32, 1));
F1583::run(($l4 + 112) & 0xFFFFFFFF, $l1, $l2);
$t27 = __loadI64($l4 + 128);
$l32 = $t27;
__storeI64($l4 + 1216, $l32);
$t28 = __loadI64($l4 + 120);
$l33 = $t28;
__storeI64($l4 + 1208, $l33);
$t29 = __loadI64($l4 + 112);
__storeI64($l4 + 1200, $t29);
do {
$t30 = (((($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $l33) === 0);
if ($t30) { break 1; }
do {
$t31 = __ltu64($l22, $l23);
if ($t31) { break 1; }
F68::run(($l4 + 96) & 0xFFFFFFFF, $l21, $l22, $l23, 24, 3061604525);
$t32 = __loadI32($l4 + 96);
$l21 = $t32;
$t33 = __loadI64($l4 + 104);
$l23 = $t33;
} while (false);
$l6 = ($l21 + (__mul32((($l22 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t34 = __loadI64($l4 + 1216);
__storeI64($l6 + 16, $t34);
$t35 = __loadI64($l4 + 1208);
__storeI64($l6 + 8, $t35);
$t36 = __loadI64($l4 + 1200);
__storeI64($l6, $t36);
$l22 = __add64($l22, 1);
$l30 = 0;
continue 16;
} while (false);
do {
$t37 = ($l32 < 1);
if ($t37) { break 1; }
F61::run(($l4 + 1200) & 0xFFFFFFFF);
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t38 = __loadI64($l4 + 1264);
$t39 = ($t38 < 1);
if ($t39) { break 17; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 17;
} while (false);
$l34 = 0;
$l35 = __add64($l32, 1);
$l33 = $l35;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = $l33;
$l37 = ($l36 & 0xFFFFFFFF);
$l6 = ($l7 + $l37) & 0xFFFFFFFF;
$l38 = $l34 & 255;
$l32 = $l36;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = !__ltu64($l32, $l5);
if ($t40) { break 3; }
$t41 = __loadI328U($l6);
$l30 = $t41;
$t42 = ($l38 === 0);
if ($t42) { break 2; }
$l33 = __add64($l32, 1);
do {
$t43 = ($l30 !== 92);
if ($t43) { break 1; }
$t44 = !__ltu64($l33, $l5);
if ($t44) { break 1; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l32 = __add64($l32, 2);
continue 2;
} while (false);
break;
}
$l34 = (($l30 === $l38)) ? 0 : $l34;
continue 3;
} while (false);
$l33 = __add64($l36, 1);
do {
do {
$t45 = ($l30 !== 92);
if ($t45) { break 1; }
$t46 = !__ltu64($l33, $l5);
if ($t46) { break 1; }
$l33 = __add64($l36, 2);
break 2;
} while (false);
$l34 = $l30;
$t47 = ($l30 === 34);
if ($t47) { continue 3; }
$l34 = $l30;
$t48 = ($l30 === 39);
if ($t48) { continue 3; }
$t49 = ($l30 === 93);
if ($t49) { break 4; }
} while (false);
$l34 = 0;
continue 2;
} while (false);
break;
}
__storeI64($l2, $l32);
break 16;
} while (false);
__storeI64($l2, $l36);
$t50 = __loadI328U((($l7 + $l37) & 0xFFFFFFFF));
$t51 = ($t50 !== 93);
if ($t51) { break 15; }
F78::run(($l4 + 360) & 0xFFFFFFFF, $l1, $l35, $l36);
$t52 = __loadI64($l4 + 360);
$l32 = $t52;
$t53 = __loadI64($l4 + 368);
$l36 = $t53;
$t54 = __loadI64($l4 + 376);
$l35 = $t54;
__storeI64($l2, $l33);
__storeI64($l4 + 1192, $l35);
__storeI64($l4 + 1184, $l36);
__storeI64($l4 + 1176, $l32);
F59::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 1176) & 0xFFFFFFFF);
$t55 = __loadI64($l4 + 352);
$l32 = $t55;
__storeI64($l4 + 1288, $l32);
$t56 = __loadI64($l4 + 344);
$l33 = $t56;
__storeI64($l4 + 1280, $l33);
$t57 = __loadI32($l4 + 340);
__storeI32($l4 + 1276, $t57);
$t58 = __loadI32($l4 + 336);
$l6 = $t58;
__storeI32($l4 + 1272, $l6);
$l30 = (int)(($l32 < -6917529027641081856));
$l36 = ($l30) ? ((__shru64($l32, 56)) & 31) : $l33;
$t59 = ($l36 === 0);
if ($t59) { break 11; }
$l30 = ($l30) ? (($l4 + 1272) & 0xFFFFFFFF) : $l6;
$l32 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t60 = ($l36 !== $l32);
if ($t60) { break 1; }
$l32 = $l36;
break 3;
} while (false);
do {
$t61 = __loadI328U($l30);
$l6 = $t61;
$t62 = ($l6 > 32);
if ($t62) { break 1; }
$t63 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t63) { break 3; }
} while (false);
do {
$l38 = ($l6 + 4294967260) & 0xFFFFFFFF;
$t64 = ($l38 > 25);
if ($t64) { break 1; }
$t65 = ((1 << ($l38 & 31)) & 0xFFFFFFFF) & 33554497;
if ($t65) { break 3; }
} while (false);
do {
do {
$t66 = ($l6 + 4294967172) & 0xFFFFFFFF;
if ($t66 === 0) { break 4; } elseif ($t66 === 1) { break 2; } elseif ($t66 === 2) { break 4; } else { break 1; }
} while (false);
$t67 = ($l6 === 94);
if ($t67) { break 3; }
} while (false);
$l30 = ($l30 + 1) & 0xFFFFFFFF;
$l32 = __add64($l32, 1);
continue 1;
}
} while (false);
F78::run(($l4 + 312) & 0xFFFFFFFF, ($l4 + 1272) & 0xFFFFFFFF, 0, $l32);
$t68 = __loadI64($l4 + 328);
$l33 = $t68;
__storeI64($l4 + 1552, $l33);
$t69 = __loadI64($l4 + 320);
__storeI64($l4 + 1544, $t69);
$t70 = __loadI64($l4 + 312);
__storeI64($l4 + 1536, $t70);
F60::run(($l4 + 288) & 0xFFFFFFFF, ($l4 + 1536) & 0xFFFFFFFF);
$t71 = __loadI64($l4 + 304);
$l39 = $t71;
__storeI64($l4 + 1624, $l39);
$t72 = __loadI64($l4 + 296);
__storeI64($l4 + 1616, $t72);
$t73 = __loadI64($l4 + 288);
__storeI64($l4 + 1608, $t73);
do {
$t74 = ($l33 < 1);
if ($t74) { break 1; }
F61::run(($l4 + 1536) & 0xFFFFFFFF);
} while (false);
$l33 = (__ltu64($l32, $l36)) ? $l36 : $l32;
$t75 = __loadI32($l4 + 1272);
$t76 = __loadI64($l4 + 1288);
$l35 = $t76;
$l34 = (($l35 < -6917529027641081856)) ? (($l4 + 1272) & 0xFFFFFFFF) : $t75;
$l6 = ($l34 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l33 === $l32);
if ($t77) { break 2; }
$t78 = __loadI328U($l6);
$l30 = $t78;
$t79 = ($l30 > 32);
if ($t79) { break 3; }
$t80 = (((((__shru64(4294981120, $l30)) & 0xFFFFFFFF)) & 1) === 0);
if ($t80) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l32 = __add64($l32, 1);
continue 1;
}
} while (false);
do {
$t81 = ($l35 < 1);
if ($t81) { break 1; }
F61::run(($l4 + 1272) & 0xFFFFFFFF);
} while (false);
$t82 = __loadI64($l4 + 1624);
__storeI64($l4 + 1168, $t82);
$t83 = __loadI64($l4 + 1616);
__storeI64($l4 + 1160, $t83);
$t84 = __loadI64($l4 + 1608);
__storeI64($l4 + 1152, $t84);
__storeI64($l4 + 1128, 0);
__storeI64($l4 + 1136, 0);
$l38 = 0;
__storeI32($l4 + 1144, 0);
$l34 = 309776;
$l37 = 0;
break 10;
} while (false);
$l33 = __add64($l32, 1);
$l38 = 1;
do {
$t85 = ($l30 === 61);
if ($t85) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t86 = !__ltu64($l33, $l36);
if ($t86) { break 1; }
$t87 = __loadI328U((($l34 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t88 = ($t87 !== 61);
if ($t88) { break 3; }
$l38 = 2;
$t89 = ($l30 + 4294967172) & 0xFFFFFFFF;
if ($t89 === 0) { break 8; } elseif ($t89 === 1) { break 7; } elseif ($t89 === 2) { break 9; } else { break 2; }
} while (false);
do {
$t90 = ($l39 < 1);
if ($t90) { break 1; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
$t91 = __loadI64($l4 + 1288);
$l35 = $t91;
} while (false);
$t92 = ($l35 >= 1);
if ($t92) { break 3; }
break 19;
} while (false);
$t93 = ($l30 === 36);
if ($t93) { break 3; }
$t94 = ($l30 === 42);
if ($t94) { break 4; }
$t95 = ($l30 !== 94);
if ($t95) { break 5; }
$l38 = 4;
break 7;
} while (false);
do {
$t96 = ($l39 < 1);
if ($t96) { break 1; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
$t97 = __loadI64($l4 + 1288);
$l35 = $t97;
} while (false);
$t98 = ($l35 < 1);
if ($t98) { break 17; }
} while (false);
F61::run(($l4 + 1272) & 0xFFFFFFFF);
break 16;
} while (false);
$l38 = 5;
break 4;
} while (false);
$l38 = 6;
break 3;
} while (false);
do {
$t99 = ($l39 < 1);
if ($t99) { break 1; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
$t100 = __loadI64($l4 + 1288);
$l35 = $t100;
} while (false);
$l6 = 1;
$t101 = ($l35 < 1);
if ($t101) { break 15; }
F61::run(($l4 + 1272) & 0xFFFFFFFF);
break 15;
} while (false);
$l38 = 3;
} while (false);
$l33 = __add64($l32, 2);
} while (false);
$l35 = (__ltu64($l33, $l36)) ? $l36 : $l33;
$l6 = ($l34 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t102 = ($l35 !== $l33);
if ($t102) { break 1; }
__storeI32($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
break 9;
} while (false);
do {
$t103 = __loadI648U($l6);
$l32 = $t103;
$t104 = __ltu64(32, $l32);
if ($t104) { break 1; }
$t105 = (((((__shru64(4294981120, $l32)) & 0xFFFFFFFF)) & 1) === 0);
if ($t105) { break 1; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l33 = __add64($l33, 1);
continue 2;
} while (false);
break;
}
__storeI32($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
$t106 = !__ltu64($l33, $l36);
if ($t106) { break 6; }
do {
$t107 = __loadI328U((($l34 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l37 = $t107;
$t108 = ($l37 === 39);
if ($t108) { break 1; }
$t109 = ($l37 !== 34);
if ($t109) { break 7; }
} while (false);
__storeI64($l4 + 1472, 0);
__storeI64($l4 + 1464, 0);
__storeI64($l4 + 1456, 0);
__storeI64($l4 + 1448, 0);
$l33 = __add64($l33, 1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l40 = (int)(!__ltu64($l33, $l36));
$t110 = $l40;
if ($t110) { break 2; }
$t111 = __loadI32($l4 + 1272);
$t112 = __loadI64($l4 + 1288);
$l30 = (($t112 < -6917529027641081856)) ? (($l4 + 1272) & 0xFFFFFFFF) : $t111;
$t113 = __loadI328U((($l30 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t113;
$t114 = ($l6 === $l37);
if ($t114) { break 2; }
$l32 = __add64($l33, 1);
do {
do {
$t115 = ($l6 !== 92);
if ($t115) { break 1; }
$t116 = __ltu64($l32, $l36);
if ($t116) { break 2; }
} while (false);
F88::run(($l4 + 1448) & 0xFFFFFFFF, $l6);
$l33 = $l32;
continue 2;
} while (false);
$t117 = __loadI328U((($l30 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F88::run(($l4 + 1448) & 0xFFFFFFFF, $t117);
$l33 = __add64($l33, 2);
continue 1;
}
} while (false);
F120::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 1448) & 0xFFFFFFFF);
$t118 = __loadI32($l4 + 272);
$t119 = __loadI64($l4 + 280);
F598::run(($l4 + 248) & 0xFFFFFFFF, $t118, $t119);
$t120 = __loadI32($l4 + 248);
$l34 = $t120;
$t121 = __loadI32($l4 + 252);
$l6 = $t121;
$t122 = __loadI64($l4 + 256);
$l32 = $t122;
$t123 = __loadI64($l4 + 264);
$l35 = $t123;
F118::run(($l4 + 1448) & 0xFFFFFFFF);
__storeI64($l4 + 1600, $l35);
__storeI64($l4 + 1592, $l32);
__storeI32($l4 + 1588, $l6);
__storeI32($l4 + 1584, $l34);
$t124 = $l40;
if ($t124) { break 8; }
$t125 = __loadI32($l4 + 1272);
$t126 = __loadI64($l4 + 1288);
$t127 = __loadI328U(((((($t126 < -6917529027641081856)) ? (($l4 + 1272) & 0xFFFFFFFF) : $t125) + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l33 = __add64($l33, (((int)(($t127 === $l37)))));
break 8;
} while (false);
$l6 = 1;
do {
$t128 = (($l30 & 1) === 0);
if ($t128) { break 1; }
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t129 = __loadI64($l4 + 1264);
$t130 = ($t129 < 1);
if ($t130) { break 16; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 16;
} while (false);
$t131 = __loadI64($l4 + 1264);
__storeI64($l9 + 16, $t131);
$t132 = __loadI64($l4 + 1256);
__storeI64($l9 + 8, $t132);
$t133 = __loadI64($l4 + 1248);
__storeI64($l9, $t133);
__storeI328($l0 + 128, $l31);
__storeI64($l0 + 120, $l29);
__storeI64($l0 + 112, $l28);
__storeI32($l0 + 108, 0);
__storeI32($l0 + 104, $l27);
__storeI64($l0 + 96, $l26);
__storeI64($l0 + 88, $l25);
__storeI32($l0 + 84, 0);
__storeI32($l0 + 80, $l24);
__storeI64($l0 + 72, $l23);
__storeI64($l0 + 64, $l22);
__storeI32($l0 + 60, 0);
__storeI32($l0 + 56, $l21);
__storeI64($l0 + 48, $l20);
__storeI64($l0 + 40, $l19);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l18);
break 15;
} while (false);
$t134 = ($l6 !== 45);
if ($t134) { break 2; }
} while (false);
F1583::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2);
$t135 = __loadI64($l4 + 48);
$l32 = $t135;
__storeI64($l4 + 920, $l32);
$t136 = __loadI64($l4 + 40);
$l33 = $t136;
__storeI64($l4 + 912, $l33);
$t137 = __loadI64($l4 + 32);
__storeI64($l4 + 904, $t137);
do {
$t138 = (((int)((((($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $l33) === 0))) === 0);
if ($t138) { break 1; }
do {
$t139 = ($l32 < 1);
if ($t139) { break 1; }
F61::run(($l4 + 904) & 0xFFFFFFFF);
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t140 = __loadI64($l4 + 1264);
$t141 = ($t140 < 1);
if ($t141) { break 14; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 14;
} while (false);
F60::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 904) & 0xFFFFFFFF);
$t142 = __loadI64($l4 + 24);
$l33 = $t142;
$t143 = __loadI64($l4 + 16);
$l36 = $t143;
$t144 = __loadI32($l4 + 12);
$l6 = $t144;
$t145 = __loadI32($l4 + 8);
$l30 = $t145;
do {
$t146 = ($l32 < 1);
if ($t146) { break 1; }
F61::run(($l4 + 904) & 0xFFFFFFFF);
} while (false);
do {
$t147 = __loadI64($l4 + 1264);
$t148 = ($t147 < 1);
if ($t148) { break 1; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1264, $l33);
__storeI64($l4 + 1256, $l36);
__storeI32($l4 + 1252, $l6);
__storeI32($l4 + 1248, $l30);
$l30 = 0;
continue 11;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t149 = __loadI64($l4 + 1264);
$t150 = ($t149 < 1);
if ($t150) { break 12; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 12;
} while (false);
$l33 = __add64($l32, 1);
__storeI64($l2, $l33);
$l41 = 0;
do {
$t151 = !__ltu64($l33, $l5);
if ($t151) { break 1; }
$t152 = __loadI328U((($l7 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t153 = ($t152 !== 58);
if ($t153) { break 1; }
__storeI64($l2, __add64($l32, 2));
$l41 = 1;
} while (false);
F1583::run(($l4 + 760) & 0xFFFFFFFF, $l1, $l2);
$t154 = __loadI64($l4 + 776);
$l32 = $t154;
__storeI64($l4 + 896, $l32);
$t155 = __loadI64($l4 + 768);
__storeI64($l4 + 888, $t155);
$t156 = __loadI64($l4 + 760);
__storeI64($l4 + 880, $t156);
F60::run(($l4 + 736) & 0xFFFFFFFF, ($l4 + 880) & 0xFFFFFFFF);
$t157 = __loadI64($l4 + 752);
$l36 = $t157;
$t158 = __loadI64($l4 + 744);
$l35 = $t158;
$t159 = __loadI32($l4 + 740);
$l6 = $t159;
$t160 = __loadI32($l4 + 736);
$l40 = $t160;
do {
$t161 = ($l32 < 1);
if ($t161) { break 1; }
F61::run(($l4 + 880) & 0xFFFFFFFF);
} while (false);
$l33 = 0;
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI32($l16 + 16, 0);
__storeI64($l4 + 1120, $l36);
__storeI64($l4 + 1112, $l35);
__storeI32($l4 + 1108, $l6);
__storeI32($l4 + 1104, $l40);
__storeI32($l4 + 1080, 309776);
$l30 = 1;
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
do {
do {
do {
$t162 = __loadI64($l2);
$l32 = $t162;
$t163 = !__ltu64($l32, $l5);
if ($t163) { break 1; }
$t164 = __loadI328U((($l7 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t165 = ($t164 !== 40);
if ($t165) { break 1; }
$l42 = 1;
$l39 = __add64($l32, 1);
$l33 = $l39;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l38 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l43 = $l33;
$l6 = ($l7 + (($l43 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l32 = $l43;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l34 = (int)(!__ltu64($l32, $l5));
$t166 = ($l34 === 0);
if ($t166) { break 1; }
$l43 = $l32;
break 6;
} while (false);
$t167 = __loadI328U($l6);
$l30 = $t167;
$l37 = $l38 & 255;
$t168 = ($l37 === 0);
if ($t168) { break 2; }
$l33 = __add64($l32, 1);
do {
$t169 = ($l30 !== 92);
if ($t169) { break 1; }
$t170 = !__ltu64($l33, $l5);
if ($t170) { break 1; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l32 = __add64($l32, 2);
continue 2;
} while (false);
break;
}
$l38 = (($l30 === $l37)) ? 0 : $l38;
continue 2;
} while (false);
$l33 = __add64($l43, 1);
do {
$t171 = ($l30 !== 92);
if ($t171) { break 1; }
$t172 = !__ltu64($l33, $l5);
if ($t172) { break 1; }
$l33 = __add64($l43, 2);
continue 5;
} while (false);
$l38 = $l30;
do {
$t173 = ($l30 + 4294967262) & 0xFFFFFFFF;
if ($t173 === 0) { continue 2; } elseif ($t173 === 1) { continue 5; } elseif ($t173 === 2) { continue 5; } elseif ($t173 === 3) { continue 5; } elseif ($t173 === 4) { continue 5; } elseif ($t173 === 5) { continue 2; } elseif ($t173 === 6) { break 1; } elseif ($t173 === 7) { break 3; } else { continue 5; }
} while (false);
break;
}
$l6 = ($l42 + 1) & 0xFFFFFFFF;
$t174 = (__s32($l6) < __s32($l42));
if ($t174) { break 5; }
$l42 = $l6;
continue 3;
} while (false);
$l42 = ($l42 + 4294967295) & 0xFFFFFFFF;
$t175 = $l42;
if ($t175) { continue 2; }
} while (false);
break;
}
__storeI64($l2, $l43);
F78::run(($l4 + 712) & 0xFFFFFFFF, $l1, $l39, $l43);
$t176 = __loadI64($l4 + 728);
$l33 = $t176;
$t177 = __loadI64($l4 + 720);
$l32 = $t177;
$t178 = __loadI32($l4 + 716);
$l6 = $t178;
$t179 = __loadI32($l4 + 712);
$l30 = $t179;
do {
$t180 = __loadI64($l4 + 1096);
$t181 = ($t180 < 1);
if ($t181) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1096, $l33);
__storeI64($l4 + 1088, $l32);
__storeI32($l4 + 1084, $l6);
__storeI32($l4 + 1080, $l30);
$l30 = 0;
$t182 = $l34;
if ($t182) { break 1; }
$t183 = __loadI328U((($l7 + (($l43 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t184 = ($t183 !== 41);
if ($t184) { break 1; }
__storeI64($l2, __add64($l43, 1));
} while (false);
do {
$l6 = (int)(($l36 < -6917529027641081856));
$l32 = __add64((($l6) ? ((__shru64($l36, 56)) & 31) : $l35), -5);
$t185 = __ltu64(10, $l32);
if ($t185) { break 1; }
$l6 = ($l6) ? (($l4 + 1104) & 0xFFFFFFFF) : $l40;
do {
do {
do {
do {
do {
do {
$t186 = ($l32 & 0xFFFFFFFF);
if ($t186 === 0) { break 6; } elseif ($t186 === 1) { break 1; } elseif ($t186 === 2) { break 7; } elseif ($t186 === 3) { break 7; } elseif ($t186 === 4) { break 7; } elseif ($t186 === 5) { break 2; } elseif ($t186 === 6) { break 7; } elseif ($t186 === 7) { break 3; } elseif ($t186 === 8) { break 4; } elseif ($t186 === 9) { break 7; } elseif ($t186 === 10) { break 5; } else { break 6; }
} while (false);
do {
$t187 = __loadI6432U((($l6 + 2) & 0xFFFFFFFF));
$t188 = __loadI6432U($l6);
$l32 = ($t187 << (32 & 63)) | $t188;
$t189 = ($l32 === 7310027630922065250);
if ($t189) { break 1; }
$t190 = ($l32 !== 8243112832144662893);
if ($t190) { break 7; }
do {
$t191 = ($l33 < 1);
if ($t191) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$l31 = 3;
$l30 = 0;
$t192 = ($l36 < 1);
if ($t192) { continue 46; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
continue 46;
} while (false);
do {
$t193 = ($l33 < 1);
if ($t193) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$l31 = 1;
$l30 = 0;
$t194 = ($l36 < 1);
if ($t194) { continue 45; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
continue 45;
} while (false);
$t195 = F20::run($l6, 270579, 10);
$t196 = $t195;
if ($t196) { break 5; }
do {
$t197 = ($l33 < 1);
if ($t197) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$l31 = 4;
$l30 = 0;
$t198 = ($l36 < 1);
if ($t198) { continue 44; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
continue 44;
} while (false);
$t199 = F20::run($l6, 266261, 12);
$t200 = $t199;
if ($t200) { break 4; }
do {
$t201 = ($l33 < 1);
if ($t201) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$l31 = 5;
$l30 = 0;
$t202 = ($l36 < 1);
if ($t202) { continue 43; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
continue 43;
} while (false);
$t203 = F20::run($l6, 268319, 13);
$t204 = $t203;
if ($t204) { break 3; }
do {
$t205 = ($l33 < 1);
if ($t205) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$l31 = 6;
$l30 = 0;
$t206 = ($l36 < 1);
if ($t206) { continue 42; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
continue 42;
} while (false);
$t207 = F20::run($l6, 266446, 15);
$t208 = $t207;
if ($t208) { break 2; }
do {
$t209 = ($l33 < 1);
if ($t209) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$l31 = 7;
$l30 = 0;
$t210 = ($l36 < 1);
if ($t210) { continue 41; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
continue 41;
} while (false);
$t211 = __loadI6432U((($l6 + 1) & 0xFFFFFFFF));
$t212 = __loadI6432U($l6);
$t213 = ((($t211 << (32 & 63)) | $t212) === 8243122676109174369);
if ($t213) { break 31; }
} while (false);
do {
$t214 = ($l41 === 0);
if ($t214) { break 1; }
do {
$t215 = ($l33 < 1);
if ($t215) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t216 = ($l36 < 1);
if ($t216) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t217 = __loadI64($l4 + 1264);
$t218 = ($t217 < 1);
if ($t218) { break 42; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 42;
} while (false);
__storeI64($l4 + 872, 0);
__storeI64($l4 + 864, 254);
__storeI32($l4 + 860, 0);
__storeI32($l4 + 856, 291526);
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
do {
$t219 = F58::run(($l4 + 856) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF);
$t220 = $t219;
if ($t220 === 0) { break 1; } elseif ($t220 === 1) { break 2; } elseif ($t220 === 2) { break 3; } elseif ($t220 === 3) { break 4; } elseif ($t220 === 4) { break 5; } elseif ($t220 === 5) { break 6; } elseif ($t220 === 6) { break 7; } elseif ($t220 === 7) { break 8; } elseif ($t220 === 8) { break 9; } elseif ($t220 === 9) { break 11; } elseif ($t220 === 10) { break 10; } elseif ($t220 === 11) { break 12; } elseif ($t220 === 12) { break 13; } elseif ($t220 === 13) { break 14; } elseif ($t220 === 14) { break 15; } elseif ($t220 === 15) { break 16; } elseif ($t220 === 16) { break 17; } elseif ($t220 === 17) { break 18; } elseif ($t220 === 18) { break 19; } elseif ($t220 === 19) { break 20; } elseif ($t220 === 20) { break 21; } elseif ($t220 === 21) { break 22; } elseif ($t220 === 22) { break 23; } elseif ($t220 === 23) { break 24; } elseif ($t220 === 24) { break 25; } elseif ($t220 === 25) { break 26; } elseif ($t220 === 26) { break 27; } elseif ($t220 === 27) { break 28; } else { break 29; }
} while (false);
do {
$t221 = __loadI64($l4 + 1096);
$t222 = ($t221 < 1);
if ($t222) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t223 = ($l36 < 1);
if ($t223) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 0);
break 57;
} while (false);
do {
$t224 = __loadI64($l4 + 1096);
$t225 = ($t224 < 1);
if ($t225) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t226 = ($l36 < 1);
if ($t226) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 1);
break 56;
} while (false);
do {
$t227 = __loadI64($l4 + 1096);
$t228 = ($t227 < 1);
if ($t228) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t229 = ($l36 < 1);
if ($t229) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 2);
break 55;
} while (false);
do {
$t230 = __loadI64($l4 + 1096);
$t231 = ($t230 < 1);
if ($t231) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t232 = ($l36 < 1);
if ($t232) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 3);
break 54;
} while (false);
do {
$t233 = __loadI64($l4 + 1096);
$t234 = ($t233 < 1);
if ($t234) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t235 = ($l36 < 1);
if ($t235) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 4);
break 53;
} while (false);
do {
$t236 = __loadI64($l4 + 1096);
$t237 = ($t236 < 1);
if ($t237) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t238 = ($l36 < 1);
if ($t238) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 5);
break 52;
} while (false);
do {
$t239 = __loadI64($l4 + 1096);
$t240 = ($t239 < 1);
if ($t240) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t241 = ($l36 < 1);
if ($t241) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 10);
break 51;
} while (false);
do {
$t242 = __loadI64($l4 + 1096);
$t243 = ($t242 < 1);
if ($t243) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t244 = ($l36 < 1);
if ($t244) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 11);
break 50;
} while (false);
do {
$t245 = __loadI64($l4 + 1096);
$t246 = ($t245 < 1);
if ($t246) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$t247 = ($l36 >= 1);
if ($t247) { break 47; }
break 48;
} while (false);
do {
$t248 = __loadI64($l4 + 1096);
$t249 = ($t248 < 1);
if ($t249) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$t250 = ($l36 >= 1);
if ($t250) { break 46; }
break 47;
} while (false);
do {
$t251 = __loadI64($l4 + 1096);
$t252 = ($t251 < 1);
if ($t252) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t253 = ($l36 < 1);
if ($t253) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 26);
break 47;
} while (false);
do {
$t254 = ($l36 < 1);
if ($t254) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1586::run(($l4 + 1040) & 0xFFFFFFFF, ($l4 + 1080) & 0xFFFFFFFF, $l3);
$t255 = __loadI64($l4 + 1096);
$t256 = ($t255 >= 1);
if ($t256) { break 42; }
break 43;
} while (false);
do {
$t257 = ($l36 < 1);
if ($t257) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1586::run(($l4 + 1000) & 0xFFFFFFFF, ($l4 + 1080) & 0xFFFFFFFF, $l3);
$t258 = __loadI64($l4 + 1096);
$t259 = ($t258 >= 1);
if ($t259) { break 39; }
break 40;
} while (false);
do {
$t260 = ($l36 < 1);
if ($t260) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1580::run(($l4 + 400) & 0xFFFFFFFF, ($l4 + 1080) & 0xFFFFFFFF);
$t261 = __loadI64($l4 + 408);
$l33 = $t261;
$t262 = __loadI64($l4 + 400);
$l32 = $t262;
$t263 = __loadI64($l4 + 1096);
$t264 = ($t263 >= 1);
if ($t264) { break 36; }
break 37;
} while (false);
do {
$t265 = ($l36 < 1);
if ($t265) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1580::run(($l4 + 416) & 0xFFFFFFFF, ($l4 + 1080) & 0xFFFFFFFF);
$t266 = __loadI64($l4 + 424);
$l33 = $t266;
$t267 = __loadI64($l4 + 416);
$l32 = $t267;
$t268 = __loadI64($l4 + 1096);
$t269 = ($t268 >= 1);
if ($t269) { break 33; }
break 34;
} while (false);
do {
$t270 = __loadI64($l4 + 1096);
$t271 = ($t270 < 1);
if ($t271) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t272 = ($l36 < 1);
if ($t272) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 13);
break 42;
} while (false);
do {
$t273 = __loadI64($l4 + 1096);
$t274 = ($t273 < 1);
if ($t274) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t275 = ($l36 < 1);
if ($t275) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 14);
break 41;
} while (false);
do {
$t276 = __loadI64($l4 + 1096);
$t277 = ($t276 < 1);
if ($t277) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t278 = ($l36 < 1);
if ($t278) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 15);
break 40;
} while (false);
do {
$t279 = ($l36 < 1);
if ($t279) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F699::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 1080) & 0xFFFFFFFF);
$t280 = __loadI64($l4 + 496);
$l33 = $t280;
$t281 = __loadI64($l4 + 488);
$l32 = $t281;
$t282 = __loadI32($l4 + 484);
$l30 = $t282;
$t283 = __loadI32($l4 + 480);
$l6 = $t283;
$t284 = __loadI64($l4 + 1096);
$t285 = ($t284 >= 1);
if ($t285) { break 27; }
break 28;
} while (false);
do {
$t286 = ($l36 < 1);
if ($t286) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1587::run(($l4 + 968) & 0xFFFFFFFF, ($l4 + 1080) & 0xFFFFFFFF, $l3);
$t287 = __loadI64($l4 + 1096);
$t288 = ($t287 >= 1);
if ($t288) { break 24; }
break 25;
} while (false);
do {
$t289 = ($l36 < 1);
if ($t289) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1588::run($l17, ($l4 + 1080) & 0xFFFFFFFF, $l3);
$t290 = __loadI64($l4 + 1096);
$t291 = ($t290 >= 1);
if ($t291) { break 21; }
break 22;
} while (false);
do {
$t292 = ($l36 < 1);
if ($t292) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1588::run($l17, ($l4 + 1080) & 0xFFFFFFFF, $l3);
$t293 = __loadI64($l4 + 1096);
$t294 = ($t293 >= 1);
if ($t294) { break 18; }
break 19;
} while (false);
do {
$t295 = ($l36 < 1);
if ($t295) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
$l37 = 1;
$t296 = ($l3 > 15);
if ($t296) { break 10; }
F59::run(($l4 + 688) & 0xFFFFFFFF, ($l4 + 1080) & 0xFFFFFFFF);
$t297 = __loadI64($l4 + 704);
$l32 = $t297;
__storeI64($l4 + 1624, $l32);
$t298 = __loadI64($l4 + 696);
$l33 = $t298;
__storeI64($l4 + 1616, $l33);
$t299 = __loadI64($l4 + 688);
__storeI64($l4 + 1608, $t299);
do {
$t300 = (((($l32 < -6917529027641081856)) ? ((__shru64($l32, 56)) & 31) : $l33) !== 0);
if ($t300) { break 1; }
$t301 = ($l32 < 1);
if ($t301) { break 11; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
break 11;
} while (false);
F687::run(($l4 + 1584) & 0xFFFFFFFF, ($l4 + 1608) & 0xFFFFFFFF, 44);
do {
$t302 = __loadI64($l4 + 1624);
$t303 = ($t302 < 1);
if ($t303) { break 1; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
} while (false);
$l44 = 0;
$t304 = __loadI32($l4 + 1584);
$l41 = $t304;
do {
$t305 = __loadI64($l4 + 1592);
$l39 = $t305;
$t306 = ($l39 !== 0);
if ($t306) { break 1; }
$t307 = __loadI64($l4 + 1600);
F69::run($l41, 0, $t307);
break 11;
} while (false);
$l40 = 0;
$l30 = 80;
$t308 = __loadI64($l4 + 1600);
$l45 = $t308;
$l6 = $l41;
$l33 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t309 = ($l39 === $l33);
if ($t309) { break 10; }
F59::run(($l4 + 664) & 0xFFFFFFFF, $l6);
$t310 = __loadI64($l4 + 680);
$l32 = $t310;
__storeI64($l4 + 1576, $l32);
$t311 = __loadI64($l4 + 672);
$l36 = $t311;
__storeI64($l4 + 1568, $l36);
$t312 = __loadI64($l4 + 664);
__storeI64($l4 + 1560, $t312);
do {
$l43 = (__shru64($l32, 56)) & 31;
$t313 = (((int)((((($l32 < -6917529027641081856)) ? $l43 : $l36) === 0))) === 0);
if ($t313) { break 1; }
$t314 = ($l32 < 1);
if ($t314) { break 3; }
F61::run(($l4 + 1560) & 0xFFFFFFFF);
break 3;
} while (false);
$t315 = __loadI64($l4 + 1576);
$l35 = $t315;
__storeI64($l4 + 1368, $l35);
$t316 = __loadI64($l4 + 1568);
__storeI64($l4 + 1360, $t316);
$t317 = __loadI64($l4 + 1560);
__storeI64($l4 + 1352, $t317);
do {
do {
$t318 = ($l35 > 0);
if ($t318) { break 1; }
$t319 = ($l35 !== -5764607523034234880);
if ($t319) { break 2; }
} while (false);
F179::run(($l4 + 1352) & 0xFFFFFFFF);
$t320 = __loadI64($l4 + 1576);
$l32 = $t320;
$l43 = (__shru64($l32, 56)) & 31;
$t321 = __loadI64($l4 + 1568);
$l36 = $t321;
} while (false);
$t322 = __loadI64($l4 + 1368);
__storeI64($l4 + 1552, $t322);
$t323 = __loadI64($l4 + 1360);
__storeI64($l4 + 1544, $t323);
$t324 = __loadI64($l4 + 1352);
__storeI64($l4 + 1536, $t324);
$l38 = (int)(($l32 < -6917529027641081856));
$l36 = ($l38) ? $l43 : $l36;
$t325 = ($l36 === 0);
if ($t325) { break 11; }
do {
do {
do {
do {
$t326 = __loadI32($l4 + 1560);
$t327 = __loadI328U((($l38) ? (($l4 + 1560) & 0xFFFFFFFF) : $t326));
$l38 = $t327;
$t328 = ($l38 === 43);
if ($t328) { break 1; }
$t329 = ($l38 === 126);
if ($t329) { break 2; }
$t330 = ($l38 !== 62);
if ($t330) { break 3; }
F78::run(($l4 + 544) & 0xFFFFFFFF, ($l4 + 1560) & 0xFFFFFFFF, 1, $l36);
$t331 = __loadI64($l4 + 560);
$l32 = $t331;
$t332 = __loadI64($l4 + 552);
$l36 = $t332;
$t333 = __loadI32($l4 + 548);
$l38 = $t333;
$t334 = __loadI32($l4 + 544);
$l34 = $t334;
do {
$t335 = __loadI64($l4 + 1576);
$t336 = ($t335 < 1);
if ($t336) { break 1; }
F61::run(($l4 + 1560) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1440, $l32);
__storeI64($l4 + 1432, $l36);
__storeI32($l4 + 1428, $l38);
__storeI32($l4 + 1424, $l34);
F59::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF);
$t337 = __loadI64($l4 + 536);
$l32 = $t337;
$t338 = __loadI64($l4 + 528);
$l36 = $t338;
$t339 = __loadI32($l4 + 524);
$l38 = $t339;
$t340 = __loadI32($l4 + 520);
$l34 = $t340;
do {
$t341 = __loadI64($l4 + 1440);
$t342 = ($t341 < 1);
if ($t342) { break 1; }
F61::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
do {
$t343 = __loadI64($l4 + 1552);
$t344 = ($t343 < 1);
if ($t344) { break 1; }
F61::run(($l4 + 1536) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1552, $l32);
__storeI64($l4 + 1544, $l36);
__storeI32($l4 + 1540, $l38);
__storeI32($l4 + 1536, $l34);
$l38 = 1;
break 4;
} while (false);
F78::run(($l4 + 592) & 0xFFFFFFFF, ($l4 + 1560) & 0xFFFFFFFF, 1, $l36);
$t345 = __loadI64($l4 + 608);
$l32 = $t345;
$t346 = __loadI64($l4 + 600);
$l36 = $t346;
$t347 = __loadI32($l4 + 596);
$l38 = $t347;
$t348 = __loadI32($l4 + 592);
$l34 = $t348;
do {
$t349 = __loadI64($l4 + 1576);
$t350 = ($t349 < 1);
if ($t350) { break 1; }
F61::run(($l4 + 1560) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1416, $l32);
__storeI64($l4 + 1408, $l36);
__storeI32($l4 + 1404, $l38);
__storeI32($l4 + 1400, $l34);
F59::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 1400) & 0xFFFFFFFF);
$t351 = __loadI64($l4 + 584);
$l32 = $t351;
$t352 = __loadI64($l4 + 576);
$l36 = $t352;
$t353 = __loadI32($l4 + 572);
$l38 = $t353;
$t354 = __loadI32($l4 + 568);
$l34 = $t354;
do {
$t355 = __loadI64($l4 + 1416);
$t356 = ($t355 < 1);
if ($t356) { break 1; }
F61::run(($l4 + 1400) & 0xFFFFFFFF);
} while (false);
do {
$t357 = __loadI64($l4 + 1552);
$t358 = ($t357 < 1);
if ($t358) { break 1; }
F61::run(($l4 + 1536) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1552, $l32);
__storeI64($l4 + 1544, $l36);
__storeI32($l4 + 1540, $l38);
__storeI32($l4 + 1536, $l34);
$l38 = 2;
break 3;
} while (false);
F78::run(($l4 + 640) & 0xFFFFFFFF, ($l4 + 1560) & 0xFFFFFFFF, 1, $l36);
$t359 = __loadI64($l4 + 656);
$l32 = $t359;
$t360 = __loadI64($l4 + 648);
$l36 = $t360;
$t361 = __loadI32($l4 + 644);
$l38 = $t361;
$t362 = __loadI32($l4 + 640);
$l34 = $t362;
do {
$t363 = __loadI64($l4 + 1576);
$t364 = ($t363 < 1);
if ($t364) { break 1; }
F61::run(($l4 + 1560) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1392, $l32);
__storeI64($l4 + 1384, $l36);
__storeI32($l4 + 1380, $l38);
__storeI32($l4 + 1376, $l34);
F59::run(($l4 + 616) & 0xFFFFFFFF, ($l4 + 1376) & 0xFFFFFFFF);
$t365 = __loadI64($l4 + 632);
$l32 = $t365;
$t366 = __loadI64($l4 + 624);
$l36 = $t366;
$t367 = __loadI32($l4 + 620);
$l38 = $t367;
$t368 = __loadI32($l4 + 616);
$l34 = $t368;
do {
$t369 = __loadI64($l4 + 1392);
$t370 = ($t369 < 1);
if ($t370) { break 1; }
F61::run(($l4 + 1376) & 0xFFFFFFFF);
} while (false);
do {
$t371 = __loadI64($l4 + 1552);
$t372 = ($t371 < 1);
if ($t372) { break 1; }
F61::run(($l4 + 1536) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1552, $l32);
__storeI64($l4 + 1544, $l36);
__storeI32($l4 + 1540, $l38);
__storeI32($l4 + 1536, $l34);
$l38 = 3;
break 2;
} while (false);
$l38 = 0;
$t373 = ($l32 < 1);
if ($t373) { break 1; }
F61::run(($l4 + 1560) & 0xFFFFFFFF);
} while (false);
F1266::run(($l4 + 1448) & 0xFFFFFFFF, ($l4 + 1536) & 0xFFFFFFFF, $l8);
do {
$t374 = __loadI64($l4 + 1552);
$t375 = ($t374 < 1);
if ($t375) { break 1; }
F61::run(($l4 + 1536) & 0xFFFFFFFF);
} while (false);
$t376 = __loadI328U($l4 + 1448);
$t377 = ($t376 === 0);
if ($t377) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 1272) & 0xFFFFFFFF, $l11, 80);
do {
$t378 = __loadI328U($l4 + 1532);
$t379 = $t378;
if ($t379) { break 1; }
do {
$t380 = F1574::run($l11, 0);
$t381 = (($t380 & 1) === 0);
if ($t381) { break 1; }
F1589::run($l11);
F69::run($l41, $l39, $l45);
F1590::run($l40, $l33, $l44);
$l37 = 1;
break 14;
} while (false);
do {
$t382 = __ltu64($l33, $l44);
if ($t382) { break 1; }
F68::run(($l4 + 504) & 0xFFFFFFFF, $l40, $l33, $l44, 88, 2896454617);
$t383 = __loadI32($l4 + 504);
$l40 = $t383;
$t384 = __loadI64($l4 + 512);
$l44 = $t384;
} while (false);
$l34 = ($l40 + $l30) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l34 + 4294967216) & 0xFFFFFFFF, ($l4 + 1272) & 0xFFFFFFFF, 80);
__storeI328($l34, $l38);
$l33 = __add64($l33, 1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l30 = ($l30 + 88) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F1589::run($l11);
} while (false);
F69::run($l41, $l39, $l45);
F1590::run($l40, $l33, $l44);
break 10;
} while (false);
do {
$t385 = __loadI64($l4 + 1096);
$t386 = ($t385 < 1);
if ($t386) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t387 = ($l36 < 1);
if ($t387) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 16);
break 34;
} while (false);
do {
$t388 = __loadI64($l4 + 1096);
$t389 = ($t388 < 1);
if ($t389) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t390 = ($l36 < 1);
if ($t390) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 17);
break 33;
} while (false);
do {
$t391 = __loadI64($l4 + 1096);
$t392 = ($t391 < 1);
if ($t392) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t393 = ($l36 < 1);
if ($t393) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 18);
break 32;
} while (false);
do {
$t394 = __loadI64($l4 + 1096);
$t395 = ($t394 < 1);
if ($t395) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t396 = ($l36 < 1);
if ($t396) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 19);
break 31;
} while (false);
do {
$t397 = __loadI64($l4 + 1096);
$t398 = ($t397 < 1);
if ($t398) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t399 = ($l36 < 1);
if ($t399) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 20);
break 30;
} while (false);
do {
$t400 = __loadI64($l4 + 1096);
$t401 = ($t400 < 1);
if ($t401) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$t402 = $l30;
if ($t402) { break 6; }
break 5;
} while (false);
__storeI64($l2, $l43);
F38::run(1530802262, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F69::run($l41, $l39, $l45);
$l37 = 0;
$l46 = $l44;
$l47 = $l39;
$l48 = $l40;
break 2;
} while (false);
F41::run(1448227308, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t403 = __loadI64($l4 + 1096);
$t404 = ($t403 >= 1);
if ($t404) { break 5; }
break 6;
} while (false);
do {
$t405 = ($l36 < 1);
if ($t405) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$t406 = __loadI64($l4 + 1264);
$t407 = ($t406 >= 1);
if ($t407) { break 2; }
break 3;
} while (false);
__storeI64($l4 + 800, 0);
__storeI64($l4 + 792, 199);
__storeI32($l4 + 788, 0);
__storeI32($l4 + 784, 289842);
$t408 = F1018::run(($l4 + 784) & 0xFFFFFFFF, ($l4 + 1104) & 0xFFFFFFFF);
$l6 = $t408;
do {
$t409 = ($l36 < 1);
if ($t409) { break 1; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
do {
$t410 = (($l6 & 1) === 0);
if ($t410) { break 1; }
__storeI328($l4 + 928, 26);
break 24;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$t411 = __loadI64($l4 + 1264);
$t412 = ($t411 < 1);
if ($t412) { break 2; }
} while (false);
F61::run(($l4 + 1248) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
break 33;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t413 = $l37;
if ($t413) { break 1; }
__storeI64($l4 + 952, $l46);
__storeI64($l4 + 944, $l47);
__storeI32($l4 + 940, 0);
__storeI32($l4 + 936, $l48);
__storeI328($l4 + 928, 25);
break 20;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t414 = __loadI64($l4 + 1264);
$t415 = ($t414 < 1);
if ($t415) { break 31; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 31;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 24);
break 17;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 23);
break 15;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t416 = __loadI328U($l4 + 968);
$t417 = ($t416 === 0);
if ($t417) { break 1; }
$t418 = __loadI64($l12 + 16);
__storeI64($l17 + 16, $t418);
$t419 = __loadI64($l12 + 8);
__storeI64($l17 + 8, $t419);
$t420 = __loadI64($l12);
__storeI64($l17, $t420);
__storeI328($l4 + 928, 22);
break 14;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t421 = __loadI64($l4 + 1264);
$t422 = ($t421 < 1);
if ($t422) { break 25; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 25;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 848, $l33);
__storeI64($l4 + 840, $l32);
__storeI32($l4 + 836, $l30);
__storeI32($l4 + 832, $l6);
F59::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 832) & 0xFFFFFFFF);
$t423 = __loadI64($l4 + 472);
$l32 = $t423;
$t424 = __loadI64($l4 + 464);
$l33 = $t424;
$t425 = __loadI32($l4 + 460);
$l6 = $t425;
$t426 = __loadI32($l4 + 456);
$l30 = $t426;
do {
$t427 = __loadI64($l4 + 848);
$t428 = ($t427 < 1);
if ($t428) { break 1; }
F61::run(($l4 + 832) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 816, $l33);
__storeI32($l4 + 812, $l6);
__storeI32($l4 + 808, $l30);
__storeI64($l4 + 824, $l32);
F60::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 808) & 0xFFFFFFFF);
$t429 = __loadI64($l4 + 448);
__storeI64($l4 + 952, $t429);
$t430 = __loadI64($l4 + 440);
__storeI64($l4 + 944, $t430);
$t431 = __loadI64($l4 + 432);
__storeI64($l4 + 936, $t431);
do {
$t432 = ($l32 < 1);
if ($t432) { break 1; }
F61::run(($l4 + 808) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 21);
break 11;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t433 = (($l32 & 255) !== 1);
if ($t433) { break 1; }
__storeI6432($l4 + 940, $l33);
__storeI328($l4 + 928, 9);
__storeI6432($l4 + 936, __shru64($l32, 32));
break 10;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t434 = __loadI64($l4 + 1264);
$t435 = ($t434 < 1);
if ($t435) { break 21; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 21;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t436 = (($l32 & 255) !== 1);
if ($t436) { break 1; }
__storeI6432($l4 + 940, $l33);
__storeI328($l4 + 928, 8);
__storeI6432($l4 + 936, __shru64($l32, 32));
break 8;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t437 = __loadI64($l4 + 1264);
$t438 = ($t437 < 1);
if ($t438) { break 19; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 19;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t439 = __loadI328U($l4 + 1000);
$t440 = ($t439 !== 1);
if ($t440) { break 1; }
$t441 = __loadI64($l14);
$l32 = $t441;
__storeI64($l14, 0);
__storeI64($l15, $l32);
$t442 = __loadI64($l14 + 8);
$l32 = $t442;
__storeI64($l14 + 8, 0);
__storeI64($l15 + 8, $l32);
$t443 = __loadI64($l14 + 16);
$l32 = $t443;
__storeI64($l14 + 16, 0);
__storeI64($l15 + 16, $l32);
$t444 = __loadI64($l4 + 1008);
__storeI64($l4 + 936, $t444);
__storeI328($l4 + 928, 7);
break 6;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t445 = __loadI64($l4 + 1264);
$t446 = ($t445 < 1);
if ($t446) { break 17; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 17;
} while (false);
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
do {
$t447 = __loadI328U($l4 + 1040);
$t448 = ($t447 !== 1);
if ($t448) { break 1; }
$t449 = __loadI64($l13);
$l32 = $t449;
__storeI64($l13, 0);
__storeI64($l15, $l32);
$t450 = __loadI64($l13 + 8);
$l32 = $t450;
__storeI64($l13 + 8, 0);
__storeI64($l15 + 8, $l32);
$t451 = __loadI64($l13 + 16);
$l32 = $t451;
__storeI64($l13 + 16, 0);
__storeI64($l15 + 16, $l32);
$t452 = __loadI64($l4 + 1048);
__storeI64($l4 + 936, $t452);
__storeI328($l4 + 928, 6);
break 4;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t453 = __loadI64($l4 + 1264);
$t454 = ($t453 < 1);
if ($t454) { break 15; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 15;
} while (false);
F61::run(($l4 + 1104) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 928, 12);
} while (false);
do {
$t455 = __ltu64($l28, $l29);
if ($t455) { break 1; }
F68::run(($l4 + 384) & 0xFFFFFFFF, $l27, $l28, $l29, 40, 3061604525);
$t456 = __loadI32($l4 + 384);
$l27 = $t456;
$t457 = __loadI64($l4 + 392);
$l29 = $t457;
} while (false);
__copy($__bloodpdfEngineM, ($l27 + (__mul32((($l28 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF, ($l4 + 928) & 0xFFFFFFFF, 40);
$l28 = __add64($l28, 1);
$l30 = 0;
continue 10;
} while (false);
do {
$t458 = ($l33 < 1);
if ($t458) { break 1; }
F61::run(($l4 + 1080) & 0xFFFFFFFF);
} while (false);
$l31 = 2;
$l30 = 0;
$t459 = ($l36 < 1);
if ($t459) { continue 9; }
F61::run(($l4 + 1104) & 0xFFFFFFFF);
continue 9;
} while (false);
$l35 = $l33;
} while (false);
$l33 = (__ltu64($l35, $l36)) ? $l36 : $l35;
$l6 = ($l34 + (($l35 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l32 = $l35;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t460 = ($l33 === $l32);
if ($t460) { break 1; }
$t461 = __loadI648U($l6);
$l43 = $t461;
$t462 = __ltu64(32, $l43);
if ($t462) { break 2; }
$t463 = (((((__shru64(4294981120, $l43)) & 0xFFFFFFFF)) & 1) === 0);
if ($t463) { break 2; }
$l33 = $l32;
} while (false);
F78::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 1272) & 0xFFFFFFFF, $l35, $l33);
$t464 = __loadI64($l4 + 240);
$l35 = $t464;
__storeI64($l4 + 1600, $l35);
$t465 = __loadI64($l4 + 232);
__storeI64($l4 + 1592, $t465);
$t466 = __loadI32($l4 + 228);
__storeI32($l4 + 1588, $t466);
$t467 = __loadI32($l4 + 224);
$l34 = $t467;
__storeI32($l4 + 1584, $l34);
break 3;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l32 = __add64($l32, 1);
continue 1;
}
} while (false);
F78::run(($l4 + 200) & 0xFFFFFFFF, ($l4 + 1272) & 0xFFFFFFFF, $l33, $l36);
$t468 = __loadI64($l4 + 216);
$l32 = $t468;
__storeI64($l4 + 1440, $l32);
$t469 = __loadI64($l4 + 208);
__storeI64($l4 + 1432, $t469);
$t470 = __loadI64($l4 + 200);
__storeI64($l4 + 1424, $t470);
do {
$t471 = __loadI64($l4 + 1288);
$t472 = ($t471 < 1);
if ($t472) { break 1; }
F61::run(($l4 + 1272) & 0xFFFFFFFF);
} while (false);
F59::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 1424) & 0xFFFFFFFF);
$t473 = __loadI64($l4 + 192);
$l36 = $t473;
__storeI64($l4 + 1416, $l36);
$t474 = __loadI64($l4 + 184);
__storeI64($l4 + 1408, $t474);
$t475 = __loadI64($l4 + 176);
__storeI64($l4 + 1400, $t475);
do {
$t476 = ($l32 < 1);
if ($t476) { break 1; }
F61::run(($l4 + 1424) & 0xFFFFFFFF);
} while (false);
F60::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 1400) & 0xFFFFFFFF);
$t477 = __loadI64($l4 + 168);
$l32 = $t477;
$t478 = __loadI64($l4 + 160);
$l33 = $t478;
$t479 = __loadI32($l4 + 156);
$l30 = $t479;
$t480 = __loadI32($l4 + 152);
$l6 = $t480;
do {
$t481 = ($l36 < 1);
if ($t481) { break 1; }
F61::run(($l4 + 1400) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1564, $l30);
__storeI32($l4 + 1560, $l6);
__storeI64($l4 + 1576, $l32);
__storeI64($l4 + 1568, $l33);
do {
do {
do {
do {
do {
do {
$l30 = (int)(($l32 < -6917529027641081856));
$l33 = ($l30) ? ((__shru64($l32, 56)) & 31) : $l33;
$t482 = !__ltu64(1, $l33);
if ($t482) { break 1; }
$l6 = 0;
break 2;
} while (false);
do {
$t483 = ($l33 & 0xFFFFFFFF);
if ($t483 === 0) { break 3; } elseif ($t483 === 1) { break 1; } else { break 3; }
} while (false);
$t484 = __loadI328U((($l30) ? (($l4 + 1560) & 0xFFFFFFFF) : $l6));
$l6 = $t484;
$t485 = ($l6 === 105);
if ($t485) { break 3; }
$l6 = (int)(($l6 === 115));
} while (false);
do {
$t486 = ($l32 < 1);
if ($t486) { break 1; }
F61::run(($l4 + 1560) & 0xFFFFFFFF);
} while (false);
$l37 = 2;
$t487 = $l6;
if ($t487) { break 4; }
do {
$t488 = ($l35 < 1);
if ($t488) { break 1; }
F61::run(($l4 + 1584) & 0xFFFFFFFF);
} while (false);
$l6 = 1;
$t489 = ($l39 < 1);
if ($t489) { break 8; }
F61::run(($l4 + 1608) & 0xFFFFFFFF);
break 8;
} while (false);
$l37 = 0;
$t490 = ($l32 < 1);
if ($t490) { break 3; }
break 2;
} while (false);
$l37 = 1;
$t491 = ($l32 < 1);
if ($t491) { break 2; }
} while (false);
F61::run(($l4 + 1560) & 0xFFFFFFFF);
} while (false);
$t492 = __loadI64($l4 + 1624);
__storeI64($l4 + 1168, $t492);
$t493 = __loadI64($l4 + 1616);
__storeI64($l4 + 1160, $t493);
$t494 = __loadI64($l4 + 1608);
__storeI64($l4 + 1152, $t494);
$t495 = __loadI64($l10);
__storeI64($l4 + 1128, $t495);
$t496 = __loadI64($l10 + 8);
__storeI64($l4 + 1136, $t496);
$t497 = __loadI32($l10 + 16);
__storeI32($l4 + 1144, $t497);
} while (false);
$l6 = 0;
break 4;
} while (false);
$l6 = 1;
break 2;
} while (false);
$l6 = 1;
$t498 = ($l32 < 1);
if ($t498) { break 1; }
F61::run(($l4 + 1272) & 0xFFFFFFFF);
} while (false);
$l34 = $l49;
$l38 = $l50;
$l37 = $l51;
} while (false);
do {
$t499 = __loadI64($l4 + 1192);
$t500 = ($t499 < 1);
if ($t500) { break 1; }
F61::run(($l4 + 1176) & 0xFFFFFFFF);
} while (false);
do {
$t501 = $l6;
if ($t501) { break 1; }
do {
$t502 = __ltu64($l25, $l26);
if ($t502) { break 1; }
F68::run(($l4 + 136) & 0xFFFFFFFF, $l24, $l25, $l26, 56, 3061604525);
$t503 = __loadI32($l4 + 136);
$l24 = $t503;
$t504 = __loadI64($l4 + 144);
$l26 = $t504;
} while (false);
$l6 = ($l24 + (__mul32((($l25 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
$t505 = __loadI64($l4 + 1168);
__storeI64($l6 + 16, $t505);
$t506 = __loadI64($l4 + 1160);
__storeI64($l6 + 8, $t506);
$t507 = __loadI64($l4 + 1152);
__storeI64($l6, $t507);
__storeI32($l6 + 24, $l34);
$t508 = __loadI64($l4 + 1128);
__storeI64($l6 + 28, $t508);
$t509 = __loadI64($l4 + 1136);
__storeI64($l6 + 36, $t509);
$t510 = __loadI32($l4 + 1144);
__storeI32($l6 + 44, $t510);
__storeI328($l6 + 49, $l37);
__storeI328($l6 + 48, $l38);
$l25 = __add64($l25, 1);
$l30 = 0;
$l49 = $l34;
$l50 = $l38;
$l51 = $l37;
continue 2;
} while (false);
break;
}
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t511 = __loadI64($l4 + 1264);
$t512 = ($t511 < 1);
if ($t512) { break 2; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
break 2;
} while (false);
F1584::run($l27, $l28, $l29);
F1585::run($l24, $l25, $l26);
F69::run($l21, $l22, $l23);
F69::run($l18, $l19, $l20);
$l6 = 0;
$t513 = __loadI64($l4 + 1264);
$t514 = ($t513 < 1);
if ($t514) { break 1; }
F61::run(($l4 + 1248) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 1632) & 0xFFFFFFFF;
}
}
