<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2228 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 1097352;
do {
do {
do {
$t0 = __loadI64((($l1 + 104) & 0xFFFFFFFF));
$l6 = $t0;
$t1 = (((int)(($l6 === 0))) === 0);
if ($t1) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = !(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1160::run(($l3 + 36) & 0xFFFFFFFF, $t4, $l6, ($l2 & 0xFFFFFFFF));
$l7 = 0;
if (($addr = $l3 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
$l7 = 0;
$l2 = 0;
$t7 = __loadI6416U($l3 + 44);
$l6 = $t7;
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t9;
$t10 = __ltu64($l9, ((\is_int($v64 = $l6 + $l8) ? $v64 : __add64($l6, $l8))));
if ($t10) { break 2; }
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F639::run(($l3 + 8) & 0xFFFFFFFF, (((($l9 === 0)) ? 1298688 : $t11) + $l8) & 0xFFFFFFFF, $l6);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t12;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t15;
break 2;
} while (false);
$l2 = 0;
} while (false);
__storeI32($l0, $l5);
__storeI32($l0 + 4, $l4);
__storeI64($l0 + 8, $l7);
__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
