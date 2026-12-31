<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1724 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
do {
do {
do {
$l1 = ($l0 + 4294967287) & 0xFFFFFFFF;
$t0 = ($l1 > 23);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t1) { break 2; }
} while (false);
$t2 = ($l0 === 160);
if ($t2) { break 1; }
$t3 = (($l0 & 4294967288) === 40);
if ($t3) { break 1; }
do {
$l1 = ($l0 + 4294967263) & 0xFFFFFFFF;
$t4 = ($l1 >= 64);
if ($t4) { break 1; }
$l2 = 1;
$t5 = (((__shru64(-4899916390317686721, $l1)) & 0xFFFFFFFF)) & 1;
if ($t5) { break 3; }
} while (false);
$t6 = ((($l0 + 4294967173) & 0xFFFFFFFF) < 4);
if ($t6) { break 1; }
$l2 = 1;
$t7 = ((($l0 + 4294967135) & 0xFFFFFFFF) < 31);
if ($t7) { break 2; }
$s0 = ((int)(($l0 !== 8217))) & ((int)(((($l0 + 4294959104) & 0xFFFFFFFF) < 112)));
return $s0;
} while (false);
$s0 = 1;
return $s0;
} while (false);
return $l2;
}
}
