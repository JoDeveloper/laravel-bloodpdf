<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2546 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 8);
$t2 = __loadI64($l0 + 16);
F2092::run($t0, $t1, $t2);
$t3 = __loadI32($l0 + 24);
$t4 = __loadI64($l0 + 32);
$t5 = __loadI64($l0 + 40);
F2522::run($t3, $t4, $t5);
F2256::run(($l0 + 48) & 0xFFFFFFFF);
F1276::run(($l0 + 72) & 0xFFFFFFFF);
F1276::run(($l0 + 96) & 0xFFFFFFFF);
}
}
