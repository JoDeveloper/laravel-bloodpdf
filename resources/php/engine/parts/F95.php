<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F95 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0.0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 32);
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t2 = !__ltu64($l1, $t1);
if ($t2) { break 1; }
do {
$t3 = __loadI32($l0 + 24);
$l1 = ($t3 + (__mul32($l1, 1624))) & 0xFFFFFFFF;
$t4 = F1263::run($l1, $l6);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
$t6 = F79::run($l1, $l2);
$l0 = $t6;
$t7 = F79::run($l1, $l3);
$l9 = $t7;
$t8 = F962::run($l1, $l2, $l0, $l6);
$l10 = $t8;
$t9 = F962::run($l1, $l3, $l9, $l6);
$l6 = $t9;
$l11 = 1;
do {
$t10 = (($l5 & 1) === 0);
if ($t10) { break 1; }
$t11 = __loadI32($l1 + 256);
$t12 = __loadI64($l1 + 264);
$l12 = $t12;
F1269::run(($l7 + 16) & 0xFFFFFFFF, (($l12 === 0)) ? 1298368 : $t11, $l12, (($l0 << (16 & 31)) & 0xFFFFFFFF) | ($l9 & 65535));
$t13 = __loadI648U($l7 + 16);
$l11 = (int)(($t13 === 0));
} while (false);
$t14 = ((int)((($l10 & 65535) === ($l0 & 65535)))) & ((int)((($l6 & 65535) === ($l9 & 65535))));
if ($t14) { break 1; }
$t15 = ($l11 === 0);
if ($t15) { break 1; }
$t16 = F1270::run($l1, $l10, $l6);
$l8 = __fdiv($t16, (1000.0));
do {
$t17 = ($l4 <= (0.0));
if ($t17) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l8 = $l8 * $l4;
break 2;
} while (false);
$l6 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l0 = ((int)(($l6 < 95))) & ((int)(($l9 < 95)));
do {
do {
do {
$t18 = (($l5 & 1) === 0);
if ($t18) { break 1; }
$t19 = ($l0 === 0);
if ($t19) { break 1; }
$t20 = F1271::run($l1, $l2);
$t21 = $t20 & 1;
if ($t21) { break 3; }
$t22 = __loadI328U($l1 + 785);
$t23 = ($t22 !== 1);
if ($t23) { break 1; }
$t24 = ($l2 === 32);
if ($t24) { break 3; }
$t25 = ($l3 !== 32);
if ($t25) { break 2; }
break 3;
} while (false);
$t26 = ($l0 === 0);
if ($t26) { break 2; }
} while (false);
$t27 = __loadI328U($l1 + 784);
$t28 = ($t27 !== 1);
if ($t28) { break 2; }
do {
do {
do {
do {
$t29 = __loadI64((($l1 + 1432) & 0xFFFFFFFF));
$l12 = $t29;
$t30 = ($l12 === 0);
if ($t30) { break 1; }
$l13 = __add64((__mul64($l6, 95)), $l9);
$t31 = !__ltu64($l13, $l12);
if ($t31) { break 2; }
$t32 = __loadI32($l1 + 1424);
$t33 = __loadI3216U((($t32 + (((($l13 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l0 = $t33;
$t34 = ($l0 === 0);
if ($t34) { break 6; }
$t35 = ($l0 === 32768);
if ($t35) { break 1; }
$t36 = __loadI3216U($l1 + 768);
$l8 = __fdiv((__fdiv((((float)__s32((__s16_32($l0 & 65535)))) * (1000.0)), ((float)$t36))), (1000.0));
do {
$t37 = ($l4 <= (0.0));
if ($t37) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l8 = $l4 * $l8;
break 6;
} while (false);
$t38 = __loadI64($l1 + 384);
$l12 = $t38;
$t39 = !__ltu64($l2, $l12);
if ($t39) { break 2; }
$t40 = !__ltu64($l3, $l12);
if ($t40) { break 3; }
$t41 = __loadI32($l1 + 376);
$l0 = $t41;
$t42 = __loadI3216U((($l0 + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t43 = __loadI3216U((($l0 + (($l3 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t44 = F1272::run($l1, ((($l2 << (8 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (($t42 << (16 & 31)) & 0xFFFFFFFF) | $t43);
$l8 = __fdiv($t44, (1000.0));
do {
$t45 = ($l4 <= (0.0));
if ($t45) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$l8 = $l8 * $l4;
break 5;
} while (false);
F48::run(110980064, 151);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(110980064, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(110980064, 213);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t46 = ($l4 <= (0.0));
if ($t46) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
} while (false);
$t47 = F79::run($l1, $l2);
$l0 = $t47;
$t48 = F79::run($l1, $l3);
$l2 = $t48;
do {
do {
$t49 = (($l5 & 1) === 0);
if ($t49) { break 1; }
$t50 = __loadI64((($l1 + 264) & 0xFFFFFFFF));
$l12 = $t50;
$t51 = ($l12 === 0);
if ($t51) { break 1; }
$t52 = __loadI32($l1 + 256);
F1269::run($l7, $t52, $l12, (($l0 << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535));
$t53 = __loadI64($l7);
$t54 = (($t53 & 255) !== 1);
if ($t54) { break 1; }
$t55 = __loadI64($l7 + 8);
$t56 = __loadI3216U($l1 + 768);
$l8 = __fdiv((((float)__s32(((__s32((($t55 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF))) * (1000.0)), ((float)$t56));
break 2;
} while (false);
$t57 = F1270::run($l1, $l0, $l2);
$l8 = $t57;
} while (false);
$l8 = $l4 * (__fdiv($l8, (1000.0)));
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return $l8;
}
}
