<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F890 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F891::run($l3, $l1, $l2);
do {
do {
if (($addr = $l3) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
do {
do {
do {
do {
if (($addr = $l3 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } else { break 4; }
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l5);
__storeI328($l0, 1);
break 5;
} while (false);
__storeF64($l0 + 16, $l4);
__storeI64($l0 + 8, 0);
__storeI328($l0, 1);
break 4;
} while (false);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l5);
__storeI328($l0, 1);
break 3;
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
