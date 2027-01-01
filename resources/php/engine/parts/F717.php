<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F717 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __ltu64(3, ((\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2))));
if ($t1) { break 2; }
} while (false);
F48::run(1237559690, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), ((($l3 ^ (__rotl32($l3, 32 - (16 & 31)))) & 4278255360) >> (8 & 31)) ^ (__rotl32($l3, 32 - (8 & 31))));
}
}
