<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1498 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l9 = ((($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l5 : $l9;
$l9 = ((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l9;
$l5 = ((($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l7;
$l10 = ($l8 & 0xFFFFFFFF);
$l6 = ($l6 + $l10) & 0xFFFFFFFF;
$l2 = ($l2 + $l10) & 0xFFFFFFFF;
$l11 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$l10 = ($l0 + $l11) & 0xFFFFFFFF;
$l0 = ($l4 + $l11) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l9 === $l8);
if ($t0) { break 2; }
$t1 = ($l5 === $l8);
if ($t1) { break 3; }
do {
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = !(($l8 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t4) { break 5; }
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = !(($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t7) { break 6; }
if (($addr = $l10) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t9;
$t10 = (((int)(($t8 < $l12))) === 0);
if ($t10) { break 1; }
__storeF64($l10, $l12);
} while (false);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(559956254, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(559956254, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(559956254, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
