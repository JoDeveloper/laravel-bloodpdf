<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2527 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 392) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 384) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t3;
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$s0 = $l1;
return $s0;
} while (false);
$t5 = F100::run(($l0 + 280) & 0xFFFFFFFF);
return $t5;
}
}
