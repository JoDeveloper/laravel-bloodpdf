<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F610 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI64($l0 + 2264);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 2256);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 2264);
$t5 = !__ltu64($l1, $t4);
if ($t5) { break 1; }
__storeI64($l0 + 2264, $l1);
} while (false);
$l3 = 0;
$l1 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l1 === 64);
if ($t6) { break 2; }
$t7 = __loadI64($l0 + 2312);
$l4 = $t7;
$t8 = !__ltu64($l1, $l4);
if ($t8) { break 3; }
$t9 = __loadI32($l0 + 2304);
$l5 = $t9;
do {
$t10 = __loadI64($l0 + 2320);
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l2 + 8, 0);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2 + 8, $l5);
F169::run(($l2 + 8) & 0xFFFFFFFF, $l4, $l4, 2502992345);
$t12 = __loadI32($l2 + 8);
$l5 = $t12;
__storeI32($l0 + 2304, $l5);
$t13 = __loadI64($l2 + 16);
__storeI64($l0 + 2312, $t13);
$t14 = __loadI64($l2 + 24);
__storeI64($l0 + 2320, $t14);
} while (false);
__storeI32((($l5 + $l3) & 0xFFFFFFFF), 4294967295);
$l1 = __add64($l1, 1);
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F281::run(($l0 + 2328) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1251496172, 15);
throw new \RuntimeException('wasm trap: unreachable');
}
}
