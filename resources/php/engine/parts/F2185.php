<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2185 {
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
$l5 = ($__bloodpdfEngineG0 - 672) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F672::run(($l5 + 640) & 0xFFFFFFFF, $l1, $l2, 1232600);
$l6 = 0;
$l7 = 1097374;
do {
do {
do {
$t0 = __loadI328U($l5 + 640);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l5 + 664);
__storeI64($l5 + 632, $t2);
$t3 = __loadI64($l5 + 656);
__storeI64($l5 + 624, $t3);
$t4 = __loadI64($l5 + 648);
__storeI64($l5 + 616, $t4);
F65::run(($l5 + 152) & 0xFFFFFFFF, ($l5 + 616) & 0xFFFFFFFF);
$t5 = __loadI64($l5 + 168);
$l8 = $t5;
__storeI64($l5 + 608, $l8);
$t6 = __loadI64($l5 + 160);
$l9 = $t6;
__storeI64($l5 + 600, $l9);
$t7 = __loadI64($l5 + 152);
__storeI64($l5 + 592, $t7);
do {
$t8 = __loadI64($l5 + 632);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l5 + 616) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
do {
$t10 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) !== 0);
if ($t10) { break 1; }
$t11 = ($l8 < 1);
if ($t11) { break 3; }
F64::run(($l5 + 592) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t12 = __loadI328U($l4);
$t13 = $t12;
if ($t13) { break 1; }
$l11 = ($l5 + 544) & 0xFFFFFFFF;
$t14 = __loadI64($l1 + 152);
$l9 = $t14;
$l7 = 0;
$l6 = 26;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l9 === 0);
if ($t15) { break 2; }
do {
$t16 = __loadI32($l1 + 144);
$t17 = __loadI328U((($t16 + $l6) & 0xFFFFFFFF));
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
F672::run(($l5 + 536) & 0xFFFFFFFF, $l1, $l7, 1234936);
$t19 = __loadI328U($l5 + 536);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = __loadI64($l11 + 16);
__storeI64($l5 + 584, $t21);
$t22 = __loadI64($l11 + 8);
__storeI64($l5 + 576, $t22);
$t23 = __loadI64($l11);
__storeI64($l5 + 568, $t23);
F65::run(($l5 + 128) & 0xFFFFFFFF, ($l5 + 568) & 0xFFFFFFFF);
$t24 = __loadI64($l5 + 144);
$l10 = $t24;
$t25 = __loadI64($l5 + 136);
$l12 = $t25;
$t26 = __loadI32($l5 + 132);
$l13 = $t26;
$t27 = __loadI32($l5 + 128);
$l14 = $t27;
do {
$t28 = __loadI64($l5 + 584);
$t29 = ($t28 < 1);
if ($t29) { break 1; }
F64::run(($l5 + 568) & 0xFFFFFFFF);
} while (false);
__storeI32($l5 + 516, $l13);
__storeI32($l5 + 512, $l14);
__storeI64($l5 + 528, $l10);
__storeI64($l5 + 520, $l12);
do {
do {
$t30 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $l12) === 0);
if ($t30) { break 1; }
$t31 = F381::run($l3, ($l5 + 512) & 0xFFFFFFFF);
$t32 = (((int)((($t31 & 255) === 0))) === 0);
if ($t32) { break 2; }
F384::run($l3, $l14, $l13, $l12, $l10, $l7);
break 3;
} while (false);
$t33 = ($l10 < 1);
if ($t33) { break 2; }
F64::run(($l5 + 512) & 0xFFFFFFFF);
break 2;
} while (false);
$t34 = ($l10 < 1);
if ($t34) { break 1; }
F64::run(($l5 + 512) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l9, -1);
$l6 = ($l6 + 28) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l4, 1);
} while (false);
$l9 = 0;
__storeI64($l5 + 504, 0);
__storeI64($l5 + 496, 0);
__storeI64($l5 + 488, 0);
F977::run(($l5 + 464) & 0xFFFFFFFF, ($l5 + 592) & 0xFFFFFFFF);
do {
$t35 = ($l8 < 1);
if ($t35) { break 1; }
F64::run(($l5 + 592) & 0xFFFFFFFF);
} while (false);
$l14 = ($l5 + 392) & 0xFFFFFFFF;
$t36 = __loadI32($l5 + 464);
$l11 = $t36;
$t37 = __loadI64($l5 + 472);
$l10 = $t37;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = !__ltu64($l9, $l10);
if ($t38) { break 2; }
$l6 = ($l11 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t39 = ($l10 !== $l9);
if ($t39) { break 1; }
$l8 = $l10;
$l9 = $l8;
break 2;
} while (false);
$t40 = __loadI328U($l6);
$l7 = $t40;
$t41 = ($l7 === 32);
if ($t41) { break 2; }
$t42 = ($l7 === 9);
if ($t42) { break 2; }
$t43 = ($l7 === 10);
if ($t43) { break 2; }
$t44 = ($l7 === 13);
if ($t44) { break 2; }
$l8 = $l9;
} while (false);
$l12 = (__ltu64($l10, $l8)) ? $l8 : $l10;
$l13 = ($l8 & 0xFFFFFFFF);
$l7 = ($l11 + $l13) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t45 = ($l12 !== $l9);
if ($t45) { break 1; }
$l9 = $l10;
break 5;
} while (false);
$t46 = __loadI328U($l7);
$l6 = $t46;
$t47 = ($l6 === 32);
if ($t47) { break 4; }
$t48 = ($l6 === 9);
if ($t48) { break 4; }
$t49 = ($l6 === 10);
if ($t49) { break 4; }
$t50 = ($l6 === 13);
if ($t50) { break 4; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
$t51 = !__ltu64($l8, $l9);
if ($t51) { continue 1; }
do {
do {
$t52 = (((int)(($l10 === 0))) === 0);
if ($t52) { break 1; }
$l6 = 1298368;
break 2;
} while (false);
$l6 = ($l11 + $l13) & 0xFFFFFFFF;
} while (false);
F2283::run(($l5 + 280) & 0xFFFFFFFF, $l6, __sub64($l9, $l8));
do {
do {
$t53 = __loadI328U($l5 + 280);
$t54 = ($t53 === 0);
if ($t54) { break 1; }
$l8 = 0;
$l6 = 0;
$l7 = 1097374;
$l12 = 0;
break 2;
} while (false);
$t55 = __loadI64($l5 + 304);
$l12 = $t55;
$t56 = __loadI64($l5 + 296);
$l8 = $t56;
$t57 = __loadI32($l5 + 292);
$l6 = $t57;
$t58 = __loadI32($l5 + 288);
$l7 = $t58;
} while (false);
__storeI64($l5 + 448, $l8);
__storeI32($l5 + 444, $l6);
__storeI32($l5 + 440, $l7);
__storeI64($l5 + 456, $l12);
$t59 = F381::run($l3, ($l5 + 440) & 0xFFFFFFFF);
$l8 = $t59;
do {
$t60 = ($l12 < 1);
if ($t60) { break 1; }
F64::run(($l5 + 440) & 0xFFFFFFFF);
} while (false);
$t61 = (($l8 & 255) !== 1);
if ($t61) { continue 1; }
$l6 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
F672::run(($l5 + 384) & 0xFFFFFFFF, $l1, $l6, 1232576);
do {
do {
do {
$t62 = __loadI328U($l5 + 384);
$t63 = ($t62 === 0);
if ($t63) { break 1; }
$t64 = __loadI64($l14 + 16);
__storeI64($l5 + 432, $t64);
$t65 = __loadI64($l14 + 8);
__storeI64($l5 + 424, $t65);
$t66 = __loadI64($l14);
__storeI64($l5 + 416, $t66);
F65::run(($l5 + 104) & 0xFFFFFFFF, ($l5 + 416) & 0xFFFFFFFF);
$t67 = __loadI64($l5 + 120);
$l12 = $t67;
__storeI64($l5 + 352, $l12);
$t68 = __loadI64($l5 + 112);
$l8 = $t68;
__storeI64($l5 + 344, $l8);
$t69 = __loadI64($l5 + 104);
__storeI64($l5 + 336, $t69);
$l8 = (($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l8;
do {
$t70 = ($l12 < 1);
if ($t70) { break 1; }
F64::run(($l5 + 336) & 0xFFFFFFFF);
} while (false);
do {
$t71 = ($l8 === 0);
if ($t71) { break 1; }
F65::run(($l5 + 80) & 0xFFFFFFFF, ($l5 + 416) & 0xFFFFFFFF);
$t72 = __loadI64($l5 + 96);
$l12 = $t72;
$t73 = __loadI64($l5 + 88);
$l8 = $t73;
$t74 = __loadI32($l5 + 84);
$l6 = $t74;
$t75 = __loadI32($l5 + 80);
$l7 = $t75;
$t76 = __loadI64($l5 + 432);
$t77 = ($t76 < 1);
if ($t77) { break 4; }
$l13 = ($l5 + 416) & 0xFFFFFFFF;
break 3;
} while (false);
$t78 = __loadI64($l5 + 432);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l5 + 416) & 0xFFFFFFFF);
} while (false);
F815::run(($l5 + 56) & 0xFFFFFFFF, $l1, $l6);
__storeI32($l5 + 316, 0);
$t80 = __loadI64($l5 + 72);
__storeI64($l5 + 328, $t80);
$t81 = __loadI64($l5 + 64);
__storeI64($l5 + 320, $t81);
$t82 = __loadI32($l5 + 56);
__storeI32($l5 + 312, $t82);
F65::run(($l5 + 32) & 0xFFFFFFFF, ($l5 + 312) & 0xFFFFFFFF);
$t83 = __loadI64($l5 + 48);
$l12 = $t83;
$t84 = __loadI64($l5 + 40);
$l8 = $t84;
$t85 = __loadI32($l5 + 36);
$l6 = $t85;
$t86 = __loadI32($l5 + 32);
$l7 = $t86;
$t87 = __loadI64($l5 + 328);
$t88 = ($t87 < 1);
if ($t88) { break 2; }
$l13 = ($l5 + 312) & 0xFFFFFFFF;
} while (false);
F64::run($l13);
} while (false);
__storeI32($l5 + 360, $l7);
__storeI32($l5 + 364, $l6);
__storeI64($l5 + 368, $l8);
__storeI64($l5 + 376, $l12);
do {
do {
$t89 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l8) === 0);
if ($t89) { break 1; }
do {
$t90 = __loadI64($l5 + 496);
$t91 = ($t90 === 0);
if ($t91) { break 1; }
F228::run(($l5 + 488) & 0xFFFFFFFF, 32);
} while (false);
F189::run(($l5 + 488) & 0xFFFFFFFF, ($l5 + 360) & 0xFFFFFFFF);
$t92 = ($l12 < 1);
if ($t92) { continue 3; }
break 2;
} while (false);
$t93 = ($l12 < 1);
if ($t93) { continue 2; }
} while (false);
F64::run(($l5 + 360) & 0xFFFFFFFF);
continue 1;
}
} while (false);
do {
$t94 = __loadI64($l5 + 480);
$t95 = ($t94 === 0);
if ($t95) { break 1; }
F85::run($l11);
} while (false);
$t96 = __loadI32($l5 + 488);
$l11 = $t96;
$t97 = __loadI64($l5 + 496);
F235::run(($l5 + 280) & 0xFFFFFFFF, $l11, $t97);
do {
do {
$t98 = __loadI328U($l5 + 280);
$t99 = $t98;
if ($t99) { break 1; }
$t100 = __loadI64($l5 + 304);
$l9 = $t100;
$t101 = __loadI64($l5 + 296);
$l10 = $t101;
$t102 = __loadI32($l5 + 292);
$l6 = $t102;
$t103 = __loadI32($l5 + 288);
$l7 = $t103;
$t104 = __loadI64($l5 + 504);
$t105 = (((int)(($t104 === 0))) === 0);
if ($t105) { break 2; }
break 5;
} while (false);
$l10 = 0;
$l6 = 0;
$l7 = 1097374;
$l9 = 0;
$t106 = __loadI64($l5 + 504);
$t107 = ($t106 === 0);
if ($t107) { break 4; }
} while (false);
F85::run($l11);
break 3;
} while (false);
$l10 = 0;
} while (false);
$l9 = 0;
} while (false);
__storeI32($l5 + 256, $l7);
__storeI32($l5 + 260, $l6);
__storeI64($l5 + 264, $l10);
__storeI64($l5 + 272, $l9);
do {
$t108 = (((int)((((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10) === 0))) === 0);
if ($t108) { break 1; }
do {
$t109 = ($l9 < 1);
if ($t109) { break 1; }
F64::run(($l5 + 256) & 0xFFFFFFFF);
} while (false);
F672::run(($l5 + 200) & 0xFFFFFFFF, $l1, $l2, 1232576);
$l6 = 0;
$l7 = 1097374;
do {
do {
$t110 = __loadI328U($l5 + 200);
$t111 = ($t110 === 0);
if ($t111) { break 1; }
$t112 = __loadI64($l5 + 224);
__storeI64($l5 + 248, $t112);
$t113 = __loadI64($l5 + 216);
__storeI64($l5 + 240, $t113);
$t114 = __loadI64($l5 + 208);
__storeI64($l5 + 232, $t114);
F65::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
$t115 = __loadI64($l5 + 24);
$l9 = $t115;
__storeI64($l5 + 192, $l9);
$t116 = __loadI64($l5 + 16);
$l10 = $t116;
__storeI64($l5 + 184, $l10);
$t117 = __loadI32($l5 + 12);
$l11 = $t117;
__storeI32($l5 + 180, $l11);
$t118 = __loadI32($l5 + 8);
$l13 = $t118;
__storeI32($l5 + 176, $l13);
do {
$t119 = __loadI64($l5 + 248);
$t120 = ($t119 < 1);
if ($t120) { break 1; }
F64::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
do {
$t121 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l10) === 0);
if ($t121) { break 1; }
$l7 = $l13;
$l6 = $l11;
break 4;
} while (false);
$l10 = 0;
$t122 = ($l9 < 1);
if ($t122) { break 2; }
F64::run(($l5 + 176) & 0xFFFFFFFF);
} while (false);
$l10 = 0;
} while (false);
$l9 = 0;
} while (false);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l6);
__storeI64($l0 + 8, $l10);
__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l5 + 672) & 0xFFFFFFFF;
}
}
