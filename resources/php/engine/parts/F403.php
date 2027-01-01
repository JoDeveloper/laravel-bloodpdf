<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F403 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0.0;
$l3 = 0.0;
do {
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l2 = 0.0;
do {
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t3 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 3160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = (($t4 - $t5) - $t6) - $t7;
$t8 = (((int)(($l3 >= (0.0)))) === 0);
if ($t8) { break 1; }
$l2 = $l3;
$t9 = ($l3 != (0.0));
if ($t9) { break 1; }
$l2 = 0.0;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
F48::run(1971653516, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
