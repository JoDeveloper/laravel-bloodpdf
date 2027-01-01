<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1844 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l2 = 0.0;
do {
do {
$t0 = ($l0 <= (0.0));
if ($t0) { break 1; }
do {
$t1 = (((int)(($l1 > (0.0)))) === 0);
if ($t1) { break 1; }
$t2 = ($l0 >= $l1);
if ($t2) { break 3; }
$l2 = (__fdiv($l0, $l1)) + (-1.0);
$s0 = $l0 + ($l1 * (($l2 * ($l2 * $l2)) + (1.0)));
return $s0;
} while (false);
do {
$t3 = ($l1 < (0.0));
if ($t3) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$t4 = ($l0 >= (-$l1));
if ($t4) { break 2; }
$l2 = (-1.0) - (__fdiv($l0, $l1));
$t5 = F152::run(0.0, $l0 + ($l1 * (($l2 * ($l2 * $l2)) + (1.0))));
$l2 = $t5;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
return $l0 + $l1;
}
}
