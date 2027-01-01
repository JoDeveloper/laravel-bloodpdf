<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F737 {
public static function run($l0, $l1) {
$l2 = 0;
$l2 = 0;
do {
$t0 = F419::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = F419::run($l1);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$l2 = ((int)((($l0 & 255) === 2))) | ((int)((($l1 & 255) === 2)));
} while (false);
return $l2;
}
}
