<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1992 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
do {
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l2 = (($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
F1991::run($l0, $l1, 0, $l2, 0);
} while (false);
}
}
