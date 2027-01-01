<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2668 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l4 + 16);
$t1 = __ltu64($l3, $t0);
if ($t1) { break 1; }
__storeI328($l4 + 24, 1);
__storeI64($l4 + 8, 0);
__storeI64($l4, $l2);
$s0 = 0;
return $s0;
} while (false);
$t2 = F2598::run($l0, $l1, __add64($l2, 1));
return $t2;
}
}
