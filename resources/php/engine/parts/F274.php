<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F274 {
public static function run($l0) {
$l1 = 0;
do {
do {
$t0 = ((($l0 + 4294963648) & 0xFFFFFFFF) <= 4);
if ($t0) { break 1; }
$l1 = 0;
$t1 = ($l0 < 4352);
if ($t1) { break 2; }
$t2 = (($l0 & 4294967280) === 12784);
if ($t2) { break 1; }
$t3 = (($l0 & 4294967040) === 12288);
if ($t3) { break 1; }
$t4 = ((($l0 + 4294947328) & 0xFFFFFFFF) < 20992);
if ($t4) { break 1; }
$t5 = ((($l0 + 4294953984) & 0xFFFFFFFF) < 6592);
if ($t5) { break 1; }
$t6 = ((($l0 + 4294903552) & 0xFFFFFFFF) < 512);
if ($t6) { break 1; }
$t7 = ($l0 < 4608);
if ($t7) { break 1; }
$l1 = 1;
$t8 = ((($l0 + 4294923264) & 0xFFFFFFFF) < 11184);
if ($t8) { break 2; }
$s0 = (int)(((($l0 + 4294902015) & 0xFFFFFFFF) < 159));
return $s0;
} while (false);
$l1 = 1;
} while (false);
return $l1;
}
}
