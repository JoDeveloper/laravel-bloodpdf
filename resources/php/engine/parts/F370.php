<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F370 {
public static function run($l0) {
$l1 = 0;
$l1 = 1;
do {
$t0 = F1528::run(($l0 + 168) & 0xFFFFFFFF);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = F1528::run(($l0 + 192) & 0xFFFFFFFF);
$l1 = $t2;
} while (false);
return $l1;
}
}
