<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2783 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
do {
$l7 = ($l6 & 0xFFFFFFFF);
$t0 = ($l7 === 0);
if ($t0) { break 1; }
__copy($__bloodpdfEngineM, (((\is_int($v64 = $l3 + $l2) ? $v64 : __add64($l3, $l2))) & 0xFFFFFFFF), ($l5 & 0xFFFFFFFF), $l7);
} while (false);
$l6 = (\is_int($v64 = $l6 + $l3) ? $v64 : __add64($l6, $l3));
__storeI64((((($l1 & 0xFFFFFFFF)) + 8) & 0xFFFFFFFF), $l6);
do {
$t1 = __ltu64(($l4 | $l6), 2147483648);
if ($t1) { break 1; }
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l6);
__storeI6432($l0, $l2);
__storeI6432($l0 + 4, (($l2 >> 32) & 4294967295));
}
}
