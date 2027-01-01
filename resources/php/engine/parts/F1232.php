<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1232 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
$l7 = 0;
$l8 = 0;
$l7 = 0;
$l8 = 0;
do {
$l1 = $l1 & 255;
$t0 = ($l1 === ($l5 & 255));
if ($t0) { break 1; }
$l8 = 500000;
do {
do {
do {
$t1 = ($l1 + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 4; }
} while (false);
$t2 = (($l5 & 255) === 2);
if ($t2) { break 2; }
break 3;
} while (false);
$t3 = (($l5 & 255) !== 1);
if ($t3) { break 2; }
} while (false);
$l8 = 50000;
} while (false);
$l1 = $l4 & 65535;
$l5 = $l3 & 65535;
$l4 = (($l1 > $l5)) ? $l1 : $l5;
do {
do {
$l1 = $l0 & 65535;
$l5 = (int)(($l1 < $l5));
$t4 = $l5;
if ($t4) { break 1; }
$t5 = ($l1 <= $l4);
if ($t5) { break 2; }
} while (false);
$l5 = ($l5) ? $l3 : $l4;
$l3 = $l5 & 65535;
$t6 = ($l3 === $l1);
if ($t6) { break 1; }
do {
do {
$t7 = (((($l0 + 4294966896) & 0xFFFFFFFF) & 65535) > 100);
if ($t7) { break 1; }
do {
$t8 = (($l5 & 65535) <= ($l0 & 65535));
if ($t8) { break 1; }
$t9 = (($l5 & 65535) <= 500);
if ($t9) { break 3; }
} while (false);
do {
$t10 = (($l5 & 65535) >= ($l0 & 65535));
if ($t10) { break 1; }
$l7 = ((($l1 - $l3) & 0xFFFFFFFF) + 1000) & 0xFFFFFFFF;
break 4;
} while (false);
$l7 = ((($l3 - $l1) & 0xFFFFFFFF) + 2000) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t11 = (($l0 & 65535) > 399);
if ($t11) { break 1; }
do {
$t12 = (($l5 & 65535) >= ($l0 & 65535));
if ($t12) { break 1; }
$l7 = ($l1 - $l3) & 0xFFFFFFFF;
break 4;
} while (false);
$l7 = ((($l3 - $l1) & 0xFFFFFFFF) + 1000) & 0xFFFFFFFF;
break 3;
} while (false);
$t13 = (($l5 & 65535) > ($l0 & 65535));
if ($t13) { break 1; }
$l7 = ((($l1 - $l3) & 0xFFFFFFFF) + 1000) & 0xFFFFFFFF;
break 2;
} while (false);
$l7 = ($l3 - $l1) & 0xFFFFFFFF;
} while (false);
$l5 = __sat_u32(((\abs(($l2 - $l6))) * (10.0)));
return ((($l8 + (__mul32(((($l5 < 3999)) ? $l5 : 3999), 1000000))) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
}
}
