<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F623 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((($l5 === 0))) { goto B11; }
namespace\f78(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 112, $l5, 0, 1787710321);
if (($addr = $l2 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
B11:
namespace\__store24($l2 + 136, $l4, 0, $l3);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l4 = $l5;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l7 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
$l1 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B37; }
namespace\__copy($__bloodpdfEngineM, ($l2 + 32) & 0xFFFFFFFF, $l1, 104);
if ((($l6 !== 0))) { goto B43; }
F310::run(($l2 + 32) & 0xFFFFFFFF);
B43:
$l3 = (namespace\f255(($l2 + 136) & 0xFFFFFFFF, 112, 1787710321));
namespace\__storeI328($l3, 1);
namespace\__copy($__bloodpdfEngineM, ($l3 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 104);
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
namespace\__storeI64($l2 + 144, (\is_int($v64 = $t9 + 1) ? $v64 : namespace\__add64($t9, 1)));
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
B37:
$l4 = (namespace\__loadI64(0 + 1299160));
$l8 = $l4 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l8 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1)))) | ($l4 & -4294967296));
namespace\f154($l7, ($l7) ? ((($l6 === 0)) ? $l5 : 0) : $l5, $l6);
namespace\__storeI6432(0 + 1299160, $l4);
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l2 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
