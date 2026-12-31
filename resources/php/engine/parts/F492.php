<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F492 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = F746::run($l0, $l1);
$l3 = $t0;
$t1 = __loadI64($l0 + 32);
$t2 = !__ltu64($l3, $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 24);
$t4 = __loadI6432U((($t3 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = ($t4 << (32 & 63)) | 1;
} while (false);
return $l2;
}
}
