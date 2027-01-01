<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1602 {
public static function run($l0) {
$l1 = 0.0;
$l2 = 0.0;
$l1 = 0.0;
do {
$t0 = F1411::run($l0);
$l2 = $t0;
$t1 = ((\abs($l2)) < (1.0E-12));
if ($t1) { break 1; }
$t2 = F1410::run($l0);
$l1 = __fdiv($t2, $l2);
} while (false);
return $l1;
}
}
