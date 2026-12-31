<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1720 {
public static function run($l0) {
$l1 = 0;
$l1 = 1;
do {
$t0 = ($l0 === 223);
if ($t0) { break 1; }
$t1 = ((($l0 + 4294967199) & 0xFFFFFFFF) <= 25);
if ($t1) { break 1; }
$t2 = F1728::run($l0);
$l1 = (int)(($t2 !== $l0));
} while (false);
return $l1;
}
}
