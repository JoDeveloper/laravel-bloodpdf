<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F166 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
do {
$t2 = (($l0 & 1) === 0);
if ($t2) { break 1; }
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3 - $l2;
__storeF64($l3, $l2 + ((($l4 <= (0.0))) ? $l4 : ((\ceil((($l4 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875))));
} while (false);
__storeI328($l1, 0);
} while (false);
}
}
