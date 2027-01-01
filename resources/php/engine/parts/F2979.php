<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2979 {
public static function run($l0) {
$l1 = 0;
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$l1 = $l0 & 4294967294;
do {
$t1 = $l0 & 1;
if ($t1) { break 1; }
F64::run(($l0 + 72) & 0xFFFFFFFF);
} while (false);
F85::run($l1);
} while (false);
}
}
