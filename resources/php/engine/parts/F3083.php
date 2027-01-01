<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3083 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32((($l0 + 32) & 0xFFFFFFFF));
$t1 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t2 = __loadI64((($l0 + 48) & 0xFFFFFFFF));
F473::run($t0, $t1, $t2);
F3122::run(($l0 + 104) & 0xFFFFFFFF);
if (($addr = $l0 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1709::run($t3, $t4, $t5);
if (($addr = $l0 + 152) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1709::run($t6, $t7, $t8);
}
}
