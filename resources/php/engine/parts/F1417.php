<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1417 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
F669::run($l0, $l1);
F99::run($l0, 32);
F669::run($l0, $l2);
F99::run($l0, 32);
F669::run($l0, $l3);
F99::run($l0, 32);
F669::run($l0, $l4);
$t0 = __loadI32($l5);
$t1 = __loadI64($l5 + 16);
$l6 = $t1;
$l7 = (int)(($l6 < -6917529027641081856));
$t2 = __loadI64($l5 + 8);
F98::run($l0, ($l7) ? $l5 : $t0, ($l7) ? ((__shru64($l6, 56)) & 31) : $t2);
}
}
