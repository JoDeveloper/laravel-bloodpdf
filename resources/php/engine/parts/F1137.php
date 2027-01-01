<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1137 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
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
$l7 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 32);
$t2 = !__ltu64(((($l1 + 4294967282) & 0xFFFFFFFF)), $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 24);
$l1 = ($t3 + (__mul32($l1, 1624))) & 0xFFFFFFFF;
$l8 = ($l1 + 4294944560) & 0xFFFFFFFF;
$l9 = $l3;
do {
$t4 = ($l3 <= (0.0));
if ($t4) { break 1; }
$l9 = (__fdiv((\floor((($l3 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l10 = ((int)(($l4 == (0.0)))) & ((int)((($l5 & 255) !== 1)));
$t5 = F1263::run($l8, $l6);
$l11 = $t5;
do {
$t6 = F1275::run($l2);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
do {
$t8 = (($l10 & ($l11 ^ 1)) !== 1);
if ($t8) { break 1; }
$t9 = __loadI64((($l1 + 4294946040) & 0xFFFFFFFF));
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l2 + 16);
$l12 = $t11;
$t12 = __loadI64($l2 + 8);
$l12 = (($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t12;
$t13 = !__ltu64(-256, (__add64($l12, -256)));
if ($t13) { break 1; }
F1499::run(($l7 + 144) & 0xFFFFFFFF, $l8, $l2, 0, $l12);
$t14 = __loadI648U($l7 + 144);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
do {
$t16 = __loadI64($l7 + 152);
$l12 = $t16;
$t17 = __loadI64((($l1 + 4294946064) & 0xFFFFFFFF));
$t18 = !__ltu64($l12, $t17);
if ($t18) { break 1; }
$t19 = __loadI64((($l1 + 4294946088) & 0xFFFFFFFF));
$t20 = !__ltu64($l12, $t19);
if ($t20) { break 10; }
$t21 = __loadI32((($l1 + 4294946056) & 0xFFFFFFFF));
$l2 = ((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t22 = __loadF32((($t21 + $l2) & 0xFFFFFFFF));
$t23 = __loadI32((($l1 + 4294946080) & 0xFFFFFFFF));
$t24 = __loadF32((($t23 + $l2) & 0xFFFFFFFF));
$t25 = __loadI3216U((($l1 + 4294945328) & 0xFFFFFFFF));
$t26 = F1299::run($t22, $t24, $l3, $t25);
$l13 = $t26;
break 11;
} while (false);
F48::run(1518329528, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1500::run(($l7 + 120) & 0xFFFFFFFF, $l8, $l2, $l10, 0, $l11);
$t27 = __loadI32($l7 + 120);
$l2 = $t27;
$t28 = __loadI64($l7 + 128);
$l12 = $t28;
F1300::run(($l7 + 96) & 0xFFFFFFFF, $l8, (($l12 === 0)) ? 1298368 : $l2, $l12);
do {
$t29 = __loadI64($l7 + 136);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
F85::run($l2);
} while (false);
$t31 = __loadF64($l7 + 96);
$t32 = __loadF64($l7 + 104);
$t33 = __loadI3216U((($l1 + 4294945328) & 0xFFFFFFFF));
$t34 = F1299::run($t31, $t32, $l3, $t33);
$t35 = __loadI3216U($l7 + 112);
$l13 = $t34 + ($l4 * ((float)$t35));
break 9;
} while (false);
$l13 = \floor((($l9 * (85.33333333333333)) + (1.0E-9)));
$l14 = 0;
$l15 = ($l1 + 4294945328) & 0xFFFFFFFF;
$t36 = __loadI3216U($l15);
$t37 = F860::run($l3, $t36);
$l16 = $t37;
$l17 = 0;
do {
$t38 = ($l10 === 0);
if ($t38) { break 1; }
$t39 = __loadI64((($l1 + 4294944824) & 0xFFFFFFFF));
$l17 = (int)(($t39 !== 0));
} while (false);
$l13 = $l13 * (0.01171875);
$t40 = __loadI64($l2 + 16);
$l12 = $t40;
$l0 = (int)(($l12 < -6917529027641081856));
$l12 = (__shru64($l12, 56)) & 31;
$t41 = __loadI64($l2 + 8);
$l18 = $t41;
$t42 = __loadI32($l2);
$l5 = $t42;
$t43 = __loadI328U((($l1 + 4294945344) & 0xFFFFFFFF));
$l19 = $t43;
do {
$t44 = __loadF64((($l1 + 4294945656) & 0xFFFFFFFF));
$t45 = ($t44 != $l9);
if ($t45) { break 1; }
$t46 = __loadI328U((($l1 + 4294945664) & 0xFFFFFFFF));
$t47 = ($l10 === $t46);
if ($t47) { break 1; }
$t48 = __loadI64((($l1 + 4294945616) & 0xFFFFFFFF));
$l20 = $t48;
$l14 = (int)(($l20 !== 0));
$t49 = ($l20 === 0);
if ($t49) { break 1; }
$t50 = (($l19 & 1) === 0);
if ($t50) { break 1; }
$t51 = __loadI64((($l1 + 4294945992) & 0xFFFFFFFF));
$l14 = (int)(($t51 !== 0));
} while (false);
$l21 = ($l10) ? (0.0) : $l13;
$l18 = ($l0) ? $l12 : $l18;
$l5 = ($l0) ? $l2 : $l5;
$l22 = ($l1 + 4294945608) & 0xFFFFFFFF;
$l23 = ($l1 + 4294944824) & 0xFFFFFFFF;
$l24 = ($l1 + 4294944816) & 0xFFFFFFFF;
$l25 = ($l1 + 4294944848) & 0xFFFFFFFF;
$l26 = ($l1 + 4294944840) & 0xFFFFFFFF;
$l27 = ($l1 + 4294944936) & 0xFFFFFFFF;
$l28 = ($l1 + 4294944944) & 0xFFFFFFFF;
$l29 = ($l1 + 4294945616) & 0xFFFFFFFF;
$l30 = ($l1 + 4294945984) & 0xFFFFFFFF;
$l31 = ($l1 + 4294945992) & 0xFFFFFFFF;
$l12 = 0;
$l14 = $l14 ^ 1;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l13 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t52 = !__ltu64($l12, $l18);
if ($t52) { break 9; }
$t53 = __loadI328U((($l5 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t53;
$l20 = $l1;
do {
do {
do {
do {
$l35 = ($l1 + 4294967264) & 0xFFFFFFFF;
$l0 = $l35 & 255;
$t54 = $l14 | ((int)(($l0 > 94)));
if ($t54) { break 1; }
$l36 = $l33 & 255;
$t55 = $l32 & ((int)(($l36 === 0)));
if ($t55) { break 2; }
do {
$t56 = ($l17 === 0);
if ($t56) { break 1; }
$t57 = F1271::run($l8, $l1);
$t58 = $t57 & 1;
if ($t58) { break 3; }
} while (false);
do {
$t59 = (($l11 & 1) === 0);
if ($t59) { break 1; }
$t60 = F86::run($l8, $l1, $l6);
$t61 = $t60 & 1;
if ($t61) { break 3; }
} while (false);
$l37 = $l35 & 255;
do {
$t62 = ((($l32 & $l19) & 1) === 0);
if ($t62) { break 1; }
$l35 = ($l36 + 4294967264) & 0xFFFFFFFF;
$t63 = (($l35 & 255) !== $l35);
if ($t63) { break 8; }
$l38 = __add64((__mul64(($l35 & 255), 95)), $l37);
$t64 = __loadI64($l31);
$t65 = !__ltu64($l38, $t64);
if ($t65) { break 9; }
$t66 = __loadI32($l30);
$t67 = __loadI3216U((($t66 + (((($l38 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l35 = $t67;
$t68 = ($l35 === 0);
if ($t68) { break 1; }
$t69 = ($l35 === 32768);
if ($t69) { break 3; }
$t70 = __loadI3216U($l15);
$l13 = $l13 + ($l9 * (__fdiv((__fdiv((((float)__s32((__s16_32($l35 & 65535)))) * (1000.0)), ((float)$t70))), (1000.0))));
} while (false);
$t71 = __loadI64($l29);
$t72 = !__ltu64($l37, $t71);
if ($t72) { break 9; }
$t73 = __loadI64($l28);
$t74 = !__ltu64($l20, $t73);
if ($t74) { break 10; }
$l12 = __add64($l12, 1);
$t75 = __loadI32($l22);
$t76 = __loadF64((($t75 + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l13 = $l13 + ($l4 + $t76);
$l32 = 1;
$t77 = __loadI32($l27);
$t78 = __loadI3216U((($t77 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l34 = $t78;
$l33 = $l1;
continue 5;
} while (false);
$t79 = ($l0 < 95);
if ($t79) { break 1; }
F120::run(($l7 + 80) & 0xFFFFFFFF, $l2, $l12);
$t80 = __loadI64($l7 + 88);
$l12 = $t80;
$t81 = __loadI32($l7 + 80);
$l1 = $t81;
$t82 = F82::run($l1);
$t83 = $t82 & 1;
if ($t83) { continue 4; }
$l35 = 0;
$l20 = $l12;
$t84 = F79::run($l8, $l1);
$l36 = $t84;
$l0 = $l36;
$t85 = $l17 & ((int)(__ltu64($l12, $l18)));
if ($t85) { break 2; }
break 3;
} while (false);
__storeI32($l7 + 80, $l1);
$l12 = __add64($l12, 1);
__storeI64($l7 + 88, $l12);
$t86 = __loadI64($l28);
$t87 = !__ltu64($l20, $t86);
if ($t87) { break 9; }
$t88 = __loadI32($l27);
$t89 = __loadI3216U((($t88 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l36 = $t89;
do {
$t90 = $l17 & ((int)(__ltu64($l12, $l18)));
if ($t90) { break 1; }
$l20 = $l12;
$l35 = $l1;
$l0 = $l36;
break 3;
} while (false);
$l35 = $l1;
$l20 = $l12;
$l0 = $l36;
$t91 = F1271::run($l8, $l1);
$t92 = (($t91 & 1) === 0);
if ($t92) { break 2; }
} while (false);
F120::run(($l7 + 64) & 0xFFFFFFFF, $l2, $l12);
$t93 = __loadI64($l7 + 72);
$l37 = $t93;
$t94 = __loadI32($l7 + 64);
$t95 = F79::run($l8, $t94);
$l0 = (($l36 << (16 & 31)) & 0xFFFFFFFF) | ($t95 & 65535);
do {
$t96 = !__ltu64($l37, $l18);
if ($t96) { break 1; }
$t97 = __loadI64($l25);
$t98 = ($t97 === 0);
if ($t98) { break 1; }
F120::run(($l7 + 48) & 0xFFFFFFFF, $l2, $l37);
$t99 = __loadI64($l7 + 56);
$l20 = $t99;
$t100 = __loadI32($l7 + 48);
$t101 = F79::run($l8, $t100);
$l39 = $t101;
$t102 = __loadI32($l26);
$t103 = __loadI64($l25);
$l38 = $t103;
$t104 = F881::run((($l38 === 0)) ? 1298368 : $t102, $l38, $l0, $l39);
$l38 = $t104;
$t105 = (($l38 & 255) !== 1);
if ($t105) { break 1; }
$l0 = ((__shru64($l38, 16)) & 0xFFFFFFFF);
$l35 = 0;
break 2;
} while (false);
$t106 = __loadI32($l24);
$t107 = __loadI64($l23);
$l20 = $t107;
F1269::run($l7, (($l20 === 0)) ? 1298368 : $t106, $l20, $l0);
do {
$t108 = __loadI64($l7);
$t109 = (($t108 & 255) === 1);
if ($t109) { break 1; }
$l20 = $l12;
$l0 = $l36;
break 2;
} while (false);
$t110 = __loadI64($l7 + 8);
$l0 = ($t110 & 0xFFFFFFFF);
$l35 = 0;
$l20 = $l37;
} while (false);
do {
$t111 = (($l11 & ((int)(($l20 === $l12)))) !== 1);
if ($t111) { break 1; }
$t112 = F962::run($l8, $l1, $l36, $l6);
$l0 = $t112;
$l35 = ((($l0 & 65535) === ($l36 & 65535))) ? $l35 : 0;
} while (false);
do {
$t113 = ((($l32 & $l19) & 1) === 0);
if ($t113) { break 1; }
$t114 = F1272::run($l8, ((($l33 & 255) << (8 & 31)) & 0xFFFFFFFF) | $l35, (($l34 << (16 & 31)) & 0xFFFFFFFF) | ($l0 & 65535));
$l3 = $t114;
$t115 = ($l3 == (0.0));
if ($t115) { break 1; }
$l13 = $l13 + ($l9 * (__fdiv($l3, (1000.0))));
} while (false);
do {
do {
$t116 = $l10;
if ($t116) { break 1; }
$t117 = F1266::run($l8, $l0, $l21);
$l3 = $t117;
break 2;
} while (false);
$t118 = F1267::run($l8, $l0);
$l3 = $l16 * ((float)($t118 & 65535));
} while (false);
$l13 = $l13 + ($l4 + $l3);
$l32 = 1;
$l33 = $l35;
$l34 = $l0;
$l12 = $l20;
continue 1;
}
} while (false);
F1288::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
do {
$t119 = __loadI64($l7 + 16);
$t120 = ($t119 !== 1);
if ($t120) { break 1; }
$t121 = __loadI64($l7 + 24);
$l13 = \unpack('e', \pack('q', $t121))[1];
break 8;
} while (false);
$l1 = (($l1 < 14)) ? (($l1 + 4294967295) & 0xFFFFFFFF) : 4294967295;
$l0 = (($l1 < 13)) ? (($l1 + 1) & 0xFFFFFFFF) : 0;
$t122 = __loadI64($l2 + 16);
$l12 = $t122;
$t123 = __loadI64($l2 + 8);
$l18 = (($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t123;
$l13 = 0.0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t124 = !__ltu64($l12, $l18);
if ($t124) { break 8; }
F120::run(($l7 + 32) & 0xFFFFFFFF, $l2, $l12);
$t125 = __loadI64($l7 + 40);
$l12 = $t125;
$t126 = __loadI32($l7 + 32);
$l1 = $t126;
$t127 = F82::run($l1);
$t128 = $t127 & 1;
if ($t128) { continue 1; }
$t129 = F1268::run($l0, $l1);
$l13 = $l13 + ($l4 + ($l3 * (__fdiv(((float)($t129 & 65535)), (1000.0)))));
continue 1;
}
} while (false);
F45::run(1518329528, 245);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1518329528, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1518329528, 283);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1518329528, 291);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1518329528, 339);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1518329528, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 176) & 0xFFFFFFFF;
return $l13;
}
}
