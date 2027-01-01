<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1732 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F1941::run($l0);
F2937::run(($l0 + 24) & 0xFFFFFFFF);
F2937::run(($l0 + 48) & 0xFFFFFFFF);
F2810::run(($l0 + 72) & 0xFFFFFFFF);
F2938::run(($l0 + 96) & 0xFFFFFFFF);
F2939::run(($l0 + 120) & 0xFFFFFFFF);
F2939::run(($l0 + 144) & 0xFFFFFFFF);
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F954::run($t0, $t1, $t2);
F1941::run(($l0 + 192) & 0xFFFFFFFF);
}
}
