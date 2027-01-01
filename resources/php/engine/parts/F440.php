<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F440 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
if (($addr = $l0 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l0 + 128);
F85::run($t2);
} while (false);
F622::run($l0);
F1941::run(($l0 + 152) & 0xFFFFFFFF);
}
}
