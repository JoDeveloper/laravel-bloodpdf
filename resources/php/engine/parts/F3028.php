<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3028 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$t0 = __loadI32($l0);
$l1 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$t2 = ($t1 !== 0);
if ($t2) { break 1; }
$t3 = __loadI32((($l1 + 32) & 0xFFFFFFFF));
$t4 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$t5 = __loadI64((($l1 + 48) & 0xFFFFFFFF));
F476::run($t3, $t4, $t5);
} while (false);
F85::run($l1);
}
}
