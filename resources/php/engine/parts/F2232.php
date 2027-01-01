<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2232 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
$l5 = 1097744;
$l6 = (namespace\__loadI64((($l1 + 104) & 0xFFFFFFFF)));
if (((((int)(($l6 === 0))) === 0))) { goto B11; }
$l7 = 0;
goto B10;
B11:
$l7 = 0;
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B10; }
if (($addr = $l1 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1159::run(($l3 + 36) & 0xFFFFFFFF, $t4, $l6, ($l2 & 0xFFFFFFFF));
$l7 = 0;
if (($addr = $l3 + 36) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B10; }
$l7 = 0;
$l2 = 0;
$l6 = (namespace\__loadI6416U($l3 + 44));
if (($addr = $l3 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((namespace\__ltu64($l9, ((\is_int($v64 = $l6 + $l8) ? $v64 : namespace\__add64($l6, $l8)))))) { goto B9; }
if (($addr = $l1 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F698::run(($l3 + 8) & 0xFFFFFFFF, (((($l9 === 0)) ? 1299072 : $t11) + $l8) & 0xFFFFFFFF, $l6);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
goto B9;
B10:
$l2 = 0;
B9:
namespace\__storeI32($l0, $l5);
namespace\__storeI32($l0 + 4, $l4);
namespace\__storeI64($l0 + 8, $l7);
namespace\__storeI64($l0 + 16, $l2);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
