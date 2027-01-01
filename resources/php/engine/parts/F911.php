<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F911 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l2 = (\unpack('q', \pack('e', $l0))[1]) & 9223372036854775807;
$l3 = (\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807;
$l4 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l2 : $l3;
do {
do {
$l5 = ((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l3;
$t0 = __ltu64(6858982232485265408, $l5);
if ($t0) { break 1; }
$t1 = __ltu64($l4, 2422936599525326848);
if ($t1) { break 1; }
$l1 = \unpack('e', \pack('q', $l5))[1];
$t2 = __ltu64(238690780250636288, ((\is_int($v64 = $l5 - $l4) ? $v64 : __sub64($l5, $l4))));
if ($t2) { break 2; }
$t3 = F2767::run($l1, \unpack('e', \pack('q', $l4))[1]);
$s0 = $t3;
return $s0;
} while (false);
$l1 = INF;
$t4 = ($l2 === 9218868437227405312);
if ($t4) { break 1; }
$t5 = ($l3 === 9218868437227405312);
if ($t5) { break 1; }
$l1 = NAN;
$t6 = __ltu64(9218868437227405312, $l5);
if ($t6) { break 1; }
$l1 = \unpack('e', \pack('q', $l5))[1];
$t7 = ($l4 === 0);
if ($t7) { break 1; }
do {
do {
$t8 = !__ltu64(6858982232485265408, $l5);
if ($t8) { break 1; }
$l6 = 4.149515568880993E+180;
$l0 = 2.409919865102884E-181;
break 2;
} while (false);
$t9 = __ltu64(2805742567851819008, $l5);
if ($t9) { break 2; }
$l6 = 2.409919865102884E-181;
$l0 = 4.149515568880993E+180;
} while (false);
do {
$l1 = $l0 * $l1;
$l0 = $l0 * (\unpack('e', \pack('q', $l4))[1]);
$t10 = (((int)(((__fdiv($l1, $l0)) > (9007199254740992.0)))) === 0);
if ($t10) { break 1; }
$s0 = $l1 * $l6;
return $s0;
} while (false);
$t11 = F2767::run($l1, $l0);
$l1 = $l6 * $t11;
} while (false);
return $l1;
}
}
