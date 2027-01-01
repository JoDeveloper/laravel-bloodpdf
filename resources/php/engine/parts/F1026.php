<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1026 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F834::run($l3, $l1, $l2);
do {
do {
$t0 = __loadI328U($l3);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U($l3 + 24);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = __loadI64($l3 + 8);
$l4 = $t4;
$l5 = 1;
break 2;
} while (false);
$l5 = 0;
$l4 = 0;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
