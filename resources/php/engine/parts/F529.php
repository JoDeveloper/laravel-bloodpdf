<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F529 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
do {
$t0 = ((\abs($l2)) <= (0.001));
if ($t0) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
F112::run($l0, $l1, $l2, 0.0);
__storeF64($l1, $l3);
} while (false);
}
}
