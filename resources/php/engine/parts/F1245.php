<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1245 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t1 = !(($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
$l4 = (\is_int($v64 = $l2 + 2) ? $v64 : __add64($l2, 2));
$t2 = !(($l4 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 3; }
$l5 = (\is_int($v64 = $l2 + 3) ? $v64 : __add64($l2, 3));
$t3 = !(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t3) { break 4; }
$t4 = __loadI328U((($l0 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = __loadI328U((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = __loadI328U((($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$s0 = (((($t4 << (16 & 31)) & 0xFFFFFFFF) | (($t5 << (24 & 31)) & 0xFFFFFFFF)) | (($t6 << (8 & 31)) & 0xFFFFFFFF)) | $t7;
return $s0;
} while (false);
F48::run(1166255171, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1166255171, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1166255171, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1166255171, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
