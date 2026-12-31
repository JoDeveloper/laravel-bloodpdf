<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F186 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
do {
$t0 = ($l0 === 173);
if ($t0) { break 1; }
$t1 = ($l0 === 847);
if ($t1) { break 1; }
$t2 = ($l0 === 1564);
if ($t2) { break 1; }
$t3 = ($l0 === 65279);
if ($t3) { break 1; }
$t4 = ((($l0 + 4294959008) & 0xFFFFFFFF) < 10);
if ($t4) { break 1; }
$l2 = ($l0 + 4294959093) & 0xFFFFFFFF;
$t5 = ($l2 >= 36);
if ($t5) { break 2; }
$l1 = 1;
$t6 = (((((__shru64(66571993119, $l2)) & 0xFFFFFFFF)) & 1) === 0);
if ($t6) { break 2; }
} while (false);
$s0 = $l1;
return $s0;
} while (false);
return (int)((($l0 & 4294967280) === 65024));
}
}
