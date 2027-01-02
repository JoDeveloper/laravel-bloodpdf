<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2408 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 > 255))) { goto B13; }
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = 0;
$l7 = ($l2 + 216) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l1))) { goto B13; }
$l3 = ($l0 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI6416U($l3 + 104));
if ((($l8 === 0))) { goto B23; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l10 = (namespace\__loadI6432U($l3 + 100));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B23; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B38; }
F1224::run(($l4 + 32) & 0xFFFFFFFF, $l2, $l10);
if (($addr = $l4 + 62) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F137::run(($l4 + 12) & 0xFFFFFFFF, $l2, $t8);
if (($addr = $l4 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((\ord($__bloodpdfEngineM[$addr])) & 16) === 0))) { goto B38; }
$l11 = 1;
goto B12;
B38:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
continue 1;
}
B23:
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l10 = (namespace\__loadI64((($l3 + 40) & 0xFFFFFFFF)));
if ((($l10 === 0))) { continue 1; }
$l11 = 1;
if (($addr = $l3 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((F2408::run((\unpack('V', $__bloodpdfEngineM, $addr)[1]), $l10, $l2, $l5)) & 1)) { goto B12; }
continue 1;
}
B13:
$l11 = 0;
B12:
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l11;
}
}
