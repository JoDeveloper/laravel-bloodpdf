<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1048 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
do {
$t0 = __loadI328U($l0 + 54);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
F98::run($l1, 1094808, 3);
do {
$t2 = __loadI64($l0 + 8);
$l2 = $t2;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l0);
F214::run($l1, $t4, $l2);
__storeI64($l0 + 8, 0);
} while (false);
__storeI3216($l0 + 54, 0);
} while (false);
}
}
