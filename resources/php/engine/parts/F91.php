<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F91 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l4;
if ($t0) { break 1; }
__storeI32($l0 + 8, 0);
__storeI328($l0, 0);
return;
} while (false);
do {
if (($addr = $l1 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = ($l5 >= $l4);
if ($t2) { break 1; }
F90::run($l1, $l2, $l3, $l4);
if (($addr = $l1 + 20) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$t4 = ($l5 >= $l4);
if ($t4) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 35);
__storeI32($l0 + 12, 0);
__storeI32($l0 + 8, 1055263);
__storeI328($l0, 1);
return;
} while (false);
do {
do {
$t5 = ($l4 >= 32);
if ($t5) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t6;
__storeI32($l1 + 16, $l2 >> ($l4 & 31));
$l6 = ($l5 - $l4) & 0xFFFFFFFF;
$t7 = ($l6 > $l5);
if ($t7) { break 2; }
__storeI328($l0, 0);
__storeI32($l1 + 20, $l6);
__storeI32($l0 + 8, $l2 & (((4294967295 << ($l4 & 31)) & 0xFFFFFFFF) ^ 4294967295));
return;
} while (false);
F47::run(351518313, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(351518313, 48);
throw new \RuntimeException('wasm trap: unreachable');
}
}
