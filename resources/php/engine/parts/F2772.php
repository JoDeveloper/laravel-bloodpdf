<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2772 {
public static function run($l0, $l1, $l2) {
do {
do {
$t0 = (($l0 & -3) !== 0);
if ($t0) { break 1; }
$t1 = F2752::run($l1, $l2);
$l2 = $t1;
break 2;
} while (false);
$t2 = F2751::run($l1, $l2);
$l2 = $t2;
} while (false);
return ((($l0 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN))) ? $l2 : (-$l2);
}
}
