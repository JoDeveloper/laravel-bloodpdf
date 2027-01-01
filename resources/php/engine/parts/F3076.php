<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3076 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F64::run($l0);
F64::run(($l0 + 24) & 0xFFFFFFFF);
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t0, $t1, $t2);
F64::run(($l0 + 72) & 0xFFFFFFFF);
F64::run(($l0 + 96) & 0xFFFFFFFF);
}
}
