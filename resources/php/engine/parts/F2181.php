<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2181 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0.0;
$l18 = ($__bloodpdfEngineG0 - 2288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l18;
__fill($__bloodpdfEngineM, ($l18 + 1712) & 0xFFFFFFFF, 0, 480);
do {
$t0 = ($l8 >= 17);
if ($t0) { break 1; }
do {
$t1 = __loadI64($l0 + 152);
$l19 = $t1;
$t2 = !__ltu64($l1, $l19);
if ($t2) { break 1; }
$l20 = ($l8 + 1) & 0xFFFFFFFF;
$t3 = __loadI32($l0 + 144);
$l21 = $t3;
$t4 = __loadI32((((($l21 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l1 = $t4;
$l22 = ($l18 + 191) & 0xFFFFFFFF;
$l23 = (($l18 + 1712) & 0xFFFFFFFF) | 1;
$l24 = ($l18 + 912) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l1;
$t5 = ($l8 === 4294967295);
if ($t5) { break 3; }
do {
do {
$t6 = !__ltu64($l8, $l19);
if ($t6) { break 1; }
$l25 = ($l21 + (__mul32($l8, 28))) & 0xFFFFFFFF;
$t7 = __loadI32($l25 + 8);
$l1 = $t7;
do {
do {
$t8 = __loadI328U($l25 + 26);
$t9 = ($t8 + 4294967295) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } else { continue 5; }
} while (false);
F474::run(($l18 + 56) & 0xFFFFFFFF, $l0, $l8);
$t10 = __loadI64($l18 + 72);
__storeI64($l18 + 744, $t10);
$t11 = __loadI64($l18 + 64);
__storeI64($l18 + 736, $t11);
$t12 = __loadI64($l18 + 56);
__storeI64($l18 + 728, $t12);
F2177::run(($l18 + 32) & 0xFFFFFFFF, ($l18 + 728) & 0xFFFFFFFF);
$t13 = __loadI64($l18 + 48);
$l26 = $t13;
$t14 = __loadI64($l18 + 40);
$l27 = $t14;
$t15 = __loadI32($l18 + 36);
$l8 = $t15;
$t16 = __loadI32($l18 + 32);
$l25 = $t16;
do {
$t17 = __loadI64($l18 + 744);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l18 + 728) & 0xFFFFFFFF);
} while (false);
__storeI32($l18 + 2268, $l8);
__storeI32($l18 + 2264, $l25);
__storeI64($l18 + 2280, $l26);
__storeI64($l18 + 2272, $l27);
do {
do {
$t19 = (((($l26 < -6917529027641081856)) ? ((__shru64($l26, 56)) & 31) : $l27) === 0);
if ($t19) { break 1; }
F65::run(($l18 + 8) & 0xFFFFFFFF, ($l18 + 2264) & 0xFFFFFFFF);
$t20 = __loadI64($l18 + 24);
$l26 = $t20;
__storeI64($l18 + 2256, $l26);
$t21 = __loadI64($l18 + 16);
$l27 = $t21;
__storeI64($l18 + 2248, $l27);
$t22 = __loadI64($l18 + 8);
__storeI64($l18 + 2240, $t22);
$t23 = (((int)((((($l26 < -6917529027641081856)) ? ((__shru64($l26, 56)) & 31) : $l27) === 0))) === 0);
if ($t23) { break 2; }
do {
$t24 = ($l26 < 1);
if ($t24) { break 1; }
F64::run(($l18 + 2240) & 0xFFFFFFFF);
} while (false);
do {
$t25 = __loadI64($l18 + 2280);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F64::run(($l18 + 2264) & 0xFFFFFFFF);
} while (false);
$t27 = __loadI328U($l11);
$t28 = ($t27 === 0);
if ($t28) { continue 6; }
__storeI328($l12, 1);
continue 6;
} while (false);
$t29 = ($l26 < 1);
if ($t29) { continue 5; }
F64::run(($l18 + 2264) & 0xFFFFFFFF);
continue 5;
} while (false);
$t30 = F66::run(($l18 + 2264) & 0xFFFFFFFF, 1243952);
$l28 = $t30;
$t31 = F830::run(($l18 + 2264) & 0xFFFFFFFF, 1243952);
$l25 = $t31;
do {
$t32 = __loadI64($l18 + 2280);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l18 + 2264) & 0xFFFFFFFF);
} while (false);
$l8 = ($l18 + 2240) & 0xFFFFFFFF;
do {
$t34 = __loadI328U($l11);
$t35 = ($t34 !== 1);
if ($t35) { break 1; }
$t36 = __loadI328U($l12);
$t37 = ((($l28 | $t36) & 1) === 0);
if ($t37) { break 1; }
__storeI64($l18 + 2232, 0);
__storeI32($l18 + 2220, 0);
__storeI32($l18 + 2216, 1093929);
__storeI64($l18 + 2224, 1);
F193::run(($l18 + 2240) & 0xFFFFFFFF, ($l18 + 2216) & 0xFFFFFFFF);
$l8 = ($l18 + 2216) & 0xFFFFFFFF;
$t38 = __loadI64($l18 + 2256);
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F64::run(($l18 + 2240) & 0xFFFFFFFF);
} while (false);
$t40 = __loadI64($l8 + 16);
__storeI64($l18 + 2208, $t40);
$t41 = __loadI64($l8 + 8);
__storeI64($l18 + 2200, $t41);
$t42 = __loadI64($l8);
__storeI64($l18 + 2192, $t42);
$t43 = __loadF64($l9);
$l29 = $t43;
$t44 = __loadF64($l10);
$t45 = __loadI328U($l2 + 485);
F2178::run(($l18 + 1712) & 0xFFFFFFFF, $l0, $l5, ($l18 + 2192) & 0xFFFFFFFF, $l2, $l29, $t44, ($t45) ? $l7 : (0.0), $l16);
do {
$t46 = __loadI64($l18 + 2208);
$t47 = ($t46 < 1);
if ($t47) { break 1; }
F64::run(($l18 + 2192) & 0xFFFFFFFF);
} while (false);
$l8 = $l25 & 1;
$t48 = __loadI328U($l18 + 1712);
$l25 = $t48;
__copy($__bloodpdfEngineM, ($l18 + 184) & 0xFFFFFFFF, $l23, 471);
__fill($__bloodpdfEngineM, ($l18 + 1712) & 0xFFFFFFFF, 0, 472);
$t49 = __loadF64($l18 + 2184);
$l30 = $t49;
do {
$t50 = ($l25 === 0);
if ($t50) { break 1; }
__copy($__bloodpdfEngineM, ($l18 + 1248) & 0xFFFFFFFF, $l22, 464);
F2179::run($l13, ($l18 + 1248) & 0xFFFFFFFF, $l2);
} while (false);
__storeI328($l11, 1);
__storeI328($l12, $l8);
__storeF64($l9, $l29 + $l30);
continue 4;
} while (false);
F814::run(($l18 + 136) & 0xFFFFFFFF, $l0, $l8);
$t51 = __loadI64($l18 + 152);
$l27 = $t51;
__storeI64($l18 + 720, $l27);
$t52 = __loadI64($l18 + 144);
__storeI64($l18 + 712, $t52);
$t53 = __loadI64($l18 + 136);
__storeI64($l18 + 704, $t53);
F1701::run(($l18 + 112) & 0xFFFFFFFF, ($l18 + 704) & 0xFFFFFFFF);
__storeI32($l18 + 684, 0);
$t54 = __loadI64($l18 + 128);
$l26 = $t54;
__storeI64($l18 + 696, $l26);
$t55 = __loadI64($l18 + 120);
$l31 = $t55;
__storeI64($l18 + 688, $l31);
$t56 = __loadI32($l18 + 112);
$l28 = $t56;
__storeI32($l18 + 680, $l28);
do {
$t57 = ($l27 < 1);
if ($t57) { break 1; }
F64::run(($l18 + 704) & 0xFFFFFFFF);
} while (false);
$l25 = 0;
do {
$l32 = (int)(($l26 < -6917529027641081856));
$t58 = ((($l32) ? ((__shru64($l26, 56)) & 31) : $l31) !== 5);
if ($t58) { break 1; }
$t59 = F21::run(($l32) ? (($l18 + 680) & 0xFFFFFFFF) : $l28, 1054911, 5);
$l25 = (int)(($t59 === 0));
} while (false);
do {
$t60 = ($l26 < 1);
if ($t60) { break 1; }
F64::run(($l18 + 680) & 0xFFFFFFFF);
} while (false);
$t61 = ($l25 === 0);
if ($t61) { continue 3; }
$t62 = F1859::run($l0, $l8);
$t63 = (($t62 & 1) === 0);
if ($t63) { continue 3; }
F2170::run(($l18 + 184) & 0xFFFFFFFF, $l2);
__copy($__bloodpdfEngineM, ($l18 + 752) & 0xFFFFFFFF, ($l18 + 184) & 0xFFFFFFFF, 496);
F1942::run(($l18 + 752) & 0xFFFFFFFF, $l0, $l8, $l3, $l4, $l6, 0);
$t64 = __loadI328U($l18 + 1238);
$t65 = $t64;
if ($t65) { break 2; }
$t66 = __loadF64($l10);
$l29 = $t66;
$t67 = __loadF64($l9);
$l30 = $t67;
$t68 = __loadF64($l18 + 1192);
F1855::run(($l18 + 96) & 0xFFFFFFFF, $l0, $l8, 1243640, $l3, $t68);
$t69 = __loadI64($l18 + 104);
$l27 = $t69;
$t70 = __loadI64($l18 + 96);
$l26 = $t70;
$t71 = __loadF64($l18 + 1192);
F1855::run(($l18 + 80) & 0xFFFFFFFF, $l0, $l8, 1243712, $l4, $t71);
$t72 = __loadI64($l18 + 88);
$l31 = $t72;
do {
do {
$t73 = __loadI64($l18 + 80);
$l25 = (int)(($t73 === 1));
$t74 = $l25;
if ($t74) { break 1; }
$t75 = ($l26 !== 1);
if ($t75) { break 2; }
} while (false);
$t76 = __loadF64($l15);
F2180::run($l13, $l14, $t76, $l17);
$l30 = (($l26 === 1)) ? (\unpack('e', \pack('q', $l27))[1]) : $l30;
__storeF64($l15, $l30);
$t77 = __loadI64($l24 + 16);
$l26 = $t77;
__storeI64($l18 + 176, $l26);
$t78 = __loadI64($l24);
__storeI64($l18 + 160, $t78);
$t79 = __loadI64($l24 + 8);
__storeI64($l18 + 168, $t79);
do {
do {
$t80 = ($l26 > 0);
if ($t80) { break 1; }
$t81 = ($l26 !== -5764607523034234880);
if ($t81) { break 2; }
} while (false);
F73::run(($l18 + 160) & 0xFFFFFFFF);
} while (false);
$l33 = \unpack('e', \pack('q', $l31))[1];
do {
$t82 = __loadI64($l14 + 16);
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F64::run($l14);
} while (false);
$l29 = ($l25) ? $l33 : $l29;
$t84 = __loadI64($l18 + 176);
__storeI64($l14 + 16, $t84);
$t85 = __loadI64($l18 + 168);
__storeI64($l14 + 8, $t85);
$t86 = __loadI64($l18 + 160);
__storeI64($l14, $t86);
__storeI328($l12, 0);
} while (false);
$t87 = __loadF64($l18 + 1192);
$t88 = F1854::run($l0, $l8, 1243664, $l3, $t87);
__storeF64($l9, $t88 + $l30);
$t89 = __loadF64($l18 + 1192);
$t90 = F1854::run($l0, $l8, 1243736, $l4, $t89);
__storeF64($l10, $t90 + $l29);
$t91 = __loadF64($l18 + 1168);
F2181::run($l0, $l8, ($l18 + 752) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7 * $t91, $l20, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17);
F1529::run(($l18 + 752) & 0xFFFFFFFF);
continue 3;
} while (false);
F48::run(1530788020, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1529::run(($l18 + 752) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F48::run(1530788020, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l18 + 2288) & 0xFFFFFFFF;
}
}
