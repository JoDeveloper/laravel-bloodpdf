<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F465 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 >= 64);
if ($t1) { break 1; }
$l3 = ($l4 + $l3) & 0xFFFFFFFF;
__storeI32($l0 + 8, $l3);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2 | ($l2 << ($l4 & 63));
__storeI64($l0, $l5);
do {
$t3 = ($l3 < 32);
if ($t3) { break 1; }
$t4 = F74::run($l1, 1, 2070262957);
__storeI648($t4, $l5);
$t5 = F74::run($l1, 1, 2070262957);
__storeI648($t5, (($l5 >> 8) & 72057594037927935));
$t6 = F74::run($l1, 1, 2070262957);
__storeI648($t6, (($l5 >> 16) & 281474976710655));
$t7 = F74::run($l1, 1, 2070262957);
$l4 = $t7;
__storeI32($l0 + 8, ($l3 + 4294967264) & 0xFFFFFFFF);
__storeI64($l0, (($l5 >> 32) & 4294967295));
__storeI648($l4, (($l5 >> 24) & 1099511627775));
} while (false);
return;
} while (false);
F47::run(1035131478, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
