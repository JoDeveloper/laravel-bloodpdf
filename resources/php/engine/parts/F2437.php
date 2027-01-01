<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2437 {
public static function run($l0, $l1, $l2) {
do {
$l2 = (int)((($l1 & 255) === ($l2 & 255)));
$t0 = $l2;
if ($t0) { break 1; }
$t1 = (($l0 & 1) === 0);
if ($t1) { break 1; }
$l2 = 2089983 >> (($l1 & 255) & 31);
} while (false);
return $l2;
}
}
