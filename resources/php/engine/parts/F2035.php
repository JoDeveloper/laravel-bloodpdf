<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2035 {
public static function run($l0, $l1) {
$l4 = 0.0;
$l5 = 0;
$l6 = 0;
$l2 = \abs($l1);
$l3 = \unpack('q', \pack('e', $l2))[1];
if ((namespace\__ltu64(9218868437227405310, ((\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1)))))) { goto B3; }
$l4 = \abs($l0);
$l5 = \unpack('q', \pack('e', $l4))[1];
if ((namespace\__ltu64(9218868437227405311, $l5))) { goto B3; }
$l6 = \unpack('q', \pack('e', $l0))[1];
if ((((\unpack('q', \pack('e', $l1))[1]) < 0))) { goto B13; }
if ((namespace\__ltu64(4611686018427387903, ((namespace\__add64($l3, -2305843009213693952)) | (namespace\__add64($l5, -2305843009213693952)))))) { goto B17; }
$l1 = (F2869::run($l1, $l4));
goto B16;
B17:
$l1 = (F2870::run($l3, $l5));
B16:
$s0 = \unpack('e', \pack('q', (($l6 & (PHP_INT_MIN)) | (\unpack('q', \pack('e', $l1))[1]))))[1];
return $s0;
B13:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B31; }
$l1 = ((F2871::run(namespace\__fdiv($l2, $l4))) + (6.123233995736766E-17)) + (1.5707963267948966);
goto B30;
B31:
$t8 = F2871::run(namespace\__fdiv($l4, $l2));
$l1 = (3.141592653589793) - ($t8 + (-1.2246467991473532E-16));
B30:
$s0 = \unpack('e', \pack('q', (($l6 & (PHP_INT_MIN)) | (\unpack('q', \pack('e', $l1))[1]))))[1];
return $s0;
B3:
return (F2872::run($l0, $l1));
}
}
