<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1971 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
if ((($l1 < (0.0)))) { goto B2; }
$l3 = 0;
if (((((int)(((\abs(($l1 - $l0))) < (0.001)))) === 0))) { goto B1; }
B2:
$l3 = ((int)(($l0 <= (0.0)))) | ((int)(($l0 >= $l2)));
B1:
return $l3;
}
}
