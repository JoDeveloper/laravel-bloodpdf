<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1008 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__bloodpdfEngineG0 - 736) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1016::run(($l2 + 712) & 0xFFFFFFFF, $l1, 59);
$l3 = ((($l2 + 280) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$t0 = __loadI64($l2 + 720);
$l4 = $t0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l5 === $l4);
if ($t1) { break 2; }
$t2 = __loadI32($l2 + 712);
F59::run(($l2 + 256) & 0xFFFFFFFF, ($t2 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 272);
$l9 = $t3;
__storeI64($l2 + 704, $l9);
$t4 = __loadI64($l2 + 264);
$l10 = $t4;
__storeI64($l2 + 696, $l10);
$t5 = __loadI32($l2 + 260);
__storeI32($l2 + 692, $t5);
$t6 = __loadI32($l2 + 256);
$l1 = $t6;
__storeI32($l2 + 688, $l1);
$l5 = __add64($l5, 1);
do {
$l11 = (int)(($l9 < -6917529027641081856));
$l12 = ($l11) ? ((__shru64($l9, 56)) & 31) : $l10;
$t7 = (((int)(($l12 === 0))) === 0);
if ($t7) { break 1; }
$t8 = ($l9 < 1);
if ($t8) { continue 2; }
F61::run(($l2 + 688) & 0xFFFFFFFF);
continue 2;
} while (false);
$l10 = 0;
$l11 = ($l11) ? (($l2 + 688) & 0xFFFFFFFF) : $l1;
$l1 = $l11;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l12 === $l10);
if ($t9) { break 2; }
do {
$t10 = __loadI328U($l1);
$t11 = ($t10 === 58);
if ($t11) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l10 = __add64($l10, 1);
continue 2;
} while (false);
break;
}
__storeI64($l2 + 408, $l12);
__storeI32($l2 + 404, 0);
__storeI32($l2 + 400, $l11);
__storeI64($l2 + 416, (($l9 === 0)) ? 0 : -5764607523034234880);
F308::run(($l2 + 232) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l10, 1, 872228409);
$t12 = __loadI64($l2 + 248);
__storeI64($l2 + 584, $t12);
$t13 = __loadI64($l2 + 240);
__storeI64($l2 + 576, $t13);
$t14 = __loadI64($l2 + 232);
__storeI64($l2 + 568, $t14);
F59::run(($l2 + 208) & 0xFFFFFFFF, ($l2 + 568) & 0xFFFFFFFF);
$t15 = __loadI64($l2 + 224);
$l9 = $t15;
__storeI64($l2 + 560, $l9);
$t16 = __loadI64($l2 + 216);
__storeI64($l2 + 552, $t16);
$t17 = __loadI64($l2 + 208);
__storeI64($l2 + 544, $t17);
F1006::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF);
__storeI32($l2 + 668, 0);
$t18 = __loadI64($l2 + 200);
$l12 = $t18;
__storeI64($l2 + 680, $l12);
$t19 = __loadI64($l2 + 192);
$l13 = $t19;
__storeI64($l2 + 672, $l13);
$t20 = __loadI32($l2 + 184);
__storeI32($l2 + 664, $t20);
do {
$t21 = ($l9 < 1);
if ($t21) { break 1; }
F61::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 380, 0);
$t22 = __loadI64($l2 + 704);
$l9 = $t22;
__storeI64($l2 + 392, (($l9 === 0)) ? 0 : -5764607523034234880);
$t23 = __loadI32($l2 + 688);
$l1 = (int)(($l9 < -6917529027641081856));
__storeI32($l2 + 376, ($l1) ? (($l2 + 688) & 0xFFFFFFFF) : $t23);
$t24 = __loadI64($l2 + 696);
$l9 = ($l1) ? ((__shru64($l9, 56)) & 31) : $t24;
__storeI64($l2 + 384, $l9);
F308::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF, __add64($l10, 1), $l9, 1, 872228409);
$t25 = __loadI64($l2 + 176);
__storeI64($l2 + 536, $t25);
$t26 = __loadI64($l2 + 168);
__storeI64($l2 + 528, $t26);
$t27 = __loadI64($l2 + 160);
__storeI64($l2 + 520, $t27);
F59::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 520) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 152);
$l10 = $t28;
$t29 = __loadI64($l2 + 144);
$l9 = $t29;
$t30 = __loadI32($l2 + 140);
$l1 = $t30;
$t31 = __loadI32($l2 + 136);
$l11 = $t31;
do {
$t32 = __loadI64($l2 + 704);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F61::run(($l2 + 688) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 656, $l10);
__storeI64($l2 + 648, $l9);
__storeI32($l2 + 644, $l1);
__storeI32($l2 + 640, $l11);
F1006::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 640) & 0xFFFFFFFF);
__storeI32($l2 + 620, 0);
__storeI64($l2 + 512, 0);
__storeI64($l2 + 504, 9);
__storeI32($l2 + 500, 0);
__storeI32($l2 + 496, 264268);
$t34 = __loadI64($l2 + 128);
$l10 = $t34;
__storeI64($l2 + 632, $l10);
$t35 = __loadI64($l2 + 120);
__storeI64($l2 + 624, $t35);
$t36 = __loadI32($l2 + 112);
__storeI32($l2 + 616, $t36);
$t37 = F76::run(($l2 + 616) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF);
$l1 = $t37;
do {
$t38 = ($l10 < 1);
if ($t38) { break 1; }
F61::run(($l2 + 616) & 0xFFFFFFFF);
} while (false);
$t39 = (($l1 & 1) === 0);
if ($t39) { break 3; }
__storeI32($l2 + 356, 0);
$t40 = __loadI64($l2 + 656);
$l10 = $t40;
__storeI64($l2 + 368, (($l10 === 0)) ? 0 : -5764607523034234880);
$t41 = __loadI32($l2 + 640);
$l1 = (int)(($l10 < -6917529027641081856));
__storeI32($l2 + 352, ($l1) ? (($l2 + 640) & 0xFFFFFFFF) : $t41);
$t42 = __loadI64($l2 + 648);
$l10 = ($l1) ? ((__shru64($l10, 56)) & 31) : $t42;
__storeI64($l2 + 360, $l10);
$l9 = __add64($l10, -9);
$t43 = __ltu64($l10, $l9);
if ($t43) { break 6; }
F308::run(($l2 + 88) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF, 0, $l9, 1, 872228409);
$t44 = __loadI64($l2 + 104);
__storeI64($l2 + 488, $t44);
$t45 = __loadI64($l2 + 96);
__storeI64($l2 + 480, $t45);
$t46 = __loadI64($l2 + 88);
__storeI64($l2 + 472, $t46);
F59::run(($l2 + 64) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF);
__storeI64($l2 + 464, 0);
__storeI64($l2 + 456, 1);
__storeI32($l2 + 452, 0);
__storeI32($l2 + 448, 303940);
$t47 = __loadI64($l2 + 80);
$l10 = $t47;
__storeI64($l2 + 608, $l10);
$t48 = __loadI64($l2 + 72);
$l9 = $t48;
__storeI64($l2 + 600, $l9);
$t49 = __loadI32($l2 + 68);
__storeI32($l2 + 596, $t49);
$t50 = __loadI32($l2 + 64);
$l1 = $t50;
__storeI32($l2 + 592, $l1);
$t51 = F76::run(($l2 + 592) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$t52 = (($t51 & 1) === 0);
if ($t52) { break 2; }
__storeI32($l2 + 332, 0);
__storeI64($l2 + 344, (($l10 === 0)) ? 0 : -5764607523034234880);
$l11 = (int)(($l10 < -6917529027641081856));
__storeI32($l2 + 328, ($l11) ? (($l2 + 592) & 0xFFFFFFFF) : $l1);
$l10 = ($l11) ? ((__shru64($l10, 56)) & 31) : $l9;
__storeI64($l2 + 336, $l10);
$l9 = __add64($l10, -1);
$t53 = __ltu64($l10, $l9);
if ($t53) { break 7; }
F308::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 328) & 0xFFFFFFFF, 0, $l9, 1, 872228409);
$t54 = __loadI64($l2 + 56);
__storeI64($l2 + 440, $t54);
$t55 = __loadI64($l2 + 48);
__storeI64($l2 + 432, $t55);
$t56 = __loadI64($l2 + 40);
__storeI64($l2 + 424, $t56);
F59::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 424) & 0xFFFFFFFF);
$t57 = __loadI64($l2 + 32);
$l10 = $t57;
$t58 = __loadI64($l2 + 24);
$l9 = $t58;
$t59 = __loadI32($l2 + 20);
$l1 = $t59;
$t60 = __loadI32($l2 + 16);
$l11 = $t60;
do {
$t61 = __loadI64($l2 + 608);
$t62 = ($t61 < 1);
if ($t62) { break 1; }
F61::run(($l2 + 592) & 0xFFFFFFFF);
} while (false);
do {
$t63 = __loadI64($l2 + 656);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F61::run(($l2 + 640) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 656, $l10);
__storeI64($l2 + 648, $l9);
__storeI32($l2 + 644, $l1);
__storeI32($l2 + 640, $l11);
break 3;
} while (false);
$t65 = ($l9 < 1);
if ($t65) { continue 3; }
F61::run(($l2 + 688) & 0xFFFFFFFF);
continue 3;
} while (false);
$t66 = ($l10 < 1);
if ($t66) { break 1; }
F61::run(($l2 + 592) & 0xFFFFFFFF);
} while (false);
do {
do {
$t67 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $l13) === 0);
if ($t67) { break 1; }
$t68 = __loadI64($l2 + 656);
$l10 = $t68;
$t69 = __loadI64($l2 + 648);
$t70 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t69) === 0);
if ($t70) { break 2; }
$t71 = __loadI64($l2 + 656);
__storeI64($l3 + 16, $t71);
$t72 = __loadI64($l2 + 648);
__storeI64($l3 + 8, $t72);
$t73 = __loadI64($l2 + 640);
__storeI64($l3, $t73);
$t74 = __loadI64($l2 + 664);
__storeI64($l2 + 280, $t74);
$t75 = __loadI64($l2 + 672);
__storeI64($l2 + 288, $t75);
$t76 = __loadI64($l2 + 680);
__storeI64($l2 + 296, $t76);
do {
$t77 = __ltu64($l6, $l7);
if ($t77) { break 1; }
$t78 = ($l6 === -1);
if ($t78) { break 8; }
F68::run($l2, $l8, $l6, $l7, 48, 872228409);
$t79 = __loadI32($l2);
$l8 = $t79;
$t80 = __loadI64($l2 + 8);
$l7 = $t80;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + (__mul32((($l6 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF, 48);
$l6 = __add64($l6, 1);
continue 3;
} while (false);
do {
$t81 = __loadI64($l2 + 656);
$t82 = ($t81 < 1);
if ($t82) { break 1; }
F61::run(($l2 + 640) & 0xFFFFFFFF);
} while (false);
$t83 = ($l12 < 1);
if ($t83) { continue 2; }
F61::run(($l2 + 664) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t84 = ($l10 < 1);
if ($t84) { break 1; }
F61::run(($l2 + 640) & 0xFFFFFFFF);
} while (false);
$t85 = ($l12 < 1);
if ($t85) { continue 1; }
F61::run(($l2 + 664) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t86 = __loadI32($l2 + 712);
$t87 = __loadI64($l2 + 728);
F69::run($t86, $l4, $t87);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
$__bloodpdfEngineG0 = ($l2 + 736) & 0xFFFFFFFF;
return;
} while (false);
F38::run(436114204, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(436114204, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(436114204, 100);
throw new \RuntimeException('wasm trap: unreachable');
}
}
