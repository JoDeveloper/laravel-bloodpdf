<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1237 {
public static function run($l0) {
$l1 = 0;
do {
$l1 = (($l0 + 4294967248) & 0xFFFFFFFF) & 255;
$t0 = ($l1 < 10);
if ($t0) { break 1; }
do {
$t1 = (((($l0 + 4294967231) & 0xFFFFFFFF) & 255) < 6);
if ($t1) { break 1; }
$s0 = ((((($l0 + 4294967199) & 0xFFFFFFFF) & 255) < 6)) ? ((($l0 & 255) + 4294967209) & 0xFFFFFFFF) : 4294967295;
return $s0;
} while (false);
$l1 = (($l0 & 255) + 4294967241) & 0xFFFFFFFF;
} while (false);
return $l1;
}
}
