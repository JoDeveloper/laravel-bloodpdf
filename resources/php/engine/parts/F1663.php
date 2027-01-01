<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1663 {
public static function run($l0) {
$l1 = 0.0;
do {
$l1 = \abs($l0);
$t0 = (((int)(($l1 <= (0.0031308)))) === 0);
if ($t0) { break 1; }
$s0 = $l0 * (12.92);
return $s0;
} while (false);
$t1 = F1659::run($l1, 0.4166666666666667);
$l1 = ($t1 * (1.055)) + (-0.055);
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
