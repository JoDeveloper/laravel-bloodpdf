<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F126 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F2803::run($l0);
$t0 = __loadI32($l0 + 24);
$t1 = __loadI64($l0 + 32);
$t2 = __loadI64($l0 + 40);
F2314::run($t0, $t1, $t2);
$t3 = __loadI32($l0 + 48);
$t4 = __loadI64($l0 + 56);
$t5 = __loadI64($l0 + 64);
F2040::run($t3, $t4, $t5);
F660::run(($l0 + 72) & 0xFFFFFFFF);
F660::run(($l0 + 96) & 0xFFFFFFFF);
F64::run(($l0 + 120) & 0xFFFFFFFF);
F2800::run(($l0 + 144) & 0xFFFFFFFF);
F2806::run(($l0 + 168) & 0xFFFFFFFF);
F2804::run(($l0 + 192) & 0xFFFFFFFF);
}
}
