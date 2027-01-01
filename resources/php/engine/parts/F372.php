<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F372 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
F373::run($l0, $l1);
do {
$t0 = __loadI32($l0 + 8);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0);
$l2 = $t2;
$t3 = F74::run($l1, 1, 3740981143);
$l1 = $t3;
__storeI32($l0 + 8, 0);
__storeI64($l0, 0);
__storeI648($l1, $l2);
} while (false);
}
}
