<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2553 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 === 0))) { goto B13; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t2;
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B12; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 - $l3) ? $v64 : namespace\__sub64($l6, $l3))), $l2))) { goto B12; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l8 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l6 = (\is_int($v64 = $l8 + $l3) ? $v64 : namespace\__add64($l8, $l3));
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l9 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B29; }
$l10 = $l9 << (1 & 63);
namespace\f78($l4, $l7, $l8, $l9, $l8, (($l9 < 1)) ? $l6 : (((($l10 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l10), 1, 540636657);
$l7 = (namespace\__loadI32($l4));
$l9 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l0 + 16, $l9);
namespace\__storeI32($l0 + 4, 0);
namespace\__storeI32($l0, $l7);
B29:
namespace\__storeI64($l0 + 8, $l6);
if ((namespace\__ltu64(4294967295, (((($l2 | ((\is_int($v64 = $l3 + $l2) ? $v64 : namespace\__add64($l3, $l2)))) | $l3) | $l8) | $l6)))) { goto B11; }
if (((($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B11; }
$l10 = (($l9 === 0)) ? $l6 : $l9;
if (((($l10 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
if ((namespace\__ltu64(((\is_int($v64 = $l10 - $l3) ? $v64 : namespace\__sub64($l10, $l3))), $l8))) { goto B11; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l9 !== 0))) { goto B62; }
namespace\__store24($l4 + 24, 0, $l6, $l7);
F1955::run(($l4 + 24) & 0xFFFFFFFF, $l6, $l6, 540636657);
$l7 = (namespace\__loadI32($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 32));
namespace\__store24($l0, (namespace\__loadI64($l4 + 40)), $l6, $l7);
B62:
$l0 = ($l3 & 0xFFFFFFFF);
if ((($l0 === 0))) { goto B13; }
namespace\__copy($__bloodpdfEngineM, ($l7 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF, (((($l5 < -6917529027641081856)) ? $l1 : $l11) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l0);
B13:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
B12:
namespace\f48(270318328, 43);
namespace\__trap();
B11:
namespace\f48(270318328, 35);
namespace\__trap();
}
}
