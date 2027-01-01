<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2130 {
public static function run($l0, $l1, $l2) {
do {
$l2 = (($l2 < (0.0))) ? ($l2 + (1.0)) : ((($l2 > (1.0))) ? ($l2 + (-1.0)) : $l2);
$t0 = (((int)(($l2 < (0.16666666666666666)))) === 0);
if ($t0) { break 1; }
$s0 = $l0 + ((($l1 - $l0) * (6.0)) * $l2);
return $s0;
} while (false);
do {
$t1 = ($l2 < (0.5));
if ($t1) { break 1; }
do {
$t2 = ($l2 < (0.6666666666666666));
if ($t2) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$l1 = $l0 + ((($l1 - $l0) * ((0.6666666666666666) - $l2)) * (6.0));
} while (false);
return $l1;
}
}
