<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2230 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l5 = 0.0;
$l6 = 0.0;
$l5 = 1.0;
$l6 = 1.0;
do {
$l1 = $l1 + (-0.75);
$t0 = ($l1 < (1.0));
if ($t0) { break 1; }
$l6 = 1.0;
$t1 = ($l1 != $l1);
if ($t1) { break 1; }
$l6 = $l1;
$t2 = ($l1 != (1.0));
if ($t2) { break 1; }
$l6 = 1.0;
} while (false);
do {
$l1 = $l2 + (-0.75);
$t3 = ($l1 < (1.0));
if ($t3) { break 1; }
$t4 = ($l1 != $l1);
if ($t4) { break 1; }
$l5 = $l1;
$t5 = ($l1 != (1.0));
if ($t5) { break 1; }
$l5 = 1.0;
} while (false);
F1396::run($l0, 0.375, 0.375, $l6, $l5, 1.5, 4294967295);
F921::run($l0, 0.375, 0.375, $l6, $l5, 1.5, $l3, $l4);
}
}
