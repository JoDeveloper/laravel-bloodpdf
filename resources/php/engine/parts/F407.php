<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F407 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l8 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI328($l8, 1);
__copy($__bloodpdfEngineM, ($l8 + 8) & 0xFFFFFFFF, $l1, 104);
F610::run($l0, $l8, $l2, 0, $l3, $l4, $l5, $l6, $l7);
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
F571::run($l8);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 112) & 0xFFFFFFFF;
}
}
