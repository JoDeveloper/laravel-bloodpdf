<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1282 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0.0;
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 32);
$l1 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t2 = !__ltu64($l1, $t1);
if ($t2) { break 1; }
$l8 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l10 = ((int)(($l8 < 95))) & ((int)(($l9 < 95)));
$t3 = __loadI32($l0 + 24);
$l1 = ($t3 + (__mul32($l1, 1384))) & 0xFFFFFFFF;
do {
do {
do {
$t4 = (($l5 & 1) === 0);
if ($t4) { break 1; }
$t5 = ($l10 === 0);
if ($t5) { break 1; }
$t6 = F927::run($l1, $l2);
$t7 = $t6 & 1;
if ($t7) { break 3; }
$t8 = __loadI328U($l1 + 709);
$t9 = ($t8 !== 1);
if ($t9) { break 2; }
$t10 = ($l2 === 32);
if ($t10) { break 3; }
$t11 = ($l3 !== 32);
if ($t11) { break 2; }
break 3;
} while (false);
$t12 = ($l10 === 0);
if ($t12) { break 2; }
} while (false);
$t13 = __loadI328U($l1 + 708);
$t14 = ($t13 === 0);
if ($t14) { break 2; }
do {
do {
do {
do {
$t15 = __loadI64((($l1 + 1224) & 0xFFFFFFFF));
$l11 = $t15;
$t16 = ($l11 === 0);
if ($t16) { break 1; }
$l12 = __add64((__mul64($l8, 95)), $l9);
$t17 = !__ltu64($l12, $l11);
if ($t17) { break 2; }
$t18 = __loadI32($l1 + 1216);
$t19 = __loadI3216U((($t18 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l0 = $t19;
$t20 = ($l0 === 0);
if ($t20) { break 6; }
$t21 = ($l0 === 32768);
if ($t21) { break 1; }
$t22 = __loadI3216U($l1 + 692);
$l7 = __fdiv((__fdiv((((float)__s32((__s16_32($l0 & 65535)))) * (1000.0)), ((float)$t22))), (1000.0));
do {
$t23 = ($l4 <= (0.0));
if ($t23) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
$l7 = $l4 * $l7;
break 6;
} while (false);
$t24 = __loadI64($l1 + 312);
$l11 = $t24;
$t25 = !__ltu64($l2, $l11);
if ($t25) { break 2; }
$t26 = !__ltu64($l3, $l11);
if ($t26) { break 3; }
$t27 = __loadI32($l1 + 304);
$l0 = $t27;
$t28 = __loadI3216U((($l0 + (($l2 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t29 = __loadI3216U((($l0 + (($l3 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t30 = F929::run($l1, (($l2 << (8 & 31)) & 0xFFFFFFFF) | $l3, (($t28 << (16 & 31)) & 0xFFFFFFFF) | $t29);
$l7 = __fdiv($t30, (1000.0));
do {
$t31 = ($l4 <= (0.0));
if ($t31) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
$l7 = $l7 * $l4;
break 5;
} while (false);
F41::run(110980064, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(110980064, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(110980064, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t32 = ($l4 <= (0.0));
if ($t32) { break 1; }
$l4 = (__fdiv((\floor((($l4 * (133.33333333333334)) + (1.0E-6)))), (100.0))) * (0.75);
} while (false);
$t33 = F183::run($l1, $l2);
$l0 = $t33;
$t34 = F183::run($l1, $l3);
$l2 = $t34;
do {
do {
$t35 = (($l5 & 1) === 0);
if ($t35) { break 1; }
$t36 = __loadI64((($l1 + 264) & 0xFFFFFFFF));
$l11 = $t36;
$t37 = ($l11 === 0);
if ($t37) { break 1; }
$t38 = __loadI32($l1 + 256);
F928::run($l6, $t38, $l11, (($l0 << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535));
$t39 = __loadI64($l6);
$t40 = (($t39 & 255) !== 1);
if ($t40) { break 1; }
$t41 = __loadI64($l6 + 8);
$t42 = __loadI3216U($l1 + 692);
$l7 = __fdiv((((float)__s32(((__s32((($t41 & 0xFFFFFFFF))) >> (16 & 31)) & 0xFFFFFFFF))) * (1000.0)), ((float)$t42));
break 2;
} while (false);
$t43 = F223::run($l1, $l0, $l2);
$l7 = $t43;
} while (false);
$l7 = $l4 * (__fdiv($l7, (1000.0)));
} while (false);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
return $l7;
}
}
