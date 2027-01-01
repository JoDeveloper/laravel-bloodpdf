<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2230 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
$l12 = (int)(($l3 === 0));
$t0 = $l12;
if ($t0) { break 1; }
F78::run(($l7 + 160) & 0xFFFFFFFF, 0, 0, 0, 4, $l3, 0, 1055508785);
$t1 = __loadI32($l7 + 160);
$l10 = $t1;
$t2 = __loadI64($l7 + 176);
$l11 = $t2;
} while (false);
__storeI64($l7 + 344, $l11);
__storeI64($l7 + 336, 0);
__storeI32($l7 + 332, 0);
__storeI32($l7 + 328, $l10);
do {
$t3 = $l12;
if ($t3) { break 1; }
F78::run(($l7 + 136) & 0xFFFFFFFF, 0, 0, 0, 4, $l3, 0, 1055508785);
$t4 = __loadI32($l7 + 136);
$l9 = $t4;
$t5 = __loadI64($l7 + 152);
$l8 = $t5;
} while (false);
__storeI64($l7 + 320, $l8);
__storeI64($l7 + 312, 0);
__storeI32($l7 + 308, 0);
__storeI32($l7 + 304, $l9);
$l13 = ($l1 + 280) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t6 = ($l14 === $l3);
if ($t6) { break 1; }
do {
do {
$l15 = ($l2 + (__mul32((($l14 & 0xFFFFFFFF)), 192))) & 0xFFFFFFFF;
$t7 = __loadI328U($l15 + 188);
$t8 = ($t7 !== 1);
if ($t8) { break 1; }
$t9 = __loadI64((($l15 + 96) & 0xFFFFFFFF));
$l8 = $t9;
$t10 = ($l8 !== 0);
if ($t10) { break 2; }
} while (false);
do {
do {
$t11 = __loadI64((($l15 + 80) & 0xFFFFFFFF));
$l8 = $t11;
$t12 = __loadI64((($l15 + 72) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$l11 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t12;
$t13 = ($l11 === 0);
if ($t13) { break 1; }
__storeI64($l7 + 648, $l11);
__storeI32($l7 + 644, 0);
$l10 = (int)(($l8 === 0));
__storeI64($l7 + 656, ($l10) ? 0 : -5764607523034234880);
$t14 = __loadI32($l15 + 64);
__storeI32($l7 + 640, ($l9) ? (($l15 + 64) & 0xFFFFFFFF) : $t14);
$t15 = $l10;
if ($t15) { break 2; }
F73::run(($l7 + 640) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t16 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
$l8 = $t16;
$t17 = __loadI64((($l15 + 48) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$l11 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t17;
$t18 = ($l11 === 0);
if ($t18) { break 1; }
__storeI64($l7 + 648, $l11);
__storeI32($l7 + 644, 0);
$l10 = (int)(($l8 === 0));
__storeI64($l7 + 656, ($l10) ? 0 : -5764607523034234880);
$t19 = __loadI32($l15 + 40);
__storeI32($l7 + 640, ($l9) ? (($l15 + 40) & 0xFFFFFFFF) : $t19);
$t20 = $l10;
if ($t20) { break 2; }
F73::run(($l7 + 640) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 656, 0);
__storeI64($l7 + 648, 9);
__storeI32($l7 + 644, 0);
__storeI32($l7 + 640, 1060198);
} while (false);
$t21 = __loadI64($l7 + 656);
__storeI64($l7 + 464, $t21);
$t22 = __loadI64($l7 + 648);
__storeI64($l7 + 456, $t22);
$t23 = __loadI64($l7 + 640);
__storeI64($l7 + 448, $t23);
__storeI64($l7 + 424, 0);
__storeI64($l7 + 432, 0);
__storeI64($l7 + 440, 0);
F98::run(($l7 + 424) & 0xFFFFFFFF, 1091458, 41);
F1754::run(($l7 + 424) & 0xFFFFFFFF, ($l7 + 640) & 0xFFFFFFFF);
$t24 = __loadI32($l7 + 448);
$t25 = __loadI64($l7 + 464);
$l8 = $t25;
$l9 = (int)(($l8 < -6917529027641081856));
$l12 = ($l9) ? (($l7 + 448) & 0xFFFFFFFF) : $t24;
do {
do {
$t26 = __loadI64($l7 + 456);
$l11 = ($l9) ? ((__shru64($l8, 56)) & 31) : $t26;
$t27 = ($l11 === 12);
if ($t27) { break 1; }
$l10 = 1;
$t28 = ($l11 !== 6);
if ($t28) { break 2; }
$t29 = F21::run($l12, 1055571, 6);
$t30 = $t29;
if ($t30) { break 2; }
$l9 = ($l7 + 424) & 0xFFFFFFFF;
$t31 = ($l8 < 1);
if ($t31) { break 5; }
F64::run(($l7 + 640) & 0xFFFFFFFF);
break 5;
} while (false);
$t32 = F21::run($l12, 1052497, 12);
$l10 = (int)(($t32 !== 0));
} while (false);
do {
$t33 = ($l8 < 1);
if ($t33) { break 1; }
F64::run(($l7 + 640) & 0xFFFFFFFF);
} while (false);
$l9 = ($l7 + 424) & 0xFFFFFFFF;
$t34 = ($l10 === 0);
if ($t34) { break 3; }
F98::run(($l7 + 424) & 0xFFFFFFFF, 1056847, 27);
break 3;
} while (false);
$t35 = __loadI328U($l1 + 865);
$l16 = $t35;
do {
do {
$t36 = __loadI64((($l15 + 56) & 0xFFFFFFFF));
$l11 = $t36;
$t37 = __loadI64((($l15 + 48) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l17 = ($l9) ? ((__shru64($l11, 56)) & 31) : $t37;
$t38 = ($l17 === 0);
if ($t38) { break 1; }
__storeI64($l7 + 920, $l17);
__storeI32($l7 + 916, 0);
$l10 = (int)(($l11 === 0));
__storeI64($l7 + 928, ($l10) ? 0 : -5764607523034234880);
$t39 = __loadI32($l15 + 40);
__storeI32($l7 + 912, ($l9) ? (($l15 + 40) & 0xFFFFFFFF) : $t39);
$t40 = $l10;
if ($t40) { break 2; }
F73::run(($l7 + 912) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l7 + 928, 0);
__storeI64($l7 + 920, 15);
__storeI32($l7 + 916, 0);
__storeI32($l7 + 912, 1051997);
} while (false);
$t41 = __loadI64($l7 + 928);
__storeI64($l7 + 656, $t41);
$t42 = __loadI64($l7 + 920);
__storeI64($l7 + 648, $t42);
$t43 = __loadI64($l7 + 912);
__storeI64($l7 + 640, $t43);
__storeI64($l7 + 592, 0);
__storeI64($l7 + 600, 0);
__storeI64($l7 + 608, 0);
F98::run(($l7 + 592) & 0xFFFFFFFF, 1093630, 9);
F665::run(($l7 + 592) & 0xFFFFFFFF, $l8);
$t44 = __loadI32($l7 + 592);
$l9 = $t44;
$t45 = __loadI64($l7 + 600);
$l11 = $t45;
$t46 = __loadI32($l15 + 88);
$t47 = F1077::run($l13, (($l11 === 0)) ? 1298368 : $l9, $l11, $t46, $l8, $l16);
$l12 = $t47;
do {
$t48 = __loadI64($l7 + 608);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
F85::run($l9);
} while (false);
$t50 = __loadI3216S($l15 + 14);
$l10 = $t50;
do {
do {
do {
$t51 = __loadI3216U($l15 + 12);
$l9 = $t51;
$t52 = ($l9 === 1000);
if ($t52) { break 1; }
$t53 = $l9;
if ($t53) { break 2; }
} while (false);
$l17 = __s32($l10);
$t54 = __loadI6416S($l15 + 20);
$l8 = $t54;
$l8 = (($l8 === 0)) ? $l17 : $l8;
$t55 = __loadI6416S($l15 + 30);
$l18 = $t55;
$t56 = __loadI6416S($l15 + 28);
$l19 = $t56;
$t57 = __loadI6416S($l15 + 26);
$l20 = $t57;
$t58 = __loadI6416S($l15 + 24);
$l21 = $t58;
$t59 = __loadI6416S($l15 + 16);
$l22 = $t59;
break 2;
} while (false);
$t60 = __loadI3216S($l15 + 16);
$l23 = __divs32((__mul32($t60, 1000)), $l9);
$l17 = __s32((__divs32((__mul32($l10, 1000)), $l9)));
$l8 = $l17;
do {
$t61 = __loadI3216S($l15 + 20);
$l10 = $t61;
$t62 = ($l10 === 0);
if ($t62) { break 1; }
$l8 = __s32((__divs32((__mul32($l10, 1000)), $l9)));
} while (false);
$l22 = __s32($l23);
$t63 = __loadI3216S($l15 + 30);
$l18 = __s32((__divs32((__mul32($t63, 1000)), $l9)));
$t64 = __loadI3216S($l15 + 28);
$l19 = __s32((__divs32((__mul32($t64, 1000)), $l9)));
$t65 = __loadI3216S($l15 + 26);
$l20 = __s32((__divs32((__mul32($t65, 1000)), $l9)));
$t66 = __loadI3216S($l15 + 24);
$l21 = __s32((__divs32((__mul32($t66, 1000)), $l9)));
} while (false);
$l11 = 0;
__storeI64($l7 + 400, 0);
__storeI64($l7 + 408, 0);
__storeI64($l7 + 416, 0);
$t67 = __loadI3216U($l15 + 32);
$l9 = $t67;
$t68 = __loadI32($l15 + 8);
$l10 = $t68;
F98::run(($l7 + 400) & 0xFFFFFFFF, 1092610, 35);
F1754::run(($l7 + 400) & 0xFFFFFFFF, ($l7 + 912) & 0xFFFFFFFF);
F1382::run(($l7 + 400) & 0xFFFFFFFF, 1245368, (($l10) ? $l10 : 32));
F98::run(($l7 + 400) & 0xFFFFFFFF, 1060496, 12);
F1977::run(($l7 + 400) & 0xFFFFFFFF, $l21, $l20, $l19, $l18);
F98::run(($l7 + 400) & 0xFFFFFFFF, 1092841, 15);
$t69 = __loadF64($l15);
F668::run(($l7 + 400) & 0xFFFFFFFF, $t69);
F2514::run(($l7 + 400) & 0xFFFFFFFF, 1244600, $l17);
F2514::run(($l7 + 400) & 0xFFFFFFFF, 1244240, $l22);
F2514::run(($l7 + 400) & 0xFFFFFFFF, 1244480, $l8);
F2514::run(($l7 + 400) & 0xFFFFFFFF, 1245488, __s16(((($l9) ? $l9 : 80)) & 65535));
F848::run(($l7 + 400) & 0xFFFFFFFF, 1244672, $l12);
F98::run(($l7 + 400) & 0xFFFFFFFF, 1068089, 3);
$t70 = F847::run($l13, ($l7 + 400) & 0xFFFFFFFF);
$l24 = $t70;
$t71 = __loadI32($l15 + 112);
$l9 = $t71;
$l10 = 0;
do {
$t72 = __loadI64($l15 + 120);
$l8 = $t72;
$l12 = (int)(($l8 === 0));
$t73 = $l12;
if ($t73) { break 1; }
F78::run(($l7 + 112) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 2365085623);
$t74 = __loadI32($l7 + 112);
$l10 = $t74;
$t75 = __loadI64($l7 + 128);
$l11 = $t75;
} while (false);
$l9 = ($l12) ? 1298368 : $l9;
__storeI64($l7 + 464, $l11);
__storeI64($l7 + 456, 0);
__storeI32($l7 + 452, 0);
__storeI32($l7 + 448, $l10);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t76 = ($l8 === 0);
if ($t76) { break 2; }
$t77 = __loadI32($l9);
$l10 = $t77;
$t78 = F74::run(($l7 + 448) & 0xFFFFFFFF, 4, 2365085623);
__storeI32($t78, $l10);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l17 = 1;
$t79 = __loadI64($l7 + 456);
$l11 = $t79;
$l18 = (__ltu64(1, $l11)) ? $l11 : 1;
$t80 = __loadI32($l7 + 448);
$l23 = $t80;
$l12 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t81 = ($l17 === $l18);
if ($t81) { break 1; }
$l9 = ($l23 + (((($l17 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t82 = __loadI3216U($l9 + 2);
$l25 = $t82;
$t83 = __loadI3216U($l9);
$l10 = $t83;
$l9 = $l12;
$l8 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t84 = (((int)(($l8 === 0))) === 0);
if ($t84) { break 1; }
$l8 = 0;
break 4;
} while (false);
$t85 = __loadI3216U($l9);
$t86 = ($t85 <= ($l10 & 65535));
if ($t86) { break 3; }
$t87 = __loadI32($l9);
__storeI32((($l9 + 4) & 0xFFFFFFFF), $t87);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t88 = __loadI64($l7 + 464);
$l17 = $t88;
F97::run(($l7 + 376) & 0xFFFFFFFF, __add64(($l11 << (3 & 63)), 256));
F98::run(($l7 + 376) & 0xFFFFFFFF, 1091409, 48);
F1754::run(($l7 + 376) & 0xFFFFFFFF, ($l7 + 912) & 0xFFFFFFFF);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1068018, 74);
F848::run(($l7 + 376) & 0xFFFFFFFF, 1244768, $l24);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1088432, 9);
do {
do {
$t89 = ($l11 === 0);
if ($t89) { break 1; }
F98::run(($l7 + 376) & 0xFFFFFFFF, 1060969, 5);
$l25 = ($l23 + 4) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t90 = !__ltu64($l8, $l11);
if ($t90) { break 1; }
$l9 = ((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l12 = ($l23 + $l9) & 0xFFFFFFFF;
$t91 = __loadI3216U($l12);
$l10 = $t91;
F665::run(($l7 + 376) & 0xFFFFFFFF, $l10 & 65535);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1061062, 2);
$t92 = __loadI6416U((($l12 + 2) & 0xFFFFFFFF));
F665::run(($l7 + 376) & 0xFFFFFFFF, $t92);
$l8 = __add64($l8, 1);
$l9 = ($l25 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t93 = ($l11 !== $l8);
if ($t93) { break 1; }
$l8 = $l11;
break 4;
} while (false);
do {
$l10 = (($l10 & 65535) + 1) & 0xFFFFFFFF;
$l12 = $l10 & 65535;
$t94 = ($l12 !== $l10);
if ($t94) { break 1; }
$t95 = __loadI3216U($l9);
$t96 = ($t95 !== $l12);
if ($t96) { break 4; }
F99::run(($l7 + 376) & 0xFFFFFFFF, 32);
$t97 = __loadI6416U((($l9 + 2) & 0xFFFFFFFF));
F665::run(($l7 + 376) & 0xFFFFFFFF, $t97);
$l8 = __add64($l8, 1);
$t98 = __loadI3216U($l9);
$l10 = $t98;
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F45::run(1367470009, 302);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t99 = ($l17 === 0);
if ($t99) { break 1; }
F85::run($l23);
} while (false);
F99::run(($l7 + 376) & 0xFFFFFFFF, 93);
break 4;
} while (false);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1093110, 2);
continue 1;
}
} while (false);
$t100 = ($l17 === 0);
if ($t100) { break 1; }
F85::run($l23);
} while (false);
F98::run(($l7 + 376) & 0xFFFFFFFF, 1067814, 26);
$t101 = F847::run($l13, ($l7 + 376) & 0xFFFFFFFF);
$l9 = $t101;
do {
do {
$t102 = __loadI64((($l15 + 176) & 0xFFFFFFFF));
$l8 = $t102;
$t103 = __loadI64((($l15 + 168) & 0xFFFFFFFF));
$t104 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t103) === 0);
if ($t104) { break 1; }
F977::run(($l7 + 448) & 0xFFFFFFFF, ($l15 + 160) & 0xFFFFFFFF);
break 2;
} while (false);
$t105 = __loadI32($l15 + 136);
$t106 = __loadI64($l15 + 144);
$l8 = $t106;
F663::run(($l7 + 88) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $t105, $l8, 1298368, 0);
__storeI32($l7 + 892, 0);
$t107 = __loadI64($l7 + 104);
$l8 = $t107;
__storeI64($l7 + 904, $l8);
$t108 = __loadI64($l7 + 96);
__storeI64($l7 + 896, $t108);
$t109 = __loadI32($l7 + 88);
__storeI32($l7 + 888, $t109);
F977::run(($l7 + 448) & 0xFFFFFFFF, ($l7 + 888) & 0xFFFFFFFF);
$t110 = ($l8 <= 0);
if ($t110) { break 1; }
F64::run(($l7 + 888) & 0xFFFFFFFF);
} while (false);
$t111 = __loadI32($l7 + 448);
$l12 = $t111;
$t112 = __loadI64($l7 + 456);
$l8 = $t112;
$t113 = F1077::run($l13, 1298368, 0, (($l8 === 0)) ? 1298368 : $l12, $l8, $l16);
$l10 = $t113;
do {
$t114 = __loadI64($l7 + 464);
$t115 = ($t114 === 0);
if ($t115) { break 1; }
F85::run($l12);
} while (false);
__storeI64($l7 + 368, 0);
__storeI64($l7 + 360, 0);
__storeI64($l7 + 352, 0);
F98::run(($l7 + 352) & 0xFFFFFFFF, 1091500, 41);
F1754::run(($l7 + 352) & 0xFFFFFFFF, ($l7 + 640) & 0xFFFFFFFF);
do {
$t116 = __loadI64($l7 + 656);
$t117 = ($t116 < 1);
if ($t117) { break 1; }
F64::run(($l7 + 640) & 0xFFFFFFFF);
} while (false);
F848::run(($l7 + 352) & 0xFFFFFFFF, 1245872, $l9);
F848::run(($l7 + 352) & 0xFFFFFFFF, 1246904, $l10);
$l9 = ($l7 + 352) & 0xFFFFFFFF;
break 4;
} while (false);
$l9 = ($l23 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l9 + 2, $l25);
__storeI3216($l9, $l10);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$l17 = __add64($l17, 1);
continue 1;
}
} while (false);
$t118 = __loadI328U($l1 + 865);
$l23 = $t118;
$t119 = __loadI32($l1 + 408);
$l25 = $t119;
__storeI64($l1 + 408, 0);
$t120 = __loadI64($l1 + 416);
$l18 = $t120;
__storeI64($l1 + 416, 0);
$t121 = __loadI64($l1 + 424);
$l17 = $t121;
__storeI64($l1 + 424, 0);
$l8 = $l18;
$l9 = $l25;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t122 = ($l8 === 0);
if ($t122) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 448) & 0xFFFFFFFF, $l9, 40);
do {
$t123 = ($l17 !== 0);
if ($t123) { break 1; }
F2515::run(($l7 + 448) & 0xFFFFFFFF);
} while (false);
$t124 = __loadI32($l7 + 448);
$l10 = $t124;
$t125 = __loadI64($l7 + 456);
$l11 = $t125;
F2484::run(($l7 + 640) & 0xFFFFFFFF, $l13, (($l11 === 0)) ? 1298368 : $l10, $l11, $l23);
$t126 = __loadI32($l7 + 484);
$l12 = $t126;
$t127 = __loadI64($l7 + 464);
F2516::run($l10, $l11, $t127);
F1893::run($l13, $l12, ($l7 + 640) & 0xFFFFFFFF);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
$t128 = __loadI64(0 + 1298136);
$l8 = $t128;
$l11 = $l8 & 4294967295;
__storeI64(0 + 1298136, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l8 & -4294967296));
F2517::run($l25, ($l25) ? ((($l17 === 0)) ? $l18 : 0) : $l18, $l17);
__storeI6432(0 + 1298136, $l8);
F1078::run($l1);
$t129 = __loadI64($l7 + 336);
$l8 = $t129;
$t130 = __loadI64($l1 + 200);
$l17 = $t130;
F97::run(($l7 + 280) & 0xFFFFFFFF, __add64(((__add64($l8, $l17)) << (4 & 63)), 16));
F98::run(($l7 + 280) & 0xFFFFFFFF, 1068439, 2);
$t131 = __loadI32($l7 + 304);
$l10 = $t131;
$t132 = __loadI32($l7 + 328);
$l12 = $t132;
$t133 = __loadI64($l7 + 312);
$l11 = $t133;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t134 = ($l8 !== 0);
if ($t134) { break 1; }
$t135 = __loadI32($l1 + 192);
$l9 = $t135;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t136 = ($l17 === $l8);
if ($t136) { break 4; }
$t137 = __loadI32($l9);
F1772::run(($l7 + 280) & 0xFFFFFFFF, 1246256, $l8, $t137);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t138 = ($l11 === 0);
if ($t138) { break 3; }
$t139 = __loadI6432U((($l12 + $l9) & 0xFFFFFFFF));
$t140 = __loadI32((($l10 + $l9) & 0xFFFFFFFF));
F1772::run(($l7 + 280) & 0xFFFFFFFF, 1244816, $t139, $t140);
$l8 = __add64($l8, -1);
$l11 = __add64($l11, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F98::run(($l7 + 280) & 0xFFFFFFFF, 1068089, 3);
$t141 = __loadI32($l1 + 852);
F1893::run($l13, $t141, ($l7 + 280) & 0xFFFFFFFF);
$t142 = __loadI64($l4 + 8);
$l26 = $t142;
$l25 = 0;
$l23 = 0;
$t143 = __loadI328U($l1 + 560);
$t144 = (((($t143 + 4294967295) & 0xFFFFFFFF) & 255) > 5);
if ($t144) { break 2; }
$l8 = __add64($l26, 1);
$t145 = __loadI32($l4);
$l9 = ($t145 + 89) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l8 = __add64($l8, -1);
$t146 = (((int)(($l8 === 0))) === 0);
if ($t146) { break 1; }
$l23 = 0;
break 4;
} while (false);
$t147 = __loadI328U($l9);
$l10 = $t147;
$l9 = ($l9 + 96) & 0xFFFFFFFF;
$t148 = ($l10 !== 2);
if ($t148) { continue 1; }
break;
}
$t149 = __loadI328U($l1 + 865);
$l15 = $t149;
F2125::run(($l7 + 912) & 0xFFFFFFFF, 1247216);
F1753::run(($l7 + 888) & 0xFFFFFFFF, 1245176);
F825::run(($l7 + 864) & 0xFFFFFFFF, 63190, 65536, 54061);
F97::run(($l7 + 840) & 0xFFFFFFFF, 48);
$l27 = 0;
$l19 = -1;
$l28 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t150 = ($l27 === 2);
if ($t150) { break 1; }
$l29 = 0;
$l22 = 1;
$l3 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t151 = ($l29 === 2);
if ($t151) { break 3; }
$l20 = 0;
$l21 = 1;
$l14 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t152 = ($l20 === 2);
if ($t152) { break 2; }
$l8 = 2;
$l11 = $l28;
$l17 = $l22;
$l18 = $l21;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t153 = ($l8 === 0);
if ($t153) { break 2; }
$l30 = __u64tof($l18);
$l31 = __u64tof($l11);
$l32 = __u64tof($l17);
$t154 = F1838::run(($l30 * (0.1430804)) + (($l31 * (0.4360747)) + ($l32 * (0.3850649))));
$l9 = $t154;
$t155 = F74::run(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t155, $l9);
$t156 = F1838::run(($l30 * (0.0606169)) + (($l31 * (0.2225045)) + ($l32 * (0.7168786))));
$l9 = $t156;
$t157 = F74::run(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t157, $l9);
$t158 = F1838::run(($l30 * (0.7141733)) + (($l31 * (0.0139322)) + ($l32 * (0.0971045))));
$l9 = $t158;
$t159 = F74::run(($l7 + 840) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t159, $l9);
$l8 = __add64($l8, -1);
$l11 = __add64($l11, $l19);
$l17 = __add64($l17, $l3);
$l18 = __add64($l18, $l14);
continue 1;
}
} while (false);
$l14 = __add64($l14, 1);
$l21 = __add64($l21, -1);
$l20 = __add64($l20, 1);
continue 1;
}
} while (false);
$l3 = __add64($l3, 1);
$l22 = __add64($l22, -1);
$l29 = __add64($l29, 1);
continue 1;
}
} while (false);
$t160 = __loadI32($l7 + 840);
$l9 = $t160;
$t161 = __loadI64($l7 + 848);
$l8 = $t161;
F2477::run(($l7 + 816) & 0xFFFFFFFF, 4, 3, (($l8 === 0)) ? 1298368 : $l9, $l8);
do {
$t162 = __loadI64($l7 + 856);
$t163 = ($t162 === 0);
if ($t163) { break 1; }
F85::run($l9);
} while (false);
F97::run(($l7 + 792) & 0xFFFFFFFF, 32);
$l18 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t164 = ($l18 === 2);
if ($t164) { break 1; }
$l23 = ((($l18 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t165 = ($l17 === 2);
if ($t165) { break 3; }
$l11 = $l17 | $l18;
$l12 = ((($l17 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t166 = ($l8 === 2);
if ($t166) { break 2; }
$t167 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
$l9 = $t167;
do {
do {
$t168 = (($l11 | $l8) === 0);
if ($t168) { break 1; }
__storeI328($l9, $l23);
$t169 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t169, $l12);
$l10 = ((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
$l9 = 0;
break 2;
} while (false);
$l10 = 0;
__storeI328($l9, 0);
$t170 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t170, 0);
$l9 = 255;
} while (false);
$t171 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t171, $l10);
$t172 = F74::run(($l7 + 792) & 0xFFFFFFFF, 1, 1838527445);
__storeI328($t172, $l9);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$l17 = __add64($l17, 1);
continue 1;
}
} while (false);
$t173 = __loadI32($l7 + 792);
$l9 = $t173;
$t174 = __loadI64($l7 + 800);
$l8 = $t174;
F2477::run(($l7 + 768) & 0xFFFFFFFF, 3, 4, (($l8 === 0)) ? 1298368 : $l9, $l8);
do {
$t175 = __loadI64($l7 + 808);
$t176 = ($t175 === 0);
if ($t176) { break 1; }
F85::run($l9);
} while (false);
__storeI64($l7 + 760, 0);
F2477::run(($l7 + 736) & 0xFFFFFFFF, 3, 1, ($l7 + 760) & 0xFFFFFFFF, 8);
$t177 = __loadI64($l7 + 920);
$l11 = $t177;
$l17 = __add64(((__add64($l11, 3)) & 562949953421308), 204);
$t178 = __loadI64($l7 + 896);
$l18 = $t178;
$l14 = __add64($l17, ((__add64($l18, 3)) & 562949953421308));
$t179 = __loadI64($l7 + 872);
$l3 = $t179;
$l19 = __add64($l14, ((__add64($l3, 3)) & 562949953421308));
$t180 = __loadI64($l7 + 824);
$l20 = $t180;
$l21 = __add64($l19, ((__add64($l20, 3)) & 562949953421308));
$t181 = __loadI64($l7 + 776);
$l22 = $t181;
$l28 = __add64($l21, ((__add64($l22, 3)) & 562949953421308));
$t182 = __loadI64($l7 + 744);
$l29 = $t182;
$l8 = __add64($l28, ((__add64($l29, 3)) & 562949953421308));
F97::run(($l7 + 712) & 0xFFFFFFFF, $l8);
F260::run(($l7 + 712) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF));
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
F655::run(($l7 + 712) & 0xFFFFFFFF, 4098);
F98::run(($l7 + 712) & 0xFFFFFFFF, 1053237, 4);
F98::run(($l7 + 712) & 0xFFFFFFFF, 1061234, 4);
F98::run(($l7 + 712) & 0xFFFFFFFF, 1093113, 4);
F657::run(($l7 + 712) & 0xFFFFFFFF, 58375);
F657::run(($l7 + 712) & 0xFFFFFFFF, 256);
F657::run(($l7 + 712) & 0xFFFFFFFF, 256);
F657::run(($l7 + 712) & 0xFFFFFFFF, 0);
F657::run(($l7 + 712) & 0xFFFFFFFF, 0);
F657::run(($l7 + 712) & 0xFFFFFFFF, 0);
F98::run(($l7 + 712) & 0xFFFFFFFF, 1054136, 4);
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
F655::run(($l7 + 712) & 0xFFFFFFFF, 3606446080);
F655::run(($l7 + 712) & 0xFFFFFFFF, 256);
F655::run(($l7 + 712) & 0xFFFFFFFF, 768802816);
F655::run(($l7 + 712) & 0xFFFFFFFF, 0);
$l8 = 44;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t183 = ($l8 === 0);
if ($t183) { break 2; }
F99::run(($l7 + 712) & 0xFFFFFFFF, 0);
$l8 = __add64($l8, -1);
continue 1;
}
} while (false);
F655::run(($l7 + 712) & 0xFFFFFFFF, 100663296);
__storeI64($l7 + 704, 7449355604741734704);
__storeI64($l7 + 696, 4697890137230831732);
__storeI64($l7 + 688, 7165352851372602211);
__storeI64($l7 + 680, $l28);
__storeI64($l7 + 672, $l21);
__storeI64($l7 + 664, $l19);
__storeI64($l7 + 656, $l14);
__storeI64($l7 + 648, $l17);
__storeI64($l7 + 640, 204);
__storeI64($l7 + 632, $l29);
__storeI64($l7 + 624, $l22);
__storeI64($l7 + 616, $l20);
__storeI64($l7 + 608, $l3);
__storeI64($l7 + 600, $l18);
__storeI64($l7 + 592, $l11);
$l9 = ($l7 + 592) & 0xFFFFFFFF;
$l10 = ($l7 + 640) & 0xFFFFFFFF;
$l12 = ($l7 + 688) & 0xFFFFFFFF;
$l8 = 6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t184 = ($l8 === 0);
if ($t184) { break 2; }
$t185 = __loadI32($l12);
F260::run(($l7 + 712) & 0xFFFFFFFF, $t185);
$t186 = __loadI32($l10);
F260::run(($l7 + 712) & 0xFFFFFFFF, $t186);
$t187 = __loadI32($l9);
F260::run(($l7 + 712) & 0xFFFFFFFF, $t187);
$l8 = __add64($l8, -1);
$l12 = ($l12 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t188 = __loadI64($l7 + 928);
__storeI64($l7 + 464, $t188);
$t189 = __loadI64($l7 + 920);
__storeI64($l7 + 456, $t189);
$t190 = __loadI64($l7 + 912);
__storeI64($l7 + 448, $t190);
$t191 = __loadI64($l7 + 888);
__storeI64($l7 + 472, $t191);
$t192 = __loadI64($l7 + 896);
__storeI64($l7 + 480, $t192);
$t193 = __loadI64($l7 + 904);
__storeI64($l7 + 488, $t193);
$t194 = __loadI64($l7 + 864);
__storeI64($l7 + 496, $t194);
$t195 = __loadI64($l7 + 872);
__storeI64($l7 + 504, $t195);
$t196 = __loadI64($l7 + 880);
__storeI64($l7 + 512, $t196);
$t197 = __loadI64($l7 + 832);
__storeI64($l7 + 536, $t197);
$t198 = __loadI64($l7 + 824);
__storeI64($l7 + 528, $t198);
$t199 = __loadI64($l7 + 816);
__storeI64($l7 + 520, $t199);
$t200 = __loadI64($l7 + 784);
__storeI64($l7 + 560, $t200);
$t201 = __loadI64($l7 + 776);
__storeI64($l7 + 552, $t201);
$t202 = __loadI64($l7 + 768);
__storeI64($l7 + 544, $t202);
$t203 = __loadI64($l7 + 752);
__storeI64($l7 + 584, $t203);
$t204 = __loadI64($l7 + 744);
__storeI64($l7 + 576, $t204);
$t205 = __loadI64($l7 + 736);
__storeI64($l7 + 568, $t205);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t206 = ($l8 === 6);
if ($t206) { break 1; }
$l9 = ((($l7 + 448) & 0xFFFFFFFF) + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t207 = __loadI32($l9);
$t208 = __loadI64((($l9 + 8) & 0xFFFFFFFF));
$l11 = $t208;
F214::run(($l7 + 712) & 0xFFFFFFFF, (($l11 === 0)) ? 1298368 : $t207, $l11);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t209 = __loadI328U($l7 + 720);
$t210 = (($t209 & 3) === 0);
if ($t210) { break 3; }
F99::run(($l7 + 712) & 0xFFFFFFFF, 0);
continue 1;
}
} while (false);
F2518::run(($l7 + 448) & 0xFFFFFFFF);
$t211 = __loadI64($l7 + 728);
$l11 = $t211;
$t212 = __loadI32($l7 + 712);
$l9 = $t212;
$t213 = __loadI64($l7 + 720);
$l8 = $t213;
F977::run(($l7 + 448) & 0xFFFFFFFF, 1244168);
$t214 = __loadI32($l7 + 448);
$l10 = $t214;
$t215 = __loadI64($l7 + 456);
$l17 = $t215;
$t216 = F1077::run($l13, (($l17 === 0)) ? 1298368 : $l10, $l17, (($l8 === 0)) ? 1298368 : $l9, $l8, $l15);
$l23 = $t216;
do {
$t217 = __loadI64($l7 + 464);
$t218 = ($t217 === 0);
if ($t218) { break 1; }
F85::run($l10);
} while (false);
do {
$t219 = ($l11 === 0);
if ($t219) { break 1; }
F85::run($l9);
} while (false);
F1078::run($l1);
break 8;
} while (false);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$l18 = __add64($l18, 1);
continue 1;
}
} while (false);
$l19 = __add64($l19, 1);
$l28 = __add64($l28, -1);
$l27 = __add64($l27, 1);
continue 1;
}
} while (false);
F48::run(527754392, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 0;
$l11 = 0;
do {
$l9 = (int)(($l26 === 0));
$t220 = $l9;
if ($t220) { break 1; }
F78::run(($l7 + 64) & 0xFFFFFFFF, 0, 0, 0, 4, $l26, 0, 1055508785);
$t221 = __loadI32($l7 + 64);
$l25 = $t221;
$t222 = __loadI64($l7 + 80);
$l11 = $t222;
} while (false);
__storeI64($l7 + 272, $l11);
__storeI64($l7 + 264, 0);
__storeI32($l7 + 260, 0);
__storeI32($l7 + 256, $l25);
$l10 = 0;
do {
$t223 = $l9;
if ($t223) { break 1; }
F78::run(($l7 + 40) & 0xFFFFFFFF, 0, 0, 0, 4, $l26, 0, 1055508785);
$t224 = __loadI32($l7 + 40);
$l10 = $t224;
$t225 = __loadI64($l7 + 56);
$l8 = $t225;
} while (false);
__storeI64($l7 + 248, $l8);
$l8 = 0;
__storeI64($l7 + 240, 0);
__storeI32($l7 + 236, 0);
__storeI32($l7 + 232, $l10);
do {
do {
do {
do {
do {
do {
$t226 = ($l9 === 0);
if ($t226) { break 1; }
$l9 = 1298368;
break 2;
} while (false);
F1078::run($l1);
$t227 = __loadI6432U($l1 + 480);
$l18 = __add64((__mul64($t227, 48)), 65536);
$l11 = $l26;
$t228 = __loadI32($l4);
$l9 = $t228;
$l12 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t229 = ($l11 === 0);
if ($t229) { break 2; }
F1909::run(($l7 + 24) & 0xFFFFFFFF, $l5, $l6, $l12);
$l10 = $l12;
do {
$t230 = __loadI64($l7 + 24);
$t231 = ($t230 !== 1);
if ($t231) { break 1; }
$t232 = __loadI64($l7 + 32);
$l17 = $t232;
$t233 = !__ltu64($l17, $l6);
if ($t233) { break 8; }
$l10 = ($l5 + (__mul32((($l17 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF;
} while (false);
$t234 = __loadI64($l10 + 32);
$t235 = __loadI64($l10 + 8);
$t236 = __loadI64($l10 + 56);
$l17 = __add64((__add64($t234, $t235)), ($t236 << (1 & 63)));
$l17 = __add64((__add64((__add64($l17, (__shru64($l17, 13)))), $l8)), 1024);
$t237 = __ltu64($l17, $l8);
if ($t237) { break 6; }
$l11 = __add64($l11, -1);
$l12 = ($l12 + 96) & 0xFFFFFFFF;
$l8 = $l17;
continue 1;
}
} while (false);
$l11 = __add64($l8, $l18);
$t238 = __ltu64($l11, $l8);
if ($t238) { break 3; }
do {
$t239 = __ltu64($l11, 262144);
if ($t239) { break 1; }
$t240 = __loadI64($l1 + 696);
$l8 = $t240;
$l11 = __add64($l8, $l11);
$t241 = __ltu64($l11, $l8);
if ($t241) { break 3; }
$l10 = ($l1 + 688) & 0xFFFFFFFF;
F97::run(($l7 + 936) & 0xFFFFFFFF, $l11);
$t242 = __loadI32($l1 + 688);
$l12 = $t242;
F214::run(($l7 + 936) & 0xFFFFFFFF, (($l8 === 0)) ? 1298368 : $l12, $l8);
do {
$t243 = __loadI64($l1 + 704);
$t244 = ($t243 === 0);
if ($t244) { break 1; }
F85::run($l12);
} while (false);
$t245 = __loadI64($l7 + 952);
__storeI64($l10 + 16, $t245);
$t246 = __loadI64($l7 + 944);
__storeI64($l10 + 8, $t246);
$t247 = __loadI64($l7 + 936);
__storeI64($l10, $t247);
} while (false);
$t248 = __loadI64($l4 + 16);
$t249 = ($t248 !== 0);
if ($t249) { break 1; }
__storeI64($l7 + 464, 0);
__storeI64($l7 + 456, $l26);
__storeI32($l7 + 452, 0);
__storeI32($l7 + 448, $l9);
F506::run(($l7 + 448) & 0xFFFFFFFF, $l26, $l26, 1055508785);
$t250 = __loadI32($l7 + 448);
$l9 = $t250;
$t251 = __loadI64($l7 + 456);
$l8 = $t251;
$t252 = __loadI64($l7 + 464);
__storeI64($l4 + 16, $t252);
__storeI64($l4 + 8, $l8);
__storeI32($l4 + 4, 0);
__storeI32($l4, $l9);
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t253 = ($l26 === 0);
if ($t253) { break 1; }
F1909::run(($l7 + 8) & 0xFFFFFFFF, $l5, $l6, $l9);
do {
$t254 = __loadI64($l7 + 8);
$t255 = ($t254 !== 1);
if ($t255) { break 1; }
$t256 = __loadI64($l7 + 16);
$l8 = $t256;
$t257 = __ltu64($l8, $l6);
if ($t257) { break 3; }
F48::run(527754392, 178);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t258 = __loadI32((($l9 + 72) & 0xFFFFFFFF));
$t259 = F2519::run($l1, $t258, $l9, $l23);
$l10 = $t259;
break 4;
} while (false);
$t260 = __loadI64($l7 + 264);
$l11 = $t260;
$t261 = __loadI64($l1 + 176);
$l17 = $t261;
F97::run(($l7 + 208) & 0xFFFFFFFF, __add64(((__add64($l11, $l17)) << (4 & 63)), 16));
F98::run(($l7 + 208) & 0xFFFFFFFF, 1068439, 2);
$l8 = 0;
$l9 = 0;
$t262 = __loadI32($l7 + 232);
$l10 = $t262;
$t263 = __loadI32($l7 + 256);
$l12 = $t263;
$t264 = __loadI64($l7 + 240);
$l18 = $t264;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t265 = ($l11 !== $l8);
if ($t265) { break 1; }
$t266 = __loadI32($l1 + 168);
$l9 = $t266;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t267 = ($l17 === $l8);
if ($t267) { break 4; }
$t268 = __loadI32($l9);
F1772::run(($l7 + 208) & 0xFFFFFFFF, 1245752, $l8, $t268);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
$t269 = ($l18 === $l8);
if ($t269) { break 4; }
$t270 = __loadI6432U((($l12 + $l9) & 0xFFFFFFFF));
$t271 = __loadI32((($l10 + $l9) & 0xFFFFFFFF));
F1772::run(($l7 + 208) & 0xFFFFFFFF, 1246616, $t270, $t271);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
F98::run(($l7 + 208) & 0xFFFFFFFF, 1068089, 3);
$t272 = __loadI32($l1 + 856);
F1893::run($l13, $t272, ($l7 + 208) & 0xFFFFFFFF);
F97::run(($l7 + 184) & 0xFFFFFFFF, 128);
$t273 = __loadI32($l1 + 852);
F848::run(($l7 + 184) & 0xFFFFFFFF, 1246232, $t273);
do {
$t274 = (($l17 | $l11) === 0);
if ($t274) { break 1; }
$t275 = __loadI32($l1 + 856);
F848::run(($l7 + 184) & 0xFFFFFFFF, 1244648, $t275);
} while (false);
$t276 = __loadI32($l1 + 96);
$t277 = __loadI64($l1 + 104);
$l8 = $t277;
F1996::run(($l7 + 184) & 0xFFFFFFFF, 1246352, 1245032, (($l8 === 0)) ? 1298368 : $t276, $l8);
$t278 = __loadI32($l1 + 120);
$t279 = __loadI64($l1 + 128);
$l8 = $t279;
F1996::run(($l7 + 184) & 0xFFFFFFFF, 1245224, 1245608, (($l8 === 0)) ? 1298368 : $t278, $l8);
$t280 = __loadI32($l1 + 144);
$t281 = __loadI64($l1 + 152);
$l8 = $t281;
F1996::run(($l7 + 184) & 0xFFFFFFFF, 1245128, 1245392, (($l8 === 0)) ? 1298368 : $t280, $l8);
F98::run(($l7 + 184) & 0xFFFFFFFF, 1068089, 3);
$t282 = __loadI32($l1 + 860);
F1893::run($l13, $t282, ($l7 + 184) & 0xFFFFFFFF);
F1078::run($l1);
F2150::run($l13);
__fill($__bloodpdfEngineM, $l13, 0, 72);
__storeI328($l1 + 866, 1);
__storeI64($l1 + 352, 1);
$t283 = __loadI64($l7 + 328);
__storeI64($l0, $t283);
$t284 = __loadI64($l7 + 336);
__storeI64($l0 + 8, $t284);
$t285 = __loadI64($l7 + 344);
__storeI64($l0 + 16, $t285);
$t286 = __loadI64($l7 + 304);
__storeI64($l0 + 24, $t286);
$t287 = __loadI64($l7 + 312);
__storeI64($l0 + 32, $t287);
$t288 = __loadI64($l7 + 320);
__storeI64($l0 + 40, $t288);
$t289 = __loadI64($l7 + 256);
__storeI64($l0 + 48, $t289);
$t290 = __loadI64($l7 + 264);
__storeI64($l0 + 56, $t290);
$t291 = __loadI64($l7 + 272);
__storeI64($l0 + 64, $t291);
$t292 = __loadI64($l7 + 248);
__storeI64($l0 + 88, $t292);
$t293 = __loadI64($l7 + 240);
__storeI64($l0 + 80, $t293);
$t294 = __loadI64($l7 + 232);
__storeI64($l0 + 72, $t294);
$__bloodpdfEngineG0 = ($l7 + 960) & 0xFFFFFFFF;
return;
} while (false);
$t295 = __loadI32((($l9 + 72) & 0xFFFFFFFF));
$t296 = F2519::run($l1, $t295, ($l5 + (__mul32((($l8 & 0xFFFFFFFF)), 136))) & 0xFFFFFFFF, $l23);
$l10 = $t296;
break 2;
} while (false);
F48::run(527754392, 232);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t297 = __loadI32((($l9 + 72) & 0xFFFFFFFF));
$l12 = $t297;
$t298 = F74::run(($l7 + 256) & 0xFFFFFFFF, 4, 1055508785);
__storeI32($t298, $l12);
$t299 = F74::run(($l7 + 232) & 0xFFFFFFFF, 4, 1055508785);
__storeI32($t299, $l10);
do {
$t300 = __loadI64((($l9 + 16) & 0xFFFFFFFF));
$t301 = ($t300 === 0);
if ($t301) { break 1; }
$t302 = __loadI6432U($l9);
F85::run($t302);
} while (false);
__storeI64($l9 + 16, 0);
__storeI64($l9 + 8, 0);
__storeI64($l9, 0);
$l10 = ($l9 + 24) & 0xFFFFFFFF;
do {
$t303 = __loadI64((($l9 + 40) & 0xFFFFFFFF));
$t304 = ($t303 === 0);
if ($t304) { break 1; }
$t305 = __loadI6432U($l10);
F85::run($t305);
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
$l26 = __add64($l26, -1);
$l9 = ($l9 + 96) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F45::run(1380567668, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(527754392, 156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(846810778, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(846810778, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = __add64($l14, 1);
F98::run($l9, 1068089, 3);
$t306 = F847::run($l13, $l9);
$l9 = $t306;
$t307 = __loadI32($l15 + 184);
$l10 = $t307;
$t308 = F74::run(($l7 + 328) & 0xFFFFFFFF, 4, 1055508785);
__storeI32($t308, $l10);
$t309 = F74::run(($l7 + 304) & 0xFFFFFFFF, 4, 1055508785);
__storeI32($t309, $l9);
F1078::run($l1);
continue 1;
}
}
}
