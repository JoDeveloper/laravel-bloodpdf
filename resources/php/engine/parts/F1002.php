<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1002 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l7 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = sqrt(((($l3 * $l3) + ($l4 * $l4)) * (0.5)));
do {
do {
do {
do {
$t0 = __loadI64($l5 + 1344);
$l9 = $l2;
$t1 = !__ltu64($l9, $t0);
if ($t1) { break 1; }
F1003::run(($l7 + 384) & 0xFFFFFFFF, $l5, $l2);
$t2 = __loadI328U($l7 + 384);
$t3 = ($t2 === 0);
if ($t3) { break 2; }
$t4 = __loadI64($l7 + 408);
$l10 = $t4;
$t5 = __loadI64($l7 + 400);
$l11 = $t5;
$l9 = $l11;
$t6 = __loadI32($l7 + 392);
$l12 = $t6;
$l1 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t7 = ($l9 !== 0);
if ($t7) { break 1; }
$l6 = $l6 & 1;
$l9 = $l11;
$l1 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l9 === 0);
if ($t8) { break 2; }
do {
do {
do {
$t9 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l13 = $t9;
$t10 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$l13 = ($l14) ? ((__shru64($l13, 56)) & 31) : $t10;
$t11 = ($l13 !== 5);
if ($t11) { break 1; }
$t12 = __loadI32($l1);
$t13 = F20::run(($l14) ? $l1 : $t12, 266142, 5);
$t14 = $t13;
if ($t14) { break 2; }
break 3;
} while (false);
$t15 = ($l6 === 0);
if ($t15) { break 1; }
do {
$l15 = __add64($l13, -7);
$t16 = !__ltu64(2, $l15);
if ($t16) { break 1; }
$t17 = ($l13 !== 16);
if ($t17) { break 2; }
$t18 = __loadI32($l1);
$t19 = F20::run(($l14) ? $l1 : $t18, 267401, 16);
$t20 = $t19;
if ($t20) { break 2; }
break 3;
} while (false);
do {
do {
$t21 = ($l15 & 0xFFFFFFFF);
if ($t21 === 0) { break 1; } elseif ($t21 === 1) { break 3; } elseif ($t21 === 2) { break 2; } else { break 1; }
} while (false);
$t22 = __loadI32($l1);
$t23 = F20::run(($l14) ? $l1 : $t22, 262917, 7);
$t24 = $t23;
if ($t24) { break 2; }
break 3;
} while (false);
$t25 = __loadI32($l1);
$t26 = F20::run(($l14) ? $l1 : $t25, 267760, 9);
$t27 = ($t26 === 0);
if ($t27) { break 2; }
} while (false);
F1004::run($l0, $l1, ($l1 + 24) & 0xFFFFFFFF, $l8);
} while (false);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F417::run($l12, $l11, $l10);
break 4;
} while (false);
do {
$t28 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l13 = $t28;
$t29 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$t30 = ((($l14) ? ((__shru64($l13, 56)) & 31) : $t29) !== 5);
if ($t30) { break 1; }
$t31 = __loadI32($l1);
$t32 = F20::run(($l14) ? $l1 : $t31, 266142, 5);
$t33 = $t32;
if ($t33) { break 1; }
F1004::run($l0, $l1, ($l1 + 24) & 0xFFFFFFFF, $l3);
} while (false);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l7 + 216, 0);
__storeI64($l7 + 208, 5);
__storeI32($l7 + 204, 0);
__storeI32($l7 + 200, 266142);
F1005::run(($l7 + 328) & 0xFFFFFFFF, $l1, $l2, ($l7 + 200) & 0xFFFFFFFF);
do {
$t34 = __loadI328U($l7 + 328);
$t35 = ($t34 === 0);
if ($t35) { break 1; }
$t36 = __loadI64($l7 + 352);
__storeI64($l7 + 376, $t36);
$t37 = __loadI64($l7 + 344);
__storeI64($l7 + 368, $t37);
$t38 = __loadI64($l7 + 336);
__storeI64($l7 + 360, $t38);
__storeI64($l7 + 192, 0);
__storeI64($l7 + 184, 5);
__storeI32($l7 + 180, 0);
__storeI32($l7 + 176, 266142);
F1004::run($l0, ($l7 + 176) & 0xFFFFFFFF, ($l7 + 360) & 0xFFFFFFFF, $l8);
$t39 = __loadI64($l7 + 376);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F61::run(($l7 + 360) & 0xFFFFFFFF);
} while (false);
do {
$t41 = __loadI64($l1 + 152);
$t42 = !__ltu64($l9, $t41);
if ($t42) { break 1; }
$t43 = __loadI32($l1 + 144);
$l14 = ($t43 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t44 = __loadI328U($l14 + 26);
$t45 = ($t44 !== 1);
if ($t45) { break 1; }
$t46 = __loadI32($l14 + 16);
$l6 = $t46;
$t47 = ($l6 === 0);
if ($t47) { break 1; }
$l15 = $l6;
$t48 = __loadI6432U($l14 + 12);
$l9 = $t48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l15 === 0);
if ($t49) { break 2; }
$t50 = __loadI64($l1 + 176);
$t51 = !__ltu64($l9, $t50);
if ($t51) { break 2; }
F967::run(($l7 + 56) & 0xFFFFFFFF, $l1, $l9);
$t52 = __loadI64($l7 + 72);
$l10 = $t52;
__storeI64($l7 + 168, $l10);
$t53 = __loadI64($l7 + 64);
__storeI64($l7 + 160, $t53);
$t54 = __loadI64($l7 + 56);
__storeI64($l7 + 152, $t54);
F1006::run(($l7 + 32) & 0xFFFFFFFF, ($l7 + 152) & 0xFFFFFFFF);
$t55 = __loadI64($l7 + 48);
$l13 = $t55;
$t56 = __loadI64($l7 + 40);
$l11 = $t56;
$t57 = __loadI32($l7 + 32);
$l14 = $t57;
do {
$t58 = ($l10 < 1);
if ($t58) { break 1; }
F61::run(($l7 + 152) & 0xFFFFFFFF);
} while (false);
__storeI32($l7 + 308, 0);
__storeI32($l7 + 304, $l14);
__storeI64($l7 + 312, $l11);
__storeI64($l7 + 320, $l13);
F1007::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l9);
$t59 = __loadI64($l7 + 24);
$l10 = $t59;
__storeI64($l7 + 296, $l10);
$t60 = __loadI64($l7 + 16);
__storeI64($l7 + 288, $t60);
$t61 = __loadI64($l7 + 8);
__storeI64($l7 + 280, $t61);
do {
do {
do {
do {
do {
$l6 = (int)(($l13 < -6917529027641081856));
$t62 = ((($l6) ? ((__shru64($l13, 56)) & 31) : $l11) !== 5);
if ($t62) { break 1; }
$l14 = ($l6) ? (($l7 + 304) & 0xFFFFFFFF) : $l14;
$t63 = F20::run($l14, 270787, 5);
$t64 = ($t63 === 0);
if ($t64) { break 2; }
$t65 = F20::run($l14, 266142, 5);
$t66 = ($t65 === 0);
if ($t66) { break 3; }
} while (false);
F1004::run($l0, ($l7 + 304) & 0xFFFFFFFF, ($l7 + 280) & 0xFFFFFFFF, $l8);
do {
$t67 = __loadI64($l7 + 296);
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F61::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
$t69 = ($l13 >= 1);
if ($t69) { break 3; }
break 4;
} while (false);
do {
$t70 = ($l10 < 1);
if ($t70) { break 1; }
F61::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
$t71 = ($l13 >= 1);
if ($t71) { break 2; }
break 3;
} while (false);
do {
$t72 = ($l10 < 1);
if ($t72) { break 1; }
F61::run(($l7 + 280) & 0xFFFFFFFF);
} while (false);
$t73 = ($l13 < 1);
if ($t73) { break 2; }
} while (false);
F61::run(($l7 + 304) & 0xFFFFFFFF);
} while (false);
$l15 = __add64($l15, -1);
$l9 = __add64($l9, 1);
continue 1;
}
} while (false);
__storeI64($l7 + 144, 0);
__storeI64($l7 + 136, 5);
__storeI32($l7 + 132, 0);
__storeI32($l7 + 128, 270787);
F1005::run(($l7 + 224) & 0xFFFFFFFF, $l1, $l2, ($l7 + 128) & 0xFFFFFFFF);
do {
$t74 = __loadI328U($l7 + 224);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
$t76 = __loadI64($l7 + 248);
__storeI64($l7 + 272, $t76);
$t77 = __loadI64($l7 + 240);
__storeI64($l7 + 264, $t77);
$t78 = __loadI64($l7 + 232);
__storeI64($l7 + 256, $t78);
F1008::run(($l7 + 80) & 0xFFFFFFFF, ($l7 + 256) & 0xFFFFFFFF);
do {
$t79 = __loadI64($l7 + 272);
$t80 = ($t79 < 1);
if ($t80) { break 1; }
F61::run(($l7 + 256) & 0xFFFFFFFF);
} while (false);
$t81 = __loadI64($l7 + 96);
$l11 = $t81;
$t82 = __loadI64($l7 + 88);
$l15 = $t82;
$l9 = $l15;
$t83 = __loadI32($l7 + 80);
$l6 = $t83;
$l1 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t84 = ($l9 !== 0);
if ($t84) { break 1; }
$l9 = $l15;
$l1 = $l6;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t85 = ($l9 === 0);
if ($t85) { break 4; }
do {
do {
$t86 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l13 = $t86;
$t87 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$t88 = ((($l14) ? ((__shru64($l13, 56)) & 31) : $t87) !== 5);
if ($t88) { break 1; }
$t89 = __loadI32($l1);
$t90 = F20::run(($l14) ? $l1 : $t89, 266142, 5);
$t91 = ($t90 === 0);
if ($t91) { break 2; }
} while (false);
F1004::run($l0, $l1, ($l1 + 24) & 0xFFFFFFFF, $l8);
} while (false);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t92 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l13 = $t92;
$t93 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l14 = (int)(($l13 < -6917529027641081856));
$t94 = ((($l14) ? ((__shru64($l13, 56)) & 31) : $t93) !== 5);
if ($t94) { break 1; }
$t95 = __loadI32($l1);
$t96 = F20::run(($l14) ? $l1 : $t95, 266142, 5);
$t97 = $t96;
if ($t97) { break 1; }
F1004::run($l0, $l1, ($l1 + 24) & 0xFFFFFFFF, $l8);
} while (false);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F417::run($l6, $l15, $l11);
} while (false);
F1009::run($l0, $l3, $l4);
break 2;
} while (false);
F1009::run($l0, $l3, $l4);
$t98 = __loadI64($l5 + 264);
$t99 = __loadI32($l5 + 1336);
$t100 = __loadI32((($t99 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t100;
$t101 = !__ltu64($l1, $t98);
if ($t101) { break 2; }
$t102 = __loadI32($l5 + 256);
$l14 = ($t102 + (__mul32($l1, 2936))) & 0xFFFFFFFF;
$l1 = 127;
do {
do {
$t103 = __loadI328U($l0 + 446);
$t104 = ($t103 !== 1);
if ($t104) { break 1; }
$t105 = __loadI328U($l14 + 2932);
$l1 = $t105;
$t106 = (($l1 & 1) === 0);
if ($t106) { break 2; }
} while (false);
$t107 = __loadF64($l14 + 2632);
__storeF64($l0 + 416, __fdiv($t107, (0.75)));
} while (false);
do {
$t108 = (($l1 & 2) === 0);
if ($t108) { break 1; }
$t109 = __loadF64($l14 + 2648);
__storeF64($l0 + 424, __fdiv($t109, (0.75)));
} while (false);
do {
$t110 = (($l1 & 4) === 0);
if ($t110) { break 1; }
$t111 = __loadF64($l14 + 2656);
__storeF64($l0 + 432, __fdiv($t111, (0.75)));
} while (false);
do {
$t112 = (($l1 & 8) === 0);
if ($t112) { break 1; }
$t113 = __loadI64($l14 + 1864);
__storeI64($l7 + 120, $t113);
$t114 = __loadI64($l14 + 1856);
__storeI64($l7 + 112, $t114);
$t115 = __loadI64($l14 + 1848);
__storeI64($l7 + 104, $t115);
F601::run(($l7 + 104) & 0xFFFFFFFF);
$t116 = __loadI32($l0 + 136);
$t117 = __loadI64($l0 + 144);
$t118 = __loadI64($l0 + 152);
F69::run($t116, $t117, $t118);
$t119 = __loadI64($l7 + 120);
__storeI64($l0 + 152, $t119);
$t120 = __loadI64($l7 + 112);
__storeI64($l0 + 144, $t120);
$t121 = __loadI64($l7 + 104);
__storeI64($l0 + 136, $t121);
} while (false);
do {
$t122 = (($l1 & 16) === 0);
if ($t122) { break 1; }
$t123 = __loadI3216U($l14 + 2828);
__storeI3216($l0 + 440, $t123);
} while (false);
do {
$t124 = (($l1 & 32) === 0);
if ($t124) { break 1; }
$t125 = __loadI328U($l14 + 2865);
__storeI328($l0 + 450, $t125);
} while (false);
$t126 = (($l1 & 64) === 0);
if ($t126) { break 1; }
$t127 = __loadI328U($l14 + 2916);
__storeI328($l0 + 451, $t127);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 416) & 0xFFFFFFFF;
return;
} while (false);
F41::run(514569316, 88);
throw new \RuntimeException('wasm trap: unreachable');
}
}
