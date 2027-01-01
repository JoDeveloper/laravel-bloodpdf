<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1871 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = (((int)(($l4 === 0))) === 0);
if ($t0) { break 1; }
__fill($__bloodpdfEngineM, $l0, 0, 64);
return;
} while (false);
do {
do {
$t1 = ($l1 > -1);
if ($t1) { break 1; }
$l1 = __rems64((__sub64($l4, (__remu64(((\is_int($v64 = 0 - $l1) ? $v64 : __sub64(0, $l1))), $l4)))), $l4);
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
__copy($__bloodpdfEngineM, $l0, ($l3 + (((($l1 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
return;
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l3 + (((((__remu64((__sub64($l1, ((($l2 < $l1)) ? $l2 : $l1))), $l4)) & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 64);
return;
} while (false);
F48::run(1576976669, 30);
throw new \RuntimeException('wasm trap: unreachable');
}
}
