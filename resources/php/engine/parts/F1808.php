<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1808 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
$t0 = __loadI328U($l0);
$t1 = ($t0 + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 1; } else { break 2; }
} while (false);
$l1 = $l2;
break 2;
} while (false);
$t2 = __loadI64($l0 + 24);
$l5 = $t2;
__storeI64($l4 + 24, $l5);
$t3 = __loadI64($l0 + 16);
__storeI64($l4 + 16, $t3);
$t4 = __loadI64($l0 + 8);
__storeI64($l4 + 8, $t4);
$t5 = (((($l5 & 0xFFFFFFFF)) & 255) === 0);
if ($t5) { break 1; }
$t6 = F255::run(($l4 + 8) & 0xFFFFFFFF, $l3);
$l1 = $t6;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}
}
