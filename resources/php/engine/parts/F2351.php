<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2351 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
__storeI328($l5, 1);
$t2 = (($l2 & 1) === 0);
if ($t2) { break 1; }
$t3 = F151::run($l0, $l1, 1, 0);
$l5 = $t3;
__storeI32($l3, $l5);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l5 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 2; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = F676::run(($t6 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
__storeI328($l4, $t7 & 1);
} while (false);
return;
} while (false);
F48::run(205936578, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
