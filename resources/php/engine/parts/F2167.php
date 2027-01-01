<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2167 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI64($l0 + 8);
$t1 = !__ltu64((__add64($l1, 1)), $t0);
if ($t1) { break 1; }
F1800::run($l0);
return;
} while (false);
F455::run($l0, $l1);
}
}
