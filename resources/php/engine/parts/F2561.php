<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2561 {
public static function run($l0, $l1, $l2, $l3, $l4) {
do {
$t0 = __ltu64($l3, $l1);
if ($t0) { break 1; }
$t1 = F2776::run($l2, __sub64($l3, $l1), $l4);
$s0 = $t1;
return $s0;
} while (false);
do {
$t2 = __ltu64($l1, (__add64($l4, $l3)));
if ($t2) { break 1; }
$t3 = F2776::run($l0, $l3, $l4);
$s0 = $t3;
return $s0;
} while (false);
$l1 = __sub64($l1, $l3);
$t4 = F2776::run($l0, $l3, $l1);
$t5 = F2776::run($l2, 0, __sub64($l4, $l1));
return $t4 | ($t5 << (($l1 << (3 & 63)) & 63));
}
}
