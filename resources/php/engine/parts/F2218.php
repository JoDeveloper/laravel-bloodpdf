<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2218 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F64::run(($l0 + 1880) & 0xFFFFFFFF);
F64::run(($l0 + 1904) & 0xFFFFFFFF);
F64::run(($l0 + 1928) & 0xFFFFFFFF);
F340::run(($l0 + 1472) & 0xFFFFFFFF);
F341::run($l0);
do {
$t0 = __loadI64($l0 + 1968);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l0 + 1952);
F85::run($t2);
} while (false);
F2903::run(($l0 + 1976) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 2000);
$t4 = __loadI64($l0 + 2008);
$t5 = __loadI64($l0 + 2016);
F318::run($t3, $t4, $t5);
F319::run(($l0 + 1752) & 0xFFFFFFFF);
}
}
