<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2046 {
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
$l4 = ($__bloodpdfEngineG0 - 1568) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__fill($__bloodpdfEngineM, ($l4 + 928) & 0xFFFFFFFF, 0, 40);
__fill($__bloodpdfEngineM, ($l4 + 888) & 0xFFFFFFFF, 0, 40);
__storeI3216($l4 + 692, 0);
__storeI32($l4 + 688, 0);
__storeI64($l4 + 1244, 0);
__storeI32($l4 + 1240, 1097345);
__storeI64($l4 + 1252, 0);
__storeI32($l4 + 1260, 0);
__storeI64($l4 + 1216, 0);
__storeI64($l4 + 1224, 0);
__storeI64($l4 + 1232, 0);
__storeI64($l4 + 1192, 0);
__storeI64($l4 + 1200, 0);
__storeI64($l4 + 1208, 0);
__storeI64($l4 + 1168, 0);
__storeI64($l4 + 1176, 0);
__storeI64($l4 + 1184, 0);
__storeI64($l4 + 1160, 0);
__storeI64($l4 + 1152, 0);
__storeI64($l4 + 1144, 0);
$t0 = __loadI64($l1 + 16);
$l5 = $t0;
$t1 = __loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l5 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l7 = ($l6) ? $l1 : $t2;
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ((($l4 + 856) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l11 = ((($l4 + 1360) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l12 = (($l4 + 1520) & 0xFFFFFFFF) | 4;
$l13 = ((($l4 + 928) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l14 = ((($l4 + 888) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l15 = ((($l4 + 792) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l16 = (($l4 + 968) & 0xFFFFFFFF) | 4;
$l17 = ((($l4 + 792) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l18 = 1;
$l19 = 0;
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
$l20 = $t3;
$t4 = !__ltu64($l20, $l5);
if ($t4) { break 1; }
do {
$t5 = __loadI328U((($l7 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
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
__storeI64($l2, __add64($l20, 1));
$l18 = 0;
continue 17;
} while (false);
__storeI64($l2, __add64($l20, 1));
F2052::run(($l4 + 56) & 0xFFFFFFFF, $l1, $l2);
$t14 = __loadI64($l4 + 72);
$l20 = $t14;
__storeI64($l4 + 1136, $l20);
$t15 = __loadI64($l4 + 64);
$l21 = $t15;
__storeI64($l4 + 1128, $l21);
$t16 = __loadI64($l4 + 56);
__storeI64($l4 + 1120, $t16);
do {
$t17 = (((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $l21) === 0);
if ($t17) { break 1; }
$t18 = F74::run(($l4 + 1216) & 0xFFFFFFFF, 24, 3061604525);
$l6 = $t18;
$t19 = __loadI64($l4 + 1136);
__storeI64($l6 + 16, $t19);
$t20 = __loadI64($l4 + 1128);
__storeI64($l6 + 8, $t20);
$t21 = __loadI64($l4 + 1120);
__storeI64($l6, $t21);
$l18 = 0;
continue 17;
} while (false);
do {
$t22 = ($l20 < 1);
if ($t22) { break 1; }
F64::run(($l4 + 1120) & 0xFFFFFFFF);
} while (false);
$t23 = __loadI32($l4 + 1144);
$t24 = __loadI64($l4 + 1152);
$t25 = __loadI64($l4 + 1160);
F2053::run($t23, $t24, $t25);
$t26 = __loadI32($l4 + 1168);
$t27 = __loadI64($l4 + 1176);
$t28 = __loadI64($l4 + 1184);
F2054::run($t26, $t27, $t28);
$t29 = __loadI32($l4 + 1192);
$t30 = __loadI64($l4 + 1200);
$t31 = __loadI64($l4 + 1208);
F347::run($t29, $t30, $t31);
$t32 = __loadI32($l4 + 1216);
$t33 = __loadI64($l4 + 1224);
$t34 = __loadI64($l4 + 1232);
F347::run($t32, $t33, $t34);
$l6 = 0;
$t35 = __loadI64($l4 + 1256);
$t36 = ($t35 < 1);
if ($t36) { break 18; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 18;
} while (false);
__storeI64($l2, __add64($l20, 1));
F2052::run(($l4 + 80) & 0xFFFFFFFF, $l1, $l2);
$t37 = __loadI64($l4 + 96);
$l20 = $t37;
__storeI64($l4 + 1112, $l20);
$t38 = __loadI64($l4 + 88);
$l21 = $t38;
__storeI64($l4 + 1104, $l21);
$t39 = __loadI64($l4 + 80);
__storeI64($l4 + 1096, $t39);
do {
$t40 = (((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $l21) === 0);
if ($t40) { break 1; }
$t41 = F74::run(($l4 + 1192) & 0xFFFFFFFF, 24, 3061604525);
$l6 = $t41;
$t42 = __loadI64($l4 + 1112);
__storeI64($l6 + 16, $t42);
$t43 = __loadI64($l4 + 1104);
__storeI64($l6 + 8, $t43);
$t44 = __loadI64($l4 + 1096);
__storeI64($l6, $t44);
$l18 = 0;
continue 16;
} while (false);
do {
$t45 = ($l20 < 1);
if ($t45) { break 1; }
F64::run(($l4 + 1096) & 0xFFFFFFFF);
} while (false);
$t46 = __loadI32($l4 + 1144);
$t47 = __loadI64($l4 + 1152);
$t48 = __loadI64($l4 + 1160);
F2053::run($t46, $t47, $t48);
$t49 = __loadI32($l4 + 1168);
$t50 = __loadI64($l4 + 1176);
$t51 = __loadI64($l4 + 1184);
F2054::run($t49, $t50, $t51);
$t52 = __loadI32($l4 + 1192);
$t53 = __loadI64($l4 + 1200);
$t54 = __loadI64($l4 + 1208);
F347::run($t52, $t53, $t54);
$t55 = __loadI32($l4 + 1216);
$t56 = __loadI64($l4 + 1224);
$t57 = __loadI64($l4 + 1232);
F347::run($t55, $t56, $t57);
$l6 = 0;
$t58 = __loadI64($l4 + 1256);
$t59 = ($t58 < 1);
if ($t59) { break 17; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 17;
} while (false);
$l22 = 0;
$l23 = __add64($l20, 1);
$l21 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l24 = $l21;
$l25 = ($l24 & 0xFFFFFFFF);
$l6 = ($l7 + $l25) & 0xFFFFFFFF;
$l26 = $l22 & 255;
$l20 = $l24;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = !__ltu64($l20, $l5);
if ($t60) { break 3; }
$t61 = __loadI328U($l6);
$l18 = $t61;
$t62 = ($l26 === 0);
if ($t62) { break 2; }
$l21 = __add64($l20, 1);
do {
$t63 = ($l18 !== 92);
if ($t63) { break 1; }
$t64 = !__ltu64($l21, $l5);
if ($t64) { break 1; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l20 = __add64($l20, 2);
continue 2;
} while (false);
break;
}
$l22 = (($l18 === $l26)) ? 0 : $l22;
continue 3;
} while (false);
$l21 = __add64($l24, 1);
do {
do {
$t65 = ($l18 !== 92);
if ($t65) { break 1; }
$t66 = !__ltu64($l21, $l5);
if ($t66) { break 1; }
$l21 = __add64($l24, 2);
break 2;
} while (false);
$l22 = $l18;
$t67 = ($l18 === 34);
if ($t67) { continue 3; }
$l22 = $l18;
$t68 = ($l18 === 39);
if ($t68) { continue 3; }
$t69 = ($l18 === 93);
if ($t69) { break 4; }
} while (false);
$l22 = 0;
continue 2;
} while (false);
break;
}
__storeI64($l2, $l20);
break 16;
} while (false);
__storeI64($l2, $l24);
$t70 = __loadI328U((($l7 + $l25) & 0xFFFFFFFF));
$t71 = ($t70 !== 93);
if ($t71) { break 15; }
F67::run(($l4 + 296) & 0xFFFFFFFF, $l1, $l23, $l24);
$t72 = __loadI64($l4 + 296);
$l20 = $t72;
$t73 = __loadI64($l4 + 304);
$l24 = $t73;
$t74 = __loadI64($l4 + 312);
$l23 = $t74;
__storeI64($l2, $l21);
__storeI64($l4 + 1088, $l23);
__storeI64($l4 + 1080, $l24);
__storeI64($l4 + 1072, $l20);
F65::run(($l4 + 272) & 0xFFFFFFFF, ($l4 + 1072) & 0xFFFFFFFF);
$t75 = __loadI64($l4 + 288);
$l20 = $t75;
__storeI64($l4 + 1376, $l20);
$t76 = __loadI64($l4 + 280);
$l21 = $t76;
__storeI64($l4 + 1368, $l21);
$t77 = __loadI32($l4 + 276);
__storeI32($l4 + 1364, $t77);
$t78 = __loadI32($l4 + 272);
$l6 = $t78;
__storeI32($l4 + 1360, $l6);
$l18 = (int)(($l20 < -6917529027641081856));
$l24 = ($l18) ? ((__shru64($l20, 56)) & 31) : $l21;
$t79 = ($l24 === 0);
if ($t79) { break 11; }
$l18 = ($l18) ? (($l4 + 1360) & 0xFFFFFFFF) : $l6;
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t80 = ($l24 !== $l20);
if ($t80) { break 1; }
$l20 = $l24;
break 3;
} while (false);
do {
$t81 = __loadI328U($l18);
$l6 = $t81;
$t82 = ($l6 > 32);
if ($t82) { break 1; }
$t83 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t83) { break 3; }
} while (false);
do {
$l26 = ($l6 + 4294967260) & 0xFFFFFFFF;
$t84 = ($l26 > 25);
if ($t84) { break 1; }
$t85 = ((1 << ($l26 & 31)) & 0xFFFFFFFF) & 33554497;
if ($t85) { break 3; }
} while (false);
do {
do {
$t86 = ($l6 + 4294967172) & 0xFFFFFFFF;
if ($t86 === 0) { break 4; } elseif ($t86 === 1) { break 2; } elseif ($t86 === 2) { break 4; } else { break 1; }
} while (false);
$t87 = ($l6 === 94);
if ($t87) { break 3; }
} while (false);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
F67::run(($l4 + 248) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, 0, $l20);
$t88 = __loadI64($l4 + 264);
$l21 = $t88;
__storeI64($l4 + 1464, $l21);
$t89 = __loadI64($l4 + 256);
__storeI64($l4 + 1456, $t89);
$t90 = __loadI64($l4 + 248);
__storeI64($l4 + 1448, $t90);
F831::run(($l4 + 224) & 0xFFFFFFFF, ($l4 + 1448) & 0xFFFFFFFF);
$t91 = __loadI64($l4 + 240);
$l27 = $t91;
__storeI64($l4 + 1560, $l27);
$t92 = __loadI64($l4 + 232);
__storeI64($l4 + 1552, $t92);
$t93 = __loadI64($l4 + 224);
__storeI64($l4 + 1544, $t93);
do {
$t94 = ($l21 < 1);
if ($t94) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
$l21 = (__ltu64($l20, $l24)) ? $l24 : $l20;
$t95 = __loadI32($l4 + 1360);
$t96 = __loadI64($l4 + 1376);
$l23 = $t96;
$l22 = (($l23 < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t95;
$l6 = ($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t97 = ($l21 === $l20);
if ($t97) { break 2; }
$t98 = __loadI328U($l6);
$l18 = $t98;
$t99 = ($l18 > 32);
if ($t99) { break 3; }
$t100 = (((((__shru64(4294981120, $l18)) & 0xFFFFFFFF)) & 1) === 0);
if ($t100) { break 3; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
do {
$t101 = ($l23 < 1);
if ($t101) { break 1; }
F64::run(($l4 + 1360) & 0xFFFFFFFF);
} while (false);
$t102 = __loadI64($l4 + 1560);
__storeI64($l4 + 1064, $t102);
$t103 = __loadI64($l4 + 1552);
__storeI64($l4 + 1056, $t103);
$t104 = __loadI64($l4 + 1544);
__storeI64($l4 + 1048, $t104);
__storeI64($l4 + 1024, 0);
__storeI64($l4 + 1032, 0);
$l26 = 0;
__storeI32($l4 + 1040, 0);
$l22 = 1097345;
$l25 = 0;
break 10;
} while (false);
$l21 = __add64($l20, 1);
$l26 = 1;
do {
$t105 = ($l18 === 61);
if ($t105) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t106 = !__ltu64($l21, $l24);
if ($t106) { break 1; }
$t107 = __loadI328U((($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t108 = ($t107 !== 61);
if ($t108) { break 3; }
$l26 = 2;
$t109 = ($l18 + 4294967172) & 0xFFFFFFFF;
if ($t109 === 0) { break 8; } elseif ($t109 === 1) { break 7; } elseif ($t109 === 2) { break 9; } else { break 2; }
} while (false);
do {
$t110 = ($l27 < 1);
if ($t110) { break 1; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
$t111 = __loadI64($l4 + 1376);
$l23 = $t111;
} while (false);
$t112 = ($l23 >= 1);
if ($t112) { break 3; }
break 19;
} while (false);
$t113 = ($l18 === 36);
if ($t113) { break 3; }
$t114 = ($l18 === 42);
if ($t114) { break 4; }
$t115 = ($l18 !== 94);
if ($t115) { break 5; }
$l26 = 4;
break 7;
} while (false);
do {
$t116 = ($l27 < 1);
if ($t116) { break 1; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
$t117 = __loadI64($l4 + 1376);
$l23 = $t117;
} while (false);
$t118 = ($l23 < 1);
if ($t118) { break 17; }
} while (false);
F64::run(($l4 + 1360) & 0xFFFFFFFF);
break 16;
} while (false);
$l26 = 5;
break 4;
} while (false);
$l26 = 6;
break 3;
} while (false);
do {
$t119 = ($l27 < 1);
if ($t119) { break 1; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
$t120 = __loadI64($l4 + 1376);
$l23 = $t120;
} while (false);
$l6 = 1;
$t121 = ($l23 < 1);
if ($t121) { break 15; }
F64::run(($l4 + 1360) & 0xFFFFFFFF);
break 15;
} while (false);
$l26 = 3;
} while (false);
$l21 = __add64($l20, 2);
} while (false);
$l23 = (__ltu64($l21, $l24)) ? $l24 : $l21;
$l6 = ($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l23 === $l21);
if ($t122) { break 8; }
do {
$t123 = __loadI328U($l6);
$l18 = $t123;
$t124 = ($l18 > 32);
if ($t124) { break 1; }
$t125 = (((((__shru64(4294981120, $l18)) & 0xFFFFFFFF)) & 1) === 0);
if ($t125) { break 1; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 2;
} while (false);
break;
}
__storeI32($l12 + 16, 0);
__storeI64($l12 + 8, 0);
__storeI64($l12, 0);
$t126 = !__ltu64($l21, $l24);
if ($t126) { break 6; }
do {
$t127 = ($l18 === 39);
if ($t127) { break 1; }
$t128 = ($l18 !== 34);
if ($t128) { break 7; }
} while (false);
__storeI64($l4 + 1512, 0);
__storeI64($l4 + 1504, 0);
__storeI64($l4 + 1496, 0);
$l21 = __add64($l21, 1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l25 = (int)(!__ltu64($l21, $l24));
$t129 = $l25;
if ($t129) { break 2; }
$t130 = __loadI32($l4 + 1360);
$t131 = __loadI64($l4 + 1376);
$l22 = (($t131 < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t130;
$t132 = __loadI328U((($l22 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t132;
$t133 = ($l6 === $l18);
if ($t133) { break 2; }
$l20 = __add64($l21, 1);
do {
do {
$t134 = ($l6 !== 92);
if ($t134) { break 1; }
$t135 = __ltu64($l20, $l24);
if ($t135) { break 2; }
} while (false);
F99::run(($l4 + 1496) & 0xFFFFFFFF, $l6);
$l21 = $l20;
continue 2;
} while (false);
$t136 = __loadI328U((($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
F99::run(($l4 + 1496) & 0xFFFFFFFF, $t136);
$l21 = __add64($l21, 2);
continue 1;
}
} while (false);
$t137 = __loadI32($l4 + 1496);
$l28 = $t137;
$t138 = __loadI64($l4 + 1504);
$l20 = $t138;
F642::run(($l4 + 200) & 0xFFFFFFFF, (($l20 === 0)) ? 1298624 : $l28, $l20);
$t139 = __loadI64($l4 + 216);
$l23 = $t139;
$t140 = __loadI64($l4 + 208);
$l20 = $t140;
$t141 = __loadI32($l4 + 204);
$l6 = $t141;
$t142 = __loadI32($l4 + 200);
$l22 = $t142;
do {
$t143 = __loadI64($l4 + 1512);
$t144 = ($t143 === 0);
if ($t144) { break 1; }
F85::run($l28);
} while (false);
__storeI64($l4 + 1536, $l23);
__storeI64($l4 + 1528, $l20);
__storeI32($l4 + 1524, $l6);
__storeI32($l4 + 1520, $l22);
$t145 = $l25;
if ($t145) { break 8; }
$t146 = __loadI32($l4 + 1360);
$t147 = __loadI64($l4 + 1376);
$t148 = __loadI328U(((((($t147 < -6917529027641081856)) ? (($l4 + 1360) & 0xFFFFFFFF) : $t146) + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l21 = __add64($l21, (((int)(($t148 === $l18)))));
break 8;
} while (false);
$l6 = 1;
do {
$t149 = (($l18 & 1) === 0);
if ($t149) { break 1; }
$t150 = __loadI32($l4 + 1144);
$t151 = __loadI64($l4 + 1152);
$t152 = __loadI64($l4 + 1160);
F2053::run($t150, $t151, $t152);
$t153 = __loadI32($l4 + 1168);
$t154 = __loadI64($l4 + 1176);
$t155 = __loadI64($l4 + 1184);
F2054::run($t153, $t154, $t155);
$t156 = __loadI32($l4 + 1192);
$t157 = __loadI64($l4 + 1200);
$t158 = __loadI64($l4 + 1208);
F347::run($t156, $t157, $t158);
$t159 = __loadI32($l4 + 1216);
$t160 = __loadI64($l4 + 1224);
$t161 = __loadI64($l4 + 1232);
F347::run($t159, $t160, $t161);
$l6 = 0;
$t162 = __loadI64($l4 + 1256);
$t163 = ($t162 < 1);
if ($t163) { break 16; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 16;
} while (false);
$t164 = __loadI64($l4 + 1256);
__storeI64($l9 + 16, $t164);
$t165 = __loadI64($l4 + 1248);
__storeI64($l9 + 8, $t165);
$t166 = __loadI64($l4 + 1240);
__storeI64($l9, $t166);
$t167 = __loadI64($l4 + 1216);
__storeI64($l0 + 32, $t167);
$t168 = __loadI64($l4 + 1224);
__storeI64($l0 + 40, $t168);
$t169 = __loadI64($l4 + 1232);
__storeI64($l0 + 48, $t169);
$t170 = __loadI64($l4 + 1192);
__storeI64($l0 + 56, $t170);
$t171 = __loadI64($l4 + 1200);
__storeI64($l0 + 64, $t171);
$t172 = __loadI64($l4 + 1208);
__storeI64($l0 + 72, $t172);
__storeI328($l0 + 128, $l19);
$t173 = __loadI64($l4 + 1184);
__storeI64($l0 + 96, $t173);
$t174 = __loadI64($l4 + 1176);
__storeI64($l0 + 88, $t174);
$t175 = __loadI64($l4 + 1168);
__storeI64($l0 + 80, $t175);
$t176 = __loadI64($l4 + 1160);
__storeI64($l0 + 120, $t176);
$t177 = __loadI64($l4 + 1152);
__storeI64($l0 + 112, $t177);
$t178 = __loadI64($l4 + 1144);
__storeI64($l0 + 104, $t178);
break 15;
} while (false);
$t179 = ($l6 !== 45);
if ($t179) { break 2; }
} while (false);
F2052::run(($l4 + 32) & 0xFFFFFFFF, $l1, $l2);
$t180 = __loadI64($l4 + 48);
$l20 = $t180;
__storeI64($l4 + 784, $l20);
$t181 = __loadI64($l4 + 40);
$l21 = $t181;
__storeI64($l4 + 776, $l21);
$t182 = __loadI64($l4 + 32);
__storeI64($l4 + 768, $t182);
do {
$t183 = (((int)((((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $l21) === 0))) === 0);
if ($t183) { break 1; }
do {
$t184 = ($l20 < 1);
if ($t184) { break 1; }
F64::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
$t185 = __loadI32($l4 + 1144);
$t186 = __loadI64($l4 + 1152);
$t187 = __loadI64($l4 + 1160);
F2053::run($t185, $t186, $t187);
$t188 = __loadI32($l4 + 1168);
$t189 = __loadI64($l4 + 1176);
$t190 = __loadI64($l4 + 1184);
F2054::run($t188, $t189, $t190);
$t191 = __loadI32($l4 + 1192);
$t192 = __loadI64($l4 + 1200);
$t193 = __loadI64($l4 + 1208);
F347::run($t191, $t192, $t193);
$t194 = __loadI32($l4 + 1216);
$t195 = __loadI64($l4 + 1224);
$t196 = __loadI64($l4 + 1232);
F347::run($t194, $t195, $t196);
$l6 = 0;
$t197 = __loadI64($l4 + 1256);
$t198 = ($t197 < 1);
if ($t198) { break 14; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 14;
} while (false);
F831::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 768) & 0xFFFFFFFF);
$t199 = __loadI64($l4 + 24);
$l21 = $t199;
$t200 = __loadI64($l4 + 16);
$l24 = $t200;
$t201 = __loadI32($l4 + 12);
$l6 = $t201;
$t202 = __loadI32($l4 + 8);
$l18 = $t202;
do {
$t203 = ($l20 < 1);
if ($t203) { break 1; }
F64::run(($l4 + 768) & 0xFFFFFFFF);
} while (false);
do {
$t204 = __loadI64($l4 + 1256);
$t205 = ($t204 < 1);
if ($t205) { break 1; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1256, $l21);
__storeI64($l4 + 1248, $l24);
__storeI32($l4 + 1244, $l6);
__storeI32($l4 + 1240, $l18);
$l18 = 0;
continue 11;
} while (false);
$t206 = __loadI32($l4 + 1144);
$t207 = __loadI64($l4 + 1152);
$t208 = __loadI64($l4 + 1160);
F2053::run($t206, $t207, $t208);
$t209 = __loadI32($l4 + 1168);
$t210 = __loadI64($l4 + 1176);
$t211 = __loadI64($l4 + 1184);
F2054::run($t209, $t210, $t211);
$t212 = __loadI32($l4 + 1192);
$t213 = __loadI64($l4 + 1200);
$t214 = __loadI64($l4 + 1208);
F347::run($t212, $t213, $t214);
$t215 = __loadI32($l4 + 1216);
$t216 = __loadI64($l4 + 1224);
$t217 = __loadI64($l4 + 1232);
F347::run($t215, $t216, $t217);
$l6 = 0;
$t218 = __loadI64($l4 + 1256);
$t219 = ($t218 < 1);
if ($t219) { break 12; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 12;
} while (false);
$l21 = __add64($l20, 1);
__storeI64($l2, $l21);
$l28 = 0;
do {
$t220 = !__ltu64($l21, $l5);
if ($t220) { break 1; }
$t221 = __loadI328U((($l7 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t222 = ($t221 !== 58);
if ($t222) { break 1; }
__storeI64($l2, __add64($l20, 2));
$l28 = 1;
} while (false);
F2052::run(($l4 + 664) & 0xFFFFFFFF, $l1, $l2);
$t223 = __loadI64($l4 + 680);
$l20 = $t223;
__storeI64($l4 + 760, $l20);
$t224 = __loadI64($l4 + 672);
__storeI64($l4 + 752, $t224);
$t225 = __loadI64($l4 + 664);
__storeI64($l4 + 744, $t225);
F831::run(($l4 + 640) & 0xFFFFFFFF, ($l4 + 744) & 0xFFFFFFFF);
$t226 = __loadI64($l4 + 656);
$l24 = $t226;
$t227 = __loadI64($l4 + 648);
$l21 = $t227;
$t228 = __loadI32($l4 + 644);
$l6 = $t228;
$t229 = __loadI32($l4 + 640);
$l18 = $t229;
do {
$t230 = ($l20 < 1);
if ($t230) { break 1; }
F64::run(($l4 + 744) & 0xFFFFFFFF);
} while (false);
__storeI64($l16, 0);
__storeI64($l16 + 8, 0);
__storeI32($l16 + 16, 0);
__storeI64($l4 + 1008, $l24);
__storeI64($l4 + 1000, $l21);
__storeI32($l4 + 996, $l6);
__storeI32($l4 + 992, $l18);
__storeI32($l4 + 968, 1097345);
$l18 = 1;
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
$t231 = __loadI64($l2);
$l20 = $t231;
$t232 = !__ltu64($l20, $l5);
if ($t232) { break 1; }
$t233 = __loadI328U((($l7 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t234 = ($t233 !== 40);
if ($t234) { break 1; }
$l29 = 1;
$l30 = __add64($l20, 1);
$l21 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l23 = $l21;
$l6 = ($l7 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = $l23;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l22 = (int)(!__ltu64($l20, $l5));
$t235 = ($l22 === 0);
if ($t235) { break 1; }
$l23 = $l20;
break 6;
} while (false);
$t236 = __loadI328U($l6);
$l18 = $t236;
$l25 = $l26 & 255;
$t237 = ($l25 === 0);
if ($t237) { break 2; }
$l21 = __add64($l20, 1);
do {
$t238 = ($l18 !== 92);
if ($t238) { break 1; }
$t239 = !__ltu64($l21, $l5);
if ($t239) { break 1; }
$l6 = ($l6 + 2) & 0xFFFFFFFF;
$l20 = __add64($l20, 2);
continue 2;
} while (false);
break;
}
$l26 = (($l18 === $l25)) ? 0 : $l26;
continue 2;
} while (false);
$l21 = __add64($l23, 1);
do {
$t240 = ($l18 !== 92);
if ($t240) { break 1; }
$t241 = !__ltu64($l21, $l5);
if ($t241) { break 1; }
$l21 = __add64($l23, 2);
continue 5;
} while (false);
$l26 = $l18;
do {
$t242 = ($l18 + 4294967262) & 0xFFFFFFFF;
if ($t242 === 0) { continue 2; } elseif ($t242 === 1) { continue 5; } elseif ($t242 === 2) { continue 5; } elseif ($t242 === 3) { continue 5; } elseif ($t242 === 4) { continue 5; } elseif ($t242 === 5) { continue 2; } elseif ($t242 === 6) { break 1; } elseif ($t242 === 7) { break 3; } else { continue 5; }
} while (false);
break;
}
$l6 = ($l29 + 1) & 0xFFFFFFFF;
$t243 = (__s32($l6) < __s32($l29));
if ($t243) { break 5; }
$l29 = $l6;
continue 3;
} while (false);
$l29 = ($l29 + 4294967295) & 0xFFFFFFFF;
$t244 = $l29;
if ($t244) { continue 2; }
} while (false);
break;
}
__storeI64($l2, $l23);
F67::run(($l4 + 616) & 0xFFFFFFFF, $l1, $l30, $l23);
$t245 = __loadI64($l4 + 632);
$l20 = $t245;
$t246 = __loadI64($l4 + 624);
$l21 = $t246;
$t247 = __loadI32($l4 + 620);
$l6 = $t247;
$t248 = __loadI32($l4 + 616);
$l18 = $t248;
do {
$t249 = __loadI64($l4 + 984);
$t250 = ($t249 < 1);
if ($t250) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 984, $l20);
__storeI64($l4 + 976, $l21);
__storeI32($l4 + 972, $l6);
__storeI32($l4 + 968, $l18);
$l18 = 0;
$t251 = $l22;
if ($t251) { break 1; }
$t252 = __loadI328U((($l7 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t253 = ($t252 !== 41);
if ($t253) { break 1; }
__storeI64($l2, __add64($l23, 1));
} while (false);
do {
$t254 = F63::run(1228632, ($l4 + 992) & 0xFFFFFFFF);
$l6 = $t254;
$t255 = (__s32($l6) < __s32(0));
if ($t255) { break 1; }
do {
$t256 = __loadI64($l4 + 984);
$t257 = ($t256 < 1);
if ($t257) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t258 = ($l24 < 1);
if ($t258) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
$l19 = 1;
$l18 = 0;
do {
do {
do {
do {
do {
do {
$t259 = $l6;
if ($t259 === 0) { continue 46; } elseif ($t259 === 1) { break 1; } elseif ($t259 === 2) { break 2; } elseif ($t259 === 3) { break 3; } elseif ($t259 === 4) { break 4; } elseif ($t259 === 5) { break 5; } else { break 6; }
} while (false);
$l19 = 2;
continue 45;
} while (false);
$l19 = 3;
continue 44;
} while (false);
$l19 = 4;
continue 43;
} while (false);
$l19 = 5;
continue 42;
} while (false);
$l19 = 6;
continue 41;
} while (false);
$l19 = 7;
continue 40;
} while (false);
$t260 = $l28;
if ($t260) { break 30; }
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
$t261 = F63::run(1228608, ($l4 + 992) & 0xFFFFFFFF);
$t262 = $t261;
if ($t262 === 0) { break 1; } elseif ($t262 === 1) { break 2; } elseif ($t262 === 2) { break 3; } elseif ($t262 === 3) { break 4; } elseif ($t262 === 4) { break 5; } elseif ($t262 === 5) { break 6; } elseif ($t262 === 6) { break 7; } elseif ($t262 === 7) { break 8; } elseif ($t262 === 8) { break 9; } elseif ($t262 === 9) { break 11; } elseif ($t262 === 10) { break 10; } elseif ($t262 === 11) { break 12; } elseif ($t262 === 12) { break 13; } elseif ($t262 === 13) { break 14; } elseif ($t262 === 14) { break 15; } elseif ($t262 === 15) { break 16; } elseif ($t262 === 16) { break 17; } elseif ($t262 === 17) { break 18; } elseif ($t262 === 18) { break 19; } elseif ($t262 === 19) { break 20; } elseif ($t262 === 20) { break 21; } elseif ($t262 === 21) { break 22; } elseif ($t262 === 22) { break 23; } elseif ($t262 === 23) { break 24; } elseif ($t262 === 24) { break 25; } elseif ($t262 === 25) { break 26; } elseif ($t262 === 26) { break 27; } elseif ($t262 === 27) { break 28; } else { break 29; }
} while (false);
do {
$t263 = __loadI64($l4 + 984);
$t264 = ($t263 < 1);
if ($t264) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t265 = ($l24 < 1);
if ($t265) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 0);
break 57;
} while (false);
do {
$t266 = __loadI64($l4 + 984);
$t267 = ($t266 < 1);
if ($t267) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t268 = ($l24 < 1);
if ($t268) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 1);
break 56;
} while (false);
do {
$t269 = __loadI64($l4 + 984);
$t270 = ($t269 < 1);
if ($t270) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t271 = ($l24 < 1);
if ($t271) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 2);
break 55;
} while (false);
do {
$t272 = __loadI64($l4 + 984);
$t273 = ($t272 < 1);
if ($t273) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t274 = ($l24 < 1);
if ($t274) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 3);
break 54;
} while (false);
do {
$t275 = __loadI64($l4 + 984);
$t276 = ($t275 < 1);
if ($t276) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t277 = ($l24 < 1);
if ($t277) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 4);
break 53;
} while (false);
do {
$t278 = __loadI64($l4 + 984);
$t279 = ($t278 < 1);
if ($t279) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t280 = ($l24 < 1);
if ($t280) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 5);
break 52;
} while (false);
do {
$t281 = __loadI64($l4 + 984);
$t282 = ($t281 < 1);
if ($t282) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t283 = ($l24 < 1);
if ($t283) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 10);
break 51;
} while (false);
do {
$t284 = __loadI64($l4 + 984);
$t285 = ($t284 < 1);
if ($t285) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t286 = ($l24 < 1);
if ($t286) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 11);
break 50;
} while (false);
do {
$t287 = __loadI64($l4 + 984);
$t288 = ($t287 < 1);
if ($t288) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
$t289 = ($l24 >= 1);
if ($t289) { break 47; }
break 48;
} while (false);
do {
$t290 = __loadI64($l4 + 984);
$t291 = ($t290 < 1);
if ($t291) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
$t292 = ($l24 >= 1);
if ($t292) { break 46; }
break 47;
} while (false);
do {
$t293 = __loadI64($l4 + 984);
$t294 = ($t293 < 1);
if ($t294) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t295 = ($l24 < 1);
if ($t295) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 26);
break 47;
} while (false);
do {
$t296 = ($l24 < 1);
if ($t296) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2055::run(($l4 + 928) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
$t297 = __loadI64($l4 + 984);
$t298 = ($t297 >= 1);
if ($t298) { break 42; }
break 43;
} while (false);
do {
$t299 = ($l24 < 1);
if ($t299) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2055::run(($l4 + 888) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
$t300 = __loadI64($l4 + 984);
$t301 = ($t300 >= 1);
if ($t301) { break 39; }
break 40;
} while (false);
do {
$t302 = ($l24 < 1);
if ($t302) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2056::run(($l4 + 320) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$t303 = __loadI64($l4 + 328);
$l21 = $t303;
$t304 = __loadI64($l4 + 320);
$l20 = $t304;
$t305 = __loadI64($l4 + 984);
$t306 = ($t305 >= 1);
if ($t306) { break 36; }
break 37;
} while (false);
do {
$t307 = ($l24 < 1);
if ($t307) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2056::run(($l4 + 336) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$t308 = __loadI64($l4 + 344);
$l21 = $t308;
$t309 = __loadI64($l4 + 336);
$l20 = $t309;
$t310 = __loadI64($l4 + 984);
$t311 = ($t310 >= 1);
if ($t311) { break 33; }
break 34;
} while (false);
do {
$t312 = __loadI64($l4 + 984);
$t313 = ($t312 < 1);
if ($t313) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t314 = ($l24 < 1);
if ($t314) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 13);
break 42;
} while (false);
do {
$t315 = __loadI64($l4 + 984);
$t316 = ($t315 < 1);
if ($t316) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t317 = ($l24 < 1);
if ($t317) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 14);
break 41;
} while (false);
do {
$t318 = __loadI64($l4 + 984);
$t319 = ($t318 < 1);
if ($t319) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t320 = ($l24 < 1);
if ($t320) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 15);
break 40;
} while (false);
do {
$t321 = ($l24 < 1);
if ($t321) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F1619::run(($l4 + 400) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$t322 = __loadI64($l4 + 416);
$l21 = $t322;
$t323 = __loadI64($l4 + 408);
$l20 = $t323;
$t324 = __loadI32($l4 + 404);
$l18 = $t324;
$t325 = __loadI32($l4 + 400);
$l6 = $t325;
$t326 = __loadI64($l4 + 984);
$t327 = ($t326 >= 1);
if ($t327) { break 27; }
break 28;
} while (false);
do {
$t328 = ($l24 < 1);
if ($t328) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2057::run(($l4 + 856) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF, $l3);
$t329 = __loadI64($l4 + 984);
$t330 = ($t329 >= 1);
if ($t330) { break 24; }
break 25;
} while (false);
do {
$t331 = ($l24 < 1);
if ($t331) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2058::run($l17, ($l4 + 968) & 0xFFFFFFFF, $l3);
$t332 = __loadI64($l4 + 984);
$t333 = ($t332 >= 1);
if ($t333) { break 21; }
break 22;
} while (false);
do {
$t334 = ($l24 < 1);
if ($t334) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
F2058::run($l17, ($l4 + 968) & 0xFFFFFFFF, $l3);
$t335 = __loadI64($l4 + 984);
$t336 = ($t335 >= 1);
if ($t336) { break 18; }
break 19;
} while (false);
do {
$t337 = ($l24 < 1);
if ($t337) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
$l22 = 1;
$t338 = ($l3 > 15);
if ($t338) { break 10; }
F65::run(($l4 + 592) & 0xFFFFFFFF, ($l4 + 968) & 0xFFFFFFFF);
$t339 = __loadI64($l4 + 608);
$l20 = $t339;
__storeI64($l4 + 1560, $l20);
$t340 = __loadI64($l4 + 600);
$l21 = $t340;
__storeI64($l4 + 1552, $l21);
$t341 = __loadI64($l4 + 592);
__storeI64($l4 + 1544, $t341);
do {
$t342 = (((($l20 < -6917529027641081856)) ? ((__shru64($l20, 56)) & 31) : $l21) !== 0);
if ($t342) { break 1; }
$t343 = ($l20 < 1);
if ($t343) { break 11; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
break 11;
} while (false);
F944::run(($l4 + 1520) & 0xFFFFFFFF, ($l4 + 1544) & 0xFFFFFFFF, 44);
do {
$t344 = __loadI64($l4 + 1560);
$t345 = ($t344 < 1);
if ($t345) { break 1; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
} while (false);
$l27 = 0;
do {
$t346 = __loadI64($l4 + 1528);
$l31 = $t346;
$t347 = ($l31 !== 0);
if ($t347) { break 1; }
$t348 = __loadI32($l4 + 1520);
$t349 = __loadI64($l4 + 1536);
F347::run($t348, 0, $t349);
break 11;
} while (false);
__storeI64($l4 + 1512, 0);
__storeI64($l4 + 1504, 0);
__storeI64($l4 + 1496, 0);
$t350 = __loadI64($l4 + 1536);
$l32 = $t350;
$l24 = $l31;
$t351 = __loadI32($l4 + 1520);
$l25 = $t351;
$l6 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t352 = ($l24 === 0);
if ($t352) { break 10; }
F65::run(($l4 + 568) & 0xFFFFFFFF, $l6);
$t353 = __loadI64($l4 + 584);
$l20 = $t353;
__storeI64($l4 + 1488, $l20);
$t354 = __loadI64($l4 + 576);
$l21 = $t354;
__storeI64($l4 + 1480, $l21);
$t355 = __loadI64($l4 + 568);
__storeI64($l4 + 1472, $t355);
do {
$l30 = (__shru64($l20, 56)) & 31;
$t356 = (((int)((((($l20 < -6917529027641081856)) ? $l30 : $l21) === 0))) === 0);
if ($t356) { break 1; }
do {
$t357 = ($l20 < 1);
if ($t357) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
F347::run($l25, $l31, $l32);
$t358 = __loadI32($l4 + 1496);
$t359 = __loadI64($l4 + 1512);
F2059::run($t358, $l27, $t359);
break 13;
} while (false);
$t360 = __loadI64($l4 + 1488);
$l23 = $t360;
__storeI64($l4 + 1280, $l23);
$t361 = __loadI64($l4 + 1480);
__storeI64($l4 + 1272, $t361);
$t362 = __loadI64($l4 + 1472);
__storeI64($l4 + 1264, $t362);
do {
do {
$t363 = ($l23 > 0);
if ($t363) { break 1; }
$t364 = ($l23 !== -5764607523034234880);
if ($t364) { break 2; }
} while (false);
F73::run(($l4 + 1264) & 0xFFFFFFFF);
$t365 = __loadI64($l4 + 1488);
$l20 = $t365;
$l30 = (__shru64($l20, 56)) & 31;
$t366 = __loadI64($l4 + 1480);
$l21 = $t366;
} while (false);
$t367 = __loadI64($l4 + 1280);
__storeI64($l4 + 1464, $t367);
$t368 = __loadI64($l4 + 1272);
__storeI64($l4 + 1456, $t368);
$t369 = __loadI64($l4 + 1264);
__storeI64($l4 + 1448, $t369);
$l18 = (int)(($l20 < -6917529027641081856));
$l21 = ($l18) ? $l30 : $l21;
$t370 = ($l21 === 0);
if ($t370) { break 11; }
do {
do {
do {
do {
$t371 = __loadI32($l4 + 1472);
$t372 = __loadI328U((($l18) ? (($l4 + 1472) & 0xFFFFFFFF) : $t371));
$l18 = $t372;
$t373 = ($l18 === 43);
if ($t373) { break 1; }
$t374 = ($l18 === 126);
if ($t374) { break 2; }
$t375 = ($l18 !== 62);
if ($t375) { break 3; }
F67::run(($l4 + 448) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
$t376 = __loadI64($l4 + 464);
$l20 = $t376;
$t377 = __loadI64($l4 + 456);
$l21 = $t377;
$t378 = __loadI32($l4 + 452);
$l18 = $t378;
$t379 = __loadI32($l4 + 448);
$l26 = $t379;
do {
$t380 = __loadI64($l4 + 1488);
$t381 = ($t380 < 1);
if ($t381) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1352, $l20);
__storeI64($l4 + 1344, $l21);
__storeI32($l4 + 1340, $l18);
__storeI32($l4 + 1336, $l26);
F65::run(($l4 + 424) & 0xFFFFFFFF, ($l4 + 1336) & 0xFFFFFFFF);
$t382 = __loadI64($l4 + 440);
$l20 = $t382;
$t383 = __loadI64($l4 + 432);
$l21 = $t383;
$t384 = __loadI32($l4 + 428);
$l18 = $t384;
$t385 = __loadI32($l4 + 424);
$l26 = $t385;
do {
$t386 = __loadI64($l4 + 1352);
$t387 = ($t386 < 1);
if ($t387) { break 1; }
F64::run(($l4 + 1336) & 0xFFFFFFFF);
} while (false);
do {
$t388 = __loadI64($l4 + 1464);
$t389 = ($t388 < 1);
if ($t389) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1464, $l20);
__storeI64($l4 + 1456, $l21);
__storeI32($l4 + 1452, $l18);
__storeI32($l4 + 1448, $l26);
$l18 = 1;
break 4;
} while (false);
F67::run(($l4 + 496) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
$t390 = __loadI64($l4 + 512);
$l20 = $t390;
$t391 = __loadI64($l4 + 504);
$l21 = $t391;
$t392 = __loadI32($l4 + 500);
$l18 = $t392;
$t393 = __loadI32($l4 + 496);
$l26 = $t393;
do {
$t394 = __loadI64($l4 + 1488);
$t395 = ($t394 < 1);
if ($t395) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1328, $l20);
__storeI64($l4 + 1320, $l21);
__storeI32($l4 + 1316, $l18);
__storeI32($l4 + 1312, $l26);
F65::run(($l4 + 472) & 0xFFFFFFFF, ($l4 + 1312) & 0xFFFFFFFF);
$t396 = __loadI64($l4 + 488);
$l20 = $t396;
$t397 = __loadI64($l4 + 480);
$l21 = $t397;
$t398 = __loadI32($l4 + 476);
$l18 = $t398;
$t399 = __loadI32($l4 + 472);
$l26 = $t399;
do {
$t400 = __loadI64($l4 + 1328);
$t401 = ($t400 < 1);
if ($t401) { break 1; }
F64::run(($l4 + 1312) & 0xFFFFFFFF);
} while (false);
do {
$t402 = __loadI64($l4 + 1464);
$t403 = ($t402 < 1);
if ($t403) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1464, $l20);
__storeI64($l4 + 1456, $l21);
__storeI32($l4 + 1452, $l18);
__storeI32($l4 + 1448, $l26);
$l18 = 2;
break 3;
} while (false);
F67::run(($l4 + 544) & 0xFFFFFFFF, ($l4 + 1472) & 0xFFFFFFFF, 1, $l21);
$t404 = __loadI64($l4 + 560);
$l20 = $t404;
$t405 = __loadI64($l4 + 552);
$l21 = $t405;
$t406 = __loadI32($l4 + 548);
$l18 = $t406;
$t407 = __loadI32($l4 + 544);
$l26 = $t407;
do {
$t408 = __loadI64($l4 + 1488);
$t409 = ($t408 < 1);
if ($t409) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1304, $l20);
__storeI64($l4 + 1296, $l21);
__storeI32($l4 + 1292, $l18);
__storeI32($l4 + 1288, $l26);
F65::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 1288) & 0xFFFFFFFF);
$t410 = __loadI64($l4 + 536);
$l20 = $t410;
$t411 = __loadI64($l4 + 528);
$l21 = $t411;
$t412 = __loadI32($l4 + 524);
$l18 = $t412;
$t413 = __loadI32($l4 + 520);
$l26 = $t413;
do {
$t414 = __loadI64($l4 + 1304);
$t415 = ($t414 < 1);
if ($t415) { break 1; }
F64::run(($l4 + 1288) & 0xFFFFFFFF);
} while (false);
do {
$t416 = __loadI64($l4 + 1464);
$t417 = ($t416 < 1);
if ($t417) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 1464, $l20);
__storeI64($l4 + 1456, $l21);
__storeI32($l4 + 1452, $l18);
__storeI32($l4 + 1448, $l26);
$l18 = 3;
break 2;
} while (false);
$l18 = 0;
$t418 = ($l20 < 1);
if ($t418) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
F1730::run(($l4 + 1360) & 0xFFFFFFFF, ($l4 + 1448) & 0xFFFFFFFF, $l8);
do {
$t419 = __loadI64($l4 + 1464);
$t420 = ($t419 < 1);
if ($t420) { break 1; }
F64::run(($l4 + 1448) & 0xFFFFFFFF);
} while (false);
$t421 = __loadI328U($l4 + 1360);
$t422 = ($t421 === 0);
if ($t422) { break 2; }
do {
$t423 = __loadI328U($l4 + 1444);
$t424 = $t423;
if ($t424) { break 1; }
do {
$t425 = F2060::run($l11, 0);
$t426 = (($t425 & 1) === 0);
if ($t426) { break 1; }
F2061::run($l11);
F347::run($l25, $l31, $l32);
$t427 = __loadI32($l4 + 1496);
$t428 = __loadI64($l4 + 1512);
F2059::run($t427, $l27, $t428);
$l22 = 1;
break 14;
} while (false);
$t429 = F283::run(($l4 + 1496) & 0xFFFFFFFF, 88, 2896454617);
$l26 = $t429;
__copy($__bloodpdfEngineM, $l26, $l11, 80);
__storeI328($l26 + 80, $l18);
$t430 = __loadI64($l4 + 1504);
$l27 = __add64($t430, 1);
__storeI64($l4 + 1504, $l27);
$l24 = __add64($l24, -1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F2061::run($l11);
F347::run($l25, $l31, $l32);
$t431 = __loadI32($l4 + 1496);
$t432 = __loadI64($l4 + 1512);
F2059::run($t431, $l27, $t432);
break 11;
} while (false);
F347::run($l25, $l31, $l32);
$t433 = __loadI32($l4 + 1496);
$t434 = __loadI64($l4 + 1512);
F2059::run($t433, $l27, $t434);
break 10;
} while (false);
do {
$t435 = __loadI64($l4 + 984);
$t436 = ($t435 < 1);
if ($t436) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t437 = ($l24 < 1);
if ($t437) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 16);
break 34;
} while (false);
do {
$t438 = __loadI64($l4 + 984);
$t439 = ($t438 < 1);
if ($t439) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t440 = ($l24 < 1);
if ($t440) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 17);
break 33;
} while (false);
do {
$t441 = __loadI64($l4 + 984);
$t442 = ($t441 < 1);
if ($t442) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t443 = ($l24 < 1);
if ($t443) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 18);
break 32;
} while (false);
do {
$t444 = __loadI64($l4 + 984);
$t445 = ($t444 < 1);
if ($t445) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t446 = ($l24 < 1);
if ($t446) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 19);
break 31;
} while (false);
do {
$t447 = __loadI64($l4 + 984);
$t448 = ($t447 < 1);
if ($t448) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t449 = ($l24 < 1);
if ($t449) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 20);
break 30;
} while (false);
do {
$t450 = __loadI64($l4 + 984);
$t451 = ($t450 < 1);
if ($t451) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
$t452 = $l18;
if ($t452) { break 6; }
break 5;
} while (false);
__storeI64($l2, $l23);
F45::run(1530802262, 416);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l25, $l31, $l32);
$t453 = __loadI64($l4 + 1512);
__storeI64($l4 + 848, $t453);
$t454 = __loadI64($l4 + 1504);
__storeI64($l4 + 840, $t454);
$t455 = __loadI64($l4 + 1496);
__storeI64($l4 + 832, $t455);
$l22 = 0;
break 2;
} while (false);
F48::run(1448227308, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t456 = __loadI64($l4 + 984);
$t457 = ($t456 >= 1);
if ($t457) { break 5; }
break 6;
} while (false);
do {
$t458 = ($l24 < 1);
if ($t458) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
$t459 = __loadI32($l4 + 1144);
$t460 = __loadI64($l4 + 1152);
$t461 = __loadI64($l4 + 1160);
F2053::run($t459, $t460, $t461);
$t462 = __loadI32($l4 + 1168);
$t463 = __loadI64($l4 + 1176);
$t464 = __loadI64($l4 + 1184);
F2054::run($t462, $t463, $t464);
$t465 = __loadI32($l4 + 1192);
$t466 = __loadI64($l4 + 1200);
$t467 = __loadI64($l4 + 1208);
F347::run($t465, $t466, $t467);
$t468 = __loadI32($l4 + 1216);
$t469 = __loadI64($l4 + 1224);
$t470 = __loadI64($l4 + 1232);
F347::run($t468, $t469, $t470);
$t471 = __loadI64($l4 + 1256);
$t472 = ($t471 >= 1);
if ($t472) { break 2; }
break 3;
} while (false);
$t473 = F386::run(1228560, ($l4 + 992) & 0xFFFFFFFF);
$l6 = $t473;
do {
$t474 = ($l24 < 1);
if ($t474) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
do {
$t475 = (($l6 & 1) === 0);
if ($t475) { break 1; }
__storeI328($l4 + 792, 26);
break 24;
} while (false);
$t476 = __loadI32($l4 + 1144);
$t477 = __loadI64($l4 + 1152);
$t478 = __loadI64($l4 + 1160);
F2053::run($t476, $t477, $t478);
$t479 = __loadI32($l4 + 1168);
$t480 = __loadI64($l4 + 1176);
$t481 = __loadI64($l4 + 1184);
F2054::run($t479, $t480, $t481);
$t482 = __loadI32($l4 + 1192);
$t483 = __loadI64($l4 + 1200);
$t484 = __loadI64($l4 + 1208);
F347::run($t482, $t483, $t484);
$t485 = __loadI32($l4 + 1216);
$t486 = __loadI64($l4 + 1224);
$t487 = __loadI64($l4 + 1232);
F347::run($t485, $t486, $t487);
$t488 = __loadI64($l4 + 1256);
$t489 = ($t488 < 1);
if ($t489) { break 2; }
} while (false);
F64::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
$l6 = 0;
break 33;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t490 = $l22;
if ($t490) { break 1; }
$t491 = __loadI64($l4 + 848);
__storeI64($l17 + 16, $t491);
$t492 = __loadI64($l4 + 840);
__storeI64($l17 + 8, $t492);
$t493 = __loadI64($l4 + 832);
__storeI64($l17, $t493);
__storeI328($l4 + 792, 25);
break 20;
} while (false);
$t494 = __loadI32($l4 + 1144);
$t495 = __loadI64($l4 + 1152);
$t496 = __loadI64($l4 + 1160);
F2053::run($t494, $t495, $t496);
$t497 = __loadI32($l4 + 1168);
$t498 = __loadI64($l4 + 1176);
$t499 = __loadI64($l4 + 1184);
F2054::run($t497, $t498, $t499);
$t500 = __loadI32($l4 + 1192);
$t501 = __loadI64($l4 + 1200);
$t502 = __loadI64($l4 + 1208);
F347::run($t500, $t501, $t502);
$t503 = __loadI32($l4 + 1216);
$t504 = __loadI64($l4 + 1224);
$t505 = __loadI64($l4 + 1232);
F347::run($t503, $t504, $t505);
$l6 = 0;
$t506 = __loadI64($l4 + 1256);
$t507 = ($t506 < 1);
if ($t507) { break 31; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 31;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 24);
break 17;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 23);
break 15;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t508 = __loadI328U($l4 + 856);
$t509 = ($t508 === 0);
if ($t509) { break 1; }
$t510 = __loadI64($l10 + 16);
__storeI64($l17 + 16, $t510);
$t511 = __loadI64($l10 + 8);
__storeI64($l17 + 8, $t511);
$t512 = __loadI64($l10);
__storeI64($l17, $t512);
__storeI328($l4 + 792, 22);
break 14;
} while (false);
$t513 = __loadI32($l4 + 1144);
$t514 = __loadI64($l4 + 1152);
$t515 = __loadI64($l4 + 1160);
F2053::run($t513, $t514, $t515);
$t516 = __loadI32($l4 + 1168);
$t517 = __loadI64($l4 + 1176);
$t518 = __loadI64($l4 + 1184);
F2054::run($t516, $t517, $t518);
$t519 = __loadI32($l4 + 1192);
$t520 = __loadI64($l4 + 1200);
$t521 = __loadI64($l4 + 1208);
F347::run($t519, $t520, $t521);
$t522 = __loadI32($l4 + 1216);
$t523 = __loadI64($l4 + 1224);
$t524 = __loadI64($l4 + 1232);
F347::run($t522, $t523, $t524);
$l6 = 0;
$t525 = __loadI64($l4 + 1256);
$t526 = ($t525 < 1);
if ($t526) { break 25; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 25;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 736, $l21);
__storeI64($l4 + 728, $l20);
__storeI32($l4 + 724, $l18);
__storeI32($l4 + 720, $l6);
F65::run(($l4 + 376) & 0xFFFFFFFF, ($l4 + 720) & 0xFFFFFFFF);
$t527 = __loadI64($l4 + 392);
$l20 = $t527;
$t528 = __loadI64($l4 + 384);
$l21 = $t528;
$t529 = __loadI32($l4 + 380);
$l6 = $t529;
$t530 = __loadI32($l4 + 376);
$l18 = $t530;
do {
$t531 = __loadI64($l4 + 736);
$t532 = ($t531 < 1);
if ($t532) { break 1; }
F64::run(($l4 + 720) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 704, $l21);
__storeI32($l4 + 700, $l6);
__storeI32($l4 + 696, $l18);
__storeI64($l4 + 712, $l20);
F831::run(($l4 + 352) & 0xFFFFFFFF, ($l4 + 696) & 0xFFFFFFFF);
$t533 = __loadI64($l4 + 368);
__storeI64($l4 + 816, $t533);
$t534 = __loadI64($l4 + 360);
__storeI64($l4 + 808, $t534);
$t535 = __loadI64($l4 + 352);
__storeI64($l4 + 800, $t535);
do {
$t536 = ($l20 < 1);
if ($t536) { break 1; }
F64::run(($l4 + 696) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 21);
break 11;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t537 = (($l20 & 255) !== 1);
if ($t537) { break 1; }
__storeI6432($l4 + 804, $l21);
__storeI328($l4 + 792, 9);
__storeI6432($l4 + 800, __shru64($l20, 32));
break 10;
} while (false);
$t538 = __loadI32($l4 + 1144);
$t539 = __loadI64($l4 + 1152);
$t540 = __loadI64($l4 + 1160);
F2053::run($t538, $t539, $t540);
$t541 = __loadI32($l4 + 1168);
$t542 = __loadI64($l4 + 1176);
$t543 = __loadI64($l4 + 1184);
F2054::run($t541, $t542, $t543);
$t544 = __loadI32($l4 + 1192);
$t545 = __loadI64($l4 + 1200);
$t546 = __loadI64($l4 + 1208);
F347::run($t544, $t545, $t546);
$t547 = __loadI32($l4 + 1216);
$t548 = __loadI64($l4 + 1224);
$t549 = __loadI64($l4 + 1232);
F347::run($t547, $t548, $t549);
$l6 = 0;
$t550 = __loadI64($l4 + 1256);
$t551 = ($t550 < 1);
if ($t551) { break 21; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 21;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t552 = (($l20 & 255) !== 1);
if ($t552) { break 1; }
__storeI6432($l4 + 804, $l21);
__storeI328($l4 + 792, 8);
__storeI6432($l4 + 800, __shru64($l20, 32));
break 8;
} while (false);
$t553 = __loadI32($l4 + 1144);
$t554 = __loadI64($l4 + 1152);
$t555 = __loadI64($l4 + 1160);
F2053::run($t553, $t554, $t555);
$t556 = __loadI32($l4 + 1168);
$t557 = __loadI64($l4 + 1176);
$t558 = __loadI64($l4 + 1184);
F2054::run($t556, $t557, $t558);
$t559 = __loadI32($l4 + 1192);
$t560 = __loadI64($l4 + 1200);
$t561 = __loadI64($l4 + 1208);
F347::run($t559, $t560, $t561);
$t562 = __loadI32($l4 + 1216);
$t563 = __loadI64($l4 + 1224);
$t564 = __loadI64($l4 + 1232);
F347::run($t562, $t563, $t564);
$l6 = 0;
$t565 = __loadI64($l4 + 1256);
$t566 = ($t565 < 1);
if ($t566) { break 19; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 19;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t567 = __loadI328U($l4 + 888);
$t568 = ($t567 !== 1);
if ($t568) { break 1; }
$t569 = __loadI64($l14);
$l20 = $t569;
__storeI64($l14, 0);
__storeI64($l15, $l20);
$t570 = __loadI64($l14 + 8);
$l20 = $t570;
__storeI64($l14 + 8, 0);
__storeI64($l15 + 8, $l20);
$t571 = __loadI64($l14 + 16);
$l20 = $t571;
__storeI64($l14 + 16, 0);
__storeI64($l15 + 16, $l20);
$t572 = __loadI64($l4 + 896);
__storeI64($l4 + 800, $t572);
__storeI328($l4 + 792, 7);
break 6;
} while (false);
$t573 = __loadI32($l4 + 1144);
$t574 = __loadI64($l4 + 1152);
$t575 = __loadI64($l4 + 1160);
F2053::run($t573, $t574, $t575);
$t576 = __loadI32($l4 + 1168);
$t577 = __loadI64($l4 + 1176);
$t578 = __loadI64($l4 + 1184);
F2054::run($t576, $t577, $t578);
$t579 = __loadI32($l4 + 1192);
$t580 = __loadI64($l4 + 1200);
$t581 = __loadI64($l4 + 1208);
F347::run($t579, $t580, $t581);
$t582 = __loadI32($l4 + 1216);
$t583 = __loadI64($l4 + 1224);
$t584 = __loadI64($l4 + 1232);
F347::run($t582, $t583, $t584);
$l6 = 0;
$t585 = __loadI64($l4 + 1256);
$t586 = ($t585 < 1);
if ($t586) { break 17; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 17;
} while (false);
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t587 = __loadI328U($l4 + 928);
$t588 = ($t587 !== 1);
if ($t588) { break 1; }
$t589 = __loadI64($l13);
$l20 = $t589;
__storeI64($l13, 0);
__storeI64($l15, $l20);
$t590 = __loadI64($l13 + 8);
$l20 = $t590;
__storeI64($l13 + 8, 0);
__storeI64($l15 + 8, $l20);
$t591 = __loadI64($l13 + 16);
$l20 = $t591;
__storeI64($l13 + 16, 0);
__storeI64($l15 + 16, $l20);
$t592 = __loadI64($l4 + 936);
__storeI64($l4 + 800, $t592);
__storeI328($l4 + 792, 6);
break 4;
} while (false);
$t593 = __loadI32($l4 + 1144);
$t594 = __loadI64($l4 + 1152);
$t595 = __loadI64($l4 + 1160);
F2053::run($t593, $t594, $t595);
$t596 = __loadI32($l4 + 1168);
$t597 = __loadI64($l4 + 1176);
$t598 = __loadI64($l4 + 1184);
F2054::run($t596, $t597, $t598);
$t599 = __loadI32($l4 + 1192);
$t600 = __loadI64($l4 + 1200);
$t601 = __loadI64($l4 + 1208);
F347::run($t599, $t600, $t601);
$t602 = __loadI32($l4 + 1216);
$t603 = __loadI64($l4 + 1224);
$t604 = __loadI64($l4 + 1232);
F347::run($t602, $t603, $t604);
$l6 = 0;
$t605 = __loadI64($l4 + 1256);
$t606 = ($t605 < 1);
if ($t606) { break 15; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 15;
} while (false);
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 792, 12);
} while (false);
$t607 = F74::run(($l4 + 1144) & 0xFFFFFFFF, 40, 3061604525);
__copy($__bloodpdfEngineM, $t607, ($l4 + 792) & 0xFFFFFFFF, 40);
$l18 = 0;
continue 10;
} while (false);
do {
$t608 = __loadI64($l4 + 984);
$t609 = ($t608 < 1);
if ($t609) { break 1; }
F64::run(($l4 + 968) & 0xFFFFFFFF);
} while (false);
do {
$t610 = ($l24 < 1);
if ($t610) { break 1; }
F64::run(($l4 + 992) & 0xFFFFFFFF);
} while (false);
$t611 = __loadI32($l4 + 1144);
$t612 = __loadI64($l4 + 1152);
$t613 = __loadI64($l4 + 1160);
F2053::run($t611, $t612, $t613);
$t614 = __loadI32($l4 + 1168);
$t615 = __loadI64($l4 + 1176);
$t616 = __loadI64($l4 + 1184);
F2054::run($t614, $t615, $t616);
$t617 = __loadI32($l4 + 1192);
$t618 = __loadI64($l4 + 1200);
$t619 = __loadI64($l4 + 1208);
F347::run($t617, $t618, $t619);
$t620 = __loadI32($l4 + 1216);
$t621 = __loadI64($l4 + 1224);
$t622 = __loadI64($l4 + 1232);
F347::run($t620, $t621, $t622);
$l6 = 0;
$t623 = __loadI64($l4 + 1256);
$t624 = ($t623 < 1);
if ($t624) { break 11; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 11;
} while (false);
$l23 = $l21;
} while (false);
$l21 = (__ltu64($l23, $l24)) ? $l24 : $l23;
$l6 = ($l22 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l20 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t625 = ($l21 === $l20);
if ($t625) { break 1; }
$t626 = __loadI648U($l6);
$l30 = $t626;
$t627 = __ltu64(32, $l30);
if ($t627) { break 2; }
$t628 = (((((__shru64(4294981120, $l30)) & 0xFFFFFFFF)) & 1) === 0);
if ($t628) { break 2; }
$l21 = $l20;
} while (false);
F67::run(($l4 + 176) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, $l23, $l21);
$t629 = __loadI64($l4 + 192);
$l23 = $t629;
__storeI64($l4 + 1536, $l23);
$t630 = __loadI64($l4 + 184);
__storeI64($l4 + 1528, $t630);
$t631 = __loadI32($l4 + 180);
__storeI32($l4 + 1524, $t631);
$t632 = __loadI32($l4 + 176);
$l22 = $t632;
__storeI32($l4 + 1520, $l22);
break 3;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
F67::run(($l4 + 152) & 0xFFFFFFFF, ($l4 + 1360) & 0xFFFFFFFF, $l21, $l24);
$t633 = __loadI64($l4 + 168);
$l20 = $t633;
__storeI64($l4 + 1352, $l20);
$t634 = __loadI64($l4 + 160);
__storeI64($l4 + 1344, $t634);
$t635 = __loadI64($l4 + 152);
__storeI64($l4 + 1336, $t635);
do {
$t636 = __loadI64($l4 + 1376);
$t637 = ($t636 < 1);
if ($t637) { break 1; }
F64::run(($l4 + 1360) & 0xFFFFFFFF);
} while (false);
F65::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 1336) & 0xFFFFFFFF);
$t638 = __loadI64($l4 + 144);
$l24 = $t638;
__storeI64($l4 + 1328, $l24);
$t639 = __loadI64($l4 + 136);
__storeI64($l4 + 1320, $t639);
$t640 = __loadI64($l4 + 128);
__storeI64($l4 + 1312, $t640);
do {
$t641 = ($l20 < 1);
if ($t641) { break 1; }
F64::run(($l4 + 1336) & 0xFFFFFFFF);
} while (false);
F831::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 1312) & 0xFFFFFFFF);
$t642 = __loadI64($l4 + 120);
$l20 = $t642;
$t643 = __loadI64($l4 + 112);
$l21 = $t643;
$t644 = __loadI32($l4 + 108);
$l18 = $t644;
$t645 = __loadI32($l4 + 104);
$l6 = $t645;
do {
$t646 = ($l24 < 1);
if ($t646) { break 1; }
F64::run(($l4 + 1312) & 0xFFFFFFFF);
} while (false);
__storeI32($l4 + 1476, $l18);
__storeI32($l4 + 1472, $l6);
__storeI64($l4 + 1488, $l20);
__storeI64($l4 + 1480, $l21);
do {
do {
do {
do {
do {
do {
$l18 = (int)(($l20 < -6917529027641081856));
$l21 = ($l18) ? ((__shru64($l20, 56)) & 31) : $l21;
$t647 = !__ltu64(1, $l21);
if ($t647) { break 1; }
$l6 = 0;
break 2;
} while (false);
do {
$t648 = ($l21 & 0xFFFFFFFF);
if ($t648 === 0) { break 3; } elseif ($t648 === 1) { break 1; } else { break 3; }
} while (false);
$t649 = __loadI328U((($l18) ? (($l4 + 1472) & 0xFFFFFFFF) : $l6));
$l6 = $t649;
$t650 = ($l6 === 105);
if ($t650) { break 3; }
$l6 = (int)(($l6 === 115));
} while (false);
do {
$t651 = ($l20 < 1);
if ($t651) { break 1; }
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
$l25 = 2;
$t652 = $l6;
if ($t652) { break 4; }
do {
$t653 = ($l23 < 1);
if ($t653) { break 1; }
F64::run(($l4 + 1520) & 0xFFFFFFFF);
} while (false);
$l6 = 1;
$t654 = ($l27 < 1);
if ($t654) { break 8; }
F64::run(($l4 + 1544) & 0xFFFFFFFF);
break 8;
} while (false);
$l25 = 0;
$t655 = ($l20 < 1);
if ($t655) { break 3; }
break 2;
} while (false);
$l25 = 1;
$t656 = ($l20 < 1);
if ($t656) { break 2; }
} while (false);
F64::run(($l4 + 1472) & 0xFFFFFFFF);
} while (false);
$t657 = __loadI64($l4 + 1560);
__storeI64($l4 + 1064, $t657);
$t658 = __loadI64($l4 + 1552);
__storeI64($l4 + 1056, $t658);
$t659 = __loadI64($l4 + 1544);
__storeI64($l4 + 1048, $t659);
$t660 = __loadI64($l12);
__storeI64($l4 + 1024, $t660);
$t661 = __loadI64($l12 + 8);
__storeI64($l4 + 1032, $t661);
$t662 = __loadI32($l12 + 16);
__storeI32($l4 + 1040, $t662);
} while (false);
$l6 = 0;
break 4;
} while (false);
$l6 = 1;
break 2;
} while (false);
$l6 = 1;
$t663 = ($l20 < 1);
if ($t663) { break 1; }
F64::run(($l4 + 1360) & 0xFFFFFFFF);
} while (false);
$l22 = $l33;
$l26 = $l34;
$l25 = $l35;
} while (false);
do {
$t664 = __loadI64($l4 + 1088);
$t665 = ($t664 < 1);
if ($t665) { break 1; }
F64::run(($l4 + 1072) & 0xFFFFFFFF);
} while (false);
do {
$t666 = $l6;
if ($t666) { break 1; }
$t667 = __loadI3216U($l4 + 692);
__storeI3216($l4 + 1020, $t667);
$t668 = __loadI32($l4 + 688);
__storeI32($l4 + 1016, $t668);
$l18 = 0;
__storeI32($l4 + 688, 0);
__storeI3216($l4 + 692, 0);
$t669 = F74::run(($l4 + 1168) & 0xFFFFFFFF, 56, 3061604525);
$l6 = $t669;
__storeI32($l6 + 24, $l22);
__storeI328($l6 + 49, $l25);
__storeI328($l6 + 48, $l26);
$t670 = __loadI64($l4 + 1064);
__storeI64($l6 + 16, $t670);
$t671 = __loadI64($l4 + 1056);
__storeI64($l6 + 8, $t671);
$t672 = __loadI64($l4 + 1048);
__storeI64($l6, $t672);
$t673 = __loadI64($l4 + 1024);
__storeI64($l6 + 28, $t673);
$t674 = __loadI64($l4 + 1032);
__storeI64($l6 + 36, $t674);
$t675 = __loadI32($l4 + 1040);
__storeI32($l6 + 44, $t675);
$t676 = __loadI32($l4 + 1016);
__storeI32($l6 + 50, $t676);
$t677 = __loadI3216U($l4 + 1020);
__storeI3216($l6 + 54, $t677);
$l33 = $l22;
$l34 = $l26;
$l35 = $l25;
continue 2;
} while (false);
break;
}
$t678 = __loadI32($l4 + 1144);
$t679 = __loadI64($l4 + 1152);
$t680 = __loadI64($l4 + 1160);
F2053::run($t678, $t679, $t680);
$t681 = __loadI32($l4 + 1168);
$t682 = __loadI64($l4 + 1176);
$t683 = __loadI64($l4 + 1184);
F2054::run($t681, $t682, $t683);
$t684 = __loadI32($l4 + 1192);
$t685 = __loadI64($l4 + 1200);
$t686 = __loadI64($l4 + 1208);
F347::run($t684, $t685, $t686);
$t687 = __loadI32($l4 + 1216);
$t688 = __loadI64($l4 + 1224);
$t689 = __loadI64($l4 + 1232);
F347::run($t687, $t688, $t689);
$l6 = 0;
$t690 = __loadI64($l4 + 1256);
$t691 = ($t690 < 1);
if ($t691) { break 2; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
break 2;
} while (false);
$t692 = __loadI32($l4 + 1144);
$t693 = __loadI64($l4 + 1152);
$t694 = __loadI64($l4 + 1160);
F2053::run($t692, $t693, $t694);
$t695 = __loadI32($l4 + 1168);
$t696 = __loadI64($l4 + 1176);
$t697 = __loadI64($l4 + 1184);
F2054::run($t695, $t696, $t697);
$t698 = __loadI32($l4 + 1192);
$t699 = __loadI64($l4 + 1200);
$t700 = __loadI64($l4 + 1208);
F347::run($t698, $t699, $t700);
$t701 = __loadI32($l4 + 1216);
$t702 = __loadI64($l4 + 1224);
$t703 = __loadI64($l4 + 1232);
F347::run($t701, $t702, $t703);
$l6 = 0;
$t704 = __loadI64($l4 + 1256);
$t705 = ($t704 < 1);
if ($t705) { break 1; }
F64::run(($l4 + 1240) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 1568) & 0xFFFFFFFF;
}
}
