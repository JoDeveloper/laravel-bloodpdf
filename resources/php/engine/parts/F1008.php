<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1008 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l10 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l5 === $l10);
if ($t0) { break 2; }
$t1 = ($l9 === $l10);
if ($t1) { break 3; }
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = !(($l10 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t4) { break 5; }
if (($addr = $l6) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = !(($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t7) { break 6; }
do {
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = !(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t10) { break 8; }
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t13 = (((int)(($t11 < $t12))) === 0);
if ($t13) { break 2; }
} while (false);
$t14 = !(($l10 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t14) { break 8; }
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0, $t15);
__storeI328($l2, 0);
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(2046730727, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2046730727, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2046730727, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2046730727, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2046730727, 27);
throw new \RuntimeException('wasm trap: unreachable');
}
}
