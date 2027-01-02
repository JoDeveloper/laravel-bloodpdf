<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1225 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l4 = (($l3 >> 9) & 36028797018963967);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B10; }
F251::run(($l2 + 8) & 0xFFFFFFFF, 32, (($l5 === 0)) ? 64 : 512, 1528487195);
$l5 = (namespace\__loadI64($l2 + 8));
$l6 = (namespace\__loadI64($l2 + 16));
$l7 = (namespace\f69($l0, 24, 1528487195));
namespace\__storeI64($l7 + 16, $l6);
namespace\__storeI64($l7 + 8, 0);
namespace\__storeI32($l7 + 4, 0);
namespace\__storeI6432($l7, $l5);
$l5 = (namespace\__loadI64($l0 + 8));
B10:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B35; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l8 = ($l4 & 0xFFFFFFFF);
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B42; }
namespace\__store24($l2 + 24, 0, $l5, $l7);
F103::run(($l2 + 24) & 0xFFFFFFFF, $l5, $l5, 1528487195);
$l7 = (namespace\__loadI32($l2 + 24));
$l4 = (namespace\__loadI64($l2 + 32));
namespace\__store24($l0, (namespace\__loadI64($l2 + 40)), $l4, $l7);
B42:
$l7 = (F247::run(($l7 + ((($l8 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF, 32, 2263002861));
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 24, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l7, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (\is_int($v64 = $t19 + 1) ? $v64 : namespace\__add64($t19, 1));
if ((($l4 === 0))) { goto B34; }
namespace\__storeI64($l0 + 216, $l4);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
$s0 = ($l3 & 0xFFFFFFFF);
return $s0;
B35:
namespace\f48(764243597, 33);
namespace\__trap();
B34:
namespace\f45(764243597, 38);
namespace\__trap();
}
}
