<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1805 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
F48::run(389174018, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t2 + ((($l1 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
__storeI64($l0, $t3);
$t4 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
__storeI64($l0 + 8, $t4);
$t5 = __loadI64((($l1 + 48) & 0xFFFFFFFF));
__storeI64($l0 + 16, $t5);
$t6 = __loadI64((($l1 + 56) & 0xFFFFFFFF));
__storeI64($l0 + 24, $t6);
}
}
