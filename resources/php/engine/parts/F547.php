<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F547 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = 0;
do {
$t0 = __loadI32($l1 + 80);
$t1 = __loadI64((($l1 + 88) & 0xFFFFFFFF));
$t2 = F534::run($l1, $t0, $t1, $l2);
$l4 = $t2;
$t3 = __loadI64($l1 + 112);
$t4 = !__ltu64($l4, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l1 + 104);
$t6 = __loadI6432U((($t5 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = ($t6 << (32 & 63)) | 1;
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l3);
}
}
