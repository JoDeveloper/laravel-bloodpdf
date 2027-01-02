<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2213 {
public static function run($l0, $l1, $l2) {
$l2 = (($l2 < (0.0))) ? ($l2 + (1.0)) : ((($l2 > (1.0))) ? ($l2 + (-1.0)) : $l2);
if (((((int)(($l2 < (0.16666666666666666)))) === 0))) { goto B0; }
$s0 = $l0 + ((($l1 - $l0) * (6.0)) * $l2);
return $s0;
B0:
if ((($l2 < (0.5)))) { goto B7; }
if ((($l2 < (0.6666666666666666)))) { goto B10; }
$s0 = $l0;
return $s0;
B10:
$l1 = $l0 + ((($l1 - $l0) * ((0.6666666666666666) - $l2)) * (6.0));
B7:
return $l1;
}
}
