<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3164 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F337::run($l0);
F1941::run(($l0 + 568) & 0xFFFFFFFF);
F622::run(($l0 + 280) & 0xFFFFFFFF);
F622::run(($l0 + 408) & 0xFFFFFFFF);
if (($addr = $l0 + 592) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 600) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 608) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F319::run($t0, $t1, $t2);
}
}
