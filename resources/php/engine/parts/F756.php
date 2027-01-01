<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F756 {
public static function run($l0, $l1) {
$l2 = 0;
do {
do {
$t0 = (((($l1 + 4294967293) & 0xFFFFFFFF) & 255) > 3);
if ($t0) { break 1; }
$l2 = $l1;
break 2;
} while (false);
do {
$t1 = (((($l0 + 4294967293) & 0xFFFFFFFF) & 255) >= 4);
if ($t1) { break 1; }
$s0 = $l0;
return $s0;
} while (false);
$l2 = 1;
$t2 = (($l1 & 255) === 1);
if ($t2) { break 1; }
$t3 = (($l0 & 255) === 1);
if ($t3) { break 1; }
$l2 = 2;
$t4 = (($l1 & 255) === 2);
if ($t4) { break 1; }
$s0 = ((($l0 & 255) === 2)) ? 2 : 0;
return $s0;
} while (false);
return $l2;
}
}
