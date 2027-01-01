<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F589 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t0;
$l17 = $l6;
do {
do {
$t1 = (($l4 & 1) === 0);
if ($t1) { break 1; }
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l17 = (\is_int($v64 = $l5 - $l6) ? $v64 : __sub64($l5, $l6));
$t2 = (($l5 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t3;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = ($l3 + ($l7 + (($l8 + $l9) * (__u64tof($l17))))) - $t4;
$l9 = $l2 + $l16;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F556::run($l1, $t5, $l9 - $t6, ($l0 + 1896) & 0xFFFFFFFF, ($l0 + 2616) & 0xFFFFFFFF);
F557::run($l0, $l1, $l11);
$l8 = $l9 + $l18;
__storeF64($l12, $l8);
do {
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t7;
$l10 = $l8 - $l10;
$t8 = ($l9 > $l10);
if ($t8) { break 1; }
$t9 = ($l10 != $l10);
if ($t9) { break 1; }
do {
$t10 = ($l9 == $l10);
if ($t10) { break 1; }
$l9 = $l10;
break 2;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
__storeF64($l13, $l9);
if (($addr = $l14) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l17 = $t11;
__storeI64($l14, ((($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l17);
F406::run($l15, $l1);
return;
} while (false);
F45::run(698969625, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
