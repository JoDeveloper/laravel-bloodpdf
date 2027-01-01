<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F195 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F238::run(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
do {
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = \unpack('e', \pack('q', $t2))[1];
break 2;
} while (false);
F235::run(($l2 + 24) & 0xFFFFFFFF, $l0);
if (($addr = $l2 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
if (($addr = $l2 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 72, $t5);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 64, $t6);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 56, $t7);
$t8 = F2360::run(($l2 + 56) & 0xFFFFFFFF, $l1);
$l1 = $t8;
if (($addr = $l2 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return $l1;
}
}
