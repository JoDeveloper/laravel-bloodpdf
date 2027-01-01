<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F162 {
public static function run($l0) {
$l1 = 0;
do {
do {
$l1 = ($l0 + 4294955007) & 0xFFFFFFFF;
$t0 = ($l1 > 20);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 1135875;
if ($t1) { break 2; }
} while (false);
do {
$l1 = ($l0 + 4294902015) & 0xFFFFFFFF;
$t2 = ($l1 > 30);
if ($t2) { break 1; }
$t3 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 1174415617;
if ($t3) { break 2; }
} while (false);
$t4 = ($l0 === 12539);
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
}
}
