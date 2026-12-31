<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F582 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = 0;
do {
$t0 = F747::run($l1, $l2);
$l4 = $t0;
$t1 = __loadI64($l1 + 32);
$t2 = !__ltu64($l4, $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 24);
$t4 = __loadI6432U((($t3 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = ($t4 << (32 & 63)) | 1;
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l3);
}
}
