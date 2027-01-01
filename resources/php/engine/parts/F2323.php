<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2323 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l3 = 1;
do {
$t0 = ($l1 === 8419);
if ($t0) { break 1; }
$t1 = ($l1 === 65039);
if ($t1) { break 1; }
$t2 = ((($l1 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t2) { break 1; }
$t3 = F2324::run($l0, $l1, $l2);
$l3 = (int)((($l2 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)));
} while (false);
return $l3;
}
}
