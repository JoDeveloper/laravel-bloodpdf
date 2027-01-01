<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F78 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l8 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l6 & 1) ? 1 : $l4;
$l9 = $l9 & ((\is_int($v64 = 0 - $l9) ? $v64 : __sub64(0, $l9)));
$l9 = (((16 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : 16;
F2572::run(($l8 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, ((($l9 ^ \PHP_INT_MIN) < (64 ^ \PHP_INT_MIN))) ? $l9 : 64, $l7);
do {
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
if (($addr = $l8 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
$t3 = (($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l8 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
$t5 = $l6 & ((int)(($l3 !== $l5)));
if ($t5) { break 1; }
__storeI64($l0, $l4);
__storeI64($l0 + 8, $l3);
__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l8 + 32) & 0xFFFFFFFF;
return;
} while (false);
F50::run(1981289721, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
