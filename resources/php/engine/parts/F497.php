<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F497 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__copy($__bloodpdfEngineM, $l0, ($t2 + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F135::run($l0);
return;
} while (false);
F842::run($l0);
}
}
