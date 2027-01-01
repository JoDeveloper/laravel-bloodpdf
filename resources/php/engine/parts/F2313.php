<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2313 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
do {
$t0 = __loadI64($l1 + 176);
$t1 = !__ltu64(($l2 & 65535), $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 168);
$l2 = ($t2 + ((($l2 & 65535) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t3 = __loadF64($l2 + 8);
$l3 = $t3;
$t4 = __loadF64($l2);
$l4 = $t4;
} while (false);
__storeF64($l0 + 8, $l3);
__storeF64($l0, $l4);
}
}
