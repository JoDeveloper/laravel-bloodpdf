<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1023 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 24) & 0xFFFFFFFF, $l0);
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
__storeI64($l2 + 64, $l3);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 56, $t1);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 48, $t2);
F670::run($l2, ($l2 + 48) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
__storeI64($l2 + 88, $l4);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 80, $t4);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 72, $t5);
do {
$t6 = ($l3 < 1);
if ($t6) { break 1; }
F64::run(($l2 + 48) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
do {
do {
$t7 = F63::run(1219808, ($l2 + 72) & 0xFFFFFFFF);
$t8 = $t7;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 4; } elseif ($t8 === 3) { break 5; } else { break 1; }
} while (false);
$t9 = F1027::run(($l2 + 72) & 0xFFFFFFFF);
$l3 = $t9;
do {
$t10 = ($l4 < 1);
if ($t10) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$t11 = (($l3 & 255) !== 1);
if ($t11) { break 5; }
$l1 = 100;
$l0 = (((($l3 >> 32) & 4294967295)) & 0xFFFFFFFF);
$t12 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < __s32(100));
if ($t12) { break 5; }
$l1 = (((3869765533695 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? 900 : $l0;
break 5;
} while (false);
$l1 = 400;
$t13 = ($l4 < 1);
if ($t13) { break 4; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 4;
} while (false);
$l1 = 700;
$t14 = ($l4 < 1);
if ($t14) { break 3; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t15 = ($l4 < 1);
if ($t15) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$l1 = $l1 & 65535;
$l1 = (($l1 < 350)) ? 400 : ((($l1 < 550)) ? 700 : 900);
break 2;
} while (false);
do {
$t16 = ($l4 < 1);
if ($t16) { break 1; }
F64::run(($l2 + 72) & 0xFFFFFFFF);
} while (false);
$l1 = $l1 & 65535;
$l1 = (($l1 < 550)) ? 100 : ((($l1 < 750)) ? 400 : 700);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return $l1;
}
}
