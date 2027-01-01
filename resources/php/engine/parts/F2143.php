<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2143 {
public static function run($l0) {
$l1 = 0.0;
do {
$l1 = \abs($l0);
$t0 = (((int)(($l1 < (0.018053968510807)))) === 0);
if ($t0) { break 1; }
$s0 = $l0 * (4.5);
return $s0;
} while (false);
$t1 = F1619::run($l1, 0.45);
$l1 = ($t1 * (1.09929682680944)) + (-0.09929682680944008);
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
