<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2251 {
public static function run($l0) {
$l1 = 0;
$l1 = 1;
do {
$t0 = F1786::run($l0);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$l1 = 0;
$l0 = ($l0 + 4294967251) & 0xFFFFFFFF;
$t2 = (($l0 & 255) > 50);
if ($t2) { break 1; }
$l1 = ((__shru64(1125899906850817, ($l0 & 255))) & 0xFFFFFFFF);
} while (false);
return $l1;
}
}
