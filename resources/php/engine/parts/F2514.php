<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2514 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 16);
$l3 = $t1;
$l4 = (int)(($l3 < -6917529027641081856));
$t2 = __loadI64($l1 + 8);
F98::run($l0, ($l4) ? $l1 : $t0, ($l4) ? ((__shru64($l3, 56)) & 31) : $t2);
F1978::run($l0, $l2);
}
}
