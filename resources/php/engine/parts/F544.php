<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F544 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l3 = 0;
do {
$t0 = __loadI64($l1 + 152);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 144);
$t3 = __loadI32((($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l2 = $t3;
$l3 = (($l2 === 4294967295)) ? 0 : (($l2 << (32 & 63)) | 1);
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l3);
}
}
