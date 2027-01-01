<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1796 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 1984) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64($l1 + 8);
$l4 = $t0;
$l5 = __sub64($l4, $l2);
$t1 = __ltu64($l4, $l5);
if ($t1) { break 1; }
$l6 = 0;
$l7 = 0;
do {
$t2 = ($l5 === 0);
if ($t2) { break 1; }
F78::run(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 624, $l5, 0, 406923017);
$t3 = __loadI32($l3 + 32);
$l7 = $t3;
$t4 = __loadI64($l3 + 48);
$l6 = $t4;
} while (false);
__storeI64($l3 + 1976, $l6);
__storeI64($l3 + 1968, 0);
__storeI32($l3 + 1964, 0);
__storeI32($l3 + 1960, $l7);
$l7 = ($l3 + 64) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !__ltu64($l2, $l4);
if ($t5) { break 2; }
F1926::run(($l3 + 56) & 0xFFFFFFFF, $l1);
do {
$t6 = __loadI328U($l3 + 56);
$t7 = $t6;
if ($t7) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 1336) & 0xFFFFFFFF, $l7, 624);
F60::run(($l3 + 1960) & 0xFFFFFFFF, ($l3 + 1336) & 0xFFFFFFFF);
} while (false);
$t8 = __loadI64($l1 + 8);
$l4 = $t8;
continue 1;
}
} while (false);
$l2 = 0;
$l1 = 0;
do {
$t9 = __loadI64($l3 + 1968);
$l4 = $t9;
$t10 = ($l4 === 0);
if ($t10) { break 1; }
F78::run(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 624, $l4, 0, 406923017);
$t11 = __loadI32($l3 + 8);
$l1 = $t11;
$t12 = __loadI64($l3 + 24);
$l2 = $t12;
} while (false);
__storeI64($l3 + 1328, $l2);
__storeI64($l3 + 1320, 0);
__storeI32($l3 + 1316, 0);
__storeI32($l3 + 1312, $l1);
$l1 = ($l3 + 64) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l4 === 0);
if ($t13) { break 3; }
F1926::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 1960) & 0xFFFFFFFF);
do {
$t14 = __loadI328U($l3 + 56);
$t15 = $t14;
if ($t15) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 688) & 0xFFFFFFFF, $l1, 624);
F60::run(($l3 + 1312) & 0xFFFFFFFF, ($l3 + 688) & 0xFFFFFFFF);
} while (false);
$t16 = __loadI64($l3 + 1968);
$l4 = $t16;
continue 1;
}
} while (false);
F45::run(203461508, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = __loadI32($l3 + 1960);
$t18 = __loadI64($l3 + 1976);
F352::run($t17, 0, $t18);
$t19 = __loadI64($l3 + 1328);
__storeI64($l0 + 16, $t19);
$t20 = __loadI64($l3 + 1320);
__storeI64($l0 + 8, $t20);
$t21 = __loadI64($l3 + 1312);
__storeI64($l0, $t21);
$__bloodpdfEngineG0 = ($l3 + 1984) & 0xFFFFFFFF;
}
}
