<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1470 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l9 = 0.0;
$l8 = 1;
if (((($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B2; }
$l9 = $l3;
if ((($l3 > $l4))) { goto B6; }
$l9 = $l3;
if ((($l4 != $l4))) { goto B6; }
$l9 = $l4;
if ((($l3 != $l4))) { goto B6; }
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B6:
$l8 = (($l9 <= (4.0))) ? (((($l7 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? $l7 : 4) : $l7;
B2:
F1469::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l8);
}
}
