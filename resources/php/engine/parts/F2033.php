<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2033 {
public static function run($l0) {
$l1 = \abs($l0);
if (((((int)(($l1 <= (0.0031308)))) === 0))) { goto B0; }
$s0 = $l0 * (12.92);
return $s0;
B0:
$l1 = ((F2226::run($l1, 0.4166666666666667)) * (1.055)) + (-0.055);
return (($l0 < (0.0))) ? (-$l1) : $l1;
}
}
