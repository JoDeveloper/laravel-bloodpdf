<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1693 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1694::run(($l5 + 80) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l5 + 80);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l5 + 88);
F19::run(($l5 + 16) & 0xFFFFFFFF, $t2, 0, 3, 0);
do {
$t3 = __loadI64($l5 + 24);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
F38::run(1318246139, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = __loadI64($l5 + 16);
$l2 = $t5;
$l3 = __add64($l2, 2);
$t6 = __ltu64($l3, $l2);
if ($t6) { break 2; }
$t7 = __loadI64($l0 + 1272);
$t8 = !__ltu64($l3, $t7);
if ($t8) { break 3; }
$t9 = __loadI64($l0 + 1344);
$l2 = $t9;
$t10 = __loadI32($l0 + 1264);
$t11 = __loadI32((($t10 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t11;
$l7 = $l6 >> (8 & 31);
$l3 = __sub64($l2, $l7);
$l2 = (__ltu64($l2, $l3)) ? 0 : $l3;
$t12 = __loadI64($l4 + 8);
$l8 = $t12;
$l1 = __mul32((($l8 & 0xFFFFFFFF)), 20);
$t13 = __loadI32($l0 + 1336);
$l0 = ($t13 + (__mul32($l7, 20))) & 0xFFFFFFFF;
$l3 = ($l6 & 255);
$t14 = __loadI64($l4 + 16);
$l9 = $t14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l3 === 0);
if ($t15) { break 7; }
$t16 = ($l2 === 0);
if ($t16) { break 5; }
$t17 = __loadI32($l0 + 16);
__storeI32($l5 + 136, $t17);
$t18 = __loadI64($l0 + 8);
__storeI64($l5 + 128, $t18);
$t19 = __loadI64($l0);
__storeI64($l5 + 120, $t19);
$t20 = __loadI32($l4);
$l6 = $t20;
do {
$t21 = __ltu64($l8, $l9);
if ($t21) { break 1; }
F68::run($l5, $l6, $l8, $l9, 20, 2636492279);
$t22 = __loadI32($l5);
$l6 = $t22;
$t23 = __loadI64($l5 + 8);
$l9 = $t23;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l9);
__storeI32($l4, $l6);
} while (false);
$l6 = ($l6 + $l1) & 0xFFFFFFFF;
$t24 = __loadI32($l5 + 136);
__storeI32($l6 + 16, $t24);
$t25 = __loadI64($l5 + 128);
__storeI64($l6 + 8, $t25);
$t26 = __loadI64($l5 + 120);
__storeI64($l6, $t26);
$l8 = __add64($l8, 1);
__storeI64($l4 + 8, $l8);
$l3 = __add64($l3, -1);
$l2 = __add64($l2, -1);
$l0 = ($l0 + 20) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t27 = __ltu64($l3, $l2);
if ($t27) { break 1; }
$t28 = __loadI64($l1 + 16);
$l8 = $t28;
$t29 = __loadI64($l1 + 8);
$l6 = (int)(($l8 < -6917529027641081856));
$l8 = ($l6) ? ((__shru64($l8, 56)) & 31) : $t29;
$t30 = !__ltu64($l8, $l3);
if ($t30) { break 5; }
} while (false);
F41::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1318246139, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1318246139, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1318246139, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = __loadI32($l1);
$l1 = ($l6) ? $l1 : $t31;
do {
$t32 = ($l2 === $l8);
if ($t32) { break 1; }
$t33 = __loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t34 = (__s32($t33) <= __s32(4294967231));
if ($t34) { break 3; }
} while (false);
do {
$t35 = ($l3 === $l8);
if ($t35) { break 1; }
$t36 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t37 = (__s32($t36) <= __s32(4294967231));
if ($t37) { break 4; }
} while (false);
F1676::run(($l5 + 56) & 0xFFFFFFFF, ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l3, $l2), 2636492279);
$t38 = __loadI64($l5 + 72);
$l3 = $t38;
__storeI64($l5 + 160, $l3);
$t39 = __loadI64($l5 + 64);
__storeI64($l5 + 152, $t39);
$t40 = __loadI64($l5 + 56);
__storeI64($l5 + 144, $t40);
F925::run(($l5 + 168) & 0xFFFFFFFF, $l0, ($l5 + 144) & 0xFFFFFFFF, 1, 1);
do {
$t41 = ($l3 < 1);
if ($t41) { break 1; }
F61::run(($l5 + 144) & 0xFFFFFFFF);
} while (false);
$t42 = __loadI64($l4 + 8);
$l2 = $t42;
$l7 = __mul32((($l2 & 0xFFFFFFFF)), 20);
$t43 = __loadI64($l4 + 16);
$l8 = $t43;
$l0 = 0;
$t44 = __loadI32($l5 + 168);
$l6 = $t44;
$t45 = __loadI64($l5 + 176);
$l3 = $t45;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l3 === 0);
if ($t46) { break 2; }
$l1 = ($l6 + $l0) & 0xFFFFFFFF;
$t47 = __loadI32($l1 + 16);
__storeI32($l5 + 112, $t47);
$t48 = __loadI64($l1 + 8);
__storeI64($l5 + 104, $t48);
$t49 = __loadI64($l1);
__storeI64($l5 + 96, $t49);
$t50 = __loadI32($l4);
$l1 = $t50;
do {
$t51 = __ltu64($l2, $l8);
if ($t51) { break 1; }
F68::run(($l5 + 40) & 0xFFFFFFFF, $l1, $l2, $l8, 20, 2636492279);
$t52 = __loadI32($l5 + 40);
$l1 = $t52;
$t53 = __loadI64($l5 + 48);
$l8 = $t53;
__storeI64($l4, 0);
__storeI64($l4 + 16, $l8);
__storeI32($l4, $l1);
} while (false);
$l2 = __add64($l2, 1);
__storeI64($l4 + 8, $l2);
$l1 = ((($l1 + $l7) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF;
$t54 = __loadI32($l5 + 112);
__storeI32($l1 + 16, $t54);
$t55 = __loadI64($l5 + 104);
__storeI64($l1 + 8, $t55);
$t56 = __loadI64($l5 + 96);
__storeI64($l1, $t56);
$l3 = __add64($l3, -1);
$l0 = ($l0 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t57 = __loadI64($l5 + 184);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
F70::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
return;
} while (false);
F46::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
}
}
