<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F971 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l9 = ($__bloodpdfEngineG0 - 400) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 208, 0);
__storeI64($l9 + 200, 463);
$l10 = 0;
__storeI32($l9 + 196, 0);
__storeI32($l9 + 192, 1073217);
do {
$t0 = F63::run(($l9 + 192) & 0xFFFFFFFF, $l4);
$l4 = $t0;
$t1 = (__s32($l4) <= __s32(4294967295));
if ($t1) { break 1; }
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
$t2 = $l4;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 1; } elseif ($t2 === 3) { break 1; } elseif ($t2 === 4) { break 1; } elseif ($t2 === 5) { break 1; } elseif ($t2 === 6) { break 1; } elseif ($t2 === 7) { break 4; } elseif ($t2 === 8) { break 5; } elseif ($t2 === 9) { break 6; } elseif ($t2 === 10) { break 2; } elseif ($t2 === 11) { break 2; } elseif ($t2 === 12) { break 2; } elseif ($t2 === 13) { break 2; } elseif ($t2 === 14) { break 2; } elseif ($t2 === 15) { break 2; } elseif ($t2 === 16) { break 2; } elseif ($t2 === 17) { break 2; } elseif ($t2 === 18) { break 2; } elseif ($t2 === 19) { break 2; } elseif ($t2 === 20) { break 2; } elseif ($t2 === 21) { break 2; } elseif ($t2 === 22) { break 3; } elseif ($t2 === 23) { break 3; } elseif ($t2 === 24) { break 3; } elseif ($t2 === 25) { break 3; } elseif ($t2 === 26) { break 3; } elseif ($t2 === 27) { break 3; } else { break 21; }
} while (false);
F1028::run(($l9 + 384) & 0xFFFFFFFF, $l5, $l6, $l7);
do {
do {
do {
do {
do {
do {
do {
$t3 = $l4;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } elseif ($t3 === 4) { break 5; } elseif ($t3 === 5) { break 6; } else { break 7; }
} while (false);
$t4 = __loadI64($l9 + 392);
$l11 = $t4;
__storeI64($l0 + 8, $l11);
$t5 = __loadI64($l9 + 384);
$l12 = $t5;
__storeI64($l0, $l12);
__storeI64($l1, $l12);
__storeI64($l1 + 8, $l11);
__storeI64($l2, $l12);
__storeI64($l2 + 8, $l11);
__storeI64($l3, $l12);
__storeI64($l3 + 8, $l11);
break 25;
} while (false);
$t6 = __loadI64($l9 + 392);
$l11 = $t6;
__storeI64($l3 + 8, $l11);
$t7 = __loadI64($l9 + 384);
$l12 = $t7;
__storeI64($l3, $l12);
__storeI64($l1, $l12);
__storeI64($l1 + 8, $l11);
break 24;
} while (false);
$t8 = __loadI64($l9 + 392);
$l11 = $t8;
__storeI64($l0 + 8, $l11);
$t9 = __loadI64($l9 + 384);
$l12 = $t9;
__storeI64($l0, $l12);
__storeI64($l2, $l12);
__storeI64($l2 + 8, $l11);
break 23;
} while (false);
$t10 = __loadI64($l9 + 392);
__storeI64($l0 + 8, $t10);
$t11 = __loadI64($l9 + 384);
__storeI64($l0, $t11);
break 22;
} while (false);
$t12 = __loadI64($l9 + 392);
__storeI64($l1 + 8, $t12);
$t13 = __loadI64($l9 + 384);
__storeI64($l1, $t13);
break 21;
} while (false);
$t14 = __loadI64($l9 + 392);
__storeI64($l2 + 8, $t14);
$t15 = __loadI64($l9 + 384);
__storeI64($l2, $t15);
break 20;
} while (false);
$t16 = __loadI64($l9 + 392);
__storeI64($l3 + 8, $t16);
$t17 = __loadI64($l9 + 384);
__storeI64($l3, $t17);
break 19;
} while (false);
$l10 = ($l4 + 4294967286) & 0xFFFFFFFF;
$l4 = $l10 >> (2 & 31);
do {
do {
do {
do {
$t18 = $l10 & 3;
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 3; } elseif ($t18 === 3) { break 4; } else { break 1; }
} while (false);
F2484::run($l0, $l4, $l5, $l6, $l7);
break 21;
} while (false);
F2484::run($l1, $l4, $l5, $l6, $l7);
break 20;
} while (false);
F2484::run($l2, $l4, $l5, $l6, $l7);
break 19;
} while (false);
F2484::run($l3, $l4, $l5, $l6, $l7);
break 18;
} while (false);
F880::run(($l9 + 72) & 0xFFFFFFFF, $l5);
$t19 = __loadI64($l9 + 88);
$l12 = $t19;
$t20 = __loadI32($l9 + 72);
$l5 = $t20;
do {
$t21 = __loadI64($l9 + 80);
$l11 = $t21;
$t22 = __ltu64(-3, (__add64($l11, -3)));
if ($t22) { break 1; }
F347::run($l5, $l11, $l12);
break 19;
} while (false);
do {
do {
do {
$t23 = __ltu64(2, $l11);
if ($t23) { break 1; }
do {
do {
$t24 = ($l11 & 0xFFFFFFFF);
if ($t24 === 0) { break 1; } elseif ($t24 === 1) { break 3; } elseif ($t24 === 2) { break 2; } else { break 1; }
} while (false);
F48::run(327239350, 392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t25 = __loadI64((($l5 + 40) & 0xFFFFFFFF));
$l13 = $t25;
__storeI64($l9 + 232, $l13);
$t26 = __loadI64((($l5 + 32) & 0xFFFFFFFF));
__storeI64($l9 + 224, $t26);
$t27 = __loadI64((($l5 + 24) & 0xFFFFFFFF));
__storeI64($l9 + 216, $t27);
$t28 = ($l13 > 0);
if ($t28) { break 2; }
$t29 = ($l13 === -5764607523034234880);
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = __loadI64($l5 + 16);
$l13 = $t30;
__storeI64($l9 + 232, $l13);
$t31 = __loadI64($l5 + 8);
__storeI64($l9 + 224, $t31);
$t32 = __loadI64($l5);
__storeI64($l9 + 216, $t32);
$t33 = ($l13 > 0);
if ($t33) { break 1; }
$t34 = ($l13 !== -5764607523034234880);
if ($t34) { break 2; }
} while (false);
F73::run(($l9 + 216) & 0xFFFFFFFF);
} while (false);
$t35 = __loadI64($l9 + 232);
__storeI64($l9 + 256, $t35);
$t36 = __loadI64($l9 + 224);
__storeI64($l9 + 248, $t36);
$t37 = __loadI64($l9 + 216);
__storeI64($l9 + 240, $t37);
do {
do {
$t38 = ($l4 >= 25);
if ($t38) { break 1; }
$l10 = ($l4 + 4294967274) & 0xFFFFFFFF;
$t39 = (($l8 & 1) === 0);
if ($t39) { break 2; }
F2484::run($l1, $l10, $l5, $l6, $l7);
F2484::run($l3, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
$t40 = __loadI64($l9 + 256);
$t41 = ($t40 < 1);
if ($t41) { break 18; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
break 18;
} while (false);
$l10 = ($l4 + 4294967271) & 0xFFFFFFFF;
F2484::run($l0, $l10, $l5, $l6, $l7);
F2484::run($l2, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
$t42 = __loadI64($l9 + 256);
$t43 = ($t42 < 1);
if ($t43) { break 17; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
break 17;
} while (false);
F2484::run($l3, $l10, $l5, $l6, $l7);
F2484::run($l1, $l10, ($l9 + 240) & 0xFFFFFFFF, $l6, $l7);
$t44 = __loadI64($l9 + 256);
$t45 = ($t44 < 1);
if ($t45) { break 16; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
break 16;
} while (false);
$l11 = 0;
__storeI64($l9 + 376, 0);
__storeI64($l9 + 368, 0);
__storeI64($l9 + 360, 0);
__storeI64($l9 + 352, 0);
F880::run(($l9 + 144) & 0xFFFFFFFF, $l5);
$t46 = __loadI64($l9 + 160);
$l14 = $t46;
$t47 = __loadI64($l9 + 152);
$l12 = $t47;
$t48 = __loadI32($l9 + 144);
$l4 = $t48;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l4 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l12 === $l11);
if ($t49) { break 2; }
F1027::run(($l9 + 8) & 0xFFFFFFFF, $l10, $l7);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$l11 = __add64($l11, 1);
$t50 = __loadI64($l9 + 8);
$t51 = ($t50 !== 1);
if ($t51) { continue 1; }
$t52 = !__ltu64($l13, 4);
if ($t52) { continue 1; }
break;
}
$t53 = __loadI64($l9 + 16);
__storeI64((((($l9 + 352) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $t53);
$l13 = __add64($l13, 1);
continue 2;
} while (false);
break;
}
F347::run($l4, $l12, $l14);
$t54 = ($l13 === 0);
if ($t54) { break 16; }
F881::run(($l9 + 320) & 0xFFFFFFFF, $l13);
$t55 = __loadI64($l9 + 320);
$l14 = $t55;
$t56 = !__ltu64($l14, 4);
if ($t56) { break 3; }
$t57 = __loadI64($l9 + 344);
$l13 = $t57;
$t58 = __loadI64($l9 + 336);
$l12 = $t58;
$t59 = __loadI64($l9 + 328);
$l11 = $t59;
__storeI328($l0 + 13, 1);
$t60 = __loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l14 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeF64($l0, $t60);
$t61 = !__ltu64($l11, 4);
if ($t61) { break 4; }
__storeI328($l1 + 13, 1);
$t62 = __loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeF64($l1, $t62);
$t63 = !__ltu64($l12, 4);
if ($t63) { break 5; }
$l10 = 1;
__storeI328($l2 + 13, 1);
$t64 = __loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeF64($l2, $t64);
$t65 = !__ltu64($l13, 4);
if ($t65) { break 6; }
__storeI328($l3 + 13, 1);
$t66 = __loadF64((((($l9 + 352) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeF64($l3, $t66);
break 17;
} while (false);
__storeI32($l9 + 316, 0);
F880::run(($l9 + 120) & 0xFFFFFFFF, $l5);
$l11 = 0;
$t67 = __loadI64($l9 + 136);
$l15 = $t67;
$t68 = __loadI64($l9 + 128);
$l13 = $t68;
$t69 = __loadI32($l9 + 120);
$l4 = $t69;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l4 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l13 === $l11);
if ($t70) { break 2; }
F831::run(($l9 + 24) & 0xFFFFFFFF, $l10);
$t71 = __loadI64($l9 + 40);
$l12 = $t71;
__storeI64($l9 + 184, $l12);
$t72 = __loadI64($l9 + 32);
__storeI64($l9 + 176, $t72);
$t73 = __loadI64($l9 + 24);
__storeI64($l9 + 168, $t73);
$t74 = F1026::run(($l9 + 168) & 0xFFFFFFFF);
$l7 = $t74 & 255;
do {
$t75 = ($l12 < 1);
if ($t75) { break 1; }
F64::run(($l9 + 168) & 0xFFFFFFFF);
} while (false);
$l11 = __add64($l11, 1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$t76 = ($l7 === 10);
if ($t76) { continue 1; }
$t77 = __ltu64(3, $l14);
if ($t77) { continue 1; }
break;
}
__storeI328((((($l9 + 316) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l7);
$l14 = __add64($l14, 1);
continue 2;
} while (false);
break;
}
F347::run($l4, $l13, $l15);
$l10 = 1;
$t78 = ($l14 === 0);
if ($t78) { break 16; }
F881::run(($l9 + 320) & 0xFFFFFFFF, $l14);
$t79 = __loadI64($l9 + 320);
$l14 = $t79;
$t80 = !__ltu64($l14, 4);
if ($t80) { break 6; }
$t81 = __loadI64($l9 + 344);
$l13 = $t81;
$t82 = __loadI64($l9 + 336);
$l12 = $t82;
$t83 = __loadI64($l9 + 328);
$l11 = $t83;
$t84 = __loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l0 + 12, $t84);
$t85 = !__ltu64($l11, 4);
if ($t85) { break 7; }
$t86 = __loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l1 + 12, $t86);
$t87 = !__ltu64($l12, 4);
if ($t87) { break 8; }
$t88 = __loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l2 + 12, $t88);
$t89 = !__ltu64($l13, 4);
if ($t89) { break 9; }
$t90 = __loadI328U((((($l9 + 316) & 0xFFFFFFFF) + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328($l3 + 12, $t90);
break 16;
} while (false);
$l11 = 0;
__storeI64($l9 + 304, 0);
__storeI64($l9 + 296, 0);
__storeI32($l9 + 292, 0);
F880::run(($l9 + 96) & 0xFFFFFFFF, $l5);
$t91 = __loadI64($l9 + 112);
$l16 = $t91;
$t92 = __loadI64($l9 + 104);
$l14 = $t92;
$t93 = __loadI32($l9 + 96);
$l8 = $t93;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l8 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t94 = ($l14 === $l11);
if ($t94) { break 3; }
F831::run(($l9 + 48) & 0xFFFFFFFF, $l10);
$t95 = __loadI64($l9 + 64);
$l12 = $t95;
__storeI64($l9 + 280, $l12);
$t96 = __loadI64($l9 + 56);
$l13 = $t96;
__storeI64($l9 + 272, $l13);
$t97 = __loadI32($l9 + 52);
__storeI32($l9 + 268, $t97);
$t98 = __loadI32($l9 + 48);
$l4 = $t98;
__storeI32($l9 + 264, $l4);
$l7 = 0;
do {
$l5 = (int)(($l12 < -6917529027641081856));
$t99 = ((($l5) ? ((__shru64($l12, 56)) & 31) : $l13) !== 12);
if ($t99) { break 1; }
$t100 = F21::run(($l5) ? (($l9 + 264) & 0xFFFFFFFF) : $l4, 1053324, 12);
$l7 = (int)(($t100 === 0));
} while (false);
do {
$t101 = ($l12 < 1);
if ($t101) { break 1; }
F64::run(($l9 + 264) & 0xFFFFFFFF);
} while (false);
$l12 = __add64($l11, 1);
do {
do {
do {
$t102 = ($l7 === 0);
if ($t102) { break 1; }
$t103 = !__ltu64($l15, 4);
if ($t103) { break 2; }
$l10 = 0;
$l11 = $l12;
$l7 = $l6;
break 5;
} while (false);
$t104 = F1020::run($l10, $l6);
$l13 = $t104;
$t105 = (($l13 & 255) !== 1);
if ($t105) { break 1; }
$t106 = __ltu64($l15, 4);
if ($t106) { break 2; }
} while (false);
$l11 = __add64($l11, 1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l7 = ((__shru64($l13, 8)) & 0xFFFFFFFF);
$l10 = 1;
$l11 = $l12;
} while (false);
$l4 = ($l15 & 0xFFFFFFFF);
__storeI328((((($l9 + 292) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF), $l10);
__storeI32((((($l9 + 296) & 0xFFFFFFFF) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l15 = __add64($l15, 1);
continue 2;
} while (false);
break;
}
F347::run($l8, $l14, $l16);
$l10 = 1;
$t107 = ($l15 === 0);
if ($t107) { break 15; }
F881::run(($l9 + 320) & 0xFFFFFFFF, $l15);
$t108 = __loadI64($l9 + 320);
$l14 = $t108;
$t109 = !__ltu64($l14, 4);
if ($t109) { break 9; }
$t110 = __loadI64($l9 + 344);
$l13 = $t110;
$t111 = __loadI64($l9 + 336);
$l12 = $t111;
$t112 = __loadI64($l9 + 328);
$l11 = $t112;
$l7 = ($l14 & 0xFFFFFFFF);
$t113 = __loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
__storeI328($l0 + 14, $t113);
$t114 = __loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l0 + 8, $t114);
$t115 = !__ltu64($l11, 4);
if ($t115) { break 10; }
$l7 = ($l11 & 0xFFFFFFFF);
$t116 = __loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
__storeI328($l1 + 14, $t116);
$t117 = __loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l1 + 8, $t117);
$t118 = !__ltu64($l12, 4);
if ($t118) { break 11; }
$l7 = ($l12 & 0xFFFFFFFF);
$t119 = __loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
__storeI328($l2 + 14, $t119);
$t120 = __loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l2 + 8, $t120);
$t121 = !__ltu64($l13, 4);
if ($t121) { break 12; }
$l7 = ($l13 & 0xFFFFFFFF);
$t122 = __loadI328U((((($l9 + 292) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF));
__storeI328($l3 + 14, $t122);
$t123 = __loadI32((((($l9 + 296) & 0xFFFFFFFF) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l3 + 8, $t123);
break 15;
} while (false);
F48::run(327239350, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 182);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 282);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 306);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(327239350, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l5, $l11, $l12);
} while (false);
$l10 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 400) & 0xFFFFFFFF;
return $l10;
}
}
