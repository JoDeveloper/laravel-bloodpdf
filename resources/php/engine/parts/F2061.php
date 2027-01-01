<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2061 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 8);
$t2 = __loadI64($l0 + 16);
F2047::run($t0, $t1, $t2);
do {
$t3 = __loadI64($l0 + 40);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI6432U($l0 + 24);
F85::run($t5);
} while (false);
}
}
