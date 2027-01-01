<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1434 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
do {
$l3 = $l3 & 255;
$t0 = ($l3 === 255);
if ($t0) { break 1; }
$l4 = __fdiv(((float)$l3), (255.0));
$t1 = F896::run($l0, $l1, $l4, $l4);
F1426::run($l2, $t1);
} while (false);
}
}
