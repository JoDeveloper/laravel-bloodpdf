<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2720 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 8);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, 1091306);
F185::run(($l4 + 8) & 0xFFFFFFFF, $l3);
F186::run(($l4 + 8) & 0xFFFFFFFF, 1056772, 18, 2949002701);
__storeI328($l0, 0);
__storeI64($l0 + 56, $l1);
__storeI328($l0 + 64, ($l2 & 1) ? 0 : 2);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 32, $t0);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 40, $t1);
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 48, $t2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
