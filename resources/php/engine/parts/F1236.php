<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1236 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadF64($l0);
$t1 = __loadF64($l0 + 8);
$t2 = F1169::run($t0, $t1);
$t3 = __loadF64($l0 + 16);
$t4 = __loadF64($l0 + 24);
$t5 = F1169::run($t3, $t4);
return ($t2 + $t5) * (0.5);
}
}
