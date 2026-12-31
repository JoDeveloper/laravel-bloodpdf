<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F531 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$t0 = __loadI64($l1 + 32);
$l2 = $t0;
$l3 = 14;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = !__ltu64((__add64($l3, -14)), $l2);
if ($t1) { break 2; }
$t2 = ($l3 === 4294967295);
if ($t2) { break 3; }
$l3 = __add64($l3, 1);
continue 1;
}
} while (false);
__storeI328($l0 + 149, 0);
__storeI6432($l0 + 424, $l3);
do {
$t3 = __loadI32($l0);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI64($l0 + 8);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
__storeI64($l0 + 8, 0);
} while (false);
do {
$t7 = __loadI32($l0 + 24);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI64($l0 + 32);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
__storeI64($l0 + 32, 0);
} while (false);
do {
$t11 = __loadI32($l0 + 48);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = __loadI64($l0 + 56);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
__storeI64($l0 + 56, 0);
} while (false);
do {
$t15 = __loadI32($l0 + 72);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
$t17 = __loadI64($l0 + 80);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
__storeI64($l0 + 80, 0);
} while (false);
do {
$t19 = __loadI32($l0 + 96);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
$t21 = __loadI64($l0 + 104);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
__storeI64($l0 + 104, 0);
} while (false);
do {
$t23 = __loadI32($l0 + 120);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = __loadI64($l0 + 128);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
__storeI64($l0 + 128, 0);
} while (false);
__storeI328($l0 + 150, 1);
$l1 = ($l0 + 264) & 0xFFFFFFFF;
F118::run($l1);
__fill($__bloodpdfEngineM, $l1, 0, 67);
__storeI64($l0 + 416, 0);
return;
} while (false);
F38::run(1142886938, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
