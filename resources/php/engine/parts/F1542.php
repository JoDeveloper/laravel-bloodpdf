<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1542 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0 + 192);
$t1 = __loadI64($l0 + 200);
$t2 = __loadI64($l0 + 208);
F498::run($t0, $t1, $t2);
F1909::run(($l0 + 216) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 240);
$t4 = __loadI64($l0 + 248);
$t5 = __loadI64($l0 + 256);
F352::run($t3, $t4, $t5);
F64::run(($l0 + 264) & 0xFFFFFFFF);
F64::run(($l0 + 288) & 0xFFFFFFFF);
F64::run(($l0 + 360) & 0xFFFFFFFF);
F64::run(($l0 + 384) & 0xFFFFFFFF);
F64::run(($l0 + 408) & 0xFFFFFFFF);
F64::run(($l0 + 432) & 0xFFFFFFFF);
F2810::run(($l0 + 456) & 0xFFFFFFFF);
do {
$t6 = __loadI64($l0 + 496);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0 + 480);
F85::run($t8);
} while (false);
F707::run($l0);
F2816::run(($l0 + 504) & 0xFFFFFFFF);
F1909::run(($l0 + 528) & 0xFFFFFFFF);
}
}
