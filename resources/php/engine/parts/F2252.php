<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2252 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2935::run($t0, $t1, $t2);
F64::run(($l0 + 24) & 0xFFFFFFFF);
F64::run(($l0 + 48) & 0xFFFFFFFF);
F64::run(($l0 + 72) & 0xFFFFFFFF);
if (($addr = $l0 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F386::run($t3, $t4, $t5);
F64::run(($l0 + 120) & 0xFFFFFFFF);
F64::run(($l0 + 144) & 0xFFFFFFFF);
F64::run(($l0 + 168) & 0xFFFFFFFF);
F64::run(($l0 + 192) & 0xFFFFFFFF);
}
}
