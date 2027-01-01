<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2321 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0.0;
$l46 = 0.0;
$l47 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 608) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
$t0 = __loadI64($l2 + 8);
$l13 = $t0;
$t1 = (((int)(($l13 === 0))) === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l2);
$t3 = __loadI64($l2 + 8);
$t4 = __loadI64($l2 + 16);
F154::run($t2, $t3, $t4);
break 2;
} while (false);
$t5 = __loadF64($l1 + 824);
$l14 = $t5;
$t6 = __loadF64($l1 + 856);
$l15 = $t6;
F743::run(($l12 + 456) & 0xFFFFFFFF, $l1, $l14, $l15);
$t7 = __loadF64($l12 + 456);
$t8 = __loadI328U($l12 + 468);
$t9 = F750::run($t7, $t8);
$l16 = $t9;
$t10 = __loadF64($l12 + 472);
$t11 = __loadI328U($l12 + 484);
$t12 = F750::run($t10, $t11);
$l17 = $t12;
$t13 = __loadF64($l12 + 488);
$t14 = __loadI328U($l12 + 500);
$t15 = F750::run($t13, $t14);
$l18 = $t15;
$t16 = __loadF64($l12 + 504);
$t17 = __loadI328U($l12 + 516);
$t18 = F750::run($t16, $t17);
$l19 = $t18;
$t19 = __loadF64($l1 + 808);
$l20 = $t19;
$l21 = 0;
$l22 = 0;
$t20 = __loadF64($l12 + 560);
$l23 = $t20;
$t21 = __loadF64($l12 + 544);
$t22 = F152::run(0.0, ($l14 - $l23) - $t21);
$l24 = $t22;
$t23 = __loadF64($l12 + 592);
$l14 = $t23;
$t24 = __loadF64($l12 + 576);
$t25 = F152::run(0.0, ((($l24 - $l19) - $l17) - $l14) - $t24);
$l25 = $t25;
F78::run(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 16, $l13, 0, 607748155);
__storeI64($l12 + 440, 0);
__storeI32($l12 + 436, 0);
$t26 = __loadI64($l12 + 24);
__storeI64($l12 + 448, $t26);
$t27 = __loadI64($l12 + 8);
__storeI6432($l12 + 432, $t27);
$l26 = $l20 + $l23;
$l27 = $l14 + ($l19 + $l26);
$l28 = $l25 + (0.5);
$l29 = (__ltu64($l13, $l4)) ? $l13 : $l4;
$l30 = ($l12 + 504) & 0xFFFFFFFF;
$l31 = ($l12 + 488) & 0xFFFFFFFF;
$l32 = ((($l12 + 456) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$t28 = __loadI32($l2);
$l33 = $t28;
$l34 = 0.0;
$l35 = 0.0;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l36 = ($l22 & 0xFFFFFFFF);
$l37 = ($l3 + $l36) & 0xFFFFFFFF;
$l38 = __mul32($l36, 104);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t29 = ($l13 === $l22);
if ($t29) { break 1; }
$l39 = 0;
do {
$t30 = !__ltu64($l22, $l4);
if ($t30) { break 1; }
$t31 = __loadI328U($l37);
$l39 = $t31;
} while (false);
$t32 = __loadI64($l6 + 136);
$l40 = $t32;
$l41 = ($l33 + $l38) & 0xFFFFFFFF;
$t33 = __loadI32((($l41 + 88) & 0xFFFFFFFF));
$l36 = $t33;
$t34 = !__ltu64($l36, $l40);
if ($t34) { break 2; }
$l42 = __add64($l22, 1);
$t35 = __loadI32($l6 + 128);
$l43 = $t35;
$l36 = ($l43 + (__mul32($l36, 96))) & 0xFFFFFFFF;
$t36 = __loadF64($l36);
$t37 = F152::run(0.0, $t36);
$l25 = $t37;
$t38 = __loadF64($l36 + 16);
$t39 = F152::run(0.0, $t38);
$l44 = $t39;
$t40 = __loadF64($l36 + 24);
$t41 = F152::run(0.0, $t40);
$l14 = $t41;
$t42 = __loadF64($l36 + 8);
$t43 = F152::run(0.0, $t42);
$l45 = $t43;
$t44 = __loadF64((($l41 + 24) & 0xFFFFFFFF));
$l46 = $t44;
$t45 = __loadF64((($l41 + 16) & 0xFFFFFFFF));
$l23 = $t45;
do {
do {
$t46 = (($l39 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t46 === 0) { break 1; } elseif ($t46 === 1) { break 2; } else { break 11; }
} while (false);
$l45 = ($l45 + ($l14 + $l23)) + (6.0);
break 5;
} while (false);
$t47 = (($l21 & 1) === 0);
if ($t47) { break 3; }
$l47 = $l14 + ($l20 + $l23);
$t48 = (((int)(($l47 <= $l28))) === 0);
if ($t48) { break 3; }
$l45 = ($l45 + ($l14 + $l23)) + (6.0);
break 5;
} while (false);
$t49 = __loadF64($l1 + 816);
$t50 = __loadF64($l12 + 552);
$t51 = __loadF64($l12 + 584);
$t52 = __loadF64($l12 + 568);
$l23 = $t52;
$l20 = $l18 + ($t51 + ((($l21 & 1) ? ($l34 + $l35) : $l35) + ($l16 + $l23)));
$l14 = (($l15 + $t49) - $t50) - $l20;
do {
$t53 = (((int)(($l24 > (0.0)))) === 0);
if ($t53) { break 1; }
$t54 = __loadI328U($l12 + 603);
$t55 = (($t54 & 255) === 0);
if ($t55) { break 1; }
$t56 = (((int)(($l20 > (0.0)))) === 0);
if ($t56) { break 1; }
__storeF64($l12 + 216, $l20);
__storeF64($l12 + 208, $l24);
__storeF64($l12 + 200, $l14);
__storeF64($l12 + 192, $l26);
$t57 = __loadI32($l12 + 600);
F1814::run($l0, ($l12 + 192) & 0xFFFFFFFF, $t57);
} while (false);
do {
$t58 = (((int)(($l16 > (0.0)))) === 0);
if ($t58) { break 1; }
__storeF64($l12 + 160, $l26);
__storeF64($l12 + 176, $l24);
__storeF64($l12 + 184, $l16);
__storeF64($l12 + 168, $l14);
$l25 = ($l16 * (0.5)) + $l14;
F2330::run($l0, ($l12 + 456) & 0xFFFFFFFF, ($l12 + 160) & 0xFFFFFFFF, $l26, $l25, $l26 + $l24, $l25);
} while (false);
do {
$t59 = (((int)(($l18 > (0.0)))) === 0);
if ($t59) { break 1; }
__storeF64($l12 + 128, $l26);
__storeF64($l12 + 152, $l18);
$l25 = ($l20 + $l14) - $l18;
__storeF64($l12 + 136, $l25);
__storeF64($l12 + 144, $l24);
$l25 = ($l18 * (0.5)) + $l25;
F2330::run($l0, $l31, ($l12 + 128) & 0xFFFFFFFF, $l26, $l25, $l26 + $l24, $l25);
} while (false);
do {
$t60 = (((int)(($l19 > (0.0)))) === 0);
if ($t60) { break 1; }
__storeF64($l12 + 104, $l14);
__storeF64($l12 + 120, $l20);
__storeF64($l12 + 112, $l19);
__storeF64($l12 + 96, $l26);
$l25 = ($l19 * (0.5)) + $l26;
F2330::run($l0, $l30, ($l12 + 96) & 0xFFFFFFFF, $l25, $l14, $l25, $l20 + $l14);
} while (false);
$l25 = $l16 + $l14;
do {
$t61 = (((int)(($l17 > (0.0)))) === 0);
if ($t61) { break 1; }
__storeF64($l12 + 72, $l14);
__storeF64($l12 + 80, $l17);
$l34 = ($l26 + $l24) - $l17;
__storeF64($l12 + 64, $l34);
__storeF64($l12 + 88, $l20);
$l34 = ($l17 * (0.5)) + $l34;
F2330::run($l0, $l32, ($l12 + 64) & 0xFFFFFFFF, $l34, $l14, $l34, $l20 + $l14);
} while (false);
$l14 = $l23 + $l25;
$t62 = __loadI64($l2 + 16);
$l4 = $t62;
$t63 = __loadI64($l12 + 440);
$l42 = $t63;
$l41 = $l33;
$t64 = __loadI32($l12 + 432);
$l38 = $t64;
$l36 = $l38;
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t65 = ($l13 === $l22);
if ($t65) { break 1; }
__copy($__bloodpdfEngineM, ($l12 + 224) & 0xFFFFFFFF, $l41, 104);
do {
$t66 = ($l4 !== 0);
if ($t66) { break 1; }
F332::run(($l12 + 224) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + 328) & 0xFFFFFFFF, ($l12 + 224) & 0xFFFFFFFF, 104);
$t67 = ($l42 !== $l22);
if ($t67) { break 2; }
F48::run(303874077, 543);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t68 = __loadI64($l12 + 448);
$t69 = ($t68 === 0);
if ($t69) { break 1; }
F85::run($l38);
} while (false);
$t70 = __loadI64(0 + 1298136);
$l22 = $t70;
$l42 = $l22 & 4294967295;
__storeI64(0 + 1298136, ((($l42 === 4294967295)) ? 4294967295 : (__add64($l42, 1))) | ($l22 & -4294967296));
F154::run($l33, ($l33) ? ((($l4 === 0)) ? $l13 : 0) : $l13, $l4);
__storeI6432(0 + 1298136, $l22);
break 12;
} while (false);
$t71 = __loadF64($l36);
$t72 = __loadF64($l12 + 328);
$t73 = __loadF64((($l36 + 8) & 0xFFFFFFFF));
$t74 = __loadF64($l12 + 336);
F558::run(($l12 + 328) & 0xFFFFFFFF, $t71 - $t72, ($l14 + $t73) - $t74, $l7, $l8);
__storeI64($l12 + 40, 0);
__storeI64($l12 + 32, 0);
__storeI64($l12 + 56, -4616189618054758400);
__storeI64($l12 + 48, -4616189618054758400);
F696::run($l0, ($l12 + 328) & 0xFFFFFFFF, $l5, $l6, $l7, $l8, $l9, $l10, $l11, ($l12 + 32) & 0xFFFFFFFF);
$l22 = __add64($l22, 1);
$l41 = ($l41 + 104) & 0xFFFFFFFF;
$l36 = ($l36 + 16) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(303874077, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t75 = !__ltu64($l42, $l29);
if ($t75) { break 6; }
$t76 = __loadI328U((($l37 + 1) & 0xFFFFFFFF));
$t77 = ($t76 === 0);
if ($t77) { break 6; }
$t78 = __loadI32((($l41 + 192) & 0xFFFFFFFF));
$l36 = $t78;
$t79 = !__ltu64($l36, $l40);
if ($t79) { break 5; }
$l45 = ($l45 + ($l14 + $l23)) + (6.0);
$t80 = __loadF64((((($l43 + (__mul32($l36, 96))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$t81 = F152::run(0.0, $t80);
$t82 = __loadF64((($l41 + 120) & 0xFFFFFFFF));
$t83 = (((int)((($l45 + ($t81 + $t82)) <= $l28))) === 0);
if ($t83) { break 6; }
} while (false);
$t84 = (($l21 & 1) === 0);
if ($t84) { break 3; }
$l47 = $l14 + ($l20 + $l23);
} while (false);
do {
$t85 = (((int)(($l47 <= $l28))) === 0);
if ($t85) { break 1; }
$t86 = F74::run(($l12 + 432) & 0xFFFFFFFF, 16, 607748155);
$l36 = $t86;
__storeF64($l36 + 8, $l35 + $l25);
__storeF64($l36, ($l27 + $l20) + $l14);
$l22 = __add64($l22, 1);
$l21 = 1;
$l37 = ($l37 + 1) & 0xFFFFFFFF;
$l38 = ($l38 + 104) & 0xFFFFFFFF;
$l20 = $l20 + $l45;
$t87 = F152::run($l34, $l44 + ($l25 + $l46));
$l34 = $t87;
continue 2;
} while (false);
break;
}
$l35 = $l34 + $l35;
} while (false);
$l22 = $l42;
$l20 = $l45;
$t88 = F74::run(($l12 + 432) & 0xFFFFFFFF, 16, 607748155);
$l36 = $t88;
__storeF64($l36 + 8, $l25 + $l35);
__storeF64($l36, $l27 + $l14);
$l34 = $l44 + ($l25 + $l46);
$l21 = 1;
continue 3;
} while (false);
F48::run(303874077, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l22 = __add64($l22, 1);
$t89 = F74::run(($l12 + 432) & 0xFFFFFFFF, 16, 607748155);
$l41 = $t89;
__storeF64($l41, $l27 + $l14);
$l36 = $l21 & 1;
$l14 = (($l36) ? ($l34 + $l35) : $l35) + $l25;
__storeF64($l41 + 8, $l14);
$l35 = $l44 + ($l14 + $l46);
$l20 = ($l36) ? (0.0) : $l20;
$l34 = ($l36) ? (0.0) : $l34;
$l21 = 0;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l12 + 608) & 0xFFFFFFFF;
}
}
