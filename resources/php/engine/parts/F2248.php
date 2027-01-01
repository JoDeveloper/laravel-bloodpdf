<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2248 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l10 = ($__bloodpdfEngineG0 - 6304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$t0 = __loadI328U($l1);
$l11 = $t0;
$l12 = 0;
__storeI328($l1, 0);
do {
do {
do {
do {
$t1 = ($l11 === 0);
if ($t1) { break 1; }
__copy($__bloodpdfEngineM, ($l10 + 2888) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 2800);
$t2 = __loadI64($l1 + 7464);
$l13 = $t2;
__storeI64($l10 + 5968, 0);
__storeI32($l10 + 5976, 0);
do {
do {
$t3 = __loadI64($l10 + 5448);
$l14 = $t3;
$t4 = __ltu64($l13, $l14);
if ($t4) { break 1; }
$l15 = 0;
$l16 = 0;
$l17 = 0;
break 2;
} while (false);
$l18 = ($l13 & 0xFFFFFFFF);
$t5 = __loadI32($l10 + 5440);
$l11 = $t5;
do {
$t6 = __loadI64($l10 + 5456);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l10 + 5704, 0);
__storeI64($l10 + 5696, $l14);
__storeI32($l10 + 5692, 0);
__storeI32($l10 + 5688, $l11);
F906::run(($l10 + 5688) & 0xFFFFFFFF, $l14, $l14, 832343781);
__storeI32($l10 + 5444, 0);
$t8 = __loadI64($l10 + 5704);
__storeI64($l10 + 5456, $t8);
$t9 = __loadI64($l10 + 5696);
$l14 = $t9;
__storeI64($l10 + 5448, $l14);
$t10 = __loadI32($l10 + 5688);
$l11 = $t10;
__storeI32($l10 + 5440, $l11);
} while (false);
$l11 = ($l11 + (__mul32($l18, 584))) & 0xFFFFFFFF;
$t11 = __loadI32((($l11 + 252) & 0xFFFFFFFF));
$l12 = $t11;
$l18 = ($l11 + 248) & 0xFFFFFFFF;
$t12 = __loadI32($l18);
$l17 = $t12;
__storeI64($l18, 0);
$l18 = ($l11 + 256) & 0xFFFFFFFF;
$t13 = __loadI64($l18);
$l16 = $t13;
__storeI64($l18, 0);
$l11 = ($l11 + 264) & 0xFFFFFFFF;
$t14 = __loadI64($l11);
$l15 = $t14;
__storeI64($l11, 0);
} while (false);
__storeI64($l10 + 6000, $l15);
__storeI64($l10 + 5992, $l16);
__storeI32($l10 + 5988, $l12);
__storeI32($l10 + 5984, $l17);
$t15 = __loadI64($l3 + 8);
$l19 = $t15;
$t16 = __loadI32($l3);
$l20 = $t16;
__storeI64($l10 + 6280, 0);
__storeI64($l10 + 6288, 0);
__storeI64($l10 + 6296, 0);
$l18 = 4294967295;
do {
$t17 = __loadI64($l2 + 152);
$l21 = $t17;
$t18 = !__ltu64($l6, $l21);
if ($t18) { break 1; }
$t19 = __loadI32($l2 + 144);
$t20 = __loadI32((((($t19 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l18 = $t20;
} while (false);
$l22 = ($l1 + 1) & 0xFFFFFFFF;
$t21 = __loadI32($l1 + 4368);
$l23 = $t21;
$t22 = __loadI64($l1 + 4376);
$l24 = $t22;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l18;
$t23 = ($l11 === 4294967295);
if ($t23) { break 2; }
do {
$l25 = $l11;
$t24 = !__ltu64($l25, $l21);
if ($t24) { break 1; }
$t25 = __loadI32($l2 + 144);
$t26 = __loadI328U((((($t25 + (__mul32($l11, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t27 = ($t26 !== 1);
if ($t27) { break 1; }
$l26 = 0;
do {
$t28 = !__ltu64($l25, $l19);
if ($t28) { break 1; }
$t29 = __loadI6432U((($l20 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l26 = $t29;
} while (false);
$t30 = !__ltu64($l26, $l24);
if ($t30) { break 1; }
$t31 = __loadI328U((((($l23 + (__mul32((($l26 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t32 = ($t31 !== 13);
if ($t32) { break 1; }
F133::run(($l10 + 6280) & 0xFFFFFFFF, $l11);
$t33 = __loadI64($l2 + 152);
$l21 = $t33;
} while (false);
$l18 = 4294967295;
$t34 = !__ltu64($l25, $l21);
if ($t34) { continue 1; }
$t35 = __loadI32($l2 + 144);
$t36 = __loadI32((((($t35 + (__mul32($l11, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l18 = $t36;
continue 1;
}
} while (false);
$l18 = (int)(($l19 === 0));
$l11 = 0;
$l25 = 0;
do {
$t37 = __loadI64($l10 + 6288);
$l27 = $t37;
$t38 = ($l27 === 0);
if ($t38) { break 1; }
F285::run(($l10 + 64) & 0xFFFFFFFF, 32, $l27, 1051462785);
$t39 = __loadI32($l10 + 64);
$l11 = $t39;
$t40 = __loadI64($l10 + 72);
$l25 = $t40;
} while (false);
$l28 = ($l18) ? 1298624 : $l20;
__storeI64($l10 + 6272, $l25);
__storeI64($l10 + 6264, 0);
__storeI32($l10 + 6260, 0);
__storeI32($l10 + 6256, $l11);
__storeI64($l10 + 6232, 0);
__storeI64($l10 + 6240, 0);
__storeI64($l10 + 6248, 0);
$l29 = ((($l10 + 5688) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t41 = ($l27 === $l25);
if ($t41) { break 1; }
$t42 = __loadI64($l10 + 6288);
$t43 = __ltu64($l25, $t42);
if ($t43) { break 2; }
F48::run(525731392, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t44 = __loadI64($l10 + 6296);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI6432U($l10 + 6280);
F85::run($t46);
} while (false);
$t47 = __loadI64($l10 + 6236);
__storeI64($l10 + 5968, $t47);
$t48 = __loadI32($l10 + 6244);
__storeI32($l10 + 5976, $t48);
$t49 = __loadI32($l10 + 6232);
$l30 = $t49;
$t50 = __loadI64($l10 + 6272);
$l16 = $t50;
$t51 = __loadI64($l10 + 6264);
$l25 = $t51;
$t52 = __loadI32($l10 + 6260);
$l31 = $t52;
$t53 = __loadI32($l10 + 6256);
$l18 = $t53;
$t54 = __loadI64($l10 + 6248);
$l21 = $t54;
$t55 = __loadI32($l10 + 5976);
__storeI32($l10 + 6080, $t55);
$t56 = __loadI64($l10 + 5968);
__storeI64($l10 + 6072, $t56);
__storeI32($l10 + 5976, 0);
__storeI64($l10 + 5968, 0);
$t57 = !__ltu64($l13, $l14);
if ($t57) { break 4; }
$t58 = __loadI32($l10 + 5440);
$l11 = $t58;
do {
$t59 = __loadI64($l10 + 5456);
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l10 + 5704, 0);
__storeI64($l10 + 5696, $l14);
__storeI32($l10 + 5692, 0);
__storeI32($l10 + 5688, $l11);
F906::run(($l10 + 5688) & 0xFFFFFFFF, $l14, $l14, 832343781);
__storeI32($l10 + 5444, 0);
$t61 = __loadI64($l10 + 5704);
__storeI64($l10 + 5456, $t61);
$t62 = __loadI64($l10 + 5696);
$l14 = $t62;
__storeI64($l10 + 5448, $l14);
$t63 = __loadI32($l10 + 5688);
$l11 = $t63;
__storeI32($l10 + 5440, $l11);
} while (false);
$l6 = ($l11 + (__mul32((($l13 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
$l11 = ($l6 + 248) & 0xFFFFFFFF;
do {
$t64 = __loadI64((($l6 + 264) & 0xFFFFFFFF));
$t65 = ($t64 === 0);
if ($t65) { break 1; }
$t66 = __loadI6432U($l11);
F85::run($t66);
} while (false);
$t67 = __loadI64($l10 + 6000);
__storeI64($l11 + 16, $t67);
$t68 = __loadI64($l10 + 5992);
__storeI64($l11 + 8, $t68);
$t69 = __loadI64($l10 + 5984);
__storeI64($l11, $t69);
break 5;
} while (false);
$l21 = 0;
do {
$t70 = __loadI32($l10 + 6280);
$l32 = ($l25 & 0xFFFFFFFF);
$t71 = __loadI32((($t70 + (($l32 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l33 = $t71;
$l26 = $l33;
$t72 = !__ltu64($l26, $l19);
if ($t72) { break 1; }
$t73 = __loadI6432U((($l20 + (($l33 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t73;
} while (false);
$l34 = 0;
do {
$t74 = !__ltu64($l21, $l24);
if ($t74) { break 1; }
$t75 = __loadI328U((((($l23 + (__mul32((($l21 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3041) & 0xFFFFFFFF));
$l34 = (int)(($t75 === 2));
} while (false);
__storeI64($l10 + 6224, 0);
__storeI64($l10 + 6216, 0);
__storeI64($l10 + 6208, 0);
$l11 = 4294967295;
do {
$t76 = __loadI64($l2 + 152);
$l21 = $t76;
$t77 = !__ltu64($l26, $l21);
if ($t77) { break 1; }
$t78 = __loadI32($l2 + 144);
$t79 = __loadI32((((($t78 + (__mul32($l33, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l11 = $t79;
} while (false);
$l35 = __add64($l25, 1);
$l36 = __sub64($l27, $l25);
$t80 = __loadI32($l1 + 4368);
$l23 = $t80;
$l25 = 0;
$t81 = __loadI64($l10 + 6240);
$l37 = $t81;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$l18 = $l11;
$t82 = ($l18 === 4294967295);
if ($t82) { break 1; }
$l26 = $l18;
$t83 = !__ltu64($l26, $l21);
if ($t83) { break 4; }
do {
$t84 = __loadI32($l2 + 144);
$t85 = __loadI328U((((($t84 + (__mul32($l18, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t86 = ($t85 + 4294967295) & 0xFFFFFFFF;
if ($t86 === 0) { break 1; } elseif ($t86 === 1) { break 3; } else { break 5; }
} while (false);
$l21 = 0;
do {
$t87 = !__ltu64($l26, $l19);
if ($t87) { break 1; }
$t88 = __loadI6432U((($l20 + (($l18 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t88;
} while (false);
do {
do {
$t89 = __ltu64($l21, $l24);
if ($t89) { break 1; }
$l31 = 3;
$l11 = 0;
break 2;
} while (false);
$l11 = ($l23 + (__mul32((($l21 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t90 = __loadI328U((($l11 + 3058) & 0xFFFFFFFF));
$l31 = $t90;
$t91 = __loadI328U((($l11 + 3035) & 0xFFFFFFFF));
$l11 = $t91;
} while (false);
do {
do {
do {
do {
do {
$t92 = F486::run($l2, $l18, 1248432);
$t93 = $t92 & 1;
if ($t93) { break 1; }
$t94 = F486::run($l2, $l18, 1247952);
$t95 = (($t94 & 1) === 0);
if ($t95) { break 2; }
$t96 = (((($l11 + 4294967292) & 0xFFFFFFFF) & 255) >= 4);
if ($t96) { break 2; }
break 3;
} while (false);
$t97 = (((($l11 + 4294967292) & 0xFFFFFFFF) & 255) < 4);
if ($t97) { break 2; }
} while (false);
$t98 = 0;
if ($t98) { break 1; }
$l11 = $l11 & 255;
$t99 = ($l11 !== 14);
if ($t99) { break 2; }
} while (false);
$t100 = __loadI64($l10 + 6240);
$l38 = $t100;
$t101 = __ltu64($l37, $l38);
if ($t101) { break 2; }
$l38 = $l37;
break 5;
} while (false);
$t102 = ($l11 === 20);
if ($t102) { break 5; }
F133::run(($l10 + 6232) & 0xFFFFFFFF, $l18);
break 5;
} while (false);
$l21 = (__ltu64($l16, $l25)) ? $l25 : $l16;
$l6 = ($l25 & 0xFFFFFFFF);
$l11 = ($l17 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t103 = ($l21 !== $l25);
if ($t103) { break 1; }
$l6 = ($l21 & 0xFFFFFFFF);
break 2;
} while (false);
$t104 = __loadI3216U($l11);
$t105 = $t104;
if ($t105) { break 2; }
$l21 = $l25;
} while (false);
__storeI32($l10 + 6124, 65537);
__storeI32($l10 + 6108, $l6);
__storeI3216($l10 + 6128, 259);
__storeI32($l10 + 6112, $l32);
__storeI6432($l10 + 6120, __sub64($l38, $l37));
$l11 = ($l37 & 0xFFFFFFFF);
__storeI32($l10 + 6116, $l11);
$t106 = __loadI32($l10 + 6232);
$t107 = __loadI32((($t106 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l10 + 6104, $t107);
F1869::run(($l10 + 6208) & 0xFFFFFFFF, ($l10 + 6104) & 0xFFFFFFFF);
$l25 = __add64($l21, 1);
$t108 = ($l25 === 0);
if ($t108) { break 3; }
break 6;
} while (false);
$l11 = ($l11 + 2) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
continue 1;
}
} while (false);
F45::run(525731392, 270);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t109 = __loadI64($l10 + 6240);
$l21 = $t109;
$t110 = !__ltu64($l37, $l21);
if ($t110) { break 1; }
$l11 = ($l25 & 0xFFFFFFFF);
$l18 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l26 = (__ltu64($l16, $l25)) ? $l25 : $l16;
$l25 = __sub64($l26, $l25);
$l11 = ($l17 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t111 = ($l25 !== 0);
if ($t111) { break 1; }
$l18 = ($l26 & 0xFFFFFFFF);
break 3;
} while (false);
$l25 = __add64($l25, -1);
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$t112 = __loadI3216U($l11);
$l6 = $t112;
$l11 = ($l11 + 2) & 0xFFFFFFFF;
$t113 = $l6;
if ($t113) { continue 1; }
break;
}
} while (false);
__storeI32($l10 + 6064, 65537);
__storeI32($l10 + 6048, $l18);
__storeI3216($l10 + 6068, 259);
__storeI32($l10 + 6052, $l32);
__storeI6432($l10 + 6060, __sub64($l21, $l37));
$l11 = ($l37 & 0xFFFFFFFF);
__storeI32($l10 + 6056, $l11);
$t114 = __loadI32($l10 + 6232);
$t115 = __loadI32((($t114 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI32($l10 + 6044, $t115);
F1869::run(($l10 + 6208) & 0xFFFFFFFF, ($l10 + 6044) & 0xFFFFFFFF);
} while (false);
$l25 = 0;
$l21 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l25 & 0xFFFFFFFF);
$l18 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l11 = ($l17 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t116 = ($l16 === $l25);
if ($t116) { break 2; }
$l18 = ($l18 + 1) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
$t117 = __loadI3216U($l11);
$l6 = $t117;
$l11 = ($l11 + 2) & 0xFFFFFFFF;
$t118 = ($l6 === 0);
if ($t118) { continue 1; }
break;
}
do {
$t119 = ($l15 !== 0);
if ($t119) { break 1; }
__storeI64($l10 + 6024, 0);
__storeI64($l10 + 6016, $l21);
$l12 = 0;
__storeI32($l10 + 6012, 0);
__storeI32($l10 + 6008, $l17);
F1300::run(($l10 + 6008) & 0xFFFFFFFF, $l21, $l21, 1051462785);
$t120 = __loadI64($l10 + 6024);
$l15 = $t120;
$t121 = __loadI64($l10 + 6016);
$l21 = $t121;
$t122 = __loadI32($l10 + 6008);
$l17 = $t122;
} while (false);
__storeI3216((($l17 + (($l18 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), ($l6 + 4294967295) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
__storeI64($l10 + 6000, $l15);
__storeI32($l10 + 5984, $l17);
__storeI64($l10 + 5992, $l21);
__storeI32($l10 + 5988, $l12);
$t123 = __loadI64($l10 + 6224);
__storeI64($l10 + 6024, $t123);
$t124 = __loadI64($l10 + 6216);
__storeI64($l10 + 6016, $t124);
$t125 = __loadI64($l10 + 6208);
__storeI64($l10 + 6008, $t125);
__storeI328($l10 + 6036, $l34);
__storeI32($l10 + 6032, $l33);
F1781::run(($l10 + 6256) & 0xFFFFFFFF, ($l10 + 6008) & 0xFFFFFFFF);
$l16 = $l21;
$l25 = $l35;
continue 5;
} while (false);
F474::run(($l10 + 40) & 0xFFFFFFFF, $l2, $l18);
$t126 = __loadI64($l10 + 56);
$l21 = $t126;
__storeI64($l10 + 6152, $l21);
$t127 = __loadI64($l10 + 48);
__storeI64($l10 + 6144, $t127);
$t128 = __loadI64($l10 + 40);
__storeI64($l10 + 6136, $t128);
$t129 = F1177::run(($l10 + 6136) & 0xFFFFFFFF);
$l11 = $t129;
do {
$t130 = ($l21 < 1);
if ($t130) { break 1; }
F64::run(($l10 + 6136) & 0xFFFFFFFF);
} while (false);
$t131 = $l11 & 1;
if ($t131) { break 2; }
F133::run(($l10 + 6232) & 0xFFFFFFFF, $l18);
break 2;
} while (false);
$l21 = (__ltu64($l16, $l25)) ? $l25 : $l16;
$l11 = ($l17 + (((($l25 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t132 = ($l21 === $l25);
if ($t132) { break 1; }
$t133 = __loadI3216U($l11);
$t134 = $t133;
if ($t134) { break 2; }
$l21 = $l25;
} while (false);
$t135 = F1988::run($l2, $l18, 1232960);
$l39 = $t135;
F673::run(($l10 + 5688) & 0xFFFFFFFF, $l2, $l18, 1232720);
do {
do {
$t136 = __loadI328U($l10 + 5688);
$t137 = $t136;
if ($t137) { break 1; }
$l40 = 1;
break 2;
} while (false);
$t138 = __loadI64($l29 + 16);
__storeI64($l10 + 6200, $t138);
$t139 = __loadI64($l29 + 8);
__storeI64($l10 + 6192, $t139);
$t140 = __loadI64($l29);
__storeI64($l10 + 6184, $t140);
F65::run(($l10 + 16) & 0xFFFFFFFF, ($l10 + 6184) & 0xFFFFFFFF);
$t141 = __loadI64($l10 + 32);
$l25 = $t141;
$t142 = __loadI64($l10 + 24);
$l37 = $t142;
$t143 = __loadI32($l10 + 20);
$l11 = $t143;
$t144 = __loadI32($l10 + 16);
$l6 = $t144;
do {
$t145 = __loadI64($l10 + 6200);
$t146 = ($t145 < 1);
if ($t146) { break 1; }
F64::run(($l10 + 6184) & 0xFFFFFFFF);
} while (false);
__storeI64($l10 + 6168, $l37);
__storeI32($l10 + 6164, $l11);
__storeI32($l10 + 6160, $l6);
__storeI64($l10 + 6176, $l25);
F1563::run($l10, ($l10 + 6160) & 0xFFFFFFFF);
$t147 = __loadI64($l10 + 8);
$l37 = $t147;
$t148 = __loadI64($l10);
$l41 = $t148;
do {
$t149 = ($l25 < 1);
if ($t149) { break 1; }
F64::run(($l10 + 6160) & 0xFFFFFFFF);
} while (false);
$l40 = 1;
$t150 = ($l41 !== 1);
if ($t150) { break 1; }
$l40 = $l36;
do {
do {
$t151 = ($l37 === 0);
if ($t151) { break 1; }
$l41 = 65534;
$l40 = $l37;
$t152 = __ltu64(65534, $l37);
if ($t152) { break 2; }
} while (false);
$l41 = $l40;
$t153 = __ltu64($l40, 2);
if ($t153) { break 2; }
} while (false);
$l25 = __add64($l21, $l39);
$t154 = __ltu64($l25, $l21);
if ($t154) { break 4; }
do {
$t155 = !__ltu64($l16, $l25);
if ($t155) { break 1; }
F926::run(($l10 + 5984) & 0xFFFFFFFF, __sub64($l25, $l16));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t156 = __loadI64($l10 + 5992);
$l16 = $t156;
$t157 = !__ltu64($l16, $l25);
if ($t157) { break 2; }
$t158 = F74::run(($l10 + 5984) & 0xFFFFFFFF, 2, 1051462785);
__storeI3216($t158, 0);
continue 1;
}
} while (false);
$t159 = __loadI32($l10 + 5988);
$l12 = $t159;
$t160 = __loadI64($l10 + 6000);
$l15 = $t160;
$t161 = __loadI32($l10 + 5984);
$l17 = $t161;
} while (false);
$l37 = (__ltu64($l25, $l21)) ? $l21 : $l25;
$l40 = (__ltu64($l41, 65534)) ? $l41 : 65534;
$l42 = ($l40 & 0xFFFFFFFF);
$l30 = $l42 & 65535;
$l25 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = ($l25 & 0xFFFFFFFF);
$l6 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l11 = ($l17 + (($l11 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t162 = ($l37 === $l25);
if ($t162) { break 2; }
$t163 = !__ltu64($l25, $l16);
if ($t163) { break 8; }
$l25 = __add64($l25, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t164 = __loadI3216U($l11);
$l43 = $t164;
$l11 = ($l11 + 2) & 0xFFFFFFFF;
$t165 = ($l43 >= $l30);
if ($t165) { continue 1; }
break;
}
do {
$t166 = ($l15 !== 0);
if ($t166) { break 1; }
__storeI64($l10 + 6024, 0);
__storeI64($l10 + 6016, $l16);
$l12 = 0;
__storeI32($l10 + 6012, 0);
__storeI32($l10 + 6008, $l17);
F1300::run(($l10 + 6008) & 0xFFFFFFFF, $l16, $l16, 1051462785);
$t167 = __loadI64($l10 + 6024);
$l15 = $t167;
$t168 = __loadI64($l10 + 6016);
$l16 = $t168;
$t169 = __loadI32($l10 + 6008);
$l17 = $t169;
} while (false);
__storeI3216((($l17 + (($l6 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l42);
continue 2;
} while (false);
break;
}
__storeI64($l10 + 6000, $l15);
__storeI64($l10 + 5992, $l16);
__storeI32($l10 + 5984, $l17);
__storeI32($l10 + 5988, $l12);
} while (false);
__storeI6416($l10 + 6094, $l40);
__storeI32($l10 + 6072, $l18);
__storeI328($l10 + 6097, 0);
__storeI328($l10 + 6096, $l31);
__storeI32($l10 + 6080, $l32);
__storeI64($l10 + 6084, 0);
__storeI6432($l10 + 6076, $l21);
__storeI6416($l10 + 6092, $l39);
F1869::run(($l10 + 6208) & 0xFFFFFFFF, ($l10 + 6072) & 0xFFFFFFFF);
do {
$l25 = __add64($l21, $l39);
$t170 = !__ltu64($l25, $l21);
if ($t170) { break 1; }
F45::run(525731392, 406);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l37 = $l38;
break 5;
} while (false);
$l11 = ($l11 + 2) & 0xFFFFFFFF;
$l25 = __add64($l25, 1);
continue 1;
}
} while (false);
F45::run(525731392, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(525731392, 378);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 4294967295;
$t171 = __loadI64($l2 + 152);
$l21 = $t171;
$t172 = !__ltu64($l26, $l21);
if ($t172) { continue 1; }
$t173 = __loadI32($l2 + 144);
$t174 = __loadI32((((($t173 + (__mul32($l18, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l11 = $t174;
continue 1;
}
break;
}
} while (false);
do {
$t175 = __loadI64($l8 + 16);
$t176 = ($t175 === 0);
if ($t176) { break 1; }
$t177 = __loadI6432U($l8);
F85::run($t177);
} while (false);
do {
$t178 = __loadI64($l7 + 16);
$t179 = ($t178 === 0);
if ($t179) { break 1; }
$t180 = __loadI6432U($l7);
F85::run($t180);
} while (false);
F625::run($l5);
F625::run($l4);
do {
$t181 = __loadI64($l3 + 16);
$t182 = ($t181 === 0);
if ($t182) { break 1; }
$t183 = __loadI6432U($l3);
F85::run($t183);
} while (false);
F340::run($l2);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
$t184 = ($l15 === 0);
if ($t184) { break 1; }
F85::run($l17);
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
$t185 = !__ltu64($l13, $l14);
if ($t185) { break 1; }
$t186 = __loadI32($l10 + 5440);
$l6 = $t186;
$l43 = ($l13 & 0xFFFFFFFF);
$l11 = ($l6 + (__mul32($l43, 584))) & 0xFFFFFFFF;
$t187 = __loadI328U((($l11 + 576) & 0xFFFFFFFF));
$l29 = $t187;
$t188 = __loadI64((($l11 + 136) & 0xFFFFFFFF));
$l37 = $t188;
do {
do {
$t189 = ($l25 === 0);
if ($t189) { break 1; }
$t190 = (($l29 & 1) === 0);
if ($t190) { break 1; }
$t191 = __loadI32($l1 + 4368);
$t192 = __loadI64($l1 + 4376);
F525::run(($l10 + 6008) & 0xFFFFFFFF, $l18, $l25, __add64($l25, -1), $l37, $l28, $l19, $t191, $t192, 1);
break 2;
} while (false);
__storeI64($l10 + 6024, 0);
__storeI64($l10 + 6016, 0);
__storeI64($l10 + 6008, 0);
} while (false);
$t193 = __loadI64($l7 + 8);
$l39 = $t193;
do {
$t194 = __loadI64($l10 + 5456);
$l26 = $t194;
$t195 = ($l26 !== 0);
if ($t195) { break 1; }
__storeI64($l10 + 5704, 0);
__storeI64($l10 + 5696, $l14);
__storeI32($l10 + 5692, 0);
__storeI32($l10 + 5688, $l6);
F906::run(($l10 + 5688) & 0xFFFFFFFF, $l14, $l14, 832343781);
__storeI32($l10 + 5444, 0);
$t196 = __loadI64($l10 + 5704);
$l26 = $t196;
__storeI64($l10 + 5456, $l26);
$t197 = __loadI64($l10 + 5696);
$l14 = $t197;
__storeI64($l10 + 5448, $l14);
$t198 = __loadI32($l10 + 5688);
$l6 = $t198;
__storeI32($l10 + 5440, $l6);
} while (false);
$l17 = ($l6 + (__mul32($l43, 584))) & 0xFFFFFFFF;
__storeI328((($l17 + 578) & 0xFFFFFFFF), (int)(($l39 !== 0)));
$l11 = ($l17 + 344) & 0xFFFFFFFF;
do {
$t199 = __loadI64((($l17 + 360) & 0xFFFFFFFF));
$t200 = ($t199 === 0);
if ($t200) { break 1; }
$t201 = __loadI6432U($l11);
F85::run($t201);
} while (false);
$t202 = __loadI64($l7 + 16);
__storeI64($l11 + 16, $t202);
$t203 = __loadI64($l7 + 8);
__storeI64($l11 + 8, $t203);
$t204 = __loadI64($l7);
__storeI64($l11, $t204);
do {
$t205 = $l9 & 1;
if ($t205) { break 1; }
$t206 = __ltu64($l25, 2);
if ($t206) { break 1; }
$t207 = $l29 & 1;
if ($t207) { break 3; }
} while (false);
$t208 = __loadI64($l8 + 8);
$t209 = (((int)(($t208 === 0))) === 0);
if ($t209) { break 4; }
do {
$t210 = __loadI64($l8 + 16);
$t211 = ($t210 === 0);
if ($t211) { break 1; }
$t212 = __loadI6432U($l8);
F85::run($t212);
} while (false);
$t213 = __ltu64($l13, $l14);
if ($t213) { break 3; }
F48::run(416171890, 171);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l10 + 6024, 0);
__storeI64($l10 + 6016, 0);
__storeI64($l10 + 6008, 0);
do {
$t214 = ($l21 === 0);
if ($t214) { break 1; }
F85::run($l30);
} while (false);
F1084::run($l18, $l25, $l16);
do {
$t215 = __loadI64($l8 + 16);
$t216 = ($t215 === 0);
if ($t216) { break 1; }
$t217 = __loadI6432U($l8);
F85::run($t217);
} while (false);
$t218 = __loadI64($l7 + 16);
$t219 = ($t218 === 0);
if ($t219) { break 5; }
$t220 = __loadI6432U($l7);
F85::run($t220);
break 5;
} while (false);
do {
$t221 = __loadI64($l8 + 16);
$t222 = ($t221 === 0);
if ($t222) { break 1; }
$t223 = __loadI6432U($l8);
F85::run($t223);
} while (false);
$t224 = __loadI32($l1 + 4368);
$t225 = __loadI64($l1 + 4376);
F525::run(($l10 + 6104) & 0xFFFFFFFF, $l18, $l25, __add64($l25, -2), $l37, $l28, $l19, $t224, $t225, 0);
$t226 = !__ltu64($l13, $l14);
if ($t226) { break 5; }
do {
$t227 = ($l26 !== 0);
if ($t227) { break 1; }
__storeI64($l10 + 5704, 0);
__storeI64($l10 + 5696, $l14);
__storeI32($l10 + 5692, 0);
__storeI32($l10 + 5688, $l6);
F906::run(($l10 + 5688) & 0xFFFFFFFF, $l14, $l14, 832343781);
__storeI32($l10 + 5444, 0);
$t228 = __loadI64($l10 + 5704);
$l26 = $t228;
__storeI64($l10 + 5456, $l26);
$t229 = __loadI64($l10 + 5696);
$l14 = $t229;
__storeI64($l10 + 5448, $l14);
$t230 = __loadI32($l10 + 5688);
$l6 = $t230;
__storeI32($l10 + 5440, $l6);
} while (false);
$l17 = ($l6 + (__mul32($l43, 584))) & 0xFFFFFFFF;
__storeI328((($l17 + 579) & 0xFFFFFFFF), 1);
$l11 = ($l17 + 368) & 0xFFFFFFFF;
do {
$t231 = __loadI64((($l17 + 384) & 0xFFFFFFFF));
$t232 = ($t231 === 0);
if ($t232) { break 1; }
$t233 = __loadI6432U($l11);
F85::run($t233);
} while (false);
$t234 = __loadI64($l10 + 6104);
$l37 = $t234;
$t235 = __loadI64($l10 + 6112);
$l39 = $t235;
$t236 = __loadI64($l10 + 6120);
__storeI64($l11 + 16, $t236);
__storeI64($l11 + 8, $l39);
__storeI64($l11, $l37);
break 3;
} while (false);
do {
$t237 = ($l26 !== 0);
if ($t237) { break 1; }
__storeI64($l10 + 5704, 0);
__storeI64($l10 + 5696, $l14);
__storeI32($l10 + 5692, 0);
__storeI32($l10 + 5688, $l6);
F906::run(($l10 + 5688) & 0xFFFFFFFF, $l14, $l14, 832343781);
__storeI32($l10 + 5444, 0);
$t238 = __loadI64($l10 + 5704);
$l26 = $t238;
__storeI64($l10 + 5456, $l26);
$t239 = __loadI64($l10 + 5696);
$l14 = $t239;
__storeI64($l10 + 5448, $l14);
$t240 = __loadI32($l10 + 5688);
$l6 = $t240;
__storeI32($l10 + 5440, $l6);
} while (false);
$l17 = ($l6 + (__mul32($l43, 584))) & 0xFFFFFFFF;
__storeI328((($l17 + 579) & 0xFFFFFFFF), 0);
$l11 = ($l17 + 368) & 0xFFFFFFFF;
do {
$t241 = __loadI64((($l17 + 384) & 0xFFFFFFFF));
$t242 = ($t241 === 0);
if ($t242) { break 1; }
$t243 = __loadI6432U($l11);
F85::run($t243);
} while (false);
__storeI64($l11 + 16, 0);
__storeI64($l11 + 8, 0);
__storeI64($l11, 0);
break 2;
} while (false);
$t244 = !__ltu64($l13, $l14);
if ($t244) { break 4; }
do {
$t245 = ($l26 !== 0);
if ($t245) { break 1; }
__storeI64($l10 + 5704, 0);
__storeI64($l10 + 5696, $l14);
__storeI32($l10 + 5692, 0);
__storeI32($l10 + 5688, $l6);
F906::run(($l10 + 5688) & 0xFFFFFFFF, $l14, $l14, 832343781);
__storeI32($l10 + 5444, 0);
$t246 = __loadI64($l10 + 5704);
$l26 = $t246;
__storeI64($l10 + 5456, $l26);
$t247 = __loadI64($l10 + 5696);
$l14 = $t247;
__storeI64($l10 + 5448, $l14);
$t248 = __loadI32($l10 + 5688);
$l6 = $t248;
__storeI32($l10 + 5440, $l6);
} while (false);
$l17 = ($l6 + (__mul32($l43, 584))) & 0xFFFFFFFF;
__storeI328((($l17 + 579) & 0xFFFFFFFF), 1);
$l11 = ($l17 + 368) & 0xFFFFFFFF;
do {
$t249 = __loadI64((($l17 + 384) & 0xFFFFFFFF));
$t250 = ($t249 === 0);
if ($t250) { break 1; }
$t251 = __loadI6432U($l11);
F85::run($t251);
} while (false);
$t252 = __loadI64($l8 + 16);
__storeI64($l11 + 16, $t252);
$t253 = __loadI64($l8 + 8);
__storeI64($l11 + 8, $t253);
$t254 = __loadI64($l8);
__storeI64($l11, $t254);
} while (false);
$t255 = !__ltu64($l13, $l14);
if ($t255) { break 4; }
do {
$t256 = ($l26 !== 0);
if ($t256) { break 1; }
__storeI64($l10 + 5704, 0);
__storeI64($l10 + 5696, $l14);
__storeI32($l10 + 5692, 0);
__storeI32($l10 + 5688, $l6);
F906::run(($l10 + 5688) & 0xFFFFFFFF, $l14, $l14, 832343781);
__storeI32($l10 + 5444, 0);
$t257 = __loadI64($l10 + 5704);
__storeI64($l10 + 5456, $t257);
$t258 = __loadI64($l10 + 5696);
__storeI64($l10 + 5448, $t258);
$t259 = __loadI32($l10 + 5688);
$l6 = $t259;
__storeI32($l10 + 5440, $l6);
} while (false);
$l11 = ($l6 + (__mul32($l43, 584))) & 0xFFFFFFFF;
$l6 = ($l11 + 80) & 0xFFFFFFFF;
$t260 = __loadI32($l6);
$l43 = ($l11 + 88) & 0xFFFFFFFF;
$t261 = __loadI64($l43);
$l17 = ($l11 + 96) & 0xFFFFFFFF;
$t262 = __loadI64($l17);
F1084::run($t260, $t261, $t262);
__storeI64($l17, $l16);
__storeI64($l43, $l25);
__storeI32((($l11 + 84) & 0xFFFFFFFF), $l31);
__storeI32($l6, $l18);
do {
$l18 = ($l11 + 240) & 0xFFFFFFFF;
$t263 = __loadI64($l18);
$t264 = ($t263 === 0);
if ($t264) { break 1; }
$t265 = __loadI6432U((($l11 + 224) & 0xFFFFFFFF));
F85::run($t265);
} while (false);
__storeI32((($l11 + 224) & 0xFFFFFFFF), $l30);
$t266 = __loadI64($l10 + 6072);
__storeI64((($l11 + 228) & 0xFFFFFFFF), $t266);
$t267 = __loadI32($l10 + 6080);
__storeI32((($l11 + 236) & 0xFFFFFFFF), $t267);
__storeI64($l18, $l21);
do {
$t268 = __loadI328U($l11);
$t269 = ($t268 !== 1);
if ($t269) { break 1; }
F900::run($l11);
} while (false);
__storeI328($l11, 0);
__storeI64((($l11 + 480) & 0xFFFFFFFF), 0);
__storeI64((($l11 + 488) & 0xFFFFFFFF), 0);
} while (false);
__copy($__bloodpdfEngineM, ($l10 + 5688) & 0xFFFFFFFF, $l2, 280);
$l11 = ($l10 + 3864) & 0xFFFFFFFF;
F340::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l10 + 5688) & 0xFFFFFFFF, 280);
$l11 = ($l10 + 5416) & 0xFFFFFFFF;
do {
$t270 = __loadI64($l10 + 5432);
$t271 = ($t270 === 0);
if ($t271) { break 1; }
$t272 = __loadI6432U($l10 + 5416);
F85::run($t272);
} while (false);
$t273 = __loadI64($l3 + 16);
__storeI64($l11 + 16, $t273);
$t274 = __loadI64($l3 + 8);
__storeI64($l11 + 8, $t274);
$t275 = __loadI64($l3);
__storeI64($l11, $t275);
$l11 = ($l10 + 4144) & 0xFFFFFFFF;
F625::run($l11);
__copy($__bloodpdfEngineM, $l11, $l4, 128);
$l11 = ($l10 + 4272) & 0xFFFFFFFF;
F625::run($l11);
__copy($__bloodpdfEngineM, $l11, $l5, 128);
$t276 = __loadI64($l10 + 6024);
__storeI64($l0 + 16, $t276);
$t277 = __loadI64($l10 + 6016);
__storeI64($l0 + 8, $t277);
$t278 = __loadI64($l10 + 6008);
__storeI64($l0, $t278);
__copy($__bloodpdfEngineM, ($l10 + 88) & 0xFFFFFFFF, ($l10 + 2888) & 0xFFFFFFFF, 2800);
$t279 = __loadI328U($l1);
$t280 = ($t279 === 1);
if ($t280) { break 4; }
break 5;
} while (false);
F48::run(416171890, 135);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(416171890, 155);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(416171890, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F430::run($l1);
} while (false);
__storeI328($l1, 1);
__copy($__bloodpdfEngineM, $l22, ($l10 + 81) & 0xFFFFFFFF, 2807);
} while (false);
$__bloodpdfEngineG0 = ($l10 + 6304) & 0xFFFFFFFF;
}
}
