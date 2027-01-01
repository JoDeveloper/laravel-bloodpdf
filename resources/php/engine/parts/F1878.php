<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1878 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
do {
do {
do {
do {
do {
if (($addr = $l1 + 20) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
if (($addr = $l1 + 12) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t2;
$t3 = $l2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 3; }
} while (false);
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
$l1 = 4294967295;
break 4;
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 8, $t4);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0, $t5);
break 2;
} while (false);
do {
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
$t7 = (((int)(($l3 <= (0.0)))) === 0);
if ($t7) { break 1; }
__storeI64($l0 + 7, 0);
__storeI64($l0, 0);
$l1 = 4294967295;
break 3;
} while (false);
$l4 = 7;
do {
do {
do {
$t8 = ($l2 + 4294967288) & 0xFFFFFFFF;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 1; } else { break 2; }
} while (false);
$l4 = 6;
break 2;
} while (false);
$l4 = $l2;
} while (false);
__storeI3216($l0 + 13, 0);
__storeI328($l0 + 12, $l4);
__storeF64($l0, $l3);
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 8, $t9);
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t10;
} while (false);
__storeI32($l0 + 16, $l1);
}
}
