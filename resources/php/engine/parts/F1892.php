<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1892 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F1311::run(($l5 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l5 + 48);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI64($l5 + 56);
F20::run($l5, $t2, 0, 3, 0);
do {
$t3 = __loadI64($l5 + 8);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
F45::run(1318246139, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = __loadI64($l5);
$l2 = $t5;
$l3 = __add64($l2, 2);
$t6 = __ltu64($l3, $l2);
if ($t6) { break 2; }
$t7 = __loadI64($l0 + 1480);
$t8 = !__ltu64($l3, $t7);
if ($t8) { break 3; }
$t9 = __loadI64($l0 + 1576);
$l2 = $t9;
$t10 = __loadI32($l0 + 1472);
$t11 = __loadI32((($t10 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t11;
$l6 = $l1 >> (8 & 31);
$l3 = __sub64($l2, $l6);
$l2 = (__ltu64($l2, $l3)) ? 0 : $l3;
$t12 = __loadI32($l0 + 1568);
$l0 = ($t12 + (__mul32($l6, 28))) & 0xFFFFFFFF;
$l3 = ($l1 & 255);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l3 === 0);
if ($t13) { break 7; }
$t14 = ($l2 === 0);
if ($t14) { break 5; }
$t15 = __loadI32($l0 + 24);
__storeI32($l5 + 120, $t15);
$t16 = __loadI64($l0 + 16);
__storeI64($l5 + 112, $t16);
$t17 = __loadI64($l0 + 8);
__storeI64($l5 + 104, $t17);
$t18 = __loadI64($l0);
__storeI64($l5 + 96, $t18);
$t19 = F74::run($l4, 28, 2636492279);
$l1 = $t19;
$t20 = __loadI32($l5 + 120);
__storeI32($l1 + 24, $t20);
$t21 = __loadI64($l5 + 112);
__storeI64($l1 + 16, $t21);
$t22 = __loadI64($l5 + 104);
__storeI64($l1 + 8, $t22);
$t23 = __loadI64($l5 + 96);
__storeI64($l1, $t23);
$l3 = __add64($l3, -1);
$l2 = __add64($l2, -1);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t24 = __ltu64($l3, $l2);
if ($t24) { break 1; }
$t25 = __loadI64($l1 + 16);
$l7 = $t25;
$t26 = __loadI64($l1 + 8);
$l6 = (int)(($l7 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l7, 56)) & 31) : $t26;
$t27 = !__ltu64($l7, $l3);
if ($t27) { break 5; }
} while (false);
F48::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1318246139, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1318246139, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1318246139, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = __loadI32($l1);
$l1 = ($l6) ? $l1 : $t28;
do {
$t29 = ($l2 === $l7);
if ($t29) { break 1; }
$t30 = __loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t31 = (__s32($t30) <= __s32(4294967231));
if ($t31) { break 3; }
} while (false);
do {
$t32 = ($l3 === $l7);
if ($t32) { break 1; }
$t33 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t34 = (__s32($t33) <= __s32(4294967231));
if ($t34) { break 4; }
} while (false);
F645::run(($l5 + 24) & 0xFFFFFFFF, ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l3, $l2), 2636492279);
$t35 = __loadI64($l5 + 40);
$l3 = $t35;
__storeI64($l5 + 144, $l3);
$t36 = __loadI64($l5 + 32);
__storeI64($l5 + 136, $t36);
$t37 = __loadI64($l5 + 24);
__storeI64($l5 + 128, $t37);
F1494::run(($l5 + 152) & 0xFFFFFFFF, $l0, ($l5 + 128) & 0xFFFFFFFF, 1, 1, 0);
do {
$t38 = ($l3 < 1);
if ($t38) { break 1; }
F64::run(($l5 + 128) & 0xFFFFFFFF);
} while (false);
$t39 = __loadI64($l5 + 160);
$l3 = $t39;
$t40 = __loadI32($l5 + 152);
$l6 = $t40;
$l0 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = ($l3 === 0);
if ($t41) { break 2; }
$t42 = __loadI32($l0 + 24);
__storeI32($l5 + 88, $t42);
$t43 = __loadI64($l0 + 16);
__storeI64($l5 + 80, $t43);
$t44 = __loadI64($l0 + 8);
__storeI64($l5 + 72, $t44);
$t45 = __loadI64($l0);
__storeI64($l5 + 64, $t45);
$t46 = F74::run($l4, 28, 2636492279);
$l1 = $t46;
$t47 = __loadI32($l5 + 88);
__storeI32($l1 + 24, $t47);
$t48 = __loadI64($l5 + 80);
__storeI64($l1 + 16, $t48);
$t49 = __loadI64($l5 + 72);
__storeI64($l1 + 8, $t49);
$t50 = __loadI64($l5 + 64);
__storeI64($l1, $t50);
$l3 = __add64($l3, -1);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t51 = __loadI64($l5 + 168);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
F85::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 176) & 0xFFFFFFFF;
return;
} while (false);
F52::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1318246139, 38);
throw new \RuntimeException('wasm trap: unreachable');
}
}
