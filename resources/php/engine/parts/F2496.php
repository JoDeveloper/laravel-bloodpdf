<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2496 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l7 = ($l0 + 688) & 0xFFFFFFFF;
$t0 = __loadI64($l0 + 832);
F2236::run($l7, $t0, ($l0 + 712) & 0xFFFFFFFF, $l1);
F98::run($l7, 1093534, 3);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
F214::run($l7, $l2, $l3);
F99::run($l7, 32);
} while (false);
$l0 = $l6 & 1;
F98::run($l7, ($l0) ? 1092322 : 1092355, ($l0) ? 29 : 8);
F665::run($l7, $l5);
F98::run($l7, 1094067, 11);
F214::run($l7, $l4, $l5);
F98::run($l7, 1094092, 18);
}
}
