<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1188 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0.0;
$l6 = 0.0;
do {
$t0 = F619::run($l1);
$l1 = $t0;
$l2 = ($l0 & 255) ? (((($l1 - $l2) - $l3) - $l4) - $l5) : $l1;
$t1 = (((int)(($l2 >= (0.0)))) === 0);
if ($t1) { break 1; }
$l6 = $l2;
$t2 = ($l2 != (0.0));
if ($t2) { break 1; }
$l6 = 0.0;
} while (false);
return $l6;
}
}
