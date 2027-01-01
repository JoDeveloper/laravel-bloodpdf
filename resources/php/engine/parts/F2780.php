<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2780 {
public static function run($l0, $l1) {
$l4 = 0;
$l2 = 1.0;
$l3 = \unpack('q', \pack('e', $l0))[1];
if ((($l3 === 4607182418800017408))) { goto B2; }
$l4 = (($l3 >> 52) & 4095);
if ((($l4 !== 2047))) { goto B6; }
$s0 = (($l1 > (0.0))) ? (INF) : (0.0);
return $s0;
B6:
if ((namespace\__ltu64(((\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807), 4899916394579099648))) { goto B13; }
$s0 = (((int)(($l1 > (0.0)))) ^ ((int)(namespace\__ltu64(4607182418800017408, $l3)))) ? (0.0) : (INF);
return $s0;
B13:
if ((((4503599627370495 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B19; }
$l3 = \unpack('q', \pack('e', ($l0 * (18014398509481984.0))))[1];
$s0 = (F2777::run($l3, (($l3 >> 52) & 4095), -54, $l1));
return $s0;
B19:
$l2 = (F2777::run($l3, $l4, 0, $l1));
B2:
return $l2;
}
}
