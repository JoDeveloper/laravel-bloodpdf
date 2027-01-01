<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1798 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if (($addr = $l0 + 2648) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B10; }
if (($addr = $l0 + 2640) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = ($l4 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = (namespace\__loadI32((($l5 + 4) & 0xFFFFFFFF)));
if ((($l6 === 4294967295))) { goto B10; }
$l7 = $l6;
if ((!(($l7 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B24; }
$l6 = ($l4 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI32((($l6 + 8) & 0xFFFFFFFF))) !== 4294967295))) { goto B10; }
if ((((namespace\__loadI328U((($l6 + 26) & 0xFFFFFFFF))) !== 2))) { goto B10; }
if (($addr = $l0 + 1584) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B35; }
F880::run(($l2 + 16) & 0xFFFFFFFF, $l0, $l1);
$l3 = 0;
if ((((namespace\__loadI648U($l2 + 16)) !== 0))) { goto B9; }
B35:
if (($addr = $l0 + 4664) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === $l1))) { goto B10; }
if (($addr = $l0 + 1712) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B50; }
F881::run($l2, $l0, $l1);
$l3 = 0;
if ((((namespace\__loadI648U($l2)) !== 0))) { goto B9; }
B50:
if ((((namespace\__loadI32((($l5 + 16) & 0xFFFFFFFF))) === 0))) { goto B61; }
F720::run(($l2 + 32) & 0xFFFFFFFF, ($l0 + 2496) & 0xFFFFFFFF, $l1, 1235624);
if (($addr = $l2 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) === 0))) { goto B61; }
F1030::run(($l2 + 32) & 0xFFFFFFFF);
goto B10;
B61:
$l3 = ($l7 << (32 & 63)) | 1;
goto B9;
B24:
namespace\f48(1804388001, 19);
namespace\__trap();
B10:
$l3 = 0;
B9:
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l3;
}
}
