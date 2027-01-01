<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1581 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
do {
do {
do {
do {
$t0 = $l1 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 4; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 3; } else { break 1; }
} while (false);
$l7 = 1;
do {
$t1 = F1593::run($l4, $l5, $l0);
$l5 = $t1;
$t2 = (($l5 & 255) === 1);
if ($t2) { break 1; }
$t3 = F1593::run($l2, $l3, $l0);
$l5 = $t3;
$l7 = $l5 & 4294967295;
} while (false);
$s0 = $l7 | ($l5 & -4294967296);
return $s0;
} while (false);
$l5 = 1;
do {
$t4 = F1593::run($l6, $l7, $l0);
$l7 = $t4;
$t5 = (($l7 & 255) === 1);
if ($t5) { break 1; }
$t6 = F1593::run($l2, $l3, $l0);
$l7 = $t6;
$l5 = $l7 & 4294967295;
} while (false);
$s0 = $l5 | ($l7 & -4294967296);
return $s0;
} while (false);
$t7 = F801::run($l4, $l5, $l0);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t9 = F1593::run($l2, $l3, $l0);
return $t9;
}
}
