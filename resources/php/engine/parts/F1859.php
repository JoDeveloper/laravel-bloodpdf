<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1859 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI328U((($l1 + 3027) & 0xFFFFFFFF));
$t1 = ($t0 === 0);
if ($t1) { break 1; }
if (($addr = $l1 + 3024) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1553::run($l0, $l8, $l9, $t2);
} while (false);
F1926::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, 0);
}
}
