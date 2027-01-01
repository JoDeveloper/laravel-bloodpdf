<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1874 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l9 = 1;
do {
$t0 = (($l7 & 65535) === 65535);
if ($t0) { break 1; }
do {
$l10 = $l5 & 65535;
$t1 = ($l10 === 0);
if ($t1) { break 1; }
do {
do {
$t2 = ($l10 === 16);
if ($t2) { break 1; }
$t3 = ($l10 !== 8);
if ($t3) { break 2; }
$s0 = $l8;
return $s0;
} while (false);
$l9 = 0;
$t4 = (($l8 & 1) === 0);
if ($t4) { break 3; }
$t5 = F2472::run($l0, $l1, $l2, $l4, $l6, $l7);
$s0 = $t5 ^ 1;
return $s0;
} while (false);
$t6 = F1875::run($l0, $l1, $l2, $l3, $l4, $l7);
$l11 = $t6;
$l10 = $l11 & 65535;
do {
$t7 = (($l5 & 2) === 0);
if ($t7) { break 1; }
$t8 = ($l10 === 1);
if ($t8) { break 3; }
} while (false);
do {
$t9 = (($l5 & 4) === 0);
if ($t9) { break 1; }
$t10 = (($l11 & 65535) === 2);
if ($t10) { break 3; }
} while (false);
$l10 = (($l3 === 0)) ? $l8 : ((int)(($l10 === 3)));
$t11 = (($l5 & 8) >> (3 & 31)) & $l10;
if ($t11) { break 2; }
$l9 = 1;
$t12 = (((($l5 & 16) >> (4 & 31)) & $l10) !== 1);
if ($t12) { break 1; }
$t13 = F2472::run($l0, $l1, $l2, $l4, $l6, $l7);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 2; }
} while (false);
$l9 = 0;
} while (false);
return $l9;
}
}
