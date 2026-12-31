<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1997 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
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
$t0 = __loadI32($l0 + 640);
$t1 = ($t0 !== 4294967295);
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 662);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 456);
$l1 = $t4;
$t5 = __ltu64($l1, 3);
if ($t5) { break 1; }
$t6 = __loadI32($l0 + 520);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI64($l0 + 480);
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
$t10 = __loadI64($l0 + 312);
$l2 = $t10;
$t11 = __loadI32($l0 + 448);
$l3 = ($t11 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t12 = __loadI32((($l3 + 4294967292) & 0xFFFFFFFF));
$l4 = $t12;
$t13 = !__ltu64($l4, $l2);
if ($t13) { break 2; }
$t14 = __loadI64($l0 + 408);
$l1 = $t14;
$t15 = __loadI32($l0 + 304);
$l5 = $t15;
$t16 = __loadI3216U((($l5 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 24);
$l6 = $t16;
$t17 = !__ltu64($l6, $l1);
if ($t17) { break 3; }
$t18 = __loadI32((($l3 + 4294967284) & 0xFFFFFFFF));
$l7 = $t18;
$t19 = __loadI32((($l3 + 4294967288) & 0xFFFFFFFF));
$l8 = $t19;
$t20 = __loadI32($l0 + 400);
$l9 = $t20;
$l3 = ($l9 + (__mul32($l6, 24))) & 0xFFFFFFFF;
$t21 = __loadI32($l3);
$t22 = __loadI64($l3 + 16);
$l10 = $t22;
$l11 = (int)(($l10 < -6917529027641081856));
$l6 = ($l11) ? $l3 : $t21;
do {
$t23 = __loadI64($l3 + 8);
$l12 = ($l11) ? ((__shru64($l10, 56)) & 31) : $t23;
$t24 = ($l12 === 0);
if ($t24) { break 1; }
$t25 = __loadI328S($l6);
$t26 = (__s32($t25) <= __s32(4294967231));
if ($t26) { break 5; }
} while (false);
$t27 = !__ltu64($l8, $l2);
if ($t27) { break 5; }
$t28 = __loadI3216U((($l5 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 24);
$l3 = $t28;
$t29 = !__ltu64($l3, $l1);
if ($t29) { break 6; }
$l3 = ($l9 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t30 = __loadI32($l3);
$t31 = __loadI64($l3 + 16);
$l10 = $t31;
$l8 = (int)(($l10 < -6917529027641081856));
$l11 = ($l8) ? $l3 : $t30;
do {
$t32 = __loadI64($l3 + 8);
$l10 = ($l8) ? ((__shru64($l10, 56)) & 31) : $t32;
$t33 = ($l10 === 0);
if ($t33) { break 1; }
$t34 = __loadI328S($l11);
$t35 = (__s32($t34) <= __s32(4294967231));
if ($t35) { break 8; }
} while (false);
$t36 = !__ltu64($l7, $l2);
if ($t36) { break 8; }
$t37 = __loadI3216U((($l5 + (__mul32($l7, 28))) & 0xFFFFFFFF) + 24);
$l3 = $t37;
$t38 = !__ltu64($l3, $l1);
if ($t38) { break 9; }
$l3 = ($l9 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t39 = __loadI32($l3);
$t40 = __loadI64($l3 + 16);
$l1 = $t40;
$l8 = (int)(($l1 < -6917529027641081856));
$l5 = ($l8) ? $l3 : $t39;
do {
$t41 = __loadI64($l3 + 8);
$l1 = ($l8) ? ((__shru64($l1, 56)) & 31) : $t41;
$t42 = ($l1 === 0);
if ($t42) { break 1; }
$t43 = __loadI328S($l5);
$t44 = (__s32($t43) <= __s32(4294967231));
if ($t44) { break 11; }
} while (false);
$t45 = ($l12 !== 5);
if ($t45) { break 1; }
$t46 = F20::run($l6, 263055, 5);
$l3 = $t46;
$t47 = ($l10 !== 5);
if ($t47) { break 1; }
$t48 = $l3;
if ($t48) { break 1; }
$t49 = F20::run($l11, 271143, 5);
$l3 = $t49;
$t50 = ($l1 !== 4);
if ($t50) { break 1; }
$t51 = $l3;
if ($t51) { break 1; }
$t52 = __loadI32($l5);
$t53 = ($t52 !== 2036625250);
if ($t53) { break 1; }
__storeI32($l0 + 640, $l4);
__storeI328($l0 + 661, 0);
__storeI64($l0 + 644, 0);
__storeI32($l0 + 576, $l4);
__storeI64($l0 + 552, $l2);
__storeI32($l0 + 652, 0);
$t54 = __loadI64($l0 + 296);
__storeI64($l0 + 568, $t54);
$t55 = __loadI64($l0 + 384);
__storeI64($l0 + 560, $t55);
} while (false);
return;
} while (false);
F41::run(2104537568, 48);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2104537568, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(2104537568, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2104537568, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2104537568, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(2104537568, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2104537568, 70);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2104537568, 66);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(2104537568, 66);
throw new \RuntimeException('wasm trap: unreachable');
}
}
