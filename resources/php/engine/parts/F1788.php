<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1788 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
do {
$l3 = $l3 & 255;
$l4 = $l5 * (($l3) ? $l4 : (1.0));
$t0 = (((int)(($l4 < (0.999)))) === 0);
if ($t0) { break 1; }
do {
do {
$t1 = (($l6 & 1) === 0);
if ($t1) { break 1; }
$t2 = F896::run($l0, $l1, 1.0, $l4);
$l6 = $t2;
break 2;
} while (false);
$t3 = F896::run($l0, $l1, $l4, 1.0);
$l6 = $t3;
} while (false);
F1426::run($l2, $l6);
} while (false);
do {
$t4 = $l3;
if ($t4) { break 1; }
F1421::run($l2, $l7, $l8);
} while (false);
}
}
