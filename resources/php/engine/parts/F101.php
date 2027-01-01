<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F101 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l1 + 72) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 484, (int)((((($t0 + 4294967295) & 0xFFFFFFFF) & 255) < 6)));
$l0 = ($l0 + 488) & 0xFFFFFFFF;
F102::run($l0);
__copy($__bloodpdfEngineM, $l0, $l1, 80);
}
}
