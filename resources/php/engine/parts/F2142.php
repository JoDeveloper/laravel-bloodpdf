<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2142 {
public static function run($l0) {
$l1 = 0.0;
do {
$l1 = \abs($l0);
$t0 = (((int)(($l1 < (0.001953125)))) === 0);
if ($t0) { break 1; }
$s0 = $l0 * (16.0);
return $s0;
} while (false);
$t1 = F1619::run($l1, 0.5555555555555556);
$l1 = $t1;
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
