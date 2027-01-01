<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2168 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
do {
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l3) ? $l0 : $t3;
$t4 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = F2097::run($t4);
$l4 = $t5;
$t6 = (($l4 & 255) !== 1);
if ($t6) { break 1; }
do {
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$t7 = (($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
F48::run(1537268260, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = __loadI328U((($l0 + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t9 = F2097::run($t8);
$l1 = $t9;
$t10 = (($l1 & 255) === 1);
if ($t10) { break 3; }
} while (false);
$s0 = 0;
return $s0;
} while (false);
F48::run(1537268260, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = !((4095 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t11) { break 1; }
F45::run(1537268260, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l0 = ((((($l4 & 0xFFFFFFFF)) >> (4 & 31)) & 255) + ((((($l1 >> 8) & 72057594037927935)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t12 = (($l0 & 255) !== $l0);
if ($t12) { break 1; }
$s0 = (($l0 & 255) << (8 & 63)) | 1;
return $s0;
} while (false);
F45::run(1537268260, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
