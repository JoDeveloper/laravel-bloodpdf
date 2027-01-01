<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F883 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F97::run(($l4 + 8) & 0xFFFFFFFF, 20);
F98::run(($l4 + 8) & 0xFFFFFFFF, 1093096, 4);
F716::run(($l4 + 8) & 0xFFFFFFFF, 0);
F257::run(($l4 + 8) & 0xFFFFFFFF, $l1);
F257::run(($l4 + 8) & 0xFFFFFFFF, $l2);
F257::run(($l4 + 8) & 0xFFFFFFFF, $l3);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 16, $t0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t1);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
