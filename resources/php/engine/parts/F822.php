<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F822 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t2;
if (((($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B11; }
if ((!(($l4 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B20; }
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t5 = namespace\__loadI64((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$t6 = namespace\__loadI64($l0);
namespace\f20($l1, ($l4 ^ $t5) ^ -6884282663029611473, 0, $t6 ^ -6884282663029611473, 0);
$t7 = namespace\__loadI64($l1 + 8);
$t8 = namespace\__loadI64($l1);
$l4 = $t7 ^ $t8;
goto B10;
B20:
$l4 = (F869::run($l0));
goto B10;
B11:
if ((((3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B36; }
if (((((int)(($l4 === 0))) === 0))) { goto B39; }
$l4 = 0;
goto B10;
B39:
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t12 = namespace\__loadI648U((($l0 + ((((($l4 >> 1) & 9223372036854775807)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t13 = namespace\__loadI648U($l0);
$t14 = namespace\__loadI648U((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$l4 = ((($t12 << (8 & 63)) | $t13) | ($t14 << (16 & 63))) | ($l4 << (24 & 63));
goto B10;
B36:
$l0 = (($l3 < -6917529027641081856)) ? $l0 : $l2;
$t15 = namespace\__loadI6432U($l0);
$t16 = namespace\__loadI6432U((((($l0 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t17 = (\is_int($v64 = $l4 + $t15) ? $v64 : namespace\__add64($l4, $t15));
$l4 = $t16;
$l4 = ((\is_int($v64 = $t17 + $l4) ? $v64 : namespace\__add64($t17, $l4))) ^ ($l4 << (32 & 63));
B10:
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
}
}
