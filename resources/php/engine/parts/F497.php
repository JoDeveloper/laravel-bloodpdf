<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F497 {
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
$l40 = 0;
$l41 = 0.0;
$l42 = 0.0;
$l43 = 0.0;
$l44 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 5744) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __loadI64($l1 + 264);
$l8 = $l3;
$t1 = !__ltu64($l8, $t0);
if ($t1) { break 1; }
do {
do {
do {
$t2 = __loadI32($l1 + 256);
$l9 = ($t2 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t3 = __loadI64((($l9 + 2520) & 0xFFFFFFFF));
$l10 = $t3;
$t4 = __loadI64((($l9 + 2512) & 0xFFFFFFFF));
$t5 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t4) === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l9 + 2536);
$l11 = $t6;
break 2;
} while (false);
$t7 = __loadI64($l9 + 2536);
$l11 = $t7;
$l12 = 424;
$l10 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = __add64($l10, 1);
$t8 = ($l11 === $l10);
if ($t8) { break 3; }
$t9 = __loadI32($l9 + 2528);
$l13 = ($t9 + $l12) & 0xFFFFFFFF;
$l12 = ($l12 + 440) & 0xFFFFFFFF;
$t10 = __loadI64($l13);
$l14 = $t10;
$t11 = __loadI64((($l13 + 4294967288) & 0xFFFFFFFF));
$t12 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t11) === 0);
if ($t12) { continue 1; }
break;
}
} while (false);
$l15 = ($l0 + 24) & 0xFFFFFFFF;
$l16 = ($l7 + 1504) & 0xFFFFFFFF;
$l17 = ($l7 + 432) & 0xFFFFFFFF;
$l18 = ($l7 + 376) & 0xFFFFFFFF;
$l19 = ($l7 + 480) & 0xFFFFFFFF;
__storeI64($l7 + 1984, 0);
__storeI64($l7 + 1976, 0);
__storeI64($l7 + 1968, 0);
__storeI64($l7 + 1944, 0);
__storeI64($l7 + 1952, 0);
__storeI64($l7 + 1960, 0);
__storeI328($l7 + 1496, 0);
$l20 = __add64($l11, 1);
$l21 = ($l1 + 3128) & 0xFFFFFFFF;
$l22 = ($l1 + 2176) & 0xFFFFFFFF;
$l23 = ($l7 + 3535) & 0xFFFFFFFF;
$l24 = (($l7 + 512) & 0xFFFFFFFF) | 1;
$l25 = ($l7 + 5648) & 0xFFFFFFFF;
$l26 = ((($l7 + 5632) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l27 = ((($l7 + 512) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l28 = ((($l7 + 616) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
$l29 = ((($l7 + 1056) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF;
$l30 = ((($l7 + 1056) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l31 = ((($l7 + 616) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l32 = ((($l7 + 616) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l33 = ((($l7 + 1056) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l34 = 4294967292;
$l9 = 4294966856;
$l35 = ($l7 + 506) & 0xFFFFFFFF;
$l36 = ($l7 + 565) & 0xFFFFFFFF;
$l13 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t13 = ($l20 === $l10);
if ($t13) { break 1; }
$t14 = __loadI64($l1 + 264);
$t15 = __ltu64($l8, $t14);
if ($t15) { break 2; }
F48::run(1285864188, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t16 = (($l13 & 255) !== 1);
if ($t16) { break 1; }
F2098::run(($l7 + 1496) & 0xFFFFFFFF);
} while (false);
$t17 = __loadI64($l7 + 1984);
__storeI64($l0 + 16, $t17);
$t18 = __loadI64($l7 + 1976);
__storeI64($l0 + 8, $t18);
$t19 = __loadI64($l7 + 1968);
__storeI64($l0, $t19);
$t20 = __loadI64($l7 + 1944);
__storeI64($l15, $t20);
$t21 = __loadI64($l7 + 1952);
__storeI64($l15 + 8, $t21);
$t22 = __loadI64($l7 + 1960);
__storeI64($l15 + 16, $t22);
break 5;
} while (false);
$t23 = __loadI32($l1 + 256);
$l12 = ($t23 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$l37 = (int)(($l10 === 0));
$t24 = $l37;
if ($t24) { break 1; }
$t25 = __loadI64($l12 + 2536);
$t26 = __ltu64((__add64($l10, -1)), $t25);
if ($t26) { break 2; }
F48::run(1285864188, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l7 + 52, 0);
$t27 = __loadI64($l12 + 2520);
$l11 = $t27;
$l38 = (int)(($l11 === 0));
$l14 = ($l38) ? 0 : -5764607523034234880;
__storeI64($l7 + 64, $l14);
$t28 = __loadI32($l12 + 2504);
$l39 = (int)(($l11 < -6917529027641081856));
__storeI32($l7 + 48, ($l39) ? (($l12 + 2504) & 0xFFFFFFFF) : $t28);
$t29 = __loadI64($l12 + 2512);
$l11 = ($l39) ? ((__shru64($l11, 56)) & 31) : $t29;
__storeI64($l7 + 56, $l11);
$t30 = $l38;
if ($t30) { break 2; }
break 3;
} while (false);
__storeI32($l7 + 52, 0);
$t31 = __loadI32($l12 + 2528);
$l38 = ($t31 + $l9) & 0xFFFFFFFF;
$t32 = __loadI64((($l38 + 424) & 0xFFFFFFFF));
$l11 = $t32;
$l39 = (int)(($l11 === 0));
$l14 = ($l39) ? 0 : -5764607523034234880;
__storeI64($l7 + 64, $l14);
$l40 = ($l38 + 408) & 0xFFFFFFFF;
$t33 = __loadI32($l40);
$t34 = $l40;
$l40 = (int)(($l11 < -6917529027641081856));
__storeI32($l7 + 48, ($l40) ? $t34 : $t33);
$t35 = __loadI64((($l38 + 416) & 0xFFFFFFFF));
$l11 = ($l40) ? ((__shru64($l11, 56)) & 31) : $t35;
__storeI64($l7 + 56, $l11);
$t36 = ($l39 === 0);
if ($t36) { break 2; }
} while (false);
$l38 = 1;
break 2;
} while (false);
F73::run(($l7 + 48) & 0xFFFFFFFF);
$t37 = __loadI64($l7 + 64);
$l14 = $t37;
$l38 = (int)(($l14 < 1));
$t38 = __loadI64($l7 + 56);
$l11 = $t38;
} while (false);
$l14 = (($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $l11;
do {
$t39 = $l38;
if ($t39) { break 1; }
F64::run(($l7 + 48) & 0xFFFFFFFF);
} while (false);
do {
do {
$t40 = ($l14 !== 0);
if ($t40) { break 1; }
F133::run(($l7 + 1944) & 0xFFFFFFFF, 4294967295);
$l12 = $l13 & 255;
$l13 = 0;
$t41 = ($l12 !== 1);
if ($t41) { break 2; }
F2098::run(($l7 + 1496) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t42 = $l37;
if ($t42) { break 1; }
$t43 = __loadI64($l12 + 2536);
$t44 = !__ltu64((__add64($l10, -1)), $t43);
if ($t44) { break 2; }
$t45 = __loadI32($l12 + 2528);
__copy($__bloodpdfEngineM, ($l7 + 72) & 0xFFFFFFFF, ($t45 + $l9) & 0xFFFFFFFF, 440);
F2099::run(($l7 + 72) & 0xFFFFFFFF);
break 5;
} while (false);
$t46 = __loadI64($l12 + 2520);
__storeI64($l19 + 16, $t46);
$t47 = __loadI64($l12 + 2504);
__storeI64($l19, $t47);
$t48 = __loadI64($l12 + 2512);
__storeI64($l19 + 8, $t48);
__storeI328($l7 + 312, 0);
__storeI328($l7 + 72, 0);
__storeI328($l7 + 232, 0);
$t49 = __loadI64($l7 + 496);
$l14 = $t49;
$t50 = ($l14 > 0);
if ($t50) { break 2; }
$t51 = ($l14 === -5764607523034234880);
if ($t51) { break 2; }
break 3;
} while (false);
F48::run(1285864188, 100);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F73::run($l19);
} while (false);
__copy($__bloodpdfEngineM, $l18, ($l12 + 1080) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, $l17, ($l12 + 1232) & 0xFFFFFFFF, 48);
$t52 = __loadI328U((($l12 + 3034) & 0xFFFFFFFF));
__storeI328($l35, $t52);
$t53 = __loadI3216U($l12 + 3032);
__storeI3216($l7 + 504, $t53);
$t54 = __loadI328U($l12 + 3109);
__storeI328($l7 + 508, $t54);
$t55 = __loadI328U($l12 + 3110);
__storeI328($l7 + 507, $t55);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 1056) & 0xFFFFFFFF, ($l7 + 72) & 0xFFFFFFFF, 440);
do {
do {
$t56 = (($l13 & 255) === 0);
if ($t56) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 616) & 0xFFFFFFFF, $l16, 440);
do {
$t57 = __loadI64($l7 + 1480);
$l14 = $t57;
$t58 = __loadI64($l7 + 1472);
$l12 = (int)(($l14 < -6917529027641081856));
$l11 = ($l12) ? ((__shru64($l14, 56)) & 31) : $t58;
$t59 = __loadI64($l7 + 1040);
$l14 = $t59;
$t60 = __loadI64($l7 + 1032);
$l13 = (int)(($l14 < -6917529027641081856));
$t61 = ($l11 !== (($l13) ? ((__shru64($l14, 56)) & 31) : $t60));
if ($t61) { break 1; }
do {
$t62 = ($l11 === 0);
if ($t62) { break 1; }
$t63 = __loadI32($l7 + 1464);
$t64 = __loadI32($l7 + 1024);
$t65 = F21::run(($l12) ? $l33 : $t63, ($l13) ? $l32 : $t64, ($l11 & 0xFFFFFFFF));
$t66 = $t65;
if ($t66) { break 2; }
} while (false);
$t67 = __loadI328U($l7 + 1491);
$t68 = __loadI328U($l7 + 1051);
$t69 = ($t67 !== $t68);
if ($t69) { break 1; }
$t70 = __loadI328U($l7 + 1408);
$t71 = __loadI328U($l7 + 968);
$t72 = ($t70 !== $t71);
if ($t72) { break 1; }
$t73 = F166::run($l30, $l31);
$t74 = (($t73 & 1) === 0);
if ($t74) { break 1; }
$t75 = F166::run($l29, $l28);
$l12 = $t75;
F1015::run($l16);
$t76 = (($l12 & 1) === 0);
if ($t76) { break 2; }
do {
do {
$l14 = __add64($l10, -1);
$t77 = __ltu64($l10, $l14);
if ($t77) { break 1; }
$t78 = __loadI64($l7 + 1952);
$t79 = !__ltu64($l14, $t78);
if ($t79) { break 2; }
$t80 = __loadI32($l7 + 1944);
$l12 = $t80;
$t81 = __loadI32((($l12 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t82 = ($t81 === 4294967295);
if ($t82) { break 4; }
$t83 = __loadI32((($l12 + $l34) & 0xFFFFFFFF));
F133::run(($l7 + 1944) & 0xFFFFFFFF, $t83);
break 5;
} while (false);
F45::run(1285864188, 164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1285864188, 162);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1015::run($l16);
} while (false);
do {
do {
do {
do {
$t84 = __loadI328U($l7 + 1491);
$t85 = $t84;
if ($t85 === 0) { break 1; } elseif ($t85 === 1) { break 2; } else { break 3; }
} while (false);
$t86 = F152::run(0.0, $l4);
$l41 = $t86;
$l42 = $l5;
break 3;
} while (false);
$t87 = __loadF64($l6 + 88);
$t88 = __loadF64($l6 + 72);
$t89 = F152::run(0.0, ($l4 - $t87) - $t88);
$l41 = $t89;
$t90 = __loadF64($l6 + 64);
$t91 = __loadF64($l6 + 80);
$l42 = ($l5 - $t90) - $t91;
break 2;
} while (false);
$t92 = __loadF64($l6 + 88);
$t93 = __loadF64($l6 + 72);
$t94 = __loadF64($l6 + 56);
$t95 = __loadF64($l6 + 40);
$t96 = F152::run(0.0, ((($l4 - $t92) - $t93) - $t94) - $t95);
$l41 = $t96;
$t97 = __loadF64($l6 + 64);
$t98 = __loadF64($l6 + 80);
$t99 = __loadF64($l6 + 32);
$t100 = __loadF64($l6 + 48);
$l42 = ((($l5 - $t97) - $t98) - $t99) - $t100;
} while (false);
$t101 = F152::run(0.0, $l42);
$l42 = $t101;
__fill($__bloodpdfEngineM, ($l7 + 5320) & 0xFFFFFFFF, 0, 288);
do {
do {
do {
do {
do {
do {
do {
do {
$t102 = F381::run($l22, $l33);
$l11 = $t102;
$l14 = $l11 & 255;
$t103 = ($l14 !== 0);
if ($t103) { break 1; }
F1342::run(($l7 + 5632) & 0xFFFFFFFF, $l1, $l33, 1);
$t104 = __loadI328U($l7 + 5632);
$t105 = ($t104 === 0);
if ($t105) { break 3; }
do {
do {
do {
$t106 = __loadI328U($l7 + 5640);
$t107 = $t106;
if ($t107 === 0) { break 2; } elseif ($t107 === 1) { break 1; } else { break 3; }
} while (false);
$t108 = __loadI64($l25 + 16);
__storeI64($l7 + 5624, $t108);
$t109 = __loadI64($l25 + 8);
__storeI64($l7 + 5616, $t109);
$t110 = __loadI64($l25);
__storeI64($l7 + 5608, $t110);
F1344::run(($l7 + 5320) & 0xFFFFFFFF, ($l7 + 5608) & 0xFFFFFFFF);
do {
$t111 = __loadI64($l7 + 5624);
$t112 = ($t111 < 1);
if ($t112) { break 1; }
F64::run(($l7 + 5608) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 5040) & 0xFFFFFFFF, ($l7 + 5320) & 0xFFFFFFFF, 280);
do {
$t113 = __loadI64($l7 + 5600);
$l14 = $t113;
$t114 = (($l14 & 255) !== 1);
if ($t114) { break 1; }
$l12 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
F1345::run(($l7 + 3528) & 0xFFFFFFFF, ($l7 + 5040) & 0xFFFFFFFF, $l12, 1);
$t115 = __loadF64($l7 + 5024);
$l43 = $t115;
$t116 = F2100::run(($l7 + 5040) & 0xFFFFFFFF, $l12, 1246712);
$l13 = $t116;
$t117 = F2100::run(($l7 + 5040) & 0xFFFFFFFF, $l12, 1240032);
$l38 = $t117;
$t118 = __loadI328U($l7 + 1408);
$l37 = $t118;
$t119 = ((($l13 | $l38) & 1) === 0);
if ($t119) { break 5; }
$t120 = $l37 & 255;
if ($t120) { break 5; }
F1346::run(($l7 + 3528) & 0xFFFFFFFF);
F340::run(($l7 + 5040) & 0xFFFFFFFF);
break 6;
} while (false);
F340::run(($l7 + 5040) & 0xFFFFFFFF);
break 5;
} while (false);
$t121 = __loadI64($l33);
__storeI64($l7 + 3472, $t121);
$t122 = __loadI64($l33 + 8);
__storeI64($l7 + 3480, $t122);
$t123 = __loadI64($l33 + 16);
$l14 = $t123;
__storeI64($l7 + 3488, $l14);
$t124 = __loadI32($l7 + 5720);
$l12 = $t124;
$t125 = ($l14 > 0);
if ($t125) { break 5; }
$t126 = ($l14 === -5764607523034234880);
if ($t126) { break 5; }
break 6;
} while (false);
F289::run($l26);
break 3;
} while (false);
$t127 = ($l14 !== 1);
if ($t127) { break 2; }
$l12 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
break 5;
} while (false);
$t128 = __loadF64($l7 + 5016);
$l44 = $t128;
$t129 = __loadI328U($l7 + 5033);
$t130 = ($t129) ? $l44 : (($l38 & 1) ? (0.0) : $l42);
$l38 = (int)(($l43 > (0.001)));
$l44 = ($l38) ? $l44 : $t130;
$t131 = __loadF64($l7 + 5008);
$l43 = $t131;
$t132 = __loadI328U($l7 + 5032);
$l43 = ($l38) ? $l43 : (($t132) ? $l43 : (($l13 & 1) ? (0.0) : $l41));
do {
do {
do {
$t133 = $l38;
if ($t133) { break 1; }
$l13 = $l37 & 255;
$t134 = $l13;
if ($t134) { break 2; }
} while (false);
F986::run($l7, $l30, $l41, $l42, $l43, $l44);
$t135 = __loadF64($l7 + 8);
$l42 = $t135;
$t136 = __loadF64($l7);
$l41 = $t136;
break 2;
} while (false);
$t137 = ($l13 !== 3);
if ($t137) { break 1; }
F511::run(($l7 + 32) & 0xFFFFFFFF, $l30, $l41);
F511::run(($l7 + 16) & 0xFFFFFFFF, $l29, $l42);
$t138 = __loadF64($l7 + 40);
$t139 = __loadI64($l7 + 32);
$l41 = (($t139 === 0)) ? $l43 : $t138;
$t140 = __loadF64($l7 + 24);
$t141 = __loadI64($l7 + 16);
$l42 = (($t141 === 0)) ? $l44 : $t140;
} while (false);
do {
$t142 = ($l41 <= (0.0));
if ($t142) { break 1; }
$t143 = ($l42 <= (0.0));
if ($t143) { break 1; }
__storeI64($l7 + 3504, 0);
__storeI64($l7 + 3496, 0);
__storeF64($l7 + 3520, $l42);
__storeF64($l7 + 3512, $l41);
__copy($__bloodpdfEngineM, ($l7 + 1992) & 0xFFFFFFFF, ($l7 + 3528) & 0xFFFFFFFF, 1480);
__storeI328($l7 + 3528, 0);
F1346::run(($l7 + 3528) & 0xFFFFFFFF);
F1347::run($l27, $l1, $l2, ($l7 + 5040) & 0xFFFFFFFF, $l12, ($l7 + 3496) & 0xFFFFFFFF, 4278190080, ($l7 + 1992) & 0xFFFFFFFF);
F340::run(($l7 + 5040) & 0xFFFFFFFF);
__storeI648((((($l7 + 512) & 0xFFFFFFFF) + 55) & 0xFFFFFFFF), 0);
__storeI6416($l36, 0);
__storeI6432($l7 + 561, 0);
__storeI328($l7 + 560, 0);
__storeF64($l7 + 552, $l42);
__storeF64($l7 + 544, $l41);
__storeI328($l7 + 512, 1);
__copy($__bloodpdfEngineM, ($l7 + 3528) & 0xFFFFFFFF, $l24, 55);
break 6;
} while (false);
F1346::run(($l7 + 3528) & 0xFFFFFFFF);
F340::run(($l7 + 5040) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 512, 0);
break 5;
} while (false);
F73::run(($l7 + 3472) & 0xFFFFFFFF);
$t144 = __loadI64($l7 + 3488);
$l14 = $t144;
} while (false);
$t145 = __loadI32($l7 + 3472);
$t146 = __loadI32($l7 + 3476);
$t147 = __loadI64($l7 + 3480);
F384::run($l22, $t145, $t146, $t147, $l14, $l12);
F623::run($l21, $l25);
} while (false);
$t148 = __loadI32($l1 + 3128);
$t149 = __loadI64($l1 + 3136);
$l14 = $t149;
F1059::run(($l7 + 512) & 0xFFFFFFFF, $l12, $l30, $l41, $l42, (($l14 === 0)) ? 1298368 : $t148, $l14);
$t150 = __loadI328U($l7 + 512);
$l12 = $t150;
__copy($__bloodpdfEngineM, ($l7 + 3528) & 0xFFFFFFFF, $l24, 55);
$t151 = ($l12 === 0);
if ($t151) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 568) & 0xFFFFFFFF, $l23, 48);
$t152 = __loadI32($l7 + 1976);
F133::run(($l7 + 1944) & 0xFFFFFFFF, $t152);
$t153 = F74::run(($l7 + 1968) & 0xFFFFFFFF, 48, 2571728377);
__copy($__bloodpdfEngineM, $t153, ($l7 + 568) & 0xFFFFFFFF, 48);
break 2;
} while (false);
F133::run(($l7 + 1944) & 0xFFFFFFFF, 4294967295);
} while (false);
__copy($__bloodpdfEngineM, $l16, ($l7 + 1056) & 0xFFFFFFFF, 440);
$l13 = 1;
} while (false);
__storeI328($l7 + 1496, $l13);
$l10 = __add64($l10, 1);
$l9 = ($l9 + 440) & 0xFFFFFFFF;
$l34 = ($l34 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, $l0, 0, 48);
break 2;
} while (false);
F48::run(1285864188, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 5744) & 0xFFFFFFFF;
}
}
