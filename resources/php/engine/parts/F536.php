<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F536 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 0;
$l6 = 1097744;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
$l4 = 0;
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((((\ord($__bloodpdfEngineM[$addr])) + 4294967292) & 0xFFFFFFFF) & 255) < 254))) { goto B11; }
$l7 = 0;
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l8 === 0))) { goto B10; }
$l9 = $l8;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l7 = (\is_int($v64 = $l9 + $l2) ? $v64 : namespace\__add64($l9, $l2));
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (int)(($l4 < -6917529027641081856));
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t9;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B30; }
$l4 = 0;
$l5 = 0;
$l6 = 1097744;
goto B11;
B30:
if (($addr = $l1 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l5) ? (($l1 + 192) & 0xFFFFFFFF) : $t11;
$l1 = ($l5 + $l2) & 0xFFFFFFFF;
$t12 = namespace\__loadI328S($l1);
if (((($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) <= namespace\__s32(4294967231)))) { goto B51; }
if ((($l7 === $l4))) { goto B59; }
$t15 = namespace\__loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= namespace\__s32(4294967231)))) { goto B50; }
B59:
F701::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l9, 4102055633);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
goto B10;
B51:
namespace\f52(2051027816, 54);
namespace\__trap();
B50:
namespace\f52(2051027816, 54);
namespace\__trap();
B11:
$l7 = 0;
B10:
namespace\__storeI32($l0, $l6);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
