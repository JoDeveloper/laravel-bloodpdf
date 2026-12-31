<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1651 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0;
do {
$t0 = ($l5 >= 65);
if ($t0) { break 1; }
F59::run(($l6 + 96) & 0xFFFFFFFF, $l0);
$t1 = __loadI64($l6 + 112);
$l8 = $t1;
__storeI64($l6 + 504, $l8);
$t2 = __loadI64($l6 + 104);
$l9 = $t2;
__storeI64($l6 + 496, $l9);
$t3 = __loadI64($l6 + 96);
__storeI64($l6 + 488, $t3);
do {
$t4 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9) !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l8 < 1);
if ($t5) { break 1; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
} while (false);
$l7 = $l3 ^ 1;
break 2;
} while (false);
F64::run(($l6 + 464) & 0xFFFFFFFF, ($l6 + 488) & 0xFFFFFFFF);
$t6 = __loadI32($l6 + 464);
$l0 = $t6;
do {
$t7 = __loadI64($l6 + 472);
$l9 = $t7;
$t8 = ($l9 !== 0);
if ($t8) { break 1; }
$t9 = __loadI64($l6 + 480);
F69::run($l0, 0, $t9);
do {
$t10 = __loadI64($l6 + 504);
$t11 = ($t10 < 1);
if ($t11) { break 1; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
} while (false);
$l7 = $l3 ^ 1;
break 2;
} while (false);
__storeI64($l6 + 376, 0);
__storeI64($l6 + 368, 2);
__storeI32($l6 + 364, 0);
__storeI32($l6 + 360, 266194);
do {
$t12 = F1677::run($l0, $l9, ($l6 + 360) & 0xFFFFFFFF, 1, $l1, $l2, $l3, $l4, $l5);
$l7 = $t12 & 255;
$t13 = ($l7 === 2);
if ($t13) { break 1; }
$t14 = __loadI64($l6 + 480);
F69::run($l0, $l9, $t14);
$t15 = __loadI64($l6 + 504);
$t16 = ($t15 < 1);
if ($t16) { break 2; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l6 + 352, 0);
__storeI64($l6 + 344, 3);
__storeI32($l6 + 340, 0);
__storeI32($l6 + 336, 271681);
do {
$t17 = F1677::run($l0, $l9, ($l6 + 336) & 0xFFFFFFFF, 0, $l1, $l2, $l3, $l4, $l5);
$l7 = $t17 & 255;
$t18 = ($l7 === 2);
if ($t18) { break 1; }
$t19 = __loadI64($l6 + 480);
F69::run($l0, $l9, $t19);
$t20 = __loadI64($l6 + 504);
$t21 = ($t20 < 1);
if ($t21) { break 2; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l6 + 328, 0);
__storeI64($l6 + 320, 3);
__storeI32($l6 + 316, 0);
__storeI32($l6 + 312, 263852);
$t22 = F674::run($l0, ($l6 + 312) & 0xFFFFFFFF);
$l7 = $t22;
do {
$t23 = ($l9 === 1);
if ($t23) { break 1; }
$t24 = (($l7 & 1) === 0);
if ($t24) { break 1; }
do {
$t25 = __loadI64($l6 + 504);
$t26 = ($t25 < 1);
if ($t26) { break 1; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
} while (false);
__storeI64($l6 + 456, 0);
__storeI64($l6 + 448, 0);
__storeI64($l6 + 440, 0);
__storeI64($l6 + 432, 0);
$l7 = ($l0 + 24) & 0xFFFFFFFF;
$l8 = 1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l9 === $l8);
if ($t27) { break 2; }
do {
$t28 = !__ltu64(1, $l8);
if ($t28) { break 1; }
F88::run(($l6 + 432) & 0xFFFFFFFF, 32);
} while (false);
$l8 = __add64($l8, 1);
F89::run(($l6 + 432) & 0xFFFFFFFF, $l7);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t29 = __loadI64($l6 + 480);
F69::run($l0, $l9, $t29);
F120::run(($l6 + 32) & 0xFFFFFFFF, ($l6 + 432) & 0xFFFFFFFF);
$t30 = __loadI32($l6 + 32);
$t31 = __loadI64($l6 + 40);
F598::run(($l6 + 8) & 0xFFFFFFFF, $t30, $t31);
$t32 = __loadI64($l6 + 24);
$l8 = $t32;
__storeI64($l6 + 304, $l8);
$t33 = __loadI64($l6 + 16);
__storeI64($l6 + 296, $t33);
$t34 = __loadI64($l6 + 8);
__storeI64($l6 + 288, $t34);
F118::run(($l6 + 432) & 0xFFFFFFFF);
$t35 = F1651::run(($l6 + 288) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, ($l5 + 1) & 0xFFFFFFFF);
$l7 = $t35;
do {
$t36 = ($l8 < 1);
if ($t36) { break 1; }
F61::run(($l6 + 288) & 0xFFFFFFFF);
} while (false);
$l7 = $l7 ^ 1;
break 2;
} while (false);
$t37 = __loadI64($l6 + 480);
F69::run($l0, $l9, $t37);
__storeI64($l6 + 280, 0);
__storeI64($l6 + 272, 1);
__storeI32($l6 + 268, 0);
__storeI32($l6 + 264, 302742);
do {
do {
do {
$t38 = F165::run(($l6 + 488) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF);
$t39 = (($t38 & 1) === 0);
if ($t39) { break 1; }
__storeI64($l6 + 256, 0);
__storeI64($l6 + 248, 1);
__storeI32($l6 + 244, 0);
__storeI32($l6 + 240, 302356);
$t40 = F76::run(($l6 + 488) & 0xFFFFFFFF, ($l6 + 240) & 0xFFFFFFFF);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
$t42 = __loadI64($l6 + 504);
$l8 = $t42;
$t43 = __loadI64($l6 + 496);
$l8 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t43;
$l9 = __add64($l8, -1);
$t44 = __ltu64($l8, $l9);
if ($t44) { break 2; }
F78::run(($l6 + 72) & 0xFFFFFFFF, ($l6 + 488) & 0xFFFFFFFF, 1, $l9);
$t45 = __loadI64($l6 + 88);
$l8 = $t45;
__storeI64($l6 + 232, $l8);
$t46 = __loadI64($l6 + 80);
__storeI64($l6 + 224, $t46);
$t47 = __loadI64($l6 + 72);
__storeI64($l6 + 216, $t47);
F59::run(($l6 + 48) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
$t48 = __loadI64($l6 + 64);
__storeI64($l6 + 424, $t48);
$t49 = __loadI64($l6 + 56);
__storeI64($l6 + 416, $t49);
$t50 = __loadI64($l6 + 48);
__storeI64($l6 + 408, $t50);
do {
$t51 = ($l8 < 1);
if ($t51) { break 1; }
F61::run(($l6 + 216) & 0xFFFFFFFF);
} while (false);
F64::run(($l6 + 384) & 0xFFFFFFFF, ($l6 + 408) & 0xFFFFFFFF);
__storeI64($l6 + 208, 0);
__storeI64($l6 + 200, 1);
__storeI32($l6 + 196, 0);
__storeI32($l6 + 192, 302742);
do {
do {
$t52 = F165::run(($l6 + 408) & 0xFFFFFFFF, ($l6 + 192) & 0xFFFFFFFF);
$t53 = (($t52 & 1) === 0);
if ($t53) { break 1; }
$t54 = __loadI64($l6 + 392);
$l9 = $t54;
$t55 = __loadI32($l6 + 384);
$l0 = $t55;
break 2;
} while (false);
do {
$t56 = __loadI64($l6 + 392);
$l9 = $t56;
$t57 = ($l9 !== 0);
if ($t57) { break 1; }
$t58 = __loadI32($l6 + 384);
$l0 = $t58;
break 5;
} while (false);
__storeI64($l6 + 184, 0);
__storeI64($l6 + 176, 3);
__storeI32($l6 + 172, 0);
__storeI32($l6 + 168, 263852);
$t59 = __loadI32($l6 + 384);
$l0 = $t59;
$t60 = F674::run($l0, ($l6 + 168) & 0xFFFFFFFF);
$t61 = (($t60 & 1) === 0);
if ($t61) { break 4; }
} while (false);
$t62 = __loadI64($l6 + 400);
F69::run($l0, $l9, $t62);
do {
$t63 = __loadI64($l6 + 504);
$t64 = ($t63 < 1);
if ($t64) { break 1; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
} while (false);
$t65 = F1651::run(($l6 + 408) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, ($l5 + 1) & 0xFFFFFFFF);
$l7 = $t65;
$t66 = __loadI64($l6 + 424);
$t67 = ($t66 < 1);
if ($t67) { break 4; }
F61::run(($l6 + 408) & 0xFFFFFFFF);
break 4;
} while (false);
$t68 = F1678::run(($l6 + 488) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
$l7 = $t68;
$t69 = __loadI64($l6 + 504);
$t70 = ($t69 < 1);
if ($t70) { break 3; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
break 3;
} while (false);
F38::run(1100380806, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = -1;
$t71 = __loadI64($l6 + 400);
$l10 = $t71;
$l7 = $l0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l8 = __add64($l8, 1);
$t72 = ($l9 !== $l8);
if ($t72) { break 1; }
F69::run($l0, $l9, $l10);
do {
$t73 = __loadI64($l6 + 424);
$t74 = ($t73 < 1);
if ($t74) { break 1; }
F61::run(($l6 + 408) & 0xFFFFFFFF);
} while (false);
$t75 = F1678::run(($l6 + 488) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
$l7 = $t75;
$t76 = __loadI64($l6 + 504);
$t77 = ($t76 < 1);
if ($t77) { break 3; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
break 3;
} while (false);
__storeI64($l6 + 160, 0);
__storeI64($l6 + 152, 3);
__storeI32($l6 + 148, 0);
__storeI32($l6 + 144, 271681);
do {
$t78 = F674::run($l7, ($l6 + 144) & 0xFFFFFFFF);
$t79 = $t78 & 1;
if ($t79) { break 1; }
__storeI64($l6 + 136, 0);
__storeI64($l6 + 128, 2);
__storeI32($l6 + 124, 0);
__storeI32($l6 + 120, 266194);
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$t80 = F674::run(($l7 + 4294967272) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF);
$t81 = (($t80 & 1) === 0);
if ($t81) { continue 2; }
} while (false);
break;
}
F69::run($l0, $l9, $l10);
do {
$t82 = __loadI64($l6 + 504);
$t83 = ($t82 < 1);
if ($t83) { break 1; }
F61::run(($l6 + 488) & 0xFFFFFFFF);
} while (false);
$t84 = F1651::run(($l6 + 408) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, ($l5 + 1) & 0xFFFFFFFF);
$l7 = $t84;
$t85 = __loadI64($l6 + 424);
$t86 = ($t85 < 1);
if ($t86) { break 1; }
F61::run(($l6 + 408) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 512) & 0xFFFFFFFF;
return $l7;
}
}
