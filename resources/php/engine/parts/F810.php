<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F810 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
do {
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
$t2 = !(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l3 = 0.0;
if (($addr = $l1 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t3 + ((($l2 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
$l5 = 0.0;
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
$t6 = (((int)(($l6 >= (0.0)))) === 0);
if ($t6) { break 1; }
$l5 = $l6;
$t7 = ($l6 != (0.0));
if ($t7) { break 1; }
$l5 = 0.0;
} while (false);
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t8;
do {
$t9 = (((int)(($l4 >= (0.0)))) === 0);
if ($t9) { break 1; }
$l3 = $l4;
$t10 = ($l4 != (0.0));
if ($t10) { break 1; }
$l3 = 0.0;
} while (false);
$s0 = ($l5 + $l6) + $l3;
return $s0;
} while (false);
F48::run(707554122, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
