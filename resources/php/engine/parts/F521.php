<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F521 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l23 = ($__bloodpdfEngineG0 - 2240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l23;
$l24 = ($l21 + 1) & 0xFFFFFFFF;
$l25 = ($l23 + 88) & 0xFFFFFFFF;
$l26 = (($l23 + 1568) & 0xFFFFFFFF) | 1;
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
$t0 = !__ltu64($l6, $l7);
if ($t0) { break 1; }
$l27 = 0;
do {
do {
$t1 = __loadI328U($l1 + 148);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadI328U($l1 + 149);
$t4 = $t3;
if ($t4) { break 1; }
$t5 = !__ltu64($l6, $l5);
if ($t5) { break 2; }
$t6 = __loadI328U((($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF));
$l28 = $t6;
$t7 = ($l28 > 24);
if ($t7) { break 1; }
$t8 = ((((1 << ($l28 & 31)) & 0xFFFFFFFF) & 25133056) === 0);
if ($t8) { break 1; }
F99::run($l3, $l2);
__storeI64($l23 + 1456, 0);
__storeI64($l23 + 1448, 14);
__storeI32($l23 + 1444, 0);
__storeI32($l23 + 1440, 307378);
F89::run($l2, ($l23 + 1440) & 0xFFFFFFFF);
$l27 = 1;
} while (false);
do {
$t9 = !__ltu64($l6, $l5);
if ($t9) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l28 = ($l4 + (__mul32((($l6 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$t10 = __loadI328U($l28);
$t11 = $t10;
if ($t11 === 0) { break 30; } elseif ($t11 === 1) { break 29; } elseif ($t11 === 2) { break 28; } elseif ($t11 === 3) { break 1; } elseif ($t11 === 4) { break 27; } elseif ($t11 === 5) { break 2; } elseif ($t11 === 6) { break 3; } elseif ($t11 === 7) { break 4; } elseif ($t11 === 8) { break 5; } elseif ($t11 === 9) { break 26; } elseif ($t11 === 10) { break 6; } elseif ($t11 === 11) { break 25; } elseif ($t11 === 12) { break 24; } elseif ($t11 === 13) { break 23; } elseif ($t11 === 14) { break 7; } elseif ($t11 === 15) { break 22; } elseif ($t11 === 16) { break 21; } elseif ($t11 === 17) { break 20; } elseif ($t11 === 18) { break 19; } elseif ($t11 === 19) { break 18; } elseif ($t11 === 20) { break 16; } elseif ($t11 === 21) { break 17; } elseif ($t11 === 22) { break 15; } elseif ($t11 === 23) { break 14; } elseif ($t11 === 24) { break 13; } else { break 30; }
} while (false);
F99::run($l3, $l2);
__storeI64($l23 + 1384, 0);
__storeI64($l23 + 1376, 2);
__storeI32($l23 + 1372, 0);
__storeI32($l23 + 1368, 307322);
F89::run($l2, ($l23 + 1368) & 0xFFFFFFFF);
F118::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 67);
break 38;
} while (false);
$t12 = __loadF64($l28 + 8);
$l29 = $t12;
F99::run($l3, $l2);
$l28 = 1;
$l30 = __add64($l6, 1);
$l31 = $l30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = !__ltu64($l31, $l7);
if ($t13) { break 2; }
$t14 = ($l28 === 0);
if ($t14) { break 2; }
$t15 = !__ltu64($l31, $l5);
if ($t15) { break 9; }
do {
do {
do {
$t16 = __loadI328U((($l4 + (__mul32((($l31 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF));
$t17 = ($t16 + 4294967291) & 0xFFFFFFFF;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 2; } else { break 3; }
} while (false);
$l28 = ($l28 + 1) & 0xFFFFFFFF;
$t18 = $l28;
if ($t18) { break 2; }
F38::run(503956476, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l28 = ($l28 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l31 = __add64($l31, (((int)(($l28 !== 0)))));
continue 1;
}
} while (false);
do {
do {
$t19 = ($l21 > 7);
if ($t19) { break 1; }
$t20 = __ltu64($l30, $l31);
if ($t20) { break 2; }
} while (false);
$t21 = F100::run($l0, $l1, $l29, $l29);
$l28 = $t21;
__storeI64($l23 + 1360, 0);
__storeI64($l23 + 1352, 5);
__storeI32($l23 + 1348, 0);
__storeI32($l23 + 1344, 273405);
F89::run($l2, ($l23 + 1344) & 0xFFFFFFFF);
F93::run($l2, $l28);
__storeI64($l23 + 1336, 0);
__storeI64($l23 + 1328, 4);
__storeI32($l23 + 1324, 0);
__storeI32($l23 + 1320, 306695);
F89::run($l2, ($l23 + 1320) & 0xFFFFFFFF);
break 38;
} while (false);
F1157::run($l0, $l1, $l2, $l4, $l5, $l30, $l31, $l29, 0, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l31;
break 37;
} while (false);
F99::run($l3, $l2);
__storeI64($l23 + 1312, 0);
__storeI64($l23 + 1304, 2);
__storeI32($l23 + 1300, 0);
__storeI32($l23 + 1296, 307322);
F89::run($l2, ($l23 + 1296) & 0xFFFFFFFF);
F118::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 67);
break 36;
} while (false);
$t22 = __loadI328U($l28 + 16);
$l32 = $t22;
$t23 = __loadF64($l28 + 8);
$l29 = $t23;
F99::run($l3, $l2);
$l28 = 1;
$l30 = __add64($l6, 1);
$l31 = $l30;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = !__ltu64($l31, $l7);
if ($t24) { break 2; }
$t25 = ($l28 === 0);
if ($t25) { break 2; }
$t26 = !__ltu64($l31, $l5);
if ($t26) { break 6; }
do {
do {
do {
$t27 = __loadI328U((($l4 + (__mul32((($l31 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF));
$t28 = ($t27 + 4294967289) & 0xFFFFFFFF;
if ($t28 === 0) { break 1; } elseif ($t28 === 1) { break 2; } else { break 3; }
} while (false);
$l28 = ($l28 + 1) & 0xFFFFFFFF;
$t29 = $l28;
if ($t29) { break 2; }
F38::run(503956476, 235);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l28 = ($l28 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l31 = __add64($l31, (((int)(($l28 !== 0)))));
continue 1;
}
} while (false);
do {
do {
$t30 = ($l21 > 7);
if ($t30) { break 1; }
$t31 = __ltu64($l30, $l31);
if ($t31) { break 2; }
} while (false);
$t32 = F1158::run($l0, $l1, $l29, $l29, $l32);
$l28 = $t32;
__storeI64($l23 + 1288, 0);
__storeI64($l23 + 1280, 5);
__storeI32($l23 + 1276, 0);
__storeI32($l23 + 1272, 273405);
F89::run($l2, ($l23 + 1272) & 0xFFFFFFFF);
F93::run($l2, $l28);
__storeI64($l23 + 1264, 0);
__storeI64($l23 + 1256, 4);
__storeI32($l23 + 1252, 0);
__storeI32($l23 + 1248, 306695);
F89::run($l2, ($l23 + 1248) & 0xFFFFFFFF);
break 36;
} while (false);
F1157::run($l0, $l1, $l2, $l4, $l5, $l30, $l31, $l29, $l32, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22);
$l6 = $l31;
break 35;
} while (false);
F99::run($l3, $l2);
__storeI64($l23 + 1240, 0);
__storeI64($l23 + 1232, 2);
__storeI32($l23 + 1228, 0);
__storeI32($l23 + 1224, 307322);
F89::run($l2, ($l23 + 1224) & 0xFFFFFFFF);
F118::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 67);
break 34;
} while (false);
F99::run($l3, $l2);
__storeI64($l23 + 1000, 0);
__storeI64($l23 + 992, 2);
__storeI32($l23 + 988, 0);
__storeI32($l23 + 984, 307322);
F89::run($l2, ($l23 + 984) & 0xFFFFFFFF);
F118::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 67);
break 33;
} while (false);
$t33 = __loadI64((($l28 + 16) & 0xFFFFFFFF));
$l33 = $t33;
$t34 = ($l33 === 0);
if ($t34) { break 32; }
F99::run($l3, $l2);
$l34 = 0;
__storeI64($l23 + 880, 0);
__storeI64($l23 + 872, 8);
$l35 = 0;
__storeI32($l23 + 868, 0);
__storeI32($l23 + 864, 306731);
F89::run($l2, ($l23 + 864) & 0xFFFFFFFF);
do {
$t35 = __loadI328U($l1 + 148);
$t36 = ($t35 !== 1);
if ($t36) { break 1; }
$t37 = __loadI328U($l1 + 149);
$l35 = $t37 ^ 1;
} while (false);
$t38 = __loadI32($l28 + 8);
$l36 = $t38;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t39 = ($l34 === $l33);
if ($t39) { break 1; }
$l28 = ($l34 & 0xFFFFFFFF);
$l34 = __add64($l34, 1);
do {
$l28 = ($l36 + (__mul32($l28, 240))) & 0xFFFFFFFF;
$t40 = __loadI64((($l28 + 64) & 0xFFFFFFFF));
$l31 = $t40;
$t41 = __loadI64((($l28 + 56) & 0xFFFFFFFF));
$t42 = (((($l31 < -6917529027641081856)) ? ((__shru64($l31, 56)) & 31) : $t41) !== 0);
if ($t42) { break 1; }
$t43 = __loadI64((($l28 + 80) & 0xFFFFFFFF));
$t44 = ($t43 === 0);
if ($t44) { continue 7; }
} while (false);
do {
$t45 = (($l35 & 1) === 0);
if ($t45) { break 1; }
$l32 = 0;
do {
$t46 = __loadI328U((($l28 + 224) & 0xFFFFFFFF));
$t47 = $t46;
if ($t47) { break 1; }
$t48 = __loadI32($l28 + 212);
$l32 = $t48;
} while (false);
F106::run($l1, $l2, $l32);
} while (false);
__storeI64($l23 + 856, 0);
__storeI64($l23 + 848, 2);
__storeI32($l23 + 844, 0);
__storeI32($l23 + 840, 273802);
F89::run($l2, ($l23 + 840) & 0xFFFFFFFF);
$t49 = __loadI6432U($l28 + 208);
F93::run($l2, $t49);
F88::run($l2, 32);
$t50 = __loadF64($l28 + 160);
F94::run($l2, $t50);
__storeI64($l23 + 832, 0);
__storeI64($l23 + 824, 4);
__storeI32($l23 + 820, 0);
__storeI32($l23 + 816, 306912);
F89::run($l2, ($l23 + 816) & 0xFFFFFFFF);
do {
$t51 = __loadF64($l28 + 168);
$l29 = $t51;
$t52 = ($l29 == (0.0));
if ($t52) { break 1; }
F107::run($l2, $l29);
__storeI64($l23 + 808, 0);
__storeI64($l23 + 800, 4);
__storeI32($l23 + 796, 0);
__storeI32($l23 + 792, 307278);
F89::run($l2, ($l23 + 792) & 0xFFFFFFFF);
} while (false);
__storeI64($l23 + 784, 0);
__storeI64($l23 + 776, 8);
__storeI32($l23 + 772, 0);
__storeI32($l23 + 768, 306333);
F89::run($l2, ($l23 + 768) & 0xFFFFFFFF);
$t53 = __loadF64($l28 + 144);
$t54 = __loadF64($l28 + 152);
F109::run($l2, $t53, $l9 - $t54);
__storeI64($l23 + 760, 0);
__storeI64($l23 + 752, 4);
__storeI32($l23 + 748, 0);
__storeI32($l23 + 744, 306800);
F89::run($l2, ($l23 + 744) & 0xFFFFFFFF);
$t55 = __loadI32($l28 + 208);
$l32 = $t55;
do {
do {
$t56 = ($l22 === 0);
if ($t56) { break 1; }
$t57 = ($l32 < 14);
if ($t57) { break 4; }
$t58 = ($l32 < $l22);
if ($t58) { break 2; }
break 4;
} while (false);
$t59 = F108::run($l10, $l11, $l32);
$t60 = (($t59 & 1) === 0);
if ($t60) { break 3; }
} while (false);
$t61 = __loadI64((($l28 + 80) & 0xFFFFFFFF));
$l31 = $t61;
$t62 = __loadI32($l28 + 96);
$t63 = __loadI64($l28 + 104);
$l30 = $t63;
$t64 = F111::run((($l30 === 0)) ? 437376 : $t62, $l30);
$l32 = $t64;
$t65 = ($l31 === 0);
if ($t65) { break 3; }
do {
$t66 = (($l32 & 1) === 0);
if ($t66) { break 1; }
$l31 = 0;
__storeI64($l23 + 736, 0);
__storeI64($l23 + 728, 2);
$l32 = 0;
__storeI32($l23 + 724, 0);
__storeI32($l23 + 720, 278763);
F89::run($l2, ($l23 + 720) & 0xFFFFFFFF);
$t67 = __loadI64((($l28 + 80) & 0xFFFFFFFF));
$l37 = $t67;
$l38 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t68 = ($l37 === $l31);
if ($t68) { break 2; }
$t69 = __loadI32($l28 + 72);
$t70 = __loadI3216U((($t69 + $l32) & 0xFFFFFFFF));
F115::run($l2, $t70);
do {
$l30 = __add64($l31, 1);
$t71 = __loadI64((($l28 + 80) & 0xFFFFFFFF));
$t72 = !__ltu64($l30, $t71);
if ($t72) { break 1; }
$l29 = 0.0;
do {
$t73 = __loadI64($l28 + 104);
$t74 = !__ltu64($l31, $t73);
if ($t74) { break 1; }
$t75 = __loadI32($l28 + 96);
$t76 = __loadF64((($t75 + $l38) & 0xFFFFFFFF));
$l29 = $t76;
} while (false);
$t77 = (((int)(((\abs($l29)) > (0.001)))) === 0);
if ($t77) { break 1; }
__storeI64($l23 + 712, 0);
__storeI64($l23 + 704, 2);
__storeI32($l23 + 700, 0);
__storeI32($l23 + 696, 306248);
F89::run($l2, ($l23 + 696) & 0xFFFFFFFF);
F94::run($l2, -$l29);
__storeI64($l23 + 688, 0);
__storeI64($l23 + 680, 2);
__storeI32($l23 + 676, 0);
__storeI32($l23 + 672, 278858);
F89::run($l2, ($l23 + 672) & 0xFFFFFFFF);
} while (false);
$l32 = ($l32 + 2) & 0xFFFFFFFF;
$l38 = ($l38 + 8) & 0xFFFFFFFF;
$l31 = $l30;
continue 1;
}
} while (false);
__storeI64($l23 + 664, 0);
__storeI64($l23 + 656, 6);
__storeI32($l23 + 652, 0);
__storeI32($l23 + 648, 307331);
$l32 = ($l23 + 648) & 0xFFFFFFFF;
break 5;
} while (false);
F88::run($l2, 60);
$t78 = __loadI64((($l28 + 80) & 0xFFFFFFFF));
$l31 = $t78;
$l32 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t79 = ($l31 === 0);
if ($t79) { break 2; }
$t80 = __loadI32($l28 + 72);
$t81 = __loadI3216U((($t80 + $l32) & 0xFFFFFFFF));
F115::run($l2, $t81);
$l31 = __add64($l31, -1);
$l32 = ($l32 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l23 + 640, 0);
__storeI64($l23 + 632, 5);
__storeI32($l23 + 628, 0);
__storeI32($l23 + 624, 306862);
$l32 = ($l23 + 624) & 0xFFFFFFFF;
break 4;
} while (false);
__storeI64($l23 + 496, 0);
__storeI64($l23 + 488, 8);
__storeI32($l23 + 484, 0);
__storeI32($l23 + 480, 307287);
F89::run($l2, ($l23 + 480) & 0xFFFFFFFF);
break 37;
} while (false);
$t82 = __loadI32($l28 + 96);
$t83 = __loadI64($l28 + 104);
$l31 = $t83;
$t84 = F111::run((($l31 === 0)) ? 437376 : $t82, $l31);
} while (false);
$l32 = ($l28 + 48) & 0xFFFFFFFF;
do {
$t85 = __loadF64($l28 + 176);
$l29 = $t85;
$t86 = ($l29 == (0.0));
if ($t86) { break 1; }
F94::run($l2, $l29);
__storeI64($l23 + 616, 0);
__storeI64($l23 + 608, 4);
__storeI32($l23 + 604, 0);
__storeI32($l23 + 600, 306686);
F89::run($l2, ($l23 + 600) & 0xFFFFFFFF);
} while (false);
F113::run($l2, $l32);
__storeI64($l23 + 592, 0);
__storeI64($l23 + 584, 4);
__storeI32($l23 + 580, 0);
__storeI32($l23 + 576, 306863);
F89::run($l2, ($l23 + 576) & 0xFFFFFFFF);
$t87 = __loadF64($l28 + 176);
$t88 = ($t87 == (0.0));
if ($t88) { break 2; }
__storeI64($l23 + 568, 0);
__storeI64($l23 + 560, 5);
__storeI32($l23 + 556, 0);
__storeI32($l23 + 552, 306685);
$l32 = ($l23 + 552) & 0xFFFFFFFF;
} while (false);
F89::run($l2, $l32);
} while (false);
do {
$t89 = __loadF64($l28 + 168);
$t90 = ($t89 == (0.0));
if ($t90) { break 1; }
__storeI64($l23 + 544, 0);
__storeI64($l23 + 536, 5);
__storeI32($l23 + 532, 0);
__storeI32($l23 + 528, 307277);
F89::run($l2, ($l23 + 528) & 0xFFFFFFFF);
} while (false);
$t91 = (($l35 & 1) === 0);
if ($t91) { continue 1; }
__storeI64($l23 + 520, 0);
__storeI64($l23 + 512, 4);
__storeI32($l23 + 508, 0);
__storeI32($l23 + 504, 307373);
F89::run($l2, ($l23 + 504) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F41::run(503956476, 230);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(503956476, 117);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(503956476, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(503956476, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l23 + 2240) & 0xFFFFFFFF;
return;
} while (false);
$t92 = __loadF64($l28 + 32);
$l39 = $t92;
$t93 = (((int)(($l39 > (0.0)))) === 0);
if ($t93) { break 26; }
$t94 = __loadF64($l28 + 40);
$l29 = $t94;
$t95 = ($l29 > (0.0));
if ($t95) { break 18; }
break 26;
} while (false);
F96::run($l0, $l1, $l2, $l3, ($l28 + 8) & 0xFFFFFFFF, $l9, $l10, $l11, $l22);
break 25;
} while (false);
F99::run($l3, $l2);
F119::run($l0, $l1, $l2, ($l28 + 8) & 0xFFFFFFFF, $l9);
break 24;
} while (false);
$t96 = __loadI32($l28 + 40);
$l38 = $t96;
__storeI32($l23 + 1464, $l38);
$t97 = __loadF64($l28 + 32);
$l39 = $t97;
$t98 = __loadF64($l28 + 24);
$l40 = $t98;
$t99 = __loadF64($l28 + 16);
$l41 = $t99;
$t100 = __loadF64($l28 + 8);
$l42 = $t100;
$t101 = __loadI328U($l28 + 56);
$l32 = $t101;
$t102 = __loadF64($l28 + 48);
$l29 = $t102;
F99::run($l3, $l2);
$t103 = ($l29 <= (0.0));
if ($t103) { break 23; }
$l28 = $l38 >> (24 & 31);
$t104 = ($l28 === 0);
if ($t104) { break 23; }
$t105 = ($l32 < 2);
if ($t105) { break 23; }
$l43 = $l40 - $l42;
$l44 = $l39 - $l41;
$l45 = sqrt((($l43 * $l43) + ($l44 * $l44)));
$t106 = ($l45 <= (1.0E-6));
if ($t106) { break 23; }
do {
do {
$t107 = (((int)(((\abs($l43)) >= (\abs($l44))))) === 0);
if ($t107) { break 1; }
$l44 = __fdiv($l44, $l45);
$l46 = __fdiv((-$l43), $l45);
$l43 = $l46;
break 2;
} while (false);
$l43 = __fdiv($l43, $l45);
$l46 = __fdiv((-$l44), $l45);
$l44 = $l46;
} while (false);
__storeI64($l23 + 1584, 0);
__storeI64($l23 + 1576, 2);
__storeI32($l23 + 1572, 0);
__storeI32($l23 + 1568, 306764);
F89::run($l2, ($l23 + 1568) & 0xFFFFFFFF);
F1159::run($l0, $l1, $l2, $l28);
$l28 = (int)(($l46 > (0.0)));
$l44 = ($l28) ? (-$l44) : $l44;
$l43 = ($l28) ? (-$l43) : $l43;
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
$t108 = $l32;
if ($t108 === 0) { break 4; } elseif ($t108 === 1) { break 4; } elseif ($t108 === 2) { break 4; } elseif ($t108 === 3) { break 6; } elseif ($t108 === 4) { break 4; } elseif ($t108 === 5) { break 5; } elseif ($t108 === 6) { break 7; } elseif ($t108 === 7) { break 7; } elseif ($t108 === 8) { break 1; } elseif ($t108 === 9) { break 2; } else { break 4; }
} while (false);
F1160::run(($l23 + 2136) & 0xFFFFFFFF, ($l23 + 1464) & 0xFFFFFFFF);
break 2;
} while (false);
F1161::run(($l23 + 2136) & 0xFFFFFFFF, ($l23 + 1464) & 0xFFFFFFFF);
} while (false);
$t109 = __loadI32($l23 + 2136);
__storeI32($l23 + 2184, $t109);
F1162::run($l2, ($l23 + 2184) & 0xFFFFFFFF, $l29);
__storeI64($l23 + 2224, 0);
__storeI64($l23 + 2216, 7);
__storeI32($l23 + 2212, 0);
__storeI32($l23 + 2208, 307269);
F89::run($l2, ($l23 + 2208) & 0xFFFFFFFF);
F1163::run($l2, $l42, $l9 - $l41, $l40, $l9 - $l39);
break 9;
} while (false);
F1162::run($l2, ($l23 + 1464) & 0xFFFFFFFF, $l29);
F1164::run($l2, $l32, $l29);
F1163::run($l2, $l42, $l9 - $l41, $l40, $l9 - $l39);
break 8;
} while (false);
$t110 = (((int)(($l29 < (1.5)))) === 0);
if ($t110) { break 6; }
F1162::run($l2, ($l23 + 1464) & 0xFFFFFFFF, $l29);
__storeI64($l23 + 2224, 0);
__storeI64($l23 + 2216, 7);
__storeI32($l23 + 2212, 0);
__storeI32($l23 + 2208, 307269);
F89::run($l2, ($l23 + 2208) & 0xFFFFFFFF);
F1163::run($l2, $l42, $l9 - $l41, $l40, $l9 - $l39);
break 7;
} while (false);
F1162::run($l2, ($l23 + 1464) & 0xFFFFFFFF, $l29);
$l43 = (($l29 > (0.5))) ? $l29 : (0.5);
$l44 = $l43 * (3.0);
$l28 = (int)(($l29 >= (2.25)));
$t111 = ($l28 === 0);
if ($t111) { break 3; }
$t112 = ($l45 > $l44);
if ($t112) { break 2; }
break 3;
} while (false);
F1160::run(($l23 + 2136) & 0xFFFFFFFF, ($l23 + 1464) & 0xFFFFFFFF);
F1161::run(($l23 + 2112) & 0xFFFFFFFF, ($l23 + 1464) & 0xFFFFFFFF);
$t113 = __loadI32($l23 + 2136);
$l28 = $t113;
$t114 = __loadI32($l23 + 2112);
$l38 = $t114;
$l32 = (int)(($l32 === 6));
__storeI32($l23 + 2088, ($l32) ? $l28 : $l38);
__storeI32($l23 + 2236, ($l32) ? $l38 : $l28);
F1162::run($l2, ($l23 + 2088) & 0xFFFFFFFF, $l29 * (0.5));
__storeI64($l23 + 2224, 0);
__storeI64($l23 + 2216, 7);
__storeI32($l23 + 2212, 0);
__storeI32($l23 + 2208, 307269);
F89::run($l2, ($l23 + 2208) & 0xFFFFFFFF);
$l45 = $l29 * (0.25);
$l29 = $l45 * $l44;
$l43 = $l45 * $l43;
F1163::run($l2, $l42 + $l29, $l9 - ($l41 + $l43), $l40 + $l29, $l9 - ($l39 + $l43));
F103::run($l2, ($l23 + 2236) & 0xFFFFFFFF);
__storeI64($l23 + 2200, 0);
__storeI64($l23 + 2192, 4);
__storeI32($l23 + 2188, 0);
__storeI32($l23 + 2184, 307360);
F89::run($l2, ($l23 + 2184) & 0xFFFFFFFF);
F1163::run($l2, $l42 - $l29, $l9 - ($l41 - $l43), $l40 - $l29, $l9 - ($l39 - $l43));
break 5;
} while (false);
$l29 = 2.0;
do {
$l43 = \floor(((__fdiv(($l45 + $l43), $l44)) + (0.5)));
$t115 = ($l43 < (2.0));
if ($t115) { break 1; }
$l31 = \unpack('q', \pack('e', $l43))[1];
$t116 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t116) { break 1; }
$l29 = (($l43 > (2.0))) ? $l43 : (\unpack('e', \pack('q', ($l31 & 4611686018427387904)))[1]);
} while (false);
$l29 = __fdiv($l45, (($l29 + $l29) + ($l29 + (-1.0))));
$l44 = $l29 + $l29;
break 2;
} while (false);
$l46 = $l43 + $l43;
$l44 = ($l28) ? $l46 : $l44;
$l29 = ($l28) ? $l29 : $l46;
$t117 = (((int)(($l45 > ($l43 * (6.0))))) === 0);
if ($t117) { break 1; }
$l46 = \floor(((__fdiv(($l45 + $l46), ($l43 * (5.0)))) + (0.5)));
$t118 = (((int)(($l46 >= (2.0)))) === 0);
if ($t118) { break 1; }
$t119 = F55::run($l43, __fdiv(($l45 - ($l44 * $l46)), ($l46 + (-1.0))));
$l29 = $t119;
} while (false);
__storeI64($l23 + 2224, 0);
__storeI64($l23 + 2216, 5);
__storeI32($l23 + 2212, 0);
__storeI32($l23 + 2208, 273278);
F89::run($l2, ($l23 + 2208) & 0xFFFFFFFF);
F94::run($l2, $l44);
F88::run($l2, 32);
F94::run($l2, $l29);
__storeI64($l23 + 2200, 0);
__storeI64($l23 + 2192, 6);
__storeI32($l23 + 2188, 0);
__storeI32($l23 + 2184, 307270);
F89::run($l2, ($l23 + 2184) & 0xFFFFFFFF);
F1163::run($l2, $l42, $l9 - $l41, $l40, $l9 - $l39);
break 2;
} while (false);
$l45 = 0.75;
do {
$l46 = \floor((__fdiv(((\floor((($l29 * (1.3333333333333333)) + (0.5)))) + (1.0)), (3.0))));
$t120 = ($l46 < (1.0));
if ($t120) { break 1; }
$l31 = \unpack('q', \pack('e', $l46))[1];
$t121 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t121) { break 1; }
$l45 = ((($l46 > (1.0))) ? $l46 : (\unpack('e', \pack('q', ($l31 & 4607182418800017408)))[1])) * (0.75);
} while (false);
F1162::run($l2, ($l23 + 1464) & 0xFFFFFFFF, $l45);
__storeI64($l23 + 2224, 0);
__storeI64($l23 + 2216, 7);
__storeI32($l23 + 2212, 0);
__storeI32($l23 + 2208, 307269);
F89::run($l2, ($l23 + 2208) & 0xFFFFFFFF);
$l45 = ($l29 - $l45) * (0.5);
$l29 = $l44 * $l45;
$l43 = $l43 * $l45;
F1163::run($l2, $l42 + $l29, $l9 - ($l41 + $l43), $l40 + $l29, $l9 - ($l39 + $l43));
F1163::run($l2, $l42 - $l29, $l9 - ($l41 - $l43), $l40 - $l29, $l9 - ($l39 - $l43));
} while (false);
__storeI64($l23 + 2176, 0);
__storeI64($l23 + 2168, 2);
__storeI32($l23 + 2164, 0);
__storeI32($l23 + 2160, 307322);
F89::run($l2, ($l23 + 2160) & 0xFFFFFFFF);
break 23;
} while (false);
$t122 = __loadI32($l28 + 40);
$l38 = $t122;
__storeI32($l23 + 1468, $l38);
$t123 = __loadF64($l28 + 32);
$l42 = $t123;
$t124 = __loadF64($l28 + 24);
$l29 = $t124;
$t125 = __loadF64($l28 + 16);
$l40 = $t125;
$t126 = __loadF64($l28 + 8);
$l41 = $t126;
$t127 = __loadI328U($l28 + 56);
$l32 = $t127;
$t128 = __loadF64($l28 + 48);
$l39 = $t128;
F99::run($l3, $l2);
$t129 = ($l39 <= (0.0));
if ($t129) { break 22; }
$l28 = $l38 >> (24 & 31);
$t130 = ($l28 === 0);
if ($t130) { break 22; }
do {
$t131 = (((int)(((\abs(($l29 - $l41))) <= (0.001)))) === 0);
if ($t131) { break 1; }
$t132 = ((\abs(($l42 - $l40))) <= (0.001));
if ($t132) { break 23; }
} while (false);
$t133 = F55::run($l41, $l29);
$l43 = $t133;
__storeI64($l23 + 1584, 0);
__storeI64($l23 + 1576, 2);
__storeI32($l23 + 1572, 0);
__storeI32($l23 + 1568, 306764);
F89::run($l2, ($l23 + 1568) & 0xFFFFFFFF);
F1159::run($l0, $l1, $l2, $l28);
F103::run($l2, ($l23 + 1468) & 0xFFFFFFFF);
__storeI64($l23 + 2224, 0);
__storeI64($l23 + 2216, 4);
__storeI32($l23 + 2212, 0);
__storeI32($l23 + 2208, 307360);
F89::run($l2, ($l23 + 2208) & 0xFFFFFFFF);
$l40 = $l9 - $l40;
do {
do {
do {
do {
$t134 = $l32;
if ($t134 === 0) { break 1; } elseif ($t134 === 1) { break 2; } elseif ($t134 === 2) { break 1; } elseif ($t134 === 3) { break 1; } elseif ($t134 === 4) { break 3; } else { break 1; }
} while (false);
F94::run($l2, $l39);
__storeI64($l23 + 2200, 0);
__storeI64($l23 + 2192, 3);
__storeI32($l23 + 2188, 0);
__storeI32($l23 + 2184, 306691);
F89::run($l2, ($l23 + 2184) & 0xFFFFFFFF);
F1164::run($l2, (($l32 === 3)) ? 3 : ((($l32 === 2)) ? 4 : 2), $l39);
F1163::run($l2, $l41, $l40, $l29, $l9 - $l42);
break 3;
} while (false);
$l43 = 0.4;
do {
$l44 = $l39 * (0.65);
$l31 = \unpack('q', \pack('e', $l44))[1];
$t135 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t135) { break 1; }
do {
$t136 = (((int)(($l44 > (0.4)))) === 0);
if ($t136) { break 1; }
$l43 = $l44;
break 2;
} while (false);
$l43 = (($l44 < (0.4))) ? (0.4) : (\unpack('e', \pack('q', ($l31 & 4600877379321698714)))[1]);
} while (false);
$l44 = 1.2;
do {
$l39 = $l39 * (1.4);
$l31 = \unpack('q', \pack('e', $l39))[1];
$t137 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t137) { break 1; }
do {
$t138 = (((int)(($l39 > (1.2)))) === 0);
if ($t138) { break 1; }
$l44 = $l39;
break 2;
} while (false);
$l44 = (($l39 < (1.2))) ? (1.2) : (\unpack('e', \pack('q', ($l31 & 4608083138725491507)))[1]);
} while (false);
F94::run($l2, $l43);
__storeI64($l23 + 2200, 0);
__storeI64($l23 + 2192, 10);
__storeI32($l23 + 2188, 0);
__storeI32($l23 + 2184, 307266);
F89::run($l2, ($l23 + 2184) & 0xFFFFFFFF);
$l39 = ($l43 + $l44) * (0.5);
$l42 = $l9 - $l42;
F1163::run($l2, $l41, $l40 + $l39, $l29, $l42 + $l39);
F1163::run($l2, $l41, $l40 - $l39, $l29, $l42 - $l39);
break 2;
} while (false);
$l44 = 1.2;
$t139 = F54::run($l41, $l29);
$l29 = $t139;
do {
$l41 = $l39 * (1.35);
$l31 = \unpack('q', \pack('e', $l41))[1];
$t140 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t140) { break 1; }
do {
$t141 = (((int)(($l41 > (1.2)))) === 0);
if ($t141) { break 1; }
$l44 = $l41;
break 2;
} while (false);
$l44 = (($l41 < (1.2))) ? (1.2) : (\unpack('e', \pack('q', ($l31 & 4608083138725491507)))[1]);
} while (false);
$l46 = 2.5;
do {
$l41 = $l39 * (2.5);
$l31 = \unpack('q', \pack('e', $l41))[1];
$t142 = __ltu64(9218868437227405312, ($l31 & 9223372036854775807));
if ($t142) { break 1; }
do {
$t143 = (((int)(($l41 > (2.5)))) === 0);
if ($t143) { break 1; }
$l46 = $l41;
break 2;
} while (false);
$l46 = (($l41 < (2.5))) ? (2.5) : (\unpack('e', \pack('q', ($l31 & 4612811918334230528)))[1]);
} while (false);
F94::run($l2, $l39);
__storeI64($l23 + 2200, 0);
__storeI64($l23 + 2192, 18);
__storeI32($l23 + 2188, 0);
__storeI32($l23 + 2184, 307235);
F89::run($l2, ($l23 + 2184) & 0xFFFFFFFF);
F109::run($l2, $l29, $l40);
__storeI64($l23 + 2176, 0);
__storeI64($l23 + 2168, 3);
__storeI32($l23 + 2164, 0);
__storeI32($l23 + 2160, 306805);
F89::run($l2, ($l23 + 2160) & 0xFFFFFFFF);
$l45 = $l43 + (-0.01);
$l47 = -$l44;
$l28 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t144 = (((int)(($l29 < $l45))) === 0);
if ($t144) { break 2; }
$t145 = F54::run($l46 + $l29, $l43);
$l39 = $t145;
$l41 = $l39 - $l29;
$l42 = $l40 + (($l28 & 1) ? $l44 : $l47);
F109::run($l2, $l29 + ($l41 * (0.333)), $l42);
F88::run($l2, 32);
F109::run($l2, $l29 + ($l41 * (0.667)), $l42);
F88::run($l2, 32);
F109::run($l2, $l39, $l40);
__storeI64($l23 + 2152, 0);
__storeI64($l23 + 2144, 3);
__storeI32($l23 + 2140, 0);
__storeI32($l23 + 2136, 307283);
F89::run($l2, ($l23 + 2136) & 0xFFFFFFFF);
$l28 = $l28 ^ 1;
$l29 = $l39;
continue 1;
}
} while (false);
__storeI64($l23 + 2128, 0);
__storeI64($l23 + 2120, 2);
__storeI32($l23 + 2116, 0);
__storeI32($l23 + 2112, 307303);
F89::run($l2, ($l23 + 2112) & 0xFFFFFFFF);
} while (false);
__storeI64($l23 + 2104, 0);
__storeI64($l23 + 2096, 2);
__storeI32($l23 + 2092, 0);
__storeI32($l23 + 2088, 307322);
F89::run($l2, ($l23 + 2088) & 0xFFFFFFFF);
break 22;
} while (false);
$t146 = __loadI64($l28 + 32);
__storeI64($l23 + 1560, $t146);
$t147 = __loadI64($l28 + 24);
__storeI64($l23 + 1552, $t147);
$t148 = __loadI64($l28 + 16);
__storeI64($l23 + 1544, $t148);
$t149 = __loadI64($l28 + 8);
__storeI64($l23 + 1536, $t149);
$l32 = ($l28 + 40) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l23 + 1472) & 0xFFFFFFFF, $l32, 64);
$t150 = __loadF64($l23 + 1552);
$l29 = $t150;
$t151 = (((int)(($l29 > (0.0)))) === 0);
if ($t151) { break 21; }
$t152 = __loadF64($l23 + 1560);
$l39 = $t152;
$t153 = ($l39 > (0.0));
if ($t153) { break 14; }
break 21;
} while (false);
$t154 = __loadF64($l28 + 24);
$t155 = (((int)(($t154 > (0.0)))) === 0);
if ($t155) { break 20; }
$t156 = __loadF64($l28 + 32);
$t157 = ($t156 > (0.0));
if ($t157) { break 14; }
break 20;
} while (false);
$t158 = __loadF64($l28 + 24);
$t159 = (((int)(($t158 > (0.0)))) === 0);
if ($t159) { break 19; }
$t160 = __loadF64($l28 + 32);
$t161 = ($t160 > (0.0));
if ($t161) { break 14; }
break 19;
} while (false);
$t162 = __loadI32($l28 + 104);
__storeI32($l23 + 1736, $t162);
$t163 = __loadF64($l28 + 112);
$l29 = $t163;
$t164 = __loadI328U($l28 + 120);
$l32 = $t164;
F99::run($l3, $l2);
F1165::run($l0, $l1, $l2, ($l28 + 8) & 0xFFFFFFFF, ($l28 + 40) & 0xFFFFFFFF, ($l23 + 1736) & 0xFFFFFFFF, $l29, $l32, $l9);
break 18;
} while (false);
$t165 = __loadI32($l28 + 104);
__storeI32($l23 + 1740, $t165);
$t166 = __loadF64($l28 + 24);
$t167 = (((int)(($t166 > (0.0)))) === 0);
if ($t167) { break 17; }
$t168 = __loadF64($l28 + 32);
$t169 = (((int)(($t168 > (0.0)))) === 0);
if ($t169) { break 17; }
F1166::run($l0, $l1, $l2, $l3, ($l28 + 8) & 0xFFFFFFFF, ($l28 + 40) & 0xFFFFFFFF, ($l23 + 1740) & 0xFFFFFFFF, $l9);
break 17;
} while (false);
$t170 = __loadI328U($l28 + 32);
$l32 = $t170;
F99::run($l3, $l2);
$t171 = __loadI32($l28 + 8);
$t172 = __loadI64($l28 + 16);
$l31 = $t172;
F130::run($l2, (($l31 === 0)) ? 437376 : $t171, $l31, $l9);
$t173 = ($l32 === 0);
if ($t173) { break 12; }
__storeI64($l23 + 928, 0);
__storeI64($l23 + 920, 5);
__storeI32($l23 + 916, 0);
__storeI32($l23 + 912, 306777);
F89::run($l2, ($l23 + 912) & 0xFFFFFFFF);
break 16;
} while (false);
F99::run($l3, $l2);
F1167::run($l2, ($l28 + 8) & 0xFFFFFFFF, ($l28 + 40) & 0xFFFFFFFF, $l9);
__storeI64($l23 + 952, 0);
__storeI64($l23 + 944, 4);
__storeI32($l23 + 940, 0);
__storeI32($l23 + 936, 306772);
F89::run($l2, ($l23 + 936) & 0xFFFFFFFF);
break 15;
} while (false);
$t174 = __loadF64($l28 + 48);
$l40 = $t174;
$t175 = __loadF64($l28 + 40);
$l41 = $t175;
$t176 = __loadF64($l28 + 32);
$l29 = $t176;
$t177 = __loadF64($l28 + 24);
$l39 = $t177;
$t178 = __loadF64($l28 + 16);
$l42 = $t178;
$t179 = __loadF64($l28 + 8);
$l43 = $t179;
F99::run($l3, $l2);
F107::run($l2, $l43);
F88::run($l2, 32);
F107::run($l2, -$l42);
F88::run($l2, 32);
F107::run($l2, -$l39);
F88::run($l2, 32);
F107::run($l2, $l29);
F88::run($l2, 32);
F107::run($l2, $l41 + ($l9 * $l39));
F88::run($l2, 32);
F107::run($l2, ($l9 * ((1.0) - $l29)) - $l40);
__storeI64($l23 + 976, 0);
__storeI64($l23 + 968, 4);
__storeI32($l23 + 964, 0);
__storeI32($l23 + 960, 306783);
F89::run($l2, ($l23 + 960) & 0xFFFFFFFF);
break 14;
} while (false);
$t180 = __loadI328U($l28 + 8);
$l32 = $t180;
F99::run($l3, $l2);
$t181 = ($l21 < 8);
if ($t181) { break 10; }
break 11;
} while (false);
$t182 = __loadF64($l28 + 16);
$l29 = $t182;
$t183 = __loadF64($l28 + 8);
$l39 = $t183;
F99::run($l3, $l2);
$t184 = F100::run($l0, $l1, $l39, $l29);
F101::run($l2, $t184);
break 12;
} while (false);
F99::run($l3, $l2);
__storeI64($l23 + 1408, 0);
__storeI64($l23 + 1400, 2);
__storeI32($l23 + 1396, 0);
__storeI32($l23 + 1392, 306764);
F89::run($l2, ($l23 + 1392) & 0xFFFFFFFF);
break 11;
} while (false);
$t185 = __loadI328U($l1 + 149);
$t186 = ($t185 === 0);
if ($t186) { break 10; }
F99::run($l3, $l2);
__storeI64($l23 + 1432, 0);
__storeI64($l23 + 1424, 4);
__storeI32($l23 + 1420, 0);
__storeI32($l23 + 1416, 307373);
F89::run($l2, ($l23 + 1416) & 0xFFFFFFFF);
__storeI328($l1 + 149, 0);
break 10;
} while (false);
$t187 = __loadI328U($l1 + 148);
$t188 = ($t187 === 0);
if ($t188) { break 9; }
$t189 = __loadI32($l28 + 8);
$l28 = $t189;
F99::run($l3, $l2);
F106::run($l1, $l2, $l28);
__storeI328($l1 + 149, 1);
break 9;
} while (false);
$t190 = __loadI6432U($l28 + 8);
$l31 = $t190;
$t191 = __loadF64($l28 + 24);
$l40 = $t191;
$t192 = __loadF64($l28 + 16);
$l41 = $t192;
F99::run($l3, $l2);
__storeI64($l23 + 280, 0);
__storeI64($l23 + 272, 2);
__storeI32($l23 + 268, 0);
__storeI32($l23 + 264, 306764);
F89::run($l2, ($l23 + 264) & 0xFFFFFFFF);
F94::run($l2, $l39);
__storeI64($l23 + 256, 0);
__storeI64($l23 + 248, 5);
__storeI32($l23 + 244, 0);
__storeI32($l23 + 240, 306656);
F89::run($l2, ($l23 + 240) & 0xFFFFFFFF);
F94::run($l2, $l29);
F88::run($l2, 32);
F94::run($l2, $l41);
F88::run($l2, 32);
F94::run($l2, ($l9 - $l40) - $l29);
__storeI64($l23 + 232, 0);
__storeI64($l23 + 224, 7);
__storeI32($l23 + 220, 0);
__storeI32($l23 + 216, 267995);
F89::run($l2, ($l23 + 216) & 0xFFFFFFFF);
F93::run($l2, $l31);
__storeI64($l23 + 208, 0);
__storeI64($l23 + 200, 6);
__storeI32($l23 + 196, 0);
__storeI32($l23 + 192, 307306);
F89::run($l2, ($l23 + 192) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t193 = __loadI64($l28 + 112);
$l31 = $t193;
$t194 = ($l31 !== 1);
if ($t194) { break 1; }
$t195 = __loadI32($l28 + 104);
F1166::run($l0, $l1, $l2, $l3, ($l28 + 8) & 0xFFFFFFFF, $l32, ($t195 + 32) & 0xFFFFFFFF, $l9);
break 8;
} while (false);
$t196 = ($l31 === 0);
if ($t196) { break 7; }
$t197 = __loadI32($l28 + 104);
$t198 = __loadI328U($l28 + 154);
F1168::run(($l23 + 2208) & 0xFFFFFFFF, $t197, $l31, $t198, 1.0);
do {
$t199 = __loadI64($l23 + 2216);
$l31 = $t199;
$t200 = __ltu64(1, $l31);
if ($t200) { break 1; }
$t201 = __loadI64($l23 + 2224);
$t202 = ($t201 === 0);
if ($t202) { break 8; }
$t203 = __loadI6432U($l23 + 2208);
F70::run($t203);
break 8;
} while (false);
$t204 = __loadF64($l23 + 1544);
$l43 = $t204;
$t205 = __loadF64($l23 + 1536);
$l42 = $t205;
do {
$t206 = __loadF64($l28 + 136);
$l40 = $t206;
$t207 = __loadI328U($l28 + 152);
$l40 = ($t207) ? ($l40 * $l29) : $l40;
$t208 = F55::run(\abs($l40), \abs(($l29 - $l40)));
$t209 = __loadF64($l28 + 144);
$l41 = $t209;
$t210 = __loadI328U($l28 + 153);
$l41 = ($t210) ? ($l41 * $l39) : $l41;
$t211 = F55::run(\abs($l41), \abs(($l39 - $l41)));
$t212 = F1169::run($t208, $t211);
$l44 = $t212 + (2.0);
$t213 = (((int)(($l44 <= (0.1)))) === 0);
if ($t213) { break 1; }
$t214 = __loadI64($l23 + 2224);
$t215 = ($t214 === 0);
if ($t215) { break 8; }
$t216 = __loadI6432U($l23 + 2208);
F70::run($t216);
break 8;
} while (false);
$t217 = __loadI32($l23 + 2208);
$l32 = $t217;
$t218 = __loadF64($l28 + 128);
$l45 = $t218;
$l40 = $l40 + $l42;
$l41 = $l9 - ($l43 + $l41);
$t219 = F1170::run($l0, $l32, $l31, $l45, $l40, $l41, $l44, 0);
$l38 = $t219;
F136::run(($l23 + 2236) & 0xFFFFFFFF, $l32, $l31);
do {
do {
$t220 = __loadI328U($l23 + 2236);
$t221 = ($t220 !== 1);
if ($t221) { break 1; }
do {
$t222 = __loadI64($l23 + 2224);
$t223 = ($t222 === 0);
if ($t223) { break 1; }
F70::run($l32);
} while (false);
$t224 = __loadI32($l1 + 72);
$l32 = $t224;
$t225 = __loadI64($l1 + 80);
$l31 = $t225;
$l28 = ($l31 & 0xFFFFFFFF);
do {
$t226 = __loadI64($l1 + 88);
$l30 = $t226;
$t227 = __ltu64($l31, $l30);
if ($t227) { break 1; }
F68::run(($l23 + 16) & 0xFFFFFFFF, $l32, $l31, $l30, 4, 3804613169);
$t228 = __loadI32($l23 + 16);
$l32 = $t228;
$t229 = __loadI64($l23 + 24);
$l30 = $t229;
__storeI64($l1 + 72, 0);
__storeI64($l1 + 88, $l30);
__storeI32($l1 + 72, $l32);
} while (false);
__storeI64($l1 + 80, __add64($l31, 1));
__storeI32((($l32 + (($l28 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l38);
$l32 = 0;
$l31 = 0;
$l38 = 0;
break 2;
} while (false);
do {
$t230 = __loadI328U($l23 + 2237);
$t231 = ($t230 !== 1);
if ($t231) { break 1; }
do {
$t232 = __loadI64($l23 + 2224);
$t233 = ($t232 === 0);
if ($t233) { break 1; }
F70::run($l32);
} while (false);
$t234 = __loadI32($l1 + 72);
$l32 = $t234;
$t235 = __loadI64($l1 + 80);
$l31 = $t235;
$l28 = ($l31 & 0xFFFFFFFF);
do {
$t236 = __loadI64($l1 + 88);
$l30 = $t236;
$t237 = __ltu64($l31, $l30);
if ($t237) { break 1; }
F68::run(($l23 + 32) & 0xFFFFFFFF, $l32, $l31, $l30, 4, 3804613169);
$t238 = __loadI32($l23 + 32);
$l32 = $t238;
$t239 = __loadI64($l23 + 40);
$l30 = $t239;
__storeI64($l1 + 72, 0);
__storeI64($l1 + 88, $l30);
__storeI32($l1 + 72, $l32);
} while (false);
__storeI64($l1 + 80, __add64($l31, 1));
__storeI32((($l32 + (($l28 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l38);
$l38 = 1;
$l31 = 0;
$t240 = __loadI328U($l23 + 2238);
$t241 = F100::run($l0, $l1, __fdiv(((float)$t240), (255.0)), 1.0);
$l32 = $t241;
break 2;
} while (false);
__storeI64($l23 + 1592, 0);
__storeI64($l23 + 1584, 0);
__storeI64($l23 + 1576, 0);
__storeI64($l23 + 1568, 0);
__storeI64($l23 + 2176, 0);
__storeI64($l23 + 2168, 37);
__storeI32($l23 + 2164, 0);
__storeI32($l23 + 2160, 272802);
F89::run(($l23 + 1568) & 0xFFFFFFFF, ($l23 + 2160) & 0xFFFFFFFF);
F94::run(($l23 + 1568) & 0xFFFFFFFF, $l42);
F88::run(($l23 + 1568) & 0xFFFFFFFF, 32);
$l43 = ($l9 - $l43) - $l39;
F94::run(($l23 + 1568) & 0xFFFFFFFF, $l43);
F88::run(($l23 + 1568) & 0xFFFFFFFF, 32);
$l29 = $l29 + $l42;
F94::run(($l23 + 1568) & 0xFFFFFFFF, $l29);
F88::run(($l23 + 1568) & 0xFFFFFFFF, 32);
$l39 = $l39 + $l43;
F94::run(($l23 + 1568) & 0xFFFFFFFF, $l39);
__storeI64($l23 + 2152, 0);
__storeI64($l23 + 2144, 84);
__storeI32($l23 + 2140, 0);
__storeI32($l23 + 2136, 306443);
F89::run(($l23 + 1568) & 0xFFFFFFFF, ($l23 + 2136) & 0xFFFFFFFF);
F93::run(($l23 + 1568) & 0xFFFFFFFF, $l38);
__storeI64($l23 + 2128, 0);
__storeI64($l23 + 2120, 10);
__storeI32($l23 + 2116, 0);
__storeI32($l23 + 2112, 278429);
F89::run(($l23 + 1568) & 0xFFFFFFFF, ($l23 + 2112) & 0xFFFFFFFF);
__storeI64($l23 + 2104, 0);
__storeI64($l23 + 2096, 8);
__storeI32($l23 + 2092, 0);
__storeI32($l23 + 2088, 306883);
F648::run(($l23 + 2184) & 0xFFFFFFFF, ($l23 + 2088) & 0xFFFFFFFF);
F120::run(($l23 + 64) & 0xFFFFFFFF, ($l23 + 1568) & 0xFFFFFFFF);
$t242 = __loadI32($l23 + 64);
$t243 = __loadI64($l23 + 72);
$t244 = __loadI32($l23 + 2184);
$l28 = $t244;
$t245 = __loadI64($l23 + 2192);
$l30 = $t245;
$t246 = F523::run($l0, $t242, $t243, (($l30 === 0)) ? 437376 : $l28, $l30, 0);
$l38 = $t246;
do {
$t247 = __loadI64($l23 + 2200);
$t248 = ($t247 === 0);
if ($t248) { break 1; }
F70::run($l28);
} while (false);
F118::run(($l23 + 1568) & 0xFFFFFFFF);
$t249 = __loadI32($l1 + 120);
$l28 = $t249;
$t250 = __loadI64($l1 + 128);
$l30 = $t250;
$l35 = ($l30 & 0xFFFFFFFF);
do {
$t251 = __loadI64($l1 + 136);
$l37 = $t251;
$t252 = __ltu64($l30, $l37);
if ($t252) { break 1; }
F68::run(($l23 + 48) & 0xFFFFFFFF, $l28, $l30, $l37, 4, 3804613169);
$t253 = __loadI32($l23 + 48);
$l28 = $t253;
$t254 = __loadI64($l23 + 56);
$l37 = $t254;
__storeI64($l1 + 120, 0);
__storeI64($l1 + 136, $l37);
__storeI32($l1 + 120, $l28);
} while (false);
__storeI64($l1 + 128, __add64($l30, 1));
__storeI32((($l28 + (($l35 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l38);
$l38 = 1;
$t255 = F1170::run($l0, $l32, $l31, $l45, $l40, $l41, $l44, 1);
$l35 = $t255;
do {
$t256 = __loadI64($l23 + 2224);
$t257 = ($t256 === 0);
if ($t257) { break 1; }
F70::run($l32);
} while (false);
$l31 = ($l30 << (32 & 63)) | 1;
$l28 = 0;
$t258 = F1171::run($l0, $l1, $l35, $l42, $l43, $l29, $l39);
$l32 = $t258;
} while (false);
F99::run($l3, $l2);
__storeI64($l23 + 376, 0);
__storeI64($l23 + 368, 2);
__storeI32($l23 + 364, 0);
__storeI32($l23 + 360, 306764);
F89::run($l2, ($l23 + 360) & 0xFFFFFFFF);
F1167::run($l2, ($l23 + 1536) & 0xFFFFFFFF, ($l23 + 1472) & 0xFFFFFFFF, $l9);
__storeI64($l23 + 352, 0);
__storeI64($l23 + 344, 4);
__storeI32($l23 + 340, 0);
__storeI32($l23 + 336, 306772);
F89::run($l2, ($l23 + 336) & 0xFFFFFFFF);
F129::run($l2, $l38, $l32);
do {
$t259 = (($l31 & 255) !== 1);
if ($t259) { break 1; }
__storeI64($l23 + 328, 0);
__storeI64($l23 + 320, 3);
__storeI32($l23 + 316, 0);
__storeI32($l23 + 312, 268012);
F89::run($l2, ($l23 + 312) & 0xFFFFFFFF);
F93::run($l2, __shru64($l31, 32));
__storeI64($l23 + 304, 0);
__storeI64($l23 + 296, 6);
__storeI32($l23 + 292, 0);
__storeI32($l23 + 288, 307306);
F89::run($l2, ($l23 + 288) & 0xFFFFFFFF);
break 8;
} while (false);
F131::run($l2, $l28);
break 7;
} while (false);
$l38 = ($l28 + 40) & 0xFFFFFFFF;
$l32 = ($l28 + 8) & 0xFFFFFFFF;
do {
$t260 = __loadI64((($l28 + 168) & 0xFFFFFFFF));
$l31 = $t260;
$t261 = ($l31 !== 1);
if ($t261) { break 1; }
$t262 = __loadI32($l28 + 160);
F1166::run($l0, $l1, $l2, $l3, $l32, $l38, ($t262 + 32) & 0xFFFFFFFF, $l9);
break 7;
} while (false);
F132::run(($l23 + 1568) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, ($l28 + 104) & 0xFFFFFFFF);
$t263 = __loadI328U($l23 + 1568);
$l35 = $t263;
__copy($__bloodpdfEngineM, ($l23 + 81) & 0xFFFFFFFF, $l26, 87);
do {
$t264 = ($l35 !== 1);
if ($t264) { break 1; }
__copy($__bloodpdfEngineM, ($l23 + 1656) & 0xFFFFFFFF, $l25, 80);
F99::run($l3, $l2);
__storeI64($l23 + 424, 0);
__storeI64($l23 + 416, 2);
__storeI32($l23 + 412, 0);
__storeI32($l23 + 408, 306764);
F89::run($l2, ($l23 + 408) & 0xFFFFFFFF);
F1167::run($l2, $l32, $l38, $l9);
__storeI64($l23 + 400, 0);
__storeI64($l23 + 392, 4);
__storeI32($l23 + 388, 0);
__storeI32($l23 + 384, 306772);
F89::run($l2, ($l23 + 384) & 0xFFFFFFFF);
F133::run($l2, ($l23 + 1656) & 0xFFFFFFFF);
$t265 = __loadI328U($l23 + 1720);
$t266 = __loadI32($l23 + 1724);
F129::run($l2, $t265, $t266);
$t267 = __loadI32($l23 + 1728);
F131::run($l2, $t267);
break 7;
} while (false);
$t268 = ($l31 === 0);
if ($t268) { break 6; }
$t269 = __loadI32($l28 + 160);
F1166::run($l0, $l1, $l2, $l3, $l32, $l38, ((($t269 + (__mul32((($l31 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF, $l9);
break 6;
} while (false);
$l38 = ($l28 + 104) & 0xFFFFFFFF;
$l35 = ($l28 + 40) & 0xFFFFFFFF;
$l32 = ($l28 + 8) & 0xFFFFFFFF;
do {
$t270 = __loadI64($l28 + 112);
$t271 = ($t270 !== 1);
if ($t271) { break 1; }
$t272 = __loadI32($l38);
F1166::run($l0, $l1, $l2, $l3, $l32, $l35, ($t272 + 32) & 0xFFFFFFFF, $l9);
break 6;
} while (false);
F128::run(($l23 + 1568) & 0xFFFFFFFF, $l0, $l1, $l32, $l9, $l38);
$t273 = __loadI328U($l23 + 1568);
$t274 = ($t273 !== 1);
if ($t274) { break 5; }
$t275 = __loadI32($l23 + 1588);
$l28 = $t275;
$t276 = __loadI32($l23 + 1576);
$l38 = $t276;
$t277 = __loadI328U($l23 + 1572);
$l36 = $t277;
F99::run($l3, $l2);
__storeI64($l23 + 472, 0);
__storeI64($l23 + 464, 2);
__storeI32($l23 + 460, 0);
__storeI32($l23 + 456, 306764);
F89::run($l2, ($l23 + 456) & 0xFFFFFFFF);
F1167::run($l2, $l32, $l35, $l9);
__storeI64($l23 + 448, 0);
__storeI64($l23 + 440, 4);
__storeI32($l23 + 436, 0);
__storeI32($l23 + 432, 306772);
F89::run($l2, ($l23 + 432) & 0xFFFFFFFF);
F129::run($l2, $l36, $l38);
F131::run($l2, $l28);
break 5;
} while (false);
__storeI64($l23 + 904, 0);
__storeI64($l23 + 896, 4);
__storeI32($l23 + 892, 0);
__storeI32($l23 + 888, 306772);
F89::run($l2, ($l23 + 888) & 0xFFFFFFFF);
break 4;
} while (false);
$t278 = __loadI64((($l28 + 24) & 0xFFFFFFFF));
$l31 = $t278;
$t279 = ($l31 === 0);
if ($t279) { break 1; }
__fill($__bloodpdfEngineM, ($l23 + 1936) & 0xFFFFFFFF, 0, 151);
__storeI328($l23 + 2084, 0);
$t280 = __loadI32($l1 + 144);
__storeI32($l23 + 2080, $t280);
F520::run(($l23 + 1568) & 0xFFFFFFFF, __add64((__mul64($l31, 48)), 64));
$t281 = __loadI64($l23 + 1592);
__storeI64($l23 + 1928, $t281);
$t282 = __loadI64($l23 + 1584);
__storeI64($l23 + 1920, $t282);
$t283 = __loadI64($l23 + 1576);
__storeI64($l23 + 1912, $t283);
$t284 = __loadI64($l23 + 1568);
__storeI64($l23 + 1904, $t284);
__fill($__bloodpdfEngineM, ($l23 + 1832) & 0xFFFFFFFF, 0, 67);
$t285 = __loadI32($l28 + 16);
F521::run($l0, ($l23 + 1936) & 0xFFFFFFFF, ($l23 + 1904) & 0xFFFFFFFF, ($l23 + 1832) & 0xFFFFFFFF, $t285, $l31, 0, $l31, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l24, $l22);
F99::run(($l23 + 1832) & 0xFFFFFFFF, ($l23 + 1904) & 0xFFFFFFFF);
F118::run(($l23 + 1832) & 0xFFFFFFFF);
F520::run(($l23 + 1800) & 0xFFFFFFFF, 256);
__storeI64($l23 + 1216, 0);
__storeI64($l23 + 1208, 41);
__storeI32($l23 + 1204, 0);
__storeI32($l23 + 1200, 306587);
F89::run(($l23 + 1800) & 0xFFFFFFFF, ($l23 + 1200) & 0xFFFFFFFF);
F94::run(($l23 + 1800) & 0xFFFFFFFF, $l8);
F88::run(($l23 + 1800) & 0xFFFFFFFF, 32);
F94::run(($l23 + 1800) & 0xFFFFFFFF, $l9);
__storeI64($l23 + 1192, 0);
__storeI64($l23 + 1184, 71);
__storeI32($l23 + 1180, 0);
__storeI32($l23 + 1176, 304704);
F89::run(($l23 + 1800) & 0xFFFFFFFF, ($l23 + 1176) & 0xFFFFFFFF);
F525::run(($l23 + 1800) & 0xFFFFFFFF, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, ($l23 + 1936) & 0xFFFFFFFF);
F527::run(($l23 + 1936) & 0xFFFFFFFF);
$t286 = __loadI64($l23 + 1912);
$l31 = $t286;
$t287 = __loadI64($l23 + 1928);
$l30 = $t287;
$t288 = __loadI32($l23 + 1904);
$l28 = $t288;
$t289 = __loadI64($l23 + 1920);
$l37 = $t289;
F120::run($l23, ($l23 + 1800) & 0xFFFFFFFF);
$t290 = __loadI32($l23);
$t291 = __loadI64($l23 + 8);
$l31 = ($l28) ? ((__ltu64($l30, $l31)) ? $l30 : $l31) : $l31;
$t292 = F523::run($l0, $t290, $t291, (($l31 === 0)) ? 437376 : $l28, $l31, $l20);
$l38 = $t292;
do {
$t293 = ($l37 === 0);
if ($t293) { break 1; }
F70::run($l28);
} while (false);
F118::run(($l23 + 1800) & 0xFFFFFFFF);
F520::run(($l23 + 1768) & 0xFFFFFFFF, 128);
$l31 = $l38;
do {
do {
$t294 = $l32 & 1;
if ($t294) { break 1; }
__storeI64($l23 + 1120, 0);
__storeI64($l23 + 1112, 72);
__storeI32($l23 + 1108, 0);
__storeI32($l23 + 1104, 306060);
F89::run(($l23 + 1768) & 0xFFFFFFFF, ($l23 + 1104) & 0xFFFFFFFF);
F93::run(($l23 + 1768) & 0xFFFFFFFF, $l31);
__storeI64($l23 + 1096, 0);
__storeI64($l23 + 1088, 10);
__storeI32($l23 + 1084, 0);
__storeI32($l23 + 1080, 278429);
$l28 = ($l23 + 1080) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l23 + 1168, 0);
__storeI64($l23 + 1160, 55);
__storeI32($l23 + 1156, 0);
__storeI32($l23 + 1152, 306004);
F89::run(($l23 + 1768) & 0xFFFFFFFF, ($l23 + 1152) & 0xFFFFFFFF);
F93::run(($l23 + 1768) & 0xFFFFFFFF, $l31);
__storeI64($l23 + 1144, 0);
__storeI64($l23 + 1136, 10);
__storeI32($l23 + 1132, 0);
__storeI32($l23 + 1128, 278429);
$l28 = ($l23 + 1128) & 0xFFFFFFFF;
} while (false);
F89::run(($l23 + 1768) & 0xFFFFFFFF, $l28);
$t295 = __loadI64($l23 + 1784);
__storeI64($l23 + 1760, $t295);
$t296 = __loadI32($l23 + 1768);
$l28 = $t296;
__storeI32($l23 + 1744, $l28);
$t297 = __loadI64($l23 + 1792);
$l30 = $t297;
$t298 = __loadI64($l23 + 1776);
$l31 = $t298;
__storeI64($l23 + 1752, ($l28) ? ((__ltu64($l30, $l31)) ? $l30 : $l31) : $l31);
$t299 = F95::run($l0, ($l23 + 1744) & 0xFFFFFFFF);
$t300 = F1172::run($l1, $t299);
$l28 = $t300;
__storeI64($l23 + 1072, 0);
__storeI64($l23 + 1064, 5);
__storeI32($l23 + 1060, 0);
__storeI32($l23 + 1056, 273405);
F89::run($l2, ($l23 + 1056) & 0xFFFFFFFF);
F93::run($l2, $l28);
__storeI64($l23 + 1048, 0);
__storeI64($l23 + 1040, 4);
__storeI32($l23 + 1036, 0);
__storeI32($l23 + 1032, 306695);
$l28 = ($l23 + 1032) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l23 + 1024, 0);
__storeI64($l23 + 1016, 2);
__storeI32($l23 + 1012, 0);
__storeI32($l23 + 1008, 306764);
$l28 = ($l23 + 1008) & 0xFFFFFFFF;
} while (false);
F89::run($l2, $l28);
F118::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 67);
} while (false);
do {
$t301 = ($l27 === 0);
if ($t301) { break 1; }
__storeI64($l23 + 184, 0);
__storeI64($l23 + 176, 4);
__storeI32($l23 + 172, 0);
__storeI32($l23 + 168, 307373);
F89::run($l2, ($l23 + 168) & 0xFFFFFFFF);
} while (false);
$l6 = __add64($l6, 1);
continue 1;
}
}
}
