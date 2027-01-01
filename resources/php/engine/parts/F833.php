<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F833 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t2;
$t3 = (($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
do {
$t4 = !(($l4 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t5 = __loadI64((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F20::run($l1, ($l4 ^ $t5) ^ -6884282663029611473, 0, $t6 ^ -6884282663029611473, 0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7 ^ $t8;
break 3;
} while (false);
$t9 = F871::run($l0);
$l4 = $t9;
break 2;
} while (false);
do {
$t10 = ((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
do {
$t11 = (((int)(($l4 === 0))) === 0);
if ($t11) { break 1; }
$l4 = 0;
break 3;
} while (false);
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t12 = __loadI648U((($l0 + ((((($l4 >> 1) & 9223372036854775807)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t13 = __loadI648U($l0);
$t14 = __loadI648U((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l4 = ((($t12 << (8 & 63)) | $t13) | ($t14 << (16 & 63))) | ($l4 << (24 & 63));
break 2;
} while (false);
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t15 = __loadI6432U($l0);
$t16 = __loadI6432U((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t17 = (\is_int($v64 = $l4 + $t15) ? $v64 : __add64($l4, $t15));
$l4 = $t16;
$l4 = ((\is_int($v64 = $t17 + $l4) ? $v64 : __add64($t17, $l4))) ^ ($l4 << (32 & 63));
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
}
}
