<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2784 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2569::run($l4, $l2, $l3);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
F2567::run($l5, $l1, $l2);
do {
$t2 = ($l3 < -6917529027641081856);
if ($t2) { break 1; }
$t3 = ((((int)(((2147483647 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) | ((int)(($l3 > 2147483647)))) === 0);
if ($t3) { break 1; }
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
