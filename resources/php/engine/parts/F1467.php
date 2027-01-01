<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1467 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l8 = 0;
$l9 = 0.0;
$l8 = 1;
do {
$t0 = (($l7 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l9 = $l3;
do {
$t1 = ($l3 > $l4);
if ($t1) { break 1; }
$l9 = $l3;
$t2 = ($l4 != $l4);
if ($t2) { break 1; }
$l9 = $l4;
$t3 = ($l3 != $l4);
if ($t3) { break 1; }
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
$l8 = (($l9 <= (4.0))) ? (((($l7 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN))) ? $l7 : 4) : $l7;
} while (false);
F1466::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l8);
}
}
