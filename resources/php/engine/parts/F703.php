<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F703 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l14 = 0;
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F60::run(($l3 + 112) & 0xFFFFFFFF, $l1);
__storeI64($l3 + 404, 0);
__storeI32($l3 + 400, 309776);
__storeI64($l3 + 412, 0);
__storeI32($l3 + 420, 0);
$t0 = __loadI64($l3 + 128);
$l4 = $t0;
__storeI64($l3 + 440, $l4);
$t1 = __loadI64($l3 + 120);
$l5 = $t1;
__storeI64($l3 + 432, $l5);
$t2 = __loadI64($l3 + 112);
__storeI64($l3 + 424, $t2);
$l6 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t3 = __loadI64($l1 + 16);
$l5 = $t3;
$t4 = __loadI64($l1 + 8);
$l7 = (int)(($l5 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = __loadI32($l1);
$l9 = ($l7) ? $l1 : $t5;
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t6 = !__ltu64($l5, $l6);
if ($t6) { break 1; }
__storeI64($l3 + 344, 0);
__storeI64($l3 + 336, 4);
__storeI32($l3 + 332, 0);
__storeI32($l3 + 328, 302591);
F1711::run(($l3 + 96) & 0xFFFFFFFF, ($l3 + 424) & 0xFFFFFFFF, ($l3 + 328) & 0xFFFFFFFF, $l5);
$t7 = __loadI64($l3 + 96);
$t8 = (((int)(($t7 === 0))) === 0);
if ($t8) { break 2; }
$t9 = __loadI64($l3 + 104);
$l5 = $t9;
$l10 = __add64($l5, 4);
$t10 = __ltu64($l10, $l5);
if ($t10) { break 3; }
$l11 = 0;
$l12 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l9 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l11 & 255;
$l5 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t11 = __ltu64($l5, $l8);
if ($t11) { break 1; }
$l12 = $l5;
break 10;
} while (false);
$t12 = __loadI328U($l7);
$l14 = $t12;
$t13 = ($l13 === 0);
if ($t13) { break 2; }
$l15 = __add64($l5, 1);
do {
$t14 = ($l14 !== 92);
if ($t14) { break 1; }
$t15 = !__ltu64($l15, $l8);
if ($t15) { break 1; }
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l5 = __add64($l5, 2);
continue 2;
} while (false);
break;
}
$l11 = (($l14 === $l13)) ? 0 : $l11;
$l12 = $l15;
continue 2;
} while (false);
do {
do {
do {
$t16 = ($l14 + 4294967257) & 0xFFFFFFFF;
if ($t16 === 0) { break 3; } elseif ($t16 === 1) { break 2; } elseif ($t16 === 2) { break 10; } else { break 1; }
} while (false);
$t17 = ($l14 === 34);
if ($t17) { break 2; }
} while (false);
$l14 = 0;
} while (false);
$l12 = __add64($l12, 1);
$l11 = $l14;
continue 1;
}
} while (false);
$t18 = ($l4 < 1);
if ($t18) { break 4; }
break 3;
} while (false);
$t19 = ($l4 >= 1);
if ($t19) { break 2; }
break 3;
} while (false);
F38::run(1530372235, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l3 + 424) & 0xFFFFFFFF);
} while (false);
$l14 = ($l3 + 400) & 0xFFFFFFFF;
$t20 = __loadI64($l3 + 416);
$l5 = $t20;
$t21 = __loadI64($l3 + 408);
$l15 = $t21;
$t22 = __loadI32($l3 + 404);
$l7 = $t22;
break 4;
} while (false);
F78::run(($l3 + 72) & 0xFFFFFFFF, $l1, $l10, $l12);
$t23 = __loadI64($l3 + 88);
__storeI64($l3 + 320, $t23);
$t24 = __loadI64($l3 + 80);
__storeI64($l3 + 312, $t24);
$t25 = __loadI64($l3 + 72);
__storeI64($l3 + 304, $t25);
F59::run(($l3 + 48) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF);
$t26 = __loadI64($l3 + 64);
$l5 = $t26;
$t27 = __loadI64($l3 + 56);
$l15 = $t27;
$t28 = __loadI32($l3 + 52);
$l7 = $t28;
$t29 = __loadI32($l3 + 48);
$l14 = $t29;
do {
$t30 = __loadI64($l3 + 320);
$t31 = ($t30 < 1);
if ($t31) { break 1; }
F61::run(($l3 + 304) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 296, $l5);
__storeI64($l3 + 288, $l15);
__storeI32($l3 + 284, $l7);
__storeI32($l3 + 280, $l14);
F699::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 280) & 0xFFFFFFFF);
$t32 = __loadI64($l3 + 40);
$l5 = $t32;
$t33 = __loadI64($l3 + 32);
$l15 = $t33;
$t34 = __loadI32($l3 + 28);
$l7 = $t34;
$t35 = __loadI32($l3 + 24);
$l14 = $t35;
do {
$t36 = __loadI64($l3 + 296);
$t37 = ($t36 < 1);
if ($t37) { break 1; }
F61::run(($l3 + 280) & 0xFFFFFFFF);
} while (false);
__storeI64($l3 + 392, $l5);
__storeI64($l3 + 384, $l15);
__storeI32($l3 + 380, $l7);
__storeI32($l3 + 376, $l14);
F60::run($l3, ($l3 + 376) & 0xFFFFFFFF);
__storeI64($l3 + 272, 0);
__storeI64($l3 + 264, 5);
__storeI32($l3 + 260, 0);
__storeI32($l3 + 256, 300373);
$t38 = __loadI64($l3 + 16);
$l10 = $t38;
__storeI64($l3 + 368, $l10);
$t39 = __loadI64($l3 + 8);
__storeI64($l3 + 360, $t39);
$t40 = __loadI64($l3);
__storeI64($l3 + 352, $t40);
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
$t41 = F165::run(($l3 + 352) & 0xFFFFFFFF, ($l3 + 256) & 0xFFFFFFFF);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 1; }
$t43 = (($l2 & 1) === 0);
if ($t43) { break 2; }
__storeI64($l3 + 248, 0);
__storeI64($l3 + 240, 15);
__storeI32($l3 + 236, 0);
__storeI32($l3 + 232, 301107);
$t44 = F165::run(($l3 + 352) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 3; }
$t46 = ($l10 >= 1);
if ($t46) { break 4; }
break 6;
} while (false);
do {
$t47 = ($l10 < 1);
if ($t47) { break 1; }
F61::run(($l3 + 352) & 0xFFFFFFFF);
} while (false);
$t48 = $l2 & 1;
if ($t48) { break 8; }
$t49 = __loadI64($l3 + 416);
$l15 = $t49;
$t50 = __loadI64($l3 + 408);
$t51 = (((int)((((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t50) === 0))) === 0);
if ($t51) { break 9; }
$t52 = __loadI64($l3 + 392);
$l10 = $t52;
__storeI64($l3 + 152, $l10);
$t53 = __loadI64($l3 + 384);
__storeI64($l3 + 144, $t53);
$t54 = __loadI64($l3 + 376);
__storeI64($l3 + 136, $t54);
do {
do {
$t55 = ($l10 > 0);
if ($t55) { break 1; }
$t56 = ($l10 !== -5764607523034234880);
if ($t56) { break 2; }
} while (false);
F179::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
do {
$t57 = ($l5 < 1);
if ($t57) { break 1; }
F61::run(($l3 + 376) & 0xFFFFFFFF);
} while (false);
do {
$t58 = ($l15 < 1);
if ($t58) { break 1; }
F61::run(($l3 + 400) & 0xFFFFFFFF);
} while (false);
$t59 = __loadI64($l3 + 152);
__storeI64($l3 + 416, $t59);
$t60 = __loadI64($l3 + 144);
__storeI64($l3 + 408, $t60);
$t61 = __loadI64($l3 + 136);
__storeI64($l3 + 400, $t61);
break 10;
} while (false);
do {
$t62 = ($l10 < 1);
if ($t62) { break 1; }
F61::run(($l3 + 352) & 0xFFFFFFFF);
} while (false);
do {
$t63 = __loadI64($l3 + 416);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F61::run(($l3 + 400) & 0xFFFFFFFF);
} while (false);
$t65 = ($l4 >= 1);
if ($t65) { break 11; }
$l14 = ($l3 + 376) & 0xFFFFFFFF;
break 12;
} while (false);
__storeI64($l3 + 224, 0);
__storeI64($l3 + 216, 27);
__storeI32($l3 + 212, 0);
__storeI32($l3 + 208, 301123);
$t66 = F165::run(($l3 + 352) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF);
$t67 = (($t66 & 1) === 0);
if ($t67) { break 2; }
$t68 = ($l10 < 1);
if ($t68) { break 3; }
} while (false);
F61::run(($l3 + 352) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l3 + 200, 0);
__storeI64($l3 + 192, 29);
__storeI32($l3 + 188, 0);
__storeI32($l3 + 184, 301151);
$t69 = F165::run(($l3 + 352) & 0xFFFFFFFF, ($l3 + 184) & 0xFFFFFFFF);
$l14 = $t69;
do {
$t70 = ($l10 < 1);
if ($t70) { break 1; }
F61::run(($l3 + 352) & 0xFFFFFFFF);
} while (false);
$t71 = (($l14 & 1) === 0);
if ($t71) { break 2; }
} while (false);
$t72 = __loadI64($l3 + 416);
$l15 = $t72;
$t73 = __loadI64($l3 + 408);
$t74 = (((int)((((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t73) === 0))) === 0);
if ($t74) { break 2; }
$t75 = __loadI64($l3 + 392);
$l10 = $t75;
__storeI64($l3 + 176, $l10);
$t76 = __loadI64($l3 + 384);
__storeI64($l3 + 168, $t76);
$t77 = __loadI64($l3 + 376);
__storeI64($l3 + 160, $t77);
do {
do {
$t78 = ($l10 > 0);
if ($t78) { break 1; }
$t79 = ($l10 !== -5764607523034234880);
if ($t79) { break 2; }
} while (false);
F179::run(($l3 + 160) & 0xFFFFFFFF);
} while (false);
do {
$t80 = ($l5 < 1);
if ($t80) { break 1; }
F61::run(($l3 + 376) & 0xFFFFFFFF);
} while (false);
do {
$t81 = ($l15 < 1);
if ($t81) { break 1; }
F61::run(($l3 + 400) & 0xFFFFFFFF);
} while (false);
$t82 = __loadI64($l3 + 176);
__storeI64($l3 + 416, $t82);
$t83 = __loadI64($l3 + 168);
__storeI64($l3 + 408, $t83);
$t84 = __loadI64($l3 + 160);
__storeI64($l3 + 400, $t84);
break 5;
} while (false);
do {
$t85 = __loadI64($l3 + 416);
$t86 = ($t85 < 1);
if ($t86) { break 1; }
F61::run(($l3 + 400) & 0xFFFFFFFF);
} while (false);
$t87 = ($l4 >= 1);
if ($t87) { break 6; }
$l14 = ($l3 + 376) & 0xFFFFFFFF;
break 7;
} while (false);
$t88 = ($l5 < 1);
if ($t88) { break 3; }
F61::run(($l3 + 376) & 0xFFFFFFFF);
break 3;
} while (false);
$t89 = ($l5 < 1);
if ($t89) { break 2; }
F61::run(($l3 + 376) & 0xFFFFFFFF);
break 2;
} while (false);
$t90 = ($l5 < 1);
if ($t90) { break 1; }
F61::run(($l3 + 376) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l12, 1);
$t91 = ($l5 !== 0);
if ($t91) { continue 1; }
break;
}
F38::run(1530372235, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l3 + 424) & 0xFFFFFFFF);
$l14 = ($l3 + 376) & 0xFFFFFFFF;
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l15);
__storeI32($l0 + 4, $l7);
$t92 = __loadI32($l14);
__storeI32($l0, $t92);
$__bloodpdfEngineG0 = ($l3 + 448) & 0xFFFFFFFF;
}
}
