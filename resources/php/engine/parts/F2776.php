<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2776 {
public static function run($l0) {
$l1 = 0;
$l1 = 0;
$l2 = \unpack('q', \pack('e', $l0))[1];
$l3 = ((($l2 >> 52) & 4095)) & 2047;
if ((namespace\__ltu64(((\is_int($v64 = $l3 + -1076) ? $v64 : namespace\__add64($l3, -1076))), -53))) { goto B2; }
$l2 = ($l2 & 4503599627370495) | 4503599627370496;
$l3 = (\is_int($v64 = 1075 - $l3) ? $v64 : namespace\__sub64(1075, $l3));
if (((($l2 & ((-1 << ($l3 & 63)) ^ -1)) !== 0))) { goto B2; }
$l1 = (((namespace\__shru64($l2, $l3)) & 0xFFFFFFFF)) & 1;
B2:
return $l1;
}
}
