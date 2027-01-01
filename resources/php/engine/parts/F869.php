<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F869 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (((($l2 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = 0;
$l1 = 0;
$l2 = 1097744;
$l5 = 0;
goto B6;
B7:
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (namespace\__loadI3216U((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B19; }
if (($addr = $l1 + 216) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l3 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l3 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l3 + 24, $l5);
if ((($l5 > 0))) { goto B41; }
if ((($l5 !== -5764607523034234880))) { goto B18; }
B41:
namespace\f73(($l3 + 8) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 24));
goto B18;
B19:
$l5 = 0;
namespace\__storeI64($l3 + 12, 0);
namespace\__storeI32($l3 + 8, 1097744);
namespace\__storeI64($l3 + 20, 0);
namespace\__storeI32($l3 + 28, 0);
B18:
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
B6:
namespace\__storeI32($l0, $l2);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l4);
namespace\__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
