<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1520 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
if (($addr = $l1 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$l6 = 0;
$l7 = 0;
break 2;
} while (false);
if (($addr = $l1 + 3037) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
__storeF64($l5 + 24, ($t2) ? ($l2 + $l4) : $l2);
__storeI64($l5 + 16, 1);
F1104::run($l5, ($l1 + 344) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, $l3);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
