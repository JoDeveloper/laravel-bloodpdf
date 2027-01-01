<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F13 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l1 & 1;
if ($t0) { break 1; }
$l1 = ($l1) ? $l1 : 1097356;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
if (($addr = $l1 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
$l4 = ($l1 + $l2) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 !== 1);
if ($t4) { break 2; }
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 !== 3293697);
if ($t6) { break 2; }
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t7;
__storeI32(0 + 1294452, $l0);
__storeI32(0 + 1294456, $l3);
__storeI32(0 + 1294460, $l1);
__storeI32(0 + 1294464, 0);
__storeI32(0 + 1294468, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32(0 + 1294452, $l0);
__storeI32(0 + 1294456, 4294967295);
__storeI32(0 + 1294460, $l1 >> (1 & 31));
__storeI32(0 + 1294464, 0);
__storeI32(0 + 1294468, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l1;
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = __loadI328U((($l4 + $l2) & 0xFFFFFFFF));
$t9 = $t8;
if ($t9) { continue 1; }
break;
}
__storeI32(0 + 1294452, $l0);
__storeI32(0 + 1294456, $l3);
__storeI32(0 + 1294460, $l4);
__storeI32(0 + 1294464, $l2);
__storeI32(0 + 1294468, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
