<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F706 {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI32($l0 + 80, 0);
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$t2 = __loadI32($l1);
$l5 = $t2;
$t3 = __loadI6416U($l0 + 100);
$l6 = $t3;
$l7 = 0;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l6 === $l7);
if ($t4) { break 2; }
$t5 = __loadI6432U($l0 + 96);
$l8 = __add64($l7, $t5);
$l9 = __shru64($l8, 9);
$t6 = !__ltu64($l9, $l4);
if ($t6) { break 3; }
$l8 = $l8 & 511;
do {
$t7 = ($l3 !== 0);
if ($t7) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F107::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 3642179557);
$t8 = __loadI32($l2 + 8);
$l5 = $t8;
$t9 = __loadI64($l2 + 16);
$l4 = $t9;
$t10 = __loadI64($l2 + 24);
$l3 = $t10;
__storeI64($l1 + 16, $l3);
__storeI64($l1 + 8, $l4);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l5);
} while (false);
$l10 = ($l5 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t11 = __loadI64($l10 + 8);
$l9 = $t11;
$t12 = !__ltu64($l8, $l9);
if ($t12) { break 4; }
$t13 = __loadI32($l10);
$l11 = $t13;
do {
$t14 = __loadI64($l10 + 16);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l9);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l11);
F108::run(($l2 + 8) & 0xFFFFFFFF, $l9, $l9, 3642179557);
$t16 = __loadI32($l2 + 8);
$l11 = $t16;
$t17 = __loadI64($l2 + 16);
$l9 = $t17;
$t18 = __loadI64($l2 + 24);
__storeI64($l10 + 16, $t18);
__storeI64($l10 + 8, $l9);
__storeI32($l10 + 4, 0);
__storeI32($l10, $l11);
} while (false);
__storeI32((((($l11 + (((($l8 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF), 0);
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
$t19 = __loadI32($l0 + 32);
$l11 = $t19;
$l10 = 0;
$t20 = __loadI64($l0 + 40);
$l8 = $t20;
$l9 = $l8;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l8 === $l7);
if ($t21) { break 2; }
$t22 = !__ltu64($l7, $l9);
if ($t22) { break 5; }
do {
$t23 = __loadI64($l0 + 48);
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l9);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l11);
F477::run(($l2 + 8) & 0xFFFFFFFF, $l9, $l9, 3308936133);
$t25 = __loadI32($l2 + 8);
$l11 = $t25;
$t26 = __loadI64($l2 + 16);
$l9 = $t26;
$t27 = __loadI64($l2 + 24);
__storeI64($l0 + 48, $t27);
__storeI64($l0 + 40, $l9);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l11);
} while (false);
F706::run(($l11 + $l10) & 0xFFFFFFFF, $l1);
$l7 = __add64($l7, 1);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1821089778, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1821089778, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1654468066, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
