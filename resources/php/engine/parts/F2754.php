<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2754 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
if ((($l1 !== 0))) { goto B5; }
$s0 = 0.0;
return $s0;
B5:
$l2 = \unpack('e', \pack('q', $l1))[1];
$l3 = \unpack('e', \pack('q', $l0))[1];
$l4 = (($l0 >> 52) & 4095);
$l5 = (($l1 >> 52) & 4095);
if ((namespace\__ltu64($l4, ((\is_int($v64 = $l5 + 29) ? $v64 : namespace\__add64($l5, 29)))))) { goto B13; }
$s0 = namespace\__fdiv($l2, $l3);
return $s0;
B13:
if ((namespace\__ltu64($l5, ((\is_int($v64 = $l4 + 67) ? $v64 : namespace\__add64($l4, 67)))))) { goto B21; }
$s0 = 1.5707963267948966;
return $s0;
B21:
$l6 = (namespace\__ltu64($l0, 2305843009213693952)) ? (4.149515568880993E+180) : ((namespace\__ltu64($l1, 2305843009213693952)) ? (4.149515568880993E+180) : (2.409919865102884E-181));
return (F2753::run($l6 * $l3, $l6 * $l2));
}
}
