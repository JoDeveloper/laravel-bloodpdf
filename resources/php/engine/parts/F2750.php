<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2750 {
public static function run($l0, $l1, $l2) {
do {
do {
$t0 = (($l0 & 0xFFFFFFFF)) & 1;
if ($t0) { break 1; }
$t1 = F2751::run($l1, $l2);
$l2 = $t1;
break 2;
} while (false);
$t2 = F2752::run($l1, $l2);
$l2 = $t2;
} while (false);
return (((((\is_int($v64 = $l0 + 1) ? $v64 : __add64($l0, 1))) & 2) === 0)) ? $l2 : (-$l2);
}
}
