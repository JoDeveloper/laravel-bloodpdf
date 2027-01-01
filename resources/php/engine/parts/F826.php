<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F826 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l8 = ($__bloodpdfEngineG0 - 416) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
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
$t0 = __loadI328U($l2);
$t1 = $t0;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 20; } elseif ($t1 === 5) { break 5; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 7; } elseif ($t1 === 8) { break 2; } elseif ($t1 === 9) { break 8; } elseif ($t1 === 10) { break 9; } else { break 20; }
} while (false);
F673::run(($l8 + 336) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l3, ($l2 + 8) & 0xFFFFFFFF);
$t2 = __loadI328U($l8 + 336);
$t3 = ($t2 === 0);
if ($t3) { break 19; }
$t4 = __loadI64($l8 + 360);
$l9 = $t4;
__storeI64($l8 + 384, $l9);
$t5 = __loadI64($l8 + 352);
$l10 = $t5;
__storeI64($l8 + 376, $l10);
$t6 = __loadI64($l8 + 344);
$l11 = $t6;
__storeI64($l8 + 368, $l11);
$l6 = (int)(($l9 < -6917529027641081856));
F472::run($l7, ($l6) ? (($l8 + 368) & 0xFFFFFFFF) : (($l11 & 0xFFFFFFFF)), ($l6) ? ((__shru64($l9, 56)) & 31) : $l10, 792669349);
$t7 = __loadI64($l8 + 384);
$t8 = ($t7 < 1);
if ($t8) { break 19; }
F64::run(($l8 + 368) & 0xFFFFFFFF);
break 19;
} while (false);
$l2 = 0;
do {
$t9 = __loadI32($l6);
$l5 = $t9;
$t10 = ($l5 === 0);
if ($t10) { break 1; }
$l2 = ($l5 + 4294967295) & 0xFFFFFFFF;
__storeI32($l6, $l2);
} while (false);
F1998::run(($l8 + 96) & 0xFFFFFFFF, $l1, $l2, 0);
$t11 = __loadI64($l8 + 112);
$l9 = $t11;
__storeI64($l8 + 208, $l9);
$t12 = __loadI64($l8 + 104);
$l10 = $t12;
__storeI64($l8 + 200, $l10);
$t13 = __loadI32($l8 + 100);
$l2 = $t13;
__storeI32($l8 + 196, $l2);
$t14 = __loadI32($l8 + 96);
$l6 = $t14;
__storeI32($l8 + 192, $l6);
do {
$t15 = __loadI64($l7 + 16);
$l11 = $t15;
$t16 = __loadI64($l7 + 8);
$t17 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t16) !== 0)));
if ($t17) { break 1; }
$t18 = __ltu64(-6917529027641081857, $l9);
if ($t18) { break 1; }
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, $l10);
__storeI32($l7 + 4, $l2);
__storeI32($l7, $l6);
break 19;
} while (false);
$l2 = (int)(($l9 < -6917529027641081856));
F472::run($l7, ($l2) ? (($l8 + 192) & 0xFFFFFFFF) : $l6, ($l2) ? ((__shru64($l9, 56)) & 31) : $l10, 792669349);
$t19 = ($l9 < 1);
if ($t19) { break 18; }
$t20 = __loadI64($l8 + 208);
$t21 = ($t20 < 1);
if ($t21) { break 18; }
F64::run(($l8 + 192) & 0xFFFFFFFF);
break 18;
} while (false);
$t22 = (($l5 & 1) === 0);
if ($t22) { break 17; }
F1992::run(($l8 + 144) & 0xFFFFFFFF, $l2);
$t23 = __loadI64($l8 + 160);
$l10 = $t23;
__storeI64($l8 + 304, $l10);
$t24 = __loadI64($l8 + 152);
__storeI64($l8 + 296, $t24);
$t25 = __loadI64($l8 + 144);
__storeI64($l8 + 288, $t25);
$t26 = __loadI64((($l0 + 3556) & 0xFFFFFFFF));
$t27 = __loadI32((($l0 + 3564) & 0xFFFFFFFF));
$t28 = F1900::run($t26, $t27, ($l8 + 288) & 0xFFFFFFFF);
$l9 = $t28;
do {
$t29 = ($l10 < 1);
if ($t29) { break 1; }
F64::run(($l8 + 288) & 0xFFFFFFFF);
} while (false);
$t30 = (($l9 & 255) !== 1);
if ($t30) { break 17; }
F1999::run(($l8 + 120) & 0xFFFFFFFF, ((__shru64($l9, 32)) & 0xFFFFFFFF));
$t31 = __loadI64($l8 + 136);
$l9 = $t31;
__storeI64($l8 + 184, $l9);
$t32 = __loadI64($l8 + 128);
$l10 = $t32;
__storeI64($l8 + 176, $l10);
$t33 = __loadI32($l8 + 124);
$l2 = $t33;
__storeI32($l8 + 172, $l2);
$t34 = __loadI32($l8 + 120);
$l6 = $t34;
__storeI32($l8 + 168, $l6);
$t35 = __loadI64($l7 + 16);
$l11 = $t35;
$t36 = __loadI64($l7 + 8);
$t37 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t36) !== 0)));
if ($t37) { break 7; }
$t38 = !__ltu64($l9, -6917529027641081856);
if ($t38) { break 7; }
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, $l10);
__storeI32($l7 + 4, $l2);
__storeI32($l7, $l6);
break 17;
} while (false);
$t39 = __loadI32($l2 + 8);
$t40 = __loadI64($l2 + 24);
$l9 = $t40;
$l6 = (int)(($l9 < -6917529027641081856));
$t41 = __loadI64($l2 + 16);
F472::run($l7, ($l6) ? (($l2 + 8) & 0xFFFFFFFF) : $t39, ($l6) ? ((__shru64($l9, 56)) & 31) : $t41, 792669349);
break 16;
} while (false);
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$t42 = __loadI328U($l2 + 32);
$l2 = $t42;
$t43 = (($l4 & 1) === 0);
if ($t43) { break 13; }
F1995::run(($l8 + 312) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l0, $l3, $l6);
$t44 = __loadI64($l8 + 320);
$l9 = $t44;
$t45 = ($l9 === 0);
if ($t45) { break 12; }
$t46 = __loadI32($l8 + 312);
$l5 = $t46;
$t47 = __loadI32((((($l5 + (((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$l6 = $t47;
$t48 = __loadI64($l8 + 328);
$t49 = ($t48 === 0);
if ($t49) { break 14; }
F85::run($l5);
break 14;
} while (false);
$l6 = ($l2 + 8) & 0xFFFFFFFF;
$t50 = __loadI328U($l2 + 56);
$l1 = $t50;
$t51 = (($l4 & 1) === 0);
if ($t51) { break 9; }
F1995::run(($l8 + 392) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l0, $l3, $l6);
break 10;
} while (false);
$t52 = __loadI32($l6);
$l2 = $t52;
F1998::run(($l8 + 72) & 0xFFFFFFFF, $l1, $l2, 1);
$t53 = __loadI64($l8 + 88);
$l9 = $t53;
__storeI64($l8 + 232, $l9);
$t54 = __loadI64($l8 + 80);
$l10 = $t54;
__storeI64($l8 + 224, $l10);
$t55 = __loadI32($l8 + 76);
$l0 = $t55;
__storeI32($l8 + 220, $l0);
$t56 = __loadI32($l8 + 72);
$l5 = $t56;
__storeI32($l8 + 216, $l5);
$t57 = __loadI64($l7 + 16);
$l11 = $t57;
$t58 = __loadI64($l7 + 8);
$t59 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t58) !== 0)));
if ($t59) { break 6; }
$t60 = !__ltu64($l9, -6917529027641081856);
if ($t60) { break 6; }
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, $l10);
__storeI32($l7 + 4, $l0);
__storeI32($l7, $l5);
break 7;
} while (false);
$t61 = __loadI32($l6);
$l7 = ($t61 + 1) & 0xFFFFFFFF;
$t62 = $l7;
if ($t62) { break 4; }
F45::run(396334674, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = __loadI32($l6);
$l7 = $t63;
$t64 = $l7;
if ($t64) { break 2; }
break 11;
} while (false);
$l2 = (int)(($l9 < -6917529027641081856));
F472::run($l7, ($l2) ? (($l8 + 168) & 0xFFFFFFFF) : $l6, ($l2) ? ((__shru64($l9, 56)) & 31) : $l10, 792669349);
$t65 = ($l9 < 1);
if ($t65) { break 10; }
$t66 = __loadI64($l8 + 184);
$t67 = ($t66 < 1);
if ($t67) { break 10; }
F64::run(($l8 + 168) & 0xFFFFFFFF);
break 10;
} while (false);
__storeI32($l6, ($l7 + 4294967295) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI32($l6, $l7);
break 8;
} while (false);
$l0 = (int)(($l9 < -6917529027641081856));
F472::run($l7, ($l0) ? (($l8 + 216) & 0xFFFFFFFF) : $l5, ($l0) ? ((__shru64($l9, 56)) & 31) : $l10, 792669349);
$t68 = ($l9 < 1);
if ($t68) { break 1; }
$t69 = __loadI64($l8 + 232);
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F64::run(($l8 + 216) & 0xFFFFFFFF);
} while (false);
do {
$l7 = ($l2 + 1) & 0xFFFFFFFF;
$t71 = ($l7 === 0);
if ($t71) { break 1; }
__storeI32($l6, $l7);
break 7;
} while (false);
F45::run(396334674, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t72 = __loadI64((($l0 + 3556) & 0xFFFFFFFF));
$t73 = __loadI32((($l0 + 3564) & 0xFFFFFFFF));
$t74 = F1900::run($t72, $t73, $l6);
$l9 = $t74;
$t75 = (($l9 & 255) !== 1);
if ($t75) { break 1; }
F75::run(($l8 + 56) & 0xFFFFFFFF, 0, 0, 0, 4, 212958163);
$t76 = __loadI64($l8 + 64);
$l10 = $t76;
$t77 = __loadI32($l8 + 56);
$l6 = $t77;
__storeI6432($l6, __shru64($l9, 32));
__storeI64($l8 + 400, 1);
__storeI64($l8 + 408, $l10);
__storeI32($l8 + 392, $l6);
break 2;
} while (false);
__storeI64($l8 + 408, 0);
__storeI64($l8 + 400, 0);
__storeI64($l8 + 392, 0);
$t78 = __loadI64($l2 + 24);
$l9 = $t78;
$t79 = __loadI64($l2 + 16);
$l5 = (int)(($l9 < -6917529027641081856));
$l11 = ($l5) ? ((__shru64($l9, 56)) & 31) : $t79;
$l3 = ($l11 & 0xFFFFFFFF);
$t80 = __loadI32($l2 + 8);
$l12 = ($l5) ? $l6 : $t80;
$t81 = __loadI64($l0 + 3280);
$l9 = $t81;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t82 = ($l9 === 0);
if ($t82) { break 2; }
do {
$t83 = __loadI32($l0 + 3272);
$l5 = ($t83 + $l6) & 0xFFFFFFFF;
$t84 = __loadI64((($l5 + 16) & 0xFFFFFFFF));
$l10 = $t84;
$t85 = __loadI64((($l5 + 8) & 0xFFFFFFFF));
$l4 = (int)(($l10 < -6917529027641081856));
$t86 = ((($l4) ? ((__shru64($l10, 56)) & 31) : $t85) !== $l11);
if ($t86) { break 1; }
do {
$t87 = ($l11 === 0);
if ($t87) { break 1; }
$t88 = __loadI32($l5);
$t89 = F21::run(($l4) ? $l5 : $t88, $l12, $l3);
$t90 = $t89;
if ($t90) { break 2; }
} while (false);
$t91 = __loadI32((($l5 + 24) & 0xFFFFFFFF));
$l5 = $t91;
$t92 = F74::run(($l8 + 392) & 0xFFFFFFFF, 4, 212958163);
__storeI32($t92, $l5);
} while (false);
$l9 = __add64($l9, -1);
$l6 = ($l6 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t93 = __loadI64($l8 + 400);
$t94 = ($t93 !== 0);
if ($t94) { break 1; }
$t95 = F74::run(($l8 + 392) & 0xFFFFFFFF, 4, 212958163);
__storeI32($t95, 0);
} while (false);
$l4 = ($l2 + 32) & 0xFFFFFFFF;
$t96 = __loadI64($l8 + 400);
$l13 = $t96;
$t97 = __loadI32($l8 + 392);
$l3 = $t97;
$l6 = $l3;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t98 = ($l13 === $l9);
if ($t98) { break 1; }
do {
$t99 = ($l9 === 0);
if ($t99) { break 1; }
$t100 = __loadI32($l2 + 32);
$t101 = __loadI64($l2 + 48);
$l10 = $t101;
$l5 = (int)(($l10 < -6917529027641081856));
$t102 = __loadI64($l2 + 40);
F472::run($l7, ($l5) ? $l4 : $t100, ($l5) ? ((__shru64($l10, 56)) & 31) : $t102, 792669349);
} while (false);
$t103 = __loadI32($l6);
F748::run(($l8 + 32) & 0xFFFFFFFF, $l1, $t103);
$t104 = __loadI64($l8 + 48);
$l10 = $t104;
__storeI64($l8 + 256, $l10);
$t105 = __loadI64($l8 + 40);
$l11 = $t105;
__storeI64($l8 + 248, $l11);
$t106 = __loadI32($l8 + 36);
$l0 = $t106;
__storeI32($l8 + 244, $l0);
$t107 = __loadI32($l8 + 32);
$l5 = $t107;
__storeI32($l8 + 240, $l5);
$t108 = __loadI64($l7 + 16);
$l14 = $t108;
$t109 = __loadI64($l7 + 8);
$t110 = ((int)(($l14 !== (PHP_INT_MIN)))) & ((int)((($l14 | $t109) !== 0)));
if ($t110) { break 2; }
$t111 = __ltu64(-6917529027641081857, $l10);
if ($t111) { break 2; }
__storeI64($l7 + 16, $l10);
__storeI64($l7 + 8, $l11);
__storeI32($l7 + 4, $l0);
__storeI32($l7, $l5);
break 3;
} while (false);
$t112 = __loadI64($l8 + 408);
$t113 = ($t112 === 0);
if ($t113) { break 7; }
F85::run($l3);
break 7;
} while (false);
$l0 = (int)(($l10 < -6917529027641081856));
F472::run($l7, ($l0) ? (($l8 + 240) & 0xFFFFFFFF) : $l5, ($l0) ? ((__shru64($l10, 56)) & 31) : $l11, 792669349);
$t114 = ($l10 < 1);
if ($t114) { break 1; }
$t115 = __loadI64($l8 + 256);
$t116 = ($t115 < 1);
if ($t116) { break 1; }
F64::run(($l8 + 240) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l9, 1);
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = 0;
$t117 = __loadI64($l8 + 328);
$t118 = ($t117 === 0);
if ($t118) { break 2; }
$t119 = __loadI6432U($l8 + 312);
F85::run($t119);
break 2;
} while (false);
$t120 = F1899::run($l0, $l6);
$l6 = $t120;
} while (false);
F748::run(($l8 + 8) & 0xFFFFFFFF, $l2, $l6);
$t121 = __loadI64($l8 + 24);
$l9 = $t121;
__storeI64($l8 + 280, $l9);
$t122 = __loadI64($l8 + 16);
$l10 = $t122;
__storeI64($l8 + 272, $l10);
$t123 = __loadI32($l8 + 12);
$l2 = $t123;
__storeI32($l8 + 268, $l2);
$t124 = __loadI32($l8 + 8);
$l6 = $t124;
__storeI32($l8 + 264, $l6);
do {
$t125 = __loadI64($l7 + 16);
$l11 = $t125;
$t126 = __loadI64($l7 + 8);
$t127 = ((int)(($l11 !== (PHP_INT_MIN)))) & ((int)((($l11 | $t126) !== 0)));
if ($t127) { break 1; }
$t128 = __ltu64(-6917529027641081857, $l9);
if ($t128) { break 1; }
__storeI64($l7 + 16, $l9);
__storeI64($l7 + 8, $l10);
__storeI32($l7 + 4, $l2);
__storeI32($l7, $l6);
break 2;
} while (false);
$l2 = (int)(($l9 < -6917529027641081856));
F472::run($l7, ($l2) ? (($l8 + 264) & 0xFFFFFFFF) : $l6, ($l2) ? ((__shru64($l9, 56)) & 31) : $l10, 792669349);
$t129 = ($l9 < 1);
if ($t129) { break 1; }
$t130 = __loadI64($l8 + 280);
$t131 = ($t130 < 1);
if ($t131) { break 1; }
F64::run(($l8 + 264) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 416) & 0xFFFFFFFF;
}
}
