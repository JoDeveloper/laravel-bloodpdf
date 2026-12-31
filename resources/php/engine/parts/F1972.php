<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1972 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = 0;
do {
$l5 = __add64($l2, 6);
$t0 = __ltu64($l3, $l5);
if ($t0) { break 1; }
$t1 = __ltu64($l1, $l5);
if ($t1) { break 1; }
$t2 = F724::run($l0, $l1, $l2);
$t3 = (((($t2 + 4294967292) & 0xFFFFFFFF) & 65535) < 65533);
if ($t3) { break 1; }
$t4 = F724::run($l0, $l1, __add64($l2, 2));
$l6 = $t4;
$t5 = F724::run($l0, $l1, __add64($l2, 4));
$l4 = ((($t5 & 65535) << (32 & 63)) | (($l6 & 65535) << (16 & 63))) | 1;
} while (false);
return $l4;
}
}
