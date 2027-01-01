<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1469 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l2 = 1;
do {
$l3 = $l0 & 255;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = ($l3 === 5);
if ($t1) { break 1; }
$l3 = $l0 & 255;
$l2 = (int)(($l3 === 6));
$t2 = $l1 & 1;
if ($t2) { break 1; }
$t3 = ($l3 === 6);
if ($t3) { break 1; }
$l2 = (int)((($l0 & 6) === 2));
} while (false);
return $l2;
}
}
