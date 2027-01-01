<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F478 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$l2 = \unpack('q', \pack('e', $l1))[1];
$t0 = ($l2 === 4607182418800017408);
if ($t0) { break 1; }
$l3 = \unpack('q', \pack('e', $l0))[1];
$l4 = (($l3 >> 52) & 4095);
$t1 = __ltu64(2045, ((\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1))));
if ($t1) { break 1; }
$t2 = !__ltu64(($l2 & 9223372036854775807), 4899916394579099648);
if ($t2) { break 1; }
$t3 = F2768::run($l3, $l4, 0, $l1);
$s0 = $t3;
return $s0;
} while (false);
$t4 = F2769::run($l0, $l1);
return $t4;
}
}
