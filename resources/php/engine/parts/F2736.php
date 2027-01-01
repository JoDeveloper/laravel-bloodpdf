<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2736 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
do {
$t0 = ($l6 < $l3);
if ($t0) { break 1; }
$t1 = F2738::run($l0, $l1, $l2, $l4, 44, $l5, (\is_int($v64 = $l6 - $l3) ? $v64 : __sub64($l6, $l3)));
$s0 = $t1;
return $s0;
} while (false);
$t2 = F2738::run($l4, 44, $l5, $l0, $l1, $l2, (\is_int($v64 = $l3 - $l6) ? $v64 : __sub64($l3, $l6)));
return (0 - $t2) & 0xFFFFFFFF;
}
}
