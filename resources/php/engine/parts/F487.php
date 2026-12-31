<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F487 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F61::run(($l0 + 1760) & 0xFFFFFFFF);
F61::run(($l0 + 1784) & 0xFFFFFFFF);
F61::run(($l0 + 1808) & 0xFFFFFFFF);
F450::run(($l0 + 1360) & 0xFFFFFFFF);
F498::run($l0);
do {
$t0 = __loadI64($l0 + 1848);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI6432U($l0 + 1832);
F70::run($t2);
} while (false);
F2506::run(($l0 + 1856) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 1880);
$t4 = __loadI64($l0 + 1888);
$t5 = __loadI64($l0 + 1896);
F439::run($t3, $t4, $t5);
F440::run(($l0 + 1632) & 0xFFFFFFFF);
}
}
