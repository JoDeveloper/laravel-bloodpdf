<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F474 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0 + 384);
$t1 = __loadI64($l0 + 392);
$t2 = __loadI64($l0 + 400);
F2377::run($t0, $t1, $t2);
$t3 = __loadI32($l0 + 408);
$t4 = __loadI64($l0 + 416);
$t5 = __loadI64($l0 + 424);
F1887::run($t3, $t4, $t5);
F440::run($l0);
F440::run(($l0 + 128) & 0xFFFFFFFF);
F440::run(($l0 + 256) & 0xFFFFFFFF);
F1276::run(($l0 + 432) & 0xFFFFFFFF);
}
}
