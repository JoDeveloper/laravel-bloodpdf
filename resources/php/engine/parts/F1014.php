<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1014 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 144) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 160);
$l3 = $t0;
__storeI64($l2 + 472, $l3);
$t1 = __loadI64($l2 + 152);
$l4 = $t1;
__storeI64($l2 + 464, $l4);
$t2 = __loadI32($l2 + 148);
__storeI32($l2 + 460, $t2);
$t3 = __loadI32($l2 + 144);
$l5 = $t3;
__storeI32($l2 + 456, $l5);
F1006::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 456) & 0xFFFFFFFF);
__storeI32($l2 + 436, 0);
__storeI64($l2 + 376, 0);
__storeI64($l2 + 368, 4);
__storeI32($l2 + 364, 0);
__storeI32($l2 + 360, 302591);
$t4 = __loadI64($l2 + 136);
$l6 = $t4;
__storeI64($l2 + 448, $l6);
$t5 = __loadI64($l2 + 128);
__storeI64($l2 + 440, $t5);
$t6 = __loadI32($l2 + 120);
__storeI32($l2 + 432, $t6);
$t7 = F165::run(($l2 + 432) & 0xFFFFFFFF, ($l2 + 360) & 0xFFFFFFFF);
$l1 = $t7;
do {
$t8 = ($l6 < 1);
if ($t8) { break 1; }
F61::run(($l2 + 432) & 0xFFFFFFFF);
} while (false);
do {
do {
$t9 = $l1 & 1;
if ($t9) { break 1; }
do {
$t10 = ($l3 < 1);
if ($t10) { break 1; }
F61::run(($l2 + 456) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI64($l2 + 352, 0);
__storeI64($l2 + 344, 1);
__storeI32($l2 + 340, 0);
__storeI32($l2 + 336, 302356);
$l1 = (int)(($l3 < -6917529027641081856));
$l4 = ($l1) ? ((__shru64($l3, 56)) & 31) : $l4;
$l6 = $l4;
do {
do {
do {
do {
$t11 = F76::run(($l2 + 456) & 0xFFFFFFFF, ($l2 + 336) & 0xFFFFFFFF);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$l6 = __add64($l4, -1);
$t13 = __ltu64($l4, $l6);
if ($t13) { break 2; }
} while (false);
__storeI64($l2 + 248, $l4);
__storeI32($l2 + 244, 0);
__storeI64($l2 + 256, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI32($l2 + 240, ($l1) ? (($l2 + 456) & 0xFFFFFFFF) : $l5);
$t14 = __ltu64($l6, 4);
if ($t14) { break 2; }
$t15 = __ltu64($l4, $l6);
if ($t15) { break 2; }
F308::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF, 4, $l6, 1, 271958141);
$t16 = __loadI64($l2 + 112);
__storeI64($l2 + 328, $t16);
$t17 = __loadI64($l2 + 104);
__storeI64($l2 + 320, $t17);
$t18 = __loadI64($l2 + 96);
__storeI64($l2 + 312, $t18);
F59::run(($l2 + 72) & 0xFFFFFFFF, ($l2 + 312) & 0xFFFFFFFF);
$t19 = __loadI64($l2 + 88);
$l3 = $t19;
$t20 = __loadI64($l2 + 80);
$l6 = $t20;
$t21 = __loadI32($l2 + 76);
$l5 = $t21;
$t22 = __loadI32($l2 + 72);
$l1 = $t22;
do {
$t23 = __loadI64($l2 + 472);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F61::run(($l2 + 456) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 412, $l5);
__storeI32($l2 + 408, $l1);
__storeI64($l2 + 424, $l3);
__storeI64($l2 + 416, $l6);
do {
$l4 = __shru64($l3, 56);
$l5 = (int)(($l3 < -6917529027641081856));
$t25 = __ltu64((($l5) ? ($l4 & 30) : $l6), 2);
if ($t25) { break 1; }
$l7 = ($l5) ? (($l2 + 408) & 0xFFFFFFFF) : $l1;
$l4 = ($l5) ? ($l4 & 31) : $l6;
$t26 = __loadI328U((((($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l5 = $t26;
do {
do {
$t27 = __loadI328U($l7);
$l8 = $t27;
$t28 = ($l8 !== 34);
if ($t28) { break 1; }
$t29 = (($l5 & 255) === 34);
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = ($l8 !== 39);
if ($t30) { break 2; }
$t31 = (($l5 & 255) !== 39);
if ($t31) { break 2; }
} while (false);
__storeI32($l2 + 220, 0);
__storeI32($l2 + 216, $l7);
__storeI64($l2 + 232, (($l3 === 0)) ? 0 : -5764607523034234880);
__storeI64($l2 + 224, $l4);
F308::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 1, __add64($l4, -1), 1, 271958141);
$t32 = __loadI64($l2 + 64);
__storeI64($l2 + 304, $t32);
$t33 = __loadI64($l2 + 56);
__storeI64($l2 + 296, $t33);
$t34 = __loadI64($l2 + 48);
__storeI64($l2 + 288, $t34);
F59::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 288) & 0xFFFFFFFF);
$t35 = __loadI64($l2 + 40);
$l3 = $t35;
$t36 = __loadI64($l2 + 32);
$l6 = $t36;
$t37 = __loadI32($l2 + 28);
$l5 = $t37;
$t38 = __loadI32($l2 + 24);
$l1 = $t38;
do {
$t39 = __loadI64($l2 + 424);
$t40 = ($t39 < 1);
if ($t40) { break 1; }
F61::run(($l2 + 408) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 424, $l3);
__storeI64($l2 + 416, $l6);
__storeI32($l2 + 412, $l5);
__storeI32($l2 + 408, $l1);
} while (false);
__storeI64($l2 + 280, 0);
__storeI64($l2 + 272, 1);
__storeI32($l2 + 268, 0);
__storeI32($l2 + 264, 302862);
do {
$t41 = F165::run(($l2 + 408) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 1; }
__storeI32($l2 + 196, 0);
__storeI64($l2 + 208, (($l3 === 0)) ? 0 : -5764607523034234880);
$l5 = (int)(($l3 < -6917529027641081856));
__storeI32($l2 + 192, ($l5) ? (($l2 + 408) & 0xFFFFFFFF) : $l1);
$l3 = ($l5) ? ((__shru64($l3, 56)) & 31) : $l6;
__storeI64($l2 + 200, $l3);
$t43 = ($l3 === 0);
if ($t43) { break 4; }
F308::run($l2, ($l2 + 192) & 0xFFFFFFFF, 1, $l3, 0, 271958141);
$t44 = __loadI64($l2);
$l6 = $t44;
__storeI64($l2 + 384, $l6);
$t45 = __loadI64($l2 + 16);
$l3 = $t45;
__storeI64($l2 + 400, $l3);
$t46 = __loadI64($l2 + 8);
$l4 = $t46;
__storeI64($l2 + 392, $l4);
__storeI64($l2 + 184, $l3);
__storeI64($l2 + 168, $l6);
__storeI64($l2 + 176, $l4);
do {
do {
$t47 = ($l3 > 0);
if ($t47) { break 1; }
$t48 = ($l3 !== -5764607523034234880);
if ($t48) { break 2; }
} while (false);
F179::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
do {
$t49 = ($l3 < 1);
if ($t49) { break 1; }
F61::run(($l2 + 384) & 0xFFFFFFFF);
} while (false);
do {
$t50 = __loadI64($l2 + 424);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F61::run(($l2 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 1);
$t52 = __loadI64($l2 + 168);
__storeI64($l0 + 8, $t52);
$t53 = __loadI64($l2 + 176);
__storeI64($l0 + 16, $t53);
$t54 = __loadI64($l2 + 184);
__storeI64($l0 + 24, $t54);
break 5;
} while (false);
do {
$t55 = ($l3 < 1);
if ($t55) { break 1; }
F61::run(($l2 + 408) & 0xFFFFFFFF);
} while (false);
__storeI328($l0, 0);
break 4;
} while (false);
F38::run(135979070, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(135979070, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(135979070, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 480) & 0xFFFFFFFF;
}
}
