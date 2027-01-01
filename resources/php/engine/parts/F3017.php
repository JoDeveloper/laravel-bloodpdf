<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3017 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F503::run(($l0 + 48) & 0xFFFFFFFF);
F3016::run(($l0 + 72) & 0xFFFFFFFF);
F503::run(($l0 + 96) & 0xFFFFFFFF);
F503::run(($l0 + 120) & 0xFFFFFFFF);
F503::run(($l0 + 144) & 0xFFFFFFFF);
F503::run(($l0 + 168) & 0xFFFFFFFF);
F503::run(($l0 + 192) & 0xFFFFFFFF);
F503::run(($l0 + 216) & 0xFFFFFFFF);
do {
$t0 = __loadI64($l0 + 256);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 248);
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l0 = ($l0 + 240) & 0xFFFFFFFF;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$t4 = __loadI32($l0 + 240);
F2373::run(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 48, 8, 1);
$t5 = __loadI64($l1 + 8);
$l2 = $t5;
$t6 = __loadI64($l1 + 16);
$l3 = $t6;
$t7 = __loadI64($l1 + 24);
__storeI64($l0 + 256, $t7);
__storeI64($l0 + 248, $l3);
__storeI32($l0 + 244, 0);
__storeI6432($l0 + 240, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
