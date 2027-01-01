<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F381 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = __loadI32($l0 + 80);
$t1 = __loadI64((($l0 + 88) & 0xFFFFFFFF));
$t2 = F533::run($l0, $t0, $t1, $l1);
$l3 = $t2;
$t3 = __loadI64($l0 + 112);
$t4 = !__ltu64($l3, $t3);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 104);
$t6 = __loadI6432U((($t5 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = ($t6 << (32 & 63)) | 1;
} while (false);
return $l2;
}
}
