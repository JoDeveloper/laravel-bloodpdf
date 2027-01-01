<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2754 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
do {
$t0 = ($l1 !== 0);
if ($t0) { break 1; }
$s0 = 0.0;
return $s0;
} while (false);
$l2 = \unpack('e', \pack('q', $l1))[1];
$l3 = \unpack('e', \pack('q', $l0))[1];
do {
$l4 = (($l0 >> 52) & 4095);
$l5 = (($l1 >> 52) & 4095);
$t1 = __ltu64($l4, ((\is_int($v64 = $l5 + 29) ? $v64 : __add64($l5, 29))));
if ($t1) { break 1; }
$s0 = __fdiv($l2, $l3);
return $s0;
} while (false);
do {
$t2 = __ltu64($l5, ((\is_int($v64 = $l4 + 67) ? $v64 : __add64($l4, 67))));
if ($t2) { break 1; }
$s0 = 1.5707963267948966;
return $s0;
} while (false);
$l6 = (__ltu64($l0, 2305843009213693952)) ? (4.149515568880993E+180) : ((__ltu64($l1, 2305843009213693952)) ? (4.149515568880993E+180) : (2.409919865102884E-181));
$t3 = F2753::run($l6 * $l3, $l6 * $l2);
return $t3;
}
}
