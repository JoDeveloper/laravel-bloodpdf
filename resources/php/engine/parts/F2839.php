<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2839 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l2 = (\is_int($v64 = $l4 + $l2) ? $v64 : namespace\__add64($l4, $l2));
if ((($l2 === 0))) { goto B7; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (((($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B14; }
namespace\__storeI64($l1 + 8, $l2);
goto B7;
B14:
$t4 = namespace\__loadI32($l1);
$l6 = $l5 << (1 & 63);
namespace\f73(($l3 + 8) & 0xFFFFFFFF, $t4, $l4, $l5, $l4, (($l5 < 1)) ? $l2 : (((($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l6), 1, 2244765095);
$l5 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l3 + 24)));
namespace\__storeI64($l1 + 8, $l2);
namespace\__storeI32($l1 + 4, 0);
namespace\__storeI6432($l1, $l5);
B7:
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
