<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1929 {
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
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$t1 = !__ltu64($l1, $l3);
if ($t1) { break 1; }
$t2 = __loadI32($l0);
$l4 = $t2;
do {
do {
$t3 = __loadI64($l0 + 16);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l4 = ($l4 + (__mul32((($l1 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l1 === $l3);
if ($t5) { break 3; }
do {
$t6 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l4);
F85::run($t8);
} while (false);
$l3 = __add64($l3, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t9 = ($l1 !== 0);
if ($t9) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l1);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l4);
F1307::run(($l2 + 8) & 0xFFFFFFFF, $l1, $l1, 3650428773);
$t10 = __loadI32($l2 + 8);
$l4 = $t10;
$t11 = __loadI64($l2 + 16);
$l3 = $t11;
$t12 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t12);
__storeI64($l0 + 8, $l3);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
break 2;
} while (false);
__storeI64($l0 + 8, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
