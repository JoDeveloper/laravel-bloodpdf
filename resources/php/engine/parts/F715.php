<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F715 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __ltu64(1, ((\is_int($v64 = $l1 - $l2) ? $v64 : __sub64($l1, $l2))));
if ($t1) { break 2; }
} while (false);
F48::run(1038534827, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI3216((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l3 << (8 & 31)) & 0xFFFFFFFF) | (($l3 & 65280) >> (8 & 31)));
}
}
