<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2458 {
public static function run($l0) {
$l1 = 0;
$l1 = 1;
do {
$t0 = (($l0 & 4294967292) === 2304);
if ($t0) { break 1; }
do {
$t1 = ($l0 === 2381);
if ($t1) { break 1; }
$t2 = ((($l0 + 4294964934) & 0xFFFFFFFF) < 22);
if ($t2) { break 2; }
} while (false);
$l1 = 0;
$l0 = ($l0 + 4294964911) & 0xFFFFFFFF;
$t3 = ($l0 > 18);
if ($t3) { break 1; }
$l1 = 393343 >> ($l0 & 31);
} while (false);
return $l1;
}
}
