<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1486 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 40, 0);
__storeI64($l5 + 32, 0);
__storeI64($l5 + 24, 0);
do {
do {
$l6 = __add64($l4, 1);
$t0 = ($l6 === 0);
if ($t0) { break 1; }
$l4 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l6 === $l4);
if ($t1) { break 2; }
$l7 = __add64($l3, $l4);
$t2 = __ltu64($l7, $l3);
if ($t2) { break 4; }
do {
do {
$t3 = !__ltu64($l7, $l2);
if ($t3) { break 1; }
$l8 = ($l1 + (__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t4 = __loadI64($l8 + 16);
__storeI64($l5 + 16, $t4);
$t5 = __loadI64($l8 + 8);
__storeI64($l5 + 8, $t5);
$t6 = __loadI64($l8);
__storeI64($l5, $t6);
F1790::run($l5);
$t7 = F74::run(($l5 + 24) & 0xFFFFFFFF, 24, 1297762489);
$l8 = $t7;
$t8 = __loadI64($l5 + 16);
__storeI64($l8 + 16, $t8);
$t9 = __loadI64($l5 + 8);
__storeI64($l8 + 8, $t9);
$t10 = __loadI64($l5);
__storeI64($l8, $t10);
break 2;
} while (false);
$t11 = F74::run(($l5 + 24) & 0xFFFFFFFF, 24, 1297762489);
$l8 = $t11;
__storeI64($l8 + 16, 0);
__storeI64($l8 + 8, 0);
__storeI64($l8, 0);
} while (false);
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
$t12 = __loadI64($l5 + 40);
__storeI64($l0 + 16, $t12);
$t13 = __loadI64($l5 + 32);
__storeI64($l0 + 8, $t13);
$t14 = __loadI64($l5 + 24);
__storeI64($l0, $t14);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
return;
} while (false);
F45::run(648881244, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(648881244, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
