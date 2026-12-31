<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1044 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = __loadI328U($l1);
$t1 = $t0;
if ($t1) { break 1; }
$l6 = \unpack('q', \pack('e', $l2))[1];
$l7 = 1;
break 2;
} while (false);
F1045::run(($l5 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, $l3, $l4);
$t2 = __loadI64($l5 + 32);
$l8 = $t2;
__storeI64($l5 + 56, $l8);
$t3 = __loadI64($l5 + 24);
__storeI64($l5 + 48, $t3);
$t4 = __loadI64($l5 + 16);
__storeI64($l5 + 40, $t4);
F1046::run($l5, ($l5 + 40) & 0xFFFFFFFF);
$t5 = __loadI64($l5 + 8);
$l6 = $t5;
$t6 = __loadI64($l5);
$l7 = $t6;
$t7 = ($l8 <= 0);
if ($t7) { break 1; }
F61::run(($l5 + 40) & 0xFFFFFFFF);
} while (false);
__storeI64($l0, $l7);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
