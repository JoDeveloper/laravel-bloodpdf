<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F882 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
do {
$l3 = (($l0 + 4294967295) & 0xFFFFFFFF) & 255;
$t0 = ($l3 > 5);
if ($t0) { break 1; }
$t1 = (61 >> ($l3 & 31)) & 1;
if ($t1) { break 2; }
} while (false);
do {
$l3 = (($l1 + 4294967295) & 0xFFFFFFFF) & 255;
$t2 = ($l3 > 5);
if ($t2) { break 1; }
$t3 = (61 >> ($l3 & 31)) & 1;
if ($t3) { break 2; }
} while (false);
$l2 = ((int)((($l0 & 255) === 2))) | ((int)((($l1 & 255) === 2)));
} while (false);
return $l2;
}
}
