<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1228 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 1;
do {
$t0 = (($l2 & 255) === 14);
if ($t0) { break 1; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 32, 2);
__storeI32($l3 + 28, 0);
__storeI32($l3 + 24, 271557);
$l4 = 1;
$t1 = F545::run($l0, $l1, ($l3 + 24) & 0xFFFFFFFF);
$t2 = $t1 & 1;
if ($t2) { break 1; }
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 2);
__storeI32($l3 + 4, 0);
__storeI32($l3, 269155);
$t3 = F545::run($l0, $l1, $l3);
$l4 = $t3;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l4;
}
}
