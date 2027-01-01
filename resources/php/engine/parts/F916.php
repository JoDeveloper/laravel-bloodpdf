<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F916 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l2 = 0.0;
if ((($l0 <= (0.0)))) { goto B2; }
$l1 = $l1 & 65535;
if ((($l1 === 0))) { goto B2; }
$l2 = namespace\__fdiv(((namespace\__fdiv((\floor((($l0 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75)), ((float)$l1));
B2:
return $l2;
}
}
