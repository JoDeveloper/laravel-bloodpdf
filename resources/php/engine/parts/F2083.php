<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2083 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l3 + $t1) & 0xFFFFFFFF;
$t2 = ($l4 < $l3);
if ($t2) { break 1; }
if (($addr = $l1 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
if (($addr = $l2 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l3 + $t4) & 0xFFFFFFFF;
$t5 = ($l5 < $l3);
if ($t5) { break 2; }
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t6;
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($l1 + $t7) & 0xFFFFFFFF;
$t8 = ($l2 < $l1);
if ($t8) { break 3; }
__storeI32($l0 + 8, $l2);
__storeI32($l0 + 4, $l5);
__storeI32($l0, $l4);
return;
} while (false);
F45::run(1117064094, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1117064094, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1117064094, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
