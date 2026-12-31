<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1210 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
do {
$t0 = ($l2 < 14);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 32);
$l3 = ($l2 + 4294967282) & 0xFFFFFFFF;
$t2 = !__ltu64($l3, $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 24);
__copy($__bloodpdfEngineM, $l0, ($t3 + (__mul32($l3, 1384))) & 0xFFFFFFFF, 40);
return;
} while (false);
F816::run($l0, (((($l2 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l2 : 0);
}
}
