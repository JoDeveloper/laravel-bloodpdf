<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F438 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 272) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F390::run($t0, $t1, $t2);
F2300::run($l0);
F622::run(($l0 + 128) & 0xFFFFFFFF);
F1941::run(($l0 + 280) & 0xFFFFFFFF);
}
}
