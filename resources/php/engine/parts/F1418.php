<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1418 {
public static function run($l0, $l1, $l2) {
$l3 = 0.0;
$l4 = 0.0;
$l3 = (($l2 > (0.5))) ? $l2 : (0.5);
do {
do {
$l1 = $l1 & 255;
$t0 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 999;
if ($t0) { break 1; }
$t1 = ($l1 !== 3);
if ($t1) { break 2; }
$l4 = $l3 + $l3;
$l1 = (int)(($l2 >= (2.25)));
F1414::run($l0, ($l1) ? $l4 : ($l3 * (3.0)), ($l1) ? $l2 : $l4);
return;
} while (false);
F98::run($l0, 1094790, 7);
return;
} while (false);
do {
$t2 = (((int)(($l2 > (1.5)))) === 0);
if ($t2) { break 1; }
F98::run($l0, 1093620, 7);
F669::run($l0, $l3 + $l3);
F98::run($l0, 1094791, 6);
return;
} while (false);
F1414::run($l0, $l3, $l3);
}
}
