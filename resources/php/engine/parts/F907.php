<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F907 {
public static function run($l0, $l1) {
$l6 = 0.0;
$l2 = (\unpack('q', \pack('e', $l0))[1]) & 9223372036854775807;
$l3 = (\unpack('q', \pack('e', $l1))[1]) & 9223372036854775807;
$l4 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l2 : $l3;
$l5 = ((($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : $l3;
if ((namespace\__ltu64(6858982232485265408, $l5))) { goto B5; }
if ((namespace\__ltu64($l4, 2422936599525326848))) { goto B5; }
$l1 = \unpack('e', \pack('q', $l5))[1];
if ((namespace\__ltu64(238690780250636288, ((\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4)))))) { goto B4; }
$s0 = (F2773::run($l1, \unpack('e', \pack('q', $l4))[1]));
return $s0;
B5:
$l1 = INF;
if ((($l2 === 9218868437227405312))) { goto B4; }
if ((($l3 === 9218868437227405312))) { goto B4; }
$l1 = NAN;
if ((namespace\__ltu64(9218868437227405312, $l5))) { goto B4; }
$l1 = \unpack('e', \pack('q', $l5))[1];
if ((($l4 === 0))) { goto B4; }
if ((!namespace\__ltu64(6858982232485265408, $l5))) { goto B30; }
$l6 = 4.149515568880993E+180;
$l0 = 2.409919865102884E-181;
goto B29;
B30:
if ((namespace\__ltu64(2805742567851819008, $l5))) { goto B4; }
$l6 = 2.409919865102884E-181;
$l0 = 4.149515568880993E+180;
B29:
$l1 = $l0 * $l1;
$l0 = $l0 * (\unpack('e', \pack('q', $l4))[1]);
if (((((int)(((namespace\__fdiv($l1, $l0)) > (9007199254740992.0)))) === 0))) { goto B42; }
$s0 = $l1 * $l6;
return $s0;
B42:
$t11 = F2773::run($l1, $l0);
$l1 = $l6 * $t11;
B4:
return $l1;
}
}
