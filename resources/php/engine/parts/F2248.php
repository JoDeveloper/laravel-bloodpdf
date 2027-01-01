<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2248 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F64::run(($l0 + 1880) & 0xFFFFFFFF);
F64::run(($l0 + 1904) & 0xFFFFFFFF);
F64::run(($l0 + 1928) & 0xFFFFFFFF);
F337::run(($l0 + 1472) & 0xFFFFFFFF);
F338::run($l0);
do {
if (($addr = $l0 + 1968) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l0 + 1952);
F85::run($t2);
} while (false);
F2929::run(($l0 + 1976) & 0xFFFFFFFF);
if (($addr = $l0 + 2000) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 2016) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F315::run($t3, $t4, $t5);
F316::run(($l0 + 1752) & 0xFFFFFFFF);
}
}
