<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2879 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t0, $t1, $t2);
F1024::run(($l0 + 32) & 0xFFFFFFFF);
}
}
