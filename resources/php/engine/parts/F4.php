<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F4 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = $l0 >> (4 & 31);
$l2 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t0 = __loadI32($l2 + 1294028);
$l0 = $t0 & (__rotl32(4294967294, ($l0 & 15)));
__storeI32($l2 + 1294028, $l0);
do {
$t1 = $l0;
if ($t1) { break 1; }
$t2 = __loadI32(0 + 1294128);
__storeI32(0 + 1294128, $t2 & (__rotl32(4294967294, $l1)));
} while (false);
}
}
