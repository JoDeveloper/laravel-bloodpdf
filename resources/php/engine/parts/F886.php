<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F886 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l5 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
__storeI64($l5 + 648, 0);
__storeI64($l5 + 640, 0);
__storeI64($l5 + 632, 0);
__storeI64($l5 + 608, 0);
__storeI64($l5 + 616, 0);
__storeI64($l5 + 624, 0);
__storeI64($l5 + 584, 0);
__storeI64($l5 + 592, 0);
__storeI64($l5 + 600, 0);
__storeI64($l5 + 560, 0);
__storeI64($l5 + 568, 0);
__storeI64($l5 + 576, 0);
__storeI64($l5 + 536, 0);
__storeI64($l5 + 544, 0);
__storeI64($l5 + 552, 0);
__storeI64($l5 + 528, 0);
__storeI64($l5 + 520, 0);
__storeI64($l5 + 512, 0);
__storeI64($l5 + 504, 0);
__storeI64($l5 + 496, 0);
__storeI64($l5 + 488, 0);
__storeI64($l5 + 480, 0);
__storeI328($l5 + 479, 0);
__storeI64($l5 + 448, 0);
__storeI64($l5 + 456, 0);
__storeI64($l5 + 464, 0);
__storeI64($l5 + 424, 0);
__storeI64($l5 + 432, 0);
__storeI64($l5 + 440, 0);
__storeI64($l5 + 400, 0);
__storeI64($l5 + 408, 0);
__storeI64($l5 + 416, 0);
__storeI64($l5 + 376, 0);
__storeI64($l5 + 384, 0);
__storeI64($l5 + 392, 0);
__storeI64($l5 + 368, 0);
__storeI64($l5 + 360, 0);
__storeI64($l5 + 352, 0);
__storeI64($l5 + 336, 0);
__storeI64($l5 + 344, 0);
__storeI64($l5 + 328, 0);
__storeI64($l5 + 320, 0);
F884::run(($l5 + 48) & 0xFFFFFFFF, $l1, $l2, 1);
do {
do {
$t0 = __loadI648U($l5 + 48);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l7 = $l2 | 2147483648;
$l6 = 0;
$l8 = 0;
break 2;
} while (false);
$l8 = 1;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t2 = $l8;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 2; }
} while (false);
F133::run(($l5 + 320) & 0xFFFFFFFF, $l7);
$l8 = 1;
continue 2;
} while (false);
do {
do {
$t3 = ($l6 === $l4);
if ($t3) { break 1; }
$t4 = __loadI32((($l3 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t4;
$l6 = __add64($l6, 1);
break 2;
} while (false);
F884::run(($l5 + 32) & 0xFFFFFFFF, $l1, $l2, 0);
do {
$t5 = __loadI648U($l5 + 32);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
F133::run(($l5 + 320) & 0xFFFFFFFF, $l2 | 3221225472);
} while (false);
$l9 = ($l1 + 1472) & 0xFFFFFFFF;
$l6 = 0;
$t7 = __loadI64($l5 + 328);
$l10 = $t7;
$l11 = ($l5 + 91) & 0xFFFFFFFF;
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
$t8 = ($l6 === $l10);
if ($t8) { break 1; }
$l4 = __add64($l6, 1);
$t9 = __loadI32($l5 + 320);
$t10 = __loadI32((($t9 + (((($l6 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t10;
$t11 = (__s32($l8) >= __s32(4294967295));
if ($t11) { break 2; }
F133::run(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 17;
} while (false);
do {
$t12 = __loadI64($l5 + 336);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI6432U($l5 + 320);
F85::run($t14);
} while (false);
F2434::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
do {
$t15 = __loadI64($l5 + 392);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadI6432U($l5 + 376);
F85::run($t17);
} while (false);
__storeI64($l5 + 240, 0);
__storeI64($l5 + 232, 0);
__storeI64($l5 + 224, 0);
$t18 = __loadI64($l5 + 464);
$l4 = $t18;
$t19 = __loadI64($l5 + 456);
$l10 = $t19;
$l6 = $l10;
$t20 = __loadI32($l5 + 448);
$l7 = $t20;
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l6 === 0);
if ($t21) { break 3; }
__copy($__bloodpdfEngineM, ($l5 + 184) & 0xFFFFFFFF, $l8, 40);
$l6 = __add64($l6, -1);
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2435::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 184) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t22 = __loadI64($l1 + 1624);
$l12 = $t22;
$l13 = $l8;
$t23 = !__ltu64($l13, $l12);
if ($t23) { break 2; }
$l6 = $l4;
do {
do {
$t24 = __loadI32($l1 + 1616);
$l2 = $t24;
$l7 = ($l2 + (__mul32($l8, 28))) & 0xFFFFFFFF;
$t25 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t26 = ($t25 + 4294967295) & 0xFFFFFFFF;
if ($t26 === 0) { break 2; } elseif ($t26 === 1) { break 1; } else { continue 17; }
} while (false);
F133::run(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 16;
} while (false);
F814::run(($l5 + 8) & 0xFFFFFFFF, $l9, $l8);
$t27 = __loadI64($l5 + 24);
$l14 = $t27;
__storeI64($l5 + 312, $l14);
$t28 = __loadI64($l5 + 16);
$l6 = $t28;
__storeI64($l5 + 304, $l6);
$t29 = __loadI32($l5 + 12);
__storeI32($l5 + 300, $t29);
$t30 = __loadI32($l5 + 8);
$l3 = $t30;
__storeI32($l5 + 296, $l3);
do {
$t31 = F1312::run(($l5 + 296) & 0xFFFFFFFF);
$t32 = (($t31 & 1) === 0);
if ($t32) { break 1; }
$l6 = $l4;
$t33 = ($l14 < 1);
if ($t33) { continue 16; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
$l6 = $l4;
continue 16;
} while (false);
$l15 = 0;
do {
$t34 = __loadI64($l1 + 1424);
$l16 = $t34;
$t35 = !__ltu64($l13, $l16);
if ($t35) { break 1; }
$t36 = __loadI32($l1 + 1416);
$t37 = __loadI32((($t36 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t37;
} while (false);
$t38 = __loadI64($l1 + 264);
$l13 = $t38;
$t39 = !__ltu64($l15, $l13);
if ($t39) { break 3; }
do {
$t40 = __loadI32($l1 + 256);
$l17 = $t40;
$l18 = ($l17 + (__mul32($l15, 3128))) & 0xFFFFFFFF;
$t41 = __loadI328U($l18 + 3035);
$l19 = $t41;
$t42 = ($l19 !== 20);
if ($t42) { break 1; }
$l6 = $l4;
$t43 = ($l14 < 1);
if ($t43) { continue 16; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
$l6 = $l4;
continue 16;
} while (false);
do {
do {
do {
$l20 = (int)(($l14 < -6917529027641081856));
$l6 = ($l20) ? ((__shru64($l14, 56)) & 31) : $l6;
$t44 = ($l6 !== 7);
if ($t44) { break 1; }
$t45 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1054473, 7);
$t46 = ($t45 === 0);
if ($t46) { break 2; }
$t47 = ($l19 === 17);
if ($t47) { break 2; }
$t48 = ($l19 + 4294967281) & 0xFFFFFFFF;
if ($t48 === 0) { break 11; } elseif ($t48 === 1) { break 9; } else { break 15; }
} while (false);
$t49 = ($l19 !== 17);
if ($t49) { break 2; }
} while (false);
do {
$t50 = ($l14 < 1);
if ($t50) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$t51 = F74::run(($l5 + 632) & 0xFFFFFFFF, 4, 2714198241);
__storeI32($t51, $l8);
$l6 = $l4;
continue 16;
} while (false);
$t52 = ($l6 === 8);
if ($t52) { break 5; }
$t53 = ($l19 === 16);
if ($t53) { break 6; }
$t54 = ($l6 === 3);
if ($t54) { break 4; }
break 7;
} while (false);
$t55 = __loadI64(0 + 1298136);
$l6 = $t55;
$l12 = $l6 & 4294967295;
__storeI64(0 + 1298136, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l6 & -4294967296));
F900::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
__storeI6432(0 + 1298136, $l6);
$t56 = __loadI64($l5 + 440);
$l4 = $t56;
$t57 = __loadI64($l5 + 432);
$l10 = $t57;
$l6 = $l10;
$t58 = __loadI32($l5 + 424);
$l7 = $t58;
$l8 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t59 = ($l6 === 0);
if ($t59) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 144) & 0xFFFFFFFF, $l8, 40);
$l6 = __add64($l6, -1);
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2435::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t60 = __loadI64(0 + 1298136);
$l6 = $t60;
$l12 = $l6 & 4294967295;
__storeI64(0 + 1298136, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l6 & -4294967296));
F900::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
__storeI6432(0 + 1298136, $l6);
$t61 = __loadI64($l5 + 416);
$l4 = $t61;
$t62 = __loadI64($l5 + 408);
$l10 = $t62;
$l6 = $l10;
$t63 = __loadI32($l5 + 400);
$l7 = $t63;
$l8 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l6 === 0);
if ($t64) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 104) & 0xFFFFFFFF, $l8, 40);
$l6 = __add64($l6, -1);
$l8 = ($l8 + 40) & 0xFFFFFFFF;
F2435::run(($l5 + 224) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t65 = __loadI64(0 + 1298136);
$l6 = $t65;
$l12 = $l6 & 4294967295;
__storeI64(0 + 1298136, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l6 & -4294967296));
F900::run($l7, ($l7) ? ((($l4 === 0)) ? $l10 : 0) : $l10, $l4);
__storeI6432(0 + 1298136, $l6);
$t66 = __loadI64($l5 + 608);
__storeI64($l0 + 24, $t66);
$t67 = __loadI64($l5 + 616);
__storeI64($l0 + 32, $t67);
$t68 = __loadI64($l5 + 624);
__storeI64($l0 + 40, $t68);
$t69 = __loadI64($l5 + 584);
__storeI64($l0 + 48, $t69);
$t70 = __loadI64($l5 + 592);
__storeI64($l0 + 56, $t70);
$t71 = __loadI64($l5 + 600);
__storeI64($l0 + 64, $t71);
$t72 = __loadI64($l5 + 560);
__storeI64($l0 + 72, $t72);
$t73 = __loadI64($l5 + 568);
__storeI64($l0 + 80, $t73);
$t74 = __loadI64($l5 + 576);
__storeI64($l0 + 88, $t74);
$t75 = __loadI64($l5 + 552);
__storeI64($l0 + 112, $t75);
$t76 = __loadI64($l5 + 544);
__storeI64($l0 + 104, $t76);
$t77 = __loadI64($l5 + 536);
__storeI64($l0 + 96, $t77);
$t78 = __loadI64($l5 + 512);
__storeI64($l0 + 120, $t78);
$t79 = __loadI64($l5 + 520);
__storeI64($l0 + 128, $t79);
$t80 = __loadI64($l5 + 528);
__storeI64($l0 + 136, $t80);
$t81 = __loadI64($l5 + 224);
__storeI64($l0 + 168, $t81);
$t82 = __loadI64($l5 + 232);
__storeI64($l0 + 176, $t82);
$t83 = __loadI64($l5 + 240);
__storeI64($l0 + 184, $t83);
$t84 = __loadI328U($l5 + 479);
$l8 = $t84;
$t85 = __loadI64($l5 + 368);
__storeI64($l0 + 208, $t85);
$t86 = __loadI64($l5 + 360);
__storeI64($l0 + 200, $t86);
$t87 = __loadI64($l5 + 352);
__storeI64($l0 + 192, $t87);
$t88 = __loadI64($l5 + 648);
__storeI64($l0 + 16, $t88);
$t89 = __loadI64($l5 + 640);
__storeI64($l0 + 8, $t89);
$t90 = __loadI64($l5 + 632);
__storeI64($l0, $t90);
$t91 = __loadI64($l5 + 504);
__storeI64($l0 + 160, $t91);
$t92 = __loadI64($l5 + 496);
__storeI64($l0 + 152, $t92);
$t93 = __loadI64($l5 + 488);
__storeI64($l0 + 144, $t93);
$t94 = __loadI64($l5 + 344);
__storeI64($l0 + 216, $t94);
__storeI328($l0 + 224, $l8);
$__bloodpdfEngineG0 = ($l5 + 656) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1357099120, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1357099120, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t95 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1055423, 3);
$t96 = ($t95 === 0);
if ($t96) { break 4; }
$t97 = ($l19 === 15);
if ($t97) { break 4; }
break 9;
} while (false);
$t98 = __loadI64((($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3));
$t99 = ($t98 === 8103505641675190115);
if ($t99) { break 1; }
$t100 = ($l19 !== 16);
if ($t100) { break 2; }
} while (false);
do {
$t101 = ($l14 < 1);
if ($t101) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l21 = ($l13 & 0xFFFFFFFF);
$t102 = __loadI328U($l18 + 3041);
$l22 = $t102;
$l23 = 0;
$t103 = __loadI64($l5 + 480);
$l13 = $t103;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t104 = __loadI32($l7);
$l7 = $t104;
$t105 = ($l7 === 4294967295);
if ($t105) { break 2; }
$l6 = $l7;
$t106 = !__ltu64($l6, $l12);
if ($t106) { break 5; }
$l3 = 0;
do {
$t107 = !__ltu64($l6, $l16);
if ($t107) { break 1; }
$t108 = __loadI32($l1 + 1416);
$t109 = __loadI32((($t108 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t109;
} while (false);
$t110 = ($l3 >= $l21);
if ($t110) { break 6; }
do {
$l19 = ($l2 + (__mul32($l7, 28))) & 0xFFFFFFFF;
$t111 = __loadI328U((($l19 + 26) & 0xFFFFFFFF));
$t112 = ($t111 !== 1);
if ($t112) { break 1; }
$l20 = ($l17 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
do {
$t113 = F486::run($l9, $l7, 1238792);
$t114 = $t113 & 1;
if ($t114) { break 1; }
$t115 = __loadI328U($l20 + 3035);
$t116 = ($t115 !== 15);
if ($t116) { break 2; }
} while (false);
$l23 = 1;
$l24 = 1;
do {
$t117 = (($l22 & 255) === 2);
if ($t117) { break 1; }
$t118 = __loadI328U($l20 + 3041);
$l24 = (int)(($t118 === 2));
} while (false);
F2436::run($l9, $l7, $l20, $l3, $l24, 1, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
} while (false);
$l7 = ($l19 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t119 = $l23 & 1;
if ($t119) { break 1; }
F2436::run($l9, $l8, $l18, $l15, (int)((($l22 & 255) === 2)), 0, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
} while (false);
$t120 = __loadI64($l5 + 480);
$l6 = $t120;
$l12 = __sub64($l6, $l13);
$t121 = __ltu64($l6, $l12);
if ($t121) { break 5; }
$l6 = $l4;
$t122 = ($l12 === 0);
if ($t122) { continue 9; }
$t123 = F74::run(($l5 + 488) & 0xFFFFFFFF, 24, 2714198241);
$l8 = $t123;
__storeI32($l8 + 16, $l15);
__storeI64($l8 + 8, $l12);
__storeI64($l8, $l13);
do {
$t124 = F895::run($l18);
$t125 = $t124 & 1;
if ($t125) { break 1; }
$t126 = F889::run($l18);
$l8 = $t126;
$t127 = (($l22 & 255) === 2);
if ($t127) { break 1; }
$l6 = $l4;
$t128 = (($l8 & 1) === 0);
if ($t128) { continue 10; }
} while (false);
__storeI328($l5 + 479, 1);
$l6 = $l4;
continue 9;
} while (false);
$t129 = ($l19 !== 15);
if ($t129) { break 5; }
} while (false);
do {
$t130 = ($l14 < 1);
if ($t130) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$t131 = __loadI328U($l18 + 3041);
F2436::run($l9, $l8, $l18, $l15, (int)(($t131 === 2)), 1, ($l5 + 480) & 0xFFFFFFFF, ($l5 + 512) & 0xFFFFFFFF, ($l5 + 608) & 0xFFFFFFFF, ($l5 + 584) & 0xFFFFFFFF, ($l5 + 560) & 0xFFFFFFFF, ($l5 + 536) & 0xFFFFFFFF, ($l5 + 479) & 0xFFFFFFFF);
$l6 = $l4;
continue 7;
} while (false);
F48::run(1357099120, 193);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1357099120, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1357099120, 283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t132 = ($l6 !== 5);
if ($t132) { break 1; }
$t133 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1059871, 5);
$l7 = (int)(($t133 === 0));
$l2 = 1;
break 2;
} while (false);
$l2 = 0;
$l7 = 0;
} while (false);
do {
do {
do {
do {
$t134 = F2437::run($l7, $l19, 11);
$t135 = (($t134 & 1) === 0);
if ($t135) { break 1; }
do {
$t136 = ($l14 < 1);
if ($t136) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$t137 = __loadI328U($l18 + 3041);
$l7 = (int)(($t137 === 2));
F2438::run(($l5 + 272) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
$t138 = __loadI64($l5 + 456);
$t139 = (((int)(($t138 === 0))) === 0);
if ($t139) { break 2; }
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 7);
$t140 = __loadI64($l5 + 272);
__storeI64($l5 + 64, $t140);
$t141 = __loadI64($l5 + 280);
__storeI64($l5 + 72, $t141);
$t142 = __loadI64($l5 + 288);
__storeI64($l5 + 80, $t142);
__storeI328($l5 + 101, $l7);
F2435::run(($l5 + 448) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 5;
} while (false);
$l7 = 0;
do {
$t143 = ($l2 === 0);
if ($t143) { break 1; }
$t144 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1050892, 5);
$l7 = (int)(($t144 === 0));
} while (false);
$t145 = F2437::run($l7, $l19, 12);
$t146 = (($t145 & 1) === 0);
if ($t146) { break 2; }
do {
$t147 = ($l14 < 1);
if ($t147) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
$t148 = __loadI328U($l18 + 3041);
$l7 = (int)(($t148 === 2));
F2438::run(($l5 + 248) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
$t149 = __loadI64($l5 + 408);
$t150 = (((int)(($t149 === 0))) === 0);
if ($t150) { break 3; }
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 9);
$t151 = __loadI64($l5 + 248);
__storeI64($l5 + 64, $t151);
$t152 = __loadI64($l5 + 256);
__storeI64($l5 + 72, $t152);
$t153 = __loadI64($l5 + 264);
__storeI64($l5 + 80, $t153);
__storeI328($l5 + 101, $l7);
F2435::run(($l5 + 400) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 4;
} while (false);
F2434::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 8);
$t154 = __loadI64($l5 + 272);
__storeI64($l5 + 64, $t154);
$t155 = __loadI64($l5 + 280);
__storeI64($l5 + 72, $t155);
$t156 = __loadI64($l5 + 288);
__storeI64($l5 + 80, $t156);
__storeI328($l5 + 101, $l7);
F2435::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 3;
} while (false);
$l7 = 0;
do {
$t157 = ($l2 === 0);
if ($t157) { break 1; }
$t158 = F21::run(($l20) ? (($l5 + 296) & 0xFFFFFFFF) : $l3, 1050011, 5);
$l7 = (int)(($t158 === 0));
} while (false);
do {
$t159 = ($l14 < 1);
if ($t159) { break 1; }
F64::run(($l5 + 296) & 0xFFFFFFFF);
} while (false);
do {
do {
$t160 = $l7;
if ($t160) { break 1; }
$t161 = __loadI328U($l18 + 3035);
$t162 = ($t161 !== 10);
if ($t162) { break 2; }
} while (false);
F2434::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
$t163 = __loadI328U($l18 + 3041);
$l7 = (int)(($t163 === 2));
F2438::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l8, $l7, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF);
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI328($l5 + 101, $l7);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 8);
F2435::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 3;
} while (false);
$l6 = $l4;
$t164 = __loadI328U($l18 + 3036);
$t165 = (($t164 & 6) === 2);
if ($t165) { continue 2; }
F133::run(($l5 + 376) & 0xFFFFFFFF, $l8);
$l6 = $l4;
continue 2;
} while (false);
F2434::run($l1, ($l5 + 376) & 0xFFFFFFFF, ($l5 + 344) & 0xFFFFFFFF, ($l5 + 352) & 0xFFFFFFFF, ($l5 + 424) & 0xFFFFFFFF);
__storeI328($l11, 0);
__storeI3216($l5 + 89, 0);
__storeI32($l5 + 96, $l15);
__storeI32($l5 + 92, $l8);
__storeI328($l5 + 88, 1);
__storeI328($l5 + 100, 8);
$t166 = __loadI64($l5 + 248);
__storeI64($l5 + 64, $t166);
$t167 = __loadI64($l5 + 256);
__storeI64($l5 + 72, $t167);
$t168 = __loadI64($l5 + 264);
__storeI64($l5 + 80, $t168);
__storeI328($l5 + 101, $l7);
F2435::run(($l5 + 424) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF);
$l6 = $l4;
continue 1;
}
} while (false);
$l8 = 0;
continue 1;
}
}
}
