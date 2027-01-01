<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2343 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadI6432U($l0);
F2349::run(($l4 + 8) & 0xFFFFFFFF, $t0, $l1, $l2, 12, 4, $l3);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t1;
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t2;
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t3);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, 0);
__storeI6432($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
