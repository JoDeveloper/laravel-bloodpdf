<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2105 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
if (($addr = $l1 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$t4 = (((int)(($l4 > $l5))) === 0);
if ($t4) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
$t6 = (((int)(($l6 > (0.0)))) === 0);
if ($t6) { break 1; }
__storeF64($l3 + 24, $l6);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l3 + 8, $t7);
__storeF64($l3, $l5);
__storeF64($l3 + 16, $l4 - $l5);
F2102::run($l0, $l3, ($l1 + 32) & 0xFFFFFFFF, $l2);
} while (false);
__storeI328($l1 + 36, 0);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
