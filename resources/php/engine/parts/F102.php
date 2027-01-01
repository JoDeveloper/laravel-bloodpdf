<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F102 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 8);
$t2 = __loadI64($l0 + 16);
F2909::run($t0, $t1, $t2);
F64::run(($l0 + 24) & 0xFFFFFFFF);
F64::run(($l0 + 48) & 0xFFFFFFFF);
}
}
