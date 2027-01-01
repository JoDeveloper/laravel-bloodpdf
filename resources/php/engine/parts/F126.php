<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F126 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F2818::run($l0);
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2327::run($t0, $t1, $t2);
if (($addr = $l0 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2081::run($t3, $t4, $t5);
F448::run(($l0 + 72) & 0xFFFFFFFF);
F448::run(($l0 + 96) & 0xFFFFFFFF);
namespace\f64(($l0 + 120) & 0xFFFFFFFF);
F2815::run(($l0 + 144) & 0xFFFFFFFF);
F2821::run(($l0 + 168) & 0xFFFFFFFF);
F2819::run(($l0 + 192) & 0xFFFFFFFF);
}
}
