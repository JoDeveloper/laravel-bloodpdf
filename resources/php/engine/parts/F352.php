<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F352 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
$t0 = __loadI32($l0);
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 8);
$l4 = $t2;
$t3 = !__ltu64($l1, $l4);
if ($t3) { break 1; }
do {
do {
$t4 = __loadI64($l0 + 16);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l3 = ($l3 + (__mul32((($l1 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l1 === $l4);
if ($t6) { break 3; }
$l4 = __add64($l4, -1);
F1839::run($l3);
$l3 = ($l3 + 672) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t7 = ($l1 !== 0);
if ($t7) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
__storeI64($l2 + 8, 0);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l1);
__storeI32($l2 + 8, $l3);
F255::run(($l2 + 8) & 0xFFFFFFFF, $l1, $l1, 1030037321);
$t8 = __loadI32($l2 + 8);
__storeI32($l0, $t8);
$t9 = __loadI64($l2 + 16);
__storeI64($l0 + 8, $t9);
$t10 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t10);
break 2;
} while (false);
__storeI64($l0 + 8, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
