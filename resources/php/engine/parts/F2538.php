<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2538 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
if (($addr = $l0 + 280) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l8 = (F2534::run($l0));
$l9 = (namespace\f74(($l0 + 272) & 0xFFFFFFFF, 28, 3307835485));
namespace\__storeI328($l9 + 27, $l3 & 1);
namespace\__storeI328($l9 + 26, $l1);
namespace\__storeI3216($l9 + 24, $l2);
namespace\__storeI32($l9 + 20, 0);
namespace\__storeI32($l9 + 16, $l5);
namespace\__storeI32($l9 + 12, $l4);
namespace\__storeI64($l9 + 4, -1);
namespace\__storeI32($l9, $l8);
namespace\__storeI32((namespace\f74(($l0 + 296) & 0xFFFFFFFF, 4, 3307835485)), 4294967295);
if (($addr = $l0 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $l8;
if ((!(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B28; }
if (($addr = $l0 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (namespace\__loadI32((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f74(($l0 + 320) & 0xFFFFFFFF, 4, 3307835485)), $l9);
if ((($l9 === 4294967295))) { goto B41; }
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l10 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B26; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B52; }
namespace\__store24($l6 + 8, 0, $l10, $l3);
F665::run(($l6 + 8) & 0xFFFFFFFF, $l10, $l10, 3307835485);
$l3 = (namespace\__loadI32($l6 + 8));
$l10 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l6 + 24)), $l10, $l3);
B52:
namespace\__storeI32((((($l3 + ((($l9 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), $l7);
goto B40;
B41:
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B27; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B83; }
namespace\__store24($l6 + 8, 0, $l11, $l9);
F665::run(($l6 + 8) & 0xFFFFFFFF, $l11, $l11, 3307835485);
$l9 = (namespace\__loadI32($l6 + 8));
$l10 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l0 + 272, (namespace\__loadI64($l6 + 24)), $l10, $l9);
B83:
namespace\__storeI32((((($l9 + ((($l8 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF), $l7);
B40:
if (($addr = $l0 + 296) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B108; }
$l10 = (namespace\__loadI64($l0 + 304));
namespace\__store24($l6 + 8, 0, $l10, $l9);
F527::run(($l6 + 8) & 0xFFFFFFFF, $l10, $l10, 3307835485);
$l9 = (namespace\__loadI32($l6 + 8));
$l10 = (namespace\__loadI64($l6 + 16));
namespace\__store24($l0 + 296, (namespace\__loadI64($l6 + 24)), $l10, $l9);
B108:
namespace\__storeI32((($l9 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
B28:
namespace\f48(1653917742, 29);
namespace\__trap();
B27:
namespace\f48(1653917742, 42);
namespace\__trap();
B26:
namespace\f48(1653917742, 49);
namespace\__trap();
}
}
