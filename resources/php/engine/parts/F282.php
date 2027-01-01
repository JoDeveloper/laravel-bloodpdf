<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F282 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2572::run(($l4 + 8) & 0xFFFFFFFF, 0, 0, 0, $l1, $l2, 0, 8, $l3);
do {
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
$t3 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
__storeI64($l0 + 8, $l1);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F50::run(1789127653, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
