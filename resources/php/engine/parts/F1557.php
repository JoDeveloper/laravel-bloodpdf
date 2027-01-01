<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1557 {
public static function run($l0) {
$l1 = 0.0;
$l1 = 0.0;
do {
$t0 = ($l0 <= (0.0));
if ($t0) { break 1; }
$l0 = $l0 * (1.3333333333333333);
$l1 = (($l0 < (1.0))) ? (0.75) : ((\floor(($l0 + (1.0E-6)))) * (0.75));
} while (false);
return $l1;
}
}
