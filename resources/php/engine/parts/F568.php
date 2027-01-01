<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F568 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = ((((1 << (($l1 & 255) & 31)) & 0xFFFFFFFF) & 122) === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2) { break 1; }
F417::run($l0);
__storeI328($l0 + 3255, 1);
} while (false);
}
}
