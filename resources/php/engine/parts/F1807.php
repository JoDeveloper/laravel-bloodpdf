<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1807 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l4 = ($__bloodpdfEngineG0 - 544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F687::run(($l4 + 400) & 0xFFFFFFFF, $l2, 44);
do {
$t0 = __loadI64($l4 + 408);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
$l6 = ($l0 + 952) & 0xFFFFFFFF;
$l7 = ($l0 + 1104) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 2432);
$l8 = __add64($t2, 1);
$l9 = ((($l4 + 248) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l10 = ((($l4 + 296) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l2 = 4294967160;
$l11 = ($l1 + 4294967260) & 0xFFFFFFFF;
$l12 = (int)(($l1 === 4294967294));
$l13 = (int)(($l1 === 158));
$l14 = ($l0 + 2850) & 0xFFFFFFFF;
$l15 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l8 === $l16);
if ($t3) { break 2; }
$t4 = __loadI32($l4 + 400);
$l1 = ($t4 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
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
$t5 = $l11;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 4; } else { break 1; }
} while (false);
$t6 = $l12;
if ($t6) { break 5; }
$t7 = ($l13 === 0);
if ($t7) { break 12; }
F59::run(($l4 + 56) & 0xFFFFFFFF, $l1);
$t8 = __loadI64($l4 + 72);
$l17 = $t8;
__storeI64($l4 + 216, $l17);
$t9 = __loadI64($l4 + 64);
__storeI64($l4 + 208, $t9);
$t10 = __loadI64($l4 + 56);
__storeI64($l4 + 200, $t10);
F60::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 200) & 0xFFFFFFFF);
$t11 = __loadI64($l4 + 48);
$l18 = $t11;
$t12 = __loadI64($l4 + 40);
$l19 = $t12;
$t13 = __loadI32($l4 + 36);
$l1 = $t13;
$t14 = __loadI32($l4 + 32);
$l20 = $t14;
do {
$t15 = ($l17 < 1);
if ($t15) { break 1; }
F61::run(($l4 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 184, $l19);
__storeI32($l4 + 180, $l1);
__storeI32($l4 + 176, $l20);
__storeI64($l4 + 192, $l18);
$t16 = F1245::run(($l4 + 176) & 0xFFFFFFFF);
$l1 = $t16 & 255;
do {
$t17 = ($l18 < 1);
if ($t17) { break 1; }
F61::run(($l4 + 176) & 0xFFFFFFFF);
} while (false);
$t18 = ($l1 === 3);
if ($t18) { break 12; }
$t19 = (((int)(($l16 === 0))) === 0);
if ($t19) { break 4; }
__storeI328($l0 + 2923, $l1);
break 12;
} while (false);
F1620::run(($l4 + 344) & 0xFFFFFFFF, $l1, $l3);
$t20 = ($l16 === 0);
if ($t20) { break 9; }
$t21 = __loadI64($l0 + 2432);
$l18 = $t21;
$t22 = __ltu64((__add64($l16, -1)), $l18);
if ($t22) { break 10; }
F41::run(936793786, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1623::run(($l4 + 296) & 0xFFFFFFFF, $l1, $l3, 0.0);
$t23 = __loadI64($l10);
__storeI64($l9, $t23);
$t24 = __loadI64($l10 + 8);
__storeI64($l9 + 8, $t24);
$t25 = __loadI64($l10 + 16);
__storeI64($l9 + 16, $t25);
$t26 = __loadI64($l4 + 312);
__storeI64($l4 + 264, $t26);
$t27 = __loadI64($l4 + 304);
__storeI64($l4 + 256, $t27);
$t28 = __loadI64($l4 + 296);
__storeI64($l4 + 248, $t28);
$t29 = ($l16 === 0);
if ($t29) { break 6; }
$t30 = __loadI64($l0 + 2432);
$l18 = $t30;
$t31 = __ltu64((__add64($l16, -1)), $l18);
if ($t31) { break 7; }
F41::run(936793786, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F60::run(($l4 + 8) & 0xFFFFFFFF, $l1);
$t32 = __loadI64($l4 + 24);
__storeI64($l4 + 240, $t32);
$t33 = __loadI64($l4 + 16);
__storeI64($l4 + 232, $t33);
$t34 = __loadI64($l4 + 8);
__storeI64($l4 + 224, $t34);
$t35 = F1621::run(($l4 + 224) & 0xFFFFFFFF);
$l18 = $t35;
do {
$t36 = __loadI64($l4 + 240);
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F61::run(($l4 + 224) & 0xFFFFFFFF);
} while (false);
$t38 = (($l18 & 255) !== 1);
if ($t38) { break 9; }
$l1 = (($l18 & 0xFFFFFFFF)) >> (8 & 31);
do {
$t39 = (((int)(($l16 === 0))) === 0);
if ($t39) { break 1; }
__storeI3216($l0 + 2848, $l1);
__storeI328($l14, $l1 >> (16 & 31));
break 10;
} while (false);
$t40 = __loadI64($l0 + 2432);
$l18 = $t40;
$t41 = __ltu64((__add64($l16, -1)), $l18);
if ($t41) { break 4; }
F41::run(936793786, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = __loadI64($l0 + 2432);
$l18 = $t42;
$t43 = __ltu64((__add64($l16, -1)), $l18);
if ($t43) { break 2; }
F41::run(936793786, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F59::run(($l4 + 104) & 0xFFFFFFFF, $l1);
$t44 = __loadI64($l4 + 120);
$l17 = $t44;
__storeI64($l4 + 168, $l17);
$t45 = __loadI64($l4 + 112);
__storeI64($l4 + 160, $t45);
$t46 = __loadI64($l4 + 104);
__storeI64($l4 + 152, $t46);
F60::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 152) & 0xFFFFFFFF);
$t47 = __loadI64($l4 + 96);
$l18 = $t47;
$t48 = __loadI64($l4 + 88);
$l19 = $t48;
$t49 = __loadI32($l4 + 84);
$l1 = $t49;
$t50 = __loadI32($l4 + 80);
$l20 = $t50;
do {
$t51 = ($l17 < 1);
if ($t51) { break 1; }
F61::run(($l4 + 152) & 0xFFFFFFFF);
} while (false);
__storeI64($l4 + 136, $l19);
__storeI32($l4 + 132, $l1);
__storeI32($l4 + 128, $l20);
__storeI64($l4 + 144, $l18);
$t52 = F1806::run(($l4 + 128) & 0xFFFFFFFF);
$l1 = $t52 & 255;
do {
$t53 = ($l18 < 1);
if ($t53) { break 1; }
F61::run(($l4 + 128) & 0xFFFFFFFF);
} while (false);
$t54 = ($l1 === 4);
if ($t54) { break 7; }
do {
$t55 = (((int)(($l16 === 0))) === 0);
if ($t55) { break 1; }
__storeI328($l0 + 2922, $l1);
break 8;
} while (false);
do {
$t56 = __loadI64($l0 + 2432);
$l18 = $t56;
$t57 = __ltu64((__add64($l16, -1)), $l18);
if ($t57) { break 1; }
F41::run(936793786, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = __loadI32($l0 + 2424);
$l20 = $t58;
do {
$t59 = __loadI64($l0 + 2440);
$t60 = ($t59 !== 0);
if ($t60) { break 1; }
__storeI64($l4 + 424, 0);
__storeI64($l4 + 440, 0);
__storeI64($l4 + 432, $l18);
__storeI32($l4 + 424, $l20);
F1866::run(($l4 + 424) & 0xFFFFFFFF, $l18, $l18);
$t61 = __loadI32($l4 + 424);
$l20 = $t61;
__storeI32($l0 + 2424, $l20);
$t62 = __loadI64($l4 + 432);
__storeI64($l0 + 2432, $t62);
$t63 = __loadI64($l4 + 440);
__storeI64($l0 + 2440, $t63);
} while (false);
__storeI328((((($l20 + $l2) & 0xFFFFFFFF) + 132) & 0xFFFFFFFF), $l1);
break 7;
} while (false);
$t64 = __loadI32($l0 + 2424);
$l20 = $t64;
do {
$t65 = __loadI64($l0 + 2440);
$t66 = ($t65 !== 0);
if ($t66) { break 1; }
__storeI64($l4 + 448, 0);
__storeI64($l4 + 464, 0);
__storeI64($l4 + 456, $l18);
__storeI32($l4 + 448, $l20);
F1866::run(($l4 + 448) & 0xFFFFFFFF, $l18, $l18);
$t67 = __loadI32($l4 + 448);
$l20 = $t67;
__storeI32($l0 + 2424, $l20);
$t68 = __loadI64($l4 + 456);
__storeI64($l0 + 2432, $t68);
$t69 = __loadI64($l4 + 464);
__storeI64($l0 + 2440, $t69);
} while (false);
__storeI328((((($l20 + $l2) & 0xFFFFFFFF) + 131) & 0xFFFFFFFF), $l1);
break 6;
} while (false);
$t70 = __loadI32($l0 + 2424);
$l20 = $t70;
do {
$t71 = __loadI64($l0 + 2440);
$t72 = ($t71 !== 0);
if ($t72) { break 1; }
__storeI64($l4 + 472, 0);
__storeI64($l4 + 488, 0);
__storeI64($l4 + 480, $l18);
__storeI32($l4 + 472, $l20);
F1866::run(($l4 + 472) & 0xFFFFFFFF, $l18, $l18);
$t73 = __loadI32($l4 + 472);
$l20 = $t73;
__storeI32($l0 + 2424, $l20);
$t74 = __loadI64($l4 + 480);
__storeI64($l0 + 2432, $t74);
$t75 = __loadI64($l4 + 488);
__storeI64($l0 + 2440, $t75);
} while (false);
$l20 = ($l20 + $l2) & 0xFFFFFFFF;
__storeI328((($l20 + 130) & 0xFFFFFFFF), $l1 >> (16 & 31));
__storeI3216((($l20 + 128) & 0xFFFFFFFF), $l1);
break 5;
} while (false);
__copy($__bloodpdfEngineM, $l7, ($l4 + 248) & 0xFFFFFFFF, 48);
break 4;
} while (false);
$t76 = __loadI32($l0 + 2424);
$l1 = $t76;
do {
$t77 = __loadI64($l0 + 2440);
$t78 = ($t77 !== 0);
if ($t78) { break 1; }
__storeI64($l4 + 496, 0);
__storeI64($l4 + 512, 0);
__storeI64($l4 + 504, $l18);
__storeI32($l4 + 496, $l1);
F1866::run(($l4 + 496) & 0xFFFFFFFF, $l18, $l18);
$t79 = __loadI32($l4 + 496);
$l1 = $t79;
__storeI32($l0 + 2424, $l1);
$t80 = __loadI64($l4 + 504);
__storeI64($l0 + 2432, $t80);
$t81 = __loadI64($l4 + 512);
__storeI64($l0 + 2440, $t81);
} while (false);
__copy($__bloodpdfEngineM, ((($l1 + $l2) & 0xFFFFFFFF) + 56) & 0xFFFFFFFF, ($l4 + 248) & 0xFFFFFFFF, 48);
break 3;
} while (false);
__copy($__bloodpdfEngineM, $l6, ($l4 + 344) & 0xFFFFFFFF, 56);
break 2;
} while (false);
$t82 = __loadI32($l0 + 2424);
$l1 = $t82;
do {
$t83 = __loadI64($l0 + 2440);
$t84 = ($t83 !== 0);
if ($t84) { break 1; }
__storeI64($l4 + 520, 0);
__storeI64($l4 + 536, 0);
__storeI64($l4 + 528, $l18);
__storeI32($l4 + 520, $l1);
F1866::run(($l4 + 520) & 0xFFFFFFFF, $l18, $l18);
$t85 = __loadI32($l4 + 520);
$l1 = $t85;
__storeI32($l0 + 2424, $l1);
$t86 = __loadI64($l4 + 528);
__storeI64($l0 + 2432, $t86);
$t87 = __loadI64($l4 + 536);
__storeI64($l0 + 2440, $t87);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + $l2) & 0xFFFFFFFF, ($l4 + 344) & 0xFFFFFFFF, 56);
} while (false);
$l15 = __add64($l15, 1);
$l15 = (($l15 === $l5)) ? 0 : $l15;
$l16 = __add64($l16, 1);
$l2 = ($l2 + 440) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t88 = __loadI32($l4 + 400);
$t89 = __loadI64($l4 + 416);
F69::run($t88, $l5, $t89);
$__bloodpdfEngineG0 = ($l4 + 544) & 0xFFFFFFFF;
}
}
