<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1722 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0 + 384);
$t1 = __loadI64($l0 + 392);
$t2 = __loadI64($l0 + 400);
F2962::run($t0, $t1, $t2);
$t3 = __loadI32($l0 + 408);
$t4 = __loadI64($l0 + 416);
$t5 = __loadI64($l0 + 424);
F2516::run($t3, $t4, $t5);
F319::run($l0);
F319::run(($l0 + 128) & 0xFFFFFFFF);
F319::run(($l0 + 256) & 0xFFFFFFFF);
F1909::run(($l0 + 432) & 0xFFFFFFFF);
}
}
