<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F901 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI648U($l1 + 16);
$t1 = __loadF64($l1);
$t2 = F900::run(__mul64(($l0 ^ $t0), 1099511628211), $t1);
$t3 = __loadF64($l1 + 8);
$t4 = F900::run($t2, $t3);
return $t4;
}
}
