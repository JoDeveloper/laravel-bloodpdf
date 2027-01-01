<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2023 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
$t0 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l3 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 72))) & 0xFFFFFFFF;
$t1 = __loadI64((($l3 + 32) & 0xFFFFFFFF));
$l2 = $t1;
$l4 = 0;
$l5 = 0;
$l6 = ($l3 + 24) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((($t3 + $l5) & 0xFFFFFFFF));
$l3 = $t4;
$l7 = $l3;
$t5 = !(($l7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t5) { break 4; }
do {
do {
$t6 = __loadI328U((((($l0 + ((($l3 * 72) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 68) & 0xFFFFFFFF));
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l3 = 0;
$l7 = 1;
break 2;
} while (false);
$t8 = F2023::run($l0, $l1, $l7);
$l7 = (\is_int($v64 = $t8 + 1) ? $v64 : __add64($t8, 1));
$l3 = (int)(($l7 === 0));
} while (false);
$t9 = $l3 & 1;
if ($t9) { break 5; }
$l7 = (\is_int($v64 = $l4 + $l7) ? $v64 : __add64($l4, $l7));
$t10 = (($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t10) { break 6; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l4 = $l7;
continue 1;
}
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(574169100, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(574169100, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(574169100, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(574169100, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
