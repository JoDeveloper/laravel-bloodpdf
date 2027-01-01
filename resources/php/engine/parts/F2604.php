<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2604 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = (($l1 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$t1 = __ltu64(((\is_int($v64 = $l1 + -4) ? $v64 : __add64($l1, -4))), $l2);
if ($t1) { break 1; }
$l3 = 4294967295;
do {
$t2 = __loadI32((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t2;
$t3 = __loadI328U((((($l0 >> (8 & 31)) & 255) + 1249668) & 0xFFFFFFFF));
$l4 = $t3;
$t4 = __loadI328U(((($l0 & 255) + 1249668) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = __loadI328U((((($l0 >> (16 & 31)) & 255) + 1249668) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = __loadI328U(((($l0 >> (24 & 31)) + 1249668) & 0xFFFFFFFF));
$l0 = $t6;
$t7 = (((($l4 | $l5) | $l6) | $l0) >= 16);
if ($t7) { break 1; }
$l3 = (((($l4 << (8 & 31)) & 0xFFFFFFFF) | (($l5 << (12 & 31)) & 0xFFFFFFFF)) | (($l6 << (4 & 31)) & 0xFFFFFFFF)) | $l0;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F48::run(1620115838, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
