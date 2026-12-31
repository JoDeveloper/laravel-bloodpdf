<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F842 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI32($l0 + 80, 0);
$t0 = __loadI6432U($l0 + 96);
$l3 = $t0;
$t1 = __loadI6416U($l0 + 100);
$l4 = $t1;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
$l5 = __shru64($l3, 9);
$t3 = __loadI64($l1 + 8);
$l6 = $t3;
$t4 = !__ltu64($l5, $l6);
if ($t4) { break 3; }
$t5 = __loadI32($l1);
$l7 = $t5;
do {
$t6 = __loadI64($l1 + 16);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l2 + 56, 0);
__storeI64($l2 + 72, 0);
__storeI64($l2 + 64, $l6);
__storeI32($l2 + 56, $l7);
F226::run(($l2 + 56) & 0xFFFFFFFF, $l6, $l6, 3642179557);
$t8 = __loadI32($l2 + 56);
$l7 = $t8;
__storeI32($l1, $l7);
$t9 = __loadI64($l2 + 64);
__storeI64($l1 + 8, $t9);
$t10 = __loadI64($l2 + 72);
__storeI64($l1 + 16, $t10);
} while (false);
$l6 = $l3 & 511;
$l7 = ($l7 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t11 = __loadI64($l7 + 8);
$l5 = $t11;
$t12 = !__ltu64($l6, $l5);
if ($t12) { break 4; }
$t13 = __loadI32($l7);
$l8 = $t13;
do {
$t14 = __loadI64($l7 + 16);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l2 + 32, 0);
__storeI64($l2 + 48, 0);
__storeI64($l2 + 40, $l5);
__storeI32($l2 + 32, $l8);
F227::run(($l2 + 32) & 0xFFFFFFFF, $l5, $l5, 3642179557);
$t16 = __loadI32($l2 + 32);
$l8 = $t16;
__storeI32($l7, $l8);
$t17 = __loadI64($l2 + 40);
__storeI64($l7 + 8, $t17);
$t18 = __loadI64($l2 + 48);
__storeI64($l7 + 16, $t18);
} while (false);
__storeI32((($l8 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24, 0);
$l4 = __add64($l4, -1);
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
$t19 = __loadI64($l0 + 40);
$l4 = $t19;
$l7 = 0;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l4 === $l3);
if ($t20) { break 2; }
$t21 = __loadI64($l0 + 40);
$l5 = $t21;
$t22 = !__ltu64($l3, $l5);
if ($t22) { break 5; }
$t23 = __loadI32($l0 + 32);
$l8 = $t23;
do {
$t24 = __loadI64($l0 + 48);
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
__storeI64($l2 + 8, 0);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l5);
__storeI32($l2 + 8, $l8);
F353::run(($l2 + 8) & 0xFFFFFFFF, $l5, $l5, 3308936133);
$t26 = __loadI32($l2 + 8);
$l8 = $t26;
__storeI32($l0 + 32, $l8);
$t27 = __loadI64($l2 + 16);
__storeI64($l0 + 40, $t27);
$t28 = __loadI64($l2 + 24);
__storeI64($l0 + 48, $t28);
} while (false);
F842::run(($l8 + $l7) & 0xFFFFFFFF, $l1);
$l3 = __add64($l3, 1);
$l7 = ($l7 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1821089778, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1821089778, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1654468066, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
