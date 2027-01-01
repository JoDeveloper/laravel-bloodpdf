<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2946 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F2947::run(($l0 + 272) & 0xFFFFFFFF);
F1905::run(($l0 + 296) & 0xFFFFFFFF);
F1905::run(($l0 + 320) & 0xFFFFFFFF);
F2907::run(($l0 + 344) & 0xFFFFFFFF);
F660::run(($l0 + 368) & 0xFFFFFFFF);
$t0 = __loadI32($l0 + 392);
$t1 = __loadI64($l0 + 400);
$t2 = __loadI64($l0 + 408);
F347::run($t0, $t1, $t2);
F1905::run(($l0 + 416) & 0xFFFFFFFF);
F319::run(($l0 + 144) & 0xFFFFFFFF);
F1905::run(($l0 + 440) & 0xFFFFFFFF);
do {
$t3 = __loadI64($l0 + 480);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI6432U($l0 + 464);
F85::run($t5);
} while (false);
do {
$t6 = __loadI64($l0 + 504);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0 + 488);
F85::run($t8);
} while (false);
$t9 = __loadI32($l0 + 512);
$t10 = __loadI64($l0 + 520);
$t11 = __loadI64($l0 + 528);
F347::run($t9, $t10, $t11);
F2249::run($l0);
}
}
