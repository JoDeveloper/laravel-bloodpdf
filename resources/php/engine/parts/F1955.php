<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1955 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
do {
$t0 = __loadF64($l1 + 24);
$l9 = $l3 * $t0;
$t1 = __loadF64($l2 + 24);
$l10 = $l4 * $t1;
$l11 = $l9 + $l10;
$t2 = (((int)(($l11 <= (0.0)))) === 0);
if ($t2) { break 1; }
__fill($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, 0, 40);
break 2;
} while (false);
$l10 = __fdiv($l10, $l11);
$l9 = __fdiv($l9, $l11);
$l11 = $l5 * $l11;
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = ($l6 > 3);
if ($t3) { break 1; }
$t4 = ($l6 !== 1);
if ($t4) { break 2; }
} while (false);
F1958::run(($l8 + 440) & 0xFFFFFFFF, $l1);
$t5 = __loadF64($l8 + 456);
$l5 = $t5;
$t6 = __loadF64($l8 + 448);
$l12 = $t6;
$t7 = __loadF64($l8 + 440);
$l13 = $t7;
F1958::run(($l8 + 416) & 0xFFFFFFFF, $l2);
$l2 = 0;
$t8 = __loadF64($l8 + 432);
$l14 = $t8;
$t9 = __loadF64($l8 + 424);
$l15 = $t9;
$t10 = __loadF64($l8 + 416);
$l16 = $t10;
$t11 = ($l6 + 4294967295) & 0xFFFFFFFF;
if ($t11 === 0) { break 5; } elseif ($t11 === 1) { break 10; } elseif ($t11 === 2) { break 10; } elseif ($t11 === 3) { break 2; } elseif ($t11 === 4) { break 2; } elseif ($t11 === 5) { break 3; } elseif ($t11 === 6) { break 3; } elseif ($t11 === 7) { break 4; } elseif ($t11 === 8) { break 4; } elseif ($t11 === 9) { break 6; } else { break 10; }
} while (false);
F1959::run(($l8 + 632) & 0xFFFFFFFF, $l1);
$t12 = __loadF64($l8 + 648);
$l5 = $t12;
$t13 = __loadF64($l8 + 640);
$l12 = $t13;
$t14 = __loadF64($l8 + 632);
$l13 = $t14;
F1959::run(($l8 + 608) & 0xFFFFFFFF, $l2);
$t15 = __loadF64($l8 + 624);
$l14 = $t15;
$t16 = __loadF64($l8 + 616);
$l15 = $t16;
$t17 = __loadF64($l8 + 608);
$l16 = $t17;
do {
$t18 = $l6;
if ($t18) { break 1; }
__storeF64($l0 + 32, $l11);
__storeF64($l0 + 24, ($l9 * $l5) + ($l10 * $l14));
__storeF64($l0 + 16, ($l9 * $l12) + ($l10 * $l15));
__storeF64($l0 + 8, ($l9 * $l13) + ($l10 * $l16));
break 8;
} while (false);
$t19 = F375::run($l13, 0.0, 1.0);
$l13 = $t19;
$t20 = F375::run($l12, 0.0, 1.0);
$l12 = $t20;
$t21 = F375::run($l5, 0.0, 1.0);
$l5 = $t21;
$t22 = F375::run($l16, 0.0, 1.0);
$l16 = $t22;
$t23 = F375::run($l15, 0.0, 1.0);
$l15 = $t23;
$t24 = F375::run($l14, 0.0, 1.0);
$l14 = $t24;
do {
do {
$t25 = ($l6 !== 2);
if ($t25) { break 1; }
F1960::run(($l8 + 512) & 0xFFFFFFFF, $l13, $l12, $l5);
F1960::run(($l8 + 488) & 0xFFFFFFFF, $l16, $l15, $l14);
$t26 = __loadF64($l8 + 512);
$t27 = __loadF64($l8 + 520);
$l5 = $t27;
$t28 = __loadF64($l8 + 488);
$t29 = __loadF64($l8 + 496);
$l12 = $t29;
$t30 = F1961::run($t26, (int)(($l5 <= (1.0E-7))), $t28, (int)(($l12 <= (1.0E-7))), $l3, $l4, $l7);
$t31 = __loadF64($l8 + 528);
$t32 = __loadF64($l8 + 504);
F1962::run(($l8 + 464) & 0xFFFFFFFF, $t30, ($l9 * $l5) + ($l10 * $l12), ($l9 * $t31) + ($l10 * $t32));
$t33 = __loadF64($l8 + 480);
$l4 = $t33;
$t34 = __loadF64($l8 + 472);
$l3 = $t34;
$t35 = __loadF64($l8 + 464);
$l10 = $t35;
break 2;
} while (false);
F1963::run(($l8 + 584) & 0xFFFFFFFF, $l13, $l12, $l5);
F1963::run(($l8 + 560) & 0xFFFFFFFF, $l16, $l15, $l14);
$t36 = __loadF64($l8 + 584);
$t37 = __loadF64($l8 + 592);
$l5 = $t37;
$t38 = __loadF64($l8 + 600);
$l12 = $t38;
$t39 = __loadF64($l8 + 560);
$t40 = __loadF64($l8 + 568);
$l13 = $t40;
$t41 = __loadF64($l8 + 576);
$l14 = $t41;
$t42 = F1961::run($t36, (int)((($l5 + $l12) >= (0.9999999))), $t39, (int)((($l13 + $l14) >= (0.9999999))), $l3, $l4, $l7);
F1964::run(($l8 + 536) & 0xFFFFFFFF, $t42, ($l9 * $l5) + ($l10 * $l13), ($l9 * $l12) + ($l10 * $l14));
$t43 = __loadF64($l8 + 552);
$l4 = $t43;
$t44 = __loadF64($l8 + 544);
$l3 = $t44;
$t45 = __loadF64($l8 + 536);
$l10 = $t45;
} while (false);
__storeF64($l0 + 32, $l11);
__storeF64($l0 + 8, $l10);
__storeF64($l0 + 16, $l3);
__storeF64($l0 + 24, $l4);
break 7;
} while (false);
F1965::run(($l8 + 80) & 0xFFFFFFFF, $l13, $l12, $l5);
$t46 = __loadF64($l8 + 96);
$l5 = $t46;
$t47 = __loadF64($l8 + 88);
$l12 = $t47;
$t48 = __loadF64($l8 + 80);
$l13 = $t48;
F1965::run(($l8 + 56) & 0xFFFFFFFF, $l16, $l15, $l14);
$t49 = __loadF64($l8 + 72);
$l14 = $t49;
$t50 = __loadF64($l8 + 64);
$l15 = $t50;
$t51 = __loadF64($l8 + 56);
$l16 = $t51;
do {
do {
$t52 = ($l6 !== 4);
if ($t52) { break 1; }
$l4 = ($l9 * $l5) + ($l10 * $l14);
$l3 = ($l9 * $l12) + ($l10 * $l15);
$l10 = ($l9 * $l13) + ($l10 * $l16);
break 2;
} while (false);
F1966::run(($l8 + 32) & 0xFFFFFFFF, $l13, $l12, $l5, $l16, $l15, $l14, $l3, $l4, $l9, $l10, 1.0E-5, $l7);
$t53 = __loadF64($l8 + 48);
$l4 = $t53;
$t54 = __loadF64($l8 + 40);
$l3 = $t54;
$t55 = __loadF64($l8 + 32);
$l10 = $t55;
} while (false);
F1967::run(($l8 + 8) & 0xFFFFFFFF, $l10, $l3, $l4);
$t56 = __loadF64($l8 + 24);
$l4 = $t56;
$t57 = __loadF64($l8 + 16);
$l3 = $t57;
$t58 = __loadF64($l8 + 8);
$l10 = $t58;
break 5;
} while (false);
F1622::run(($l8 + 176) & 0xFFFFFFFF, $l13, $l12, $l5);
$t59 = __loadF64($l8 + 192);
$l5 = $t59;
$t60 = __loadF64($l8 + 184);
$l12 = $t60;
$t61 = __loadF64($l8 + 176);
$l13 = $t61;
F1622::run(($l8 + 152) & 0xFFFFFFFF, $l16, $l15, $l14);
$t62 = __loadF64($l8 + 168);
$l14 = $t62;
$t63 = __loadF64($l8 + 160);
$l15 = $t63;
$t64 = __loadF64($l8 + 152);
$l16 = $t64;
do {
do {
$t65 = ($l6 !== 6);
if ($t65) { break 1; }
$l4 = ($l9 * $l5) + ($l10 * $l14);
$l3 = ($l9 * $l12) + ($l10 * $l15);
$l10 = ($l9 * $l13) + ($l10 * $l16);
break 2;
} while (false);
F1966::run(($l8 + 128) & 0xFFFFFFFF, $l13, $l12, $l5, $l16, $l15, $l14, $l3, $l4, $l9, $l10, 1.0E-6, $l7);
$t66 = __loadF64($l8 + 144);
$l4 = $t66;
$t67 = __loadF64($l8 + 136);
$l3 = $t67;
$t68 = __loadF64($l8 + 128);
$l10 = $t68;
} while (false);
F1624::run(($l8 + 104) & 0xFFFFFFFF, $l10, $l3, $l4);
$t69 = __loadF64($l8 + 120);
$l4 = $t69;
$t70 = __loadF64($l8 + 112);
$l3 = $t70;
$t71 = __loadF64($l8 + 104);
$l10 = $t71;
break 4;
} while (false);
F1968::run(($l8 + 248) & 0xFFFFFFFF, $l13, $l12, $l5);
F1968::run(($l8 + 224) & 0xFFFFFFFF, $l16, $l15, $l14);
$t72 = __loadF64($l8 + 248);
$t73 = __loadF64($l8 + 224);
$t74 = __loadF64($l8 + 256);
$t75 = __loadF64($l8 + 232);
$t76 = __loadF64($l8 + 264);
$t77 = __loadF64($l8 + 240);
F1969::run(($l8 + 200) & 0xFFFFFFFF, ($l9 * $t72) + ($l10 * $t73), ($l9 * $t74) + ($l10 * $t75), ($l9 * $t76) + ($l10 * $t77));
$t78 = __loadF64($l8 + 216);
$l4 = $t78;
$t79 = __loadF64($l8 + 208);
$l3 = $t79;
$t80 = __loadF64($l8 + 200);
$l10 = $t80;
break 3;
} while (false);
$l4 = ($l9 * $l5) + ($l10 * $l14);
$l3 = ($l9 * $l12) + ($l10 * $l15);
$l10 = ($l9 * $l13) + ($l10 * $l16);
break 2;
} while (false);
F1968::run(($l8 + 392) & 0xFFFFFFFF, $l13, $l12, $l5);
F1968::run(($l8 + 368) & 0xFFFFFFFF, $l16, $l15, $l14);
$t81 = __loadF64($l8 + 392);
$t82 = __loadF64($l8 + 400);
$t83 = __loadF64($l8 + 408);
F1970::run(($l8 + 344) & 0xFFFFFFFF, $t81, $t82, $t83);
$t84 = __loadF64($l8 + 368);
$t85 = __loadF64($l8 + 376);
$t86 = __loadF64($l8 + 384);
F1970::run(($l8 + 320) & 0xFFFFFFFF, $t84, $t85, $t86);
$t87 = __loadF64($l8 + 344);
$t88 = __loadF64($l8 + 320);
$t89 = __loadF64($l8 + 352);
$t90 = __loadF64($l8 + 328);
$t91 = __loadF64($l8 + 360);
$t92 = __loadF64($l8 + 336);
F1971::run(($l8 + 296) & 0xFFFFFFFF, ($l9 * $t87) + ($l10 * $t88), ($l9 * $t89) + ($l10 * $t90), ($l9 * $t91) + ($l10 * $t92));
$t93 = __loadF64($l8 + 296);
$t94 = __loadF64($l8 + 304);
$t95 = __loadF64($l8 + 312);
F1969::run(($l8 + 272) & 0xFFFFFFFF, $t93, $t94, $t95);
$t96 = __loadF64($l8 + 288);
$l4 = $t96;
$t97 = __loadF64($l8 + 280);
$l3 = $t97;
$t98 = __loadF64($l8 + 272);
$l10 = $t98;
} while (false);
__storeF64($l0 + 32, $l11);
__storeF64($l0 + 24, $l4);
__storeF64($l0 + 16, $l3);
__storeF64($l0 + 8, $l10);
$l6 = 0;
break 2;
} while (false);
$l6 = 1;
} while (false);
__storeI328($l0 + 40, $l6);
$l2 = 1;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l8 + 656) & 0xFFFFFFFF;
}
}
