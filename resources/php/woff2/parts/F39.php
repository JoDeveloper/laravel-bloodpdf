<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F39 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l5 = 0;
do {
do {
do {
$t0 = ($l2 > $l3);
if ($t0) { break 1; }
$l5 = 0;
$t1 = ($l1 < $l4);
if ($t1) { break 3; }
$t2 = ($l3 > (($l1 - $l4) & 0xFFFFFFFF));
if ($t2) { break 3; }
$t3 = ((($l3 - $l2) & 0xFFFFFFFF) < $l4);
if ($t3) { break 3; }
$t4 = ($l4 === 0);
if ($t4) { break 2; }
__copy($__bloodpdfWoff2M, ($l0 + $l2) & 0xFFFFFFFF, ($l0 + $l3) & 0xFFFFFFFF, $l4);
break 2;
} while (false);
$l5 = 0;
$t5 = ($l1 < $l4);
if ($t5) { break 2; }
$t6 = ($l2 > (($l1 - $l4) & 0xFFFFFFFF));
if ($t6) { break 2; }
$t7 = ((($l2 - $l3) & 0xFFFFFFFF) < $l4);
if ($t7) { break 2; }
$t8 = ($l4 === 0);
if ($t8) { break 1; }
__copy($__bloodpdfWoff2M, ($l0 + $l2) & 0xFFFFFFFF, ($l0 + $l3) & 0xFFFFFFFF, $l4);
} while (false);
$l5 = 1;
} while (false);
return $l5;
}
}
