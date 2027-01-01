<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2182 {
public static function run($l0) {
$l1 = \abs($l0);
if (((((int)(($l1 <= (0.03125)))) === 0))) { goto B0; }
$s0 = $l0 * (0.0625);
return $s0;
B0:
$l1 = (F1659::run($l1, 1.8));
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
