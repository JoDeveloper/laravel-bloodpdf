<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1727 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 112, 16384);
__storeI32($l6 + 120, 1024);
F1728::run(($l6 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, 0, ($l6 + 112) & 0xFFFFFFFF);
$l2 = ($l6 + 56) & 0xFFFFFFFF;
do {
if (($addr = $l6 + 104) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
if (($addr = $l6 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l6 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1729::run($t2, $t3, $t4);
F1730::run($l6, $l3, $l4, 1223824, 1223896, $l5, 0);
__storeI328($l6 + 48, 0);
$l2 = $l6;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l2, 56);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
}
}
