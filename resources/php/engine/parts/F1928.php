<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1928 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
do {
do {
$t0 = ($l1 < (0.0));
if ($t0) { break 1; }
$l3 = 0;
$t1 = (((int)(((\abs(($l1 - $l0))) < (0.001)))) === 0);
if ($t1) { break 2; }
} while (false);
$l3 = ((int)(($l0 <= (0.0)))) | ((int)(($l0 >= $l2)));
} while (false);
return $l3;
}
}
