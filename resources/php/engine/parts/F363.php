<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F363 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 640) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 648) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 656) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F250::run($t0, $t1, $t2);
F64::run(($l0 + 664) & 0xFFFFFFFF);
if (($addr = $l0 + 688) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 704) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F251::run($t3, $t4, $t5);
F64::run(($l0 + 712) & 0xFFFFFFFF);
F64::run(($l0 + 736) & 0xFFFFFFFF);
F1678::run($l0);
F64::run(($l0 + 760) & 0xFFFFFFFF);
}
}
