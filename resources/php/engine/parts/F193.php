<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F193 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$t0 = __loadI32($l0);
$t1 = __loadI64($l0 + 16);
$l2 = $t1;
$l3 = (int)(($l2 < -6917529027641081856));
$t2 = __loadI64($l0 + 8);
F472::run($l1, ($l3) ? $l0 : $t0, ($l3) ? ((__shru64($l2, 56)) & 31) : $t2, 1950835525);
}
}
