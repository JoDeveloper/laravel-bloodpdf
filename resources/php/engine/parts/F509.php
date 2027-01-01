<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F509 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0.0;
$l6 = 0.0;
do {
$l1 = ($l0 & 255) ? (((($l1 - $l3) - $l2) - $l5) - $l4) : $l1;
$t0 = (((int)(($l1 >= (0.0)))) === 0);
if ($t0) { break 1; }
$l6 = $l1;
$t1 = ($l1 != (0.0));
if ($t1) { break 1; }
$l6 = 0.0;
} while (false);
return $l6;
}
}
