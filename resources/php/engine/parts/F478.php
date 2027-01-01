<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F478 {
public static function run($l0, $l1) {
$l3 = 0;
$l4 = 0;
$l2 = \unpack('q', \pack('e', $l1))[1];
if ((($l2 === 4607182418800017408))) { goto B2; }
$l3 = \unpack('q', \pack('e', $l0))[1];
$l4 = (($l3 >> 52) & 4095);
if ((namespace\__ltu64(2045, ((\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1)))))) { goto B2; }
if ((!namespace\__ltu64(($l2 & 9223372036854775807), 4899916394579099648))) { goto B2; }
$s0 = (F2768::run($l3, $l4, 0, $l1));
return $s0;
B2:
return (F2769::run($l0, $l1));
}
}
