<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F3 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = $l0 >> (24 & 31);
$l3 = $l0 >> (16 & 31);
$l4 = $l0 >> (8 & 31);
do {
do {
do {
do {
$l0 = $l0 & 255;
$t0 = ($l0 === 103);
if ($t0) { break 1; }
$t1 = ($l0 === 108);
if ($t1) { break 2; }
break 4;
} while (false);
$t2 = (($l4 & 255) !== 108);
if ($t2) { break 3; }
$t3 = (($l3 & 255) !== 121);
if ($t3) { break 3; }
$t4 = ($l2 !== 102);
if ($t4) { break 3; }
break 2;
} while (false);
$t5 = (($l4 & 255) !== 111);
if ($t5) { break 2; }
$t6 = (($l3 & 255) !== 99);
if ($t6) { break 2; }
$t7 = ($l2 !== 97);
if ($t7) { break 2; }
} while (false);
$s0 = (int)((($l1 & 255) === 0));
return $s0;
} while (false);
return (int)((($l1 & 255) !== 0));
}
}
