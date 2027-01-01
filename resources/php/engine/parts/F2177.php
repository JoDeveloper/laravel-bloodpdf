<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2177 {
public static function run($l0) {
$l1 = \abs($l0);
if (((((int)(($l1 < (0.001953125)))) === 0))) { goto B0; }
$s0 = $l0 * (16.0);
return $s0;
B0:
$l1 = (F1659::run($l1, 0.5555555555555556));
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
