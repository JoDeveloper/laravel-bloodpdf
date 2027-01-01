<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1678 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI32((($l0 + 224) & 0xFFFFFFFF));
$t3 = __loadI64((($l0 + 232) & 0xFFFFFFFF));
$t4 = __loadI64((($l0 + 240) & 0xFFFFFFFF));
F253::run($t2, $t3, $t4);
} while (false);
}
}
