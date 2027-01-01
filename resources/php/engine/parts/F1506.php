<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1506 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l1 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 8; } elseif ($t1 === 5) { break 9; } elseif ($t1 === 6) { break 6; } elseif ($t1 === 7) { break 7; } elseif ($t1 === 8) { break 1; } else { break 5; }
} while (false);
$l2 = 3;
do {
if (($addr = $l1 + 55) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = ($t2 === 3);
if ($t3) { break 1; }
if (($addr = $l1 + 56) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l2 = ($t4 + 1) & 0xFFFFFFFF;
} while (false);
__storeI64($l0 + 8, 0);
__storeI328($l0, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 48, 1);
__storeI328($l0 + 24, $l2);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 40, $t5);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 32, $t6);
return;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
__storeI328($l0 + 48, 0);
__storeI64($l0 + 40, 0);
$t8 = F619::run($l3);
$l3 = $t8;
__storeF64($l0 + 32, $l3);
__storeI328($l0 + 24, 1);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l3);
__storeI328($l0, 1);
return;
} while (false);
__storeI328($l0 + 48, 0);
__storeI64($l0 + 40, 0);
__storeI328($l0 + 24, 2);
__storeI64($l0 + 16, 0);
__storeI328($l0, 2);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t9;
__storeF64($l0 + 32, $l3);
__storeF64($l0 + 8, $l3);
return;
} while (false);
__storeI328($l0 + 48, 0);
__storeI328($l0 + 24, 3);
__storeI328($l0, 3);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t10;
__storeF64($l0 + 40, $l3);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t11;
__storeF64($l0 + 32, $l4);
__storeF64($l0 + 16, $l3);
__storeF64($l0 + 8, $l4);
return;
} while (false);
__storeI64($l0 + 8, 0);
__storeI328($l0, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 24, 0);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 40, 0);
__storeI328($l0 + 48, 0);
return;
} while (false);
__storeI64($l0 + 8, 0);
__storeI328($l0, 5);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 32, 0);
__storeI328($l0 + 24, 5);
__storeI64($l0 + 40, 0);
__storeI328($l0 + 48, 0);
return;
} while (false);
__storeI64($l0 + 8, 0);
__storeI328($l0, 6);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 32, 0);
__storeI328($l0 + 24, 6);
__storeI64($l0 + 40, 0);
__storeI328($l0 + 48, 0);
return;
} while (false);
__storeI64($l0 + 8, 0);
__storeI328($l0, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 48, 0);
__storeI64($l0 + 40, 0);
__storeI328($l0 + 24, 4);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 32, $t12);
return;
} while (false);
__storeI328($l0 + 48, 0);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 40, $t13);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 32, $t14);
if (($addr = $l1 + 55) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0 + 24, $t15);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, $t16);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 8, $t17);
if (($addr = $l1 + 54) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l0, $t18);
}
}
