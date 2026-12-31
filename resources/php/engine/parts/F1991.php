<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1991 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
do {
do {
$t0 = !__ltu64($l2, $l3);
if ($t0) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = __loadI64($l0 + 336);
$t2 = __loadI32($l0 + 448);
$t3 = __loadI64($l0 + 456);
$t4 = F1976::run($t2, $t3);
$l6 = $t4;
$t5 = !__ltu64($l6, $t1);
if ($t5) { break 1; }
do {
$t6 = __loadI32($l0 + 328);
$t7 = __loadI32((($t6 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t7;
$t8 = ($l6 === 4294967295);
if ($t8) { break 1; }
$t9 = __loadI64($l0 + 312);
$l7 = $l6;
$t10 = !__ltu64($l7, $t9);
if ($t10) { break 3; }
$t11 = __loadI32($l0 + 304);
$l8 = ($t11 + (__mul32($l6, 28))) & 0xFFFFFFFF;
$t12 = __loadI328U($l8 + 26);
$t13 = ($t12 !== 2);
if ($t13) { break 1; }
$t14 = __loadI6432U($l8 + 16);
$l9 = $t14;
$t15 = __loadI6432U($l8 + 12);
$l10 = __add64($l9, $t15);
$t16 = __loadI64($l0 + 296);
$t17 = ($l10 !== $t16);
if ($t17) { break 1; }
$l8 = ($l0 + 272) & 0xFFFFFFFF;
do {
$t18 = (($l4 & 1) === 0);
if ($t18) { break 1; }
F1988::run($l1, $l2, $l3, 0, $l8);
break 11;
} while (false);
$t19 = __loadI64($l1 + 16);
$l11 = $t19;
$t20 = __loadI64($l1 + 8);
$l4 = (int)(($l11 < -6917529027641081856));
$l11 = ($l4) ? ((__shru64($l11, 56)) & 31) : $t20;
$t21 = !__ltu64($l11, $l3);
if ($t21) { break 9; }
F41::run(827890246, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l0 + 272) & 0xFFFFFFFF;
$t22 = __loadI64($l0 + 296);
$l7 = $t22;
do {
$t23 = $l4 & 1;
if ($t23) { break 1; }
$t24 = __loadI64($l1 + 16);
$l9 = $t24;
$t25 = __loadI64($l1 + 8);
$l4 = (int)(($l9 < -6917529027641081856));
$l9 = ($l4) ? ((__shru64($l9, 56)) & 31) : $t25;
$t26 = !__ltu64($l9, $l3);
if ($t26) { break 4; }
F41::run(827890246, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1988::run($l1, $l2, $l3, 0, $l6);
break 4;
} while (false);
F41::run(827890246, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827890246, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = __loadI32($l1);
$l4 = ($l4) ? $l1 : $t27;
$l1 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t28 = __loadI328S($l1);
$t29 = (__s32($t28) <= __s32(4294967231));
if ($t29) { break 2; }
do {
$t30 = ($l3 === $l9);
if ($t30) { break 1; }
$t31 = __loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t32 = (__s32($t31) <= __s32(4294967231));
if ($t32) { break 4; }
} while (false);
__storeI64($l5 + 24, -5764607523034234880);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l1);
__storeI64($l5 + 16, __sub64($l3, $l2));
F89::run($l6, ($l5 + 8) & 0xFFFFFFFF);
} while (false);
$t33 = __loadI64($l0 + 296);
$l2 = $t33;
$l3 = __sub64($l2, $l7);
$t34 = __ltu64($l2, $l3);
if ($t34) { break 3; }
$t35 = ($l3 === 0);
if ($t35) { break 6; }
$t36 = __loadI32($l0 + 520);
$t37 = F1975::run($l0, 2, 0, (int)(($t36 !== 0)), ($l7 & 0xFFFFFFFF), ($l3 & 0xFFFFFFFF));
break 6;
} while (false);
F46::run(827890246, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(827890246, 115);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(827890246, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = __loadI32($l1);
$l4 = ($l4) ? $l1 : $t38;
$l1 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t39 = __loadI328S($l1);
$t40 = (__s32($t39) <= __s32(4294967231));
if ($t40) { break 3; }
do {
$t41 = ($l3 === $l11);
if ($t41) { break 1; }
$t42 = __loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t43 = (__s32($t42) <= __s32(4294967231));
if ($t43) { break 5; }
} while (false);
__storeI64($l5 + 48, -5764607523034234880);
__storeI32($l5 + 36, 0);
__storeI32($l5 + 32, $l1);
__storeI64($l5 + 40, __sub64($l3, $l2));
F89::run($l8, ($l5 + 32) & 0xFFFFFFFF);
} while (false);
$t44 = __loadI64($l0 + 296);
$l3 = $t44;
$l2 = __sub64($l3, $l10);
$t45 = __ltu64($l3, $l2);
if ($t45) { break 4; }
$l3 = __add64($l9, $l2);
$t46 = __ltu64($l3, $l9);
if ($t46) { break 5; }
$t47 = __loadI64($l0 + 312);
$l2 = $t47;
$t48 = !__ltu64($l7, $l2);
if ($t48) { break 6; }
$t49 = __loadI32($l0 + 304);
$l1 = $t49;
$l4 = ($l3 & 0xFFFFFFFF);
do {
$t50 = __loadI64($l0 + 320);
$t51 = ($t50 !== 0);
if ($t51) { break 1; }
__storeI64($l5 + 56, 0);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, $l2);
__storeI32($l5 + 56, $l1);
F583::run(($l5 + 56) & 0xFFFFFFFF, $l2, $l2, 1655780493);
$t52 = __loadI32($l5 + 56);
$l1 = $t52;
__storeI32($l0 + 304, $l1);
$t53 = __loadI64($l5 + 64);
__storeI64($l0 + 312, $t53);
$t54 = __loadI64($l5 + 72);
__storeI64($l0 + 320, $t54);
} while (false);
__storeI32((($l1 + (__mul32($l6, 28))) & 0xFFFFFFFF) + 16, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
F46::run(827890246, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(827890246, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(827890246, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(827890246, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827890246, 86);
throw new \RuntimeException('wasm trap: unreachable');
}
}
