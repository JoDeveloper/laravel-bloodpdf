<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2165 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
__storeI328($l0 + 32, 1);
if (($addr = $l1 + 3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
__storeF64($l0 + 24, __fdiv(((float)$t0), (255.0)));
if (($addr = $l1 + 2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
__storeF64($l0 + 16, __fdiv(((float)$t1), (255.0)));
if (($addr = $l1 + 1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
__storeF64($l0 + 8, __fdiv(((float)$t2), (255.0)));
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
__storeF64($l0, __fdiv(((float)$t3), (255.0)));
}
}
