<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1828 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B1; }
$t2 = namespace\__loadI32((($l0 + 40) & 0xFFFFFFFF));
$t3 = namespace\__loadI64((($l0 + 48) & 0xFFFFFFFF));
$t4 = namespace\__loadI64((($l0 + 56) & 0xFFFFFFFF));
namespace\f538($t2, $t3, $t4);
F3125::run(($l0 + 120) & 0xFFFFFFFF);
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1707::run($t5, $t6, $t7);
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1707::run($t8, $t9, $t10);
B1:
}
}
