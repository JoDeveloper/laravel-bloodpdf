<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F288 {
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
$l4 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F65::run(($l4 + 152) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l4 + 168);
$l5 = $t0;
__storeI64($l4 + 656, $l5);
$t1 = __loadI64($l4 + 160);
$l6 = $t1;
__storeI64($l4 + 648, $l6);
$t2 = __loadI32($l4 + 156);
__storeI32($l4 + 644, $t2);
$t3 = __loadI32($l4 + 152);
$l2 = $t3;
__storeI32($l4 + 640, $l2);
do {
do {
do {
$l7 = (int)(($l5 < -6917529027641081856));
$l6 = ($l7) ? ((__shru64($l5, 56)) & 31) : $l6;
$t4 = __ltu64(4, $l6);
if ($t4) { break 1; }
do {
$t5 = ($l5 < 1);
if ($t5) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 27);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1050721);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t6 = ($l6 === 5);
if ($t6) { break 1; }
$t7 = __loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 640) & 0xFFFFFFFF) : $l2) + 5) & 0xFFFFFFFF));
$t8 = (__s32($t7) <= __s32(4294967231));
if ($t8) { break 2; }
} while (false);
__storeI64($l4 + 192, -5764607523034234880);
__storeI64($l4 + 184, 5);
__storeI32($l4 + 180, 0);
__storeI32($l4 + 176, ($l7) ? (($l4 + 640) & 0xFFFFFFFF) : $l2);
do {
$t9 = F302::run(($l4 + 176) & 0xFFFFFFFF, 1225200);
$t10 = $t9 & 1;
if ($t10) { break 1; }
do {
$t11 = __loadI64($l4 + 656);
$t12 = ($t11 < 1);
if ($t12) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 29);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1087388);
break 7;
} while (false);
$l8 = ($l0 + 16) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = 5;
$t13 = __loadI64($l4 + 656);
$l10 = $t13;
$t14 = __loadI64($l4 + 648);
$l2 = (int)(($l10 < -6917529027641081856));
$l11 = ($l2) ? ((__shru64($l10, 56)) & 31) : $t14;
$l5 = (__ltu64(5, $l11)) ? $l11 : 5;
$t15 = __loadI32($l4 + 640);
$l7 = ($l2) ? (($l4 + 640) & 0xFFFFFFFF) : $t15;
$l2 = ($l7 + 5) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l5 === $l6);
if ($t16) { break 2; }
$t17 = __loadI328U($l2);
$t18 = ($t17 === 44);
if ($t18) { break 3; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
do {
$t19 = ($l10 < 1);
if ($t19) { break 1; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 41);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1053282);
break 7;
} while (false);
__storeI64($l4 + 336, $l11);
__storeI32($l4 + 332, 0);
__storeI32($l4 + 328, $l7);
__storeI64($l4 + 344, (($l10 === 0)) ? 0 : -5764607523034234880);
F531::run(($l4 + 128) & 0xFFFFFFFF, ($l4 + 328) & 0xFFFFFFFF, 5, $l6, 0, 3903768239);
$t20 = __loadI64($l4 + 128);
$l10 = $t20;
__storeI64($l4 + 616, $l10);
$t21 = __loadI64($l4 + 144);
$l5 = $t21;
__storeI64($l4 + 632, $l5);
$t22 = __loadI64($l4 + 136);
$l11 = $t22;
__storeI64($l4 + 624, $l11);
__storeI64($l4 + 368, $l5);
__storeI64($l4 + 352, $l10);
__storeI64($l4 + 360, $l11);
do {
do {
$t23 = ($l5 > 0);
if ($t23) { break 1; }
$t24 = ($l5 !== -5764607523034234880);
if ($t24) { break 2; }
} while (false);
F73::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
do {
$t25 = ($l5 < 1);
if ($t25) { break 1; }
F64::run(($l4 + 616) & 0xFFFFFFFF);
} while (false);
F829::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
$t26 = __loadI64($l4 + 120);
__storeI64($l4 + 608, $t26);
$t27 = __loadI64($l4 + 112);
__storeI64($l4 + 600, $t27);
$t28 = __loadI64($l4 + 104);
__storeI64($l4 + 592, $t28);
do {
$t29 = __loadI64($l4 + 368);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l4 + 352) & 0xFFFFFFFF);
} while (false);
$l12 = 0;
__storeI32($l4 + 308, 0);
$l5 = 0;
$t31 = __loadI64($l4 + 656);
$l10 = $t31;
__storeI64($l4 + 320, (($l10 === 0)) ? 0 : -5764607523034234880);
$t32 = __loadI32($l4 + 640);
$l2 = (int)(($l10 < -6917529027641081856));
__storeI32($l4 + 304, ($l2) ? (($l4 + 640) & 0xFFFFFFFF) : $t32);
$t33 = __loadI64($l4 + 648);
$l10 = ($l2) ? ((__shru64($l10, 56)) & 31) : $t33;
__storeI64($l4 + 312, $l10);
F531::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF, __add64($l6, 1), $l10, 1, 3903768239);
__storeI64($l4 + 560, 0);
__storeI64($l4 + 552, 10);
__storeI32($l4 + 548, 0);
__storeI32($l4 + 544, 1054785);
$t34 = __loadI64($l4 + 96);
$l13 = $t34;
__storeI64($l4 + 584, $l13);
$t35 = __loadI64($l4 + 88);
$l14 = $t35;
__storeI64($l4 + 576, $l14);
$t36 = __loadI32($l4 + 84);
__storeI32($l4 + 572, $t36);
$t37 = __loadI32($l4 + 80);
$l15 = $t37;
__storeI32($l4 + 568, $l15);
F1195::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 592) & 0xFFFFFFFF, 59);
do {
$t38 = __loadI64($l4 + 608);
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F64::run(($l4 + 592) & 0xFFFFFFFF);
} while (false);
$t40 = __loadI32($l4 + 520);
$l16 = $t40;
$t41 = __loadI64($l4 + 528);
$l11 = $t41;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l16 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l11 === $l5);
if ($t42) { break 2; }
F65::run(($l4 + 56) & 0xFFFFFFFF, $l2);
$t43 = __loadI64($l4 + 72);
$l6 = $t43;
__storeI64($l4 + 512, $l6);
$t44 = __loadI64($l4 + 64);
$l10 = $t44;
__storeI64($l4 + 504, $l10);
$t45 = __loadI32($l4 + 60);
__storeI32($l4 + 500, $t45);
$t46 = __loadI32($l4 + 56);
$l7 = $t46;
__storeI32($l4 + 496, $l7);
$l17 = (int)(($l6 < -6917529027641081856));
$l10 = ($l17) ? ((__shru64($l6, 56)) & 31) : $l10;
do {
do {
do {
$t47 = (((int)(($l5 === 0))) === 0);
if ($t47) { break 1; }
$t48 = ($l10 === 0);
if ($t48) { break 2; }
do {
$t49 = __loadI64($l4 + 560);
$t50 = ($t49 < 1);
if ($t50) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
$t51 = __loadI64($l4 + 512);
__storeI64($l4 + 560, $t51);
$t52 = __loadI64($l4 + 504);
__storeI64($l4 + 552, $t52);
$t53 = __loadI64($l4 + 496);
__storeI64($l4 + 544, $t53);
break 3;
} while (false);
do {
$t54 = ($l10 !== 6);
if ($t54) { break 1; }
$t55 = F21::run(($l17) ? (($l4 + 496) & 0xFFFFFFFF) : $l7, 1088069, 6);
$l12 = ((int)(($t55 === 0))) | $l12;
} while (false);
$l5 = __add64($l5, 1);
$t56 = ($l6 < 1);
if ($t56) { continue 5; }
F64::run(($l4 + 496) & 0xFFFFFFFF);
continue 5;
} while (false);
$t57 = ($l6 < 1);
if ($t57) { break 1; }
F64::run(($l4 + 496) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, 1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
$t58 = __loadI64($l4 + 536);
F347::run($l16, $l11, $t58);
$t59 = $l12 & 1;
if ($t59) { break 2; }
$l2 = (int)(($l13 < -6917529027641081856));
$l10 = ($l2) ? ((__shru64($l13, 56)) & 31) : $l14;
F97::run(($l4 + 200) & 0xFFFFFFFF, $l10);
$l7 = ($l2) ? (($l4 + 568) & 0xFFFFFFFF) : $l15;
$l5 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t60 = !__ltu64($l5, $l10);
if ($t60) { break 2; }
$l6 = 1;
do {
$l17 = ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t61 = __loadI328U($l17);
$l2 = $t61;
$t62 = ($l2 !== 37);
if ($t62) { break 1; }
$l2 = 37;
$l11 = __add64($l5, 2);
$t63 = !__ltu64($l11, $l10);
if ($t63) { break 1; }
$t64 = __loadI328U((($l17 + 1) & 0xFFFFFFFF));
$t65 = F1196::run($t64);
$l17 = $t65;
$t66 = __loadI328U((($l7 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t67 = F1196::run($t66);
$l16 = $t67;
$t68 = (__s32(($l17 | $l16)) < __s32(0));
if ($t68) { break 1; }
$l2 = $l16 | (($l17 << (4 & 31)) & 0xFFFFFFFF);
$l6 = 3;
} while (false);
F228::run(($l4 + 200) & 0xFFFFFFFF, $l2);
$l5 = __add64($l6, $l5);
continue 1;
}
} while (false);
$t69 = __loadI64($l4 + 216);
$l6 = $t69;
$t70 = __loadI64($l4 + 208);
$l5 = $t70;
$t71 = __loadI32($l4 + 204);
$l2 = $t71;
$t72 = __loadI32($l4 + 200);
$l7 = $t72;
$t73 = __loadI64($l4 + 656);
$t74 = ($t73 < 1);
if ($t74) { break 4; }
break 3;
} while (false);
F52::run(1951884119, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = (($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l14;
F97::run(($l4 + 200) & 0xFFFFFFFF, __add64((__shru64((__mul64($l11, 3)), 2)), 4));
F78::run(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, 256, 0, 3845529395);
__storeI64($l4 + 672, 0);
__storeI32($l4 + 668, 0);
$t75 = __loadI64($l4 + 48);
__storeI64($l4 + 680, $t75);
$t76 = __loadI64($l4 + 32);
__storeI6432($l4 + 664, $t76);
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t77 = ($l2 !== 256);
if ($t77) { break 1; }
$l5 = 0;
$t78 = __loadI64($l4 + 672);
$l6 = $t78;
$t79 = __loadI32($l4 + 664);
$l7 = $t79;
$l18 = (($l13 < -6917529027641081856)) ? (($l4 + 568) & 0xFFFFFFFF) : $l15;
$l2 = $l18;
do {
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = __add64($l5, 4);
$t80 = __ltu64($l11, $l10);
if ($t80) { break 2; }
$t81 = __loadI328U($l2);
$l17 = $t81;
$t82 = !__ltu64($l17, $l6);
if ($t82) { break 8; }
$t83 = __loadI328U((($l2 + 1) & 0xFFFFFFFF));
$l16 = $t83;
$t84 = !__ltu64($l16, $l6);
if ($t84) { break 7; }
$t85 = __loadI328U((($l2 + 2) & 0xFFFFFFFF));
$l12 = $t85;
$t86 = !__ltu64($l12, $l6);
if ($t86) { break 6; }
$t87 = __loadI328U((($l2 + 3) & 0xFFFFFFFF));
$l15 = $t87;
$t88 = !__ltu64($l15, $l6);
if ($t88) { break 5; }
do {
$t89 = __loadI32((($l7 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t89;
$t90 = __loadI32((($l7 + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t90;
$t91 = __loadI32((($l7 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t91;
$t92 = __loadI32((($l7 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t92;
$t93 = (((($l16 | $l17) | $l12) | $l15) <= 63);
if ($t93) { break 1; }
$t94 = __loadI64($l4 + 680);
$t95 = (((int)(($t94 === 0))) === 0);
if ($t95) { break 4; }
break 5;
} while (false);
$t96 = (($l16 << (12 & 31)) & 0xFFFFFFFF) | (($l17 << (18 & 31)) & 0xFFFFFFFF);
$l17 = ($l12 << (6 & 31)) & 0xFFFFFFFF;
$l16 = $t96 | $l17;
F228::run(($l4 + 200) & 0xFFFFFFFF, $l16 >> (16 & 31));
F228::run(($l4 + 200) & 0xFFFFFFFF, $l16 >> (8 & 31));
F228::run(($l4 + 200) & 0xFFFFFFFF, $l15 | $l17);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = $l10;
continue 1;
}
} while (false);
$t97 = __loadI64($l4 + 680);
$t98 = ($t97 === 0);
if ($t98) { break 2; }
} while (false);
F85::run($l7);
} while (false);
$l6 = (__ltu64($l5, $l11)) ? $l11 : $l5;
$l2 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = $l2;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l18 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t99 = ($l6 === $l5);
if ($t99) { break 2; }
$t100 = __loadI328U($l2);
$l17 = $t100;
$l7 = ($l17 + 4294967287) & 0xFFFFFFFF;
$t101 = ($l7 > 23);
if ($t101) { break 3; }
$t102 = ((((1 << ($l7 & 31)) & 0xFFFFFFFF) & 8388627) === 0);
if ($t102) { break 3; }
$l5 = __add64($l5, 1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t103 = __loadI64($l4 + 216);
$l6 = $t103;
$t104 = __loadI64($l4 + 208);
$l5 = $t104;
$t105 = __loadI32($l4 + 204);
$l2 = $t105;
$t106 = __loadI32($l4 + 200);
$l7 = $t106;
$t107 = __loadI64($l4 + 656);
$t108 = ($t107 >= 1);
if ($t108) { break 10; }
break 11;
} while (false);
do {
$t109 = ($l17 !== 61);
if ($t109) { break 1; }
$l5 = __add64($l5, 1);
$l16 = 1;
continue 2;
} while (false);
break;
}
do {
do {
do {
$t110 = (($l16 & 1) === 0);
if ($t110) { break 1; }
$l5 = 34;
$l2 = 1056887;
$t111 = __loadI64($l4 + 216);
$t112 = (((int)(($t111 === 0))) === 0);
if ($t112) { break 2; }
break 13;
} while (false);
$t113 = F1197::run($l17);
$l2 = $t113;
$t114 = (__s32($l2) > __s32(4294967295));
if ($t114) { break 2; }
$l5 = 24;
$l2 = 1053633;
$t115 = __loadI64($l4 + 216);
$t116 = ($t115 === 0);
if ($t116) { break 12; }
} while (false);
$t117 = __loadI6432U($l4 + 200);
F85::run($t117);
break 11;
} while (false);
$l5 = __add64($l5, 1);
$l12 = $l2 | (($l12 << (6 & 31)) & 0xFFFFFFFF);
$l2 = ($l15 + 6) & 0xFFFFFFFF;
$t118 = ($l2 < 8);
if ($t118) { continue 1; }
$l2 = ($l15 + 4294967294) & 0xFFFFFFFF;
F228::run(($l4 + 200) & 0xFFFFFFFF, $l12 >> ($l2 & 31));
continue 1;
}
} while (false);
F48::run(1922764697, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1922764697, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1922764697, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1922764697, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t119 = F1197::run($l2);
$l7 = $t119;
$t120 = F74::run(($l4 + 664) & 0xFFFFFFFF, 4, 3845529395);
__storeI32($t120, ((__s32($l7) < __s32(0))) ? 64 : $l7);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F64::run(($l4 + 640) & 0xFFFFFFFF);
} while (false);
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
$t121 = F63::run(1219800, ($l4 + 544) & 0xFFFFFFFF);
$t122 = $t121;
if ($t122 === 0) { break 1; } elseif ($t122 === 1) { break 2; } elseif ($t122 === 2) { break 2; } elseif ($t122 === 3) { break 3; } elseif ($t122 === 4) { break 3; } elseif ($t122 === 5) { break 4; } elseif ($t122 === 6) { break 6; } elseif ($t122 === 7) { break 8; } elseif ($t122 === 8) { break 7; } elseif ($t122 === 9) { break 9; } elseif ($t122 === 10) { break 10; } elseif ($t122 === 11) { break 11; } elseif ($t122 === 12) { break 12; } elseif ($t122 === 13) { break 13; } elseif ($t122 === 14) { break 14; } else { break 15; }
} while (false);
$l2 = (($l5 === 0)) ? 1298368 : $l7;
F1198::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
$t123 = __loadI328U($l4 + 200);
$t124 = $t123;
if ($t124) { break 4; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
break 19;
} while (false);
$l2 = (($l5 === 0)) ? 1298368 : $l7;
F1199::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
$t125 = __loadI328U($l4 + 200);
$t126 = $t125;
if ($t126) { break 3; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
break 18;
} while (false);
$l2 = (($l5 === 0)) ? 1298368 : $l7;
F1200::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
$t127 = __loadI328U($l4 + 200);
$t128 = $t127;
if ($t128) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
break 17;
} while (false);
$l2 = (($l5 === 0)) ? 1298368 : $l7;
F1201::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
$t129 = __loadI328U($l4 + 200);
$t130 = $t129;
if ($t130) { break 1; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
break 16;
} while (false);
$t131 = __loadI64($l4 + 216);
$l10 = $t131;
$t132 = __loadI32($l4 + 212);
$l17 = $t132;
$t133 = __loadI32($l4 + 208);
$l16 = $t133;
$t134 = __loadI64($l4 + 224);
$l11 = $t134;
__storeI64($l4 + 488, $l11);
__storeI64($l4 + 480, $l10);
__storeI32($l4 + 476, $l17);
__storeI32($l4 + 472, $l16);
do {
do {
$t135 = F1202::run($l2, $l5);
$t136 = (($t135 & 1) === 0);
if ($t136) { break 1; }
do {
$t137 = ($l11 < 1);
if ($t137) { break 1; }
F64::run(($l4 + 472) & 0xFFFFFFFF);
} while (false);
F1203::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
$l2 = ($l4 + 208) & 0xFFFFFFFF;
$t138 = __loadI328U($l4 + 200);
$t139 = $t138;
if ($t139) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, $l2, 96);
break 17;
} while (false);
do {
$t140 = ($l6 === 0);
if ($t140) { break 1; }
F85::run($l7);
} while (false);
do {
$t141 = __loadI64($l4 + 560);
$t142 = ($t141 < 1);
if ($t142) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
$t143 = __loadI64($l4 + 488);
__storeI64($l9 + 16, $t143);
$t144 = __loadI64($l4 + 480);
__storeI64($l9 + 8, $t144);
$t145 = __loadI64($l4 + 472);
__storeI64($l9, $t145);
break 18;
} while (false);
$t146 = __loadI64($l2 + 16);
__storeI64($l9 + 16, $t146);
$t147 = __loadI64($l2 + 8);
__storeI64($l9 + 8, $t147);
$t148 = __loadI64($l2);
__storeI64($l9, $t148);
do {
$t149 = ($l6 === 0);
if ($t149) { break 1; }
F85::run($l7);
} while (false);
$l2 = 1;
$t150 = __loadI64($l4 + 560);
$t151 = ($t150 < 1);
if ($t151) { break 18; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
break 18;
} while (false);
$t152 = __loadI64($l4 + 560);
$t153 = ($t152 < 1);
if ($t153) { break 13; }
break 12;
} while (false);
$t154 = __loadI64($l4 + 560);
$t155 = ($t154 < 1);
if ($t155) { break 10; }
break 9;
} while (false);
$t156 = __loadI64($l4 + 560);
$t157 = ($t156 >= 1);
if ($t157) { break 10; }
break 11;
} while (false);
$t158 = __loadI64($l4 + 560);
$t159 = ($t158 >= 1);
if ($t159) { break 7; }
break 8;
} while (false);
$t160 = __loadI64($l4 + 560);
$t161 = ($t160 >= 1);
if ($t161) { break 6; }
break 7;
} while (false);
$t162 = __loadI64($l4 + 560);
$t163 = ($t162 >= 1);
if ($t163) { break 5; }
break 6;
} while (false);
$t164 = __loadI64($l4 + 560);
$t165 = ($t164 >= 1);
if ($t165) { break 4; }
break 5;
} while (false);
$t166 = __loadI64($l4 + 560);
$t167 = ($t166 >= 1);
if ($t167) { break 3; }
break 4;
} while (false);
$t168 = __loadI64($l4 + 560);
$t169 = ($t168 >= 1);
if ($t169) { break 2; }
break 3;
} while (false);
do {
$l17 = (($l5 === 0)) ? 1298368 : $l7;
$t170 = F1202::run($l17, $l5);
$t171 = (($t170 & 1) === 0);
if ($t171) { break 1; }
do {
$t172 = __loadI64($l4 + 560);
$t173 = ($t172 < 1);
if ($t173) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
F1203::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l17, $l5, $l3);
$l2 = ($l4 + 208) & 0xFFFFFFFF;
do {
$t174 = __loadI328U($l4 + 200);
$t175 = $t174;
if ($t175) { break 1; }
__copy($__bloodpdfEngineM, $l8, $l2, 96);
do {
$t176 = ($l6 === 0);
if ($t176) { break 1; }
F85::run($l7);
} while (false);
$l2 = 0;
__storeI328($l9, 0);
break 10;
} while (false);
$t177 = __loadI64($l2 + 16);
__storeI64($l9 + 16, $t177);
$t178 = __loadI64($l2 + 8);
__storeI64($l9 + 8, $t178);
$t179 = __loadI64($l2);
__storeI64($l9, $t179);
$l2 = 1;
$t180 = ($l6 === 0);
if ($t180) { break 9; }
F85::run($l7);
break 9;
} while (false);
__storeI328($l0 + 8, 3);
$t181 = __loadI64($l4 + 544);
__storeI64($l8, $t181);
$t182 = __loadI64($l4 + 552);
__storeI64($l8 + 8, $t182);
$t183 = __loadI64($l4 + 560);
__storeI64($l8 + 16, $t183);
__storeI64($l0 + 56, $l6);
__storeI64($l0 + 48, $l5);
__storeI32($l0 + 44, $l2);
__storeI32($l0 + 40, $l7);
$l2 = 0;
break 8;
} while (false);
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 32, $l6);
__storeI64($l0 + 24, $l5);
__storeI32($l0 + 20, $l2);
__storeI32($l0 + 16, $l7);
__storeI328($l0 + 8, 2);
$l2 = 0;
break 6;
} while (false);
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
F641::run(($l4 + 8) & 0xFFFFFFFF, (($l5 === 0)) ? 1298368 : $l7, $l5);
$t184 = __loadI32($l4 + 8);
$l2 = $t184;
$t185 = __loadI32($l4 + 12);
$l17 = $t185;
$t186 = __loadI64($l4 + 16);
$l5 = $t186;
$t187 = __loadI64($l4 + 24);
__storeI64($l0 + 32, $t187);
__storeI64($l0 + 24, $l5);
__storeI32($l0 + 20, $l17);
__storeI32($l0 + 16, $l2);
do {
$t188 = ($l6 === 0);
if ($t188) { break 1; }
F85::run($l7);
} while (false);
__storeI328($l9, 1);
$l2 = 0;
break 4;
} while (false);
do {
$t189 = ($l6 === 0);
if ($t189) { break 1; }
F85::run($l7);
} while (false);
do {
$t190 = __loadI64($l4 + 560);
$t191 = ($t190 < 1);
if ($t191) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
__storeI328($l9, 0);
__copy($__bloodpdfEngineM, $l8, ($l4 + 376) & 0xFFFFFFFF, 96);
break 3;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, $l5);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, $l2);
do {
$t192 = __loadI64($l4 + 560);
$t193 = ($t192 < 1);
if ($t193) { break 1; }
F64::run(($l4 + 544) & 0xFFFFFFFF);
} while (false);
$l2 = 1;
$t194 = __loadI64($l4 + 656);
$t195 = ($t194 < 1);
if ($t195) { break 2; }
F64::run(($l4 + 640) & 0xFFFFFFFF);
break 2;
} while (false);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 688) & 0xFFFFFFFF;
}
}
