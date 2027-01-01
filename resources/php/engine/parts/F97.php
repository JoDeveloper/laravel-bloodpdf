<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F97 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
F78::run(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 0, $l1, 1, 3209860323);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, 0);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l4);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
