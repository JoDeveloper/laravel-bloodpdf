<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2812 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F337::run($l0);
F1941::run(($l0 + 824) & 0xFFFFFFFF);
F622::run(($l0 + 280) & 0xFFFFFFFF);
F622::run(($l0 + 408) & 0xFFFFFFFF);
F316::run(($l0 + 536) & 0xFFFFFFFF);
if (($addr = $l0 + 848) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 856) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 864) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F315::run($t0, $t1, $t2);
F316::run(($l0 + 664) & 0xFFFFFFFF);
if (($addr = $l0 + 872) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 880) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 888) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F327::run($t3, $t4, $t5);
}
}
