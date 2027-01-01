<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1603 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l7 = 0;
do {
do {
$t0 = ((128 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
$t2 = ($l8 === 0);
if ($t2) { break 1; }
__storeI32($l6, ($l8 + 4294967295) & 0xFFFFFFFF);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = !(($l4 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = F1604::run($l0, $l1, $l2, ($t5 + (((($l4 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l5, $l6);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
$t8 = F2005::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = $t8;
} while (false);
$s0 = $l7;
return $s0;
} while (false);
F48::run(287087348, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
