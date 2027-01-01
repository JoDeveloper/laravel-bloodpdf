<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1231 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l11 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
do {
do {
do {
if (($addr = $l1 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t0;
$t1 = ($l12 <= 255);
if ($t1) { break 1; }
F632::run($l0, 6, 0);
break 2;
} while (false);
__storeI32($l1 + 3608, ($l12 + 1) & 0xFFFFFFFF);
$l12 = 0;
do {
if (($addr = $l1 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI32((($t4 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t5;
} while (false);
F1490::run(($l11 + 8) & 0xFFFFFFFF, $l1, $l3);
if (($addr = $l1 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t6;
$l14 = ($l13 + 17) & 0xFFFFFFFF;
$t7 = ($l14 < $l13);
if ($t7) { break 2; }
__storeI32($l1 + 3612, $l14);
if (($addr = $l11 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
if (($addr = $l11 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t9;
F936::run($l0, $l1, $l2, $l3, $l12, (($l15 === 0)) ? 1298688 : $l13, $l15, $l4, $l5, $l6, $l7, $l8, $l9, $l10);
do {
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 === 0);
if ($t11) { break 1; }
F85::run($l13);
} while (false);
if (($addr = $l1 + 3612) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t12;
$l0 = ($l3 + 4294967279) & 0xFFFFFFFF;
$t13 = ($l0 > $l3);
if ($t13) { break 3; }
__storeI32($l1 + 3612, $l0);
if (($addr = $l1 + 3608) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t14;
$l0 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t15 = ($l0 > $l3);
if ($t15) { break 4; }
__storeI32($l1 + 3608, $l0);
} while (false);
$__bloodpdfEngineG0 = ($l11 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(544628883, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(544628883, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(544628883, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
