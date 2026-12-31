<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F905 {
public static function run($l0, $l1, $l2, $l3) {
do {
$t0 = (($l0 & 255) !== 1);
if ($t0) { break 1; }
$l0 = 0;
do {
$t1 = (($l2 & 255) !== 1);
if ($t1) { break 1; }
$t2 = (($l1 & 16777215) !== ($l3 & 16777215));
if ($t2) { break 1; }
$l0 = (int)((($l1 ^ $l3) < 16777216));
} while (false);
$s0 = $l0;
return $s0;
} while (false);
return $l2 ^ 1;
}
}
