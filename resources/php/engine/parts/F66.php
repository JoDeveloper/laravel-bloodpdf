<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F66 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = F67::run($l1, $l2);
$l3 = $t0;
$t1 = (($l3 & 255) !== 1);
if ($t1) { break 1; }
__storeI328($l0 + 14, 1);
__storeI6432($l0 + 8, __shru64($l3, 8));
} while (false);
}
}
