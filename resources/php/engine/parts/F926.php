<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F926 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F927::run($l5, ($t3 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l2, $l3, $l4);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
do {
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
$t6 = ($l2 != (0.0));
if ($t6) { break 1; }
$t7 = ($l3 == (0.0));
if ($t7) { break 2; }
} while (false);
F112::run($l0, $l1, $l2, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2113620798, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
