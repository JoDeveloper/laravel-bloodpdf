<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F729 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F520::run(($l5 + 32) & 0xFFFFFFFF, $l4);
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l6, 1);
$t0 = !__ltu64($l7, $l4);
if ($t0) { break 2; }
$t1 = !__ltu64((__add64($l7, $l3)), $l2);
if ($t1) { break 2; }
do {
do {
$t2 = F724::run($l1, $l2, __add64($l3, $l6));
$l8 = $t2;
$l9 = $l8 & 65535;
$t3 = ($l9 > 57343);
if ($t3) { break 1; }
$t4 = (((($l8 + 4294967264) & 0xFFFFFFFF) & 65535) > 55263);
if ($t4) { break 2; }
} while (false);
F1299::run(($l5 + 32) & 0xFFFFFFFF, $l9);
} while (false);
$l6 = __add64($l6, 2);
continue 1;
}
} while (false);
F567::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 32) & 0xFFFFFFFF);
$t5 = __loadI64($l5 + 16);
$l6 = $t5;
$t6 = __loadI64($l5 + 24);
$l3 = $t6;
$t7 = __loadI32($l5 + 8);
__storeI32($l0, $t7);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
