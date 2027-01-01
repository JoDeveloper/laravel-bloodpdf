<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2797 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F64::run(($l0 + 40) & 0xFFFFFFFF);
F64::run(($l0 + 64) & 0xFFFFFFFF);
F721::run(($l0 + 88) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l0 + 112);
F85::run($t2);
} while (false);
F2809::run(($l0 + 136) & 0xFFFFFFFF);
F64::run(($l0 + 160) & 0xFFFFFFFF);
}
}
