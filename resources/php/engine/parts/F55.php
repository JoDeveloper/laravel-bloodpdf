<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F55 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = __loadI32(0 + 1297096);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 2; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = (($t2 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32(0 + 1297096, $t4);
if (($addr = $l1 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
global $__bloodpdfEngineT;
($__bloodpdfEngineT[$t7])($t5, $t6);
continue 1;
}
} while (false);
__storeI64(0 + 1297104, $l0);
}
}
