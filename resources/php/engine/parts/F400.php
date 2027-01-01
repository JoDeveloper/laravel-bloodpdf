<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F400 {
public static function run($l0) {
$l1 = 0;
$l1 = 1;
do {
$t0 = F344::run($l0, 1233952);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$l1 = 1;
$t2 = F344::run($l0, 1217208);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$l1 = 1;
$t4 = F344::run($l0, 1217160);
$t5 = $t4 & 1;
if ($t5) { break 1; }
$t6 = F344::run($l0, 1217136);
$l1 = $t6;
} while (false);
return $l1;
}
}
