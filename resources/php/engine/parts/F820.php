<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F820 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2 = F763::run($l0, $l1, $l2, $l3, $l4, $l5, $t0, $t1, $l6);
$l4 = $t2;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = (((int)(($l4 > $t3))) === 0);
if ($t4) { break 1; }
__storeI328($l0 + 3254, 0);
} while (false);
__storeF64($l0 + 3144, $l4);
}
}
