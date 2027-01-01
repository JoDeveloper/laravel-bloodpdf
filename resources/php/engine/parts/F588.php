<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F588 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : __add64($l2, 1));
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l10 = 0.0;
do {
do {
$t1 = !(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t2) { break 4; }
$l0 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
if (($addr = $l6 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
$t7 = !(($l11 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
if (($addr = $l6 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = __loadI328U((((($t8 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$t10 = F798::run($l4, $t9);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$t12 = __loadI32((($l0 + 96) & 0xFFFFFFFF));
F110::run($l9, $t12, $l7);
if (($addr = $l9) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t14 = F582::run($l5, $t13);
$t15 = F604::run(($l0 + 8) & 0xFFFFFFFF, $l6, $l7, $l8 * (0.5));
$l10 = $t14 + $t15;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
} while (false);
F48::run(1722318773, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1722318773, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1722318773, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
