<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2184 {
public static function run($l0) {
$l1 = \abs($l0);
if (((((int)(($l1 < (0.018053968510807)))) === 0))) { goto B0; }
$s0 = $l0 * (4.5);
return $s0;
B0:
$l1 = ((F1662::run($l1, 0.45)) * (1.09929682680944)) + (-0.09929682680944008);
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
