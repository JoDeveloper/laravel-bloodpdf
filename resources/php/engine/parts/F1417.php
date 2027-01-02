<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1417 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((!(($l2 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B14; }
if ((($l2 === 0))) { goto B12; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l6 = (\is_int($v64 = $l5 + $l2) ? $v64 : namespace\__add64($l5, $l2));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
$l8 = $l7 << (1 & 63);
namespace\f73($l3, $l4, $l5, $l7, $l5, (($l7 === 0)) ? $l6 : (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l8), 1, 1947486837);
$l4 = (namespace\__loadI32($l3));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 16)));
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l0, $l4);
B22:
namespace\__storeI64($l0 + 8, $l6);
$l0 = ($l4 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l4 = ($l2 & 0xFFFFFFFF);
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B13; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t10 = namespace\__loadI64((($l1 + $l4) & 0xFFFFFFFF));
namespace\__storeI64((($l0 + $l4) & 0xFFFFFFFF), $t10);
goto B12;
B14:
$l4 = (namespace\__loadI32($l0));
$l6 = (namespace\__loadI64($l0 + 8));
$l5 = (\is_int($v64 = $l6 + $l2) ? $v64 : namespace\__add64($l6, $l2));
$l7 = (namespace\__loadI64($l0 + 16));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B56; }
$l8 = $l7 << (1 & 63);
namespace\f73(($l3 + 24) & 0xFFFFFFFF, $l4, $l6, $l7, $l6, (($l7 === 0)) ? $l5 : (((($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN))) ? $l5 : $l8), 1, 1947486837);
$l4 = (namespace\__loadI32($l3 + 24));
$l7 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l0 + 16, $l7);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l0, $l4);
B56:
namespace\__storeI64($l0 + 8, $l5);
if ((namespace\__ltu64(4294967295, ($l5 | $l6)))) { goto B11; }
if (((($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B11; }
if ((namespace\__ltu64(((\is_int($v64 = $l7 - $l2) ? $v64 : namespace\__sub64($l7, $l2))), $l6))) { goto B11; }
$l0 = ($l2 & 0xFFFFFFFF);
if ((($l0 === 0))) { goto B12; }
namespace\__copy($__bloodpdfEngineM, ($l4 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l1, $l0);
goto B12;
B13:
if (((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B87; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$t23 = namespace\__loadI32((($l1 + $l4) & 0xFFFFFFFF));
namespace\__storeI32((($l0 + $l4) & 0xFFFFFFFF), $t23);
goto B12;
B87:
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l9 = (namespace\__loadI328U((($l1 + $l4) & 0xFFFFFFFF)));
$l10 = (namespace\__loadI328U($l1));
if ((($l2 !== 3))) { goto B103; }
namespace\__storeI328($l0, $l10);
$t27 = namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF));
namespace\__storeI328((($l0 + 1) & 0xFFFFFFFF), $t27);
namespace\__storeI328((($l0 + $l4) & 0xFFFFFFFF), $l9);
goto B12;
B103:
namespace\__storeI328($l0, $l10);
namespace\__storeI328((($l0 + $l4) & 0xFFFFFFFF), $l9);
B12:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return;
B11:
namespace\f48(973743418, 55);
namespace\__trap();
}
}
