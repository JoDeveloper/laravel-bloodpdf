<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2300 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F1941::run(($l0 + 80) & 0xFFFFFFFF);
if (($addr = $l0 + 104) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F3247::run($t0, $t1, $t2);
F2933::run($l0);
}
}
