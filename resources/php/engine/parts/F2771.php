<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2771 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0;
$l4 = 0;
$l2 = 1.0;
do {
$l3 = \unpack('q', \pack('e', $l0))[1];
$t0 = ($l3 === 4607182418800017408);
if ($t0) { break 1; }
do {
$l4 = (($l3 >> 52) & 4095);
$t1 = ($l4 !== 2047);
if ($t1) { break 1; }
$s0 = (($l1 > (0.0))) ? (INF) : (0.0);
return $s0;
} while (false);
do {
$t2 = __ltu64(((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807), 4899916394579099648);
if ($t2) { break 1; }
$s0 = (((int)(($l1 > (0.0)))) ^ ((int)(__ltu64(4607182418800017408, $l3)))) ? (0.0) : (INF);
return $s0;
} while (false);
do {
$t3 = ((4503599627370495 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l3 = \unpack('q', \pack('e', ($l0 * (18014398509481984.0))))[1];
$t4 = F2768::run($l3, (($l3 >> 52) & 4095), -54, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = F2768::run($l3, $l4, 0, $l1);
$l2 = $t5;
} while (false);
return $l2;
}
}
