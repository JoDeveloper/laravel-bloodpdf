<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2761 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = !(($l1 ^ \PHP_INT_MIN) < (320 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l2 = (($l1 >> 5) & 576460752303423487);
$l3 = (\is_int($v64 = 8 - $l2) ? $v64 : __sub64(8, $l2));
$t1 = !(($l3 ^ \PHP_INT_MIN) < (10 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
$l4 = ($l2 & 0xFFFFFFFF);
$t2 = __loadI6432U((($l0 + ((((9 - $l4) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t2;
$l6 = 0;
$t3 = __loadI6432U((($l0 + (((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t3;
do {
$l2 = $l1 & 31;
$t4 = ($l2 !== 0);
if ($t4) { break 1; }
$s0 = ($l3 << (32 & 63)) | $l5;
return $s0;
} while (false);
do {
$t5 = ((255 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$t6 = __loadI6432U((($l0 + ((($l4 ^ 7) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t6;
} while (false);
$s0 = (($l3 << (((\is_int($v64 = 32 - $l2) ? $v64 : __sub64(32, $l2))) & 63)) | (__shru64($l5, $l2))) | ($l6 << (((\is_int($v64 = 64 - $l2) ? $v64 : __sub64(64, $l2))) & 63));
return $s0;
} while (false);
F48::run(2013635073, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2013635073, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
