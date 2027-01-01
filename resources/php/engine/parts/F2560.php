<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2560 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2557::run($l3);
$l5 = (((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? $l1 : 1;
F20::run($l4, $l2, 0, $l5, 0);
do {
do {
do {
$t0 = !(($l1 ^ \PHP_INT_MIN) < (281474976710656 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
do {
$t2 = __ltu64(($l5 | $l2), 4294967296);
if ($t2) { break 1; }
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = ($t3 !== 0);
if ($t4) { break 3; }
} while (false);
$t5 = ((-9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 3; }
__storeI64($l0, $l1);
__storeI64($l0 + 8, (\is_int($v64 = $l1 + 8) ? $v64 : __add64($l1, 8)));
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
F24::run(7, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F24::run(7, $l3);
throw new \RuntimeException('wasm trap: unreachable');
}
}
