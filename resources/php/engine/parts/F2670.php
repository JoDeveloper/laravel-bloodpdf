<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2670 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = __ltu64(((\is_int($v64 = 352 - $l1) ? $v64 : __sub64(352, $l1))), $l3);
if ($t0) { break 1; }
do {
$t1 = ($l3 !== 8);
if ($t1) { break 1; }
__storeI64((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
return;
} while (false);
do {
$t2 = ((3 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = !((350 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t3) { break 3; }
F48::run(1704382179, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI6432((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
__storeI6432((((($l0 + ((((\is_int($v64 = $l3 + $l1) ? $v64 : __add64($l3, $l1))) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), __shru64($l2, ((($l3 << (3 & 63)) & 56) ^ 32)));
return;
} while (false);
F49::run(1704382179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI6416($l0, $l2);
do {
$t4 = ($l1 === 350);
if ($t4) { break 1; }
__storeI648((($l0 + 2) & 0xFFFFFFFF), (($l2 >> 16) & 281474976710655));
return;
} while (false);
F48::run(1704382179, 50);
throw new \RuntimeException('wasm trap: unreachable');
}
}
