<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1774 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 16);
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
$t2 = __loadI64($l1 + 8);
F98::run($l0, ($l5) ? $l1 : $t0, ($l5) ? ((__shru64($l4, 56)) & 31) : $t2);
F666::run($l0, $l2);
F99::run($l0, 32);
F1775::run($l0, $l3);
}
}
