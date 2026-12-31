<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1653 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 512) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 224) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 240);
$l3 = $t0;
__storeI64($l2 + 504, $l3);
$t1 = __loadI64($l2 + 232);
$l4 = $t1;
__storeI64($l2 + 496, $l4);
$t2 = __loadI64($l2 + 224);
__storeI64($l2 + 488, $t2);
F60::run(($l2 + 200) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
__storeI64($l2 + 384, 0);
__storeI64($l2 + 376, 5);
__storeI32($l2 + 372, 0);
__storeI32($l2 + 368, 302518);
$t3 = __loadI64($l2 + 216);
$l5 = $t3;
__storeI64($l2 + 480, $l5);
$t4 = __loadI64($l2 + 208);
__storeI64($l2 + 472, $t4);
$t5 = __loadI64($l2 + 200);
__storeI64($l2 + 464, $t5);
do {
do {
do {
do {
do {
do {
$t6 = F165::run(($l2 + 464) & 0xFFFFFFFF, ($l2 + 368) & 0xFFFFFFFF);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
__storeI64($l2 + 360, 0);
__storeI64($l2 + 352, 1);
__storeI32($l2 + 348, 0);
__storeI32($l2 + 344, 302356);
$t8 = F76::run(($l2 + 464) & 0xFFFFFFFF, ($l2 + 344) & 0xFFFFFFFF);
$t9 = (($t8 & 1) === 0);
if ($t9) { break 1; }
do {
$t10 = ($l5 < 1);
if ($t10) { break 1; }
F61::run(($l2 + 464) & 0xFFFFFFFF);
$t11 = __loadI64($l2 + 504);
$l3 = $t11;
$t12 = __loadI64($l2 + 496);
$l4 = $t12;
} while (false);
$l5 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4;
$l3 = __add64($l5, -1);
$t13 = __ltu64($l5, $l3);
if ($t13) { break 2; }
F78::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF, 5, $l3);
$t14 = __loadI64($l2 + 96);
$l5 = $t14;
__storeI64($l2 + 336, $l5);
$t15 = __loadI64($l2 + 88);
__storeI64($l2 + 328, $t15);
$t16 = __loadI64($l2 + 80);
__storeI64($l2 + 320, $t16);
do {
$t17 = __loadI64($l2 + 504);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F61::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
F59::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 320) & 0xFFFFFFFF);
$t19 = __loadI64($l2 + 72);
$l3 = $t19;
__storeI64($l2 + 456, $l3);
$t20 = __loadI64($l2 + 64);
__storeI64($l2 + 448, $t20);
$t21 = __loadI64($l2 + 56);
__storeI64($l2 + 440, $t21);
do {
$t22 = ($l5 < 1);
if ($t22) { break 1; }
F61::run(($l2 + 320) & 0xFFFFFFFF);
} while (false);
F64::run(($l2 + 416) & 0xFFFFFFFF, ($l2 + 440) & 0xFFFFFFFF);
do {
$t23 = __loadI64($l2 + 424);
$l4 = $t23;
$t24 = ($l4 === 0);
if ($t24) { break 1; }
do {
$t25 = ($l3 < 1);
if ($t25) { break 1; }
F61::run(($l2 + 440) & 0xFFFFFFFF);
} while (false);
$t26 = __loadI32($l2 + 416);
$l6 = $t26;
F699::run(($l2 + 32) & 0xFFFFFFFF, $l6);
$t27 = __loadI64($l2 + 48);
$l5 = $t27;
$t28 = __loadI64($l2 + 40);
$l3 = $t28;
$t29 = __loadI32($l2 + 36);
$l1 = $t29;
$t30 = __loadI32($l2 + 32);
$l7 = $t30;
$t31 = __loadI64($l2 + 432);
F69::run($l6, $l4, $t31);
break 6;
} while (false);
$t32 = __loadI32($l2 + 416);
$t33 = __loadI64($l2 + 432);
F69::run($t32, 0, $t33);
F699::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 440) & 0xFFFFFFFF);
$t34 = __loadI64($l2 + 24);
$l5 = $t34;
$t35 = __loadI64($l2 + 16);
$l3 = $t35;
$t36 = __loadI32($l2 + 12);
$l1 = $t36;
$t37 = __loadI32($l2 + 8);
$l7 = $t37;
$t38 = __loadI64($l2 + 456);
$t39 = ($t38 > 0);
if ($t39) { break 3; }
break 5;
} while (false);
__storeI64($l2 + 312, 0);
__storeI64($l2 + 304, 4);
__storeI32($l2 + 300, 0);
__storeI32($l2 + 296, 302591);
do {
do {
$t40 = F165::run(($l2 + 464) & 0xFFFFFFFF, ($l2 + 296) & 0xFFFFFFFF);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
__storeI64($l2 + 288, 0);
__storeI32($l2 + 276, 0);
__storeI32($l2 + 272, 302356);
__storeI64($l2 + 280, 1);
$t42 = F76::run(($l2 + 464) & 0xFFFFFFFF, ($l2 + 272) & 0xFFFFFFFF);
$l1 = $t42;
do {
$t43 = ($l5 < 1);
if ($t43) { break 1; }
F61::run(($l2 + 464) & 0xFFFFFFFF);
} while (false);
$t44 = (($l1 & 1) === 0);
if ($t44) { break 2; }
$t45 = __loadI64($l2 + 504);
$l5 = $t45;
$t46 = __loadI64($l2 + 496);
$l5 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t46;
$l3 = __add64($l5, -1);
$t47 = __ltu64($l5, $l3);
if ($t47) { break 5; }
F78::run(($l2 + 152) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF, 4, $l3);
$t48 = __loadI64($l2 + 168);
$l5 = $t48;
__storeI64($l2 + 264, $l5);
$t49 = __loadI64($l2 + 160);
__storeI64($l2 + 256, $t49);
$t50 = __loadI64($l2 + 152);
__storeI64($l2 + 248, $t50);
do {
$t51 = __loadI64($l2 + 504);
$t52 = ($t51 < 1);
if ($t52) { break 1; }
F61::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
F59::run(($l2 + 128) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF);
$t53 = __loadI64($l2 + 144);
$l3 = $t53;
__storeI64($l2 + 408, $l3);
$t54 = __loadI64($l2 + 136);
__storeI64($l2 + 400, $t54);
$t55 = __loadI64($l2 + 128);
__storeI64($l2 + 392, $t55);
do {
$t56 = ($l5 < 1);
if ($t56) { break 1; }
F61::run(($l2 + 248) & 0xFFFFFFFF);
} while (false);
F699::run(($l2 + 104) & 0xFFFFFFFF, ($l2 + 392) & 0xFFFFFFFF);
$t57 = __loadI32($l2 + 104);
$l1 = $t57;
$t58 = __loadI32($l2 + 108);
$l7 = $t58;
$t59 = __loadI64($l2 + 112);
$l5 = $t59;
$t60 = __loadI64($l2 + 120);
__storeI64($l0 + 40, $t60);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, $l7);
__storeI32($l0 + 24, $l1);
do {
$t61 = ($l3 < 1);
if ($t61) { break 1; }
F61::run(($l2 + 392) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, 309776);
$l1 = 4;
break 7;
} while (false);
$t62 = ($l5 < 1);
if ($t62) { break 1; }
F61::run(($l2 + 464) & 0xFFFFFFFF);
} while (false);
F699::run(($l2 + 176) & 0xFFFFFFFF, ($l2 + 488) & 0xFFFFFFFF);
$t63 = __loadI32($l2 + 176);
$l1 = $t63;
$t64 = __loadI32($l2 + 180);
$l7 = $t64;
$t65 = __loadI64($l2 + 184);
$l5 = $t65;
$t66 = __loadI64($l2 + 192);
__storeI64($l0 + 40, $t66);
__storeI64($l0 + 32, $l5);
__storeI32($l0 + 28, $l7);
__storeI32($l0 + 24, $l1);
do {
$t67 = __loadI64($l2 + 504);
$t68 = ($t67 < 1);
if ($t68) { break 1; }
F61::run(($l2 + 488) & 0xFFFFFFFF);
} while (false);
__storeI32($l0, 309776);
$l1 = 4;
break 5;
} while (false);
F38::run(1563125576, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F61::run(($l2 + 440) & 0xFFFFFFFF);
break 2;
} while (false);
F38::run(1563125576, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0 + 24, 309776);
__storeI32($l0, $l7);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l5);
$l1 = 28;
} while (false);
$l0 = ($l0 + $l1) & 0xFFFFFFFF;
__storeI32($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
$__bloodpdfEngineG0 = ($l2 + 512) & 0xFFFFFFFF;
}
}
