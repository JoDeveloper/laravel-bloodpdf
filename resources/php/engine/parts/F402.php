<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F402 {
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
$l12 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI64($l1 + 8);
$l6 = $t0;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
F414::run(($l2 + 16) & 0xFFFFFFFF, 32, $l6, 3517362085);
$t2 = __loadI32($l2 + 16);
$l4 = $t2;
$t3 = __loadI64($l2 + 24);
$l5 = $t3;
} while (false);
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l6 === $l9);
if ($t4) { break 2; }
$t5 = __loadI64($l1 + 32);
$t6 = !__ltu64($l9, $t5);
if ($t6) { break 3; }
$t7 = __loadI32($l1 + 24);
$t8 = __loadI32((($t7 + $l7) & 0xFFFFFFFF));
$l10 = $t8;
$t9 = __loadI32($l1);
$l11 = ($t9 + $l3) & 0xFFFFFFFF;
$t10 = __loadI64($l11 + 16);
$l12 = $t10;
__storeI64($l2 + 48, $l12);
$t11 = __loadI64($l11 + 8);
__storeI64($l2 + 40, $t11);
$t12 = __loadI64($l11);
__storeI64($l2 + 32, $t12);
do {
do {
$t13 = ($l12 > 0);
if ($t13) { break 1; }
$t14 = ($l12 !== -5764607523034234880);
if ($t14) { break 2; }
} while (false);
F179::run(($l2 + 32) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 56, $l10);
do {
$t15 = __ltu64($l9, $l5);
if ($t15) { break 1; }
F180::run($l2, $l4, $l9, $l5, 32, 1197875549);
$t16 = __loadI32($l2);
$l4 = $t16;
$t17 = __loadI64($l2 + 8);
$l5 = $t17;
} while (false);
$l11 = ($l4 + $l8) & 0xFFFFFFFF;
$t18 = __loadI64($l2 + 56);
__storeI64($l11 + 24, $t18);
$t19 = __loadI64($l2 + 48);
__storeI64($l11 + 16, $t19);
$t20 = __loadI64($l2 + 40);
__storeI64($l11 + 8, $t20);
$t21 = __loadI64($l2 + 32);
__storeI64($l11, $t21);
$l9 = __add64($l9, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l8 = ($l8 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return;
} while (false);
F41::run(823105738, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
