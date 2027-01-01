<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2168 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F2162::run($l0);
$t0 = __loadI32($l0 + 256);
$t1 = __loadI64($l0 + 264);
$t2 = __loadI64($l0 + 272);
F1352::run($t0, $t1, $t2);
F624::run(($l0 + 128) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 280);
$t4 = __loadI64($l0 + 288);
$t5 = __loadI64($l0 + 296);
F2166::run($t3, $t4, $t5);
F1905::run(($l0 + 304) & 0xFFFFFFFF);
}
}
