<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F388 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI64($l0 + 4816);
$l2 = $t0;
__storeI64($l1 + 24, $l2);
$t1 = __loadI64($l0 + 4808);
__storeI64($l1 + 16, $t1);
$t2 = __loadI64($l0 + 4800);
__storeI64($l1 + 8, $t2);
do {
do {
do {
$t3 = ($l2 > 0);
if ($t3) { break 1; }
$t4 = ($l2 !== -5764607523034234880);
if ($t4) { break 2; }
} while (false);
F179::run(($l1 + 8) & 0xFFFFFFFF);
$t5 = __loadI64($l1 + 24);
$l2 = $t5;
F757::run($l0, ($l1 + 8) & 0xFFFFFFFF);
$t6 = ($l2 < 1);
if ($t6) { break 2; }
F61::run(($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
F757::run($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
