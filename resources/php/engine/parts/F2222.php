<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2222 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 8);
$t2 = __loadI64($l0 + 16);
F2902::run($t0, $t1, $t2);
F64::run(($l0 + 24) & 0xFFFFFFFF);
F64::run(($l0 + 48) & 0xFFFFFFFF);
F64::run(($l0 + 72) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 96);
$t4 = __loadI64($l0 + 104);
$t5 = __loadI64($l0 + 112);
F389::run($t3, $t4, $t5);
F64::run(($l0 + 120) & 0xFFFFFFFF);
F64::run(($l0 + 144) & 0xFFFFFFFF);
F64::run(($l0 + 168) & 0xFFFFFFFF);
F64::run(($l0 + 192) & 0xFFFFFFFF);
}
}
