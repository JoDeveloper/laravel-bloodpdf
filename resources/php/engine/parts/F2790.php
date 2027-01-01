<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2790 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F64::run(($l0 + 40) & 0xFFFFFFFF);
F64::run(($l0 + 64) & 0xFFFFFFFF);
F660::run(($l0 + 88) & 0xFFFFFFFF);
do {
$t0 = __loadI64($l0 + 128);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l0 + 112);
F85::run($t2);
} while (false);
F2802::run(($l0 + 136) & 0xFFFFFFFF);
F64::run(($l0 + 160) & 0xFFFFFFFF);
}
}
