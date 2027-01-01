<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2377 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
do {
do {
do {
do {
$l4 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$l5 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t1 = (($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t1) { break 2; }
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 3; }
$l1 = ((($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l5 : $l4;
$l6 = ($l0 + (__mul32((($l1 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t4;
$l9 = $t3 - $l8;
$l10 = 0.0;
$l3 = ($l3 & 1) ? 16 : 8;
$t5 = __loadF64((($l7 + $l3) & 0xFFFFFFFF));
$l11 = $t5;
$l12 = 0.0;
do {
$l0 = ($l0 + (__mul32((((__sub64($l2, (((int)(($l2 !== 0)))))) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $l8 - $t6;
$t7 = ($l8 == (0.0));
if ($t7) { break 1; }
$t8 = __loadF64((($l0 + $l3) & 0xFFFFFFFF));
$l12 = __fdiv(($l11 - $t8), $l8);
} while (false);
do {
$t9 = ($l9 == (0.0));
if ($t9) { break 1; }
$t10 = __loadF64((($l6 + $l3) & 0xFFFFFFFF));
$l10 = __fdiv(($t10 - $l11), $l9);
} while (false);
do {
$t11 = ($l2 !== 0);
if ($t11) { break 1; }
$l9 = $l10;
break 5;
} while (false);
do {
$t12 = ($l2 !== $l1);
if ($t12) { break 1; }
$s0 = $l12;
return $s0;
} while (false);
$l9 = 0.0;
$t13 = (($l12 * $l10) <= (0.0));
if ($t13) { break 4; }
$s0 = __fdiv((($l12 + $l12) * $l10), ($l12 + $l10));
return $s0;
} while (false);
F45::run(1173522097, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1173522097, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1173522097, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l9;
}
}
