<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1340 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = $l2;
if ((($l2 <= (0.0)))) { goto B1; }
$l4 = (namespace\__fdiv((\floor((($l2 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B1:
$t1 = F916::run($l2, $l3);
return ($l0 * $t1) + ((namespace\__fdiv($l1, (1000.0))) * $l4);
}
}
