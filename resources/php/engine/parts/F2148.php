<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2148 {
public static function run($l0) {
$l1 = 0.0;
do {
$l1 = \abs($l0);
$t0 = (((int)(($l1 <= (0.03125)))) === 0);
if ($t0) { break 1; }
$s0 = $l0 * (0.0625);
return $s0;
} while (false);
$t1 = F1621::run($l1, 1.8);
$l1 = $t1;
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
