<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1586 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F495::run($t0, $t1, $t2);
F1941::run(($l0 + 216) & 0xFFFFFFFF);
if (($addr = $l0 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F349::run($t3, $t4, $t5);
F64::run(($l0 + 264) & 0xFFFFFFFF);
F64::run(($l0 + 288) & 0xFFFFFFFF);
F64::run(($l0 + 360) & 0xFFFFFFFF);
F64::run(($l0 + 384) & 0xFFFFFFFF);
F64::run(($l0 + 408) & 0xFFFFFFFF);
F64::run(($l0 + 432) & 0xFFFFFFFF);
F2813::run(($l0 + 456) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0 + 480);
F85::run($t8);
} while (false);
F766::run($l0);
F2819::run(($l0 + 504) & 0xFFFFFFFF);
F1941::run(($l0 + 528) & 0xFFFFFFFF);
}
}
