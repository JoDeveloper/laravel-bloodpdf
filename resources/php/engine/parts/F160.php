<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F160 {
public static function run($l0) {
$l1 = 0;
do {
do {
$l1 = ($l0 + 4294955000) & 0xFFFFFFFF;
$t0 = ($l1 > 12);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 4437;
if ($t1) { break 2; }
} while (false);
$t2 = ((($l0 + 4294963648) & 0xFFFFFFFF) < 5);
if ($t2) { break 1; }
$t3 = ($l0 === 65288);
if ($t3) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
}
}
