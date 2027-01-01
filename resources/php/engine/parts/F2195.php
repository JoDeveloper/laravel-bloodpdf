<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2195 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = __loadI64((($l1 + 152) & 0xFFFFFFFF));
$l3 = $t0;
$t1 = (((int)(($l3 === 0))) === 0);
if ($t1) { break 1; }
__storeI328($l0, 0);
return;
} while (false);
$t2 = __loadI32($l1 + 144);
F1113::run($l0, $t2, $l3, $l2);
}
}
