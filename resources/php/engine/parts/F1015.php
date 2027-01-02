<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1015 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = 0;
if ((($l3 === 4294967295))) { goto B11; }
if (($addr = $l1 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l2 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B11; }
if (($addr = $l1 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = ((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l2 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) !== 1))) { goto B11; }
if (($addr = $l2 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 === 0))) { goto B11; }
$l6 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l2 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l2 = (($l7 * 12) & 0xFFFFFFFF);
$l8 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l9 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B11; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (($addr = $l1 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!(($l8 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B11; }
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (($addr = $l1 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l5 = ($l7 + $l2) & 0xFFFFFFFF;
$l10 = ($l2 + 12) & 0xFFFFFFFF;
$l2 = $l10;
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== $l3))) { continue 1; }
break;
}
$l2 = ((($l7 + $l10) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l8 = (namespace\__loadI6432U($l2 + 4));
$t16 = namespace\__loadI6432U($l2 + 8);
$l11 = (\is_int($v64 = $l8 + $t16) ? $v64 : namespace\__add64($l8, $t16));
if (($addr = $l1 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l1 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((namespace\__ltu64(((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t18), $l11))) { goto B60; }
namespace\__storeI64($l0 + 16, $l11);
namespace\__storeI64($l0 + 8, $l8);
goto B59;
B60:
namespace\__storeI64($l6 + 8, 0);
namespace\__storeI64($l6, 0);
B59:
$l4 = 1;
B11:
namespace\__storeI328($l0, $l4);
}
}
