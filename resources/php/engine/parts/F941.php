<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F941 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l2 = 0.0;
do {
$l1 = $l1 & 255;
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = ($l1 === 1);
if ($t1) { break 1; }
$t2 = ($l0 <= (0.0));
if ($t2) { break 1; }
$t3 = F1557::run($l0);
$l2 = $t3;
} while (false);
return $l2;
}
}
