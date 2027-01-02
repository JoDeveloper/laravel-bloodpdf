<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1700 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l5 = (\is_int($v64 = $l4 + 8) ? $v64 : namespace\__add64($l4, 8));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B12; }
$l7 = $l6 << (1 & 63);
namespace\f73(($l2 + 8) & 0xFFFFFFFF, $l3, $l4, $l6, $l4, (($l6 === 0)) ? $l5 : (((($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l7), 1, 3483200809);
$l3 = (namespace\__loadI32($l2 + 8));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 24)));
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l0, $l3);
B12:
namespace\__storeI64($l0 + 8, $l5);
namespace\__storeI64((($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
