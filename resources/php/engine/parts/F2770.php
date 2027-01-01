<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2770 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = 0;
do {
$l2 = \unpack('q', \pack('e', $l0))[1];
$l3 = ((($l2 >> 52) & 4095)) & 2047;
$t0 = __ltu64(((\is_int($v64 = $l3 + -1076) ? $v64 : __add64($l3, -1076))), -53);
if ($t0) { break 1; }
$l2 = ($l2 & 4503599627370495) | 4503599627370496;
$l3 = (\is_int($v64 = 1075 - $l3) ? $v64 : __sub64(1075, $l3));
$t1 = (($l2 & ((-1 << ($l3 & 63)) ^ -1)) !== 0);
if ($t1) { break 1; }
$l1 = (((__shru64($l2, $l3)) & 0xFFFFFFFF)) & 1;
} while (false);
return $l1;
}
}
